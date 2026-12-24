<?php

namespace App\Models\ContainerSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentTransfer extends Model
{
    use HasFactory;

    protected $table = 'content_transfers';
    
    protected $fillable = [
        'item_id',
        'from_container',
        'to_container',
        'transfer_date',
        'transferred_by',
        'notes',
        'transfer_reason',
    ];

    protected $casts = [
        'transfer_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * العلاقات
     */
    
    // العنصر المنقول
    public function item()
    {
        return $this->belongsTo(ContainerContent::class, 'item_id');
    }
    
    // الحاوية المصدر
    public function fromContainer()
    {
        return $this->belongsTo(Container::class, 'from_container');
    }
    
    // الحاوية الهدف
    public function toContainer()
    {
        return $this->belongsTo(Container::class, 'to_container');
    }
    
    // المستخدم الذي قام بالنقل
    public function transferredBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'transferred_by');
    }

    /**
     * النطاقات (Scopes)
     */
    
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('transfer_date', '>=', now()->subDays($days));
    }
    
    public function scopeByItem($query, $itemId)
    {
        return $query->where('item_id', $itemId);
    }
    
    public function scopeByFromContainer($query, $containerId)
    {
        return $query->where('from_container', $containerId);
    }
    
    public function scopeByToContainer($query, $containerId)
    {
        return $query->where('to_container', $containerId);
    }
    
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transfer_date', [$startDate, $endDate]);
    }
    
    public function scopeByTransferredBy($query, $userId)
    {
        return $query->where('transferred_by', $userId);
    }

    /**
     * التوابع (Accessors)
     */
    
    public function getTransferDateFormattedAttribute()
    {
        return $this->transfer_date ? $this->transfer_date->format('Y-m-d') : 'غير محدد';
    }
    
    public function getItemNameAttribute()
    {
        return $this->item ? $this->item->name : 'عنصر محذوف';
    }
    
    public function getFromContainerNameAttribute()
    {
        return $this->fromContainer ? $this->fromContainer->name : 'حاوية محذوفة';
    }
    
    public function getToContainerNameAttribute()
    {
        return $this->toContainer ? $this->toContainer->name : 'حاوية محذوفة';
    }
    
    public function getTransferredByNameAttribute()
    {
        return $this->transferredBy ? $this->transferredBy->name : 'مستخدم غير معروف';
    }
    
    public function getReasonTextAttribute()
    {
        $reasons = [
            'relocation' => 'نقل موقع',
            'maintenance' => 'صيانة',
            'repair' => 'إصلاح',
            'inventory' => 'جرد',
            'project_change' => 'تغيير مشروع',
            'other' => 'أخرى',
        ];
        
        return $reasons[$this->transfer_reason] ?? $this->transfer_reason;
    }
    
    public function getIsRecentAttribute()
    {
        return $this->transfer_date && $this->transfer_date->diffInDays(now(), true) <= 7;
    }

    /**
     * التوابع (Mutators)
     */
    
    public function setTransferReasonAttribute($value)
    {
        $this->attributes['transfer_reason'] = $value ?: null;
    }
    
    public function setNotesAttribute($value)
    {
        $this->attributes['notes'] = $value ?: null;
    }

    /**
     * طرق مساعدة
     */
    
    public function isSameDayTransfer()
    {
        return $this->created_at && $this->created_at->isSameDay($this->transfer_date);
    }
    
    public function revertTransfer()
    {
        if ($this->item && $this->fromContainer && $this->toContainer) {
            // إنشاء نقل عكسي
            $reverseTransfer = ContentTransfer::create([
                'item_id' => $this->item_id,
                'from_container' => $this->to_container,
                'to_container' => $this->from_container,
                'transfer_date' => now(),
                'transferred_by' => auth()->id(),
                'transfer_reason' => 'revert_' . $this->transfer_reason,
                'notes' => 'تراجع عن النقل السابق بتاريخ ' . $this->transfer_date->format('Y-m-d'),
            ]);
            
            // إرجاع العنصر إلى الحاوية الأصلية
            $this->item->update(['container_id' => $this->from_container]);
            
            return $reverseTransfer;
        }
        
        return false;
    }
    
    public function getTransferDirection()
    {
        if (!$this->fromContainer || !$this->toContainer) {
            return 'غير معروف';
        }
        
        $fromProject = $this->fromContainer->currentProject;
        $toProject = $this->toContainer->currentProject;
        
        if ($fromProject && $toProject && $fromProject->id != $toProject->id) {
            return "من {$fromProject->name} إلى {$toProject->name}";
        }
        
        return "نقل داخلي";
    }
}