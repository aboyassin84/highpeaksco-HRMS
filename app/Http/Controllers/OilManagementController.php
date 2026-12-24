<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Dispense;
use App\Models\Vehicle;
use App\Models\Employee;
use App\Models\BoardMember;
use App\Models\Project;
use App\Models\VehicleAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OilManagementController extends Controller
{
    // في OilManagementController.php - تعديل دالة index

public function index()
{
    // جلب المخزون
    $inventory = InventoryItem::orderBy('type')->orderBy('name')->get();
    
    // إحصائيات
    $oilsCount = $inventory->where('type', 'oil')->sum('quantity');
    $filtersCount = $inventory->where('type', 'filter')->sum('quantity');
    $lowStockItems = $inventory->filter(fn($item) => $item->isLowStock())->count();
    
// في OilManagementController.php - في دالة index عند تجميع الصرفيات

// في OilManagementController.php - تعديل دالة index داخل الـ map

$recentDispenses = Dispense::with(['inventoryItem', 'vehicle', 'employee', 'boardMember', 'employee.department'])
    ->latest('dispense_date')
    ->get()
    ->groupBy(function($dispense) {
        return $dispense->vehicle_id . '_' . $dispense->dispense_date->format('Y-m-d') . '_' . ($dispense->employee_id ?? $dispense->board_member_id);
    })
    ->map(function($group) {
        $first = $group->first();
        
        // ✅ جلب معلومات القسم من الموظف
        $departmentName = null;
        if ($first->employee_id && $first->employee && $first->employee->department) {
            $departmentName = $first->employee->department->name;
        } elseif ($first->board_member_id) {
            $departmentName = '';
        }
        // ✅ جلب معلومات القسم من الموظف
        // في OilManagementController.php - دالة index داخل الـ map

$projectName = null;
if ($first->employee_id && $first->employee) {
    // ✅ استخدم load('project') مسبقاً في الـ query أو استخدم العلاقة مباشرة
    $projectName = $first->employee->project->name ?? null;
} elseif ($first->board_member_id && $first->boardMember) {
    $projectName = $first->boardMember->project->name ?? null;
}
        
        // ✅ جلب معلومات الزيت (أول زيت في المجموعة)
        $oilItem = $group->firstWhere(fn($d) => $d->inventoryItem->type == 'oil');
        $oilInterval = $oilItem ? $oilItem->inventoryItem->maintenance_interval : null;
        
        // تجميع الزيوت
        $oils = $group->filter(fn($d) => $d->inventoryItem->type == 'oil');
        $oilTotal = $oils->sum('quantity');
        $oilNames = $oils->pluck('inventoryItem.name')->implode('، ');
        
        // تجميع الفلاتر
        $filters = $group->filter(fn($d) => $d->inventoryItem->type == 'filter');
        $filterTotal = $filters->count();
        $filterNames = $filters->pluck('inventoryItem.name')->implode('، ');
        
        return (object)[
            'date' => $first->dispense_date,
            'vehicle' => $first->vehicle,
            'person_name' => $first->person_name,
            'person_type' => $first->person_type,
            'department_name' => $departmentName,  // ✅ أضف هذا السطر
            'project_name' => $projectName,  // ✅ أضف هذا السطر
            'oil_total' => $oilTotal,
            'oil_names' => $oilNames,
            'oil_interval' => $oilInterval,
            'filter_total' => $filterTotal,
            'filter_names' => $filterNames,
            'current_mileage' => $first->current_mileage,
            'has_oil' => $oils->isNotEmpty(),
            'has_filter' => $filters->isNotEmpty(),
            'items' => $group
        ];
    })
    ->take(100);
    return view('oil-management.index', compact(
        'inventory', 'oilsCount', 'filtersCount', 'lowStockItems', 'recentDispenses'
    ));
}

// في OilManagementController.php - أضف هذه الدالة

// في OilManagementController.php

public function getLastDispense(Request $request)
{
    $vehicleId = $request->vehicle_id;
    $oilId = $request->oil_id;
    
    $lastDispense = Dispense::where('vehicle_id', $vehicleId)
        ->where('inventory_item_id', $oilId)
        ->where('is_filter_dispense', false)
        ->latest('dispense_date')
        ->first();
    
    $oil = InventoryItem::find($oilId);
    
    if ($lastDispense && $oil) {
        // ✅ تأكد من أن الأرقام صحيحة
        $lastMileage = (float) $lastDispense->current_mileage;
        $interval = (float) ($oil->maintenance_interval ?? 0);
        $nextMileage = $lastMileage + $interval;
        
        \Log::info('getLastDispense - lastMileage: ' . $lastMileage);
        \Log::info('getLastDispense - interval: ' . $interval);
        \Log::info('getLastDispense - nextMileage: ' . $nextMileage);
        
        return response()->json([
            'has_last_dispense' => true,
            'last_dispense_mileage' => $lastMileage,
            'next_mileage' => $nextMileage,
            'maintenance_interval' => $interval,
            'last_dispense_date' => $lastDispense->dispense_date->format('Y-m-d')
        ]);
    }
    
    return response()->json([
        'has_last_dispense' => false,
        'maintenance_interval' => $oil ? (float) ($oil->maintenance_interval ?? 0) : null
    ]);
}
    
    public function inventoryCreate()
    {
        return view('oil-management.inventory.create');
    }
    
    // في OilManagementController.php - تعديل دالة inventoryStore

public function inventoryStore(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:oil,filter',
        'category' => 'nullable|string|max:255',
        'quantity' => 'required|numeric|min:0',
        'minimum_quantity' => 'nullable|numeric|min:0',
        'maintenance_interval' => 'nullable|integer|min:0'  // ✅ أضف هذا
    ]);
    
    InventoryItem::create([
        'name' => $request->name,
        'type' => $request->type,
        'category' => $request->category,
        'quantity' => $request->quantity,
        'minimum_quantity' => $request->minimum_quantity ?? 0,
        'unit' => $request->type == 'oil' ? 'لتر' : 'قطعة',
        'maintenance_interval' => $request->maintenance_interval ?? null,  // ✅ أضف هذا
    ]);
    
    return redirect()->route('oil-management.index')
        ->with('success', 'تم الإضافة بنجاح ✅');
}
    
    public function inventoryUpdateQuantity(Request $request, InventoryItem $item)
    {
        $request->validate(['additional_quantity' => 'required|numeric|min:0.1']);
        $item->updateQuantity($request->additional_quantity, 'add');
        return back()->with('success', "تم إضافة {$request->additional_quantity} {$item->unit} ✅");
    }
    
    /**
     * صفحة صرف الزيوت والفلاتر - النظام الأصلي
     */
    public function dispenseCreate(Request $request)
    {
        // الزيوت المتاحة
        $oils = InventoryItem::where('type', 'oil')
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get();
        
        // الفلاتر المتاحة
        $filters = InventoryItem::where('type', 'filter')
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get();
        
        // المشاريع للفلترة
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        $selectedProjectId = $request->project_id;
        if ($selectedProjectId && !in_array((int) $selectedProjectId, array_map('intval', $projectIds))) {
            $selectedProjectId = null;
        }
        $employees = collect();
        
        if ($selectedProjectId) {
            // جلب الموظفين الذين لديهم سيارات في هذا المشروع
            $employees = Employee::where('project_id', $selectedProjectId)
                ->whereHas('vehicleAssignments', function($q) {
                    $q->whereNull('return_date');
                })
                ->with(['vehicleAssignments' => function($q) {
                    $q->whereNull('return_date')->with('vehicle');
                }])
                ->get()
                ->map(function($employee) {
                    $employee->type = 'employee';
                    $employee->display_name = $employee->name . ' (موظف)';
                    $employee->person_id = 'emp_' . $employee->id;
                    $employee->vehicles_list = $employee->vehicleAssignments->whereNull('return_date')
                        ->pluck('vehicle.name', 'vehicle.id')
                        ->toArray();
                    return $employee;
                });
            
            // جلب أعضاء المجلس الذين لديهم سيارات في هذا المشروع
            $boardMembers = BoardMember::where('project_id', $selectedProjectId)
                ->whereHas('vehicleAssignments', function($q) {
                    $q->whereNull('return_date');
                })
                ->with(['vehicleAssignments' => function($q) {
                    $q->whereNull('return_date')->with('vehicle');
                }])
                ->get()
                ->map(function($boardMember) {
                    $boardMember->type = 'board_member';
                    $boardMember->display_name = $boardMember->name . ' (مدير)';
                    $boardMember->person_id = 'board_' . $boardMember->id;
                    $boardMember->vehicles_list = $boardMember->vehicleAssignments->whereNull('return_date')
                        ->pluck('vehicle.name', 'vehicle.id')
                        ->toArray();
                    return $boardMember;
                });
            
            $employees = $employees->merge($boardMembers);
        }
        
        $vehicles = collect();
        $selectedPersonId = $request->person_id;
        
        if ($selectedPersonId && $selectedProjectId) {
            // جلب سيارات الشخص المختار
            if (str_starts_with($selectedPersonId, 'emp_')) {
                $employeeId = (int) str_replace('emp_', '', $selectedPersonId);
                $person = Employee::find($employeeId);
                if ($person) {
                    $vehicles = $person->vehicleAssignments()
                        ->whereNull('return_date')
                        ->with('vehicle')
                        ->get()
                        ->pluck('vehicle');
                }
            } elseif (str_starts_with($selectedPersonId, 'board_')) {
                $boardMemberId = (int) str_replace('board_', '', $selectedPersonId);
                $person = BoardMember::find($boardMemberId);
                if ($person) {
                    $vehicles = $person->vehicleAssignments()
                        ->whereNull('return_date')
                        ->with('vehicle')
                        ->get()
                        ->pluck('vehicle');
                }
            }
        }
        
        return view('oil-management.dispense.create', compact(
            'oils', 'filters', 'projects', 'employees', 'vehicles', 'selectedProjectId', 'selectedPersonId'
        ));
    }
    
    /**
     * حفظ صرف الزيوت والفلاتر
     */
    // في OilManagementController.php - تعديل دالة dispenseStore

public function dispenseStore(Request $request)
{
    $request->validate([
        'vehicle_id' => 'required|exists:vehicles,id',
        'person_id' => 'required|string',
        'current_mileage' => 'required|integer|min:0',
        'dispense_date' => 'required|date',
        'notes' => 'nullable|string'
    ]);
    
    // معالجة الشخص
    $employeeId = null;
    $boardMemberId = null;
    
    if (str_starts_with($request->person_id, 'emp_')) {
        $employeeId = (int) str_replace('emp_', '', $request->person_id);
    } elseif (str_starts_with($request->person_id, 'board_')) {
        $boardMemberId = (int) str_replace('board_', '', $request->person_id);
    }
    
    DB::beginTransaction();
    
    try {
        // 1. صرف الزيت (إذا وجد)
        if ($request->oil_item_id && $request->oil_quantity) {
            $oil = InventoryItem::findOrFail($request->oil_item_id);
            
            if ($oil->type != 'oil') {
                throw new \Exception("الصنف المحدد ليس زيتاً");
            }
            
            if ($oil->quantity < $request->oil_quantity) {
                throw new \Exception("الكمية المطلوبة من {$oil->name} غير متوفرة. المتوفر: {$oil->quantity}");
            }
            
            Dispense::create([
                'inventory_item_id' => $request->oil_item_id,
                'vehicle_id' => $request->vehicle_id,
                'quantity' => $request->oil_quantity,
                'current_mileage' => $request->current_mileage,
                'dispense_date' => $request->dispense_date,
                'employee_id' => $employeeId,
                'board_member_id' => $boardMemberId,
                'is_filter_dispense' => false,
                'notes' => $request->notes,
                'created_by' => Auth::id()
            ]);
            
            $oil->updateQuantity($request->oil_quantity, 'subtract');
        }
        
        // 2. صرف الفلاتر (إذا وجدت)
        if ($request->has('filters') && is_array($request->filters)) {
            $usedFilterTypes = [];
            
            foreach ($request->filters as $filterData) {
                if (empty($filterData['item_id']) || empty($filterData['quantity'])) {
                    continue;
                }
                
                $filter = InventoryItem::findOrFail($filterData['item_id']);
                
                if ($filter->type != 'filter') {
                    throw new \Exception("الصنف المحدد ليس فلتراً");
                }
                
                // التحقق من عدم تكرار نفس نوع الفلتر
                if (in_array($filter->category, $usedFilterTypes)) {
                    throw new \Exception("لا يمكن صرف نفس نوع الفلتر ({$filter->category}) مرتين");
                }
                $usedFilterTypes[] = $filter->category;
                
                if ($filter->quantity < $filterData['quantity']) {
                    throw new \Exception("الكمية المطلوبة من {$filter->name} غير متوفرة. المتوفر: {$filter->quantity}");
                }
                
                Dispense::create([
                    'inventory_item_id' => $filterData['item_id'],
                    'vehicle_id' => $request->vehicle_id,
                    'quantity' => $filterData['quantity'],
                    'current_mileage' => $request->current_mileage,
                    'dispense_date' => $request->dispense_date,
                    'employee_id' => $employeeId,
                    'board_member_id' => $boardMemberId,
                    'is_filter_dispense' => true,
                    'notes' => $request->notes,
                    'created_by' => Auth::id()
                ]);
                
                $filter->updateQuantity($filterData['quantity'], 'subtract');
            }
        }
        
        DB::commit();
        
        $vehicle = Vehicle::find($request->vehicle_id);
        $message = "تم تسجيل صرف";
        
        if ($request->oil_item_id && $request->filters) {
            $message .= " الزيت والفلاتر";
        } elseif ($request->oil_item_id) {
            $message .= " الزيت";
        } elseif ($request->filters) {
            $message .= " الفلاتر";
        }
        
        return redirect()->route('oil-management.dispense.report')
            ->with('success', "{$message} للسيارة {$vehicle->name} بنجاح ✅");
            
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => $e->getMessage()])->withInput();
    }
}
    
    // في OilManagementController.php - أضف هذه الدوال

/**
 * تحديث الصرفية (عن طريق المودال)
 */
// في OilManagementController.php - تحديث دالة dispenseUpdate

public function dispenseUpdate(Request $request, $id)
{
    $dispense = Dispense::findOrFail($id);
    
    $request->validate([
        'quantity' => 'required|numeric|min:0.01',
        'current_mileage' => 'required|integer|min:0',
        'dispense_date' => 'required|date',
        'notes' => 'nullable|string'
    ]);
    
    DB::beginTransaction();
    
    try {
        // الحصول على الصنف
        $item = InventoryItem::find($dispense->inventory_item_id);
        
        // حساب الفرق بين الكمية القديمة والجديدة
        $oldQuantity = $dispense->quantity;
        $newQuantity = $request->quantity;
        $quantityDiff = $newQuantity - $oldQuantity;
        
        // التحقق من توفر الكمية إذا كانت الزيادة
        if ($quantityDiff > 0 && $item->quantity < $quantityDiff) {
            throw new \Exception("الكمية المطلوبة غير متوفرة في المخزون. المتوفر: {$item->quantity} {$item->unit}");
        }
        
        // تحديث المخزون
        if ($quantityDiff != 0) {
            $item->updateQuantity(abs($quantityDiff), $quantityDiff > 0 ? 'subtract' : 'add');
        }
        
        // تحديث بيانات الصرفية
        $dispense->update([
            'quantity' => $newQuantity,
            'current_mileage' => $request->current_mileage,
            'dispense_date' => $request->dispense_date,
            'notes' => $request->notes
        ]);
        
        DB::commit();
        
        return redirect()->route('oil-management.dispense.report')
            ->with('success', 'تم تحديث الصرفية بنجاح ✅');
            
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => $e->getMessage()]);
    }
}

/**
 * حذف الصرفية
 */
public function dispenseDestroy($id)
{
    $dispense = Dispense::findOrFail($id);
    
    DB::beginTransaction();
    
    try {
        // إعادة الكمية إلى المخزون
        $item = InventoryItem::find($dispense->inventory_item_id);
        $item->updateQuantity($dispense->quantity, 'add');
        
        // حذف الصرفية
        $dispense->delete();
        
        DB::commit();
        
        return redirect()->route('oil-management.dispense.report')
            ->with('success', 'تم حذف الصرفية واسترجاع الكمية للمخزون ✅');
            
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => $e->getMessage()]);
    }
}

// في OilManagementController.php - تحديث دالة dispenseReport

public function dispenseReport(Request $request)
{
    $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
    $requestedProjectId = $request->project_id;
    if ($requestedProjectId && !in_array((int) $requestedProjectId, array_map('intval', $projectIds))) {
        $requestedProjectId = null;
    }

    $query = Dispense::with(['inventoryItem', 'vehicle', 'employee', 'boardMember', 'employee.project', 'boardMember.project'])
        ->latest('dispense_date')
        ->where(function ($q) use ($projectIds) {
            $q->whereHas('employee', function ($eq) use ($projectIds) {
                $eq->whereIn('project_id', $projectIds);
            })->orWhereHas('boardMember', function ($bq) use ($projectIds) {
                $bq->whereIn('project_id', $projectIds);
            });
        });
    
    // تعيين التاريخ الافتراضي: أول يوم في الشهر الحالي
    $defaultFromDate = date('Y-m-01');
    $defaultToDate = date('Y-m-d');
    
    $fromDate = $request->from_date ?? $defaultFromDate;
    $toDate = $request->to_date ?? $defaultToDate;
    
    // تطبيق فلتر التاريخ
    $query->whereDate('dispense_date', '>=', $fromDate)
          ->whereDate('dispense_date', '<=', $toDate);
    
    // ✅ فلتر المشروع
    if ($requestedProjectId) {
        $projectId = $requestedProjectId;
        $query->where(function($q) use ($projectId) {
            $q->whereHas('employee', function($eq) use ($projectId) {
                $eq->where('project_id', $projectId);
            })->orWhereHas('boardMember', function($bq) use ($projectId) {
                $bq->where('project_id', $projectId);
            });
        });
    }
    
    // فلاتر أخرى
    if ($request->type && $request->type != 'all') {
        $query->whereHas('inventoryItem', fn($q) => $q->where('type', $request->type));
    }
    
    if ($request->vehicle_id) {
        $query->where('vehicle_id', $request->vehicle_id);
    }
    
    $dispenses = $query->paginate(50);
    
    // جلب السيارات التي لها صرفيات في الفترة المحددة
    $vehicleIdsWithDispenses = Dispense::whereDate('dispense_date', '>=', $fromDate)
        ->whereDate('dispense_date', '<=', $toDate);
    
    if ($request->project_id) {
        $vehicleIdsWithDispenses->where(function($q) use ($request) {
            $q->whereHas('employee', function($eq) use ($request) {
                $eq->where('project_id', $request->project_id);
            })->orWhereHas('boardMember', function($bq) use ($request) {
                $bq->where('project_id', $request->project_id);
            });
        });
    }
    
    $vehicleIdsWithDispenses = $vehicleIdsWithDispenses->distinct()->pluck('vehicle_id');
    $vehiclesWithDispenses = Vehicle::whereIn('id', $vehicleIdsWithDispenses)->orderBy('name')->get();
    
    // إحصائيات
    $totalOilLiters = Dispense::whereHas('inventoryItem', fn($q) => $q->where('type', 'oil'))
        ->whereDate('dispense_date', '>=', $fromDate)
        ->whereDate('dispense_date', '<=', $toDate);
    
    if ($request->project_id) {
        $totalOilLiters->where(function($q) use ($request) {
            $q->whereHas('employee', fn($eq) => $eq->where('project_id', $request->project_id))
              ->orWhereHas('boardMember', fn($bq) => $bq->where('project_id', $request->project_id));
        });
    }
    $totalOilLiters = $totalOilLiters->sum('quantity');
    
    $totalFilters = Dispense::whereHas('inventoryItem', fn($q) => $q->where('type', 'filter'))
        ->whereDate('dispense_date', '>=', $fromDate)
        ->whereDate('dispense_date', '<=', $toDate);
    
    if ($request->project_id) {
        $totalFilters->where(function($q) use ($request) {
            $q->whereHas('employee', fn($eq) => $eq->where('project_id', $request->project_id))
              ->orWhereHas('boardMember', fn($bq) => $bq->where('project_id', $request->project_id));
        });
    }
    $totalFilters = $totalFilters->sum('quantity');
    
    $totalDispenses = Dispense::whereDate('dispense_date', '>=', $fromDate)
        ->whereDate('dispense_date', '<=', $toDate);
    
    if ($request->project_id) {
        $totalDispenses->where(function($q) use ($request) {
            $q->whereHas('employee', fn($eq) => $eq->where('project_id', $request->project_id))
              ->orWhereHas('boardMember', fn($bq) => $bq->where('project_id', $request->project_id));
        });
    }
    $totalDispenses = $totalDispenses->count();
    
    // إحصائيات الشهر السابق للمقارنة
    $lastMonthFrom = date('Y-m-01', strtotime('-1 month'));
    $lastMonthTo = date('Y-m-t', strtotime('-1 month'));
    
    $lastMonthOilLiters = Dispense::whereHas('inventoryItem', fn($q) => $q->where('type', 'oil'))
        ->whereDate('dispense_date', '>=', $lastMonthFrom)
        ->whereDate('dispense_date', '<=', $lastMonthTo);
    
    if ($request->project_id) {
        $lastMonthOilLiters->where(function($q) use ($request) {
            $q->whereHas('employee', fn($eq) => $eq->where('project_id', $request->project_id))
              ->orWhereHas('boardMember', fn($bq) => $bq->where('project_id', $request->project_id));
        });
    }
    $lastMonthOilLiters = $lastMonthOilLiters->sum('quantity');
    
    $lastMonthFilters = Dispense::whereHas('inventoryItem', fn($q) => $q->where('type', 'filter'))
        ->whereDate('dispense_date', '>=', $lastMonthFrom)
        ->whereDate('dispense_date', '<=', $lastMonthTo);
    
    if ($request->project_id) {
        $lastMonthFilters->where(function($q) use ($request) {
            $q->whereHas('employee', fn($eq) => $eq->where('project_id', $request->project_id))
              ->orWhereHas('boardMember', fn($bq) => $bq->where('project_id', $request->project_id));
        });
    }
    $lastMonthFilters = $lastMonthFilters->sum('quantity');
    
    // جلب المشاريع للفلتر
    $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
    
    return view('oil-management.dispense.report', compact(
        'dispenses', 'totalOilLiters', 'totalFilters', 'totalDispenses', 
        'vehiclesWithDispenses', 'fromDate', 'toDate',
        'lastMonthOilLiters', 'lastMonthFilters', 'projects'
    ));
}
    
    /**
     * API: جلب الأشخاص حسب المشروع
     */
    public function getPeopleByProject($projectId)
    {
        $employees = Employee::where('project_id', $projectId)
            ->whereHas('vehicleAssignments', fn($q) => $q->whereNull('return_date'))
            ->get()
            ->map(fn($e) => [
                'id' => 'emp_' . $e->id,
                'name' => $e->name,
                'type' => 'موظف'
            ]);
        
        $boardMembers = BoardMember::where('project_id', $projectId)
            ->whereHas('vehicleAssignments', fn($q) => $q->whereNull('return_date'))
            ->get()
            ->map(fn($b) => [
                'id' => 'board_' . $b->id,
                'name' => $b->name,
                'type' => 'مدير'
            ]);
        
        return response()->json($employees->merge($boardMembers));
    }
    
    /**
     * API: جلب سيارات الشخص
     */
    public function getVehiclesByPerson($personId)
    {
        $vehicles = [];
        
        if (str_starts_with($personId, 'emp_')) {
            $employeeId = (int) str_replace('emp_', '', $personId);
            $employee = Employee::find($employeeId);
            if ($employee) {
                $vehicles = $employee->vehicleAssignments()
                    ->whereNull('return_date')
                    ->with('vehicle')
                    ->get()
                    ->map(fn($a) => [
                        'id' => $a->vehicle->id,
                        'name' => $a->vehicle->name,
                        'plate_number' => $a->vehicle->plate_number
                    ]);
            }
        } elseif (str_starts_with($personId, 'board_')) {
            $boardMemberId = (int) str_replace('board_', '', $personId);
            $boardMember = BoardMember::find($boardMemberId);
            if ($boardMember) {
                $vehicles = $boardMember->vehicleAssignments()
                    ->whereNull('return_date')
                    ->with('vehicle')
                    ->get()
                    ->map(fn($a) => [
                        'id' => $a->vehicle->id,
                        'name' => $a->vehicle->name,
                        'plate_number' => $a->vehicle->plate_number
                    ]);
            }
        }
        
        return response()->json($vehicles);
    }
    
    public function getRemainingQuantity($itemId)
    {
        $item = InventoryItem::findOrFail($itemId);
        return response()->json([
            'quantity' => $item->quantity,
            'unit' => $item->unit,
            'name' => $item->name
        ]);
    }
}
