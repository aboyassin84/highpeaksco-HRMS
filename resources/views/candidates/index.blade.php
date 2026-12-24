@extends('layouts.app')
@section('title', 'إدارة المرشحين')
@section('content')

<style>
    /* ===== الأنماط العامة للشاشة ===== */
    .stats-card { background: #fff; border-radius: 10px; padding: 15px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: all 0.2s; }
    .stats-card:hover { transform: translateY(-3px); }
    .stats-card .number { font-size: 28px; font-weight: 700; margin: 5px 0; }
    .stats-card .label { color: #6c757d; font-size: 14px; }

    .stats-card.pending { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .stats-card.pending .label, .stats-card.pending .number { color: white; }
    .stats-card.accepted { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }
    .stats-card.accepted .label, .stats-card.accepted .number { color: white; }
    .stats-card.waiting_arrival { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
    .stats-card.waiting_arrival .label, .stats-card.waiting_arrival .number { color: white; }
    .stats-card.arrived { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: #1a3a5c; }
    .stats-card.arrived .label { color: rgba(26,58,92,0.8); }
    .stats-card.arrived .number { color: #1a3a5c; }
    .stats-card.rejected { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: #1a3a5c; }
    .stats-card.rejected .label { color: rgba(26,58,92,0.8); }
    .stats-card.rejected .number { color: #1a3a5c; }
    .stats-card.returning { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #721c24; }
    .stats-card.returning .label { color: rgba(114,28,36,0.8); }
    .stats-card.returning .number { color: #721c24; }

    .step-badge { display: inline-block; padding: 3px 12px; border-radius: 12px; font-size: 11px; font-weight: 600; }
    .step-badge.pending { background: #fff3cd; color: #856404; }
    .step-badge.accepted { background: #d4edda; color: #155724; }
    .step-badge.waiting_arrival { background: #d1ecf1; color: #0c5460; }
    .step-badge.arrived { background: #d4edda; color: #155724; }
    .step-badge.rejected { background: #f8d7da; color: #721c24; }
    .step-badge.returning { background: #cce5ff; color: #004085; }

    .btn-step { min-width: 70px; padding: 4px 8px; font-size: 11px; transition: all 0.3s; }
    .btn-step:hover { transform: scale(1.02); }
    .btn-step i { font-size: 12px; }

    .offer-status { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .offer-status.pending { background: #fff3cd; color: #856404; }
    .offer-status.accepted { background: #d4edda; color: #155724; }
    .offer-status.rejected { background: #f8d7da; color: #721c24; }
    
    .arrival-status { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .arrival-status.pending { background: #fff3cd; color: #856404; }
    .arrival-status.arrived { background: #d4edda; color: #155724; }

    .rejection-reason-text { font-size: 11px; color: #721c24; background: #f8d7da; padding: 2px 8px; border-radius: 4px; display: inline-block; max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; cursor: help; }
    .rejection-reason-text:hover { white-space: normal; overflow: visible; position: relative; z-index: 10; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }

    .action-buttons .btn { padding: 3px 6px; font-size: 10px; min-width: 30px; }
    .action-buttons .btn i { font-size: 11px; }
    .action-buttons .btn-step { min-width: 55px; padding: 3px 6px; font-size: 10px; }
    .action-buttons .btn-step i { font-size: 10px; }

    th:last-child { min-width: 180px !important; width: 180px; }

    .job-title-under-dept { display: block; font-size: 10px; color: #6c757d; font-weight: 400; margin-top: 2px; }
    .job-title-under-dept i { font-size: 9px; margin-left: 3px; }

    .dept-name { font-weight: 600; color: #0d2840; }

    .candidate-type-badge { display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: 10px; font-weight: 600; }
    .candidate-type-badge.new { background: #d4edda; color: #155724; }
    .candidate-type-badge.returning { background: #cce5ff; color: #004085; }

    .field-edit-returning { display: none; }
    .field-edit-new { display: block; }
    .field-add-returning { display: none; }
    .field-add-new { display: block; }

    .photo-preview { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #e2e8f0; margin: 5px 0; }
    .photo-preview-placeholder { width: 100px; height: 100px; border-radius: 50%; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #b0b8c5; font-size: 40px; border: 3px dashed #d4d9e0; margin: 5px 0; }

    .contact-info-cell { display: flex; flex-direction: column; align-items: center; gap: 5px; min-height: 50px; justify-content: center; padding: 4px 0; }

    .phone-item { display: inline-flex !important; align-items: center !important; gap: 6px !important; font-size: 12px !important; font-weight: 600 !important; color: #0d2840 !important; direction: ltr !important; background: #e8f0fe !important; padding: 3px 14px !important; border-radius: 16px !important; border: 1px solid #d4e2f7 !important; white-space: nowrap !important; min-width: 80px !important; justify-content: center !important; }
    .phone-item i { font-size: 11px !important; color: #1a5276 !important; }

    .passport-item { display: inline-flex !important; align-items: center !important; gap: 6px !important; font-size: 11px !important; font-weight: 500 !important; color: #5a6a7a !important; background: #f0f2f5 !important; padding: 3px 14px !important; border-radius: 16px !important; border: 1px solid #e2e5ea !important; white-space: nowrap !important; min-width: 80px !important; justify-content: center !important; }
    .passport-item i { font-size: 11px !important; color: #8a9aa8 !important; }

    .source-item { display: inline-flex !important; align-items: center !important; gap: 6px !important; font-size: 11px !important; font-weight: 500 !important; color: #155724 !important; background: #d4edda !important; padding: 3px 14px !important; border-radius: 16px !important; border: 1px solid #b8daff !important; white-space: nowrap !important; min-width: 80px !important; justify-content: center !important; }
    .source-item i { font-size: 11px !important; color: #155724 !important; }

    .no-contact-data { color: #b0b8c5; font-size: 12px; font-weight: 500; }

    .candidates-tabs { border-bottom: 2px solid #e2e8f0; margin-bottom: 20px; display: flex; flex-wrap: wrap; gap: 4px; background: #f8fafc; padding: 6px 10px 0; border-radius: 10px 10px 0 0; }
    .candidates-tabs .tab-item { padding: 8px 18px; border-radius: 8px 8px 0 0; font-weight: 600; font-size: 13px; color: #6c7a8a; cursor: pointer; transition: all 0.3s ease; background: transparent; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .candidates-tabs .tab-item:hover { background: #e8edf2; color: #0d2840; }
    .candidates-tabs .tab-item.active { color: #0d2840; background: white; box-shadow: 0 -2px 8px rgba(0,0,0,0.05); }
    .candidates-tabs .tab-item .tab-count { background: #e2e8f0; color: #4a5568; padding: 0 8px; border-radius: 12px; font-size: 10px; font-weight: 700; min-width: 20px; text-align: center; }
    .candidates-tabs .tab-item.active .tab-count { background: #0d2840; color: white; }

    .filter-group { background: #f8f9fa; padding: 12px; border-radius: 8px; margin-bottom: 10px; border: 1px solid #e9ecef; }
    .filter-group-title { font-size: 12px; font-weight: 700; color: #0d2840; margin-bottom: 8px; display: flex; align-items: center; gap: 6px; }
    .filter-group-title i { font-size: 14px; }

    /* ==========================================
       أنماط الطباعة - تكبير الخط وإخفاء الصفر
       ========================================== */
    @media print {
        @page { size: A4 landscape; margin: 3mm !important; }

        .screen-only { display: none !important; }

        #print-area {
            display: block !important;
            position: static !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0mm 3mm !important;
            background: white !important;
            font-family: 'Cairo', 'Tajawal', sans-serif !important;
            direction: rtl !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        #print-area * { visibility: visible !important; }

        .print-header {
            display: flex !important; align-items: center !important; justify-content: space-between !important;
            border-bottom: 2px solid #1a3a5c !important; padding-bottom: 5px !important; margin-bottom: 6px !important;
        }
        .print-logo { display: flex !important; align-items: center !important; gap: 8px !important; }
        .print-logo img { width: 40px !important; height: 40px !important; border-radius: 50% !important; border: 2px solid #1a3a5c !important; }
        .print-logo-text .company-name { font-size: 20px !important; font-weight: 900 !important; color: #0d2840 !important; }
        .print-logo-text .company-name-ar { font-size: 15px !important; font-weight: 700 !important; color: #1a5276 !important; }
        .print-logo-text .company-sub { font-size: 11px !important; color: #6c7a8a !important; }
        .print-date { font-size: 13px !important; background: #f0f4f8 !important; padding: 4px 15px !important; border-radius: 4px !important; font-weight: 600 !important; text-align: left !important; }
        
        .print-title { text-align: center !important; font-size: 24px !important; font-weight: 900 !important; color: #0d2840 !important; margin: 4px 0 6px !important; }

        .print-stats { display: flex !important; gap: 5px !important; justify-content: center !important; margin-bottom: 5px !important; flex-wrap: wrap !important; }
        
        /* إخفاء الإحصائيات التي قيمتها صفر */
        .print-stats .stat-item.zero-value { display: none !important; }

        .print-stats .stat-item { padding: 4px 6px !important; border-radius: 4px !important; text-align: center !important; font-size: 12px !important; flex: 1 !important; min-width: 60px !important; max-width: 120px !important; }
        .print-stats .stat-item .number { font-size: 20px !important; font-weight: 900 !important; display: block !important; }
        .print-stats .stat-item .label { font-size: 10px !important; display: block !important; }
        
        .print-stats .stat-item.pending { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; color: white !important; }
        .print-stats .stat-item.accepted { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important; color: white !important; }
        .print-stats .stat-item.waiting_arrival { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important; color: white !important; }
        .print-stats .stat-item.arrived { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%) !important; color: #1a3a5c !important; }
        .print-stats .stat-item.rejected { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important; color: #1a3a5c !important; }
        .print-stats .stat-item.returning { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%) !important; color: #721c24 !important; }
        .print-stats .stat-item.currency-usd { background: linear-gradient(135deg, #d4edda 0%, #28a745 100%) !important; color: white !important; }
        .print-stats .stat-item.currency-lyd { background: linear-gradient(135deg, #cce5ff 0%, #007bff 100%) !important; color: white !important; }

        .print-table { width: 100% !important; table-layout: fixed !important; border-collapse: collapse !important; font-size: 11px !important; border: 1px solid #999 !important; margin: 0 !important; }
        .print-table thead { display: table-header-group !important; }
        .print-table tr { page-break-inside: avoid !important; break-inside: avoid !important; }
        .print-table th, .print-table td { 
            padding: 3px 2px !important; border: 1px solid #999 !important; 
            text-align: center !important; vertical-align: middle !important; 
            word-wrap: break-word !important; line-height: 1.2 !important;
        }
        .print-table th { background: #0d2840 !important; color: white !important; font-weight: 700 !important; font-size: 11px !important; }
        .print-table tr:nth-child(even) { background: #f8f9fa !important; }

        .print-table .col-index { width: 3% !important; }
        .print-table .col-type { width: 5% !important; }
        .print-table .col-name { width: 10% !important; }
        .print-table .col-project { width: 8% !important; }
        .print-table .col-dept-job { width: 13% !important; }
        .print-table .col-contact { width: 13% !important; }
        .print-table .col-referred { width: 7% !important; }
        .print-table .col-salary { width: 9% !important; }
        .print-table .col-offer { width: 10% !important; }
        .print-table .col-arrival { width: 9% !important; }
        .print-table .col-step { width: 10% !important; }

        .print-badge { display: inline-block !important; padding: 2px 5px !important; border-radius: 3px !important; font-size: 9.5px !important; font-weight: 700 !important; white-space: nowrap !important; }
        .print-badge.pending { background: #fff3cd !important; color: #856404 !important; }
        .print-badge.accepted { background: #d4edda !important; color: #155724 !important; }
        .print-badge.rejected { background: #f8d7da !important; color: #721c24 !important; }
        .print-badge.arrived { background: #d4edda !important; color: #155724 !important; }
        .print-badge.waiting_arrival { background: #d1ecf1 !important; color: #0c5460 !important; }
        .print-badge.returning { background: #cce5ff !important; color: #004085 !important; }
        .print-badge.new { background: #d4edda !important; color: #155724 !important; }

        .print-dept-name { font-weight: 700 !important; color: #0d2840 !important; font-size: 11px !important; }
        .print-job-title { display: block !important; font-size: 10px !important; color: #6c757d !important; margin-top: 2px !important; }
        .print-contact-info { display: flex !important; flex-direction: column !important; align-items: center !important; gap: 2px !important; font-size: 10px !important; }
    }

    #print-area { display: none; }
</style>

<!-- ===== حاوية محتوى الشاشة فقط ===== -->
<div class="screen-only">
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="page-icon" style="background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 22px;">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <h2 class="mb-0 fw-bold" style="color: #0d2840;">إدارة المرشحين</h2>
                    <small class="text-muted">إدارة وتتبع المرشحين والموظفين</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#candidateModal" style="border-radius: 8px; font-weight: 600; padding: 8px 18px;">
                    <i class="fas fa-plus me-1"></i>مرشح جديد
                </button>
                <button class="btn btn-secondary" id="printAllBtn" style="border-radius: 8px; font-weight: 600; padding: 8px 18px;">
                    <i class="fas fa-print me-1"></i>طباعة الكل
                </button>
                <a href="{{ route('financial.index') }}" class="btn btn-success" style="border-radius: 8px; font-weight: 600; padding: 8px 18px; background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%); border: none;">
                    <i class="fas fa-coins me-1"></i><span>التسوية المالية</span>
                </a>
            </div>
        </div>
    </div>

    @include('partials.alerts')

    <!-- الإحصائيات الأساسية -->
    <div class="row g-3 mb-4">
        <div class="col-md-2"><div class="stats-card pending"><div class="label">📄 عرض الوظيفة</div><div class="number">{{ $stats['pending'] ?? 0 }}</div></div></div>
        <div class="col-md-2"><div class="stats-card accepted"><div class="label">✅ تم القبول</div><div class="number">{{ $stats['accepted'] ?? 0 }}</div></div></div>
        <div class="col-md-2"><div class="stats-card waiting_arrival"><div class="label">📅 في انتظار الوصول</div><div class="number">{{ $stats['waiting_arrival'] ?? 0 }}</div></div></div>
        <div class="col-md-2"><div class="stats-card arrived"><div class="label">🚀 تم الوصول</div><div class="number">{{ $stats['arrived'] ?? 0 }}</div></div></div>
        <div class="col-md-2"><div class="stats-card rejected"><div class="label">❌ مرفوض</div><div class="number">{{ $stats['rejected'] ?? 0 }}</div></div></div>
        <div class="col-md-2"><div class="stats-card returning"><div class="label">🔄 موظف عائد</div><div class="number">{{ $stats['returning'] ?? 0 }}</div></div></div>
    </div>

    <!-- إحصائيات العملات -->
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="stats-card" style="background: #d4edda; color: #155724;"><div class="label">🆕 مرشح جديد</div><div class="number">{{ $stats['new'] ?? 0 }}</div></div></div>
        <div class="col-md-3"><div class="stats-card" style="background: #cce5ff; color: #004085;"><div class="label">📊 الإجمالي الكلي</div><div class="number">{{ $stats['total'] ?? 0 }}</div></div></div>
        <div class="col-md-3"><div class="stats-card" style="background: #d1ecf1; color: #0c5460;"><div class="label">🇺🇸 إجمالي الدولار</div><div class="number">{{ number_format($currencyStats['usd_total'] ?? 0, 0) }}</div><small class="text-muted">{{ $currencyStats['usd_count'] ?? 0 }} مرشح</small></div></div>
        <div class="col-md-3"><div class="stats-card" style="background: #fff3cd; color: #856404;"><div class="label">🇱🇾 إجمالي الدينار</div><div class="number">{{ number_format($currencyStats['lyd_total'] ?? 0, 0) }}</div><small class="text-muted">{{ $currencyStats['lyd_count'] ?? 0 }} مرشح</small></div></div>
    </div>

    <!-- ===== الفلاتر الكاملة ===== -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('candidates.index') }}" class="row g-3">
                <input type="hidden" name="tab" value="{{ $tab ?? 'all' }}">
                
                <div class="col-12">
                    <div class="filter-group">
                        <div class="filter-group-title"><i class="fas fa-filter"></i><span>فلاتر البحث</span></div>
                        <div class="row g-2">
                            <div class="col-md-2">
                                <label class="form-label fw-bold small"><i class="fas fa-tag text-warning me-1"></i> النوع</label>
                                <select name="candidate_type" class="form-select form-select-sm">
                                    <option value="">📋 الكل</option>
                                    <option value="new" {{ request('candidate_type') == 'new' ? 'selected' : '' }}>🆕 جديد</option>
                                    <option value="returning" {{ request('candidate_type') == 'returning' ? 'selected' : '' }}>🔄 عائد</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold small"><i class="fas fa-file-signature text-success me-1"></i> حالة العرض</label>
                                <select name="offer_status" class="form-select form-select-sm">
                                    <option value="">📋 الكل</option>
                                    <option value="pending" {{ request('offer_status') == 'pending' ? 'selected' : '' }}>⏳ قيد الانتظار</option>
                                    <option value="accepted" {{ request('offer_status') == 'accepted' ? 'selected' : '' }}>✅ مقبول</option>
                                    <option value="rejected" {{ request('offer_status') == 'rejected' ? 'selected' : '' }}>❌ مرفوض</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold small"><i class="fas fa-plane-arrival text-info me-1"></i> حالة الوصول</label>
                                <select name="arrival_status" class="form-select form-select-sm">
                                    <option value="">📋 الكل</option>
                                    <option value="pending" {{ request('arrival_status') == 'pending' ? 'selected' : '' }}>⏳ في الانتظار</option>
                                    <option value="arrived" {{ request('arrival_status') == 'arrived' ? 'selected' : '' }}>✅ تم الوصول</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold small"><i class="fas fa-building text-success me-1"></i> المشروع</label>
                                <select name="project_id" class="form-select form-select-sm">
                                    <option value="">🏢 الكل</option>
                                    @foreach($projects ?? [] as $project)
                                        <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold small"><i class="fas fa-coins text-primary me-1"></i> العملة</label>
                                <select name="currency" class="form-select form-select-sm">
                                    <option value="">📋 الكل</option>
                                    <option value="USD" {{ request('currency') == 'USD' ? 'selected' : '' }}>🇺🇸 دولار</option>
                                    <option value="LYD" {{ request('currency') == 'LYD' ? 'selected' : '' }}>🇱🇾 دينار</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== فلاتر التواريخ ===== -->
                <div class="col-12">
                    <div class="filter-group">
                        <div class="filter-group-title"><i class="fas fa-calendar-alt"></i><span>فلاتر التواريخ</span></div>
                        <div class="row g-2">
                            <div class="col-md-3">
                                <label class="form-label fw-bold small"><i class="fas fa-calendar-plus text-danger me-1"></i> تاريخ الإنشاء من</label>
                                <input type="date" name="created_from" class="form-control form-control-sm" value="{{ request('created_from') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold small"><i class="fas fa-calendar-minus text-danger me-1"></i> تاريخ الإنشاء إلى</label>
                                <input type="date" name="created_to" class="form-control form-control-sm" value="{{ request('created_to') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold small"><i class="fas fa-calendar-check text-info me-1"></i> تاريخ الوصول من</label>
                                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold small"><i class="fas fa-calendar-check text-info me-1"></i> تاريخ الوصول إلى</label>
                                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 justify-content-end">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i> تطبيق الفلاتر</button>
                    <a href="{{ route('candidates.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i> إلغاء الكل</a>
                </div>
            </form>
        </div>
    </div>

    <!-- التبويبات -->
    <div class="candidates-tabs">
        <a href="{{ route('candidates.index', array_merge(request()->except('tab'), ['tab' => 'all'])) }}" class="tab-item {{ !isset($tab) || $tab == 'all' ? 'active' : '' }}">📋 الكل <span class="tab-count">{{ $stats['total'] ?? 0 }}</span></a>
        <a href="{{ route('candidates.index', array_merge(request()->except('tab'), ['tab' => 'pending'])) }}" class="tab-item {{ isset($tab) && $tab == 'pending' ? 'active' : '' }}">📄 عرض الوظيفة <span class="tab-count">{{ $stats['pending'] ?? 0 }}</span></a>
        <a href="{{ route('candidates.index', array_merge(request()->except('tab'), ['tab' => 'accepted'])) }}" class="tab-item {{ isset($tab) && $tab == 'accepted' ? 'active' : '' }}">✅ تم القبول <span class="tab-count">{{ $stats['accepted'] ?? 0 }}</span></a>
        <a href="{{ route('candidates.index', array_merge(request()->except('tab'), ['tab' => 'waiting_arrival'])) }}" class="tab-item {{ isset($tab) && $tab == 'waiting_arrival' ? 'active' : '' }}">📅 في انتظار الوصول <span class="tab-count">{{ $stats['waiting_arrival'] ?? 0 }}</span></a>
        <a href="{{ route('candidates.index', array_merge(request()->except('tab'), ['tab' => 'arrived'])) }}" class="tab-item {{ isset($tab) && $tab == 'arrived' ? 'active' : '' }}">🚀 تم الوصول <span class="tab-count">{{ $stats['arrived'] ?? 0 }}</span></a>
        <a href="{{ route('candidates.index', array_merge(request()->except('tab'), ['tab' => 'rejected'])) }}" class="tab-item {{ isset($tab) && $tab == 'rejected' ? 'active' : '' }}">❌ مرفوض <span class="tab-count">{{ $stats['rejected'] ?? 0 }}</span></a>
        <a href="{{ route('candidates.index', array_merge(request()->except('tab'), ['tab' => 'returning'])) }}" class="tab-item {{ isset($tab) && $tab == 'returning' ? 'active' : '' }}">🔄 موظف عائد <span class="tab-count">{{ $stats['returning'] ?? 0 }}</span></a>
    </div>

    <!-- الجدول الرئيسي -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 text-center align-middle" id="candidatesTable">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 3%;">#</th>
                            <th style="width: 8%;">النوع</th>
                            <th style="width: 12%;">الاسم</th>
                            <th style="width: 10%;">المشروع</th>
                            <th style="width: 12%;">القسم / الوظيفة</th>
                            <th style="width: 14%;">جهة القدوم / التواصل</th>
                            <th style="width: 8%;">عن طريق</th>
                            <th style="width: 10%;">الراتب</th>
                            <th style="width: 10%;">حالة العرض</th>
                            <th style="width: 9%;">تاريخ الوصول</th>
                            <th style="width: 9%;">المرحلة</th>
                            <th style="width: 8%;">تاريخ الإضافة</th>
                            <th style="width: 15%; min-width: 160px;">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($candidates ?? [] as $candidate)
                            @php
                                $status = $candidate->status ?? 'pending';
                                $isReturning = $candidate->candidate_type == 'returning';
                                $canMarkArrived = method_exists($candidate, 'canMarkArrived') ? $candidate->canMarkArrived() : false;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="candidate-type-badge {{ $isReturning ? 'returning' : 'new' }}">
                                        {{ $isReturning ? '🔄 عائد' : '🆕 جديد' }}
                                    </span>
                                    @if($isReturning && $candidate->old_employee_id)
                                        <br><small class="text-muted">#{{ $candidate->old_employee_id }}</small>
                                    @endif
                                </td>
                                <td><strong>{{ $candidate->name ?? '-' }}</strong></td>
                                <td>{{ $candidate->project->name ?? '-' }}</td>
                                <td>
                                    <span class="dept-name">{{ $candidate->department->name ?? '-' }}</span>
                                    @if(!empty($candidate->job_title))
                                        <span class="job-title-under-dept"><i class="fas fa-briefcase"></i> {{ $candidate->job_title }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="contact-info-cell">
                                        @if(!empty($candidate->phone))
                                            <span class="phone-item"><i class="fas fa-phone"></i><span dir="ltr">{{ $candidate->phone }}</span></span>
                                        @endif
                                        @if(!empty($candidate->passport_number))
                                            <span class="passport-item"><i class="fas fa-passport"></i>{{ $candidate->passport_number }}</span>
                                        @endif
                                        @if(!empty($candidate->source))
                                            <span class="source-item"><i class="fas fa-map-marker-alt"></i>{{ $candidate->source }}</span>
                                        @endif
                                        @if(empty($candidate->phone) && empty($candidate->passport_number) && empty($candidate->source))
                                            <span class="no-contact-data">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td><span class="badge bg-warning text-dark">{{ $candidate->referred_by ?? '-' }}</span></td>
                                <td>{{ $candidate->currency ?? 'USD' }} {{ number_format($candidate->expected_salary ?? 0, 0) }}</td>
                                <td>
                                    @if($candidate->offer_status == 'rejected' && !empty($candidate->rejection_reason))
                                        <div>
                                            <span class="offer-status rejected">❌ مرفوض</span>
                                            <br>
                                            <span class="rejection-reason-text" title="{{ $candidate->rejection_reason }}">{{ $candidate->rejection_reason }}</span>
                                        </div>
                                    @else
                                        <span class="offer-status {{ $candidate->offer_status ?? 'pending' }}">
                                            @if($candidate->offer_status == 'pending') في انتظار القبول
                                            @elseif($candidate->offer_status == 'accepted') تم القبول
                                            @elseif($candidate->offer_status == 'rejected') مرفوض
                                            @else {{ $candidate->offer_status }}
                                            @endif
                                        </span>
                                    @endif
                                    <br>
                                    <small class="text-muted">الوصول: 
                                        <span class="arrival-status {{ $candidate->arrival_status ?? 'pending' }}">
                                            {{ $candidate->arrival_status == 'arrived' ? '✅ تم الوصول' : '⏳ في الانتظار' }}
                                        </span>
                                    </small>
                                </td>
                                <td>
                                    @if(!empty($candidate->expected_arrival_date))
                                        {{ \Carbon\Carbon::parse($candidate->expected_arrival_date)->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="step-badge {{ $status }}">
                                        @if($status == 'pending') 📄 عرض الوظيفة
                                        @elseif($status == 'accepted') ✅ تم القبول
                                        @elseif($status == 'waiting_arrival') 📅 في انتظار الوصول
                                        @elseif($status == 'arrived') 🚀 تم الوصول
                                        @elseif($status == 'rejected') ❌ مرفوض
                                        @elseif($status == 'returning') 🔄 موظف عائد
                                        @else {{ $status }}
                                        @endif
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($candidate->created_at)->format('d/m/Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap justify-content-center action-buttons">
                                        <button class="btn btn-sm btn-primary btn-step edit-candidate" 
                                            data-id="{{ $candidate->id }}"
                                            data-name="{{ $candidate->name }}"
                                            data-phone="{{ $candidate->phone }}"
                                            data-passport="{{ $candidate->passport_number }}"
                                            data-project="{{ $candidate->project_id }}"
                                            data-department="{{ $candidate->department_id }}"
                                            data-job-title="{{ $candidate->job_title }}"
                                            data-salary="{{ $candidate->expected_salary }}"
                                            data-currency="{{ $candidate->currency }}"
                                            data-source="{{ $candidate->source }}"
                                            data-referred="{{ $candidate->referred_by }}"
                                            data-notes="{{ $candidate->notes }}"
                                            data-type="{{ $candidate->candidate_type }}"
                                            data-old-employee="{{ $candidate->old_employee_id }}"
                                            data-arrivaldate="{{ $candidate->expected_arrival_date }}"
                                            data-status="{{ $candidate->status }}"
                                            data-offer-status="{{ $candidate->offer_status }}"
                                            data-arrival-status="{{ $candidate->arrival_status }}"
                                            data-rejection-reason="{{ $candidate->rejection_reason }}"
                                            data-cv="{{ $candidate->cv_path }}"
                                            data-photo="{{ $candidate->photo }}"
                                            data-route="{{ route('candidates.update', $candidate->id) }}">
                                            <i class="fas fa-edit me-1"></i> تعديل
                                        </button>
                                        <a href="{{ route('candidates.offer', $candidate->id) }}" class="btn btn-sm btn-secondary btn-step" title="طباعة العرض">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        @if($status == 'waiting_arrival')
                                            @if($canMarkArrived)
                                                <form action="{{ route('candidates.markArrived', $candidate->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success btn-step" onclick="return confirm('تأكيد وصول {{ $candidate->name }}؟')">
                                                        <i class="fas fa-check-circle me-1"></i> وصول
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                        @if($candidate->offer_status == 'accepted' || $candidate->offer_status == 'waiting_arrival' || $candidate->offer_status == 'arrived')
                                            <a href="{{ route('candidates.arrivalPrint', $candidate->id) }}" class="btn btn-sm btn-info btn-step" title="طباعة إجراءات الوصول" target="_blank">
                                                <i class="fas fa-passport"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('candidates.destroy', $candidate->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-step" onclick="return confirm('حذف {{ $isReturning ? 'الموظف' : 'المرشح' }} {{ $candidate->name }}؟')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== منطقة الطباعة ===== -->
<div id="print-area">
    <div class="print-header">
        <div class="print-logo">
            <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" onerror="this.style.display='none'">
            <div class="print-logo-text">
                <div class="company-name">{{ config('app.company_name', 'High Peaks Co') }}</div>
                <div class="company-name-ar">{{ config('app.company_name_ar', 'شركة القمم العالية القابضة') }}</div>
                <div class="company-sub">للمقاولات والاستثمار العقاري</div>
            </div>
        </div>
        <div class="print-date">
            <div><strong>التاريخ:</strong> {{ date('Y/m/d') }}</div>
            <div><strong>الطباعة:</strong> {{ date('h:i A') }}</div>
        </div>
    </div>
    <div class="print-title">تقرير المرشحين</div>
    <div class="print-stats" id="printStats">
        <div class="stat-item pending"><span class="number" id="printPending">0</span><span class="label">عرض الوظيفة</span></div>
        <div class="stat-item accepted"><span class="number" id="printAccepted">0</span><span class="label">تم القبول</span></div>
        <div class="stat-item waiting_arrival"><span class="number" id="printWaitingArrival">0</span><span class="label">في انتظار الوصول</span></div>
        <div class="stat-item arrived"><span class="number" id="printArrived">0</span><span class="label">تم الوصول</span></div>
        <div class="stat-item rejected"><span class="number" id="printRejected">0</span><span class="label">مرفوض</span></div>
        <div class="stat-item returning"><span class="number" id="printReturning">0</span><span class="label">موظف عائد</span></div>
        <div class="stat-item currency-usd"><span class="number" id="printUsdTotal">0</span><span class="label">🇺🇸 إجمالي الدولار</span></div>
        <div class="stat-item currency-lyd"><span class="number" id="printLydTotal">0</span><span class="label">🇱🇾 إجمالي الدينار</span></div>
    </div>
    <table class="print-table" id="printTable">
        <thead>
            <tr>
                <th class="col-index">#</th>
                <th class="col-type">النوع</th>
                <th class="col-name">الاسم</th>
                <th class="col-project">المشروع</th>
                <th class="col-dept-job">القسم / الوظيفة</th>
                <th class="col-contact">جهة القدوم / التواصل</th>
                <th class="col-referred">عن طريق</th>
                <th class="col-salary">الراتب</th>
                <th class="col-offer">حالة العرض</th>
                <th class="col-arrival">تاريخ الوصول</th>
                <th class="col-step">المرحلة</th>
            </tr>
        </thead>
        <tbody id="printTableBody"></tbody>
    </table>
</div>

<!-- ===== مودال الإضافة ===== -->
<div class="modal fade" id="candidateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">➕ إضافة مرشح جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('candidates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">نوع التسجيل <span class="text-danger">*</span></label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="candidate_type" id="typeNew" value="new" checked onclick="toggleAddFields('new')">
                                    <label class="form-check-label" for="typeNew">🆕 مرشح جديد</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="candidate_type" id="typeReturning" value="returning" onclick="toggleAddFields('returning')">
                                    <label class="form-check-label" for="typeReturning">🔄 موظف عائد</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">الاسم <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رقم الموبايل <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control" required placeholder="مثال: 0912345678" dir="ltr">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رقم الجواز</label>
                            <input type="text" name="passport_number" class="form-control" placeholder="اختياري">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">المشروع</label>
                            <select name="project_id" class="form-select">
                                <option value="">اختر المشروع</option>
                                @foreach($projects ?? [] as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">القسم</label>
                            <select name="department_id" class="form-select">
                                <option value="">اختر القسم</option>
                                @foreach($departments ?? [] as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 field-add-returning" style="display:none;">
                            <label class="form-label">رقم الموظف القديم <span class="text-danger">*</span></label>
                            <input type="text" name="old_employee_id" class="form-control" placeholder="مثال: EMP-001">
                        </div>
                        <div class="col-md-6 field-add-returning" style="display:none;">
                            <label class="form-label">تاريخ الوصول المتوقع <span class="text-danger">*</span></label>
                            <input type="date" name="expected_arrival_date" class="form-control">
                        </div>
                        <div class="col-md-6 field-add-new">
                            <label class="form-label">المسمى الوظيفي</label>
                            <input type="text" name="job_title" class="form-control">
                        </div>
                        <div class="col-md-3 field-add-new">
                            <label class="form-label">الراتب المتوقع</label>
                            <input type="number" name="expected_salary" class="form-control" step="0.01">
                        </div>
                        <div class="col-md-3 field-add-new">
                            <label class="form-label">العملة</label>
                            <select name="currency" class="form-select">
                                <option value="USD">🇺🇸 دولار</option>
                                <option value="LYD">🇱🇾 دينار ليبي</option>
                            </select>
                        </div>
                        <div class="col-md-6 field-add-new">
                            <label class="form-label">جهة القدوم</label>
                            <input type="text" name="source" class="form-control">
                        </div>
                        <div class="col-md-6 field-add-new">
                            <label class="form-label">عن طريق / بمعرفة</label>
                            <input type="text" name="referred_by" class="form-control" placeholder="اسم الشخص الذي رشحه">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">📸 صورة الجواز</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                            <small class="text-muted">الصور المدعومة: jpeg, png, jpg, gif, webp (الحد الأقصى: 2 ميجابايت)</small>
                        </div>
                        <div class="col-md-12 field-add-new">
                            <label class="form-label">📄 السيرة الذاتية</label>
                            <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                        </div>
                        <div class="col-12">
                            <label class="form-label">ملاحظات</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">💾 حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== مودال التعديل ===== -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">✏️ تعديل بيانات المرشح</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">نوع المرشح</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="candidate_type" id="editTypeNew" value="new" onclick="toggleEditFields('new')">
                                    <label class="form-check-label" for="editTypeNew">🆕 مرشح جديد</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="candidate_type" id="editTypeReturning" value="returning" onclick="toggleEditFields('returning')">
                                    <label class="form-check-label" for="editTypeReturning">🔄 موظف عائد</label>
                                </div>
                            </div>
                            <small class="text-muted">تغيير النوع سيؤدي إلى تحديث الحقول تلقائياً</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">الاسم <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="editName" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رقم الموبايل <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" id="editPhone" class="form-control" required placeholder="مثال: 0912345678" dir="ltr">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رقم الجواز</label>
                            <input type="text" name="passport_number" id="editPassport" class="form-control" placeholder="اختياري">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">المشروع</label>
                            <select name="project_id" id="editProject" class="form-select">
                                <option value="">اختر المشروع</option>
                                @foreach($projects ?? [] as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">القسم</label>
                            <select name="department_id" id="editDepartment" class="form-select">
                                <option value="">اختر القسم</option>
                                @foreach($departments ?? [] as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 field-edit-returning" style="display:none;">
                            <label class="form-label">رقم الموظف القديم</label>
                            <input type="text" name="old_employee_id" id="editOldEmployee" class="form-control" placeholder="مثال: EMP-001">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">📅 تاريخ الوصول المتوقع</label>
                            <input type="date" name="expected_arrival_date" id="editArrivalDate" class="form-control">
                            <small class="text-muted">حدد تاريخ الوصول لتغيير المرحلة إلى "في انتظار الوصول"</small>
                        </div>
                        <div class="col-md-6 field-edit-new">
                            <label class="form-label">المسمى الوظيفي</label>
                            <input type="text" name="job_title" id="editJobTitle" class="form-control">
                        </div>
                        <div class="col-md-3 field-edit-new">
                            <label class="form-label">الراتب المتوقع</label>
                            <input type="number" name="expected_salary" id="editSalary" class="form-control" step="0.01">
                        </div>
                        <div class="col-md-3 field-edit-new">
                            <label class="form-label">العملة</label>
                            <select name="currency" id="editCurrency" class="form-select">
                                <option value="USD">🇺🇸 دولار</option>
                                <option value="LYD">🇱🇾 دينار ليبي</option>
                            </select>
                        </div>
                        <div class="col-md-6 field-edit-new">
                            <label class="form-label">جهة القدوم</label>
                            <input type="text" name="source" id="editSource" class="form-control">
                        </div>
                        <div class="col-md-6 field-edit-new">
                            <label class="form-label">عن طريق / بمعرفة</label>
                            <input type="text" name="referred_by" id="editReferred" class="form-control" placeholder="اسم الشخص الذي رشحه">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">📸 صورة الجواز</label>
                            <div id="editPhotoPreview" class="mb-2">
                                <div class="photo-preview-placeholder" id="editPhotoPlaceholder"><i class="fas fa-user"></i></div>
                                <img id="editPhotoImg" class="photo-preview" style="display:none;" alt="صورة الجواز">
                            </div>
                            <input type="file" name="photo" id="editPhotoInput" class="form-control" accept="image/*" onchange="previewEditPhoto(event)">
                            <small class="text-muted">اتركه فارغاً إذا لم ترغب في تغيير الصورة</small>
                        </div>
                        <div class="col-md-12 field-edit-new">
                            <label class="form-label">📄 السيرة الذاتية</label>
                            <div id="editCvPreview" class="mb-2"></div>
                            <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                            <small class="text-muted">اتركه فارغاً إذا لم ترغب في تغيير السيرة الذاتية</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">المرحلة (status)</label>
                            <select name="status" id="editStatus" class="form-select">
                                <option value="pending">📄 عرض الوظيفة</option>
                                <option value="accepted">✅ تم قبول العرض</option>
                                <option value="waiting_arrival">📅 في انتظار الوصول</option>
                                <option value="arrived">🚀 تم الوصول</option>
                                <option value="rejected">❌ مرفوض</option>
                                <option value="returning">🔄 موظف عائد</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">حالة العرض (offer_status)</label>
                            <select name="offer_status" id="editOfferStatus" class="form-select">
                                <option value="pending">⏳ في انتظار القبول</option>
                                <option value="accepted">✅ تم القبول</option>
                                <option value="rejected">❌ مرفوض</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">حالة الوصول (arrival_status)</label>
                            <select name="arrival_status" id="editArrivalStatus" class="form-select">
                                <option value="pending">⏳ في الانتظار</option>
                                <option value="arrived">✅ تم الوصول</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="editRejectionReasonDiv" style="display:none;">
                            <label class="form-label">سبب الرفض</label>
                            <input type="text" name="rejection_reason" id="editRejectionReason" class="form-control" placeholder="أدخل سبب الرفض">
                        </div>
                        <div class="col-12">
                            <label class="form-label">ملاحظات</label>
                            <textarea name="notes" id="editNotes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">💾 حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ===== 1. الحل الجذري لخطأ DataTables =====
    if (typeof $.fn !== 'undefined' && $.fn.DataTable) {
        if (!$.fn.DataTable.isDataTable('#candidatesTable')) {
            $('#candidatesTable').DataTable({
                "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json" },
                "pageLength": 25,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "الكل"]],
                "order": [[0, 'asc']],
                "columnDefs": [{ "orderable": false, "targets": [12] }]
            });
        }
    }

    // ===== 2. وظائف التبويبات =====
    window.toggleAddFields = function(type) {
        const newFields = document.querySelectorAll('.field-add-new');
        const returningFields = document.querySelectorAll('.field-add-returning');
        if (type === 'new') {
            newFields.forEach(el => el.style.display = 'block');
            returningFields.forEach(el => el.style.display = 'none');
            document.querySelector('#candidateModal [name="old_employee_id"]')?.removeAttribute('required');
            document.querySelector('#candidateModal [name="expected_arrival_date"]')?.removeAttribute('required');
        } else {
            newFields.forEach(el => el.style.display = 'none');
            returningFields.forEach(el => el.style.display = 'block');
            document.querySelector('#candidateModal [name="old_employee_id"]')?.setAttribute('required', 'required');
            document.querySelector('#candidateModal [name="expected_arrival_date"]')?.setAttribute('required', 'required');
        }
    };

    window.toggleEditFields = function(type) {
        const newFields = document.querySelectorAll('.field-edit-new');
        const returningFields = document.querySelectorAll('.field-edit-returning');
        if (type === 'new') {
            newFields.forEach(el => el.style.display = 'block');
            returningFields.forEach(el => el.style.display = 'none');
            document.querySelector('#editModal [name="old_employee_id"]')?.removeAttribute('required');
        } else {
            newFields.forEach(el => el.style.display = 'none');
            returningFields.forEach(el => el.style.display = 'block');
            document.querySelector('#editModal [name="old_employee_id"]')?.setAttribute('required', 'required');
        }
    };

    window.previewEditPhoto = function(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const img = document.getElementById('editPhotoImg');
            const placeholder = document.getElementById('editPhotoPlaceholder');
            img.src = reader.result;
            img.style.display = 'block';
            placeholder.style.display = 'none';
        };
        if (event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    };

    document.querySelector('#editModal [name="offer_status"]')?.addEventListener('change', function() {
        document.getElementById('editRejectionReasonDiv').style.display = this.value === 'rejected' ? 'block' : 'none';
    });

    document.querySelectorAll('.edit-candidate').forEach(btn => {
        btn.addEventListener('click', function() {
            const data = this.dataset;
            
            document.getElementById('editForm').action = data.route;
            document.getElementById('editName').value = data.name || '';
            document.getElementById('editPhone').value = data.phone || '';
            document.getElementById('editPassport').value = data.passport || '';
            document.getElementById('editProject').value = data.project || '';
            document.getElementById('editDepartment').value = data.department || '';
            document.getElementById('editNotes').value = data.notes || '';
            
            const arrivalInput = document.getElementById('editArrivalDate');
            if (data.arrivaldate && data.arrivaldate !== '') {
                let dateValue = data.arrivaldate;
                if (dateValue.includes(' ')) dateValue = dateValue.split(' ')[0];
                arrivalInput.value = dateValue;
            } else {
                arrivalInput.value = '';
            }
            
            document.getElementById('editJobTitle').value = data.jobTitle || '';
            document.getElementById('editSalary').value = data.salary || '';
            document.getElementById('editCurrency').value = data.currency || 'USD';
            document.getElementById('editSource').value = data.source || '';
            document.getElementById('editReferred').value = data.referred || '';
            
            const img = document.getElementById('editPhotoImg');
            const placeholder = document.getElementById('editPhotoPlaceholder');
            
            if (data.photo) {
                img.src = '/storage/' + data.photo;
                img.style.display = 'block';
                placeholder.style.display = 'none';
            } else {
                img.style.display = 'none';
                placeholder.style.display = 'flex';
            }
            
            const cvPreview = document.getElementById('editCvPreview');
            if (data.cv) {
                cvPreview.innerHTML = `<span class="badge bg-success"><i class="fas fa-file-pdf me-1"></i> السيرة الحالية: ${data.cv.split('/').pop()}</span>
                    <a href="/storage/${data.cv}" target="_blank" class="btn btn-sm btn-outline-primary ms-2"><i class="fas fa-eye"></i> عرض</a>`;
            } else {
                cvPreview.innerHTML = '<span class="text-muted">لا توجد سيرة ذاتية مرفوعة</span>';
            }
            
            document.getElementById('editStatus').value = data.status || 'pending';
            document.getElementById('editOfferStatus').value = data.offerStatus || 'pending';
            document.getElementById('editArrivalStatus').value = data.arrivalStatus || 'pending';
            document.getElementById('editRejectionReason').value = data.rejectionReason || '';
            document.getElementById('editRejectionReasonDiv').style.display = data.offerStatus == 'rejected' ? 'block' : 'none';
            
            const type = data.type || 'new';
            document.querySelector('#editModal input[name="candidate_type"][value="' + type + '"]').checked = true;
            document.getElementById('editOldEmployee').value = data.oldEmployee || '';
            toggleEditFields(type);
            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
    });

    // ===== 3. منطق الطباعة الآمن مع إخفاء الأصفار =====
    let isPrinting = false;

    document.getElementById('printAllBtn')?.addEventListener('click', function() {
        if (isPrinting) return;
        isPrinting = true;

        const table = $('#candidatesTable').DataTable();
        const allRows = table ? table.rows().nodes().toArray() : document.querySelectorAll('#candidatesTable tbody tr');
        
        let stats = { pending: 0, accepted: 0, waiting_arrival: 0, arrived: 0, rejected: 0, returning: 0 };
        let usdTotal = 0, lydTotal = 0;
        let printData = [];

        allRows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length < 11) return;
            
            const salaryText = cells[7]?.textContent?.trim() || 'USD 0';
            const salaryParts = salaryText.split(' ');
            const currency = salaryParts[0] || 'USD';
            const salaryVal = parseFloat(salaryParts[1]?.replace(/,/g, '') || 0);
            
            if (currency === 'USD') usdTotal += salaryVal;
            else if (currency === 'LYD') lydTotal += salaryVal;

            const statusText = cells[10]?.textContent?.trim() || '';
            if (statusText.includes('مرفوض')) stats.rejected++;
            else if (statusText.includes('تم الوصول')) stats.arrived++;
            else if (statusText.includes('في انتظار الوصول')) stats.waiting_arrival++;
            else if (statusText.includes('تم القبول')) stats.accepted++;
            else if (statusText.includes('عرض الوظيفة')) stats.pending++;
            else if (statusText.includes('موظف عائد')) stats.returning++;

            const typeText = cells[1]?.textContent?.trim() || 'جديد';
            const deptName = cells[4]?.querySelector('.dept-name')?.textContent?.trim() || '-';
            const jobTitleEl = cells[4]?.querySelector('.job-title-under-dept');
            let jobTitle = '';
            if (jobTitleEl) {
                jobTitle = jobTitleEl.textContent?.trim() || '';
                jobTitle = jobTitle.replace(/[🔄📄✅❌📅🚀🆕📊]/g, '').trim();
            }

            const contactCell = cells[5];
            let phone = '-', passport = '-', source = '-';
            if (contactCell) {
                const phoneEl = contactCell.querySelector('.phone-item span');
                const passportEl = contactCell.querySelector('.passport-item');
                const sourceEl = contactCell.querySelector('.source-item');
                if (phoneEl) phone = phoneEl.textContent.trim();
                if (passportEl) passport = passportEl.textContent.trim().replace(/[🪪]/g, '').trim();
                if (sourceEl) source = sourceEl.textContent.trim().replace(/[📍]/g, '').trim();
            }

            const offerStatusCell = cells[8];
            let offerStatus = 'في انتظار القبول';
            if (offerStatusCell) {
                const statusSpan = offerStatusCell.querySelector('.offer-status');
                if (statusSpan) offerStatus = statusSpan.textContent.trim();
                else offerStatus = offerStatusCell.textContent.trim() || 'في انتظار القبول';
            }
            offerStatus = offerStatus.replace(/[✅❌]/g, '').trim();

            printData.push({
                type: typeText.replace(/[🔄🆕]/g, '').trim() || 'جديد',
                name: cells[2]?.textContent?.trim() || '-',
                project: cells[3]?.textContent?.trim() || '-',
                dept_name: deptName,
                job_title: jobTitle,
                phone: phone,
                passport: passport,
                source: source,
                referred: cells[6]?.textContent?.trim()?.replace(/[🔄🆕📄✅❌📅🚀📊]/g, '').trim() || '-',
                salary: salaryText,
                offer_status: offerStatus,
                arrival_date: cells[9]?.textContent?.trim() || '-',
                status: statusText.replace(/[📄✅❌📅🚀🔄]/g, '').trim() || 'عرض الوظيفة'
            });
        });

        if (printData.length === 0) { 
            alert('لا توجد بيانات للطباعة'); 
            isPrinting = false; 
            return; 
        }

        // تعبئة الأرقام
        document.getElementById('printPending').textContent = stats.pending;
        document.getElementById('printAccepted').textContent = stats.accepted;
        document.getElementById('printWaitingArrival').textContent = stats.waiting_arrival;
        document.getElementById('printArrived').textContent = stats.arrived;
        document.getElementById('printRejected').textContent = stats.rejected;
        document.getElementById('printReturning').textContent = stats.returning;
        document.getElementById('printUsdTotal').textContent = usdTotal.toLocaleString();
        document.getElementById('printLydTotal').textContent = lydTotal.toLocaleString();

        // ✅ إخفاء الإحصائيات التي قيمتها صفر
        document.querySelectorAll('#printStats .stat-item').forEach(item => {
            const num = parseInt(item.querySelector('.number').textContent.replace(/,/g, '')) || 0;
            if (num === 0) {
                item.classList.add('zero-value');
            } else {
                item.classList.remove('zero-value');
            }
        });

        const tbody = document.getElementById('printTableBody');
        tbody.innerHTML = '';
        
        printData.forEach((c, i) => {
            let statusClass = 'pending', statusText = 'في انتظار القبول';
            if (c.offer_status.includes('مرفوض')) { statusClass = 'rejected'; statusText = '❌ مرفوض'; }
            else if (c.offer_status.includes('تم القبول') || c.offer_status.includes('قبول')) { statusClass = 'accepted'; statusText = '✅ تم القبول'; }
            
            let stepClass = 'pending', stepText = c.status || 'عرض الوظيفة';
            if (stepText.includes('مرفوض')) stepClass = 'rejected';
            else if (stepText.includes('تم الوصول')) stepClass = 'arrived';
            else if (stepText.includes('في انتظار الوصول')) stepClass = 'waiting_arrival';
            else if (stepText.includes('تم القبول')) stepClass = 'accepted';
            else if (stepText.includes('موظف عائد')) stepClass = 'returning';
            
            let typeClass = 'new', typeText = c.type || 'جديد';
            if (typeText.includes('عائد')) typeClass = 'returning';

            let deptJobHtml = `<span class="print-dept-name">${c.dept_name}</span>`;
            if (c.job_title && c.job_title !== '-' && c.job_title !== '') {
                deptJobHtml += `<span class="print-job-title">${c.job_title}</span>`;
            }

            let contactHtml = `<div class="print-contact-info">`;
            if (c.phone && c.phone !== '-') contactHtml += `<span>📱 ${c.phone}</span>`;
            if (c.passport && c.passport !== '-') contactHtml += `<span>🪪 ${c.passport}</span>`;
            if (c.source && c.source !== '-') contactHtml += `<span>📍 ${c.source}</span>`;
            if ((!c.phone || c.phone === '-') && (!c.passport || c.passport === '-') && (!c.source || c.source === '-')) {
                contactHtml += `<span>-</span>`;
            }
            contactHtml += `</div>`;

            tbody.innerHTML += `
                <tr>
                    <td>${i + 1}</td>
                    <td><span class="print-badge ${typeClass}">${typeText}</span></td>
                    <td><strong>${c.name}</strong></td>
                    <td>${c.project}</td>
                    <td>${deptJobHtml}</td>
                    <td>${contactHtml}</td>
                    <td>${c.referred}</td>
                    <td>${c.salary}</td>
                    <td><span class="print-badge ${statusClass}">${statusText}</span></td>
                    <td>${c.arrival_date}</td>
                    <td><span class="print-badge ${stepClass}">${stepText}</span></td>
                </tr>
            `;
        });

        setTimeout(() => {
            window.print();
            setTimeout(() => { isPrinting = false; }, 1000);
        }, 200);
    });

    window.addEventListener('afterprint', () => { isPrinting = false; });
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal.show').forEach(modal => {
            const instance = bootstrap.Modal.getInstance(modal);
            if (instance) instance.hide();
        });
    }
});
</script>

@endsection