<?php

namespace App\Http\Controllers;

use App\Models\PayrollApproval;
use App\Models\PortalSalaryRelease;
use App\Models\Project;
use App\Services\PortalPayrollPreviewService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalSalaryReleaseController extends Controller
{
    public function __construct(protected PortalPayrollPreviewService $previewService)
    {
    }

    public function index()
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $this->previewService->deleteApprovedReleases($projectIds);

        $monthKeys = [];
        $cursor = now()->startOfMonth()->subMonths(5);
        $end = now()->startOfMonth();
        while ($cursor <= $end) {
            $monthKeys[] = $cursor->format('Y-m');
            $cursor->addMonth();
        }
        $monthKeys = array_reverse($monthKeys);

        $approvedPairs = PayrollApproval::whereIn('project_id', $projectIds)
            ->where('status', 'approved')
            ->get(['project_id', 'month'])
            ->mapWithKeys(function ($row) {
                $key = $row->project_id . '|' . Carbon::parse($row->month)->format('Y-m');

                return [$key => true];
            })
            ->all();

        $monthLabels = [];
        foreach ($monthKeys as $monthYm) {
            $monthLabels[$monthYm] = Carbon::createFromFormat('Y-m', $monthYm)
                ->startOfMonth()
                ->translatedFormat('F Y');
        }

        $unapprovedMonthsByProject = [];
        $projectsWithUnapproved = [];
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        foreach ($projects as $project) {
            $openMonths = [];
            foreach ($monthKeys as $monthYm) {
                $key = $project->id . '|' . $monthYm;
                if (!isset($approvedPairs[$key])) {
                    $openMonths[] = $monthYm;
                }
            }
            if (!empty($openMonths)) {
                $unapprovedMonthsByProject[(string) $project->id] = $openMonths;
                $projectsWithUnapproved[] = $project;
            }
        }
        $projects = collect($projectsWithUnapproved);

        $releases = PortalSalaryRelease::with(['project', 'generator'])
            ->whereIn('project_id', $projectIds)
            ->where('is_visible', true)
            ->orderByDesc('month')
            ->orderBy('project_id')
            ->get()
            ->filter(function ($release) {
                $monthYm = Carbon::parse($release->month)->format('Y-m');

                return !$this->previewService->isApproved((int) $release->project_id, $monthYm);
            })
            ->values();

        return view('portal-salary-release', compact(
            'releases',
            'projects',
            'unapprovedMonthsByProject',
            'monthLabels'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $validated = $request->validate([
            'project_id' => 'required|integer|exists:projects,id',
            'month' => 'required|date_format:Y-m',
        ]);

        $projectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array((int) $validated['project_id'], array_map('intval', $projectIds))) {
            abort(403, 'غير مصرح لك بهذا المشروع.');
        }

        try {
            $release = $this->previewService->generate(
                (int) $validated['project_id'],
                $validated['month'],
                $user->id
            );
        } catch (\RuntimeException $e) {
            return redirect()->route('portal-salary-release.index')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('portal-salary-release.index')
            ->with('success', 'تم حساب المعاينة وإظهارها في البوابة لـ ' . $release->employee_count . ' موظف.');
    }

    public function refresh($id)
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $release = $this->findOwnedRelease($id, $user);
        $monthYm = Carbon::parse($release->month)->format('Y-m');

        try {
            $release = $this->previewService->generate(
                (int) $release->project_id,
                $monthYm,
                $user->id
            );
        } catch (\RuntimeException $e) {
            return redirect()->route('portal-salary-release.index')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('portal-salary-release.index')
            ->with('success', 'تم تحديث المعاينة لـ ' . $release->employee_count . ' موظف.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $release = $this->findOwnedRelease($id, $user);
        $release->delete();

        return redirect()->route('portal-salary-release.index')
            ->with('success', 'تم إيقاف الظهور في البوابة لهذا الشهر.');
    }

    private function authorizePage($user): void
    {
        if (!$user || !$user->can('مدير الشؤون الادارية')) {
            abort(403, 'غير مصرح لك بإدارة إظهار المرتبات في البوابة.');
        }
    }

    private function findOwnedRelease($id, $user): PortalSalaryRelease
    {
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $release = PortalSalaryRelease::whereIn('project_id', $projectIds)->findOrFail($id);

        $monthYm = Carbon::parse($release->month)->format('Y-m');
        if ($this->previewService->isApproved((int) $release->project_id, $monthYm)) {
            $release->delete();
            abort(404);
        }

        return $release;
    }
}
