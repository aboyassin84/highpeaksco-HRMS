<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollPayment;
use App\Models\PayrollExclusion;
use App\Models\Project;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Services\PayrollCalculationService;
use App\Support\MealAllowanceAmounts;


class PayrollManagementController extends Controller
{
    /**
     * عرض صفحة إدارة صرف المرتبات
     */
/**
 * عرض صفحة إدارة صرف المرتبات
 */
/**
 * عرض صفحة إدارة صرف المرتبات
 */
public function index(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    // ✅ الإصلاح النهائي: استخدام whereHas بدلاً من whereIn مع استعلام فرعي
    $departments = collect();
    if (!empty($projectIds)) {
        $departments = Department::whereHas('employees', function ($query) use ($projectIds) {
            $query->whereIn('project_id', $projectIds);
        })->select('id', 'name')->get();
    }

    // ✅ التحقق من projectIds قبل الاستعلام
    $projects = collect();
    if (!empty($projectIds)) {
        $projects = Project::whereIn('id', $projectIds)
            ->select('id', 'name')
            ->get();
    }

    $month = $request->query('month', now()->format('Y-m'));
    $selectedDepartmentId = $request->query('department_id', 'all');
    $selectedProjectId = $request->query('project_id', 'all');
    $paymentStatus = $request->query('payment_status', 'pending');
    $exchangeRate = $request->query('exchange_rate', null);

    if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
        $month = now()->format('Y-m');
    }

    $monthForDb = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d H:i:s');

    $payrollData = [];
    if (!empty($projectIds)) {
        $payrollService = new PayrollCalculationService();
        $payrollData = $payrollService->calculatePayroll(
            $month,
            null, // employee_id
            $selectedDepartmentId !== 'all' ? $selectedDepartmentId : null,
            $selectedProjectId !== 'all' ? $selectedProjectId : null,
            $user
        );
    }

    $pendingPayments = [];
    $paidPayments = [];
    $excludedPayments = [];

    foreach ($payrollData as $data) {
        $employeeId = $data['employee_id'];
        
        $payment = PayrollPayment::where('employee_id', $employeeId)
            ->where('month', $monthForDb)
            ->first();
            
        $exclusion = PayrollExclusion::where('employee_id', $employeeId)
            ->where('month', $monthForDb)
            ->first();

        $employee = Employee::find($employeeId);
        if (!$exclusion && !$payment && $data['actual_working_days'] <= 10 && !$employee->is_active) {
            if (!PayrollExclusion::where('employee_id', $employeeId)->where('month', $monthForDb)->exists()) {
                $exclusion = PayrollExclusion::create([
                    'employee_id' => $employeeId,
                    'month' => $monthForDb,
                    'reason' => 'حضور أقل من أو يساوي 10 أيام وغير نشط',
                    'excluded_by' => Auth::id()
                ]);
            } else {
                $exclusion = PayrollExclusion::where('employee_id', $employeeId)
                    ->where('month', $monthForDb)
                    ->first();
            }
            $data['excluded_at'] = $exclusion->created_at;
            $data['exclusion_reason'] = $exclusion->reason;
            $excludedPayments[] = $data;
        } elseif ($payment) {
            $data['paid_at'] = $payment->paid_at;
            $data['paid_by'] = $payment->paid_by;
            $data['paid_by_name'] = $payment->paidBy->name ?? 'غير معروف';
            $data['exchange_rate'] = $payment->exchange_rate;
            $data['paid_amount'] = $payment->paid_amount;
            $data['paid_amount_lyd'] = $payment->paid_amount_lyd;
            if (($data['currency'] ?? 'LYD') === 'USD') {
                $data['meal_allowance'] = (float) ($payment->meal_allowance_lyd ?? 0);
                $data['meal_allowance_in_lyd'] = (float) ($payment->meal_allowance_lyd ?? 0);
                $data['meal_currency'] = 'LYD';
            }
            $paidPayments[] = $data;
        } elseif ($exclusion) {
            $data['excluded_at'] = $exclusion->created_at;
            $data['exclusion_reason'] = $exclusion->reason;
            $excludedPayments[] = $data;
        } else {
            $pendingPayments[] = $data;
        }
    }

    if ($paymentStatus !== 'all') {
        switch ($paymentStatus) {
            case 'pending':
                $payrollData = $pendingPayments;
                break;
            case 'paid':
                $payrollData = $paidPayments;
                break;
            case 'excluded':
                $payrollData = $excludedPayments;
                break;
        }
    }

    $totals = $this->calculateTotals($pendingPayments, $paidPayments, $excludedPayments, $exchangeRate);

    // ✅ التحقق من projectIds قبل استعلام allEmployees
    $allEmployees = collect();
    if (!empty($projectIds)) {
        $allEmployees = Employee::whereIn('project_id', $projectIds)
            ->select('id', 'name')
            ->get();
    }

    $filters = [
        'month' => $month,
        'department_id' => $selectedDepartmentId,
        'project_id' => $selectedProjectId,
        'payment_status' => $paymentStatus,
        'exchange_rate' => $exchangeRate
    ];

    return view('payroll-management', compact(
        'pendingPayments',
        'paidPayments',
        'excludedPayments',
        'departments',
        'projects',
        'totals',
        'filters',
        'allEmployees'
    ));
}
    /**
     * تسجيل صرف مرتب موظف
     */

    /**
     * تسجيل صرف مرتب موظف
     */
    public function markAsPaid(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|date_format:Y-m',
            'exchange_rate' => 'nullable|numeric|min:0'
        ]);

        try {
            DB::beginTransaction();

            $monthForDb = Carbon::parse($request->month . '-01')->startOfMonth()->format('Y-m-d H:i:s');

            $existingPayment = PayrollPayment::where('employee_id', $request->employee_id)
                ->where('month', $monthForDb)
                ->first();

            if ($existingPayment) {
                return response()->json([
                    'success' => false,
                    'message' => 'تم صرف المرتب لهذا الموظف مسبقاً'
                ]);
            }

            $existingExclusion = PayrollExclusion::where('employee_id', $request->employee_id)
                ->where('month', $monthForDb)
                ->first();

            if ($existingExclusion) {
                return response()->json([
                    'success' => false,
                    'message' => 'هذا الموظف مستبعد من الصرف'
                ]);
            }

            $payrollService = new PayrollCalculationService();
            $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
            $payrollDataArray = $payrollService->calculatePayroll($request->month, $request->employee_id, null, null, $projectIds);
$payrollData = !empty($payrollDataArray) ? $payrollDataArray[0] : null;
            if (empty($payrollData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد بيانات مرتب لهذا الموظف'
                ]);
            }

            $data = $payrollData; // calculateForEmployee يُرجع مصفوفة واحدة مباشرة
            $amounts = $this->paymentAmounts($data, $request->exchange_rate);

            PayrollPayment::create([
                'employee_id' => $request->employee_id,
                'month' => $monthForDb,
                'paid_by' => Auth::id(),
                'paid_at' => now(),
                'exchange_rate' => $request->exchange_rate,
                'paid_amount' => $amounts['paid_amount'],
                'paid_amount_lyd' => $amounts['paid_amount_lyd'],
                'meal_allowance_lyd' => $amounts['meal_allowance_lyd'],
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم صرف المرتب بنجاح'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء عملية الصرف: ' . $e->getMessage()
            ]);
        }
    }


    /**
     * استبعاد موظف من الصرف
     */
    public function excludeFromPayment(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|date_format:Y-m',
            'reason' => 'required|string|max:500'
        ]);

        try {
            DB::beginTransaction();

            $monthForDb = Carbon::parse($request->month . '-01')->startOfMonth()->format('Y-m-d H:i:s');

            // التحقق من عدم وجود صرف مسبق
            $existingPayment = PayrollPayment::where('employee_id', $request->employee_id)
                ->where('month', $monthForDb)
                ->first();

            if ($existingPayment) {
                return response()->json([
                    'success' => false,
                    'message' => 'تم صرف المرتب لهذا الموظف مسبقاً'
                ]);
            }

            // التحقق من عدم وجود استبعاد مسبق
            $existingExclusion = PayrollExclusion::where('employee_id', $request->employee_id)
                ->where('month', $monthForDb)
                ->first();

            if ($existingExclusion) {
                return response()->json([
                    'success' => false,
                    'message' => 'هذا الموظف مستبعد من الصرف مسبقاً'
                ]);
            }

            // تسجيل الاستبعاد
            PayrollExclusion::create([
                'employee_id' => $request->employee_id,
                'month' => $monthForDb,
                'reason' => $request->reason,
                'excluded_by' => Auth::id()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم استبعاد الموظف بنجاح'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء عملية الاستبعاد: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * التراجع عن صرف مرتب
     */
    public function undoPayment(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|date_format:Y-m'
        ]);

        try {
            DB::beginTransaction();

            $monthForDb = Carbon::parse($request->month . '-01')->startOfMonth()->format('Y-m-d H:i:s');

            $payment = PayrollPayment::where('employee_id', $request->employee_id)
                ->where('month', $monthForDb)
                ->first();

            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'لم يتم العثور على عملية صرف لهذا الموظف'
                ]);
            }

            $payment->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم التراجع عن الصرف بنجاح'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء عملية التراجع: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * صرف المرتبات المحددة
     */
    public function paySelected(Request $request)
    {
        $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
            'month' => 'required|date_format:Y-m',
            'exchange_rate' => 'nullable|numeric|min:0'
        ]);

        try {
            DB::beginTransaction();

            $monthForDb = Carbon::parse($request->month . '-01')->startOfMonth()->format('Y-m-d H:i:s');
            $payrollService = new PayrollCalculationService();
            $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
            $payrollData = $payrollService->calculatePayroll($request->month, null, null, null, $projectIds);

            $successCount = 0;
            $errorMessages = [];

            foreach ($request->employee_ids as $employeeId) {
                $existingPayment = PayrollPayment::where('employee_id', $employeeId)
                    ->where('month', $monthForDb)
                    ->first();

                if ($existingPayment) {
                    $errorMessages[] = "الموظف #$employeeId: تم صرف مرتبه مسبقاً";
                    continue;
                }

                $existingExclusion = PayrollExclusion::where('employee_id', $employeeId)
                    ->where('month', $monthForDb)
                    ->first();

                if ($existingExclusion) {
                    $errorMessages[] = "الموظف #$employeeId: مستبعد من الصرف";
                    continue;
                }

                $employeeData = array_filter($payrollData, function($data) use ($employeeId) {
                    return $data['employee_id'] == $employeeId;
                });

                if (empty($employeeData)) {
                    $errorMessages[] = "الموظف #$employeeId: لا توجد بيانات مرتب";
                    continue;
                }

                $data = reset($employeeData);
                $amounts = $this->paymentAmounts($data, $request->exchange_rate);

                PayrollPayment::create([
                    'employee_id' => $employeeId,
                    'month' => $monthForDb,
                    'paid_by' => Auth::id(),
                    'paid_at' => now(),
                    'exchange_rate' => $request->exchange_rate,
                    'paid_amount' => $amounts['paid_amount'],
                    'paid_amount_lyd' => $amounts['paid_amount_lyd'],
                    'meal_allowance_lyd' => $amounts['meal_allowance_lyd'],
                ]);

                $successCount++;
            }

            DB::commit();

            $message = "تم صرف المرتبات بنجاح لـ $successCount موظف";
            if (!empty($errorMessages)) {
                $message .= ". هناك أخطاء: " . implode('; ', $errorMessages);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'processed_count' => $successCount
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء عملية الصرف: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * صرف كل المرتبات المعلقة
     */
    public function payAll(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
            'exchange_rate' => 'nullable|numeric|min:0'
        ]);

        try {
            DB::beginTransaction();

            $monthForDb = Carbon::parse($request->month . '-01')->startOfMonth()->format('Y-m-d H:i:s');
            $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();

            if (empty($projectIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد مشاريع متاحة'
                ]);
            }

            $payrollService = new PayrollCalculationService();
            // ✅ التعديل: استخدام خدمة الحساب بدلاً من الدالة الداخلية
$payrollData = $payrollService->calculatePayroll($request->month, null, null, null, $projectIds);
            
            $successCount = 0;
            $errorMessages = [];

            foreach ($payrollData as $data) {
                $employeeId = $data['employee_id'];
                
                $existingPayment = PayrollPayment::where('employee_id', $employeeId)
                    ->where('month', $monthForDb)
                    ->first();
                    
                $existingExclusion = PayrollExclusion::where('employee_id', $employeeId)
                    ->where('month', $monthForDb)
                    ->first();

                if ($existingPayment || $existingExclusion) {
                    continue;
                }

                $amounts = $this->paymentAmounts($data, $request->exchange_rate);

                PayrollPayment::create([
                    'employee_id' => $employeeId,
                    'month' => $monthForDb,
                    'paid_by' => Auth::id(),
                    'paid_at' => now(),
                    'exchange_rate' => $request->exchange_rate,
                    'paid_amount' => $amounts['paid_amount'],
                    'paid_amount_lyd' => $amounts['paid_amount_lyd'],
                    'meal_allowance_lyd' => $amounts['meal_allowance_lyd'],
                ]);

                $successCount++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "تم صرف جميع المرتبات المعلقة بنجاح لـ $successCount موظف",
                'count' => $successCount
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء عملية الصرف: ' . $e->getMessage()
            ]);
        }
    }

    public function includeForPayment(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|date_format:Y-m'
        ]);

        try {
            DB::beginTransaction();

            $monthForDb = Carbon::parse($request->month . '-01')->startOfMonth()->format('Y-m-d H:i:s');

            $exclusion = PayrollExclusion::where('employee_id', $request->employee_id)
                ->where('month', $monthForDb)
                ->first();

            if (!$exclusion) {
                return response()->json([
                    'success' => false,
                    'message' => 'لم يتم العثور على استبعاد لهذا الموظف'
                ]);
            }

            $exclusion->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم إعادة إدراج الموظف بنجاح'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء العملية: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * توليد كشف حساب موظف
     */
    public function employeeStatement(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date_format:Y-m',
            'end_date' => 'required|date_format:Y-m|after_or_equal:start_date'
        ]);

        try {
            $employee = Employee::with(['department', 'project'])->find($request->employee_id);
            
            $startDate = Carbon::parse($request->start_date . '-01');
            $endDate = Carbon::parse($request->end_date . '-01')->endOfMonth();
            
            $months = [];
            $currentDate = $startDate->copy();
            
            while ($currentDate <= $endDate) {
                $months[] = $currentDate->format('Y-m');
                $currentDate->addMonth();
            }
            
            $payrollData = [];
            $totalNetSalary = 0;
            $totalBaseSalary = 0;
            $totalConvertedToLyd = 0;
            
            $payrollService = new PayrollCalculationService(); // ✅ إنشاء نسخة من الخدمة
            
            foreach ($months as $month) {
                // ✅ التعديل: استخدام خدمة الحساب بدلاً من الدالة الداخلية
                $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
                $payrollDataArray = $payrollService->calculatePayroll($month, $employee->id, null, null, $projectIds);
$data = !empty($payrollDataArray) ? $payrollDataArray[0] : null;
                
                if ($data) {
                    $monthForDb = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d H:i:s');
                    $payment = PayrollPayment::where('employee_id', $employee->id)
                        ->where('month', $monthForDb)
                        ->first();
                    
                    if ($payment) {
                        $data['converted_to_lyd'] = $payment->paid_amount_lyd;
                        $data['net_salary'] = $payment->paid_amount;
                        $data['exchange_rate'] = $payment->exchange_rate;
                    } elseif ($request->exchange_rate && $data['currency'] === 'USD') {
                        $data['converted_to_lyd'] = $data['net_salary'] * $request->exchange_rate;
                    } else {
                        $data['converted_to_lyd'] = $data['net_salary'];
                    }
                    
                    $payrollData[$month] = $data;
                    $totalNetSalary += $data['net_salary'];
                    $totalBaseSalary += $data['base_salary'];
                    $totalConvertedToLyd += $data['converted_to_lyd'];
                }
            }
            
            $payments = PayrollPayment::where('employee_id', $employee->id)
                ->whereBetween('month', [$startDate->format('Y-m-d H:i:s'), $endDate->format('Y-m-d H:i:s')])
                ->with('paidBy')
                ->get();
                
            $exclusions = PayrollExclusion::where('employee_id', $employee->id)
                ->whereBetween('month', [$startDate->format('Y-m-d H:i:s'), $endDate->format('Y-m-d H:i:s')])
                ->with('excludedBy')
                ->get();

            $view = view('partials.employee_statement', compact(
                'employee',
                'payrollData',
                'payments',
                'exclusions',
                'totalNetSalary',
                'totalBaseSalary',
                'totalConvertedToLyd',
                'startDate',
                'endDate'
            ))->render();

            return $view;

        } catch (\Exception $e) {
            return "<div class='alert alert-danger'>حدث خطأ أثناء توليد كشف الحساب: " . $e->getMessage() . "</div>";
        }
    }

    // 3. تعديل دالة calculateTotals (بدون تغيير)
    private function calculateTotals($pending, $paid, $excluded, $exchangeRate = null)
    {
        $calculateCurrencyTotals = function ($data, $isPaid = false) use ($exchangeRate) {
            $lydData = array_filter($data, function ($item) {
                return isset($item['currency']) && $item['currency'] === 'LYD';
            });
            
            $usdData = array_filter($data, function ($item) {
                return isset($item['currency']) && $item['currency'] === 'USD';
            });
            
            $lydNetSalary = array_sum(array_column($lydData, 'net_salary') ?? []);
            $usdNetSalary = array_sum(array_column($usdData, 'net_salary') ?? []);
            $separateMealLyd = 0;
            foreach ($data as $row) {
                $separateMealLyd += MealAllowanceAmounts::separateLyd($row);
            }
            
            $convertedToLyd = 0;
            if ($isPaid) {
                $convertedToLyd = array_sum(array_column($usdData, 'paid_amount_lyd') ?? []);
                $lydNetSalary = array_sum(array_column($lydData, 'paid_amount_lyd') ?? []);
            } else {
                $convertedToLyd = $exchangeRate ? $usdNetSalary * $exchangeRate : 0;
            }
            
            return [
                'employees' => count($data),
                'lyd' => [
                    'employees' => count($lydData),
                    'net_salary' => $lydNetSalary + $separateMealLyd,
                    'meal_allowance' => $separateMealLyd,
                ],
                'usd' => [
                    'employees' => count($usdData),
                    'net_salary' => $usdNetSalary,
                    'meal_allowance' => $separateMealLyd,
                ],
                'converted_to_lyd' => $convertedToLyd,
                'total_lyd' => $lydNetSalary + $convertedToLyd + $separateMealLyd
            ];
        };
        
        $pendingTotals = $calculateCurrencyTotals($pending, false);
        $paidTotals = $calculateCurrencyTotals($paid, true);
        $excludedTotals = $calculateCurrencyTotals($excluded, false);
        
        $allEmployees = $pendingTotals['employees'] + $paidTotals['employees'] + $excludedTotals['employees'];
        $allLydEmployees = $pendingTotals['lyd']['employees'] + $paidTotals['lyd']['employees'] + $excludedTotals['lyd']['employees'];
        $allUsdEmployees = $pendingTotals['usd']['employees'] + $paidTotals['usd']['employees'] + $excludedTotals['usd']['employees'];
        $allLydNetSalary = $pendingTotals['lyd']['net_salary'] + $paidTotals['lyd']['net_salary'] + $excludedTotals['lyd']['net_salary'];
        $allUsdNetSalary = $pendingTotals['usd']['net_salary'] + $paidTotals['usd']['net_salary'] + $excludedTotals['usd']['net_salary'];
        $allConvertedToLyd = $pendingTotals['converted_to_lyd'] + $paidTotals['converted_to_lyd'] + $excludedTotals['converted_to_lyd'];
        $allTotalLyd = $pendingTotals['total_lyd'] + $paidTotals['total_lyd'] + $excludedTotals['total_lyd'];
        
        return [
            'all' => [
                'employees' => $allEmployees,
                'lyd' => [
                    'employees' => $allLydEmployees,
                    'net_salary' => $allLydNetSalary
                ],
                'usd' => [
                    'employees' => $allUsdEmployees,
                    'net_salary' => $allUsdNetSalary
                ],
                'converted_to_lyd' => $allConvertedToLyd,
                'total_lyd' => $allTotalLyd
            ],
            'pending' => $pendingTotals,
            'paid' => $paidTotals,
            'excluded' => $excludedTotals,
            'pending_employees' => $pendingTotals['employees'],
            'lyd' => [
                'employees' => $allLydEmployees,
                'net_salary' => $allLydNetSalary
            ],
            'usd' => [
                'employees' => $allUsdEmployees,
                'net_salary' => $allUsdNetSalary
            ],
            'converted_to_lyd' => $allConvertedToLyd,
            'total_lyd' => $allTotalLyd
        ];
    }

    private function paymentAmounts(array $data, $exchangeRate): array
    {
        $meal = MealAllowanceAmounts::fromRow($data);
        $currency = $data['currency'] ?? 'LYD';
        $net = (float) ($data['net_salary'] ?? 0);
        $rate = (float) $exchangeRate;

        if ($currency === 'USD') {
            $paidAmountLyd = $rate > 0 ? round($net * $rate, 2) : 0;
        } else {
            $paidAmountLyd = $net;
        }

        return [
            'paid_amount' => $net,
            'paid_amount_lyd' => $paidAmountLyd,
            'meal_allowance_lyd' => $meal['separate'] ? $meal['lyd'] : 0,
        ];
    }
}