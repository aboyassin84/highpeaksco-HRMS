<?php

namespace App\Http\Controllers;

use App\Models\MealAllowance;
use App\Models\MealAllowancePayment;
use App\Models\MealAllowancePaymentDetail;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Department;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class MealAllowanceController extends Controller
{
    /**
     * عرض صفحة تسجيل بدل الإعاشة
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        // التحق من الحد الزمني (10 أيام)
        $maxDate = Carbon::today();
        $minDate = Carbon::today()->subDays(25);

        $selectedDate = $request->get('date', Carbon::today()->format('Y-m-d'));
        $selectedProjectId = $request->get('project_id');
        $selectedDepartmentId = $request->get('department_id');

        // التحقق من أن التاريخ ضمن الـ 10 أيام المسموحة
        $selectedDateCarbon = Carbon::parse($selectedDate);
        if ($selectedDateCarbon->lt($minDate) || $selectedDateCarbon->gt($maxDate)) {
            return back()->with('error', 'يمكنك التسجيل للأيام العشرة الأخيرة فقط');
        }

        // جلب المشاريع المسموحة للمستخدم
        $projects = Project::whereIn('id', $projectIds)->get();

        // جلب الأقسام حسب المشروع المختار
        $departments = collect();
        if ($selectedProjectId && in_array($selectedProjectId, $projectIds)) {
            $departments = Department::whereHas('employees', function ($q) use ($selectedProjectId) {
                $q->where('project_id', $selectedProjectId);
            })->get();
        }

        // جلب آخر قيمة مدخلة
        $lastAmount = 0;
        $alreadyRegisteredCount = 0;
        $eligibleEmployees = collect();

        if ($selectedProjectId && in_array($selectedProjectId, $projectIds)) {
            // الحصول على آخر قيمة مدخلة
            $lastAmount = MealAllowance::getLastAmount($selectedProjectId, $selectedDepartmentId);

            // الموظفين الذين سجل لهم بدل إعاشة في هذا اليوم
            $alreadyRegistered = MealAllowance::where('project_id', $selectedProjectId)
                ->whereDate('date', $selectedDate)
                ->when($selectedDepartmentId, function ($q) use ($selectedDepartmentId) {
                    return $q->where('department_id', $selectedDepartmentId);
                })
                ->pluck('employee_id')
                ->toArray();

            $alreadyRegisteredCount = count($alreadyRegistered);

            // الموظفين المؤهلين (الذين لديهم حضور في هذا اليوم ولم يسجل لهم بدل إعاشة)
            $eligibleEmployees = Employee::with(['shift', 'department'])
                ->where('project_id', $selectedProjectId)
                
                ->when($selectedDepartmentId, function ($q) use ($selectedDepartmentId) {
                    return $q->where('department_id', $selectedDepartmentId);
                })
                ->whereHas('attendances', function ($q) use ($selectedDate) {
                    $q->whereDate('date', $selectedDate)
                      ->whereNotNull('check_in'); // حضور أو انصراف
                })
                ->whereNotIn('id', $alreadyRegistered)
                ->orderBy('name')
                ->get();

            // إضافة معلومات الحساب البنكي لكل موظف (من حقول الموظف مباشرة)
            foreach ($eligibleEmployees as $employee) {
                $employee->has_bank_account = !empty($employee->bank_name) && !empty($employee->bank_account_number);
                $employee->bank_name = $employee->bank_name ?? null;
                $employee->account_number = $employee->bank_account_number ?? null;
            }
        }

        return view('meal-allowance.create', compact(
            'projects',
            'departments',
            'eligibleEmployees',
            'selectedDate',
            'selectedProjectId',
            'selectedDepartmentId',
            'lastAmount',
            'alreadyRegisteredCount',
            'minDate',
            'maxDate'
        ));
    }

    /**
     * حفظ بدل الإعاشة
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'department_id' => 'nullable|exists:departments,id',
            'date' => 'required|date|after_or_equal:' . Carbon::today()->subDays(25)->format('Y-m-d') . '|before_or_equal:' . Carbon::today()->format('Y-m-d'),
            'amount' => 'required|numeric|min:0',
            'employee_ids' => 'required|array|min:1',
            'employee_ids.*' => 'exists:employees,id',
            'notes' => 'nullable|string|max:500'
        ]);

        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        // التحقق من أن المشروع ضمن مشاريع المستخدم
        if (!in_array($request->project_id, $projectIds)) {
            return response()->json([
                'success' => false,
                'message' => 'المشروع غير مصرح به'
            ], 403);
        }

        // التحقق من أن الموظفين ضمن نفس المشروع
        $employees = Employee::whereIn('id', $request->employee_ids)
            ->where('project_id', $request->project_id)
            ->get();

        if ($employees->count() != count($request->employee_ids)) {
            return response()->json([
                'success' => false,
                'message' => 'بعض الموظفين لا ينتمون لهذا المشروع'
            ], 422);
        }

        // التحقق من عدم وجود تسجيلات مكررة
        $existing = MealAllowance::whereIn('employee_id', $request->employee_ids)
            ->whereDate('date', $request->date)
            ->exists();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'بعض الموظفين لديهم تسجيل مسبق في هذا التاريخ'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $savedCount = 0;

            foreach ($request->employee_ids as $employeeId) {
                MealAllowance::create([
                    'employee_id' => $employeeId,
                    'project_id' => $request->project_id,
                    'department_id' => $request->department_id,
                    'date' => $request->date,
                    'amount' => $request->amount,
                    'is_paid' => false,
                    'notes' => $request->notes,
                    'created_by' => Auth::id()
                ]);

                $savedCount++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "تم تسجيل بدل إعاشة لـ {$savedCount} موظف بنجاح",
                'saved_count' => $savedCount
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('خطأ في تسجيل بدل الإعاشة: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الحفظ: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * عرض صفحة التقارير
     */
    public function report(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        $projects = Project::whereIn('id', $projectIds)->get();

        return view('meal-allowance.report', compact('projects'));
    }

    /**
     * جلب بيانات التقرير (AJAX)
     */
    public function reportData(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'department_id' => 'nullable|exists:departments,id',
            'paid_status' => 'nullable|in:all,paid,unpaid'
        ]);

        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (!in_array($request->project_id, $projectIds)) {
            return response()->json([
                'success' => false,
                'message' => 'المشروع غير مصرح به'
            ], 403);
        }

        $query = MealAllowance::with(['employee', 'employee.department'])
            ->where('project_id', $request->project_id)
            ->whereBetween('date', [$request->from_date, $request->to_date]);

        if ($request->department_id) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->paid_status && $request->paid_status !== 'all') {
            $isPaid = $request->paid_status === 'paid';
            $query->where('is_paid', $isPaid);
        }

        $allowances = $query->orderBy('date', 'desc')
            ->orderBy('employee_id')
            ->get();

        // تجميع حسب الموظف
        $groupedByEmployee = $allowances->groupBy('employee_id')->map(function ($items, $employeeId) {
            $first = $items->first();
            $employee = $first->employee;

            return [
                'employee_id' => $employeeId,
                'employee_name' => $employee->name ?? 'غير معروف',
                'department_name' => $employee->department->name ?? '-',
                'has_bank_account' => !empty($employee->bank_name) && !empty($employee->bank_account_number),
                'bank_name' => $employee->bank_name ?? '-',
                'account_number' => $employee->bank_account_number ?? '-',
                'total_days' => $items->count(),
                'total_amount' => $items->sum('amount'),
                'paid_days' => $items->where('is_paid', true)->count(),
                'paid_amount' => $items->where('is_paid', true)->sum('amount'),
                'unpaid_days' => $items->where('is_paid', false)->count(),
                'unpaid_amount' => $items->where('is_paid', false)->sum('amount'),
                'details' => $items->map(function ($item) {
                    return [
                        'date' => $item->date->format('Y-m-d'),
                        'amount' => $item->amount,
                        'is_paid' => $item->is_paid,
                        'notes' => $item->notes,
                        'payment_id' => $item->paymentDetail->payment_id ?? null
                    ];
                })
            ];
        })->values();

        // إحصائيات عامة
        $summary = [
            'total_employees' => $groupedByEmployee->count(),
            'total_days' => $allowances->count(),
            'total_amount' => $allowances->sum('amount'),
            'total_paid_amount' => $allowances->where('is_paid', true)->sum('amount'),
            'total_unpaid_amount' => $allowances->where('is_paid', false)->sum('amount'),
            'paid_days_count' => $allowances->where('is_paid', true)->count(),
            'unpaid_days_count' => $allowances->where('is_paid', false)->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $groupedByEmployee,
            'summary' => $summary,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date
        ]);
    }

    /**
     * عرض صفحة الصرف
     */
    public function payments(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        $projects = Project::whereIn('id', $projectIds)->get();

        return view('meal-allowance.payments', compact('projects'));
    }

    /**
     * جلب بيانات الصرف المستحقة (AJAX) - النسخة المحسنة
     */
    public function getPendingPayments(Request $request)
{
    $request->validate([
        'project_id' => 'required|exists:projects,id',
        'from_date' => 'required|date',
        'to_date' => 'required|date|after_or_equal:from_date',
        'department_id' => 'nullable|exists:departments,id'
    ]);

    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();

    if (!in_array($request->project_id, $projectIds)) {
        return response()->json([
            'success' => false,
            'message' => 'المشروع غير مصرح به'
        ], 403);
    }

    // الخطوة 1: نجيب كل الموظفين اللي عندهم بدل إعاشة في الفترة دي
    $allEmployeesWithAllowances = MealAllowance::where('project_id', $request->project_id)
        ->whereBetween('date', [$request->from_date, $request->to_date])
        ->when($request->department_id, function ($q) use ($request) {
            return $q->where('department_id', $request->department_id);
        })
        ->select('employee_id')
        ->distinct()
        ->pluck('employee_id')
        ->toArray();

    // الخطوة 2: نجيب الموظفين اللي تم صرف كل مستحقاتهم في الفترة دي
    $fullyPaidEmployees = MealAllowance::where('project_id', $request->project_id)
        ->whereBetween('date', [$request->from_date, $request->to_date])
        ->when($request->department_id, function ($q) use ($request) {
            return $q->where('department_id', $request->department_id);
        })
        ->select('employee_id')
        ->selectRaw('COUNT(*) as total_count')
        ->selectRaw('SUM(CASE WHEN is_paid = 1 THEN 1 ELSE 0 END) as paid_count')
        ->groupBy('employee_id')
        ->havingRaw('paid_count = total_count')
        ->pluck('employee_id')
        ->toArray();

    // الخطوة 3: نجيب الموظفين المستحقين للصرف (اللي عندهم أيام غير مصروفة)
    $eligibleEmployeeIds = array_diff($allEmployeesWithAllowances, $fullyPaidEmployees);

    // الخطوة 4: نجيب بدلات الإعاشة غير المصروفة للموظفين المستحقين فقط
    $allowances = MealAllowance::with(['employee', 'employee.department'])
        ->where('project_id', $request->project_id)
        ->whereBetween('date', [$request->from_date, $request->to_date])
        ->where('is_paid', false)
        ->whereIn('employee_id', $eligibleEmployeeIds)
        ->when($request->department_id, function ($q) use ($request) {
            return $q->where('department_id', $request->department_id);
        })
        ->get();

    // تجميع حسب الموظف مع معلومات البنك كاملة
    $grouped = $allowances->groupBy('employee_id')->map(function ($items, $employeeId) {
        $first = $items->first();
        $employee = $first->employee;

        return [
            'employee_id' => $employeeId,
            'employee_name' => $employee->name ?? 'غير معروف',
            'department_name' => $employee->department->name ?? '-',
            'has_bank_account' => !empty($employee->bank_name) && !empty($employee->bank_account_number),
            'bank_name' => $employee->bank_name ?? '-',
            'account_number' => $employee->bank_account_number ?? '-',
            'total_days' => $items->count(),
            'total_amount' => $items->sum('amount'),
            'allowance_ids' => $items->pluck('id')->toArray()
        ];
    })->values();

    $summary = [
        'total_employees' => $grouped->count(),
        'total_days' => $allowances->count(),
        'total_amount' => $allowances->sum('amount')
    ];

    return response()->json([
        'success' => true,
        'data' => $grouped,
        'summary' => $summary
    ]);
}


    /**
     * تنفيذ عملية الصرف
     */
/**
 * تنفيذ عملية الصرف
 */
public function processPayment(Request $request)
{
    $request->validate([
        'project_id' => 'required|exists:projects,id',
        'from_date' => 'required|date',
        'to_date' => 'required|date|after_or_equal:from_date',
        'department_id' => 'nullable|exists:departments,id',
        'employees' => 'required|array|min:1',
        'employees.*.id' => 'required|exists:employees,id',
        'employees.*.method' => 'required|in:cash,bank',
        'notes' => 'nullable|string|max:500'
    ]);

    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();

    if (!in_array($request->project_id, $projectIds)) {
        return response()->json([
            'success' => false,
            'message' => 'المشروع غير مصرح به'
        ], 403);
    }

    DB::beginTransaction();

    try {
        $employeeIds = collect($request->employees)->pluck('id')->toArray();
        
        // جلب جميع بدلات الإعاشة غير المصروفة للموظفين المحددين
        $allowances = MealAllowance::with('employee')
            ->whereIn('employee_id', $employeeIds)
            ->where('project_id', $request->project_id)
            ->whereBetween('date', [$request->from_date, $request->to_date])
            ->where('is_paid', false)
            ->when($request->department_id, function ($q) use ($request) {
                return $q->where('department_id', $request->department_id);
            })
            ->get();

        if ($allowances->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'لا يوجد بدلات إعاشة غير مصروفة للموظفين المحددين'
            ], 422);
        }

        // التحقق من صحة طرق الصرف
        $employeesMethods = collect($request->employees)->keyBy('id');
        
        foreach ($allowances->groupBy('employee_id') as $employeeId => $empAllowances) {
            $method = $employeesMethods[$employeeId]['method'] ?? 'cash';
            $employee = $empAllowances->first()->employee;
            
            if ($method === 'bank' && (empty($employee->bank_name) || empty($employee->bank_account_number))) {
                return response()->json([
                    'success' => false,
                    'message' => "الموظف {$employee->name} ليس لديه حساب بنكي، يجب صرفه كاش"
                ], 422);
            }
        }

        // تحديد طريقة الصرف الرئيسية
        $allMethods = $employeesMethods->pluck('method')->unique();
        $mainPaymentMethod = $allMethods->count() === 1 ? $allMethods->first() : 'mixed';

        // إنشاء سجل الصرف الرئيسي
        $payment = MealAllowancePayment::create([
            'project_id' => $request->project_id,
            'department_id' => $request->department_id,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'total_days' => $allowances->count(),
            'total_amount' => $allowances->sum('amount'),
            'employee_count' => $allowances->pluck('employee_id')->unique()->count(),
            'payment_method' => $mainPaymentMethod,
            'paid_at' => now(),
            'paid_by' => Auth::id(),
            'notes' => $request->notes
        ]);

        // إنشاء تفاصيل الصرف
        foreach ($allowances as $allowance) {
            $method = $employeesMethods[$allowance->employee_id]['method'] ?? 'cash';
            
            MealAllowancePaymentDetail::create([
                'payment_id' => $payment->id,
                'allowance_id' => $allowance->id,
                'employee_id' => $allowance->employee_id,
                'amount' => $allowance->amount,
                'payment_method' => $method
            ]);

            $allowance->update([
                'is_paid' => true
            ]);
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'تم صرف بدل الإعاشة بنجاح',
            'payment_id' => $payment->id,
            'total_amount' => $payment->total_amount,
            'employee_count' => $payment->employee_count,
            'reload' => true // إضافة هذه العلامة
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('خطأ في صرف بدل الإعاشة: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء الصرف: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * إلغاء عملية صرف
     */
    public function cancelPayment($paymentId)
    {
        DB::beginTransaction();

        try {
            $payment = MealAllowancePayment::with('details')->findOrFail($paymentId);
            
            $user = Auth::user();
            $projectIds = $user->projects()->pluck('project_id')->toArray();

            if (!in_array($payment->project_id, $projectIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح بإلغاء هذا الصرف'
                ], 403);
            }

            // إعادة حالة بدلات الإعاشة إلى غير مصروف
            foreach ($payment->details as $detail) {
                MealAllowance::where('id', $detail->allowance_id)
                    ->update(['is_paid' => false]);
            }

            // حذف التفاصيل ثم الصرف
            $payment->details()->delete();
            $payment->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم إلغاء الصرف بنجاح'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('خطأ في إلغاء الصرف: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إلغاء الصرف: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * عرض سجل عمليات الصرف
     */
public function paymentHistory(Request $request)
{
    $request->validate([
        'project_id' => 'nullable|exists:projects,id',
        'from_date' => 'nullable|date',
        'to_date' => 'nullable|date|after_or_equal:from_date'
    ]);

    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();

    $query = MealAllowancePayment::with(['project', 'department', 'paidBy', 'details.employee']);

    if ($request->project_id) {
        if (!in_array($request->project_id, $projectIds)) {
            return response()->json([
                'success' => false,
                'message' => 'المشروع غير مصرح به'
            ], 403);
        }
        $query->where('project_id', $request->project_id);
    } elseif (!empty($projectIds)) {
        $query->whereIn('project_id', $projectIds);
    }

    if ($request->from_date && $request->to_date) {
        $query->whereBetween('paid_at', [$request->from_date, $request->to_date]);
    }

    $payments = $query->orderBy('paid_at', 'desc')->get();

    return response()->json([
        'success' => true,
        'data' => $payments // تأكد أنها مصفوفة وليس كائن
    ]);
}

    /**
     * حذف بدل إعاشة (قبل الصرف فقط)
     */
    public function destroy($id)
    {
        try {
            $allowance = MealAllowance::findOrFail($id);

            // التحقق من الصلاحية
            $user = Auth::user();
            $projectIds = $user->projects()->pluck('project_id')->toArray();

            if (!in_array($allowance->project_id, $projectIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح بحذف هذا السجل'
                ], 403);
            }

            // لا يمكن حذف سجل مصروف
            if ($allowance->is_paid) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن حذف بدل إعاشة تم صرفه'
                ], 422);
            }

            $allowance->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف السجل بنجاح'
            ]);

        } catch (\Exception $e) {
            Log::error('خطأ في حذف بدل الإعاشة: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الحذف: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
 * طباعة تقرير الصرف
 */
public function printPayment($paymentId)
{
    $payment = MealAllowancePayment::with(['project', 'department', 'paidBy', 'details.employee'])
        ->findOrFail($paymentId);
    
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();

    if (!in_array($payment->project_id, $projectIds)) {
        abort(403, 'غير مصرح بطباعة هذا التقرير');
    }

    // تجهيز بيانات الموظفين
    $employees = [];
    $cashCount = 0;
    $bankCount = 0;
    $cashAmount = 0;
    $bankAmount = 0;
    
    foreach ($payment->details->groupBy('employee_id') as $employeeId => $details) {
        $firstDetail = $details->first();
        $employee = $firstDetail->employee;
        $totalAmount = $details->sum('amount');
        $totalDays = $details->count();
        $paymentMethod = $firstDetail->payment_method ?? 'cash';
        
        if ($paymentMethod === 'cash') {
            $cashCount++;
            $cashAmount += $totalAmount;
        } else {
            $bankCount++;
            $bankAmount += $totalAmount;
        }
        
        $employees[] = [
            'employee_name' => $employee->name,
            'department_name' => $employee->department->name ?? '-',
            'has_bank_account' => !empty($employee->bank_name) && !empty($employee->bank_account_number),
            'bank_name' => $employee->bank_name,
            'account_number' => $employee->bank_account_number,
            'total_days' => $totalDays,
            'total_amount' => $totalAmount,
            'payment_method' => $paymentMethod
        ];
    }
    
    $printData = [
        'payment_id' => $payment->id,
        'project_name' => $payment->project->name,
        'department_name' => $payment->department->name ?? 'جميع الأقسام',
        'from_date' => $payment->from_date->format('Y-m-d'),
        'to_date' => $payment->to_date->format('Y-m-d'),
        'payment_date' => $payment->paid_at->format('Y-m-d h:i A'),
        'created_by' => $payment->paidBy->name,
        'total_employees' => $payment->employee_count,
        'total_days' => $payment->total_days,
        'total_amount' => $payment->total_amount,
        'cash_count' => $cashCount,
        'bank_count' => $bankCount,
        'cash_amount' => $cashAmount,
        'bank_amount' => $bankAmount,
        'employees' => $employees,
        'notes' => $payment->notes
    ];
    
    return view('meal-allowance.print-payment', compact('printData'));
}
   
}