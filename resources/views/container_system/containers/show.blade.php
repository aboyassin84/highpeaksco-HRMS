@extends('layouts.app')

@section('title', 'تفاصيل ' . ($container->container_type == 'trailer' ? 'التريلة' : 'الحاوية') . ': ' . $container->name)

@section('content')
<div class="container-fluid py-4 print-container">
    {{-- ============================================================ --}}
    {{-- ✅ رأس الصفحة - تصميم احترافي --}}
    {{-- ============================================================ --}}
    <div class="header-modern mb-4">
        <div class="header-overlay"></div>
        <div class="header-content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-4">
                        <div class="header-logo-wrapper">
                            <img src="{{ asset('img/logoo.jpg') }}" alt="Logo" class="header-logo" onerror="this.style.display='none'">
                        </div>
                        <div class="header-text">
                            <h1 class="header-title">
                                @if($container->container_type == 'trailer')
                                    <i class="fas fa-truck text-warning me-2"></i>
                                    <span class="badge-type-unit badge-trailer me-2">تريلة</span>
                                @else
                                    <i class="fas fa-box text-primary me-2"></i>
                                    <span class="badge-type-unit badge-container me-2">حاوية</span>
                                @endif
                                {{ $container->name }}
                            </h1>
                            <div class="header-meta">
                                <span class="badge bg-light text-dark px-3 py-2">
                                    <i class="fas fa-hashtag me-1"></i> {{ $container->code }}
                                </span>
                                @if($container->status == 'active')
                                    <span class="badge bg-success px-3 py-2">
                                        <i class="fas fa-circle me-1"></i> نشط
                                    </span>
                                @elseif($container->status == 'inactive')
                                    <span class="badge bg-secondary px-3 py-2">
                                        <i class="fas fa-circle me-1"></i> غير نشط
                                    </span>
                                @else
                                    <span class="badge bg-warning px-3 py-2">
                                        <i class="fas fa-tools me-1"></i> تحت الصيانة
                                    </span>
                                @endif
                                <span class="badge bg-info px-3 py-2">
                                    <i class="fas fa-cube me-1"></i> {{ $container->contents_count }} محتوى
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <div class="header-actions print-hide">
                        <button onclick="window.print()" class="btn btn-light btn-sm rounded-pill px-4">
                            <i class="fas fa-print me-2"></i>طباعة
                        </button>
                        <a href="{{ route('containers.edit', $container) }}" class="btn btn-warning btn-sm rounded-pill px-4">
                            <i class="fas fa-edit me-2"></i>تعديل
                        </a>
                        <a href="{{ route('containers.index') }}" class="btn btn-outline-light btn-sm rounded-pill px-4">
                            <i class="fas fa-arrow-right me-2"></i>عودة
                        </a>
                    </div>
                    <div class="header-date text-white-50 mt-2">
                        <i class="fas fa-calendar-alt me-1"></i> {{ $container->created_at->format('d/m/Y') }}
                        <span class="mx-2">|</span>
                        <i class="fas fa-user me-1"></i> {{ auth()->user()->name ?? 'نظام الإدارة' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ بطاقات الإحصائيات --}}
    {{-- ============================================================ --}}
    <div class="row g-4 mb-4 print-hide">
        <div class="col-md-6 col-xl-3">
            <div class="stat-card-modern">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-cube"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">إجمالي المحتويات</span>
                    <h3 class="stat-number">{{ $container->contents_count }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card-modern">
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">محتويات نشطة</span>
                    <h3 class="stat-number text-success">{{ $container->contents->where('status', 'active')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card-modern">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">تحت الصيانة</span>
                    <h3 class="stat-number text-warning">{{ $container->contents->where('status', 'maintenance')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card-modern">
                <div class="stat-icon bg-info">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">إجمالي القيمة</span>
                    <h3 class="stat-number text-info">{{ number_format($container->contents_value, 0) }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ المحتوى الرئيسي --}}
    {{-- ============================================================ --}}
    <div class="row g-4">
        {{-- العمود الرئيسي --}}
        <div class="col-lg-8">
            {{-- المعلومات الأساسية --}}
            <div class="card-modern mb-4">
                <div class="card-modern-header">
                    <i class="fas fa-info-circle"></i>
                    <h5 id="basicInfoTitle">{{ $container->container_type == 'trailer' ? 'المعلومات الأساسية للتريلة' : 'المعلومات الأساسية' }}</h5>
                </div>
                <div class="card-modern-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-barcode"></i> الباركود</label>
                                <div class="info-value">
                                    <code class="barcode-code">{{ $container->barcode }}</code>
                                    <button class="btn-print-barcode print-hide" onclick="printBarcode()" title="طباعة الباركود">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="info-item">
                                <label><i class="fas fa-boxes"></i> {{ $container->container_type == 'trailer' ? 'نوع التريلة' : 'النوع' }}</label>
                                <div class="info-value">
                                    <span class="badge-type">{{ $container->type ?? 'غير محدد' }}</span>
                                </div>
                            </div>
                            <div class="info-item">
                                <label><i class="fas fa-door-open"></i> عدد الغرف</label>
                                <div class="info-value">{{ $container->rooms_count }} غرفة</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-ruler-combined"></i> المقاسات</label>
                                <div class="info-value">{{ $container->dimensions ?? 'غير محدد' }}</div>
                            </div>
                            @if($container->weight)
                            <div class="info-item">
                                <label><i class="fas fa-weight-hanging"></i> الوزن</label>
                                <div class="info-value">{{ $container->weight }} طن</div>
                            </div>
                            @endif
                            @if($container->manufacturer)
                            <div class="info-item">
                                <label><i class="fas fa-industry"></i> الشركة المصنعة</label>
                                <div class="info-value">{{ $container->manufacturer }}</div>
                            </div>
                            @endif
                            <div class="info-item">
                                <label><i class="fas fa-calendar-alt"></i> تاريخ الإضافة</label>
                                <div class="info-value">{{ $container->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    </div>
                    @if($container->description)
                    <div class="info-description mt-3">
                        <label><i class="fas fa-align-left"></i> {{ $container->container_type == 'trailer' ? 'وصف التريلة' : 'الوصف' }}</label>
                        <div class="description-text">{{ $container->description }}</div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- المواصفات --}}
            <div class="card-modern mb-4">
                <div class="card-modern-header">
                    <i class="fas fa-sliders-h"></i>
                    <h5 id="specsTitle">{{ $container->container_type == 'trailer' ? 'مواصفات التريلة' : 'المواصفات' }}</h5>
                </div>
                <div class="card-modern-body">
                    <div class="specs-grid">
                        <div class="spec-item">
                            <span class="spec-icon"><i class="fas fa-bath"></i></span>
                            <span class="spec-label">الحمام</span>
                            <span class="spec-value {{ $container->has_bathroom ? 'text-success' : 'text-muted' }}">
                                {{ $container->has_bathroom ? 'موجود' : 'غير موجود' }}
                            </span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-icon"><i class="fas fa-utensils"></i></span>
                            <span class="spec-label">المطبخ</span>
                            <span class="spec-value {{ $container->has_kitchen ? 'text-success' : 'text-muted' }}">
                                {{ $container->has_kitchen ? 'موجود' : 'غير موجود' }}
                            </span>
                        </div>
                    </div>

                    @php
                        $bathroomDetails = [
                            'نوع الحمام' => $container->getSpecification('حمام_نوع'),
                            'نوع الدش' => $container->getSpecification('حمام_دش'),
                            'نوع التسخين' => $container->getSpecification('حمام_تسخين'),
                            'حالة السباكة' => $container->getSpecification('حمام_حالة'),
                        ];
                        $kitchenDetails = [
                            'نوع المطبخ' => $container->getSpecification('مطبخ_نوع'),
                            'عيون الموقد' => $container->getSpecification('مطبخ_عيون'),
                            'نوع الوقود' => $container->getSpecification('مطبخ_وقود'),
                            'الثلاجة' => $container->getSpecification('مطبخ_ثلاجة'),
                            'الميكروويف' => $container->getSpecification('مطبخ_مايكروويف'),
                            'غسالة الأطباق' => $container->getSpecification('مطبخ_غسالة'),
                            'عدد الخزائن' => $container->getSpecification('مطبخ_خزائن'),
                            'حالة المطبخ' => $container->getSpecification('مطبخ_حالة'),
                        ];
                        $hasBathroom = collect($bathroomDetails)->filter(function($v) { return $v && $v != 'لا'; })->count() > 0;
                        $hasKitchen = collect($kitchenDetails)->filter(function($v) { return $v && $v != 'لا'; })->count() > 0;
                    @endphp

                    @if($hasBathroom || $hasKitchen)
                    <div class="row mt-3 g-3">
                        @if($hasBathroom)
                        <div class="col-md-6">
                            <div class="detail-card">
                                <h6><i class="fas fa-bath text-primary"></i> تفاصيل الحمام</h6>
                                @foreach($bathroomDetails as $label => $value)
                                    @if($value && $value != 'لا')
                                    <div class="detail-row">
                                        <span class="detail-label">{{ $label }}</span>
                                        <span class="detail-value">
                                            @if($label == 'نوع الحمام')
                                                {{ $value == 'كامل' ? 'كامل' : ($value == 'نصف' ? 'نصف' : 'دش فقط') }}
                                            @elseif($label == 'نوع الدش')
                                                {{ $value == 'عادي' ? 'عادي' : ($value == 'مسطر' ? 'مسطر' : 'ساونا') }}
                                            @elseif($label == 'نوع التسخين')
                                                {{ $value == 'كهرباء' ? 'كهرباء' : ($value == 'غاز' ? 'غاز' : 'شمسي') }}
                                            @elseif($label == 'حالة السباكة')
                                                {{ $value == 'جيدة' ? 'جيدة' : ($value == 'متوسطة' ? 'متوسطة' : 'بحاجة صيانة') }}
                                            @else
                                                {{ $value }}
                                            @endif
                                        </span>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif
                        @if($hasKitchen)
                        <div class="col-md-6">
                            <div class="detail-card">
                                <h6><i class="fas fa-utensils text-primary"></i> تفاصيل المطبخ</h6>
                                @foreach($kitchenDetails as $label => $value)
                                    @if($value && $value != 'لا')
                                    <div class="detail-row">
                                        <span class="detail-label">{{ $label }}</span>
                                        <span class="detail-value">
                                            @if($label == 'نوع المطبخ')
                                                {{ $value == 'كامل' ? 'كامل' : ($value == 'بسيط' ? 'بسيط' : ($value == 'صغير' ? 'صغير' : 'مدمج')) }}
                                            @elseif($label == 'عيون الموقد')
                                                {{ $value }}
                                            @elseif($label == 'نوع الوقود')
                                                {{ $value == 'غاز' ? 'غاز' : ($value == 'كهرباء' ? 'كهرباء' : 'سولار') }}
                                            @elseif(in_array($label, ['الثلاجة', 'الميكروويف', 'غسالة الأطباق']))
                                                {{ $value == 'نعم' ? 'موجود' : 'غير موجود' }}
                                            @elseif($label == 'عدد الخزائن')
                                                {{ $value }}
                                            @elseif($label == 'حالة المطبخ')
                                                {{ $value == 'جيد' ? 'جيد' : ($value == 'متوسط' ? 'متوسط' : 'بحاجة ترميم') }}
                                            @else
                                                {{ $value }}
                                            @endif
                                        </span>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- محتويات الحاوية --}}
            <div class="card-modern">
                <div class="card-modern-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-cube"></i>
                        <h5 id="contentsTitle">محتويات {{ $container->container_type == 'trailer' ? 'التريلة' : 'الحاوية' }}</h5>
                    </div>
                    <a href="{{ route('containers.contents.create', $container) }}" class="btn btn-sm btn-primary print-hide">
                        <i class="fas fa-plus me-1"></i> إضافة
                    </a>
                </div>
                <div class="card-modern-body p-0">
                    @if($contentsPreviewCount > 0)
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>المحتوى</th>
                                    <th class="text-center">الكمية</th>
                                    <th class="text-center">الحالة</th>
                                    <th class="text-center">المواصفات</th>
                                    <th class="text-center">عرض المحتوى</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($container->contents as $content)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="content-cell">
                                            @if($content->first_image)
                                                <img src="{{ asset('public/storage/' . $content->first_image) }}" 
                                                     alt="{{ $content->name }}"
                                                     class="content-thumbnail">
                                            @else
                                                <div class="content-icon-sm">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            @endif
                                            <div class="content-name">
                                                <strong>{{ $content->name }}</strong>
                                                @if($content->category)
                                                <br><small class="text-muted">{{ $content->category->name }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-quantity">{{ $content->quantity }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if($content->status == 'active')
                                        <span class="badge-status active">نشط</span>
                                        @elseif($content->status == 'damaged')
                                        <span class="badge-status damaged">تالف</span>
                                        @else
                                        <span class="badge-status maintenance">صيانة</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="specs-text">{{ Str::limit($content->specifications ?? 'لا توجد مواصفات', 30) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('containers.contents.index', $container) }}" class="btn-view-content" title="عرض المحتويات">
                                            <i class="fas fa-eye"></i> عرض
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if(($container->contents_count ?? 0) > $contentsPreviewCount)
                    <div class="p-3 text-center">
                        <a href="{{ route('containers.contents.index', $container) }}" class="btn btn-outline-primary btn-sm">
                            عرض كل المحتويات ({{ $container->contents_count }})
                        </a>
                    </div>
                    @endif
                    @else
                    <div class="empty-state">
                        <i class="fas fa-box-open fa-3x"></i>
                        <p>لا توجد محتويات</p>
                        <a href="{{ route('containers.contents.create', $container) }}" class="btn btn-primary btn-sm print-hide">
                            <i class="fas fa-plus me-1"></i> إضافة أول محتوى
                        </a>
                    </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- العمود الجانبي --}}
        <div class="col-lg-4">
            {{-- الموقع الحالي --}}
            <div class="card-modern mb-4">
                <div class="card-modern-header">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5 id="locationTitle">الموقع الحالي</h5>
                </div>
                <div class="card-modern-body text-center">
                    @if($container->currentLocation)
                        <div class="location-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h5 class="location-project">{{ $container->currentLocation->project->name ?? 'غير معين' }}</h5>
                        @if($container->currentLocation->location_details)
                        <p class="location-details">
                            <i class="fas fa-location-dot"></i> {{ $container->currentLocation->location_details }}
                        </p>
                        @endif
                        <div class="location-stats">
                            <div class="stat">
                                <span class="stat-label-sm">المدة</span>
                                <strong>{{ $container->currentLocation->duration }}</strong>
                            </div>
                            <div class="stat">
                                <span class="stat-label-sm">منذ</span>
                                <strong>{{ $container->currentLocation->start_date_formatted }}</strong>
                            </div>
                        </div>
                        <button class="btn-move print-hide" data-bs-toggle="modal" data-bs-target="#moveContainerModal">
                            <i class="fas fa-exchange-alt me-2"></i>{{ $container->container_type == 'trailer' ? 'نقل التريلة' : 'نقل الحاوية' }}
                        </button>
                        <a href="{{ route('containers.location-print', [$container, $container->currentLocation]) }}?autoprint=1" class="btn-print-current-move print-hide" target="_blank">
                            <i class="fas fa-print me-2"></i>طباعة محضر النقل
                        </a>
                    @else
                        <div class="location-empty">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h5>غير معين</h5>
                            <button class="btn-assign print-hide" data-bs-toggle="modal" data-bs-target="#assignLocationModal">
                                <i class="fas fa-map-marker-alt me-2"></i>{{ $container->container_type == 'trailer' ? 'تحديد موقع التريلة' : 'تحديد موقع' }}
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-modern mb-4">
                <div class="card-modern-header">
                    <i class="fas fa-route"></i>
                    <h5>تاريخ النقل</h5>
                </div>
                <div class="card-modern-body p-0">
                    @if($container->locations->count() > 0)
                    @php $orderedLocations = $container->locations->sortBy('id')->values(); @endphp
                    <div class="move-history-list">
                        @foreach($container->locations as $move)
                            @php
                                $previousMove = $orderedLocations->last(fn ($row) => $row->id < $move->id);
                                $fromText = $move->previous_location
                                    ?: ($previousMove
                                        ? trim(($previousMove->project->name ?? 'غير معين') . ($previousMove->location_details ? ' — '.$previousMove->location_details : ''))
                                        : 'تعيين أول');
                                $toText = trim(($move->project->name ?? 'غير معين') . ($move->location_details ? ' — '.$move->location_details : ''));
                            @endphp
                            <div class="move-history-item">
                                <div class="move-history-text">
                                    <div class="move-path">
                                        <span>{{ $fromText }}</span>
                                        <i class="fas fa-arrow-left mx-1"></i>
                                        <strong>{{ $toText }}</strong>
                                    </div>
                                    <div class="move-dates">
                                        {{ $move->start_date?->format('Y-m-d') ?? '—' }}
                                        <span>←</span>
                                        {{ $move->end_date?->format('Y-m-d') ?? 'حتى الآن' }}
                                        @if(is_null($move->end_date))
                                            <span class="badge bg-success">حالي</span>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ route('containers.location-print', [$container, $move]) }}?autoprint=1" class="btn-print-move print-hide" target="_blank" title="طباعة محضر النقل">
                                    <i class="fas fa-print"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    @else
                    <p class="p-3 mb-0 text-muted">لا توجد حركات نقل مسجّلة بعد.</p>
                    @endif
                </div>
            </div>

            {{-- صور الحاوية --}}
            @if($container->images->count() > 0)
            <div class="card-modern mb-4">
                <div class="card-modern-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-images"></i>
                        <h5>معرض الصور</h5>
                    </div>
                    <a href="{{ route('containers.images.index', $container) }}" class="btn btn-sm btn-outline-primary print-hide">
                        <i class="fas fa-cog"></i>
                    </a>
                </div>
                <div class="card-modern-body">
                    <div class="gallery-grid">
                        @foreach($container->images->take(4) as $image)
                        <div class="gallery-item" onclick="viewImage('{{ $image->image_url }}', '{{ $image->title }}')">
                            <img src="{{ $image->image_url }}" alt="{{ $image->title ?? 'صورة' }}">
                            @if($image->is_primary)
                            <span class="gallery-badge">★ أساسية</span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @if($container->images->count() > 4)
                    <div class="gallery-more">
                        <a href="{{ route('containers.images.index', $container) }}">
                            + {{ $container->images->count() - 4 }} صور إضافية
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- الإجراءات السريعة --}}
            <div class="card-modern print-hide">
                <div class="card-modern-header">
                    <i class="fas fa-bolt"></i>
                    <h5 id="quickActionsTitle">الإجراءات السريعة</h5>
                </div>
                <div class="card-modern-body">
                    <div class="quick-actions">
                        <a href="{{ route('containers.contents.create', $container) }}" class="btn-action success">
                            <i class="fas fa-plus"></i> إضافة محتوى
                        </a>
                        <a href="{{ route('containers.images.index', $container) }}" class="btn-action info">
                            <i class="fas fa-images"></i> إدارة الصور
                        </a>
                        <a href="{{ route('containers.qrcode', $container) }}" class="btn-action warning" target="_blank">
                            <i class="fas fa-qrcode"></i> QR Code
                        </a>
                        @if($container->status == 'active')
                        <form method="POST" action="{{ route('containers.toggleStatus', $container) }}" class="d-grid">
                            @csrf
                            <button type="submit" class="btn-action danger">
                                <i class="fas fa-pause"></i> {{ $container->container_type == 'trailer' ? 'تعطيل التريلة' : 'تعطيل الحاوية' }}
                            </button>
                        </form>
                        @else
                        <form method="POST" action="{{ route('containers.toggleStatus', $container) }}" class="d-grid">
                            @csrf
                            <button type="submit" class="btn-action success">
                                <i class="fas fa-play"></i> {{ $container->container_type == 'trailer' ? 'تفعيل التريلة' : 'تفعيل الحاوية' }}
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

            {{-- توقيع الطباعة --}}
            <div class="print-signature">
                <div class="signature-line"></div>
                <small class="text-muted">توقيع المدير المسؤول</small><br>
                <small class="text-muted">{{ now()->format('d/m/Y') }}</small>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- ✅ المودالات --}}
{{-- ============================================================ --}}
<div class="modal fade" id="moveContainerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-exchange-alt me-2"></i>{{ $container->container_type == 'trailer' ? 'نقل التريلة' : 'نقل الحاوية' }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('containers.move', $container) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">المشروع الجديد *</label>
                        <select name="project_id" class="form-select" required>
                            <option value="">اختر المشروع</option>
                            @foreach($projects ?? [] as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تفاصيل الموقع</label>
                        <input type="text" name="location_details" class="form-control" placeholder="مثال: المنطقة الغربية">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تاريخ النقل</label>
                        <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">نقل</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="assignLocationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-map-marker-alt me-2"></i>{{ $container->container_type == 'trailer' ? 'تحديد موقع التريلة' : 'تحديد موقع الحاوية' }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('containers.assign-location', $container) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">المشروع *</label>
                        <select name="project_id" class="form-select" required>
                            <option value="">اختر المشروع</option>
                            @foreach($projects ?? [] as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تفاصيل الموقع</label>
                        <input type="text" name="location_details" class="form-control" placeholder="مثال: المنطقة الغربية">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تاريخ البدء</label>
                        <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">تحديد</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- مودال عرض الصورة --}}
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0">
                <div class="position-relative">
                    <img id="modalImage" src="" class="img-fluid rounded-4 shadow-lg w-100">
                    <button type="button" class="btn btn-light btn-lg rounded-circle position-absolute top-0 end-0 m-3" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printBarcode() {
    window.open('{{ route("containers.print-barcode", $container) }}', '_blank');
}

function viewImage(url, title) {
    document.getElementById('modalImage').src = url;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>

<style>
/* ============================================================ */
/* ✅ شارة نوع الوحدة في الرأس */
/* ============================================================ */
.badge-type-unit {
    display: inline-block;
    padding: 0.15rem 0.8rem;
    border-radius: 2rem;
    font-size: 0.75rem;
    font-weight: 700;
    color: #fff;
    letter-spacing: 0.5px;
}

.badge-container {
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.badge-trailer {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

/* ============================================================ */
/* ✅ الصورة المصغرة في جدول المحتويات */
/* ============================================================ */
.content-cell {
    display: flex;
    align-items: center;
    gap: 0.6rem;
}

.content-thumbnail {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 0.4rem;
    border: 2px solid #e2e8f0;
    flex-shrink: 0;
    background: #f8fafc;
    transition: all 0.3s ease;
}

.content-thumbnail:hover {
    transform: scale(1.1);
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.content-icon-sm {
    width: 40px;
    height: 40px;
    background: #eef2ff;
    border-radius: 0.4rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
    font-size: 16px;
    flex-shrink: 0;
    border: 2px solid #e2e8f0;
}

.content-name {
    flex: 1;
}

.content-name strong {
    color: #0f172a;
    font-size: 0.9rem;
}

.content-name small {
    font-size: 0.7rem;
    color: #94a3b8;
}

/* ============================================================ */
/* ✅ رأس الصفحة - خلفية سوداء */
/* ============================================================ */
.header-modern {
    position: relative;
    background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%);
    border-radius: 1rem;
    padding: 1.5rem 2rem;
    overflow: hidden;
    box-shadow: 0 20px 40px -12px rgba(0,0,0,0.4);
}

.header-modern .header-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(ellipse at 30% 20%, rgba(102, 126, 234, 0.15) 0%, transparent 70%);
    pointer-events: none;
}

.header-modern .header-content {
    position: relative;
    z-index: 1;
}

.header-logo-wrapper {
    width: 70px;
    height: 70px;
    background: rgba(255,255,255,0.08);
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
}

.header-logo {
    max-height: 50px;
    max-width: 50px;
    object-fit: contain;
}

.header-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.header-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.header-meta .badge {
    font-size: 0.75rem;
    padding: 0.4rem 1rem;
    border-radius: 2rem;
}

.header-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: flex-end;
}

.header-actions .btn {
    font-size: 0.85rem;
    padding: 0.4rem 1.2rem;
    border-radius: 2rem;
}

.header-actions .btn-outline-light {
    border-color: rgba(255,255,255,0.3);
    color: rgba(255,255,255,0.8);
}

.header-actions .btn-outline-light:hover {
    background: rgba(255,255,255,0.1);
    color: #fff;
}

.header-date {
    font-size: 0.8rem;
    opacity: 0.7;
}

/* ============================================================ */
/* ✅ بطاقات الإحصائيات */
/* ============================================================ */
.stat-card-modern {
    background: #ffffff;
    border-radius: 1rem;
    padding: 1.25rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    border: 1px solid rgba(0,0,0,0.04);
    transition: all 0.3s ease;
}

.stat-card-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

.stat-card-modern .stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: #fff;
    flex-shrink: 0;
}

.stat-card-modern .stat-icon.bg-primary { background: linear-gradient(135deg, #667eea, #764ba2); }
.stat-card-modern .stat-icon.bg-success { background: linear-gradient(135deg, #10b981, #059669); }
.stat-card-modern .stat-icon.bg-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
.stat-card-modern .stat-icon.bg-info { background: linear-gradient(135deg, #4facfe, #00f2fe); }

.stat-card-modern .stat-info {
    flex: 1;
}

.stat-card-modern .stat-label {
    font-size: 0.75rem;
    color: #94a3b8;
    display: block;
    margin-bottom: 0.1rem;
    font-weight: 500;
}

.stat-card-modern .stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.stat-card-modern .stat-number.text-success { color: #10b981; }
.stat-card-modern .stat-number.text-warning { color: #f59e0b; }
.stat-card-modern .stat-number.text-info { color: #4facfe; }

/* ============================================================ */
/* ✅ بطاقات المحتوى */
/* ============================================================ */
.card-modern {
    background: #ffffff;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    border: 1px solid rgba(0,0,0,0.04);
    transition: all 0.3s ease;
}

.card-modern:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
}

.card-modern-header {
    background: #f8fafc;
    padding: 0.9rem 1.25rem;
    border-bottom: 1px solid #eef2ff;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.card-modern-header i {
    color: #667eea;
    font-size: 1.1rem;
    width: 22px;
    text-align: center;
}

.card-modern-header h5 {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 600;
    color: #0f172a;
}

.card-modern-body {
    padding: 1.25rem;
}

.card-modern-body.p-0 {
    padding: 0;
}

/* ============================================================ */
/* ✅ المعلومات الأساسية */
/* ============================================================ */
.info-item {
    margin-bottom: 0.8rem;
}

.info-item label {
    display: block;
    font-size: 0.7rem;
    font-weight: 600;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.15rem;
}

.info-item label i {
    margin-right: 0.3rem;
    font-size: 0.65rem;
}

.info-item .info-value {
    font-size: 0.95rem;
    color: #0f172a;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.barcode-code {
    background: #f1f5f9;
    padding: 0.2rem 0.6rem;
    border-radius: 0.25rem;
    font-size: 0.85rem;
    font-family: 'Courier New', monospace;
    color: #0f172a;
}

.btn-print-barcode {
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    transition: color 0.2s;
    padding: 0;
    font-size: 0.85rem;
}

.btn-print-barcode:hover {
    color: #667eea;
}

.badge-type {
    background: #eef2ff;
    color: #667eea;
    padding: 0.2rem 0.8rem;
    border-radius: 2rem;
    font-size: 0.8rem;
    font-weight: 500;
}

.info-description {
    border-top: 1px solid #eef2ff;
    padding-top: 0.8rem;
}

.info-description label {
    display: block;
    font-size: 0.7rem;
    font-weight: 600;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.15rem;
}

.info-description label i {
    margin-right: 0.3rem;
}

.description-text {
    background: #f8fafc;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    font-size: 0.9rem;
    color: #475569;
    border-right: 3px solid #667eea;
}

/* ============================================================ */
/* ✅ المواصفات */
/* ============================================================ */
.specs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 0.75rem;
}

.spec-item {
    background: #f8fafc;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.spec-item .spec-icon {
    font-size: 1rem;
    color: #667eea;
    width: 24px;
    text-align: center;
}

.spec-item .spec-label {
    font-size: 0.8rem;
    color: #64748b;
    flex: 1;
}

.spec-item .spec-value {
    font-size: 0.85rem;
    font-weight: 600;
}

.detail-card {
    background: #f8fafc;
    padding: 0.8rem 1rem;
    border-radius: 0.5rem;
    border: 1px solid #eef2ff;
}

.detail-card h6 {
    font-size: 0.8rem;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 0.5rem;
}

.detail-card h6 i {
    margin-right: 0.3rem;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 0.25rem 0;
    border-bottom: 1px solid #eef2ff;
    font-size: 0.8rem;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-row .detail-label {
    color: #64748b;
}

.detail-row .detail-value {
    font-weight: 500;
    color: #0f172a;
}

/* ============================================================ */
/* ✅ جدول المحتويات */
/* ============================================================ */
.table-modern {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
}

.table-modern thead {
    background: #f8fafc;
}

.table-modern thead th {
    padding: 0.6rem 1rem;
    text-align: right;
    font-weight: 600;
    color: #64748b;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #eef2ff;
}

.table-modern thead th.text-center {
    text-align: center;
}

.table-modern tbody td {
    padding: 0.6rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.table-modern tbody tr:hover {
    background: #f8fafc;
}

.content-name strong {
    color: #0f172a;
}

.content-name small {
    font-size: 0.7rem;
    color: #94a3b8;
}

.specs-text {
    font-size: 0.8rem;
    color: #475569;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    max-width: 120px;
    display: inline-block;
}

.badge-quantity {
    background: #eef2ff;
    color: #667eea;
    padding: 0.2rem 0.6rem;
    border-radius: 2rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge-status {
    padding: 0.2rem 0.8rem;
    border-radius: 2rem;
    font-size: 0.7rem;
    font-weight: 600;
}

.badge-status.active {
    background: #d1fae5;
    color: #10b981;
}

.badge-status.damaged {
    background: #fee2e2;
    color: #ef4444;
}

.badge-status.maintenance {
    background: #fef3c7;
    color: #f59e0b;
}

.btn-view-content {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.2rem 0.8rem;
    background: #eef2ff;
    color: #667eea;
    border-radius: 2rem;
    font-size: 0.7rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-view-content:hover {
    background: #667eea;
    color: #fff;
}

.empty-state {
    text-align: center;
    padding: 2.5rem 1rem;
}

.empty-state i {
    color: #cbd5e1;
    margin-bottom: 0.75rem;
}

.empty-state p {
    color: #94a3b8;
    margin-bottom: 0.75rem;
}

/* ============================================================ */
/* ✅ العمود الجانبي */
/* ============================================================ */
.location-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.75rem;
    font-size: 2rem;
    color: #667eea;
}

.location-project {
    font-size: 1.05rem;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 0.25rem;
}

.location-details {
    font-size: 0.85rem;
    color: #64748b;
    margin-bottom: 0.75rem;
}

.location-details i {
    margin-right: 0.3rem;
}

.location-stats {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
    margin-bottom: 1rem;
}

.location-stats .stat {
    text-align: center;
}

.location-stats .stat-label-sm {
    display: block;
    font-size: 0.6rem;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.location-stats .stat strong {
    font-size: 1.1rem;
    color: #0f172a;
}

.btn-move {
    width: 100%;
    padding: 0.5rem;
    background: #eef2ff;
    border: none;
    border-radius: 0.5rem;
    color: #667eea;
    font-weight: 500;
    transition: all 0.2s;
    cursor: pointer;
}

.btn-move:hover {
    background: #667eea;
    color: #fff;
}

.move-history-table td {
    font-size: 0.82rem;
    vertical-align: middle;
}

.btn-print-current-move {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    margin-top: 0.5rem;
    padding: 0.5rem;
    background: #0f172a;
    color: #fff;
    border-radius: 0.5rem;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
}

.btn-print-current-move:hover {
    background: #1d4ed8;
    color: #fff;
}

.move-history-list {
    display: flex;
    flex-direction: column;
}

.move-history-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #e2e8f0;
}

.move-history-item:last-child {
    border-bottom: 0;
}

.move-path {
    font-size: 0.85rem;
    color: #334155;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.25rem;
}

.move-dates {
    margin-top: 0.35rem;
    font-size: 0.75rem;
    color: #64748b;
}

.btn-print-move {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: #0f172a;
    color: #fff;
    text-decoration: none;
}

.btn-print-move:hover {
    background: #1d4ed8;
    color: #fff;
}

.location-empty {
    text-align: center;
    padding: 0.5rem 0;
}

.location-empty i {
    font-size: 2.5rem;
    color: #f59e0b;
    margin-bottom: 0.5rem;
}

.location-empty h5 {
    color: #64748b;
    margin-bottom: 0.5rem;
}

.btn-assign {
    padding: 0.5rem 1.5rem;
    background: #10b981;
    border: none;
    border-radius: 0.5rem;
    color: #fff;
    font-weight: 500;
    transition: all 0.2s;
    cursor: pointer;
}

.btn-assign:hover {
    background: #059669;
}

/* ============================================================ */
/* ✅ معرض الصور */
/* ============================================================ */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.5rem;
}

.gallery-item {
    position: relative;
    border-radius: 0.5rem;
    overflow: hidden;
    cursor: pointer;
    aspect-ratio: 1/1;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-item:hover img {
    transform: scale(1.05);
}

.gallery-badge {
    position: absolute;
    top: 0.3rem;
    right: 0.3rem;
    background: rgba(245, 158, 11, 0.9);
    color: #fff;
    font-size: 0.55rem;
    padding: 0.15rem 0.4rem;
    border-radius: 2rem;
    font-weight: 600;
}

.gallery-more {
    text-align: center;
    margin-top: 0.5rem;
}

.gallery-more a {
    font-size: 0.8rem;
    color: #667eea;
    text-decoration: none;
}

.gallery-more a:hover {
    text-decoration: underline;
}

/* ============================================================ */
/* ✅ الإجراءات السريعة */
/* ============================================================ */
.quick-actions {
    display: grid;
    gap: 0.5rem;
}

.btn-action {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.6rem;
    border-radius: 0.5rem;
    font-weight: 500;
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.2s;
    cursor: pointer;
    border: none;
    width: 100%;
}

.btn-action i {
    font-size: 0.9rem;
}

.btn-action.success {
    background: #d1fae5;
    color: #10b981;
}

.btn-action.success:hover {
    background: #10b981;
    color: #fff;
}

.btn-action.info {
    background: #dbeafe;
    color: #3b82f6;
}

.btn-action.info:hover {
    background: #3b82f6;
    color: #fff;
}

.btn-action.warning {
    background: #fef3c7;
    color: #f59e0b;
}

.btn-action.warning:hover {
    background: #f59e0b;
    color: #fff;
}

.btn-action.danger {
    background: #fee2e2;
    color: #ef4444;
}

.btn-action.danger:hover {
    background: #ef4444;
    color: #fff;
}

/* ============================================================ */
/* ✅ توقيع الطباعة */
/* ============================================================ */
.print-signature {
    display: none;
    text-align: center;
    margin-top: 1.5rem;
    padding-top: 1rem;
}

.signature-line {
    width: 50%;
    margin: 0 auto 0.5rem;
    border-top: 1px solid #dee2e6;
}

/* ============================================================ */
/* ✅ تصميم الطباعة الاحترافي - النسخة النهائية */
/* ============================================================ */
@media print {
    .content-thumbnail {
        width: 25px !important;
        height: 25px !important;
        border-radius: 3px !important;
        border: 1px solid #cbd5e1 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .content-icon-sm {
        width: 25px !important;
        height: 25px !important;
        font-size: 10px !important;
        border: 1px solid #cbd5e1 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .content-cell {
        display: flex !important;
        align-items: center !important;
        gap: 0.15cm !important;
    }

    @page {
        margin: 0 !important;
        padding: 0 !important;
        size: A4 !important;
    }

    * {
        margin: 0 !important;
        padding: 0 !important;
        box-sizing: border-box !important;
    }

    body {
        background: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
        direction: rtl !important;
        width: 100% !important;
        min-height: 100vh !important;
        display: block !important;
    }

    .container-fluid,
    .print-container {
        margin: 0 auto !important;
        padding: 0.3cm !important;
        max-width: 100% !important;
        width: 100% !important;
        direction: rtl !important;
        display: block !important;
        float: none !important;
        clear: both !important;
    }

    .row {
        display: flex !important;
        flex-wrap: wrap !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        direction: rtl !important;
    }

    .col-lg-8 {
        width: 66.666% !important;
        flex: 0 0 66.666% !important;
        max-width: 66.666% !important;
        padding: 0.1cm !important;
        float: right !important;
    }

    .col-lg-4 {
        width: 33.333% !important;
        flex: 0 0 33.333% !important;
        max-width: 33.333% !important;
        padding: 0.1cm !important;
        float: right !important;
    }

    .col-md-6 {
        width: 50% !important;
        flex: 0 0 50% !important;
        max-width: 50% !important;
        padding: 0.1cm !important;
        float: right !important;
    }

    .col-xl-3 {
        width: 25% !important;
        flex: 0 0 25% !important;
        max-width: 25% !important;
        padding: 0.1cm !important;
        float: right !important;
    }

    .print-hide {
        display: none !important;
    }

    .print-signature {
        display: block !important;
    }

    .header-modern {
        background: #0a0a1a !important;
        border-radius: 0 !important;
        padding: 0.3cm 0.5cm !important;
        margin: 0 0 0.2cm 0 !important;
        box-shadow: none !important;
        border-bottom: 3px solid #667eea !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        width: 100% !important;
        text-align: center !important;
        display: block !important;
        float: none !important;
        clear: both !important;
    }

    .header-modern .header-content {
        display: block !important;
        width: 100% !important;
        text-align: center !important;
    }

    .header-modern .row {
        display: flex !important;
        flex-wrap: wrap !important;
        width: 100% !important;
        justify-content: center !important;
        text-align: center !important;
    }

    .header-modern .col-lg-8,
    .header-modern .col-lg-4 {
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
        text-align: center !important;
        padding: 0.05cm !important;
        float: none !important;
    }

    .badge-type-unit {
        font-size: 9pt !important;
        padding: 0.05cm 0.25cm !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .header-logo-wrapper {
        width: 50px !important;
        height: 50px !important;
        background: rgba(255,255,255,0.1) !important;
        border-radius: 8px !important;
        border: 1px solid rgba(255,255,255,0.15) !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        margin: 0 auto 0.05cm !important;
    }

    .header-logo {
        max-height: 35px !important;
        max-width: 35px !important;
        object-fit: contain !important;
    }

    .header-text {
        text-align: center !important;
        width: 100% !important;
        display: block !important;
    }

    .header-title {
        font-size: 16pt !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        letter-spacing: 1px !important;
        text-align: center !important;
        display: block !important;
        justify-content: center !important;
    }

    .header-meta {
        display: flex !important;
        flex-wrap: wrap !important;
        justify-content: center !important;
        gap: 0.1cm !important;
        margin-top: 0.05cm !important;
    }

    .header-meta .badge {
        font-size: 7pt !important;
        padding: 0.05cm 0.2cm !important;
        border-radius: 20px !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        display: inline-block !important;
    }

    .header-date {
        font-size: 7pt !important;
        color: rgba(255,255,255,0.6) !important;
        margin-top: 0.05cm !important;
        text-align: center !important;
        display: block !important;
    }

    .stat-card-modern {
        border: 1px solid #e2e8f0 !important;
        box-shadow: none !important;
        padding: 0.15cm 0.2cm !important;
        border-radius: 4px !important;
        background: #ffffff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        display: flex !important;
        align-items: center !important;
        gap: 0.15cm !important;
        width: 100% !important;
        text-align: right !important;
        float: none !important;
        clear: both !important;
    }

    .card-modern {
        border: 1px solid #e2e8f0 !important;
        border-radius: 4px !important;
        box-shadow: none !important;
        margin-bottom: 0.15cm !important;
        background: #ffffff !important;
        break-inside: avoid !important;
        page-break-inside: avoid !important;
        width: 100% !important;
        float: none !important;
        clear: both !important;
    }

    .card-modern-header {
        background: #f8fafc !important;
        padding: 0.15cm 0.25cm !important;
        border-bottom: 1px solid #e2e8f0 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        display: flex !important;
        align-items: center !important;
        gap: 0.15cm !important;
        width: 100% !important;
        text-align: right !important;
    }

    .card-modern-body {
        padding: 0.2cm 0.25cm !important;
        width: 100% !important;
    }

    .card-modern-body.p-0 {
        padding: 0 !important;
    }

    .info-item {
        margin-bottom: 0.08cm !important;
        text-align: right !important;
        width: 100% !important;
        display: block !important;
    }

    .info-item .info-value {
        display: flex !important;
        align-items: center !important;
        gap: 0.1cm !important;
        text-align: right !important;
    }

    .description-text {
        text-align: right !important;
    }

    .specs-grid {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 0.1cm !important;
        width: 100% !important;
    }

    .detail-row {
        display: flex !important;
        justify-content: space-between !important;
        padding: 0.03cm 0 !important;
        border-bottom: 1px solid #eef2ff !important;
        font-size: 7pt !important;
        text-align: right !important;
        width: 100% !important;
    }

    .table-modern {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 7pt !important;
        text-align: right !important;
        direction: rtl !important;
    }

    .table-modern thead th {
        text-align: right !important;
        padding: 0.08cm 0.12cm !important;
    }

    .table-modern thead th.text-center {
        text-align: center !important;
    }

    .table-modern tbody td {
        text-align: right !important;
        padding: 0.08cm 0.12cm !important;
    }

    .table-modern tbody td.text-center {
        text-align: center !important;
    }

    .location-icon {
        width: 35px !important;
        height: 35px !important;
        font-size: 14pt !important;
        margin: 0 auto 0.1cm !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .location-project {
        text-align: center !important;
    }

    .location-details {
        text-align: center !important;
    }

    .location-stats {
        display: flex !important;
        justify-content: center !important;
        gap: 0.5cm !important;
        margin-bottom: 0.08cm !important;
    }

    .location-stats .stat {
        text-align: center !important;
    }

    .gallery-grid {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 0.1cm !important;
        width: 100% !important;
    }

    .gallery-item {
        border-radius: 4px !important;
        overflow: hidden !important;
        aspect-ratio: 1/1 !important;
    }

    .print-signature {
        margin-top: 0.3cm !important;
        padding-top: 0.15cm !important;
        border-top: 1px solid #e2e8f0 !important;
        text-align: center !important;
        width: 100% !important;
        display: block !important;
        float: none !important;
        clear: both !important;
    }

    .signature-line {
        width: 30% !important;
        margin: 0 auto 0.08cm !important;
        border-top: 1px solid #cbd5e1 !important;
    }

    .card-modern,
    .stat-card-modern,
    .header-modern {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }

    .gap-2 { gap: 0.08cm !important; }
    .gap-3 { gap: 0.12cm !important; }
    .gap-4 { gap: 0.15cm !important; }

    .mt-2 { margin-top: 0.05cm !important; }
    .mt-3 { margin-top: 0.08cm !important; }

    .mb-2 { margin-bottom: 0.05cm !important; }
    .mb-3 { margin-bottom: 0.08cm !important; }
    .mb-4 { margin-bottom: 0.12cm !important; }

    .p-0 { padding: 0 !important; }
    .p-2 { padding: 0.05cm !important; }
    .p-3 { padding: 0.08cm !important; }
    .p-4 { padding: 0.12cm !important; }

    .px-3 { padding-left: 0.08cm !important; padding-right: 0.08cm !important; }
    .py-2 { padding-top: 0.05cm !important; padding-bottom: 0.05cm !important; }
    .py-3 { padding-top: 0.08cm !important; padding-bottom: 0.08cm !important; }

    .rounded { border-radius: 4px !important; }
    .rounded-3 { border-radius: 6px !important; }
    .rounded-4 { border-radius: 8px !important; }

    .shadow-sm { box-shadow: none !important; }

    .bg-light { background: #f8fafc !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    .bg-primary { background: #667eea !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    .bg-success { background: #10b981 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    .bg-warning { background: #f59e0b !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    .bg-info { background: #4facfe !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    .bg-secondary { background: #64748b !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }

    .text-white { color: #ffffff !important; }
    .text-dark { color: #0f172a !important; }
    .text-muted { color: #64748b !important; }
    .text-success { color: #10b981 !important; }
    .text-warning { color: #f59e0b !important; }
    .text-info { color: #4facfe !important; }
    .text-primary { color: #667eea !important; }

    .fw-bold { font-weight: 700 !important; }
    .fw-semibold { font-weight: 600 !important; }
    .fs-6 { font-size: 8pt !important; }

    .text-center {
        text-align: center !important;
    }

    .text-end {
        text-align: left !important;
    }

    .text-start {
        text-align: right !important;
    }

    .d-flex {
        display: flex !important;
    }

    .justify-content-between {
        justify-content: space-between !important;
    }

    .align-items-center {
        align-items: center !important;
    }

    .flex-wrap {
        flex-wrap: wrap !important;
    }

    .container {
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
        width: 100% !important;
    }

    .row > * {
        padding-left: 0.05cm !important;
        padding-right: 0.05cm !important;
    }

    .col-lg-8,
    .col-lg-4,
    .col-md-6,
    .col-xl-3 {
        padding: 0.05cm !important;
    }
}

/* ============================================================ */
/* ✅ تحسينات الشاشات الصغيرة */
/* ============================================================ */
@media (max-width: 768px) {
    .header-modern {
        padding: 1rem;
    }

    .header-title {
        font-size: 1.25rem;
    }

    .header-logo-wrapper {
        width: 50px;
        height: 50px;
    }

    .header-actions {
        justify-content: flex-start;
    }

    .stat-card-modern {
        padding: 0.8rem 1rem;
    }

    .stat-card-modern .stat-number {
        font-size: 1.2rem;
    }

    .card-modern-body {
        padding: 0.8rem;
    }

    .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .specs-grid {
        grid-template-columns: 1fr;
    }

    .location-stats {
        gap: 1rem;
    }

    .quick-actions {
        gap: 0.4rem;
    }

    .btn-action {
        padding: 0.5rem;
        font-size: 0.8rem;
    }
}
</style>
@endsection