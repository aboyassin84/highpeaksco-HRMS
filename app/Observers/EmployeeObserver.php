<?php

namespace App\Observers;

use App\Models\Employee;
use App\Models\Device;
use Illuminate\Support\Facades\Log;

class EmployeeObserver
{
    /**
     * يتم تشغيلها تلقائياً عند تحديث أي موظف
     */
    public function updated(Employee $employee)
    {
        // 1. هل تغير مشروع الموظف فعلاً؟
        if ($employee->wasChanged('project_id')) {
            
            // 2. ابحث عن جهاز مسلم لهذا الموظف حالياً
            $device = Device::where('current_employee_id', $employee->id)
                ->where('status', 'assigned')
                ->first();
            
            // 3. إذا وجد جهاز، قم بتحديث مشروعه
            if ($device) {
                $oldProject = $device->project_id;
                $newProject = $employee->project_id;
                
                // تحديث مشروع الجهاز
                $device->update([
                    'project_id' => $newProject
                ]);
                
                // تسجيل في السجل (مفيد للتتبع)
                Log::info("🔄 تم نقل جهاز {$device->name} تلقائياً مع الموظف {$employee->name}", [
                    'employee_id' => $employee->id,
                    'device_id' => $device->id,
                    'old_project' => $oldProject,
                    'new_project' => $newProject
                ]);
            }
        }
    }
}