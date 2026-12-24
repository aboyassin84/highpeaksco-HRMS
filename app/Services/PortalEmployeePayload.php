<?php

namespace App\Services;

use App\Models\Employee;
use App\Support\MealAllowanceAmounts;
use Carbon\Carbon;

class PortalEmployeePayload
{
    public static function employee(Employee $employee): array
    {
        $employee->loadMissing(['project:id,name', 'department:id,name']);

        return [
            'id' => (int) $employee->id,
            'name' => (string) $employee->name,
            'job_number' => $employee->job_number,
            'job_title' => $employee->job_title,
            'is_active' => (bool) $employee->is_active,
            'project_id' => $employee->project_id ? (int) $employee->project_id : null,
            'project_name' => $employee->project->name ?? null,
            'department_name' => $employee->department->name ?? null,
            'photo' => $employee->photo,
            'base_salary' => round((float) $employee->base_salary, 2),
            'currency' => $employee->currency ?: 'LYD',
            'hire_date' => optional($employee->hire_date)->format('Y-m-d'),
        ];
    }

    public static function fromSnapshot($snapshot, object $approval): array
    {
        $snapshotData = is_array($snapshot->snapshot_data) ? $snapshot->snapshot_data : [];
        $meal = MealAllowanceAmounts::fromRow($snapshot);
        $scope = $approval->scope ?? 'full';
        $batchNo = (int) ($approval->batch_no ?? 0);

        $payload = [
            'source' => 'approved',
            'status' => 'approved',
            'status_text' => ($scope === 'partial' && $batchNo > 0)
                ? 'معتمد (دفعة '.$batchNo.')'
                : 'معتمد',
            'approval_id' => (int) $approval->id,
            'approval_scope' => $scope ?: 'full',
            'batch_no' => $batchNo > 0 ? $batchNo : null,
            'month' => Carbon::parse($snapshot->month)->startOfMonth()->toDateString(),
            'employee_id' => (int) $snapshot->employee_id,
            'employee_name' => $snapshot->employee_name,
            'department_name' => $snapshot->department_name,
            'project_name' => $snapshot->project_name,
            'currency' => $snapshot->currency ?: 'LYD',
            'base_salary' => round((float) $snapshot->base_salary, 2),
            'original_base_salary' => round((float) $snapshot->original_base_salary, 2),
            'total_allowances' => round((float) $snapshot->total_allowances, 2),
            'total_penalties' => round((float) $snapshot->total_penalties, 2),
            'total_advances' => round((float) $snapshot->total_advances, 2),
            'total_bonuses' => round((float) $snapshot->total_bonuses, 2),
            'net_salary' => round((float) $snapshot->net_salary, 2),
            'net_salary_in_lyd' => round((float) $snapshot->net_salary_in_lyd, 2),
            'meal_allowance' => $meal['separate'] ? $meal['lyd'] : round((float) $snapshot->meal_allowance, 2),
            'meal_allowance_in_lyd' => $meal['lyd'],
            'meal_separate' => $meal['separate'],
            'meal_currency' => $meal['separate'] ? 'LYD' : ($snapshot->currency ?: 'LYD'),
            'meal_amount_per_day' => round((float) ($snapshot->meal_amount_per_day ?? 0), 2),
            'actual_attendance_days_for_meal' => (int) ($snapshot->actual_attendance_days_for_meal ?? 0),
            'attendance_days' => (int) ($snapshot->attendance_days ?? 0),
            'absence_days' => (int) ($snapshot->absence_days ?? 0),
            'insurance_deduction' => round((float) ($snapshotData['insurance_deduction'] ?? 0), 2),
            'insurance_type' => $snapshotData['insurance_type'] ?? null,
            'general_deductions' => round((float) ($snapshotData['general_deductions'] ?? 0), 2),
            'penalties_details' => self::list($snapshot->penalties_details ?? $snapshotData['penalties_details'] ?? []),
            'bonuses_details' => self::list($snapshot->bonuses_details ?? $snapshotData['bonuses_details'] ?? []),
            'allowances_details' => self::list($snapshot->allowances_details ?? $snapshotData['allowances_details'] ?? []),
            'advances_details' => self::list($snapshot->advances_details ?? $snapshotData['advances_details'] ?? []),
            'leave_details' => self::list($snapshot->leave_details ?? $snapshotData['leave_details'] ?? []),
            'general_deductions_details' => self::list($snapshotData['general_deductions_details'] ?? []),
        ];

        return $payload;
    }

    public static function fromPreview($preview): array
    {
        $body = is_array($preview->payload) ? $preview->payload : [];
        $row = array_merge($body, [
            'employee_id' => $preview->employee_id,
            'employee_name' => $preview->employee_name ?? ($body['employee_name'] ?? ''),
            'month' => Carbon::parse($preview->month)->startOfMonth()->toDateString(),
            'net_salary' => round((float) ($preview->net_salary ?? $body['net_salary'] ?? 0), 2),
            'currency' => $preview->currency ?? ($body['currency'] ?? 'LYD'),
        ]);

        $meal = MealAllowanceAmounts::fromRow($row);

        return [
            'source' => 'preview',
            'status' => 'preview',
            'status_text' => 'للمراجعة (غير معتمد)',
            'approval_id' => null,
            'approval_scope' => null,
            'batch_no' => null,
            'month' => $row['month'],
            'employee_id' => (int) $row['employee_id'],
            'employee_name' => $row['employee_name'] ?? '',
            'department_name' => $row['department_name'] ?? null,
            'project_name' => $row['project_name'] ?? null,
            'currency' => $row['currency'] ?: 'LYD',
            'base_salary' => round((float) ($row['base_salary'] ?? 0), 2),
            'original_base_salary' => round((float) ($row['original_base_salary'] ?? 0), 2),
            'total_allowances' => round((float) ($row['total_allowances'] ?? 0), 2),
            'total_penalties' => round((float) ($row['total_penalties'] ?? 0), 2),
            'total_advances' => round((float) ($row['total_advances'] ?? 0), 2),
            'total_bonuses' => round((float) ($row['total_bonuses'] ?? 0), 2),
            'net_salary' => round((float) $row['net_salary'], 2),
            'net_salary_in_lyd' => round((float) ($row['net_salary_in_lyd'] ?? 0), 2),
            'meal_allowance' => $meal['separate'] ? $meal['lyd'] : round((float) ($row['meal_allowance'] ?? 0), 2),
            'meal_allowance_in_lyd' => $meal['lyd'],
            'meal_separate' => $meal['separate'],
            'meal_currency' => $meal['separate'] ? 'LYD' : ($row['currency'] ?: 'LYD'),
            'meal_amount_per_day' => round((float) ($row['meal_amount_per_day'] ?? 0), 2),
            'actual_attendance_days_for_meal' => (int) ($row['actual_attendance_days_for_meal'] ?? 0),
            'attendance_days' => (int) ($row['attendance_days'] ?? $row['working_days'] ?? $row['actual_working_days'] ?? 0),
            'absence_days' => (int) ($row['absence_days'] ?? 0),
            'insurance_deduction' => round((float) ($row['insurance_deduction'] ?? 0), 2),
            'insurance_type' => $row['insurance_type'] ?? null,
            'general_deductions' => round((float) ($row['general_deductions'] ?? 0), 2),
            'penalties_details' => self::list($row['penalties_details'] ?? []),
            'bonuses_details' => self::list($row['bonuses_details'] ?? []),
            'allowances_details' => self::list($row['allowances_details'] ?? []),
            'advances_details' => self::list($row['advances_details'] ?? []),
            'leave_details' => self::list($row['leave_details'] ?? []),
            'general_deductions_details' => self::list($row['general_deductions_details'] ?? []),
            'generated_at' => optional($preview->generated_at ?? $preview->updated_at)->format('Y-m-d H:i:s'),
        ];
    }

    private static function list($value): array
    {
        if (is_array($value)) {
            return array_values($value);
        }

        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);

            return is_array($decoded) ? array_values($decoded) : [];
        }

        return [];
    }
}
