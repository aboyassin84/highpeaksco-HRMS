@extends('layouts.app')

@section('title', 'تعديل بيانات السيارة')

@section('content')
<style>
    .form-section {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        border-left: 4px solid #007bff;
        transition: all 0.3s ease;
    }
    
    .form-section:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .form-section h5 {
        color: #007bff;
        margin-bottom: 1.5rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .photo-container {
        position: relative;
        display: inline-block;
    }
    
    .photo-preview {
        width: 250px;
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
        border: 3px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .photo-preview:hover {
        border-color: #007bff;
        transform: scale(1.02);
    }
    
    .photo-upload-area {
        width: 250px;
        height: 180px;
        border: 3px dashed #dee2e6;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        padding: 20px;
    }
    
    .photo-upload-area:hover {
        border-color: #007bff;
        background: #e7f3ff;
    }
    
    .photo-upload-area i {
        font-size: 3rem;
        color: #6c757d;
        margin-bottom: 10px;
    }
    
    .current-photo {
        position: relative;
    }
    
    .remove-photo {
        position: absolute;
        top: -10px;
        right: -10px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .remove-photo:hover {
        background: #c82333;
        transform: scale(1.1);
    }
    
    .required-field::after {
        content: " *";
        color: #dc3545;
    }
    
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .btn-custom {
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    
    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .info-badge {
        background: #e7f3ff;
        color: #007bff;
        padding: 8px 15px;
        border-radius: 8px;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 15px;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .status-active { background: #d4edda; color: #155724; }
    .status-maintenance { background: #fff3cd; color: #856404; }
    .status-out_of_service { background: #f8d7da; color: #721c24; }
    
    
    .current-photo {
    transition: all 0.3s ease;
}

.current-photo:hover .photo-actions {
    opacity: 1;
}

.photo-actions {
    opacity: 0;
    transition: all 0.3s ease;
    border-radius: 0 0 12px 12px;
}

.set-main-btn, .remove-photo-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.photo-preview {
    width: 200px;
    height: 150px;
    object-fit: cover;
}

#newPhotosPreview {
    border: 2px dashed #dee2e6;
    border-radius: 12px;
    padding: 15px;
    background: #f8f9fa;
    min-height: 100px;
}

.current-photo {
    transition: all 0.3s ease;
}

.current-photo:hover .photo-actions {
    opacity: 1;
}

.photo-actions {
    opacity: 0;
    transition: all 0.3s ease;
}

.set-main-btn, .remove-photo-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.photo-to-delete {
    opacity: 0.5;
    border: 2px solid #dc3545;
}
</style>

<div class="container py-4" id="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="text-primary mb-0">
                    <i class="fas fa-edit me-2"></i>تعديل بيانات السيارة
                </h2>
                <div class="info-badge">
                    <i class="fas fa-info-circle"></i>
                    <span>رقم السيارة: #{{ $vehicle->id }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-gradient-primary text-black py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-car me-2"></i>{{ $vehicle->name }}
                </h4>
                <span class="status-badge status-{{ $vehicle->status }}">
                    @if($vehicle->status == 'active')
                        <i class="fas fa-check-circle me-1"></i>نشطة
                    @elseif($vehicle->status == 'maintenance')
                        <i class="fas fa-tools me-1"></i>في الصيانة
                    @else
                        <i class="fas fa-times-circle me-1"></i>خارج الخدمة
                    @endif
                </span>
            </div>
        </div>
        
        <div class="card-body p-4">
            <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- المعلومات الأساسية -->
                <div class="form-section">
                    <h5><i class="fas fa-info-circle"></i>📋 المعلومات الأساسية</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-car me-1"></i>اسم السيارة
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   name="name" value="{{ old('name', $vehicle->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-car-side me-1"></i>نوع السيارة
                            </label>
                            <select class="form-control @error('type') is-invalid @enderror" name="type" id="vehicleTypeSelect" required>
                                <option value="light" {{ old('type', $vehicle->type) == 'light' ? 'selected' : '' }}>🚗 سيارة عادية</option>
                                <option value="pickup" {{ old('type', $vehicle->type) == 'pickup' ? 'selected' : '' }}>🚚 سيارة نقل</option>
                                <option value="heavy" {{ old('type', $vehicle->type) == 'heavy' ? 'selected' : '' }}>🚛 نقليات ثقيلة</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-id-card me-1"></i>رقم اللوحة
                            </label>
                            <input type="text" class="form-control @error('plate_number') is-invalid @enderror" 
                                   name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" required>
                            @error('plate_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-cog me-1"></i>الموديل
                            </label>
                            <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                   name="model" value="{{ old('model', $vehicle->model) }}" required>
                            @error('model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
    <label class="form-label">المشروع الحالي</label>
    <select class="form-control @error('current_location') is-invalid @enderror" 
            name="current_location">
        <option value="">-- اختر المشروع --</option>
        @foreach($projectIds as $project)
            <option value="{{ $project->id }}" 
                {{ old('current_location', $vehicle->current_location) == $project->id ? 'selected' : '' }}>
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
                            <label class="form-label required-field">
                                <i class="fas fa-calendar-alt me-1"></i>سنة الصنع
                            </label>
                            <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                   name="year" value="{{ old('year', $vehicle->year) }}" min="1900" max="{{ date('Y') }}" required>
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-palette me-1"></i>اللون
                            </label>
                            <input type="text" class="form-control @error('color') is-invalid @enderror" 
                                   name="color" value="{{ old('color', $vehicle->color) }}">
                            @error('color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3" id="loadCapacityField" style="display: {{ $vehicle->type == 'heavy' ? 'block' : 'none' }};">
                            <label class="form-label {{ $vehicle->type == 'heavy' ? 'required-field' : '' }}">
                                <i class="fas fa-weight-hanging me-1"></i>قدرة التحميل (طن)
                            </label>
                            <input type="number" step="0.01" class="form-control @error('load_capacity') is-invalid @enderror" 
                                   name="load_capacity" value="{{ old('load_capacity', $vehicle->load_capacity) }}"
                                   {{ $vehicle->type == 'heavy' ? 'required' : '' }}>
                            @error('load_capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- الصورة -->
<!-- قسم الصور في الفورم -->
<div class="form-section">
    <h5><i class="fas fa-camera"></i>🖼️ صور السيارة</h5>
    <div class="row">
        <div class="col-12">
            <!-- حقل رفع الصور الجديدة -->
            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-upload me-1"></i>رفع صور جديدة
                </label>
                <input type="file" class="form-control" name="photos[]" multiple accept="image/*">
            </div>
            
            <!-- الصور الحالية -->
            <div class="current-photos-section">
                <h6 class="text-muted mb-3">الصور الحالية ({{ $vehicle->photos->count() }})</h6>
                
                @if($vehicle->photos->count() > 0)
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($vehicle->photos as $photo)
                            <div class="current-photo position-relative">
                                <img src="{{ asset('public/storage/' . $photo->photo_path) }}" 
                                     class="photo-preview" alt="صورة السيارة">
                                
                                <!-- 🔥 اختيار الحذف -->
                                <div class="position-absolute top-0 start-0 m-2">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                               name="delete_photos[]" 
                                               value="{{ $photo->id }}"
                                               class="form-check-input">
                                        <label class="form-check-label text-red fw-bold">
                                            حذف
                                        </label>

                                    </div>
                                </div>

                                <!-- تعيين كرئيسية -->
                                @if(!$photo->is_main)
                                <div class="position-absolute bottom-0 start-0 end-0 p-2 bg-dark bg-opacity-50">
                                    <button type="button" class="btn btn-sm btn-success set-main-btn" 
                                            data-photo-id="{{ $photo->id }}">
                                        <i class="fas fa-star"></i> رئيسية
                                    </button>
                                </div>
                                @else
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-success">رئيسية</span>
                                </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">لا توجد صور حالية</p>
                @endif
            </div>
        </div>
    </div>
</div>

                <!-- المعلومات الفنية -->
                <div class="form-section">
                    <h5><i class="fas fa-tools"></i>🔧 المعلومات الفنية</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-barcode me-1"></i>رقم الشاسيه
                            </label>
                            <input type="text" class="form-control @error('chassis_number') is-invalid @enderror" 
                                   name="chassis_number" value="{{ old('chassis_number', $vehicle->chassis_number) }}">
                            @error('chassis_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-cogs me-1"></i>رقم الموتور
                            </label>
                            <input type="text" class="form-control @error('engine_number') is-invalid @enderror" 
                                   name="engine_number" value="{{ old('engine_number', $vehicle->engine_number) }}">
                            @error('engine_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-gas-pump me-1"></i>نوع الوقود
                            </label>
                            <select class="form-control @error('fuel_type') is-invalid @enderror" name="fuel_type" required>
                                <option value="petrol" {{ old('fuel_type', $vehicle->fuel_type) == 'petrol' ? 'selected' : '' }}>⛽ بنزين</option>
                                <option value="diesel" {{ old('fuel_type', $vehicle->fuel_type) == 'diesel' ? 'selected' : '' }}>⛽ ديزل</option>
                                <option value="electric" {{ old('fuel_type', $vehicle->fuel_type) == 'electric' ? 'selected' : '' }}>⚡ كهرباء</option>
                                <option value="hybrid" {{ old('fuel_type', $vehicle->fuel_type) == 'hybrid' ? 'selected' : '' }}>🔋 هايبرد</option>
                            </select>
                            @error('fuel_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-tachometer-alt me-1"></i>استهلاك الوقود (لتر/100كم)
                            </label>
                            <input type="number" step="0.01" class="form-control @error('fuel_consumption') is-invalid @enderror" 
                                   name="fuel_consumption" value="{{ old('fuel_consumption', $vehicle->fuel_consumption) }}">
                            @error('fuel_consumption')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-road me-1"></i>عدد الكيلومترات
                            </label>
                            <input type="number" class="form-control @error('mileage') is-invalid @enderror" 
                                   name="mileage" value="{{ old('mileage', $vehicle->mileage) }}" min="0" required>
                            @error('mileage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-info-circle me-1"></i>حالة السيارة
                            </label>
                            <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                                <option value="active" {{ old('status', $vehicle->status) == 'active' ? 'selected' : '' }}>✅ نشطة</option>
                                <option value="maintenance" {{ old('status', $vehicle->status) == 'maintenance' ? 'selected' : '' }}>🔧 في الصيانة</option>
                                <option value="out_of_service" {{ old('status', $vehicle->status) == 'out_of_service' ? 'selected' : '' }}>❌ خارج الخدمة</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- المستندات والتأمين -->
                <div class="form-section">
                    <h5><i class="fas fa-file-contract"></i>📄 المستندات والتأمين</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-file-invoice me-1"></i>رقم التأمين
                            </label>
                            <input type="text" class="form-control @error('insurance_number') is-invalid @enderror" 
                                   name="insurance_number" value="{{ old('insurance_number', $vehicle->insurance_number) }}">
                            @error('insurance_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-calendar-times me-1"></i>تاريخ انتهاء التأمين
                            </label>
                            <input type="date" class="form-control @error('insurance_expiry') is-invalid @enderror" 
                                   name="insurance_expiry" value="{{ old('insurance_expiry', $vehicle->insurance_expiry ? $vehicle->insurance_expiry->format('Y-m-d') : '') }}">
                            @error('insurance_expiry')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-file-alt me-1"></i>رقم التسجيل
                            </label>
                            <input type="text" class="form-control @error('registration_number') is-invalid @enderror" 
                                   name="registration_number" value="{{ old('registration_number', $vehicle->registration_number) }}">
                            @error('registration_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-calendar-times me-1"></i>تاريخ انتهاء الفحص
                            </label>
                            <input type="date" class="form-control @error('registration_expiry') is-invalid @enderror" 
                                   name="registration_expiry" value="{{ old('registration_expiry', $vehicle->registration_expiry ? $vehicle->registration_expiry->format('Y-m-d') : '') }}">
                            @error('registration_expiry')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- الصيانة -->
                <!--<div class="form-section">-->
                <!--    <h5><i class="fas fa-tools"></i>🔧 الصيانة</h5>-->
                <!--    <div class="row">-->
                <!--        <div class="col-md-6 mb-3">-->
                <!--            <label class="form-label">-->
                <!--                <i class="fas fa-calendar-check me-1"></i>تاريخ آخر صيانة-->
                <!--            </label>-->
                <!--            <input type="date" class="form-control @error('last_maintenance_date') is-invalid @enderror" -->
                <!--                   name="last_maintenance_date" value="{{ old('last_maintenance_date', $vehicle->last_maintenance_date ? $vehicle->last_maintenance_date->format('Y-m-d') : '') }}">-->
                <!--            @error('last_maintenance_date')-->
                <!--                <div class="invalid-feedback">{{ $message }}</div>-->
                <!--            @enderror-->
                <!--        </div>-->
                        
                <!--        <div class="col-md-6 mb-3">-->
                <!--            <label class="form-label">-->
                <!--                <i class="fas fa-calendar-plus me-1"></i>تاريخ الصيانة القادمة-->
                <!--            </label>-->
                <!--            <input type="date" class="form-control @error('next_maintenance_date') is-invalid @enderror" -->
                <!--                   name="next_maintenance_date" value="{{ old('next_maintenance_date', $vehicle->next_maintenance_date ? $vehicle->next_maintenance_date->format('Y-m-d') : '') }}">-->
                <!--            @error('next_maintenance_date')-->
                <!--                <div class="invalid-feedback">{{ $message }}</div>-->
                <!--            @enderror-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->

                <!-- معلومات إضافية -->
                <div class="form-section">
                    <h5><i class="fas fa-sticky-note"></i>📝 معلومات إضافية</h5>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">
                                <i class="fas fa-list-alt me-1"></i>المواصفات
                            </label>
                            <textarea class="form-control @error('specifications') is-invalid @enderror" 
                                      name="specifications" rows="4" placeholder="مواصفات السيارة...">{{ old('specifications', $vehicle->specifications) }}</textarea>
                            @error('specifications')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label class="form-label">
                                <i class="fas fa-comment-dots me-1"></i>ملاحظات
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      name="notes" rows="3" placeholder="أي ملاحظات إضافية...">{{ old('notes', $vehicle->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- أزرار الحفظ -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="submit" class="btn btn-success btn-custom me-2">
                                    <i class="fas fa-save me-2"></i>حفظ التعديلات
                                </button>
                                <button type="reset" class="btn btn-warning btn-custom">
                                    <i class="fas fa-redo me-2"></i>إعادة تعيين
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-info btn-custom me-2">
                                    <i class="fas fa-eye me-2"></i>عرض التفاصيل
                                </a>
                                <a href="{{ route('vehicles.index') }}" class="btn btn-secondary btn-custom">
                                    <i class="fas fa-arrow-left me-2"></i>رجوع للقائمة
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
// تعيين صورة رئيسية
document.querySelectorAll('.set-main-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const photoId = this.getAttribute('data-photo-id');
        
        // إضافة حقل مخفي للصورة الرئيسية
        let mainInput = document.querySelector('input[name="main_photo_id"]');
        if (!mainInput) {
            mainInput = document.createElement('input');
            mainInput.type = 'hidden';
            mainInput.name = 'main_photo_id';
            document.querySelector('form').appendChild(mainInput);
        }
        mainInput.value = photoId;
        
        alert('تم تعيين الصورة كرئيسية. سيتم التطبيق عند حفظ التعديلات.');
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // التحكم في ظهور/اختفاء حقل قدرة التحميل
    const vehicleTypeSelect = document.getElementById('vehicleTypeSelect');
    const loadCapacityField = document.getElementById('loadCapacityField');

    if (vehicleTypeSelect && loadCapacityField) {
        function toggleLoadCapacity() {
            if (vehicleTypeSelect.value === 'heavy') {
                loadCapacityField.style.display = 'block';
                loadCapacityField.querySelector('input').required = true;
                loadCapacityField.querySelector('label').classList.add('required-field');
            } else {
                loadCapacityField.style.display = 'none';
                loadCapacityField.querySelector('input').required = false;
                loadCapacityField.querySelector('label').classList.remove('required-field');
            }
        }

        // استمع لتغيير نوع السيارة
        vehicleTypeSelect.addEventListener('change', toggleLoadCapacity);
        
        // تطبيق عند تحميل الصفحة
        toggleLoadCapacity();
    }
});
</script>
@endsection