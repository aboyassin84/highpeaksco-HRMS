<?php

namespace App\Http\Controllers;

use App\Models\Mixer;
use App\Models\Project;
use App\Models\MixerImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MixerController extends Controller
{
    // عرض جميع الخلاطات
    public function index(Request $request)
    {
        $query = Mixer::with(['project', 'images'])
            ->when($request->type, function($q) use ($request) {
                return $q->where('type', 'like', '%' . $request->type . '%');
            })
            ->when($request->status, function($q) use ($request) {
                return $q->where('status', $request->status);
            })
            ->when($request->condition, function($q) use ($request) {
                return $q->where('condition', $request->condition);
            })
            ->when($request->is_mobile, function($q) use ($request) {
                return $q->where('is_mobile', $request->is_mobile == 'نعم');
            })
            ->orderBy('created_at', 'desc');

        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $query->whereIn('project_id', $projectIds);
        if ($request->project_id && in_array((int) $request->project_id, array_map('intval', $projectIds))) {
            $query->where('project_id', $request->project_id);
        }

        $mixers = $query->get();
        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();

        // إحصائيات مبسطة
        $stats = [
            'total' => Mixer::whereIn('project_id', $projectIds)->count(),
            'mobile' => Mixer::whereIn('project_id', $projectIds)->where('is_mobile', true)->count(),
            'fixed' => Mixer::whereIn('project_id', $projectIds)->where('is_mobile', false)->count(),
            'active' => Mixer::whereIn('project_id', $projectIds)->where('status', 'نشط')->count(),
            'maintenance' => Mixer::whereIn('project_id', $projectIds)->where('status', 'تحت الصيانة')->count(),
            'with_compressor' => Mixer::whereIn('project_id', $projectIds)->where('has_compressor', true)->count(),
        ];

        return view('mixers.index', compact('mixers', 'projects', 'stats'));
    }

// عرض نموذج إضافة خلاطة جديدة
public function create()
{
    $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
    $projects = Project::where('is_active', true)
        ->whereIn('id', $projectIds)
        ->orderBy('name')
        ->get();
    return view('mixers.create', compact('projects'));
}

// عرض نموذج تعديل خلاطة
public function edit($id)
{
    $mixer = Mixer::with(['project'])->findOrFail($id);
    $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
    if ($mixer->project_id && !in_array((int) $mixer->project_id, array_map('intval', $projectIds))) {
        abort(403);
    }
    $projects = Project::where('is_active', true)
        ->whereIn('id', $projectIds)
        ->orderBy('name')
        ->get();

    return view('mixers.edit', compact('mixer', 'projects'));
}

    // حفظ خلاطة جديدة
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'type' => 'required|string|max:100',
            'manufacturer_country' => 'nullable|string|max:100',
            'is_mobile' => 'required|in:0,1',
            'cement_tanks_count' => 'nullable|integer|min:0',
            'cement_tanks_capacities' => 'nullable|array',
            'cement_tanks_capacities.*' => 'nullable|numeric|min:0',
            'water_tanks_count' => 'nullable|integer|min:0',
            'water_tanks_capacities' => 'nullable|array',
            'water_tanks_capacities.*' => 'nullable|numeric|min:0',
            'has_compressor' => 'nullable|in:0,1',
            'compressor_capacity' => 'nullable|required_if:has_compressor,1|numeric|min:0',
            'status' => 'required|in:نشط,متوقف,تحت الصيانة',
            'condition' => 'required|in:جيد,مقبول,يحتاج صيانة,خارج الخدمة',
            'location' => 'required|string|max:500',
            'installation_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date|after_or_equal:installation_date',
            'notes' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // معالجة خزانات الاسمنت
        $cementTanks = [];
        if ($request->cement_tanks_capacities) {
            $cementTanks = array_filter($request->cement_tanks_capacities, function($value) {
                return !is_null($value) && $value > 0;
            });
        }

        // معالجة خزانات الماء
        $waterTanks = [];
        if ($request->water_tanks_capacities) {
            $waterTanks = array_filter($request->water_tanks_capacities, function($value) {
                return !is_null($value) && $value > 0;
            });
        }

        $mixer = Mixer::create([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'type' => $request->type,
            'manufacturer_country' => $request->manufacturer_country,
            'is_mobile' => $request->is_mobile,
            'cement_tanks' => !empty($cementTanks) ? $cementTanks : null,
            'water_tanks' => !empty($waterTanks) ? $waterTanks : null,
            'has_compressor' => $request->has_compressor ?? 0,
            'compressor_capacity' => $request->compressor_capacity,
            'status' => $request->status,
            'condition' => $request->condition,
            'location' => $request->location,
            'installation_date' => $request->installation_date,
            'warranty_expiry' => $request->warranty_expiry,
            'notes' => $request->notes,
            'is_active' => true,
            'created_by' => Auth::id(),
        ]);

        // رفع الصور
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $path = $image->store('mixers/' . $mixer->id, 'public');
                
                $isPrimary = ($key == 0);
                
                MixerImage::create([
                    'mixer_id' => $mixer->id,
                    'image_path' => $path,
                    'is_primary' => $isPrimary,
                    'caption' => $image->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('mixers.index')
            ->with('success', 'تم إضافة الخلاطة بنجاح. الكود: ' . $mixer->code);
    }

    // تعديل خلاطة
    public function update(Request $request, $id)
    {
        $mixer = Mixer::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'type' => 'required|string|max:100',
            'manufacturer_country' => 'nullable|string|max:100',
            'is_mobile' => 'required|in:0,1',
            'cement_tanks_count' => 'nullable|integer|min:0',
            'cement_tanks_capacities' => 'nullable|array',
            'cement_tanks_capacities.*' => 'nullable|numeric|min:0',
            'water_tanks_count' => 'nullable|integer|min:0',
            'water_tanks_capacities' => 'nullable|array',
            'water_tanks_capacities.*' => 'nullable|numeric|min:0',
            'has_compressor' => 'nullable|in:0,1',
            'compressor_capacity' => 'nullable|required_if:has_compressor,1|numeric|min:0',
            'status' => 'required|in:نشط,متوقف,تحت الصيانة',
            'condition' => 'required|in:جيد,مقبول,يحتاج صيانة,خارج الخدمة',
            'location' => 'required|string|max:500',
            'installation_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date|after_or_equal:installation_date',
            'is_active' => 'nullable|boolean',
            'notes' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // معالجة خزانات الاسمنت
        $cementTanks = [];
        if ($request->cement_tanks_capacities) {
            $cementTanks = array_filter($request->cement_tanks_capacities, function($value) {
                return !is_null($value) && $value > 0;
            });
        }

        // معالجة خزانات الماء
        $waterTanks = [];
        if ($request->water_tanks_capacities) {
            $waterTanks = array_filter($request->water_tanks_capacities, function($value) {
                return !is_null($value) && $value > 0;
            });
        }

        $mixer->update([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'type' => $request->type,
            'manufacturer_country' => $request->manufacturer_country,
            'is_mobile' => $request->is_mobile,
            'cement_tanks' => !empty($cementTanks) ? $cementTanks : null,
            'water_tanks' => !empty($waterTanks) ? $waterTanks : null,
            'has_compressor' => $request->has_compressor ?? 0,
            'compressor_capacity' => $request->compressor_capacity,
            'status' => $request->status,
            'condition' => $request->condition,
            'location' => $request->location,
            'installation_date' => $request->installation_date,
            'warranty_expiry' => $request->warranty_expiry,
            'is_active' => $request->is_active ?? $mixer->is_active,
            'notes' => $request->notes,
        ]);

        // رفع صور إضافية
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('mixers/' . $mixer->id, 'public');
                
                MixerImage::create([
                    'mixer_id' => $mixer->id,
                    'image_path' => $path,
                    'is_primary' => false,
                    'caption' => $image->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('mixers.index')
            ->with('success', 'تم تعديل الخلاطة بنجاح');
    }

    // عرض تفاصيل الخلاطة
    public function show($id)
    {
        $mixer = Mixer::with(['project', 'images', 'createdBy'])->findOrFail($id);
        return view('mixers.show', compact('mixer'));
    }

    // حذف خلاطة
    public function destroy($id)
    {
        $mixer = Mixer::findOrFail($id);
        
        // حذف الصور من التخزين
        foreach ($mixer->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        
        $mixer->delete();

        return redirect()->route('mixers.index')
            ->with('success', 'تم حذف الخلاطة بنجاح');
    }

    // تقرير الخلاطات
    public function reports(Request $request)
    {
        $query = Mixer::query();
        
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $query->whereIn('project_id', $projectIds);
        if ($request->has('project_id') && $request->project_id
            && in_array((int) $request->project_id, array_map('intval', $projectIds))) {
            $query->where('project_id', $request->project_id);
        }
        
        if ($request->has('is_mobile') && $request->is_mobile) {
            $query->where('is_mobile', $request->is_mobile == 'نعم');
        }
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $mixers = $query->get();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        // إحصائيات
        $totalCementCapacity = $mixers->sum('total_cement_capacity');
        $totalWaterCapacity = $mixers->sum('total_water_capacity');
        $totalMixers = $mixers->count();
        $mobileMixers = $mixers->where('is_mobile', true)->count();
        $fixedMixers = $mixers->where('is_mobile', false)->count();

        return view('mixers.report', compact(
            'mixers',
            'projects',
            'totalCementCapacity',
            'totalWaterCapacity',
            'totalMixers',
            'mobileMixers',
            'fixedMixers'
        ));
    }
    
    // تعيين صورة كأساسية
public function setPrimaryImage(Request $request, $mixerId, $imageId)
{
    $mixer = Mixer::findOrFail($mixerId);
    
    // تحديث جميع صور الخلاطة لتكون غير أساسية
    $mixer->images()->update(['is_primary' => false]);
    
    // تعيين الصورة المحددة كأساسية
    $image = MixerImage::where('mixer_id', $mixerId)
        ->where('id', $imageId)
        ->firstOrFail();
    
    $image->update(['is_primary' => true]);

    return response()->json(['success' => true, 'message' => 'تم تعيين الصورة كأساسية']);
}

// حذف صورة
public function deleteImage(Request $request, $imageId)
{
    $image = MixerImage::findOrFail($imageId);
    
    // حذف الملف من التخزين
    Storage::disk('public')->delete($image->image_path);
    
    // حذف السجل من قاعدة البيانات
    $image->delete();

    return response()->json(['success' => true, 'message' => 'تم حذف الصورة']);
}

// تبديل حالة النشاط
public function toggleStatus($id)
{
    $mixer = Mixer::findOrFail($id);
    
    $mixer->update([
        'is_active' => !$mixer->is_active,
    ]);

    $status = $mixer->is_active ? 'تفعيل' : 'تعطيل';
    
    return redirect()->route('mixers.index')
        ->with('success', 'تم ' . $status . ' الخلاطة بنجاح');
}

// البحث عن الخلاطات (AJAX)
public function search(Request $request)
{
    $query = Mixer::with(['project', 'images'])
        ->where('is_active', true);

    if ($request->has('q') && $request->q) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->q . '%')
              ->orWhere('code', 'like', '%' . $request->q . '%')
              ->orWhere('type', 'like', '%' . $request->q . '%');
        });
    }

    if ($request->has('project_id') && $request->project_id) {
        $query->where('project_id', $request->project_id); 
    }

    if ($request->has('is_mobile') && $request->is_mobile) {
        $query->where('is_mobile', $request->is_mobile == 'نعم');
    }

    $mixers = $query->orderBy('name')->limit(50)->get();

    return response()->json([
        'success' => true,
        'mixers' => $mixers
    ]);
}

}