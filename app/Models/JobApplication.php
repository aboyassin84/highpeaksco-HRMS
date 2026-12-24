<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class JobApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'full_name',
        'national_id',
        'phone',
        'email',
        'personal_data',
        'qualification_data',
        'experience_data',
        'employment_data',
        'additional_data',
        'attachments',
        'signed_form_path',     // ✅ إضافة
        'status',
        'employee_id',
        'department_id',
        'project_id',           // ✅ إضافة
        'shift_id',             // ✅ إضافة
        'application_date',
        'hire_date',
        'notes'
    ];

    protected $casts = [
        'personal_data' => 'array',
        'qualification_data' => 'array',
        'experience_data' => 'array',
        'employment_data' => 'array',
        'additional_data' => 'array',
        'attachments' => 'array',
        'application_date' => 'date',
        'hire_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ========== العلاقات ==========
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function documents()
    {
        return $this->hasMany(JobApplicationDocument::class);
    }

    // ========== Accessors ==========
    public function getStatusBadgeAttribute()
    {
        $colors = [
            'جديد' => 'secondary',
            'في انتظار المستندات' => 'warning',
            'تم استلام المستندات' => 'info',
            'تم التعيين' => 'success'
        ];
        
        return $colors[$this->status] ?? 'secondary';
    }

    public function getPersonalDataAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getQualificationDataAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getExperienceDataAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getEmploymentDataAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getAdditionalDataAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    // ========== دوال مساعدة للملفات المرفقة ==========
    public function hasAttachment()
    {
        return !empty($this->attachments) && isset($this->attachments['file_path']);
    }

    public function getAttachmentUrlAttribute()
    {
        if ($this->hasAttachment()) {
            return asset('storage/' . $this->attachments['file_path']);
        }
        return null;
    }

    public function getAttachmentNameAttribute()
    {
        if ($this->hasAttachment()) {
            return $this->attachments['file_name'] ?? 'ملف';
        }
        return null;
    }

    public function getAttachmentSizeAttribute()
    {
        if ($this->hasAttachment() && isset($this->attachments['file_size'])) {
            $size = $this->attachments['file_size'];
            if ($size < 1024) {
                return $size . ' B';
            } elseif ($size < 1048576) {
                return round($size / 1024, 2) . ' KB';
            } else {
                return round($size / 1048576, 2) . ' MB';
            }
        }
        return null;
    }

    public function getAttachmentUploadedAtAttribute()
    {
        if ($this->hasAttachment() && isset($this->attachments['uploaded_at'])) {
            return $this->attachments['uploaded_at'];
        }
        return null;
    }

    public function deleteAttachmentFile()
    {
        if ($this->hasAttachment()) {
            $filePath = $this->attachments['file_path'];
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $this->update(['attachments' => null]);
            return true;
        }
        return false;
    }

    // ========== Helper Methods ==========
    public function getPersonalField($key)
    {
        return $this->personal_data[$key] ?? null;
    }

    public function getQualificationField($key)
    {
        return $this->qualification_data[$key] ?? null;
    }

    public function getExperienceField($key)
    {
        return $this->experience_data[$key] ?? null;
    }

    public function getEmploymentField($key)
    {
        return $this->employment_data[$key] ?? null;
    }

    public function getAdditionalField($key)
    {
        return $this->additional_data[$key] ?? null;
    }

    public function resolvedNationality(): ?string
    {
        $nationality = $this->getPersonalField('nationality');
        if (in_array($nationality, ['أخرى', 'other'], true)) {
            $other = $this->getPersonalField('nationality_other');
            return $other ?: $nationality;
        }

        return $nationality ?: null;
    }

    public function hasMealAllowance(): bool
    {
        return in_array($this->getPersonalField('has_meal'), [1, '1', true, 'yes', 'نعم'], true);
    }

    // ========== Scopes ==========
    public function scopeNew($query)
    {
        return $query->where('status', 'جديد');
    }

    public function scopeWaitingDocuments($query)
    {
        return $query->where('status', 'في انتظار المستندات');
    }

    public function scopeDocumentsReceived($query)
    {
        return $query->where('status', 'تم استلام المستندات');
    }

    public function scopeHired($query)
    {
        return $query->where('status', 'تم التعيين');
    }

    public function scopeSearch($query, $term)
    {
        return $query->where('full_name', 'LIKE', "%{$term}%")
            ->orWhere('national_id', 'LIKE', "%{$term}%")
            ->orWhere('phone', 'LIKE', "%{$term}%")
            ->orWhere('email', 'LIKE', "%{$term}%");
    }
}