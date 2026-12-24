<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeePenalty;
use App\Models\LeaveRequest;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class UnpaidLeaveAttendanceService
{
    public function marker(int $leaveId): string
    {
        return 'طلب #'.$leaveId;
    }

    public function assertApplicable(Employee $employee, string $start, string $end, ?int $exceptLeaveId = null): ?string
    {
        $startDate = Carbon::parse($start)->startOfDay();
        $endDate = Carbon::parse($end)->startOfDay();

        if ($endDate->lt($startDate)) {
            return 'تاريخ النهاية قبل تاريخ البداية';
        }

        $days = $startDate->diffInDays($endDate, true) + 1;
        if ($days > 366) {
            return 'مدة الإجازة أطول من سنة. قسّم الطلب.';
        }

        if ($employee->hire_date && $startDate->lt(Carbon::parse($employee->hire_date)->startOfDay())) {
            return 'تاريخ البداية قبل تاريخ تعيين الموظف';
        }

        $locks = app(OperationalMonthLockService::class);
        $month = $startDate->copy()->startOfMonth();
        $lastMonth = $endDate->copy()->startOfMonth();
        while ($month->lte($lastMonth)) {
            if ($locks->isLocked($employee->project_id, $month)) {
                return 'شهر '.$month->format('Y-m').' مقفول لهذا المشروع';
            }
            $month->addMonth();
        }

        $overlap = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->when($exceptLeaveId, fn ($q) => $q->where('id', '!=', $exceptLeaveId))
            ->where('start_date', '<=', $endDate->toDateString())
            ->where('end_date', '>=', $startDate->toDateString())
            ->exists();

        if ($overlap) {
            return 'يوجد إجازة معتمدة متداخلة في نفس الفترة';
        }

        $marker = $exceptLeaveId ? $this->marker($exceptLeaveId) : null;
        $rows = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderBy('date')
            ->get();

        $byDate = $rows->groupBy(fn ($row) => Carbon::parse($row->date)->toDateString());
        foreach ($byDate as $date => $dayRows) {
            if ($dayRows->count() > 1) {
                return 'يوجد أكثر من سجل حضور في '.$date;
            }
            $row = $dayRows->first();
            if ($row->status === 'absent') {
                continue;
            }
            if ($marker && str_contains((string) $row->notes, $marker)) {
                continue;
            }
            return 'يوجد حضور مسجّل في '.$date.' ولا يمكن تحويله إلى أجازة بدون مرتب';
        }

        return null;
    }

    public function clear(LeaveRequest $leave): void
    {
        $marker = $this->marker($leave->id);
        $attendances = Attendance::where('employee_id', $leave->employee_id)
            ->where('notes', 'like', '%'.$marker.'%')
            ->get();

        foreach ($attendances as $attendance) {
            EmployeePenalty::where('attendance_id', $attendance->id)->delete();
            $attendance->delete();
        }

        EmployeePenalty::where('employee_id', $leave->employee_id)
            ->where('notes', 'like', '%'.$marker.'%')
            ->delete();
    }

    public function sync(LeaveRequest $leave): void
    {
        $this->clear($leave);
        $leave->refresh();

        if ($leave->type !== 'unpaid' || $leave->status !== 'approved') {
            return;
        }

        $this->materialize($leave);
    }

    public function materialize(LeaveRequest $leave): void
    {
        $employee = Employee::findOrFail($leave->employee_id);
        $salary = $employee->base_salary > 0 ? (float) $employee->base_salary : 3000;
        $dailyRate = $salary / 30;
        $deduction = Setting::getUnpaidLeaveDeduction() / 100;
        $multiplierValue = Setting::where('key', 'penalty_multiplier')->value('value');
        $multiplier = $multiplierValue !== null ? (float) $multiplierValue : 1.0;
        $amount = round($dailyRate * $deduction * $multiplier, 2);
        $marker = $this->marker($leave->id);
        $note = 'أجازة بدون مرتب · '.$marker;

        $cursor = Carbon::parse($leave->start_date)->startOfDay();
        $end = Carbon::parse($leave->end_date)->startOfDay();

        while ($cursor->lte($end)) {
            $date = $cursor->toDateString();
            $existing = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->get();

            if ($existing->count() > 1) {
                throw new \RuntimeException('يوجد أكثر من سجل حضور في '.$date);
            }

            $row = $existing->first();
            if ($row && $row->status !== 'absent' && !str_contains((string) $row->notes, $marker)) {
                throw new \RuntimeException('يوجد حضور مسجّل في '.$date);
            }

            if ($row) {
                EmployeePenalty::where('attendance_id', $row->id)->delete();
                $row->update([
                    'status' => 'unpaid_leave',
                    'check_in' => null,
                    'check_out' => null,
                    'late_minutes' => 0,
                    'absence_minutes' => 0,
                    'overtime_minutes' => 0,
                    'notes' => $note,
                    'updated_by' => Auth::id(),
                ]);
                $attendance = $row;
            } else {
                $attendance = Attendance::create([
                    'employee_id' => $employee->id,
                    'date' => $date,
                    'check_in' => null,
                    'check_out' => null,
                    'status' => 'unpaid_leave',
                    'late_minutes' => 0,
                    'absence_minutes' => 0,
                    'overtime_minutes' => 0,
                    'notes' => $note,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
            }

            if ($amount > 0) {
                EmployeePenalty::create([
                    'employee_id' => $employee->id,
                    'penalty_id' => null,
                    'attendance_id' => $attendance->id,
                    'amount' => $amount,
                    'applied_date' => $date,
                    'notes' => $note,
                ]);
            }

            $cursor->addDay();
        }
    }
}
