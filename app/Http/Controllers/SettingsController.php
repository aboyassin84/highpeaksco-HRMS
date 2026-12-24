<?php

namespace App\Http\Controllers;

use App\Models\Penalty;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

/**
 * وحدة تحكم لإدارة إعدادات النظام (مكافآت، جزاءات، إجازات، إلخ).
 */
class SettingsController extends Controller
{
    /**
     * عرض صفحة إعدادات النظام.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $penalties = Penalty::all();
        return view('settings', compact('penalties'));
    }

    /**
     * تحديث الإعدادات الأساسية بناءً على بيانات النموذج.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'enable_overtime_bonus' => 'sometimes|in:true',
            'overtime_multiplier' => 'sometimes|in:0.5,1,1.5,2',
            'enable_holiday_bonus' => 'sometimes|in:true',
            'holiday_multiplier' => 'sometimes|in:0.5,1,1.5,2',
            'enable_penalties' => 'sometimes|in:true',
            'penalty_multiplier' => 'sometimes|in:0.5,1,1.5,2',
            'weekly_holiday' => 'sometimes|in:Saturday,Sunday,Monday,Tuesday,Wednesday,Thursday,Friday',
            'absence_deduction' => 'sometimes|in:0.5,1,1.5,2',
            'enable_late_penalties' => 'sometimes|in:true', // إضافة التحقق
        ]);

        $settings = [
            'enable_overtime_bonus' => $request->has('enable_overtime_bonus') ? 'true' : 'false',
            'overtime_multiplier' => $request->input('overtime_multiplier', Setting::getOvertimeMultiplier()),
            'enable_holiday_bonus' => $request->has('enable_holiday_bonus') ? 'true' : 'false',
            'holiday_multiplier' => $request->input('holiday_multiplier', Setting::getHolidayMultiplier()),
            'enable_penalties' => $request->has('enable_penalties') ? 'true' : 'false',
            'penalty_multiplier' => $request->input('penalty_multiplier', Setting::getPenaltyMultiplier()),
            'weekly_holiday' => $request->input('weekly_holiday', Setting::getWeeklyHoliday()),
            'absence_deduction' => $request->input('absence_deduction', Setting::getAbsenceDeduction()),
            'enable_late_penalties' => $request->has('enable_late_penalties') ? 'true' : 'false', // إضافة الإعداد
        ];

        foreach ($settings as $key => $value) {
            try {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );

                // تسجيل التغيير في Log
                if ($key === 'enable_late_penalties') {
                    Log::info("تم تحديث إعداد خصومات التأخير: {$value}", [
                        'user_id' => Auth::id(),
                        'user_name' => Auth::user()->name ?? 'غير معروف',
                    ]);
                }
            } catch (\Exception $e) {
                Log::error("فشل تحديث الإعداد: {$key}", [
                    'value' => $value,
                    'error' => $e->getMessage(),
                ]);
                return redirect()->route('settings.index')->with('error', "فشل تحديث إعداد: {$key}");
            }
        }

        Log::info('تم تحديث الإعدادات الأساسية', $settings);

        return redirect()->route('settings.index')->with('success', 'تم تحديث الإعدادات بنجاح');
    }

    /**
     * تحديث سياسة الجزاءات التراكمية.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePenaltyPolicy(Request $request)
    {
        $validated = $request->validate([
            'penalty_policy' => 'required|in:delete,keep',
        ]);

        try {
            Setting::updateOrCreate(
                ['key' => 'penalty_policy'],
                ['value' => $request->input('penalty_policy')]
            );
        } catch (\Exception $e) {
            Log::error('فشل تحديث سياسة الجزاءات التراكمية', [
                'penalty_policy' => $request->input('penalty_policy'),
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('settings.index')->with('error', 'فشل تحديث سياسة الجزاءات');
        }

        Log::info('تم تحديث سياسة الجزاءات التراكمية', [
            'penalty_policy' => $request->input('penalty_policy'),
        ]);

        return redirect()->route('settings.index')->with('success', 'تم تحديث سياسة الجزاءات التراكمية بنجاح');
    }

    /**
     * إعادة ضبط الإعدادات إلى القيم الافتراضية.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reset(Request $request)
    {
        $defaultSettings = [
            'enable_overtime_bonus' => 'true',
            'overtime_multiplier' => '1',
            'enable_holiday_bonus' => 'true',
            'holiday_multiplier' => '1',
            'enable_penalties' => 'true',
            'penalty_multiplier' => '1',
            'weekly_holiday' => 'Friday',
            'penalty_policy' => 'delete',
            'absence_deduction' => '1',
            'enable_late_penalties' => 'true', // إضافة الإعداد
        ];

        foreach ($defaultSettings as $key => $value) {
            try {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            } catch (\Exception $e) {
                Log::error("فشل إعادة ضبط الإعداد: {$key}", [
                    'value' => $value,
                    'error' => $e->getMessage(),
                ]);
                return redirect()->route('settings.index')->with('error', "فشل إعادة ضبط إعداد: {$key}");
            }
        }

        Log::info('تم إعادة ضبط الإعدادات إلى القيم الافتراضية', $defaultSettings);

        return redirect()->route('settings.index')->with('success', 'تم إعادة ضبط الإعدادات بنجاح');
    }

    /**
     * استرجاع جميع الإعدادات بصيغة JSON.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSettings()
    {
        try {
            return response()->json([
                'weekly_holiday' => Setting::getWeeklyHoliday(),
                'overtime_multiplier' => Setting::getOvertimeMultiplier(),
                'holiday_multiplier' => Setting::getHolidayMultiplier(),
                'penalty_multiplier' => Setting::getPenaltyMultiplier(),
                'enable_overtime_bonus' => Setting::isOvertimeBonusEnabled(),
                'enable_holiday_bonus' => Setting::isHolidayBonusEnabled(),
                'enable_penalties' => Setting::isPenaltiesEnabled(),
                'penalty_policy' => Setting::getPenaltyPolicy(),
                'absence_deduction' => Setting::getAbsenceDeduction(), // إضافة absence_deduction
            ], 200);
        } catch (\Exception $e) {
            Log::error('فشل استرجاع الإعدادات', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'فشل استرجاع الإعدادات'], 500);
        }
    }
}