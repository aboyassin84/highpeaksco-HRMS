@extends('layouts.app')
@section('title', 'تفاصيل اعتماد المرتبات')
@section('content')

<style>
    .currency-box {
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .lyd-box {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        border: 3px solid #2196f3;
    }
    
    .usd-box {
        background: linear-gradient(135deg, #f3e5f5, #e1bee7);
        border: 3px solid #9c27b0;
    }
    
    .total-box {
        background: linear-gradient(135deg, #fff3e0, #ffcc80);
        border: 3px solid #ff9800;
    }
    
    .exchange-info-box {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        border: 3px solid #4caf50;
        border-radius: 12px;
        padding: 20px;
        margin: 20px 0;
    }
    
    .employee-details-table {
        font-size: 0.9rem;
    }
    
    .employee-details-table th {
        background-color: #f8f9fa;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
    }
    
    .employee-details-table td {
        vertical-align: middle;
    }
    
    .currency-badge {
        font-size: 0.8rem;
        padding: 4px 10px;
        border-radius: 20px;
    }
    
    .status-badge {
        font-size: 0.8rem;
        padding: 4px 10px;
        border-radius: 20px;
    }
    
    .details-btn {
        font-size: 0.8rem;
        padding: 4px 12px;
    }
    
    .summary-card {
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    
    .summary-card .card-header {
        border-radius: 10px 10px 0 0 !important;
        font-weight: bold;
    }
    
    .info-row {
        border-bottom: 1px solid #eee;
        padding: 10px 0;
    }
    
    .info-row:last-child {
        border-bottom: none;
    }

    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border: 1px solid #e0e0e0;
    }

    .filter-card .form-floating {
        position: relative;
    }

    .filter-card .form-floating > label {
        right: 0.75rem;
        left: auto;
        padding-right: 2.2rem;
    }

    .filter-card .form-floating .form-select,
    .filter-card .form-floating .form-control {
        padding-right: 2.5rem;
    }

    .filter-card .input-icon {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        color: #6c757d;
        z-index: 5;
    }

    #nationalityFilter,
    #departmentFilter {
        width: 100%;
        border: 1px solid #ced4da;
        border-radius: 6px;
        min-height: 42px;
        padding: 5px;
        background-color: white;
    }

    .nationality-actions,
    .department-actions {
        display: flex;
        gap: 8px;
        margin-top: 5px;
    }

    .nationality-actions .btn,
    .department-actions .btn {
        font-size: 0.8rem;
        padding: 2px 10px;
    }

    .ts-control {
        border: 1px solid #ced4da !important;
        border-radius: 6px !important;
        min-height: 42px !important;
        padding: 5px !important;
        background-color: white !important;
    }

    .ts-control input {
        font-family: 'Noto Sans Arabic', sans-serif !important;
        font-size: 14px !important;
    }

    .ts-dropdown {
        border-radius: 6px !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
        border: 1px solid #e0e0e0 !important;
        font-family: 'Noto Sans Arabic', sans-serif !important;
    }

    .ts-dropdown .option {
        padding: 10px 15px !important;
        font-size: 14px !important;
        border-bottom: 1px solid #f0f0f0 !important;
    }

    .ts-dropdown .option:last-child {
        border-bottom: none !important;
    }

    .ts-dropdown .active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
    }

    .item {
        display: inline-flex !important;
        align-items: center !important;
        margin: 3px !important;
        font-size: 13px !important;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        border: none !important;
        border-radius: 20px !important;
        padding: 4px 12px !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
    }

    .item .remove {
        margin-left: 5px !important;
        color: white !important;
        opacity: 0.8 !important;
        font-weight: bold !important;
    }

    .item .remove:hover {
        opacity: 1 !important;
        color: #ffc107 !important;
    }
</style>

@include('payroll-print.payroll-approval.partials.approval-show-body')

@include('payroll-print.payroll-approval.partials.approval-show-scripts')
@endsection
