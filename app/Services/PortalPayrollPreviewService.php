<?php

namespace App\Services;

use App\Models\PortalPayrollPreview;
use App\Models\PortalSalaryRelease;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PortalPayrollPreviewService
{
    public function __construct(
        protected PayrollCalculationService $payrollService,
        protected ApprovalLockService $approvalLock
    ) {
    }

    public function isApproved(int $projectId, string $monthYm): bool
    {
        return $this->approvalLock->isLocked($projectId, $monthYm . '-01');
    }

    public function generate(int $projectId, string $monthYm, int $userId): PortalSalaryRelease
    {
        if ($this->isApproved($projectId, $monthYm)) {
            throw new RuntimeException('هذا الشهر معتمد لهذا المشروع. البوابة تقرأ من الاعتماد ولا يُنشر من هنا.');
        }

        @ini_set('memory_limit', '512M');
        @set_time_limit(180);

        $rows = $this->payrollService->calculatePayroll(
            $monthYm,
            null,
            null,
            $projectId,
            [$projectId]
        );

        if (empty($rows)) {
            throw new RuntimeException('لا توجد بيانات مرتب لهذا المشروع والشهر.');
        }

        $monthDate = Carbon::createFromFormat('Y-m', $monthYm)->startOfMonth()->toDateString();
        $now = now();

        return DB::transaction(function () use ($projectId, $monthDate, $userId, $rows, $now) {
            $release = PortalSalaryRelease::updateOrCreate(
                [
                    'project_id' => $projectId,
                    'month' => $monthDate,
                ],
                [
                    'is_visible' => true,
                    'created_by' => $userId,
                    'generated_at' => $now,
                    'generated_by' => $userId,
                    'employee_count' => count($rows),
                ]
            );

            PortalPayrollPreview::where('portal_salary_release_id', $release->id)->delete();

            $insert = [];
            foreach ($rows as $row) {
                $insert[] = [
                    'portal_salary_release_id' => $release->id,
                    'employee_id' => $row['employee_id'],
                    'project_id' => $projectId,
                    'month' => $monthDate,
                    'employee_name' => $row['employee_name'] ?? '',
                    'net_salary' => $row['net_salary'] ?? 0,
                    'currency' => $row['currency'] ?? 'LYD',
                    'payload' => json_encode($row, JSON_UNESCAPED_UNICODE),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($insert, 150) as $chunk) {
                PortalPayrollPreview::insert($chunk);
            }

            return $release->fresh();
        });
    }

    public function deleteApprovedReleases(array $projectIds): int
    {
        if (empty($projectIds)) {
            return 0;
        }

        $deleted = 0;
        $releases = PortalSalaryRelease::whereIn('project_id', $projectIds)->get();

        foreach ($releases as $release) {
            $monthYm = Carbon::parse($release->month)->format('Y-m');
            if ($this->isApproved((int) $release->project_id, $monthYm)) {
                $release->delete();
                $deleted++;
            }
        }

        return $deleted;
    }
}
