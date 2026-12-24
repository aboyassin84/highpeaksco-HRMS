@extends('layouts.app')

@section('title', 'إدارة الأجهزة')

@section('content')
<div class="container-fluid py-3">
    <!-- شريط التنقل بين الأنظمة -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="devices-switcher">
                @can('مدير الشؤون الادارية')
                    <a href="{{ route('sim-cards.index') }}" class="devices-switcher-btn">
                        <i class="fas fa-sim-card"></i> شفرات الموبايل
                    </a>
                @endcan
                <a href="{{ route('devices.index') }}" class="devices-switcher-btn is-active">
                    <i class="fas fa-laptop"></i> الأجهزة الإلكترونية
                </a>
            </div>
        </div>
    </div>

    <!-- فلترة متقدمة -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card devices-filter shadow-sm">
                <div class="card-header devices-filter-head">
                    <div>
                        <h6 class="mb-0"><i class="fas fa-sliders"></i> فلترة الأجهزة</h6>
                        <small>حدد المشروع والنوع والحالة ثم ابحث أو طبّق</small>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('devices.index') }}" id="filterForm">
                        <div class="row g-3">
                            <div class="col-lg-5">
                                <div class="filter-panel">
                                    <div class="filter-panel-head">
                                        <span><i class="fas fa-project-diagram"></i> المشاريع</span>
                                        <div class="filter-mini-actions">
                                            <button type="button" id="selectAllProjects">الكل</button>
                                            <button type="button" id="deselectAllProjects">مسح</button>
                                        </div>
                                    </div>
                                    <div class="filter-projects-container">
                                        @foreach($projects as $project)
                                        <label class="filter-check-row" for="project_{{ $project->id }}">
                                            <input class="project-checkbox"
                                                   type="checkbox"
                                                   name="project_ids[]"
                                                   value="{{ $project->id }}"
                                                   id="project_{{ $project->id }}"
                                                   {{ in_array($project->id, $projectIds) ? 'checked' : '' }}>
                                            <span class="filter-check-name">{{ $project->name }}</span>
                                            <span class="filter-count">{{ $project->devices_count }}</span>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="filter-panel">
                                    <div class="filter-panel-head">
                                        <span><i class="fas fa-laptop"></i> أنواع الأجهزة</span>
                                        <div class="filter-mini-actions">
                                            <button type="button" id="selectAllTypes">الكل</button>
                                            <button type="button" id="deselectAllTypes">مسح</button>
                                        </div>
                                    </div>
                                    @php
                                        $deviceTypes = [
                                            'laptop' => ['name' => 'لابتوب', 'icon' => 'fa-laptop'],
                                            'desktop' => ['name' => 'كمبيوتر مكتبي', 'icon' => 'fa-computer'],
                                            'all_in_one' => ['name' => 'All in One', 'icon' => 'fa-desktop'],
                                            'printer' => ['name' => 'طابعة', 'icon' => 'fa-print'],
                                            'surveying' => ['name' => 'جهاز مساحة', 'icon' => 'fa-map-marked-alt'],
                                            'other' => ['name' => 'أخرى', 'icon' => 'fa-tag'],
                                        ];
                                    @endphp
                                    <div class="filter-types-grid">
                                        @foreach($deviceTypes as $typeKey => $typeInfo)
                                        <label class="filter-type-card" for="type_{{ $typeKey }}">
                                            <input class="type-checkbox"
                                                   type="checkbox"
                                                   name="types[]"
                                                   value="{{ $typeKey }}"
                                                   id="type_{{ $typeKey }}"
                                                   {{ in_array($typeKey, $types ?? []) ? 'checked' : '' }}>
                                            <i class="fas {{ $typeInfo['icon'] }}"></i>
                                            <span>{{ $typeInfo['name'] }}</span>
                                            <b>{{ $typeStats[$typeKey]['count'] ?? 0 }}</b>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="filter-panel">
                                    <div class="filter-panel-head">
                                        <span><i class="fas fa-circle-info"></i> حالة الجهاز</span>
                                    </div>
                                    @php $currentStatus = request('status', 'all'); @endphp
                                    <div class="filter-status-grid">
                                        <label class="filter-status-chip">
                                            <input class="status-radio" type="radio" name="status" value="all" {{ $currentStatus === 'all' || $currentStatus === '' ? 'checked' : '' }}>
                                            <span>الكل</span>
                                        </label>
                                        <label class="filter-status-chip is-assigned">
                                            <input class="status-radio" type="radio" name="status" value="assigned" {{ $currentStatus === 'assigned' ? 'checked' : '' }}>
                                            <span>مستخدم</span>
                                        </label>
                                        <label class="filter-status-chip is-available">
                                            <input class="status-radio" type="radio" name="status" value="available" {{ $currentStatus === 'available' ? 'checked' : '' }}>
                                            <span>متاح</span>
                                        </label>
                                        <label class="filter-status-chip is-maintenance">
                                            <input class="status-radio" type="radio" name="status" value="maintenance" {{ $currentStatus === 'maintenance' ? 'checked' : '' }}>
                                            <span>صيانة</span>
                                        </label>
                                    </div>

                                    <label class="filter-search-label"><i class="fas fa-search"></i> بحث سريع</label>
                                    <div class="filter-search">
                                        <i class="fas fa-search"></i>
                                        <input type="text"
                                               name="search"
                                               placeholder="الاسم، الرقم التسلسلي، الماركة..."
                                               value="{{ request('search') }}">
                                    </div>
                                    <div class="filter-actions">
                                        <button type="submit" class="btn filter-apply">
                                            <i class="fas fa-filter"></i> تطبيق
                                        </button>
                                        <a href="{{ route('devices.index') }}" class="btn filter-reset">
                                            <i class="fas fa-rotate-left"></i> إعادة
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- الإحصائيات السريعة -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="card bg-primary text-white">
                                <div class="card-body py-3">
                                    <h1 class="display-6 mb-0">{{ $stats['total'] }}</h1>
                                    <p class="mb-0">إجمالي الأجهزة</p>
                                    <small>
                                        @if(!empty($projectIds))
                                            {{ count($projectIds) }} مشروع محدد
                                        @else
                                            جميع المشاريع
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="card bg-success text-white">
                                <div class="card-body py-3">
                                    <h1 class="display-6 mb-0">{{ $stats['assigned'] }}</h1>
                                    <p class="mb-0">أجهزة مستخدمة</p>
                                    <small>موظفين حالياً</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="card bg-info text-white">
                                <div class="card-body py-3">
                                    <h1 class="display-6 mb-0">{{ $stats['available'] }}</h1>
                                    <p class="mb-0">أجهزة متاحة</p>
                                    <small>جاهزة للتعيين</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body py-3">
                                    <h1 class="display-6 mb-0">{{ $stats['maintenance'] }}</h1>
                                    <p class="mb-0">تحت الصيانة</p>
                                    <small>قيد الإصلاح</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- إحصائيات تفصيلية حسب نوع الجهاز -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-chart-pie me-1"></i>
                            إحصائيات تفصيلية حسب نوع الجهاز
                        </h6>
                        <span class="badge bg-primary">
                            إجمالي {{ $stats['total'] }} جهاز
                        </span>
                    </div>
                </div>
                <div class="card-body p-3">
                    <div class="row g-2">
                        <!-- لابتوب -->
                        <div class="col-md col-6">
                            <div class="card bg-light border-{{ $typeStats['laptop']['color'] }}">
                                <div class="card-body p-2 text-center">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <i class="fas {{ $typeStats['laptop']['icon'] }} fa-2x text-{{ $typeStats['laptop']['color'] }}"></i>
                                        <span class="badge bg-{{ $typeStats['laptop']['color'] }} fs-6">{{ $typeStats['laptop']['count'] }}</span>
                                    </div>
                                    <h6 class="mt-2 mb-1">{{ $typeStats['laptop']['name'] }}</h6>
                                    <div class="d-flex justify-content-between small text-muted">
                                        <span title="مستخدم"><i class="fas fa-user-check text-success"></i> {{ $typeStats['laptop']['assigned'] }}</span>
                                        <span title="متاح"><i class="fas fa-box-open text-info"></i> {{ $typeStats['laptop']['available'] }}</span>
                                        <span title="صيانة"><i class="fas fa-tools text-warning"></i> {{ $typeStats['laptop']['maintenance'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- كمبيوتر مكتبي -->
                        <div class="col-md col-6">
                            <div class="card bg-light border-{{ $typeStats['desktop']['color'] }}">
                                <div class="card-body p-2 text-center">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <i class="fas {{ $typeStats['desktop']['icon'] }} fa-2x text-{{ $typeStats['desktop']['color'] }}"></i>
                                        <span class="badge bg-{{ $typeStats['desktop']['color'] }} fs-6">{{ $typeStats['desktop']['count'] }}</span>
                                    </div>
                                    <h6 class="mt-2 mb-1">{{ $typeStats['desktop']['name'] }}</h6>
                                    <div class="d-flex justify-content-between small text-muted">
                                        <span><i class="fas fa-user-check text-success"></i> {{ $typeStats['desktop']['assigned'] }}</span>
                                        <span><i class="fas fa-box-open text-info"></i> {{ $typeStats['desktop']['available'] }}</span>
                                        <span><i class="fas fa-tools text-warning"></i> {{ $typeStats['desktop']['maintenance'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- All in One -->
                        <div class="col-md col-6">
                            <div class="card bg-light border-{{ $typeStats['all_in_one']['color'] }}">
                                <div class="card-body p-2 text-center">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <i class="fas {{ $typeStats['all_in_one']['icon'] }} fa-2x text-{{ $typeStats['all_in_one']['color'] }}"></i>
                                        <span class="badge bg-{{ $typeStats['all_in_one']['color'] }} fs-6">{{ $typeStats['all_in_one']['count'] }}</span>
                                    </div>
                                    <h6 class="mt-2 mb-1">{{ $typeStats['all_in_one']['name'] }}</h6>
                                    <div class="d-flex justify-content-between small text-muted">
                                        <span><i class="fas fa-user-check text-success"></i> {{ $typeStats['all_in_one']['assigned'] }}</span>
                                        <span><i class="fas fa-box-open text-info"></i> {{ $typeStats['all_in_one']['available'] }}</span>
                                        <span><i class="fas fa-tools text-warning"></i> {{ $typeStats['all_in_one']['maintenance'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- طابعة -->
                        <div class="col-md col-6">
                            <div class="card bg-light border-{{ $typeStats['printer']['color'] }}">
                                <div class="card-body p-2 text-center">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <i class="fas {{ $typeStats['printer']['icon'] }} fa-2x text-{{ $typeStats['printer']['color'] }}"></i>
                                        <span class="badge bg-{{ $typeStats['printer']['color'] }} fs-6">{{ $typeStats['printer']['count'] }}</span>
                                    </div>
                                    <h6 class="mt-2 mb-1">{{ $typeStats['printer']['name'] }}</h6>
                                    <div class="d-flex justify-content-between small text-muted">
                                        <span><i class="fas fa-user-check text-success"></i> {{ $typeStats['printer']['assigned'] }}</span>
                                        <span><i class="fas fa-box-open text-info"></i> {{ $typeStats['printer']['available'] }}</span>
                                        <span><i class="fas fa-tools text-warning"></i> {{ $typeStats['printer']['maintenance'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- جهاز مساحة -->
                        <div class="col-md col-6">
                            <div class="card bg-light border-{{ $typeStats['surveying']['color'] ?? 'success' }}">
                                <div class="card-body p-2 text-center">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <i class="fas fa-map-marked-alt fa-2x text-{{ $typeStats['surveying']['color'] ?? 'success' }}"></i>
                                        <span class="badge bg-{{ $typeStats['surveying']['color'] ?? 'success' }} fs-6">{{ $typeStats['surveying']['count'] ?? 0 }}</span>
                                    </div>
                                    <h6 class="mt-2 mb-1">جهاز مساحة</h6>
                                    <div class="d-flex justify-content-between small text-muted">
                                        <span><i class="fas fa-user-check text-success"></i> {{ $typeStats['surveying']['assigned'] ?? 0 }}</span>
                                        <span><i class="fas fa-box-open text-info"></i> {{ $typeStats['surveying']['available'] ?? 0 }}</span>
                                        <span><i class="fas fa-tools text-warning"></i> {{ $typeStats['surveying']['maintenance'] ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- أجهزة أخرى -->
                        <div class="col-md col-6">
                            <div class="card bg-light border-{{ $typeStats['other']['color'] }}">
                                <div class="card-body p-2 text-center">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <i class="fas {{ $typeStats['other']['icon'] }} fa-2x text-{{ $typeStats['other']['color'] }}"></i>
                                        <span class="badge bg-{{ $typeStats['other']['color'] }} fs-6">{{ $typeStats['other']['count'] }}</span>
                                    </div>
                                    <h6 class="mt-2 mb-1">{{ $typeStats['other']['name'] }}</h6>
                                    <div class="d-flex justify-content-between small text-muted">
                                        <span><i class="fas fa-user-check text-success"></i> {{ $typeStats['other']['assigned'] }}</span>
                                        <span><i class="fas fa-box-open text-info"></i> {{ $typeStats['other']['available'] }}</span>
                                        <span><i class="fas fa-tools text-warning"></i> {{ $typeStats['other']['maintenance'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- شريط تقدم نسبة توزيع الأنواع -->
                    @if($stats['total'] > 0)
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>توزيع الأجهزة حسب النوع:</span>
                            <span>
                                @foreach($typeStats as $key => $type)
                                    @if($type['count'] > 0)
                                        {{ $type['name'] }}: {{ number_format(($type['count'] / $stats['total']) * 100, 1) }}% 
                                        @if(!$loop->last) | @endif
                                    @endif
                                @endforeach
                            </span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            @php
                                $total = $stats['total'];
                                $colors = ['primary', 'info', 'secondary', 'warning', 'success', 'dark'];
                                $index = 0;
                            @endphp
                            @foreach($typeStats as $key => $type)
                                @if($type['count'] > 0)
                                    <div class="progress-bar bg-{{ $colors[$index % count($colors)] }}" 
                                         role="progressbar" 
                                         style="width: {{ ($type['count'] / $total) * 100 }}%"
                                         aria-valuenow="{{ $type['count'] }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="{{ $total }}"
                                         title="{{ $type['name'] }}: {{ $type['count'] }} جهاز">
                                    </div>
                                    @php $index++; @endphp
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- أزرار الإجراءات -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body py-2">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <!-- أزرار التنقل -->
                        <div class="d-flex gap-2 flex-wrap mb-2 mb-md-0">
                            <a href="{{ route('devices.index', request()->query()) }}" 
                               class="btn btn-success">
                                <i class="fas fa-desktop"></i> الأجهزة الحالية
                            </a>
                            <a href="{{ route('devices.available', request()->query()) }}" 
                               class="btn btn-outline-info">
                                <i class="fas fa-box-open"></i> الأجهزة المتاحة
                            </a>
                            <a href="{{ route('devices.archive', request()->query()) }}" 
                               class="btn btn-outline-warning">
                                <i class="fas fa-archive"></i> الأرشيف
                            </a>
                        </div>
                        @canany(['إذون الأجهزة الألكترونية', 'مدير الشؤون الإدارية'])
                        <!-- أزرار الإجراءات -->
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('devices.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus-circle"></i> إضافة جهاز جديد
                            </a>
                            @endcanany
                            <button type="button" class="btn btn-outline-secondary" id="printButton">
                                <i class="fas fa-print"></i> طباعة 
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- عرض الأجهزة -->
    <div class="row mb-4">
        <div class="col-12">
            @if($devices->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-desktop fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">لا توجد أجهزة حالياً</h5>
                <p class="text-muted">قم بتغيير معايير الفلترة أو إضافة أجهزة جديدة</p>
                <a href="{{ route('devices.create') }}" class="btn btn-primary mt-2">
                    <i class="fas fa-plus-circle"></i> إضافة جهاز جديد
                </a>
            </div>
            @else
            <!-- عناصر التحكم بالعرض -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted">
                        عرض {{ $devices->count() }} من {{ $devices->total() }} جهاز
                        @if(!empty($projectIds))
                            في {{ count($projectIds) }} مشروع
                        @endif
                    </span>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary active" id="viewGrid">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="viewList">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
                <div class="text-muted">
                    <small>تم تطبيق الفلترة: 
                        @if(!empty($types))
                            <span class="filter-badge">أنواع ({{ count($types) }})</span>
                        @endif
                        @if(request('status') && request('status') !== 'all')
                            <span class="filter-badge">حالة ({{ request('status') }})</span>
                        @endif
                        @if(request('search'))
                            <span class="filter-badge">بحث ({{ request('search') }})</span>
                        @endif
                    </small>
                </div>
            </div>

            <!-- الشبكة - عرض الكروت -->
            <div id="gridView">
                <div class="row g-3" id="devicesGrid">
                    @foreach($devices as $device)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm border">
                            <!-- شريط الحالة -->
                            <div class="position-absolute top-0 start-0 end-0">
                                <div class="d-flex justify-content-between p-2">
                                    @if($device->status == 'assigned')
                                    <span class="badge bg-success">
                                        <i class="fas fa-user-check"></i> مستخدم
                                    </span>
                                    @elseif($device->status == 'available')
                                    <span class="badge bg-info">
                                        <i class="fas fa-box-open"></i> متاح
                                    </span>
                                    @elseif($device->status == 'maintenance')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-tools"></i> تحت الصيانة
                                    </span>
                                    @endif
                                    
                                    <span class="badge bg-primary">
                                        {{ $device->type_name }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- الصورة -->
                            <div class="text-center pt-4" style="height: 140px; overflow: hidden;">
                                @if($device->primaryImage)
                                <img src="{{ asset('public/storage/' . $device->primaryImage->image_path) }}" 
                                     class="img-fluid rounded" 
                                     style="max-height: 120px; object-fit: contain;"
                                     alt="{{ $device->name }}"
                                     title="{{ $device->name }}"
                                     loading="lazy" decoding="async" width="160" height="120">
                                @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center h-100">
                                    @if($device->type == 'surveying')
                                        <i class="fas fa-map-marked-alt fa-3x text-muted"></i>
                                    @else
                                        <i class="fas fa-desktop fa-3x text-muted"></i>
                                    @endif
                                </div>
                                @endif
                            </div>
                            
                            <!-- معلومات الجهاز -->
                            <div class="card-body">
                                <h6 class="card-title text-truncate" title="{{ $device->name }}">
                                    {{ $device->name }}
                                </h6>
                                
                                <div class="mb-2">
                                    <small class="text-muted d-block">
                                        <i class="fas fa-fingerprint"></i> 
                                        <strong>{{ $device->serial_number }}</strong>
                                    </small>
                                    <small class="text-muted d-block">
                                        <i class="fas fa-tag"></i> {{ $device->brand }} {{ $device->model ?: '' }}
                                    </small>
                                    @if($device->holder_name)
                                    <small class="text-muted d-block">
                                        <i class="fas fa-user"></i>
                                        <strong>{{ $device->holder_name }}</strong>
                                        @if($device->currentAssignment && $device->currentAssignment->is_external)
                                            <span class="badge bg-dark">خارج الشركة</span>
                                        @endif
                                    </small>
                                    @endif
                                    <small class="text-muted d-block">
                                        <i class="fas fa-project-diagram"></i> 
                                        {{ $device->project->name }}
                                    </small>
                                </div>
                            </div>
                            
                            <!-- الأزرار -->
                            <div class="card-footer bg-transparent border-top pt-2">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('devices.show', $device->id) }}" 
                                       class="btn btn-sm btn-outline-info" title="عرض التفاصيل">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('حذف')
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="confirmDelete({{ $device->id }})"
                                            title="حذف الجهاز">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- العرض كقائمة (مخفي افتراضيًا) -->
            <div id="listView" style="display: none;">
                <div class="card shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>الصورة</th>
                                    <th>الجهاز</th>
                                    <th>المشروع</th>
                                    <th>الموظف</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($devices as $device)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td width="60">
                                        @if($device->primaryImage)
                                        <img src="{{ asset('public/storage/' . $device->primaryImage->image_path) }}" 
                                             class="img-thumbnail rounded-circle" 
                                             style="width: 50px; height: 50px; object-fit: cover;"
                                             alt="{{ $device->name }}"
                                             loading="lazy" decoding="async" width="50" height="50">
                                        @else
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px;">
                                            @if($device->type == 'surveying')
                                                <i class="fas fa-map-marked-alt text-muted"></i>
                                            @else
                                                <i class="fas fa-desktop text-muted"></i>
                                            @endif
                                        </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $device->name }}</strong><br>
                                        <small class="text-muted">
                                            <i class="fas fa-fingerprint"></i> {{ $device->serial_number }}<br>
                                            <i class="fas fa-tag"></i> {{ $device->brand }} {{ $device->model ?: '' }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $device->project->name }}</span>
                                    </td>
                                    <td>
                                        @if($device->holder_name)
                                        <div class="d-flex align-items-center">
                                            @if($device->currentEmployee && $device->currentEmployee->photo)
                                            <img src="{{ asset('public/storage/' . $device->currentEmployee->photo) }}" 
                                                 class="rounded-circle me-2" 
                                                 style="width: 40px; height: 30px; object-fit: cover;"
                                                 loading="lazy" decoding="async" width="40" height="30">
                                            @else
                                            <div class="{{ $device->currentAssignment && $device->currentAssignment->is_external ? 'bg-dark' : 'bg-primary' }} text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                 style="width: 30px; height: 30px;">
                                                {{ mb_substr($device->holder_name, 0, 1) }}
                                            </div>
                                            @endif
                                            <div>
                                                <strong>{{ $device->holder_name }}</strong>
                                                @if($device->currentAssignment && $device->currentAssignment->is_external)
                                                    <span class="badge bg-dark">خارج الشركة</span>
                                                @endif
                                                <br>
                                                <small class="text-muted">
                                                    {{ $device->assignment_date ? $device->assignment_date->format('Y-m-d') : '--' }}
                                                </small>
                                            </div>
                                        </div>
                                        @else
                                        <span class="text-muted">--</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($device->status == 'assigned')
                                        <span class="badge bg-success">
                                            <i class="fas fa-user-check"></i> مستخدم
                                        </span>
                                        @elseif($device->status == 'available')
                                        <span class="badge bg-info">
                                            <i class="fas fa-box-open"></i> متاح
                                        </span>
                                        @elseif($device->status == 'maintenance')
                                        <span class="badge bg-warning">
                                            <i class="fas fa-tools"></i> تحت الصيانة
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('devices.show', $device->id) }}" 
                                               class="btn btn-info" title="عرض التفاصيل">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($devices->hasPages())
            <div class="d-flex justify-content-center mt-4 no-print">
                {{ $devices->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
            @endif
            @endif
        </div>
    </div>
</div>

<!-- نموذج حذف مخفي -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<style>
.devices-switcher { display: flex; gap: 8px; flex-wrap: wrap; }
.devices-switcher-btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 8px 14px; border-radius: 999px; text-decoration: none;
    border: 1px solid #d7e2ee; background: #fff; color: #334155; font-weight: 700;
}
.devices-switcher-btn.is-active {
    background: #0a2f52; color: #fff; border-color: #0a2f52;
}
.devices-filter { border: 0; border-radius: 18px; overflow: hidden; }
.devices-filter-head {
    display: flex; justify-content: space-between; align-items: center;
    padding: 14px 20px;
    background: linear-gradient(135deg, #0a2f52 0%, #163a72 55%, #1d4e89 100%);
    color: #fff;
    border: 0;
}
.devices-filter-head h6 { font-weight: 800; color: #fff; }
.devices-filter-head small { color: rgba(255,255,255,.75); }
.devices-filter .card-body { padding: 16px 20px 20px; }
.filter-panel {
    background: #f7f9fc; border: 1px solid #e6edf5; border-radius: 14px; padding: 12px;
    height: 100%;
}
.filter-panel-head {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 10px; color: #0a2f52; font-weight: 800; font-size: 14px;
}
.filter-mini-actions { display: flex; gap: 6px; }
.filter-mini-actions button {
    border: 0; background: #fff; color: #334155; border-radius: 999px;
    padding: 2px 10px; font-size: 12px; font-weight: 700;
}
.filter-projects-container {
    max-height: 240px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding: 2px;
}
.filter-check-row {
    display: flex; align-items: center; gap: 8px;
    background: #fff; border: 1px solid #e6edf5; border-radius: 10px;
    padding: 8px 10px; margin: 0; cursor: pointer;
}
.filter-check-row input { margin: 0; accent-color: #0a2f52; }
.filter-check-name { flex: 1; min-width: 0; color: #1e293b; font-size: 15.5px; font-weight: 700; line-height: 1.4; }
.filter-count {
    background: #eef3f8; color: #0a2f52; border-radius: 999px;
    min-width: 28px; text-align: center; font-size: 12px; font-weight: 800; padding: 1px 7px;
}
.filter-check-row:has(input:checked) {
    border-color: #d4a856; background: #fff9ea;
}
.filter-types-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 8px;
}
.filter-type-card {
    display: flex; flex-direction: column; gap: 4px;
    background: #fff; border: 1px solid #e6edf5; border-radius: 12px;
    padding: 10px; margin: 0; cursor: pointer; position: relative;
}
.filter-type-card input { position: absolute; opacity: 0; pointer-events: none; }
.filter-type-card i { color: #d4a856; }
.filter-type-card span { color: #334155; font-size: 13px; font-weight: 700; }
.filter-type-card b { color: #0a2f52; font-size: 16px; }
.filter-type-card:has(input:checked) {
    border-color: #d4a856; background: #fff9ea; box-shadow: 0 0 0 3px rgba(212,168,86,.15);
}
.filter-status-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 12px; }
.filter-status-chip {
    display: flex; align-items: center; justify-content: center;
    background: #fff; border: 1px solid #e6edf5; border-radius: 10px;
    padding: 8px 6px; margin: 0; cursor: pointer; font-weight: 700; font-size: 13px;
}
.filter-status-chip input { position: absolute; opacity: 0; pointer-events: none; }
.filter-status-chip:has(input:checked) { border-color: #0a2f52; background: #0a2f52; color: #fff; }
.filter-status-chip.is-assigned:has(input:checked) { background: #157347; border-color: #157347; }
.filter-status-chip.is-available:has(input:checked) { background: #0ea5e9; border-color: #0ea5e9; }
.filter-status-chip.is-maintenance:has(input:checked) { background: #d97706; border-color: #d97706; }
.filter-search-label { display: block; font-weight: 800; color: #0a2f52; font-size: 13px; margin-bottom: 6px; }
.filter-search {
    display: flex; align-items: center; gap: 8px;
    background: #fff; border: 1px solid #d7e2ee; border-radius: 12px; padding: 0 12px; margin-bottom: 10px;
}
.filter-search i { color: #94a3b8; }
.filter-search input { border: 0; outline: 0; width: 100%; height: 42px; background: transparent; }
.filter-actions { display: flex; gap: 8px; }
.filter-apply, .filter-reset { flex: 1; border-radius: 10px; font-weight: 800; }
.filter-apply { background: #0a2f52; color: #fff; }
.filter-apply:hover { background: #163a72; color: #fff; }
.filter-reset { background: #fff; border: 1px solid #d7e2ee; color: #334155; }
@media (max-width: 991px) {
    .filter-types-grid { grid-template-columns: 1fr 1fr; }
}
@media print {
    .container-fluid .row:first-child,
    .row:nth-child(2),
    .row:nth-child(4),
    .d-flex.justify-content-between,
    .card-footer,
    .modal,
    .btn,
    #viewGrid, #viewList,
    #listView,
    .no-print {
        display: none !important;
    }
    
    .container-fluid {
        padding: 0 !important;
    }
    
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
        margin-bottom: 10px !important;
        page-break-inside: avoid !important;
    }
    
    .col-xl-3 {
        width: 25% !important;
        float: left !important;
        padding: 5px !important;
    }
    
    img {
        max-height: 90px !important;
        max-width: 100% !important;
    }
    
    h1, h2, h3, h4, h5, h6 {
        color: #000 !important;
    }
    
    .badge {
        border: 1px solid #000 !important;
        color: #000 !important;
        background: transparent !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
.filter-badge {
    display: inline-block;
    background: #e2e8f0;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    color: #475569;
    margin-left: 5px;
}

.filter-types-container {
    max-height: 200px;
    overflow-y: auto;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    padding: 10px;
    background: #f8f9fa;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // ==========================================
    // 1. التحكم في عرض الشبكة/القائمة
    // ==========================================
    const savedView = localStorage.getItem('devicesView') || 'grid';
    if (savedView === 'list') {
        showListView();
    } else {
        showGridView();
    }
    
    $('#viewGrid').on('click', showGridView);
    $('#viewList').on('click', showListView);
    
    function showGridView() {
        $('#gridView').show();
        $('#listView').hide();
        $('#viewGrid').addClass('active').removeClass('btn-outline-secondary');
        $('#viewList').removeClass('active').addClass('btn-outline-secondary');
        localStorage.setItem('devicesView', 'grid');
    }
    
    function showListView() {
        $('#gridView').hide();
        $('#listView').show();
        $('#viewList').addClass('active').removeClass('btn-outline-secondary');
        $('#viewGrid').removeClass('active').addClass('btn-outline-secondary');
        localStorage.setItem('devicesView', 'list');
    }
    
    // ==========================================
    // 2. التحكم في فلاتر المشاريع
    // ==========================================
    $('#selectAllProjects').on('click', function() {
        $('.project-checkbox').prop('checked', true);
    });
    
    $('#deselectAllProjects').on('click', function() {
        $('.project-checkbox').prop('checked', false);
    });
    
    // ==========================================
    // 3. التحكم في فلاتر الأنواع
    // ==========================================
    $('#selectAllTypes').on('click', function() {
        $('.type-checkbox').prop('checked', true);
        $('#filterForm').submit();
    });
    
    $('#deselectAllTypes').on('click', function() {
        $('.type-checkbox').prop('checked', false);
        $('#filterForm').submit();
    });
    
    // ==========================================
    // 4. تطبيق الفلترة تلقائياً عند التغيير
    // ==========================================
    $('.type-checkbox, .status-radio').on('change', function() {
        $('#filterForm').submit();
    });
    
    // البحث عند الضغط على Enter
    $('input[name="search"]').on('keypress', function(e) {
        if (e.which === 13) {
            $('#filterForm').submit();
        }
    });
    
    // ==========================================
    // 5. زر الطباعة
    // ==========================================
    $('#printButton').on('click', generatePrintView);
});

// ==========================================
// 6. دالة حذف الجهاز
// ==========================================
function confirmDelete(deviceId) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: "سيتم حذف الجهاز وجميع صوره وسجلات التعيين المرتبطة به!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، احذف!',
        cancelButtonText: 'إلغاء',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const url = '{{ route("devices.destroy", ":id") }}'.replace(':id', deviceId);
            
            Swal.fire({
                title: 'جاري الحذف...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    _method: 'DELETE'
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم الحذف',
                        text: response.success || 'تم حذف الجهاز بنجاح',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            location.reload();
                        }
                    });
                },
                error: function(xhr) {
                    Swal.close();
                    let errorMessage = 'حدث خطأ أثناء حذف الجهاز';
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMessage = xhr.responseJSON.error;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: errorMessage
                    });
                }
            });
        }
    });
}

// ==========================================
// 7. دالة الطباعة (مع التصحيح)
// ==========================================
function generatePrintView() {
    const printDataUrl = @json(route('devices.print-data'));
    const query = $('#filterForm').serialize();

    Swal.fire({
        title: 'جاري تحضير الطباعة...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    $.getJSON(printDataUrl, query)
        .done(function (data) {
            Swal.close();
            generatePrintWindow(data.devices || []);
        })
        .fail(function () {
            Swal.fire({
                icon: 'error',
                title: 'تعذر تحضير الطباعة',
                text: 'حاول مرة أخرى.'
            });
        });
}

// ==========================================
// دالة إنشاء نافذة الطباعة (نسخة متوافقة مع الطابعة)
// ==========================================
function generatePrintWindow(devices) {
    const selectedProjects = [];
    $('.project-checkbox:checked').each(function() {
        const label = $(this).closest('.form-check').find('.form-check-label').text().trim();
        selectedProjects.push(label.split(' ')[0]);
    });
    
    const today = new Date();
    const dateString = today.toLocaleDateString('ar-EG', { 
        year: 'numeric', 
        month: '2-digit', 
        day: '2-digit' 
    });
    const timeString = today.toLocaleTimeString('ar-EG', { 
        hour: '2-digit', 
        minute: '2-digit',
        hour12: false 
    });
    
    const printWindow = window.open('', '_blank');
    
    // حساب الإحصائيات
    const stats = {
        total: devices.length,
        assigned: devices.filter(d => d.status === 'assigned').length,
        available: devices.filter(d => d.status === 'available').length,
        maintenance: devices.filter(d => d.status === 'maintenance').length
    };
    
    // حساب إحصائيات المشاريع
    const projectStats = {};
    devices.forEach(function(device) {
        if (!projectStats[device.project_id]) {
            projectStats[device.project_id] = {
                id: device.project_id,
                name: device.project,
                total: 0,
                assigned: 0,
                available: 0,
                maintenance: 0
            };
        }
        projectStats[device.project_id].total++;
        if (device.status === 'assigned') projectStats[device.project_id].assigned++;
        else if (device.status === 'available') projectStats[device.project_id].available++;
        else if (device.status === 'maintenance') projectStats[device.project_id].maintenance++;
    });
    const projectArray = Object.values(projectStats);
    
    // حساب إحصائيات الأنواع
    const typeStatsFiltered = {};
    devices.forEach(function(device) {
        if (!typeStatsFiltered[device.type]) {
            typeStatsFiltered[device.type] = {
                name: device.type_name,
                total: 0,
                assigned: 0,
                available: 0,
                maintenance: 0
            };
        }
        typeStatsFiltered[device.type].total++;
        if (device.status === 'assigned') typeStatsFiltered[device.type].assigned++;
        else if (device.status === 'available') typeStatsFiltered[device.type].available++;
        else if (device.status === 'maintenance') typeStatsFiltered[device.type].maintenance++;
    });
    const typeArray = Object.values(typeStatsFiltered);
    
    // بناء HTML للأجهزة
    let devicesHTML = '';
    devices.forEach(function(device) {
        let statusClass = '', statusText = '';
        switch(device.status) {
            case 'assigned': statusClass = 'assigned'; statusText = '✅ مستخدم'; break;
            case 'available': statusClass = 'available'; statusText = '📦 متاح'; break;
            case 'maintenance': statusClass = 'maintenance'; statusText = '🔧 تحت الصيانة'; break;
        }
        
        const imageUrl = device.has_image && device.image_path ? 
            '{{ asset("public/storage") }}/' + device.image_path : '';
        
        let typeIcon = '💻';
        if (device.type === 'surveying') typeIcon = '🗺️';
        else if (device.type === 'printer') typeIcon = '🖨️';
        else if (device.type === 'desktop' || device.type === 'all_in_one') typeIcon = '🖥️';
        
        devicesHTML += `
            <div class="device-col">
                <div class="device-card">
                    <div class="image-wrapper">
                        ${device.has_image && device.image_path ? 
                            `<img src="${imageUrl}" class="device-image" alt="${device.name}" onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\\'no-image\\'>${typeIcon}</span>'">` : 
                            `<span class="no-image">${typeIcon}</span>`
                        }
                    </div>
                    <div class="card-body">
                        <div class="device-name">${device.name}</div>
                        <div class="info-grid">
                            <div class="info-row">
                                <span class="label">الرقم:</span>
                                <span class="value">${device.serial_number}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">النوع:</span>
                                <span class="value">${device.type_name}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">الماركة:</span>
                                <span class="value">${device.brand}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">الموديل:</span>
                                <span class="value">${device.model || '--'}</span>
                            </div>
                        </div>
                        ${device.current_employee ? `
                            <div class="employee-row">
                                <span class="label">الموظف:</span>
                                <span class="value">👤 ${device.current_employee}</span>
                            </div>
                        ` : ''}
                        <div class="status-bar ${statusClass}">${statusText}</div>
                    </div>
                </div>
            </div>
        `;
    });
    
    // ==========================================
    // بناء HTML للطباعة
    // ==========================================
    let htmlContent = `
    <!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>تقرير الأجهزة الإلكترونية - ${dateString}</title>
        <style>
            /* ===== إعدادات الصفحة ===== */
            @page {
                size: A4;
                margin: 6mm 8mm;
            }
            
            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }
            
            body {
                font-family: 'Arial', 'Tahoma', sans-serif;
                direction: rtl;
                background: #ffffff;
                color: #1a202c;
                font-size: 10pt;
                line-height: 1.5;
                padding: 0;
                margin: 0;
            }
            
            /* ===== منع انكسار البطاقات ===== */
            .device-card,
            .project-card,
            .type-card,
            .section-block,
            .stat-card {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            
            /* ===== رأس التقرير ===== */
            .report-header {
                text-align: center;
                padding: 8px 0 8px;
                margin-bottom: 10px;
                border-bottom: 3px solid #1a365d;
            }
            
            .report-header .logo-area {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 12px;
            }
            
            .report-header .logo-icon {
                font-size: 28pt;
                background: #1a365d;
                color: white;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .report-header h1 {
                color: #1a365d;
                font-size: 18pt;
                font-weight: 800;
                margin: 0;
            }
            
            .report-header .subtitle {
                color: #4a5568;
                font-size: 9pt;
                font-weight: 400;
            }
            
            .report-header .company-name {
                color: #2b6cb0;
                font-weight: 600;
                font-size: 9pt;
            }
            
            /* ===== معلومات التقرير ===== */
            .report-meta {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                align-items: center;
                background: #f7fafc;
                padding: 6px 14px;
                border-radius: 8px;
                margin-bottom: 10px;
                border-right: 4px solid #4299e1;
                gap: 4px 10px;
            }
            
            .report-meta .meta-item {
                display: flex;
                align-items: center;
                gap: 4px;
                font-size: 8.5pt;
            }
            
            .report-meta .meta-item .meta-icon {
                font-size: 12pt;
            }
            
            .report-meta .meta-item .meta-label {
                color: #4a5568;
                font-weight: 500;
            }
            
            .report-meta .meta-item .meta-value {
                font-weight: 700;
                color: #2d3748;
                background: white;
                padding: 1px 12px;
                border-radius: 16px;
                font-size: 8pt;
            }
            
            /* ===== الإحصائيات الرئيسية ===== */
            .stats-grid {
                display: table;
                width: 100%;
                border-collapse: separate;
                border-spacing: 10px;
                margin-bottom: 14px;
            }
            
            .stats-grid .stat-cell {
                display: table-cell;
                width: 25%;
                vertical-align: top;
            }
            
            .stat-card {
                border-radius: 10px;
                padding: 12px 10px;
                text-align: center;
                color: #ffffff;
                break-inside: avoid;
                page-break-inside: avoid;
                border: 1px solid rgba(0,0,0,0.05);
                height: 100%;
            }
            
            .stat-card .stat-icon {
                font-size: 20pt;
                display: block;
                margin-bottom: 2px;
            }
            
            .stat-card .stat-number {
                font-size: 26pt;
                font-weight: 900;
                line-height: 1.2;
                margin: 2px 0;
            }
            
            .stat-card .stat-label {
                font-size: 9.5pt;
                font-weight: 600;
                opacity: 0.95;
            }
            
            .stat-card .stat-percent {
                font-size: 8pt;
                opacity: 0.7;
                font-weight: 500;
            }
            
            .stat-total { background: #3182ce; }
            .stat-assigned { background: #38a169; }
            .stat-available { background: #319795; }
            .stat-maintenance { background: #dd6b20; }
            
            /* ===== المشاريع - عرض 3 في الصف ===== */
            .projects-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
                width: 80%;
            }
            
            .projects-grid .project-cell {
                display: block;
                width: 100%;
            }
            
            .project-card {
                border-radius: 12px;
                padding: 8px 16px;
                break-inside: avoid;
                page-break-inside: avoid;
                color: #ffffff;
                border: 1px solid rgba(0,0,0,0.05);
                height: 100%;
                position: relative;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                min-height: 90px;
            }
            
            .project-card::before {
                content: '';
                position: absolute;
                top: -30%;
                left: -20%;
                width: 100px;
                height: 100px;
                background: rgba(255, 255, 255, 0.08);
                border-radius: 50%;
            }
            
            .project-card::after {
                content: '';
                position: absolute;
                bottom: -20%;
                right: -10%;
                width: 70px;
                height: 70px;
                background: rgba(255, 255, 255, 0.05);
                border-radius: 50%;
            }
            
            .project-card:nth-child(6n+1) { 
                background: linear-gradient(135deg, #667eea, #764ba2);
            }
            .project-card:nth-child(6n+2) { 
                background: linear-gradient(135deg, #f093fb, #f5576c);
            }
            .project-card:nth-child(6n+3) { 
                background: linear-gradient(135deg, #4facfe, #00f2fe);
            }
            .project-card:nth-child(6n+4) { 
                background: linear-gradient(135deg, #43e97b, #38f9d7);
                color: #1a202c;
            }
            .project-card:nth-child(6n+5) { 
                background: linear-gradient(135deg, #fa709a, #fee140);
                color: #1a202c;
            }
            .project-card:nth-child(6n+6) { 
                background: linear-gradient(135deg, #a18cd1, #fbc2eb);
                color: #1a202c;
            }
            
            .project-card .project-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 6px;
                position: relative;
                z-index: 1;
            }
            
            .project-card .project-icon {
                font-size: 16pt;
                margin-left: 8px;
            }
            
            .project-card .project-name {
                font-weight: 700;
                font-size: 10pt;
                display: flex;
                align-items: center;
                flex: 1;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            
            .project-card .project-total-wrapper {
                display: flex;
                align-items: center;
                gap: 4px;
                background: rgba(255, 255, 255, 0.15);
                padding: 2px 12px;
                border-radius: 20px;
                white-space: nowrap;
            }
            
            .project-card .project-total-badge {
                font-size: 7.5pt;
                opacity: 0.7;
                font-weight: 400;
            }
            
            .project-card .project-total {
                font-size: 11pt;
                font-weight: 700;
            }
            
            .project-card .project-stats {
                display: flex;
                justify-content: space-around;
                margin-top: 6px;
                padding-top: 6px;
                border-top: 1px solid rgba(255, 255, 255, 0.2);
                font-size: 8pt;
                position: relative;
                z-index: 1;
            }
            
            .project-card .project-stats .stat-item {
                text-align: center;
                flex: 1;
            }
            
            .project-card .project-stats .stat-item .stat-icon {
                font-size: 11pt;
                display: block;
            }
            
            .project-card .project-stats .num {
                font-weight: 700;
                font-size: 11pt;
                display: block;
                margin-top: 1px;
            }
            
            .project-card .project-stats .stat-label {
                font-size: 6.5pt;
                opacity: 0.7;
                font-weight: 400;
            }
            
            .project-card:nth-child(6n+4) .project-stats,
            .project-card:nth-child(6n+5) .project-stats,
            .project-card:nth-child(6n+6) .project-stats {
                border-top-color: rgba(0, 0, 0, 0.1);
            }
            
            .project-card:nth-child(6n+4) .project-total-wrapper,
            .project-card:nth-child(6n+5) .project-total-wrapper,
            .project-card:nth-child(6n+6) .project-total-wrapper {
                background: rgba(0, 0, 0, 0.08);
                color: #1a202c;
            }
            
            /* ===== الأنواع ===== */
            .type-grid {
                display: table;
                width: 100%;
                border-collapse: separate;
                border-spacing: 6px;
            }
            
            .type-grid .type-cell {
                display: table-cell;
                width: 16.66%;
                vertical-align: top;
            }
            
            .type-card {
                background: #ffffff;
                border-radius: 10px;
                padding: 8px 10px;
                text-align: center;
                border: 1px solid #e2e8f0;
                break-inside: avoid;
                page-break-inside: avoid;
                height: 100%;
            }
            
            .type-card .type-icon {
                font-size: 18pt;
                display: block;
            }
            
            .type-card .type-name {
                font-weight: 700;
                font-size: 8.5pt;
                color: #1a202c;
            }
            
            .type-card .type-count {
                font-size: 15pt;
                font-weight: 800;
                color: #2b6cb0;
            }
            
            .type-card .type-percent {
                font-size: 7pt;
                color: #718096;
            }
            
            .type-card .type-status {
                display: flex;
                justify-content: space-around;
                margin-top: 3px;
                padding-top: 3px;
                border-top: 1px solid #edf2f7;
                font-size: 7pt;
            }
            
            .type-card .type-status .assigned { color: #38a169; }
            .type-card .type-status .available { color: #319795; }
            .type-card .type-status .maintenance { color: #dd6b20; }
            
            /* ===== قائمة الأجهزة ===== */
            .devices-section {
                margin-top: 10px;
                break-inside: avoid;
                page-break-inside: avoid;
            }
            
            .devices-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 10px;
                flex-wrap: wrap;
                gap: 4px;
                page-break-after: avoid;
                break-after: avoid;
            }
            
            .devices-header h2 {
                font-size: 12pt;
                color: #1a365d;
                margin: 0;
                border-bottom: 3px solid #4299e1;
                padding-bottom: 2px;
            }
            
            .devices-header .count-badge {
                background: #edf2f7;
                padding: 2px 14px;
                border-radius: 20px;
                font-size: 9pt;
                font-weight: 600;
                color: #4a5568;
            }
            
            .devices-grid {
                width: 100%;
                overflow: hidden;
            }
            
            .device-col {
                width: 33.33%;
                float: right;
                padding: 6px;
                break-inside: avoid;
                page-break-inside: avoid;
            }
            
            .device-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                overflow: hidden;
                break-inside: avoid;
                page-break-inside: avoid;
                display: block;
                height: 100%;
            }
            
            .device-card .image-wrapper {
                height: 170px;
                background: #f7fafc;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 8px;
                border-bottom: 2px solid #edf2f7;
                overflow: hidden;
            }
            
            .device-card .image-wrapper .device-image {
                max-height: 150px;
                max-width: 95%;
                object-fit: contain;
                display: block;
            }
            
            .device-card .image-wrapper .no-image {
                font-size: 40pt;
                color: #a0aec0;
                opacity: 0.5;
            }
            
            .device-card .card-body {
                padding: 8px 10px 8px;
                display: block;
            }
            
            .device-card .device-name {
                font-size: 9.5pt;
                font-weight: 700;
                color: #1a202c;
                text-align: center;
                margin-bottom: 4px;
                padding-bottom: 4px;
                border-bottom: 2px solid #f7fafc;
            }
            
            .device-card .info-grid {
                display: table;
                width: 100%;
            }
            
            .device-card .info-row {
                font-size: 7.5pt;
                display: table-row;
            }
            
            .device-card .info-row .label {
                color: #718096;
                font-weight: 600;
                font-size: 6.5pt;
                display: table-cell;
                padding: 1px 0;
                width: 30%;
            }
            
            .device-card .info-row .value {
                color: #2d3748;
                font-size: 7pt;
                display: table-cell;
                padding: 1px 4px;
                word-break: break-word;
            }
            
            .device-card .employee-row {
                font-size: 7.5pt;
                display: flex;
                align-items: baseline;
                margin-top: 3px;
                padding-top: 3px;
                border-top: 1px dashed #edf2f7;
            }
            
            .device-card .employee-row .label {
                color: #718096;
                font-weight: 600;
                font-size: 6.5pt;
                min-width: 32px;
                flex-shrink: 0;
            }
            
            .device-card .employee-row .value {
                color: #2d3748;
                font-weight: 600;
                font-size: 7.5pt;
            }
            
            .device-card .status-bar {
                margin-top: 5px;
                padding: 3px 8px;
                border-radius: 6px;
                font-size: 7.5pt;
                font-weight: 700;
                text-align: center;
                color: #ffffff;
            }
            
            .device-card .status-bar.assigned { background: #38a169; }
            .device-card .status-bar.available { background: #319795; }
            .device-card .status-bar.maintenance { background: #dd6b20; }
            
            .report-footer {
                text-align: center;
                margin-top: 14px;
                padding-top: 10px;
                border-top: 2px solid #e2e8f0;
                font-size: 7.5pt;
                color: #718096;
                clear: both;
            }
            
            .report-footer .footer-stats {
                display: flex;
                justify-content: center;
                gap: 12px;
                flex-wrap: wrap;
                margin-bottom: 2px;
            }
            
            .report-footer .footer-stats span {
                background: #f7fafc;
                padding: 1px 14px;
                border-radius: 12px;
                font-weight: 500;
                font-size: 7.5pt;
            }
            
            /* ===== توافق الطباعة ===== */
            @media print {
                body { margin: 0; padding: 0; }
                
                .device-card,
                .project-card,
                .type-card,
                .section-block,
                .stat-card,
                .device-col {
                    break-inside: avoid;
                    page-break-inside: avoid;
                }
                
                .device-col {
                    width: 33.33% !important;
                    float: right !important;
                }
                
                .device-card .image-wrapper {
                    height: 160px;
                }
                .device-card .image-wrapper .device-image {
                    max-height: 140px;
                }
                
                .stats-grid .stat-cell {
                    display: table-cell !important;
                    width: 25% !important;
                }
                
                /* تثبيت عرض المشاريع 3 في الصف */
                .projects-grid {
                    display: grid !important;
                    grid-template-columns: repeat(3, 1fr) !important;
                    gap: 10px !important;
                    width: 100% !important;
                }
                
                .projects-grid .project-cell {
                    display: block !important;
                    width: 100% !important;
                }
                
                .type-grid .type-cell {
                    display: table-cell !important;
                    width: 16.66% !important;
                }
                
                .stat-card,
                .project-card,
                .device-card .status-bar {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                    color-adjust: exact !important;
                }
            }
            
            @media (max-width: 992px) {
                .device-col { width: 50%; }
                .type-grid .type-cell { width: 33.33%; }
            }
            
            @media (max-width: 768px) {
                .device-col { width: 100%; float: none; }
                .stats-grid .stat-cell { display: block; width: 100%; }
                .projects-grid { 
                    grid-template-columns: repeat(2, 1fr) !important; 
                }
                .projects-grid .project-cell { display: block; width: 100%; }
                .type-grid .type-cell { display: block; width: 100%; }
                .report-meta { flex-direction: column; align-items: stretch; text-align: center; }
                .device-card .image-wrapper { height: 140px; }
            }
        </style>
    </head>
    <body>
        <!-- ===== رأس التقرير ===== -->
        <div class="report-header">
            <div class="logo-area">
                <div class="logo-icon">💻</div>
                <div>
                    <h1>تقرير الأجهزة الإلكترونية</h1>
                    <div class="company-name">{{ config('app.company_name', 'High Peaks Co') }}</div>
                </div>
            </div>
            <div class="subtitle">نظام إدارة الأجهزة - تقرير شامل</div>
        </div>
        
        <!-- ===== معلومات التقرير ===== -->
        <div class="report-meta">
            <div class="meta-item">
                <span class="meta-icon">📅</span>
                <span class="meta-label">التاريخ:</span>
                <span class="meta-value">${dateString} - ${timeString}</span>
            </div>
            <div class="meta-item">
                <span class="meta-icon">👤</span>
                <span class="meta-label">بواسطة:</span>
                <span class="meta-value">{{ Auth::user()->name ?? 'النظام' }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-icon">🎯</span>
                <span class="meta-label">المشاريع:</span>
                <span class="meta-value">${selectedProjects.length > 0 ? selectedProjects.join('، ') : 'جميع المشاريع'}</span>
            </div>
            <div class="meta-item">
                <span class="meta-icon">📱</span>
                <span class="meta-label">إجمالي الأجهزة:</span>
                <span class="meta-value">${devices.length}</span>
            </div>
        </div>
        
        <!-- ===== الإحصائيات الرئيسية ===== -->
        <div class="stats-grid">
            <div class="stat-cell">
                <div class="stat-card stat-total">
                    <span class="stat-icon">📱</span>
                    <div class="stat-number">${stats.total}</div>
                    <div class="stat-label">إجمالي الأجهزة</div>
                    <div class="stat-percent">${stats.total > 0 ? '100%' : '0%'}</div>
                </div>
            </div>
            <div class="stat-cell">
                <div class="stat-card stat-assigned">
                    <span class="stat-icon">👤</span>
                    <div class="stat-number">${stats.assigned}</div>
                    <div class="stat-label">أجهزة مستخدمة</div>
                    <div class="stat-percent">${stats.total > 0 ? Math.round((stats.assigned / stats.total) * 100) : 0}%</div>
                </div>
            </div>
            <div class="stat-cell">
                <div class="stat-card stat-available">
                    <span class="stat-icon">📦</span>
                    <div class="stat-number">${stats.available}</div>
                    <div class="stat-label">أجهزة متاحة</div>
                    <div class="stat-percent">${stats.total > 0 ? Math.round((stats.available / stats.total) * 100) : 0}%</div>
                </div>
            </div>
            <div class="stat-cell">
                <div class="stat-card stat-maintenance">
                    <span class="stat-icon">🔧</span>
                    <div class="stat-number">${stats.maintenance}</div>
                    <div class="stat-label">تحت الصيانة</div>
                    <div class="stat-percent">${stats.total > 0 ? Math.round((stats.maintenance / stats.total) * 100) : 0}%</div>
                </div>
            </div>
        </div>
    `;
    
    // ===== إحصائيات المشاريع - 3 في الصف =====
    if (projectArray.length > 0) {
        htmlContent += `
            <div class="section-block">
                <div class="section-title">
                    <span>📋 إحصائيات المشاريع</span>
                    <span class="badge-count">${projectArray.length} مشروع</span>
                </div>
                <div class="projects-grid">
        `;
        
        projectArray.forEach(function(project) {
            htmlContent += `
                <div class="project-cell">
                    <div class="project-card">
                        <div class="project-header">
                            <div class="project-name">
                                <span class="project-icon">🏢</span>
                                ${project.name}
                            </div>
                            <div class="project-total-wrapper">
                                <span class="project-total-badge">إجمالي</span>
                                <span class="project-total">${project.total}</span>
                            </div>
                        </div>
                        <div class="project-stats">
                            <div class="stat-item">
                                <span class="stat-icon">👤</span>
                                <span class="num assigned-num">${project.assigned || 0}</span>
                                <span class="stat-label">مستخدم</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-icon">📦</span>
                                <span class="num available-num">${project.available || 0}</span>
                                <span class="stat-label">متاح</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-icon">🔧</span>
                                <span class="num maintenance-num">${project.maintenance || 0}</span>
                                <span class="stat-label">صيانة</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        htmlContent += `
                </div>
            </div>
        `;
    }
    
    // ===== إحصائيات الأنواع =====
    if (typeArray.length > 0) {
        htmlContent += `
            <div class="section-block">
                <div class="section-title">
                    <span>📊 توزيع الأجهزة حسب النوع</span>
                    <span class="badge-count">${typeArray.length} نوع</span>
                </div>
                <div class="type-grid">
        `;
        
        typeArray.forEach(function(type) {
            const percentage = stats.total > 0 ? ((type.total / stats.total) * 100).toFixed(1) : 0;
            const iconMap = {
                'لابتوب': '💻',
                'كمبيوتر مكتبي': '🖥️',
                'طابعة': '🖨️',
                'جهاز مساحة': '🗺️',
                'All in One': '🖥️'
            };
            const icon = iconMap[type.name] || '📟';
            
            htmlContent += `
                <div class="type-cell">
                    <div class="type-card">
                        <span class="type-icon">${icon}</span>
                        <div class="type-name">${type.name}</div>
                        <div class="type-count">${type.total}</div>
                        <div class="type-percent">${percentage}%</div>
                        <div class="type-status">
                            <span class="assigned">👤 ${type.assigned || 0}</span>
                            <span class="available">📦 ${type.available || 0}</span>
                            <span class="maintenance">🔧 ${type.maintenance || 0}</span>
                        </div>
                    </div>
                </div>
            `;
        });
        
        htmlContent += `
                </div>
            </div>
        `;
    }
    
    // ===== قائمة الأجهزة =====
    htmlContent += `
        <div class="devices-section">
            <div class="devices-header">
                <h2>📋 قائمة الأجهزة</h2>
                <span class="count-badge">${devices.length} جهاز</span>
            </div>
            <div class="devices-grid">
                ${devicesHTML}
            </div>
        </div>
        
        <div class="report-footer">
            <div class="footer-stats">
                <span>📊 ${stats.total} إجمالي</span>
                <span>👤 ${stats.assigned} مستخدم</span>
                <span>📦 ${stats.available} متاح</span>
                <span>🔧 ${stats.maintenance} صيانة</span>
            </div>
            <div>
                نظام إدارة الأجهزة © ${new Date().getFullYear()} | تم الإنشاء: ${dateString} ${timeString}
            </div>
        </div>
        
        <script>
            window.onload = function() {
                setTimeout(function() {
                    window.print();
                    setTimeout(function() {
                        window.close();
                    }, 800);
                }, 600);
            };
        <\/script>
    </body>
    </html>
    `;
    
    printWindow.document.open();
    printWindow.document.write(htmlContent);
    printWindow.document.close();
}</script>
@endsection