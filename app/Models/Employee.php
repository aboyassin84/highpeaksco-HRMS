<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;


class Employee extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'metadata' => 'array',
        'census_card_issue_date' => 'date',
        'work_end_date' => 'date',
    ];

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }
    
     // علاقة مع مستخدم الإنشاء
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // علاقة مع مستخدم التحديث
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    /**
     * Calculate daily rate (salary / 30).
     *
     * @return float
     */
    public function getDailyRate()
    {
        return $this->base_salary / 30;
    }

    /**
     * Calculate hourly rate (daily rate / shift hours).
     *
     * @return float|null
     */
    public function getHourlyRate()
    {
        if ($this->shift && $this->shift->hours > 0) {
            return $this->getDailyRate() / $this->shift->hours;
        }
        return null; // Return null if no shift is associated or shift hours are 0
    }
    
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'employee_id');
    }
    
    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class);
    }

    public function penalties()
    {
        return $this->hasMany(EmployeePenalty::class, 'employee_id');
    }

    public function bonuses()
    {
        return $this->hasMany(EmployeeBonus::class, 'employee_id');
    }
    
    public function allowances()
    {
        return $this->hasMany(Allowance::class, 'employee_id');
    }
    
    public function advances()
    {
        return $this->hasMany(Advance::class, 'employee_id');
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function advanceDeductions()
    {
        return $this->hasMany(AdvanceDeduction::class);
    }

    // حساب رصيد الإجازات المتبقي
    public function getRemainingLeavesAttribute()
    {
        $approvedLeaveDays = $this->leaveRequests()
            ->where('status', 'approved')
            ->where('type', 'annual') // فقط الإجازات السنوية تؤثر على الرصيد
            ->get()
            ->sum(function ($leaveRequest) {
                return $leaveRequest->leave_days;
            });

        return max(0, $this->annual_leaves - $approvedLeaveDays);
    }
    
    // 🔥🔥🔥 السيارات - العلاقات المطلوبة للنظام الجديد 🔥🔥🔥
    
    // العلاقة مع جدول الربط
    public function vehicleAssignments()
    {
        return $this->hasMany(VehicleAssignment::class);
    }

    // الحصول على السيارات الحالية (النشطة)
    public function currentVehicles()
    {
        return $this->hasMany(VehicleAssignment::class)
                    ->whereNull('return_date')
                    ->with('vehicle');
    }

    // 🔥 العلاقة الجديدة المطلوبة: التعيينات النشطة فقط (بدون with)
    public function currentAssignments()
    {
        return $this->hasMany(VehicleAssignment::class)
                    ->whereNull('return_date');
    }

    // الحصول على جميع السيارات (التاريخية والحالية)
    public function allVehicles()
    {
        return $this->hasMany(VehicleAssignment::class)->with('vehicle');
    }

    // الحصول على السيارة الحالية (إذا كان لديه سيارة واحدة فقط)
    public function currentVehicle()
    {
        return $this->hasOne(VehicleAssignment::class)
                    ->whereNull('return_date')
                    ->with('vehicle')
                    ->latest();
    }

    // التحقق إذا كان الموظف لديه سيارة حالياً
    public function getHasVehicleAttribute()
    {
        return $this->currentVehicles()->exists();
    }

    // الحصول على عدد السيارات الحالية
    public function getCurrentVehiclesCountAttribute()
    {
        return $this->currentVehicles()->count();
    }
    
    // 🔥 خاصية جديدة للتحقق من توفر الموظف لاستلام سيارة
    public function getCanReceiveVehicleAttribute()
    {
        return $this->is_active; // يمكن إضافة شروط أخرى إذا needed
    }
    
    
    
    // العلاقة مع الشفرات
    public function simCards()
    {
        return $this->hasMany(SimCard::class);
    }

    // الحصول على الشريحة النشطة الحالية
    public function getActiveSimCardAttribute()
    {
        return $this->simCards()->where('is_active', true)->first();
    }
    
    
    
    
    /**
     * العلاقة مع سجلات الإضافي
     */
    public function overtimeRecords(): HasMany
    {
        return $this->hasMany(OvertimeRecord::class);
    }

    /**
     * العلاقة مع سجلات الإضافي فقط (بدون المكافآت)
     */
    public function overtimeHours(): HasMany
    {
        return $this->hasMany(OvertimeRecord::class)->where('has_bonus', false);
    }

    /**
     * العلاقة مع سجلات المكافآت فقط
     */
    public function overbonuses(): HasMany
    {
        return $this->hasMany(OvertimeRecord::class)->where('has_bonus', true);
    }

    /**
     * الحصول على إجمالي ساعات الإضافي لشهر معين
     */
    public function getOvertimeForMonth($year, $month)
    {
        return $this->overtimeHours()
                    ->whereYear('overtime_month', $year)
                    ->whereMonth('overtime_month', $month)
                    ->first();
    }

    /**
     * الحصول على المكافآت لشهر معين
     */
    public function getBonusesForMonth($year, $month)
    {
        return $this->bonuses()
                    ->whereYear('overtime_month', $year)
                    ->whereMonth('overtime_month', $month)
                    ->get();
    }

    /**
     * الحصول على إجمالي ساعات الإضافي
     */
    public function getTotalOvertimeHoursAttribute()
    {
        return $this->overtimeHours()->sum('total_overtime_hours');
    }

    /**
     * الحصول على إجمالي المكافآت
     */
    public function getTotalBonusesAttribute()
    {
        return $this->bonuses()->sum('bonus_amount');
    }
    
    public function payrollSnapshots()
{
    return $this->hasMany(PayrollEmployeeSnapshot::class);
}

public function approvedPayrolls()
{
    return $this->hasManyThrough(
        PayrollApproval::class,
        PayrollEmployeeSnapshot::class,
        'employee_id',   // Foreign key on payroll_employee_snapshots table
        'id',            // Foreign key on payroll_approvals table
        'id',            // Local key on employees table
        'payroll_approval_id' // Local key on payroll_employee_snapshots table
    );
}

// في App\Models\Employee.php
public function interruptions()
{
    return $this->hasMany(EmploymentInterruption::class);
}

public function getCurrentBreakAttribute()
{
    return $this->interruptions()->open()->first();
}

public function getBreakHistoryAttribute()
{
    return $this->interruptions()->closed()->orderBy('break_start_date', 'desc')->get();
}

    // دالة لإنشاء thumbnail للصورة
    public function createThumbnail($path, $width = 100, $height = 100)
    {
        if (Storage::exists($path)) {
            $fullPath = Storage::path($path);
            $pathInfo = pathinfo($path);
            
            $thumbnailPath = 'thumbnails/' . $pathInfo['filename'] . '_100x100.' . $pathInfo['extension'];
            
            // إنشاء thumbnail إذا لم يكن موجوداً
            if (!Storage::exists($thumbnailPath)) {
                Storage::makeDirectory('thumbnails');
                Image::fromPath($fullPath)
                    ->cover($width, $height)
                    ->quality(60)
                    ->storeAs('thumbnails', $pathInfo['filename'] . '_100x100.' . $pathInfo['extension']);
            }
            
            return $thumbnailPath;
        }
        
        return $path;
    }
    
    // دالة للحصول على رابط الصورة المصغرة
    public function getThumbnailUrl($width = 100, $height = 100)
    {
        if ($this->photo) {
            // تحقق مما إذا كانت الصورة المصغرة موجودة
            $pathInfo = pathinfo($this->photo);
            $thumbnailPath = 'thumbnails/' . $pathInfo['filename'] . '_' . $width . 'x' . $height . '.' . $pathInfo['extension'];
            
            if (Storage::exists($thumbnailPath)) {
                return Storage::url($thumbnailPath);
            }
            
            // إذا لم تكن موجودة، أنشئها
            $newThumbnailPath = $this->createThumbnail($this->photo, $width, $height);
            return Storage::url($newThumbnailPath);
        }
        
        // صورة افتراضية إذا لم تكن هناك صورة
        return asset('img/default-avatar.png');
    }


    // Cache الصور المصغرة
    public function getCachedThumbnailUrl($width = 100, $height = 100)
    {
        $cacheKey = "employee_thumbnail_{$this->id}_{$width}x{$height}";
        
        return Cache::remember($cacheKey, now()->addDays(7), function () use ($width, $height) {
            return $this->getThumbnailUrl($width, $height);
        });
    }
    
// إضافة العلاقة مع التقييمات
public function performanceReviews()
{
    return $this->hasMany(PerformanceReview::class, 'employee_id');
}

public function givenReviews()
{
    return $this->hasMany(PerformanceReview::class, 'reviewer_id');
}


// في app/Models/Employee.php

public function annualLeaveBalances()
{
    return $this->hasMany(AnnualLeaveBalance::class);
}

public function annualLeaveTransactions()
{
    return $this->hasMany(AnnualLeaveTransaction::class);
}

public function getCurrentAnnualLeaveBalanceAttribute()
{
    return $this->annualLeaveBalances()
        ->where('is_settled', false)
        ->orderBy('start_date', 'desc')
        ->first();
}

public function getTotalAnnualLeaveEarnedAttribute()
{
    return $this->annualLeaveBalances()->sum('total_earned');
}

public function getTotalAnnualLeaveUsedAttribute()
{
    return $this->annualLeaveBalances()->sum('used_days');
}

public function getTotalAnnualLeaveRemainingAttribute()
{
    return $this->annualLeaveBalances()->sum('remaining_days');
}

public function getTotalAnnualLeaveSettledAttribute()
{
    return $this->annualLeaveBalances()->sum('settled_days');
}

public function getIsAnyAnnualLeaveSettledAttribute()
{
    return $this->annualLeaveBalances()->where('is_settled', true)->exists();
}

public function contracts()
{
    return $this->hasMany(EmployeeContract::class)->orderBy('start_date', 'asc');
}

public function activeContract()
{
    return $this->hasOne(EmployeeContract::class)->where('is_active', true);
}

// app/Models/Employee.php
public function trainings()
{
    return $this->hasMany(EmployeeTraining::class);
}

public function currentTraining()
{
    return $this->hasOne(EmployeeTraining::class)->latest();
}

// في App\Models\Employee.php

// إضافة هذه الدوال
public function getReferenceNumberAttribute()
{
    if ($this->metadata && isset($this->metadata['reference_number'])) {
        return $this->metadata['reference_number'];
    }
    return null;
}

public function setReferenceNumberAttribute($value)
{
    $metadata = $this->metadata ?? [];
    $metadata['reference_number'] = $value;
    $this->metadata = $metadata;
}

// =============================================
// علاقات السكن
// =============================================

/**
 * سكن الموظف الحالي (نشط)
 */
public function employeeHousing()
{
    return $this->hasMany(EmployeeHousing::class)->where('is_active', true);
}

/**
 * السكن الحالي للموظف (سجل واحد نشط)
 */
public function currentHousing()
{
    return $this->hasOne(EmployeeHousing::class)->where('is_active', true);
}

/**
 * الغرفة الحالية للموظف
 */
public function currentRoom()
{
    return $this->hasOneThrough(
        HousingRoom::class,
        EmployeeHousing::class,
        'employee_id', // foreign key on employee_housing
        'id',          // foreign key on housing_rooms
        'id',          // local key on employees
        'room_id'      // local key on employee_housing
    )->where('employee_housing.is_active', true);
}

/**
 * الشقة الحالية للموظف
 */
public function currentApartment()
{
    return $this->hasOneThrough(
        HousingApartment::class,
        EmployeeHousing::class,
        'employee_id',
        'id',
        'id',
        'room_id'
    )->where('employee_housing.is_active', true);
}

/**
 * جميع سجلات سكن الموظف (التاريخي)
 */
public function allEmployeeHousing()
{
    return $this->hasMany(EmployeeHousing::class);
}

/**
 * سجل النقلات الخاصة بالموظف
 */
public function housingTransfers()
{
    return $this->hasMany(HousingTransfer::class);
}

/**
 * هل الموظف مسكن حالياً؟
 */
public function getIsHousedAttribute(): bool
{
    return $this->employeeHousing()->where('is_active', true)->exists();
}

/**
 * سجل تغييرات الموظف (تاريخ العودة للعمل، الترقيات، إلخ)
 */
public function histories()
{
    return $this->hasMany(EmployeeHistory::class);
}

/**
 * آخر تاريخ عودة للعمل (Accessor جاهز للاستخدام)
 */
public function getReturnToWorkDateAttribute()
{
    $lastReturn = $this->histories()
        ->where('change_type', 'work_return')
        ->orderBy('change_date', 'desc')
        ->orderBy('id', 'desc')
        ->first();

    return $lastReturn ? $lastReturn->change_date : null;
}


// app/Models/Employee.php
public function emergencyContact()
{
    return $this->hasOne(EmployeeEmergencyContact::class);
}

    }