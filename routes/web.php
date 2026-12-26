<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\Project;
use App\Models\Department;
use App\Models\Employee;
use App\Models\SacrificeDistribution;
    use App\Models\User;


// استدعاء جميع الكونترولرات المستخدمة في التوجيهات
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\OrgChartController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDossierController;
use App\Http\Controllers\EmployeeCommitmentController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceCalendarController;
use App\Http\Controllers\ReportController;
// use App\Http\Controllers\PenaltyBonusController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ShiftManagementController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\PenaltyController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayrollControllerV2;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GeneralReportController;
use App\Http\Controllers\AdvanceController;
use App\Http\Controllers\AllowanceController;
use App\Http\Controllers\SalaryBulkAction;
use App\Http\Controllers\DeletedRecordsController;
use App\Http\Controllers\PayrollManagementController;
use App\Http\Controllers\LeavePassController;
use App\Http\Controllers\AbsencePassController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleAssignmentController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\HousingController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\BoardMemberController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SimCardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\AdvancedReportController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\DailyOvertimeController;
use App\Http\Controllers\ProjectExchangeRateController;
use App\Http\Controllers\DailyWorkersController;
use App\Http\Controllers\PayrollApprovalController;
use App\Http\Controllers\ExternalPayrollController;
use App\Http\Controllers\GeneratorController;
use App\Http\Controllers\MixerController;
use App\Http\Controllers\ApprovedPayrollController;
use App\Http\Controllers\PerformanceReviewController;
use App\Http\Controllers\EmployeeStatementController;

use App\Http\Controllers\PayrollComparisonController;
use App\Http\Controllers\MealAllowanceController;
use App\Http\Controllers\EmployeeMealController;
use App\Http\Controllers\FuelController;
use App\Http\Controllers\CustodyController;
use App\Http\Controllers\AnnualLeaveBalanceController;
use App\Http\Controllers\AttendanceViewController;
use App\Http\Controllers\ScaffoldController;
use App\Http\Controllers\PortalSalaryReleaseController;
use App\Http\Controllers\PortalEmployeeRequestController;
use App\Http\Controllers\PortalNotificationController;
use App\Http\Controllers\PortalBylawController;
use App\Http\Controllers\AttendanceRatingController;
use App\Http\Controllers\GeneralDeductionController;
use App\Http\Controllers\SalaryReportController;
use App\Http\Controllers\LeaveBalancesReportController;
use App\Http\Controllers\EmployeeChangesController;
use App\Http\Controllers\OilManagementController;
use App\Http\Controllers\MissionDaysController;
use App\Http\Controllers\AnnualLeaveController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\FinancialSettlementController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\FreeReportsController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\EmployeeTrainingController;
use App\Http\Controllers\MemoController;
use App\Http\Controllers\TaskNoteController;
use App\Http\Controllers\DailyMovementAlertController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HousingManagementController;
use App\Http\Controllers\JobTitleController;
use App\Http\Controllers\JobTitleManpowerController;
use App\Http\Controllers\HRLetterController;
use App\Http\Controllers\PayrollInComparisonController;
use App\Http\Controllers\ComprehensiveReportController;
use App\Http\Controllers\FingerprintAttendanceDiffController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\EmployeeDirectiveController;
use App\Http\Controllers\ProjectMonthLockController;






/*
|--------------------------------------------------------------------------
| التوجيهات العامة (غير محمية)
|--------------------------------------------------------------------------
*/
// أضف هذا الـ Route في ملف routes/web.php
Route::get('/external/employee-photo/{id}/{token}', [App\Http\Controllers\EmployeeController::class, 'showExternalPhoto'])
    ->name('external.employee-photo');
    

// صفحة فارغة للاستخدام العام
Route::get('/empty', function () {
    return view('Empty');
});

/*
|--------------------------------------------------------------------------
| التوجيهات المحمية (متاحة للمستخدمين المسجلين فقط)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {




Route::middleware(['auth'])->group(function () {
    Route::get('/attendance/recalculate-single-day', [AttendanceController::class, 'showSingleEmployeeForm'])->name('attendance.recalculate.form');
    Route::post('/attendance/recalculate-single-day', [AttendanceController::class, 'recalculateSingleDay'])->name('attendance.recalculate.single-day');
    
 // إعادة احتساب شهر كامل
    Route::get('/attendance/recalculate-full-month', [AttendanceController::class, 'recalculateFullMonthForm'])->name('attendance.recalculate.full-month.form');
    
    Route::post('/attendance/recalculate-full-month', [AttendanceController::class, 'recalculateFullMonth'])->name('attendance.recalculate.full-month');    
    
    Route::get('/attendance/recalculate/search', [AttendanceController::class, 'searchEmployees'])
    ->name('attendance.recalculate.search');
});



// إضافة هذا الراوت
Route::get('/home', [HomeController::class, 'index'])->name('home');




    // إدارة الأقسام
    Route::resource('departments', DepartmentController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('org-chart', [OrgChartController::class, 'index'])->name('org-chart.index');
    Route::post('org-chart', [OrgChartController::class, 'store'])->name('org-chart.store');
    Route::put('org-chart/{node}', [OrgChartController::class, 'update'])->name('org-chart.update');
    Route::post('org-chart/{node}/move', [OrgChartController::class, 'move'])->name('org-chart.move');
    Route::delete('org-chart/{node}', [OrgChartController::class, 'destroy'])->name('org-chart.destroy');
    

// Routes للمسميات الوظيفية
Route::resource('job_titles', JobTitleController::class);
Route::get('/reports/job-title-manpower', [JobTitleManpowerController::class, 'index'])
    ->name('reports.job-title-manpower');

    // إدارة الأقسام
    Route::resource('projects', ProjectController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('project-costs', [ProjectController::class, 'projectCosts'])->name('projectCosts');
    Route::post('project-costs/report', [ProjectController::class, 'report'])->name('report.project_costs');
      // إضافة المسار الجديد
    Route::post('projects/{project}/toggle-status', [ProjectController::class, 'toggleStatus'])
        ->name('projects.toggleStatus');
    
    Route::get('user-projects', [App\Http\Controllers\UserProjectController::class, 'index'])->name('user_projects.index');
Route::get('user-projects/{id}/edit', [App\Http\Controllers\UserProjectController::class, 'edit'])->name('user_projects.edit');
Route::put('user-projects/{id}', [App\Http\Controllers\UserProjectController::class, 'update'])->name('user_projects.update');

    // إدارة السلف
    Route::get('/advances', [AdvanceController::class, 'index'])->name('advances.index');
    Route::post('/advances', [AdvanceController::class, 'store'])->name('advances.store');
    Route::put('/advances/{id}', [AdvanceController::class, 'update'])->name('advances.update');
    Route::delete('/advances/{id}', [AdvanceController::class, 'destroy'])->name('advances.destroy');
    Route::post('/advances/defer', [AdvanceController::class, 'defer'])->name('advances.defer');
    Route::post('/advances/deferrals/{deferralId}', [AdvanceController::class, 'removeDeferral'])->name('advances.remove_deferral');
    Route::get('/advances/filter/{status}', [AdvanceController::class, 'filterByStatus'])->name('advances.filter');

    // إدارة العلاوات و المكافئات
    Route::resource('allowances', AllowanceController::class)->only(['index', 'store', 'update', 'destroy']);

  // تقرير التقييم
    Route::get('/employees/evaluation-report', [EmployeeController::class, 'evaluationReport'])
        ->name('employees.evaluation-report');

    // حفظ تقييم موظف واحد
    Route::post('/employees/{employee}/update-evaluation', [EmployeeController::class, 'updateEvaluation'])
        ->name('employees.update-evaluation');

    // حفظ تقييمات متعددة
    Route::post('/employees/bulk-update-evaluations', [EmployeeController::class, 'bulkUpdateEvaluations'])
        ->name('employees.bulk-update-evaluations');






    // إدارة الموظفين
        Route::get('/employees/salary-report', [EmployeeController::class, 'salaryReport'])->name('employees.salary-report');
Route::get('/employees/project-report', [EmployeeController::class, 'projectReport'])->name('employees.project-report');


Route::get('/documents/{id}/view', [EmployeeController::class, 'viewDocument'])
    ->name('documents.view');
Route::get('/documents/{id}/download', [EmployeeController::class, 'downloadDocument'])
    ->name('documents.download');
Route::get('/public/storage/documents/{filename}', [EmployeeController::class, 'serveStoredDocument'])
    ->where('filename', '[A-Za-z0-9._-]+');
Route::get('/storage/documents/{filename}', [EmployeeController::class, 'serveStoredDocument'])
    ->where('filename', '[A-Za-z0-9._-]+');

 // تحديث نوع المستند - استخدام POST
Route::post('/documents/{id}/update-type', [EmployeeController::class, 'updateDocumentType'])
    ->name('documents.update-type');

// تحديث وصف المستند - استخدام POST
Route::post('/documents/{id}/update-description', [EmployeeController::class, 'updateDocumentDescription'])
    ->name('documents.update-description');

// حذف المستند - استخدام POST مع _method=DELETE
Route::post('/documents/{id}/delete', [EmployeeController::class, 'destroyDocument'])
    ->name('documents.delete');
    
    // =============================================
// تقرير النواقص في ملفات الموظفين
// =============================================
Route::get('/employees/missing-data-report', [EmployeeController::class, 'missingDataReport'])
    ->name('employees.missing-data-report');
    Route::get('/employees/commitment-report/employees', [EmployeeCommitmentController::class, 'employees'])->name('employees.commitment-employees');
    Route::get('/employees/commitment-report/print', [EmployeeCommitmentController::class, 'print'])->name('employees.commitment-print');
    Route::get('/employees/commitment-report', [EmployeeCommitmentController::class, 'index'])->name('employees.commitment-report');

    Route::match(['get', 'post'], '/employees/datatable', [EmployeeController::class, 'datatable'])->name('employees.datatable');
    Route::get('/employee-dossier', [EmployeeDossierController::class, 'index'])->name('employee-dossier.index');
    Route::get('/employee-dossier/search-employees', [EmployeeDossierController::class, 'searchEmployees'])->name('employee-dossier.search-employees');
    Route::get('/employee-dossier/{employee}', [EmployeeDossierController::class, 'show'])->name('employee-dossier.show');

    Route::get('employees/{employee}/print-file', [EmployeeController::class, 'printFile'])->name('employees.print-file');
    Route::resource('employees', EmployeeController::class);
    Route::get('/employee-directives/project-employees', [EmployeeDirectiveController::class, 'employees'])->name('employee-directives.project-employees');
    Route::delete('/employee-directives/files/{file}', [EmployeeDirectiveController::class, 'destroyFile'])->name('employee-directives.files.destroy');
    Route::resource('employee-directives', EmployeeDirectiveController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/census-cards/report', [EmployeeController::class, 'censusCardReport'])->name('census-cards.report');
    Route::get('employees/{employee}/changes', [EmployeeController::class, 'showChanges'])->name('employees.changes');
    
    // إضافة بطاقة حصر للموظف
    Route::post('/employees/add-census-card', [EmployeeController::class, 'addCensusCard'])->name('employees.add-census-card');
    
    // في routes/web.php

Route::post('/employees/save-reference', [EmployeeController::class, 'saveReferenceNumber'])->name('employees.save-reference');


// صفحة إدارة إخفاء الرواتب
Route::get('/admin/hide-salary', [EmployeeController::class, 'showHideSalaryPage'])
    ->name('admin.hide-salary')
    ->middleware(['auth']);

Route::post('/admin/hide-salary', [EmployeeController::class, 'updateHiddenSalary'])
    ->name('admin.hide-salary.update')
    ->middleware(['auth']);



    
    // إدارة طلبات الإجازة
    Route::resource('leave_requests', LeaveRequestController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('leave_requests/{leaveRequest}/view_pdf', [LeaveRequestController::class, 'viewPdf'])->name('leave_requests.view_pdf');
    Route::get('leave_requests/{leaveRequest}/download_pdf', [LeaveRequestController::class, 'downloadPdf'])->name('leave_requests.download_pdf');    



/*
|--------------------------------------------------------------------------
| Routes الخاصة بإدارة العقود
|--------------------------------------------------------------------------
*/
Route::prefix('contracts')->name('contracts.')->middleware(['auth'])->group(function () {
    // صفحة إدارة العقود
    Route::get('/manage', [ContractController::class, 'manageContracts'])->name('manage');
    
    // تقرير العقود
    Route::get('/report', [ContractController::class, 'contractReport'])->name('report');
    
    // إضافة عقد جديد
    Route::post('/add', [ContractController::class, 'addContract'])->name('add');
    
    // تجديد عقد
    Route::post('/renew/{employee}', [ContractController::class, 'renewContract'])->name('renew');
    
    // إلغاء عقد
    Route::delete('/{employee}', [ContractController::class, 'removeContract'])->name('remove');
    
    // API: جلب موظفي المشروع
    Route::get('/get-employees', [ContractController::class, 'getProjectEmployees'])->name('get-employees');
    
    // طباعة عقد
    Route::get('/{employee}/print', [ContractController::class, 'printContract'])->name('print');
    Route::post('/deliver/{employee}', [ContractController::class, 'deliverContract'])->name('deliver');
    
    Route::put('/update-reference/{contract}', [ContractController::class, 'updateReference'])
    ->name('update-reference');
});

/*
|--------------------------------------------------------------------------
| Routes الخاصة بإدارة العقود
|--------------------------------------------------------------------------
*/

// Route::prefix('contracts')->name('contracts.')->middleware(['auth'])->group(function () {
//     // صفحة إدارة العقود
//     Route::get('/manage', [EmployeeController::class, 'manageContracts'])->name('manage');
    
//     // إضافة عقد جديد
//     Route::post('/add', [EmployeeController::class, 'addContract'])->name('add');
    
//     // تجديد عقد
//     Route::post('/renew/{employee}', [EmployeeController::class, 'renewContract'])->name('renew');
    
//     // إلغاء عقد
//     Route::delete('/{employee}', [EmployeeController::class, 'removeContract'])->name('remove');
    
//     // API: جلب موظفي المشروع (للاستخدام في AJAX)
//     Route::get('/get-employees', [EmployeeController::class, 'getProjectEmployees'])->name('get-employees');
//     // في routes/web.php
// Route::get('/{employee}/print', [EmployeeController::class, 'printContract'])->name('print');
// });

    // إدارة الحضور
    Route::get('/attendance/calendar', [AttendanceCalendarController::class, 'index'])->name('attendance.calendar');
    Route::get('/attendance/calendar/employees', [AttendanceCalendarController::class, 'employees'])->name('attendance.calendar.employees');
    Route::get('/attendance/calendar/data', [AttendanceCalendarController::class, 'data'])->name('attendance.calendar.data');
    Route::post('/attendance/calendar', [AttendanceCalendarController::class, 'store'])->name('attendance.calendar.store');

    // روت لعدد الحضور فى اليوم
    Route::get('/attendances/daily-count', [AttendanceController::class, 'getDailyAttendanceCount'])->name('attendances.dailyCount');
        // التقرير العام الملخص
    // تقارير الحضور
Route::get('/attendance/monthly-report', [AttendanceController::class, 'monthlyReport'])->name('attendance.monthly_report');
Route::get('/attendance/monthly-report-data', [AttendanceController::class, 'monthlyReportData'])->name('attendance.monthly_report_data');
Route::get('/attendance/employee-monthly-details/{employee}', [AttendanceController::class, 'employeeMonthlyDetails'])->name('attendance.employee_monthly_details');

// API للأقسام
Route::get('/api/departments-by-project/{project}', function($projectId) {
    $departments = \App\Models\Department::whereHas('employees', function($q) use ($projectId) {
        $q->where('project_id', $projectId);
    })->get(['id', 'name']);
    return response()->json($departments);
});



Route::resource('attendances', AttendanceController::class)->only([
    'index', 'store', 'update', 'destroy', 'edit' // ← أضفنا 'edit'
]);

    Route::get('/attendances/data', [AttendanceController::class, 'getData'])->name('attendances.data');
    Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');
    Route::get('/attendances/check', [AttendanceController::class, 'checkAttendanceExists'])->name('attendances.checkAttendanceExists');
    Route::get('/attendances/late-count', [AttendanceController::class, 'getLateCount'])->name('attendances.getLateCount');
    Route::get('/holidays/check-official-holiday', [AttendanceController::class, 'checkOfficialHoliday'])->name('holidays.checkOfficialHoliday');
    Route::post('/attendances/check-out', [AttendanceController::class, 'storeCheckOut'])->name('attendances.storeCheckOut');
    Route::get('/attendances/get-employees-with-check-in-only', [AttendanceController::class, 'getEmployeesWithCheckInOnly'])->name('attendances.getEmployeesWithCheckInOnly');
    Route::get('/attendances/get-attendance', [AttendanceController::class, 'getAttendance'])->name('attendances.getAttendance');
    // لغياابات المتكررة
    Route::get('/attendance/consecutive-absences', [AttendanceController::class, 'consecutiveAbsences'])
    ->name('attendance.consecutive-absences');
    
    
    Route::get('/vip-attendance', [AttendanceController::class, 'vipIndex'])->name('vip_attendance.index');
    Route::post('/vip-attendance', [AttendanceController::class, 'vipStore'])->name('vip_attendance.store');
    
    Route::get('/attendance/regular', [AttendanceController::class, 'regularIndex'])->name('attendance.regular');
    Route::post('/attendance/regular/store', [AttendanceController::class, 'regularStore'])->name('attendance.regular.store');
    
    
    Route::get('/attendance/check-in-only', [AttendanceController::class, 'checkInOnlyIndex'])->name('attendance.check_in_only');
    Route::post('/attendance/check-in-only', [AttendanceController::class, 'checkInOnlyStore'])->name('attendance.check_in_only.store');
    
    Route::get('/attendance/check-out-only', [AttendanceController::class, 'checkOutOnlyIndex'])->name('attendance.check_out_only');
    Route::post('/attendance/check-out-only', [AttendanceController::class, 'checkOutOnlyStore'])->name('attendance.check_out_only.store');
    
Route::prefix('daily-workers')->group(function () {
    Route::get('/', [DailyWorkersController::class, 'index'])->name('daily-workers.index');
    Route::post('/', [DailyWorkersController::class, 'store'])->name('daily-workers.store');
    Route::put('/{id}', [DailyWorkersController::class, 'update'])->name('daily-workers.update');
    Route::delete('/{id}', [DailyWorkersController::class, 'destroy'])->name('daily-workers.destroy');
    Route::post('/{id}/toggle-payroll', [DailyWorkersController::class, 'togglePayroll'])->name('daily-workers.toggle-payroll');
    Route::post('/toggle-all-payroll', [DailyWorkersController::class, 'toggleAllPayroll'])->name('daily-workers.toggle-all-payroll');
    Route::get('/project/{id}/info', [DailyWorkersController::class, 'getProjectInfo'])->name('daily-workers.project-info');
});

Route::get('/attendances/check-month-locked', [App\Http\Controllers\AttendanceController::class, 'checkMonthLocked'])
    ->name('attendances.check-month-locked');
    
    /**
 * عرض الحالات الشاذة في تسجيلات الحضور
 */
    Route::get('/attendance/anomalies', [AttendanceController::class, 'anomalies'])->name('attendance.anomalies');
    

    Route::get('/attendances/performance-report', [App\Http\Controllers\AttendanceController::class, 'performanceReport'])
    ->name('attendances.performance-report');
    
    Route::get('/attendances/duplicate-devices-report',
    [App\Http\Controllers\AttendanceController::class, 'duplicateDevicesReport'])
    ->name('attendances.duplicate-devices-report');
    
    
    
    // صفحة عرض الحضور فقط (خفيفة)
Route::get('/attendance-view', [AttendanceViewController::class, 'index'])->name('attendance.view.index');
Route::get('/attendance-view/data', [AttendanceViewController::class, 'getData'])->name('attendance.view.data');
Route::get('/attendance-view/notes', [App\Http\Controllers\AttendanceViewController::class, 'getUniqueNotes'])->name('attendance.view.notes');
    
// أعتماد المرتبات
// روابط اعتماد المرتبات
Route::middleware(['auth', 'verified'])->group(function () {
    
    // ============================================
    // 📋 قائمة الاعتمادات
    // ============================================
    Route::get('/payroll/approvals', 
        [PayrollApprovalController::class, 'index'])
        ->name('payroll.approvals.index');
    
    // ============================================
    // 👁️ معاينة الاعتماد (قبل الاعتماد)
    // ============================================
    Route::get('/payroll/approval/preview/{project}/{month}', 
        [PayrollApprovalController::class, 'preview'])
        ->name('payroll.approval.preview');
    
    // ============================================
    // 💾 حفظ الاعتماد
    // ============================================
    Route::post('/payroll/approval/store', 
        [PayrollApprovalController::class, 'store'])
        ->name('payroll.approval.store');

    Route::middleware('can:اعتماد دفعة')->group(function () {
        Route::get('/payroll/batch-approval',
            [PayrollApprovalController::class, 'createBatch'])
            ->name('payroll.batch-approval');
        Route::post('/payroll/batch-approval/month',
            [PayrollApprovalController::class, 'saveBatchMonth'])
            ->name('payroll.batch-approval.month');
        Route::get('/payroll/batch-approval/projects',
            [PayrollApprovalController::class, 'batchProjects'])
            ->name('payroll.batch-approval.projects');
        Route::post('/payroll/batch-approval/projects',
            [PayrollApprovalController::class, 'saveBatchProjects'])
            ->name('payroll.batch-approval.projects.save');
        Route::get('/payroll/batch-approval/summary',
            [PayrollApprovalController::class, 'batchSummary'])
            ->name('payroll.batch-approval.summary');
        Route::get('/payroll/batch-approval/employees',
            [PayrollApprovalController::class, 'batchEmployees'])
            ->name('payroll.batch-approval.employees');
        Route::post('/payroll/batch-approval/print-selected',
            [PayrollApprovalController::class, 'printBatchSelection'])
            ->middleware('can:طباعة الاعتماد الجزئي')
            ->name('payroll.batch-approval.print');
        Route::post('/payroll/batch-approval',
            [PayrollApprovalController::class, 'storeBatch'])
            ->name('payroll.batch-approval.store');
    });

    Route::middleware('can:اعتمادات الدفعات')->group(function () {
        Route::get('/payroll/batch-approvals',
            [PayrollApprovalController::class, 'batchApprovals'])
            ->name('payroll.batch-approvals');
        Route::get('/payroll/batch-approvals/batches',
            [PayrollApprovalController::class, 'batchApprovalsList'])
            ->name('payroll.batch-approvals.batches');
        Route::get('/payroll/batch-approvals/review',
            [PayrollApprovalController::class, 'batchApprovalsReview'])
            ->name('payroll.batch-approvals.review');
        Route::get('/payroll/batch-approvals/details',
            [PayrollApprovalController::class, 'batchApprovalsDetails'])
            ->name('payroll.batch-approvals.details');
        Route::get('/payroll/batch-approvals/print',
            [PayrollApprovalController::class, 'printApprovedBatches'])
            ->middleware('can:طباعة الاعتماد الجزئي')
            ->name('payroll.batch-approvals.print');
        Route::post('/payroll/batch-approvals/{approval}/financial-claim',
            [PayrollApprovalController::class, 'markFinancialClaim'])
            ->name('payroll.batch-approvals.financial-claim');
        Route::get('/payroll/batch-approvals/{approval}/print',
            [PayrollApprovalController::class, 'printApprovedBatch'])
            ->middleware('can:طباعة الاعتماد الجزئي')
            ->name('payroll.batch-approvals.print-one');
    });

    Route::get('/month-locks', [ProjectMonthLockController::class, 'index'])
        ->name('month-locks.index');
    Route::post('/month-locks', [ProjectMonthLockController::class, 'store'])
        ->name('month-locks.store');
    Route::delete('/month-locks', [ProjectMonthLockController::class, 'destroy'])
        ->name('month-locks.destroy');
    
    // ============================================
    // 📄 عرض الاعتماد المعتمد (بدون فلاتر)
    // ============================================
    Route::get('/payroll/approval/{approval}', 
        [PayrollApprovalController::class, 'show'])
        ->name('payroll.approval.show');
    Route::post('/payroll/approval/{approval}/reverse',
        [PayrollApprovalController::class, 'reverse'])
        ->name('payroll.approval.reverse');
    
    // ============================================
    // 🆕 عرض الاعتماد مع الفلاتر ⭐⭐ الجديد
    // ============================================
    Route::get('/payroll/approval/{approval}/filtered', 
        [PayrollApprovalController::class, 'showWithFilters'])
        ->name('payroll.approval.show.with.filters');
    
    // ============================================
    // 🖨️ طباعة الاعتماد (تطبق الفلاتر من الجلسة تلقائياً)
    // ============================================
    Route::get('/payroll/approval/{approval}/print', 
        [PayrollApprovalController::class, 'print'])
        ->name('payroll.approval.print');
    
    // ============================================
    // 👤 عرض تفاصيل لقطة موظف
    // ============================================
    Route::get('/payroll/snapshot-details/{snapshot}', 
        [PayrollApprovalController::class, 'showSnapshotDetails'])
        ->name('payroll.snapshot.details');
    
    // ============================================
    // 📊 مقارنة بين شهرين
    // ============================================
    Route::get('/payroll/approval/compare-months', 
        [PayrollApprovalController::class, 'compareMonths'])
        ->name('payroll.approval.compare-months');
    
    // ============================================
    // 🖨️ طباعة مقارنة الشهور
    // ============================================
    Route::get('/payroll/approval/print-comparison', 
        [PayrollApprovalController::class, 'printComparison'])
        ->name('payroll.approval.print-comparison');
});
// جلب موظفي الاعتماد
Route::get('/payroll/approval/{approval}/employees', 
    [PayrollApprovalController::class, 'getApprovalEmployees'])
    ->name('payroll.approval.employees');
    
    Route::post('/payroll/employees-batch/{approval_id}', function($approvalId, Request $request) {
    $employeeIds = $request->input('employee_ids', []);
    $employees = \App\Models\MonthlyPayrollSnapshot::whereIn('id', $employeeIds)->get();
    return response()->json($employees);
})->name('payroll.employees.batch');
    
    
// تقارير مقارنة الرواتب
Route::get('/payroll/compare-months', [PayrollApprovalController::class, 'compareMonths'])
    ->name('payroll.compare.months')
    ->middleware('auth');
    
    
    
    // نظام الرواتب المعتمدة
Route::prefix('approved-payroll')->name('approved.payroll.')->middleware(['auth'])->group(function () {
    Route::get('/select', [ApprovedPayrollController::class, 'select'])->name('select');
    Route::post('/process', [ApprovedPayrollController::class, 'process'])->name('process');
    Route::get('/summary', [ApprovedPayrollController::class, 'summary'])->name('summary');
    // أضف هذه السطور في ملف routes/web.php

// مسارات الرواتب المعتمدة - متعددة الشهور
Route::get('select-multi', [ApprovedPayrollController::class, 'selectMultiMonths'])->name('select.multi');
Route::get('summary-multi', [ApprovedPayrollController::class, 'summaryMultiMonths'])->name('summary.multi');
});


// في routes/web.php
// routes/web.php
Route::middleware(['auth'])->group(function () {
    Route::prefix('performance')->name('performance.')->group(function () {
        Route::get('/', [PerformanceReviewController::class, 'index'])->name('index');
        Route::post('/', [PerformanceReviewController::class, 'store'])->name('store');
        Route::put('/{performanceReview}', [PerformanceReviewController::class, 'update'])->name('update');
        Route::delete('/{performanceReview}', [PerformanceReviewController::class, 'destroy'])->name('destroy');
    });
});

// =============================================
// Routes الحذف المباشر (ضعها في البداية)
// =============================================
Route::delete('/penalties/{employeePenalty}', [ReportController::class, 'destroyPenalty'])->name('penalties.destroyPenalty');
Route::delete('/bonuses/{employeeBonus}', [ReportController::class, 'destroyBonus'])->name('bonuses.destroyBonus');

// =============================================
// Routes طلبات الحذف (Deletion Requests)
// =============================================
Route::post('/reports/penalties/{employeePenalty}/request-delete', [ReportController::class, 'requestDestroyPenalty'])->name('penalties.requestDestroy');
Route::post('/reports/bonuses/{employeeBonus}/request-delete', [ReportController::class, 'requestDestroyBonus'])->name('bonuses.requestDestroy');

Route::middleware(['auth', 'can:الحذف المعلق'])->group(function () {
    Route::post('/deletion-requests/{deletionRequest}/approve', [ReportController::class, 'approveDeletion'])->name('deletion-requests.approve');
    Route::post('/deletion-requests/{deletionRequest}/reject', [ReportController::class, 'rejectDeletion'])->name('deletion-requests.reject');
    Route::get('/deletion-requests/pending', [ReportController::class, 'pendingDeletions'])->name('deletion-requests.pending');
});

// =============================================
// Routes التقارير
// =============================================
Route::get('reports', [ReportController::class, 'penaltiesAndBonuses'])->name('reports.penalties_and_bonuses');
Route::put('reports/penalties/{employeePenalty}', [ReportController::class, 'updatePenalty'])->name('reports.penalties.update');
Route::put('/bonuses/{employeeBonus}', [ReportController::class, 'updateBonus'])->name('bonuses.update');
Route::post('/addOvertimeBonus', [ReportController::class, 'addOvertimeBonus'])->name('reports.addOvertimeBonus');
Route::get('/reports/overtime-comparison', [ReportController::class, 'overtimeComparison'])->name('reports.overtime.comparison');

// إضافة مسار إضافي للمكافآت الإضافية
Route::post('/add-overtime-bonus', [ReportController::class, 'addOvertimeBonus'])->name('reports.addOvertimeBonus');

// تحويل الغياب إلى إجازة
Route::put('/reports/convert-absence/{employeePenalty}', [ReportController::class, 'convertAbsence'])
    ->name('reports.convertAbsence')
    ->middleware('auth');

// تقرير الخصومات المحذوفة
Route::get('/reports/deleted-penalties-summary', [ReportController::class, 'getDeletedPenaltiesSummary'])
    ->name('reports.deleted-penalties-summary');

// تقارير مفصلة
Route::get('/reports/detailed-penalties', [ReportController::class, 'detailedPenaltiesReport'])->name('reports.detailed_penalties');
Route::get('/reports/detailed-bonuses', [ReportController::class, 'detailedBonusesReport'])->name('reports.detailed_bonuses');

// حذف الخصومات والمكافآت (AJAX - بدون ريفريش)
Route::delete('/penalties/{employeePenalty}/ajax', [ReportController::class, 'destroyPenaltyAjax'])->name('penalties.destroy.ajax');
Route::delete('/bonuses/{employeeBonus}/ajax', [ReportController::class, 'destroyBonusAjax'])->name('bonuses.destroy.ajax');

// سجل المحذوفات
Route::get('/reports/deleted-records', [DeletedRecordsController::class, 'index'])->name('reports.deleted_records');
Route::put('/deleted-records/update-reason', [DeletedRecordsController::class, 'updateReason'])->name('deleted_records.update_reason');


    
    Route::get('/reports/deleted-records', [DeletedRecordsController::class, 'index'])->name('reports.deleted_records');
    Route::put('/deleted-records/update-reason', [DeletedRecordsController::class, 'updateReason'])
    ->name('deleted_records.update_reason');

    

    // إدارة الشفتات
    Route::resource('shifts', ShiftController::class)->only(['index', 'store', 'update', 'destroy']);
    


Route::middleware(['auth'])->group(function () {
    Route::get('/shift-management', [ShiftManagementController::class, 'index'])->name('shift-management.index');
    Route::post('/shift-management/update', [ShiftManagementController::class, 'updateShifts'])->name('shift-management.update');
    
    // API route لجلب الأقسام (AJAX)
    Route::get('/shift-management/departments-by-project', [ShiftManagementController::class, 'getDepartmentsByProject'])->name('shift-management.departments-by-project');
});

    // إدارة العطل الرسمية
    Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
    Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
    Route::put('/holidays/{holiday}', [HolidayController::class, 'update'])->name('holidays.update');
    Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

    // صفحة تقرير المرتب للموظف
    // Route::get('/salary-report/{employee}', [PenaltyBonusController::class, 'salaryReport'])->name('salary_report');

    // إدارة الرواتب النهائية
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/payroll/export/excel', [PayrollController::class, 'exportExcel'])->name('payroll.export.excel');
    Route::get('/payroll/export/pdf', [PayrollController::class, 'exportPdf'])->name('payroll.export.pdf');
    Route::post('/payroll/add-penalty', [PayrollController::class, 'addPenalty'])->name('payroll.add_penalty');
    Route::post('/payroll/add-bonus', [PayrollController::class, 'addBonus'])->name('payroll.add_bonus');
    Route::post('/payroll/approve', [PayrollController::class, 'approvePayroll'])->name('payroll.approve');
    // إضافة Route جديد في web.php
    Route::get('/payroll/summary', [PayrollController::class, 'summary'])->name('payroll.summary');
    
Route::get('/payroll/summary-excluded', [PayrollController::class, 'summaryExcluded'])->name('payroll.summary.excluded');

Route::get('/payroll/print-light', [PayrollController::class, 'printLight'])->name('payroll.print-light');

Route::post('/payroll/toggle-monthly-exclusion', [PayrollController::class, 'toggleMonthlyExclusion']) ->name('payroll.toggle-monthly-exclusion');

Route::get('/employee-payroll-details/{employeeId}', [PayrollController::class, 'getEmployeePayrollDetails'])->name('employee.payroll.details');

Route::get('/employee-payroll-details/{employee}', [PayrollController::class, 'employeePayrollDetails'])->name('employee.payroll.details');

Route::get('/payroll/select-projects', [PayrollController::class, 'selectProjects'])->name('payroll.select-projects'); 
Route::post('/payroll/process-selected-projects', [PayrollController::class, 'processSelectedProjects'])->name('payroll.process-selected-projects');

Route::get('/payroll/projects-summary', [PayrollController::class, 'projectsSummary'])->name('payroll.projects-summary');
Route::post('/payroll/clear-cache', [PayrollController::class, 'clearCache'])->name('payroll.clear-cache');


// أسعار الصرف للمشاريع
Route::resource('exchange-rates', ProjectExchangeRateController::class)->except(['show']);

// مسار التحقق من التكرار (Ajax)
Route::post('/exchange-rates/check-duplicate', [ProjectExchangeRateController::class, 'checkDuplicate'])
    ->name('exchange-rates.check-duplicate');
    
    

// إضافة هذا المسار
Route::get('/compare-payrolls/{month?}', [PayrollComparisonController::class, 'comparePayrolls'])
    ->name('compare.payrolls');

//أبلكيشن الموبايل — إظهار المرتب غير المعتمد في البوابة
Route::middleware(['auth'])->prefix('portal-salary-release')->name('portal-salary-release.')->group(function () {
    Route::get('/', [PortalSalaryReleaseController::class, 'index'])->name('index');
    Route::post('/', [PortalSalaryReleaseController::class, 'store'])->name('store');
    Route::post('{id}/refresh', [PortalSalaryReleaseController::class, 'refresh'])->name('refresh');
    Route::delete('{id}', [PortalSalaryReleaseController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('portal-employee-requests')->name('portal-employee-requests.')->group(function () {
    Route::get('/', [PortalEmployeeRequestController::class, 'index'])->name('index');
    Route::post('{id}/decide', [PortalEmployeeRequestController::class, 'decide'])->name('decide');
});

Route::middleware(['auth'])->prefix('portal-notifications')->name('portal-notifications.')->group(function () {
    Route::get('/', [PortalNotificationController::class, 'index'])->name('index');
    Route::get('create', [PortalNotificationController::class, 'create'])->name('create');
    Route::post('/', [PortalNotificationController::class, 'store'])->name('store');
    Route::get('{id}', [PortalNotificationController::class, 'show'])->name('show');
});

Route::middleware(['auth'])->prefix('portal-bylaws')->name('portal-bylaws.')->group(function () {
    Route::get('/', [PortalBylawController::class, 'edit'])->name('edit');
    Route::post('/', [PortalBylawController::class, 'update'])->name('update');
});

// النسخة التجريبية V2
Route::prefix('payroll-v2')->name('payroll.v2.')->group(function () {
    Route::get('/', [PayrollControllerV2::class, 'index'])->name('index');
    Route::post('/approve', [PayrollControllerV2::class, 'approve'])->name('approve');
    Route::post('/add-penalty', [PayrollControllerV2::class, 'addPenalty'])->name('add_penalty');
    Route::post('/add-bonus', [PayrollControllerV2::class, 'addBonus'])->name('add_bonus');
    Route::get('/summary', [PayrollControllerV2::class, 'summary'])->name('summary');
    Route::get('/summary-excluded', [PayrollControllerV2::class, 'summaryExcluded'])->name('summary-excluded');
    Route::get('/print-light', [PayrollControllerV2::class, 'printLight'])->name('print-light');
    Route::get('/projects-summary', [PayrollControllerV2::class, 'projectsSummary'])->name('projects-summary');
    Route::post('/toggle-monthly-exclusion', [PayrollControllerV2::class, 'toggleMonthlyExclusion'])->name('toggle-monthly-exclusion');
    Route::get('/employee/{employeeId}/details', [PayrollControllerV2::class, 'getEmployeePayrollDetails'])->name('employee.details');
    Route::get('/select-projects', [PayrollControllerV2::class, 'selectProjects'])->name('select-projects');
    Route::post('/process-selected-projects', [PayrollControllerV2::class, 'processSelectedProjects'])->name('process-selected-projects');
});



// مكافأة نهاية الخدمة
Route::get('/payroll/end-of-service-reward', [PayrollController::class, 'endOfServiceReward'])->name('payroll.end-of-service-reward');
Route::post('/payroll/end-of-service-reward/store', [PayrollController::class, 'storeEndOfServiceReward'])->name('payroll.end-of-service-reward.store');
Route::delete('/payroll/end-of-service-reward/{id}', [PayrollController::class, 'deleteEndOfServiceReward'])->name('payroll.end-of-service-reward.delete');

Route::post('/payroll/calculate-service-reward-ajax', [PayrollController::class, 'calculateServiceRewardAjax'])->name('payroll.calculate-service-reward-ajax');

Route::get('/payroll/clear-filters', [App\Http\Controllers\PayrollController::class, 'clearFilters'])->name('payroll.clear-filters');


// ساعات الإضافي والمكافآت
// ساعات الإضافي
Route::get('/overtime-report', [OvertimeController::class, 'overtimeReport'])->name('employees.overtime-report');
Route::post('/save-overtime', [OvertimeController::class, 'saveOvertime'])->name('employees.save-overtime');
Route::get('/overtime-manager-report', [OvertimeController::class, 'managerReport'])->name('employees.overtime-manager-report');
Route::delete('/delete-overtime-record/{id}', [OvertimeController::class, 'deleteRecord'])->name('employees.delete-overtime-record');

Route::middleware(['auth'])->prefix('daily-overtime')->name('daily-overtime.')->group(function () {
    Route::get('/', [DailyOvertimeController::class, 'index'])->name('index');
    Route::get('/search-employees', [DailyOvertimeController::class, 'searchEmployees'])->name('search-employees');
    Route::get('/review', [DailyOvertimeController::class, 'review'])->name('review');
    Route::post('/', [DailyOvertimeController::class, 'store'])->name('store');
    Route::post('/approve-day', [DailyOvertimeController::class, 'approveDay'])->name('approve-day');
    Route::post('/revert-day', [DailyOvertimeController::class, 'revertDay'])->name('revert-day');
    Route::post('/cancel-day', [DailyOvertimeController::class, 'cancelDay'])->name('cancel-day');
    Route::post('/apply-month', [DailyOvertimeController::class, 'applyMonth'])->name('apply-month');
    Route::put('/{dailyOvertime}', [DailyOvertimeController::class, 'update'])->name('update');
    Route::post('/{dailyOvertime}/cancel', [DailyOvertimeController::class, 'cancel'])->name('cancel');
});

    // // إدارة الخصومات والمكافآت
    // Route::prefix('penalties-bonuses')->name('penalties_bonuses.')->group(function () {
    //     Route::get('/', [PenaltyBonusController::class, 'index'])->name('index');
    //     Route::post('penalties', [PenaltyBonusController::class, 'storePenalty'])->name('penalties.store');
    //     Route::put('penalties/{penalty}', [PenaltyBonusController::class, 'updatePenalty'])->name('penalties.update');
    //     Route::delete('penalties/{penalty}', [PenaltyBonusController::class, 'destroyPenalty'])->name('penalties.destroy');
    //     Route::post('bonuses', [PenaltyBonusController::class, 'storeBonus'])->name('bonuses.store');
    //     Route::put('bonuses/{bonus}', [PenaltyBonusController::class, 'updateBonus'])->name('bonuses.update');
    //     Route::delete('bonuses/{bonus}', [PenaltyBonusController::class, 'destroyBonus'])->name('bonuses.destroy');
    //     Route::post('apply', [PenaltyBonusController::class, 'applyRules'])->name('apply');
    //     Route::post('holidays', [PenaltyBonusController::class, 'storeHoliday'])->name('holidays.store');
    //     Route::put('holidays/{holiday}', [PenaltyBonusController::class, 'updateHoliday'])->name('holidays.update');
    //     Route::delete('holidays/{holiday}', [PenaltyBonusController::class, 'destroyHoliday'])->name('holidays.destroy');
    //     Route::get('/preview', [PenaltyBonusController::class, 'previewPenalty'])->name('penalties.preview');
    // });

    // إضافة أو تعديل أو حذف خصومات
    Route::post('/penalties', [PenaltyController::class, 'store'])->name('penalties.store');
    Route::put('/penalties/{penalty}', [PenaltyController::class, 'update'])->name('penalties.update');
    Route::delete('/penalties/{penalty}', [PenaltyController::class, 'destroy'])->name('penalties.destroy');

    // تقرير عام
    Route::get('/general-report', [GeneralReportController::class, 'index'])->name('general_report.index')->middleware('auth');
    Route::get('/general-report/export', [GeneralReportController::class, 'exportPdf'])->name('general_report.export_pdf')->middleware('auth');
    Route::get('/general-report/monthly-data', [GeneralReportController::class, 'getMonthlyData'])->name('general_report.monthly_data');
    
    
    // تطبيق الخصومات و المكافئات الجماعيــــة
    
    Route::get('/salary-bulk-action', [SalaryBulkAction::class, 'salaryBulkAction'])->name('salary.bulk.action');
    Route::post('/salary-bulk-action/store', [SalaryBulkAction::class, 'storeBulkPenaltyOrBonus'])->name('salary.bulk.store');
    Route::get('/salary-bulk/employees', [SalaryBulkAction::class, 'getBulkEmployees'])->name('salary.bulk.employees');
    
    /*
    |--------------------------------------------------------------------------
    | سكن الشركة
    |--------------------------------------------------------------------------
    */ 

Route::get('/housing/archive', [HousingController::class, 'archive'])->name('housing.archive');
Route::resource('housing', HousingController::class);
Route::post('housing/renew/{id}', [HousingController::class, 'renew'])->name('housing.renew');
    /*
    |--------------------------------------------------------------------------
    | باصات الشركة
    |--------------------------------------------------------------------------
    */ 

// routes/web.php


Route::get('/buses/archive', [BusController::class, 'archive'])->name('buses.archive');
Route::resource('buses', BusController::class);
Route::post('buses/renew/{id}', [BusController::class, 'renew'])->name('buses.renew');




// Annual Leave Balance Routes
Route::prefix('annual-leave-balance')->name('annual_leave_balance.')->group(function () {
    Route::get('/', [AnnualLeaveBalanceController::class, 'index'])->name('index');
    Route::post('/add', [AnnualLeaveBalanceController::class, 'addBalance'])->name('add');
});

 /*
    |--------------------------------------------------------------------------
    | صرف المرتبات
    |--------------------------------------------------------------------------
    */
  // Payroll External Routes
Route::prefix('external-payroll')->name('external-payroll.')->group(function () {
    Route::get('/', [ExternalPayrollController::class, 'index'])->name('index');
});

Route::get('/external-payroll/monitoring', [ExternalPayrollController::class, 'index'])
    ->name('external-payroll.index');
    
    Route::get('/payroll/filtered-summary', [PayrollController::class, 'filteredSummary'])
    ->name('payroll.filtered-summary');
    
    Route::post('/external-payroll/mark-as-paid', [ExternalPayrollController::class, 'markAsPaid'])->name('external-payroll.mark-as-paid');
    
    Route::post('/external-payroll/refund-to-treasury', [ExternalPayrollController::class, 'refundToTreasury'])->name('external-payroll.refund');
    
    Route::get('/payroll/projects-departments-summary', [App\Http\Controllers\PayrollController::class, 'projectsDepartmentsSummary'])->name('payroll.projects-departments-summary');
    

// تقرير أرصدة الإجازات والغيابات
Route::get('/reports/employee-leave-balances', [LeaveBalancesReportController::class, 'index'])
    ->name('reports.employee_leave_balances');
Route::get('/reports/get-employees-by-project', [LeaveBalancesReportController::class, 'getEmployeesByProject'])
    ->name('reports.get_employees_by_project');
    
     /*
    |--------------------------------------------------------------------------
    | السيارات
    |--------------------------------------------------------------------------
    */
    Route::resource('vehicles', VehicleController::class);

    Route::get('custody-maintenance', [\App\Http\Controllers\CustodyMaintenanceController::class, 'index'])
        ->middleware('auth')
        ->name('custody-maintenance.index');
    Route::post('custody-maintenance/{maintenanceRequest}/resolve', [\App\Http\Controllers\CustodyMaintenanceController::class, 'resolve'])
        ->middleware('auth')
        ->name('custody-maintenance.resolve');
    
    Route::get('vehicles/{vehicle}/receipt-print', [VehicleController::class, 'printReceipt'])->name('vehicles.receipt.print');
Route::get('vehicles/{vehicle}/security-report', [VehicleController::class, 'printSecurityReport'])->name('vehicles.security.report');
    
    
    Route::get('/vehicles/{vehicle}/return-receipt', [VehicleController::class, 'printReturnReceipt'])->name('vehicles.return-receipt.print');
    
    
    Route::resource('vehicle-assignments', VehicleAssignmentController::class);
Route::post('vehicle-assignments/{assignment}/return', [VehicleAssignmentController::class, 'returnVehicle'])
    ->name('vehicle-assignments.return');
    
    // الموظفين بدون رواتب
    Route::resource('board-members', BoardMemberController::class);
    
    // المواقع
    Route::resource('sites', SiteController::class);
    
// routes لصيانة السيارات
Route::prefix('vehicles/{vehicle}')->name('vehicles.')->group(function () {
    Route::prefix('maintenance')->name('maintenance.')->group(function () {
        Route::get('/', [MaintenanceController::class, 'index'])->name('index');
        Route::get('/create', [MaintenanceController::class, 'create'])->name('create');
        Route::post('/', [MaintenanceController::class, 'store'])->name('store');
        Route::get('/{maintenance}', [MaintenanceController::class, 'show'])->name('show');
        Route::delete('/{maintenance}', [MaintenanceController::class, 'destroy'])->name('destroy');
        
        // حذف صورة من الصيانة - داخل الـ group الصحيح
        Route::delete('/{maintenance}/images/{imageIndex}', [MaintenanceController::class, 'deleteImage'])
            ->name('deleteImage');
    });
});

// routes للتقرير
Route::prefix('maintenance-reports')->name('maintenance.reports.')->group(function () {
    Route::get('/', [MaintenanceController::class, 'report'])->name('index');
    Route::get('/export', [MaintenanceController::class, 'exportReport'])->name('export');
});



// إدارة الوقود
Route::prefix('fuel')->name('fuel.')->group(function () {
    Route::get('/', [FuelController::class, 'index'])->name('index');

    // البنزين
    Route::prefix('petrol')->name('petrol.')->group(function () {
        Route::get('/create', [FuelController::class, 'petrolCreate'])->name('create');
        Route::post('/store', [FuelController::class, 'petrolStore'])->name('store');
        Route::get('/report', [FuelController::class, 'petrolReport'])->name('report');
        // التحقق من وجود الرقم التسلسلي (للبنزين)
Route::get('/check-serial', [FuelController::class, 'checkSerial'])->name('check-serial');
    });

    // الديزل
    Route::prefix('diesel')->name('diesel.')->group(function () {
        Route::get('/create', [FuelController::class, 'dieselCreate'])->name('create');
        Route::get('/options', [FuelController::class, 'dieselProjectOptions'])->name('options');
        Route::post('/store', [FuelController::class, 'dieselStore'])->name('store');
        Route::get('/disburse/{id}', [FuelController::class, 'dieselDisburse'])->name('disburse');
        Route::post('/disburse/{id}', [FuelController::class, 'dieselDisburseStore'])->name('disburse.store');
        Route::get('/report', [FuelController::class, 'dieselReport'])->name('report');
        Route::get('/print/{id}', [FuelController::class, 'dieselPrint'])->name('print');
    });
});




// إدارة الزيوت والفلاتر
Route::prefix('oil-management')->name('oil-management.')->middleware(['auth'])->group(function () {
    // الرئيسية والمخزون
    Route::get('/', [OilManagementController::class, 'index'])->name('index');
    Route::get('/inventory/create', [OilManagementController::class, 'inventoryCreate'])->name('inventory.create');
    Route::post('/inventory/store', [OilManagementController::class, 'inventoryStore'])->name('inventory.store');
    Route::put('/inventory/{item}/quantity', [OilManagementController::class, 'inventoryUpdateQuantity'])->name('inventory.quantity');
    
    // ✅ API Routes
    Route::get('/people/{projectId}', [OilManagementController::class, 'getPeopleByProject'])->name('people');
    Route::get('/vehicles/{personId}', [OilManagementController::class, 'getVehiclesByPerson'])->name('vehicles.byPerson');
    Route::get('/remaining/{itemId}', [OilManagementController::class, 'getRemainingQuantity'])->name('remaining');
    
    // ✅ أضف هذا الـ Route الجديد (مهم جداً لصفحة الصرف)
    Route::get('/get-last-dispense', [OilManagementController::class, 'getLastDispense'])->name('get-last-dispense');

    // صرف الزيوت والفلاتر
    Route::get('/dispense/create', [OilManagementController::class, 'dispenseCreate'])->name('dispense.create');
    Route::post('/dispense/store', [OilManagementController::class, 'dispenseStore'])->name('dispense.store');
    Route::get('/dispense/report', [OilManagementController::class, 'dispenseReport'])->name('dispense.report');
    
    // تعديل وحذف الصرفيات (API)
    Route::put('/dispense/{id}', [OilManagementController::class, 'dispenseUpdate'])->name('dispense.update');
    Route::delete('/dispense/{id}', [OilManagementController::class, 'dispenseDestroy'])->name('dispense.destroy');
});

// إدارة العهد


Route::prefix('custody')->name('custody.')->group(function () {
    Route::get('/', [CustodyController::class, 'index'])->name('index');
    Route::get('/employee/{id}', [CustodyController::class, 'getEmployeeCustody'])->name('employee');
    Route::get('/filter', [CustodyController::class, 'filterByType'])->name('filter');
    Route::get('/project-stats', [CustodyController::class, 'getProjectStats'])->name('project-stats');
});



Route::middleware(['auth'])->group(function () {
    
    // ==========================================
    // السقالات والجكات (الموجودة بالفعل)
    // ==========================================
    Route::get('/scaffolds', [ScaffoldController::class, 'index'])->name('scaffolds.index');
    Route::post('/scaffolds', [ScaffoldController::class, 'store'])->name('scaffolds.store');
    Route::put('/scaffolds/{id}', [ScaffoldController::class, 'update'])->name('scaffolds.update');
    Route::delete('/scaffolds/{id}', [ScaffoldController::class, 'destroy'])->name('scaffolds.destroy');
    
    // الأرصدة والحركات
    Route::post('/scaffolds/update-balance', [ScaffoldController::class, 'updateBalance'])->name('scaffolds.update-balance');
    Route::post('/scaffolds/transfer', [ScaffoldController::class, 'transfer'])->name('scaffolds.transfer');
    Route::get('/scaffolds/get-balance/{scaffoldId}/{projectId}', [ScaffoldController::class, 'getBalance'])->name('scaffolds.get-balance');
    
    // التقارير
    Route::get('/scaffolds/report', [ScaffoldController::class, 'report'])->name('scaffolds.report');
    Route::get('/scaffolds/{id}/movements', [ScaffoldController::class, 'movements'])->name('scaffolds.movements');
    
    // ==========================================
    // الصفحة الرئيسية للتركيبات (بالمودال)
    // ==========================================
    Route::get('/scaffolds/assemblies', [ScaffoldController::class, 'assembliesIndex'])->name('scaffolds.assemblies.index');
    
    // API للتركيبات (تستخدمها المودالات)
    Route::post('/scaffolds/assemblies/store', [ScaffoldController::class, 'assembliesStore'])->name('scaffolds.assemblies.store');
    Route::put('/scaffolds/assemblies/update/{id}', [ScaffoldController::class, 'assembliesUpdate'])->name('scaffolds.assemblies.update');
    Route::delete('/scaffolds/assemblies/delete/{id}', [ScaffoldController::class, 'assembliesDestroy'])->name('scaffolds.assemblies.destroy');
    Route::get('/scaffolds/assemblies/{id}/json', [ScaffoldController::class, 'getAssemblyJson'])->name('scaffolds.assemblies.json');
    
    // تقرير الأرصدة مع التركيبات
    Route::get('/scaffolds/report-with-assemblies', [ScaffoldController::class, 'reportWithAssemblies'])->name('scaffolds.report.assemblies');
});

Route::get('/scaffolds/debug-report', [ScaffoldController::class, 'debugReport']);


// جلب السيارات فى تقرير البنزين
// جلب الموظفين الذين لديهم سيارات بنزين في مشروع معين
Route::get('/api/project-employees-petrol', function(Request $request) {
    $projectId = $request->project_id;
    if (!$projectId) return response()->json([]);
    
    try {
        // جلب الموظفين
        $employees = \App\Models\Employee::where('project_id', $projectId)
            ->whereHas('vehicleAssignments', function($q) {
                $q->whereNull('return_date')
                    ->whereHas('vehicle', function($vq) {
                        $vq->where('fuel_type', 'petrol')->where('status', 'active');
                    });
            })
            ->get()
            ->map(function($employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'type' => 'employee'
                ];
            });
        
        // جلب أعضاء المجلس
        $boardMembers = \App\Models\BoardMember::where('project_id', $projectId)
            ->whereHas('vehicleAssignments', function($q) {
                $q->whereNull('return_date')
                    ->whereHas('vehicle', function($vq) {
                        $vq->where('fuel_type', 'petrol')->where('status', 'active');
                    });
            })
            ->get()
            ->map(function($boardMember) {
                return [
                    'id' => $boardMember->id,
                    'name' => $boardMember->name,
                    'type' => 'board_member'
                ];
            });
        
        $allPeople = $employees->merge($boardMembers);
        
        return response()->json($allPeople);
    } catch (\Exception $e) {
        \Log::error('Error in project-employees-petrol: ' . $e->getMessage());
        return response()->json([]);
    }
})->name('api.project-employees-petrol');

// جلب سيارات الموظف (بنزين)
Route::get('/api/employee-vehicles-petrol', function(Request $request) {
    $employeeId = $request->employee_id;
    if (!$employeeId) return response()->json([]);
    
    try {
        $person = \App\Models\Employee::find($employeeId) ?? \App\Models\BoardMember::find($employeeId);
        
        if (!$person) return response()->json([]);
        
        $vehicles = $person->vehicleAssignments()
            ->whereNull('return_date')
            ->with('vehicle')
            ->get()
            ->pluck('vehicle')
            ->filter(function($vehicle) {
                return $vehicle->fuel_type == 'petrol' && $vehicle->status == 'active';
            })
            ->values()
            ->map(function($vehicle) {
                return [
                    'id' => $vehicle->id,
                    'name' => $vehicle->name,
                    'plate_number' => $vehicle->plate_number,
                    'model' => $vehicle->model,
                    'year' => $vehicle->year
                ];
            });
        
        return response()->json($vehicles);
    } catch (\Exception $e) {
        \Log::error('Error in employee-vehicles-petrol: ' . $e->getMessage());
        return response()->json([]);
    }
})->name('api.employee-vehicles-petrol');

// لجلب سيارات الديزل حسب المشروع (موقع السيارة الحالي + سيارات موظفي المشروع)
Route::get('/api/project-vehicles-diesel', [FuelController::class, 'projectDieselVehiclesApi'])
    ->middleware('auth')
    ->name('api.project-vehicles-diesel');

// إدارة وجبات الموظفين
// قيمة وجبات الموظفين

Route::prefix('employee-meals')->group(function () {
    Route::get('/', [EmployeeMealController::class, 'index'])->name('employee-meals.index');
    Route::post('/update', [EmployeeMealController::class, 'updateMeals'])->name('employee-meals.update');
    Route::get('/filter', [EmployeeMealController::class, 'getEmployeesByFilter'])->name('employee-meals.filter');
    Route::get('/get-meal-settings', [EmployeeMealController::class, 'getMealSettings'])->name('employee-meals.get-meal-settings');
    Route::post('/save-meal-settings', [EmployeeMealController::class, 'saveMealSettings'])->name('employee-meals.save-meal-settings');
});

// الشفرات
Route::prefix('sim-cards')->name('sim-cards.')->group(function () {
    
        Route::get('/unassigned', [SimCardController::class, 'unassigned'])->name('unassigned');

    Route::get('/', [SimCardController::class, 'index'])->name('index');
    Route::get('/archive', [SimCardController::class, 'archive'])->name('archive');
    Route::post('/', [SimCardController::class, 'store'])->name('store');
    Route::post('/{id}/assign', [SimCardController::class, 'assign'])->name('assign');
    Route::post('/{id}/return', [SimCardController::class, 'return'])->name('return');
    Route::post('/{id}/transfer', [SimCardController::class, 'transfer'])->name('transfer');
    Route::delete('/{id}', [SimCardController::class, 'destroy'])->name('destroy');
});



Route::prefix('devices')->name('devices.')->group(function () {

    Route::get('/', [DeviceController::class, 'index'])->name('index');
    Route::get('/print-data', [DeviceController::class, 'printData'])->name('print-data');
    Route::get('/available', [DeviceController::class, 'available'])->name('available');
    Route::get('/available/for-employee', [DeviceController::class, 'availableForEmployee'])
        ->name('available-for-employee');
    Route::get('/available/employees', [DeviceController::class, 'searchAssignableEmployees'])
        ->name('available-employees');
    Route::get('/archive', [DeviceController::class, 'archive'])->name('archive');
    Route::get('/clearance-requests', [\App\Http\Controllers\DeviceClearanceController::class, 'index'])->middleware('auth')->name('clearance-requests.index');
    Route::post('/clearance-requests/{clearanceRequest}/complete', [\App\Http\Controllers\DeviceClearanceController::class, 'complete'])->middleware('auth')->name('clearance-requests.complete');
    Route::get('/create', [DeviceController::class, 'create'])->name('create');
    Route::post('/', [DeviceController::class, 'store'])->name('store');

    // ===== إدارة الصور (لازم قبل {device}) =====
    Route::delete('/{device}/images/{image}', [DeviceController::class, 'deleteImage'])
        ->name('images.delete');

    Route::post('/{device}/images/{image}/set-primary', [DeviceController::class, 'setPrimaryImage'])
        ->name('images.set-primary');

    Route::post('/{device}/upload-images', [DeviceController::class, 'uploadMoreImages'])
        ->name('upload-images');

    // ===== عمليات الجهاز =====
    Route::get('/{device}', [DeviceController::class, 'show'])->name('show');
    Route::get('/{device}/edit', [DeviceController::class, 'edit'])->name('edit');
    Route::put('/{device}', [DeviceController::class, 'update'])->name('update');
    Route::delete('/{device}', [DeviceController::class, 'destroy'])->name('destroy');

    Route::post('/{device}/assign', [DeviceController::class, 'assign'])->name('assign');
    Route::post('/{device}/return', [DeviceController::class, 'return'])->name('return');
});

Route::get('devices/{device}/receipt-print/{assignment}', [DeviceController::class, 'printReceipt'])
    ->name('devices.receipt.print');
    
    Route::get('/devices/{device}/return-receipt/{assignment}', [DeviceController::class, 'printReturnReceipt'])
    ->name('devices.return-receipt.print');
    
     /*
    |--------------------------------------------------------------------------
    | سداد المرتبات
    |--------------------------------------------------------------------------
    */
Route::prefix('payroll-management')->group(function () {
    Route::get('/', [PayrollManagementController::class, 'index'])->name('payroll.management');
    Route::post('/mark-as-paid', [PayrollManagementController::class, 'markAsPaid'])->name('payroll.markAsPaid');
    Route::post('/exclude', [PayrollManagementController::class, 'excludeFromPayment'])->name('payroll.excludeFromPayment');
    Route::post('/undo-payment', [PayrollManagementController::class, 'undoPayment'])->name('payroll.undoPayment');
    Route::post('/pay-selected', [PayrollManagementController::class, 'paySelected'])->name('payroll.paySelected');
    Route::post('/pay-all', [PayrollManagementController::class, 'payAll'])->name('payroll.payAll');
    Route::post('/exclude-training', [PayrollManagementController::class, 'excludeTraining'])->name('payroll.excludeTraining');
    Route::get('/employee-statement', [PayrollManagementController::class, 'employeeStatement'])->name('payroll.employeeStatement');
    // إضافة الراوت الجديد
    Route::post('/include-for-payment', [PayrollManagementController::class, 'includeForPayment'])->name('payroll.includeForPayment');
    
});
    
    
    

// تقييم الموظفين
// تقييم الموظفين
Route::prefix('attendance/rating')->group(function () {
    Route::get('/', [AttendanceRatingController::class, 'index'])->name('attendance.rating.index');
    Route::get('/table', [AttendanceRatingController::class, 'ratingTable'])->name('attendance.rating.table');
    Route::get('/details', [AttendanceRatingController::class, 'getEmployeeDetails'])->name('attendance.rating.details');
    Route::get('/departments', [AttendanceRatingController::class, 'getDepartments'])->name('attendance.rating.departments');
    Route::get('/employees', [AttendanceRatingController::class, 'getEmployees'])->name('attendance.rating.employees');
});
    
     /*
    |--------------------------------------------------------------------------
    | أذونات الانصراف
    |--------------------------------------------------------------------------
    */
    // أ
Route::prefix('leave-passes')->name('leave_passes.')->group(function () {
    Route::get('/', [LeavePassController::class, 'index'])->name('index');
    Route::post('/', [LeavePassController::class, 'store'])->name('store');
    Route::post('/employees', [LeavePassController::class, 'getEmployeesByProject'])->name('employees');
    Route::get('/report', [LeavePassController::class, 'getReportData'])->name('report');
    Route::post('/{id}/commitment', [LeavePassController::class, 'updateCommitment'])->name('commitment');
    Route::get('/reports', [LeavePassController::class, 'reportPage'])->name('report_page');
    Route::post('/leave-passes/check-employee-passes', [LeavePassController::class, 'checkEmployeePasses'])->name('check_passes');
});

// تنبيه أذون الانصراف
Route::get('/leave-passes/check-overdue', function() {
    if (!Auth::check() || Auth::user()->role == 'employee') {
        return response()->json(['count' => 0]);
    }
    
    $count = App\Models\LeavePass::whereNull('actual_return_time')
        ->whereNull('is_committed')
        ->whereTime('end_time', '<', now()->format('H:i:s'))
        ->whereDate('created_at', now()->toDateString())
        ->count();
    
    return response()->json(['count' => $count]);
})->name('leave_passes.check.overdue');

// كشف حساب الموظف
Route::prefix('employee-statement')->name('employee-statement.')->middleware(['auth'])->group(function () {
    Route::get('/', [EmployeeStatementController::class, 'index'])->name('index');
    Route::get('/print', [EmployeeStatementController::class, 'print'])->name('print');
    Route::get('/get-employees', [EmployeeStatementController::class, 'getProjectEmployees'])->name('get-employees');
     Route::get('/get-months', [App\Http\Controllers\EmployeeStatementController::class, 'getProjectMonths'])->name('get-months'); 
});

// مسارات المولدات
Route::get('/generators/reports', [GeneratorController::class, 'reports'])->name('generators.reports');
Route::resource('generators', GeneratorController::class);
Route::post('/generators/{generator}/set-primary-image/{image}', [GeneratorController::class, 'setPrimaryImage'])->name('generators.set-primary-image');
Route::delete('/generators/images/{image}', [GeneratorController::class, 'deleteImage'])->name('generators.images.destroy');
Route::get('/generators/generate-code', [GeneratorController::class, 'generateCode'])->name('generators.generate-code');

// الخلاطات


Route::get('mixers/reports', [MixerController::class, 'reports'])->name('mixers.reports');
Route::post('mixers/{mixer}/images/primary/{image}', [MixerController::class, 'setPrimaryImage'])->name('mixers.images.primary');
Route::delete('mixers/images/{image}', [MixerController::class, 'deleteImage'])->name('mixers.images.destroy');
Route::patch('mixers/{mixer}/toggle-status', [MixerController::class, 'toggleStatus'])->name('mixers.toggle-status');
Route::resource('mixers', MixerController::class);
    
// routes/web.php
Route::prefix('advanced-reports')->group(function () {
    Route::get('/penalties-bonuses', [AdvancedReportController::class, 'index'])
        ->name('advanced_reports.penalties_bonuses');
    
    Route::get('/penalties-bonuses/data', [AdvancedReportController::class, 'getReportData'])
        ->name('advanced_reports.penalties_bonuses.data');
    
    Route::get('/penalties-bonuses/stats', [AdvancedReportController::class, 'getQuickStats'])
        ->name('advanced_reports.penalties_bonuses.stats');
    
    Route::get('/dynamic-data', [AdvancedReportController::class, 'getDynamicData'])
        ->name('advanced_reports.dynamic_data');

});
    
    
    

  /*
    |--------------------------------------------------------------------------
    | أذونات الغياب
    |--------------------------------------------------------------------------
    */
    // 

Route::prefix('absence-passes')->name('absence_passes.')->group(function () {
    // صفحات العرض
    Route::get('/', [AbsencePassController::class, 'index'])->name('index');
    Route::get('/report', [AbsencePassController::class, 'reportPage'])->name('report_page');
    
    // العمليات
    Route::post('', [AbsencePassController::class, 'store'])->name('store');
    Route::post('/employees', [AbsencePassController::class, 'getEmployeesByProject'])->name('employees');
    Route::get('/report/data', [AbsencePassController::class, 'getReportData'])->name('report');
    Route::post('/{id}/status', [AbsencePassController::class, 'updateStatus'])->name('update_status');
    Route::get('/employee/{employeeId}/stats', [AbsencePassController::class, 'employeeStats'])->name('employee_stats');
});


Route::get('/check-cache-size', function () {
    $path = storage_path('framework/cache/data');
    $size = 0;

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path)) as $file) {
        $size += $file->getSize();
    }

    return round($size / 1024 / 1024, 2) . ' MB';
});


// بدل الإعاشة
Route::prefix('meal-allowance')->name('meal-allowance.')->group(function () {
    // صفحة تسجيل بدل الإعاشة
    Route::get('/create', [MealAllowanceController::class, 'create'])->name('create');
    Route::post('/store', [MealAllowanceController::class, 'store'])->name('store');
    
    // صفحة التقارير
    Route::get('/report', [MealAllowanceController::class, 'report'])->name('report');
    Route::get('/report-data', [MealAllowanceController::class, 'reportData'])->name('report-data');
    
    // صفحة الصرف
    Route::get('/payments', [MealAllowanceController::class, 'payments'])->name('payments');
    Route::get('/pending-payments', [MealAllowanceController::class, 'getPendingPayments'])->name('pending-payments');
    Route::post('/process-payment', [MealAllowanceController::class, 'processPayment'])->name('process-payment');
    Route::delete('/cancel-payment/{paymentId}', [MealAllowanceController::class, 'cancelPayment'])->name('cancel-payment');
    
    // سجل الصرف
    Route::get('/payment-history', [MealAllowanceController::class, 'paymentHistory'])->name('payment-history');
    
    // حذف بدل إعاشة
    Route::delete('/{id}', [MealAllowanceController::class, 'destroy'])->name('destroy');
    Route::get('/print-report', function() { return view('meal-allowance.print-payment-report');})->name('print-report')->middleware('auth');
});




    Route::resource('general-deductions', GeneralDeductionController::class);
    Route::post('general-deductions/bulk-delete', [GeneralDeductionController::class, 'bulkDelete'])->name('general-deductions.bulk-delete');
    Route::post('general-deductions/copy', [GeneralDeductionController::class, 'copyFromPreviousMonth'])->name('general-deductions.copy');


// API routes للخيارات
Route::middleware(['auth'])->prefix('api')->name('api.')->group(function () {
    Route::get('/projects', function() {
        $projectIds = Auth::user()->accessibleProjectIds();
        return \App\Models\Project::select('id', 'name')
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();
    })->name('projects');
    
    Route::get('/departments', function() {
        return \App\Models\Department::select('id', 'name')->orderBy('name')->get();
    })->name('departments');
    
    Route::get('/employees', function() {
        $projectIds = Auth::user()->accessibleProjectIds();
        return \App\Models\Employee::select('id', 'name')
            ->whereIn('project_id', $projectIds)
            ->orderBy('name')
            ->get();
    })->name('employees');
});
// ========== توزيع الأضاحي ==========




Route::middleware(['auth'])->group(function () {
    
    Route::get('/sacrifice', function () {
    $projectIds = Auth::user()->accessibleProjectIds();
    $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
    $departments = Department::orderBy('name')->get();
    
    $query = Employee::with(['project', 'department'])
        ->where('is_active', true)
        ->whereIn('project_id', $projectIds);
    
    // فلتر المشروع
    if (request('project_id') && in_array((int) request('project_id'), $projectIds, true)) {
        $query->where('project_id', (int) request('project_id'));
    }
    
    // فلتر القسم
    if (request('department_id')) {
        $query->where('department_id', request('department_id'));
    }
    
    // بحث بالاسم أو رقم الموظف
    if (request('search')) {
        $search = request('search');
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('job_number', 'like', "%{$search}%");
        });
    }
    
    $employees = $query->orderBy('name')->get();
    
    // صرفيات المشروع الحالي
    $employeeIds = $employees->pluck('id')->toArray();
    $distributedCount = SacrificeDistribution::whereIn('employee_id', $employeeIds)->count();
    
    $totalAllSheep = SacrificeDistribution::whereHas('employee', function ($q) use ($projectIds) {
        $q->whereIn('project_id', $projectIds);
    })->count();
    
    return view('employees.distribution', compact('projects', 'departments', 'employees', 'distributedCount', 'totalAllSheep'));
})->name('sacrifice.index');
    
    Route::post('/sacrifice/distribute', function () {
        try {
            $distribution = SacrificeDistribution::create([
                'employee_id' => request('employee_id'),
                'serial_number' => request('serial_number'),
                'printed_by' => auth()->user()->name ?? 'system'
            ]);
            
            return response()->json([
                'success' => true, 
                'exists' => false,
                'message' => 'تم الحفظ بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    })->name('sacrifice.distribute');
    
});



// تقارير المرتبات
Route::prefix('reports/salary')->name('reports.salary.')->middleware(['auth'])->group(function () {
    Route::get('/', [SalaryReportController::class, 'index'])->name('index');
    Route::get('/export-pdf', [SalaryReportController::class, 'exportPdf'])->name('export-pdf');
    Route::get('/print', [SalaryReportController::class, 'print'])->name('print');
});


/*
    |--------------------------------------------------------------------------
    | إعدادات النظام
    |--------------------------------------------------------------------------
    */
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::put('/', [SettingsController::class, 'update'])->name('update');
        Route::post('/reset', [SettingsController::class, 'reset'])->name('reset');
        Route::put('/penalty-policy', [SettingsController::class, 'updatePenaltyPolicy'])->name('updatePenaltyPolicy');
        Route::get('/getSettings', [SettingsController::class, 'getSettings'])->name('getSettings');
    });


// إدارة التغييرات المركزية

// إدارة التغييرات المركزية
Route::prefix('employee-changes')->middleware(['auth'])->name('employee-changes.')->group(function () {
    // الصفحة الرئيسية
    Route::get('/', [EmployeeChangesController::class, 'index'])->name('index');
    
    // جلب الموظفين
    Route::get('/get-active', [EmployeeChangesController::class, 'getActiveEmployees'])->name('get-active');
    Route::get('/get-inactive', [EmployeeChangesController::class, 'getInactiveEmployees'])->name('get-inactive');
    
    // التحقق من العهد
    Route::get('/check-assets', [EmployeeChangesController::class, 'checkEmployeeAssets'])->name('check-assets');
    Route::post('/request-device-clearance', [EmployeeChangesController::class, 'requestDeviceClearance'])->name('request-device-clearance');
    
    // جلب آخر تاريخ حضور
    Route::get('/get-last-attendance', [EmployeeChangesController::class, 'getLastAttendance'])->name('get-last-attendance');
    
    // سجل التغييرات
    Route::get('/history', [EmployeeChangesController::class, 'showHistory'])->name('history');
    
    // تنفيذ التغييرات (POST)
    Route::post('/salary', [EmployeeChangesController::class, 'changeSalary'])->name('salary');
    Route::post('/project', [EmployeeChangesController::class, 'changeProject'])->name('project');
    Route::post('/department', [EmployeeChangesController::class, 'changeDepartment'])->name('department');
    Route::post('/job-title', [EmployeeChangesController::class, 'changeJobTitle'])->name('job-title');
    Route::post('/terminate', [EmployeeChangesController::class, 'terminateEmployee'])->name('terminate');
    Route::post('/return', [EmployeeChangesController::class, 'returnToWork'])->name('return');
});
// 🔥 استخدم POST فقط بدون _method
Route::post('/employee-changes/project-change/{historyId}/cancel', [EmployeeChangesController::class, 'deleteProjectChange'])
    ->name('employee-changes.delete-project-change');

Route::post('/employee-changes/{historyId}/cancel', [EmployeeChangesController::class, 'cancelChange'])
    ->name('employee-changes.cancel-change')
    ->middleware('auth');

// مسار جلب حالة اعتماد الشهر
Route::get('/employee-changes/approval-status', [EmployeeChangesController::class, 'getApprovalStatus'])->name('employee-changes.approval-status');

Route::get('/employee-changes/get-last-change', [EmployeeChangesController::class, 'getLastChange'])
    ->name('employee-changes.get-last-change');
    
    // في ملف routes/web.php
Route::post('/employee-changes/delete-salary-change/{historyId}', [EmployeeChangesController::class, 'deleteSalaryChange'])
    ->name('employee-changes.delete-salary-change')
    ->middleware('auth');
    

// تسجيل أيام المهمة بالخارج
Route::prefix('mission-days')->name('mission-days.')->group(function () {
    Route::get('/', [MissionDaysController::class, 'index'])->name('index');
    Route::post('/store', [MissionDaysController::class, 'store'])->name('store');
    Route::delete('/destroy', [MissionDaysController::class, 'destroy'])->name('destroy');
});




// ===== Routes الإجازات السنوية =====
Route::prefix('annual-leave')->name('annual_leave.')->middleware(['auth'])->group(function () {
    Route::get('/', [AnnualLeaveController::class, 'index'])->name('index');
    Route::post('/add-leave', [AnnualLeaveController::class, 'addLeave'])->name('add-leave');
    Route::post('/settle', [AnnualLeaveController::class, 'settle'])->name('settle');
    Route::get('/employee/{employee}/report', [AnnualLeaveController::class, 'viewEmployeeReport'])->name('view-employee-report');
     Route::get('/view-pdf/{leaveRequest}', [AnnualLeaveController::class, 'viewPdf'])->name('view-pdf');
});

// ===== Routes لوحة تحكم المالك =====
Route::prefix('owner')->name('owner.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/nationalities/{projectId}', [OwnerDashboardController::class, 'getNationalities'])->name('nationalities');
});

// أضف هذه الـ Routes في ملف routes/web.php

Route::get('/owner/employee-salary-details', [OwnerDashboardController::class, 'getEmployeeSalaryDetails'])->name('owner.employee.salary.details');
Route::get('/owner/employee-salary-history', [OwnerDashboardController::class, 'getEmployeeSalaryHistory'])->name('owner.employee.salary.history');
Route::get('/owner/search-employees-salary', [OwnerDashboardController::class, 'searchEmployeesForSalary'])->name('owner.search.employees.salary');



Route::resource('candidates', CandidateController::class);

// المرحلة 2: عرض الوظيفة
Route::get('/candidates/{candidate}/offer', [CandidateController::class, 'generateOffer'])
    ->name('candidates.offer');

// المرحلة 3: قبول/رفض العرض
Route::put('/candidates/{candidate}/offer-status', [CandidateController::class, 'updateOfferStatus'])
    ->name('candidates.updateOfferStatus');

// المرحلة 4: تاريخ الوصول المتوقع
Route::put('/candidates/{candidate}/arrival-date', [CandidateController::class, 'updateArrivalDate'])
    ->name('candidates.updateArrivalDate');

// المرحلة 5: تأكيد الوصول
Route::post('/candidates/{candidate}/mark-arrived', [CandidateController::class, 'markArrived'])
    ->name('candidates.markArrived');
    
    // مسارات إضافية للتعديل والتحويل
Route::get('/candidates/{candidate}/edit', [CandidateController::class, 'edit'])->name('candidates.edit');
Route::put('/candidates/{candidate}', [CandidateController::class, 'update'])->name('candidates.update');
Route::post('/candidates/{candidate}/convert-to-returning', [CandidateController::class, 'convertToReturning'])->name('candidates.convertToReturning');
Route::post('/candidates/{candidate}/convert-to-new', [CandidateController::class, 'convertToNew'])->name('candidates.convertToNew');
Route::get('/candidates/{candidate}/arrival-print', [CandidateController::class, 'arrivalPrint'])
    ->name('candidates.arrivalPrint');
    
    

// Routes للتسوية المالية
Route::prefix('financial')->name('financial.')->group(function () {
    Route::get('/', [FinancialSettlementController::class, 'index'])->name('index');
    Route::post('/', [FinancialSettlementController::class, 'store'])->name('store');
    Route::put('/{id}/settle', [FinancialSettlementController::class, 'settle'])->name('settle');
    Route::put('/{id}', [FinancialSettlementController::class, 'update'])->name('update');
    Route::delete('/{id}', [FinancialSettlementController::class, 'destroy'])->name('destroy');
    Route::get('/print', [FinancialSettlementController::class, 'print'])->name('print');
});

Route::prefix('notes')->name('task-notes.')->middleware('auth')->group(function () {
    Route::get('/', [TaskNoteController::class, 'index'])->name('index');
    Route::get('/report', [TaskNoteController::class, 'report'])->name('report');
    Route::post('/store', [TaskNoteController::class, 'store'])
        ->name('store')
        ->withoutMiddleware([\App\Http\Middleware\CheckPayrollApproval::class]);
    Route::post('/{taskNote}/execute', [TaskNoteController::class, 'execute'])
        ->name('execute')
        ->withoutMiddleware([\App\Http\Middleware\CheckPayrollApproval::class]);
});

// المذكرات
Route::prefix('memos')->name('memos.')->middleware('auth')->group(function () {
    $skipPayrollLock = [\App\Http\Middleware\CheckPayrollApproval::class];

    // الصفحات الرئيسية
    Route::get('/', [MemoController::class, 'index'])->name('index');
    Route::get('/create', [MemoController::class, 'create'])->name('create');
    // مسار صريح للحفظ حتى لا يتصادم POST /memos مع مجلد/قواعد السيرفر
    Route::post('/store', [MemoController::class, 'store'])
        ->name('store')
        ->withoutMiddleware($skipPayrollLock);
    Route::post('/save-entry', [MemoController::class, 'store'])
        ->name('save-entry')
        ->withoutMiddleware($skipPayrollLock);
    Route::post('/', [MemoController::class, 'store'])
        ->withoutMiddleware($skipPayrollLock);
    
    // طباعة مذكرة (تتغير حالتها إلى مقروءة تلقائياً)
    Route::get('/{memo}/print', [MemoController::class, 'print'])->name('print');
    
    // تحديث حالة المذكرة إلى مقروءة
    Route::put('/{memo}/read', [MemoController::class, 'markAsRead'])->name('mark-read');
    
    
// ✅ تنفيذ المذكرة
Route::post('/{memo}/execute', [MemoController::class, 'executeMemo'])->name('execute');
Route::post('/{memo}/unexecute', [MemoController::class, 'unexecuteMemo'])->name('unexecute');

// ✅ مراجعة المذكرة
Route::post('/{memo}/review', [MemoController::class, 'reviewMemo'])->name('review');
Route::post('/{memo}/unreview', [MemoController::class, 'unreviewMemo'])->name('unreview');
    
    Route::delete('/{memo}', [MemoController::class, 'destroy'])->name('destroy');
    
    // APIs
    Route::get('/api/employees', [MemoController::class, 'getEmployeesByProject'])->name('api.employees');
    Route::get('/api/template', [MemoController::class, 'getMemoTemplate'])->name('api.template');
    Route::get('/api/projects', [MemoController::class, 'getProjects'])->name('api.projects');
    Route::get('/api/departments', [MemoController::class, 'getDepartments'])->name('api.departments');
    Route::get('/api/stats', [MemoController::class, 'getStats'])->name('api.stats');
    Route::get('/api/shifts', [MemoController::class, 'getShifts'])->name('api.shifts');
    // routes/web.php
// routes/web.php

Route::get('/{memo}/notes', [MemoController::class, 'getNotes'])->name('get-notes');
Route::post('/{memo}/notes', [MemoController::class, 'updateNotes'])->name('update-notes'); // ✅ غيرنا من PUT إلى POST


});


Route::middleware(['auth'])->group(function () {
    
    // ===== المسارات الخاصة (قبل resource) =====
    Route::get('job-applications/print-empty-form', [JobApplicationController::class, 'printEmptyForm'])
        ->name('job-applications.print-empty-form');
    
    Route::post('job-applications/{jobApplication}/change-status', [JobApplicationController::class, 'changeStatus'])
        ->name('job-applications.change-status');
    
    // ===== مسارات الملفات المرفقة =====
    Route::get('job-applications/{jobApplication}/download-attachment', [JobApplicationController::class, 'downloadAttachment'])
        ->name('job-applications.download-attachment');
    
    Route::delete('job-applications/{jobApplication}/delete-attachment', [JobApplicationController::class, 'deleteAttachment'])
        ->name('job-applications.delete-attachment');
    
    // ===== مسارات المستندات الجديدة =====
    Route::post('job-applications/{jobApplication}/upload-documents', [JobApplicationController::class, 'uploadDocuments'])
        ->name('job-applications.upload-documents');
    
    Route::delete('job-applications/documents/{document}', [JobApplicationController::class, 'deleteDocument'])
        ->name('job-applications.delete-document');
    
    Route::post('job-applications/{jobApplication}/convert-to-employee', [JobApplicationController::class, 'convertToEmployee'])
        ->name('job-applications.convert-to-employee');
    
    // ===== Resource =====
    Route::resource('job-applications', JobApplicationController::class);
    
    // ===== مسار الطباعة =====
    Route::get('job-applications/{jobApplication}/print', [JobApplicationController::class, 'printApplication'])
        ->name('job-applications.print');
    
    // ===== API =====
    Route::get('job-applications/{id}/employee-data', [JobApplicationController::class, 'getEmployeeData'])
        ->name('job-applications.employee-data');
});

// ===== تنبيهات الحركة اليومية =====
Route::prefix('daily-movement-alerts')->name('daily-movement-alerts.')->group(function () {
    Route::get('/create', [DailyMovementAlertController::class, 'create'])->name('create');
    Route::post('/store', [DailyMovementAlertController::class, 'store'])->name('store');
    Route::get('/', [DailyMovementAlertController::class, 'index'])->name('index');
    
    // ✅ صفحة عرض وطباعة التنبيهات المحفوظة
    Route::get('/saved-alerts', [DailyMovementAlertController::class, 'showSavedAlerts'])->name('saved-alerts');
    
    Route::get('/print-report', [DailyMovementAlertController::class, 'print'])->name('print-report');
    Route::get('/print/{alert}', [DailyMovementAlertController::class, 'printSingle'])->name('print');
    Route::put('/mark-as-read/{alert}', [DailyMovementAlertController::class, 'markAsRead'])->name('mark-read');
    Route::delete('/destroy/{alert}', [DailyMovementAlertController::class, 'destroy'])->name('destroy');
});


Route::get('/monthly-recruitment', [EmployeeTrainingController::class, 'monthlyRecruitment'])->name('monthly.recruitment');
Route::post('/monthly-recruitment/save', [EmployeeTrainingController::class, 'saveRecruitment'])->name('monthly.recruitment.save');
Route::get('/employee-trainings/{id}/get', [EmployeeTrainingController::class, 'getTraining'])->name('employee-trainings.get');
Route::put('/employee-trainings/{id}', [EmployeeTrainingController::class, 'updateTraining'])->name('employee-trainings.update');
Route::delete('/employee-trainings/{id}', [EmployeeTrainingController::class, 'destroy'])->name('employee-trainings.destroy');

// ===== Routes التقارير الإدارية =====
Route::resource('freeReports', FreeReportsController::class);
Route::get('reports/{report}/print', [FreeReportsController::class, 'print'])->name('reports.print');





// ==========================================
// تنبيهات
// ==========================================
Route::prefix('notifications')->name('notifications.')->middleware(['auth'])->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/active-leaves', [NotificationController::class, 'activeLeaves'])->name('active-leaves');
    Route::post('/dismiss/{id}', [NotificationController::class, 'dismiss'])->name('dismiss');
    Route::get('/fetch', [NotificationController::class, 'fetchNotifications'])->name('fetch');
});



// =============================================
// Routes إدارة السكن
// =============================================
Route::prefix('Employee/housing')->name('Employee_housing.')->group(function () {
    
    
    
    // ✅✅✅ إدارة الموظفين في السكن ✅✅✅
    Route::post('/assign', [HousingManagementController::class, 'assignEmployee'])->name('assign');
    Route::post('/transfer', [HousingManagementController::class, 'transferEmployee'])->name('transfer');
    Route::post('/transfer-other', [HousingManagementController::class, 'transferToOtherHousing'])->name('transfer.other');
    Route::post('/remove', [HousingManagementController::class, 'removeEmployee'])->name('remove');
    
    
    
    // الصفحات الرئيسية
    
    Route::get('/', [HousingManagementController::class, 'index'])->name('index');
    Route::get('/{id}', [HousingManagementController::class, 'show'])->name('show');
    
    // إدارة السكن
    Route::post('/', [HousingManagementController::class, 'store'])->name('store');
    Route::post('/{id}', [HousingManagementController::class, 'update'])->name('update');
    Route::delete('/{id}', [HousingManagementController::class, 'destroy'])->name('destroy');
    
    // إدارة الشقق والغرف
    Route::post('/apartment/{id}/rooms', [HousingManagementController::class, 'updateApartmentRooms'])->name('apartment.update-rooms');
    
    // التقارير
    Route::get('/report', [HousingManagementController::class, 'report'])->name('report');
    
    // API Routes
    Route::get('/{id}/apartments', [HousingManagementController::class, 'getApartments'])->name('apartments');
    Route::get('/apartment/{id}/rooms', [HousingManagementController::class, 'getRooms'])->name('rooms');
    Route::get('/{id}/available-employees', [HousingManagementController::class, 'getAvailableEmployees'])->name('available-employees');
});


Route::get('/employee-housing/print', [HousingManagementController::class, 'printReport'])->name('Employee_housing.print');





Route::get('/hr-letter', [HRLetterController::class, 'index'])->name('hr-letter.index');
Route::post('/hr-letter/generate', [HRLetterController::class, 'generate'])->name('hr-letter.generate');



// =============================================
// Routes مقارنة الرواتب بين 4 شهور
// =============================================
Route::prefix('payroll-comparison')->name('payroll.compare.')->middleware(['auth'])->group(function () {
    Route::get('/four-months', [PayrollInComparisonController::class, 'index'])
        ->name('four-months');
    
    Route::get('/export-data', [PayrollInComparisonController::class, 'exportData'])
        ->name('export-data');
});





Route::middleware(['auth'])->group(function () {
    Route::get('/reports/comprehensive-penalties-bonuses', [ComprehensiveReportController::class, 'index'])
        ->name('reports.comprehensive_penalties_bonuses');
    
    // ⭐ جديد: جلب الأقسام حسب المشاريع المختارة
    Route::get('/reports/get-departments-by-projects', [ComprehensiveReportController::class, 'getDepartmentsByProjects'])
        ->name('reports.get_departments_by_projects');
    
    // ⭐ جديد: جلب الموظفين حسب المشاريع والأقسام
    Route::get('/reports/get-employees-by-filters', [ComprehensiveReportController::class, 'getEmployeesByFilters'])
        ->name('reports.get_employees_by_filters');
        
        
         // 🆕 تقرير الخصومات بنطاق تاريخ (مُجمَّع / تفصيلي)
    Route::get('/reports/detailed-penalties-by-range', 
        [ComprehensiveReportController::class, 'detailedPenaltiesByRange'])
        ->name('reports.detailed_penalties_by_range');
});




Route::get('/reports/fingerprint-attendance-diff',
    [FingerprintAttendanceDiffController::class, 'index'])
    ->name('reports.fingerprint_attendance_diff');

Route::post('reports/fingerprint-attendance-diff/resend', 
    [FingerprintAttendanceDiffController::class, 'resend'])
    ->name('reports.fingerprint_attendance_diff.resend');


// بيانات الطوارئ للموظفين
Route::middleware(['auth'])->group(function () {
    
    Route::prefix('emergency-contacts')->name('emergency-contacts.')->group(function () {
        // صفحة اختيار المشروع والموظف
        Route::get('/', [EmergencyContactController::class, 'index'])
            ->name('index');
        
        // عرض نموذج الطوارئ (فورم + طباعة)
        Route::get('/employee/{employee}', [EmergencyContactController::class, 'show'])
            ->name('show');
        
        // حفظ البيانات
        Route::post('/employee/{employee}', [EmergencyContactController::class, 'save'])
            ->name('save');
        
        // طباعة
        Route::get('/employee/{employee}/print', [EmergencyContactController::class, 'print'])
            ->name('print');
    });
});
 
  













  /*
    |--------------------------------------------------------------------------
    | لوحة التحكم وإعدادات المستخدم
    |--------------------------------------------------------------------------
    */
    
    // لوحة التحكم
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // إدارة الملف الشخصي
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


// ============================
// إدارة الصلاحيات
// ============================
Route::middleware(['auth'])->group(function () {
    // صفحة الصلاحيات الرئيسية
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    
    // جلب صلاحيات مستخدم معين (AJAX)
    Route::get('/permissions/user/{user}', [PermissionController::class, 'getUserPermissions'])->name('permissions.user');
    
    // ✅ تحديث صلاحيات المستخدم - أضف هذا الراوت
    Route::put('/permissions/user/{user}/update', [PermissionController::class, 'updateUserPermissions'])->name('permissions.update-user');
    
    // إضافة صلاحية جديدة
    Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');

    // حذف صلاحية
    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');
});


    // إدارة المستخدمين وتفعيل/تعطيل الحسابات
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/{id}/status', [UserController::class, 'updateStatus'])->name('users.updateStatus');

    Route::get('/impersonation', [ImpersonationController::class, 'index'])->name('impersonation.index');
    Route::post('/impersonation/stop', [ImpersonationController::class, 'stop'])->name('impersonation.stop');
    Route::post('/impersonation/{user}', [ImpersonationController::class, 'start'])->name('impersonation.start');

    // تغيير اللغة
    Route::get('/change-language/{lang}', function ($lang) {
        if (in_array($lang, ['en', 'ar'])) {
            session(['locale' => $lang]);
        }
        return redirect()->back();
    })->name('change.language');
});

/*
|--------------------------------------------------------------------------
| تضمين ملف توجيهات المصادقة
|--------------------------------------------------------------------------
*/
// ملف خاص بمسارات تسجيل الدخول والتسجيل (تم تعديله يدوياً)
require __DIR__ . '/auth.php';