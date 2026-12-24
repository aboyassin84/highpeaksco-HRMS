<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\DeviceAssignment;
use App\Models\DeviceClearanceRequest;
use App\Models\DeviceImage;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DeviceController extends Controller
{
    /**
     * الصفحة الرئيسية - عرض الأجهزة مع فلترة متعددة
     */
    public function index(Request $request)
    {
        $filters = $this->deviceListFilters($request);
        $userProjectIds = $filters['user_project_ids'];
        $projectIds = $filters['project_ids'];
        $types = $filters['types'];

        $projects = Project::where('is_active', true)
            ->whereIn('id', $userProjectIds)
            ->withCount(['devices' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('name')
            ->get(['id', 'name']);

        $query = $this->filteredDevicesQuery($filters);

        $stats = $this->calculateStatsFromQuery(clone $query);
        $typeStats = $this->calculateTypeStats(clone $query);

        $devices = $this->applyDeviceListEagerLoad(clone $query)
            ->orderByDesc('created_at')
            ->paginate(24)
            ->withQueryString();

        return view('devices.index', compact(
            'devices',
            'projects',
            'projectIds',
            'types',
            'stats',
            'typeStats'
        ));
    }

    public function printData(Request $request)
    {
        $filters = $this->deviceListFilters($request);
        $query = $this->filteredDevicesQuery($filters);

        $devices = $this->applyDeviceListEagerLoad($query)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'devices' => $devices->map(fn (Device $device) => $this->mapDeviceForPrint($device))->values(),
        ]);
    }
    
    public function printReceipt($deviceId, $assignmentId)
    {
        $device = Device::with(['project', 'assignments.employee'])->findOrFail($deviceId);
        $assignment = DeviceAssignment::with('employee')->findOrFail($assignmentId);
        
        return view('devices.receipt-print', compact('device', 'assignment'));
    }

    /**
     * طباعة إقرار تسليم الجهاز (عند الإرجاع)
     */
    public function printReturnReceipt($deviceId, $assignmentId)
    {
        $device = Device::with(['project'])->findOrFail($deviceId);
        $assignment = DeviceAssignment::with('employee')->findOrFail($assignmentId);
        
        return view('devices.return-receipt-print', compact('device', 'assignment'));
    }

    private function deviceListFilters(Request $request): array
    {
        $userProjectIds = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $projectIds = array_values(array_intersect(
            array_map('intval', (array) $request->input('project_ids', [])),
            $userProjectIds
        ));

        $singleProjectId = $request->filled('project_id') ? (int) $request->project_id : 0;
        if ($singleProjectId && in_array($singleProjectId, $userProjectIds, true) && empty($projectIds)) {
            $projectIds = [$singleProjectId];
        }

        $types = array_values(array_filter((array) $request->input('types', [])));

        return [
            'user_project_ids' => $userProjectIds,
            'project_ids' => $projectIds,
            'types' => $types,
            'status' => $request->input('status'),
            'search' => trim((string) $request->input('search', '')),
            'available_only' => $request->boolean('available_only'),
        ];
    }

    private function filteredDevicesQuery(array $filters)
    {
        $query = Device::query()
            ->where('is_active', true)
            ->whereIn('project_id', $filters['user_project_ids'] ?: [0]);

        if (!empty($filters['project_ids'])) {
            $query->whereIn('project_id', $filters['project_ids']);
        }

        if (!empty($filters['types'])) {
            $query->whereIn('type', $filters['types']);
        }

        if (!empty($filters['available_only'])) {
            $query->where('status', 'available');
        } elseif (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if ($filters['search'] !== '') {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhereHas('currentEmployee', function ($empQuery) use ($search) {
                        $empQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        return $query;
    }

    private function applyDeviceListEagerLoad($query)
    {
        return $query
            ->select([
                'id',
                'name',
                'type',
                'brand',
                'model',
                'serial_number',
                'project_id',
                'status',
                'current_employee_id',
                'assignment_date',
                'processor',
                'ram',
            ])
            ->with([
                'currentEmployee:id,name,photo',
                'currentAssignment',
                'primaryImage:id,device_id,image_path,is_primary',
                'project:id,name',
            ]);
    }

    private function mapDeviceForPrint(Device $device): array
    {
        return [
            'id' => $device->id,
            'name' => $device->name,
            'serial_number' => $device->serial_number,
            'brand' => $device->brand,
            'model' => $device->model ?? '',
            'project' => $device->project->name ?? '',
            'project_id' => $device->project_id,
            'status' => $device->status,
            'type' => $device->type,
            'type_name' => $device->type_name,
            'current_employee' => $device->holder_name ?? '',
            'has_image' => (bool) $device->primaryImage,
            'image_path' => $device->primaryImage->image_path ?? '',
            'assignment_date' => $device->assignment_date ? $device->assignment_date->format('Y-m-d') : '',
            'processor' => $device->processor ?? '',
            'ram' => $device->ram ?? '',
        ];
    }

    /**
     * حساب الإحصائيات
     */
    private function calculateStatsFromQuery($query)
    {
        $counts = (clone $query)
            ->reorder()
            ->select('status', DB::raw('COUNT(*) as aggregate'))
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return [
            'total' => (int) $counts->sum(),
            'assigned' => (int) ($counts['assigned'] ?? 0),
            'available' => (int) ($counts['available'] ?? 0),
            'maintenance' => (int) ($counts['maintenance'] ?? 0),
        ];
    }
    
    /**
     * حساب إحصائيات حسب نوع الجهاز
     */
    private function calculateTypeStats($query)
    {
        $typeStats = [
            'laptop' => [
                'count' => 0,
                'name' => 'لابتوب',
                'icon' => 'fa-laptop',
                'color' => 'primary',
                'assigned' => 0,
                'available' => 0,
                'maintenance' => 0,
            ],
            'desktop' => [
                'count' => 0,
                'name' => 'كمبيوتر مكتبي',
                'icon' => 'fa-computer',
                'color' => 'info',
                'assigned' => 0,
                'available' => 0,
                'maintenance' => 0,
            ],
            'all_in_one' => [
                'count' => 0,
                'name' => 'All in One',
                'icon' => 'fa-desktop',
                'color' => 'secondary',
                'assigned' => 0,
                'available' => 0,
                'maintenance' => 0,
            ],
            'printer' => [
                'count' => 0,
                'name' => 'طابعة',
                'icon' => 'fa-print',
                'color' => 'warning',
                'assigned' => 0,
                'available' => 0,
                'maintenance' => 0,
            ],
            'surveying' => [
                'count' => 0,
                'name' => 'جهاز مساحة',
                'icon' => 'fa-map-marked-alt',
                'color' => 'success',
                'assigned' => 0,
                'available' => 0,
                'maintenance' => 0,
            ],
            'other' => [
                'count' => 0,
                'name' => 'أخرى',
                'icon' => 'fa-tag',
                'color' => 'dark',
                'assigned' => 0,
                'available' => 0,
                'maintenance' => 0,
            ],
        ];

        $rows = (clone $query)
            ->reorder()
            ->select('type', 'status', DB::raw('COUNT(*) as aggregate'))
            ->groupBy('type', 'status')
            ->get();

        foreach ($rows as $row) {
            $typeKey = $row->type && isset($typeStats[$row->type]) ? $row->type : 'other';
            $count = (int) $row->aggregate;
            $typeStats[$typeKey]['count'] += $count;
            if (isset($typeStats[$typeKey][$row->status])) {
                $typeStats[$typeKey][$row->status] += $count;
            }
        }

        return $typeStats;
    }
    
    /**
     * حساب إحصائيات مشروع معين
     */
    private function calculateProjectStats($projectId)
    {
        $query = Device::where('is_active', true)
            ->where('project_id', $projectId);
        
        return [
            'total' => $query->count(),
            'assigned' => $query->clone()->where('status', 'assigned')->count(),
            'available' => $query->clone()->where('status', 'available')->count(),
            'maintenance' => $query->clone()->where('status', 'maintenance')->count(),
        ];
    }

    /**
     * عرض الأجهزة المتاحة
     */
    public function available(Request $request)
    {
        $userProjectIds = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $query = Device::query()->where('status', 'available')->whereIn('project_id', $userProjectIds);

        if ($request->filled('project_id') && in_array((int) $request->project_id, $userProjectIds, true)) {
            $query->where('project_id', (int) $request->project_id);
        }

        $devices = $query
            ->select(['id', 'name', 'type', 'brand', 'model', 'serial_number', 'project_id', 'processor', 'ram', 'status'])
            ->with([
                'project:id,name',
                'primaryImage:id,device_id,image_path,is_primary',
            ])
            ->orderBy('name')
            ->paginate(24)
            ->withQueryString();

        $projects = Project::whereIn('id', $userProjectIds)
            ->withCount(['devices' => function ($query) {
                $query->where('status', 'available');
            }])->orderBy('name')->get(['id', 'name']);

        $projects->each(function ($project) {
            $project->available_devices_count = $project->devices_count;
        });

        $currentProject = $request->filled('project_id')
            ? Project::whereIn('id', $userProjectIds)->find($request->project_id)
            : null;

        return view('devices.available', compact(
            'devices',
            'projects',
            'currentProject'
        ));
    }

    public function searchAssignableEmployees(Request $request)
    {
        $userProjectIds = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $projectId = $request->integer('project_id');
        $search = trim((string) $request->query('q', ''));

        $query = Employee::query()
            ->where('is_active', true)
            ->whereIn('project_id', $userProjectIds)
            ->with('project:id,name');

        if ($projectId && in_array($projectId, $userProjectIds, true)) {
            $query->where('project_id', $projectId);
        }

        if ($search !== '') {
            $query->where(function ($inner) use ($search) {
                $inner->where('name', 'like', '%' . $search . '%')
                    ->orWhere('job_number', 'like', '%' . $search . '%');
            });
        }

        $employees = $query->orderBy('name')->limit(40)->get(['id', 'name', 'job_number', 'project_id', 'job_title']);

        return response()->json([
            'results' => $employees->map(function ($employee) {
                $projectName = $employee->project->name ?? '';

                return [
                    'id' => $employee->id,
                    'text' => trim($employee->name
                        . ($employee->job_number ? ' — ' . $employee->job_number : '')
                        . ($projectName !== '' ? ' — ' . $projectName : '')
                        . ($employee->job_title ? ' — ' . $employee->job_title : '')),
                    'project_id' => $employee->project_id,
                    'project_name' => $projectName,
                ];
            })->values(),
        ]);
    }

    public function availableForEmployee(Request $request)
    {
        $request->validate([
            'employee_id' => 'nullable|integer|exists:employees,id',
            'project_id' => 'nullable|integer',
        ]);

        $userProjectIds = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $projectId = (int) $request->input('project_id');
        $projectName = '';

        if ($request->filled('employee_id')) {
            $employee = Employee::with('project')->findOrFail($request->employee_id);
            if (! in_array((int) $employee->project_id, $userProjectIds, true)) {
                return response()->json(['message' => 'غير مصرح'], 403);
            }
            $projectId = (int) $employee->project_id;
            $projectName = $employee->project->name ?? '';
        } elseif ($projectId && in_array($projectId, $userProjectIds, true)) {
            $projectName = Project::where('id', $projectId)->value('name') ?? '';
        } else {
            return response()->json(['message' => 'حدد الموظف أو المشروع'], 422);
        }

        $devices = Device::where('status', 'available')
            ->where('project_id', $projectId)
            ->orderBy('name')
            ->get(['id', 'name', 'serial_number', 'brand', 'model']);

        return response()->json([
            'project' => $projectName,
            'devices' => $devices,
        ]);
    }

    /**
     * صفحة الأرشيف
     */
    public function archive(Request $request)
    {
        $userProjectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projectId = $request->get('project_id');
        if ($projectId && !in_array((int) $projectId, array_map('intval', $userProjectIds))) {
            $projectId = null;
        }

        $assignments = DeviceAssignment::with(['device', 'employee'])
            ->whereNotNull('return_date')
            ->whereHas('device', function ($q) use ($userProjectIds) {
                $q->whereIn('project_id', $userProjectIds);
            })
            ->when($projectId, function ($query) use ($projectId) {
                return $query->whereHas('device', function ($q) use ($projectId) {
                    $q->where('project_id', $projectId);
                });
            })
            ->orderBy('return_date', 'desc')
            ->get();

        $projects = Project::where('is_active', true)
            ->whereIn('id', $userProjectIds)
            ->get();
        $currentProject = $projectId ? Project::find($projectId) : null;

        return view('devices.archive', compact('assignments', 'projects', 'currentProject'));
    }

    /**
     * عرض تفاصيل جهاز معين
     */
    public function show($id)
    {
        $device = Device::with([
            'project',
            'currentEmployee.department',
            'currentAssignment',
            'assignments.employee',
            'images',
            'creator',
            'updater'
        ])->findOrFail($id);

        $assignments = $device->assignments()->orderBy('assignment_date', 'desc')->get();
        $images = $device->images()->orderBy('is_primary', 'desc')->get();

        return view('devices.show', compact('device', 'assignments', 'images'));
    }

    /**
     * صفحة إضافة جهاز جديد
     */
    public function create()
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();
        return view('devices.create', compact('projects'));
    }

    /**
     * حفظ جهاز جديد
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:laptop,desktop,all_in_one,printer,surveying,other',
            'brand' => 'required|string|max:100',
            'model' => 'nullable|string|max:100',
            'serial_number' => 'required|string|unique:devices,serial_number',
            'project_id' => 'required|exists:projects,id',
            'specifications' => 'nullable|string',
            'purchase_date' => 'nullable|date',
            'warranty_expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            
            // الحقول القديمة لمواصفات الكمبيوتر
            'processor' => 'nullable|string|max:255',
            'ram' => 'nullable|string|max:100',
            'storage' => 'nullable|string|max:100',
            'graphics' => 'nullable|string|max:100',
            'screen' => 'nullable|string|max:100',
            
            // الحقول القديمة للطابعة
            'printer_type' => 'nullable|in:laser,inkjet',
            'printer_color' => 'nullable|in:color,monochrome',
            
            // حقل جهاز المساحة
            'surveying_type' => 'nullable|string|max:100',
            
            // ===== ✅ الحقول الجديدة =====
            'has_tripod' => 'nullable|boolean',
            'has_prism' => 'nullable|boolean',
            'accessories' => 'nullable|string|max:255',
            
            // الحقول الجديدة للمواصفات الديناميكية
            'specs' => 'nullable|array',
            'specs.*.label' => 'nullable|string|max:255',
            'specs.*.value' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // معالجة المواصفات الديناميكية (JSON)
            $specifications = null;
            if ($request->has('specs') && is_array($request->specs)) {
                // فلترة المواصفات الفارغة
                $specs = array_filter($request->specs, function($spec) {
                    return !empty($spec['label']) || !empty($spec['value']);
                });
                if (!empty($specs)) {
                    $specifications = json_encode(array_values($specs), JSON_UNESCAPED_UNICODE);
                }
            } elseif ($request->specifications) {
                // إذا كانت نص عادي (للتوافق مع النظام القديم)
                $specifications = $request->specifications;
            }

            // إنشاء الجهاز
            $device = Device::create([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'brand' => $validated['brand'],
                'model' => $validated['model'],
                'serial_number' => $validated['serial_number'],
                'project_id' => $validated['project_id'],
                'specifications' => $specifications,
                'status' => 'available',
                'purchase_date' => $validated['purchase_date'],
                'warranty_expiry_date' => $validated['warranty_expiry_date'],
                'notes' => $validated['notes'],
                'is_active' => true,
                
                // الحقول القديمة (للتوافق مع الأنواع الأخرى)
                'processor' => $validated['processor'] ?? null,
                'ram' => $validated['ram'] ?? null,
                'storage' => $validated['storage'] ?? null,
                'graphics' => $validated['graphics'] ?? null,
                'screen' => $validated['screen'] ?? null,
                'printer_type' => $validated['printer_type'] ?? null,
                'printer_color' => $validated['printer_color'] ?? null,
                
                // حقل جهاز المساحة
                'surveying_type' => $validated['surveying_type'] ?? null,
                
                // ===== ✅ الحقول الجديدة =====
                'has_tripod' => $request->has('has_tripod') ? 1 : 0,
                'has_prism' => $request->has('has_prism') ? 1 : 0,
                'accessories' => $validated['accessories'] ?? null,
                
                // تسجيل من قام بالإنشاء
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            // رفع الصور إذا وجدت
            if ($request->hasFile('images')) {
                $this->uploadImages($device, $request->file('images'));
            }

            DB::commit();

            return redirect()->route('devices.show', $device->id)
                ->with('success', 'تم إضافة الجهاز بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء إضافة الجهاز: ' . $e->getMessage());
        }
    }

    /**
     * صفحة تعديل جهاز
     */
    public function edit($id)
    {
        $device = Device::with(['project', 'images'])->findOrFail($id);
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        if ($device->project_id && !in_array((int) $device->project_id, array_map('intval', $projectIds))) {
            abort(403);
        }
        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();

        return view('devices.edit', compact('device', 'projects'));
    }

    /**
     * تحديث معلومات الجهاز
     */
    public function update(Request $request, $id)
    {
        $device = Device::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:laptop,desktop,all_in_one,printer,surveying,other',
            'brand' => 'required|string|max:100',
            'model' => 'nullable|string|max:100',
            'serial_number' => 'required|string|unique:devices,serial_number,' . $device->id,
            'project_id' => 'required|exists:projects,id',
            'specifications' => 'nullable|string',
            'purchase_date' => 'nullable|date',
            'warranty_expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
            
            // الحقول القديمة
            'processor' => 'nullable|string|max:255',
            'ram' => 'nullable|string|max:100',
            'storage' => 'nullable|string|max:100',
            'graphics' => 'nullable|string|max:100',
            'screen' => 'nullable|string|max:100',
            'printer_type' => 'nullable|in:laser,inkjet',
            'printer_color' => 'nullable|in:color,monochrome',
            
            // حقل جهاز المساحة
            'surveying_type' => 'nullable|string|max:100',
            
            // ===== ✅ الحقول الجديدة =====
            'has_tripod' => 'nullable|boolean',
            'has_prism' => 'nullable|boolean',
            'accessories' => 'nullable|string|max:255',
            
            // الحقول الجديدة للمواصفات الديناميكية
            'specs' => 'nullable|array',
            'specs.*.label' => 'nullable|string|max:255',
            'specs.*.value' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // معالجة المواصفات الديناميكية (JSON)
            $specifications = null;
            if ($request->has('specs') && is_array($request->specs)) {
                $specs = array_filter($request->specs, function($spec) {
                    return !empty($spec['label']) || !empty($spec['value']);
                });
                if (!empty($specs)) {
                    $specifications = json_encode(array_values($specs), JSON_UNESCAPED_UNICODE);
                }
            } elseif ($request->specifications) {
                $specifications = $request->specifications;
            }

            // تحديث الجهاز
            $device->update([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'brand' => $validated['brand'],
                'model' => $validated['model'],
                'serial_number' => $validated['serial_number'],
                'project_id' => $validated['project_id'],
                'specifications' => $specifications,
                'purchase_date' => $validated['purchase_date'],
                'warranty_expiry_date' => $validated['warranty_expiry_date'],
                'notes' => $validated['notes'],
                
                // الحقول القديمة
                'processor' => $validated['processor'] ?? null,
                'ram' => $validated['ram'] ?? null,
                'storage' => $validated['storage'] ?? null,
                'graphics' => $validated['graphics'] ?? null,
                'screen' => $validated['screen'] ?? null,
                'printer_type' => $validated['printer_type'] ?? null,
                'printer_color' => $validated['printer_color'] ?? null,
                
                // حقل جهاز المساحة
                'surveying_type' => $validated['surveying_type'] ?? null,
                
                // ===== ✅ الحقول الجديدة =====
                'has_tripod' => $request->has('has_tripod') ? 1 : 0,
                'has_prism' => $request->has('has_prism') ? 1 : 0,
                'accessories' => $validated['accessories'] ?? null,
                
                // تسجيل من قام بالتعديل
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            return redirect()->route('devices.show', $device->id)
                ->with('success', 'تم تحديث الجهاز بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء تحديث الجهاز: ' . $e->getMessage());
        }
    }

    /**
     * تعيين جهاز لموظف
     */
    public function assign(Request $request, $id)
    {
        $validated = $request->validate([
            'assignee_type' => 'required|in:employee,external',
            'employee_id' => 'required_if:assignee_type,employee|nullable|exists:employees,id',
            'external_name' => 'required_if:assignee_type,external|nullable|string|max:255',
            'external_title' => 'required_if:assignee_type,external|nullable|string|max:255',
            'assignment_reason' => 'required_if:assignee_type,external|nullable|string|max:1000',
            'assignment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $device = Device::findOrFail($id);
        $userProjectIds = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        if (! in_array((int) $device->project_id, $userProjectIds, true)) {
            return back()->with('error', 'ليس لديك صلاحية على هذا المشروع');
        }

        if (!$device->is_available) {
            return back()->with('error', 'الجهاز غير متاح للتعيين');
        }

        $isExternal = $validated['assignee_type'] === 'external';
        $employee = null;

        if (! $isExternal) {
            $employee = Employee::findOrFail($validated['employee_id']);
            if (! in_array((int) $employee->project_id, $userProjectIds, true)) {
                return back()->with('error', 'ليس لديك صلاحية على مشروع هذا الموظف');
            }
            if ((int) $device->project_id !== (int) $employee->project_id) {
                return back()->with('error', 'لا يمكن تعيين الجهاز لموظف من مشروع مختلف');
            }
        }

        DB::beginTransaction();
        try {
            $device->update([
                'status' => 'assigned',
                'current_employee_id' => $isExternal ? null : $employee->id,
                'assignment_date' => $validated['assignment_date'],
                'return_date' => null,
                'updated_by' => auth()->id(),
            ]);

            DeviceAssignment::create([
                'device_id' => $device->id,
                'employee_id' => $isExternal ? null : $employee->id,
                'assignee_type' => $validated['assignee_type'],
                'external_name' => $isExternal ? $validated['external_name'] : null,
                'external_title' => $isExternal ? $validated['external_title'] : null,
                'assignment_reason' => $validated['assignment_reason'] ?? $validated['notes'] ?? null,
                'assignment_date' => $validated['assignment_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('devices.index', ['project_id' => $device->project_id])
                ->with('success', $isExternal
                    ? 'تم تسليم الجهاز كعهدة لشخص من خارج الشركة'
                    : 'تم تعيين الجهاز بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء التعيين: ' . $e->getMessage());
        }
    }

    /**
     * تسليم جهاز من موظف
     */
    public function return(Request $request, $id)
    {
        $validated = $request->validate([
            'return_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $device = Device::findOrFail($id);

        // التحقق أن الجهاز مستخدم حالياً
        if (!$device->is_assigned) {
            return back()->with('error', 'الجهاز غير مستخدم حالياً');
        }

        $holderEmployeeId = (int) ($device->current_employee_id ?: 0);

        DB::beginTransaction();
        try {
            // تحديث آخر تعيين
            $lastAssignment = DeviceAssignment::where('device_id', $device->id)
                ->whereNull('return_date')
                ->first();

            if ($lastAssignment) {
                $lastAssignment->update([
                    'return_date' => $validated['return_date'],
                    'notes' => $validated['notes'],
                ]);
            }

            // تحديث الجهاز
            $device->update([
                'status' => 'available',
                'current_employee_id' => null,
                'return_date' => $validated['return_date'],
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            $message = 'تم تسليم الجهاز بنجاح';
            if ($holderEmployeeId > 0) {
                try {
                    $open = DeviceClearanceRequest::query()
                        ->where('employee_id', $holderEmployeeId)
                        ->where('status', 'open')
                        ->latest()
                        ->first();
                    if ($open) {
                        $left = $open->remainingDevices();
                        if ($left->isEmpty()) {
                            $open->update([
                                'status' => 'done',
                                'result' => 'تم استلام العهدة تلقائياً بعد تسليم آخر جهاز',
                                'resolved_by' => auth()->id(),
                                'resolved_at' => now(),
                            ]);
                            $message = 'تم تسليم الجهاز، وتأكيد استلام طلب إخلاء العهدة تلقائياً.';
                        } else {
                            $message = 'تم تسليم الجهاز. يتبقى '.$left->count().' جهاز على طلب إخلاء العهدة.';
                        }
                    }
                } catch (\Throwable $e) {
                }
            }

            return redirect()->route('devices.index', ['project_id' => $device->project_id])
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء التسليم: ' . $e->getMessage());
        }
    }

    /**
     * حذف جهاز
     */
    public function destroy($id)
    {
        try {
            $device = Device::findOrFail($id);

            // التحقق من عدم وجود تعيينات حالية
            if ($device->is_assigned) {
                return response()->json([
                    'error' => 'لا يمكن حذف جهاز مستخدم حالياً. قم بتسليمه أولاً.'
                ], 400);
            }

            DB::beginTransaction();
            
            // حذف الصور من التخزين
            foreach ($device->images as $image) {
                $imagePath = $image->image_path;
                $storagePath = str_replace('public/', '', $imagePath);
                if (Storage::disk('public')->exists($storagePath)) {
                    Storage::disk('public')->delete($storagePath);
                }
                $image->delete();
            }

            // حذف سجلات التعيين
            $device->assignments()->delete();

            // حذف الجهاز
            $device->delete();

            DB::commit();

            return response()->json([
                'success' => 'تم حذف الجهاز بنجاح',
                'redirect' => route('devices.index')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'حدث خطأ أثناء حذف الجهاز: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * رفع الصور للجهاز
     */
    private function uploadImages($device, $images)
    {
        $isFirst = true;

        foreach ($images as $image) {
            // إنشاء اسم فريد للصورة
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $path = 'devices/' . $device->id;

            // حفظ الصورة الأصلية فقط (بدون thumbnail)
            $imagePath = $image->storeAs($path, $imageName, 'public');

            // حفظ معلومات الصورة في قاعدة البيانات
            DeviceImage::create([
                'device_id' => $device->id,
                'image_path' => $imagePath,
                'image_name' => $image->getClientOriginalName(),
                'is_primary' => $isFirst, // أول صورة تكون رئيسية
            ]);

            $isFirst = false;
        }
    }

    /**
     * تحديد صورة كرئيسية
     */
    public function setPrimaryImage(Request $request, $deviceId, $imageId)
    {
        $image = DeviceImage::where('device_id', $deviceId)->findOrFail($imageId);

        DB::beginTransaction();
        try {
            // إلغاء تحديد جميع الصور كرئيسية
            DeviceImage::where('device_id', $deviceId)
                ->update(['is_primary' => false]);

            // تحديد الصورة المطلوبة كرئيسية
            $image->update(['is_primary' => true]);

            DB::commit();

            return back()->with('success', 'تم تحديد الصورة كرئيسية بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء تحديث الصورة الرئيسية');
        }
    }

    /**
     * حذف صورة
     */
    public function deleteImage(Request $request, $deviceId, $imageId)
    {
        try {
            \Log::info('=== بدء حذف الصورة ===');
            \Log::info('deviceId: ' . $deviceId . ', imageId: ' . $imageId);
            
            // التحقق من وجود الجهاز
            $device = Device::find($deviceId);
            if (!$device) {
                \Log::error('الجهاز غير موجود: ' . $deviceId);
                return response()->json(['error' => 'الجهاز غير موجود'], 404);
            }
            
            // الحصول على الصورة
            $image = DeviceImage::where('device_id', $deviceId)->find($imageId);
            if (!$image) {
                \Log::error('الصورة غير موجودة: ' . $imageId . ' للجهاز: ' . $deviceId);
                return response()->json(['error' => 'الصورة غير موجودة'], 404);
            }
            
            \Log::info('الصورة موجودة: ' . $image->id);
            \Log::info('مسار الصورة في DB: ' . $image->image_path);

            // التحقق من عدم حذف الصورة الرئيسية الوحيدة
            if ($image->is_primary) {
                $otherImages = DeviceImage::where('device_id', $deviceId)
                    ->where('id', '!=', $imageId)
                    ->count();

                if ($otherImages == 0) {
                    \Log::warning('محاولة حذف الصورة الرئيسية الوحيدة');
                    return response()->json([
                        'error' => 'لا يمكن حذف الصورة الرئيسية الوحيدة'
                    ], 400);
                }
            }

            DB::beginTransaction();
            
            // الحصول على المسار الكامل للصورة كما تم تخزينه
            $imagePath = $image->image_path;
            
            // طريقة أكثر موثوقية لحذف الصورة
            \Log::info('المسار الأصلي للصورة: ' . $imagePath);
            
            // إزالة 'public/' من البداية إذا كانت موجودة
            $storagePath = $imagePath;
            if (str_starts_with($imagePath, 'public/')) {
                $storagePath = substr($imagePath, 7); // إزالة 'public/'
            }
            
            // الحذف باستخدام Storage
            if (Storage::disk('public')->exists($storagePath)) {
                \Log::info('حذف من Storage - المسار: ' . $storagePath);
                Storage::disk('public')->delete($storagePath);
            } else {
                \Log::warning('الملف غير موجود في Storage: ' . $storagePath);
                
                // محاولة أخرى - حذف مباشرة من public/storage
                $absolutePath = public_path('storage/' . $storagePath);
                if (file_exists($absolutePath)) {
                    \Log::info('حذف من public/storage: ' . $absolutePath);
                    unlink($absolutePath);
                } else {
                    \Log::warning('الملف غير موجود في public/storage أيضاً');
                }
            }

            // حفظ معلومات قبل الحذف
            $wasPrimary = $image->is_primary;
            $deviceId = $image->device_id;
            
            // حذف من قاعدة البيانات
            $image->delete();
            \Log::info('تم حذف سجل الصورة من قاعدة البيانات');

            // إذا كانت الصورة الرئيسية، تعيين صورة أخرى كرئيسية
            if ($wasPrimary) {
                $newPrimary = DeviceImage::where('device_id', $deviceId)->first();
                if ($newPrimary) {
                    $newPrimary->update(['is_primary' => true]);
                    \Log::info('تم تعيين صورة رئيسية جديدة: ' . $newPrimary->id);
                }
            }

            DB::commit();
            \Log::info('=== تم حذف الصورة بنجاح ===');

            return response()->json([
                'success' => 'تم حذف الصورة بنجاح'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('خطأ في حذف الصورة', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'حدث خطأ أثناء حذف الصورة: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * رفع صور إضافية للجهاز
     */
    public function uploadMoreImages(Request $request, $id)
    {
        $validated = $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $device = Device::findOrFail($id);

        try {
            $this->uploadImages($device, $request->file('images'));
            return back()->with('success', 'تم رفع الصور بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء رفع الصور');
        }
    }
}