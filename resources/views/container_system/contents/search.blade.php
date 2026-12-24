@extends('layouts.app')

@section('title', 'بحث عن محتوى')

@section('content')
<div class="container-fluid py-3">

    {{-- ============================================================ --}}
    {{-- ✅ رأس الصفحة --}}
    {{-- ============================================================ --}}
    <div class="page-header-modern mb-4 d-print-none">
        <div class="row align-items-center">
            <div class="col-md-7">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb-modern">
                        <li class="breadcrumb-item">
                            <a href="{{ route('containers.index') }}">
                                <i class="fas fa-boxes me-1"></i>الحاويات
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">بحث عن محتوى</li>
                    </ol>
                </nav>
                <div class="header-title-wrapper">
                    <div class="header-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <div>
                        <h1 class="mb-0 fw-bold text-white" style="font-size: 1.5rem;">بحث عن محتوى</h1>
                        <p class="text-white-50 mb-0" style="font-size: 0.8rem;">
                            <i class="fas fa-info-circle me-1"></i>
                            أدخل اسم المحتوى أو الباركود لعرض التفاصيل والسجل
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-5 text-md-end mt-2 mt-md-0">
                <div class="d-flex gap-2 justify-content-md-end flex-wrap">
                    @if(isset($results) && $results->isNotEmpty())
                    <button onclick="window.print()" class="btn btn-print-action">
                        <i class="fas fa-print me-2"></i>طباعة
                        <span class="badge-print-count">{{ $results->count() }}</span>
                    </button>
                    @endif
                    <a href="{{ route('containers.index') }}" class="btn btn-back-action">
                        <i class="fas fa-arrow-right me-2"></i>عودة
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ نموذج البحث --}}
    {{-- ============================================================ --}}
    <div class="row d-print-none mb-4">
        <div class="col-lg-8 mx-auto">
            <div class="card search-card">
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('containers.contents.search') }}" id="searchForm">
                        <div class="search-box">
                            <div class="input-group input-group-lg">
                                <span class="input-group-text search-icon-box">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" 
                                       name="query" 
                                       id="searchQuery" 
                                       class="form-control search-input" 
                                       placeholder="ابحث باسم المحتوى أو الباركود..."
                                       value="{{ request('query') }}"
                                       autofocus>
                                <button type="submit" class="btn search-submit-btn">
                                    <i class="fas fa-arrow-left me-2"></i>بحث
                                </button>
                            </div>
                            <div class="search-hint mt-2 text-center">
                                <small class="text-muted">
                                    <i class="fas fa-lightbulb me-1"></i>
                                    مثال: "مكتب" أو "CONT-001-A7B3C9"
                                </small>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ محتوى النتائج --}}
    {{-- ============================================================ --}}
    @if(isset($results) && $results->isNotEmpty())
    <div id="printArea">

        {{-- رأس الطباعة (يظهر فقط عند الطباعة) --}}
        <div class="print-header-only">
            <div class="print-header-content">
                <div class="print-title-section">
                    <div class="print-icon-box">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div>
                        <h2 class="print-main-title">تقرير نتائج البحث</h2>
                        <div class="print-search-info">
                            <span><i class="fas fa-search"></i> "{{ request('query') }}"</span>
                            <span class="print-sep">|</span>
                            <span><i class="fas fa-list"></i> {{ $results->count() }} نتيجة</span>
                        </div>
                    </div>
                </div>
                <div class="print-date-info">
                    <div>{{ now()->format('Y-m-d') }}</div>
                    <div style="font-size: 0.6rem; color: #94a3b8;">{{ now()->format('H:i:s') }}</div>
                </div>
            </div>
        </div>

        {{-- الإحصائيات (شاشة + طباعة) --}}
        <div class="screen-stats mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="stat-card stat-card-primary">
                        <div class="stat-card-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <div class="stat-card-body">
                            <div class="stat-card-number">{{ $totalItems ?? $results->count() }}</div>
                            <div class="stat-card-label">إجمالي المحتوى</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card stat-card-success">
                        <div class="stat-card-icon">
                            <i class="fas fa-warehouse"></i>
                        </div>
                        <div class="stat-card-body">
                            <div class="stat-card-number">{{ $totalContainers ?? 0 }}</div>
                            <div class="stat-card-label">عدد الحاويات</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card stat-card-info">
                        <div class="stat-card-icon">
                            <i class="fas fa-list-check"></i>
                        </div>
                        <div class="stat-card-body">
                            <div class="stat-card-number">{{ $uniqueContainers->count() ?? 0 }}</div>
                            <div class="stat-card-label">الحاويات الموزع فيها</div>
                            <div class="stat-card-badges">
                                @php
                                    $containerNames = $results->groupBy('container_id')->map(function($items) {
                                        return $items->first()->container->name ?? 'غير معين';
                                    });
                                @endphp
                                @foreach($containerNames->take(3) as $name)
                                    <span class="stat-badge">{{ $name }}</span>
                                @endforeach
                                @if($containerNames->count() > 3)
                                    <span class="stat-badge stat-badge-more">+{{ $containerNames->count() - 3 }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- الإحصائيات للطباعة فقط --}}
        <div class="print-stats">
            <div class="print-stat-box">
                <div class="print-stat-icon" style="background: #667eea20; color: #667eea;">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="print-stat-content">
                    <div class="print-stat-number">{{ $totalItems ?? $results->count() }}</div>
                    <div class="print-stat-label">إجمالي المحتوى</div>
                </div>
            </div>
            <div class="print-stat-box">
                <div class="print-stat-icon" style="background: #10b98120; color: #10b981;">
                    <i class="fas fa-warehouse"></i>
                </div>
                <div class="print-stat-content">
                    <div class="print-stat-number">{{ $totalContainers ?? 0 }}</div>
                    <div class="print-stat-label">عدد الحاويات</div>
                </div>
            </div>
            <div class="print-stat-box">
                <div class="print-stat-icon" style="background: #3b82f620; color: #3b82f6;">
                    <i class="fas fa-list"></i>
                </div>
                <div class="print-stat-content">
                    <div class="print-stat-number">{{ $uniqueContainers->count() ?? 0 }}</div>
                    <div class="print-stat-label">الحاويات الموزع فيها</div>
                    <div class="print-stat-badges">
                        @foreach($containerNames as $name)
                            <span class="print-badge">{{ $name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- جدول النتائج للشاشة --}}
        <div class="screen-table-wrapper">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-2 px-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-table me-2 text-primary"></i>
                            نتائج البحث
                            <span class="badge bg-primary me-2" style="font-size: 0.7rem;">{{ $results->count() }}</span>
                        </h6>
                        <span class="text-muted" style="font-size: 0.75rem;">
                            <i class="fas fa-clock me-1"></i>{{ now()->format('Y-m-d H:i') }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 screen-table">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;" class="text-center">#</th>
                                    <th style="width: 30%;">اسم المحتوى</th>
                                    <th style="width: 18%;">الباركود</th>
                                    <th style="width: 13%;">الفئة</th>
                                    <th style="width: 12%;">الحالة</th>
                                    <th style="width: 15%;">الحاوية</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($results as $index => $item)
                                <tr>
                                    <td class="text-center">
                                        <span class="row-number">{{ $index + 1 }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($item->first_image)
                                                <img src="{{ asset('public/storage/' . $item->first_image) }}" 
                                                     alt="{{ $item->name }}"
                                                     class="item-thumb">
                                            @else
                                                <div class="item-thumb-placeholder">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $item->name }}</div>
                                                <small class="text-muted">{{ $item->category->name ?? 'غير مصنف' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="barcode-code">{{ $item->barcode }}</code>
                                    </td>
                                    <td>
                                        <span class="category-chip">{{ $item->category->name ?? 'غير مصنف' }}</span>
                                    </td>
                                    <td>
                                        @if($item->status == 'active')
                                            <span class="status-badge status-active">
                                                <i class="fas fa-check-circle me-1"></i>نشط
                                            </span>
                                        @elseif($item->status == 'inactive')
                                            <span class="status-badge status-inactive">
                                                <i class="fas fa-pause-circle me-1"></i>غير نشط
                                            </span>
                                        @elseif($item->status == 'under_maintenance')
                                            <span class="status-badge status-maintenance">
                                                <i class="fas fa-wrench me-1"></i>صيانة
                                            </span>
                                        @elseif($item->status == 'damaged')
                                            <span class="status-badge status-damaged">
                                                <i class="fas fa-exclamation-triangle me-1"></i>تالف
                                            </span>
                                        @elseif($item->status == 'lost')
                                            <span class="status-badge status-lost">
                                                <i class="fas fa-times-circle me-1"></i>مفقود
                                            </span>
                                        @else
                                            <span class="status-badge status-other">
                                                {{ $item->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="container-chip">
                                            <i class="fas fa-cube me-1"></i>{{ $item->container->name ?? 'غير معين' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light border-top py-2 px-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted" style="font-size: 0.8rem;">
                            <i class="fas fa-user me-1"></i>{{ auth()->user()->name ?? 'غير محدد' }}
                        </span>
                        <span class="text-muted" style="font-size: 0.8rem;">
                            <i class="fas fa-database me-1"></i>{{ $results->count() }} نتيجة
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- جدول الطباعة فقط --}}
        <div class="print-table-wrapper">
            <table class="print-table">
                <thead>
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 25%;">اسم المحتوى</th>
                        <th style="width: 20%;">الباركود</th>
                        <th style="width: 15%;">الفئة</th>
                        <th style="width: 15%;">الحالة</th>
                        <th style="width: 20%;">الحاوية</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="print-item-name">
                                @if($item->first_image)
                                    <img src="{{ asset('public/storage/' . $item->first_image) }}" 
                                         alt="{{ $item->name }}"
                                         class="print-item-image">
                                @else
                                    <div class="print-item-image-placeholder">
                                        <i class="fas fa-box"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="print-item-title">{{ $item->name }}</div>
                                    <div class="print-item-category">{{ $item->category->name ?? 'غير مصنف' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <code class="print-barcode">{{ $item->barcode }}</code>
                        </td>
                        <td>
                            <span class="print-badge-category">{{ $item->category->name ?? 'غير مصنف' }}</span>
                        </td>
                        <td>
                            @if($item->status == 'active')
                                <span class="print-status-active">نشط</span>
                            @elseif($item->status == 'inactive')
                                <span class="print-status-inactive">غير نشط</span>
                            @elseif($item->status == 'under_maintenance')
                                <span class="print-status-maintenance">صيانة</span>
                            @elseif($item->status == 'damaged')
                                <span class="print-status-damaged">تالف</span>
                            @elseif($item->status == 'lost')
                                <span class="print-status-lost">مفقود</span>
                            @else
                                <span class="print-status-other">{{ $item->status }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="print-container-name">{{ $item->container->name ?? 'غير معين' }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="print-table-footer">
                            <span>بواسطة: {{ auth()->user()->name ?? 'غير محدد' }}</span>
                            <span class="print-sep">|</span>
                            <span>التاريخ: {{ now()->format('Y-m-d H:i:s') }}</span>
                            <span class="print-sep">|</span>
                            <span>النتائج: {{ $results->count() }}</span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

    @elseif(isset($results) && $results->isEmpty())
    <div class="text-center py-5 d-print-none">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-search"></i>
            </div>
            <h5 class="text-dark fw-bold mt-3">لا توجد نتائج</h5>
            <p class="text-muted">لم يتم العثور على محتوى مطابق لـ "<strong>{{ request('query') }}</strong>"</p>
            <a href="{{ route('containers.contents.search') }}" class="btn btn-primary mt-2">
                <i class="fas fa-redo me-2"></i>بحث جديد
            </a>
        </div>
    </div>
    @endif

</div>

<style>
/* ================================================================ */
/* ✅ أنماط الشاشة - رأس الصفحة */
/* ================================================================ */
.page-header-modern {
    background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%);
    border-radius: 1.2rem;
    padding: 1.2rem 1.5rem;
    box-shadow: 0 20px 40px -12px rgba(0,0,0,0.5);
    position: relative;
    overflow: hidden;
}

.page-header-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #4facfe);
    background-size: 300% 100%;
    animation: gradientMove 4s ease infinite;
}

.page-header-modern::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(102,126,234,0.15) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

@keyframes gradientMove {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.breadcrumb-modern {
    background: transparent;
    padding: 0;
    margin-bottom: 0.5rem;
    list-style: none;
    display: flex;
}

.breadcrumb-modern .breadcrumb-item {
    color: rgba(255,255,255,0.5);
    font-size: 0.8rem;
}

.breadcrumb-modern .breadcrumb-item + .breadcrumb-item::before {
    content: '/';
    color: rgba(255,255,255,0.3);
    margin: 0 0.5rem;
}

.breadcrumb-modern .breadcrumb-item a {
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    transition: all 0.2s;
}

.breadcrumb-modern .breadcrumb-item a:hover {
    color: #ffffff;
}

.breadcrumb-modern .breadcrumb-item.active {
    color: #ffffff;
    font-weight: 500;
}

.header-title-wrapper {
    display: flex;
    align-items: center;
    gap: 1rem;
    position: relative;
    z-index: 1;
}

.header-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, rgba(102,126,234,0.3), rgba(118,75,162,0.3));
    border-radius: 0.85rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: #667eea;
    border: 1px solid rgba(102,126,234,0.3);
    backdrop-filter: blur(10px);
}

/* ================================================================ */
/* ✅ أنماط الشاشة - أزرار */
/* ================================================================ */
.btn-print-action {
    background: linear-gradient(135deg, #1e293b, #334155);
    color: #ffffff;
    border: none;
    border-radius: 0.75rem;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 0.5rem 1.2rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(30, 41, 59, 0.3);
}

.btn-print-action::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    transition: left 0.5s ease;
}

.btn-print-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(30, 41, 59, 0.4);
    color: #ffffff;
}

.btn-print-action:hover::before {
    left: 100%;
}

.btn-print-action .badge-print-count {
    background: rgba(255,255,255,0.2);
    padding: 0.1rem 0.5rem;
    border-radius: 0.5rem;
    font-size: 0.65rem;
    margin-right: 0.4rem;
    font-weight: 700;
}

.btn-back-action {
    background: rgba(255,255,255,0.1);
    color: #ffffff;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 0.75rem;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 0.5rem 1.2rem;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.btn-back-action:hover {
    background: rgba(255,255,255,0.2);
    color: #ffffff;
    transform: translateY(-2px);
}

/* ================================================================ */
/* ✅ أنماط الشاشة - البحث */
/* ================================================================ */
.search-card {
    border: none;
    border-radius: 1rem;
    box-shadow: 0 10px 30px -5px rgba(0,0,0,0.1);
    transition: box-shadow 0.3s ease;
}

.search-card:hover {
    box-shadow: 0 15px 40px -5px rgba(0,0,0,0.15);
}

.search-icon-box {
    background: linear-gradient(135deg, #667eea, #764ba2) !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 0.85rem 0 0 0.85rem !important;
    padding: 0.6rem 1.2rem !important;
    font-size: 1.1rem;
}

.search-input {
    border: 2px solid #e2e8f0 !important;
    border-left: none !important;
    border-radius: 0 !important;
    font-size: 1rem !important;
    padding: 0.6rem 1rem !important;
    transition: all 0.3s ease;
    background: #fafbfc;
}

.search-input:focus {
    box-shadow: none !important;
    background: #ffffff;
    border-color: #667eea !important;
    border-left: none !important;
}

.search-input::placeholder {
    color: #94a3b8;
}

.search-submit-btn {
    background: linear-gradient(135deg, #667eea, #764ba2) !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 0 0.85rem 0.85rem 0 !important;
    padding: 0.6rem 2rem !important;
    font-size: 1rem !important;
    font-weight: 600;
    transition: all 0.3s ease;
}

.search-submit-btn:hover {
    background: linear-gradient(135deg, #5a6fd6, #6a4299) !important;
    transform: scale(1.02);
    color: #ffffff !important;
}

.search-hint {
    font-size: 0.75rem;
}

/* ================================================================ */
/* ✅ أنماط الشاشة - الإحصائيات */
/* ================================================================ */
.stat-card {
    border-radius: 1rem;
    padding: 1.2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    opacity: 0.1;
    transform: translate(30%, -30%);
}

.stat-card:hover {
    transform: translateY(-3px);
}

.stat-card-primary {
    background: linear-gradient(135deg, #ffffff, #eef2ff);
    box-shadow: 0 5px 20px -5px rgba(102,126,234,0.2);
    border-left: 4px solid #667eea;
}

.stat-card-primary::before { background: #667eea; }
.stat-card-primary:hover { box-shadow: 0 10px 30px -5px rgba(102,126,234,0.3); }

.stat-card-success {
    background: linear-gradient(135deg, #ffffff, #ecfdf5);
    box-shadow: 0 5px 20px -5px rgba(16,185,129,0.2);
    border-left: 4px solid #10b981;
}

.stat-card-success::before { background: #10b981; }
.stat-card-success:hover { box-shadow: 0 10px 30px -5px rgba(16,185,129,0.3); }

.stat-card-info {
    background: linear-gradient(135deg, #ffffff, #eff6ff);
    box-shadow: 0 5px 20px -5px rgba(59,130,246,0.2);
    border-left: 4px solid #3b82f6;
}

.stat-card-info::before { background: #3b82f6; }
.stat-card-info:hover { box-shadow: 0 10px 30px -5px rgba(59,130,246,0.3); }

.stat-card-icon {
    width: 52px;
    height: 52px;
    border-radius: 0.85rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
}

.stat-card-primary .stat-card-icon {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #ffffff;
}

.stat-card-success .stat-card-icon {
    background: linear-gradient(135deg, #10b981, #059669);
    color: #ffffff;
}

.stat-card-info .stat-card-icon {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: #ffffff;
}

.stat-card-body {
    flex: 1;
    min-width: 0;
}

.stat-card-number {
    font-size: 1.8rem;
    font-weight: 800;
    line-height: 1;
    font-family: 'Segoe UI', sans-serif;
}

.stat-card-primary .stat-card-number { color: #667eea; }
.stat-card-success .stat-card-number { color: #10b981; }
.stat-card-info .stat-card-number { color: #3b82f6; }

.stat-card-label {
    font-size: 0.85rem;
    color: #64748b;
    font-weight: 500;
    margin-top: 0.15rem;
}

.stat-card-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    margin-top: 0.5rem;
}

.stat-badge {
    background: #eef2ff;
    color: #4338ca;
    padding: 0.15rem 0.6rem;
    border-radius: 2rem;
    font-size: 0.7rem;
    font-weight: 600;
    border: 1px solid #c7d2fe;
}

.stat-badge-more {
    background: #f1f5f9;
    color: #64748b;
    border-color: #e2e8f0;
}

/* ================================================================ */
/* ✅ أنماط الشاشة - الجدول */
/* ================================================================ */
.screen-table-wrapper .card {
    border-radius: 1rem;
    overflow: hidden;
}

.screen-table-wrapper .card-header {
    border-radius: 1rem 1rem 0 0 !important;
}

.screen-table {
    font-size: 0.9rem;
    margin-bottom: 0;
}

.screen-table thead th {
    font-weight: 700;
    color: #334155;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    padding: 0.85rem 1rem;
    border-bottom: 2px solid #e2e8f0;
    white-space: nowrap;
}

.screen-table tbody td {
    padding: 0.75rem 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    color: #475569;
}

.screen-table tbody tr {
    transition: all 0.2s ease;
}

.screen-table tbody tr:hover {
    background-color: #f8fafc;
}

.screen-table tbody tr:hover td {
    color: #1e293b;
}

.row-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 0.5rem;
    background: #f1f5f9;
    color: #64748b;
    font-size: 0.8rem;
    font-weight: 700;
}

.item-thumb {
    width: 42px;
    height: 42px;
    object-fit: cover;
    border-radius: 0.6rem;
    border: 2px solid #e2e8f0;
    flex-shrink: 0;
}

.item-thumb-placeholder {
    width: 42px;
    height: 42px;
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    border-radius: 0.6rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 1rem;
    border: 2px solid #e2e8f0;
    flex-shrink: 0;
}

.barcode-code {
    font-family: 'Courier New', monospace;
    font-size: 0.8rem;
    background: #f8fafc;
    padding: 0.3rem 0.7rem;
    border-radius: 0.5rem;
    color: #475569;
    border: 1px solid #e2e8f0;
    letter-spacing: 0.05em;
}

.category-chip {
    display: inline-block;
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    color: #4338ca;
    padding: 0.25rem 0.75rem;
    border-radius: 2rem;
    font-size: 0.78rem;
    font-weight: 600;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.7rem;
    border-radius: 2rem;
    font-size: 0.78rem;
    font-weight: 600;
    white-space: nowrap;
}

.status-active {
    background: #ecfdf5;
    color: #059669;
    border: 1px solid #a7f3d0;
}

.status-inactive {
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
}

.status-maintenance {
    background: #fffbeb;
    color: #d97706;
    border: 1px solid #fde68a;
}

.status-damaged {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

.status-lost {
    background: #f8fafc;
    color: #1e293b;
    border: 1px solid #cbd5e1;
}

.status-other {
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
}

.container-chip {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    color: #1d4ed8;
    padding: 0.25rem 0.7rem;
    border-radius: 2rem;
    font-size: 0.78rem;
    font-weight: 600;
    border: 1px solid #bfdbfe;
}

.screen-table-wrapper .card-footer {
    border-radius: 0 0 1rem 1rem !important;
}

/* ================================================================ */
/* ✅ أنماط الشاشة - الحالة الفارغة */
/* ================================================================ */
.empty-state {
    padding: 3rem 1rem;
}

.empty-state-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto;
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: #94a3b8;
}

/* ================================================================ */
/* ✅ إخفاء عناصر الطباعة على الشاشة */
/* ================================================================ */
.print-header-only,
.print-stats,
.print-table-wrapper {
    display: none !important;
}

/* ================================================================ */
/* ✅ ريسبونسيف */
/* ================================================================ */
@media (max-width: 768px) {
    .page-header-modern {
        padding: 0.8rem 1rem;
        border-radius: 0.85rem;
    }

    .header-title-wrapper {
        gap: 0.6rem;
    }

    .header-icon {
        width: 38px;
        height: 38px;
        font-size: 1rem;
    }

    .header-title-wrapper h1 {
        font-size: 1.15rem !important;
    }

    .search-box .input-group {
        flex-direction: column;
        gap: 0.5rem;
    }

    .search-icon-box {
        border-radius: 0.75rem !important;
        width: 100%;
        justify-content: center;
    }

    .search-input {
        border-radius: 0.75rem !important;
        border: 2px solid #e2e8f0 !important;
    }

    .search-submit-btn {
        border-radius: 0.75rem !important;
        width: 100%;
    }

    .btn-print-action,
    .btn-back-action {
        width: 100%;
        justify-content: center;
    }

    .stat-card {
        padding: 1rem;
    }

    .stat-card-number {
        font-size: 1.5rem;
    }

    .screen-table {
        font-size: 0.8rem;
    }

    .screen-table thead th,
    .screen-table tbody td {
        padding: 0.6rem 0.5rem;
    }

    .item-thumb,
    .item-thumb-placeholder {
        width: 34px;
        height: 34px;
    }
}

@media (max-width: 576px) {
    .container-fluid {
        padding-left: 0.5rem !important;
        padding-right: 0.5rem !important;
    }

    .screen-table-wrapper .card-header {
        flex-direction: column;
        gap: 0.5rem;
        align-items: flex-start !important;
    }
}

/* ================================================================ */
/* ✅ أنماط الطباعة فقط */
/* ================================================================ */
@media print {
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    body {
        margin: 0 !important;
        padding: 0.3cm !important;
        background: #ffffff !important;
        font-size: 10pt !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
        direction: rtl !important;
    }

    /* إخفاء عناصر الشاشة */
    .d-print-none,
    .page-header-modern,
    .search-card,
    .search-box,
    .search-hint,
    .breadcrumb-modern,
    .btn,
    .btn-print-action,
    .btn-back-action,
    .screen-stats,
    .screen-table-wrapper,
    .empty-state {
        display: none !important;
    }

    /* إلغاء المارجين والبادينج */
    .container-fluid,
    .row,
    [class*="col-"] {
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
        width: 100% !important;
    }

    /* ============================================================ */
    /* ✅ إظهار عناصر الطباعة */
    /* ============================================================ */
    .print-header-only {
        display: block !important;
        border-bottom: 2px solid #667eea;
        padding-bottom: 0.2cm;
        margin-bottom: 0.3cm;
    }

    .print-header-content {
        display: flex !important;
        justify-content: space-between !important;
        align-items: flex-start !important;
    }

    .print-title-section {
        display: flex !important;
        align-items: center !important;
        gap: 0.3cm !important;
    }

    .print-icon-box {
        width: 1cm !important;
        height: 1cm !important;
        background: linear-gradient(135deg, #667eea, #764ba2) !important;
        border-radius: 0.2cm !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #ffffff !important;
        font-size: 0.5cm !important;
    }

    .print-main-title {
        font-size: 0.9cm !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        margin: 0 !important;
    }

    .print-search-info {
        font-size: 0.35cm !important;
        color: #64748b !important;
        margin-top: 0.05cm !important;
    }

    .print-search-info i {
        margin-left: 0.1cm !important;
    }

    .print-sep {
        margin: 0 0.15cm !important;
        color: #cbd5e1 !important;
    }

    .print-date-info {
        text-align: left !important;
        direction: ltr !important;
        font-size: 0.35cm !important;
        color: #94a3b8 !important;
    }

    /* ============================================================ */
    /* ✅ إحصائيات الطباعة */
    /* ============================================================ */
    .print-stats {
        display: grid !important;
        grid-template-columns: 1fr 1fr 1.8fr !important;
        gap: 0.2cm !important;
        margin-bottom: 0.3cm !important;
    }

    .print-stat-box {
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.15cm !important;
        padding: 0.15cm 0.25cm !important;
        display: flex !important;
        align-items: center !important;
        gap: 0.2cm !important;
    }

    .print-stat-icon {
        width: 0.7cm !important;
        height: 0.7cm !important;
        border-radius: 0.15cm !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 0.3cm !important;
        flex-shrink: 0 !important;
    }

    .print-stat-content {
        flex: 1 !important;
        min-width: 0 !important;
    }

    .print-stat-number {
        font-size: 0.7cm !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        line-height: 1 !important;
        font-family: 'Courier New', monospace !important;
    }

    .print-stat-label {
        font-size: 0.3cm !important;
        color: #64748b !important;
        font-weight: 500 !important;
    }

    .print-stat-badges {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 0.08cm !important;
        margin-top: 0.05cm !important;
    }

    .print-badge {
        background: #eef2ff !important;
        color: #4338ca !important;
        padding: 0.02cm 0.2cm !important;
        border-radius: 0.1cm !important;
        font-size: 0.3cm !important;
        font-weight: 600 !important;
        border: 1px solid #c7d2fe !important;
    }

    /* ============================================================ */
    /* ✅ جدول الطباعة */
    /* ============================================================ */
    .print-table-wrapper {
        display: block !important;
        margin-top: 0.2cm !important;
    }

    .print-table {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 0.35cm !important;
    }

    .print-table th {
        background: #f1f5f9 !important;
        color: #1e293b !important;
        font-weight: 600 !important;
        padding: 0.15cm 0.2cm !important;
        border: 1px solid #e2e8f0 !important;
        text-align: center !important;
    }

    .print-table td {
        padding: 0.12cm 0.2cm !important;
        border: 1px solid #e2e8f0 !important;
        vertical-align: middle !important;
    }

    .print-table tbody tr:nth-child(even) {
        background: #fafafa !important;
    }

    .print-item-name {
        display: flex !important;
        align-items: center !important;
        gap: 0.15cm !important;
    }

    .print-item-image {
        width: 0.5cm !important;
        height: 0.5cm !important;
        object-fit: cover !important;
        border-radius: 0.08cm !important;
        border: 1px solid #e2e8f0 !important;
    }

    .print-item-image-placeholder {
        width: 0.5cm !important;
        height: 0.5cm !important;
        background: #f1f5f9 !important;
        border-radius: 0.08cm !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #94a3b8 !important;
        font-size: 0.2cm !important;
        border: 1px solid #e2e8f0 !important;
    }

    .print-item-title {
        font-weight: 600 !important;
        color: #1e293b !important;
        font-size: 0.35cm !important;
    }

    .print-item-category {
        font-size: 0.28cm !important;
        color: #94a3b8 !important;
    }

    .print-barcode {
        font-family: 'Courier New', monospace !important;
        font-size: 0.3cm !important;
        background: #f1f5f9 !important;
        padding: 0.02cm 0.15cm !important;
        border-radius: 0.08cm !important;
        color: #475569 !important;
    }

    .print-badge-category {
        background: #eef2ff !important;
        color: #667eea !important;
        padding: 0.02cm 0.2cm !important;
        border-radius: 0.1cm !important;
        font-size: 0.3cm !important;
        font-weight: 500 !important;
    }

    .print-status-active {
        background: #10b981 !important;
        color: #ffffff !important;
        padding: 0.02cm 0.15cm !important;
        border-radius: 0.08cm !important;
        font-size: 0.3cm !important;
    }

    .print-status-inactive {
        background: #64748b !important;
        color: #ffffff !important;
        padding: 0.02cm 0.15cm !important;
        border-radius: 0.08cm !important;
        font-size: 0.3cm !important;
    }

    .print-status-maintenance {
        background: #f59e0b !important;
        color: #ffffff !important;
        padding: 0.02cm 0.15cm !important;
        border-radius: 0.08cm !important;
        font-size: 0.3cm !important;
    }

    .print-status-damaged {
        background: #ef4444 !important;
        color: #ffffff !important;
        padding: 0.02cm 0.15cm !important;
        border-radius: 0.08cm !important;
        font-size: 0.3cm !important;
    }

    .print-status-lost {
        background: #1e293b !important;
        color: #ffffff !important;
        padding: 0.02cm 0.15cm !important;
        border-radius: 0.08cm !important;
        font-size: 0.3cm !important;
    }

    .print-status-other {
        background: #64748b !important;
        color: #ffffff !important;
        padding: 0.02cm 0.15cm !important;
        border-radius: 0.08cm !important;
        font-size: 0.3cm !important;
    }

    .print-container-name {
        background: #dbeafe !important;
        color: #1e40af !important;
        padding: 0.02cm 0.2cm !important;
        border-radius: 0.08cm !important;
        font-size: 0.3cm !important;
        font-weight: 500 !important;
    }

    .print-table-footer {
        background: #f8fafc !important;
        border-top: 2px solid #e2e8f0 !important;
        font-size: 0.3cm !important;
        color: #64748b !important;
        text-align: center !important;
        padding: 0.1cm 0.2cm !important;
    }

    .print-table-footer .print-sep {
        margin: 0 0.1cm !important;
        color: #cbd5e1 !important;
    }
}
</style>

<script>
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        @if(isset($results) && $results->isNotEmpty())
        e.preventDefault();
        window.print();
        @endif
    }
});
</script>
@endsection