<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'api/f/receive',
        'api/f/employees',
        'api/f/projects',
        'api/payroll/collect',
        'HRMS/api/f/receive',
        'HRMS/api/f/employees',
        'HRMS/api/f/projects',
        'HRMS/api/payroll/collect',
    ];
}
