<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnnualLeaveBalanceController extends Controller
{
    public function index(Request $request)
    {
        return app(AnnualLeaveController::class)->index($request);
    }

    public function addBalance(Request $request)
    {
        return app(AnnualLeaveController::class)->addLeave($request);
    }
}
