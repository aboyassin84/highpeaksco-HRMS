<?php

namespace App\Http\Controllers;

use App\Models\DeletedEmployeePenalty;
use App\Models\DeletedEmployeeBonus;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DeletedRecordsController extends Controller
{
    /**
     * عرض السجلات المحذوفة مع إمكانية التصفية
     */
    public function index(Request $request)
    {
        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            
            // جلب المشاريع المتاحة للمستخدم
            $projectIds = $user->projects()->pluck('project_id')->toArray();
            $projectIds = is_array($projectIds) ? $projectIds : [];
            
            $projects = Project::whereIn('id', $projectIds)->select('id', 'name')->get();
            
            // الحصول على معاملات التصفية
            $selectedProjectId = $request->input('project_id');
            $selectedDepartmentId = $request->input('department_id', 'all');
            $selectedEmployeeId = $request->input('employee_id');
            $recordType = $request->input('record_type', 'all');
            $month = $request->input('month', Carbon::now()->format('Y-m'));
            
            // التحقق من صلاحية المشروع المحدد
            if (!$selectedProjectId || !in_array($selectedProjectId, $projectIds)) {
                $selectedProjectId = !empty($projectIds) ? $projectIds[0] : null;
            }
            
            // جلب الأقسام المتاحة
            $departments = collect([]);
            $employees = collect([]);
            $deletedPenalties = collect([]);
            $deletedBonuses = collect([]);
            
            if ($selectedProjectId) {
                $departments = Department::whereIn('id', function ($query) use ($selectedProjectId) {
                    $query->select('department_id')
                        ->from('employees')
                        ->where('project_id', $selectedProjectId)
                        ->whereNotNull('department_id')
                        ->distinct();
                })->select('id', 'name')->get();
                
                // جلب الموظفين
                $employeesQuery = Employee::where('project_id', $selectedProjectId);
                
                if ($selectedDepartmentId && $selectedDepartmentId !== 'all') {
                    $employeesQuery->where('department_id', $selectedDepartmentId);
                }
                
                $employees = $employeesQuery->select('id', 'name')->get();
                
                // جلب الخصومات والمكافآت المحذوفة
                $startOfMonth = Carbon::parse($month)->startOfMonth();
                $endOfMonth = Carbon::parse($month)->endOfMonth();
                
                // جلب الخصومات المحذوفة
                if ($recordType === 'all' || $recordType === 'penalties') {
                    $penaltiesQuery = DeletedEmployeePenalty::with([
                        'employee' => function($query) {
                            $query->select('id', 'name');
                        },
                        'deletedBy' => function($query) {
                            $query->select('id', 'name');
                        },
                        'penalty'
                    ])
                    ->whereBetween('applied_date', [$startOfMonth, $endOfMonth])
                    ->whereHas('employee', function ($query) use ($selectedProjectId, $selectedDepartmentId) {
                        $query->where('project_id', $selectedProjectId);
                        if ($selectedDepartmentId && $selectedDepartmentId !== 'all') {
                            $query->where('department_id', $selectedDepartmentId);
                        }
                    });
                    
                    if ($selectedEmployeeId) {
                        $penaltiesQuery->where('employee_id', $selectedEmployeeId);
                    }
                    
                    $deletedPenalties = $penaltiesQuery->get();
                }
                
                // جلب المكافآت المحذوفة
                if ($recordType === 'all' || $recordType === 'bonuses') {
                    $bonusesQuery = DeletedEmployeeBonus::with([
                        'employee' => function($query) {
                            $query->select('id', 'name');
                        },
                        'deletedBy' => function($query) {
                            $query->select('id', 'name');
                        }
                    ])
                    ->whereBetween('applied_date', [$startOfMonth, $endOfMonth])
                    ->whereHas('employee', function ($query) use ($selectedProjectId, $selectedDepartmentId) {
                        $query->where('project_id', $selectedProjectId);
                        if ($selectedDepartmentId && $selectedDepartmentId !== 'all') {
                            $query->where('department_id', $selectedDepartmentId);
                        }
                    });
                    
                    if ($selectedEmployeeId) {
                        $bonusesQuery->where('employee_id', $selectedEmployeeId);
                    }
                    
                    $deletedBonuses = $bonusesQuery->get();
                }
            }
            
            // حساب الإجماليات
            $totalDeletedPenalties = $deletedPenalties->sum('amount');
            $totalDeletedBonuses = $deletedBonuses->sum('amount');
            $totalDeletedRecords = $deletedPenalties->count() + $deletedBonuses->count();
            
            return view('deleted_records', compact(
                'projects',
                'departments',
                'employees',
                'deletedPenalties',
                'deletedBonuses',
                'selectedProjectId',
                'selectedDepartmentId',
                'selectedEmployeeId',
                'recordType',
                'month',
                'totalDeletedPenalties',
                'totalDeletedBonuses',
                'totalDeletedRecords'
            ));
            
        } catch (\Exception $e) {
            Log::error('Error in deleted records report: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return back()->with('error', 'حدث خطأ أثناء جلب التقرير. يرجى المحاولة مرة أخرى.');
        }
    }
    
    /**
 * تحديث سبب الحذف لسجل محذوف
 */
public function updateReason(Request $request)
{
    try {
        $validated = $request->validate([
            'record_id' => 'required|integer',
            'record_type' => 'required|in:penalty,bonus',
            'deletion_reason' => 'required|string|max:500'
        ]);

        if ($validated['record_type'] === 'penalty') {
            $record = DeletedEmployeePenalty::findOrFail($validated['record_id']);
        } else {
            $record = DeletedEmployeeBonus::findOrFail($validated['record_id']);
        }

        $record->deletion_reason = $validated['deletion_reason'];
        $record->save();

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث سبب الحذف بنجاح'
        ]);

    } catch (\Exception $e) {
        Log::error('Error updating deletion reason: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء تحديث سبب الحذف'
        ], 500);
    }
}
}