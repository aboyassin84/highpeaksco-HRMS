@extends('layouts.app')

@section('title', 'تقارير المولدات الكهربائية')

@section('content')
<div class="container px-3 px-md-4 px-lg-5">
    <div class="row mx-0 mx-md-1">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="alert text-white text-center fw-bold bg-dark position-relative py-2">
                    <a href="{{ route('generators.index') }}" class="btn btn-outline-light position-absolute start-0 ms-2 px-3">
                        🔙 العودة
                    </a>
                    <h5 class="mb-0">📊 تقرير المولدات الكهربائية</h5>
                </div>
                <div class="card-body px-3 px-md-4 px-lg-5">

                    <!-- فلتر التقرير -->
                    <div class="card mb-3 border">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-bold">🔍 فلتر المولدات</h6>
                        </div>
                        <div class="card-body py-2">
                            <form method="GET" action="{{ route('generators.reports') }}" class="row g-2 align-items-end">
                                <div class="col-md-5">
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
                                <div class="col-md-5">
                                    <label class="form-label fw-bold mb-1">نوع الوقود</label>
                                    <select class="form-select form-select-sm" name="fuel_type">
                                        <option value="">جميع الأنواع</option>
                                        <option value="ديزل" {{ request('fuel_type') == 'ديزل' ? 'selected' : '' }}>ديزل</option>
                                        <option value="بنزين" {{ request('fuel_type') == 'بنزين' ? 'selected' : '' }}>بنزين</option>
                                        <option value="غاز" {{ request('fuel_type') == 'غاز' ? 'selected' : '' }}>غاز</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <div class="d-grid gap-1">
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            🔍 بحث
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    @php
                        // إحصاءات أساسية
                        $totalGenerators = $generators->count();
                        $activeGenerators = $generators->where('status', 'نشط')->count();
                        $maintenanceGenerators = $generators->where('status', 'تحت الصيانة')->count();
                        
                        // إحصاءات الخزانات
                        $hasTankCount = $generators->where('has_tank', true)->count();
                        $totalTankCapacity = $generators->sum('tank_capacity');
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
                                        <div class="fs-4 fw-bold text-primary">{{ $totalGenerators }}</div>
                                        <small class="text-muted">إجمالي المولدات</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-2 border rounded bg-light">
                                        <div class="fs-4 fw-bold text-success">{{ $activeGenerators }}</div>
                                        <small class="text-muted">نشطة</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-2 border rounded bg-light">
                                        <div class="fs-4 fw-bold text-warning">{{ $maintenanceGenerators }}</div>
                                        <small class="text-muted">تحت الصيانة</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-2 border rounded bg-light">
                                        <div class="fs-4 fw-bold text-info">{{ $hasTankCount }}</div>
                                        <small class="text-muted">بخزان</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- جدول الإحصائيات حسب المشروع -->
                    @php
                        $projectsWithGenerators = $projects->filter(function($project) use ($generators) {
                            return $generators->where('project_id', $project->id)->count() > 0;
                        });
                    @endphp

                    @if($projectsWithGenerators->count() > 0)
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
                                            <th class="text-center" style="width: 15%">عدد المولدات</th>
                                            <th class="text-center" style="width: 15%">نشطة</th>
                                            <th class="text-center" style="width: 15%">تحت الصيانة</th>
                                            <th class="text-center" style="width: 15%">بخزان</th>
                                            <th class="text-center" style="width: 15%">سعة الخزانات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($projectsWithGenerators as $project)
                                            @php
                                                $projectGenerators = $generators->where('project_id', $project->id);
                                                $projectActive = $projectGenerators->where('status', 'نشط')->count();
                                                $projectMaintenance = $projectGenerators->where('status', 'تحت الصيانة')->count();
                                                $projectHasTank = $projectGenerators->where('has_tank', true)->count();
                                                $projectTankCapacity = $projectGenerators->sum('tank_capacity');
                                                $totalProject = $projectGenerators->count();
                                            @endphp
                                            <tr>
                                                <td><strong>{{ $project->name }}</strong></td>
                                                <td class="text-center">{{ $totalProject }}</td>
                                                <td class="text-center">
                                                    <span class="badge bg-success">{{ $projectActive }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-warning">{{ $projectMaintenance }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info">{{ $projectHasTank }}</span>
                                                </td>
                                                <td class="text-center fw-bold">{{ number_format($projectTankCapacity, 0) }} لتر</td>
                                            </tr>
                                        @endforeach
                                        <!-- صف الإجماليات -->
                                        <tr class="table-secondary fw-bold">
                                            <td><strong>الإجماليات</strong></td>
                                            <td class="text-center">{{ $totalGenerators }}</td>
                                            <td class="text-center">{{ $activeGenerators }}</td>
                                            <td class="text-center">{{ $maintenanceGenerators }}</td>
                                            <td class="text-center">{{ $hasTankCount }}</td>
                                            <td class="text-center">{{ number_format($totalTankCapacity, 0) }} لتر</td>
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

                    <!-- بطاقات المولدات - تصميم مضغوط -->
                    @if($generators->isEmpty())
                        <div class="text-center py-4">
                            <div class="fs-1 text-muted mb-2">📋</div>
                            <h6 class="text-muted">لا توجد مولدات للعرض</h6>
                        </div>
                    @else
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                            @foreach($generators as $generator)
                            <div class="col">
                                <div class="card h-100 border shadow-sm" style="min-height: 320px;">
                                    <!-- صورة المولد - مضغوطة -->
                                    <div class="position-relative" style="height: 90px;">
                                        @if($generator->primaryImage)
                                            <img src="{{ asset('public/storage/' . $generator->primaryImage->image_path) }}" 
                                                 class="w-100 h-100" 
                                                 alt="{{ $generator->name }}"
                                                 style="object-fit: cover;"
                                                 data-print-src="{{ asset('public/storage/' . $generator->primaryImage->image_path) }}">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                                <i class="fas fa-bolt fa-2x text-secondary"></i>
                                            </div>
                                        @endif
                                        <!-- شارة الحالة -->
                                        <div class="position-absolute top-0 end-0 m-1">
                                            <span class="badge bg-{{ $generator->status == 'نشط' ? 'success' : 'warning' }} px-2 py-1">
                                                {{ $generator->status }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="card-body p-3">
                                        <!-- العنوان -->
                                        <h6 class="card-title fw-bold mb-1 text-truncate">{{ $generator->name }}</h6>
                                        <p class="card-text text-muted small mb-2">
                                            <span class="me-2">{{ $generator->code }}</span>
                                            <span class="me-2">|</span>
                                            <span>{{ $generator->project->name }}</span>
                                        </p>
                                        
                                        <!-- المعلومات الأساسية -->
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <div>
                                                    <small class="text-muted d-block">القدرة</small>
                                                    <div class="fw-bold">{{ number_format($generator->power_kw, 1) }} ك.و</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div>
                                                    <small class="text-muted d-block">نوع الوقود</small>
                                                    <div class="fw-bold">{{ $generator->fuel_type }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <div>
                                                    <small class="text-muted d-block">الخزان</small>
                                                    <div class="fw-bold">
                                                        @if($generator->has_tank)
                                                            {{ number_format($generator->tank_capacity, 0) }} لتر
                                                        @else
                                                            لا يوجد
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div>
                                                    <small class="text-muted d-block">بلد الصنع</small>
                                                    <div class="fw-bold">{{ $generator->manufacturer_country ?: '---' }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- معلومات إضافية -->
                                        <div class="border-top pt-2 mt-2">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <small class="text-muted d-block">الحالة الفنية</small>
                                                    <span class="badge bg-{{ $generator->condition == 'جيد' ? 'success' : ($generator->condition == 'مقبول' ? 'info' : 'warning') }} px-2 py-1">
                                                        {{ $generator->condition }}
                                                    </span>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted d-block">الموقع</small>
                                                    <div class="text-truncate">{{ $generator->location }}</div>
                                                </div>
                                            </div>
                                        </div>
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

<!-- استبدل كود الطباعة الحالي بهذا الكود المحسن -->

<style>
    /* ========== تنسيقات الطباعة المحسنة ========== */
    @media print {
        /* إعدادات عامة */
        * {
            -webkit-print-color-adjust: exact;
            color-adjust: exact;
        }

        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #333;
            padding: 0;
            margin: 0;
        }

        /* إخفاء العناصر غير المرغوب فيها */
        .no-print,
        .btn,
        .alert,
        .card-header.bg-light,
        .card-footer,
        .form-control,
        .form-select {
            display: none !important;
        }

        /* ترويسة التقرير */
        .report-header {
            border-bottom: 3px solid #2c5282;
            padding: 15px 0;
            margin-bottom: 20px;
            text-align: center;
            background: linear-gradient(to right, #f8fafc, #e6f0ff);
            position: relative;
        }

        .report-header h1 {
            color: #1a365d;
            font-size: 22pt;
            font-weight: 800;
            margin-bottom: 8px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .report-header .subtitle {
            color: #4a5568;
            font-size: 11pt;
            font-weight: 500;
        }

        .company-logo {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 80px;
            height: 80px;
            border: 2px solid #2c5282;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #2c5282;
        }

        /* معلومات التقرير */
        .report-info {
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .report-info-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .report-info-label {
            font-size: 9pt;
            color: #718096;
            margin-bottom: 4px;
        }

        .report-info-value {
            font-size: 11pt;
            font-weight: 700;
            color: #2d3748;
        }

        /* الإحصائيات - تصميم حديث */
        .stats-section {
            margin: 25px 0;
        }

        .stats-title {
            font-size: 14pt;
            font-weight: 700;
            color: #2c5282;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .stats-title i {
            margin-left: 10px;
            font-size: 16pt;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .stat-icon {
            font-size: 24px;
            margin-bottom: 10px;
            display: inline-block;
            width: 50px;
            height: 50px;
            line-height: 50px;
            border-radius: 50%;
        }

        .stat-number {
            font-size: 20pt;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 10pt;
            color: #718096;
            font-weight: 500;
        }

        /* الجدول - تصميم محسن */
        .table-section {
            margin: 25px 0;
            page-break-inside: avoid;
        }

        .table-title {
            font-size: 14pt;
            font-weight: 700;
            color: #2c5282;
            margin-bottom: 15px;
            padding-right: 10px;
        }

        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .data-table thead {
            background: linear-gradient(to right, #2c5282, #4299e1);
        }

        .data-table th {
            color: white;
            font-weight: 600;
            font-size: 10.5pt;
            padding: 12px 8px;
            text-align: center;
            border-right: 1px solid rgba(255,255,255,0.1);
        }

        .data-table th:last-child {
            border-right: none;
        }

        .data-table tbody tr {
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .data-table tbody tr:hover {
            background-color: #edf2f7;
        }

        .data-table td {
            padding: 10px 8px;
            font-size: 10pt;
            text-align: center;
            border-right: 1px solid #e2e8f0;
        }

        .data-table td:last-child {
            border-right: none;
        }

        .total-row {
            background: linear-gradient(to right, #e6fffa, #b2f5ea) !important;
            font-weight: 700;
        }

        .total-row td {
            color: #234e52;
            border-top: 2px solid #38b2ac;
            border-bottom: 2px solid #38b2ac;
        }

        /* بطاقات المولدات - تصميم محسن */
        .generators-section {
            margin: 25px 0;
        }

        .generators-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 15px 0;
            page-break-inside: avoid;
        }

        .generator-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px;
            background: white;
            box-shadow: 0 3px 6px rgba(0,0,0,0.08);
            page-break-inside: avoid;
            position: relative;
            overflow: hidden;
        }

        .generator-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, #4299e1, #2c5282);
        }

        .generator-header {
            display: flex;
            align-items: flex-start;
            margin-bottom: 10px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .generator-image {
            width: 80px;
            height: 50px;
            margin-left: 15px;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            background: #f7fafc;
        }

        .generator-image img {
            width: 80%;
            height: 80%;
            object-fit: cover;
        }

        .generator-image .no-image {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #edf2f7, #e2e8f0);
            color: #a0aec0;
            font-size: 16px;
        }

        .generator-info {
            flex: 1;
        }

        .generator-name {
            font-size: 12pt;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 2px;
        }

        .generator-code {
            font-size: 8.5pt;
            color: #718096;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .generator-code span {
            background: #edf2f7;
            padding: 2px 8px;
            border-radius: 4px;
        }

        .generator-status {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 8pt;
            font-weight: 600;
            margin-top: 6px;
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

        /* تفاصيل المولد */
        .generator-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .detail-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px;
            transition: all 0.2s ease;
        }

        .detail-item:hover {
            background: #edf2f7;
            border-color: #cbd5e0;
            transform: translateY(-1px);
        }

        .detail-label {
            font-size: 8.5pt;
            color: #718096;
            margin-bottom: 4px;
            font-weight: 500;
        }

        .detail-value {
            font-size: 10pt;
            font-weight: 600;
            color: #2d3748;
        }

        .detail-value.highlight {
            color: #2c5282;
            font-weight: 700;
        }

        /* التذييل */
        .report-footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 3px solid #2c5282;
            text-align: center;
            color: #4a5568;
            font-size: 9pt;
        }

        .footer-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #cbd5e0;
        }

        .footer-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .footer-label {
            font-size: 8pt;
            color: #a0aec0;
        }

        .footer-value {
            font-size: 10pt;
            font-weight: 600;
            color: #4a5568;
        }

        .page-number {
            font-size: 9pt;
            color: #718096;
            margin-top: 5px;
        }

        /* ألوان مخصصة للإحصائيات */
        .stat-total { background: linear-gradient(135deg, #ebf8ff, #bee3f8); border-color: #90cdf4; }
        .stat-active { background: linear-gradient(135deg, #f0fff4, #c6f6d5); border-color: #9ae6b4; }
        .stat-maintenance { background: linear-gradient(135deg, #fffaf0, #feebc8); border-color: #fbd38d; }
        .stat-tank { background: linear-gradient(135deg, #ebf8ff, #bee3f8); border-color: #90cdf4; }
        
        .icon-total { background: #4299e1; color: white; }
        .icon-active { background: #48bb78; color: white; }
        .icon-maintenance { background: #ed8936; color: white; }
        .icon-tank { background: #4299e1; color: white; }

        /* تحسينات للطباعة */
        @page {
            size: A4;
            margin: 20mm;
        }

        @page :first {
            margin-top: 10mm;
        }

        /* تجنب كسر الصفحات داخل العناصر المهمة */
        .table-section,
        .generator-card,
        .stats-grid {
            page-break-inside: avoid;
        }

        h1, h2, h3 {
            page-break-after: avoid;
        }

        /* خطوط خاصة */
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap');
    }
</style>

<script>
    function printReport() {
    // إنشاء محتوى الطباعة المحسن
    let printContent = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>تقرير المولدات الكهربائية - نظام إدارة المولدات</title>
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
                    font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    font-size: 11pt;
                    line-height: 1.4;
                    color: #333;
                    padding: 5mm;
                    background: white;
                }
                
                /* ترويسة التقرير */
                .report-header {
                    border-bottom: 3px solid #2c5282;
                    padding: 15px 0;
                    margin-bottom: 20px;
                    text-align: center;
                    background: linear-gradient(to right, #f8fafc, #e6f0ff);
                    position: relative;
                    border-radius: 8px;
                    overflow: hidden;
                }
                
                .report-header::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    right: 0;
                    width: 100%;
                    height: 4px;
                    background: linear-gradient(to right, #4299e1, #2c5282);
                }
                
                .company-logo {
                    position: absolute;
                    left: 20px;
                    top: 50%;
                    transform: translateY(-50%);
                    width: 80px;
                    height: 80px;
                    border: 2px solid #2c5282;
                    border-radius: 50%;
                    background: white;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 28px;
                    color: #2c5282;
                    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                    z-index: 2;
                }
                
                .report-header h1 {
                    color: #1a365d;
                    font-size: 22pt;
                    font-weight: 800;
                    margin-bottom: 8px;
                    padding: 0 100px;
                }
                
                .report-header .subtitle {
                    color: #4a5568;
                    font-size: 11pt;
                    font-weight: 500;
                    padding: 0 100px;
                }
                
                /* معلومات التقرير */
                .report-info {
                    background: #f7fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 8px;
                    padding: 12px;
                    margin-bottom: 20px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                }
                
                .report-info-item {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    padding: 0 10px;
                }
                
                .report-info-label {
                    font-size: 9pt;
                    color: #718096;
                    margin-bottom: 4px;
                }
                
                .report-info-value {
                    font-size: 11pt;
                    font-weight: 700;
                    color: #2d3748;
                }
                
                /* الإحصائيات */
                .stats-section {
                    margin: 25px 0;
                }
                
                .stats-title {
                    font-size: 14pt;
                    font-weight: 700;
                    color: #2c5282;
                    border-bottom: 2px solid #e2e8f0;
                    padding-bottom: 8px;
                    margin-bottom: 15px;
                    display: flex;
                    align-items: center;
                    padding-right: 10px;
                }
                
                .stats-title::before {
                    content: '📊';
                    margin-left: 10px;
                    font-size: 16pt;
                }
                
                .stats-grid {
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 15px;
                    margin-bottom: 20px;
                }
                
                .stat-card {
                    border: 1px solid #e2e8f0;
                    border-radius: 10px;
                    padding: 15px;
                    text-align: center;
                    background: white;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                }
                
                .stat-icon {
                    font-size: 24px;
                    margin-bottom: 10px;
                    display: inline-block;
                    width: 50px;
                    height: 50px;
                    line-height: 50px;
                    border-radius: 50%;
                }
                
                .stat-number {
                    font-size: 20pt;
                    font-weight: 800;
                    color: #2d3748;
                    margin-bottom: 5px;
                }
                
                .stat-label {
                    font-size: 10pt;
                    color: #718096;
                    font-weight: 500;
                }
                
                /* ألوان الإحصائيات */
                .stat-total { background: linear-gradient(135deg, #ebf8ff, #bee3f8); border-color: #90cdf4; }
                .stat-active { background: linear-gradient(135deg, #f0fff4, #c6f6d5); border-color: #9ae6b4; }
                .stat-maintenance { background: linear-gradient(135deg, #fffaf0, #feebc8); border-color: #fbd38d; }
                .stat-tank { background: linear-gradient(135deg, #ebf8ff, #bee3f8); border-color: #90cdf4; }
                
                .icon-total { background: #4299e1; color: white; }
                .icon-active { background: #48bb78; color: white; }
                .icon-maintenance { background: #ed8936; color: white; }
                .icon-tank { background: #4299e1; color: white; }
                
                /* الجدول */
                .table-section {
                    margin: 25px 0;
                    page-break-inside: avoid;
                }
                
                .table-title {
                    font-size: 14pt;
                    font-weight: 700;
                    color: #2c5282;
                    margin-bottom: 15px;
                    padding-right: 10px;
                }
                
                .table-title::before {
                    content: '📋';
                    margin-left: 10px;
                }
                
                .data-table {
                    width: 100%;
                    border-collapse: separate;
                    border-spacing: 0;
                    border: 1px solid #e2e8f0;
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                }
                
                .data-table thead {
                    background: linear-gradient(to right, #2c5282, #4299e1);
                }
                
                .data-table th {
                    color: white;
                    font-weight: 600;
                    font-size: 10.5pt;
                    padding: 12px 8px;
                    text-align: center;
                    border-right: 1px solid rgba(255,255,255,0.1);
                }
                
                .data-table th:last-child {
                    border-right: none;
                }
                
                .data-table tbody tr {
                    border-bottom: 1px solid #e2e8f0;
                }
                
                .data-table tbody tr:nth-child(even) {
                    background-color: #f8fafc;
                }
                
                .data-table td {
                    padding: 10px 8px;
                    font-size: 10pt;
                    text-align: center;
                    border-right: 1px solid #e2e8f0;
                }
                
                .data-table td:last-child {
                    border-right: none;
                }
                
                .total-row {
                    background: linear-gradient(to right, #e6fffa, #b2f5ea) !important;
                    font-weight: 700;
                }
                
                .total-row td {
                    color: #234e52;
                    border-top: 2px solid #38b2ac;
                    border-bottom: 2px solid #38b2ac;
                }
                
                /* بطاقات المولدات - تصميم جديد */
                .generators-section {
                    margin: 25px 0;
                }
                
                .generators-title {
                    font-size: 14pt;
                    font-weight: 700;
                    color: #2c5282;
                    margin-bottom: 15px;
                    padding-right: 10px;
                }
                
                .generators-title::before {
                    content: '⚡';
                    margin-left: 10px;
                }
                
                .generators-grid {
                    display: grid;
                    grid-template-columns: repeat(2, 1fr);
                    gap: 20px;
                    margin: 20px 0;
                    page-break-inside: avoid;
                }
                
                .generator-card {
                    border: 1px solid #e2e8f0;
                    border-radius: 12px;
                    background: white;
                    box-shadow: 0 3px 6px rgba(0,0,0,0.08);
                    page-break-inside: avoid;
                    position: relative;
                    overflow: hidden;
                    display: flex;
                    flex-direction: column;
                }
                
                .generator-card::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    right: 0;
                    width: 4px;
                    height: 100%;
                    background: linear-gradient(to bottom, #4299e1, #2c5282);
                }
                
                /* صورة المولد - تأخذ عرض الكارد بالكامل */
                .generator-image-full {
                    width: 100%;
                    height: 140px;
                    border-bottom: 1px solid #e2e8f0;
                    overflow: hidden;
                    position: relative;
                    background: linear-gradient(135deg, #edf2f7, #e2e8f0);
                }
                
                .generator-image-full img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    display: block;
                }
                
                .generator-image-full .no-image {
                    width: 100%;
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    background: linear-gradient(135deg, #edf2f7, #e2e8f0);
                    color: #a0aec0;
                }
                
                .generator-image-full .no-image .icon {
                    font-size: 48px;
                    margin-bottom: 10px;
                    color: #90cdf4;
                }
                
                .generator-image-full .no-image .text {
                    font-size: 10pt;
                    color: #718096;
                }
                
                /* شارة الحالة على الصورة */
                .status-badge {
                    position: absolute;
                    top: 10px;
                    left: 10px;
                    padding: 4px 12px;
                    border-radius: 20px;
                    font-size: 9pt;
                    font-weight: 600;
                    z-index: 2;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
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
                
                /* معلومات المولد أسفل الصورة */
                .generator-content {
                    padding: 8px;
                    flex: 1;
                    display: flex;
                    flex-direction: column;
                }
                
                .generator-header {
                    margin-bottom: 8px;
                    padding-bottom: 8px;
                    border-bottom: 1px solid #e2e8f0;
                }
                
                .generator-name {
                    font-size: 14pt;
                    font-weight: 700;
                    color: #2d3748;
                    margin-bottom: 5px;
                    line-height: 1.2;
                }
                
                .generator-code {
                    font-size: 10pt;
                    color: #718096;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    flex-wrap: wrap;
                }
                
                .generator-code span {
                    background: #edf2f7;
                    padding: 3px 10px;
                    border-radius: 4px;
                    border: 1px solid #e2e8f0;
                    font-size: 9pt;
                }
                
                .generator-project {
                    display: inline-block;
                    background: #bee3f8;
                    color: #2c5282;
                    padding: 3px 10px;
                    border-radius: 4px;
                    margin-top: 8px;
                    font-size: 9pt;
                    font-weight: 600;
                }
                
                /* تفاصيل المولد */
                .generator-details {
                    display: grid;
                    grid-template-columns: repeat(2, 1fr);
                    gap: 10px;
                    margin-top: 10px;
                }
                
                .detail-item {
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 6px;
                    padding: 8px;
                    display: flex;
                    flex-direction: column;
                    min-height: 50px;
                }
                
                .detail-label {
                    font-size: 8.5pt;
                    color: #718096;
                    margin-bottom: 4px;
                    font-weight: 500;
                }
                
                .detail-value {
                    font-size: 10pt;
                    font-weight: 600;
                    color: #2d3748;
                    line-height: 1.3;
                }
                
                .detail-value.highlight {
                    color: #2c5282;
                    font-weight: 700;
                }
                
                .condition-badge {
                    display: inline-block;
                    padding: 2px 8px;
                    border-radius: 4px;
                    font-size: 9pt;
                    font-weight: 600;
                }
                
                .condition-good {
                    background: #c6f6d5;
                    color: #22543d;
                    border: 1px solid #9ae6b4;
                }
                
                .condition-acceptable {
                    background: #fed7d7;
                    color: #742a2a;
                    border: 1px solid #fc8181;
                }
                
                .condition-fair {
                    background: #feebc8;
                    color: #744210;
                    border: 1px solid #fbd38d;
                }
                
                /* التذييل */
                .report-footer {
                    margin-top: 30px;
                    padding-top: 15px;
                    border-top: 3px solid #2c5282;
                    text-align: center;
                    color: #4a5568;
                    font-size: 9pt;
                }
                
                .footer-info {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-top: 10px;
                    padding-top: 10px;
                    border-top: 1px dashed #cbd5e0;
                }
                
                .footer-item {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                }
                
                .footer-label {
                    font-size: 8pt;
                    color: #a0aec0;
                }
                
                .footer-value {
                    font-size: 10pt;
                    font-weight: 600;
                    color: #4a5568;
                }
                
                .page-number {
                    font-size: 9pt;
                    color: #718096;
                    margin-top: 5px;
                }
                
                /* تحسينات الطباعة */
                @page {
                    size: A4;
                    margin: 15mm;
                }
                
                @page :first {
                    margin-top: 10mm;
                }
                
                .table-section,
                .generator-card,
                .stats-grid {
                    page-break-inside: avoid;
                }
                
                .generator-card {
                    break-inside: avoid;
                }
                
                /* تحسين التصميم للطباعة */
                .print-only {
                    display: block !important;
                }
                
                .no-print {
                    display: none !important;
                }
            </style>
        </head>
        <body>
            <!-- الترويسة -->
            <div class="report-header">
                <div class="company-logo">⚡</div>
                <h1>تقرير المولدات الكهربائية</h1>
                <div class="subtitle">نظام إدارة المولدات الكهربائية - تقرير شامل</div>
            </div>
            
            <!-- معلومات التقرير -->
            <div class="report-info">
                <div class="report-info-item">
                    <span class="report-info-label">تاريخ التقرير</span>
                    <span class="report-info-value">${new Date().toLocaleDateString('ar-EG')}</span>
                </div>
                <div class="report-info-item">
                    <span class="report-info-label">عدد المولدات</span>
                    <span class="report-info-value">{{ $totalGenerators }}</span>
                </div>
                <div class="report-info-item">
                    <span class="report-info-label">إجمالي السعة</span>
                    <span class="report-info-value">{{ number_format($generators->sum('power_kw'), 0) }} ك.و</span>
                </div>
                <div class="report-info-item">
                    <span class="report-info-label">سعة الخزانات</span>
                    <span class="report-info-value">{{ number_format($totalTankCapacity, 0) }} لتر</span>
                </div>
            </div>
            
            <!-- الإحصائيات -->
            <div class="stats-section">
                <div class="stats-title">الإحصائيات العامة</div>
                <div class="stats-grid">
                    <div class="stat-card stat-total">
                        <div class="stat-icon icon-total">📋</div>
                        <div class="stat-number">{{ $totalGenerators }}</div>
                        <div class="stat-label">إجمالي المولدات</div>
                    </div>
                    <div class="stat-card stat-active">
                        <div class="stat-icon icon-active">✅</div>
                        <div class="stat-number">{{ $activeGenerators }}</div>
                        <div class="stat-label">نشطة</div>
                    </div>
                    <div class="stat-card stat-maintenance">
                        <div class="stat-icon icon-maintenance">🔧</div>
                        <div class="stat-number">{{ $maintenanceGenerators }}</div>
                        <div class="stat-label">تحت الصيانة</div>
                    </div>
                    <div class="stat-card stat-tank">
                        <div class="stat-icon icon-tank">⛽</div>
                        <div class="stat-number">{{ $hasTankCount }}</div>
                        <div class="stat-label">بخزان وقود</div>
                    </div>
                </div>
            </div>
            
            <!-- جدول الإحصائيات حسب المشروع -->
            <div class="table-section">
                <div class="table-title">الإحصائيات حسب المشروع</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>المشروع</th>
                            <th>عدد المولدات</th>
                            <th>نشطة</th>
                            <th>تحت الصيانة</th>
                            <th>بخزان</th>
                            <th>سعة الخزانات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projectsWithGenerators as $project)
                            @php
                                $projectGenerators = $generators->where('project_id', $project->id);
                                $projectActive = $projectGenerators->where('status', 'نشط')->count();
                                $projectMaintenance = $projectGenerators->where('status', 'تحت الصيانة')->count();
                                $projectHasTank = $projectGenerators->where('has_tank', true)->count();
                                $projectTankCapacity = $projectGenerators->sum('tank_capacity');
                                $totalProject = $projectGenerators->count();
                            @endphp
                            <tr>
                                <td><strong>{{ $project->name }}</strong></td>
                                <td>{{ $totalProject }}</td>
                                <td>
                                    <span style="background:#c6f6d5; color:#22543d; padding:2px 8px; border-radius:4px; font-size:9pt;">
                                        {{ $projectActive }}
                                    </span>
                                </td>
                                <td>
                                    <span style="background:#fed7d7; color:#742a2a; padding:2px 8px; border-radius:4px; font-size:9pt;">
                                        {{ $projectMaintenance }}
                                    </span>
                                </td>
                                <td>
                                    <span style="background:#bee3f8; color:#2c5282; padding:2px 8px; border-radius:4px; font-size:9pt;">
                                        {{ $projectHasTank }}
                                    </span>
                                </td>
                                <td class="highlight">{{ number_format($projectTankCapacity, 0) }} لتر</td>
                            </tr>
                        @endforeach
                        <tr class="total-row">
                            <td><strong>الإجماليات</strong></td>
                            <td><strong>{{ $totalGenerators }}</strong></td>
                            <td><strong>{{ $activeGenerators }}</strong></td>
                            <td><strong>{{ $maintenanceGenerators }}</strong></td>
                            <td><strong>{{ $hasTankCount }}</strong></td>
                            <td><strong>{{ number_format($totalTankCapacity, 0) }} لتر</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- بطاقات المولدات - تصميم جديد -->
            <div class="generators-section">
                <div class="generators-title">تفاصيل المولدات</div>
                <div class="generators-grid">
                    @foreach($generators as $generator)
                    <div class="generator-card">
                        <!-- الصورة تأخذ عرض الكارد بالكامل -->
                        <div class="generator-image-full">
                            @if($generator->primaryImage)
                                <img src="{{ asset('public/storage/' . $generator->primaryImage->image_path) }}" 
                                     alt="{{ $generator->name }}"
                                     onerror="this.style.display='none'; this.parentElement.querySelector('.no-image').style.display='flex';">
                                <div class="status-badge {{ $generator->status == 'نشط' ? 'status-active' : 'status-maintenance' }}">
                                    {{ $generator->status }}
                                </div>
                            @else
                                <div class="no-image">
                                    <div class="icon">⚡</div>
                                    <div class="text">لا توجد صورة</div>
                                    <div class="status-badge {{ $generator->status == 'نشط' ? 'status-active' : 'status-maintenance' }}">
                                        {{ $generator->status }}
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <!-- البيانات أسفل الصورة -->
                        <div class="generator-content">
                            <div class="generator-header">
                                <div class="generator-name">{{ $generator->name }}</div>
                                <div class="generator-code">
                                    <span>الكود: {{ $generator->code }}</span>
                                </div>
                                <div class="generator-project">{{ $generator->project->name }}</div>
                            </div>
                            
                            <div class="generator-details">
                                <div class="detail-item">
                                    <div class="detail-label">القدرة</div>
                                    <div class="detail-value highlight">{{ number_format($generator->power_kw, 1) }} كيلو واط</div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">نوع الوقود</div>
                                    <div class="detail-value">{{ $generator->fuel_type }}</div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">الخزان</div>
                                    <div class="detail-value">
                                        @if($generator->has_tank)
                                            {{ number_format($generator->tank_capacity, 0) }} لتر
                                        @else
                                            لا يوجد
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">بلد الصنع</div>
                                    <div class="detail-value">{{ $generator->manufacturer_country ?: 'غير محدد' }}</div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">الحالة الفنية</div>
                                    <div class="detail-value">
                                        <span class="condition-badge condition-{{ $generator->condition == 'جيد' ? 'good' : ($generator->condition == 'مقبول' ? 'acceptable' : 'fair') }}">
                                            {{ $generator->condition }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">الموقع</div>
                                    <div class="detail-value">{{ $generator->location ?: 'غير محدد' }}</div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">رقم التسلسلي</div>
                                    <div class="detail-value">{{ $generator->serial_number ?: 'غير محدد' }}</div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">تاريخ التركيب</div>
                                    <div class="detail-value">{{ $generator->installation_date ? date('Y-m-d', strtotime($generator->installation_date)) : 'غير محدد' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- التذييل -->
            <div class="report-footer">
                <div class="footer-info">
                    <div class="footer-item">
                        <span class="footer-label">إجمالي سعة الخزانات</span>
                        <span class="footer-value">{{ number_format($totalTankCapacity, 0) }} لتر</span>
                    </div>
                    <div class="footer-item">
                        <span class="footer-label">إجمالي القدرة الكهربائية</span>
                        <span class="footer-value">{{ number_format($generators->sum('power_kw'), 0) }} ك.و</span>
                    </div>
                    <div class="footer-item">
                        <span class="footer-label">تاريخ الطباعة</span>
                        <span class="footer-value">${new Date().toLocaleDateString('ar-EG')}</span>
                    </div>
                </div>
                <div class="page-number">الصفحة 1 من 1</div>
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
</script>
@endsection