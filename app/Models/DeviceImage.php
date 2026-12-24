<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceImage extends Model
{
    

    protected $fillable = [
        'device_id',
        'image_path',
        'image_name',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    /**
     * العلاقة مع الجهاز
     */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    /**
     * النطاق: الصور الرئيسية
     */
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    /**
     * النطاق: الصور الثانوية
     */
    public function scopeSecondary($query)
    {
        return $query->where('is_primary', false);
    }

    /**
     * الحصول على رابط الصورة الكامل
     */
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }

    /**
     * الحصول على الصورة المصغرة
     */
    public function getThumbnailUrlAttribute()
    {
        // يمكنك تعديل هذا ليعيد مسار الصورة المصغرة
        return $this->image_url;
    }
}