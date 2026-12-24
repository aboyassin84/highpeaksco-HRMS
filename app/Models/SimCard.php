<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimCard extends Model
{
    protected $fillable = [
        'number',
        'company',
        'employee_id',
        'board_member_id',
        'assignment_date',
        'return_date',
        'is_active',
        'notes'
    ];

    protected $casts = [
        'assignment_date' => 'date',
        'return_date' => 'date',
        'is_active' => 'boolean'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function boardMember()
    {
        return $this->belongsTo(BoardMember::class);
    }

    // الحصول على الشخص الحالي (موظف أو عضو مجلس إدارة)
    public function getCurrentPersonAttribute()
    {
        if ($this->employee_id) {
            return [
                'type' => 'employee',
                'name' => $this->employee->name,
                'position' => $this->employee->job_title,
                'id' => $this->employee_id
            ];
        } elseif ($this->board_member_id) {
            return [
                'type' => 'board_member',
                'name' => $this->boardMember->name,
                'position' => $this->boardMember->position,
                'id' => $this->board_member_id
            ];
        }
        
        return null;
    }

    // الحصول على اسم الشخص الحالي
    public function getCurrentPersonNameAttribute()
    {
        $person = $this->currentPerson;
        return $person ? $person['name'] : '---';
    }

    // الحصول على نوع الشخص
    public function getPersonTypeAttribute()
    {
        $person = $this->currentPerson;
        return $person ? $person['type'] : null;
    }
    
     // العلاقة مع التاريخ
    public function histories()
    {
        return $this->hasMany(SimCardHistory::class);
    }

    // الحصول على آخر تاريخ تعيين
    public function getCurrentHistoryAttribute()
    {
        return $this->histories()->latest()->first();
    }
}