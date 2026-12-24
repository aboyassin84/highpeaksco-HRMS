<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SidebarComposerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::composer('layouts.navigation', function ($view) {
            $anomaliesCount = 0;
            
            if (Auth::check()) {
                try {
                    $user = Auth::user();
                    $projectIds = $user->projects()->pluck('project_id')->toArray();
                    
                    if (!empty($projectIds)) {
                        $selectedMonth = Carbon::now()->format('Y-m');
                        $date = Carbon::parse($selectedMonth);
                        $startDate = $date->copy()->startOfMonth();
                        $endDate = $date->copy()->endOfMonth();
                        
                        // ✅ جلب سجلات الحضور لجميع مشاريع المستخدم
                        $attendances = \App\Models\Attendance::with(['employee', 'employee.shift'])
                            ->whereHas('employee', function($q) use ($projectIds) {
                                $q->whereIn('project_id', $projectIds);
                            })
                            ->whereBetween('date', [$startDate, $endDate])
                            ->whereNotNull('check_in')
                            ->whereNotNull('check_out')
                            ->get();
                        
                        // نفس خوارزمية الكشف من صفحة anomalies
                        foreach ($attendances as $attendance) {
                            $employee = $attendance->employee;
                            
                            if (!$employee || !$employee->shift) continue;
                            
                            $checkIn = substr($attendance->check_in, 0, 5);
                            $checkOut = substr($attendance->check_out, 0, 5);
                            
                            $checkInTime = Carbon::createFromFormat('H:i', $checkIn);
                            $checkOutTime = Carbon::createFromFormat('H:i', $checkOut);
                            
                            $shiftStart = substr($employee->shift->start_time, 0, 5);
                            $shiftEnd = substr($employee->shift->end_time, 0, 5);
                            $shiftStartTime = Carbon::createFromFormat('H:i', $shiftStart);
                            $shiftEndTime = Carbon::createFromFormat('H:i', $shiftEnd);
                            
                            $isNightShift = $shiftEndTime->lessThan($shiftStartTime);
                            
                            $shiftStartForCompare = clone $shiftStartTime;
                            $shiftEndForCompare = clone $shiftEndTime;
                            
                            if ($isNightShift) {
                                $shiftEndForCompare->addDay();
                            }
                            
                            $checkOutForDuration = clone $checkOutTime;
                            if ($checkOutForDuration->lessThan($checkInTime)) {
                                $checkOutForDuration->addDay();
                            }
                            $workDuration = $checkInTime->diffInMinutes($checkOutForDuration, true);
                            
                            $isAnomaly = false;
                            
                            if ($checkIn == $checkOut) {
                                $isAnomaly = true;
                            }
                            elseif ($checkOutTime->lessThan($checkInTime->copy()->addHours(4))) {
                                $suggestedCheckOut = $checkOutTime->copy()->addHours(12);
                                $suggestedDuration = $checkInTime->diffInMinutes($suggestedCheckOut, true);
                                
                                if ($suggestedDuration >= 6 * 60 && $suggestedDuration <= 10 * 60) {
                                    $isAnomaly = true;
                                }
                            }
                            elseif ($checkInTime->greaterThan($shiftEndTime->copy()->addHours(2)) && 
                                    $checkOutTime->greaterThan($shiftStartTime) && 
                                    $checkOutTime->lessThan($shiftEndTime)) {
                                
                                $suggestedCheckIn = $checkInTime->copy()->subHours(12);
                                
                                if ($suggestedCheckIn->greaterThanOrEqualTo($shiftStartTime->copy()->subHours(2)) && 
                                    $suggestedCheckIn->lessThanOrEqualTo($shiftStartTime->copy()->addHours(2))) {
                                    $isAnomaly = true;
                                }
                            }
                            elseif ($workDuration < 120) {
                                $isAnomaly = true;
                            }
                            elseif ($workDuration > 14 * 60) {
                                $isAnomaly = true;
                            }
                            elseif (!$isNightShift) {
                                if ($checkInTime->greaterThan($shiftEndForCompare->copy()->addHours(2))) {
                                    $isAnomaly = true;
                                }
                                elseif ($checkOutTime->lessThan($shiftStartForCompare->copy()->subHours(2))) {
                                    $isAnomaly = true;
                                }
                                elseif ($checkInTime->greaterThan($shiftEndTime) && $checkOutTime->lessThan($shiftStartTime)) {
                                    $isAnomaly = true;
                                }
                            }
                            else {
                                $earliestAllowedCheckin = $shiftStartTime->copy()->subHours(4);
                                $latestAllowedCheckin = $shiftStartTime->copy()->addHours(2);
                                $checkInForCompare = clone $checkInTime;
                                
                                if ($checkInForCompare->lessThan($earliestAllowedCheckin) || 
                                    $checkInForCompare->greaterThan($latestAllowedCheckin)) {
                                    if (!($checkInForCompare->greaterThanOrEqualTo($shiftStartTime->copy()->subHours(2)) && 
                                          $checkInForCompare->lessThanOrEqualTo($shiftStartTime))) {
                                        $isAnomaly = true;
                                    }
                                }
                                
                                if (!$isAnomaly) {
                                    $earliestAllowedCheckout = $shiftEndTime->copy()->addDay()->subHours(2);
                                    $latestAllowedCheckout = $shiftEndTime->copy()->addDay()->addHours(4);
                                    $checkOutForCompare = clone $checkOutTime;
                                    if ($checkOutForCompare->lessThan($shiftStartTime)) {
                                        $checkOutForCompare->addDay();
                                    }
                                    
                                    if ($checkOutForCompare->lessThan($earliestAllowedCheckout) || 
                                        $checkOutForCompare->greaterThan($latestAllowedCheckout)) {
                                        if (!($checkOutForCompare->greaterThanOrEqualTo($shiftEndTime->copy()->addDay()) && 
                                              $checkOutForCompare->lessThanOrEqualTo($shiftEndTime->copy()->addDay()->addHours(2)))) {
                                            $isAnomaly = true;
                                        }
                                    }
                                }
                                
                                if (!$isAnomaly) {
                                    $checkInNearShiftEnd = abs($checkInTime->diffInMinutes($shiftEndTime, true)) < 120;
                                    $checkOutNearShiftStart = abs($checkOutTime->diffInMinutes($shiftStartTime, true)) < 120;
                                    
                                    if ($checkInNearShiftEnd && $checkOutNearShiftStart) {
                                        $isAnomaly = true;
                                    }
                                }
                            }
                            
                            if ($isAnomaly) {
                                $anomaliesCount++;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $anomaliesCount = 0;
                }
            }
            
            $view->with('anomaliesCount', $anomaliesCount);
        });
    }

    public function register()
    {
        //
    }
}