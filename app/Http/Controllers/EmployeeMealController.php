<?php
// app/Http/Controllers/EmployeeMealController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Project;
use App\Models\MealSetting;
use App\Models\MealAllowance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EmployeeMealController extends Controller
{
    public function index(Request $request)
{
    $departments = Department::all();
    
    $user = Auth::user();
    $userProjects = $user->projects()->pluck('project_id')->toArray();
    $projects = Project::whereIn('id', $userProjects)->get();

    $departmentId = $request->get('department_id');
    $projectId = $request->get('project_id');

    $employees = Employee::with(['department', 'project'])
        ->whereIn('project_id', $userProjects) // 🔥 نفس التعديل هنا
        ->where(function($query) {
            $query->where('is_active', true);
            
            $query->orWhere(function($subQuery) {
                $startDate = now()->subMonth()->startOfMonth();
                $endDate   = now()->endOfMonth();
                
                $subQuery->where('is_active', false)
                         ->where('work_end_date', '>=', $startDate)
                         ->where('work_end_date', '<=', $endDate);
            });
        })
        ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
        ->when($projectId, fn($q) => $q->where('project_id', $projectId))
        ->orderBy('name')
        ->get();
        
    $hasMeal = $employees->where('has_meal', true);
    $noMeal = $employees->where('has_meal', false);

    return view('employees.employee-meals', compact(
        'departments', 'projects', 'hasMeal', 'noMeal', 'departmentId', 'projectId'
    ));
}

    public function updateMeals(Request $request)
    {
        try {
            $request->validate([
                'employee_ids' => 'array',
                'employee_ids.*' => 'exists:employees,id',
                'no_meal_ids' => 'array',
                'no_meal_ids.*' => 'exists:employees,id',
                'project_id' => 'required|exists:projects,id',
            ]);

            $projectId = $request->project_id;
            $date = now()->toDateString();

            if ($request->has('employee_ids')) {
                Employee::whereIn('id', $request->employee_ids)->update(['has_meal' => true]);
                
                foreach ($request->employee_ids as $employeeId) {
                    $employee = Employee::find($employeeId);
                    if ($employee) {
                        $mealSetting = MealSetting::where('project_id', $projectId)
                            ->where('currency', 'LYD')
                            ->first();
                        
                        $amount = $mealSetting ? $mealSetting->meal_amount : 0;
                        
                        MealAllowance::updateOrCreate(
                            [
                                'employee_id' => $employeeId,
                                'project_id' => $projectId,
                                'date' => $date,
                            ],
                            [
                                'department_id' => $employee->department_id,
                                'amount' => $amount,
                                'is_paid' => 0,
                                'notes' => 'تم الإضافة من نظام إدارة الوجبات',
                                'created_by' => auth()->id(),
                            ]
                        );
                    }
                }
            }

            if ($request->has('no_meal_ids')) {
                Employee::whereIn('id', $request->no_meal_ids)->update(['has_meal' => false]);
            }

            return response()->json([
                'success' => true,
                'message' => 'تم حفظ التغييرات بنجاح'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in updateMeals: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

   public function getEmployeesByFilter(Request $request)
{
    try {
        $departmentId = $request->get('department_id');
        $projectId = $request->get('project_id');

        $user = Auth::user();
        $userProjects = $user->projects()->pluck('project_id')->toArray();

        // 🔥 بناء الاستعلام مع فلترة مشاريع المستخدم
        $employees = Employee::with(['department', 'project'])
            ->whereIn('project_id', $userProjects) // 🔥 أهم نقطة
            ->where(function($query) {
                $query->where('is_active', true);
                
                $query->orWhere(function($subQuery) {
                    $startDate = now()->subMonth()->startOfMonth();
                    $endDate   = now()->endOfMonth();
                    
                    $subQuery->where('is_active', false)
                             ->where('work_end_date', '>=', $startDate)
                             ->where('work_end_date', '<=', $endDate);
                });
            })
            ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
            ->when($projectId, fn($q) => $q->where('project_id', $projectId))
            ->orderBy('name')
            ->get();

        $hasMeal = $employees->where('has_meal', true)->values();
        $noMeal = $employees->where('has_meal', false)->values();
        
        $mealAmounts = [];
        if ($projectId) {
            $settings = MealSetting::where('project_id', $projectId)->get();
            foreach ($settings as $setting) {
                $mealAmounts[$setting->currency] = $setting->meal_amount;
            }
        }

        return response()->json([
            'hasMeal' => $hasMeal,
            'noMeal' => $noMeal,
            'mealAmounts' => $mealAmounts,
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error in getEmployeesByFilter: ' . $e->getMessage());
        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
}
    
    public function getMealSettings(Request $request)
    {
        try {
            $projectId = $request->get('project_id');
            
            if (!$projectId) {
                return response()->json(['settings' => []]);
            }
            
            $settings = MealSetting::where('project_id', $projectId)->get();
            
            $result = [];
            foreach ($settings as $setting) {
                $result[$setting->currency] = $setting->meal_amount;
            }
            
            return response()->json(['settings' => $result]);
            
        } catch (\Exception $e) {
            Log::error('Error in getMealSettings: ' . $e->getMessage());
            return response()->json([
                'settings' => [],
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function saveMealSettings(Request $request)
    {
        try {
            $request->validate([
                'project_id' => 'required|exists:projects,id',
                'settings' => 'required|array',
                'settings.*.currency' => 'required|string',
                'settings.*.amount' => 'required|numeric|min:0',
            ]);
            
            $projectId = $request->project_id;
            
            foreach ($request->settings as $setting) {
                if (($setting['currency'] ?? '') !== 'LYD') {
                    continue;
                }
                MealSetting::updateOrCreate(
                    [
                        'project_id' => $projectId,
                        'currency' => 'LYD',
                    ],
                    [
                        'meal_amount' => $setting['amount'],
                    ]
                );
            }

            MealSetting::updateOrCreate(
                [
                    'project_id' => $projectId,
                    'currency' => 'USD',
                ],
                [
                    'meal_amount' => 0,
                ]
            );
            
            return response()->json(['success' => true, 'message' => 'تم حفظ الأسعار بنجاح']);
            
        } catch (\Exception $e) {
            Log::error('Error in saveMealSettings: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
}