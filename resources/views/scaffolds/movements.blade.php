{{-- resources/views/scaffolds/movements.blade.php --}}
@extends('layouts.app')

@section('title', 'سجل الحركات')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">📜 سجل حركات: {{ $scaffold->name }}</h5>
                <small>الكود: {{ $scaffold->code }} | النوع: {{ $scaffold->isScaffold() ? 'سقالة' : 'جاكة/اخرى' }}</small>
            </div>
            <div>
                <button onclick="printReport()" class="btn btn-light btn-sm me-2">
                    <i class="fas fa-print me-1"></i> طباعة التقرير
                </button>
                <a href="{{ route('scaffolds.index') }}" class="btn btn-light btn-sm">🔙 رجوع</a>
            </div>
        </div>
        
        <div class="card-body">
            @php
                // ترتيب الحركات من الأحدث إلى الأقدم
                $sortedMovements = $movements->sortByDesc('movement_date');
                
                // حساب أرصدة كل مخزن
                $projectBalances = [];
                $ascMovements = $movements->sortBy('movement_date');
                
                foreach ($ascMovements as $movement) {
                    if ($movement->movement_type == 'in' && $movement->toProject) {
                        $projectName = $movement->toProject->name;
                        $projectBalances[$projectName] = $movement->balance_after;
                    } elseif ($movement->movement_type == 'out' && $movement->fromProject) {
                        $projectName = $movement->fromProject->name;
                        $projectBalances[$projectName] = $movement->balance_after;
                    }
                }
                
                $totalBalance = array_sum($projectBalances);
                $totalIn = $ascMovements->where('movement_type', 'in')->sum('quantity');
                $totalOut = $ascMovements->where('movement_type', 'out')->sum('quantity');
                $totalMovements = $sortedMovements->count();
            @endphp

            {{-- فلتر البحث --}}
            <div class="card mb-4 border-0 shadow-sm" style="background: #f8f9fa;">
                <div class="card-body">
                    <form method="GET" action="{{ route('scaffolds.movements', $scaffold->id) }}" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">📅 من تاريخ</label>
                            <input type="date" name="from_date" class="form-control" 
                                   value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">📅 إلى تاريخ</label>
                            <input type="date" name="to_date" class="form-control" 
                                   value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">🏗️ المشروع</label>
                            <select name="project_id" class="form-select">
                                <option value="">جميع المشاريع</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" 
                                        {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i> بحث
                                </button>
                                <a href="{{ route('scaffolds.movements', $scaffold->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-undo me-1"></i> إعادة تعيين
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- كروت الإجماليات --}}
            @if($sortedMovements->count() > 0)
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="card bg-success text-white shadow-sm text-center p-2">
                        <div class="card-body p-2">
                            <h6 class="mb-0">📥 إجمالي الوارد</h6>
                            <h4 class="mb-0 fw-bold">{{ number_format($totalIn) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card bg-danger text-white shadow-sm text-center p-2">
                        <div class="card-body p-2">
                            <h6 class="mb-0">📤 إجمالي المنصرف</h6>
                            <h4 class="mb-0 fw-bold">{{ number_format($totalOut) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card bg-primary text-white shadow-sm text-center p-2">
                        <div class="card-body p-2">
                            <h6 class="mb-0">📊 الرصيد الكلي</h6>
                            <h4 class="mb-0 fw-bold">{{ number_format($totalBalance) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card bg-dark text-white shadow-sm text-center p-2">
                        <div class="card-body p-2">
                            <h6 class="mb-0">📋 عدد الحركات</h6>
                            <h4 class="mb-0 fw-bold">{{ $totalMovements }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- تفاصيل الرصيد حسب المخازن --}}
            @if($sortedMovements->count() > 0 && count($projectBalances) > 0)
            <div class="card mb-4 border-0 shadow-sm" style="background: #f0f8ff; border: 1px solid #d1ecf1; border-radius: 12px;">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <h6 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-warehouse me-2 text-primary"></i>
                                📦 تفاصيل الرصيد:
                            </h6>
                        </div>
                        <div class="col-md-10">
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                @foreach($projectBalances as $projectName => $balance)
                                    <div class="d-flex align-items-center gap-2 px-3 py-1 rounded-3" style="background: white; border-right: 3px solid #007bff;">
                                        <span class="fw-bold" style="font-size: 14px;">🏗️ {{ $projectName }}</span>
                                        <span class="badge bg-primary fs-6 px-3 py-2">{{ number_format($balance) }}</span>
                                    </div>
                                @endforeach
                                <div class="d-flex align-items-center gap-2 px-3 py-1 rounded-3" style="background: #e8f5e9; border-right: 3px solid #28a745;">
                                    <span class="fw-bold" style="font-size: 14px;">📊 الإجمالي</span>
                                    <span class="badge bg-success fs-6 px-3 py-2">{{ number_format($totalBalance) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- جدول الحركات --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="movementsTable">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">التاريخ</th>
                            <th class="text-center">نوع الحركة</th>
                            <th class="text-center">من مشروع</th>
                            <th class="text-center">إلى مشروع</th>
                            <th class="text-center">الكمية</th>
                            <th class="text-center">الرصيد قبل</th>
                            <th class="text-center">الرصيد بعد</th>
                            <th class="text-center">السبب</th>
                            <th class="text-center">المسلّم</th>
                            <th class="text-center">المستلِم</th>
                            <th class="text-center">بواسطة</th>
                            <th class="text-center">طباعة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sortedMovements as $index => $movement)
                        <tr data-movement-id="{{ $movement->id }}" data-type="{{ $movement->movement_type }}" data-quantity="{{ $movement->quantity }}" data-date="{{ $movement->movement_date->format('Y-m-d') }}">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $movement->movement_date->format('Y-m-d') }}</td>
                            <td>
                                @switch($movement->movement_type)
                                    @case('in') <span class="badge bg-success">✅ وارد</span> @break
                                    @case('out') <span class="badge bg-danger">📤 منصرف</span> @break
                                    @default <span class="badge bg-secondary">✏️ تعديل</span>
                                @endswitch
                            </td>
                            <td>{{ $movement->fromProject?->name ?? '-' }}</td>
                            <td>{{ $movement->toProject?->name ?? '-' }}</td>
                            <td class="fw-bold">{{ number_format($movement->quantity) }}</td>
                            <td>{{ number_format($movement->balance_before) }}</td>
                            <td>{{ number_format($movement->balance_after) }}</td>
                            <td>{{ Str::limit($movement->reason, 50) ?? '-' }}</td>
                            <td>
                                @if($movement->movement_type == 'out')
                                    {{ $movement->receiver_name ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($movement->movement_type == 'in')
                                    {{ $movement->receiver_name ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $movement->createdBy?->name ?? '-' }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary btn-print-voucher" 
                                        onclick="printVoucher({{ $movement->id }})" 
                                        title="طباعة الإذن">
                                    <i class="fas fa-print"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="13" class="text-center text-muted">📭 لا توجد حركات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- إظهار عدد النتائج --}}
            @if($sortedMovements->count() > 0)
            <div class="mt-3 text-muted">
                <i class="fas fa-info-circle me-1"></i>
                عرض {{ $sortedMovements->count() }} حركة
                @if(request('from_date') || request('to_date') || request('project_id'))
                    (مفلترة)
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .btn-print-voucher {
        transition: all 0.3s ease;
        padding: 4px 8px;
        font-size: 12px;
    }
    
    .btn-print-voucher:hover {
        transform: scale(1.15);
        box-shadow: 0 2px 12px rgba(0,123,255,0.4);
    }
    
    #movementsTable td:last-child {
        min-width: 60px;
        width: 60px;
    }
    
    @media print {
        .btn-print-voucher {
            display: none !important;
        }
    }
</style>

<script>
    // ============================================================
    //  البيانات
    // ============================================================
    const companyData = {
        name: "{{ config('app.company_name', 'شركة القمم العالية') }}",
        phone: "{{ config('app.company_phone', '') }}",
        email: "{{ config('app.company_email', '') }}",
        address: "{{ config('app.company_address', '') }}",
        logo: "{{ asset('img/logoo.jpg') }}"
    };
    
    const scaffoldData = {
        name: "{{ $scaffold->name }}",
        code: "{{ $scaffold->code }}",
        type: "{{ $scaffold->isScaffold() ? 'سقالة' : 'جاكة/اخرى' }}"
    };
    
    const movementsData = {
        totalIn: {{ $totalIn }},
        totalOut: {{ $totalOut }},
        totalBalance: {{ $totalBalance }},
        totalMovements: {{ $totalMovements }},
        projectBalances: @json($projectBalances),
        hasData: {{ $sortedMovements->count() > 0 ? 'true' : 'false' }}
    };

    // ============================================================
    //  دوال مساعدة
    // ============================================================
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    // ============================================================
    //  دالة طباعة التقرير الكامل
    // ============================================================
    let printWindow = null;

    function printReport() {
        if (printWindow && !printWindow.closed) {
            printWindow.focus();
            return;
        }

        const table = document.getElementById('movementsTable');
        const tbody = table.querySelector('tbody');
        const hasData = tbody && tbody.querySelectorAll('tr').length > 0 && 
                       !tbody.querySelector('tr').textContent.includes('لا توجد حركات');

        let projectBalancesHtml = '';
        if (movementsData.projectBalances && Object.keys(movementsData.projectBalances).length > 0) {
            projectBalancesHtml = `
                <div class="print-project-balances">
                    <span class="label-title">📦 تفاصيل الرصيد حسب المخازن:</span>
            `;
            for (const [projectName, balance] of Object.entries(movementsData.projectBalances)) {
                projectBalancesHtml += `
                    <div class="project-item">
                        <span class="p-name">🏗️ ${projectName}</span>
                        <span class="p-balance">${formatNumber(balance)}</span>
                    </div>
                `;
            }
            projectBalancesHtml += `
                    <div class="total-item">
                        📊 الإجمالي الكلي: ${formatNumber(movementsData.totalBalance)}
                    </div>
                </div>
            `;
        }

        let tableRows = '';
        if (hasData) {
            const rows = tbody.querySelectorAll('tr');
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length > 0) {
                    let rowHtml = '<tr>';
                    for (let i = 0; i < 12 && i < cells.length; i++) {
                        let content = cells[i].innerHTML;
                        content = content.replace(/badge bg-success/g, 'badge-print badge-print-success');
                        content = content.replace(/badge bg-danger/g, 'badge-print badge-print-danger');
                        content = content.replace(/badge bg-secondary/g, 'badge-print badge-print-secondary');
                        content = content.replace(/<i[^>]*><\/i>/g, '');
                        rowHtml += `<td>${content}</td>`;
                    }
                    rowHtml += '</tr>';
                    tableRows += rowHtml;
                }
            });
        } else {
            tableRows = `<tr><td colspan="12" style="text-align:center;padding:20px;color:#999;">📭 لا توجد حركات</td></tr>`;
        }

        const printContent = `
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير حركات - ${scaffoldData.name}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Tahoma', 'Arial', sans-serif;
            background: white;
            padding: 30px 40px;
            direction: rtl;
            color: #333;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 100px;
            opacity: 0.04;
            color: #000;
            pointer-events: none;
            z-index: -1;
            white-space: nowrap;
        }
        .print-header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #1a1a2e;
            padding-bottom: 15px;
        }
        .print-header .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        .print-header img {
            max-height: 70px;
        }
        .print-header .company-info {
            text-align: right;
        }
        .print-header .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #1a1a2e;
            margin: 0;
        }
        .print-header .company-details {
            color: #666;
            font-size: 13px;
            margin-top: 3px;
        }
        .print-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 15px 0 5px;
            color: #1a1a2e;
        }
        .print-subtitle {
            text-align: center;
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
        }
        .print-summary {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 0 0 15px;
            padding: 12px 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            flex-wrap: wrap;
        }
        .print-summary-item {
            text-align: center;
            min-width: 100px;
        }
        .print-summary-item .label {
            font-size: 11px;
            color: #666;
        }
        .print-summary-item .value {
            font-size: 16px;
            font-weight: bold;
        }
        .value-success { color: #28a745 !important; }
        .value-danger { color: #dc3545 !important; }
        .value-primary { color: #007bff !important; }
        .value-dark { color: #1a1a2e !important; }
        .print-project-balances {
            margin: 15px 0 20px;
            padding: 12px 20px;
            background: #f0f8ff !important;
            border-radius: 8px;
            border: 1px solid #d1ecf1;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        .print-project-balances .label-title {
            font-weight: bold;
            color: #1a1a2e;
            font-size: 14px;
        }
        .print-project-balances .project-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            padding: 4px 12px;
            background: white;
            border-radius: 5px;
            border-right: 3px solid #007bff;
        }
        .print-project-balances .project-item .p-name {
            font-weight: bold;
            color: #1a1a2e;
        }
        .print-project-balances .project-item .p-balance {
            color: #007bff;
            font-weight: bold;
        }
        .print-project-balances .total-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: bold;
            color: #28a745;
            padding: 4px 12px;
            background: #e8f5e9;
            border-radius: 5px;
            border-right: 3px solid #28a745;
        }
        .print-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 11px;
        }
        .print-table th {
            background: #1a1a2e !important;
            color: white !important;
            padding: 8px 6px;
            border: 1px solid #333;
            text-align: center;
            font-weight: bold;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .print-table td {
            padding: 6px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .print-table tr:nth-child(even) {
            background: #f8f9fa;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .badge-print {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-print-success {
            background: #28a745 !important;
            color: white !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .badge-print-danger {
            background: #dc3545 !important;
            color: white !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .badge-print-secondary {
            background: #6c757d !important;
            color: white !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .print-footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px solid #1a1a2e;
            text-align: center;
            font-size: 11px;
            color: #666;
        }
        .print-footer .signatures {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }
        .print-footer .signature-item {
            text-align: center;
            min-width: 120px;
        }
        .print-footer .signature-line {
            width: 120px;
            border-top: 1px solid #333;
            margin: 25px auto 5px;
        }
        .print-footer .signature-label {
            font-size: 12px;
            color: #333;
        }
        .print-footer .print-info {
            margin-top: 15px;
            font-size: 10px;
            color: #999;
        }
        @page {
            margin: 15mm 10mm 15mm 10mm;
            size: A4 portrait;
        }
        @media print {
            body { padding: 20px 30px; }
        }
    </style>
</head>
<body>
    <div class="watermark">${companyData.name}</div>
    
    <div class="print-header">
        <div class="logo-container">
            <img src="${companyData.logo}" alt="شعار الشركة" onerror="this.style.display='none'">
            <div class="company-info">
                <div class="company-name">${companyData.name}</div>
                <div class="company-details">
                    ${companyData.phone ? `📞 ${companyData.phone}` : ''}
                    ${companyData.email ? ` | 📧 ${companyData.email}` : ''}
                    ${companyData.address ? ` | 📍 ${companyData.address}` : ''}
                </div>
            </div>
        </div>
    </div>
    
    <div class="print-title">📜 تقرير حركات: ${scaffoldData.name}</div>
    <div class="print-subtitle">
        الكود: ${scaffoldData.code} | النوع: ${scaffoldData.type} | 
        تاريخ التقرير: ${new Date().toLocaleDateString('ar-EG')}
    </div>
    
    <div class="print-summary">
        <div class="print-summary-item">
            <div class="label">📥 إجمالي الوارد</div>
            <div class="value value-success">${formatNumber(movementsData.totalIn)}</div>
        </div>
        <div class="print-summary-item">
            <div class="label">📤 إجمالي المنصرف</div>
            <div class="value value-danger">${formatNumber(movementsData.totalOut)}</div>
        </div>
        <div class="print-summary-item">
            <div class="label">📊 الرصيد الكلي</div>
            <div class="value value-primary">${formatNumber(movementsData.totalBalance)}</div>
        </div>
        <div class="print-summary-item">
            <div class="label">📋 عدد الحركات</div>
            <div class="value value-dark">${movementsData.totalMovements}</div>
        </div>
    </div>
    
    ${projectBalancesHtml}
    
    <table class="print-table">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:10%;">التاريخ</th>
                <th style="width:10%;">نوع الحركة</th>
                <th style="width:12%;">من مشروع</th>
                <th style="width:12%;">إلى مشروع</th>
                <th style="width:8%;">الكمية</th>
                <th style="width:8%;">الرصيد قبل</th>
                <th style="width:8%;">الرصيد بعد</th>
                <th style="width:12%;">السبب</th>
                <th style="width:8%;">المسلّم</th>
                <th style="width:8%;">المستلِم</th>
                <th style="width:8%;">بواسطة</th>
            </tr>
        </thead>
        <tbody>
            ${tableRows}
        </tbody>
    </table>
    
    <div class="print-footer">
        <div class="signatures">
            <div class="signature-item">
                <div class="signature-line"></div>
                <div class="signature-label">المسلّم</div>
            </div>
            <div class="signature-item">
                <div class="signature-line"></div>
                <div class="signature-label">المستلِم</div>
            </div>
            <div class="signature-item">
                <div class="signature-line"></div>
                <div class="signature-label">مدير المخازن</div>
            </div>
            <div class="signature-item">
                <div class="signature-line"></div>
                <div class="signature-label">المدير العام</div>
            </div>
        </div>
        <div class="print-info">
            تم الطباعة بواسطة: {{ auth()->user()->name ?? 'غير محدد' }} | 
            التاريخ: {{ now()->format('Y-m-d H:i:s') }}
            <br>
            هذا التقرير صادر عن نظام إدارة المعدات - نسخة ${new Date().getFullYear()}
        </div>
    </div>
    
    <script>
        let printTimer = null;
        let isClosed = false;
        
        function safeClose() {
            if (isClosed) return;
            isClosed = true;
            try {
                if (printTimer) {
                    clearTimeout(printTimer);
                    printTimer = null;
                }
                window.close();
            } catch(e) {}
        }
        
        window.onload = function() {
            setTimeout(function() {
                try {
                    window.print();
                } catch(e) {
                    printTimer = setTimeout(safeClose, 2000);
                }
            }, 500);
            
            window.onafterprint = function() {
                printTimer = setTimeout(safeClose, 1000);
            };
            
            printTimer = setTimeout(function() {
                if (!isClosed) safeClose();
            }, 15000);
        };
        
        window.onbeforeunload = function() {
            if (printTimer) {
                clearTimeout(printTimer);
                printTimer = null;
            }
        };
    <\/script>
</body>
</html>
        `;

        printWindow = window.open('', '_blank', 'width=1100,height=800');
        if (printWindow) {
            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.focus();
        } else {
            alert('الرجاء السماح بالنوافذ المنبثقة لطباعة التقرير');
        }
    }

    // ============================================================
    //  دالة طباعة إذن الصرف / الإستلام (ذكية - تبحث عن الحركة المقابلة)
    // ============================================================
    function printVoucher(movementId) {
        const row = document.querySelector(`button[onclick="printVoucher(${movementId})"]`).closest('tr');
        const cells = row.querySelectorAll('td');
        
        const currentMovement = {
            id: movementId,
            date: cells[1].textContent.trim(),
            type: cells[2].textContent.trim().includes('وارد') ? 'in' : 'out',
            typeLabel: cells[2].textContent.trim(),
            fromProject: cells[3].textContent.trim(),
            toProject: cells[4].textContent.trim(),
            quantity: cells[5].textContent.trim(),
            balanceBefore: cells[6].textContent.trim(),
            balanceAfter: cells[7].textContent.trim(),
            reason: cells[8].textContent.trim(),
            receiver: cells[10].textContent.trim() !== '-' ? cells[10].textContent.trim() : cells[9].textContent.trim(),
            createdBy: cells[11].textContent.trim()
        };

        // ============================================================
        //  البحث عن الحركة المقابلة (الصرف يقابل الاستلام والعكس)
        // ============================================================
        let pairedMovement = null;
        const allRows = document.querySelectorAll('#movementsTable tbody tr');
        const currentQuantity = currentMovement.quantity;
        const currentDate = currentMovement.date;
        
        // تجاهل الصفوف التي تحتوي على "لا توجد حركات"
        if (allRows.length > 0 && !allRows[0].textContent.includes('لا توجد حركات')) {
            // البحث عن الحركة المقابلة
            for (let i = 0; i < allRows.length; i++) {
                const rowCells = allRows[i].querySelectorAll('td');
                if (rowCells.length < 12) continue;
                
                const rowType = rowCells[2].textContent.trim().includes('وارد') ? 'in' : 'out';
                const rowQuantity = rowCells[5].textContent.trim();
                const rowDate = rowCells[1].textContent.trim();
                const rowId = parseInt(allRows[i].querySelector('td:first-child').textContent.trim());
                
                // شرط: نفس الكمية، نفس التاريخ، ونوع مختلف
                if (rowQuantity === currentQuantity && rowDate === currentDate && rowType !== currentMovement.type && rowId !== currentMovement.id) {
                    pairedMovement = {
                        id: rowId,
                        type: rowType,
                        typeLabel: rowCells[2].textContent.trim(),
                        fromProject: rowCells[3].textContent.trim(),
                        toProject: rowCells[4].textContent.trim(),
                        quantity: rowQuantity,
                        receiver: rowCells[10].textContent.trim() !== '-' ? rowCells[10].textContent.trim() : rowCells[9].textContent.trim()
                    };
                    break;
                }
            }
        }

        // ============================================================
        //  بناء مسار الحركة الكامل (من - إلى)
        // ============================================================
        let fromText = '';
        let toText = '';
        let isSpecial = false;
        
        if (pairedMovement) {
            // لدينا الحركة المقابلة
            if (currentMovement.type === 'out') {
                // الحركة الحالية صرف → المقابلة استلام
                fromText = currentMovement.fromProject !== '-' ? currentMovement.fromProject : 'غير محدد';
                toText = pairedMovement.toProject !== '-' ? pairedMovement.toProject : 'غير محدد';
            } else {
                // الحركة الحالية استلام → المقابلة صرف
                fromText = pairedMovement.fromProject !== '-' ? pairedMovement.fromProject : 'غير محدد';
                toText = currentMovement.toProject !== '-' ? currentMovement.toProject : 'غير محدد';
            }
        } else {
            // لا توجد حركة مقابلة (رصيد افتتاحي أو منصرف نهائياً)
            isSpecial = true;
            if (currentMovement.type === 'in') {
                fromText = 'رصيد افتتاحي / إضافة';
                toText = currentMovement.toProject !== '-' ? currentMovement.toProject : 'غير محدد';
            } else {
                fromText = currentMovement.fromProject !== '-' ? currentMovement.fromProject : 'غير محدد';
                toText = 'منصرف نهائياً / تالف';
            }
        }

        const isIn = currentMovement.type === 'in';
        const voucherType = isIn ? 'إذن استلام' : 'إذن صرف';
        const voucherColor = isIn ? '#28a745' : '#dc3545';
        
        // تحديد نوع التدفق
        let flowClass = '';
        if (isSpecial) {
            flowClass = 'flow-special';
        } else if (pairedMovement) {
            flowClass = 'flow-paired';
        }

        const movementFlowText = `
            <div class="movement-flow ${flowClass}">
                <div class="flow-item">
                    <span class="flow-label">📤 من:</span>
                    <span class="flow-value ${isSpecial ? 'flow-value-special' : ''}">${fromText}</span>
                </div>
                <div class="flow-arrow">⬇️</div>
                <div class="flow-item">
                    <span class="flow-label">📥 إلى:</span>
                    <span class="flow-value ${isSpecial ? 'flow-value-special' : ''}">${toText}</span>
                </div>
            </div>
        `;

        const printContent = `
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>${voucherType} - ${companyData.name}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Tahoma', 'Arial', sans-serif;
            background: white;
            padding: 30px 40px;
            direction: rtl;
            color: #333;
        }
        @page {
            margin: 15mm;
            size: A4 portrait;
        }
        .voucher-container {
            max-width: 800px;
            margin: 0 auto;
            border: 3px solid #1a1a2e;
            border-radius: 12px;
            padding: 30px;
            background: white;
            position: relative;
            min-height: 700px;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 80px;
            opacity: 0.04;
            color: #000;
            pointer-events: none;
            white-space: nowrap;
            z-index: 0;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #1a1a2e;
            padding-bottom: 20px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 10px;
        }
        .logo-container img {
            max-height: 70px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #1a1a2e;
        }
        .company-details {
            font-size: 13px;
            color: #666;
        }
        .voucher-title {
            font-size: 22px;
            font-weight: bold;
            color: ${voucherColor};
            margin: 15px 0 5px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            border-right: 5px solid ${voucherColor};
            text-align: center;
            position: relative;
            z-index: 1;
        }
        .voucher-number {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .movement-flow {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
            padding: 20px 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            border: 2px solid #dee2e6;
            position: relative;
            z-index: 1;
            flex-wrap: wrap;
        }
        .movement-flow.flow-paired {
            border-color: #28a745;
            background: linear-gradient(135deg, #f0fff4 0%, #d4edda 100%);
        }
        .movement-flow.flow-special {
            border-color: #ffc107;
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        }
        .flow-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            min-width: 150px;
        }
        .flow-label {
            font-size: 12px;
            color: #666;
            font-weight: bold;
        }
        .flow-value {
            font-size: 16px;
            font-weight: bold;
            color: #1a1a2e;
            background: white;
            padding: 8px 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
            min-width: 120px;
            text-align: center;
        }
        .flow-value.flow-value-special {
            border-color: #ffc107;
            background: #fff;
            color: #856404;
        }
        .flow-arrow {
            font-size: 30px;
            color: ${voucherColor};
            font-weight: bold;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px 30px;
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            position: relative;
            z-index: 1;
        }
        .info-item {
            display: flex;
            align-items: baseline;
            gap: 8px;
        }
        .info-item .label {
            font-weight: bold;
            color: #1a1a2e;
            min-width: 100px;
        }
        .info-item .value {
            color: #333;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 3px;
            flex: 1;
        }
        .info-item .value.highlight {
            color: ${voucherColor};
            font-weight: bold;
            font-size: 18px;
        }
        .table-container {
            margin: 20px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }
        .voucher-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .voucher-table th {
            background: #1a1a2e;
            color: white;
            padding: 10px 12px;
            text-align: center;
            border: 1px solid #333;
        }
        .voucher-table td {
            padding: 10px 12px;
            text-align: center;
            border: 1px solid #ddd;
        }
        .voucher-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .reason-box {
            margin: 20px 0;
            padding: 15px 20px;
            background: #fff3cd;
            border-right: 5px solid #ffc107;
            border-radius: 8px;
            position: relative;
            z-index: 1;
        }
        .reason-box .label {
            font-weight: bold;
            color: #856404;
        }
        .reason-box .value {
            margin-top: 5px;
            font-size: 14px;
        }
        .signatures {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #1a1a2e;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            position: relative;
            z-index: 1;
        }
        .signature-item {
            text-align: center;
        }
        .signature-line {
            width: 100%;
            border-top: 1px solid #333;
            margin: 40px auto 8px;
        }
        .signature-label {
            font-size: 12px;
            color: #666;
        }
        .footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 11px;
            color: #999;
            position: relative;
            z-index: 1;
        }
        .print-button {
            display: block;
            margin: 20px auto;
            padding: 12px 40px;
            background: #1a1a2e;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            position: relative;
            z-index: 1;
        }
        .print-button:hover {
            background: #2d2d4a;
        }
        @media print {
            .print-button { display: none; }
            body { padding: 10px; }
            .voucher-container { border: 2px solid #1a1a2e; }
            .movement-flow {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .movement-flow.flow-paired {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .movement-flow.flow-special {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>
    <div class="voucher-container">
        <div class="watermark">${companyData.name}</div>
        
        <div class="header">
            <div class="logo-container">
                <img src="${companyData.logo}" alt="شعار الشركة" onerror="this.style.display='none'">
                <div>
                    <div class="company-name">${companyData.name}</div>
                    <div class="company-details">
                        ${companyData.phone ? `📞 ${companyData.phone}` : ''}
                        ${companyData.email ? ` | 📧 ${companyData.email}` : ''}
                        ${companyData.address ? ` | 📍 ${companyData.address}` : ''}
                    </div>
                </div>
            </div>
        </div>

        <div class="voucher-title">📄 ${voucherType}</div>
        <div class="voucher-number">رقم الإذن: VOU-${String(currentMovement.id).padStart(6, '0')} | التاريخ: ${currentMovement.date}</div>

        ${movementFlowText}

        <div class="info-grid">
            <div class="info-item">
                <span class="label">نوع الحركة:</span>
                <span class="value highlight">${currentMovement.typeLabel}</span>
            </div>
            <div class="info-item">
                <span class="label">الكمية:</span>
                <span class="value highlight">${currentMovement.quantity}</span>
            </div>
            <div class="info-item">
                <span class="label">الرصيد قبل:</span>
                <span class="value">${currentMovement.balanceBefore}</span>
            </div>
            <div class="info-item">
                <span class="label">الرصيد بعد:</span>
                <span class="value">${currentMovement.balanceAfter}</span>
            </div>
        </div>

        <div class="table-container">
            <table class="voucher-table">
                <thead>
                    <tr>
                        <th style="width:8%;">#</th>
                        <th style="width:40%;">الصنف</th>
                        <th style="width:20%;">الكمية</th>
                        <th style="width:12%;">الوحدة</th>
                        <th style="width:20%;">ملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><strong>{{ $scaffold->name }}</strong></td>
                        <td><strong style="color:${voucherColor};">${currentMovement.quantity}</strong></td>
                        <td>قطعة</td>
                        <td>${currentMovement.reason || '-'}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="reason-box">
            <div class="label">📝 سبب الحركة:</div>
            <div class="value">${currentMovement.reason || 'غير محدد'}</div>
        </div>

        <div class="signatures">
            <div class="signature-item">
                <div class="signature-line"></div>
                <div class="signature-label">${isIn ? 'المسلّم' : 'الطالب'}</div>
            </div>
            <div class="signature-item">
                <div class="signature-line"></div>
                <div class="signature-label">المستلِم</div>
            </div>
            <div class="signature-item">
                <div class="signature-line"></div>
                <div class="signature-label">مدير الشؤون الإدارية</div>
            </div>
            <div class="signature-item">
                <div class="signature-line"></div>
                <div class="signature-label">المدير التنفيذي</div>
            </div>
        </div>

        <div class="footer">
            تم الإصدار بواسطة: ${currentMovement.createdBy} | 
            التاريخ: ${new Date().toLocaleString('ar-EG')}
            <br>
            هذا الإذن صادر عن نظام إدارة المعدات - نسخة ${new Date().getFullYear()}
        </div>

        <button class="print-button" onclick="window.print()">🖨️ طباعة الإذن</button>
    </div>

    <script>
        let printTimer = null;
        let isClosed = false;
        
        function safeClose() {
            if (isClosed) return;
            isClosed = true;
            try {
                if (printTimer) {
                    clearTimeout(printTimer);
                    printTimer = null;
                }
                window.close();
            } catch(e) {}
        }
        
        window.onload = function() {
            setTimeout(function() {
                try {
                    window.print();
                } catch(e) {
                    printTimer = setTimeout(safeClose, 2000);
                }
            }, 500);
            
            window.onafterprint = function() {
                printTimer = setTimeout(safeClose, 1000);
            };
            
            printTimer = setTimeout(function() {
                if (!isClosed) safeClose();
            }, 15000);
        };
        
        window.onbeforeunload = function() {
            if (printTimer) {
                clearTimeout(printTimer);
                printTimer = null;
            }
        };
    <\/script>
</body>
</html>
        `;

        const printWindowVoucher = window.open('', '_blank', 'width=900,height=700');
        if (printWindowVoucher) {
            printWindowVoucher.document.write(printContent);
            printWindowVoucher.document.close();
            printWindowVoucher.focus();
        } else {
            alert('الرجاء السماح بالنوافذ المنبثقة لطباعة الإذن');
        }
    }
</script>

@endsection