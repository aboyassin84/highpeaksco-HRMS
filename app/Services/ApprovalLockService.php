<?php

namespace App\Services;

use App\Models\PayrollApproval;
use App\Models\PayrollEmployeeSnapshot;
use Carbon\Carbon;

class ApprovalLockService
{
    /**
     * التحقق إذا كان الشهر معتمد (مقفل)
     * 
     * @param int|null $projectId  رقم المشروع
     * @param string|null $date    التاريخ (أي صيغة: Y-m-d, Y-m, etc)
     * @return bool
     */
    public function isLocked($projectId, $date)
    {
        // لو أي مدخلات ناقصة، رجع false
        if (!$projectId || !$date) {
            return false;
        }
        
        try {
            // حول التاريخ لأول يوم في الشهر
            $month = Carbon::parse($date)->firstOfMonth()->format('Y-m-d');
            
            // تحقق من قاعدة البيانات
            return PayrollApproval::where('project_id', $projectId)
                ->where('month', $month)
                ->where('status', 'approved')
                ->where(function ($query) {
                    $query->where('scope', 'full')->orWhereNull('scope');
                })
                ->exists();
                
        } catch (\Exception $e) {
            // لو في أي خطأ في التحليل، رجع false
            return false;
        }
    }
    
    /**
     * نسخة أبسط - نفس الوظيفة
     */
    public function check($projectId, $date)
    {
        return $this->isLocked($projectId, $date);
    }

    public function isEmployeeLocked($employeeId, $date): bool
    {
        if (!$employeeId || !$date) {
            return false;
        }

        try {
            $month = Carbon::parse($date)->firstOfMonth()->format('Y-m-d');

            return PayrollEmployeeSnapshot::where('employee_id', $employeeId)
                ->where('month', $month)
                ->whereHas('approval', function ($query) {
                    $query->where('status', 'approved');
                })
                ->exists();
        } catch (\Exception $e) {
            return false;
        }
    }
}