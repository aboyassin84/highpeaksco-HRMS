<?php

namespace App\Models\ContainerSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Container extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'containers';
    
    protected $fillable = [
        'code',
        'name',
        'description',
        'barcode',
        'length',
        'width',
        'height',
        'type',
        'status',
        'has_bathroom',
        'has_kitchen',
        'ac_units',
        'manufacture_date',
        'manufacturer',
        'material',
        'weight',
    ];

    protected $casts = [
        'has_bathroom' => 'boolean',
        'has_kitchen' => 'boolean',
        'ac_units' => 'integer',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'weight' => 'decimal:2',
        'manufacture_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * العلاقات
     */
    
    // مواصفات الحاوية
    public function specifications()
    {
        return $this->hasMany(ContainerSpecification::class, 'container_id');
    }
    
    // محتويات الحاوية
    public function contents()
    {
        return $this->hasMany(ContainerContent::class, 'container_id');
    }
    
    // مواقع الحاوية
    public function locations()
    {
        return $this->hasMany(ContainerLocation::class, 'container_id');
    }
    
    // الموقع الحالي
    public function currentLocation()
    {
        return $this->hasOne(ContainerLocation::class, 'container_id')
            ->whereNull('end_date')
            ->latest('start_date');
    }
    
    // نقل المحتويات من هذه الحاوية
    public function contentTransfers()
    {
        return $this->hasMany(ContentTransfer::class, 'from_container');
    }
    
    // نقل المحتويات إلى هذه الحاوية
    public function incomingTransfers()
    {
        return $this->hasMany(ContentTransfer::class, 'to_container');
    }
    
    // المشروع الحالي (من خلال الموقع)
    public function currentProject()
    {
        return $this->hasOneThrough(
            \App\Models\Project::class,
            ContainerLocation::class,
            'container_id', // Foreign key on ContainerLocation table
            'id', // Foreign key on Project table
            'id', // Local key on Container table
            'project_id' // Local key on ContainerLocation table
        )->whereNull('container_locations.end_date');
    }

    /**
     * النطاقات (Scopes)
     */
    
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
    
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }
    
    public function scopeUnderMaintenance($query)
    {
        return $query->where('status', 'maintenance');
    }
    
    public function scopeWithBathroom($query)
    {
        return $query->where('has_bathroom', true);
    }
    
    public function scopeWithKitchen($query)
    {
        return $query->where('has_kitchen', true);
    }
    
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * التوابع (Accessors)
     */
    
    public function getDimensionsAttribute()
    {
        if ($this->length && $this->width && $this->height) {
            return "{$this->length} × {$this->width} × {$this->height} م";
        }
        return 'غير محدد';
    }
    
    public function getVolumeAttribute()
    {
        if ($this->length && $this->width && $this->height) {
            $volume = $this->length * $this->width * $this->height;
            return number_format($volume, 2) . ' م³';
        }
        return null;
    }
    
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'active' => '<span class="badge bg-success">نشط</span>',
            'inactive' => '<span class="badge bg-secondary">غير نشط</span>',
            'maintenance' => '<span class="badge bg-warning">تحت الصيانة</span>',
        ];
        
        return $badges[$this->status] ?? '<span class="badge bg-secondary">غير معروف</span>';
    }
    
    public function getContentsCountAttribute()
    {
        if (array_key_exists('contents_count', $this->attributes)) {
            return (int) $this->attributes['contents_count'];
        }

        if ($this->relationLoaded('contents')) {
            return $this->contents->count();
        }

        return $this->contents()->count();
    }
    
    public function getContentsValueAttribute()
    {
        if (array_key_exists('contents_sum_value', $this->attributes)) {
            return (float) $this->attributes['contents_sum_value'];
        }

        if ($this->relationLoaded('contents')) {
            return (float) $this->contents->sum('value');
        }

        return (float) $this->contents()->sum('value');
    }

    /**
     * التوابع (Mutators)
     */
    
    public function setCodeAttribute($value)
    {
        $this->attributes['code'] = strtoupper($value);
    }
    
    public function setBarcodeAttribute($value)
    {
        $this->attributes['barcode'] = strtoupper($value);
    }
    
    public function setTypeAttribute($value)
    {
        $this->attributes['type'] = $value ? ucfirst($value) : null;
    }

    /**
     * طرق مساعدة
     */
    
    public function hasSpecification($key)
    {
        return $this->specifications()->where('key', $key)->exists();
    }
    
    public function getSpecification($key)
    {
        if ($this->relationLoaded('specifications')) {
            $spec = $this->specifications->firstWhere('key', $key);
        } else {
            $spec = $this->specifications()->where('key', $key)->first();
        }

        return $spec ? $spec->value : null;
    }
    
    public function addSpecification($key, $value, $description = null)
    {
        return $this->specifications()->create([
            'key' => $key,
            'value' => $value,
            'description' => $description,
        ]);
    }
    
    public function isInProject($projectId)
    {
        return $this->currentLocation && $this->currentLocation->project_id == $projectId;
    }
    
    public function moveToProject($projectId, $locationDetails = null, $notes = null)
    {
        // إغلاق الموقع السابق
        if ($this->currentLocation) {
            $this->currentLocation->update(['end_date' => now()]);
        }
        
        // إنشاء موقع جديد
        return $this->locations()->create([
            'project_id' => $projectId,
            'start_date' => now(),
            'location_details' => $locationDetails,
            'notes' => $notes,
            'moved_by' => auth()->id(),
        ]);
    }
    
    // في نموذج Container
public function images()
{
    return $this->hasMany(ContainerImage::class)->orderBy('sort_order');
}

public function primaryImage()
{
    return $this->hasOne(ContainerImage::class)->where('is_primary', true);
}

public function getFeaturedImageAttribute()
{
    $primary = $this->primaryImage;
    if ($primary) {
        return $primary->image_url;
    }
    
    $first = $this->images()->first();
    return $first ? $first->image_url : null;
}
}