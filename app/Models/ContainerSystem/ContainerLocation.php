<?php

namespace App\Models\ContainerSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContainerLocation extends Model
{
    use HasFactory;

    protected $table = 'container_locations';
    
    protected $fillable = [
        'container_id',
        'project_id',
        'start_date',
        'end_date',
        'location_details',
        'notes',
        'previous_location',
        'next_location',
        'moved_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * العلاقات
     */
    
    // الحاوية
    public function container()
    {
        return $this->belongsTo(Container::class, 'container_id');
    }
    
    // المشروع
    public function project()
    {
        return $this->belongsTo(\App\Models\Project::class, 'project_id');
    }
    
    // المستخدم الذي قام بالنقل
    public function movedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'moved_by');
    }

    /**
     * النطاقات (Scopes)
     */
    
    public function scopeCurrent($query)
    {
        return $query->whereNull('end_date');
    }
    
    public function scopeHistorical($query)
    {
        return $query->whereNotNull('end_date');
    }
    
    public function scopeByProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }
    
    public function scopeByContainer($query, $containerId)
    {
        return $query->where('container_id', $containerId);
    }
    
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->where(function($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
              ->orWhereBetween('end_date', [$startDate, $endDate])
              ->orWhere(function($q2) use ($startDate, $endDate) {
                  $q2->where('start_date', '<=', $startDate)
                     ->where(function($q3) use ($endDate) {
                         $q3->whereNull('end_date')
                            ->orWhere('end_date', '>=', $endDate);
                     });
              });
        });
    }

    /**
     * التوابع (Accessors)
     */
    
    public function getDurationAttribute()
    {
        $endDate = $this->end_date ?: now();
        $startDate = $this->start_date;
        
        if (!$startDate) {
            return 'غير محدد';
        }
        
        $diff = $startDate->diff($endDate);
        
        if ($diff->y > 0) {
            return $diff->y . ' سنة ' . ($diff->m > 0 ? $diff->m . ' شهر' : '');
        } elseif ($diff->m > 0) {
            return $diff->m . ' شهر ' . ($diff->d > 0 ? $diff->d . ' يوم' : '');
        } else {
            return $diff->d . ' يوم';
        }
    }
    
    public function getIsCurrentAttribute()
    {
        return is_null($this->end_date);
    }
    
    public function getStatusAttribute()
    {
        return $this->is_current ? 'حالي' : 'سابق';
    }
    
    public function getStatusBadgeAttribute()
    {
        if ($this->is_current) {
            return '<span class="badge bg-success">حالي</span>';
        } else {
            return '<span class="badge bg-secondary">سابق</span>';
        }
    }
    
    public function getProjectNameAttribute()
    {
        return $this->project ? $this->project->name : 'غير معين';
    }
    
    public function getContainerNameAttribute()
    {
        return $this->container ? $this->container->name : 'غير معروف';
    }
    
    public function getMovedByNameAttribute()
    {
        return $this->movedBy ? $this->movedBy->name : 'غير معروف';
    }
    
    public function getStartDateFormattedAttribute()
    {
        return $this->start_date ? $this->start_date->format('Y-m-d') : 'غير محدد';
    }
    
    public function getEndDateFormattedAttribute()
    {
        return $this->end_date ? $this->end_date->format('Y-m-d') : 'حتى الآن';
    }

    /**
     * التوابع (Mutators)
     */
    
    public function setLocationDetailsAttribute($value)
    {
        $this->attributes['location_details'] = $value ?: null;
    }
    
    public function setNotesAttribute($value)
    {
        $this->attributes['notes'] = $value ?: null;
    }
    
    public function setPreviousLocationAttribute($value)
    {
        $this->attributes['previous_location'] = $value ?: null;
    }
    
    public function setNextLocationAttribute($value)
    {
        $this->attributes['next_location'] = $value ?: null;
    }

    /**
     * طرق مساعدة
     */
    
    public function close($endDate = null)
    {
        $this->update([
            'end_date' => $endDate ?: now(),
        ]);
    }
    
    public function reopen()
    {
        $this->update([
            'end_date' => null,
        ]);
    }
    
    public function isActiveAt($date)
    {
        if (!$this->start_date) {
            return false;
        }
        
        if ($this->start_date->greaterThan($date)) {
            return false;
        }
        
        if ($this->end_date && $this->end_date->lessThan($date)) {
            return false;
        }
        
        return true;
    }
}