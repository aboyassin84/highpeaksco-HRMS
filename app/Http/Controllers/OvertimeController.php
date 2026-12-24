<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\OvertimeRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OvertimeController extends Controller
{
    /**
     * عرض صفحة إدخال ساعات الإضافي
     */
    public function overtimeReport(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (empty($projectIds)) {
            return redirect()->route('employees.index')->with('error', 'غير مصرح لك بعرض هذا التقرير 🚫');
        }

        $projects = Project::whereIn('id', $projectIds)->get();
        
        $selectedProjectId = $request->get('project_id');
        $selectedMonth = $request->get('month', date('Y-m'));
        $selectedProject = null;
        $employees = collect();
        $existingRecords = collect();

        if ($selectedProjectId) {
            $selectedProject = Project::find($selectedProjectId);
            if ($selectedProject && in_array($selectedProject->id, $projectIds)) {
                // جلب الموظفين للمشروع المحدد
                $employees = Employee::with(['department'])
                    ->where('project_id', $selectedProjectId)
                    ->where('is_active', true)
                    ->orderBy('name', 'asc')
                    ->get();

                // جلب البيانات المحفوظة مسبقاً
                $existingRecords = OvertimeRecord::with('employee')
                    ->where('project_id', $selectedProjectId)
                    ->where('overtime_month', $selectedMonth . '-01')
                    ->get()
                    ->groupBy('employee_id');
            }
        }

        return view('overtime-report', compact(
            'employees', 
            'projects', 
            'selectedProject',
            'selectedMonth',
            'existingRecords'
        ));
    }

    /**
     * حفظ ساعات الإضافي والمكافآت
     */
    public function saveOvertime(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (empty($projectIds)) {
            return redirect()->back()->with('error', 'غير مصرح لك بحفظ ساعات الإضافي 🚫');
        }

        $projectId = $request->input('project_id');
        if (!in_array($projectId, $projectIds)) {
            return redirect()->back()->with('error', 'غير مصرح لك بحفظ ساعات الإضافي لهذا المشروع 🚫');
        }

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'overtime_month' => 'required|date_format:Y-m',
            'employees' => 'required|array|min:1',
            'employees.*.id' => 'required|exists:employees,id',
            'employees.*.regular_overtime' => 'nullable|numeric|min:0',
            'employees.*.special_overtime' => 'nullable|numeric|min:0',
            'employees.*.bonuses' => 'nullable|array',
            'employees.*.bonuses.*.amount' => 'required|numeric|min:0',
            'employees.*.bonuses.*.currency' => 'required|in:LYD,USD',
            'employees.*.bonuses.*.reason' => 'required|string|max:3000',
        ]);

        $overtimeMonth = $request->input('overtime_month') . '-01';
        $savedOvertimeCount = 0;
        $savedBonusCount = 0;

        try {
            foreach ($request->input('employees') as $employeeData) {
                $employeeId = $employeeData['id'];
                
                // التأكد من أن الموظف ينتمي للمشروع المسموح
                $employee = Employee::where('id', $employeeId)
                    ->where('project_id', $projectId)
                    ->first();
                    
                if (!$employee) {
                    continue;
                }

                $regularOvertime = isset($employeeData['regular_overtime']) ? floatval($employeeData['regular_overtime']) : 0;
                $specialOvertime = isset($employeeData['special_overtime']) ? floatval($employeeData['special_overtime']) : 0;
                $bonuses = $employeeData['bonuses'] ?? [];

                // ✅ حفظ/تحديث ساعات الإضافي (سجل واحد فقط لكل موظف)
                if ($regularOvertime > 0 || $specialOvertime > 0) {
                    OvertimeRecord::updateOrCreate(
                        [
                            'employee_id' => $employeeId,
                            'project_id' => $projectId,
                            'overtime_month' => $overtimeMonth,
                            'has_bonus' => false,
                        ],
                        [
                            'regular_overtime_hours' => $regularOvertime,
                            'special_overtime_hours' => $specialOvertime,
                            'total_overtime_hours' => $regularOvertime + $specialOvertime,
                            'bonus_amount' => 0,
                            'bonus_currency' => 'LYD',
                            'bonus_reason' => null,
                            'bonus_unique_id' => null,
                            'created_by' => $user->id,
                        ]
                    );
                    $savedOvertimeCount++;
                } else {
                    // حذف سجل الإضافي إذا كانت القيم صفر
                    OvertimeRecord::where([
                        'employee_id' => $employeeId,
                        'project_id' => $projectId,
                        'overtime_month' => $overtimeMonth,
                        'has_bonus' => false,
                    ])->delete();
                }

                // ✅ حفظ المكافآت - كل مكافأة كسجل منفصل
                // أولاً: حذف جميع المكافآت القديمة لهذا الموظف
                OvertimeRecord::where([
                    'employee_id' => $employeeId,
                    'project_id' => $projectId,
                    'overtime_month' => $overtimeMonth,
                    'has_bonus' => true,
                ])->delete();

                // ثانياً: إضافة المكافآت الجديدة
                $bonusIndex = 0;
                foreach ($bonuses as $bonusData) {
                    if (!empty($bonusData['amount']) && floatval($bonusData['amount']) > 0) {
                        $bonusIndex++;
                        
                        // إنشاء معرف فريد للمكافأة
                        $bonusUniqueId = 'bonus_' . $employeeId . '_' . $bonusIndex . '_' . time();
                        
                        OvertimeRecord::create([
                            'employee_id' => $employeeId,
                            'project_id' => $projectId,
                            'overtime_month' => $overtimeMonth,
                            'has_bonus' => true,
                            'regular_overtime_hours' => 0,
                            'special_overtime_hours' => 0,
                            'total_overtime_hours' => 0,
                            'bonus_amount' => floatval($bonusData['amount']),
                            'bonus_currency' => $bonusData['currency'],
                            'bonus_reason' => $bonusData['reason'],
                            'bonus_unique_id' => $bonusUniqueId,
                            'created_by' => $user->id,
                        ]);
                        $savedBonusCount++;
                    }
                }
            }

            // ✅ رسالة نجاح مفصلة
            $message = '';
            if ($savedOvertimeCount > 0) {
                $message .= "تم حفظ ساعات الإضافي لـ {$savedOvertimeCount} موظف ✅ ";
            }
            if ($savedBonusCount > 0) {
                $message .= "تم حفظ {$savedBonusCount} مكافأة 💰";
            }
            
            if (empty($message)) {
                return redirect()->back()->with('warning', 'لم يتم حفظ أي بيانات. يرجى التأكد من إدخال ساعات إضافية أو مكافآت ❗');
            }

            return redirect()->back()->with('success', trim($message));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage() . ' 🚫');
        }
    }

    /**
     * عرض تقرير المدير - كل الإضافي المسجل
     */
    public function managerReport(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (empty($projectIds)) {
            return redirect()->route('employees.index')->with('error', 'غير مصرح لك بعرض هذا التقرير 🚫');
        }

        $projects = Project::whereIn('id', $projectIds)->get();
        $selectedProjectId = $request->get('project_id');
        $selectedMonth = $request->get('month', date('Y-m'));
        
        $overtimeRecords = collect();
        $summary = [
            'total_employees' => 0,
            'total_regular_hours' => 0,
            'total_special_hours' => 0,
            'total_bonuses' => 0,
            'total_bonus_amount' => 0,
        ];

        if ($selectedMonth) {
            $query = OvertimeRecord::with(['employee', 'project'])
                ->where('overtime_month', $selectedMonth . '-01')
                ->whereIn('project_id', $projectIds);

            if ($selectedProjectId && $selectedProjectId !== '') {
                if (in_array($selectedProjectId, $projectIds)) {
                    $query->where('project_id', $selectedProjectId);
                }
            }

            $overtimeRecords = $query->get();

            // حساب الإحصائيات
            $summary['total_employees'] = $overtimeRecords->where('has_bonus', false)->unique('employee_id')->count();
            $summary['total_regular_hours'] = $overtimeRecords->where('has_bonus', false)->sum('regular_overtime_hours');
            $summary['total_special_hours'] = $overtimeRecords->where('has_bonus', false)->sum('special_overtime_hours');
            $summary['total_bonuses'] = $overtimeRecords->where('has_bonus', true)->count();
            $summary['total_bonus_amount'] = $overtimeRecords->where('has_bonus', true)->sum('bonus_amount');
        }

        return view('overtime-manager-report', compact(
            'projects',
            'selectedProjectId',
            'selectedMonth',
            'overtimeRecords',
            'summary'
        ));
    }

    /**
     * حذف سجل إضافي أو مكافأة
     */
    public function deleteRecord($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $record = OvertimeRecord::find($id);
        
        if (!$record) {
            return redirect()->back()->with('error', 'السجل غير موجود 🚫');
        }

        // التحقق من الصلاحيات
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($record->project_id, $projectIds) && !$user->hasRole('مدير')) {
            return redirect()->back()->with('error', 'غير مصرح لك بحذف هذا السجل 🚫');
        }

        try {
            $record->delete();
            return redirect()->back()->with('success', 'تم حذف السجل بنجاح ✅');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحذف: ' . $e->getMessage() . ' 🚫');
        }
    }
}