@extends('layouts.app')

@section('title', 'تعديل الحاوية: ' . $container->name)

@section('content')
<div class="container-fluid py-4">
    {{-- رأس الصفحة --}}
    <div class="page-header bg-white shadow-sm rounded-3 mb-4 p-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('containers.index') }}">الحاويات</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('containers.show', $container) }}">{{ $container->name }}</a></li>
                        <li class="breadcrumb-item active" id="breadcrumbLabel">تعديل الحاوية</li>
                    </ol>
                </nav>
                <h2 class="h4 fw-bold mb-1" id="pageTitle">
                    <i class="fas fa-edit text-warning me-2"></i>
                    تعديل الحاوية: {{ $container->name }}
                </h2>
                <p class="text-muted mb-0" id="pageDescription">تعديل بيانات الحاوية والمواصفات</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('containers.show', $container) }}" class="btn btn-info btn-lg me-2">
                    <i class="fas fa-eye me-2"></i>عرض التفاصيل
                </a>
                <a href="{{ route('containers.index') }}" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-arrow-right me-2"></i>عودة للقائمة
                </a>
            </div>
        </div>
    </div>

    {{-- نموذج تعديل الحاوية --}}
    <form method="POST" action="{{ route('containers.update', $container) }}" id="editContainerForm">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            {{-- ===================== 1. المعلومات الأساسية ===================== --}}
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                    <div class="card-header bg-gradient-primary text-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-box-open me-2"></i><span id="basicInfoTitle">المعلومات الأساسية</span></h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            {{-- ✅ حقل نوع الوحدة (حاوية / تريلة) --}}
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-truck text-primary me-1"></i>
                                    <span id="unitTypeLabel">نوع الوحدة</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="container-type-selector">
                                    <div class="type-option" data-value="container">
                                        <input type="radio" name="container_type" id="type_container" value="container" 
                                               {{ old('container_type', $container->container_type ?? 'container') == 'container' ? 'checked' : '' }}>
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
                                               {{ old('container_type', $container->container_type ?? 'container') == 'trailer' ? 'checked' : '' }}>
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
                                @error('container_type')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-tag text-primary me-1"></i>
                                    <span id="unitNameLabel">اسم الحاوية</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-cube text-primary"></i></span>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $container->name) }}" required>
                                </div>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-barcode text-primary me-1"></i>
                                    <span id="barcodeLabel">الباركود التسلسلي</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white fw-bold">CONT-</span>
                                    <input type="text" name="code" class="form-control fw-bold text-primary fs-5 @error('code') is-invalid @enderror" 
                                           value="{{ old('code', str_replace('CONT-', '', $container->code)) }}" required>
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle me-1"></i>
                                    يجب أن يكون فريداً وغير مكرر (مثال: 000123)
                                </small>
                                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-align-left text-primary me-1"></i>
                                    <span id="descriptionLabel">وصف الحاوية</span>
                                </label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                          rows="3" placeholder="وصف عام للحاوية ووظيفتها...">{{ old('description', $container->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- ===================== 2. النوع والتصميم ===================== --}}
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-light py-3 border-bottom">
                        <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-sliders-h me-2 text-primary"></i><span id="designTitle">النوع والتصميم</span></h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-boxes text-primary me-1"></i>
                                    <span id="useTypeLabel">نوع الاستخدام</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="type" id="containerType" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">اختر النوع</option>
                                    <option value="مكتبي" {{ old('type', $container->type) == 'مكتبي' ? 'selected' : '' }}>📋 مكتبي</option>
                                    <option value="سكني" {{ old('type', $container->type) == 'سكني' ? 'selected' : '' }}>🏠 سكني</option>
                                    <option value="تخزيني" {{ old('type', $container->type) == 'تخزيني' ? 'selected' : '' }}>📦 تخزيني</option>
                                    <option value="مطبخ" {{ old('type', $container->type) == 'مطبخ' ? 'selected' : '' }}>🍳 مطبخ متنقل</option>
                                    <option value="حمام" {{ old('type', $container->type) == 'حمام' ? 'selected' : '' }}>🚿 حمام متنقل</option>
                                    <option value="ورشة" {{ old('type', $container->type) == 'ورشة' ? 'selected' : '' }}>🔧 ورشة عمل</option>
                                    <option value="اجتماعات" {{ old('type', $container->type) == 'اجتماعات' ? 'selected' : '' }}>👥 قاعة اجتماعات</option>
                                    <option value="أخرى" {{ old('type', $container->type) == 'أخرى' ? 'selected' : '' }}>📌 أخرى</option>
                                </select>
                                @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-door-open text-primary me-1"></i>
                                    <span id="roomsLabel">عدد الغرف</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="rooms_count" id="rooms_count" class="form-select @error('rooms_count') is-invalid @enderror" required>
                                    <option value="1" {{ old('rooms_count', $container->rooms_count) == 1 ? 'selected' : '' }}>🛏️ غرفة واحدة</option>
                                    <option value="2" {{ old('rooms_count', $container->rooms_count) == 2 ? 'selected' : '' }}>🛏️🛏️ غرفتين</option>
                                    <option value="3" {{ old('rooms_count', $container->rooms_count) == 3 ? 'selected' : '' }}>🛏️🛏️🛏️ ثلاث غرف</option>
                                    <option value="4" {{ old('rooms_count', $container->rooms_count) == 4 ? 'selected' : '' }}>🛏️🛏️🛏️🛏️ أربع غرف</option>
                                    <option value="5" {{ old('rooms_count', $container->rooms_count) == 5 ? 'selected' : '' }}>🏢 خمس غرف أو أكثر</option>
                                </select>
                                @error('rooms_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-chart-line text-primary me-1"></i>
                                    <span id="statusLabel">الحالة</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status', $container->status) == 'active' ? 'selected' : '' }}>✅ نشط</option>
                                    <option value="inactive" {{ old('status', $container->status) == 'inactive' ? 'selected' : '' }}>⭕ غير نشط</option>
                                    <option value="maintenance" {{ old('status', $container->status) == 'maintenance' ? 'selected' : '' }}>🔧 تحت الصيانة</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- ===================== 3. التجهيزات الأساسية ===================== --}}
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-light py-3 border-bottom">
                        <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-tools me-2 text-primary"></i><span id="facilitiesTitle">التجهيزات الأساسية</span></h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card border-2 rounded-3 h-100 facility-card" id="bathroomCard">
                                    <div class="card-body p-4">
                                        <div class="form-check form-switch d-flex align-items-center justify-content-between">
                                            <div>
                                                <input class="form-check-input me-3" type="checkbox" name="has_bathroom" id="has_bathroom" 
                                                       value="1" {{ old('has_bathroom', $container->has_bathroom) ? 'checked' : '' }} style="transform: scale(1.2);">
                                                <label class="form-check-label fw-bold h5 mb-0" for="has_bathroom">
                                                    <i class="fas fa-bath text-primary me-2"></i><span id="bathroomLabel">يحتوي على حمام</span>
                                                </label>
                                                <div class="mt-2">
                                                    <small class="text-muted">
                                                        <i class="fas fa-water me-1"></i>حمام متكامل مع جميع التجهيزات
                                                    </small>
                                                </div>
                                            </div>
                                            <i class="fas fa-toilet fa-2x text-muted opacity-50"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-2 rounded-3 h-100 facility-card" id="kitchenCard">
                                    <div class="card-body p-4">
                                        <div class="form-check form-switch d-flex align-items-center justify-content-between">
                                            <div>
                                                <input class="form-check-input me-3" type="checkbox" name="has_kitchen" id="has_kitchen" 
                                                       value="1" {{ old('has_kitchen', $container->has_kitchen) ? 'checked' : '' }} style="transform: scale(1.2);">
                                                <label class="form-check-label fw-bold h5 mb-0" for="has_kitchen">
                                                    <i class="fas fa-utensils text-primary me-2"></i><span id="kitchenLabel">يحتوي على مطبخ</span>
                                                </label>
                                                <div class="mt-2">
                                                    <small class="text-muted">
                                                        <i class="fas fa-fire me-1"></i>مطبخ مجهز بكامل المستلزمات
                                                    </small>
                                                </div>
                                            </div>
                                            <i class="fas fa-kitchen-set fa-2x text-muted opacity-50"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- ===================== 4. تفاصيل الحمام ===================== --}}
            <div class="col-12" id="bathroomDetails" style="display: {{ old('has_bathroom', $container->has_bathroom) ? 'block' : 'none' }};">
                <div class="card shadow-sm border-0 rounded-3 bg-gradient-bathroom">
                    <div class="card-header bg-gradient-info text-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-bath me-2"></i><span id="bathroomDetailsTitle">تفاصيل الحمام</span></h6>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $bathroomType = $container->getSpecification('حمام_نوع');
                            $showerType = $container->getSpecification('حمام_دش');
                            $heatingType = $container->getSpecification('حمام_تسخين');
                            $plumbingStatus = $container->getSpecification('حمام_حالة');
                            $lastMaintenance = $container->getSpecification('حمام_صيانة');
                            $bathroomNotes = $container->getSpecification('حمام_ملاحظات');
                        @endphp
                        
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-water text-primary me-1"></i>
                                    <span id="bathroomTypeLabel">نوع الحمام</span>
                                </label>
                                <select name="bathroom_type" class="form-select">
                                    <option value="كامل" {{ old('bathroom_type', $bathroomType) == 'كامل' ? 'selected' : '' }}>🚿 كامل (دش + مرحاض)</option>
                                    <option value="نصف" {{ old('bathroom_type', $bathroomType) == 'نصف' ? 'selected' : '' }}>🚽 نصف حمام (مرحاض فقط)</option>
                                    <option value="دش_فقط" {{ old('bathroom_type', $bathroomType) == 'دش_فقط' ? 'selected' : '' }}>💧 دش فقط</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-shower text-primary me-1"></i>
                                    <span id="showerTypeLabel">نوع الدش</span>
                                </label>
                                <select name="bathroom_shower_type" class="form-select">
                                    <option value="عادي" {{ old('bathroom_shower_type', $showerType) == 'عادي' ? 'selected' : '' }}>🚿 عادي</option>
                                    <option value="مسطر" {{ old('bathroom_shower_type', $showerType) == 'مسطر' ? 'selected' : '' }}>📏 مسطر</option>
                                    <option value="ساونا" {{ old('bathroom_shower_type', $showerType) == 'ساونا' ? 'selected' : '' }}>🧖 ساونا</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-temperature-high text-primary me-1"></i>
                                    <span id="heatingTypeLabel">نوع التسخين</span>
                                </label>
                                <select name="bathroom_heating_type" class="form-select">
                                    <option value="كهرباء" {{ old('bathroom_heating_type', $heatingType) == 'كهرباء' ? 'selected' : '' }}>⚡ كهرباء</option>
                                    <option value="غاز" {{ old('bathroom_heating_type', $heatingType) == 'غاز' ? 'selected' : '' }}>🔥 غاز</option>
                                    <option value="شمسي" {{ old('bathroom_heating_type', $heatingType) == 'شمسي' ? 'selected' : '' }}>☀️ شمسي</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-wrench text-primary me-1"></i>
                                    <span id="plumbingLabel">حالة السباكة</span>
                                </label>
                                <select name="bathroom_plumbing_status" class="form-select">
                                    <option value="جيدة" {{ old('bathroom_plumbing_status', $plumbingStatus) == 'جيدة' ? 'selected' : '' }}>✅ جيدة</option>
                                    <option value="متوسطة" {{ old('bathroom_plumbing_status', $plumbingStatus) == 'متوسطة' ? 'selected' : '' }}>⚠️ متوسطة</option>
                                    <option value="بحاجة_صيانة" {{ old('bathroom_plumbing_status', $plumbingStatus) == 'بحاجة_صيانة' ? 'selected' : '' }}>🔧 بحاجة صيانة</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-calendar-alt text-primary me-1"></i>
                                    <span id="maintenanceLabel">تاريخ آخر صيانة</span>
                                </label>
                                <input type="date" name="bathroom_last_maintenance" class="form-control" 
                                       value="{{ old('bathroom_last_maintenance', $lastMaintenance) }}">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-sticky-note text-primary me-1"></i>
                                    <span id="bathroomNotesLabel">ملاحظات الحمام</span>
                                </label>
                                <textarea name="bathroom_notes" class="form-control" rows="3" 
                                          placeholder="ملاحظات خاصة بالحمام...">{{ old('bathroom_notes', $bathroomNotes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- ===================== 5. تفاصيل المطبخ ===================== --}}
            <div class="col-12" id="kitchenDetails" style="display: {{ old('has_kitchen', $container->has_kitchen) ? 'block' : 'none' }};">
                <div class="card shadow-sm border-0 rounded-3 bg-gradient-kitchen">
                    <div class="card-header bg-gradient-warning text-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-utensils me-2"></i><span id="kitchenDetailsTitle">تفاصيل المطبخ</span></h6>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $kitchenType = $container->getSpecification('مطبخ_نوع');
                            $stoveEyes = $container->getSpecification('مطبخ_عيون');
                            $fuelType = $container->getSpecification('مطبخ_وقود');
                            $hasRefrigerator = $container->getSpecification('مطبخ_ثلاجة');
                            $hasMicrowave = $container->getSpecification('مطبخ_مايكروويف');
                            $hasDishwasher = $container->getSpecification('مطبخ_غسالة');
                            $cabinets = $container->getSpecification('مطبخ_خزائن');
                            $kitchenCondition = $container->getSpecification('مطبخ_حالة');
                            $kitchenNotes = $container->getSpecification('مطبخ_ملاحظات');
                        @endphp
                        
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-kitchen-set text-primary me-1"></i>
                                    <span id="kitchenTypeLabel">نوع المطبخ</span>
                                </label>
                                <select name="kitchen_type" class="form-select">
                                    <option value="كامل" {{ old('kitchen_type', $kitchenType) == 'كامل' ? 'selected' : '' }}>🍳 كامل التجهيز</option>
                                    <option value="بسيط" {{ old('kitchen_type', $kitchenType) == 'بسيط' ? 'selected' : '' }}>🥪 بسيط</option>
                                    <option value="صغير" {{ old('kitchen_type', $kitchenType) == 'صغير' ? 'selected' : '' }}>🍽️ صغير</option>
                                    <option value="مدمج" {{ old('kitchen_type', $kitchenType) == 'مدمج' ? 'selected' : '' }}>🔄 مدمج</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-fire text-primary me-1"></i>
                                    <span id="stoveEyesLabel">عدد عيون الموقد</span>
                                </label>
                                <input type="number" name="kitchen_stove_eyes" class="form-control" 
                                       min="1" max="6" value="{{ old('kitchen_stove_eyes', $stoveEyes) ?? 2 }}">
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-gas-pump text-primary me-1"></i>
                                    <span id="fuelTypeLabel">نوع الوقود</span>
                                </label>
                                <select name="kitchen_fuel_type" class="form-select">
                                    <option value="غاز" {{ old('kitchen_fuel_type', $fuelType) == 'غاز' ? 'selected' : '' }}>🔥 غاز</option>
                                    <option value="كهرباء" {{ old('kitchen_fuel_type', $fuelType) == 'كهرباء' ? 'selected' : '' }}>⚡ كهرباء</option>
                                    <option value="سولار" {{ old('kitchen_fuel_type', $fuelType) == 'سولار' ? 'selected' : '' }}>⛽ سولار</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-microchip text-primary me-1"></i>
                                    <span id="equipmentLabel">تجهيزات المطبخ</span>
                                </label>
                                <div class="form-check">
                                    <input type="checkbox" name="kitchen_has_refrigerator" id="kitchen_has_refrigerator" 
                                           value="1" class="form-check-input" {{ old('kitchen_has_refrigerator', $hasRefrigerator == 'نعم') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="kitchen_has_refrigerator">
                                        <i class="fas fa-thermometer-half text-info me-1"></i>يحتوي على ثلاجة
                                    </label>
                                </div>
                                <div class="form-check mt-2">
                                    <input type="checkbox" name="kitchen_has_microwave" id="kitchen_has_microwave" 
                                           value="1" class="form-check-input" {{ old('kitchen_has_microwave', $hasMicrowave == 'نعم') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="kitchen_has_microwave">
                                        <i class="fas fa-bolt text-warning me-1"></i>يحتوي على مايكروويف
                                    </label>
                                </div>
                                <div class="form-check mt-2">
                                    <input type="checkbox" name="kitchen_has_dishwasher" id="kitchen_has_dishwasher" 
                                           value="1" class="form-check-input" {{ old('kitchen_has_dishwasher', $hasDishwasher == 'نعم') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="kitchen_has_dishwasher">
                                        <i class="fas fa-soap text-success me-1"></i>يحتوي على غسالة أطباق
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-cubes text-primary me-1"></i>
                                    <span id="cabinetsLabel">خزائن المطبخ</span>
                                </label>
                                <div class="input-group mb-3">
                                    <input type="number" name="kitchen_cabinets" class="form-control" 
                                           min="0" value="{{ old('kitchen_cabinets', $cabinets) ?? 4 }}">
                                    <span class="input-group-text"><i class="fas fa-cube"></i> خزانة</span>
                                </div>
                                
                                <label class="form-label fw-medium">
                                    <i class="fas fa-clipboard-list text-primary me-1"></i>
                                    <span id="kitchenConditionLabel">حالة المطبخ</span>
                                </label>
                                <select name="kitchen_condition" class="form-select">
                                    <option value="جيد" {{ old('kitchen_condition', $kitchenCondition) == 'جيد' ? 'selected' : '' }}>✅ جيد</option>
                                    <option value="متوسط" {{ old('kitchen_condition', $kitchenCondition) == 'متوسط' ? 'selected' : '' }}>⚠️ متوسط</option>
                                    <option value="بحاجة_ترميم" {{ old('kitchen_condition', $kitchenCondition) == 'بحاجة_ترميم' ? 'selected' : '' }}>🔨 بحاجة ترميم</option>
                                </select>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-sticky-note text-primary me-1"></i>
                                    <span id="kitchenNotesLabel">ملاحظات المطبخ</span>
                                </label>
                                <textarea name="kitchen_notes" class="form-control" rows="3" 
                                          placeholder="ملاحظات خاصة بالمطبخ...">{{ old('kitchen_notes', $kitchenNotes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- ===================== 6. المقاسات ===================== --}}
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-light py-3 border-bottom">
                        <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-ruler-combined me-2 text-primary"></i><span id="dimensionsTitle">المقاسات (اختياري)</span></h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-arrows-alt-h text-primary me-1"></i>
                                    <span id="lengthLabel">الطول (متر)</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="length" 
                                           class="form-control @error('length') is-invalid @enderror" 
                                           value="{{ old('length', $container->length) }}" placeholder="0.00">
                                    <span class="input-group-text"><i class="fas fa-ruler"></i> متر</span>
                                </div>
                                <small class="text-muted" id="lengthHint">الطول الخارجي للحاوية</small>
                                @error('length')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-arrows-alt-v text-primary me-1"></i>
                                    <span id="widthLabel">العرض (متر)</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="width" 
                                           class="form-control @error('width') is-invalid @enderror" 
                                           value="{{ old('width', $container->width) }}" placeholder="0.00">
                                    <span class="input-group-text"><i class="fas fa-ruler"></i> متر</span>
                                </div>
                                <small class="text-muted" id="widthHint">العرض الخارجي للحاوية</small>
                                @error('width')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-arrows-alt text-primary me-1"></i>
                                    <span id="heightLabel">الارتفاع (متر)</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="height" 
                                           class="form-control @error('height') is-invalid @enderror" 
                                           value="{{ old('height', $container->height) }}" placeholder="0.00">
                                    <span class="input-group-text"><i class="fas fa-ruler"></i> متر</span>
                                </div>
                                <small class="text-muted" id="heightHint">الارتفاع الخارجي للحاوية</small>
                                @error('height')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- ===================== 7. معلومات إضافية ===================== --}}
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-light py-3 border-bottom">
                        <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-info-circle me-2 text-primary"></i><span id="extraInfoTitle">معلومات إضافية</span></h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-industry text-primary me-1"></i>
                                    <span id="manufacturerLabel">الشركة المصنعة</span>
                                </label>
                                <input type="text" name="manufacturer" 
                                       class="form-control @error('manufacturer') is-invalid @enderror" 
                                       value="{{ old('manufacturer', $container->manufacturer) }}" 
                                       placeholder="اسم الشركة المصنعة">
                                @error('manufacturer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-cube text-primary me-1"></i>
                                    <span id="materialLabel">مادة الصنع</span>
                                </label>
                                <select name="material" class="form-select @error('material') is-invalid @enderror">
                                    <option value="">اختر مادة الصنع</option>
                                    <option value="حديد" {{ old('material', $container->material) == 'حديد' ? 'selected' : '' }}>⚙️ حديد</option>
                                    <option value="ألمنيوم" {{ old('material', $container->material) == 'ألمنيوم' ? 'selected' : '' }}>🔩 ألمنيوم</option>
                                    <option value="خشب" {{ old('material', $container->material) == 'خشب' ? 'selected' : '' }}>🪵 خشب</option>
                                    <option value="بلاستيك" {{ old('material', $container->material) == 'بلاستيك' ? 'selected' : '' }}>🧴 بلاستيك</option>
                                    <option value="معدني مسبق التصنيع" {{ old('material', $container->material) == 'معدني مسبق التصنيع' ? 'selected' : '' }}>🏭 معدني مسبق التصنيع</option>
                                    <option value="أخرى" {{ old('material', $container->material) == 'أخرى' ? 'selected' : '' }}>📌 أخرى</option>
                                </select>
                                @error('material')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-weight-hanging text-primary me-1"></i>
                                    <span id="weightLabel">الوزن (طن)</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="weight" 
                                           class="form-control @error('weight') is-invalid @enderror" 
                                           value="{{ old('weight', $container->weight) }}" placeholder="0.00">
                                    <span class="input-group-text"><i class="fas fa-weight-hanging"></i> طن</span>
                                </div>
                                @error('weight')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-sticky-note text-primary me-1"></i>
                                    <span id="additionalNotesLabel">ملاحظات إضافية</span>
                                </label>
                                <textarea name="additional_notes" class="form-control" rows="3"
                                          placeholder="أي ملاحظات إضافية عن الحاوية...">{{ old('additional_notes', $container->additional_notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- ===================== 8. أزرار التحكم ===================== --}}
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3 bg-white">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between flex-wrap gap-3">
                            <a href="{{ route('containers.show', $container) }}" class="btn btn-outline-danger btn-lg px-5">
                                <i class="fas fa-times-circle me-2"></i><span id="cancelLabel">إلغاء</span>
                            </a>
                            <button type="submit" class="btn btn-warning btn-lg px-5" id="submitBtn">
                                <i class="fas fa-save me-2"></i><span id="submitLabel">حفظ التعديلات</span>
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

        // عناصر DOM
        const hasBathroom = document.getElementById('has_bathroom');
        const hasKitchen = document.getElementById('has_kitchen');
        const bathroomDetails = document.getElementById('bathroomDetails');
        const kitchenDetails = document.getElementById('kitchenDetails');
        const bathroomCard = document.getElementById('bathroomCard');
        const kitchenCard = document.getElementById('kitchenCard');
        const typeRadios = document.querySelectorAll('input[name="container_type"]');
        
        // ✅ دالة تغيير التسميات حسب نوع الوحدة
        function updateLabels(type) {
            const isTrailer = type === 'trailer';
            const unitType = isTrailer ? 'التريلة' : 'الحاوية';
            const unitName = isTrailer ? 'تريلة' : 'حاوية';
            
            // عنوان الصفحة
            const pageTitle = document.getElementById('pageTitle');
            if (pageTitle) {
                pageTitle.innerHTML = `
                    <i class="fas fa-edit text-warning me-2"></i>
                    تعديل ${unitType}: {{ $container->name }}
                `;
            }
            
            // وصف الصفحة
            const pageDescription = document.getElementById('pageDescription');
            if (pageDescription) {
                pageDescription.textContent = `تعديل بيانات ${unitType} والمواصفات`;
            }
            
            // مسار التنقل
            const breadcrumbLabel = document.getElementById('breadcrumbLabel');
            if (breadcrumbLabel) {
                breadcrumbLabel.textContent = `تعديل ${unitType}`;
            }
            
            // المعلومات الأساسية
            const basicInfoTitle = document.querySelector('#basicInfoTitle');
            if (basicInfoTitle) {
                basicInfoTitle.textContent = `المعلومات الأساسية لـ${unitType}`;
            }
            
            const unitTypeLabel = document.getElementById('unitTypeLabel');
            if (unitTypeLabel) {
                unitTypeLabel.textContent = 'نوع الوحدة';
            }
            
            const unitNameLabel = document.getElementById('unitNameLabel');
            if (unitNameLabel) {
                unitNameLabel.textContent = `اسم ${unitType}`;
            }
            
            const descriptionLabel = document.getElementById('descriptionLabel');
            if (descriptionLabel) {
                descriptionLabel.textContent = `وصف ${unitType}`;
            }
            
            // النوع والتصميم
            const designTitle = document.getElementById('designTitle');
            if (designTitle) {
                designTitle.textContent = `النوع والتصميم لـ${unitType}`;
            }
            
            // التجهيزات
            const facilitiesTitle = document.getElementById('facilitiesTitle');
            if (facilitiesTitle) {
                facilitiesTitle.textContent = `التجهيزات الأساسية لـ${unitType}`;
            }
            
            // المقاسات
            const dimensionsTitle = document.getElementById('dimensionsTitle');
            if (dimensionsTitle) {
                dimensionsTitle.textContent = `المقاسات (اختياري) لـ${unitType}`;
            }
            
            const lengthHint = document.getElementById('lengthHint');
            if (lengthHint) {
                lengthHint.textContent = `الطول الخارجي لـ${unitType}`;
            }
            
            const widthHint = document.getElementById('widthHint');
            if (widthHint) {
                widthHint.textContent = `العرض الخارجي لـ${unitType}`;
            }
            
            const heightHint = document.getElementById('heightHint');
            if (heightHint) {
                heightHint.textContent = `الارتفاع الخارجي لـ${unitType}`;
            }
            
            // معلومات إضافية
            const extraInfoTitle = document.getElementById('extraInfoTitle');
            if (extraInfoTitle) {
                extraInfoTitle.textContent = `معلومات إضافية عن ${unitType}`;
            }
            
            const additionalNotesLabel = document.getElementById('additionalNotesLabel');
            if (additionalNotesLabel) {
                additionalNotesLabel.textContent = `ملاحظات إضافية عن ${unitType}`;
            }
            
            // زر الحفظ
            const submitLabel = document.getElementById('submitLabel');
            if (submitLabel) {
                submitLabel.textContent = `حفظ التعديلات لـ${unitType}`;
            }
        }
        
        // تحديث تظليل بطاقة الحمام
        function updateBathroomCardHighlight() {
            if (hasBathroom && bathroomCard) {
                if (hasBathroom.checked) {
                    bathroomCard.classList.add('bg-success', 'bg-opacity-10', 'border-success');
                    bathroomCard.classList.remove('border-secondary');
                } else {
                    bathroomCard.classList.remove('bg-success', 'bg-opacity-10', 'border-success');
                    bathroomCard.classList.add('border-secondary');
                }
            }
        }
        
        // تحديث تظليل بطاقة المطبخ
        function updateKitchenCardHighlight() {
            if (hasKitchen && kitchenCard) {
                if (hasKitchen.checked) {
                    kitchenCard.classList.add('bg-success', 'bg-opacity-10', 'border-success');
                    kitchenCard.classList.remove('border-secondary');
                } else {
                    kitchenCard.classList.remove('bg-success', 'bg-opacity-10', 'border-success');
                    kitchenCard.classList.add('border-secondary');
                }
            }
        }
        
        // تبديل ظهور تفاصيل الحمام
        function toggleBathroom() {
            if (hasBathroom && bathroomDetails) {
                bathroomDetails.style.display = hasBathroom.checked ? 'block' : 'none';
                updateBathroomCardHighlight();
                
                if (hasBathroom.checked) {
                    setTimeout(() => {
                        bathroomDetails.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 100);
                }
            }
        }
        
        // تبديل ظهور تفاصيل المطبخ
        function toggleKitchen() {
            if (hasKitchen && kitchenDetails) {
                kitchenDetails.style.display = hasKitchen.checked ? 'block' : 'none';
                updateKitchenCardHighlight();
                
                if (hasKitchen.checked) {
                    setTimeout(() => {
                        kitchenDetails.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 100);
                }
            }
        }
        
        // التحقق من صحة النموذج
        function validateForm() {
            const form = document.getElementById('editContainerForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const codeInput = document.querySelector('input[name="code"]');
                    if (codeInput) {
                        let codeValue = codeInput.value.trim();
                        if (codeValue && !codeValue.startsWith('CONT-')) {
                            codeInput.value = 'CONT-' + codeValue;
                        }
                    }
                    return true;
                });
            }
        }
        
        // استمع لتغيير نوع الوحدة
        typeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                updateLabels(this.value);
            });
        });
        
        // إضافة مستمعات الأحداث
        if (hasBathroom) {
            hasBathroom.addEventListener('change', toggleBathroom);
        }
        if (hasKitchen) {
            hasKitchen.addEventListener('change', toggleKitchen);
        }
        
        // تهيئة الحالة الأولية
        updateBathroomCardHighlight();
        updateKitchenCardHighlight();
        validateForm();
        
        // ✅ تطبيق التسميات عند تحميل الصفحة
        const checkedRadio = document.querySelector('input[name="container_type"]:checked');
        if (checkedRadio) {
            updateLabels(checkedRadio.value);
        } else {
            // افتراضي حاوية
            updateLabels('container');
        }
    })();
</script>

<style>
    /* التدرجات اللونية */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    
    .bg-gradient-warning {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }
    
    .bg-gradient-bathroom {
        background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
    }
    
    .bg-gradient-kitchen {
        background: linear-gradient(135deg, #fed7aa 0%, #ffedd5 100%);
    }
    
    /* ✅ منتقي نوع الوحدة */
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
        background: #f8fafc;
        border: 2px solid #dee2e6;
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
        color: #0f172a;
    }
    
    .type-desc {
        display: block;
        font-size: 0.75rem;
        color: #64748b;
    }
    
    .type-check {
        color: #667eea;
        font-size: 1.1rem;
        opacity: 0;
        transform: scale(0.5);
        transition: all 0.3s;
    }
    
    /* تنسيق البطاقات */
    .facility-card {
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-color: #dee2e6 !important;
    }
    
    .facility-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .facility-card.bg-success {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%) !important;
        border-color: #10b981 !important;
    }
    
    /* تأثيرات الحقول */
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    /* تنسيق البطاقات الداخلية */
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;
    }
    
    /* تنسيق الحقول المطلوبة */
    .form-label i {
        width: 20px;
    }
    
    /* تنسيق التبديل */
    .form-switch .form-check-input {
        width: 3em;
        height: 1.5em;
        cursor: pointer;
    }
    
    .form-switch .form-check-input:checked {
        background-color: #10b981;
        border-color: #10b981;
    }
    
    /* تنسيق الإدخالات */
    .input-group-text {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
    }
    
    /* تنسيق الأزرار */
    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
    }
    
    /* تأثيرات حركية للأقسام المخفية */
    #bathroomDetails, #kitchenDetails {
        transition: all 0.4s ease-in-out;
        animation: slideDown 0.3s ease-out;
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
    
    /* تنسيق الشاشات الصغيرة */
    @media (max-width: 768px) {
        .page-header .text-lg-end {
            text-align: start !important;
            margin-top: 1rem;
        }
        
        .btn-lg {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        .facility-card .form-check {
            flex-direction: column;
            text-align: center;
        }
        
        .container-type-selector {
            grid-template-columns: 1fr;
        }
    }
    
    /* تنسيق شريط التمرير */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>
@endsection