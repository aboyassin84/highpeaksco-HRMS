@extends('layouts.app')

@section('title', 'تقرير إجمالي الصيانة للسيارات')

@section('content')
<style>
    .report-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .stats-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    
    .filter-card {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 1.5rem;
    }
    
    .quick-filter-btn {
        margin: 0 2px 5px 0;
    }
    
    /* تنسيقات الطباعة */
    @media print {
        .no-print {
            display: none !important;
        }
        
        .report-header {
            background: #28a745 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
        
        .table-dark {
            background: #343a40 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .table-light {
            background: #f8f9fa !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .badge {
            border: 1px solid #000;
        }
        
        body {
            background: white !important;
        }
        
        .container-fluid {
            padding: 0 !important;
        }
        
        .card-body {
            padding: 0.5rem !important;
        }
        
        .print-logo {
            text-align: center;
            margin-bottom: 1rem;
            padding: 1rem;
            border-bottom: 2px solid #28a745;
        }
        
        .print-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .print-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #ddd;
            font-size: 0.8rem;
            color: #666;
        }
    }
    
    .print-logo, .print-header, .print-footer {
        display: none;
    }
</style>
@php
    $maintenanceType = $maintenanceType ?? request('maintenance_type');
@endphp
<div class="container-fluid py-4">
    <!-- رأس الصفحة -->
    <div class="report-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-5 fw-bold mb-2">تقرير إجمالي الصيانة</h1>
                <p class="lead mb-0">تحليل تكاليف الصيانة للسيارات خلال فترة محددة</p>
            </div>
            <div class="col-md-6 text-end">
                <div class="btn-group no-print">
                    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-light">
                        <i class="fas fa-arrow-left me-2"></i>رجوع للسيارات
                    </a>
                    <button onclick="printReport()" class="btn btn-light">
                        <i class="fas fa-print me-2"></i>طباعة التقرير
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- فلترة التقرير -->
    <!-- فلترة التقرير -->
<div class="card mb-4 no-print">
    <div class="card-body">
        <form action="{{ route('maintenance.reports.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="start_date" class="form-label">من تاريخ</label>
                <input type="date" class="form-control" id="start_date" name="start_date" 
                       value="{{ $startDate }}" required>
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label">إلى تاريخ</label>
                <input type="date" class="form-control" id="end_date" name="end_date" 
                       value="{{ $endDate }}" required>
            </div>
            <div class="col-md-3">
                <label for="maintenance_type" class="form-label">نوع الصيانة</label>
                <select class="form-select" id="maintenance_type" name="maintenance_type">
                    <option value="">جميع أنواع الصيانة</option>
                    <option value="صيانة دورية" {{ request('maintenance_type') == 'صيانة دورية' ? 'selected' : '' }}>صيانة دورية</option>
                    <option value="صيانة وقائية" {{ request('maintenance_type') == 'صيانة وقائية' ? 'selected' : '' }}>صيانة وقائية</option>
                    <option value="صيانة طارئة" {{ request('maintenance_type') == 'صيانة طارئة' ? 'selected' : '' }}>صيانة طارئة</option>
                    <option value="إصلاح عطل" {{ request('maintenance_type') == 'إصلاح عطل' ? 'selected' : '' }}>إصلاح عطل</option>
                    <option value="تغيير زيت" {{ request('maintenance_type') == 'تغيير زيت' ? 'selected' : '' }}>تغيير زيت</option>
                    <option value="تغيير إطارات" {{ request('maintenance_type') == 'تغيير إطارات' ? 'selected' : '' }}>تغيير إطارات</option>
                    <option value="فحص فني" {{ request('maintenance_type') == 'فحص فني' ? 'selected' : '' }}>فحص فني</option>
                    <option value="صيانة كهرباء" {{ request('maintenance_type') == 'صيانة كهرباء' ? 'selected' : '' }}>صيانة كهرباء</option>
                    <option value="صيانة ميكانيكا" {{ request('maintenance_type') == 'صيانة ميكانيكا' ? 'selected' : '' }}>صيانة ميكانيكا</option>
                    <option value="تنظيف و غسيل" {{ request('maintenance_type') == 'تنظيف و غسيل' ? 'selected' : '' }}>تنظيف و غسيل</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-filter me-1"></i>تصفية
                </button>
                <a href="{{ route('maintenance.reports.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-redo me-1"></i>إعادة تعيين
                </a>
            </div>
            
            <!-- فلتر سريع -->
            <div class="col-12 mt-2">
                <small class="text-muted">فلتر سريع:</small>
                <div>
                    @php
                        $maintenanceTypeParam = request('maintenance_type') ? ['maintenance_type' => request('maintenance_type')] : [];
                    @endphp
                    <a href="{{ route('maintenance.reports.index', array_merge(['start_date' => now()->subDays(7)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')], $maintenanceTypeParam)) }}" 
                       class="btn btn-sm btn-outline-primary quick-filter-btn">
                        آخر 7 أيام
                    </a>
                    <a href="{{ route('maintenance.reports.index', array_merge(['start_date' => now()->subDays(30)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')], $maintenanceTypeParam)) }}" 
                       class="btn btn-sm btn-outline-primary quick-filter-btn">
                        آخر 30 يوم
                    </a>
                    <a href="{{ route('maintenance.reports.index', array_merge(['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')], $maintenanceTypeParam)) }}" 
                       class="btn btn-sm btn-outline-primary quick-filter-btn">
                        الشهر الحالي
                    </a>
                    <a href="{{ route('maintenance.reports.index', array_merge(['start_date' => now()->startOfYear()->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')], $maintenanceTypeParam)) }}" 
                       class="btn btn-sm btn-outline-primary quick-filter-btn">
                        السنة الحالية
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

    <!-- محتوى الطباعة -->
    <div class="print-logo">
        <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
            
            <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" style="height: 80px; margin-left: 20px;">
            
            <div style="text-align: right;">
                <h2 style="margin: 0; color: #28a745;">{{ config('app.company_name', 'أدارة السيارات') }}</h2>
                <p style="margin: 0; color: #666;">تقرير إجمالي الصيانة للسيارات</p>
            </div>
        </div>
    </div>

    <div class="print-header">
        <h3>تقرير إجمالي الصيانة للسيارات</h3>
        <p>الفترة من {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} إلى {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
        <p>تاريخ الطباعة: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    </div>

    <!-- إحصائيات عامة -->
    @if($vehiclesMaintenance->count() > 0)
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body text-center">
                    <h3 class="text-primary">{{ $vehiclesMaintenance->count() }}</h3>
                    <p class="text-muted mb-0">عدد السيارات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body text-center">
                    <h3 class="text-success">{{ $vehiclesMaintenance->sum('maintenance_count') }}</h3>
                    <p class="text-muted mb-0">إجمالي عمليات الصيانة</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body text-center">
                    <h3 class="text-warning">{{ number_format($vehiclesMaintenance->sum('total_cost_sum'), 2) }}</h3>
                    <p class="text-muted mb-0">التكلفة الإجمالية</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body text-center">
                    <h3 class="text-info">{{ number_format($vehiclesMaintenance->sum('labor_cost_sum'), 2) }}</h3>
                    <p class="text-muted mb-0">أجرة الفني</p>
                </div>
            </div>
        </div>
    </div>

    <!-- جدول التقرير -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-table me-2"></i>تفاصيل الصيانة للسيارات
                <small class="text-muted">(من {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} إلى {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})</small>
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover DataTable">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>اسم السيارة</th>
                            <th>رقم اللوحة</th>
                            <th>عدد عمليات الصيانة</th>
                            <th>أجرة الفني</th>
                            <th>تكلفة قطع الغيار</th>
                            <th>التكلفة الإجمالية</th>
                            <th class="no-print">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehiclesMaintenance as $index => $vehicle)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $vehicle->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $vehicle->model }} - {{ $vehicle->year }}</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $vehicle->plate_number }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $vehicle->maintenance_count }}</span>
                            </td>
                            <td>
                                <strong class="text-warning">{{ number_format($vehicle->labor_cost_sum, 2) }}</strong>
                                <small class="text-muted">دينار</small>
                            </td>
                            <td>
                                <strong class="text-info">{{ number_format($vehicle->parts_cost_sum, 2) }}</strong>
                                <small class="text-muted">دينار</small>
                            </td>
                            <td>
                                <strong class="text-success">{{ number_format($vehicle->total_cost_sum, 2) }}</strong>
                                <small class="text-muted">دينار</small>
                            </td>
                            <td class="no-print">
                                <a href="{{ route('vehicles.maintenance.index', $vehicle->id) }}" 
                                   class="btn btn-primary btn-sm" 
                                   title="عرض سجل الصيانة">
                                    <i class="fas fa-tools me-1"></i>عرض الصيانة
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3">الإجمالي</th>
                            <th>{{ $vehiclesMaintenance->sum('maintenance_count') }}</th>
                            <th>{{ number_format($vehiclesMaintenance->sum('labor_cost_sum'), 2) }} دينار</th>
                            <th>{{ number_format($vehiclesMaintenance->sum('parts_cost_sum'), 2) }} دينار</th>
                            <th>{{ number_format($vehiclesMaintenance->sum('total_cost_sum'), 2) }} دينار</th>
                            <th class="no-print"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">لا توجد بيانات للعرض</h5>
            <p class="text-muted">لا توجد عمليات صيانة في الفترة المحددة</p>
        </div>
    </div>
    @endif

    <!-- تذييل الطباعة -->
    <div class="print-footer">
        <p>تم إنشاء هذا التقرير بواسطة نظام إدارة السيارات - {{ config('app.name', 'شركة السيارات') }}</p>
    </div>
</div>

<script>
// إضافة فلتر التاريخ الحالي تلقائياً عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (!urlParams.has('start_date') && !urlParams.has('end_date')) {
        const startDate = new Date();
        startDate.setDate(startDate.getDate() - 30);
        
        document.getElementById('start_date').value = startDate.toISOString().split('T')[0];
        document.getElementById('end_date').value = new Date().toISOString().split('T')[0];
    }
    
     // إظهار نوع الصيانة المحدد حالياً
    const maintenanceType = urlParams.get('maintenance_type');
    if (maintenanceType) {
        document.getElementById('maintenance_type').value = maintenanceType;
    }
});

// دالة الطباعة المحترفة
function printReport() {
    // إنشاء محتوى الطباعة
    const printContent = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>تقرير الصيانة - {{ config('app.name') }}</title>
            <style>
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    margin: 0;
                    padding: 20px;
                    color: #333;
                    background: white;
                }
                
                .print-container {
                    max-width: 100%;
                }
                
                .print-header {
                    text-align: center;
                    margin-bottom: 2rem;
                    padding-bottom: 1rem;
                    border-bottom: 2px solid #28a745;
                }
                
                .company-info {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-bottom: 1rem;
                }
                
                .logo {
                    height: 80px;
                    margin-left: 20px;
                }
                
                .company-text {
                    text-align: right;
                }
                
                .company-name {
                    font-size: 24px;
                    font-weight: bold;
                    color: #28a745;
                    margin: 0;
                }
                
                .report-title {
                    font-size: 20px;
                    margin: 10px 0 5px 0;
                    color: #333;
                }
                
                .report-period {
                    color: #666;
                    margin: 0;
                }
                
                .print-date {
                    color: #666;
                    margin: 0;
                }
                
                .stats-grid {
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 15px;
                    margin: 2rem 0;
                }
                
                .stat-card {
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    padding: 15px;
                    text-align: center;
                    background: #f8f9fa;
                }
                
                .stat-number {
                    font-size: 24px;
                    font-weight: bold;
                    margin-bottom: 5px;
                }
                
                .stat-label {
                    color: #666;
                    font-size: 14px;
                }
                
                .table-container {
                    margin-top: 2rem;
                }
                
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 1rem;
                }
                
                th {
                    background: #343a40 !important;
                    color: white;
                    padding: 12px 8px;
                    text-align: right;
                    border: 1px solid #454d55;
                    font-weight: bold;
                }
                
                td {
                    padding: 10px 8px;
                    border: 1px solid #ddd;
                    text-align: right;
                }
                
                tfoot th {
                    background: #f8f9fa !important;
                    color: #333;
                    font-weight: bold;
                }
                
                .badge {
                    display: inline-block;
                    padding: 4px 8px;
                    border: 1px solid #000;
                    border-radius: 4px;
                    font-size: 12px;
                    font-weight: bold;
                }
                
                .text-primary { color: #007bff; }
                .text-success { color: #28a745; }
                .text-warning { color: #ffc107; }
                .text-info { color: #17a2b8; }
                
                .print-footer {
                    text-align: center;
                    margin-top: 3rem;
                    padding-top: 1rem;
                    border-top: 1px solid #ddd;
                    color: #666;
                    font-size: 12px;
                }
                
                @page {
                    size: A4 landscape;
                    margin: 20mm;
                }
                
                @media print {
                    body {
                        margin: 0;
                        padding: 0;
                    }
                    
                    .print-container {
                        padding: 0;
                    }
                }
            </style>
        </head>
        <body>
            <div class="print-container">
                <!-- رأس التقرير -->
                <div class="print-header">
                    <div class="company-info">
                        <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" class="logo">
                        
                        <div class="company-text">
                            <h1 class="company-name">{{ config('app.company_name', 'إدارة السيارات') }}</h1>
                            <h2 class="report-title">تقرير إجمالي الصيانة للسيارات</h2>
                        </div>
                    </div>
                    <p class="report-period">الفترة: من {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} إلى {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
                    @if(request('maintenance_type'))
                    <p class="report-type">نوع الصيانة: {{ request('maintenance_type') }}</p>
                    @endif
                    <p class="print-date">تاريخ الطباعة: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
                </div>
                
                <!-- الإحصائيات -->
                @if($vehiclesMaintenance->count() > 0)
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number text-primary">{{ $vehiclesMaintenance->count() }}</div>
                        <div class="stat-label">عدد السيارات</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number text-success">{{ $vehiclesMaintenance->sum('maintenance_count') }}</div>
                        <div class="stat-label">إجمالي عمليات الصيانة</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number text-warning">{{ number_format($vehiclesMaintenance->sum('total_cost_sum'), 2) }}</div>
                        <div class="stat-label">التكلفة الإجمالية</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number text-info">{{ number_format($vehiclesMaintenance->sum('labor_cost_sum'), 2) }}</div>
                        <div class="stat-label">أجرة الفني</div>
                    </div>
                </div>
                
                <!-- الجدول -->
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم السيارة</th>
                                <th>رقم اللوحة</th>
                                <th>عدد عمليات الصيانة</th>
                                <th>أجرة الفني</th>
                                <th>تكلفة قطع الغيار</th>
                                <th>التكلفة الإجمالية</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vehiclesMaintenance as $index => $vehicle)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $vehicle->name }}</strong><br>
                                    <small>{{ $vehicle->model }} - {{ $vehicle->year }}</small>
                                </td>
                                <td>
                                    <span class="badge">{{ $vehicle->plate_number }}</span>
                                </td>
                                <td>
                                    <span class="badge">{{ $vehicle->maintenance_count }}</span>
                                </td>
                                <td>{{ number_format($vehicle->labor_cost_sum, 2) }} د.ك</td>
                                <td>{{ number_format($vehicle->parts_cost_sum, 2) }} د.ك</td>
                                <td>{{ number_format($vehicle->total_cost_sum, 2) }} د.ك</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">الإجمالي</th>
                                <th>{{ $vehiclesMaintenance->sum('maintenance_count') }}</th>
                                <th>{{ number_format($vehiclesMaintenance->sum('labor_cost_sum'), 2) }} د.ك</th>
                                <th>{{ number_format($vehiclesMaintenance->sum('parts_cost_sum'), 2) }} د.ك</th>
                                <th>{{ number_format($vehiclesMaintenance->sum('total_cost_sum'), 2) }} د.ك</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @else
                <div style="text-align: center; padding: 3rem; color: #666;">
                    <h3>لا توجد بيانات للعرض</h3>
                    <p>لا توجد عمليات صيانة في الفترة المحددة</p>
                </div>
                @endif
                
                <!-- تذييل -->
                <div class="print-footer">
                    <p>تم إنشاء هذا التقرير بواسطة نظام إدارة السيارات - {{ config('app.name', 'شركة السيارات') }}</p>
                </div>
            </div>
        </body>
        </html>
    `;
    
    // فتح نافذة الطباعة
    const printWindow = window.open('', '_blank');
    printWindow.document.open();
    printWindow.document.write(printContent);
    printWindow.document.close();
    
    // الانتظار حتى يتم تحميل المحتوى ثم الطباعة مع إغلاق النافذة بعد الطباعة
    setTimeout(function() {
        printWindow.print();
        
        // إغلاق النافذة بعد الطباعة مباشرة
        printWindow.onafterprint = function() {
            printWindow.close();
        };
        
        // بديل للإغلاق في حالة عدم دعم onafterprint
        setTimeout(function() {
            printWindow.close();
        }, 500);
        
    }, 250);
}
</script>
@endsection