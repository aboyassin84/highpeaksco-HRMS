<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mixer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'project_id',
        'type',
        'manufacturer_country',
        'is_mobile',
        'cement_tanks',
        'water_tanks',
        'has_compressor',
        'compressor_capacity',
        'status',
        'condition',
        'location',
        'installation_date',
        'warranty_expiry',
        'notes',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'cement_tanks' => 'array',
        'water_tanks' => 'array',
        'is_mobile' => 'boolean',
        'has_compressor' => 'boolean',
        'is_active' => 'boolean',
        'installation_date' => 'date',
        'warranty_expiry' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($mixer) {
            $prefix = 'MXR-';
            $year = date('Y');
            $month = date('m');
            
            $lastMixer = static::where('code', 'like', $prefix . $year . $month . '%')
                ->orderBy('code', 'desc')
                ->first();
            
            if ($lastMixer) {
                $lastNumber = (int) substr($lastMixer->code, -4);
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '0001';
            }
            
            $mixer->code = $prefix . $year . $month . $newNumber;
        });
    }

    // العلاقات
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function images()
    {
        return $this->hasMany(MixerImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(MixerImage::class)->where('is_primary', true);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // دوال مساعدة
    public function getTotalCementCapacityAttribute()
    {
        if (empty($this->cement_tanks)) {
            return 0;
        }
        return array_sum($this->cement_tanks);
    }

    public function getTotalWaterCapacityAttribute()
    {
        if (empty($this->water_tanks)) {
            return 0;
        }
        return array_sum($this->water_tanks);
    }

    public function getCementTanksCountAttribute()
    {
        if (empty($this->cement_tanks)) {
            return 0;
        }
        return count($this->cement_tanks);
    }

    public function getWaterTanksCountAttribute()
    {
        if (empty($this->water_tanks)) {
            return 0;
        }
        return count($this->water_tanks);
    }

    public function getTypeDetailsAttribute()
    {
        $details = [
            'is_mobile' => $this->is_mobile ? 'متنقلة' : 'ثابتة',
            'cement_tanks' => $this->cement_tanks_count . ' خزان (' . number_format($this->total_cement_capacity) . ' طن)',
            'water_tanks' => $this->water_tanks_count . ' خزان (' . number_format($this->total_water_capacity) . ' لتر)',
            'compressor' => $this->has_compressor ? 'نعم (' . number_format($this->compressor_capacity) . ' لتر)' : 'لا',
        ];

        return $details;
    }
}