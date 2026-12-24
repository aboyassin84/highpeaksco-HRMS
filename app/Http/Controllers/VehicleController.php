<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleAssignment;
use App\Models\Project;
use App\Models\Employee;
use App\Models\BoardMember;
use App\Models\Site;
use App\Models\VehiclePhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{
public function index(Request $request)
{
    // استعلام أساسي لجميع السيارات مع العلاقات
    $query = Vehicle::with([
        'photos',
        'vehicleAssignments' => function ($q) {
            $q->whereNull('return_date');
        },
        'vehicleAssignments.employee.project',
        'vehicleAssignments.boardMember.site'
    ]);

    // ========== 1. البحث العام (يدعم أسماء متعددة مفصولة بفواصل) ==========
    if ($request->has('search') && !empty($request->search)) {
        $search = trim($request->search);
        $searchTerms = array_filter(array_map('trim', explode(',', $search)));
        
        $query->where(function ($q) use ($searchTerms, $search) {
            if (count($searchTerms) > 1) {
                foreach ($searchTerms as $term) {
                    if (empty($term)) continue;
                    
                    $q->orWhere(function ($subQ) use ($term) {
                        $subQ->where('name', 'like', "%{$term}%")
                            ->orWhere('model', 'like', "%{$term}%")
                            ->orWhere('plate_number', 'like', "%{$term}%")
                            ->orWhere('chassis_number', 'like', "%{$term}%")
                            ->orWhere('year', 'like', "%{$term}%");
                    });
                    
                    $q->orWhereHas('vehicleAssignments', function ($assignmentQuery) use ($term) {
                        $assignmentQuery->whereNull('return_date')
                            ->where(function ($subQuery) use ($term) {
                                $subQuery->whereHas('employee', function ($employeeQuery) use ($term) {
                                    $employeeQuery->where('name', 'like', "%{$term}%");
                                })->orWhereHas('boardMember', function ($boardQuery) use ($term) {
                                    $boardQuery->where('name', 'like', "%{$term}%");
                                });
                            });
                    });
                }
            } else {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('plate_number', 'like', "%{$search}%")
                    ->orWhere('chassis_number', 'like', "%{$search}%")
                    ->orWhere('year', 'like', "%{$search}%")
                    ->orWhereHas('vehicleAssignments', function ($assignmentQuery) use ($search) {
                        $assignmentQuery->whereNull('return_date')
                            ->where(function ($subQuery) use ($search) {
                                $subQuery->whereHas('employee', function ($employeeQuery) use ($search) {
                                    $employeeQuery->where('name', 'like', "%{$search}%");
                                })->orWhereHas('boardMember', function ($boardQuery) use ($search) {
                                    $boardQuery->where('name', 'like', "%{$search}%");
                                });
                            });
                    });
            }
        });
    }

    // ========== 2. فلتر النوع ==========
    if ($request->has('type') && !empty($request->type)) {
        $query->where('type', $request->type);
    }

    // ========== 3. فلتر الحالة ==========
    if ($request->has('status') && !empty($request->status)) {
        $query->where('status', $request->status);
    }

    // ========== 4. فلتر الأشخاص (الموظفين والمدراء) ==========
    if ($request->has('persons') && !empty($request->persons)) {
        $persons = array_filter((array) $request->persons);
        
        $query->where(function ($q) use ($persons) {
            foreach ($persons as $person) {
                if (strpos($person, '_') === false) continue;
                
                [$type, $id] = explode('_', $person, 2);
                
                if ($type === 'employee') {
                    $q->orWhereHas('vehicleAssignments', function ($vaQ) use ($id) {
                        $vaQ->whereNull('return_date')->where('employee_id', $id);
                    });
                } elseif ($type === 'board_member') {
                    $q->orWhereHas('vehicleAssignments', function ($vaQ) use ($id) {
                        $vaQ->whereNull('return_date')->where('board_member_id', $id);
                    });
                }
            }
        });
    }

    // ========== 5. فلتر المشاريع/المواقع ==========
    $hasEntitiesFilter = $request->has('entities') && !empty($request->entities);
    $hasAssignmentFilter = $request->has('assignment_status') && !empty($request->assignment_status);
    
    if ($hasEntitiesFilter && !$hasAssignmentFilter) {
        $entities = array_filter((array) $request->entities);
        
        $query->where(function ($q) use ($entities) {
            foreach ($entities as $entity) {
                if (strpos($entity, '_') === false) continue;
                
                [$type, $id] = explode('_', $entity, 2);
                
                if ($type === 'project') {
                    $q->orWhere(function ($subQ) use ($id) {
                        $subQ->whereHas('vehicleAssignments', function ($vaQ) use ($id) {
                            $vaQ->whereNull('return_date')
                                ->where(function ($innerQ) use ($id) {
                                    $innerQ->whereHas('employee', function ($empQ) use ($id) {
                                        $empQ->where('project_id', $id);
                                    })->orWhereHas('boardMember', function ($boardQ) use ($id) {
                                        $boardQ->where('project_id', $id);
                                    });
                                });
                        });
                        $subQ->orWhere(function ($availableQ) use ($id) {
                            $availableQ->where('current_location', $id)
                                ->whereDoesntHave('vehicleAssignments', function ($vaQ) {
                                    $vaQ->whereNull('return_date');
                                });
                        });
                    });
                } elseif ($type === 'site') {
                    $q->orWhereHas('vehicleAssignments', function ($vaQ) use ($id) {
                        $vaQ->whereNull('return_date')
                            ->whereHas('boardMember', function ($boardQ) use ($id) {
                                $boardQ->where('site_id', $id);
                            });
                    });
                }
            }
        });
    } elseif (!$hasEntitiesFilter && $hasAssignmentFilter && $request->assignment_status == 'without_employee') {
        $query->whereDoesntHave('vehicleAssignments', function ($q) {
            $q->whereNull('return_date');
        });
    } elseif ($hasEntitiesFilter && $hasAssignmentFilter && $request->assignment_status == 'without_employee') {
        $entities = array_filter((array) $request->entities);
        
        $query->where(function ($q) use ($entities) {
            $q->whereDoesntHave('vehicleAssignments', function ($subQ) {
                $subQ->whereNull('return_date');
            });
            
            if (!empty($entities)) {
                $q->orWhere(function ($subQ) use ($entities) {
                    foreach ($entities as $entity) {
                        if (strpos($entity, '_') === false) continue;
                        
                        [$type, $id] = explode('_', $entity, 2);
                        
                        if ($type === 'project') {
                            $subQ->orWhereHas('vehicleAssignments', function ($vaQ) use ($id) {
                                $vaQ->whereNull('return_date')
                                    ->where(function ($innerQ) use ($id) {
                                        $innerQ->whereHas('employee', function ($empQ) use ($id) {
                                            $empQ->where('project_id', $id);
                                        })->orWhereHas('boardMember', function ($boardQ) use ($id) {
                                            $boardQ->where('project_id', $id);
                                        });
                                    });
                            });
                            $subQ->orWhere(function ($availableQ) use ($id) {
                                $availableQ->where('current_location', $id)
                                    ->whereDoesntHave('vehicleAssignments', function ($vaQ) {
                                        $vaQ->whereNull('return_date');
                                    });
                            });
                        } elseif ($type === 'site') {
                            $subQ->orWhereHas('vehicleAssignments', function ($vaQ) use ($id) {
                                $vaQ->whereNull('return_date')
                                    ->whereHas('boardMember', function ($boardQ) use ($id) {
                                        $boardQ->where('site_id', $id);
                                    });
                            });
                        }
                    }
                });
            }
        });
    } elseif ($request->has('entity') && !empty($request->entity)) {
        $entity = $request->entity;
        
        if (strpos($entity, '_') !== false) {
            [$type, $id] = explode('_', $entity, 2);
            
            if ($type === 'project' && is_numeric($id)) {
                $query->whereHas('vehicleAssignments', function ($q) use ($id) {
                    $q->whereNull('return_date')
                        ->where(function ($subQ) use ($id) {
                            $subQ->whereHas('employee', function ($empQ) use ($id) {
                                $empQ->where('project_id', (int) $id);
                            })->orWhereHas('boardMember', function ($boardQ) use ($id) {
                                $boardQ->where('project_id', (int) $id);
                            });
                        });
                });
            } elseif ($type === 'site' && is_numeric($id)) {
                $query->whereHas('vehicleAssignments', function ($q) use ($id) {
                    $q->whereNull('return_date')
                        ->whereHas('boardMember', function ($boardQ) use ($id) {
                            $boardQ->where('site_id', (int) $id);
                        });
                });
            }
        }
    }

    // ========== 6. الترتيب النهائي ==========
    $query->orderBy('created_at', 'desc');

    // ========== 7. الحصول على السيارات المصفاة ==========
    $vehicles = $query->get();

    // ========== 🔥 8. حساب إحصائيات الموديلات من السيارات المصفاة فقط ==========
    // استخدم نفس استعلام $query ولكن مع groupBy
    $vehicleNameStats = Vehicle::query()
        ->whereIn('id', $vehicles->pluck('id'))
        ->selectRaw('name, COUNT(*) as count')
        ->groupBy('name')
        ->orderBy('count', 'desc')
        ->get()
        ->map(function ($item) {
            return [
                'name' => $item->name,
                'count' => $item->count
            ];
        })
        ->filter(function ($item) {
            // 🔥 إزالة الموديلات التي عددها صفر
            return $item['count'] > 0;
        })
        ->values();

    // ========== 9. جلب المشاريع والمواقع ==========
    $userProjectIds = Auth::user()->projects()->pluck('project_id')->toArray();
    $projects = Project::whereIn('id', function ($query) {
        $query->select('projects.id')
            ->from('projects')
            ->join('employees', 'employees.project_id', '=', 'projects.id')
            ->join('vehicle_assignments', 'vehicle_assignments.employee_id', '=', 'employees.id')
            ->whereNull('vehicle_assignments.return_date')
            ->distinct();
    })->whereIn('id', $userProjectIds)->orderBy('name')->get();

    $projectsWithBoardMembers = Project::whereIn('id', function ($query) {
        $query->select('projects.id')
            ->from('projects')
            ->join('board_members', 'board_members.project_id', '=', 'projects.id')
            ->join('vehicle_assignments', 'vehicle_assignments.board_member_id', '=', 'board_members.id')
            ->whereNull('vehicle_assignments.return_date')
            ->distinct();
    })->whereIn('id', $userProjectIds)->orderBy('name')->get();

    $projects = $projects->merge($projectsWithBoardMembers)->unique('id')->sortBy('name');

    $sites = Site::whereIn('id', function ($query) {
        $query->select('sites.id')
            ->from('sites')
            ->join('board_members', 'board_members.site_id', '=', 'sites.id')
            ->join('vehicle_assignments', 'vehicle_assignments.board_member_id', '=', 'board_members.id')
            ->whereNull('vehicle_assignments.return_date')
            ->distinct();
    })->orderBy('name')->get();

    // ========== 10. حساب السيارات المتاحة ==========
    $availableVehiclesCount = Vehicle::where('status', 'active')
        ->whereDoesntHave('vehicleAssignments', function($q) {
            $q->whereNull('return_date');
        })->count();

    // ========== 11. جلب الموظفين والمدراء الذين لديهم سيارات ==========
    $employeesWithVehicles = Employee::whereHas('vehicleAssignments', function($q) {
        $q->whereNull('return_date');
    })->orderBy('name')->get();

    $boardMembersWithVehicles = BoardMember::whereHas('vehicleAssignments', function($q) {
        $q->whereNull('return_date');
    })->orderBy('name')->get();

    // ========== 12. إرجاع البيانات ==========
    return view('vehicles.index', compact(
        'vehicles',
        'vehicleNameStats',
        'projects',
        'availableVehiclesCount',
        'sites',
        'employeesWithVehicles',
        'boardMembersWithVehicles'
    ));
}

// دالة مساعدة لإعداد رسالة النتائج
// دالة مساعدة لإعداد رسالة النتائج
private function prepareFilterMessage($request, $count)
{
    $messageParts = [];
    
    if ($request->has('search') && !empty($request->search)) {
        $messageParts[] = 'البحث: "' . $request->search . '"';
    }
    
    if ($request->has('type') && !empty($request->type)) {
        $typeText = [
            'light' => 'سيارات عادية',
            'heavy' => 'نقليات ثقيلة',
            'pickup' => 'سيارات نقل'
        ][$request->type] ?? $request->type;
        $messageParts[] = 'النوع: ' . $typeText;
    }
    
    if ($request->has('assignment_status') && $request->assignment_status === 'without_employee') {
        $messageParts[] = 'السيارات المتاحة (بدون موظفين)';
    }
    
    if ($request->has('entities') && !empty($request->entities) && is_array($request->entities)) {
        $entities = $request->entities;
        $entityNames = [];
        
        foreach ($entities as $entity) {
            // ⚠️ تحقق من أن $entity هو نص وبه underscore
            if (is_string($entity) && strpos($entity, '_') !== false) {
                $parts = explode('_', $entity);
                if (count($parts) === 2) {
                    list($type, $id) = $parts;
                    
                    if ($type === 'project') {
                        $project = \App\Models\Project::find($id);
                        if ($project) {
                            $entityNames[] = '🏢 ' . $project->name;
                        }
                    } elseif ($type === 'site') {
                        $site = \App\Models\Site::find($id);
                        if ($site) {
                            $entityNames[] = '📍 ' . $site->name;
                        }
                    }
                }
            }
        }
        
        if (!empty($entityNames)) {
            $messageParts[] = 'المشاريع/المواقع: ' . implode(', ', $entityNames);
        }
    }
    // النظام القديم
    elseif ($request->has('entity') && !empty($request->entity) && is_string($request->entity)) {
        // ⚠️ تحقق من وجود underscore
        if (strpos($request->entity, '_') !== false) {
            $parts = explode('_', $request->entity);
            if (count($parts) === 2) {
                list($type, $id) = $parts;
                
                if ($type === 'project') {
                    $project = \App\Models\Project::find($id);
                    if ($project) {
                        $messageParts[] = 'المشروع: 🏢 ' . $project->name;
                    }
                } elseif ($type === 'site') {
                    $site = \App\Models\Site::find($id);
                    if ($site) {
                        $messageParts[] = 'الموقع: 📍 ' . $site->name;
                    }
                }
            }
        }
    }
    
    return [
        'count' => $count,
        'parts' => $messageParts,
        'hasFilters' => !empty($messageParts)
    ];
}
    // باقي الدوال تبقى كما هي...
    public function create()
    {
        /** @var User $user */
    $user = Auth::user();
            $projectIds = Auth::user()->projects()->get();

         return view('vehicles.create', compact('projectIds'));
    }

    public function store(Request $request)
{
   

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:heavy,light,pickup',
        'plate_number' => 'required|string|unique:vehicles,plate_number',
        'model' => 'required|string|max:255',
        'year' => 'required|integer|min:1900|max:' . date('Y'),
        'color' => 'nullable|string|max:100',
        'photos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // تحديث للصور المتعددة
        'chassis_number' => 'nullable|string|unique:vehicles,chassis_number',
        'engine_number' => 'nullable|string|unique:vehicles,engine_number',
        'fuel_type' => 'required|in:petrol,diesel,electric,hybrid',
        'fuel_consumption' => 'nullable|numeric|min:0',
        'mileage' => 'required|integer|min:0',
        'status' => 'required|in:active,maintenance,out_of_service',
        'current_location' => 'nullable|exists:projects,id',
        'load_capacity' => 'nullable|required_if:type,heavy|numeric|min:0',
        'insurance_number' => 'nullable|string|max:255',
        'insurance_expiry' => 'nullable|date',
        'registration_number' => 'nullable|string|max:255',
        'registration_expiry' => 'nullable|date',
        'last_maintenance_date' => 'nullable|date',
        'next_maintenance_date' => 'nullable|date',
        'specifications' => 'nullable|string',
        'notes' => 'nullable|string',
    ], [
        'name.required' => 'اسم السيارة مطلوب',
        'plate_number.required' => 'رقم اللوحة مطلوب',
        'plate_number.unique' => 'رقم اللوحة مسجل مسبقاً',
        'type.required' => 'نوع السيارة مطلوب',
        'load_capacity.required_if' => 'قدرة التحميل مطلوبة للنقلات الثقيلة',
        'photos.*.image' => 'يجب أن تكون الملفات المرفوعة صور',
        'photos.*.mimes' => 'صيغ الصور المسموحة: JPG, JPEG, PNG',
        'photos.*.max' => 'الحجم الأقصى للصورة هو 2MB',
         'current_location.exists' => 'المشروع المحدد غير موجود', // ✅ أضف هذا
    ]);

    // إنشاء السيارة
    $vehicle = Vehicle::create([
        'name' => $request->name,
        'type' => $request->type,
        'plate_number' => $request->plate_number,
        'model' => $request->model,
        'year' => $request->year,
        'color' => $request->color,
        'chassis_number' => $request->chassis_number,
        'engine_number' => $request->engine_number,
        'fuel_type' => $request->fuel_type,
        'fuel_consumption' => $request->fuel_consumption,
        'mileage' => $request->mileage,
        'status' => $request->status,
        'current_location' => $request->current_location,
        'load_capacity' => $request->load_capacity,
        'insurance_number' => $request->insurance_number,
        'insurance_expiry' => $request->insurance_expiry,
        'registration_number' => $request->registration_number,
        'registration_expiry' => $request->registration_expiry,
        'last_maintenance_date' => $request->last_maintenance_date,
        'next_maintenance_date' => $request->next_maintenance_date,
        'specifications' => $request->specifications,
        'notes' => $request->notes,
    ]);

    

    // معالجة الصور الجديدة
    if ($request->hasFile('photos')) {
        \Log::info('تم العثور على ملفات صور', [
            'files_count' => count($request->file('photos')),
            'vehicle_id' => $vehicle->id
        ]);

        foreach ($request->file('photos') as $index => $photoFile) {
            try {
                // حفظ الملف في التخزين
                $path = $photoFile->store('vehicles', 'public');
                \Log::info('تم حفظ الصورة في التخزين', [
                    'original_name' => $photoFile->getClientOriginalName(),
                    'storage_path' => $path,
                    'file_size' => $photoFile->getSize(),
                    'index' => $index
                ]);

                // إنشاء السجل في قاعدة البيانات
                $vehiclePhoto = VehiclePhoto::create([
                    'vehicle_id' => $vehicle->id,
                    'photo_path' => $path,
                    'is_main' => $index === 0, // أول صورة هي الرئيسية
                    'order' => $index
                ]);

              

            } catch (\Exception $e) {
                \Log::error('خطأ في حفظ الصورة', [
                    'error' => $e->getMessage(),
                    'file_index' => $index,
                    'vehicle_id' => $vehicle->id
                ]);
            }
        }

        \Log::info('تم الانتهاء من معالجة جميع الصور للسيارة الجديدة', [
            'vehicle_id' => $vehicle->id,
            'total_photos' => count($request->file('photos'))
        ]);
    } else {
        \Log::info('لا توجد صور مرفوعة للسيارة الجديدة', ['vehicle_id' => $vehicle->id]);
    }

    return redirect()->route('vehicles.index')->with('success', 'تم إضافة السيارة بنجاح ✅');
}

    public function show(Vehicle $vehicle)
    {
        
         // تحميل العلاقات مع الصور
    $vehicle->load(['photos', 'maintenances' => function($query) {
        $query->orderBy('maintenance_date', 'desc')->take(3);
    }]);
    
    
    
        return view('vehicles.show', compact('vehicle'));
    }

/**
 * طباعة عهدة تسليم سيارة
 */
public function printReceipt($vehicleId)
{
    $vehicle = Vehicle::with(['photos', 'vehicleAssignments' => function($q) {
        $q->whereNull('return_date')->with(['employee.project', 'boardMember.project', 'boardMember.site']);
    }])->findOrFail($vehicleId);
    
    $currentAssignment = $vehicle->vehicleAssignments->whereNull('return_date')->first();
    
    return view('vehicles.receipt-print', compact('vehicle', 'currentAssignment'));
}


/**
 * طباعة إقرار تسليم السيارة (عند الإرجاع)
 */
public function printReturnReceipt($vehicleId)
{
    $vehicle = Vehicle::findOrFail($vehicleId);
    $currentAssignment = $vehicle->vehicleAssignments->whereNull('return_date')->first();
    
    return view('vehicles.return-receipt-print', compact('vehicle', 'currentAssignment'));
}


/**
 * طباعة تقرير الدوريات الأمنية
 */
public function printSecurityReport($vehicleId)
{
    $vehicle = Vehicle::with(['photos', 'vehicleAssignments' => function($q) {
        $q->whereNull('return_date')->with(['employee', 'boardMember']);
    }])->findOrFail($vehicleId);
    
    $currentAssignment = $vehicle->vehicleAssignments->whereNull('return_date')->first();
    $driver = $currentAssignment ? ($currentAssignment->employee ?? $currentAssignment->boardMember) : null;
    
    return view('vehicles.security-report-print', compact('vehicle', 'driver'));
}
    public function edit(Vehicle $vehicle)
    {
         /** @var User $user */
    $user = Auth::user();
            $projectIds = Auth::user()->projects()->get();
        return view('vehicles.edit', compact('vehicle' , 'projectIds'));
    }

public function update(Request $request, Vehicle $vehicle)
{
    // تحقق من البيانات
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:heavy,light,pickup',
        'plate_number' => 'required|string|unique:vehicles,plate_number,' . $vehicle->id,
        'model' => 'required|string|max:255',
        'year' => 'required|integer|min:1900|max:' . date('Y'),
        'color' => 'nullable|string|max:100',
        'photos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'chassis_number' => 'nullable|string|unique:vehicles,chassis_number,' . $vehicle->id,
        'engine_number' => 'nullable|string|unique:vehicles,engine_number,' . $vehicle->id,
        'fuel_type' => 'required|in:petrol,diesel,electric,hybrid',
        'fuel_consumption' => 'nullable|numeric|min:0',
        'mileage' => 'required|integer|min:0',
        'current_location' => 'nullable|exists:projects,id',
        'status' => 'required|in:active,maintenance,out_of_service',
        'load_capacity' => 'nullable|required_if:type,heavy|numeric|min:0',
        'insurance_number' => 'nullable|string|max:255',
        'insurance_expiry' => 'nullable|date',
        'registration_number' => 'nullable|string|max:255',
        'registration_expiry' => 'nullable|date',
        'last_maintenance_date' => 'nullable|date',
        'next_maintenance_date' => 'nullable|date',
        'specifications' => 'nullable|string',
        'notes' => 'nullable|string',
    ]);

    // تحديث بيانات السيارة
    $vehicle->update($validated);

    // 🔥 1. حذف الصور المحددة
    if ($request->has('delete_photos')) {
        foreach ($request->delete_photos as $photoId) {
            $photo = VehiclePhoto::where('id', $photoId)
                                ->where('vehicle_id', $vehicle->id)
                                ->first();

            if ($photo) {
                // حذف الملف من التخزين
                if (Storage::disk('public')->exists($photo->photo_path)) {
                    Storage::disk('public')->delete($photo->photo_path);
                }

                // حذف السجل من قاعدة البيانات
                $photo->delete();
            }
        }
    }

    // 🔥 2. تعيين الصورة الرئيسية
    if ($request->has('main_photo_id')) {
        $mainPhoto = VehiclePhoto::where('id', $request->main_photo_id)
                                ->where('vehicle_id', $vehicle->id)
                                ->first();

        if ($mainPhoto) {
            // إلغاء تعيين جميع الصور
            VehiclePhoto::where('vehicle_id', $vehicle->id)->update(['is_main' => false]);
            
            // تعيين الصورة المحددة
            $mainPhoto->update(['is_main' => true]);
        }
    }

    // 🔥 3. إضافة الصور الجديدة
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $photoFile) {
            $path = $photoFile->store('vehicles', 'public');
            
            VehiclePhoto::create([
                'vehicle_id' => $vehicle->id,
                'photo_path' => $path,
                'is_main' => false
            ]);
        }
    }

    return redirect()->route('vehicles.show', $vehicle->id)->with('success', 'تم تحديث بيانات السيارة بنجاح ✅');
}


    public function destroy(Vehicle $vehicle)
    {
        // حذف الصورة إذا وجدت
        if ($vehicle->photo) {
            Storage::disk('public')->delete($vehicle->photo);
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'تم حذف السيارة بنجاح ✅');
    }
}