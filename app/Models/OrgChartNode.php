<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrgChartNode extends Model
{
    protected $guarded = [];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function scopeSiblings($query, $parentId)
    {
        if ($parentId) {
            return $query->where('parent_id', $parentId);
        }

        return $query->whereNull('parent_id');
    }

    public function personLabel(): string
    {
        if ($this->employee) {
            return $this->employee->name;
        }

        return $this->person_name ?: 'بدون اسم';
    }
}
