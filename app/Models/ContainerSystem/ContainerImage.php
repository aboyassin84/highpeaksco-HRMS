<?php

namespace App\Models\ContainerSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ContainerImage extends Model
{
    protected $table = 'container_images';
    
    protected $fillable = [
        'container_id',
        'image_path',
        'thumbnail_path',
        'title',
        'description',
        'sort_order',
        'is_primary',
        'type',
        'alt_text',
        'metadata'
    ];
    
    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
        'metadata' => 'array'
    ];
    
    // العلاقات
    public function container()
    {
        return $this->belongsTo(Container::class);
    }
    
    // Accessors
public function getImageUrlAttribute()
{
    if (!$this->image_path) {
        return null;
    }
    
    return asset('storage/'.$this->image_path);
}

public function getThumbnailUrlAttribute()
{
    if (!$this->thumbnail_path) {
        return $this->image_url;
    }

    return asset('storage/'.$this->thumbnail_path);
}
    
    public function getImageSizeAttribute()
    {
        if ($this->metadata && isset($this->metadata['size'])) {
            return $this->metadata['size'];
        }
        return null;
    }
    
    public function getImageDimensionsAttribute()
    {
        if ($this->metadata && isset($this->metadata['dimensions'])) {
            return $this->metadata['dimensions'];
        }
        return null;
    }
    
// في ContainerImage.php
protected static function booted()
{
    static::deleting(function ($image) {
        try {
            // حذف الملف الأصلي
            if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
            
            // حذف الصورة المصغرة إذا كانت مختلفة عن الأصل
            if ($image->thumbnail_path && 
                $image->thumbnail_path != $image->image_path && 
                Storage::disk('public')->exists($image->thumbnail_path)) {
                Storage::disk('public')->delete($image->thumbnail_path);
            }
        } catch (\Exception $e) {
            \Log::error('Error deleting image files: ' . $e->getMessage());
        }
    });
}
}