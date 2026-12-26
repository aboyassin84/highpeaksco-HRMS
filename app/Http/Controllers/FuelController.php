<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Project;
use App\Models\Employee;
use App\Models\BoardMember;
use App\Models\FuelRequest;
use App\Models\FuelTransaction;
use App\Models\VehicleAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FuelController extends Controller
{
    // عرض الصفحة الرئيسية لإدارة الوقود
    public function index()
    {
        // إحصائيات سريعة
        $petrolRequestsCount = FuelRequest::where('fuel_type', 'petrol')->count();
        $dieselRequestsCount = FuelRequest::where('fuel_type', 'diesel')->count();

        $petrolRequestsThisMonth = FuelRequest::where('fuel_type', 'petrol')
            ->whereMonth('request_date', now()->month)
            ->count();

        $dieselRequestsThisMonth = FuelRequest::where('fuel_type', 'diesel')
            ->whereMonth('request_date', now()->month)
            ->count();

        return view('fuel.index', compact(
            'petrolRequestsCount',
            'dieselRequestsCount',
            'petrolRequestsThisMonth',
            'dieselRequestsThisMonth'
        ));
    }

    // ===================== قسم البنزين =====================

    // عرض صفحة صرف البنزين
    public function petrolCreate(Request $request)
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projects = Project::with(['employees', 'boardMembers'])
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();

        $selectedProjectId = $request->project_id;
        if ($selectedProjectId && !in_array((int) $selectedProjectId, array_map('intval', $projectIds))) {
            $selectedProjectId = null;
        }
        $employees = collect();
        $vehicles = collect();

        if ($selectedProjectId) {
            // جلب الموظفين في المشروع الذين لديهم سيارات نشطة تعمل بالبنزين
            $employees = Employee::where('project_id', $selectedProjectId)
                ->whereHas('vehicleAssignments', function ($q) {
                    $q->whereNull('return_date')
                        ->whereHas('vehicle', function ($vq) {
                            $vq->where('fuel_type', 'petrol')
                                ->where('status', 'active');
                        });
                })
                ->with(['vehicleAssignments' => function ($q) {
                    $q->whereNull('return_date')->with('vehicle');
                }])
                ->get();

            // جلب أعضاء المجلس في المشروع (إذا كان لديهم سيارات بنزين)
            $boardMembers = BoardMember::where('project_id', $selectedProjectId)
                ->whereHas('vehicleAssignments', function ($q) {
                    $q->whereNull('return_date')
                        ->whereHas('vehicle', function ($vq) {
                            $vq->where('fuel_type', 'petrol')
                                ->where('status', 'active');
                        });
                })
                ->with(['vehicleAssignments' => function ($q) {
                    $q->whereNull('return_date')->with('vehicle');
                }])
                ->get();

            $employees = $employees->merge($boardMembers);
        }

        $selectedEmployeeId = $request->employee_id;
        if ($selectedEmployeeId && $selectedProjectId) {
            // البحث عن الموظف أو عضو المجلس
            $person = Employee::find($selectedEmployeeId) ?? BoardMember::find($selectedEmployeeId);
            if ($person) {
                $vehicles = $person->vehicleAssignments()
                    ->whereNull('return_date')
                    ->with('vehicle')
                    ->get()
                    ->pluck('vehicle')
                    ->filter(function ($vehicle) {
                        return $vehicle->fuel_type == 'petrol' && $vehicle->status == 'active';
                    });
            }
        }

        return view('fuel.petrol.create', compact('projects', 'employees', 'vehicles', 'selectedProjectId', 'selectedEmployeeId'));
    }

    // تخزين طلب صرف البنزين
    public function petrolStore(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'employee_id' => 'required',
            'vehicle_id' => 'required|exists:vehicles,id',
            'request_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        // التحقق من أن السيارة بنزين
        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        if ($vehicle->fuel_type != 'petrol') {
            return back()->withErrors(['vehicle_id' => 'هذه السيارة تعمل بالديزل، لا يمكن صرف بنزين لها.']);
        }

        // التحقق من أن الموظف لديه هذه السيارة حالياً
        $hasAssignment = \DB::table('vehicle_assignments')
            ->where('vehicle_id', $request->vehicle_id)
            ->whereNull('return_date')
            ->where(function ($q) use ($request) {
                $q->where('employee_id', $request->employee_id)
                    ->orWhere('board_member_id', $request->employee_id);
            })->exists();

        if (!$hasAssignment) {
            return back()->withErrors(['vehicle_id' => 'هذه السيارة غير مسندة لهذا الموظف حالياً.']);
        }

        // تحديد نوع الشخص
        $employeeId = null;
        $boardMemberId = null;
        if (Employee::find($request->employee_id)) {
            $employeeId = $request->employee_id;
        } else {
            $boardMemberId = $request->employee_id;
        }

        $COUPON_VALUE_LITERS = 33;

        // معالجة الإيصالات المتعددة
        if ($request->has('coupon_serials')) {
            $serials = json_decode($request->coupon_serials, true);
            $totalLiters = $request->total_liters;
            $count = count($serials);
            
            if (!is_array($serials) || empty($serials)) {
                return back()->withErrors(['coupon_serials' => 'الرجاء إدخال أرقام الإيصالات بشكل صحيح']);
            }
            
            // ترتيب الأرقام للحصول على الأول والأخير
            sort($serials);
            $firstSerial = $serials[0];
            $lastSerial = $serials[$count - 1];
            $serialRange = $firstSerial . ' - ' . $lastSerial;
            
            // التحقق من عدم وجود تداخل مع أرقام مسجلة مسبقاً
            $existingSerials = FuelRequest::where('fuel_type', 'petrol')
                ->where(function($q) use ($firstSerial, $lastSerial) {
                    // التحقق من وجود تداخل في النطاقات
                    $q->whereRaw("CAST(SUBSTRING_INDEX(request_number, ' - ', 1) AS UNSIGNED) BETWEEN ? AND ?", [$firstSerial, $lastSerial])
                      ->orWhereRaw("CAST(SUBSTRING_INDEX(request_number, ' - ', -1) AS UNSIGNED) BETWEEN ? AND ?", [$firstSerial, $lastSerial])
                      ->orWhere(function($subQ) use ($firstSerial, $lastSerial) {
                          $subQ->whereRaw("CAST(SUBSTRING_INDEX(request_number, ' - ', 1) AS UNSIGNED) <= ?", [$firstSerial])
                                ->whereRaw("CAST(SUBSTRING_INDEX(request_number, ' - ', -1) AS UNSIGNED) >= ?", [$lastSerial]);
                      });
                })
                ->exists();
                
            if ($existingSerials) {
                return back()->withErrors(['coupon_serials' => 'النطاق ' . $serialRange . ' يتداخل مع نطاقات مسجلة مسبقاً']);
            }
            
            // إنشاء طلب واحد فقط
            FuelRequest::create([
                'request_number' => $serialRange, // مثلاً: "22530 - 22554"
                'fuel_type' => 'petrol',
                'vehicle_id' => $request->vehicle_id,
                'employee_id' => $employeeId,
                'board_member_id' => $boardMemberId,
                'coupon_value_liters' => $totalLiters, // إجمالي الكمية (عدد × 33)
                'request_date' => $request->request_date,
                'notes' => $request->notes ? $request->notes . " (" . $count . " إيصالات، أرقام: {$serialRange})" : $count . " إيصالات، أرقام: {$serialRange}",
                'created_by' => Auth::id()
            ]);
            
            $message = "تم تسجيل صرف {$totalLiters} لتر بنزين عبر {$count} إيصال ({$serialRange}) ✅";
            
        } else {
            // الإيصال الواحد (نفس الكود القديم)
            $request->validate([
                'coupon_serial' => 'required|string|unique:fuel_requests,request_number'
            ]);
            
            FuelRequest::create([
                'request_number' => $request->coupon_serial,
                'fuel_type' => 'petrol',
                'vehicle_id' => $request->vehicle_id,
                'employee_id' => $employeeId,
                'board_member_id' => $boardMemberId,
                'coupon_value_liters' => $COUPON_VALUE_LITERS,
                'request_date' => $request->request_date,
                'notes' => $request->notes,
                'created_by' => Auth::id()
            ]);
            
            $message = "تم تسجيل صرف {$COUPON_VALUE_LITERS} لتر بنزين بنجاح ✅";
        }

        return redirect()->route('fuel.petrol.report')->with('success', $message);
    }

    // تقرير البنزين
    public function petrolReport(Request $request)
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $requestedProjectId = $request->project_id;
        if ($requestedProjectId && !in_array((int) $requestedProjectId, array_map('intval', $projectIds))) {
            $requestedProjectId = null;
        }

        $query = FuelRequest::with(['vehicle', 'employee', 'employee.project', 'boardMember', 'boardMember.project'])
            ->where('fuel_type', 'petrol')
            ->where(function ($q) use ($projectIds) {
                $q->whereHas('employee', function ($eq) use ($projectIds) {
                    $eq->whereIn('project_id', $projectIds);
                })->orWhereHas('boardMember', function ($bq) use ($projectIds) {
                    $bq->whereIn('project_id', $projectIds);
                });
            });

        // فلتر حسب التاريخ
        if ($request->from_date) {
            $query->whereDate('request_date', '>=', $request->from_date);
        }
        if ($request->to_date) {
            $query->whereDate('request_date', '<=', $request->to_date);
        }

        // فلتر حسب المشروع
        if ($requestedProjectId) {
            $projectId = $requestedProjectId;
            $query->where(function ($q) use ($projectId) {
                $q->whereHas('employee', function ($eq) use ($projectId) {
                    $eq->where('project_id', $projectId);
                })->orWhereHas('boardMember', function ($bq) use ($projectId) {
                    $bq->where('project_id', $projectId);
                });
            });
        }

        // فلتر حسب السيارة
        if ($request->vehicle_id) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        // الترتيب من الأحدث إلى الأقدم (الأحدث أولاً)
        $requests = $query->orderBy('request_date', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->get();

        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        
        // جلب جميع السيارات التي صرفت بنزين (للفلتر)
        $allVehicles = Vehicle::whereHas('fuelRequests', function($q) {
            $q->where('fuel_type', 'petrol');
        })->orderBy('name')->get();
        
        // جلب السيارات المتاحة للفلتر حسب المشروع المحدد
        $vehicles = $allVehicles;
        if ($request->project_id) {
            $vehicles = Vehicle::whereHas('fuelRequests', function($q) use ($request) {
                $q->where('fuel_type', 'petrol')
                    ->where(function($subQ) use ($request) {
                        $subQ->whereHas('employee', function($eq) use ($request) {
                            $eq->where('project_id', $request->project_id);
                        })->orWhereHas('boardMember', function($bq) use ($request) {
                            $bq->where('project_id', $request->project_id);
                        });
                    });
            })->orderBy('name')->get();
        }

        // إحصائيات
        $totalLiters = $query->clone()->sum('coupon_value_liters');
        $totalRequests = $query->clone()->count();

        return view('fuel.petrol.report', compact(
            'requests', 
            'projects', 
            'totalLiters', 
            'totalRequests',
            'vehicles',
            'allVehicles'
        ));
    }

    // ===================== قسم الديزل =====================

    // عرض صفحة طلب صرف الديزل
    public function dieselCreate(Request $request)
    {
        $projectIds = Auth::user()->accessibleProjectIds();
        $projects = Project::whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();

        $selectedProjectId = $request->project_id ? (int) $request->project_id : null;
        if ($selectedProjectId && !Auth::user()->canAccessProject($selectedProjectId)) {
            $selectedProjectId = null;
        }

        $employees = collect();
        $vehicles = collect();
        $selectedEmployeeId = $request->employee_id;

        if ($selectedProjectId) {
            $employees = $this->dieselPeopleForProject($selectedProjectId);
            $selectedEmployeeId = $this->normalizeDieselPersonKey($selectedEmployeeId, $selectedProjectId);
            $vehicles = $this->dieselVehiclesForProject($selectedProjectId, $selectedEmployeeId);
        }

        return view('fuel.diesel.create', compact('projects', 'employees', 'vehicles', 'selectedProjectId', 'selectedEmployeeId'));
    }

    // تخزين طلب صرف الديزل
    public function dieselStore(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'employee_id' => 'required',
            'vehicle_id' => 'required|exists:vehicles,id',
            'requested_liters' => 'required|numeric|min:0.1',
            'request_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $projectId = (int) $request->project_id;
        if (!Auth::user()->canAccessProject($projectId)) {
            abort(403);
        }

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        if (!$this->isDieselVehicle($vehicle)) {
            return back()->withErrors(['vehicle_id' => 'هذه السيارة تعمل بالبنزين، لا يمكن صرف ديزل لها.']);
        }

        [$employeeId, $boardMemberId] = $this->resolveDieselPerson($request->employee_id);
        if (!$employeeId && !$boardMemberId) {
            return back()->withErrors(['employee_id' => 'الموظف / المدير غير موجود.']);
        }

        $allowedPeople = $this->dieselPeopleForProject($projectId)->pluck('id');
        $personKey = $employeeId ? 'emp_' . $employeeId : 'board_' . $boardMemberId;
        if (!$allowedPeople->contains($personKey)) {
            return back()->withErrors(['employee_id' => 'هذا الموظف غير تابع للمشروع المحدد.']);
        }

        $allowedVehicleIds = $this->dieselVehiclesForProject($projectId, $personKey)->pluck('id');
        if (!$allowedVehicleIds->contains((int) $vehicle->id)) {
            return back()->withErrors(['vehicle_id' => 'هذه السيارة غير تابعة لهذا المشروع.']);
        }

        // إنشاء طلب الديزل
        $fuelRequest = FuelRequest::create([
            'request_number' => 'DZL-' . date('Ymd') . '-' . rand(1000, 9999),
            'fuel_type' => 'diesel',
            'vehicle_id' => $request->vehicle_id,
            'employee_id' => $employeeId,
            'board_member_id' => $boardMemberId,
            'requested_liters' => $request->requested_liters,
            'request_date' => $request->request_date,
            'notes' => $request->notes,
            'created_by' => Auth::id()
        ]);

        return redirect()->route('fuel.diesel.report', $fuelRequest->id)
            ->with('success', 'تم إنشاء طلب الصرف بنجاح. يرجى تسجيل الكمية المنصرفة الفعلية.');
    }

    // عرض صفحة تسجيل الكمية الفعلية المنصرفة للديزل
    public function dieselDisburse($id)
    {
        $fuelRequest = FuelRequest::with(['vehicle', 'employee', 'boardMember'])->findOrFail($id);

        if ($fuelRequest->fuel_type != 'diesel') {
            return redirect()->route('fuel.diesel.create')->withErrors('هذا الطلب ليس لصرف ديزل.');
        }

        if ($fuelRequest->transaction) {
            return redirect()->route('fuel.diesel.report')->withErrors('تم تسجيل صرف هذا الطلب مسبقاً.');
        }

        return view('fuel.diesel.disburse', compact('fuelRequest'));
    }

    // تسجيل الكمية الفعلية المنصرفة
    public function dieselDisburseStore(Request $request, $id)
    {
        $request->validate([
            'actual_liters' => 'required|numeric|min:0.1',
            'disbursed_by' => 'nullable|string|max:255',
            'disburse_notes' => 'nullable|string'
        ]);

        $fuelRequest = FuelRequest::findOrFail($id);

        if ($fuelRequest->transaction) {
            return back()->withErrors('تم تسجيل صرف هذا الطلب مسبقاً.');
        }

        // تحديث الكمية الفعلية في الطلب
        $fuelRequest->update([
            'actual_liters' => $request->actual_liters
        ]);

        // إنشاء سجل الصرف
        FuelTransaction::create([
            'fuel_request_id' => $fuelRequest->id,
            'disbursed_liters' => $request->actual_liters,
            'disbursed_at' => now(),
            'disbursed_by' => $request->disbursed_by,
            'notes' => $request->disburse_notes
        ]);

        return redirect()->route('fuel.diesel.report')
            ->with('success', 'تم تسجيل صرف الديزل بنجاح ✅');
    }

    // تقرير الديزل
    public function dieselReport(Request $request)
    {
        $projectIds = Auth::user()->accessibleProjectIds();
        $requestedProjectId = $request->project_id ? (int) $request->project_id : null;
        if ($requestedProjectId && !Auth::user()->canAccessProject($requestedProjectId)) {
            $requestedProjectId = null;
        }

        $query = FuelRequest::with(['vehicle', 'employee', 'employee.project', 'boardMember', 'boardMember.project', 'transaction'])
            ->where('fuel_type', 'diesel')
            ->where(function ($q) use ($projectIds) {
                $q->whereHas('employee', function ($eq) use ($projectIds) {
                    $eq->whereIn('project_id', $projectIds);
                })->orWhereHas('boardMember', function ($bq) use ($projectIds) {
                    $bq->whereIn('project_id', $projectIds);
                });
            });

        // فلتر حسب التاريخ
        if ($request->from_date) {
            $query->whereDate('request_date', '>=', $request->from_date);
        }
        if ($request->to_date) {
            $query->whereDate('request_date', '<=', $request->to_date);
        }

        // فلتر حسب المشروع
        if ($requestedProjectId) {
            $projectId = $requestedProjectId;
            $query->where(function ($q) use ($projectId) {
                $q->whereHas('employee', function ($eq) use ($projectId) {
                    $eq->where('project_id', $projectId);
                })->orWhereHas('boardMember', function ($bq) use ($projectId) {
                    $bq->where('project_id', $projectId);
                });
            });
        }

        // فلتر حسب السيارة
        if ($request->vehicle_id) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        // الترتيب من الأحدث إلى الأقدم (الأحدث أولاً)
        $requests = $query->orderBy('request_date', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->get();

        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        $allVehicles = $this->dieselVehiclesForProjects($projectIds);
        $vehicles = $requestedProjectId
            ? $this->dieselVehiclesForProject($requestedProjectId)
            : $allVehicles;

        // إحصائيات
        $totalRequestedLiters = $query->clone()->sum('requested_liters');
        $totalActualLiters = $query->clone()->sum('actual_liters');
        $totalRequests = $query->clone()->count();

        return view('fuel.diesel.report', compact(
            'requests', 
            'projects', 
            'totalRequestedLiters', 
            'totalActualLiters', 
            'totalRequests',
            'vehicles',
            'allVehicles'
        ));
    }

    // طباعة طلب الديزل
    public function dieselPrint($id)
    {
        $fuelRequest = FuelRequest::with(['vehicle', 'employee', 'boardMember', 'transaction'])
            ->findOrFail($id);

        return view('fuel.diesel.print', compact('fuelRequest'));
    }

    /**
     * التحقق من وجود رقم تسلسلي في طلبات البنزين
     */
    public function checkSerial(Request $request)
    {
        $serial = $request->input('serial');
        
        if (!$serial) {
            return response()->json(['exists' => false]);
        }
        
        // التحقق من وجود الرقم كرقم فردي أو ضمن نطاق
        $exists = FuelRequest::where('fuel_type', 'petrol')
            ->where(function($q) use ($serial) {
                // رقم فردي
                $q->where('request_number', $serial)
                  // أو ضمن نطاق
                  ->orWhereRaw("CAST(SUBSTRING_INDEX(request_number, ' - ', 1) AS UNSIGNED) <= ?", [$serial])
                  ->whereRaw("CAST(SUBSTRING_INDEX(request_number, ' - ', -1) AS UNSIGNED) >= ?", [$serial]);
            })
            ->exists();
        
        return response()->json(['exists' => $exists]);
    }

    public function dieselProjectOptions(Request $request)
    {
        $projectId = (int) $request->project_id;
        if (!$projectId || !Auth::user()?->canAccessProject($projectId)) {
            return response()->json(['people' => [], 'vehicles' => []]);
        }

        $people = $this->dieselPeopleForProject($projectId);
        $vehicles = $this->dieselVehiclesForProject($projectId, $request->employee_id);

        return response()->json([
            'people' => $people->map(fn ($person) => [
                'id' => $person->id,
                'name' => $person->name,
                'type' => $person->type,
                'code' => $person->code,
            ])->values(),
            'vehicles' => $vehicles->map(fn (Vehicle $vehicle) => [
                'id' => $vehicle->id,
                'name' => $vehicle->name,
                'plate_number' => $vehicle->plate_number,
            ])->values(),
        ]);
    }

    public function projectDieselVehiclesApi(Request $request)
    {
        $projectId = (int) $request->project_id;
        if (!$projectId || !Auth::user()?->canAccessProject($projectId)) {
            return response()->json([]);
        }

        return response()->json(
            $this->dieselVehiclesForProject($projectId)
                ->map(fn (Vehicle $vehicle) => [
                    'id' => $vehicle->id,
                    'name' => $vehicle->name,
                    'plate_number' => $vehicle->plate_number,
                    'model' => $vehicle->model,
                    'year' => $vehicle->year,
                ])
                ->values()
        );
    }

    private function dieselPeopleForProject(int $projectId): Collection
    {
        $people = collect();

        Employee::query()
            ->where('project_id', $projectId)
            ->orderBy('name')
            ->get(['id', 'name', 'job_number'])
            ->each(function (Employee $employee) use ($people) {
                $people->put('emp_' . $employee->id, $this->dieselPersonPayload($employee, 'employee'));
            });

        BoardMember::query()
            ->where('project_id', $projectId)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->each(function (BoardMember $member) use ($people) {
                $people->put('board_' . $member->id, $this->dieselPersonPayload($member, 'board_member'));
            });

        $vehicleIdsAtProject = Vehicle::query()
            ->where(fn ($q) => $this->whereVehicleAtProject($q, $projectId))
            ->pluck('id');

        if ($vehicleIdsAtProject->isNotEmpty()) {
            $assignments = VehicleAssignment::query()
                ->whereNull('return_date')
                ->whereIn('vehicle_id', $vehicleIdsAtProject)
                ->get(['employee_id', 'board_member_id']);

            $extraEmployeeIds = $assignments->pluck('employee_id')->filter()->unique()->values();
            $extraBoardIds = $assignments->pluck('board_member_id')->filter()->unique()->values();

            if ($extraEmployeeIds->isNotEmpty()) {
                Employee::query()
                    ->whereIn('id', $extraEmployeeIds)
                    ->orderBy('name')
                    ->get(['id', 'name', 'job_number'])
                    ->each(function (Employee $employee) use ($people) {
                        $people->put('emp_' . $employee->id, $this->dieselPersonPayload($employee, 'employee'));
                    });
            }

            if ($extraBoardIds->isNotEmpty()) {
                BoardMember::query()
                    ->whereIn('id', $extraBoardIds)
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->each(function (BoardMember $member) use ($people) {
                        $people->put('board_' . $member->id, $this->dieselPersonPayload($member, 'board_member'));
                    });
            }
        }

        return $people->values();
    }

    private function dieselPersonPayload(Employee|BoardMember $person, string $type): object
    {
        return (object) [
            'id' => ($type === 'board_member' ? 'board_' : 'emp_') . $person->id,
            'name' => $person->name,
            'type' => $type,
            'code' => $type === 'employee' ? (string) ($person->job_number ?? '') : '',
        ];
    }

    private function dieselVehiclesForProject(int $projectId, $personKey = null): Collection
    {
        $vehicles = $this->dieselActiveVehiclesQuery()
            ->where(fn ($q) => $this->whereVehicleAtProject($q, $projectId))
            ->orderBy('name')
            ->get();

        $projectEmployeeIds = Employee::where('project_id', $projectId)->pluck('id');
        $projectBoardIds = BoardMember::where('project_id', $projectId)->pluck('id');

        if ($projectEmployeeIds->isNotEmpty() || $projectBoardIds->isNotEmpty()) {
            $assignedIds = VehicleAssignment::query()
                ->whereNull('return_date')
                ->where(function ($q) use ($projectEmployeeIds, $projectBoardIds) {
                    if ($projectEmployeeIds->isNotEmpty()) {
                        $q->orWhereIn('employee_id', $projectEmployeeIds);
                    }
                    if ($projectBoardIds->isNotEmpty()) {
                        $q->orWhereIn('board_member_id', $projectBoardIds);
                    }
                })
                ->pluck('vehicle_id');

            if ($assignedIds->isNotEmpty()) {
                $assigned = $this->dieselActiveVehiclesQuery()
                    ->whereIn('id', $assignedIds)
                    ->orderBy('name')
                    ->get();
                $vehicles = $vehicles->concat($assigned);
            }
        }

        if ($personKey) {
            $vehicles = $this->dieselVehiclesForPerson($personKey)->concat($vehicles);
        }

        return $vehicles
            ->filter()
            ->unique('id')
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    private function dieselVehiclesForProjects(array $projectIds): Collection
    {
        if ($projectIds === []) {
            return collect();
        }

        return $this->dieselActiveVehiclesQuery()
            ->where(function ($q) use ($projectIds) {
                $q->whereIn('current_location', $projectIds)
                    ->orWhereIn('current_location', array_map('strval', $projectIds));
                $names = Project::whereIn('id', $projectIds)->pluck('name')->filter();
                if ($names->isNotEmpty()) {
                    $q->orWhereIn('current_location', $names->all());
                }
            })
            ->orderBy('name')
            ->get();
    }

    private function dieselVehiclesForPerson($personKey): Collection
    {
        [$employeeId, $boardMemberId] = $this->resolveDieselPerson($personKey);
        if (!$employeeId && !$boardMemberId) {
            return collect();
        }

        $assignedIds = VehicleAssignment::query()
            ->whereNull('return_date')
            ->when($employeeId, fn ($q) => $q->where('employee_id', $employeeId))
            ->when($boardMemberId, fn ($q) => $q->where('board_member_id', $boardMemberId))
            ->pluck('vehicle_id');

        if ($assignedIds->isEmpty()) {
            return collect();
        }

        return $this->dieselActiveVehiclesQuery()
            ->whereIn('id', $assignedIds)
            ->orderBy('name')
            ->get();
    }

    private function dieselActiveVehiclesQuery()
    {
        return Vehicle::query()
            ->where(function ($q) {
                $q->whereIn('fuel_type', ['diesel', 'ديزل', 'Diesel', 'DIESEL'])
                    ->orWhereRaw('LOWER(TRIM(fuel_type)) = ?', ['diesel']);
            })
            ->where(function ($q) {
                $q->whereIn('status', ['active', 'نشطة', 'نشط'])
                    ->orWhereNull('status');
            });
    }

    private function whereVehicleAtProject($query, int $projectId)
    {
        $projectName = Project::where('id', $projectId)->value('name');

        return $query->where(function ($q) use ($projectId, $projectName) {
            $q->where('current_location', $projectId)
                ->orWhere('current_location', (string) $projectId);
            if ($projectName) {
                $q->orWhere('current_location', $projectName);
            }
        });
    }

    private function isDieselVehicle(Vehicle $vehicle): bool
    {
        $type = strtolower(trim((string) $vehicle->fuel_type));

        return in_array($type, ['diesel', 'ديزل'], true);
    }

    private function normalizeDieselPersonKey($personKey, int $projectId): ?string
    {
        if ($personKey === null || $personKey === '') {
            return null;
        }

        $personKey = (string) $personKey;

        if (str_starts_with($personKey, 'emp_') || str_starts_with($personKey, 'board_')) {
            return $personKey;
        }

        if (!ctype_digit($personKey)) {
            return $personKey;
        }

        if (Employee::where('id', $personKey)->where('project_id', $projectId)->exists()) {
            return 'emp_' . $personKey;
        }

        if (BoardMember::where('id', $personKey)->where('project_id', $projectId)->exists()) {
            return 'board_' . $personKey;
        }

        return $personKey;
    }

    private function resolveDieselPerson($personKey): array
    {
        if ($personKey === null || $personKey === '') {
            return [null, null];
        }

        $personKey = (string) $personKey;

        if (str_starts_with($personKey, 'emp_')) {
            $id = (int) substr($personKey, 4);

            return [$id > 0 ? $id : null, null];
        }

        if (str_starts_with($personKey, 'board_')) {
            $id = (int) substr($personKey, 6);

            return [null, $id > 0 ? $id : null];
        }

        if (!ctype_digit($personKey)) {
            return [null, null];
        }

        $id = (int) $personKey;
        if (Employee::find($id)) {
            return [$id, null];
        }

        if (BoardMember::find($id)) {
            return [null, $id];
        }

        return [null, null];
    }
}