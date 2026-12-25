<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable; 

class Attendance extends Model
{
    use HasFactory;
    use Auditable;

    protected $guarded = [];
    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function bonuses()
    {
        return $this->hasMany(EmployeeBonus::class);
    }

    public function penalties()
    {
        return $this->hasMany(EmployeePenalty::class);
    }
    
    public static function getStatusName($status)
{
    $statuses = [
        'present' => 'حاضر',
        'absent' => 'غائب',
        'late' => 'متأخر',
        'early_leave' => 'انصراف مبكر',
        'leave' => 'أجازة بمرتب',
        'sick_leave' => 'إجازة مرضية',
        'unpaid_leave' => 'إجازة بدون مرتب',
        'on_mission' => 'مهمة بالخارج',
    ];
    
    return $statuses[$status] ?? $status;
}

// أضف هاتين الدالتين في نهاية الكلاس

public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}

public function updater()
{
    return $this->belongsTo(User::class, 'updated_by');
}
}