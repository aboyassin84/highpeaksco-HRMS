<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\Allowance;
use App\Models\Advance;
use App\Models\Holiday;
use App\Models\Setting;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use App\Models\Department;
use App\Models\Project;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use App\Services\PayrollCalculationServiceV2;
use App\Models\MonthlyPayrollExclusion;


class PayrollControllerV2 extends Controller
{
    
    
     protected $payrollService;
    
    public function __construct(PayrollCalculationServiceV2  $payrollService)
{
    $this->payrollService = $payrollService;
}
    
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
      



        $projectIds = is_array($projectIds) ? $projectIds : [];
        if (empty($projectIds)) {
            return view('payroll-v2.payroll', [
                'payrollData' => [],
                'employees' => [],
                'departments' => [],
                'projects' => [],
                'month' => $request->query('month', now()->format('Y-m')),
                'selectedEmployeeId' => null,
                'selectedDepartmentId' => null,
                'selectedProjectId' => null,
                'lydTotals' => [
                    'base_salary' => 0,
                    'total_penalties' => 0,
                    'total_bonuses' => 0,
                    'total_allowances' => 0,
                    'total_advances' => 0,
                    'net_salary' => 0,
                ],
                'usdTotals' => [
                    'base_salary' => 0,
                    'total_penalties' => 0,
                    'total_bonuses' => 0,
                    'total_allowances' => 0,
                    'total_advances' => 0,
                    'net_salary' => 0,
                ],
            ]);
        }
        $departments = Department::whereIn('id', function ($query) use ($projectIds) {
            $query->select('department_id')
                ->from('employees')
                ->whereIn('project_id', $projectIds)
                ->distinct();
        })->select('id', 'name')->get();
        $projects = Project::whereIn('id', $projectIds)
            ->select('id', 'name')
            ->get();
        // تعديل: تحميل علاقة shift مع الموظفين
        $employees = Employee::whereIn('project_id', $projectIds)
            ->with('shift') // إضافة علاقة shift
            ->select('id', 'name', 'department_id', 'base_salary', 'currency', 'is_active', 'hire_date', 'shift_id')
            ->get();
        $month = $request->query('month', now()->format('Y-m'));
        $selectedEmployeeId = $request->query('employee_id');
        $selectedDepartmentId = $request->query('department_id');
        $selectedProjectId = $request->query('project_id');
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }
   

        $isFinalized = Payroll::where('month', $month)
            ->whereIn('employee_id', function ($query) use ($projectIds) {
                $query->select('id')
                    ->from('employees')
                    ->whereIn('project_id', $projectIds);
            })
            ->where('status', 'finalized')
            ->exists();
        if ($isFinalized) {
            $payrollQuery = Payroll::with([
                'employee' => function ($query) {
                    $query->select('id', 'name', 'department_id', 'base_salary', 'currency', 'is_active', 'hire_date', 'project_id', 'shift_id')
                        ->with(['department' => function ($q) {
                            $q->select('id', 'name');
                        }, 'project' => function ($q) {
                            $q->select('id', 'name');
                        }, 'shift' => function ($q) {
                            $q->select('id', 'hours'); // إضافة shift
                        }]);
                },
                'penalties',
                'bonuses',
                'allowances',
                'deductions'
            ])
                ->where('month', $month)
                ->whereIn('employee_id', function ($query) use ($projectIds) {
                    $query->select('id')
                        ->from('employees')
                        ->whereIn('project_id', $projectIds);
                });
            if ($selectedEmployeeId) {
                $payrollQuery->where('employee_id', $selectedEmployeeId);
            }
            if ($selectedDepartmentId) {
                $payrollQuery->whereIn('employee_id', function ($query) use ($selectedDepartmentId) {
                    $query->select('id')
                        ->from('employees')
                        ->where('department_id', $selectedDepartmentId);
                });
            }
            if ($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none') {
                $payrollQuery->whereIn('employee_id', function ($query) use ($selectedProjectId) {
                    $query->select('id')
                        ->from('employees')
                        ->where('project_id', $selectedProjectId);
                });
            } elseif ($selectedProjectId === 'none') {
                
                
          
        
        
                $payrollQuery->whereIn('employee_id', function ($query) {
                    $query->select('id')
                        ->from('employees')
                        ->whereNull('project_id');
                });
            }
            $payrollRecords = $payrollQuery->get();
            $payrollData = $payrollRecords->map(function ($record) {
                return [
                    'employee_id' => $record->employee_id,
                    'employee_name' => $record->employee->name,
                    'working_days' => $record->working_days,
                    'absence_days' => $record->absence_days,
                    'base_salary' => $record->base_salary, // هذا هو المرتب الأساسي (المحسوب لهذا الشهر)
                    'original_base_salary' => $record->employee->base_salary, // هذا هو المرتب الأصلي للموظف
                    'total_penalties' => $record->total_penalties,
                    'penalties_details' => $record->penalties->map(function ($penalty) {
                        return [
                            'name' => $penalty->name ?? 'جزاء غير محدد',
                            'amount' => $penalty->amount,
                            'applied_date' => Carbon::parse($penalty->applied_date)->format('Y-m-d'),
                            'notes' => $penalty->notes ?? '-',
                        ];
                    })->toArray(),
                    'total_bonuses' => $record->total_bonuses,
                    'bonuses_details' => $record->bonuses->map(function ($bonus) {
                        return [
                            'name' => $bonus->name ?? 'مكافأة غير محددة',
                            'amount' => $bonus->amount,
                            'applied_date' => Carbon::parse($bonus->applied_date)->format('Y-m-d'),
                            'notes' => $bonus->notes ?? '-',
                        ];
                    })->toArray(),
                    'total_allowances' => $record->total_allowances,
                    'allowances_details' => $record->allowances->map(function ($allowance) {
                        return [
                            'name' => $allowance->type,
                            'amount' => $allowance->amount,
                            'applied_date' => Carbon::parse($allowance->date)->format('Y-m-d'),
                            'notes' => $allowance->notes ?? '-',
                        ];
                    })->toArray(),
                    'total_advances' => $record->total_advances,
                    'advances_details' => $record->deductions->map(function ($advance) {
                        return [
                            'amount' => $advance->amount,
                            'deduction_per_month' => $advance->deduction_per_month,
                            'installments_count' => $advance->installments_count,
                            'start_date' => Carbon::parse($advance->start_date)->format('Y-m'),
                            'deferred_month_list' => $advance->deferrals->map(function ($deferral) {
                                return Carbon::parse($deferral->deferred_month)->format('Y-m');
                            })->toArray(),
                        ];
                    })->toArray(),
                    'net_salary' => $record->net_salary,
                    'currency' => $record->currency,
                    'is_finalized' => true,
                    'is_active' => $record->employee->is_active,
                    'last_attendance_date' => $record->last_attendance_date ? Carbon::parse($record->last_attendance_date)->format('Y-m-d') : null,
                    'actual_working_days' => $record->actual_working_days,
                    'department_name' => $record->employee->department ? $record->employee->department->name : 'بدون قسم',
                    'project_name' => $record->employee->project ? $record->employee->project->name : 'بدون مشروع',
                    'hire_date' => $record->employee->hire_date,
                    'shift_hours' => $record->employee->shift ? $record->employee->shift->hours : null, // إضافة shift_hours
                ];
            })->toArray();
        } else {
$payrollData = $this->payrollService->calculatePayroll(
    $month,
    $selectedEmployeeId,
    $selectedDepartmentId,
    $selectedProjectId,
    $projectIds
);      


        
        
// تأكد من وجود original_base_salary في البيانات المحسوبة
            $payrollData = array_map(function ($data) use ($employees) {
                // إذا لم يكن موجودًا، استخدم base_salary من جدول الموظفين
                if (!isset($data['original_base_salary'])) {
                     $employee = $employees->firstWhere('id', $data['employee_id']);
                     $data['original_base_salary'] = $employee ? $employee->base_salary : ($data['base_salary'] ?? 0);
                }
                $data['is_finalized'] = false;
                return $data;
            }, $payrollData);
        }
        $lydTotals = [
            'base_salary' => collect($payrollData)->where('currency', 'LYD')->sum('base_salary'),
            'total_penalties' => collect($payrollData)->where('currency', 'LYD')->sum('total_penalties'),
            'total_bonuses' => collect($payrollData)->where('currency', 'LYD')->sum('total_bonuses'),
            'total_allowances' => collect($payrollData)->where('currency', 'LYD')->sum('total_allowances'),
            'total_advances' => collect($payrollData)->where('currency', 'LYD')->sum('total_advances'),
            'net_salary' => collect($payrollData)->where('currency', 'LYD')->sum('net_salary'),
        ];
        $usdTotals = [
            'base_salary' => collect($payrollData)->where('currency', 'USD')->sum('base_salary'),
            'total_penalties' => collect($payrollData)->where('currency', 'USD')->sum('total_penalties'),
            'total_bonuses' => collect($payrollData)->where('currency', 'USD')->sum('total_bonuses'),
            'total_allowances' => collect($payrollData)->where('currency', 'USD')->sum('total_allowances'),
            'total_advances' => collect($payrollData)->where('currency', 'USD')->sum('total_advances'),
            'net_salary' => collect($payrollData)->where('currency', 'USD')->sum('net_salary'),
        ];
        



        return view('payroll-v2.payroll', compact(
            'payrollData',
            'employees',
            'departments',
            'projects',
            'month',
            'selectedEmployeeId',
            'selectedDepartmentId',
            'selectedProjectId',
            'lydTotals',
            'usdTotals'
        ));
    }



    /**
     * Approve payroll for the specified month.
     */
    public function approve(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('payroll.v2.index', ['month' => $request->input('month')])
                ->with('error', 'غير مصرح لك باعتماد الرواتب لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $request->validate([
            'month' => 'required|regex:/^\d{4}-\d{2}$/',
        ]);

        $month = $request->input('month');
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        if (Payroll::where('month', $month)
            ->whereIn('employee_id', function ($query) use ($projectIds) {
                $query->select('id')
                    ->from('employees')
                    ->whereIn('project_id', $projectIds);
            })
            ->where('status', 'finalized')
            ->exists()
        ) {
            return redirect()->route('payroll.v2.index', ['month' => $month])
                ->with('error', 'رواتب هذا الشهر تم اعتمادها مسبقًا.');
        }

        $payrollData = $this->payrollService->calculatePayroll(
    $month,
    null,  // $selectedEmployeeId
    null,  // $selectedDepartmentId
    null,  // $selectedProjectId
    $projectIds
);

        if (empty($payrollData)) {
            return redirect()->route('payroll.v2.index', ['month' => $month])
                ->with('error', 'لا يوجد موظفين تابعين لمشاريعك لهذا الشهر 🚫');
        }

        DB::beginTransaction();
        try {
            foreach ($payrollData as $data) {
                Payroll::create([
                    'employee_id' => $data['employee_id'],
                    'month' => $month,
                    'working_days' => $data['working_days'],
                    'absence_days' => $data['absence_days'],
                    'base_salary' => $data['base_salary'],
                    'total_penalties' => $data['total_penalties'],
                    'total_bonuses' => $data['total_bonuses'],
                    'total_allowances' => $data['total_allowances'],
                    'total_advances' => $data['total_advances'],
                    'net_salary' => $data['net_salary'],
                    'currency' => $data['currency'],
                    'status' => 'finalized',
                    'last_attendance_date' => $data['last_attendance_date'],
                    'actual_working_days' => $data['actual_working_days'],
                    'created_by' => Auth::id(),
                ]);
            }
            DB::commit();
            return redirect()->route('payroll.v2.index', ['month' => $month])
                ->with('success', 'تم اعتماد رواتب الشهر بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('payroll.v2.index', ['month' => $month])
                ->with('error', 'فشل اعتماد الرواتب. الرجاء المحاولة لاحقًا.');
        }
    }

   /**
 * Add a penalty for an employee.
 */
public function addPenalty(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    if (empty($projectIds)) {
        return redirect()->route('payroll.v2.index', ['month' => $request->input('month')])
            ->with('error', 'غير مصرح لك بإضافة خصم لأنك غير مرتبط بأي مشاريع 🚫');
    }
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'month' => 'required|regex:/^\d{4}-\d{2}$/',
        'notes' => 'required|string|max:255',
        'penalty_type' => 'required|in:percentage,fixed,hourly_percentage',
        'percentage' => 'nullable|required_if:penalty_type,percentage|numeric|in:0.25,0.5,1,1.5,2',
        'hourly_percentage' => 'nullable|required_if:penalty_type,hourly_percentage|numeric|min:0.01',
        'hours' => 'nullable|required_if:penalty_type,hourly_percentage|numeric|min:0.01',
        'fixed_amount' => 'nullable|required_if:penalty_type,fixed|numeric|min:0.01',
        'applied_date' => 'required|date',
    ]);
    $employee = Employee::with('shift')->findOrFail($request->employee_id);
    if (!in_array($employee->project_id, $projectIds)) {
        return redirect()->route('payroll.v2.index', ['month' => $request->input('month')])
            ->with('error', 'غير مصرح لك بإضافة خصم لهذا الموظف 🚫');
    }
    $month = $request->input('month');
    if (Payroll::where('month', $month)
        ->whereIn('employee_id', function ($query) use ($projectIds) {
            $query->select('id')
                ->from('employees')
                ->whereIn('project_id', $projectIds);
        })
        ->where('status', 'finalized')
        ->exists()
    ) {
        return redirect()->route('payroll.v2.index', ['month' => $month, 'employee_id' => $request->employee_id])
            ->with('error', 'لا يمكن إضافة خصم لهذا الشهر لأنه مغلق.');
    }

    $amount = 0;
    $notes = trim($request->notes); // نبدأ بالملاحظة الأصلية

    if ($request->penalty_type === 'percentage') {
        $dailyRate = $employee->base_salary / 30;
        $amount = round($dailyRate * $request->percentage, 2);

        // تحويل القيمة إلى وصف يومي
        $dayText = '';
        $p = $request->percentage;
        switch ($p) {
            case 0.25:
                $dayText = 'ربع يوم';
                break;
            case 0.5:
                $dayText = 'نصف يوم';
                break;
            case 1:
                $dayText = 'يوم';
                break;
            case 1.5:
                $dayText = 'يوم ونصف';
                break;
            case 2:
                $dayText = 'يومين';
                break;
            default:
                $dayText = $p . ' يوم';
        }

        // إضافة التفاصيل
        $notes .= ($notes ? " " : "") . "(جزاء {$dayText})";
    } elseif ($request->penalty_type === 'hourly_percentage') {
        if (!$employee->shift || !$employee->shift->hours || $employee->shift->hours <= 0) {
            return redirect()->route('payroll.v2.index', ['month' => $month, 'employee_id' => $request->employee_id])
                ->with('error', 'لا يمكن إضافة خصم بنسبة بالساعة لأن الموظف ليس لديه شيفت محدد.');
        }
        $shiftHours = $employee->shift->hours;
        $hourlyRate = $employee->base_salary / (30 * $shiftHours);
        $hours = min($request->hours, $shiftHours);
        $amount = round($hourlyRate * $request->hourly_percentage * $hours, 2);

        // إضافة التفاصيل
        $notes .= ($notes ? " " : "") . "(جزاء {$hours} ساعات بنسبة {$request->hourly_percentage})";

       
    } else {
        $amount = $request->fixed_amount;
        // لا نضيف شيء في الحالة الثابتة
    }
    
            // جلب تاريخ التعيين من قاعدة البيانات
        $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date)->startOfDay() : null;
        $appliedDate = Carbon::parse($request->applied_date)->startOfDay();
        
        // التحقق من أن تاريخ التطبيق ليس قبل تاريخ التعيين
        if ($hireDate && $appliedDate->lt($hireDate)) {
            return redirect()->route('payroll.v2.index', [
                'month' => $month,
                'employee_id' => $request->employee_id
            ])->with('error', 'لا يمكن تطبيق الخصم قبل تاريخ تعيين الموظف.');
        }

    DB::beginTransaction();
    try {
        EmployeePenalty::create([
            'employee_id' => $request->employee_id,
            'amount' => $amount,
            'applied_date' => $request->applied_date,
            'notes' => $notes, // تم تعديلها
        ]);
        DB::commit();
        return redirect()->route('payroll.v2.index', ['month' => $month, 'employee_id' => $request->employee_id])
            ->with('success', 'تم إضافة الخصم بنجاح.');
    } catch (\Exception $e) {
        DB::rollBack();
       
        return redirect()->route('payroll.v2.index', ['month' => $month, 'employee_id' => $request->employee_id])
            ->with('error', 'فشل إضافة الخصم. الرجاء المحاولة لاحقًا.');
    }
}

   /**
 * Add a bonus for an employee.
 */
public function addBonus(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    if (empty($projectIds)) {
        return redirect()->route('payroll.v2.index', ['month' => Carbon::parse($request->applied_date)->format('Y-m')])
            ->with('error', 'غير مصرح لك بإضافة مكافأة لأنك غير مرتبط بأي مشاريع 🚫');
    }
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'notes' => 'required|string|max:255',
        'bonus_type' => 'required|in:percentage,fixed,hourly_percentage',
        'percentage' => 'nullable|required_if:bonus_type,percentage|numeric|in:0.25,0.5,1,1.5,2',
        'hourly_percentage' => 'nullable|required_if:bonus_type,hourly_percentage|numeric|min:0.01',
        'hours' => 'nullable|required_if:bonus_type,hourly_percentage|numeric|min:0.01',
        'fixed_amount' => 'nullable|required_if:bonus_type,fixed|numeric|min:0.01',
        'applied_date' => 'required|date',
    ]);
    $employee = Employee::with('shift')->findOrFail($request->employee_id);
    if (!in_array($employee->project_id, $projectIds)) {
        return redirect()->route('payroll.v2.index', ['month' => Carbon::parse($request->applied_date)->format('Y-m')])
            ->with('error', 'غير مصرح لك بإضافة مكافأة لهذا الموظف 🚫');
    }
    $month = Carbon::parse($request->applied_date)->format('Y-m');
    if (Payroll::where('month', $month)
        ->whereIn('employee_id', function ($query) use ($projectIds) {
            $query->select('id')->from('employees')->whereIn('project_id', $projectIds);
        })
        ->where('status', 'finalized')
        ->exists()
    ) {
        return redirect()->route('payroll.v2.index', [
            'employee_id' => $request->employee_id,
            'month' => $month,
        ])->with('error', 'الشهر مغلق، لا يمكن إضافة مكافأة.');
    }

    $bonusAmount = 0;
    $notes = trim($request->notes); // نبدأ بالملاحظة الأصلية

    if ($request->bonus_type === 'percentage') {
        $dailyRate = $employee->base_salary / 30;
        $bonusAmount = round($dailyRate * $request->percentage, 2);

        // تحويل القيمة إلى وصف يومي
        $dayText = '';
        $p = $request->percentage;
        switch ($p) {
            case 0.25:
                $dayText = 'ربع يوم';
                break;
            case 0.5:
                $dayText = 'نصف يوم';
                break;
            case 1:
                $dayText = 'يوم';
                break;
            case 1.5:
                $dayText = 'يوم ونصف';
                break;
            case 2:
                $dayText = 'يومين';
                break;
            default:
                $dayText = $p . ' يوم';
        }

        // إضافة التفاصيل
        $notes .= ($notes ? " " : "") . "(مكافأة {$dayText})";
    } elseif ($request->bonus_type === 'hourly_percentage') {
        if (!$employee->shift || !$employee->shift->hours || $employee->shift->hours <= 0) {
            return redirect()->route('payroll.v2.index', ['month' => $month, 'employee_id' => $request->employee_id])
                ->with('error', 'لا يمكن إضافة مكافأة بنسبة بالساعة لأن الموظف ليس لديه شيفت محدد.');
        }
        $shiftHours = $employee->shift->hours;
        $hourlyRate = $employee->base_salary / (30 * $shiftHours);
        $hours = min($request->hours, $shiftHours);
        $bonusAmount = round($hourlyRate * $request->hourly_percentage * $hours, 2);

        // إضافة التفاصيل
        $notes .= ($notes ? " " : "") . "(مكافأة {$hours} ساعات بنسبة {$request->hourly_percentage})";

        
    } else {
        $bonusAmount = $request->fixed_amount;
        // لا نضيف شيء للملاحظة في الحالة الثابتة
    }
    
            // جلب تاريخ التعيين من قاعدة البيانات
        $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date)->startOfDay() : null;
        $appliedDate = Carbon::parse($request->applied_date)->startOfDay();
        
        // التحقق من أن تاريخ التطبيق ليس قبل تاريخ التعيين
        if ($hireDate && $appliedDate->lt($hireDate)) {
            return redirect()->route('payroll.v2.index', [
                'month' => $month,
                'employee_id' => $request->employee_id
            ])->with('error', 'لا يمكن تطبيق المكافأة قبل تاريخ تعيين الموظف.');
        }

    DB::beginTransaction();
    try {
        EmployeeBonus::create([
            'employee_id' => $employee->id,
            'bonus_type' => 'manual',
            'attendance_id' => null,
            'amount' => $bonusAmount,
            'applied_date' => $request->applied_date,
            'notes' => $notes, // تم تعديلها
        ]);
        DB::commit();
        return redirect()->route('payroll.v2.index', [
            'employee_id' => $request->employee_id,
            'month' => $month,
        ])->with('success', 'تم إضافة المكافأة بنجاح.');
    } catch (\Exception $e) {
        DB::rollBack();
        
        return redirect()->route('payroll.v2.index', [
            'employee_id' => $request->employee_id,
            'month' => $month,
        ])->with('error', 'فشل إضافة المكافأة. الرجاء المحاولة لاحقًا.');
    }
}

public function summary(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    // الحصول على جميع المشاريع والأقسام
    $departments = Department::whereIn('id', function ($query) use ($projectIds) {
        $query->select('department_id')
            ->from('employees')
            ->whereIn('project_id', $projectIds)
            ->distinct();
    })->select('id', 'name')->get();

    $projects = Project::whereIn('id', $projectIds)
        ->select('id', 'name')
        ->get();

    // الحصول على قيم الفلاتر من الطلب
    $month = $request->query('month', now()->format('Y-m'));
    $selectedDepartmentId = $request->query('department_id', 'all');
    $selectedProjectId = $request->query('project_id', 'all');
    $selectedStatus = $request->query('status', 'all');
    $selectedAttendanceDays = $request->query('attendance_days', 'all');
    $selectedCurrency = $request->query('currency', 'all');
    $selectedSalaryRange = $request->query('salary_range', 'all');

    // التأكد من صيغة الشهر
    if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
        $month = now()->format('Y-m');
    }

    // حساب بيانات المرتبات
// حساب بيانات المرتبات
$payrollData = [];
if (!empty($projectIds)) {
    $payrollData = $this->payrollService->calculatePayroll(
        $month,
        null,
        $selectedDepartmentId !== 'all' ? $selectedDepartmentId : null,
        $selectedProjectId !== 'all' ? $selectedProjectId : null,
        $projectIds
    );

    // ✅ جلب الراتب الأساسي الأصلي من قاعدة بيانات الموظفين
    $employeeIds = array_column($payrollData, 'employee_id');
    $baseSalaries = \App\Models\Employee::whereIn('id', $employeeIds)
        ->pluck('base_salary', 'id')
        ->toArray();

    foreach ($payrollData as &$record) {
        $record['base_salary'] = (float) ($baseSalaries[$record['employee_id']] ?? 0);
    }
    unset($record); // مهم علشان مايحصلش مشاكل
}
    // تطبيق الفلاتر الإضافية
    if ($selectedStatus !== 'all') {
        $payrollData = array_filter($payrollData, function ($data) use ($selectedStatus) {
            return $data['is_active'] == ($selectedStatus === 'active');
        });
    }

    if ($selectedAttendanceDays !== 'all') {
        $payrollData = array_filter($payrollData, function ($data) use ($selectedAttendanceDays) {
            $workingDays = $data['actual_working_days'] ?? 0;
            
            switch ($selectedAttendanceDays) {
                case 'lt10': return $workingDays <= 10;
                case 'lt15': return $workingDays <= 15;
                case '15-20': return $workingDays >= 15 && $workingDays <= 20;
                case 'gt20': return $workingDays > 20;
                default: return true;
            }
        });
    }

    if ($selectedCurrency !== 'all') {
        $payrollData = array_filter($payrollData, function ($data) use ($selectedCurrency) {
            return $data['currency'] === $selectedCurrency;
        });
    }

    if ($selectedSalaryRange !== 'all') {
        $payrollData = array_filter($payrollData, function ($data) use ($selectedSalaryRange) {
            $netSalary = $data['net_salary'] ?? 0;
            
            switch ($selectedSalaryRange) {
                case 'lt1000': return $netSalary < 1000;
                case '1000-2000': return $netSalary >= 1000 && $netSalary <= 2000;
                case '2000-3000': return $netSalary >= 2000 && $netSalary <= 3000;
                case 'gt3000': return $netSalary > 3000;
                default: return true;
            }
        });
    }

    // إعادة ترتيب المفاتيح بعد التصفية
    $payrollData = array_values($payrollData);

    // حساب الإجماليات لكل عملة بشكل منفصل
    $lydData = array_filter($payrollData, function ($data) {
        return $data['currency'] === 'LYD';
    });

    $usdData = array_filter($payrollData, function ($data) {
        return $data['currency'] === 'USD';
    });

    $totals = [
        'lyd' => [
            'employees' => count($lydData),
            'base_salary' => array_sum(array_column($lydData, 'base_salary')),
            'net_salary' => array_sum(array_column($lydData, 'net_salary'))
        ],
        'usd' => [
            'employees' => count($usdData),
            'base_salary' => array_sum(array_column($usdData, 'base_salary')),
            'net_salary' => array_sum(array_column($usdData, 'net_salary'))
        ],
        'all' => [
            'employees' => count($payrollData),
            'base_salary' => array_sum(array_column($payrollData, 'base_salary')),
            'net_salary' => array_sum(array_column($payrollData, 'net_salary'))
        ]
    ];

    $filters = [
        'month' => $month,
        'department_id' => $selectedDepartmentId,
        'project_id' => $selectedProjectId,
        'status' => $selectedStatus,
        'attendance_days' => $selectedAttendanceDays,
        'currency' => $selectedCurrency,
        'salary_range' => $selectedSalaryRange
    ];

    return view('payroll-summary', compact(
        'payrollData',
        'departments',
        'projects',
        'totals',
        'filters'
    ));
}



    public function summaryExcluded(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        // الحصول على جميع المشاريع والأقسام
        $departments = Department::whereIn('id', function ($query) use ($projectIds) {
            $query->select('department_id')
                ->from('employees')
                ->whereIn('project_id', $projectIds)
                ->distinct();
        })->select('id', 'name')->get();

        $projects = Project::whereIn('id', $projectIds)
            ->select('id', 'name')
            ->get();

        // الحصول على قيم الفلاتر من الطلب
        $month = $request->query('month', now()->format('Y-m'));
        $selectedDepartmentId = $request->query('department_id', 'all');
        $selectedProjectId = $request->query('project_id', 'all');
        $selectedStatus = $request->query('status', 'all');
        $selectedAttendanceDays = $request->query('attendance_days', 'all');
        $selectedCurrency = $request->query('currency', 'all');
        $selectedSalaryRange = $request->query('salary_range', 'all');
        $exchangeRate = $request->query('exchange_rate', 5.00); // Default exchange rate

        // Validate exchange rate
        $request->validate([
            'exchange_rate' => 'nullable|numeric|min:0',
        ]);

        // التأكد من صيغة الشهر
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        // حساب بيانات المرتبات
        $payrollData = [];
        if (!empty($projectIds)) {
            $payrollData = $this->payrollService->calculatePayroll(
                $month,
                null,
                $selectedDepartmentId !== 'all' ? $selectedDepartmentId : null,
                $selectedProjectId !== 'all' ? $selectedProjectId : null,
                $projectIds
            );

            // جلب الراتب الأساسي الأصلي من قاعدة بيانات الموظفين
            $employeeIds = array_column($payrollData, 'employee_id');
            $baseSalaries = Employee::whereIn('id', $employeeIds)
                ->pluck('base_salary', 'id')
                ->toArray();

            foreach ($payrollData as &$record) {
                $record['base_salary'] = (float) ($baseSalaries[$record['employee_id']] ?? 0);
            }
            unset($record);
        }

        // استبعاد من حضروا 10 أيام أو أقل وكانوا لغير نشطين
        $excludedData = array_filter($payrollData, function ($data) {
            return (($data['actual_working_days'] ?? 0) <= 10) && ($data['is_active'] == false);
        });

        // الاحتفاظ فقط بالموظفين الآخرين
        $payrollData = array_filter($payrollData, function ($data) {
            return !(($data['actual_working_days'] ?? 0) <= 10 && $data['is_active'] == false);
        });

        // إعادة ترتيب المفاتيح بعد الاستبعاد
        $payrollData = array_values($payrollData);
        $excludedData = array_values($excludedData);

        // تطبيق الفلاتر الإضافية
        if ($selectedStatus !== 'all') {
            $payrollData = array_filter($payrollData, function ($data) use ($selectedStatus) {
                return $data['is_active'] == ($selectedStatus === 'active');
            });
        }

        if ($selectedAttendanceDays !== 'all') {
            $payrollData = array_filter($payrollData, function ($data) use ($selectedAttendanceDays) {
                $workingDays = $data['actual_working_days'] ?? 0;
                switch ($selectedAttendanceDays) {
                    case 'lt10': return $workingDays < 10;
                    case 'lt15': return $workingDays < 15;
                    case '15-20': return $workingDays >= 15 && $workingDays <= 20;
                    case 'gt20': return $workingDays > 20;
                    default: return true;
                }
            });
        }

        if ($selectedCurrency !== 'all') {
            $payrollData = array_filter($payrollData, function ($data) use ($selectedCurrency) {
                return $data['currency'] === $selectedCurrency;
            });
        }

        if ($selectedSalaryRange !== 'all') {
            $payrollData = array_filter($payrollData, function ($data) use ($selectedSalaryRange) {
                $netSalary = $data['net_salary'] ?? 0;
                switch ($selectedSalaryRange) {
                    case 'lt1000': return $netSalary < 1000;
                    case '1000-2000': return $netSalary >= 1000 && $netSalary <= 2000;
                    case '2000-3000': return $netSalary >= 2000 && $netSalary <= 3000;
                    case 'gt3000': return $netSalary > 3000;
                    default: return true;
                }
            });
        }

        // إعادة ترتيب المفاتيح بعد التصفية
        $payrollData = array_values($payrollData);

        // حساب الإجماليات لكل عملة بشكل منفصل
        $lydData = array_filter($payrollData, function ($data) {
            return $data['currency'] === 'LYD';
        });

        $usdData = array_filter($payrollData, function ($data) {
            return $data['currency'] === 'USD';
        });

        $totals = [
            'lyd' => [
                'employees' => count($lydData),
                'base_salary' => array_sum(array_column($lydData, 'base_salary')),
                'net_salary' => array_sum(array_column($lydData, 'net_salary'))
            ],
            'usd' => [
                'employees' => count($usdData),
                'base_salary' => array_sum(array_column($usdData, 'base_salary')),
                'net_salary' => array_sum(array_column($usdData, 'net_salary'))
            ],
            'all' => [
                'employees' => count($payrollData),
                'base_salary' => array_sum(array_column($payrollData, 'base_salary')),
                'net_salary' => array_sum(array_column($payrollData, 'net_salary'))
            ]
        ];

        $excludedLyd = array_filter($excludedData, fn($d) => $d['currency'] === 'LYD');
        $excludedUsd = array_filter($excludedData, fn($d) => $d['currency'] === 'USD');

        $excludedTotals = [
            'employees' => count($excludedData),
            'base_salary' => array_sum(array_column($excludedData, 'base_salary')),
            'net_salary' => array_sum(array_column($excludedData, 'net_salary')),
            'lyd_base' => array_sum(array_column($excludedLyd, 'base_salary')),
            'lyd_net' => array_sum(array_column($excludedLyd, 'net_salary')),
            'usd_base' => array_sum(array_column($excludedUsd, 'base_salary')),
            'usd_net' => array_sum(array_column($excludedUsd, 'net_salary')),
        ];

        $filters = [
            'month' => $month,
            'department_id' => $selectedDepartmentId,
            'project_id' => $selectedProjectId,
            'status' => $selectedStatus,
            'attendance_days' => $selectedAttendanceDays,
            'currency' => $selectedCurrency,
            'salary_range' => $selectedSalaryRange,
            'exchange_rate' => $exchangeRate
        ];

        return view('payroll-summary-excluded', compact(
            'payrollData',
            'departments',
            'projects',
            'totals',
            'filters',
            'excludedTotals'
        ));
    }


private function getEmptyTotals()
{
    return [
        'base_salary' => 0,
        'total_penalties' => 0,
        'total_bonuses' => 0,
        'total_allowances' => 0,
        'total_advances' => 0,
        'net_salary' => 0,
    ];
}
public function printLight(Request $request)
{
    $user = Auth::user();
    
    // 🆕 حفظ جميع الإعدادات في الجلسة
    $settings = [
        'exchange_rate' => max(0.01, (float) $request->query('exchange_rate', 7.00)),
        'month' => $request->query('month', now()->format('Y-m')),
        'attendance_filter' => $request->query('attendance_filter', 'all'),
        'department_id' => $request->query('department_id'),
        'employee_id' => $request->query('employee_id'),
        'project_id' => $request->query('project_id'),
        'selected_projects' => $request->session()->get('selected_projects', [])
    ];
    
    $request->session()->put('payroll_settings', $settings);
    
    $selectedProjects = $settings['selected_projects'];
    $projectIds = is_array($selectedProjects) ? $selectedProjects : [];
    $exchangeRate = $settings['exchange_rate'];
    $month = $settings['month'];

    if (empty($projectIds)) {
        return view('payroll-print.payroll-print-light', [
            'payrollData' => [],
            'employees' => [],
            'departments' => [],
            'projects' => [],
            'month' => $month,
            'selectedEmployeeId' => null,
            'selectedDepartmentId' => null,
            'selectedProjectId' => null,
            'attendanceFilter' => $settings['attendance_filter'],
            'lydTotals' => $this->getEmptyTotals(),
            'usdTotals' => $this->getEmptyTotals(),
            'exchangeRate' => $exchangeRate,
            'projectTotals' => [], // 🆕 فارغة
            'grandTotalLYD' => $this->getEmptyTotals(), // 🆕 فارغة
            'grandTotalUSD' => $this->getEmptyTotals(), // 🆕 فارغة
            'totalEmployeeCount' => 0,
            'excludedCount' => 0,
            'selectedProjects' => $selectedProjects,
        ]);
    }

    // --- جلب المشاريع المختارة ---
    $projects = Project::whereIn('id', $projectIds)->select('id', 'name')->get();

    // --- جلب الموظفين ---
    $employees = Employee::whereIn('project_id', $projectIds)
        ->with(['shift', 'project'])
        ->select('id', 'name', 'department_id', 'base_salary', 'currency', 'is_active', 'hire_date', 'shift_id', 'project_id')
        ->get();

    // --- جلب الأقسام ---
    $departments = Department::whereIn('id', function ($query) use ($projectIds) {
        $query->select('department_id')
              ->from('employees')
              ->whereIn('project_id', $projectIds)
              ->distinct();
    })->select('id', 'name')->get();

    // --- معالجة الفلاتر ---
    $selectedEmployeeId = $settings['employee_id'];
    $selectedDepartmentId = $settings['department_id'];
    
    // ✅ دعم اختيار مشروع مباشر، حتى لو لم يمر بالـ selected_projects
$selectedProjectId = $request->query('project_id');

// إذا أرسل مشروعًا محددًا (وليس فارغًا)، وله صلاحية عليه — اعتبره أولوية
if ($selectedProjectId && $selectedProjectId !== '') {
    // التحقق من أن المستخدم له حق الوصول لهذا المشروع
    $userProjectIds = Auth::user()->projects()->pluck('project_id')->toArray();
    if (in_array((int)$selectedProjectId, $userProjectIds)) {
        // ✅ مشروع مسموح — خذ به
        $projectIds = [(int)$selectedProjectId]; // ✅ حدّث projectIds لتقتصر على المشروع المُختار
    } else {
        // رفض المشروع غير المصرّح به
        $selectedProjectId = null;
        $projectIds = array_filter($projectIds); // احتفظ بالقديم إذا وُجد
    }
} else {
    // لا مشروع مختار — اعرض على جميع المشاريع المحددة في selected_projects
    $selectedProjectId = null;
}
    
    $attendanceFilter = $settings['attendance_filter'];

    // التحقق من صيغة الشهر
    if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
        $month = now()->format('Y-m');
    }

    // 🆕 كاش للصفحة الرئيسية فقط
    $cacheKey = 'payroll_print_light_' . md5(
        'user_' . $user->id . 
        '_month_' . $month .
        '_projects_' . implode(',', $projectIds) .
        '_dept_' . ($selectedDepartmentId ?? 'all') .
        '_emp_' . ($selectedEmployeeId ?? 'all') .
        '_attendance_' . $attendanceFilter .
        '_rate_' . $exchangeRate
    );

    $data = Cache::remember($cacheKey, 3600, function() use (
        $month, $selectedEmployeeId, $selectedDepartmentId, $selectedProjectId, 
        $projectIds, $attendanceFilter, $projects, $employees, $departments, $exchangeRate, $selectedProjects
    ) {
        
        // --- 1. حساب payrollData الأساسي فقط ---
        $payrollData = $this->payrollService->calculatePayroll(
            $month,
            $selectedEmployeeId,
            $selectedDepartmentId,
            $selectedProjectId,
            $projectIds
        );

        // ✅ تطبيق فلتر الحضور
        $payrollData = array_filter($payrollData, function ($data) use ($attendanceFilter) {
            $workingDays = $data['actual_working_days'] ?? 0;
            $isActive = $data['is_active'] ?? false;
            
            return match ($attendanceFilter) {
                'exclude_low_attendance' => !(!$isActive && $workingDays <= 10),
                'only_low_inactive'      => !$isActive && $workingDays <= 10,
                default                  => true,
            };
        });
        $payrollData = array_values($payrollData);

        // ✅ حساب عدد الموظفين المستثنين
        $excludedCount = count(array_filter($payrollData, fn($item) => ($item['excluded_from_payroll'] ?? false)));
        $totalEmployeeCount = count($payrollData);

        // 🆕 إرجاع projectTotals فارغة - مش هنحسبها هنا
        $projectTotals = [];
        $grandTotalLYD = $this->getEmptyTotals();
        $grandTotalUSD = $this->getEmptyTotals();

        // --- حساب lydTotals و usdTotals الأساسية فقط ---
        $eligiblePayrollData = array_filter($payrollData, fn($item) => !($item['excluded_from_payroll'] ?? false));

        $lydTotals = [
            'base_salary' => collect($eligiblePayrollData)->where('currency', 'LYD')->sum('base_salary'),
            'total_penalties' => collect($eligiblePayrollData)->where('currency', 'LYD')->sum('total_penalties'),
            'total_bonuses' => collect($eligiblePayrollData)->where('currency', 'LYD')->sum('total_bonuses'),
            'total_allowances' => collect($eligiblePayrollData)->where('currency', 'LYD')->sum('total_allowances'),
            'total_advances' => collect($eligiblePayrollData)->where('currency', 'LYD')->sum('total_advances'),
            'net_salary' => collect($eligiblePayrollData)->where('currency', 'LYD')->sum('net_salary'),
        ];

        $usdTotals = [
            'base_salary' => collect($eligiblePayrollData)->where('currency', 'USD')->sum('base_salary'),
            'total_penalties' => collect($eligiblePayrollData)->where('currency', 'USD')->sum('total_penalties'),
            'total_bonuses' => collect($eligiblePayrollData)->where('currency', 'USD')->sum('total_bonuses'),
            'total_allowances' => collect($eligiblePayrollData)->where('currency', 'USD')->sum('total_allowances'),
            'total_advances' => collect($eligiblePayrollData)->where('currency', 'USD')->sum('total_advances'),
            'net_salary' => collect($eligiblePayrollData)->where('currency', 'USD')->sum('net_salary'),
        ];

        // 🆕 إرجاع البيانات الأساسية فقط
        return compact(
            'payrollData',
            'employees',
            'departments', 
            'projects',
            'month',
            'selectedEmployeeId',
            'selectedDepartmentId', 
            'selectedProjectId',
            'attendanceFilter',
            'lydTotals',
            'usdTotals', 
            'exchangeRate',
            'projectTotals',        // 🆕 فارغة
            'grandTotalLYD',        // 🆕 فارغة  
            'grandTotalUSD',        // 🆕 فارغة
            'totalEmployeeCount',
            'excludedCount',
            'selectedProjects'
        );
    });

    // 🆕 إضافة مؤشر أن البيانات من الكاش (اختياري)
    if (!app()->runningInConsole()) {
        $data['fromCache'] = Cache::has($cacheKey);
    }

    return view('payroll-print.payroll-print-light', $data);
} 

public function projectsSummary(Request $request)
{
    $user = Auth::user();
    
    // جلب الإعدادات من الجلسة
    $settings = $request->session()->get('payroll_settings', [
        'exchange_rate' => 7.00,
        'month' => now()->format('Y-m'),
        'selected_projects' => []
    ]);
    
    $exchangeRate = $settings['exchange_rate'];
    $month = $settings['month'];
    $selectedProjects = $settings['selected_projects'];
    
    // استخدام selected_projects فقط
    $projectIds = is_array($selectedProjects) && !empty($selectedProjects) 
        ? $selectedProjects 
        : [];

    \Log::info('Selected Projects in Summary:', $selectedProjects);
    \Log::info('Project IDs to display:', $projectIds);

    if (empty($projectIds)) {
        return view('payroll-print.payroll-projects-summary', [
            'projectTotals' => [],
            'projects' => collect(),
            'exchangeRate' => $exchangeRate,
            'month' => $month,
            'grandTotalLYD' => $this->getEmptyTotals(),
            'grandTotalUSD' => $this->getEmptyTotals()
        ]);
    }

    // جلب المشاريع المختارة فقط
    $projects = Project::whereIn('id', $projectIds)->get();

    \Log::info('Projects from database:', $projects->pluck('id', 'name')->toArray());

    $cacheKey = 'projects_summary_' . md5(
        'user_' . $user->id . 
        '_month_' . $month .
        '_projects_' . implode(',', $projectIds) .
        '_rate_' . $exchangeRate
    );

    $data = Cache::remember($cacheKey, 3600, function() use ($month, $projects, $exchangeRate) {
        
        $projectTotals = [];
        $grandTotalLYD = $this->getEmptyTotals();
        $grandTotalUSD = $this->getEmptyTotals();

        foreach ($projects as $project) {
            // جلب بيانات الرواتب للمشروع (بما فيهم المستبعدون)
            $rawPayrollData = $this->payrollService->calculatePayroll(
                $month,
                null,
                null,
                $project->id,
                [$project->id]
            );

            if (empty($rawPayrollData)) {
                \Log::info("Project {$project->name} has no employees — skipping.");
                continue;
            }

            // فصل الموظفين النشطين عن المستبعدين
            $activeEmployees = array_filter($rawPayrollData, fn($data) => !($data['excluded_from_payroll'] ?? false));
            $excludedCount = count($rawPayrollData) - count($activeEmployees);

            // ✅ تخطي المشروع إذا مافيش موظفين نشطين (حتى لو فيه مستبعدون)
            if (empty($activeEmployees)) {
                \Log::info("Project {$project->name} has only excluded employees — skipping.");
                continue;
            }

            // إعداد هيكل المشروع
            $projectTotals[$project->id] = [
                'project_name' => $project->name,
                'lyd' => $this->getEmptyTotals(),
                'usd' => $this->getEmptyTotals(),
                'employee_count' => count($activeEmployees),
                'excluded_count' => $excludedCount,
            ];

            // تجميع المبالغ
            foreach ($activeEmployees as $data) {
                $currency = $data['currency'];
                $target = $currency === 'USD' ? 'usd' : 'lyd';

                foreach (['base_salary', 'total_penalties', 'total_bonuses', 'total_allowances', 'total_advances', 'net_salary'] as $key) {
                    $value = $data[$key] ?? 0;
                    $projectTotals[$project->id][$target][$key] += $value;
                    
                    if ($currency === 'LYD') {
                        $grandTotalLYD[$key] += $value;
                    } else {
                        $grandTotalUSD[$key] += $value;
                    }
                }
            }
        }

        return compact('projectTotals', 'projects', 'grandTotalLYD', 'grandTotalUSD');
    });

    // التأكد من وجود جميع المتغيرات
    $projectTotals = $data['projectTotals'] ?? [];
    $projects = $data['projects'] ?? collect();
    $grandTotalLYD = $data['grandTotalLYD'] ?? $this->getEmptyTotals();
    $grandTotalUSD = $data['grandTotalUSD'] ?? $this->getEmptyTotals();

    \Log::info('Final active projects:', array_keys($projectTotals));

    return view('payroll-print.payroll-projects-summary', compact(
        'projectTotals', 'projects', 'exchangeRate', 'month', 'grandTotalLYD', 'grandTotalUSD'
    ));
}
public function toggleMonthlyExclusion(Request $request)
{
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'payroll_month' => 'required|regex:/^\d{4}-\d{2}$/',
    ]);

    $exists = MonthlyPayrollExclusion::where('employee_id', $request->employee_id)
        ->where('payroll_month', $request->payroll_month)
        ->exists();

    if ($exists) {
        MonthlyPayrollExclusion::where('employee_id', $request->employee_id)
            ->where('payroll_month', $request->payroll_month)
            ->delete();
    } else {
        MonthlyPayrollExclusion::create([
            'employee_id' => $request->employee_id,
            'payroll_month' => $request->payroll_month,
            'reason' => $request->reason ?? null,
        ]);
    }

    return back()->with('success', 'تم تحديث حالة الاستثناء بنجاح.');
}

public function getEmployeePayrollDetails($employeeId, Request $request)
{
    $month = $request->query('month', now()->format('Y-m'));
    $exchangeRate = $request->query('exchange_rate', 7.00);
    
    // جلب بيانات الموظف
    $employee = Employee::with(['department', 'project'])->find($employeeId);
    
    if (!$employee) {
        return response('<div class="alert alert-danger">الموظف غير موجود</div>');
    }
    
    // ✅ استخدام الـ service الموجود في الـ constructor بدلاً من إنشاء جديد
    $payrollData = $this->payrollService->calculatePayroll(
        $month,
        $employeeId, // موظف واحد فقط
        null, 
        null, 
        Auth::user()->projects()->pluck('project_id')->toArray()
    );
    
    $data = $payrollData[0] ?? null;
    
    if (!$data) {
        return response('<div class="alert alert-warning">لا توجد بيانات مرتب لهذا الموظف</div>');
    }
    
    return view('payroll-print.employee-payroll-details', compact('data', 'month', 'exchangeRate'));
}

public function selectProjects(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    if (empty($projectIds)) {
        return redirect()->route('payroll.v2.index')
            ->with('error', 'غير مصرح لك بالوصول لأنك غير مرتبط بأي مشاريع 🚫');
    }

    $projects = Project::whereIn('id', $projectIds)->get();
    $selectedProjects = $request->session()->get('selected_projects', []);

    return view('payroll-print.payroll-select-projects', compact('projects', 'selectedProjects'));
}

public function processSelectedProjects(Request $request)
{
    $request->validate([
        'projects' => 'required|array|min:1',
        'projects.*' => 'exists:projects,id'
    ]);

    $user = Auth::user();
    $userProjectIds = $user->projects()->pluck('project_id')->toArray();
    $selectedProjects = array_intersect($request->projects, $userProjectIds);

    if (empty($selectedProjects)) {
        return redirect()->route('payroll.select-projects')
            ->with('error', 'يجب اختيار مشاريع صالحة تابعة لك 🚫');
    }

    $request->session()->put('selected_projects', $selectedProjects);
    return redirect()->route('payroll.print-light');
}
}