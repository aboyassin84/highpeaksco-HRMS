<?php

namespace App\Http\Controllers;

use App\Models\PayrollApproval;
use App\Models\PayrollEmployeeSnapshot;
use App\Models\Project;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class PayrollApprovalApiController extends Controller
{
    /**
     * التحقق من التوكن
     */
    private function validateToken(Request $request)
    {
        $receivedToken = trim($request->header('Authorization') ?? trim($request->input('token')));
        $cleanedReceivedToken = preg_replace('/^Bearer\s+/i', '', $receivedToken);
        $validToken = trim(env('FINGERPRINT_DEVICE_TOKEN'));

        if (empty($cleanedReceivedToken) || $cleanedReceivedToken !== $validToken) {
            Log::error('Payroll Approval API Token Mismatch:', [
                'received' => $cleanedReceivedToken,
                'expected' => $validToken,
                'match' => 'no'
            ]);
            return false;
        }

        return true;
    }

    /**
     * استرجاع تفاصيل اعتماد راتب مشروع محدد لشهر معين
     */
    public function getProjectPayrollApproval(Request $request)
    {
        if (!$this->validateToken($request)) {
            return response()->json([
                'success' => false,
                'error' => 'توكين غير صالح أو مفقود',
                'details' => 'الرمز المميز المقدم لا يتطابق مع الرمز المتوقع'
            ], 401);
        }

        $projectId = $request->input('project_id');
        $month = $request->input('month', Carbon::now()->format('Y-m'));

        // تحويل الشهر إلى أول يوم فيه (تنسيق YYYY-MM-01)
        $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');

        if (!$projectId) {
            return response()->json([
                'success' => false,
                'error' => 'رقم المشروع (project_id) مطلوب'
            ], 422);
        }

        try {
            // التحقق من وجود المشروع
            $project = Project::find($projectId);
            if (!$project) {
                return response()->json([
                    'success' => false,
                    'error' => 'المشروع غير موجود'
                ], 404);
            }

            $approvals = PayrollApproval::with('approvedBy')
                ->where('project_id', $projectId)
                ->where('month', $monthDate)
                ->where('status', 'approved')
                ->orderBy('batch_no')
                ->orderBy('id')
                ->get();

            if ($approvals->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'error' => 'لم يتم اعتماد رواتب هذا المشروع لهذا الشهر',
                    'project_id' => $projectId,
                    'month' => $month,
                    'status' => 'not_found'
                ], 404);
            }

            $includeOriginal = $request->boolean('include_original_currencies');
            $batches = $approvals->map(fn ($approval) => $this->formatApprovalPayload($approval, $includeOriginal))->values();
            $approval = $approvals->first();

            $response = [
                'success' => true,
                'message' => 'تم جلب بيانات الاعتماد بنجاح',
                'project' => [
                    'id' => $project->id,
                    'name' => $project->name,
                    'code' => $project->code
                ],
                'batch_count' => $batches->count(),
                'batches' => $batches,
                'approval' => $batches->first(),
                'metadata' => [
                    'generated_at' => now()->format('Y-m-d H:i:s'),
                    'api_version' => '2.1',
                    'data_source' => 'payroll_approvals',
                    'note' => 'قد يوجد أكثر من دفعة لنفس المشروع والشهر. استخدم payroll_approval_id (id) كمفتاح فريد.'
                ]
            ];

            Log::info('Payroll approval retrieved successfully', [
                'project_id' => $projectId,
                'month' => $month,
                'approval_ids' => $approvals->pluck('id')->all()
            ]);

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('Error retrieving payroll approval', [
                'project_id' => $projectId,
                'month' => $month,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء جلب بيانات الاعتماد',
                'details' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * استرجاع قائمة أشهر الاعتماد المتاحة لمشروع محدد
     */
    public function getProjectApprovalMonths(Request $request)
    {
        if (!$this->validateToken($request)) {
            return response()->json([
                'success' => false,
                'error' => 'توكين غير صالح أو مفقود'
            ], 401);
        }

        $projectId = $request->input('project_id');

        if (!$projectId) {
            return response()->json([
                'success' => false,
                'error' => 'رقم المشروع (project_id) مطلوب'
            ], 422);
        }

        try {
            $months = PayrollApproval::where('project_id', $projectId)
                ->where('status', 'approved')
                ->orderBy('month', 'desc')
                ->orderBy('batch_no')
                ->get(['id', 'month', 'approved_at', 'net_salary', 'employee_count', 'batch_no', 'scope']);

            if ($months->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'error' => 'لا توجد شهور معتمدة لهذا المشروع'
                ], 404);
            }

            $formattedMonths = $months->map(function ($approval) {
                return [
                    'id' => $approval->id,
                    'payroll_approval_id' => $approval->id,
                    'month' => Carbon::parse($approval->month)->format('Y-m'),
                    'month_name' => Carbon::parse($approval->month)->translatedFormat('F Y'),
                    'batch_no' => (int) ($approval->batch_no ?? 1),
                    'scope' => $approval->scope ?? 'full',
                    'approved_at' => $approval->approved_at?->format('Y-m-d'),
                    'net_salary' => (float) $approval->net_salary,
                    'employee_count' => $approval->employee_count,
                    'status' => $approval->status
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'تم جلب قائمة الأشهر بنجاح',
                'project_id' => (int) $projectId,
                'total_months' => $months->count(),
                'months' => $formattedMonths,
                'metadata' => [
                    'generated_at' => now()->format('Y-m-d H:i:s'),
                    'api_version' => '2.0'
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error retrieving approval months', [
                'project_id' => $projectId,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء جلب الشهور'
            ], 500);
        }
    }

    /**
     * استرجاع تفاصيل الموظفين من snapshot الاعتماد
     */
    public function getEmployeeDetailsFromApproval(Request $request)
    {
        Log::info('getEmployeeDetailsFromApproval called', $request->all());
        
        if (!$this->validateToken($request)) {
            return response()->json([
                'success' => false,
                'error' => 'توكين غير صالح أو مفقود'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'payroll_approval_id' => 'nullable|integer|exists:payroll_approvals,id',
            'month' => 'required_without:payroll_approval_id|date_format:Y-m',
            'project_id' => 'required_without:payroll_approval_id|exists:projects,id',
            'batch_no' => 'nullable|integer',
            'employee_id' => 'nullable|exists:employees,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'بيانات غير صالحة',
                'errors' => $validator->errors()
            ], 422);
        }

        $employeeId = $request->input('employee_id');

        try {
            $approval = $this->resolveApprovedPayroll($request);
            if ($approval instanceof \Illuminate\Http\JsonResponse) {
                return $approval;
            }

            $month = Carbon::parse($approval->month)->format('Y-m');
            $projectId = $approval->project_id;

            $snapshots = PayrollEmployeeSnapshot::where('payroll_approval_id', $approval->id)
                ->orderBy('employee_name')
                ->get();

            // دالة مساعدة لإضافة EMP-
            $formatEmployeeId = function($id) {
                return 'EMP-' . $id;
            };

            // إذا طلب موظف محدد
            if ($employeeId) {
                $snapshot = $snapshots->where('employee_id', $employeeId)->first();
                
                if (!$snapshot) {
                    return response()->json([
                        'success' => false,
                        'error' => 'لا توجد بيانات لهذا الموظف في هذا الاعتماد'
                    ], 404);
                }

                // جلب بيانات الموظف الإضافية من جدول employees
                $employee = Employee::with(['department'])->find($employeeId);
                
                
                $mealAllowance = (float) ($snapshot->meal_allowance ?? 0);
$mealAmountPerDay = (float) ($snapshot->meal_amount_per_day ?? 0);
$actualAttendanceDaysForMeal = (int) ($snapshot->actual_attendance_days_for_meal ?? 0);
                // جلب الخصومات الملغاة للموظف في هذا الشهر
                $cancelledPenalties = \App\Models\DeletedEmployeePenalty::where('employee_id', $employeeId)
                    ->whereYear('applied_date', Carbon::parse($month)->year)
                    ->whereMonth('applied_date', Carbon::parse($month)->month)
                    ->get();
                
                // تحليل أنواع الخصومات الملغاة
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
                    'message' => 'تم جلب البيانات بنجاح مع تفاصيل الخصومات الملغاة',
                    'approval_info' => [
                        'id' => $approval->id,
                        'payroll_approval_id' => $approval->id,
                        'month' => $month,
                        'month_name' => Carbon::parse($month)->translatedFormat('F Y'),
                        'batch_no' => (int) ($approval->batch_no ?? 1),
                        'scope' => $approval->scope ?? 'full',
                        'project_id' => $projectId,
                        'project_name' => $approval->project->name ?? '',
                        'approved_at' => $approval->approved_at?->format('Y-m-d H:i:s')
                    ],
                    'employee_info' => [
                        'employee_id' => $formatEmployeeId($employee->id),
                        'employee_id_raw' => $employee->id,
                        'employee_name' => $employee->name,
                        'job_number' => $employee->job_number,
                        'id_number' => $employee->id_number,
                        'department' => $employee->department->name ?? '',
                        'hire_date' => $employee->hire_date,
                        'is_active' => (bool) $employee->is_active,
                        'employee_type' => $employee->employee_type,
                        'work_status' => $employee->work_status,
                        'job_title' => $employee->job_title
                    ],
                    'snapshot_data' => [
                        'snapshot_id' => $snapshot->id,
                        'employee_name' => $snapshot->employee_name,
                        'department_name' => $snapshot->department_name,
                        'project_name' => $snapshot->project_name,
                        'is_active' => (bool) $snapshot->is_active,
                        'excluded_from_payroll' => (bool) $snapshot->excluded_from_payroll,
                        'currency' => $snapshot->currency,
                        
                        // ✅ إضافة سعر الصرف بشكل صريح
                        'exchange_rate' => (float) ($snapshot->exchange_rate ?? 1.00),
                        
                        // بيانات الرواتب
                        'salary_summary' => [
    'base_salary' => (float) $snapshot->base_salary,
    'original_base_salary' => (float) $snapshot->original_base_salary,
    'total_allowances' => (float) $snapshot->total_allowances,
    'total_penalties' => (float) $snapshot->total_penalties,
    'total_advances' => (float) $snapshot->total_advances,
    'total_bonuses' => (float) $snapshot->total_bonuses,
    'net_salary' => (float) $snapshot->net_salary,
    'net_salary_in_lyd' => (float) $snapshot->net_salary_in_lyd,
    'meal_allowance' => (float) ($snapshot->meal_allowance ?? 0),
    'meal_allowance_in_lyd' => (float) ($snapshot->meal_allowance_in_lyd ?? 0),
    'meal_separate_lyd' => \App\Support\MealAllowanceAmounts::separateLyd($snapshot),
    'meal_amount_per_day' => (float) ($snapshot->meal_amount_per_day ?? 0),
    'actual_attendance_days_for_meal' => (int) ($snapshot->actual_attendance_days_for_meal ?? 0)
],
                        
                        // بيانات الحضور
                        'attendance_summary' => [
                            'attendance_days' => (int) $snapshot->attendance_days,
                            'absence_days' => (int) $snapshot->absence_days,
                            'last_attendance_date' => $snapshot->last_attendance_date,
                            'hire_date' => $snapshot->hire_date
                        ],
                        
                        // الخصومات الملغاة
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
                    ],
                    'metadata' => [
                        'generated_at' => now()->format('Y-m-d H:i:s'),
                        'api_version' => '2.0',
                        'includes_cancelled_penalties' => true
                    ]
                ]);

            } else {
                // جلب جميع snapshots مع التفاصيل الكاملة
                $employees = $snapshots->map(function ($snapshot) use ($formatEmployeeId, $month) {
                    // جلب بيانات الموظف الأساسية من جدول employees للحصول على معلومات إضافية
                    $employee = Employee::select('id', 'name', 'job_number', 'id_number', 'hire_date', 'is_active', 'employee_type', 'work_status', 'job_title')
                                   ->with(['department'])
                                   ->find($snapshot->employee_id);
                    
                    // جلب الخصومات الملغاة لكل موظف
                    $cancelledPenalties = \App\Models\DeletedEmployeePenalty::where('employee_id', $snapshot->employee_id)
                        ->whereYear('applied_date', Carbon::parse($month)->year)
                        ->whereMonth('applied_date', Carbon::parse($month)->month)
                        ->get();
                    
                    $totalExemptedPenalties = $cancelledPenalties->sum('amount') ?? 0;

                    return [
                        'employee_id' => $formatEmployeeId($snapshot->employee_id),
                        'employee_id_raw' => $snapshot->employee_id,
                        'employee_name' => $snapshot->employee_name,
                        'job_number' => $employee?->job_number,
                        'id_number' => $employee?->id_number,
                        'department_name' => $snapshot->department_name ?? ($employee?->department?->name ?? ''),
                        'job_title' => $employee?->job_title ?? '',
                        'hire_date' => $employee?->hire_date,
                        'is_active' => (bool) $snapshot->is_active,
                        'excluded_from_payroll' => (bool) $snapshot->excluded_from_payroll,
                        'currency' => $snapshot->currency,
                        
                        // ✅ إضافة سعر الصرف بشكل صريح
                        'exchange_rate' => (float) ($snapshot->exchange_rate ?? 1.00),

                        // ملخص الراتب الموسع
                        'salary_summary' => [
    'base_salary' => (float) $snapshot->base_salary,
    'original_base_salary' => (float) $snapshot->original_base_salary,
    'total_allowances' => (float) $snapshot->total_allowances,
    'total_penalties' => (float) $snapshot->total_penalties,
    'total_advances' => (float) $snapshot->total_advances,
    'total_bonuses' => (float) $snapshot->total_bonuses,
    'net_salary' => (float) $snapshot->net_salary,
    'net_salary_in_lyd' => (float) $snapshot->net_salary_in_lyd,
    'meal_allowance' => (float) ($snapshot->meal_allowance ?? 0),
    'meal_allowance_in_lyd' => (float) ($snapshot->meal_allowance_in_lyd ?? 0),
    'meal_separate_lyd' => \App\Support\MealAllowanceAmounts::separateLyd($snapshot),
    'meal_amount_per_day' => (float) ($snapshot->meal_amount_per_day ?? 0),
    'actual_attendance_days_for_meal' => (int) ($snapshot->actual_attendance_days_for_meal ?? 0)
],

                        // بيانات الحضور
                        'attendance_summary' => [
                            'attendance_days' => (int) $snapshot->attendance_days,
                            'absence_days' => (int) $snapshot->absence_days,
                            'last_attendance_date' => $snapshot->last_attendance_date
                        ],

                        // ملخص الخصومات الملغاة
                        'cancelled_penalties_summary' => [
                            'total_amount' => round((float) $totalExemptedPenalties, 2),
                            'count' => $cancelledPenalties->count()
                        ],

                        // التفاصيل الدقيقة للمكافآت والخصومات والسلف والإجازات
                        'additional_details' => [
                            'leave_details' => is_array($snapshot->leave_details) ? $snapshot->leave_details :
                                              (is_string($snapshot->leave_details) ? json_decode($snapshot->leave_details, true) : []),

                            'penalties_details' => is_array($snapshot->penalties_details) ? $snapshot->penalties_details :
                                                  (is_string($snapshot->penalties_details) ? json_decode($snapshot->penalties_details, true) : []),

                            'bonuses_details' => is_array($snapshot->bonuses_details) ? $snapshot->bonuses_details :
                                                (is_string($snapshot->bonuses_details) ? json_decode($snapshot->bonuses_details, true) : []),

                            'allowances_details' => is_array($snapshot->allowances_details) ? $snapshot->allowances_details :
                                                   (is_string($snapshot->allowances_details) ? json_decode($snapshot->allowances_details, true) : []),

                            'advances_details' => is_array($snapshot->advances_details) ? $snapshot->advances_details :
                                                 (is_string($snapshot->advances_details) ? json_decode($snapshot->advances_details, true) : []),

                            'notes' => $snapshot->notes
                        ]
                    ];
                });

                return response()->json([
                    'success' => true,
                    'message' => 'تم جلب البيانات بنجاح مع تضمين الخصومات الملغاة',
                    'approval_id' => $approval->id,
                    'payroll_approval_id' => $approval->id,
                    'month' => $month,
                    'month_name' => Carbon::parse($month)->translatedFormat('F Y'),
                    'batch_no' => (int) ($approval->batch_no ?? 1),
                    'scope' => $approval->scope ?? 'full',
                    'project_id' => $projectId,
                    'project_name' => $approval->project->name ?? '',
                    'total_snapshots' => $snapshots->count(),
                    'active_employees' => $snapshots->where('is_active', true)->count(),
                    'excluded_employees' => $snapshots->where('excluded_from_payroll', true)->count(),
                    'total_net_salary' => (float) $approval->net_salary,
                    'employees' => $employees->values(),
                    'metadata' => [
                        'generated_at' => now()->format('Y-m-d H:i:s'),
                        'api_version' => '2.0',
                        'includes_cancelled_penalties' => true
                    ]
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error retrieving employee details from approval', [
                'project_id' => $projectId,
                'month' => $month,
                'employee_id' => $employeeId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء جلب البيانات',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * API لاسترجاع بيانات الموظف الفردية من الاعتماد
     */
    public function getEmployeePayrollFromApproval($employeeId, Request $request)
    {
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
                'error' => 'يجب تحديد الشهر بصيغة Y-m'
            ], 422);
        }

        $month = $request->input('month');
        $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');

        try {
            // استخراج ID الحقيقي من EMP-72
            $rawEmployeeId = str_replace('EMP-', '', $employeeId);
            
            // التحقق إذا كان الرقم صحيح
            if (!is_numeric($rawEmployeeId)) {
                return response()->json([
                    'success' => false,
                    'error' => 'معرف الموظف غير صحيح. يجب أن يكون بصيغة EMP-رقم'
                ], 422);
            }

            $employee = Employee::with(['project', 'department'])->find($rawEmployeeId);
            
            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'error' => 'الموظف غير موجود'
                ], 404);
            }

            // البحث عن اعتماد للمشروع
            $approval = PayrollApproval::where('project_id', $employee->project_id)
                ->where('month', $monthDate)
                ->where('status', 'approved')
                ->with(['project', 'approvedBy'])
                ->first();

            if (!$approval) {
                return response()->json([
                    'success' => false,
                    'error' => 'لم يتم اعتماد رواتب مشروع هذا الموظف لهذا الشهر',
                    'project_id' => $employee->project_id,
                    'month' => $month
                ], 404);
            }

            // البحث في snapshots
            $snapshot = PayrollEmployeeSnapshot::where('month', $monthDate)
                ->where('employee_id', $rawEmployeeId)
                ->whereHas('approval', function ($query) use ($employee) {
                    $query->where('project_id', $employee->project_id)->where('status', 'approved');
                })
                ->first();

            if (!$snapshot) {
                return response()->json([
                    'success' => false,
                    'error' => 'لا توجد بيانات مفصلة لهذا الموظف في الاعتماد',
                    'approval_id' => $approval->id,
                    'month' => $month
                ], 404);
            }
            
            $mealAllowance = (float) ($snapshot->meal_allowance ?? 0);
$mealAmountPerDay = (float) ($snapshot->meal_amount_per_day ?? 0);
$actualAttendanceDaysForMeal = (int) ($snapshot->actual_attendance_days_for_meal ?? 0);

            // جلب الخصومات الملغاة للموظف في هذا الشهر
            $cancelledPenalties = \App\Models\DeletedEmployeePenalty::where('employee_id', $rawEmployeeId)
                ->whereYear('applied_date', Carbon::parse($month)->year)
                ->whereMonth('applied_date', Carbon::parse($month)->month)
                ->get();
            
            // تحليل أنواع الخصومات الملغاة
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
                'message' => 'تم جلب بيانات المرتب بنجاح مع تفاصيل الخصومات الملغاة',
                'data' => [
                    'month' => $month,
                    'month_name' => Carbon::parse($month)->translatedFormat('F Y'),
                    'approval_id' => $approval->id,
                    'approved_at' => $approval->approved_at?->format('Y-m-d H:i:s'),
                    'approved_by' => $approval->approvedBy?->name,
                    
                    'employee_info' => [
                        'employee_id' => 'EMP-' . $employee->id,
                        'employee_id_raw' => $employee->id,
                        'name' => $employee->name,
                        'job_number' => $employee->job_number,
                        'id_number' => $employee->id_number,
                        'department' => $employee->department->name ?? '',
                        'project' => $employee->project->name ?? '',
                        'hire_date' => $employee->hire_date,
                        'is_active' => (bool) $employee->is_active,
                        'employee_type' => $employee->employee_type,
                        'work_status' => $employee->work_status,
                        'job_title' => $employee->job_title,
                        'base_salary' => (float) $employee->base_salary,
                        'currency' => $employee->currency
                    ],
                    
                    'snapshot_details' => [
                        'snapshot_id' => $snapshot->id,
                        'employee_name' => $snapshot->employee_name,
                        'department_name' => $snapshot->department_name,
                        'project_name' => $snapshot->project_name,
                        'is_active' => (bool) $snapshot->is_active,
                        'excluded_from_payroll' => (bool) $snapshot->excluded_from_payroll,
                        'currency' => $snapshot->currency,
                        
                        // ✅ إضافة سعر الصرف بشكل صريح
                        'exchange_rate' => (float) ($snapshot->exchange_rate ?? 1.00),
                        
                        // بيانات الرواتب من السناك شوت
                        'salary_details' => [
                        'base_salary' => (float) $snapshot->base_salary,
                        'original_base_salary' => (float) $snapshot->original_base_salary,
                        'total_allowances' => (float) $snapshot->total_allowances,
                        'total_penalties' => (float) $snapshot->total_penalties,
                        'total_advances' => (float) $snapshot->total_advances,
                        'total_bonuses' => (float) $snapshot->total_bonuses,
                        'net_salary' => (float) $snapshot->net_salary,
                        'net_salary_in_lyd' => (float) $snapshot->net_salary_in_lyd,
                        'meal_allowance' => $mealAllowance,
                        'meal_allowance_in_lyd' => (float) ($snapshot->meal_allowance_in_lyd ?? 0),
                        'meal_separate_lyd' => \App\Support\MealAllowanceAmounts::separateLyd($snapshot),
                        'meal_amount_per_day' => $mealAmountPerDay,
                        'actual_attendance_days_for_meal' => $actualAttendanceDaysForMeal
                    ],
                        
                        // بيانات الحضور
                        'attendance_details' => [
                            'attendance_days' => (int) $snapshot->attendance_days,
                            'absence_days' => (int) $snapshot->absence_days,
                            'last_attendance_date' => $snapshot->last_attendance_date
                        ],
                        
                        // الخصومات الملغاة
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
                        ],
                        
                        // تفاصيل إضافية
                        'additional_details' => [
                            'leave_details' => is_array($snapshot->leave_details) ? $snapshot->leave_details : 
                                               (is_string($snapshot->leave_details) ? json_decode($snapshot->leave_details, true) : []),
                            'penalties_details' => is_array($snapshot->penalties_details) ? $snapshot->penalties_details : 
                                                   (is_string($snapshot->penalties_details) ? json_decode($snapshot->penalties_details, true) : []),
                            'bonuses_details' => is_array($snapshot->bonuses_details) ? $snapshot->bonuses_details : 
                                                 (is_string($snapshot->bonuses_details) ? json_decode($snapshot->bonuses_details, true) : []),
                            'allowances_details' => is_array($snapshot->allowances_details) ? $snapshot->allowances_details : 
                                                    (is_string($snapshot->allowances_details) ? json_decode($snapshot->allowances_details, true) : []),
                            'advances_details' => is_array($snapshot->advances_details) ? $snapshot->advances_details : 
                                                  (is_string($snapshot->advances_details) ? json_decode($snapshot->advances_details, true) : []),
                            'notes' => $snapshot->notes
                        ]
                    ],
                    
                    'metadata' => [
                        'snapshot_id' => $snapshot->id,
                        'snapshot_created_at' => $snapshot->created_at->format('Y-m-d H:i:s'),
                        'data_source' => 'payroll_employee_snapshots',
                        'generated_at' => now()->format('Y-m-d H:i:s'),
                        'api_version' => '2.0',
                        'includes_cancelled_penalties' => true
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error retrieving employee payroll from approval', [
                'employee_id' => $employeeId,
                'month' => $month,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء جلب البيانات: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API للتحقق من وجود اعتماد
     */
    public function checkApprovalExists(Request $request)
    {
        if (!$this->validateToken($request)) {
            return response()->json([
                'success' => false,
                'error' => 'توكين غير صالح أو مفقود'
            ], 401);
        }

        $projectId = $request->input('project_id');
        $month = $request->input('month');

        if (!$projectId || !$month) {
            return response()->json([
                'success' => false,
                'error' => 'كل من project_id و month مطلوبان'
            ], 422);
        }

        try {
            $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');
            
            $approval = PayrollApproval::where('project_id', $projectId)
                ->where('month', $monthDate)
                ->where('status', 'approved')
                ->first();

            $exists = !is_null($approval);

            return response()->json([
                'success' => true,
                'message' => $exists ? 'تم العثور على اعتماد معتمد' : 'لم يتم العثور على اعتماد',
                'exists' => $exists,
                'project_id' => (int) $projectId,
                'month' => $month,
                'details' => $exists ? [
                    'approval_id' => $approval->id,
                    'approved_at' => $approval->approved_at?->format('Y-m-d H:i:s'),
                    'approved_by' => $approval->approvedBy?->name,
                    'net_salary' => (float) $approval->net_salary,
                    'employee_count' => $approval->employee_count
                ] : null
            ]);

        } catch (\Exception $e) {
            Log::error('Error checking approval existence', [
                'project_id' => $projectId,
                'month' => $month,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء التحقق'
            ], 500);
        }
    }

    /**
     * API للتحقق من صحة البيانات قبل الإرسال (نسخة معدلة تستخدم الاعتماد)
     */
    public function validatePayrollDataFromApproval(Request $request)
    {
        if (!$this->validateToken($request)) {
            return response()->json([
                'success' => false,
                'error' => 'توكين غير صالح أو مفقود'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'month' => 'required|date_format:Y-m',
            'project_id' => 'required|exists:projects,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'بيانات غير صالحة',
                'errors' => $validator->errors()
            ], 422);
        }

        $month = $request->input('month');
        $projectId = $request->input('project_id');
        $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');

        try {
            $approval = PayrollApproval::where('project_id', $projectId)
                ->where('month', $monthDate)
                ->where('status', 'approved')
                ->first();

            $exists = !is_null($approval);

            $sampleData = [];
            if ($exists) {
                // جلب عينة من السجلات المفصلة
                $snapshots = PayrollEmployeeSnapshot::where('month', $monthDate)
                    ->whereHas('approval', function ($query) use ($projectId) {
                        $query->where('project_id', $projectId)->where('status', 'approved');
                    })
                    ->with(['employee'])
                    ->limit(3)
                    ->get();

                $sampleData = $snapshots->map(function ($snapshot) {
                    return [
                        'employee_id' => $snapshot->employee_id,
                        'employee_name' => $snapshot->employee->name ?? 'غير معروف',
                        'net_salary' => (float) $snapshot->net_salary,
                        'currency' => $snapshot->currency,
                        'exchange_rate' => (float) ($snapshot->exchange_rate ?? 1.00),
                        'net_salary_in_lyd' => (float) $snapshot->net_salary_in_lyd,
                        'excluded' => (bool) $snapshot->excluded
                    ];
                })->toArray();
            }

            return response()->json([
                'success' => true,
                'message' => $exists ? 'البيانات جاهزة للإرسال من الاعتماد المعتمد' : 'لم يتم العثور على اعتماد معتمد لهذا المشروع والشهر',
                'validation' => [
                    'token_valid' => true,
                    'month' => $month,
                    'month_valid' => true,
                    'project_specified' => true,
                    'project_exists' => true,
                    'approval_exists' => $exists,
                    'approval_status' => $exists ? $approval->status : 'not_found',
                    'sample_count' => count($sampleData),
                    'sample_data' => $sampleData,
                    'expected_total_employees' => $exists ? $approval->employee_count : 0,
                    'validation_passed' => $exists
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error validating payroll data from approval', [
                'project_id' => $projectId,
                'month' => $month,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'فشل التحقق من البيانات'
            ], 500);
        }
    }

    /**
     * API للتحقق من صحة التوكن فقط
     */
    public function checkToken(Request $request)
    {
        if ($this->validateToken($request)) {
            return response()->json([
                'success' => true,
                'message' => 'التوكن صالح',
                'timestamp' => now()->format('Y-m-d H:i:s'),
                'api_version' => '2.0',
                'data_source' => 'payroll_approvals'
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'التوكن غير صالح'
        ], 401);
    }

    public function showApproval(Request $request)
    {
        if (! $this->validateToken($request)) {
            return response()->json(['success' => false, 'error' => 'توكين غير صالح أو مفقود'], 401);
        }

        $id = (int) $request->input('payroll_approval_id', $request->input('id'));
        if ($id <= 0) {
            return response()->json(['success' => false, 'error' => 'payroll_approval_id مطلوب'], 422);
        }

        $approval = PayrollApproval::with(['project', 'approvedBy'])
            ->where('id', $id)
            ->where('status', 'approved')
            ->first();

        if (! $approval) {
            return response()->json(['success' => false, 'error' => 'الاعتماد غير موجود أو غير معتمد'], 404);
        }

        return response()->json([
            'success' => true,
            'project' => [
                'id' => $approval->project->id ?? $approval->project_id,
                'name' => $approval->project->name ?? '',
                'code' => $approval->project->code ?? null,
            ],
            'approval' => $this->formatApprovalPayload($approval, $request->boolean('include_original_currencies')),
            'metadata' => [
                'generated_at' => now()->format('Y-m-d H:i:s'),
                'api_version' => '2.1',
            ],
        ]);
    }

    private function resolveApprovedPayroll(Request $request)
    {
        if ($request->filled('payroll_approval_id')) {
            $approval = PayrollApproval::with(['project', 'approvedBy'])
                ->where('id', $request->input('payroll_approval_id'))
                ->where('status', 'approved')
                ->first();

            if (! $approval) {
                return response()->json(['success' => false, 'error' => 'الاعتماد غير موجود أو غير معتمد'], 404);
            }

            return $approval;
        }

        $monthDate = Carbon::parse($request->input('month'))->firstOfMonth()->format('Y-m-d');
        $query = PayrollApproval::with(['project', 'approvedBy'])
            ->where('project_id', $request->input('project_id'))
            ->where('month', $monthDate)
            ->where('status', 'approved');

        if ($request->filled('batch_no')) {
            $query->where('batch_no', (int) $request->input('batch_no'));
        }

        $approvals = $query->orderBy('batch_no')->orderBy('id')->get();

        if ($approvals->isEmpty()) {
            return response()->json(['success' => false, 'error' => 'لم يتم اعتماد رواتب هذا المشروع لهذا الشهر'], 404);
        }

        if ($approvals->count() > 1 && ! $request->filled('batch_no')) {
            return response()->json([
                'success' => false,
                'error' => 'يوجد أكثر من دفعة اعتماد لهذا المشروع والشهر. أرسل payroll_approval_id',
                'batches' => $approvals->map(fn ($row) => [
                    'payroll_approval_id' => $row->id,
                    'batch_no' => (int) ($row->batch_no ?? 1),
                    'scope' => $row->scope ?? 'full',
                    'net_salary' => (float) $row->net_salary,
                    'employee_count' => $row->employee_count,
                ])->values(),
            ], 409);
        }

        return $approvals->first();
    }

    private function formatApprovalPayload(PayrollApproval $approval, bool $includeOriginal = false): array
    {
        $payload = [
            'id' => $approval->id,
            'payroll_approval_id' => $approval->id,
            'month' => Carbon::parse($approval->month)->format('Y-m'),
            'month_name' => Carbon::parse($approval->month)->translatedFormat('F Y'),
            'batch_no' => (int) ($approval->batch_no ?? 1),
            'scope' => $approval->scope ?? 'full',
            'status' => $approval->status,
            'approved_at' => $approval->approved_at?->format('Y-m-d H:i:s'),
            'approved_by' => $approval->approvedBy?->name,
            'notes' => $approval->notes,
            'statistics' => [
                'total_employees' => $approval->employee_count,
                'active_employees' => $approval->active_employee_count,
                'inactive_employees' => $approval->inactive_employee_count,
                'excluded_employees' => $approval->excluded_count,
            ],
            'financial_summary_lyd' => [
                'total_base_salary' => (float) $approval->total_base_salary,
                'total_allowances' => (float) $approval->total_allowances,
                'total_penalties' => (float) $approval->total_penalties,
                'total_advances' => (float) $approval->total_advances,
                'total_bonuses' => (float) $approval->total_bonuses,
                'total_meal_allowance' => (float) ($approval->total_meal_allowance ?? 0),
                'net_salary' => (float) $approval->net_salary,
                'currency' => 'LYD',
            ],
            'currency_breakdown_lyd' => $approval->currency_breakdown_lyd,
            'exchange_info' => $approval->has_exchange_rate ? [
                'exchange_rate' => (float) $approval->exchange_rate,
                'has_exchange_rate' => true,
            ] : [
                'has_exchange_rate' => false,
                'exchange_rate' => 1.00,
                'message' => 'لم يتم استخدام سعر صرف للتحويل',
            ],
        ];

        if ($includeOriginal) {
            $payload['original_currency_breakdown'] = $approval->currency_breakdown;
        }

        return $payload;
    }
}