<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description'
    ];

    /**
     * العلاقة مع أعضاء مجلس الإدارة
     */
    public function boardMembers()
    {
        return $this->hasMany(BoardMember::class);
    }
}