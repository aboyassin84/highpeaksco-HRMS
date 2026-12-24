<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OvertimeRecord extends Model
{
    use HasFactory;

    /**
     * الحقول التي يمكن تعبئتها جماعياً
     */
    protected $fillable = [
        'employee_id',
        'project_id',
        'overtime_month',
        'regular_overtime_hours',
        'special_overtime_hours',
        'total_overtime_hours',
        'has_bonus',
        'bonus_amount',
        'bonus_currency',
        'bonus_reason',
        'created_by',
    ];

    /**
     * تحويل أنواع البيانات
     */
    protected $casts = [
        'overtime_month' => 'date',
        'regular_overtime_hours' => 'decimal:2',
        'special_overtime_hours' => 'decimal:2',
        'total_overtime_hours' => 'decimal:2',
        'bonus_amount' => 'decimal:2',
        'has_bonus' => 'boolean',
    ];

    /**
     * العلاقة مع الموظف
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * العلاقة مع المشروع
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * العلاقة مع المستخدم الذي أنشأ السجل
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * نطاق للحصول على سجلات الإضافي فقط (بدون المكافآت)
     */
    public function scopeOvertime($query)
    {
        return $query->where('has_bonus', false);
    }

    /**
     * نطاق للحصول على سجلات المكافآت فقط
     */
    public function scopeBonuses($query)
    {
        return $query->where('has_bonus', true);
    }

    /**
     * نطاق للحصول على سجلات شهر معين
     */
    public function scopeForMonth($query, $year, $month)
    {
        return $query->whereYear('overtime_month', $year)
                    ->whereMonth('overtime_month', $month);
    }

    /**
     * نطاق للحصول على سجلات مشروع معين
     */
    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    /**
     * الحصول على تنسيق الشهر
     */
    public function getMonthAttribute(): string
    {
        return $this->overtime_month->format('Y-m');
    }

    /**
     * الحصول على اسم الشهر بالعربية
     */
    public function getMonthNameAttribute(): string
    {
        return $this->overtime_month->translatedFormat('F Y');
    }

    /**
     * الحصول على المبلغ مع العملة
     */
    public function getBonusWithCurrencyAttribute(): string
    {
        if (!$this->has_bonus || $this->bonus_amount == 0) {
            return '0.00';
        }

        return number_format($this->bonus_amount, 2) . ' ' . $this->bonus_currency;
    }

    /**
     * الحصول على إجمالي ساعات الإضافي
     */
    public function getTotalHoursAttribute(): float
    {
        return $this->regular_overtime_hours + $this->special_overtime_hours;
    }

    /**
     * التحقق مما إذا كان السجل يحتوي على بيانات
     */
    public function getHasDataAttribute(): bool
    {
        if ($this->has_bonus) {
            return $this->bonus_amount > 0;
        }

        return $this->regular_overtime_hours > 0 || $this->special_overtime_hours > 0;
    }

    /**
     * الحصول على نوع السجل
     */
    public function getRecordTypeAttribute(): string
    {
        return $this->has_bonus ? 'مكافأة' : 'ساعات إضافي';
    }

    /**
     * التهيئة الافتراضية للنموذج
     */
    protected static function boot()
    {
        parent::boot();

        // تعيين القيم الافتراضية قبل الإنشاء
        static::creating(function ($model) {
            if (empty($model->regular_overtime_hours)) {
                $model->regular_overtime_hours = 0;
            }
            if (empty($model->special_overtime_hours)) {
                $model->special_overtime_hours = 0;
            }
            if (empty($model->total_overtime_hours)) {
                $model->total_overtime_hours = $model->regular_overtime_hours + $model->special_overtime_hours;
            }
            if (empty($model->bonus_amount)) {
                $model->bonus_amount = 0;
            }
            if (empty($model->bonus_currency)) {
                $model->bonus_currency = 'LYD';
            }
            if (is_null($model->has_bonus)) {
                $model->has_bonus = false;
            }
        });

        // تحديث total_overtime_hours تلقائياً
        static::updating(function ($model) {
            if (!$model->has_bonus) {
                $model->total_overtime_hours = $model->regular_overtime_hours + $model->special_overtime_hours;
            }
        });
    }
}