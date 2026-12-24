<?php

namespace App\Models\ContainerSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContainerSpecification extends Model
{
    use HasFactory;

    protected $table = 'container_specifications';
    
    protected $fillable = [
        'container_id',
        'key',
        'value',
        'description',
        'category',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * العلاقات
     */
    
    public function container()
    {
        return $this->belongsTo(Container::class, 'container_id');
    }

    /**
     * النطاقات (Scopes)
     */
    
    public function scopeByKey($query, $key)
    {
        return $query->where('key', $key);
    }
    
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
    
    public function scopeBathroomRelated($query)
    {
        return $query->where('key', 'like', '%حمام%')
            ->orWhere('category', 'حمام');
    }
    
    public function scopeKitchenRelated($query)
    {
        return $query->where('key', 'like', '%مطبخ%')
            ->orWhere('category', 'مطبخ');
    }
    
    public function scopeAcRelated($query)
    {
        return $query->where('key', 'like', '%تكييف%')
            ->orWhere('category', 'تكييف');
    }

    /**
     * التوابع (Accessors)
     */
    
    public function getKeyFormattedAttribute()
    {
        return str_replace('_', ' ', ucfirst($this->key));
    }
    
    public function getValueFormattedAttribute()
    {
        if (in_array($this->key, ['ac_units', 'bathroom_type', 'kitchen_type'])) {
            return ucfirst($this->value);
        }
        return $this->value;
    }
    
    public function getFullDescriptionAttribute()
    {
        if ($this->description) {
            return $this->description;
        }
        
        // أوصاف افتراضية للمفاتيح الشائعة
        $defaultDescriptions = [
            'ac_units' => 'عدد وحدات التكييف',
            'ac_power' => 'قوة التكييف بالحصان',
            'ac_type' => 'نوع التكييف',
            'bathroom_type' => 'نوع الحمام',
            'bathroom_shower' => 'وجود دش في الحمام',
            'kitchen_type' => 'نوع المطبخ',
            'kitchen_stove' => 'عدد عيون الموقد',
            'furniture' => 'نوع الأثاث',
            'electricity' => 'نظام الكهرباء',
            'plumbing' => 'نظام السباكة',
            'insulation' => 'نوع العزل',
            'windows' => 'عدد النوافذ',
            'doors' => 'عدد الأبواب',
        ];
        
        return $defaultDescriptions[$this->key] ?? 'مواصفات إضافية';
    }

    /**
     * التوابع (Mutators)
     */
    
    public function setKeyAttribute($value)
    {
        $this->attributes['key'] = strtolower(str_replace(' ', '_', $value));
    }
    
    public function setValueAttribute($value)
    {
        $this->attributes['value'] = $value;
    }
    
    public function setCategoryAttribute($value)
    {
        $this->attributes['category'] = $value ?: null;
    }

    /**
     * طرق مساعدة
     */
    
    public function isBathroomRelated()
    {
        return str_contains($this->key, 'bathroom') || $this->category === 'حمام';
    }
    
    public function isKitchenRelated()
    {
        return str_contains($this->key, 'kitchen') || $this->category === 'مطبخ';
    }
    
    public function isAcRelated()
    {
        return str_contains($this->key, 'ac') || $this->category === 'تكييف';
    }
    
    public function updateValue($newValue, $description = null)
    {
        $this->update([
            'value' => $newValue,
            'description' => $description ?: $this->description,
        ]);
    }
}