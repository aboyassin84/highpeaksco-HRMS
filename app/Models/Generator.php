<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Generator extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'project_id',
        'type',
        'power_kw',
        'serial_number',
        'chassis_number',
        'manufacturer_country',
        'color',
        'fuel_type',
        'has_tank',
        'tank_capacity',
        'status',
        'condition',
        'working_hours',
        'monthly_hours',
        'location',
        'purchase_date',
        'warranty_expiry',
        'last_maintenance',
        'next_maintenance',
        'notes',
        'is_active',
        'created_by'
    ];

    protected $casts = [
        'has_tank' => 'boolean',
        'is_active' => 'boolean',
        'power_kw' => 'decimal:2',
        'working_hours' => 'decimal:2',
        'monthly_hours' => 'decimal:2',
        'tank_capacity' => 'integer',
        'purchase_date' => 'date',
        'warranty_expiry' => 'date',
        'last_maintenance' => 'date',
        'next_maintenance' => 'date',
        'deleted_at' => 'datetime'
    ];

    protected $attributes = [
        'fuel_type' => 'ديزل',
        'status' => 'نشط',
        'condition' => 'جيد',
        'working_hours' => 0,
        'monthly_hours' => 0,
        'is_active' => true,
        'has_tank' => false
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($generator) {
            // توليد الكود تلقائياً إذا لم يتم توفيره
            if (empty($generator->code)) {
                $generator->code = self::generateAutoCode();
            }
        });
    }

    /**
     * توليد كود تلقائي للمولد
     *
     * @return string
     */
    public static function generateAutoCode()
    {
        $codes = self::withTrashed()
            ->where('code', 'like', 'GEN%')
            ->pluck('code');

        $maxNumber = 0;
        foreach ($codes as $code) {
            if (preg_match('/^GEN(\d+)$/', (string) $code, $matches)) {
                $maxNumber = max($maxNumber, (int) $matches[1]);
            }
        }

        $newNumber = $maxNumber + 1;
        do {
            $candidate = 'GEN' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
            $exists = self::withTrashed()->where('code', $candidate)->exists();
            $newNumber++;
        } while ($exists);

        return $candidate;
    }

    // العلاقات
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function images()
    {
        return $this->hasMany(GeneratorImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(GeneratorImage::class)->where('is_primary', true);
    }

    // نطاقات (Scopes) مفيدة
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }
    public function getDisplayImageAttribute()
{
    return $this->primaryImage
        ?? $this->images->first();
}

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByFuelType($query, $fuelType)
    {
        return $query->where('fuel_type', $fuelType);
    }

    // Accessors
    public function getPowerFormattedAttribute()
    {
        return number_format($this->power_kw, 2).' كيلووات';
    }

    public function getTankCapacityFormattedAttribute()
    {
        return $this->tank_capacity ? number_format($this->tank_capacity).' لتر' : 'لا يوجد خزان';
    }

    public function getWorkingHoursFormattedAttribute()
    {
        return number_format($this->working_hours, 2).' ساعة';
    }

    // Mutators
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = trim(ucwords($value));
    }
    


}