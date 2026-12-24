<?php

namespace App\Http\Controllers;

use App\Models\DeviceClearanceRequest;
use Illuminate\Http\Request;

class DeviceClearanceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        abort_unless($user && $user->can('الأجهزة الإلكترونية'), 403);

        $archive = $request->query('status') === 'archive';
        $from = null;
        $to = null;
        if ($archive) {
            $from = $request->query('from') ?: now()->startOfMonth()->toDateString();
            $to = $request->query('to') ?: now()->toDateString();
            if ($from > $to) {
                [$from, $to] = [$to, $from];
            }
        }

        $requests = DeviceClearanceRequest::forUser($user, $archive ? 'done' : 'open', $from, $to);
        $openCount = DeviceClearanceRequest::openCountFor($user);

        $requests->each(function (DeviceClearanceRequest $item) {
            $item->setRelation('remaining', $item->remainingDevices());
        });

        return view('devices.clearance-requests', compact('requests', 'archive', 'openCount', 'from', 'to'));
    }

    public function complete(Request $request, DeviceClearanceRequest $clearanceRequest)
    {
        $user = auth()->user();
        abort_unless($user && $user->can('الأجهزة الإلكترونية'), 403);

        $projectIds = DeviceClearanceRequest::allowedProjectIds($user);
        if (! in_array((int) $clearanceRequest->project_id, $projectIds, true)) {
            abort(403, 'هذا الطلب خارج المشاريع المسموح لك بها.');
        }

        if ($clearanceRequest->status !== 'open') {
            return back()->with('success', 'تم إغلاق هذا الطلب مسبقاً.');
        }

        $remaining = $clearanceRequest->remainingDevices();
        if ($remaining->isNotEmpty()) {
            $names = $remaining->map(fn ($device) => $device->name.' ('.$device->serial_number.')')->implode('، ');

            return back()->with('error', 'لا يمكن تأكيد الاستلام قبل تسليم كل الأجهزة من صفحة الجهاز. المتبقي: '.$names);
        }

        $data = $request->validate([
            'result' => 'nullable|string|max:1000',
        ]);

        $clearanceRequest->update([
            'status' => 'done',
            'result' => trim((string) ($data['result'] ?? '')) !== ''
                ? trim((string) $data['result'])
                : 'تم استلام العهدة',
            'resolved_by' => $user->id,
            'resolved_at' => now(),
        ]);

        return redirect()
            ->route('devices.clearance-requests.index', ['status' => 'archive'])
            ->with('success', 'تم الرد بأن العهدة استُلمت. يمكن لمدير إنهاء الخدمة إكمال الإجراء.');
    }
}
