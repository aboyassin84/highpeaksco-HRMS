<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'title',
        'content',
        'recipient',
        'recipient_position',
        'report_date',
        'sender_name',
        'sender_position',
        'signature',
        'status',
        'created_by',
        'project_id'
    ];

    protected $casts = [
        'report_date' => 'date',
    ];

    // علاقة مع المستخدم
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // علاقة مع المشروع
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // توليد رقم التقرير
    public function getReportNumberAttribute()
    {
        return 'RPT-' . date('Y') . '-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }
}