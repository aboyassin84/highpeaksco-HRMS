<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyOvertimeAudit extends Model
{
    protected $guarded = [];

    protected $casts = [
        'work_date' => 'date',
        'before_data' => 'array',
        'after_data' => 'array',
    ];

    public function record(): BelongsTo
    {
        return $this->belongsTo(DailyOvertimeRecord::class, 'daily_overtime_record_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            'created' => 'إدخال',
            'updated' => 'تعديل',
            'cancelled' => 'إلغاء سجل',
            'day_cancelled' => 'إلغاء يوم',
            'approved' => 'اعتماد',
            'approval_reverted' => 'فك الاعتماد',
            'applied' => 'تطبيق على الراتب',
            default => $this->action,
        };
    }
}
