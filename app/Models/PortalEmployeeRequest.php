<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalEmployeeRequest extends Model
{
    protected $table = 'portal_employee_requests';

    protected $fillable = [
        'employee_id',
        'project_id',
        'category',
        'leave_type',
        'start_date',
        'end_date',
        'request_time',
        'reason',
        'status',
        'decision_note',
        'decided_by',
        'decided_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'decided_at' => 'datetime',
    ];

    public const CATEGORIES = [
        'leave' => 'إجازة',
        'absence' => 'غياب',
        'late' => 'تأخير',
        'early_leave' => 'انصراف مبكر',
    ];

    public const LEAVE_TYPES = [
        'annual' => 'سنوية',
        'sick' => 'مرضية',
        'official' => 'رسمية',
        'other' => 'أخرى',
    ];

    public const STATUSES = [
        'pending' => 'قيد المراجعة',
        'approved' => 'موافق',
        'rejected' => 'مرفوض',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function decidedBy()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function leaveTypeLabel(): ?string
    {
        if (!$this->leave_type) {
            return null;
        }

        return self::LEAVE_TYPES[$this->leave_type] ?? $this->leave_type;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
