<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Department;
use App\Models\Shift;
use App\Models\ShiftHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ShiftManagementController extends Controller
{
    /**
     * عرض الصفحة الرئيسية لإدارة الشيفتات.
     */
    public function index(Request $request)
{
    $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
    $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
    $shifts = Shift::all(); // جميع الشيفتات المتاحة

    // جلب الموظفين مع الشيفتات الحالية
    $employeesByCurrentShift = collect(); // مصفوفة فارغة

    $requestedProjectId = $request->get('project_id');
    if ($requestedProjectId && !in_array((int) $requestedProjectId, array_map('intval', $projectIds))) {
        $requestedProjectId = null;
    }

    if ($requestedProjectId || $request->filled('department_id')) {
        $twoMonthsAgo = now()->subMonths(1)->startOfDay(); // 👈 1. أضف هذا السطر
        
        $query = Employee::with(['shift', 'department']);
                    // ❌ حذف السطر ده: ->where('is_active', true);
        
        // 👇 2. استبدل السطر المحذوف بهذا الكود
        $query->where(function($q) use ($twoMonthsAgo) {
            $q->where('is_active', true) // النشطين
              ->orWhere(function($q2) use ($twoMonthsAgo) {
                  $q2->where('is_active', false) // غير النشطين
                     ->whereNotNull('work_end_date') // عندهم تاريخ انتهاء
                     ->where('work_end_date', '>=', $twoMonthsAgo); // خلال آخر شهرين
              });
        });

        $query->whereIn('project_id', $projectIds);

        if ($requestedProjectId) {
            $query->where('project_id', $requestedProjectId);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $employees = $query->orderBy('name')->get();
        
        // تجميع الموظفين حسب الشيفت الحالي
        $employeesByCurrentShift = $employees->groupBy(function($employee) {
            return $employee->shift_id ? $employee->shift_id : 'no_shift';
        });
    }

    return view('shift-management', compact('projects', 'shifts', 'employeesByCurrentShift'));
}

    /**
     * API للحصول على الأقسام بناءً على المشروع.
     */
    public function getDepartmentsByProject(Request $request)
{
    $projectId = $request->get('project_id');
    
    if (!$projectId) {
        return response()->json([]);
    }

    $twoMonthsAgo = now()->subMonths(1)->startOfDay(); // 👈 أضف هذا السطر

    $departments = Department::whereHas('employees', function ($query) use ($projectId, $twoMonthsAgo) { // 👈 أضف $twoMonthsAgo هنا
            $query->where('project_id', $projectId)
                  ->where(function($q) use ($twoMonthsAgo) { // 👈 أضف هذا الشرط
                      $q->where('is_active', true)
                        ->orWhere(function($q2) use ($twoMonthsAgo) {
                            $q2->where('is_active', false)
                               ->whereNotNull('work_end_date')
                               ->where('work_end_date', '>=', $twoMonthsAgo);
                        });
                  });
        })
        ->orderBy('name')
        ->get(['id', 'name']);

    return response()->json($departments);
}

    /**
     * تنفيذ عملية تغيير الشيفتات (معدل للهيكل الجديد).
     */
    public function updateShifts(Request $request)
{
    $request->validate([
        'changes' => 'required|array',
        'changes.*.old_shift_id' => 'required|exists:shifts,id',
        'changes.*.new_shift_id' => 'required|exists:shifts,id|different:changes.*.old_shift_id',
        'changes.*.employee_ids' => 'required|array|min:1',
        'changes.*.employee_ids.*' => 'exists:employees,id',
        'changes.*.reason' => 'nullable|string|max:255',
        'change_date' => 'required|date', // <-- إضافة التحقق من التاريخ
    ], [
        'changes.*.new_shift_id.different' => 'الشيفت الجديد يجب أن يكون مختلفاً عن الشيفت القديم'
    ]);

    $userId = Auth::id();
    $changeDate = $request->change_date; // <-- استخدام التاريخ المرسل من المستخدم
    $updatedCount = 0;
    $skippedCount = 0;

    DB::transaction(function () use ($request, $userId, $changeDate, &$updatedCount, &$skippedCount) {
        foreach ($request->changes as $change) {
            $fromShiftId = $change['old_shift_id'];
            $toShiftId = $change['new_shift_id'];
            $employeeIds = $change['employee_ids'];
            $reason = $change['reason'] ?? 'تغيير جماعي للشيفت';

            foreach ($employeeIds as $employeeId) {
                $employee = Employee::with('shift')->find($employeeId);
                
                if (!$employee) {
                    $skippedCount++;
                    continue;
                }

                $actualCurrentShiftId = $employee->shift_id;
                
                if (!$actualCurrentShiftId) {
                    // موظف بدون شيفت
                    ShiftHistory::create([
                        'employee_id' => $employeeId,
                        'from_shift_id' => $fromShiftId,
                        'to_shift_id' => $toShiftId,
                        'change_date' => $changeDate, // <-- استخدام التاريخ المدخل
                        'reason' => $reason,
                        'created_by' => $userId,
                    ]);

                    $employee->update([
                        'shift_id' => $toShiftId,
                        'updated_by' => $userId,
                    ]);

                    $updatedCount++;
                } 
                elseif ($actualCurrentShiftId != $toShiftId) {
                    
                    ShiftHistory::create([
                        'employee_id' => $employeeId,
                        'from_shift_id' => $actualCurrentShiftId,
                        'to_shift_id' => $toShiftId,
                        'change_date' => $changeDate, // <-- استخدام التاريخ المدخل
                        'reason' => $reason,
                        'created_by' => $userId,
                    ]);

                    $employee->update([
                        'shift_id' => $toShiftId,
                        'updated_by' => $userId,
                    ]);

                    $updatedCount++;
                } else {
                    $skippedCount++;
                }
            }
        }
    });

    $message = "تم تغيير الشيفتات بنجاح لـ $updatedCount موظف.";
    if ($skippedCount > 0) {
        $message .= " تم تخطي $skippedCount موظف (لديهم نفس الشيفت بالفعل).";
    }

    return response()->json([
        'message' => $message,
        'count' => $updatedCount,
        'skipped' => $skippedCount,
        'date' => $changeDate
    ]);
}

    /**
     * (اختياري) دالة لعرض تاريخ تغييرات موظف معين
     */
    public function employeeHistory($employeeId)
    {
        $employee = Employee::with(['shiftHistory' => function($query) {
            $query->with(['fromShift', 'toShift', 'creator'])
                  ->orderBy('change_date', 'desc')
                  ->orderBy('created_at', 'desc');
        }])->findOrFail($employeeId);
        
        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'current_shift' => $employee->shift->name ?? 'لا يوجد',
            ],
            'history' => $employee->shiftHistory->map(function($item) {
                return [
                    'date' => $item->change_date->format('Y-m-d'),
                    'from_shift' => $item->fromShift->name ?? 'لا يوجد',
                    'to_shift' => $item->toShift->name ?? 'لا يوجد',
                    'reason' => $item->reason,
                    'created_by' => $item->creator->name ?? 'النظام',
                    'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                ];
            })
        ]);
    }

    /**
     * (اختياري) دالة للإحصائيات السريعة
     */
    public function statistics(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $query = ShiftHistory::with(['fromShift', 'toShift', 'creator']);

        if ($request->filled('start_date')) {
            $query->whereDate('change_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('change_date', '<=', $request->end_date);
        }

        $histories = $query->orderBy('change_date', 'desc')->get();

        return response()->json([
            'total_changes' => $histories->count(),
            'unique_employees' => $histories->pluck('employee_id')->unique()->count(),
            'changes_by_date' => $histories->groupBy('change_date')->map->count(),
            'most_common_from' => $histories->groupBy('from_shift_id')->map->count()->sortDesc()->take(5),
            'most_common_to' => $histories->groupBy('to_shift_id')->map->count()->sortDesc()->take(5),
        ]);
    }
}