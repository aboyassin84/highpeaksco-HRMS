{{-- resources/views/oil-management/index.blade.php --}}
@extends('layouts.app')

@section('title', 'لوحة تحكم الزيوت والفلاتر')

@section('content')
<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 4s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.05); opacity: 0.8; }
    }
    
    .hero-title {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 10px;
        position: relative;
        z-index: 1;
    }
    
    .hero-subtitle {
        font-size: 14px;
        opacity: 0.9;
        position: relative;
        z-index: 1;
    }
    
    .stat-card {
        transition: all 0.3s ease;
        cursor: pointer;
        border-radius: 16px;
        overflow: hidden;
        position: relative;
    }
    
    .stat-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255,255,255,0.1);
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover::after {
        transform: translateX(0);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    
    .stat-icon {
        font-size: 3rem;
        opacity: 0.3;
        position: absolute;
        bottom: 15px;
        right: 15px;
    }
    
    .inventory-card, .recent-card {
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .inventory-card:hover, .recent-card:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .card-header-custom {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 15px 20px;
        border-bottom: 2px solid #667eea;
    }
    
    .quick-action-btn {
        transition: all 0.3s ease;
        border-radius: 12px;
        padding: 12px 20px;
    }
    
    .quick-action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .badge-low-stock {
        animation: blink 1s infinite;
    }
    
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    
    .dispense-card-item {
        transition: all 0.3s ease;
    }
    
    .dispense-card-item:hover {
        background: linear-gradient(90deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .btn-action {
        transition: all 0.3s ease;
        opacity: 0.7;
    }
    
    .dispense-card-item:hover .btn-action {
        opacity: 1;
    }
    
    .badge-oil {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .badge-filter {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .btn-outline-primary:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: transparent;
    }
    
    /* تنسيق التنبيهات */
    .alert-maintenance {
        background: #fff3cd;
        border-right: 4px solid #ffc107;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    
    .alert-overdue {
        background: #f8d7da;
        border-right: 4px solid #dc3545;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    
    .alert-good {
        background: #d4edda;
        border-right: 4px solid #28a745;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 10px;
    }
</style>

<div class="container-fluid">
    <!-- Hero Section -->
    <div class="hero-section text-white" style="position: relative; z-index: 1;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="hero-title">
                    <i class="fas fa-oil-can me-2"></i> لوحة تحكم الزيوت والفلاتر
                </div>
                <div class="hero-subtitle">
                    نظام متكامل لإدارة مخزون الزيوت والفلاتر وتتبع عمليات الصرف للسيارات
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('oil-management.dispense.create') }}" class="btn btn-light btn-sm" style="position: relative; z-index: 10; pointer-events: auto;">
                        <i class="fas fa-hand-holding-heart me-1"></i> صرف جديد
                    </a>
                    <a href="{{ route('oil-management.dispense.report') }}" class="btn btn-outline-light btn-sm" style="position: relative; z-index: 10; pointer-events: auto;">
                        <i class="fas fa-chart-line me-1"></i> التقارير
                    </a>
                    <a href="{{ route('oil-management.inventory.create') }}" class="btn btn-outline-light btn-sm" style="position: relative; z-index: 10; pointer-events: auto;">
                        <i class="fas fa-plus me-1"></i> إضافة صنف
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- بطاقات الإحصائيات -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">إجمالي الزيوت</h6>
                            <h3 class="mb-0">{{ number_format($oilsCount, 2) }} <small>لتر</small></h3>
                            <small class="opacity-75">المتوفرة في المخزون</small>
                        </div>
                        <i class="fas fa-oil-can stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">إجمالي الفلاتر</h6>
                            <h3 class="mb-0">{{ number_format($filtersCount) }} <small>قطعة</small></h3>
                            <small class="opacity-75">المتوفرة في المخزون</small>
                        </div>
                        <i class="fas fa-filter stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">مخزون منخفض</h6>
                            <h3 class="mb-0">{{ $lowStockItems }} <small>أصناف</small></h3>
                            <small class="opacity-75">بحاجة لإعادة تعبئة</small>
                        </div>
                        <i class="fas fa-exclamation-triangle stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">آخر الصرفيات</h6>
                            <h3 class="mb-0">{{ $recentDispenses->count() }} <small>عملية</small></h3>
                            <small class="opacity-75">آخر 10 عمليات</small>
                        </div>
                        <i class="fas fa-clock stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- المخزون -->
        <div class="col-lg-7 mb-4">
            <div class="card inventory-card shadow-sm">
                <div class="card-header-custom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-boxes text-primary me-2"></i> المخزون الحالي
                    </h6>
                    <a href="{{ route('oil-management.inventory.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i> إضافة صنف
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>الصنف</th>
                                    <th>النوع</th>
                                    <th>التصنيف</th>
                                    <th>الكمية</th>
                                    <th>الحد الأدنى</th>
                                    <th>مسافة الصرف</th>
                                    <th>الحالة</th>
                                    <th>إجراءات</th>
                                 </tr>
                            </thead>
                            <tbody>
                                @forelse($inventory as $item)
                                <tr class="text-center">
                                    <td class="fw-semibold">{{ $item->name }}</td>
                                    <td>
                                        <span class="badge {{ $item->type == 'oil' ? 'badge-oil' : 'badge-filter' }}" style="color: white;">
                                            <i class="fas {{ $item->type == 'oil' ? 'fa-tint' : 'fa-filter' }} me-1"></i>
                                            {{ $item->type == 'oil' ? 'زيت' : 'فلتر' }}
                                        </span>
                                    </td>
                                    <td>{{ $item->category ?? '-' }}</td>
                                    <td><span class="fw-bold text-primary">{{ number_format($item->quantity, 2) }}</span> <small>{{ $item->unit }}</small></td>
                                    <td>{{ number_format($item->minimum_quantity, 2) }} {{ $item->unit }}</td>
                                    <td>
                                        @if($item->type == 'oil' && $item->maintenance_interval)
                                            <span class="badge bg-info">كل {{ number_format($item->maintenance_interval) }} كم</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->isLowStock())
                                            <span class="badge bg-danger badge-low-stock">مخزون منخفض</span>
                                        @else
                                            <span class="badge bg-success">متوفر</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#addQuantityModal{{ $item->id }}" title="إضافة كمية">
                                            <i class="fas fa-plus-circle"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="8" class="text-center text-muted py-5">لا توجد أصناف في المخزون</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- آخر الصرفيات المجمعة -->
        <div class="col-lg-5">
            <div class="card recent-card shadow-sm mb-4">
                <div class="card-header-custom">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-history text-warning me-2"></i> آخر عمليات الصرف
                    </h6>
                </div>
                <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                    <div class="list-group list-group-flush">
                        @forelse($recentDispenses as $dispense)
                        <div class="list-group-item border-0 border-bottom dispense-card-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary">
                                            <i class="fas fa-calendar-day me-1"></i>
                                            {{ $dispense->date->format('Y-m-d') }}
                                        </span>
                                        <div>
                                            <button onclick="printRequestForm({{ json_encode($dispense) }})" 
                                                    class="btn btn-sm btn-primary btn-action me-1"
                                                    title="طباعة طلب صرف">
                                                <i class="fas fa-file-alt me-1"></i> طلب صرف
                                            </button>
                                            <button onclick="printReceipt({{ json_encode($dispense) }})" 
                                                    class="btn btn-sm btn-outline-secondary btn-action"
                                                    title="طباعة إيصال">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-2">
                                        <strong class="text-dark">
                                            <i class="fas fa-user-circle text-info me-1"></i>
                                            {{ $dispense->person_name }} ({{ $dispense->person_type }})
                                        </strong>
                                        <br>
                                        <strong class="text-success">
                                            <i class="fas fa-car me-1"></i>
                                            {{ $dispense->vehicle->name }}
                                        </strong>
                                        <small class="text-muted">({{ $dispense->vehicle->plate_number }})</small>
                                    </div>
                                    
                                    <div class="mt-2">
                                        @if($dispense->has_oil)
                                            <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                                <i class="fas fa-tint me-1"></i>
                                                زيت: {{ number_format($dispense->oil_total, 2) }} لتر
                                                @if($dispense->oil_names)
                                                    <small>({{ $dispense->oil_names }})</small>
                                                @endif
                                            </span>
                                        @endif
                                        
                                        @if($dispense->has_filter)
                                            <span class="badge" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                                <i class="fas fa-filter me-1"></i>
                                                فلاتر: {{ $dispense->filter_total }} قطعة
                                                @if($dispense->filter_names)
                                                    <small>({{ $dispense->filter_names }})</small>
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-tachometer-alt me-1"></i>
                                            عدد الكيلومترات: {{ number_format($dispense->current_mileage) }} كم
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item text-center text-muted py-5">
                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                            <p>لا توجد صرفيات حتى الآن</p>
                        </div>
                        @endforelse
                    </div>
                </div>
                <div class="card-footer bg-white border-0">
                    <a href="{{ route('oil-management.dispense.report') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-chart-line me-1"></i> عرض جميع الصرفيات
                        <i class="fas fa-arrow-left me-1"></i>
                    </a>
                </div>
            </div>

            <!-- بطاقات الإجراءات السريعة -->
            <div class="card shadow-sm border-0 bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <h6 class="mb-3 fw-bold"><i class="fas fa-bolt me-2"></i> إجراءات سريعة</h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('oil-management.dispense.create') }}" class="btn btn-light quick-action-btn">
                            <i class="fas fa-hand-holding-heart text-primary me-2"></i> صرف زيوت وفلاتر
                        </a>
                        <a href="{{ route('oil-management.dispense.report') }}" class="btn btn-outline-light quick-action-btn">
                            <i class="fas fa-chart-line me-2"></i> تقرير الصرفيات
                        </a>
                        <a href="{{ route('oil-management.inventory.create') }}" class="btn btn-outline-light quick-action-btn">
                            <i class="fas fa-plus-circle me-2"></i> إضافة صنف جديد
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals لإضافة كميات -->
@foreach($inventory as $item)
<div class="modal fade" id="addQuantityModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h5 class="modal-title text-white">إضافة كمية لـ {{ $item->name }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('oil-management.inventory.quantity', $item) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">الكمية الحالية</label>
                        <div class="alert alert-info mb-0"><strong>{{ number_format($item->quantity, 2) }}</strong> {{ $item->unit }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-danger">الكمية المضافة *</label>
                        <input type="number" name="additional_quantity" class="form-control" step="0.01" min="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">تأكيد الإضافة</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// نموذج طلب الصرف الرسمي - مع إضافة الصرف القادم
// نموذج طلب الصرف الرسمي - مع حساب الصرف القادم بشكل صحيح
function printRequestForm(dispense) {
    let itemsList = '';
    let serialNumber = 1;
    
    let requestDate = '';
    if (dispense.date) {
        let dateObj = new Date(dispense.date);
        let year = dateObj.getFullYear();
        let month = String(dateObj.getMonth() + 1).padStart(2, '0');
        let day = String(dateObj.getDate()).padStart(2, '0');
        requestDate = `${year}-${month}-${day}`;
    } else {
        let today = new Date();
        let year = today.getFullYear();
        let month = String(today.getMonth() + 1).padStart(2, '0');
        let day = String(today.getDate()).padStart(2, '0');
        requestDate = `${year}-${month}-${day}`;
    }
    
    let today = new Date();
    let requestNumber = 'REQ-' + today.getFullYear() + 
                        String(today.getMonth() + 1).padStart(2, '0') + 
                        String(today.getDate()).padStart(2, '0') + 
                        '-' + Math.floor(Math.random() * 1000);
    
    let displayDate = requestDate;
    
    // ✅ تصحيح حساب الصرف القادم
    let nextDispenseMileage = null;
    let oilInterval = null;
    
    // التأكد من تحويل القيم إلى أرقام
    let currentMileageNum = parseFloat(dispense.current_mileage) || 0;
    
    if (dispense.has_oil && dispense.oil_interval) {
        oilInterval = parseFloat(dispense.oil_interval) || 0;
        nextDispenseMileage = currentMileageNum + oilInterval;
    } else if (dispense.has_oil && !dispense.oil_interval) {
        // إذا لم تكن هناك مسافة محددة، استخدم قيمة افتراضية 5000
        oilInterval = 5000;
        nextDispenseMileage = currentMileageNum + oilInterval;
    }
    
    // ✅ للتأكد من صحة الأرقام
    console.log('العداد الحالي:', currentMileageNum);
    console.log('مسافة الصرف:', oilInterval);
    console.log('الصرف القادم:', nextDispenseMileage);
    
    if (dispense.has_oil) {
        let intervalText = oilInterval ? `(كل ${oilInterval.toLocaleString()} كم)` : '';
        itemsList += `
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">${serialNumber++}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">زيت محرك</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">${dispense.oil_names || 'زيت محرك'} ${intervalText}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">${parseFloat(dispense.oil_total).toFixed(2)} لتر</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">_____</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">جديد</td>
            </tr>
        `;
    }
    
    if (dispense.has_filter) {
        itemsList += `
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">${serialNumber++}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">فلاتر</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">${dispense.filter_names || 'فلاتر مختلفة'}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">${dispense.filter_total} قطعة</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">_____</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">جديد</td>
            </tr>
        `;
    }
    
    let nextDispenseHtml = '';
    if (nextDispenseMileage && nextDispenseMileage > 0) {
        nextDispenseHtml = `
            <div style="margin-top: 15px; padding: 10px; background: #e8f4fd; border-radius: 8px; border-right: 4px solid #17a2b8;">
                <strong><i class="fas fa-calendar-alt"></i> معلومات الصرف القادم:</strong><br>
                <span style="font-size: 14px;">
                    📍 الصرف القادم لهذا الزيت سيكون عند عداد <strong>${nextDispenseMileage.toLocaleString()} كم</strong><br>
                    📏 مسافة الصرف للزيت كل: <strong>${oilInterval.toLocaleString()} كم</strong>
                </span>
            </div>
        `;
    }
    
    let requestForm = `
        <div style="direction: rtl; font-family: 'Segoe UI', 'Cairo', 'Tahoma', sans-serif; max-width: 900px; margin: 0 auto; background: white;">
            <div style="text-align: center; margin-bottom: 20px; border-bottom: 3px solid #667eea; padding-bottom: 15px;">
                <h1 style="color: #667eea; margin: 0; font-size: 24px;">{{ config('app.company_name', 'الشركة') }}</h1>
                <h3 style="color: #2c3e50; margin: 5px 0;">نموذج طلب صرف زيوت وفلاتر</h3>
                <p style="color: #7f8c8d; margin: 5px 0;">إدارة الشؤون الإدارية</p>
            </div>
            
            <div style="margin-bottom: 20px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px; border: 1px solid #dee2e6; background: #f8f9fa; width: 30%;"><strong>رقم الطلب:</strong></td>
                        <td style="padding: 6px; border: 1px solid #dee2e6;">${requestNumber}</td>
                        <td style="padding: 6px; border: 1px solid #dee2e6; background: #f8f9fa; width: 30%;"><strong>التاريخ:</strong></td>
                        <td style="padding: 6px; border: 1px solid #dee2e6;">${displayDate}</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px; border: 1px solid #dee2e6; background: #f8f9fa;"><strong>اسم الطالب:</strong></td>
                        <td style="padding: 6px; border: 1px solid #dee2e6;" colspan="3">${dispense.person_name}</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px; border: 1px solid #dee2e6; background: #f8f9fa;"><strong>القسم / الفرع:</strong></td>
                        <td style="padding: 6px; border: 1px solid #dee2e6;" colspan="3">${dispense.department_name || '-'}  /  ${dispense.project_name || '-'}</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px; border: 1px solid #dee2e6; background: #f8f9fa;"><strong>السيارة:</strong></td>
                        <td colspan="3">${dispense.vehicle.name} - رقم اللوحة: <span style="direction: ltr; display: inline-block;">${dispense.vehicle.plate_number}</span></td>
                    </tr>
                    <tr>
                        <td style="padding: 6px; border: 1px solid #dee2e6; background: #f8f9fa;"><strong>نوع السيارة:</strong></td>
                        <td style="padding: 6px; border: 1px solid #dee2e6;" colspan="3">${dispense.vehicle.type == 'light' ? 'سيارة عادية' : (dispense.vehicle.type == 'pickup' ? 'سيارة نقل' : 'نقليات ثقيلة')}</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px; border: 1px solid #dee2e6; background: #f8f9fa;"><strong>قراءة العداد الحالية:</strong></td>
                        <td style="padding: 6px; border: 1px solid #dee2e6;" colspan="3">${currentMileageNum.toLocaleString()} كم</td>
                    </tr>
                </table>
            </div>
            
            ${nextDispenseHtml}
            
            <div style="margin-bottom: 20px; margin-top: 20px;">
                <h4 style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 10px; margin: 0 0 10px 0; text-align: center;">المواد المطلوب صرفها</h4>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #dee2e6; padding: 10px; background: #f8f9fa;">م</th>
                            <th style="border: 1px solid #dee2e6; padding: 10px; background: #f8f9fa;">نوع المادة</th>
                            <th style="border: 1px solid #dee2e6; padding: 10px; background: #f8f9fa;">البيان</th>
                            <th style="border: 1px solid #dee2e6; padding: 10px; background: #f8f9fa;">الكمية المطلوبة</th>
                            <th style="border: 1px solid #dee2e6; padding: 10px; background: #f8f9fa;">الكمية المنصرفة</th>
                            <th style="border: 1px solid #dee2e6; padding: 10px; background: #f8f9fa;">المواصفات</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${itemsList}
                    </tbody>
                </table>
            </div>
            
            <div style="margin-bottom: 20px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 8px; border: 1px solid #dee2e6; background: #f8f9fa; width: 30%;"><strong>سبب الطلب:</strong></td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">
                            <input type="checkbox" checked> صيانة دورية &nbsp;&nbsp;
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px; border: 1px solid #dee2e6; background: #f8f9fa;"><strong>ملاحظات:</strong></td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">
                            تم صيانة السيارة على مسافة ${currentMileageNum.toLocaleString()} كم، يرجى صرف المواد المطلوبة.
                        </td>
                    </tr>
                </table>
            </div>
            
            <div style="margin-top: 10px; display: flex; justify-content: space-between; gap: 20px; flex-wrap: wrap;">
                <div style="text-align: center; flex: 1;">
                    <div><strong>مقدم الطلب</strong></div>
                    <div style="margin-top: 40px;">
                        <div style="border-top: 1px solid #000; width: 180px; margin: 0 auto;"></div>
                        <div style="font-size: 12px; margin-top: 5px;">الاسم: ${dispense.person_name}</div>
                        <div style="font-size: 12px;">التوقيع: ________________</div>
                        <div style="font-size: 12px;">التاريخ: ${displayDate}</div>
                    </div>
                </div>
                
                <div style="text-align: center; flex: 1;">
                    <div><strong>مدير الشؤون الإدارية</strong></div>
                    <div style="margin-top: 40px;">
                        <div style="border-top: 1px solid #000; width: 180px; margin: 0 auto;"></div>
                        <div style="font-size: 12px; margin-top: 5px;">الاسم: ________________</div>
                        <div style="font-size: 12px;">التوقيع: ________________</div>
                        <div style="font-size: 12px;">التاريخ: ________________</div>
                    </div>
                </div>
                
                <div style="text-align: center; flex: 1;">
                    <div><strong>مسؤول الحركة</strong></div>
                    <div style="margin-top: 40px;">
                        <div style="border-top: 1px solid #000; width: 180px; margin: 0 auto;"></div>
                        <div style="font-size: 12px; margin-top: 5px;">الاسم: محمد لوحيشي</div>
                        <div style="font-size: 12px;">التوقيع: ________________</div>
                        <div style="font-size: 12px;">التاريخ: ________________</div>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 10px; padding: 8px; background: #f8f9fa; border-radius: 8px; font-size: 12px; border-right: 4px solid #28a745;">
                <strong>📋 إقرار:</strong> أقر أنا الموقع أدناه بأن المواد المطلوبة صرفت لي بناءً على هذا الطلب، وأتعهد باستخدامها للغرض المخصص لها، وأتحمل المسؤولية الكاملة في حالة سوء الاستخدام.
            </div>
            
            <div style="margin-top: 20px; text-align: center; font-size: 11px; color: #7f8c8d; border-top: 1px solid #dee2e6; padding-top: 10px;">
                هذا النموذج معتمد من إدارة الشؤون الإدارية - يرجى تعبئة جميع البيانات بدقة
            </div>
        </div>
    `;
    
    let printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>طلب صرف زيوت وفلاتر - ${dispense.vehicle.name}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Segoe UI', 'Cairo', 'Tahoma', sans-serif; background: #f5f5f5; padding: 20px; }
                @media print { body { background: white; padding: 0; margin: 0; } @page { size: A4; margin: 1cm; } }
            </style>
        </head>
        <body>
            <div style="max-width: 900px; margin: 0 auto;">${requestForm}</div>
            <script>
                window.onload = function() {
                    setTimeout(function() { window.print(); setTimeout(function() { window.close(); }, 1500); }, 500);
                };
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}

// إيصال الاستلام - مع حساب الصرف القادم بشكل صحيح
function printReceipt(dispense) {
    let receiptDate = '';
    if (dispense.date) {
        let dateObj = new Date(dispense.date);
        let year = dateObj.getFullYear();
        let month = String(dateObj.getMonth() + 1).padStart(2, '0');
        let day = String(dateObj.getDate()).padStart(2, '0');
        receiptDate = `${year}-${month}-${day}`;
    } else {
        let today = new Date();
        let year = today.getFullYear();
        let month = String(today.getMonth() + 1).padStart(2, '0');
        let day = String(today.getDate()).padStart(2, '0');
        receiptDate = `${year}-${month}-${day}`;
    }
    
    // ✅ تصحيح حساب الصرف القادم
    let currentMileageNum = parseFloat(dispense.current_mileage) || 0;
    let nextDispenseMileage = null;
    let oilInterval = null;
    
    if (dispense.has_oil && dispense.oil_interval) {
        oilInterval = parseFloat(dispense.oil_interval) || 0;
        nextDispenseMileage = currentMileageNum + oilInterval;
    } else if (dispense.has_oil && !dispense.oil_interval) {
        oilInterval = 5000;
        nextDispenseMileage = currentMileageNum + oilInterval;
    }
    
    let detailsText = [];
    if (dispense.has_oil) {
        detailsText.push(`زيت: ${parseFloat(dispense.oil_total).toFixed(2)} لتر`);
    }
    if (dispense.has_filter) {
        detailsText.push(`فلاتر: ${dispense.filter_total} قطعة`);
    }
    let details = detailsText.join(' + ');
    
    let nextDispenseHtml = '';
    if (nextDispenseMileage && nextDispenseMileage > 0) {
        nextDispenseHtml = `
            <div style="margin-top: 10px; padding: 8px; background: #e8f4fd; border-radius: 8px;">
                <strong><i class="fas fa-calendar-alt"></i> الصرف القادم:</strong><br>
                <span style="font-size: 13px;">📍 عند عداد <strong>${nextDispenseMileage.toLocaleString()} كم</strong></span>
                <br><span style="font-size: 12px;">📏 مسافة الصرف للزيت كل: <strong>${oilInterval.toLocaleString()} كم</strong></span>
            </div>
        `;
    }
    
    let receipt = `
        <div style="direction: rtl; font-family: 'Segoe UI', 'Cairo', sans-serif; max-width: 400px; margin: 0 auto; border: 2px solid #667eea; border-radius: 16px; background: white; overflow: hidden;">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center;">
                <h2 style="margin: 0; font-size: 20px;">إيصال استلام المواد</h2>
                <p style="margin: 5px 0 0; font-size: 12px; opacity: 0.9;">تم صرف المواد بناءً على الطلب</p>
            </div>
            <div style="padding: 20px;">
                <div style="margin-bottom: 15px;">
                    <table style="width: 100%;">
                        <tr><th style="padding: 5px; font-weight: bold;">📦 المواد المنصرفة:</th><td style="padding: 5px;">${details}</td></tr>
                        <tr><th style="padding: 5px; font-weight: bold;">🚗 السيارة:</th><td style="padding: 5px;">${dispense.vehicle.name} (${dispense.vehicle.plate_number})</td></tr>
                        <tr><th style="padding: 5px; font-weight: bold;">👤 المستلم:</th><td style="padding: 5px;">${dispense.person_name} (${dispense.person_type})</td></tr>
                        <tr><th style="padding: 5px; font-weight: bold;">📅 تاريخ الصرف:</th><td style="padding: 5px;">${receiptDate}</td></tr>
                        <tr><th style="padding: 5px; font-weight: bold;">📊 قراءة العداد:</th><td style="padding: 5px;">${currentMileageNum.toLocaleString()} كم</td></tr>
                    </table>
                </div>
                
                ${nextDispenseHtml}
                
                <div style="margin-top: 20px; border-top: 1px solid #dee2e6; padding-top: 15px;">
                    <div style="text-align: center;">
                        <p style="font-size: 12px; color: #7f8c8d;">ختم المخزن</p>
                        <div style="border: 2px dashed #667eea; border-radius: 8px; padding: 15px; margin: 10px 0;"><div style="color: #667eea; font-size: 12px;">(مكان الختم)</div></div>
                    </div>
                    <div style="margin-top: 20px; text-align: center;">
                        <div style="border-top: 1px solid #000; width: 200px; margin: 0 auto;"></div>
                        <p style="font-size: 12px; margin-top: 5px;">توقيع المستلم</p>
                    </div>
                </div>
                <div style="margin-top: 15px; text-align: center; font-size: 11px; color: #7f8c8d; border-top: 1px solid #dee2e6; padding-top: 10px;">هذا الإيصال يثبت استلام المواد المطلوبة</div>
            </div>
        </div>
    `;
    
    let printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>إيصال استلام - ${dispense.vehicle.name}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Segoe UI', 'Cairo', 'Tahoma', sans-serif; background: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
                @media print { body { background: white; } }
            </style>
        </head>
        <body>${receipt}<script>window.onload=function(){setTimeout(function(){window.print();setTimeout(function(){window.close();},1000)},300)};<\/script></body>
        </html>
    `);
    printWindow.document.close();
}
</script>
@endsection