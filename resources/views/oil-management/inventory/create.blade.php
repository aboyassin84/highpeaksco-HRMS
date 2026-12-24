{{-- resources/views/oil-management/inventory/create.blade.php --}}
@extends('layouts.app')

@section('title', 'إضافة صنف جديد')

@section('content')
<style>
    .form-card {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .form-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .form-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 25px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .form-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 4s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.05); opacity: 0.8; }
    }
    
    .form-header h4 {
        position: relative;
        z-index: 1;
    }
    
    .form-body {
        padding: 30px;
        background: white;
    }
    
    .form-control, .form-select {
        border-radius: 12px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }
    
    .btn-cancel {
        background: #e9ecef;
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: bold;
        color: #6c757d;
        transition: all 0.3s ease;
    }
    
    .btn-cancel:hover {
        background: #dee2e6;
        transform: translateY(-2px);
    }
    
    .info-box {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        padding: 15px;
        margin-top: 20px;
    }
    
    .interval-box {
        background: #e8f4fd;
        border-right: 4px solid #667eea;
        border-radius: 12px;
        padding: 15px;
        margin-top: 15px;
    }
    
    .required-field::after {
        content: '*';
        color: #dc3545;
        margin-right: 4px;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="form-card">
                <div class="form-header text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i> إضافة صنف جديد
                    </h4>
                    <p class="mb-0 mt-2 opacity-75">أضف نوع جديد من الزيوت أو الفلاتر إلى المخزون</p>
                </div>
                <div class="form-body">
                    <form action="{{ route('oil-management.inventory.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-tag text-primary me-1"></i> اسم الصنف
                            </label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="مثال: زيت محرك 20w50 أو فلتر زيت" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-layer-group text-primary me-1"></i> نوع الصنف
                            </label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" id="typeSelect" required>
                                <option value="">-- اختر النوع --</option>
                                <option value="oil">
                                    <i class="fas fa-tint me-2"></i> زيت
                                </option>
                                <option value="filter">
                                    <i class="fas fa-filter me-2"></i> فلتر
                                </option>
                            </select>
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">
                                    <i class="fas fa-cubes text-primary me-1"></i> الكمية الافتتاحية
                                </label>
                                <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                       step="0.01" min="0" required placeholder="0.00">
                                @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-chart-line text-primary me-1"></i> الحد الأدنى للتنبيه
                                </label>
                                <input type="number" name="minimum_quantity" class="form-control" step="0.01" min="0" value="0" placeholder="0">
                                <small class="text-muted">لتنبيه عند نقص المخزون</small>
                            </div>
                        </div>
                        <div class="mb-3" id="categoryDiv">
                            <label class="form-label">
                                <i class="fas fa-chart-simple text-primary me-1"></i> ملاحظات
                            </label>
                            <input type="text" name="category" class="form-control" id="categoryInput">
                            <small class="text-muted" id="categoryHint"></small>
                        </div>
                        {{-- حقل المسافة بين الصرفات - يظهر فقط للزيوت --}}
                        <div class="mb-3" id="intervalDiv" style="display: none;">
                            <label class="form-label">
                                <i class="fas fa-road text-primary me-1"></i> المسافة بين كل صرف وآخر (كيلومتر)
                            </label>
                            <input type="number" name="maintenance_interval" id="maintenanceInterval" class="form-control" 
                                   step="500" min="0" placeholder="مثال: 5000 كم">
                            <div class="form-text text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                هذا الحقل خاص بالزيوت فقط - يحدد كل كم كيلومتر يتم صرف هذا الزيت
                            </div>
                        </div>
                        
                        {{-- معلومات توضيحية عن الصرف الدوري --}}
                        <div class="interval-box" id="intervalInfo" style="display: none;">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-calculator text-primary fa-2x me-3"></i>
                                <div>
                                    <strong class="text-dark">📏 كيف يعمل نظام الصرف الدوري؟</strong>
                                    <div class="small text-muted mt-2" id="intervalExample">
                                        مثال: إذا حددت المسافة بـ <strong class="text-primary">5000 كم</strong>
                                    </div>
                                    <ul class="small mt-2 mb-0 text-muted" id="intervalExplanation">
                                        <li>📊 عند صرف الزيت على عداد <strong>10000 كم</strong>، سيكون الصرف القادم عند <strong>15000 كم</strong></li>
                                        <li>⚠️ عند إدخال عداد <strong>14500 كم</strong>، سيظهر تنبيه "متبقي 500 كم حتى الصرف"</li>
                                        <li>🔴 عند إدخال عداد <strong>16000 كم</strong>، سيظهر تنبيه "متأخر 1000 كم عن موعد الصرف"</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3" id="unitDiv">
                            <label class="form-label">
                                <i class="fas fa-ruler text-primary me-1"></i> وحدة القياس
                            </label>
                            <input type="text" name="unit" class="form-control" id="unitInput" readonly>
                        </div>
                        
                        <div class="info-box">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-lightbulb text-warning fa-2x me-3"></i>
                                <div>
                                    <strong class="text-dark">نصائح:</strong>
                                    <p class="mb-0 small text-muted">
                                        - استخدم أسماء واضحة ومحددة للأصناف<br>
                                        - حدد الحد الأدنى لتنبيهك عند نقص المخزون<br>
                                        - يمكنك إضافة كميات إضافية لاحقاً من لوحة التحكم
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between gap-3 mt-4">
                            <a href="{{ route('oil-management.index') }}" class="btn btn-cancel w-50">
                                <i class="fas fa-times me-2"></i> إلغاء
                            </a>
                            <button type="submit" class="btn btn-submit text-white w-50">
                                <i class="fas fa-save me-2"></i> حفظ الصنف
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#typeSelect').change(function() {
        const type = $(this).val();
        const categoryInput = $('#categoryInput');
        const categoryHint = $('#categoryHint');
        
        if(type === 'oil') {
            // تنسيق للزيوت
            $('#unitInput').val('لتر');
            categoryInput.attr('placeholder', 'مثال: 20w50, 10w40, 5w30 (لزوجة الزيت)');
            categoryHint.html('<i class="fas fa-info-circle me-1"></i> يفضل إدخال لزوجة الزيت مثل 20w50');
            categoryHint.css('color', '#28a745');
            
            // إظهار حقل المسافة والمعلومات التوضيحية
            $('#intervalDiv').slideDown(300);
            $('#intervalInfo').slideDown(300);
            
            // تحديث المثال التوضيحي عند إدخال قيمة
            updateIntervalExample();
            
        } else if(type === 'filter') {
            // تنسيق للفلاتر
            $('#unitInput').val('قطعة');
            categoryInput.attr('placeholder', 'مثال: زيت, هواء, بنزين, مكيف (نوع الفلتر)');
            categoryHint.html('<i class="fas fa-info-circle me-1"></i> اختر نوع الفلتر: زيت / هواء / بنزين / مكيف');
            categoryHint.css('color', '#28a745');
            
            // إخفاء حقول المسافة
            $('#intervalDiv').slideUp(300);
            $('#intervalInfo').slideUp(300);
            $('#maintenanceInterval').val('');
            
        } else {
            $('#unitInput').val('');
            categoryInput.attr('placeholder', 'اختر نوع الصنف أولاً');
            categoryHint.html('');
            $('#intervalDiv').hide();
            $('#intervalInfo').hide();
        }
    });
    
    // تحديث المثال التوضيحي عند تغيير قيمة المسافة
    function updateIntervalExample() {
        const interval = $('#maintenanceInterval').val();
        if(interval && interval > 0) {
            const numInterval = parseInt(interval);
            $('#intervalExample').html(`مثال: إذا حددت المسافة بـ <strong class="text-primary">${numInterval.toLocaleString()} كم</strong>`);
            $('#intervalExplanation').html(`
                <li>📊 عند صرف الزيت على عداد <strong>10000 كم</strong>، سيكون الصرف القادم عند <strong>${(10000 + numInterval).toLocaleString()} كم</strong></li>
                <li>⚠️ عند إدخال عداد <strong>${(10000 + numInterval - 500).toLocaleString()} كم</strong>، سيظهر تنبيه "متبقي 500 كم حتى الصرف"</li>
                <li>🔴 عند إدخال عداد <strong>${(10000 + numInterval + 1000).toLocaleString()} كم</strong>، سيظهر تنبيه "متأخر 1000 كم عن موعد الصرف"</li>
            `);
        } else {
            $('#intervalExample').html(`مثال: إذا حددت المسافة بـ <strong class="text-primary">5000 كم</strong>`);
            $('#intervalExplanation').html(`
                <li>📊 عند صرف الزيت على عداد <strong>10000 كم</strong>، سيكون الصرف القادم عند <strong>15000 كم</strong></li>
                <li>⚠️ عند إدخال عداد <strong>14500 كم</strong>، سيظهر تنبيه "متبقي 500 كم حتى الصرف"</li>
                <li>🔴 عند إدخال عداد <strong>16000 كم</strong>، سيظهر تنبيه "متأخر 1000 كم عن موعد الصرف"</li>
            `);
        }
    }
    
    $('#maintenanceInterval').on('input', function() {
        updateIntervalExample();
    });
</script>
@endsection