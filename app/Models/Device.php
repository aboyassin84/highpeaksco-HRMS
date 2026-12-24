<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User; // ✅ أضف هذا للعلاقة مع المستخدم

class Device extends Model
{

    protected $fillable = [
        'name',
        'type',
        'brand',
        'model',
        'serial_number',
        'project_id',
        'specifications',
        'current_employee_id',
        'assignment_date',
        'return_date',
        'status',
        'notes',
        'is_active',
        'processor',
        'surveying_type',
        'ram',
        'storage',
        'graphics',
        'screen',
        'printer_type',
        'printer_color',
         'has_tripod',
    'has_prism',
    'accessories',
        'created_by',  // ✅ أضف هذا
        'updated_by',  // ✅ أضف هذا
    ];

    protected $casts = [
        'assignment_date' => 'date',
        'return_date' => 'date',
        'is_active' => 'boolean',
        'specifications' => 'array',
    ];

    public const TYPES = [
        'laptop' => 'لابتوب',
        'desktop' => 'كمبيوتر مكتبي',
        'all_in_one' => 'All in One',
        'printer' => 'طابعة',
        'surveying' => 'جهاز مساحة',  // ✅ أضف هذا
        'other' => 'أخرى',
    ];

    public const STATUSES = [
        'available' => 'متاح',
        'assigned' => 'مستخدم',
        'maintenance' => 'تحت الصيانة',
    ];

    /**
     * العلاقة مع المشروع
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * العلاقة مع الموظف الحالي
     */
    public function currentEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'current_employee_id');
    }

    /**
     * العلاقة مع سجل التعيينات
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(DeviceAssignment::class);
    }

    public function currentAssignment(): HasOne
    {
        return $this->hasOne(DeviceAssignment::class)->ofMany(
            ['id' => 'max'],
            fn ($query) => $query->whereNull('return_date')
        );
    }

    public function getHolderNameAttribute(): ?string
    {
        if ($this->currentEmployee) {
            return $this->currentEmployee->name;
        }

        return $this->currentAssignment?->holder_name;
    }

    /**
     * العلاقة مع الصور
     */
    public function images(): HasMany
    {
        return $this->hasMany(DeviceImage::class);
    }

    /**
     * الصورة الرئيسية (علاقة واحدة)
     */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(DeviceImage::class)->where('is_primary', true);
    }

    /**
     * الحصول على الصورة الرئيسية كخاصية (Attribute)
     */
    public function getPrimaryImageAttribute()
    {
        if (array_key_exists('primaryImage', $this->relations)) {
            return $this->relations['primaryImage'];
        }
        if ($this->relationLoaded('images')) {
            return $this->images->firstWhere('is_primary', true);
        }

        return $this->images()->where('is_primary', true)->first();
    }

    // ✅ العلاقة مع المستخدم الذي أنشأ الجهاز
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ✅ العلاقة مع المستخدم الذي عدل الجهاز
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * النطاق: الأجهزة النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * النطاق: الأجهزة المتاحة
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * النطاق: الأجهزة المستخدمة
     */
    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }

    /**
     * النطاق: أجهزة مشروع معين
     */
    public function scopeInProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    /**
     * الحصول على اسم النوع بالعربية
     */
    public function getTypeNameAttribute()
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /**
     * الحصول على اسم الحالة بالعربية
     */
    public function getStatusNameAttribute()
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * هل الجهاز متاح حالياً؟
     */
    public function getIsAvailableAttribute()
    {
        return $this->status === 'available';
    }

    /**
     * هل الجهاز مستخدم حالياً؟
     */
    public function getIsAssignedAttribute()
    {
        return $this->status === 'assigned';
    }
}