<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'candidate_type','project_id', 'phone',         
        'passport_number',  'department_id', 'job_title',
        'expected_salary', 'currency', 'source', 'referred_by',
        'cv_path', 'notes', 'photo', 
        'offer_date', 'offer_number','old_employee_id',
        'offer_status', 'rejection_reason',
        'expected_arrival_date', 'arrival_status'
    ];

    protected $casts = [
        'offer_date' => 'date',
        'expected_arrival_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // الحصول على المرحلة الحالية
    public function getCurrentStepAttribute()
    {
        if ($this->arrival_status === 'arrived') {
            return 5; // تم الوصول
        }
        
        if ($this->expected_arrival_date) {
            return 4; // تم تحديد تاريخ الوصول
        }
        
        if ($this->offer_status === 'accepted') {
            return 3; // تم قبول العرض
        }
        
        if ($this->offer_status === 'rejected') {
            return -1; // مرفوض
        }
        
        if ($this->offer_date) {
            return 2; // تم إنشاء العرض
        }
        
        return 1; // بيانات أساسية فقط
    }

    public function getStepTextAttribute()
    {
        $steps = [
            1 => '📝 بيانات أساسية',
            2 => '📄 عرض الوظيفة',
            3 => '✅ قبول العرض',
            4 => '📅 تاريخ الوصول',
            5 => '🚀 تم الوصول',
            -1 => '❌ مرفوض'
        ];
        return $steps[$this->current_step] ?? '';
    }

    public function getStatusTextAttribute()
    {
        $statuses = [
            'pending' => 'في انتظار القبول',
            'accepted' => 'تم القبول',
            'rejected' => 'مرفوض'
        ];
        return $statuses[$this->offer_status] ?? $this->offer_status;
    }

    public function getStatusColorAttribute()
    {
        return [
            'pending' => 'warning',
            'accepted' => 'success',
            'rejected' => 'danger'
        ][$this->offer_status] ?? 'secondary';
    }

    public function getArrivalStatusTextAttribute()
    {
        return [
            'pending' => 'في انتظار الوصول',
            'arrived' => 'تم الوصول'
        ][$this->arrival_status] ?? $this->arrival_status;
    }

    public function canMarkArrived()
    {
        if ($this->arrival_status === 'arrived') return false;
        if (!$this->expected_arrival_date) return false;
        return \Carbon\Carbon::parse($this->expected_arrival_date)->lte(\Carbon\Carbon::today());
    }

    // إنشاء رقم عرض تلقائي
    public static function generateOfferNumber()
    {
        $year = date('Y');
        $last = self::whereYear('created_at', $year)->count() + 1;
        return 'OFFER-' . $year . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }
}