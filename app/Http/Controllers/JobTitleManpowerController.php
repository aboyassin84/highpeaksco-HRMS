<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobTitleManpowerController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $allowedProjectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();

        if (empty($allowedProjectIds)) {
            return redirect()->route('employees.index')
                ->with('error', 'غير مصرح لك بعرض هذا التقرير لأنك غير مرتبط بأي مشاريع 🚫');
        }

        $projects = Project::whereIn('id', $allowedProjectIds)->orderBy('name')->get();

        $selectedProjectIds = $this->selectedIds($request->input('project_ids', []), $allowedProjectIds);
        if ($request->boolean('all_projects')) {
            $selectedProjectIds = $allowedProjectIds;
        }

        $departments = Department::whereHas('employees', function ($query) use ($allowedProjectIds) {
            $query->whereIn('project_id', $allowedProjectIds);
        })->orderBy('name')->get();

        $allowedDepartmentIds = $departments->pluck('id')->map(fn ($id) => (int) $id)->all();
        $selectedDepartmentIds = $this->selectedIds($request->input('department_ids', []), $allowedDepartmentIds);
        if ($request->boolean('all_departments')) {
            $selectedDepartmentIds = $allowedDepartmentIds;
        }

        $hasFilter = $request->boolean('show') && !empty($selectedProjectIds);

        $rows = collect();
        $totalActive = 0;
        $selectedProjects = collect();
        $selectedDepartments = collect();

        if ($hasFilter) {
            $selectedProjects = $projects->whereIn('id', $selectedProjectIds)->values();
            $selectedDepartments = empty($selectedDepartmentIds)
                ? collect()
                : $departments->whereIn('id', $selectedDepartmentIds)->values();

            $counts = [];
            $rawCounts = Employee::query()
                ->where('is_active', 1)
                ->whereIn('project_id', $selectedProjectIds)
                ->when(!empty($selectedDepartmentIds), function ($query) use ($selectedDepartmentIds) {
                    $query->whereIn('department_id', $selectedDepartmentIds);
                })
                ->select('job_title')
                ->selectRaw('COUNT(*) as active_count')
                ->groupBy('job_title')
                ->get();

            foreach ($rawCounts as $row) {
                $title = trim((string) $row->job_title);
                if ($title === '') {
                    $title = 'بدون مسمى وظيفي';
                }
                $counts[$title] = ($counts[$title] ?? 0) + (int) $row->active_count;
            }

            foreach ($counts as $name => $count) {
                if ((int) $count <= 0) {
                    continue;
                }
                $rows->push([
                    'name' => $name,
                    'count' => (int) $count,
                ]);
            }

            $rows = $rows->sortByDesc('count')->values();
            $totalActive = (int) $rows->sum('count');
        }

        return view('reports.job-title-manpower', [
            'projects' => $projects,
            'departments' => $departments,
            'selectedProjectIds' => $selectedProjectIds,
            'selectedDepartmentIds' => $selectedDepartmentIds,
            'selectedProjects' => $selectedProjects,
            'selectedDepartments' => $selectedDepartments,
            'hasFilter' => $hasFilter,
            'rows' => $rows,
            'totalActive' => $totalActive,
            'allDepartmentsSelected' => $hasFilter && empty($selectedDepartmentIds),
        ]);
    }

    private function selectedIds($raw, array $allowed): array
    {
        if (is_string($raw)) {
            $raw = explode(',', $raw);
        }

        return array_values(array_filter(array_map('intval', (array) $raw), function ($id) use ($allowed) {
            return $id > 0 && in_array($id, $allowed, true);
        }));
    }
}
