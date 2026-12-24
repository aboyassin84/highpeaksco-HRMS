<?php

namespace App\Models\ContainerSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DefaultItem extends Model
{
    use HasFactory;

    protected $table = 'default_items';
    
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'default_specifications',
        'average_value',
        'is_active',
        'order',
    ];

    protected $casts = [
        'average_value' => 'decimal:2',
        'is_active' => 'boolean',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * العلاقات
     */
    
    // الفئة
    public function category()
    {
        return $this->belongsTo(ContentCategory::class, 'category_id');
    }
    
    // المحتويات التي تم إنشاؤها من هذا العنصر
    public function contents()
    {
        return $this->hasMany(ContainerContent::class, 'default_item_id');
    }

    /**
     * النطاقات (Scopes)
     */
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }
    
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }
    
    public function scopeWithContentsCount($query)
    {
        return $query->withCount('contents');
    }
    
    public function scopeValuable($query)
    {
        return $query->whereNotNull('average_value')->where('average_value', '>', 0);
    }

    /**
     * التوابع (Accessors)
     */
    
    public function getIsActiveTextAttribute()
    {
        return $this->is_active ? 'نشط' : 'غير نشط';
    }
    
    public function getIsActiveBadgeAttribute()
    {
        if ($this->is_active) {
            return '<span class="badge bg-success">نشط</span>';
        } else {
            return '<span class="badge bg-secondary">غير نشط</span>';
        }
    }
    
    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'بدون فئة';
    }
    
    public function getContentsCountAttribute()
    {
        return $this->contents()->count();
    }
    
    public function getValueFormattedAttribute()
    {
        if ($this->average_value) {
            return number_format($this->average_value, 2) . ' ريال';
        }
        return 'غير محدد';
    }
    
    public function getSpecificationsListAttribute()
    {
        if (!$this->default_specifications) {
            return [];
        }
        
        return explode(',', $this->default_specifications);
    }
    
    public function getFullNameAttribute()
    {
        return $this->name . ($this->category ? ' (' . $this->category->name . ')' : '');
    }

    /**
     * التوابع (Mutators)
     */
    
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucfirst($value);
    }
    
    public function setDefaultSpecificationsAttribute($value)
    {
        $this->attributes['default_specifications'] = $value ?: null;
    }
    
    public function setAverageValueAttribute($value)
    {
        $this->attributes['average_value'] = $value ?: null;
    }
    
    public function setOrderAttribute($value)
    {
        $this->attributes['order'] = $value ?: 0;
    }

    /**
     * طرق مساعدة
     */
    
    public function activate()
    {
        $this->update(['is_active' => true]);
    }
    
    public function deactivate()
    {
        $this->update(['is_active' => false]);
    }
    
    public function isUsed()
    {
        return $this->contents()->exists();
    }
    
    public function moveUp()
    {
        $previous = DefaultItem::where('category_id', $this->category_id)
            ->where('order', '<', $this->order)
            ->orderBy('order', 'desc')
            ->first();
        
        if ($previous) {
            $oldOrder = $this->order;
            $this->order = $previous->order;
            $previous->order = $oldOrder;
            
            $this->save();
            $previous->save();
        }
    }
    
    public function moveDown()
    {
        $next = DefaultItem::where('category_id', $this->category_id)
            ->where('order', '>', $this->order)
            ->orderBy('order', 'asc')
            ->first();
        
        if ($next) {
            $oldOrder = $this->order;
            $this->order = $next->order;
            $next->order = $oldOrder;
            
            $this->save();
            $next->save();
        }
    }
    
    public function createContentInContainer($containerId, $quantity = 1, $additionalSpecs = null, $value = null)
    {
        $content = ContainerContent::create([
            'container_id' => $containerId,
            'category_id' => $this->category_id,
            'default_item_id' => $this->id,
            'name' => $this->name,
            'quantity' => $quantity,
            'specifications' => $additionalSpecs ? $this->default_specifications . ', ' . $additionalSpecs : $this->default_specifications,
            'value' => $value ?: $this->average_value,
        ]);
        
        return $content;
    }
}