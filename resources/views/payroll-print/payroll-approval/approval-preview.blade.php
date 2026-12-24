@extends('layouts.app')
@section('title', 'معاينة اعتماد المرتبات')
@section('content')

<style>
    .approval-card {
        border: 2px solid #28a745;
        border-radius: 10px;
        background: #f8fff9;
    }
    
    .warning-box {
        background: #fff3cd;
        border: 1px solid #ffc107;
        border-radius: 6px;
        padding: 10px;
        margin: 10px 0;
    }
    
    .summary-box {
        background: #e9ecef;
        border-radius: 6px;
        padding: 12px;
        margin: 8px 0;
    }
    
    .employee-row {
        border-bottom: 1px solid #dee2e6;
        padding: 8px 0;
    }
    
    .exchange-rate-info {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        border: 2px solid #2196f3;
        border-radius: 8px;
        padding: 15px;
        margin: 15px 0;
    }
    
    .exchange-rate-warning {
        background: linear-gradient(135deg, #fff3e0, #ffcc80);
        border: 2px solid #ff9800;
        border-radius: 8px;
        padding: 15px;
        margin: 15px 0;
    }
    
    @media print {
        .no-print { display: none !important; }
    }
</style>

<div class="container-fluid py-4">
    <div class="card approval-card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0 text-center">
                <i class="fas fa-check-circle me-2"></i>معاينة اعتماد مرتبات المشروع
            </h4>
        </div>
        
        <div class="card-body">
            <!-- معلومات المشروع والشهر -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="summary-box">
                        <strong>المشروع:</strong> {{ $project->name }}<br>
                        <strong>كود المشروع:</strong> {{ $project->code ?? '---' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="summary-box">
                        <strong>الشهر:</strong> {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}<br>
                        <strong>تاريخ المعاينة:</strong> {{ now()->format('Y-m-d H:i') }}
                    </div>
                </div>
            </div>

            <!-- قسم سعر الصرف -->
            <div class="row mb-4">
                <div class="col-12">
                    @if(!is_null($exchangeRate) && $exchangeRate > 0)
                        <div class="exchange-rate-info">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-exchange-alt fa-3x text-primary"></i>
                                </div>
                                <div class="col">
                                    <h4 class="mb-1">
                                        <strong>سعر الصرف المطبق:</strong> 
                                        {{ number_format($exchangeRate, 2) }} LYD لكل دولار أمريكي
                                    </h4>
                                    <p class="mb-0">
                                        <i class="fas fa-info-circle"></i>
                                        <strong>المصدر:</strong> 
                                        {{ $exchangeRateInfo['source'] ?? 'جدول أسعار صرف المشاريع' }}
                                        @if(isset($exchangeRateInfo['note']) && $exchangeRateInfo['note'])
                                            <br><strong>ملاحظة:</strong> {{ $exchangeRateInfo['note'] }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="exchange-rate-warning">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
                                </div>
                                <div class="col">
                                    <h4 class="mb-1">
                                        <strong>⚠️ لا يوجد سعر صرف محدد</strong>
                                    </h4>
                                    <p class="mb-0">
                                        <i class="fas fa-info-circle"></i>
                                        لم يتم العثور على سعر صرف لهذا المشروع في الشهر المحدد.
                                        <br>
                                        <strong>سيتم حفظ الدولار الأمريكي كما هو بدون تحويل إلى دينار ليبي.</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- التحذيرات -->
            @if(!empty($warnings))
                <div class="warning-box">
                    <h6><i class="fas fa-exclamation-triangle text-warning me-2"></i>تحذيرات قبل الاعتماد:</h6>
                    <ul class="mb-0">
                        @foreach($warnings as $warning)
                            <li>{{ $warning }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- ملخص الإجماليات -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="text-center mb-3" style="color: #28a745;">
                        <i class="fas fa-calculator me-2"></i>ملخص الإجماليات
                    </h5>
                    
                    <!-- التفصيل بالعملات -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white py-2">
                                    <h6 class="mb-0">
                                        <i class="fas fa-money-bill-wave me-2"></i>إجماليات بالدينار الليبي (LYD)
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @php
                                        $lydTotals = [
                                            'base_salary' => 0,
                                            'total_allowances' => 0,
                                            'total_penalties' => 0,
                                            'total_advances' => 0,
                                            'total_bonuses' => 0,
                                            'total_meal_allowance' => 0,
                                            'net_salary' => 0
                                        ];
                                        
                                        foreach($payrollData as $data) {
                                            if($data['excluded_from_payroll'] ?? false) continue;
                                            $meal = \App\Support\MealAllowanceAmounts::fromRow($data);
                                            if (($data['currency'] ?? 'LYD') === 'LYD') {
                                                $lydTotals['base_salary'] += $data['base_salary'] ?? 0;
                                                $lydTotals['total_allowances'] += $data['total_allowances'] ?? 0;
                                                $lydTotals['total_penalties'] += $data['total_penalties'] ?? 0;
                                                $lydTotals['total_advances'] += $data['total_advances'] ?? 0;
                                                $lydTotals['total_bonuses'] += $data['total_bonuses'] ?? 0;
                                                $lydTotals['total_meal_allowance'] += $meal['lyd'];
                                                $lydTotals['net_salary'] += $data['net_salary'] ?? 0;
                                            } elseif ($meal['separate']) {
                                                $lydTotals['total_meal_allowance'] += $meal['lyd'];
                                                $lydTotals['net_salary'] += $meal['lyd'];
                                            }
                                        }
                                    @endphp
                                    
                                    @foreach(['base_salary' => 'المرتبات الأساسية', 'total_allowances' => 'العلاوات', 'total_penalties' => 'الخصومات', 'total_advances' => 'خصم السلف', 'total_bonuses' => 'المكافآت', 'total_meal_allowance' => '🥘 بدل الإعاشة', 'net_salary' => 'المرتبات النهائية'] as $key => $label)
                                        @if($lydTotals[$key] != 0)
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>{{ $label }}:</span>
                                            <strong class="text-primary">
                                                {{ number_format($lydTotals[$key], 2) }} LYD
                                            </strong>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white py-2">
                                    <h6 class="mb-0">
                                        <i class="fas fa-dollar-sign me-2"></i>إجماليات بالدولار الأمريكي (USD)
                                    </h6>
                                    @if(!is_null($exchangeRate) && $exchangeRate > 0)
                                        <small>سعر الصرف: {{ number_format($exchangeRate, 2) }} LYD/USD</small>
                                    @else
                                        <small class="text-warning">⚠️ لا يوجد سعر صرف للتحويل</small>
                                    @endif
                                </div>
                                <div class="card-body">
                                    @php
                                        $usdTotals = [
                                            'base_salary' => 0,
                                            'total_allowances' => 0,
                                            'total_penalties' => 0,
                                            'total_advances' => 0,
                                            'total_bonuses' => 0,
                                            'total_meal_allowance' => 0,
                                            'net_salary' => 0
                                        ];
                                        
                                        foreach($payrollData as $data) {
                                            if(($data['excluded_from_payroll'] ?? false) || $data['currency'] !== 'USD') continue;
                                            
                                            $usdTotals['base_salary'] += $data['base_salary'] ?? 0;
                                            $usdTotals['total_allowances'] += $data['total_allowances'] ?? 0;
                                            $usdTotals['total_penalties'] += $data['total_penalties'] ?? 0;
                                            $usdTotals['total_advances'] += $data['total_advances'] ?? 0;
                                            $usdTotals['total_bonuses'] += $data['total_bonuses'] ?? 0;
                                            $meal = \App\Support\MealAllowanceAmounts::fromRow($data);
                                            if (!$meal['separate']) {
                                                $usdTotals['total_meal_allowance'] += $meal['usd'];
                                            }
                                            $usdTotals['net_salary'] += $data['net_salary'] ?? 0;
                                        }
                                    @endphp
                                    
                                    @foreach(['base_salary' => 'المرتبات الأساسية', 'total_allowances' => 'العلاوات', 'total_penalties' => 'الخصومات', 'total_advances' => 'خصم السلف', 'total_bonuses' => 'المكافآت', 'total_meal_allowance' => '🥘 بدل الإعاشة', 'net_salary' => 'المرتبات النهائية'] as $key => $label)
                                        @if($usdTotals[$key] != 0)
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>{{ $label }}:</span>
                                            <div class="text-end">
                                                <strong class="text-success">
                                                    {{ number_format($usdTotals[$key], 2) }} USD
                                                </strong>
                                                @if(!is_null($exchangeRate) && $exchangeRate > 0 && $key != 'total_meal_allowance')
                                                <br>
                                                <small class="text-muted">
                                                    ({{ number_format($usdTotals[$key] * $exchangeRate, 2) }} LYD)
                                                </small>
                                                @elseif(!is_null($exchangeRate) && $exchangeRate > 0 && $key == 'total_meal_allowance')
                                                <br>
                                                <small class="text-muted">
                                                    ({{ number_format($usdTotals[$key] * $exchangeRate, 2) }} LYD)
                                                </small>
                                                @else
                                                <br>
                                                <small class="text-warning">
                                                    ⚠️ لا يوجد سعر صرف للتحويل
                                                </small>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- الإجمالي الكلي بالدينار -->
                    <div class="alert alert-success text-center">
                        <h5 class="mb-1">
                            <i class="fas fa-chart-line me-2"></i>الإجمالي الكلي بالدينار الليبي (LYD)
                        </h5>
                        <h4 class="mb-0" style="color: #1b5e20;">
                            {{ number_format($totals['net_salary'], 2) }} LYD
                        </h4>
                        @if(!is_null($exchangeRate) && $exchangeRate > 0)
                        <small>
                            (باستخدام سعر صرف: {{ number_format($exchangeRate, 2) }} LYD/USD)
                        </small>
                        @endif
                    </div>
                    
                    <!-- الجدول الكلي -->
                    <!-- الجدول الكلي - عرض منفصل للعملات -->
<div class="table-responsive">
    <table class="table table-bordered text-center">
        <thead class="table-light">
            <tr>
                <th rowspan="2">البند</th>
                <th colspan="2" class="bg-primary text-white">الدينار الليبي (LYD)</th>
                @if($currencyDetails['USD']['count'] > 0)
                <th colspan="2" class="bg-success text-white">الدولار الأمريكي (USD)</th>
                @endif
                <th rowspan="1" class="bg-dark text-white">الملاحظات</th>
            </tr>
            <tr>
                <th>القيمة</th>
                <th>التحويل (إن وجد)</th>
                @if($currencyDetails['USD']['count'] > 0)
                <th>القيمة</th>
                <th>التحويل إلى LYD</th>
                @endif
            </tr>
        </thead>
        <tbody>
            <!-- المرتب الأساسي -->
            <tr>
                <td class="fw-bold">المرتب الأساسي</td>
                <td>{{ number_format($lydTotals['base_salary'], 2) }} LYD</td>
                <td>—</td>
                @if($currencyDetails['USD']['count'] > 0)
                <td>{{ number_format($usdTotals['base_salary'], 2) }} USD</td>
                <td>
                    @if(!is_null($exchangeRate) && $exchangeRate > 0)
                        {{ number_format($usdTotals['base_salary'] * $exchangeRate, 2) }} LYD
                    @else
                        <span class="text-warning">⚠️ بدون تحويل</span>
                    @endif
                </td>
                @endif
                
            </tr>
            
            <!-- الخصومات -->
            @if($lydTotals['total_penalties'] > 0 || ($currencyDetails['USD']['count'] > 0 && $usdTotals['total_penalties'] > 0))
            <tr>
                <td class="fw-bold">الخصومات</td>
                <td class="text-danger">{{ number_format($lydTotals['total_penalties'], 2) }} LYD</td>
                <td>—</td>
                @if($currencyDetails['USD']['count'] > 0)
                <td class="text-danger">{{ number_format($usdTotals['total_penalties'], 2) }} USD</td>
                <td>
                    @if(!is_null($exchangeRate) && $exchangeRate > 0)
                        <span class="text-danger">{{ number_format($usdTotals['total_penalties'] * $exchangeRate, 2) }} LYD</span>
                    @else
                        <span class="text-warning">⚠️ بدون تحويل</span>
                    @endif
                </td>
                @endif
                
            </tr>
            @endif
            
            <!-- المكافآت -->
            @if($lydTotals['total_bonuses'] > 0 || ($currencyDetails['USD']['count'] > 0 && $usdTotals['total_bonuses'] > 0))
            <tr>
                <td class="fw-bold">المكافآت</td>
                <td class="text-success">{{ number_format($lydTotals['total_bonuses'], 2) }} LYD</td>
                <td>—</td>
                @if($currencyDetails['USD']['count'] > 0)
                <td class="text-success">{{ number_format($usdTotals['total_bonuses'], 2) }} USD</td>
                <td>
                    @if(!is_null($exchangeRate) && $exchangeRate > 0)
                        {{ number_format($usdTotals['total_bonuses'] * $exchangeRate, 2) }} LYD
                    @else
                        <span class="text-warning">⚠️ بدون تحويل</span>
                    @endif
                </td>
                @endif
                
            </tr>
            @endif
            
            <!-- بدل الإعاشة -->
            @if($lydTotals['total_meal_allowance'] > 0 || ($currencyDetails['USD']['count'] > 0 && $usdTotals['total_meal_allowance'] > 0))
            <tr>
                <td class="fw-bold">🥘 بدل الإعاشة</td>
                <td class="text-success">{{ number_format($lydTotals['total_meal_allowance'], 2) }} LYD</td>
                <td>—</td>
                @if($currencyDetails['USD']['count'] > 0)
                <td class="text-success">{{ number_format($usdTotals['total_meal_allowance'], 2) }} USD</td>
                <td>
                    @if(!is_null($exchangeRate) && $exchangeRate > 0)
                        {{ number_format($usdTotals['total_meal_allowance'] * $exchangeRate, 2) }} LYD
                    @else
                        <span class="text-warning">⚠️ بدون تحويل</span>
                    @endif
                </td>
                @endif
            
            </tr>
            @endif
            
            <!-- الصافي -->
            <tr class="table-success">
                <td class="fw-bold" style="font-size: 1.1rem;">الصافي</td>
                <td class="fw-bold" style="font-size: 1.1rem;">{{ number_format($lydTotals['net_salary'], 2) }} LYD</td>
                <td>—</td>
                @if($currencyDetails['USD']['count'] > 0)
                <td class="fw-bold" style="font-size: 1.1rem;">{{ number_format($usdTotals['net_salary'], 2) }} USD</td>
                <td>
                    @if(!is_null($exchangeRate) && $exchangeRate > 0)
                        <strong>{{ number_format($usdTotals['net_salary'] * $exchangeRate, 2) }} LYD</strong>
                    @else
                        <span class="text-warning fw-bold">⚠️ بدون تحويل</span>
                    @endif
                </td>
                @endif
                <td>
                    @if(!is_null($exchangeRate) && $exchangeRate > 0 && $currencyDetails['USD']['count'] > 0)
                        <strong>الإجمالي الكلي: {{ number_format($totals['net_salary'], 2) }} LYD</strong>
                    @elseif($currencyDetails['USD']['count'] > 0 && is_null($exchangeRate))
                        <span class="text-danger">⚠️ ___</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</div>
                </div>
            </div>

            <!-- تفاصيل الموظفين -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="text-center mb-3">
                        <i class="fas fa-users me-2"></i>تفاصيل الموظفين ({{ count($payrollData) }})
                    </h5>
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm table-hover DataTable">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>#</th>
                                    <th>اسم الموظف</th>
                                    <th>القسم</th>
                                    <th>الحالة</th>
                                    <th>العملة</th>
                                    <th>أيام الحضور</th>
                                    <th>الراتب الأساسي</th>
                                    <th>الخصومات</th>
                                    <th>المكافآت</th>
                                    <th>🥘 بدل الإعاشة</th>
                                    <th>الصافي (العملة الأصلية)</th>
                                    <th>الصافي (LYD)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payrollData as $index => $emp)
                                @php
                                    $netSalaryInLyd = 0;
                                    $hasExchangeRate = !is_null($exchangeRate) && $exchangeRate > 0;
                                    $mealRow = \App\Support\MealAllowanceAmounts::fromRow($emp);
                                    $mealAllowance = $mealRow['separate'] ? $mealRow['lyd'] : ($emp['meal_allowance'] ?? 0);
                                    $mealAllowanceInLyd = $mealRow['separate'] ? $mealRow['lyd'] : 0;
                                    
                                    if ($emp['currency'] === 'USD' && $hasExchangeRate) {
                                        $netSalaryInLyd = $emp['net_salary'] * $exchangeRate;
                                        if (!$mealRow['separate']) {
                                            $mealAllowanceInLyd = $mealAllowance * $exchangeRate;
                                        }
                                    } elseif ($emp['currency'] === 'LYD') {
                                        $netSalaryInLyd = $emp['net_salary'];
                                        $mealAllowanceInLyd = $mealAllowance;
                                    } elseif ($mealRow['separate']) {
                                        $mealAllowanceInLyd = $mealRow['lyd'];
                                    }
                                @endphp
                                <tr class="employee-row">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $emp['employee_name'] }}</td>
                                    <td>{{ $emp['department_name'] ?? '---' }}</td>
                                    <td>
                                        @if($emp['excluded_from_payroll'] ?? false)
                                            <span class="badge bg-danger">ممنوع</span>
                                        @elseif($emp['is_active'])
                                            <span class="badge bg-success">نشط</span>
                                        @else
                                            <span class="badge bg-secondary">غير نشط</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $emp['currency'] === 'USD' ? 'success' : 'primary' }}">
                                            {{ $emp['currency'] }}
                                        </span>
                                    </td>
                                    <td>{{ $emp['actual_working_days'] ?? 0 }}</td>
                                    <td>
                                        {{ number_format($emp['base_salary'], 2) }} {{ $emp['currency'] }}
                                        @if($emp['currency'] === 'USD' && $hasExchangeRate)
                                            <br>
                                            <small class="text-muted">
                                                ({{ number_format($emp['base_salary'] * $exchangeRate, 2) }} LYD)
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ number_format($emp['total_penalties'], 2) }} {{ $emp['currency'] }}
                                        @if($emp['currency'] === 'USD' && $emp['total_penalties'] > 0 && $hasExchangeRate)
                                            <br>
                                            <small class="text-muted">
                                                ({{ number_format($emp['total_penalties'] * $exchangeRate, 2) }} LYD)
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ number_format($emp['total_bonuses'], 2) }} {{ $emp['currency'] }}
                                        @if($emp['currency'] === 'USD' && $emp['total_bonuses'] > 0 && $hasExchangeRate)
                                            <br>
                                            <small class="text-muted">
                                                ({{ number_format($emp['total_bonuses'] * $exchangeRate, 2) }} LYD)
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($mealAllowance > 0)
                                            <strong class="text-success">
                                                {{ number_format($mealAllowance, 2) }} {{ $mealRow['separate'] || $emp['currency'] !== 'USD' ? 'LYD' : $emp['currency'] }}
                                            </strong>
                                            @if($emp['currency'] === 'USD' && !$mealRow['separate'] && $hasExchangeRate)
                                                <br>
                                                <small class="text-muted">
                                                    ({{ number_format($mealAllowanceInLyd, 2) }} LYD)
                                                </small>
                                            @endif
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold">
                                        {{ number_format($emp['net_salary'], 2) }} {{ $emp['currency'] }}
                                    </td>
                                    <td class="fw-bold" style="color: #c62828;">
                                        @if($emp['currency'] === 'USD' && !$hasExchangeRate && $emp['net_salary'] > 0)
                                            <span class="text-warning">⚠️ بدون تحويل</span>
                                        @else
                                            {{ number_format($netSalaryInLyd, 2) }} LYD
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- نموذج الاعتماد -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">الاعتماد النهائي</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('payroll.approval.store') }}" method="POST" id="approvalForm">
                                @csrf
                                <input type="hidden" name="project_id" value="{{ $project->id }}">
                                <input type="hidden" name="month" value="{{ $month }}">
                                
                                <div class="mb-3">
                                    <label for="notes" class="form-label">ملاحظات (اختياري)</label>
                                    <textarea name="notes" id="notes" class="form-control" rows="2" 
                                              placeholder="أي ملاحظات إضافية عن الاعتماد..."></textarea>
                                </div>
                                
                                <div class="alert alert-warning">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                                        </div>
                                        <div class="col">
                                            <strong>تنبيه هام قبل الاعتماد:</strong>
                                            <ul class="mb-0 mt-2">
                                                <li>بعد الاعتماد، لا يمكن تعديل أي بيانات مرتبطة بهذا الشهر لهذا المشروع.</li>
                                                <li>سيتم حفظ نسخة كاملة من جميع البيانات (سكرين شوت).</li>
                                                <li>
                                                    @if(!is_null($exchangeRate) && $exchangeRate > 0)
                                                        سيتم استخدام سعر الصرف: <strong>{{ number_format($exchangeRate, 2) }} LYD/USD</strong>
                                                    @else
                                                        <span class="text-danger">⚠️ سيتم حفظ الدولار الأمريكي كما هو بدون تحويل</span>
                                                    @endif
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center">
                                    <button type="button" class="btn btn-secondary btn-lg me-3 no-print" 
                                            onclick="window.history.back()">
                                        <i class="fas fa-arrow-right me-2"></i>رجوع
                                    </button>
                                    
                                    <button type="submit" class="btn btn-success btn-lg" 
                                            onclick="return confirmApproval()">
                                        <i class="fas fa-check-circle me-2"></i>اعتماد نهائي
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmApproval() {
    @if(!is_null($exchangeRate) && $exchangeRate > 0)
        var exchangeRateMessage = `سعر الصرف: {{ number_format($exchangeRate, 2) }} LYD/USD`;
    @else
        var exchangeRateMessage = `⚠️ تحذير: لا يوجد سعر صرف محدد\n   سيتم حفظ الدولار الأمريكي كما هو بدون تحويل`;
    @endif
    
    return confirm(`⚠️ تأكيد الاعتماد النهائي ⚠️\n\n` +
                   `المشروع: {{ $project->name }}\n` +
                   `الشهر: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}\n\n` +
                   `${exchangeRateMessage}\n\n` +
                   `سيتم:\n` +
                   `1. حفظ جميع بيانات المرتبات للرجوع التاريخي\n` +
                   `2. حفظ نسخة كاملة (سكرين شوت) لكل موظف\n` +
                   `3. حفظ سعر الصرف المستخدم\n` +
                   `4. منع أي تعديلات على بيانات هذا الشهر\n` +
                   `5. لا يمكن الرجوع بعد الاعتماد\n\n` +
                   `هل أنت متأكد من رغبتك في الاعتماد؟`);
}
</script>

@endsection