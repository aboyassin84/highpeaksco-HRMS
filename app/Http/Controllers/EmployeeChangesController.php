<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Department;
use App\Models\Shift;
use App\Models\EmployeeHistory;
use App\Models\Device;
use App\Models\DeviceClearanceRequest;
use App\Models\VehicleAssignment;
use App\Models\SimCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeChangesController extends Controller
{
   public function index()
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    if (empty($projectIds)) {
        $projects = collect();
    } else {
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
    }
    
    $departments = Department::orderBy('name')->get();
    $shifts = Shift::orderBy('name')->get();
    
    // 🔥 جلب المسميات الوظيفية من جدول job_titles
    $jobTitles = \App\Models\JobTitle::orderBy('name')->pluck('name')->toArray();
    
    // إذا كان جدول job_titles فارغاً، استخدم المسميات الموجودة في الموظفين
    if (empty($jobTitles)) {
        $jobTitles = Employee::whereIn('project_id', $projectIds)
            ->whereNotNull('job_title')
            ->where('job_title', '!=', '')
            ->distinct()
            ->pluck('job_title')
            ->sort()
            ->values()
            ->toArray();
    }
    
    return view('employee-changes.index', compact('projects', 'departments', 'shifts', 'jobTitles'));
}
    
    /**
     * جلب الموظفين النشطين لمشروع محدد
     */
    public function getActiveEmployees(Request $request)
{
    $projectId = $request->project_id;
    
    if (!$projectId) {
        return response()->json(['employees' => [], 'message' => 'لم يتم اختيار مشروع']);
    }
    
    /** @var User $user */
    $user = Auth::user();
    
    $employees = Employee::with(['project', 'department'])
        ->where('project_id', $projectId)
        ->where('is_active', true)
        ->orderBy('name')
        ->get()
        ->map(function($emp) use ($user) {
            // ✅ ====== التحكم في إظهار الراتب ====== ✅
            $salaryHidden = false;
            $displaySalary = '';
            
            if ($emp->hide_salary == 1 && !$user->can('show_hidden_salary') ) {
                $salaryHidden = true;
                $displaySalary = '••••••••';
            } else {
                $displaySalary = number_format($emp->base_salary, 2);
            }
            
            return [
                'id' => $emp->id,
                'name' => $emp->name,
                'job_number' => $emp->job_number ?? 'EMP-' . $emp->id,
                'job_title' => $emp->job_title ?? '-',
                'department_name' => $emp->department->name ?? '-',
                'project_name' => $emp->project->name ?? '-',
                'project_id' => $emp->project_id,
                'base_salary' => $displaySalary,
                'currency' => $salaryHidden ? '🔒' : $emp->currency,
                'nationality' => $emp->nationality ?? '-',
                'census_card_issue_date' => $emp->census_card_issue_date,
                'salary_hidden' => $salaryHidden,
            ];
        });
    
    return response()->json([
        'success' => true,
        'employees' => $employees,
        'total' => $employees->count()
    ]);
}
    
    /**
     * جلب الموظفين غير النشطين لعودتهم للعمل
     */
    public function getInactiveEmployees(Request $request)
{
    $projectId = $request->project_id;
    
    if (!$projectId) {
        return response()->json(['employees' => [], 'message' => 'لم يتم اختيار مشروع']);
    }
    
    /** @var User $user */
    $user = Auth::user();
    
    $employees = Employee::with(['project', 'department'])
        ->where('is_active', false)
        ->orderBy('name')
        ->get()
        ->map(function($emp) use ($user) {
            // ✅ ====== التحكم في إظهار الراتب ====== ✅
            $salaryHidden = false;
            $displaySalary = '';
            
            if ($emp->hide_salary == 1 && !$user->can('show_hidden_salary') ) {
                $salaryHidden = true;
                $displaySalary = '••••••••';
            } else {
                $displaySalary = number_format($emp->base_salary, 2);
            }
            
            return [
                'id' => $emp->id,
                'name' => $emp->name,
                'job_number' => $emp->job_number ?? 'EMP-' . $emp->id,
                'job_title' => $emp->job_title ?? '-',
                'department_name' => $emp->department->name ?? '-',
                'work_end_date' => $emp->work_end_date ? Carbon::parse($emp->work_end_date)->format('d/m/Y') : '-',
                'nationality' => $emp->nationality ?? '-',
                'base_salary' => $displaySalary,
                'currency' => $salaryHidden ? '🔒' : $emp->currency,
                'salary_hidden' => $salaryHidden,
            ];
        });
    
    return response()->json([
        'success' => true,
        'employees' => $employees,
        'total' => $employees->count()
    ]);
}
    
    /**
     * التحقق من جميع عهد الموظف
     * 
     * @param Request $request
     * @param bool $ignoreCensusCard - تجاهل بطاقة الحصر (لإنهاء الخدمة)
     */
    public function checkEmployeeAssets(Request $request, $ignoreCensusCard = false)
{
    $ignoreCensusCard = $ignoreCensusCard || $request->boolean('ignore_census');
    $employeeId = $request->employee_id;
    $employee = Employee::findOrFail($employeeId);
    
    /** @var User $user */
    $user = Auth::user();
    
    // ✅ ====== التحكم في إظهار الراتب ====== ✅
    $salaryHidden = false;
    $displaySalary = '';
    
    if ($employee->hide_salary == 1 && !$user->can('show_hidden_salary') ) {
        $salaryHidden = true;
        $displaySalary = '••••••••';
    } else {
        $displaySalary = number_format($employee->base_salary, 2);
    }
    
    $assets = [];
    $hasActiveAssets = false;
    
    // 1. الأجهزة المسلمة
    $devices = Device::where('current_employee_id', $employeeId)
        ->where('status', 'assigned')
        ->select('id', 'name', 'serial_number', 'type')
        ->get();
    
    foreach ($devices as $device) {
        $hasActiveAssets = true;
        $assets[] = [
            'type' => 'device',
            'type_name' => 'جهاز',
            'id' => $device->id,
            'name' => $device->name,
            'identifier' => $device->serial_number,
            'status' => 'assigned'
        ];
    }
    
    // 2. السيارات المسلمة
    $vehicleAssignments = VehicleAssignment::where('employee_id', $employeeId)
        ->whereNull('return_date')
        ->with('vehicle')
        ->get();
    
    foreach ($vehicleAssignments as $assignment) {
        $vehicle = $assignment->vehicle;
        if ($vehicle) {
            $hasActiveAssets = true;
            $assets[] = [
                'type' => 'vehicle',
                'type_name' => 'سيارة',
                'name' => $vehicle->name ?? $vehicle->model,
                'identifier' => $vehicle->plate_number,
                'status' => 'assigned'
            ];
        }
    }
    
    // 3. شرائح الاتصال
    $simCards = SimCard::where('employee_id', $employeeId)
        ->whereNull('return_date')
        ->where('is_active', true)
        ->select('id', 'number', 'company')
        ->get();
    
    foreach ($simCards as $card) {
        $hasActiveAssets = true;
        $assets[] = [
            'type' => 'sim_card',
            'type_name' => 'شريحة اتصال',
            'name' => $card->company ?? 'شريحة',
            'identifier' => $card->number,
            'status' => 'assigned'
        ];
    }
    
    // 4. بطاقة الحصر (دائماً تظهر كعهد ولكن لا تمنع إنهاء الخدمة إذا تم تجاهلها)
    $hasCensusCard = false;
    $censusCardExpired = false;
    $censusCardExpiryDate = null;
    
    if ($employee->census_card_issue_date) {
        $hasCensusCard = true;
        $issueDate = Carbon::parse($employee->census_card_issue_date);
        $expiryDate = $issueDate->copy()->addYear();
        $censusCardExpired = $expiryDate->isPast();
        $censusCardExpiryDate = $expiryDate->format('d/m/Y');
        
        $assets[] = [
            'type' => 'census_card',
            'type_name' => 'بطاقة حصر',
            'name' => 'بطاقة حصر',
            'identifier' => 'تاريخ الإصدار: ' . $issueDate->format('d/m/Y'),
            'status' => $censusCardExpired ? 'expired' : 'assigned',
            'expiry_date' => $expiryDate->format('d/m/Y'),
            'is_expired' => $censusCardExpired
        ];
        
        // ✅ إذا لم يتم تجاهل بطاقة الحصر، تعتبر عهداً نشطاً
        if (!$ignoreCensusCard) {
            // فقط إذا كانت سارية المفعول (غير منتهية)
            if (!$censusCardExpired) {
                $hasActiveAssets = true;
            }
        }
    }
    
    $openClearance = null;
    try {
        $openClearance = DeviceClearanceRequest::query()
            ->where('employee_id', $employee->id)
            ->where('status', 'open')
            ->latest()
            ->first(['id', 'created_at']);
    } catch (\Throwable $e) {
        $openClearance = null;
    }

    return response()->json([
        'has_assets' => $hasActiveAssets,
        'has_census_card_only' => $hasCensusCard && !$hasActiveAssets,
        'assets' => $assets,
        'has_census_card' => $hasCensusCard,
        'census_card_expired' => $censusCardExpired,
        'census_card_expiry_date' => $censusCardExpiryDate,
        'open_device_clearance' => $openClearance ? [
            'id' => $openClearance->id,
            'created_at' => $openClearance->created_at?->format('Y-m-d H:i'),
        ] : null,
        'employee' => [
            'id' => $employee->id,
            'name' => $employee->name,
            'base_salary' => $displaySalary,
            'currency' => $salaryHidden ? '🔒' : $employee->currency,
            'salary_hidden' => $salaryHidden,
        ],
        'summary' => [
            'devices_count' => $devices->count(),
            'vehicles_count' => $vehicleAssignments->count(),
            'sim_cards_count' => $simCards->count(),
            'has_census_card' => $hasCensusCard,
            'census_card_is_valid' => $hasCensusCard && !$censusCardExpired
        ]
    ]);
}

    public function requestDeviceClearance(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $userProjectIds = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        if (! in_array((int) $employee->project_id, $userProjectIds, true)) {
            return response()->json(['message' => 'ليس لديك صلاحية على مشروع هذا الموظف'], 403);
        }

        $devices = Device::where('current_employee_id', $employee->id)
            ->where('status', 'assigned')
            ->get(['id', 'name', 'serial_number']);

        if ($devices->isEmpty()) {
            return response()->json(['message' => 'لا توجد أجهزة مسلمة على هذا الموظف'], 422);
        }

        $existing = DeviceClearanceRequest::query()
            ->where('employee_id', $employee->id)
            ->where('status', 'open')
            ->latest()
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'already' => true,
                'message' => 'يوجد طلب إخلاء مفتوح بالفعل بانتظار استلام الأجهزة',
                'created_at' => $existing->created_at?->format('Y-m-d H:i'),
            ]);
        }

        DeviceClearanceRequest::create([
            'employee_id' => $employee->id,
            'project_id' => $employee->project_id,
            'requested_by' => Auth::id(),
            'status' => 'open',
            'devices_snapshot' => $devices->map(fn ($device) => [
                'id' => $device->id,
                'name' => $device->name,
                'serial_number' => $device->serial_number,
            ])->values()->all(),
            'note' => 'طلب إخلاء عهدة بسبب إنهاء الخدمة',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال طلب إخلاء العهدة لمسؤولي الأجهزة الإلكترونية',
        ]);
    }
    
    /**
     * 🔥 التحقق من صحة التاريخ (الشهر الحالي أو السابق - غير مستقبلي)
     * 
     * @param string $date
     * @return array
     */
    private function validateChangeDate($date)
    {
        // 🔥 تحويل التاريخ إلى بداية اليوم
        $changeDate = Carbon::parse($date)->startOfDay();
        $today = Carbon::today(); // هذا يعطي التاريخ الحالي بدون وقت
        
        // التحقق من عدم كونه مستقبلي
        if ($changeDate->greaterThan($today)) {
            return [
                'valid' => false,
                'message' => '❌ لا يمكنك تحديد تاريخ مستقبلي. الحد الأقصى هو تاريخ اليوم (' . $today->format('d/m/Y') . ')'
            ];
        }
        
        // التحقق من أنه في الشهر الحالي أو الشهر السابق
        $currentMonthStart = Carbon::today()->startOfMonth();
        $previousMonthStart = Carbon::today()->subMonth()->startOfMonth();
        $currentMonthEnd = Carbon::today()->endOfMonth();
        
        // السماح بالشهر الحالي أو السابق فقط
        if ($changeDate->lessThan($previousMonthStart) || $changeDate->greaterThan($currentMonthEnd)) {
            $previousMonthName = Carbon::today()->subMonth()->format('m/Y');
            $currentMonthName = Carbon::today()->format('m/Y');
            
            return [
                'valid' => false,
                'message' => '❌ يجب أن يكون التاريخ ضمن الشهر الحالي (' . $currentMonthName . ') أو الشهر السابق (' . $previousMonthName . ')'
            ];
        }
        
        return ['valid' => true];
    }
    
   /**
 * 🔥 التحقق من أن التاريخ في الشهر الحالي أو السابق
 * 
 * @param int $employeeId
 * @param string $changeType
 * @param string $newDate
 * @return array
 */
private function validateLastChangeDate($employeeId, $changeType, $newDate)
{
    // جلب آخر تغيير من نفس النوع للموظف
    $lastChange = EmployeeHistory::where('employee_id', $employeeId)
        ->where('change_type', $changeType)
        ->orderBy('change_date', 'desc')
        ->orderBy('id', 'desc')
        ->first();
    
    if (!$lastChange) {
        return ['valid' => true];
    }
    
    $lastChangeDate = Carbon::parse($lastChange->change_date);
    $newChangeDate = Carbon::parse($newDate);
    
    // ❌ التحقق: التاريخ الجديد يجب أن يكون أكبر من آخر تغيير مسجل
    if ($newChangeDate->lessThanOrEqualTo($lastChangeDate)) {
        return [
            'valid' => false,
            'message' => "❌ لا يمكن تسجيل تغيير بتاريخ {$newChangeDate->format('d/m/Y')} لأنه يجب أن يكون بعد آخر تغيير مسجل للموظف بتاريخ {$lastChangeDate->format('d/m/Y')}"
        ];
    }
    
    // ✅ التحقق: التاريخ يجب أن يكون في الشهر الحالي أو السابق
    $currentMonth = Carbon::now()->format('Y-m');
    $previousMonth = Carbon::now()->subMonth()->format('Y-m');
    $newMonth = $newChangeDate->format('Y-m');
    
    if ($newMonth !== $currentMonth && $newMonth !== $previousMonth) {
        return [
            'valid' => false,
            'message' => "❌ لا يمكن تسجيل تغيير بتاريخ {$newChangeDate->format('d/m/Y')} لأنه يجب أن يكون في الشهر الحالي ({$currentMonth}) أو الشهر السابق ({$previousMonth})"
        ];
    }
    
    return ['valid' => true];
}
    /**
     * 🔥 تنفيذ تغيير الراتب مع التحقق من آخر تغيير
     */
    public function changeSalary(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'new_salary' => 'required|numeric|min:0',
            'currency' => 'required|in:LYD,USD',
            'change_date' => 'required|date',
            'reason' => 'nullable|string|max:500',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $newChangeDate = $request->change_date;

        // 🔥 التحقق من صحة التاريخ
        $dateValidation = $this->validateChangeDate($newChangeDate);
        if (!$dateValidation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $dateValidation['message']
            ], 422);
        }

        // 🔥 التحقق من آخر تغيير راتب مسجل
        $lastChangeValidation = $this->validateLastChangeDate(
            $employee->id,
            'salary_change',
            $newChangeDate
        );

        if (!$lastChangeValidation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $lastChangeValidation['message']
            ], 422);
        }

        // التحقق من أن الراتب الجديد مختلف عن الحالي
        if ($employee->base_salary == $request->new_salary && $employee->currency == $request->currency) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ الراتب الجديد مطابق للراتب الحالي'
            ], 422);
        }

        $changeDate = Carbon::parse($newChangeDate);
        $oldData = $employee->getAttributes();
        $oldSalary = number_format($employee->base_salary, 2) . ' ' . $employee->currency;
        $newSalary = number_format($request->new_salary, 2) . ' ' . $request->currency;

        $employee->base_salary = $request->new_salary;
        $employee->currency = $request->currency;
        $employee->updated_by = Auth::id();
        $employee->save();

        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'change_type' => 'salary_change',
            'field_name' => 'base_salary',
            'old_value' => $oldSalary,
            'new_value' => $newSalary,
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($employee->getAttributes()),
            'reason' => $request->reason,
            'changed_by' => Auth::id(),
            'change_date' => $changeDate->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "✅ تم تغيير راتب {$employee->name} من {$oldSalary} إلى {$newSalary} بتاريخ " . $changeDate->format('d/m/Y')
        ]);
    }
    
    /**
     * 🔥 تنفيذ تغيير المشروع مع التحقق من آخر تغيير
     */
    public function changeProject(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'new_project_id' => 'required|exists:projects,id',
            'change_date' => 'required|date',
            'reason' => 'nullable|string|max:500',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $newChangeDate = $request->change_date;

        // 🔥 التحقق من صحة التاريخ (شهر سابق أو حالي)
        $dateValidation = $this->validateChangeDate($newChangeDate);
        if (!$dateValidation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $dateValidation['message']
            ], 422);
        }

        // 🔥 التحقق من آخر تغيير مشروع مسجل
        $lastChangeValidation = $this->validateLastChangeDate(
            $employee->id,
            'project_change',
            $newChangeDate
        );

        if (!$lastChangeValidation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $lastChangeValidation['message']
            ], 422);
        }

        // 🔥 التحقق من أن المشروع الجديد مختلف عن الحالي
        if ($employee->project_id == $request->new_project_id) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ الموظف موجود بالفعل في هذا المشروع'
            ], 422);
        }

        $changeDate = Carbon::parse($newChangeDate);
        $oldData = $employee->getAttributes();
        $oldProjectName = $employee->project ? $employee->project->name : 'بدون مشروع';
        $newProject = Project::find($request->new_project_id);
        $newProjectName = $newProject ? $newProject->name : 'بدون مشروع';
        $oldProjectId = $employee->project_id;

        // تنفيذ التغيير
        $employee->project_id = $request->new_project_id;
        $employee->updated_by = Auth::id();
        $employee->save();

        // تسجيل التاريخ
        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'change_type' => 'project_change',
            'field_name' => 'project_id',
            'old_value' => $oldProjectId ?? 'لا يوجد',
            'new_value' => $request->new_project_id,
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($employee->getAttributes()),
            'reason' => $request->reason,
            'changed_by' => Auth::id(),
            'change_date' => $changeDate->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "✅ تم نقل {$employee->name} من مشروع {$oldProjectName} إلى {$newProjectName} بتاريخ " . $changeDate->format('d/m/Y')
        ]);
    }
    
    public function deleteProjectChange(Request $request, $historyId)
    {
        return $this->cancelChange($request, $historyId);
    }

    /**
     * إلغاء أي تغيير وظيفي مسجّل وإعادة الموظف لحالته السابقة
     * مع قفل الشهر المعتمد ومنع الإلغاء عند وجود تغيير لاحق من نفس النوع.
     */
    public function cancelChange(Request $request, $historyId)
    {
        $cancellable = [
            'salary_change',
            'project_change',
            'department_change',
            'job_title_change',
            'shift_change',
            'status_change',
            'work_return',
            'work_termination',
        ];

        $typeLabels = [
            'salary_change' => 'تغيير الراتب',
            'project_change' => 'تغيير المشروع',
            'department_change' => 'تغيير القسم',
            'job_title_change' => 'تغيير المسمى الوظيفي',
            'shift_change' => 'تغيير الشيفت',
            'status_change' => 'تغيير الحالة',
            'work_return' => 'عودة للعمل',
            'work_termination' => 'إنهاء الخدمة',
        ];

        return DB::transaction(function () use ($historyId, $cancellable, $typeLabels) {
        $history = EmployeeHistory::with(['employee', 'employee.project'])
            ->findOrFail($historyId);

        if (!in_array($history->change_type, $cancellable, true)) {
            return response()->json([
                'success' => false,
                'message' => '❌ لا يمكن إلغاء هذا النوع من السجلات'
            ], 422);
        }

        $employee = $history->employee;
        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => '❌ الموظف غير موجود'
            ], 422);
        }

        $changeDate = Carbon::parse($history->change_date);
        $typeLabel = $typeLabels[$history->change_type] ?? $history->change_type;

        $isApproved = $this->isEmployeeMovementLocked($employee, $changeDate->format('Y-m'));
        if ($isApproved) {
            return response()->json([
                'success' => false,
                'message' => '❌ لا يمكن إلغاء ' . $typeLabel . ' لأن الشهر (' . $changeDate->format('m/Y') . ') معتمد ومقفل'
            ], 422);
        }

        if ($this->hasLaterBlockingChange($history)) {
            return response()->json([
                'success' => false,
                'message' => '❌ لا يمكن حذف هذا التغيير لأنه توجد تغييرات لاحقة من نفس النوع لهذا الموظف'
            ], 422);
        }

        $oldAttrs = $this->historyPayload($history->old_data);
        $displayOld = $history->old_value;
        $displayNew = $history->new_value;
        $cancelledType = $history->change_type . '_cancelled';
        $cancelReason = 'إلغاء ' . $typeLabel;

        switch ($history->change_type) {
            case 'salary_change':
                $oldSalaryData = $this->parseSalaryValue($history->old_value);
                $employee->base_salary = $oldSalaryData['amount'];
                $employee->currency = $oldSalaryData['currency'] ?: ($oldAttrs['currency'] ?? $employee->currency);
                $cancelReason = 'إلغاء تغيير الراتب - عودة للراتب القديم';
                break;

            case 'project_change':
                $oldProjectId = is_numeric($history->old_value)
                    ? (int) $history->old_value
                    : ($oldAttrs['project_id'] ?? null);
                $employee->project_id = $oldProjectId;
                $displayOld = optional(Project::find($history->new_value))->name ?? $history->new_value;
                $displayNew = optional(Project::find($oldProjectId))->name ?? 'بدون مشروع';
                $cancelReason = 'إلغاء نقل المشروع';
                break;

            case 'department_change':
                $oldDepartmentId = $oldAttrs['department_id'] ?? null;
                if (!$oldDepartmentId && $history->old_value) {
                    $oldDepartmentId = optional(Department::where('name', $history->old_value)->first())->id;
                }
                $employee->department_id = $oldDepartmentId;
                $cancelReason = 'إلغاء تغيير القسم';
                break;

            case 'job_title_change':
                $employee->job_title = ($history->old_value === 'بدون مسمى') ? null : $history->old_value;
                $cancelReason = 'إلغاء تغيير المسمى الوظيفي';
                break;

            case 'shift_change':
                $employee->shift_id = $oldAttrs['shift_id'] ?? null;
                $cancelReason = 'إلغاء تغيير الشيفت';
                break;

            case 'work_termination':
            case 'work_return':
            case 'status_change':
                if (array_key_exists('is_active', $oldAttrs)) {
                    $employee->is_active = (int) $oldAttrs['is_active'] === 1;
                } else {
                    $employee->is_active = $history->change_type !== 'work_return';
                }
                $employee->work_end_date = $oldAttrs['work_end_date'] ?? null;
                $cancelReason = 'إلغاء ' . $typeLabel;
                break;
        }

        $employee->updated_by = Auth::id();
        $employee->save();

        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'change_type' => $cancelledType,
            'field_name' => $history->field_name,
            'old_value' => $history->new_value,
            'new_value' => $history->old_value,
            'old_data' => ['cancelled_history_id' => $history->id],
            'new_data' => $employee->getAttributes(),
            'reason' => $cancelReason,
            'changed_by' => Auth::id(),
            'change_date' => now()->toDateString(),
        ]);

        if ($history->change_type === 'work_termination') {
            EmployeeHistory::where('employee_id', $employee->id)
                ->where('change_type', 'work_termination')
                ->whereDate('change_date', $changeDate->toDateString())
                ->where('reason', $history->reason)
                ->delete();
        } else {
            $history->delete();
        }

        $employee->refresh();

        return response()->json([
            'success' => true,
            'message' => "✅ تم إلغاء {$typeLabel} للموظف {$employee->name}",
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'project_id' => $employee->project_id,
                'project_name' => $employee->project->name ?? 'بدون مشروع',
                'department_id' => $employee->department_id,
                'job_title' => $employee->job_title,
                'is_active' => $employee->is_active,
            ],
            'restored' => [
                'from' => $displayOld,
                'to' => $displayNew,
            ],
        ]);
        });
    }

    private function historyPayload($payload): array
    {
        if (is_array($payload)) {
            return $payload;
        }

        if (is_string($payload) && $payload !== '') {
            $decoded = json_decode($payload, true);
            if (is_string($decoded)) {
                $decoded = json_decode($decoded, true);
            }
            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    private function hasLaterBlockingChange(EmployeeHistory $history): bool
    {
        $sameTypeQuery = EmployeeHistory::where('employee_id', $history->employee_id)
            ->where('change_type', $history->change_type)
            ->where('id', '>', $history->id);

        if ($history->change_type === 'work_termination') {
            $sameTypeQuery->where(function ($q) use ($history) {
                $q->whereDate('change_date', '!=', Carbon::parse($history->change_date)->toDateString())
                    ->orWhere('reason', '!=', (string) $history->reason);
            });
        }

        if ($sameTypeQuery->exists()) {
            return true;
        }

        if (in_array($history->change_type, ['work_termination', 'work_return', 'status_change'], true)) {
            $laterStatus = EmployeeHistory::where('employee_id', $history->employee_id)
                ->whereIn('change_type', ['work_termination', 'work_return', 'status_change'])
                ->where('id', '>', $history->id);

            if ($history->change_type === 'work_termination') {
                $laterStatus->where(function ($q) use ($history) {
                    $q->where('change_type', '!=', 'work_termination')
                        ->orWhereDate('change_date', '!=', Carbon::parse($history->change_date)->toDateString())
                        ->orWhere('reason', '!=', (string) $history->reason);
                });
            }

            return $laterStatus->exists();
        }

        return false;
    }

    /**
     * التحقق من أن الشهر معتمد (مقفل)
     * 
     * @param int $projectId
     * @param string $month (تنسيق: YYYY-MM)
     * @return bool
     */
    private function isMonthApproved($projectId, $month)
    {
        return app(\App\Services\ApprovalLockService::class)->isLocked($projectId, $month);
    }

    private function isEmployeeMovementLocked($employee, $month): bool
    {
        $lock = app(\App\Services\ApprovalLockService::class);

        return $lock->isLocked($employee->project_id, $month)
            || $lock->isEmployeeLocked($employee->id, $month);
    }

    /**
     * جلب حالة اعتماد الشهر للموظفين
     */
    public function getApprovalStatus(Request $request)
    {
        $employeeId = $request->employee_id;
        $historyId = $request->history_id;
        
        $history = EmployeeHistory::findOrFail($historyId);
        $changeDate = Carbon::parse($history->change_date);
        $month = $changeDate->format('Y-m');
        
        $employee = Employee::findOrFail($employeeId);
        
        // التحقق من اعتماد الشهر في المشروع الحالي
        $isApproved = $this->isEmployeeMovementLocked($employee, $month);
        
        return response()->json([
            'success' => true,
            'is_approved' => $isApproved,
            'month' => $month,
            'project_id' => $employee->project_id,
            'message' => $isApproved ? 'الشهر معتمد (مقفل)' : 'الشهر غير معتمد (مفتوح)'
        ]);
    }

    /**
     * 🔥 تنفيذ تغيير القسم مع التحقق من آخر تغيير
     */
    public function changeDepartment(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'new_department_id' => 'required|exists:departments,id',
            'change_date' => 'required|date',
            'reason' => 'nullable|string|max:500',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $newChangeDate = $request->change_date;

        // 🔥 التحقق من صحة التاريخ
        $dateValidation = $this->validateChangeDate($newChangeDate);
        if (!$dateValidation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $dateValidation['message']
            ], 422);
        }

        // 🔥 التحقق من آخر تغيير قسم مسجل
        $lastChangeValidation = $this->validateLastChangeDate(
            $employee->id,
            'department_change',
            $newChangeDate
        );

        if (!$lastChangeValidation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $lastChangeValidation['message']
            ], 422);
        }

        // التحقق من أن القسم الجديد مختلف عن الحالي
        if ($employee->department_id == $request->new_department_id) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ الموظف موجود بالفعل في هذا القسم'
            ], 422);
        }

        $changeDate = Carbon::parse($newChangeDate);
        $oldData = $employee->getAttributes();
        $oldDepartmentName = $employee->department ? $employee->department->name : 'بدون قسم';
        $newDepartment = Department::find($request->new_department_id);
        $newDepartmentName = $newDepartment ? $newDepartment->name : 'بدون قسم';

        $employee->department_id = $request->new_department_id;
        $employee->updated_by = Auth::id();
        $employee->save();

        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'change_type' => 'department_change',
            'field_name' => 'department_id',
            'old_value' => $oldDepartmentName,
            'new_value' => $newDepartmentName,
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($employee->getAttributes()),
            'reason' => $request->reason,
            'changed_by' => Auth::id(),
            'change_date' => $changeDate->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "✅ تم نقل {$employee->name} من قسم {$oldDepartmentName} إلى {$newDepartmentName} بتاريخ " . $changeDate->format('d/m/Y')
        ]);
    }
    
    /**
     * 🔥 تنفيذ تغيير المسمى الوظيفي مع التحقق من آخر تغيير
     */
    public function changeJobTitle(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'new_job_title' => 'required|string|max:255',
            'change_date' => 'required|date',
            'reason' => 'nullable|string|max:500',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $newChangeDate = $request->change_date;

        // 🔥 التحقق من صحة التاريخ
        $dateValidation = $this->validateChangeDate($newChangeDate);
        if (!$dateValidation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $dateValidation['message']
            ], 422);
        }

        // 🔥 التحقق من آخر تغيير مسمى وظيفي مسجل
        $lastChangeValidation = $this->validateLastChangeDate(
            $employee->id,
            'job_title_change',
            $newChangeDate
        );

        if (!$lastChangeValidation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $lastChangeValidation['message']
            ], 422);
        }

        // التحقق من أن المسمى الجديد مختلف عن الحالي
        if ($employee->job_title == $request->new_job_title) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ المسمى الوظيفي الجديد مطابق للمسمى الحالي'
            ], 422);
        }

        $changeDate = Carbon::parse($newChangeDate);
        $oldData = $employee->getAttributes();
        $oldJobTitle = $employee->job_title ?? 'بدون مسمى';
        $newJobTitle = $request->new_job_title;

        $employee->job_title = $newJobTitle;
        $employee->updated_by = Auth::id();
        $employee->save();

        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'change_type' => 'job_title_change',
            'field_name' => 'job_title',
            'old_value' => $oldJobTitle,
            'new_value' => $newJobTitle,
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($employee->getAttributes()),
            'reason' => $request->reason,
            'changed_by' => Auth::id(),
            'change_date' => $changeDate->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "✅ تم تغيير المسمى الوظيفي لـ {$employee->name} من «{$oldJobTitle}» إلى «{$newJobTitle}» بتاريخ " . $changeDate->format('d/m/Y')
        ]);
    }
    
    /**
     * إنهاء خدمة موظف مع التحقق من العهد
     */
    public function terminateEmployee(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'work_end_date' => 'required|date',
            'termination_reason' => 'required|string|max:500',
        ]);
        
        $employee = Employee::findOrFail($request->employee_id);
        
        if (!$employee->is_active) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذا الموظف غير نشط بالفعل'
            ], 422);
        }
        
        // 🔥 التحقق من تاريخ انتهاء العمل
        $workEndDate = Carbon::parse($request->work_end_date)->startOfDay();
        $today = Carbon::today();
        
        if ($workEndDate->greaterThan($today)) {
            return response()->json([
                'success' => false,
                'message' => '❌ تاريخ انتهاء العمل لا يمكن أن يكون مستقبلياً'
            ], 422);
        }
        
        $hireDate = Carbon::parse($employee->hire_date)->startOfDay();
        if ($workEndDate->lessThan($hireDate)) {
            return response()->json([
                'success' => false,
                'message' => '❌ تاريخ انتهاء العمل لا يمكن أن يكون قبل تاريخ التعيين'
            ], 422);
        }
        
        $lastAttendanceDate = $employee->attendances()->max('date');
        
        if ($lastAttendanceDate) {
            $lastAttendance = Carbon::parse($lastAttendanceDate)->startOfDay();
            if ($workEndDate->lessThan($lastAttendance)) {
                return response()->json([
                    'success' => false,
                    'message' => "❌ لا يمكن إنهاء العمل بتاريخ {$workEndDate->format('d/m/Y')} لأنه قبل آخر يوم حضور للموظف (" . $lastAttendance->format('d/m/Y') . ")\n\n✅ يسمح فقط بإنهاء العمل بتاريخ {$lastAttendance->format('d/m/Y')} أو أي تاريخ بعده"
                ], 422);
            }
        }
        
        $hasAttendanceAfterEndDate = $employee->attendances()
            ->whereDate('date', '>', $workEndDate)
            ->exists();
            
        if ($hasAttendanceAfterEndDate) {
            return response()->json([
                'success' => false,
                'message' => '❌ يوجد سجلات حضور بعد تاريخ انتهاء العمل المحدد. يجب حذف هذه السجلات أولاً'
            ], 422);
        }
        
        // 🔥 التحقق من العهد مع تجاهل بطاقة الحصر
        $assetsResponse = $this->checkEmployeeAssets($request, true);
        $assetsData = json_decode($assetsResponse->getContent(), true);
        
        // ⚠️ تنبيه إذا كان لديه بطاقة حصر فقط (لا تمنع إنهاء الخدمة)
        $censusWarning = null;
        if ($assetsData['has_census_card'] && !$assetsData['has_assets']) {
            $censusWarning = "⚠️ تنبيه: الموظف لديه بطاقة حصر " . 
                             ($assetsData['census_card_expired'] ? 'منتهية الصلاحية' : 'سارية المفعول') . 
                             " (تاريخ الإصدار: {$employee->census_card_issue_date})";
        }
        
        if ($assetsData['has_assets']) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ لا يمكن إنهاء خدمة الموظف لأنه لا يزال لديه عهد مسلمة (أجهزة/سيارات/شرائح)',
                'assets' => $assetsData['assets'],
                'summary' => $assetsData['summary'] ?? [],
                'open_device_clearance' => $assetsData['open_device_clearance'] ?? null,
                'employee' => $assetsData['employee'] ?? [
                    'id' => $employee->id,
                    'name' => $employee->name,
                ],
            ], 422);
        }
        
        // تنفيذ إنهاء الخدمة
        $oldData = $employee->getAttributes();
        
        $employee->is_active = false;
        $employee->work_end_date = $request->work_end_date;
        $employee->updated_by = Auth::id();
        $employee->save();
        
        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'change_type' => 'work_termination',
            'field_name' => 'is_active',
            'old_value' => 'نشط',
            'new_value' => 'غير نشط',
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($employee->getAttributes()),
            'reason' => $request->termination_reason,
            'changed_by' => Auth::id(),
            'change_date' => $workEndDate->toDateString(),
        ]);
        
        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'change_type' => 'work_termination',
            'field_name' => 'work_end_date',
            'old_value' => $oldData['work_end_date'] ?? 'لا يوجد',
            'new_value' => $workEndDate->format('d/m/Y'),
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($employee->getAttributes()),
            'reason' => $request->termination_reason,
            'changed_by' => Auth::id(),
            'change_date' => $workEndDate->toDateString(),
        ]);
        
        // إضافة رسالة التنبيه إذا كان هناك بطاقة حصر
        $successMessage = "🛑 تم إنهاء خدمة {$employee->name} بتاريخ {$workEndDate->format('d/m/Y')}";
        if ($censusWarning) {
            $successMessage .= "\n\n" . $censusWarning;
        }
        
        return response()->json([
            'success' => true,
            'message' => $successMessage,
            'census_warning' => $censusWarning
        ]);
    }
    
    /**
     * إعادة موظف للعمل
     */
    public function returnToWork(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'return_date' => 'required|date',
            'return_reason' => 'nullable|string|max:500',
        ]);
        
        $employee = Employee::findOrFail($request->employee_id);
        
        if ($employee->is_active) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذا الموظف نشط بالفعل'
            ], 422);
        }
        
        $oldData = $employee->getAttributes();
        $returnDate = Carbon::parse($request->return_date);
        
        $employee->is_active = true;
        $employee->work_end_date = null;
        $employee->updated_by = Auth::id();
        $employee->save();
        
        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'change_type' => 'work_return',
            'field_name' => 'is_active',
            'old_value' => 'غير نشط',
            'new_value' => 'نشط',
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($employee->getAttributes()),
            'reason' => $request->return_reason,
            'changed_by' => Auth::id(),
            'change_date' => $returnDate->toDateString(),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => "🔄 تم إعادة {$employee->name} للعمل بتاريخ {$returnDate->format('d/m/Y')}"
        ]);
    }
    
/**
 * عرض تاريخ التغييرات للموظفين مع فلاتر متقدمة
 */
public function showHistory(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    // جلب المشاريع للفلتر
    $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
    
    // جلب جميع الأقسام للفلتر
    $departments = Department::orderBy('name')->get();
    
    // جلب جميع الموظفين للفلتر (الموجودين في مشاريع المستخدم)
    $employeesList = Employee::whereIn('project_id', $projectIds)
        ->orderBy('name')
        ->get();
    
    // جلب أنواع التغييرات للفلتر
    $changeTypes = [
        'salary_change' => '💰 تغيير الراتب',
        'project_change' => '🏗️ تغيير المشروع',
        'department_change' => '🏢 تغيير القسم',
        'job_title_change' => '💼 تغيير المسمى',
        'status_change' => '🔄 تغيير الحالة',
        'work_return' => '🔄 عودة للعمل',
        'work_termination' => '🛑 إنهاء خدمة',
        'general_update' => '📝 تحديث عام',
    ];
    
    // بناء الاستعلام الأساسي
    $baseQuery = EmployeeHistory::with(['employee', 'employee.project', 'employee.department', 'changer']);
    
    // تطبيق فلتر الموظف
    $employeeId = $request->get('employee_id');
    $selectedEmployee = null;
    
    if ($employeeId) {
        $selectedEmployee = Employee::with(['project', 'department'])->find($employeeId);
        if ($selectedEmployee) {
            $baseQuery->where('employee_id', $employeeId);
        }
    } else {
        if (!empty($projectIds)) {
            $baseQuery->whereHas('employee', function($q) use ($projectIds) {
                $q->whereIn('project_id', $projectIds);
            });
        }
    }
    
    // جلب السنوات المتاحة فقط (التي لديها بيانات)
    $availableYears = (clone $baseQuery)
        ->selectRaw('YEAR(change_date) as year')
        ->whereNotNull('change_date')
        ->groupBy('year')
        ->orderBy('year', 'desc')
        ->pluck('year')
        ->toArray();
    
    // جلب الأشهر المتاحة فقط (لجميع السنوات)
    $availableMonthsAll = (clone $baseQuery)
        ->selectRaw('YEAR(change_date) as year, MONTH(change_date) as month')
        ->whereNotNull('change_date')
        ->groupBy('year', 'month')
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->get()
        ->map(function($item) {
            $monthName = '';
            switch($item->month) {
                case 1: $monthName = 'يناير'; break;
                case 2: $monthName = 'فبراير'; break;
                case 3: $monthName = 'مارس'; break;
                case 4: $monthName = 'أبريل'; break;
                case 5: $monthName = 'مايو'; break;
                case 6: $monthName = 'يونيو'; break;
                case 7: $monthName = 'يوليو'; break;
                case 8: $monthName = 'أغسطس'; break;
                case 9: $monthName = 'سبتمبر'; break;
                case 10: $monthName = 'أكتوبر'; break;
                case 11: $monthName = 'نوفمبر'; break;
                case 12: $monthName = 'ديسمبر'; break;
            }
            return [
                'value' => $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT),
                'label' => $monthName . ' ' . $item->year
            ];
        });
    
    // ✅ تعيين التاريخ الافتراضي = الشهر الحالي
    $defaultDate = Carbon::now()->format('Y-m');
    
    // فلتر الشهر والسنة - إذا لم يتم تحديد قيمة، نستخدم الشهر الحالي تلقائياً
    $dateFilter = $request->get('date_filter', $defaultDate);
    
    // بناء الاستعلام الرئيسي
    $query = EmployeeHistory::with(['employee', 'employee.project', 'employee.department', 'changer']);
    
    // تطبيق فلتر الموظف
    if ($employeeId) {
        $query->where('employee_id', $employeeId);
    } else if (!empty($projectIds)) {
        $query->whereHas('employee', function($q) use ($projectIds) {
            $q->whereIn('project_id', $projectIds);
        });
    }
    
    // ✅ فلتر المشاريع المتعددة (Tom Select)
    $projectFilter = $request->get('project_filter', []);
    $selectedProjects = [];
    
    if (!empty($projectFilter) && is_array($projectFilter)) {
        // التأكد من أن القيم أرقام صحيحة
        $projectFilter = array_filter($projectFilter, function($value) {
            return is_numeric($value) && $value > 0;
        });
        
        if (!empty($projectFilter)) {
            $query->whereHas('employee', function($q) use ($projectFilter) {
                $q->whereIn('project_id', $projectFilter);
            });
            
            // جلب أسماء المشاريع المختارة للعرض
            $selectedProjects = Project::whereIn('id', $projectFilter)->pluck('name')->toArray();
        }
    }
    
    // ✅ فلتر الأقسام المتعددة (Tom Select)
    $departmentFilter = $request->get('department_filter', []);
    $selectedDepartments = [];
    
    if (!empty($departmentFilter) && is_array($departmentFilter)) {
        // التأكد من أن القيم أرقام صحيحة
        $departmentFilter = array_filter($departmentFilter, function($value) {
            return is_numeric($value) && $value > 0;
        });
        
        if (!empty($departmentFilter)) {
            $query->whereHas('employee', function($q) use ($departmentFilter) {
                $q->whereIn('department_id', $departmentFilter);
            });
            
            // جلب أسماء الأقسام المختارة للعرض
            $selectedDepartments = Department::whereIn('id', $departmentFilter)->pluck('name')->toArray();
        }
    }
    
    // ✅ فلتر الشهر والسنة - تطبيق الفلتر الافتراضي إذا لم يكن موجوداً
    if ($dateFilter && $dateFilter != 'all') {
        $parts = explode('-', $dateFilter);
        if (count($parts) == 2) {
            $year = $parts[0];
            $month = $parts[1];
            $query->whereYear('change_date', $year)
                  ->whereMonth('change_date', $month);
        }
    }
    
    // فلتر نوع التغيير
    $typeFilter = $request->get('type_filter', 'all');
    if ($typeFilter && $typeFilter != 'all') {
        $query->where('change_type', $typeFilter);
    }
    
    // ============================================================
    // ⭐ حساب التغييرات المتعددة لنفس الموظف في نفس الشهر
    // ============================================================
    $duplicateChanges = collect();
    
    if ($query->count() > 0) {
        $allChangesQuery = clone $query;
        $allChanges = $allChangesQuery->orderBy('change_date', 'desc')->get();
        
        if ($allChanges->count() > 0) {
            $grouped = $allChanges->groupBy(function($change) {
                $month = Carbon::parse($change->change_date)->format('Y-m');
                return $change->employee_id . '_' . $month;
            });
            
            $duplicateChanges = $grouped->filter(function($group) {
                return $group->count() > 1;
            });
        }
    }
    
    // ✅ إزالة Paginate وجلب جميع البيانات مباشرة
    $changes = $query->orderBy('change_date', 'desc')
        ->orderBy('id', 'desc')
        ->get();
    
    // ============================================================
    // ⭐⭐⭐ حساب إحصائيات تغيرات الرواتب (فقط عند فلترة نوع التغيير = salary_change)
    // ============================================================
    $salaryStats = null;
    $showSalaryStats = false;
    
    // ✅ التحقق: إذا كان الفلتر محدداً على "تغيير الراتب" فقط
    if ($typeFilter && $typeFilter == 'salary_change') {
        $showSalaryStats = true;
        $salaryStats = $this->calculateSalaryStatistics($changes);
    }
    
    // ============================================================
    // ⭐⭐⭐ حساب الإحصائيات العامة (فقط عندما لا يكون الفلتر على تغيير الراتب)
    // ============================================================
    $showGeneralStats = !$showSalaryStats;
    
    return view('employee-changes.history', compact(
        'changes',
        'selectedEmployee',
        'projects',
        'departments',
        'employeesList',
        'projectFilter',
        'departmentFilter',
        'selectedProjects',
        'selectedDepartments',
        'typeFilter',
        'changeTypes',
        'availableMonthsAll',
        'dateFilter',
        'projectIds',
        'duplicateChanges',
        'salaryStats',
        'showSalaryStats',
        'showGeneralStats'
    ));
}

/**
 * ⭐⭐ حساب إحصائيات تغيرات الرواتب
 * 
 * @param Collection $changes
 * @return array
 */
private function calculateSalaryStatistics($changes)
{
    $stats = [
        'total_salary_changes' => 0,
        'total_increases' => 0,
        'total_decreases' => 0,
        'total_increase_amount_lyd' => 0,
        'total_increase_amount_usd' => 0,
        'total_decrease_amount_lyd' => 0,
        'total_decrease_amount_usd' => 0,
        'net_change_lyd' => 0,
        'net_change_usd' => 0,
        'average_increase_lyd' => 0,
        'average_increase_usd' => 0,
        'largest_increase_lyd' => 0,
        'largest_increase_usd' => 0,
        'largest_increase_employee' => null,
        'by_currency' => [
            'LYD' => [
                'count' => 0,
                'total_increase' => 0,
                'total_decrease' => 0,
                'net_change' => 0
            ],
            'USD' => [
                'count' => 0,
                'total_increase' => 0,
                'total_decrease' => 0,
                'net_change' => 0
            ]
        ],
        'monthly_breakdown' => []
    ];
    
    // فلترة تغيرات الرواتب فقط
    $salaryChanges = $changes->where('change_type', 'salary_change');
    
    if ($salaryChanges->isEmpty()) {
        return $stats;
    }
    
    $stats['total_salary_changes'] = $salaryChanges->count();
    
    foreach ($salaryChanges as $change) {
        // تحليل القيم القديمة والجديدة
        $oldValue = $change->old_value;
        $newValue = $change->new_value;
        
        // استخراج العملة والمبلغ من القيم
        $oldData = $this->parseSalaryValue($oldValue);
        $newData = $this->parseSalaryValue($newValue);
        
        // تحديد العملة (نستخدم العملة الجديدة إذا كانت متوفرة)
        $currency = $newData['currency'] ?: $oldData['currency'] ?: 'LYD';
        $oldAmount = $oldData['amount'];
        $newAmount = $newData['amount'];
        
        // حساب الفرق
        $difference = $newAmount - $oldAmount;
        
        // تحديث الإحصائيات حسب العملة
        if (strtoupper($currency) === 'USD') {
            $stats['by_currency']['USD']['count']++;
            if ($difference > 0) {
                $stats['by_currency']['USD']['total_increase'] += $difference;
                $stats['by_currency']['USD']['net_change'] += $difference;
            } else {
                $stats['by_currency']['USD']['total_decrease'] += abs($difference);
                $stats['by_currency']['USD']['net_change'] += $difference;
            }
        } else {
            $stats['by_currency']['LYD']['count']++;
            if ($difference > 0) {
                $stats['by_currency']['LYD']['total_increase'] += $difference;
                $stats['by_currency']['LYD']['net_change'] += $difference;
            } else {
                $stats['by_currency']['LYD']['total_decrease'] += abs($difference);
                $stats['by_currency']['LYD']['net_change'] += $difference;
            }
        }
        
        // تحديث الإحصائيات العامة
        if ($difference > 0) {
            $stats['total_increases']++;
            
            if (strtoupper($currency) === 'USD') {
                $stats['total_increase_amount_usd'] += $difference;
            } else {
                $stats['total_increase_amount_lyd'] += $difference;
            }
            
            // التحقق من أكبر زيادة
            if (strtoupper($currency) === 'USD') {
                if ($difference > $stats['largest_increase_usd']) {
                    $stats['largest_increase_usd'] = $difference;
                    $stats['largest_increase_employee'] = $change->employee->name ?? 'غير معروف';
                    $stats['largest_increase_currency'] = 'USD';
                }
            } else {
                if ($difference > $stats['largest_increase_lyd']) {
                    $stats['largest_increase_lyd'] = $difference;
                    $stats['largest_increase_employee'] = $change->employee->name ?? 'غير معروف';
                    $stats['largest_increase_currency'] = 'LYD';
                }
            }
        } else if ($difference < 0) {
            $stats['total_decreases']++;
            
            if (strtoupper($currency) === 'USD') {
                $stats['total_decrease_amount_usd'] += abs($difference);
            } else {
                $stats['total_decrease_amount_lyd'] += abs($difference);
            }
        }
        
        // تجميع حسب الشهر
        $monthKey = Carbon::parse($change->change_date)->format('Y-m');
        if (!isset($stats['monthly_breakdown'][$monthKey])) {
            $stats['monthly_breakdown'][$monthKey] = [
                'month' => $monthKey,
                'month_name' => Carbon::parse($change->change_date)->format('F Y'),
                'count' => 0,
                'total_increase_lyd' => 0,
                'total_increase_usd' => 0,
                'total_decrease_lyd' => 0,
                'total_decrease_usd' => 0
            ];
        }
        
        $stats['monthly_breakdown'][$monthKey]['count']++;
        if ($difference > 0) {
            if (strtoupper($currency) === 'USD') {
                $stats['monthly_breakdown'][$monthKey]['total_increase_usd'] += $difference;
            } else {
                $stats['monthly_breakdown'][$monthKey]['total_increase_lyd'] += $difference;
            }
        } else if ($difference < 0) {
            if (strtoupper($currency) === 'USD') {
                $stats['monthly_breakdown'][$monthKey]['total_decrease_usd'] += abs($difference);
            } else {
                $stats['monthly_breakdown'][$monthKey]['total_decrease_lyd'] += abs($difference);
            }
        }
    }
    
    // حساب صافي التغيير
    $stats['net_change_lyd'] = $stats['total_increase_amount_lyd'] - $stats['total_decrease_amount_lyd'];
    $stats['net_change_usd'] = $stats['total_increase_amount_usd'] - $stats['total_decrease_amount_usd'];
    
    // حساب المتوسطات
    if ($stats['total_increases'] > 0) {
        $stats['average_increase_lyd'] = $stats['total_increase_amount_lyd'] / max(1, $stats['by_currency']['LYD']['count']);
        $stats['average_increase_usd'] = $stats['total_increase_amount_usd'] / max(1, $stats['by_currency']['USD']['count']);
    }
    
    // تحويل المصفوفة الشهرية إلى Collection وترتيبها تنازلياً
    krsort($stats['monthly_breakdown']);
    $stats['monthly_breakdown'] = collect($stats['monthly_breakdown'])->values();
    
    return $stats;
}

/**
 * ⭐⭐ تحليل قيمة الراتب من النص
 * 
 * @param string $value
 * @return array
 */
private function parseSalaryValue($value)
{
    // القيمة النصية مثل "1,500.00 LYD" أو "1,500.00 USD"
    if (empty($value)) {
        return ['amount' => 0, 'currency' => null];
    }
    
    // استخراج العملة
    $currency = null;
    if (stripos($value, 'USD') !== false) {
        $currency = 'USD';
    } elseif (stripos($value, 'LYD') !== false) {
        $currency = 'LYD';
    } elseif (stripos($value, 'ريال') !== false || stripos($value, 'SAR') !== false) {
        $currency = 'SAR';
    }
    
    // استخراج الرقم - إزالة جميع الرموز غير الرقمية
    $numberString = preg_replace('/[^0-9.]/', '', $value);
    $amount = floatval($numberString);
    
    return [
        'amount' => $amount,
        'currency' => $currency
    ];
}
    
    /**
     * جلب آخر تاريخ حضور للموظف
     */
    public function getLastAttendance(Request $request)
    {
        $employeeId = $request->employee_id;
        $employee = Employee::find($employeeId);
        
        if (!$employee) {
            return response()->json(['error' => 'الموظف غير موجود'], 404);
        }
        
        $lastAttendanceDate = $employee->attendances()->max('date');
        
        return response()->json([
            'has_attendance' => !is_null($lastAttendanceDate),
            'last_attendance_date' => $lastAttendanceDate,
            'last_attendance_formatted' => $lastAttendanceDate ? Carbon::parse($lastAttendanceDate)->format('d/m/Y') : null
        ]);
    }
    
    /**
 * جلب آخر تغيير للموظف حسب نوع التغيير
 * 
 * @param Request $request
 * @return \Illuminate\Http\JsonResponse
 */
public function getLastChange(Request $request)
{
    $employeeId = $request->employee_id;
    $changeType = $request->change_type;
    
    if (!$employeeId) {
        return response()->json([
            'success' => false,
            'message' => 'معرف الموظف مطلوب'
        ], 422);
    }
    
    // جلب آخر تغيير للموظف حسب النوع المحدد
    $query = EmployeeHistory::where('employee_id', $employeeId);
    
    if ($changeType && $changeType != 'all') {
        $query->where('change_type', $changeType);
    }
    
    $lastChange = $query->orderBy('change_date', 'desc')
        ->orderBy('id', 'desc')
        ->first();
    
    if ($lastChange) {
        // تنسيق التاريخ
        $formattedDate = $lastChange->change_date ? Carbon::parse($lastChange->change_date)->format('d/m/Y') : null;
        
        // تسمية نوع التغيير
        $typeLabels = [
            'salary_change' => '💰 تغيير الراتب',
            'project_change' => '🏗️ تغيير المشروع',
            'department_change' => '🏢 تغيير القسم',
            'job_title_change' => '💼 تغيير المسمى',
            'status_change' => '🔄 تغيير الحالة',
            'work_return' => '🔄 عودة للعمل',
            'work_termination' => '🛑 إنهاء خدمة',
        ];
        
        return response()->json([
            'success' => true,
            'has_last_change' => true,
            'last_change_date' => $lastChange->change_date,
            'last_change_formatted' => $formattedDate,
            'last_change_type' => $lastChange->change_type,
            'change_type_label' => $typeLabels[$lastChange->change_type] ?? $lastChange->change_type,
            'old_value' => $lastChange->old_value,
            'new_value' => $lastChange->new_value,
            'reason' => $lastChange->reason,
            'data' => $lastChange
        ]);
    }
    
    return response()->json([
        'success' => true,
        'has_last_change' => false,
        'message' => 'لا يوجد تغييرات مسجلة لهذا الموظف'
    ]);
}
        /**
     * جلب آخر تغيير للموظف (عن طريق الـ ID في الـ Route)
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getLastChangeById($id)
    {
        try {
            // جلب آخر تغيير للموظف
            $lastChange = EmployeeHistory::where('employee_id', $id)
                ->orderBy('change_date', 'desc')
                ->orderBy('id', 'desc')
                ->first();
            
            if ($lastChange) {
                return response()->json([
                    'success' => true,
                    'has_change' => true,
                    'change_type' => $lastChange->change_type,
                    'change_date' => $lastChange->change_date,
                    'formatted_date' => $lastChange->change_date ? Carbon::parse($lastChange->change_date)->format('d/m/Y') : null,
                    'old_value' => $lastChange->old_value,
                    'new_value' => $lastChange->new_value,
                    'reason' => $lastChange->reason,
                    'data' => $lastChange
                ]);
            }
            
            return response()->json([
                'success' => true,
                'has_change' => false,
                'message' => 'لا يوجد تغييرات مسجلة لهذا الموظف'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    /**
 * حذف تغيير الراتب (إلغاء تغيير الراتب وعودة الموظف لراتبه القديم)
 * 
 * @param Request $request
 * @param int $historyId
 * @return \Illuminate\Http\JsonResponse
 */
public function deleteSalaryChange(Request $request, $historyId)
{
    return $this->cancelChange($request, $historyId);
}
}