@extends('layouts.app')

@section('title', 'إضافة جهاز جديد')

@section('content')
<div class="container-fluid py-3">
    <!-- زر العودة -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('devices.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right"></i> العودة للأجهزة
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle"></i> إضافة جهاز جديد
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('devices.store') }}" method="POST" enctype="multipart/form-data" id="deviceForm">
                        @csrf
                        
                        <!-- المعلومات الأساسية -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-info-circle"></i> المعلومات الأساسية
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">اسم الجهاز <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" 
                                       value="{{ old('name') }}" required 
                                       placeholder="مثال: لابتوب مكتب المدير">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">نوع الجهاز <span class="text-danger">*</span></label>
                                <select class="form-control" name="type" required id="deviceType">
                                    <option value="">اختر النوع</option>
                                    <option value="laptop" {{ old('type') == 'laptop' ? 'selected' : '' }}>لابتوب</option>
                                    <option value="desktop" {{ old('type') == 'desktop' ? 'selected' : '' }}>كمبيوتر مكتبي</option>
                                    <option value="all_in_one" {{ old('type') == 'all_in_one' ? 'selected' : '' }}>All in One</option>
                                    <option value="printer" {{ old('type') == 'printer' ? 'selected' : '' }}>طابعة</option>
                                    <option value="surveying" {{ old('type') == 'surveying' ? 'selected' : '' }}>جهاز مساحة</option>
                                    <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>أخرى</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الماركة <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="brand" 
                                       value="{{ old('brand') }}" required 
                                       placeholder="مثال: Dell, HP, Lenovo">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الموديل</label>
                                <input type="text" class="form-control" name="model" 
                                       value="{{ old('model') }}" 
                                       placeholder="مثال: Latitude 3420">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الرقم التسلسلي <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="serial_number" 
                                       value="{{ old('serial_number') }}" required 
                                       placeholder="أدخل الرقم التسلسلي للجهاز">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">المشروع <span class="text-danger">*</span></label>
                                <select class="form-control" name="project_id" required>
                                    <option value="">اختر المشروع</option>
                                    @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- المواصفات الفنية -->
                        <div class="row mb-4" id="specsSection">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-cogs"></i> المواصفات الفنية
                                </h6>
                            </div>
                            
                            <!-- مواصفات اللابتوب والكمبيوتر -->
                            <div id="computerSpecs" class="row" style="display: none;">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">المعالج (CPU)</label>
                                    <input type="text" class="form-control" name="processor" 
                                           value="{{ old('processor') }}" 
                                           placeholder="مثال: Intel Core i5-1135G7">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الذاكرة (RAM)</label>
                                    <input type="text" class="form-control" name="ram" 
                                           value="{{ old('ram') }}" 
                                           placeholder="مثال: 16GB DDR4">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">التخزين</label>
                                    <input type="text" class="form-control" name="storage" 
                                           value="{{ old('storage') }}" 
                                           placeholder="مثال: 512GB SSD">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">كارت الشاشة (GPU)</label>
                                    <input type="text" class="form-control" name="graphics" 
                                           value="{{ old('graphics') }}" 
                                           placeholder="مثال: NVIDIA MX450">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الشاشة</label>
                                    <input type="text" class="form-control" name="screen" 
                                           value="{{ old('screen') }}" 
                                           placeholder="مثال: 14 بوصة FHD">
                                </div>
                            </div>
                            
                            <!-- مواصفات الطابعة -->
                            <div id="printerSpecs" class="row" style="display: none;">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">نوع الطابعة</label>
                                    <select class="form-control" name="printer_type">
                                        <option value="">اختر النوع</option>
                                        <option value="laser" {{ old('printer_type') == 'laser' ? 'selected' : '' }}>ليزر</option>
                                        <option value="inkjet" {{ old('printer_type') == 'inkjet' ? 'selected' : '' }}>حبرية</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الألوان</label>
                                    <select class="form-control" name="printer_color">
                                        <option value="">اختر الألوان</option>
                                        <option value="color" {{ old('printer_color') == 'color' ? 'selected' : '' }}>ملونة</option>
                                        <option value="monochrome" {{ old('printer_color') == 'monochrome' ? 'selected' : '' }}>أبيض وأسود</option>
                                    </select>
                                </div>
                            </div>

                            <!-- مواصفات أجهزة المساحة -->
                            <div id="surveyingSpecs" class="row" style="display: none;">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">نوع جهاز المساحة</label>
                                    <select class="form-control" name="surveying_type">
                                        <option value="">اختر النوع</option>
                                        <option value="GPS" {{ old('surveying_type') == 'GPS' ? 'selected' : '' }}>GPS</option>
                                        <option value="Tersus" {{ old('surveying_type') == 'Tersus' ? 'selected' : '' }}>Tersus</option>
                                        <option value="Strones_S850" {{ old('surveying_type') == 'Strones_S850' ? 'selected' : '' }}>Strones S850</option>
                                        <option value="Strones_S900" {{ old('surveying_type') == 'Strones_S900' ? 'selected' : '' }}>Strones S900</option>
                                        <option value="Total_Station" {{ old('surveying_type') == 'Total_Station' ? 'selected' : '' }}>Total Station</option>
                                        <option value="Total_Station_robotic" {{ old('surveying_type') == 'Total_Station_robotic' ? 'selected' : '' }}>Total Station robotic</option>
                                        <option value="Level" {{ old('surveying_type') == 'Level' ? 'selected' : '' }}>Level (ميزان)</option>
                                        <option value="Drone" {{ old('surveying_type') == 'Drone' ? 'selected' : '' }}>Drone (طائرة)</option>
                                        <option value="Theodolite" {{ old('surveying_type') == 'Theodolite' ? 'selected' : '' }}>Theodolite</option>
                                        <option value="Laser" {{ old('surveying_type') == 'Laser' ? 'selected' : '' }}>جهاز ليزر</option>  <!-- ✅ أضف هذا -->
                                        <option value="other" {{ old('surveying_type') == 'other' ? 'selected' : '' }}>أخرى</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="has_tripod" value="1" 
                                               id="has_tripod" {{ old('has_tripod') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="has_tripod">
                                            يوجد حامل ثلاثي (Tripod)
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="has_prism" value="1" 
                                               id="has_prism" {{ old('has_prism') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="has_prism">
                                            يوجد منشور (Prism)
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <label class="form-label">الملحقات</label>
                                    <input type="text" class="form-control" name="accessories" 
                                           value="{{ old('accessories') }}" 
                                           placeholder="اذكر الملحقات الموجودة">
                                </div>
                            </div>

                            <!-- المواصفات الديناميكية (عنوان + تفصيلة) -->
                            <div class="col-12 mt-3">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">
                                            <i class="fas fa-list-ul"></i> المواصفات التفصيلية (عنوان + تفصيلة)
                                        </h6>
                                        <button type="button" class="btn btn-sm btn-light" id="addSpecBtn">
                                            <i class="fas fa-plus-circle"></i> إضافة سطر
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div id="specsContainer">
                                            @if(old('specs'))
                                                @foreach(old('specs') as $index => $spec)
                                                <div class="row g-2 spec-row mb-2">
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control form-control-sm spec-label" 
                                                               name="specs[{{ $index }}][label]" 
                                                               placeholder="العنوان"
                                                               value="{{ $spec['label'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control form-control-sm spec-value" 
                                                               name="specs[{{ $index }}][value]" 
                                                               placeholder="التفصيلة"
                                                               value="{{ $spec['value'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button" class="btn btn-danger btn-sm remove-spec w-100">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                @endforeach
                                            @else
                                                <div class="row g-2 spec-row mb-2">
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control form-control-sm spec-label" 
                                                               name="specs[0][label]" 
                                                               placeholder="العنوان">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control form-control-sm spec-value" 
                                                               name="specs[0][value]" 
                                                               placeholder="التفصيلة">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button" class="btn btn-danger btn-sm remove-spec w-100">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <button type="button" class="btn btn-sm btn-outline-info mt-2" id="addEmptySpecBtn">
                                            <i class="fas fa-plus"></i> إضافة سطر فارغ
                                        </button>
                                        
                                        <small class="text-muted d-block mt-2">
                                            <i class="fas fa-info-circle"></i> يمكنك إضافة أي عدد من المواصفات (عنوان + تفصيلة)
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- التواريخ والمعلومات -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-calendar-alt"></i> التواريخ والمعلومات
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">تاريخ الشراء</label>
                                <input type="date" class="form-control" name="purchase_date" 
                                       value="{{ old('purchase_date') }}">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">تاريخ انتهاء الضمان</label>
                                <input type="date" class="form-control" name="warranty_expiry_date" 
                                       value="{{ old('warranty_expiry_date') }}">
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">ملاحظات</label>
                                <textarea class="form-control" name="notes" rows="3" 
                                          placeholder="أي ملاحظات إضافية...">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <!-- الصور -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-images"></i> صور الجهاز
                                </h6>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">رفع صور الجهاز</label>
                                <input type="file" class="form-control" name="images[]" 
                                       multiple accept="image/*">
                                <small class="text-muted">
                                    يمكنك رفع أكثر من صورة (الحد الأقصى: 10 صور، أول صورة ستكون الرئيسية)
                                </small>
                            </div>
                        </div>

                        <!-- الأزرار -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-grow-1">
                                        <i class="fas fa-save"></i> حفظ الجهاز
                                    </button>
                                    <a href="{{ route('devices.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i> إلغاء
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control::placeholder {
        font-size: 0.85rem;
        color: #adb5bd;
    }
    
    .spec-row {
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .spec-row .form-control-sm {
        font-size: 0.9rem;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    const deviceType = $('#deviceType');
    let specCounter = $('.spec-row').length;
    
    // ===== إظهار/إخفاء الأقسام حسب نوع الجهاز =====
    function toggleSpecs() {
        const type = deviceType.val();
        
        $('#computerSpecs').hide();
        $('#printerSpecs').hide();
        $('#surveyingSpecs').hide();
        
        if (['laptop', 'desktop', 'all_in_one'].includes(type)) {
            $('#computerSpecs').show();
        } else if (type === 'printer') {
            $('#printerSpecs').show();
        } else if (type === 'surveying') {
            $('#surveyingSpecs').show();
        }
    }
    
    deviceType.on('change', toggleSpecs);
    toggleSpecs();
    
    // ===== إضافة سطر مواصفة جديد (فارغ تماماً) =====
    $('#addSpecBtn, #addEmptySpecBtn').on('click', function() {
        const newRow = `
            <div class="row g-2 spec-row mb-2">
                <div class="col-md-5">
                    <input type="text" class="form-control form-control-sm spec-label" 
                           name="specs[${specCounter}][label]" 
                           placeholder="العنوان">
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control form-control-sm spec-value" 
                           name="specs[${specCounter}][value]" 
                           placeholder="التفصيلة">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm remove-spec w-100">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        $('#specsContainer').append(newRow);
        specCounter++;
        
        // تركيز على حقل العنوان بعد الإضافة
        const lastRow = $('#specsContainer .spec-row:last');
        lastRow.find('.spec-label').focus();
    });
    
    // ===== حذف سطر مواصفة =====
    $(document).on('click', '.remove-spec', function() {
        const row = $(this).closest('.spec-row');
        const totalRows = $('.spec-row').length;
        
        if (totalRows > 1) {
            row.remove();
            reindexSpecs();
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'يجب أن يكون هناك مواصفة واحدة على الأقل',
                confirmButtonText: 'حسناً'
            });
        }
    });
    
    // ===== إعادة ترقيم المواصفات =====
    function reindexSpecs() {
        $('.spec-row').each(function(index) {
            $(this).find('.spec-label').attr('name', `specs[${index}][label]`);
            $(this).find('.spec-value').attr('name', `specs[${index}][value]`);
        });
    }
    
    
});
</script>

@endsection