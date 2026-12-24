<?php

namespace App\Http\Controllers;

use App\Models\ExternalPayrollLog;
use App\Models\PayrollApproval;
use App\Models\PayrollEmployeeSnapshot;
use App\Models\Project;
use App\Models\Employee;
use App\Services\AdvanceSettlementService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Support\MealAllowanceAmounts;

class ExternalPayrollController extends Controller
{
    /**
     * عرض لوحة مراقبة صرف المرتبات
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        // جلب المشاريع المسموح بها
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        
        // فلترة المشروع المحدد
        $selectedProject = $request->input('project_id');
        if ($selectedProject && !in_array($selectedProject, $projectIds)) {
            $selectedProject = null;
        }
        
        $selectedMonth = $request->input('month', Carbon::now()->format('Y-m'));
        $monthDate = $selectedMonth ? Carbon::parse($selectedMonth)->firstOfMonth()->format('Y-m-d') : null;
        
        // ============================================
        // 1. جلب الموظفين المعتمدين
        // ============================================
        $approvedQuery = PayrollApproval::query()
            ->with(['project'])
            ->where('status', 'approved')
            ->whereIn('project_id', $projectIds)
            ->when($selectedProject, function ($q) use ($selectedProject) {
                $q->where('project_id', $selectedProject);
            })
            ->when($monthDate, function ($q) use ($monthDate) {
                $q->where('month', $monthDate);
            });

        $approvals = $approvedQuery->get();
        
        // ============================================
        // 2. جلب سجلات الصرف (غير المسترجعة)
        // ============================================
        $paidQuery = ExternalPayrollLog::query()
            ->whereIn('project_id', $projectIds)
            ->whereNull('refunded_at')
            ->when($selectedProject, function ($q) use ($selectedProject) {
                $q->where('project_id', $selectedProject);
            })
            ->when($selectedMonth, function ($q) use ($selectedMonth) {
                $q->where('month', $selectedMonth);
            });

        $paidLogs = $paidQuery->get();
        
        // ============================================
        // 3. جلب سجلات المستردين للخزينة
        // ============================================
        $refundedQuery = ExternalPayrollLog::query()
            ->whereIn('project_id', $projectIds)
            ->whereNotNull('refunded_at')
            ->when($selectedProject, function ($q) use ($selectedProject) {
                $q->where('project_id', $selectedProject);
            })
            ->when($selectedMonth, function ($q) use ($selectedMonth) {
                $q->where('month', $selectedMonth);
            });

        $refundedLogs = $refundedQuery->get();
        
        // ============================================
        // 4. تجميع البيانات
        // ============================================
        $comparisonData = [];
        $paidEmployees = [];
        $pendingEmployees = [];
        $refundedEmployees = [];
        
        // إحصائيات العملات
        $stats = [
            'total_approved' => 0,
            'total_paid' => 0,
            'total_pending' => 0,
            'total_refunded' => 0,
            'total_approved_amount_lyd' => 0,
            'total_approved_amount_usd' => 0,
            'total_paid_amount_lyd' => 0,
            'total_paid_amount_usd' => 0,
            'total_pending_amount_lyd' => 0,
            'total_pending_amount_usd' => 0,
            'total_refunded_amount_lyd' => 0,
            'total_refunded_amount_usd' => 0,
            'total_paid_count_lyd' => 0,
            'total_paid_count_usd' => 0,
            'total_approved_lyd_count' => 0,
            'total_approved_usd_count' => 0,
            // ✅ إضافة keys قديمة للتوافق
            'total_approved_amount' => 0,
            'total_paid_amount' => 0,
            'total_pending_amount' => 0,
            'total_refunded_amount' => 0,
            'total_lyd_paid' => 0,
            'total_usd_paid' => 0,
            'total_lyd_pending' => 0,
            'total_usd_pending' => 0,
        ];
        
        foreach ($approvals as $approval) {
            $snapshots = PayrollEmployeeSnapshot::where('payroll_approval_id', $approval->id)
                ->where('excluded_from_payroll', false)
                ->get();
            
            foreach ($snapshots as $snapshot) {
                $employeeId = $snapshot->employee_id;
                $employee = Employee::select('id', 'name', 'is_active')->find($employeeId);
                $isActive = $employee ? $employee->is_active : false;
                
                $isPaid = $paidLogs->where('employee_id', $employeeId)
                    ->where('month', $approval->month->format('Y-m'))
                    ->first();
                
                $isRefunded = $refundedLogs->where('employee_id', $employeeId)
                    ->where('month', $approval->month->format('Y-m'))
                    ->first();
                
                // ============================================
                // تحديد العملة الفعلية للصرف
                // ============================================
                $actualCurrency = $this->determineActualCurrency($snapshot, $approval);
                $actualAmountInLyd = null;
                $actualAmountInUsd = null;
                
                $mealLyd = MealAllowanceAmounts::separateLyd($snapshot);
                if ($actualCurrency === 'LYD') {
                    $actualAmountInLyd = (float) $snapshot->net_salary_in_lyd;
                } else {
                    $actualAmountInUsd = (float) $snapshot->net_salary;
                }
                $mealInLydTotal = ($snapshot->currency === 'USD') ? $mealLyd : 0;
                
                // ============================================
                // حالة مسترد للخزينة
                // ============================================
                if ($isRefunded) {
                    $refundedData = [
                        'approval_id' => $approval->id,
                        'employee_id' => $employeeId,
                        'employee_name' => $snapshot->employee_name,
                        'department_name' => $snapshot->department_name,
                        'project_id' => $approval->project_id,
                        'project_name' => $approval->project->name ?? $snapshot->project_name,
                        'month' => $approval->month->format('Y-m'),
                        'month_name' => Carbon::parse($approval->month)->translatedFormat('F Y'),
                        'net_salary' => (float) $snapshot->net_salary,
                        'net_salary_in_lyd' => (float) $snapshot->net_salary_in_lyd,
                        'meal_allowance_lyd' => $mealLyd,
                        'currency' => $snapshot->currency,
                        'actual_currency' => $actualCurrency,
                        'is_active' => (bool) $isActive,
                        'refunded_at' => $isRefunded->refunded_at,
                        'refunded_by' => $isRefunded->refunded_by,
                        'notes' => $isRefunded->notes,
                        'exchange_rate' => $isRefunded->exchange_rate,
                    ];
                    $refundedEmployees[] = $refundedData;
                    
                    if ($actualCurrency === 'LYD') {
                        $stats['total_refunded_amount_lyd'] += $actualAmountInLyd + $mealInLydTotal;
                    } else {
                        $stats['total_refunded_amount_usd'] += $actualAmountInUsd;
                        $stats['total_refunded_amount_lyd'] += $mealInLydTotal;
                    }
                    $stats['total_refunded']++;
                    continue;
                }
                
                // ============================================
                // بيانات الموظف
                // ============================================
                $employeeData = [
                    'approval_id' => $approval->id,
                    'employee_id' => $employeeId,
                    'employee_name' => $snapshot->employee_name,
                    'department_name' => $snapshot->department_name,
                    'project_id' => $approval->project_id,
                    'project_name' => $approval->project->name ?? $snapshot->project_name,
                    'month' => $approval->month->format('Y-m'),
                    'month_name' => Carbon::parse($approval->month)->translatedFormat('F Y'),
                    'net_salary' => (float) $snapshot->net_salary,
                    'net_salary_in_lyd' => (float) $snapshot->net_salary_in_lyd,
                    'meal_allowance_lyd' => $mealLyd,
                    'currency' => $snapshot->currency,
                    'actual_currency' => $actualCurrency,
                    'actual_amount_lyd' => $actualAmountInLyd,
                    'actual_amount_usd' => $actualAmountInUsd,
                    'excluded' => (bool) $snapshot->excluded_from_payroll,
                    'is_active' => (bool) $isActive,
                    'is_paid' => !empty($isPaid),
                    'paid_at' => $isPaid ? $isPaid->created_at : null,
                    'paid_net_salary' => $isPaid ? (float) ($isPaid->net_salary_in_lyd ?? $isPaid->net_salary_in_usd ?? 0) : 0,
                    'paid_currency' => $isPaid ? $isPaid->currency : null,
                    'payment_type' => $isPaid ? $isPaid->payment_type : null,
                    'received_by' => $isPaid ? $isPaid->received_by : null,
                    'exchange_rate' => $isPaid ? $isPaid->exchange_rate : null,
                    'status' => !empty($isPaid) ? 'paid' : 'pending'
                ];
                
                $comparisonData[] = $employeeData;
                
                // ============================================
                // تحديث الإحصائيات
                // ============================================
                if (!empty($isPaid)) {
                    $paidEmployees[] = $employeeData;
                    $stats['total_paid']++;
                    
                    if ($actualCurrency === 'LYD') {
                        $stats['total_paid_amount_lyd'] += $actualAmountInLyd + $mealInLydTotal;
                        $stats['total_paid_count_lyd']++;
                    } else {
                        $stats['total_paid_amount_usd'] += $actualAmountInUsd;
                        $stats['total_paid_amount_lyd'] += $mealInLydTotal;
                        $stats['total_paid_count_usd']++;
                    }
                } else {
                    $pendingEmployees[] = $employeeData;
                    $stats['total_pending']++;
                    
                    if ($actualCurrency === 'LYD') {
                        $stats['total_pending_amount_lyd'] += $actualAmountInLyd + $mealInLydTotal;
                    } else {
                        $stats['total_pending_amount_usd'] += $actualAmountInUsd;
                        $stats['total_pending_amount_lyd'] += $mealInLydTotal;
                    }
                }
                
                $stats['total_approved']++;
                if ($actualCurrency === 'LYD') {
                    $stats['total_approved_amount_lyd'] += $actualAmountInLyd + $mealInLydTotal;
                    $stats['total_approved_lyd_count']++;
                } else {
                    $stats['total_approved_amount_usd'] += $actualAmountInUsd;
                    $stats['total_approved_amount_lyd'] += $mealInLydTotal;
                    $stats['total_approved_usd_count']++;
                }
            }
        }
        
        // ============================================
        // ✅ حساب القيم القديمة للتوافق مع الـ Blade
        // ============================================
        $stats['total_approved_amount'] = $stats['total_approved_amount_lyd'];
        $stats['total_paid_amount'] = $stats['total_paid_amount_lyd'];
        $stats['total_pending_amount'] = $stats['total_pending_amount_lyd'];
        $stats['total_refunded_amount'] = $stats['total_refunded_amount_lyd'];
        $stats['total_lyd_paid'] = $stats['total_paid_amount_lyd'];
        $stats['total_usd_paid'] = $stats['total_paid_amount_usd'];
        $stats['total_lyd_pending'] = $stats['total_pending_amount_lyd'];
        $stats['total_usd_pending'] = $stats['total_pending_amount_usd'];
        
        // ============================================
        // حساب النسبة المئوية
        // ============================================
        $totalApprovedLyd = $stats['total_approved_amount_lyd'];
        $totalPaidLyd = $stats['total_paid_amount_lyd'];
        $percentage = $totalApprovedLyd > 0 ? ($totalPaidLyd / $totalApprovedLyd) * 100 : 0;
        
        // ============================================
        // جلب الأشهر المتاحة
        // ============================================
        $availableMonths = PayrollApproval::select('month')
            ->where('status', 'approved')
            ->whereIn('project_id', $projectIds)
            ->distinct()
            ->orderBy('month', 'desc')
            ->get()
            ->map(function($item) {
                return [
                    'value' => $item->month->format('Y-m'),
                    'name' => Carbon::parse($item->month)->translatedFormat('F Y')
                ];
            });
        
        return view('external-payroll.index', compact(
            'comparisonData',
            'paidEmployees',
            'pendingEmployees',
            'refundedEmployees',
            'projects', 
            'stats',
            'selectedProject',
            'selectedMonth',
            'availableMonths',
            'percentage'
        ));
    }
    
    /**
     * تحديد العملة الفعلية للصرف
     * 
     * @param PayrollEmployeeSnapshot $snapshot
     * @param PayrollApproval $approval
     * @return string 'LYD' أو 'USD'
     */
    private function determineActualCurrency($snapshot, $approval): string
    {
        // إذا كان الموظف بالدينار -> صرف بالدينار
        if ($snapshot->currency === 'LYD') {
            return 'LYD';
        }
        
        // الموظف بالدولار -> نتحقق من سعر الصرف
        $hasExchangeRate = $approval->has_exchange_rate && $approval->exchange_rate > 0;
        $isConverted = $snapshot->net_salary != $snapshot->net_salary_in_lyd;
        
        if ($hasExchangeRate && $isConverted) {
            // تم التحويل -> صرف بالدينار
            return 'LYD';
        }
        
        // لم يتحول -> صرف بالدولار
        return 'USD';
    }
    
    /**
     * تسجيل صرف مرتب موظف مع تسجيل اسم المستلم
     */
    public function markAsPaid(Request $request)
    {
        try {
            $request->validate([
                'employee_id' => 'required|integer',
                'month' => 'required|string|date_format:Y-m',
                'project_id' => 'required|integer',
                'payment_type' => 'required|in:cash,bank',
                'received_by' => 'nullable|string|max:255',
                'notes' => 'nullable|string'
            ]);

            $monthDate = Carbon::parse($request->month . '-01')->startOfMonth()->format('Y-m-d');
            
            // ============================================
            // جلب Payroll Approval
            // ============================================
            [$approval, $snapshot] = $this->findApprovedSnapshot(
                (int) $request->project_id,
                $monthDate,
                (int) $request->employee_id,
                true
            );

            if (!$approval) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يوجد موافقة مرتبات لهذا الشهر والمشروع'
                ], 404);
            }

            if (!$snapshot) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد بيانات لهذا الموظف في كشف المرتبات'
                ], 404);
            }

            // ============================================
            // جلب الموظف للتحقق من النشاط
            // ============================================
            $employee = Employee::find($request->employee_id);
            
            // ============================================
            // التحقق من عدم الصرف المسبق
            // ============================================
            $existingLog = ExternalPayrollLog::where('employee_id', $request->employee_id)
                ->where('month', $request->month)
                ->where('project_id', $request->project_id)
                ->first();

            if ($existingLog) {
                return response()->json([
                    'success' => false,
                    'message' => 'تم صرف راتب هذا الموظف مسبقاً'
                ], 400);
            }

            // ============================================
            // تحديد العملة الفعلية وقيم الصرف
            // ============================================
            $actualCurrency = $this->determineActualCurrency($snapshot, $approval);
            $mealLyd = MealAllowanceAmounts::separateLyd($snapshot);
            
            $netSalaryInLyd = 0;
            $netSalaryInUsd = null;
            $exchangeRate = null;

            if ($actualCurrency === 'LYD') {
                $netSalaryInLyd = $snapshot->net_salary_in_lyd;
                if ($snapshot->currency === 'LYD') {
                    $exchangeRate = 1.0;
                } else {
                    $exchangeRate = $approval->exchange_rate ?? 1.0;
                }
            } else {
                $netSalaryInUsd = $snapshot->net_salary;
                $exchangeRate = 0;
            }

            // ============================================
            // بناء الملاحظة
            // ============================================
            $notes = $request->notes;
            if ($request->received_by) {
                $notes = ($notes ? $notes . ' | ' : '') . "تم الصرف يدوياً وتم الاستلام عن طريق: " . $request->received_by;
            }

            // ============================================
            // تسجيل الصرف
            // ============================================
            ExternalPayrollLog::create([
                'month' => $request->month,
                'month_name' => Carbon::parse($request->month . '-01')->translatedFormat('F Y'),
                'employee_id' => $request->employee_id,
                'employee_name' => $snapshot->employee_name,
                'employee_status' => $employee ? ($employee->is_active ? 'نشط' : 'غير نشط') : 'غير معروف',
                'is_active' => $employee ? $employee->is_active : false,
                'project_id' => $request->project_id,
                'project_name' => $approval->project->name ?? $snapshot->project_name,
                'net_salary' => $snapshot->net_salary,
                'currency' => $snapshot->currency,
                'net_salary_in_lyd' => $netSalaryInLyd,
                'net_salary_in_usd' => $netSalaryInUsd,
                'meal_allowance_lyd' => $mealLyd,
                'excluded_from_payroll' => false,
                'exchange_rate' => $exchangeRate,
                'payment_type' => $request->payment_type,
                'received_by' => $request->received_by,
                'notes' => $notes,
                'request_data' => json_encode($request->all()),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_by' => auth()->id(),
                'created_at' => now()
            ]);

            try {
                app(AdvanceSettlementService::class)->settleFromSnapshot(
                    (int) $request->employee_id,
                    $request->month,
                    $snapshot
                );
            } catch (\Throwable $e) {
                Log::error('Advance settlement after payroll payment failed', [
                    'employee_id' => $request->employee_id,
                    'month' => $request->month,
                    'error' => $e->getMessage(),
                ]);
            }

            // ============================================
            // تسجيل Log للمتابعة
            // ============================================
            Log::info('Payroll payment recorded', [
                'employee_id' => $request->employee_id,
                'employee_name' => $snapshot->employee_name,
                'actual_currency' => $actualCurrency,
                'net_salary_in_lyd' => $netSalaryInLyd,
                'net_salary_in_usd' => $netSalaryInUsd,
                'exchange_rate' => $exchangeRate,
                'payment_type' => $request->payment_type,
                'received_by' => $request->received_by
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل صرف الراتب بنجاح'
            ]);

        } catch (\Throwable $e) {
            Log::error('Error in markAsPaid: ' . $e->getMessage(), [
                'employee_id' => $request->employee_id ?? null,
                'month' => $request->month ?? null,
                'project_id' => $request->project_id ?? null,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تسجيل الصرف: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * استرجاع موظف من قيد الانتظار إلى الخزينة
     */
    public function refundToTreasury(Request $request)
    {
        try {
            $request->validate([
                'employee_id' => 'required|integer',
                'month' => 'required|string|date_format:Y-m',
                'project_id' => 'required|integer',
                'refund_reason' => 'nullable|string'
            ]);

            // ============================================
            // البحث عن سجل الصرف
            // ============================================
            $payrollLog = ExternalPayrollLog::where('employee_id', $request->employee_id)
                ->where('month', $request->month)
                ->where('project_id', $request->project_id)
                ->first();

            // ============================================
            // إذا لم يوجد سجل -> إنشاء سجل جديد
            // ============================================
            if (!$payrollLog) {
                $monthDate = Carbon::parse($request->month . '-01')->startOfMonth()->format('Y-m-d');
                [$approval, $snapshot] = $this->findApprovedSnapshot(
                    (int) $request->project_id,
                    $monthDate,
                    (int) $request->employee_id,
                    false
                );

                if (!$approval) {
                    return response()->json([
                        'success' => false,
                        'message' => 'لا يوجد موافقة مرتبات لهذا الشهر والمشروع'
                    ], 404);
                }

                if (!$snapshot) {
                    return response()->json([
                        'success' => false,
                        'message' => 'لا توجد بيانات لهذا الموظف في كشف المرتبات'
                    ], 404);
                }

                $employee = Employee::find($request->employee_id);
                
                // ============================================
                // تحديد العملة الفعلية
                // ============================================
                $actualCurrency = $this->determineActualCurrency($snapshot, $approval);
                $mealLyd = MealAllowanceAmounts::separateLyd($snapshot);
                
                $netSalaryInLyd = 0;
                $netSalaryInUsd = null;
                $exchangeRate = null;

                if ($actualCurrency === 'LYD') {
                    $netSalaryInLyd = $snapshot->net_salary_in_lyd;
                    $exchangeRate = ($snapshot->currency === 'LYD') ? 1.0 : ($approval->exchange_rate ?? 1.0);
                } else {
                    $netSalaryInUsd = $snapshot->net_salary;
                    $exchangeRate = 0;
                }

                // ============================================
                // إنشاء سجل الاسترجاع
                // ============================================
                $payrollLog = ExternalPayrollLog::create([
                    'month' => $request->month,
                    'month_name' => Carbon::parse($request->month . '-01')->translatedFormat('F Y'),
                    'employee_id' => $request->employee_id,
                    'employee_name' => $snapshot->employee_name,
                    'employee_status' => $employee ? ($employee->is_active ? 'نشط' : 'غير نشط') : 'غير معروف',
                    'is_active' => $employee ? $employee->is_active : false,
                    'project_id' => $request->project_id,
                    'project_name' => $approval->project->name ?? $snapshot->project_name,
                    'net_salary' => $snapshot->net_salary,
                    'currency' => $snapshot->currency,
                    'net_salary_in_lyd' => $netSalaryInLyd,
                    'net_salary_in_usd' => $netSalaryInUsd,
                    'meal_allowance_lyd' => $mealLyd,
                    'excluded_from_payroll' => false,
                    'exchange_rate' => $exchangeRate,
                    'refunded_at' => now(),
                    'refunded_by' => auth()->user()->name,
                    'notes' => $request->refund_reason ?: 'تم استرجاع الموظف للخزينة',
                ]);

                Log::info('Employee refunded to treasury (new record)', [
                    'employee_id' => $request->employee_id,
                    'month' => $request->month,
                    'actual_currency' => $actualCurrency
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'تم استرجاع الموظف للخزينة بنجاح'
                ]);
            }

            // ============================================
            // منع الاسترجاع المكرر
            // ============================================
            if ($payrollLog->refunded_at) {
                return response()->json([
                    'success' => false,
                    'message' => 'تم استرجاع هذا الموظف للخزينة مسبقاً'
                ], 400);
            }

            // ============================================
            // تحديث السجل بالاسترجاع
            // ============================================
            $payrollLog->update([
                'refunded_at' => now(),
                'refunded_by' => auth()->user()->name,
                'notes' => $request->refund_reason ?: ($payrollLog->notes ? $payrollLog->notes . ' | تم استرجاع للخزينة' : 'تم استرجاع الموظف للخزينة'),
            ]);

            app(AdvanceSettlementService::class)->reverse(
                (int) $request->employee_id,
                $request->month
            );

            Log::info('Employee refunded to treasury (existing record)', [
                'employee_id' => $request->employee_id,
                'month' => $request->month,
                'log_id' => $payrollLog->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم استرجاع الموظف للخزينة بنجاح'
            ]);

        } catch (\Exception $e) {
            Log::error('Error in refundToTreasury: ' . $e->getMessage(), [
                'employee_id' => $request->employee_id ?? null,
                'month' => $request->month ?? null,
                'project_id' => $request->project_id ?? null,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الاسترجاع: ' . $e->getMessage()
            ], 500);
        }
    }

    private function findApprovedSnapshot(int $projectId, string $monthDate, int $employeeId, bool $payableOnly): array
    {
        $snapshotQuery = PayrollEmployeeSnapshot::query()
            ->where('employee_id', $employeeId)
            ->where('month', $monthDate)
            ->whereHas('approval', function ($query) use ($projectId) {
                $query->where('project_id', $projectId)->where('status', 'approved');
            });

        if ($payableOnly) {
            $snapshotQuery->where('excluded_from_payroll', false);
        }

        $snapshot = $snapshotQuery->first();
        if ($snapshot) {
            return [PayrollApproval::with('project')->find($snapshot->payroll_approval_id), $snapshot];
        }

        $approval = PayrollApproval::with('project')
            ->where('project_id', $projectId)
            ->where('month', $monthDate)
            ->where('status', 'approved')
            ->first();

        return [$approval, null];
    }
}