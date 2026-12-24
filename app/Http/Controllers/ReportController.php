<?php

namespace App\Http\Controllers;

use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\Attendance;
use App\Models\Project;
use App\Models\Payroll;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\DeletedEmployeePenalty;
use App\Models\DeletedEmployeeBonus;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\DeletionRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    /**
     * عرض تقرير الخصومات والمكافآت مع دعم العملات
     */
    public function penaltiesAndBonuses(Request $request)
    {
        try {
            /** @var User $user */
            $user = Auth::user();
            $projectIds = $user->projects()->pluck('project_id')->toArray();
            $projectIds = is_array($projectIds) ? $projectIds : [];

            // جلب المشاريع المتاحة للمستخدم
            $projects = Project::whereIn('id', $projectIds)->select('id', 'name')->get();

            // الحصول على project_id من الطلب
            $selectedProjectId = $request->input('project_id');
            if (!$selectedProjectId || !in_array($selectedProjectId, $projectIds)) {
                if (!empty($projectIds)) {
                    $selectedProjectId = $projectIds[0];
                } else {
                    return view('penalties_and_bonuses', [
                        'projects' => [],
                        'employees' => [],
                        'penalties' => collect(),
                        'bonuses' => collect(),
                        'deletedPenalties' => collect(),
                        'deletedBonuses' => collect(),
                        'summary' => [],
                        'month' => $request->input('month', Carbon::now()->format('Y-m')),
                        'selectedEmployeeId' => null,
                        'selectedProjectId' => null,
                        'selectedDepartmentId' => 'all',
                        'departments' => collect(),
                        'isMonthLocked' => false,
                        'totalPenaltiesData' => [
                            'LYD' => [
                                'total_penalties' => 0,
                                'exempted_penalties' => 0,
                                'net_applied_penalties' => 0
                            ],
                            'USD' => [
                                'total_penalties' => 0,
                                'exempted_penalties' => 0,
                                'net_applied_penalties' => 0
                            ]
                        ]
                    ])->with('error', 'لا توجد مشاريع متاحة لك.');
                }
            }
            
            // جلب الأقسام
            $departments = Department::whereIn('id', function ($query) use ($projectIds, $selectedProjectId) {
                $query->select('department_id')
                    ->from('employees')
                    ->where('project_id', $selectedProjectId)
                    ->whereNotNull('department_id')
                    ->distinct();
            })->select('id', 'name')->get();
            
            // ⭐ استخدام نظام الفلتر الجديد
$selectedDepartmentFilter = $request->input('department_filter', 'all');

// للتوافق مع الكود القديم، نحول department_filter إلى department_id إذا لزم الأمر
$selectedDepartmentId = 'all';
if ($selectedDepartmentFilter !== 'all' && !str_starts_with($selectedDepartmentFilter, 'dept_') 
    && !in_array($selectedDepartmentFilter, ['operational_only', 'except_operational'])) {
    $selectedDepartmentId = $selectedDepartmentFilter;
}
            $selectedCurrency = $request->input('currency', 'all');

            // الشهر
            $month = $request->input('month', Carbon::now()->format('Y-m'));
            if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
                $month = Carbon::now()->format('Y-m');
            }

            $selectedEmployeeId = $request->input('employee_id');
            $startOfMonth = Carbon::parse($month)->startOfMonth();
            $endOfMonth = Carbon::parse($month)->endOfMonth();

            // جلب الموظفين
            $employeesQuery = Employee::where('project_id', $selectedProjectId);

// ⭐ تطبيق فلتر الأقسام الجديد
if ($selectedDepartmentFilter !== 'all') {
    if ($selectedDepartmentFilter === 'operational_only') {
        $employeesQuery->whereHas('department', function ($deptQ) {
            $deptQ->where('name', 'like', '%القوة التشغيلية و العمالة%');
        });
    } elseif ($selectedDepartmentFilter === 'except_operational') {
        $employeesQuery->whereHas('department', function ($deptQ) {
            $deptQ->where('name', 'not like', '%القوة التشغيلية و العمالة%');
        });
    } elseif (str_starts_with($selectedDepartmentFilter, 'dept_')) {
        $selectedDeptId = str_replace('dept_', '', $selectedDepartmentFilter);
        $employeesQuery->where('department_id', $selectedDeptId);
    }
}
            
            if ($selectedCurrency && $selectedCurrency !== 'all') {
                $employeesQuery->where('currency', $selectedCurrency);
            }
            
            $employees = $employeesQuery->with([
                'shift',
                'department:id,name',
            ])
            ->select('id', 'name', 'job_number', 'base_salary', 'currency', 'shift_id', 'hire_date', 'department_id')
            ->get();

            // جلب الخصومات الحالية
            $penaltiesQuery = EmployeePenalty::query()
    ->whereBetween('applied_date', [$startOfMonth, $endOfMonth])
    ->whereHas('employee', function ($query) use ($selectedProjectId, $selectedDepartmentFilter, $selectedCurrency) {
        $query->where('project_id', $selectedProjectId);
        
        // ⭐ تطبيق فلتر الأقسام الجديد
        if ($selectedDepartmentFilter !== 'all') {
            if ($selectedDepartmentFilter === 'operational_only') {
                $query->whereHas('department', function ($deptQ) {
                    $deptQ->where('name', 'like', '%القوة التشغيلية و العمالة%');
                });
            } elseif ($selectedDepartmentFilter === 'except_operational') {
                $query->whereHas('department', function ($deptQ) {
                    $deptQ->where('name', 'not like', '%القوة التشغيلية و العمالة%');
                });
            } elseif (str_starts_with($selectedDepartmentFilter, 'dept_')) {
                $selectedDeptId = str_replace('dept_', '', $selectedDepartmentFilter);
                $query->where('department_id', $selectedDeptId);
            }
        }
        
        if ($selectedCurrency && $selectedCurrency !== 'all') {
            $query->where('currency', $selectedCurrency);
        }
    })
    ->with(['employee' => function ($query) {
        $query->select('id', 'name', 'job_number', 'department_id', 'currency')
              ->with('department:id,name');
    }, 'penalty', 'attendance']);
            
            if ($selectedEmployeeId) {
                $penaltiesQuery->where('employee_id', $selectedEmployeeId);
            }
            $penalties = $penaltiesQuery->get();

            // جلب المكافآت الحالية
            $bonusesQuery = EmployeeBonus::query()
    ->whereBetween('applied_date', [$startOfMonth, $endOfMonth])
    ->whereHas('employee', function ($query) use ($selectedProjectId, $selectedDepartmentFilter, $selectedCurrency) {
        $query->where('project_id', $selectedProjectId);
        
        // ⭐ تطبيق فلتر الأقسام الجديد
        if ($selectedDepartmentFilter !== 'all') {
            if ($selectedDepartmentFilter === 'operational_only') {
                $query->whereHas('department', function ($deptQ) {
                    $deptQ->where('name', 'like', '%القوة التشغيلية و العمالة%');
                });
            } elseif ($selectedDepartmentFilter === 'except_operational') {
                $query->whereHas('department', function ($deptQ) {
                    $deptQ->where('name', 'not like', '%القوة التشغيلية و العمالة%');
                });
            } elseif (str_starts_with($selectedDepartmentFilter, 'dept_')) {
                $selectedDeptId = str_replace('dept_', '', $selectedDepartmentFilter);
                $query->where('department_id', $selectedDeptId);
            }
        }
        
        if ($selectedCurrency && $selectedCurrency !== 'all') {
            $query->where('currency', $selectedCurrency);
        }
    })
    ->with(['employee' => function ($query) {
        $query->select('id', 'name', 'job_number', 'department_id', 'currency')
              ->with('department:id,name');
    }]);
            
            if ($selectedEmployeeId) {
                $bonusesQuery->where('employee_id', $selectedEmployeeId);
            }
            $bonuses = $bonusesQuery->get();

            // جلب بيانات الحضور
            $attendancesQuery = Attendance::query()
    ->whereBetween('date', [$startOfMonth, $endOfMonth])
    ->whereHas('employee', function ($query) use ($selectedProjectId, $selectedDepartmentFilter, $selectedCurrency) {
        $query->where('project_id', $selectedProjectId);
        
        // ⭐ تطبيق فلتر الأقسام الجديد
        if ($selectedDepartmentFilter !== 'all') {
            if ($selectedDepartmentFilter === 'operational_only') {
                $query->whereHas('department', function ($deptQ) {
                    $deptQ->where('name', 'like', '%القوة التشغيلية و العمالة%');
                });
            } elseif ($selectedDepartmentFilter === 'except_operational') {
                $query->whereHas('department', function ($deptQ) {
                    $deptQ->where('name', 'not like', '%القوة التشغيلية و العمالة%');
                });
            } elseif (str_starts_with($selectedDepartmentFilter, 'dept_')) {
                $selectedDeptId = str_replace('dept_', '', $selectedDepartmentFilter);
                $query->where('department_id', $selectedDeptId);
            }
        }
        
        if ($selectedCurrency && $selectedCurrency !== 'all') {
            $query->where('currency', $selectedCurrency);
        }
    });
            
            if ($selectedEmployeeId) {
                $attendancesQuery->where('employee_id', $selectedEmployeeId);
            }
            $attendances = $attendancesQuery
                ->select('employee_id', 'late_minutes', 'overtime_minutes')
                ->get();

            // جلب الخصومات المحذوفة
            $deletedPenaltiesQuery = DeletedEmployeePenalty::query()
    ->whereBetween('applied_date', [$startOfMonth, $endOfMonth])
    ->whereHas('employee', function ($query) use ($selectedProjectId, $selectedDepartmentFilter, $selectedCurrency) {
        $query->where('project_id', $selectedProjectId);
        
        // ⭐ تطبيق فلتر الأقسام الجديد
        if ($selectedDepartmentFilter !== 'all') {
            if ($selectedDepartmentFilter === 'operational_only') {
                $query->whereHas('department', function ($deptQ) {
                    $deptQ->where('name', 'like', '%القوة التشغيلية و العمالة%');
                });
            } elseif ($selectedDepartmentFilter === 'except_operational') {
                $query->whereHas('department', function ($deptQ) {
                    $deptQ->where('name', 'not like', '%القوة التشغيلية و العمالة%');
                });
            } elseif (str_starts_with($selectedDepartmentFilter, 'dept_')) {
                $selectedDeptId = str_replace('dept_', '', $selectedDepartmentFilter);
                $query->where('department_id', $selectedDeptId);
            }
        }
        
        if ($selectedCurrency && $selectedCurrency !== 'all') {
            $query->where('currency', $selectedCurrency);
        }
    })
    ->with(['employee' => function ($query) {
        $query->select('id', 'name', 'job_number', 'department_id', 'currency')
              ->with('department:id,name');
    }, 'deletedBy' => function($query) {
        $query->select('id', 'name');
    }]);
            
            if ($selectedEmployeeId) {
                $deletedPenaltiesQuery->where('employee_id', $selectedEmployeeId);
            }
            $deletedPenalties = $deletedPenaltiesQuery->get();

            // جلب المكافآت المحذوفة
            $deletedBonusesQuery = DeletedEmployeeBonus::query()
    ->whereBetween('applied_date', [$startOfMonth, $endOfMonth])
    ->whereHas('employee', function ($query) use ($selectedProjectId, $selectedDepartmentFilter, $selectedCurrency) {
        $query->where('project_id', $selectedProjectId);
        
        // ⭐ تطبيق فلتر الأقسام الجديد
        if ($selectedDepartmentFilter !== 'all') {
            if ($selectedDepartmentFilter === 'operational_only') {
                $query->whereHas('department', function ($deptQ) {
                    $deptQ->where('name', 'like', '%القوة التشغيلية و العمالة%');
                });
            } elseif ($selectedDepartmentFilter === 'except_operational') {
                $query->whereHas('department', function ($deptQ) {
                    $deptQ->where('name', 'not like', '%القوة التشغيلية و العمالة%');
                });
            } elseif (str_starts_with($selectedDepartmentFilter, 'dept_')) {
                $selectedDeptId = str_replace('dept_', '', $selectedDepartmentFilter);
                $query->where('department_id', $selectedDeptId);
            }
        }
        
        if ($selectedCurrency && $selectedCurrency !== 'all') {
            $query->where('currency', $selectedCurrency);
        }
    })
    ->with(['employee' => function ($query) {
        $query->select('id', 'name', 'job_number', 'department_id', 'currency')
              ->with('department:id,name');
    }, 'deletedBy' => function($query) {
        $query->select('id', 'name');
    }]);
            
            if ($selectedEmployeeId) {
                $deletedBonusesQuery->where('employee_id', $selectedEmployeeId);
            }
            $deletedBonuses = $deletedBonusesQuery->get();

            // حساب إجماليات الخصومات حسب العملة
            $totalPenaltiesData = [
                'LYD' => [
                    'total_penalties' => $penalties->filter(fn($p) => $p->employee && $p->employee->currency == 'LYD')->sum('amount') + 
                                        $deletedPenalties->filter(fn($p) => $p->employee && $p->employee->currency == 'LYD')->sum('amount'),
                    'exempted_penalties' => $deletedPenalties->filter(fn($p) => $p->employee && $p->employee->currency == 'LYD')->sum('amount'),
                    'net_applied_penalties' => $penalties->filter(fn($p) => $p->employee && $p->employee->currency == 'LYD')->sum('amount')
                ],
                'USD' => [
                    'total_penalties' => $penalties->filter(fn($p) => $p->employee && $p->employee->currency == 'USD')->sum('amount') + 
                                        $deletedPenalties->filter(fn($p) => $p->employee && $p->employee->currency == 'USD')->sum('amount'),
                    'exempted_penalties' => $deletedPenalties->filter(fn($p) => $p->employee && $p->employee->currency == 'USD')->sum('amount'),
                    'net_applied_penalties' => $penalties->filter(fn($p) => $p->employee && $p->employee->currency == 'USD')->sum('amount')
                ]
            ];

            // إنشاء ملخص للموظفين الذين لديهم بيانات فقط
            $summary = [];

            $activeEmployeeIds = $penalties->pluck('employee_id')
                ->merge($deletedPenalties->pluck('employee_id'))
                ->merge($bonuses->pluck('employee_id'))
                ->merge($attendances->pluck('employee_id'))
                ->unique()
                ->filter();

            $activeEmployees = $employees->whereIn('id', $activeEmployeeIds);

            foreach ($activeEmployees as $employee) {
                if ($selectedEmployeeId && $employee->id != $selectedEmployeeId) {
                    continue;
                }

                $employeePenalties = $penalties->where('employee_id', $employee->id);
                $employeeDeletedPenalties = $deletedPenalties->where('employee_id', $employee->id);
                $employeeBonuses = $bonuses->where('employee_id', $employee->id);
                $employeeAttendances = $attendances->where('employee_id', $employee->id);

                $totalLateDays = $employeeAttendances->where('late_minutes', '>', 15)->count();
                $totalOvertimeHours = $employeeAttendances->sum('overtime_minutes') / 60;
                $totalPenaltiesEmployee = $employeePenalties->sum('amount');
                $totalBonusesEmployee = $employeeBonuses->sum('amount');

                // حساب أيام الغياب من سجلات الخصومات
                $totalAbsenceDays = 0;
                foreach ($employeePenalties as $penalty) {
                    if (strpos($penalty->notes, 'غياب بخصم:') !== false) {
                        preg_match('/غياب بخصم: (\d+) يوم/', $penalty->notes, $matches);
                        $totalAbsenceDays += isset($matches[1]) ? (int)$matches[1] : 0;
                    }
                }

                // حساب الخصومات المعفاة للموظف
                $exemptedPenaltiesEmployee = $employeeDeletedPenalties->sum('amount');

                // صافي الخصومات المطبقة للموظف
                $netAppliedPenaltiesEmployee = $totalPenaltiesEmployee - $exemptedPenaltiesEmployee;

                // إضافة الموظف إلى الملخص إذا كان لديه بيانات غير صفرية
                if ($totalLateDays > 0 || $totalAbsenceDays > 0 || $totalOvertimeHours > 0 || 
                    $totalPenaltiesEmployee > 0 || $totalBonusesEmployee > 0 || $exemptedPenaltiesEmployee > 0) {
                    $summary[$employee->id] = [
                        'name' => $employee->name,
                        'department_name' => $employee->department->name ?? '-',
                        'job_number' => $employee->job_number,
                        'currency' => $employee->currency ?? 'LYD',
                        'total_late_days' => $totalLateDays,
                        'total_absence_days' => $totalAbsenceDays,
                        'total_overtime_hours' => $totalOvertimeHours,
                        'total_penalties' => $totalPenaltiesEmployee,
                        'exempted_penalties' => $exemptedPenaltiesEmployee,
                        'net_applied_penalties' => $netAppliedPenaltiesEmployee,
                        'total_bonuses' => $totalBonusesEmployee,
                    ];
                }
            }

            $pendingPenaltyIds = [];
            $pendingBonusIds = [];
            if ($penalties->isNotEmpty()) {
                $pendingPenaltyIds = DeletionRequest::query()
                    ->where('requestable_type', EmployeePenalty::class)
                    ->whereIn('requestable_id', $penalties->pluck('id'))
                    ->where('status', 'pending')
                    ->pluck('requestable_id')
                    ->flip()
                    ->all();
            }
            if ($bonuses->isNotEmpty()) {
                $pendingBonusIds = DeletionRequest::query()
                    ->where('requestable_type', EmployeeBonus::class)
                    ->whereIn('requestable_id', $bonuses->pluck('id'))
                    ->where('status', 'pending')
                    ->pluck('requestable_id')
                    ->flip()
                    ->all();
            }

            // جلب حالة القفل للشهر والمشروع المختار
            $isMonthLocked = false;
            
            if ($selectedProjectId && $month) {
                $isMonthLocked = app(\App\Services\ApprovalLockService::class)
                    ->isLocked($selectedProjectId, $month);
            }

            return view('penalties_and_bonuses', compact(
                'projects',
                'employees',
                'penalties',
                'bonuses',
                'deletedPenalties',
                'deletedBonuses',
                'summary',
                'month',
                'selectedEmployeeId',
                'selectedProjectId',
                'selectedDepartmentFilter',
                'selectedDepartmentId',
                'selectedCurrency',
                'departments',
                'isMonthLocked',
                'totalPenaltiesData',
                'pendingPenaltyIds',
                'pendingBonusIds'
            ));
            
        } catch (\Exception $e) {
            Log::error('Error in penalties_and_bonuses report: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء جلب التقرير. يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * تعديل سجل خصم
     */
    public function updatePenalty(Request $request, EmployeePenalty $employeePenalty)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('reports.penalties_and_bonuses')
                ->with('error', 'غير مصرح لك بتعديل الخصومات لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $employee = Employee::findOrFail($employeePenalty->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('reports.penalties_and_bonuses')
                ->with('error', 'غير مصرح لك بتعديل خصم هذا الموظف 🚫');
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'penalty_id' => 'nullable|exists:penalties,id',
            'amount' => 'required|numeric|min:0',
            'applied_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $newEmployee = Employee::findOrFail($request->employee_id);
        if (!in_array($newEmployee->project_id, $projectIds)) {
            return redirect()->route('reports.penalties_and_bonuses')
                ->with('error', 'غير مصرح لك باختيار هذا الموظف 🚫');
        }

        try {
            $employeePenalty->update([
                'employee_id' => $request->employee_id,
                'penalty_id' => $request->penalty_id,
                'amount' => $request->amount,
                'applied_date' => $request->applied_date,
                'notes' => $request->notes,
            ]);

            return redirect()->route('reports.penalties_and_bonuses', [
                'project_id' => $employee->project_id,
                'month' => Carbon::parse($request->applied_date)->format('Y-m')
            ])->with('success', 'تم تعديل الخصم بنجاح');
            
        } catch (\Exception $e) {
            Log::error('Failed to update penalty', [
                'penalty_id' => $employeePenalty->id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تعديل الخصم');
        }
    }

    /**
     * حذف سجل مكافأة مع تسجيله في الجداول المحذوفة
     */
    public function destroyBonus(Request $request, EmployeeBonus $employeeBonus)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return response()->json([
                'success' => false,
                'error' => 'غير مصرح لك بحذف المكافآت لأنك غير مرتبط بأي مشاريع 🚫'
            ], 403);
        }

        $employee = Employee::findOrFail($employeeBonus->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return response()->json([
                'success' => false,
                'error' => 'غير مصرح لك بحذف مكافأة هذا الموظف 🚫'
            ], 403);
        }

        try {
            // تسجيل البيانات في جدول المكافآت المحذوفة قبل الحذف
            DeletedEmployeeBonus::create([
                'original_id' => $employeeBonus->id,
                'employee_id' => $employeeBonus->employee_id,
                'bonus_type' => $employeeBonus->bonus_type,
                'attendance_id' => $employeeBonus->attendance_id,
                'amount' => $employeeBonus->amount,
                'applied_date' => $employeeBonus->applied_date,
                'notes' => $employeeBonus->notes,
                'deleted_by' => $user->id,
                'deleted_at' => now(),
                'deletion_reason' => $request->input('deletion_reason', 'غير محدد')
            ]);

            // حذف السجل الأصلي
            $employeeBonus->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'تم حذف المكافأة بنجاح'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to delete bonus', [
                'bonus_id' => $employeeBonus->id,
                'error' => $e->getMessage(),
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء حذف المكافأة'
            ], 500);
        }
    }

  /**
 * حذف سجل خصم مع تسجيله في الجداول المحذوفة
 */
public function destroyPenalty(Request $request, EmployeePenalty $employeePenalty)
{
    /** @var User $user */
    $user = Auth::user();
    
    // ✅ التحقق من وجود المستخدم أولاً
    if (!$user) {
        return response()->json([
            'success' => false,
            'error' => 'يجب تسجيل الدخول أولاً'
        ], 401);
    }
    
    // ✅ التحقق من الصلاحية باستخدام can()
    if (!$user->can('حذف الخصومات')) {
        return response()->json([
            'success' => false,
            'error' => 'ليس لديك صلاحية حذف الخصومات'
        ], 403);
    }
    
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (empty($projectIds)) {
        return response()->json([
            'success' => false,
            'error' => 'غير مصرح لك بحذف الخصومات لأنك غير مرتبط بأي مشاريع'
        ], 403);
    }

    $employee = Employee::find($employeePenalty->employee_id);
    if (!$employee || !in_array($employee->project_id, $projectIds)) {
        return response()->json([
            'success' => false,
            'error' => 'غير مصرح لك بحذف خصم هذا الموظف'
        ], 403);
    }

    try {
        // تسجيل البيانات في جدول الخصومات المحذوفة قبل الحذف
        DeletedEmployeePenalty::create([
            'original_id' => $employeePenalty->id,
            'employee_id' => $employeePenalty->employee_id,
            'penalty_id' => $employeePenalty->penalty_id,
            'attendance_id' => $employeePenalty->attendance_id,
            'amount' => $employeePenalty->amount,
            'applied_date' => $employeePenalty->applied_date,
            'notes' => $employeePenalty->notes,
            'deleted_by' => $user->id,
            'deleted_at' => now(),
            'deletion_reason' => $request->input('deletion_reason', 'غير محدد')
        ]);

        // حذف السجل الأصلي
        $employeePenalty->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'تم حذف الخصم بنجاح'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Failed to delete penalty', [
            'penalty_id' => $employeePenalty->id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'error' => 'حدث خطأ أثناء حذف الخصم: ' . $e->getMessage()
        ], 500);
    }
}
    /**
     * تعديل سجل مكافأة
     */
    public function updateBonus(Request $request, EmployeeBonus $employeeBonus)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('reports.penalties_and_bonuses')
                ->with('error', 'غير مصرح لك بتعديل المكافآت لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $employee = Employee::findOrFail($employeeBonus->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('reports.penalties_and_bonuses')
                ->with('error', 'غير مصرح لك بتعديل مكافأة هذا الموظف 🚫');
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'bonus_type' => 'required|in:overtime,holiday,manual',
            'amount' => 'required|numeric|min:0',
            'applied_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $newEmployee = Employee::findOrFail($request->employee_id);
        if (!in_array($newEmployee->project_id, $projectIds)) {
            return redirect()->route('reports.penalties_and_bonuses')
                ->with('error', 'غير مصرح لك باختيار هذا الموظف 🚫');
        }

        try {
            $employeeBonus->update([
                'employee_id' => $request->employee_id,
                'bonus_type' => $request->bonus_type,
                'amount' => $request->amount,
                'applied_date' => $request->applied_date,
                'notes' => $request->notes,
            ]);

            return redirect()->route('reports.penalties_and_bonuses', [
                'project_id' => $employee->project_id,
                'month' => Carbon::parse($request->applied_date)->format('Y-m')
            ])->with('success', 'تم تعديل المكافأة بنجاح');
            
        } catch (\Exception $e) {
            Log::error('Failed to update bonus', [
                'bonus_id' => $employeeBonus->id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تعديل المكافأة');
        }
    }

    /**
     * إضافة مكافأة ساعات إضافية
     */
    public function addOvertimeBonus(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        if (empty($projectIds)) {
            return redirect()->route('reports.penalties_and_bonuses', ['month' => Carbon::parse($request->applied_date)->format('Y-m')])
                ->with('error', 'غير مصرح لك بإضافة مكافأة لأنك غير مرتبط بأي مشاريع 🚫');
        }
        
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'hours' => 'required|numeric|min:0.5',
            'percentage' => 'required|numeric|in:1,1.5,2,2.5',
            'applied_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        
        $employee = Employee::with('shift')->findOrFail($request->employee_id);
        
        // التحقق من أن تاريخ التطبيق ليس قبل تاريخ التعيين
        if ($employee->hire_date && Carbon::parse($request->applied_date)->lt(Carbon::parse($employee->hire_date))) {
            return redirect()->route('reports.penalties_and_bonuses', [
                'employee_id' => $request->employee_id,
                'month' => Carbon::parse($request->applied_date)->format('Y-m'),
            ])->with('error', 'لا يمكن تطبيق المكافأة بتاريخ أقدم من تاريخ تعيين الموظف.');
        }

        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('reports.penalties_and_bonuses', ['month' => Carbon::parse($request->applied_date)->format('Y-m')])
                ->with('error', 'غير مصرح لك بإضافة مكافأة لهذا الموظف 🚫');
        }
        
        $month = Carbon::parse($request->applied_date)->format('Y-m');

        // حساب قيمة المكافأة
        if (!$employee->shift || !$employee->shift->hours || $employee->shift->hours <= 0) {
            return redirect()->route('reports.penalties_and_bonuses', [
                'employee_id' => $request->employee_id,
                'month' => $month,
            ])->with('error', 'لا يمكن إضافة مكافأة ساعات إضافية لأن الموظف ليس لديه شيفت محدد.');
        }
        
        $shiftHours = $employee->shift->hours;
        $hourlyRate = $employee->base_salary / (30 * $shiftHours);
        $hours = $request->hours;
        $bonusAmount = round($hourlyRate * $request->percentage * $hours, 2);

        // إعداد الملاحظات
        $notes = $request->notes;
        if (empty($notes)) {
            $percentageText = $request->percentage * 100;
            $notes = "إجمالى مكافأة الساعات الإضافية ({$hours} ساعة) بنسبة ({$percentageText}%)";
        }

        DB::beginTransaction();
        try {
            EmployeeBonus::create([
                'employee_id' => $employee->id,
                'bonus_type' => 'overtime',
                'attendance_id' => null,
                'amount' => $bonusAmount,
                'applied_date' => $request->applied_date,
                'notes' => $notes,
            ]);
            
            DB::commit();
            
            return redirect()->route('reports.penalties_and_bonuses', [
                'project_id' => $employee->project_id,
                'month' => $month,
                'employee_id' => $employee->id
            ])->with('success', 'تم إضافة مكافأة الساعات الإضافية بنجاح.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Add Overtime Bonus Failed', [
                'error' => $e->getMessage(),
                'employee_id' => $request->employee_id,
                'project_id' => $employee->project_id,
            ]);
            
            return redirect()->route('reports.penalties_and_bonuses', [
                'employee_id' => $request->employee_id,
                'month' => $month,
            ])->with('error', 'فشل إضافة مكافأة الساعات الإضافية. الرجاء المحاولة لاحقًا.');
        }
    }

    /**
     * مقارنة ساعات العمل الإضافي
     */
    public function overtimeComparison(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $projects = Project::whereIn('id', $projectIds)->select('id', 'name')->get();

        $selectedProjectId = $request->input('project_id');
        if (!$selectedProjectId || !in_array($selectedProjectId, $projectIds)) {
            $selectedProjectId = $projectIds[0] ?? null;
        }

        if (!$selectedProjectId) {
            return view('overtime_comparison', [
                'projects' => $projects,
                'employeesData' => [],
                'month' => Carbon::now()->format('Y-m'),
                'selectedProjectId' => null,
                'violatingEmployeesCount' => 0,
                'totalViolationHours' => 0,
            ])->with('error', 'لا توجد مشاريع متاحة.');
        }

        $month = $request->input('month', Carbon::now()->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = Carbon::now()->format('Y-m');
        }

        $start = Carbon::parse($month)->startOfMonth();
        $end = Carbon::parse($month)->endOfMonth();

        $employees = Employee::where('project_id', $selectedProjectId)
            ->with('department')
            ->select('id', 'name', 'department_id', 'employee_type', 'currency')
            ->get();

        $attendances = Attendance::whereBetween('date', [$start, $end])
            ->whereIn('employee_id', $employees->pluck('id'))
            ->get()
            ->groupBy('employee_id');

        $bonuses = EmployeeBonus::where('bonus_type', 'overtime')
            ->whereBetween('applied_date', [$start, $end])
            ->whereIn('employee_id', $employees->pluck('id'))
            ->get()
            ->groupBy('employee_id');

        $employeesData = [];

        foreach ($employees as $emp) {
            // الساعات الفعلية من الحضور
            $actualOvertimeMinutes = $attendances->get($emp->id, collect())->sum('overtime_minutes');
            $actualHours = round($actualOvertimeMinutes / 60, 2);

            // الساعات من المكافآت
            $bonusHours = 0;
            $bonusRecords = $bonuses->get($emp->id, collect());
            foreach ($bonusRecords as $bonus) {
                if (preg_match('/\(([\d.]+)\s*ساعة\)/u', $bonus->notes, $matches)) {
                    $bonusHours += (float) $matches[1];
                }
            }
            $bonusHours = round($bonusHours, 2);

            // تجاهل الموظف إذا لم يكن لديه أي نشاط
            if ($actualHours == 0 && $bonusHours == 0) {
                continue;
            }

            $violation = max(0, $bonusHours - $actualHours);

            $employeesData[] = [
                'employee' => $emp,
                'actual_hours' => $actualHours,
                'bonus_hours' => $bonusHours,
                'violation' => $violation,
                'has_warning' => $bonusHours > $actualHours,
                'currency' => $emp->currency ?? 'LYD'
            ];
        }

        // الترتيب: المتجاوزون أولاً
        usort($employeesData, function ($a, $b) {
            return $b['violation'] <=> $a['violation'];
        });

        // حساب الإحصائيات
        $violatingEmployees = array_filter($employeesData, fn($d) => $d['has_warning']);
        $violatingEmployeesCount = count($violatingEmployees);
        $totalViolationHours = array_sum(array_column($violatingEmployees, 'violation'));
        $totalViolationHours = round($totalViolationHours, 2);

        return view('overtime_comparison', compact(
            'projects',
            'employeesData',
            'month',
            'selectedProjectId',
            'violatingEmployeesCount',
            'totalViolationHours'
        ));
    }

  /**
 * تحويل الغياب إلى إجازة (مع دعم AJAX)
 */
public function convertAbsence(Request $request, EmployeePenalty $employeePenalty)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    // التحقق من أن الخصم هو بالفعل غياب
    $notes = $employeePenalty->notes ?? '';
    $isAbsencePenalty = false;
    
    $patterns = ['غياب بخصم'];
    
    foreach ($patterns as $pattern) {
        if (is_string($notes) && mb_stripos($notes, $pattern) !== false) {
            $isAbsencePenalty = true;
            break;
        }
    }
    
    if (!$isAbsencePenalty) {
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'error' => 'هذا السجل ليس غياباً، لا يمكن تحويله إلى إجازة'
            ], 400);
        }
        return redirect()->back()->with('error', 'هذا السجل ليس غياباً، لا يمكن تحويله إلى إجازة');
    }

    $request->validate([
        'leave_type' => 'required|in:leave,sick_leave,unpaid_leave',
        'leave_date' => 'required|date',
        'notes' => 'nullable|string',
    ]);

    DB::beginTransaction();
    try {
        $leaveDate = Carbon::parse($request->leave_date);
        $originalNotes = $employeePenalty->notes;
        
        // 1. تسجيل خصم الغياب في جدول المحذوفات
        DeletedEmployeePenalty::create([
            'original_id' => $employeePenalty->id,
            'employee_id' => $employeePenalty->employee_id,
            'penalty_id' => $employeePenalty->penalty_id,
            'attendance_id' => $employeePenalty->attendance_id,
            'amount' => $employeePenalty->amount,
            'applied_date' => $employeePenalty->applied_date,
            'notes' => $employeePenalty->notes,
            'deleted_by' => $user->id,
            'deleted_at' => now(),
            'deletion_reason' => 'تحويل إلى إجازة: ' . ($request->notes ?? 'بدون سبب')
        ]);

        // 2. حذف خصم الغياب الأصلي
        $employeePenalty->delete();

        // 3. البحث عن سجل الحضور المرتبط
        $attendance = Attendance::where('employee_id', $employeePenalty->employee_id)
            ->whereDate('date', $leaveDate)
            ->first();

        // 4. إذا لم يوجد سجل حضور، ننشئ واحداً
        if (!$attendance) {
            $attendance = Attendance::create([
                'employee_id' => $employeePenalty->employee_id,
                'date' => $leaveDate,
                'check_in' => null,
                'check_out' => null,
                'status' => $request->leave_type,
                'late_minutes' => 0,
                'absence_minutes' => 0,
                'overtime_minutes' => 0,
                'notes' => 'تحويل من غياب إلى إجازة: ' . ($request->notes ?? $originalNotes),
            ]);
        } else {
            // تحديث سجل الحضور الموجود
            $attendance->update([
                'status' => $request->leave_type,
                'notes' => 'تحويل من غياب إلى إجازة: ' . ($request->notes ?? $originalNotes),
            ]);
            
            // حذف أي خصومات مرتبطة بهذا الحضور
            EmployeePenalty::where('attendance_id', $attendance->id)->delete();
        }

        // 5. تطبيق خصم الإجازة المناسب
        $employee = Employee::find($employeePenalty->employee_id);
        $createdPenalty = null;
        
        if ($employee) {
            $salary = $employee->base_salary > 0 ? $employee->base_salary : 3000;
            $dailyRate = $salary / 30;
            
            $penaltyMultiplierRaw = Setting::getPenaltyMultiplier();
            $validMultipliers = [0.5, 1, 1.5, 2];
            $penaltyMultiplier = in_array($penaltyMultiplierRaw, $validMultipliers) ? (float)$penaltyMultiplierRaw : 1;

            $penaltyAmount = 0;
            $penaltyNotes = '';
            
            switch ($request->leave_type) {
                case 'sick_leave':
                    $sickLeaveDeduction = Setting::getSickLeaveDeduction() / 100;
                    $penaltyAmount = round($dailyRate * $sickLeaveDeduction * $penaltyMultiplier, 2);
                    $penaltyNotes = "إجازة مرضية - خصم " . Setting::getSickLeaveDeduction() . "% من اليوم";
                    break;
                    
                case 'unpaid_leave':
                    $unpaidLeaveDeduction = Setting::getUnpaidLeaveDeduction() / 100;
                    $penaltyAmount = round($dailyRate * $unpaidLeaveDeduction * $penaltyMultiplier, 2);
                    $penaltyNotes = "إجازة بدون مرتب - خصم 100% من اليوم";
                    break;
                    
                case 'leave':
                    $penaltyAmount = 0;
                    $penaltyNotes = "إجازة بمرتب - بدون خصم";
                    break;
            }

            // 6. إنشاء خصم الإجازة إذا لزم الأمر
            if ($penaltyAmount > 0) {
                $createdPenalty = EmployeePenalty::create([
                    'employee_id' => $employee->id,
                    'penalty_id' => null,
                    'attendance_id' => $attendance->id,
                    'amount' => $penaltyAmount,
                    'applied_date' => $leaveDate,
                    'notes' => $penaltyNotes,
                ]);
            }
        }

        DB::commit();
        
        // إحصائيات محدثة لـ AJAX
        $stats = $this->getUpdatedStatistics($request, $employeePenalty->employee_id);
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تحويل الغياب إلى إجازة بنجاح',
                'deleted_penalty_id' => $employeePenalty->id,
                'new_penalty' => $createdPenalty ? [
                    'id' => $createdPenalty->id,
                    'amount' => $createdPenalty->amount,
                    'notes' => $createdPenalty->notes,
                    'applied_date' => $createdPenalty->applied_date
                ] : null,
                'stats' => $stats
            ]);
        }
        
        return redirect()->back()->with('success', 'تم تحويل الغياب إلى إجازة بنجاح');
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Failed to convert absence to leave', [
            'penalty_id' => $employeePenalty->id,
            'error' => $e->getMessage(),
        ]);
        
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء تحويل الغياب إلى إجازة: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->back()->with('error', 'حدث خطأ أثناء تحويل الغياب إلى إجازة: ' . $e->getMessage());
    }
}

/**
 * الحصول على إحصائيات محدثة (لـ AJAX)
 */
private function getUpdatedStatistics($request, $employeeId)
{
    $month = $request->input('month', Carbon::now()->format('Y-m'));
    $startOfMonth = Carbon::parse($month)->startOfMonth();
    $endOfMonth = Carbon::parse($month)->endOfMonth();
    
    // جلب الخصومات المتبقية
    $penalties = EmployeePenalty::whereBetween('applied_date', [$startOfMonth, $endOfMonth])
        ->where('employee_id', $employeeId)
        ->get();
    
    $totalLYD = $penalties->filter(fn($p) => $p->employee && $p->employee->currency == 'LYD')->sum('amount');
    $totalUSD = $penalties->filter(fn($p) => $p->employee && $p->employee->currency == 'USD')->sum('amount');
    
    return [
        'total_penalties_lyd' => $totalLYD,
        'total_penalties_usd' => $totalUSD,
        'net_penalties_lyd' => $totalLYD,
        'net_penalties_usd' => $totalUSD,
        'employees_with_penalties' => EmployeePenalty::whereBetween('applied_date', [$startOfMonth, $endOfMonth])
            ->distinct('employee_id')->count('employee_id')
    ];
}

    /**
     * عرض تقرير الخصومات المفصل حسب النوع
     */
    /**
 * عرض تقرير الخصومات المفصل حسب النوع مع دعم نطاق تواريخ
 */
public function detailedPenaltiesReport(Request $request)
{
    try {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        // جلب المشاريع المتاحة للمستخدم
        $projects = Project::whereIn('id', $projectIds)
            ->where('is_active', true)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        if ($projects->isEmpty()) {
            return view('reports.detailed_penalties', [
                'activeTab' => $request->input('tab', 'penalties'),
                'projects' => collect(),
                'departments' => collect(),
                'projectsDataPenalties' => [],
                'projectsDataBonuses' => [],
                'grandTotalPenalties' => [
                    'absence' => 0,
                    'cumulative_late' => 0,
                    'single_late' => 0,
                    'early_leave' => 0,
                    'sick_leave' => 0,
                    'unpaid_leave' => 0,
                    'other' => 0,
                    'total' => 0,
                    'employees_count' => 0,
                ],
                'grandTotalBonuses' => [
                    'overtime' => 0,
                    'holiday' => 0,
                    'manual' => 0,
                    'total' => 0,
                    'employees_count' => 0,
                ],
                'startDate' => Carbon::now()->startOfMonth()->format('Y-m-d'),
                'endDate' => Carbon::now()->endOfMonth()->format('Y-m-d'),
                'dateRangeLabel' => Carbon::now()->locale('ar')->translatedFormat('F Y'),
                'selectedProjectId' => 'all',
                'selectedDepartmentId' => 'all',
                'selectedPenaltyType' => 'all',
                'selectedBonusType' => 'all',
                'isMonthLocked' => false,
                'error' => 'لا توجد مشاريع متاحة لك'
            ]);
        }

        // جلب تاريخ البداية والنهاية من الطلب
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        
        // إذا لم يتم تحديد تواريخ، استخدم الشهر الحالي
        if (!$startDate || !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }
        
        // التحقق من صحة التواريخ
        $startDateObj = Carbon::parse($startDate);
        $endDateObj = Carbon::parse($endDate);
        
        // إذا كانت البداية بعد النهاية، قم بتبديلهما
        if ($startDateObj->gt($endDateObj)) {
            $temp = $startDate;
            $startDate = $endDate;
            $endDate = $temp;
            $startDateObj = Carbon::parse($startDate);
            $endDateObj = Carbon::parse($endDate);
        }
        
        // إنشاء نص نطاق التاريخ للعرض
        if ($startDateObj->format('Y-m') === $endDateObj->format('Y-m')) {
            $dateRangeLabel = $startDateObj->locale('ar')->translatedFormat('F Y');
        } else {
            $dateRangeLabel = $startDateObj->locale('ar')->translatedFormat('d F Y') . ' - ' . $endDateObj->locale('ar')->translatedFormat('d F Y');
        }
        
        $selectedProjectId = $request->input('project_id', 'all');
        $selectedDepartmentId = $request->input('department_id', 'all');
        $selectedPenaltyType = $request->input('penalty_type', 'all');
        $selectedBonusType = $request->input('bonus_type', 'all');
        $selectedCurrency = $request->input('currency', 'all');
        $activeTab = $request->input('tab', 'penalties');
        
        // إنشاء كائنات التواريخ للاستعلام
        $startDateTime = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();

        // جلب الأقسام للمشروع المحدد
        $departments = collect();
        if ($selectedProjectId !== 'all' && in_array($selectedProjectId, $projectIds)) {
            $departments = Department::whereIn('id', function ($query) use ($selectedProjectId) {
                $query->select('department_id')
                    ->from('employees')
                    ->where('project_id', $selectedProjectId)
                    ->whereNotNull('department_id')
                    ->distinct();
            })->select('id', 'name')->orderBy('name')->get();
        } elseif ($selectedProjectId === 'all') {
            $departments = Department::whereIn('id', function ($query) use ($projectIds) {
                $query->select('department_id')
                    ->from('employees')
                    ->whereIn('project_id', $projectIds)
                    ->whereNotNull('department_id')
                    ->distinct();
            })->select('id', 'name')->orderBy('name')->get();
        }

        // ================================================================
        // 1. جلب بيانات الخصومات (Penalties)
        // ================================================================
        
        // بناء استعلام الخصومات الأساسي
        $penaltiesQuery = EmployeePenalty::query()
            ->whereBetween('applied_date', [$startDateTime, $endDateTime])
            ->with(['employee' => function ($query) {
                $query->select('id', 'name', 'job_number', 'project_id', 'department_id', 'currency')
                      ->with(['project:id,name', 'department:id,name']);
            }, 'penalty']);

        // تطبيق فلتر المشروع للخصومات
        $queryProjectIds = [];
        if ($selectedProjectId !== 'all' && in_array($selectedProjectId, $projectIds)) {
            $queryProjectIds = [$selectedProjectId];
        } else {
            $queryProjectIds = $projectIds;
        }

        if (!empty($queryProjectIds)) {
            $penaltiesQuery->whereHas('employee', function ($query) use ($queryProjectIds, $selectedDepartmentId, $selectedCurrency) {
                $query->whereIn('project_id', $queryProjectIds);
                
                if ($selectedDepartmentId !== 'all') {
                    $query->where('department_id', $selectedDepartmentId);
                }
                
                if ($selectedCurrency !== 'all') {
                    $query->where('currency', $selectedCurrency);
                }
            });
        }

        // جلب الخصومات
        $penalties = $penaltiesQuery->get();

        // تصنيف الخصومات حسب النوع
        $classifiedPenalties = [];
        foreach ($penalties as $penalty) {
            $type = $this->classifyPenalty($penalty->notes ?? '', $penalty->penalty->rule_type ?? null);
            $classifiedPenalties[$type][] = $penalty;
        }

        // تطبيق فلتر نوع الخصم
        if ($selectedPenaltyType !== 'all') {
            $filteredPenalties = collect();
            if (isset($classifiedPenalties[$selectedPenaltyType])) {
                $filteredPenalties = collect($classifiedPenalties[$selectedPenaltyType]);
            }
            $penalties = $filteredPenalties;
        } else {
            $penalties = collect($penalties);
        }

        // تجميع بيانات الخصومات حسب المشروع
        $projectsDataPenalties = [];
        $grandTotalPenalties = [
            'absence' => 0,
            'cumulative_late' => 0,
            'single_late' => 0,
            'early_leave' => 0,
            'sick_leave' => 0,
            'unpaid_leave' => 0,
            'other' => 0,
            'total' => 0,
            'employees_count' => 0,
            'by_currency' => [
                'LYD' => 0,
                'USD' => 0
            ]
        ];

        $groupedByProject = $penalties->groupBy(function($penalty) {
            return $penalty->employee->project_id;
        });

        foreach ($groupedByProject as $projectId => $projectPenalties) {
            $project = $projectPenalties->first()->employee->project;
            if (!$project) continue;

            $projectTotal = [
                'absence' => 0,
                'cumulative_late' => 0,
                'single_late' => 0,
                'early_leave' => 0,
                'sick_leave' => 0,
                'unpaid_leave' => 0,
                'other' => 0,
                'total' => 0,
                'by_currency' => [
                    'LYD' => 0,
                    'USD' => 0
                ]
            ];

            $employeesData = [];

            foreach ($projectPenalties as $penalty) {
                $amount = $penalty->amount;
                $notes = $penalty->notes ?? '';
                $ruleType = $penalty->penalty->rule_type ?? null;
                $currency = $penalty->employee->currency ?? 'LYD';

                $type = $this->classifyPenalty($notes, $ruleType);
                $projectTotal[$type] += $amount;
                $grandTotalPenalties[$type] += $amount;
                $projectTotal['total'] += $amount;
                $grandTotalPenalties['total'] += $amount;
                
                $projectTotal['by_currency'][$currency] += $amount;
                $grandTotalPenalties['by_currency'][$currency] += $amount;

                // بيانات الموظف
                $empId = $penalty->employee_id;
                if (!isset($employeesData[$empId])) {
                    $employeesData[$empId] = [
                        'id' => $empId,
                        'name' => $penalty->employee->name,
                        'job_number' => $penalty->employee->job_number ?? '-',
                        'department' => $penalty->employee->department->name ?? '-',
                        'department_id' => $penalty->employee->department_id,
                        'currency' => $currency,
                        'total' => 0,
                        'penalties' => []
                    ];
                    $grandTotalPenalties['employees_count']++;
                }

                $employeesData[$empId]['penalties'][] = [
                    'date' => Carbon::parse($penalty->applied_date)->format('Y-m-d'),
                    'type' => $this->getPenaltyTypeName($type),
                    'type_key' => $type,
                    'amount' => $amount,
                    'notes' => $penalty->notes
                ];
                $employeesData[$empId]['total'] += $amount;
            }

            // ترتيب الموظفين حسب أعلى خصم
            $employeesData = collect($employeesData)
                ->sortByDesc('total')
                ->values()
                ->toArray();

            $projectsDataPenalties[] = [
                'id' => $projectId,
                'name' => $project->name,
                'totals' => $projectTotal,
                'employees' => $employeesData,
                'employees_count' => count($employeesData)
            ];
        }

        // ترتيب المشاريع حسب الاسم
        usort($projectsDataPenalties, fn($a, $b) => strcmp($a['name'], $b['name']));

        // ================================================================
        // 2. جلب بيانات المكافآت (Bonuses)
        // ================================================================

        // بناء استعلام المكافآت الأساسي
        $bonusesQuery = EmployeeBonus::query()
            ->whereBetween('applied_date', [$startDateTime, $endDateTime])
            ->with(['employee' => function ($query) {
                $query->select('id', 'name', 'job_number', 'project_id', 'department_id', 'currency')
                      ->with(['project:id,name', 'department:id,name']);
            }]);

        // تطبيق فلتر المشروع للمكافآت
        if (!empty($queryProjectIds)) {
            $bonusesQuery->whereHas('employee', function ($query) use ($queryProjectIds, $selectedDepartmentId, $selectedCurrency) {
                $query->whereIn('project_id', $queryProjectIds);
                
                if ($selectedDepartmentId !== 'all') {
                    $query->where('department_id', $selectedDepartmentId);
                }
                
                if ($selectedCurrency !== 'all') {
                    $query->where('currency', $selectedCurrency);
                }
            });
        }

        $bonuses = $bonusesQuery->get();

        // تطبيق فلتر نوع المكافأة
        if ($selectedBonusType !== 'all') {
            $bonuses = $bonuses->filter(function($bonus) use ($selectedBonusType) {
                return $bonus->bonus_type === $selectedBonusType;
            });
        }

        // تجميع بيانات المكافآت حسب المشروع
        $projectsDataBonuses = [];
        $grandTotalBonuses = [
            'overtime' => 0,
            'holiday' => 0,
            'manual' => 0,
            'total' => 0,
            'employees_count' => 0,
            'by_currency' => [
                'LYD' => 0,
                'USD' => 0
            ]
        ];

        $groupedByProjectBonuses = $bonuses->groupBy(function($bonus) {
            return $bonus->employee->project_id;
        });

        foreach ($groupedByProjectBonuses as $projectId => $projectBonuses) {
            $project = $projectBonuses->first()->employee->project;
            if (!$project) continue;

            $projectTotal = [
                'overtime' => 0,
                'holiday' => 0,
                'manual' => 0,
                'total' => 0,
                'by_currency' => [
                    'LYD' => 0,
                    'USD' => 0
                ]
            ];

            $employeesData = [];

            foreach ($projectBonuses as $bonus) {
                $amount = $bonus->amount;
                $bonusType = $bonus->bonus_type;
                $currency = $bonus->employee->currency ?? 'LYD';

                $projectTotal[$bonusType] += $amount;
                $grandTotalBonuses[$bonusType] += $amount;
                $projectTotal['total'] += $amount;
                $grandTotalBonuses['total'] += $amount;
                
                $projectTotal['by_currency'][$currency] += $amount;
                $grandTotalBonuses['by_currency'][$currency] += $amount;

                // بيانات الموظف
                $empId = $bonus->employee_id;
                if (!isset($employeesData[$empId])) {
                    $employeesData[$empId] = [
                        'id' => $empId,
                        'name' => $bonus->employee->name,
                        'job_number' => $bonus->employee->job_number ?? '-',
                        'department' => $bonus->employee->department->name ?? '-',
                        'department_id' => $bonus->employee->department_id,
                        'currency' => $currency,
                        'total' => 0,
                        'bonuses' => []
                    ];
                    $grandTotalBonuses['employees_count']++;
                }

                $employeesData[$empId]['bonuses'][] = [
                    'date' => Carbon::parse($bonus->applied_date)->format('Y-m-d'),
                    'type' => $this->getBonusTypeName($bonusType),
                    'type_key' => $bonusType,
                    'amount' => $amount,
                    'notes' => $bonus->notes
                ];
                $employeesData[$empId]['total'] += $amount;
            }

            // ترتيب الموظفين حسب أعلى مكافأة
            $employeesData = collect($employeesData)
                ->sortByDesc('total')
                ->values()
                ->toArray();

            $projectsDataBonuses[] = [
                'id' => $projectId,
                'name' => $project->name,
                'totals' => $projectTotal,
                'employees' => $employeesData,
                'employees_count' => count($employeesData)
            ];
        }

        // ترتيب المشاريع حسب الاسم
        usort($projectsDataBonuses, fn($a, $b) => strcmp($a['name'], $b['name']));

        // ================================================================
        // 3. جلب حالة القفل
        // ================================================================

        $isMonthLocked = false;
        if ($selectedProjectId !== 'all' && $selectedProjectId) {
            try {
                $lockService = app(\App\Services\ApprovalLockService::class);
                $startMonth = $startDateTime->format('Y-m');
                $endMonth = $endDateTime->format('Y-m');
                
                if ($startMonth === $endMonth) {
                    $isMonthLocked = $lockService->isLocked($selectedProjectId, $startMonth);
                } else {
                    $current = clone $startDateTime;
                    while ($current <= $endDateTime) {
                        $monthKey = $current->format('Y-m');
                        if ($lockService->isLocked($selectedProjectId, $monthKey)) {
                            $isMonthLocked = true;
                            break;
                        }
                        $current->addMonth()->startOfMonth();
                    }
                }
            } catch (\Exception $e) {
                Log::error('Error checking lock status: ' . $e->getMessage());
                $isMonthLocked = false;
            }
        }

        return view('reports.detailed_penalties', compact(
            'projects',
            'departments',
            'projectsDataPenalties',
            'projectsDataBonuses',
            'grandTotalPenalties',
            'grandTotalBonuses',
            'startDate',
            'endDate',
            'dateRangeLabel',
            'selectedProjectId',
            'selectedDepartmentId',
            'selectedPenaltyType',
            'selectedBonusType',
            'selectedCurrency',
            'isMonthLocked',
            'activeTab'
        ));

    } catch (\Exception $e) {
        Log::error('Error in detailedPenaltiesReport: ' . $e->getMessage());
        return view('reports.detailed_penalties', [
            'activeTab' => $request->input('tab', 'penalties'),
            'projects' => collect(),
            'departments' => collect(),
            'projectsDataPenalties' => [],
            'projectsDataBonuses' => [],
            'grandTotalPenalties' => [
                'absence' => 0,
                'cumulative_late' => 0,
                'single_late' => 0,
                'early_leave' => 0,
                'sick_leave' => 0,
                'unpaid_leave' => 0,
                'other' => 0,
                'total' => 0,
                'employees_count' => 0,
                'by_currency' => [
                    'LYD' => 0,
                    'USD' => 0
                ]
            ],
            'grandTotalBonuses' => [
                'overtime' => 0,
                'holiday' => 0,
                'manual' => 0,
                'total' => 0,
                'employees_count' => 0,
                'by_currency' => [
                    'LYD' => 0,
                    'USD' => 0
                ]
            ],
            'startDate' => $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d')),
            'endDate' => $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d')),
            'dateRangeLabel' => Carbon::now()->locale('ar')->translatedFormat('F Y'),
            'selectedProjectId' => 'all',
            'selectedDepartmentId' => 'all',
            'selectedPenaltyType' => 'all',
            'selectedBonusType' => 'all',
            'selectedCurrency' => 'all',
            'isMonthLocked' => false,
            'error' => 'حدث خطأ أثناء جلب التقرير: ' . $e->getMessage()
        ]);
    }
}

/**
 * تصنيف نوع الخصم
 */
private function classifyPenalty($notes, $ruleType)
{
    if (strpos($notes, 'غياب بخصم') !== false) return 'absence';
    if ($ruleType === 'cumulative_late') return 'cumulative_late';
    if ($ruleType === 'single_late') return 'single_late';
    if (strpos($notes, 'انصراف مبكر') !== false) return 'early_leave';
    if (strpos($notes, 'أجازة مرضية') !== false) return 'sick_leave';
    if (strpos($notes, 'أجازة بدون مرتب') !== false) return 'unpaid_leave';
    return 'other';
}

/**
 * الحصول على اسم نوع الخصم
 */
private function getPenaltyTypeName($type)
{
    return [
        'absence' => 'غياب',
        'cumulative_late' => 'تأخيرات تراكمية',
        'single_late' => 'تأخير فردي',
        'early_leave' => 'انصراف مبكر',
        'sick_leave' => 'أجازة مرضية',
        'unpaid_leave' => 'أجازة بدون مرتب',
        'other' => 'أخرى'
    ][$type] ?? $type;
}

/**
 * الحصول على اسم نوع المكافأة
 */
private function getBonusTypeName($type)
{
    return [
        'overtime' => 'ساعات إضافية',
        'holiday' => 'إجازات وعطل رسمية',
        'manual' => 'مكافآت يدوية'
    ][$type] ?? $type;
}

/**
 * عرض تقرير المكافآت المفصل حسب النوع مع دعم نطاق تواريخ
 */
public function detailedBonusesReport(Request $request)
{
    try {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        // جلب المشاريع المتاحة للمستخدم
        $projects = Project::whereIn('id', $projectIds)
            ->where('is_active', true)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        if ($projects->isEmpty()) {
            return view('reports.detailed_penalties', [
                'activeTab' => 'bonuses',
                'projects' => collect(),
                'departments' => collect(),
                'projectsData' => [],
                'grandTotal' => [
                    'overtime' => 0,
                    'holiday' => 0,
                    'manual' => 0,
                    'total' => 0,
                    'employees_count' => 0,
                ],
                'startDate' => Carbon::now()->startOfMonth()->format('Y-m-d'),
                'endDate' => Carbon::now()->endOfMonth()->format('Y-m-d'),
                'dateRangeLabel' => Carbon::now()->locale('ar')->translatedFormat('F Y'),
                'selectedProjectId' => 'all',
                'selectedDepartmentId' => 'all',
                'selectedBonusType' => 'all',
                'isMonthLocked' => false,
                'error' => 'لا توجد مشاريع متاحة لك'
            ]);
        }

        // جلب تاريخ البداية والنهاية من الطلب
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        
        if (!$startDate || !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }
        
        $startDateObj = Carbon::parse($startDate);
        $endDateObj = Carbon::parse($endDate);
        
        if ($startDateObj->gt($endDateObj)) {
            $temp = $startDate;
            $startDate = $endDate;
            $endDate = $temp;
            $startDateObj = Carbon::parse($startDate);
            $endDateObj = Carbon::parse($endDate);
        }
        
        if ($startDateObj->format('Y-m') === $endDateObj->format('Y-m')) {
            $dateRangeLabel = $startDateObj->locale('ar')->translatedFormat('F Y');
        } else {
            $dateRangeLabel = $startDateObj->locale('ar')->translatedFormat('d F Y') . ' - ' . $endDateObj->locale('ar')->translatedFormat('d F Y');
        }
        
        $selectedProjectId = $request->input('project_id', 'all');
        $selectedDepartmentId = $request->input('department_id', 'all');
        $selectedBonusType = $request->input('bonus_type', 'all');
        $selectedCurrency = $request->input('currency', 'all');
        $activeTab = $request->input('tab', 'penalties');
        
        $startDateTime = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();

        // جلب الأقسام للمشروع المحدد
        $departments = collect();
        if ($selectedProjectId !== 'all' && in_array($selectedProjectId, $projectIds)) {
            $departments = Department::whereIn('id', function ($query) use ($selectedProjectId) {
                $query->select('department_id')
                    ->from('employees')
                    ->where('project_id', $selectedProjectId)
                    ->whereNotNull('department_id')
                    ->distinct();
            })->select('id', 'name')->orderBy('name')->get();
        } elseif ($selectedProjectId === 'all') {
            $departments = Department::whereIn('id', function ($query) use ($projectIds) {
                $query->select('department_id')
                    ->from('employees')
                    ->whereIn('project_id', $projectIds)
                    ->whereNotNull('department_id')
                    ->distinct();
            })->select('id', 'name')->orderBy('name')->get();
        }

        // بناء استعلام المكافآت الأساسي
        $bonusesQuery = EmployeeBonus::query()
            ->whereBetween('applied_date', [$startDateTime, $endDateTime])
            ->with(['employee' => function ($query) {
                $query->select('id', 'name', 'job_number', 'project_id', 'department_id', 'currency')
                      ->with(['project:id,name', 'department:id,name']);
            }]);

        // تطبيق فلتر المشروع
        $queryProjectIds = [];
        if ($selectedProjectId !== 'all' && in_array($selectedProjectId, $projectIds)) {
            $queryProjectIds = [$selectedProjectId];
        } else {
            $queryProjectIds = $projectIds;
        }

        if (!empty($queryProjectIds)) {
            $bonusesQuery->whereHas('employee', function ($query) use ($queryProjectIds, $selectedDepartmentId, $selectedCurrency) {
                $query->whereIn('project_id', $queryProjectIds);
                
                if ($selectedDepartmentId !== 'all') {
                    $query->where('department_id', $selectedDepartmentId);
                }
                
                if ($selectedCurrency !== 'all') {
                    $query->where('currency', $selectedCurrency);
                }
            });
        }

        $bonuses = $bonusesQuery->get();

        // تطبيق فلتر نوع المكافأة
        if ($selectedBonusType !== 'all') {
            $bonuses = $bonuses->filter(function($bonus) use ($selectedBonusType) {
                return $bonus->bonus_type === $selectedBonusType;
            });
        }

        // تجميع البيانات حسب المشروع
        $projectsData = [];
        $grandTotal = [
            'overtime' => 0,
            'holiday' => 0,
            'manual' => 0,
            'total' => 0,
            'employees_count' => 0,
            'by_currency' => [
                'LYD' => 0,
                'USD' => 0
            ]
        ];

        $groupedByProject = $bonuses->groupBy(function($bonus) {
            return $bonus->employee->project_id;
        });

        foreach ($groupedByProject as $projectId => $projectBonuses) {
            $project = $projectBonuses->first()->employee->project;
            if (!$project) continue;

            $projectTotal = [
                'overtime' => 0,
                'holiday' => 0,
                'manual' => 0,
                'total' => 0,
                'by_currency' => [
                    'LYD' => 0,
                    'USD' => 0
                ]
            ];

            $employeesData = [];

            foreach ($projectBonuses as $bonus) {
                $amount = $bonus->amount;
                $bonusType = $bonus->bonus_type;
                $currency = $bonus->employee->currency ?? 'LYD';

                $projectTotal[$bonusType] += $amount;
                $grandTotal[$bonusType] += $amount;
                $projectTotal['total'] += $amount;
                $grandTotal['total'] += $amount;
                
                $projectTotal['by_currency'][$currency] += $amount;
                $grandTotal['by_currency'][$currency] += $amount;

                // بيانات الموظف
                $empId = $bonus->employee_id;
                if (!isset($employeesData[$empId])) {
                    $employeesData[$empId] = [
                        'id' => $empId,
                        'name' => $bonus->employee->name,
                        'job_number' => $bonus->employee->job_number ?? '-',
                        'department' => $bonus->employee->department->name ?? '-',
                        'department_id' => $bonus->employee->department_id,
                        'currency' => $currency,
                        'total' => 0,
                        'bonuses' => []
                    ];
                    $grandTotal['employees_count']++;
                }

                $employeesData[$empId]['bonuses'][] = [
                    'date' => Carbon::parse($bonus->applied_date)->format('Y-m-d'),
                    'type' => $this->getBonusTypeName($bonusType),
                    'type_key' => $bonusType,
                    'amount' => $amount,
                    'notes' => $bonus->notes
                ];
                $employeesData[$empId]['total'] += $amount;
            }

            // ترتيب الموظفين حسب أعلى مكافأة
            $employeesData = collect($employeesData)
                ->sortByDesc('total')
                ->values()
                ->toArray();

            $projectsData[] = [
                'id' => $projectId,
                'name' => $project->name,
                'totals' => $projectTotal,
                'employees' => $employeesData,
                'employees_count' => count($employeesData)
            ];
        }

        // ترتيب المشاريع حسب الاسم
        usort($projectsData, fn($a, $b) => strcmp($a['name'], $b['name']));

        return view('reports.detailed_penalties', compact(
            'projects',
            'departments',
            'projectsData',
            'grandTotal',
            'startDate',
            'endDate',
            'dateRangeLabel',
            'selectedProjectId',
            'selectedDepartmentId',
            'selectedBonusType',
            'selectedCurrency',
            'activeTab'
        ));

    } catch (\Exception $e) {
        Log::error('Error in detailedBonusesReport: ' . $e->getMessage());
        return view('reports.detailed_penalties', [
            'activeTab' => 'bonuses',
            'projects' => collect(),
            'departments' => collect(),
            'projectsData' => [],
            'grandTotal' => [
                'overtime' => 0,
                'holiday' => 0,
                'manual' => 0,
                'total' => 0,
                'employees_count' => 0,
                'by_currency' => [
                    'LYD' => 0,
                    'USD' => 0
                ]
            ],
            'startDate' => $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d')),
            'endDate' => $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d')),
            'dateRangeLabel' => Carbon::now()->locale('ar')->translatedFormat('F Y'),
            'selectedProjectId' => 'all',
            'selectedDepartmentId' => 'all',
            'selectedBonusType' => 'all',
            'selectedCurrency' => 'all',
            'error' => 'حدث خطأ أثناء جلب التقرير: ' . $e->getMessage()
        ]);
    }
}





    
    
    // أنتظار الموافقة قبل الحذف


/**
 * عرض طلبات الحذف المعلقة
 */
public function pendingDeletions(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    
    if (! $user->can('الحذف المعلق')) {
        return redirect()->route('reports.penalties_and_bonuses')
            ->with('error', 'غير مصرح لك بالوصول إلى هذه الصفحة.');
    }
    
    // جلب المشاريع المتاحة للمستخدم
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    // جلب طلبات الحذف المعلقة مع البيانات المرتبطة
    $pendingRequests = DeletionRequest::with(['requestable', 'requester'])
        ->where('status', 'pending')
        ->whereHas('requestable', function($query) use ($projectIds) {
            // التأكد أن السجلات تنتمي لمشاريع المستخدم
            $query->whereHas('employee', function($q) use ($projectIds) {
                $q->whereIn('project_id', $projectIds);
            });
        })
        ->orderBy('created_at', 'desc')
        ->get();
    
    // تجهيز إحصائيات سريعة
    $statistics = [
        'total' => $pendingRequests->count(),
        'penalties' => $pendingRequests->filter(function($request) {
            return $request->requestable_type === 'App\\Models\\EmployeePenalty';
        })->count(),
        'bonuses' => $pendingRequests->filter(function($request) {
            return $request->requestable_type === 'App\\Models\\EmployeeBonus';
        })->count(),
    ];
    
    return view('deletion_requests_pending', compact('pendingRequests', 'statistics'));
}
/**
 * طلب حذف سجل مكافأة
 */
public function requestDestroyBonus(Request $request, EmployeeBonus $employeeBonus)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();

    if (empty($projectIds)) {
        return response()->json([
            'success' => false, 
            'error' => 'غير مصرح لك بطلب حذف المكافآت لأنك غير مرتبط بأي مشاريع 🚫'
        ], 403);
    }

    $employee = Employee::findOrFail($employeeBonus->employee_id);
    if (!in_array($employee->project_id, $projectIds)) {
        return response()->json([
            'success' => false, 
            'error' => 'غير مصرح لك بطلب حذف مكافأة هذا الموظف 🚫'
        ], 403);
    }

    // التحقق من عدم وجود طلب معلق
    $existingRequest = DeletionRequest::where('requestable_type', EmployeeBonus::class)
        ->where('requestable_id', $employeeBonus->id)
        ->where('status', 'pending')
        ->first();

    if ($existingRequest) {
        return response()->json([
            'success' => false,
            'error' => 'يوجد طلب حذف لهذا السجل قيد المراجعة بالفعل.'
        ], 409);
    }

    try {
        $deletionRequest = DeletionRequest::create([
            'requestable_id' => $employeeBonus->id,
            'requestable_type' => EmployeeBonus::class,
            'requested_by' => $user->id,
            'deletion_reason' => $request->input('deletion_reason', 'غير محدد'),
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال طلب الحذف إلى المشرف للمراجعة.',
            'request_id' => $deletionRequest->id
        ]);

    } catch (\Exception $e) {
        Log::error('Failed to create deletion request for bonus', [
            'bonus_id' => $employeeBonus->id,
            'error' => $e->getMessage(),
        ]);
        return response()->json([
            'success' => false,
            'error' => 'حدث خطأ أثناء إرسال طلب الحذف.'
        ], 500);
    }
}
    /**
     * طلب حذف سجل خصم (بدلاً من التنفيذ المباشر)
     */
    public function requestDestroyPenalty(Request $request, EmployeePenalty $employeePenalty)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        // ... (نفس التحقق من الصلاحيات السابق) ...
        if (empty($projectIds)) {
            return response()->json(['success' => false, 'error' => 'غير مصرح لك ...'], 403);
        }
        $employee = Employee::findOrFail($employeePenalty->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return response()->json(['success' => false, 'error' => 'غير مصرح لك ...'], 403);
        }

        // التحقق من عدم وجود طلب معلق بالفعل لهذا السجل
        $existingRequest = DeletionRequest::where('requestable_type', EmployeePenalty::class)
            ->where('requestable_id', $employeePenalty->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return response()->json([
                'success' => false,
                'error' => 'يوجد طلب حذف لهذا السجل قيد المراجعة بالفعل.'
            ], 409); // Conflict
        }

        try {
            // إنشاء طلب الحذف
            $deletionRequest = DeletionRequest::create([
                'requestable_id' => $employeePenalty->id,
                'requestable_type' => EmployeePenalty::class,
                'requested_by' => $user->id,
                'deletion_reason' => $request->input('deletion_reason', 'غير محدد'),
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال طلب الحذف إلى المشرف للمراجعة.',
                'request_id' => $deletionRequest->id
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to create deletion request for penalty', [
                'penalty_id' => $employeePenalty->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء إرسال طلب الحذف.'
            ], 500);
        }
    }

    /**
     * الموافقة على طلب حذف وتنفيذه
     */
    public function approveDeletion(Request $request, DeletionRequest $deletionRequest)
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->can('الحذف المعلق')) {
            return response()->json(['success' => false, 'error' => 'غير مصرح لك بالموافقة على الحذف.'], 403);
        }

        if (!$deletionRequest->isPending()) {
            return response()->json(['success' => false, 'error' => 'تمت معالجة هذا الطلب مسبقاً.'], 400);
        }

        DB::beginTransaction();
        try {
            $requestable = $deletionRequest->requestable; // هذا هو السجل الأصلي (EmployeePenalty أو EmployeeBonus)

            if (!$requestable) {
                throw new \Exception('السجل المطلوب حذفه غير موجود.');
            }

            // --- هنا نقوم بنفس منطق الحذف القديم (من destroyPenalty/destroyBonus) ---
            if ($requestable instanceof EmployeePenalty) {
                // تسجيل في جدول المحذوفات
                DeletedEmployeePenalty::create([
                    'original_id' => $requestable->id,
                    'employee_id' => $requestable->employee_id,
                    'penalty_id' => $requestable->penalty_id,
                    'attendance_id' => $requestable->attendance_id,
                    'amount' => $requestable->amount,
                    'applied_date' => $requestable->applied_date,
                    'notes' => $requestable->notes,
                    'deleted_by' => $deletionRequest->requested_by, // من طلب الحذف
                    'deleted_at' => now(),
                    'deletion_reason' => $deletionRequest->deletion_reason
                ]);
            } elseif ($requestable instanceof EmployeeBonus) {
                DeletedEmployeeBonus::create([
                    'original_id' => $requestable->id,
                    'employee_id' => $requestable->employee_id,
                    'bonus_type' => $requestable->bonus_type,
                    'attendance_id' => $requestable->attendance_id,
                    'amount' => $requestable->amount,
                    'applied_date' => $requestable->applied_date,
                    'notes' => $requestable->notes,
                    'deleted_by' => $deletionRequest->requested_by,
                    'deleted_at' => now(),
                    'deletion_reason' => $deletionRequest->deletion_reason
                ]);
            }
            // -------------------------------------------------------------------------

            // حذف السجل الأصلي
            $requestable->delete();

            // تحديث حالة طلب الحذف
            $deletionRequest->update([
                'status' => 'approved',
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
                'review_notes' => $request->input('review_notes'),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تمت الموافقة على الحذف وتنفيذه بنجاح.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to approve deletion request', [
                'request_id' => $deletionRequest->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء الموافقة على الحذف: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * رفض طلب الحذف
     */
    public function rejectDeletion(Request $request, DeletionRequest $deletionRequest)
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->can('الحذف المعلق')) {
            return response()->json(['success' => false, 'error' => 'غير مصرح لك برفض طلب الحذف.'], 403);
        }

        if (!$deletionRequest->isPending()) {
            return response()->json(['success' => false, 'error' => 'تمت معالجة هذا الطلب مسبقاً.'], 400);
        }

        try {
            $deletionRequest->update([
                'status' => 'rejected',
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
                'review_notes' => $request->input('review_notes', 'تم الرفض بدون سبب محدد'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم رفض طلب الحذف.'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to reject deletion request', [
                'request_id' => $deletionRequest->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء رفض الطلب.'
            ], 500);
        }
    }
}