<?php

namespace App\Http\Controllers;

use App\Models\Generator;
use App\Models\Project;
use App\Models\GeneratorImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GeneratorController extends Controller
{
    // عرض جميع المولدات مع الفلترة
    public function index(Request $request)
    {
        $query = Generator::with(['project', 'images'])
            ->when($request->fuel_type, function($q) use ($request) {
                return $q->where('fuel_type', $request->fuel_type);
            })
            ->when($request->status, function($q) use ($request) {
                return $q->where('status', $request->status);
            })
            ->when($request->condition, function($q) use ($request) {
                return $q->where('condition', $request->condition);
            })
            ->when($request->type, function($q) use ($request) {
                return $q->where('type', 'like', '%' . $request->type . '%');
            })
            ->orderBy('created_at', 'desc');

        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $query->whereIn('project_id', $projectIds);
        if ($request->project_id && in_array((int) $request->project_id, array_map('intval', $projectIds))) {
            $query->where('project_id', $request->project_id);
        }

        $generators = $query->get();
        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();

        // إحصائيات
        $stats = [
            'total' => Generator::whereIn('project_id', $projectIds)->count(),
            'active' => Generator::whereIn('project_id', $projectIds)->where('status', 'نشط')->count(),
            'maintenance' => Generator::whereIn('project_id', $projectIds)->where('status', 'تحت الصيانة')->count(),
            'stopped' => Generator::whereIn('project_id', $projectIds)->where('status', 'متوقف')->count(),
            'diesel' => Generator::whereIn('project_id', $projectIds)->where('fuel_type', 'ديزل')->count(),
            'gas' => Generator::whereIn('project_id', $projectIds)->where('fuel_type', 'غاز')->count(),
            'petrol' => Generator::whereIn('project_id', $projectIds)->where('fuel_type', 'بنزين')->count(),
        ];

        return view('generators.index', compact('generators', 'projects', 'stats'));
    }

    // حفظ مولد جديد
    
    

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'type' => 'nullable|string|max:100',
            'power_kw' => 'required|numeric|min:0',
            'serial_number' => 'nullable|string|max:100',
            'chassis_number' => 'nullable|string|max:100',
            'manufacturer_country' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:50',
            'fuel_type' => 'required|in:بنزين,ديزل,كهرباء,غاز',
            'has_tank' => 'nullable|boolean', // تغيير هنا
            'tank_capacity' => 'nullable|integer|min:0',
            'status' => 'required|in:نشط,متوقف,تحت الصيانة',
            'condition' => 'required|in:جيد,مقبول,يحتاج صيانة,خارج الخدمة',
            'working_hours' => 'required|numeric|min:0',
            'monthly_hours' => 'required|numeric|min:0',
            'location' => 'required|string|max:500',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date|after_or_equal:purchase_date',
            'last_maintenance' => 'nullable|date',
            'next_maintenance' => 'nullable|date|after_or_equal:last_maintenance',
            'notes' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // الكود سيتم توليده تلقائياً في Model boot
        $generator = Generator::create([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'type' => $request->type,
            'power_kw' => $request->power_kw,
            'serial_number' => $request->serial_number,
            'chassis_number' => $request->chassis_number,
            'manufacturer_country' => $request->manufacturer_country,
            'color' => $request->color,
            'fuel_type' => $request->fuel_type,
            'has_tank' => $request->has_tank ? true : false, // إصلاح هنا
            'tank_capacity' => $request->tank_capacity,
            'status' => $request->status,
            'condition' => $request->condition,
            'working_hours' => $request->working_hours,
            'monthly_hours' => $request->monthly_hours,
            'location' => $request->location,
            'purchase_date' => $request->purchase_date,
            'warranty_expiry' => $request->warranty_expiry,
            'last_maintenance' => $request->last_maintenance,
            'next_maintenance' => $request->next_maintenance,
            'notes' => $request->notes,
            'is_active' => true,
            'created_by' => Auth::id(),
        ]);

        // رفع الصور
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $path = $image->store('generators/' . $generator->id, 'public');
                
                $isPrimary = ($key == 0);
                
                GeneratorImage::create([
                    'generator_id' => $generator->id,
                    'image_path' => $path,
                    'is_primary' => $isPrimary,
                    'caption' => $image->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('generators.index')
            ->with('success', 'تم إضافة المولد بنجاح. الكود: ' . $generator->code);
    }

    public function update(Request $request, $id)
    {
        $generator = Generator::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'type' => 'nullable|string|max:100',
            'power_kw' => 'required|numeric|min:0',
            'serial_number' => 'nullable|string|max:100',
            'chassis_number' => 'nullable|string|max:100',
            'manufacturer_country' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:50',
            'fuel_type' => 'required|in:بنزين,ديزل,كهرباء,غاز',
            'has_tank' => 'nullable|boolean', // تغيير هنا
            'tank_capacity' => 'nullable|integer|min:0',
            'status' => 'required|in:نشط,متوقف,تحت الصيانة',
            'condition' => 'required|in:جيد,مقبول,يحتاج صيانة,خارج الخدمة',
            'working_hours' => 'required|numeric|min:0',
            'monthly_hours' => 'required|numeric|min:0',
            'location' => 'required|string|max:500',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date|after_or_equal:purchase_date',
            'last_maintenance' => 'nullable|date',
            'next_maintenance' => 'nullable|date|after_or_equal:last_maintenance',
            'is_active' => 'nullable|boolean',
            'notes' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $generator->update([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'type' => $request->type,
            'power_kw' => $request->power_kw,
            'serial_number' => $request->serial_number,
            'chassis_number' => $request->chassis_number,
            'manufacturer_country' => $request->manufacturer_country,
            'color' => $request->color,
            'fuel_type' => $request->fuel_type,
            'has_tank' => $request->has_tank ? true : false, // إصلاح هنا
            'tank_capacity' => $request->tank_capacity,
            'status' => $request->status,
            'condition' => $request->condition,
            'working_hours' => $request->working_hours,
            'monthly_hours' => $request->monthly_hours,
            'location' => $request->location,
            'purchase_date' => $request->purchase_date,
            'warranty_expiry' => $request->warranty_expiry,
            'last_maintenance' => $request->last_maintenance,
            'next_maintenance' => $request->next_maintenance,
            'is_active' => $request->is_active ?? $generator->is_active,
            'notes' => $request->notes,
        ]);

        // رفع صور إضافية
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('generators/' . $generator->id, 'public');
                
                GeneratorImage::create([
                    'generator_id' => $generator->id,
                    'image_path' => $path,
                    'is_primary' => false,
                    'caption' => $image->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('generators.index')
            ->with('success', 'تم تعديل المولد بنجاح');
    }



    // رفع الصور
    private function uploadImages($generator, $files)
    {
        foreach ($files as $key => $file) {
            $path = $file->store('generators/' . $generator->id, 'public');
            
            $isPrimary = ($key == 0 && $generator->images()->count() == 0);

            GeneratorImage::create([
                'generator_id' => $generator->id,
                'image_path' => $path,
                'is_primary' => $isPrimary,
                'caption' => $file->getClientOriginalName(),
            ]);
        }
    }

    // تعيين صورة كأساسية
    public function setPrimaryImage(Request $request, $generatorId, $imageId)
    {
        $generator = Generator::findOrFail($generatorId);
        
        // تحديث جميع صور المولد لتكون غير أساسية
        $generator->images()->update(['is_primary' => false]);
        
        // تعيين الصورة المحددة كأساسية
        $image = GeneratorImage::where('generator_id', $generatorId)
            ->where('id', $imageId)
            ->firstOrFail();
        
        $image->update(['is_primary' => true]);

        return response()->json(['success' => true, 'message' => 'تم تعيين الصورة كأساسية']);
    }

    // حذف صورة
    public function deleteImage(Request $request, $imageId)
    {
        $image = GeneratorImage::findOrFail($imageId);
        
        // حذف الملف من التخزين
        Storage::disk('public')->delete($image->image_path);
        
        // حذف السجل من قاعدة البيانات
        $image->delete();

        return response()->json(['success' => true, 'message' => 'تم حذف الصورة']);
    }

    // حذف مولد
    public function destroy($id)
    {
        $generator = Generator::findOrFail($id);
        
        // حذف الصور من التخزين
        foreach ($generator->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        
        // حذف المولد (soft delete)
        $generator->delete();

        return redirect()->route('generators.index')
            ->with('success', 'تم حذف المولد بنجاح');
    }

    // تبديل حالة النشاط
    public function toggleStatus($id)
    {
        $generator = Generator::findOrFail($id);
        
        $generator->update([
            'is_active' => !$generator->is_active,
        ]);

        $status = $generator->is_active ? 'تفعيل' : 'تعطيل';
        
        return redirect()->route('generators.index')
            ->with('success', 'تم ' . $status . ' المولد بنجاح');
    }

   public function reports(Request $request)
{
    // فلترة المولدات
    $query = Generator::query();
    
    // فلتر نوع الوقود
    if ($request->has('fuel_type') && $request->fuel_type) {
        $query->where('fuel_type', $request->fuel_type);
    }
    
    $userProjectIds = Auth::user()->projects()->pluck('project_id')->toArray();
    $query->whereIn('project_id', $userProjectIds);

    // فلتر المشروع
    if ($request->has('project_id') && $request->project_id
        && in_array((int) $request->project_id, array_map('intval', $userProjectIds))) {
        $query->where('project_id', $request->project_id);
    }
    
    // فلتر الحالة
    if ($request->has('status') && $request->status) {
        $query->where('status', $request->status);
    }

    // الحصول على المولدات مع العلاقات
    $generators = $query->get();
    
    // إحصائيات المشاريع
    $projects = Project::whereIn('id', $userProjectIds)->orderBy('name')->get();
    $projectStats = $projects->map(function ($project) use ($generators) {
        $projectGenerators = $generators->where('project_id', $project->id);
        
        return (object) [
            'id' => $project->id,
            'name' => $project->name,
            'generators' => $projectGenerators,
            'generators_count' => $projectGenerators->count(),
            'total_liters' => $projectGenerators->sum('working_hours'),
            'total_power' => $projectGenerators->sum('power_kw'),
            'active_generators' => $projectGenerators->where('status', 'نشط')->count(),
            'maintenance_generators' => $projectGenerators->where('status', 'تحت الصيانة')->count(),
            'stopped_generators' => $projectGenerators->where('status', 'متوقف')->count(),
        ];
    })->filter(function ($project) {
        return $project->generators_count > 0;
    });
    
    // إحصائيات نوع الوقود
    $fuelStats = $generators->groupBy('fuel_type')->map(function ($group, $fuelType) {
        return [
            'fuel_type' => $fuelType,
            'count' => $group->count(),
            'total_hours' => $group->sum('working_hours'),
            'total_power' => $group->sum('power_kw')
        ];
    })->values();
    
    // إجمالي الإحصائيات
    $totalStats = [
        'generators_count' => $generators->count(),
        'total_liters' => $generators->sum('working_hours'),
        'total_power' => $generators->sum('power_kw'),
        'active_count' => $generators->where('status', 'نشط')->count(),
        'maintenance_count' => $generators->where('status', 'تحت الصيانة')->count(),
        'stopped_count' => $generators->where('status', 'متوقف')->count(),
    ];
    
    // تعريف المتغيرات للفلتر (هذا هو التصحيح المهم)
    $fuelTypes = ['ديزل', 'بنزين', 'غاز', 'كهرباء'];
    $statuses = ['نشط', 'تحت الصيانة', 'متوقف']; // ← إضافة هذا المتغير
    
    return view('generators.reports', compact(
        'generators',
        'projects',
        'projectStats',
        'fuelStats',
        'totalStats',
        'fuelTypes',
        'statuses' // ← إضافة هذا المتغير للـ View
    ));
}

    // عرض تفاصيل المولد
    public function show($id)
    {
        $generator = Generator::with([
            'project', 
            'images',
            'createdBy'
        ])->findOrFail($id);

        return view('generators.show', compact('generator'));
    }

    // الحصول على بيانات المولد للتعديل (AJAX)
    public function getGeneratorData($id)
    {
        $generator = Generator::with(['project'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $generator
        ]);
    }

    // البحث عن المولدات (AJAX)
    public function search(Request $request)
    {
        $query = Generator::with(['project', 'images'])
            ->where('is_active', true);

        if ($request->has('q') && $request->q) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('code', 'like', '%' . $request->q . '%')
                  ->orWhere('serial_number', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->has('fuel_type') && $request->fuel_type) {
            $query->where('fuel_type', $request->fuel_type);
        }

        if ($request->has('project_id') && $request->project_id) {
            $query->where('project_id', $request->project_id); 
        }

        $generators = $query->orderBy('name')->limit(50)->get();

        return response()->json([
            'success' => true,
            'generators' => $generators
        ]);
    }
}