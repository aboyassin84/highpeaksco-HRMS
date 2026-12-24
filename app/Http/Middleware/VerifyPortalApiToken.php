<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyPortalApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = array_values(array_filter([
            trim((string) config('services.portal.api_token')),
            trim((string) config('services.ecs.api_token')),
        ]));
        if ($expected === []) {
            return response()->json([
                'success' => false,
                'error' => 'واجهة البوابة غير مفعّلة',
            ], 503);
        }

        $received = trim((string) ($request->header('Authorization') ?? ''));
        $received = (string) preg_replace('/^Bearer\s+/i', '', $received);
        if ($received === '') {
            $received = trim((string) $request->header('X-Portal-Token', ''));
        }
        if ($received === '') {
            $received = trim((string) $request->header('X-Ecs-Token', ''));
        }
        if ($received === '') {
            $received = trim((string) $request->query('token', $request->input('token', '')));
        }

        $ok = $received !== '' && collect($expected)->contains(
            fn (string $token) => hash_equals($token, $received)
        );

        if (! $ok) {
            return response()->json([
                'success' => false,
                'error' => 'توكين غير صالح أو مفقود',
            ], 401);
        }

        return $next($request);
    }
}
