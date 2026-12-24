<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\PortalNotification;
use App\Models\Project;
use App\Services\PortalWebPushService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PortalNotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $allowed = $this->allowedProjectIds($user);
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());
        $projectId = $request->filled('project_id') ? (int) $request->input('project_id') : null;
        $departmentId = $request->filled('department_id') ? (int) $request->input('department_id') : null;
        $employeeId = $request->filled('employee_id') ? (int) $request->input('employee_id') : null;

        try {
            $fromDate = Carbon::parse($from)->toDateString();
        } catch (\Throwable $e) {
            $fromDate = now()->startOfMonth()->toDateString();
        }
        try {
            $toDate = Carbon::parse($to)->toDateString();
        } catch (\Throwable $e) {
            $toDate = now()->toDateString();
        }

        $query = PortalNotification::query()
            ->withCount([
                'recipients as recipients_count',
                'recipients as delivered_count' => fn ($q) => $q->whereNotNull('delivered_at'),
                'recipients as read_count' => fn ($q) => $q->whereNotNull('read_at'),
            ])
            ->whereDate('created_at', '>=', $fromDate)
            ->whereDate('created_at', '<=', $toDate);

        if ($projectId || $departmentId || $employeeId) {
            $query->whereIn('id', function ($sub) use ($allowed, $projectId, $departmentId, $employeeId) {
                $sub->from('portal_notification_recipients as r')
                    ->join('employees as e', 'e.id', '=', 'r.employee_id')
                    ->select('r.notification_id')
                    ->whereIn('e.project_id', $allowed ?: [0]);
                if ($projectId) {
                    $sub->where('e.project_id', $projectId);
                }
                if ($departmentId) {
                    $sub->where('e.department_id', $departmentId);
                }
                if ($employeeId) {
                    $sub->where('e.id', $employeeId);
                }
            });
        }

        $items = $query->orderByDesc('created_at')->orderByDesc('id')->limit(1000)->get();
        $projects = Project::whereIn('id', $allowed ?: [0])->orderBy('name')->get(['id', 'name']);
        $departments = Department::orderBy('name')->get(['id', 'name']);
        $employees = Employee::where('is_active', true)
            ->whereIn('project_id', $allowed ?: [0])
            ->orderBy('name')
            ->get(['id', 'name', 'job_number', 'project_id', 'department_id']);

        $summary = [
            'count' => $items->count(),
            'recipients' => $items->sum('recipients_count'),
            'delivered' => $items->sum('delivered_count'),
            'read' => $items->sum('read_count'),
        ];

        return view('portal-notifications.index', compact(
            'items',
            'projects',
            'departments',
            'employees',
            'fromDate',
            'toDate',
            'projectId',
            'departmentId',
            'employeeId',
            'summary'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $projectIds = $this->allowedProjectIds($user);
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get(['id', 'name']);
        $departments = Department::orderBy('name')->get(['id', 'name']);
        $employees = Employee::with(['project:id,name', 'department:id,name'])
            ->where('is_active', true)
            ->whereIn('project_id', $projectIds ?: [0])
            ->orderBy('name')
            ->get(['id', 'name', 'job_number', 'project_id', 'department_id', 'job_title']);

        $employeesJson = $employees->map(function ($employee) {
            return [
                'id' => (string) $employee->id,
                'name' => $employee->name,
                'job_number' => (string) ($employee->job_number ?: ('EMP-'.$employee->id)),
                'project_id' => (string) $employee->project_id,
                'department_id' => (string) ($employee->department_id ?? ''),
                'project_name' => $employee->project->name ?? '',
                'department_name' => $employee->department->name ?? '',
                'job_title' => $employee->job_title ?? '',
            ];
        })->values();

        $oldEmployeeIds = collect(old('employee_ids', []))->map(fn ($id) => (string) $id)->values();

        return view('portal-notifications.create', compact(
            'projects',
            'departments',
            'employeesJson',
            'oldEmployeeIds'
        ));
    }

    public function store(Request $request, PortalWebPushService $push)
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'body' => 'required|string|max:4000',
            'project_ids' => 'nullable|array',
            'project_ids.*' => 'integer',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'integer',
            'employee_ids' => 'nullable|array',
            'employee_ids.*' => 'integer',
        ]);

        $allowed = $this->allowedProjectIds($user);
        $projectIds = collect($validated['project_ids'] ?? [])->map(fn ($id) => (int) $id)->intersect($allowed)->values()->all();
        $departmentIds = collect($validated['department_ids'] ?? [])->map(fn ($id) => (int) $id)->filter()->values()->all();
        $employeeIds = collect($validated['employee_ids'] ?? [])->map(fn ($id) => (int) $id)->filter()->values()->all();

        $query = Employee::where('is_active', true)->whereIn('project_id', $allowed ?: [0]);
        if ($projectIds) {
            $query->whereIn('project_id', $projectIds);
        }
        if ($departmentIds) {
            $query->whereIn('department_id', $departmentIds);
        }
        if ($employeeIds) {
            $query->whereIn('id', $employeeIds);
        }

        $targets = $query->pluck('id')->unique()->values();
        if ($targets->isEmpty()) {
            return back()->withInput()->with('error', 'لا يوجد موظفون مطابقون للاختيار.');
        }

        $notification = DB::transaction(function () use ($validated, $user, $projectIds, $departmentIds, $employeeIds, $targets) {
            $item = PortalNotification::create([
                'title' => $validated['title'],
                'body' => $validated['body'],
                'url' => '/employee/inbox',
                'data' => [
                    'project_ids' => $projectIds,
                    'department_ids' => $departmentIds,
                    'employee_ids' => $employeeIds,
                ],
                'created_by' => $user->id,
            ]);

            $now = now();
            $rows = $targets->map(fn ($id) => [
                'notification_id' => $item->id,
                'employee_id' => $id,
                'sent_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();

            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table('portal_notification_recipients')->insert($chunk);
            }

            return $item;
        });

        $pushed = 0;
        foreach ($targets as $employeeId) {
            $pushed += $push->sendToEmployee((int) $employeeId, $notification->id, $notification->title, $notification->body);
        }

        $message = 'تم تسجيل الإشعار لـ '.$targets->count().' موظف.';
        if ($pushed > 0) {
            $message .= ' ووصل إشعار المتصفح إلى '.$pushed.' جهاز.';
        } else {
            $message .= ' إشعار المتصفح لم يُرسل: انسخ نفس مفاتيح VAPID من البوابة إلى .env الخاص بـ HRMS، وتأكد أن الموظف فعّل الإشعارات بعد تسجيل الدخول.';
        }

        return redirect()->route('portal-notifications.show', $notification->id)
            ->with('success', $message);
    }

    public function show($id)
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $item = PortalNotification::findOrFail($id);
        $recipients = DB::table('portal_notification_recipients as r')
            ->join('employees as e', 'e.id', '=', 'r.employee_id')
            ->leftJoin('projects as p', 'p.id', '=', 'e.project_id')
            ->leftJoin('departments as d', 'd.id', '=', 'e.department_id')
            ->where('r.notification_id', $item->id)
            ->select(
                'e.id',
                'e.name',
                'p.name as project_name',
                'd.name as department_name',
                'r.sent_at',
                'r.delivered_at',
                'r.read_at'
            )
            ->orderBy('e.name')
            ->get();

        $stats = [
            'total' => $recipients->count(),
            'delivered' => $recipients->whereNotNull('delivered_at')->count(),
            'read' => $recipients->whereNotNull('read_at')->count(),
        ];

        return view('portal-notifications.show', compact('item', 'recipients', 'stats'));
    }

    private function allowedProjectIds($user): array
    {
        return $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
    }

    private function authorizePage($user): void
    {
        if (!$user || !$user->can('مدير الشؤون الادارية')) {
            abort(403, 'غير مصرح لك بإدارة إشعارات البوابة.');
        }
    }
}
