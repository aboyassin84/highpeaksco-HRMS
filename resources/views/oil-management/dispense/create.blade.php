{{-- resources/views/oil-management/dispense/create.blade.php --}}
@extends('layouts.app')

@section('title', 'صرف زيوت وفلاتر')

@section('content')
<style>
    .dispense-card {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .dispense-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        padding: 20px 25px;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 3px solid #28a745;
        display: inline-block;
    }
    
    .oil-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 16px;
        margin-bottom: 25px;
    }
    
    .filters-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 16px;
        margin-bottom: 25px;
    }
    
    .filter-row {
        background: white;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 10px;
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }
    
    .filter-row:hover {
        background: #e9ecef;
        transform: translateX(5px);
    }
    
    .btn-add-filter {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 8px 20px;
        margin-top: 10px;
        transition: all 0.3s ease;
    }
    
    .btn-add-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(240, 147, 251, 0.4);
    }
    
    .btn-submit-dispense {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    
    .btn-submit-dispense:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
    }
    
    .info-badge {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 20px;
        border-right: 4px solid #28a745;
    }
    
    .required-indicator {
        color: #dc3545;
        font-size: 14px;
    }
    
    .optional-indicator {
        color: #6c757d;
        font-size: 12px;
    }
    
    .filter-type-badge {
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 20px;
    }
    
    /* تنسيقات التنبيهات */
    .alert-maintenance {
        background: #fff3cd;
        border-right: 4px solid #ffc107;
        padding: 12px 15px;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    
    .alert-overdue {
        background: #f8d7da;
        border-right: 4px solid #dc3545;
        padding: 12px 15px;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    
    .alert-good {
        background: #d4edda;
        border-right: 4px solid #28a745;
        padding: 12px 15px;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    
    .alert-info-oil {
        background: linear-gradient(135deg, #e8f4fd 0%, #d1ecf1 100%);
        border-right: 4px solid #17a2b8;
        padding: 12px 15px;
        border-radius: 10px;
        margin-bottom: 15px;
    }
</style>

<div class="container-fluid">
    <div class="dispense-card card shadow-sm">
        <div class="dispense-header text-white">
            <h5 class="mb-0">
                <i class="fas fa-hand-holding-heart me-2"></i> صرف زيوت وفلاتر للسيارات
            </h5>
            <small class="opacity-75">تسجيل عملية صرف جديدة - يمكن صرف زيت فقط أو فلتر فقط أو كليهما</small>
        </div>
        <div class="card-body p-4">
            <!-- معلومات إرشادية -->
            <div class="info-badge d-flex align-items-center">
                <i class="fas fa-info-circle text-success fa-2x me-3"></i>
                <div>
                    <strong class="text-dark">تعليمات الصرف:</strong>
                    <p class="mb-0 small text-muted">
                        - يمكن صرف <strong>زيت واحد فقط</strong> لكل عملية صرف<br>
                        - يمكن صرف <strong>فلاتر متعددة</strong> (فلتر زيت، فلتر هواء، فلتر بنزين، فلتر مكيف)<br>
                        - يمكن صرف <strong>زيت فقط</strong> أو <strong>فلتر فقط</strong> أو <strong>كليهما</strong>
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('oil-management.dispense.store') }}" id="dispenseForm">
                @csrf
                
                <!-- اختيار السيارة والمشروع -->
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-building text-primary me-1"></i> المشروع <span class="text-danger">*</span>
                        </label>
                        <select name="project_id" id="projectSelect" class="form-select" required style="border-radius: 12px;">
                            <option value="">-- اختر المشروع --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                    🏢 {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-user-tie text-primary me-1"></i> الموظف/المدير <span class="text-danger">*</span>
                        </label>
                        <select name="person_id" id="personSelect" class="form-select" required disabled style="border-radius: 12px;">
                            <option value="">-- اختر المشروع أولاً --</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-car text-primary me-1"></i> السيارة <span class="text-danger">*</span>
                        </label>
                        <select name="vehicle_id" id="vehicleSelect" class="form-select" required disabled style="border-radius: 12px;">
                            <option value="">-- اختر الشخص أولاً --</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-tachometer-alt text-primary me-1"></i> عدد الكيلومترات <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="current_mileage" id="currentMileage" class="form-control" required min="0" placeholder="أدخل قراءة العداد" style="border-radius: 12px;">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-calendar-alt text-primary me-1"></i> تاريخ الصرف <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="dispense_date" class="form-control" value="{{ date('Y-m-d') }}" required style="border-radius: 12px;">
                    </div>
                </div>
                
                <hr class="my-4">
                
                <!-- قسم الزيوت - زيت واحد فقط -->
                <div class="oil-section">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="section-title">
                            <i class="fas fa-tint text-primary me-2"></i> الزيت المنصرف
                            <span class="required-indicator me-2">(اختياري)</span>
                        </div>
                        <span class="badge bg-primary rounded-pill">زيت واحد فقط</span>
                    </div>
                    
                    <div class="alert alert-light border mb-3">
                        <small><i class="fas fa-info-circle text-info me-1"></i> يمكنك ترك حقل الزيت فارغاً إذا كنت تريد صرف فلاتر فقط</small>
                    </div>
                    
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <select name="oil_item_id" id="oilSelect" class="form-select" style="border-radius: 10px;">
                                <option value="">-- لا يوجد زيت (صرف فلاتر فقط) --</option>
                                @foreach($oils as $oil)
                                    <option value="{{ $oil->id }}" data-max="{{ $oil->quantity }}" data-interval="{{ $oil->maintenance_interval ?? 0 }}">
                                        🛢️ {{ $oil->name }} (المتوفر: {{ number_format($oil->quantity, 2) }} {{ $oil->unit }})
                                        @if($oil->maintenance_interval)
                                            <span class="badge bg-info ms-1">صرف كل {{ number_format($oil->maintenance_interval) }} كم</span>
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="oil_quantity" id="oilQuantity" class="form-control" 
                                   placeholder="الكمية (لتر)" step="0.1" min="0.1" disabled style="border-radius: 10px;">
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted" id="oilAvailableText"></small>
                        </div>
                    </div>
                </div>
                
                <!-- منطقة تنبيهات الصيانة -->
                <div id="maintenanceAlert" style="display: none;">
                    <div id="maintenanceAlertBox" class="alert">
                        <div id="maintenanceAlertContent"></div>
                    </div>
                </div>
                
                <!-- قسم الفلاتر - فلاتر متعددة -->
                <div class="filters-section">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="section-title">
                            <i class="fas fa-filter text-success me-2"></i> الفلاتر المنصرفة
                            <span class="optional-indicator">(اختياري)</span>
                        </div>
                        <span class="badge bg-success rounded-pill">يمكن إضافة فلاتر متعددة</span>
                    </div>
                    
                    <div class="alert alert-light border mb-3">
                        <small><i class="fas fa-info-circle text-info me-1"></i> يمكنك إضافة عدة فلاتر مختلفة (فلتر زيت، فلتر هواء، فلتر بنزين، فلتر مكيف)</small>
                    </div>
                    
                    <div id="filtersContainer">
                        <div class="filter-row">
                            <div class="row align-items-center">
                                <div class="col-md-5">
                                    <select name="filters[0][item_id]" class="form-select filter-select" style="border-radius: 10px;">
                                        <option value="">-- اختر نوع الفلتر (اختياري) --</option>
                                        @foreach($filters as $filter)
                                            <option value="{{ $filter->id }}" data-max="{{ $filter->quantity }}" data-type="{{ $filter->category }}">
                                                🔧 {{ $filter->name }} (المتوفر: {{ $filter->quantity }} {{ $filter->unit }})
                                                @if($filter->category)
                                                    <span class="filter-type-badge badge bg-secondary">{{ $filter->category }}</span>
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="filters[0][quantity]" class="form-control filter-quantity" 
                                           placeholder="العدد" step="1" min="1" style="border-radius: 10px;">
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted filter-available-text"></small>
                                </div>
                                <div class="col-md-1 text-center">
                                    <button type="button" class="btn btn-danger btn-sm remove-filter" disabled style="border-radius: 10px;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-add-filter" id="addFilterBtn">
                        <i class="fas fa-plus me-2"></i> إضافة فلتر آخر
                    </button>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-sticky-note text-primary me-1"></i> ملاحظات إضافية
                    </label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="أي ملاحظات حول عملية الصرف..." style="border-radius: 12px;"></textarea>
                </div>
                
                <div class="d-flex justify-content-between gap-3">
                    <a href="{{ route('oil-management.index') }}" class="btn btn-secondary w-50" style="border-radius: 50px;">
                        <i class="fas fa-times me-2"></i> إلغاء
                    </a>
                    <button type="submit" class="btn btn-submit-dispense text-white w-50">
                        <i class="fas fa-save me-2"></i> تأكيد الصرف
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    let filterIndex = 1;
    let usedFilterTypes = new Set();
    let lastDispenseMileage = null;
    let maintenanceInterval = null;
    
    // تفعيل/تعطيل حقل كمية الزيت عند اختيار زيت
    $('#oilSelect').change(function() {
        const oilId = $(this).val();
        const oilQuantity = $('#oilQuantity');
        
        if(oilId) {
            oilQuantity.prop('disabled', false);
            const max = $(this).find(':selected').data('max');
            oilQuantity.attr('max', max);
            $('#oilAvailableText').text(`📦 متوفر: ${max} لتر`);
        } else {
            oilQuantity.prop('disabled', true);
            oilQuantity.val('');
            $('#oilAvailableText').text('');
        }
        
        // تحديث التنبيه عند اختيار زيت جديد
        updateMaintenanceAlert();
    });
    
    // عند تغيير المشروع - جلب الأشخاص
    $('#projectSelect').change(function() {
        const projectId = $(this).val();
        const personSelect = $('#personSelect');
        
        if(projectId) {
            personSelect.html('<option value="">⏳ جاري التحميل...</option>');
            personSelect.prop('disabled', true);
            
            $.ajax({
                url: '{{ route("oil-management.people", "__ID__") }}'.replace('__ID__', projectId),
                type: 'GET',
                success: function(data) {
                    personSelect.html('<option value="">-- اختر الموظف/المدير --</option>');
                    if(data.length > 0) {
                        $.each(data, function(index, person) {
                            personSelect.append(`<option value="${person.id}">👤 ${person.name} (${person.type})</option>`);
                        });
                        personSelect.prop('disabled', false);
                    } else {
                        personSelect.html('<option value="">❌ لا يوجد أشخاص لديهم سيارات</option>');
                        personSelect.prop('disabled', true);
                    }
                },
                error: function() {
                    personSelect.html('<option value="">❌ خطأ في التحميل</option>');
                    personSelect.prop('disabled', true);
                }
            });
        } else {
            personSelect.html('<option value="">-- اختر المشروع أولاً --</option>').prop('disabled', true);
            $('#vehicleSelect').html('<option value="">-- اختر الشخص أولاً --</option>').prop('disabled', true);
        }
    });
    
    // عند تغيير الشخص - جلب سياراته
    $('#personSelect').change(function() {
        const personId = $(this).val();
        const vehicleSelect = $('#vehicleSelect');
        
        if(personId) {
            vehicleSelect.html('<option value="">⏳ جاري التحميل...</option>');
            vehicleSelect.prop('disabled', true);
            
            $.ajax({
                url: '{{ route("oil-management.vehicles.byPerson", "__ID__") }}'.replace('__ID__', personId),
                type: 'GET',
                success: function(data) {
                    vehicleSelect.html('<option value="">-- اختر السيارة --</option>');
                    if(data.length > 0) {
                        $.each(data, function(index, vehicle) {
                            vehicleSelect.append(`<option value="${vehicle.id}">🚗 ${vehicle.name} (${vehicle.plate_number})</option>`);
                        });
                        vehicleSelect.prop('disabled', false);
                    } else {
                        vehicleSelect.html('<option value="">❌ لا توجد سيارات لهذا الشخص</option>');
                        vehicleSelect.prop('disabled', true);
                    }
                },
                error: function() {
                    vehicleSelect.html('<option value="">❌ خطأ في تحميل السيارات</option>');
                    vehicleSelect.prop('disabled', true);
                }
            });
        } else {
            vehicleSelect.html('<option value="">-- اختر الشخص أولاً --</option>').prop('disabled', true);
        }
    });
    
    // عند تغيير السيارة - تحديث التنبيه
    $('#vehicleSelect').change(function() {
        updateMaintenanceAlert();
    });
    
    // عند تغيير قراءة العداد - تحديث التنبيه
    $('#currentMileage').on('input', function() {
        updateMaintenanceAlert();
    });
    
    // دالة تحديث تنبيه الصيانة
// دالة تحديث تنبيه الصيانة - مع التحقق من صحة العداد
function updateMaintenanceAlert() {
    const vehicleId = $('#vehicleSelect').val();
    const oilId = $('#oilSelect').val();
    const currentMileage = $('#currentMileage').val();
    
    if(vehicleId && oilId && currentMileage) {
        $.ajax({
            url: '{{ route("oil-management.get-last-dispense") }}',
            type: 'GET',
            data: { 
                vehicle_id: vehicleId, 
                oil_id: oilId 
            },
            success: function(data) {
                const currentMileageNum = parseFloat(currentMileage);
                let interval = $('#oilSelect').find(':selected').data('interval');
                interval = parseFloat(interval);
                
                // ✅ الحالة 1: يوجد آخر صرف
                if(data.has_last_dispense && interval > 0) {
                    const lastDispenseMileage = parseFloat(data.last_dispense_mileage);
                    const nextMileage = lastDispenseMileage + interval;
                    const remaining = nextMileage - currentMileageNum;
                    
                    let alertClass = '';
                    let alertMessage = '';
                    
                    // ✅ التحقق: العداد الجديد أقل من آخر صرف (غير منطقي)
                    if(currentMileageNum < lastDispenseMileage) {
                        alertClass = 'alert-overdue';
                        alertMessage = `
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-times-circle fa-2x text-danger"></i>
                                </div>
                                <div>
                                    <strong class="text-danger">❌ خطأ في قراءة العداد!</strong><br>
                                    📊 آخر صرف مسجل كان عند <strong>${lastDispenseMileage.toLocaleString()} كم</strong><br>
                                    📍 القراءة المدخلة (<strong>${currentMileageNum.toLocaleString()} كم</strong>) أقل من آخر صرف<br>
                                    🔄 يرجى التأكد من قراءة العداد وإدخال قيمة أكبر من ${lastDispenseMileage.toLocaleString()} كم
                                </div>
                            </div>
                        `;
                    }
                    // ✅ الحالة 2: العداد بين آخر صرف والصرف القادم (مازال هناك متبقي)
                    else if(currentMileageNum >= lastDispenseMileage && currentMileageNum < nextMileage) {
                        if(remaining > 500) {
                            alertClass = 'alert-good';
                            alertMessage = `
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    </div>
                                    <div>
                                        <strong class="text-success" style="font-size: 24px;">✅ لا يحتاج تغيير الزيت الآن</strong><br>
                                        📊 آخر صرف: <strong>${lastDispenseMileage.toLocaleString()} كم</strong><br>
                                        📍 الصرف القادم: <strong>${nextMileage.toLocaleString()} كم</strong><br>
                                        🔄 مازال متبقي <strong class="text-success">${remaining.toLocaleString()} كم</strong> حتى موعد التغيير القادم
                                    </div>
                                </div>
                            `;
                        } else if(remaining > 0 && remaining <= 500) {
                            alertClass = 'alert-maintenance';
                            alertMessage = `
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                                    </div>
                                    <div>
                                        <strong class="text-warning">⚠️ تنبيه: يقترب موعد تغيير الزيت!</strong><br>
                                        📊 آخر صرف: <strong>${lastDispenseMileage.toLocaleString()} كم</strong><br>
                                        📍 الصرف القادم: <strong>${nextMileage.toLocaleString()} كم</strong><br>
                                        ⚠️ متبقي فقط <strong class="text-warning">${remaining.toLocaleString()} كم</strong> - استعد للتغيير
                                    </div>
                                </div>
                            `;
                        }
                    }
                    // ✅ الحالة 3: العداد أكبر من الصرف القادم (متأخر)
                    else if(currentMileageNum >= nextMileage) {
                        alertClass = 'alert-overdue';
                        alertMessage = `
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-times-circle fa-2x text-danger"></i>
                                </div>
                                <div>
                                    <strong class="text-danger">🔴 تنبيه عاجل: الزيت متأخر عن موعد التغيير!</strong><br>
                                    📊 آخر صرف: <strong>${lastDispenseMileage.toLocaleString()} كم</strong><br>
                                    📍 كان المفروض التغيير عند: <strong>${nextMileage.toLocaleString()} كم</strong><br>
                                    🔴 متأخر <strong class="text-danger">${Math.abs(remaining).toLocaleString()} كم</strong><br>
                                    ⚠️ يرجى تغيير الزيت فوراً والكشف على حالة المحرك
                                </div>
                            </div>
                        `;
                    }
                    
                    $('#maintenanceAlertBox').removeClass('alert-good alert-maintenance alert-overdue alert-info-oil').addClass(alertClass);
                    $('#maintenanceAlertContent').html(alertMessage);
                    $('#maintenanceAlert').show();
                    
                } 
                // ✅ الحالة 4: أول صرف للزيت على هذه السيارة
                else if(interval > 0) {
                    const nextMileage = currentMileageNum + interval;
                    $('#maintenanceAlertBox').removeClass().addClass('alert-info-oil');
                    $('#maintenanceAlertContent').html(`
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-info-circle fa-2x text-info"></i>
                            </div>
                            <div>
                                <strong class="text-info">📝 أول مرة يتم صرف هذا الزيت لهذه السيارة</strong><br>
                                سيتم تسجيل الصرف الحالي كأول صرف.<br>
                                الصرف القادم سيكون عند <strong>${nextMileage.toLocaleString()} كم</strong>
                            </div>
                        </div>
                    `);
                    $('#maintenanceAlert').show(); 
                } else {
                    $('#maintenanceAlert').hide();
                }
            },
            error: function(xhr) {
                console.log('خطأ في جلب البيانات:', xhr);
                $('#maintenanceAlert').hide();
            }
        });
    } else {
        $('#maintenanceAlert').hide();
    }
}    
    // التحقق من كمية الفلتر ومنع تكرار نفس النوع
    $(document).on('change', '.filter-select', function() {
        const max = $(this).find(':selected').data('max');
        const filterType = $(this).find(':selected').data('type');
        const quantityInput = $(this).closest('.filter-row').find('.filter-quantity');
        const currentRow = $(this).closest('.filter-row');
        
        if(max) {
            quantityInput.attr('max', max);
            $(this).closest('.filter-row').find('.filter-available-text').text(`📦 متوفر: ${max} قطعة`);
        }
        
        // التحقق من تكرار نوع الفلتر
        if(filterType && filterType !== '') {
            let isDuplicate = false;
            $('.filter-select').each(function() {
                if($(this).val() && $(this).find(':selected').data('type') === filterType && $(this).closest('.filter-row')[0] !== currentRow[0]) {
                    isDuplicate = true;
                }
            });
            
            if(isDuplicate) {
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: `لا يمكن إضافة نفس نوع الفلتر (${filterType}) مرتين. يمكنك إضافة فلاتر مختلفة فقط.`,
                    confirmButtonText: 'حسناً'
                });
                $(this).val('');
                quantityInput.val('');
                $(this).closest('.filter-row').find('.filter-available-text').text('');
            }
        }
    });
    
    // إضافة صف فلتر جديد
    $('#addFilterBtn').click(function() {
        const newRow = $('.filter-row:first').clone();
        newRow.find('select').val('');
        newRow.find('input').val('');
        newRow.find('.filter-available-text').text('');
        newRow.find('.remove-filter').prop('disabled', false);
        newRow.find('[name]').each(function() {
            const name = $(this).attr('name');
            if(name) $(this).attr('name', name.replace(/\[\d+\]/, `[${filterIndex}]`));
        });
        $('#filtersContainer').append(newRow);
        filterIndex++;
    });
    
    // حذف صف فلتر
    $(document).on('click', '.remove-filter', function() {
        $(this).closest('.filter-row').remove();
    });
    
    // التحقق من صحة النموذج قبل الإرسال
    $('#dispenseForm').submit(function(e) {
        const hasOil = $('#oilSelect').val() && $('#oilQuantity').val();
        const hasFilters = $('.filter-select').filter(function() { return $(this).val(); }).length > 0;
        
        if(!hasOil && !hasFilters) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'يجب صرف زيت أو فلتر واحد على الأقل',
                confirmButtonText: 'حسناً'
            });
            return false;
        }
        
        // التحقق من كمية الزيت
        if(hasOil) {
            const oilMax = $('#oilSelect').find(':selected').data('max');
            const oilQty = parseFloat($('#oilQuantity').val());
            if(oilQty > oilMax) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: `الكمية المطلوبة من الزيت (${oilQty} لتر) أكبر من المتوفر (${oilMax} لتر)`,
                    confirmButtonText: 'حسناً'
                });
                return false;
            }
        }
        
        // التحقق من كميات الفلاتر
        let filterError = false;
        $('.filter-select').each(function() {
            const selected = $(this).val();
            if(selected) {
                const max = $(this).find(':selected').data('max');
                const qty = parseInt($(this).closest('.filter-row').find('.filter-quantity').val());
                if(qty > max) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: `الكمية المطلوبة من ${$(this).find(':selected').text()} أكبر من المتوفر`,
                        confirmButtonText: 'حسناً'
                    });
                    filterError = true;
                }
            }
        });
        
        if(filterError) {
            e.preventDefault();
            return false;
        }
    });
});
</script>
@endsection