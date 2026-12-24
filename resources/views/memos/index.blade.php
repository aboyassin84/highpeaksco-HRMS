@extends('layouts.app')
@section('title', 'إدارة المذكرات')

@section('content')
<style>
    /* ===== تنسيق رأس الصفحة ===== */
    .memos-page-header {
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
    
    .memos-page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }
    
    .memos-page-header::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 50%;
    }
    
    .memos-page-header .header-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .memos-page-header .header-icon {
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
    
    .memos-page-header .header-title {
        color: #ffffff;
        font-weight: 900;
        font-size: 26px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        margin: 0;
    }
    
    .memos-page-header .header-subtitle {
        color: rgba(255, 255, 255, 0.7);
        font-size: 14px;
        margin: 0;
    }
    
    .memos-page-header .header-subtitle i {
        color: #c9a84c;
        margin-left: 5px;
    }
    
    .memos-page-header .btn-create {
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
    
    .memos-page-header .btn-create:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-2px);
        color: #fff;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    
    .memos-page-header .btn-create i {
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
    
    .filter-card .form-control,
    .filter-card .form-select {
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        padding: 8px 12px;
        font-size: 13px;
        transition: all 0.3s;
    }
    
    .filter-card .form-control:focus,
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
        font-size: 13px;
        padding: 12px 10px;
        border-bottom: none;
        white-space: nowrap;
    }
    
    .table-card .table tbody td {
        padding: 10px;
        vertical-align: middle;
        font-size: 13px;
    }
    
    .table-card .table tbody tr:hover {
        background: #f7fafc;
    }
    
    .table-card .table tbody tr.unread-row {
        background: #f0f7ff;
        font-weight: 600;
    }
    
    .table-card .table tbody tr.unread-row:hover {
        background: #e3effa;
    }
    
    /* ===== عمود النوع - إضاءة كاملة عند وجود ملاحظات ===== */
    .table-card .table tbody tr td:first-child,
    .table-card .table tbody tr td:nth-child(2) {
        transition: all 0.3s ease;
    }
    
    .table-card .table tbody tr.has-notes-row td:first-child,
    .table-card .table tbody tr.has-notes-row td:nth-child(2) {
        background: rgba(201, 168, 76, 0.15) !important;
        border-right: 3px solid #c9a84c;
    }
    
    .table-card .table tbody tr.has-notes-row:hover td:first-child,
    .table-card .table tbody tr.has-notes-row:hover td:nth-child(2) {
        background: rgba(201, 168, 76, 0.25) !important;
    }
    
    /* ===== عمود النوع - إضاءة خفيفة ===== */
    .table-card .table tbody tr.has-notes-light td:first-child,
    .table-card .table tbody tr.has-notes-light td:nth-child(2) {
        background: rgba(201, 168, 76, 0.08) !important;
    }
    
    .table-card .badge-type {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 11px;
        white-space: nowrap;
        position: relative;
        transition: all 0.3s;
    }
    
    .table-card .badge-type i {
        margin-left: 4px;
    }
    
    /* ===== أيقونة الملاحظات في badge النوع ===== */
    .badge-type .note-icon-small {
        margin-right: 4px;
        font-size: 10px;
        display: none;
    }
    
    .badge-type .note-icon-small.active {
        display: inline-block;
        animation: pulse-gold 2s ease-in-out infinite;
    }
    
    @keyframes pulse-gold {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.1); }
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
    
    .table-card .badge-creator {
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        background: #f6e05e;
        color: #744210;
        margin-right: 5px;
    }
    
    .table-card .badge-creator i {
        margin-left: 3px;
    }
    
    /* ===== تنسيق الرقم الوظيفي ===== */
    .employee-code-badge {
        display: inline-block;
        background: #e8edf2;
        color: #1a5276;
        font-weight: 700;
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 12px;
        border: 1px solid #1a5276;
        margin-right: 4px;
        white-space: nowrap;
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
        position: relative;
    }
    
    .table-card .action-btn:hover {
        transform: scale(1.08);
    }
    
    .table-card .action-btn.btn-read {
        background: #48bb78;
        color: #fff;
    }
    
    .table-card .action-btn.btn-read:hover {
        background: #38a169;
    }
    
    .table-card .action-btn.btn-print {
        background: #718096;
        color: #fff;
    }
    
    .table-card .action-btn.btn-print:hover {
        background: #4a5568;
    }
    
    .table-card .action-btn.btn-delete {
        background: #fc8181;
        color: #fff;
    }
    
    .table-card .action-btn.btn-delete:hover {
        background: #e53e3e;
    }
    
    /* ===== زر الملاحظات المحسن ===== */
    .table-card .action-btn.btn-note {
        background: #edf2f7;
        color: #4a5568;
        position: relative;
        transition: all 0.3s;
    }
    
    .table-card .action-btn.btn-note:hover {
        background: #e2e8f0;
        transform: scale(1.08);
    }
    
    .table-card .action-btn.btn-note.has-notes {
        background: #c9a84c;
        color: #fff;
        box-shadow: 0 0 20px rgba(201, 168, 76, 0.5);
        animation: glow-pulse 2s ease-in-out infinite;
    }
    
    @keyframes glow-pulse {
        0%, 100% { box-shadow: 0 0 20px rgba(201, 168, 76, 0.4); }
        50% { box-shadow: 0 0 35px rgba(201, 168, 76, 0.7); }
    }
    
    .table-card .action-btn.btn-note.has-notes:hover {
        background: #b8942e;
        box-shadow: 0 0 40px rgba(201, 168, 76, 0.8);
    }
    
    /* ===== وميض الملاحظات المحسن ===== */
    .notes-pulse {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 16px;
        height: 16px;
        background: #e53e3e;
        border-radius: 50%;
        border: 2.5px solid #fff;
        animation: pulse-red 1.5s ease-in-out infinite;
        box-shadow: 0 0 15px rgba(229, 62, 62, 0.6);
        z-index: 2;
    }
    
    @keyframes pulse-red {
        0% {
            transform: scale(0.9);
            box-shadow: 0 0 0 0 rgba(229, 62, 62, 0.7);
        }
        70% {
            transform: scale(1.1);
            box-shadow: 0 0 0 10px rgba(229, 62, 62, 0);
        }
        100% {
            transform: scale(0.9);
            box-shadow: 0 0 0 0 rgba(229, 62, 62, 0);
        }
    }
    
    /* ===== تنسيق الملاحظات في المودال ===== */
    .note-item {
        background: #f7fafc;
        border-radius: 10px;
        padding: 12px 15px;
        margin-bottom: 10px;
        border-right: 4px solid #c9a84c;
        transition: all 0.3s;
    }
    
    .note-item:hover {
        background: #edf2f7;
    }
    
    .note-item .note-text {
        font-size: 14px;
        color: #2d3748;
        margin-bottom: 4px;
    }
    
    .note-item .note-meta {
        font-size: 11px;
        color: #a0aec0;
    }
    
    .note-item .note-meta i {
        margin-left: 4px;
    }
    
    .note-item:last-child {
        border-right-color: #1a5276;
        background: #edf2f7;
    }
    
    .notes-modal-body {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .notes-modal-body::-webkit-scrollbar {
        width: 6px;
    }
    
    .notes-modal-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .notes-modal-body::-webkit-scrollbar-thumb {
        background: #c9a84c;
        border-radius: 10px;
    }
    
    .notes-modal-body::-webkit-scrollbar-thumb:hover {
        background: #b8942e;
    }
    
    .table-card .card-footer {
        background: #f7fafc;
        padding: 12px 20px;
        border-top: 1px solid #e2e8f0;
    }
    
    .table-card .card-footer .pagination {
        margin: 0;
    }
    
    .table-card .card-footer .pagination .page-link {
        border-radius: 8px;
        margin: 0 3px;
        border: 1px solid #e2e8f0;
        color: #4a5568;
        font-weight: 600;
    }
    
    .table-card .card-footer .pagination .page-link:hover {
        background: #1a5276;
        color: #fff;
        border-color: #1a5276;
    }
    
    .table-card .card-footer .pagination .active .page-link {
        background: #0d2840;
        border-color: #0d2840;
        color: #fff;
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
    
    /* ===== نجاح الحفظ ===== */
    .save-success-flash {
        animation: flash-green 0.5s ease;
    }
    
    @keyframes flash-green {
        0% { background: #48bb78; }
        50% { background: #fff; }
        100% { background: #48bb78; }
    }

    /* ===== أزرار التنفيذ والمراجعة الموحدة ===== */
    .action-btn.btn-execute {
        background: #edf2f7;
        color: #4a5568;
        padding: 0 14px;
        width: auto;
        min-width: 80px;
        height: 32px;
        gap: 6px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid #e2e8f0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .action-btn.btn-execute .btn-label {
        font-size: 10px;
        font-weight: 700;
    }

    .action-btn.btn-execute i {
        font-size: 14px;
    }

    .action-btn.btn-execute:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #cbd5e0;
    }

    /* ✅ حالة منفذة */
    .action-btn.btn-execute.executed {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: #fff;
        border-color: #38a169;
        box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4);
        animation: pulse-green 2s ease-in-out infinite;
    }

    .action-btn.btn-execute.executed:hover {
        background: linear-gradient(135deg, #38a169, #2f855a);
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 6px 25px rgba(72, 187, 120, 0.5);
        border-color: #2f855a;
    }

    @keyframes pulse-green {
        0%, 100% { box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4); }
        50% { box-shadow: 0 4px 25px rgba(72, 187, 120, 0.7); }
    }

    .action-btn.btn-execute.executed i {
        animation: check-pop 0.5s ease;
    }

    @keyframes check-pop {
        0% { transform: scale(0.5); }
        50% { transform: scale(1.3); }
        100% { transform: scale(1); }
    }

    /* ===== زر المراجعة ===== */
    .action-btn.btn-review {
        background: #edf2f7;
        color: #4a5568;
        padding: 0 14px;
        width: auto;
        min-width: 80px;
        height: 32px;
        gap: 6px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid #e2e8f0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .action-btn.btn-review .btn-label {
        font-size: 10px;
        font-weight: 700;
    }

    .action-btn.btn-review i {
        font-size: 14px;
    }

    .action-btn.btn-review:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #cbd5e0;
    }

    /* ✅ حالة مراجعة */
    .action-btn.btn-review.reviewed {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: #fff;
        border-color: #3182ce;
        box-shadow: 0 4px 15px rgba(66, 153, 225, 0.4);
        animation: pulse-blue 2s ease-in-out infinite;
    }

    .action-btn.btn-review.reviewed:hover {
        background: linear-gradient(135deg, #3182ce, #2b6cb0);
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 6px 25px rgba(66, 153, 225, 0.5);
        border-color: #2b6cb0;
    }

    @keyframes pulse-blue {
        0%, 100% { box-shadow: 0 4px 15px rgba(66, 153, 225, 0.4); }
        50% { box-shadow: 0 4px 25px rgba(66, 153, 225, 0.7); }
    }

    .action-btn.btn-review.reviewed i {
        animation: check-pop 0.5s ease;
    }

    /* ===== حالة تعطيل الزر أثناء التحميل ===== */
    .action-btn.btn-execute:disabled,
    .action-btn.btn-review:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none !important;
    }

    /* ===== تنسيق التنفيذ والمراجعة في المودال ===== */
    .note-item.type-executed {
        border-right-color: #48bb78;
        background: #f0fff4;
    }
    
    .note-item.type-executed:hover {
        background: #e6ffed;
    }
    
    .note-item.type-review {
        border-right-color: #4299e1;
        background: #ebf8ff;
    }
    
    .note-item.type-review:hover {
        background: #e2f2ff;
    }
    
    .note-item .note-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 700;
        margin-right: 6px;
    }
    
    .note-item .note-badge.badge-executed {
        background: #48bb78;
        color: #fff;
    }
    
    .note-item .note-badge.badge-review {
        background: #4299e1;
        color: #fff;
    }

    /* ===== تنسيق حالة التنفيذ والمراجعة في الصف ===== */
    .status-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 700;
    }
    
    .status-badge.status-executed {
        background: #48bb78;
        color: #fff;
    }
    
    .status-badge.status-review {
        background: #4299e1;
        color: #fff;
    }
    
    .status-badge.status-pending {
        background: #edf2f7;
        color: #4a5568;
    }
</style>

<div class="container-fluid py-4">
    <!-- ===== رأس الصفحة ===== -->
    <div class="memos-page-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="fas fa-file-pen"></i>
            </div>
            <div>
                <h1 class="header-title">📋 إدارة المذكرات</h1>
                <p class="header-subtitle">
                    <i class="fas fa-info-circle"></i>
                    إدارة جميع المذكرات الواردة والصادرة
                </p>
            </div>
        </div>
        <a href="{{ route('memos.create') }}" class="btn-create">
            <i class="fas fa-plus"></i>
            مذكرة جديدة
        </a>
    </div>

    <!-- ===== إحصائيات ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="label">📋 الإجمالي</div>
                <div class="number">{{ $totalCount }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                <div class="label">🆕 غير مقروءة</div>
                <div class="number">{{ $unreadCount }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: #1a3a5c;">
                <div class="label" style="color: rgba(26,58,92,0.8);">✅ مقروءة</div>
                <div class="number">{{ $totalCount - $unreadCount }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); color: #2d3748;">
                <div class="label">📝 بها ملاحظات</div>
                <div class="number">{{ $memosWithNotesCount ?? 0 }}</div>
            </div>
        </div>
    </div>

    <!-- ===== فلتر ===== -->
<!-- ===== فلتر ===== -->
<div class="filter-card card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('memos.index') }}" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label">📅 الشهر</label>
                <select name="month" class="form-select form-select-sm">
                    @foreach($availableMonths as $month)
                        <option value="{{ $month }}" {{ $selectedMonth == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->isoFormat('MMMM Y') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">📌 نوع المذكرة</label>
                <select name="memo_type" class="form-select form-select-sm">
                    <option value="">📋 الكل</option>
                    @foreach($memoTypes as $type => $config)
                        <option value="{{ $type }}" {{ request('memo_type') == $type ? 'selected' : '' }}>
                            {{ $config['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">📊 الحالة</label>
                <select name="filter" class="form-select form-select-sm">
                    <option value="">📋 الكل</option>
                    <option value="unread" {{ request('filter') == 'unread' ? 'selected' : '' }}>🆕 غير مقروءة</option>
                    <option value="read" {{ request('filter') == 'read' ? 'selected' : '' }}>✅ مقروءة</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">✅ حالة التنفيذ</label>
                <select name="execution_status" class="form-select form-select-sm">
                    <option value="">📋 الكل</option>
                    <option value="executed" {{ request('execution_status') == 'executed' ? 'selected' : '' }}>✅ منفذة</option>
                    <option value="pending_execution" {{ request('execution_status') == 'pending_execution' ? 'selected' : '' }}>⏳ في انتظار التنفيذ</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">📋 حالة المراجعة</label>
                <select name="review_status" class="form-select form-select-sm">
                    <option value="">📋 الكل</option>
                    <option value="reviewed" {{ request('review_status') == 'reviewed' ? 'selected' : '' }}>📋 مراجعة</option>
                    <option value="pending_review" {{ request('review_status') == 'pending_review' ? 'selected' : '' }}>⏳ في انتظار المراجعة</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn-search w-100">
                    <i class="fas fa-search me-1"></i> بحث
                </button>
                <a href="{{ route('memos.index') }}" class="btn-reset w-100 text-center">
                    <i class="fas fa-times me-1"></i> إلغاء
                </a>
            </div>
            
            <!-- ✅ الصف الثاني للفلاتر -->
            <div class="row g-3 align-items-end mt-2 w-100">
                <div class="col-md-3">
                    <label class="form-label">🏢 المشروع</label>
                    <select name="project_id" class="form-select form-select-sm">
                        <option value="">🏢 الكل</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">📝 الملاحظات</label>
                    <select name="notes_filter" class="form-select form-select-sm">
                        <option value="">📋 الكل</option>
                        <option value="with_notes" {{ request('notes_filter') == 'with_notes' ? 'selected' : '' }}>📝 بها ملاحظات</option>
                        <option value="without_notes" {{ request('notes_filter') == 'without_notes' ? 'selected' : '' }}>📭 بدون ملاحظات</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">👤 الموظف</label>
                    <select name="employee_id" class="form-select form-select-sm">
                        <option value="">👤 الكل</option>
                        @foreach($employees ?? [] as $employee)
                            <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">🔍 بحث</label>
                    <input type="text" name="search" class="form-control form-control-sm" 
                           placeholder="بحث في العنوان..." 
                           value="{{ request('search') }}">
                </div>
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
                            <th style="width: 3%;">#</th>
                            <th style="width: 10%;">النوع</th>
                            <th style="width: 14%;">العنوان</th>
                            <th style="width: 12%;">الموظف</th>
                            <th style="width: 18%;">المشروع</th>
                            <th style="width: 12%;">الحالة</th>
                            <th style="width: 8%;">التاريخ</th>
                            <th style="width: 23%;">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($memos as $memo)
                            @php
                                $typeConfig = $memoTypes[$memo->memo_type] ?? ['icon' => 'fas fa-file', 'color' => 'secondary', 'label' => $memo->memo_type];
                                $isUnread = $memo->status === 'pending';
                                $isCreator = $memo->created_by == Auth::id();
                                $canManage = Auth::user()->can('إستلام المذكرات');
                                $creatorName = $memo->creator->name ?? 'غير معروف';
                                $hasNotes = $memo->memo_notes && count($memo->memo_notes) > 0;
                                $notesCount = $hasNotes ? count($memo->memo_notes) : 0;
                                
                                // ✅ التحقق من وجود تنفيذ ومراجعة
                                $isExecuted = false;
                                $isReviewed = false;
                                $executedBy = '';
                                $reviewedBy = '';
                                foreach ($memo->memo_notes ?? [] as $note) {
                                    if (isset($note['type'])) {
                                        if ($note['type'] === 'executed') {
                                            $isExecuted = true;
                                            $executedBy = $note['created_by'] ?? '';
                                        }
                                        if ($note['type'] === 'reviewed') {
                                            $isReviewed = true;
                                            $reviewedBy = $note['created_by'] ?? '';
                                        }
                                    }
                                }
                                
                                // ✅ الرقم الوظيفي للموظف
                                $employeeCode = '';
                                if ($memo->employee) {
                                    $empId = $memo->employee->id;
                                    $employeeCode = 'EMP-' . $empId;
                                }
                            @endphp
                            <tr class="{{ $isUnread ? 'unread-row' : '' }} {{ ($hasNotes || $isExecuted || $isReviewed) ? 'has-notes-row' : '' }}">
                                <td>
                                    @if($isExecuted && $isReviewed)
                                        <span class="badge" style="background: #48bb78; color: #fff; font-size: 9px; border-radius: 50%; width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center;" title="✅ منفذة ومراجعة">
                                            <i class="fas fa-check-double" style="font-size: 10px;"></i>
                                        </span>
                                    @elseif($isExecuted)
                                        <span class="badge" style="background: #48bb78; color: #fff; font-size: 9px; border-radius: 50%; width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center;" title="✅ منفذة">
                                            <i class="fas fa-check" style="font-size: 10px;"></i>
                                        </span>
                                    @elseif($isReviewed)
                                        <span class="badge" style="background: #4299e1; color: #fff; font-size: 9px; border-radius: 50%; width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center;" title="📋 مراجعة">
                                            <i class="fas fa-clipboard-check" style="font-size: 10px;"></i>
                                        </span>
                                    @else
                                        {{ $loop->iteration }}
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-type badge bg-{{ $typeConfig['color'] ?? 'secondary' }}">
                                        <i class="{{ $typeConfig['icon'] ?? 'fas fa-file' }}"></i>
                                        {{ $typeConfig['label'] ?? $memo->memo_type }}
                                    </span>
                                </td>
                               <td class="text-start" title="أنشأها: {{ $creatorName }}">
    <div style="line-height: 1.3; max-width: 150px;">
        <strong style="font-size: 13px; display: block; word-wrap: break-word; word-break: break-word;">
            {{ Str::limit($memo->title, 50) }}
        </strong>
        <div class="mt-1" style="display: flex; flex-wrap: wrap; gap: 2px;">
            @if($isUnread)
                <span class="badge-new" style="font-size: 9px; padding: 2px 8px;">جديد</span>
            @endif
            @if($isCreator)
                <span class="badge-creator" style="font-size: 9px; padding: 2px 8px;" title="أنشأها: {{ $creatorName }}">
                    <i class="fas fa-star"></i> 
                </span>
            @endif
            @if($hasNotes)
                <span class="badge bg-warning text-dark" style="font-size: 8px; padding: 1px 6px; border-radius: 10px;" title="📝 يوجد ملاحظات ({{ $notesCount }})">
                    <i class="fas fa-sticky-note"></i> {{ $notesCount }}
                </span>
            @endif
        </div>
    </div>
</td>
                                <td>
                                    <div>
                                        <div>
                                            <strong>{{ $memo->employee->name ?? '-' }}</strong>
                                        </div>
                                        @if($employeeCode)
                                            <span class="employee-code-badge">🆔 {{ $employeeCode }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $memo->project->name ?? '-' }}</td>
                                <td>
                                    @if($isUnread)
                                        <span class="badge-status badge bg-warning text-dark">⏳ غير مقروءة</span>
                                    @else
                                        <div>
                                            <span class="badge-status badge bg-success">✅ مقروءة</span>
                                            @if($memo->approved_by && $memo->approved_at)
                                                <br>
                                                <small class="text-muted" style="font-size: 10px;">
                                                    بواسطة: <strong>{{ $memo->approver->name ?? 'غير معروف' }}</strong>
                                                    <br>
                                                    {{ \Carbon\Carbon::parse($memo->approved_at)->format('d/m/Y h:i A') }}
                                                </small>
                                            @endif
                                        </div>
                                    @endif
                                    <br>
                                    <!-- ✅ حالة التنفيذ والمراجعة -->
                                    <div class="d-flex gap-1 justify-content-center flex-wrap">
                                        @if($isExecuted)
                                            <span class="status-badge status-executed" title="تم التنفيذ بواسطة: {{ $executedBy }}">
                                                <i class="fas fa-check-circle"></i> منفذة
                                            </span>
                                        @else
                                            <span class="status-badge status-pending">
                                                <i class="fas fa-clock"></i> انتظار تنفيذ
                                            </span>
                                        @endif
                                        
                                        @if($isReviewed)
                                            <span class="status-badge status-review" title="تمت المراجعة بواسطة: {{ $reviewedBy }}">
                                                <i class="fas fa-clipboard-check"></i> مراجعة
                                            </span>
                                        @else
                                            <span class="status-badge status-pending">
                                                <i class="fas fa-clock"></i> انتظار مراجعة
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $memo->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap justify-content-center">
                                        <!-- ✅ زر الملاحظات -->
                                        <button type="button" 
                                                class="action-btn btn-note {{ $hasNotes ? 'has-notes' : '' }}"
                                                data-memo-id="{{ $memo->id }}"
                                                data-memo-title="{{ $memo->title }}"
                                                data-get-url="{{ route('memos.get-notes', $memo->id) }}"
                                                data-update-url="{{ route('memos.update-notes', $memo->id) }}"
                                                onclick="openNotesModal(this)"
                                                title="{{ $hasNotes ? '📝 يوجد ملاحظات (' . $notesCount . ')' : '📝 إضافة ملاحظة' }}">
                                            <i class="fas fa-sticky-note"></i>
                                            @if($hasNotes)
                                                <span class="notes-pulse"></span>
                                            @endif
                                        </button>

                                        <!-- ✅ زر التنفيذ الموحد -->
                                        <button type="button" 
                                                class="action-btn btn-execute {{ $isExecuted ? 'executed' : '' }}" 
                                                data-memo-id="{{ $memo->id }}"
                                                data-execute-url="{{ route('memos.execute', $memo->id) }}"
                                                data-unexecute-url="{{ route('memos.unexecute', $memo->id) }}"
                                                onclick="toggleExecute(this)"
                                                title="{{ $isExecuted ? '✅ تم التنفيذ بواسطة: ' . $executedBy . ' (اضغط للإلغاء)' : 'تسجيل تنفيذ' }}">
                                            <i class="fas {{ $isExecuted ? 'fa-check-circle' : 'fa-circle' }}"></i>
                                            <span class="btn-label">{{ $isExecuted ? 'منفذة' : 'تنفيذ' }}</span>
                                        </button>

                                        <!-- ✅ زر المراجعة الموحد -->
                                        <button type="button" 
                                                class="action-btn btn-review {{ $isReviewed ? 'reviewed' : '' }}" 
                                                data-memo-id="{{ $memo->id }}"
                                                data-review-url="{{ route('memos.review', $memo->id) }}"
                                                data-unreview-url="{{ route('memos.unreview', $memo->id) }}"
                                                onclick="toggleReview(this)"
                                                title="{{ $isReviewed ? '📋 تمت المراجعة بواسطة: ' . $reviewedBy . ' (اضغط للإلغاء)' : 'تسجيل مراجعة' }}">
                                            <i class="fas {{ $isReviewed ? 'fa-clipboard-check' : 'fa-clipboard' }}"></i>
                                            <span class="btn-label">{{ $isReviewed ? 'مراجعة' : 'مراجعة' }}</span>
                                        </button>

                                        @if($isUnread && $canManage && !$isCreator)
                                            <form action="{{ route('memos.mark-read', $memo->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="action-btn btn-read" title="تمت القراءة">
                                                    <i class="fas fa-check-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('memos.print', $memo->id) }}" 
                                           class="action-btn btn-print" title="طباعة" target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        
                                        @if($isUnread && ($isCreator || Auth::user()->can('حذف المذكرات')))
                                            <form action="{{ route('memos.destroy', $memo->id) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="action-btn btn-delete" 
                                                        onclick="return confirm('حذف المذكرة؟')" title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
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

<!-- ===== مودال الملاحظات ===== -->
<div class="modal fade" id="notesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #0d2840, #1a5276); color: #fff;">
                <h5 class="modal-title">
                    <i class="fas fa-sticky-note me-2"></i>
                    ملاحظات المذكرة: <span id="notesModalTitle">-</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body notes-modal-body">
                <!-- عرض الملاحظات السابقة -->
                <div id="notesList" class="mb-3">
                    <p class="text-muted text-center" id="noNotesMsg">📭 لا توجد ملاحظات حتى الآن</p>
                </div>
                
                <!-- حقل إضافة ملاحظة جديدة -->
                <div class="border-top pt-3 mt-2">
                    <label class="form-label fw-bold">
                        <i class="fas fa-pen me-1" style="color: #c9a84c;"></i>
                        إضافة ملاحظة جديدة
                    </label>
                    <div class="input-group">
                        <textarea id="newNoteInput" class="form-control" rows="2" 
                                  placeholder="اكتب ملاحظتك هنا... (Shift+Enter للسطر الجديد، Enter للإرسال)"
                                  style="border-radius: 8px 0 0 8px;"></textarea>
                        <button id="saveNoteBtn" class="btn" 
                                style="background: #0d2840; color: #fff; border-radius: 0 8px 8px 0; padding: 0 20px; min-width: 80px;">
                            <i class="fas fa-save me-1"></i> حفظ
                        </button>
                    </div>
                    <input type="hidden" id="currentMemoId" value="">
                    <input type="hidden" id="updateNoteUrl" value="">
                    <div class="mt-2 text-muted" style="font-size: 11px;">
                        <i class="fas fa-info-circle"></i> اضغط Enter للإرسال، Shift+Enter للسطر الجديد
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // ===== فتح مودال الملاحظات =====
    window.openNotesModal = function(button) {
        const memoId = button.dataset.memoId;
        const memoTitle = button.dataset.memoTitle;
        const getUrl = button.dataset.getUrl;
        const updateUrl = button.dataset.updateUrl;
        
        console.log('📝 Opening notes for memo:', memoId);
        console.log('📡 GET URL:', getUrl);
        console.log('📡 UPDATE URL:', updateUrl);
        
        document.getElementById('notesModalTitle').textContent = memoTitle;
        document.getElementById('currentMemoId').value = memoId;
        document.getElementById('updateNoteUrl').value = updateUrl;
        
        fetch(getUrl, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('✅ Notes data:', data);
            const notesList = document.getElementById('notesList');
            const noNotesMsg = document.getElementById('noNotesMsg');
            
            if (data.success && data.notes && data.notes.length > 0) {
                notesList.innerHTML = data.notes.map((note, index) => {
                    let badgeHtml = '';
                    let extraClass = '';
                    if (note.type === 'executed') {
                        badgeHtml = '<span class="note-badge badge-executed">✅ تنفيذ</span>';
                        extraClass = 'type-executed';
                    } else if (note.type === 'reviewed') {
                        badgeHtml = '<span class="note-badge badge-review">📋 مراجعة</span>';
                        extraClass = 'type-review';
                    }
                    return `
                        <div class="note-item ${extraClass}">
                            <div class="note-text">
                                <span style="color: #c9a84c; font-weight: 700;">#${index + 1}</span>
                                ${badgeHtml}
                                ${escapeHtml(note.note)}
                            </div>
                            <div class="note-meta">
                                <i class="fas fa-user me-1"></i> ${escapeHtml(note.created_by || 'غير معروف')}
                                <i class="fas fa-clock ms-2 me-1"></i> ${escapeHtml(note.created_at || '')}
                            </div>
                        </div>
                    `;
                }).join('');
                if (noNotesMsg) noNotesMsg.style.display = 'none';
            } else {
                notesList.innerHTML = '<p class="text-muted text-center" id="noNotesMsg">📭 لا توجد ملاحظات حتى الآن</p>';
            }
            
            const modalBody = document.querySelector('.notes-modal-body');
            if (modalBody) {
                modalBody.scrollTop = modalBody.scrollHeight;
            }
            
            const modal = new bootstrap.Modal(document.getElementById('notesModal'));
            modal.show();
            
            setTimeout(() => {
                document.getElementById('newNoteInput').focus();
            }, 300);
        })
        .catch(error => {
            console.error('❌ Error fetching notes:', error);
            alert('❌ حدث خطأ في جلب الملاحظات: ' + error.message);
        });
    };

    // ===== حفظ ملاحظة جديدة =====
    document.getElementById('saveNoteBtn').addEventListener('click', function() {
        saveNote();
    });

    document.getElementById('newNoteInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            saveNote();
        }
    });

    function saveNote() {
        const memoId = document.getElementById('currentMemoId').value;
        const noteInput = document.getElementById('newNoteInput');
        const note = noteInput.value.trim();
        const updateUrl = document.getElementById('updateNoteUrl').value;
        
        if (!note) {
            alert('⚠️ الرجاء كتابة الملاحظة');
            noteInput.focus();
            return;
        }
        
        const btn = document.getElementById('saveNoteBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري...';
        
        fetch(updateUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ note: note })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const notesList = document.getElementById('notesList');
                const noNotesMsg = document.getElementById('noNotesMsg');
                
                if (noNotesMsg) noNotesMsg.style.display = 'none';
                
                notesList.innerHTML = data.notes.map((note, index) => {
                    let badgeHtml = '';
                    let extraClass = '';
                    if (note.type === 'executed') {
                        badgeHtml = '<span class="note-badge badge-executed">✅ تنفيذ</span>';
                        extraClass = 'type-executed';
                    } else if (note.type === 'reviewed') {
                        badgeHtml = '<span class="note-badge badge-review">📋 مراجعة</span>';
                        extraClass = 'type-review';
                    }
                    return `
                        <div class="note-item ${extraClass}">
                            <div class="note-text">
                                <span style="color: #c9a84c; font-weight: 700;">#${index + 1}</span>
                                ${badgeHtml}
                                ${escapeHtml(note.note)}
                            </div>
                            <div class="note-meta">
                                <i class="fas fa-user me-1"></i> ${escapeHtml(note.created_by || 'غير معروف')}
                                <i class="fas fa-clock ms-2 me-1"></i> ${escapeHtml(note.created_at || '')}
                            </div>
                        </div>
                    `;
                }).join('');
                
                noteInput.value = '';
                
                const modalBody = document.querySelector('.notes-modal-body');
                if (modalBody) {
                    modalBody.scrollTop = modalBody.scrollHeight;
                }
                
                // ✅ تحديث الصف بالكامل
                const row = document.querySelector(`tr:has([data-memo-id="${memoId}"])`);
                if (row) {
                    row.classList.add('has-notes-row');
                    
                    const numCell = row.querySelector('td:first-child');
                    if (numCell) {
                        const oldBadge = numCell.querySelector('.badge');
                        if (!oldBadge) {
                            numCell.innerHTML = `
                                <span class="badge bg-warning text-dark" style="font-size: 10px; border-radius: 50%; width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center; animation: pulse-gold 2s ease-in-out infinite;">
                                    <i class="fas fa-sticky-note" style="font-size: 10px;"></i>
                                </span>
                            `;
                        }
                    }
                    
                    const typeCell = row.querySelector('td:nth-child(2) .badge-type');
                    if (typeCell) {
                        typeCell.style.border = '2px solid #c9a84c';
                        if (!typeCell.querySelector('.note-icon-small')) {
                            const icon = document.createElement('span');
                            icon.className = 'note-icon-small active';
                            icon.textContent = '📝';
                            typeCell.prepend(icon);
                        }
                        const countBadge = typeCell.querySelector('.badge.bg-danger');
                        if (!countBadge) {
                            const badge = document.createElement('span');
                            badge.className = 'badge bg-danger text-white';
                            badge.style.cssText = 'font-size: 9px; padding: 1px 6px; margin-right: -4px; border-radius: 10px;';
                            badge.textContent = data.notes.length;
                            typeCell.appendChild(badge);
                        } else {
                            countBadge.textContent = data.notes.length;
                        }
                    }
                    
                    const titleCell = row.querySelector('.text-start');
                    if (titleCell) {
                        const oldBadge = titleCell.querySelector('.badge-creator:has(.fa-sticky-note)');
                        if (!oldBadge) {
                            const badge = document.createElement('span');
                            badge.className = 'badge-creator';
                            badge.style.cssText = 'background: #c9a84c; color: #fff;';
                            badge.title = `📝 يوجد ملاحظات (${data.notes.length})`;
                            badge.innerHTML = '<i class="fas fa-sticky-note"></i>';
                            titleCell.appendChild(badge);
                        }
                    }
                    
                    const empCell = row.querySelector('td:nth-child(4)');
                    if (empCell) {
                        const nameDiv = empCell.querySelector('div:first-child');
                        if (nameDiv) {
                            const miniBadge = nameDiv.querySelector('.badge.bg-warning');
                            if (!miniBadge) {
                                const badge = document.createElement('span');
                                badge.className = 'badge bg-warning text-dark';
                                badge.style.cssText = 'font-size: 8px; padding: 1px 6px; border-radius: 10px; margin-right: 3px;';
                                badge.title = `📝 يوجد ملاحظات (${data.notes.length})`;
                                badge.innerHTML = `<i class="fas fa-sticky-note"></i> ${data.notes.length}`;
                                nameDiv.prepend(badge);
                            } else {
                                miniBadge.innerHTML = `<i class="fas fa-sticky-note"></i> ${data.notes.length}`;
                            }
                        }
                    }
                }
                
                document.querySelectorAll(`[data-memo-id="${memoId}"]`).forEach(btn => {
                    btn.classList.add('has-notes');
                    btn.title = `📝 يوجد ملاحظات (${data.notes.length})`;
                    if (!btn.querySelector('.notes-pulse')) {
                        const pulse = document.createElement('span');
                        pulse.className = 'notes-pulse';
                        btn.appendChild(pulse);
                    }
                });
                
                btn.innerHTML = '<i class="fas fa-check me-1"></i> تم!';
                btn.style.background = '#38a169';
                
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('notesModal'));
                    if (modal) {
                        modal.hide();
                    }
                    btn.innerHTML = '<i class="fas fa-save me-1"></i> حفظ';
                    btn.style.background = '#0d2840';
                    btn.disabled = false;
                }, 800);
                
            } else {
                alert('❌ ' + (data.message || 'حدث خطأ'));
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save me-1"></i> حفظ';
                btn.style.background = '#0d2840';
            }
        })
        .catch(error => {
            console.error('Error saving note:', error);
            alert('❌ حدث خطأ في حفظ الملاحظة: ' + error.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-1"></i> حفظ';
            btn.style.background = '#0d2840';
        });
    }
});

// ===== تنفيذ / إلغاء التنفيذ (زر واحد) =====
function toggleExecute(button) {
    const isExecuted = button.classList.contains('executed');
    const url = isExecuted 
        ? button.dataset.unexecuteUrl
        : button.dataset.executeUrl;
    
    console.log('📡 toggleExecute URL:', url);
    console.log('📝 Memo ID:', button.dataset.memoId);
    console.log('📌 Current state:', isExecuted ? 'منفذة' : 'غير منفذة');
    
    if (!url) {
        alert('❌ الرابط غير موجود');
        return;
    }
    
    // ✅ تغيير حالة الزر مؤقتاً
    const originalHtml = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span class="btn-label">جاري...</span>';
    button.disabled = true;
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                console.error('❌ Response text:', text);
                throw new Error(`HTTP ${response.status}: ${text}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('✅ Response data:', data);
        if (data.success) {
            location.reload();
        } else {
            alert('❌ ' + data.message);
            button.innerHTML = originalHtml;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('❌ Error:', error);
        alert('❌ حدث خطأ: ' + error.message);
        button.innerHTML = originalHtml;
        button.disabled = false;
    });
}

// ===== مراجعة / إلغاء المراجعة (زر واحد) =====
function toggleReview(button) {
    const isReviewed = button.classList.contains('reviewed');
    const url = isReviewed 
        ? button.dataset.unreviewUrl
        : button.dataset.reviewUrl;
    
    console.log('📡 toggleReview URL:', url);
    console.log('📝 Memo ID:', button.dataset.memoId);
    console.log('📌 Current state:', isReviewed ? 'مراجعة' : 'غير مراجعة');
    
    if (!url) {
        alert('❌ الرابط غير موجود');
        return;
    }
    
    // ✅ تغيير حالة الزر مؤقتاً
    const originalHtml = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span class="btn-label">جاري...</span>';
    button.disabled = true;
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                console.error('❌ Response text:', text);
                throw new Error(`HTTP ${response.status}: ${text}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('✅ Response data:', data);
        if (data.success) {
            location.reload();
        } else {
            alert('❌ ' + data.message);
            button.innerHTML = originalHtml;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('❌ Error:', error);
        alert('❌ حدث خطأ: ' + error.message);
        button.innerHTML = originalHtml;
        button.disabled = false;
    });
}
</script>

@endsection