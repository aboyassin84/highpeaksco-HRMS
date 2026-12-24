@extends('layouts.app')

@section('title', 'تقرير صرف الزيوت والفلاتر')

@section('content')
<style>
    /* ========== تنسيقات الطباعة مع الألوان الأصلية ========== */
    @media print {
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        .no-print, .btn, .filter-section, .pagination, .card-header .no-print,
        .main-title, .stat-card, .table-card .card-header .btn,
        .card-footer, nav, .navbar, .sidebar, .footer, .modal {
            display: none !important;
        }
        
        .print-report {
            display: block !important;
            position: relative;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            padding: 0;
            background: white;
            direction: rtl;
        }
        
        .table-card, .table-responsive, #reportTable {
            display: none !important;
        }
        
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
        
        @page {
            size: A4;
            margin: 1.5cm;
        }
        
        body {
            background: white;
            margin: 0;
            padding: 0;
        }
        
        .print-header {
            margin-bottom: 20px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        
        .print-title {
            font-size: 22px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .print-subtitle {
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .company-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 8px;
        }
        
        .company-name {
            font-size: 16px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: #667eea;
        }
        
        .report-date {
            font-size: 11px;
            color: #7f8c8d;
        }
        
        .print-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #667eea;
        }
        
        .print-info strong {
            color: #667eea;
            font-size: 12px;
        }
        
        .print-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            gap: 15px;
        }
        
        .print-stat-card {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            color: white;
        }
        
        .print-stat-card:nth-child(1) {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .print-stat-card:nth-child(2) {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .print-stat-card:nth-child(3) {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .print-stat-card:nth-child(4) {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        
        .print-stat-card strong {
            display: block;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 5px;
        }
        
        .print-stat-card .value {
            font-size: 18px;
            font-weight: bold;
        }
        
        .print-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        .print-table th {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 8px;
            text-align: center;
            border: 1px solid #46637a;
        }
        
        .print-table td {
            border: 1px solid #dee2e6;
            padding: 6px;
            text-align: center;
        }
        
        .print-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .print-footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #667eea;
            text-align: center;
            font-size: 10px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 12px;
            border-radius: 8px;
            color: #2c3e50;
        }
    }
    
    /* ========== تنسيقات العرض العادي الأصلية ========== */
    .main-title {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        color: white;
        position: relative;
    }
    
    .main-title h2 {
        margin: 0;
        font-size: 24px;
        font-weight: bold;
    }
    
    .main-title p {
        margin: 5px 0 0;
        opacity: 0.9;
    }
    
    .stat-card {
        transition: transform 0.3s, box-shadow 0.3s;
        cursor: pointer;
        border-radius: 12px;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .filter-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
    }
    
    .btn-print {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        transition: all 0.3s;
        color: white;
    }
    
    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .badge-oil {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .badge-filter {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .comparison-up {
        color: #28a745;
        font-weight: bold;
    }
    
    .comparison-down {
        color: #dc3545;
        font-weight: bold;
    }
    
    .ts-control {
        border-radius: 8px !important;
        min-height: 42px !important;
    }
    
    .table-card {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    
    .print-report {
        display: none;
    }
    
    .modal-content {
        border-radius: 20px;
        overflow: hidden;
    }
    
    .modal-header {
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        color: white;
        padding: 20px;
    }
    
    .modal-body {
        padding: 25px;
    }
    
    .modal-footer {
        padding: 15px 25px;
        background: #f8f9fa;
    }
    
    .btn-update {
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        border: none;
        transition: all 0.3s;
        padding: 10px 25px;
        border-radius: 50px;
    }
    
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
    }
    
    .info-box {
        background: #f0fdf4;
        border-right: 4px solid #28a745;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    
    .info-box i {
        color: #28a745;
        font-size: 18px;
    }
    
    .quantity-input {
        font-size: 18px;
        font-weight: bold;
    }
    
    .current-stock {
        font-size: 12px;
        color: #6c757d;
    }
</style>

<!-- إضافة CSS و JS الخاص بـ Tom Select -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<div class="container-fluid">
    <!-- العنوان الرئيسي -->
    <div class="main-title text-center no-print">
        <a href="{{ route('oil-management.index') }}" 
           class="btn btn-light" 
           style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); 
                  background: rgba(255,255,255,0.2); border: none; color: white;
                  transition: all 0.3s ease; border-radius: 50px;">
            <i class="fas fa-home me-2"></i> الرئيسية
        </a>
        
        <h2><i class="fas fa-chart-line me-2"></i> نظام إدارة الزيوت والفلاتر</h2>
        <p>تقرير مفصل بعمليات صرف الزيوت والفلاتر للسيارات</p>
    </div>

    <!-- بطاقات الإحصائيات -->
    <div class="row mb-4 no-print">
        <div class="col-md-3">
            <div class="card stat-card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">إجمالي الزيوت المنصرفة</h6>
                            <h3 class="mb-0">{{ number_format($totalOilLiters, 2) }} <small>لتر</small></h3>
                            @if(isset($lastMonthOilLiters) && $lastMonthOilLiters > 0)
                                <small class="opacity-75">
                                    @php $diff = $totalOilLiters - $lastMonthOilLiters; @endphp
                                    @if($diff > 0)
                                        <span class="comparison-up">▲ +{{ number_format($diff, 2) }} لتر</span>
                                    @elseif($diff < 0)
                                        <span class="comparison-down">▼ -{{ number_format(abs($diff), 2) }} لتر</span>
                                    @endif
                                </small>
                            @endif
                        </div>
                        <i class="fas fa-oil-can fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">إجمالي الفلاتر المنصرفة</h6>
                            <h3 class="mb-0">{{ number_format($totalFilters) }} <small>قطعة</small></h3>
                            @if(isset($lastMonthFilters) && $lastMonthFilters > 0)
                                <small class="opacity-75">
                                    @php $diff = $totalFilters - $lastMonthFilters; @endphp
                                    @if($diff > 0)
                                        <span class="comparison-up">▲ +{{ number_format($diff) }} قطعة</span>
                                    @elseif($diff < 0)
                                        <span class="comparison-down">▼ -{{ number_format(abs($diff)) }} قطعة</span>
                                    @endif
                                </small>
                            @endif
                        </div>
                        <i class="fas fa-filter fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">إجمالي عمليات الصرف</h6>
                            <h3 class="mb-0">{{ number_format($totalDispenses) }}</h3>
                        </div>
                        <i class="fas fa-chart-line fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">السيارات النشطة في الصرف</h6>
                            <h3 class="mb-0">{{ $vehiclesWithDispenses->count() }}</h3>
                        </div>
                        <i class="fas fa-tachometer-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- فلتر البحث -->
    <div class="filter-section no-print">
        <form method="GET" id="filterForm">
            <div class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label fw-semibold"><i class="fas fa-calendar-alt text-primary me-1"></i> من تاريخ</label>
                    <input type="date" name="from_date" class="form-control" value="{{ $fromDate ?? request('from_date') }}" id="fromDate">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold"><i class="fas fa-calendar-check text-primary me-1"></i> إلى تاريخ</label>
                    <input type="date" name="to_date" class="form-control" value="{{ $toDate ?? request('to_date') }}" id="toDate">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold"><i class="fas fa-building text-primary me-1"></i> المشروع</label>
                    <select name="project_id" class="form-select" id="projectSelect">
                        <option value="">🏢 جميع المشاريع</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold"><i class="fas fa-chart-simple me-1"></i> الفترة السريعة</label>
                    <select id="quickPeriod" class="form-select">
                        <option value="">اختر فترة</option>
                        <option value="this_month">الشهر الحالي</option>
                        <option value="last_month">الشهر الماضي</option>
                        <option value="last_3_months">آخر 3 أشهر</option>
                        <option value="this_year">هذا العام</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold"><i class="fas fa-tag text-primary me-1"></i> نوع الصنف</label>
                    <select name="type" class="form-select" id="typeSelect">
                        <option value="all">📊 الكل</option>
                        <option value="oil" {{ request('type') == 'oil' ? 'selected' : '' }}>🛢️ زيوت</option>
                        <option value="filter" {{ request('type') == 'filter' ? 'selected' : '' }}>🔧 فلاتر</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold"><i class="fas fa-car text-primary me-1"></i> السيارة</label>
                    <select name="vehicle_id" id="vehicleSelect" class="form-select">
                        <option value="">🚗 جميع السيارات</option>
                        @foreach($vehiclesWithDispenses as $vehicle)
                            <option value="{{ $vehicle->id }}" data-plate="{{ $vehicle->plate_number }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->name }} ({{ $vehicle->plate_number }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-search me-1"></i> عرض</button>
                        <a href="{{ route('oil-management.dispense.report') }}" class="btn btn-secondary"><i class="fas fa-undo-alt"></i></a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ========== قسم الطباعة (التصميم الأصلي) ========== -->
    <div class="print-report">
        <div class="company-info">
            <div class="company-name">📊 {{ config('app.company_name', 'الشركة') }}</div>
            <div class="report-date">تاريخ التقرير: {{ now()->format('Y-m-d H:i:s') }}</div>
        </div>
        
        <div class="print-header">
            <div class="print-title">تقرير صرف الزيوت والفلاتر</div>
            <div class="print-subtitle">نظام إدارة السيارات - تقرير تفصيلي بالعمليات</div>
        </div>

        <div class="print-info">
            <div><strong>📋 معايير التقرير:</strong></div>
            <div style="margin-top: 8px;">
                <span style="background: #e9ecef; padding: 4px 12px; border-radius: 5px; margin-left: 10px;">
                    📅 الفترة: {{ $fromDate ?? request('from_date', date('Y-m-01')) }} - {{ $toDate ?? request('to_date', date('Y-m-d')) }}
                </span>
                @if(request('project_id'))
                    @php $selectedProject = \App\Models\Project::find(request('project_id')); @endphp
                    <span style="background: #e9ecef; padding: 4px 12px; border-radius: 5px;">
                        🏢 المشروع: {{ $selectedProject->name ?? 'غير محدد' }}
                    </span>
                @endif
            </div>
        </div>

        <div class="print-stats">
            <div class="print-stat-card">
                <strong>إجمالي الزيوت</strong>
                <div class="value">{{ number_format($totalOilLiters, 2) }} لتر</div>
            </div>
            <div class="print-stat-card">
                <strong>إجمالي الفلاتر</strong>
                <div class="value">{{ number_format($totalFilters) }} قطعة</div>
            </div>
            <div class="print-stat-card">
                <strong>عدد العمليات</strong>
                <div class="value">{{ number_format($totalDispenses) }}</div>
            </div>
            <div class="print-stat-card">
                <strong>السيارات النشطة</strong>
                <div class="value">{{ $vehiclesWithDispenses->count() }}</div>
            </div>
        </div>

        <table class="print-table">
            <thead>
                <tr>
                    <th style="width: 5%">#</th>
                    <th style="width: 10%">التاريخ</th>
                    <th style="width: 18%">الصنف</th>
                    <th style="width: 8%">النوع</th>
                    <th style="width: 10%">الكمية</th>
                    <th style="width: 20%">السيارة</th>
                    <th style="width: 15%">المستلم</th>
                    <th style="width: 10%">الكيلومترات</th>
                    <th style="width: 4%">الملاحظات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dispenses as $dispense)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $dispense->dispense_date->format('Y-m-d') }}</td>
                    <td>{{ $dispense->inventoryItem->name }}</td>
                    <td>{{ $dispense->inventoryItem->type == 'oil' ? 'زيت' : 'فلتر' }}</td>
                    <td>{{ number_format($dispense->quantity, 2) }} {{ $dispense->inventoryItem->unit }}</td>
                    <td>{{ $dispense->vehicle->name }}<br><small>{{ $dispense->vehicle->plate_number }}</small></td>
                    <td>{{ $dispense->person_name }}<br><small>{{ $dispense->person_type }}</small></td>
                    <td>{{ number_format($dispense->current_mileage) }} كم</td>
                    <td>{{ $dispense->notes ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="print-footer">
            تم إنشاء هذا التقرير بواسطة نظام إدارة السيارات<br>
            {{ config('app.company_name', 'الشركة') }} - جميع الحقوق محفوظة © {{ date('Y') }}
        </div>
    </div>

    <!-- جدول البيانات -->
    <div class="card table-card no-print">
        <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="text-white"><i class="fas fa-table me-2"></i> تفاصيل عمليات الصرف</div>
            <div>
                <button onclick="printReport()" class="btn btn-light btn-sm btn-print me-2"><i class="fas fa-print me-1"></i> طباعة</button>
                <a href="{{ route('oil-management.dispense.create') }}" class="btn btn-success btn-sm"><i class="fas fa-plus me-1"></i> صرف جديد</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0" id="reportTable">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th style="width: 3%">#</th><th style="width: 8%">التاريخ</th><th style="width: 12%">الصنف</th><th style="width: 6%">النوع</th>
                            <th style="width: 6%">الكمية</th><th style="width: 12%">المشروع</th><th style="width: 15%">السيارة</th>
                            <th style="width: 12%">المستلم</th><th style="width: 8%">الكيلومترات</th><th style="width: 10%">الملاحظات</th><th style="width: 8%">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dispenses as $dispense)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ $dispense->dispense_date->format('Y-m-d') }}</td>
                            <td><strong>{{ $dispense->inventoryItem->name }}</strong></td>
                            <td class="text-center">
                                <span class="badge {{ $dispense->inventoryItem->type == 'oil' ? 'badge-oil' : 'badge-filter' }}" style="color: white;">
                                    {{ $dispense->inventoryItem->type == 'oil' ? '🛢️ زيت' : '🔧 فلتر' }}
                                </span>
                            </td>
                            <td class="text-center"><strong class="text-primary">{{ number_format($dispense->quantity, 2) }}</strong> <small>{{ $dispense->inventoryItem->unit }}</small></td>
                            <td class="text-center">{{ $dispense->employee->project->name ?? $dispense->boardMember->project->name ?? '-' }}</td>
                            <td>{{ $dispense->vehicle->name }}<br><small class="text-muted">{{ $dispense->vehicle->plate_number }}</small></td>
                            <td>{{ $dispense->person_name }}<br><small class="badge bg-secondary">{{ $dispense->person_type }}</small></td>
                            <td class="text-center">{{ number_format($dispense->current_mileage) }} <small>كم</small></td>
                            <td class="text-center"><small>{{ Str::limit($dispense->notes, 30) ?: '-' }}</small></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning edit-btn" style="border-radius: 8px;"
                                        data-id="{{ $dispense->id }}"
                                        data-item-id="{{ $dispense->inventory_item_id }}"
                                        data-quantity="{{ $dispense->quantity }}"
                                        data-mileage="{{ $dispense->current_mileage }}"
                                        data-date="{{ $dispense->dispense_date->format('Y-m-d') }}"
                                        data-notes="{{ addslashes($dispense->notes) }}"
                                        data-type="{{ $dispense->inventoryItem->type }}"
                                        data-unit="{{ $dispense->inventoryItem->unit }}"
                                        data-stock="{{ $dispense->inventoryItem->quantity + $dispense->quantity }}"
                                        data-name="{{ $dispense->inventoryItem->name }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-danger delete-btn" style="border-radius: 8px; margin-top: 5px;"
                                        data-id="{{ $dispense->id }}"
                                        data-name="{{ $dispense->inventoryItem->name }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <h5>لا توجد صرفيات في الفترة المحددة</h5>
                                <a href="{{ route('oil-management.dispense.create') }}" class="btn btn-primary mt-2"><i class="fas fa-plus me-1"></i> إضافة صرفية جديدة</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($dispenses->hasPages())
            <div class="card-footer bg-white"><div class="d-flex justify-content-center">{{ $dispenses->withQueryString()->links() }}</div></div>
        @endif
    </div>
</div>

<!-- مودال التعديل -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i> تعديل عملية الصرف</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="info-box"><div class="d-flex align-items-center"><i class="fas fa-box me-3 fa-2x"></i><div><strong id="itemNameDisplay"></strong><br><small class="current-stock" id="currentStockDisplay"></small></div></div></div>
                    <div class="mb-3"><label class="form-label fw-semibold"><i class="fas fa-cubes text-primary me-1"></i> الكمية المنصرفة</label><input type="number" name="quantity" id="edit_quantity" class="form-control quantity-input" step="0.01" min="0.01" required><small class="text-muted" id="quantityHint"></small><div id="quantityError" class="text-danger small mt-1" style="display: none;"></div></div>
                    <div class="mb-3"><label class="form-label fw-semibold"><i class="fas fa-tachometer-alt text-primary me-1"></i> عدد الكيلومترات</label><input type="number" name="current_mileage" id="edit_mileage" class="form-control" required min="0"></div>
                    <div class="mb-3"><label class="form-label fw-semibold"><i class="fas fa-calendar-alt text-primary me-1"></i> تاريخ الصرف</label><input type="date" name="dispense_date" id="edit_date" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold"><i class="fas fa-sticky-note text-primary me-1"></i> ملاحظات</label><textarea name="notes" id="edit_notes" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> إلغاء</button>
                    <button type="submit" class="btn btn-update text-white"><i class="fas fa-save me-1"></i> حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
let currentStockAfterReturn = null;
let currentItemUnit = null;

$(document).ready(function() {
    // Tom Select
    if ($('#vehicleSelect').length) {
        new TomSelect('#vehicleSelect', {
            create: false, sortField: 'text', searchField: ['text', 'data-plate'],
            maxOptions: 50, placeholder: '🔍 ابحث عن سيارة...', closeAfterSelect: true,
            render: {
                option: function(data, escape) {
                    var plate = $(data.element).data('plate') || '';
                    return '<div><i class="fas fa-car text-success me-2"></i> ' + escape(data.text) + (plate ? '<br><small class="text-muted">📋 ' + escape(plate) + '</small>' : '') + '</div>';
                },
                item: function(data, escape) { return '<div><i class="fas fa-car me-1"></i> ' + escape(data.text) + '</div>'; }
            }
        });
    }
    
    // الفلاتر
    $('#projectSelect, #typeSelect, #vehicleSelect').on('change', function() { $('#filterForm').submit(); });
    
    // الفترات السريعة
    $('#quickPeriod').change(function() {
        let today = new Date(), from = '', to = '';
        switch($(this).val()) {
            case 'this_month':
                from = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-01';
                to = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(new Date(today.getFullYear(), today.getMonth() + 1, 0).getDate()).padStart(2, '0');
                break;
            case 'last_month':
                let lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                from = lastMonth.getFullYear() + '-' + String(lastMonth.getMonth() + 1).padStart(2, '0') + '-01';
                to = lastMonth.getFullYear() + '-' + String(lastMonth.getMonth() + 1).padStart(2, '0') + '-' + String(new Date(lastMonth.getFullYear(), lastMonth.getMonth() + 1, 0).getDate()).padStart(2, '0');
                break;
            case 'last_3_months':
                let threeMonthsAgo = new Date(today.getFullYear(), today.getMonth() - 3, 1);
                from = threeMonthsAgo.getFullYear() + '-' + String(threeMonthsAgo.getMonth() + 1).padStart(2, '0') + '-01';
                to = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(new Date(today.getFullYear(), today.getMonth() + 1, 0).getDate()).padStart(2, '0');
                break;
            case 'this_year':
                from = today.getFullYear() + '-01-01';
                to = today.getFullYear() + '-12-31';
                break;
            default: return;
        }
        $('#fromDate').val(from);
        $('#toDate').val(to);
        $('#filterForm').submit();
    });
    
    // التحقق من الكمية
    $('#edit_quantity').on('input', function() {
        let newQuantity = parseFloat($(this).val()), maxQuantity = currentStockAfterReturn;
        if (newQuantity > maxQuantity) {
            $('#quantityError').text(`⚠️ الكمية المطلوبة أكبر من المتوفر في المخزون (${maxQuantity} ${currentItemUnit})`).show();
            $('.btn-update').prop('disabled', true);
        } else if (newQuantity <= 0) {
            $('#quantityError').text(`⚠️ الكمية يجب أن تكون أكبر من صفر`).show();
            $('.btn-update').prop('disabled', true);
        } else {
            $('#quantityError').hide();
            $('.btn-update').prop('disabled', false);
        }
    });
    
    // أزرار التعديل
    $(document).on('click', '.edit-btn', function() {
        let $btn = $(this);
        currentItemUnit = $btn.data('unit');
        currentStockAfterReturn = $btn.data('stock');
        
        $('#editForm').attr('action', '{{ route("oil-management.dispense.update", "__ID__") }}'.replace('__ID__', $btn.data('id')));
        $('#edit_quantity').val($btn.data('quantity'));
        $('#edit_mileage').val($btn.data('mileage'));
        $('#edit_date').val($btn.data('date'));
        $('#edit_notes').val($btn.data('notes') || '');
        $('#itemNameDisplay').text($btn.data('name'));
        
        let icon = $btn.data('type') === 'oil' ? '🛢️' : '🔧';
        let typeText = $btn.data('type') === 'oil' ? 'زيت' : 'فلتر';
        $('#currentStockDisplay').html(`${icon} ${typeText} | المخزون الحالي: <strong>${$btn.data('stock')} ${$btn.data('unit')}</strong> | الكمية المصروفة: <strong>${$btn.data('quantity')} ${$btn.data('unit')}</strong>`);
        $('#quantityHint').text(`💡 الكمية المتوفرة حالياً في المخزون: ${$btn.data('stock')} ${$btn.data('unit')}`);
        
        $('.btn-update').prop('disabled', false);
        $('#quantityError').hide();
        new bootstrap.Modal(document.getElementById('editModal')).show();
    });
    
    // أزرار الحذف
    $(document).on('click', '.delete-btn', function() {
        let $btn = $(this);
        Swal.fire({
            title: 'هل أنت متأكد؟',
            html: `هل تريد حذف عملية صرف "<strong>${$btn.data('name')}</strong>"؟<br>سيتم استرجاع الكمية إلى المخزون.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'نعم، احذف',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("oil-management.dispense.destroy", "__ID__") }}'.replace('__ID__', $btn.data('id'));
                form.innerHTML = '@csrf @method('DELETE')';
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
});

// طباعة التقرير
function printReport() {
    let printContent = document.querySelector('.print-report').innerHTML;
    let printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html><html dir="rtl" lang="ar"><head><meta charset="UTF-8"><title>تقرير صرف الزيوت والفلاتر</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: 'Segoe UI', 'Cairo', sans-serif; background: white; }
            .print-report { max-width: 100%; margin: 0 auto; padding: 20px; }
            .company-info { display: flex; justify-content: space-between; margin-bottom: 20px; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
            .company-name { font-size: 18px; font-weight: bold; color: #667eea; }
            .report-date { font-size: 11px; color: #7f8c8d; }
            .print-header { margin-bottom: 20px; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
            .print-title { font-size: 22px; font-weight: bold; color: #667eea; margin-bottom: 5px; }
            .print-subtitle { font-size: 12px; color: #7f8c8d; }
            .print-info { background: #f8f9fa; padding: 10px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #667eea; }
            .print-info strong { color: #667eea; }
            .print-stats { display: flex; gap: 15px; margin-bottom: 25px; }
            .print-stat-card { flex: 1; padding: 12px; border-radius: 8px; text-align: center; color: white; }
            .print-stat-card:nth-child(1) { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
            .print-stat-card:nth-child(2) { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
            .print-stat-card:nth-child(3) { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
            .print-stat-card:nth-child(4) { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
            .print-stat-card strong { display: block; font-size: 11px; margin-bottom: 5px; }
            .print-stat-card .value { font-size: 18px; font-weight: bold; }
            .print-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11px; }
            .print-table th { background: #2c3e50; color: white; padding: 8px; border: 1px solid #46637a; }
            .print-table td { border: 1px solid #dee2e6; padding: 6px; text-align: center; }
            .print-table tr:nth-child(even) { background-color: #f8f9fa; }
            .print-footer { margin-top: 30px; padding-top: 15px; border-top: 2px solid #667eea; text-align: center; font-size: 10px; }
            @media print { @page { size: A4; margin: 1.5cm; } body { padding: 0; margin: 0; } }
        </style>
        </head><body>${printContent}<script>window.onload=function(){setTimeout(function(){window.print();setTimeout(function(){window.close();},1000)},300)};<\/script></body></html>
    `);
    printWindow.document.close();
}
</script>
@endsection