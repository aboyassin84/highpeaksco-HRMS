<?php

namespace App\Models\ContainerSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentCategory extends Model
{
    use HasFactory;

    protected $table = 'content_categories';
    
    protected $fillable = [
        'name',
        'description',
        'icon',
        'order',
        'is_active',
    ];

    protected $casts = [
        'order' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * العلاقات
     */
    
    // العناصر الافتراضية في هذه الفئة
    public function defaultItems()
    {
        return $this->hasMany(DefaultItem::class, 'category_id');
    }
    
    // المحتويات في هذه الفئة
    public function contents()
    {
        return $this->hasMany(ContainerContent::class, 'category_id');
    }

    /**
     * النطاقات (Scopes)
     */
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }
    
    public function scopeWithItemsCount($query)
    {
        return $query->withCount('defaultItems');
    }
    
    public function scopeWithContentsCount($query)
    {
        return $query->withCount('contents');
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
    
    public function getItemsCountAttribute()
    {
        return $this->defaultItems()->count();
    }
    
    public function getContentsCountAttribute()
    {
        return $this->contents()->count();
    }
    
    public function getIconHtmlAttribute()
    {
        if ($this->icon && str_contains($this->icon, 'fa-')) {
            return '<i class="fas ' . $this->icon . '"></i>';
        }
        return '📁';
    }
    
    public function getFullNameAttribute()
    {
        return $this->icon_html . ' ' . $this->name;
    }

    /**
     * التوابع (Mutators)
     */
    
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucfirst($value);
    }
    
    public function setIconAttribute($value)
    {
        $this->attributes['icon'] = $value ?: 'fa-folder';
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
    
    public function moveUp()
    {
        $previous = ContentCategory::where('order', '<', $this->order)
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
        $next = ContentCategory::where('order', '>', $this->order)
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
    
    public function addDefaultItem($name, $description = null, $specifications = null, $value = null)
    {
        return $this->defaultItems()->create([
            'name' => $name,
            'description' => $description,
            'default_specifications' => $specifications,
            'average_value' => $value,
            'is_active' => true,
        ]);
    }
    
    public function getActiveItems()
    {
        return $this->defaultItems()->where('is_active', true)->get();
    }
}