<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeletedEmployeeBonus extends Model
{
    use HasFactory;

    protected $table = 'deleted_employee_bonuses';

    protected $fillable = [
        'original_id',
        'employee_id',
        'bonus_type',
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