<?php

namespace App\Http\Controllers\ContainerSystem;

use App\Http\Controllers\Controller;
use App\Models\ContainerSystem\Container;
use App\Models\ContainerSystem\ContainerLocation;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ContainerLocationController extends Controller
{
    /**
     * عرض سجل مواقع الحاويات
     */
    public function index()
    {
        $projectIds = Auth::user()->accessibleProjectIds();
        $locations = ContainerLocation::with(['container', 'project', 'movedBy'])
            ->whereIn('project_id', $projectIds)
            ->orderBy('start_date', 'desc')
            ->paginate(20);
        
        return view('container_system.locations.index', compact('locations'));
    }

    /**
     * عرض نموذج نقل حاوية
     */
    public function create()
    {
        $containers = Container::where('status', 'active')
            ->select('id', 'name', 'code')
            ->get();
        
        $projectIds = Auth::user()->accessibleProjectIds();
        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();
        
        return view('container_system.locations.create', compact('containers', 'projects'));
    }

    /**
     * معالجة نقل الحاوية
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'container_id' => 'required|exists:containers,id',
            'project_id' => 'required|exists:projects,id',
            'start_date' => 'required|date',
            'location_details' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
        ]);

        if (!Auth::user()->canAccessProject($validated['project_id'])) {
            abort(403, 'غير مصرح لك بهذا المشروع');
        }

        // إغلاق الموقع السابق (إذا وجد)
        $previousLocation = ContainerLocation::where('container_id', $validated['container_id'])
            ->whereNull('end_date')
            ->first();
        
        if ($previousLocation) {
            $previousLocation->update([
                'end_date' => Carbon::parse($validated['start_date'])->subDay(),
                'next_location' => $validated['location_details'] ?? 'موقع جديد',
            ]);
        }

        // إنشاء الموقع الجديد
        ContainerLocation::create([
            'container_id' => $validated['container_id'],
            'project_id' => $validated['project_id'],
            'start_date' => $validated['start_date'],
            'location_details' => $validated['location_details'],
            'notes' => $validated['notes'],
            'moved_by' => auth()->id(),
            'previous_location' => $previousLocation ? ($previousLocation->location_details ?? 'موقع سابق') : null,
        ]);

        return redirect()->route('containers.locations.index')
            ->with('success', 'تم تسجيل موقع الحاوية بنجاح.');
    }

    /**
     * عرض سجل مواقع حاوية معينة
     */
    public function history(Container $container)
    {
        $locations = $container->locations()
            ->with('project', 'movedBy')
            ->orderBy('start_date', 'desc')
            ->get();
        
        return view('container_system.locations.history', compact('container', 'locations'));
    }

    /**
     * نقل حاوية (بدون إنشاء نموذج منفصل)
     */
    public function move(Request $request)
    {
        // نفس دالة store
        return $this->store($request);
    }

    /**
     * عرض الحاويات الحالية في مواقعها
     */
    public function currentLocations()
    {
        $projectIds = Auth::user()->accessibleProjectIds();
        $currentLocations = ContainerLocation::whereNull('end_date')
            ->whereIn('project_id', $projectIds)
            ->with(['container', 'project'])
            ->orderBy('start_date', 'desc')
            ->get();
        
        return view('container_system.locations.current', compact('currentLocations'));
    }

    /**
     * عرض الحاويات حسب المشروع
     */
    public function byProject(Project $project)
    {
        if (!Auth::user()->canAccessProject($project->id)) {
            abort(403, 'غير مصرح لك بهذا المشروع');
        }

        $locations = ContainerLocation::where('project_id', $project->id)
            ->whereNull('end_date')
            ->with('container')
            ->get();
        
        return view('container_system.locations.by-project', compact('project', 'locations'));
    }
}