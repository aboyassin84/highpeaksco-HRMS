<?php

namespace App\Http\Controllers\ContainerSystem;

use App\Http\Controllers\Controller;
use App\Models\ContainerSystem\ContainerLocation;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContainerReportController extends Controller
{
    public function transfers(Request $request)
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get(['id', 'name']);

        $selectedProjectId = (int) $request->query('project_id', 0);
        if ($selectedProjectId && ! in_array($selectedProjectId, $projectIds, true)) {
            $selectedProjectId = 0;
        }

        $selectedProject = $selectedProjectId
            ? $projects->firstWhere('id', $selectedProjectId)
            : null;

        $scope = $request->query('scope', 'current') === 'all' ? 'all' : 'current';
        $unitType = $request->query('unit_type', '');
        if (! in_array($unitType, ['container', 'trailer'], true)) {
            $unitType = '';
        }

        $rows = collect();
        $stats = [
            'total' => 0,
            'trailers' => 0,
            'containers' => 0,
            'with_origin' => 0,
            'first_assignment' => 0,
        ];

        if ($selectedProject) {
            $stays = ContainerLocation::query()
                ->with([
                    'container' => function ($query) {
                        $query->withTrashed()->select('id', 'name', 'code', 'container_type', 'status', 'type');
                    },
                    'project:id,name',
                    'movedBy:id,name',
                ])
                ->where('project_id', $selectedProjectId)
                ->when($scope === 'current', fn ($query) => $query->whereNull('end_date'))
                ->when($unitType !== '', function ($query) use ($unitType) {
                    $query->whereHas('container', fn ($containerQuery) => $containerQuery->where('container_type', $unitType));
                })
                ->orderByDesc('start_date')
                ->orderByDesc('id')
                ->get();

            $history = ContainerLocation::query()
                ->with('project:id,name')
                ->whereIn('container_id', $stays->pluck('container_id')->unique()->filter()->all() ?: [0])
                ->orderBy('start_date')
                ->orderBy('id')
                ->get()
                ->groupBy('container_id');

            $rows = $stays->map(function (ContainerLocation $stay) use ($history) {
                $chain = $history->get($stay->container_id, collect());
                $previous = $chain->filter(fn (ContainerLocation $location) => (int) $location->id < (int) $stay->id)->last();

                $path = $chain->map(function (ContainerLocation $location) {
                    $name = $location->project->name ?? 'غير معين';
                    $details = trim((string) $location->location_details);

                    return $details !== '' ? $name.' — '.$details : $name;
                })->values();

                $fromLabel = $stay->previous_location
                    ?: ($previous
                        ? $this->formatLocationLabel($previous->project, $previous->location_details)
                        : null);

                return [
                    'stay' => $stay,
                    'container' => $stay->container,
                    'from_label' => $fromLabel,
                    'from_project' => $previous?->project,
                    'from_details' => $previous?->location_details,
                    'from_left_at' => $previous?->end_date,
                    'path' => $path,
                    'is_current' => is_null($stay->end_date),
                    'is_first' => ! $previous && empty($stay->previous_location),
                ];
            })->filter(fn ($row) => $row['container'])->values();

            $stats['total'] = $rows->count();
            $stats['trailers'] = $rows->filter(fn ($row) => ($row['container']->container_type ?? '') === 'trailer')->count();
            $stats['containers'] = $rows->filter(fn ($row) => ($row['container']->container_type ?? '') !== 'trailer')->count();
            $stats['first_assignment'] = $rows->where('is_first', true)->count();
            $stats['with_origin'] = $stats['total'] - $stats['first_assignment'];
        }

        return view('container_system.reports.transfers', compact(
            'projects',
            'selectedProjectId',
            'selectedProject',
            'scope',
            'unitType',
            'rows',
            'stats'
        ));
    }

    private function formatLocationLabel($project, $details = null): string
    {
        $name = is_object($project) ? ($project->name ?? 'غير معين') : ($project ?: 'غير معين');
        $details = trim((string) $details);

        return $details !== '' ? $name.' — '.$details : $name;
    }
}
