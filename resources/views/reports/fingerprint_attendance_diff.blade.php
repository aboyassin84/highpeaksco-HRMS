@extends('layouts.app')

@section('title', 'بصمات بدون سجل حضور')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Noto+Naskh+Arabic:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    /* ============ الشاشة ============ */
    body { font-family: 'Noto Naskh Arabic', Tahoma, Arial, sans-serif; }

    .page-header {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        color: #fff;
        padding: 20px;
        border-radius: 10px 10px 0 0;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .page-header h4 { margin: 0; font-weight: 700; }

    .filter-card {
        background: #f8f9fa;
        padding: 15px;
        border-bottom: 1px solid #eee;
    }
    .filter-card label {
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.9rem;
        margin-bottom: 4px;
        display: block;
    }

    .table thead th {
        background: #2c3e50;
        color: #fff;
        font-weight: 600;
        vertical-align: middle;
        text-align: center;
        font-size: 0.85rem;
        white-space: nowrap;
    }
    .table tbody td {
        vertical-align: middle;
        text-align: center;
        font-size: 0.88rem;
    }
    .badge-status {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #fff;
        background: #e74c3c;
    }
    .badge-count {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #fff;
        background: #2980b9;
    }
    .employee-name { font-weight: 700; color: #1e88e5; }
    .project-name { font-size: 0.82rem; color: #6c757d; display: block; margin-top: 2px; }

    /* ===== شارة الأخطاء ===== */
    .error-badge {
        display: inline-block;
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffc107;
        border-radius: 4px;
        padding: 2px 8px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: help;
        line-height: 1.4;
    }

    .empty-state { text-align: center; padding: 40px 20px; color: #6c757d; }
    .empty-state i { font-size: 3rem; color: #27ae60; margin-bottom: 10px; }

    .summary-bar {
        display: flex;
        justify-content: space-around;
        background: #f1f3f5;
        padding: 12px;
        border-radius: 8px;
        margin: 15px;
        font-weight: 600;
    }
    .summary-bar .item strong { color: #e74c3c; font-size: 1.3rem; }

    /* ============ إخفاء عناصر الشاشة عند الطباعة ============ */
    .print-only { display: none; }

    /* ============ تنسيق الطباعة ============ */
    @media print {
        /* إخفاء عناصر الشاشة */
        .no-print,
        .page-header,
        .filter-card,
        .summary-bar,
        nav,
        .navbar,
        footer,
        .sidebar {
            display: none !important;
        }

        /* إظهار عناصر الطباعة */
        .print-only { display: block !important; }

        /* إعداد الصفحة */
        @page {
            size: A4 portrait;
            margin: 12mm 10mm 15mm 10mm;
        }

        html, body {
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            font-family: 'Noto Naskh Arabic', Arial, sans-serif !important;
            direction: rtl !important;
            color: #000 !important;
            font-size: 10pt !important;
        }

        .container, .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            margin: 0 !important;
        }

        .card-body { padding: 0 !important; }

        /* ===== ترويسة الطباعة ===== */
        .print-header {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2.5px solid #2c3e50;
            padding-bottom: 8px;
            margin-bottom: 10px;
            page-break-inside: avoid;
        }
        .print-header .header-side {
            flex: 1;
            font-size: 9pt;
            color: #333;
            line-height: 1.6;
        }
        .print-header .header-side.left  { text-align: left; }
        .print-header .header-side.right { text-align: right; }
        .print-header .header-center {
            flex: 2;
            text-align: center;
        }
        .print-header .header-center h1 {
            font-size: 15pt;
            margin: 0;
            color: #2c3e50;
            font-weight: 700;
        }
        .print-header .header-center .sub {
            font-size: 9pt;
            color: #666;
            margin-top: 2px;
        }
        .print-header .header-center .logo {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 2px solid #c0392b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #c0392b;
            font-size: 20px;
            margin-bottom: 2px;
        }

        /* ===== شريط معلومات التقرير ===== */
        .print-meta {
            display: flex !important;
            justify-content: space-between;
            background: #f5f6f8 !important;
            border: 1px solid #ddd !important;
            border-radius: 4px !important;
            padding: 6px 12px !important;
            font-size: 9pt !important;
            margin-bottom: 10px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .print-meta .meta-item strong { color: #2c3e50; }

        /* ===== عنوان التقرير ===== */
        .print-title {
            text-align: center;
            font-size: 13pt;
            font-weight: 700;
            color: #2c3e50;
            background: #eef2f7 !important;
            padding: 6px;
            border-top: 2px solid #2c3e50;
            border-bottom: 2px solid #2c3e50;
            margin-bottom: 10px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* ===== الجدول ===== */
        .table {
            width: 100% !important;
            border-collapse: collapse !important;
            margin: 0 !important;
            font-size: 8.5pt !important;
            page-break-inside: auto;
        }
        .table thead {
            display: table-header-group !important;
        }
        .table tr {
            page-break-inside: avoid !important;
            page-break-after: auto;
        }
        .table thead th {
            background: #2c3e50 !important;
            color: #fff !important;
            border: 1px solid #2c3e50 !important;
            padding: 5px 4px !important;
            font-size: 8.5pt !important;
            font-weight: 700 !important;
            text-align: center !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .table tbody td {
            border: 1px solid #bbb !important;
            padding: 4px 4px !important;
            text-align: center !important;
            font-size: 8.5pt !important;
            color: #000 !important;
        }
        .table tbody tr:nth-child(even) td {
            background: #f7f8fa !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .table td .employee-name {
            font-weight: 700 !important;
            color: #000 !important;
        }
        .table td .project-name {
            font-size: 7.5pt !important;
            color: #555 !important;
            display: block !important;
            margin-top: 1px !important;
        }

        /* شارات محسّنة للطباعة */
        .badge-count,
        .badge-status {
            color: #000 !important;
            background: transparent !important;
            border: 1px solid #666 !important;
            padding: 1px 6px !important;
            font-size: 8pt !important;
            border-radius: 3px !important;
            font-weight: 700 !important;
        }
        .badge-status {
            border-color: #c0392b !important;
            color: #c0392b !important;
        }

        /* شارة الأخطاء في الطباعة */
        .error-badge {
            background: transparent !important;
            color: #856404 !important;
            border: 1px solid #b8860b !important;
            padding: 1px 5px !important;
            font-size: 7.5pt !important;
            border-radius: 3px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* ===== تذييل الطباعة ===== */
        .print-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex !important;
            justify-content: space-between;
            border-top: 1px solid #bbb;
            padding-top: 5px;
            font-size: 8pt;
            color: #555;
        }
        .print-footer .page-num::after {
            content: "صفحة " counter(page) " من " counter(pages);
        }

        /* ===== ملخص أسفل الجدول ===== */
        .print-summary {
            margin-top: 10px;
            display: flex !important;
            justify-content: flex-end;
            gap: 25px;
            font-size: 9.5pt;
            font-weight: 700;
            color: #2c3e50;
            border-top: 2px solid #2c3e50;
            padding-top: 6px;
        }
        .print-summary .sum-item strong { color: #c0392b; }

        /* ===== التوقيعات ===== */
        .print-signatures {
            margin-top: 25px;
            display: flex !important;
            justify-content: space-around;
            font-size: 9pt;
            page-break-inside: avoid;
        }
        .print-signatures .sig-box {
            text-align: center;
            width: 40%;
        }
        .print-signatures .sig-line {
            border-bottom: 1.5px solid #333;
            height: 35px;
            margin-bottom: 4px;
        }
        .print-signatures .sig-title {
            font-weight: 700;
            color: #2c3e50;
        }

        /* إخفاء الباجينيشن في الطباعة */
        .pagination { display: none !important; }
    }
</style>

<div class="container py-4">

    {{-- ============ قسم الطباعة فقط ============ --}}
    <div class="print-only" style="display:none;" id="print-section">

        <!-- ترويسة -->
        <div class="print-header">
            <div class="header-side right">
                <div><strong>التاريخ:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y') }}</div>
                <div><strong>الوقت:</strong> {{ \Carbon\Carbon::now()->format('H:i') }}</div>
            </div>
            <div class="header-center">
                <div class="logo">🏔️</div>
                <h1>شركة القمم العالية القابضة</h1>
                <div class="sub">للمقاولات والاستثمار العقاري</div>
            </div>
            <div class="header-side left">
                <div><strong>نظام:</strong> إدارة الموارد البشرية</div>
                <div><strong>تقرير:</strong> بصمات بدون حضور</div>
            </div>
        </div>

        <!-- عنوان التقرير -->
        <div class="print-title">⚠️ تقرير بصمات بدون سجل حضور</div>

        <!-- معلومات الفترة -->
        <div class="print-meta">
            <div class="meta-item"><strong>الفترة:</strong> من {{ $dateFrom }} إلى {{ $dateTo }}</div>
            <div class="meta-item"><strong>عدد النتائج:</strong> {{ $rows->total() }} يوم مفقود</div>
            <div class="meta-item"><strong>عدد الموظفين:</strong> {{ $rows->pluck('employee_id')->unique()->count() }}</div>
        </div>

        <!-- الجدول -->
        @if($rows->isEmpty())
            <div style="text-align:center; padding:40px; color:#27ae60; font-weight:700;">
                ✅ لا توجد بصمات بدون سجل حضور خلال هذه الفترة
            </div>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:3%;">#</th>
                        <th style="width:17%;">الموظف</th>
                        <th style="width:9%;">رقم الموظف</th>
                        <th style="width:13%;">المشروع</th>
                        <th style="width:9%;">التاريخ</th>
                        <th style="width:6%;">الحركات</th>
                        <th style="width:16%;">أوقات البصمة</th>
                        <th style="width:21%;">الأخطاء</th>
                        <th style="width:6%;">الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $i => $row)
                        <tr>
                            <td>{{ $rows->firstItem() + $i }}</td>
                            <td>
                                <span class="employee-name">{{ $row->employee_name ?? 'غير معروف' }}</span>
                                @if($row->job_title)
                                    <span class="project-name">{{ $row->job_title }}</span>
                                @endif
                            </td>
                            <td>{{ $row->job_number ?? $row->employee_id }}</td>
                            <td>{{ $row->project_name ?? '—' }}</td>
                            <td>{{ $row->event_date }}</td>
                            <td><span class="badge-count">{{ $row->fingerprint_events_count }}</span></td>
                            <td style="font-size:7.5pt;">{{ $row->event_times }}</td>
                            {{-- 👇 عمود الأخطاء --}}
                            <td style="font-size:7.5pt; text-align:right;">
                                @if($row->error_messages)
                                    <span class="error-badge" title="{{ $row->error_messages }}">
                                        ⚠️ {{ \Illuminate\Support\Str::limit($row->error_messages, 80) }}
                                    </span>
                                @else
                                    <span style="color:#999;">—</span>
                                @endif
                            </td>
                            <td><span class="badge-status">❌ مفقود</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- ملخص -->
            <div class="print-summary">
                <div class="sum-item">إجمالي الأيام المفقودة: <strong>{{ $rows->total() }}</strong></div>
                <div class="sum-item">إجمالي الموظفين: <strong>{{ $rows->pluck('employee_id')->unique()->count() }}</strong></div>
            </div>
        @endif

        <!-- التوقيعات -->
        <div class="print-signatures">
            <div class="sig-box">
                <div class="sig-line"></div>
                <div class="sig-title">مسؤول الموارد البشرية</div>
            </div>
            <div class="sig-box">
                <div class="sig-line"></div>
                <div class="sig-title">مدير الشؤون الإدارية</div>
            </div>
        </div>

        <!-- تذييل -->
        <div class="print-footer">
            <div>© {{ date('Y') }} شركة القمم العالية القابضة - جميع الحقوق محفوظة</div>
            <div class="page-num"></div>
        </div>
    </div>

    {{-- ============ قسم الشاشة ============ --}}
    <div class="no-print">
        <div class="card shadow-sm border-0" style="border-radius:10px; overflow:hidden;">

            <!-- Header -->
            <div class="page-header">
                <h4>⚠️ بصمات بدون سجل حضور</h4>
                <small>أيام فيها بصمات في الجهاز لكن مفيش لها سجل في جدول الحضور</small>
            </div>

            <!-- Filters -->
            <div class="filter-card">
                <form method="GET" action="{{ route('reports.fingerprint_attendance_diff') }}">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label>رقم الموظف</label>
                            <input type="number" name="employee_id" class="form-control"
                                   value="{{ $employeeId ?? '' }}" placeholder="مثال: 2242">
                        </div>
                        <div class="col-md-3">
                            <label>بحث بالاسم</label>
                            <input type="text" name="search" class="form-control"
                                   value="{{ $search ?? '' }}" placeholder="اسم الموظف...">
                        </div>
                        <div class="col-md-2">
                            <label>من تاريخ</label>
                            <input type="date" name="date_from" class="form-control"
                                   value="{{ $dateFrom ?? '' }}">
                        </div>
                        <div class="col-md-2">
                            <label>إلى تاريخ</label>
                            <input type="date" name="date_to" class="form-control"
                                   value="{{ $dateTo ?? '' }}">
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> بحث
                            </button>
                            <a href="{{ route('reports.fingerprint_attendance_diff') }}"
                               class="btn btn-secondary w-100">
                                <i class="fas fa-redo"></i> إعادة تعيين
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Summary -->
            <div class="summary-bar">
                <div class="item">إجمالي الأيام المفقودة: <strong>{{ $rows->total() }}</strong></div>
                <div class="item">إجمالي الموظفين: <strong>{{ $rows->pluck('employee_id')->unique()->count() }}</strong></div>
            </div>

            <!-- Table -->
            <div class="card-body p-0">
                @if($rows->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-check-circle"></i>
                        <h5>كل البصمات ليها سجل حضور 🎉</h5>
                        <p>لا توجد أيام مفقودة في جدول الحضور.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الموظف</th>
                                    <th>رقم الموظف</th>
                                    <th>المشروع</th>
                                    <th>التاريخ</th>
                                    <th>عدد الحركات</th>
                                    <th>أوقات البصمة</th>
                                    <th>الأخطاء</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rows as $i => $row)
                                    <tr>
                                        <td>{{ $rows->firstItem() + $i }}</td>
                                        <td>
                                            <span class="employee-name">{{ $row->employee_name ?? 'غير معروف' }}</span>
                                            @if($row->job_title)
                                                <span class="project-name">{{ $row->job_title }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $row->job_number ?? $row->employee_id }}</strong>
                                            @if($row->job_number)
                                                <span class="project-name">ID: {{ $row->employee_id }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $row->project_name ?? '—' }}</td>
                                        <td>{{ $row->event_date }}</td>
                                        <td><span class="badge-count">{{ $row->fingerprint_events_count }}</span></td>
                                        <td style="font-size:0.82rem;">{{ $row->event_times }}</td>
                                        {{-- 👇 عمود الأخطاء --}}
                                        <td style="font-size:0.8rem; max-width:250px; text-align:right;">
                                            @if($row->error_messages)
                                                <span class="error-badge" title="{{ $row->error_messages }}">
                                                    ⚠️ {{ \Illuminate\Support\Str::limit($row->error_messages, 60) }}
                                                </span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
<td>
    <button type="button"
            class="btn btn-sm btn-warning resend-btn"
            data-employee-id="{{ $row->employee_id }}"
            data-event-date="{{ $row->event_date }}"
            title="إعادة إرسال البصمات للمعالجة (processed = 0)">
        <i class="fas fa-redo"></i> إعادة إرسال
    </button>
</td>                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 d-flex justify-content-center">
                        {{ $rows->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Print button -->
        <div class="mt-3 text-center">
            <button onclick="window.print()" class="btn btn-danger px-4">
                <i class="fas fa-print"></i> طباعة التقرير
            </button>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content 
                   || '{{ csrf_token() }}';

    document.querySelectorAll('.resend-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const employeeId = this.dataset.employeeId;
            const eventDate  = this.dataset.eventDate;
            const row        = this.closest('tr');
            const originalHtml = this.innerHTML;

            // تأكيد
            if (!confirm(`إعادة إرسال بصمات الموظف ${employeeId} بتاريخ ${eventDate} للمعالجة؟`)) {
                return;
            }

            // Loading
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري...';

            fetch('{{ route("reports.fingerprint_attendance_diff.resend") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    employee_id: employeeId,
                    event_date:  eventDate,
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    // تأثير بصري: الصف يبهت ويختفي
                    row.style.transition = 'opacity .4s, background .4s';
                    row.style.background = '#d4edda';
                    row.style.opacity = '0.5';

                    // استبدال الزر بعلامة نجاح
                    const cell = btn.closest('td');
                    cell.innerHTML = '<span class="badge bg-success">✅ تم الإرسال</span>';

                    setTimeout(() => row.remove(), 1200);
                } else {
                    alert(data.message || 'حدث خطأ');
                    this.disabled = false;
                    this.innerHTML = originalHtml;
                }
            })
            .catch(err => {
                console.error(err);
                alert('حدث خطأ في الاتصال');
                this.disabled = false;
                this.innerHTML = originalHtml;
            });
        });
    });
});
</script>

@endsection