<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory; // ✅ أضف هذا السطر

    // ✅ (اختياري) لو عايز تستخدم guarded
   protected $guarded = [];

    public function users()
    {
        return $this->belongsToMany(User::class, 'permission_user');
    }
}