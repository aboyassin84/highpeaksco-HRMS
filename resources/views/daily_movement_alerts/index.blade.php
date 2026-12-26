@extends('layouts.app')
@section('title', 'تقرير تنبيهات الحركة اليومية')

@section('content')
<style>
    /* ===== تنسيق رأس الصفحة ===== */
    .reports-page-header {
        background: linear-gradient(135deg, #0d2840 0%, #1a5276 50%, #1a6e8e 100%);
        padding: 25px 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(13, 40, 64, 0.3);
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .reports-page-header .header-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .reports-page-header .header-icon {
        width: 52px;
        height: 52px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c9a84c;
        font-size: 24px;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.1);
    }
    
    .reports-page-header .header-title {
        color: #ffffff;
        font-weight: 900;
        font-size: 26px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        margin: 0;
    }
    
    .reports-page-header .header-subtitle {
        color: rgba(255, 255, 255, 0.7);
        font-size: 14px;
        margin: 0;
    }
    
    .reports-page-header .btn-create {
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        padding: 10px 25px;
        font-weight: 700;
        transition: all 0.3s;
        text-decoration: none;
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .reports-page-header .btn-create:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-2px);
        color: #fff;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    
    .reports-page-header .btn-create i {
        color: #c9a84c;
    }
    
    /* ===== بطاقات الإحصائيات ===== */
    .stats-card {
        transition: all 0.3s;
        border-radius: 12px;
        padding: 18px 22px;
        border: none;
    }
    
    .stats-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    
    .stats-card .label {
        font-size: 13px;
        font-weight: 600;
        opacity: 0.85;
    }
    
    .stats-card .number {
        font-size: 28px;
        font-weight: 800;
        margin-top: 4px;
    }
    
    /* ===== بطاقة الفلتر ===== */
    .filter-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    
    .filter-card .card-body {
        padding: 20px 25px;
    }
    
    .filter-card .form-label {
        font-weight: 600;
        color: #2d3748;
        font-size: 12px;
        margin-bottom: 5px;
    }
    
    .filter-card .form-select {
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        padding: 8px 12px;
        font-size: 13px;
        transition: all 0.3s;
    }
    
    .filter-card .form-select:focus {
        border-color: #1a5276;
        box-shadow: 0 0 0 3px rgba(26, 82, 118, 0.12);
    }
    
    .filter-card .btn-search {
        border-radius: 8px;
        padding: 8px 20px;
        font-weight: 700;
        font-size: 13px;
        background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%);
        border: none;
        color: #fff;
        transition: all 0.3s;
    }
    
    .filter-card .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(13, 40, 64, 0.3);
    }
    
    .filter-card .btn-reset {
        border-radius: 8px;
        padding: 8px 20px;
        font-weight: 700;
        font-size: 13px;
        background: #e2e8f0;
        border: none;
        color: #4a5568;
        transition: all 0.3s;
    }
    
    .filter-card .btn-reset:hover {
        background: #cbd5e0;
        transform: translateY(-2px);
    }
    
    /* ===== الجدول ===== */
    .table-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    
    .table-card .table {
        margin-bottom: 0;
    }
    
    .table-card .table thead th {
        background: #0d2840;
        color: #fff;
        font-weight: 700;
        font-size: 12px;
        padding: 10px 8px;
        border-bottom: none;
        white-space: nowrap;
        text-align: center;
    }
    
    .table-card .table tbody td {
        padding: 8px;
        vertical-align: middle;
        font-size: 13px;
        text-align: center;
    }
    
    .table-card .table tbody tr:hover {
        background: #f7fafc;
    }
    
    .table-card .table tbody tr.unread-row {
        background: #f0f7ff;
        font-weight: 600;
    }
    
    .table-card .badge-status {
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 11px;
    }
    
    .table-card .badge-new {
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        background: #e53e3e;
        color: #fff;
        margin-right: 5px;
    }
    
    .table-card .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        transition: all 0.3s;
        cursor: pointer;
    }
    
    .table-card .action-btn:hover {
        transform: scale(1.08);
    }
    
    .table-card .action-btn.btn-print {
        background: #718096;
        color: #fff;
    }
    
    .table-card .action-btn.btn-print:hover {
        background: #4a5568;
    }
    
    .table-card .action-btn.btn-read {
        background: #48bb78;
        color: #fff;
    }
    
    .table-card .action-btn.btn-read:hover {
        background: #38a169;
    }
    
    .table-card .action-btn.btn-delete {
        background: #fc8181;
        color: #fff;
    }
    
    .table-card .action-btn.btn-delete:hover {
        background: #e53e3e;
    }
    
    .table-card .card-footer {
        background: #f7fafc;
        padding: 12px 20px;
        border-top: 1px solid #e2e8f0;
    }
    
    .count-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
    }
    
    .count-badge.full { background: #cce5ff; color: #004085; }
    .count-badge.checkout { background: #fff3cd; color: #856404; }
    .count-badge.checkin { background: #d4edda; color: #155724; }
    
    /* ===== عمود التفاصيل ===== */
    .details-column {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .details-column .detail-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 13px;
    }
    
    .details-column .detail-item .label {
        font-weight: 600;
        color: #2d3748;
    }
    
    .details-column .detail-item .value {
        font-weight: 700;
        padding: 2px 10px;
        border-radius: 12px;
    }
    
    .details-column .detail-item .value.full { background: #cce5ff; color: #004085; }
    .details-column .detail-item .value.checkout { background: #fff3cd; color: #856404; }
    .details-column .detail-item .value.checkin { background: #d4edda; color: #155724; }
    
    .creator-name {
        font-weight: 600;
        color: #0d2840;
    }
    
    .creator-name i {
        color: #c9a84c;
        margin-left: 5px;
    }
    
    /* ===== رسالة فارغة ===== */
    .empty-state {
        padding: 50px 20px;
        text-align: center;
    }
    .empty-state i {
        font-size: 48px;
        color: #cbd5e0;
        margin-bottom: 15px;
    }
    .empty-state h5 {
        color: #4a5568;
        font-weight: 700;
    }
    .empty-state p {
        color: #a0aec0;
    }
</style>

<div class="container-fluid py-4">
    <!-- ===== رأس الصفحة ===== -->
    <div class="reports-page-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div>
                <h1 class="header-title">📊 تقرير تنبيهات الحركة اليومية</h1>
                <p class="header-subtitle">
                    <i class="fas fa-info-circle"></i>
                    عرض تقرير مجمع للتنبيهات حسب اليوم والمشروع
                </p>
            </div>
        </div>
        @can('تنبيهات الحركة اليومية|إضافة')
        <a href="{{ route('daily-movement-alerts.create') }}" class="btn-create">
            <i class="fas fa-plus"></i>
            تنبيه جديد
        </a>
        @endcan
    </div>

    <!-- ===== إحصائيات ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stats-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="label">📋 إجمالي التقارير</div>
                <div class="number">{{ $totalReports }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                <div class="label">🆕 غير مقروء</div>
                <div class="number">{{ $unreadReports }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: #1a3a5c;">
                <div class="label" style="color: rgba(26,58,92,0.8);">✅ مقروء</div>
                <div class="number">{{ $totalReports - $unreadReports }}</div>
            </div>
        </div>
    </div>

    <!-- ===== فلتر ===== -->
    <div class="filter-card card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('daily-movement-alerts.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">📅 الشهر</label>
                    <select name="month" class="form-select form-select-sm">
                        @foreach($availableMonths as $month)
                            <option value="{{ $month }}" {{ $selectedMonth == $month ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->isoFormat('MMMM Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">📊 الحالة</label>
                    <select name="filter" class="form-select form-select-sm">
                        <option value="">📋 الكل</option>
                        <option value="unread" {{ request('filter') == 'unread' ? 'selected' : '' }}>🆕 غير مقروء</option>
                        <option value="read" {{ request('filter') == 'read' ? 'selected' : '' }}>✅ مقروء</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">🏢 المشروع</label>
                    <select name="project_id" class="form-select form-select-sm">
                        <option value="">🏢 الكل</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProject == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn-search w-100">
                        <i class="fas fa-search me-1"></i> بحث
                    </button>
                    <a href="{{ route('daily-movement-alerts.index') }}" class="btn-reset w-100 text-center">
                        <i class="fas fa-times me-1"></i> إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- ===== الجدول ===== -->
    <div class="table-card card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle DataTable">
                    <thead>
                        <tr>
                            <th style="width: 5%;">#</th>
                            <th style="width: 12%;">📅 التاريخ</th>
                            <th style="width: 12%;">🏢 المشروع</th>
                            <th style="width: 30%;">📌 تفاصيل التنبيهات</th>
                            <th style="width: 12%;">👤 المدخل</th>
                            <th style="width: 10%;">📝 الحالة</th>
                            <th style="width: 10%;">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $index => $report)
                            @php
                                $isUnread = $report['status'] === 'pending';
                                $creator = $report['creator'] ?? null;
                                $canViewAll = Auth::user()->can('مراجعة التنبيهات');
                                $isCreator = $creator && $creator->id == Auth::id();
                                $firstAlert = $report['alerts']->first();
                                $readBy = $firstAlert ? $firstAlert->reader : null;
                                $readAt = $firstAlert ? $firstAlert->read_at : null;
                            @endphp
                            <tr class="{{ $isUnread ? 'unread-row' : '' }}">
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($report['date'])->format('d/m/Y') }}
                                    @if($isUnread)
                                        <span class="badge-new">جديد</span>
                                    @endif
                                </td>
                                <td>{{ $report['project_name'] }}</td>
                                <td>
                                    <div class="details-column">
                                        <div class="detail-item">
                                            <span class="label">📌 حضور وانصراف:</span>
                                            <span class="value full">{{ $report['full_count'] }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="label">🚪 انصراف فقط:</span>
                                            <span class="value checkout">{{ $report['check_out_count'] }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="label">🚪 حضور فقط:</span>
                                            <span class="value checkin">{{ $report['check_in_count'] }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($creator)
                                        <span class="creator-name">
                                            <i class="fas fa-user-circle"></i>
                                            {{ $creator->name ?? 'غير معروف' }}
                                        </span>
                                        @if($isCreator)
                                            <br>
                                            <span class="badge-creator" title="أنشأها: {{ $creator->name }}">
                                                <i class="fas fa-star"></i> منشئ
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($isUnread)
                                        <span class="badge-status badge bg-warning text-dark">⏳ غير مقروء</span>
                                    @else
                                        <div>
                                            <span class="badge-status badge bg-success">✅ مقروء</span>
                                            @if($readBy && $readAt)
                                                <br>
                                                <small class="text-muted" style="font-size: 10px;">
                                                    بواسطة: <strong>{{ $readBy->name ?? 'غير معروف' }}</strong>
                                                    <br>
                                                    {{ \Carbon\Carbon::parse($readAt)->format('d/m/Y h:i A') }}
                                                </small>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap justify-content-center">
                                        @if($isUnread && $canViewAll && !$isCreator)
                                            <form action="{{ route('daily-movement-alerts.mark-read', $firstAlert ? $firstAlert->id : 0) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="action-btn btn-read" title="تمت القراءة">
                                                    <i class="fas fa-check-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @can('تنبيهات الحركة اليومية|طباعة')
                                        <a href="{{ route('daily-movement-alerts.print-report') }}?date={{ $report['date'] }}&project_id={{ $report['project_id'] }}" 
                                           class="action-btn btn-print" title="طباعة التقرير" target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        @endcan
                                        
                                        @can('تنبيهات الحركة اليومية|حذف')
                                        @if($isUnread && ($isCreator || $canViewAll))
                                            <form action="{{ route('daily-movement-alerts.destroy', $firstAlert ? $firstAlert->id : 0) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="action-btn btn-delete" 
                                                        onclick="return confirm('حذف التنبيه؟')" title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                      
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @if(isset($reports) && is_iterable($reports) && count($reports) > 0)
            <div class="card-footer">
                {{-- يمكن إضافة Pagination هنا إذا لزم الأمر --}}
            </div>
        @endif
    </div>
</div>

<style>
    .badge-creator {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 700;
        background: #f6e05e;
        color: #744210;
    }
</style>
@endsection