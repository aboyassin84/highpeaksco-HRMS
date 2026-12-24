<?php

namespace App\Services;

use App\Models\Advance;
use App\Models\AdvanceDeduction;
use App\Models\PayrollEmployeeSnapshot;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AdvanceSettlementService
{
    public function settleFromSnapshot(int $employeeId, string $monthYm, PayrollEmployeeSnapshot $snapshot): void
    {
        $monthYm = Carbon::createFromFormat('Y-m', $monthYm)->format('Y-m');
        $details = $this->detailsFromSnapshot($snapshot);
        $totalAdvances = round((float) ($snapshot->total_advances ?? 0), 2);

        if ($totalAdvances <= 0 && empty($details)) {
            return;
        }

        $advances = Advance::with(['deferrals', 'deductions'])
            ->where('employee_id', $employeeId)
            ->get();

        $applied = false;
        foreach ($details as $detail) {
            $perMonth = round((float) ($detail['deduction_per_month'] ?? 0), 2);
            $deferred = array_map('strval', $detail['deferred_month_list'] ?? []);
            if ($perMonth <= 0 || in_array($monthYm, $deferred, true)) {
                continue;
            }

            $advance = $this->matchAdvance($advances, $detail, $monthYm);
            if (!$advance) {
                continue;
            }

            $this->recordInstallment($advance, $employeeId, $monthYm, $perMonth);
            $applied = true;
        }

        if ($applied || $totalAdvances <= 0) {
            return;
        }

        $month = Carbon::createFromFormat('Y-m', $monthYm)->startOfMonth();
        foreach ($advances as $advance) {
            if (!$this->isDueInMonth($advance, $month)) {
                continue;
            }
            $this->recordInstallment(
                $advance,
                $employeeId,
                $monthYm,
                round((float) $advance->deduction_per_month, 2)
            );
        }
    }

    public function reverse(int $employeeId, string $monthYm): void
    {
        $monthYm = Carbon::createFromFormat('Y-m', $monthYm)->format('Y-m');
        $rows = AdvanceDeduction::where('employee_id', $employeeId)
            ->where('month', $monthYm)
            ->get();

        $advanceIds = $rows->pluck('advance_id')->unique()->all();
        AdvanceDeduction::whereIn('id', $rows->pluck('id'))->delete();

        if (empty($advanceIds)) {
            return;
        }

        $advances = Advance::with('deductions')->whereIn('id', $advanceIds)->get();
        foreach ($advances as $advance) {
            $this->refreshStatus($advance);
        }
    }

    private function detailsFromSnapshot(PayrollEmployeeSnapshot $snapshot): array
    {
        $details = $snapshot->advances_details;
        if (is_string($details)) {
            $details = json_decode($details, true);
        }
        if (is_array($details) && $details !== []) {
            return array_values($details);
        }

        $data = $snapshot->snapshot_data;
        if (is_string($data)) {
            $data = json_decode($data, true);
        }
        $nested = is_array($data) ? ($data['advances_details'] ?? []) : [];

        return is_array($nested) ? array_values($nested) : [];
    }

    private function matchAdvance($advances, array $detail, string $monthYm): ?Advance
    {
        $start = $detail['start_date'] ?? null;
        $amount = round((float) ($detail['amount'] ?? 0), 2);
        $perMonth = round((float) ($detail['deduction_per_month'] ?? 0), 2);

        return $advances->first(function (Advance $advance) use ($start, $amount, $perMonth, $monthYm) {
            $already = $advance->deductions->contains(function ($row) use ($monthYm) {
                return $row->month === $monthYm;
            });
            if ($already) {
                return false;
            }

            return Carbon::parse($advance->start_date)->format('Y-m') === $start
                && round((float) $advance->amount, 2) === $amount
                && round((float) $advance->deduction_per_month, 2) === $perMonth;
        });
    }

    private function isDueInMonth(Advance $advance, Carbon $month): bool
    {
        $start = Carbon::parse($advance->start_date)->startOfMonth();
        $end = $start->copy()
            ->addMonths((int) $advance->installments_count + (int) $advance->deferred_months)
            ->subDay();

        if ($start->greaterThan($month->copy()->endOfMonth()) || $end->lessThan($month)) {
            return false;
        }

        return !$advance->deferrals->contains(function ($deferral) use ($month) {
            return Carbon::parse($deferral->deferred_month)->isSameMonth($month);
        });
    }

    private function recordInstallment(Advance $advance, int $employeeId, string $monthYm, float $requested): void
    {
        if ($requested <= 0) {
            return;
        }

        $exists = AdvanceDeduction::where('advance_id', $advance->id)
            ->where('month', $monthYm)
            ->exists();
        if ($exists) {
            return;
        }

        $advance->loadMissing('deductions');
        $paid = round((float) $advance->deductions->sum('amount'), 2);
        $remaining = round((float) $advance->amount - $paid, 2);
        if ($remaining <= 0) {
            $this->refreshStatus($advance);
            return;
        }

        $amount = round(min($requested, $remaining), 2);

        try {
            AdvanceDeduction::create([
                'advance_id' => $advance->id,
                'employee_id' => $employeeId,
                'payroll_id' => null,
                'month' => $monthYm,
                'amount' => $amount,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Advance installment already recorded or failed', [
                'advance_id' => $advance->id,
                'month' => $monthYm,
                'error' => $e->getMessage(),
            ]);
            return;
        }

        $advance->unsetRelation('deductions');
        $advance->load('deductions');
        $this->refreshStatus($advance);
    }

    private function refreshStatus(Advance $advance): void
    {
        $advance->loadMissing('deductions');
        $paid = round((float) $advance->deductions->sum('amount'), 2);
        $remaining = round((float) $advance->amount - $paid, 2);
        $status = $remaining <= 0 ? 'completed' : 'active';

        if ($advance->status !== $status) {
            $advance->update(['status' => $status]);
        }
    }
}
