@extends('layouts.app')

@section('title', 'سجل الصيانة - ' . $vehicle->name)

@section('content')
<style>
    .maintenance-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    
    /* تنسيقات الطباعة */
    @media print {
        .no-print {
            display: none !important;
        }
        
        .maintenance-header {
            background: #667eea !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
        
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0,0,0,.05) !important;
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
            border-bottom: 2px solid #667eea;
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

<div class="container-fluid py-4" id="container">
    <!-- رأس الصفحة -->
    <div class="maintenance-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-5 fw-bold mb-2">سجل الصيانة</h1>
                <p class="lead mb-0">
                    <span class="badge bg-light text-dark fs-6 me-2">{{ $vehicle->name }}</span>
                    <span class="badge bg-warning fs-6 me-2">{{ $vehicle->plate_number }}</span>
                </p>
            </div>
            <div class="col-md-6 text-end">
                <div class="btn-group no-print">
                    @can('إضافة')
                    <a href="{{ route('vehicles.maintenance.create', $vehicle->id) }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>إضافة صيانة
                    </a>
                    @endcan
                    <button onclick="printMaintenanceReport()" class="btn btn-light">
                        <i class="fas fa-print me-2"></i>طباعة التقرير
                    </button>
                    <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-outline-light">
                        <i class="fas fa-arrow-left me-2"></i>رجوع للسيارة
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- محتوى الطباعة -->
    <div class="print-logo">
        <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
            <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" style="height: 80px; margin-left: 20px;">
            <div style="text-align: right;">
                <h2 style="margin: 0; color: #667eea;">{{ config('app.company_name', 'إدارة السيارات') }}</h2>
                <p style="margin: 0; color: #666;">سجل الصيانة - {{ $vehicle->name }}</p>
            </div>
        </div>
    </div>

    <div class="print-header">
        <h3>سجل الصيانة - {{ $vehicle->name }}</h3>
        <p>رقم اللوحة: {{ $vehicle->plate_number }} | الموديل: {{ $vehicle->model }} - {{ $vehicle->year }}</p>
        <p>تاريخ الطباعة: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    </div>

    <!-- إحصائيات -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body text-center">
                    <h3 class="text-primary">{{ $vehicle->maintenances->count() }}</h3>
                    <p class="text-muted mb-0">إجمالي الصيانة</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body text-center">
                    <h3 class="text-success">{{ number_format($vehicle->maintenances->sum('total_cost'), 2) }}</h3>
                    <p class="text-muted mb-0">التكلفة الإجمالية</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body text-center">
                    <h3 class="text-warning">{{ number_format($vehicle->maintenances->sum('labor_cost'), 2) }}</h3>
                    <p class="text-muted mb-0">أجرة الفني</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body text-center">
                    <h3 class="text-info">{{ number_format($vehicle->maintenances->sum('parts_cost'), 2) }}</h3>
                    <p class="text-muted mb-0">قطع الغيار</p>
                </div>
            </div>
        </div>
    </div>

    <!-- جدول الصيانة -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>سجل الصيانة
            </h5>
        </div>
        <div class="card-body">
            @if($vehicle->maintenances->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>التاريخ</th>
                                <th>نوع الصيانة</th>
                                <th>الوصف</th>
                                <th>التكلفة</th>
                                <th>الكيلومتر</th>
                                <th>الفني</th>
                                <th class="no-print">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vehicle->maintenances as $maintenance)
                            <tr>
                                <td>{{ $maintenance->maintenance_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $maintenance->maintenance_type == 'دورية' ? 'success' : ($maintenance->maintenance_type == 'طارئة' ? 'danger' : 'warning') }}">
                                        {{ $maintenance->maintenance_type }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($maintenance->description, 50) }}</td>
                                <td>
                                    <strong>{{ number_format($maintenance->total_cost, 2) }} دينار</strong>
                                    <br>
                                    <small class="text-muted">
                                        عمالة: {{ number_format($maintenance->labor_cost, 2) }} |
                                        قطع: {{ number_format($maintenance->parts_cost, 2) }}
                                    </small>
                                </td>
                                <td>{{ number_format($maintenance->mileage) }}</td>
                                <td>{{ $maintenance->technician ?? '-' }}</td>
                                <td class="no-print">
                                    <a href="{{ route('vehicles.maintenance.show', [$vehicle->id, $maintenance->id]) }}" 
                                       class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('حذف')
                                    <form action="{{ route('vehicles.maintenance.destroy', [$vehicle->id, $maintenance->id]) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('هل أنت متأكد من حذف هذه الصيانة؟')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3">الإجمالي</th>
                                <th>{{ number_format($vehicle->maintenances->sum('total_cost'), 2) }} دينار</th>
                                <th>-</th>
                                <th>-</th>
                                <th class="no-print"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-tools fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">لا توجد سجلات صيانة</h5>
                    <p class="text-muted">ابدأ بإضافة أول صيانة للسيارة</p>
                    @can('إضافة')
                    <a href="{{ route('vehicles.maintenance.create', $vehicle->id) }}" class="btn btn-primary no-print">
                        <i class="fas fa-plus me-1"></i>إضافة أول صيانة
                    </a>
                    @endcan
                </div>
            @endif
        </div>
    </div>

    <!-- تذييل الطباعة -->
    <div class="print-footer">
        <p>تم إنشاء هذا التقرير بواسطة نظام إدارة السيارات - {{ config('app.name', 'شركة السيارات') }}</p>
    </div>
</div>

<script>
// دالة الطباعة المحترفة لسجل الصيانة
function printMaintenanceReport() {
    // إنشاء محتوى الطباعة
    const printContent = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>سجل الصيانة - {{ $vehicle->name }}</title>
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
                    border-bottom: 2px solid #667eea;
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
                    color: #667eea;
                    margin: 0;
                }
                
                .report-title {
                    font-size: 20px;
                    margin: 10px 0 5px 0;
                    color: #333;
                }
                
                .vehicle-info {
                    color: #666;
                    margin: 5px 0;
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
                
                .bg-success { background-color: #28a745 !important; color: white; }
                .bg-danger { background-color: #dc3545 !important; color: white; }
                .bg-warning { background-color: #ffc107 !important; color: #212529; }
                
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
                            <h2 class="report-title">سجل الصيانة - {{ $vehicle->name }}</h2>
                        </div>
                    </div>
                    <p class="vehicle-info">رقم اللوحة: {{ $vehicle->plate_number }} | الموديل: {{ $vehicle->model }} - {{ $vehicle->year }}</p>
                    <p class="print-date">تاريخ الطباعة: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
                </div>
                
                <!-- الإحصائيات -->
                @if($vehicle->maintenances->count() > 0)
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number text-primary">{{ $vehicle->maintenances->count() }}</div>
                        <div class="stat-label">إجمالي الصيانة</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number text-success">{{ number_format($vehicle->maintenances->sum('total_cost'), 2) }}</div>
                        <div class="stat-label">التكلفة الإجمالية</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number text-warning">{{ number_format($vehicle->maintenances->sum('labor_cost'), 2) }}</div>
                        <div class="stat-label">أجرة الفني</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number text-info">{{ number_format($vehicle->maintenances->sum('parts_cost'), 2) }}</div>
                        <div class="stat-label">قطع الغيار</div>
                    </div>
                </div>
                
                <!-- الجدول -->
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>التاريخ</th>
                                <th>نوع الصيانة</th>
                                <th>الوصف</th>
                                <th>التكلفة الإجمالية</th>
                                <th>أجرة الفني</th>
                                <th>قطع الغيار</th>
                                <th>الكيلومتر</th>
                                <th>الفني</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vehicle->maintenances as $index => $maintenance)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $maintenance->maintenance_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $maintenance->maintenance_type == 'دورية' ? 'success' : ($maintenance->maintenance_type == 'طارئة' ? 'danger' : 'warning') }}">
                                        {{ $maintenance->maintenance_type }}
                                    </span>
                                </td>
                                <td>{{ $maintenance->description }}</td>
                                <td>{{ number_format($maintenance->total_cost, 2) }} د.ك</td>
                                <td>{{ number_format($maintenance->labor_cost, 2) }} د.ك</td>
                                <td>{{ number_format($maintenance->parts_cost, 2) }} د.ك</td>
                                <td>{{ number_format($maintenance->mileage) }}</td>
                                <td>{{ $maintenance->technician ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4">الإجمالي</th>
                                <th>{{ number_format($vehicle->maintenances->sum('total_cost'), 2) }} د.ك</th>
                                <th>{{ number_format($vehicle->maintenances->sum('labor_cost'), 2) }} د.ك</th>
                                <th>{{ number_format($vehicle->maintenances->sum('parts_cost'), 2) }} د.ك</th>
                                <th colspan="2">-</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @else
                <div style="text-align: center; padding: 3rem; color: #666;">
                    <h3>لا توجد سجلات صيانة</h3>
                    <p>لا توجد عمليات صيانة مسجلة لهذه السيارة</p>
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