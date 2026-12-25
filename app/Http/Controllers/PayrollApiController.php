<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PayrollCalculationService;
use App\Models\Employee;
use App\Models\MonthlyPayrollExclusion;
use App\Models\Project;
use App\Models\ProjectExchangeRate;
use Illuminate\Http\Request;
use App\Models\ExternalPayrollLog;
use App\Models\PayrollApproval;
use App\Models\PayrollEmployeeSnapshot;
use App\Services\AdvanceSettlementService;
use App\Support\MealAllowanceAmounts;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PayrollApiController extends Controller
{
    protected $payrollService;
    
    public function __construct(PayrollCalculationService $payrollService)
    {
        $this->payrollService = $payrollService;
    }
    
    /**
     * التحقق من صحة التوكن
     */
    private function validateToken(Request $request)
    {
        $receivedToken = trim($request->header('Authorization') ?? trim($request->input('token')));
        $cleanedReceivedToken = preg_replace('/^Bearer\s+/i', '', $receivedToken);
        $validToken = trim(env('FINGERPRINT_DEVICE_TOKEN'));

        if (empty($cleanedReceivedToken) || $cleanedReceivedToken !== $validToken) {
            Log::error('Payroll API Token Mismatch:', [
                'received' => $cleanedReceivedToken,
                'expected' => $validToken,
                'match' => 'no'
            ]);
            return false;
        }

        return true;
    }
    
    /**
     * API لجلب كشف المرتبات للموظفين
     */
    public function getPayrollData(Request $request)
    {
        try {
            if (!$this->validateToken($request)) {
                return response()->json([
                    'success' => false,
                    'error' => 'توكين غير صالح أو مفقود',
                    'details' => 'الرمز المميز المقدم لا يتطابق مع الرمز المتوقع'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'month' => 'required|date_format:Y-m',
                'project_id' => 'nullable|exists:projects,id',
                'department_id' => 'nullable|exists:departments,id',
                'employee_id' => 'nullable|exists:employees,id'
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات غير صالحة',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $month = $request->input('month');
            $selectedProjectId = $request->input('project_id');
            $selectedEmployeeId = $request->input('employee_id');
            $selectedDepartmentId = $request->input('department_id');
            
            $projectIds = [];
            if ($selectedProjectId) {
                $projectIds = [$selectedProjectId];
            } else {
                $projectIds = Project::pluck('id')->toArray();
            }
            
            if (empty($projectIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد مشاريع متاحة'
                ], 404);
            }
            
            $payrollData = $this->payrollService->calculatePayroll(
                $month,
                $selectedEmployeeId,
                $selectedDepartmentId,
                $selectedProjectId,
                $projectIds
            );
            
            $exchangeRate = $this->getExchangeRateForMonth($month, $selectedProjectId);
            
            $formattedData = [];
            $totalNetSalaryLYD = 0;
            $totalNetSalaryUSD = 0;
            $totalActiveEmployees = 0;
            $totalExcludedEmployees = 0;
            
            foreach ($payrollData as $data) {
                $employee = Employee::with(['department', 'project'])->find($data['employee_id']);
                
                if (!$employee) {
                    continue;
                }
                
                $isMonthlyExcluded = MonthlyPayrollExclusion::where('employee_id', $employee->id)
                    ->where('payroll_month', $month)
                    ->exists();
                
                $isExcluded = $isMonthlyExcluded;
                
                $finalNetSalary = $data['net_salary'] ?? 0;
                
                if ($isExcluded) {
                    $finalNetSalary = 0.00;
                }
                
                $netSalaryInLYD = $finalNetSalary;
                if (($data['currency'] ?? 'LYD') === 'USD') {
                    $netSalaryInLYD = $finalNetSalary * $exchangeRate;
                }
                
                // ✅ جلب الخصومات الملغاة للموظف في هذا الشهر
    $cancelledPenalties = \App\Models\DeletedEmployeePenalty::where('employee_id', $employee->id)
        ->whereYear('applied_date', Carbon::parse($month)->year)
        ->whereMonth('applied_date', Carbon::parse($month)->month)
        ->get();
    
    // ✅ تحليل أنواع الخصومات الملغاة
    $penaltyTypes = [];
    $totalExemptedPenalties = 0;
    $otherPenalties = 0;
    
    foreach ($cancelledPenalties as $penalty) {
        $notes = $penalty->notes ?? '';
        $amount = $penalty->amount ?? 0;
        $totalExemptedPenalties += $amount;
        
        // تحليل النوع من الملاحظات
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
                $employeeData = [
                    'month' => $month,
                    'month_name' => Carbon::parse($month)->translatedFormat('F Y'),
                    'employee_id' => $data['employee_id'],
                    'employee_name' => $data['employee_name'] ?? $employee->name,
                    'employee_status' => $employee->is_active ? 'نشط' : 'غير نشط',
                    'is_active' => (bool) $employee->is_active,
                    'project_id' => $employee->project_id,
                    'project_name' => $data['project_name'] ?? ($employee->project->name ?? 'بدون مشروع'),
                    'net_salary' => round((float) $finalNetSalary, 2),
                    'currency' => $data['currency'] ?? $employee->currency,
                    'net_salary_in_lyd' => round((float) $netSalaryInLYD, 2),
                    'excluded_from_payroll' => $isExcluded,
                    'exchange_rate' => $exchangeRate,
                    'calculated_at' => now()->format('Y-m-d H:i:s'),
                    'cancelled_penalties' => [
            'total_amount' => round((float) $totalExemptedPenalties, 2),
            'types' => $penaltyTypes,
            'details' => $cancelledPenalties->map(function ($penalty) {
                return [
                    'id' => $penalty->id,
                    'amount' => round((float) $penalty->amount, 2),
                    'notes' => $penalty->notes ?? '-',
                    'applied_date' => Carbon::parse($penalty->applied_date)->format('Y-m-d'),
                    'deleted_at' => $penalty->deleted_at ? Carbon::parse($penalty->deleted_at)->format('Y-m-d H:i:s') : null
                ];
            })->toArray()
        ]
                ];
                
                if (!$isExcluded) {
                    if ($employeeData['currency'] === 'LYD') {
                        $totalNetSalaryLYD += $employeeData['net_salary'];
                    } else {
                        $totalNetSalaryUSD += $employeeData['net_salary'];
                    }
                    $totalActiveEmployees++;
                } else {
                    $totalExcludedEmployees++;
                }
                
                $formattedData[] = $employeeData;
            }
            
            $totalNetSalaryInLYD = $totalNetSalaryLYD + ($totalNetSalaryUSD * $exchangeRate);
            
            $lydCount = count(array_filter($formattedData, function($item) {
                return $item['currency'] === 'LYD' && !$item['excluded_from_payroll'];
            }));
            
            $usdCount = count(array_filter($formattedData, function($item) {
                return $item['currency'] === 'USD' && !$item['excluded_from_payroll'];
            }));
            
            return response()->json([
                'success' => true,
                'message' => 'تم جلب البيانات بنجاح',
                'data' => [
                    'summary' => [
                        'month' => $month,
                        'month_name' => Carbon::parse($month)->translatedFormat('F Y'),
                        'total_employees' => count($formattedData),
                        'total_active_employees' => $totalActiveEmployees,
                        'total_excluded_employees' => $totalExcludedEmployees,
                        'total_net_salary_lyd' => round($totalNetSalaryLYD, 2),
                        'total_net_salary_usd' => round($totalNetSalaryUSD, 2),
                        'total_net_salary_in_lyd' => round($totalNetSalaryInLYD, 2),
                        'exchange_rate' => $exchangeRate,
                        'currency_breakdown' => [
                            'LYD' => $lydCount,
                            'USD' => $usdCount
                        ]
                    ],
                    'employees' => $formattedData,
                    'metadata' => [
                        'generated_at' => now()->format('Y-m-d H:i:s'),
                        'api_version' => '1.2',
                        'data_source' => 'PayrollCalculationService'
                    ]
                ]
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Payroll API Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في الخادم',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
    
    /**
     * API لجلب كشف مرتب موظف محدد
     */
    public function getEmployeePayroll($employeeId, Request $request)
    {
        try {
            if (!$this->validateToken($request)) {
                return response()->json([
                    'success' => false,
                    'error' => 'توكين غير صالح أو مفقود'
                ], 401);
            }
            
            $validator = Validator::make($request->all(), [
                'month' => 'required|date_format:Y-m'
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'يجب تحديد الشهر بصيغة Y-m'
                ], 422);
            }
            
            $month = $request->input('month');
            $employee = Employee::with(['department', 'project'])->find($employeeId);
            
            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'الموظف غير موجود'
                ], 404);
            }
            
            $projectIds = [$employee->project_id];
            
            $payrollData = $this->payrollService->calculatePayroll(
                $month,
                $employeeId,
                null,
                $employee->project_id,
                $projectIds
            );
            
            if (empty($payrollData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد بيانات مرتب لهذا الموظف في الشهر المحدد'
                ], 404);
            }
            
            $data = $payrollData[0];
            
            $isMonthlyExcluded = MonthlyPayrollExclusion::where('employee_id', $employeeId)
                ->where('payroll_month', $month)
                ->exists();
            
            $isExcluded = $isMonthlyExcluded;
            
            $finalNetSalary = 0.00;
            if (!$isExcluded) {
                $finalNetSalary = $data['net_salary'] ?? 0;
            }
            
            $exchangeRate = $this->getExchangeRateForMonth($month, $employee->project_id);
            
            $netSalaryInLYD = $finalNetSalary;
            if (($data['currency'] ?? 'LYD') === 'USD') {
                $netSalaryInLYD = $finalNetSalary * $exchangeRate;
            }
            
            // ✅ جلب الخصومات الملغاة للموظف في هذا الشهر
$cancelledPenalties = \App\Models\DeletedEmployeePenalty::where('employee_id', $employeeId)
    ->whereYear('applied_date', Carbon::parse($month)->year)
    ->whereMonth('applied_date', Carbon::parse($month)->month)
    ->get();

// ✅ تحليل أنواع الخصومات الملغاة
$penaltyTypes = [];
$totalExemptedPenalties = 0;
$otherPenalties = 0;

foreach ($cancelledPenalties as $penalty) {
    $notes = $penalty->notes ?? '';
    $amount = $penalty->amount ?? 0;
    $totalExemptedPenalties += $amount;
    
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
            return response()->json([
                'success' => true,
                'message' => 'تم جلب بيانات المرتب بنجاح',
                'data' => [
                    'month' => $month,
                    'month_name' => Carbon::parse($month)->translatedFormat('F Y'),
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->name,
                    'employee_status' => $employee->is_active ? 'نشط' : 'غير نشط',
                    'is_active' => (bool) $employee->is_active,
                    'project_id' => $employee->project_id,
                    'project_name' => $employee->project ? $employee->project->name : 'بدون مشروع',
                    'net_salary' => round((float) $finalNetSalary, 2),
                    'currency' => $data['currency'] ?? $employee->currency,
                    'net_salary_in_lyd' => round((float) $netSalaryInLYD, 2),
                    'excluded_from_payroll' => $isExcluded,
                    'exchange_rate' => $exchangeRate,
                    'generated_at' => now()->format('Y-m-d H:i:s'),
                     'cancelled_penalties' => [
            'total_amount' => round((float) $totalExemptedPenalties, 2),
            'types' => $penaltyTypes,
            'details' => $cancelledPenalties->map(function ($penalty) {
                return [
                    'id' => $penalty->id,
                    'amount' => round((float) $penalty->amount, 2),
                    'notes' => $penalty->notes ?? '-',
                    'applied_date' => Carbon::parse($penalty->applied_date)->format('Y-m-d'),
                    'deleted_at' => $penalty->deleted_at ? Carbon::parse($penalty->deleted_at)->format('Y-m-d H:i:s') : null
                ];
            })->toArray()
        ]
                ]
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Employee Payroll API Error: ' . $e->getMessage(), [
                'employee_id' => $employeeId,
                'request' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب البيانات'
            ], 500);
        }
    }
    
    /**
     * API للتحقق من صحة البيانات قبل الإرسال
     */
    public function validatePayrollData(Request $request)
    {
        try {
            if (!$this->validateToken($request)) {
                return response()->json([
                    'success' => false,
                    'error' => 'توكين غير صالح أو مفقود'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'month' => 'required|date_format:Y-m',
                'project_id' => 'nullable|exists:projects,id'
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات غير صالحة',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $month = $request->input('month');
            $projectId = $request->input('project_id');
            
            $sampleData = $this->getSamplePayrollData($month, $projectId);
            
            return response()->json([
                'success' => true,
                'message' => 'البيانات جاهزة للإرسال',
                'validation' => [
                    'token_valid' => true,
                    'month' => $month,
                    'month_valid' => true,
                    'project_specified' => !empty($projectId),
                    'sample_count' => count($sampleData),
                    'sample_data' => $sampleData,
                    'expected_total_employees' => $this->countExpectedEmployees($projectId),
                    'validation_passed' => true
                ]
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل التحقق من البيانات',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * دالة مساعدة: جلب عينة من البيانات
     */
    private function getSamplePayrollData($month, $projectId = null)
    {
        $projectIds = [];
        if ($projectId) {
            $projectIds = [$projectId];
        } else {
            $projectIds = Project::pluck('id')->toArray();
        }
        
        $payrollData = $this->payrollService->calculatePayroll(
            $month,
            null,
            null,
            $projectId,
            $projectIds
        );
        
        $sample = array_slice($payrollData, 0, min(5, count($payrollData)));
        
        $formattedSample = [];
        foreach ($sample as $data) {
            $formattedSample[] = [
                'employee_id' => $data['employee_id'],
                'employee_name' => $data['employee_name'],
                'net_salary' => round($data['net_salary'], 2),
                'currency' => $data['currency'],
                'is_active' => $data['is_active']
            ];
        }
        
        return $formattedSample;
    }
    
    /**
     * دالة مساعدة: حساب عدد الموظفين المتوقعين
     */
    private function countExpectedEmployees($projectId = null)
    {
        $query = Employee::where('is_active', true);
        
        if ($projectId) {
            $query->where('project_id', $projectId);
        }
        
        return $query->count();
    }
    
    /**
     * دالة مساعدة: جلب سعر الصرف للشهر
     */
    private function getExchangeRateForMonth($month, $projectId = null)
    {
        if ($projectId) {
            $rate = ProjectExchangeRate::where('project_id', $projectId)
                ->where('month', $month)
                ->first();
            
            if ($rate) {
                return (float) $rate->exchange_rate;
            }
        }
        
        return 1.00;
    }
    
    /**
     * API بسيطة للتحقق من صحة التوكن فقط
     */
    public function checkToken(Request $request)
    {
        if ($this->validateToken($request)) {
            return response()->json([
                'success' => true,
                'message' => 'التوكن صالح',
                'timestamp' => now()->format('Y-m-d H:i:s')
            ], 200);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'التوكن غير صالح'
        ], 401);
    }
    
    // =================================================================
    // ================== الـ APIs الجديدة هنا =======================
    // =================================================================
    
    /**
     * API لتلقي وحفظ بيانات المرتب من الطرف الخارجي (POST method)
     * الطرف الخارجي يرسل: month, employee_id, project_id فقط
     * ونحن نجلب باقي البيانات ونحفظها في جدول external_payroll_logs
     */
    public function receiveExternalPayroll(Request $request)
    {
        try {
            // التحقق من التوكن
            if (!$this->validateToken($request)) {
                return response()->json([
                    'success' => false,
                    'error' => 'توكين غير صالح أو مفقود'
                ], 401);
            }

            // التحقق من البيانات المرسلة (فقط الثلاثة حقول المطلوبة)
            $validator = Validator::make($request->all(), [
                'month' => 'required|date_format:Y-m',
                'employee_id' => 'required|exists:employees,id',
                'project_id' => 'required|exists:projects,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات غير صالحة',
                    'errors' => $validator->errors()
                ], 422);
            }

            $month = $request->input('month');
            $employeeId = $request->input('employee_id');
            $projectId = $request->input('project_id');

            // التحقق من وجود الموظف والمشروع
            $employee = Employee::with(['department', 'project'])->find($employeeId);
            $project = Project::find($projectId);

            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'الموظف غير موجود'
                ], 404);
            }

            if (!$project) {
                return response()->json([
                    'success' => false,
                    'message' => 'المشروع غير موجود'
                ], 404);
            }

            // التحقق من أن الموظف ينتمي للمشروع المحدد
            if ($employee->project_id != $projectId) {
                return response()->json([
                    'success' => false,
                    'message' => 'الموظف لا ينتمي لهذا المشروع'
                ], 400);
            }

            // التحقق من عدم تكرار البيانات لنفس الشهر والموظف
            $existingLog = ExternalPayrollLog::where('month', $month)
                ->where('employee_id', $employeeId)
                ->first();

            if ($existingLog) {
                return response()->json([
                    'success' => false,
                    'message' => 'تم تسجيل بيانات هذا الموظف لهذا الشهر مسبقاً',
                    'existing_record' => [
                        'id' => $existingLog->id,
                        'created_at' => $existingLog->created_at->format('Y-m-d H:i:s')
                    ]
                ], 409);
            }

            // جلب بيانات الراتب من خدمة الحساب (نفس الدالة اللي تستخدمها في getEmployeePayroll)
            $projectIds = [$projectId];
            $payrollData = $this->payrollService->calculatePayroll(
                $month,
                $employeeId,
                null,
                $projectId,
                $projectIds
            );

            if (empty($payrollData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد بيانات مرتب لهذا الموظف في الشهر المحدد'
                ], 404);
            }

            $data = $payrollData[0];
            
            // التحقق من الاستبعاد الشهري
            $isMonthlyExcluded = MonthlyPayrollExclusion::where('employee_id', $employeeId)
                ->where('payroll_month', $month)
                ->exists();
            
            $isExcluded = $isMonthlyExcluded;
            
            $finalNetSalary = 0.00;
            if (!$isExcluded) {
                $finalNetSalary = $data['net_salary'] ?? 0;
            }
            
            // جلب سعر الصرف
            $exchangeRate = $this->getExchangeRateForMonth($month, $projectId);
            
            // حساب الراتب بالدينار الليبي
            $netSalaryInLYD = $finalNetSalary;
            if (($data['currency'] ?? 'LYD') === 'USD') {
                $netSalaryInLYD = $finalNetSalary * $exchangeRate;
            }

            // إعداد البيانات للحفظ
            $logData = [
                'month' => $month,
                'month_name' => Carbon::parse($month)->translatedFormat('F Y'),
                'employee_id' => $employeeId,
                'employee_name' => $data['employee_name'] ?? $employee->name,
                'employee_status' => $employee->is_active ? 'نشط' : 'غير نشط',
                'is_active' => (bool) $employee->is_active,
                'project_id' => $projectId,
                'project_name' => $data['project_name'] ?? ($project->name ?? 'بدون مشروع'),
                'net_salary' => round((float) $finalNetSalary, 2),
                'currency' => $data['currency'] ?? $employee->currency,
                'net_salary_in_lyd' => round((float) $netSalaryInLYD, 2),
                'excluded_from_payroll' => $isExcluded,
                'exchange_rate' => $exchangeRate,
                'request_data' => $request->only(['month', 'employee_id', 'project_id']), // حفظ البيانات المرسلة فقط
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ];

            // حفظ البيانات في الجدول الجديد
            $log = ExternalPayrollLog::create($logData);

            // تسجيل في الـ Log
            Log::info('External payroll data processed and saved', [
                'log_id' => $log->id,
                'employee_id' => $log->employee_id,
                'month' => $log->month,
                'project_id' => $log->project_id,
                'net_salary' => $log->net_salary,
                'currency' => $log->currency
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم حفظ بيانات المرتب بنجاح',
                'data' => [
                    'log_id' => $log->id,
                    'month' => $log->month,
                    'month_name' => $log->month_name,
                    'employee_id' => $log->employee_id,
                    'employee_name' => $log->employee_name,
                    'project_id' => $log->project_id,
                    'project_name' => $log->project_name,
                    'net_salary' => $log->net_salary,
                    'currency' => $log->currency,
                    'net_salary_in_lyd' => $log->net_salary_in_lyd,
                    'exchange_rate' => $log->exchange_rate,
                    'excluded_from_payroll' => (bool) $log->excluded_from_payroll,
                    'saved_at' => $log->created_at->format('Y-m-d H:i:s')
                ],
                'metadata' => [
                    'data_source' => 'PayrollCalculationService',
                    'calculated_at' => now()->format('Y-m-d H:i:s')
                ]
            ], 201);

        } catch (\Exception $e) {
            Log::error('External Payroll API Error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في معالجة البيانات',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * نفس الـ API لكن بـ GET method للتوافق مع النظام القديم
     */
    public function receiveExternalPayrollGet(Request $request)
    {
        try {
            // في حالة GET، التوكن بيكون في query parameter
            $receivedToken = trim($request->input('token') ?? $request->header('Authorization'));
            $cleanedReceivedToken = preg_replace('/^Bearer\s+/i', '', $receivedToken);
            $validToken = trim(env('FINGERPRINT_DEVICE_TOKEN'));

            if (empty($cleanedReceivedToken) || $cleanedReceivedToken !== $validToken) {
                return response()->json([
                    'success' => false,
                    'error' => 'توكين غير صالح أو مفقود'
                ], 401);
            }

            // التحقق من البيانات المرسلة
            $validator = Validator::make($request->all(), [
                'month' => 'required|date_format:Y-m',
                'employee_id' => 'required|exists:employees,id',
                'project_id' => 'required|exists:projects,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات غير صالحة',
                    'errors' => $validator->errors()
                ], 422);
            }

            $month = $request->input('month');
            $employeeId = $request->input('employee_id');
            $projectId = $request->input('project_id');

            // التحقق من وجود الموظف والمشروع
            $employee = Employee::with(['department', 'project'])->find($employeeId);
            $project = Project::find($projectId);

            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'الموظف غير موجود'
                ], 404);
            }

            if (!$project) {
                return response()->json([
                    'success' => false,
                    'message' => 'المشروع غير موجود'
                ], 404);
            }

            // التحقق من أن الموظف ينتمي للمشروع المحدد
            if ($employee->project_id != $projectId) {
                return response()->json([
                    'success' => false,
                    'message' => 'الموظف لا ينتمي لهذا المشروع'
                ], 400);
            }

            // التحقق من عدم تكرار البيانات لنفس الشهر والموظف
            $existingLog = ExternalPayrollLog::where('month', $month)
                ->where('employee_id', $employeeId)
                ->first();

            if ($existingLog) {
                return response()->json([
                    'success' => false,
                    'message' => 'تم تسجيل بيانات هذا الموظف لهذا الشهر مسبقاً',
                    'existing_record' => [
                        'id' => $existingLog->id,
                        'created_at' => $existingLog->created_at->format('Y-m-d H:i:s')
                    ]
                ], 409);
            }

            // جلب بيانات الراتب من خدمة الحساب
            $projectIds = [$projectId];
            $payrollData = $this->payrollService->calculatePayroll(
                $month,
                $employeeId,
                null,
                $projectId,
                $projectIds
            );

            if (empty($payrollData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد بيانات مرتب لهذا الموظف في الشهر المحدد'
                ], 404);
            }

            $data = $payrollData[0];
            
            // التحقق من الاستبعاد الشهري
            $isMonthlyExcluded = MonthlyPayrollExclusion::where('employee_id', $employeeId)
                ->where('payroll_month', $month)
                ->exists();
            
            $isExcluded = $isMonthlyExcluded;
            
            $finalNetSalary = 0.00;
            if (!$isExcluded) {
                $finalNetSalary = $data['net_salary'] ?? 0;
            }
            
            // جلب سعر الصرف
            $exchangeRate = $this->getExchangeRateForMonth($month, $projectId);
            
            // حساب الراتب بالدينار الليبي
            $netSalaryInLYD = $finalNetSalary;
            if (($data['currency'] ?? 'LYD') === 'USD') {
                $netSalaryInLYD = $finalNetSalary * $exchangeRate;
            }

            // إعداد البيانات للحفظ
            $logData = [
                'month' => $month,
                'month_name' => Carbon::parse($month)->translatedFormat('F Y'),
                'employee_id' => $employeeId,
                'employee_name' => $data['employee_name'] ?? $employee->name,
                'employee_status' => $employee->is_active ? 'نشط' : 'غير نشط',
                'is_active' => (bool) $employee->is_active,
                'project_id' => $projectId,
                'project_name' => $data['project_name'] ?? ($project->name ?? 'بدون مشروع'),
                'net_salary' => round((float) $finalNetSalary, 2),
                'currency' => $data['currency'] ?? $employee->currency,
                'net_salary_in_lyd' => round((float) $netSalaryInLYD, 2),
                'excluded_from_payroll' => $isExcluded,
                'exchange_rate' => $exchangeRate,
                'request_data' => $request->all(), // حفظ جميع الـ query parameters
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ];

            // حفظ البيانات في الجدول الجديد
            $log = ExternalPayrollLog::create($logData);

            return response()->json([
                'success' => true,
                'message' => 'تم حفظ بيانات المرتب بنجاح',
                'data' => [
                    'log_id' => $log->id,
                    'month' => $log->month,
                    'month_name' => $log->month_name,
                    'employee_id' => $log->employee_id,
                    'employee_name' => $log->employee_name,
                    'project_id' => $log->project_id,
                    'project_name' => $log->project_name,
                    'net_salary' => $log->net_salary,
                    'currency' => $log->currency,
                    'net_salary_in_lyd' => $log->net_salary_in_lyd,
                    'exchange_rate' => $log->exchange_rate,
                    'excluded_from_payroll' => (bool) $log->excluded_from_payroll,
                    'saved_at' => $log->created_at->format('Y-m-d H:i:s')
                ]
            ], 201);

        } catch (\Exception $e) {
            Log::error('External Payroll GET API Error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في معالجة البيانات'
            ], 500);
        }
    }

    /**
     * تسجيل قبض مرتب من سيرفر البصمة الخارجي في جدول صرف المرتبات.
     */
    public function collectByFingerprint(Request $request)
    {
        if (!$this->validateToken($request)) {
            return response()->json([
                'success' => false,
                'error' => 'توكين غير صالح أو مفقود',
            ], 401);
        }

        $payload = $request->all();
        unset($payload['token']);

        $items = [];
        if (isset($payload['events']) && is_array($payload['events'])) {
            $items = array_values($payload['events']);
        } elseif (isset($payload['collections']) && is_array($payload['collections'])) {
            $items = array_values($payload['collections']);
        } else {
            $items = [$payload];
        }

        $stored = [];
        $errors = [];

        foreach ($items as $index => $item) {
            if (!is_array($item)) {
                $errors[] = ['index' => $index, 'error' => 'عنصر غير صالح'];
                continue;
            }

            $result = $this->storeFingerprintCollection($item, $request);
            if ($result['ok']) {
                $stored[] = $result['data'];
            } else {
                $errors[] = [
                    'index' => $index,
                    'employee_id' => $result['employee_id'] ?? null,
                    'error' => $result['message'],
                ];
            }
        }

        return response()->json([
            'success' => $errors === [],
            'stored' => count($stored),
            'failed' => count($errors),
            'collections' => $stored,
            'errors' => $errors,
        ], $stored === [] && $errors !== [] ? 422 : 200);
    }

    private function storeFingerprintCollection(array $item, Request $request): array
    {
        $employeeId = $item['employee_id'] ?? $item['zk_user_id'] ?? $item['user_id'] ?? null;
        $jobNumber = $item['job_number'] ?? null;

        $employee = null;
        if ($employeeId) {
            $employee = Employee::find($employeeId);
        } elseif ($jobNumber) {
            $employee = Employee::where('job_number', $jobNumber)->first();
        }

        if (!$employee) {
            return ['ok' => false, 'message' => 'الموظف غير موجود'];
        }

        $month = $item['month'] ?? $request->input('month');
        if (!$month || !preg_match('/^\d{4}-\d{2}$/', (string) $month)) {
            return ['ok' => false, 'employee_id' => $employee->id, 'message' => 'الشهر مطلوب بصيغة YYYY-MM'];
        }

        $projectId = (int) ($item['project_id'] ?? $request->input('project_id') ?? $employee->project_id);
        if ($projectId <= 0) {
            return ['ok' => false, 'employee_id' => $employee->id, 'message' => 'رقم المشروع مطلوب'];
        }

        $paymentType = $item['payment_type'] ?? 'cash';
        if (!in_array($paymentType, ['cash', 'bank'], true)) {
            return ['ok' => false, 'employee_id' => $employee->id, 'message' => 'نوع الصرف يجب أن يكون cash أو bank'];
        }

        $monthDate = Carbon::parse($month.'-01')->startOfMonth()->format('Y-m-d');
        $approvalId = (int) ($item['payroll_approval_id'] ?? $request->input('payroll_approval_id') ?? 0);

        $snapshotQuery = PayrollEmployeeSnapshot::query()
            ->where('employee_id', $employee->id)
            ->where('month', $monthDate)
            ->where('excluded_from_payroll', false)
            ->whereHas('approval', function ($query) use ($projectId, $approvalId) {
                $query->where('project_id', $projectId)->where('status', 'approved');
                if ($approvalId > 0) {
                    $query->where('id', $approvalId);
                }
            });

        $snapshot = $snapshotQuery->first();
        $approval = $snapshot
            ? PayrollApproval::with('project')->find($snapshot->payroll_approval_id)
            : PayrollApproval::with('project')
                ->where('project_id', $projectId)
                ->where('month', $monthDate)
                ->where('status', 'approved')
                ->when($approvalId > 0, fn ($q) => $q->where('id', $approvalId))
                ->first();

        if (!$approval) {
            return ['ok' => false, 'employee_id' => $employee->id, 'message' => 'لا يوجد موافقة مرتبات لهذا الشهر والمشروع'];
        }

        if (!$snapshot) {
            return ['ok' => false, 'employee_id' => $employee->id, 'message' => 'لا توجد بيانات لهذا الموظف في كشف المرتبات المعتمد'];
        }

        $existingLog = ExternalPayrollLog::where('employee_id', $employee->id)
            ->where('month', $month)
            ->where('project_id', $projectId)
            ->whereNull('refunded_at')
            ->first();

        if ($existingLog) {
            return [
                'ok' => false,
                'employee_id' => $employee->id,
                'message' => 'تم تسجيل قبض هذا الموظف مسبقاً',
            ];
        }

        $actualCurrency = $snapshot->currency === 'LYD' ? 'LYD' : (
            ($approval->has_exchange_rate && $approval->exchange_rate > 0 && $snapshot->net_salary != $snapshot->net_salary_in_lyd)
                ? 'LYD'
                : 'USD'
        );
        $mealLyd = MealAllowanceAmounts::separateLyd($snapshot);
        $netSalaryInLyd = 0;
        $netSalaryInUsd = null;
        $exchangeRate = null;

        if ($actualCurrency === 'LYD') {
            $netSalaryInLyd = $snapshot->net_salary_in_lyd;
            $exchangeRate = $snapshot->currency === 'LYD' ? 1.0 : ($approval->exchange_rate ?? 1.0);
        } else {
            $netSalaryInUsd = $snapshot->net_salary;
            $exchangeRate = 0;
        }

        $device = $item['device_serial'] ?? $item['device_ip'] ?? null;
        $receivedBy = $item['received_by'] ?? $employee->name;
        $notes = $item['notes'] ?? 'تم القبض بالبصمة';
        if ($device) {
            $notes .= ' | جهاز: '.$device;
        }

        $log = ExternalPayrollLog::create([
            'month' => $month,
            'month_name' => Carbon::parse($month.'-01')->translatedFormat('F Y'),
            'employee_id' => $employee->id,
            'employee_name' => $snapshot->employee_name,
            'employee_status' => $employee->is_active ? 'نشط' : 'غير نشط',
            'is_active' => (bool) $employee->is_active,
            'project_id' => $projectId,
            'project_name' => $approval->project->name ?? $snapshot->project_name,
            'net_salary' => $snapshot->net_salary,
            'currency' => $snapshot->currency,
            'net_salary_in_lyd' => $netSalaryInLyd,
            'net_salary_in_usd' => $netSalaryInUsd,
            'meal_allowance_lyd' => $mealLyd,
            'excluded_from_payroll' => false,
            'exchange_rate' => $exchangeRate,
            'payment_type' => $paymentType,
            'received_by' => $receivedBy,
            'notes' => $notes,
            'request_data' => $item,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        try {
            app(AdvanceSettlementService::class)->settleFromSnapshot(
                (int) $employee->id,
                $month,
                $snapshot
            );
        } catch (\Throwable $e) {
            Log::error('Advance settlement after fingerprint payroll collect failed', [
                'employee_id' => $employee->id,
                'month' => $month,
                'error' => $e->getMessage(),
            ]);
        }

        return [
            'ok' => true,
            'data' => [
                'log_id' => $log->id,
                'employee_id' => $employee->id,
                'employee_name' => $log->employee_name,
                'month' => $log->month,
                'project_id' => $log->project_id,
                'net_salary' => (float) $log->net_salary,
                'currency' => $log->currency,
                'meal_allowance_lyd' => (float) $log->meal_allowance_lyd,
                'payment_type' => $log->payment_type,
                'collected_at' => $log->created_at->format('Y-m-d H:i:s'),
            ],
        ];
    }
}
