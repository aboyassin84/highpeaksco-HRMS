<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\EmployeeContract;
use App\Models\AnnualLeaveBalance;
use App\Models\AnnualLeaveTransaction;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AnnualLeaveController extends Controller
{
/**
 * عرض صفحة الإجازات السنوية
 */
public function index(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (empty($projectIds)) {
        return view('annual_leave.index', [
            'projects' => [],
            'employees' => [],
            'selectedProjectId' => 'all',
            'contractStatus' => 'all',
            'remainingFilter' => 'all',
            'stats' => [ // إضافة الإحصائيات
                'total' => 0,
                'has_balance' => 0,
                'zero_balance' => 0,
                'total_remaining_days' => 0
            ]
        ]);
    }

    $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
    $selectedProjectId = $request->get('project_id', 'all');
    $contractStatus = $request->get('contract_status', 'all');
    $remainingFilter = $request->get('remaining_filter', 'all');

    $employees = collect();
    
    // بناء الاستعلام الأساسي
    $query = Employee::where('is_active', true)
        ->where('has_contract', true)
        ->orderBy('name');

    // فلتر المشروع
    if ($selectedProjectId !== 'all' && !empty($selectedProjectId)) {
        $query->where('project_id', $selectedProjectId);
    } else {
        $query->whereIn('project_id', $projectIds);
    }

    // ===== فلتر حالة العقد =====
    $today = now();
    $oneMonthLater = $today->copy()->addMonth();

    switch ($contractStatus) {
        case 'expired':
            $query->whereHas('contracts', function ($q) use ($today) {
                $q->where('end_date', '<', $today);
            });
            break;

        case 'expiring_soon':
            $query->whereHas('contracts', function ($q) use ($today, $oneMonthLater) {
                $q->where('end_date', '>=', $today)
                  ->where('end_date', '<=', $oneMonthLater);
            });
            break;

        case 'active':
            $query->whereHas('contracts', function ($q) use ($today) {
                $q->where('end_date', '>=', $today);
            });
            break;

        default:
            break;
    }

    // جلب الموظفين
    $employees = $query->get();

    // ===== حساب الرصيد المتبقي لكل موظف =====
    $employeesWithBalance = $employees->map(function ($employee) {
        $employee->remaining_days = $this->calculateRemainingDays($employee->id);
        return $employee;
    });

    // ===== فلتر الرصيد المتبقي =====
    if ($remainingFilter !== 'all') {
        $employeesWithBalance = $employeesWithBalance->filter(function ($employee) use ($remainingFilter) {
            if ($remainingFilter === 'zero') {
                return $employee->remaining_days == 0;
            } elseif ($remainingFilter === 'has_balance') {
                return $employee->remaining_days > 0;
            }
            return true;
        });
    }

    // ===== حساب الإحصائيات =====
    $stats = [
        'total' => $employeesWithBalance->count(),
        'has_balance' => $employeesWithBalance->filter(function ($emp) {
            return $emp->remaining_days > 0;
        })->count(),
        'zero_balance' => $employeesWithBalance->filter(function ($emp) {
            return $emp->remaining_days == 0;
        })->count(),
        'total_remaining_days' => $employeesWithBalance->sum('remaining_days')
    ];

    return view('annual_leave.index', compact(
        'projects',
        'employees',
        'selectedProjectId',
        'contractStatus',
        'remainingFilter',
        'stats' // إضافة الإحصائيات
    ));
}
    /**
     * تخزين طلب إجازة جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:annual,sick,emergency,other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->back()->with('error', 'غير مصرح لك بإدارة هذا الموظف 🚫');
        }

        // حساب عدد الأيام
        $days = $this->calculateLeaveDays($request->start_date, $request->end_date);

        // التحقق من الرصيد للإجازات السنوية فقط
        if ($request->type == 'annual') {
            $remaining = $this->calculateRemainingDays($employee->id);
            if ($days > $remaining) {
                return redirect()->back()->with('error', '⚠️ الرصيد غير كافٍ. المتبقي: ' . number_format($remaining, 2) . ' يوم');
            }
        }

        $leaveRequest = LeaveRequest::create([
            'employee_id' => $employee->id,
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'approved',
            'reason' => $request->reason,
        ]);

        return redirect()->route('annual_leave.index', ['project_id' => $employee->project_id])
            ->with('success', '✅ تم إضافة الإجازة بنجاح (' . $days . ' أيام)');
    }

    /**
     * إضافة إجازة سنوية للموظف
     */
    public function addLeave(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->back()->with('error', 'غير مصرح لك بإدارة هذا الموظف 🚫');
        }

        $days = $this->calculateLeaveDays($request->start_date, $request->end_date);

        $remaining = $this->calculateRemainingDays($employee->id);
        if ($days > $remaining) {
            return redirect()->back()->with('error', '⚠️ الرصيد غير كافٍ. المتبقي: ' . number_format($remaining, 2) . ' يوم');
        }

        $leaveRequest = LeaveRequest::create([
            'employee_id' => $employee->id,
            'type' => 'annual',
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'approved',
            'reason' => $request->reason,
        ]);

        return redirect()->route('annual_leave.index', ['project_id' => $employee->project_id])
            ->with('success', '✅ تم إضافة الإجازة السنوية بنجاح (' . $days . ' أيام)');
    }

    /**
     * تسوية الإجازات السنوية
     */
    public function settle(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'settled_days' => 'required|numeric|min:0.5',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->back()->with('error', 'غير مصرح لك بإدارة هذا الموظف 🚫');
        }

        $remaining = $this->calculateRemainingDays($employee->id);
        if ($request->settled_days > $remaining) {
            return redirect()->back()->with('error', '⚠️ الرصيد غير كافٍ. المتبقي: ' . number_format($remaining, 2) . ' يوم');
        }

        $dailyRate = $employee->base_salary ? $employee->base_salary / 30 : 0;
        $settlementAmount = $request->settled_days * $dailyRate;

        $balance = AnnualLeaveBalance::create([
            'employee_id' => $employee->id,
            'start_date' => Carbon::now()->startOfYear(),
            'end_date' => Carbon::now()->endOfYear(),
            'total_earned' => 0,
            'used_days' => 0,
            'remaining_days' => 0,
            'settled_days' => $request->settled_days,
            'settlement_date' => Carbon::now(),
            'settlement_amount' => $settlementAmount,
            'daily_rate' => $dailyRate,
            'is_settled' => true,
            'notes' => $request->notes ?? 'تسوية ' . $request->settled_days . ' يوم بقيمة ' . number_format($settlementAmount, 2),
            'created_by' => Auth::id(),
        ]);

        AnnualLeaveTransaction::create([
            'employee_id' => $employee->id,
            'annual_leave_balance_id' => $balance->id,
            'type' => 'settled',
            'date' => Carbon::now(),
            'days' => $request->settled_days,
            'amount' => $settlementAmount,
            'daily_rate' => $dailyRate,
            'notes' => $request->notes ?? 'تسوية إجازات سنوية',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('annual_leave.index', ['project_id' => $employee->project_id])
            ->with('success', '✅ تمت التسوية بنجاح بقيمة ' . number_format($settlementAmount, 2) . ' ' . ($employee->currency ?? 'LYD'));
    }

    /**
     * حساب عدد أيام الإجازة بشكل آمن
     */
    private function calculateLeaveDays($startDate, $endDate)
    {
        if (empty($startDate) || empty($endDate)) {
            return 0;
        }
        
        try {
            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);
            
            if ($start->gt($end)) {
                return 0;
            }
            
            return $start->diffInDays($end, true) + 1;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * حساب الأيام المتبقية للموظف
     * باستخدام جدول العقود الجديد (employee_contracts)
     */
    private function calculateRemainingDays($employeeId)
    {
        $employee = Employee::find($employeeId);
        
        if (!$employee) {
            return 0;
        }

        // ==========================================
        // جلب جميع عقود الموظف من جدول العقود الجديد
        // ==========================================
        $contracts = EmployeeContract::where('employee_id', $employeeId)
            ->orderBy('start_date', 'asc')
            ->get();
        
        $totalEarned = 0;
        $today = Carbon::now();
        
        if ($contracts->isEmpty()) {
            // إذا لم يكن هناك عقود في الجدول الجديد، نستخدم بيانات الموظف الحالية
            if (!$employee->has_contract || !$employee->contract_start_date) {
                return 0;
            }
            
            $contractStart = Carbon::parse($employee->contract_start_date);
            $contractEnd = $employee->contract_end_date ? Carbon::parse($employee->contract_end_date) : null;
            $endDate = $contractEnd && $contractEnd->isPast() ? $contractEnd : $today;
            
            $totalEarned = $this->calculateEarnedDays($contractStart, $endDate);
        } else {
            // ==========================================
            // حساب المستحق من جميع العقود (تراكمي)
            // ==========================================
            foreach ($contracts as $contract) {
                $startDate = Carbon::parse($contract->start_date);
                $endDate = Carbon::parse($contract->end_date);
                
                // استخدام تاريخ النهاية إذا كان منتهياً، أو اليوم إذا كان نشطاً
                $effectiveEndDate = $endDate->isPast() ? $endDate : $today;
                
                // إذا كان تاريخ النهاية قبل تاريخ البداية، نتخطى
                if ($effectiveEndDate->lt($startDate)) {
                    continue;
                }
                
                $totalEarned += $this->calculateEarnedDays($startDate, $effectiveEndDate);
            }
        }
        
        $totalEarned = max($totalEarned, 0);

        // ==========================================
        // حساب الأيام المستخدمة
        // ==========================================
        $usedDays = LeaveRequest::where('employee_id', $employeeId)
            ->where('type', 'annual')
            ->where('status', 'approved')
            ->get()
            ->sum(function ($leave) {
                return $this->calculateLeaveDays($leave->start_date, $leave->end_date);
            });

        // ==========================================
        // حساب المسوى
        // ==========================================
        $settled = AnnualLeaveBalance::where('employee_id', $employeeId)
            ->where('is_settled', true)
            ->sum('settled_days');

        return max($totalEarned - $usedDays - $settled, 0);
    }

    /**
     * حساب الأيام المستحقة لفترة محددة
     * السياسة: كل شهر = 2.5 يوم، الشهر 12 يحسب فوراً
     */
    private function calculateEarnedDays($startDate, $endDate)
    {
        $totalDays = $startDate->diffInDays($endDate, true);
        
        if ($totalDays < 331) {
            // أقل من 11 شهر
            return floor($totalDays / 30) * 2.5;
        } elseif ($totalDays >= 331 && $totalDays < 360) {
            // في الشهر 12
            return 30;
        } else {
            // أكثر من سنة
            $extraDays = $totalDays - 360;
            $extraMonths = floor($extraDays / 30);
            return 30 + ($extraMonths * 2.5);
        }
    }
    
    /**
     * عرض PDF طلب الإجازة السنوية
     */
    public function viewPdf(LeaveRequest $leaveRequest)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('annual_leave.index')
                ->with('error', 'غير مصرح لك بعرض طلب الإجازة لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $employee = Employee::findOrFail($leaveRequest->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('annual_leave.index')
                ->with('error', 'غير مصرح لك بعرض طلب إجازة هذا الموظف 🚫');
        }

        if ($leaveRequest->type !== 'annual') {
            return redirect()->route('annual_leave.index')
                ->with('error', 'هذا الطلب ليس إجازة سنوية 🚫');
        }

        $leaveRequest->load('employee');
        
        $days = $this->calculateLeaveDays($leaveRequest->start_date, $leaveRequest->end_date);
        
        return view('annual_leave.view_pdf', compact('leaveRequest', 'days'));
    }
}