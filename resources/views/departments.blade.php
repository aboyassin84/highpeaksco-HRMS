@extends('layouts.app')

@section('title', 'إدارة الأقسام')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">📂 إدارة الأقسام</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')

                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        @can('إضافة')
                            <!-- زر إضافة قسم جديد -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
                                ➕ إضافة قسم جديد
                            </button>
                        @endcan

                        <!-- زر طباعة صغير -->
                        <button class="btn btn-success btn-sm px-3" id="printDepartmentsBtn">
                            🖨️ طباعة الأقسام
                        </button>
                    </div>

                    <!-- جدول الأقسام -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable" id="departmentsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">الاسم</th>
                                    <th class="text-center">الوصف</th>
                                    <th class="text-center">عدد الموظفين</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($departments as $department)
                                    <tr data-employees-count="{{ $department->employees_count }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $department->name }}</td>
                                        <td>{{ $department->description ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-info rounded-pill">
                                                {{ $department->employees_count }} موظف
                                            </span>
                                        </td>
                                        <td class="actions-column">
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editDepartmentModal{{ $department->id }}">
                                                    ✏ تعديل
                                                </button>
                                            @endcan
                                            @can('حذف')
                                                <form action="{{ route('departments.destroy', $department->id) }}"
                                                    method="POST" class="d-inline delete-department-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف القسم: {{ $department->name }}؟')">
                                                        🗑 حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- مودال تعديل القسم -->
                                    <div class="modal fade" id="editDepartmentModal{{ $department->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">✏ تعديل القسم</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('departments.update', $department->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row mb-3">
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">الاسم:</label>
                                                                <input type="text" class="form-control" name="name"
                                                                    value="{{ $department->name }}" required>
                                                            </div>
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">الوصف:</label>
                                                                <textarea class="form-control" name="description">{{ $department->description }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-success w-50">💾
                                                                حفظ</button>
                                                            <button type="button" class="btn btn-secondary w-50"
                                                                data-bs-dismiss="modal">❌ إغلاق</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال إضافة قسم جديد -->
    <div class="modal fade" id="addDepartmentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة قسم جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('departments.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">الاسم:</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">الوصف:</label>
                                <textarea class="form-control" name="description"></textarea>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
$(document).ready(function () {
    // زر الطباعة
    $('#printDepartmentsBtn').on('click', function () {
        let printRows = '';
        let counter = 1;

        $('#departmentsTable tbody tr').each(function () {
            let employeesCount = parseInt($(this).data('employees-count')) || 0;
            if (employeesCount > 0) {
                let name = $(this).find('td').eq(1).text().trim();
                let description = $(this).find('td').eq(2).text().trim();
                let employeesText = employeesCount + ' موظف';

                printRows += `
                    <tr>
                        <td style="text-align:center;">${counter}</td>
                        <td style="text-align:center;">${name}</td>
                        <td style="text-align:center;">${description}</td>
                        <td style="text-align:center;">${employeesText}</td>
                    </tr>
                `;
                counter++;
            }
        });

        if (printRows === '') {
            alert('لا توجد أقسام تحتوي على موظفين لطباعتها.');
            return;
        }

        // بيانات الهيدر - قابلة للتعديل
        let systemName = 'نظام إدارة الموارد البشرية';
        let systemSlogan = 'إدارة الأقسام والموظفين';
        let logoUrl = '{{ asset("img/logoo.jpg") }}';
        let printDate = new Date().toLocaleString('ar-EG', {
            year: 'numeric', month: 'long', day: 'numeric',
            hour: '2-digit', minute: '2-digit'
        });

        // فتح نافذة جديدة
        let printWindow = window.open('', '_blank', 'width=1000,height=750');

        if (!printWindow) {
            alert('يرجى السماح بالنوافذ المنبثقة لطباعة التقرير.');
            return;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html lang="ar" dir="rtl">
            <head>
                <meta charset="UTF-8">
                <title>تقرير الأقسام - ${systemName}</title>
                <style>
                    * { box-sizing: border-box; margin: 0; padding: 0; }
                    body {
                        font-family: 'Tahoma', 'Arial', sans-serif;
                        background: #fff;
                        color: #222;
                        direction: rtl;
                    }
                    .print-header {
                        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 60%, #3b82f6 100%);
                        color: #fff;
                        padding: 22px 30px;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        border-bottom: 4px solid #f59e0b;
                    }
                    .header-right { display: flex; align-items: center; gap: 18px; }
                    .header-logo {
                        width: 75px; height: 75px;
                        background: #fff; border-radius: 50%;
                        display: flex; align-items: center; justify-content: center;
                        overflow: hidden;
                        box-shadow: 0 3px 10px rgba(0,0,0,0.25);
                        flex-shrink: 0;
                    }
                    .header-logo img { width: 100%; height: 100%; object-fit: contain; padding: 6px; }
                    .header-logo .logo-fallback { font-size: 34px; color: #1e3a8a; font-weight: bold; }
                    .header-titles h1 { font-size: 22px; font-weight: bold; margin-bottom: 4px; }
                    .header-titles p { font-size: 13px; opacity: 0.9; }
                    .header-left { text-align: left; font-size: 12.5px; line-height: 1.7; }
                    .header-left .badge-report {
                        background: #f59e0b; color: #1e3a8a; font-weight: bold;
                        padding: 5px 14px; border-radius: 20px;
                        display: inline-block; margin-bottom: 6px; font-size: 12px;
                    }
                    .report-title-bar {
                        background: #f1f5f9; padding: 14px 30px;
                        border-bottom: 2px solid #e2e8f0;
                        display: flex; align-items: center; justify-content: space-between;
                    }
                    .report-title-bar h2 {
                        font-size: 18px; color: #1e3a8a; font-weight: bold;
                        display: flex; align-items: center; gap: 8px;
                    }
                    .report-title-bar .count-badge {
                        background: #2563eb; color: #fff;
                        padding: 4px 14px; border-radius: 20px;
                        font-size: 13px; font-weight: bold;
                    }
                    .table-wrapper { padding: 20px 30px 30px; }
                    table {
                        width: 100%; border-collapse: collapse;
                        overflow: hidden; border-radius: 8px;
                        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
                    }
                    thead th {
                        background: linear-gradient(135deg, #1e3a8a, #2563eb);
                        color: #fff; padding: 12px 10px;
                        font-size: 14px; font-weight: bold;
                        border: 1px solid #1e3a8a; text-align: center;
                    }
                    tbody td {
                        padding: 10px; font-size: 13.5px;
                        border: 1px solid #cbd5e1; text-align: center; color: #334155;
                    }
                    tbody tr:nth-child(even) { background: #f8fafc; }
                    tbody td:first-child {
                        font-weight: bold; color: #1e3a8a; background: #f1f5f9;
                    }
                    .print-footer {
                        margin-top: 10px; padding: 15px 30px;
                        background: #1e3a8a; color: #fff; font-size: 11.5px;
                        display: flex; justify-content: space-between; align-items: center;
                        border-top: 4px solid #f59e0b;
                    }
                    .print-footer .dot {
                        width: 8px; height: 8px; background: #22c55e;
                        border-radius: 50%; display: inline-block; margin-left: 6px;
                    }
                    @page { size: A4; margin: 0; }
                    @media print {
                        body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                        .no-print { display: none !important; }
                    }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <div class="header-right">
                        <div class="header-logo">
                            <img src="${logoUrl}" alt="Logo"
                                 onerror="this.style.display='none'; this.parentNode.innerHTML='<span class=\\'logo-fallback\\'>🏢</span>';">
                        </div>
                        <div class="header-titles">
                            <h1>${systemName}</h1>
                            <p>${systemSlogan}</p>
                        </div>
                    </div>
                    <div class="header-left">
                        <span class="badge-report">📋 تقرير رسمي</span>
                        <div>📅 ${printDate}</div>
                    </div>
                </div>

                <div class="report-title-bar">
                    <h2>📂 تقرير الأقسام التي بها موظفين</h2>
                    <span class="count-badge">${counter - 1} قسم</span>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:8%;">#</th>
                                <th style="width:28%;">اسم القسم</th>
                                <th style="width:38%;">الوصف</th>
                                <th style="width:26%;">عدد الموظفين</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${printRows}
                        </tbody>
                    </table>
                </div>

                <div class="print-footer">
                    <div><span class="dot"></span> تم إنشاء هذا التقرير آلياً من ${systemName}</div>
                    <div>© ${new Date().getFullYear()} - جميع الحقوق محفوظة</div>
                </div>
            </body>
            </html>
        `);

        printWindow.document.close();

        // === آلية الإغلاق التلقائي الموثوقة ===
        // ننتظر تحميل المحتوى ثم نطبع ثم نغلق
        let isClosed = false;

        const closePrintWindow = function () {
            if (!isClosed && printWindow && !printWindow.closed) {
                isClosed = true;
                printWindow.close();
            }
        };

        // ننتظر حتى يتم تحميل الصور والخطوط قبل الطباعة
        printWindow.onload = function () {
            setTimeout(function () {
                printWindow.focus();
                printWindow.print();

                // إغلاق بعد الطباعة أو الإلغاء
                // onafterprint يعمل في معظم المتصفحات الحديثة
                printWindow.onafterprint = closePrintWindow;

                // احتياطي 1: إذا لم يُطلق onafterprint، نغلق بعد 3 ثواني
                // (بعد أن ينتهي المستخدم من نافذة الطباعة عادة)
                setTimeout(closePrintWindow, 3000);
            }, 500);
        };

        // احتياطي 2: في حال فشل onload (مثلاً الصور بطيئة)
        setTimeout(function () {
            if (!isClosed) {
                printWindow.focus();
                printWindow.print();
                printWindow.onafterprint = closePrintWindow;
                setTimeout(closePrintWindow, 3000);
            }
        }, 1500);
    });
});
</script>

@endsection