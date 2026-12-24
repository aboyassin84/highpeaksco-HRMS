<?php

namespace App\Http\Controllers\ContainerSystem;

use App\Http\Controllers\Controller;
use App\Models\ContainerSystem\Container;
use App\Models\ContainerSystem\ContainerSpecification;
use App\Models\ContainerSystem\ContainerLocation;
use App\Models\ContainerSystem\ContentCategory;
use App\Models\ContainerSystem\DefaultItem;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\ContainerSystem\ContainerImage;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image; // composer require intervention/image


class ContainerController extends Controller
{
    
    
    /**
     * عرض قائمة الحاويات مع فلترة
     */
    /**
 * عرض قائمة الحاويات مع فلترة وترتيب حسب المشروع
 */
public function index(Request $request)
{
    $query = Container::with(['currentLocation.project', 'primaryImage'])
        ->withCount('contents')
        ->withSum('contents', 'quantity');

    // ✅ فلترة بالبحث - مع تحديد اسم الجدول
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('containers.name', 'like', "%{$search}%")
              ->orWhere('containers.code', 'like', "%{$search}%")
              ->orWhere('containers.barcode', 'like', "%{$search}%")
              ->orWhere('containers.description', 'like', "%{$search}%");
        });
    }

    // ✅ فلترة بالنوع - مع تحديد اسم الجدول
    if ($request->has('type') && !empty($request->type)) {
        $query->where('containers.type', $request->type);
    }

    // ✅ فلترة بالحالة - مع تحديد اسم الجدول
    if ($request->has('status') && !empty($request->status)) {
        $query->where('containers.status', $request->status);
    }

    // ✅ فلترة بنوع الوحدة (حاوية / تريلة)
    if ($request->has('container_type') && !empty($request->container_type)) {
        $query->where('containers.container_type', $request->container_type);
    }

    $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
    $query->where(function ($q) use ($projectIds) {
        $q->whereHas('currentLocation', function ($lq) use ($projectIds) {
            $lq->whereIn('project_id', $projectIds);
        })->orWhereDoesntHave('currentLocation');
    });

    // فلترة بالمشروع
    if ($request->has('project_id') && !empty($request->project_id)
        && in_array((int) $request->project_id, array_map('intval', $projectIds))) {
        $query->whereHas('currentLocation', function($q) use ($request) {
            $q->where('project_id', $request->project_id);
        });
    }

    // الترتيب
    $sort = $request->get('sort', 'project');
    
    // ✅ إضافة leftJoin فقط عند الحاجة لتجنب التكرار
    $needsProjectJoin = in_array($sort, ['project', 'project_desc']);
    
    if ($needsProjectJoin) {
        $query->leftJoin('container_locations', function($join) {
                $join->on('containers.id', '=', 'container_locations.container_id')
                     ->whereNull('container_locations.end_date');
            })
            ->leftJoin('projects', 'container_locations.project_id', '=', 'projects.id')
            ->select('containers.*');
    }
    
    switch ($sort) {
        case 'oldest':
            $query->orderBy('containers.created_at', 'asc');
            break;

        case 'newest':
            $query->orderBy('containers.created_at', 'desc');
            break;

        case 'name':
            $query->orderBy('containers.name', 'asc');
            break;

        case 'name_desc':
            $query->orderBy('containers.name', 'desc');
            break;

        case 'project_desc':
            $query->orderBy('projects.name', 'desc')
                  ->orderBy('containers.name', 'asc');
            break;

        case 'project':
        default:
            $query->orderByRaw('CASE WHEN projects.name IS NULL THEN 1 ELSE 0 END')
                  ->orderBy('projects.name', 'asc')
                  ->orderBy('containers.name', 'asc');
            break;
    }

    $containers = $query->get();

    // تجميع الحاويات حسب المشروع للعرض
    $groupedContainers = [];
    $containersWithoutProject = [];

    foreach ($containers as $container) {
        $projectName = $container->currentLocation && $container->currentLocation->project 
            ? $container->currentLocation->project->name 
            : 'بدون مشروع';
        
        if ($projectName === 'بدون مشروع') {
            $containersWithoutProject[] = $container;
        } else {
            if (!isset($groupedContainers[$projectName])) {
                $groupedContainers[$projectName] = [];
            }
            $groupedContainers[$projectName][] = $container;
        }
    }

    // ترتيب المشاريع أبجدياً
    ksort($groupedContainers);

    $projects = Project::where('is_active', true)
        ->whereIn('id', $projectIds)
        ->orderBy('name')
        ->get();

    return view('container_system.containers.index', compact('containers', 'projects', 'groupedContainers', 'containersWithoutProject', 'sort'));
}

    public function totals(Request $request)
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();

        $selectedProjectId = (int) $request->query('project_id', 0);
        if ($selectedProjectId && !in_array($selectedProjectId, $projectIds, true)) {
            $selectedProjectId = 0;
        }

        $selectedProject = $selectedProjectId
            ? $projects->firstWhere('id', $selectedProjectId)
            : null;

        $containers = collect();
        $itemTotals = collect();
        $containerCount = 0;
        $totalPieces = 0;

        if ($selectedProject) {
            $containers = Container::with(['contents:id,container_id,name,quantity,status'])
                ->whereHas('currentLocation', function ($query) use ($selectedProjectId) {
                    $query->where('project_id', $selectedProjectId)->whereNull('end_date');
                })
                ->orderBy('name')
                ->get();

            $itemMap = [];
            foreach ($containers as $container) {
                $pieces = (int) $container->contents->sum('quantity');
                $container->setAttribute('pieces_count', $pieces);
                $totalPieces += $pieces;

                foreach ($container->contents as $content) {
                    $name = trim((string) $content->name);
                    if ($name === '') {
                        $name = 'بدون اسم';
                    }
                    $itemMap[$name] = ($itemMap[$name] ?? 0) + (int) $content->quantity;
                }
            }

            arsort($itemMap);
            $itemTotals = collect($itemMap)->map(function ($qty, $name) {
                return ['name' => $name, 'quantity' => $qty];
            })->values();
            $containerCount = $containers->count();
        }

        return view('container_system.containers.totals', compact(
            'projects',
            'selectedProjectId',
            'selectedProject',
            'containers',
            'itemTotals',
            'containerCount',
            'totalPieces'
        ));
    }

    /**
     * عرض نموذج إضافة حاوية جديدة
     */
    public function create()
    {
        $categories = ContentCategory::where('is_active', true)->get();
        $defaultItems = DefaultItem::with('category')->where('is_active', true)->get();
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();

        return view('container_system.containers.create', compact('categories', 'defaultItems', 'projects'));
    }

    /**
     * تخزين حاوية جديدة
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:containers,code',
            'description' => 'nullable|string',
            'container_type' => 'required|in:container,trailer', // ✅ جديد: نوع الوحدة
            'type' => 'required|string',
            'rooms_count' => 'required|integer|min:1',
            'length' => 'nullable|numeric',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'has_bathroom' => 'boolean',
            'has_kitchen' => 'boolean',
            'manufacturer' => 'nullable|string',
            'material' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'project_id' => 'nullable|exists:projects,id',
            'location_details' => 'nullable|string',
            'status' => 'required|in:active,inactive,maintenance',
            
            // تفاصيل الحمام
            'bathroom_type' => 'nullable|string',
            'bathroom_shower_type' => 'nullable|string',
            'bathroom_heating_type' => 'nullable|string',
            'bathroom_plumbing_status' => 'nullable|string',
            'bathroom_last_maintenance' => 'nullable|date',
            'bathroom_notes' => 'nullable|string',
            
            // تفاصيل المطبخ
            'kitchen_type' => 'nullable|string',
            'kitchen_stove_eyes' => 'nullable|integer|min:0',
            'kitchen_fuel_type' => 'nullable|string',
            'kitchen_has_refrigerator' => 'boolean',
            'kitchen_has_microwave' => 'boolean',
            'kitchen_has_dishwasher' => 'boolean',
            'kitchen_cabinets' => 'nullable|integer|min:0',
            'kitchen_condition' => 'nullable|string',
            'kitchen_notes' => 'nullable|string',
        ]);

        // إنشاء الحاوية مع توليد باركود تسلسلي
        $container = Container::create([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'description' => $validated['description'],
            'container_type' => $validated['container_type'], // ✅ حفظ نوع الوحدة
            'type' => $validated['type'],
            'rooms_count' => $validated['rooms_count'],
            'length' => $validated['length'],
            'width' => $validated['width'],
            'height' => $validated['height'],
            'has_bathroom' => $request->has_bathroom ?? false,
            'has_kitchen' => $request->has_kitchen ?? false,
            'manufacturer' => $validated['manufacturer'],
            'material' => $validated['material'],
            'weight' => $validated['weight'],
            'barcode' => $this->generateBarcode(),
            'status' => $validated['status'],
        ]);

        // حفظ تفاصيل الحمام إذا كانت موجودة
        if ($request->has_bathroom) {
            $this->saveBathroomDetails($container, $request);
        }

        // حفظ تفاصيل المطبخ إذا كانت موجودة
        if ($request->has_kitchen) {
            $this->saveKitchenDetails($container, $request);
        }

        // تسجيل الموقع إذا تم تحديد مشروع
        if (!empty($validated['project_id'])) {
            $container->locations()->create([
                'project_id' => $validated['project_id'],
                'start_date' => now(),
                'location_details' => $validated['location_details'],
                'moved_by' => auth()->id(),
            ]);
        }

        // ✅ رسالة نجاح ديناميكية
        $typeLabel = $validated['container_type'] === 'trailer' ? 'التريلة' : 'الحاوية';
        return redirect()->route('containers.show', $container)
            ->with('success', "تم إضافة {$typeLabel} بنجاح.");
    }

    /**
     * معاينة الباركود التالي (للعرض في صفحة الإنشاء فقط)
     */
    public function generateBarcodePreview()
    {
        $lastContainer = Container::withTrashed()
            ->where('barcode', 'like', 'CONT-%')
            ->orderByRaw('CAST(SUBSTRING(barcode, 6) AS UNSIGNED) DESC')
            ->first();

        if (!$lastContainer) {
            $newNumber = 1;
        } else {
            if (preg_match('/CONT-0*(\d+)/', $lastContainer->barcode, $matches)) {
                $newNumber = (int)$matches[1] + 1;
            } else {
                $newNumber = Container::withTrashed()->count() + 1;
            }
        }

        $formattedNumber = str_pad($newNumber, 6, '0', STR_PAD_LEFT);
        $barcode = 'CONT-' . $formattedNumber;

        return response()->json(['barcode' => $barcode]);
    }

    /**
     * دالة مساعدة: حفظ تفاصيل الحمام
     */
    private function saveBathroomDetails($container, $request)
    {
        $container->addSpecification('حمام_نوع', $request->bathroom_type ?? 'كامل', 'نوع الحمام');
        $container->addSpecification('حمام_دش', $request->bathroom_shower_type ?? 'عادي', 'نوع الدش');
        $container->addSpecification('حمام_تسخين', $request->bathroom_heating_type ?? 'كهرباء', 'نوع التسخين');
        $container->addSpecification('حمام_حالة', $request->bathroom_plumbing_status ?? 'جيدة', 'حالة السباكة');
        
        if ($request->bathroom_last_maintenance) {
            $container->addSpecification('حمام_صيانة', $request->bathroom_last_maintenance, 'تاريخ آخر صيانة');
        }
        
        if ($request->bathroom_notes) {
            $container->addSpecification('حمام_ملاحظات', $request->bathroom_notes, 'ملاحظات الحمام');
        }
    }

    /**
     * دالة مساعدة: حفظ تفاصيل المطبخ
     */
    private function saveKitchenDetails($container, $request)
    {
        $container->addSpecification('مطبخ_نوع', $request->kitchen_type ?? 'كامل', 'نوع المطبخ');
        $container->addSpecification('مطبخ_عيون', $request->kitchen_stove_eyes ?? 2, 'عدد عيون الموقد');
        $container->addSpecification('مطبخ_وقود', $request->kitchen_fuel_type ?? 'غاز', 'نوع الوقود');
        $container->addSpecification('مطبخ_ثلاجة', $request->kitchen_has_refrigerator ? 'نعم' : 'لا', 'يحتوي على ثلاجة');
        $container->addSpecification('مطبخ_مايكروويف', $request->kitchen_has_microwave ? 'نعم' : 'لا', 'يحتوي على مايكروويف');
        $container->addSpecification('مطبخ_غسالة', $request->kitchen_has_dishwasher ? 'نعم' : 'لا', 'يحتوي على غسالة أطباق');
        $container->addSpecification('مطبخ_خزائن', $request->kitchen_cabinets ?? 4, 'عدد خزائن المطبخ');
        $container->addSpecification('مطبخ_حالة', $request->kitchen_condition ?? 'جيد', 'حالة المطبخ');
        
        if ($request->kitchen_notes) {
            $container->addSpecification('مطبخ_ملاحظات', $request->kitchen_notes, 'ملاحظات المطبخ');
        }
    }

    /**
     * عرض تفاصيل الحاوية
     */
    public function show(Container $container)
    {
        $container->load([
            'specifications',
            'contents' => function ($query) {
                $query->select('id', 'container_id', 'category_id', 'name', 'quantity', 'status', 'specifications', 'images', 'value')
                    ->with('category:id,name')
                    ->orderByDesc('created_at')
                    ->limit(40);
            },
            'locations' => function ($query) {
                $query->with(['project:id,name', 'movedBy:id,name'])
                    ->orderByDesc('start_date')
                    ->orderByDesc('id');
            },
            'currentLocation.project:id,name',
            'images' => function ($query) {
                $query->orderByDesc('is_primary')->orderBy('sort_order')->limit(4);
            },
        ])
            ->loadCount('contents')
            ->loadSum('contents', 'value');

        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();

        $contentsPreviewCount = $container->contents->count();

        return view('container_system.containers.show', compact('container', 'projects', 'contentsPreviewCount'));
    }

    /**
     * عرض نموذج تعديل الحاوية
     */
    public function edit(Container $container)
    {
        $container->load('specifications');
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();

        return view('container_system.containers.edit', compact('container', 'projects'));
    }

    /**
     * تحديث بيانات الحاوية
     */
    public function update(Request $request, Container $container)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:containers,code,' . $container->id,
            'description' => 'nullable|string',
            'container_type' => 'required|in:container,trailer', // ✅ جديد
            'type' => 'nullable|string',
            'rooms_count' => 'required|integer|min:1',
            'length' => 'nullable|numeric',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'has_bathroom' => 'boolean',
            'has_kitchen' => 'boolean',
            'manufacturer' => 'nullable|string',
            'material' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'status' => 'in:active,inactive,maintenance',
            
            // تفاصيل الحمام
            'bathroom_type' => 'nullable|string',
            'bathroom_shower_type' => 'nullable|string',
            'bathroom_heating_type' => 'nullable|string',
            'bathroom_plumbing_status' => 'nullable|string',
            'bathroom_last_maintenance' => 'nullable|date',
            'bathroom_notes' => 'nullable|string',
            
            // تفاصيل المطبخ
            'kitchen_type' => 'nullable|string',
            'kitchen_stove_eyes' => 'nullable|integer|min:0',
            'kitchen_fuel_type' => 'nullable|string',
            'kitchen_has_refrigerator' => 'boolean',
            'kitchen_has_microwave' => 'boolean',
            'kitchen_has_dishwasher' => 'boolean',
            'kitchen_cabinets' => 'nullable|integer|min:0',
            'kitchen_condition' => 'nullable|string',
            'kitchen_notes' => 'nullable|string',
        ]);

        $container->update($validated);

        // تحديث تفاصيل الحمام
        $this->updateBathroomDetails($container, $request);

        // تحديث تفاصيل المطبخ
        $this->updateKitchenDetails($container, $request);

        // ✅ رسالة نجاح ديناميكية
        $typeLabel = $validated['container_type'] === 'trailer' ? 'التريلة' : 'الحاوية';
        return redirect()->route('containers.show', $container)
            ->with('success', "تم تحديث بيانات {$typeLabel} بنجاح.");
    }

    /**
     * دالة مساعدة: تحديث تفاصيل الحمام
     */
    private function updateBathroomDetails($container, $request)
    {
        // حذف المواصفات القديمة للحمام
        $container->specifications()->where('key', 'like', 'حمام_%')->delete();
        
        if ($request->has_bathroom) {
            $this->saveBathroomDetails($container, $request);
        }
    }

    /**
     * دالة مساعدة: تحديث تفاصيل المطبخ
     */
    private function updateKitchenDetails($container, $request)
    {
        // حذف المواصفات القديمة للمطبخ
        $container->specifications()->where('key', 'like', 'مطبخ_%')->delete();
        
        if ($request->has_kitchen) {
            $this->saveKitchenDetails($container, $request);
        }
    }

    /**
     * نقل الحاوية إلى موقع جديد
     */
    public function move(Request $request, Container $container)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'location_details' => 'nullable|string|max:500',
            'start_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $fromLocation = $container->currentLocation;
        if ($fromLocation) {
            $fromLocation->loadMissing('project');
        }

        $toProject = Project::find($validated['project_id']);
        $toLabel = $this->formatLocationLabel($toProject, $validated['location_details'] ?? null);
        $fromLabel = $fromLocation
            ? $this->formatLocationLabel($fromLocation->project, $fromLocation->location_details)
            : 'غير معين';

        if ($fromLocation) {
            $fromLocation->update([
                'end_date' => $validated['start_date'],
                'next_location' => $toLabel,
            ]);
        }

        $locationData = [
            'project_id' => $validated['project_id'],
            'start_date' => $validated['start_date'],
            'location_details' => $validated['location_details'] ?? null,
            'moved_by' => auth()->id(),
            'previous_location' => $fromLabel,
        ];

        if (isset($validated['notes'])) {
            $locationData['notes'] = $validated['notes'];
        }

        $newLocation = $container->locations()->create($locationData);

        $typeLabel = $container->container_type === 'trailer' ? 'التريلة' : 'الحاوية';

        return redirect()
            ->route('containers.location-print', [$container, $newLocation])
            ->with('success', "تم نقل {$typeLabel} بنجاح. يمكنك طباعة محضر النقل.")
            ->with('autoprint', true);
    }

    /**
     * تعيين موقع للحاوية (عند عدم وجود موقع سابق)
     */
    public function assignLocation(Request $request, Container $container)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'location_details' => 'nullable|string|max:500',
            'start_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        // التحقق من عدم وجود موقع حالي
        if ($container->currentLocation) {
            $typeLabel = $container->container_type === 'trailer' ? 'التريلة' : 'الحاوية';
            return redirect()->back()
                ->with('error', "{$typeLabel} لديها موقع حالي بالفعل. استخدم وظيفة النقل بدلاً من ذلك.");
        }

        // إنشاء موقع جديد
        $locationData = [
            'project_id' => $validated['project_id'],
            'start_date' => $validated['start_date'],
            'location_details' => $validated['location_details'] ?? null,
            'moved_by' => auth()->id(),
        ];
        
        // إضافة notes فقط إذا كانت موجودة
        if (isset($validated['notes'])) {
            $locationData['notes'] = $validated['notes'];
        }
        
        $location = $container->locations()->create($locationData);

        // ✅ رسالة نجاح ديناميكية
        $typeLabel = $container->container_type === 'trailer' ? 'التريلة' : 'الحاوية';

        // تسجيل تعيين الموقع
        if (class_exists('\Spatie\Activitylog\Models\Activity')) {
            activity()
                ->performedOn($container)
                ->causedBy(auth()->user())
                ->withProperties([
                    'project' => $validated['project_id'],
                    'location_details' => $validated['location_details'] ?? null,
                    'date' => $validated['start_date'],
                ])
                ->log("تم تعيين موقع لـ{$typeLabel}");
        }

        return redirect()->route('containers.show', $container)
            ->with('success', "تم تعيين موقع {$typeLabel} بنجاح.");
    }

    public function printLocationTransfer(Container $container, ContainerLocation $location)
    {
        abort_unless((int) $location->container_id === (int) $container->id, 404);

        $location->load(['project:id,name', 'movedBy:id,name']);
        $container->load('currentLocation.project:id,name');

        $previousLocation = ContainerLocation::with('project:id,name')
            ->where('container_id', $container->id)
            ->where('id', '<', $location->id)
            ->orderByDesc('id')
            ->first();

        $fromLabel = $location->previous_location
            ?: ($previousLocation
                ? $this->formatLocationLabel($previousLocation->project, $previousLocation->location_details)
                : 'غير معين');
        $toLabel = $this->formatLocationLabel($location->project, $location->location_details);
        $autoPrint = session('autoprint') || request()->boolean('autoprint');

        return view('container_system.containers.transfer-print', compact(
            'container',
            'location',
            'previousLocation',
            'fromLabel',
            'toLabel',
            'autoPrint'
        ));
    }

    private function formatLocationLabel($project, $details = null): string
    {
        $name = is_object($project) ? ($project->name ?? 'غير معين') : ($project ?: 'غير معين');
        $details = trim((string) $details);

        return $details !== '' ? $name.' — '.$details : $name;
    }

    /**
     * حذف الحاوية
     */
    public function destroy(Container $container)
    {
        // ✅ رسالة خطأ ديناميكية
        $typeLabel = $container->container_type === 'trailer' ? 'التريلة' : 'الحاوية';
        
        // يمكن إضافة شروط للتحقق قبل الحذف
        if ($container->contents()->exists()) {
            return redirect()->back()
                ->with('error', "لا يمكن حذف {$typeLabel} لأنها تحتوي على محتويات.");
        }

        $container->delete();
        
        return redirect()->route('containers.index')
            ->with('success', "تم حذف {$typeLabel} بنجاح.");
    }

    /**
     * تغيير حالة الحاوية
     */
    public function toggleStatus(Container $container)
    {
        $newStatus = $container->status === 'active' ? 'inactive' : 'active';
        $container->update(['status' => $newStatus]);
        
        $statusText = $newStatus === 'active' ? 'تفعيل' : 'تعطيل';
        $typeLabel = $container->container_type === 'trailer' ? 'التريلة' : 'الحاوية';
        
        if (class_exists('\Spatie\Activitylog\Models\Activity')) {
            activity()
                ->performedOn($container)
                ->causedBy(auth()->user())
                ->withProperties(['new_status' => $newStatus])
                ->log("تم {$statusText} {$typeLabel}");
        }
        
        return redirect()->back()
            ->with('success', "تم {$statusText} {$typeLabel} بنجاح.");
    }

    /**
     * طباعة الباركود
     */
    public function printBarcode(Container $container)
    {
        return view('container_system.containers.print-barcode', compact('container'));
    }

  

    /**
     * توليد الباركود
     */
    private function generateBarcode()
    {
        return \DB::transaction(function () {
            $lastContainer = Container::withTrashed()
                ->where('barcode', 'like', 'CONT-%')
                ->orderByRaw("CAST(SUBSTRING(barcode, 6) AS UNSIGNED) DESC")
                ->lockForUpdate()
                ->first();

            if (!$lastContainer) {
                $newNumber = 1;
            } else {
                if (preg_match('/CONT-0*(\d+)/', $lastContainer->barcode, $matches)) {
                    $newNumber = (int)$matches[1] + 1;
                } else {
                    $newNumber = Container::withTrashed()->count() + 1;
                }
            }

            $formattedNumber = str_pad($newNumber, 6, '0', STR_PAD_LEFT);
            $barcode = 'CONT-' . $formattedNumber;

            while (Container::withTrashed()->where('barcode', $barcode)->exists()) {
                $newNumber++;
                $formattedNumber = str_pad($newNumber, 6, '0', STR_PAD_LEFT);
                $barcode = 'CONT-' . $formattedNumber;
            }

            return $barcode;
        });
    }

    /**
     * عرض صفحة إدارة المواصفات
     */
    public function specifications(Container $container)
    {
        $specifications = $container->specifications()->get();
        return view('container_system.containers.specifications', compact('container', 'specifications'));
    }

    /**
     * إضافة مواصفات جديدة
     */
    public function storeSpecification(Request $request, Container $container)
    {
        $validated = $request->validate([
            'key' => 'required|string|max:100',
            'value' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $container->specifications()->create($validated);

        return redirect()->back()
            ->with('success', 'تم إضافة المواصفات بنجاح.');
    }

    /**
     * حذف مواصفات
     */
    public function destroySpecification(Container $container, ContainerSpecification $specification)
    {
        if ($specification->container_id !== $container->id) {
            abort(403);
        }

        $specification->delete();

        return redirect()->back()
            ->with('success', 'تم حذف المواصفات بنجاح.');
    }

    /**
     * API: جلب الحاويات (للاستخدام في AJAX)
     */
    public function getContainers()
    {
        $containers = Container::where('status', 'active')
            ->select('id', 'name', 'code', 'type')
            ->get();
        
        return response()->json($containers);
    }

    /**
     * دالة مساعدة: جلب مواصفة محددة
     */
    public function getSpecification($key)
    {
        $specification = $this->specifications()->where('key', $key)->first();
        return $specification ? $specification->value : null;
    }

    /**
     * دالة مساعدة: إضافة مواصفة
     */
    public function addSpecification($key, $value, $description = null)
    {
        return $this->specifications()->create([
            'key' => $key,
            'value' => $value,
            'description' => $description,
        ]);
    }
    
    /**
     * عرض QR Code للحاوية
     */
    public function qrcode(Container $container)
    {
        // رابط الحاوية
        $url = route('containers.show', $container);
        
        // إنشاء QR Code باستخدام Google Charts API (مجاني ولا يحتاج مكتبات)
        $qrCode = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . urlencode($url) . "&choe=UTF-8";
        
        return view('container_system.containers.qrcode', compact('container', 'qrCode'));
    }


    /**
     * عرض صفحة إدارة صور الحاوية
     */
    public function manageImages(Container $container)
    {
        try {
            // جلب الصور
            $images = $container->images()->orderBy('sort_order')->get();
            
            // تمرير البيانات للـ View
            return view('container_system.containers.images', [
                'container' => $container,
                'images' => $images
            ]);
        } catch (\Exception $e) {
            // عرض الخطأ للتشخيص
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    /**
     * رفع صورة للحاوية - نسخة مبسطة للاختبار
     */
    public function uploadImage(Request $request, Container $container)
    {
        try {
            // التحقق من صحة البيانات
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
                'title' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'type' => 'nullable|string',
                'is_primary' => 'nullable|boolean'
            ]);

            // الحصول على الملف
            $file = $request->file('image');
            
            // إنشاء اسم فريد للملف
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // مسار حفظ الصورة
            $path = "containers/{$container->id}/{$filename}";
            
            // حفظ الصورة
            Storage::disk('public')->put($path, file_get_contents($file));
            
            // إنشاء سجل الصورة
            $image = new ContainerImage();
            $image->container_id = $container->id;
            $image->image_path = $path;
            $image->thumbnail_path = $path; // مؤقتاً نستخدم نفس المسار
            $image->title = $request->title;
            $image->description = $request->description;
            $image->type = $request->type ?? 'general';
            $image->sort_order = $container->images()->count();
            
            // تحديد إذا كانت الصورة أساسية
            if ($request->has('is_primary') && $request->is_primary) {
                $image->is_primary = true;
                // إلغاء الأساسية من الصور الأخرى
                $container->images()->update(['is_primary' => false]);
            } else {
                $image->is_primary = $container->images()->count() == 0;
            }
            
            $image->save();
            
            return response()->json([
                'success' => true,
                'message' => 'تم رفع الصورة بنجاح',
                'image' => $image,
                'image_url' => Storage::url($path)
            ]);
            
        } catch (\Exception $e) {
            // تسجيل الخطأ
            \Log::error('Upload Image Error: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * تحديث ترتيب الصور
     */
    public function reorderImages(Request $request, Container $container)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'exists:container_images,id'
        ]);
        
        foreach ($request->images as $index => $imageId) {
            ContainerImage::where('id', $imageId)
                ->where('container_id', $container->id)
                ->update(['sort_order' => $index]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'تم تحديث ترتيب الصور بنجاح'
        ]);
    }

    /**
     * تعيين صورة أساسية
     */
    public function setPrimaryImage(Request $request, Container $container, ContainerImage $image)
    {
        if ($image->container_id !== $container->id) {
            abort(403);
        }
        
        // إلغاء الأساسية من جميع الصور
        $container->images()->update(['is_primary' => false]);
        
        // تعيين الصورة الجديدة كأساسية
        $image->update(['is_primary' => true]);
        
        return response()->json([
            'success' => true,
            'message' => 'تم تعيين الصورة كصورة أساسية'
        ]);
    }

    /**
     * تحديث بيانات الصورة
     */
    public function updateImage(Request $request, Container $container, ContainerImage $image)
    {
        if ($image->container_id !== $container->id) {
            abort(403);
        }
        
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'type' => 'nullable|string|in:general,front,back,side,interior,exterior',
            'alt_text' => 'nullable|string|max:255'
        ]);
        
        $image->update($request->only(['title', 'description', 'type', 'alt_text']));
        
        return response()->json([
            'success' => true,
            'message' => 'تم تحديث بيانات الصورة بنجاح',
            'image' => $image
        ]);
    }
    
    /**
     * حذف صورة
     */
    public function deleteImage($container, $image)
    {
        try {
            // البحث عن الحاوية
            $container = Container::findOrFail($container);
            
            // البحث عن الصورة
            $image = ContainerImage::findOrFail($image);
            
            // التحقق من أن الصورة تنتمي للحاوية
            if ($image->container_id != $container->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'الصورة لا تنتمي لهذه الحاوية'
                ], 403);
            }
            
            // حفظ معرف الصورة قبل الحذف
            $wasPrimary = $image->is_primary;
            
            // حذف الصورة
            $image->delete();
            
            // إذا كانت الصورة أساسية وكانت هناك صور أخرى، قم بتعيين أول صورة كأساسية
            if ($wasPrimary) {
                $nextImage = $container->images()->first();
                if ($nextImage) {
                    $nextImage->update(['is_primary' => true]);
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'تم حذف الصورة بنجاح'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Delete Image Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
}