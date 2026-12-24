@extends('layouts.app')

@section('title', 'تقرير الوظائف')

@section('content')
    <div class="job-manpower-page">
        <div class="page-hero d-print-none">
            <div>
                <h4 class="mb-1">تقرير الوظائف والقوى العاملة</h4>
                <p class="mb-0 text-muted">عرض عدد الموظفين النشطين حسب المسمى الوظيفي</p>
            </div>
            @if ($hasFilter)
                <button type="button" class="btn btn-print" onclick="window.print()">
                    طباعة التقرير
                </button>
            @endif
        </div>

        <form method="GET" action="{{ route('reports.job-title-manpower') }}" id="manpowerFilterForm" class="d-print-none">
            <input type="hidden" name="show" value="1">
            <div class="row g-3 mb-3">
                <div class="col-lg-6">
                    <div class="filter-box">
                        <div class="filter-box-title">المشروع</div>
                        <select name="project_ids[]" id="projectSelect" class="form-select" multiple>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected(in_array($project->id, $selectedProjectIds, true))>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-soft flex-fill" id="selectAllProjects">كل المشاريع</button>
                            <button type="button" class="btn btn-ghost flex-fill" id="clearProjects">مسح</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="filter-box">
                        <div class="filter-box-title">القسم</div>
                        <select name="department_ids[]" id="departmentSelect" class="form-select" multiple>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected(in_array($department->id, $selectedDepartmentIds, true))>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-soft flex-fill" id="selectAllDepartments">كل الأقسام</button>
                            <button type="button" class="btn btn-ghost flex-fill" id="clearDepartments">مسح</button>
                        </div>
                        <div class="hint">إذا لم تختر قسماً تُعرض كل الأقسام داخل المشاريع المحددة.</div>
                    </div>
                </div>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-main">عرض التقرير</button>
            </div>
        </form>

        @if (!$hasFilter)
            <div class="empty-state d-print-none">
                اختر مشروعاً أو كل المشاريع، ثم قسماً أو كل الأقسام، ثم اضغط عرض التقرير.
            </div>
        @else
            <div class="print-sheet">
                <header class="print-header">
                    <div class="logo-wrap">
                        <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" class="print-logo">
                    </div>
                    <div class="print-header-text">
                        <div class="company-ar">{{ config('app.company_name') }}</div>
                        <div class="company-en">{{ config('app.company_name_en') }}</div>
                        <div class="report-title">تقرير الوظائف — الموظفون النشطون</div>
                    </div>
                    <div class="print-meta">
                        <div class="meta-label">تاريخ التقرير</div>
                        <div class="meta-value">{{ now()->format('Y-m-d') }}</div>
                    </div>
                </header>

                <div class="scope-bar">
                    <div>
                        <span class="scope-label">المشاريع</span>
                        <span>{{ $selectedProjects->pluck('name')->join('، ') }}</span>
                    </div>
                    <div>
                        <span class="scope-label">الأقسام</span>
                        <span>
                            @if ($allDepartmentsSelected)
                                كل الأقسام
                            @else
                                {{ $selectedDepartments->pluck('name')->join('، ') }}
                            @endif
                        </span>
                    </div>
                </div>

                <div class="summary-grid">
                    <div class="summary-card">
                        <div class="summary-label">عدد الوظائف</div>
                        <div class="summary-value">{{ number_format($rows->count()) }}</div>
                    </div>
                    <div class="summary-card accent">
                        <div class="summary-label">الموظفون النشطون</div>
                        <div class="summary-value">{{ number_format($totalActive) }}</div>
                    </div>
                </div>

                <table class="manpower-table">
                    <thead>
                        <tr>
                            <th class="col-num">#</th>
                            <th>الوظيفة</th>
                            <th class="col-count">عدد الموظفين النشطين</th>
                            <th class="col-pct">النسبة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            <tr>
                                <td class="col-num">{{ $index + 1 }}</td>
                                <td class="col-name">{{ $row['name'] }}</td>
                                <td class="col-count">{{ number_format($row['count']) }}</td>
                                <td class="col-pct">
                                    {{ $totalActive > 0 ? number_format(($row['count'] / $totalActive) * 100, 1) : '0.0' }}%
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-row">لا توجد وظائف للعرض حسب الاختيار الحالي.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($rows->isNotEmpty())
                        <tfoot>
                            <tr>
                                <th></th>
                                <th class="col-name">الإجمالي</th>
                                <th class="col-count">{{ number_format($totalActive) }}</th>
                                <th class="col-pct">100%</th>
                            </tr>
                        </tfoot>
                    @endif
                </table>

                <footer class="print-footer">
                    {{ config('app.company_name') }} — تقرير الوظائف — {{ now()->format('Y-m-d H:i') }}
                </footer>
            </div>
        @endif
    </div>

    <style>
        .job-manpower-page {
            font-family: 'Cairo', sans-serif;
            color: #1f2937;
        }

        .page-hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
            padding: 16px 18px;
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            color: #fff;
            border-radius: 14px;
        }

        .page-hero h4 {
            font-weight: 800;
        }

        .page-hero .text-muted {
            color: #cbd5e1 !important;
        }

        .btn-print,
        .btn-main,
        .btn-soft,
        .btn-ghost {
            border-radius: 8px;
            font-weight: 700;
        }

        .btn-print {
            background: #fbbf24;
            border: 0;
            color: #111827;
            padding: 8px 16px;
        }

        .btn-main {
            background: #0f172a;
            border: 0;
            color: #fff;
            padding: 8px 22px;
        }

        .btn-soft {
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            color: #1e3a8a;
        }

        .btn-ghost {
            background: #fff;
            border: 1px solid #e5e7eb;
            color: #4b5563;
        }

        .filter-box {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 16px;
            background: #fff;
            height: 100%;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .filter-box-title {
            font-weight: 800;
            margin-bottom: 10px;
            color: #0f172a;
        }

        .hint {
            margin-top: 8px;
            font-size: 12px;
            color: #6b7280;
        }

        .filter-actions {
            margin-bottom: 18px;
        }

        .empty-state {
            text-align: center;
            padding: 48px 16px;
            color: #6b7280;
            background: #f8fafc;
            border-radius: 14px;
            border: 1px dashed #d1d5db;
        }

        .print-sheet {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 22px;
        }

        .print-header {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 3px solid #0f172a;
        }

        .logo-wrap {
            width: 74px;
            height: 74px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            flex-shrink: 0;
        }

        .print-logo {
            max-height: 58px;
            max-width: 58px;
            object-fit: contain;
        }

        .print-header-text {
            flex: 1;
            text-align: center;
        }

        .company-ar {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
        }

        .company-en {
            font-size: 12px;
            color: #64748b;
            letter-spacing: 0.06em;
        }

        .report-title {
            margin-top: 8px;
            font-size: 16px;
            font-weight: 800;
            color: #1e3a8a;
        }

        .print-meta {
            min-width: 110px;
            text-align: left;
            background: #f8fafc;
            border-radius: 10px;
            padding: 8px 10px;
        }

        .meta-label {
            font-size: 11px;
            color: #64748b;
        }

        .meta-value {
            font-weight: 800;
            color: #0f172a;
        }

        .scope-bar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 14px;
        }

        .scope-bar > div {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
        }

        .scope-label {
            display: block;
            font-size: 11px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 16px;
        }

        .summary-card {
            border-radius: 12px;
            padding: 12px 14px;
            background: #f1f5f9;
            text-align: center;
        }

        .summary-card.accent {
            background: #0f172a;
            color: #fff;
        }

        .summary-label {
            font-size: 12px;
            opacity: 0.8;
        }

        .summary-value {
            font-size: 26px;
            font-weight: 800;
            line-height: 1.2;
        }

        .manpower-table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
        }

        .manpower-table th,
        .manpower-table td {
            border: 1px solid #dbe3ee;
            padding: 9px 12px;
            text-align: center;
        }

        .manpower-table .col-name {
            text-align: right;
            font-weight: 600;
        }

        .manpower-table thead th {
            background: #0f172a;
            color: #fff;
            font-weight: 800;
        }

        .manpower-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .manpower-table tfoot th {
            background: #e2e8f0;
            font-weight: 800;
        }

        .empty-row {
            color: #6b7280;
            padding: 24px !important;
        }

        .col-num { width: 56px; }
        .col-count { width: 170px; }
        .col-pct { width: 90px; }

        .print-footer {
            margin-top: 18px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #64748b;
            text-align: center;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 18mm 16mm;
            }

            html, body {
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            nav, footer, .navbar, .sidebar, #sidebar, .d-print-none,
            .page-hero, form {
                display: none !important;
            }

            main, .container, .card, .card-body, .job-manpower-page {
                box-shadow: none !important;
                border: 0 !important;
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            .print-sheet {
                border: 0 !important;
                border-radius: 0 !important;
                padding: 4mm 2mm !important;
                margin: 0 !important;
            }

            .print-header,
            .summary-card,
            .summary-card.accent,
            .manpower-table thead th,
            .manpower-table tfoot th,
            .manpower-table tbody tr:nth-child(even),
            .scope-bar > div,
            .print-meta {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .manpower-table thead {
                display: table-header-group;
            }

            .manpower-table tfoot {
                display: table-footer-group;
            }

            .manpower-table tbody tr {
                page-break-inside: avoid;
            }

            .print-footer {
                page-break-inside: avoid;
            }
        }
    </style>

    <script>
        window.addEventListener('load', function() {
            if (!window.jQuery || !jQuery.fn.select2) {
                return;
            }
            var $ = jQuery;
            $('#projectSelect').select2({
                placeholder: 'اختر مشروعاً أو أكثر',
                dir: 'rtl',
                width: '100%'
            });
            $('#departmentSelect').select2({
                placeholder: 'كل الأقسام، أو اختر قسماً أو أكثر',
                dir: 'rtl',
                width: '100%',
                allowClear: true
            });

            function selectAll(select) {
                var values = [];
                select.find('option').each(function() {
                    values.push($(this).val());
                });
                select.val(values).trigger('change');
            }

            $('#selectAllProjects').on('click', function() {
                selectAll($('#projectSelect'));
            });
            $('#clearProjects').on('click', function() {
                $('#projectSelect').val(null).trigger('change');
            });
            $('#selectAllDepartments').on('click', function() {
                selectAll($('#departmentSelect'));
            });
            $('#clearDepartments').on('click', function() {
                $('#departmentSelect').val(null).trigger('change');
            });
        });
    </script>
@endsection
