{{-- resources/views/reports/employee_leave_balances.blade.php --}}
@extends('layouts.app')

@section('title', 'تقرير الإجازات والغيابات')

@section('content')
<div class="container-fluid" dir="rtl">
    <!-- Header with Filters (Screen Only) -->
    <div class="card shadow-lg mb-4 border-0 rounded-lg screen-only">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <h4 class="mb-1 text-primary">
                        <i class="fas fa-calendar-alt ml-2"></i>
                        تقرير الإجازات والغيابات والمهام الخارجية
                    </h4>
                    <p class="text-muted mb-0">تقرير تحليلي للإجازات والغيابات والمهام الخارجية حسب الموظف</p>
                </div>
                
                <div class="btn-group" role="group">
                    <button type="button" onclick="printReport()" class="btn btn-primary px-4">
                        <i class="fas fa-print ml-2"></i>
                        طباعة التقرير
                    </button>
                </div>
            </div>
            
            <!-- Filter Form -->
            <form method="GET" class="mt-4" id="filterForm">
                <div class="row">
                    <div class="col-md-3">
                        <label class="text-muted mb-1">المشروع</label>
                        <select name="project_id" id="projectSelect" class="form-control border-0 bg-light select2">
                            <option value="">-- اختر المشروع --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="text-muted mb-1">الموظف</label>
                        <select name="employee_id" id="employeeSelect" class="form-control border-0 bg-light select2" {{ !$selectedProjectId ? 'disabled' : '' }}>
                            <option value="">-- اختر الموظف --</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ $selectedEmployeeId == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }} ({{ $employee->job_number ?? 'EMP - ' . $employee->id }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="text-muted mb-1">الفترة</label>
                        <select name="period" id="periodSelect" class="form-control border-0 bg-light select2">
                            <option value="current" {{ ($selectedPeriod ?? 'current') == 'current' ? 'selected' : '' }}>📅 آخر 12 شهر (حتى اليوم)</option>
                            <option value="2025" {{ ($selectedPeriod ?? '') == '2025' ? 'selected' : '' }}>📆 سنة 2025</option>
                            <option value="2026" {{ ($selectedPeriod ?? '') == '2026' ? 'selected' : '' }}>📆 سنة 2026 (الحالية)</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary px-4 ml-2">
                            <i class="fas fa-search ml-2"></i>
                            عرض التقرير
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($selectedEmployee)
    <!-- معلومات الموظف الأساسية -->
    <div class="card shadow-lg mb-4 border-0 screen-only">
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-3">
                    <div class="employee-info">
                        <div class="employee-info-icon bg-primary">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <div class="employee-info-details">
                            <small class="text-muted">الموظف</small>
                            <h6 class="mb-0">{{ $selectedEmployee->name }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="employee-info">
                        <div class="employee-info-icon bg-info">
                            <i class="fas fa-id-card fa-2x"></i>
                        </div>
                        <div class="employee-info-details">
                            <small class="text-muted">الرقم الوظيفي</small>
                            <h6 class="mb-0">EMP-{{ $selectedEmployee->id }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="employee-info">
                        <div class="employee-info-icon bg-success">
                            <i class="fas fa-building fa-2x"></i>
                        </div>
                        <div class="employee-info-details">
                            <small class="text-muted">القسم</small>
                            <h6 class="mb-0">{{ $selectedEmployee->department->name ?? '—' }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="employee-info">
                        <div class="employee-info-icon bg-warning">
                            <i class="fas fa-calendar-alt fa-2x"></i>
                        </div>
                        <div class="employee-info-details">
                            <small class="text-muted">تاريخ التعيين</small>
                            <h6 class="mb-0">{{ \Carbon\Carbon::parse($selectedEmployee->hire_date)->format('Y-m-d') }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- الإجماليات الكبيرة -->
    <div class="stats-big-row screen-only">
        <div class="stats-big-item stats-big-leave">
            <div class="stats-big-value">{{ number_format($totals['leave']) }}</div>
            <div class="stats-big-label">🌴 إجازة بمرتب</div>
        </div>
        <div class="stats-big-item stats-big-sick">
            <div class="stats-big-value">{{ number_format($totals['sick_leave']) }}</div>
            <div class="stats-big-label">🤒 إجازة مرضية</div>
        </div>
        <div class="stats-big-item stats-big-unpaid">
            <div class="stats-big-value">{{ number_format($totals['unpaid_leave']) }}</div>
            <div class="stats-big-label">🚫 بدون راتب</div>
        </div>
        <div class="stats-big-item stats-big-holiday">
            <div class="stats-big-value">{{ number_format($totals['holiday']) }}</div>
            <div class="stats-big-label">⭐ إجازة رسمية</div>
        </div>
        <div class="stats-big-item stats-big-absent">
            <div class="stats-big-value">{{ number_format($totals['absent']) }}</div>
            <div class="stats-big-label">❌ غياب</div>
        </div>
        <div class="stats-big-item stats-big-deleted">
            <div class="stats-big-value">{{ number_format($totals['deleted_absent'] ?? 0) }}</div>
            <div class="stats-big-label">🗑️ غياب محذوف</div>
        </div>
        <!-- ✅ إضافة كارت المهام الخارجية -->
        <div class="stats-big-item stats-big-mission">
            <div class="stats-big-value">{{ number_format($totals['on_mission'] ?? 0) }}</div>
            <div class="stats-big-label">💼 مهمة بالخارج</div>
        </div>
    </div>

    <!-- الجدول الرئيسي -->
    <div class="card shadow-lg mb-4 border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="report-table" id="reportTable">
                    <thead>
                        <tr class="report-table-header">
                            <th>#</th>
                            <th>الشهر</th>
                            <th>🌴 إجازة بمرتب</th>
                            <th>🤒 إجازة مرضية</th>
                            <th>🚫 بدون راتب</th>
                            <th>⭐ إجازة رسمية</th>
                            <th>❌ غياب</th>
                            <th>🗑️ غياب محذوف</th>
                            <th>💼 مهمة بالخارج</th> <!-- ✅ إضافة -->
                        </tr>
                        <tr class="report-table-subheader">
                            <th colspan="2">الإجمالي</th>
                            <th>{{ number_format($totals['leave']) }}</th>
                            <th>{{ number_format($totals['sick_leave']) }}</th>
                            <th>{{ number_format($totals['unpaid_leave']) }}</th>
                            <th>{{ number_format($totals['holiday']) }}</th>
                            <th>{{ number_format($totals['absent']) }}</th>
                            <th>{{ number_format($totals['deleted_absent'] ?? 0) }}</th>
                            <th>{{ number_format($totals['on_mission'] ?? 0) }}</th> <!-- ✅ إضافة -->
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($monthlyData as $index => $monthData)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ $monthData['month_name'] }}</td>
                            <td class="text-regular text-center">{{ number_format($monthData['leave']) }}</td>
                            <td class="text-sick text-center">{{ number_format($monthData['sick_leave']) }}</td>
                            <td class="text-unpaid text-center">{{ number_format($monthData['unpaid_leave']) }}</td>
                            <td class="text-holiday text-center">{{ number_format($monthData['holiday']) }}</td>
                            <td class="text-absent text-center">{{ number_format($monthData['absent']) }}</td>
                            <td class="text-deleted text-center">{{ number_format($monthData['deleted_absent'] ?? 0) }}</td>
                            <td class="text-mission text-center">{{ number_format($monthData['on_mission'] ?? 0) }}</td> <!-- ✅ إضافة -->
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5"> <!-- ✅ تعديل colspan -->
                                <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                لا توجد بيانات للفترة المحددة
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- تفاصيل الغيابات المحذوفة -->
    @if(isset($deletedAbsences) && $deletedAbsences->count() > 0)
    <div class="card shadow-lg mb-4 border-0">
        <div class="card-header" style="background: linear-gradient(135deg, #6c757d, #495057);">
            <h6 class="mb-0 text-white">
                <i class="fas fa-trash-alt ml-2"></i>
                تفاصيل الغيابات المحذوفة
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="deleted-table">
                    <thead>
                        <tr>
                            <th>التاريخ الأصلي</th>
                            <th>سبب الحذف</th>
                            <th>تاريخ الحذف</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deletedAbsences as $deleted)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($deleted->applied_date)->format('Y-m-d') }}</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-comment"></i> {{ $deleted->deletion_reason ?? 'لا يوجد سبب' }}
                                </span>
                                <small class="d-block text-muted">{{ $deleted->notes ?? '—' }}</small>
                            </td>
                            <td class="text-muted small">{{ \Carbon\Carbon::parse($deleted->deleted_at)->format('Y-m-d H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="deleted-total-row">
                            <th colspan="1">الإجمالي</th>
                            <th colspan="3">{{ number_format($deletedAbsences->count()) }} يوم غياب محذوف</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- ✅ أيام المهام الخارجية -->
    @if(isset($onMissionDetails) && $onMissionDetails->count() > 0)
    <div class="card shadow-lg mb-4 border-0">
        <div class="card-header" style="background: linear-gradient(135deg, #0d6efd, #0a58ca);">
            <h6 class="mb-0 text-white">
                <i class="fas fa-briefcase ml-2"></i>
                تفاصيل المهام الخارجية
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="deleted-table">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>الحالة</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($onMissionDetails as $mission)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($mission->date)->format('Y-m-d') }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    <i class="fas fa-briefcase"></i> مهمة بالخارج
                                </span>
                            </td>
                            <td>{{ $mission->notes ?? '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="deleted-total-row" style="background: linear-gradient(135deg, #0d6efd, #0a58ca);">
                            <th colspan="1">الإجمالي</th>
                            <th colspan="2">{{ number_format($onMissionDetails->count()) }} يوم مهمة بالخارج</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- أيام الغياب المسجلة حالياً -->
    <div class="card shadow-lg mb-4 border-0 screen-only">
        <div class="card-header bg-danger text-white">
            <i class="fas fa-exclamation-triangle ml-2"></i>
            أيام الغياب المسجلة حالياً
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="bg-light">
                        <tr><th>التاريخ</th><th>النوع</th><th>ملاحظات</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentAbsences as $absence)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($absence->date)->format('Y-m-d') }}</td>
                            <td><span class="badge bg-danger">❌ غياب بدون إذن</span></td>
                            <td><small>{{ $absence->notes ?? '—' }}</small></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">لا توجد أيام غياب مسجلة حالياً</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Print Container -->
<div id="print-container" style="display: none;">
    <div class="print-wrapper">
        <div class="print-header-center">
            <div class="print-logo-center">
                <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" onerror="this.style.display='none'">
            </div>
            <div class="print-title-center">{{ config('app.company_name', 'شركة') }}</div>
            <div class="print-subtitle-center">{{ config('app.company_name_en', 'Company') }}</div>
            <div class="print-report-title-center">تقرير الإجازات والغيابات والمهام الخارجية</div>
            <div class="print-date-info-center">
                تاريخ الطباعة: {{ now()->format('Y/m/d') }} | 
                رقم التقرير: LV-{{ date('Ymd') }}-{{ rand(100, 999) }}
            </div>
        </div>

        @if($selectedEmployee)
        <div class="print-employee-info">
            <table class="print-info-table">
                <tr><th>الموظف:</th><td>{{ $selectedEmployee->name }}</td><th>الرقم الوظيفي:</th><td>EMP-{{ $selectedEmployee->id }}</td></tr>
                <tr><th>القسم:</th><td>{{ $selectedEmployee->department->name ?? '—' }}</td><th>تاريخ التعيين:</th><td>{{ \Carbon\Carbon::parse($selectedEmployee->hire_date)->format('Y-m-d') }}</td></tr>
            </table>
        </div>

        <div class="print-stats-row">
            <div class="print-stat-card print-stat-leave">
                <div class="print-stat-value">{{ number_format($totals['leave']) }}</div>
                <div class="print-stat-label">إجازة بمرتب</div>
            </div>
            <div class="print-stat-card print-stat-sick">
                <div class="print-stat-value">{{ number_format($totals['sick_leave']) }}</div>
                <div class="print-stat-label">إجازة مرضية</div>
            </div>
            <div class="print-stat-card print-stat-unpaid">
                <div class="print-stat-value">{{ number_format($totals['unpaid_leave']) }}</div>
                <div class="print-stat-label">بدون راتب</div>
            </div>
            <div class="print-stat-card print-stat-holiday">
                <div class="print-stat-value">{{ number_format($totals['holiday']) }}</div>
                <div class="print-stat-label">إجازة رسمية</div>
            </div>
            <div class="print-stat-card print-stat-absent">
                <div class="print-stat-value">{{ number_format($totals['absent']) }}</div>
                <div class="print-stat-label">غياب</div>
            </div>
            <div class="print-stat-card print-stat-deleted">
                <div class="print-stat-value">{{ number_format($totals['deleted_absent'] ?? 0) }}</div>
                <div class="print-stat-label">غياب محذوف</div>
            </div>
            <div class="print-stat-card print-stat-mission"> <!-- ✅ إضافة -->
                <div class="print-stat-value">{{ number_format($totals['on_mission'] ?? 0) }}</div>
                <div class="print-stat-label">مهمة بالخارج</div>
            </div>
        </div>

        <div class="print-section-title">التقرير الشهري</div>
        <table class="print-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الشهر</th>
                    <th>إجازة بمرتب</th>
                    <th>إجازة مرضية</th>
                    <th>بدون راتب</th>
                    <th>إجازة رسمية</th>
                    <th>غياب</th>
                    <th>غياب محذوف</th>
                    <th>مهمة بالخارج</th> <!-- ✅ إضافة -->
                </tr>
                <tr class="print-total-row">
                    <th colspan="2">الإجمالي</th>
                    <th>{{ number_format($totals['leave']) }}</th>
                    <th>{{ number_format($totals['sick_leave']) }}</th>
                    <th>{{ number_format($totals['unpaid_leave']) }}</th>
                    <th>{{ number_format($totals['holiday']) }}</th>
                    <th>{{ number_format($totals['absent']) }}</th>
                    <th>{{ number_format($totals['deleted_absent'] ?? 0) }}</th>
                    <th>{{ number_format($totals['on_mission'] ?? 0) }}</th> <!-- ✅ إضافة -->
                </tr>
            </thead>
            <tbody>
                @foreach($monthlyData as $index => $monthData)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $monthData['month_name'] }}</td>
                    <td class="text-center">{{ number_format($monthData['leave']) }}</td>
                    <td class="text-center">{{ number_format($monthData['sick_leave']) }}</td>
                    <td class="text-center">{{ number_format($monthData['unpaid_leave']) }}</td>
                    <td class="text-center">{{ number_format($monthData['holiday']) }}</td>
                    <td class="text-center">{{ number_format($monthData['absent']) }}</td>
                    <td class="text-center">{{ number_format($monthData['deleted_absent'] ?? 0) }}</td>
                    <td class="text-center">{{ number_format($monthData['on_mission'] ?? 0) }}</td> <!-- ✅ إضافة -->
                </tr>
                @endforeach
            </tbody>
        </table>

        @if(isset($deletedAbsences) && $deletedAbsences->count() > 0)
        <div class="print-section-title">تفاصيل الغيابات المحذوفة</div>
        <table class="print-table">
            <thead>
                <tr><th>التاريخ الأصلي</th><th>سبب الحذف</th><th>تاريخ الحذف</th></tr>
            </thead>
            <tbody>
                @foreach($deletedAbsences as $deleted)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($deleted->applied_date)->format('Y-m-d') }}</td>
                    <td>{{ $deleted->deletion_reason ?? 'لا يوجد سبب' }}</td>
                    <td>{{ \Carbon\Carbon::parse($deleted->deleted_at)->format('Y-m-d') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><th colspan="1">الإجمالي</th><th colspan="2">{{ number_format($deletedAbsences->count()) }} يوم غياب محذوف</th></tr>
            </tfoot>
        </table>
        @endif

        <!-- ✅ أيام المهام الخارجية (للطباعة) -->
        @if(isset($onMissionDetails) && $onMissionDetails->count() > 0)
        <div class="print-section-title">تفاصيل المهام الخارجية</div>
        <table class="print-table">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                    <th>ملاحظات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($onMissionDetails as $mission)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($mission->date)->format('Y-m-d') }}</td>
                    <td>💼 مهمة بالخارج</td>
                    <td>{{ $mission->notes ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="1">الإجمالي</th>
                    <th colspan="2">{{ number_format($onMissionDetails->count()) }} يوم مهمة بالخارج</th>
                </tr>
            </tfoot>
        </table>
        @endif

        <!-- أيام الغياب المسجلة حالياً (للطباعة) -->
        <div class="print-section-title">أيام الغياب المسجلة حالياً</div>
        @if(isset($recentAbsences) && $recentAbsences->count() > 0)
        <table class="print-table">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>النوع</th>
                    <th>ملاحظات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentAbsences as $absence)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($absence->date)->format('Y-m-d') }}</td>
                    <td>❌ غياب بدون إذن</td>
                    <td>{{ $absence->notes ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">عدد أيام الغياب المسجلة حالياً: {{ $recentAbsences->count() }} يوم</th>
                </tr>
            </tfoot>
        </table>
        @else
        <div style="text-align: center; padding: 15px; border: 1px solid #ccc; margin-bottom: 20px; border-radius: 8px;">
            لا توجد أيام غياب مسجلة حالياً
        </div>
        @endif

        <div class="print-signatures">
            <div class="print-signature-item"><div class="print-signature-line"></div><div>مدير الشؤون الإدارية</div></div>
            <div class="print-signature-item"><div class="print-signature-line"></div><div>مدير الإدارة المالية</div></div>
            <div class="print-signature-item"><div class="print-signature-line"></div><div>المدير التنفيذي</div></div>
        </div>

        <div class="print-footer">
            <p>تم إنشاء هذا التقرير إلكترونياً بواسطة نظام إدارة الرواتب والموارد البشرية</p>
            <p>{{ now()->format('Y/m/d H:i:s') }} | جميع الحقوق محفوظة</p>
        </div>
        @endif
    </div>
</div>

<style>
/* Screen Styles */
.screen-only { display: block; }

/* Employee Info Cards */
.employee-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 12px;
}
.employee-info-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}
.employee-info-icon.bg-primary { background: linear-gradient(135deg, #667eea, #764ba2); }
.employee-info-icon.bg-info { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.employee-info-icon.bg-success { background: linear-gradient(135deg, #11998e, #38ef7d); }
.employee-info-icon.bg-warning { background: linear-gradient(135deg, #f093fb, #f5576c); }
.employee-info-details small { font-size: 0.7rem; }
.employee-info-details h6 { margin: 0; font-size: 0.9rem; }

/* الإجماليات الكبيرة */
.stats-big-row {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}
.stats-big-item {
    flex: 1;
    min-width: 80px;
    text-align: center;
    padding: 18px 10px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s;
}
.stats-big-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.12);
}
.stats-big-value {
    font-size: 2rem;
    font-weight: bold;
    line-height: 1.2;
}
.stats-big-label {
    font-size: 0.9rem;
    color: #6c757d;
    margin-top: 8px;
}
.stats-big-leave .stats-big-value { color: #17a2b8; }
.stats-big-sick .stats-big-value { color: #fd7e14; }
.stats-big-unpaid .stats-big-value { color: #6c757d; }
.stats-big-holiday .stats-big-value { color: #e83e8c; }
.stats-big-absent .stats-big-value { color: #dc3545; }
.stats-big-deleted .stats-big-value { color: #6c757d; }
.stats-big-mission .stats-big-value { color: #0d6efd; } /* ✅ إضافة */

/* Report Table */
.report-table {
    width: 100%;
    border-collapse: collapse;
}
.report-table-header th {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
    padding: 12px;
    font-weight: 600;
    text-align: center;
}
.report-table-subheader th {
    background: #2c3e50;
    color: #f1c40f;
    padding: 8px;
    font-weight: 600;
    text-align: center;
    font-size: 0.85rem;
}
.report-table tbody td {
    padding: 10px;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}
.report-table tbody tr:hover { background: #f8f9fa; }

/* Deleted Table */
.deleted-table {
    width: 100%;
    border-collapse: collapse;
}
.deleted-table th {
    background: #6c757d;
    color: white;
    padding: 12px;
    font-weight: 600;
    text-align: center;
}
.deleted-table td {
    padding: 10px;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}
.deleted-table tbody tr:hover { background: #f8f9fa; }
.deleted-total-row {
    background: #6c757d;
    color: white;
}
.deleted-total-row th,
.deleted-total-row td {
    padding: 10px;
    font-weight: bold;
}

/* Text Colors */
.text-regular { color: #17a2b8 !important; font-weight: 600; }
.text-sick { color: #fd7e14 !important; font-weight: 600; }
.text-unpaid { color: #6c757d !important; font-weight: 600; }
.text-holiday { color: #e83e8c !important; font-weight: 600; }
.text-absent { color: #dc3545 !important; font-weight: 600; }
.text-deleted { color: #6c757d !important; font-weight: 600; }
.text-mission { color: #0d6efd !important; font-weight: 600; } /* ✅ إضافة */

/* Select2 Custom Style */
.select2-container--default .select2-selection--single {
    background-color: #f8f9fa !important;
    border: none !important;
    border-radius: 10px !important;
    height: 42px !important;
    padding: 5px !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #2c3e50 !important;
    line-height: 32px !important;
    padding-right: 20px !important;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px !important;
    left: 8px !important;
    right: auto !important;
}
.select2-dropdown {
    border-radius: 10px !important;
    border: none !important;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
}
.select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
    background: linear-gradient(135deg, #667eea, #764ba2) !important;
}
.select2-search__field {
    border-radius: 20px !important;
    border: 1px solid #e0e0e0 !important;
    padding: 8px !important;
}

/* Print Styles */
@media print {
    .screen-only, .btn, form, .stats-big-row, .select2-container {
        display: none !important;
    }
    #print-container {
        display: block !important;
    }
}

/* Print Wrapper Styles */
.print-wrapper {
    font-family: 'Verdana', sans-serif;
    max-width: 210mm;
    margin: 0 auto;
    padding: 8mm;
    background: white;
}
.print-header-center {
    text-align: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #2c3e50;
}
.print-logo-center img {
    max-height: 60px;
    width: auto;
    margin-bottom: 10px;
}
.print-title-center {
    font-size: 22px;
    font-weight: bold;
    margin: 5px 0;
}
.print-subtitle-center {
    font-size: 14px;
    color: #666;
    margin: 3px 0;
}
.print-report-title-center {
    font-size: 18px;
    font-weight: bold;
    color: #2563eb;
    margin: 10px 0 5px;
}
.print-date-info-center {
    font-size: 10px;
    color: #888;
    margin-top: 5px;
}
.print-employee-info {
    margin: 15px 0;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 1px solid #e0e0e0;
}
.print-info-table {
    width: 100%;
    font-size: 12px;
}
.print-info-table th {
    text-align: right;
    padding: 5px 10px;
    color: #555;
    font-weight: normal;
    width: 100px;
}
.print-info-table td {
    padding: 5px 10px;
    font-weight: bold;
}
.print-stats-row {
    display: flex;
    gap: 12px;
    margin: 20px 0;
    flex-wrap: wrap;
}
.print-stat-card {
    flex: 1;
    min-width: 60px;
    text-align: center;
    padding: 12px 8px;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.print-stat-value {
    font-size: 1.6rem;
    font-weight: bold;
    line-height: 1.2;
}
.print-stat-label {
    font-size: 0.75rem;
    margin-top: 5px;
}
.print-stat-leave {
    background: linear-gradient(135deg, #17a2b820, #17a2b808);
    border-bottom: 3px solid #17a2b8;
}
.print-stat-leave .print-stat-value { color: #17a2b8; }
.print-stat-sick {
    background: linear-gradient(135deg, #fd7e1420, #fd7e1408);
    border-bottom: 3px solid #fd7e14;
}
.print-stat-sick .print-stat-value { color: #fd7e14; }
.print-stat-unpaid {
    background: linear-gradient(135deg, #6c757d20, #6c757d08);
    border-bottom: 3px solid #6c757d;
}
.print-stat-unpaid .print-stat-value { color: #6c757d; }
.print-stat-holiday {
    background: linear-gradient(135deg, #e83e8c20, #e83e8c08);
    border-bottom: 3px solid #e83e8c;
}
.print-stat-holiday .print-stat-value { color: #e83e8c; }
.print-stat-absent {
    background: linear-gradient(135deg, #dc354520, #dc354508);
    border-bottom: 3px solid #dc3545;
}
.print-stat-absent .print-stat-value { color: #dc3545; }
.print-stat-deleted {
    background: linear-gradient(135deg, #6c757d20, #6c757d08);
    border-bottom: 3px solid #6c757d;
}
.print-stat-deleted .print-stat-value { color: #6c757d; }
.print-stat-mission { /* ✅ إضافة */
    background: linear-gradient(135deg, #0d6efd20, #0d6efd08);
    border-bottom: 3px solid #0d6efd;
}
.print-stat-mission .print-stat-value { color: #0d6efd; }
.print-section-title {
    font-size: 16px;
    font-weight: bold;
    margin: 20px 0 10px;
    padding-bottom: 5px;
    border-bottom: 2px solid #333;
}
.print-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
}
.print-table th {
    background: #2c3e50;
    color: white;
    padding: 8px 6px;
    text-align: center;
    border: 1px solid #444;
}
.print-table td {
    border: 1px solid #ccc;
    padding: 6px;
    text-align: center;
}
.print-total-row th {
    background: #34495e;
    color: #f1c40f;
}
.text-center { text-align: center; }
.print-signatures {
    display: flex;
    justify-content: space-between;
    margin: 35px 0 20px;
}
.print-signature-item {
    text-align: center;
    width: 30%;
}
.print-signature-line {
    border-top: 1px solid #000;
    margin: 25px 0 8px;
    width: 100%;
}
.print-signature-item div:last-child {
    font-size: 11px;
    color: #555;
}
.print-footer {
    margin-top: 20px;
    padding-top: 10px;
    border-top: 1px solid #ccc;
    text-align: center;
    font-size: 9px;
    color: #888;
}
</style>

<!-- Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/ar.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'default',
        language: 'ar',
        dir: 'rtl',
        width: '100%',
        allowClear: true
    });

    $('#projectSelect').on('change', function() {
        var projectId = $(this).val();
        var employeeSelect = $('#employeeSelect');
        var period = $('#periodSelect').val();
        
        if (projectId) {
            employeeSelect.prop('disabled', true);
            employeeSelect.empty().append('<option value="">جاري التحميل...</option>');
            employeeSelect.trigger('change');
            
            $.ajax({
                url: '{{ route("reports.get_employees_by_project") }}',
                type: 'GET',
                data: { project_id: projectId },
                success: function(response) {
                    if (response.success) {
                        var options = '<option value=""></option>';
                        $.each(response.employees, function(i, emp) {
                            options += '<option value="' + emp.id + '">' + emp.name + ' (' + (emp.job_number || '#' + emp.id) + ')</option>';
                        });
                        employeeSelect.html(options);
                        employeeSelect.prop('disabled', false);
                        employeeSelect.trigger('change');
                    } else {
                        employeeSelect.html('<option value="">لا يوجد موظفين</option>');
                        employeeSelect.prop('disabled', true);
                        employeeSelect.trigger('change');
                    }
                },
                error: function() {
                    employeeSelect.html('<option value="">خطأ في التحميل</option>');
                    employeeSelect.prop('disabled', true);
                    employeeSelect.trigger('change');
                }
            });
        } else {
            employeeSelect.prop('disabled', true);
            employeeSelect.html('<option value="">-- اختر الموظف --</option>');
            employeeSelect.trigger('change');
        }
    });

    $('#employeeSelect').on('change', function() {
        var projectId = $('#projectSelect').val();
        var employeeId = $(this).val();
        var period = $('#periodSelect').val();
        
        if (projectId && employeeId) {
            window.location.href = '{{ route("reports.employee_leave_balances") }}?project_id=' + projectId + '&employee_id=' + employeeId + '&period=' + period;
        }
    });

    $('#periodSelect').on('change', function() {
        var projectId = $('#projectSelect').val();
        var employeeId = $('#employeeSelect').val();
        var period = $(this).val();
        
        if (projectId && employeeId) {
            window.location.href = '{{ route("reports.employee_leave_balances") }}?project_id=' + projectId + '&employee_id=' + employeeId + '&period=' + period;
        }
    });
});

function printReport() {
    var printContent = document.getElementById('print-container').innerHTML;
    var printWindow = window.open('', '_blank', 'width=1200,height=800');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>تقرير الإجازات والغيابات والمهام الخارجية - ${new Date().toLocaleDateString('ar-EG')}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Verdana', sans-serif; max-width: 210mm; margin: 0 auto; padding: 8mm; background: white; }
                .print-wrapper { font-family: 'Verdana', sans-serif; max-width: 210mm; margin: 0 auto; padding: 8mm; background: white; }
                .print-header-center { text-align: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #2c3e50; }
                .print-logo-center img { max-height: 60px; width: auto; margin-bottom: 10px; }
                .print-title-center { font-size: 22px; font-weight: bold; margin: 5px 0; }
                .print-subtitle-center { font-size: 14px; color: #666; margin: 3px 0; }
                .print-report-title-center { font-size: 18px; font-weight: bold; color: #2563eb; margin: 10px 0 5px; }
                .print-date-info-center { font-size: 10px; color: #888; margin-top: 5px; }
                .print-employee-info { margin: 15px 0; padding: 12px; background: #f8f9fa; border-radius: 10px; border: 1px solid #e0e0e0; }
                .print-info-table { width: 100%; font-size: 12px; }
                .print-info-table th { text-align: right; padding: 5px 10px; color: #555; font-weight: normal; width: 100px; }
                .print-info-table td { padding: 5px 10px; font-weight: bold; }
                .print-stats-row { display: flex; gap: 12px; margin: 20px 0; flex-wrap: wrap; }
                .print-stat-card { flex: 1; min-width: 60px; text-align: center; padding: 12px 8px; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
                .print-stat-value { font-size: 1.6rem; font-weight: bold; line-height: 1.2; }
                .print-stat-label { font-size: 0.75rem; margin-top: 5px; }
                .print-stat-leave { background: linear-gradient(135deg, #17a2b820, #17a2b808); border-bottom: 3px solid #17a2b8; }
                .print-stat-leave .print-stat-value { color: #17a2b8; }
                .print-stat-sick { background: linear-gradient(135deg, #fd7e1420, #fd7e1408); border-bottom: 3px solid #fd7e14; }
                .print-stat-sick .print-stat-value { color: #fd7e14; }
                .print-stat-unpaid { background: linear-gradient(135deg, #6c757d20, #6c757d08); border-bottom: 3px solid #6c757d; }
                .print-stat-unpaid .print-stat-value { color: #6c757d; }
                .print-stat-holiday { background: linear-gradient(135deg, #e83e8c20, #e83e8c08); border-bottom: 3px solid #e83e8c; }
                .print-stat-holiday .print-stat-value { color: #e83e8c; }
                .print-stat-absent { background: linear-gradient(135deg, #dc354520, #dc354508); border-bottom: 3px solid #dc3545; }
                .print-stat-absent .print-stat-value { color: #dc3545; }
                .print-stat-deleted { background: linear-gradient(135deg, #6c757d20, #6c757d08); border-bottom: 3px solid #6c757d; }
                .print-stat-deleted .print-stat-value { color: #6c757d; }
                .print-stat-mission { background: linear-gradient(135deg, #0d6efd20, #0d6efd08); border-bottom: 3px solid #0d6efd; }
                .print-stat-mission .print-stat-value { color: #0d6efd; }
                .print-section-title { font-size: 16px; font-weight: bold; margin: 20px 0 10px; padding-bottom: 5px; border-bottom: 2px solid #333; }
                .print-table { width: 100%; border-collapse: collapse; font-size: 11px; }
                .print-table th { background: #2c3e50; color: white; padding: 8px 6px; text-align: center; border: 1px solid #444; }
                .print-table td { border: 1px solid #ccc; padding: 6px; text-align: center; }
                .print-total-row th { background: #34495e; color: #f1c40f; }
                .print-signatures { display: flex; justify-content: space-between; margin: 35px 0 20px; }
                .print-signature-item { text-align: center; width: 30%; }
                .print-signature-line { border-top: 1px solid #000; margin: 25px 0 8px; width: 100%; }
                .print-signature-item div:last-child { font-size: 11px; color: #555; }
                .print-footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #ccc; text-align: center; font-size: 9px; color: #888; }
                @media print { body { padding: 0; margin: 0; } .print-wrapper { padding: 5mm; } }
            </style>
        </head>
        <body>${printContent}</body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    setTimeout(() => { printWindow.print(); setTimeout(() => printWindow.close(), 1000); }, 500);
}
</script>
@endsection