<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'change_type', 'field_name', 'old_value', 'new_value',
        'old_data', 'new_data', 'reason', 'changed_by', 'change_date'
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
        'change_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    // أنواع التغييرات المسموحة
    public static function changeTypes()
    {
        return [
            'salary_change' => 'تغيير الراتب',
            'project_change' => 'تغيير المشروع',
            'department_change' => 'تغيير القسم',
            'shift_change' => 'تغيير الشيفت',
            'job_title_change' => 'تغيير المسمى الوظيفي',
            'status_change' => 'تغيير الحالة (ترك/عودة للعمل)',
            'work_return' => 'عودة للعمل',
            'work_termination' => 'إنهاء العمل',
            'general_update' => 'تحديث عام',
            'salary_change_cancelled' => 'إلغاء تغيير الراتب',
            'project_change_cancelled' => 'إلغاء تغيير المشروع',
            'department_change_cancelled' => 'إلغاء تغيير القسم',
            'job_title_change_cancelled' => 'إلغاء تغيير المسمى',
            'shift_change_cancelled' => 'إلغاء تغيير الشيفت',
            'status_change_cancelled' => 'إلغاء تغيير الحالة',
            'work_return_cancelled' => 'إلغاء العودة للعمل',
            'work_termination_cancelled' => 'إلغاء إنهاء الخدمة',
        ];
    }
}