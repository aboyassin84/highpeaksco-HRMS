<?php

namespace App\Http\Controllers;

use App\Models\PayrollApproval;
use App\Models\Project;
use App\Models\ProjectMonthLock;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectMonthLockController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user->can('إدارة الشهور المقفلة')) {
            abort(403, 'غير مصرح لك بإدارة الشهور المقفلة.');
        }

        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projects = Project::whereIn('id', $projectIds)
            ->orderBy('name')
            ->get(['id', 'name']);

        $months = [];
        $cursor = now()->startOfMonth()->subMonths(11);
        $end = now()->startOfMonth();
        while ($cursor <= $end) {
            $months[] = $cursor->format('Y-m');
            $cursor->addMonth();
        }
        $months = array_reverse($months);

        $approvedPairs = PayrollApproval::whereIn('project_id', $projectIds)
            ->where('status', 'approved')
            ->get(['project_id', 'month'])
            ->map(function ($row) {
                return $row->project_id . '|' . Carbon::parse($row->month)->format('Y-m');
            })
            ->flip()
            ->all();

        $rows = ProjectMonthLock::with(['project:id,name', 'lockedBy:id,name'])
            ->whereIn('project_id', $projectIds)
            ->orderByDesc('month')
            ->orderBy('project_id')
            ->get()
            ->filter(function ($lock) use ($approvedPairs) {
                $key = $lock->project_id . '|' . Carbon::parse($lock->month)->format('Y-m');

                return !isset($approvedPairs[$key]);
            })
            ->map(function ($lock) {
                $month = Carbon::parse($lock->month)->format('Y-m');

                return [
                    'project_id' => $lock->project_id,
                    'project_name' => $lock->project?->name,
                    'month' => $month,
                    'month_label' => Carbon::parse($lock->month)->translatedFormat('F Y'),
                    'locked_by' => $lock->lockedBy?->name,
                    'locked_at' => $lock->created_at,
                    'notes' => $lock->notes,
                ];
            })
            ->values();

        return view('month-locks.index', compact('rows', 'projects', 'months'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->can('إدارة الشهور المقفلة')) {
            abort(403, 'غير مصرح لك بإدارة الشهور المقفلة.');
        }

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'month' => 'required|date_format:Y-m',
            'notes' => 'nullable|string|max:500',
        ]);

        if (!$user->projects()->where('project_id', $validated['project_id'])->exists()) {
            return back()->with('error', 'ليس لديك صلاحية على هذا المشروع.');
        }

        $monthDate = Carbon::createFromFormat('Y-m', $validated['month'])->startOfMonth()->format('Y-m-d');

        $isApproved = PayrollApproval::where('project_id', $validated['project_id'])
            ->where('month', $monthDate)
            ->where('status', 'approved')
            ->exists();

        if ($isApproved) {
            return back()->with('error', 'لا يمكن قفل شهر معتمد.');
        }

        ProjectMonthLock::firstOrCreate(
            [
                'project_id' => $validated['project_id'],
                'month' => $monthDate,
            ],
            [
                'locked_by' => $user->id,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return back()->with('success', 'تم قفل الشهر لهذا المشروع.');
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();
        if (!$user->can('إدارة الشهور المقفلة')) {
            abort(403, 'غير مصرح لك بإدارة الشهور المقفلة.');
        }

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'month' => 'required|date_format:Y-m',
        ]);

        if (!$user->projects()->where('project_id', $validated['project_id'])->exists()) {
            return back()->with('error', 'ليس لديك صلاحية على هذا المشروع.');
        }

        $monthDate = Carbon::createFromFormat('Y-m', $validated['month'])->startOfMonth()->format('Y-m-d');

        $isApproved = PayrollApproval::where('project_id', $validated['project_id'])
            ->where('month', $monthDate)
            ->where('status', 'approved')
            ->exists();

        if ($isApproved) {
            return back()->with('error', 'الشهر المعتمد لا يمكن فتحه.');
        }

        ProjectMonthLock::where('project_id', $validated['project_id'])
            ->where('month', $monthDate)
            ->delete();

        return back()->with('success', 'تم فك قفل الشهر لهذا المشروع.');
    }
}
