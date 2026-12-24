<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeDirectiveFile extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function directive(): BelongsTo
    {
        return $this->belongsTo(EmployeeDirective::class, 'employee_directive_id');
    }

    public function publicUrl(): string
    {
        return asset('public/storage/' . ltrim($this->file_path, '/'));
    }
}
