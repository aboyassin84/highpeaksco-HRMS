<?php

namespace App\Http\Controllers;

use App\Models\PortalEmployeeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalEmployeeRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        if (empty($projectIds)) {
            return view('portal-employee-requests', [
                'requests' => collect(),
                'status' => $request->get('status', 'pending'),
                'pendingCount' => 0,
            ]);
        }

        $status = $request->get('status', 'pending');
        if (!in_array($status, ['pending', 'approved', 'rejected', 'all'], true)) {
            $status = 'pending';
        }

        $query = PortalEmployeeRequest::with(['employee', 'project', 'decidedBy'])
            ->whereIn('project_id', $projectIds)
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $requests = $query->limit(300)->get();
        $pendingCount = PortalEmployeeRequest::whereIn('project_id', $projectIds)
            ->where('status', 'pending')
            ->count();

        return view('portal-employee-requests', compact('requests', 'status', 'pendingCount'));
    }

    public function decide(Request $request, $id)
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $validated = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'decision_note' => 'nullable|string|max:1000',
        ]);

        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $item = PortalEmployeeRequest::whereIn('project_id', $projectIds)->findOrFail($id);

        if ($item->status !== 'pending') {
            return redirect()->route('portal-employee-requests.index')
                ->with('error', 'تم اتخاذ قرار على هذا الطلب مسبقاً.');
        }

        $item->update([
            'status' => $validated['decision'],
            'decision_note' => $validated['decision_note'] ?: null,
            'decided_by' => $user->id,
            'decided_at' => now(),
        ]);

        $message = $validated['decision'] === 'approved'
            ? 'تم تسجيل الموافقة. الطلب لا يغيّر الحضور ولا الراتب.'
            : 'تم تسجيل الرفض.';

        return redirect()->route('portal-employee-requests.index')
            ->with('success', $message);
    }

    private function authorizePage($user): void
    {
        if (!$user || !$user->can('مدير الشؤون الادارية')) {
            abort(403, 'غير مصرح لك بمراجعة طلبات البوابة.');
        }
    }
}
