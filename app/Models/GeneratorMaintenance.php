<?php

namespace App\Http\Controllers;

use App\Models\Generator;
use App\Models\GeneratorType;
use App\Models\Project;
use App\Models\GeneratorImage;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class GeneratorController extends Controller
{
    public function index()
    {
        
        
        $generators = Generator::with(['project', 'type', 'primaryImage'])
            ->orderBy('created_at', 'desc')
            ->get();

        $projects = Project::all();
        $generatorTypes = GeneratorType::all();

        return view('generators.index', compact('generators', 'projects', 'generatorTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:generators,code',
            'project_id' => 'required|exists:projects,id',
            'generator_type_id' => 'required|exists:generator_types,id',
            'power_kw' => 'required|numeric|min:0',
            'serial_number' => 'nullable|string|max:255',
            'chassis_number' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:100',
            'fuel_type' => 'required|in:بنزين,ديزل,كهرباء',
            'has_tank' => 'boolean',
            'tank_capacity' => 'nullable|integer|min:0',
            'status' => 'required|in:نشط,غير نشط,تحت الصيانة',
            'location' => 'nullable|string|max:500',
            'purchase_date' => 'nullable|date',
            'warranty_expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $generator = Generator::create([
            'name' => $request->name,
            'code' => $request->code,
            'project_id' => $request->project_id,
            'generator_type_id' => $request->generator_type_id,
            'power_kw' => $request->power_kw,
            'serial_number' => $request->serial_number,
            'chassis_number' => $request->chassis_number,
            'color' => $request->color,
            'fuel_type' => $request->fuel_type,
            'has_tank' => $request->has_tank ?? false,
            'tank_capacity' => $request->tank_capacity,
            'status' => $request->status,
            'location' => $request->location,
            'purchase_date' => $request->purchase_date,
            'warranty_expiry_date' => $request->warranty_expiry_date,
            'notes' => $request->notes,
        ]);

        // رفع الصور
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $path = $image->store('generators', 'public');
                
                GeneratorImage::create([
                    'generator_id' => $generator->id,
                    'image_path' => $path,
                    'is_primary' => $key == 0, // أول صورة هي الأساسية
                    'upload_date' => now(),
                ]);
            }
        }

        return redirect()->route('generators.index')
            ->with('success', 'تم إضافة المولد بنجاح');
    }

    public function update(Request $request, $id)
    {
        $generator = Generator::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:generators,code,' . $generator->id,
            'project_id' => 'required|exists:projects,id',
            'generator_type_id' => 'required|exists:generator_types,id',
            'power_kw' => 'required|numeric|min:0',
            'serial_number' => 'nullable|string|max:255',
            'chassis_number' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:100',
            'fuel_type' => 'required|in:بنزين,ديزل,كهرباء',
            'has_tank' => 'boolean',
            'tank_capacity' => 'nullable|integer|min:0',
            'status' => 'required|in:نشط,غير نشط,تحت الصيانة',
            'location' => 'nullable|string|max:500',
            'purchase_date' => 'nullable|date',
            'warranty_expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $generator->update([
            'name' => $request->name,
            'code' => $request->code,
            'project_id' => $request->project_id,
            'generator_type_id' => $request->generator_type_id,
            'power_kw' => $request->power_kw,
            'serial_number' => $request->serial_number,
            'chassis_number' => $request->chassis_number,
            'color' => $request->color,
            'fuel_type' => $request->fuel_type,
            'has_tank' => $request->has_tank ?? false,
            'tank_capacity' => $request->tank_capacity,
            'status' => $request->status,
            'location' => $request->location,
            'purchase_date' => $request->purchase_date,
            'warranty_expiry_date' => $request->warranty_expiry_date,
            'notes' => $request->notes,
        ]);

        // رفع صور إضافية
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('generators', 'public');
                
                GeneratorImage::create([
                    'generator_id' => $generator->id,
                    'image_path' => $path,
                    'is_primary' => false,
                    'upload_date' => now(),
                ]);
            }
        }

        return redirect()->route('generators.index')
            ->with('success', 'تم تعديل المولد بنجاح');
    }

    public function destroy($id)
    {
        $generator = Generator::findOrFail($id);
        
        // حذف الصور أولاً
        foreach ($generator->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }
        
        $generator->delete();

        return redirect()->route('generators.index')
            ->with('success', 'تم حذف المولد بنجاح');
    }

    public function setPrimaryImage($generatorId, $imageId)
    {
        // إلغاء تعيين الصور الأساسية الأخرى
        GeneratorImage::where('generator_id', $generatorId)
            ->update(['is_primary' => false]);
        
        // تعيين الصورة الأساسية الجديدة
        $image = GeneratorImage::where('generator_id', $generatorId)
            ->where('id', $imageId)
            ->firstOrFail();
        
        $image->update(['is_primary' => true]);

        return redirect()->back()
            ->with('success', 'تم تعيين الصورة الأساسية بنجاح');
    }

    public function deleteImage($imageId)
    {
        $image = GeneratorImage::findOrFail($imageId);
        
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return redirect()->back()
            ->with('success', 'تم حذف الصورة بنجاح');
    }

    public function reports()
    {
        $generators = Generator::with(['project', 'type', 'primaryImage'])
            ->orderBy('created_at', 'desc')
            ->get();

        $projects = Project::all();
        $generatorTypes = GeneratorType::all();

        return view('generators.reports', compact('generators', 'projects', 'generatorTypes'));
    }
}