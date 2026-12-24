@extends('layouts.app')

@section('title', 'مقارنة ساعات الإضافي')

@section('content')
<style>
    .warning-row {
        background-color: #fff8e1 !important;
        border-left: 4px solid #ffc107;
    }
    .alert-warning-custom {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        color: #856404;
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 0.9em;
        margin-top: 4px;
    }
    .vip-badge {
        color: #d32f2f;
        font-weight: bold;
        font-size: 0.9em;
        margin-left: 6px;
    }

    /* إخفاء العناصر الخاصة بالطباعة على الشاشة */
    .print-only {
        display: none !important;
    }

    /* تنسيق الطباعة المحسّن */
    @media print {
        /* إزالة الهوامش الافتراضية للطباعة */
        @page {
            margin: 10mm 5mm; /* هوامش أقل لتوفير مساحة أكبر */
            size: A4 landscape; /* اتجاه أفقي لاستيعاب المزيد من الأعمدة */
        }

        html, body {
            margin: 0 !important;
            padding: 0 !important;
            height: 100% !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
            font-size: 12px !important;
            line-height: 1.3 !important;
            color: #000 !important;
            background: #fff !important;
        }

        /* إخفاء كل شيء ما عدا منطقة الطباعة */
        body * {
            visibility: hidden;
        }

        #printable-area, #printable-area * {
            visibility: visible;
        }

        #printable-area {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            box-sizing: border-box;
            background: white !important;
        }

        /* إخفاء العناصر غير المرغوب فيها في الطباعة */
        .no-print,
        .dataTables_length,
        .dataTables_filter,
        .dataTables_info,
        .dataTables_paginate,
        .card-header,
        .card-footer,
        .btn,
        form,
        .alert {
            display: none !important;
        }

        /* إظهار عناصر الطباعة فقط */
        .print-only {
            display: block !important;
            visibility: visible !important;
        }

        /* تنسيق البطاقة */
        .card, .card-body {
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
        }

        /* تنسيق الحاوية */
        .container-fluid {
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        /* تنسيق الجدول للطباعة */
        .table-responsive {
            overflow: visible !important;
            width: 100% !important;
        }

        .table {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: collapse !important;
            font-size: 10px !important;
            page-break-inside: auto !important;
        }

        .table th,
        .table td {
            padding: 6px 4px !important;
            border: 1px solid #ddd !important;
            text-align: center !important;
            vertical-align: middle !important;
            page-break-inside: avoid !important;
            page-break-after: auto !important;
        }

        .table thead {
            display: table-header-group !important;
            background: #f8f9fa !important;
        }

        .table th {
            background: #343a40 !important;
            color: white !important;
            font-weight: bold !important;
            border: 1px solid #454d55 !important;
        }

        .table tbody tr {
            page-break-inside: avoid !important;
            page-break-after: auto !important;
        }

        /* تنسيق رأس التقرير */
        .print-header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }

        .print-header img {
            height: 50px;
            margin-bottom: 5px;
        }

        .print-header h2 {
            font-size: 18px;
            margin: 5px 0;
            font-weight: bold;
        }

        .print-header p {
            margin: 3px 0;
            font-size: 12px;
        }

        /* تنسيق الإحصائيات */
        .stats-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            font-size: 11px;
        }

        /* تنسيق تذييل الصفحة */
        .print-footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        /* التأكد من عدم قطع الصفوف بين الصفحات */
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        /* تنسيق الصفوف المميزة */
        .warning-row {
            background-color: #fff8e1 !important;
            border-left: 4px solid #ffc107 !important;
        }

        /* تنسيق الحالة */
        .alert-warning-custom {
            background: #fff3cd !important;
            border: 1px solid #ffeaa7 !important;
            color: #856404 !important;
            padding: 4px 6px !important;
            border-radius: 3px !important;
            font-size: 9px !important;
            margin-top: 2px !important;
            display: inline-block !important;
        }

        .text-success {
            color: #155724 !important;
        }

        .vip-badge {
            color: #d32f2f !important;
            font-weight: bold !important;
            font-size: 9px !important;
            margin-left: 4px !important;
        }
    }

    /* تحسينات إضافية للعرض على الشاشة */
    @media screen {
        .table-responsive {
            max-height: 70vh;
            overflow-y: auto;
        }
    }
    
    .company-logo { 
            max-height: 60px; 
            margin-bottom: 8px; 
        }
</style>

<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📊 مقارنة ساعات الإضافي</h4>
        </div>
        <div class="card-body" id="container">
            <!-- زر الطباعة -->
            <div class="text-end mb-3 no-print">
                <button onclick="printReport()" class="btn btn-outline-secondary">
                    <i class="fas fa-print me-1"></i> طباعة التقرير
                </button>
            </div>

            <!-- الفلاتر -->
            <form method="GET" class="row g-3 mb-4 no-print">
                <div class="col-md-4">
                    <label class="form-label">المشروع</label>
                    <select name="project_id" class="form-control" required>
                        @foreach($projects as $p)
                            <option value="{{ $p->id }}" {{ $selectedProjectId == $p->id ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الشهر</label>
                    <input type="month" name="month" class="form-control" value="{{ $month }}" max="{{ now()->format('Y-m') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">تطبيق</button>
                </div>
            </form>

            <!-- منطقة الطباعة -->
            <div id="printable-area">
                <!-- رأس التقرير: يظهر في الطباعة فقط -->
                <div class="print-header print-only">
                    <div>
                        <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo">
                        <h2> {{ config('app.company_name', 'الشركة') }}</h2>
                        <p class="mb-1">تقرير مقارنة ساعات العمل الإضافي</p>
                        <p class="mb-1">الشهر: {{ \Carbon\Carbon::parse($month)->locale('ar')->isoFormat('MMMM YYYY') }}</p>
                        @if($selectedProjectId)
                            <p>المشروع: {{ $projects->firstWhere('id', $selectedProjectId)?->name }}</p>
                        @endif
                    </div>
                </div>

                <!-- الإحصائيات -->
                @if(!empty($employeesData))
                    <div class="stats-row print-only">
                        <div><strong>عدد الموظفين المتجاوزين:</strong> {{ $violatingEmployeesCount }}</div>
                        <div><strong>إجمالي الساعات الزائدة:</strong> {{ $totalViolationHours }} ساعة</div>
                        <div><strong>إجمالي الموظفين:</strong> {{ count($employeesData) }}</div>
                    </div>
                @endif

                <!-- الجدول -->
                @if (empty($employeesData))
                    <div class="alert alert-warning text-center py-4 no-print">
                        <i class="fas fa-info-circle me-2"></i>
                        لا توجد بيانات لعرضها. تأكد من أن:
                        <ul class="mt-2 mb-0" style="text-align: right;">
                            <li>الموظفين لديهم سجلات حضور في هذا الشهر</li>
                            <li>أو تم إدخال مكافآت ساعات إضافية لهم</li>
                        </ul>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">اسم الموظف</th>
                                    <th class="text-center">القسم</th>
                                    <th class="text-center">الساعات الفعلية</th>
                                    <th class="text-center">ساعات المكافأة</th>
                                    <th class="text-center">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employeesData as $index => $data)
                                    <tr class="{{ $data['has_warning'] ? 'warning-row' : '' }}">
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>
                                            {{ $data['employee']->name }}
                                            @if($data['employee']->employee_type === 'vip')
                                                <span class="vip-badge">(VIP)</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $data['employee']->department?->name ?? '-' }}</td>
                                        <td class="text-center">{{ $data['actual_hours'] }} ساعة</td>
                                        <td class="text-center">{{ $data['bonus_hours'] }} ساعة</td>
                                        <td class="text-center">
                                            @if($data['has_warning'])
                                                <div class="alert-warning-custom">
                                                    ⚠️ المكافأة > الفعلي!
                                                </div>
                                            @else
                                                <span class="text-success">✓ طبيعي</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <!-- تذييل الطباعة: يظهر في الطباعة فقط -->
                <div class="print-footer print-only">
                    <p>تم إنشاء التقرير في: {{ now()->locale('ar')->isoFormat('LLLL') }}</p>
                    <p>بواسطة: {{ Auth::user()->name ?? 'مستخدم غير معروف' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printReport() {
    // تعطيل ميزات DataTables قبل الطباعة
    if (typeof $.fn.DataTable !== 'undefined' && $('.DataTable').length) {
        $('.DataTable').DataTable().destroy();
    }
    
    // إخفاء عناصر DataTables يدويًا
    $('.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate').hide();
    
    // تنفيذ الطباعة
    window.print();
    
    // إعادة تهيئة DataTables بعد الطباعة (إذا لزم الأمر)
    setTimeout(function() {
        if (typeof $.fn.DataTable !== 'undefined' && $('.DataTable').length) {
            $('.DataTable').DataTable({
                pageLength: 25,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json'
                }
            });
        }
    }, 500);
}

// إعادة تهيئة DataTables عند تحميل الصفحة
$(document).ready(function() {
    if (typeof $.fn.DataTable !== 'undefined' && $('.DataTable').length) {
        $('.DataTable').DataTable({
            pageLength: 25,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json'
            }
        });
    }
});
</script>
@endsection