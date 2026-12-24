@extends('layouts.app')

@section('title', 'إضافة صيانة - ' . $vehicle->name)

@section('content')
<style>
    .maintenance-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .part-row {
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
        background: #f8f9fa;
    }
    
    .image-preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }
    
    .image-preview {
        position: relative;
        width: 100px;
        height: 100px;
        border: 2px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .remove-image {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(255,0,0,0.7);
        color: white;
        border: none;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        cursor: pointer;
    }
    
    .file-input-label {
        cursor: pointer;
        padding: 10px 20px;
        border: 2px dashed #007bff;
        border-radius: 8px;
        text-align: center;
        background: #f8f9fa;
        transition: all 0.3s;
    }
    
    .file-input-label:hover {
        background: #e9ecef;
        border-color: #0056b3;
    }
</style>

<div class="container-fluid py-4">
    <!-- رأس الصفحة -->
    <div class="maintenance-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-2">إضافة صيانة جديدة</h1>
                <p class="lead mb-0">
                    <span class="badge bg-light text-dark fs-6 me-2">{{ $vehicle->name }}</span>
                    <span class="badge bg-warning fs-6 me-2">{{ $vehicle->plate_number }}</span>
                </p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('vehicles.maintenance.index', $vehicle->id) }}" class="btn btn-outline-light">
                    <i class="fas fa-arrow-left me-2"></i>رجوع للسجل
                </a>
            </div>
        </div>
    </div>

    <!-- نموذج إضافة الصيانة -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-plus me-2"></i>بيانات الصيانة
            </h5>
        </div>
        <div class="card-body" id="container">
            <form action="{{ route('vehicles.maintenance.store', $vehicle->id) }}" method="POST" id="maintenanceForm" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="maintenance_date" class="form-label">تاريخ الصيانة *</label>
                            <input type="date" class="form-control" id="maintenance_date" name="maintenance_date" 
                                   value="{{ old('maintenance_date', date('Y-m-d')) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="maintenance_type" class="form-label">نوع الصيانة *</label>
                            <select class="form-select" id="maintenance_type" name="maintenance_type" required>
                                <option value="">اختر نوع الصيانة</option>
                                <option value="صيانة دورية" {{ old('maintenance_type') == 'صيانة دورية' ? 'selected' : '' }}>صيانة دورية</option>
                                <option value="صيانة وقائية" {{ old('maintenance_type') == 'صيانة وقائية' ? 'selected' : '' }}>صيانة وقائية</option>
                                <option value="صيانة طارئة" {{ old('maintenance_type') == 'صيانة طارئة' ? 'selected' : '' }}>صيانة طارئة</option>
                                <option value="إصلاح عطل" {{ old('maintenance_type') == 'إصلاح عطل' ? 'selected' : '' }}>إصلاح عطل</option>
                                <option value="تغيير زيت" {{ old('maintenance_type') == 'تغيير زيت' ? 'selected' : '' }}>تغيير زيت</option>
                                <option value="تغيير إطارات" {{ old('maintenance_type') == 'تغيير إطارات' ? 'selected' : '' }}>تغيير إطارات</option>
                                <option value="فحص فني" {{ old('maintenance_type') == 'فحص فني' ? 'selected' : '' }}>فحص فني</option>
                                <option value="صيانة كهرباء" {{ old('maintenance_type') == 'صيانة كهرباء' ? 'selected' : '' }}>صيانة كهرباء</option>
                                <option value="صيانة ميكانيكا" {{ old('maintenance_type') == 'صيانة ميكانيكا' ? 'selected' : '' }}>صيانة ميكانيكا</option>
                                <option value="تنظيف و غسيل" {{ old('maintenance_type') == 'تنظيف و غسيل' ? 'selected' : '' }}>تنظيف و غسيل</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">وصف الصيانة *</label>
                    <textarea class="form-control" id="description" name="description" rows="3" 
                              placeholder="وصف الأعمال المنفذة في الصيانة..." required>{{ old('description') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="mileage" class="form-label">عدد الكيلومترات *</label>
                            <input type="number" class="form-control" id="mileage" name="mileage" 
                                   value="{{ old('mileage', $vehicle->mileage) }}" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="labor_cost" class="form-label">أجرة الفني (دينار) *</label>
                            <input type="number" step="0.01" class="form-control" id="labor_cost" name="labor_cost" 
                                   value="{{ old('labor_cost', 0) }}" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="technician" class="form-label">اسم الفني</label>
                            <input type="text" class="form-control" id="technician" name="technician" 
                                   value="{{ old('technician') }}" placeholder="اسم الفني">
                        </div>
                    </div>
                </div>

                <!-- رفع الصور -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6>صور الصيانة (فواتير، قطع غيار، إلخ)</h6>
                        <small class="text-muted">يمكن رفع أكثر من صورة</small>
                    </div>
                    
                    <label for="images" class="file-input-label w-100">
                        <i class="fas fa-cloud-upload-alt me-2"></i>
                        <span>اختر الصور أو اسحبها هنا</span>
                        <input type="file" class="d-none" id="images" name="images[]" multiple 
                               accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                    </label>
                    
                    <div class="image-preview-container" id="imagePreviewContainer">
                        <!-- معاينة الصور تظهر هنا -->
                    </div>
                    
                    <small class="text-muted">الحد الأقصى لحجم الصورة: 5MB. الأنواع المسموحة: JPEG, PNG, JPG, GIF, WEBP</small>
                </div>

                <!-- قطع الغيار -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6>قطع الغيار المستخدمة</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addPart">
                            <i class="fas fa-plus me-1"></i>إضافة قطعة
                        </button>
                    </div>
                    
                    <div id="partsContainer">
                        <!-- سيتم إضافة قطع الغيار هنا ديناميكياً -->
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <strong>إجمالي قطع الغيار: <span id="totalPartsCost">0.00</span> دينار</strong>
                        </div>
                        <div class="col-md-4">
                            <strong>أجرة الفني: <span id="laborCostDisplay">0.00</span> دينار</strong>
                        </div>
                        <div class="col-md-4">
                            <strong>التكلفة الإجمالية: <span id="totalCost">0.00</span> دينار</strong>
                        </div>
                    </div>
                </div>

                <!-- الصيانة القادمة -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="next_maintenance_date" class="form-label">موعد الصيانة القادمة</label>
                            <input type="date" class="form-control" id="next_maintenance_date" name="next_maintenance_date" 
                                   value="{{ old('next_maintenance_date') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="next_maintenance_km" class="form-label">الكيلومتر للصيانة القادمة</label>
                            <input type="number" class="form-control" id="next_maintenance_km" name="next_maintenance_km" 
                                   value="{{ old('next_maintenance_km') }}" min="0">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">ملاحظات إضافية</label>
                    <textarea class="form-control" id="notes" name="notes" rows="2" 
                              placeholder="أي ملاحظات إضافية عن الصيانة...">{{ old('notes') }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('vehicles.maintenance.index', $vehicle->id) }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>إلغاء
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>حفظ الصيانة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let partCounter = 0;
    const partsContainer = document.getElementById('partsContainer');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const fileInput = document.getElementById('images');
    let selectedFiles = [];
    
    // معالجة رفع الصور
    fileInput.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        
        files.forEach(file => {
            if (!file.type.startsWith('image/')) return;
            
            selectedFiles.push(file);
            
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.createElement('div');
                preview.className = 'image-preview';
                preview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="remove-image" onclick="removeImagePreview(this)">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                imagePreviewContainer.appendChild(preview);
            };
            reader.readAsDataURL(file);
        });
        
        // تحديث الـ input مع الملفات المختارة
        updateFileInput();
    });
    
    // دالة لتحديث الـ input
    function updateFileInput() {
        const dt = new DataTransfer();
        selectedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    }
    
    // دالة حذف معاينة الصورة
    window.removeImagePreview = function(button) {
        const preview = button.closest('.image-preview');
        const index = Array.from(imagePreviewContainer.children).indexOf(preview);
        
        if (index !== -1) {
            selectedFiles.splice(index, 1);
            preview.remove();
            updateFileInput();
        }
    };
    
    // إضافة قطعة غيار جديدة
    document.getElementById('addPart').addEventListener('click', function() {
        addPartRow();
    });
    
    // تحديث التكاليف
    function updateCosts() {
        let totalParts = 0;
        
        // حساب إجمالي قطع الغيار
        document.querySelectorAll('.part-total').forEach(element => {
            totalParts += parseFloat(element.value) || 0;
        });
        
        const laborCost = parseFloat(document.getElementById('labor_cost').value) || 0;
        const totalCost = totalParts + laborCost;
        
        document.getElementById('totalPartsCost').textContent = totalParts.toFixed(2);
        document.getElementById('laborCostDisplay').textContent = laborCost.toFixed(2);
        document.getElementById('totalCost').textContent = totalCost.toFixed(2);
    }
    
    // إضافة صف قطعة غيار
    function addPartRow(partData = {}) {
        partCounter++;
        const partRow = document.createElement('div');
        partRow.className = 'part-row';
        partRow.innerHTML = `
            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control part-name" name="parts[${partCounter}][part_name]" 
                           placeholder="اسم القطعة" value="${partData.part_name || ''}" required>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control part-quantity" name="parts[${partCounter}][quantity]" 
                           value="${partData.quantity || 1}" min="1" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" class="form-control part-unit-cost" name="parts[${partCounter}][unit_cost]" 
                           value="${partData.unit_cost || 0}" min="0" step="0.01" required>
                </div>
                <div class="col-md-2">
                    <input type="text" class="form-control" name="parts[${partCounter}][supplier]" 
                           value="${partData.supplier || ''}" placeholder="المورد">
                </div>
                <div class="col-md-2">
                    <input type="hidden" class="part-total" value="0">
                    <button type="button" class="btn btn-sm btn-danger remove-part">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-12">
                    <small class="text-muted">الإجمالي: <span class="part-total-display">0.00</span> دينار</small>
                </div>
            </div>
        `;
        
        partsContainer.appendChild(partRow);
        
        // إضافة event listeners للعناصر الجديدة
        const quantityInput = partRow.querySelector('.part-quantity');
        const unitCostInput = partRow.querySelector('.part-unit-cost');
        const removeBtn = partRow.querySelector('.remove-part');
        
        function calculatePartTotal() {
            const quantity = parseFloat(quantityInput.value) || 0;
            const unitCost = parseFloat(unitCostInput.value) || 0;
            const total = quantity * unitCost;
            
            partRow.querySelector('.part-total').value = total;
            partRow.querySelector('.part-total-display').textContent = total.toFixed(2);
            updateCosts();
        }
        
        quantityInput.addEventListener('input', calculatePartTotal);
        unitCostInput.addEventListener('input', calculatePartTotal);
        
        removeBtn.addEventListener('click', function() {
            partRow.remove();
            updateCosts();
        });
        
        // حساب القيمة الأولية
        calculatePartTotal();
    }
    
    // تحديث التكاليف عند تغيير أجرة الفني
    document.getElementById('labor_cost').addEventListener('input', updateCosts);
    
    // إضافة قطعة غيار افتراضية عند التحميل
    addPartRow();
});
</script>
@endsection