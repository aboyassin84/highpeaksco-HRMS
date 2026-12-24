<?php

namespace App\Models\ContainerSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContainerContent extends Model
{
    use HasFactory;

    protected $table = 'container_contents';
    
    protected $fillable = [
        'container_id',
        'category_id',
        'default_item_id',
        'name',
        'quantity',
        'barcode',
        'status',
        'specifications',
        'value',
        'purchase_date',
        'images',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'value' => 'decimal:2',
        'purchase_date' => 'date',
        'images' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * العلاقات
     */
    
    // الحاوية التي تحتوي على هذا العنصر
    public function container()
    {
        return $this->belongsTo(Container::class, 'container_id');
    }
    
    // فئة العنصر
    public function category()
    {
        return $this->belongsTo(ContentCategory::class, 'category_id');
    }
    
    // العنصر الافتراضي (إذا تم استيراده من القائمة)
    public function defaultItem()
    {
        return $this->belongsTo(DefaultItem::class, 'default_item_id');
    }
    
    // سجل نقل هذا العنصر
    public function transfers()
    {
        return $this->hasMany(ContentTransfer::class, 'item_id');
    }
    
    // المستخدم الذي أضاف العنصر
    public function createdBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    /**
     * النطاقات (Scopes)
     */
    
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
    
    public function scopeDamaged($query)
    {
        return $query->where('status', 'damaged');
    }
    
    public function scopeLost($query)
    {
        return $query->where('status', 'lost');
    }
    
    public function scopeUnderMaintenance($query)
    {
        return $query->where('status', 'maintenance');
    }
    
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }
    
    public function scopeByContainer($query, $containerId)
    {
        return $query->where('container_id', $containerId);
    }
    
    public function scopeValuable($query)
    {
        return $query->whereNotNull('value')->where('value', '>', 0);
    }

    /**
     * التوابع (Accessors)
     */
    
    public function getStatusTextAttribute()
    {
        $statuses = [
            'active' => 'نشط',
            'damaged' => 'تالف',
            'lost' => 'مفقود',
            'maintenance' => 'تحت الصيانة',
        ];
        
        return $statuses[$this->status] ?? 'غير معروف';
    }
    
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'active' => '<span class="badge bg-success">نشط</span>',
            'damaged' => '<span class="badge bg-danger">تالف</span>',
            'lost' => '<span class="badge bg-dark">مفقود</span>',
            'maintenance' => '<span class="badge bg-warning">صيانة</span>',
        ];
        
        return $badges[$this->status] ?? '<span class="badge bg-secondary">غير معروف</span>';
    }
    
    public function getTotalValueAttribute()
    {
        return $this->value ? $this->value * $this->quantity : 0;
    }
    
    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'بدون فئة';
    }
    
    public function getContainerNameAttribute()
    {
        return $this->container ? $this->container->name : 'غير معين';
    }
    
    public function getContainerCodeAttribute()
    {
        return $this->container ? $this->container->code : 'N/A';
    }
    
    public function getPurchaseDateFormattedAttribute()
    {
        return $this->purchase_date ? $this->purchase_date->format('Y-m-d') : 'غير محدد';
    }

    /**
     * التوابع (Mutators)
     */
    
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucfirst($value);
    }
    
    public function setBarcodeAttribute($value)
    {
        $this->attributes['barcode'] = $value ? strtoupper($value) : null;
    }
    
    public function setSpecificationsAttribute($value)
    {
        $this->attributes['specifications'] = $value ?: null;
    }

    /**
     * طرق مساعدة
     */
    
    public function isActive()
    {
        return $this->status === 'active';
    }
    
    public function isDamaged()
    {
        return $this->status === 'damaged';
    }
    
    public function isLost()
    {
        return $this->status === 'lost';
    }
    
    public function needsMaintenance()
    {
        return $this->status === 'maintenance';
    }
    
    public function transferTo($containerId, $reason = null, $notes = null)
    {
        $transfer = ContentTransfer::create([
            'item_id' => $this->id,
            'from_container' => $this->container_id,
            'to_container' => $containerId,
            'transfer_date' => now(),
            'transferred_by' => auth()->id(),
            'transfer_reason' => $reason,
            'notes' => $notes,
        ]);
        
        $this->update(['container_id' => $containerId]);
        
        return $transfer;
    }
    
    public function markAsDamaged($notes = null)
    {
        $this->update([
            'status' => 'damaged',
            'notes' => $notes ? $this->notes . "\n\n" . now()->format('Y-m-d') . ": " . $notes : $this->notes,
        ]);
    }
    
    public function markAsLost($notes = null)
    {
        $this->update([
            'status' => 'lost',
            'notes' => $notes ? $this->notes . "\n\n" . now()->format('Y-m-d') . ": " . $notes : $this->notes,
        ]);
    }
    
    public function repair($notes = null)
    {
        $this->update([
            'status' => 'active',
            'notes' => $notes ? $this->notes . "\n\n" . now()->format('Y-m-d') . ": تم الإصلاح - " . $notes : $this->notes,
        ]);
    }
    
    /**
 * الحصول على أول صورة من مصفوفة الصور
 */
public function getFirstImageAttribute()
{
    if (empty($this->images)) {
        return null;
    }
    
    // إذا كانت مصفوفة
    if (is_array($this->images)) {
        return !empty($this->images[0]) ? $this->images[0] : null;
    }
    
    // إذا كانت سلسلة JSON
    if (is_string($this->images)) {
        $decoded = json_decode($this->images, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return !empty($decoded[0]) ? $decoded[0] : null;
        }
        return $this->images;
    }
    
    return null;
}

/**
 * الحصول على جميع الصور كـ مصفوفة
 */
public function getImagesArrayAttribute()
{
    if (empty($this->images)) {
        return [];
    }
    
    if (is_array($this->images)) {
        return $this->images;
    }
    
    if (is_string($this->images)) {
        $decoded = json_decode($this->images, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
        return [$this->images];
    }
    
    return [];
}

/**
 * الحصول على عدد الصور
 */
public function getImagesCountAttribute()
{
    return count($this->images_array);
}
}