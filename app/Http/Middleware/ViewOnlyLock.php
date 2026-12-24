<?php

namespace App\Http\Middleware;

use App\Support\ViewOnly;
use Closure;
use Illuminate\Http\Request;

class ViewOnlyLock
{
    public function handle(Request $request, Closure $next)
    {
        if (!ViewOnly::active()) {
            return $next($request);
        }

        $route = optional($request->route())->getName();
        if (in_array($route, ViewOnly::READ_ROUTES, true)) {
            return $next($request);
        }

        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return $next($request);
        }

        if ($request->has('draw') && $request->has('columns')) {
            return $next($request);
        }

        return $this->deny($request);
    }

    private function deny(Request $request)
    {
        $message = 'صلاحية العرض فقط. يمكن فتح الصفحات، ولا يمكن الإضافة أو التعديل أو الحذف.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => false,
                'success' => false,
                'message' => $message,
            ], 403);
        }

        return redirect()->back()->with('error', $message);
    }
}
