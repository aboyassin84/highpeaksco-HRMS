@extends('layouts.app')

@section('title', 'إضافة محتوى جديد')

@section('content')
<div class="container-fluid">
    <!-- رأس الصفحة -->
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('containers.index') }}"><i class="fas fa-boxes me-1"></i>الحاويات</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('containers.show', $container) }}"><i class="fas fa-box me-1"></i>{{ $container->name }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('containers.contents.index', $container) }}"><i class="fas fa-list me-1"></i>المحتويات</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-plus-circle me-1"></i>إضافة محتوى جديد
                        </li>
                    </ol>
                </nav>
                <h1 class="mb-0">
                    <i class="fas fa-plus-circle text-primary me-2"></i>
                    إضافة محتوى جديد
                </h1>
                <p class="text-muted mb-0">إضافة عنصر جديد للحاوية "{{ $container->name }}"</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('containers.contents.index', $container) }}" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-arrow-right me-2"></i>عودة للقائمة
                </a>
            </div>
        </div>
    </div>

    <!-- رسالة إذا كان نسخاً - محسّنة -->
    @if($duplicateContent)
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" style="border-right: 5px solid #198754;">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="fas fa-copy fa-2x text-success"></i>
                    </div>
                    <div>
                        <h5 class="mb-1 fw-bold">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            تم تحميل بيانات العنصر للنسخ!
                        </h5>
                        <p class="mb-0">
                            تم نسخ البيانات من "<strong class="text-primary">{{ $duplicateContent->name }}</strong>".
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-barcode me-1"></i>
                                تم توليد <strong>باركود جديد</strong> للمحتوى المنسوخ. 
                                يمكنك تعديل أي حقل قبل الحفظ.
                            </small>
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-lg border-0">
                <div class="card-header py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h6 class="m-0 fw-bold text-white">
                        <i class="fas fa-info-circle me-2"></i>بيانات المحتوى الجديد
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('containers.contents.store', $container) }}" enctype="multipart/form-data" id="contentForm">
                        @csrf
                        
                        <!-- حقل مخفي للإشارة أن هذا نسخ -->
                        @if($duplicateContent)
                        <input type="hidden" name="is_duplicate" value="1">
                        <input type="hidden" name="original_content_id" value="{{ $duplicateContent->id }}">
                        @endif
                        
                        <!-- معلومات أساسية -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="section-title d-flex align-items-center mb-3">
                                    <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-2 me-2">
                                        <i class="fas fa-box text-primary"></i>
                                    </div>
                                    <h5 class="text-primary mb-0 fw-bold">المعلومات الأساسية</h5>
                                    <div class="flex-grow-1 ms-3">
                                        <hr class="text-primary opacity-25">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-tag text-primary me-1"></i>
                                    اسم المحتوى <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-cube text-primary"></i></span>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ $duplicateContent ? $duplicateContent->name . ' (نسخة)' : old('name') }}" 
                                           required placeholder="مثال: كمبيوتر مكتبي، كرسي، طابعة...">
                                </div>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-folder text-primary me-1"></i>
                                    الفئة <span class="text-danger">*</span>
                                </label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                    <option value="">اختر الفئة</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ ($duplicateContent && $duplicateContent->category_id == $category->id) ? 'selected' : (old('category_id') == $category->id ? 'selected' : '') }}>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-sort-amount-up text-primary me-1"></i>
                                    الكمية <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-hashtag"></i></span>
                                    <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                           value="{{ $duplicateContent ? $duplicateContent->quantity : old('quantity', 1) }}" 
                                           min="1" required>
                                </div>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-ruler text-primary me-1"></i>
                                    الوحدة
                                </label>
                                <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror" 
                                       value="{{ $duplicateContent ? $duplicateContent->unit : old('unit', 'قطعة') }}" 
                                       placeholder="مثال: قطعة، مجموعة، علبة...">
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-clipboard-check text-primary me-1"></i>
                                    حالة العنصر
                                </label>
                                <select name="condition" class="form-select @error('condition') is-invalid @enderror">
                                    <option value="جديد" {{ ($duplicateContent && $duplicateContent->condition == 'جديد') ? 'selected' : (old('condition') == 'جديد' ? 'selected' : '') }}>
                                        <i class="fas fa-star text-success"></i> جديد
                                    </option>
                                    <option value="مستعمل" {{ ($duplicateContent && $duplicateContent->condition == 'مستعمل') ? 'selected' : (old('condition') == 'مستعمل' ? 'selected' : '') }}>
                                        <i class="fas fa-sync text-warning"></i> مستعمل
                                    </option>
                                    <option value="بحاجة_صيانة" {{ ($duplicateContent && $duplicateContent->condition == 'بحاجة_صيانة') ? 'selected' : (old('condition') == 'بحاجة_صيانة' ? 'selected' : '') }}>
                                        <i class="fas fa-tools text-danger"></i> بحاجة صيانة
                                    </option>
                                    <option value="تالف" {{ ($duplicateContent && $duplicateContent->condition == 'تالف') ? 'selected' : (old('condition') == 'تالف' ? 'selected' : '') }}>
                                        <i class="fas fa-times-circle text-danger"></i> تالف
                                    </option>
                                </select>
                                @error('condition')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-align-left text-primary me-1"></i>
                                    المواصفات
                                </label>
                                <textarea name="specifications" class="form-control @error('specifications') is-invalid @enderror" 
                                          rows="3" placeholder="وصف تفصيلي للمحتوى ومواصفاته">{{ $duplicateContent ? $duplicateContent->specifications : old('specifications') }}</textarea>
                                @error('specifications')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- معلومات إضافية -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="section-title d-flex align-items-center mb-3">
                                    <div class="icon-wrapper bg-info bg-opacity-10 rounded-circle p-2 me-2">
                                        <i class="fas fa-info-circle text-info"></i>
                                    </div>
                                    <h5 class="text-info mb-0 fw-bold">معلومات إضافية</h5>
                                    <div class="flex-grow-1 ms-3">
                                        <hr class="text-info opacity-25">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-barcode text-primary me-1"></i>
                                    الرقم التسلسلي <small class="text-muted">(اختياري)</small>
                                </label>
                                <input type="text" name="serial_number" class="form-control @error('serial_number') is-invalid @enderror" 
                                       value="{{ old('serial_number') }}" 
                                       placeholder="اترك فارغاً إذا لم يكن متوفراً">
                                @error('serial_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted"><i class="fas fa-info-circle me-1"></i>للمحتويات الجديدة، سيتم ترك هذا الحقل فارغاً</small>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-microchip text-primary me-1"></i>
                                    الموديل
                                </label>
                                <input type="text" name="model" class="form-control @error('model') is-invalid @enderror" 
                                       value="{{ $duplicateContent ? $duplicateContent->model : old('model') }}" 
                                       placeholder="رقم أو اسم الموديل">
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-building text-primary me-1"></i>
                                    العلامة التجارية
                                </label>
                                <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror" 
                                       value="{{ $duplicateContent ? $duplicateContent->brand : old('brand') }}" 
                                       placeholder="اسم الشركة المصنعة">
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-calendar-alt text-primary me-1"></i>
                                    تاريخ الشراء
                                </label>
                                <input type="date" name="purchase_date" class="form-control @error('purchase_date') is-invalid @enderror" 
                                       value="{{ $duplicateContent && $duplicateContent->purchase_date ? $duplicateContent->purchase_date->format('Y-m-d') : old('purchase_date') }}">
                                @error('purchase_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-map-pin text-primary me-1"></i>
                                    موقع التخزين داخل الحاوية
                                </label>
                                <input type="text" name="location_in_container" class="form-control @error('location_in_container') is-invalid @enderror" 
                                       value="{{ $duplicateContent ? $duplicateContent->location_in_container : old('location_in_container') }}" 
                                       placeholder="مثال: الرف العلوي، الخزانة اليمنى...">
                                @error('location_in_container')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- القيمة المالية -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="section-title d-flex align-items-center mb-3">
                                    <div class="icon-wrapper bg-success bg-opacity-10 rounded-circle p-2 me-2">
                                        <i class="fas fa-money-bill-wave text-success"></i>
                                    </div>
                                    <h5 class="text-success mb-0 fw-bold">القيمة المالية</h5>
                                    <div class="flex-grow-1 ms-3">
                                        <hr class="text-success opacity-25">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-shopping-cart text-primary me-1"></i>
                                    سعر الشراء (دينار)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-dollar-sign"></i></span>
                                    <input type="number" step="0.01" name="purchase_price" 
                                           class="form-control @error('purchase_price') is-invalid @enderror" 
                                           value="{{ $duplicateContent ? $duplicateContent->purchase_price : old('purchase_price') }}">
                                    <span class="input-group-text">د.ل</span>
                                </div>
                                @error('purchase_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-chart-line text-primary me-1"></i>
                                    القيمة الحالية (دينار)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-dollar-sign"></i></span>
                                    <input type="number" step="0.01" name="current_value" 
                                           class="form-control @error('current_value') is-invalid @enderror" 
                                           value="{{ $duplicateContent ? $duplicateContent->current_value : old('current_value') }}">
                                    <span class="input-group-text">د.ل</span>
                                </div>
                                @error('current_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- رفع الصور -->
                        {{-- ===================== رفع الصور - نسخة مبسطة ===================== --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="section-title d-flex align-items-center mb-3">
            <div class="icon-wrapper bg-warning bg-opacity-10 rounded-circle p-2 me-2">
                <i class="fas fa-images text-warning"></i>
            </div>
            <h5 class="text-warning mb-0 fw-bold">صور المحتوى</h5>
            <div class="flex-grow-1 ms-3">
                <hr class="text-warning opacity-25">
            </div>
        </div>
    </div>
    
    <div class="col-md-12 mb-3">
        <label class="form-label fw-medium">
            <i class="fas fa-upload text-primary me-1"></i>
            رفع الصور <small class="text-muted">(اختياري، حد أقصى 5 صور)</small>
        </label>
        
        {{-- ✅ زر رفع صور بسيط --}}
        <div class="border rounded p-4 text-center bg-light">
            <input type="file" name="images[]" id="imageInput" 
                   class="form-control @error('images.*') is-invalid @enderror" 
                   accept="image/*" multiple
                   style="max-width: 300px; margin: 0 auto; display: inline-block;">
            
            @error('images.*')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <small class="text-muted d-block mt-2">
                <i class="fas fa-info-circle me-1"></i>
                الصيغ المدعومة: jpeg, png, jpg, gif (الحد الأقصى 2MB لكل صورة)
            </small>
        </div>
        
        <div id="imagePreview" class="row mt-3"></div>
    </div>
    
    <div class="col-md-12 mb-3">
        <label class="form-label fw-medium">
            <i class="fas fa-sticky-note text-primary me-1"></i>
            ملاحظات على الصور
        </label>
        <input type="text" name="image_notes" class="form-control" 
               value="{{ old('image_notes') }}" 
               placeholder="أي ملاحظات تتعلق بالصور المرفوعة">
    </div>
</div>

                        <!-- الباركود -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="section-title d-flex align-items-center mb-3">
                                    <div class="icon-wrapper bg-danger bg-opacity-10 rounded-circle p-2 me-2">
                                        <i class="fas fa-barcode text-danger"></i>
                                    </div>
                                    <h5 class="text-danger mb-0 fw-bold">الباركود</h5>
                                    <div class="flex-grow-1 ms-3">
                                        <hr class="text-danger opacity-25">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-barcode text-primary me-1"></i>
                                    باركود المحتوى
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-barcode"></i></span>
                                    <input type="text" name="barcode" id="barcodeField" 
                                           class="form-control @error('barcode') is-invalid @enderror fw-bold text-primary" 
                                           value="{{ old('barcode') }}" readonly>
                                    <button type="button" class="btn btn-outline-primary" onclick="generateBarcode()">
                                        <i class="fas fa-sync-alt"></i> توليد جديد
                                    </button>
                                    <button type="button" class="btn btn-outline-info" onclick="previewBarcode()">
                                        <i class="fas fa-eye"></i> معاينة
                                    </button>
                                </div>
                                @error('barcode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted"><i class="fas fa-info-circle me-1"></i>سيتم توليد باركود تلقائياً للمحتوى الجديد</small>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <div id="barcodeDisplay" class="border rounded p-3 text-center bg-light" style="min-height: 80px;">
                                    <small class="text-muted">سيتم عرض الباركود هنا</small>
                                </div>
                            </div>
                        </div>

                        <!-- ملاحظات إضافية -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="section-title d-flex align-items-center mb-3">
                                    <div class="icon-wrapper bg-secondary bg-opacity-10 rounded-circle p-2 me-2">
                                        <i class="fas fa-sticky-note text-secondary"></i>
                                    </div>
                                    <h5 class="text-secondary mb-0 fw-bold">ملاحظات إضافية</h5>
                                    <div class="flex-grow-1 ms-3">
                                        <hr class="text-secondary opacity-25">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-medium">
                                    <i class="fas fa-pen text-primary me-1"></i>
                                    ملاحظات
                                </label>
                                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                          rows="3" placeholder="أي ملاحظات إضافية حول المحتوى">{{ $duplicateContent ? $duplicateContent->notes : old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- أزرار التحكم -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between flex-wrap gap-3">
                                    <a href="{{ route('containers.contents.index', $container) }}" class="btn btn-outline-danger btn-lg px-5">
                                        <i class="fas fa-times-circle me-2"></i>إلغاء
                                    </a>
                                    <button type="submit" class="btn btn-success btn-lg px-5 shadow-sm" id="submitBtn">
                                        <i class="fas fa-save me-2"></i>حفظ المحتوى
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- معاينة الباركود -->
<div class="modal fade" id="barcodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h5 class="modal-title text-white">
                    <i class="fas fa-barcode me-2"></i>معاينة الباركود
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div id="barcodePreview" class="mb-4">
                    <div class="barcode-placeholder p-4 border rounded bg-light">
                        <i class="fas fa-barcode fa-4x text-muted mb-3"></i>
                        <p class="text-muted">لم يتم توليد باركود بعد</p>
                    </div>
                </div>

                {{-- ✅ إضافة اسم المحتوى في المعاينة --}}
                <div class="content-name-display text-center mt-3 p-3 bg-light rounded border" style="border-right: 4px solid #0d6efd !important;">
                    <h6 class="text-muted mb-1">
                        <i class="fas fa-tag me-1"></i>اسم المحتوى:
                    </h6>
                    <h4 class="fw-bold text-primary mb-0" id="contentNameDisplay">
                        {{ $duplicateContent ? $duplicateContent->name : 'سيتم إدخاله عند الحفظ' }}
                    </h4>
                </div>
                
                <div class="row mb-3 mt-3">
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-start">
                                <h6 class="mb-2"><i class="fas fa-info-circle text-primary me-1"></i>معلومات الباركود</h6>
                                <p class="mb-1"><strong>الرقم:</strong> <span id="previewBarcodeNumber" class="text-primary fw-bold"></span></p>
                                <p class="mb-0"><strong>التنسيق:</strong> ITEM-التاريخ-العشوائي</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-start">
                                <h6 class="mb-2"><i class="fas fa-utensils text-primary me-1"></i>استخدامات الباركود</h6>
                                <ul class="small text-muted mb-0">
                                    <li><i class="fas fa-check-circle text-success me-1"></i>تتبع المخزون</li>
                                    <li><i class="fas fa-check-circle text-success me-1"></i>عمليات الجرد</li>
                                    <li><i class="fas fa-check-circle text-success me-1"></i>نقل المحتويات</li>
                                    <li><i class="fas fa-check-circle text-success me-1"></i>طباعة الملصقات</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info border-0">
                    <i class="fas fa-info-circle me-2"></i>
                    يمكنك طباعة هذا الباركود ووضعه على المحتوى لتسهيل التتبع والجرد
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>إغلاق
                </button>
                <button type="button" class="btn btn-primary" onclick="printBarcode()">
                    <i class="fas fa-print me-2"></i>طباعة الباركود
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// توليد باركود عشوائي
function generateBarcode() {
    const prefix = 'ITEM-';
    const timestamp = Date.now().toString().slice(-6);
    const random = Math.random().toString(36).substring(2, 8).toUpperCase();
    const barcode = prefix + timestamp + '-' + random;
    
    document.getElementById('barcodeField').value = barcode;
    updateBarcodeDisplay(barcode);
}

// بدء تشغيل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    // توليد باركود تلقائي عند فتح الصفحة
    generateBarcode();
    
    // إذا كان نسخاً، إظهار رسالة خاصة مع الباركود الجديد
    @if($duplicateContent)
    setTimeout(() => {
        // ✅ توليد باركود جديد مختلف تماماً
        generateBarcode();
        
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-info alert-dismissible fade show shadow-sm border-0';
        alertDiv.style.borderRight = '5px solid #0dcaf0';
        alertDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="fas fa-copy fa-2x text-info"></i>
                </div>
                <div>
                    <h5 class="mb-1 fw-bold">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        تم نسخ البيانات بنجاح!
                    </h5>
                    <ul class="mb-0 mt-1">
                        <li>✅ <strong>باركود جديد:</strong> <code class="bg-light p-1 rounded text-primary fw-bold">${document.getElementById('barcodeField').value}</code></li>
                        <li>📝 تم نسخ جميع البيانات ما عدا الباركود</li>
                        <li>✏️ يمكنك تعديل أي حقل قبل الحفظ</li>
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.querySelector('.card-body').prepend(alertDiv);
    }, 500);
    @endif
});

// تحديث عرض الباركود
function updateBarcodeDisplay(barcode) {
    const display = document.getElementById('barcodeDisplay');
    if (barcode) {
        display.innerHTML = `
            <div class="barcode-text mb-2">
                <strong class="text-primary fs-5">${barcode}</strong>
            </div>
            <div class="barcode-visual mb-2">
                <div class="barcode-line" style="height: 60px; background: repeating-linear-gradient(
                    90deg,
                    #000,
                    #000 2px,
                    transparent 2px,
                    transparent 4px
                );"></div>
            </div>
            <small class="text-muted"><i class="fas fa-barcode me-1"></i>باركود المحتوى</small>
        `;
    }
}

// معاينة الصور قبل الرفع
document.getElementById('imageInput').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    
    const files = e.target.files;
    const maxFiles = 5;
    
    if (files.length > maxFiles) {
        alert(`يمكنك رفع ${maxFiles} صور كحد أقصى`);
        this.value = '';
        return;
    }
    
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        
        if (!file.type.match('image.*')) {
            alert('الملف المرفوع ليس صورة: ' + file.name);
            continue;
        }
        
        if (file.size > 2 * 1024 * 1024) {
            alert('حجم الصورة كبير جداً: ' + file.name + ' (الحد الأقصى 2MB)');
            continue;
        }
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const col = document.createElement('div');
            col.className = 'col-md-4 col-sm-6 mb-3';
            col.innerHTML = `
                <div class="card image-card shadow-sm">
                    <div class="card-body p-2 text-center">
                        <img src="${e.target.result}" class="img-fluid rounded mb-2" 
                             style="height: 120px; width: 100%; object-fit: cover;">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeImage(this)">
                            <i class="fas fa-times"></i> إزالة
                        </button>
                    </div>
                </div>
            `;
            preview.appendChild(col);
        };
        
        reader.readAsDataURL(file);
    }
});

// إزالة صورة من المعاينة
function removeImage(button) {
    const card = button.closest('.col-md-4');
    card.remove();
    
    const input = document.getElementById('imageInput');
    const files = Array.from(input.files);
    const index = Array.from(card.parentNode.children).indexOf(card);
    files.splice(index, 1);
    
    const dt = new DataTransfer();
    files.forEach(file => dt.items.add(file));
    input.files = dt.files;
}

// معاينة الباركود
function previewBarcode() {
    const barcode = document.getElementById('barcodeField').value;
    const contentName = document.querySelector('input[name="name"]').value || 'لم يتم إدخال الاسم بعد';
    
    if (!barcode) {
        alert('يرجى توليد باركود أولاً');
        generateBarcode();
        return;
    }
    
    document.getElementById('previewBarcodeNumber').textContent = barcode;
    
    // ✅ تحديث اسم المحتوى في المعاينة
    document.getElementById('contentNameDisplay').textContent = contentName;
    
    // إنشاء باركود مرئي
    const preview = document.getElementById('barcodePreview');
    preview.innerHTML = `
        <div class="barcode-container border rounded p-4 bg-white shadow-sm">
            <h5 class="text-primary mb-3">${barcode}</h5>
            <div class="barcode-visual mb-3">
                <div style="height: 100px; background: 
                    repeating-linear-gradient(90deg, 
                    #000, #000 3px, 
                    #fff 3px, #fff 6px,
                    #000 6px, #000 9px,
                    #fff 9px, #fff 12px,
                    #000 12px, #000 15px,
                    #fff 15px, #fff 18px,
                    #000 18px, #000 21px,
                    #fff 21px, #fff 24px,
                    #000 24px, #000 27px,
                    #fff 27px, #fff 30px);">
                </div>
            </div>

            {{-- ✅ إضافة اسم المحتوى داخل المعاينة --}}
            <div class="mt-3 pt-3 border-top">
                <h4 class="fw-bold text-primary">${contentName}</h4>
                <small class="text-muted"><i class="fas fa-tag me-1"></i>اسم المحتوى</small>
            </div>
        </div>
    `;
    
    const modal = new bootstrap.Modal(document.getElementById('barcodeModal'));
    modal.show();
}

// طباعة الباركود
function printBarcode() {
    const barcode = document.getElementById('barcodeField').value;
    const contentName = document.querySelector('input[name="name"]').value || 'بدون اسم';
    const description = document.querySelector('textarea[name="specifications"]')?.value || '';
    const category = document.querySelector('select[name="category_id"] option:checked')?.text || '';
    const containerName = '{{ $container->name ?? '' }}';
    
    if (!barcode) {
        alert('يرجى توليد باركود أولاً');
        return;
    }

    // ✅ تصميم مناسب لطابعة الباركود مع الوصف
    const printContent = `
        <div class="barcode-label">
            {{-- الباركود --}}
            <div class="barcode-image">
                <svg width="280" height="80" xmlns="http://www.w3.org/2000/svg">
                    <rect width="280" height="80" fill="white"/>
                    ${generateBarcodeSVG(barcode)}
                </svg>
            </div>
            
            {{-- ✅ اسم المحتوى (كبير وواضح) --}}
            <div class="item-name">${contentName}</div>
            
            {{-- ✅ الوصف (خط متوسط، مقروء، محدود بعدد الأسطر) --}}
            ${description ? `
                <div class="item-description">
                    ${description.length > 60 ? description.substring(0, 60) + '...' : description}
                </div>
            ` : ''}
            
            {{-- ✅ رقم الباركود (صغير) --}}
            <div class="barcode-number">${barcode}</div>
            
            {{-- ✅ معلومات إضافية (خط صغير جداً) --}}
            <div class="item-meta">
                <span>📦 ${category || 'غير مصنف'}</span>
                <span>|</span>
                <span>📍 ${containerName || 'بدون حاوية'}</span>
            </div>
        </div>
    `;
    
    const originalContent = document.body.innerHTML;
    
    document.body.innerHTML = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>طباعة باركود - ${contentName}</title>
            <style>
                /* ✅ إعدادات خاصة بطابعات الباركود */
                @page {
                    margin: 0;
                    size: 102mm 152mm;
                }
                
                body {
                    margin: 0;
                    padding: 0;
                    background: white;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                    font-family: Arial, Helvetica, sans-serif;
                }
                
                .barcode-label {
                    width: 95mm;
                    padding: 5mm 3mm;
                    background: white;
                    text-align: center;
                    direction: ltr;
                    box-sizing: border-box;
                }
                
                .barcode-image {
                    margin: 0 auto 3px auto;
                    display: block;
                }
                
                .barcode-image svg {
                    display: block;
                    margin: 0 auto;
                    width: 100%;
                    max-width: 280px;
                    height: auto;
                }
                
                .item-name {
                    font-size: 18pt;
                    font-weight: bold;
                    color: #000000;
                    margin: 2px 0 1px 0;
                    line-height: 1.2;
                    letter-spacing: 0.5px;
                    word-wrap: break-word;
                    max-width: 100%;
                }
                
                .item-description {
                    font-size: 10pt;
                    color: #333333;
                    margin: 2px auto 2px auto;
                    padding: 2px 5px;
                    line-height: 1.4;
                    max-width: 95%;
                    font-weight: normal;
                    background: #f8f9fa;
                    border-radius: 3px;
                    border-right: 3px solid #0d6efd;
                    padding-right: 8px;
                    text-align: right;
                    word-wrap: break-word;
                    display: inline-block;
                    max-height: 40px;
                    overflow: hidden;
                    font-style: italic;
                }
                
                .barcode-number {
                    font-size: 10pt;
                    font-family: 'Courier New', monospace;
                    color: #333333;
                    margin: 2px 0 2px 0;
                    letter-spacing: 1px;
                }
                
                .item-meta {
                    font-size: 7pt;
                    color: #666666;
                    margin-top: 2px;
                    padding-top: 2px;
                    border-top: 1px solid #dddddd;
                    display: flex;
                    justify-content: center;
                    gap: 5px;
                    flex-wrap: wrap;
                }
                
                .item-meta span {
                    white-space: nowrap;
                }
                
                @media print {
                    body {
                        margin: 0 !important;
                        padding: 0 !important;
                        background: white !important;
                    }
                    .barcode-label {
                        padding: 2mm 2mm !important;
                    }
                    .item-description {
                        background: #f8f9fa !important;
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                    }
                }
            </style>
        </head>
        <body>
            ${printContent}
        </body>
        </html>
    `;
    
    window.print();
    document.body.innerHTML = originalContent;
    window.location.reload();
}

// ✅ دالة توليد باركود بصيغة SVG (لطابعات الباركود)
function generateBarcodeSVG(barcode) {
    const chars = barcode.split('');
    let bars = '';
    let width = 0;
    
    const patterns = {
        '0': '110011001100',
        '1': '111001001100',
        '2': '110011100100',
        '3': '111001100100',
        '4': '110011001110',
        '5': '111001001110',
        '6': '110011100110',
        '7': '111001100110',
        '8': '110011001101',
        '9': '111001001101',
        'A': '110100011001',
        'B': '110100111001',
        'C': '110100011101',
        'D': '110110011001',
        'E': '110110111001',
        'F': '110110011101',
        'G': '111010011001',
        'H': '111010111001',
        'I': '111010011101',
        'J': '110011011001',
        'K': '110011111001',
        'L': '110011011101',
        'M': '111001011001',
        'N': '111001111001',
        'O': '111001011101',
        'P': '111010011001',
        'Q': '111010111001',
        'R': '111010011101',
        'S': '110011011001',
        'T': '110011111001',
        'U': '110011011101',
        'V': '111001011001',
        'W': '111001111001',
        'X': '111001011101',
        'Y': '110011011001',
        'Z': '110011111001',
        '-': '110010011001',
        '.': '110010111001',
        ' ': '110011001001',
    };
    
    for (let char of chars) {
        const pattern = patterns[char] || '110011001100';
        bars += pattern;
        width += pattern.length;
    }
    
    const barWidth = 280 / width;
    let svgBars = '';
    
    for (let i = 0; i < bars.length; i++) {
        if (bars[i] === '1') {
            const x = i * barWidth;
            svgBars += `<rect x="${x}" y="0" width="${barWidth * 0.8}" height="70" fill="black"/>`;
        }
    }
    
    return svgBars;
}

// التحقق من البيانات قبل الإرسال
document.getElementById('contentForm').addEventListener('submit', function(e) {
    const quantity = document.querySelector('input[name="quantity"]').value;
    const barcode = document.getElementById('barcodeField').value;
    
    if (quantity < 1) {
        e.preventDefault();
        alert('الكمية يجب أن تكون 1 على الأقل');
        return;
    }
    
    if (!barcode) {
        e.preventDefault();
        alert('يرجى توليد باركود للمحتوى');
        return;
    }
    
    const imageInput = document.getElementById('imageInput');
    if (imageInput.files.length > 5) {
        e.preventDefault();
        alert('يمكنك رفع 5 صور كحد أقصى');
        return;
    }
});
</script>

<style>
    /* تحسينات الشكل العام */
    .page-header {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border-right: 4px solid #0d6efd;
    }
    
    .breadcrumb {
        background: transparent;
        padding: 0;
        margin-bottom: 0.5rem;
    }
    
    .breadcrumb-item a {
        text-decoration: none;
        color: #6c757d;
        transition: color 0.2s;
    }
    
    .breadcrumb-item a:hover {
        color: #0d6efd;
    }
    
    .breadcrumb-item.active {
        color: #0d6efd;
        font-weight: 500;
    }
    
    /* تحسين أقسام النموذج */
    .section-title {
        position: relative;
    }
    
    .icon-wrapper {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* تحسين البطاقات */
    .card {
        border-radius: 1rem;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: none;
    }
    
    /* تحسين الحقول */
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .input-group-text {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
    }
    
    /* تحسين صور المعاينة */
    .image-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .image-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    /* تحسين منطقة الـ Dropzone */
    .dropzone-wrapper {
        border: 2px dashed #dee2e6;
        background: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .dropzone-wrapper:hover {
        border-color: #0d6efd;
        background: #f0f7ff;
    }
    

    /* تحسين الباركود */
    .barcode-placeholder {
        min-height: 150px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
    }
    
    .barcode-visual {
        font-family: 'Courier New', monospace;
        padding: 10px;
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }
    
    /* تحسين الأزرار */
    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
        border-radius: 0.5rem;
    }
    
    /* تحسين الشاشات الصغيرة */
    @media (max-width: 768px) {
        .page-header {
            padding: 1rem;
        }
        .btn-lg {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        .section-title h5 {
            font-size: 1rem;
        }
        .col-md-4.text-md-end {
            text-align: start !important;
            margin-top: 1rem;
        }
    }
    
    @media print {
        body * {
            visibility: hidden;
        }
        #barcodePreview,
        #barcodePreview * {
            visibility: visible;
        }
        #barcodePreview {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
    }
</style>
@endsection