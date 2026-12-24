<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeTraining extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'employment_type',
        'training_duration_months',
        'hire_date',
        'training_end_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'training_end_date' => 'date',
    ];

    // ==========================================
    // العلاقات
    // ==========================================
    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ==========================================
    // Accessors
    // ==========================================
    
    public function getEmploymentTypeTextAttribute()
    {
        return [
            'permanent' => 'معين ثابت',
            'training' => 'تحت التدريب',
        ][$this->employment_type] ?? 'غير محدد';
    }

    public function getIsTrainingAttribute()
    {
        return $this->employment_type === 'training';
    }

    public function getIsPermanentAttribute()
    {
        return $this->employment_type === 'permanent';
    }

    public function getTrainingProgressAttribute()
    {
        if (!$this->hire_date || !$this->training_end_date || $this->employment_type !== 'training') {
            return 0;
        }

        $start = $this->hire_date;
        $end = $this->training_end_date;
        $now = now();

        if ($now->lt($start)) return 0;
        if ($now->gt($end)) return 100;

        $totalDays = $start->diffInDays($end, true);
        $passedDays = $start->diffInDays($now, true);

        return $totalDays > 0 ? round(($passedDays / $totalDays) * 100) : 0;
    }

    public function getRemainingDaysAttribute()
    {
        if (!$this->training_end_date || $this->employment_type !== 'training') {
            return 0;
        }

        $now = now();
        $end = $this->training_end_date;

        if ($now->gt($end)) return 0;
        return $now->diffInDays($end, true);
    }

    public function getStatusAttribute()
    {
        if ($this->employment_type === 'permanent') {
            return 'معين ثابت';
        }

        if (!$this->training_end_date) {
            return 'تحت التدريب';
        }

        if (now()->gt($this->training_end_date)) {
            return 'انتهى التدريب';
        }

        return 'تحت التدريب';
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->employment_type === 'permanent') {
            return '<span class="badge bg-success">معين ثابت</span>';
        }

        if (!$this->training_end_date) {
            return '<span class="badge bg-warning text-dark">تحت التدريب</span>';
        }

        if (now()->gt($this->training_end_date)) {
            return '<span class="badge bg-danger">انتهى التدريب</span>';
        }

        return '<span class="badge bg-warning text-dark">تحت التدريب</span>';
    }
}