<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\DeviceAssignment;
use App\Models\SimCard;
use App\Models\VehicleAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustodyController extends Controller
{
    public function index(Request $request)
    {
        // ✅ جلب المشاريع المسموح بها للمستخدم الحالي
        $user = auth()->user();
        $allowedProjectIds = $user->projects()->pluck('project_id')->toArray();
        
        $custodyType = $request->get('type', 'all');
        $projectId = $request->get('project_id', '');
        $search = $request->get('search', '');
        
        // ✅ التأكد من أن المشروع المحدد مسموح للمستخدم
        if ($projectId && $projectId != '' && $projectId !== 'null') {
            if (!in_array($projectId, $allowedProjectIds)) {
                $projectId = ''; // تجاهل المشروع غير المسموح
            }
        }
        
        // بناء الاستعلام - ✅ فلترة حسب المشاريع المسموحة
        $query = Employee::with(['department', 'project'])
            ->whereIn('project_id', $allowedProjectIds);
        
        // فلترة حسب المشروع
        if ($projectId && $projectId != '' && $projectId !== 'null') {
            $query->where('project_id', $projectId);
        }
        
        // فلترة حسب البحث
        if ($search && $search != '') {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
        
        // جلب جميع الموظفين
        $allEmployees = $query->get();
        
        // فلترة حسب نوع العهدة
        $filteredEmployees = collect();
        
        foreach ($allEmployees as $employee) {
            $hasCustody = false;
            
            switch ($custodyType) {
                case 'devices':
                    $hasCustody = DeviceAssignment::where('employee_id', $employee->id)
                        ->whereNull('return_date')
                        ->exists();
                    break;
                case 'sim_cards':
                    $hasCustody = SimCard::where(function($q) use ($employee) {
                            $q->where('employee_id', $employee->id)
                              ->orWhere('board_member_id', $employee->id);
                        })
                        ->whereNotNull('assignment_date')
                        ->whereNull('return_date')
                        ->exists();
                    break;
                case 'cars':
                    $hasCustody = VehicleAssignment::where('employee_id', $employee->id)
                        ->whereNull('return_date')
                        ->exists();
                    break;
                case 'census_cards':
                    $hasCustody = !is_null($employee->census_card_issue_date);
                    break;
                case 'all':
                    $hasCustody = (
                        DeviceAssignment::where('employee_id', $employee->id)->whereNull('return_date')->exists() ||
                        SimCard::where(function($q) use ($employee) {
                            $q->where('employee_id', $employee->id)
                              ->orWhere('board_member_id', $employee->id);
                        })->whereNotNull('assignment_date')->whereNull('return_date')->exists() ||
                        VehicleAssignment::where('employee_id', $employee->id)->whereNull('return_date')->exists() ||
                        !is_null($employee->census_card_issue_date)
                    );
                    break;
            }
            
            if ($hasCustody) {
                $filteredEmployees->push($employee);
            }
        }
        
        // Pagination
        $page = $request->get('page', 1);
        $perPage = 12;
        $offset = ($page - 1) * $perPage;
        $currentPageEmployees = $filteredEmployees->slice($offset, $perPage);
        
        $employees = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageEmployees,
            $filteredEmployees->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        
        // ✅ إحصائيات العهد (مع فلترة المشاريع المسموحة)
        $stats = $this->getCustodyStats($projectId, $allowedProjectIds);
        $allCustodyCount = $stats['devices'] + $stats['sim_cards'] + $stats['cars'] + $stats['census_cards'];
        
        // ✅ المشاريع المسموح بها فقط في القائمة المنسدلة
        $projects = Project::whereIn('id', $allowedProjectIds)->orderBy('name')->get();
        
        return view('custody.index', compact('employees', 'stats', 'projects', 'allCustodyCount', 'custodyType', 'projectId', 'search'));
    }
    
    private function getCustodyStats($projectId = null, $allowedProjectIds = null)
    {
        $employeeQuery = Employee::query();
        
        // ✅ فلترة حسب المشاريع المسموح بها
        if ($allowedProjectIds) {
            $employeeQuery->whereIn('project_id', $allowedProjectIds);
        }
        
        if ($projectId && $projectId != '' && $projectId !== 'null') {
            $employeeQuery->where('project_id', $projectId);
        }
        
        $employeeIds = $employeeQuery->pluck('id')->toArray();
        
        if (empty($employeeIds)) {
            return ['devices' => 0, 'sim_cards' => 0, 'cars' => 0, 'census_cards' => 0];
        }
        
        return [
            'devices' => DeviceAssignment::whereIn('employee_id', $employeeIds)->whereNull('return_date')->count(),
            'sim_cards' => SimCard::where(function($q) use ($employeeIds) {
                $q->whereIn('employee_id', $employeeIds)->orWhereIn('board_member_id', $employeeIds);
            })->whereNotNull('assignment_date')->whereNull('return_date')->count(),
            'cars' => VehicleAssignment::whereIn('employee_id', $employeeIds)->whereNull('return_date')->count(),
            'census_cards' => Employee::whereIn('id', $employeeIds)->whereNotNull('census_card_issue_date')->count(),
        ];
    }
    
    public function getEmployeeCustody($id)
    {
        $employee = Employee::with(['department', 'project'])->findOrFail($id);
        
        // ✅ التحقق من أن الموظف ينتمي لمشروع مسموح للمستخدم
        $allowedProjectIds = auth()->user()->projects()->pluck('project_id')->toArray();
        if (!in_array($employee->project_id, $allowedProjectIds)) {
            abort(403, 'غير مصرح لك بعهد هذا الموظف');
        }
        
        $devices = DeviceAssignment::where('employee_id', $id)
            ->whereNull('return_date')
            ->with('device')
            ->get();
        
        $simCards = SimCard::where(function($q) use ($id) {
                $q->where('employee_id', $id)->orWhere('board_member_id', $id);
            })
            ->whereNotNull('assignment_date')
            ->whereNull('return_date')
            ->get();
        
        $vehicles = VehicleAssignment::where('employee_id', $id)
            ->whereNull('return_date')
            ->with('vehicle')
            ->get();
        
        $censusCard = null;
        if ($employee->census_card_issue_date) {
            $censusCard = [
                'issue_date' => $employee->census_card_issue_date,
                'number' => $employee->census_card_number,
            ];
        }
        
        return response()->json([
            'success' => true,
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'department' => $employee->department->name ?? 'لا يوجد',
                'project' => $employee->project->name ?? 'لا يوجد',
                'email' => $employee->email,
                'phone' => $employee->phone,
            ],
            'devices' => $devices->map(function($d) {
                return [
                    'name' => $d->device->name ?? 'غير معروف',
                    'type' => $d->device->type ?? '-',
                    'brand' => $d->device->brand ?? '-',
                    'serial' => $d->device->serial_number ?? '-',
                    'assigned_date' => $d->assigned_date,
                ];
            }),
            'sim_cards' => $simCards->map(function($s) {
                return [
                    'number' => $s->number,
                    'company' => $s->company,
                    'phone_number' => $s->phone_number,
                    'assignment_date' => $s->assignment_date,
                ];
            }),
            'vehicles' => $vehicles->map(function($v) {
                return [
                    'name' => $v->vehicle->name ?? 'غير معروف',
                    'plate_number' => $v->vehicle->plate_number ?? '-',
                    'model' => $v->vehicle->model ?? '-',
                    'assigned_date' => $v->assigned_date,
                ];
            }),
            'census_card' => $censusCard,
        ]);
    }
    
    public function filterByType(Request $request)
    {
        // ✅ المشاريع المسموح بها
        $allowedProjectIds = auth()->user()->projects()->pluck('project_id')->toArray();
        
        $custodyType = $request->get('type', 'all');
        $projectId = $request->get('project_id', '');
        $search = $request->get('search', '');
        $page = $request->get('page', 1);
        
        // ✅ التأكد من أن المشروع المحدد مسموح
        if ($projectId && $projectId != '' && $projectId !== 'null') {
            if (!in_array($projectId, $allowedProjectIds)) {
                $projectId = '';
            }
        }
        
        $query = Employee::with(['department', 'project'])
            ->whereIn('project_id', $allowedProjectIds);
        
        if ($projectId && $projectId != '' && $projectId !== 'null') {
            $query->where('project_id', $projectId);
        }
        
        if ($search && $search != '') {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
        
        $allEmployees = $query->get();
        $filteredEmployees = collect();
        
        foreach ($allEmployees as $employee) {
            $hasCustody = false;
            
            switch ($custodyType) {
                case 'devices':
                    $hasCustody = DeviceAssignment::where('employee_id', $employee->id)->whereNull('return_date')->exists();
                    break;
                case 'sim_cards':
                    $hasCustody = SimCard::where(function($q) use ($employee) {
                        $q->where('employee_id', $employee->id)->orWhere('board_member_id', $employee->id);
                    })->whereNotNull('assignment_date')->whereNull('return_date')->exists();
                    break;
                case 'cars':
                    $hasCustody = VehicleAssignment::where('employee_id', $employee->id)->whereNull('return_date')->exists();
                    break;
                case 'census_cards':
                    $hasCustody = !is_null($employee->census_card_issue_date);
                    break;
                case 'all':
                    $hasCustody = (
                        DeviceAssignment::where('employee_id', $employee->id)->whereNull('return_date')->exists() ||
                        SimCard::where(function($q) use ($employee) {
                            $q->where('employee_id', $employee->id)->orWhere('board_member_id', $employee->id);
                        })->whereNotNull('assignment_date')->whereNull('return_date')->exists() ||
                        VehicleAssignment::where('employee_id', $employee->id)->whereNull('return_date')->exists() ||
                        !is_null($employee->census_card_issue_date)
                    );
                    break;
            }
            
            if ($hasCustody) {
                $filteredEmployees->push($employee);
            }
        }
        
        $perPage = 12;
        $offset = ($page - 1) * $perPage;
        $currentPageEmployees = $filteredEmployees->slice($offset, $perPage);
        
        // تمرير معاملات الطلب الحالية
        $queryParams = $request->query();
        $employees = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageEmployees,
            $filteredEmployees->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $queryParams]
        );
        
        // ✅ إعادة الـ View مع التصيير الكامل
        $html = view('custody.employees_grid', compact('employees'))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'has_more' => $employees->hasMorePages(),
            'current_page' => $employees->currentPage(),
            'total' => $employees->total()
        ]);
    }
    
    public function getProjectStats(Request $request)
    {
        $projectId = $request->get('project_id');
        $allowedProjectIds = auth()->user()->projects()->pluck('project_id')->toArray();
        
        // ✅ التحقق من أن المشروع مسموح
        if ($projectId && !in_array($projectId, $allowedProjectIds)) {
            return response()->json([
                'success' => true,
                'stats' => ['devices' => 0, 'sim_cards' => 0, 'cars' => 0, 'census_cards' => 0]
            ]);
        }
        
        $stats = $this->getCustodyStats($projectId, $allowedProjectIds);
        
        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }
}