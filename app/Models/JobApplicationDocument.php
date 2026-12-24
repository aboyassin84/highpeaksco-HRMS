<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplicationDocument extends Model
{
    protected $fillable = [
        'job_application_id',
        'file_name',
        'file_path',
        'document_type',
        'description',
        'is_signed',
        'is_signed_by_manager', // ✅ إضافة
    ];

    protected $casts = [
        'is_signed' => 'boolean',
        'is_signed_by_manager' => 'boolean',
    ];

    public function jobApplication()
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function getFileUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }

    public function getDocumentTypeLabelAttribute()
    {
        $types = [
            'application_form' => 'نموذج الطلب',
            'id_copy' => 'صورة البطاقة',
            'photo' => 'صورة شخصية',
            'certificate' => 'شهادة علمية',
            'experience' => 'شهادة خبرة',
            'contract' => 'عقد العمل',
            'other' => 'مستندات أخرى'
        ];
        
        return $types[$this->document_type] ?? $this->document_type;
    }
}