<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsencePass extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'employee_id',
        'manager_name',
        'absence_type',
        'start_date',
        'end_date',
        'days_count',
        'reason',
        'notes',
        'status',
        'rejection_reason',
        'approved_at',
        'rejected_at'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    // العلاقات
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // نطاقات الاستعلام
    public function scopeForYear($query, $year = null)
    {
        $year = $year ?? now()->year;
        return $query->whereYear('created_at', $year);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // الحساب التلقائي لعدد الأيام
    public static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if ($model->start_date && $model->end_date) {
                $start = \Carbon\Carbon::parse($model->start_date);
                $end = \Carbon\Carbon::parse($model->end_date);
                $model->days_count = $start->diffInDays($end, true) + 1;
            }
        });
    }
}