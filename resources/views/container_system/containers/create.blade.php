@extends('layouts.app')

@section('title', 'إضافة حاوية جديدة')

@section('content')
<div class="container-fluid py-4 add-container-page">
    {{-- ============================================================ --}}
    {{-- ✅ رأس الصفحة - تصميم زجاجي عصري --}}
    {{-- ============================================================ --}}
    <div class="form-glass-header mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="form-breadcrumb">
                        <li><a href="{{ route('containers.index') }}"><i class="fas fa-boxes"></i> الحاويات</a></li>
                        <li class="separator"><i class="fas fa-chevron-left"></i></li>
                        <li class="active" id="breadcrumbLabel">إضافة حاوية جديدة</li>
                    </ol>
                </nav>
                <div class="header-content-wrapper">
                    <div class="header-icon-badge" id="headerIconBadge">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div class="header-text">
                        <h1 class="mb-1" id="pageTitle">
                            إضافة حاوية جديدة
                            <span class="live-indicator">
                                <span class="live-dot"></span>
                                نموذج جديد
                            </span>
                        </h1>
                        <p class="mb-0" id="pageDescription">
                            أضف حاوية جديدة مع جميع التفاصيل الدقيقة
                            <span class="header-divider">•</span>
                            <span class="header-date">{{ now()->format('d M Y') }}</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('containers.index') }}" class="glass-action-btn">
                    <i class="fas fa-arrow-right"></i>
                    <span>عودة للقائمة</span>
                </a>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ شريط التقدم --}}
    {{-- ============================================================ --}}
    <div class="form-progress-card mb-4">
        <div class="progress-steps">
            <div class="progress-step active" data-step="1">
                <div class="step-circle"><i class="fas fa-box-open"></i></div>
                <span class="step-label">الأساسيات</span>
            </div>
            <div class="progress-step" data-step="2">
                <div class="step-circle"><i class="fas fa-sliders-h"></i></div>
                <span class="step-label">التصميم</span>
            </div>
            <div class="progress-step" data-step="3">
                <div class="step-circle"><i class="fas fa-tools"></i></div>
                <span class="step-label">التجهيزات</span>
            </div>
            <div class="progress-step" data-step="4">
                <div class="step-circle"><i class="fas fa-ruler-combined"></i></div>
                <span class="step-label">المقاسات</span>
            </div>
            <div class="progress-step" data-step="5">
                <div class="step-circle"><i class="fas fa-map-marker-alt"></i></div>
                <span class="step-label">الموقع</span>
            </div>
        </div>
    </div>

    {{-- نموذج إضافة الحاوية --}}
    <form method="POST" action="{{ route('containers.store') }}" id="containerForm">
        @csrf

        <div class="row g-4">
            {{-- ===================== 1. المعلومات الأساسية ===================== --}}
            <div class="col-12">
                <div class="modern-form-card">
                    <div class="form-card-header">
                        <div class="form-card-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div class="form-card-title">
                            <h5 id="basicInfoTitle">المعلومات الأساسية</h5>
                            <small id="basicInfoSubtitle">البيانات الأساسية للحاوية</small>
                        </div>
                        <div class="form-card-badge">
                            <span>1</span>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-4">
                            {{-- ✅ حقل نوع الوحدة --}}
                            <div class="col-md-6">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-truck"></i>
                                        <span>نوع الوحدة</span>
                                        <span class="required-star">*</span>
                                    </label>
                                    <div class="container-type-selector">
                                        <div class="type-option" data-value="container">
                                            <input type="radio" name="container_type" id="type_container" value="container" 
                                                   {{ old('container_type', 'container') == 'container' ? 'checked' : '' }}>
                                            <label for="type_container" class="type-option-label">
                                                <div class="type-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                                <div class="type-info">
                                                    <span class="type-name">حاوية</span>
                                                    <span class="type-desc">حاوية قياسية</span>
                                                </div>
                                                <div class="type-check">
                                                    <i class="fas fa-check-circle"></i>
                                                </div>
                                            </label>
                                        </div>
                                        <div class="type-option" data-value="trailer">
                                            <input type="radio" name="container_type" id="type_trailer" value="trailer"
                                                   {{ old('container_type') == 'trailer' ? 'checked' : '' }}>
                                            <label for="type_trailer" class="type-option-label">
                                                <div class="type-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                                    <i class="fas fa-truck"></i>
                                                </div>
                                                <div class="type-info">
                                                    <span class="type-name">تريلة</span>
                                                    <span class="type-desc">تريلة متنقلة</span>
                                                </div>
                                                <div class="type-check">
                                                    <i class="fas fa-check-circle"></i>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    @error('container_type')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-tag"></i>
                                        <span id="unitNameLabel">اسم الحاوية</span>
                                        <span class="required-star">*</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon">
                                            <i class="fas fa-cube"></i>
                                        </div>
                                        <input type="text" name="name" class="modern-input @error('name') is-invalid @enderror"
                                               value="{{ old('name') }}" required placeholder="مثال: كرفان إداري ١">
                                    </div>
                                    @error('name')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-barcode"></i>
                                        <span>الباركود التسلسلي</span>
                                        <span class="required-star">*</span>
                                    </label>
                                    <div class="modern-input-wrap barcode-wrap">
                                        <div class="input-icon barcode-icon">
                                            <i class="fas fa-barcode"></i>
                                        </div>
                                        <input type="text" class="modern-input barcode-preview" 
                                               id="barcode_preview" readonly value="جاري التوليد...">
                                        <input type="hidden" name="code" id="barcode_code" value="">
                                        <button type="button" class="barcode-refresh-btn" onclick="refreshBarcode()">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                    <div class="input-hint">
                                        <i class="fas fa-info-circle"></i>
                                        سيتم توليد باركود تسلسلي تلقائي عند الحفظ (مثال: CONT-000123)
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-align-left"></i>
                                        <span id="descriptionLabel">وصف الحاوية</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon">
                                            <i class="fas fa-file-alt"></i>
                                        </div>
                                        <textarea name="description" class="modern-input modern-textarea @error('description') is-invalid @enderror"
                                                  rows="3" placeholder="وصف عام...">{{ old('description') }}</textarea>
                                    </div>
                                    @error('description')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== 2. النوع والتصميم ===================== --}}
            <div class="col-12">
                <div class="modern-form-card">
                    <div class="form-card-header">
                        <div class="form-card-icon" style="background: linear-gradient(135deg, #3b82f6, #1e40af);">
                            <i class="fas fa-sliders-h"></i>
                        </div>
                        <div class="form-card-title">
                            <h5>النوع والتصميم</h5>
                            <small id="designSubtitle">تصنيف الحاوية وحالتها</small>
                        </div>
                        <div class="form-card-badge">
                            <span>2</span>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-boxes"></i>
                                        <span>نوع الاستخدام</span>
                                        <span class="required-star">*</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon">
                                            <i class="fas fa-layer-group"></i>
                                        </div>
                                        <select name="type" id="containerType" class="modern-select @error('type') is-invalid @enderror" required>
                                            <option value="">اختر النوع</option>
                                            <option value="مكتبي" {{ old('type') == 'مكتبي' ? 'selected' : '' }}>📋 مكتبي</option>
                                            <option value="سكني" {{ old('type') == 'سكني' ? 'selected' : '' }}>🏠 سكني</option>
                                            <option value="تخزيني" {{ old('type') == 'تخزيني' ? 'selected' : '' }}>📦 تخزيني</option>
                                            <option value="مطبخ" {{ old('type') == 'مطبخ' ? 'selected' : '' }}>🍳 مطبخ متنقل</option>
                                            <option value="حمام" {{ old('type') == 'حمام' ? 'selected' : '' }}>🚿 حمام متنقل</option>
                                            <option value="ورشة" {{ old('type') == 'ورشة' ? 'selected' : '' }}>🔧 ورشة عمل</option>
                                            <option value="اجتماعات" {{ old('type') == 'اجتماعات' ? 'selected' : '' }}>👥 قاعة اجتماعات</option>
                                            <option value="أخرى" {{ old('type') == 'أخرى' ? 'selected' : '' }}>📌 أخرى</option>
                                        </select>
                                    </div>
                                    @error('type')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-door-open"></i>
                                        <span>عدد الغرف</span>
                                        <span class="required-star">*</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon">
                                            <i class="fas fa-bed"></i>
                                        </div>
                                        <select name="rooms_count" class="modern-select @error('rooms_count') is-invalid @enderror" required>
                                            <option value="1" {{ old('rooms_count') == 1 ? 'selected' : '' }}>🛏️ غرفة واحدة</option>
                                            <option value="2" {{ old('rooms_count') == 2 ? 'selected' : '' }}>🛏️🛏️ غرفتين</option>
                                            <option value="3" {{ old('rooms_count') == 3 ? 'selected' : '' }}>🛏️🛏️🛏️ ثلاث غرف</option>
                                            <option value="4" {{ old('rooms_count') == 4 ? 'selected' : '' }}>🛏️🛏️🛏️🛏️ أربع غرف</option>
                                            <option value="5" {{ old('rooms_count') == 5 ? 'selected' : '' }}>🏢 خمس غرف أو أكثر</option>
                                        </select>
                                    </div>
                                    @error('rooms_count')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-chart-line"></i>
                                        <span>الحالة</span>
                                        <span class="required-star">*</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon">
                                            <i class="fas fa-signal"></i>
                                        </div>
                                        <select name="status" class="modern-select @error('status') is-invalid @enderror" required>
                                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>✅ نشط</option>
                                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>⭕ غير نشط</option>
                                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>🔧 تحت الصيانة</option>
                                        </select>
                                    </div>
                                    @error('status')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== 3. التجهيزات الأساسية ===================== --}}
            <div class="col-12">
                <div class="modern-form-card">
                    <div class="form-card-header">
                        <div class="form-card-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="form-card-title">
                            <h5>التجهيزات الأساسية</h5>
                            <small id="facilitiesSubtitle">اختر التجهيزات المتوفرة في الحاوية</small>
                        </div>
                        <div class="form-card-badge">
                            <span>3</span>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="facility-toggle-card" id="bathroomCard">
                                    <input class="facility-checkbox" type="checkbox" name="has_bathroom" id="has_bathroom"
                                           value="1" {{ old('has_bathroom') ? 'checked' : '' }}>
                                    <label class="facility-card-content" for="has_bathroom">
                                        <div class="facility-icon-wrap" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                                            <i class="fas fa-bath"></i>
                                        </div>
                                        <div class="facility-info">
                                            <h6>يحتوي على حمام</h6>
                                            <p>حمام متكامل مع جميع التجهيزات</p>
                                        </div>
                                        <div class="facility-toggle">
                                            <span class="toggle-track">
                                                <span class="toggle-thumb"></span>
                                            </span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="facility-toggle-card" id="kitchenCard">
                                    <input class="facility-checkbox" type="checkbox" name="has_kitchen" id="has_kitchen"
                                           value="1" {{ old('has_kitchen') ? 'checked' : '' }}>
                                    <label class="facility-card-content" for="has_kitchen">
                                        <div class="facility-icon-wrap" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                            <i class="fas fa-utensils"></i>
                                        </div>
                                        <div class="facility-info">
                                            <h6>يحتوي على مطبخ</h6>
                                            <p>مطبخ مجهز بكامل المستلزمات</p>
                                        </div>
                                        <div class="facility-toggle">
                                            <span class="toggle-track">
                                                <span class="toggle-thumb"></span>
                                            </span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== 4. تفاصيل الحمام ===================== --}}
            <div class="col-12" id="bathroomDetails" style="display: {{ old('has_bathroom') ? 'block' : 'none' }};">
                <div class="modern-form-card bathroom-card">
                    <div class="form-card-header bathroom-header">
                        <div class="form-card-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                            <i class="fas fa-bath"></i>
                        </div>
                        <div class="form-card-title">
                            <h5>تفاصيل الحمام</h5>
                            <small>المواصفات الدقيقة للحمام</small>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-water"></i>
                                        <span>نوع الحمام</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-toilet"></i></div>
                                        <select name="bathroom_type" class="modern-select">
                                            <option value="كامل" {{ old('bathroom_type') == 'كامل' ? 'selected' : '' }}>🚿 كامل (دش + مرحاض)</option>
                                            <option value="نصف" {{ old('bathroom_type') == 'نصف' ? 'selected' : '' }}>🚽 نصف حمام (مرحاض فقط)</option>
                                            <option value="دش_فقط" {{ old('bathroom_type') == 'دش_فقط' ? 'selected' : '' }}>💧 دش فقط</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-shower"></i>
                                        <span>نوع الدش</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-shower"></i></div>
                                        <select name="bathroom_shower_type" class="modern-select">
                                            <option value="عادي" {{ old('bathroom_shower_type') == 'عادي' ? 'selected' : '' }}>🚿 عادي</option>
                                            <option value="مسطر" {{ old('bathroom_shower_type') == 'مسطر' ? 'selected' : '' }}>📏 مسطر</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-temperature-high"></i>
                                        <span>نوع التسخين</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-fire"></i></div>
                                        <select name="bathroom_heating_type" class="modern-select">
                                            <option value="كهرباء" {{ old('bathroom_heating_type') == 'كهرباء' ? 'selected' : '' }}>⚡ كهرباء</option>
                                            <option value="غاز" {{ old('bathroom_heating_type') == 'غاز' ? 'selected' : '' }}>🔥 غاز</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-wrench"></i>
                                        <span>حالة السباكة</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-tools"></i></div>
                                        <select name="bathroom_plumbing_status" class="modern-select">
                                            <option value="جيدة" {{ old('bathroom_plumbing_status') == 'جيدة' ? 'selected' : '' }}>✅ جيدة</option>
                                            <option value="متوسطة" {{ old('bathroom_plumbing_status') == 'متوسطة' ? 'selected' : '' }}>⚠️ متوسطة</option>
                                            <option value="بحاجة_صيانة" {{ old('bathroom_plumbing_status') == 'بحاجة_صيانة' ? 'selected' : '' }}>🔧 بحاجة صيانة</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>تاريخ آخر صيانة</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-calendar"></i></div>
                                        <input type="date" name="bathroom_last_maintenance" class="modern-input" value="{{ old('bathroom_last_maintenance') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-sticky-note"></i>
                                        <span>ملاحظات الحمام</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-pen"></i></div>
                                        <textarea name="bathroom_notes" class="modern-input modern-textarea" rows="3" placeholder="ملاحظات خاصة بالحمام...">{{ old('bathroom_notes') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== 5. تفاصيل المطبخ ===================== --}}
            <div class="col-12" id="kitchenDetails" style="display: {{ old('has_kitchen') ? 'block' : 'none' }};">
                <div class="modern-form-card kitchen-card">
                    <div class="form-card-header kitchen-header">
                        <div class="form-card-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="form-card-title">
                            <h5>تفاصيل المطبخ</h5>
                            <small>المواصفات الدقيقة للمطبخ</small>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-kitchen-set"></i>
                                        <span>نوع المطبخ</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-utensils"></i></div>
                                        <select name="kitchen_type" class="modern-select">
                                            <option value="كامل" {{ old('kitchen_type') == 'كامل' ? 'selected' : '' }}>🍳 كامل التجهيز</option>
                                            <option value="بسيط" {{ old('kitchen_type') == 'بسيط' ? 'selected' : '' }}>🥪 بسيط</option>
                                            <option value="صغير" {{ old('kitchen_type') == 'صغير' ? 'selected' : '' }}>🍽️ صغير</option>
                                            <option value="مدمج" {{ old('kitchen_type') == 'مدمج' ? 'selected' : '' }}>🔄 مدمج</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-fire"></i>
                                        <span>عدد عيون الموقد</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-fire"></i></div>
                                        <input type="number" name="kitchen_stove_eyes" class="modern-input" min="1" max="6" value="{{ old('kitchen_stove_eyes', 2) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-gas-pump"></i>
                                        <span>نوع الوقود</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-gas-pump"></i></div>
                                        <select name="kitchen_fuel_type" class="modern-select">
                                            <option value="غاز" {{ old('kitchen_fuel_type') == 'غاز' ? 'selected' : '' }}>🔥 غاز</option>
                                            <option value="كهرباء" {{ old('kitchen_fuel_type') == 'كهرباء' ? 'selected' : '' }}>⚡ كهرباء</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-microchip"></i>
                                        <span>تجهيزات المطبخ</span>
                                    </label>
                                    <div class="modern-checkbox-group">
                                        <label class="modern-checkbox-item">
                                            <input type="checkbox" name="kitchen_has_refrigerator" value="1" 
                                                   {{ old('kitchen_has_refrigerator', true) ? 'checked' : '' }}>
                                            <span class="checkbox-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                                                <i class="fas fa-thermometer-half"></i>
                                            </span>
                                            <span class="checkbox-label">ثلاجة</span>
                                        </label>
                                        <label class="modern-checkbox-item">
                                            <input type="checkbox" name="kitchen_has_microwave" value="1" 
                                                   {{ old('kitchen_has_microwave') ? 'checked' : '' }}>
                                            <span class="checkbox-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                                <i class="fas fa-bolt"></i>
                                            </span>
                                            <span class="checkbox-label">مايكروويف</span>
                                        </label>
                                        <label class="modern-checkbox-item">
                                            <input type="checkbox" name="kitchen_has_dishwasher" value="1" 
                                                   {{ old('kitchen_has_dishwasher') ? 'checked' : '' }}>
                                            <span class="checkbox-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                                                <i class="fas fa-soap"></i>
                                            </span>
                                            <span class="checkbox-label">غسالة أطباق</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-cubes"></i>
                                        <span>خزائن المطبخ</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-cube"></i></div>
                                        <input type="number" name="kitchen_cabinets" class="modern-input" min="0" value="{{ old('kitchen_cabinets', 4) }}">
                                        <span class="input-suffix">خزانة</span>
                                    </div>
                                </div>
                                <div class="modern-input-group mt-3">
                                    <label class="modern-label">
                                        <i class="fas fa-clipboard-list"></i>
                                        <span>حالة المطبخ</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-clipboard-check"></i></div>
                                        <select name="kitchen_condition" class="modern-select">
                                            <option value="جيد" {{ old('kitchen_condition') == 'جيد' ? 'selected' : '' }}>✅ جيد</option>
                                            <option value="متوسط" {{ old('kitchen_condition') == 'متوسط' ? 'selected' : '' }}>⚠️ متوسط</option>
                                            <option value="بحاجة_ترميم" {{ old('kitchen_condition') == 'بحاجة_ترميم' ? 'selected' : '' }}>🔨 بحاجة ترميم</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-sticky-note"></i>
                                        <span>ملاحظات المطبخ</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-pen"></i></div>
                                        <textarea name="kitchen_notes" class="modern-input modern-textarea" rows="3" placeholder="ملاحظات خاصة بالمطبخ...">{{ old('kitchen_notes') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== 6. المقاسات ===================== --}}
            <div class="col-12">
                <div class="modern-form-card">
                    <div class="form-card-header">
                        <div class="form-card-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                            <i class="fas fa-ruler-combined"></i>
                        </div>
                        <div class="form-card-title">
                            <h5>المقاسات <span class="optional-badge">اختياري</span></h5>
                            <small id="dimensionsSubtitle">الأبعاد الخارجية للحاوية</small>
                        </div>
                        <div class="form-card-badge">
                            <span>4</span>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-arrows-alt-h"></i>
                                        <span>الطول (متر)</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-ruler-horizontal"></i></div>
                                        <input type="number" step="0.01" name="length" class="modern-input @error('length') is-invalid @enderror"
                                               value="{{ old('length') }}" placeholder="0.00">
                                        <span class="input-suffix">متر</span>
                                    </div>
                                    @error('length')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-arrows-alt-v"></i>
                                        <span>العرض (متر)</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-ruler-vertical"></i></div>
                                        <input type="number" step="0.01" name="width" class="modern-input @error('width') is-invalid @enderror"
                                               value="{{ old('width') }}" placeholder="0.00">
                                        <span class="input-suffix">متر</span>
                                    </div>
                                    @error('width')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-arrows-alt"></i>
                                        <span>الارتفاع (متر)</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-ruler"></i></div>
                                        <input type="number" step="0.01" name="height" class="modern-input @error('height') is-invalid @enderror"
                                               value="{{ old('height') }}" placeholder="0.00">
                                        <span class="input-suffix">متر</span>
                                    </div>
                                    @error('height')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== 7. معلومات إضافية ===================== --}}
            <div class="col-12">
                <div class="modern-form-card">
                    <div class="form-card-header">
                        <div class="form-card-icon" style="background: linear-gradient(135deg, #ec4899, #db2777);">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="form-card-title">
                            <h5>معلومات إضافية</h5>
                            <small id="extraInfoSubtitle">بيانات إضافية عن الحاوية</small>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-industry"></i>
                                        <span>الشركة المصنعة</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-building"></i></div>
                                        <input type="text" name="manufacturer" class="modern-input @error('manufacturer') is-invalid @enderror"
                                               value="{{ old('manufacturer') }}" placeholder="اسم الشركة المصنعة">
                                    </div>
                                    @error('manufacturer')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-cube"></i>
                                        <span>مادة الصنع</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-layer-group"></i></div>
                                        <select name="material" class="modern-select @error('material') is-invalid @enderror">
                                            <option value="">اختر مادة الصنع</option>
                                            <option value="حديد" {{ old('material') == 'حديد' ? 'selected' : '' }}>⚙️ حديد</option>
                                            <option value="ألمنيوم" {{ old('material') == 'ألمنيوم' ? 'selected' : '' }}>🔩 ألمنيوم</option>
                                            <option value="خشب" {{ old('material') == 'خشب' ? 'selected' : '' }}>🪵 خشب</option>
                                            <option value="بلاستيك" {{ old('material') == 'بلاستيك' ? 'selected' : '' }}>🧴 بلاستيك</option>
                                            <option value="معدني مسبق التصنيع" {{ old('material') == 'معدني مسبق التصنيع' ? 'selected' : '' }}>🏭 معدني مسبق التصنيع</option>
                                            <option value="أخرى" {{ old('material') == 'أخرى' ? 'selected' : '' }}>📌 أخرى</option>
                                        </select>
                                    </div>
                                    @error('material')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-weight-hanging"></i>
                                        <span>الوزن (طن)</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-weight"></i></div>
                                        <input type="number" step="0.01" name="weight" class="modern-input @error('weight') is-invalid @enderror"
                                               value="{{ old('weight') }}" placeholder="0.00">
                                        <span class="input-suffix">طن</span>
                                    </div>
                                    @error('weight')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-sticky-note"></i>
                                        <span>ملاحظات إضافية</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-pen"></i></div>
                                        <textarea name="additional_notes" class="modern-input modern-textarea" rows="3"
                                                  placeholder="أي ملاحظات إضافية عن الحاوية...">{{ old('additional_notes') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== 8. تحديد الموقع الأولي ===================== --}}
            <div class="col-12">
                <div class="modern-form-card">
                    <div class="form-card-header">
                        <div class="form-card-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="form-card-title">
                            <h5>تحديد الموقع الأولي</h5>
                            <small id="locationSubtitle">مكان وضع الحاوية في المشروع</small>
                        </div>
                        <div class="form-card-badge">
                            <span>5</span>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-building"></i>
                                        <span>المشروع</span>
                                        <span class="required-star">*</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-project-diagram"></i></div>
                                        <select name="project_id" class="modern-select @error('project_id') is-invalid @enderror" required>
                                            <option value="">اختر المشروع</option>
                                            @foreach($projects as $project)
                                                <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                                    🏗️ {{ $project->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('project_id')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modern-input-group">
                                    <label class="modern-label">
                                        <i class="fas fa-location-dot"></i>
                                        <span>تفاصيل الموقع داخل المشروع</span>
                                    </label>
                                    <div class="modern-input-wrap">
                                        <div class="input-icon"><i class="fas fa-map-pin"></i></div>
                                        <input type="text" name="location_details" class="modern-input @error('location_details') is-invalid @enderror"
                                               value="{{ old('location_details') }}" placeholder="مثال: منطقة المكاتب الإدارية، بالقرب من المدخل">
                                    </div>
                                    @error('location_details')<div class="modern-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== 9. أزرار التحكم ===================== --}}
            <div class="col-12">
                <div class="modern-form-card actions-card">
                    <div class="form-card-body">
                        <div class="form-actions">
                            <a href="{{ route('containers.index') }}" class="action-btn cancel-btn">
                                <i class="fas fa-times-circle"></i>
                                <span>إلغاء</span>
                            </a>
                            <button type="submit" class="action-btn submit-btn" id="submitBtn">
                                <i class="fas fa-save"></i>
                                <span id="submitLabel">حفظ الحاوية</span>
                                <i class="fas fa-arrow-left ms-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    (function() {
        'use strict';

        const hasBathroom = document.getElementById('has_bathroom');
        const hasKitchen = document.getElementById('has_kitchen');
        const bathroomDetails = document.getElementById('bathroomDetails');
        const kitchenDetails = document.getElementById('kitchenDetails');
        const bathroomCard = document.getElementById('bathroomCard');
        const kitchenCard = document.getElementById('kitchenCard');
        const barcodePreview = document.getElementById('barcode_preview');

        // ✅ عناصر التسميات الديناميكية
        const typeRadios = document.querySelectorAll('input[name="container_type"]');
        const pageTitle = document.getElementById('pageTitle');
        const pageDescription = document.getElementById('pageDescription');
        const breadcrumbLabel = document.getElementById('breadcrumbLabel');
        const unitNameLabel = document.getElementById('unitNameLabel');
        const descriptionLabel = document.getElementById('descriptionLabel');
        const submitLabel = document.getElementById('submitLabel');
        const headerIconBadge = document.getElementById('headerIconBadge');
        const basicInfoSubtitle = document.getElementById('basicInfoSubtitle');
        const designSubtitle = document.getElementById('designSubtitle');
        const facilitiesSubtitle = document.getElementById('facilitiesSubtitle');
        const dimensionsSubtitle = document.getElementById('dimensionsSubtitle');
        const extraInfoSubtitle = document.getElementById('extraInfoSubtitle');
        const locationSubtitle = document.getElementById('locationSubtitle');

        function updateFacilityCard(card, checked) {
            if (!card) return;
            if (checked) {
                card.classList.add('checked');
            } else {
                card.classList.remove('checked');
            }
        }

        function toggleBathroom() {
            if (hasBathroom && bathroomDetails) {
                bathroomDetails.style.display = hasBathroom.checked ? 'block' : 'none';
                updateFacilityCard(bathroomCard, hasBathroom.checked);
                if (hasBathroom.checked) {
                    setTimeout(() => {
                        bathroomDetails.scrollIntoView({ behavior: 'smooth', block: 'start', inline: 'nearest' });
                    }, 100);
                }
            }
        }

        function toggleKitchen() {
            if (hasKitchen && kitchenDetails) {
                kitchenDetails.style.display = hasKitchen.checked ? 'block' : 'none';
                updateFacilityCard(kitchenCard, hasKitchen.checked);
                if (hasKitchen.checked) {
                    setTimeout(() => {
                        kitchenDetails.scrollIntoView({ behavior: 'smooth', block: 'start', inline: 'nearest' });
                    }, 100);
                }
            }
        }

        // ✅ دالة تغيير التسميات
        function updateLabels(type) {
            const isTrailer = type === 'trailer';
            
            // تغيير عنوان الصفحة
            if (pageTitle) {
                pageTitle.innerHTML = `
                    ${isTrailer ? 'إضافة تريلة جديدة' : 'إضافة حاوية جديدة'}
                    <span class="live-indicator">
                        <span class="live-dot"></span>
                        نموذج جديد
                    </span>
                `;
            }
            
            // تغيير الوصف
            if (pageDescription) {
                const dateElement = pageDescription.querySelector('.header-date');
                pageDescription.innerHTML = `
                    أضف ${isTrailer ? 'تريلة' : 'حاوية'} جديدة مع جميع التفاصيل الدقيقة
                    <span class="header-divider">•</span>
                    <span class="header-date">${dateElement ? dateElement.textContent : ''}</span>
                `;
            }
            
            // تغيير مسار التنقل
            if (breadcrumbLabel) {
                breadcrumbLabel.textContent = isTrailer ? 'إضافة تريلة جديدة' : 'إضافة حاوية جديدة';
            }
            
            // تغيير اسم الوحدة
            if (unitNameLabel) {
                unitNameLabel.textContent = isTrailer ? 'اسم التريلة' : 'اسم الحاوية';
            }
            
            // تغيير وصف الوحدة
            if (descriptionLabel) {
                descriptionLabel.textContent = isTrailer ? 'وصف التريلة' : 'وصف الحاوية';
            }
            
            // تغيير زر الحفظ
            if (submitLabel) {
                submitLabel.textContent = isTrailer ? 'حفظ التريلة' : 'حفظ الحاوية';
            }
            
            // تغيير أيقونة الرأس
            if (headerIconBadge) {
                headerIconBadge.innerHTML = `<i class="fas ${isTrailer ? 'fa-truck' : 'fa-plus-circle'}"></i>`;
            }
            
            // تغيير النصوص الفرعية
            if (basicInfoSubtitle) {
                basicInfoSubtitle.textContent = isTrailer ? 'البيانات الأساسية للتريلة' : 'البيانات الأساسية للحاوية';
            }
            if (designSubtitle) {
                designSubtitle.textContent = isTrailer ? 'تصنيف التريلة وحالتها' : 'تصنيف الحاوية وحالتها';
            }
            if (facilitiesSubtitle) {
                facilitiesSubtitle.textContent = isTrailer ? 'اختر التجهيزات المتوفرة في التريلة' : 'اختر التجهيزات المتوفرة في الحاوية';
            }
            if (dimensionsSubtitle) {
                dimensionsSubtitle.textContent = isTrailer ? 'الأبعاد الخارجية للتريلة' : 'الأبعاد الخارجية للحاوية';
            }
            if (extraInfoSubtitle) {
                extraInfoSubtitle.textContent = isTrailer ? 'بيانات إضافية عن التريلة' : 'بيانات إضافية عن الحاوية';
            }
            if (locationSubtitle) {
                locationSubtitle.textContent = isTrailer ? 'مكان وضع التريلة في المشروع' : 'مكان وضع الحاوية في المشروع';
            }

            // تغيير عنوان بطاقة المعلومات الأساسية
            const basicInfoTitle = document.getElementById('basicInfoTitle');
            if (basicInfoTitle) {
                basicInfoTitle.textContent = isTrailer ? 'المعلومات الأساسية للتريلة' : 'المعلومات الأساسية';
            }
        }

        // استمع لتغيير نوع الوحدة
        typeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                updateLabels(this.value);
            });
        });

        window.refreshBarcode = async function() {
            if (!barcodePreview) return;
            barcodePreview.value = 'جاري التوليد...';
            const refreshBtn = document.querySelector('.barcode-refresh-btn');
            if (refreshBtn) {
                refreshBtn.disabled = true;
                refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            }
            try {
                const response = await fetch('{{ route("containers.generate-barcode-preview") }}');
                const data = await response.json();
                barcodePreview.value = data.barcode.substring(5);
                const hiddenCodeInput = document.getElementById('barcode_code');
                if (hiddenCodeInput) {
                    hiddenCodeInput.value = data.barcode;
                }
            } catch (error) {
                console.error('خطأ:', error);
                barcodePreview.value = 'غير متاح';
            } finally {
                if (refreshBtn) {
                    refreshBtn.disabled = false;
                    refreshBtn.innerHTML = '<i class="fas fa-sync-alt"></i>';
                }
            }
        };

        if (hasBathroom) hasBathroom.addEventListener('change', toggleBathroom);
        if (hasKitchen) hasKitchen.addEventListener('change', toggleKitchen);

        toggleBathroom();
        toggleKitchen();
        refreshBarcode();
        setInterval(refreshBarcode, 30000);

        // ✅ تطبيق التسميات عند تحميل الصفحة
        const checkedRadio = document.querySelector('input[name="container_type"]:checked');
        if (checkedRadio) {
            updateLabels(checkedRadio.value);
        } else {
            // افتراضي حاوية
            updateLabels('container');
        }

        // تحديث شريط التقدم عند التمرير
        const sections = document.querySelectorAll('.modern-form-card');
        const steps = document.querySelectorAll('.progress-step');
        
        window.addEventListener('scroll', () => {
            let current = 0;
            sections.forEach((section, index) => {
                const rect = section.getBoundingClientRect();
                if (rect.top <= 200) current = index;
            });
            
            steps.forEach((step, index) => {
                if (index <= current && index < steps.length) {
                    step.classList.add('active');
                } else {
                    step.classList.remove('active');
                }
            });
        });
    })();
</script>

<style>
/* ============================================= */
/* ✅ متغيرات الألوان */
/* ============================================= */
.add-container-page {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
    --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --purple-gradient: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    --pink-gradient: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
    --red-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    --dark-gradient: linear-gradient(135deg, #1e293b 0%, #334155 50%, #1e1b4b 100%);
    --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    --card-shadow-hover: 0 12px 40px rgba(0, 0, 0, 0.12);
    --border-color: #e2e8f0;
    --text-primary: #0f172a;
    --text-secondary: #64748b;
    --bg-soft: #f8fafc;
}

/* ============================================= */
/* ✅ رأس الصفحة الزجاجي */
/* ============================================= */
.form-glass-header {
    background: var(--dark-gradient);
    border-radius: 1.5rem;
    padding: 2rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(30, 41, 59, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.form-glass-header::before {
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

.form-glass-header::after {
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

.form-glass-header .row { position: relative; z-index: 2; }

.form-breadcrumb {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    list-style: none;
    padding: 0;
    margin: 0 0 0.75rem 0;
    flex-wrap: wrap;
}

.form-breadcrumb li,
.form-breadcrumb li a {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.2s;
}

.form-breadcrumb li a:hover { color: #fff; }
.form-breadcrumb li.active { color: #fff; font-weight: 600; }
.form-breadcrumb .separator { color: rgba(255, 255, 255, 0.3); font-size: 0.7rem; }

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
    flex-wrap: wrap;
}

.live-indicator {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    background: rgba(102, 126, 234, 0.2);
    color: #a5b4fc;
    padding: 0.2rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.75rem;
    font-weight: 600;
    border: 1px solid rgba(102, 126, 234, 0.3);
}

.live-dot {
    width: 8px;
    height: 8px;
    background: #667eea;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7); }
    50% { box-shadow: 0 0 0 8px rgba(102, 126, 234, 0); }
}

.header-text p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.95rem;
    margin: 0;
}

.header-divider { color: rgba(255, 255, 255, 0.3); margin: 0 0.5rem; }
.header-date { color: rgba(255, 255, 255, 0.9); font-weight: 500; }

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
}

.glass-action-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

/* ============================================= */
/* ✅ شريط التقدم */
/* ============================================= */
.form-progress-card {
    background: #fff;
    border-radius: 1rem;
    padding: 1.25rem;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.progress-steps {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    gap: 0.5rem;
}

.progress-steps::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 40px;
    right: 40px;
    height: 2px;
    background: var(--border-color);
    z-index: 1;
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    position: relative;
    z-index: 2;
    flex: 1;
}

.step-circle {
    width: 40px;
    height: 40px;
    background: #fff;
    border: 2px solid var(--border-color);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-secondary);
    font-size: 0.9rem;
    transition: all 0.3s;
}

.progress-step.active .step-circle {
    background: var(--primary-gradient);
    border-color: transparent;
    color: #fff;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    transform: scale(1.1);
}

.step-label {
    font-size: 0.75rem;
    color: var(--text-secondary);
    font-weight: 500;
    text-align: center;
}

.progress-step.active .step-label {
    color: var(--text-primary);
    font-weight: 600;
}

/* ============================================= */
/* ✅ منتقي نوع الوحدة */
/* ============================================= */
.container-type-selector {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
}

.type-option {
    position: relative;
}

.type-option input[type="radio"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.type-option-label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1rem;
    background: var(--bg-soft);
    border: 2px solid var(--border-color);
    border-radius: 0.875rem;
    cursor: pointer;
    transition: all 0.3s;
    margin: 0;
}

.type-option-label:hover {
    border-color: #667eea;
    background: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.type-option input[type="radio"]:checked + .type-option-label {
    background: #fff;
    border-color: #667eea;
    box-shadow: 0 4px 16px rgba(102, 126, 234, 0.2);
}

.type-option input[type="radio"]:checked + .type-option-label .type-check {
    opacity: 1;
    transform: scale(1);
}

.type-icon {
    width: 44px;
    height: 44px;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.type-info {
    flex: 1;
}

.type-name {
    display: block;
    font-weight: 700;
    font-size: 0.95rem;
    color: var(--text-primary);
}

.type-desc {
    display: block;
    font-size: 0.75rem;
    color: var(--text-secondary);
}

.type-check {
    color: #667eea;
    font-size: 1.1rem;
    opacity: 0;
    transform: scale(0.5);
    transition: all 0.3s;
}

/* ============================================= */
/* ✅ بطاقات النموذج الحديثة */
/* ============================================= */
.modern-form-card {
    background: #fff;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(0, 0, 0, 0.04);
    transition: all 0.3s;
}

.modern-form-card:hover {
    box-shadow: var(--card-shadow-hover);
}

.form-card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem 1.5rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid var(--border-color);
}

.form-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.25rem;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.form-card-title {
    flex: 1;
}

.form-card-title h5 {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-card-title small {
    display: block;
    color: var(--text-secondary);
    font-size: 0.8rem;
    margin-top: 0.15rem;
}

.optional-badge {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
    padding: 0.15rem 0.6rem;
    border-radius: 1rem;
    font-size: 0.7rem;
    font-weight: 600;
    border: 1px solid rgba(102, 126, 234, 0.2);
}

.form-card-badge {
    width: 32px;
    height: 32px;
    background: rgba(102, 126, 234, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
    font-weight: 700;
    font-size: 0.9rem;
    border: 1px solid rgba(102, 126, 234, 0.2);
}

.form-card-body {
    padding: 1.5rem;
}

/* ============================================= */
/* ✅ حقول الإدخال الحديثة */
/* ============================================= */
.modern-input-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.modern-label {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-primary);
}

.modern-label i {
    color: #667eea;
    font-size: 0.8rem;
}

.required-star {
    color: #ef4444;
    margin-right: 0.15rem;
}

.modern-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    right: 1rem;
    width: 36px;
    height: 36px;
    background: rgba(102, 126, 234, 0.1);
    border-radius: 0.625rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
    font-size: 0.85rem;
    z-index: 2;
    pointer-events: none;
}

.modern-input,
.modern-select {
    width: 100%;
    padding: 0.85rem 1rem 0.85rem 3.5rem;
    border: 2px solid var(--border-color);
    border-radius: 0.75rem;
    font-size: 0.9rem;
    outline: none;
    transition: all 0.2s;
    background: #fff;
    color: var(--text-primary);
}

.modern-input:focus,
.modern-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

.modern-textarea {
    resize: vertical;
    min-height: 80px;
    font-family: inherit;
}

.modern-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23667eea' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: left 1rem center;
    padding-left: 2.5rem;
    cursor: pointer;
}

.input-suffix {
    position: absolute;
    left: 1rem;
    color: var(--text-secondary);
    font-size: 0.8rem;
    font-weight: 500;
    pointer-events: none;
}

.modern-input.has-suffix {
    padding-left: 4rem;
}

.input-hint {
    font-size: 0.75rem;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin-top: 0.25rem;
}

.input-hint i {
    color: #667eea;
    font-size: 0.7rem;
}

.modern-error {
    color: #ef4444;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin-top: 0.25rem;
    font-weight: 500;
}

.is-invalid {
    border-color: #ef4444 !important;
}

.is-invalid:focus {
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1) !important;
}

/* ============================================= */
/* ✅ الباركود */
/* ============================================= */
.barcode-wrap {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 0.75rem;
    padding: 0.25rem;
    border: 2px solid var(--border-color);
}

.barcode-wrap:focus-within {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

.barcode-icon {
    position: relative !important;
    right: auto !important;
    margin-right: 0.25rem;
}

.barcode-preview {
    flex: 1;
    border: none !important;
    background: transparent !important;
    font-family: 'Courier New', monospace;
    font-size: 1.25rem !important;
    font-weight: 700;
    color: #667eea !important;
    letter-spacing: 3px;
    text-align: center;
    box-shadow: none !important;
    padding: 0.6rem 0.5rem !important;
}

.barcode-refresh-btn {
    background: var(--primary-gradient);
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 0.625rem;
    color: #fff;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.barcode-refresh-btn:hover {
    transform: rotate(180deg);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

/* ============================================= */
/* ✅ بطاقات التجهيزات */
/* ============================================= */
.facility-toggle-card {
    position: relative;
    transition: all 0.3s;
}

.facility-checkbox {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.facility-card-content {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem;
    background: var(--bg-soft);
    border: 2px solid var(--border-color);
    border-radius: 1rem;
    cursor: pointer;
    transition: all 0.3s;
    height: 100%;
    margin: 0;
}

.facility-card-content:hover {
    border-color: #667eea;
    background: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
}

.facility-checkbox:checked + .facility-card-content {
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    border-color: #10b981;
    box-shadow: 0 8px 20px rgba(16, 185, 129, 0.15);
}

.facility-icon-wrap {
    width: 56px;
    height: 56px;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.5rem;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.facility-info {
    flex: 1;
}

.facility-info h6 {
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
    font-weight: 700;
    color: var(--text-primary);
}

.facility-info p {
    margin: 0;
    font-size: 0.8rem;
    color: var(--text-secondary);
}

.facility-toggle {
    flex-shrink: 0;
}

.toggle-track {
    width: 44px;
    height: 24px;
    background: #cbd5e1;
    border-radius: 12px;
    position: relative;
    transition: all 0.3s;
    display: block;
}

.toggle-thumb {
    position: absolute;
    top: 2px;
    right: 2px;
    width: 20px;
    height: 20px;
    background: #fff;
    border-radius: 50%;
    transition: all 0.3s;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.facility-checkbox:checked + .facility-card-content .toggle-track {
    background: #10b981;
}

.facility-checkbox:checked + .facility-card-content .toggle-thumb {
    right: 22px;
}

/* ============================================= */
/* ✅ بطاقات الحمام والمطبخ */
/* ============================================= */
.bathroom-card {
    border: 2px solid #bae6fd;
}

.bathroom-header {
    background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%) !important;
}

.kitchen-card {
    border: 2px solid #fed7aa;
}

.kitchen-header {
    background: linear-gradient(135deg, #fed7aa 0%, #ffedd5 100%) !important;
}

/* ============================================= */
/* ✅ مجموعة checkboxes الحديثة */
/* ============================================= */
.modern-checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.modern-checkbox-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    background: var(--bg-soft);
    border: 2px solid var(--border-color);
    border-radius: 0.75rem;
    cursor: pointer;
    transition: all 0.2s;
}

.modern-checkbox-item:hover {
    border-color: #667eea;
    background: #fff;
}

.modern-checkbox-item input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.modern-checkbox-item input[type="checkbox"]:checked ~ .checkbox-icon {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.modern-checkbox-item input[type="checkbox"]:checked ~ .checkbox-label {
    color: var(--text-primary);
    font-weight: 600;
}

.modern-checkbox-item:has(input:checked) {
    background: #fff;
    border-color: #10b981;
}

.checkbox-icon {
    width: 36px;
    height: 36px;
    border-radius: 0.625rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 0.9rem;
    flex-shrink: 0;
    transition: all 0.2s;
}

.checkbox-label {
    font-size: 0.85rem;
    color: var(--text-secondary);
    transition: all 0.2s;
}

/* ============================================= */
/* ✅ أزرار الإجراءات */
/* ============================================= */
.actions-card {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
}

.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.action-btn {
    padding: 0.875rem 2rem;
    border-radius: 0.75rem;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.cancel-btn {
    background: #fff;
    color: #ef4444;
    border: 2px solid #fecaca;
}

.cancel-btn:hover {
    background: #fef2f2;
    border-color: #ef4444;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(239, 68, 68, 0.15);
    color: #ef4444;
}

.submit-btn {
    background: var(--primary-gradient);
    color: #fff;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    color: #fff;
}

/* ============================================= */
/* ✅ الشاشات الصغيرة */
/* ============================================= */
@media (max-width: 768px) {
    .form-glass-header { padding: 1.25rem; border-radius: 1rem; }
    .header-content-wrapper { flex-wrap: wrap; gap: 0.75rem; }
    .header-icon-badge { width: 48px; height: 48px; font-size: 1.3rem; }
    .header-text h1 { font-size: 1.25rem; }
    .progress-steps { overflow-x: auto; justify-content: flex-start; padding-bottom: 0.5rem; }
    .progress-step { min-width: 80px; }
    .step-label { font-size: 0.65rem; }
    .step-circle { width: 36px; height: 36px; font-size: 0.8rem; }
    .form-card-header { flex-wrap: wrap; }
    .form-card-body { padding: 1rem; }
    .facility-card-content { flex-wrap: wrap; }
    .form-actions { flex-direction: column; }
    .action-btn { width: 100%; justify-content: center; }
    .container-type-selector { grid-template-columns: 1fr; }
}

/* ============================================= */
/* ✅ تأثيرات حركية */
/* ============================================= */
#bathroomDetails, #kitchenDetails {
    animation: slideDown 0.4s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modern-form-card {
    animation: fadeInUp 0.5s ease-out backwards;
}

.modern-form-card:nth-child(1) { animation-delay: 0.05s; }
.modern-form-card:nth-child(2) { animation-delay: 0.1s; }
.modern-form-card:nth-child(3) { animation-delay: 0.15s; }
.modern-form-card:nth-child(4) { animation-delay: 0.2s; }
.modern-form-card:nth-child(5) { animation-delay: 0.25s; }
.modern-form-card:nth-child(6) { animation-delay: 0.3s; }
.modern-form-card:nth-child(7) { animation-delay: 0.35s; }
.modern-form-card:nth-child(8) { animation-delay: 0.4s; }
.modern-form-card:nth-child(9) { animation-delay: 0.45s; }

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ============================================= */
/* ✅ الطباعة */
/* ============================================= */
@media print {
    .form-glass-header,
    .form-progress-card,
    .glass-action-btn,
    .actions-card {
        display: none !important;
    }
    .modern-form-card {
        box-shadow: none !important;
        border: 1px solid #cbd5e1 !important;
        break-inside: avoid;
    }
}
</style>
@endsection