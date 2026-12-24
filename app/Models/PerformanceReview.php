<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'reviewer_id',
        'project_id',
        'rating',
        'comments',
        'review_period'
    ];

    protected $casts = [
        'rating' => 'integer'
    ];

    // العلاقة مع الموظف الذي تم تقييمه
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    // العلاقة مع المدير الذي قام بالتقييم
    public function reviewer()
    {
        return $this->belongsTo(Employee::class, 'reviewer_id');
    }

    // العلاقة مع المشروع
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // دالة للحصول على وصف التقييم
    public function getRatingTextAttribute()
    {
        $ratings = [
            7 => 'ممتاز',
            6 => 'جيد جدا',
            5 => 'جيد',
            4 => 'متوسط',
            3 => 'مقبول',
            2 => 'ضعيف',
            1 => 'ضعيف جدا'
        ];

        return $ratings[$this->rating] ?? 'غير محدد';
    }

    // دالة للحصول على لون التقييم
    public function getRatingColorAttribute()
    {
        $colors = [
            7 => 'success',
            6 => 'success',
            5 => 'info',
            4 => 'warning',
            3 => 'warning',
            2 => 'danger',
            1 => 'danger'
        ];

        return $colors[$this->rating] ?? 'secondary';
    }
}