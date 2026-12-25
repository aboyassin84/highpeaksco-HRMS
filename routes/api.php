<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FingerPrintLogController;
use App\Http\Controllers\FingerprintSyncController;
use App\Http\Controllers\PayrollApiController;
use App\Http\Controllers\PayrollApprovalApiController; 


// الرواتب من جدول الاعتماد (النظام الجديد)
Route::group(['prefix' => 'payroll-approval'], function () {
    // المشروع والشهر
    Route::get('/project', [PayrollApprovalApiController::class, 'getProjectPayrollApproval']);
    Route::get('/project/months', [PayrollApprovalApiController::class, 'getProjectApprovalMonths']);
    Route::get('/project/employees', [PayrollApprovalApiController::class, 'getEmployeeDetailsFromApproval']);
    Route::get('/show', [PayrollApprovalApiController::class, 'showApproval']);
    
    // التحقق من الوجود
    Route::get('/check', [PayrollApprovalApiController::class, 'checkApprovalExists']);
    
    // موظف محدد
    Route::get('/employee/{employeeId}', [PayrollApprovalApiController::class, 'getEmployeePayrollFromApproval']);
    
    // التحقق من البيانات
    Route::get('/validate', [PayrollApprovalApiController::class, 'validatePayrollDataFromApproval']);
    
    // التحقق من التوكن
    Route::get('/check-token', [PayrollApprovalApiController::class, 'checkToken']);
    Route::post('/check-token', [PayrollApprovalApiController::class, 'checkToken']);
});


Route::match(['get', 'post'], '/f/receive', [FingerprintSyncController::class, 'receive']);
Route::match(['get', 'post'], '/f/employees', [FingerprintSyncController::class, 'employees']);
Route::match(['get', 'post'], '/f/projects', [FingerprintSyncController::class, 'projects']);

// النظام القديم المباشر (غير مستخدم — يكتب في fingerprint_logs)
//Route::post('/receiveFinger/Data', [FingerPrintLogController::class, 'receiveFingerprintData']);
//Route::get('/receiveFinger/Data', [FingerPrintLogController::class, 'receiveFingerprintData']);
//Route::get('/fingerprint/project-daily-summary', [FingerPrintLogController::class, 'getProjectDailySummary']);



// ⭐⭐ إضافة الروتس الجديدة - نفس التوكن ⭐⭐
Route::get('/payroll', [PayrollApiController::class, 'getPayrollData']);
Route::get('/payroll/employee/{employeeId}', [PayrollApiController::class, 'getEmployeePayroll']);
Route::get('/payroll/validate', [PayrollApiController::class, 'validatePayrollData']);
Route::get('/payroll/check-token', [PayrollApiController::class, 'checkToken']);
// في routes/api.php
// الطريقة الأولى: GET (مثل النظام القديم)
Route::get('/payroll/external/receive-get', [PayrollApiController::class, 'receiveExternalPayrollGet']);

// الطريقة الثانية: POST (الأفضل)
Route::post('/payroll/external/receive', [PayrollApiController::class, 'receiveExternalPayroll']);

Route::match(['get', 'post'], '/payroll/collect', [PayrollApiController::class, 'collectByFingerprint']);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
