@php
    $combinedBatchDetails = $combinedBatchDetails ?? false;
    $showReversal = $showReversal ?? ! $combinedBatchDetails;
    $exchangeRate = $approval->exchange_rate ?? null;
    $hasExchangeRate = !is_null($exchangeRate) && $exchangeRate > 0;
    
    $lydEmployees = $snapshots->filter(function($snapshot) {
        return !$snapshot->excluded_from_payroll && $snapshot->currency === 'LYD';
    });
    
    $usdEmployees = $snapshots->filter(function($snapshot) {
        return !$snapshot->excluded_from_payroll && $snapshot->currency === 'USD';
    });
    
    $excludedEmployees = $snapshots->filter(function($snapshot) {
        return $snapshot->excluded_from_payroll;
    });
    
    $separateMealLyd = 0;
    $legacyUsdMeal = 0;
    foreach ($usdEmployees as $emp) {
        $meal = \App\Support\MealAllowanceAmounts::fromRow($emp);
        if ($meal['separate']) {
            $separateMealLyd += $meal['lyd'];
        } else {
            $legacyUsdMeal += $meal['usd'];
        }
    }

    $lydTotalNet = $lydEmployees->sum('net_salary') + $separateMealLyd;
    $lydTotalBase = $lydEmployees->sum('base_salary');
    $lydTotalPenalties = $lydEmployees->sum('total_penalties');
    $lydTotalBonuses = $lydEmployees->sum('total_bonuses');
    $lydTotalMealAllowance = $lydEmployees->sum('meal_allowance') + $separateMealLyd;
    
    $usdTotalNet = $usdEmployees->sum('net_salary');
    $usdTotalBase = $usdEmployees->sum('base_salary');
    $usdTotalPenalties = $usdEmployees->sum('total_penalties');
    $usdTotalBonuses = $usdEmployees->sum('total_bonuses');
    $usdTotalMealAllowance = $legacyUsdMeal;
    
    $usdTotalNetInLYD = $usdEmployees->sum('net_salary_in_lyd');
    $usdTotalBaseInLYD = $usdEmployees->sum('base_salary_in_lyd');
    $usdTotalPenaltiesInLYD = $usdEmployees->sum('total_penalties_in_lyd');
    $usdTotalBonusesInLYD = $usdEmployees->sum('total_bonuses_in_lyd');
    $usdTotalMealAllowanceInLYD = ($exchangeRate ?? 0) > 0 ? $legacyUsdMeal * $exchangeRate : 0;
    
    $hasUsdEmployees = $usdEmployees->count() > 0;
    
    if ($hasExchangeRate && $hasUsdEmployees) {
        if ($usdTotalNetInLYD == 0 && $usdTotalNet > 0) {
            $usdTotalNetInLYD = $usdTotalNet * $exchangeRate;
        }
        
        if ($usdTotalBaseInLYD == 0 && $usdTotalBase > 0) {
            $usdTotalBaseInLYD = $usdTotalBase * $exchangeRate;
        }
        
        if ($usdTotalPenaltiesInLYD == 0 && $usdTotalPenalties > 0) {
            $usdTotalPenaltiesInLYD = $usdTotalPenalties * $exchangeRate;
        }
        
        if ($usdTotalBonusesInLYD == 0 && $usdTotalBonuses > 0) {
            $usdTotalBonusesInLYD = $usdTotalBonuses * $exchangeRate;
        }
        
        if ($usdTotalMealAllowanceInLYD == 0 && $usdTotalMealAllowance > 0) {
            $usdTotalMealAllowanceInLYD = $usdTotalMealAllowance * $exchangeRate;
        }
    } else {
        $usdTotalNetInLYD = 0;
        $usdTotalBaseInLYD = 0;
        $usdTotalPenaltiesInLYD = 0;
        $usdTotalBonusesInLYD = 0;
        $usdTotalMealAllowanceInLYD = 0;
    }
    
    if ($hasUsdEmployees && $hasExchangeRate) {
        $totalNetInLYD = $lydTotalNet + $usdTotalNetInLYD;
        $showTotalInLYD = true;
        $showUsdSection = true;
        $totalLabel = "الإجمالي الكلي بالدينار الليبي";
    } elseif ($hasUsdEmployees && !$hasExchangeRate) {
        $totalNetInLYD = $lydTotalNet;
        $showTotalInLYD = false;
        $showUsdSection = true;
        $totalLabel = "الإجمالي الكلي (بكل العملات)";
    } else {
        $totalNetInLYD = $lydTotalNet;
        $showTotalInLYD = true;
        $showUsdSection = false;
        $totalLabel = "الإجمالي الكلي بالدينار الليبي";
    }
    
    $currencyBreakdown = is_array($approval->currency_breakdown) ? 
        $approval->currency_breakdown : 
        json_decode($approval->currency_breakdown, true) ?? [];
    
    $filters = session('approval_filters', [
        'currency_filter' => 'all',
        'department_filter' => [],
        'nationality_filter' => [],
    ]);
    
    $currencyFilter = $currencyFilter ?? ($filters['currency_filter'] ?? 'all');
    $departmentFilter = $departmentFilter ?? ($filters['department_filter'] ?? []);
    $nationalityFilter = $nationalityFilter ?? ($filters['nationality_filter'] ?? []);

    if (!is_array($departmentFilter)) {
        $departmentFilter = ($departmentFilter && $departmentFilter !== 'all') ? [$departmentFilter] : [];
    }

    $availableDepartments = $availableDepartments ?? collect();
    $hasDepartmentFilter = !empty($departmentFilter);
@endphp

@if(!empty($showReversal) && !empty($reversal['allowed']))
<div class="modal fade" id="reverseModal{{ $approval->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('payroll.approval.reverse', $approval) }}" style="border:0;border-radius:18px;overflow:hidden">
            @csrf
            <div class="modal-header text-white" style="background:#b45309">
                <h5 class="modal-title fw-bold">تأكيد التراجع عن الاعتماد</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div class="fw-bold mb-2">
                    @if(($approval->scope ?? 'full') === 'partial')
                        دفعة {{ $approval->batch_no }} — {{ $approval->employee_count }} موظف
                    @else
                        اعتماد كامل — {{ $approval->employee_count }} موظف
                    @endif
                </div>
                <p class="mb-2">{{ $reversal['reason'] }}</p>
                <p class="mb-0">التراجع يحذف هذا الاعتماد ويفك قفل موظفيه في هذا الشهر.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">رجوع</button>
                <button class="btn btn-warning fw-bold" type="submit">تأكيد التراجع</button>
            </div>
        </form>
    </div>
</div>
@endif
<div class="container-fluid py-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-success text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">
                        <i class="fas fa-file-invoice-dollar me-2"></i>تفاصيل اعتماد المرتبات
                        @if(($approval->scope ?? 'full') === 'partial')
                            <span class="badge bg-warning text-dark ms-2">دفعة {{ $approval->batch_no }} — {{ $approval->employee_count }} موظف</span>
                        @endif
                    </h4>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a class="btn btn-light btn-sm fw-bold" href="{{ route('payroll.batch-approvals.print-one', $approval) }}" target="_blank">طباعة إجمالي الدفعة</a>
                    @if(!empty($showReversal) && !empty($reversal['allowed']))
                        <button class="btn btn-warning btn-sm fw-bold" type="button" data-bs-toggle="modal" data-bs-target="#reverseModal{{ $approval->id }}">تراجع عن الاعتماد</button>
                    @endif
                    <span class="badge bg-light text-dark fs-6">
                        <i class="fas fa-calendar-alt me-1"></i>
                        {{ \Carbon\Carbon::parse($approval->month)->translatedFormat('F Y') }}
                    </span>
                </div>
            </div>
        </div>
        
        <div class="card-body">
            @if(!empty($showReversal) && !empty($reversal['reason']))
                <div class="alert {{ !empty($reversal['allowed']) ? 'alert-info' : 'alert-secondary' }}">{{ $reversal['reason'] }}</div>
            @endif

            <!-- الفلتر -->
            @unless($combinedBatchDetails)
            <div class="filter-card no-print">
                <form method="GET" action="{{ route('payroll.approval.show.with.filters', $approval->id) }}" id="filterForm">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <div class="form-floating position-relative">
                                <i class="fas fa-coins input-icon"></i>
                                <select name="currency_filter" class="form-select" id="currencyFilter">
                                    @foreach($currencyFilterOptions as $value => $label)
                                        <option value="{{ $value }}" {{ $currencyFilter == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <label><i class="fas fa-coins me-1"></i>فلتر العملة</label>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-floating position-relative">
                                <select id="departmentFilter" name="department_filter[]" multiple>
                                    @foreach($availableDepartments as $deptName)
                                        <option value="{{ $deptName }}"
                                            {{ is_array($departmentFilter) && in_array($deptName, $departmentFilter) ? 'selected' : '' }}>
                                            {{ $deptName }}
                                        </option>
                                    @endforeach
                                </select>
                                <label><i class="fas fa-building me-1"></i>فلتر الأقسام</label>
                            </div>
                            <div class="department-actions mt-2">
                                <button type="button" class="btn btn-sm btn-outline-primary w-50" id="selectAllDepartments">
                                    <i class="fas fa-check-double me-1"></i> تحديد الكل
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary w-50" id="clearDepartments">
                                    <i class="fas fa-times me-1"></i> مسح
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-floating position-relative">
                                <select id="nationalityFilter" name="nationality_filter[]" multiple>
                                    @foreach($nationalityFilterOptions as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ is_array($nationalityFilter) && in_array($value, $nationalityFilter) ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <label><i class="fas fa-globe-asia me-1"></i>فلتر الجنسية</label>
                            </div>
                            <div class="nationality-actions mt-2">
                                <button type="button" class="btn btn-sm btn-outline-primary w-50" id="selectAllNationalities">
                                    <i class="fas fa-check-double me-1"></i> تحديد الكل
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary w-50" id="clearNationalities">
                                    <i class="fas fa-times me-1"></i> مسح
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-2"></i>تطبيق
                            </button>
                            <a href="{{ route('payroll.approval.show', $approval->id) }}" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="fas fa-undo me-1"></i>إعادة تعيين
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            @endunless

            <!-- معلومات الاعتماد -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card summary-card h-100">
                        <div class="card-header bg-primary text-white">
                            <i class="fas fa-info-circle me-2"></i>معلومات الاعتماد
                        </div>
                        <div class="card-body">
                            <div class="info-row">
                                <strong>المشروع:</strong>
                                <span class="float-end">{{ $approval->project->name }}</span>
                            </div>
                            <div class="info-row">
                                <strong>الشهر:</strong>
                                <span class="float-end">{{ \Carbon\Carbon::parse($approval->month)->translatedFormat('F Y') }}</span>
                            </div>
                            <div class="info-row">
                                <strong>تاريخ الاعتماد:</strong>
                                <span class="float-end">{{ $approval->approved_at->format('Y-m-d H:i') }}</span>
                            </div>
                            <div class="info-row">
                                <strong>تم الاعتماد بواسطة:</strong>
                                <span class="float-end">{{ $approvedBy->name ?? '—' }}</span>
                            </div>
                            @if($approval->notes)
                            <div class="info-row">
                                <strong>ملاحظات:</strong>
                                <div class="mt-1 p-2 bg-light rounded">
                                    {{ $approval->notes }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card summary-card h-100">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-chart-bar me-2"></i>الإحصائيات
                        </div>
                        <div class="card-body">
                            <div class="info-row">
                                <strong>عدد الموظفين:</strong>
                                <span class="float-end">{{ $approval->employee_count }}</span>
                            </div>
                            <div class="info-row">
                                <strong>موظفين نشطين:</strong>
                                <span class="float-end text-success">{{ $approval->active_employee_count }}</span>
                            </div>
                            <div class="info-row">
                                <strong>موظفين غير نشطين:</strong>
                                <span class="float-end text-warning">{{ $approval->inactive_employee_count }}</span>
                            </div>
                            <div class="info-row">
                                <strong>ممنوعين من الصرف:</strong>
                                <span class="float-end text-danger">{{ $approval->excluded_count }}</span>
                            </div>
                            <div class="info-row">
                                <strong>موظفين بـ LYD:</strong>
                                <span class="float-end text-primary">{{ $currencyBreakdown['LYD_count'] ?? 0 }}</span>
                            </div>
                            <div class="info-row">
                                <strong>موظفين بـ USD:</strong>
                                <span class="float-end text-success">{{ $currencyBreakdown['USD_count'] ?? 0 }}</span>
                            </div>
                            <div class="info-row">
                                <strong>الفلتر المطبق:</strong>
                                <span class="float-end">
                                    @if($currencyFilter !== 'all')
                                        <span class="badge bg-primary">{{ $currencyFilter }}</span>
                                    @endif
                                    @if($hasDepartmentFilter)
                                        @foreach($departmentFilter as $dept)
                                            <span class="badge bg-info">{{ $departmentFilterOptions[$dept] ?? $dept }}</span>
                                        @endforeach
                                    @endif
                                    @if(!empty($nationalityFilter))
                                        @foreach($nationalityFilter as $nat)
                                            <span class="badge bg-secondary">{{ $nat }}</span>
                                        @endforeach
                                    @endif
                                    @if($currencyFilter === 'all' && !$hasDepartmentFilter && empty($nationalityFilter))
                                        <span class="badge bg-success">جميع الفلاتر</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($hasExchangeRate && $hasUsdEmployees)
            <div class="exchange-info-box">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <i class="fas fa-exchange-alt fa-3x text-success"></i>
                    </div>
                    <div class="col">
                        <h5 class="mb-2 text-success">
                            <strong>✅ سعر الصرف المستخدم</strong>
                        </h5>
                        <h4 class="mb-2">
                            {{ number_format($exchangeRate, 2) }} LYD لكل دولار أمريكي
                        </h4>
                        <p class="mb-0 text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            تم تطبيق هذا السعر على جميع المبالغ بالدولار الأمريكي لتحويلها إلى الدينار الليبي
                        </p>
                    </div>
                </div>
            </div>
            @elseif($hasUsdEmployees && !$hasExchangeRate)
            <div class="alert alert-warning mb-4">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
                    </div>
                    <div class="col">
                        <h5 class="mb-2 text-warning">
                            <strong>⚠️ ملاحظة: لا يوجد سعر صرف محدد</strong>
                        </h5>
                        <p class="mb-2">
                            لم يتم تحديد سعر صرف لهذا الاعتماد. لذلك، لن يتم تحويل المبالغ بالدولار الأمريكي إلى الدينار الليبي.
                        </p>
                        <p class="mb-0 text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            ستعرض المبالغ بالدولار الأمريكي فقط بدون تحويل.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- الإجماليات -->
            <div class="row mb-4">
                <div class="{{ !empty($showUsdSection) ? 'col-md-6' : 'col-12' }}">
                    <div class="currency-box lyd-box">
                        <h4 class="text-center mb-3 text-primary">
                            <i class="fas fa-money-bill-wave me-2"></i>إجماليات بالدينار (LYD)
                        </h4>
                        <table class="table table-borderless">
                            <tr>
                                <th>المرتبات الأساسية:</th>
                                <td class="text-end fw-bold">{{ number_format($lydTotalBase, 2) }} LYD</td>
                            </tr>
                            <tr>
                                <th>العلاوات:</th>
                                <td class="text-end fw-bold">0.00 LYD</td>
                            </tr>
                            <tr>
                                <th>الخصومات:</th>
                                <td class="text-end fw-bold">{{ number_format($lydTotalPenalties, 2) }} LYD</td>
                            </tr>
                            <tr>
                                <th>خصم السلف:</th>
                                <td class="text-end fw-bold">0.00 LYD</td>
                            </tr>
                            <tr>
                                <th>المكافآت:</th>
                                <td class="text-end fw-bold">{{ number_format($lydTotalBonuses, 2) }} LYD</td>
                            </tr>
                            @if($lydTotalMealAllowance > 0)
                            <tr>
                                <th class="text-success">🥘 بدل الإعاشة:</th>
                                <td class="text-end fw-bold text-success">{{ number_format($lydTotalMealAllowance, 2) }} LYD</td>
                            </tr>
                            @endif
                            <tr class="table-success">
                                <th class="fs-5">الصافي بالدينار:</th>
                                <td class="text-end fw-bold fs-5">
                                    {{ number_format($lydTotalNet, 2) }} LYD
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($showUsdSection)
                <div class="col-md-6">
                    <div class="currency-box usd-box">
                        <h4 class="text-center mb-3 text-success">
                            <i class="fas fa-dollar-sign me-2"></i>إجماليات بالدولار (USD)
                        </h4>
                        <table class="table table-borderless">
                            <tr>
                                <th>المرتبات الأساسية:</th>
                                <td class="text-end fw-bold">
                                    {{ number_format($usdTotalBase, 2) }} USD
                                    @if($hasExchangeRate && $usdTotalBaseInLYD > 0)
                                    <br>
                                    <small class="text-muted">
                                        = {{ number_format($usdTotalBaseInLYD, 2) }} LYD
                                    </small>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>الخصومات:</th>
                                <td class="text-end fw-bold">
                                    {{ number_format($usdTotalPenalties, 2) }} USD
                                    @if($hasExchangeRate && $usdTotalPenaltiesInLYD > 0)
                                    <br>
                                    <small class="text-muted">
                                        = {{ number_format($usdTotalPenaltiesInLYD, 2) }} LYD
                                    </small>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>المكافآت:</th>
                                <td class="text-end fw-bold">
                                    {{ number_format($usdTotalBonuses, 2) }} USD
                                    @if($hasExchangeRate && $usdTotalBonusesInLYD > 0)
                                    <br>
                                    <small class="text-muted">
                                        = {{ number_format($usdTotalBonusesInLYD, 2) }} LYD
                                    </small>
                                    @endif
                                </td>
                            </tr>
                            @if($usdTotalMealAllowance > 0)
                            <tr>
                                <th class="text-success">🥘 بدل الإعاشة:</th>
                                <td class="text-end fw-bold text-success">
                                    {{ number_format($usdTotalMealAllowance, 2) }} USD
                                    @if($hasExchangeRate && $usdTotalMealAllowanceInLYD > 0)
                                    <br>
                                    <small class="text-muted">
                                        = {{ number_format($usdTotalMealAllowanceInLYD, 2) }} LYD
                                    </small>
                                    @endif
                                </td>
                            </tr>
                            @endif
                            <tr class="table-success">
                                <th class="fs-5">الصافي بالدولار:</th>
                                <td class="text-end fw-bold fs-5">
                                    {{ number_format($usdTotalNet, 2) }} USD
                                    @if($hasExchangeRate && $usdTotalNetInLYD > 0)
                                    <br>
                                    <small class="text-muted">
                                        = {{ number_format($usdTotalNetInLYD, 2) }} LYD
                                    </small>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                @endif
            </div>

            <!-- الإجمالي الكلي -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="total-box text-center p-4">
                        <h3 class="mb-3">
                            <i class="fas fa-chart-line me-2"></i>{{ $totalLabel }}
                        </h3>
                        
                        <h1 class="mb-2" style="color: #e65100; font-weight: 700;">
                            {{ number_format($totalNetInLYD, 2) }} LYD
                        </h1>
                        
                        @if($hasUsdEmployees && $hasExchangeRate)
                        <div class="row justify-content-center mt-3">
                            <div class="col-auto">
                                <span class="badge bg-light text-dark fs-6 p-2">
                                    <i class="fas fa-calculator me-1"></i>
                                    الحساب: 
                                    {{ number_format($lydTotalNet, 2) }} LYD + 
                                    {{ number_format($usdTotalNetInLYD, 2) }} LYD (محول)
                                </span>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-success text-white fs-6 p-2">
                                    <i class="fas fa-exchange-alt me-1"></i>
                                    سعر الصرف: {{ number_format($exchangeRate, 2) }} LYD/USD
                                </span>
                            </div>
                        </div>
                        @elseif($hasUsdEmployees && !$hasExchangeRate)
                        <div class="row justify-content-center mt-3">
                            <div class="col-auto">
                                <span class="badge bg-light text-dark fs-6 p-2">
                                    <i class="fas fa-calculator me-1"></i>
                                    الحساب:
                                    {{ number_format($lydTotalNet, 2) }} LYD
                                    <span class="d-block">
                                        + {{ number_format($usdTotalNet, 2) }} USD
                                    </span>
                                </span>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-warning text-dark fs-6 p-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    بدون سعر صرف للتحويل
                                </span>
                            </div>
                        </div>
                        @else
                        <div class="row justify-content-center mt-3">
                            <div class="col-auto">
                                <span class="badge bg-light text-dark fs-6 p-2">
                                    <i class="fas fa-calculator me-1"></i>
                                    الحساب: 
                                    {{ number_format($lydTotalNet, 2) }} LYD
                                </span>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-info text-white fs-6 p-2">
                                    <i class="fas fa-check-circle me-1"></i>
                                    جميع الموظفين بالدينار الليبي
                                </span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- قائمة الموظفين -->
            <div class="row">
                <div class="col-12">
                    <div class="card summary-card">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-users me-2"></i>قائمة الموظفين المعتمدين 
                                <span class="badge bg-light text-dark ms-2">{{ $snapshots->count() }}</span>
                                @if($currencyFilter !== 'all' || $hasDepartmentFilter || !empty($nationalityFilter))
                                    <span class="badge bg-warning text-dark ms-2">
                                        <i class="fas fa-filter me-1"></i>مفلتر
                                    </span>
                                @endif
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover employee-details-table mb-0 {{ $combinedBatchDetails ? '' : 'DataTable' }}" id="employeeTable{{ $approval->id }}"> 
                                    <thead class="table-light">
                                        <tr>
                                            <th width="40">#</th>
                                            <th>اسم الموظف</th>
                                            <th width="180">القسم</th>
                                            <th width="100">العملة</th>
                                            <th width="100">الحالة</th>
                                            <th width="140">الراتب الأساسي</th>
                                            <th width="120">الخصومات</th>
                                            <th width="120">المكافآت</th>
                                            <th width="120">🥘 بدل الإعاشة</th>
                                            <th width="160">الصافي</th>
                                            <th width="100">التفاصيل</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($snapshots as $index => $snapshot)
                                        @php
                                            $isExcluded = $snapshot->excluded_from_payroll;
                                            $isActive = $snapshot->is_active;
                                            $currency = $snapshot->currency;
                                            $mealRow = \App\Support\MealAllowanceAmounts::fromRow($snapshot);
                                            $mealAllowance = $mealRow['separate'] ? $mealRow['lyd'] : ($snapshot->meal_allowance ?? 0);
                                            $mealCurrencyLabel = ($mealRow['separate'] || $currency !== 'USD') ? 'LYD' : $currency;
                                            $displayBaseSalary = (float) ($snapshot->original_base_salary > 0
                                                ? $snapshot->original_base_salary
                                                : $snapshot->base_salary);
                                            
                                            if ($currency === 'USD' && $hasExchangeRate && !$isExcluded) {
                                                $baseInLYD = $displayBaseSalary * $exchangeRate;
                                                
                                                $penaltiesInLYD = $snapshot->total_penalties_in_lyd > 0 ? 
                                                    $snapshot->total_penalties_in_lyd : 
                                                    $snapshot->total_penalties * $exchangeRate;
                                                
                                                $bonusesInLYD = $snapshot->total_bonuses_in_lyd > 0 ? 
                                                    $snapshot->total_bonuses_in_lyd : 
                                                    $snapshot->total_bonuses * $exchangeRate;
                                                
                                                $mealAllowanceInLYD = $mealRow['separate']
                                                    ? $mealRow['lyd']
                                                    : ($mealAllowance * $exchangeRate);
                                                
                                                $netInLYD = $snapshot->net_salary_in_lyd > 0 ? 
                                                    $snapshot->net_salary_in_lyd : 
                                                    $snapshot->net_salary * $exchangeRate;
                                            } else {
                                                $baseInLYD = 0;
                                                $penaltiesInLYD = 0;
                                                $bonusesInLYD = 0;
                                                $mealAllowanceInLYD = 0;
                                                $netInLYD = 0;
                                            }
                                        @endphp

                                        <tr class="{{ $isExcluded ? 'table-danger' : ($isActive ? '' : 'table-warning') }}"
                                            data-employee-id="{{ $snapshot->id }}"
                                            data-employee-name="{{ $snapshot->employee_name }}"
                                            data-original-base-salary="{{ $displayBaseSalary }}"
                                            data-attendance-days="{{ $snapshot->attendance_days ?? '' }}"
                                            data-absence-days="{{ $snapshot->absence_days ?? 0 }}"
                                            data-meal-separate="{{ $mealRow['separate'] ? 1 : 0 }}"
                                            data-meal-lyd="{{ $mealRow['separate'] ? $mealRow['lyd'] : 0 }}">
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ $snapshot->employee_name }}</td>
                                            <td class="text-center">{{ $snapshot->department_name ?? '---' }}</td>
                                            <td class="text-center">
                                                <span class="currency-badge badge bg-{{ $currency === 'USD' ? 'success' : 'primary' }}">
                                                    {{ $currency }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                @if($isExcluded)
                                                    <span class="status-badge badge bg-danger">ممنوع</span>
                                                @elseif($isActive)
                                                    <span class="status-badge badge bg-success">نشط</span>
                                                @else
                                                    <span class="status-badge badge bg-secondary">غير نشط</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div>
                                                    {{ number_format($displayBaseSalary, 2) }} {{ $currency }}
                                                </div>
                                                @if(!$isExcluded && $currency === 'USD' && $hasExchangeRate && $baseInLYD > 0)
                                                    <div class="text-muted small">
                                                        = {{ number_format($baseInLYD, 2) }} LYD
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div>
                                                    {{ number_format($snapshot->total_penalties, 2) }} {{ $currency }}
                                                </div>
                                                @if(!$isExcluded && $currency === 'USD' && $hasExchangeRate && $penaltiesInLYD > 0)
                                                    <div class="text-muted small">
                                                        = {{ number_format($penaltiesInLYD, 2) }} LYD
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div>
                                                    {{ number_format($snapshot->total_bonuses, 2) }} {{ $currency }}
                                                </div>
                                                @if(!$isExcluded && $currency === 'USD' && $hasExchangeRate && $bonusesInLYD > 0)
                                                    <div class="text-muted small">
                                                        = {{ number_format($bonusesInLYD, 2) }} LYD
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if(!$isExcluded && $mealAllowance > 0)
                                                    <div class="text-success">
                                                        {{ number_format($mealAllowance, 2) }} {{ $mealCurrencyLabel }}
                                                    </div>
                                                    @if($currency === 'USD' && !$mealRow['separate'] && $hasExchangeRate && $mealAllowanceInLYD > 0)
                                                        <div class="text-muted small">
                                                            = {{ number_format($mealAllowanceInLYD, 2) }} LYD
                                                        </div>
                                                    @endif
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="text-end fw-bold">
                                                <div>
                                                    {{ number_format($snapshot->net_salary, 2) }} {{ $currency }}
                                                </div>
                                                @if(!$isExcluded && $currency === 'USD' && $hasExchangeRate && $netInLYD > 0)
                                                    <div class="text-success">
                                                        = {{ number_format($netInLYD, 2) }} LYD
                                                    </div>
                                                @elseif($isExcluded)
                                                    <div class="text-danger small">
                                                        ⛔ غير مستحق
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-outline-info details-btn" 
                                                        onclick="showEmployeeDetails({{ $snapshot->id }})">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="11" class="text-center py-4">
                                                <div class="alert alert-warning mb-0">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                                    لا توجد بيانات تطابق الفلاتر المحددة
                                                </div>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- أزرار التحكم -->
            <div class="row mt-4">
                <div class="col-12 text-center">
                    @unless($combinedBatchDetails)
                    <a href="{{ route('payroll.approvals.index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-list me-2"></i>العودة للقائمة
                    </a>
                    @endunless
                    <a href="{{ route('payroll.approval.print', $approval) }}" class="btn btn-success me-2" target="_blank">
                        <i class="fas fa-print me-2"></i>طباعة التقرير
                    </a>
                    @unless($combinedBatchDetails)
                    <button type="button" class="btn btn-primary me-2" onclick="confirmPrintAllPayrolls()">
                        <i class="fas fa-file-invoice-dollar me-2"></i>طباعة كل كشوف المرتبات ({{ $snapshots->count() }})
                    </button>
                    
                    <a href="{{ route('payroll.print-light', ['project_id' => $approval->project_id, 'month' => \Carbon\Carbon::parse($approval->month)->format('Y-m')]) }}" 
                       class="btn btn-info">
                        <i class="fas fa-search me-2"></i>عرض الرواتب الحالية
                    </a>
                    @endunless
                </div>
            </div>
        </div>
    </div>
</div>

@unless($combinedBatchDetails)
<!-- Modal -->
<div class="modal fade" id="employeeDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">تفاصيل الموظف المحفوظة في الاعتماد</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="employeeDetailsContent" style="max-height: 70vh; overflow-y: auto;">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">جاري التحميل...</span>
                    </div>
                    <p class="mt-3">جاري تحميل تفاصيل الموظف...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>
@endunless
