<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    public static function getLateThreshold()
    {
        return self::where('key', 'late_threshold')->first()->value ?? 5;
    }

    public static function getWeeklyHoliday()
    {
        return self::where('key', 'weekly_holiday')->first()->value ?? 'Friday';
    }

    public static function getOvertimeMultiplier()
    {
        return (float) self::where('key', 'overtime_multiplier')->first()->value ?? 1.0;
    }

    public static function getHolidayMultiplier()
    {
        return (float) self::where('key', 'holiday_multiplier')->first()->value ?? 1.0;
    }

    public static function getPenaltyMultiplier()
    {
        return (float) self::where('key', 'penalty_multiplier')->first()->value ?? 1.0;
    }

    public static function getAbsenceDeduction()
    {
        return (int) static::where('key', 'absence_deduction')->first()->value  ?? 1;
    }
    
    public static function isOvertimeBonusEnabled()
    {
        return self::where('key', 'enable_overtime_bonus')->first()->value === 'true';
    }

    public static function isHolidayBonusEnabled()
    {
        return self::where('key', 'enable_holiday_bonus')->first()->value === 'true';
    }

    public static function isPenaltiesEnabled()
    {
        return self::where('key', 'enable_penalties')->first()->value === 'true';
    }

    public static function getPenaltyPolicy()
    {
        return self::where('key', 'penalty_policy')->first()->value ?? 'delete';
    }

    public static function getCumulativePenaltyPeriod()
    {
        return self::where('key', 'cumulative_penalty_period')->first()->value ?? 'monthly';
    }

    /**
     * التحقق مما إذا كانت خصومات التأخير مفعلة.
     *
     * @return bool
     */
    public static function isLatePenaltiesEnabled()
    {
        return self::where('key', 'enable_late_penalties')->value('value') !== 'false';
    }
   
   public static function getSickLeaveDeduction()
{
    return (float) self::where('key', 'sick_leave_deduction')->value('value') ?? 100.0;
}

public static function getUnpaidLeaveDeduction()
{
    return (float) self::where('key', 'unpaid_leave_deduction')->value('value') ?? 100.0;
}
}