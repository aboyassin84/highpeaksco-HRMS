<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneratorImage extends Model
{
    use HasFactory;

    protected $fillable = ['generator_id', 'image_path', 'is_primary', 'upload_date', 'description'];

    protected $casts = [
        'is_primary' => 'boolean',
        'upload_date' => 'date',
    ];

    public function generator()
    {
        return $this->belongsTo(Generator::class);
    }
}