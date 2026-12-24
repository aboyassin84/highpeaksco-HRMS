<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Models\FingerprintLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateFingerprintData extends Command
{
    protected $signature = 'fingerprint:generate';
    protected $description = 'Generate mock fingerprint data for testing';

    public function handle()
    {
        $employees = Employee::with('shift')->where('is_active', true)->get();
        $date = Carbon::today();

        foreach ($employees as $employee) {
            if (!$employee->shift) {
                $this->warn("الموظف {$employee->name} ليس لديه شيفت.");
                continue;
            }

            // التحقق من عدم وجود إجازة
            $hasLeave = $employee->leaveRequests()
                ->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->where('status', 'approved')
                ->exists();

            if ($hasLeave) {
                $this->warn("الموظف {$employee->name} في إجازة.");
                continue;
            }

            // توليد بيانات حضور (Check-in)
            $existingLog = FingerprintLog::where('employee_id', $employee->id)
                ->whereDate('timestamp', $date)
                ->where('action', 'check_in')
                ->exists();

            if (!$existingLog) {
                $checkIn = Carbon::parse($employee->shift->start_time)->addMinutes(rand(-30, 30)); // وقت عشوائي ±30 دقيقة
                FingerprintLog::create([
                    'employee_id' => $employee->id,
                    'timestamp' => $checkIn,
                    'action' => 'check_in',
                    'processed' => false,
                ]);
                $this->info("تم إنشاء سجل حضور وهمي للموظف {$employee->name}.");
            }

            // توليد بيانات انصراف (Check-out) إذا كان هناك حضور
            $hasCheckIn = FingerprintLog::where('employee_id', $employee->id)
                ->whereDate('timestamp', $date)
                ->where('action', 'check_in')
                ->exists();

            if ($hasCheckIn && !FingerprintLog::where('employee_id', $employee->id)
                ->whereDate('timestamp', $date)
                ->where('action', 'check_out')
                ->exists()) {
                $checkOut = Carbon::parse($employee->shift->end_time)->addMinutes(rand(-30, 60));
                FingerprintLog::create([
                    'employee_id' => $employee->id,
                    'timestamp' => $checkOut,
                    'action' => 'check_out',
                    'processed' => false,
                ]);
                $this->info("تم إنشاء سجل انصراف وهمي للموظف {$employee->name}.");
            }
        }

        $this->info('تم توليد بيانات البصمة الوهمية بنجاح.');
    }
}