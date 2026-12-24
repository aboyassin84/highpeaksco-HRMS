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
use App\Services\PayrollCalculationService;
use App\Support\MealAllowanceAmounts;
use App\Models\MonthlyPayrollExclusion;
use App\Models\ProjectExchangeRate;
use Illuminate\Support\Str;


class PayrollController extends Controller
{
    
    
     protected $payrollService;
    
    public function __construct(PayrollCalculationService $payrollService)
{
    $this->payrollService = $payrollService;
}
    
private function getProjectExchangeRate($projectId, $month)
{
    // إذا لم يكن هناك مشروع محدد
    if (!$projectId || $projectId === 'all' || $projectId === 'none') {
        return null;
    }
    
    // جلب سعر الصرف من الجدول
    $rate = ProjectExchangeRate::where('project_id', $projectId)
        ->where('month', $month)
        ->first();
    
    // ⭐ التعديل: إذا لم يوجد سعر مخصص، نرجع null
    // ولا نرجع 1.00 لأن هذا يعني تحويل الدولار إلى LYD بسعر 1:1 وهو خطأ
    return $rate ? $rate->exchange_rate : null;
}

/**
 * الحصول على خيارات فلتر الأقسام
 * ⭐ تم تبسيطها: multi-select يعتمد على جدول departments مباشرة
 */
private function getDepartmentFilterOptions()
{
    return [
        'all' => 'كل الأقسام',
    ];
}

/**
 * الحصول على خيارات فلتر العملات
 */
private function getCurrencyFilterOptions()
{
    return [
        'all' => 'كل العملات',
        'LYD' => 'الدينار الليبي فقط',
        'USD' => 'الدولار الأمريكي فقط'
    ];
}


public function index(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    if (empty($projectIds)) {
        return view('payroll', [
            'employees' => collect([]),
            'departments' => collect([]),
            'projects' => collect([]),
            'month' => $request->query('month', now()->format('Y-m')),
            'selectedEmployeeId' => null,
            'selectedProjectId' => null,
            'selectedEmployeeData' => null,
            'isFinalized' => false,
        ]);
    }
    
    // جلب الأقسام المتاحة
    $departments = Department::whereIn('id', function ($query) use ($projectIds) {
        $query->select('department_id')
            ->from('employees')
            ->whereIn('project_id', $projectIds)
            ->distinct();
    })->select('id', 'name')->get();
    
    // جلب المشاريع
    $projects = Project::whereIn('id', $projectIds)
        ->select('id', 'name')
        ->orderBy('name')
        ->get();
    
    // جلب جميع الموظفين للفلتر مع الشيفتات
    $employees = Employee::whereIn('project_id', $projectIds)
        ->with('shift', 'department', 'project')
        ->select('id', 'name', 'department_id', 'base_salary', 'currency', 'is_active', 'hire_date', 'shift_id', 'project_id')
        ->get();
    
    $month = $request->query('month', now()->format('Y-m'));
    $selectedEmployeeId = $request->query('employee_id');
    $selectedProjectId = $request->query('project_id');
    
    if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
        $month = now()->format('Y-m');
    }
    
    // التحقق من أن الشهر مقفل أم لا
    $isFinalized = Payroll::where('month', $month)
        ->whereIn('employee_id', function ($query) use ($projectIds) {
            $query->select('id')
                ->from('employees')
                ->whereIn('project_id', $projectIds);
        })
        ->where('status', 'finalized')
        ->exists();
    
    // جلب بيانات الموظف المختار فقط (إن وجد)
    $selectedEmployeeData = null;
    if ($selectedEmployeeId) {
        $employee = $employees->firstWhere('id', $selectedEmployeeId);
        
        if ($employee) {
            if (!$selectedProjectId) {
                $selectedProjectId = $employee->project_id;
            }
            $startDate = Carbon::parse($month . '-01')->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();
            
            // ✅ جلب جميع الخصومات في الشهر (بغض النظر عن الحضور)
            $penalties = EmployeePenalty::where('employee_id', $selectedEmployeeId)
                ->whereBetween('applied_date', [$startDate, $endDate])
                ->get()
                ->map(function($penalty) {
                    return [
                        'id' => $penalty->id,
                        'amount' => $penalty->amount,
                        'applied_date' => $penalty->applied_date,
                        'notes' => $penalty->notes ?? 'خصم',
                        'percentage' => $penalty->percentage_days ?? null,
                        'hours' => $penalty->hours ?? null,
                        'hourly_percentage' => $penalty->hourly_percentage ?? null,
                    ];
                });
            
            // ✅ جلب جميع المكافآت في الشهر (بغض النظر عن الحضور)
            $bonuses = EmployeeBonus::where('employee_id', $selectedEmployeeId)
                ->whereBetween('applied_date', [$startDate, $endDate])
                ->get()
                ->map(function($bonus) {
                    return [
                        'id' => $bonus->id,
                        'amount' => $bonus->amount,
                        'applied_date' => $bonus->applied_date,
                        'notes' => $bonus->notes ?? 'مكافأة',
                        'percentage' => $bonus->percentage_days ?? null,
                        'hours' => $bonus->hours ?? null,
                        'hourly_percentage' => $bonus->hourly_percentage ?? null,
                    ];
                });
            
            // حساب أيام الحضور
            $attendanceDays = Attendance::where('employee_id', $selectedEmployeeId)
                ->whereBetween('date', [$startDate, $endDate])
                ->whereIn('status', ['present', 'on_mission'])
                ->count();
            
            // إجمالي الخصومات والمكافآت
            $totalPenalties = $penalties->sum('amount');
            $totalBonuses = $bonuses->sum('amount');
            
            // صافي الراتب
            $netSalary = $employee->base_salary - $totalPenalties + $totalBonuses;
            
            $selectedEmployeeData = [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'department_name' => $employee->department ? $employee->department->name : '-',
                'department_id' => $employee->department_id,
                'project_name' => $employee->project ? $employee->project->name : '-',
                'project_id' => $employee->project_id,
                'base_salary' => $employee->base_salary,
                'original_base_salary' => $employee->base_salary,
                'currency' => $employee->currency,
                'is_active' => $employee->is_active,
                'working_days' => $attendanceDays,
                'actual_working_days' => $attendanceDays,
                'total_penalties' => $totalPenalties,
                'total_bonuses' => $totalBonuses,
                'net_salary' => $netSalary,
                'penalties_details' => $penalties->toArray(),
                'bonuses_details' => $bonuses->toArray(),
                'is_finalized' => $isFinalized,
                'shift_hours' => $employee->shift ? $employee->shift->hours : null,
                'hire_date' => $employee->hire_date ? Carbon::parse($employee->hire_date)->format('Y-m-d') : null,
                'excluded_from_payroll' => false,
            ];
        }
    }
    
    return view('payroll', [
        'employees' => $employees,
        'departments' => $departments,
        'projects' => $projects,
        'month' => $month,
        'selectedEmployeeId' => $selectedEmployeeId,
        'selectedProjectId' => $selectedProjectId,
        'selectedEmployeeData' => $selectedEmployeeData,
        'isFinalized' => $isFinalized,
    ]);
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
            return redirect()->route('payroll.index', ['month' => $request->input('month')])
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
            return redirect()->route('payroll.index', ['month' => $month])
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
            return redirect()->route('payroll.index', ['month' => $month])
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
            return redirect()->route('payroll.index', ['month' => $month])
                ->with('success', 'تم اعتماد رواتب الشهر بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('payroll.index', ['month' => $month])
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
        return redirect()->route('payroll.index', ['month' => $request->input('month')])
            ->with('error', 'غير مصرح لك بإضافة خصم لأنك غير مرتبط بأي مشاريع 🚫');
    }
    
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'month' => 'required|regex:/^\d{4}-\d{2}$/',
        'notes' => 'required|string|max:255',
        'penalty_type' => 'required|in:percentage,fixed,hourly_percentage',
        'percentage_days' => 'nullable|required_if:penalty_type,percentage|numeric|min:0|max:30',
        'hourly_percentage' => 'nullable|required_if:penalty_type,hourly_percentage|numeric|min:0.01',
        'hours' => 'nullable|required_if:penalty_type,hourly_percentage|numeric|min:0.01',
        'fixed_amount' => 'nullable|required_if:penalty_type,fixed|numeric|min:0.01',
        'applied_date' => 'required|date',
    ]);
    
    $employee = Employee::with('shift')->findOrFail($request->employee_id);
    if (!in_array($employee->project_id, $projectIds)) {
        return redirect()->route('payroll.index', ['month' => $request->input('month')])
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
        return redirect()->route('payroll.index', ['month' => $month, 'employee_id' => $request->employee_id])
            ->with('error', 'لا يمكن إضافة خصم لهذا الشهر لأنه مغلق.');
    }

    $amount = 0;
    $notes = trim($request->notes);
    $days = 0;

    if ($request->penalty_type === 'percentage') {
        $days = floatval($request->percentage_days);
        
        if ($days > 30) {
            $days = 30;
        }
        if ($days < 0) {
            $days = 0;
        }
        
        $dailyRate = $employee->base_salary / 30;
        $amount = round($dailyRate * $days, 2);

        if ($days == floor($days)) {
            $dayText = $days == 1 ? 'يوم' : ($days . ' أيام');
        } else {
            $fraction = $days - floor($days);
            $whole = floor($days);
            if ($fraction == 0.5) {
                $dayText = ($whole > 0 ? $whole . ' ' : '') . 'نصف يوم';
            } else {
                $dayText = $days . ' يوم';
            }
        }
        
        $notes .= ($notes ? " " : "") . "(خصم {$dayText})";
        
    } elseif ($request->penalty_type === 'hourly_percentage') {
        if (!$employee->shift || !$employee->shift->hours || $employee->shift->hours <= 0) {
            return redirect()->route('payroll.index', ['month' => $month, 'employee_id' => $request->employee_id])
                ->with('error', 'لا يمكن إضافة خصم بنسبة بالساعة لأن الموظف ليس لديه شيفت محدد.');
        }
        $shiftHours = $employee->shift->hours;
        $hourlyRate = $employee->base_salary / (30 * $shiftHours);
        $hours = min($request->hours, 200);
        $amount = round($hourlyRate * $request->hourly_percentage * $hours, 2);
        
        $percentText = '';
        $hourlyPercent = (float)$request->hourly_percentage;
        switch ($hourlyPercent) {
            case 0.25: $percentText = 'ربع'; break;
            case 0.5: $percentText = 'نصف'; break;
            case 1: $percentText = 'كامل'; break;
            case 1.5: $percentText = 'واحد ونصف'; break;
            case 2: $percentText = 'ضعف'; break;
            default: $percentText = $hourlyPercent;
        }
        $notes .= ($notes ? " " : "") . "(خصم {$hours} ساعات × {$percentText} أجر الساعة)";
        
    } else {
        $amount = $request->fixed_amount;
    }
    
    $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date)->startOfDay() : null;
    $appliedDate = Carbon::parse($request->applied_date)->startOfDay();
    
    if ($hireDate && $appliedDate->lt($hireDate)) {
        return redirect()->route('payroll.index', [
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
            'notes' => $notes,
        ]);
        DB::commit();
        return redirect()->route('payroll.index', ['month' => $month, 'employee_id' => $request->employee_id])
            ->with('success', 'تم إضافة الخصم بنجاح.');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->route('payroll.index', ['month' => $month, 'employee_id' => $request->employee_id])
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
        return redirect()->route('payroll.index', ['month' => Carbon::parse($request->applied_date)->format('Y-m')])
            ->with('error', 'غير مصرح لك بإضافة مكافأة لأنك غير مرتبط بأي مشاريع 🚫');
    }
    
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'notes' => 'required|string|max:255',
        'bonus_type' => 'required|in:percentage,fixed,hourly_percentage',
        'percentage_days' => 'nullable|required_if:bonus_type,percentage|numeric|min:0|max:30',
        'hourly_percentage' => 'nullable|required_if:bonus_type,hourly_percentage|numeric|min:0.01',
        'hours' => 'nullable|required_if:bonus_type,hourly_percentage|numeric|min:0.01',
        'fixed_amount' => 'nullable|required_if:bonus_type,fixed|numeric|min:0.01',
        'applied_date' => 'required|date',
    ]);
    
    $employee = Employee::with('shift')->findOrFail($request->employee_id);
    if (!in_array($employee->project_id, $projectIds)) {
        return redirect()->route('payroll.index', ['month' => Carbon::parse($request->applied_date)->format('Y-m')])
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
        return redirect()->route('payroll.index', [
            'employee_id' => $request->employee_id,
            'month' => $month,
        ])->with('error', 'الشهر مغلق، لا يمكن إضافة مكافأة.');
    }

    $bonusAmount = 0;
    $notes = trim($request->notes);
    $days = 0;

    if ($request->bonus_type === 'percentage') {
        $days = floatval($request->percentage_days);
        
        if ($days > 30) {
            $days = 30;
        }
        if ($days < 0) {
            $days = 0;
        }
        
        $dailyRate = $employee->base_salary / 30;
        $bonusAmount = round($dailyRate * $days, 2);

        if ($days == floor($days)) {
            $dayText = $days == 1 ? 'يوم' : ($days . ' أيام');
        } else {
            $fraction = $days - floor($days);
            $whole = floor($days);
            if ($fraction == 0.5) {
                $dayText = ($whole > 0 ? $whole . ' ' : '') . 'نصف يوم';
            } else {
                $dayText = $days . ' يوم';
            }
        }
        
        $notes .= ($notes ? " " : "") . "(مكافأة {$dayText})";
        
    } elseif ($request->bonus_type === 'hourly_percentage') {
        if (!$employee->shift || !$employee->shift->hours || $employee->shift->hours <= 0) {
            return redirect()->route('payroll.index', ['month' => $month, 'employee_id' => $request->employee_id])
                ->with('error', 'لا يمكن إضافة مكافأة بنسبة بالساعة لأن الموظف ليس لديه شيفت محدد.');
        }
        $shiftHours = $employee->shift->hours;
        $hourlyRate = $employee->base_salary / (30 * $shiftHours);
        $hours = min($request->hours, 200);
        $bonusAmount = round($hourlyRate * $request->hourly_percentage * $hours, 2);
        
        $percentText = '';
        $hourlyPercent = (float)$request->hourly_percentage;
        switch ($hourlyPercent) {
            case 0.25: $percentText = 'ربع'; break;
            case 0.5: $percentText = 'نصف'; break;
            case 1: $percentText = 'كامل'; break;
            case 1.5: $percentText = 'واحد ونصف'; break;
            case 2: $percentText = 'ضعف'; break;
            default: $percentText = $hourlyPercent;
        }
        $notes .= ($notes ? " " : "") . "(مكافأة {$hours} ساعات × {$percentText} أجر الساعة)";
        
    } else {
        $bonusAmount = $request->fixed_amount;
    }
    
    $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date)->startOfDay() : null;
    $appliedDate = Carbon::parse($request->applied_date)->startOfDay();
    
    if ($hireDate && $appliedDate->lt($hireDate)) {
        return redirect()->route('payroll.index', [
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
            'notes' => $notes,
        ]);
        DB::commit();
        return redirect()->route('payroll.index', [
            'employee_id' => $request->employee_id,
            'month' => $month,
        ])->with('success', 'تم إضافة المكافأة بنجاح.');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->route('payroll.index', [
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
$payrollData = [];
if (!empty($projectIds)) {
    $payrollData = $this->payrollService->calculatePayroll(
        $month,
        null,
        $selectedDepartmentId !== 'all' ? $selectedDepartmentId : null,
        $selectedProjectId !== 'all' ? $selectedProjectId : null,
        $projectIds
    );
    


    foreach ($payrollData as &$record) {
        $record['base_salary'] = (float) ($record['original_base_salary'] ?? $record['base_salary'] ?? 0);
    }
    unset($record);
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

    $separateMealLyd = 0;
    foreach ($usdData as $usdRow) {
        $separateMealLyd += MealAllowanceAmounts::separateLyd($usdRow);
    }

    $totals = [
        'lyd' => [
            'employees' => count($lydData),
            'base_salary' => array_sum(array_column($lydData, 'base_salary')),
            'net_salary' => array_sum(array_column($lydData, 'net_salary')) + $separateMealLyd,
            'meal_allowance' => $separateMealLyd,
        ],
        'usd' => [
            'employees' => count($usdData),
            'base_salary' => array_sum(array_column($usdData, 'base_salary')),
            'net_salary' => array_sum(array_column($usdData, 'net_salary')),
            'meal_allowance' => $separateMealLyd,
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
$exchangeRate = $this->getProjectExchangeRate(
    $selectedProjectId, 
    $month, 
    $request->query('exchange_rate', 7.00)
);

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

            foreach ($payrollData as &$record) {
                $record['base_salary'] = (float) ($record['original_base_salary'] ?? $record['base_salary'] ?? 0);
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

        $separateMealLyd = 0;
        foreach ($usdData as $usdRow) {
            $separateMealLyd += MealAllowanceAmounts::separateLyd($usdRow);
        }

        $totals = [
            'lyd' => [
                'employees' => count($lydData),
                'base_salary' => array_sum(array_column($lydData, 'base_salary')),
                'net_salary' => array_sum(array_column($lydData, 'net_salary')) + $separateMealLyd,
                'meal_allowance' => $separateMealLyd,
            ],
            'usd' => [
                'employees' => count($usdData),
                'base_salary' => array_sum(array_column($usdData, 'base_salary')),
                'net_salary' => array_sum(array_column($usdData, 'net_salary')),
                'meal_allowance' => $separateMealLyd,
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

/**
 * عرض طباعة المرتبات مع دعم الموظفين المنتقلين بين المشاريع
 * ⭐ تمت إضافة دعم multi-select للأقسام (department_ids)
 */
public function printLight(Request $request)
{
    $user = Auth::user();
    
    // ⭐⭐⭐ أولاً: جلب الفلاتر من الطلب ⭐⭐⭐
    $selectedProjectId = $request->query('project_id');
    $selectedEmployeeIds = $request->query('employee_ids', []);
    
    // معالجة selectedEmployeeIds
    if (is_string($selectedEmployeeIds) && !empty($selectedEmployeeIds)) {
        $selectedEmployeeIds = json_decode($selectedEmployeeIds, true);
    }
    if (!is_array($selectedEmployeeIds)) {
        $selectedEmployeeIds = [];
    }
    
    // ⭐⭐⭐ معالجة department_ids (multi-select) ⭐⭐⭐
    $departmentIdsInput = $request->query('department_ids', []);
    if (is_string($departmentIdsInput) && !empty($departmentIdsInput)) {
        $decoded = json_decode($departmentIdsInput, true);
        $departmentIdsInput = is_array($decoded) ? $decoded : [$departmentIdsInput];
    }
    if (!is_array($departmentIdsInput)) {
        $departmentIdsInput = [];
    }
    // فلترة القيم الفارغة والـ 'all'
    $departmentIdsInput = array_values(array_filter($departmentIdsInput, function($v) {
        return $v !== '' && $v !== null && $v !== 'all';
    }));
    // تحويل للأرقام
    $departmentIdsInput = array_map('intval', $departmentIdsInput);
    
    // ⭐ القيمة الافتراضية لسعر الصرف
    $defaultRate = 1.00;
    
    // 🆕 حفظ جميع الإعدادات في الجلسة
    $settings = [
        'exchange_rate' => max(0.01, (float) $request->query('exchange_rate', $defaultRate)),
        'month' => $request->query('month', now()->format('Y-m')),
        'attendance_filter' => $request->query('attendance_filter', 'all'),
        'department_ids' => $departmentIdsInput,                // ⭐ NEW: array
        'employee_id' => $request->query('employee_id'),
        'project_id' => $selectedProjectId,
        'currency_filter' => $request->query('currency_filter', 'all'),
        'nationality_filter' => $request->query('nationality_filter', []),
        'employee_ids' => $selectedEmployeeIds,
        'selected_projects' => $request->session()->get('selected_projects', [])
    ];
    
    // معالجة nationality_filter
    if (!is_array($settings['nationality_filter'])) {
        $settings['nationality_filter'] = $settings['nationality_filter'] === 'all' ? [] : [$settings['nationality_filter']];
    }
    
    $request->session()->put('payroll_settings', $settings);
    
    // ⭐ جلب المشاريع المختارة من الجلسة
    $selectedProjectsFromSession = $settings['selected_projects'];
    $month = $settings['month'];
    
    // ⭐⭐ المشاريع المصرح بها للمستخدم
    $userProjectIds = Auth::user()->projects()->pluck('project_id')->toArray();
    $projectIdsForDropdown = (!empty($selectedProjectsFromSession) && is_array($selectedProjectsFromSession))
        ? array_values(array_intersect($selectedProjectsFromSession, $userProjectIds))
        : $userProjectIds;
    if (empty($projectIdsForDropdown)) {
        $projectIdsForDropdown = $userProjectIds;
    }
    $projectsForDropdown = Project::whereIn('id', $projectIdsForDropdown)
        ->select('id', 'name')
        ->orderBy('name')
        ->get();
    
    // ⭐⭐⭐ تحديد المشاريع للحساب ⭐⭐⭐
    $projectIdsForCalculation = [];
    $projectIdsForFilter = [];
    
    // الحالة 1: المستخدم اختار مشروع محدد من الفلتر
    if ($selectedProjectId && $selectedProjectId !== '' && $selectedProjectId !== 'all' && $selectedProjectId !== 'none') {
        if (in_array((int)$selectedProjectId, $userProjectIds)) {
            $projectIdsForCalculation = [(int)$selectedProjectId];
            $projectIdsForFilter = [(int)$selectedProjectId];
        } else {
            if (!empty($selectedProjectsFromSession) && is_array($selectedProjectsFromSession)) {
                $projectIdsForCalculation = array_intersect($selectedProjectsFromSession, $userProjectIds);
                $projectIdsForFilter = $projectIdsForCalculation;
            } else {
                $projectIdsForCalculation = $userProjectIds;
                $projectIdsForFilter = $userProjectIds;
            }
        }
    } 
    // الحالة 2: المستخدم اختار "كل المشاريع"
    else {
        if (!empty($selectedProjectsFromSession) && is_array($selectedProjectsFromSession)) {
            $projectIdsForCalculation = array_intersect($selectedProjectsFromSession, $userProjectIds);
            $projectIdsForFilter = $projectIdsForCalculation;
        } else {
            $projectIdsForCalculation = $userProjectIds;
            $projectIdsForFilter = $userProjectIds;
        }
    }
    
    // ✅ تأكد من أن المشاريع ليست فارغة
    if (empty($projectIdsForCalculation)) {
        $projectIdsForCalculation = $userProjectIds;
        $projectIdsForFilter = $userProjectIds;
    }
    
    // ⭐ الحصول على سعر الصرف
    $firstProjectId = !empty($projectIdsForCalculation) ? $projectIdsForCalculation[0] : null;
    
    if ($selectedProjectId && $selectedProjectId !== '' && $selectedProjectId !== 'all' && $selectedProjectId !== 'none') {
        if (in_array((int)$selectedProjectId, $userProjectIds)) {
            $exchangeRate = $this->getProjectExchangeRate($selectedProjectId, $month);
        } else {
            $exchangeRate = $this->getProjectExchangeRate($firstProjectId, $month);
        }
    } else {
        $exchangeRate = $this->getProjectExchangeRate($firstProjectId, $month);
    }
    
    $projectExchangeRate = null;
    $hasExchangeRate = !is_null($exchangeRate);
    
    if ($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none') {
        $projectExchangeRate = \App\Models\ProjectExchangeRate::where('project_id', $selectedProjectId)
            ->where('month', $month)
            ->first();
    }

    $departmentFilterOptions = $this->getDepartmentFilterOptions();
    $currencyFilterOptions = $this->getCurrencyFilterOptions();
    $nationalityFilterOptions = $this->getNationalityFilterOptions();

    if (empty($projectIdsForCalculation)) {
        return view('payroll-print.payroll-print-light', [
            'payrollData' => [],
            'employees' => [],
            'departments' => [],
            'projects' => $projectsForDropdown,
            'month' => $month,
            'selectedEmployeeId' => null,
            'selectedDepartmentIds' => [],
            'selectedDepartmentId' => null,
            'selectedProjectId' => $selectedProjectId,
            'attendanceFilter' => $settings['attendance_filter'],
            'currencyFilter' => $settings['currency_filter'],
            'nationalityFilter' => $settings['nationality_filter'],
            'departmentFilterOptions' => $departmentFilterOptions,
            'currencyFilterOptions' => $currencyFilterOptions,
            'nationalityFilterOptions' => $nationalityFilterOptions,
            'exchangeRate' => $exchangeRate,
            'hasExchangeRate' => $hasExchangeRate,
            'lydTotals' => $this->getEmptyTotals(),
            'usdTotals' => $this->getEmptyTotals(),
            'projectTotals' => [],
            'grandTotalLYD' => $this->getEmptyTotals(),
            'grandTotalUSD' => $this->getEmptyTotals(),
            'totalEmployeeCount' => 0,
            'excludedCount' => 0,
            'selectedProjects' => $selectedProjectsFromSession,
            'projectExchangeRate' => $projectExchangeRate,
            'employeesForFilter' => collect([]),
            'selectedEmployeeIds' => [],
        ]);
    }

    // --- جلب البيانات ---
    $projects = Project::whereIn('id', $projectIdsForCalculation)->select('id', 'name')->get();

    $employees = Employee::whereIn('project_id', $projectIdsForCalculation)
        ->join('departments', 'employees.department_id', '=', 'departments.id')
        ->with(['shift', 'project'])
        ->select('employees.*')
        ->orderByRaw("CASE WHEN departments.name = 'القوة التشغيلية و العمالة' THEN 0 ELSE 1 END")
        ->orderBy('employees.name', 'asc')
        ->get();
    
    $employeesForFilter = Employee::whereIn('project_id', $projectIdsForFilter)
        ->join('departments', 'employees.department_id', '=', 'departments.id')
        ->with(['shift', 'project'])
        ->select('employees.*')
        ->orderByRaw("CASE WHEN departments.name = 'القوة التشغيلية و العمالة' THEN 0 ELSE 1 END")
        ->orderBy('employees.name', 'asc')
        ->get();
    
    $departments = Department::select('id', 'name')
        ->orderByRaw("CASE WHEN name = 'القوة التشغيلية و العمالة' THEN 0 ELSE 1 END")
        ->orderBy('name', 'asc')
        ->get();

    $selectedEmployeeId = $settings['employee_id'];
    $selectedDepartmentIds = $settings['department_ids'];   // ⭐ array
    $currencyFilter = $settings['currency_filter'];
    $nationalityFilter = $settings['nationality_filter'];
    $attendanceFilter = $settings['attendance_filter'];
    
    if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
        $month = now()->format('Y-m');
    }

    $cacheKey = 'payroll_print_light_' . md5(
        'user_' . $user->id . 
        '_month_' . $month .
        '_projects_' . implode(',', $projectIdsForCalculation) .
        '_dept_' . (!empty($selectedDepartmentIds) ? implode(',', $selectedDepartmentIds) : 'all') .
        '_currency_' . $currencyFilter .
        '_nationality_' . implode(',', (array)$nationalityFilter) .
        '_emp_' . ($selectedEmployeeId ?? 'all') .
        '_emp_ids_' . implode(',', $selectedEmployeeIds) .
        '_attendance_' . $attendanceFilter .
        '_rate_' . ($exchangeRate ?? 'null')
    );

    $data = Cache::remember($cacheKey, 10, function() use (
        $month, $selectedEmployeeId, $selectedDepartmentIds, $selectedProjectId, 
        $projectIdsForCalculation, $attendanceFilter, $currencyFilter,
        $nationalityFilter, $selectedEmployeeIds,
        $projects, $employees, $departments, $exchangeRate, $selectedProjectsFromSession, 
        $projectExchangeRate, $departmentFilterOptions, $currencyFilterOptions, 
        $nationalityFilterOptions, $hasExchangeRate
    ) {
        
        // --- حساب payrollData (مع تمرير array للأقسام) ---
        $payrollData = $this->payrollService->calculatePayroll(
            $month,
            $selectedEmployeeId,
            !empty($selectedDepartmentIds) ? $selectedDepartmentIds : null,  // ⭐ array أو null
            $selectedProjectId,
            $projectIdsForCalculation
        );

        // ✅✅✅ تصفية الموظفين غير النشطين (تم التعديل ليتطابق مع صفحة إجماليات الأقسام)
// نحتفظ بالموظف إذا كان نشطاً، أو إذا كان غير نشط ولكن له راتب مستحق (استقال خلال هذا الشهر)
$payrollData = array_filter($payrollData, function($data) use ($month) {
    // 1. إذا كان نشطاً → احتفظ به
    if ($data['is_active'] == true) {
        return true;
    }
    
    // 2. إذا كان غير نشط، نحتفظ به طالما أن السيرفس حسب له راتب أساسي أكبر من صفر
    // (هذا يضمن ظهور من عمل جزء من الشهر ثم أصبح غير نشط)
    if (($data['base_salary'] ?? 0) > 0) {
        return true;
    }
    
    // 3. كخيار احتياطي، نتحقق من تاريخ انتهاء الخدمة
    $employee = \App\Models\Employee::find($data['employee_id']);
    if ($employee && $employee->work_end_date) {
        $workEndDate = Carbon::parse($employee->work_end_date);
        $currentMonth = Carbon::parse($month);
        $diffMonths = $currentMonth->diffInMonths($workEndDate, true);
        return $diffMonths <= 1;
    }
    
    return false;
});
$payrollData = array_values($payrollData);

        // ✅✅✅ تطبيق فلتر الموظفين المختارين من المستخدم
        if (!empty($selectedEmployeeIds)) {
            $payrollData = array_filter($payrollData, function($data) use ($selectedEmployeeIds) {
                return in_array($data['employee_id'], $selectedEmployeeIds);
            });
            $payrollData = array_values($payrollData);
        }


        // ✅✅✅ معالجة الموظفين المنتقلين بين المشاريع (قبل الفلتر)
        $processedPayrollData = [];
        $employeeTransferMap = [];

        foreach ($payrollData as $record) {
            $employeeId = $record['employee_id'];
            if (!isset($employeeTransferMap[$employeeId])) {
                $employeeTransferMap[$employeeId] = [];
            }
            $employeeTransferMap[$employeeId][] = $record;
        }

        foreach ($employeeTransferMap as $employeeId => $records) {
            if (count($records) > 1) {
                $transferDetails = $this->getEmployeeTransferDetails($employeeId, $month);
                foreach ($records as $index => $record) {
                    $originalProjectName = $record['project_name'] ?? 'بدون مشروع';
                    
                    $record['is_transferred'] = true;
                    $record['transfer_details'] = $transferDetails;
                    
                    $periodNumber = $index + 1;
                    $totalPeriods = count($records);
                    
                    $record['employee_name'] = sprintf(
                        '%s 🔄 (فترة %d/%d - %s)',
                        $record['employee_name'],
                        $periodNumber,
                        $totalPeriods,
                        $originalProjectName
                    );
                    
                    $record['project_name'] = $originalProjectName;
                    $processedPayrollData[] = $record;
                }
            } else {
                $records[0]['is_transferred'] = false;
                $records[0]['transfer_details'] = null;
                $processedPayrollData[] = $records[0];
            }
        }

        // ✅✅✅ تطبيق فلتر المشروع بعد معالجة المنقولين
        if ($selectedProjectId && $selectedProjectId !== '' && $selectedProjectId !== 'all' && $selectedProjectId !== 'none') {
            $selectedProject = Project::find($selectedProjectId);
            if ($selectedProject) {
                $selectedProjectName = trim($selectedProject->name);
                
                $processedPayrollData = array_filter($processedPayrollData, function($record) use ($selectedProjectName) {
                    $recordProjectName = trim($record['project_name'] ?? '');
                    return $recordProjectName === $selectedProjectName;
                });
                $processedPayrollData = array_values($processedPayrollData);
            }
        }
        
        $payrollData = $processedPayrollData;


        // تطبيق فلتر الحضور
        $payrollData = array_filter($payrollData, function ($data) use ($attendanceFilter) {
            $workingDays = $data['actual_working_days'] ?? 0;
            $isActive = $data['is_active'] ?? false;
            
            return match ($attendanceFilter) {
                'exclude_low_attendance' => !(!$isActive && $workingDays <= 10),
                'only_low_inactive'      => !$isActive && $workingDays <= 10,
                default                  => true,
            };
        });
        
        // تطبيق فلتر العملات
        if ($currencyFilter !== 'all') {
            $payrollData = array_filter($payrollData, function($data) use ($currencyFilter) {
                return $data['currency'] === $currencyFilter;
            });
        }

        // تطبيق فلتر الجنسية
        if (!empty($nationalityFilter) && is_array($nationalityFilter)) {
            $payrollData = array_filter($payrollData, function($data) use ($nationalityFilter) {
                static $employeeNationalities = [];
                
                $employeeId = $data['employee_id'];
                
                if (!isset($employeeNationalities[$employeeId])) {
                    $employee = \App\Models\Employee::find($employeeId);
                    $employeeNationalities[$employeeId] = $employee ? $employee->nationality : null;
                }
                
                return in_array($employeeNationalities[$employeeId], $nationalityFilter);
            });
        }
        
        $payrollData = array_values($payrollData);

        // ✅✅✅ إضافة تفاصيل مكافأة نهاية الخدمة لكل موظف
        foreach ($payrollData as &$employeeData) {
            $employee = \App\Models\Employee::find($employeeData['employee_id']);
            if ($employee && $employee->hire_date) {
                $calculationDate = Carbon::parse($month . '-01')->endOfMonth();
                $rewardDetails = $this->calculateServiceRewardDetails($employee, $calculationDate);
                
                $hasEndOfServiceThisMonth = \App\Models\EmployeeBonus::where('employee_id', $employee->id)
                    ->where('bonus_type', 'end_service')
                    ->whereYear('applied_date', Carbon::parse($month)->year)
                    ->whereMonth('applied_date', Carbon::parse($month)->month)
                    ->exists();
                
                if ($hasEndOfServiceThisMonth) {
                    $employeeData['end_of_service_details'] = $rewardDetails;
                } else {
                    $employeeData['end_of_service_details'] = null;
                }
            } else {
                $employeeData['end_of_service_details'] = null;
            }
        }
        unset($employeeData);

        // حساب المستثنين
        $excludedCount = count(array_filter($payrollData, fn($item) => ($item['excluded_from_payroll'] ?? false)));
        $totalEmployeeCount = count($payrollData);

        $projectTotals = [];
        $grandTotalLYD = $this->getEmptyTotals();
        $grandTotalUSD = $this->getEmptyTotals();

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

        $separateMealLyd = 0;
        foreach ($eligiblePayrollData as $mealRow) {
            $separateMealLyd += MealAllowanceAmounts::separateLyd($mealRow);
        }
        $lydTotals['net_salary'] += $separateMealLyd;
        $lydTotals['meal_separate_lyd'] = $separateMealLyd;

        return [
            'payrollData' => $payrollData,
            'employees' => $employees,
            'departments' => $departments,
            'projects' => $projects,
            'month' => $month,
            'selectedEmployeeId' => $selectedEmployeeId,
            'selectedDepartmentIds' => $selectedDepartmentIds,       // ⭐ array
            'selectedDepartmentId' => !empty($selectedDepartmentIds) ? $selectedDepartmentIds[0] : null,  // للتوافق مع view القديم
            'selectedProjectId' => $selectedProjectId,
            'attendanceFilter' => $attendanceFilter,
            'currencyFilter' => $currencyFilter,
            'nationalityFilter' => $nationalityFilter,
            'departmentFilterOptions' => $departmentFilterOptions,
            'currencyFilterOptions' => $currencyFilterOptions,
            'nationalityFilterOptions' => $nationalityFilterOptions, 
            'exchangeRate' => $exchangeRate,
            'hasExchangeRate' => $hasExchangeRate,
            'lydTotals' => $lydTotals,
            'usdTotals' => $usdTotals, 
            'projectTotals' => $projectTotals,
            'grandTotalLYD' => $grandTotalLYD,
            'grandTotalUSD' => $grandTotalUSD,
            'totalEmployeeCount' => $totalEmployeeCount,
            'excludedCount' => $excludedCount,
            'projectExchangeRate' => $projectExchangeRate,
            'selectedProjects' => $selectedProjectsFromSession,
            'selectedEmployeeIds' => $selectedEmployeeIds,
        ];
    }); 

    $data['employeesForFilter'] = $employeesForFilter;
    $data['selectedEmployeeIds'] = $selectedEmployeeIds;
    $data['selectedProjectId'] = $selectedProjectId;
    $data['selectedProjects'] = $selectedProjectsFromSession;
    $data['projects'] = $projectsForDropdown;

    return view('payroll-print.payroll-print-light', $data);
}


    public function projectsSummary(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // جلب المشاريع المصرح بها للمستخدم
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        
        if (empty($userProjectIds)) {
            return redirect()->route('payroll.index')
                ->with('error', 'غير مصرح لك بالوصول لأنك غير مرتبط بأي مشاريع 🚫');
        }
    
        // جلب الإعدادات من الجلسة
        $settings = $request->session()->get('payroll_settings', [
            'exchange_rate' => null,
            'month' => now()->format('Y-m'),
            'selected_projects' => [],
            'department_ids' => [],           // ⭐ NEW
        ]);
        
        $month = $settings['month'];
        $selectedProjects = $settings['selected_projects'];
        
        // ⭐ قراءة الأقسام المختارة (array) من الجلسة
        $selectedDepartmentIds = $settings['department_ids'] ?? [];
        if (!is_array($selectedDepartmentIds)) {
            $selectedDepartmentIds = [];
        }
        $selectedDepartmentIds = array_values(array_filter(array_map('intval', $selectedDepartmentIds)));
        
        // التحقق من صيغة الشهر
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }
        
        // تحديد المشاريع المراد عرضها
        if (!empty($selectedProjects) && is_array($selectedProjects)) {
            $projectIds = array_intersect($selectedProjects, $userProjectIds);
        } else {
            $projectIds = $userProjectIds;
        }
    
        if (empty($projectIds)) {
            return view('payroll-print.payroll-projects-summary', [
                'projectTotals' => [],
                'projects' => collect(),
                'month' => $month,
                'exchangeRate' => null,
                'grandTotalLYD' => $this->getEmptyTotals(),
                'grandTotalUSD' => $this->getEmptyTotals(),
                'totalConvertedLYD' => 0,
                'totalUnconvertedLYD' => 0,
                'totalUnconvertedUSD' => 0,
                'totalConvertedUSD' => 0,
                'finalTotalConverted' => 0,
                'activeProjectCount' => 0,
                'totalEmployees' => 0,
            ]);
        }
    
        // جلب المشاريع المختارة
        $projects = Project::whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();
    
        // ✅✅✅ استدعاء calculatePayroll مرة واحدة فقط (مع تمرير الأقسام المختارة) ✅✅✅
        $allPayrollData = $this->payrollService->calculatePayroll(
            $month,
            null,
            !empty($selectedDepartmentIds) ? $selectedDepartmentIds : null,   // ⭐ array أو null
            null,  // بدون فلتر مشروع
            $userProjectIds
        );
    
        // إذا لم توجد بيانات
        if (empty($allPayrollData)) {
            return view('payroll-print.payroll-projects-summary', [
                'projectTotals' => [],
                'projects' => $projects,
                'month' => $month,
                'exchangeRate' => null,
                'grandTotalLYD' => $this->getEmptyTotals(),
                'grandTotalUSD' => $this->getEmptyTotals(),
                'totalConvertedLYD' => 0,
                'totalUnconvertedLYD' => 0,
                'totalUnconvertedUSD' => 0,
                'totalConvertedUSD' => 0,
                'finalTotalConverted' => 0,
                'activeProjectCount' => 0,
                'totalEmployees' => 0,
            ]);
        }
    
    
        $projectTotals = [];
        $grandTotalLYD = $this->getEmptyTotals();
        $grandTotalUSD = $this->getEmptyTotals();
        
        // متغيرات للإجماليات
        $totalConvertedLYD = 0;
        $totalConvertedUSD = 0;
        $totalUnconvertedLYD = 0;
        $totalUnconvertedUSD = 0;
    
        foreach ($projects as $project) {
            // الحصول على سعر الصرف
            $exchangeRateForProject = $this->getProjectExchangeRate($project->id, $month);
            $hasExchangeRate = !is_null($exchangeRateForProject) && $exchangeRateForProject > 0;
    
            // ✅ تصفية الفترات حسب اسم المشروع الحالي
            $filteredData = array_filter($allPayrollData, function($data) use ($project) {
                return ($data['project_name'] ?? '') === $project->name;
            });
    
            if (empty($filteredData)) {
                continue;
            }
    
            // فصل الموظفين النشطين عن المستبعدين
            $activeEmployees = array_filter($filteredData, function($data) {
                return !($data['excluded_from_payroll'] ?? false);
            });
            
            $excludedCount = count($filteredData) - count($activeEmployees);
    
            if (empty($activeEmployees)) {
                continue;
            }
    
            // إعداد هيكل المشروع
            $projectTotals[$project->id] = [
                'project_name' => $project->name,
                'project_id' => $project->id,
                'exchange_rate' => $exchangeRateForProject,
                'has_exchange_rate' => $hasExchangeRate,
                'lyd' => $this->getEmptyTotals(),
                'usd' => $this->getEmptyTotals(),
                'employee_count' => count($activeEmployees),
                'excluded_count' => $excludedCount,
                'meal_allowance_lyd' => 0,
                'meal_allowance_usd' => 0,
                'meal_allowance_usd_in_lyd' => 0,
                'currency_breakdown' => [
                    'LYD' => 0,
                    'USD' => 0
                ]
            ];
    
            // تجميع المبالغ لكل مشروع
            foreach ($activeEmployees as $data) {
                $currency = $data['currency'] ?? 'LYD';
                $target = $currency === 'USD' ? 'usd' : 'lyd';
    
                // تحديث عدد الموظفين لكل عملة
                $projectTotals[$project->id]['currency_breakdown'][$currency]++;
                
                $meal = MealAllowanceAmounts::fromRow($data);
                if ($meal['separate']) {
                    $projectTotals[$project->id]['meal_allowance_lyd'] += $meal['lyd'];
                    $projectTotals[$project->id]['meal_allowance_usd_in_lyd'] += $meal['lyd'];
                } elseif ($currency === 'LYD') {
                    $projectTotals[$project->id]['meal_allowance_lyd'] += $meal['lyd'];
                } else {
                    $projectTotals[$project->id]['meal_allowance_usd'] += $meal['usd'];
                }
                
                foreach (['base_salary', 'total_penalties', 'total_bonuses', 'total_allowances', 'total_advances', 'net_salary'] as $key) {
                    $value = (float) ($data[$key] ?? 0);
                    
                    if ($value != 0) {
                        $projectTotals[$project->id][$target][$key] += $value;
                        
                        if ($currency === 'LYD') {
                            $grandTotalLYD[$key] += $value;
                            if ($key === 'net_salary') {
                                $totalUnconvertedLYD += $value;
                            }
                        } else {
                            $grandTotalUSD[$key] += $value;
                            if ($key === 'net_salary') {
                                if ($hasExchangeRate && $exchangeRateForProject > 0) {
                                    $convertedValue = $value * $exchangeRateForProject;
                                    $totalConvertedLYD += $convertedValue;
                                    $totalConvertedUSD += $value;
                                } else {
                                    $totalUnconvertedUSD += $value;
                                }
                            }
                        }
                    }
                }
            }
            
            // حساب القيم الإجمالية للمشروع
            $lydNet = $projectTotals[$project->id]['lyd']['net_salary'] ?? 0;
            $usdNet = $projectTotals[$project->id]['usd']['net_salary'] ?? 0;
            $usdMealSeparate = $projectTotals[$project->id]['meal_allowance_usd_in_lyd'] ?? 0;
            $usdMealLegacy = $projectTotals[$project->id]['meal_allowance_usd'] ?? 0;
            $lydPayable = $lydNet + $usdMealSeparate;
            
            if ($hasExchangeRate && $exchangeRateForProject > 0 && ($usdNet + $usdMealLegacy) > 0) {
                $projectTotals[$project->id]['total_net_in_lyd'] = 
                    $lydPayable + (($usdNet + $usdMealLegacy) * $exchangeRateForProject);
                $projectTotals[$project->id]['display_text'] = 
                    number_format($lydPayable, 2) . ' LYD + ' . 
                    number_format($usdNet, 2) . ' USD (محول)';
            } else {
                $projectTotals[$project->id]['total_net_separate'] = [
                    'lyd' => $lydPayable,
                    'usd' => $usdNet
                ];
                
                $displayText = '';
                if ($lydPayable > 0) {
                    $displayText .= number_format($lydPayable, 2) . ' LYD ';
                }
                if ($usdNet > 0) {
                    if ($displayText) {
                        $displayText .= '+ ';
                    }
                    $displayText .= number_format($usdNet, 2) . ' USD';
                    if (!$hasExchangeRate) {
                        $displayText .= ' (غير محول)';
                    }
                }
                $projectTotals[$project->id]['display_text'] = $displayText;
            }
        }
    
        // حساب الإجمالي النهائي، مع إعاشة موظفي الدولار بالدينار لأنها خارج الصافي المحوّل
        $separateMealLyd = 0;
        foreach ($projectTotals as $projectTotal) {
            $separateMealLyd += $projectTotal['meal_allowance_usd_in_lyd'] ?? 0;
        }
        $finalTotalConverted = $totalUnconvertedLYD + $totalConvertedLYD + $separateMealLyd;
        $activeProjectCount = count($projectTotals);
        $totalEmployees = array_sum(array_column($projectTotals, 'employee_count'));
        
        return view('payroll-print.payroll-projects-summary', compact(
            'projectTotals', 
            'projects', 
            'month', 
            'grandTotalLYD', 
            'grandTotalUSD',
            'totalConvertedLYD',
            'totalConvertedUSD',
            'totalUnconvertedLYD',
            'totalUnconvertedUSD',
            'finalTotalConverted',
            'activeProjectCount',
            'totalEmployees'
        ));
    }
    
    public function projectsDepartmentsSummary(Request $request)
{
    $user = Auth::user();
    $userProjectIds = $user->projects()->pluck('project_id')->toArray();
    
    if (empty($userProjectIds)) {
        return redirect()->route('payroll.index')->with('error', 'غير مصرح لك بالوصول');
    }

    // جلب الإعدادات من الجلسة
    $settings = $request->session()->get('payroll_settings', [
        'month' => now()->format('Y-m'),
        'department_ids' => [],
        'selected_projects' => []
    ]);
    
    $month = $settings['month'];
    $selectedDepartmentIds = $settings['department_ids'] ?? [];
    $selectedProjects = $settings['selected_projects'] ?? [];

    // تحديد المشاريع
    if (!empty($selectedProjects)) {
        $projectIds = array_intersect($selectedProjects, $userProjectIds);
    } else {
        $projectIds = $userProjectIds;
    }

    // جلب بيانات المرتبات لجميع المشاريع
    $allPayrollData = $this->payrollService->calculatePayroll(
        $month, null, !empty($selectedDepartmentIds) ? $selectedDepartmentIds : null, null, $projectIds
    );

    $groupedByProject = [];
    $departmentTotals = [];

    foreach ($allPayrollData as $record) {
        if ($record['excluded_from_payroll'] ?? false) continue;
        if (($record['base_salary'] ?? 0) <= 0 && ($record['net_salary'] ?? 0) <= 0) continue;

        $projectName = $record['project_name'] ?? 'بدون مشروع';
        $deptName = $record['department_name'] ?? 'بدون قسم';
        $currency = $record['currency'] ?? 'LYD';

        // تجميع حسب المشروع
        if (!isset($groupedByProject[$projectName])) {
            $groupedByProject[$projectName] = [
                'name' => $projectName,
                'employees_count' => 0,
                'departments' => [],
                'total_lyd' => ['base' => 0, 'bonuses' => 0, 'penalties' => 0, 'advances' => 0, 'meal' => 0, 'net' => 0],
                'total_usd' => ['base' => 0, 'bonuses' => 0, 'penalties' => 0, 'advances' => 0, 'meal' => 0, 'net' => 0],
            ];
        }

        // تجميع حسب القسم داخل المشروع
        if (!isset($groupedByProject[$projectName]['departments'][$deptName])) {
            $groupedByProject[$projectName]['departments'][$deptName] = [
                'name' => $deptName,
                'lyd' => ['base' => 0, 'bonuses' => 0, 'penalties' => 0, 'advances' => 0, 'meal' => 0, 'net' => 0],
                'usd' => ['base' => 0, 'bonuses' => 0, 'penalties' => 0, 'advances' => 0, 'meal' => 0, 'net' => 0],
            ];
        }

        // تجميع الإجماليات العامة لكل قسم (لكل المشاريع)
        if (!isset($departmentTotals[$deptName])) {
            $departmentTotals[$deptName] = [
                'name' => $deptName,
                'lyd' => ['base' => 0, 'bonuses' => 0, 'penalties' => 0, 'advances' => 0, 'meal' => 0, 'net' => 0],
                'usd' => ['base' => 0, 'bonuses' => 0, 'penalties' => 0, 'advances' => 0, 'meal' => 0, 'net' => 0],
            ];
        }

        // تحديث القيم
        $target = ($currency === 'USD') ? 'usd' : 'lyd';
        $meal = MealAllowanceAmounts::fromRow($record);
        $values = [
            'base' => $record['base_salary'] ?? 0,
            'bonuses' => $record['total_bonuses'] ?? 0,
            'penalties' => $record['total_penalties'] ?? 0,
            'advances' => $record['total_advances'] ?? 0,
            'meal' => 0,
            'net' => $record['net_salary'] ?? 0,
        ];
        $mealTarget = $meal['separate'] || $currency !== 'USD' ? 'lyd' : 'usd';
        $mealAmount = $meal['separate'] || $currency !== 'USD' ? $meal['lyd'] : $meal['usd'];

        foreach ($values as $key => $val) {
            $groupedByProject[$projectName]['departments'][$deptName][$target][$key] += $val;
            $groupedByProject[$projectName]['total_' . $target][$key] += $val;
            $departmentTotals[$deptName][$target][$key] += $val;
        }

        $groupedByProject[$projectName]['departments'][$deptName][$mealTarget]['meal'] += $mealAmount;
        $groupedByProject[$projectName]['total_' . $mealTarget]['meal'] += $mealAmount;
        $departmentTotals[$deptName][$mealTarget]['meal'] += $mealAmount;

        $groupedByProject[$projectName]['employees_count']++;
    }

    return view('payroll-print.payroll-projects-departments', compact(
        'groupedByProject', 'departmentTotals', 'month'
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

/**
 * جلب تفاصيل مرتب الموظف مع دعم المهام الخارجية والنقل بين المشاريع
 */
public function getEmployeePayrollDetails($employeeId, Request $request)
{
    $month = $request->query('month', now()->format('Y-m'));
    $exchangeRate = $request->query('exchange_rate', null);
    $periodIndex = (int) $request->query('period_index', 0);
    $projectFilter = $request->query('project_filter', null);
    
    $employee = Employee::with(['department', 'project'])->find($employeeId);
    
    if (!$employee) {
        return response('<div class="alert alert-danger">الموظف غير موجود</div>');
    }
    
    $projectExchangeRate = $this->getProjectExchangeRate($employee->project_id, $month);
    $hasExchangeRate = !is_null($projectExchangeRate);
    
    if (is_null($exchangeRate) && $hasExchangeRate) {
        $exchangeRate = $projectExchangeRate;
    }
    
    $payrollData = $this->payrollService->calculatePayroll(
        $month,
        $employeeId,
        null, 
        null, 
        Auth::user()->projects()->pluck('project_id')->toArray()
    );
    
    // ✅ إذا كان هناك فلتر مشروع، قم بتصفية الفترات
    if ($projectFilter && $projectFilter !== 'all' && $projectFilter !== 'none') {
        $project = Project::find($projectFilter);
        if ($project) {
            $projectName = trim($project->name);
            $payrollData = array_filter($payrollData, function($record) use ($projectName) {
                return trim($record['project_name'] ?? '') === $projectName;
            });
            $payrollData = array_values($payrollData);
        }
    }
    
    // ✅ جلب الفترة المحددة باستخدام period_index
    $data = null;
    if (count($payrollData) > 0) {
        if (isset($payrollData[$periodIndex])) {
            $data = $payrollData[$periodIndex];
        } else {
            $data = $payrollData[0];
        }
    }
    
    if (!$data) {
        return response('<div class="alert alert-warning">لا توجد بيانات مرتب لهذا الموظف</div>');
    }
    
    $data['display_project_name'] = $data['project_name'] ?? $employee->project->name ?? 'بدون مشروع';
    
    // ✅ ✅ ✅ إضافة أيام المهام الخارجية (on_mission)
    $onMissionDays = Attendance::where('employee_id', $employeeId)
        ->where('status', 'on_mission')
        ->whereYear('date', Carbon::parse($month)->year)
        ->whereMonth('date', Carbon::parse($month)->month)
        ->get();
    
    $data['on_mission_days'] = $onMissionDays->count();
    $data['on_mission_details'] = $onMissionDays->map(function($att) {
        return [
            'date' => Carbon::parse($att->date)->format('Y-m-d'),
            'notes' => $att->notes ?? 'مهمة بالخارج'
        ];
    })->toArray();
    
    // ✅ ✅ ✅ إضافة تفاصيل النقل بين المشاريع
    $transferDetails = $this->getEmployeeTransferDetails($employeeId, $month);
    
    if ($transferDetails && count($transferDetails) > 0) {
        $isTransferred = false;
        foreach ($payrollData as $record) {
            if ($record['employee_id'] == $employeeId && isset($record['is_transferred']) && $record['is_transferred'] === true) {
                $isTransferred = true;
                break;
            }
        }
        
        if (!$isTransferred) {
            $employeeRecords = array_filter($payrollData, function($record) use ($employeeId) {
                return $record['employee_id'] == $employeeId;
            });
            
            if (count($employeeRecords) > 1) {
                $data['is_transferred'] = true;
                $data['transfer_details'] = $transferDetails;
            } else {
                $data['is_transferred'] = false;
                $data['transfer_details'] = null;
            }
        }
    } else {
        $data['is_transferred'] = false;
        $data['transfer_details'] = null;
    }
    
    // جلب الخصومات الملغاة مع تحليل أنواعها
    $deletedPenalties = \App\Models\DeletedEmployeePenalty::where('employee_id', $employeeId)
        ->whereYear('applied_date', Carbon::parse($month)->year)
        ->whereMonth('applied_date', Carbon::parse($month)->month)
        ->get();
    
    $penaltyTypes = [];
    $totalExemptedPenalties = 0;
    $otherPenalties = 0;
    
    foreach ($deletedPenalties as $penalty) {
        $notes = $penalty->notes ?? '';
        $amount = $penalty->amount ?? 0;
        $totalExemptedPenalties += $amount;
        
        $type = 'غير محدد';
        $notesLower = mb_strtolower($notes, 'UTF-8');
        
        if (str_contains($notesLower, 'تأخيرات تراكمية')) {
            $type = 'تأخيرات تراكمية';
        } elseif (str_contains($notesLower, 'تأخير')) {
            $type = 'تأخيرات';
        } elseif (str_contains($notesLower, 'انصراف مبكر')) {
            $type = 'انصراف مبكر';
        } elseif (str_contains($notesLower, 'غياب بخصم')) {
            $type = 'غياب';
        } elseif (str_contains($notesLower, 'إجازة') || str_contains($notesLower, 'اجازة')) {
            $type = 'إجازة';
        } else {
            $otherPenalties += $amount;
            continue;
        }
        
        if (!isset($penaltyTypes[$type])) {
            $penaltyTypes[$type] = ['count' => 0, 'total' => 0];
        }
        $penaltyTypes[$type]['count']++;
        $penaltyTypes[$type]['total'] += $amount;
    }
    
    if ($otherPenalties > 0) {
        $penaltyTypes['خصومات أخرى'] = [
            'count' => '—',
            'total' => $otherPenalties
        ];
    }
    
    $data['total_exempted_penalties'] = $totalExemptedPenalties;
    $data['exempted_penalty_types'] = $penaltyTypes;
    
    return view('payroll-print.employee-payroll-details', compact(
        'data', 
        'month', 
        'exchangeRate',
        'hasExchangeRate'
    ));
}

/**
 * الحصول على تفاصيل النقل بين المشاريع لموظف في شهر معين
 */
private function getEmployeeTransferDetails($employeeId, $month)
{
    $startDate = Carbon::parse($month . '-01')->startOfMonth();
    $endDate = $startDate->copy()->endOfMonth();
    
    $transfers = \App\Models\EmployeeHistory::where('employee_id', $employeeId)
        ->where('change_type', 'project_change')
        ->whereBetween('change_date', [$startDate, $endDate])
        ->orderBy('change_date', 'asc')
        ->get();
    
    if ($transfers->isEmpty()) {
        return null;
    }
    
    $details = [];
    foreach ($transfers as $transfer) {
        $oldProjectName = $transfer->old_value ?? 'غير معروف';
        $newProjectName = $transfer->new_value ?? 'غير معروف';
        
        $details[] = [
            'from_project' => $oldProjectName,
            'to_project' => $newProjectName,
            'transfer_date' => Carbon::parse($transfer->change_date)->format('d/m/Y'),
        ];
    }
    
    return $details;
}

public function selectProjects(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    if (empty($projectIds)) {
        return redirect()->route('payroll.index')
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

public function testPayrollService(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $month = $request->query('month', now()->format('Y-m'));
    
    \Log::info('=== TEST PayrollCalculationService ===', [
        'month' => $month,
        'project_ids' => $projectIds,
        'user_id' => $user->id
    ]);
    
    $allEmployees = Employee::whereIn('project_id', $projectIds)
        ->where('is_active', true)
        ->with(['department', 'project'])
        ->get();
    
    \Log::info('Total active employees in projects:', [
        'count' => $allEmployees->count(),
        'sample_employees' => $allEmployees->take(5)->map(function($emp) {
            return [
                'id' => $emp->id,
                'name' => $emp->name,
                'hire_date' => $emp->hire_date,
                'project' => $emp->project ? $emp->project->name : 'N/A'
            ];
        })->toArray()
    ]);
    
    $payrollData = $this->payrollService->calculatePayroll(
        $month,
        null, null, null,
        $projectIds
    );
    
    \Log::info('Payroll Service Results:', [
        'count' => count($payrollData),
        'employee_ids' => array_column($payrollData, 'employee_id')
    ]);
    
    $allEmployeeIds = $allEmployees->pluck('id')->toArray();
    $payrollEmployeeIds = array_column($payrollData, 'employee_id');
    $missingIds = array_diff($allEmployeeIds, $payrollEmployeeIds);
    
    $missingEmployees = $allEmployees->whereIn('id', $missingIds);
    
    \Log::info('Missing Employees Analysis:', [
        'missing_count' => count($missingIds),
        'sample_missing' => $missingEmployees->take(10)->map(function($emp) use ($month) {
            $hireDate = Carbon::parse($emp->hire_date);
            $monthStart = Carbon::parse($month . '-01');
            
            return [
                'id' => $emp->id,
                'name' => $emp->name,
                'hire_date' => $emp->hire_date,
                'is_active' => $emp->is_active,
                'hire_month' => $hireDate->format('Y-m'),
                'target_month' => $month,
                'hired_before_month' => $hireDate->lte($monthStart),
                'project' => $emp->project ? $emp->project->name : 'N/A'
            ];
        })->toArray()
    ]);
    
    return response()->json([
        'success' => true,
        'all_employees_count' => count($allEmployeeIds),
        'payroll_count' => count($payrollData),
        'missing_count' => count($missingIds),
        'missing_sample' => $missingEmployees->take(20)->map(function($emp) {
            return [
                'id' => $emp->id,
                'name' => $emp->name,
                'hire_date' => $emp->hire_date
            ];
        })->toArray()
    ]);
}

/**
 * الحصول على خيارات الجنسيات من قاعدة البيانات بدون أرقام
 */
private function getNationalityFilterOptions()
{
    try {
        $nationalities = \App\Models\Employee::select('nationality')
            ->whereNotNull('nationality')
            ->where('nationality', '!=', '')
            ->groupBy('nationality')
            ->orderByRaw('CASE WHEN nationality = "ليبيا" THEN 0 ELSE 1 END')
            ->orderBy('nationality', 'asc')
            ->pluck('nationality')
            ->toArray();
        
        $options = [];
        
        foreach ($nationalities as $nationality) {
            if (!empty($nationality)) {
                $options[$nationality] = $nationality;
            }
        }
        
        if (empty($options)) {
            $options = [
                'ليبيا' => 'ليبيا',
                'مصر' => 'مصر',
                'تونس' => 'تونس',
                'سوريا' => 'سوريا',
                'السودان' => 'السودان',
                'فلسطين' => 'فلسطين',
                'الأردن' => 'الأردن',
                'الجزائر' => 'الجزائر',
                'المغرب' => 'المغرب',
            ];
        }
        
        return $options;
        
    } catch (\Exception $e) {
        \Log::error('Error in getNationalityFilterOptions: ' . $e->getMessage());
        
        return [
            'ليبيا' => 'ليبيا',
            'مصر' => 'مصر',
            'تونس' => 'تونس',
            'سوريا' => 'سوريا',
            'السودان' => 'السودان',
            'فلسطين' => 'فلسطين',
        ];
    }
}

/**
 * عرض إجماليات المرتبات حسب الفلاتر المطبقة مع دعم الموظفين المنتقلين
 * ⭐ تمت إضافة دعم multi-select للأقسام (department_ids)
 */
public function filteredSummary(Request $request)
{
    $user = Auth::user();
    
    // جلب الإعدادات من الجلسة
    $settings = $request->session()->get('payroll_settings', [
        'month' => now()->format('Y-m'),
        'attendance_filter' => 'all',
        'department_ids' => [],           // ⭐ NEW: array
        'employee_id' => null,
        'project_id' => null,
        'currency_filter' => 'all',
        'nationality_filter' => [],
        'employee_ids' => [],
        'selected_projects' => []
    ]);
    
    // ✅ جلب فلتر الموظفين من الجلسة
    $selectedEmployeeIds = $settings['employee_ids'] ?? [];
    if (!is_array($selectedEmployeeIds)) {
        $selectedEmployeeIds = [];
    }
    
    $month = $settings['month'];
    
    // المشروع المختار من الفلتر الرئيسي
    $selectedProjectId = $settings['project_id'] ?? null;
    
    // المشاريع المختارة من صفحة اختيار المشاريع
    $selectedProjectsFromSession = $settings['selected_projects'] ?? [];
    
    // ⭐ الأقسام المختارة (array)
    $selectedDepartmentIds = $settings['department_ids'] ?? [];
    if (!is_array($selectedDepartmentIds)) {
        $selectedDepartmentIds = [];
    }
    $selectedDepartmentIds = array_values(array_filter(array_map('intval', $selectedDepartmentIds)));
    
    $attendanceFilter = $settings['attendance_filter'] ?? 'all';
    $currencyFilter = $settings['currency_filter'] ?? 'all';
    $nationalityFilter = $settings['nationality_filter'] ?? [];
    
    // الحصول على المشاريع المصرح بها للمستخدم
    $userProjectIds = $user->projects()->pluck('project_id')->toArray();
    
    // ✅ تحديد المشاريع للحساب
    if ($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none') {
        if (in_array((int)$selectedProjectId, $userProjectIds)) {
            $projectIdsForCalculation = [(int)$selectedProjectId];
        } else {
            $projectIdsForCalculation = $userProjectIds;
        }
    } else {
        if (!empty($selectedProjectsFromSession) && is_array($selectedProjectsFromSession)) {
            $projectIdsForCalculation = array_intersect($selectedProjectsFromSession, $userProjectIds);
        } else {
            $projectIdsForCalculation = $userProjectIds;
        }
    }
    
    // جلب جميع المشاريع مع بياناتها كاملة
    $projects = Project::whereIn('id', $userProjectIds)->get();
    
    // جلب جميع الأقسام
    $departments = Department::select('id', 'name')->get();
    
    // ✅ تعريف المتغيرات بقيم افتراضية
    $groupedByProject = [];
    $totalEmployees = 0;
    $excludedCount = 0;
    $totalLYD = 0;
    $totalUSD = 0;
    $totalLYDEmployees = 0;
    $totalUSDEmloyees = 0;
    $totalConvertedLYD = 0;
    $totalConvertedUSD = 0;
    $totalUnconvertedUSD = 0;
    $finalTotal = 0;
    $activeProjectCount = 0;
    $totalMealAllowanceLYD = 0;
    $totalMealAllowanceUSD = 0;
    $finalTotalWithMeal = 0;
    
    if (empty($projectIdsForCalculation)) {
        return view('payroll-print.payroll-filtered-summary', [
            'groupedByProject' => [],
            'projects' => $projects,
            'departments' => $departments,
            'month' => $month,
            'selectedProjectId' => $selectedProjectId,
            'selectedDepartmentIds' => $selectedDepartmentIds,       // ⭐
            'currencyFilter' => $currencyFilter,
            'attendanceFilter' => $attendanceFilter,
            'nationalityFilter' => $nationalityFilter,
            'totalEmployees' => 0,
            'excludedCount' => 0,
            'totalLYD' => 0,
            'totalUSD' => 0,
            'totalLYDEmployees' => 0,
            'totalUSDEmloyees' => 0,
            'totalConvertedLYD' => 0,
            'totalConvertedUSD' => 0,
            'totalUnconvertedUSD' => 0,
            'finalTotal' => 0,
            'activeProjectCount' => 0,
            'totalMealAllowanceLYD' => 0,
            'totalMealAllowanceUSD' => 0,
            'finalTotalWithMeal' => 0,
            'selectedEmployeeIds' => $selectedEmployeeIds,
            'departmentFilter' => null,
        ]);
    }

    // ✅ حساب بيانات المرتبات لجميع المشاريع المحددة
    $rawPayrollData = $this->payrollService->calculatePayroll(
        $month,
        null,
        !empty($selectedDepartmentIds) ? $selectedDepartmentIds : null,   // ⭐ array أو null
        $selectedProjectId !== 'all' ? $selectedProjectId : null,
        $projectIdsForCalculation
    );
    
    // ✅ ✅ ✅ معالجة الموظفين المنتقلين بين المشاريع
    $processedPayrollData = [];
    $employeeTransferMap = [];

    foreach ($rawPayrollData as $record) {
        $employeeId = $record['employee_id'];
        if (!isset($employeeTransferMap[$employeeId])) {
            $employeeTransferMap[$employeeId] = [];
        }
        $employeeTransferMap[$employeeId][] = $record;
    }

    foreach ($employeeTransferMap as $employeeId => $records) {
        if (count($records) > 1) {
            $transferDetails = $this->getEmployeeTransferDetails($employeeId, $month);
            foreach ($records as $record) {
                $record['is_transferred'] = true;
                $record['transfer_details'] = $transferDetails;
                $record['employee_name'] = $record['employee_name'] . ' 🔄 (منقول)';
                $processedPayrollData[] = $record;
            }
        } else {
            $records[0]['is_transferred'] = false;
            $records[0]['transfer_details'] = null;
            $processedPayrollData[] = $records[0];
        }
    }

    $rawPayrollData = $processedPayrollData;
    
    // ✅ تطبيق فلتر الموظفين (الأولوية القصوى)
    if (!empty($selectedEmployeeIds)) {
        $rawPayrollData = array_filter($rawPayrollData, function($data) use ($selectedEmployeeIds) {
            return in_array($data['employee_id'], $selectedEmployeeIds);
        });
        $rawPayrollData = array_values($rawPayrollData);
    }

    if (empty($rawPayrollData)) {
        return view('payroll-print.payroll-filtered-summary', [
            'groupedByProject' => [],
            'projects' => $projects,
            'departments' => $departments,
            'month' => $month,
            'selectedProjectId' => $selectedProjectId,
            'selectedDepartmentIds' => $selectedDepartmentIds,       // ⭐
            'currencyFilter' => $currencyFilter,
            'attendanceFilter' => $attendanceFilter,
            'nationalityFilter' => $nationalityFilter,
            'totalEmployees' => 0,
            'excludedCount' => 0,
            'totalLYD' => 0,
            'totalUSD' => 0,
            'totalLYDEmployees' => 0,
            'totalUSDEmloyees' => 0,
            'totalConvertedLYD' => 0,
            'totalConvertedUSD' => 0,
            'totalUnconvertedUSD' => 0,
            'finalTotal' => 0,
            'activeProjectCount' => 0,
            'totalMealAllowanceLYD' => 0,
            'totalMealAllowanceUSD' => 0,
            'finalTotalWithMeal' => 0,
            'selectedEmployeeIds' => $selectedEmployeeIds,
            'departmentFilter' => null,
        ]);
    }
    
    // تطبيق الفلاتر الإضافية
    $filteredData = $rawPayrollData;
    
    // تطبيق فلتر الحضور
    if ($attendanceFilter !== 'all') {
        $filteredData = array_filter($filteredData, function ($data) use ($attendanceFilter) {
            $workingDays = $data['actual_working_days'] ?? 0;
            $isActive = $data['is_active'] ?? false;
            
            return match ($attendanceFilter) {
                'exclude_low_attendance' => !(!$isActive && $workingDays <= 10),
                'only_low_inactive'      => !$isActive && $workingDays <= 10,
                default                  => true,
            };
        });
    }
    
    // تطبيق فلتر العملات
    if ($currencyFilter !== 'all') {
        $filteredData = array_filter($filteredData, function($data) use ($currencyFilter) {
            return $data['currency'] === $currencyFilter;
        });
    }
    
    // ⭐ فلتر الأقسام: تم إزالته لأن الفلترة تحدث في السيرفس عبر calculatePayroll
    // (لا حاجة لفلترة إضافية هنا)
    
    // تطبيق فلتر الجنسية المتعدد
    if (!empty($nationalityFilter) && is_array($nationalityFilter) && !in_array('all', $nationalityFilter)) {
        $employeeIds = array_column($filteredData, 'employee_id');
        $employeeNationalities = \App\Models\Employee::whereIn('id', $employeeIds)
            ->pluck('nationality', 'id')
            ->toArray();
        
        $filteredData = array_filter($filteredData, function($data) use ($nationalityFilter, $employeeNationalities) {
            $nationality = $employeeNationalities[$data['employee_id']] ?? null;
            return in_array($nationality, $nationalityFilter);
        });
    }
    
    // إعادة ترتيب المفاتيح
    $filteredData = array_values($filteredData);
    
    // فصل الموظفين المستثنين
    $eligibleData = array_filter($filteredData, fn($item) => !($item['excluded_from_payroll'] ?? false));
    $excludedCount = count($filteredData) - count($eligibleData);
    $totalEmployees = count($filteredData);
    
    // ✅ إنشاء مصفوفة للمشاريع للمساعدة في التجميع
    $projectNamesToIds = [];
    $projectExchangeRates = [];
    foreach ($projects as $project) {
        $projectNamesToIds[$project->name] = $project->id;
        $exchangeRate = $this->getProjectExchangeRate($project->id, $month);
        $projectExchangeRates[$project->id] = $exchangeRate;
    }
    
    // ✅ تجميع البيانات حسب المشروع
    $groupedByProject = [];
    $totalLYD = 0;
    $totalUSD = 0;
    $totalLYDEmployees = 0;
    $totalUSDEmloyees = 0;
    $totalConvertedLYD = 0;
    $totalConvertedUSD = 0;
    $totalUnconvertedUSD = 0;
    $separateMealLyd = 0;
    
    foreach ($eligibleData as $data) {
        $projectName = $data['project_name'] ?? 'بدون مشروع';
        $currency = $data['currency'] ?? 'LYD';
        
        $projectId = $projectNamesToIds[$projectName] ?? 'no_project';
        
        $exchangeRate = null;
        $hasExchangeRate = false;
        
        if ($projectId !== 'no_project') {
            $exchangeRate = $projectExchangeRates[$projectId] ?? null;
            $hasExchangeRate = !is_null($exchangeRate) && $exchangeRate > 0;
        }
        
        $projectKey = $projectName;
        
        if (!isset($groupedByProject[$projectKey])) {
            $groupedByProject[$projectKey] = [
                'project_name' => $projectName,
                'project_id' => $projectId,
                'exchange_rate' => $exchangeRate,
                'has_exchange_rate' => $hasExchangeRate,
                'lyd' => array_merge($this->getEmptyTotals(), ['meal_allowance' => 0]),
                'usd' => array_merge($this->getEmptyTotals(), ['meal_allowance' => 0]),
                'employee_count' => 0,
                'meal_separate_lyd' => 0,
                'currency_breakdown' => ['LYD' => 0, 'USD' => 0]
            ];
        }
        
        $groupedByProject[$projectKey]['employee_count']++;
        
        if ($currency === 'LYD') {
            $groupedByProject[$projectKey]['currency_breakdown']['LYD']++;
            $totalLYDEmployees++;
            
            foreach (['base_salary', 'total_penalties', 'total_bonuses', 'total_allowances', 'total_advances', 'net_salary'] as $key) {
                $value = (float) ($data[$key] ?? 0);
                $groupedByProject[$projectKey]['lyd'][$key] += $value;
                
                if ($key === 'net_salary') {
                    $totalLYD += $value;
                }
            }
            
            $meal = MealAllowanceAmounts::fromRow($data);
            $groupedByProject[$projectKey]['lyd']['meal_allowance'] += $meal['lyd'];

        } else {
            $groupedByProject[$projectKey]['currency_breakdown']['USD']++;
            $totalUSDEmloyees++;
            
            foreach (['base_salary', 'total_penalties', 'total_bonuses', 'total_allowances', 'total_advances', 'net_salary'] as $key) {
                $value = (float) ($data[$key] ?? 0);
                $groupedByProject[$projectKey]['usd'][$key] += $value;
                
                if ($key === 'net_salary') {
                    $totalUSD += $value;
                    
                    if ($hasExchangeRate && $exchangeRate > 0) {
                        $totalConvertedLYD += $value * $exchangeRate;
                        $totalConvertedUSD += $value;
                    } else {
                        $totalUnconvertedUSD += $value;
                    }
                }
            }
            $meal = MealAllowanceAmounts::fromRow($data);
            if ($meal['separate']) {
                $groupedByProject[$projectKey]['lyd']['meal_allowance'] += $meal['lyd'];
                $groupedByProject[$projectKey]['meal_separate_lyd'] += $meal['lyd'];
                $separateMealLyd += $meal['lyd'];
            } else {
                $groupedByProject[$projectKey]['usd']['meal_allowance'] += $meal['usd'];
            }
        }
    }
    
    // حساب الإجمالي النهائي
    $finalTotal = $totalLYD + $totalConvertedLYD;
    $activeProjectCount = count($groupedByProject);
    
    // حساب إجمالي بدل الإعاشة
    $totalMealAllowanceLYD = 0;
    foreach ($groupedByProject as $project) {
        $totalMealAllowanceLYD += $project['lyd']['meal_allowance'] ?? 0;
    }
    $totalMealAllowanceUSD = 0;
    foreach ($groupedByProject as $project) {
        $totalMealAllowanceUSD += $project['usd']['meal_allowance'] ?? 0;
    }

    $finalTotalWithMeal = $finalTotal + $separateMealLyd;
    
    return view('payroll-print.payroll-filtered-summary', compact(
        'groupedByProject',
        'projects',
        'departments',
        'month',
        'selectedProjectId',
        'selectedDepartmentIds',       // ⭐ NEW
        'currencyFilter',
        'attendanceFilter',
        'nationalityFilter',
        'selectedEmployeeIds',
        'totalEmployees',
        'excludedCount',
        'totalLYD',
        'totalUSD',
        'totalLYDEmployees',
        'totalUSDEmloyees',
        'totalConvertedLYD',
        'totalConvertedUSD',
        'totalUnconvertedUSD',
        'finalTotal',
        'activeProjectCount',
        'totalMealAllowanceLYD',
        'totalMealAllowanceUSD',
        'finalTotalWithMeal'
    ));
}

/**
 * عرض صفحة مكافأة نهاية الخدمة (معدل)
 */
public function endOfServiceReward(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    if (empty($projectIds)) {
        return view('payroll.end-of-service-reward', [
            'employees' => collect([]),
            'projects' => collect([]),
            'selectedEmployeeId' => null,
            'selectedProjectId' => null,
            'selectedEmployeeData' => null,
            'serviceRewards' => collect([]),
            'filterMonth' => now()->format('Y-m'),
            'reportProjectId' => 'all',
        ]);
    }
    
    $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
    
    $selectedProjectId = $request->query('project_id');
    $reportProjectId = $request->query('report_project_id', 'all');
    $filterMonth = $request->query('filter_month', now()->format('Y-m'));
    
    $employeesQuery = Employee::whereIn('project_id', $projectIds)
        ->with('department', 'project');
    
    if ($selectedProjectId) {
        $employeesQuery->where('project_id', $selectedProjectId);
    }
    
    $employees = $employeesQuery->orderBy('name')->get();
    
    $serviceRewardsQuery = EmployeeBonus::where('bonus_type', 'end_service')
        ->whereIn('employee_id', function($query) use ($projectIds) {
            $query->select('id')->from('employees')->whereIn('project_id', $projectIds);
        })
        ->when($filterMonth, function($query, $filterMonth) {
            return $query->whereYear('applied_date', substr($filterMonth, 0, 4))
                         ->whereMonth('applied_date', substr($filterMonth, 5, 2));
        })
        ->when($reportProjectId && $reportProjectId !== 'all', function($query) use ($reportProjectId) {
            return $query->whereHas('employee', function($q) use ($reportProjectId) {
                $q->where('project_id', $reportProjectId);
            });
        })
        ->with('employee.department', 'employee.project')
        ->orderBy('created_at', 'desc');
    
    $serviceRewards = $serviceRewardsQuery->get();
    
    $selectedEmployeeId = $request->query('employee_id');
    $selectedEmployeeData = null;
    
    if ($selectedEmployeeId) {
        $employee = $employees->firstWhere('id', $selectedEmployeeId);
        
        if ($employee) {
            $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date) : null;
            $calculationDate = Carbon::now();
            $rewardCalculation = $this->calculateServiceRewardDetails($employee, $calculationDate);
            
            $selectedEmployeeData = [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'department_name' => $employee->department ? $employee->department->name : null,
                'project_name' => $employee->project ? $employee->project->name : null,
                'base_salary' => $employee->base_salary,
                'currency' => $employee->currency,
                'hire_date' => $employee->hire_date ? Carbon::parse($employee->hire_date)->format('Y-m-d') : null,
                'hire_day' => $hireDate ? $hireDate->day : null,
                'total_months' => $rewardCalculation['total_months'] ?? 0,
                'reward_days' => $rewardCalculation['reward_days'] ?? 0,
                'first_month_days' => $rewardCalculation['first_month_days'] ?? 0,
                'daily_rate' => $rewardCalculation['daily_rate'] ?? 0,
                'total_amount' => $rewardCalculation['total_amount'] ?? 0,
            ];
        }
    }
    
    return view('payroll-print.payroll.end-of-service-reward', [
        'employees' => $employees,
        'projects' => $projects,
        'selectedEmployeeId' => $selectedEmployeeId,
        'selectedProjectId' => $selectedProjectId,
        'selectedEmployeeData' => $selectedEmployeeData,
        'serviceRewards' => $serviceRewards,
        'filterMonth' => $filterMonth,
        'reportProjectId' => $reportProjectId,
    ]);
}

/**
 * حساب تفاصيل مكافأة نهاية الخدمة (مع خصم المكافآت المسجلة مسبقاً)
 */
private function calculateServiceRewardDetails($employee, $calculationDate)
{
    if (!$employee->hire_date) {
        return [
            'total_months' => 0,
            'reward_days' => 0,
            'first_month_days' => 0,
            'daily_rate' => 0,
            'total_amount' => 0,
            'already_rewarded_days' => 0,
            'remaining_reward_days' => 0,
            'currency' => $employee->currency ?? 'LYD',
        ];
    }
    
    $hireDate = \Carbon\Carbon::parse($employee->hire_date);
    $calcDate = \Carbon\Carbon::parse($calculationDate);
    
    if ($calcDate->lt($hireDate)) {
        return [
            'total_months' => 0,
            'reward_days' => 0,
            'first_month_days' => 0,
            'daily_rate' => 0,
            'total_amount' => 0,
            'already_rewarded_days' => 0,
            'remaining_reward_days' => 0,
            'currency' => $employee->currency ?? 'LYD',
        ];
    }
    
    $months = 0;
    $tempDate = $hireDate->copy()->addMonth()->startOfMonth();
    
    while ($tempDate->lte($calcDate)) {
        $months++;
        $tempDate->addMonth();
    }
    
    $hireDay = $hireDate->day;
    $firstMonthDays = 0;
    
    if ($hireDay >= 1 && $hireDay <= 10) {
        $firstMonthDays = 2;
    } elseif ($hireDay >= 11 && $hireDay <= 20) {
        $firstMonthDays = 1;
    } else {
        $firstMonthDays = 0;
    }
    
    $totalRewardDays = $firstMonthDays + ($months * 2);
    
    $alreadyRewardedDays = 0;
    $existingBonuses = \App\Models\EmployeeBonus::where('employee_id', $employee->id)
        ->where('bonus_type', 'end_service')
        ->where('applied_date', '<=', $calculationDate)
        ->get();
    
    foreach ($existingBonuses as $bonus) {
        if (preg_match('/(\d+(?:\.\d+)?)\s*يوم/', $bonus->notes, $matches)) {
            $days = floatval($matches[1]);
            $alreadyRewardedDays += $days;
        }
    }
    
    $remainingRewardDays = max(0, $totalRewardDays - $alreadyRewardedDays);
    
    $dailyRate = $employee->base_salary / 30;
    $totalAmount = $dailyRate * $remainingRewardDays;
    
    return [
        'total_months' => $months,
        'reward_days' => $totalRewardDays,
        'first_month_days' => $firstMonthDays,
        'daily_rate' => round($dailyRate, 2),
        'total_amount' => round($totalAmount, 2),
        'already_rewarded_days' => $alreadyRewardedDays,
        'remaining_reward_days' => $remainingRewardDays,
        'currency' => $employee->currency,
    ];
}

/**
 * حفظ مكافأة نهاية الخدمة
 */
public function storeEndOfServiceReward(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'calculation_date' => 'required|date',
        'reward_days' => 'required|numeric|min:0.5|max:1000',
        'amount' => 'required|numeric|min:0',
        'notes' => 'nullable|string|max:500',
    ]);
    
    $employee = Employee::findOrFail($request->employee_id);
    
    if (!in_array($employee->project_id, $projectIds)) {
        return redirect()->route('payroll.end-of-service-reward')
            ->with('error', 'غير مصرح لك بإضافة مكافأة لهذا الموظف');
    }
    
    $existingBonus = EmployeeBonus::where('employee_id', $employee->id)
        ->where('bonus_type', 'end_service')
        ->whereYear('applied_date', substr($request->calculation_date, 0, 4))
        ->whereMonth('applied_date', substr($request->calculation_date, 5, 2))
        ->first();
    
    if ($existingBonus) {
        return redirect()->route('payroll.end-of-service-reward', [
            'employee_id' => $request->employee_id,
            'project_id' => $request->project_id
        ])->with('error', 'تم تسجيل مكافأة نهاية خدمة لهذا الموظف في نفس الشهر مسبقاً');
    }
    
    $notes = $request->notes;
    if (empty($notes)) {
        $calcDate = \Carbon\Carbon::parse($request->calculation_date);
        $hireDate = $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date) : null;
        
        if ($hireDate) {
            $months = $calcDate->diffInMonths($hireDate, true);
            $notes = "مكافأة نهاية خدمة - مدة الخدمة {$months} شهر - {$request->reward_days} يوم - {$request->amount} {$employee->currency}";
        } else {
            $notes = "مكافأة نهاية خدمة - {$request->reward_days} يوم - {$request->amount} {$employee->currency}";
        }
    }
    
    if (!str_contains($notes, 'مكافأة نهاية خدمة')) {
        $notes = "مكافأة نهاية خدمة - " . $notes;
    }
    
    DB::beginTransaction();
    try {
        EmployeeBonus::create([
            'employee_id' => $employee->id,
            'bonus_type' => 'end_service',
            'attendance_id' => null,
            'amount' => $request->amount,
            'applied_date' => $request->calculation_date,
            'notes' => $notes,
        ]);
        
        DB::commit();
        
        return redirect()->route('payroll.end-of-service-reward', [
            'employee_id' => $request->employee_id,
            'project_id' => $request->project_id,
            'filter_month' => \Carbon\Carbon::parse($request->calculation_date)->format('Y-m')
        ])->with('success', 'تم إضافة مكافأة نهاية الخدمة بنجاح');
        
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error adding service reward: ' . $e->getMessage());
        
        return redirect()->route('payroll.end-of-service-reward', [
            'employee_id' => $request->employee_id,
            'project_id' => $request->project_id
        ])->with('error', 'فشل إضافة المكافأة. الرجاء المحاولة لاحقًا');
    }
}

/**
 * حذف مكافأة نهاية الخدمة
 */
public function deleteEndOfServiceReward($id)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    $bonus = EmployeeBonus::findOrFail($id);
    $employee = Employee::findOrFail($bonus->employee_id);
    
    if (!in_array($employee->project_id, $projectIds)) {
        return redirect()->route('payroll.end-of-service-reward')
            ->with('error', 'غير مصرح لك بحذف هذه المكافأة');
    }
    
    $bonus->delete();
    
    return redirect()->route('payroll.end-of-service-reward', ['filter_month' => $bonus->applied_date->format('Y-m')])
        ->with('success', 'تم حذف المكافأة بنجاح');
}

/**
 * حساب مكافأة نهاية الخدمة عبر AJAX
 */
public function calculateServiceRewardAjax(Request $request)
{
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'calculation_date' => 'required|date',
    ]);
    
    $employee = Employee::findOrFail($request->employee_id);
    $calculationDate = \Carbon\Carbon::parse($request->calculation_date);
    
    $result = $this->calculateServiceRewardDetails($employee, $calculationDate);
    $result['success'] = true;
    $result['employee_name'] = $employee->name;
    $result['currency'] = $employee->currency;
    $result['base_salary'] = $employee->base_salary;
    $result['hire_date'] = $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : null;
    $result['hire_day'] = $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->day : null;
    
    return response()->json($result);
}

/**
 * مسح جميع الفلاتر وإعادة تعيينها
 */
public function clearFilters(Request $request)
{
    $request->session()->forget('payroll_settings');
    $request->session()->forget('selected_projects');
    
    return redirect()->route('payroll.print-light')
        ->with('success', 'تم إعادة تعيين جميع الفلاتر بنجاح');
}

}