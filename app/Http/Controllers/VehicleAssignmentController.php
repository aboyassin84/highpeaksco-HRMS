<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Employee;
use App\Models\BoardMember;
use App\Models\VehicleAssignment;
use App\Models\Project;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleAssignmentController extends Controller
{
  public function index()
{
    $query = VehicleAssignment::with([
        'vehicle', 
        'employee.department', 
        'boardMember.project',
        'assigner'
    ])->orderBy('created_at', 'desc');

    // التصفية حسب الحالة
    if (request('status') == 'active') {
        $query->whereNull('return_date');
    } elseif (request('status') == 'returned') {
        $query->whereNotNull('return_date');
    }

    // التصفية حسب السيارة
    if (request('vehicle_id')) {
        $query->where('vehicle_id', request('vehicle_id'));
    }
 
    // 🔥 التصفية حسب الشخص (موظف أو مدير) - النظام الجديد
    if (request('person_id')) {
        $personId = request('person_id');
        if (str_starts_with($personId, 'emp_')) {
            $employeeId = (int) str_replace('emp_', '', $personId);
            $query->where('employee_id', $employeeId);
        } elseif (str_starts_with($personId, 'board_')) {
            $boardMemberId = (int) str_replace('board_', '', $personId);
            $query->where('board_member_id', $boardMemberId);
        }
    }

    // 🔥 الحفاظ على التوافق مع النظام القديم
    if (request('employee_id')) {
        $query->where('employee_id', request('employee_id'));
    }
    if (request('board_member_id')) {
        $query->where('board_member_id', request('board_member_id'));
    }

    $assignments = $query->paginate(500);

    // 🔥 الإحصائيات الأساسية - تصحيح شامل
    $activeAssignments = VehicleAssignment::whereNull('return_date')->count();
    
    $availableVehicles = Vehicle::where('status', 'active')
        ->whereDoesntHave('vehicleAssignments', function($query) {
            $query->whereNull('return_date');
        })->count();
    
    // 🔥 إحصائيات الأشخاص الذين لديهم سيارات - تصحيح
    $employeesWithVehicles = Employee::whereHas('vehicleAssignments', function($query) {
        $query->whereNull('return_date');
    })->count();
    
    $boardMembersWithVehicles = BoardMember::whereHas('vehicleAssignments', function($query) {
        $query->whereNull('return_date');
    })->count();
    
    // 🔥 العدد الإجمالي للأشخاص (موظفين + مدراء) الذين لديهم سيارات
    $totalPeopleWithVehicles = $employeesWithVehicles + $boardMembersWithVehicles;

    $overdueAssignments = VehicleAssignment::whereNull('return_date')
        ->where('expected_return_date', '<', now())
        ->count();

    // إحصائيات السيارات
    $vehicleStats = $this->getVehicleStats();
    
    $vehicles = Vehicle::where('status', 'active')->get();

    // 🔥 الأشخاص الذين لديهم تعيينات حالية (موظفين + مدراء)
    $employeesWithAssignments = Employee::whereHas('vehicleAssignments', function($query) {
        $query->whereNull('return_date');
    })
    ->withCount(['vehicleAssignments as current_assignments_count' => function($query) {
        $query->whereNull('return_date');
    }])
    ->get();

    $boardMembersWithAssignments = BoardMember::whereHas('vehicleAssignments', function($query) {
        $query->whereNull('return_date');
    })
    ->withCount(['vehicleAssignments as current_assignments_count' => function($query) {
        $query->whereNull('return_date');
    }])
    ->get();

    // 🔥 دمج الموظفين والمدراء في قائمة واحدة للفلترة
    $allPeopleWithAssignments = $employeesWithAssignments->map(function($employee) {
        $employee->type = 'employee';
        $employee->selection_id = 'emp_' . $employee->id;
        return $employee;
    })->merge($boardMembersWithAssignments->map(function($boardMember) {
        $boardMember->type = 'board_member';
        $boardMember->selection_id = 'board_' . $boardMember->id;
        return $boardMember;
    }));

    // إحصائيات الموظفين
    $employeeStats = Employee::with(['department', 'currentVehicles.vehicle'])
        ->whereHas('vehicleAssignments')
        ->withCount([
            'vehicleAssignments as total_assignments_count',
            'vehicleAssignments as active_assignments_count' => function($query) {
                $query->whereNull('return_date');
            },
            'vehicleAssignments as returned_assignments_count' => function($query) {
                $query->whereNotNull('return_date');
            },
            'vehicleAssignments as overdue_assignments_count' => function($query) {
                $query->whereNull('return_date')
                      ->where('expected_return_date', '<', now());
            }
        ])
        ->orderBy('active_assignments_count', 'desc')
        ->get();

    // إحصائيات المدراء
    $boardMemberStats = BoardMember::with(['project', 'currentVehicles.vehicle'])
        ->whereHas('vehicleAssignments')
        ->withCount([
            'vehicleAssignments as total_assignments_count',
            'vehicleAssignments as active_assignments_count' => function($query) {
                $query->whereNull('return_date');
            },
            'vehicleAssignments as returned_assignments_count' => function($query) {
                $query->whereNotNull('return_date');
            },
            'vehicleAssignments as overdue_assignments_count' => function($query) {
                $query->whereNull('return_date')
                      ->where('expected_return_date', '<', now());
            }
        ])
        ->orderBy('active_assignments_count', 'desc')
        ->get();

    // 🔥 دمج إحصائيات الموظفين والمدراء لعرضهم في جدول واحد
    $allPeopleStats = $employeeStats->map(function($employee) {
        $employee->person_type = 'employee';
        $employee->display_type = 'موظف';
        $employee->department_name = $employee->department->name ?? 'N/A';
        $employee->current_assignments_count = $employee->active_assignments_count ?? 0;
        return $employee;
    })->merge($boardMemberStats->map(function($boardMember) {
        $boardMember->person_type = 'board_member';
        $boardMember->display_type = 'مدير';
        $boardMember->department_name = $boardMember->position ?? 'N/A';
        $boardMember->current_assignments_count = $boardMember->active_assignments_count ?? 0;
        return $boardMember;
    }))->sortByDesc('active_assignments_count');

    // 🔥 إحصائيات المشاريع - الطريقة المثالية (المتغير المفقود)
    $userProjectIds = Auth::user()->projects()->pluck('project_id')->toArray();
    $projectVehicleStats = Project::with([
        'employees.department',
        'boardMembers'
    ])
    ->whereIn('id', $userProjectIds)
    ->get()
    ->map(function($project) {
        // استخدام استعلامات منفصلة لأفضل أداء
        $employeeAssignments = VehicleAssignment::with(['vehicle', 'employee'])
            ->whereHas('employee', function($query) use ($project) {
                $query->where('project_id', $project->id);
            })
            ->whereNull('return_date')
            ->get();

        $boardMemberAssignments = VehicleAssignment::with(['vehicle', 'boardMember'])
            ->whereHas('boardMember', function($query) use ($project) {
                $query->where('project_id', $project->id);
            })
            ->whereNull('return_date')
            ->get();

        $project->active_vehicles_count = $employeeAssignments->count() + $boardMemberAssignments->count();
        
        // تجميع جميع السيارات للمودال
        $project->vehicles = $employeeAssignments->merge($boardMemberAssignments)
            ->map(function($assignment) {
                $vehicle = $assignment->vehicle;
                $vehicle->current_assignment = $assignment;
                return $vehicle;
            });

        // عدد الأشخاص الذين لديهم سيارات
        $employeesWithVehicles = Employee::where('project_id', $project->id)
            ->whereHas('vehicleAssignments', function($query) {
                $query->whereNull('return_date');
            })
            ->count();

        $boardMembersWithVehicles = BoardMember::where('project_id', $project->id)
            ->whereHas('vehicleAssignments', function($query) {
                $query->whereNull('return_date');
            })
            ->count();

        $project->employees_with_vehicles = $employeesWithVehicles + $boardMembersWithVehicles;

        return $project;
    })
    ->filter(function($project) {
        return $project->active_vehicles_count > 0;
    })
    ->sortByDesc('active_vehicles_count')
    ->values();

    // 🔥 إحصائيات المواقع - الجديد
    $siteVehicleStats = Site::with(['boardMembers'])
        ->get()
        ->map(function($site) {
            // استخدام استعلامات منفصلة لأفضل أداء
            $boardMemberAssignments = VehicleAssignment::with(['vehicle', 'boardMember'])
                ->whereHas('boardMember', function($query) use ($site) {
                    $query->where('site_id', $site->id);
                })
                ->whereNull('return_date')
                ->get();

            $site->active_vehicles_count = $boardMemberAssignments->count();
            
            // تجميع جميع السيارات للمودال
            $site->vehicles = $boardMemberAssignments
                ->map(function($assignment) {
                    $vehicle = $assignment->vehicle;
                    $vehicle->current_assignment = $assignment;
                    return $vehicle;
                });

            // عدد المدراء الذين لديهم سيارات
            $boardMembersWithVehicles = BoardMember::where('site_id', $site->id)
                ->whereHas('vehicleAssignments', function($query) {
                    $query->whereNull('return_date');
                })
                ->count();

            $site->board_members_with_vehicles = $boardMembersWithVehicles;

            return $site;
        })
        ->filter(function($site) {
            return $site->active_vehicles_count > 0;
        })
        ->sortByDesc('active_vehicles_count')
        ->values();

    // 🔥 السيارات المتاحة في المخزن - تأكد من وجود هذا الكود
    $availableVehiclesList = Vehicle::where('status', 'active')
        ->whereDoesntHave('vehicleAssignments', function($query) {
            $query->whereNull('return_date');
        })
        ->orderBy('name')
        ->get();

    // 🔥 إحصائيات السيارات المتاحة حسب النوع - تأكد من وجود هذا الكود
    $availableVehiclesByType = [
        'light' => Vehicle::where('type', 'light')
            ->where('status', 'active')
            ->whereDoesntHave('vehicleAssignments', function($query) {
                $query->whereNull('return_date');
            })->count(),
        'pickup' => Vehicle::where('type', 'pickup')
            ->where('status', 'active')
            ->whereDoesntHave('vehicleAssignments', function($query) {
                $query->whereNull('return_date');
            })->count(),
        'heavy' => Vehicle::where('type', 'heavy')
            ->where('status', 'active')
            ->whereDoesntHave('vehicleAssignments', function($query) {
                $query->whereNull('return_date');
            })->count()
    ];

    // 🔥 إرجاع جميع المتغيرات المطلوبة مع إضافة المواقع
    return view('vehicle-assignments.index', compact(
        'assignments',
        'activeAssignments',
        'availableVehicles', 
        'employeesWithVehicles',
        'boardMembersWithVehicles',
        'totalPeopleWithVehicles',
        'overdueAssignments',
        'vehicleStats',
        'vehicles',
        'employeesWithAssignments',
        'boardMembersWithAssignments',
        'allPeopleWithAssignments',
        'employeeStats',
        'boardMemberStats',
        'allPeopleStats',
        'projectVehicleStats', // 🔥 الآن هذا المتغير معرّف
        'siteVehicleStats', // 🔥 الجديد للمواقع
        'availableVehiclesList', // 🔥 تأكد من وجود هذا المتغير
        'availableVehiclesByType' // 🔥 تأكد من وجود هذا المتغير
    ));
}
    /**
     * دالة لجمع إحصائيات السيارات بأنواعها
     */
    private function getVehicleStats()
    {
        $totalVehicles = Vehicle::count();
        
        $lightVehicles = Vehicle::where('type', 'light')->count();
        $pickupVehicles = Vehicle::where('type', 'pickup')->count();
        $heavyVehicles = Vehicle::where('type', 'heavy')->count();

        $availableVehicles = Vehicle::where('status', 'active')
            ->whereDoesntHave('vehicleAssignments', function($query) {
                $query->whereNull('return_date');
            })
            ->count();

        $assignedVehicles = Vehicle::whereHas('vehicleAssignments', function($query) {
            $query->whereNull('return_date');
        })->count();

        $overdueVehicles = Vehicle::whereHas('vehicleAssignments', function($query) {
            $query->whereNull('return_date')
                  ->where('expected_return_date', '<', now());
        })->count();

        $employeesWithVehicles = Employee::whereHas('vehicleAssignments', function($query) {
            $query->whereNull('return_date');
        })->count();

        $boardMembersWithVehicles = BoardMember::whereHas('vehicleAssignments', function($query) {
            $query->whereNull('return_date');
        })->count();

        $overdueAssignments = VehicleAssignment::with(['vehicle', 'employee', 'boardMember'])
            ->whereNull('return_date')
            ->where('expected_return_date', '<', now())
            ->get()
            ->map(function($assignment) {
                $personName = $assignment->employee ? $assignment->employee->name : $assignment->boardMember->name;
                $personType = $assignment->employee ? 'موظف' : 'مدير';
                
                return [
                    'vehicle_name' => $assignment->vehicle->name,
                    'vehicle_type' => $assignment->vehicle->type,
                    'person_name' => $personName,
                    'person_type' => $personType,
                    'days_overdue' => now()->diffInDays($assignment->expected_return_date, true),
                    'expected_return_date' => $assignment->expected_return_date
                ];
            })->toArray();

        $assignedByType = [
            'light' => Vehicle::where('type', 'light')
                ->whereHas('vehicleAssignments', function($query) {
                    $query->whereNull('return_date');
                })->count(),
            'pickup' => Vehicle::where('type', 'pickup')
                ->whereHas('vehicleAssignments', function($query) {
                    $query->whereNull('return_date');
                })->count(),
            'heavy' => Vehicle::where('type', 'heavy')
                ->whereHas('vehicleAssignments', function($query) {
                    $query->whereNull('return_date');
                })->count()
        ];

        $availableByType = [
            'light' => Vehicle::where('type', 'light')
                ->where('status', 'active')
                ->whereDoesntHave('vehicleAssignments', function($query) {
                    $query->whereNull('return_date');
                })->count(),
            'pickup' => Vehicle::where('type', 'pickup')
                ->where('status', 'active')
                ->whereDoesntHave('vehicleAssignments', function($query) {
                    $query->whereNull('return_date');
                })->count(),
            'heavy' => Vehicle::where('type', 'heavy')
                ->where('status', 'active')
                ->whereDoesntHave('vehicleAssignments', function($query) {
                    $query->whereNull('return_date');
                })->count()
        ];

        return [
            'total_vehicles' => $totalVehicles,
            'light_vehicles' => $lightVehicles,
            'pickup_vehicles' => $pickupVehicles,
            'heavy_vehicles' => $heavyVehicles,
            'available_vehicles' => $availableVehicles,
            'assigned_vehicles' => $assignedVehicles,
            'overdue_vehicles' => $overdueVehicles,
            'employees_with_vehicles' => $employeesWithVehicles,
            'board_members_with_vehicles' => $boardMembersWithVehicles,
            'overdue_assignments' => $overdueAssignments,
            'assigned_by_type' => $assignedByType,
            'available_by_type' => $availableByType,
            
            'distribution' => [
                'total' => [
                    'light' => $lightVehicles,
                    'pickup' => $pickupVehicles,
                    'heavy' => $heavyVehicles,
                ],
                'assigned' => $assignedByType,
                'available' => $availableByType
            ]
        ];
    }

    // باقي الدوال تبقى كما هي...
    public function create()
{
    // السيارات المتاحة (غير معينة حالياً)
    $vehicles = Vehicle::where('status', 'active')
        ->whereDoesntHave('vehicleAssignments', function($query) {
            $query->whereNull('return_date');
        })
        ->get()
        ->map(function ($vehicle) {
            $vehicle->photo_url = $vehicle->photo ? asset('public/storage/' . $vehicle->photo) : null;
            return $vehicle;
        });

    $userProjectIds = Auth::user()->projects()->pluck('project_id')->toArray();

    // الموظفين النشطين
    $employees = Employee::where('is_active', true)
    ->whereIn('project_id', $userProjectIds)
    ->select('id', 'name', 'job_title', 'department_id', 'project_id', 'photo')
    ->with(['department:id,name', 'project:id,name'])
    ->get()
    ->map(function ($employee) {
        return (object) [
            'id'                   => $employee->id,
            'name'                 => $employee->name,
            'type'                 => 'employee',
            'selection_id'         => 'emp_' . $employee->id,
            'photo_url'            => $employee->photo ? asset('storage/' . $employee->photo) : null,
            'job_title'            => $employee->job_title ?? 'غير محدد',
            'department'           => $employee->department ? (object)['name' => $employee->department->name] : null,
            'project_name'         => $employee->project?->name,
            'project_id'           => $employee->project_id,
            'site_id'              => null,
            'current_vehicles_count' => \App\Models\VehicleAssignment::where('employee_id', $employee->id)
                                        ->whereNull('return_date')->count(),
            'current_vehicles_list'  => \App\Models\VehicleAssignment::where('employee_id', $employee->id)
                                        ->whereNull('return_date')
                                        ->with('vehicle')
                                        ->get()
                                        ->pluck('vehicle.name')
                                        ->toArray(),
        ];
    });

$boardMembers = BoardMember::with(['project:id,name', 'site:id,name'])
    ->where(function ($q) use ($userProjectIds) {
        $q->whereIn('project_id', $userProjectIds)
          ->orWhereNull('project_id');
    })
    ->get()
    ->map(function ($boardMember) {
        return (object) [
            'id'                   => $boardMember->id,
            'name'                 => $boardMember->name,
            'type'                 => 'board_member',
            'selection_id'         => 'board_' . $boardMember->id,
            'photo_url'            => null,
            'job_title'            => $boardMember->position ?? 'غير محدد',
            'department'           => null,
            'project_name'         => $boardMember->project?->name,
            'site_name'            => $boardMember->site?->name,
            'project_id'           => $boardMember->project_id,
            'site_id'              => $boardMember->site_id,
            'current_vehicles_count' => \App\Models\VehicleAssignment::where('board_member_id', $boardMember->id)
                                        ->whereNull('return_date')->count(),
            'current_vehicles_list'  => \App\Models\VehicleAssignment::where('board_member_id', $boardMember->id)
                                        ->whereNull('return_date')
                                        ->with('vehicle')
                                        ->get()
                                        ->pluck('vehicle.name')
                                        ->toArray(),
        ];
    });

$allPeople = $employees->merge($boardMembers);


    $projects = Project::whereIn('id', $userProjectIds)->orderBy('name')->get();
    $sites = Site::all(); // 🔥 إضافة المواقع
    
    $availableVehicles = $vehicles->count();

    $availableByType = [
        'light' => Vehicle::where('type', 'light')
            ->where('status', 'active')
            ->whereDoesntHave('vehicleAssignments', function($query) {
                $query->whereNull('return_date');
            })->count(),
        'pickup' => Vehicle::where('type', 'pickup')
            ->where('status', 'active')
            ->whereDoesntHave('vehicleAssignments', function($query) {
                $query->whereNull('return_date');
            })->count(),
        'heavy' => Vehicle::where('type', 'heavy')
            ->where('status', 'active')
            ->whereDoesntHave('vehicleAssignments', function($query) {
                $query->whereNull('return_date');
            })->count()
    ];

    return view('vehicle-assignments.create', compact(
        'vehicles', 
        'allPeople',
        'projects',
        'sites', // 🔥 إضافة المواقع
        'availableVehicles',
        'availableByType'
    ));
}

   public function store(Request $request)
{
    $validated = $request->validate([
        'vehicle_ids' => 'required|array',
        'vehicle_ids.*' => 'exists:vehicles,id',
        'person_selection_id' => 'required|string',
        'assigned_date' => 'required|date',
        'expected_return_date' => 'nullable|date|after:assigned_date',
        'purpose' => 'required|string|max:500',
        'notes' => 'nullable|string'
    ]);

    // فك ترميز الـ selection_id
    $selectionId = $request->person_selection_id;
    $employeeId = null;
    $boardMemberId = null;
    $personName = '';
    $projectId = null; // 🔥 متغير لحفظ project_id

    if (str_starts_with($selectionId, 'emp_')) {
        $employeeId = (int) str_replace('emp_', '', $selectionId);
        $employee = Employee::find($employeeId);
        if (!$employee) {
            return back()->withErrors(['person_selection_id' => 'الموظف المحدد غير موجود']);
        }
        
        // 🔥 التحقق من وجود project_id للموظف
        if (is_null($employee->project_id)) {
            return back()->withErrors(['person_selection_id' => 'هذا الموظف ليس لديه مشروع محدد، لا يمكن تسليم السيارة']);
        }
        
        $personName = $employee->name;
        $projectId = $employee->project_id;
        
    } elseif (str_starts_with($selectionId, 'board_')) {
        $boardMemberId = (int) str_replace('board_', '', $selectionId);
        $boardMember = BoardMember::find($boardMemberId);
        if (!$boardMember) {
            return back()->withErrors(['person_selection_id' => 'المدير المحدد غير موجود']);
        }
        
        // 🔥 التحقق من وجود project_id للمدير (وليس site_id)
        if (is_null($boardMember->project_id)) {
            return back()->withErrors(['person_selection_id' => 'هذا المدير ليس لديه مشروع محدد، لا يمكن تسليم السيارة']);
        }
        
        $personName = $boardMember->name;
        $projectId = $boardMember->project_id;
        
    } else {
        return back()->withErrors(['person_selection_id' => 'معرف غير صحيح']);
    }

    // التحقق من توفر السيارات
    $unavailableVehicles = [];
    foreach ($request->vehicle_ids as $vehicleId) {
        $hasActiveAssignment = VehicleAssignment::where('vehicle_id', $vehicleId)
            ->whereNull('return_date')
            ->exists();
            
        if ($hasActiveAssignment) {
            $vehicle = Vehicle::find($vehicleId);
            $unavailableVehicles[] = $vehicle->name . ' (' . $this->getVehicleTypeArabic($vehicle->type) . ')';
        }
    }

    if (!empty($unavailableVehicles)) {
        return back()->withErrors(['vehicle_ids' => 'السيارات التالية غير متاحة: ' . implode(', ', $unavailableVehicles)]);
    }

    // إنشاء تعيين لكل سيارة وتحديث current_location
    foreach ($request->vehicle_ids as $vehicleId) {
        // إنشاء التعيين
        VehicleAssignment::create([
            'vehicle_id' => $vehicleId,
            'employee_id' => $employeeId,
            'board_member_id' => $boardMemberId,
            'assigned_date' => $request->assigned_date,
            'expected_return_date' => $request->expected_return_date,
            'purpose' => $request->purpose,
            'notes' => $request->notes,
            'assigned_by' => Auth::id(),
        ]);

        // 🔥 تحديث current_location للسيارة
        $vehicle = Vehicle::find($vehicleId);
        if ($vehicle) {
            $vehicle->current_location = $projectId;
            $vehicle->save();
        }
    }

    // رسالة النجاح
    $assignedVehicles = Vehicle::whereIn('id', $request->vehicle_ids)->get();
    $vehicleTypes = $assignedVehicles->groupBy('type')->map(function($vehicles, $type) {
        return $vehicles->count() . ' ' . $this->getVehicleTypeArabic($type);
    })->implode('، ');

    $personType = $employeeId ? 'موظف' : 'مدير';

    return redirect()->route('vehicle-assignments.index')
        ->with('success', "تم تعيين {$vehicleTypes} لل{$personType} {$personName} بنجاح ✅");
}

    public function returnVehicle(VehicleAssignment $assignment)
    {
        if ($assignment->return_date) {
            return back()->withErrors('هذه السيارة تم إرجاعها مسبقاً');
        }

        $assignment->update(['return_date' => now()]);

        $vehicleType = $this->getVehicleTypeArabic($assignment->vehicle->type);
        $personName = $assignment->employee ? $assignment->employee->name : $assignment->boardMember->name;

        return back()->with('success', "تم إرجاع السيارة ({$vehicleType}) من {$personName} بنجاح ✅");
    }

    public function destroy(VehicleAssignment $assignment)
    {
        $vehicleType = $this->getVehicleTypeArabic($assignment->vehicle->type);
        $personName = $assignment->employee ? $assignment->employee->name : $assignment->boardMember->name;
        
        $assignment->delete();

        return back()->with('success', "تم حذف سجل تعيين السيارة ({$vehicleType}) لـ {$personName} بنجاح ✅");
    }

    /**
     * دالة مساعدة للحصول على الاسم العربي لنوع السيارة
     */
    private function getVehicleTypeArabic($type)
    {
        $types = [
            'light' => 'سيارة عادية',
            'pickup' => 'سيارة نقل', 
            'heavy' => 'نقليات ثقيلة'
        ];

        return $types[$type] ?? 'غير محدد';
    }
}