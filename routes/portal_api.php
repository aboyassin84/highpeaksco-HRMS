<?php

use App\Http\Controllers\PortalEmployeeApiController;
use App\Http\Controllers\PortalOpsApiController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json([
        'success' => true,
        'service' => 'portal',
    ]);
});

Route::get('/ecs/employees', [PortalEmployeeApiController::class, 'searchEmployees']);
Route::get('/ecs/projects', [PortalEmployeeApiController::class, 'projects']);
Route::get('/ecs/employee/{employeeId}', [PortalEmployeeApiController::class, 'ecsEmployee'])
    ->whereNumber('employeeId');
Route::get('/ecs/employee/{employeeId}/photo', [PortalEmployeeApiController::class, 'ecsPhoto'])
    ->whereNumber('employeeId');

Route::get('/bylaw', [PortalOpsApiController::class, 'bylaw']);

Route::get('/employee/{employeeId}', [PortalEmployeeApiController::class, 'employee'])
    ->whereNumber('employeeId');
Route::get('/employee/{employeeId}/payroll/months', [PortalEmployeeApiController::class, 'payrollMonths'])
    ->whereNumber('employeeId');
Route::get('/employee/{employeeId}/payroll', [PortalEmployeeApiController::class, 'payroll'])
    ->whereNumber('employeeId');

Route::get('/employee/{employeeId}/attendance', [PortalOpsApiController::class, 'attendance'])
    ->whereNumber('employeeId');

Route::get('/employee/{employeeId}/requests', [PortalOpsApiController::class, 'requests'])
    ->whereNumber('employeeId');
Route::post('/employee/{employeeId}/requests', [PortalOpsApiController::class, 'storeRequest'])
    ->whereNumber('employeeId');

Route::get('/employee/{employeeId}/notifications', [PortalOpsApiController::class, 'notifications'])
    ->whereNumber('employeeId');
Route::post('/employee/{employeeId}/notifications/opened', [PortalOpsApiController::class, 'markNotificationsOpened'])
    ->whereNumber('employeeId');
Route::post('/employee/{employeeId}/notifications/{notificationId}/read', [PortalOpsApiController::class, 'markNotificationRead'])
    ->whereNumber('employeeId')
    ->whereNumber('notificationId');

Route::get('/employee/{employeeId}/documents', [PortalOpsApiController::class, 'documents'])
    ->whereNumber('employeeId');
Route::get('/employee/{employeeId}/file', [PortalOpsApiController::class, 'file'])
    ->whereNumber('employeeId');

Route::get('/employee/{employeeId}/custody', [PortalOpsApiController::class, 'custody'])
    ->whereNumber('employeeId');
Route::post('/employee/{employeeId}/custody', [PortalOpsApiController::class, 'storeCustody'])
    ->whereNumber('employeeId');

Route::post('/employee/{employeeId}/push/subscribe', [PortalOpsApiController::class, 'subscribePush'])
    ->whereNumber('employeeId');
