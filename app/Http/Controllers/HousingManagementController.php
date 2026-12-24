<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Housing;
use App\Models\HousingApartment;
use App\Models\HousingRoom;
use App\Models\EmployeeHousing;
use App\Models\HousingTransfer;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HousingManagementController extends Controller
{
 /**
 * عرض صفحة السكن الرئيسية
 * Route: Employee/housing
 * Name: Employee_housing.index
 */
public function index(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    // ✅ بناء الاستعلام مع الفلاتر
    $query = Housing::with([
        'apartments.rooms' => function($query) {
            $query->where('is_active', true);
        },
        'apartments.rooms.employees',
        'project'
    ])
    ->whereIn('project_id', $projectIds)
    ->where('is_active', true);

    // ✅ فلتر المشاريع (متعدد)
    if ($request->filled('project_ids')) {
        $selectedProjects = $request->project_ids;
        // التأكد من أن القيم مصفوفة
        if (!is_array($selectedProjects)) {
            $selectedProjects = [$selectedProjects];
        }
        $query->whereIn('project_id', $selectedProjects);
    }

    // ✅ فلتر السكن (متعدد) - جديد
    if ($request->filled('housing_ids')) {
        $selectedHousing = $request->housing_ids;
        // التأكد من أن القيم مصفوفة
        if (!is_array($selectedHousing)) {
            $selectedHousing = [$selectedHousing];
        }
        $query->whereIn('id', $selectedHousing);
    }

    // ✅ فلتر الموظف (يبحث عن الموظف في أي غرفة)
    if ($request->filled('employee_id')) {
        $employeeId = $request->employee_id;
        $query->whereHas('apartments.rooms.employees', function($q) use ($employeeId) {
            $q->where('employee_id', $employeeId);
        });
    }

    $housingList = $query->get();

    // ✅ حساب الإحصائيات لكل سكن
    $housingList->each(function($housing) {
        // إجمالي السعة
        $totalCapacity = $housing->apartments->sum(function($apt) {
            return $apt->rooms->sum('capacity');
        });
        
        // إجمالي الموظفين
        $totalEmployees = $housing->apartments->sum(function($apt) {
            return $apt->rooms->sum('current_occupancy');
        });
        
        // الأماكن الفاضية
        $availableSpaces = $totalCapacity - $totalEmployees;
        
        // حساب إحصائيات كل شقة
        $apartmentStats = [];
        foreach ($housing->apartments as $apt) {
            $aptCapacity = $apt->rooms->sum('capacity');
            $aptEmployees = $apt->rooms->sum('current_occupancy');
            $apartmentStats[] = [
                'name' => $apt->name,
                'rooms' => $apt->rooms->count(),
                'total_capacity' => $aptCapacity,
                'total_employees' => $aptEmployees,
                'available_spaces' => $aptCapacity - $aptEmployees,
                'id' => $apt->id,
                'has_space' => ($aptCapacity - $aptEmployees) > 0
            ];
        }
        
        // عدد الغرف الفاضية تماماً
        $emptyRooms = $housing->apartments->sum(function($apt) {
            return $apt->rooms->filter(function($room) {
                return $room->current_occupancy == 0;
            })->count();
        });
        
        // عدد الغرف المتاحة (فيها مكان فاضي)
        $availableRooms = $housing->apartments->sum(function($apt) {
            return $apt->rooms->filter(function($room) {
                return $room->current_occupancy < $room->capacity;
            })->count();
        });
        
        // عدد الغرف الممتلئة
        $fullRooms = $housing->apartments->sum(function($apt) {
            return $apt->rooms->filter(function($room) {
                return $room->current_occupancy > 0 && $room->current_occupancy >= $room->capacity;
            })->count();
        });
        
        // أفضل غرفة للتسجيل
        $bestRoom = null; 
        $maxAvailable = 0;
        foreach ($housing->apartments as $apt) {
            foreach ($apt->rooms as $room) {
                $available = $room->capacity - $room->current_occupancy;
                if ($available > $maxAvailable) {
                    $maxAvailable = $available;
                    $bestRoom = $room;
                }
            }
        }
        
        $housing->total_capacity = $totalCapacity;
        $housing->total_employees = $totalEmployees;
        $housing->available_spaces = $availableSpaces;
        $housing->empty_rooms = $emptyRooms;
        $housing->available_rooms = $availableRooms;
        $housing->full_rooms = $fullRooms; 
        $housing->best_room = $bestRoom;
        $housing->best_room_available = $maxAvailable;
        $housing->apartment_stats = $apartmentStats;
    });

    // ✅ جلب المشاريع للفلتر
    $projects = Project::whereIn('id', $projectIds)->get();

    // ✅ جلب جميع الموظفين للفلتر
    $employees = Employee::whereIn('project_id', $projectIds)
        ->where('is_active', true)
        ->whereHas('employeeHousing', function($query) {
            $query->where('is_active', true);
        })
        ->orderBy('name')
        ->get(['id', 'name']);

    // ✅ جلب جميع وحدات السكن للفلتر (بدون تصفية)
    $allHousing = Housing::whereIn('project_id', $projectIds)
        ->where('is_active', true)
        ->orderBy('name')
        ->get(['id', 'name', 'project_id']);

    return view('Employee_housing.index', compact('housingList', 'projects', 'employees', 'allHousing', 'projectIds'));
}
 /**
/**
 * عرض تفاصيل سكن معين
 * Route: Employee/housing/{id}
 * Name: Employee_housing.show
 */
public function show($id)
{
    $housing = Housing::with([
        'apartments' => function($query) {
            $query->where('is_active', true);
        },
        'apartments.rooms' => function($query) {
            $query->where('is_active', true);
        },
        'apartments.rooms.employees',
        'project'
    ])->findOrFail($id);

    // التحقق من الصلاحية
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    if (!in_array($housing->project_id, $projectIds)) {
        abort(403, 'غير مصرح لك');
    }

    // ✅ جلب جميع الموظفين النشطين (بدون فلتر المشروع)
    $availableEmployees = Employee::where('is_active', true)
        ->whereDoesntHave('employeeHousing', function($query) {
            $query->where('is_active', true);
        })
        ->orderBy('name')
        ->get(['id', 'name', 'job_title', 'project_id']);

    // ✅ جلب جميع السكنات الأخرى (بدون فلتر المشروع)
    $otherHousing = Housing::where('is_active', true)
        ->where('id', '!=', $housing->id)
        ->with('apartments.rooms')
        ->get();

    return view('Employee_housing.show', compact('housing', 'availableEmployees', 'otherHousing'));
}

    /**
     * إنشاء سكن جديد
     * Route: Employee/housing (POST)
     * Name: Employee_housing.store
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'total_apartments' => 'required|integer|min:1|max:20',
            'details' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            // إنشاء السكن
            $housing = Housing::create([
                'name' => $request->name,
                'project_id' => $request->project_id,
                'total_apartments' => $request->total_apartments,
                'details' => $request->details,
                'notes' => $request->notes,
                'is_active' => true,
            ]);

            // إنشاء الشقق تلقائياً
            for ($i = 1; $i <= $request->total_apartments; $i++) {
                HousingApartment::create([
                    'housing_id' => $housing->id,
                    'name' => 'شقة ' . $i,
                    'total_rooms' => 0,
                    'is_active' => true,
                ]);
            }
        });

        return redirect()->route('Employee_housing.index')
            ->with('success', '✅ تم إنشاء السكن بنجاح');
    }

    /**
     * تحديث تفاصيل السكن
     * Route: Employee/housing/{id} (POST)
     * Name: Employee_housing.update
     */
    public function update(Request $request, $id)
    {
        $housing = Housing::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $housing->update([
            'name' => $request->name,
            'details' => $request->details,
            'notes' => $request->notes,
        ]);

        return redirect()->route('Employee_housing.show', $housing->id)
            ->with('success', '✅ تم تحديث السكن بنجاح');
    }

    /**
     * تحديث عدد غرف الشقة مع تحديد سعة كل غرفة
     * Route: Employee/housing/apartment/{apartmentId}/rooms (POST)
     * Name: Employee_housing.apartment.update-rooms
     */
    public function updateApartmentRooms(Request $request, $apartmentId)
    {
        $request->validate([
            'total_rooms' => 'required|integer|min:0|max:10',
            'capacities' => 'nullable|array',
            'capacities.*' => 'integer|min:1|max:20',
            'new_capacities' => 'nullable|array',
            'new_capacities.*' => 'integer|min:1|max:20',
        ]);

        $apartment = HousingApartment::with('housing')->findOrFail($apartmentId);
        
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($apartment->housing->project_id, $projectIds)) {
            abort(403);
        }

        $currentRooms = $apartment->rooms()->count();
        $newTotal = (int)$request->total_rooms;

        DB::transaction(function () use ($apartment, $currentRooms, $newTotal, $request) {
            // 1️⃣ تحديث سعة الغرف الموجودة
            if ($request->has('capacities')) {
                foreach ($request->capacities as $roomId => $capacity) {
                    $room = HousingRoom::find($roomId);
                    if ($room && $room->apartment_id == $apartment->id) {
                        if ($capacity < $room->current_occupancy) {
                            throw new \Exception(
                                '❌ لا يمكن تقليل سعة غرفة ' . $room->room_number . 
                                ' عن عدد السكان الحاليين (' . $room->current_occupancy . ')'
                            );
                        }
                        $room->update(['capacity' => $capacity]);
                    }
                }
            }

            // 2️⃣ إضافة غرف جديدة
            if ($newTotal > $currentRooms) {
                for ($i = $currentRooms + 1; $i <= $newTotal; $i++) {
                    $capacity = $request->new_capacities[$i] ?? 4;
                    HousingRoom::create([
                        'apartment_id' => $apartment->id,
                        'room_number' => $i,
                        'capacity' => $capacity,
                        'current_occupancy' => 0,
                        'is_active' => true,
                    ]);
                }
            } 
            // 3️⃣ حذف الغرف الزائدة
            elseif ($newTotal < $currentRooms) {
                $roomsToDelete = $apartment->rooms()
                    ->where('current_occupancy', 0)
                    ->orderBy('room_number', 'desc')
                    ->limit($currentRooms - $newTotal)
                    ->get();

                if ($roomsToDelete->count() < ($currentRooms - $newTotal)) {
                    throw new \Exception('❌ لا يمكن حذف غرف بها موظفين');
                }

                foreach ($roomsToDelete as $room) {
                    $room->delete();
                }
            }

            // 4️⃣ تحديث عدد الغرف في الشقة
            $apartment->update(['total_rooms' => $newTotal]);
        });

        return redirect()->back()
            ->with('success', '✅ تم تحديث الغرف وسعاتها بنجاح');
    }

/**
 * تسجيل موظف في غرفة
 * Route: Employee/housing/assign (POST)
 * Name: Employee_housing.assign
 */
public function assignEmployee(Request $request)
{
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'room_id' => 'required|exists:housing_rooms,id',
    ]);

    $room = HousingRoom::with('apartment.housing')->findOrFail($request->room_id);
    
    if ($room->current_occupancy >= $room->capacity) {
        return redirect()->back()->with('error', '❌ الغرفة ممتلئة');
    }

    // ✅ التحقق من وجود سجل نشط
    $existing = EmployeeHousing::where('employee_id', $request->employee_id)
        ->where('is_active', true)
        ->first();

    if ($existing) {
        return redirect()->back()->with('error', '❌ هذا الموظف مسجل بالفعل في غرفة أخرى');
    }

    DB::transaction(function () use ($request, $room) {
        // ✅ استخدام create مباشرة
        EmployeeHousing::create([
            'employee_id' => $request->employee_id,
            'room_id' => $request->room_id,
            'is_active' => true,
            'assigned_date' => now(),
            'created_by' => Auth::id(),
            'notes' => 'تم التسجيل في ' . $room->apartment->housing->name . ' - ' . $room->apartment->name . ' - غرفة ' . $room->room_number,
        ]);

        $room->increment('current_occupancy');

        // ✅ تحديث عنوان الموظف باسم السكن
        Employee::where('id', $request->employee_id)->update([
            'address' => $room->apartment->housing->name
        ]);
    });

    return redirect()->back()->with('success', '✅ تم تسجيل الموظف في السكن بنجاح');
}
   public function transferEmployee(Request $request)
{
    $request->validate([
        'employee_housing_id' => 'required|exists:employee_housing,id',
        'new_room_id' => 'required|exists:housing_rooms,id',
    ]);

    $employeeHousing = EmployeeHousing::with(['employee', 'room.apartment.housing'])->findOrFail($request->employee_housing_id);
    $oldRoom = $employeeHousing->room;
    $newRoom = HousingRoom::with('apartment.housing')->findOrFail($request->new_room_id);

    if ($newRoom->current_occupancy >= $newRoom->capacity) {
        return redirect()->back()->with('error', '❌ الغرفة الجديدة ممتلئة');
    }

    DB::transaction(function () use ($employeeHousing, $oldRoom, $newRoom) {
        $employeeId = $employeeHousing->employee_id;

        // 1️⃣ ✅ حذف أي سجلات غير نشطة قديمة (باستثناء السجل الحالي)
        EmployeeHousing::where('employee_id', $employeeId)
            ->where('is_active', false)
            ->where('id', '!=', $employeeHousing->id)
            ->delete();

        // 2️⃣ ✅ حذف أي سجلات نشطة أخرى (باستثناء السجل الحالي)
        EmployeeHousing::where('employee_id', $employeeId)
            ->where('is_active', true)
            ->where('id', '!=', $employeeHousing->id)
            ->delete();

        // 3️⃣ إلغاء تفعيل السجل القديم
        $employeeHousing->update([
            'is_active' => false,
            'move_out_date' => now(),
            'notes' => 'تم النقل من غرفة ' . $oldRoom->room_number . ' إلى غرفة ' . $newRoom->room_number,
        ]);

        // 4️⃣ ✅ أنشئ سجل جديد
        EmployeeHousing::create([
            'employee_id' => $employeeId,
            'room_id' => $newRoom->id,
            'is_active' => true,
            'assigned_date' => now(),
            'created_by' => Auth::id(),
            'notes' => 'تم النقل من غرفة ' . $oldRoom->room_number . ' إلى غرفة ' . $newRoom->room_number,
        ]);

        $oldRoom->decrement('current_occupancy');
        $newRoom->increment('current_occupancy');

        HousingTransfer::create([
            'employee_id' => $employeeId,
            'from_room_id' => $oldRoom->id,
            'to_room_id' => $newRoom->id,
            'from_housing_id' => $oldRoom->apartment->housing_id,
            'to_housing_id' => $newRoom->apartment->housing_id,
            'transfer_date' => now(),
            'transfer_type' => 'internal',
            'transferred_by' => Auth::id(),
        ]);
    });

    return redirect()->back()->with('success', '✅ تم نقل الموظف بنجاح');
}

    /**
 * نقل موظف لسكن آخر - يتغير العنوان
 * Route: Employee/housing/transfer-other (POST)
 * Name: Employee_housing.transfer.other
 */
public function transferToOtherHousing(Request $request)
{
    $request->validate([
        'employee_housing_id' => 'required|exists:employee_housing,id',
        'new_room_id' => 'required|exists:housing_rooms,id',
    ]);

    $employeeHousing = EmployeeHousing::with(['employee', 'room.apartment.housing'])->findOrFail($request->employee_housing_id);
    $oldRoom = $employeeHousing->room;
    $newRoom = HousingRoom::with('apartment.housing')->findOrFail($request->new_room_id);

    if ($newRoom->current_occupancy >= $newRoom->capacity) {
        return redirect()->back()->with('error', '❌ الغرفة الجديدة ممتلئة');
    }

    // ✅ إزالة التحقق من المشروع (أو تعديله)
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    // إذا كنت عاوز تسمح بالنقل لأي سكن، امسح هذا الشرط أو عدله
    // if (!in_array($newRoom->apartment->housing->project_id, $projectIds)) {
    //     return redirect()->back()->with('error', '❌ غير مصرح لك بهذا المشروع');
    // }

    DB::transaction(function () use ($employeeHousing, $oldRoom, $newRoom) {
        // 1️⃣ إلغاء تفعيل السجل القديم
        $employeeHousing->update([
            'is_active' => false,
            'move_out_date' => now(),
            'notes' => 'تم النقل إلى سكن آخر: ' . $newRoom->apartment->housing->name,
        ]);

        // 2️⃣ إنشاء سجل جديد
        EmployeeHousing::create([
            'employee_id' => $employeeHousing->employee_id,
            'room_id' => $newRoom->id,
            'is_active' => true,
            'assigned_date' => now(),
            'created_by' => Auth::id(),
            'notes' => 'تم النقل من ' . $oldRoom->apartment->housing->name . ' إلى ' . $newRoom->apartment->housing->name,
        ]);

        $oldRoom->decrement('current_occupancy');
        $newRoom->increment('current_occupancy');

        HousingTransfer::create([
            'employee_id' => $employeeHousing->employee_id,
            'from_room_id' => $oldRoom->id,
            'to_room_id' => $newRoom->id,
            'from_housing_id' => $oldRoom->apartment->housing_id,
            'to_housing_id' => $newRoom->apartment->housing_id,
            'transfer_date' => now(),
            'transfer_type' => 'external',
            'reason' => 'نقل بين سكنات',
            'transferred_by' => Auth::id(),
        ]);

        // ✅ تحديث عنوان الموظف بالسكن الجديد
        Employee::where('id', $employeeHousing->employee_id)->update([
            'address' => $newRoom->apartment->housing->name
        ]);
    });

    return redirect()->back()->with('success', '✅ تم نقل الموظف للسكن الجديد بنجاح');
}

    /**
     * إخراج موظف من السكن
     * Route: Employee/housing/remove (POST)
     * Name: Employee_housing.remove
     */
    public function removeEmployee(Request $request)
    {
        $request->validate([
            'employee_housing_id' => 'required|exists:employee_housing,id',
        ]);

        $employeeHousing = EmployeeHousing::with('employee')->findOrFail($request->employee_housing_id);
        $room = $employeeHousing->room;

        DB::transaction(function () use ($employeeHousing, $room) {
            $employeeHousing->update([
                'is_active' => false,
                'move_out_date' => now(),
                'notes' => 'تم إخراج الموظف من السكن',
            ]);
            $room->decrement('current_occupancy');

            // ✅ إفراغ عنوان الموظف (يصبح null)
            Employee::where('id', $employeeHousing->employee_id)->update([
                'address' => null
            ]);
        });

        return redirect()->back()->with('success', '✅ تم إخراج الموظف من السكن');
    }

    // =============================================
    // API Routes
    // =============================================

    /**
     * جلب شقق السكن (API)
     * Route: Employee/housing/{id}/apartments
     * Name: Employee_housing.apartments
     */
    public function getApartments($housingId)
    {
        $apartments = HousingApartment::where('housing_id', $housingId)
            ->where('is_active', true)
            ->withCount('rooms')
            ->get(['id', 'name', 'total_rooms']);
        
        return response()->json(['apartments' => $apartments]);
    }

    /**
     * جلب غرف الشقة (API)
     * Route: Employee/housing/apartment/{id}/rooms
     * Name: Employee_housing.rooms
     */
    public function getRooms($apartmentId)
    {
        $rooms = HousingRoom::where('apartment_id', $apartmentId)
            ->where('is_active', true)
            ->get(['id', 'room_number', 'capacity', 'current_occupancy']);
        
        return response()->json(['rooms' => $rooms]);
    }

    /**
     * جلب الموظفين المتاحين (API)
     * Route: Employee/housing/{id}/available-employees
     * Name: Employee_housing.available-employees
     */
    public function getAvailableEmployees($housingId)
    {
        $housing = Housing::findOrFail($housingId);
        
        $employees = Employee::where('project_id', $housing->project_id)
            ->where('is_active', true)
            ->whereDoesntHave('employeeHousing', function($query) {
                $query->where('is_active', true);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'job_title']);
        
        return response()->json(['employees' => $employees]);
    }

    /**
     * تقرير السكن
     * Route: Employee/housing/report
     * Name: Employee_housing.report
     */
    public function report()
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        $housingList = Housing::with(['apartments.rooms'])
            ->whereIn('project_id', $projectIds)
            ->where('is_active', true)
            ->get();

        $totalHousing = $housingList->count();
        $totalApartments = $housingList->sum('total_apartments');
        $totalRooms = $housingList->sum(function($h) {
            return $h->rooms()->where('is_active', true)->count();
        });
        $totalEmployees = $housingList->sum(function($h) {
            return $h->rooms()->sum('current_occupancy');
        });
        $totalCapacity = $housingList->sum(function($h) {
            return $h->rooms()->sum('capacity');
        });

        $occupancyRate = $totalCapacity > 0 ? round(($totalEmployees / $totalCapacity) * 100, 1) : 0;

        return view('Employee_housing.report', compact(
            'housingList',
            'totalHousing',
            'totalApartments',
            'totalRooms',
            'totalEmployees',
            'occupancyRate'
        ));
    }

    /**
     * حذف سكن
     * Route: Employee/housing/{id} (DELETE)
     * Name: Employee_housing.destroy
     */
    public function destroy($id)
    {
        $housing = Housing::findOrFail($id);
        
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($housing->project_id, $projectIds)) {
            abort(403);
        }

        $hasEmployees = $housing->rooms()->where('current_occupancy', '>', 0)->exists();
        if ($hasEmployees) {
            return redirect()->back()->with('error', '❌ لا يمكن حذف السكن لأنه يحتوي على موظفين');
        }

        $housing->delete();

        return redirect()->route('Employee_housing.index')
            ->with('success', '✅ تم حذف السكن بنجاح');
    }
    
    public function printReport(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    // ✅ بناء الاستعلام مع الفلاتر (نفس منطق index)
    $query = Housing::with([
        'apartments.rooms' => function($query) {
            $query->where('is_active', true);
        },
        'apartments.rooms.employees',
        'project'
    ])
    ->whereIn('project_id', $projectIds)
    ->where('is_active', true);

    // ✅ فلتر المشاريع (متعدد) - نفس المنطق
    if ($request->filled('project_ids')) {
        $selectedProjects = $request->project_ids;
        if (!is_array($selectedProjects)) {
            $selectedProjects = [$selectedProjects];
        }
        $query->whereIn('project_id', $selectedProjects);
    }

    // ✅ فلتر السكن (متعدد) - نفس المنطق
    if ($request->filled('housing_ids')) {
        $selectedHousing = $request->housing_ids;
        if (!is_array($selectedHousing)) {
            $selectedHousing = [$selectedHousing];
        }
        $query->whereIn('id', $selectedHousing);
    }

    // ✅ فلتر الموظف - نفس المنطق
    if ($request->filled('employee_id')) {
        $employeeId = $request->employee_id;
        $query->whereHas('apartments.rooms.employees', function($q) use ($employeeId) {
            $q->where('employee_id', $employeeId);
        });
    }

    $housingList = $query->get();

    // ✅ حساب الإحصائيات لكل سكن (نفس المنطق)
    $housingList->each(function($housing) {
        $totalCapacity = $housing->apartments->sum(function($apt) {
            return $apt->rooms->sum('capacity');
        });
        
        $totalEmployees = $housing->apartments->sum(function($apt) {
            return $apt->rooms->sum('current_occupancy');
        });
        
        $availableSpaces = $totalCapacity - $totalEmployees;
        
        $apartmentStats = [];
        foreach ($housing->apartments as $apt) {
            $aptCapacity = $apt->rooms->sum('capacity');
            $aptEmployees = $apt->rooms->sum('current_occupancy');
            $apartmentStats[] = [
                'name' => $apt->name,
                'rooms' => $apt->rooms->count(),
                'total_capacity' => $aptCapacity,
                'total_employees' => $aptEmployees,
                'available_spaces' => $aptCapacity - $aptEmployees,
                'id' => $apt->id,
                'has_space' => ($aptCapacity - $aptEmployees) > 0
            ];
        }
        
        $emptyRooms = $housing->apartments->sum(function($apt) {
            return $apt->rooms->filter(function($room) {
                return $room->current_occupancy == 0;
            })->count();
        });
        
        $availableRooms = $housing->apartments->sum(function($apt) {
            return $apt->rooms->filter(function($room) {
                return $room->current_occupancy < $room->capacity;
            })->count();
        });
        
        $fullRooms = $housing->apartments->sum(function($apt) {
            return $apt->rooms->filter(function($room) {
                return $room->current_occupancy > 0 && $room->current_occupancy >= $room->capacity;
            })->count();
        });
        
        $bestRoom = null; 
        $maxAvailable = 0;
        foreach ($housing->apartments as $apt) {
            foreach ($apt->rooms as $room) {
                $available = $room->capacity - $room->current_occupancy;
                if ($available > $maxAvailable) {
                    $maxAvailable = $available;
                    $bestRoom = $room;
                }
            }
        }
        
        $housing->total_capacity = $totalCapacity;
        $housing->total_employees = $totalEmployees;
        $housing->available_spaces = $availableSpaces;
        $housing->empty_rooms = $emptyRooms;
        $housing->available_rooms = $availableRooms;
        $housing->full_rooms = $fullRooms; 
        $housing->best_room = $bestRoom;
        $housing->best_room_available = $maxAvailable;
        $housing->apartment_stats = $apartmentStats;
    });

    // ✅ جلب المشاريع للفلتر في صفحة الطباعة
    $projects = Project::whereIn('id', $projectIds)->get();

    return view('Employee_housing.print_report', compact('housingList', 'projects'));
}
}