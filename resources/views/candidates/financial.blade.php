@extends('layouts.app')
@section('title', 'صرف مصاريف وصول الموظفين')
@section('content')

<style>
    .stats-card-financial {
        background: #fff;
        border-radius: 10px;
        padding: 12px 18px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        text-align: center;
        transition: all 0.2s;
    }
    .stats-card-financial:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .stats-card-financial .number {
        font-size: 28px;
        font-weight: 700;
    }
    .stats-card-financial .label {
        color: #6c757d;
        font-size: 13px;
    }
    .stats-card-financial.total {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    .stats-card-financial.total .label { color: rgba(255,255,255,0.9); }
    .stats-card-financial.waiting {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }
    .stats-card-financial.waiting .label { color: rgba(255,255,255,0.9); }
    .stats-card-financial.pending {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }
    .stats-card-financial.pending .label { color: rgba(255,255,255,0.9); }
    .stats-card-financial.required {
        background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
        color: #1a3a5c;
    }
    .stats-card-financial.required .label { color: rgba(26,58,92,0.8); }
    
    /* ===== تبويبات جديدة ===== */
    .nav-tabs-custom {
        border-bottom: 3px solid #0d2840;
        margin-bottom: 20px;
    }
    .nav-tabs-custom .nav-link {
        border: none;
        border-radius: 8px 8px 0 0;
        padding: 12px 25px;
        font-weight: 700;
        font-size: 15px;
        color: #6c7a8a;
        background: #f0f2f5;
        margin-right: 5px;
        transition: all 0.3s;
        position: relative;
    }
    .nav-tabs-custom .nav-link:hover {
        background: #e5e8ec;
        color: #0d2840;
    }
    .nav-tabs-custom .nav-link.active {
        background: #0d2840;
        color: white;
        box-shadow: 0 4px 15px rgba(13, 40, 64, 0.3);
    }
    .nav-tabs-custom .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        right: 0;
        height: 3px;
        background: #0d2840;
    }
    .nav-tabs-custom .nav-link .badge-tab {
        background: #dc3545;
        color: white;
        border-radius: 50%;
        padding: 1px 7px;
        font-size: 11px;
        margin-right: 5px;
    }
    .nav-tabs-custom .nav-link.active .badge-tab {
        background: #ffc107;
        color: #1a3a5c;
    }
    .nav-tabs-custom .nav-link .icon-tab {
        margin-left: 8px;
        font-size: 16px;
    }
    
    .tab-pane-custom {
        padding-top: 10px;
    }
    
    .table-financial th {
        background: #0d2840;
        color: white;
        font-size: 13px;
        padding: 10px 8px;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .table-financial td {
        font-size: 13px;
        padding: 8px;
        text-align: center;
        vertical-align: middle;
    }
    .table-financial tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    .status-badge {
        display: inline-block;
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-badge.waiting {
        background: #fff3cd;
        color: #856404;
    }
    .status-badge.pending {
        background: #cce5ff;
        color: #004085;
    }
    .status-badge.settled {
        background: #d4edda;
        color: #155724;
    }
    
    .amount-display-table {
        font-weight: 700;
        font-size: 14px;
        color: #1a3a5c;
    }
    .amount-display-table.settled-amount {
        color: #28a745;
    }
    
    .btn-action-sm {
        padding: 3px 10px;
        font-size: 11px;
        min-width: 60px;
    }
    .btn-action-sm i {
        font-size: 12px;
    }
    
    .salary-ref {
        font-size: 11px;
        color: #6c757d;
    }
    
    .empty-state {
        text-align: center;
        padding: 40px;
        color: #6c7a8a;
    }
    .empty-state i {
        font-size: 48px;
        display: block;
        margin-bottom: 15px;
    }
    .empty-state h5 {
        font-weight: 700;
        color: #1a3a5c;
    }

    .btn-print {
        background: #1a3a5c;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.2s;
    }
    .btn-print:hover {
        background: #0d2840;
        color: white;
        transform: translateY(-2px);
    }

    /* ===== مودالات محسنة ===== */
    .modal-content-custom {
        border: none;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        overflow: hidden;
    }
    .modal-header-custom {
        padding: 20px 25px;
        border-bottom: none;
        position: relative;
    }
    .modal-header-custom .modal-title {
        font-weight: 800;
        font-size: 20px;
    }
    .modal-header-custom .btn-close-custom {
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        color: white;
        font-size: 18px;
        transition: all 0.3s;
        cursor: pointer;
    }
    .modal-header-custom .btn-close-custom:hover {
        background: rgba(255,255,255,0.3);
        transform: rotate(90deg);
    }
    .modal-header-custom.gradient-primary {
        background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%);
        color: white;
    }
    .modal-header-custom.gradient-success {
        background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%);
        color: white;
    }
    .modal-header-custom.gradient-warning {
        background: linear-gradient(135deg, #c9a84c 0%, #e0b84d 100%);
        color: #1a3a5c;
    }
    .modal-header-custom.gradient-warning .btn-close-custom {
        color: #1a3a5c;
        background: rgba(26, 58, 92, 0.12);
    }
    
    .modal-body-custom {
        padding: 25px 30px 15px;
    }
    
    .modal-footer-custom {
        padding: 15px 30px 25px;
        border-top: 1px solid #e9ecef;
        background: #f8f9fa;
        border-radius: 0 0 16px 16px;
    }
    
    .modal-body-custom .form-label {
        font-weight: 700;
        font-size: 14px;
        color: #0d2840;
        margin-bottom: 5px;
    }
    
    .modal-body-custom .form-control[readonly] {
        background: #f0f4f8;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 15px;
        font-weight: 600;
        color: #0d2840;
    }
    
    .modal-amount-input {
        font-size: 28px;
        font-weight: 800;
        text-align: center;
        padding: 15px;
        border: 2px solid #d1d9e6;
        border-radius: 12px;
        transition: all 0.3s;
        background: white;
        color: #0d2840;
        height: 70px;
    }
    .modal-amount-input:focus {
        border-color: #c9a84c;
        box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.15);
        outline: none;
    }
    .modal-amount-input::placeholder {
        color: #adb5bd;
        font-weight: 400;
        font-size: 18px;
    }
    
    .modal-currency-select {
        height: 70px;
        font-size: 20px;
        font-weight: 700;
        border-radius: 12px;
        border: 2px solid #d1d9e6;
        background: white;
        padding: 10px 15px;
        transition: all 0.3s;
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%230d2840' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: left 15px center;
    }
    .modal-currency-select:focus {
        border-color: #c9a84c;
        box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.15);
        outline: none;
    }
    .modal-currency-select option {
        font-weight: 600;
        padding: 10px;
    }
    
    .modal-textarea-custom {
        border-radius: 10px;
        border: 2px solid #d1d9e6;
        padding: 12px 15px;
        transition: all 0.3s;
        resize: vertical;
        min-height: 80px;
    }
    .modal-textarea-custom:focus {
        border-color: #c9a84c;
        box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.1);
        outline: none;
    }
    
    .modal-body-custom .input-icon-wrapper {
        position: relative;
    }
    .modal-body-custom .input-icon-wrapper .input-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c7a8a;
        font-size: 18px;
    }
    .modal-body-custom .input-icon-wrapper .form-control {
        padding-right: 45px;
    }
    
    .employee-info-card {
        background: linear-gradient(135deg, #f0f4f8 0%, #e8ecf0 100%);
        border-radius: 12px;
        padding: 15px 20px;
        border-right: 4px solid #c9a84c;
        margin-bottom: 20px;
    }
    .employee-info-card .emp-name {
        font-size: 18px;
        font-weight: 800;
        color: #0d2840;
    }
    .employee-info-card .emp-detail {
        font-size: 13px;
        color: #6c7a8a;
    }
    .employee-info-card .emp-detail i {
        margin-left: 5px;
        color: #c9a84c;
    }
    
    .btn-custom-primary {
        background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%);
        color: white;
        border: none;
        padding: 10px 30px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        transition: all 0.3s;
    }
    .btn-custom-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 40, 64, 0.3);
        color: white;
    }
    
    .btn-custom-success {
        background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%);
        color: white;
        border: none;
        padding: 10px 30px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        transition: all 0.3s;
    }
    .btn-custom-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        color: white;
    }
    
    .btn-custom-secondary {
        background: #e9ecef;
        color: #6c7a8a;
        border: none;
        padding: 10px 25px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
    }
    .btn-custom-secondary:hover {
        background: #dde1e6;
        color: #0d2840;
    }
    
    .modal-helper-text {
        font-size: 12px;
        color: #6c7a8a;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .modal-helper-text i {
        color: #c9a84c;
    }
    
    .field-label-with-icon {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        font-size: 14px;
        color: #0d2840;
    }
    .field-label-with-icon i {
        color: #c9a84c;
        font-size: 16px;
    }

    /* ===== فلتر المشروع ===== */
    .filter-section {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    .filter-section .filter-label {
        font-weight: 700;
        color: #0d2840;
        font-size: 13px;
        margin-bottom: 4px;
    }
    .filter-section .form-select {
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        font-weight: 600;
        transition: all 0.3s;
        background-color: white;
    }
    .filter-section .form-select:focus {
        border-color: #c9a84c;
        box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.15);
    }
    .filter-section .btn-filter {
        background: #0d2840;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 25px;
        font-weight: 700;
        transition: all 0.3s;
        width: 100%;
    }
    .filter-section .btn-filter:hover {
        background: #1a5276;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(13, 40, 64, 0.3);
    }
    .filter-section .btn-reset {
        background: #e9ecef;
        color: #6c7a8a;
        border: none;
        border-radius: 8px;
        padding: 8px 25px;
        font-weight: 600;
        transition: all 0.3s;
        width: 100%;
        text-decoration: none;
        text-align: center;
        display: block;
    }
    .filter-section .btn-reset:hover {
        background: #dde1e6;
        color: #0d2840;
    }
    .filter-badge {
        background: #c9a84c;
        color: #1a3a5c;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }
</style>

    <!-- عنوان الصفحة -->
<div class="container-fluid py-4">
    <!-- عنوان الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 22px;">
                <i class="fas fa-plane-arrival"></i>
            </div>
            <div>
                <h2 class="mb-0 fw-bold" style="color: #0d2840;">صرف مصاريف وصول الموظفين</h2>
                <small class="text-muted">إدارة طلبات صرف مصاريف وصول الموظفين</small>
            </div>
        </div>
        
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- زر العودة -->
            <a href="{{ route('candidates.index') }}" class="btn btn-secondary" style="border-radius: 8px; font-weight: 600; padding: 8px 18px;">
                <i class="fas fa-arrow-right me-1"></i>عودة
            </a>
            
            <!-- زر الطباعة - يحمل الفلتر الحالي -->
            <a href="{{ route('financial.print', request()->all()) }}" 
               class="btn-print" 
               target="_blank" 
               style="background: #1a3a5c; color: white; border: none; padding: 8px 20px; border-radius: 8px; font-weight: 600; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center;">
                <i class="fas fa-print me-1"></i>طباعة المطالبة المالية
                @if(request()->filled('project_id') && request()->project_id != 'all')
                    <span style="background: #c9a84c; color: #1a3a5c; padding: 0px 8px; border-radius: 10px; font-size: 10px; margin-right: 5px; font-weight: 700;">
                        مفلتر
                    </span>
                @endif
            </a>
        </div>
    </div>
    @include('partials.alerts')

    <!-- الإحصائيات -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stats-card-financial total">
                <div class="number">{{ $stats['total_arrived'] ?? 0 }}</div>
                <div class="label">👥 إجمالي الواصلين</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card-financial waiting">
                <div class="number">{{ $stats['waiting_count'] ?? 0 }}</div>
                <div class="label">🕐 في انتظار الحساب</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card-financial pending">
                <div class="number">{{ $stats['pending_count'] ?? 0 }}</div>
                <div class="label">📋 طلبات معلقة</div>
                <div class="label" style="font-size: 11px; color: rgba(255,255,255,0.7);">
                    @php
                        $pendingUsd = $stats['pending_amount_usd'] ?? 0;
                        $pendingLyd = $stats['pending_amount_lyd'] ?? 0;
                    @endphp
                    @if($pendingLyd > 0)
                        🇱🇾 {{ number_format($pendingLyd, 0) }}
                    @endif
                    @if($pendingLyd > 0 && $pendingUsd > 0)
                        <br>
                    @endif
                    @if($pendingUsd > 0)
                        🇺🇸 {{ number_format($pendingUsd, 0) }}
                    @endif
                    @if($pendingUsd == 0 && $pendingLyd == 0)
                        -
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card-financial required">
                <div class="number">
                    @php
                        $requiredUsd = $stats['pending_amount_usd'] ?? 0;
                        $requiredLyd = $stats['pending_amount_lyd'] ?? 0;
                        $totalRequired = $requiredUsd + $requiredLyd;
                    @endphp
                    {{ number_format($totalRequired, 0) }}
                </div>
                <div class="label">💰 إجمالي المطلوب سداده</div>
                <div class="label" style="font-size: 11px; color: rgba(26,58,92,0.6);">
                    @if($requiredLyd > 0)
                        🇱🇾 {{ number_format($requiredLyd, 0) }}
                    @endif
                    @if($requiredLyd > 0 && $requiredUsd > 0)
                        <br>
                    @endif
                    @if($requiredUsd > 0)
                        🇺🇸 {{ number_format($requiredUsd, 0) }}
                    @endif
                    @if($requiredUsd == 0 && $requiredLyd == 0)
                        -
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ===== فلتر المشروع والعملة ===== -->
    <div class="filter-section">
        <form method="GET" action="{{ route('financial.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="filter-label">
                    <i class="fas fa-building me-1"></i> فلتر المشروع
                </label>
                <select name="project_id" class="form-select" onchange="this.form.submit()">
                    <option value="all" {{ ($selectedProject ?? 'all') == 'all' ? 'selected' : '' }}>جميع المشاريع</option>
                    @foreach($projects ?? [] as $project)
                        <option value="{{ $project->id }}" {{ ($selectedProject ?? '') == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-3">
                <label class="filter-label">
                    <i class="fas fa-flag me-1"></i> فلتر العملة
                </label>
                <select name="currency" class="form-select" onchange="this.form.submit()">
                    <option value="all" {{ ($selectedCurrency ?? 'all') == 'all' ? 'selected' : '' }}>جميع العملات</option>
                    <option value="USD" {{ ($selectedCurrency ?? '') == 'USD' ? 'selected' : '' }}>🇺🇸 دولار</option>
                    <option value="LYD" {{ ($selectedCurrency ?? '') == 'LYD' ? 'selected' : '' }}>🇱🇾 دينار</option>
                </select>
            </div>
            
            <div class="col-md-2">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter me-1"></i> تطبيق
                </button>
            </div>
            
            <div class="col-md-2">
                <a href="{{ route('financial.index') }}" class="btn-reset">
                    <i class="fas fa-undo me-1"></i> إلغاء الفلتر
                </a>
            </div>
            
            @if((isset($selectedProject) && $selectedProject != 'all') || (isset($selectedCurrency) && $selectedCurrency != 'all'))
                <div class="col-md-1">
                    <span class="filter-badge">
                        <i class="fas fa-sliders-h me-1"></i> مفلتر
                    </span>
                </div>
            @endif
        </form>
    </div>

    <!-- ===== تبويبات ===== -->
    <ul class="nav nav-tabs-custom" id="financialTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                <span class="icon-tab">📋</span> طلبات الصرف المعلقة
                <span class="badge-tab">{{ $stats['pending_count'] ?? 0 }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="waiting-tab" data-bs-toggle="tab" data-bs-target="#waiting" type="button" role="tab">
                <span class="icon-tab">🕐</span> في انتظار تقديم الطلب
                <span class="badge-tab">{{ $stats['waiting_count'] ?? 0 }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="settled-tab" data-bs-toggle="tab" data-bs-target="#settled" type="button" role="tab">
                <span class="icon-tab">✅</span> تم الصرف
                <span class="badge-tab" style="background: #28a745;">{{ $stats['settled_count'] ?? 0 }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="financialTabsContent">
        
        <!-- ===== التبويب الأول: طلبات الصرف المعلقة ===== -->
        <div class="tab-pane fade show active tab-pane-custom" id="pending" role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-financial mb-0 DataTable">
                            <thead>
                                <tr>
                                    <th style="width: 4%;">#</th>
                                    <th style="width: 16%;">الموظف</th>
                                    <th style="width: 12%;">المشروع</th>
                                    <th style="width: 12%;">القسم</th>
                                    <th style="width: 14%;">المسمى الوظيفي</th>
                                    <th style="width: 14%;">المبلغ المطلوب</th>
                                    <th style="width: 8%;">العملة</th>
                                    <th style="width: 16%; min-width: 250px;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingSettlements ?? [] as $settlement)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $settlement->candidate->name ?? 'غير معروف' }}</strong></td>
                                        <td>{{ $settlement->candidate->project->name ?? '-' }}</td>
                                        <td>{{ $settlement->candidate->department->name ?? '-' }}</td>
                                        <td>{{ $settlement->candidate->job_title ?? '-' }}</td>
                                        <td>
                                            <span class="amount-display-table">
                                                {{ number_format($settlement->amount ?? 0, 2) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">{{ $settlement->currency ?? 'USD' }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1 justify-content-center flex-wrap">
                                                <button class="btn btn-success btn-sm btn-action-sm settle-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#settleModal"
                                                        data-id="{{ $settlement->id }}"
                                                        data-name="{{ $settlement->candidate->name ?? 'غير معروف' }}"
                                                        data-amount="{{ $settlement->amount }}"
                                                        data-currency="{{ $settlement->currency ?? 'USD' }}"
                                                        data-action="{{ route('financial.settle', $settlement->id) }}">
                                                    <i class="fas fa-check me-1"></i>تأكيد الصرف
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm btn-action-sm edit-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editSettlementModal"
                                                        data-id="{{ $settlement->id }}"
                                                        data-name="{{ $settlement->candidate->name ?? 'غير معروف' }}"
                                                        data-amount="{{ $settlement->amount }}"
                                                        data-currency="{{ $settlement->currency ?? 'USD' }}"
                                                        data-description="{{ e($settlement->description ?? '') }}"
                                                        data-action="{{ route('financial.update', $settlement->id) }}">
                                                    <i class="fas fa-edit me-1"></i>تعديل
                                                </button>
                                                <form action="{{ route('financial.destroy', $settlement->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm btn-action-sm" 
                                                            onclick="return confirm('حذف طلب الصرف لـ {{ $settlement->candidate->name ?? '' }}؟')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="empty-state">
                                            <i class="fas fa-check-circle text-success"></i>
                                            <h5>لا توجد طلبات صرف معلقة</h5>
                                            <p class="text-muted">جميع طلبات الصرف تم معالجتها</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== التبويب الثاني: في انتظار تقديم الطلب ===== -->
        <div class="tab-pane fade tab-pane-custom" id="waiting" role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-financial mb-0 DataTable">
                            <thead>
                                <tr>
                                    <th style="width: 4%;">#</th>
                                    <th style="width: 16%;">الموظف</th>
                                    <th style="width: 12%;">المشروع</th>
                                    <th style="width: 12%;">القسم</th>
                                    <th style="width: 14%;">المسمى الوظيفي</th>
                                    <th style="width: 14%;">الراتب المرجعي</th>
                                    <th style="width: 8%;">العملة</th>
                                    <th style="width: 12%; min-width: 160px;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($waitingEmployees ?? [] as $employee)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $employee->name }}</strong></td>
                                        <td>{{ $employee->project->name ?? '-' }}</td>
                                        <td>{{ $employee->department->name ?? '-' }}</td>
                                        <td>{{ $employee->job_title ?? '-' }}</td>
                                        <td>
                                            @if($employee->expected_salary)
                                                <span class="text-muted">{{ number_format($employee->expected_salary, 0) }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">{{ $employee->currency ?? 'USD' }}</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-primary btn-sm btn-action-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#settlementModal"
                                                    data-id="{{ $employee->id }}"
                                                    data-name="{{ $employee->name }}"
                                                    data-project-id="{{ $employee->project_id }}"
                                                    data-job="{{ $employee->job_title ?? 'موظف' }}"
                                                    data-action="{{ route('financial.store') }}">
                                                <i class="fas fa-plus me-1"></i>تقديم طلب صرف
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="empty-state">
                                            <i class="fas fa-users text-muted"></i>
                                            <h5>لا يوجد موظفين في انتظار الحساب</h5>
                                            <p class="text-muted">جميع الموظفين الواصلين تم تقديم طلبات صرف لهم</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== التبويب الثالث: تم الصرف ===== -->
        <div class="tab-pane fade tab-pane-custom" id="settled" role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-financial mb-0 DataTable">
                            <thead>
                                <tr>
                                    <th style="width: 4%;">#</th>
                                    <th style="width: 16%;">الموظف</th>
                                    <th style="width: 12%;">المشروع</th>
                                    <th style="width: 12%;">القسم</th>
                                    <th style="width: 14%;">المسمى الوظيفي</th>
                                    <th style="width: 14%;">المبلغ</th>
                                    <th style="width: 8%;">العملة</th>
                                    <th style="width: 10%;">رقم المرجع</th>
                                    <th style="width: 10%;">تاريخ الصرف</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($settledSettlements ?? [] as $settlement)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $settlement->candidate->name ?? 'غير معروف' }}</strong></td>
                                        <td>{{ $settlement->candidate->project->name ?? '-' }}</td>
                                        <td>{{ $settlement->candidate->department->name ?? '-' }}</td>
                                        <td>{{ $settlement->candidate->job_title ?? '-' }}</td>
                                        <td>
                                            <span class="amount-display-table settled-amount">
                                                {{ number_format($settlement->amount ?? 0, 2) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">{{ $settlement->currency ?? 'USD' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $settlement->payment_reference ?? '-' }}</span>
                                        </td>
                                        <td>
                                            {{ $settlement->settled_at ? \Carbon\Carbon::parse($settlement->settled_at)->format('d/m/Y') : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="empty-state">
                                            <i class="fas fa-coins text-muted"></i>
                                            <h5>لا توجد مدفوعات مسجلة</h5>
                                            <p class="text-muted">لم يتم صرف أي مبالغ حتى الآن</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== مودال تقديم طلب صرف (محسن) ===== -->
<div class="modal fade" id="settlementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header-custom gradient-primary">
                <div class="d-flex align-items-center gap-3">
                    <div style="background: rgba(255,255,255,0.15); border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        💰
                    </div>
                    <div>
                        <h5 class="modal-title">تقديم طلب صرف مصاريف وصول</h5>
                        <p style="font-size: 12px; opacity: 0.8; margin: 0;">قم بإدخال المبلغ المطلوب صرفه</p>
                    </div>
                </div>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Close">
                    ✕
                </button>
            </div>
            <form id="settlementForm" method="POST">
                @csrf
                <div class="modal-body modal-body-custom">
                    <div class="employee-info-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="emp-name" id="settlementEmployeeName">-</div>
                                <div class="emp-detail">
                                    <i class="fas fa-user-tie"></i> <span id="settlementEmployeeJob">-</span>
                                </div>
                                <div class="emp-detail" style="margin-top: 3px;">
                                    <i class="fas fa-building"></i> <span id="settlementEmployeeProject">-</span>
                                </div>
                            </div>
                            <div style="background: #c9a84c; color: white; padding: 4px 14px; border-radius: 20px; font-size: 11px; font-weight: 700;">
                                صرف مصاريف
                            </div>
                        </div>
                        <input type="hidden" name="candidate_id" id="settlementCandidateId">
                        <input type="hidden" name="project_id" id="settlementProjectId">
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-8">
                            <label class="field-label-with-icon">
                                <i class="fas fa-money-bill-wave"></i> المبلغ المطلوب <span class="text-danger">*</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <input type="number" name="amount" id="settlementAmount" class="form-control modal-amount-input" 
                                       placeholder="0.00" step="0.01" required>
                            </div>
                            <div class="modal-helper-text">
                                <i class="fas fa-info-circle"></i> أدخل المبلغ المطلوب صرفه للموظف
                            </div>
                        </div>
                        <div class="col-4">
                            <label class="field-label-with-icon">
                                <i class="fas fa-flag"></i> العملة
                            </label>
                            <select name="currency" id="settlementCurrency" class="form-control modal-currency-select">
                                <option value="USD">🇺🇸 دولار</option>
                                <option value="LYD">🇱🇾 دينار</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <label class="field-label-with-icon">
                            <i class="fas fa-pen"></i> البيان
                        </label>
                        <textarea name="description" class="form-control modal-textarea-custom" rows="2" 
                                  placeholder="مثال: تذكرة طيران - إقامة - تصاريح أمنية - مواصلات"></textarea>
                        <div class="modal-helper-text">
                            <i class="fas fa-info-circle"></i> اتركه فارغاً لإنشاء بيان تلقائي
                        </div>
                    </div>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn-custom-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn-custom-primary">
                        <i class="fas fa-save me-2"></i>تقديم الطلب
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== مودال تأكيد الصرف (محسن) ===== -->
<div class="modal fade" id="settleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header-custom gradient-success">
                <div class="d-flex align-items-center gap-3">
                    <div style="background: rgba(255,255,255,0.15); border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        ✅
                    </div>
                    <div>
                        <h5 class="modal-title">تأكيد الصرف</h5>
                        <p style="font-size: 12px; opacity: 0.8; margin: 0;">تأكيد صرف المبلغ للموظف</p>
                    </div>
                </div>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Close">
                    ✕
                </button>
            </div>
            <form id="settleForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body modal-body-custom">
                    <div class="employee-info-card" style="border-right-color: #28a745;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="emp-name" id="settleEmployeeName">-</div>
                                <div class="emp-detail">
                                    <i class="fas fa-user-tie"></i> تأكيد صرف المصاريف
                                </div>
                            </div>
                            <div style="background: #28a745; color: white; padding: 4px 14px; border-radius: 20px; font-size: 11px; font-weight: 700;">
                                تأكيد الصرف
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-8">
                            <label class="field-label-with-icon">
                                <i class="fas fa-money-bill-wave"></i> المبلغ المصروف <span class="text-danger">*</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <input type="number" name="amount" id="settleAmount" class="form-control modal-amount-input" 
                                       placeholder="0.00" step="0.01" required>
                            </div>
                            <div class="modal-helper-text">
                                <i class="fas fa-info-circle"></i> أدخل المبلغ الذي تم صرفه فعلياً
                            </div>
                        </div>
                        <div class="col-4">
                            <label class="field-label-with-icon">
                                <i class="fas fa-flag"></i> العملة
                            </label>
                            <input type="text" id="settleCurrency" class="form-control" readonly 
                                   style="height:70px; font-size:20px; font-weight:700; text-align:center; background:#f0f4f8; border:2px solid #d1d9e6; border-radius:12px;">
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <label class="field-label-with-icon">
                            <i class="fas fa-hashtag"></i> رقم المرجع
                        </label>
                        <input type="text" name="payment_reference" class="form-control modal-textarea-custom" 
                               placeholder="رقم الإذن أو رقم التحويل" style="min-height: 45px;">
                        <div class="modal-helper-text">
                            <i class="fas fa-info-circle"></i> اختياري - يمكنك إضافة رقم مرجعي للعملية
                        </div>
                    </div>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn-custom-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn-custom-success">
                        <i class="fas fa-check-circle me-2"></i>تأكيد الصرف
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== مودال تعديل طلب الصرف ===== -->
<div class="modal fade" id="editSettlementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header-custom gradient-warning">
                <div class="d-flex align-items-center gap-3">
                    <div style="background: rgba(26,58,92,0.12); border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        ✏️
                    </div>
                    <div>
                        <h5 class="modal-title">تعديل طلب الصرف</h5>
                        <p style="font-size: 12px; opacity: 0.8; margin: 0;">تعديل المبلغ أو العملة أو البيان قبل تأكيد الصرف</p>
                    </div>
                </div>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Close">
                    ✕
                </button>
            </div>
            <form id="editSettlementForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body modal-body-custom">
                    <div class="employee-info-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="emp-name" id="editEmployeeName">-</div>
                                <div class="emp-detail">
                                    <i class="fas fa-pen"></i> تعديل طلب صرف معلق
                                </div>
                            </div>
                            <div style="background: #c9a84c; color: #1a3a5c; padding: 4px 14px; border-radius: 20px; font-size: 11px; font-weight: 700;">
                                تعديل
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-8">
                            <label class="field-label-with-icon">
                                <i class="fas fa-money-bill-wave"></i> المبلغ المطلوب <span class="text-danger">*</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <input type="number" name="amount" id="editAmount" class="form-control modal-amount-input" 
                                       placeholder="0.00" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-4">
                            <label class="field-label-with-icon">
                                <i class="fas fa-flag"></i> العملة
                            </label>
                            <select name="currency" id="editCurrency" class="form-control modal-currency-select">
                                <option value="USD">🇺🇸 دولار</option>
                                <option value="LYD">🇱🇾 دينار</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <label class="field-label-with-icon">
                            <i class="fas fa-pen"></i> البيان
                        </label>
                        <textarea name="description" id="editDescription" class="form-control modal-textarea-custom" rows="2" 
                                  placeholder="مثال: تذكرة طيران - إقامة - تصاريح أمنية - مواصلات"></textarea>
                    </div>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn-custom-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn-custom-primary">
                        <i class="fas fa-save me-2"></i>حفظ التعديل
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // مودال تقديم طلب صرف
    document.querySelectorAll('[data-bs-target="#settlementModal"]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('settlementCandidateId').value = this.dataset.id;
            document.getElementById('settlementEmployeeName').textContent = this.dataset.name;
            document.getElementById('settlementEmployeeJob').textContent = this.dataset.job || 'موظف';
            document.getElementById('settlementEmployeeProject').textContent = this.dataset.projectName || 'غير محدد';
            document.getElementById('settlementProjectId').value = this.dataset.projectId || '';
            document.getElementById('settlementAmount').value = '';
            document.getElementById('settlementCurrency').value = 'USD';
            document.getElementById('settlementForm').action = this.dataset.action;
            
            // تعيين المشروع تلقائياً إذا كان موجوداً
            var projectId = this.dataset.projectId;
            if (projectId) {
                document.getElementById('settlementProjectId').value = projectId;
            }
            
            setTimeout(() => {
                document.getElementById('settlementAmount').focus();
            }, 400);
        });
    });
    
    // مودال تأكيد الصرف
    document.querySelectorAll('.settle-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('settleEmployeeName').textContent = this.dataset.name;
            document.getElementById('settleAmount').value = this.dataset.amount || 0;
            document.getElementById('settleCurrency').value = this.dataset.currency || 'USD';
            document.getElementById('settleForm').action = this.dataset.action;
        });
    });

    // مودال تعديل طلب الصرف
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('editEmployeeName').textContent = this.dataset.name;
            document.getElementById('editAmount').value = this.dataset.amount || 0;
            document.getElementById('editCurrency').value = this.dataset.currency || 'USD';
            document.getElementById('editDescription').value = this.dataset.description || '';
            document.getElementById('editSettlementForm').action = this.dataset.action;

            setTimeout(() => {
                document.getElementById('editAmount').focus();
            }, 400);
        });
    });
});
</script>

@endsection