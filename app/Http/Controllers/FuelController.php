<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Project;
use App\Models\Employee;
use App\Models\BoardMember;
use App\Models\FuelRequest;
use App\Models\FuelTransaction;
use Illuminate\Http\Request;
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
            $employees = Employee::where('project_id', $selectedProjectId)
                ->whereHas('vehicleAssignments', function ($q) {
                    $q->whereNull('return_date')
                        ->whereHas('vehicle', function ($vq) {
                            $vq->where('fuel_type', 'diesel')
                                ->where('status', 'active');
                        });
                })
                ->with(['vehicleAssignments' => function ($q) {
                    $q->whereNull('return_date')->with('vehicle');
                }])
                ->get();

            $boardMembers = BoardMember::where('project_id', $selectedProjectId)
                ->whereHas('vehicleAssignments', function ($q) {
                    $q->whereNull('return_date')
                        ->whereHas('vehicle', function ($vq) {
                            $vq->where('fuel_type', 'diesel')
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
            $person = Employee::find($selectedEmployeeId) ?? BoardMember::find($selectedEmployeeId);
            if ($person) {
                $vehicles = $person->vehicleAssignments()
                    ->whereNull('return_date')
                    ->with('vehicle')
                    ->get()
                    ->pluck('vehicle')
                    ->filter(function ($vehicle) {
                        return $vehicle->fuel_type == 'diesel' && $vehicle->status == 'active';
                    });
            }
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

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        if ($vehicle->fuel_type != 'diesel') {
            return back()->withErrors(['vehicle_id' => 'هذه السيارة تعمل بالبنزين، لا يمكن صرف ديزل لها.']);
        }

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

        $employeeId = null;
        $boardMemberId = null;
        if (Employee::find($request->employee_id)) {
            $employeeId = $request->employee_id;
        } else {
            $boardMemberId = $request->employee_id;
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
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $requestedProjectId = $request->project_id;
        if ($requestedProjectId && !in_array((int) $requestedProjectId, array_map('intval', $projectIds))) {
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
        
        // جلب جميع السيارات التي صرفت ديزل (للفلتر)
        $allVehicles = Vehicle::whereHas('fuelRequests', function($q) {
            $q->where('fuel_type', 'diesel');
        })->orderBy('name')->get();
        
        // جلب السيارات المتاحة للفلتر حسب المشروع المحدد
        $vehicles = $allVehicles;
        if ($request->project_id) {
            $vehicles = Vehicle::whereHas('fuelRequests', function($q) use ($request) {
                $q->where('fuel_type', 'diesel')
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
}