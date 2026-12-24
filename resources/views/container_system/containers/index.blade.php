@extends('layouts.app')

@section('title', 'إدارة التريلات والحاويات')

@section('content')
<div class="container-fluid py-4 containers-dashboard">
    {{-- ============================================================ --}}
    {{-- ✅ رأس الصفحة - تصميم زجاجي عصري --}}
    {{-- ============================================================ --}}
    <div class="dashboard-glass-header mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="header-content-wrapper">
                    <div class="header-icon-badge">
                        <i class="fas fa-truck-moving"></i>
                    </div>
                    <div class="header-text">
                        <h1 class="mb-1">
                            نظام إدارة التريلات والحاويات
                            <span class="live-indicator">
                                <span class="live-dot"></span>
                                مباشر
                            </span>
                        </h1>
                        <p class="mb-0">
                            إدارة متكاملة لجميع التريلات والحاويات في مشاريعك
                            <span class="header-divider">•</span>
                            <span class="header-date">{{ now()->format('d M Y') }}</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <div class="header-actions">
                    <a href="{{ route('containers.totals') }}" class="glass-action-btn totals-btn">
                        <i class="fas fa-chart-pie"></i>
                        <span>إجماليات</span>
                    </a>
                    <a href="{{ route('containers.reports.transfers') }}" class="glass-action-btn totals-btn">
                        <i class="fas fa-route"></i>
                        <span>التنقلات</span>
                    </a>
                    <button onclick="window.print()" class="glass-action-btn">
                        <i class="fas fa-print"></i>
                        <span>طباعة</span>
                    </button>
                    <a href="{{ route('containers.create') }}" class="glass-action-btn primary">
                        <i class="fas fa-plus-circle"></i>
                        <span>إضافة جديدة</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ البطاقات الإحصائية الرئيسية --}}
    {{-- ============================================================ --}}
    @php
        $totalContainers = $containers->count();
        $totalTrailers = $containers->where('container_type', 'trailer')->count();
        $totalContainersOnly = $containers->where('container_type', 'container')->count();
        $activeCount = $containers->where('status', 'active')->count();
        $maintenanceCount = $containers->where('status', 'maintenance')->count();
        $inactiveCount = $containers->where('status', 'inactive')->count();
        $activeTrailers = $containers->where('status', 'active')->where('container_type', 'trailer')->count();
        $activeContainers = $containers->where('status', 'active')->where('container_type', 'container')->count();
    @endphp

    <div class="row g-3 mb-4">
        {{-- إجمالي الوحدات --}}
        <div class="col-6 col-lg-3">
            <div class="modern-stat-card stat-total">
                <div class="stat-bg-pattern"></div>
                <div class="stat-icon-wrap">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stat-body">
                    <span class="stat-label">إجمالي الوحدات</span>
                    <h3 class="stat-value">{{ $totalContainers }}</h3>
                </div>
                <div class="stat-footer">
                    <i class="fas fa-chart-line"></i>
                    <span>جميع الوحدات</span>
                </div>
            </div>
        </div>

        {{-- الحاويات --}}
        <div class="col-6 col-lg-3">
            <div class="modern-stat-card stat-container">
                <div class="stat-bg-pattern"></div>
                <div class="stat-icon-wrap">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-body">
                    <span class="stat-label">الحاويات</span>
                    <h3 class="stat-value">{{ $totalContainersOnly }}</h3>
                </div>
                <div class="stat-footer">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ $activeContainers }} نشطة</span>
                </div>
            </div>
        </div>

        {{-- التريلات --}}
        <div class="col-6 col-lg-3">
            <div class="modern-stat-card stat-trailer">
                <div class="stat-bg-pattern"></div>
                <div class="stat-icon-wrap">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-body">
                    <span class="stat-label">التريلات</span>
                    <h3 class="stat-value">{{ $totalTrailers }}</h3>
                </div>
                <div class="stat-footer">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ $activeTrailers }} نشطة</span>
                </div>
            </div>
        </div>

        {{-- تحت الصيانة --}}
        <div class="col-6 col-lg-3">
            <div class="modern-stat-card stat-maintenance">
                <div class="stat-bg-pattern"></div>
                <div class="stat-icon-wrap">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="stat-body">
                    <span class="stat-label">تحت الصيانة</span>
                    <h3 class="stat-value">{{ $maintenanceCount }}</h3>
                </div>
                <div class="stat-footer">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>بحاجة لمتابعة</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ إحصائيات المشاريع - تصميم عصري قابل للطي --}}
    {{-- ============================================================ --}}
    @php
        $projectColorsArray = [
            1 => '#4361ee', 2 => '#e63946', 3 => '#2a9d8f', 4 => '#e9c46a',
            5 => '#f4a261', 6 => '#9b5de5', 7 => '#fb8b67', 8 => '#06d6a0',
            9 => '#ef476f', 10 => '#118ab2', 11 => '#ffd166', 12 => '#7209b7',
            13 => '#f72585', 14 => '#4c9f70', 15 => '#d62828',
        ];
        
        $getProjectColor = function($id) use ($projectColorsArray) {
            $index = ($id % count($projectColorsArray));
            return $projectColorsArray[$index] ?? '#4361ee';
        };
        
        $projectsWithContainers = $projects->filter(function($project) use ($containers) {
            return $containers->filter(function($c) use ($project) {
                return $c->currentLocation && $c->currentLocation->project_id == $project->id;
            })->count() > 0;
        });
    @endphp

    @if($projectsWithContainers->count() > 0)
    <div class="modern-projects-card mb-4">
        <div class="modern-projects-header" onclick="toggleProjects()">
            <div class="projects-header-left">
                <div class="projects-icon-wrap">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <div>
                    <h5 class="mb-0">توزيع الوحدات حسب المشروع</h5>
                    <small class="text-muted">عرض تفصيلي لعدد الوحدات في كل مشروع</small>
                </div>
            </div>
            <div class="projects-header-right">
                <span class="projects-count-badge">
                    <i class="fas fa-layer-group"></i>
                    {{ $projectsWithContainers->count() }} مشروع
                </span>
                <div class="toggle-chevron">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>
        <div class="modern-projects-body" id="projectsCollapse">
            <div class="modern-projects-grid">
                @foreach($projectsWithContainers as $project)
                    @php
                        $projectColor = $getProjectColor($project->id);
                        $projectContainers = $containers->filter(function($c) use ($project) {
                            return $c->currentLocation && $c->currentLocation->project_id == $project->id;
                        });
                        $total = $projectContainers->count();
                        $totalTrailersInProject = $projectContainers->where('container_type', 'trailer')->count();
                        $totalContainersInProject = $projectContainers->where('container_type', 'container')->count();
                        $activeCount = $projectContainers->where('status', 'active')->count();
                        $percentage = $total > 0 ? round(($activeCount / $total) * 100) : 0;
                    @endphp
                    <div class="modern-project-item" style="--project-color: {{ $projectColor }};">
                        <div class="project-item-header">
                            <div class="project-color-dot"></div>
                            <span class="project-item-name">{{ $project->name }}</span>
                            <span class="project-item-total">{{ $total }}</span>
                        </div>
                        <div class="project-item-types">
                            <span class="type-badge type-container">
                                <i class="fas fa-box"></i> {{ $totalContainersInProject }}
                            </span>
                            <span class="type-badge type-trailer">
                                <i class="fas fa-truck"></i> {{ $totalTrailersInProject }}
                            </span>
                        </div>
                        <div class="project-item-progress">
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $percentage }}%;"></div>
                            </div>
                            <div class="progress-info">
                                <span>{{ $activeCount }} نشط</span>
                                <span class="progress-percent">{{ $percentage }}%</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- قسم الطباعة - توزيع التريلات حسب المشروع --}}
    <div class="print-only">
        <div class="print-header-mini">
            <h4>📦 توزيع الوحدات حسب المشروع</h4>
            <p>{{ now()->format('Y/m/d') }}</p>
        </div>
        
        <div class="print-projects-mini">
            @php
                $projectsForPrint = $projects->filter(function($project) use ($containers) {
                    return $containers->filter(function($c) use ($project) {
                        return $c->currentLocation && $c->currentLocation->project_id == $project->id;
                    })->count() > 0;
                });
            @endphp
            
            @foreach($projectsForPrint as $project)
                @php
                    $projectContainers = $containers->filter(function($c) use ($project) {
                        return $c->currentLocation && $c->currentLocation->project_id == $project->id;
                    });
                    $total = $projectContainers->count();
                    $totalTrailersInProject = $projectContainers->where('container_type', 'trailer')->count();
                    $totalContainersInProject = $projectContainers->where('container_type', 'container')->count();
                    $activeCount = $projectContainers->where('status', 'active')->count();
                    $percentage = $total > 0 ? round(($activeCount / $total) * 100) : 0;
                @endphp
                <div class="print-project-mini-card">
                    <div class="print-project-mini-title">{{ $project->name }}</div>
                    <div class="print-project-mini-count">{{ $total }} وحدة</div>
                    <div class="print-project-mini-types">
                        <span>📦 {{ $totalContainersInProject }} حاوية</span>
                        <span>🏢{{ $totalTrailersInProject }} تريلة</span>
                    </div>
                    <div class="print-project-mini-bar">
                        <div class="print-project-mini-fill" style="width: {{ $percentage }}%"></div>
                    </div>
                    <div class="print-project-mini-stats">
                        <span>✅ {{ $activeCount }} نشط</span>
                        <span>📊 {{ $percentage }}%</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ شريط البحث المتقدم - تصميم زجاجي --}}
    {{-- ============================================================ --}}
    <div class="modern-search-card mb-4">
        <form method="GET" action="{{ route('containers.index') }}" class="modern-search-form">
            <div class="search-main-field">
                <div class="search-icon-wrap">
                    <i class="fas fa-search"></i>
                </div>
                <input type="text" name="search" class="modern-search-input" 
                       placeholder="ابحث باسم الوحدة، الرمز، أو الباركود..." 
                       value="{{ request('search') }}">
            </div>
            
            <div class="search-filters-row">
                {{-- ✅ فلتر نوع الوحدة (حاوية / تريلة) --}}
                <div class="filter-pill">
                    <i class="fas fa-truck"></i>
                    <select name="container_type" class="filter-select-modern">
                        <option value="">كل الوحدات</option>
                        <option value="container" {{ request('container_type') == 'container' ? 'selected' : '' }}>📦 حاوية</option>
                        <option value="trailer" {{ request('container_type') == 'trailer' ? 'selected' : '' }}>🏢 تريلة</option>
                    </select>
                </div>
                <div class="filter-pill">
                    <i class="fas fa-layer-group"></i>
                    <select name="type" class="filter-select-modern">
                        <option value="">كل الأنواع</option>
                        <option value="مكتبي" {{ request('type') == 'مكتبي' ? 'selected' : '' }}>📋 مكتبي</option>
                        <option value="سكني" {{ request('type') == 'سكني' ? 'selected' : '' }}>🏠 سكني</option>
                        <option value="تخزيني" {{ request('type') == 'تخزيني' ? 'selected' : '' }}>📦 تخزيني</option>
                        <option value="مطبخ" {{ request('type') == 'مطبخ' ? 'selected' : '' }}>🍳 مطبخ</option>
                        <option value="حمام" {{ request('type') == 'حمام' ? 'selected' : '' }}>🚿 حمام</option>
                        <option value="ورشة" {{ request('type') == 'ورشة' ? 'selected' : '' }}>🔧 ورشة</option>
                        <option value="اجتماعات" {{ request('type') == 'اجتماعات' ? 'selected' : '' }}>👥 اجتماعات</option>
                        <option value="أخرى" {{ request('type') == 'أخرى' ? 'selected' : '' }}>📌 أخرى</option>
                    </select>
                </div>
                <div class="filter-pill">
                    <i class="fas fa-signal"></i>
                    <select name="status" class="filter-select-modern">
                        <option value="">كل الحالات</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>✅ نشط</option>
                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>🔧 صيانة</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>⭕ غير نشط</option>
                    </select>
                </div>
                <div class="filter-pill">
                    <i class="fas fa-project-diagram"></i>
                    <select name="project_id" class="filter-select-modern">
                        <option value="">كل المشاريع</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>🏗️ {{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="search-submit-btn">
                    <i class="fas fa-search"></i>
                    <span>بحث</span>
                </button>
                <a href="{{ route('containers.index') }}" class="search-reset-btn">
                    <i class="fas fa-redo"></i>
                    <span>إعادة تعيين</span>
                </a>
            </div>
        </form>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ قائمة الوحدات - عرض شبكي عصري --}}
    {{-- ============================================================ --}}
    <div class="modern-containers-section">
        <div class="modern-section-header">
            <div class="section-title-wrap">
                <div class="section-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <div>
                    <h3 class="mb-0">قائمة الوحدات</h3>
                    <p class="text-muted mb-0 small">جميع الوحدات المسجلة في النظام</p>
                </div>
            </div>
            <div class="section-stats-wrap">
                <span class="section-stat-chip">
                    <i class="fas fa-box"></i>
                    <span>{{ $containers->count() }}</span>
                    <span class="chip-label">وحدة</span>
                </span>
                @if(request('container_type') == 'trailer')
                    <span class="section-stat-chip" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; border-color: rgba(245, 158, 11, 0.2);">
                        <i class="fas fa-truck"></i>
                        <span>تريلات</span>
                    </span>
                @elseif(request('container_type') == 'container')
                    <span class="section-stat-chip" style="background: rgba(102, 126, 234, 0.1); color: #667eea; border-color: rgba(102, 126, 234, 0.2);">
                        <i class="fas fa-box"></i>
                        <span>حاويات</span>
                    </span>
                @endif
            </div>
        </div>

        <div class="modern-containers-grid">
            @forelse($containers as $container)
                @php
                    $isTrailer = $container->container_type === 'trailer';
                    $projectColor = '#6b7280';
                    $projectName = 'غير معين';
                    if ($container->currentLocation && $container->currentLocation->project) {
                        $projectColor = $getProjectColor($container->currentLocation->project->id);
                        $projectName = $container->currentLocation->project->name;
                    }
                @endphp
                <div class="modern-container-card {{ $isTrailer ? 'card-trailer' : 'card-container' }}" style="--project-color: {{ $projectColor }};">
                    {{-- شريط علوي ملون --}}
                    <div class="card-top-accent"></div>
                    
                    {{-- شارة نوع الوحدة --}}
                    <div class="card-type-badge {{ $isTrailer ? 'badge-trailer' : 'badge-container' }}">
                        @if($isTrailer)
                            <i class="fas fa-building"></i> تريلة
                        @else
                            <i class="fas fa-box"></i> حاوية
                        @endif
                    </div>
                    
                    {{-- صورة الوحدة --}}
                    <div class="card-image-section">
                        @php
                            $imageUrl = $container->primaryImage 
                                ? asset('public/storage/' . $container->primaryImage->image_path) 
                                : null;
                        @endphp
                        @if($imageUrl)
                            <img src="{{ $imageUrl }}" alt="{{ $container->name }}">
                        @else
                            <div class="no-image-placeholder">
                                <i class="fas {{ $isTrailer ? 'fa-truck' : 'fa-camera' }}"></i>
                                <span>لا توجد صورة</span>
                            </div>
                        @endif
                        
                        {{-- شارة الحالة --}}
                        <div class="modern-status-badge status-{{ $container->status }}">
                            @if($container->status == 'active')
                                <span class="status-dot"></span>
                                نشط
                            @elseif($container->status == 'maintenance')
                                <i class="fas fa-tools"></i>
                                صيانة
                            @else
                                <i class="fas fa-ban"></i>
                                غير نشط
                            @endif
                        </div>
                    </div>

                    {{-- محتوى البطاقة --}}
                    <div class="card-content-section">
                        <div class="card-title-row">
                            <h4 class="card-title">{{ $container->name }}</h4>
                        </div>
                        <div class="card-code">
                            <i class="fas fa-hashtag"></i>
                            <span>{{ $container->code }}</span>
                        </div>

                        {{-- المواصفات --}}
                        <div class="card-specs">
                            @if($container->has_bathroom)
                                <span class="spec-chip"><i class="fas fa-bath"></i> حمام</span>
                            @endif
                            @if($container->has_kitchen)
                                <span class="spec-chip"><i class="fas fa-utensils"></i> مطبخ</span>
                            @endif
                            @if($container->type)
                                <span class="spec-chip type-chip">{{ $container->type }}</span>
                            @endif
                        </div>

                        {{-- الموقع --}}
                        <div class="card-location">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ $projectName }}</span>
                        </div>

                        {{-- إحصائيات سريعة --}}
                        <div class="card-quick-stats">
                            <div class="quick-stat">
                                <i class="fas fa-cubes"></i>
                                <span>{{ (int) ($container->contents_sum_quantity ?? 0) }} قطعة</span>
                            </div>
                            <div class="quick-stat">
                                <i class="fas fa-cube"></i>
                                <span>{{ $container->contents_count ?? 0 }} صنف</span>
                            </div>
                            @if($container->length && $container->width && $container->height)
                                <div class="quick-stat">
                                    <i class="fas fa-ruler-combined"></i>
                                    <span>{{ $container->length }}×{{ $container->width }}×{{ $container->height }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- أزرار الإجراءات --}}
                    <div class="card-actions-section">
                        <a href="{{ route('containers.show', $container) }}" class="action-btn action-view">
                            <i class="fas fa-eye"></i>
                            <span>عرض</span>
                        </a>
                        <a href="{{ route('containers.edit', $container) }}" class="action-btn action-edit">
                            <i class="fas fa-edit"></i>
                            <span>تعديل</span>
                        </a>
                        <a href="{{ route('containers.contents.index', $container) }}" class="action-btn action-contents">
                            <i class="fas fa-cube"></i>
                            <span>محتويات</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="modern-empty-state">
                    <div class="empty-icon-wrap">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h4>لا توجد وحدات</h4>
                    <p>قم بإضافة أول وحدة لتبدأ في إدارة التريلات والحاويات الخاصة بك</p>
                    <a href="{{ route('containers.create') }}" class="empty-add-btn">
                        <i class="fas fa-plus"></i>
                        <span>إضافة وحدة جديدة</span>
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    function toggleProjects() {
        const collapse = document.getElementById('projectsCollapse');
        const icon = document.querySelector('.toggle-chevron');
        const card = document.querySelector('.modern-projects-card');
        
        if (collapse.style.maxHeight && collapse.style.maxHeight !== '0px') {
            collapse.style.maxHeight = '0px';
            icon.style.transform = 'rotate(0deg)';
            card.classList.remove('expanded');
        } else {
            collapse.style.maxHeight = collapse.scrollHeight + 'px';
            icon.style.transform = 'rotate(180deg)';
            card.classList.add('expanded');
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const collapse = document.getElementById('projectsCollapse');
        if (collapse) {
            collapse.style.maxHeight = '0px';
        }
    });
</script>

<style>
/* ============================================= */
/* ✅ متغيرات الألوان الأساسية */
/* ============================================= */
.containers-dashboard {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
    --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    --info-gradient: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    --dark-gradient: linear-gradient(135deg, #1e293b 0%, #334155 50%, #1e1b4b 100%);
    --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    --card-shadow-hover: 0 12px 40px rgba(0, 0, 0, 0.12);
    --border-color: #e2e8f0;
    --text-primary: #0f172a;
    --text-secondary: #64748b;
    --bg-soft: #f8fafc;
    --container-color: #667eea;
    --trailer-color: #f59e0b;
}

/* ============================================= */
/* ✅ رأس الصفحة الزجاجي */
/* ============================================= */
.dashboard-glass-header {
    background: var(--dark-gradient);
    border-radius: 1.5rem;
    padding: 2rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(30, 41, 59, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.dashboard-glass-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -10%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(102, 126, 234, 0.3) 0%, transparent 70%);
    border-radius: 50%;
    animation: floatBg 8s ease-in-out infinite;
}

.dashboard-glass-header::after {
    content: '';
    position: absolute;
    bottom: -50%;
    right: -10%;
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, rgba(240, 147, 251, 0.2) 0%, transparent 70%);
    border-radius: 50%;
    animation: floatBg 10s ease-in-out infinite reverse;
}

@keyframes floatBg {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(30px, -30px); }
}

.dashboard-glass-header .row {
    position: relative;
    z-index: 2;
}

.header-content-wrapper {
    display: flex;
    align-items: center;
    gap: 1.25rem;
}

.header-icon-badge {
    width: 64px;
    height: 64px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    color: #fff;
    flex-shrink: 0;
}

.header-text h1 {
    color: #fff;
    font-size: 1.75rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0;
}

.live-indicator {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    background: rgba(16, 185, 129, 0.2);
    color: #10b981;
    padding: 0.2rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.75rem;
    font-weight: 600;
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.live-dot {
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    50% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
}

.header-text p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.95rem;
    margin: 0;
}

.header-divider {
    color: rgba(255, 255, 255, 0.3);
    margin: 0 0.5rem;
}

.header-date {
    color: rgba(255, 255, 255, 0.9);
    font-weight: 500;
}

/* أزرار الرأس */
.header-actions {
    display: flex;
    gap: 0.75rem;
    justify-content: flex-end;
    flex-wrap: wrap;
}

.glass-action-btn {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #fff;
    padding: 0.75rem 1.25rem;
    border-radius: 0.75rem;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    font-size: 0.9rem;
}

.glass-action-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.glass-action-btn.totals-btn {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.35), rgba(59, 130, 246, 0.25));
    border-color: rgba(125, 211, 252, 0.45);
}

.glass-action-btn.primary {
    background: var(--primary-gradient);
    border: none;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.glass-action-btn.primary:hover {
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
}

/* ============================================= */
/* ✅ البطاقات الإحصائية الحديثة */
/* ============================================= */
.modern-stat-card {
    background: #fff;
    border-radius: 1rem;
    padding: 1.25rem;
    position: relative;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    transition: all 0.3s;
    border: 1px solid rgba(0, 0, 0, 0.04);
    height: 100%;
}

.modern-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--card-shadow-hover);
}

.stat-bg-pattern {
    position: absolute;
    top: -20px;
    right: -20px;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    opacity: 0.08;
    transition: all 0.3s;
}

.modern-stat-card:hover .stat-bg-pattern {
    transform: scale(1.5);
    opacity: 0.12;
}

.stat-total .stat-bg-pattern { background: var(--primary-gradient); }
.stat-container .stat-bg-pattern { background: var(--container-color); }
.stat-trailer .stat-bg-pattern { background: var(--trailer-color); }
.stat-maintenance .stat-bg-pattern { background: var(--warning-gradient); }

.stat-icon-wrap {
    width: 48px;
    height: 48px;
    border-radius: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: #fff;
    margin-bottom: 1rem;
    position: relative;
    z-index: 2;
}

.stat-total .stat-icon-wrap { background: var(--primary-gradient); }
.stat-container .stat-icon-wrap { background: var(--container-color); }
.stat-trailer .stat-icon-wrap { background: var(--trailer-color); }
.stat-maintenance .stat-icon-wrap { background: var(--warning-gradient); }

.stat-body {
    position: relative;
    z-index: 2;
}

.stat-label {
    display: block;
    font-size: 0.75rem;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.stat-value {
    font-size: 1.875rem;
    font-weight: 800;
    color: var(--text-primary);
    margin: 0;
    line-height: 1;
}

.stat-footer {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin-top: 0.75rem;
    padding-top: 0.75rem;
    border-top: 1px solid var(--border-color);
    font-size: 0.7rem;
    color: var(--text-secondary);
}

.stat-footer i {
    font-size: 0.75rem;
}

.stat-total .stat-footer i { color: #667eea; }
.stat-container .stat-footer i { color: var(--container-color); }
.stat-trailer .stat-footer i { color: var(--trailer-color); }
.stat-maintenance .stat-footer i { color: #f59e0b; }

/* ============================================= */
/* ✅ بطاقة المشاريع الحديثة */
/* ============================================= */
.modern-projects-card {
    background: #fff;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.modern-projects-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.25rem 1.5rem;
    cursor: pointer;
    transition: all 0.2s;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid var(--border-color);
}

.modern-projects-header:hover {
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
}

.projects-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.projects-icon-wrap {
    width: 44px;
    height: 44px;
    background: var(--primary-gradient);
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.projects-header-left h5 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--text-primary);
}

.projects-header-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.projects-count-badge {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
    padding: 0.4rem 0.875rem;
    border-radius: 2rem;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    border: 1px solid rgba(102, 126, 234, 0.2);
}

.toggle-chevron {
    width: 32px;
    height: 32px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-secondary);
    transition: all 0.3s;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
}

.modern-projects-card.expanded .toggle-chevron {
    background: var(--primary-gradient);
    color: #fff;
}

.modern-projects-body {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease;
}

.modern-projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1rem;
    padding: 1.5rem;
}

.modern-project-item {
    background: var(--bg-soft);
    border-radius: 0.75rem;
    padding: 1rem;
    border: 1px solid var(--border-color);
    transition: all 0.3s;
    border-right: 3px solid var(--project-color);
}

.modern-project-item:hover {
    background: #fff;
    transform: translateX(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
}

.project-item-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.project-color-dot {
    width: 10px;
    height: 10px;
    background: var(--project-color);
    border-radius: 50%;
    flex-shrink: 0;
    box-shadow: 0 0 0 3px rgba(var(--project-color), 0.2);
}

.project-item-name {
    flex: 1;
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--text-primary);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.project-item-total {
    background: var(--project-color);
    color: #fff;
    padding: 0.15rem 0.6rem;
    border-radius: 1rem;
    font-size: 0.75rem;
    font-weight: 700;
    min-width: 28px;
    text-align: center;
}

.project-item-types {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.type-badge {
    font-size: 0.7rem;
    padding: 0.15rem 0.5rem;
    border-radius: 0.5rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}

.type-badge.type-container {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
}

.type-badge.type-trailer {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
}

.project-item-progress {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
}

.progress-track {
    height: 6px;
    background: var(--border-color);
    border-radius: 3px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: var(--project-color);
    border-radius: 3px;
    transition: width 0.6s ease;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    font-size: 0.7rem;
    color: var(--text-secondary);
}

.progress-percent {
    font-weight: 700;
    color: var(--project-color);
}

/* ============================================= */
/* ✅ شريط البحث الحديث */
/* ============================================= */
.modern-search-card {
    background: #fff;
    border-radius: 1rem;
    padding: 1.25rem;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.modern-search-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.search-main-field {
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon-wrap {
    position: absolute;
    right: 1.25rem;
    width: 40px;
    height: 40px;
    background: var(--primary-gradient);
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 0.95rem;
    z-index: 2;
}

.modern-search-input {
    width: 100%;
    padding: 1rem 4rem 1rem 1.25rem;
    border: 2px solid var(--border-color);
    border-radius: 1rem;
    font-size: 0.95rem;
    outline: none;
    transition: all 0.2s;
    background: var(--bg-soft);
}

.modern-search-input:focus {
    border-color: #667eea;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

.search-filters-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    align-items: center;
}

.filter-pill {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--bg-soft);
    border: 1px solid var(--border-color);
    border-radius: 2rem;
    padding: 0.5rem 1rem;
    transition: all 0.2s;
    flex: 1;
    min-width: 150px;
}

.filter-pill:hover {
    border-color: #667eea;
    background: #fff;
}

.filter-pill > i {
    color: #667eea;
    font-size: 0.85rem;
}

.filter-select-modern {
    flex: 1;
    border: none;
    background: transparent;
    outline: none;
    font-size: 0.85rem;
    color: var(--text-primary);
    cursor: pointer;
    font-weight: 500;
}

.search-submit-btn {
    background: var(--primary-gradient);
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 2rem;
    color: #fff;
    font-weight: 600;
    transition: all 0.2s;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.search-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.5);
}

.search-reset-btn {
    background: var(--bg-soft);
    border: 1px solid var(--border-color);
    padding: 0.75rem 1.25rem;
    border-radius: 2rem;
    color: var(--text-secondary);
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.search-reset-btn:hover {
    background: #e2e8f0;
    color: var(--text-primary);
}

/* ============================================= */
/* ✅ قسم الوحدات */
/* ============================================= */
.modern-containers-section {
    background: #fff;
    border-radius: 1rem;
    padding: 1.5rem;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.modern-section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-color);
}

.section-title-wrap {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.section-icon {
    width: 48px;
    height: 48px;
    background: var(--primary-gradient);
    border-radius: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.section-title-wrap h3 {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--text-primary);
}

.section-stats-wrap {
    display: flex;
    gap: 0.5rem;
}

.section-stat-chip {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
    padding: 0.5rem 1rem;
    border-radius: 2rem;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border: 1px solid rgba(102, 126, 234, 0.2);
}

.section-stat-chip span:first-of-type {
    font-size: 1.1rem;
    font-weight: 800;
}

.chip-label {
    font-weight: 500;
    opacity: 0.8;
}

/* ============================================= */
/* ✅ شبكة بطاقات الوحدات */
/* ============================================= */
.modern-containers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.25rem;
}

.modern-container-card {
    background: #fff;
    border-radius: 1.1rem;
    overflow: hidden;
    border: 1px solid var(--border-color);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    transition: all 0.3s;
    display: flex;
    flex-direction: column;
    position: relative;
}

.modern-container-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
    border-color: transparent;
}

.card-top-accent {
    height: 4px;
    background: var(--project-color);
    width: 100%;
}

/* ✅ شارة نوع الوحدة */
.card-type-badge {
    position: absolute;
    top: 1rem;
    left: 1rem;
    padding: 0.3rem 0.8rem;
    border-radius: 2rem;
    font-size: 0.7rem;
    font-weight: 700;
    color: #fff;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    letter-spacing: 0.3px;
}

.badge-container {
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.badge-trailer {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.card-image-section {
    position: relative;
    height: 180px;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    overflow: hidden;
}

.card-image-section img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s;
}

.modern-container-card:hover .card-image-section img {
    transform: scale(1.08);
}

.no-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    color: #94a3b8;
}

.no-image-placeholder i {
    font-size: 2.5rem;
    opacity: 0.5;
}

.no-image-placeholder span {
    font-size: 0.8rem;
    font-weight: 500;
}

/* شارة الحالة */
.modern-status-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    padding: 0.4rem 0.9rem;
    border-radius: 2rem;
    font-size: 0.75rem;
    font-weight: 600;
    backdrop-filter: blur(10px);
    color: #fff;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.status-active {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.95), rgba(5, 150, 105, 0.95));
}

.status-maintenance {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.95), rgba(217, 119, 6, 0.95));
}

.status-inactive {
    background: linear-gradient(135deg, rgba(100, 116, 139, 0.95), rgba(71, 85, 105, 0.95));
}

.status-dot {
    width: 8px;
    height: 8px;
    background: #fff;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

/* محتوى البطاقة */
.card-content-section {
    padding: 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.card-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
    line-height: 1.3;
}

.card-code {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.75rem;
    color: var(--text-secondary);
    background: var(--bg-soft);
    padding: 0.25rem 0.75rem;
    border-radius: 0.5rem;
    width: fit-content;
    font-family: 'Courier New', monospace;
    font-weight: 600;
}

.card-code i {
    color: #667eea;
    font-size: 0.7rem;
}

.card-specs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
}

.spec-chip {
    background: var(--bg-soft);
    padding: 0.3rem 0.7rem;
    border-radius: 0.5rem;
    font-size: 0.7rem;
    color: var(--text-secondary);
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    border: 1px solid var(--border-color);
    font-weight: 500;
}

.spec-chip i {
    color: #667eea;
    font-size: 0.65rem;
}

.spec-chip.type-chip {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
    border-color: rgba(102, 126, 234, 0.2);
}

.card-location {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--project-color);
    padding: 0.5rem 0.75rem;
    background: rgba(var(--project-color), 0.05);
    border-radius: 0.5rem;
    border-right: 3px solid var(--project-color);
}

.card-location i {
    font-size: 0.85rem;
}

.card-quick-stats {
    display: flex;
    gap: 0.75rem;
    padding-top: 0.75rem;
    border-top: 1px dashed var(--border-color);
    margin-top: auto;
}

.quick-stat {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.75rem;
    color: var(--text-secondary);
    background: var(--bg-soft);
    padding: 0.3rem 0.65rem;
    border-radius: 0.5rem;
}

.quick-stat i {
    color: #667eea;
    font-size: 0.7rem;
}

/* أزرار الإجراءات */
.card-actions-section {
    display: flex;
    border-top: 1px solid var(--border-color);
    background: var(--bg-soft);
}

.action-btn {
    flex: 1;
    text-align: center;
    padding: 0.85rem 0.5rem;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.2s;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.25rem;
    color: var(--text-secondary);
    border-left: 1px solid var(--border-color);
}

.action-btn:first-child {
    border-left: none;
}

.action-btn i {
    font-size: 0.95rem;
}

.action-view:hover {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
}

.action-edit:hover {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
}

.action-contents:hover {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
}

/* ============================================= */
/* ✅ حالة عدم وجود وحدات */
/* ============================================= */
.modern-empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 1rem;
    border: 2px dashed #cbd5e1;
}

.empty-icon-wrap {
    width: 100px;
    height: 100px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2.5rem;
    color: #94a3b8;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.modern-empty-state h4 {
    color: var(--text-primary);
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.modern-empty-state p {
    color: var(--text-secondary);
    margin-bottom: 1.5rem;
}

.empty-add-btn {
    background: var(--primary-gradient);
    color: #fff;
    padding: 0.75rem 1.75rem;
    border-radius: 2rem;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    transition: all 0.2s;
}

.empty-add-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    color: #fff;
}

/* ============================================= */
/* ✅ الشاشات الصغيرة */
/* ============================================= */
@media (max-width: 768px) {
    .dashboard-glass-header {
        padding: 1.25rem;
        border-radius: 1rem;
    }
    .header-content-wrapper {
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .header-icon-badge {
        width: 48px;
        height: 48px;
        font-size: 1.3rem;
    }
    .header-text h1 {
        font-size: 1.25rem;
    }
    .header-actions {
        width: 100%;
        justify-content: stretch;
    }
    .glass-action-btn {
        flex: 1;
        justify-content: center;
    }
    .modern-containers-grid {
        grid-template-columns: 1fr;
    }
    .search-filters-row {
        flex-direction: column;
    }
    .filter-pill {
        width: 100%;
    }
    .search-submit-btn, .search-reset-btn {
        width: 100%;
        justify-content: center;
    }
    .modern-projects-header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }
    .projects-header-right {
        width: 100%;
        justify-content: space-between;
    }
    .modern-projects-grid {
        grid-template-columns: 1fr;
    }
    .card-type-badge {
        font-size: 0.65rem;
        padding: 0.2rem 0.6rem;
        top: 0.75rem;
        left: 0.75rem;
    }
}

/* ============================================= */
/* ✅ الطباعة */
/* ============================================= */
.print-only {
    display: none;
}

@media print {
    .dashboard-glass-header,
    .modern-search-card,
    .modern-projects-card,
    .card-actions-section,
    .header-actions,
    .section-stats-wrap {
        display: none !important;
    }
    
    .print-only {
        display: block !important;
        margin-bottom: 20px;
    }
    
    .print-header-mini {
        text-align: center;
        margin-bottom: 15px;
    }
    
    .print-header-mini h4 {
        font-size: 14pt;
        margin: 0 0 5px 0;
        color: #1e293b;
    }
    
    .print-header-mini p {
        font-size: 9pt;
        color: #64748b;
        margin: 0;
    }
    
    .print-projects-mini {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        margin: 15px 0;
        width: 100%;
    }
    
    .print-project-mini-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 8px;
        text-align: center;
        break-inside: avoid;
        page-break-inside: avoid;
        width: 100%;
        box-sizing: border-box;
    }
    
    .print-project-mini-title {
        font-weight: bold;
        font-size: 9pt;
        color: #1e293b;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .print-project-mini-count {
        font-size: 14pt;
        font-weight: bold;
        color: #667eea;
        margin: 3px 0;
    }
    
    .print-project-mini-types {
        display: flex;
        justify-content: center;
        gap: 8px;
        font-size: 7pt;
        color: #64748b;
        margin: 3px 0;
    }
    
    .print-project-mini-bar {
        height: 3px;
        background: #e2e8f0;
        border-radius: 2px;
        margin: 6px 0;
        overflow: hidden;
    }
    
    .print-project-mini-fill {
        height: 100%;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 2px;
    }
    
    .print-project-mini-stats {
        display: flex;
        justify-content: space-between;
        font-size: 7pt;
        color: #64748b;
        margin-top: 4px;
    }
    
    .modern-containers-grid {
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 12px;
    }
    
    .modern-container-card {
        break-inside: avoid;
        page-break-inside: avoid;
        border: 1px solid #e2e8f0;
        box-shadow: none;
    }
    
    .card-image-section {
        height: 120px;
    }
    
    .card-type-badge {
        display: none !important;
    }
    
    @page {
        size: A4;
        margin: 0.8cm;
    }
    
    @media (max-width: 1000px) {
        .print-projects-mini {
            grid-template-columns: repeat(2, 1fr);
        }
        .modern-containers-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }
}

/* ألوان بطاقات المشاريع في الطباعة */
.print-project-mini-card:nth-child(1) .print-project-mini-fill { background: #4361ee; }
.print-project-mini-card:nth-child(2) .print-project-mini-fill { background: #e63946; }
.print-project-mini-card:nth-child(3) .print-project-mini-fill { background: #2a9d8f; }
.print-project-mini-card:nth-child(4) .print-project-mini-fill { background: #e9c46a; }
.print-project-mini-card:nth-child(5) .print-project-mini-fill { background: #f4a261; }
.print-project-mini-card:nth-child(6) .print-project-mini-fill { background: #9b5de5; }
.print-project-mini-card:nth-child(7) .print-project-mini-fill { background: #fb8b67; }
.print-project-mini-card:nth-child(8) .print-project-mini-fill { background: #06d6a0; }
.print-project-mini-card:nth-child(9) .print-project-mini-fill { background: #ef476f; }
.print-project-mini-card:nth-child(10) .print-project-mini-fill { background: #118ab2; }
.print-project-mini-card:nth-child(11) .print-project-mini-fill { background: #ffd166; }
.print-project-mini-card:nth-child(12) .print-project-mini-fill { background: #7209b7; }
.print-project-mini-card:nth-child(13) .print-project-mini-fill { background: #f72585; }
.print-project-mini-card:nth-child(14) .print-project-mini-fill { background: #4c9f70; }
.print-project-mini-card:nth-child(15) .print-project-mini-fill { background: #d62828; }

.print-project-mini-card:nth-child(1) .print-project-mini-count { color: #4361ee; }
.print-project-mini-card:nth-child(2) .print-project-mini-count { color: #e63946; }
.print-project-mini-card:nth-child(3) .print-project-mini-count { color: #2a9d8f; }
.print-project-mini-card:nth-child(4) .print-project-mini-count { color: #e9c46a; }
.print-project-mini-card:nth-child(5) .print-project-mini-count { color: #f4a261; }
.print-project-mini-card:nth-child(6) .print-project-mini-count { color: #9b5de5; }
.print-project-mini-card:nth-child(7) .print-project-mini-count { color: #fb8b67; }
.print-project-mini-card:nth-child(8) .print-project-mini-count { color: #06d6a0; }
.print-project-mini-card:nth-child(9) .print-project-mini-count { color: #ef476f; }
.print-project-mini-card:nth-child(10) .print-project-mini-count { color: #118ab2; }
.print-project-mini-card:nth-child(11) .print-project-mini-count { color: #ffd166; }
.print-project-mini-card:nth-child(12) .print-project-mini-count { color: #7209b7; }
.print-project-mini-card:nth-child(13) .print-project-mini-count { color: #f72585; }
.print-project-mini-card:nth-child(14) .print-project-mini-count { color: #4c9f70; }
.print-project-mini-card:nth-child(15) .print-project-mini-count { color: #d62828; }
</style>
@endsection