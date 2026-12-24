<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyWorkerLog extends Model
{
    use HasFactory;

    protected $table = 'daily_workers_logs';
    
    protected $fillable = [
        'project_id',
        'work_date',
        'worker_count',
        'daily_wage',
        'work_description',
        'total_amount',
        'show_in_payroll'
    ];

    protected $casts = [
        'work_date' => 'date',
        'show_in_payroll' => 'boolean',
        'daily_wage' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];

    // العلاقة مع المشروع
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // حساب الإجمالي تلقائياً
    public static function calculateTotal($workerCount, $dailyWage)
    {
        return $workerCount * $dailyWage;
    }
}