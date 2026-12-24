@extends('layouts.app')

@section('title', 'تقارير الخلاطات الخرسانية')

@section('content')
<div class="container px-3 px-md-4 px-lg-5">
    <div class="row mx-0 mx-md-1">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="alert text-white text-center fw-bold bg-primary position-relative py-2">
                    <a href="{{ route('mixers.index') }}" class="btn btn-outline-light position-absolute start-0 ms-2 px-3">
                        🔙 العودة
                    </a>
                    <h5 class="mb-0">📊 تقرير الخلاطات الخرسانية</h5>
                </div>
                <div class="card-body px-3 px-md-4 px-lg-5">

                    <!-- فلتر التقرير -->
                    <div class="card mb-3 border">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-bold">🔍 فلتر الخلاطات</h6>
                        </div>
                        <div class="card-body py-2">
                            <form method="GET" action="{{ route('mixers.reports') }}" class="row g-2 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold mb-1">المشروع</label>
                                    <select class="form-select form-select-sm" name="project_id">
                                        <option value="">جميع المشاريع</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                                {{ $project->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold mb-1">النوع</label>
                                    <select class="form-select form-select-sm" name="is_mobile">
                                        <option value="">جميع الأنواع</option>
                                        <option value="1" {{ request('is_mobile') == '1' ? 'selected' : '' }}>متنقلة</option>
                                        <option value="0" {{ request('is_mobile') == '0' ? 'selected' : '' }}>ثابتة</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold mb-1">الحالة</label>
                                    <select class="form-select form-select-sm" name="status">
                                        <option value="">جميع الحالات</option>
                                        <option value="نشط" {{ request('status') == 'نشط' ? 'selected' : '' }}>نشط</option>
                                        <option value="متوقف" {{ request('status') == 'متوقف' ? 'selected' : '' }}>متوقف</option>
                                        <option value="تحت الصيانة" {{ request('status') == 'تحت الصيانة' ? 'selected' : '' }}>تحت الصيانة</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mt-2">
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        🔍 بحث
                                    </button>
                                    <a href="{{ route('mixers.reports') }}" class="btn btn-sm btn-outline-secondary">
                                        🔄 إعادة تعيين
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    @php
                        // إحصاءات أساسية
                        $activeMixers = $mixers->where('status', 'نشط')->count();
                        $maintenanceMixers = $mixers->where('status', 'تحت الصيانة')->count();
                        $mobileMixers = $mixers->where('is_mobile', true)->count();
                        $fixedMixers = $mixers->where('is_mobile', false)->count();
                        $withCompressor = $mixers->where('has_compressor', true)->count();
                    @endphp

                    <!-- الإحصائيات العامة -->
                    <div class="card mb-3 border">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-bold">📈 الإحصائيات العامة</h6>
                        </div>
                        <div class="card-body py-2">
                            <div class="row text-center g-2">
                                <div class="col-md-3 col-6">
                                    <div class="p-2 border rounded bg-light">
                                        <div class="fs-4 fw-bold text-primary">{{ $totalMixers }}</div>
                                        <small class="text-muted">إجمالي الخلاطات</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-2 border rounded bg-light">
                                        <div class="fs-4 fw-bold text-success">{{ $activeMixers }}</div>
                                        <small class="text-muted">نشطة</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-2 border rounded bg-light">
                                        <div class="fs-4 fw-bold text-info">{{ $mobileMixers }}</div>
                                        <small class="text-muted">متنقلة</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-2 border rounded bg-light">
                                        <div class="fs-4 fw-bold text-warning">{{ $withCompressor }}</div>
                                        <small class="text-muted">بكمبرسور</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- جدول الإحصائيات حسب المشروع -->
                    @php
                        $projectsWithMixers = $projects->filter(function($project) use ($mixers) {
                            return $mixers->where('project_id', $project->id)->count() > 0;
                        });
                    @endphp

                    @if($projectsWithMixers->count() > 0)
                    <div class="card mb-3 border">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-bold">🏢 الإحصائيات حسب المشروع</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 25%">المشروع</th>
                                            <th class="text-center" style="width: 15%">عدد الخلاطات</th>
                                            <th class="text-center" style="width: 15%">متنقلة</th>
                                            <th class="text-center" style="width: 15%">ثابتة</th>
                                            <th class="text-center" style="width: 15%">إجمالي الاسمنت</th>
                                            <th class="text-center" style="width: 15%">إجمالي الماء</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($projectsWithMixers as $project)
                                            @php
                                                $projectMixers = $mixers->where('project_id', $project->id);
                                                $projectMobile = $projectMixers->where('is_mobile', true)->count();
                                                $projectFixed = $projectMixers->where('is_mobile', false)->count();
                                                $projectCementCapacity = $projectMixers->sum('total_cement_capacity');
                                                $projectWaterCapacity = $projectMixers->sum('total_water_capacity');
                                                $totalProject = $projectMixers->count();
                                            @endphp
                                            <tr>
                                                <td><strong>{{ $project->name }}</strong></td>
                                                <td class="text-center">{{ $totalProject }}</td>
                                                <td class="text-center">
                                                    <span class="badge bg-info">{{ $projectMobile }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-secondary">{{ $projectFixed }}</span>
                                                </td>
                                                <td class="text-center fw-bold">{{ number_format($projectCementCapacity, 0) }} طن</td>
                                                <td class="text-center fw-bold">{{ number_format($projectWaterCapacity, 0) }} لتر</td>
                                            </tr>
                                        @endforeach
                                        <!-- صف الإجماليات -->
                                        <tr class="table-secondary fw-bold">
                                            <td><strong>الإجماليات</strong></td>
                                            <td class="text-center">{{ $totalMixers }}</td>
                                            <td class="text-center">{{ $mobileMixers }}</td>
                                            <td class="text-center">{{ $fixedMixers }}</td>
                                            <td class="text-center">{{ number_format($totalCementCapacity, 0) }} طن</td>
                                            <td class="text-center">{{ number_format($totalWaterCapacity, 0) }} لتر</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- زر الطباعة -->
                    <div class="mb-3 text-center">
                        <button class="btn btn-success btn-sm px-4" onclick="printReport()">
                            🖨️ طباعة التقرير
                        </button>
                    </div>

                    <!-- بطاقات الخلاطات - تصميم مضغوط -->
                    @if($mixers->isEmpty())
                        <div class="text-center py-4">
                            <div class="fs-1 text-muted mb-2">🏗️</div>
                            <h6 class="text-muted">لا توجد خلاطات للعرض</h6>
                        </div>
                    @else
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                            @foreach($mixers as $mixer)
                            <div class="col">
                                <div class="card h-100 border shadow-sm" style="min-height: 350px;">
                                    <!-- صورة الخلاطة - مضغوطة -->
                                    <div class="position-relative" style="height: 120px;">
                                        @if($mixer->primaryImage)
                                            <img src="{{ asset('public/storage/' . $mixer->primaryImage->image_path) }}" 
                                                 class="w-100 h-100" 
                                                 alt="{{ $mixer->name }}"
                                                 style="object-fit: cover;"
                                                 data-print-src="{{ asset('public/storage/' . $mixer->primaryImage->image_path) }}">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                                <i class="fas fa-industry fa-2x text-secondary"></i>
                                            </div>
                                        @endif
                                        <!-- شارة الحالة -->
                                        <div class="position-absolute top-0 end-0 m-1">
                                            <span class="badge bg-{{ $mixer->status == 'نشط' ? 'success' : 'warning' }} px-2 py-1">
                                                {{ $mixer->status }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="card-body p-3">
                                        <!-- العنوان -->
                                        <h6 class="card-title fw-bold mb-1 text-truncate">{{ $mixer->name }}</h6>
                                        <p class="card-text text-muted small mb-2">
                                            <span class="me-2">{{ $mixer->type }}</span>
                                            <span class="me-2">|</span>
                                            <span>{{ $mixer->project->name }}</span>
                                        </p>
                                        
                                        <!-- النوع -->
                                        <div class="mb-2">
                                            <span class="badge bg-{{ $mixer->is_mobile ? 'info' : 'secondary' }}">
                                                {{ $mixer->is_mobile ? 'متنقلة' : 'ثابتة' }}
                                            </span>
                                            @if($mixer->manufacturer_country)
                                            <span class="badge bg-light text-dark ms-1">
                                                {{ $mixer->manufacturer_country }}
                                            </span>
                                            @endif
                                        </div>

                                        <!-- خزانات الاسمنت -->
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <div>
                                                    <small class="text-muted d-block">خزانات الاسمنت</small>
                                                    <div class="fw-bold">
                                                        @if($mixer->cement_tanks_count > 0)
                                                            {{ $mixer->cement_tanks_count }} خزان
                                                        @else
                                                            لا يوجد
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div>
                                                    <small class="text-muted d-block">السعة</small>
                                                    <div class="fw-bold">
                                                        @if($mixer->total_cement_capacity > 0)
                                                            {{ number_format($mixer->total_cement_capacity, 0) }} طن
                                                        @else
                                                            ---
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- خزانات الماء -->
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <div>
                                                    <small class="text-muted d-block">خزانات الماء</small>
                                                    <div class="fw-bold">
                                                        @if($mixer->water_tanks_count > 0)
                                                            {{ $mixer->water_tanks_count }} خزان
                                                        @else
                                                            لا يوجد
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div>
                                                    <small class="text-muted d-block">السعة</small>
                                                    <div class="fw-bold">
                                                        @if($mixer->total_water_capacity > 0)
                                                            {{ number_format($mixer->total_water_capacity, 0) }} لتر
                                                        @else
                                                            ---
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- معلومات إضافية -->
                                        <div class="border-top pt-2 mt-2">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <small class="text-muted d-block">الكمبرسور</small>
                                                    <span class="badge bg-{{ $mixer->has_compressor ? 'success' : 'danger' }} px-2 py-1">
                                                        {{ $mixer->has_compressor ? 'نعم' : 'لا' }}
                                                    </span>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted d-block">الموقع</small>
                                                    <div class="text-truncate">{{ $mixer->location }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- داخل حلقة foreach للخلاطات، بعد قسم المعلومات الإضافية -->
@if($mixer->notes)
<div class="border-top pt-2 mt-2">
    <div class="d-flex align-items-start">
        <div class="me-2">
            <i class="fas fa-sticky-note text-warning"></i>
        </div>
        <div>
            <small class="text-muted d-block mb-1">📝 الملاحظات</small>
            <div class="notes-container" style="max-height: 60px; overflow-y: auto;">
                <p class="mb-0 text-dark small" style="line-height: 1.3; font-size: 0.85rem;">
                    {{ Str::limit($mixer->notes, 100) }}
                    @if(strlen($mixer->notes) > 100)
                    <span class="text-primary cursor-pointer" onclick="showFullNotes('{{ $mixer->id }}', `{{ addslashes($mixer->notes) }}`)">
                        ... عرض المزيد
                    </span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>



<script>
function printReport() {
    // إنشاء محتوى الطباعة المحسن
    let printContent = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>تقرير الخلاطات الخرسانية</title>
            <style>
                @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap');
                
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                    -webkit-print-color-adjust: exact;
                    color-adjust: exact;
                }
                
                body {
                    font-family: 'Cairo', sans-serif;
                    font-size: 9pt;
                    line-height: 1.3;
                    color: #333;
                    padding: 5mm 8mm;
                    background: white;
                }
                
                /* ترويسة التقرير */
                .report-header {
                    text-align: center;
                    margin-bottom: 15px;
                    padding-bottom: 10px;
                    border-bottom: 2px solid #2c5282;
                }
                
                .report-header h1 {
                    color: #1a365d;
                    font-size: 16pt;
                    font-weight: 700;
                    margin-bottom: 5px;
                }
                
                .report-header .subtitle {
                    color: #4a5568;
                    font-size: 10pt;
                }
                
                /* معلومات التقرير */
                .report-info {
                    background: #f7fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 6px;
                    padding: 8px;
                    margin-bottom: 15px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }
                
                .report-info-item {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    padding: 0 8px;
                }
                
                .report-info-label {
                    font-size: 8pt;
                    color: #718096;
                    margin-bottom: 3px;
                }
                
                .report-info-value {
                    font-size: 9pt;
                    font-weight: 700;
                    color: #2d3748;
                }
                
                /* الإحصائيات */
                .stats-section {
                    margin: 15px 0;
                }
                
                .stats-title {
                    font-size: 11pt;
                    font-weight: 700;
                    color: #2c5282;
                    margin-bottom: 10px;
                }
                
                .stats-grid {
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 10px;
                    margin-bottom: 15px;
                }
                
                .stat-card {
                    border: 1px solid #e2e8f0;
                    border-radius: 6px;
                    padding: 10px;
                    text-align: center;
                    background: white;
                }
                
                .stat-number {
                    font-size: 14pt;
                    font-weight: 800;
                    color: #2d3748;
                    margin-bottom: 3px;
                }
                
                .stat-label {
                    font-size: 8pt;
                    color: #718096;
                }
                
                /* الجدول */
                .data-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 10px 0;
                    font-size: 8pt;
                }
                
                .data-table thead {
                    background: #2c5282;
                }
                
                .data-table th {
                    color: white;
                    font-weight: 600;
                    padding: 8px;
                    text-align: center;
                }
                
                .data-table td {
                    padding: 6px;
                    text-align: center;
                    border: 1px solid #e2e8f0;
                }
                
                .total-row {
                    background: #e6fffa;
                    font-weight: 700;
                }
                
                /* بطاقات الخلاطات */
                .mixers-section {
                    margin: 15px 0;
                }
                
                .mixers-title {
                    font-size: 11pt;
                    font-weight: 700;
                    color: #2c5282;
                    margin-bottom: 10px;
                }
                
                .mixer-card-compact {
                    border: 1px solid #e2e8f0;
                    border-radius: 8px;
                    background: white;
                    padding: 12px;
                    margin-bottom: 15px;
                    page-break-inside: avoid;
                }
                
                /* صورة الخلاطة */
                .mixer-image {
                    width: 100%;
                    height: 350px;
                    overflow: hidden;
                    position: relative;
                    background: #f8f9fa;
                    margin-bottom: 10px;
                    border-radius: 6px;
                }
                
                .mixer-image img {
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                }
                
                .status-badge {
                    position: absolute;
                    top: 5px;
                    left: 5px;
                    padding: 3px 8px;
                    border-radius: 12px;
                    font-size: 8pt;
                    font-weight: 600;
                }
                
                .status-active {
                    background: #c6f6d5;
                    color: #22543d;
                    border: 1px solid #9ae6b4;
                }
                
                .status-maintenance {
                    background: #fed7d7;
                    color: #742a2a;
                    border: 1px solid #fc8181;
                }
                
                /* معلومات الخلاطة */
                .mixer-header {
                    margin-bottom: 10px;
                }
                
                .mixer-name {
                    font-size: 11pt;
                    font-weight: 700;
                    color: #2d3748;
                    margin-bottom: 5px;
                }
                
                .mixer-code {
                    font-size: 8pt;
                    color: #718096;
                }
                
                .mixer-details-grid {
                    display: grid;
                    grid-template-columns: repeat(2, 1fr);
                    gap: 8px;
                    margin: 8px 0;
                }
                
                .detail-item {
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 4px;
                    padding: 6px;
                }
                
                .detail-label {
                    font-size: 7pt;
                    color: #718096;
                    margin-bottom: 2px;
                }
                
                .detail-value {
                    font-size: 8pt;
                    font-weight: 600;
                    color: #2d3748;
                }
                
                /* جداول الخزانات */
                .tanks-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 8px 0;
                    font-size: 7pt;
                }
                
                .tanks-table thead {
                    background: #f6ad55;
                }
                
                .tanks-table th {
                    color: white;
                    font-weight: 600;
                    padding: 6px;
                    text-align: center;
                }
                
                .tanks-table td {
                    padding: 4px;
                    text-align: center;
                    border: 1px solid #feebc8;
                }
                
                .tanks-summary {
                    background: #fffaf0;
                    border: 1px solid #fbd38d;
                    border-radius: 6px;
                    padding: 8px;
                    margin: 8px 0;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }
                
                .summary-item {
                    text-align: center;
                }
                
                .summary-number {
                    font-size: 12pt;
                    font-weight: 800;
                    color: #dd6b20;
                }
                
                .summary-label {
                    font-size: 7pt;
                    color: #744210;
                }
                
                /* التذييل */
                .report-footer {
                    margin-top: 20px;
                    padding-top: 10px;
                    border-top: 1px solid #2c5282;
                    text-align: center;
                    color: #4a5568;
                    font-size: 8pt;
                }
                
                @page {
                    size: A4;
                    margin: 5mm 8mm;
                }
                
                h1, h2, h3 {
                    page-break-after: avoid;
                }
                
                .notes-container {
                    max-height: 60px;
                    overflow-y: auto;
                    padding-right: 5px;
                }
                
                .notes-container::-webkit-scrollbar {
                    width: 4px;
                }
                
                .notes-container::-webkit-scrollbar-track {
                    background: #f1f1f1;
                    border-radius: 2px;
                }
                
                .notes-container::-webkit-scrollbar-thumb {
                    background: #ffc107;
                    border-radius: 2px;
                }
                
                .notes-container::-webkit-scrollbar-thumb:hover {
                    background: #e0a800;
                }
                
                .notes-badge {
                    background: linear-gradient(135deg, #ffc107 0%, #ffd54f 100%);
                    color: #212529;
                    font-weight: 600;
                    padding: 4px 10px;
                    border-radius: 12px;
                    border: 1px solid #ffc107;
                }
            </style>
        </head>
        <body>
            <!-- الترويسة -->
            <div class="report-header">
                <h1>تقرير الخلاطات الخرسانية</h1>
                <div class="subtitle">تاريخ التقرير: ${new Date().toLocaleDateString('ar-EG')}</div>
            </div>
            
            <!-- معلومات التقرير -->
            <div class="report-info">
                <div class="report-info-item">
                    <span class="report-info-label">عدد الخلاطات</span>
                    <span class="report-info-value">{{ $totalMixers }}</span>
                </div>
                <div class="report-info-item">
                    <span class="report-info-label">إجمالي الاسمنت</span>
                    <span class="report-info-value">{{ number_format($totalCementCapacity, 0) }} طن</span>
                </div>
                <div class="report-info-item">
                    <span class="report-info-label">إجمالي الماء</span>
                    <span class="report-info-value">{{ number_format($totalWaterCapacity, 0) }} لتر</span>
                </div>
            </div>
            
            <!-- الإحصائيات -->
            <div class="stats-section">
                <div class="stats-title">الإحصائيات العامة</div>
                <div class="stats-grid">
                    <div class="stat-card" style="background: #ebf8ff;">
                        <div class="stat-number">{{ $totalMixers }}</div>
                        <div class="stat-label">إجمالي الخلاطات</div>
                    </div>
                    <div class="stat-card" style="background: #f0fff4;">
                        <div class="stat-number">{{ $activeMixers }}</div>
                        <div class="stat-label">نشطة</div>
                    </div>
                    <div class="stat-card" style="background: #fffaf0;">
                        <div class="stat-number">{{ $maintenanceMixers }}</div>
                        <div class="stat-label">تحت الصيانة</div>
                    </div>
                    <div class="stat-card" style="background: #ebf8ff;">
                        <div class="stat-number">{{ $withCompressor }}</div>
                        <div class="stat-label">بكمبرسور</div>
                    </div>
                </div>
            </div>
            
            <!-- جدول الإحصائيات حسب المشروع -->
            @if($projectsWithMixers->count() > 0)
            <div class="stats-section">
                <div class="stats-title">الإحصائيات حسب المشروع</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>المشروع</th>
                            <th>العدد</th>
                            <th>متنقلة</th>
                            <th>ثابتة</th>
                            <th>الاسمنت</th>
                            <th>الماء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projectsWithMixers as $project)
                            @php
                                $projectMixers = $mixers->where('project_id', $project->id);
                                $projectMobile = $projectMixers->where('is_mobile', true)->count();
                                $projectFixed = $projectMixers->where('is_mobile', false)->count();
                                $projectCementCapacity = $projectMixers->sum('total_cement_capacity');
                                $projectWaterCapacity = $projectMixers->sum('total_water_capacity');
                                $totalProject = $projectMixers->count();
                            @endphp
                            <tr>
                                <td>{{ $project->name }}</td>
                                <td>{{ $totalProject }}</td>
                                <td>{{ $projectMobile }}</td>
                                <td>{{ $projectFixed }}</td>
                                <td>{{ number_format($projectCementCapacity, 0) }} طن</td>
                                <td>{{ number_format($projectWaterCapacity, 0) }} لتر</td>
                            </tr>
                        @endforeach
                        <tr class="total-row">
                            <td><strong>الإجمالي</strong></td>
                            <td><strong>{{ $totalMixers }}</strong></td>
                            <td><strong>{{ $mobileMixers }}</strong></td>
                            <td><strong>{{ $fixedMixers }}</strong></td>
                            <td><strong>{{ number_format($totalCementCapacity, 0) }} طن</strong></td>
                            <td><strong>{{ number_format($totalWaterCapacity, 0) }} لتر</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @endif
            
            <!-- بطاقات الخلاطات -->
            <div class="mixers-section">
                <div class="mixers-title">تفاصيل الخلاطات</div>
                
                @foreach($mixers as $mixer)
                <div class="mixer-card-compact">
                    <!-- صورة الخلاطة -->
                    <div class="mixer-image">
                        @if($mixer->primaryImage)
                            <img src="{{ asset('public/storage/' . $mixer->primaryImage->image_path) }}" alt="{{ $mixer->name }}">
                        @else
                            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#a0aec0;">
                                🏗️ لا توجد صورة
                            </div>
                        @endif
                        <div class="status-badge {{ $mixer->status == 'نشط' ? 'status-active' : 'status-maintenance' }}">
                            {{ $mixer->status }}
                        </div>
                    </div>
                    
                    <!-- معلومات الخلاطة -->
                    <div class="mixer-header">
                        <div class="mixer-name">{{ $mixer->name }}</div>
                        <div class="mixer-code">
                            الكود: {{ $mixer->type }} | المشروع: {{ $mixer->project->name }}
                        </div>
                    </div>
                    
                    <!-- تفاصيل الخلاطة -->
                    <div class="mixer-details-grid">
                        <div class="detail-item">
                            <div class="detail-label">النوع</div>
                            <div class="detail-value">{{ $mixer->is_mobile ? 'متنقلة' : 'ثابتة' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">بلد المنشأ</div>
                            <div class="detail-value">{{ $mixer->manufacturer_country ?: 'غير محدد' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">الموقع</div>
                            <div class="detail-value">{{ $mixer->location }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">تاريخ التركيب</div>
                            <div class="detail-value">{{ $mixer->installation_date ? date('Y-m-d', strtotime($mixer->installation_date)) : 'غير محدد' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">الحالة الفنية</div>
                            <div class="detail-value">{{ $mixer->condition }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">الكمبرسور</div>
                            <div class="detail-value">
                                @if($mixer->has_compressor)
                                    نعم ({{ number_format($mixer->compressor_capacity, 0) }} لتر)
                                @else
                                    لا
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- خزانات الاسمنت -->
                    @if($mixer->cement_tanks && count($mixer->cement_tanks) > 0)
                    <div style="margin-top: 8px;">
                        <div style="font-size: 9pt; font-weight: 700; color: #2c5282; margin-bottom: 5px;">خزانات الاسمنت</div>
                        <div class="tanks-summary">
                            <div class="summary-item">
                                <div class="summary-number">{{ $mixer->cement_tanks_count }}</div>
                                <div class="summary-label">عدد الخزانات</div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-number">{{ number_format($mixer->total_cement_capacity, 0) }}</div>
                                <div class="summary-label">إجمالي السعة (طن)</div>
                            </div>
                        </div>
                        <table class="tanks-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الخزان</th>
                                    <th>السعة (طن)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mixer->cement_tanks as $index => $capacity)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>خزان {{ $index + 1 }}</td>
                                    <td><strong>{{ number_format($capacity, 0) }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                    
                    <!-- خزانات الماء -->
                    @if($mixer->water_tanks && count($mixer->water_tanks) > 0)
                    <div style="margin-top: 8px;">
                        <div style="font-size: 9pt; font-weight: 700; color: #4299e1; margin-bottom: 5px;">خزانات الماء</div>
                        <div class="tanks-summary" style="background: #ebf8ff; border-color: #90cdf4;">
                            <div class="summary-item">
                                <div class="summary-number">{{ $mixer->water_tanks_count }}</div>
                                <div class="summary-label">عدد الخزانات</div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-number">{{ number_format($mixer->total_water_capacity, 0) }}</div>
                                <div class="summary-label">إجمالي السعة (لتر)</div>
                            </div>
                        </div>
                        <table class="tanks-table" style="border-color: #bee3f8;">
                            <thead style="background: #4299e1;">
                                <tr>
                                    <th>#</th>
                                    <th>الخزان</th>
                                    <th>السعة (لتر)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mixer->water_tanks as $index => $capacity)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>خزان {{ $index + 1 }}</td>
                                    <td><strong>{{ number_format($capacity, 0) }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                    <!-- بعد خزانات الماء في بطاقة الخلاطة في نموذج الطباعة -->
@if($mixer->notes)
<div style="margin-top: 8px; background: #fffaf0; border: 1px solid #fbd38d; border-radius: 6px; padding: 8px;">
    <div style="font-size: 8pt; font-weight: 700; color: #d69e2e; margin-bottom: 5px;">
        📝 الملاحظات
    </div>
    <div style="font-size: 8pt; color: #744210; line-height: 1.4; white-space: pre-line; text-align: right;">
        {{ $mixer->notes }}
    </div>
</div>
@endif
                </div>
                @endforeach
            </div>
            
            <!-- التذييل -->
            <div class="report-footer">
                <div style="margin-bottom: 5px;">
                    إجمالي سعة الاسمنت: {{ number_format($totalCementCapacity, 0) }} طن | 
                    إجمالي سعة الماء: {{ number_format($totalWaterCapacity, 0) }} لتر
                </div>
                <div>
                    تم الطباعة في: ${new Date().toLocaleString('ar-EG', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })}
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
    
    // الطباعة بعد تحميل الصور
    printWindow.onload = function() {
        setTimeout(() => {
            printWindow.print();
            setTimeout(() => {
                printWindow.close();
            }, 100);
        }, 1000);
    };
}
// وظيفة عرض الملاحظات الكاملة
function showFullNotes(mixerId, notes) {
    // إنشاء نافذة عرض الملاحظات
    const notesModal = `
        <div id="notesModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-sticky-note me-2"></i>
                            الملاحظات - خلاطة ${mixerId}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="notes-content p-3 bg-light rounded" style="max-height: 300px; overflow-y: auto;">
                            <p class="mb-0 text-dark" style="white-space: pre-line; line-height: 1.6; text-align: right;">
                                ${notes}
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            إغلاق
                        </button>
                        <button type="button" class="btn btn-warning" onclick="copyNotes('${notes}')">
                            <i class="fas fa-copy me-1"></i> نسخ الملاحظات
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // إضافة النافذة إلى DOM
    if (!document.getElementById('notesModal')) {
        document.body.insertAdjacentHTML('beforeend', notesModal);
    }
    
    // عرض النافذة
    const modal = new bootstrap.Modal(document.getElementById('notesModal'));
    modal.show();
}

// وظيفة نسخ الملاحظات
function copyNotes(text) {
    navigator.clipboard.writeText(text).then(() => {
        // إظهار رسالة نجاح
        const toast = document.createElement('div');
        toast.className = 'position-fixed bottom-0 end-0 m-3';
        toast.innerHTML = `
            <div class="toast show" role="alert">
                <div class="toast-header bg-success text-white">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong class="me-auto">تم النسخ</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    تم نسخ الملاحظات إلى الحافظة
                </div>
            </div>
        `;
        document.body.appendChild(toast);
        
        // إزالة الرسالة بعد 3 ثواني
        setTimeout(() => {
            toast.remove();
        }, 3000);
    });
}
</script>
@endsection