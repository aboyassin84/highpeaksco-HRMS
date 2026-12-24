<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class LeavePass extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'project_id',
        'shift_id',
        'manager_id',
        'manager_name',
        'leave_type',           // مأمورية، انصراف مبكر، عارض طارئ...
        'start_time',           // وقت بداية الانصراف (ساعة)
        'end_time',             // وقت العودة المتوقع
        'actual_return_time',   // وقت العودة الفعلي (يُملأ لاحقًا)
        'is_committed',         // هل التزم بالعودة؟ (true/false/null)
        'reason',               // سبب الانصراف
        'notes',                // ملاحظات إضافية
        'created_by',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'actual_return_time' => 'datetime:H:i',
        'is_committed' => 'boolean',
    ];

    // العلاقات
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // Accessor: مدة الأذن
    public function getDurationAttribute()
    {
        if (!$this->start_time || !$this->end_time) return 'غير محدد';
        $start = Carbon::parse($this->start_time);
        $end = Carbon::parse($this->end_time);
        $diff = $start->diff($end);
        return "{$diff->h} ساعة {$diff->i} دقيقة";
    }

    // Accessor: حالة الالتزام
    public function getCommitmentStatusAttribute()
    {
        if ($this->is_committed === null) return '⏳ معلق';
        return $this->is_committed ? '✅ ملتزم' : '❌ غير ملتزم';
    }

    // Scope: فلترة حسب الشهر
    public function scopeForMonth($query, $month)
    {
        return $query->whereYear('created_at', substr($month, 0, 4))
                     ->whereMonth('created_at', substr($month, 5, 2));
    }

    // Scope: فلترة حسب المشروع
    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }
    
// أضف هذه العلاقة
public function creator(): BelongsTo
{
    return $this->belongsTo(User::class, 'created_by');
}
    
}