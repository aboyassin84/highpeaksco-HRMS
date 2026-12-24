{{-- resources/views/custody/index.blade.php --}}
@extends('layouts.app')

@section('title', 'إدارة العهد')

@section('content')
<div class="custody-dashboard">
    {{-- Hero Section --}}
    <div class="hero-section mb-2">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="hero-content">
                        <div class="hero-badge mb-2">
                            <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-chart-line me-2"></i> نظام إدارة العهد
                            </span>
                        </div>
                        <h4 class="display-6 fw-bold mb-2">
                            إدارة <span class="text-gradient">العهد</span>
                        </h4>
                        <p class="text-muted fs-5 mb-0">
                            منصة متكاملة لإدارة جميع أنواع العهد للموظفين، مع إمكانية التتبع والطباعة
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Cards Premium --}}
    <div class="stats-premium-section mb-5">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="stat-card stat-card-devices" onclick="filterByType('devices')">
                        <div class="stat-card-inner">
                            <div class="stat-card-header">
                                <div class="stat-card-icon">
                                    <i class="fas fa-laptop"></i>
                                </div>
                                <div class="stat-card-content">
                                    <h2 class="stat-card-number stats-devices">{{ $stats['devices'] }}</h2>
                                    <p class="stat-card-label">الأجهزة</p>
                                </div>
                            </div>
                            <div class="stat-card-footer">
                                <span class="stat-percentage">من إجمالي العهد</span>
                                <span class="stat-value">
                                    {{ $allCustodyCount > 0 ? round(($stats['devices'] / $allCustodyCount) * 100, 1) : 0 }}%
                                </span>
                            </div>
                            <div class="stat-card-progress">
                                <div class="progress-bar" style="width: {{ $allCustodyCount > 0 ? ($stats['devices'] / $allCustodyCount) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card stat-card-sim" onclick="filterByType('sim_cards')">
                        <div class="stat-card-inner">
                            <div class="stat-card-header">
                                <div class="stat-card-icon">
                                    <i class="fas fa-sim-card"></i>
                                </div>
                                <div class="stat-card-content">
                                    <h2 class="stat-card-number stats-sim">{{ $stats['sim_cards'] }}</h2>
                                    <p class="stat-card-label">شرائح الموبايل</p>
                                </div>
                            </div>
                            <div class="stat-card-footer">
                                <span class="stat-percentage">من إجمالي العهد</span>
                                <span class="stat-value">
                                    {{ $allCustodyCount > 0 ? round(($stats['sim_cards'] / $allCustodyCount) * 100, 1) : 0 }}%
                                </span>
                            </div>
                            <div class="stat-card-progress">
                                <div class="progress-bar" style="width: {{ $allCustodyCount > 0 ? ($stats['sim_cards'] / $allCustodyCount) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card stat-card-cars" onclick="filterByType('cars')">
                        <div class="stat-card-inner">
                            <div class="stat-card-header">
                                <div class="stat-card-icon">
                                    <i class="fas fa-car"></i>
                                </div>
                                <div class="stat-card-content">
                                    <h2 class="stat-card-number stats-cars">{{ $stats['cars'] }}</h2>
                                    <p class="stat-card-label">السيارات</p>
                                </div>
                            </div>
                            <div class="stat-card-footer">
                                <span class="stat-percentage">من إجمالي العهد</span>
                                <span class="stat-value">
                                    {{ $allCustodyCount > 0 ? round(($stats['cars'] / $allCustodyCount) * 100, 1) : 0 }}%
                                </span>
                            </div>
                            <div class="stat-card-progress">
                                <div class="progress-bar" style="width: {{ $allCustodyCount > 0 ? ($stats['cars'] / $allCustodyCount) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card stat-card-census" onclick="filterByType('census_cards')">
                        <div class="stat-card-inner">
                            <div class="stat-card-header">
                                <div class="stat-card-icon">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <div class="stat-card-content">
                                    <h2 class="stat-card-number stats-census">{{ $stats['census_cards'] }}</h2>
                                    <p class="stat-card-label">بطاقات الحصر</p>
                                </div>
                            </div>
                            <div class="stat-card-footer">
                                <span class="stat-percentage">من إجمالي العهد</span>
                                <span class="stat-value">
                                    {{ $allCustodyCount > 0 ? round(($stats['census_cards'] / $allCustodyCount) * 100, 1) : 0 }}%
                                </span>
                            </div>
                            <div class="stat-card-progress">
                                <div class="progress-bar" style="width: {{ $allCustodyCount > 0 ? ($stats['census_cards'] / $allCustodyCount) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Summary Card --}}
            <div class="row mt-4">
                <div class="col-12">
                    <div class="total-summary-card">
                        <div class="total-summary-content">
                            <div class="total-summary-item">
                                <div class="total-icon">
                                    <i class="fas fa-chart-simple"></i>
                                </div>
                                <div class="total-info">
                                    <span class="total-label">إجمالي العهد</span>
                                    <strong class="total-number all-count">{{ $allCustodyCount }}</strong>
                                </div>
                            </div>
                            <div class="total-summary-divider"></div>
                            <div class="total-summary-item">
                                <div class="total-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="total-info">
                                    <span class="total-label">الموظفين</span>
                                    <strong class="total-number">{{ $employees->total() }}</strong>
                                </div>
                            </div>
                            <div class="total-summary-divider"></div>
                            <div class="total-summary-item">
                                <div class="total-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="total-info">
                                    <span class="total-label">متوسط العهد لكل موظف</span>
                                    <strong class="total-number">
                                        {{ $employees->total() > 0 ? round($allCustodyCount / $employees->total(), 1) : 0 }}
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters Premium --}}
    <div class="filters-premium-section mb-5">
        <div class="container-fluid">
            <div class="filter-card">
                <div class="filter-card-header">
                    <i class="fas fa-sliders-h me-2"></i>
                    <span>فلاتر البحث</span>
                </div>
                <div class="filter-card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="filter-group">
                                <label class="filter-label">
                                    <i class="fas fa-building me-1"></i> المشروع
                                </label>
                                <select id="projectFilter" class="filter-select">
                                    <option value="">جميع المشاريع</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="filter-group">
                                <label class="filter-label">
                                    <i class="fas fa-tag me-1"></i> نوع العهدة
                                </label>
                                <select id="custodyTypeFilter" class="filter-select">
                                    <option value="all" {{ $custodyType == 'all' ? 'selected' : '' }}>جميع العهد</option>
                                    <option value="devices" {{ $custodyType == 'devices' ? 'selected' : '' }}>📱 الأجهزة</option>
                                    <option value="sim_cards" {{ $custodyType == 'sim_cards' ? 'selected' : '' }}>📲 شرائح الموبايل</option>
                                    <option value="cars" {{ $custodyType == 'cars' ? 'selected' : '' }}>🚗 السيارات</option>
                                    <option value="census_cards" {{ $custodyType == 'census_cards' ? 'selected' : '' }}>🆔 بطاقات الحصر</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="filter-group">
                                <label class="filter-label">
                                    <i class="fas fa-search me-1"></i> بحث سريع
                                </label>
                                <div class="search-wrapper">
                                    <i class="fas fa-search search-icon"></i>
                                    <input type="text" id="searchEmployee" class="filter-input" 
                                           placeholder="ابحث باسم الموظف..." value="{{ $search }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="button" id="resetFilters" class="btn-reset-filters">
                                <i class="fas fa-sync-alt me-2"></i> إعادة تعيين الفلاتر
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Employees Grid Premium --}}
    <div class="employees-grid-section">
        <div class="container-fluid">
            <div id="employees-list-container">
                @include('custody.employees_grid', ['employees' => $employees])
            </div>
        </div>
    </div>
</div>

{{-- Modal Premium for Custody Details --}}
<div class="modal fade" id="custodyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content premium-modal">
            {{-- Header مخصص --}}
            <div class="modal-header premium-modal-header">
                <div class="modal-header-content">
                    <div class="modal-icon-animated">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="modal-title-wrapper">
                        <h5 class="modal-title fw-bold">تفاصيل العهدة</h5>
                        <p class="modal-subtitle mb-0">جميع العهد المسجلة للموظف</p>
                    </div>
                </div>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            {{-- Body مع تصميم محسن --}}
            <div class="modal-body premium-modal-body" id="custodyModalBody">
                <div class="loading-container">
                    <div class="loading-spinner">
                        <div class="spinner-ring"></div>
                        <div class="spinner-ring"></div>
                        <div class="spinner-ring"></div>
                    </div>
                    <p class="loading-text mt-3">جاري تحميل التفاصيل...</p>
                </div>
            </div>
            
            {{-- Footer مع أزرار مميزة --}}
            <div class="modal-footer premium-modal-footer">
                <button type="button" class="btn-close-modal-footer" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>إغلاق
                </button>
                <button type="button" class="btn-print-modal-footer" id="printCustody">
                    <i class="fas fa-print me-2"></i>طباعة التقرير
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Premium Styles */
.custody-dashboard {
    background: linear-gradient(135deg, #f5f7fa 0%, #f8f9fc 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 30px;
    margin: 0 1rem;
    padding: 1rem 2rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 40px -15px rgba(102, 126, 234, 0.3);
}

.hero-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1%, transparent 1%);
    background-size: 50px 50px;
    animation: heroPattern 20s linear infinite;
}

@keyframes heroPattern {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 50px); }
}

.hero-content {
    position: relative;
    z-index: 1;
}

.hero-badge .badge {
    font-size: 0.9rem;
    padding: 0.5rem 1.2rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.text-gradient {
    background: linear-gradient(135deg, #fff 0%, #f0f0f0 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-content h4 {
    color: white;
    text-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.hero-content p {
    color: rgba(255,255,255,0.9);
}

/* Stats Cards */
.stat-card {
    background: white;
    border-radius: 24px;
    padding: 1.5rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
    cursor: pointer;
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.15);
}

.stat-card-inner {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.stat-card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.stat-card-icon {
    width: 55px;
    height: 55px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

.stat-card-devices .stat-card-icon {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}
.stat-card-sim .stat-card-icon {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}
.stat-card-cars .stat-card-icon {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}
.stat-card-census .stat-card-icon {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
}

.stat-card-content {
    flex: 1;
}

.stat-card-number {
    font-size: 2.2rem;
    font-weight: 800;
    margin: 0;
    line-height: 1;
    color: #1f2937;
    transition: all 0.3s ease;
}

.stat-updated {
    animation: statUpdate 0.5s ease-out;
}

@keyframes statUpdate {
    0% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.1); color: #667eea; }
    100% { transform: scale(1); opacity: 1; }
}

.stat-card-label {
    color: #6b7280;
    margin: 0.25rem 0 0 0;
    font-weight: 500;
    font-size: 0.85rem;
}

.stat-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.75rem;
    margin: 0.75rem 0 1rem 0;
    padding-top: 0.5rem;
    border-top: 1px solid #f3f4f6;
}

.stat-percentage {
    color: #9ca3af;
}

.stat-value {
    font-weight: 700;
    color: #667eea;
    font-size: 0.9rem;
}

.stat-card-progress {
    height: 4px;
    background: #e5e7eb;
    border-radius: 2px;
    overflow: hidden;
}

.stat-card-devices .progress-bar { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
.stat-card-sim .progress-bar { background: linear-gradient(90deg, #10b981, #34d399); }
.stat-card-cars .progress-bar { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
.stat-card-census .progress-bar { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }

/* Total Summary Card */
.total-summary-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    padding: 1.5rem;
    box-shadow: 0 15px 35px -10px rgba(102, 126, 234, 0.3);
}

.total-summary-content {
    display: flex;
    justify-content: space-around;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.total-summary-item {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.total-icon {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

.total-info {
    text-align: right;
}

.total-label {
    display: block;
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 0.25rem;
}

.total-number {
    font-size: 1.5rem;
    font-weight: 800;
    color: white;
}

.total-summary-divider {
    width: 1px;
    height: 50px;
    background: rgba(255, 255, 255, 0.3);
}

/* Filter Card */
.filter-card {
    background: white;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.filter-card-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 1.2rem 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    font-weight: 600;
    color: #1f2937;
}

.filter-card-body {
    padding: 1.5rem;
}

.filter-group {
    margin-bottom: 0;
}

.filter-label {
    display: block;
    margin-bottom: 0.5rem;
    font-size: 0.85rem;
    font-weight: 500;
    color: #4b5563;
}

.filter-select, .filter-input {
    width: 100%;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 0.96rem;
    transition: all 0.3s ease;
    background: white;
}

.filter-select:focus, .filter-input:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.search-wrapper {
    position: relative;
}

.search-icon {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
}

.search-wrapper .filter-input {
    padding-right: 2.5rem;
}

.btn-reset-filters {
    width: 100%;
    padding: 0.75rem;
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    border: none;
    border-radius: 12px;
    color: #4b5563;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-reset-filters:hover {
    background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
    transform: translateY(-2px);
}

/* Premium Modal */
.premium-modal {
    border: none;
    border-radius: 30px;
    overflow: hidden;
}

.premium-modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    border: none;
}

.modal-header-content {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.modal-icon-animated {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
    backdrop-filter: blur(10px);
    animation: iconPulse 2s ease-in-out infinite;
}

@keyframes iconPulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 0 0 10px rgba(255, 255, 255, 0);
    }
}

.modal-title-wrapper {
    flex: 1;
}

.modal-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    letter-spacing: -0.02em;
}

.modal-subtitle {
    font-size: 0.85rem;
    opacity: 0.85;
    margin-top: 0.25rem;
}

.btn-close-modal {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    width: 44px;
    height: 44px;
    border-radius: 14px;
    color: white;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    backdrop-filter: blur(10px);
}

.btn-close-modal:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg) scale(1.05);
    cursor: pointer;
}

.premium-modal-body {
    padding: 2rem;
    max-height: 65vh;
    overflow-y: auto;
    background: #ffffff;
}

.premium-modal-body::-webkit-scrollbar {
    width: 8px;
}

.premium-modal-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.premium-modal-body::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
}

.premium-modal-body::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

.loading-container {
    text-align: center;
    padding: 3rem;
}

.loading-spinner {
    position: relative;
    width: 60px;
    height: 60px;
    margin: 0 auto;
}

.spinner-ring {
    position: absolute;
    width: 100%;
    height: 100%;
    border: 3px solid transparent;
    border-radius: 50%;
    animation: ringSpin 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
}

.spinner-ring:nth-child(1) {
    border-top-color: #667eea;
    animation-delay: -0.45s;
}

.spinner-ring:nth-child(2) {
    border-right-color: #764ba2;
    animation-delay: -0.3s;
}

.spinner-ring:nth-child(3) {
    border-bottom-color: #f59e0b;
    animation-delay: -0.15s;
}

@keyframes ringSpin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.loading-text {
    color: #6b7280;
    font-size: 0.9rem;
}

/* Modal Footer */
.premium-modal-footer {
    padding: 1.5rem 2rem;
    border-top: 1px solid #e5e7eb;
    background: #f9fafb;
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}

.btn-close-modal-footer {
    padding: 0.7rem 1.5rem;
    background: #f3f4f6;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    color: #4b5563;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-close-modal-footer:hover {
    background: #e5e7eb;
    transform: translateY(-2px);
    cursor: pointer;
}

.btn-print-modal-footer {
    padding: 0.7rem 1.8rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 14px;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.btn-print-modal-footer:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    cursor: pointer;
}

/* Employee Info Card */
.employee-info-card {
    background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
    border-radius: 24px;
    padding: 1.8rem;
    margin-bottom: 2rem;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.employee-info-card:hover {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.employee-header {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.employee-avatar-large {
    width: 85px;
    height: 85px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    font-weight: bold;
    color: white;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    transition: all 0.3s ease;
}

.employee-info-card:hover .employee-avatar-large {
    transform: scale(1.05);
}

.employee-details h2 {
    font-size: 1.6rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0 0 0.5rem 0;
}

.employee-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 0.5rem;
}

.employee-badge {
    background: white;
    padding: 0.4rem 1rem;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 500;
    color: #4b5563;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}

.employee-badge:hover {
    border-color: #667eea;
    color: #667eea;
    transform: translateY(-2px);
}

.employee-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e5e7eb;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    background: white;
    border-radius: 16px;
    transition: all 0.3s ease;
}

.info-item:hover {
    background: #f9fafb;
    transform: translateX(-5px);
}

.info-icon {
    width: 38px;
    height: 38px;
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
    font-size: 1rem;
}

.info-content {
    flex: 1;
}

.info-label {
    font-size: 0.7rem;
    color: #9ca3af;
    display: block;
    margin-bottom: 0.2rem;
}

.info-value {
    font-size: 0.85rem;
    font-weight: 600;
    color: #1f2937;
}

/* Custody Sections */
.custody-section {
    margin-bottom: 2rem;
    animation: fadeInUp 0.4s ease-out;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.section-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #e5e7eb;
}

.section-icon {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.section-icon i {
    font-size: 1.3rem;
}

.section-title h4 {
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0;
    color: #1f2937;
}

.section-badge {
    background: #667eea;
    color: white;
    padding: 0.2rem 0.8rem;
    border-radius: 30px;
    font-size: 0.7rem;
    margin-right: 0.75rem;
}

/* Custody Table */
.custody-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.custody-table th {
    background: #f9fafb;
    padding: 1rem 1rem;
    text-align: right;
    font-size: 0.8rem;
    font-weight: 600;
    color: #4b5563;
    border-bottom: 2px solid #e5e7eb;
}

.custody-table td {
    padding: 0.9rem 1rem;
    font-size: 0.85rem;
    color: #1f2937;
    border-bottom: 1px solid #f3f4f6;
    transition: all 0.3s ease;
}

.custody-table tr:hover td {
    background: #f9fafb;
}

.custody-table tr:last-child td {
    border-bottom: none;
}

.custody-table code {
    background: #f3f4f6;
    padding: 0.2rem 0.5rem;
    border-radius: 8px;
    font-size: 0.75rem;
    color: #667eea;
}
/* ============================================================ */
/*  ✅ باجينيشن - الحل النهائي (هيكل Tailwind الفعلي)          */
/* ============================================================ */

/* --- إخفاء نسخة الموبايل القديمة ونص "Showing X to Y" --- */
.pagination-premium-wrapper .sm\:hidden,
.pagination-premium-wrapper .hidden.sm\:flex-1 > div:first-child {
    display: none !important;
}

/* --- تدمير الـ SVG نهائياً --- */
.pagination-premium-wrapper svg {
    display: none !important;
    width: 0 !important;
    height: 0 !important;
    position: absolute !important;
    opacity: 0 !important;
    visibility: hidden !important;
    overflow: hidden !important;
}

/* --- الحاوية الرئيسية --- */
.pagination-premium-wrapper .inline-flex {
    gap: 6px !important;
    box-shadow: none !important;
    border-radius: 0 !important;
}

/* --- أزرار الأسهم: تصغير الحاوية الخارجية --- */
.pagination-premium-wrapper .inline-flex > :first-child,
.pagination-premium-wrapper .inline-flex > :last-child {
    display: inline-flex !important;
    font-size: 0 !important;
    line-height: 0 !important;
    margin: 0 !important;
}

/* --- أزرار الأسهم: تصغير وتنسيق الزر الداخلي --- */
.pagination-premium-wrapper [class*="rounded-l-md"],
.pagination-premium-wrapper [class*="rounded-r-md"] {
    width: 34px !important;
    height: 34px !important;
    min-width: 34px !important;
    min-height: 34px !important;
    max-width: 34px !important;
    max-height: 34px !important;
    padding: 0 !important;
    margin: 0 !important;
    font-size: 0 !important;
    line-height: 0 !important;
    border: none !important;
    border-radius: 10px !important;
    background: white !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06) !important;
    position: relative !important;
    overflow: hidden !important;
    transition: all 0.3s ease !important;
    cursor: pointer !important;
}

/* --- حالة الـ Disabled للسهم --- */
.pagination-premium-wrapper [class*="rounded-l-md"][aria-hidden="true"],
.pagination-premium-wrapper [class*="rounded-l-md"][style*="cursor: default"] {
    background: #f3f4f6 !important;
    box-shadow: none !important;
    cursor: not-allowed !important;
}

/* --- سهم السابق (›) --- */
.pagination-premium-wrapper [class*="rounded-l-md"]::after {
    content: "›" !important;
    font-size: 1.4rem !important;
    font-weight: 300 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    color: #d1d5db !important;
    z-index: 2 !important;
}

/* --- سهم التالي (‹) --- */
.pagination-premium-wrapper [class*="rounded-r-md"]::after {
    content: "‹" !important;
    font-size: 1.4rem !important;
    font-weight: 300 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    color: #4b5563 !important;
    z-index: 2 !important;
}

/* --- Hover لسهم التالي --- */
.pagination-premium-wrapper [class*="rounded-r-md"]:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3) !important;
}

.pagination-premium-wrapper [class*="rounded-r-md"]:hover::after {
    color: white !important;
}

/* --- أزرار الأرقام --- */
.pagination-premium-wrapper .inline-flex > a:not(:first-child):not(:last-child),
.pagination-premium-wrapper .inline-flex > span:not(:first-child):not(:last-child) {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 38px !important;
    height: 38px !important;
    padding: 0 !important;
    margin: 0 !important;
    border: none !important;
    border-radius: 10px !important;
    background: white !important;
    color: #4b5563 !important;
    font-size: 0.85rem !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06) !important;
    transition: all 0.3s ease !important;
    cursor: pointer !important;
}

/* --- الأرقام: العنصر الداخلي --- */
.pagination-premium-wrapper .inline-flex > a:not(:first-child):not(:last-child) > span,
.pagination-premium-wrapper .inline-flex > span:not(:first-child):not(:last-child) > span {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 100% !important;
    padding: 0 !important;
    margin: 0 !important;
    border: none !important;
    border-radius: 10px !important;
    font-size: 0.85rem !important;
    font-weight: 600 !important;
    color: inherit !important;
    background: transparent !important;
}

/* --- الصفحة الحالية (Active) --- */
.pagination-premium-wrapper [aria-current="page"],
.pagination-premium-wrapper [aria-current="page"] > span {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3) !important;
}

/* --- Hover للأرقام --- */
.pagination-premium-wrapper .inline-flex > a:not(:first-child):not(:last-child):hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3) !important;
}

/* --- الموبايل --- */
@media (max-width: 576px) {
    .pagination-premium-wrapper .inline-flex {
        gap: 4px !important;
    }

    .pagination-premium-wrapper .inline-flex > a:not(:first-child):not(:last-child),
    .pagination-premium-wrapper .inline-flex > span:not(:first-child):not(:last-child) {
        width: 32px !important;
        height: 32px !important;
        font-size: 0.75rem !important;
    }

    .pagination-premium-wrapper [class*="rounded-l-md"],
    .pagination-premium-wrapper [class*="rounded-r-md"] {
        width: 28px !important;
        height: 28px !important;
        min-width: 28px !important;
        min-height: 28px !important;
        max-width: 28px !important;
        max-height: 28px !important;
    }

    .pagination-premium-wrapper [class*="rounded-l-md"]::after,
    .pagination-premium-wrapper [class*="rounded-r-md"]::after {
        font-size: 1.2rem !important;
    }
}
/* Responsive */
@media (max-width: 768px) {
    .hero-section {
        margin: 0 0.5rem;
        padding: 2rem 1rem;
    }
    
    .hero-content h4 {
        font-size: 1.8rem;
    }
    
    .stat-card-number {
        font-size: 1.8rem;
    }
    
    .stat-card-header {
        gap: 0.75rem;
    }
    
    .stat-card-icon {
        width: 45px;
        height: 45px;
        font-size: 1.2rem;
    }
    
    .filter-card-body {
        padding: 1rem;
    }
    
    .total-summary-content {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .total-summary-divider {
        width: 100%;
        height: 1px;
    }
    
    .employee-info-grid {
        grid-template-columns: 1fr;
    }
    
    .employee-header {
        flex-direction: column;
        text-align: center;
    }
    
    .employee-details {
        text-align: center;
    }
    
    .employee-badges {
        justify-content: center;
    }
    
    .premium-modal-header {
        padding: 1.2rem 1.5rem;
    }
    
    .modal-icon-animated {
        width: 45px;
        height: 45px;
        font-size: 1.3rem;
    }
    
    .modal-title {
        font-size: 1.2rem;
    }
    
    .modal-subtitle {
        font-size: 0.75rem;
    }
    
    .custody-table {
        display: block;
        overflow-x: auto;
    }
    
    .custody-table th,
    .custody-table td {
        white-space: nowrap;
    }
}

/* Print Styles */
@media print {
    .navbar, 
    .sidebar, 
    .hero-section, 
    .stats-premium-section, 
    .filters-premium-section,
    .btn-close-modal,
    .premium-modal-footer,
    .pagination-wrapper,
    .pagination {
        display: none !important;
    }
    
    .modal {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        display: block !important;
        background: white !important;
    }
    
    .modal-dialog {
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        transform: none !important;
    }
    
    .modal-content {
        border: none !important;
        box-shadow: none !important;
        background: white !important;
    }
    
    .premium-modal-header {
        background: white !important;
        color: black !important;
        border-bottom: 2px solid #e5e7eb !important;
        padding: 20px !important;
    }
    
    .modal-icon {
        background: #f3f4f6 !important;
        color: #667eea !important;
    }
    
    .premium-modal-body {
        padding: 20px !important;
        max-height: none !important;
    }
}

</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// تعريف المتغيرات العامة
let currentCustodyType = '{{ $custodyType }}';
let currentProjectId = '{{ $projectId }}';
let currentSearch = '{{ $search }}';
let currentPage = 1;

// دالة عرض تفاصيل العهدة
window.viewCustodyDetails = function(employeeId) {
    $('#custodyModal').modal('show');
    $('#custodyModalBody').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-muted">جاري تحميل التفاصيل...</p>
        </div>
    `);
    
    $.ajax({
        url: '{{ route("custody.employee", "__ID__") }}'.replace('__ID__', employeeId),
        type: 'GET',
        success: function(response) {
            if (response.success) {
                displayCustodyDetails(response);
            } else {
                $('#custodyModalBody').html('<div class="alert alert-danger">حدث خطأ في تحميل التفاصيل</div>');
            }
        },
        error: function() {
            $('#custodyModalBody').html('<div class="alert alert-danger">حدث خطأ في الاتصال بالخادم</div>');
        }
    });
};

// دالة عرض تفاصيل العهدة في المودال
function displayCustodyDetails(data) {
    let html = `
        <div class="printable-content">
            <!-- معلومات الموظف -->
            <div class="employee-info-card">
                <div class="employee-header">
                    <div class="employee-avatar-large">
                        ${data.employee.name.charAt(0)}
                    </div>
                    <div class="employee-details">
                        <h2>${data.employee.name}</h2>
                        <div class="employee-badges">
                            <span class="employee-badge">
                                <i class="fas fa-building"></i> ${data.employee.department}
                            </span>
                            <span class="employee-badge">
                                <i class="fas fa-project-diagram"></i> ${data.employee.project}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="employee-info-grid">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <span class="info-label">رقم الجوال</span>
                            <span class="info-value">${data.employee.phone || 'غير متوفر'}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <div class="info-content">
                            <span class="info-label">الرقم الوظيفي</span>
                            <span class="info-value">EMP-${data.employee.id || '-'}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <span class="info-label">البريد الإلكتروني</span>
                            <span class="info-value">${data.employee.email || 'غير متوفر'}</span>
                        </div>
                    </div>
                </div>
            </div>
    `;
    
    // الأجهزة
    if (data.devices && data.devices.length > 0) {
        html += `
            <div class="custody-section">
                <div class="section-title">
                    <div class="section-icon" style="background: #eff6ff;">
                        <i class="fas fa-laptop" style="color: #3b82f6;"></i>
                    </div>
                    <h4>
                        الأجهزة
                        <span class="section-badge">${data.devices.length}</span>
                    </h4>
                </div>
                <table class="custody-table">
                    <thead>
                        <tr>
                            <th>الجهاز</th>
                            <th>النوع</th>
                            <th>الماركة</th>
                            <th>الرقم التسلسلي</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${data.devices.map(d => `
                            <tr>
                                <td><strong>${d.name}</strong></td>
                                <td>${d.type}</td>
                                <td>${d.brand}</td>
                                <td><code>${d.serial}</code></td>
                                <td>${d.assigned_date || '-'}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }
    
    // شرائح الموبايل
    if (data.sim_cards && data.sim_cards.length > 0) {
        html += `
            <div class="custody-section">
                <div class="section-title">
                    <div class="section-icon" style="background: #ecfdf5;">
                        <i class="fas fa-sim-card" style="color: #10b981;"></i>
                    </div>
                    <h4>
                        شرائح الموبايل
                        <span class="section-badge">${data.sim_cards.length}</span>
                    </h4>
                </div>
                <table class="custody-table">
                    <thead>
                        <tr>
                            <th>رقم الشريحة</th>
                            <th>الشركة</th>
                            <th>رقم الجوال</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${data.sim_cards.map(s => `
                            <tr>
                                <td><strong>${s.number}</strong></td>
                                <td>${s.company}</td>
                                <td>${s.phone_number || '-'}</td>
                                <td>${s.assignment_date || '-'}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }
    
    // السيارات
    if (data.vehicles && data.vehicles.length > 0) {
        html += `
            <div class="custody-section">
                <div class="section-title">
                    <div class="section-icon" style="background: #fffbeb;">
                        <i class="fas fa-car" style="color: #f59e0b;"></i>
                    </div>
                    <h4>
                        السيارات
                        <span class="section-badge">${data.vehicles.length}</span>
                    </h4>
                </div>
                <table class="custody-table">
                    <thead>
                        <tr>
                            <th>السيارة</th>
                            <th>رقم اللوحة</th>
                            <th>الموديل</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${data.vehicles.map(v => `
                            <tr>
                                <td><strong>${v.name}</strong></td>
                                <td>${v.plate_number}</td>
                                <td>${v.model}</td>
                                <td>${v.assigned_date || '-'}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }
    
    // بطاقة الحصر
    if (data.census_card) {
        html += `
            <div class="custody-section">
                <div class="section-title">
                    <div class="section-icon" style="background: #f5f3ff;">
                        <i class="fas fa-id-card" style="color: #8b5cf6;"></i>
                    </div>
                    <h4>بطاقة الحصر</h4>
                </div>
                <div style="background: #f9fafb; padding: 12px; border-radius: 10px; display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <div style="font-size: 10px; color: #9ca3af;">تاريخ الإصدار</div>
                        <div style="font-size: 13px; font-weight: 600;">${data.census_card.issue_date}</div>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-size: 10px; color: #9ca3af;">رقم البطاقة</div>
                        <div style="font-size: 13px; font-weight: 600;">${data.census_card.number || 'ـــــــــ'}</div>
                    </div>
                </div>
            </div>
        `;
    }
    
    if (data.devices.length === 0 && data.sim_cards.length === 0 && data.vehicles.length === 0 && !data.census_card) {
        html += `
            <div class="text-center py-4">
                <i class="fas fa-box-open fa-3x text-muted mb-2"></i>
                <h6 class="text-muted">لا توجد عهد مسجلة لهذا الموظف</h6>
            </div>
        `;
    }
    
    html += `</div>`;
    $('#custodyModalBody').html(html);
}

// دالة تحديث الإحصائيات
function updateStats(projectId, custodyType) {
    $.ajax({
        url: '{{ route("custody.project-stats") }}',
        type: 'GET',
        data: {
            project_id: projectId
        },
        success: function(response) {
            if (response.success) {
                let stats = response.stats;
                let total = stats.devices + stats.sim_cards + stats.cars + stats.census_cards;
                
                $('.stats-devices').text(stats.devices);
                $('.stats-sim').text(stats.sim_cards);
                $('.stats-cars').text(stats.cars);
                $('.stats-census').text(stats.census_cards);
                
                $('.stat-card-devices .stat-value').text(total > 0 ? ((stats.devices / total) * 100).toFixed(1) + '%' : '0%');
                $('.stat-card-devices .progress-bar').css('width', total > 0 ? (stats.devices / total) * 100 + '%' : '0%');
                
                $('.stat-card-sim .stat-value').text(total > 0 ? ((stats.sim_cards / total) * 100).toFixed(1) + '%' : '0%');
                $('.stat-card-sim .progress-bar').css('width', total > 0 ? (stats.sim_cards / total) * 100 + '%' : '0%');
                
                $('.stat-card-cars .stat-value').text(total > 0 ? ((stats.cars / total) * 100).toFixed(1) + '%' : '0%');
                $('.stat-card-cars .progress-bar').css('width', total > 0 ? (stats.cars / total) * 100 + '%' : '0%');
                
                $('.stat-card-census .stat-value').text(total > 0 ? ((stats.census_cards / total) * 100).toFixed(1) + '%' : '0%');
                $('.stat-card-census .progress-bar').css('width', total > 0 ? (stats.census_cards / total) * 100 + '%' : '0%');
                
                $('.all-count').text(total);
                
                $('.stat-card-number').addClass('stat-updated');
                setTimeout(() => {
                    $('.stat-card-number').removeClass('stat-updated');
                }, 500);
            }
        }
    });
}

// دالة فلترة حسب نوع العهدة - النسخة المُصلحة
window.filterByType = function(type) {
    currentCustodyType = type;
    currentPage = 1;
    $('#custodyTypeFilter').val(type);
    updateStats(currentProjectId, type);
    
    // ✅ إعادة تعيين الصفحة إلى 1
    loadEmployees();
    
    $('html, body').animate({
        scrollTop: $('.filters-premium-section').offset().top - 50
    }, 500);
};

// دالة تحميل الموظفين - النسخة المُصلحة
function loadEmployees() {
    $('#employees-list-container').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-muted">جاري التحميل...</p>
        </div>
    `);
    
    // ✅ بناء المعاملات
    let params = new URLSearchParams();
    if (currentCustodyType && currentCustodyType !== 'all') {
        params.append('type', currentCustodyType);
    }
    if (currentProjectId) {
        params.append('project_id', currentProjectId);
    }
    if (currentSearch) {
        params.append('search', currentSearch);
    }
    params.append('page', currentPage);
    
    let url = '{{ route("custody.filter") }}?' + params.toString();
    
    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'html',
        success: function(response) {
            if (response && response.trim() !== '') {
                try {
                    let jsonResponse = JSON.parse(response);
                    if (jsonResponse.success && jsonResponse.html) {
                        $('#employees-list-container').html(jsonResponse.html);
                    } else {
                        $('#employees-list-container').html(response);
                    }
                } catch (e) {
                    $('#employees-list-container').html(response);
                }
            } else {
                $('#employees-list-container').html(`
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-triangle"></i>
                        لا توجد بيانات للعرض
                    </div>
                `);
            }
            bindPaginationEvents();
        },
        error: function(xhr) {
            console.error('Load error:', xhr);
            $('#employees-list-container').html(`
                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-triangle"></i>
                    حدث خطأ في تحميل البيانات
                </div>
            `);
        }
    });
}

// دالة ربط أحداث الترقيم - النسخة المُصلحة
function bindPaginationEvents() {
    // إزالة أي أحداث سابقة
    $('.pagination a').off('click.pagination');
    
    // ربط الحدث الجديد
    $('.pagination a').on('click.pagination', function(e) {
        e.preventDefault();
        let href = $(this).attr('href');
        
        // استخراج رقم الصفحة من الرابط
        let pageMatch = href.match(/[?&]page=(\d+)/);
        if (pageMatch) {
            currentPage = parseInt(pageMatch[1]);
        } else {
            currentPage = 1;
        }
        
        // ✅ تحديث الفلاتر مع الباجينيشن
        loadEmployees();
        
        // التمرير للأعلى
        $('html, body').animate({ scrollTop: 0 }, 300);
    });
}
// دالة ربط أحداث الفلاتر
function bindFilterEvents() {
    $('#projectFilter, #custodyTypeFilter').off('change').on('change', function() {
        currentProjectId = $('#projectFilter').val();
        currentCustodyType = $('#custodyTypeFilter').val();
        currentPage = 1; 
        updateStats(currentProjectId, currentCustodyType);
        loadEmployees();
    });
}

// عند تحميل الصفحة
$(document).ready(function() {
    // ربط الأحداث
    bindFilterEvents();
    
    // البحث
    let searchTimeout;
    $('#searchEmployee').off('keyup').on('keyup', function() {
        clearTimeout(searchTimeout);
        currentPage = 1;
        searchTimeout = setTimeout(function() {
            currentSearch = $('#searchEmployee').val();
            loadEmployees();
        }, 500);
    });
    
    // إعادة تعيين الفلاتر
    $('#resetFilters').off('click').on('click', function() {
        $('#projectFilter').val('');
        $('#custodyTypeFilter').val('all');
        $('#searchEmployee').val('');
        currentProjectId = '';
        currentCustodyType = 'all';
        currentSearch = '';
        currentPage = 1;
        
        updateStats('', 'all');
        loadEmployees();
    });
    
    // طباعة التقرير
    $('#printCustody').off('click').on('click', function() {
        try {
            let printContent = $('#custodyModalBody .printable-content').html();
            
            if (!printContent || printContent.trim() === '') {
                printContent = $('#custodyModalBody').html();
            }
            
            let employeeName = 'تقرير العهدة';
            let employeeNameElement = $('#custodyModalBody .employee-details h2');
            if (employeeNameElement.length && employeeNameElement.text()) {
                employeeName = employeeNameElement.text();
            }
            
            let currentDate = new Date().toLocaleDateString('ar-EG', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            let currentTime = new Date().toLocaleTimeString('ar-EG');

            let printWindow = window.open('', '_blank', 'width=900,height=700');
            
            if (!printWindow) {
                alert('الرجاء السماح للنوافذ المنبثقة لطباعة التقرير');
                return;
            }
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html dir="rtl">
                <head>
                    <title>تقرير العهدة - ${employeeName}</title>
                    <meta charset="UTF-8">
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
                    <style>
                        * { margin: 0; padding: 0; box-sizing: border-box; }
                        body {
                            font-family: 'Tahoma', 'Arial', 'Segoe UI', sans-serif;
                            background: white;
                            padding: 20px;
                            margin: 0;
                            font-size: 12px;
                        }
                        .report-container { max-width: 100%; margin: 0 auto; background: white; }
                        .report-header {
                            text-align: center;
                            margin-bottom: 20px;
                            padding-bottom: 12px;
                            border-bottom: 2px solid #667eea;
                        }
                        .company-logo {
                            width: 50px;
                            height: 50px;
                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            border-radius: 50%;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            margin-bottom: 8px;
                        }
                        .company-logo i { font-size: 24px; color: white; }
                        .company-name {
                            font-size: 16px;
                            font-weight: bold;
                            color: #1f2937;
                            margin-bottom: 3px;
                        }
                        .report-title {
                            font-size: 14px;
                            color: #667eea;
                            margin: 5px 0;
                            padding: 4px 15px;
                            background: #f3f4f6;
                            display: inline-block;
                            border-radius: 20px;
                            font-weight: 500;
                        }
                        .report-meta {
                            display: flex;
                            justify-content: center;
                            gap: 25px;
                            margin-top: 8px;
                            padding-top: 8px;
                            border-top: 1px dashed #e5e7eb;
                            font-size: 10px;
                            color: #6b7280;
                        }
                        .report-meta-item {
                            display: flex;
                            align-items: center;
                            gap: 5px;
                        }
                        .report-meta-item i { color: #667eea; font-size: 10px; }
                        .employee-info-card {
                            background: #f9fafb;
                            border-radius: 12px;
                            padding: 12px 15px;
                            margin-bottom: 20px;
                            border-right: 3px solid #667eea;
                        }
                        .employee-header {
                            display: flex;
                            align-items: center;
                            gap: 15px;
                            margin-bottom: 12px;
                        }
                        .employee-avatar-large {
                            width: 55px;
                            height: 55px;
                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            border-radius: 15px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 22px;
                            font-weight: bold;
                            color: white;
                        }
                        .employee-details h2 {
                            font-size: 16px;
                            font-weight: bold;
                            color: #1f2937;
                            margin: 0 0 3px 0;
                        }
                        .employee-badges {
                            display: flex;
                            gap: 8px;
                            margin-top: 5px;
                        }
                        .employee-badge {
                            background: white;
                            padding: 3px 10px;
                            border-radius: 15px;
                            font-size: 10px;
                            color: #4b5563;
                            border: 1px solid #e5e7eb;
                        }
                        .employee-info-grid {
                            display: grid;
                            grid-template-columns: repeat(3, 1fr);
                            gap: 10px;
                            padding-top: 10px;
                            border-top: 1px solid #e5e7eb;
                        }
                        .info-item {
                            display: flex;
                            align-items: center;
                            gap: 8px;
                        }
                        .info-icon {
                            width: 28px;
                            height: 28px;
                            background: white;
                            border-radius: 8px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: #667eea;
                            font-size: 12px;
                        }
                        .info-content { flex: 1; }
                        .info-label {
                            font-size: 9px;
                            color: #9ca3af;
                            display: block;
                            line-height: 1.2;
                        }
                        .info-value {
                            font-size: 11px;
                            font-weight: 600;
                            color: #1f2937;
                        }
                        .custody-section {
                            margin-bottom: 18px;
                            page-break-inside: avoid;
                            break-inside: avoid;
                        }
                        .section-title {
                            display: flex;
                            align-items: center;
                            gap: 8px;
                            margin-bottom: 10px;
                            padding-bottom: 6px;
                            border-bottom: 2px solid #e5e7eb;
                        }
                        .section-icon {
                            width: 30px;
                            height: 30px;
                            background: #f3f4f6;
                            border-radius: 10px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        }
                        .section-icon i { font-size: 14px; }
                        .section-title h4 {
                            font-size: 13px;
                            font-weight: bold;
                            margin: 0;
                            color: #1f2937;
                        }
                        .section-badge {
                            background: #667eea;
                            color: white;
                            padding: 2px 8px;
                            border-radius: 15px;
                            font-size: 10px;
                            margin-right: 8px;
                        }
                        .custody-table {
                            width: 100%;
                            border-collapse: collapse;
                            background: white;
                            border-radius: 10px;
                            overflow: hidden;
                            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
                        }
                        .custody-table th {
                            background: #f9fafb;
                            padding: 8px 10px;
                            text-align: right;
                            font-size: 11px;
                            font-weight: 600;
                            color: #4b5563;
                            border-bottom: 1px solid #e5e7eb;
                        }
                        .custody-table td {
                            padding: 7px 10px;
                            font-size: 11px;
                            color: #1f2937;
                            border-bottom: 1px solid #f3f4f6;
                        }
                        .custody-table tr:last-child td { border-bottom: none; }
                        .custody-table code {
                            background: #f3f4f6;
                            padding: 2px 6px;
                            border-radius: 5px;
                            font-size: 10px;
                        }
                        .report-footer {
                            margin-top: 25px;
                            padding-top: 15px;
                            border-top: 1px solid #e5e7eb;
                            text-align: center;
                        }
                        .signatures {
                            display: flex;
                            justify-content: space-between;
                            margin-bottom: 15px;
                            padding: 10px 0;
                        }
                        .signature-item { text-align: center; flex: 1; }
                        .signature-line {
                            width: 150px;
                            height: 1px;
                            background: #e5e7eb;
                            margin: 25px auto 6px;
                        }
                        .signature-name { font-size: 10px; color: #6b7280; }
                        .signature-title { font-size: 9px; color: #9ca3af; }
                        .report-stamp {
                            text-align: center;
                            margin-top: 12px;
                            font-size: 9px;
                            color: #9ca3af;
                        }
                        .report-stamp i {
                            color: #667eea;
                            margin-left: 4px;
                            font-size: 9px;
                        }
                        @media print {
                            body { padding: 0; margin: 0; }
                            .report-container { padding: 10px; }
                            .custody-table { break-inside: avoid; page-break-inside: avoid; }
                            .custody-section { break-inside: avoid; page-break-inside: avoid; }
                            .signature-line { border-top: 1px solid #000; }
                            @page { size: A4; margin: 1.2cm; }
                        }
                        @media (max-width: 768px) {
                            .employee-info-grid { grid-template-columns: 1fr; }
                            .signature-line { width: 100px; }
                            .report-meta { flex-direction: column; gap: 5px; align-items: center; }
                        }
                    </style>
                </head>
                <body>
                    <div class="report-container">
                        <div class="report-header">
                            <div class="company-logo">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <div class="company-name">نظام إدارة العهد</div>
                            <div class="report-title">تقرير تفاصيل العهدة</div>
                            <div class="report-meta">
                                <div class="report-meta-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>${currentDate}</span>
                                </div>
                                <div class="report-meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>${currentTime}</span>
                                </div>
                            </div>
                        </div>
                        <div class="report-content">
                            ${printContent}
                        </div>
                        <div class="report-footer">
                            <div class="signatures">
                                <div class="signature-item">
                                    <div class="signature-line"></div>
                                    <div class="signature-name">توقيع الموظف</div>
                                    <div class="signature-title">صاحب العهدة</div>
                                </div>
                                <div class="signature-item">
                                    <div class="signature-line"></div>
                                    <div class="signature-name">توقيع مدير القسم</div>
                                    <div class="signature-title">مدير القسم</div>
                                </div>
                                <div class="signature-item">
                                    <div class="signature-line"></div>
                                    <div class="signature-name">ختم الإدارة</div>
                                    <div class="signature-title">الموارد البشرية</div>
                                </div>
                            </div>
                            <div class="report-stamp">
                                <i class="fas fa-check-circle"></i> هذا التقرير معتمد رسمياً
                                <span style="margin: 0 10px">|</span>
                                <i class="fas fa-qrcode"></i> رمز التحقق: ${Math.random().toString(36).substring(2, 8).toUpperCase()}
                            </div>
                        </div>
                    </div>
                    <script>
                        window.onload = function() {
                            setTimeout(function() {
                                window.print();
                                setTimeout(function() { window.close(); }, 1000);
                            }, 500);
                        };
                    <\/script>
                </body>
                </html>
            `);
            
            printWindow.document.close();
            
        } catch (error) {
            console.error('Print error:', error);
            alert('حدث خطأ في طباعة التقرير: ' + error.message);
        }
    });
    
    // ربط أحداث الترقيم الأولية
    bindPaginationEvents();
});
// ============================================================
// 🔥 الحل الجذري النهائي - تجاوز كل شيء
// ============================================================

$(document).ready(function() {
    console.log('🚀 بدء الحل الجذري...');
    
    function destroyAndRebuildArrows() {
        // البحث عن الباجينيشن
        var wrapper = document.querySelector('.pagination-premium-wrapper');
        if (!wrapper) {
            console.log('ℹ️ الباجينيشن غير موجود');
            return;
        }
        
        console.log('✅ تم العثور على الباجينيشن');
        
        // 🔥 حذف كل الأزرار الموجودة وإعادة بنائها من الصفر
        var pagination = wrapper.querySelector('.pagination');
        if (!pagination) return;
        
        // حفظ الروابط والأرقام
        var items = pagination.querySelectorAll('.page-item');
        var newItems = [];
        
        items.forEach(function(item) {
            var link = item.querySelector('.page-link, a');
            if (!link) return;
            
            var text = link.textContent.trim();
            var isArrow = text === '‹' || text === '›' || 
                          text === '<' || text === '>' ||
                          text.includes('السابق') || text.includes('التالي') ||
                          text.includes('Previous') || text.includes('Next');
            
            // حفظ البيانات
            newItems.push({
                text: text,
                href: link.href || '#',
                isArrow: isArrow,
                isActive: item.classList.contains('active'),
                isDisabled: item.classList.contains('disabled'),
                classes: item.className,
                linkClasses: link.className,
                isFirst: item === items[0],
                isLast: item === items[items.length - 1]
            });
        });
        
        // 🔥 حذف كل المحتوى القديم
        pagination.innerHTML = '';
        
        // 🔥 إعادة بناء الباجينيشن من الصفر
        newItems.forEach(function(data) {
            var item = document.createElement('li');
            item.className = data.classes || 'page-item';
            
            if (data.isActive) item.classList.add('active');
            if (data.isDisabled) item.classList.add('disabled');
            
            var link = document.createElement('a');
            link.className = data.linkClasses || 'page-link';
            link.href = data.href;
            
            // 🔥 إذا كان زر سهم، نضيف أيقونة صغيرة جداً
            if (data.isArrow) {
                // تصغير الزر
                link.style.cssText = `
                    padding: 0 !important;
                    width: 18px !important;
                    min-width: 18px !important;
                    max-width: 18px !important;
                    height: 18px !important;
                    min-height: 18px !important;
                    max-height: 18px !important;
                    font-size: 0 !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    border-radius: 50% !important;
                    background: #f3f4f6 !important;
                    border: 1px solid #d1d5db !important;
                    margin: 0 !important;
                    line-height: 1 !important;
                `;
                
                // أيقونة صغيرة جداً
                var icon = document.createElement('i');
                var isRight = data.text === '‹' || data.text === '<' || 
                              data.text.includes('السابق') || data.text.includes('Previous');
                icon.className = isRight ? 'fas fa-chevron-right' : 'fas fa-chevron-left';
                icon.style.cssText = `
                    font-size: 4px !important;
                    line-height: 1 !important;
                    display: inline-block !important;
                    color: #4b5563 !important;
                    transform: scale(0.5) !important;
                `;
                link.appendChild(icon);
                
                console.log('✅ تم إنشاء سهم جديد بحجم 4px');
            } else {
                // الأرقام تبقى بحجمها الطبيعي
                link.textContent = data.text;
                link.style.cssText = `
                    padding: 4px 10px !important;
                    font-size: 12px !important;
                    min-width: 30px !important;
                    height: 30px !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    border-radius: 6px !important;
                `;
            }
            
            // إذا كان معطلاً
            if (data.isDisabled) {
                var span = document.createElement('span');
                span.className = 'page-link';
                span.style.cssText = link.style.cssText;
                if (data.isArrow) {
                    var icon = document.createElement('i');
                    icon.className = link.querySelector('i')?.className || 'fas fa-chevron-right';
                    icon.style.cssText = link.querySelector('i')?.style?.cssText || 'font-size: 4px !important;';
                    span.appendChild(icon);
                } else {
                    span.textContent = data.text;
                }
                item.appendChild(span);
            } else {
                item.appendChild(link);
            }
            
            pagination.appendChild(item);
        });
        
        console.log('✅ تم إعادة بناء الباجينيشن بالكامل');
        console.log('✅ الأسهم الآن بحجم 4px');
    }
    
    // تنفيذ فوري
    setTimeout(destroyAndRebuildArrows, 500);
    
    // تنفيذ بعد كل تحديث
    $(document).ajaxComplete(function() {
        setTimeout(destroyAndRebuildArrows, 500);
    });
    
    // مراقبة التغييرات
    var observer = new MutationObserver(function() {
        if (document.querySelector('.pagination-premium-wrapper')) {
            setTimeout(destroyAndRebuildArrows, 300);
        }
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
});
</script>
@endsection