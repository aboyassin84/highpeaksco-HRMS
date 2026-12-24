<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimCardHistory extends Model
{
    protected $fillable = [
        'sim_card_id',
        'employee_id',
        'board_member_id',
        'assignment_date',
        'return_date',
        'notes'
    ];

    protected $casts = [
        'assignment_date' => 'date',
        'return_date' => 'date'
    ];

    public function simCard()
    {
        return $this->belongsTo(SimCard::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function boardMember()
    {
        return $this->belongsTo(BoardMember::class);
    }

    // الحصول على اسم الشخص
    public function getPersonNameAttribute()
    {
        if ($this->employee_id) {
            return $this->employee->name;
        } elseif ($this->board_member_id) {
            return $this->boardMember->name;
        }
        return '---';
    }

    // الحصول على نوع الشخص
    public function getPersonTypeAttribute()
    {
        if ($this->employee_id) {
            return 'employee';
        } elseif ($this->board_member_id) {
            return 'board_member';
        }
        return null;
    }
}