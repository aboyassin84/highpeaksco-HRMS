<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeletedEmployeePenalty extends Model
{
    use HasFactory;

    protected $table = 'deleted_employee_penalties';

    protected $fillable = [
        'original_id',
        'employee_id',
        'penalty_id',
        'attendance_id',
        'amount',
        'applied_date',
        'notes',
        'deleted_by',
        'deleted_at',
        'deletion_reason'
    ];

    protected $casts = [
        'applied_date' => 'date',
        'deleted_at' => 'datetime',
        'amount' => 'decimal:2'
    ];

    /**
     * العلاقة مع الموظف
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * العلاقة مع نوع الخصم
     */
    public function penalty()
    {
        return $this->belongsTo(Penalty::class);
    }

    /**
     * العلاقة مع سجل الحضور
     */
    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    /**
     * العلاقة مع المستخدم الذي قام بالحذف
     */
    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}