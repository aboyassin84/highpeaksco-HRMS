<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PayrollService
{
    public function calculateDailyRate(float $baseSalary, string $month): float
    {
        $daysInMonth = Carbon::parse($month)->daysInMonth;
        return $baseSalary / $daysInMonth;
    }

    public function calculateAbsenceDays(Collection $attendances, array $holidays): int
    {
        $weeklyHoliday = Cache::remember('weekly_holiday', 3600, fn() => Setting::getWeeklyHoliday());
        return $attendances->where('status', 'absent')
            ->whereNotIn('date', $holidays)
            ->filter(fn($attendance) => !Carbon::parse($attendance->date)->is($weeklyHoliday))
            ->count();
    }

    public function calculateNetSalary($employee, int $absenceDays, float $penaltyAmount, float $bonusAmount, string $month): float
    {
        $baseSalary = $employee->base_salary;
        $dailyRate = $this->calculateDailyRate($baseSalary, $month);
        $absenceDeduction = Cache::remember('absence_deduction', 3600, fn() => Setting::getAbsenceDeduction());
        return $baseSalary - ($absenceDays * $dailyRate * $absenceDeduction) - $penaltyAmount + $bonusAmount;
    }
}