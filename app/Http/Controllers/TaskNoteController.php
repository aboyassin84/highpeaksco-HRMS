<?php

namespace App\Http\Controllers;

use App\Models\TaskNote;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskNoteController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizePage();
        $user = Auth::user();
        $isManager = $this->isNotesManager($user);
        [$from, $to] = $this->dateRange($request);

        TaskNote::where('assigned_to', $user->id)->whereNull('read_at')->update(['read_at' => now()]);

        $query = TaskNote::query()
            ->with(['assignee', 'creator', 'executor'])
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        if ($isManager) {
            $assignedTo = (int) $request->input('user_id', 0);
            $notes = $query
                ->when($assignedTo > 0, fn ($q) => $q->where('assigned_to', $assignedTo))
                ->latest()
                ->get();
            $users = User::query()->orderBy('name')->get(['id', 'name']);
        } else {
            $notes = $query->where('assigned_to', $user->id)->latest()->get();
            $users = collect();
        }

        return view('task-notes.index', compact('notes', 'users', 'isManager', 'from', 'to'));
    }

    public function store(Request $request)
    {
        if (! $this->isNotesManager(Auth::user())) {
            abort(403);
        }

        $data = $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:5000',
        ], [
            'assigned_to.required' => 'اختر المستخدم',
            'title.required' => 'العنوان مطلوب',
            'body.required' => 'الملاحظة مطلوبة',
        ]);

        TaskNote::create([
            'assigned_to' => $data['assigned_to'],
            'title' => $data['title'],
            'body' => $data['body'],
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('task-notes.index', [
            'user_id' => $data['assigned_to'],
            'from' => now()->startOfMonth()->toDateString(),
            'to' => now()->toDateString(),
        ])->with('success', 'تم حفظ المهمة');
    }

    public function execute(TaskNote $taskNote)
    {
        $this->authorizePage();
        $user = Auth::user();

        if ((int) $taskNote->assigned_to !== (int) $user->id) {
            abort(403, 'هذه المهمة غير موجهة إليك');
        }

        if ($taskNote->executed_at === null) {
            $taskNote->update([
                'read_at' => $taskNote->read_at ?? now(),
                'executed_at' => now(),
                'executed_by' => $user->id,
            ]);
        }

        return redirect()->route('task-notes.index', [
            'from' => now()->startOfMonth()->toDateString(),
            'to' => now()->toDateString(),
        ])->with('success', 'تم تسجيل التنفيذ');
    }

    public function report(Request $request)
    {
        if (! $this->isNotesManager(Auth::user())) {
            abort(403);
        }

        [$from, $to] = $this->dateRange($request);
        $userId = (int) $request->input('user_id', 0);
        $users = User::query()->orderBy('name')->get(['id', 'name']);
        $selected = $userId > 0 ? $users->firstWhere('id', $userId) : null;
        $notes = collect();

        if ($selected) {
            $notes = TaskNote::with(['creator', 'executor'])
                ->where('assigned_to', $selected->id)
                ->whereDate('created_at', '>=', $from)
                ->whereDate('created_at', '<=', $to)
                ->latest()
                ->get();
        }

        return view('task-notes.report', compact('users', 'selected', 'notes', 'from', 'to'));
    }

    private function dateRange(Request $request): array
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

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

        if ($fromDate > $toDate) {
            [$fromDate, $toDate] = [$toDate, $fromDate];
        }

        return [$fromDate, $toDate];
    }

    private function isNotesManager($user): bool
    {
        return (bool) ($user && $user->hasPermission('إدارة الملاحظات'));
    }

    private function authorizePage(): void
    {
        $user = Auth::user();
        if (! $user || (! $user->hasPermission('ملاحظات') && ! $this->isNotesManager($user))) {
            abort(403);
        }
    }
}
