<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\Vehicle; // ✅ إضافة هذا
use App\Models\VehicleAssignment; // ✅ إضافة هذا
use App\Models\Maintenance;
use App\Models\MaintenancePart;
use App\Models\EmployeePenalty;
use App\Models\HousingContract;
use App\Models\BoardMember;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Services\PayrollCalculationService;

class HomeController extends Controller
{
    protected $payrollService;
    
    public function __construct(PayrollCalculationService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

public function index(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    // فلترة الشهر والسنة
    $selectedMonth = $request->input('month', Carbon::now()->month);
    $selectedYear = $request->input('year', Carbon::now()->year);
    $months = $this->getMonths();
    $years = $this->getYears();
    
    if (empty($projectIds)) {
        return $this->emptyDashboardData($selectedMonth, $selectedYear, $months, $years);
    }

    // جمع جميع الإحصائيات
    $stats = $this->getAllStats($projectIds, $selectedMonth, $selectedYear);

    return view('Home.home', array_merge($stats, [
        'selectedMonth' => $selectedMonth,
        'selectedYear' => $selectedYear,
        'months' => $months,
        'years' => $years
    ]));
}

private function getAllStats($projectIds, $selectedMonth, $selectedYear)
{
    return [
        'employeeStats' => $this->getEmployeeStats($projectIds, $selectedMonth, $selectedYear),
        'projectStats' => $this->getProjectStats($projectIds),
        'payrollStats' => $this->getPayrollStats($projectIds, $selectedMonth, $selectedYear),
        'nationalityStats' => $this->getNationalityStats($projectIds),
        'housingStats' => $this->getHousingStats($projectIds),
        'consecutiveAbsenceStats' => $this->getConsecutiveAbsenceStats($selectedMonth),
        'cumulativePenaltyStats' => $this->getCumulativePenaltyStats($projectIds, $selectedMonth, $selectedYear),
        'jobTitleStats' => $this->getJobTitleStats($projectIds),
        'contractStats' => $this->getContractStats($projectIds),
        'expiringContractsAlert' => $this->getExpiringContractsAlert(),
        'vehicleStats' => $this->getVehicleStats(),
        'housingContractsStats' => $this->getHousingContractsStats(), // ✅ جديد
        'busContractsStats' => $this->getBusContractsStats(),// ✅ جديد
         'maintenanceStats' => $this->getMaintenanceStats(), 
        'projectVehiclesStats' => $this->getProjectVehiclesStats(),
         'simCardsStats' => $this->getSimCardsStats() 
    ];
}


    private function getMaintenanceStats()
    {
        try {
            // إحصائيات الصيانات الشهرية
            $currentMonth = now()->month;
            $currentYear = now()->year;
            
            $monthlyMaintenance = Maintenance::whereYear('maintenance_date', $currentYear)
                ->whereMonth('maintenance_date', $currentMonth)
                ->select([
                    DB::raw('COUNT(*) as total_count'),
                    DB::raw('SUM(total_cost) as total_cost'),
                    DB::raw('SUM(labor_cost) as total_labor_cost'),
                    DB::raw('SUM(parts_cost) as total_parts_cost'),
                    DB::raw('AVG(total_cost) as avg_cost')
                ])
                ->first();

            // الصيانات القادمة (بناءً على next_maintenance_date)
            $upcomingMaintenance = Maintenance::with('vehicle')
                ->whereNotNull('next_maintenance_date')
                ->where('next_maintenance_date', '>=', now())
                ->where('next_maintenance_date', '<=', now()->addDays(30))
                ->orderBy('next_maintenance_date')
                ->get()
                ->map(function ($maintenance) {
                    $daysRemaining = now()->diffInDays($maintenance->next_maintenance_date, true);
                    return [
                        'id' => $maintenance->id,
                        'vehicle_name' => $maintenance->vehicle->name ?? 'غير معروف',
                        'vehicle_type' => $maintenance->vehicle->type ?? 'غير معروف',
                        'next_maintenance_date' => $maintenance->next_maintenance_date?->format('Y-m-d'),
                        'days_remaining' => $daysRemaining,
                        'is_urgent' => $daysRemaining <= 7,
                        'maintenance_type' => $maintenance->maintenance_type,
                        'notes' => $maintenance->notes
                    ];
                });

            // الصيانات حسب النوع
            $maintenanceByType = Maintenance::whereYear('maintenance_date', $currentYear)
                ->whereMonth('maintenance_date', $currentMonth)
                ->select('maintenance_type', DB::raw('COUNT(*) as count'))
                ->groupBy('maintenance_type')
                ->pluck('count', 'maintenance_type')
                ->toArray();

            // تكاليف الصيانات حسب نوع السيارة
            $costByVehicleType = Maintenance::join('vehicles', 'maintenances.vehicle_id', '=', 'vehicles.id')
                ->whereYear('maintenance_date', $currentYear)
                ->whereMonth('maintenance_date', $currentMonth)
                ->select([
                    'vehicles.type',
                    DB::raw('SUM(maintenances.total_cost) as total_cost'),
                    DB::raw('COUNT(*) as maintenance_count')
                ])
                ->groupBy('vehicles.type')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->type => [
                        'total_cost' => $item->total_cost ?? 0,
                        'count' => $item->maintenance_count
                    ]];
                })
                ->toArray();

            // السيارات التي تحتاج صيانة عاجلة (بناءً على next_maintenance_km ومعدل الاستخدام)
            $vehiclesNeedingMaintenance = Vehicle::with(['latestMaintenance'])
                ->where('status', 'active')
                ->get()
                ->filter(function ($vehicle) {
                    $latestMaintenance = $vehicle->latestMaintenance;
                    if (!$latestMaintenance || !$latestMaintenance->next_maintenance_km) {
                        return false;
                    }
                    
                    $currentMileage = $vehicle->current_mileage ?? 0;
                    $maintenanceThreshold = $latestMaintenance->next_maintenance_km;
                    $remainingKm = $maintenanceThreshold - $currentMileage;
                    
                    // تعتبر عاجلة إذا بقي أقل من 500 كم
                    return $remainingKm <= 500 && $remainingKm > 0;
                })
                ->map(function ($vehicle) {
                    $latestMaintenance = $vehicle->latestMaintenance;
                    $currentMileage = $vehicle->current_mileage ?? 0;
                    $remainingKm = $latestMaintenance->next_maintenance_km - $currentMileage;
                    
                    return [
                        'id' => $vehicle->id,
                        'name' => $vehicle->name,
                        'type' => $vehicle->type,
                        'current_mileage' => $currentMileage,
                        'next_maintenance_km' => $latestMaintenance->next_maintenance_km,
                        'remaining_km' => $remainingKm,
                        'is_critical' => $remainingKm <= 100
                    ];
                })
                ->sortBy('remaining_km')
                ->values();

            return [
                'monthly' => [
                    'total_count' => $monthlyMaintenance->total_count ?? 0,
                    'total_cost' => $monthlyMaintenance->total_cost ?? 0,
                    'total_labor_cost' => $monthlyMaintenance->total_labor_cost ?? 0,
                    'total_parts_cost' => $monthlyMaintenance->total_parts_cost ?? 0,
                    'avg_cost' => $monthlyMaintenance->avg_cost ?? 0
                ],
                'upcoming_maintenance' => $upcomingMaintenance,
                'maintenance_by_type' => $maintenanceByType,
                'cost_by_vehicle_type' => $costByVehicleType,
                'vehicles_needing_maintenance' => $vehiclesNeedingMaintenance,
                'total_upcoming_count' => $upcomingMaintenance->count(),
                'urgent_maintenance_count' => $upcomingMaintenance->where('is_urgent', true)->count(),
                'vehicles_needing_count' => $vehiclesNeedingMaintenance->count()
            ];

        } catch (\Exception $e) {
            \Log::error('Error in getMaintenanceStats: ' . $e->getMessage());
            return [
                'monthly' => [
                    'total_count' => 0,
                    'total_cost' => 0,
                    'total_labor_cost' => 0,
                    'total_parts_cost' => 0,
                    'avg_cost' => 0
                ],
                'upcoming_maintenance' => collect([]),
                'maintenance_by_type' => [],
                'cost_by_vehicle_type' => [],
                'vehicles_needing_maintenance' => collect([]),
                'total_upcoming_count' => 0,
                'urgent_maintenance_count' => 0,
                'vehicles_needing_count' => 0
            ];
        }
    }


private function getSimCardsStats()
{
    try {
        return [
            'total' => \App\Models\SimCard::where('is_active', true)->count(),
            'assigned' => \App\Models\SimCard::where('is_active', true)
                ->where(function($query) {
                    $query->whereNotNull('employee_id')
                          ->orWhereNotNull('board_member_id');
                })->count(),
            'unassigned' => \App\Models\SimCard::where('is_active', true)
                ->whereNull('employee_id')
                ->whereNull('board_member_id')
                ->count(),
        ];
    } catch (\Exception $e) {
        return [
            'total' => 0,
            'assigned' => 0,
            'unassigned' => 0,
        ];
    }
}


private function getProjectVehiclesStats()
{
    try {
        // 🔹 إحصائيات المشاريع - نفس الطريقة في VehicleAssignmentController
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
            
            // تجميع جميع السيارات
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

        // 🔹 إحصائيات المواقع - نفس الطريقة في VehicleAssignmentController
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
                
                // تجميع جميع السيارات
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

        // 🔹 Debug: تسجيل البيانات للتأكد
        \Log::info('🔍 إحصائيات المشاريع والمواقع في HomeController', [
            'total_projects' => $projectVehicleStats->count(),
            'total_sites' => $siteVehicleStats->count(),
            'projects' => $projectVehicleStats->map(function($p) {
                return $p->name . ': ' . $p->active_vehicles_count . ' سيارة، ' . $p->employees_with_vehicles . ' شخص';
            }),
            'sites' => $siteVehicleStats->map(function($s) {
                return $s->name . ': ' . $s->active_vehicles_count . ' سيارة، ' . $s->board_members_with_vehicles . ' مدير';
            })
        ]);

        return [
            'projects' => $projectVehicleStats,
            'sites' => $siteVehicleStats,
            'total_projects_with_vehicles' => $projectVehicleStats->count(),
            'total_sites_with_vehicles' => $siteVehicleStats->count(),
            'total_vehicles_across_projects' => $projectVehicleStats->sum('active_vehicles_count'),
            'total_vehicles_across_sites' => $siteVehicleStats->sum('active_vehicles_count'),
            'all_stats' => $projectVehicleStats->merge($siteVehicleStats)->sortByDesc('active_vehicles_count')->values()
        ];
        
    } catch (\Exception $e) {
        \Log::error('Error in getProjectVehiclesStats: ' . $e->getMessage());
        return [
            'projects' => collect([]),
            'sites' => collect([]),
            'total_projects_with_vehicles' => 0,
            'total_sites_with_vehicles' => 0,
            'total_vehicles_across_projects' => 0,
            'total_vehicles_across_sites' => 0,
            'all_stats' => collect([])
        ];
    }
}
private function getHousingContractsStats()
{
    try {
        // نجيب فقط العقود الأحدث لكل سكن
        $latestHousingContracts = \App\Models\HousingContract::whereIn('id', function($query) {
                $query->selectRaw('MAX(id)')
                      ->from('housing_contracts')
                      ->groupBy('name');
            })
            ->where('end_date', '>', now()->subDays(30))
            ->get();

        $totalContracts = $latestHousingContracts->count();
        $activeContracts = $latestHousingContracts->where('end_date', '>', now())->count();
        $expiringSoon = $latestHousingContracts->where('end_date', '>', now())
            ->where('end_date', '<=', now()->addDays(60))
            ->count();

        // العقود النشطة مع التفاصيل
        $activeContractsList = $latestHousingContracts->where('end_date', '>', now())
            ->map(function ($contract) {
                $monthsRemaining = now()->diffInMonths($contract->end_date, true);
                $daysRemaining = now()->diffInDays($contract->end_date, true);
                $isExpiringSoon = $daysRemaining <= 60;
                
                return [
                    'id' => $contract->id,
                    'name' => $contract->name,
                    'end_date' => $contract->end_date->format('Y-m-d'),
                    'months_remaining' => $monthsRemaining,
                    'days_remaining' => $daysRemaining,
                    'monthly_rent' => $contract->monthly_rent,
                    'is_expiring_soon' => $isExpiringSoon,
                ];
            })
            ->sortBy('days_remaining')
            ->values()
            ->toArray();

        return [
            'total_contracts' => $totalContracts,
            'active_contracts' => $activeContracts,
            'expiring_soon' => $expiringSoon,
            'active_contracts_list' => $activeContractsList,
        ];

    } catch (\Exception $e) {
        \Log::error('Error in getHousingContractsStats: ' . $e->getMessage());
        return [
            'total_contracts' => 0,
            'active_contracts' => 0,
            'expiring_soon' => 0,
            'active_contracts_list' => [],
        ];
    }
}

private function getBusContractsStats()
{
    try {
        $userProjectIds = Auth::user()->projects()->pluck('project_id')->toArray();

        // نجيب فقط العقود الأحدث لكل باص
        $latestBusContracts = \App\Models\BusContract::whereIn('id', function($query) {
                $query->selectRaw('MAX(id)')
                      ->from('bus_contracts')
                      ->groupBy('name');
            })
            ->whereIn('project_id', $userProjectIds)
            ->where('end_date', '>', now()->subDays(30))
            ->with('project')
            ->get();

        $totalContracts = $latestBusContracts->count();
        $activeContracts = $latestBusContracts->where('end_date', '>', now())->count();
        $expiringSoon = $latestBusContracts->where('end_date', '>', now())
            ->where('end_date', '<=', now()->addDays(60))
            ->count();

        // العقود النشطة مع التفاصيل
        $activeContractsList = $latestBusContracts->where('end_date', '>', now())
            ->map(function ($contract) {
                $monthsRemaining = now()->diffInMonths($contract->end_date, true);
                $daysRemaining = now()->diffInDays($contract->end_date, true);
                $isExpiringSoon = $daysRemaining <= 60;
                
                return [
                    'id' => $contract->id,
                    'name' => $contract->name,
                    'project_name' => $contract->project->name ?? 'بدون مشروع',
                    'end_date' => $contract->end_date->format('Y-m-d'),
                    'months_remaining' => $monthsRemaining,
                    'days_remaining' => $daysRemaining,
                    'monthly_rent' => $contract->monthly_rent,
                    'is_expiring_soon' => $isExpiringSoon,
                ];
            })
            ->sortBy('days_remaining')
            ->values()
            ->toArray();

        // توزيع الباصات على المشاريع
        $projectsDistribution = \App\Models\Project::whereIn('id', $userProjectIds)
            ->withCount(['busContracts as active_buses_count' => function($query) {
                $query->whereIn('id', function($subQuery) {
                    $subQuery->selectRaw('MAX(id)')
                             ->from('bus_contracts')
                             ->groupBy('name')
                             ->where('end_date', '>', now());
                });
            }])
            ->get()
            ->map(function ($project) {
                return [
                    'project_id' => $project->id,
                    'project_name' => $project->name,
                    'bus_count' => $project->active_buses_count
                ];
            })
            ->where('bus_count', '>', 0)
            ->sortByDesc('bus_count')
            ->values()
            ->toArray();

        return [
            'total_contracts' => $totalContracts,
            'active_contracts' => $activeContracts,
            'expiring_soon' => $expiringSoon,
            'active_contracts_list' => $activeContractsList,
            'projects_distribution' => $projectsDistribution,
        ];

    } catch (\Exception $e) {
        \Log::error('Error in getBusContractsStats: ' . $e->getMessage());
        return [
            'total_contracts' => 0,
            'active_contracts' => 0,
            'expiring_soon' => 0,
            'active_contracts_list' => [],
            'projects_distribution' => [],
        ];
    }
}

private function getExpiringContractsAlert()
{
    $contracts = HousingContract::where('end_date', '>', now()) // لم تنتهي بعد
        ->where('end_date', '<=', now()->addDays(60)) // تنتهي خلال أقل من شهرين
        ->get()
        ->filter(function ($contract) {
            // التحقق إذا كان العقد مجدد (يوجد عقد يبدأ بعد نهايته)
            $hasRenewal = HousingContract::where('name', $contract->name)
                ->where('start_date', '>', $contract->end_date)
                ->exists();
            return !$hasRenewal; // فقط العقود غير المجددة
        })
        ->map(function ($contract) {
            return [
                'id' => $contract->id,
                'name' => $contract->name,
                'end_date' => $contract->end_date->format('Y-m-d'),
                'days_remaining' => now()->diffInDays($contract->end_date, true),
                'annual_rent' => $contract->annual_rent
            ];
        })
        ->sortBy('days_remaining') // ترتيب حسب الأقرب إنتهاءً
        ->values()
        ->toArray();

    return $contracts;
}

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

    // ✅ عدد الموظفين الذين لديهم سيارات حالياً - استعلام مباشر
    $employeesWithVehicles = Employee::whereHas('vehicleAssignments', function($query) {
        $query->whereNull('return_date');
    })->count();

    // ✅ عدد المدراء الذين لديهم سيارات حالياً - استعلام مباشر  
    $boardMembersWithVehicles = BoardMember::whereHas('vehicleAssignments', function($query) {
        $query->whereNull('return_date');
    })->count();

    // ✅ إجمالي الأشخاص الذين لديهم سيارات
    $totalPeopleWithVehicles = $employeesWithVehicles + $boardMembersWithVehicles;

    // ✅ قائمة التعيينات المتأخرة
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

    // ✅ Debug: تسجيل البيانات للتأكد
    \Log::info('🔍 إحصائيات السيارات في HomeController', [
        'total_vehicles' => $totalVehicles,
        'light_vehicles' => $lightVehicles,
        'pickup_vehicles' => $pickupVehicles,
        'heavy_vehicles' => $heavyVehicles,
        'available_vehicles' => $availableVehicles,
        'assigned_vehicles' => $assignedVehicles,
        'overdue_vehicles' => $overdueVehicles,
        'employees_with_vehicles' => $employeesWithVehicles,
        'board_members_with_vehicles' => $boardMembersWithVehicles,
        'total_people_with_vehicles' => $totalPeopleWithVehicles,
        'overdue_assignments_count' => count($overdueAssignments)
    ]);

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
        'total_people_with_vehicles' => $totalPeopleWithVehicles,
        'overdue_assignments' => $overdueAssignments,
    ];
}

private function getJobTitleStats($projectIds)
{
    return Employee::where('is_active', true)
        ->whereIn('project_id', $projectIds)
        ->selectRaw("
            CASE 
                WHEN job_title LIKE '%مهندس%' THEN 'مهندس'
                WHEN job_title LIKE '%مشرف%' THEN 'مشرف'
                WHEN job_title LIKE '%عامل%' THEN 'عامل'
                WHEN job_title LIKE '%امن%' OR job_title LIKE '%أمن%' THEN 'أمن'
                WHEN job_title LIKE '%مبيض%' THEN 'لياس'
                WHEN job_title LIKE '%سائق%' THEN 'سائق'
                ELSE 'وظائف أخرى'
            END AS job_category,
            COUNT(*) as count
        ")
        ->groupBy('job_category')
        ->orderByDesc('count')
        ->limit(7)
        ->pluck('count', 'job_category')
        ->toArray();
}

private function getContractStats($projectIds)
{
    $expiringContracts = Employee::with(['project'])
        ->whereIn('project_id', $projectIds)
        ->where('has_contract', true)
        ->where('contract_end_date', '>', now())
        ->where('contract_end_date', '<=', now()->addDays(30))
        ->get()
        ->map(function ($employee) {
            return [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'project_name' => $employee->project->name ?? '-',
                'end_date' => $employee->contract_end_date,
                'days_remaining' => \Carbon\Carbon::parse($employee->contract_end_date)->diffInDays(now(), true),
            ];
        })
        ->toArray();

    return [
        'total_contracts' => Employee::whereIn('project_id', $projectIds)
            ->where('has_contract', true)
            ->count(),
        
        'valid_contracts' => Employee::whereIn('project_id', $projectIds)
            ->where('has_contract', true)
            ->where('contract_end_date', '>', now())
            ->count(),
        
        'expiring_soon' => Employee::whereIn('project_id', $projectIds)
            ->where('has_contract', true)
            ->where('contract_end_date', '>', now())
            ->where('contract_end_date', '<=', now()->addDays(30))
            ->count(),
        
        'expired_contracts' => Employee::whereIn('project_id', $projectIds)
            ->where('has_contract', true)
            ->where('contract_end_date', '<', now())
            ->count(),
        
        'expiring_contracts_list' => $expiringContracts,

        // إضافة إحصائيات إضافية
        'contracts_by_status_percentage' => $this->getContractsByStatusPercentage($projectIds),
        'expiry_timeline' => $this->getContractExpiryTimeline($projectIds)
    ];
}

private function getContractsByStatusPercentage($projectIds)
{
    $total = Employee::whereIn('project_id', $projectIds)
        ->where('has_contract', true)
        ->count();

    if ($total == 0) return [];

    $valid = Employee::whereIn('project_id', $projectIds)
        ->where('has_contract', true)
        ->where('contract_end_date', '>', now())
        ->count();

    $expiring = Employee::whereIn('project_id', $projectIds)
        ->where('has_contract', true)
        ->where('contract_end_date', '>', now())
        ->where('contract_end_date', '<=', now()->addDays(30))
        ->count();

    $expired = Employee::whereIn('project_id', $projectIds)
        ->where('has_contract', true)
        ->where('contract_end_date', '<', now())
        ->count();

    return [
        'valid' => $total > 0 ? round(($valid / $total) * 100, 1) : 0,
        'expiring_soon' => $total > 0 ? round(($expiring / $total) * 100, 1) : 0,
        'expired' => $total > 0 ? round(($expired / $total) * 100, 1) : 0,
    ];
}

private function getContractExpiryTimeline($projectIds)
{
    return [
        'this_week' => Employee::whereIn('project_id', $projectIds)
            ->where('has_contract', true)
            ->where('contract_end_date', '>', now())
            ->where('contract_end_date', '<=', now()->addWeek())
            ->count(),
        
        'next_week' => Employee::whereIn('project_id', $projectIds)
            ->where('has_contract', true)
            ->where('contract_end_date', '>', now()->addWeek())
            ->where('contract_end_date', '<=', now()->addWeeks(2))
            ->count(),
        
        'this_month' => Employee::whereIn('project_id', $projectIds)
            ->where('has_contract', true)
            ->where('contract_end_date', '>', now())
            ->where('contract_end_date', '<=', now()->addMonth())
            ->count(),
        
        'next_3_months' => Employee::whereIn('project_id', $projectIds)
            ->where('has_contract', true)
            ->where('contract_end_date', '>', now()->addMonth())
            ->where('contract_end_date', '<=', now()->addMonths(3))
            ->count(),
    ];
}

private function emptyDashboardData($selectedMonth, $selectedYear, $months, $years)
{
    return view('Home.home', [
        'employeeStats' => [],
        'projectStats' => [],
        'payrollStats' => [],
        'nationalityStats' => [],
        'housingStats' => [], 
        'cumulativePenaltyStats' => [], 
        'jobTitleStats' => [],
        'contractStats' => [],
        'vehicleStats' => [],
         'maintenanceStats' => [ // ← إضافة هذا
            'monthly' => [
                'total_count' => 0,
                'total_cost' => 0,
                'total_labor_cost' => 0,
                'total_parts_cost' => 0,
                'avg_cost' => 0
            ],
            'upcoming_maintenance' => collect([]),
            'maintenance_by_type' => [],
            'cost_by_vehicle_type' => [],
            'vehicles_needing_maintenance' => collect([]),
            'total_upcoming_count' => 0,
            'urgent_maintenance_count' => 0,
            'vehicles_needing_count' => 0
        ],
        'housingContractsStats' => [],
        'busContractsStats' => [],
        'simCardsStats' => [ // ← إضافة هذا
            'total' => 0,
            'assigned' => 0,
            'unassigned' => 0,
        ],
         'projectVehiclesStats' => [ // ← إضافة هذا
            'projects' => collect([]),
            'total_projects_with_vehicles' => 0,
            'total_vehicles_across_projects' => 0
        ],
        'selectedMonth' => $selectedMonth,
        'selectedYear' => $selectedYear,
        'months' => $months,
        'years' => $years
    ]);
}
 private function getEmployeeStats($projectIds, $month, $year)
{
    // استخدام join مع subquery لأداء أفضل
    $leftThisMonth = Employee::whereIn('employees.project_id', $projectIds)
        ->where('employees.is_active', false)
        ->join(DB::raw('(SELECT employee_id, MAX(date) as last_date 
                        FROM attendances 
                        GROUP BY employee_id) as last_att'), 
               function($join) {
                   $join->on('employees.id', '=', 'last_att.employee_id');
               })
        ->whereMonth('last_att.last_date', $month)
        ->whereYear('last_att.last_date', $year)
        ->count();

    return [
        'total' => Employee::whereIn('project_id', $projectIds)->count(),
        'active' => Employee::whereIn('project_id', $projectIds)->where('is_active', true)->count(),
        'inactive' => Employee::whereIn('project_id', $projectIds)->where('is_active', false)->count(),
        'new_this_month' => Employee::whereIn('project_id', $projectIds)
            ->whereMonth('hire_date', $month)
            ->whereYear('hire_date', $year)
            ->count(),
        'left_this_month' => $leftThisMonth,
        'vip_employees' => Employee::whereIn('project_id', $projectIds)
            ->where('is_active', true)
            ->where('employee_type', 'vip')
            ->count(),
        'regular_workers' => Employee::whereIn('project_id', $projectIds)
            ->where('work_status', 'regular')
            ->count(),
        'census_card_employees' => Employee::whereIn('project_id', $projectIds)
            ->whereNotNull('census_card_issue_date')
            ->where('census_card_issue_date', '!=', '')
            ->count(),
    ];
}

    private function getProjectStats($projectIds)
    {
 $projects = Project::whereIn('id', $projectIds)
        ->withCount(['employees' => function($query) {
            $query->where('is_active', true); // فقط الموظفين النشطين
        }])
        ->get();        
        $projectEmployeeCount = [];
        foreach ($projects as $project) {
            $projectEmployeeCount[$project->name] = $project->employees_count;
        }

        return [
            'total_projects' => $projects->count(),
            'employees_by_project' => $projectEmployeeCount,
            'top_project' => $projects->sortByDesc('employees_count')->first()?->name ?? 'لا يوجد'
        ];
    }

    private function getPayrollStats($projectIds, $month, $year)
{
    $monthFormatted = sprintf('%04d-%02d', $year, $month);
    
    // === التحقق: جلب جميع الموظفين النشطين أولاً ===
    $allActiveEmployees = Employee::whereIn('project_id', $projectIds)
        ->where('is_active', true)
        ->with('project')
        ->get();
    
    \Log::info('All Active Employees Analysis', [
        'total_active' => $allActiveEmployees->count(),
        'by_project' => $allActiveEmployees->groupBy('project.name')->map->count(),
        'employees_without_project' => $allActiveEmployees->whereNull('project_id')->count()
    ]);
    // === نهاية التحقق ===
    
    // حساب بيانات الرواتب باستخدام الخدمة
    $payrollData = $this->payrollService->calculatePayroll(
        $monthFormatted,
        null,
        null, 
        null,
        $projectIds
    );

    if (empty($payrollData)) {
        return [
            'has_data' => false,
            'lyd' => $this->getEmptyPayrollStats(),
            'usd' => $this->getEmptyPayrollStats(),
            'projects_payroll' => [],
            'included_employees' => 0,
            'excluded_employees' => 0
        ];
    }

    // === التحقق: تحليل بيانات الرواتب ===
    $payrollEmployeeIds = array_column($payrollData, 'employee_id');
    $missingEmployees = $allActiveEmployees->whereNotIn('id', $payrollEmployeeIds);
    
    \Log::info('Payroll Data Analysis', [
        'total_in_payroll' => count($payrollData),
        'active_in_payroll' => count(array_filter($payrollData, fn($data) => $data['is_active'])),
        'inactive_in_payroll' => count(array_filter($payrollData, fn($data) => !$data['is_active'])),
        'missing_active_count' => $missingEmployees->count(),
        'missing_employees_details' => $missingEmployees->map(function($employee) {
            return [
                'id' => $employee->id,
                'name' => $employee->name,
                'project' => $employee->project?->name,
                'hire_date' => $employee->hire_date
            ];
        })->values()->toArray()
    ]);
    // === نهاية التحقق ===

    // فصل البيانات حسب العملة
    $lydData = array_filter($payrollData, fn($data) => $data['currency'] === 'LYD');
    $usdData = array_filter($payrollData, fn($data) => $data['currency'] === 'USD');

    // === التعديل: تضمين جميع الموظفين النشطين ===
    // === التعديل: استخدام الاستبعاد المباشر من الجدول ===

// 1. جلب قائمة الموظفين المستبعدين لهذا الشهر
$excludedEmployeeIds = \App\Models\MonthlyPayrollExclusion::where('payroll_month', $monthFormatted)
    ->pluck('employee_id')
    ->toArray();

// 2. الموظفون المستبعدون: الموجودين في قائمة الاستبعاد
$excludedEmployees = array_filter($payrollData, function ($data) use ($excludedEmployeeIds) {
    return in_array($data['employee_id'], $excludedEmployeeIds);
});

// 3. الموظفون المشمولون: غير موجودين في قائمة الاستبعاد
$includedEmployees = array_filter($payrollData, function ($data) use ($excludedEmployeeIds) {
    return !in_array($data['employee_id'], $excludedEmployeeIds);
});

// === نهاية التعديل ===
    // === نهاية التعديل ===

    // حساب إحصائيات كل مشروع بعد الاستبعاد
    $projectsPayroll = $this->calculateProjectsPayroll($includedEmployees);

    return [
        'has_data' => true,
        'lyd' => [
            'total_payroll' => collect($lydData)->sum('net_salary'),
            'total_bonuses' => collect($lydData)->sum('total_bonuses'),
            'total_allowances' => collect($lydData)->sum('total_allowances'),
            'total_penalties' => collect($lydData)->sum('total_penalties'),
            'total_advances' => collect($lydData)->sum('total_advances'),
        ],
        'usd' => [
            'total_payroll' => collect($usdData)->sum('net_salary'),
            'total_bonuses' => collect($usdData)->sum('total_bonuses'),
            'total_allowances' => collect($usdData)->sum('total_allowances'),
            'total_penalties' => collect($usdData)->sum('total_penalties'),
            'total_advances' => collect($usdData)->sum('total_advances'),
        ],
        'projects_payroll' => $projectsPayroll,
        'included_employees' => count($includedEmployees),
        'excluded_employees' => count($excludedEmployees),
        // إضافة معلومات التحقق للعرض
        'debug_info' => [
            'total_active_employees' => $allActiveEmployees->count(),
            'total_in_payroll' => count($payrollData),
            'missing_employees_count' => $missingEmployees->count()
        ]
    ];
}
    private function calculateProjectsPayroll($payrollData)
    {
        $projectsPayroll = [];
        
        foreach ($payrollData as $data) {
            $projectName = $data['project_name'] ?? 'بدون مشروع';
            
            if (!isset($projectsPayroll[$projectName])) {
                $projectsPayroll[$projectName] = [
                    'lyd' => $this->getEmptyPayrollStats(),
                    'usd' => $this->getEmptyPayrollStats(),
                    'employee_count' => 0,
                    'included_employees' => 0
                ];
            }
            
            $currencyKey = $data['currency'] === 'LYD' ? 'lyd' : 'usd';
            
            $projectsPayroll[$projectName][$currencyKey]['total_payroll'] += $data['net_salary'];
            $projectsPayroll[$projectName][$currencyKey]['total_bonuses'] += $data['total_bonuses'];
            $projectsPayroll[$projectName][$currencyKey]['total_allowances'] += $data['total_allowances'];
            $projectsPayroll[$projectName][$currencyKey]['total_penalties'] += $data['total_penalties'];
            $projectsPayroll[$projectName][$currencyKey]['total_advances'] += $data['total_advances'];
            $projectsPayroll[$projectName]['employee_count']++;
            
            // حساب الموظفين المشمولين فقط (بعد الاستبعاد)
            if (!(!$data['is_active'] && ($data['actual_working_days'] ?? 0) <= 10)) {
                $projectsPayroll[$projectName]['included_employees']++;
            }
        }
        
        return $projectsPayroll;
    }

    private function getEmptyPayrollStats()
    {
        return [
            'total_payroll' => 0,
            'total_bonuses' => 0,
            'total_allowances' => 0,
            'total_penalties' => 0,
            'total_advances' => 0,
        ];
    }

    private function getMonths()
{
    return [
        1 => 'يناير',
        2 => 'فبراير', 
        3 => 'مارس',
        4 => 'أبريل',
        5 => 'مايو',
        6 => 'يونيو',
        7 => 'يوليو',
        8 => 'أغسطس',
        9 => 'سبتمبر',
        10 => 'أكتوبر',
        11 => 'نوفمبر',
        12 => 'ديسمبر'
    ];
}

private function getYears()
{
    $currentYear = Carbon::now()->year;
    $years = [];
    
    for ($year = 2025; $year <= $currentYear + 1; $year++) {
        $years[$year] = $year;
    }
    
    return $years;
}

  
    private function getNationalityStats($projectIds)
{
    $employees = Employee::whereIn('project_id', $projectIds)
        ->where('is_active', true)
        ->get();
    
    $nationalityCounts = $employees->groupBy('nationality')
        ->map(function ($group) {
            return $group->count();
        })
        ->sortDesc()
        ->take(10); // عرض أهم 10 جنسيات
    
    $totalActiveEmployees = $employees->count();
    
    $nationalityStats = [];
    foreach ($nationalityCounts as $nationality => $count) {
        $percentage = $totalActiveEmployees > 0 ? ($count / $totalActiveEmployees) * 100 : 0;
        $nationalityStats[$nationality] = [
            'count' => $count,
            'percentage' => round($percentage, 1)
        ];
    }
    
    return [
        'stats' => $nationalityStats,
        'total' => $totalActiveEmployees,
        'unique_nationalities' => $nationalityCounts->count()
    ];
}   

   private function getHousingStats($projectIds)
{
    // قائمة مواقع سكن الشركة الرسمية
    $companyHousingLocations = [
        'فيلا بلعون',
        'فيلا شيل كارفور',
        'فيلا طابلينو',
        'موقع مخيم الشركة 55 قنفودة',
        'القوارشة - حي اكس فورد'
    ];

    // جلب جميع الموظفين النشطين
    $totalActiveEmployees = Employee::whereIn('project_id', $projectIds)
        ->where('is_active', true)
        ->count();

    // جلب عناوين السكن للموظفين النشطين
    $housingAddresses = Employee::whereIn('project_id', $projectIds)
        ->where('is_active', true)
        ->whereNotNull('address')
        ->where('address', '!=', '')
        ->pluck('address')
        ->toArray();

    $stats = [];
    $totalInCompany = 0;

    // عدّ الموظفين في كل موقع رسمي
    foreach ($companyHousingLocations as $location) {
        $count = 0;
        foreach ($housingAddresses as $addr) {
            if (str_contains(trim($addr), trim($location))) {
                $count++;
            }
        }
        if ($count > 0) {
            $stats[$location] = $count;
            $totalInCompany += $count;
        }
    }

    // حساب "خارج سكن الشركة"
    $totalWithAddress = count($housingAddresses);
    $totalOutside = $totalWithAddress - $totalInCompany;
    
    // الموظفين بدون عنوان سكن
    $employeesWithoutAddress = $totalActiveEmployees - $totalWithAddress;

    if ($totalOutside > 0) {
        $stats['خارج سكن الشركة'] = $totalOutside;
    }

    // إضافة الموظفين بدون عنوان
    if ($employeesWithoutAddress > 0) {
        $stats['بدون عنوان سكن'] = $employeesWithoutAddress;
    }

    return [
        'stats' => $stats,
        'total_in_company_housing' => $totalInCompany,
        'total_outside' => $totalOutside,
        'total_with_address' => $totalWithAddress,
        'total_active_employees' => $totalActiveEmployees,
        'employees_without_address' => $employeesWithoutAddress,
        'unique_locations' => count($stats),
    ];
}

// دالة الغيابات المتصلة
private function getConsecutiveAbsenceStats($selectedMonth)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    // معالجة $selectedMonth إذا كانت رقمية فقط
    if (is_numeric($selectedMonth) && $selectedMonth >= 1 && $selectedMonth <= 12) {
        // إذا كان $selectedMonth رقم شهر فقط، نستخدم السنة الحالية
        $date = Carbon::create(now()->year, $selectedMonth, 1);
    } else {
        // إذا كان بتنسيق Y-m
        $date = Carbon::parse($selectedMonth);
    }
    
    $startDate = $date->copy()->startOfMonth();
    $endDate = $date->copy()->endOfMonth();

    // جلب جميع الغيابات في الشهر المحدد
    $absences = Attendance::with('employee')
        ->whereIn('employee_id', function ($query) use ($projectIds) {
            $query->select('id')->from('employees')->whereIn('project_id', $projectIds);
        })
        ->where('status', 'absent')
        ->whereBetween('date', [$startDate, $endDate])
        ->orderBy('employee_id')
        ->orderBy('date')
        ->get();

    $absencesByEmployee = $absences->groupBy('employee_id');
    $employeesWithConsecutiveAbsences = collect();

    foreach ($absencesByEmployee as $employeeId => $employeeAbsences) {
        $dates = $employeeAbsences->pluck('date')->map(function ($d) {
            return Carbon::parse($d)->format('Y-m-d');
        })->sort()->values();

        $totalAbsences = $dates->count();

        // حساب أطول سلسلة غيابات متتالية
        $maxConsecutive = 0;
        $currentStreak = 1;

        for ($i = 1; $i < $dates->count(); $i++) {
            $prev = Carbon::parse($dates[$i - 1]);
            $curr = Carbon::parse($dates[$i]);

            if ($curr->eq($prev->copy()->addDay())) {
                $currentStreak++;
            } else {
                $maxConsecutive = max($maxConsecutive, $currentStreak);
                $currentStreak = 1;
            }
        }
        $maxConsecutive = max($maxConsecutive, $currentStreak);

        // فقط من لديهم 3 غيابات متتالية فأكثر
        if ($maxConsecutive >= 3) {
            $employeesWithConsecutiveAbsences->push($employeeId);
        }
    }

    return [
        'count' => $employeesWithConsecutiveAbsences->count(),
        'employees' => $employeesWithConsecutiveAbsences
    ];
}


// الموظفين بتأخيرات تراكمية
private function getCumulativePenaltyStats($projectIds, $month, $year)
{
    // تحويل الشهر والسنة إلى تنسيق Y-m
    $monthFormatted = sprintf('%04d-%02d', $year, $month);
    $startDate = Carbon::create($year, $month, 1)->startOfMonth();
    $endDate = Carbon::create($year, $month, 1)->endOfMonth();

    // جلب الموظفين المطبق عليهم خصم تاخيرات تراكمية في الشهر المحدد
    $employeesWithCumulativePenalties = EmployeePenalty::whereHas('employee', function($query) use ($projectIds) {
            $query->whereIn('project_id', $projectIds);
        })
        ->whereHas('penalty', function($query) {
            $query->where('rule_type', 'cumulative_late');
        })
        ->whereDate('applied_date', '>=', $startDate)
        ->whereDate('applied_date', '<=', $endDate)
        ->distinct('employee_id')
        ->count('employee_id');

    return [
        'count' => $employeesWithCumulativePenalties,
        'month' => $month,
        'year' => $year
    ];
}

}