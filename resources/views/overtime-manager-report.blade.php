@extends('layouts.app')
@section('title', 'تقرير المدير - ساعات الإضافي')
@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-info text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">📊 تقرير المدير - ساعات الإضافي والمكافآت</h4>
                @if($selectedMonth)
                    <button id="printBtn" class="btn btn-light btn-sm">
                        <i class="fas fa-print me-1"></i> طباعة التقرير
                    </button>
                @endif
            </div>
        </div>

        <div class="card-body p-4">
            @include('partials.alerts')
            
            <!-- فلتر المشروع والشهر -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('employees.overtime-manager-report') }}" id="filterForm">
                        <div class="input-group mb-3">
                            <label class="input-group-text bg-primary text-white">
                                📋 المشروع
                            </label>
                            <select name="project_id" class="form-select" onchange="document.getElementById('filterForm').submit()">
                                <option value="">جميع المشاريع</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" 
                                        {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="input-group">
                            <label class="input-group-text bg-success text-white">
                                📅 الشهر
                            </label>
                            <input type="month" name="month" class="form-control" value="{{ $selectedMonth }}" 
                                   onchange="document.getElementById('filterForm').submit()">
                        </div>
                    </form>
                </div>
            </div>

            @if($selectedMonth)
            <!-- إحصائيات (للشاشة فقط) -->
            <div class="row mb-4 no-print">
                <div class="col-md-3 mb-3">
                    <div class="card bg-primary text-white h-100">
                        <div class="card-body text-center">
                            <h3 class="mb-2">{{ $summary['total_employees'] }}</h3>
                            <small>عدد الموظفين</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body text-center">
                            <h3 class="mb-2">{{ $summary['total_regular_hours'] }}</h3>
                            <small>ساعات عادية</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-warning text-dark h-100">
                        <div class="card-body text-center">
                            <h3 class="mb-2">{{ $summary['total_special_hours'] }}</h3>
                            <small>ساعات مميزة</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-info text-white h-100">
                        <div class="card-body text-center">
                            <h3 class="mb-2">{{ $summary['total_bonus_amount'] }}</h3>
                            <small>إجمالي المكافآت</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- جدول البيانات -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">الموظف</th>
                            <th width="15%">المشروع</th>
                            <th width="10%" class="text-center">ساعات عادية</th>
                            <th width="10%" class="text-center">ساعات مميزة</th>
                            <th width="25%">المكافآت</th>
                            <th width="10%" class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($overtimeRecords->groupBy('employee_id') as $employeeId => $records)
                            @php
                                $employee = $records->first()->employee;
                                $overtime = $records->where('has_bonus', false)->first();
                                $bonuses = $records->where('has_bonus', true);
                            @endphp
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $employee->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $employee->employee_number ?? 'EMP-' . $employee->id }}</small>
                                    @if($employee->job_title)
                                        <br>
                                        <small class="text-info">{{ $employee->job_title }}</small>
                                    @endif
                                </td>
                                <td>{{ $records->first()->project->name }}</td>
                                <td class="text-center fw-bold text-success">{{ $overtime->regular_overtime_hours ?? 0 }}</td>
                                <td class="text-center fw-bold text-warning">{{ $overtime->special_overtime_hours ?? 0 }}</td>
                                <td>
                                    @foreach($bonuses as $bonus)
                                        <div class="border-bottom pb-1 mb-1">
                                            <strong class="text-primary">{{ $bonus->bonus_amount }} {{ $bonus->bonus_currency }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $bonus->bonus_reason }}</small>
                                        </div>
                                    @endforeach
                                    @if($bonuses->isEmpty())
                                        <span class="text-muted">لا توجد مكافآت</span>
                                    @endif
                                </td>
                                <td class="text-center no-print">
                                    @can('حذف')
                                        <form action="{{ route('employees.delete-overtime-record', $overtime?->id ?? 0) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                        
                        <!-- ✅ صف الإجماليات - تم إصلاحه -->
                        @if($overtimeRecords->isNotEmpty())
                        <tr class="table-success fw-bold">
                            <td colspan="3" class="text-center">الإجمالي</td>
                            <td class="text-center">{{ $summary['total_regular_hours'] }}</td>
                            <td class="text-center">{{ $summary['total_special_hours'] }}</td>
                            <td class="text-center">{{ $summary['total_bonus_amount'] }}</td>
                            <td class="text-center no-print">—</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            @if($overtimeRecords->isEmpty())
                <div class="alert alert-warning text-center py-3">
                    <h6 class="mb-1"><i class="fas fa-exclamation-triangle me-2"></i>لا توجد بيانات للعرض</h6>
                </div>
            @endif

            @else
            <div class="alert alert-info text-center py-4">
                <div>
                    <i class="fas fa-hand-pointer fa-2x text-primary mb-2"></i>
                    <h6 class="mb-1">📅 اختر شهراً لعرض التقرير</h6>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- 🖨️ محتوى الطباعة المخفي -->
<div id="printContent" class="d-none">
    <div class="print-wrapper">
        <!-- رأس التقرير -->
        <div class="print-header">
            <table style="width: 100%; border-bottom: 2px solid #333; margin-bottom: 20px; padding-bottom: 15px;">
                <tr>
                    <td style="width: 20%; text-align: center; vertical-align: top;">
                        <div class="company-logo">
                            <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" style="height: 80px;">
                        </div>
                    </td>
                    <td style="width: 60%; text-align: center; vertical-align: top;">
                        <h1 style="margin: 0; color: #2c3e50; font-size: 24px; font-weight: bold;">
                            {{ config('app.company_name', 'الشركة') }}
                        </h1>
                        <h2 style="margin: 5px 0; color: #34495e; font-size: 18px; font-weight: normal;">
                            تقرير ساعات العمل الإضافي والمكافآت
                        </h2>
                    </td>
                    <td style="width: 20%; text-align: left; vertical-align: top;">
                        <div class="print-date" style="font-size: 14px; color: #666; border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                            <strong>تاريخ الطباعة:</strong><br>
                            {{ now()->translatedFormat('Y-m-d') }}
                        </div>
                    </td>
                </tr>
            </table>

            <!-- معلومات التقرير -->
            <div style="background: #f8f9fa; padding: 12px; border: 1px solid #dee2e6; border-radius: 5px; margin-bottom: 20px;">
                <table style="width: 100%;">
                    <tr>
                        <td style="width: 50%; padding: 5px;">
                            <strong>الشهر:</strong> 
                            <span style="background: #e9ecef; padding: 4px 8px; border-radius: 3px; font-weight: bold;">
                                {{ \Carbon\Carbon::parse($selectedMonth . '-01')->translatedFormat('F Y') }}
                            </span>
                        </td>
                        <td style="width: 50%; padding: 5px;">
                            <strong>المشروع:</strong> 
                            <span style="background: #e9ecef; padding: 4px 8px; border-radius: 3px; font-weight: bold;">
                                @if($selectedProjectId)
                                    {{ optional($projects->firstWhere('id', $selectedProjectId))->name }}
                                @else
                                    جميع المشاريع
                                @endif
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- جدول البيانات -->
        <div class="print-table-container">
            <table class="print-table" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="background: #2c3e50; color: white;">
                        <th style="border: 1px solid #1a252f; padding: 12px 8px; text-align: center; font-weight: bold; width: 5%;">#</th>
                        <th style="border: 1px solid #1a252f; padding: 12px 8px; text-align: center; font-weight: bold; width: 35%;">الموظف</th>
                        <th style="border: 1px solid #1a252f; padding: 12px 8px; text-align: center; font-weight: bold; width: 10%;">ساعات عادية</th>
                        <th style="border: 1px solid #1a252f; padding: 12px 8px; text-align: center; font-weight: bold; width: 10%;">ساعات مميزة</th>
                        <th style="border: 1px solid #1a252f; padding: 12px 8px; text-align: center; font-weight: bold; width: 40%;">المكافآت</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($overtimeRecords->groupBy('employee_id') as $employeeId => $records)
                        @php
                            $employee = $records->first()->employee;
                            $overtime = $records->where('has_bonus', false)->first();
                            $bonuses = $records->where('has_bonus', true);
                        @endphp
                        <tr style="border-bottom: 1px solid #dee2e6;">
                            <td style="border: 1px solid #dee2e6; padding: 10px 8px; text-align: center; vertical-align: top;">{{ $loop->iteration }}</td>
                            <td style="border: 1px solid #dee2e6; padding: 10px 8px; vertical-align: top;">
                                <strong style="display: block; margin-bottom: 3px;">{{ $employee->name }}</strong>
                                <small style="color: #666; display: block; margin-bottom: 3px;">{{ $employee->employee_number ?? 'EMP-' . $employee->id }}</small>
                                @if($employee->job_title)
                                    <small style="color: #2980b9; display: block;">{{ $employee->job_title }}</small>
                                @endif
                            </td>
                            <td style="border: 1px solid #dee2e6; padding: 10px 8px; text-align: center; vertical-align: top; font-weight: bold; color: #27ae60;">{{ $overtime->regular_overtime_hours ?? 0 }}</td>
                            <td style="border: 1px solid #dee2e6; padding: 10px 8px; text-align: center; vertical-align: top; font-weight: bold; color: #f39c12;">{{ $overtime->special_overtime_hours ?? 0 }}</td>
                            <td style="border: 1px solid #dee2e6; padding: 10px 8px; vertical-align: top;">
                                @if($bonuses->isEmpty())
                                    <span style="color: #999; font-style: italic;">— لا توجد مكافآت —</span>
                                @else
                                    @foreach($bonuses as $bonus)
                                        <div style="margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px dashed #ddd;">
                                            <strong style="color: #2980b9; display: block;">
                                                {{ number_format($bonus->bonus_amount, 2) }} {{ $bonus->bonus_currency }}
                                            </strong>
                                            @if($bonus->bonus_reason)
                                                <small style="color: #666; display: block; margin-top: 2px;">{{ $bonus->bonus_reason }}</small>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    @if($overtimeRecords->isNotEmpty())
                    <tr style="background: #d4edda; font-weight: bold;">
                        <td colspan="2" style="border: 1px solid #c3e6cb; padding: 12px 8px; text-align: center;">الإجمالي</td>
                        <td style="border: 1px solid #c3e6cb; padding: 12px 8px; text-align: center;">{{ $summary['total_regular_hours'] }}</td>
                        <td style="border: 1px solid #c3e6cb; padding: 12px 8px; text-align: center;">{{ $summary['total_special_hours'] }}</td>
                        <td style="border: 1px solid #c3e6cb; padding: 12px 8px; text-align: center;">{{ $summary['total_bonus_amount'] }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- تذييل التقرير -->
        <div class="print-footer">
           <div style="display: flex; justify-content: space-between; margin-top: 60px; padding-top: 20px; border-top: 2px solid #333;">

    <!-- مدير المشروع -->
    <div style="text-align: center; width: 40%;">
        <div style=" padding-top: 8px; width: 220px; margin: 0 auto; font-weight: bold;">
            مدير المشروع
        </div>
        <div style="height: 60px;"></div> <!-- مساحة للتوقيع -->

    </div>

    <!-- رئيس قسم الموارد البشرية -->
    <div style="text-align: center; width: 40%;">
        <div style=" padding-top: 8px; width: 220px; margin: 0 auto; font-weight: bold;">
            رئيس قسم الموارد البشرية
        </div>
        <div style="height: 60px;"></div> <!-- مساحة للتوقيع -->

    </div>

</div>

            
            <div style="text-align: center; margin-top: 20px; font-size: 11px; color: #666; padding: 10px; background: #f8f9fa; border-radius: 4px;">
                تم إنشاء هذا التقرير تلقائياً من نظام إدارة الموظفين - {{ config('app.company_name', 'الشركة') }}
                | تاريخ الإنشاء: {{ now()->translatedFormat('Y-m-d H:i') }}
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('printBtn')?.addEventListener('click', function() {
    // إنشاء نافذة طباعة جديدة
    const printWindow = window.open('', '_blank', 'width=1000,height=600');
    
    // محتوى الطباعة
    const printContent = document.getElementById('printContent').innerHTML;
    
    // كتابة محتوى HTML في نافذة الطباعة
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>تقرير ساعات الإضافي والمكافآت</title>
            <style>
                @media print {
                    @page {
                        size: A4;
                        margin: 20mm;
                    }
                    
                    body {
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        font-size: 12pt;
                        line-height: 1.5;
                        color: #000;
                        background: white;
                        margin: 25px;
                        padding: 25px;
                        direction: rtl;
                    }
                    
                    .print-wrapper {
                        width: 100%;
                        margin: 0 auto;
                    }
                    
                    .print-header {
                        margin-bottom: 25px;
                        padding-bottom: 15px;
                    }
                    
                    .print-table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 20px 0;
                        font-size: 12pt;
                        page-break-inside: auto;
                    }
                    
                    .print-table th {
                        background: #2c3e50 !important;
                        color: white !important;
                        border: 1px solid #1a252f !important;
                        padding: 10px 8px;
                        text-align: center;
                        font-weight: bold;
                    }
                    
                    .print-table td {
                        border: 1px solid #dee2e6 !important;
                        padding: 8px;
                        vertical-align: top;
                    }
                    
                    .print-table tr {
                        page-break-inside: avoid;
                        page-break-after: auto;
                    }
                    
                    .print-footer {
                        margin-top: 40px;
                        padding-top: 20px;
                    }
                    
                    /* منع تقسيم الصفوف بين الصفحات */
                    tr {
                        page-break-inside: avoid;
                    }
                }
                
                @media screen {
                    body {
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        font-size: 12pt;
                        line-height: 1.5;
                        color: #000;
                        background: white;
                        margin: 20px;
                        padding: 0;
                        direction: rtl;
                    }
                    
                    .print-wrapper {
                        width: 100%;
                        margin: 0 auto;
                    }
                }
            </style>
        </head>
        <body onafterprint="window.close()">
            ${printContent}
            <script>
                // طباعة تلقائية عند تحميل الصفحة
                window.onload = function() {
                    window.print();
                };
            <\/script>
        </body>
        </html>
    `);
    
    printWindow.document.close();
});
</script>

<style>
/* تنسيقات الشاشة */
.table th {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.btn-sm {
    padding: 6px 12px;
    font-size: 0.875rem;
}

/* تحسين الاستجابة */
@media (max-width: 768px) {
    .container {
        padding: 10px;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
}

/* إخفاء العناصر في الطباعة */
@media print {
    .no-print {
        display: none !important;
    }
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection