<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyMovementAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'project_id',
        'alert_date',
        'alert_type',
        'full_status',
        'full_check_in',
        'full_check_out',
        'full_notes',
        'check_out_status',
        'check_out_time',
        'check_out_notes',
        'check_in_status',
        'check_in_time',
        'check_in_notes',
        'status',
        'read_by',
        'read_at',
        'created_by',
    ];

    protected $casts = [
        'alert_date' => 'date',
        'read_at' => 'datetime',
        'full_check_in' => 'datetime:H:i',
        'full_check_out' => 'datetime:H:i',
        'check_out_time' => 'datetime:H:i',
        'check_in_time' => 'datetime:H:i',
    ];

    // ===== العلاقات =====
    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reader()
    {
        return $this->belongsTo(User::class, 'read_by');
    }

    // ===== سكوبات =====
    
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRead($query)
    {
        return $query->where('status', 'read');
    }

    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('alert_date', $date);
    }

    public function scopeForMonth($query, $month)
    {
        return $query->whereYear('alert_date', substr($month, 0, 4))
                     ->whereMonth('alert_date', substr($month, 5, 2));
    }

    // ===== دوال مساعدة =====
    
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isRead()
    {
        return $this->status === 'read';
    }

    public function markAsRead($userId)
    {
        $this->update([
            'status' => 'read',
            'read_by' => $userId,
            'read_at' => now(),
        ]);
    }

    // ===== الحصول على حالة كل تبويب كنص =====
    
    public function getFullStatusLabelAttribute()
    {
        return $this->getStatusLabel($this->full_status);
    }

    public function getCheckOutStatusLabelAttribute()
    {
        return $this->getStatusLabel($this->check_out_status);
    }

    public function getCheckInStatusLabelAttribute()
    {
        return $this->getStatusLabel($this->check_in_status);
    }

    private function getStatusLabel($status)
    {
        $labels = [
            'present' => '✅ حضور',
            'absent' => '❌ غياب',
            'late' => '⏰ حضور متأخر',
            'early_leave' => '🏃 انصراف مبكر',
            'leave' => '🏖️ إجازة بمرتب',
            'sick_leave' => '🏥 إجازة مرضية',
            'unpaid_leave' => '📝 إجازة بدون مرتب',
            'on_mission' => '💼 مهمة بالخارج',
        ];
        return $labels[$status] ?? $status;
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->isPending()) {
            return '<span class="badge bg-warning text-dark">⏳ قيد الانتظار</span>';
        }
        return '<span class="badge bg-success">✅ تمت القراءة</span>';
    }

    public function getFullDataSummaryAttribute()
    {
        $parts = [];
        if ($this->full_status) {
            $parts[] = $this->full_status_label;
        }
        if ($this->full_check_in) {
            $parts[] = 'دخول: ' . date('H:i', strtotime($this->full_check_in));
        }
        if ($this->full_check_out) {
            $parts[] = 'خروج: ' . date('H:i', strtotime($this->full_check_out));
        }
        return implode(' | ', $parts) ?: '-';
    }

    public function getCheckOutSummaryAttribute()
    {
        $parts = [];
        if ($this->check_out_status) {
            $parts[] = $this->check_out_status_label;
        }
        if ($this->check_out_time) {
            $parts[] = 'وقت: ' . date('H:i', strtotime($this->check_out_time));
        }
        return implode(' | ', $parts) ?: '-';
    }

    public function getCheckInSummaryAttribute()
    {
        $parts = [];
        if ($this->check_in_status) {
            $parts[] = $this->check_in_status_label;
        }
        if ($this->check_in_time) {
            $parts[] = 'وقت: ' . date('H:i', strtotime($this->check_in_time));
        }
        return implode(' | ', $parts) ?: '-';
    }
}