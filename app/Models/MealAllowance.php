<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealAllowance extends Model
{
    use HasFactory;

    protected $table = 'meal_allowances';

    protected $fillable = [
        'employee_id',
        'project_id',
        'department_id',
        'date',
        'amount',
        'is_paid',
        'notes',
        'created_by'
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
        'is_paid' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * العلاقات
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * علاقة الصرف (واحد إلى واحد مع تفاصيل الصرف)
     */
    public function paymentDetail()
    {
        return $this->hasOne(MealAllowancePaymentDetail::class, 'allowance_id');
    }

    /**
     * سكوب للبحث عن الموظفين الذين لم يصرف لهم في فترة معينة
     */
    public function scopeUnpaid($query)
    {
        return $query->where('is_paid', false);
    }

    /**
     * سكوب للبحث عن الموظفين الذين صرف لهم
     */
    public function scopePaid($query)
    {
        return $query->where('is_paid', true);
    }

    /**
     * سكوب للفلترة حسب الفترة
     */
    public function scopeBetweenDates($query, $from, $to)
    {
        return $query->whereBetween('date', [$from, $to]);
    }

    /**
     * سكوب للفلترة حسب المشروع
     */
    public function scopeByProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    /**
     * سكوب للفلترة حسب القسم
     */
    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * الحصول على آخر قيمة مدخلة لمشروع وقسم معين
     */
    public static function getLastAmount($projectId, $departmentId = null)
    {
        $query = self::where('project_id', $projectId);
        
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }
        
        $last = $query->latest('created_at')->first();
        
        return $last ? $last->amount : 0;
    }
}