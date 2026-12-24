<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Housing extends Model
{
    protected $table = 'housing';

    protected $fillable = [
        'name',
        'project_id',
        'total_apartments',
        'details',
        'notes',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'total_apartments' => 'integer',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function apartments(): HasMany
    {
        return $this->hasMany(HousingApartment::class);
    }

    /**
     * ✅ تعديل العلاقة: تحديد اسم العمود بالضبط
     */
    public function rooms(): HasManyThrough
    {
        return $this->hasManyThrough(
            HousingRoom::class,
            HousingApartment::class,
            'housing_id', // foreign key on housing_apartments
            'apartment_id', // foreign key on housing_rooms ✅ ده الصح
            'id', // local key on housing
            'id' // local key on housing_apartments
        );
    }

    public function getTotalEmployeesAttribute(): int
    {
        return $this->rooms()->sum('current_occupancy');
    }

    public function getTotalRoomsAttribute(): int
    {
        return $this->rooms()->where('is_active', true)->count();
    }

    public function getOccupiedRoomsAttribute(): int
    {
        return $this->rooms()
            ->where('is_active', true)
            ->where('current_occupancy', '>', 0)
            ->count();
    }

    public function getVacantRoomsAttribute(): int
    {
        return $this->total_rooms - $this->occupied_rooms;
    }

    public function getOccupancyRateAttribute(): float
    {
        $total = $this->total_rooms;
        if ($total == 0) return 0;
        return round(($this->occupied_rooms / $total) * 100, 1);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }
}