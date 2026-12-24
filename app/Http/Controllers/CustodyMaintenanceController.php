<?php

namespace App\Http\Controllers;

use App\Models\CustodyMaintenanceRequest;
use Illuminate\Http\Request;

class CustodyMaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        abort_unless(CustodyMaintenanceRequest::allowedTypes($user) !== [], 403);

        $archive = $request->query('status') === 'archive';
        $from = null;
        $to = null;

        if ($archive) {
            $today = now('Africa/Cairo')->toDateString();
            $defaultFrom = now('Africa/Cairo')->subMonth()->startOfMonth()->toDateString();
            $from = $this->dateOr($request->query('from'), $defaultFrom);
            $to = $this->dateOr($request->query('to'), $today);
            if ($from > $to) {
                [$from, $to] = [$to, $from];
            }
        }

        try {
            $requests = CustodyMaintenanceRequest::forUser($user, $archive ? 'done' : 'open', $from, $to);
            $openCount = CustodyMaintenanceRequest::openCountFor($user);
        } catch (\Throwable $e) {
            $requests = collect();
            $openCount = 0;
        }

        return view('custody-maintenance.index', compact('requests', 'archive', 'openCount', 'from', 'to'));
    }

    public function resolve(Request $request, CustodyMaintenanceRequest $maintenanceRequest)
    {
        $user = auth()->user();
        $allowedTypes = CustodyMaintenanceRequest::allowedTypes($user);
        $allowedProjects = CustodyMaintenanceRequest::allowedProjects($user);

        if (!in_array($maintenanceRequest->asset_type, $allowedTypes, true) || !in_array((int) $maintenanceRequest->project_id, $allowedProjects, true)) {
            abort(403, 'هذا الطلب خارج الصلاحيات أو المشاريع المسموح لك بها.');
        }

        if ($maintenanceRequest->status !== 'open') {
            return back()->with('success', 'تم إغلاق هذا الطلب مسبقاً.');
        }

        $data = $request->validate([
            'result' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'result.required' => 'يرجى كتابة نتيجة الصيانة.',
            'result.min' => 'نتيجة الصيانة قصيرة جداً.',
        ]);

        $maintenanceRequest->update([
            'status' => 'done',
            'result' => trim($data['result']),
            'resolved_by' => auth()->id(),
            'resolved_at' => now(),
        ]);

        return redirect()
            ->route('custody-maintenance.index', ['status' => 'archive'])
            ->with('success', 'تم تسجيل النتيجة. بقي الطلب في سجل الصيانة ويمكن الرجوع إليه في أي وقت.');
    }

    private function dateOr($value, string $fallback): string
    {
        return is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : $fallback;
    }
}
