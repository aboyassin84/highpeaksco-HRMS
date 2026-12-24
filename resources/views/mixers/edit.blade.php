@extends('layouts.app')

@section('title', 'تعديل الخلاطة: ' . $mixer->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-10 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-warning position-relative">
                    <a href="{{ route('mixers.show', $mixer->id) }}" class="btn btn-outline-light position-absolute start-0 ms-3">
                        🔙 العودة
                    </a>
                    <h4 class="mb-0">✏️ تعديل الخلاطة: {{ $mixer->name }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('mixers.update', $mixer->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- المعلومات الأساسية -->
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0">📋 المعلومات الأساسية</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">اسم الخلاطة <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="name" value="{{ old('name', $mixer->name) }}" required>
                                            @error('name')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">المشروع <span class="text-danger">*</span></label>
                                            <select class="form-control" name="project_id" required>
                                                <option value="">اختر المشروع</option>
                                                @foreach($projects as $project)
                                                    <option value="{{ $project->id }}" {{ old('project_id', $mixer->project_id) == $project->id ? 'selected' : '' }}>
                                                        {{ $project->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('project_id')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">نوع الخلاطة <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="type" value="{{ old('type', $mixer->type) }}" required placeholder="مثال: TTC-M-100">
                                            @error('type')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">بلد المنشأ</label>
                                            <input type="text" class="form-control" name="manufacturer_country" value="{{ old('manufacturer_country', $mixer->manufacturer_country) }}">
                                            @error('manufacturer_country')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card mb-3">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0">📍 معلومات الموقع والحالة</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">الموقع <span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="location" rows="2" required>{{ old('location', $mixer->location) }}</textarea>
                                            @error('location')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">نوع الخلاطة <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="is_mobile" required>
                                                        <option value="1" {{ old('is_mobile', $mixer->is_mobile) == 1 ? 'selected' : '' }}>متنقلة</option>
                                                        <option value="0" {{ old('is_mobile', $mixer->is_mobile) == 0 ? 'selected' : '' }}>ثابتة</option>
                                                    </select>
                                                    @error('is_mobile')
                                                        <div class="text-danger small">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">الحالة <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="status" required>
                                                        <option value="نشط" {{ old('status', $mixer->status) == 'نشط' ? 'selected' : '' }}>نشط</option>
                                                        <option value="متوقف" {{ old('status', $mixer->status) == 'متوقف' ? 'selected' : '' }}>متوقف</option>
                                                        <option value="تحت الصيانة" {{ old('status', $mixer->status) == 'تحت الصيانة' ? 'selected' : '' }}>تحت الصيانة</option>
                                                    </select>
                                                    @error('status')
                                                        <div class="text-danger small">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- الحالة الفنية والمواعيد -->
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header bg-warning text-white">
                                        <h6 class="mb-0">⚙️ الحالة الفنية</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">الحالة الفنية <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="condition" required>
                                                        <option value="جيد" {{ old('condition', $mixer->condition) == 'جيد' ? 'selected' : '' }}>جيد</option>
                                                        <option value="مقبول" {{ old('condition', $mixer->condition) == 'مقبول' ? 'selected' : '' }}>مقبول</option>
                                                        <option value="يحتاج صيانة" {{ old('condition', $mixer->condition) == 'يحتاج صيانة' ? 'selected' : '' }}>يحتاج صيانة</option>
                                                        <option value="خارج الخدمة" {{ old('condition', $mixer->condition) == 'خارج الخدمة' ? 'selected' : '' }}>خارج الخدمة</option>
                                                    </select>
                                                    @error('condition')
                                                        <div class="text-danger small">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">الحالة العامة</label>
                                                    <div class="form-check form-switch mt-2">
                                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                                               value="1" {{ old('is_active', $mixer->is_active) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="is_active">
                                                            <span id="status-label">{{ $mixer->is_active ? 'نشط' : 'غير نشط' }}</span>
                                                        </label>
                                                    </div>
                                                    @error('is_active')
                                                        <div class="text-danger small">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">تاريخ التركيب</label>
                                                    <input type="date" class="form-control" name="installation_date" 
                                                           value="{{ old('installation_date', $mixer->installation_date ? $mixer->installation_date->format('Y-m-d') : '') }}">
                                                    @error('installation_date')
                                                        <div class="text-danger small">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">انتهاء الضمان</label>
                                                    <input type="date" class="form-control" name="warranty_expiry" 
                                                           value="{{ old('warranty_expiry', $mixer->warranty_expiry ? $mixer->warranty_expiry->format('Y-m-d') : '') }}">
                                                    @error('warranty_expiry')
                                                        <div class="text-danger small">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- الصور الحالية -->
                                @if($mixer->images->count() > 0)
                                <div class="card mb-3">
                                    <div class="card-header bg-secondary text-white">
                                        <h6 class="mb-0">📷 الصور الحالية</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            @foreach($mixer->images as $image)
                                            <div class="col-md-4 col-6 mb-3">
                                                <div class="position-relative">
                                                    <img src="{{ asset('public/storage/' . $image->image_path) }}" 
                                                         class="img-thumbnail w-100" 
                                                         alt="صورة الخلاطة"
                                                         style="height: 100px; object-fit: cover;">
                                                    
                                                    <div class="position-absolute top-0 end-0 m-1">
                                                        @if($image->is_primary)
                                                            <span class="badge bg-success">أساسية</span>
                                                        @else
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-outline-primary set-primary-btn"
                                                                    data-image-id="{{ $image->id }}"
                                                                    onclick="setPrimaryImage({{ $image->id }})">
                                                                تعيين أساسية
                                                            </button>
                                                        @endif
                                                    </div>
                                                    
                                                    <div class="position-absolute top-0 start-0 m-1">
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-danger delete-image-btn"
                                                                data-image-id="{{ $image->id }}"
                                                                onclick="deleteImage({{ $image->id }})">
                                                            حذف
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                <!-- رفع صور جديدة -->
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0">📸 إضافة صور جديدة</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">رفع صور إضافية</label>
                                            <input type="file" class="form-control" name="images[]" multiple accept="image/*">
                                            <small class="text-muted">يمكن رفع أكثر من صورة (الحد الأقصى 5MB لكل صورة)</small>
                                            @error('images.*')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- خزانات الاسمنت -->
                        <div class="card mb-3">
                            <div class="card-header bg-warning text-white">
                                <h6 class="mb-0">🏭 خزانات الاسمنت</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">عدد الخزانات</label>
                                            <input type="number" class="form-control" name="cement_tanks_count" 
                                                   id="cement_tanks_count" min="0" value="{{ old('cement_tanks_count', $mixer->cement_tanks ? count($mixer->cement_tanks) : 0) }}"
                                                   onchange="generateCementTanks()">
                                            @error('cement_tanks_count')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div id="cement_tanks_container" class="row">
                                    @if($mixer->cement_tanks && count($mixer->cement_tanks) > 0)
                                        @foreach($mixer->cement_tanks as $index => $capacity)
                                            <div class="col-md-4 mb-2">
                                                <div class="input-group">
                                                    <span class="input-group-text">خزان {{ $index + 1 }}</span>
                                                    <input type="number" class="form-control" name="cement_tanks_capacities[]" 
                                                           placeholder="السعة بالطن" min="0" step="0.1"
                                                           value="{{ old('cement_tanks_capacities.' . $index, $capacity) }}">
                                                    <span class="input-group-text">طن</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                @error('cement_tanks_capacities.*')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- خزانات الماء -->
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0">💧 خزانات الماء</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">عدد الخزانات</label>
                                            <input type="number" class="form-control" name="water_tanks_count" 
                                                   id="water_tanks_count" min="0" value="{{ old('water_tanks_count', $mixer->water_tanks ? count($mixer->water_tanks) : 0) }}"
                                                   onchange="generateWaterTanks()">
                                            @error('water_tanks_count')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div id="water_tanks_container" class="row">
                                    @if($mixer->water_tanks && count($mixer->water_tanks) > 0)
                                        @foreach($mixer->water_tanks as $index => $capacity)
                                            <div class="col-md-4 mb-2">
                                                <div class="input-group">
                                                    <span class="input-group-text">خزان {{ $index + 1 }}</span>
                                                    <input type="number" class="form-control" name="water_tanks_capacities[]" 
                                                           placeholder="السعة باللتر" min="0"
                                                           value="{{ old('water_tanks_capacities.' . $index, $capacity) }}">
                                                    <span class="input-group-text">لتر</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                @error('water_tanks_capacities.*')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- الكمبرسور -->
                        <div class="card mb-3">
                            <div class="card-header bg-dark text-white">
                                <h6 class="mb-0">🌀 الكمبرسور</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-check-label fw-bold">
                                                <input type="checkbox" class="form-check-input" name="has_compressor" 
                                                       id="has_compressor" value="1" 
                                                       {{ old('has_compressor', $mixer->has_compressor) ? 'checked' : '' }}
                                                       onclick="toggleCompressor()">
                                                هل يوجد كمبرسور؟
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="compressor_capacity_container" style="{{ old('has_compressor', $mixer->has_compressor) ? '' : 'display: none;' }}">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">سعة الكمبرسور (لتر)</label>
                                            <input type="number" class="form-control" name="compressor_capacity" 
                                                   min="0" value="{{ old('compressor_capacity', $mixer->compressor_capacity) }}">
                                            @error('compressor_capacity')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- الملاحظات -->
                        <div class="card mb-3">
                            <div class="card-header bg-secondary text-white">
                                <h6 class="mb-0">📝 الملاحظات</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <textarea class="form-control" name="notes" rows="4">{{ old('notes', $mixer->notes) }}</textarea>
                                    @error('notes')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- أزرار الإجراءات -->
                        <div class="text-center mt-4">
                            <div class="btn-group" role="group">
                                <a href="{{ route('mixers.show', $mixer->id) }}" class="btn btn-secondary">
                                    ❌ إلغاء
                                </a>
                                <button type="submit" class="btn btn-success">
                                    💾 حفظ التعديلات
                                </button>
                                <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                                    🗑️ حذف الخلاطة
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <!-- نموذج حذف منفصل -->
                    <form id="delete-form" action="{{ route('mixers.destroy', $mixer->id) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card-header h6 {
        font-weight: bold;
    }
    
    .form-label {
        font-weight: 500;
    }
    
    .input-group-text {
        background-color: #f8f9fa;
        font-weight: 500;
    }
    
    .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
    
    .set-primary-btn {
        font-size: 11px;
        padding: 2px 8px;
    }
    
    .delete-image-btn {
        font-size: 11px;
        padding: 2px 8px;
    }
</style>

<script>
    // تهيئة الحقول عند تحميل الصفحة
    document.addEventListener('DOMContentLoaded', function() {
        // تحديث حالة الكمبرسور
        toggleCompressor();
        
        // تحديث تسمية حالة النشاط
        updateStatusLabel();
        
        // إضافة مستمع لتغيير حالة النشاط
        document.getElementById('is_active').addEventListener('change', updateStatusLabel);
    });
    
    // توليد حقول خزانات الاسمنت
    function generateCementTanks() {
        const count = document.getElementById('cement_tanks_count').value;
        const container = document.getElementById('cement_tanks_container');
        container.innerHTML = '';
        
        for (let i = 1; i <= count; i++) {
            container.innerHTML += `
                <div class="col-md-4 mb-2">
                    <div class="input-group">
                        <span class="input-group-text">خزان ${i}</span>
                        <input type="number" class="form-control" name="cement_tanks_capacities[]" placeholder="السعة بالطن" min="0" step="0.1">
                        <span class="input-group-text">طن</span>
                    </div>
                </div>
            `;
        }
    }
    
    // توليد حقول خزانات الماء
    function generateWaterTanks() {
        const count = document.getElementById('water_tanks_count').value;
        const container = document.getElementById('water_tanks_container');
        container.innerHTML = '';
        
        for (let i = 1; i <= count; i++) {
            container.innerHTML += `
                <div class="col-md-4 mb-2">
                    <div class="input-group">
                        <span class="input-group-text">خزان ${i}</span>
                        <input type="number" class="form-control" name="water_tanks_capacities[]" placeholder="السعة باللتر" min="0">
                        <span class="input-group-text">لتر</span>
                    </div>
                </div>
            `;
        }
    }
    
    // تبديل حالة الكمبرسور
    function toggleCompressor() {
        const checkbox = document.getElementById('has_compressor');
        const container = document.getElementById('compressor_capacity_container');
        
        if (checkbox.checked) {
            container.style.display = 'block';
            const input = container.querySelector('input');
            if (input) input.required = true;
        } else {
            container.style.display = 'none';
            const input = container.querySelector('input');
            if (input) {
                input.required = false;
                input.value = '';
            }
        }
    }
    
    // تحديث تسمية حالة النشاط
    function updateStatusLabel() {
        const checkbox = document.getElementById('is_active');
        const label = document.getElementById('status-label');
        label.textContent = checkbox.checked ? 'نشط' : 'غير نشط';
    }
    
    // تأكيد الحذف
    function confirmDelete() {
        if (confirm('هل أنت متأكد من حذف الخلاطة "{{ $mixer->name }}"؟ هذا الإجراء لا يمكن التراجع عنه.')) {
            document.getElementById('delete-form').submit();
        }
    }
    
    // تعيين صورة كأساسية
    function setPrimaryImage(imageId) {
        if (confirm('هل تريد تعيين هذه الصورة كصورة أساسية للخلاطة؟')) {
            fetch(`{{ route('mixers.images.primary', ['mixer' => $mixer->id, 'image' => '__IMAGE_ID__']) }}`.replace('__IMAGE_ID__', imageId), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء تعيين الصورة كأساسية');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء تعيين الصورة كأساسية');
            });
        }
    }
    
    // حذف صورة
    function deleteImage(imageId) {
        if (confirm('هل تريد حذف هذه الصورة؟ هذا الإجراء لا يمكن التراجع عنه.')) {
            fetch(`{{ route('mixers.images.destroy', ['image' => '__IMAGE_ID__']) }}`.replace('__IMAGE_ID__', imageId), {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف الصورة');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء حذف الصورة');
            });
        }
    }
    
    // التحقق من صحة النموذج قبل الإرسال
    document.querySelector('form').addEventListener('submit', function(event) {
        const hasCompressor = document.getElementById('has_compressor').checked;
        const compressorCapacity = document.querySelector('input[name="compressor_capacity"]');
        
        if (hasCompressor && (!compressorCapacity || !compressorCapacity.value)) {
            event.preventDefault();
            alert('يرجى إدخال سعة الكمبرسور');
            return false;
        }
        
        return true;
    });
</script>
@endsection