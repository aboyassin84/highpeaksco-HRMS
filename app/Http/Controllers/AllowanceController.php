<?php

namespace App\Http\Controllers;

use App\Models\Allowance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AllowanceController extends Controller
{
    // عرض قائمة العلاوات
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return view('allowances', ['allowances' => [], 'employees' => []]);
        }

        $allowances = Allowance::with('employee')
            ->whereHas('employee', function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds);
            })
            ->orderByDesc('date')
            ->get();

        $employees = Employee::whereIn('project_id', $projectIds)->get();

        return view('allowances', compact('allowances', 'employees'));
    }

    // إضافة علاوة جديدة
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('allowances.index')
                ->with('error', 'غير مصرح لك بإنشاء علاوة لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $request->validate([
            'employee_id'  => 'required|exists:employees,id',
            'type'         => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'date'         => 'required|date',
            'end_date'     => 'nullable|date|after_or_equal:date',
            'notes'        => 'nullable|string',
            'is_insurable' => 'required|boolean',
        ], [
            'end_date.after_or_equal' => 'تاريخ الإيقاف يجب أن يكون بعد أو يساوي تاريخ بداية العلاوة.',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('allowances.index')
                ->with('error', 'غير مصرح لك بإنشاء علاوة لهذا الموظف 🚫');
        }

        Allowance::create([
            'employee_id'  => $request->employee_id,
            'type'         => $request->type,
            'amount'       => $request->amount,
            'date'         => $request->date,
            'end_date'     => $request->filled('end_date') ? $request->end_date : null,
            'notes'        => $request->notes,
            'is_insurable' => $request->is_insurable,
        ]);

        return redirect()->route('allowances.index')
            ->with('success', 'تم إضافة العلاوة بنجاح ✅ (مستمرة شهرياً حتى إيقافها)');
    }

    // تعديل علاوة موجودة
    public function update(Request $request, Allowance $allowance)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('allowances.index')
                ->with('error', 'غير مصرح لك بتعديل العلاوات لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $employee = Employee::findOrFail($allowance->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('allowances.index')
                ->with('error', 'غير مصرح لك بتعديل علاوة هذا الموظف 🚫');
        }

        $request->validate([
            'employee_id'  => 'required|exists:employees,id',
            'type'         => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'date'         => 'required|date',
            'end_date'     => 'nullable|date|after_or_equal:date',
            'notes'        => 'nullable|string',
            'is_insurable' => 'required|boolean',
        ], [
            'end_date.after_or_equal' => 'تاريخ الإيقاف يجب أن يكون بعد أو يساوي تاريخ بداية العلاوة.',
        ]);

        $newEmployee = Employee::findOrFail($request->employee_id);
        if (!in_array($newEmployee->project_id, $projectIds)) {
            return redirect()->route('allowances.index')
                ->with('error', 'غير مصرح لك باختيار هذا الموظف 🚫');
        }

        $allowance->update([
            'employee_id'  => $request->employee_id,
            'type'         => $request->type,
            'amount'       => $request->amount,
            'date'         => $request->date,
            'end_date'     => $request->filled('end_date') ? $request->end_date : null,
            'notes'        => $request->notes,
            'is_insurable' => $request->is_insurable,
        ]);

        return redirect()->route('allowances.index')
            ->with('success', 'تم تعديل العلاوة بنجاح ✅');
    }

    // حذف علاوة
    public function destroy(Allowance $allowance)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return redirect()->route('allowances.index')
                ->with('error', 'غير مصرح لك بحذف العلاوات لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $employee = Employee::findOrFail($allowance->employee_id);
        if (!in_array($employee->project_id, $projectIds)) {
            return redirect()->route('allowances.index')
                ->with('error', 'غير مصرح لك بحذف علاوة هذا الموظف 🚫');
        }

        $allowance->delete();
        return redirect()->route('allowances.index')
            ->with('success', 'تم حذف العلاوة بنجاح ✅');
    }
}