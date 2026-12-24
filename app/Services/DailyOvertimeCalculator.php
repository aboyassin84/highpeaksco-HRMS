<?php

namespace App\Services;

use App\Models\Employee;

class DailyOvertimeCalculator
{
    public function snapshot(Employee $employee): array
    {
        $employee->loadMissing('shift');

        $baseSalary = (float) ($employee->base_salary ?? 0);
        $dailyRate = $baseSalary / 30;
        $shiftHours = (float) ($employee->shift->hours ?? 0);
        $hourlyRate = $shiftHours > 0 ? $dailyRate / $shiftHours : null;

        return [
            'base_salary' => round($baseSalary, 2),
            'daily_rate' => round($dailyRate, 4),
            'shift_hours' => $shiftHours,
            'hourly_rate' => $hourlyRate !== null ? round($hourlyRate, 4) : null,
            'currency' => $employee->currency ?: 'LYD',
            'can_calculate' => $hourlyRate !== null && $hourlyRate > 0,
        ];
    }

    public function amount(?float $hours, float $multiplier, array $snapshot): ?float
    {
        if (!$snapshot['can_calculate'] || $hours === null) {
            return null;
        }

        return round($hours * $multiplier * (float) $snapshot['hourly_rate'], 2);
    }

    public function combinedAmount(float $regularHours, float $specialHours, float $multiplier, array $snapshot): ?float
    {
        if (!$snapshot['can_calculate']) {
            return null;
        }

        $regular = $this->amount($regularHours, 1.0, $snapshot) ?? 0;
        $special = $this->amount($specialHours, $multiplier > 0 ? $multiplier : 1.5, $snapshot) ?? 0;

        return round($regular + $special, 2);
    }
}
