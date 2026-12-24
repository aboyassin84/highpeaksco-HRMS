<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MixerImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'mixer_id',
        'image_path',
        'is_primary',
        'caption',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function mixer()
    {
        return $this->belongsTo(Mixer::class);
    }
}