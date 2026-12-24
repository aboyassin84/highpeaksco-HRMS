<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\FingerprintLog;
use App\Models\Employee;
use App\Http\Controllers\AttendanceController;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessFingerprintLogs extends Command
{
    protected $signature = 'fingerprint:process';
    protected $description = 'Process fingerprint logs and create attendance records';

    public function handle()
    {
        $logs = FingerprintLog::where('processed', false)->get();

        if ($logs->isEmpty()) {
            $this->info('لا توجد سجلات بصمة للمعالجة.');
            return;
        }

        $attendanceController = new AttendanceController();

        foreach ($logs as $log) {
            $employee = Employee::with('shift')->find($log->employee_id);
            if (!$employee || !$employee->shift) {
                $this->warn("الموظف {$log->employee_id} ليس لديه شيفت أو غير موجود.");
                $log->update(['processed' => true]);
                continue;
            }

            $date = Carbon::parse($log->timestamp)->toDateString();
            $time = Carbon::parse($log->timestamp)->format('H:i');

            // اختبار مباشر
            Log::info('Testing calculateAttendanceMetrics', [
                'employee_id' => $log->employee_id,
                'time' => $time,
                'shift_start' => $employee->shift->start_time,
                'shift_end' => $employee->shift->end_time,
            ]);
            $testMetrics = $attendanceController->calculateAttendanceMetrics(
                $time,
                null,
                $employee->shift->start_time,
                $employee->shift->end_time
            );
            Log::info('Test Metrics Result', $testMetrics);

            $attendance = Attendance::where('employee_id', $log->employee_id)
                ->whereDate('date', $date)
                ->first();

            try {
                if ($log->action === 'check_in') {
                    if ($attendance && $attendance->check_in) {
                        $this->warn("سجل حضور موجود بالفعل للموظف {$employee->name} في {$date}.");
                        $log->update(['processed' => true]);
                        continue;
                    }

                    $metrics = $attendanceController->calculateAttendanceMetrics(
                        $time,
                        null,
                        $employee->shift->start_time,
                        $employee->shift->end_time
                    );

                    if (!$attendance) {
                        $attendance = Attendance::create([
                            'employee_id' => $log->employee_id,
                            'date' => $date,
                            'check_in' => $time,
                            'status' => $metrics['status'],
                            'late_minutes' => $metrics['late_minutes'],
                            'absence_minutes' => 0,
                            'overtime_minutes' => 0,
                            'notes' => 'تسجيل حضور عبر البصمة',
                        ]);
                    } else {
                        $attendance->update([
                            'check_in' => $time,
                            'status' => $metrics['status'],
                            'late_minutes' => $metrics['late_minutes'],
                        ]);
                    }
                } elseif ($log->action === 'check_out') {
                    if (!$attendance) {
                        $this->warn("لا يوجد سجل حضور للموظف {$employee->name} في {$date}.");
                        $log->update(['processed' => true]);
                        continue;
                    }
                    if ($attendance->check_out) {
                        $this->warn("سجل انصراف موجود بالفعل للموظف {$employee->name} في {$date}.");
                        $log->update(['processed' => true]);
                        continue;
                    }

                    $metrics = $attendanceController->calculateAttendanceMetrics(
                        $attendance->check_in,
                        $time,
                        $employee->shift->start_time,
                        $employee->shift->end_time
                    );

                    $attendance->update([
                        'check_out' => $time,
                        'status' => $metrics['status'],
                        'absence_minutes' => $metrics['absence_minutes'],
                        'overtime_minutes' => $metrics['overtime_minutes'],
                        'notes' => $attendance->notes . ' | تسجيل انصراف عبر البصمة',
                    ]);
                }

                $attendanceController->applyBonusesAndPenalties(
                    $attendance,
                    $employee,
                    $employee->shift,
                    Carbon::parse($date)
                );

                $penalties = \App\Models\EmployeePenalty::where('attendance_id', $attendance->id)->get();
                Log::info('تم تطبيق المكافآت والجزاءات', [
                    'attendance_id' => $attendance->id,
                    'employee_id' => $employee->id,
                    'date' => $date,
                    'status' => $attendance->status,
                    'late_minutes' => $attendance->late_minutes,
                    'penalties_applied' => $penalties->toArray(),
                ]);

                $log->update(['processed' => true]);
                $this->info("تم معالجة سجل {$log->action} للموظف {$employee->name} في {$date}.");
            } catch (\Exception $e) {
                Log::error("خطأ أثناء معالجة سجل البصمة: {$e->getMessage()}", [
                    'log_id' => $log->id,
                    'employee_id' => $log->employee_id,
                    'date' => $date,
                ]);
                $log->update(['processed' => true]);
            }
        }

        $this->info('تم معالجة جميع سجلات البصمة بنجاح.');
    }
}