@extends('layouts.app')

@section('title', 'تفاصيل الصيانة - ' . $maintenance->vehicle->name)

@section('content')
<style>
    .maintenance-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .detail-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 1.5rem;
    }
    
    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .detail-item:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        font-weight: 600;
        color: #495057;
        min-width: 150px;
    }
    
    .detail-value {
        color: #6c757d;
        text-align: left;
    }
    
    .image-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }
    
    .image-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    
    .image-item:hover {
        transform: translateY(-5px);
    }
    
    .image-item img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        cursor: pointer;
    }
    
    .image-actions {
        position: absolute;
        top: 5px;
        right: 5px;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .image-item:hover .image-actions {
        opacity: 1;
    }
    
    .delete-image-btn {
        background: rgba(255,0,0,0.8);
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        cursor: pointer;
    }
    
    .no-images {
        text-align: center;
        padding: 2rem;
        color: #6c757d;
    }
    
    .no-images i {
        font-size: 3rem;
        margin-bottom: 1rem;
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
        
        .image-gallery {
            display: none !important;
        }
    }
    
    .print-logo, .print-header, .print-footer {
        display: none;
    }
</style>

<div class="container-fluid py-4">
    <!-- رأس الصفحة -->
    <div class="maintenance-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-5 fw-bold mb-2">تفاصيل الصيانة</h1>
                <p class="lead mb-0">
                    <span class="badge bg-light text-dark fs-6 me-2">{{ $maintenance->vehicle->name }}</span>
                    <span class="badge bg-warning fs-6 me-2">{{ $maintenance->vehicle->plate_number }}</span>
                    <span class="badge bg-{{ $maintenance->maintenance_type == 'دورية' ? 'success' : ($maintenance->maintenance_type == 'طارئة' ? 'danger' : 'warning') }} fs-6">
                        {{ $maintenance->maintenance_type }}
                    </span>
                </p>
            </div>
            <div class="col-md-6 text-end">
                <div class="btn-group no-print">
                    <button onclick="printMaintenanceDetails()" class="btn btn-light">
                        <i class="fas fa-print me-2"></i>طباعة التقرير
                    </button>
                    <a href="{{ route('vehicles.maintenance.index', $maintenance->vehicle_id) }}" class="btn btn-outline-light">
                        <i class="fas fa-arrow-left me-2"></i>رجوع للسجل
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
                <p style="margin: 0; color: #666;">تفاصيل الصيانة - {{ $maintenance->vehicle->name }}</p>
            </div>
        </div>
    </div>

    <div class="print-header">
        <h3>تفاصيل الصيانة - {{ $maintenance->vehicle->name }}</h3>
        <p>رقم اللوحة: {{ $maintenance->vehicle->plate_number }} | نوع الصيانة: {{ $maintenance->maintenance_type }}</p>
        <p>تاريخ الطباعة: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="row">
        <!-- العمود الأيسر - معلومات الصيانة -->
        <div class="col-lg-6">
            <!-- المعلومات الأساسية -->
            <div class="card detail-card">
                <div class="card-header">
                    <i class="fas fa-info-circle me-2"></i>معلومات الصيانة
                </div>
                <div class="card-body">
                    <div class="detail-item">
                        <span class="detail-label">تاريخ الصيانة:</span>
                        <span class="detail-value">{{ $maintenance->maintenance_date->format('d/m/Y') }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">نوع الصيانة:</span>
                        <span class="detail-value">
                            <span class="badge bg-{{ $maintenance->maintenance_type == 'دورية' ? 'success' : ($maintenance->maintenance_type == 'طارئة' ? 'danger' : 'warning') }}">
                                {{ $maintenance->maintenance_type }}
                            </span>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">الكيلومترات:</span>
                        <span class="detail-value">{{ number_format($maintenance->mileage) }} كم</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">الفني:</span>
                        <span class="detail-value">{{ $maintenance->technician ?? 'غير محدد' }}</span>
                    </div>
                </div>
            </div>

            <!-- التكاليف -->
            <div class="card detail-card">
                <div class="card-header">
                    <i class="fas fa-money-bill me-2"></i>التكاليف
                </div>
                <div class="card-body">
                    <div class="detail-item">
                        <span class="detail-label">أجرة الفني:</span>
                        <span class="detail-value">{{ number_format($maintenance->labor_cost, 2) }} دينار</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">قطع الغيار:</span>
                        <span class="detail-value">{{ number_format($maintenance->parts_cost, 2) }} دينار</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">التكلفة الإجمالية:</span>
                        <span class="detail-value">
                            <strong class="text-success">{{ number_format($maintenance->total_cost, 2) }} دينار</strong>
                        </span>
                    </div>
                </div>
            </div>

            <!-- الصيانة القادمة -->
            @if($maintenance->next_maintenance_date || $maintenance->next_maintenance_km)
            <div class="card detail-card">
                <div class="card-header">
                    <i class="fas fa-calendar-alt me-2"></i>الصيانة القادمة
                </div>
                <div class="card-body">
                    @if($maintenance->next_maintenance_date)
                    <div class="detail-item">
                        <span class="detail-label">التاريخ:</span>
                        <span class="detail-value">{{ \Carbon\Carbon::parse($maintenance->next_maintenance_date)->format('d/m/Y') }}</span>
                    </div>
                    @endif
                    @if($maintenance->next_maintenance_km)
                    <div class="detail-item">
                        <span class="detail-label">الكيلومتر:</span>
                        <span class="detail-value">{{ number_format($maintenance->next_maintenance_km) }} كم</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- العمود الأيمن - الوصف وقطع الغيار -->
        <div class="col-lg-6">
            <!-- وصف الصيانة -->
            <div class="card detail-card">
                <div class="card-header">
                    <i class="fas fa-clipboard-list me-2"></i>وصف الصيانة
                </div>
                <div class="card-body">
                    <p class="card-text">{{ $maintenance->description }}</p>
                </div>
            </div>

            <!-- صور الصيانة -->
            <div class="card detail-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-images me-2"></i>صور الصيانة
                    </div>
                    <span class="badge bg-info">{{ count($maintenance->images ?? []) }} صورة</span>
                </div>
                <div class="card-body">
                    @if($maintenance->images && count($maintenance->images) > 0)
                        <div class="image-gallery">
                            @foreach($maintenance->images as $index => $image)
                            <div class="image-item">
                                <img src="{{ asset('public/storage/' . $image) }}" 
                                     alt="صورة الصيانة {{ $index + 1 }}"
                                     onclick="window.open('{{ asset('public/storage/' . $image) }}', '_blank')"
                                     style="cursor: pointer;"
                                     title="انقر لفتح الصورة في نافذة جديدة">
                                <div class="image-actions no-print">
                                    <form action="{{ route('vehicles.maintenance.deleteImage', [$maintenance->vehicle_id, $maintenance->id, $index]) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-image-btn" 
                                                onclick="return confirm('هل أنت متأكد من حذف هذه الصورة؟')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-images">
                            <i class="fas fa-camera"></i>
                            <p class="mb-0">لا توجد صور مرفقة</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- قطع الغيار -->
            <div class="card detail-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-cogs me-2"></i>قطع الغيار المستخدمة
                    </div>
                    <span class="badge bg-primary">{{ $maintenance->parts->count() }} قطعة</span>
                </div>
                <div class="card-body">
                    @if($maintenance->parts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>اسم القطعة</th>
                                        <th>الكمية</th>
                                        <th>سعر الوحدة</th>
                                        <th>الإجمالي</th>
                                        <th>المورد</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($maintenance->parts as $part)
                                    <tr>
                                        <td>{{ $part->part_name }}</td>
                                        <td>{{ $part->quantity }}</td>
                                        <td>{{ number_format($part->unit_cost, 2) }} دينار</td>
                                        <td>{{ number_format($part->total_cost, 2) }} دينار</td>
                                        <td>{{ $part->supplier ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-light">
                                        <th colspan="3">الإجمالي</th>
                                        <th colspan="2">{{ number_format($maintenance->parts->sum('total_cost'), 2) }} دينار</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-box-open fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">لا توجد قطع غيار مسجلة</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- الملاحظات -->
            @if($maintenance->notes)
            <div class="card detail-card">
                <div class="card-header">
                    <i class="fas fa-sticky-note me-2"></i>ملاحظات إضافية
                </div>
                <div class="card-body">
                    <p class="card-text">{{ $maintenance->notes }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- أزرار الإجراءات -->
    <div class="row mt-4 no-print">
        <div class="col-12 text-center">
            <div class="btn-group">
                <a href="{{ route('vehicles.maintenance.index', $maintenance->vehicle_id) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>رجوع للسجل
                </a>
                @can('حذف')
                <form action="{{ route('vehicles.maintenance.destroy', [$maintenance->vehicle_id, $maintenance->id]) }}" 
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('هل أنت متأكد من حذف هذه الصيانة؟')">
                        <i class="fas fa-trash me-2"></i>حذف الصيانة
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>

    <!-- تذييل الطباعة -->
    <div class="print-footer">
        <p>تم إنشاء هذا التقرير بواسطة نظام إدارة السيارات - {{ config('app.name', 'شركة السيارات') }}</p>
    </div>
</div>

<script>
// دالة الطباعة المحترفة لتفاصيل الصيانة
function printMaintenanceDetails() {
    // إنشاء محتوى الطباعة
    const printContent = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>تفاصيل الصيانة - {{ $maintenance->vehicle->name }}</title>
            <style>
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    margin: 0;
                    padding: 10px;
                    color: #333;
                    background: white;
                    font-size: 12px;
                    line-height: 1.3;
                }
                
                .print-container {
                    max-width: 100%;
                }
                
                .print-header {
                    text-align: center;
                    margin-bottom: 1rem;
                    padding-bottom: 0.5rem;
                    border-bottom: 1px solid #667eea;
                }
                
                .company-info {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-bottom: 0.5rem;
                }
                
                .logo {
                    height: 50px;
                    margin-left: 15px;
                }
                
                .company-text {
                    text-align: right;
                }
                
                .company-name {
                    font-size: 16px;
                    font-weight: bold;
                    color: #667eea;
                    margin: 0;
                }
                
                .report-title {
                    font-size: 14px;
                    margin: 5px 0 3px 0;
                    color: #333;
                }
                
                .vehicle-info {
                    color: #666;
                    margin: 3px 0;
                    font-size: 11px;
                }
                
                .print-date {
                    color: #666;
                    margin: 0;
                    font-size: 10px;
                }
                
                .details-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 10px;
                    margin: 1rem 0;
                }
                
                .section {
                    border: 1px solid #ddd;
                    border-radius: 5px;
                    padding: 8px;
                    margin-bottom: 10px;
                    background: #f8f9fa;
                    page-break-inside: avoid;
                }
                
                .section-header {
                    font-weight: bold;
                    color: #667eea;
                    margin-bottom: 6px;
                    padding-bottom: 3px;
                    border-bottom: 1px solid #ddd;
                    font-size: 11px;
                }
                
                .detail-row {
                    display: flex;
                    justify-content: space-between;
                    padding: 4px 0;
                    border-bottom: 1px solid #eee;
                    font-size: 10px;
                }
                
                .detail-row:last-child {
                    border-bottom: none;
                }
                
                .detail-label {
                    font-weight: 600;
                    color: #495057;
                }
                
                .detail-value {
                    color: #6c757d;
                }
                
                .table-container {
                    margin-top: 0.5rem;
                }
                
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 0.5rem;
                    font-size: 9px;
                }
                
                th {
                    background: #343a40 !important;
                    color: white;
                    padding: 6px 4px;
                    text-align: right;
                    border: 1px solid #454d55;
                    font-weight: bold;
                }
                
                td {
                    padding: 5px 3px;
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
                    padding: 2px 4px;
                    border: 1px solid #000;
                    border-radius: 3px;
                    font-size: 8px;
                    font-weight: bold;
                }
                
                .bg-success { background-color: #28a745 !important; color: white; }
                .bg-danger { background-color: #dc3545 !important; color: white; }
                .bg-warning { background-color: #ffc107 !important; color: #212529; }
                
                .text-success { color: #28a745; }
                .text-center { text-align: center; }
                
                .description-text, .notes-text {
                    padding: 5px;
                    line-height: 1.3;
                    font-size: 10px;
                    max-height: 80px;
                    overflow: hidden;
                }
                
                .print-footer {
                    text-align: center;
                    margin-top: 1rem;
                    padding-top: 0.5rem;
                    border-top: 1px solid #ddd;
                    color: #666;
                    font-size: 9px;
                }
                
                @page {
                    size: A4 portrait;
                    margin: 5mm;
                }
                
                @media print {
                    body {
                        margin: 0;
                        padding: 5px;
                    }
                    
                    .print-container {
                        padding: 0;
                    }
                    
                    .section {
                        margin-bottom: 8px;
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
                            <h2 class="report-title">تفاصيل الصيانة - {{ $maintenance->vehicle->name }}</h2>
                        </div>
                    </div>
                    <p class="vehicle-info">رقم اللوحة: {{ $maintenance->vehicle->plate_number }} | الموديل: {{ $maintenance->vehicle->model }} - {{ $maintenance->vehicle->year }}</p>
                    <p class="print-date">تاريخ الطباعة: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
                </div>
                
                <div class="details-grid">
                    <!-- العمود الأيسر -->
                    <div>
                        <!-- معلومات الصيانة -->
                        <div class="section">
                            <div class="section-header">معلومات الصيانة</div>
                            <div class="detail-row">
                                <span class="detail-label">التاريخ:</span>
                                <span class="detail-value">{{ $maintenance->maintenance_date->format('d/m/Y') }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">النوع:</span>
                                <span class="detail-value">
                                    <span class="badge bg-{{ $maintenance->maintenance_type == 'دورية' ? 'success' : ($maintenance->maintenance_type == 'طارئة' ? 'danger' : 'warning') }}">
                                        {{ $maintenance->maintenance_type }}
                                    </span>
                                </span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">الكيلومتر:</span>
                                <span class="detail-value">{{ number_format($maintenance->mileage) }} كم</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">الفني:</span>
                                <span class="detail-value">{{ $maintenance->technician ?? 'غير محدد' }}</span>
                            </div>
                        </div>
                        
                        <!-- التكاليف -->
                        <div class="section">
                            <div class="section-header">التكاليف</div>
                            <div class="detail-row">
                                <span class="detail-label">أجرة الفني:</span>
                                <span class="detail-value">{{ number_format($maintenance->labor_cost, 2) }} د.ك</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">قطع الغيار:</span>
                                <span class="detail-value">{{ number_format($maintenance->parts_cost, 2) }} د.ك</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">الإجمالي:</span>
                                <span class="detail-value text-success">{{ number_format($maintenance->total_cost, 2) }} د.ك</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- العمود الأيمن -->
                    <div>
                        <!-- وصف الصيانة -->
                        <div class="section">
                            <div class="section-header">وصف الصيانة</div>
                            <div class="description-text">{{ $maintenance->description }}</div>
                        </div>
                        
                        <!-- الصيانة القادمة -->
                        @if($maintenance->next_maintenance_date || $maintenance->next_maintenance_km)
                        <div class="section">
                            <div class="section-header">الصيانة القادمة</div>
                            @if($maintenance->next_maintenance_date)
                            <div class="detail-row">
                                <span class="detail-label">التاريخ:</span>
                                <span class="detail-value">{{ \Carbon\Carbon::parse($maintenance->next_maintenance_date)->format('d/m/Y') }}</span>
                            </div>
                            @endif
                            @if($maintenance->next_maintenance_km)
                            <div class="detail-row">
                                <span class="detail-label">الكيلومتر:</span>
                                <span class="detail-value">{{ number_format($maintenance->next_maintenance_km) }} كم</span>
                            </div>
                            @endif
                        </div>
                        @endif
                        
                        <!-- الملاحظات -->
                        @if($maintenance->notes)
                        <div class="section">
                            <div class="section-header">ملاحظات</div>
                            <div class="notes-text">{{ $maintenance->notes }}</div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- قطع الغيار -->
                @if($maintenance->parts->count() > 0)
                <div class="section">
                    <div class="section-header">قطع الغيار المستخدمة ({{ $maintenance->parts->count() }} قطعة)</div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>اسم القطعة</th>
                                    <th>الكمية</th>
                                    <th>سعر الوحدة</th>
                                    <th>الإجمالي</th>
                                    <th>المورد</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($maintenance->parts as $part)
                                <tr>
                                    <td>{{ $part->part_name }}</td>
                                    <td>{{ $part->quantity }}</td>
                                    <td>{{ number_format($part->unit_cost, 2) }} د.ك</td>
                                    <td>{{ number_format($part->total_cost, 2) }} د.ك</td>
                                    <td>{{ $part->supplier ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3">الإجمالي</th>
                                    <th colspan="2">{{ number_format($maintenance->parts->sum('total_cost'), 2) }} د.ك</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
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