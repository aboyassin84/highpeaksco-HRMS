@extends('layouts.app')
@section('title', 'إجماليات الأقسام داخل المشاريع')

@section('content')
<style>
    body { font-family: 'Noto Sans Arabic', Tahoma, sans-serif; direction: rtl; background-color: #f8f9fa; }
    .card-shadow { box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 12px; overflow: hidden; }
    .section-title { background: linear-gradient(135deg, #2c3e50, #34495e); color: white; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-weight: bold; }
    .project-card { background: white; border: 1px solid #ddd; border-radius: 10px; margin-bottom: 25px; page-break-inside: avoid; overflow: hidden; }
    .project-header { background: #2980b9; color: white; padding: 12px 20px; font-size: 1.1rem; font-weight: bold; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
    .dept-table { width: 100%; border-collapse: collapse; margin-bottom: 0; font-size: 0.9rem; }
    .dept-table th { background: #ecf0f1; color: #2c3e50; padding: 8px; border: 1px solid #bdc3c7; text-align: center; font-weight: 800; }
    .dept-table td { padding: 8px; border: 1px solid #bdc3c7; text-align: center; }
    .dept-name { font-weight: bold; text-align: right !important; background: #f9f9f9; color: #2c3e50; }
    .amount-positive { color: #27ae60; font-weight: bold; }
    .amount-negative { color: #c0392b; font-weight: bold; }
    .amount-net { color: #1565c0; font-weight: 900; font-size: 1rem; }
    .grand-total-box { background: linear-gradient(135deg, #2c3e50, #34495e); color: white; padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 30px; }
    
    /* ⭐ صف الإجمالي في الجدول الأول */
    .total-row {
        background: linear-gradient(135deg, #fff3e0, #ffcc80) !important;
        font-weight: 900 !important;
        border-top: 3px solid #e65100 !important;
        color: #bf360c;
    }
    .total-row td {
        padding: 10px 8px !important;
        font-size: 0.95rem !important;
    }
    .total-row .dept-name {
        background: #e65100 !important;
        color: white !important;
        text-align: center !important;
        font-size: 1rem !important;
        letter-spacing: 1px;
    }
    .total-row .amount-positive { color: #1b5e20 !important; }
    .total-row .amount-negative { color: #b71c1c !important; }
    .total-row .amount-net { color: #0d47a1 !important; font-size: 1.05rem !important; }
    
    /* صف دولار القسم (يظهر تحت الدينار) */
    .usd-dept-row { background: #f0f8ff; }
    
    @media print {
        .no-print { display: none !important; }
        body { background: white; font-size: 9pt; margin: 5mm; }
        .project-card { page-break-inside: avoid; border: 1px solid #000; box-shadow: none; margin-bottom: 15px; }
        .project-header { background: #eee !important; color: #000 !important; border-bottom: 1px solid #000; -webkit-print-color-adjust: exact; }
        .section-title { background: #eee !important; color: #000 !important; border: 1px solid #000; -webkit-print-color-adjust: exact; }
        .grand-total-box { background: #eee !important; color: #000 !important; border: 1px solid #000; -webkit-print-color-adjust: exact; }
        .dept-table th, .dept-table td { padding: 5px; font-size: 8pt; }
        
        /* صف الإجمالي في الطباعة */
        .total-row {
            background: #ffe0b2 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .total-row .dept-name {
            background: #e65100 !important;
            color: white !important;
            -webkit-print-color-adjust: exact;
        }
        .usd-dept-row {
            background: #e3f2fd !important;
            -webkit-print-color-adjust: exact;
        }
    }
</style>

@can('عرض المرتبات')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-lg rounded-3">
        <div class="card-header bg-dark text-white rounded-top py-3 no-print">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold"><i class="fas fa-layer-group me-2"></i>إجماليات الأقسام داخل المشاريع</h4>
                <div>
                    <button class="btn btn-success me-2" onclick="printDepartmentsSummary()"><i class="fas fa-print"></i> طباعة التقرير</button>
                    <a href="{{ url()->previous() }}" class="btn btn-outline-light"><i class="fas fa-arrow-right"></i> عودة</a>
                </div>
            </div>
        </div>
        
        <div class="card-body">
            {{-- الجزء الأول: إجمالي كل قسم من كل المشاريع --}}
            <div class="section-title"><i class="fas fa-chart-pie me-2"></i>إجمالي الأقسام من جميع المشاريع المختارة</div>
            
            @php
                // حساب إجمالي كل عمود في الجدول الأول
                $grandTotals = [
                    'lyd' => ['base' => 0, 'bonuses' => 0, 'penalties' => 0, 'advances' => 0, 'meal' => 0, 'net' => 0],
                    'usd' => ['base' => 0, 'bonuses' => 0, 'penalties' => 0, 'advances' => 0, 'meal' => 0, 'net' => 0],
                ];
                foreach ($departmentTotals as $dept) {
                    foreach (['base', 'bonuses', 'penalties', 'advances', 'meal', 'net'] as $k) {
                        $grandTotals['lyd'][$k] += $dept['lyd'][$k];
                        $grandTotals['usd'][$k] += $dept['usd'][$k];
                    }
                }
            @endphp
            
            <div class="table-responsive mb-5">
                <table class="dept-table" style="background: white;">
                    <thead>
                        <tr>
                            <th rowspan="2" style="vertical-align: middle; width: 15%;">القسم</th>
                            <th colspan="6">بالدينار الليبي (LYD)</th>
                            <th colspan="6">بالدولار الأمريكي (USD)</th>
                        </tr>
                        <tr>
                            <th>الأساسي</th><th>المكافآت</th><th>الخصومات</th><th>السلف</th><th>الإعاشة</th><th>الصافي</th>
                            <th>الأساسي</th><th>المكافآت</th><th>الخصومات</th><th>السلف</th><th>الإعاشة</th><th>الصافي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($departmentTotals as $deptName => $dept)
                            @if(array_sum($dept['lyd']) > 0 || array_sum($dept['usd']) > 0)
                            <tr>
                                <td class="dept-name">{{ $deptName }}</td>
                                <td>{{ number_format($dept['lyd']['base'], 2) }}</td>
                                <td class="amount-positive">{{ number_format($dept['lyd']['bonuses'], 2) }}</td>
                                <td class="amount-negative">{{ number_format($dept['lyd']['penalties'], 2) }}</td>
                                <td class="amount-negative">{{ number_format($dept['lyd']['advances'], 2) }}</td>
                                <td class="amount-positive">{{ number_format($dept['lyd']['meal'], 2) }}</td>
                                <td class="amount-net">{{ number_format($dept['lyd']['net'], 2) }}</td>
                                
                                <td>{{ number_format($dept['usd']['base'], 2) }}</td>
                                <td class="amount-positive">{{ number_format($dept['usd']['bonuses'], 2) }}</td>
                                <td class="amount-negative">{{ number_format($dept['usd']['penalties'], 2) }}</td>
                                <td class="amount-negative">{{ number_format($dept['usd']['advances'], 2) }}</td>
                                <td class="amount-positive">{{ number_format($dept['usd']['meal'], 2) }}</td>
                                <td class="amount-net">{{ number_format($dept['usd']['net'], 2) }}</td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                    <tfoot>
                        {{-- ⭐ صف الإجمالي بلون مميز --}}
                        <tr class="total-row">
                            <td class="dept-name">الإجمالي الكلي</td>
                            <td>{{ number_format($grandTotals['lyd']['base'], 2) }}</td>
                            <td class="amount-positive">{{ number_format($grandTotals['lyd']['bonuses'], 2) }}</td>
                            <td class="amount-negative">{{ number_format($grandTotals['lyd']['penalties'], 2) }}</td>
                            <td class="amount-negative">{{ number_format($grandTotals['lyd']['advances'], 2) }}</td>
                            <td class="amount-positive">{{ number_format($grandTotals['lyd']['meal'], 2) }}</td>
                            <td class="amount-net">{{ number_format($grandTotals['lyd']['net'], 2) }} <small>LYD</small></td>
                            
                            <td>{{ number_format($grandTotals['usd']['base'], 2) }}</td>
                            <td class="amount-positive">{{ number_format($grandTotals['usd']['bonuses'], 2) }}</td>
                            <td class="amount-negative">{{ number_format($grandTotals['usd']['penalties'], 2) }}</td>
                            <td class="amount-negative">{{ number_format($grandTotals['usd']['advances'], 2) }}</td>
                            <td class="amount-positive">{{ number_format($grandTotals['usd']['meal'], 2) }}</td>
                            <td class="amount-net">{{ number_format($grandTotals['usd']['net'], 2) }} <small>USD</small></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- الجزء الثاني: تفاصيل كل مشروع --}}
            <div class="section-title"><i class="fas fa-building me-2"></i>تفاصيل الأقسام لكل مشروع</div>
            
            @foreach($groupedByProject as $projectName => $projectData)
                @if($projectData['employees_count'] > 0)
                
                @php
                    $hasUsdInProject = ($projectData['total_usd']['net'] ?? 0) > 0;
                    $projectNetLyd = $projectData['total_lyd']['net'] ?? 0;
                    $projectNetUsd = $projectData['total_usd']['net'] ?? 0;
                @endphp
                
                <div class="project-card">
                    {{-- عنوان المشروع مع الإجماليات --}}
                    <div class="project-header">
                        <div>
                            <i class="fas fa-building me-2"></i>
                            مشروع: {{ $projectName }}
                            <span class="badge bg-light text-dark ms-2">({{ $projectData['employees_count'] }} موظف)</span>
                        </div>
                        <div>
                            <span class="badge" style="background: #27ae60; font-size: 1rem; padding: 6px 14px;">
                                <i class="fas fa-coins me-1"></i>
                                إجمالي المشروع: {{ number_format($projectNetLyd, 2) }} LYD
                            </span>
                            @if($hasUsdInProject)
                            <span class="badge ms-2" style="background: #1565c0; font-size: 1rem; padding: 6px 14px;">
                                <i class="fas fa-dollar-sign me-1"></i>
                                + {{ number_format($projectNetUsd, 2) }} USD
                            </span>
                            @endif
                        </div>
                    </div>
                    
                    {{-- جدول الأقسام --}}
                    <div class="table-responsive">
                        <table class="dept-table">
                            <thead>
                                <tr>
                                    <th style="width: 15%; text-align: right; padding-right: 15px;">القسم</th>
                                    <th>الأساسي</th>
                                    <th>المكافآت</th>
                                    <th>الخصومات</th>
                                    <th>السلف</th>
                                    <th>الإعاشة</th>
                                    <th>الصافي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($projectData['departments'] as $deptName => $dept)
                                    @php
                                        $hasLyd = array_sum($dept['lyd']) > 0;
                                        $hasUsd = array_sum($dept['usd']) > 0;
                                    @endphp
                                    
                                    @if($hasLyd || $hasUsd)
                                        {{-- صف الدينار (يظهر فقط إذا فيه قيمة) --}}
                                        @if($hasLyd)
                                        <tr>
                                            <td class="dept-name" rowspan="{{ $hasUsd ? 2 : 1 }}" style="vertical-align: middle;">
                                                {{ $deptName }}
                                            </td>
                                            <td>{{ number_format($dept['lyd']['base'], 2) }}</td>
                                            <td class="amount-positive">{{ number_format($dept['lyd']['bonuses'], 2) }}</td>
                                            <td class="amount-negative">{{ number_format($dept['lyd']['penalties'], 2) }}</td>
                                            <td class="amount-negative">{{ number_format($dept['lyd']['advances'], 2) }}</td>
                                            <td class="amount-positive">{{ number_format($dept['lyd']['meal'], 2) }}</td>
                                            <td class="amount-net">{{ number_format($dept['lyd']['net'], 2) }} <small>LYD</small></td>
                                        </tr>
                                        @endif
                                        
                                        {{-- صف الدولار (يظهر فقط إذا فيه قيمة) --}}
                                        @if($hasUsd)
                                        <tr class="usd-dept-row">
                                            @if(!$hasLyd)
                                            <td class="dept-name" style="vertical-align: middle;">
                                                {{ $deptName }}
                                            </td>
                                            @endif
                                            <td style="color: #1565c0;">{{ number_format($dept['usd']['base'], 2) }}</td>
                                            <td class="amount-positive">{{ number_format($dept['usd']['bonuses'], 2) }}</td>
                                            <td class="amount-negative">{{ number_format($dept['usd']['penalties'], 2) }}</td>
                                            <td class="amount-negative">{{ number_format($dept['usd']['advances'], 2) }}</td>
                                            <td class="amount-positive">{{ number_format($dept['usd']['meal'], 2) }}</td>
                                            <td class="amount-net">{{ number_format($dept['usd']['net'], 2) }} <small>USD</small></td>
                                        </tr>
                                        @endif
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</div>

{{-- قسم الطباعة --}}
<div id="print-departments-summary" class="d-none print-section">
    <div class="report-header text-center mb-4">
        <img src="{{ asset('/img/logoo.jpg') }}" alt="شعار الشركة" style="max-height: 60px;">
        <h2>{{ config('app.company_name', 'الشركة') }}</h2>
        <h4>تقرير إجماليات الأقسام داخل المشاريع</h4>
        <p>الشهر: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</p>
    </div>

    {{-- الجزء الأول في الطباعة --}}
    <div class="section-title"><i class="fas fa-chart-pie me-2"></i>إجمالي الأقسام من جميع المشاريع المختارة</div>
    <table class="dept-table" style="margin-bottom: 30px;">
        <thead>
            <tr>
                <th rowspan="2" style="vertical-align: middle;">القسم</th>
                <th colspan="6">بالدينار الليبي (LYD)</th>
                <th colspan="6">بالدولار الأمريكي (USD)</th>
            </tr>
            <tr>
                <th>الأساسي</th><th>المكافآت</th><th>الخصومات</th><th>السلف</th><th>الإعاشة</th><th>الصافي</th>
                <th>الأساسي</th><th>المكافآت</th><th>الخصومات</th><th>السلف</th><th>الإعاشة</th><th>الصافي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($departmentTotals as $deptName => $dept)
                @if(array_sum($dept['lyd']) > 0 || array_sum($dept['usd']) > 0)
                <tr>
                    <td class="dept-name">{{ $deptName }}</td>
                    <td>{{ number_format($dept['lyd']['base'], 2) }}</td>
                    <td class="amount-positive">{{ number_format($dept['lyd']['bonuses'], 2) }}</td>
                    <td class="amount-negative">{{ number_format($dept['lyd']['penalties'], 2) }}</td>
                    <td class="amount-negative">{{ number_format($dept['lyd']['advances'], 2) }}</td>
                    <td class="amount-positive">{{ number_format($dept['lyd']['meal'], 2) }}</td>
                    <td class="amount-net">{{ number_format($dept['lyd']['net'], 2) }}</td>
                    <td>{{ number_format($dept['usd']['base'], 2) }}</td>
                    <td class="amount-positive">{{ number_format($dept['usd']['bonuses'], 2) }}</td>
                    <td class="amount-negative">{{ number_format($dept['usd']['penalties'], 2) }}</td>
                    <td class="amount-negative">{{ number_format($dept['usd']['advances'], 2) }}</td>
                    <td class="amount-positive">{{ number_format($dept['usd']['meal'], 2) }}</td>
                    <td class="amount-net">{{ number_format($dept['usd']['net'], 2) }}</td>
                </tr>
                @endif
            @endforeach
        </tbody>
        <tfoot>
            {{-- ⭐ صف الإجمالي في الطباعة --}}
            <tr class="total-row">
                <td class="dept-name">الإجمالي الكلي</td>
                <td>{{ number_format($grandTotals['lyd']['base'], 2) }}</td>
                <td class="amount-positive">{{ number_format($grandTotals['lyd']['bonuses'], 2) }}</td>
                <td class="amount-negative">{{ number_format($grandTotals['lyd']['penalties'], 2) }}</td>
                <td class="amount-negative">{{ number_format($grandTotals['lyd']['advances'], 2) }}</td>
                <td class="amount-positive">{{ number_format($grandTotals['lyd']['meal'], 2) }}</td>
                <td class="amount-net">{{ number_format($grandTotals['lyd']['net'], 2) }} LYD</td>
                <td>{{ number_format($grandTotals['usd']['base'], 2) }}</td>
                <td class="amount-positive">{{ number_format($grandTotals['usd']['bonuses'], 2) }}</td>
                <td class="amount-negative">{{ number_format($grandTotals['usd']['penalties'], 2) }}</td>
                <td class="amount-negative">{{ number_format($grandTotals['usd']['advances'], 2) }}</td>
                <td class="amount-positive">{{ number_format($grandTotals['usd']['meal'], 2) }}</td>
                <td class="amount-net">{{ number_format($grandTotals['usd']['net'], 2) }} USD</td>
            </tr>
        </tfoot>
    </table>

    {{-- الجزء الثاني في الطباعة --}}
    <div class="section-title"><i class="fas fa-building me-2"></i>تفاصيل الأقسام لكل مشروع</div>
    @foreach($groupedByProject as $projectName => $projectData)
        @if($projectData['employees_count'] > 0)
        
        @php
            $hasUsdInProject = ($projectData['total_usd']['net'] ?? 0) > 0;
            $projectNetLyd = $projectData['total_lyd']['net'] ?? 0;
            $projectNetUsd = $projectData['total_usd']['net'] ?? 0;
        @endphp
        
        <div class="project-card">
            <div class="project-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    مشروع: {{ $projectName }} ({{ $projectData['employees_count'] }} موظف)
                </div>
                <div>
                    <strong>إجمالي المشروع: {{ number_format($projectNetLyd, 2) }} LYD</strong>
                    @if($hasUsdInProject)
                        <strong> + {{ number_format($projectNetUsd, 2) }} USD</strong>
                    @endif
                </div>
            </div>
            <table class="dept-table">
                <thead>
                    <tr>
                        <th style="text-align: right; padding-right: 10px;">القسم</th>
                        <th>الأساسي</th>
                        <th>المكافآت</th>
                        <th>الخصومات</th>
                        <th>السلف</th>
                        <th>الإعاشة</th>
                        <th>الصافي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projectData['departments'] as $deptName => $dept)
                        @php
                            $hasLyd = array_sum($dept['lyd']) > 0;
                            $hasUsd = array_sum($dept['usd']) > 0;
                        @endphp
                        
                        @if($hasLyd || $hasUsd)
                            @if($hasLyd)
                            <tr>
                                <td class="dept-name" rowspan="{{ $hasUsd ? 2 : 1 }}" style="vertical-align: middle;">
                                    {{ $deptName }}
                                </td>
                                <td>{{ number_format($dept['lyd']['base'], 2) }}</td>
                                <td class="amount-positive">{{ number_format($dept['lyd']['bonuses'], 2) }}</td>
                                <td class="amount-negative">{{ number_format($dept['lyd']['penalties'], 2) }}</td>
                                <td class="amount-negative">{{ number_format($dept['lyd']['advances'], 2) }}</td>
                                <td class="amount-positive">{{ number_format($dept['lyd']['meal'], 2) }}</td>
                                <td class="amount-net">{{ number_format($dept['lyd']['net'], 2) }} LYD</td>
                            </tr>
                            @endif
                            @if($hasUsd)
                            <tr class="usd-dept-row">
                                @if(!$hasLyd)
                                <td class="dept-name" style="vertical-align: middle;">
                                    {{ $deptName }}
                                </td>
                                @endif
                                <td style="color: #1565c0;">{{ number_format($dept['usd']['base'], 2) }}</td>
                                <td class="amount-positive">{{ number_format($dept['usd']['bonuses'], 2) }}</td>
                                <td class="amount-negative">{{ number_format($dept['usd']['penalties'], 2) }}</td>
                                <td class="amount-negative">{{ number_format($dept['usd']['advances'], 2) }}</td>
                                <td class="amount-positive">{{ number_format($dept['usd']['meal'], 2) }}</td>
                                <td class="amount-net">{{ number_format($dept['usd']['net'], 2) }} USD</td>
                            </tr>
                            @endif
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    @endforeach
</div>
@endcan

<script>
function printDepartmentsSummary() {
    const content = document.getElementById('print-departments-summary').innerHTML;
    const win = window.open('', '_blank', 'width=1200,height=800');
    win.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="utf-8">
            <title>إجماليات الأقسام</title>
            <style>
                /* ⭐ تنسيق الطباعة المحسّن */
                @page { size: A4 landscape; margin: 10mm 8mm; }
                
                body {
                    font-family: 'Noto Sans Arabic', Tahoma, sans-serif;
                    direction: rtl;
                    margin: 0;
                    padding: 0;
                    font-size: 8.5pt;
                    line-height: 1.35;
                    color: #000;
                    background: #fff;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                
                /* رأس التقرير */
                .report-header {
                    text-align: center;
                    margin-bottom: 12px;
                    padding-bottom: 8px;
                    border-bottom: 2.5px solid #0d47a1;
                }
                .report-header img {
                    max-height: 45px;
                    margin-bottom: 4px;
                }
                .report-header h2 {
                    font-size: 15pt;
                    font-weight: 900;
                    margin: 4px 0;
                    color: #0d47a1;
                    line-height: 1.2;
                }
                .report-header h4 {
                    font-size: 12pt;
                    font-weight: 700;
                    margin: 4px 0;
                    color: #2c3e50;
                }
                .report-header p {
                    font-size: 10pt;
                    margin: 3px 0;
                    font-weight: 600;
                }
                
                /* عناوين الأقسام */
                .section-title {
                    background: #2c3e50 !important;
                    color: #fff !important;
                    padding: 8px 12px;
                    margin: 12px 0 8px;
                    font-weight: 900;
                    font-size: 11pt;
                    border-radius: 4px;
                    text-align: center;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                
                /* كارت المشروع */
                .project-card {
                    margin-bottom: 15px;
                    page-break-inside: avoid;
                    break-inside: avoid;
                    border: 1px solid #555;
                    border-radius: 4px;
                    overflow: hidden;
                }
                .project-header {
                    background: #2980b9 !important;
                    color: #fff !important;
                    padding: 8px 12px;
                    font-size: 10.5pt;
                    font-weight: 700;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 8px;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                
                /* الجداول */
                .dept-table {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 8pt;
                    margin: 0;
                    table-layout: fixed;
                }
                .dept-table thead { display: table-header-group; }
                .dept-table tfoot { display: table-row-group; }
                .dept-table th {
                    background: #e3f2fd !important;
                    color: #0d47a1;
                    font-weight: 900;
                    padding: 4px 3px;
                    border: 1px solid #555;
                    text-align: center;
                    font-size: 7.5pt;
                    line-height: 1.2;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .dept-table td {
                    padding: 5px 3px;
                    border: 1px solid #777;
                    text-align: center;
                    font-size: 7.5pt;
                    line-height: 1.2;
                    white-space: nowrap;
                }
                .dept-name {
                    font-weight: 900;
                    text-align: right !important;
                    padding-right: 8px !important;
                    background: #f5f5f5 !important;
                    color: #000;
                    white-space: normal !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                
                /* الألوان */
                .amount-positive { color: #1b7a3e !important; font-weight: 700; }
                .amount-negative { color: #b71c1c !important; font-weight: 700; }
                .amount-net { color: #0d47a1 !important; font-weight: 900; }
                
                /* صف الإجمالي */
                .total-row {
                    background: #ffe0b2 !important;
                    font-weight: 900;
                    border-top: 2.5px solid #e65100;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .total-row td { padding: 6px 3px; font-size: 8pt; border: 1px solid #555; }
                .total-row .dept-name {
                    background: #e65100 !important;
                    color: #fff !important;
                    font-size: 8.5pt;
                    letter-spacing: 0.5px;
                    -webkit-print-color-adjust: exact;
                }
                .total-row .amount-positive { color: #1b5e20 !important; }
                .total-row .amount-negative { color: #7f0000 !important; }
                .total-row .amount-net { color: #0d47a1 !important; font-size: 8.5pt; }
                
                /* صفوف الدولار */
                .usd-dept-row {
                    background: #e3f2fd !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .usd-dept-row td { border-top: 1px dashed #90caf9; }
                
                /* منع قطع الصفوف */
                .dept-table tr { page-break-inside: avoid; break-inside: avoid; }
                
                /* التوقيعات */
                .signatures {
                    margin-top: 30px;
                    display: flex;
                    justify-content: space-around;
                    page-break-inside: avoid;
                }
                .signatures > div {
                    text-align: center;
                    width: 30%;
                    font-size: 9.5pt;
                }
                .signatures p {
                    margin-bottom: 35px;
                    font-weight: 700;
                }
                .signatures .line {
                    border-top: 1px dotted #000;
                    width: 80%;
                    margin: 0 auto;
                }
                
                /* الفوتر */
                .footer-note {
                    margin-top: 20px;
                    text-align: center;
                    font-size: 7.5pt;
                    color: #555;
                    border-top: 1px solid #aaa;
                    padding-top: 5px;
                }
                
                @media print {
                    body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                    .table-responsive { overflow: visible !important; }
                }
            </style>
        </head>
        <body>
            ${content}
            
            <!-- التوقيعات -->
            <div class="signatures">
                <div>
                    <p>مدير الشؤون الإدارية</p>
                    <div class="line"></div>
                </div>
                <div>
                    <p>مدير الإدارة المالية</p>
                    <div class="line"></div>
                </div>
                <div>
                    <p>المدير التنفيذي</p>
                    <div class="line"></div>
                </div>
            </div>
            
            <!-- الفوتر -->
            <div class="footer-note">
                تم الإنشاء: {{ now()->format('Y-m-d H:i') }} | {{ config('app.name', 'نظام الرواتب') }} | {{ Auth::user()->name }}
            </div>
        </body>
        </html>
    `);
    win.document.close();
    win.focus();
    setTimeout(() => { win.print(); win.close(); }, 800);
}
</script>
@endsection