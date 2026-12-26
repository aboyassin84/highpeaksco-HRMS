<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeContract;
use App\Models\Memo;
use App\Models\Project;
use App\Models\Department;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MemoController extends Controller
{
    /**
     * عرض صفحة إنشاء مذكرة جديدة
     */
    public function create()
    {
        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();

        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        $memoTypes = $this->getMemoTypes();

        return view('memos.create', compact('projects', 'memoTypes'));
    }

    /**
     * الحصول على موظفي مشروع معين مع بياناتهم
     */
    public function getEmployeesByProject(Request $request)
    {
        $projectId = (int) $request->project_id;
        $projectIds = Auth::user()->accessibleProjectIds();
        if ($projectId && !in_array($projectId, $projectIds, true)) {
            return response()->json(['success' => false, 'employees' => []], 403);
        }

        $onlyInactive = $request->has('only_inactive') && $request->only_inactive == 'true';

        $query = Employee::with(['department', 'project', 'shift'])
            ->whereIn('project_id', $projectIds);

        // ===== فلترة حسب حالة الموظف =====
        if ($onlyInactive) {
            $query->where('is_active', false);
        } else {
            $query->where('is_active', true);
            if ($projectId) {
                $query->where('project_id', $projectId);
            }
        }

        $employees = $query->get()
            ->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'employee_code' => $employee->employee_code ?? '',
                    'job_title' => $employee->job_title,
                    'department' => $employee->department->name ?? '-',
                    'department_id' => $employee->department_id,
                    'employee_type' => $employee->employee_type,
                    'project_id' => $employee->project_id,
                    'project_name' => $employee->project->name ?? '-',
                    'base_salary' => $employee->base_salary,
                    'currency' => $employee->currency,
                    'is_active' => (bool) $employee->is_active,
                    'shift_id' => $employee->shift_id,
                    'shift_name' => $employee->shift ? $employee->shift->name : null,
                    'shift_time' => $employee->shift ? $employee->shift->start_time . ' - ' . $employee->shift->end_time : null,
                    'shift_hours' => $employee->shift ? $employee->shift->hours : 8, // ✅ إضافة عدد ساعات الشيفت
                ];
            });

        return response()->json(['success' => true, 'employees' => $employees]);
    }

    /**
     * الحصول على جميع المشاريع
     */
    public function getProjects()
    {
        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();
        $projects = Project::whereIn('id', $projectIds)->select('id', 'name')->orderBy('name')->get();
        
        return response()->json(['success' => true, 'projects' => $projects]);
    }

    /**
     * الحصول على جميع الأقسام
     */
    public function getDepartments()
    {
        $departments = Department::select('id', 'name')->orderBy('name')->get();
        return response()->json(['success' => true, 'departments' => $departments]);
    }

    /**
     * الحصول على جميع الشيفتات
     */
    public function getShifts()
    {
        $shifts = Shift::select('id', 'name', 'start_time', 'end_time', 'hours')
            ->orderBy('start_time')
            ->get()
            ->map(function ($shift) {
                return [
                    'id' => $shift->id,
                    'name' => $shift->name,
                    'start_time' => $shift->start_time,
                    'end_time' => $shift->end_time,
                    'hours' => $shift->hours ?? 8,
                    'display_name' => $shift->name . ' (' . $shift->start_time . ' - ' . $shift->end_time . ')',
                ];
            });
        
        return response()->json(['success' => true, 'shifts' => $shifts]);
    }

    /**
     * الحصول على قالب النموذج حسب النوع
     */
    public function getMemoTemplate(Request $request)
    {
        $type = $request->memo_type;
        $employeeId = $request->employee_id;

        $template = $this->getTemplateByType($type, $employeeId);
        
        // ✅ إضافة الرقم الوظيفي واسم الموظف إذا وجد
        if ($employeeId) {
            $employee = Employee::find($employeeId);
            if ($employee) {
                $template['employee_code'] = $employee->employee_code ?? '';
                $template['employee_name'] = $employee->name ?? '';
            }
        }

        return response()->json(['success' => true, 'template' => $template]);
    }

    /**
     * تخزين مذكرة جديدة
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'انتهت صلاحية الجلسة. حدّث الصفحة ثم سجّل الدخول وأعد الحفظ.'
            ], 401);
        }

        $this->unpackMemoBundle($request);

        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,id',
            'project_id' => 'required|exists:projects,id',
            'memo_type' => 'required|in:' . implode(',', array_keys($this->getMemoTypes())),
            'title' => 'required|string|max:255',
            'data' => 'required|array',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $employee = Employee::find($request->employee_id);

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ الموظف غير موجود'
            ], 400);
        }

        if (!Auth::user()->canAccessProject($request->project_id)
            || ($employee->project_id && !Auth::user()->canAccessProject($employee->project_id))) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ غير مصرح لك بهذا المشروع'
            ], 403);
        }

        $data = $request->data;

        // ===== تحقق خاص لزيادة الراتب =====
        if ($request->memo_type === 'salary_increase') {
            $currentSalary = $employee->base_salary ?? 0;
            $requestedSalary = $data['requested_salary'] ?? 0;
            
            if ($requestedSalary <= $currentSalary) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الراتب المطلوب (' . number_format($requestedSalary, 2) . ' د.ل) يجب أن يكون أكبر من الراتب الحالي (' . number_format($currentSalary, 2) . ' د.ل)'
                ], 400);
            }
            
            $increasePercentage = (($requestedSalary - $currentSalary) / $currentSalary) * 100;
            $data['increase_percentage'] = round($increasePercentage, 2);
            $data['current_salary'] = $currentSalary;
        }

        // ===== تحقق خاص للخصم =====
        if ($request->memo_type === 'deduction') {
            $deduction_type = $data['deduction_type'] ?? 'amount';
            $salary = $employee->base_salary ?? 0;
            $amount = $data['amount'] ?? 0;
            $deductionValue = 0;
            $percentage = 0;
            
            if ($deduction_type === 'amount' || $deduction_type === 'salary_deduction') {
                $amount = $data['amount'] ?? 0;
                $deductionValue = $amount;
                if ($salary > 0 && $amount > 0) {
                    $percentage = ($amount / $salary) * 100;
                }
            } elseif ($deduction_type === 'half_day') {
                $deductionValue = $salary / 30 / 2;
                $amount = $deductionValue;
                if ($salary > 0 && $deductionValue > 0) {
                    $percentage = ($deductionValue / $salary) * 100;
                }
            } elseif ($deduction_type === 'one_day') {
                $deductionValue = $salary / 30;
                $amount = $deductionValue;
                if ($salary > 0 && $deductionValue > 0) {
                    $percentage = ($deductionValue / $salary) * 100;
                }
            } elseif ($deduction_type === 'two_days') {
                $deductionValue = ($salary / 30) * 2;
                $amount = $deductionValue;
                if ($salary > 0 && $deductionValue > 0) {
                    $percentage = ($deductionValue / $salary) * 100;
                }
            } elseif ($deduction_type === 'three_days') {
                $deductionValue = ($salary / 30) * 3;
                $amount = $deductionValue;
                if ($salary > 0 && $deductionValue > 0) {
                    $percentage = ($deductionValue / $salary) * 100;
                }
            }
            
            $data['deduction_value'] = round($deductionValue, 2);
            $data['amount'] = round($amount, 2);
            $data['percentage'] = round($percentage, 2);
            $data['currency'] = $employee->currency ?? 'LYD';
            
            unset($data['recurring_months']);
            unset($data['is_recurring']);
            
            if ($deductionValue >= $salary && $salary > 0) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ قيمة الخصم (' . number_format($deductionValue, 2) . ' د.ل) يجب أن تكون أقل من الراتب (' . number_format($salary, 2) . ' د.ل)'
                ], 400);
            }
            
            $request->merge(['data' => $data]);
        }

        // ===== تحقق خاص للإجازات السنوية =====
        if ($request->memo_type === 'leave') {
            $hasActiveContract = EmployeeContract::where('employee_id', $request->employee_id)
                ->where('is_active', true)
                ->where('end_date', '>=', now())
                ->exists();

            if (!$hasActiveContract) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الموظف يجب أن يكون لديه عقد عمل ساري لطلب إجازة سنوية'
                ], 400);
            }
            
            unset($data['remaining_balance']);
            unset($data['temporary_replacement']);
            unset($data['replacement_position']);
            unset($data['work_handover']);
            unset($data['emergency_contact']);
        }

        // ===== تحقق خاص للتحويل =====
        if ($request->memo_type === 'transfer') {
            $transfer_type = $data['transfer_type'] ?? 'department';
            
            if ($transfer_type === 'department') {
                $data = [
                    'transfer_type' => 'department',
                    'from_department_id' => $employee->department_id,
                    'to_department_id' => $data['to_department_id'] ?? null,
                    'from_department_name' => $employee->department->name ?? '-',
                    'to_department_name' => $data['to_department_name'] ?? null,
                    'transfer_reason' => $data['transfer_reason'] ?? '',
                    'effective_date' => $data['effective_date'] ?? now()->addDays(15)->format('Y-m-d'),
                ];
            } elseif ($transfer_type === 'project') {
                $data = [
                    'transfer_type' => 'project',
                    'from_project_id' => $employee->project_id,
                    'to_project_id' => $data['to_project_id'] ?? null,
                    'from_project_name' => $employee->project->name ?? '-',
                    'to_project_name' => $data['to_project_name'] ?? null,
                    'transfer_reason' => $data['transfer_reason'] ?? '',
                    'effective_date' => $data['effective_date'] ?? now()->addDays(15)->format('Y-m-d'),
                ];
            }
        }

        // ===== تحقق خاص للمكافأة =====
        if ($request->memo_type === 'bonus') {
            unset($data['recommended_by']);
            unset($data['additional_notes']);
            $data['currency'] = $employee->currency ?? 'LYD';
        }

        // ===== تحقق خاص لإنهاء الخدمة =====
        if ($request->memo_type === 'termination') {
            $data = [
                'termination_type' => $data['termination_type'] ?? 'resignation',
                'last_working_date' => $data['last_working_date'] ?? now()->format('Y-m-d'),
                'termination_reason' => $data['termination_reason'] ?? '',
            ];
        }

        // ===== تحقق خاص للعودة للعمل =====
        if ($request->memo_type === 'return_to_work') {
            // التحقق من أن الموظف غير نشط حالياً (هذا مطلوب للعودة للعمل)
            if ($employee->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الموظف لا يزال نشطاً، لا يمكن طلب العودة للعمل'
                ], 400);
            }
            
            // ✅ التحقق من صحة الراتب الجديد
            $oldSalary = $employee->base_salary ?? 0;
            $newSalary = $data['new_salary'] ?? 0;
            
            if ($newSalary <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الراتب الجديد يجب أن يكون أكبر من صفر'
                ], 400);
            }
            
            if ($newSalary < $oldSalary) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الراتب الجديد (' . number_format($newSalary, 2) . ' د.ل) لا يمكن أن يكون أقل من الراتب القديم (' . number_format($oldSalary, 2) . ' د.ل)'
                ], 400);
            }
            
            $data = [
                'return_date' => $data['return_date'] ?? now()->format('Y-m-d'),
                'return_reason' => $data['return_reason'] ?? '',
                'previous_status' => 'inactive',
                'requested_by' => Auth::user()->name ?? 'System',
                'old_salary' => $oldSalary,
                'new_salary' => $newSalary,
                'salary_increase_percentage' => $oldSalary > 0 ? round((($newSalary - $oldSalary) / $oldSalary) * 100, 2) : 0,
                'currency' => $employee->currency ?? 'LYD',
                'last_project_name' => $employee->project->name ?? '-',
                'last_project_id' => $employee->project_id,
            ];
        }

        // ===== تحقق خاص لتغيير الشيفت =====
        if ($request->memo_type === 'change_shift') {
            // التحقق من أن الموظف نشط
            if (!$employee->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الموظف غير نشط، لا يمكن طلب تغيير الشيفت'
                ], 400);
            }
            
            // ✅ تحقق من وجود new_shift
            if (!isset($data['new_shift']) || empty($data['new_shift'])) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الرجاء تحديد الشيفت الجديد'
                ], 400);
            }
            
            $newShiftId = $data['new_shift'];
            
            // ✅ جلب الشيفت الحالي للموظف
            $currentShiftId = $employee->shift_id;
            $currentShift = $employee->shift;
            
            if (!$currentShift) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الموظف ليس لديه شيفت محدد حالياً'
                ], 400);
            }
            
            // ✅ التحقق من أن الشيفت مختلف
            if ($currentShiftId == $newShiftId) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الشيفت الجديد يجب أن يكون مختلفاً عن الشيفت الحالي'
                ], 400);
            }
            
            // جلب بيانات الشيفت الجديد
            $newShift = Shift::find($newShiftId);
            
            if (!$newShift) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الشيفت المحدد غير موجود'
                ], 400);
            }
            
            $shiftReason = $data['shift_reason'] ?? '';
            
            if (empty($shiftReason)) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الرجاء كتابة سبب تغيير الشيفت'
                ], 400);
            }
            
            $data = [
                'current_shift_id' => $currentShiftId,
                'current_shift_name' => $currentShift->name,
                'current_shift_time' => $currentShift->start_time . ' - ' . $currentShift->end_time,
                'new_shift_id' => $newShiftId,
                'new_shift_name' => $newShift->name,
                'new_shift_time' => $newShift->start_time . ' - ' . $newShift->end_time,
                'shift_reason' => $shiftReason,
                'effective_date' => $data['effective_date'] ?? now()->addDays(7)->format('Y-m-d'),
                'currency' => $employee->currency ?? 'LYD',
            ];
        }

        // ===== تحقق خاص للإضافة (أيام/ساعات) =====
        if ($request->memo_type === 'overtime') {
            // التحقق من أن الموظف نشط
            if (!$employee->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الموظف غير نشط، لا يمكن طلب إضافة أيام أو ساعات'
                ], 400);
            }
            
            $overtime_type = $data['overtime_type'] ?? 'days';
            $salary = $employee->base_salary ?? 0;
            $daily_rate = $salary > 0 ? $salary / 30 : 0;
            
            // ✅ جلب عدد ساعات الشيفت من الموظف
            $shiftHours = 8; // القيمة الافتراضية
            if ($employee->shift) {
                $shiftHours = $employee->shift->hours ?? 8;
            }
            
            // ✅ حساب قيمة الساعة بناءً على عدد ساعات الشيفت
            $hourly_rate = $daily_rate > 0 ? $daily_rate / $shiftHours : 0;
            
            if ($overtime_type === 'days') {
                $days = (float) ($data['days'] ?? 0);
                if ($days <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => '⚠️ عدد الأيام الإضافية يجب أن يكون أكبر من صفر'
                    ], 400);
                }
                if ($days > 30) {
                    return response()->json([
                        'success' => false,
                        'message' => '⚠️ الحد الأقصى للأيام الإضافية هو 30 يوم'
                    ], 400);
                }
                $total_amount = $daily_rate * $days;
                $data['total_amount'] = round($total_amount, 2);
                $data['days'] = $days;
                $data['hours'] = null;
                $data['overtime_type'] = 'days';
                $data['currency'] = $employee->currency ?? 'LYD';
                $data['daily_rate'] = round($daily_rate, 2);
                $data['hourly_rate'] = round($hourly_rate, 2);
                $data['shift_hours'] = $shiftHours; // ✅ حفظ عدد ساعات الشيفت
            } elseif ($overtime_type === 'hours') {
                $hours = (float) ($data['hours'] ?? 0);
                if ($hours <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => '⚠️ عدد الساعات الإضافية يجب أن يكون أكبر من صفر'
                    ], 400);
                }
                // التحقق من أن الساعات لا تتجاوز 100 ساعة
                if ($hours > 100) {
                    return response()->json([
                        'success' => false,
                        'message' => '⚠️ الحد الأقصى للساعات الإضافية هو 100 ساعة'
                    ], 400);
                }
                $total_amount = $hourly_rate * $hours;
                $data['total_amount'] = round($total_amount, 2);
                $data['hours'] = $hours;
                $data['days'] = null;
                $data['overtime_type'] = 'hours';
                $data['currency'] = $employee->currency ?? 'LYD';
                $data['daily_rate'] = round($daily_rate, 2);
                $data['hourly_rate'] = round($hourly_rate, 2);
                $data['shift_hours'] = $shiftHours; // ✅ حفظ عدد ساعات الشيفت
            }
            
            $data['salary'] = $salary;
            $data['overtime_reason'] = $data['overtime_reason'] ?? '';
            $data['effective_date'] = $data['effective_date'] ?? now()->format('Y-m-d');
        }

        // ✅ التحقق من حالة الموظف (لجميع الأنواع ما عدا return_to_work و change_shift و overtime)
        if ($request->memo_type !== 'return_to_work' && $request->memo_type !== 'change_shift' && $request->memo_type !== 'overtime') {
            if (!$employee->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الموظف غير نشط، لا يمكن إنشاء هذه المذكرة'
                ], 400);
            }
        }

        $request->merge(['data' => $data]);

        try {
            $memo = Memo::create([
                'employee_id' => $request->employee_id,
                'project_id' => $request->project_id,
                'memo_type' => $request->memo_type,
                'title' => $request->title,
                'data' => $request->data,
                'status' => 'pending',
                'created_by' => Auth::id(),
                'notes' => $request->notes,
            ]);
        } catch (\Throwable $e) {
            Log::error('memo.store failed', [
                'memo_type' => $request->memo_type,
                'employee_id' => $request->employee_id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'تعذر حفظ المذكرة. راجع السجل ثم أعد المحاولة.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => '✅ تم إنشاء المذكرة بنجاح',
            'memo' => $memo
        ]);
    }

    private function unpackMemoBundle(Request $request): void
    {
        $bundle = $request->input('bundle');
        if (!is_string($bundle) || trim($bundle) === '') {
            return;
        }

        $json = base64_decode($bundle, true);
        if ($json === false) {
            return;
        }

        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            return;
        }

        $request->merge($decoded);
    }

    /**
     * ✅ تحديث حالة المذكرة إلى "completed" (مقروءة)
     */
    public function markAsRead(Memo $memo)
    {
        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();
        
        if (!in_array((int) $memo->project_id, $projectIds, true)) {
            abort(403, 'غير مصرح لك بعرض هذه المذكرة');
        }

        if (!$user->can('إستلام المذكرات')) {
            abort(403, 'غير مصرح لك بتحديث حالة المذكرة');
        }

        if ($memo->created_by == Auth::id()) {
            return redirect()->route('memos.index')->with('error', '⚠️ لا يمكنك تغيير حالة المذكرة التي قمت بإنشائها');
        }

        if ($memo->status === 'pending') {
            $memo->update([
                'status' => 'completed',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
        }

        return redirect()->route('memos.index')->with('success', '✅ تم تحديث حالة المذكرة إلى مقروءة');
    }

// app/Http/Controllers/MemoController.php

public function index(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->accessibleProjectIds();

    $query = Memo::with(['employee', 'project', 'creator', 'approver'])
        ->whereIn('project_id', $projectIds);

    // ✅ فلتر الشهر - ديفولت الشهر الحالي
    $selectedMonth = $request->month ?? date('Y-m');
    
    $query->whereYear('created_at', substr($selectedMonth, 0, 4))
          ->whereMonth('created_at', substr($selectedMonth, 5, 2));

    // ✅ عرض المذكرات حسب الصلاحية
    if (!$user->can('إستلام المذكرات')) {
        $query->where('created_by', Auth::id());
    }

    // ✅ فلتر المذكرات غير المقروءة
    if ($request->filter === 'unread') {
        $query->where('status', 'pending');
    }

    // ✅ فلتر المذكرات المقروءة
    if ($request->filter === 'read') {
        $query->where('status', 'completed');
    }

    // ✅ فلتر الملاحظات
    if ($request->notes_filter === 'with_notes') {
        $query->whereNotNull('memo_notes')
              ->whereRaw('JSON_LENGTH(memo_notes) > 0');
    } elseif ($request->notes_filter === 'without_notes') {
        $query->where(function($q) {
            $q->whereNull('memo_notes')
              ->orWhereRaw('JSON_LENGTH(memo_notes) = 0');
        });
    }

    // ✅ ✅ ✅ فلتر حالة التنفيذ (جديد)
    if ($request->execution_status === 'executed') {
        $query->whereNotNull('memo_notes')
              ->whereRaw('JSON_SEARCH(memo_notes, "one", "executed", null, "$[*].type") IS NOT NULL');
    } elseif ($request->execution_status === 'pending_execution') {
        $query->where(function($q) {
            $q->whereNull('memo_notes')
              ->orWhereRaw('JSON_SEARCH(memo_notes, "one", "executed", null, "$[*].type") IS NULL');
        });
    }

    // ✅ ✅ ✅ فلتر حالة المراجعة (جديد)
    if ($request->review_status === 'reviewed') {
        $query->whereNotNull('memo_notes')
              ->whereRaw('JSON_SEARCH(memo_notes, "one", "reviewed", null, "$[*].type") IS NOT NULL');
    } elseif ($request->review_status === 'pending_review') {
        $query->where(function($q) {
            $q->whereNull('memo_notes')
              ->orWhereRaw('JSON_SEARCH(memo_notes, "one", "reviewed", null, "$[*].type") IS NULL');
        });
    }

    if ($request->memo_type) {
        $query->where('memo_type', $request->memo_type);
    }

    if ($request->project_id && in_array((int) $request->project_id, $projectIds, true)) {
        $query->where('project_id', (int) $request->project_id);
    }

    if ($request->employee_id) {
        $query->where('employee_id', $request->employee_id);
    }

    if ($request->search) {
        $query->where(function($q) use ($request) {
            $q->where('title', 'like', '%' . $request->search . '%')
              ->orWhereHas('employee', function($subQ) use ($request) {
                  $subQ->where('name', 'like', '%' . $request->search . '%');
              });
        });
    }

    $memos = $query->orderBy('created_at', 'desc')->get();
    $memoTypes = $this->getMemoTypes();
    $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

    // ✅ إحصائيات المذكرات غير المقروءة للشهر الحالي
    $unreadQuery = Memo::whereIn('project_id', $projectIds)
        ->where('status', 'pending')
        ->whereYear('created_at', substr($selectedMonth, 0, 4))
        ->whereMonth('created_at', substr($selectedMonth, 5, 2));

    if (!$user->can('إستلام المذكرات')) {
        $unreadQuery->where('created_by', Auth::id());
    }

    $unreadCount = $unreadQuery->count();

    // ✅ إجمالي المذكرات للشهر الحالي
    $totalQuery = Memo::whereIn('project_id', $projectIds)
        ->whereYear('created_at', substr($selectedMonth, 0, 4))
        ->whereMonth('created_at', substr($selectedMonth, 5, 2));

    if (!$user->can('إستلام المذكرات')) {
        $totalQuery->where('created_by', Auth::id());
    }

    $totalCount = $totalQuery->count();

    // ✅ إحصائيات المذكرات التي بها ملاحظات للشهر الحالي
    $memosWithNotesQuery = Memo::whereIn('project_id', $projectIds)
        ->whereYear('created_at', substr($selectedMonth, 0, 4))
        ->whereMonth('created_at', substr($selectedMonth, 5, 2))
        ->whereNotNull('memo_notes')
        ->whereRaw('JSON_LENGTH(memo_notes) > 0');

    if (!$user->can('إستلام المذكرات')) {
        $memosWithNotesQuery->where('created_by', Auth::id());
    }

    $memosWithNotesCount = $memosWithNotesQuery->count();

    // ✅ قائمة الأشهر المتاحة للمذكرات
    $availableMonths = Memo::whereIn('project_id', $projectIds)
        ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month')
        ->distinct()
        ->orderBy('month', 'desc')
        ->pluck('month')
        ->toArray();

    if (!in_array(date('Y-m'), $availableMonths)) {
        array_unshift($availableMonths, date('Y-m'));
    }

    return view('memos.index', compact(
        'memos', 
        'memoTypes', 
        'projects', 
        'unreadCount', 
        'totalCount', 
        'selectedMonth', 
        'availableMonths',
        'memosWithNotesCount'
    ));
}
    /**
     * ✅ طباعة مذكرة
     */
    public function print(Memo $memo)
    {
        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();
        
        if (!in_array((int) $memo->project_id, $projectIds, true)) {
            abort(403, 'غير مصرح لك بعرض هذه المذكرة');
        }

        // ✅ تحديث الحالة فقط إذا كان المستخدم لديه صلاحية وليس منشئ المذكرة
        if ($user->can('إستلام المذكرات') && $memo->created_by != Auth::id()) {
            if ($memo->status === 'pending') {
                $memo->update([
                    'status' => 'completed',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                ]);
            }
        }

        $memo->load(['employee', 'project', 'creator', 'approver']);
        $memoTypes = $this->getMemoTypes();

        return view('memos.print', compact('memo', 'memoTypes'));
    }

    /**
     * حذف مذكرة
     */
    public function destroy(Memo $memo)
    {
        if ($memo->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => '⚠️ لا يمكن حذف مذكرة تمت قراءتها'
            ], 400);
        }

        if ($memo->created_by != Auth::id() && !Auth::user()->can('حذف المذكرات')) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ غير مصرح لك بحذف هذه المذكرة'
            ], 403);
        }

        $memo->delete();

        return response()->json([
            'success' => true,
            'message' => '✅ تم حذف المذكرة بنجاح'
        ]);
    }

    /**
     * ✅ الحصول على إحصائيات المذكرات
     */
    public function getStats()
    {
        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();

        $stats = [
            'total' => Memo::whereIn('project_id', $projectIds)->count(),
            'pending' => Memo::whereIn('project_id', $projectIds)->where('status', 'pending')->count(),
            'completed' => Memo::whereIn('project_id', $projectIds)->where('status', 'completed')->count(),
        ];

        $types = $this->getMemoTypes();
        foreach ($types as $type => $config) {
            $stats['by_type'][$type] = Memo::whereIn('project_id', $projectIds)
                ->where('memo_type', $type)
                ->count();
            
            $stats['by_type_unread'][$type] = Memo::whereIn('project_id', $projectIds)
                ->where('memo_type', $type)
                ->where('status', 'pending')
                ->count();
        }

        return response()->json(['success' => true, 'stats' => $stats]);
    }

    // ===== Helper Methods =====

    private function getMemoTypes(): array
    {
        return [
            'salary_increase' => [
                'label' => 'طلب زيادة راتب',
                'icon' => 'fas fa-money-bill-wave',
                'color' => 'success',
            ],
            'deduction' => [
                'label' => 'طلب خصم',
                'icon' => 'fas fa-minus-circle',
                'color' => 'danger',
            ],
            'termination' => [
                'label' => 'طلب إنهاء خدمة',
                'icon' => 'fas fa-user-slash',
                'color' => 'danger',
            ],
            'bonus' => [
                'label' => 'طلب صرف مكافأة',
                'icon' => 'fas fa-gift',
                'color' => 'warning',
            ],
            'leave' => [
                'label' => 'طلب إجازة سنوية',
                'icon' => 'fas fa-umbrella-beach',
                'color' => 'info',
            ],
            'transfer' => [
                'label' => 'طلب نقل موظف',
                'icon' => 'fas fa-exchange-alt',
                'color' => 'primary',
            ],
            'return_to_work' => [
                'label' => 'طلب العودة للعمل',
                'icon' => 'fas fa-undo-alt',
                'color' => 'success',
            ],
            'change_shift' => [
                'label' => 'طلب تغيير الشيفت',
                'icon' => 'fas fa-clock',
                'color' => 'info',
            ],
            // ✅ النوع الجديد
            'overtime' => [
                'label' => 'طلب إضافة أيام/ساعات',
                'icon' => 'fas fa-clock-plus',
                'color' => 'primary',
            ]
        ];
    }

    private function getTemplateByType(string $type, ?int $employeeId = null): array
    {
        $employee = $employeeId ? Employee::with(['department', 'project', 'shift'])->find($employeeId) : null;
        
        switch ($type) {
            case 'salary_increase':
                return $this->getSalaryIncreaseTemplate($employee);
            case 'deduction':
                return $this->getDeductionTemplate($employee);
            case 'termination':
                return $this->getTerminationTemplate($employee);
            case 'bonus':
                return $this->getBonusTemplate($employee);
            case 'leave':
                return $this->getLeaveTemplate($employee);
            case 'transfer':
                return $this->getTransferTemplate($employee);
            case 'return_to_work':
                return $this->getReturnToWorkTemplate($employee);
            case 'change_shift':
                return $this->getChangeShiftTemplate($employee);
            case 'overtime':
                return $this->getOvertimeTemplate($employee);
            default:
                return [];
        }
    }

    private function getSalaryIncreaseTemplate(?Employee $employee = null): array
    {
        return [
            'current_salary' => $employee ? $employee->base_salary : 0,
            'requested_salary' => null,
            'reason' => '',
            'effective_date' => now()->addMonth()->format('Y-m-d'),
        ];
    }

    private function getDeductionTemplate(?Employee $employee = null): array
    {
        return [
            'deduction_type' => 'amount',
            'amount' => null,
            'percentage' => null,
            'reason' => '',
            'deduction_date' => now()->format('Y-m-d'),
            'currency' => $employee ? $employee->currency : 'LYD',
        ];
    }

    private function getTerminationTemplate(?Employee $employee = null): array
    {
        return [
            'termination_type' => 'resignation',
            'last_working_date' => now()->format('Y-m-d'),
            'termination_reason' => '',
        ];
    }

    private function getBonusTemplate(?Employee $employee = null): array
    {
        return [
            'bonus_type' => 'performance',
            'amount' => null,
            'reason' => '',
            'bonus_date' => now()->format('Y-m-d'),
            'currency' => $employee ? $employee->currency : 'LYD',
        ];
    }

    private function getLeaveTemplate(?Employee $employee = null): array
    {
        return [
            'leave_type' => 'annual',
            'start_date' => now()->addDays(7)->format('Y-m-d'),
            'end_date' => now()->addDays(14)->format('Y-m-d'),
            'total_days' => 7,
            'leave_reason' => '',
        ];
    }

    private function getTransferTemplate(?Employee $employee = null): array
    {
        return [
            'transfer_type' => 'department',
            'from_department_id' => $employee ? $employee->department_id : null,
            'from_department_name' => $employee && $employee->department ? $employee->department->name : '-',
            'to_department_id' => null,
            'to_department_name' => null,
            'from_project_id' => $employee ? $employee->project_id : null,
            'from_project_name' => $employee && $employee->project ? $employee->project->name : '-',
            'to_project_id' => null,
            'to_project_name' => null,
            'transfer_reason' => '',
            'effective_date' => now()->addDays(15)->format('Y-m-d'),
        ];
    }

    private function getReturnToWorkTemplate(?Employee $employee = null): array
    {
        return [
            'return_date' => now()->addDays(1)->format('Y-m-d'),
            'return_reason' => '',
            'employee_status' => $employee ? ($employee->is_active ? 'نشط' : 'غير نشط') : 'غير معروف',
            'old_salary' => $employee ? $employee->base_salary : 0,
            'new_salary' => null,
            'currency' => $employee ? $employee->currency : 'LYD',
            'last_project_name' => $employee && $employee->project ? $employee->project->name : '-',
            'last_project_id' => $employee ? $employee->project_id : null,
        ];
    }

    private function getChangeShiftTemplate(?Employee $employee = null): array
    {
        // جلب جميع الشيفتات من قاعدة البيانات
        $shifts = Shift::select('id', 'name', 'start_time', 'end_time', 'hours')
            ->orderBy('start_time')
            ->get()
            ->map(function ($shift) {
                return [
                    'id' => $shift->id,
                    'name' => $shift->name,
                    'start_time' => $shift->start_time,
                    'end_time' => $shift->end_time,
                    'hours' => $shift->hours ?? 8,
                ];
            })->toArray();
        
        // ✅ جلب الشيفت الحالي للموظف
        $currentShiftName = '-';
        $currentShiftHours = 8;
        if ($employee && $employee->shift) {
            $currentShiftName = $employee->shift->name . ' (' . $employee->shift->start_time . ' - ' . $employee->shift->end_time . ')';
            $currentShiftHours = $employee->shift->hours ?? 8;
        }
        
        return [
            'current_shift' => $currentShiftName,
            'current_shift_hours' => $currentShiftHours,
            'new_shift' => '',
            'shift_reason' => '',
            'effective_date' => now()->addDays(7)->format('Y-m-d'),
            'shifts' => $shifts,
        ];
    }

    /**
     * ✅ قالب نموذج الإضافة (أيام/ساعات)
     */
    private function getOvertimeTemplate(?Employee $employee = null): array
    {
        $salary = $employee ? $employee->base_salary : 0;
        $daily_rate = $salary > 0 ? round($salary / 30, 2) : 0;
        
        // ✅ جلب عدد ساعات الشيفت من الموظف
        $shiftHours = 8; // القيمة الافتراضية
        if ($employee && $employee->shift) {
            $shiftHours = $employee->shift->hours ?? 8;
        }
        
        // ✅ حساب قيمة الساعة بناءً على عدد ساعات الشيفت
        $hourly_rate = $daily_rate > 0 ? round($daily_rate / $shiftHours, 2) : 0;
        
        return [
            'overtime_type' => 'days',
            'days' => '',
            'hours' => '',
            'hours_type' => '1',
            'total_amount' => 0,
            'salary' => $salary,
            'daily_rate' => $daily_rate,
            'hourly_rate' => $hourly_rate,
            'shift_hours' => $shiftHours, // ✅ عدد ساعات الشيفت
            'currency' => $employee ? $employee->currency : 'LYD',
            'overtime_reason' => '',
            'effective_date' => now()->format('Y-m-d'),
        ];
    }
// app/Http/Controllers/MemoController.php

/**
 * ✅ عرض الملاحظات
 */
public function getNotes(Memo $memo)
{
    // ✅ فقط تحقق من أن المستخدم مسجل دخول
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'يجب تسجيل الدخول أولاً'
        ], 401);
    }

    // ✅ جلب الملاحظات من memo_notes
    $notes = $memo->memo_notes ?? [];

    return response()->json([
        'success' => true,
        'notes' => $notes,
    ]);
}

/**
 * ✅ إضافة ملاحظة جديدة (استخدم POST بدلاً من PUT)
 */
public function updateNotes(Request $request, Memo $memo)
{
    // ✅ فقط تحقق من أن المستخدم مسجل دخول
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'يجب تسجيل الدخول أولاً'
        ], 401);
    }

    $validator = Validator::make($request->all(), [
        'note' => 'required|string|max:1000',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    // ✅ جلب الملاحظات الحالية
    $currentNotes = $memo->memo_notes ?? [];
    
    // ✅ إضافة الملاحظة الجديدة
    $currentNotes[] = [
        'note' => $request->note,
        'created_by' => Auth::user()->name,
        'created_at' => now()->format('Y-m-d H:i:s'),
    ];

    // ✅ تحديث المذكرة
    $memo->update([
        'memo_notes' => $currentNotes,
    ]);

    return response()->json([
        'success' => true,
        'message' => '✅ تم إضافة الملاحظة بنجاح',
        'notes' => $currentNotes,
    ]);
}

// app/Http/Controllers/MemoController.php

/**
 * ✅ تنفيذ المذكرة
 */
public function executeMemo(Request $request, Memo $memo)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'يجب تسجيل الدخول أولاً'
        ], 401);
    }

    // جلب الملاحظات الحالية
    $currentNotes = $memo->memo_notes ?? [];
    
    // التحقق من عدم وجود تنفيذ سابق
    foreach ($currentNotes as $note) {
        if (isset($note['type']) && $note['type'] === 'executed') {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذه المذكرة تم تنفيذها مسبقاً بواسطة ' . ($note['created_by'] ?? '')
            ], 400);
        }
    }
    
    // إضافة تنفيذ
    $currentNotes[] = [
        'type' => 'executed',
        'note' => '✅ تم التنفيذ',
        'created_by' => Auth::user()->name,
        'created_at' => now()->format('Y-m-d H:i:s'),
    ];

    $memo->update(['memo_notes' => $currentNotes]);

    return response()->json([
        'success' => true,
        'message' => '✅ تم تسجيل التنفيذ بنجاح',
        'notes' => $currentNotes,
    ]);
}

/**
 * ✅ مراجعة المذكرة
 */
public function reviewMemo(Request $request, Memo $memo)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'يجب تسجيل الدخول أولاً'
        ], 401);
    }

    $currentNotes = $memo->memo_notes ?? [];
    
    // التحقق من عدم وجود مراجعة سابقة
    foreach ($currentNotes as $note) {
        if (isset($note['type']) && $note['type'] === 'reviewed') {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذه المذكرة تمت مراجعتها مسبقاً بواسطة ' . ($note['created_by'] ?? '')
            ], 400);
        }
    }
    
    // إضافة مراجعة
    $currentNotes[] = [
        'type' => 'reviewed',
        'note' => '📋 تم المراجعة',
        'created_by' => Auth::user()->name,
        'created_at' => now()->format('Y-m-d H:i:s'),
    ];

    $memo->update(['memo_notes' => $currentNotes]);

    return response()->json([
        'success' => true,
        'message' => '✅ تم تسجيل المراجعة بنجاح',
        'notes' => $currentNotes,
    ]);
}

/**
 * ✅ إلغاء تنفيذ المذكرة
 */
public function unexecuteMemo(Request $request, Memo $memo)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'يجب تسجيل الدخول أولاً'
        ], 401);
    }

    $currentNotes = $memo->memo_notes ?? [];
    $newNotes = [];
    $found = false;

    foreach ($currentNotes as $note) {
        if (isset($note['type']) && $note['type'] === 'executed') {
            $found = true;
            continue; // تخطي التنفيذ
        }
        $newNotes[] = $note;
    }

    if (!$found) {
        return response()->json([
            'success' => false,
            'message' => '⚠️ لا يوجد تنفيذ لإلغائه'
        ], 400);
    }

    $memo->update(['memo_notes' => $newNotes]);

    return response()->json([
        'success' => true,
        'message' => '✅ تم إلغاء التنفيذ',
        'notes' => $newNotes,
    ]);
}

/**
 * ✅ إلغاء مراجعة المذكرة
 */
public function unreviewMemo(Request $request, Memo $memo)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'يجب تسجيل الدخول أولاً'
        ], 401);
    }

    $currentNotes = $memo->memo_notes ?? [];
    $newNotes = [];
    $found = false;

    foreach ($currentNotes as $note) {
        if (isset($note['type']) && $note['type'] === 'reviewed') {
            $found = true;
            continue; // تخطي المراجعة
        }
        $newNotes[] = $note;
    }

    if (!$found) {
        return response()->json([
            'success' => false,
            'message' => '⚠️ لا توجد مراجعة لإلغائها'
        ], 400);
    }

    $memo->update(['memo_notes' => $newNotes]);

    return response()->json([
        'success' => true,
        'message' => '✅ تم إلغاء المراجعة',
        'notes' => $newNotes,
    ]);
}
}