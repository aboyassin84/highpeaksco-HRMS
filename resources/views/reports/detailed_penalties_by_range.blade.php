@extends('layouts.app')

@section('title', 'تقرير الخصومات المُفصَّل')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    /* ═══════════════════════════════════════════════════════════ */
    /* الفلاتر (شاشة فقط)                                          */
    /* ═══════════════════════════════════════════════════════════ */
    .form-label {
        font-weight: 600;
        font-size: 13px;
        color: #495057;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Select2 */
    .select2-container { width: 100% !important; }
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 42px !important;
        border: 2px solid #ced4da !important;
        border-radius: 8px !important;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
        padding-right: 12px !important;
        padding-left: 30px !important;
        font-size: 14px !important;
        text-align: right;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        left: 8px !important;
        right: auto !important;
    }
    .select2-dropdown {
        border-radius: 8px !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .15) !important;
        z-index: 99999 !important;
    }

    /* ═══════════════════════════════════════════════════════════ */
    /* ورقة التقرير (شاشة)                                          */
    /* ═══════════════════════════════════════════════════════════ */
    .report-paper {
        background: #fff;
        padding: 28px 32px;
        border-radius: 6px;
        box-shadow: 0 1px 8px rgba(0,0,0,0.06);
        max-width: 1080px;
        margin: 0 auto;
        font-family: 'Segoe UI', 'Tahoma', Arial, sans-serif;
        color: #1a1a1a;
    }

    /* الترويسة */
    .report-header-table {
        width: 100%;
        border-collapse: collapse;
        border-bottom: 2.5px double #333;
        margin-bottom: 16px;
    }
    .report-header-table td {
        padding: 0 0 12px 0;
        vertical-align: middle;
        border: none;
    }
    .header-logo-cell { width: 60%; text-align: right; }
    .header-logo-wrap { display: flex; align-items: center; gap: 12px; }
    .header-logo { width: 55px; height: 55px; object-fit: contain; }
    .company-info h1 { margin: 0; font-size: 18px; font-weight: 800; color: #1a1a1a; }
    .company-info .company-en { font-size: 11px; color: #777; margin: 2px 0 0; }

    .header-ref-cell { width: 40%; text-align: left; font-size: 12px; color: #333; line-height: 1.7; }
    .header-ref-cell .ref-item { display: flex; justify-content: flex-end; gap: 6px; }
    .header-ref-cell .ref-label { color: #666; }
    .header-ref-cell .ref-value { font-weight: 700; font-family: 'Courier New', monospace; color: #1a1a1a; }

    /* عنوان التقرير */
    .report-title-block { text-align: center; padding: 8px 0 12px; margin-bottom: 14px; }
    .report-title-block h2 { margin: 0; font-size: 20px; font-weight: 800; color: #1a1a1a; text-decoration: underline; text-underline-offset: 6px; }
    .report-title-block .title-sub { font-size: 13px; color: #555; margin: 8px 0 0; }

    /* صندوق المعلومات */
    .report-info-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }
    .info-box {
        padding: 10px;
        border-radius: 6px;
        text-align: center;
        border: 1px solid transparent;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .info-box:nth-child(1) { background: #e3f2fd; color: #1565c0; border-color: #bbdefb; }
    .info-box:nth-child(2) { background: #f3e5f5; color: #6a1b9a; border-color: #e1bee7; }
    .info-box:nth-child(3) { background: #e8f5e9; color: #2e7d32; border-color: #c8e6c9; }
    .info-box:nth-child(4) { background: #fff3e0; color: #ef6c00; border-color: #ffe0b2; }
    .info-box:nth-child(5) { background: #ffebee; color: #c62828; border-color: #ffcdd2; }
    .info-box .info-label { font-size: 11px; opacity: 0.8; display: block; margin-bottom: 4px; font-weight: 600; }
    .info-box .info-value { font-weight: 800; font-family: 'Courier New', monospace; font-size: 14px; }

    /* الجدول */
    .report-table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 16px; table-layout: fixed; }
    .report-table th { background: #333; color: #fff; padding: 10px 6px; text-align: center; border: 1px solid #333; }
    .report-table td { padding: 9px 8px; border: 1px solid #bbb; text-align: center; vertical-align: middle; word-wrap: break-word; }
    .emp-row td { background: #ececec !important; color: #1a1a1a !important; text-align: center !important; padding: 10px 12px !important; font-size: 14px; font-weight: 700; border-top: 1.5px solid #333 !important; border-bottom: 1.5px solid #333 !important; }
    .data-row:nth-child(even) td { background: #f9f9f9; }
    .grand-total-row td { background: #1a1a1a !important; color: #fff !important; padding: 12px !important; border: 1px solid #000 !important; font-size: 14px; }
    .type-label { display: inline; font-size: 13px; font-weight: 600; color: #1a1a1a; background: none; border: none; padding: 0; }

    /* التوقيعات */
    .signatures-block { margin-top: 30px; padding-top: 15px; border-top: 2px double #333; }
    .signatures-title { text-align: center; font-size: 14px; font-weight: 800; margin-bottom: 15px; text-decoration: underline; }
    .signatures-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 10px; }
    .signature-block { text-align: center; font-size: 13px; }
    .signature-block .sig-role { font-weight: 700; margin-bottom: 8px; }
    .signature-block .sig-name { font-size: 12px; color: #555; margin-bottom: 30px; font-style: italic; min-height: 16px; }
    .signature-block .sig-line { border-top: 1px solid #333; padding-top: 4px; font-size: 11px; color: #666; }

    .print-footer { display: none; }


    /* ═══════════════════════════════════════════════════════════ */
    /* 🖨️ الطباعة                                                   */
    /* (يتم نقل .report-paper إلى body بالـ JS قبل الطباعة)        */
    /* ═══════════════════════════════════════════════════════════ */
    @media print {

        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        html, body {
            margin: 0 !important;
            padding: 0 !important;
            width: auto !important;
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
            background: #fff !important;
            color: #000 !important;
            font-size: 10pt !important;
            font-family: 'Tahoma', 'Arial', sans-serif !important;
            direction: rtl !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* إخفاء كل شيء ما عدا ورقة التقرير */
        body.printing-report > *:not(.report-paper) {
            display: none !important;
        }

        .no-print, .btn, .select2-container {
            display: none !important;
        }

        .report-paper {
            display: block !important;
            position: static !important;
            width: 190mm !important;
            max-width: 190mm !important;
            margin: 0 auto !important;
            padding: 0 !important;
            background: #fff !important;
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
            transform: none !important;
        }

        /* ───────── الترويسة ───────── */
        .report-header-table {
            display: table !important;
            width: 100% !important;
            border-collapse: collapse !important;
            border-bottom: 2pt double #000 !important;
            margin-bottom: 10pt !important;
            page-break-inside: avoid !important;
        }
        .report-header-table td {
            border: none !important;
            padding: 0 0 6pt 0 !important;
            vertical-align: middle !important;
        }
        .header-logo-cell { width: 60% !important; text-align: right !important; }
        .header-logo-wrap { display: block !important; text-align: right !important; }
        .header-logo {
            display: inline-block !important;
            width: 45pt !important;
            height: 45pt !important;
            margin-left: 12pt !important;
            vertical-align: middle !important;
        }
        .company-info { display: inline-block !important; vertical-align: middle !important; text-align: right !important; }
        .company-info h1 { font-size: 16pt !important; margin: 0 !important; line-height: 1.2 !important; }
        .company-info .company-en { font-size: 9pt !important; margin: 2pt 0 0 !important; }

        .header-ref-cell { width: 40% !important; text-align: left !important; font-size: 9.5pt !important; line-height: 1.5 !important; }
        .header-ref-cell .ref-item { display: block !important; text-align: left !important; margin-bottom: 2pt !important; }
        .header-ref-cell .ref-label,
        .header-ref-cell .ref-value { display: inline !important; }
        .header-ref-cell .ref-value { margin-right: 4pt !important; }

        /* ───────── العنوان وصندوق المعلومات ───────── */
        .report-title-block {
            text-align: center !important;
            padding: 0 0 10pt 0 !important;
            margin-bottom: 12pt !important;
            page-break-inside: avoid !important;
        }
        .report-title-block h2 { font-size: 16pt !important; margin: 0 !important; }
        .report-title-block .title-sub { font-size: 11pt !important; margin-top: 4pt !important; }

        .report-info-grid {
            display: table !important;
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 4pt !important;
            margin-bottom: 12pt !important;
            page-break-inside: avoid !important;
        }
        .info-box {
            display: table-cell !important;
            border: 1pt solid #ccc !important;
            padding: 6pt !important;
            text-align: center !important;
            vertical-align: middle !important;
            border-radius: 4pt !important;
            width: 20% !important;
            box-shadow: none !important;
        }
        .info-box:nth-child(1) { background: #e3f2fd !important; color: #1565c0 !important; border-color: #90caf9 !important; }
        .info-box:nth-child(2) { background: #f3e5f5 !important; color: #6a1b9a !important; border-color: #ce93d8 !important; }
        .info-box:nth-child(3) { background: #e8f5e9 !important; color: #2e7d32 !important; border-color: #a5d6a7 !important; }
        .info-box:nth-child(4) { background: #fff3e0 !important; color: #ef6c00 !important; border-color: #ffcc80 !important; }
        .info-box:nth-child(5) { background: #ffebee !important; color: #c62828 !important; border-color: #ef9a9a !important; }
        .info-box .info-label { font-size: 8pt !important; margin-bottom: 2pt !important; font-weight: bold !important; display: block !important; }
        .info-box .info-value { font-size: 11pt !important; font-weight: 900 !important; }

        /* ───────── الجدول ───────── */
        .report-table {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: collapse !important;
            font-size: 9.5pt !important;
            table-layout: fixed !important;
        }
        .report-table thead { display: table-header-group !important; }
        .report-table th {
            background: #000 !important;
            color: #fff !important;
            padding: 7pt 4pt !important;
            font-size: 10pt !important;
            border: 0.5pt solid #000 !important;
        }
        .report-table td {
            padding: 6pt 4pt !important;
            font-size: 9.5pt !important;
            border: 0.5pt solid #777 !important;
            text-align: center !important;
            vertical-align: middle !important;
        }

        .emp-row { page-break-inside: avoid !important; page-break-after: avoid !important; }
        .emp-row td {
            background: #e5e5e5 !important;
            padding: 7pt !important;
            font-size: 10.5pt !important;
            border-top: 1pt solid #000 !important;
            border-bottom: 1pt solid #000 !important;
            text-align: center !important;
        }
        .emp-row .emp-name { font-size: 11pt !important; font-weight: 900 !important; }
        .emp-row .emp-meta { font-size: 9pt !important; color: #333 !important; font-weight: normal !important; }

        .data-row { page-break-inside: avoid !important; }
        .data-row td { font-size: 9.5pt !important; }

        .grand-total-row td {
            background: #000 !important;
            color: #fff !important;
            padding: 8pt !important;
            font-size: 10.5pt !important;
            border: 1pt solid #000 !important;
        }

        .type-label { border: none !important; background: transparent !important; padding: 0 !important; font-size: 9.5pt !important; }

        /* ───────── التوقيعات والتذييل ───────── */
        .signatures-block { margin-top: 25pt !important; padding-top: 12pt !important; page-break-inside: avoid !important; }
        .signatures-title { font-size: 11pt !important; margin-bottom: 15pt !important; }
        .signatures-row { display: table !important; width: 100% !important; }
        .signature-block { display: table-cell !important; width: 33.33% !important; text-align: center !important; }
        .signature-block .sig-role { font-size: 10pt !important; margin-bottom: 5pt !important; }
        .signature-block .sig-name { font-size: 9pt !important; margin-bottom: 30pt !important; }
        .signature-block .sig-line { font-size: 8pt !important; margin: 0 10pt !important; }

        .print-footer {
            display: block !important;
            position: fixed !important;
            bottom: 0 !important;
            left: 0 !important;
            right: 0 !important;
            font-size: 8pt !important;
            color: #666 !important;
            text-align: center !important;
            border-top: 0.5pt solid #ccc !important;
            padding-top: 3pt !important;
            background: #fff !important;
        }
        .print-footer span { display: inline-block; margin: 0 20pt; }
        .print-footer .page-num::after { content: counter(page); }
    }
</style>

<div class="container-fluid py-4">

    {{-- ═══════ هيدر الشاشة (لا يظهر في الطباعة) ═══════ --}}
    <div class="card shadow-sm border-0 mb-4 no-print" style="background: linear-gradient(135deg, #1a237e 0%, #283593 50%, #3949ab 100%);">
        <div class="card-body py-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:48px; height:48px; border-radius:10px; background:rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center; font-size:22px;">
                        📊
                    </div>
                    <div>
                        <h4 class="mb-0 text-white fw-bold" style="font-size:20px;">تقرير الخصومات المتقدم</h4>
                        <small class="text-white-50" style="font-size:12px;">عرض وتحليل شامل للخصومات حسب المشروع، القسم، والموظف</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 text-white-50" style="font-size:12px;">
                    <span>📅 {{ now()->format('d/m/Y') }}</span>
                    <span>•</span>
                    <span>🕐 {{ now()->format('H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
    {{-- ═══════ الفلاتر (شاشة فقط) ═══════ --}}
    <div class="card shadow-sm border-0 mb-4 no-print">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">🔍 فلاتر التقرير</h5>
        </div>
        <div class="card-body">
            <form id="filterForm" method="GET" action="{{ route('reports.detailed_penalties_by_range') }}">
                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="projectId">🏢 المشروع</label>
                        <select name="project_id" id="projectId" class="form-select s2-single">
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="departmentId">🏗️ القسم</label>
                        <select name="department_id" id="departmentId" class="form-select s2-single">
                            <option value="all">كل الأقسام</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ $selectedDepartmentId == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="employeeId">👤 الموظف</label>
                        <select name="employee_id" id="employeeId" class="form-select s2-single">
                            <option value="">كل الموظفين</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ $selectedEmployeeId == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->name }} | {{ $emp->job_number ?? 'EMP-'.$emp->id }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="currency">💰 العملة</label>
                        <select name="currency" id="currency" class="form-select">
                            <option value="all" {{ $selectedCurrency == 'all' ? 'selected' : '' }}>جميع العملات</option>
                            <option value="LYD" {{ $selectedCurrency == 'LYD' ? 'selected' : '' }}>🇱🇾 دينار ليبي</option>
                            <option value="USD" {{ $selectedCurrency == 'USD' ? 'selected' : '' }}>🇺🇸 دولار أمريكي</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">📅 من تاريخ</label>
                        <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}" max="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">📅 إلى تاريخ</label>
                        <input type="date" name="to_date" class="form-control" value="{{ $toDate }}" max="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">📊 نوع العرض</label>
                        <select name="view_mode" class="form-select">
                            <option value="summary" {{ $viewMode == 'summary' ? 'selected' : '' }}>📊 مُجمَّع</option>
                            <option value="detailed" {{ $viewMode == 'detailed' ? 'selected' : '' }}>📋 تفصيلي</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1" style="height:44px;">🔍 عرض</button>
                        <a href="{{ route('reports.detailed_penalties_by_range') }}" class="btn btn-outline-secondary" style="height:44px; line-height:30px;" title="إعادة تعيين">🔄</a>
                        <button type="button" class="btn btn-warning" style="height:44px; line-height:30px;" onclick="window.print()" title="طباعة">🖨️</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════ --}}
    {{-- ورقة التقرير الرسمية                                    --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    <div class="report-paper">

        {{-- ═══════ الترويسة ═══════ --}}
        <table class="report-header-table">
            <tr>
                <td class="header-logo-cell">
                    <div class="header-logo-wrap">
                        <img src="{{ asset('img/logoo.jpg') }}" alt="الشعار" class="header-logo" onerror="this.style.display='none'">
                        <div class="company-info">
                            <h1>{{ config('app.company_name', 'الشركة') }}</h1>
                        </div>
                    </div>
                </td>
                <td class="header-ref-cell">
                    <div class="ref-item"><span class="ref-label">رقم التقرير:</span><span class="ref-value">PEN-{{ now()->format('Ymd-His') }}</span></div>
                    <div class="ref-item"><span class="ref-label">تاريخ الإصدار:</span><span class="ref-value">{{ now()->format('d/m/Y') }}</span></div>
                    <div class="ref-item"><span class="ref-label">الوقت:</span><span class="ref-value">{{ now()->format('H:i') }}</span></div>
                </td>
            </tr>
        </table>

        {{-- ═══════ عنوان التقرير ═══════ --}}
        <div class="report-title-block">
            <h2>تقرير الخصومات {{ $viewMode == 'detailed' ? 'التفصيلي' : 'المُجمَّع' }}</h2>
            <p class="title-sub">
                @php $selectedProject = $projects->firstWhere('id', $selectedProjectId); @endphp
                @if($selectedProject) المشروع: {{ $selectedProject->name }} @endif
                @if($selectedDepartmentId !== 'all') — قسم محدد @endif
                @if($selectedEmployeeId) — موظف محدد @endif
            </p>
        </div>

        {{-- ═══════ صندوق المعلومات (ملون) ═══════ --}}
        <div class="report-info-grid">
            <div class="info-box">
                <span class="info-label">المشروع</span>
                <span class="info-value">{{ $selectedProject->name ?? '—' }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">من تاريخ</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($fromDate)->format('d/m/Y') }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">إلى تاريخ</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($toDate)->format('d/m/Y') }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">عدد الموظفين</span>
                <span class="info-value">{{ count($reportData) }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">عدد السجلات</span>
                <span class="info-value">{{ $statistics['total_count'] }}</span>
            </div>
        </div>

        {{-- ═══════ الجدول ═══════ --}}
        @if(count($reportData) > 0)
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width: 5%;">م</th>
                        @if($viewMode == 'detailed')
                            <th style="width: 13%;">التاريخ</th>
                        @endif
                        <th style="width: 25%;">نوع الخصم</th>
                        <th style="width: 7%;">العدد</th>
                        <th style="width: 18%;">المبلغ</th>
                        <th style="width: {{ $viewMode == 'detailed' ? '32%' : '45%' }};">ملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData as $empId => $data)
                        @php
                            $emp    = $data['employee'];
                            $curSym = $emp['currency'] == 'LYD' ? 'د.ل' : '$';
                            $cols   = $viewMode == 'detailed' ? 6 : 5;
                        @endphp

                        <tr class="emp-row">
                            <td colspan="{{ $cols }}">
                                <span class="emp-name">{{ $emp['name'] }}</span>
                                @if(!empty($emp['job_number'])) <span class="emp-meta">({{ $emp['job_number'] }})</span> @endif
                                <span class="emp-meta">— {{ $emp['department'] }}</span>
                            </td>
                        </tr>

                        @if($viewMode == 'summary')
                            @php $rowNo = 1; @endphp
                            @foreach($data['types'] as $type)
                                <tr class="data-row">
                                    <td>{{ $rowNo++ }}</td>
                                    <td style="text-align: right;"><span class="type-label">{{ $type['name'] }}</span></td>
                                    <td>{{ $type['count'] }}</td>
                                    <td style="font-family: 'Courier New', monospace; font-weight: 700;">{{ number_format($type['total'], 2) }} {{ $curSym }}</td>
                                    <td style="text-align: right; color: #555;">—</td>
                                </tr>
                            @endforeach
                        @else
                            @php $rowNo = 1; @endphp
                            @foreach($data['records'] as $record)
                                <tr class="data-row">
                                    <td>{{ $rowNo++ }}</td>
                                    <td style="font-family: 'Courier New', monospace; font-size: 10px;">{{ $record['date_formatted'] }}</td>
                                    <td style="text-align: right;"><span class="type-label">{{ $record['type'] }}</span></td>
                                    <td>1</td>
                                    <td style="font-family: 'Courier New', monospace; font-weight: 700;">{{ number_format($record['amount'], 2) }} {{ $curSym }}</td>
                                    <td style="text-align: right; color: #555; font-size: 10px;">{{ \Illuminate\Support\Str::limit($record['notes'], 40) }}</td>
                                </tr>
                            @endforeach
                        @endif
                    @endforeach

                    {{-- الإجمالي العام --}}
                    <tr class="grand-total-row">
                        <td colspan="{{ $viewMode == 'detailed' ? 4 : 3 }}" style="text-align: right;">الإجمالي العام للفترة</td>
                        <td style="font-family: 'Courier New', monospace;">
                            {{ number_format($statistics['by_currency']['LYD'], 2) }} د.ل
                            @if($statistics['by_currency']['USD'] > 0)
                                <br><small style="font-size: 7.5pt;">${{ number_format($statistics['by_currency']['USD'], 2) }}</small>
                            @endif
                        </td>
                        <td>{{ $statistics['total_count'] }} سجل</td>
                    </tr>
                </tbody>
            </table>
        @else
            <div style="text-align: center; padding: 40px 20px; border: 1px solid #bbb;">
                <p style="font-size: 13px; color: #666; margin: 0;">لا توجد خصومات في الفترة المحددة</p>
            </div>
        @endif

        {{-- ═══════ التوقيعات ═══════ --}}
        @if(count($reportData) > 0)
        <div class="signatures-block">
            <div class="signatures-title">التوقيعات والاعتماد</div>
            <div class="signatures-row">
                @if($selectedEmployeeId && isset($reportData[$selectedEmployeeId]))
                    @php $selectedEmployee = $reportData[$selectedEmployeeId]['employee']; @endphp
                    <div class="signature-block">
                        <div class="sig-role">الموظف</div>
                        <div class="sig-name">{{ $selectedEmployee['name'] }}</div>
                        <div class="sig-line">التوقيع</div>
                    </div>
                    <div class="signature-block">
                        <div class="sig-role">مدير الشؤون الإدارية</div>
                        <div class="sig-name">&nbsp;</div>
                        <div class="sig-line">التوقيع</div>
                    </div>
                    <div class="signature-block">
                        <div class="sig-role">المدير التنفيذي</div>
                        <div class="sig-name">&nbsp;</div>
                        <div class="sig-line">التوقيع</div>
                    </div>
                @else
                    <div class="signature-block">
                        <div class="sig-role">مدير إدارة الشؤون الإدارية</div>
                        <div class="sig-name">&nbsp;</div>
                        <div class="sig-line">التوقيع</div>
                    </div>
                    <div class="signature-block">
                        <div class="sig-role">مدير المشروع</div>
                        <div class="sig-name">&nbsp;</div>
                        <div class="sig-line">التوقيع</div>
                    </div>
                    <div class="signature-block">
                        <div class="sig-role">المدير التنفيذي</div>
                        <div class="sig-name">&nbsp;</div>
                        <div class="sig-line">التوقيع</div>
                    </div>
                @endif
            </div>
        </div>
        @endif

       
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════ --}}
{{-- السكربت: Select2 + نقل ورقة التقرير أثناء الطباعة               --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
<script>
(function () {
    'use strict';

    var JQUERY_URL  = 'https://code.jquery.com/jquery-3.6.0.min.js';
    var SELECT2_URL = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';

    /* ═══════════ Select2 ═══════════ */

    function loadScript(src, onload, onerror) {
        var s = document.createElement('script');
        s.src = src;
        s.onload = onload;
        s.onerror = onerror || function () { console.error('❌ فشل تحميل: ' + src); };
        document.head.appendChild(s);
    }

    function bindAutoSubmit($) {
        var form = document.getElementById('filterForm');

        $('#projectId').off('change.report').on('change.report', function () {
            $('#departmentId').val('all');
            $('#employeeId').val('');
            form.submit();
        });

        $('#departmentId').off('change.report').on('change.report', function () {
            $('#employeeId').val('');
            form.submit();
        });
    }

    function initSelect2($) {
        var $targets = $('select.s2-single');
        if (!$targets.length) return;

        $targets.each(function () {
            if ($(this).hasClass('select2-hidden-accessible')) {
                try { $(this).select2('destroy'); } catch (e) {}
            }
        });

        $targets.select2({
            theme: 'bootstrap-5',
            width: '100%',
            dir: 'rtl',
            allowClear: false,
            placeholder: 'اختر...',
            language: {
                noResults: function () { return 'لا توجد نتائج'; },
                searching: function () { return 'جاري البحث...'; }
            }
        });

        bindAutoSubmit($);
        console.log('✅ تمت تهيئة Select2 بنجاح');
    }

    function ensureSelect2() {
        var $ = window.jQuery;

        if (typeof $.fn.select2 === 'function') {
            initSelect2($);
            return;
        }

        loadScript(SELECT2_URL, function () {
            if (window.jQuery && typeof window.jQuery.fn.select2 === 'function') {
                initSelect2(window.jQuery);
            } else {
                console.error('❌ Select2 تحمّل لكنه لم يُسجَّل على jQuery');
            }
        });
    }

    function boot() {
        if (window.jQuery) {
            ensureSelect2();
        } else {
            loadScript(JQUERY_URL, ensureSelect2);
        }
    }

    if (document.readyState === 'complete') {
        boot();
    } else {
        window.addEventListener('load', boot);
    }

    /* ═══════════ الطباعة: نقل ورقة التقرير إلى body ═══════════ */

    var paperHome = { parent: null, next: null };

    window.addEventListener('beforeprint', function () {
        var paper = document.querySelector('.report-paper');
        if (!paper || document.body.classList.contains('printing-report')) return;

        paperHome.parent = paper.parentNode;
        paperHome.next   = paper.nextSibling;

        document.body.appendChild(paper);
        document.body.classList.add('printing-report');
    });

    window.addEventListener('afterprint', function () {
        var paper = document.querySelector('.report-paper');
        if (!paper || !paperHome.parent) return;

        paperHome.parent.insertBefore(paper, paperHome.next);
        document.body.classList.remove('printing-report');
        paperHome.parent = null;
        paperHome.next = null;
    });
})();
</script>

@endsection