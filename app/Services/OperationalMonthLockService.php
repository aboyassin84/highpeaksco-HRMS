<?php

namespace App\Services;

use App\Models\ProjectMonthLock;
use Carbon\Carbon;

class OperationalMonthLockService
{
    /**
     * هل الشهر مقفل إدارياً لهذا المشروع؟
     * لا يتحقق من اعتماد الرواتب.
     */
    public function isLocked($projectId, $date): bool
    {
        if (!$projectId || !$date) {
            return false;
        }

        try {
            $month = Carbon::parse($date)->firstOfMonth()->format('Y-m-d');

            return ProjectMonthLock::where('project_id', $projectId)
                ->where('month', $month)
                ->exists();
        } catch (\Exception $e) {
            return false;
        }
    }
}
