<?php

namespace App\Http\Middleware;

use App\Support\Impersonation;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        // أثناء التقمص نسمح بمشاهدة الحساب غير النشط دون تسجيل خروج
        if (Auth::check() && Auth::user()->status === 'inactive' && !Impersonation::active()) {
            Auth::logout();

            return redirect()->route('login')->with('error', 'حسابك غير نشط، تواصل مع الإدارة.');
        }

        return $next($request);
    }
}
