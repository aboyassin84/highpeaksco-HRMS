<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Services\UnpaidLeaveAttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LeaveRequestController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return view('leave_requests', ['leaveRequests' => [], 'employees' => []]);
        }

        // ✅ استثناء الإجازات السنوية (type != 'annual')
        $leaveRequests = LeaveRequest::with('employee')
            ->whereHas('employee', function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds);
            })
            ->where('type', '!=', 'annual') // ✅ إزالة الإجازات السنوية
            ->get();

        $employees = Employee::whereIn('project_id', $projectIds)->get();

        return view('leave_requests', compact('leaveRequests', 'employees'));
    }

    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('leave_requests.index')
                ->with('error', 'غير مصرح لك بإنشاء طلب إجازة لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:sick,official,other,unpaid',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('leave_requests.index')
                ->with('error', 'غير مصرح لك بإنشاء طلب إجازة لهذا الموظف 🚫');
        }

        $unpaid = app(UnpaidLeaveAttendanceService::class);
        if ($request->type === 'unpaid') {
            $block = $unpaid->assertApplicable($employee, $request->start_date, $request->end_date);
            if ($block) {
                return redirect()->route('leave_requests.index')->with('error', $block);
            }
        }

        $leaveRequest = DB::transaction(function () use ($request, $unpaid) {
            $leaveRequest = LeaveRequest::create([
                'employee_id' => $request->employee_id,
                'type' => $request->type,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'reason' => $request->reason,
                'status' => 'approved',
                'deduction_percentage' => $request->type === 'unpaid' ? 100 : null,
            ]);

            if ($leaveRequest->type === 'unpaid') {
                $unpaid->sync($leaveRequest);
            }

            return $leaveRequest;
        });

        $days = Carbon::parse($request->start_date)->diffInDays(Carbon::parse($request->end_date), true) + 1;
        $message = $request->type === 'unpaid'
            ? 'تم تسجيل أجازة بدون مرتب لـ '.$days.' يوم، شاملة أيام الجمعة'
            : 'تم إضافة طلب الإجازة بنجاح';

        return redirect()->route('leave_requests.index')
            ->with('success', $message)
            ->with('pdf_view', route('leave_requests.view_pdf', $leaveRequest->id));
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('leave_requests.index')
                ->with('error', 'غير مصرح لك بتعديل طلبات الإجازة لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $employee = Employee::findOrFail($leaveRequest->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('leave_requests.index')
                ->with('error', 'غير مصرح لك بتعديل طلب إجازة هذا الموظف 🚫');
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:sick,official,other,unpaid',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:pending,approved,rejected',
            'reason' => 'nullable|string',
        ]);

        $newEmployee = Employee::findOrFail($request->employee_id);
        if (!in_array($newEmployee->project_id, $projectIds)) {
            return redirect()->route('leave_requests.index')
                ->with('error', 'غير مصرح لك باختيار هذا الموظف 🚫');
        }

        $unpaid = app(UnpaidLeaveAttendanceService::class);
        if ($request->type === 'unpaid' && $request->status === 'approved') {
            $block = $unpaid->assertApplicable(
                $newEmployee,
                $request->start_date,
                $request->end_date,
                $leaveRequest->id
            );
            if ($block) {
                return redirect()->route('leave_requests.index')->with('error', $block);
            }
        }

        DB::transaction(function () use ($request, $leaveRequest, $unpaid) {
            $unpaid->clear($leaveRequest);
            $leaveRequest->update([
                'employee_id' => $request->employee_id,
                'type' => $request->type,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => $request->status,
                'reason' => $request->reason,
                'deduction_percentage' => $request->type === 'unpaid' ? 100 : null,
            ]);
            $unpaid->sync($leaveRequest->fresh());
        });

        return redirect()->route('leave_requests.index')
            ->with('success', 'تم تعديل طلب الإجازة بنجاح')
            ->with('pdf_view', route('leave_requests.view_pdf', $leaveRequest->id));
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('leave_requests.index')
                ->with('error', 'غير مصرح لك بحذف طلبات الإجازة لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $employee = Employee::findOrFail($leaveRequest->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('leave_requests.index')
                ->with('error', 'غير مصرح لك بحذف طلب إجازة هذا الموظف 🚫');
        }

        DB::transaction(function () use ($leaveRequest) {
            app(UnpaidLeaveAttendanceService::class)->clear($leaveRequest);
            $leaveRequest->delete();
        });

        return redirect()->route('leave_requests.index')->with('success', 'تم حذف طلب الإجازة بنجاح');
    }

    public function viewPdf(LeaveRequest $leaveRequest)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('leave_requests.index')
                ->with('error', 'غير مصرح لك بعرض طلب الإجازة لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $employee = Employee::findOrFail($leaveRequest->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('leave_requests.index')
                ->with('error', 'غير مصرح لك بعرض طلب إجازة هذا الموظف 🚫');
        }

        $leaveRequest->load('employee');
        return view('leave_requests_view', compact('leaveRequest'));
    }
}