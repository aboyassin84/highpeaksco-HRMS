<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\AbsencePass;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Validator;

class AbsencePassController extends Controller
{
    public function index()
    {
        // ✅ جلب جميع المشاريع
          /** @var User $user */
        $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];
    
    // ✅ جلب المشاريع اللي للمستخدم بس
    $projects = Project::whereIn('id', $projectIds)
        ->where('is_active', true)
        ->get();
        
        $currentYear = now()->year;

        $absenceTypes = [
            'sick' => 'إجازة مرضية',
            'vacation' => 'إجازة سنوية',
            'emergency' => 'ظرف طارئ',
            'personal' => 'أمر شخصي',
            'other' => 'أخرى'
        ];

        // إحصائيات سريعة لهذا العام
        $passesThisYear = AbsencePass::forYear($currentYear)->get();
        $stats = [
            'total' => $passesThisYear->count(),
            'approved' => $passesThisYear->where('status', 'approved')->count(),
            'rejected' => $passesThisYear->where('status', 'rejected')->count(),
            'pending' => $passesThisYear->where('status', 'pending')->count(),
        ];

        // ✅ إضافة المتغير المفقود
        $pendingCount = $stats['pending'];

        return view('absence_passes.index', compact(
            'projects', // ✅ إضافة المشاريع
            'absenceTypes',
            'stats',
            'pendingCount'
        ));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:projects,id',
            'employee_id' => 'required|exists:employees,id',
            'manager_name' => 'required|string|max:255',
            'absence_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        AbsencePass::create([
            'project_id' => $request->project_id,
            'employee_id' => $request->employee_id,
            'manager_name' => $request->manager_name,
            'absence_type' => $request->absence_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'notes' => $request->notes ?? '',
            'status' => 'pending',
        ]);

        return back()->with('success', 'تم تقديم طلب الإجازة بنجاح ✅');
    }

    public function getEmployeesByProject(Request $request)
    {
        $employees = Employee::where('project_id', $request->project_id)
            ->select('id', 'name')
            ->get();

        return response()->json($employees);
    }

    public function reportPage()
    {
        $currentYear = now()->year;

        // جلب الموظفين الذين لديهم طلبات إجازة في العام الحالي
        $employeesWithPasses = AbsencePass::forYear($currentYear)
            ->select('employee_id')
            ->distinct()
            ->with('employee')
            ->get()
            ->pluck('employee.name', 'employee_id')
            ->filter();

        // جلب عدد الطلبات المعلقة لهذا العام
        $pendingCount = AbsencePass::forYear($currentYear)
            ->where('status', 'pending')
            ->count();

        return view('absence_passes.report', compact('currentYear', 'employeesWithPasses', 'pendingCount'));
    }

    public function getReportData(Request $request)
{
    $year = $request->year ?? now()->year;
    $employeeId = $request->employee_id;

    $query = AbsencePass::forYear($year)
        ->with(['employee'])
        ->orderBy('created_at', 'desc');

    if ($employeeId) {
        $query->where('employee_id', $employeeId);
    }

    $passes = $query->get()->map(function ($pass) {
        $statusBadge = match($pass->status) {
            'approved' => '✅ معتمدة',
            'rejected' => '❌ مرفوضة',
            default => '⏳ قيد الانتظار'
        };

        $statusClass = match($pass->status) {
            'approved' => 'badge-approved',
            'rejected' => 'badge-rejected',
            default => 'badge-pending'
        };

        return [
            'id' => $pass->id,
            'date' => $pass->created_at->format('Y-m-d'),
            'employee' => [
                'name' => $pass->employee->name,
            ],
            'start_date' => $pass->start_date->format('Y-m-d'), // ✅ إضافة start_date
            'end_date' => $pass->end_date->format('Y-m-d'),     // ✅ إضافة end_date
            'period' => $pass->start_date->format('Y-m-d') . ' إلى ' . $pass->end_date->format('Y-m-d'),
            'days_count' => $pass->days_count,
            'absence_type' => $pass->absence_type,
            'reason' => $pass->reason,
            'status' => $pass->status,
            'status_badge' => $statusBadge,
            'status_class' => $statusClass,
            'manager_name' => $pass->manager_name,
            'rejection_reason' => $pass->rejection_reason,
        ];
    });

    $total = $passes->count();
    $approved = $passes->where('status', 'approved')->count();
    $rejected = $passes->where('status', 'rejected')->count();
    $pending = $passes->where('status', 'pending')->count();

    return response()->json([
        'passes' => $passes,
        'stats' => compact('total', 'approved', 'rejected', 'pending'),
    ]);
}

    public function updateStatus(Request $request, $id)
    {
        $absencePass = AbsencePass::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:status,rejected|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $updateData = ['status' => $request->status];

        if ($request->status == 'approved') {
            $updateData['approved_at'] = now();
            $updateData['rejected_at'] = null;
            $updateData['rejection_reason'] = null;
        } else {
            $updateData['rejected_at'] = now();
            $updateData['approved_at'] = null;
            $updateData['rejection_reason'] = $request->rejection_reason;
        }

        $absencePass->update($updateData);

        return response()->json(['success' => true]);
    }

    public function employeeStats($employeeId)
    {
        $currentYear = now()->year;

        $stats = AbsencePass::where('employee_id', $employeeId)
            ->forYear($currentYear)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return response()->json([
            'approved' => $stats['approved'] ?? 0,
            'rejected' => $stats['rejected'] ?? 0,
            'pending' => $stats['pending'] ?? 0,
            'total' => array_sum($stats)
        ]);
    }
}