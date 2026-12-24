@extends('layouts.app')

@section('title', 'إضافة سيارة جديدة')

@section('content')
<style>
    .form-section {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        border-left: 4px solid #007bff;
    }
    
    .form-section h5 {
        color: #007bff;
        margin-bottom: 1.5rem;
        font-weight: 700;
    }
    
    .photo-preview {
        width: 200px;
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px dashed #dee2e6;
        display: none;
    }
    
    .photo-placeholder {
        width: 200px;
        height: 150px;
        border: 2px dashed #dee2e6;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .photo-placeholder:hover {
        border-color: #007bff;
        background: #e7f3ff;
    }
    
    .required-field::after {
        content: " *";
        color: #dc3545;
    }
    
    .photo-preview {
    transition: all 0.3s ease;
}

.photo-preview:hover {
    transform: scale(1.05);
}

.photo-upload-area {
    transition: all 0.3s ease;
}

.photo-upload-area:hover {
    border-color: #007bff;
    background: #e7f3ff;
}

#newPhotosPreview {
    border: 2px dashed #28a745;
    border-radius: 10px;
    padding: 15px;
    background: #f8fff9;
    min-height: 150px;
}
</style>

<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white text-center py-3">
            <h4 class="mb-0">🚗 إضافة سيارة جديدة</h4>
        </div>
        <div class="card-body p-4" id="container">
            <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- المعلومات الأساسية -->
                <div class="form-section">
                    <h5>📋 المعلومات الأساسية</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">اسم السيارة</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                       <div class="col-md-6 mb-3">
                            <label class="form-label required-field">نوع السيارة</label>
                            <select class="form-control @error('type') is-invalid @enderror" name="type" id="vehicleTypeSelect" required>
                                <option value="light" {{ old('type') == 'light' ? 'selected' : '' }}>🚗 سيارة عادية</option>
                                <option value="pickup" {{ old('type') == 'pickup' ? 'selected' : '' }}>🛻 سيارة نقل</option>
                                <option value="heavy" {{ old('type') == 'heavy' ? 'selected' : '' }}>🚛 نقليات ثقيلة</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">رقم اللوحة</label>
                            <input type="text" class="form-control @error('plate_number') is-invalid @enderror" 
                                   name="plate_number" value="{{ old('plate_number') }}" required>
                            @error('plate_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">الموديل</label>
                            <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                   name="model" value="{{ old('model') }}" required>
                            @error('model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
    <label class="form-label">الموقع الحالي</label>
    <select class="form-control @error('current_location') is-invalid @enderror" 
            name="current_location">
        <option value="">-- اختر المشروع --</option>
        @foreach($projectIds as $project)
            <option value="{{ $project->id }}" 
                {{ old('current_location') == $project->id ? 'selected' : '' }}>
                {{ $project->name }}
            </option>
        @endforeach
    </select>
    @error('current_location')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <small class="text-muted">اختر المشروع الذي تتواجد فيه السيارة حالياً</small>
</div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">سنة الصنع</label>
                            <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                   name="year" value="{{ old('year') }}" min="1900" max="{{ date('Y') }}" required>
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">اللون</label>
                            <input type="text" class="form-control @error('color') is-invalid @enderror" 
                                   name="color" value="{{ old('color') }}">
                            @error('color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3" id="loadCapacityField" style="display: none;">
                            <label class="form-label required-field">قدرة التحميل (طن)</label>
                            <input type="number" step="0.01" class="form-control @error('load_capacity') is-invalid @enderror" 
                                   name="load_capacity" value="{{ old('load_capacity') }}">
                            @error('load_capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- الصورة -->
                <!-- الصور المتعددة -->
<div class="form-section">
    <h5>🖼️ صور السيارة</h5>
    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <label class="form-label">رفع صور السيارة</label>
                <input type="file" class="form-control @error('photos.*') is-invalid @enderror" 
                       name="photos[]" id="photosInput" multiple accept="image/*">
                @error('photos.*')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">يمكنك رفع أكثر من صورة - الصيغ المسموحة: JPG, PNG - الحد الأقصى للصورة: 2MB</small>
            </div>
            
            <!-- معاينة الصور الجديدة -->
            <div id="newPhotosPreview" class="d-flex flex-wrap gap-3 mb-4" style="display: none !important;"></div>
            
            <!-- منطقة الرفع -->
            <div class="photo-upload-area text-center p-4 border rounded" 
                 style="border: 2px dashed #dee2e6; background: #f8f9fa; cursor: pointer;"
                 onclick="document.getElementById('photosInput').click()">
                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">انقر لرفع صور السيارة</h5>
                <p class="text-muted mb-0">يمكنك رفع أكثر من صورة في مرة واحدة</p>
                <small class="text-muted">اسحب وأفلت الصور هنا أو انقر للاختيار</small>
            </div>
        </div>
    </div>
</div>

                <!-- المعلومات الفنية -->
                <div class="form-section">
                    <h5>🔧 المعلومات الفنية</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">رقم الشاسيه</label>
                            <input type="text" class="form-control @error('chassis_number') is-invalid @enderror" 
                                   name="chassis_number" value="{{ old('chassis_number') }}">
                            @error('chassis_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">رقم الموتور</label>
                            <input type="text" class="form-control @error('engine_number') is-invalid @enderror" 
                                   name="engine_number" value="{{ old('engine_number') }}">
                            @error('engine_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">نوع الوقود</label>
                            <select class="form-control @error('fuel_type') is-invalid @enderror" name="fuel_type" required>
                                <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>⛽ بنزين</option>
                                <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>⛽ ديزل</option>
                                <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>⚡ كهرباء</option>
                                <option value="hybrid" {{ old('fuel_type') == 'hybrid' ? 'selected' : '' }}>🔋 هايبرد</option>
                            </select>
                            @error('fuel_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">استهلاك الوقود (لتر/100كم)</label>
                            <input type="number" step="0.01" class="form-control @error('fuel_consumption') is-invalid @enderror" 
                                   name="fuel_consumption" value="{{ old('fuel_consumption') }}">
                            @error('fuel_consumption')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">عدد الكيلومترات</label>
                            <input type="number" class="form-control @error('mileage') is-invalid @enderror" 
                                   name="mileage" value="{{ old('mileage', 0) }}" min="0" required>
                            @error('mileage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">حالة السيارة</label>
                            <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>✅ نشطة</option>
                                <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>🔧 في الصيانة</option>
                                <option value="out_of_service" {{ old('status') == 'out_of_service' ? 'selected' : '' }}>❌ خارج الخدمة</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- المستندات والتأمين -->
                <div class="form-section">
                    <h5>📄 المستندات والتأمين</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">رقم التأمين</label>
                            <input type="text" class="form-control @error('insurance_number') is-invalid @enderror" 
                                   name="insurance_number" value="{{ old('insurance_number') }}">
                            @error('insurance_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ انتهاء التأمين</label>
                            <input type="date" class="form-control @error('insurance_expiry') is-invalid @enderror" 
                                   name="insurance_expiry" value="{{ old('insurance_expiry') }}">
                            @error('insurance_expiry')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">رقم التسجيل</label>
                            <input type="text" class="form-control @error('registration_number') is-invalid @enderror" 
                                   name="registration_number" value="{{ old('registration_number') }}">
                            @error('registration_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ انتهاء الفحص</label>
                            <input type="date" class="form-control @error('registration_expiry') is-invalid @enderror" 
                                   name="registration_expiry" value="{{ old('registration_expiry') }}">
                            @error('registration_expiry')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- الصيانة -->
                <!--<div class="form-section">-->
                <!--    <h5>🔧 الصيانة</h5>-->
                <!--    <div class="row">-->
                <!--        <div class="col-md-6 mb-3">-->
                <!--            <label class="form-label">تاريخ آخر صيانة</label>-->
                <!--            <input type="date" class="form-control @error('last_maintenance_date') is-invalid @enderror" -->
                <!--                   name="last_maintenance_date" value="{{ old('last_maintenance_date') }}">-->
                <!--            @error('last_maintenance_date')-->
                <!--                <div class="invalid-feedback">{{ $message }}</div>-->
                <!--            @enderror-->
                <!--        </div>-->
                        
                <!--        <div class="col-md-6 mb-3">-->
                <!--            <label class="form-label">تاريخ الصيانة القادمة</label>-->
                <!--            <input type="date" class="form-control @error('next_maintenance_date') is-invalid @enderror" -->
                <!--                   name="next_maintenance_date" value="{{ old('next_maintenance_date') }}">-->
                <!--            @error('next_maintenance_date')-->
                <!--                <div class="invalid-feedback">{{ $message }}</div>-->
                <!--            @enderror-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->

                <!-- معلومات إضافية -->
                <div class="form-section">
                    <h5>📝 معلومات إضافية</h5>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">المواصفات</label>
                            <textarea class="form-control @error('specifications') is-invalid @enderror" 
                                      name="specifications" rows="4" placeholder="مواصفات السيارة...">{{ old('specifications') }}</textarea>
                            @error('specifications')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label class="form-label">ملاحظات</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      name="notes" rows="3" placeholder="أي ملاحظات إضافية...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- أزرار الحفظ -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4 py-2">
                                <i class="fas fa-save me-2"></i>حفظ السيارة
                            </button>
                            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary px-4 py-2">
                                <i class="fas fa-arrow-left me-2"></i>رجوع للقائمة
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const vehicleTypeSelect = document.getElementById('vehicleTypeSelect');
    const loadCapacityField = document.getElementById('loadCapacityField');
    const photosInput = document.getElementById('photosInput');
    const newPhotosPreview = document.getElementById('newPhotosPreview');
    const photoUploadArea = document.querySelector('.photo-upload-area');

    // تبديل عرض حقل قدرة التحميل
    function toggleLoadCapacity() {
        if (vehicleTypeSelect.value === 'heavy') {
            loadCapacityField.style.display = 'block';
            loadCapacityField.querySelector('input').required = true;
        } else {
            loadCapacityField.style.display = 'none';
            loadCapacityField.querySelector('input').required = false;
        }
    }

    // معاينة الصور الجديدة
    function handlePhotosPreview(event) {
        const files = event.target.files;
        newPhotosPreview.innerHTML = '';
        
        if (files.length > 0) {
            newPhotosPreview.style.display = 'flex';
            photoUploadArea.style.display = 'none';
            
            Array.from(files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'position-relative';
                    previewDiv.style.width = '150px';
                    previewDiv.innerHTML = `
                        <img src="${e.target.result}" 
                             class="photo-preview" 
                             style="width: 150px; height: 120px; object-fit: cover; border-radius: 10px; border: 2px solid #007bff;">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" 
                                onclick="removePhotoPreview(this, ${index})"
                                style="width: 25px; height: 25px; border-radius: 50%; padding: 0; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-times"></i>
                        </button>
                        <div class="text-center mt-1">
                            <small class="text-muted">صورة ${index + 1}</small>
                        </div>
                    `;
                    newPhotosPreview.appendChild(previewDiv);
                };
                reader.readAsDataURL(file);
            });
        } else {
            newPhotosPreview.style.display = 'none';
            photoUploadArea.style.display = 'block';
        }
    }

    // إزالة معاينة صورة
    window.removePhotoPreview = function(button, index) {
        const previewDiv = button.closest('.position-relative');
        previewDiv.remove();
        
        // تحديث ملفات الـ input
        const dt = new DataTransfer();
        const files = photosInput.files;
        
        for (let i = 0; i < files.length; i++) {
            if (i !== index) {
                dt.items.add(files[i]);
            }
        }
        
        photosInput.files = dt.files;
        
        // إعادة ترتيب الأرقام
        const remainingPreviews = newPhotosPreview.querySelectorAll('.position-relative');
        remainingPreviews.forEach((preview, newIndex) => {
            const small = preview.querySelector('small');
            small.textContent = `صورة ${newIndex + 1}`;
        });
        
        // إذا لم تبقى أي صور، أعد عرض منطقة الرفع
        if (remainingPreviews.length === 0) {
            newPhotosPreview.style.display = 'none';
            photoUploadArea.style.display = 'block';
        }
    }

    // سحب وإفلات الصور
    photoUploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = '#007bff';
        this.style.background = '#e7f3ff';
    });

    photoUploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.style.borderColor = '#dee2e6';
        this.style.background = '#f8f9fa';
    });

    photoUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.borderColor = '#dee2e6';
        this.style.background = '#f8f9fa';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            photosInput.files = files;
            photosInput.dispatchEvent(new Event('change'));
        }
    });

    // إضافة المستمعين للأحداث
    vehicleTypeSelect.addEventListener('change', toggleLoadCapacity);
    photosInput.addEventListener('change', handlePhotosPreview);
    
    // التهيئة الأولية
    toggleLoadCapacity();
});
</script>
@endsection