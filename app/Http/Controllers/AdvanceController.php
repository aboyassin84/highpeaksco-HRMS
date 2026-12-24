<?php

namespace App\Http\Controllers;

use App\Models\Advance;
use App\Models\AdvanceDeferral;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\AdvanceDeduction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdvanceController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return view('advances', [
                'advances' => [],
                'employees' => [],
                'summary' => $this->emptySummary(),
                'advanceDetails' => []
            ]);
        }

        $advances = Advance::with('employee', 'deferrals', 'deductions.payroll')
            ->where('status', 'active')
            ->whereHas('employee', function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds);
            })
            ->get();
        $employees = Employee::whereIn('project_id', $projectIds)->get();

        [$summary, $advanceDetails] = $this->summarizeAdvances($advances);

        return view('advances', compact('advances', 'employees', 'summary', 'advanceDetails'));
    }

    public function filterByStatus($status)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return response()->json([
                'advances' => [],
                'advanceDetails' => [],
                'summary' => $this->emptySummary(),
            ]);
        }

        $query = Advance::with('employee', 'deferrals', 'deductions.payroll')
            ->whereHas('employee', function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds);
            });
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        $advances = $query->get();

        [$summary, $advanceDetails] = $this->summarizeAdvances($advances);

        return response()->json([
            'advances' => $advances,
            'advanceDetails' => $advanceDetails,
            'summary' => $summary,
        ]);
    }

    private function emptySummary(): array
    {
        return [
            'advance_count' => 0,
            'employee_count' => 0,
            'total_amount' => 0,
            'total_paid' => 0,
            'total_remaining' => 0,
        ];
    }

    private function summarizeAdvances($advances): array
    {
        $totalPaid = 0;
        $totalRemaining = 0;
        $totalAmount = 0;
        $advanceDetails = [];

        foreach ($advances as $advance) {
            $paidAmount = round((float) $advance->deductions->sum('amount'), 2);
            $remainingAmount = max(0, round((float) $advance->amount - $paidAmount, 2));

            if ($remainingAmount == 0 && $advance->status != 'completed') {
                $advance->update(['status' => 'completed']);
            }

            $totalAmount += (float) $advance->amount;
            $totalPaid += $paidAmount;
            $totalRemaining += $remainingAmount;

            $advanceDetails[] = [
                'employee_name' => $advance->employee->name ?? '',
                'amount' => $advance->amount,
                'paid_amount' => $paidAmount,
                'remaining_amount' => $remainingAmount,
                'installments_count' => $advance->installments_count,
                'start_date' => Carbon::parse($advance->start_date)->format('Y-m'),
                'deferred_months' => $advance->deferrals->pluck('deferred_month')->map(function ($date) {
                    return Carbon::parse($date)->format('Y-m');
                })->toArray(),
                'progress' => ($advance->amount > 0) ? ($paidAmount / $advance->amount) * 100 : 0,
                'status' => $advance->status,
            ];
        }

        $summary = [
            'advance_count' => $advances->count(),
            'employee_count' => $advances->pluck('employee_id')->unique()->count(),
            'total_amount' => round($totalAmount, 2),
            'total_paid' => round($totalPaid, 2),
            'total_remaining' => round($totalRemaining, 2),
        ];

        return [$summary, $advanceDetails];
    }

    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('advances.index')
                ->with('error', 'غير مصرح لك بإنشاء سلفة لأنك غير مرتبط بأي مشاريع 🚫');
        }

       

$request->validate([
    'employee_id' => 'required|exists:employees,id',
    'amount' => 'required|numeric|min:0.01',
    'installments_count' => 'required|integer|min:1',
    'start_date' => [
        'required',
        'date_format:Y-m',
        function ($attribute, $value, $fail) {
            $startDate = Carbon::createFromFormat('Y-m', $value)->startOfMonth();
            $allowedFrom = now()->subMonth()->startOfMonth();

            if ($startDate->isBefore($allowedFrom)) {
                $fail('تاريخ البدء لا يمكن أن يكون أقدم من الشهر السابق.');
            }
        },
    ],
]);


        $employee = Employee::findOrFail($request->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('advances.index')
                ->with('error', 'غير مصرح لك بإنشاء سلفة لهذا الموظف 🚫');
        }

        $startDate = Carbon::createFromFormat('Y-m', $request->start_date)->startOfMonth();
        $deduction = round($request->amount / $request->installments_count, 2);

        Advance::create([
            'employee_id' => $request->employee_id,
            'amount' => $request->amount,
            'installments_count' => $request->installments_count,
            'deferred_months' => 0,
            'deduction_per_month' => $deduction,
            'start_date' => $startDate,
            'status' => 'active',
        ]);

        return redirect()->route('advances.index')->with('success', 'تم تسجيل السلفة بنجاح.');
    }

    public function update(Request $request, $id)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('advances.index')
                ->with('error', 'غير مصرح لك بتعديل السلف لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $advance = Advance::findOrFail($id);
        $employee = Employee::findOrFail($advance->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('advances.index')
                ->with('error', 'غير مصرح لك بتعديل سلفة هذا الموظف 🚫');
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:0.01',
            'installments_count' => 'required|integer|min:1',
            'start_date' => [
                'required',
                'date_format:Y-m',
                function ($attribute, $value, $fail) {
                    $startDate = Carbon::createFromFormat('Y-m', $value)->startOfMonth();
                    if ($startDate->isBefore(now()->startOfMonth())) {
                        $fail('تاريخ البدء يجب ألا يكون سابقًا للشهر الحالي.');
                    }
                },
            ],
        ]);

        $newEmployee = Employee::findOrFail($request->employee_id);
        if (!in_array($newEmployee->project_id, $projectIds)) {
            return redirect()->route('advances.index')
                ->with('error', 'غير مصرح لك باختيار هذا الموظف 🚫');
        }

        $startDate = Carbon::createFromFormat('Y-m', $request->start_date)->startOfMonth();
        $deduction = round($request->amount / $request->installments_count, 2);

        $advance->update([
            'employee_id' => $request->employee_id,
            'amount' => $request->amount,
            'installments_count' => $request->installments_count,
            'deduction_per_month' => $deduction,
            'start_date' => $startDate,
        ]);

        return redirect()->route('advances.index')->with('success', 'تم تعديل السلفة بنجاح.');
    }

    public function destroy($id)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('advances.index')
                ->with('error', 'غير مصرح لك بحذف السلف لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $advance = Advance::findOrFail($id);
        $employee = Employee::findOrFail($advance->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('advances.index')
                ->with('error', 'غير مصرح لك بحذف سلفة هذا الموظف 🚫');
        }

        // Check if any deductions are in finalized payrolls
        $hasFinalizedDeductions = $advance->deductions()->whereHas('payroll', function ($query) {
            $query->where('status', 'finalized');
        })->exists();

        if ($hasFinalizedDeductions) {
            return redirect()->route('advances.index')->with('error', 'لا يمكن حذف السلفة لأنها مرتبطة برواتب مغلقة.');
        }

        $advance->delete();

        return redirect()->route('advances.index')->with('success', 'تم حذف السلفة بنجاح.');
    }

    public function defer(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('advances.index')
                ->with('error', 'غير مصرح لك بتأجيل السلف لأنك غير مرتبط بأي مشاريع 🚫');
        }

        // منع الوصول المباشر عبر GET
        if ($request->isMethod('get')) {
            return redirect()->route('advances.index')->with('error', 'الوصول المباشر إلى هذا المسار غير مسموح.');
        }

        $request->validate([
            'advance_id' => 'nullable|string', // يمكن أن تكون 'all' أو معرف سلفة
            'deferred_month' => [
                'required',
                'date_format:Y-m',
                function ($attribute, $value, $fail) {
                    $deferredMonth = Carbon::createFromFormat('Y-m', $value)->startOfMonth();
                    if ($deferredMonth->isBefore(now()->startOfMonth())) {
                        $fail('الشهر المؤجل يجب ألا يكون سابقًا للشهر الحالي.');
                    }
                },
            ],
        ]);

        $deferredMonth = Carbon::createFromFormat('Y-m', $request->deferred_month)->startOfMonth();

        // التحقق مما إذا كان الشهر المؤجل مغلقًا
        if (Payroll::where('month', $deferredMonth->format('Y-m'))->where('status', 'finalized')->exists()) {
            return redirect()->route('advances.index')->with('error', 'لا يمكن تأجيل خصم السلفة لشهر مغلق.');
        }

        // إذا كان advance_id هو 'all'، طبق التأجيل على جميع السلف النشطة
        if ($request->advance_id === 'all') {
            $advances = Advance::where('start_date', '<=', $deferredMonth->copy()->endOfMonth())
                ->whereRaw('DATE_ADD(start_date, INTERVAL (installments_count + deferred_months) MONTH) >= ?', [$deferredMonth])
                ->where('status', 'active')
                ->whereHas('employee', function ($query) use ($projectIds) {
                    $query->whereIn('project_id', $projectIds);
                })
                ->get();

            if ($advances->isEmpty()) {
                return redirect()->route('advances.index')->with('error', 'لا توجد سلف نشطة لتأجيلها.');
            }

            foreach ($advances as $advance) {
                $exists = $advance->deferrals()->where('deferred_month', $deferredMonth)->exists();
                if (!$exists) {
                    $advance->deferrals()->create(['deferred_month' => $deferredMonth]);
                    $advance->increment('deferred_months');
                }
            }

            return redirect()->route('advances.index')->with('success', 'تم تأجيل خصم السلف لجميع الموظفين في الشهر المحدد.');
        } elseif ($request->filled('advance_id')) {
            // تأجيل سلفة موظف واحد
            $advance = Advance::findOrFail($request->advance_id);
            $employee = Employee::findOrFail($advance->employee_id);
            if (!in_array($employee->project_id, $projectIds)) {
                return redirect()->route('advances.index')
                    ->with('error', 'غير مصرح لك بتأجيل سلفة هذا الموظف 🚫');
            }

            $exists = $advance->deferrals()->where('deferred_month', $deferredMonth)->exists();
            if (!$exists) {
                $advance->deferrals()->create(['deferred_month' => $deferredMonth]);
                $advance->increment('deferred_months');
            }

            return redirect()->route('advances.index')->with('success', 'تم تأجيل خصم السلفة للموظف في الشهر المحدد.');
        } else {
            // إذا لم يتم تحديد advance_id أو 'all'
            return redirect()->route('advances.index')->with('error', 'يرجى اختيار موظف أو تأجيل لجميع الموظفين.');
        }
    }

    public function removeDeferral(Request $request, $deferralId)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('advances.index')
                ->with('error', 'غير مصرح لك بإزالة تأجيل السلف لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $deferral = AdvanceDeferral::findOrFail($deferralId);
        $advance = $deferral->advance;
        $employee = Employee::findOrFail($advance->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('advances.index')
                ->with('error', 'غير مصرح لك بإزالة تأجيل سلفة هذا الموظف 🚫');
        }

        $deferredMonth = Carbon::parse($deferral->deferred_month)->startOfMonth();

        // التحقق مما إذا كان الشهر المؤجل مغلقًا
        if (Payroll::where('month', $deferredMonth->format('Y-m'))->where('status', 'finalized')->exists()) {
            return redirect()->route('advances.index')->with('error', 'لا يمكن إزالة تأجيل شهر مغلق.');
        }

        $deferral->delete();
        $advance->decrement('deferred_months');

        return redirect()->route('advances.index')->with('success', 'تم إزالة تأجيل الخصم بنجاح.');
    }
}