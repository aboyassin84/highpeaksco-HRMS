@extends('layouts.app')

@section('title', 'إدارة السيارات')

@section('content')
    <style>
        /* إضافة تنسيقات الجدول */
        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
        }

        .vehicles-table {
            width: 100%;
            margin-bottom: 0;
        }

        .vehicles-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 15px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .vehicles-table td {
            padding: 12px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f0f0;
        }

        .vehicles-table tbody tr {
            transition: all 0.3s ease;
        }

        .vehicles-table tbody tr:hover {
            background-color: #f8f9ff;
            transform: translateX(5px);
        }

        .table-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .table-badge-type {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .table-badge-status-active {
            background: rgba(46, 204, 113, 0.1);
            color: #27ae60;
        }

        .table-badge-status-maintenance {
            background: rgba(243, 156, 18, 0.1);
            color: #f39c12;
        }

        .table-badge-status-out {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }

        .table-user-badge {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.7rem;
            display: inline-block;
        }

        .table-actions .btn {
            border-radius: 6px;
            padding: 4px 8px;
            margin: 0 2px;
            font-size: 0.75rem;
        }

        .table-img {
            width: 50px;
            height: 40px;
            object-fit: cover;
            border-radius: 6px;
        }

        .view-toggle-buttons {
            display: flex;
            gap: 8px;
            margin-left: 15px;
        }

        .view-toggle-btn {
            border: none;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .view-toggle-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }

        .view-toggle-btn:not(.active) {
            background: #f8f9fa;
            color: #6c757d;
        }

        .view-toggle-btn:hover:not(.active) {
            background: #e9ecef;
            color: #495057;
        }

        .vehicle-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            height: 100%;
        }

        .vehicle-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        .vehicle-img {
            height: 160px;
            object-fit: cover;
            width: 100%;
        }

        .vehicle-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            z-index: 2;
            font-size: 0.75rem;
            padding: 4px 8px;
        }

        .status-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            z-index: 2;
            font-size: 0.75rem;
            padding: 4px 8px;
        }

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(30deg);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            position: relative;
            z-index: 2;
        }

        .stat-label {
            font-size: 0.85rem;
            position: relative;
            z-index: 2;
        }

        .action-buttons .btn {
            border-radius: 8px;
            margin: 0 1px;
            padding: 6px 10px;
            font-size: 0.8rem;
        }

        .user-badge {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border-radius: 16px;
            padding: 3px 10px;
            font-size: 0.7rem;
            margin-top: 6px;
            display: inline-block;
        }

        .search-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .search-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.05)"><polygon points="0,0 1000,50 1000,100 0,100"/></svg>');
            background-size: cover;
        }

        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
            position: relative;
            z-index: 5;
        }

        .filter-btn {
            border: none;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            cursor: pointer;
            pointer-events: auto !important;
            position: relative;
            z-index: 10;
        }

        .filter-btn.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-weight: bold;
            transform: scale(1.05);
        }

        .filter-btn:not(.active) {
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.8);
        }

        .filter-btn:hover:not(.active) {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateY(-1px);
        }

        .print-btn {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            border: none;
            color: white;
            border-radius: 8px;
            padding: 8px 16px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            color: white;
        }

        .card-body {
            padding: 1rem;
        }

        .card-title {
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .card-text {
            font-size: 0.85rem;
            margin-bottom: 0.4rem;
        }

        .vehicle-specs {
            font-size: 0.75rem;
        }

        .model-stats-section {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .model-stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.05)"><polygon points="0,100 1000,0 1000,100"/></svg>');
            background-size: cover;
        }

        .model-stat-item {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .model-stat-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .model-stat-item:hover::before {
            opacity: 1;
        }

        .model-stat-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .model-stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 0.25rem;
            position: relative;
            z-index: 2;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .model-stat-name {
            font-size: 0.85rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
            font-weight: 500;
        }

        @media (max-width: 1400px) {
            .col-xxl-3 { flex: 0 0 auto; width: 25%; }
        }

        @media (max-width: 1200px) {
            .col-xl-3 { flex: 0 0 auto; width: 25%; }
            .vehicles-table { font-size: 0.8rem; }
            .vehicles-table th, .vehicles-table td { padding: 8px 10px; }
        }

        @media (max-width: 992px) {
            .col-lg-4 { flex: 0 0 auto; width: 33.333333%; }
            .table-container { overflow-x: auto; }
        }

        @media (max-width: 768px) {
            .col-md-6 { flex: 0 0 auto; width: 50%; }
            .model-stats-grid { grid-template-columns: repeat(2, 1fr) !important; }
            .view-toggle-buttons { margin-left: 0; margin-top: 10px; width: 100%; justify-content: center; }
        }

        @media (max-width: 576px) {
            .col-sm-12 { flex: 0 0 auto; width: 100%; }
            .model-stats-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 10px !important; }
            .model-stat-item { padding: 0.75rem !important; }
            .model-stat-number { font-size: 1.5rem !important; }
            .vehicles-table { font-size: 0.75rem; }
            .table-img { width: 40px; height: 30px; }
        }

        .multi-filter-section {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 12px;
            margin-top: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .filter-group {
            margin-bottom: 12px;
        }

        .filter-group small {
            font-size: 0.75rem;
            font-weight: 600;
        }

        .multi-entity-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: auto !important;
            border: 2px solid transparent !important;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { border-color: transparent; }
            50% { border-color: rgba(255, 255, 255, 0.3); }
            100% { border-color: transparent; }
        }

        .multi-entity-btn.selected {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: white !important;
            font-weight: bold;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5) !important;
            border: 2px solid white !important;
            animation: selectedPulse 1.5s infinite;
        }

        @keyframes selectedPulse {
            0% { box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5); }
            50% { box-shadow: 0 6px 25px rgba(102, 126, 234, 0.8); }
            100% { box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5); }
        }

        .multi-entity-btn.selected::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .multi-entity-btn.selected i {
            color: white !important;
            transform: scale(1.2);
        }

        .multi-entity-btn i {
            transition: all 0.3s ease;
        }

        #applyMultiFilter {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 233, 123, 0.3);
            position: relative;
            overflow: hidden;
        }

        #applyMultiFilter:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 233, 123, 0.5);
        }

        #applyMultiFilter::after {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.2) 50%, transparent 70%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }

        #clearMultiFilter {
            border-radius: 25px;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 2px solid rgba(255, 255, 255, 0.5);
            transition: all 0.3s ease;
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.1) 0%, rgba(231, 76, 60, 0.2) 100%);
            color: #e74c3c;
            border-color: #e74c3c;
        }

        #clearMultiFilter:hover {
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.3) 0%, rgba(231, 76, 60, 0.4) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
            color: #c0392b;
            border-color: #c0392b;
        }

        .project-badge {
            background: rgba(52, 152, 219, 0.15);
            border: 2px solid #3498db;
            color: #3498db;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.7rem;
            margin-right: 5px;
        }

        .site-badge {
            background: rgba(46, 204, 113, 0.15);
            border: 2px solid #2ecc71;
            color: #2ecc71;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.7rem;
            margin-right: 5px;
        }

        #selectedCount {
            background: white;
            color: #667eea;
            padding: 2px 8px;
            border-radius: 50%;
            margin: 0 5px;
            font-weight: bold;
        }

        #selectedEntitiesBadges .badge {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        #selectedEntitiesBadges .badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .print-model-btn {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
            color: white;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(79, 172, 254, 0.3);
        }

        .print-model-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 172, 254, 0.5);
            color: white;
        }

        .print-model-btn i {
            font-size: 0.7rem;
        }

        .model-stats-print-header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #2c3e50;
        }

        .company-logo {
            max-width: 150px;
            margin-bottom: 15px;
        }

        .company-name {
            color: #2c3e50;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .report-title {
            color: #2c3e50;
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .report-subtitle {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .filters-applied {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
        }

        .filter-label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .filter-value {
            color: #7f8c8d;
            font-size: 11px;
        }

        .model-stats-print-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 10px;
            margin: 20px 0;
        }

        .model-stat-print-item {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .model-stat-print-number {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 5px;
            display: block;
        }

        .model-stat-print-name {
            font-size: 11px;
            opacity: 0.9;
        }

        .print-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px solid #dee2e6;
            color: #7f8c8d;
            font-size: 11px;
            font-weight: 500;
        }

        .search-tag {
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
            animation: tagFadeIn 0.3s ease;
        }

        .search-tag:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .search-tag .btn-close {
            font-size: 8px;
            padding: 2px 4px;
            opacity: 0.7;
        }

        .search-tag .btn-close:hover {
            opacity: 1;
            transform: rotate(90deg);
        }

        @keyframes tagFadeIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }

        .person-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: auto !important;
            border: 2px solid transparent !important;
            background: rgba(255, 255, 255, 0.1) !important;
            color: rgba(255, 255, 255, 0.8) !important;
            border-radius: 20px !important;
            padding: 6px 12px !important;
            font-size: 0.8rem !important;
        }

        .person-btn.selected {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%) !important;
            color: white !important;
            font-weight: bold !important;
            transform: translateY(-2px) scale(1.05) !important;
            box-shadow: 0 6px 20px rgba(17, 153, 142, 0.5) !important;
            border: 2px solid white !important;
        }

        .person-btn.selected i {
            color: white !important;
            transform: scale(1.2);
        }

        .person-btn:hover:not(.selected) {
            background: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
            transform: translateY(-1px);
        }

        #applyPersonFilter {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 233, 123, 0.3);
            position: relative;
            overflow: hidden;
            color: #333;
        }

        #applyPersonFilter:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 233, 123, 0.5);
            color: #333;
        }

        #clearPersonFilter {
            border-radius: 25px;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 2px solid rgba(255, 255, 255, 0.5);
            transition: all 0.3s ease;
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.1) 0%, rgba(231, 76, 60, 0.2) 100%);
            color: #e74c3c;
            border-color: #e74c3c;
        }

        #clearPersonFilter:hover {
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.3) 0%, rgba(231, 76, 60, 0.4) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
            color: #c0392b;
            border-color: #c0392b;
        }

        #personsFilterSection .d-flex {
            transition: all 0.3s ease;
            padding: 4px 0;
        }

        #personsFilterSection .d-flex:hover {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 4px 8px;
        }

        #personsToggleIcon {
            transition: transform 0.3s ease;
        }

        #personsButtonsContainer {
            transition: all 0.3s ease;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        #personsCountBadge {
            font-size: 0.65rem;
            padding: 2px 8px;
        }

        #personsButtonsContainer {
            display: none !important;
        }

        #personsButtonsContainer.open {
            display: flex !important;
        }

        #personsFilterToggle {
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 4px 0;
        }

        #personsFilterToggle:hover {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 4px 8px;
        }
    </style>

    <div class="container-fluid py-3">
        <div class="card-body" id="container">

            <!-- الإحصائيات الرئيسية -->
            <div class="row mb-4">
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card">
                        <div class="stat-number">{{ $vehicles->count() }}</div>
                        <div class="stat-label">إجمالي السيارات</div>
                        <i class="fas fa-car fa-1x opacity-50 float-end"></i>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <div class="stat-number">{{ $vehicles->where('status', 'active')->count() }}</div>
                        <div class="stat-label">سيارات نشطة</div>
                        <i class="fas fa-check-circle fa-1x opacity-50 float-end"></i>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        <div class="stat-number">{{ $vehicles->where('type', 'heavy')->count() }}</div>
                        <div class="stat-label">نقليات ثقيلة</div>
                        <i class="fas fa-truck fa-1x opacity-50 float-end"></i>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <div class="stat-number">{{ $vehicles->where('type', 'light')->count() }}</div>
                        <div class="stat-label">سيارات عادية</div>
                        <i class="fas fa-car-side fa-1x opacity-50 float-end"></i>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: #333;">
                        <div class="stat-number">{{ $vehicles->where('type', 'pickup')->count() }}</div>
                        <div class="stat-label">سيارات نقل</div>
                        <i class="fas fa-truck-pickup fa-1x opacity-50 float-end"></i>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
                        <div class="stat-number">{{ $availableVehiclesCount }}</div>
                        <div class="stat-label">سيارات بالمخزن</div>
                        <i class="fas fa-store fa-1x opacity-50 float-end"></i>
                    </div>
                </div>
            </div>

            <button class="btn btn-light btn-sm print-model-btn" onclick="printModelStats()" title="طباعة إحصائيات الموديلات">
                <i class="fas fa-print me-1"></i>طباعة
            </button>

            <!-- إحصائيات الموديلات -->
            <div class="model-stats-section" id="modelStatsSection">
                <div class="row align-items-center mb-3">
                    <div class="col-md-6">
                        <h5 class="mb-0 text-white">
                            <i class="fas fa-chart-pie me-2"></i>
                            توزيع السيارات حسب الموديل
                        </h5>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <small class="text-white-50">
                                <i class="fas fa-info-circle me-1"></i>
                                إجمالي {{ $vehicleNameStats->sum('count') }} سيارة
                            </small>
                        </div>
                    </div>
                </div>

                <div class="model-stats-grid"
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px;"
                    id="modelStatsGrid">
                    @foreach ($vehicleNameStats as $stat)
                        <div class="model-stat-item">
                            <div class="model-stat-number">{{ $stat['count'] }}</div>
                            <div class="model-stat-name">{{ $stat['name'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- شريط البحث والتصفية -->
            <div class="search-section">
                <form method="GET" action="{{ route('vehicles.index') }}" id="searchForm">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label text-white"><i class="fas fa-search me-1"></i>ابحث في السيارات</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control form-control-lg"
                                    placeholder="ابحث باسم السيارة، رقم اللوحة، الموديل"
                                    value="{{ request('search') }}" id="searchInput">
                                <button type="submit" class="btn btn-light">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="filter-buttons">
                                <button type="button" class="filter-btn all-filter active" data-clear="all"> 🏠 الكل</button>
                                <button type="button" class="filter-btn type-filter" data-type="light">سيارات عادية</button>
                                <button type="button" class="filter-btn type-filter" data-type="heavy">نقليات ثقيلة</button>
                                <button type="button" class="filter-btn type-filter" data-type="pickup">سيارات نقل</button>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3" id="searchTagsContainer" style="{{ request('search') ? '' : 'display: none;' }}">
                        <div class="col-12">
                            <div class="bg-white bg-opacity-10 p-2 rounded-3">
                                <div class="d-flex align-items-center flex-wrap gap-2" id="searchTags">
                                    <span class="text-white-50 small me-2">
                                        <i class="fas fa-tags me-1"></i>كلمات البحث:
                                    </span>
                                    
                                    @php
                                        $searchTerms = request('search') ? array_filter(array_map('trim', explode(',', request('search')))) : [];
                                    @endphp
                                    
                                    @foreach($searchTerms as $term)
                                        <span class="badge bg-primary rounded-pill px-3 py-2 search-tag" data-term="{{ $term }}">
                                            <i class="fas fa-user me-1"></i>
                                            {{ $term }}
                                            <button type="button" class="btn-close btn-close-white ms-2 remove-search-tag" 
                                                    style="font-size: 8px;" aria-label="إزالة"></button>
                                        </span>
                                    @endforeach
                                    
                                    @if(count($searchTerms) > 0)
                                        <button type="button" class="btn btn-danger btn-sm rounded-pill" id="clearAllSearchTags">
                                            <i class="fas fa-times me-1"></i>مسح الكل
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="filter-buttons">
                        <div style="width: 10px;"></div>

                        <button type="button" class="filter-btn assignment-filter" data-assignment="without_employee">
                            🚗 السيارات المتاحة (بدون موظفين)
                        </button>

                        <div style="width: 10px;"></div>

                        <div class="multi-filter-section" id="personsFilterSection">
                            <div class="filter-group mb-2">
                                <div class="d-flex align-items-center justify-content-between" 
                                     style="cursor: pointer;" 
                                     id="personsFilterToggle">
                                    <small class="text-white-50 d-block mb-0">
                                        <i class="fas fa-users me-1"></i> الموظفين والمدراء
                                        <span class="badge bg-light text-dark ms-2" id="personsCountBadge">
                                            {{ request('persons') ? count((array)request('persons')) : 0 }}
                                        </span>
                                    </small>
                                    <i class="fas fa-chevron-down text-white-50" id="personsToggleIcon"></i>
                                </div>
                            </div>
                            
                            <div class="filter-buttons d-flex flex-wrap gap-1" id="personsButtonsContainer" style="display: none;">
                                @foreach($employeesWithVehicles as $employee)
                                    <button type="button" class="filter-btn person-btn" 
                                            data-type="employee" 
                                            data-id="{{ $employee->id }}" 
                                            data-name="{{ $employee->name }}">
                                        <i class="far fa-square me-1"></i> 👤 {{ $employee->name }}
                                    </button>
                                @endforeach
                                
                                @foreach($boardMembersWithVehicles as $boardMember)
                                    <button type="button" class="filter-btn person-btn" 
                                            data-type="board_member" 
                                            data-id="{{ $boardMember->id }}" 
                                            data-name="{{ $boardMember->name }}">
                                        <i class="far fa-square me-1"></i> 👔 {{ $boardMember->name }}
                                    </button>
                                @endforeach
                            </div>

                            <div class="mt-2" id="personsActions" style="display: none;">
                                <button type="button" class="btn btn-success btn-sm" id="applyPersonFilter">
                                    <i class="fas fa-check-circle me-1"></i> تطبيق الفلتر (<span id="selectedPersonCount">0</span>)
                                </button>
                                <button type="button" class="btn btn-outline-light btn-sm" id="clearPersonFilter">
                                    <i class="fas fa-times me-1"></i> إلغاء الكل
                                </button>
                            </div>
                        </div>    

                        <div class="multi-filter-section">
                            <div class="filter-group mb-2">
                                <small class="text-white-50 d-block mb-1">
                                    <i class="fas fa-building me-1"></i> المشاريع
                                </small>
                                <div class="filter-buttons">
                                    @foreach ($projects as $project)
                                        <button type="button" class="filter-btn multi-entity-btn" data-type="project"
                                            data-id="{{ $project->id }}" data-name="{{ $project->name }}">
                                            <i class="far fa-square me-1"></i> {{ $project->name }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="filter-group">
                                <small class="text-white-50 d-block mb-1">
                                    <i class="fas fa-briefcase me-1"></i> المواقع
                                </small>
                                <div class="filter-buttons">
                                    @foreach ($sites as $site)
                                        <button type="button" class="filter-btn multi-entity-btn" data-type="site"
                                            data-id="{{ $site->id }}" data-name="{{ $site->name }}">
                                            <i class="far fa-square me-1"></i> {{ $site->name }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="button" class="btn btn-success btn-sm" id="applyMultiFilter" style="display: none;">
                                    <i class="fas fa-check-circle me-1"></i> تطبيق الفلتر (تم اختيار <span id="selectedCount">0</span>)
                                </button>
                                <button type="button" class="btn btn-outline-light btn-sm" id="clearMultiFilter" style="display: none;">
                                    <i class="fas fa-times me-1"></i> إلغاء الكل
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="selectedEntitiesBadges" class="mt-2"></div>

                    <input type="hidden" name="type" id="typeInput" value="{{ request('type') }}">
                    <input type="hidden" name="entity" id="entityInput" value="{{ request('entity') }}">
                    <input type="hidden" name="assignment_status" id="assignmentInput" value="{{ request('assignment_status') }}">
                    <input type="hidden" name="entities[]" id="entitiesInput" value="">
                    <input type="hidden" name="persons[]" id="personsInput" value="">
                </form>
            </div>

            <!-- شريط الأدوات -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h5 class="mb-0">
                            <i class="fas fa-car me-2 text-primary"></i>
                            إدارة أسطول السيارات
                        </h5>
                        <div class="d-flex align-items-center">
                            <div class="view-toggle-buttons">
                                <button class="view-toggle-btn active" id="gridViewBtn" data-view="grid">
                                    <i class="fas fa-th-large"></i> عرض شبكي
                                </button>
                                <button class="view-toggle-btn" id="tableViewBtn" data-view="table">
                                    <i class="fas fa-table"></i> عرض جدولي
                                </button>
                            </div>

                            <button class="btn print-btn me-2 no-print" onclick="printVehicles()">
                                <i class="fas fa-print me-1"></i>طباعة التقرير
                            </button>

                            @can('إضافة')
                                <a href="{{ route('vehicles.create') }}" class="btn btn-primary btn-sm no-print">
                                    <i class="fas fa-plus me-1"></i>إضافة سيارة
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>

            <!-- قسم الطباعة (للبطاقات) -->
            <div id="print-section" style="display: none;">
                <div class="print-header">
                    <h1>تقرير حصر السيارات</h1>
                    <div class="print-date">تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}</div>
                </div>

                <div class="print-stats-grid">
                    <div class="print-stat-card">
                        <span class="print-stat-number">{{ $vehicles->count() }}</span>
                        <span class="print-stat-label">إجمالي السيارات</span>
                    </div>
                    <div class="print-stat-card">
                        <span class="print-stat-number">{{ $vehicles->where('status', 'active')->count() }}</span>
                        <span class="print-stat-label">سيارات نشطة</span>
                    </div>
                    <div class="print-stat-card">
                        <span class="print-stat-number">{{ $vehicles->where('type', 'heavy')->count() }}</span>
                        <span class="print-stat-label">نقليات ثقيلة</span>
                    </div>
                    <div class="print-stat-card">
                        <span class="print-stat-number">{{ $vehicles->where('type', 'light')->count() }}</span>
                        <span class="print-stat-label">سيارات عادية</span>
                    </div>
                    <div class="print-stat-card">
                        <span class="print-stat-number">{{ $vehicles->where('status', 'maintenance')->count() }}</span>
                        <span class="print-stat-label">قيد الصيانة</span>
                    </div>
                    <div class="print-stat-card">
                        <span class="print-stat-number">{{ $vehicles->where('type', 'pickup')->count() }}</span>
                        <span class="print-stat-label">سيارات نقل</span>
                    </div>
                </div>

                <div class="print-models-section" style="padding: 12px; margin: 15px 0;">
                    <div class="print-models-title" style="font-size: 14px; margin-bottom: 10px;">توزيع السيارات حسب الموديل</div>
                    <div class="print-models-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 8px;">
                        @foreach ($vehicleNameStats as $stat)
                            <div class="print-model-item" style="background: rgba(255, 255, 255, 0.2); border-radius: 6px; padding: 8px; text-align: center;">
                                <span class="print-model-number" style="font-size: 16px; font-weight: 800; display: block;">{{ $stat['count'] }}</span>
                                <span class="print-model-name" style="font-size: 10px; opacity: 0.9;">{{ $stat['name'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="print-vehicle-grid">
                    @foreach ($vehicles as $vehicle)
                        <div class="print-vehicle-card">
                            <div class="print-vehicle-img-container">
                                @if ($vehicle->photos->count() > 0)
                                    @php
                                        $mainPhoto = $vehicle->photos->where('is_main', true)->first() ?? $vehicle->photos->first();
                                    @endphp
                                    <img src="{{ asset('public/storage/' . $mainPhoto->photo_path) }}"
                                        class="print-vehicle-img" alt="{{ $vehicle->name }}">
                                @else
                                    <div class="print-vehicle-icon">
                                        <i class="fas fa-car"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="print-vehicle-content">
                                <h3 class="print-vehicle-title">{{ $vehicle->name }}</h3>

                                <div>
                                    <span class="print-badge print-badge-type">{{ $vehicle->type_text }}</span>
                                    <span class="print-badge 
                                        @if ($vehicle->status == 'active') print-badge-status
                                        @elseif($vehicle->status == 'maintenance') print-badge-status-maintenance
                                        @else print-badge-status-out @endif">
                                        {{ $vehicle->status_text }}
                                    </span>
                                </div>

                                <div class="print-vehicle-details">
                                    <div class="print-vehicle-detail">
                                        <span>الموديل:</span>
                                        <span>{{ $vehicle->model }} - {{ $vehicle->year }}</span>
                                    </div>
                                    <div class="print-vehicle-detail">
                                        <span>رقم اللوحة:</span>
                                        <span>{{ $vehicle->plate_number }}</span>
                                    </div>
                                    <div class="print-vehicle-detail">
                                        <span>نوع الوقود:</span>
                                        <span>{{ $vehicle->fuel_type_text }}</span>
                                    </div>
                                    <div class="print-vehicle-detail">
                                        <span>المسافة:</span>
                                        <span>{{ number_format($vehicle->mileage) }} كم</span>
                                    </div>
                                </div>

                                @php
                                    $currentAssignment = $vehicle->vehicleAssignments->whereNull('return_date')->first();
                                @endphp

                                @if ($currentAssignment)
                                    <div class="print-user-badge">
                                        <i class="fas fa-user"></i>
                                        @if ($currentAssignment->employee)
                                            <span>{{ $currentAssignment->employee->name }}</span>
                                        @elseif($currentAssignment->boardMember)
                                            <span>{{ $currentAssignment->boardMember->name }}</span>
                                        @endif
                                    </div>
                                @else
                                    <div class="print-user-badge" style="background: #7f8c8d;">
                                        <i class="fas fa-store"></i>متاحة بالمخزن
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="print-footer">
                    تم إنشاء هذا التقرير بواسطة نظام إدارة السيارات بالشئون الإدارية
                </div>
            </div>

            <!-- عرض الجدول -->
            <div class="table-container no-print" id="tableView" style="display: none;">
                <div class="table-responsive">
                    <table class="table vehicles-table DataTable" id="vehiclesDataTable">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center" width="60">الصورة</th>
                                <th class="text-center">اسم السيارة</th>
                                <th class="text-center">الموديل</th>
                                <th class="text-center">رقم اللوحة</th>
                                <th class="text-center">النوع</th>
                                <th class="text-center">الحالة</th>
                                <th class="text-center">المستخدم الحالي</th>
                                <th class="text-center">المشروع الحالي</th>
                                <th class="text-center">المسافة (كم)</th>
                                <th class="text-center">نوع الوقود</th>
                                <th class="text-center" width="120">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vehicles as $vehicle)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($vehicle->photos->count() > 0)
                                            @php
                                                $mainPhoto = $vehicle->photos->where('is_main', true)->first() ?? $vehicle->photos->first();
                                            @endphp
                                            <img src="{{ asset('public/storage/' . $mainPhoto->photo_path) }}"
                                                class="table-img" alt="{{ $vehicle->name }}">
                                        @else
                                            <div class="table-img bg-light d-flex align-items-center justify-content-center">
                                                <i class="fas fa-car text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $vehicle->name }}</strong>
                                    </td>
                                    <td>{{ $vehicle->model }} - {{ $vehicle->year }}</td>
                                    <td>
                                        <strong>{{ $vehicle->plate_number }}</strong>
                                    </td>
                                    <td>
                                        <span class="table-badge table-badge-type">
                                            <i class="fas fa-{{ $vehicle->type == 'heavy' ? 'truck' : ($vehicle->type == 'pickup' ? 'truck-pickup' : 'car') }} me-1"></i>
                                            {{ $vehicle->type_text }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="table-badge 
                                            @if ($vehicle->status == 'active') table-badge-status-active
                                            @elseif($vehicle->status == 'maintenance') table-badge-status-maintenance
                                            @else table-badge-status-out @endif">
                                            {{ $vehicle->status_text }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $currentAssignment = $vehicle->vehicleAssignments->whereNull('return_date')->first();
                                        @endphp
                                    
                                        @if ($currentAssignment)
                                            <span class="table-user-badge">
                                                <i class="fas fa-user me-1"></i>
                                                @if ($currentAssignment->employee)
                                                    <span>{{ $currentAssignment->employee->name }}</span>
                                                @elseif($currentAssignment->boardMember)
                                                    <span>{{ $currentAssignment->boardMember->name }}</span>
                                                @endif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-store me-1"></i>متاحة
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $currentAssignment = $vehicle->vehicleAssignments->whereNull('return_date')->first();
                                        @endphp

                                        @if($currentAssignment)
                                            @if($currentAssignment->employee && $currentAssignment->employee->project)
                                                <span class="project-badge">
                                                    <i class="fas fa-building me-1"></i>{{ $currentAssignment->employee->project->name }}
                                                </span>
                                            @elseif($currentAssignment->boardMember && $currentAssignment->boardMember->project)
                                                <span class="project-badge">
                                                    <i class="fas fa-building me-1"></i>{{ $currentAssignment->boardMember->project->name }}
                                                </span>
                                            @elseif($currentAssignment->boardMember && $currentAssignment->boardMember->site)
                                                <span class="site-badge">
                                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $currentAssignment->boardMember->site->name }}
                                                </span>
                                            @else
                                                <span class="text-muted small">
                                                    <i class="fas fa-minus me-1"></i>غير محدد
                                                </span>
                                            @endif
                                        @else
                                            @if($vehicle->current_location && $vehicle->currentProject)
                                                <span class="project-badge">
                                                    <i class="fas fa-building me-1"></i>{{ $vehicle->currentProject->name }}
                                                </span>
                                            @else
                                                <span class="text-muted small">
                                                    <i class="fas fa-minus me-1"></i>غير محدد
                                                </span>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{ number_format($vehicle->mileage) }}</td>
                                    <td>{{ $vehicle->fuel_type_text }}</td>
                                    <td class="table-actions">
                                        <a href="{{ route('vehicles.show', $vehicle->id) }}"
                                            class="btn btn-outline-primary btn-sm" title="عرض التفاصيل">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- شبكة السيارات -->
            <div class="row no-print" id="gridView">
                @if ($vehicles->count() > 0)
                    @foreach ($vehicles as $vehicle)
                        <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-3">
                            <div class="card vehicle-card h-100">
                                <div class="position-relative">
                                    <div class="vehicle-img-container"
                                        style="height: 160px; overflow: hidden; position: relative;">
                                        @if ($vehicle->photos->count() > 0)
                                            @foreach ($vehicle->photos as $index => $photo)
                                                <img src="{{ asset('public/storage/' . $photo->photo_path) }}"
                                                    class="vehicle-img vehicle-photo-{{ $vehicle->id }} @if ($index > 0) d-none @endif"
                                                    alt="{{ $vehicle->name }}" data-vehicle-id="{{ $vehicle->id }}"
                                                    data-photo-index="{{ $index }}">
                                            @endforeach
                                        @else
                                            <div class="vehicle-img bg-light d-flex align-items-center justify-content-center">
                                                <i class="fas fa-car fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <span class="vehicle-badge badge bg-{{ $vehicle->type == 'heavy' ? 'warning' : ($vehicle->type == 'pickup' ? 'success' : 'info') }}">
                                        <i class="fas fa-{{ $vehicle->type == 'heavy' ? 'truck' : ($vehicle->type == 'pickup' ? 'truck-pickup' : 'car') }} me-1"></i>
                                        {{ $vehicle->type_text }}
                                    </span>

                                    <span class="status-badge badge bg-{{ $vehicle->status == 'active' ? 'success' : ($vehicle->status == 'maintenance' ? 'warning' : 'danger') }}">
                                        {{ $vehicle->status_text }}
                                    </span>
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title text-primary">{{ $vehicle->name }}</h5>
                                    <p class="card-text text-muted mb-1">
                                        <i class="fas fa-tag me-1"></i>{{ $vehicle->model }} - {{ $vehicle->year }}
                                    </p>
                                    <p class="card-text mb-1">
                                        <i class="fas fa-hashtag me-1"></i>
                                        <strong>{{ $vehicle->plate_number }}</strong>
                                    </p>

                                    @php
                                        $currentAssignment = $vehicle->vehicleAssignments->whereNull('return_date')->first();
                                    @endphp

                                    @if ($currentAssignment)
                                        <div class="user-badge">
                                            <i class="fas fa-user me-1"></i>
                                            @if ($currentAssignment->employee)
                                                <span>{{ $currentAssignment->employee->name }}</span>
                                            @elseif($currentAssignment->boardMember)
                                                <span>{{ $currentAssignment->boardMember->name }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="badge bg-secondary mt-1">
                                            <i class="fas fa-store me-1"></i>متاحة
                                        </div>
                                    @endif

                                    <div class="row g-1 mb-2 mt-2 vehicle-specs">
                                        <div class="col-6">
                                            <small class="text-muted">
                                                <i class="fas fa-gas-pump me-1"></i>
                                                {{ $vehicle->fuel_type_text }}
                                            </small>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">
                                                <i class="fas fa-tachometer-alt me-1"></i>
                                                {{ number_format($vehicle->mileage) }} كم
                                            </small>
                                        </div>
                                    </div>

                                    <div class="action-buttons d-flex justify-content-between mt-2">
                                        <a href="{{ route('vehicles.show', $vehicle->id) }}"
                                            class="btn btn-outline-primary btn-sm flex-fill mx-1">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-car fa-3x text-muted"></i>
                        </div>
                        <h5 class="text-muted">لا توجد سيارات مسجلة</h5>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
    // ========== دالة تبديل فلتر الأشخاص ==========
    function togglePersonsFilter() {
        const container = document.getElementById('personsButtonsContainer');
        const icon = document.getElementById('personsToggleIcon');
        
        if (!container || !icon) return;
        
        if (container.style.display === 'none' || container.style.display === '') {
            container.style.display = 'flex';
            icon.className = 'fas fa-chevron-up text-white-50';
        } else {
            container.style.display = 'none';
            icon.className = 'fas fa-chevron-down text-white-50';
        }
    }

    // ========== الـ DOMContentLoaded الرئيسي ==========
    document.addEventListener('DOMContentLoaded', function() {
        const searchForm = document.getElementById('searchForm');
        const searchInput = document.getElementById('searchInput');
        const typeInput = document.getElementById('typeInput');
        const entityInput = document.getElementById('entityInput');
        const assignmentInput = document.getElementById('assignmentInput');

        const gridViewBtn = document.getElementById('gridViewBtn');
        const tableViewBtn = document.getElementById('tableViewBtn');
        const gridView = document.getElementById('gridView');
        const tableView = document.getElementById('tableView');

        const selectedEntities = new Set();
        const selectedPersons = new Set();

        // ========== التبديل بين العرضين ==========
        gridViewBtn.addEventListener('click', function() {
            gridViewBtn.classList.add('active');
            tableViewBtn.classList.remove('active');
            gridView.style.display = 'flex';
            tableView.style.display = 'none';
            localStorage.setItem('vehicleView', 'grid');
        });

        tableViewBtn.addEventListener('click', function() {
            tableViewBtn.classList.add('active');
            gridViewBtn.classList.remove('active');
            tableView.style.display = 'block';
            gridView.style.display = 'none';
            localStorage.setItem('vehicleView', 'table');
        });

        const savedView = localStorage.getItem('vehicleView') || 'grid';
        if (savedView === 'table') {
            tableViewBtn.click();
        } else {
            gridViewBtn.click();
        }

        // ========== دوال مساعدة ==========
        function updateSelectedCounter() {
            const count = selectedEntities.size;
            const counterElement = document.getElementById('selectedCount');
            const applyBtn = document.getElementById('applyMultiFilter');
            const clearBtn = document.getElementById('clearMultiFilter');

            if (counterElement) counterElement.textContent = count;

            const urlParams = new URLSearchParams(window.location.search);
            const hasUrlFilter = urlParams.has('search') || urlParams.has('type') || urlParams.has('entity') || 
                urlParams.has('assignment_status') || urlParams.getAll('entities[]').length > 0 || 
                urlParams.getAll('persons[]').length > 0;

            if (count > 0 || hasUrlFilter) {
                if (applyBtn) {
                    applyBtn.style.display = 'inline-block';
                    applyBtn.innerHTML = '<i class="fas fa-check-circle me-1"></i> تطبيق الفلتر (' + count + ')';
                }
                if (clearBtn) clearBtn.style.display = 'inline-block';
            } else {
                if (applyBtn) applyBtn.style.display = 'none';
                if (clearBtn) clearBtn.style.display = 'none';
            }
        }

        function updatePersonsCounter() {
            const count = selectedPersons.size;
            const applyBtn = document.getElementById('applyPersonFilter');
            const actionsDiv = document.getElementById('personsActions');
            const counterElement = document.getElementById('selectedPersonCount');

            if (counterElement) counterElement.textContent = count;
            if (actionsDiv) actionsDiv.style.display = count > 0 ? 'block' : 'none';
            if (applyBtn) applyBtn.innerHTML = '<i class="fas fa-check-circle me-1"></i> تطبيق الفلتر (' + count + ')';
        }

        // ========== الفلاتر ==========
        document.querySelectorAll('.all-filter').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                window.location.href = window.location.origin + window.location.pathname;
            });
        });

        document.querySelectorAll('.type-filter').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const url = new URL(window.location.origin + window.location.pathname);
                url.searchParams.set('type', this.dataset.type);
                window.location.href = url.toString();
            });
        });

        document.querySelectorAll('.assignment-filter').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const url = new URL(window.location.origin + window.location.pathname);
                url.searchParams.set('assignment_status', this.dataset.assignment);
                window.location.href = url.toString();
            });
        });

        // ========== الفلتر المتعدد ==========
        document.querySelectorAll('.multi-entity-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const entityValue = this.dataset.type + '_' + this.dataset.id;
                const entityName = this.dataset.name;

                if (selectedEntities.has(entityValue)) {
                    selectedEntities.delete(entityValue);
                    this.classList.remove('selected');
                    this.innerHTML = '<i class="far fa-square me-1"></i> ' + entityName;
                } else {
                    selectedEntities.add(entityValue);
                    this.classList.add('selected');
                    this.innerHTML = '<i class="fas fa-check-square me-1"></i> ' + entityName;
                }

                updateSelectedCounter();
            });
        });

        const applyMultiFilterBtn = document.getElementById('applyMultiFilter');
        if (applyMultiFilterBtn) {
            applyMultiFilterBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (selectedEntities.size > 0) {
                    const url = new URL(window.location.origin + window.location.pathname);
                    selectedEntities.forEach(entity => {
                        url.searchParams.append('entities[]', entity);
                    });
                    window.location.href = url.toString();
                }
            });
        }

        const clearMultiFilterBtn = document.getElementById('clearMultiFilter');
        if (clearMultiFilterBtn) {
            clearMultiFilterBtn.addEventListener('click', function(e) {
                e.preventDefault();
                window.location.href = "{{ route('vehicles.index') }}";
            });
        }

        // ========== فلتر الأشخاص ==========
        const toggleBtn = document.getElementById('personsFilterToggle');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                togglePersonsFilter();
            });
        }

        document.querySelectorAll('.person-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const personValue = this.dataset.type + '_' + this.dataset.id;
                const personName = this.dataset.name;

                if (selectedPersons.has(personValue)) {
                    selectedPersons.delete(personValue);
                    this.classList.remove('selected');
                    this.innerHTML = '<i class="far fa-square me-1"></i> 👤 ' + personName;
                } else {
                    selectedPersons.add(personValue);
                    this.classList.add('selected');
                    this.innerHTML = '<i class="fas fa-check-square me-1"></i> 👤 ' + personName;
                }

                updatePersonsCounter();
            });
        });

        document.getElementById('applyPersonFilter')?.addEventListener('click', function(e) {
            e.preventDefault();
            if (selectedPersons.size > 0) {
                const url = new URL(window.location.origin + window.location.pathname);
                selectedPersons.forEach(person => {
                    url.searchParams.append('persons[]', person);
                });
                window.location.href = url.toString();
            }
        });

        document.getElementById('clearPersonFilter')?.addEventListener('click', function(e) {
            e.preventDefault();
            const url = new URL(window.location.origin + window.location.pathname);
            url.searchParams.delete('persons[]');
            window.location.href = url.toString();
        });

        // ========== نظام البحث بالعلامات ==========
        const tagsContainer = document.getElementById('searchTagsContainer');
        const tagsWrapper = document.getElementById('searchTags');
        let searchTerms = [];
        let typingTimer = null;

        function updateTagsUI() {
            tagsWrapper.querySelectorAll('.search-tag').forEach(tag => tag.remove());
            
            searchTerms.forEach(term => {
                const tag = document.createElement('span');
                tag.className = 'badge bg-primary rounded-pill px-3 py-2 search-tag';
                tag.dataset.term = term;
                tag.innerHTML = `
                    <i class="fas fa-user me-1"></i>
                    ${term}
                    <button type="button" class="btn-close btn-close-white ms-2 remove-search-tag" 
                            style="font-size: 8px;" aria-label="إزالة"></button>
                `;
                tagsWrapper.appendChild(tag);
            });
            
            let clearBtn = tagsWrapper.querySelector('#clearAllSearchTags');
            if (searchTerms.length > 0) {
                if (!clearBtn) {
                    clearBtn = document.createElement('button');
                    clearBtn.type = 'button';
                    clearBtn.className = 'btn btn-danger btn-sm rounded-pill';
                    clearBtn.id = 'clearAllSearchTags';
                    clearBtn.innerHTML = '<i class="fas fa-times me-1"></i>مسح الكل';
                    tagsWrapper.appendChild(clearBtn);
                }
            } else if (clearBtn) {
                clearBtn.remove();
            }
            
            searchInput.value = searchTerms.join(', ');
        }

        function removeTag(term) {
            searchTerms = searchTerms.filter(t => t !== term);
            updateTagsUI();
            
            if (searchTerms.length === 0) {
                tagsContainer.style.display = 'none';
                searchInput.value = '';
            }
            searchForm.submit();
        }

        tagsWrapper.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-search-tag');
            if (removeBtn) {
                const tag = removeBtn.closest('.search-tag');
                if (tag) removeTag(tag.dataset.term);
            }
            
            const clearBtn = e.target.closest('#clearAllSearchTags');
            if (clearBtn) {
                searchTerms = [];
                searchInput.value = '';
                searchForm.submit();
            }
        });

        // ========== تحميل التحديدات من URL ==========
        function loadSelectionsFromURL() {
            const urlParams = new URLSearchParams(window.location.search);

            const entitiesParam = urlParams.getAll('entities[]');
            entitiesParam.forEach(entity => {
                if (entity) {
                    selectedEntities.add(entity);
                    const parts = entity.split('_');
                    const btn = document.querySelector('.multi-entity-btn[data-type="' + parts[0] + '"][data-id="' + parts[1] + '"]');
                    if (btn) {
                        btn.classList.add('selected');
                        btn.innerHTML = '<i class="fas fa-check-square me-1"></i> ' + btn.dataset.name;
                    }
                }
            });

            const personsParam = urlParams.getAll('persons[]');
            personsParam.forEach(person => {
                if (person) {
                    selectedPersons.add(person);
                    const parts = person.split('_');
                    const btn = document.querySelector('.person-btn[data-type="' + parts[0] + '"][data-id="' + parts[1] + '"]');
                    if (btn) {
                        btn.classList.add('selected');
                        btn.innerHTML = '<i class="fas fa-check-square me-1"></i> 👤 ' + btn.dataset.name;
                    }
                }
            });

            updateSelectedCounter();
            updatePersonsCounter();

            const badge = document.getElementById('personsCountBadge');
            if (badge) badge.textContent = personsParam.length;
        }

        loadSelectionsFromURL();
    });

    // ========== دالة الطباعة المحسّنة ==========
    function printVehicles() {
        const isTableView = document.getElementById('tableView').style.display === 'block';
        
        let contentToPrint = '';
        
        if (isTableView) {
            contentToPrint = buildTablePrintContent();
        } else {
            contentToPrint = document.getElementById('print-section').innerHTML;
        }
        
        if (!contentToPrint || contentToPrint.trim() === '') {
            alert('لا يوجد محتوى للطباعة');
            return;
        }
        
        const printFrame = document.createElement('iframe');
        printFrame.style.position = 'fixed';
        printFrame.style.right = '0';
        printFrame.style.bottom = '0';
        printFrame.style.width = '0';
        printFrame.style.height = '0';
        printFrame.style.border = '0';
        printFrame.style.opacity = '0';
        printFrame.style.pointerEvents = 'none';
        document.body.appendChild(printFrame);

        const printDoc = printFrame.contentWindow.document;
        
        const html = `<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
<meta charset="UTF-8">
<title>تقرير أسطول السيارات</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; padding: 15px; background: #fff; }

.print-header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #2c3e50; padding-bottom: 12px; }
.print-header h1 { color: #2c3e50; font-size: 24px; margin-bottom: 6px; font-weight: bold; }
.print-date { color: #7f8c8d; font-size: 12px; }

.print-stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 15px; }
.print-stat-card { background: #f8f9fa; border: 2px solid #e9ecef; border-radius: 8px; padding: 10px; text-align: center; }
.print-stat-number { font-size: 20px; font-weight: bold; color: #2c3e50; display: block; }
.print-stat-label { font-size: 11px; color: #7f8c8d; font-weight: 600; }

.print-models-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px; padding: 12px; margin: 12px 0; }
.print-models-title { text-align: center; margin-bottom: 8px; font-size: 13px; font-weight: bold; }
.print-models-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(90px, 1fr)); gap: 6px; }
.print-model-item { background: rgba(255,255,255,0.2); border-radius: 6px; padding: 6px; text-align: center; }
.print-model-number { font-size: 15px; font-weight: 800; display: block; }
.print-model-name { font-size: 9px; opacity: 0.9; }

.print-vehicle-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px; margin-top: 15px; }
.print-vehicle-card { border: 2px solid #e9ecef; border-radius: 8px; overflow: hidden; background: white; page-break-inside: avoid; }
.print-vehicle-img-container { height: 90px; overflow: hidden; background: #f8f9fa; display: flex; align-items: center; justify-content: center; }
.print-vehicle-img { width: 100%; height: 100%; object-fit: cover; }
.print-vehicle-icon { font-size: 36px; color: #6c757d; }
.print-vehicle-content { padding: 8px; }
.print-vehicle-title { color: #2c3e50; margin-bottom: 6px; font-size: 14px; font-weight: bold; }
.print-badge { display: inline-block; padding: 2px 7px; border-radius: 5px; font-size: 9px; margin: 1px; font-weight: 600; }
.print-badge-type { background: #3498db; color: white; }
.print-badge-status { background: #2ecc71; color: white; }
.print-badge-status-maintenance { background: #f39c12; color: white; }
.print-badge-status-out { background: #e74c3c; color: white; }
.print-vehicle-details { margin: 6px 0; }
.print-vehicle-detail { margin-bottom: 3px; font-size: 10px; display: flex; justify-content: space-between; }
.print-user-badge { background: #27ae60; color: white; padding: 3px 8px; border-radius: 10px; font-size: 9px; display: inline-block; margin-top: 6px; }

.print-table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 10px; }
.print-table th, .print-table td { border: 1px solid #333; padding: 5px 6px; text-align: center; vertical-align: middle; color: #000; }
.print-table thead th { background: #d9d9d9 !important; color: #000 !important; font-weight: bold; }
.print-table tbody tr { page-break-inside: avoid; }
.print-table tbody tr:nth-child(even) { background: #f5f5f5; }
.print-table thead { display: table-header-group; }
.print-table img.print-table-img { width: 38px; height: 30px; object-fit: cover; border-radius: 3px; }

.print-table .p-badge { display: inline-block; padding: 2px 6px; border-radius: 10px; font-size: 9px; font-weight: 600; }
.print-table .p-badge-type { background: #e3f2fd; color: #1976d2; }
.print-table .p-badge-active { background: #e8f5e9; color: #2e7d32; }
.print-table .p-badge-maint { background: #fff3e0; color: #e65100; }
.print-table .p-badge-out { background: #ffebee; color: #c62828; }

.print-footer { text-align: center; margin-top: 20px; padding-top: 12px; border-top: 2px solid #dee2e6; color: #7f8c8d; font-size: 10px; }

@page { size: A4 landscape; margin: 1cm; }
@media print {
    body { padding: 0; margin: 0; }
    .print-table { font-size: 9px; }
    .print-table th, .print-table td { padding: 4px; }
    .print-table tr { page-break-inside: avoid; page-break-after: auto; }
}
</style>
</head>
<body>${contentToPrint}</body>
</html>`;
        
        printDoc.open();
        printDoc.write(html);
        printDoc.close();
        
        setTimeout(() => {
            try {
                printFrame.contentWindow.focus();
                printFrame.contentWindow.print();
            } catch (e) {
                console.error('خطأ في الطباعة:', e);
            }
            setTimeout(() => {
                if (printFrame.parentNode) {
                    document.body.removeChild(printFrame);
                }
            }, 2000);
        }, 600);
    }

    // ========== بناء محتوى طباعة الجدول ==========
    function buildTablePrintContent() {
        const tableEl = document.querySelector('#tableView .vehicles-table');
        if (!tableEl) return '';

        let rowsData = [];
        let headersData = [];

        // محاولة استخدام DataTable API أولاً
        if (window.jQuery && jQuery.fn.DataTable && jQuery.fn.DataTable.isDataTable(tableEl)) {
            const dt = jQuery(tableEl).DataTable();
            
            dt.columns().every(function () {
                headersData.push(jQuery(this.header()).text().trim());
            });
            
            dt.rows({ search: 'applied' }).every(function () {
                const node = this.node();
                const cells = [];
                jQuery(node).find('td').each(function () {
                    cells.push(jQuery(this).html());
                });
                rowsData.push(cells);
            });
        } else {
            // Fallback: اقرأ من DOM مباشرة
            const thead = tableEl.querySelector('thead tr');
            const tbody = tableEl.querySelector('tbody');
            
            if (thead) {
                thead.querySelectorAll('th').forEach(th => {
                    headersData.push(th.textContent.trim());
                });
            }
            
            if (tbody) {
                tbody.querySelectorAll('tr').forEach(tr => {
                    const cells = [];
                    tr.querySelectorAll('td').forEach(td => {
                        cells.push(td.innerHTML);
                    });
                    rowsData.push(cells);
                });
            }
        }

        if (rowsData.length === 0) {
            return '<p style="text-align:center;padding:20px;">لا توجد بيانات للطباعة</p>';
        }

        // إزالة آخر عمود (الإجراءات)
        const cleanHeaders = headersData.slice(0, -1);
        const cleanRows = rowsData.map(row => row.slice(0, -1));

        // بناء الجدول
        let tableHTML = '<table class="print-table"><thead><tr>';
        cleanHeaders.forEach(h => {
            tableHTML += `<th>${h}</th>`;
        });
        tableHTML += '</tr></thead><tbody>';
        
        cleanRows.forEach(row => {
            tableHTML += '<tr>';
            row.forEach(cellHTML => {
                let cleanHTML = cellHTML;
                
                cleanHTML = cleanHTML.replace(/class="table-img[^"]*"/g, 'class="print-table-img"');
                cleanHTML = cleanHTML.replace(/table-badge-type/g, 'p-badge p-badge-type');
                cleanHTML = cleanHTML.replace(/table-badge-status-active/g, 'p-badge p-badge-active');
                cleanHTML = cleanHTML.replace(/table-badge-status-maintenance/g, 'p-badge p-badge-maint');
                cleanHTML = cleanHTML.replace(/table-badge-status-out/g, 'p-badge p-badge-out');
                cleanHTML = cleanHTML.replace(/class="table-badge([^"]*)"/g, 'class="p-badge$1"');
                cleanHTML = cleanHTML.replace(/table-user-badge/g, 'p-badge p-badge-active');
                cleanHTML = cleanHTML.replace(/class="badge[^"]*"/g, 'class="p-badge p-badge-type"');
                cleanHTML = cleanHTML.replace(/<i class="[^"]*"><\/i>/g, '');
                
                tableHTML += `<td>${cleanHTML}</td>`;
            });
            tableHTML += '</tr>';
        });
        tableHTML += '</tbody></table>';

        const printSection = document.getElementById('print-section');
        const headerHTML = printSection.querySelector('.print-header')?.outerHTML || '';
        const statsHTML = printSection.querySelector('.print-stats-grid')?.outerHTML || '';
        const modelsHTML = printSection.querySelector('.print-models-section')?.outerHTML || '';
        const footerHTML = printSection.querySelector('.print-footer')?.outerHTML || '';

        return `
            ${headerHTML}
            ${statsHTML}
            ${modelsHTML}
            <div style="margin-top: 15px;">
                ${tableHTML}
            </div>
            ${footerHTML}
        `;
    }

    // ========== دالة طباعة إحصائيات الموديلات ==========
    function printModelStats() {
        const printFrame = document.createElement('iframe');
        printFrame.style.position = 'fixed';
        printFrame.style.right = '0';
        printFrame.style.bottom = '0';
        printFrame.style.width = '0';
        printFrame.style.height = '0';
        printFrame.style.border = '0';
        printFrame.style.opacity = '0';
        document.body.appendChild(printFrame);

        const printWin = printFrame.contentWindow;
        const printDoc = printWin.document;

        const urlParams = new URLSearchParams(window.location.search);
        const searchText = urlParams.get('search') || '';
        const typeFilter = urlParams.get('type') || '';
        const assignmentFilter = urlParams.get('assignment_status') || '';
        const entitiesParam = urlParams.getAll('entities[]') || [];

        let typeText = '';
        if (typeFilter === 'light') typeText = 'سيارات عادية';
        else if (typeFilter === 'heavy') typeText = 'نقليات ثقيلة';
        else if (typeFilter === 'pickup') typeText = 'سيارات نقل';

        let assignmentText = '';
        if (assignmentFilter === 'without_employee') assignmentText = 'السيارات المتاحة (بدون موظفين)';

        const selectedEntitiesNames = [];
        entitiesParam.forEach(entity => {
            const [type, id] = entity.split('_');
            const btn = document.querySelector(`.multi-entity-btn[data-type="${type}"][data-id="${id}"]`);
            if (btn) selectedEntitiesNames.push(btn.dataset.name);
        });

        const now = new Date();
        const printDate = now.toLocaleDateString('ar-EG', {
            year: 'numeric', month: 'long', day: 'numeric',
            weekday: 'long', hour: '2-digit', minute: '2-digit'
        });

        const modelItems = Array.from(document.querySelectorAll('.model-stat-item'));
        const totalModelsCount = modelItems.length;

        let totalVehiclesCount = 0;
        modelItems.forEach(item => {
            const numText = item.querySelector('.model-stat-number')?.textContent || '0';
            totalVehiclesCount += parseInt(numText.replace(/[^0-9]/g, ''), 10) || 0;
        });

        const printContent = `<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
<meta charset="UTF-8">
<title>تقرير توزيع السيارات حسب الموديل</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.5; color: #333; background: #fff; padding: 26px 30px; }
.print-container { max-width: 800px; margin: 0 auto; }
.report-header { text-align: center; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #2c3e50; }
.company-name { font-size: 24px; font-weight: 700; color: #2c3e50; margin-bottom: 6px; }
.report-title { font-size: 20px; font-weight: 600; color: #2c3e50; margin: 8px 0; }
.filters-section { background-color: #f9fafc; border: 1px solid #e0e4ed; border-radius: 8px; padding: 14px; margin-bottom: 20px; }
.filters-title { font-size: 14px; font-weight: 600; color: #2c3e50; margin-bottom: 10px; text-align: center; }
.filter-list { display: flex; flex-wrap: wrap; gap: 10px; }
.filter-item { display: flex; flex-direction: column; min-width: 120px; }
.filter-label { font-size: 11px; font-weight: 600; color: #2c3e50; margin-bottom: 4px; }
.filter-value { font-size: 13px; background-color: #eef2f7; color: #4a5568; padding: 4px 8px; border-radius: 4px; text-align: center; }
.no-filters { text-align: center; font-size: 13px; color: #7a869a; font-style: italic; }
.summary-row { display: flex; justify-content: center; gap: 20px; margin: 20px 0; }
.summary-card { text-align: center; padding: 12px 20px; background: linear-gradient(135deg, #3498db, #2980b9); color: white; border-radius: 8px; min-width: 130px; }
.summary-number { font-size: 24px; font-weight: 800; display: block; margin-bottom: 4px; }
.summary-label { font-size: 12px; opacity: 0.9; }
.models-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 14px; margin: 20px 0; }
.model-card { background: linear-gradient(135deg, #2ecc71, #27ae60); color: white; border-radius: 10px; padding: 14px 8px; text-align: center; }
.model-number { font-size: 20px; font-weight: 800; display: block; margin-bottom: 6px; }
.model-name { font-size: 11px; opacity: 0.95; font-weight: 500; }
.print-footer { margin-top: 28px; padding-top: 16px; border-top: 1px solid #e0e4ed; text-align: center; font-size: 11px; color: #7a869a; }
.company-logo { max-width: 100px; margin-bottom: 15px; }
@media print {
    body { padding: 12mm 18mm; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    @page { size: A4; margin: 12mm; }
}
</style>
</head>
<body>
<div class="print-container">
    <header class="report-header">
        <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo">
        <h2 class="company-name">{{ config('app.company_name', 'الشركة') }}</h2>
        <h1 class="report-title">تقرير توزيع السيارات حسب الموديل</h1>
    </header>

    <section class="filters-section">
        <h2 class="filters-title">المعايير المطبَّقة</h2>
        ${searchText || typeText || assignmentText || selectedEntitiesNames.length > 0
            ? `<div class="filter-list">
                ${searchText ? `<div class="filter-item"><span class="filter-label">البحث</span><span class="filter-value">${searchText}</span></div>` : ''}
                ${typeText ? `<div class="filter-item"><span class="filter-label">نوع السيارة</span><span class="filter-value">${typeText}</span></div>` : ''}
                ${assignmentText ? `<div class="filter-item"><span class="filter-label">حالة التوظيف</span><span class="filter-value">${assignmentText}</span></div>` : ''}
                ${selectedEntitiesNames.length > 0 ? `<div class="filter-item"><span class="filter-label">المشاريع/المواقع</span><span class="filter-value">${selectedEntitiesNames.join(' ، ')}</span></div>` : ''}
            </div>`
            : `<p class="no-filters">لا توجد معايير مطبَّقة – عرض جميع السجلات</p>`
        }
    </section>

    <div class="summary-row">
        <div class="summary-card">
            <span class="summary-number">${totalVehiclesCount}</span>
            <span class="summary-label">إجمالي السيارات</span>
        </div>
        <div class="summary-card">
            <span class="summary-number">${totalModelsCount}</span>
            <span class="summary-label">عدد الموديلات</span>
        </div>
    </div>

    <div class="models-grid">
        ${modelItems.map(item => {
            const number = item.querySelector('.model-stat-number')?.textContent?.trim() || '0';
            const name = item.querySelector('.model-stat-name')?.textContent?.trim() || 'مجهول';
            return `<div class="model-card"><span class="model-number">${number}</span><span class="model-name">${name}</span></div>`;
        }).join('')}
    </div>

    <footer class="print-footer">
        نظام إدارة السيارات | تم إنشاء التقرير تلقائيًا في: ${printDate}
    </footer>
</div>
</body>
</html>`;

        printDoc.open();
        printDoc.write(printContent);
        printDoc.close();

        printWin.addEventListener('load', () => {
            printWin.focus();
            setTimeout(() => {
                printWin.print();
                setTimeout(() => {
                    if (printFrame.parentNode) {
                        document.body.removeChild(printFrame);
                    }
                }, 1500);
            }, 300);
        });
    }
    </script>
@endsection