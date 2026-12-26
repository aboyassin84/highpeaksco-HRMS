<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Shift;
use App\Models\Project;
use App\Models\JobTitle;
use App\Models\Housing;
use App\Models\EmployeeDocument;
use App\Models\EmployeeContract;
use App\Models\ShiftHistory;
use App\Models\Device;
use Illuminate\Http\Request;
use App\Models\EmployeeHistory; // ✅ أضف هذا السطر

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class EmployeeController extends Controller
{
    
   public function index(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $departmentFilter = $request->get('department_filter', 'all');

    if (empty($projectIds)) {
        return view('employees.index', [
            'projects' => [],
            'departmentFilter' => $departmentFilter,
            'duplicateEmployees' => [],
            'jobTitles' => JobTitle::orderBy('name')->get(),
        ]);
    }

    $projects = Project::whereIn('id', $projectIds)->get();
    $jobTitles = JobTitle::orderBy('name')->get();
    $duplicateEmployees = $this->duplicateEmployeesForIndex($projectIds, $departmentFilter);

    return view('employees.index', compact('projects', 'departmentFilter', 'jobTitles', 'duplicateEmployees'));
}

    public function datatable(Request $request)
    {
        $draw = (int) $request->input('draw', 1);

        try {
            return $this->buildEmployeesDatatable($request, $draw);
        } catch (\Throwable $e) {
            Log::error('employees.datatable failed', [
                'search' => $request->input('search.value'),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'draw' => $draw,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'stats' => [
                    'total' => 0,
                    'normal' => 0,
                    'vip' => 0,
                    'excluded' => 0,
                ],
                'error' => 'تعذر تحميل نتائج البحث',
            ], 200, [], JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE);
        }
    }

    private function buildEmployeesDatatable(Request $request, int $draw)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (empty($projectIds)) {
            return response()->json([
                'draw' => $draw,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'stats' => [
                    'total' => 0,
                    'normal' => 0,
                    'vip' => 0,
                    'excluded' => 0,
                ],
            ]);
        }

        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 50);
        if ($length < 1 || $length > 200) {
            $length = 50;
        }

        $recordsTotal = $this->employeesIndexQuery($projectIds, $request, false)->count('employees.id');
        $filteredQuery = $this->employeesIndexQuery($projectIds, $request, true);
        $recordsFiltered = (clone $filteredQuery)->count('employees.id');

        $statsRows = (clone $filteredQuery)
            ->reorder()
            ->select('employees.employee_type')
            ->selectRaw('COUNT(employees.id) as c')
            ->groupBy('employees.employee_type')
            ->pluck('c', 'employee_type');

        $this->applyEmployeesIndexOrder($filteredQuery, $request);

        $employees = $filteredQuery
            ->with(['department:id,name', 'shift:id,name', 'project:id,name'])
            ->skip($start)
            ->take($length)
            ->get();

        $employeeIds = $employees->pluck('id');
        $returnDates = $employeeIds->isEmpty()
            ? collect()
            : EmployeeHistory::query()
                ->select('employee_id', DB::raw('MAX(change_date) as return_to_work_date'))
                ->whereIn('employee_id', $employeeIds)
                ->where('change_type', 'work_return')
                ->groupBy('employee_id')
                ->pluck('return_to_work_date', 'employee_id');

        $inactiveIds = $employees->where('is_active', 0)->pluck('id');
        $lastAttendances = $inactiveIds->isEmpty()
            ? collect()
            : DB::table('attendances')
                ->select('employee_id', DB::raw('MAX(date) as last_attendance_date'))
                ->whereIn('employee_id', $inactiveIds)
                ->groupBy('employee_id')
                ->pluck('last_attendance_date', 'employee_id');

        $canShowHiddenSalary = $user->can('show_hidden_salary');
        $canViewSalary = $user->can('عرض المرتبات');
        $canEdit = $user->can('تعديل');
        $canDelete = in_array($user->role, ['admin', 'purchase_manager'], true);
        $csrf = csrf_token();
        $defaultPhoto = asset('img/default-avatar.png');

        $data = [];
        foreach ($employees as $index => $employee) {
            $projectName = optional($employee->project)->name ?: '-';
            $departmentName = optional($employee->department)->name ?: '-';
            $shiftName = optional($employee->shift)->name ?: '-';
            $color = '#' . substr(md5($projectName), 0, 6);
            $photoSrc = $this->employeeListPhotoUrl($employee->photo, $defaultPhoto);

            $hireHtml = '<div><span class="text-info">تاريخ التعيين:</span><br><span style="font-size: 12px;">'
                . e($this->formatEmployeeListDate($employee->hire_date))
                . '</span></div>';
            if (!empty($returnDates[$employee->id])) {
                $hireHtml .= '<div class="mt-1" style="background: #e8f5e9; border-radius: 4px; padding: 2px 6px; border-right: 3px solid #2e7d32;">'
                    . '<span class="text-success" style="font-size: 12px;">🔄 عودة للعمل:</span> '
                    . '<span style="font-size: 12px; font-weight: bold; color: #2e7d32;">'
                    . e($this->formatEmployeeListDate($returnDates[$employee->id]))
                    . '</span></div>';
            }

            if ($employee->is_active) {
                $statusHtml = '<span class="badge bg-success">نشط</span>';
            } else {
                $lastDay = $lastAttendances[$employee->id] ?? null;
                $statusHtml = '<div><span class="badge bg-danger mb-1">غير نشط</span>';
                if ($lastDay) {
                    $statusHtml .= '<div><small class="text-muted">آخر يوم عمل: <strong>'
                        . e($this->formatEmployeeListDate($lastDay, 'd/m/Y'))
                        . '</strong></small></div>';
                } else {
                    $statusHtml .= '<div><small class="text-muted">لم يُسجَّل أي حضور</small></div>';
                }
                $statusHtml .= '</div>';
            }

            $salaryHtml = '';
            if ($canViewSalary) {
                if ($employee->hide_salary == 1 && !$canShowHiddenSalary) {
                    $salaryHtml = '<span class="salary-blurred">••••••••</span>';
                } else {
                    $salaryHtml = e(number_format((float) $employee->base_salary) . ' ' . $employee->currency);
                }
            }

            $nameClass = '';
            if ($employee->employee_type === 'vip') {
                $nameClass = 'text-danger fw-bold';
            } elseif ($employee->employee_type === 'excluded') {
                $nameClass = 'text-primary';
            }

            $actions = '<a href="' . e(route('employees.show', $employee->id)) . '" class="btn btn-info btn-sm py-0 px-1">👁</a> ';
            if ($canEdit) {
                $actions .= '<a href="' . e(route('employees.edit', $employee->id)) . '" class="btn btn-warning btn-sm py-0 px-1">✏</a> ';
            }
            if ($canDelete) {
                $actions .= '<form action="' . e(route('employees.destroy', $employee->id)) . '" method="POST" class="d-inline">'
                    . '<input type="hidden" name="_token" value="' . e($csrf) . '">'
                    . '<input type="hidden" name="_method" value="DELETE">'
                    . '<button type="submit" class="btn btn-danger btn-sm py-0 px-1" onclick="return confirm(\'هل أنت متأكد من حذف الموظف: '
                    . e(addcslashes((string) $employee->name, "\\'\n\r"))
                    . '؟\')">🗑</button></form>';
            }

            $row = [
                'DT_RowIndex' => $start + $index + 1,
                'photo_html' => '<img src="' . e($photoSrc) . '" alt="" class="employee-thumb" width="48" height="48" loading="lazy" decoding="async" onerror="this.onerror=null;this.src=\'' . e($defaultPhoto) . '\'">',
                'name' => '<span class="' . $nameClass . '">' . e($employee->name) . '</span>',
                'project' => '<span style="color: ' . e($color) . '; font-weight: bold;">' . e($projectName) . '</span>',
                'department' => '<span class="text-info">' . e($departmentName) . '</span><br><span class="text-dark">' . e($employee->job_title ?? '-') . '</span>',
                'code' => '<span class="text-info">EMP-' . (int) $employee->id . '</span><br><span class="text-dark">' . e($shiftName) . '</span>',
                'hire_date' => $hireHtml,
                'status' => $statusHtml,
                'actions' => $actions,
            ];

            if ($canViewSalary) {
                $row['salary'] = $salaryHtml;
            }

            $data[] = $row;
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
            'stats' => [
                'total' => (int) $recordsFiltered,
                'normal' => (int) ($statsRows['normal'] ?? 0),
                'vip' => (int) ($statsRows['vip'] ?? 0),
                'excluded' => (int) ($statsRows['excluded'] ?? 0),
            ],
        ], 200, [], JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE);
    }

    private function employeesIndexQuery(array $projectIds, Request $request, bool $withSearch)
    {
        $query = Employee::query()
            ->leftJoin('departments', 'employees.department_id', '=', 'departments.id')
            ->leftJoin('shifts', 'employees.shift_id', '=', 'shifts.id')
            ->leftJoin('projects', 'employees.project_id', '=', 'projects.id')
            ->whereIn('employees.project_id', $projectIds)
            ->select('employees.*');

        $this->applyDepartmentTypeFilter($query, $request->get('department_filter', 'all'));

        $projectFilter = $request->get('project_filter', 'all');
        if ($projectFilter && $projectFilter !== 'all') {
            if (ctype_digit((string) $projectFilter)) {
                $projectId = (int) $projectFilter;
                $allowed = array_map('intval', $projectIds);
                if (in_array($projectId, $allowed, true)) {
                    $query->where('employees.project_id', $projectId);
                } else {
                    $query->whereRaw('1 = 0');
                }
            } else {
                $query->where('projects.name', $projectFilter);
            }
        }

        $statusFilter = $request->get('status_filter', 'active');
        if ($statusFilter === 'active') {
            $query->where('employees.is_active', 1);
        } elseif ($statusFilter === 'inactive') {
            $query->where('employees.is_active', 0);
        }

        if ($withSearch) {
            $search = trim((string) $request->input('search.value', ''));
            if ($search !== '') {
                $like = '%' . addcslashes($search, "%_\\") . '%';
                $query->where(function ($q) use ($search, $like) {
                    $q->where('employees.name', 'like', $like)
                        ->orWhere('employees.job_title', 'like', $like)
                        ->orWhere('employees.job_number', 'like', $like)
                        ->orWhere('departments.name', 'like', $like)
                        ->orWhere('projects.name', 'like', $like)
                        ->orWhere('shifts.name', 'like', $like);

                    if (ctype_digit($search)) {
                        $q->orWhere('employees.id', (int) $search);
                    } elseif (preg_match('/^EMP-?(\d+)$/i', $search, $matches)) {
                        $q->orWhere('employees.id', (int) $matches[1]);
                    }
                });
            }
        }

        return $query;
    }

    private function applyDepartmentTypeFilter($query, $departmentFilter): void
    {
        if ($departmentFilter === 'operational') {
            $query->where(function ($q) {
                $q->where('departments.name', 'like', '%قوى تشغيلية%')
                    ->orWhere('departments.name', 'like', '%تشغيل%')
                    ->orWhere('departments.name', 'like', '%عمليات%');
            });
        } elseif ($departmentFilter === 'non_operational') {
            $query->where(function ($q) {
                $q->where('departments.name', 'not like', '%قوى تشغيلية%')
                    ->where('departments.name', 'not like', '%تشغيل%')
                    ->where('departments.name', 'not like', '%عمليات%');
            });
        }
    }

    private function applyEmployeesIndexOrder($query, Request $request): void
    {
        $columns = [
            0 => 'employees.id',
            2 => 'employees.name',
            3 => 'projects.name',
            4 => 'departments.name',
            5 => 'employees.id',
            6 => 'employees.hire_date',
            7 => 'employees.is_active',
        ];

        $columnIndex = (int) $request->input('order.0.column', 7);
        $dir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $orderColumn = $columns[$columnIndex] ?? 'employees.is_active';

        $query->orderBy($orderColumn, $dir)->orderByDesc('employees.updated_at');
    }

    private function duplicateEmployeesForIndex(array $projectIds, string $departmentFilter): array
    {
        $dupNamesQuery = Employee::query()
            ->select('employees.name')
            ->leftJoin('departments', 'employees.department_id', '=', 'departments.id')
            ->whereIn('employees.project_id', $projectIds);

        $this->applyDepartmentTypeFilter($dupNamesQuery, $departmentFilter);

        $dupNames = $dupNamesQuery
            ->groupBy('employees.name')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('employees.name');

        if ($dupNames->isEmpty()) {
            return [];
        }

        $rows = Employee::with('project:id,name')
            ->whereIn('project_id', $projectIds)
            ->whereIn('name', $dupNames)
            ->get(['id', 'name', 'project_id', 'job_number']);

        $grouped = [];
        foreach ($rows as $emp) {
            $key = trim(preg_replace('/\s+/', ' ', strtolower((string) $emp->name)));
            $grouped[$key][] = [
                'id' => $emp->id,
                'name' => $emp->name,
                'project' => $emp->project->name ?? 'بدون مشروع',
                'job_number' => $emp->job_number,
            ];
        }

        return array_filter($grouped, fn ($list) => count($list) > 1);
    }

    private function formatEmployeeListDate($value, string $format = 'Y-m-d'): string
    {
        if ($value === null || $value === '' || $value === '0000-00-00') {
            return '-';
        }

        try {
            return \Carbon\Carbon::parse($value)->format($format);
        } catch (\Throwable $e) {
            return '-';
        }
    }

    private function employeeListPhotoUrl(?string $photo, string $defaultPhoto): string
    {
        if (!$photo) {
            return $defaultPhoto;
        }

        try {
            $info = pathinfo($photo);
            $filename = $info['filename'] ?? '';
            $extension = $info['extension'] ?? '';
            if ($filename !== '' && $extension !== '') {
                $thumb = 'thumbnails/' . $filename . '_48x48.' . $extension;
                if (Storage::disk('public')->exists($thumb)) {
                    return asset('public/storage/' . $thumb);
                }
            }

            return asset('public/storage/' . ltrim($photo, '/'));
        } catch (\Throwable $e) {
            return $defaultPhoto;
        }
    }

    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('employees.index')->with('error', 'غير مصرح لك بإنشاء موظف لأنك غير مرتبط بأي مشاريع 🚫');
        }

 $jobTitles = JobTitle::orderBy('name')->get(); 

        $departments = Department::all();
        $shifts = Shift::all();
        $projects = Project::whereIn('id', $projectIds)->get();
        $housings = $this->companyHousings();
        return view('employees.create', compact('departments', 'shifts', 'projects', 'jobTitles', 'housings'));
    }

        public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:employees,email',
            'phone' => 'nullable|string|max:20|unique:employees,phone',
            'department_id' => 'required|exists:departments,id',
            'shift_id' => 'required|exists:shifts,id',
            'project_id' => 'nullable|exists:projects,id',
            'employee_type' => 'required|in:normal,vip,excluded',
            'work_status' => 'required|in:regular,casual',
            'job_number' => 'nullable|string|max:50',
            'certificate' => 'nullable|string|max:255',
            'base_salary' => 'required|numeric|min:0',
            'currency' => 'required|in:LYD,USD',
            'hire_date' => 'required|date',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'address' => 'nullable|string',
            'gender' => 'nullable|in:male,female',
            'id_number' => 'nullable|string|unique:employees,id_number|max:50',
            'is_active' => 'boolean',
            'birth_date' => 'nullable|date',
            'job_title' => 'nullable|string|max:255',
            'insured' => 'required|in:yes,no',
            'insurance_value' => 'nullable|numeric|min:0',
            'insurance_type' => 'nullable|in:percentage,fixed',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'notes' => 'nullable|string',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'nationality' => 'nullable|string|max:100',
            'annual_leaves' => 'required|integer|min:0',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
            'type' => 'nullable|string|max:100',
            'document_description' => 'nullable|string',
        ], [
            'name.required' => 'الاسم مطلوب.',
            'name.string' => 'الاسم يجب أن يكون نصًا.',
            'name.max' => 'الاسم لا يجب أن يزيد عن 255 حرفًا.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique' => 'البريد الإلكتروني مستخدم من قبل.',
            'phone.unique' => 'رقم الهاتف مستخدم من قبل.',
            'phone.max' => 'رقم الهاتف لا يجب أن يزيد عن 20 رقمًا.',
            'department_id.required' => 'القسم مطلوب.',
            'department_id.exists' => 'القسم المحدد غير موجود.',
            'shift_id.required' => 'الوردية مطلوبة.',
            'shift_id.exists' => 'الوردية المحددة غير موجودة.',
            'project_id.exists' => 'المشروع المحدد غير موجود.',
            'employee_type.required' => 'نوع الموظف مطلوب.',
            'employee_type.in' => 'نوع الموظف يجب أن يكون normal أو vip أو excluded.',
            'work_status.required' => 'حالة العمل مطلوبة.',
            'work_status.in' => 'حالة العمل يجب أن تكون regular أو casual فقط.',
            'job_number.max' => 'رقم الوظيفة لا يجب أن يزيد عن 50 حرفًا.',
            'certificate.max' => 'اسم الشهادة لا يجب أن يزيد عن 255 حرفًا.',
            'base_salary.required' => 'الراتب الأساسي مطلوب.',
            'base_salary.numeric' => 'الراتب الأساسي يجب أن يكون رقمًا.',
            'base_salary.min' => 'الراتب الأساسي يجب ألا يقل عن 0.',
            'currency.required' => 'العملة مطلوبة.',
            'currency.in' => 'العملة يجب أن تكون LYD أو USD فقط.',
            'hire_date.required' => 'تاريخ التعيين مطلوب.',
            'hire_date.date' => 'تاريخ التعيين غير صالح.',
            'photo.image' => 'يجب أن تكون الصورة من نوع صورة.',
            'photo.mimes' => 'امتداد الصورة يجب أن يكون jpg أو jpeg أو png.',
            'photo.max' => 'حجم الصورة يجب ألا يزيد عن 2 ميجابايت.',
            'address.string' => 'العنوان يجب أن يكون نصًا.',
            'gender.in' => 'الجنس يجب أن يكون male أو female فقط.',
            'id_number.unique' => 'رقم الهوية مستخدم من قبل.',
            'id_number.max' => 'رقم الهوية لا يجب أن يزيد عن 50 حرفًا.',
            'is_active.boolean' => 'قيمة حالة التفعيل يجب أن تكون true أو false.',
            'birth_date.date' => 'تاريخ الميلاد غير صالح.',
            'job_title.max' => 'المسمى الوظيفي لا يجب أن يزيد عن 255 حرفًا.',
            'insured.required' => 'بيان التأمين مطلوب.',
            'insured.in' => 'قيمة التأمين يجب أن تكون yes أو no فقط.',
            'insurance_value.numeric' => 'قيمة التأمين يجب أن تكون رقمًا.',
            'insurance_value.min' => 'قيمة التأمين لا يجب أن تكون سالبة.',
            'insurance_type.in' => 'نوع التأمين يجب أن يكون percentage أو fixed فقط.',
            'marital_status.in' => 'الحالة الاجتماعية غير صحيحة.',
            'notes.string' => 'الملاحظات يجب أن تكون نصًا.',
            'nationality.max' => 'الجنسية لا يجب أن تتجاوز 100 حرف.',
            'annual_leaves.required' => 'عدد الإجازات السنوية مطلوب.',
            'annual_leaves.integer' => 'عدد الإجازات يجب أن يكون رقمًا صحيحًا.',
            'annual_leaves.min' => 'عدد الإجازات لا يمكن أن يكون سالبًا.',
            'documents.*.file' => 'كل ملف يجب أن يكون من نوع ملف.',
            'documents.*.mimes' => 'الملفات يجب أن تكون من الأنواع: pdf, doc, docx, jpg, png.',
            'documents.*.max' => 'الملف يجب ألا يزيد عن 5 ميجابايت.',
            'type.max' => 'نوع الوثيقة لا يجب أن يزيد عن 100 حرف.',
            'document_description.string' => 'وصف الوثيقة يجب أن يكون نصًا.',
        ]);

        // ✅ استخدام $validated للحصول على القيم
        $employee = new Employee();
        $employee->name = $validated['name'];
        $employee->email = $validated['email'] ?? null;
        $employee->phone = $validated['phone'] ?? null;
        $employee->department_id = $validated['department_id'];
        $employee->shift_id = $validated['shift_id'];
        $employee->project_id = $validated['project_id'] ?? null;
        $employee->employee_type = $validated['employee_type'];
        $employee->work_status = $validated['work_status'];
        $employee->job_number = $validated['job_number'] ?? null;
        $employee->certificate = $validated['certificate'] ?? null;
        $employee->base_salary = $validated['base_salary'];
        $employee->currency = $validated['currency'];
        $employee->hire_date = $validated['hire_date'];
        $employee->birth_date = $validated['birth_date'] ?? null;
        $employee->gender = $validated['gender'] ?? null;
        $employee->id_number = $validated['id_number'] ?? null;
        $employee->job_title = $validated['job_title'] ?? null;
        $employee->insured = $validated['insured'];
        $employee->insurance_value = $validated['insurance_value'] ?? null;
        $employee->insurance_type = $validated['insurance_type'] ?? 'percentage';
        $employee->marital_status = $validated['marital_status'] ?? null;
        $employee->is_active = $validated['is_active'] ?? true;
        $address = $validated['address'] ?? null;
        $employee->address = ($address === 'other')
            ? ($request->input('address_other') ?: null)
            : $address;
        $employee->notes = $validated['notes'] ?? null;
        $employee->bank_name = $validated['bank_name'] ?? null;
        $employee->bank_account_number = $validated['bank_account_number'] ?? null;
        $employee->nationality = $validated['nationality'] ?? null;
        $employee->annual_leaves = $validated['annual_leaves'];
        
        // ✅ تعيين قيم افتراضية للعقد (بدون عقد)
        $employee->has_contract = false;
        $employee->contract_start_date = null;
        $employee->contract_end_date = null;
        
        $employee->created_by = Auth::id();

        // ✅ معالجة الصورة باستخدام $request (لأن الملفات لا تأتي في $validated)
        if ($request->hasFile('photo')) {
            $employee->photo = $request->file('photo')->store('photos', 'public');
        }

        $employee->save();

        // ✅ معالجة المستندات باستخدام $request
       // ✅ معالجة المستندات
if ($request->hasFile('documents')) {
    $documents = $request->file('documents');
    $types = $request->input('document_types', []);
    $descriptions = $request->input('document_descriptions', []);
    
    foreach ($documents as $index => $document) {
        $path = $document->store('documents', 'public');
        EmployeeDocument::create([
            'employee_id' => $employee->id,
            'file_name' => $document->getClientOriginalName(),
            'file_path' => $path,
            'type' => $types[$index] ?? null,
            'description' => $descriptions[$index] ?? null,
        ]);
    }
}

        return redirect()->route('employees.index')->with('success', 'تم إضافة الموظف بنجاح ✅');
    }

   

    public function show(Employee $employee)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (empty($projectIds) || !in_array($employee->project_id, $projectIds)) {
        return redirect()->route('employees.index')->with('error', 'غير مصرح لك بعرض هذا الموظف 🚫');
    }

    $lastAttendanceDate = $employee->attendances()->max('date');

    $employee->load(['department', 'shift', 'project', 'documents', 'createdBy', 'updatedBy']);
    
    $employee->last_attendance_date = $lastAttendanceDate;

    $shiftHistories = ShiftHistory::where('employee_id', $employee->id)
        ->orderByDesc('change_date')
        ->get();
    $allContracts = EmployeeContract::where('employee_id', $employee->id)
        ->orderByDesc('start_date')
        ->get();

    // ✅ ====== التحكم في إظهار الراتب ====== ✅
    if ($employee->hide_salary == 1 && !$user->can('show_hidden_salary')) {
        $employee->base_salary = null;
        $employee->currency = null;
        $employee->salary_hidden = true;
        $employee->hidden_dots = '••••••••';
    } else {
        $employee->salary_hidden = false;
        $employee->hidden_dots = '';
    }

    return view('employees.show', compact('employee', 'shiftHistories', 'allContracts'));
}

    public function printFile(Employee $employee)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds) || !in_array($employee->project_id, $projectIds)) {
            return redirect()->route('employees.index')->with('error', 'غير مصرح لك بعرض هذا الموظف');
        }

        $employee->load(['department', 'shift', 'project', 'documents', 'createdBy', 'updatedBy']);
        $employee->last_attendance_date = $employee->attendances()->max('date');

        $shiftHistories = ShiftHistory::where('employee_id', $employee->id)
            ->orderByDesc('change_date')
            ->get();
        $allContracts = EmployeeContract::where('employee_id', $employee->id)
            ->orderByDesc('start_date')
            ->get();

        $shiftIds = $shiftHistories->pluck('from_shift_id')
            ->merge($shiftHistories->pluck('to_shift_id'))
            ->filter()
            ->unique();
        $shiftsById = Shift::whereIn('id', $shiftIds)->get()->keyBy('id');

        if ($employee->hide_salary == 1 && !$user->can('show_hidden_salary')) {
            $employee->base_salary = null;
            $employee->currency = null;
            $employee->salary_hidden = true;
            $employee->hidden_dots = '••••••••';
        } else {
            $employee->salary_hidden = false;
            $employee->hidden_dots = '';
        }

        return view('employees.print', compact('employee', 'shiftHistories', 'allContracts', 'shiftsById'));
    }

   public function edit(Employee $employee)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (empty($projectIds) || !in_array($employee->project_id, $projectIds)) {
        return redirect()->route('employees.index')->with('error', 'غير مصرح لك بتعديل هذا الموظف 🚫');
    }

    $lastAttendanceDate = $employee->attendances()->max('date');
    
    $attendanceDates = $employee->attendances()
        ->whereNotNull('date')
        ->pluck('date')
        ->toArray();
    
    $hasFutureAttendances = false;
    $lastAttendance = null;
    
    if ($lastAttendanceDate) {
        $lastAttendance = \Carbon\Carbon::parse($lastAttendanceDate);
        
        if ($employee->work_end_date) {
            $workEndDate = \Carbon\Carbon::parse($employee->work_end_date);
            $hasFutureAttendances = $employee->attendances()
                ->whereDate('date', '>', $workEndDate)
                ->exists();
        }
    }

    $departments = Department::all();
    $shifts = Shift::all();
    $projects = Project::whereIn('id', $projectIds)->get();
    $housings = $this->companyHousings();
    $employee->load('documents');
    $assignedDevices = Device::where('current_employee_id', $employee->id)
        ->where('status', 'assigned')
        ->with('project')
        ->get();

    // ✅ ====== التحكم في إظهار الراتب ====== ✅
    if ($employee->hide_salary == 1 && !$user->can('show_hidden_salary')) {
        $employee->base_salary = null;
        $employee->currency = null;
        $employee->salary_hidden = true;
        $employee->hidden_dots = '••••••••';
    } else {
        $employee->salary_hidden = false;
        $employee->hidden_dots = '';
    }
        
    return view('employees.edit', compact(
        'employee', 
        'departments', 
        'shifts', 
        'projects',
        'lastAttendanceDate',
        'lastAttendance',
        'attendanceDates',
        'assignedDevices',
        'hasFutureAttendances',
        'housings'
    ));
}

public function update(Request $request, Employee $employee)
{
    /** @var User $user */
    $user = Auth::user();

    // =============================================
    // 1) التحقق من صلاحية الوصول للموظف
    // =============================================
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    if (empty($projectIds) || !in_array($employee->project_id, $projectIds)) {
        return redirect()->route('employees.index')
            ->with('error', 'غير مصرح لك بتعديل هذا الموظف');
    }

    // =============================================
    // 2) تحديد الصلاحيات
    // =============================================
    $canEdit         = $user->can('تعديل');
    $canUploadDocs   = $user->can('المستندات') || $canEdit;
    $canEditDocsOnly = $user->can('تعديل مستندات');

    // 🔒 هل راتب هذا الموظف مخفي عن المستخدم الحالي؟
    $salaryIsHiddenFromUser = ($employee->hide_salary == 1)
        && !$user->can('show_hidden_salary');

    // 🔒 هل يحق للمستخدم تعديل الراتب؟
    $canEditSalary = $user->can('عرض المرتبات')
        && !$salaryIsHiddenFromUser;

    // =============================================
    // 3) 🔒 حماية قوية: لو الراتب مخفي → نثبّت القيمة الأصلية في الـ request
    //    (يشتغل حتى لو الفورم بعت null أو 0 أو أي قيمة غلط)
    // =============================================
    if ($salaryIsHiddenFromUser) {
        $request->request->set('base_salary', $employee->base_salary);
        $request->request->set('currency',    $employee->currency);
    }

    // =============================================
    // 4) حالة: المستخدم عنده "تعديل مستندات فقط" (بدون "تعديل")
    // =============================================
    if ($canEditDocsOnly && !$canEdit) {
        $rules = [
            'photo'                    => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'documents.*'              => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
            'document_types.*'         => 'nullable|string|max:100',
            'document_descriptions.*'  => 'nullable|string',
        ];

        $request->validate($rules);

        // معالجة الصورة
        if ($request->hasFile('photo')) {
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $employee->photo = $request->file('photo')->store('photos', 'public');
            $employee->save();
        }

        // معالجة المستندات
        if ($request->hasFile('documents')) {
            $documents    = $request->file('documents');
            $types        = $request->input('document_types', []);
            $descriptions = $request->input('document_descriptions', []);

            foreach ($documents as $index => $document) {
                $path = $document->store('documents', 'public');
                EmployeeDocument::create([
                    'employee_id' => $employee->id,
                    'file_name'   => $document->getClientOriginalName(),
                    'file_path'   => $path,
                    'type'        => $types[$index] ?? null,
                    'description' => $descriptions[$index] ?? null,
                ]);
            }
        }

        return redirect()->route('employees.show', $employee->id)
            ->with('success', 'تم حفظ المستندات بنجاح 📄');
    }

    // =============================================
    // 5) التحقق من وجود صلاحية تعديل أساسية
    // =============================================
    if (!$canEdit && !$canUploadDocs) {
        abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة.');
    }

    // منع تغيير حالة التفعيل من هنا
    if ($request->has('is_active') && $request->boolean('is_active') != $employee->is_active) {
        return redirect()->back()
            ->withErrors(['is_active' => '❌ غير مسموح بتغيير حالة الموظف. استخدم صفحة إدارة التغييرات.'])
            ->withInput();
    }

    // =============================================
    // 6) بناء قواعد التحقق
    // =============================================
    $rules    = [];
    $messages = [];

    if ($canEdit) {
        $rules = [
            'name'                  => 'required|string|max:255',
            'email'                 => 'nullable|email|unique:employees,email,' . $employee->id,
            'phone'                 => 'nullable|string|max:20|unique:employees,phone,' . $employee->id,
            'department_id'         => 'required|exists:departments,id',
            'shift_id'              => 'required|exists:shifts,id',
            'project_id'            => 'nullable|exists:projects,id',
            'employee_type'         => 'required|in:normal,vip,excluded',
            'work_status'           => 'required|in:regular,casual',
            'hire_date'             => 'required|date',
            'insured'               => 'required|in:yes,no',
            'annual_leaves'         => 'required|integer|min:0',
            'gender'                => 'nullable|in:male,female',
            'id_number'             => 'nullable|string|unique:employees,id_number,' . $employee->id . '|max:50',
            'marital_status'        => 'nullable|in:single,married,divorced,widowed',
            'job_title'             => 'nullable|string|max:255',
            'certificate'           => 'nullable|string|max:255',
            'address'               => 'nullable|string',
            'birth_date'            => 'nullable|date',
            'census_card_issue_date'=> 'nullable|date',
            'nationality'           => 'nullable|string|max:100',
            'notes'                 => 'nullable|string',
            'bank_name'             => 'nullable|string|max:100',
            'bank_account_number'   => 'nullable|string|max:50',
        ];

        // ✅ الراتب مطلوب فقط لو المستخدم مسموح له بتعديله
        if ($canEditSalary) {
            $rules['base_salary'] = 'required|numeric|min:0';
            $rules['currency']    = 'required|in:LYD,USD';
        }

        if ($request->insured === 'yes') {
            $rules['insurance_type']  = 'required|in:percentage,fixed';
            $rules['insurance_value'] = 'required|numeric|min:0';
        }

        $messages = [
            'work_end_date.date' => 'تاريخ انتهاء العمل غير صالح.',
        ];
    }

    if ($canUploadDocs) {
        $rules['photo']                   = 'nullable|image|mimes:jpg,png,jpeg|max:2048';
        $rules['documents.*']             = 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120';
        $rules['document_types.*']        = 'nullable|string|max:100';
        $rules['document_descriptions.*'] = 'nullable|string';
    }

    $request->validate($rules, $messages);

    // =============================================
    // 7) تحديث بيانات الموظف
    // =============================================
    if ($canEdit) {
        $allowedUpdateFields = [
            'name',
            'email',
            'phone',
            'department_id',
            'shift_id',
            'project_id',
            'employee_type',
            'work_status',
            'hire_date',
            'gender',
            'id_number',
            'job_title',
            'certificate',
            'birth_date',
            'marital_status',
            'census_card_issue_date',
            'notes',
            'bank_name',
            'bank_account_number',
            'annual_leaves',
            'insured',
            'insurance_type',
            'insurance_value',
        ];

        // ✅ الراتب يدخل في التحديث فقط لو مسموح
        if ($canEditSalary) {
            $allowedUpdateFields[] = 'base_salary';
            $allowedUpdateFields[] = 'currency';
        }

        $updateData = $request->only($allowedUpdateFields);

        // معالجة العنوان
        if ($request->has('address')) {
            $address = $request->address;
            $updateData['address'] = ($address === 'other')
                ? ($request->address_other ?? null)
                : $address;
        }

        // معالجة الجنسية
        if ($request->has('nationality')) {
            $nationality = $request->nationality;
            $updateData['nationality'] = ($nationality === 'other')
                ? ($request->nationality_other ?? null)
                : $nationality;
        }

        // 🔒 حماية إضافية: لو الراتب مخفي → نثبّت القيمة الأصلية مهما حصل
        if ($salaryIsHiddenFromUser || !$canEditSalary) {
            $updateData['base_salary'] = $employee->base_salary;
            $updateData['currency']    = $employee->currency;
        }

        // الحقول اللي مش بتتعدل من هنا
        $updateData['updated_by']         = Auth::id();
        $updateData['is_active']          = $employee->is_active;
        $updateData['has_contract']       = $employee->has_contract;
        $updateData['contract_start_date']= $employee->contract_start_date;
        $updateData['contract_end_date']  = $employee->contract_end_date;
        $updateData['work_end_date']      = $employee->work_end_date;
        $updateData['hide_salary']        = $employee->hide_salary; // 🔒 ممنوع التغيير من هنا

        $employee->update($updateData);
    }

    // =============================================
    // 8) معالجة الصورة
    // =============================================
    if ($canUploadDocs && $request->hasFile('photo')) {
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }
        $employee->photo = $request->file('photo')->store('photos', 'public');
        $employee->save();
    }

    // =============================================
    // 9) معالجة المستندات
    // =============================================
    if ($canUploadDocs && $request->hasFile('documents')) {
        $documents    = $request->file('documents');
        $types        = $request->input('document_types', []);
        $descriptions = $request->input('document_descriptions', []);

        foreach ($documents as $index => $document) {
            $path = $document->store('documents', 'public');
            EmployeeDocument::create([
                'employee_id' => $employee->id,
                'file_name'   => $document->getClientOriginalName(),
                'file_path'   => $path,
                'type'        => $types[$index] ?? null,
                'description' => $descriptions[$index] ?? null,
            ]);
        }
    }

    return redirect()->route('employees.show', $employee->id)
        ->with('success', 'تم حفظ التعديلات بنجاح ✅');
}

    public function destroy(Employee $employee)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds) || !in_array($employee->project_id, $projectIds)) {
            return redirect()->route('employees.index')->with('error', 'غير مصرح لك بحذف هذا الموظف 🚫');
        }

        foreach ($employee->documents as $document) {
            Storage::disk('public')->delete($document->file_path);
            $document->delete();
        }

        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }

        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'تم حذف الموظف بنجاح ✅');
    }

  
   public function salaryReport()
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $projects = Project::whereIn('id', $projectIds)->get();
    
    $employees = Employee::with(['project', 'department'])
        ->whereIn('project_id', $projectIds)
        ->orderBy('is_active', 'desc')
        ->orderByDesc('updated_at')
        ->get()
        ->map(function ($employee) use ($user) {
            $employee->last_attendance_date = $employee->attendances()->max('date');
            
            // ✅ ====== التحكم في إظهار الراتب ====== ✅
            if ($employee->hide_salary == 1 && !$user->can('show_hidden_salary') ) {
                $employee->base_salary = null;
                $employee->currency = null;
                $employee->salary_hidden = true;
                $employee->hidden_dots = '••••••••';
            } else {
                $employee->salary_hidden = false;
                $employee->hidden_dots = '';
            }
            
            return $employee;
        });

    // ✅ المجموع الكلي للرواتب (اللي باينه بس)
    $totalSalary = $employees->filter(function($emp) {
        return !$emp->salary_hidden;
    })->sum('base_salary');

    return view('employees.salary-report', compact('employees', 'projects', 'totalSalary'));
}
  public function censusCardReport(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (empty($projectIds)) {
        return redirect()->route('employees.index')->with('error', 'غير مصرح لك بعرض هذا التقرير 🚫');
    }

    // =============================================
    // جلب الموظفين الذين لديهم بطاقات حصر
    // =============================================
    $employees = Employee::with(['project', 'department'])
        ->whereIn('project_id', $projectIds)
        ->where('is_active', true)
        ->whereNotNull('census_card_issue_date')
        ->where('census_card_issue_date', '!=', '')
        ->orderBy('census_card_issue_date', 'desc')
        ->get()
        ->map(function ($employee) {
            $issueDate = \Carbon\Carbon::make($employee->census_card_issue_date);
            $expiryDate = $issueDate ? $issueDate->copy()->addYear() : null;
            $today = \Carbon\Carbon::today();

            if (!$issueDate || !$expiryDate) {
                $employee->card_status = 'invalid';
                return $employee;
            }

            if (!$expiryDate->isFuture()) {
                $employee->card_status = 'expired';
                $employee->days_since_expiry = $today->diffInDays($expiryDate, true);
            } elseif ($expiryDate->diffInDays($today, true) <= 60) {
                $employee->card_status = 'expiring_soon';
                $employee->days_until_expiry = $expiryDate->diffInDays($today, true);
            } else {
                $employee->card_status = 'valid';
                $employee->days_until_expiry = $expiryDate->diffInDays($today, true);
            }

            $employee->expiry_date = $expiryDate;
            return $employee;
        })
        ->filter(function ($employee) {
            return $employee->card_status !== 'invalid';
        });

    $expired = $employees->where('card_status', 'expired');
    $expiringSoon = $employees->where('card_status', 'expiring_soon');
    $valid = $employees->where('card_status', 'valid');

    // =============================================
    // 🔥 التبويب الرابع: الموظفين بدون بطاقة حصر (جميع الجنسيات ما عدا ليبيا)
    // مع فلتر العملة (دولار فقط أو الكل)
    // =============================================
    $currencyFilter = $request->get('currency_filter', 'all'); // 'all' أو 'USD'
    
    $noCardQuery = Employee::with(['project', 'department'])
        ->whereIn('project_id', $projectIds)
        ->where('is_active', true)                    // نشط فقط
        ->where(function($query) {
            $query->whereNull('census_card_issue_date')
                  ->orWhere('census_card_issue_date', '=', '')
                  ->orWhere('census_card_issue_date', '=', '0000-00-00');
        })
        // 🔥 استبعاد الجنسية الليبية
        ->where(function($query) {
            $query->whereNull('nationality')
                  ->orWhere('nationality', '!=', 'ليبيا')
                  ->orWhere('nationality', '!=', 'Libya')
                  ->orWhere('nationality', '!=', 'ليبي');
        });

    // ✅ تطبيق فلتر العملة إذا كان المطلوب دولار فقط
    if ($currencyFilter === 'USD') {
        $noCardQuery->where('currency', 'USD');
    }

    $noCard = $noCardQuery->orderBy('name', 'asc')->get();

    return view('employees.census-card-report', compact('expired', 'expiringSoon', 'valid', 'noCard', 'currencyFilter'));
}

  

public function projectReport(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (empty($projectIds)) {
        return redirect()->route('employees.index')->with('error', 'غير مصرح لك بعرض هذا التقرير 🚫');
    }

    $projects = Project::whereIn('id', $projectIds)->get();
    
    $selectedProjectIds = $request->get('project_ids', []);
    
    if (is_string($selectedProjectIds)) {
        $selectedProjectIds = explode(',', $selectedProjectIds);
    }
    
    $selectedProjectIds = array_filter($selectedProjectIds, function($id) use ($projectIds) {
        return in_array($id, $projectIds);
    });
    
    $allDepartments = Department::orderBy('name')->get();
    
    $selectedDepartmentIds = $request->get('department_ids', []);
    if (is_string($selectedDepartmentIds)) {
        $selectedDepartmentIds = explode(',', $selectedDepartmentIds);
    }
    $selectedDepartmentIds = array_filter($selectedDepartmentIds);
    
    $departmentFilter = !empty($selectedDepartmentIds) ? $selectedDepartmentIds[0] : 'all';
    
    $currencyFilter = $request->get('currency_filter', 'all');
    $salarySort = $request->get('salary_sort', 'desc');
    $searchTerm = $request->get('search', '');
    
    // ✅ فلتر تاريخ التعيين
    $hireDateFrom = $request->get('hire_date_from', '');
    $hireDateTo = $request->get('hire_date_to', '');
    
    $selectedNationalities = $request->get('nationalities', []);
    if (is_string($selectedNationalities)) {
        $selectedNationalities = explode(',', $selectedNationalities);
    }
    $selectedNationalities = array_filter($selectedNationalities);
    
    $selectedProjects = collect();
    $employees = collect();
    $employeesByDepartment = collect();
    $stats = [
        'total_employees' => 0,
        'vip_employees' => 0,
        'excluded_employees' => 0,
        'total_salary_lyd' => 0,
        'total_salary_usd' => 0,
        'normal_employees' => 0,
    ];
    
    $projectDepartments = collect();
    $nationalitiesWithCounts = [];

    if (!empty($selectedProjectIds)) {
        $selectedProjects = Project::whereIn('id', $selectedProjectIds)->get();
        
        if ($selectedProjects->isNotEmpty()) {
            
            $projectDepartments = Department::whereHas('employees', function($query) use ($selectedProjectIds) {
                $query->whereIn('project_id', $selectedProjectIds)
                      ->where('is_active', true);
            })
            ->withCount(['employees' => function($query) use ($selectedProjectIds) {
                $query->whereIn('project_id', $selectedProjectIds)
                      ->where('is_active', true);
            }])
            ->orderBy('name', 'asc')
            ->get();
            
            $nationalitiesWithCounts = $this->getNationalitiesWithCounts($selectedProjectIds);

            $employeesQuery = Employee::with(['department', 'shift', 'project'])
                ->whereIn('project_id', $selectedProjectIds)
                ->where('is_active', true);

            // فلتر الأقسام
            if (!empty($selectedDepartmentIds)) {
                $employeesQuery->where(function($query) use ($selectedDepartmentIds) {
                    $hasSpecialFilter = false;
                    $hasDepartmentIds = false;
                    
                    foreach ($selectedDepartmentIds as $deptId) {
                        if ($deptId === 'all') {
                            return;
                        } elseif ($deptId === 'operational') {
                            $query->orWhereHas('department', function($q) {
                                $q->where('name', 'like', '%قوى تشغيلية%')
                                  ->orWhere('name', 'like', '%تشغيل%')
                                  ->orWhere('name', 'like', '%عمليات%');
                            });
                            $hasSpecialFilter = true;
                        } elseif ($deptId === 'non_operational') {
                            $query->orWhereHas('department', function($q) {
                                $q->where('name', 'not like', '%قوى تشغيلية%')
                                  ->where('name', 'not like', '%تشغيل%')
                                  ->where('name', 'not like', '%عمليات%');
                            });
                            $hasSpecialFilter = true;
                        } else {
                            $hasDepartmentIds = true;
                        }
                    }
                    
                    if ($hasDepartmentIds) {
                        $ids = array_filter($selectedDepartmentIds, function($id) {
                            return $id !== 'all' && $id !== 'operational' && $id !== 'non_operational';
                        });
                        if (!empty($ids)) {
                            if ($hasSpecialFilter) {
                                $query->orWhereIn('department_id', $ids);
                            } else {
                                $query->whereIn('department_id', $ids);
                            }
                        }
                    }
                });
            }

            if (!empty($selectedNationalities)) {
                $employeesQuery->whereIn('nationality', $selectedNationalities);
            }

            // ✅ فلتر تاريخ التعيين
            if (!empty($hireDateFrom)) {
                $employeesQuery->whereDate('hire_date', '>=', $hireDateFrom);
            }
            if (!empty($hireDateTo)) {
                $employeesQuery->whereDate('hire_date', '<=', $hireDateTo);
            }

            if ($currencyFilter === 'LYD') {
                $employeesQuery->where('currency', 'LYD');
            } elseif ($currencyFilter === 'USD') {
                $employeesQuery->where('currency', 'USD');
            }

            if (!empty($searchTerm)) {
                $employeesQuery->where(function($query) use ($searchTerm) {
                    $query->where('name', 'like', '%' . $searchTerm . '%')
                          ->orWhere('job_title', 'like', '%' . $searchTerm . '%')
                          ->orWhere('employee_type', 'like', '%' . $searchTerm . '%')
                          ->orWhereHas('department', function($subQuery) use ($searchTerm) {
                              $subQuery->where('name', 'like', '%' . $searchTerm . '%');
                          })
                          ->orWhereHas('project', function($subQuery) use ($searchTerm) {
                              $subQuery->where('name', 'like', '%' . $searchTerm . '%');
                          });
                });
            }

            // ✅ الترتيب في SQL (لا نرتب حسب الراتب — هنرتب في PHP بعد فصل المخفيين)
            if ($salarySort === 'by_department') {
                $employeesQuery->join('departments', 'employees.department_id', '=', 'departments.id')
                    ->orderBy('departments.name', 'asc')
                    ->orderBy('employees.name', 'asc')
                    ->select('employees.*');
            } elseif ($salarySort === 'by_department_asc') {
                $employeesQuery->join('departments', 'employees.department_id', '=', 'departments.id')
                    ->orderBy('departments.name', 'asc')
                    ->orderBy('employees.name', 'asc')
                    ->select('employees.*');
            } elseif ($salarySort === 'desc' || $salarySort === 'asc') {
                // ✅ لا نرتب حسب الراتب في SQL — هنرتب في PHP بعد فصل المخفيين
                $employeesQuery->orderBy('name', 'asc');
            } else {
                $employeesQuery->orderByRaw("
                    CASE 
                        WHEN job_title LIKE 'مدير%' THEN 0
                        ELSE 1
                    END, name ASC
                ");
            }

            $employees = $employeesQuery->get();

            // ✅ ====== التحكم في إظهار الراتب ====== ✅
            $employees = $employees->map(function($employee) use ($user) {
                if ($employee->hide_salary == 1 && !$user->can('show_hidden_salary')) {
                    $employee->base_salary = null;
                    $employee->currency = null;
                    $employee->salary_hidden = true;
                    $employee->hidden_dots = '••••••••';
                } else {
                    $employee->salary_hidden = false;
                    $employee->hidden_dots = '';
                }
                $employee->order_priority = (str_starts_with($employee->job_title ?? '', 'مدير')) ? 0 : 1;
                return $employee;
            });

            // ✅ ====== ترتيب الرواتب مع فصل المخفيين ====== ✅
            if (in_array($salarySort, ['desc', 'asc'])) {
                // نفصل الظاهرين عن المخفيين
                $visibleEmployees = $employees->filter(fn($emp) => !$emp->salary_hidden);
                $hiddenEmployees  = $employees->filter(fn($emp) => $emp->salary_hidden);

                // نرتب الظاهرين فقط حسب الراتب
                $visibleEmployees = ($salarySort === 'desc')
                    ? $visibleEmployees->sortByDesc('base_salary')
                    : $visibleEmployees->sortBy('base_salary');

                // نرتب المخفيين حسب الاسم (بدون أي دلالة على الراتب)
                $hiddenEmployees = $hiddenEmployees->sortBy('name');

                // ندمج: الظاهرين أولاً ثم المخفيين
                $employees = $visibleEmployees->concat($hiddenEmployees)->values();
            }

            // ✅ تجميع الموظفين حسب الأقسام (مع فصل المخفيين داخل كل قسم)
            if ($salarySort === 'by_department' || $salarySort === 'by_department_asc') {
                $employeesByDepartment = $employees->groupBy(function($emp) {
                    return $emp->department->name ?? 'بدون قسم';
                })->map(function($group, $deptName) use ($salarySort) {
                    // ✅ نفصل الظاهرين عن المخفيين داخل كل قسم
                    $visible = $group->filter(fn($emp) => !$emp->salary_hidden);
                    $hidden  = $group->filter(fn($emp) => $emp->salary_hidden);

                    // نرتب الظاهرين حسب الراتب
                    $visible = ($salarySort === 'by_department_asc')
                        ? $visible->sortBy('base_salary')
                        : $visible->sortByDesc('base_salary');

                    // المخفيين حسب الاسم (بدون دلالة على الراتب)
                    $hidden = $hidden->sortBy('name');

                    $sortedGroup = $visible->concat($hidden)->values();

                    return [
                        'name' => $deptName,
                        'count' => $sortedGroup->count(),
                        'employees' => $sortedGroup
                    ];
                });
            }

            // ✅ الإحصائيات (الرواتب الظاهرة فقط)
            $visibleEmployeesForStats = $employees->filter(function($emp) {
                return !$emp->salary_hidden;
            });

            $totalEmployees = $employees->count();
            $vipEmployees = $employees->where('employee_type', 'vip')->count();
            $excludedEmployees = $employees->where('employee_type', 'excluded')->count();
            $normalEmployees = $employees->where('employee_type', 'normal')->count();
            
            if ($currencyFilter === 'LYD') {
                $totalSalaryLYD = $visibleEmployeesForStats->where('currency', 'LYD')->sum('base_salary');
                $totalSalaryUSD = 0;
            } elseif ($currencyFilter === 'USD') {
                $totalSalaryLYD = 0;
                $totalSalaryUSD = $visibleEmployeesForStats->where('currency', 'USD')->sum('base_salary');
            } else {
                $totalSalaryLYD = $visibleEmployeesForStats->where('currency', 'LYD')->sum('base_salary');
                $totalSalaryUSD = $visibleEmployeesForStats->where('currency', 'USD')->sum('base_salary');
            }

            $stats = [
                'total_employees' => $totalEmployees,
                'vip_employees' => $vipEmployees,
                'excluded_employees' => $excludedEmployees,
                'total_salary_lyd' => $totalSalaryLYD,
                'total_salary_usd' => $totalSalaryUSD,
                'normal_employees' => $normalEmployees,
            ];
        }
    }

    return view('employees.project-report', compact(
        'employees', 
        'employeesByDepartment',
        'projects', 
        'selectedProjects',
        'selectedProjectIds',
        'stats',
        'departmentFilter',
        'currencyFilter',
        'salarySort',
        'projectDepartments',
        'searchTerm',
        'nationalitiesWithCounts',
        'selectedNationalities',
        'allDepartments',
        'selectedDepartmentIds',
        'hireDateFrom',
        'hireDateTo'
    ));
}


    public function showExternalPhoto($id, $token)
    {
        $validToken = env('EMPLOYEE_PHOTO_TOKEN');
        
        if ($token !== $validToken) {
            abort(403);
        }
        
        $employee = Employee::findOrFail($id);
        
        if (!$employee->photo) {
            abort(404);
        }
        
        return response()->file(public_path('storage/' . $employee->photo));
    }

    private function getNationalitiesWithCounts($projectIds = [], $departmentFilter = null)
    {
        $query = Employee::whereIn('project_id', $projectIds)
            ->where('is_active', true)
            ->whereNotNull('nationality')
            ->where('nationality', '!=', '');
        
        if ($departmentFilter === 'operational') {
            $query->whereHas('department', function($q) {
                $q->where('name', 'like', '%قوى تشغيلية%')
                  ->orWhere('name', 'like', '%تشغيل%')
                  ->orWhere('name', 'like', '%عمليات%');
            });
        } elseif ($departmentFilter === 'non_operational') {
            $query->whereHas('department', function($q) {
                $q->where('name', 'not like', '%قوى تشغيلية%')
                  ->where('name', 'not like', '%تشغيل%')
                  ->where('name', 'not like', '%عمليات%');
            });
        } elseif ($departmentFilter && is_numeric($departmentFilter)) {
            $query->where('department_id', $departmentFilter);
        }
        
        return $query->select('nationality')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('nationality')
            ->orderByRaw('CASE 
                WHEN nationality = "ليبيا" THEN 1
                WHEN nationality = "مصر" THEN 2
                WHEN nationality = "السودان" THEN 3
                ELSE 4
            END')
            ->orderBy('total', 'DESC')
            ->get()
            ->mapWithKeys(function($item) {
                return [$item->nationality => $item->total];
            })
            ->toArray();
    }

    public function byProject(Request $request)
    {
        $projectId = $request->project_id;
        $employees = Employee::where('project_id', $projectId)
            ->with('department')
            ->get();
        
        return response()->json($employees);
    }

    public function distribution()
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        return view('employees.distribution', compact('projects'));
    }

    public function getActiveEmployees()
    {
        $employees = Employee::with(['project', 'department'])
            ->where('is_active', true)
            ->get()
            ->map(function($employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'job_number' => $employee->job_number,
                    'nationality' => $employee->nationality,
                    'project_id' => $employee->project_id,
                    'project_name' => $employee->project->name ?? null,
                    'department_name' => $employee->department->name ?? null,
                    'employee_type' => $employee->employee_type,
                ];
            });
        
        return response()->json([
            'success' => true,
            'employees' => $employees,
            'total' => $employees->count()
        ]);
    }
    
    /**
 * إضافة بطاقة حصر للموظف
 */
public function addCensusCard(Request $request)
{
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'census_card_issue_date' => 'required|date',
    ]);

    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $employee = Employee::findOrFail($request->employee_id);

    // التحقق من صلاحية المستخدم على الموظف
    if (empty($projectIds) || !in_array($employee->project_id, $projectIds)) {
        return redirect()->route('census-cards.report')
            ->with('error', 'غير مصرح لك بتعديل هذا الموظف 🚫');
    }

    // تحديث تاريخ إصدار بطاقة الحصر
    $employee->census_card_issue_date = $request->census_card_issue_date;
    $employee->save();

    return redirect()->route('census-cards.report')
        ->with('success', '✅ تم إضافة بطاقة الحصر للموظف "'.$employee->name.'" بنجاح');
}

    public function viewDocument($id)
    {
        return $this->streamEmployeeDocument($this->findEmployeeDocument($id), false);
    }

    public function downloadDocument($id)
    {
        return $this->streamEmployeeDocument($this->findEmployeeDocument($id), true);
    }

    public function serveStoredDocument(string $filename)
    {
        $filename = basename(urldecode($filename));
        abort_unless(preg_match('/^[A-Za-z0-9._-]+$/', $filename) === 1, 404);

        $document = EmployeeDocument::query()
            ->where('file_path', 'documents/'.$filename)
            ->orWhere('file_path', $filename)
            ->orWhere('file_path', 'like', '%/'.$filename)
            ->first();

        abort_unless($document, 404);

        return $this->streamEmployeeDocument($document, false);
    }

    private function findEmployeeDocument($id): EmployeeDocument
    {
        return EmployeeDocument::with('employee')->findOrFail($id);
    }

    private function streamEmployeeDocument(EmployeeDocument $document, bool $download)
    {
        $this->authorizeEmployeeDocumentAccess($document);

        $path = $this->resolveEmployeeDocumentPath($document->file_path);
        abort_unless($path, 404, 'الملف غير موجود على الخادم');

        $downloadName = $document->file_name ?: basename($path);
        $response = $download
            ? response()->download($path, $downloadName)
            : response()->file($path);

        $response->headers->set('X-Content-Type-Options', 'nosniff');

        return $response;
    }

    private function authorizeEmployeeDocumentAccess(EmployeeDocument $document): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user, 403);

        $employee = $document->employee;
        abort_unless($employee, 404);

        $canView = $user->can('الموظفون') || $user->can('ملف الموظف الشامل');
        abort_unless($canView, 403, 'ليس لديك صلاحية عرض مستندات الموظف');

        if (($user->role ?? null) === 'admin') {
            return;
        }

        $projectIds = $user->projects()->pluck('project_id')->all();
        abort_unless(
            !empty($projectIds) && in_array($employee->project_id, $projectIds),
            403,
            'غير مصرح لك بعرض هذا المستند'
        );
    }

    private function resolveEmployeeDocumentPath(?string $relative): ?string
    {
        if (!$relative) {
            return null;
        }

        $relative = ltrim(str_replace('\\', '/', $relative), '/');
        $relative = preg_replace('#^public/storage/#', '', $relative) ?? $relative;
        $relative = preg_replace('#^storage/#', '', $relative) ?? $relative;
        $basename = basename($relative);

        $candidates = array_filter([
            storage_path('app/public/'.$relative),
            storage_path('app/public/documents/'.$basename),
            public_path('storage/'.$relative),
            public_path('storage/documents/'.$basename),
            public_path('public/storage/'.$relative),
            public_path('public/storage/documents/'.$basename),
            public_path($relative),
        ]);

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * تحديث نوع المستند - باستخدام POST
     */
    public function updateDocumentType(Request $request, $id)
    {
        try {
            Log::info('📄 محاولة تحديث نوع المستند (POST)', [
                'document_id' => $id,
                'user_id' => Auth::id(),
                'user_name' => Auth::user()?->name,
                'ip' => $request->ip(),
                'type' => $request->input('type')
            ]);

            // ✅ البحث عن المستند
            $document = EmployeeDocument::find($id);
            
            if (!$document) {
                Log::warning('⚠️ المستند غير موجود', ['document_id' => $id]);
                return response()->json([
                    'success' => false,
                    'message' => 'المستند غير موجود'
                ], 404);
            }

            // ✅ التحقق من صحة البيانات
            $request->validate([
                'type' => 'nullable|string|max:255'
            ]);

            // ✅ تحديث النوع
            $document->type = $request->input('type');
            $document->save();

            Log::info('✅ تم تحديث نوع المستند بنجاح', [
                'document_id' => $document->id,
                'new_type' => $document->type
            ]);

            return response()->json([
                'success' => true,
                'message' => '✅ تم تحديث نوع المستند بنجاح',
                'data' => [
                    'id' => $document->id,
                    'type' => $document->type
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ خطأ في تحديث نوع المستند: ' . $e->getMessage(), [
                'document_id' => $id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => '❌ حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * تحديث وصف المستند - باستخدام POST
     */
    public function updateDocumentDescription(Request $request, $id)
    {
        try {
            Log::info('📄 محاولة تحديث وصف المستند (POST)', [
                'document_id' => $id,
                'user_id' => Auth::id(),
                'user_name' => Auth::user()?->name,
                'ip' => $request->ip()
            ]);

            // ✅ البحث عن المستند
            $document = EmployeeDocument::find($id);
            
            if (!$document) {
                Log::warning('⚠️ المستند غير موجود', ['document_id' => $id]);
                return response()->json([
                    'success' => false,
                    'message' => 'المستند غير موجود'
                ], 404);
            }

            // ✅ التحقق من صحة البيانات
            $request->validate([
                'description' => 'nullable|string|max:1000'
            ]);

            // ✅ تحديث الوصف
            $document->description = $request->input('description');
            $document->save();

            Log::info('✅ تم تحديث وصف المستند بنجاح', [
                'document_id' => $document->id
            ]);

            return response()->json([
                'success' => true,
                'message' => '✅ تم تحديث وصف المستند بنجاح',
                'data' => [
                    'id' => $document->id,
                    'description' => $document->description
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ خطأ في تحديث وصف المستند: ' . $e->getMessage(), [
                'document_id' => $id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => '❌ حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * حذف مستند - باستخدام POST مع _method=DELETE
     */
    public function destroyDocument(Request $request, $id)
    {
        try {
            Log::info('📄 محاولة حذف مستند (POST)', [
                'document_id' => $id,
                'user_id' => Auth::id(),
                'user_name' => Auth::user()?->name,
                'ip' => $request->ip()
            ]);

            $document = EmployeeDocument::findOrFail($id);
            $employeeId = $document->employee_id;

            // ✅ حذف الملف الفعلي
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
                Log::info('✅ تم حذف الملف الفعلي', ['path' => $document->file_path]);
            }

            // ✅ حذف سجل المستند
            $document->delete();

            Log::info('✅ تم حذف المستند بنجاح', ['document_id' => $id]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => '✅ تم حذف المستند بنجاح'
                ]);
            }

            return redirect()->route('employees.show', $employeeId)
                ->with('success', '✅ تم حذف المستند بنجاح');

        } catch (\Exception $e) {
            Log::error('❌ فشل حذف المستند: ' . $e->getMessage(), [
                'document_id' => $id
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => '❌ فشل حذف المستند: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', '❌ فشل حذف المستند: ' . $e->getMessage());
        }
    }

/**
 * تقرير النواقص في ملفات الموظفين
 */
public function missingDataReport(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (empty($projectIds)) {
        return redirect()->route('employees.index')
            ->with('error', 'غير مصرح لك بعرض هذا التقرير 🚫');
    }

    // ✅ جلب المشاريع المتاحة للمستخدم
    $projects = Project::whereIn('id', $projectIds)->get();

    // ✅ فلتر المشروع (اختيار واحد)
    $selectedProjectId = $request->get('project_id');
    $selectedProjectIds = [];
    
    if (!empty($selectedProjectId) && in_array($selectedProjectId, $projectIds)) {
        $selectedProjectIds = [$selectedProjectId];
    } else {
        $selectedProjectIds = $projectIds;
    }

    // ✅ استبعاد القوى التشغيلية
    $excludeOperational = $request->boolean('exclude_operational', false);
    
    // ✅ عرض الناقصة فقط
    $showOnlyWithMissing = $request->boolean('show_only_missing', true);
    
    // ✅ ترتيب النتائج
    $sortBy = $request->get('sort_by', 'name');

    // ✅ بناء الاستعلام
    $employeesQuery = Employee::with([
        'project',
        'department',
        'documents'
    ])
    ->whereIn('project_id', $selectedProjectIds)
    ->where('is_active', true); // فقط الموظفين النشطين

    // ✅ استبعاد القوى التشغيلية
    if ($excludeOperational) {
        $employeesQuery->whereHas('department', function($query) {
            $query->where('name', 'not like', '%قوى تشغيلية%')
                  ->where('name', 'not like', '%تشغيل%')
                  ->where('name', 'not like', '%عمليات%');
        });
    }

    $employees = $employeesQuery->orderBy('name', 'asc')->get();

    // ✅ تصنيف النواقص
    $missingData = $employees->map(function($employee) {
        // التحقق من البيانات المفقودة
        $missingFields = [];
        
        // 1. رقم الهاتف
        if (empty($employee->phone)) {
            $missingFields[] = 'رقم الهاتف';
        }
        
        // 2. الشهادة العلمية
        if (empty($employee->certificate)) {
            $missingFields[] = 'الشهادة العلمية';
        }
        
        // 3. الرقم الوطني / جواز السفر
        if (empty($employee->id_number)) {
            $missingFields[] = 'الرقم الوطني / جواز السفر';
        }
        
        // 4. العنوان
        if (empty($employee->address)) {
            $missingFields[] = 'العنوان';
        }
        
        // 5. تاريخ الميلاد
        if (empty($employee->birth_date)) {
            $missingFields[] = 'تاريخ الميلاد';
        }
        
        // 6. الجنسية
        if (empty($employee->nationality)) {
            $missingFields[] = 'الجنسية';
        }

        // ✅ التحقق من المستندات المفقودة
        $requiredDocuments = ['C.V', 'جواز سفر', 'شهادة تخرج', 'بطاقة حصر', 'عقد عمل'];
        
        // 🔥 استثناء: إذا كان الموظف ليبي (nationality = 'ليبيا')، لا نحتاج لبطاقة حصر
        $isLibyan = ($employee->nationality == 'ليبيا');
        
        // إذا كان الموظف ليبي، نستثني بطاقة الحصر من المستندات المطلوبة
        if ($isLibyan) {
            $requiredDocuments = array_diff($requiredDocuments, ['بطاقة حصر']);
        }
        
        $existingDocumentTypes = $employee->documents->pluck('type')->filter()->toArray();

        // ✅🔥 جديد: البطاقة الشخصية تغني عن جواز السفر (والعكس)
        $hasIdCard   = in_array('بطاقة شخصية', $existingDocumentTypes);
        $hasPassport = in_array('جواز سفر', $existingDocumentTypes);

        if ($hasIdCard || $hasPassport) {
            // عنده واحد منهم على الأقل → مش مطلوبين كمان
            $requiredDocuments = array_diff($requiredDocuments, ['جواز سفر', 'بطاقة شخصية']);
        }
        // لو مفيهوش ولا واحد → "جواز سفر" هيفضل في $requiredDocuments ويظهر كمفقود ✅

        $missingDocuments = array_diff($requiredDocuments, $existingDocumentTypes);

        return [
            'employee' => $employee,
            'missing_fields' => $missingFields,
            'missing_documents' => array_values($missingDocuments),
            'has_missing_fields' => count($missingFields) > 0,
            'has_missing_documents' => count($missingDocuments) > 0,
            'has_any_missing' => (count($missingFields) > 0 || count($missingDocuments) > 0),
            'total_missing' => count($missingFields) + count($missingDocuments),
            'existing_documents' => $existingDocumentTypes,
            'is_libyan' => $isLibyan,
        ];
    });

    // ✅ فلتر الموظفين الذين لديهم نواقص فقط
    if ($showOnlyWithMissing) {
        $missingData = $missingData->filter(function($item) {
            return $item['has_any_missing'];
        });
    }

    // ✅ ترتيب النتائج
    if ($sortBy === 'name') {
        $missingData = $missingData->sortBy(function($item) {
            return $item['employee']->name;
        });
    } elseif ($sortBy === 'missing_count') {
        $missingData = $missingData->sortByDesc(function($item) {
            return $item['total_missing'];
        });
    } elseif ($sortBy === 'project') {
        $missingData = $missingData->sortBy(function($item) {
            return $item['employee']->project->name ?? '';
        });
    } elseif ($sortBy === 'department') {
        $missingData = $missingData->sortBy(function($item) {
            return $item['employee']->department->name ?? '';
        });
    }

    // ✅ إحصائيات
    $stats = [
        'total_employees' => $employees->count(),
        'employees_with_missing' => $missingData->where('has_any_missing', true)->count(),
        'employees_with_missing_fields' => $missingData->where('has_missing_fields', true)->count(),
        'employees_with_missing_documents' => $missingData->where('has_missing_documents', true)->count(),
        'total_missing_fields' => $missingData->sum('total_missing'),
    ];

    // ✅ إحصائيات المستندات المفقودة (مع استثناء الليبيين من بطاقة الحصر)
    $documentStats = [
        'C.V' => $missingData->filter(function($item) {
            return in_array('C.V', $item['missing_documents']);
        })->count(),
        'جواز سفر' => $missingData->filter(function($item) {
            return in_array('جواز سفر', $item['missing_documents']);
        })->count(),
        'بطاقة شخصية' => $missingData->filter(function($item) {
            return in_array('بطاقة شخصية', $item['missing_documents']);
        })->count(),
        'شهادة تخرج' => $missingData->filter(function($item) {
            return in_array('شهادة تخرج', $item['missing_documents']);
        })->count(),
        'بطاقة حصر' => $missingData->filter(function($item) {
            // استثناء الموظفين الليبيين من إحصائية بطاقة الحصر
            if ($item['is_libyan']) {
                return false;
            }
            return in_array('بطاقة حصر', $item['missing_documents']);
        })->count(),
        'عقد عمل' => $missingData->filter(function($item) {
            return in_array('عقد عمل', $item['missing_documents']);
        })->count(),
    ];

    // ✅ إحصائيات الحقول المفقودة
    $fieldStats = [
        'رقم الهاتف' => $missingData->filter(function($item) {
            return in_array('رقم الهاتف', $item['missing_fields']);
        })->count(),
        'الشهادة العلمية' => $missingData->filter(function($item) {
            return in_array('الشهادة العلمية', $item['missing_fields']);
        })->count(),
        'الرقم الوطني / جواز السفر' => $missingData->filter(function($item) {
            return in_array('الرقم الوطني / جواز السفر', $item['missing_fields']);
        })->count(),
        'العنوان' => $missingData->filter(function($item) {
            return in_array('العنوان', $item['missing_fields']);
        })->count(),
        'تاريخ الميلاد' => $missingData->filter(function($item) {
            return in_array('تاريخ الميلاد', $item['missing_fields']);
        })->count(),
        'الجنسية' => $missingData->filter(function($item) {
            return in_array('الجنسية', $item['missing_fields']);
        })->count(),
    ];

    return view('employees.missing-data-report', compact(
        'employees',
        'missingData',
        'projects',
        'selectedProjectIds',
        'selectedProjectId',
        'excludeOperational',
        'showOnlyWithMissing',
        'sortBy',
        'stats',
        'documentStats',
        'fieldStats'
    ));
}

// في App\Http\Controllers\EmployeeController.php

public function saveReferenceNumber(Request $request)
{
    try {
        // ✅ التحقق من صحة البيانات
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'reference_number' => 'nullable|string|max:50',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        $employee = Employee::findOrFail($request->employee_id);

        // ✅ التحقق من الصلاحية
        if (!in_array($employee->project_id, $projectIds)) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بتعديل هذا الموظف'
            ], 403);
        }

        // ✅ حفظ رقم الإشاري
        $employee->reference_number = $request->reference_number;
        $employee->save();

        return response()->json([
            'success' => true,
            'message' => '✅ تم حفظ رقم الإشاري بنجاح',
            'data' => [
                'employee_id' => $employee->id,
                'reference_number' => $employee->reference_number
            ]
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => '❌ بيانات غير صالحة: ' . json_encode($e->errors())
        ], 422);
    } catch (\Exception $e) {
        \Log::error('❌ خطأ في حفظ رقم الإشاري: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => '❌ حدث خطأ: ' . $e->getMessage()
        ], 500);
    }
}


     

    /** 
     * عرض صفحة إخفاء الرواتب
     */ 
    public function showHideSalaryPage()
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->can('show_hidden_salary') ) {
            abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة');
        }
        
        $employees = Employee::with(['project', 'department'])
            ->where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();
        
        $totalEmployees = $employees->count();
        $hiddenCount = $employees->where('hide_salary', 1)->count();
        $visibleCount = $totalEmployees - $hiddenCount;
        
        return view('employees.hide-salary', compact(
            'employees', 
            'totalEmployees', 
            'hiddenCount', 
            'visibleCount'
        ));
    }

    /**
     * تحديث حالة إخفاء راتب موظف واحد
     */
    public function updateHiddenSalary(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->can('show_hidden_salary') ) {
            abort(403, 'غير مصرح لك بهذا الإجراء');
        }
        
        // التحقق من البيانات
        $request->validate([
            'action' => 'required|in:hide,show',
            'employee_id' => 'required|exists:employees,id',
        ]);

        $employeeId = $request->employee_id;
        $action = $request->action;

        Log::info('📝 تحديث إخفاء راتب', [
            'user_id' => $user->id,
            'employee_id' => $employeeId,
            'action' => $action
        ]);

        // البحث عن الموظف
        $employee = Employee::find($employeeId);
        
        if (!$employee) {
            return redirect()->back()->with('error', '⚠️ الموظف غير موجود');
        }

        // تحديث حالة الموظف
        if ($action === 'hide') {
            $employee->hide_salary = 1;
            $message = "✅ تم إخفاء راتب الموظف: {$employee->name}";
        } else {
            $employee->hide_salary = 0;
            $message = "✅ تم إظهار راتب الموظف: {$employee->name}";
        }
        
        $employee->save();

        Log::info('✅ تم تحديث الموظف', [
            'employee_id' => $employee->id,
            'hide_salary' => $employee->hide_salary
        ]);

        return redirect()->back()->with('success', $message);
    }

    /**
     * طريقة بديلة للتحديث (اختياري)
     */
    public function toggleEmployeeSalary(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->can('show_hidden_salary') ) {
            abort(403, 'غير مصرح لك بهذا الإجراء');
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $employee = Employee::find($request->employee_id);
        
        // تبديل الحالة
        $employee->hide_salary = !$employee->hide_salary;
        $employee->save();

        $status = $employee->hide_salary ? 'مخفي' : 'ظاهر';
        $message = "✅ تم تغيير حالة الموظف {$employee->name} إلى: {$status}";

        return redirect()->back()->with('success', $message);
    }
    
    
    /**
 * حفظ تقييم موظف واحد
 */
public function updateEvaluation(Request $request, Employee $employee)
{
    /** @var User $user */
    $user = Auth::user();

    // ✅ التحقق من الصلاحية على المشروع
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (!in_array($employee->project_id, $projectIds)) {
        return response()->json([
            'success' => false,
            'message' => 'غير مصرح لك بتعديل هذا الموظف 🚫',
        ], 403);
    }

    // ✅ التحقق من البيانات
    $validated = $request->validate([
        'importance_level' => 'nullable|in:critical,important,medium,low',
        'evaluation_notes' => 'nullable|string|max:2000',
    ]);

    // ✅ الحفظ
    $employee->importance_level = $validated['importance_level'] ?? null;
    $employee->evaluation_notes = $validated['evaluation_notes'] ?? null;
    $employee->save();

    return response()->json([
        'success' => true,
        'message' => '✅ تم حفظ التقييم بنجاح',
        'data'    => [
            'id'               => $employee->id,
            'importance_level' => $employee->importance_level,
            'evaluation_notes' => $employee->evaluation_notes,
        ],
    ]);
}

/**
 * حفظ تقييمات متعددة (Bulk)
 */
public function bulkUpdateEvaluations(Request $request)
{
    /** @var User $user */
    $user = Auth::user();

    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    // ✅ التحقق من البيانات
    $validated = $request->validate([
        'evaluations'              => 'required|array',
        'evaluations.*.id'         => 'required|integer|exists:employees,id',
        'evaluations.*.importance' => 'nullable|in:critical,important,medium,low',
        'evaluations.*.notes'      => 'nullable|string|max:2000',
    ]);

    $updated = 0;
    $skipped = 0;

    foreach ($validated['evaluations'] as $row) {
        $employee = Employee::find($row['id']);

        if (!$employee) {
            $skipped++;
            continue;
        }

        // ✅ التحقق من الصلاحية على المشروع
        if (!in_array($employee->project_id, $projectIds)) {
            $skipped++;
            continue;
        }

        $employee->importance_level = $row['importance'] ?? null;
        $employee->evaluation_notes = $row['notes'] ?? null;
        $employee->save();
        $updated++;
    }

    return response()->json([
        'success' => true,
        'message' => "✅ تم حفظ {$updated} تقييم بنجاح" . ($skipped > 0 ? " (تم تجاهل {$skipped})" : ''),
        'count'   => $updated,
        'skipped' => $skipped,
    ]);
}
    
public function evaluationReport(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (empty($projectIds)) {
        return redirect()->route('employees.index')
            ->with('error', 'غير مصرح لك بعرض هذا التقرير 🚫');
    }

    // ========== المشاريع ==========
    $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

    $selectedProjectIds = $request->get('project_ids', []);
    if (is_string($selectedProjectIds)) {
        $selectedProjectIds = explode(',', $selectedProjectIds);
    }
    $selectedProjectIds = array_values(array_filter($selectedProjectIds, function ($id) use ($projectIds) {
        return in_array($id, $projectIds);
    }));

    // ========== الأقسام ==========
    $allDepartments = Department::orderBy('name')->get();

    $selectedDepartmentIds = $request->get('department_ids', []);
    if (is_string($selectedDepartmentIds)) {
        $selectedDepartmentIds = explode(',', $selectedDepartmentIds);
    }
    $selectedDepartmentIds = array_values(array_filter($selectedDepartmentIds));

    // ========== فلاتر إضافية ==========
    $searchTerm       = $request->get('search', '');
    $importanceFilter = $request->get('importance_filter', 'all');
    $evaluationStatus = $request->get('evaluation_status', 'all');

    // ✅ صلاحية عرض الراتب المخفي
    $canViewHiddenSalary = $user->can('عرض المرتبات');

    // ========== متغيرات العرض ==========
    $selectedProjects        = collect();
    $employees               = collect();
    $employeesByDepartment   = collect();
    $employeesGroupedByDept  = [];
    $projectDepartments      = collect();

    // ✅ هل نعرض حسب الأقسام؟
    $shouldGroupByDept = false;

    $stats = [
        'total_employees' => 0,
        'critical'        => 0,
        'important'       => 0,
        'medium'          => 0,
        'low'             => 0,
        'unrated'         => 0,
        'rated'           => 0,
    ];

    // ========== جلب البيانات ==========
    if (!empty($selectedProjectIds)) {
        $selectedProjects = Project::whereIn('id', $selectedProjectIds)->get();

        if ($selectedProjects->isNotEmpty()) {

            $projectDepartments = Department::whereHas('employees', function ($q) use ($selectedProjectIds) {
                $q->whereIn('project_id', $selectedProjectIds)
                  ->where('is_active', true);
            })
            ->withCount(['employees' => function ($q) use ($selectedProjectIds) {
                $q->whereIn('project_id', $selectedProjectIds)
                  ->where('is_active', true);
            }])
            ->orderBy('name')
            ->get();

            $employeesQuery = Employee::with(['department', 'project'])
                ->whereIn('project_id', $selectedProjectIds)
                ->where('is_active', true);

            // فلتر الأقسام
            if (!empty($selectedDepartmentIds)) {
                $employeesQuery->where(function ($query) use ($selectedDepartmentIds) {
                    $hasSpecialFilter = false;
                    $hasDepartmentIds = false;

                    foreach ($selectedDepartmentIds as $deptId) {
                        if ($deptId === 'all') {
                            return;
                        } elseif ($deptId === 'operational') {
                            $query->orWhereHas('department', function ($q) {
                                $q->where('name', 'like', '%قوى تشغيلية%')
                                  ->orWhere('name', 'like', '%تشغيل%')
                                  ->orWhere('name', 'like', '%عمليات%');
                            });
                            $hasSpecialFilter = true;
                        } elseif ($deptId === 'non_operational') {
                            $query->orWhereHas('department', function ($q) {
                                $q->where('name', 'not like', '%قوى تشغيلية%')
                                  ->where('name', 'not like', '%تشغيل%')
                                  ->where('name', 'not like', '%عمليات%');
                            });
                            $hasSpecialFilter = true;
                        } else {
                            $hasDepartmentIds = true;
                        }
                    }

                    if ($hasDepartmentIds) {
                        $ids = array_filter($selectedDepartmentIds, function ($id) {
                            return !in_array($id, ['all', 'operational', 'non_operational']);
                        });
                        if (!empty($ids)) {
                            $hasSpecialFilter
                                ? $query->orWhereIn('department_id', $ids)
                                : $query->whereIn('department_id', $ids);
                        }
                    }
                });
            }

            // فلتر البحث
            if (!empty($searchTerm)) {
                $employeesQuery->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%")
                      ->orWhere('job_title', 'like', "%{$searchTerm}%")
                      ->orWhere('job_number', 'like', "%{$searchTerm}%");
                });
            }

            // فلتر مستوى الأهمية
            if ($importanceFilter !== 'all') {
                if ($importanceFilter === 'unrated') {
                    $employeesQuery->whereNull('importance_level');
                } else {
                    $employeesQuery->where('importance_level', $importanceFilter);
                }
            }

            // فلتر حالة التقييم
            if ($evaluationStatus === 'rated') {
                $employeesQuery->whereNotNull('importance_level');
            } elseif ($evaluationStatus === 'unrated') {
                $employeesQuery->whereNull('importance_level');
            }

            // ✅ الترتيب: المدير أولاً، ثم المشرف، ثم الباقي، ثم حسب الأهمية ثم الاسم
            $employees = $employeesQuery
                ->orderByRaw("
                    CASE
                        WHEN job_title LIKE 'مدير%' OR job_title LIKE '%مدير%' THEN 1
                        WHEN job_title LIKE 'مشرف%' OR job_title LIKE '%مشرف%' THEN 2
                        ELSE 3
                    END ASC
                ")
                ->orderByRaw("
                    CASE importance_level
                        WHEN 'critical' THEN 1
                        WHEN 'important' THEN 2
                        WHEN 'medium' THEN 3
                        WHEN 'low' THEN 4
                        ELSE 5
                    END ASC
                ")
                ->orderBy('name', 'asc')
                ->get();

            // ✅ التحكم في إظهار الراتب
            $employees = $employees->map(function ($employee) use ($canViewHiddenSalary) {
                if ($employee->hide_salary == 1 && !$canViewHiddenSalary) {
                    $employee->base_salary = null;
                    $employee->currency = null;
                    $employee->salary_hidden = true;
                    $employee->hidden_dots = '••••••••';
                } else {
                    $employee->salary_hidden = false;
                    $employee->hidden_dots = '';
                }
                return $employee;
            });

            // ========== الإحصائيات ==========
            $stats = [
                'total_employees' => $employees->count(),
                'critical'        => $employees->where('importance_level', 'critical')->count(),
                'important'       => $employees->where('importance_level', 'important')->count(),
                'medium'          => $employees->where('importance_level', 'medium')->count(),
                'low'             => $employees->where('importance_level', 'low')->count(),
                'unrated'         => $employees->whereNull('importance_level')->count(),
                'rated'           => $employees->whereNotNull('importance_level')->count(),
            ];

            // ✅ تجميع حسب الأقسام
            $employeesByDepartment = $employees->groupBy(function ($emp) {
                return $emp->department->name ?? 'بدون قسم';
            })->map(function ($group, $deptName) {
                return [
                    'name'      => $deptName,
                    'count'     => $group->count(),
                    'employees' => $group->values(),
                ];
            });

            // ✅ هل نعرض حسب الأقسام؟ (أكثر من قسم أو "جميع الأقسام")
            $shouldGroupByDept = count($selectedDepartmentIds) > 1
                || (count($selectedDepartmentIds) === 1 && in_array('all', $selectedDepartmentIds));

            // ✅ بناء مصفوفة الأقسام المرتبة (للفيو والطباعة)
            if ($shouldGroupByDept) {
                $grouped = [];
                foreach ($employeesByDepartment as $deptName => $deptData) {
                    // ✅ التعديل هنا: الترتيب حسب التقييم أولاً، ثم الدور، ثم الاسم
                    $sortedGroup = collect($deptData['employees'])->sortBy(function ($emp) {
                        $importanceOrder = match ($emp->importance_level) {
                            'critical'  => 1,
                            'important' => 2,
                            'medium'    => 3,
                            'low'       => 4,
                            default     => 5,
                        };

                        $title = $emp->job_title ?? '';
                        $roleOrder = 3;
                        if (str_contains($title, 'مدير')) {
                            $roleOrder = 1;
                        } elseif (str_contains($title, 'مشرف')) {
                            $roleOrder = 2;
                        }

                        // الترتيب: الأهمية أولاً، ثم الدور، ثم الاسم
                        return sprintf('%d-%d-%s', $importanceOrder, $roleOrder, $emp->name);
                    })->values();

                    $grouped[$deptName] = [
                        'name'      => $deptName,
                        'count'     => $sortedGroup->count(),
                        'employees' => $sortedGroup->all(),
                    ];
                }

                uksort($grouped, function ($a, $b) {
                    return strcmp($a, $b);
                });

                $employeesGroupedByDept = array_values($grouped);
            }
        }
    }

    return view('employees.evaluation-report', compact(
        'projects',
        'selectedProjects',
        'selectedProjectIds',
        'allDepartments',
        'selectedDepartmentIds',
        'projectDepartments',
        'employees',
        'employeesByDepartment',
        'employeesGroupedByDept',
        'shouldGroupByDept',
        'searchTerm',
        'importanceFilter',
        'evaluationStatus',
        'stats',
        'canViewHiddenSalary'
    ));
}

    private function companyHousings()
    {
        return Housing::query()
            ->with('project:id,name')
            ->active()
            ->orderBy('name')
            ->get();
    }

}
