<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Department;
use App\Models\EmployeeContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ContractController extends Controller
{
    /**
     * عرض صفحة إدارة العقود مع تبويبات
     */
    public function manageContracts(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('employees.index')->with('error', 'غير مصرح لك بعرض هذه الصفحة 🚫');
        }

        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        
        // ===== جلب الأقسام =====
        $departments = Department::orderBy('name')->get();
        
        // ===== الحصول على ID قسم القوة التشغيلية و العمالة (مرة واحدة) =====
        $operationalForceDept = Department::where('name', 'القوة التشغيلية و العمالة')
            ->orWhere('name', 'like', '%قوى تشغيلية%')
            ->first();
        $operationalForceDeptId = $operationalForceDept ? $operationalForceDept->id : null;
        
        $selectedProjectId = $request->get('project_id', 'all');
        $selectedEmployeeId = $request->get('employee_id', null);
        $activeTab = $request->get('tab', 'active');
        
        // ===== فلتر العملة =====
        $currencyFilter = $request->get('currency_filter', 'all');
        
        // ===== فلتر القسم =====
        $departmentFilter = $request->get('department_filter', 'all');
        
        // ===== فلتر إخفاء القوة التشغيلية و العمالة =====
        $hideOperationalForce = $request->get('hide_operational_force', '0');
        
        $employees = collect();
        $selectedEmployee = null;
        
        if ($selectedProjectId !== 'all' && !empty($selectedProjectId)) {
            $employees = Employee::where('project_id', $selectedProjectId)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'job_title', 'has_contract', 'contract_start_date', 'hire_date', 'contract_end_date', 'currency', 'department_id']);
                
            if ($selectedEmployeeId) {
                $selectedEmployee = $employees->firstWhere('id', $selectedEmployeeId);
            }
        }

        // ==============================================
        // جلب العقود من جدول employee_contracts
        // مع تطبيق الفلاتر
        // ==============================================
// ===== جلب العقود من جدول employee_contracts مع جلب العملة =====

// دالة مساعدة لتطبيق الفلاتر على مجموعات العقود
$applyFilters = function($collection) use ($departmentFilter, $hideOperationalForce, $operationalForceDeptId, $selectedProjectId, $currencyFilter) {
    return $collection->filter(function($employee) use ($departmentFilter, $hideOperationalForce, $operationalForceDeptId, $selectedProjectId, $currencyFilter) {
        
        // فلتر المشروع
        if ($selectedProjectId !== 'all' && $employee->project_id != $selectedProjectId) {
            return false;
        }
        
        // فلتر العملة - يجب أن تكون العملة موجودة في الـ employee
        if ($currencyFilter !== 'all' && $employee->currency !== $currencyFilter) {
            return false;
        }
        
        // فلتر القسم
        if ($departmentFilter !== 'all' && $employee->department_id != $departmentFilter) {
            return false;
        }
        
        // فلتر إخفاء القوة التشغيلية و العمالة
        if ($hideOperationalForce == '1' && $operationalForceDeptId && $employee->department_id == $operationalForceDeptId) {
            return false;
        }
        
        return true;
    });
};

// 1. العقود السارية - مع جلب العملة من الـ employee
$validContracts = EmployeeContract::with(['employee.project', 'employee.department'])
    ->where('is_active', true)
    ->where('end_date', '>', now()->addDays(30))
    ->orderBy('end_date', 'asc')
    ->get()
    ->map(function ($contract) {
        $employee = $contract->employee;
        // التأكد من وجود العملة في الـ employee
        $employee->currency = $employee->currency ?? 'دولار'; // قيمة افتراضية
        $employee->days_until_expiry = now()->diffInDays(Carbon::parse($contract->end_date), true);
        $employee->active_contract = $contract;
        return $employee;
    });
    
$validContracts = $applyFilters($validContracts);

// 2. العقود على وشك الانتهاء
$expiringSoonContracts = EmployeeContract::with(['employee.project', 'employee.department'])
    ->where('is_active', true)
    ->where('end_date', '>=', now())
    ->where('end_date', '<=', now()->addDays(30))
    ->orderBy('end_date', 'asc')
    ->get()
    ->map(function ($contract) {
        $employee = $contract->employee;
        $employee->currency = $employee->currency ?? 'دولار';
        $employee->days_until_expiry = now()->diffInDays(Carbon::parse($contract->end_date), true);
        $employee->active_contract = $contract;
        return $employee;
    });
    
$expiringSoonContracts = $applyFilters($expiringSoonContracts);

// 3. العقود المنتهية
$expiredContracts = EmployeeContract::with(['employee.project', 'employee.department'])
    ->where('is_active', true)
    ->where('end_date', '<', now())
    ->orderBy('end_date', 'asc')
    ->get()
    ->map(function ($contract) {
        $employee = $contract->employee;
        $employee->currency = $employee->currency ?? 'دولار';
        $employee->days_since_expiry = now()->diffInDays(Carbon::parse($contract->end_date), true);
        $employee->active_contract = $contract;
        return $employee;
    });
    
$expiredContracts = $applyFilters($expiredContracts);

// 4. العقود غير المسلمة
$undeliveredContracts = EmployeeContract::with(['employee.project', 'employee.department'])
    ->where('is_active', true)
    ->where('delivered', false)
    ->orderBy('end_date', 'asc')
    ->get()
    ->map(function ($contract) {
        $employee = $contract->employee;
        $employee->currency = $employee->currency ?? 'دولار';
        $employee->days_until_expiry = now()->diffInDays(Carbon::parse($contract->end_date), true);
        $employee->active_contract = $contract;
        return $employee;
    });
    
$undeliveredContracts = $applyFilters($undeliveredContracts);    

        // 5. الموظفين بدون عقود (من جدول الموظفين)
        $noContractsQuery = Employee::with(['project', 'department'])
    ->whereIn('project_id', $projectIds)
    ->where('is_active', 1) // إضافة هذا الشرط
    ->where(function($query) {
        $query->where('has_contract', false)
              ->orWhereNull('contract_end_date');
    });
            
        // تطبيق فلتر المشروع
        if ($selectedProjectId !== 'all') {
            $noContractsQuery->where('project_id', $selectedProjectId);
        }
        
        // تطبيق فلتر العملة
        if ($currencyFilter !== 'all') {
            $noContractsQuery->where('currency', $currencyFilter);
        }
            
        // تطبيق فلتر القسم
        if ($departmentFilter !== 'all') {
            $noContractsQuery->where('department_id', $departmentFilter);
        }
        
        // تطبيق فلتر إخفاء القوة التشغيلية و العمالة
        if ($hideOperationalForce == '1' && $operationalForceDeptId) {
            $noContractsQuery->where('department_id', '!=', $operationalForceDeptId);
        }
        
        $noContracts = $noContractsQuery->orderBy('name')->get();

        // ===== إحصائيات مع تطبيق الفلاتر =====
        $statsQuery = Employee::whereIn('project_id', $projectIds);
        
        // فلتر المشروع للإحصائيات
        if ($selectedProjectId !== 'all') {
            $statsQuery->where('project_id', $selectedProjectId);
        }
        
        // فلتر العملة للإحصائيات
        if ($currencyFilter !== 'all') {
            $statsQuery->where('currency', $currencyFilter);
        }
        
        // فلتر القسم للإحصائيات
        if ($departmentFilter !== 'all') {
            $statsQuery->where('department_id', $departmentFilter);
        }
        
        // فلتر إخفاء القوة التشغيلية و العمالة للإحصائيات
        if ($hideOperationalForce == '1' && $operationalForceDeptId) {
            $statsQuery->where('department_id', '!=', $operationalForceDeptId);
        }
        
        $totalEmployees = $statsQuery->count();
        
        // إحصائيات العقود مع الفلاتر
        $validStats = $validContracts->count();
        $expiringStats = $expiringSoonContracts->count();
        $expiredStats = $expiredContracts->count();
        $undeliveredStats = $undeliveredContracts->count();
        $noContractStats = $noContracts->count();
        
        // إحصائيات الموظفين الذين لديهم عقود
        $withContractsQuery = EmployeeContract::where('is_active', true);
        
        if ($selectedProjectId !== 'all') {
            $withContractsQuery->whereHas('employee', function($q) use ($selectedProjectId) {
                $q->where('project_id', $selectedProjectId);
            });
        }
        
        if ($currencyFilter !== 'all') {
            $withContractsQuery->whereHas('employee', function($q) use ($currencyFilter) {
                $q->where('currency', $currencyFilter);
            });
        }
        
        if ($departmentFilter !== 'all') {
            $withContractsQuery->whereHas('employee', function($q) use ($departmentFilter) {
                $q->where('department_id', $departmentFilter);
            });
        }
        
        if ($hideOperationalForce == '1' && $operationalForceDeptId) {
            $withContractsQuery->whereHas('employee', function($q) use ($operationalForceDeptId) {
                $q->where('department_id', '!=', $operationalForceDeptId);
            });
        }
        $withContracts = $withContractsQuery->count();

        $stats = [
            'total_employees' => $totalEmployees,
            'with_contracts' => $withContracts,
            'expired' => $expiredStats,
            'expiring_soon' => $expiringStats,
            'valid' => $validStats,
            'no_contract' => $noContractStats,
            'undelivered' => $undeliveredStats,
        ];

        return view('contracts.contracts-manage', compact(
            'projects',
            'departments',
            'employees',
            'selectedProjectId',
            'selectedEmployee',
            'selectedEmployeeId',
            'activeTab',
            'expiredContracts',
            'expiringSoonContracts',
            'validContracts',
            'noContracts',
            'undeliveredContracts',
            'stats',
            'currencyFilter',
            'departmentFilter',
            'hideOperationalForce'
        ));
    }
    /**
     * تقرير العقود
     */
    public function contractReport(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('employees.index')->with('error', 'غير مصرح لك بعرض هذا التقرير 🚫');
        }

        // ===== فلتر القسم =====
        $departmentFilter = $request->get('department_filter', 'all');
        
        // ===== فلتر إخفاء القوة التشغيلية و العمالة =====
        $hideOperationalForce = $request->get('hide_operational_force', '0');
        
        // الحصول على ID قسم القوة التشغيلية و العمالة
        $operationalForceDept = Department::where('name', 'القوة التشغيلية و العمالة')
            ->orWhere('name', 'like', '%قوى تشغيلية%')
            ->first();
        $operationalForceDeptId = $operationalForceDept ? $operationalForceDept->id : null;

        $employeesWithContracts = Employee::with(['project', 'department'])
            ->whereIn('project_id', $projectIds)
            ->where('has_contract', true)
            ->whereNotNull('contract_end_date');
            
        // تطبيق فلتر القسم
        if ($departmentFilter !== 'all') {
            $employeesWithContracts->where('department_id', $departmentFilter);
        }
        
        // فلتر إخفاء القوة التشغيلية و العمالة
        if ($hideOperationalForce == '1' && $operationalForceDeptId) {
            $employeesWithContracts->where('department_id', '!=', $operationalForceDeptId);
        }
        
        $employeesWithContracts = $employeesWithContracts->orderBy('contract_end_date', 'asc')->get()
            ->map(function ($employee) {
                $endDate = Carbon::make($employee->contract_end_date);
                $today = Carbon::today();

                if (!$endDate) {
                    $employee->contract_status = 'invalid';
                    return $employee;
                }

                if ($endDate->isPast()) {
                    $employee->contract_status = 'expired';
                    $employee->days_since_expiry = $today->diffInDays($endDate, true);
                } elseif ($endDate->diffInDays($today, true) <= 30) {
                    $employee->contract_status = 'expiring_soon';
                    $employee->days_until_expiry = $endDate->diffInDays($today, true);
                } else {
                    $employee->contract_status = 'valid';
                    $employee->days_until_expiry = $endDate->diffInDays($today, true);
                }

                $employee->active_contract = EmployeeContract::where('employee_id', $employee->id)
                    ->where('is_active', true)
                    ->first();

                return $employee;
            });

        $stats = [
            'total_contracts' => $employeesWithContracts->count(),
            'expired' => $employeesWithContracts->where('contract_status', 'expired')->count(),
            'expiring_soon' => $employeesWithContracts->where('contract_status', 'expiring_soon')->count(),
            'valid' => $employeesWithContracts->where('contract_status', 'valid')->count(),
            'delivered' => $employeesWithContracts->filter(function($emp) {
                return $emp->active_contract && $emp->active_contract->delivered;
            })->count(),
            'undelivered' => $employeesWithContracts->filter(function($emp) {
                return $emp->active_contract && !$emp->active_contract->delivered;
            })->count(),
        ];

        $expiredContracts = $employeesWithContracts->where('contract_status', 'expired');
        $expiringSoonContracts = $employeesWithContracts->where('contract_status', 'expiring_soon');
        $validContracts = $employeesWithContracts->where('contract_status', 'valid');

        $departments = Department::orderBy('name')->get();

        return view('contracts.contract-report', compact(
            'expiredContracts', 
            'expiringSoonContracts', 
            'validContracts',
            'stats',
            'departments',
            'departmentFilter',
            'hideOperationalForce'
        ));
    }

    /**
     * إضافة عقد جديد لموظف
     */
    public function addContract(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'contract_start_date' => 'required|date',
            'contract_end_date' => 'nullable|date|after:contract_start_date',
            'duration_years' => 'nullable|integer|min:1|max:10',
            'reference_number' => 'nullable|string|max:255',
        ], [
            'employee_id.required' => 'يرجى اختيار الموظف',
            'contract_start_date.required' => 'تاريخ بداية العقد مطلوب',
            'contract_end_date.after' => 'تاريخ نهاية العقد يجب أن يكون بعد تاريخ البداية',
            'duration_years.min' => 'مدة العقد يجب أن تكون سنة على الأقل',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->back()->with('error', 'غير مصرح لك بإدارة عقود هذا الموظف 🚫');
        }

        $endDate = $request->contract_end_date;
        if (empty($endDate) && !empty($request->duration_years)) {
            $endDate = Carbon::parse($request->contract_start_date)
                ->addYears($request->duration_years)
                ->subDay();
        } elseif (empty($endDate)) {
            $endDate = Carbon::parse($request->contract_start_date)
                ->addYear()
                ->subDay();
        }

        // حفظ العقد في جدول الموظفين
        $employee->update([
            'has_contract' => true,
            'contract_start_date' => $request->contract_start_date,
            'contract_end_date' => $endDate,
        ]);

        // حفظ العقد في جدول العقود
        EmployeeContract::create([
            'employee_id' => $employee->id,
            'start_date' => $request->contract_start_date,
            'end_date' => $endDate,
            'is_active' => true,
            'delivered' => false,
            'reference_number' => $request->reference_number,
            'notes' => 'العقد الأول',
        ]);

        return redirect()->route('contracts.manage', [
            'project_id' => $employee->project_id,
            'employee_id' => $employee->id,
            'tab' => 'active'
        ])->with('success', '✅ تم إضافة العقد بنجاح للموظف ' . $employee->name);
    }

    /**
     * تجديد عقد منتهي
     */
    public function renewContract(Request $request, Employee $employee)
    {
        $request->validate([
            'new_start_date' => 'required|date',
            'new_end_date' => 'nullable|date|after:new_start_date',
            'renew_years' => 'nullable|integer|min:1|max:10',
        ], [
            'new_start_date.required' => 'تاريخ بداية العقد الجديد مطلوب',
            'new_end_date.after' => 'تاريخ النهاية يجب أن يكون بعد تاريخ البداية',
            'renew_years.min' => 'مدة التجديد يجب أن تكون سنة على الأقل',
        ]);

        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->back()->with('error', 'غير مصرح لك بتجديد عقد هذا الموظف 🚫');
        }

        if (!$employee->has_contract || !$employee->contract_end_date) {
            return redirect()->back()->with('error', '⚠️ هذا الموظف ليس لديه عقد منتهي للتجديد');
        }

        $oldEndDate = Carbon::parse($employee->contract_end_date);
        $oldStartDate = Carbon::parse($employee->contract_start_date);
        $oldStartDateStr = $oldStartDate->format('d/m/Y');
        $oldEndDateStr = $oldEndDate->format('d/m/Y');
        
        $newStartDate = Carbon::parse($request->new_start_date);
        
        if ($newStartDate->lte($oldEndDate)) {
            return redirect()->back()->with('error', '⚠️ تاريخ بداية العقد الجديد يجب أن يكون بعد تاريخ انتهاء العقد القديم (' . $oldEndDate->format('d/m/Y') . ')');
        }

        // حساب تاريخ النهاية الجديد
        $newEndDate = $request->new_end_date;
        if (empty($newEndDate) && !empty($request->renew_years)) {
            $newEndDate = $newStartDate->copy()
                ->addYears($request->renew_years)
                ->subDay();
        } elseif (empty($newEndDate)) {
            $newEndDate = $newStartDate->copy()
                ->addYear()
                ->subDay();
        } else {
            $newEndDate = Carbon::parse($request->new_end_date);
        }
        
        if ($newEndDate->lte($newStartDate)) {
            return redirect()->back()->with('error', '⚠️ تاريخ النهاية الجديد يجب أن يكون بعد تاريخ البداية');
        }

        // 1. إلغاء نشاط العقد القديم في جدول العقود
        EmployeeContract::where('employee_id', $employee->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        // 2. حفظ العقد القديم في جدول العقود (إذا لم يكن محفوظاً)
        $oldContractExists = EmployeeContract::where('employee_id', $employee->id)
            ->where('start_date', $employee->contract_start_date)
            ->where('end_date', $employee->contract_end_date)
            ->exists();

        if (!$oldContractExists) {
            EmployeeContract::create([
                'employee_id' => $employee->id,
                'start_date' => $employee->contract_start_date,
                'end_date' => $employee->contract_end_date,
                'is_active' => false,
                'delivered' => false,
                'reference_number' => null,
                'notes' => 'العقد القديم (منتهي)',
            ]);
        }

        // 3. تحديث العقد الحالي في جدول الموظفين
        $newStartDateStr = $newStartDate->format('d/m/Y');
        $newEndDateStr = $newEndDate->format('d/m/Y');

        $employee->update([
            'contract_start_date' => $newStartDate,
            'contract_end_date' => $newEndDate,
            'has_contract' => true,
        ]);

        // 4. حفظ العقد الجديد في جدول العقود
        $contractNumber = EmployeeContract::where('employee_id', $employee->id)->count() + 1;
        EmployeeContract::create([
            'employee_id' => $employee->id,
            'start_date' => $newStartDate,
            'end_date' => $newEndDate,
            'is_active' => true,
            'delivered' => false,
            'reference_number' => null,
            'notes' => "العقد رقم {$contractNumber} (تم التجديد من {$oldEndDateStr} إلى {$newEndDateStr})",
        ]);

        // 5. إضافة ملاحظة في الموظف
        $notes = $employee->notes ?? '';
        $notes .= "\n🔄 تم تجديد العقد رقم {$contractNumber}: {$oldStartDateStr} → {$oldEndDateStr} (قديم) | {$newStartDateStr} → {$newEndDateStr} (جديد)";
        $employee->update(['notes' => $notes]);

        return redirect()->route('contracts.manage', [
            'project_id' => $employee->project_id,
            'employee_id' => $employee->id,
            'tab' => 'active'
        ])->with('success', "✅ تم تجديد عقد {$employee->name} (العقد رقم {$contractNumber}) من {$oldEndDateStr} إلى {$newEndDateStr}");
    }

    /**
     * إزالة العقد من موظف
     */
    public function removeContract(Employee $employee)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->back()->with('error', 'غير مصرح لك بإدارة عقود هذا الموظف 🚫');
        }

        // إلغاء نشاط العقد في جدول العقود
        EmployeeContract::where('employee_id', $employee->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        // إزالة العقد من جدول الموظفين
        $employee->update([
            'has_contract' => false,
            'contract_start_date' => null,
            'contract_end_date' => null,
        ]);

        return redirect()->route('contracts.manage', [
            'project_id' => $employee->project_id,
            'tab' => 'no_contract'
        ])->with('success', "✅ تم إلغاء العقد للموظف {$employee->name}");
    }

    /**
     * تسليم العقد للموظف
     */
    public function deliverContract(Request $request, Employee $employee)
    {
        $request->validate([
            'reference_number' => 'required|string|max:255',
        ], [
            'reference_number.required' => 'رقم الإشاري مطلوب',
        ]);

        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->back()->with('error', 'غير مصرح لك بإدارة عقود هذا الموظف 🚫');
        }

        if (!$employee->has_contract || !$employee->contract_end_date) {
            return redirect()->back()->with('error', '⚠️ هذا الموظف ليس لديه عقد لتسليمه');
        }

        $activeContract = EmployeeContract::where('employee_id', $employee->id)
            ->where('is_active', true)
            ->first();

        if (!$activeContract) {
            return redirect()->back()->with('error', '⚠️ لا يوجد عقد نشط لهذا الموظف');
        }

        if ($activeContract->delivered) {
            return redirect()->back()->with('warning', '⚠️ تم تسليم العقد لهذا الموظف بالفعل');
        }

        // تحديث العقد في جدول العقود فقط
        $activeContract->update([
            'delivered' => true,
            'reference_number' => $request->reference_number,
        ]);

        $notes = $employee->notes ?? '';
        $notes .= "\n📑 تم تسليم العقد بتاريخ " . now()->format('d/m/Y') . " برقم إشاري: " . $request->reference_number;
        $employee->update(['notes' => $notes]);

        return redirect()->route('contracts.manage', [
            'project_id' => $employee->project_id,
            'employee_id' => $employee->id,
            'tab' => 'active'
        ])->with('success', "✅ تم تسليم العقد للموظف {$employee->name} برقم إشاري: {$request->reference_number}");
    }

    /**
     * الحصول على موظفي المشروع (API)
     */
    public function getProjectEmployees(Request $request)
    {
        $projectId = $request->get('project_id');
        
        if (empty($projectId)) {
            return response()->json([
                'success' => false,
                'employees' => [],
                'message' => 'لم يتم تحديد المشروع'
            ]);
        }
        
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($projectId, $projectIds)) {
            return response()->json([
                'success' => false,
                'employees' => [],
                'message' => 'غير مصرح لك بعرض موظفي هذا المشروع'
            ]);
        }
        
        $employees = Employee::where('project_id', $projectId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'job_title', 'has_contract', 'contract_start_date', 'contract_end_date', 'currency']);
        
        return response()->json([
            'success' => true,
            'employees' => $employees,
            'total' => $employees->count()
        ]);
    }

    /**
     * عرض عقد العمل للطباعة
     */
    public function printContract($employeeId)
    {
        $employee = Employee::with(['project', 'department'])->findOrFail($employeeId);
        
        $currency = $employee->currency ?? 'دولار';
        
        if (in_array(strtolower($currency), ['دينار', 'lyd', 'دينار ليبي', 'د.ل', 'دل'])) {
            return view('contracts.contract_lyd', compact('employee'));
        } else {
            return view('contracts.contract_usd', compact('employee'));
        }
    }
    /**
 * تحديث رقم الإشاري للعقد
 */
public function updateReference(Request $request, EmployeeContract $contract)
{
    $request->validate([
        'reference_number' => 'required|string|max:255',
    ], [
        'reference_number.required' => 'رقم الإشاري مطلوب',
    ]);
    
    // التأكد من أن المستخدم لديه صلاحية
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    if (!in_array($contract->employee->project_id, $projectIds)) {
        return redirect()->back()->with('error', 'غير مصرح لك بتعديل هذا العقد 🚫');
    }
    
    // تحديث رقم الإشاري
    $oldReference = $contract->reference_number;
    $contract->update([
        'reference_number' => $request->reference_number,
    ]);
    
    // إضافة ملاحظة
    $employee = $contract->employee;
    $notes = $employee->notes ?? '';
    $notes .= "\n📝 تم تعديل رقم الإشاري من {$oldReference} إلى {$request->reference_number} بتاريخ " . now()->format('d/m/Y');
    $employee->update(['notes' => $notes]);
    
    return redirect()->back()->with('success', '✅ تم تحديث رقم الإشاري بنجاح');
}
}