@extends('layouts.app')

@section('title', 'إضافة خلاطة جديدة')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">➕ إضافة خلاطة جديدة</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('mixers.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <!-- المعلومات الأساسية -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">اسم الخلاطة</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">المشروع</label>
                                    <select class="form-control" name="project_id" required>
                                        <option value="">اختر المشروع</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">نوع الخلاطة</label>
                                    <input type="text" class="form-control" name="type" required placeholder="مثال: TTC-M-100">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">بلد المنشأ</label>
                                    <input type="text" class="form-control" name="manufacturer_country">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">نوع الخلاطة</label>
                                    <select class="form-control" name="is_mobile" required>
                                        <option value="1">متنقلة</option>
                                        <option value="0">ثابتة</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- الحالة والمعلومات -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">الحالة</label>
                                    <select class="form-control" name="status" required>
                                        <option value="نشط">نشط</option>
                                        <option value="متوقف">متوقف</option>
                                        <option value="تحت الصيانة">تحت الصيانة</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">الحالة الفنية</label>
                                    <select class="form-control" name="condition" required>
                                        <option value="جيد">جيد</option>
                                        <option value="مقبول">مقبول</option>
                                        <option value="يحتاج صيانة">يحتاج صيانة</option>
                                        <option value="خارج الخدمة">خارج الخدمة</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">الموقع</label>
                                    <textarea class="form-control" name="location" rows="2" required></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">تاريخ التركيب</label>
                                            <input type="date" class="form-control" name="installation_date">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">انتهاء الضمان</label>
                                            <input type="date" class="form-control" name="warranty_expiry">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- خزانات الاسمنت -->
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0">🏭 خزانات الاسمنت</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">عدد الخزانات</label>
                                            <input type="number" class="form-control" name="cement_tanks_count" id="cement_tanks_count" min="0" value="0" onchange="generateCementTanks()">
                                        </div>
                                    </div>
                                </div>
                                <div id="cement_tanks_container" class="row"></div>
                            </div>
                        </div>
                        
                        <!-- خزانات الماء -->
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0">💧 خزانات الماء</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">عدد الخزانات</label>
                                            <input type="number" class="form-control" name="water_tanks_count" id="water_tanks_count" min="0" value="0" onchange="generateWaterTanks()">
                                        </div>
                                    </div>
                                </div>
                                <div id="water_tanks_container" class="row"></div>
                            </div>
                        </div>
                        
                        <!-- الكمبرسور -->
                        <div class="card mb-3">
                            <div class="card-header bg-warning">
                                <h6 class="mb-0">🌀 الكمبرسور</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-check-label">
                                                <input type="checkbox" class="form-check-input" name="has_compressor" id="has_compressor" value="1" onclick="toggleCompressor()">
                                                هل يوجد كمبرسور؟
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="compressor_capacity_container" style="display: none;">
                                        <div class="mb-3">
                                            <label class="form-label">سعة الكمبرسور (لتر)</label>
                                            <input type="number" class="form-control" name="compressor_capacity" min="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- الصور -->
                        <div class="card mb-3">
                            <div class="card-header bg-secondary text-white">
                                <h6 class="mb-0">📷 صور الخلاطة</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">رفع الصور</label>
                                    <input type="file" class="form-control" name="images[]" multiple accept="image/*">
                                    <small class="text-muted">يمكن رفع أكثر من صورة</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- الملاحظات -->
                        <div class="mb-3">
                            <label class="form-label">ملاحظات</label>
                            <textarea class="form-control" name="notes" rows="3"></textarea>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-success">💾 حفظ الخلاطة</button>
                            <a href="{{ route('mixers.index') }}" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function generateCementTanks() {
    const count = document.getElementById('cement_tanks_count').value;
    const container = document.getElementById('cement_tanks_container');
    container.innerHTML = '';
    
    for (let i = 1; i <= count; i++) {
        container.innerHTML += `
            <div class="col-md-6 col-lg-4 mb-2">
                <div class="input-group">
                    <span class="input-group-text">خزان ${i}</span>
                    <input type="number" class="form-control" name="cement_tanks_capacities[]" placeholder="السعة بالطن" min="0" step="0.1">
                    <span class="input-group-text">طن</span>
                </div>
            </div>
        `;
    }
}

function generateWaterTanks() {
    const count = document.getElementById('water_tanks_count').value;
    const container = document.getElementById('water_tanks_container');
    container.innerHTML = '';
    
    for (let i = 1; i <= count; i++) {
        container.innerHTML += `
            <div class="col-md-6 col-lg-4 mb-2">
                <div class="input-group">
                    <span class="input-group-text">خزان ${i}</span>
                    <input type="number" class="form-control" name="water_tanks_capacities[]" placeholder="السعة باللتر" min="0">
                    <span class="input-group-text">لتر</span>
                </div>
            </div>
        `;
    }
}

function toggleCompressor() {
    const checkbox = document.getElementById('has_compressor');
    const container = document.getElementById('compressor_capacity_container');
    
    if (checkbox.checked) {
        container.style.display = 'block';
        container.querySelector('input').required = true;
    } else {
        container.style.display = 'none';
        container.querySelector('input').required = false;
        container.querySelector('input').value = '';
    }
}
</script>
@endsection