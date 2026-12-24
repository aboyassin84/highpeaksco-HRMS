@extends('layouts.app')

@section('title', 'تفاصيل الخلاطة: ' . $mixer->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 col-md-10 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-primary position-relative">
                    <a href="{{ route('mixers.index') }}" class="btn btn-outline-light position-absolute start-0 ms-3">
                        🔙 العودة
                    </a>
                    <h4 class="mb-0">🏗️ تفاصيل الخلاطة: {{ $mixer->name }}</h4>
                </div>
                <div class="card-body">
                    
                    <!-- الصور -->
                    @if($mixer->images->count() > 0)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div id="mixerImages" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    @foreach($mixer->images as $index => $image)
                                        <div class="carousel-item {{ $image->is_primary ? 'active' : '' }}">
                                            <img src="{{ asset('public/storage/' . $image->image_path) }}" 
                                                 class="d-block w-100 rounded" 
                                                 alt="صورة الخلاطة {{ $mixer->name }}" 
                                                 style="height: 400px; width: 100%; object-fit: cover;">
                                            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                                                <h5>صورة {{ $loop->iteration }}</h5>
                                                <p>{{ $image->caption ?? 'بدون وصف' }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if($mixer->images->count() > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#mixerImages" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">السابق</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#mixerImages" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">التالي</span>
                                </button>
                                @endif
                            </div>
                            
                            <!-- معرض الصور المصغرة -->
                            <div class="row mt-3">
                                @foreach($mixer->images as $image)
                                <div class="col-2 mb-2">
                                    <img src="{{ asset('public/storage/' . $image->image_path) }}" 
                                         class="img-thumbnail {{ $image->is_primary ? 'border-primary' : '' }}"
                                         style="cursor: pointer; height: 60px; object-fit: cover;"
                                         onclick="showImage({{ $loop->index }})"
                                         data-bs-toggle="tooltip" 
                                         title="{{ $image->is_primary ? 'الصورة الأساسية' : 'صورة' }}">
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- معلومات الخلاطة -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">📋 المعلومات الأساسية</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">الكود:</th>
                                            <td><strong>{{ $mixer->code }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>الاسم:</th>
                                            <td>{{ $mixer->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>المشروع:</th>
                                            <td>{{ $mixer->project->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>النوع:</th>
                                            <td>{{ $mixer->type ?? '---' }}</td>
                                        </tr>
                                        <tr>
                                            <th>بلد المنشأ:</th>
                                            <td>{{ $mixer->manufacturer_country ?? '---' }}</td>
                                        </tr>
                                        <tr>
                                            <th>نوع الخلاطة:</th>
                                            <td>
                                                <span class="badge bg-{{ $mixer->is_mobile ? 'info' : 'secondary' }}">
                                                    {{ $mixer->is_mobile ? 'متنقلة' : 'ثابتة' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0">📍 المعلومات الأضافية</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">الموقع:</th>
                                            <td>{{ $mixer->location }}</td>
                                        </tr>
                                        <tr>
                                            <th>تاريخ التركيب:</th>
                                            <td>{{ $mixer->installation_date ? date('Y-m-d', strtotime($mixer->installation_date)) : '---' }}</td>
                                        </tr>
                                        <tr>
                                            <th>انتهاء الضمان:</th>
                                            <td>
                                                @if($mixer->warranty_expiry)
                                                    @php
                                                        $warrantyDate = new DateTime($mixer->warranty_expiry);
                                                        $today = new DateTime();
                                                    @endphp
                                                    @if($warrantyDate < $today)
                                                        <span class="text-danger">
                                                            منتهي ({{ date('Y-m-d', strtotime($mixer->warranty_expiry)) }})
                                                        </span>
                                                    @else
                                                        <span class="text-success">
                                                            {{ date('Y-m-d', strtotime($mixer->warranty_expiry)) }}
                                                        </span>
                                                    @endif
                                                @else
                                                    ---
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>الحالة:</th>
                                            <td>
                                                <span class="badge bg-{{ $mixer->status == 'نشط' ? 'success' : ($mixer->status == 'تحت الصيانة' ? 'warning' : 'danger') }}">
                                                    {{ $mixer->status }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>الحالة الفنية:</th>
                                            <td>
                                                <span class="badge bg-{{ $mixer->condition == 'جيد' ? 'success' : ($mixer->condition == 'مقبول' ? 'info' : ($mixer->condition == 'يحتاج صيانة' ? 'warning' : 'danger')) }}">
                                                    {{ $mixer->condition }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>الحالة العامة:</th>
                                            <td>
                                                <span class="badge bg-{{ $mixer->is_active ? 'success' : 'danger' }}">
                                                    {{ $mixer->is_active ? 'نشط' : 'غير نشط' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- خزانات الاسمنت -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">🏭 خزانات الاسمنت</h6>
                                    <span class="badge bg-light text-dark fs-6">
                                        {{ $mixer->cement_tanks_count }} خزان
                                    </span>
                                </div>
                                <div class="card-body">
                                    @if($mixer->cement_tanks && count($mixer->cement_tanks) > 0)
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <div class="text-center p-3 border rounded bg-light">
                                                    <h4 class="text-primary">{{ $mixer->cement_tanks_count }}</h4>
                                                    <small class="text-muted">عدد الخزانات</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="text-center p-3 border rounded bg-light">
                                                    <h4 class="text-success">{{ number_format($mixer->total_cement_capacity, 0) }}</h4>
                                                    <small class="text-muted">إجمالي السعة (طن)</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="text-center p-3 border rounded bg-light">
                                                    <h4 class="text-info">{{ number_format($mixer->total_cement_capacity / max($mixer->cement_tanks_count, 1), 0) }}</h4>
                                                    <small class="text-muted">متوسط السعة (طن)</small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm">
                                                <thead class="table-warning">
                                                    <tr>
                                                        <th class="text-center">#</th>
                                                        <th class="text-center">الخزان</th>
                                                        <th class="text-center">السعة (طن)</th>
                                                        <th class="text-center">النسبة</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($mixer->cement_tanks as $index => $capacity)
                                                    <tr>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td class="text-center">خزان اسمنت {{ $index + 1 }}</td>
                                                        <td class="text-center fw-bold">{{ number_format($capacity, 0) }}</td>
                                                        <td>
                                                            <div class="progress" style="height: 20px;">
                                                                @php
                                                                    $maxCapacity = max($mixer->cement_tanks);
                                                                    $percentage = $maxCapacity > 0 ? ($capacity / $maxCapacity) * 100 : 0;
                                                                @endphp
                                                                <div class="progress-bar bg-warning" 
                                                                     role="progressbar" 
                                                                     style="width: {{ $percentage }}%"
                                                                     aria-valuenow="{{ $percentage }}" 
                                                                     aria-valuemin="0" 
                                                                     aria-valuemax="100">
                                                                    {{ number_format($percentage, 0) }}%
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                    <tr class="table-secondary fw-bold">
                                                        <td colspan="2" class="text-center">الإجمالي</td>
                                                        <td class="text-center">{{ number_format($mixer->total_cement_capacity, 0) }}</td>
                                                        <td class="text-center">100%</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <div class="fs-1 text-muted">🏭</div>
                                            <h6 class="text-muted">لا توجد خزانات اسمنت</h6>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- خزانات الماء -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">💧 خزانات الماء</h6>
                                    <span class="badge bg-light text-dark fs-6">
                                        {{ $mixer->water_tanks_count }} خزان
                                    </span>
                                </div>
                                <div class="card-body">
                                    @if($mixer->water_tanks && count($mixer->water_tanks) > 0)
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <div class="text-center p-3 border rounded bg-light">
                                                    <h4 class="text-primary">{{ $mixer->water_tanks_count }}</h4>
                                                    <small class="text-muted">عدد الخزانات</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="text-center p-3 border rounded bg-light">
                                                    <h4 class="text-success">{{ number_format($mixer->total_water_capacity, 0) }}</h4>
                                                    <small class="text-muted">إجمالي السعة (لتر)</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <div class="text-center p-3 border rounded bg-light">
                                                    <h4 class="text-info">{{ number_format($mixer->total_water_capacity / max($mixer->water_tanks_count, 1), 0) }}</h4>
                                                    <small class="text-muted">متوسط السعة (لتر)</small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm">
                                                <thead class="table-info">
                                                    <tr>
                                                        <th class="text-center">#</th>
                                                        <th class="text-center">الخزان</th>
                                                        <th class="text-center">السعة (لتر)</th>
                                                        <th class="text-center">النسبة</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($mixer->water_tanks as $index => $capacity)
                                                    <tr>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td class="text-center">خزان ماء {{ $index + 1 }}</td>
                                                        <td class="text-center fw-bold">{{ number_format($capacity, 0) }}</td>
                                                        <td>
                                                            <div class="progress" style="height: 20px;">
                                                                @php
                                                                    $maxCapacity = max($mixer->water_tanks);
                                                                    $percentage = $maxCapacity > 0 ? ($capacity / $maxCapacity) * 100 : 0;
                                                                @endphp
                                                                <div class="progress-bar bg-info" 
                                                                     role="progressbar" 
                                                                     style="width: {{ $percentage }}%"
                                                                     aria-valuenow="{{ $percentage }}" 
                                                                     aria-valuemin="0" 
                                                                     aria-valuemax="100">
                                                                    {{ number_format($percentage, 0) }}%
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                    <tr class="table-secondary fw-bold">
                                                        <td colspan="2" class="text-center">الإجمالي</td>
                                                        <td class="text-center">{{ number_format($mixer->total_water_capacity, 0) }}</td>
                                                        <td class="text-center">100%</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <div class="fs-1 text-muted">💧</div>
                                            <h6 class="text-muted">لا توجد خزانات ماء</h6>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- الكمبرسور -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-secondary text-white">
                                    <h6 class="mb-0">🌀 الكمبرسور</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-6 mb-3">
                                            <div class="p-3 border rounded bg-light">
                                                <h5>هل يوجد كمبرسور؟</h5>
                                                @if($mixer->has_compressor)
                                                    <span class="badge bg-success fs-5">نعم ✓</span>
                                                @else
                                                    <span class="badge bg-danger fs-5">لا ✗</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($mixer->has_compressor)
                                        <div class="col-md-6 mb-3">
                                            <div class="p-3 border rounded bg-light">
                                                <h5>سعة الكمبرسور</h5>
                                                <h3 class="text-primary">{{ number_format($mixer->compressor_capacity, 0) }}</h3>
                                                <small class="text-muted">لتر</small>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- الملاحظات -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-dark text-white">
                                    <h6 class="mb-0">📝 الملاحظات</h6>
                                </div>
                                <div class="card-body">
                                    @if($mixer->notes)
                                        <div class="bg-light p-3 rounded">
                                            {{ $mixer->notes }}
                                        </div>
                                    @else
                                        <p class="text-muted text-center">لا توجد ملاحظات</p>
                                    @endif
                                    <hr>
                                    <div class="row text-muted small">
                                        <div class="col-md-6">
                                            <i class="fas fa-user"></i> أضيف بواسطة: {{ $mixer->createdBy->name ?? 'غير معروف' }}
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <i class="fas fa-clock"></i> تاريخ الإضافة: {{ $mixer->created_at->format('Y-m-d H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- أزرار الإجراءات -->
                    <div class="text-center mt-4">
                        <div class="btn-group" role="group">
                            <a href="{{ route('mixers.index') }}" class="btn btn-secondary">
                                🔙 العودة للقائمة
                            </a>
                            <a href="{{ route('mixers.edit', $mixer->id) }}" class="btn btn-warning">
                                ✏️ تعديل
                            </a>
                            <form action="{{ route('mixers.destroy', $mixer->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('هل أنت متأكد من حذف الخلاطة {{ $mixer->name }}؟')">
                                    🗑️ حذف
                                </button>
                            </form>
                            <button class="btn btn-success" onclick="printMixerCard({{ $mixer->id }})">
                                🖨️ طباعة البطاقة
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ستايل خاص للطباعة -->
<style>
    @media print {
        /* إخفاء العناصر غير المرغوب فيها */
        .btn,
        .carousel-control,
        .progress,
        .no-print {
            display: none !important;
        }
        
        /* عرض الصور */
        .carousel-item {
            display: block !important;
            opacity: 1 !important;
        }
        
        .carousel-item:not(.active) {
            display: none !important;
        }
        
        /* تحسين عرض الجداول */
        .table {
            border-collapse: collapse !important;
        }
        
        .table th,
        .table td {
            border: 1px solid #dee2e6 !important;
        }
        
        /* تحسين النصوص */
        h4, h5, h6 {
            color: #000 !important;
        }
        
        .badge {
            border: 1px solid #000 !important;
            background-color: transparent !important;
            color: #000 !important;
        }
    }
    
    .carousel-item img {
        max-height: 400px;
        object-fit: contain;
        background-color: #f8f9fa;
    }
    .carousel-caption {
        bottom: 20px;
        left: 10%;
        right: 10%;
    }
    .card-header h6 {
        font-weight: bold;
    }
    .table-sm th {
        font-weight: 600;
    }
</style>

<script>
    // عرض صورة محددة في الكاروسيل
    function showImage(index) {
        const carousel = new bootstrap.Carousel(document.getElementById('mixerImages'));
        carousel.to(index);
    }

    // تهيئة التلميحات
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    
    // وظيفة الطباعة
    function printMixerCard(mixerId) {
        // تخزين HTML الحالي
        const originalContent = document.body.innerHTML;
        
        // الحصول على محتوى البطاقة
        const mixerCard = document.querySelector('.card');
        
        // إنشاء محتوى الطباعة
        const printContent = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>بطاقة الخلاطة - {{ $mixer->name }}</title>
            <style>
                @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap');
                
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                    font-family: 'Cairo', sans-serif;
                    -webkit-print-color-adjust: exact;
                    color-adjust: exact;
                }
                
                body {
                    padding: 20px;
                    background: white;
                }
                
                .print-container {
                    max-width: 100%;
                    margin: 0 auto;
                }
                
                .print-header {
                    text-align: center;
                    margin-bottom: 30px;
                    border-bottom: 3px solid #2c5282;
                    padding-bottom: 20px;
                }
                
                .print-header h1 {
                    color: #1a365d;
                    font-size: 24pt;
                    font-weight: 800;
                    margin-bottom: 10px;
                }
                
                .print-header .code {
                    font-size: 14pt;
                    color: #2c5282;
                    background: #ebf8ff;
                    display: inline-block;
                    padding: 5px 15px;
                    border-radius: 20px;
                    font-weight: 700;
                }
                
                .print-section {
                    margin: 20px 0;
                    page-break-inside: avoid;
                }
                
                .print-section-title {
                    font-size: 16pt;
                    font-weight: 700;
                    color: #2c5282;
                    border-bottom: 2px solid #e2e8f0;
                    padding-bottom: 10px;
                    margin-bottom: 15px;
                }
                
                .print-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 15px 0;
                }
                
                .print-table th {
                    background: #2c5282;
                    color: white;
                    font-weight: 600;
                    font-size: 11pt;
                    padding: 12px;
                    text-align: center;
                    border: 1px solid #2c5282;
                }
                
                .print-table td {
                    padding: 10px;
                    font-size: 11pt;
                    text-align: center;
                    border: 1px solid #e2e8f0;
                }
                
                .tanks-grid {
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: 15px;
                    margin: 15px 0;
                }
                
                .tank-card {
                    border: 2px solid #e2e8f0;
                    border-radius: 8px;
                    padding: 15px;
                    text-align: center;
                    background: white;
                }
                
                .tank-number {
                    font-size: 11pt;
                    color: #718096;
                    margin-bottom: 8px;
                }
                
                .tank-capacity {
                    font-size: 14pt;
                    font-weight: 800;
                    color: #2c5282;
                }
                
                .stats-grid {
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: 15px;
                    margin: 20px 0;
                }
                
                .stat-card {
                    border: 2px solid #e2e8f0;
                    border-radius: 10px;
                    padding: 15px;
                    text-align: center;
                }
                
                .stat-number {
                    font-size: 18pt;
                    font-weight: 800;
                    color: #2d3748;
                    margin-bottom: 5px;
                }
                
                .stat-label {
                    font-size: 10pt;
                    color: #718096;
                }
                
                .print-footer {
                    margin-top: 40px;
                    padding-top: 20px;
                    border-top: 3px solid #2c5282;
                    text-align: center;
                    color: #4a5568;
                    font-size: 10pt;
                }
                
                @page {
                    size: A4;
                    margin: 20mm;
                }
            </style>
        </head>
        <body>
            <div class="print-container">
                <!-- الترويسة -->
                <div class="print-header">
                    <h1>خلاطة خرسانية</h1>
                    <div class="code">الكود: {{ $mixer->code }}</div>
                    <div style="margin-top: 10px; font-size: 12pt;">{{ $mixer->name }}</div>
                </div>
                
                <!-- المعلومات الأساسية -->
                <div class="print-section">
                    <h2 class="print-section-title">المعلومات الأساسية</h2>
                    <table class="print-table">
                        <tr>
                            <th width="30%">المشروع</th>
                            <td>{{ $mixer->project->name }}</td>
                        </tr>
                        <tr>
                            <th>النوع</th>
                            <td>{{ $mixer->type ?? '---' }}</td>
                        </tr>
                        <tr>
                            <th>بلد المنشأ</th>
                            <td>{{ $mixer->manufacturer_country ?? '---' }}</td>
                        </tr>
                        <tr>
                            <th>نوع الخلاطة</th>
                            <td>{{ $mixer->is_mobile ? 'متنقلة' : 'ثابتة' }}</td>
                        </tr>
                        <tr>
                            <th>الموقع</th>
                            <td>{{ $mixer->location }}</td>
                        </tr>
                    </table>
                </div>
                
                <!-- خزانات الاسمنت -->
                <div class="print-section">
                    <h2 class="print-section-title">خزانات الاسمنت</h2>
                    
                    @if($mixer->cement_tanks && count($mixer->cement_tanks) > 0)
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number">{{ $mixer->cement_tanks_count }}</div>
                            <div class="stat-label">عدد الخزانات</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ number_format($mixer->total_cement_capacity, 0) }}</div>
                            <div class="stat-label">إجمالي السعة (طن)</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ number_format($mixer->total_cement_capacity / max($mixer->cement_tanks_count, 1), 0) }}</div>
                            <div class="stat-label">متوسط السعة (طن)</div>
                        </div>
                    </div>
                    
                    <div class="tanks-grid">
                        @foreach($mixer->cement_tanks as $index => $capacity)
                        <div class="tank-card">
                            <div class="tank-number">خزان اسمنت {{ $index + 1 }}</div>
                            <div class="tank-capacity">{{ number_format($capacity, 0) }} طن</div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div style="text-align: center; padding: 20px; color: #718096;">
                        لا توجد خزانات اسمنت
                    </div>
                    @endif
                </div>
                
                <!-- خزانات الماء -->
                <div class="print-section">
                    <h2 class="print-section-title">خزانات الماء</h2>
                    
                    @if($mixer->water_tanks && count($mixer->water_tanks) > 0)
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number">{{ $mixer->water_tanks_count }}</div>
                            <div class="stat-label">عدد الخزانات</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ number_format($mixer->total_water_capacity, 0) }}</div>
                            <div class="stat-label">إجمالي السعة (لتر)</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ number_format($mixer->total_water_capacity / max($mixer->water_tanks_count, 1), 0) }}</div>
                            <div class="stat-label">متوسط السعة (لتر)</div>
                        </div>
                    </div>
                    
                    <div class="tanks-grid">
                        @foreach($mixer->water_tanks as $index => $capacity)
                        <div class="tank-card">
                            <div class="tank-number">خزان ماء {{ $index + 1 }}</div>
                            <div class="tank-capacity">{{ number_format($capacity, 0) }} لتر</div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div style="text-align: center; padding: 20px; color: #718096;">
                        لا توجد خزانات ماء
                    </div>
                    @endif
                </div>
                
                <!-- الكمبرسور -->
                <div class="print-section">
                    <h2 class="print-section-title">الكمبرسور</h2>
                    <table class="print-table">
                        <tr>
                            <th width="50%">هل يوجد كمبرسور؟</th>
                            <td>
                                @if($mixer->has_compressor)
                                    نعم
                                @else
                                    لا
                                @endif
                            </td>
                        </tr>
                        @if($mixer->has_compressor)
                        <tr>
                            <th>سعة الكمبرسور</th>
                            <td>{{ number_format($mixer->compressor_capacity, 0) }} لتر</td>
                        </tr>
                        @endif
                    </table>
                </div>
                
                <!-- الحالة -->
                <div class="print-section">
                    <h2 class="print-section-title">الحالة</h2>
                    <table class="print-table">
                        <tr>
                            <th width="50%">الحالة التشغيلية</th>
                            <td>{{ $mixer->status }}</td>
                        </tr>
                        <tr>
                            <th>الحالة الفنية</th>
                            <td>{{ $mixer->condition }}</td>
                        </tr>
                        <tr>
                            <th>الحالة العامة</th>
                            <td>{{ $mixer->is_active ? 'نشط' : 'غير نشط' }}</td>
                        </tr>
                    </table>
                </div>
                
                <!-- الملاحظات -->
                @if($mixer->notes)
                <div class="print-section">
                    <h2 class="print-section-title">ملاحظات</h2>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef;">
                        {{ $mixer->notes }}
                    </div>
                </div>
                @endif
                
                <!-- التذييل -->
                <div class="print-footer">
                    <div style="margin-bottom: 10px;">
                        <strong>تاريخ الطباعة:</strong> ${new Date().toLocaleDateString('ar-EG')}
                    </div>
                    <div>
                        نظام إدارة الخلاطات الخرسانية
                    </div>
                </div>
            </div>
        </body>
        </html>
        `;
        
        // فتح نافذة الطباعة
        const printWindow = window.open('', '_blank', 'width=800,height=600');
        printWindow.document.open();
        printWindow.document.write(printContent);
        printWindow.document.close();
        
        // الطباعة بعد تحميل الصفحة
        printWindow.onload = function() {
            setTimeout(() => {
                printWindow.print();
                setTimeout(() => {
                    printWindow.close();
                }, 100);
            }, 500);
        };
    }
</script>
@endsection