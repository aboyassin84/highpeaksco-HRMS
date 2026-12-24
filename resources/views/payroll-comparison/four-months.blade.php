@extends('layouts.app')

@section('title', 'مقارنة الرواتب بين شهرين')

@section('content')
@php
    // تعريف أسماء الأشهر بالعربية
    $monthNames = [
        'January' => 'يناير', 'February' => 'فبراير', 'March' => 'مارس',
        'April' => 'أبريل', 'May' => 'مايو', 'June' => 'يونيو',
        'July' => 'يوليو', 'August' => 'أغسطس', 'September' => 'سبتمبر',
        'October' => 'أكتوبر', 'November' => 'نوفمبر', 'December' => 'ديسمبر',
    ];

    // تجهيز بيانات الرسوم البيانية
    $chartLabels = [];
    $usdTotals = [];
    $lydTotals = [];
    
    if (!empty($comparisonData) && is_array($comparisonData)) {
        foreach ($comparisonData as $data) {
            if (isset($data['month'])) {
                try {
                    $mName = \Carbon\Carbon::parse($data['month'])->format('F');
                    $mYear = \Carbon\Carbon::parse($data['month'])->format('Y');
                    $chartLabels[] = ($monthNames[$mName] ?? $mName) . ' ' . $mYear;
                    $usdTotals[] = $data['usd_total'] ?? 0;
                    $lydTotals[] = $data['lyd_total'] ?? 0;
                } catch (\Exception $e) {
                    continue;
                }
            }
        }
    }
@endphp

<div class="container-fluid px-4 print-container">
    
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        <strong>خطأ:</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- HEADER -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white border-0 shadow-sm">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ asset(config('app.company_logo', 'assets/images/logo.png')) }}" 
                                 alt="{{ config('app.company_name', 'شركة القمم العالية القابضة') }}"
                                 style="height: 40px; width: auto;"
                                 onerror="this.style.display='none'">
                            <div>
                                <h6 class="mb-0 fw-bold">{{ config('app.company_name', 'شركة القمم العالية القابضة') }}</h6>
                                <small class="opacity-75" style="font-size: 10px;">{{ config('app.company_name_en', 'High Peaks Holding Company') }}</small>
                            </div>
                        </div>
                        <div class="text-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-chart-bar me-2"></i> مقارنة الرواتب بين شهرين</h5>
                            <small class="opacity-75" style="font-size: 11px;">تحليل ومقارنة تكاليف الرواتب بين شهرين محددين</small>
                        </div>
                        <div>
                            <button onclick="window.print()" class="btn btn-light btn-sm shadow-sm no-print">
                                <i class="fas fa-print me-1"></i> طباعة
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INFORMATION -->
    <div class="row mb-2">
        <div class="col-12">
            <div class="card bg-light border-0 shadow-sm">
                <div class="card-body py-1">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <small class="text-muted" style="font-size: 10px;">المشاريع</small>
                            <div class="fw-bold" style="font-size: 13px;">{{ $projectNames ?? 'جميع المشاريع' }}</div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted" style="font-size: 10px;">الشهر الأول</small>
                            <div class="fw-bold" style="font-size: 13px;">
                                @if(isset($month1))
                                    {{ \Carbon\Carbon::parse($month1)->format('F Y') }}
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted" style="font-size: 10px;">الشهر الثاني</small>
                            <div class="fw-bold" style="font-size: 13px;">
                                @if(isset($month2))
                                    {{ \Carbon\Carbon::parse($month2)->format('F Y') }}
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="card mb-2 shadow-sm no-print">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('payroll.compare.four-months') }}" id="filterForm">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-muted" style="font-size: 11px;">
                            <i class="fas fa-project-diagram me-1"></i> المشاريع
                        </label>
                        <select name="project_ids[]" id="project_ids" class="form-select form-select-sm" multiple placeholder="ابحث واختر المشاريع...">
                            @foreach($projects ?? [] as $project)
                                <option value="{{ $project->id }}" 
                                    {{ in_array($project->id, (array)($selectedProjectIds ?? [])) ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="mt-1 d-flex align-items-center flex-wrap gap-2">
                            <small class="text-muted" style="font-size: 9px;">
                                <i class="fas fa-info-circle me-1"></i> ابدأ بكتابة اسم المشروع للبحث
                            </small>
                            <button type="button" class="btn btn-link btn-sm p-0" style="font-size: 9px;" onclick="selectAllProjects()">
                                <i class="fas fa-check-double me-1"></i> تحديد الكل
                            </button>
                            <button type="button" class="btn btn-link btn-sm p-0" style="font-size: 9px;" onclick="deselectAllProjects()">
                                <i class="fas fa-times me-1"></i> إلغاء الكل
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted" style="font-size: 11px;">
                            <i class="fas fa-calendar-alt me-1"></i> الشهر الأول
                        </label>
                        <input type="month" name="month1" id="month1" class="form-control form-control-sm" 
                               value="{{ $month1 ?? now()->subMonth()->format('Y-m') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted" style="font-size: 11px;">
                            <i class="fas fa-calendar-alt me-1"></i> الشهر الثاني
                        </label>
                        <input type="month" name="month2" id="month2" class="form-control form-control-sm" 
                               value="{{ $month2 ?? now()->format('Y-m') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold small text-muted" style="font-size: 11px;">
                            <i class="fas fa-info-circle me-1"></i> عدد الشهور
                        </label>
                        <div class="d-flex align-items-center gap-2">
                            <div class="form-control form-control-sm bg-light border-0 d-flex align-items-center flex-1" style="min-width: 50px;">
                                <span class="badge bg-primary rounded-pill me-1">{{ is_array($availableMonths) ? count($availableMonths) : 0 }}</span>
                                <span class="text-muted small">شهر</span>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-search"></i>
                            </button>
                            <a href="{{ route('payroll.compare.four-months') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-undo"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12">
                        <span class="text-muted small" style="font-size: 11px;">
                            <i class="fas fa-info-circle me-1"></i>
                            تم اختيار <span id="selectedCount">{{ is_array($selectedProjectIds) ? count($selectedProjectIds) : 0 }}</span> مشروع
                            @if(!empty($availableMonths) && count($availableMonths) == 2)
                                <span class="text-muted" style="font-size: 9px;">
                                    ({{ isset($month1) ? \Carbon\Carbon::parse($month1)->format('M Y') : '' }} 
                                    و 
                                    {{ isset($month2) ? \Carbon\Carbon::parse($month2)->format('M Y') : '' }})
                                </span>
                            @endif
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(!empty($comparisonData) && is_array($comparisonData) && count($comparisonData) > 0)
        
      <!-- ============================================================ -->
<!-- SUMMARY CARDS - بطاقات الملخص                                -->
<!-- ============================================================ -->
@if($summary ?? false)
<div class="row mb-2 g-2">
    <div class="col-md-3 col-sm-6">
        <div class="card bg-success text-white shadow-sm h-100">
            <div class="card-body text-center py-2">
                <i class="fas fa-trophy fa-lg mb-1 opacity-75"></i>
                <h6 class="card-title small mb-0" style="font-size: 10px;">الأقل تكلفة</h6>
                <h5 class="mb-0 fw-bold" style="font-size: 16px;">{{ $summary['best_month'] ?? '—' }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card bg-danger text-white shadow-sm h-100">
            <div class="card-body text-center py-2">
                <i class="fas fa-exclamation-triangle fa-lg mb-1 opacity-75"></i>
                <h6 class="card-title small mb-0" style="font-size: 10px;">الأعلى تكلفة</h6>
                <h5 class="mb-0 fw-bold" style="font-size: 16px;">{{ $summary['worst_month'] ?? '—' }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card bg-info text-white shadow-sm h-100">
            <div class="card-body text-center py-2">
                <i class="fas fa-users fa-lg mb-1 opacity-75"></i>
                <h6 class="card-title small mb-0" style="font-size: 10px;">الفرق في الموظفين</h6>
                @php
                    $firstEmp = $comparisonData[0]['total_employees'] ?? 0;
                    $lastEmp = $comparisonData[1]['total_employees'] ?? 0;
                    $diffEmp = $lastEmp - $firstEmp;
                    $diffEmpPercent = $firstEmp > 0 ? ($diffEmp / $firstEmp) * 100 : 0;
                @endphp
                <h5 class="mb-0 fw-bold" style="font-size: 16px;">
                    <span class="{{ $diffEmp > 0 ? 'text-warning' : ($diffEmp < 0 ? 'text-success' : 'text-white') }}">
                        {{ $diffEmp > 0 ? '+' : '' }}{{ $diffEmp }}
                    </span>
                    <br>
                    <small style="font-size: 10px; opacity: 0.8;">
                        ({{ $diffEmpPercent > 0 ? '+' : '' }}{{ number_format($diffEmpPercent, 1) }}%)
                    </small>
                </h5>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        @php
            $trendClass = ($summary['trend'] ?? '') == 'up_bad' ? 'bg-danger text-white' : 
                          (($summary['trend'] ?? '') == 'down_good' ? 'bg-success text-white' : 'bg-warning text-dark');
            $trendIcon = ($summary['trend'] ?? '') == 'up_bad' ? 'fa-arrow-up' : 
                         (($summary['trend'] ?? '') == 'down_good' ? 'fa-arrow-down' : 'fa-minus');
            $trendText = ($summary['trend'] ?? '') == 'up_bad' ? 'مرتفع' : 
                         (($summary['trend'] ?? '') == 'down_good' ? 'منخفض' : 'مستقر');
        @endphp
        <div class="card {{ $trendClass }} shadow-sm h-100">
            <div class="card-body text-center py-2">
                <i class="fas {{ $trendIcon }} fa-lg mb-1 opacity-75"></i>
                <h6 class="card-title small mb-0" style="font-size: 10px;">اتجاه التكلفة</h6>
                <h5 class="mb-0 fw-bold" style="font-size: 16px;">
                    {{ $trendText }}
                    <br><small class="fw-normal opacity-75" style="font-size: 10px;">({{ $summary['trend_percent'] ?? '0%' }})</small>
                </h5>
            </div>
        </div>
    </div>
</div>

<!-- ===== بطاقات الفروقات التفصيلية ===== -->
@php
    $firstData = $comparisonData[0] ?? null;
    $lastData = $comparisonData[1] ?? null;
    
    if ($firstData && $lastData) {
        // الفروقات في الدولار
        $firstUsd = $firstData['usd_total'] ?? 0;
        $lastUsd = $lastData['usd_total'] ?? 0;
        $diffUsd = $lastUsd - $firstUsd;
        $diffUsdPercent = $firstUsd > 0 ? ($diffUsd / $firstUsd) * 100 : 0;
        
        // الفروقات في الدينار
        $firstLyd = $firstData['lyd_total'] ?? 0;
        $lastLyd = $lastData['lyd_total'] ?? 0;
        $diffLyd = $lastLyd - $firstLyd;
        $diffLydPercent = $firstLyd > 0 ? ($diffLyd / $firstLyd) * 100 : 0;
        
        // الفروقات في الموظفين
        $firstEmp = $firstData['total_employees'] ?? 0;
        $lastEmp = $lastData['total_employees'] ?? 0;
        $diffEmp = $lastEmp - $firstEmp;
        $diffEmpPercent = $firstEmp > 0 ? ($diffEmp / $firstEmp) * 100 : 0;
    }
@endphp

<div class="row mb-2 g-2">
    <div class="col-md-4 col-sm-6">
        <div class="card border-primary shadow-sm h-100">
            <div class="card-body text-center py-2">
                <i class="fas fa-dollar-sign fa-lg mb-1 text-primary"></i>
                <h6 class="card-title small mb-0" style="font-size: 10px; color: #0d47a1;">الفرق في إجمالي الدولار</h6>
                <h5 class="mb-0 fw-bold" style="font-size: 14px;">
                    <span class="{{ $diffUsd > 0 ? 'text-danger' : ($diffUsd < 0 ? 'text-success' : 'text-dark') }}">
                        $ {{ $diffUsd > 0 ? '+' : '' }}{{ number_format($diffUsd, 2) }}
                    </span>
                    <br>
                    <small style="font-size: 10px; color: #666;">
                        ({{ $diffUsdPercent > 0 ? '+' : '' }}{{ number_format($diffUsdPercent, 1) }}%)
                    </small>
                </h5>
                <small style="font-size: 8px; color: #999;">
                    من ${{ number_format($firstUsd, 2) }} إلى ${{ number_format($lastUsd, 2) }}
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="card border-success shadow-sm h-100">
            <div class="card-body text-center py-2">
                <i class="fas fa-money-bill-wave fa-lg mb-1 text-success"></i>
                <h6 class="card-title small mb-0" style="font-size: 10px; color: #1b5e20;">الفرق في إجمالي الدينار</h6>
                <h5 class="mb-0 fw-bold" style="font-size: 14px;">
                    <span class="{{ $diffLyd > 0 ? 'text-danger' : ($diffLyd < 0 ? 'text-success' : 'text-dark') }}">
                        د.ل {{ $diffLyd > 0 ? '+' : '' }}{{ number_format($diffLyd, 2) }}
                    </span>
                    <br>
                    <small style="font-size: 10px; color: #666;">
                        ({{ $diffLydPercent > 0 ? '+' : '' }}{{ number_format($diffLydPercent, 1) }}%)
                    </small>
                </h5>
                <small style="font-size: 8px; color: #999;">
                    من د.ل {{ number_format($firstLyd, 2) }} إلى د.ل {{ number_format($lastLyd, 2) }}
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="card border-info shadow-sm h-100">
            <div class="card-body text-center py-2">
                <i class="fas fa-users fa-lg mb-1 text-info"></i>
                <h6 class="card-title small mb-0" style="font-size: 10px; color: #0d47a1;">الفرق في عدد الموظفين</h6>
                <h5 class="mb-0 fw-bold" style="font-size: 14px;">
                    <span class="{{ $diffEmp > 0 ? 'text-danger' : ($diffEmp < 0 ? 'text-success' : 'text-dark') }}">
                        {{ $diffEmp > 0 ? '+' : '' }}{{ $diffEmp }}
                    </span>
                    <br>
                    <small style="font-size: 10px; color: #666;">
                        ({{ $diffEmpPercent > 0 ? '+' : '' }}{{ number_format($diffEmpPercent, 1) }}%)
                    </small>
                </h5>
                <small style="font-size: 8px; color: #999;">
                    من {{ $firstEmp }} إلى {{ $lastEmp }} موظف
                </small>
            </div>
        </div>
    </div>
</div>
@endif

        <!-- MONTHLY CARDS -->
        <div class="row mb-2 g-2">
            @foreach($comparisonData as $index => $data)
                @php
                    try {
                        $monthName = \Carbon\Carbon::parse($data['month'])->format('F');
                        $monthArabic = $monthNames[$monthName] ?? $monthName;
                        $monthYear = \Carbon\Carbon::parse($data['month'])->format('Y');
                    } catch (\Exception $e) {
                        $monthArabic = 'غير محدد';
                        $monthYear = '';
                    }
                    $isFinalized = $data['is_finalized'] ?? false;
                    $isFullMonth = $data['calculated_for_full_month'] ?? false;
                    $totalDays = $data['total_days'] ?? 30;
                    
                    // تحديد لون البطاقة حسب الترتيب
                    $cardColor = $index == 0 ? '#1a7a3a' : '#b8860b';
                    $headerClass = $index == 0 ? 'bg-success' : 'bg-warning';
                    $badgeClass = $index == 0 ? 'bg-light text-dark' : 'bg-dark text-white';
                @endphp
                <div class="col-lg-6 col-md-6">
                    <div class="card h-100 shadow-sm border-0" style="border-top: 3px solid {{ $cardColor }} !important; background-color: #ffffff !important;">
                        <div class="card-header {{ $headerClass }} text-white py-1" style="background-color: {{ $cardColor }} !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 small fw-bold" style="font-size: 14px; color: #ffffff !important; text-shadow: 0 1px 2px rgba(0,0,0,0.3) !important;">
                                    <i class="fas fa-calendar-check me-1"></i> {{ $monthArabic }} {{ $monthYear }}
                                    @if($index == 0)
                                        <span class="badge bg-light text-dark ms-2" style="font-size: 9px;">الأقدم</span>
                                    @else
                                        <span class="badge bg-light text-dark ms-2" style="font-size: 9px;">الأحدث</span>
                                    @endif
                                </h6>
                                <span class="badge {{ $badgeClass }}" style="font-size: 9px; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;">
                                    {{ $isFinalized ? '✅ معتمد' : '⏳ غير معتمد' }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body py-2" style="background-color: #fafafa !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;">
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="p-2 rounded bg-primary bg-opacity-10 text-center" style="background-color: #e3f2fd !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;">
                                        <h6 class="text-primary mb-0 small fw-bold" style="font-size: 11px; color: #0d47a1 !important;"><i class="fas fa-dollar-sign me-1"></i> الدولار</h6>
                                        <div class="small text-muted" style="font-size: 9px; color: #333 !important;">عدد: <strong>{{ $data['usd_count'] ?? 0 }}</strong></div>
                                        <div class="fw-bold text-primary" style="font-size: 13px; color: #0d47a1 !important;">{{ number_format($data['usd_total'] ?? 0, 2) }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded bg-success bg-opacity-10 text-center" style="background-color: #e8f5e9 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;">
                                        <h6 class="text-success mb-0 small fw-bold" style="font-size: 11px; color: #1b5e20 !important;"><i class="fas fa-money-bill-wave me-1"></i> الدينار</h6>
                                        <div class="small text-muted" style="font-size: 9px; color: #333 !important;">عدد: <strong>{{ $data['lyd_count'] ?? 0 }}</strong></div>
                                        <div class="fw-bold text-success" style="font-size: 13px; color: #1b5e20 !important;">{{ number_format($data['lyd_total'] ?? 0, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                            <hr class="my-1 opacity-25">
                            <div class="row text-center">
                                <div class="col-6">
                                    <span class="text-muted" style="font-size: 9px; color: #555 !important;">إجمالي الموظفين</span>
                                    <br>
                                    <span style="font-size: 22px; font-weight: 900; color: #0d47a1 !important;">
                                        {{ $data['total_employees'] ?? 0 }}
                                    </span>
                                </div>
                                <!-- ✅ صحيح - يعرض كل عملة على حدة -->
<div class="col-6">
    <span class="text-muted" style="font-size: 9px; color: #555 !important;">إجمالي الرواتب</span>
    <br>
    <div style="font-size: 12px; font-weight: 700; color: #0d47a1 !important;">
        $ {{ number_format($data['usd_total'] ?? 0, 2) }}
    </div>
    <div style="font-size: 12px; font-weight: 700; color: #1b5e20 !important;">
        د.ل {{ number_format($data['lyd_total'] ?? 0, 2) }}
    </div>
</div>
                            </div>
                            @if($isFullMonth)
                                <div class="mt-1 text-center">
                                    <small class="text-info" style="font-size: 8px;">
                                        <i class="fas fa-info-circle me-1"></i> محسوب على {{ $totalDays }} يوم
                                    </small>
                                </div>
                            @endif
                            @if($isFinalized && !empty($data['approval_id']))
                                <div class="mt-1 text-center border-top pt-1">
                                    <small class="text-muted" style="font-size: 8px; color: #333 !important;"><i class="fas fa-hashtag me-1"></i>اعتماد: {{ $data['approval_id'] }}</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- CHARTS -->
        <div class="row mb-2 g-2">
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-1">
                        <h6 class="mb-0 fw-bold text-primary" style="font-size: 14px;"><i class="fas fa-dollar-sign me-1"></i> إجمالي الرواتب بالدولار</h6>
                    </div>
                    <div class="card-body py-1">
                        <canvas id="usdChart" height="160"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-1">
                        <h6 class="mb-0 fw-bold text-success" style="font-size: 14px;"><i class="fas fa-money-bill-wave me-1"></i> إجمالي الرواتب بالدينار</h6>
                    </div>
                    <div class="card-body py-1">
                        <canvas id="lydChart" height="160"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- STATUS SUMMARY -->
        @if(isset($summary) && is_array($summary))
        <div class="row mb-2 g-2">
            <div class="col-md-6">
                <div class="alert alert-success d-flex align-items-center py-1 mb-0" role="alert" style="font-size: 12px;">
                    <i class="fas fa-check-circle fa-lg me-2"></i> 
                    <div><strong>الشهور المعتمدة:</strong> {{ $summary['approved_months'] ?? 0 }} شهر</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-warning d-flex align-items-center py-1 mb-0" role="alert" style="font-size: 12px;">
                    <i class="fas fa-clock fa-lg me-2"></i> 
                    <div><strong>الشهور غير المعتمدة:</strong> {{ $summary['unapproved_months'] ?? 0 }} شهر</div>
                </div>
            </div>
        </div>
        @endif

        <!-- DETAILS TABLE -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-1">
                        <h6 class="mb-0 fw-bold text-info" style="font-size: 12px;"><i class="fas fa-table me-1"></i> تفاصيل المقارنة</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm mb-0 align-middle" id="comparisonTable" style="font-size: 12px;">
                                <thead class="table-dark text-center">
    <tr>
        <th width="4%">#</th>
        <th width="14%">الشهر</th>
        <th width="8%">الحالة</th>
        <th width="10%">إجمالي الموظفين</th>
        <th width="9%">🇺🇸 موظفين دولار</th>
        <th width="19%">🇺🇸 إجمالي الدولار</th>
        <th width="9%">🇱🇾 موظفين دينار</th>
        <th width="19%">🇱🇾 إجمالي الدينار</th>
    </tr>
</thead>
<tbody class="text-center">
    @foreach($comparisonData as $index => $data)
        @php
            try {
                $monthName = \Carbon\Carbon::parse($data['month'])->format('F');
                $monthArabic = $monthNames[$monthName] ?? $monthName;
                $monthYear = \Carbon\Carbon::parse($data['month'])->format('Y');
            } catch (\Exception $e) {
                $monthArabic = 'غير محدد';
                $monthYear = '';
            }
            $isFullMonth = $data['calculated_for_full_month'] ?? false;
            
            // ✅ تحويل الدولار إلى دينار باستخدام سعر الصرف (افتراضي 4.8)
            $exchangeRate = $data['exchange_rate'] ?? 4.8;
            $usdInLyd = ($data['usd_total'] ?? 0) * $exchangeRate;
            $totalInLyd = ($data['lyd_total'] ?? 0) + $usdInLyd;
        @endphp
        <tr>
            <td>{{ $index + 1 }}</td>
            <td class="fw-bold text-start">
                {{ $monthArabic }} {{ $monthYear }}
                @if($isFullMonth)
                    <span class="badge bg-info text-white" style="font-size: 7px;">30 يوم</span>
                @endif
            </td>
            <td>
                @if($data['is_finalized'] ?? false)
                    <span class="badge bg-success" style="font-size: 9px;">معتمد</span>
                @else
                    <span class="badge bg-warning text-dark" style="font-size: 9px;">غير معتمد</span>
                @endif
            </td>
            <td><span class="badge bg-primary rounded-pill" style="font-size: 10px;">{{ $data['total_employees'] ?? 0 }}</span></td>
            <td>{{ $data['usd_count'] ?? 0 }}</td>
            <td class="text-primary fw-bold">$ {{ number_format($data['usd_total'] ?? 0, 2) }}</td>
            <td>{{ $data['lyd_count'] ?? 0 }}</td>
            <td class="text-success fw-bold">د.ل {{ number_format($data['lyd_total'] ?? 0, 2) }}</td>
        </tr>
    @endforeach
</tbody>
<tfoot class="table-group-divider fw-bold">
    <tr class="table-info text-center" style="font-size: 11px;">
        <td colspan="6" class="text-end pe-2">المتوسط</td>
        <td>-</td>
        <td>{{ number_format(collect($comparisonData)->avg('lyd_total') ?? 0, 2) }}</td>
       
    </tr>
    <tr class="table-success text-center" style="font-size: 11px;">
        <td colspan="6" class="text-end pe-2">الإجمالي</td>
        <td>-</td>
        <td>{{ number_format(collect($comparisonData)->sum('lyd_total') ?? 0, 2) }}</td>
        
    </tr>
   
    </tr>
</tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @else
        <div class="alert alert-warning text-center py-3 shadow-sm">
            <i class="fas fa-exclamation-triangle fa-2x mb-2 text-warning"></i>
            <h5 class="fw-bold">لا توجد بيانات للمقارنة</h5>
            <p class="mb-0 text-muted">يرجى اختيار شهرين مختلفين أو التأكد من وجود بيانات للشهور المحددة</p>
        </div>
    @endif
</div>

<!-- STYLES -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }
    
    .no-print {
        display: block !important;
    }
    
    .ts-control {
        min-height: 40px !important;
        border-radius: 0.375rem !important;
        border-color: #ced4da !important;
        padding: 2px 8px !important;
        font-size: 13px !important;
        box-shadow: none !important;
    }
    
    .ts-control:focus {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
    }
    
    .ts-control .item {
        background-color: #4e73df !important;
        color: #fff !important;
        border-color: #4e73df !important;
        padding: 2px 10px !important;
        font-size: 12px !important;
        border-radius: 20px !important;
        margin: 2px !important;
    }
    
    .ts-control .item .remove {
        color: #fff !important;
        margin-left: 4px !important;
    }
    
    .ts-control .item .remove:hover {
        color: #ffc107 !important;
    }
    
    .ts-dropdown {
        border-color: #ced4da !important;
        border-radius: 0.375rem !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
    }
    
    .ts-dropdown .option {
        padding: 6px 12px !important;
        font-size: 13px !important;
    }
    
    .ts-dropdown .option.active {
        background-color: #4e73df !important;
        color: #fff !important;
    }
    
    .ts-dropdown .option.selected {
        background-color: #e8f0fe !important;
        color: #333 !important;
    }
    
    .ts-wrapper .ts-control .item {
        display: inline-flex !important;
        align-items: center !important;
    }

    .flex-1 {
        flex: 1 !important;
    }

    /* تنسيق الطباعة */
    @media print {
        @page {
            margin: 5mm !important;
            size: A4 landscape !important;
        }
        
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            font-size: 11pt !important;
            color: #000 !important;
            width: 100% !important;
            height: auto !important;
            min-height: auto !important;
            overflow: visible !important;
        }
        
        .no-print, .d-print-none, #filterForm, button, .btn,
        .ts-wrapper, .ts-control, .ts-dropdown,
        .dataTables_filter, .dataTables_length, .dataTables_info, 
        .dataTables_paginate, .dataTables_processing, .dataTables_scroll {
            display: none !important;
            height: 0 !important;
            width: 0 !important;
            overflow: hidden !important;
            margin: 0 !important;
            padding: 0 !important;
            position: absolute !important;
            left: -9999px !important;
        }
        
        .dataTables_wrapper {
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            min-height: 0 !important;
            height: auto !important;
            display: block !important;
        }
        
        .print-container, .container-fluid {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            min-height: auto !important;
            height: auto !important;
        }
        
        .px-4 { padding: 0 !important; }
        
        .row {
            margin: 0 !important;
            padding: 0 !important;
            display: flex !important;
            flex-wrap: wrap !important;
            page-break-inside: auto !important;
            break-inside: auto !important;
        }
        
        [class*="col-"] {
            padding: 2px !important;
            margin: 0 !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        
        .mb-2, .mb-3 { margin-bottom: 2px !important; }
        
        .card {
            border: 1px solid #dee2e6 !important;
            box-shadow: none !important;
            margin: 0 !important;
            margin-bottom: 2px !important;
            border-radius: 0 !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        
        .card-body { padding: 2px !important; }
        .card-header {
            background-color: #f8f9fa !important;
            padding: 2px 4px !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .bg-gradient-primary {
            background: #1a237e !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .table-responsive {
            overflow: visible !important;
            height: auto !important;
            max-height: none !important;
            page-break-inside: auto !important;
        }
        
        .table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 10pt !important;
            margin: 0 !important;
        }
        
        .table th, .table td {
            padding: 2px 4px !important;
            border: 1px solid #dee2e6 !important;
        }
        
        .table-dark th {
            background: #1a237e !important;
            color: #fff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .badge {
            border: 1px solid #ccc !important;
            color: #000 !important;
            background: #fff !important;
            padding: 0 3px !important;
            font-size: 8pt !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .alert {
            padding: 1px 4px !important;
            margin-bottom: 1px !important;
            font-size: 10pt !important;
        }
        
        hr { margin: 1px 0 !important; }
        
        canvas {
            display: block !important;
            max-width: 100% !important;
            width: 100% !important;
            max-height: 320px !important;
            height: 320px !important;
            page-break-inside: avoid !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        * {
            box-sizing: border-box !important;
        }
    }
</style>

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    // ===== تفعيل Tom Select =====
    new TomSelect('#project_ids', {
        plugins: ['remove_button', 'clear_button'],
        placeholder: 'ابحث واختر المشاريع...',
        maxItems: null,
        valueField: 'value',
        labelField: 'text',
        searchField: 'text',
        create: false,
        persist: false,
        render: {
            option: function(data, escape) {
                return '<div class="option">' + escape(data.text) + '</div>';
            },
            item: function(data, escape) {
                return '<div class="item">' + escape(data.text) + '</div>';
            }
        },
        direction: 'rtl',
        maxOptions: 50,
        sortField: [
            {field: '$score', direction: 'desc'},
            {field: 'text', direction: 'asc'}
        ]
    });

    // ===== تحديث عدد المشاريع المختارة =====
    $('#project_ids').on('change', function() {
        var count = $(this).val() ? $(this).val().length : 0;
        $('#selectedCount').text(count);
    });

    // ===== تحديد الكل =====
    window.selectAllProjects = function() {
        var allValues = [];
        $('#project_ids option').each(function() {
            allValues.push($(this).val());
        });
        var tomSelect = $('#project_ids')[0].tomselect;
        if (tomSelect) {
            tomSelect.setValue(allValues);
        } else {
            $('#project_ids').val(allValues).trigger('change');
        }
        $('#selectedCount').text(allValues.length);
        $('#filterForm').submit();
    };

    // ===== إلغاء الكل =====
    window.deselectAllProjects = function() {
        var tomSelect = $('#project_ids')[0].tomselect;
        if (tomSelect) {
            tomSelect.clear();
        } else {
            $('#project_ids').val(null).trigger('change');
        }
        $('#selectedCount').text(0);
        $('#filterForm').submit();
    };

    // ===== تحديث تلقائي عند تغيير الشهر =====
    $('#month1, #month2').on('change', function() {
        clearTimeout(window.monthTimeout);
        window.monthTimeout = setTimeout(function() {
            $('#filterForm').submit();
        }, 500);
    });

    @if(!empty($comparisonData) && is_array($comparisonData) && count($comparisonData) > 0)
        const chartLabels = @json($chartLabels);
        const usdData = @json($usdTotals);
        const lydData = @json($lydTotals);

        const commonChartOptions = {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.raw.toLocaleString('en-US', { minimumFractionDigits: 2 });
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) { return value.toLocaleString(); },
                        font: { size: 10 }
                    }
                },
                x: {
                    ticks: { font: { size: 10 } }
                }
            }
        };

        new Chart(document.getElementById('usdChart'), {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'إجمالي الدولار',
                    data: usdData,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 3,
                }]
            },
            options: commonChartOptions
        });

        new Chart(document.getElementById('lydChart'), {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'إجمالي الدينار',
                    data: lydData,
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1,
                    borderRadius: 3,
                }]
            },
            options: commonChartOptions
        });

        const table = $('#comparisonTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.21/i18n/Arabic.json'
            },
            order: [[0, 'asc']],
            paging: false,
            info: false,
            searching: true,
            columnDefs: [
                { orderable: false, targets: [2, 3, 4, 6] }
            ]
        });

        window.addEventListener('beforeprint', function() {
            document.querySelectorAll('.dataTables_wrapper > div').forEach(function(el) {
                if (el.classList.contains('row')) {
                    el.style.display = 'none';
                    el.style.height = '0';
                }
            });
            
            const wrappers = document.querySelectorAll('.dataTables_wrapper');
            wrappers.forEach(w => {
                w.style.minHeight = '0';
                w.style.padding = '0';
                w.style.margin = '0';
            });

            document.querySelectorAll('canvas').forEach(canvas => {
                canvas.style.maxHeight = '220px';
                canvas.style.height = '220px';
            });
        });

        window.addEventListener('afterprint', function() {
            document.querySelectorAll('.dataTables_wrapper > div').forEach(function(el) {
                el.style.display = '';
                el.style.height = '';
            });
            document.querySelectorAll('canvas').forEach(canvas => {
                canvas.style.maxHeight = '';
                canvas.style.height = '';
            });
        });
    @endif
});
</script>
@endsection