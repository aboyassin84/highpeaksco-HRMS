@extends('layouts.app')

@section('title', 'تقرير البنزين')

@section('content')

@php
    // تحويل اللوجو إلى Base64 لضمان ظهوره في الطباعة
    $logoPath = public_path('img/logoo.jpg');
    $logoBase64 = '';
    if (file_exists($logoPath)) {
        $imageData = base64_encode(file_get_contents($logoPath));
        $logoBase64 = 'data:image/jpeg;base64,' . $imageData;
    }
@endphp

<style>
    /* تنسيقات الطباعة المحسنة */
    @media print {
        body * {
            visibility: hidden;
        }
        
        #print-section,
        #print-section * {
            visibility: visible;
        }
        
        #print-section {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 20px;
            background: white !important;
            color: black !important;
        }
        
        .no-print {
            display: none !important;
        }
        
        @page {
            size: A4 landscape;
            margin: 1.2cm 1.5cm 1.2cm 1.5cm;
        }
        
        #print-section table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px !important;
        }
        
        #print-section table th {
            background-color: #2c3e50 !important;
            color: white !important;
            padding: 6px 4px !important;
            border: 1px solid #333 !important;
            text-align: center !important;
            font-size: 10px !important;
        }
        
        #print-section table td {
            padding: 4px 4px !important;
            border: 1px solid #999 !important;
            text-align: center !important;
            font-size: 9px !important;
        }
        
        #print-section .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 15px;
        }
        
        #print-section .logo-container {
            flex-shrink: 0;
        }
        
        #print-section .logo-container img {
            max-width: 80px;
            height: auto;
        }
        
        #print-section .header-center {
            text-align: center;
            flex-grow: 1;
        }
        
        #print-section .header-center .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        #print-section .header-center .report-title {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-top: 3px;
        }
        
        #print-section .header-center .report-date {
            font-size: 10px;
            color: #7f8c8d;
            margin-top: 2px;
        }
        
        #print-section .stats-container {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            gap: 10px;
        }
        
        #print-section .stat-box {
            flex: 1;
            text-align: center;
            padding: 8px 4px;
            border-radius: 6px;
            color: white;
        }
        
        #print-section .stat-box .stat-number {
            font-size: 20px;
            font-weight: bold;
        }
        
        #print-section .stat-box .stat-label {
            font-size: 10px;
        }
        
        #print-section .stat-box.purple { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        #print-section .stat-box.pink { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        #print-section .stat-box.blue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        #print-section .stat-box.green { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: #1a3a2a; }
        
        #print-section .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 12px;
            border-top: 2px solid #dee2e6;
            color: #7f8c8d;
            font-size: 9px;
        }
        
        #print-section .filter-summary {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 15px;
            font-size: 10px;
        }
        
        #print-section .filter-summary .filter-item {
            display: inline-block;
            background: #e9ecef;
            padding: 2px 10px;
            border-radius: 4px;
            margin: 2px 4px;
        }

        /* تنسيق التوقيعات في الطباعة */
        #print-section .signatures-container {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding: 20px 10px;
            border-top: 2px solid #2c3e50;
        }
        
        #print-section .signature-box {
            text-align: center;
            flex: 1;
        }
        
        #print-section .signature-line {
            border-bottom: 2px solid #2c3e50;
            width: 80%;
            margin: 0 auto 8px;
            min-height: 40px;
        }
        
        #print-section .signature-line span {
            color: #2c3e50;
            font-size: 12px;
            display: block;
            padding-top: 20px;
        }
        
        #print-section .signature-title {
            font-size: 12px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        #print-section .signature-name {
            font-size: 11px;
            color: #7f8c8d;
        }
    }
    
    .view-details-btn {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border: none;
        color: white;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 12px;
        transition: all 0.3s ease;
    }
    
    .view-details-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        color: white;
    }
    
    .details-card {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        direction: rtl;
    }
    
    .details-card .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        border-bottom: 1px solid #eee;
    }
    
    .details-card .detail-row:last-child {
        border-bottom: none;
    }
    
    .details-card .label {
        font-weight: 600;
        color: #495057;
    }
    
    .details-card .value {
        color: #212529;
    }
</style>

<div class="container-fluid py-3">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('fuel.index') }}" class="btn btn-light btn-sm no-print" title="العودة للرئيسية">
                    <i class="fas fa-arrow-right me-1"></i> 
                </a>
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i> تقرير صرف البنزين</h5>
            </div>
            <button onclick="printReport()" class="btn btn-light btn-sm no-print" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; border-radius: 8px; padding: 8px 16px; transition: all 0.3s ease;">
                <i class="fas fa-print me-1"></i> طباعة التقرير
            </button>
        </div>
        <div class="card-body">
            <!-- نموذج الفلترة -->
            <form method="GET" class="row g-3 mb-4 no-print">
                <div class="col-md-2">
                    <label class="form-label">من تاريخ</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">إلى تاريخ</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">المشروع</label>
                    <select name="project_id" class="form-select" id="projectSelect">
                        <option value="">جميع المشاريع</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">السيارة</label>
                    <select name="vehicle_id" class="form-select" id="vehicleSelect">
                        <option value="">جميع السيارات</option>
                        @foreach($vehicles ?? [] as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->name }} ({{ $vehicle->plate_number }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> عرض
                    </button>
                    @if(request()->hasAny(['from_date', 'to_date', 'project_id', 'vehicle_id']))
                        <a href="{{ route('fuel.petrol.report') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>
                        </a>
                    @endif
                </div>
            </form>

            <!-- إحصائيات سريعة -->
            <div class="alert alert-info no-print">
                <div class="row">
                    <div class="col-md-3">
                        <strong><i class="fas fa-chart-line me-1"></i> إجمالي عدد الطلبات:</strong> {{ $totalRequests }}
                    </div>
                    <div class="col-md-3">
                        <strong><i class="fas fa-gas-pump me-1"></i> إجمالي الكمية المنصرفة:</strong> {{ number_format($totalLiters, 2) }} لتر
                    </div>
                    <div class="col-md-3">
                        <strong><i class="fas fa-car me-1"></i> عدد السيارات:</strong> {{ $requests->unique('vehicle_id')->count() }}
                    </div>
                    <div class="col-md-3">
                        <strong><i class="fas fa-ticket-alt me-1"></i> عدد الإيصالات:</strong> 
                        {{ $requests->sum(function($r) { 
                            if (str_contains($r->request_number, ' - ')) {
                                if ($r->notes && preg_match('/(\d+)\s*إيصالات/', $r->notes, $matches)) {
                                    return (int)$matches[1];
                                }
                                return substr_count($r->request_number, ' - ') + 1;
                            }
                            return 1; 
                        }) }}
                    </div>
                </div>
            </div>

            <!-- ================= قسم الطباعة ================= -->
            <!-- ================= قسم الطباعة ================= -->
<div id="print-section" style="display: none;">
    <!-- رأس الصفحة مع اللوجو -->
    <div class="report-header">
        <div class="logo-container">
            @if($logoBase64)
                <img src="{{ $logoBase64 }}" alt="شعار الشركة">
            @else
                <div style="font-size: 16px; font-weight: bold; color: #2c3e50;">{{ config('app.company_name', 'الشركة') }}</div>
            @endif
        </div>
        <div class="header-center">
            <div class="company-name">{{ config('app.company_name', 'الشركة') }}</div>
            <div class="report-title">تقرير صرف البنزين</div>
            <div class="report-date">
                تاريخ التقرير: {{ now()->format('Y-m-d H:i:s') }}
                @if(request('from_date') || request('to_date'))
                    <br>الفترة: {{ request('from_date') ?: 'بداية السجلات' }} - {{ request('to_date') ?: 'حتى الآن' }}
                @endif
            </div>
        </div>
        <div style="width: 80px;"></div>
    </div>

    <!-- ملخص الفلاتر -->
    @if(request('project_id') || request('vehicle_id') || request('from_date') || request('to_date'))
    <div class="filter-summary">
        <strong>📋 معايير التقرير:</strong>
        @if(request('project_id'))
            @php $selectedProject = \App\Models\Project::find(request('project_id')); @endphp
            <span class="filter-item">🏢 المشروع: {{ $selectedProject->name ?? 'غير محدد' }}</span>
        @endif
        @if(request('vehicle_id'))
            @php $selectedVehicle = \App\Models\Vehicle::find(request('vehicle_id')); @endphp
            <span class="filter-item">🚗 السيارة: {{ $selectedVehicle->name ?? 'غير محدد' }} ({{ $selectedVehicle->plate_number ?? '' }})</span>
        @endif
        @if(request('from_date') || request('to_date'))
            <span class="filter-item">📅 الفترة: {{ request('from_date') ?: 'بداية السجلات' }} - {{ request('to_date') ?: 'حتى الآن' }}</span>
        @endif
    </div>
    @endif

    <!-- الإحصائيات -->
    <div class="stats-container">
        <div class="stat-box purple">
            <div class="stat-number">{{ $totalRequests }}</div>
            <div class="stat-label">إجمالي الطلبات</div>
        </div>
        <div class="stat-box pink">
            <div class="stat-number">{{ number_format($totalLiters, 2) }}</div>
            <div class="stat-label">إجمالي الكمية (لتر)</div>
        </div>
        <div class="stat-box blue">
            <div class="stat-number">{{ $requests->unique('vehicle_id')->count() }}</div>
            <div class="stat-label">عدد السيارات</div>
        </div>
        <div class="stat-box green">
            <div class="stat-number">{{ $requests->sum(function($r) { 
                if (str_contains($r->request_number, ' - ')) {
                    if ($r->notes && preg_match('/(\d+)\s*إيصالات/', $r->notes, $matches)) {
                        return (int)$matches[1];
                    }
                    return substr_count($r->request_number, ' - ') + 1;
                }
                return 1; 
            }) }}</div>
            <div class="stat-label">عدد الإيصالات</div>
        </div>
    </div>

    <!-- جدول البيانات -->
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>تاريخ الصرف</th>
                <th>رقم الإيصال</th>
                <th>السيارة</th>
                <th>رقم اللوحة</th>
                <th>الموظف/المدير</th>
                <th>المشروع</th>
                <th>الكمية (لتر)</th>
                <th>تفاصيل الصرف</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $request)
            @php
                $couponCount = 1;
                if (str_contains($request->request_number, ' - ')) {
                    if ($request->notes && preg_match('/(\d+)\s*إيصالات/', $request->notes, $matches)) {
                        $couponCount = (int)$matches[1];
                    } else {
                        $couponCount = substr_count($request->request_number, ' - ') + 1;
                    }
                }
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $request->request_date->format('Y-m-d') }}</td>
                <td>
                    @if(str_contains($request->request_number, ' - '))
                        <strong style="color: #17a2b8;">{{ $request->request_number }}</strong>
                        <br><small>({{ $couponCount }} بونات)</small>
                    @else
                        <strong>{{ $request->request_number }}</strong>
                    @endif
                </td>
                <td>{{ $request->vehicle->name }}</td>
                <td>{{ $request->vehicle->plate_number }}</td>
                <td>{{ $request->person_name }}</td>
                <td>{{ $request->employee->project->name ?? $request->boardMember->project->name ?? '-' }}</td>
                <td><strong>{{ number_format($request->coupon_value_liters, 2) }}</strong></td>
                <td style="text-align: right; font-size: 8px; line-height: 1.4;">
                    @php
                        $details = [];
                        $details[] = 'الموظف: ' . ($request->employee->name ?? $request->boardMember->name ?? '-');
                        $details[] = 'السيارة: ' . $request->vehicle->name . ' (' . $request->vehicle->plate_number . ')';
                        $details[] = 'التاريخ: ' . $request->request_date->format('Y-m-d');
                        $details[] = 'عدد الإيصالات: ' . $couponCount;
                        
                        if (str_contains($request->request_number, ' - ')) {
                            $parts = explode(' - ', $request->request_number);
                            if (count($parts) == 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
                                $start = (int)$parts[0];
                                $end = (int)$parts[1];
                                $serials = [];
                                for ($i = $start; $i <= $end; $i++) {
                                    $serials[] = $i;
                                }
                                $details[] = 'الأرقام التسلسلية: ' . implode('، ', $serials);
                            } else {
                                $details[] = 'الأرقام التسلسلية: ' . $request->request_number;
                            }
                        } else {
                            $details[] = 'الرقم التسلسلي: ' . $request->request_number;
                        }
                        
                        if ($request->notes) {
                            $details[] = 'ملاحظات: ' . $request->notes;
                        }
                        $details[] = 'تم الإدخال بواسطة: ' . ($request->creator->name ?? 'غير معروف');
                        $details[] = 'وقت الإدخال: ' . ($request->created_at ? $request->created_at->format('Y-m-d H:i:s') : '-');
                    @endphp
                    {{ implode(' | ', $details) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- ========== التوقيعات ========== -->
    <div class="signatures-container">
        <!-- التوقيع الأول: المستلم (الموظف/المدير) -->
        <div class="signature-box">
            <div class="signature-line">
                <span>..............................</span>
            </div>
            <div class="signature-title">توقيع المستلم</div>
            <div class="signature-name">
                @php
                    // الحصول على اسم الموظف/المدير من أول طلب في التقرير
                    $firstRequest = $requests->first();
                    $personName = $firstRequest ? $firstRequest->person_name : '........................';
                @endphp
                {{ $personName }}
            </div>
        </div>

        <!-- التوقيع الثاني: مسؤول الحركة -->
        <div class="signature-box">
            <div class="signature-line">
                <span>..............................</span>
            </div>
            <div class="signature-title">توقيع مسؤول الحركة</div>
            <div class="signature-name">........................</div>
        </div>

        <!-- التوقيع الثالث: مدير الشؤون الإدارية -->
        <div class="signature-box">
            <div class="signature-line">
                <span>..............................</span>
            </div>
            <div class="signature-title">توقيع مدير الشؤون الإدارية</div>
            <div class="signature-name">........................</div>
        </div>
    </div>
    <!-- ========== نهاية التوقيعات ========== -->

    <!-- تذييل الصفحة -->
    <div class="footer">
        تم إنشاء هذا التقرير بواسطة نظام إدارة السيارات بمنظومة الشؤون الادارية - {{ config('app.company_name', 'الشركة') }}
        <br>تاريخ الطباعة: {{ now()->format('Y-m-d H:i:s') }}
    </div>
</div>
<!-- ================= نهاية قسم الطباعة ================= -->
            <!-- ================= نهاية قسم الطباعة ================= -->

            <!-- الجدول المعتاد للعرض -->
            <div class="table-responsive no-print">
                <table class="table table-bordered table-hover DataTable" id="reportTable">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th class="text-center">#</th>
                            <th class="text-center">تاريخ الصرف</th>
                            <th class="text-center">الرقم التسلسلي</th>
                            <th class="text-center">السيارة</th>
                            <th class="text-center">رقم اللوحة</th>
                            <th class="text-center">الموظف/المدير</th>
                            <th class="text-center">المشروع</th>
                            <th class="text-center">الكمية (لتر)</th>
                            <th class="text-center">تفاصيل الصرف</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                        @php
                            // استخراج عدد الإيصالات من الملاحظات
                            $couponCount = 1;
                            if (str_contains($request->request_number, ' - ')) {
                                if ($request->notes && preg_match('/(\d+)\s*إيصالات/', $request->notes, $matches)) {
                                    $couponCount = (int)$matches[1];
                                } else {
                                    $couponCount = substr_count($request->request_number, ' - ') + 1;
                                }
                            }
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ $request->request_date->format('Y-m-d') }}</td>
                            <td class="text-center">
                                @if(str_contains($request->request_number, ' - '))
                                    <span class="badge bg-info">
                                        <i class="fas fa-layer-group me-1"></i>
                                        {{ $request->request_number }}
                                    </span>
                                    <br>
                                    <small class="text-muted">{{ $couponCount }} بونات</small>
                                @else
                                    <span class="badge bg-secondary">{{ $request->request_number }}</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $request->vehicle->name }}</td>
                            <td class="text-center"><strong>{{ $request->vehicle->plate_number }}</strong></td>
                            <td class="text-center">{{ $request->person_name }}</td>
                            <td class="text-center">{{ $request->employee->project->name ?? $request->boardMember->project->name ?? '-' }}</td>
                            <td class="text-center">{{ number_format($request->coupon_value_liters, 2) }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm view-details-btn" onclick="openDetailsModal({{ $request->id }})">
                                    <i class="fas fa-info-circle me-1"></i> عرض التفاصيل
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                <i class="fas fa-info-circle me-1"></i> لا توجد بيانات للفترة المحددة
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- مودالات عرض التفاصيل -->
@foreach($requests as $request)
@php
    // استخراج عدد الإيصالات من الملاحظات
    $couponCount = 1;
    if (str_contains($request->request_number, ' - ')) {
        if ($request->notes && preg_match('/(\d+)\s*إيصالات/', $request->notes, $matches)) {
            $couponCount = (int)$matches[1];
        } else {
            $couponCount = substr_count($request->request_number, ' - ') + 1;
        }
    }
@endphp
<div class="modal fade" id="detailsModal{{ $request->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h6 class="modal-title"><i class="fas fa-file-invoice me-2"></i> تفاصيل صرف البنزين</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="details-card" id="detailsCard{{ $request->id }}">
                    <div class="detail-row">
                        <span class="label">رقم الطلب:</span>
                        <span class="value">{{ $request->id }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">الرقم التسلسلي:</span>
                        <span class="value">
                            @if(str_contains($request->request_number, ' - '))
                                <span class="badge bg-info">{{ $request->request_number }}</span>
                                <small class="text-muted"> ({{ $couponCount }} بونات)</small>
                                <br>
                                @php
                                    $parts = explode(' - ', $request->request_number);
                                    if (count($parts) == 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
                                        $start = (int)$parts[0];
                                        $end = (int)$parts[1];
                                        $serials = [];
                                        for ($i = $start; $i <= $end; $i++) {
                                            $serials[] = $i;
                                        }
                                        echo '<small style="color: #17a2b8;">الأرقام: ' . implode('، ', $serials) . '</small>';
                                    }
                                @endphp
                            @else
                                <span class="badge bg-secondary">{{ $request->request_number }}</span>
                            @endif
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="label">تاريخ الصرف:</span>
                        <span class="value">{{ $request->request_date->format('Y-m-d') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">السيارة:</span>
                        <span class="value">{{ $request->vehicle->name }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">رقم اللوحة:</span>
                        <span class="value">{{ $request->vehicle->plate_number }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">الموظف/المدير:</span>
                        <span class="value">{{ $request->person_name }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">المشروع:</span>
                        <span class="value">{{ $request->employee->project->name ?? $request->boardMember->project->name ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">الكمية المنصرفة:</span>
                        <span class="value"><strong>{{ number_format($request->coupon_value_liters, 2) }} لتر</strong></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">عدد الإيصالات:</span>
                        <span class="value">{{ $couponCount }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">قيمة الإيصال الواحد:</span>
                        <span class="value">33 لتر</span>
                    </div>
                    @if($request->notes)
                    <div class="detail-row">
                        <span class="label">ملاحظات:</span>
                        <span class="value">{{ $request->notes }}</span>
                    </div>
                    @endif
                    <div class="detail-row">
                        <span class="label">تم الإدخال بواسطة:</span>
                        <span class="value">{{ $request->creator->name ?? 'غير معروف' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">تاريخ الإدخال:</span>
                        <span class="value">{{ $request->created_at ? $request->created_at->format('Y-m-d H:i:s') : '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">آخر تحديث:</span>
                        <span class="value">{{ $request->updated_at ? $request->updated_at->format('Y-m-d H:i:s') : '-' }}</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" onclick="printDetailsCard({{ $request->id }})">
                    <i class="fas fa-print me-1"></i> طباعة التفاصيل
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
// دالة تحديث قائمة السيارات عند تغيير المشروع
document.addEventListener('DOMContentLoaded', function() {
    const projectSelect = document.getElementById('projectSelect');
    const vehicleSelect = document.getElementById('vehicleSelect');
    
    if (projectSelect && vehicleSelect) {
        let originalVehicles = @json($allVehicles ?? []);
        
        projectSelect.addEventListener('change', function() {
            const projectId = this.value;
            
            if (projectId) {
                fetch('/api/project-vehicles-petrol?project_id=' + projectId)
                    .then(function(response) { return response.json(); })
                    .then(function(data) {
                        vehicleSelect.innerHTML = '<option value="">جميع السيارات</option>';
                        data.forEach(function(vehicle) {
                            vehicleSelect.innerHTML += '<option value="' + vehicle.id + '">' + vehicle.name + ' (' + vehicle.plate_number + ')</option>';
                        });
                    })
                    .catch(function(error) { console.error('Error:', error); });
            } else {
                vehicleSelect.innerHTML = '<option value="">جميع السيارات</option>';
                if (originalVehicles && originalVehicles.length) {
                    originalVehicles.forEach(function(vehicle) {
                        vehicleSelect.innerHTML += '<option value="' + vehicle.id + '">' + vehicle.name + ' (' + vehicle.plate_number + ')</option>';
                    });
                }
            }
        });
    }
});

// دالة فتح مودال التفاصيل
function openDetailsModal(requestId) {
    var modal = document.getElementById('detailsModal' + requestId);
    if (modal) {
        var bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    }
}

// دالة طباعة التقرير الكامل
function printReport() {
    if ({{ $requests->count() }} === 0) {
        alert('لا توجد بيانات للطباعة');
        return;
    }
    
    var printFrame = document.createElement('iframe');
    printFrame.name = 'printFrame';
    printFrame.style.position = 'absolute';
    printFrame.style.right = '-9999px';
    printFrame.style.top = '-9999px';
    document.body.appendChild(printFrame);
    
    var printDocument = printFrame.contentWindow.document;
    var printContent = document.getElementById('print-section').innerHTML;
    
    var fullPrintHTML = `
    <!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <title>تقرير صرف البنزين - {{ config('app.company_name', 'الشركة') }}</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, 'Cairo', sans-serif; line-height: 1.5; background: white; padding: 0; margin: 0; }
            .print-wrapper { padding: 20px 25px; max-width: 100%; }
            
            @media print {
                body { padding: 0; margin: 0; }
                .print-wrapper { padding: 0.8cm 1.2cm 0.8cm 1.2cm; }
                @page { size: A4 landscape; margin: 0.8cm 1cm 0.8cm 1cm; }
            }
            
            .report-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
                border-bottom: 3px solid #2c3e50;
                padding-bottom: 12px;
            }
            .logo-container { flex-shrink: 0; }
            .logo-container img { max-width: 70px; height: auto; }
            .header-center { text-align: center; flex-grow: 1; }
            .header-center .company-name { font-size: 18px; font-weight: bold; color: #2c3e50; }
            .header-center .report-title { font-size: 15px; font-weight: 600; color: #2c3e50; margin-top: 2px; }
            .header-center .report-date { font-size: 10px; color: #7f8c8d; margin-top: 2px; }
            
            .filter-summary {
                background: #f8f9fa;
                border: 1px solid #dee2e6;
                border-radius: 6px;
                padding: 6px 12px;
                margin-bottom: 12px;
                font-size: 10px;
            }
            .filter-summary .filter-item {
                display: inline-block;
                background: #e9ecef;
                padding: 2px 10px;
                border-radius: 4px;
                margin: 2px 4px;
            }
            
            .stats-container {
                display: flex;
                justify-content: space-around;
                margin-bottom: 15px;
                gap: 8px;
            }
            .stat-box {
                flex: 1;
                text-align: center;
                padding: 6px 4px;
                border-radius: 6px;
                color: white;
            }
            .stat-box .stat-number { font-size: 18px; font-weight: bold; }
            .stat-box .stat-label { font-size: 9px; }
            .stat-box.purple { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
            .stat-box.pink { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
            .stat-box.blue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
            .stat-box.green { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: #1a3a2a; }
            
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9px;
            }
            table th {
                background-color: #2c3e50 !important;
                color: white !important;
                padding: 5px 3px !important;
                border: 1px solid #333 !important;
                text-align: center !important;
            }
            table td {
                padding: 4px 3px !important;
                border: 1px solid #999 !important;
                text-align: center !important;
            }
            
            .signatures-container {
                display: flex;
                justify-content: space-between;
                margin-top: 30px;
                padding: 20px 10px;
                border-top: 2px solid #2c3e50;
            }
            .signature-box {
                text-align: center;
                flex: 1;
            }
            .signature-line {
                border-bottom: 2px solid #2c3e50;
                width: 80%;
                margin: 0 auto 8px;
                min-height: 40px;
            }
            .signature-line span {
                color: #2c3e50;
                font-size: 12px;
                display: block;
                padding-top: 20px;
            }
            .signature-title {
                font-size: 12px;
                font-weight: bold;
                color: #2c3e50;
            }
            .signature-name {
                font-size: 11px;
                color: #7f8c8d;
            }
            
            .footer {
                text-align: center;
                margin-top: 20px;
                padding-top: 10px;
                border-top: 2px solid #dee2e6;
                color: #7f8c8d;
                font-size: 8px;
            }
        </style>
    </head>
    <body>
        <div class="print-wrapper">
            ` + printContent + `
        </div>
    </body>
    </html>
    `;
    
    printDocument.open();
    printDocument.write(fullPrintHTML);
    printDocument.close();
    
    setTimeout(function() {
        printFrame.contentWindow.focus();
        printFrame.contentWindow.print();
        setTimeout(function() {
            if (printFrame.parentNode) {
                document.body.removeChild(printFrame);
            }
        }, 1000);
    }, 500);
}

// دالة طباعة تفاصيل صرف واحد
// دالة طباعة تفاصيل صرف واحد
function printDetailsCard(requestId) {
    var detailsCard = document.getElementById('detailsCard' + requestId);
    if (!detailsCard) return;
    
    // الحصول على اسم الموظف/المدير من البطاقة
    var personName = '';
    var rows = detailsCard.querySelectorAll('.detail-row');
    rows.forEach(function(row) {
        var label = row.querySelector('.label');
        if (label && label.textContent.trim() === 'الموظف/المدير:') {
            var value = row.querySelector('.value');
            if (value) {
                personName = value.textContent.trim();
            }
        }
    });
    
    var printFrame = document.createElement('iframe');
    printFrame.name = 'printFrameSingle';
    printFrame.style.position = 'absolute';
    printFrame.style.right = '-9999px';
    printFrame.style.top = '-9999px';
    document.body.appendChild(printFrame);
    
    var printDocument = printFrame.contentWindow.document;
    var cardHTML = detailsCard.outerHTML;
    
    var fullPrintHTML = `
    <!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <title>تفاصيل صرف البنزين</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, 'Cairo', sans-serif;
                background: white;
                padding: 20px;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
            }
            
            .print-wrapper {
                max-width: 650px;
                width: 100%;
                background: white;
                border-radius: 10px;
                box-shadow: 0 0 20px rgba(0,0,0,0.1);
                overflow: hidden;
            }
            
            .header {
                background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
                color: white;
                padding: 20px 25px;
                text-align: center;
            }
            .header .company-name {
                font-size: 20px;
                font-weight: bold;
            }
            .header .sub-title {
                font-size: 14px;
                opacity: 0.9;
                margin-top: 2px;
            }
            
            .body-content {
                padding: 20px 25px;
            }
            
            .detail-row {
                display: flex;
                justify-content: space-between;
                padding: 7px 0;
                border-bottom: 1px solid #eee;
            }
            .detail-row:last-child {
                border-bottom: none;
            }
            .detail-row .label {
                font-weight: 600;
                color: #2c3e50;
                font-size: 13px;
            }
            .detail-row .value {
                color: #212529;
                font-size: 13px;
                text-align: left;
            }
            .detail-row .value .badge-info {
                background: #17a2b8;
                color: white;
                padding: 2px 8px;
                border-radius: 4px;
                font-size: 12px;
            }
            .detail-row .value .badge-secondary {
                background: #6c757d;
                color: white;
                padding: 2px 8px;
                border-radius: 4px;
                font-size: 12px;
            }
            
            .signatures-container {
                display: flex;
                justify-content: space-between;
                padding: 15px 25px;
                border-top: 2px solid #2c3e50;
                margin-top: 15px;
            }
            .signature-box {
                text-align: center;
                flex: 1;
            }
            .signature-line {
                border-bottom: 2px solid #2c3e50;
                width: 80%;
                margin: 0 auto 8px;
                min-height: 35px;
            }
            .signature-line span {
                font-size: 11px;
                display: block;
                padding-top: 15px;
            }
            .signature-title {
                font-size: 11px;
                font-weight: bold;
                color: #2c3e50;
            }
            .signature-name {
                font-size: 10px;
                color: #7f8c8d;
            }
            
            .footer {
                background: #f8f9fa;
                padding: 12px 25px;
                text-align: center;
                border-top: 2px solid #dee2e6;
                color: #7f8c8d;
                font-size: 10px;
            }
            
            @media print {
                body { padding: 0; }
                .print-wrapper { box-shadow: none; border-radius: 0; }
                .header { background: #2c3e50 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                @page { size: A4; margin: 0.5cm; }
            }
        </style>
    </head>
    <body>
        <div class="print-wrapper">
            <div class="header">
                <div class="company-name">{{ config('app.company_name', 'الشركة') }}</div>
                <div class="sub-title">تفاصيل صرف البنزين</div>
            </div>
            <div class="body-content">
                ` + cardHTML + `
            </div>
            
            <!-- ========== التوقيعات ========== -->
            <div class="signatures-container">
                <div class="signature-box">
                    <div class="signature-line">
                        <span>..............................</span>
                    </div>
                    <div class="signature-title">توقيع المستلم</div>
                    <div class="signature-name">` + personName + `</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line">
                        <span>..............................</span>
                    </div>
                    <div class="signature-title">توقيع مسؤول الحركة</div>
                    <div class="signature-name">........................</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line">
                        <span>..............................</span>
                    </div>
                    <div class="signature-title">توقيع مدير الشؤون الإدارية</div>
                    <div class="signature-name">........................</div>
                </div>
            </div>
            <!-- ========== نهاية التوقيعات ========== -->
            
            <div class="footer">
                تم الطباعة بواسطة نظام إدارة السيارات بمنظومة الشؤون الادارية<br>
                ` + new Date().toLocaleString('ar-EG') + `
            </div>
        </div>
    </body>
    </html>
    `;
    
    printDocument.open();
    printDocument.write(fullPrintHTML);
    printDocument.close();
    
    setTimeout(function() {
        printFrame.contentWindow.focus();
        printFrame.contentWindow.print();
        setTimeout(function() {
            if (printFrame.parentNode) {
                document.body.removeChild(printFrame);
            }
        }, 1000);
    }, 500);
}
</script>

@endsection