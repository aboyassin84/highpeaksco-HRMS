<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeavePass;
use App\Models\Shift;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LeavePassController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $projects = Project::whereIn('id', $projectIds)
            ->where('is_active', true)
            ->get();

        $managers = User::where('role', '!=', 'employee')->get();
        $currentMonth = now()->format('Y-m');

        $leaveTypes = [
            'mission' => 'مهمة عمل',
            'early_departure' => 'انصراف مبكر',
            'emergency' => 'ظرف طارئ',
            'personal' => 'شخصي',
        ];

        $passesThisMonth = LeavePass::forMonth($currentMonth)->get();
        $stats = [
            'total' => $passesThisMonth->count(),
            'committed' => $passesThisMonth->where('is_committed', true)->count(),
            'not_committed' => $passesThisMonth->where('is_committed', false)->count(),
        ];

        return view('leave_passes.index', compact(
            'projects',
            'managers',
            'leaveTypes',
            'stats'
        ));
    }

    /**
     * إنشاء أذونات لعدة موظفين في طلب واحد.
     * يقبل: employee_ids (مصفوفة) أو employee_id (مفرد) للتوافق.
     */
    public function store(Request $request)
    {
        // توحيد المدخلات: نقبل employee_ids أو employee_id
        $employeeIds = $request->input('employee_ids', []);
        if (empty($employeeIds) && $request->filled('employee_id')) {
            $employeeIds = [$request->input('employee_id')];
        }

        $validator = Validator::make(
            array_merge($request->all(), ['employee_ids' => $employeeIds]),
            [
                'project_id'    => 'required|exists:projects,id',
                'employee_ids'  => 'required|array|min:1',
                'employee_ids.*'=> 'required|exists:employees,id',
                'manager_name'  => 'required|string|max:255',
                'leave_type'    => 'required|string',
                'start_time'    => 'required|date_format:H:i',
                'end_time'      => 'required|date_format:H:i|after:start_time',
                'reason'        => 'required|string|max:500',
            ],
            [
                'employee_ids.required' => 'يجب اختيار موظف واحد على الأقل.',
                'employee_ids.min'      => 'يجب اختيار موظف واحد على الأقل.',
            ]
        );

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $requestStart = Carbon::createFromFormat('H:i', $request->start_time);
        $requestEnd   = Carbon::createFromFormat('H:i', $request->end_time);

        // جلب الموظفين مع الشيفت
        $employees = Employee::with('shift')
            ->whereIn('id', $employeeIds)
            ->get()
            ->keyBy('id');

        // التحقق من كل موظف قبل الحفظ (كل شيء أو لا شيء)
        $errors = [];
        foreach ($employeeIds as $empId) {
            $employee = $employees->get($empId);
            if (!$employee) {
                $errors[] = "الموظف رقم {$empId} غير موجود.";
                continue;
            }
            $shift = $employee->shift;
            if (!$shift) {
                $errors[] = "الموظف ({$employee->name}) ليس له شيفت محدد. لا يمكن إصدار إذن.";
                continue;
            }
            $shiftStart = Carbon::parse($shift->start_time);
            $shiftEnd   = Carbon::parse($shift->end_time);
            if ($requestStart->lt($shiftStart) || $requestEnd->gt($shiftEnd)) {
                $errors[] = "الموظف ({$employee->name}): وقت الأذن يجب أن يكون ضمن شيفته ({$shift->start_time} - {$shift->end_time}).";
            }
        }

        if (!empty($errors)) {
            return back()->withErrors(['employees' => implode(' | ', $errors)])->withInput();
        }

        // إنشاء الأذونات في معاملة واحدة
        DB::transaction(function () use ($request, $employeeIds, $employees) {
            foreach ($employeeIds as $empId) {
                $employee = $employees->get($empId);
                $shift = $employee->shift;

                LeavePass::create([
                    'project_id'   => $request->project_id,
                    'employee_id'  => $empId,
                    'shift_id'     => $shift->id,
                    'manager_name' => $request->manager_name,
                    'leave_type'   => $request->leave_type,
                    'start_time'   => $request->start_time,
                    'end_time'     => $request->end_time,
                    'reason'       => $request->reason,
                    'notes'        => $request->notes ?? '',
                    'created_by'   => Auth::id(),
                ]);
            }
        });

        $count = count($employeeIds);
        return back()->with('success', "تم إصدار {$count} إذن انصراف بنجاح ✅");
    }

    /**
     * جلب الموظفين حسب المشروع — بدون عدّاد الأذونات (أُلغي حد الـ 3).
     */
    public function getEmployeesByProject(Request $request)
    {
        $employees = Employee::where('project_id', $request->project_id)
            ->with('shift')
            ->select('id', 'name')
            ->get()
            ->map(function ($emp) {
                $emp->shift = $emp->shift ? [
                    'start_time' => $emp->shift->start_time,
                    'end_time'   => $emp->shift->end_time,
                ] : null;

                // لم يعد هناك حد أقصى — نُبقي الحقل للتوافق فقط
                $emp->passes_count = 0;
                $emp->display_name = $emp->name;

                return $emp;
            });

        return response()->json($employees);
    }

    /**
     * لم يعد هناك حد أقصى — نُبقي الـ endpoint للتوافق، ويعيد دائماً warning=false.
     */
    public function checkEmployeePasses(Request $request)
    {
        return response()->json([
            'count'   => 0,
            'warning' => false,
            'message' => null,
        ]);
    }

    public function reportPage()
    {
        /** @var User $user */
        $user = Auth::user();
        $currentMonth = now()->format('Y-m');

        $query = LeavePass::forMonth($currentMonth);

        if (!in_array($user->role, ['admin', 'purchase_manager'])) {
            $query->where('created_by', $user->id);
        }

        $employeesWithPasses = $query
            ->select('employee_id')
            ->distinct()
            ->with('employee')
            ->get()
            ->pluck('employee.name', 'employee_id')
            ->filter();

        $pendingCount = $query->whereNull('is_committed')->count();

        return view('leave_passes.report', compact('currentMonth', 'employeesWithPasses', 'pendingCount'));
    }

    public function getReportData(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $month = $request->month ?? now()->format('Y-m');
        $employeeId = $request->employee_id;

        $query = LeavePass::forMonth($month)
            ->with(['employee', 'manager', 'shift'])
            ->orderBy('created_at', 'desc');

        if (!in_array($user->role, ['admin', 'purchase_manager'])) {
            $query->where('created_by', $user->id);
        }

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        $passes = $query->get()->map(function ($pass) {
            $now = now();
            $shiftEnd = $pass->shift ? Carbon::parse($pass->shift->end_time) : null;

            if ($pass->is_committed !== null) {
                $pass->commitment_status = $pass->is_committed ? '✅ ملتزم' : '❌ غير ملتزم';
            } else {
                if ($pass->actual_return_time) {
                    $expected = Carbon::parse($pass->end_time);
                    $actual = Carbon::parse($pass->actual_return_time);
                    $isCommitted = $actual->lte($expected);
                    $pass->commitment_status = $isCommitted ? '✅ ملتزم' : '❌ غير ملتزم';
                } else {
                    if ($shiftEnd && $now->gt($shiftEnd)) {
                        $pass->commitment_status = '🚨 لم يعد!';
                    } else {
                        $pass->commitment_status = '⏳ قيد التنفيذ';
                    }
                }
            }

            return [
                'id' => $pass->id,
                'date' => Carbon::parse($pass->created_at)->format('Y-m-d'),
                'employee' => [
                    'name' => $pass->employee->name,
                ],
                'start_time' => $pass->start_time->format('H:i'),
                'end_time' => $pass->end_time->format('H:i'),
                'duration' => $pass->duration,
                'leave_type' => $pass->leave_type,
                'reason' => $pass->reason,
                'commitment_status' => $pass->commitment_status,
                'is_committed' => $pass->is_committed,
                'manager_name' => $pass->manager_name,
                'shift_end' => $pass->shift->end_time ?? null,
            ];
        });

        $total = $passes->count();
        $committed = $passes->where('is_committed', true)->count();
        $notCommitted = $passes->where('is_committed', false)->count();
        $pending = $passes->whereNull('is_committed')->count();

        return response()->json([
            'passes' => $passes,
            'stats' => compact('total', 'committed', 'notCommitted', 'pending'),
        ]);
    }

    public function updateCommitment(Request $request, $id)
    {
        $leavePass = LeavePass::findOrFail($id);

        $leavePass->update([
            'actual_return_time' => now()->format('H:i'),
            'is_committed' => $request->is_committed == '1',
        ]);

        return response()->json(['success' => true]);
    }
}