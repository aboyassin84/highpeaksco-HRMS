@extends('layouts.app')

@section('title', 'تعديل جهاز - ' . $device->name)

@section('content')
<div class="container-fluid py-3">
    <!-- زر العودة -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('devices.show', $device->id) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right"></i> العودة للجهاز
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-edit"></i> تعديل الجهاز: {{ $device->name }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('devices.update', $device->id) }}" method="POST" enctype="multipart/form-data" id="deviceForm">
                        @csrf
                        @method('PUT')
                        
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
                                       value="{{ old('name', $device->name) }}" required 
                                       placeholder="مثال: لابتوب مكتب المدير">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">نوع الجهاز <span class="text-danger">*</span></label>
                                <select class="form-control" name="type" required id="deviceType">
                                    <option value="">اختر النوع</option>
                                    <option value="laptop" {{ (old('type', $device->type) == 'laptop') ? 'selected' : '' }}>لابتوب</option>
                                    <option value="desktop" {{ (old('type', $device->type) == 'desktop') ? 'selected' : '' }}>كمبيوتر مكتبي</option>
                                    <option value="all_in_one" {{ (old('type', $device->type) == 'all_in_one') ? 'selected' : '' }}>All in One</option>
                                    <option value="printer" {{ (old('type', $device->type) == 'printer') ? 'selected' : '' }}>طابعة</option>
                                    <option value="surveying" {{ (old('type', $device->type) == 'surveying') ? 'selected' : '' }}>جهاز مساحة</option>
                                    <option value="other" {{ (old('type', $device->type) == 'other') ? 'selected' : '' }}>أخرى</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الماركة <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="brand" 
                                       value="{{ old('brand', $device->brand) }}" required 
                                       placeholder="مثال: Dell, HP, Lenovo">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الموديل</label>
                                <input type="text" class="form-control" name="model" 
                                       value="{{ old('model', $device->model) }}" 
                                       placeholder="مثال: Latitude 3420">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الرقم التسلسلي <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="serial_number" 
                                       value="{{ old('serial_number', $device->serial_number) }}" required 
                                       placeholder="أدخل الرقم التسلسلي للجهاز">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">المشروع <span class="text-danger">*</span></label>
                                <select class="form-control" name="project_id" required>
                                    <option value="">اختر المشروع</option>
                                    @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ (old('project_id', $device->project_id) == $project->id) ? 'selected' : '' }}>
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
                                           value="{{ old('processor', $device->processor) }}" 
                                           placeholder="مثال: Intel Core i5-1135G7">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الذاكرة (RAM)</label>
                                    <input type="text" class="form-control" name="ram" 
                                           value="{{ old('ram', $device->ram) }}" 
                                           placeholder="مثال: 16GB DDR4">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">التخزين</label>
                                    <input type="text" class="form-control" name="storage" 
                                           value="{{ old('storage', $device->storage) }}" 
                                           placeholder="مثال: 512GB SSD">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">كارت الشاشة (GPU)</label>
                                    <input type="text" class="form-control" name="graphics" 
                                           value="{{ old('graphics', $device->graphics) }}" 
                                           placeholder="مثال: NVIDIA MX450">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الشاشة</label>
                                    <input type="text" class="form-control" name="screen" 
                                           value="{{ old('screen', $device->screen) }}" 
                                           placeholder="مثال: 14 بوصة FHD">
                                </div>
                            </div>
                            
                            <!-- مواصفات الطابعة -->
                            <div id="printerSpecs" class="row" style="display: none;">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">نوع الطابعة</label>
                                    <select class="form-control" name="printer_type">
                                        <option value="">اختر النوع</option>
                                        <option value="laser" {{ (old('printer_type', $device->printer_type) == 'laser') ? 'selected' : '' }}>ليزر</option>
                                        <option value="inkjet" {{ (old('printer_type', $device->printer_type) == 'inkjet') ? 'selected' : '' }}>حبرية</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الألوان</label>
                                    <select class="form-control" name="printer_color">
                                        <option value="">اختر الألوان</option>
                                        <option value="color" {{ (old('printer_color', $device->printer_color) == 'color') ? 'selected' : '' }}>ملونة</option>
                                        <option value="monochrome" {{ (old('printer_color', $device->printer_color) == 'monochrome') ? 'selected' : '' }}>أبيض وأسود</option>
                                    </select>
                                </div>
                            </div>

                            <!-- مواصفات أجهزة المساحة -->
                            <div id="surveyingSpecs" class="row" style="display: none;">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">نوع جهاز المساحة</label>
                                    <select class="form-control" name="surveying_type">
                                        <option value="">اختر النوع</option>
                                        <option value="GPS" {{ (old('surveying_type', $device->surveying_type) == 'GPS') ? 'selected' : '' }}>GPS</option>
                                        <option value="Tersus" {{ (old('surveying_type', $device->surveying_type) == 'Tersus') ? 'selected' : '' }}>Tersus</option>
                                        <option value="Strones_S850" {{ (old('surveying_type', $device->surveying_type) == 'Strones_S850') ? 'selected' : '' }}>Strones S850</option>
                                        <option value="Strones_S900" {{ (old('surveying_type', $device->surveying_type) == 'Strones_S900') ? 'selected' : '' }}>Strones S900</option>
                                        <option value="Total_Station" {{ (old('surveying_type', $device->surveying_type) == 'Total_Station') ? 'selected' : '' }}>Total Station</option>
                                        <option value="Total_Station_robotic" {{ (old('surveying_type', $device->surveying_type) == 'Total_Station_robotic') ? 'selected' : '' }}>Total_Station_robotic</option>
                                        <option value="Level" {{ (old('surveying_type', $device->surveying_type) == 'Level') ? 'selected' : '' }}>Level (ميزان)</option>
                                        <option value="Drone" {{ (old('surveying_type', $device->surveying_type) == 'Drone') ? 'selected' : '' }}>Drone (طائرة)</option>
                                        <option value="Theodolite" {{ (old('surveying_type', $device->surveying_type) == 'Theodolite') ? 'selected' : '' }}>Theodolite</option>
                                        <option value="Laser" {{ (old('surveying_type', $device->surveying_type) == 'Laser') ? 'selected' : '' }}>جهاز ليزر</option>  <!-- ✅ أضف هذا -->
                                        <option value="other" {{ (old('surveying_type', $device->surveying_type) == 'other') ? 'selected' : '' }}>أخرى</option>
                                    </select>
                                </div>
                                
                                
                                
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="has_tripod" value="1" 
                                               id="has_tripod" {{ (old('has_tripod', $device->has_tripod)) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="has_tripod">
                                            يوجد حامل ثلاثي (Tripod)
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="has_prism" value="1" 
                                               id="has_prism" {{ (old('has_prism', $device->has_prism)) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="has_prism">
                                            يوجد منشور (Prism)
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <label class="form-label">الملحقات</label>
                                    <input type="text" class="form-control" name="accessories" 
                                           value="{{ old('accessories', $device->accessories) }}" 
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
                                            @php
                                                $specsData = [];
                                                if ($device->specifications) {
                                                    if (is_string($device->specifications)) {
                                                        $decoded = json_decode($device->specifications, true);
                                                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                                            $specsData = $decoded;
                                                        } else {
                                                            // إذا كان نص عادي
                                                            $specsData = [['label' => 'مواصفات', 'value' => $device->specifications]];
                                                        }
                                                    } elseif (is_array($device->specifications)) {
                                                        $specsData = $device->specifications;
                                                    }
                                                }
                                            @endphp

                                            @if(!empty($specsData) && is_array($specsData))
                                                @foreach($specsData as $index => $spec)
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
                                                <!-- سطر افتراضي -->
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
                                        
                                        <!-- زر إضافة سطر فارغ -->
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
                                       value="{{ old('purchase_date', $device->purchase_date ? $device->purchase_date->format('Y-m-d') : '') }}">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">تاريخ انتهاء الضمان</label>
                                <input type="date" class="form-control" name="warranty_expiry_date" 
                                       value="{{ old('warranty_expiry_date', $device->warranty_expiry_date ? $device->warranty_expiry_date->format('Y-m-d') : '') }}">
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">ملاحظات</label>
                                <textarea class="form-control" name="notes" rows="3" 
                                          placeholder="أي ملاحظات إضافية...">{{ old('notes', $device->notes) }}</textarea>
                            </div>
                        </div>

                        <!-- الصور الحالية -->
                        @if($device->images->count() > 0)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-images"></i> الصور الحالية
                                </h6>
                                <div class="row g-2">
                                    @foreach($device->images as $image)
                                    <div class="col-4 col-md-3">
                                        <div class="card border-0">
                                            <img src="{{ asset('public/storage/' . $image->image_path) }}" 
                                                 class="img-fluid rounded" 
                                                 style="height: 100px; object-fit: cover;"
                                                 alt="صورة الجهاز">
                                            <div class="card-footer p-1 bg-transparent border-0 text-center">
                                                <small class="text-muted">
                                                    @if($image->is_primary)
                                                    <i class="fas fa-star text-warning"></i> رئيسية
                                                    @else
                                                    صورة
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- رفع صور جديدة -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-cloud-upload-alt"></i> إضافة صور جديدة
                                </h6>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">رفع صور إضافية</label>
                                <input type="file" class="form-control" name="images[]" 
                                       multiple accept="image/*">
                                <small class="text-muted">
                                    يمكنك رفع أكثر من صورة (الحد الأقصى: 10 صور)
                                </small>
                            </div>
                        </div>

                        <!-- الأزرار -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-warning flex-grow-1">
                                        <i class="fas fa-save"></i> تحديث الجهاز
                                    </button>
                                    <a href="{{ route('devices.show', $device->id) }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i> إلغاء
                                    </a>
                                    @if($device->status == 'available')
                                    <button type="button" class="btn btn-danger" 
                                            onclick="confirmDelete({{ $device->id }})">
                                        <i class="fas fa-trash"></i> حذف
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- نموذج حذف مخفي -->
<form id="deleteForm" action="{{ route('devices.destroy', $device->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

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
    
    // ===== تحقق قبل إرسال النموذج =====
    $('#deviceForm').on('submit', function(e) {
        let hasValidSpec = false;
        $('.spec-row').each(function() {
            const label = $(this).find('.spec-label').val().trim();
            const value = $(this).find('.spec-value').val().trim();
            if (label || value) {
                hasValidSpec = true;
            }
        });
        
        if (!hasValidSpec) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'يرجى إضافة مواصفة واحدة على الأقل للجهاز',
                confirmButtonText: 'حسناً'
            });
            return false;
        }
    });
});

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
            $('#deleteForm').submit();
        }
    });
}
</script>

@endsection