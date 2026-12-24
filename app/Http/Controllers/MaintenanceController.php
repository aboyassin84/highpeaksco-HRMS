<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Maintenance;
use App\Models\MaintenancePart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class MaintenanceController extends Controller
{
    /**
     * عرض سجل الصيانة لسيارة معينة
     */
    public function index($vehicleId)
    {
        $vehicle = Vehicle::with(['maintenances', 'maintenances.parts'])->findOrFail($vehicleId);
        
        return view('vehicles.maintenance.index', compact('vehicle'));
    }

    /**
     * عرض نموذج إضافة صيانة جديدة
     */
    public function create($vehicleId)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);
        return view('vehicles.maintenance.create', compact('vehicle'));
    }

    /**
     * حفظ الصيانة الجديدة
     */
    public function store(Request $request, $vehicleId)
    {
        $request->validate([
            'maintenance_date' => 'required|date',
            'maintenance_type' => 'required',
            'description' => 'required|string|max:1000',
            'labor_cost' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'technician' => 'nullable|string|max:255',
            'next_maintenance_date' => 'nullable|date',
            'next_maintenance_km' => 'nullable|integer|min:0',
            'notes' => 'nullable|string|max:1000',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'parts' => 'nullable|array',
            'parts.*.part_name' => 'required|string|max:255',
            'parts.*.quantity' => 'required|integer|min:1',
            'parts.*.unit_cost' => 'required|numeric|min:0',
            'parts.*.supplier' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // معالجة رفع الصور المتعددة
            $imagePaths = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('maintenance_images', 'public');
                    $imagePaths[] = $path;
                }
            }

            // إنشاء الصيانة
            $maintenance = Maintenance::create([
                'vehicle_id' => $vehicleId,
                'maintenance_date' => $request->maintenance_date,
                'maintenance_type' => $request->maintenance_type,
                'description' => $request->description,
                'labor_cost' => $request->labor_cost,
                'mileage' => $request->mileage,
                'technician' => $request->technician,
                'next_maintenance_date' => $request->next_maintenance_date,
                'next_maintenance_km' => $request->next_maintenance_km,
                'notes' => $request->notes,
                'images' => $imagePaths,
                'created_by' => auth()->id(),
            ]);

            // إضافة قطع الغيار إذا وجدت
            if ($request->has('parts')) {
                $partsCost = 0;
                
                foreach ($request->parts as $partData) {
                    $part = new MaintenancePart([
                        'part_name' => $partData['part_name'],
                        'quantity' => $partData['quantity'],
                        'unit_cost' => $partData['unit_cost'],
                        'supplier' => $partData['supplier'] ?? null,
                    ]);
                    
                    $part->calculateTotalCost();
                    $partsCost += $part->total_cost;
                    
                    $maintenance->parts()->save($part);
                }
                
                // تحديث تكاليف الصيانة
                $maintenance->update([
                    'parts_cost' => $partsCost,
                    'total_cost' => $maintenance->labor_cost + $partsCost,
                ]);
            }

            DB::commit();

            return redirect()->route('vehicles.maintenance.index', $vehicleId)
                ->with('success', 'تم إضافة الصيانة بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء إضافة الصيانة: ' . $e->getMessage());
        }
    }

    /**
     * عرض تفاصيل صيانة معينة
     */
    public function show($vehicleId, $maintenanceId)
    {
        $maintenance = Maintenance::with(['vehicle', 'parts'])->findOrFail($maintenanceId);
        
        return view('vehicles.maintenance.show', compact('maintenance'));
    }

    /**
     * حذف صيانة مع الصور
     */
    public function destroy($vehicleId, $maintenanceId)
    {
        $maintenance = Maintenance::findOrFail($maintenanceId);
        
        // حذف الصور من التخزين أولاً
        if ($maintenance->images) {
            foreach ($maintenance->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        
        $maintenance->delete();

        return redirect()->route('vehicles.maintenance.index', $vehicleId)
            ->with('success', 'تم حذف الصيانة بنجاح');
    }
    
   /**
 * عرض تقرير إجمالي الصيانة للسيارات
 */
public function report(Request $request)
{
    // تعيين القيم الافتراضية - آخر 30 يوم
    $startDate = $request->start_date ?? now()->subDays(30)->format('Y-m-d');
    $endDate = $request->end_date ?? now()->format('Y-m-d');
    $maintenanceType = $request->maintenance_type;
    
    // تحويل التواريخ إلى كائنات Carbon لتضمين الوقت
    $startDateTime = Carbon::parse($startDate)->startOfDay();
    $endDateTime = Carbon::parse($endDate)->endOfDay();
    
    // جلب بيانات الصيانة مجمعة حسب السيارة
    $vehiclesMaintenance = Vehicle::with(['maintenances' => function($query) use ($startDateTime, $endDateTime, $maintenanceType) {
            $query->whereBetween('maintenance_date', [$startDateTime, $endDateTime]);
            
            // إضافة فلتر نوع الصيانة إذا تم تحديده
            if ($maintenanceType) {
                $query->where('maintenance_type', $maintenanceType);
            }
        }])
        ->withCount(['maintenances as maintenance_count' => function($query) use ($startDateTime, $endDateTime, $maintenanceType) {
            $query->whereBetween('maintenance_date', [$startDateTime, $endDateTime]);
            
            // إضافة فلتر نوع الصيانة إذا تم تحديده
            if ($maintenanceType) {
                $query->where('maintenance_type', $maintenanceType);
            }
        }])
        ->withSum(['maintenances as total_cost_sum' => function($query) use ($startDateTime, $endDateTime, $maintenanceType) {
            $query->whereBetween('maintenance_date', [$startDateTime, $endDateTime]);
            
            // إضافة فلتر نوع الصيانة إذا تم تحديده
            if ($maintenanceType) {
                $query->where('maintenance_type', $maintenanceType);
            }
        }], 'total_cost')
        ->withSum(['maintenances as labor_cost_sum' => function($query) use ($startDateTime, $endDateTime, $maintenanceType) {
            $query->whereBetween('maintenance_date', [$startDateTime, $endDateTime]);
            
            // إضافة فلتر نوع الصيانة إذا تم تحديده
            if ($maintenanceType) {
                $query->where('maintenance_type', $maintenanceType);
            }
        }], 'labor_cost')
        ->withSum(['maintenances as parts_cost_sum' => function($query) use ($startDateTime, $endDateTime, $maintenanceType) {
            $query->whereBetween('maintenance_date', [$startDateTime, $endDateTime]);
            
            // إضافة فلتر نوع الصيانة إذا تم تحديده
            if ($maintenanceType) {
                $query->where('maintenance_type', $maintenanceType);
            }
        }], 'parts_cost')
        ->having('maintenance_count', '>', 0)
        ->get();

    return view('vehicles.maintenance.report', compact('vehiclesMaintenance', 'startDate', 'endDate', 'maintenanceType'));
}

    /**
     * حذف صورة معينة من الصيانة
     */
    public function deleteImage($vehicleId, $maintenanceId, $imageIndex)
    {
        try {
            $maintenance = Maintenance::findOrFail($maintenanceId);
            
            if ($maintenance->images && isset($maintenance->images[$imageIndex])) {
                // حذف الصورة من التخزين
                Storage::disk('public')->delete($maintenance->images[$imageIndex]);
                
                // حذف الصورة من المصفوفة
                $images = $maintenance->images;
                unset($images[$imageIndex]);
                $images = array_values($images); // إعادة ترتيب المفاتيح
                
                $maintenance->update(['images' => $images]);
            }
            
            return redirect()->back()->with('success', 'تم حذف الصورة بنجاح');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء حذف الصورة: ' . $e->getMessage());
        }
    }
}