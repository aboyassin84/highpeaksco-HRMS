<?php

namespace App\Http\Controllers;

use App\Services\AdminNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct(protected AdminNotificationService $notifications)
    {
    }

    public function index()
    {
        $bundle = $this->bundle();

        return view('notifications.index', [
            'groups' => $bundle['groups'],
            'activeLeaves' => $bundle['activeLeaves'],
            'totalNotifications' => $bundle['total'],
            'urgentCount' => $bundle['urgent'],
        ]);
    }

    public function activeLeaves()
    {
        $bundle = $this->bundle();

        return view('notifications.active_leaves', [
            'activeLeaves' => $bundle['activeLeaves'],
        ]);
    }

    public function dismiss(Request $request, $id)
    {
        return response()->json(['success' => true]);
    }

    public function fetchNotifications()
    {
        $bundle = $this->bundle();

        return response()->json([
            'total' => $bundle['total'],
            'urgent' => $bundle['urgent'],
        ]);
    }

    private function bundle(): array
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        return $this->notifications->build($projectIds, $user->can('منظومة'));
    }
}
