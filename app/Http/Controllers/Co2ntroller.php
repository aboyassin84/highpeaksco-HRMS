<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Bonus;
use App\Models\Employee;
use App\Models\EmployeeBonus;
use App\Models\EmployeePenalty;
use App\Models\Holiday;
use App\Models\Penalty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;

class PenaltyBonusController extends Controller
{
    public function index(Request $request)
    {
        $penalties = Penalty::all();
        $bonuses = Bonus::all();
        $employees = Employee::all();

        return view('penalties_bonuses_rules', compact('penalties', 'bonuses', 'employees'));
    }

    public function storePenalty(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'rule_type' => 'required|in:single_late,cumulative_late',
            'late_threshold' => 'required|integer|min:0',
            'late_count' => 'required_if:rule_type,cumulative_late|nullable|integer|min:1|max:10',
            'type' => 'required|in:percentage,fixed,day_deduction',
            'value' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->type === 'percentage' && ($value < 0 || $value > 100)) {
                        $fail('النسبة المئوية يجب أن تكون بين 0 و100.');
                    }
                    if ($request->type === 'day_deduction' && ($value < 0 || $value > 5)) {
                        $fail('عدد الأيام يجب أن يكون بين 0 و5.');
                    }
                    if ($request->type === 'fixed' && $value > 1000) {
                        $fail('المبلغ الثابت يجب ألا يتجاوز 1000 جنيه.');
                    }
                },
            ],
            'description' => 'nullable|string',
        ]);

        try {
            $data = $request->all();
            if ($data['rule_type'] === 'single_late') {
                $data['late_count'] = null;
            }
            Penalty::create($data);
            return Redirect::route('penalties_bonuses.index')->with('success', 'تم إضافة قاعدة الجزاء بنجاح');
        } catch (\Exception $e) {
            Log::error('فشل في تخزين قاعدة الجزاء', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->with('error', 'حدث خطأ أثناء إضافة قاعدة الجزاء');
        }
    }

    public function updatePenalty(Request $request, Penalty $penalty)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'rule_type' => 'required|in:single_late,cumulative_late',
            'late_threshold' => 'required|integer|min:0',
            'late_count' => 'required_if:rule_type,cumulative_late|nullable|integer|min:1|max:10',
            'type' => 'required|in:percentage,fixed,day_deduction',
            'value' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->type === 'percentage' && ($value < 0 || $value > 100)) {
                        $fail('النسبة المئوية يجب أن تكون بين 0 و100.');
                    }
                    if ($request->type === 'day_deduction' && ($value < 0 || $value > 5)) {
                        $fail('عدد الأيام يجب أن يكون بين 0 و5.');
                    }
                    if ($request->type === 'fixed' && $value > 1000) {
                        $fail('المبلغ الثابت يجب ألا يتجاوز 1000 جنيه.');
                    }
                },
            ],
            'description' => 'nullable|string',
        ]);

        try {
            $data = $request->all();
            if ($data['rule_type'] === 'single_late') {
                $data['late_count'] = null;
            }
            $penalty->update($data);
            return Redirect::route('penalties_bonuses.index')->with('success', 'تم تعديل قاعدة الجزاء بنجاح');
        } catch (\Exception $e) {
            Log::error('فشل في تعديل قاعدة الجزاء', [
                'penalty_id' => $penalty->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->with('error', 'حدث خطأ أثناء تعديل قاعدة الجزاء');
        }
    }

    public function destroyPenalty(Penalty $penalty)
    {
        try {
            EmployeePenalty::where('penalty_id', $penalty->id)->delete();
            $penalty->delete();
            return Redirect::route('penalties_bonuses.index')->with('success', 'تم حذف قاعدة الجزاء بنجاح');
        } catch (\Exception $e) {
            Log::error('فشل في حذف قاعدة الجزاء', [
                'penalty_id' => $penalty->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->with('error', 'حدث خطأ أثناء حذف قاعدة الجزاء');
        }
    }

    public function storeBonus(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed,day_bonus',
            'value' => 'required|numeric|min:0',
            'overtime_hours' => 'nullable|numeric|min:0',
            'overtime_rate' => 'nullable|in:1,1.5,2',
            'holiday_bonus_value' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        try {
            Bonus::create($request->all());
            return Redirect::route('penalties_bonuses.index')->with('success', 'تم إضافة قاعدة المكافأة بنجاح');
        } catch (\Exception $e) {
            Log::error('فشل في تخزين قاعدة المكافأة', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return Redirect::back()->with('error', 'حدث خطأ أثناء إضافة قاعدة المكافأة');
        }
    }

    public function updateBonus(Request $request, Bonus $bonus)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed,day_bonus',
            'value' => 'required|numeric|min:0',
            'overtime_hours' => 'nullable|numeric|min:0',
            'overtime_rate' => 'nullable|in:1,1.5,2',
            'holiday_bonus_value' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        try {
            $bonus->update($request->all());
            return Redirect::route('penalties_bonuses.index')->with('success', 'تم تعديل قاعدة المكافأة بنجاح');
        } catch (\Exception $e) {
            Log::error('فشل في تعديل قاعدة المكافأة', [
                'bonus_id' => $bonus->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return Redirect::back()->with('error', 'حدث خطأ أثناء تعديل قاعدة المكافأة');
        }
    }

    public function destroyBonus(Bonus $bonus)
    {
        try {
            EmployeeBonus::where('bonus_id', $bonus->id)->delete();
            $bonus->delete();
            return Redirect::route('penalties_bonuses.index')->with('success', 'تم حذف قاعدة المكافأة بنجاح');
        } catch (\Exception $e) {
            Log::error('فشل في حذف قاعدة المكافأة', [
                'bonus_id' => $bonus->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->with('error', 'حدث خطأ أثناء حذف قاعدة المكافأة');
        }
    }

    public function applyRules(Employee $employee, $startDate, $endDate)
    {
        $dailySalary = $employee->base_salary / 30;
        $hourlyRate = $dailySalary / $this->getShiftHours($employee->shift);
        $penalties = Penalty::all();
        $bonuses = Bonus::all();
        $attendances = $employee->attendances()
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
        $holidays = $employee->holidays()
            ->whereBetween('date', [$startDate, $endDate])
            ->pluck('date')
            ->toArray();

        // جزاءات التأخير الفردي
        foreach ($attendances as $attendance) {
            if (in_array($attendance->date, $holidays)) {
                continue;
            }

            $applicablePenalties = [];
            foreach ($penalties as $penalty) {
                if ($penalty->rule_type === 'single_late' && $attendance->late_minutes >= $penalty->late_threshold) {
                    $amount = $this->calculatePenaltyAmount($penalty, $employee);
                    $applicablePenalties[] = [
                        'penalty' => $penalty,
                        'amount' => $amount,
                    ];
                }
            }

            if (!empty($applicablePenalties)) {
                $highestPenalty = collect($applicablePenalties)->sortByDesc('amount')->first();
                $penalty = $highestPenalty['penalty'];
                $amount = $highestPenalty['amount'];

                $existingPenalty = EmployeePenalty::where('employee_id', $employee->id)
                    ->where('penalty_id', $penalty->id)
                    ->where('attendance_id', $attendance->id)
                    ->exists();

                if (!$existingPenalty) {
                    Log::info('Applying late penalty', [
                        'employee_id' => $employee->id,
                        'penalty_id' => $penalty->id,
                        'amount' => $amount,
                        'date' => $attendance->date,
                        'notes' => "تأخير فردي: {$attendance->late_minutes} دقيقة",
                    ]);

                    EmployeePenalty::create([
                        'employee_id' => $employee->id,
                        'penalty_id' => $penalty->id,
                        'amount' => $amount,
                        'attendance_id' => $attendance->id,
                        'applied_date' => $attendance->date,
                        'notes' => "تأخير فردي: {$attendance->late_minutes} دقيقة",
                    ]);
                }
            }
        }

        // جزاءات التأخيرات التراكمية
        $lateCount = $attendances->where('late_minutes', '>=', 10)->count();
        foreach ($penalties as $penalty) {
            if ($penalty->rule_type === 'cumulative_late' && $lateCount >= $penalty->late_count) {
                $existingPenalty = EmployeePenalty::where('employee_id', $employee->id)
                    ->where('penalty_id', $penalty->id)
                    ->whereMonth('applied_date', Carbon::parse($endDate)->month)
                    ->exists();

                if ($existingPenalty) {
                    continue;
                }

                $amount = $this->calculatePenaltyAmount($penalty, $employee);

                Log::info('Applying cumulative late penalty', [
                    'employee_id' => $employee->id,
                    'penalty_id' => $penalty->id,
                    'amount' => $amount,
                    'late_count' => $lateCount,
                    'date' => $endDate,
                ]);

                EmployeePenalty::create([
                    'employee_id' => $employee->id,
                    'penalty_id' => $penalty->id,
                    'amount' => $amount,
                    'applied_date' => $endDate,
                    'notes' => "تأخيرات تراكمية: {$lateCount} مرات",
                ]);
            }
        }

        // جزاءات الانصراف المبكر
        foreach ($attendances as $attendance) {
            if (in_array($attendance->date, $holidays)) {
                continue;
            }

            if ($attendance->check_in && $attendance->check_out) {
                $checkIn = Carbon::parse($attendance->check_in);
                $checkOut = Carbon::parse($attendance->check_out);
                $shiftStart = Carbon::parse($employee->shift->start_time ?? '08:00:00');
                $shiftEnd = Carbon::parse($employee->shift->end_time ?? '17:00:00');

                // حساب ساعات العمل الفعلية
                $actualWorkMinutes = $checkIn->diffInMinutes($checkOut, true);
                $actualWorkHours = $actualWorkMinutes / 60;

                // حساب ساعات الوردية
                $shiftHours = $this->getShiftHours($employee->shift);

                // إذا كانت ساعات العمل أقل من ساعات الوردية بساعة أو أكثر
                if ($actualWorkHours < ($shiftHours - 1)) {
                    $missingHours = $shiftHours - $actualWorkHours;
                    $amount = round($missingHours * $hourlyRate, 2);

                    $penalty = Penalty::where('name', 'انصراف مبكر')->first();
                    if (!$penalty) {
                        $penalty = Penalty::create([
                            'name' => 'انصراف مبكر',
                            'type' => 'fixed',
                            'value' => $hourlyRate,
                            'late_threshold' => 60,
                            'rule_type' => 'absence',
                        ]);
                    }

                    $existingPenalty = EmployeePenalty::where('employee_id', $employee->id)
                        ->where('penalty_id', $penalty->id)
                        ->where('attendance_id', $attendance->id)
                        ->exists();

                    if (!$existingPenalty) {
                        Log::info('Applying early leave penalty', [
                            'employee_id' => $employee->id,
                            'penalty_id' => $penalty->id,
                            'amount' => $amount,
                            'missing_hours' => $missingHours,
                            'date' => $attendance->date,
                        ]);

                        EmployeePenalty::create([
                            'employee_id' => $employee->id,
                            'penalty_id' => $penalty->id,
                            'amount' => $amount,
                            'attendance_id' => $attendance->id,
                            'applied_date' => $attendance->date,
                            'notes' => "انصراف مبكر: {$missingHours} ساعة",
                        ]);
                    }
                }
            }
        }

        // المكافآت
        foreach ($bonuses as $bonus) {
            if ($bonus->overtime_hours) {
                $totalOvertime = $attendances->sum('overtime_minutes') / 60;
                if ($totalOvertime >= $bonus->overtime_hours) {
                    $existingBonus = EmployeeBonus::where('employee_id', $employee->id)
                        ->where('bonus_id', $bonus->id)
                        ->whereMonth('applied_date', Carbon::parse($endDate)->month)
                        ->exists();

                    if ($existingBonus) {
                        continue;
                    }

                    $overtimeRate = $bonus->overtime_rate ?? 1; // الافتراضي ساعة واحدة
                    $amount = round($totalOvertime * $hourlyRate * $overtimeRate, 2);

                    Log::info('Applying overtime bonus', [
                        'employee_id' => $employee->id,
                        'bonus_id' => $bonus->id,
                        'amount' => $amount,
                        'overtime_hours' => $totalOvertime,
                        'overtime_rate' => $overtimeRate,
                        'date' => $endDate,
                    ]);

                    EmployeeBonus::create([
                        'employee_id' => $employee->id,
                        'bonus_id' => $bonus->id,
                        'amount' => $amount,
                        'applied_date' => $endDate,
                        'notes' => "مكافأة عمل إضافي: {$totalOvertime} ساعة بمعدل {$overtimeRate}",
                    ]);
                }
            }
        }

        return true;
    }

    protected function Amount(Penalty $penalty, Employee $employee)
    {
        $dailySalary = $employee->base_salary / 30;
        $amount = 0;

        switch ($penalty->type) {
            case 'percentage':
                $amount = $dailySalary * ($penalty->value / 100);
                break;
            case 'fixed':
                $amount = $penalty->value;
                break;
            case 'day_deduction':
                $amount = $dailySalary * $penalty->value;
                break;
        }

        $amount = round($amount, 2);

        Log::info('Penalty amount calculated', [
            'employee_id' => $employee->id,
            'penalty_id' => $penalty->id,
            'type' => $penalty->type,
            'value' => $penalty->value,
            'daily_salary' => $dailySalary,
            'amount' => $amount,
        ]);

        return $amount;
    }

    protected function getShiftHours($shift)
    {
        if (!$shift) {
            return 9;
        }

        $start = Carbon::parse($shift->start_time);
        $end = Carbon::parse($shift->end_time);
        return $start->diffInHours($end, true);
    }

    public function previewPenalty(Request $request)
    {
        $request->validate([
            'type' => 'required|in:percentage,fixed,day_deduction',
            'value' => 'required|numeric|min:0',
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $employee = $request->employee_id ? Employee::with('shift')->find($request->employee_id) : Employee::with('shift')->first();

        if (!$employee instanceof \App\Models\Employee) {
            Log::error('No valid employee found for penalty preview', [
                'employee_id' => $request->employee_id,
            ]);
            return response()->json(['error' => 'لم يتم العثور على موظف'], 404);
        }

        $penalty = new Penalty([
            'type' => $request->type,
            'value' => $request->value,
        ]);

        $amount = $this->calculatePenaltyAmount($penalty, $employee);
        $description = match ($request->type) {
            'percentage' => "خصم {$request->value}% من الراتب اليومي ({$amount} جنيه تقريبًا).",
            'fixed' => "خصم مبلغ ثابت {$request->value} جنيه.",
            'day_deduction' => "خصم {$request->value} يوم ({$amount} جنيه تقريبًا).",
        };

        return response()->json([
            'amount' => round($amount, 2),
            'description' => $description,
        ]);
    }



    protected function calculateBonusAmount(Bonus $bonus, Employee $employee)
    {
        switch ($bonus->type) {
            case 'percentage':
                return $employee->base_salary * ($bonus->value / 100);
            case 'fixed':
                return $bonus->value;
            case 'day_bonus':
                $dailySalary = $employee->base_salary / 30;
                return $dailySalary * $bonus->value;
            default:
                return 0;
        }
    }
}