@extends('layouts.app')

@section('title', 'صرف بنزين')

@section('content')
<style>
    .multi-coupon-section {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
        transition: all 0.3s ease;
    }
    
    .coupon-preview {
        background: #e9ecef;
        border-radius: 6px;
        padding: 10px;
        margin-top: 10px;
        font-family: monospace;
    }
    
    .info-box {
        background: #d1ecf1;
        border: 1px solid #bee5eb;
        border-radius: 6px;
        padding: 10px;
        margin-bottom: 15px;
        color: #0c5460;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }
    
    .invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 0.875rem;
    }

    .serial-checking {
        font-size: 0.875rem;
        margin-top: 5px;
    }
    .serial-checking.text-success {
        color: #28a745 !important;
    }
    .serial-checking.text-danger {
        color: #dc3545 !important;
    }
</style>

<div class="container-fluid py-3">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-gas-pump me-2"></i> صرف بنزين</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('fuel.petrol.store') }}" id="petrolForm">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">المشروع <span class="text-danger">*</span></label>
                        <select name="project_id" class="form-select" id="projectSelect" required>
                            <option value="">اختر المشروع...</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">الموظف / المدير <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-select" id="employeeSelect" required>
                            <option value="">اختر الموظف أولاً...</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ $selectedEmployeeId == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }} @if($employee instanceof \App\Models\BoardMember) (مدير) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">السيارة <span class="text-danger">*</span></label>
                        <select name="vehicle_id" class="form-select" id="vehicleSelect" required>
                            <option value="">اختر السيارة...</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">
                                    {{ $vehicle->name }} ({{ $vehicle->plate_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">تاريخ الصرف <span class="text-danger">*</span></label>
                        <input type="date" name="request_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <!-- قسم الإيصالات المتعددة (جديد) -->
                <div class="multi-coupon-section">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="multiCouponCheckbox" style="cursor: pointer;">
                        <label class="form-check-label fw-bold" for="multiCouponCheckbox" style="cursor: pointer;">
                            <i class="fas fa-copy me-1"></i> صرف بونات متعددة (أكثر من بون)
                        </label>
                    </div>

                    <!-- وضع الإيصال الواحد (الافتراضي - نفس النظام القديم) -->
                    <div id="singleCouponMode">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">الرقم التسلسلي للبون <span class="text-danger">*</span></label>
                                <input type="text" name="coupon_serial" class="form-control" id="singleCouponSerial" placeholder="مثال: 22530">
                                <div id="singleSerialCheck" class="serial-checking"></div>
                                <small class="text-muted">أدخل الرقم التسلسلي للبون الواحد</small>
                            </div>
                        </div>
                    </div>

                    <!-- وضع الإيصالات المتعددة (جديد) -->
                    <div id="multiCouponMode" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">عدد الإيصالات <span class="text-danger">*</span></label>
                                <input type="number" name="coupon_count" class="form-control" id="couponCount" min="1" max="100" value="1">
                                <small class="text-muted">أدخل عدد الإيصالات المطلوب صرفها</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">أول رقم تسلسلي <span class="text-danger">*</span></label>
                                <input type="text" name="first_coupon_serial" class="form-control" id="firstCouponSerial" placeholder="مثال: 22530">
                                <div id="multiSerialCheck" class="serial-checking"></div>
                                <small class="text-muted">سيتم توليد الأرقام تلقائياً حتى آخر رقم</small>
                            </div>
                        </div>
                        
                        <!-- معاينة الإيصالات المحسنة -->
                        <div class="coupon-preview" id="couponPreview" style="display: none;">
                            <strong><i class="fas fa-list me-1"></i> ملخص الصرف:</strong>
                            <div class="mt-2">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span class="text-muted">عدد الإيصالات:</span>
                                        <span class="fw-bold" id="totalCouponsPreview">0</span>
                                    </div>
                                    <div class="col-md-6">
                                        <span class="text-muted">إجمالي الكمية:</span>
                                        <span class="fw-bold text-success" id="totalLitersPreview">0</span> لتر
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <span class="text-muted">نطاق الأرقام التسلسلية:</span>
                                    <span class="fw-bold text-primary" id="serialRangePreview">-</span>
                                </div>
                                <div class="mt-2 text-info small">
                                    <i class="fas fa-info-circle me-1"></i>
                                    سيتم تسجيل طلب واحد فقط بالنطاق: <span id="rangeExample">22530 - 22554</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="info-box mt-3">
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>معلومات:</strong> قيمة الإيصال الواحد = 33 لتر (5 دينار × 0.15 دينار/لتر)
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>

                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save me-1"></i> تسجيل الصرف
                </button>
                <a href="{{ route('fuel.index') }}" class="btn btn-secondary">إلغاء</a>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== الكود الخاص بالفلتر ==========
    const projectSelect = document.getElementById('projectSelect');
    const employeeSelect = document.getElementById('employeeSelect');
    
    function updateEmployees() {
        const projectId = projectSelect.value;
        if (projectId) {
            const url = new URL(window.location.href);
            url.searchParams.set('project_id', projectId);
            url.searchParams.delete('employee_id');
            window.location.href = url.toString();
        }
    }
    
    function updateVehicles() {
        const projectId = projectSelect.value;
        const employeeId = employeeSelect.value;
        if (projectId && employeeId) {
            const url = new URL(window.location.href);
            url.searchParams.set('project_id', projectId);
            url.searchParams.set('employee_id', employeeId);
            window.location.href = url.toString();
        }
    }
    
    projectSelect.addEventListener('change', updateEmployees);
    employeeSelect.addEventListener('change', updateVehicles);
    
    // ========== الكود الجديد للبونات المتعددة ==========
    const multiCouponCheckbox = document.getElementById('multiCouponCheckbox');
    const singleCouponMode = document.getElementById('singleCouponMode');
    const multiCouponMode = document.getElementById('multiCouponMode');
    const couponCount = document.getElementById('couponCount');
    const firstCouponSerial = document.getElementById('firstCouponSerial');
    const couponPreview = document.getElementById('couponPreview');
    const totalLitersPreview = document.getElementById('totalLitersPreview');
    const totalCouponsPreview = document.getElementById('totalCouponsPreview');
    const singleCouponSerial = document.getElementById('singleCouponSerial');
    const singleSerialCheck = document.getElementById('singleSerialCheck');
    const multiSerialCheck = document.getElementById('multiSerialCheck');
    const rangeExample = document.getElementById('rangeExample');
    const serialRangePreview = document.getElementById('serialRangePreview');
    
    const COUPON_VALUE_LITERS = 33;
    let isCheckingSerial = false;
    let checkTimeout = null;
    
    // ========== التحقق من عدم تكرار الأرقام التسلسلية ==========
    async function checkSerialExists(serial) {
        if (!serial) return false;
        try {
            const response = await fetch(`{{ route('fuel.petrol.check-serial') }}?serial=${encodeURIComponent(serial)}`);
            const data = await response.json();
            return data.exists;
        } catch (error) {
            console.error('Error checking serial:', error);
            return false;
        }
    }
    
    // التحقق من الإيصال الواحد مع تأخير (debounce)
    singleCouponSerial.addEventListener('input', function() {
        clearTimeout(checkTimeout);
        const serial = this.value.trim();
        
        if (!serial) {
            singleSerialCheck.innerHTML = '';
            this.classList.remove('is-invalid', 'is-valid');
            return;
        }
        
        checkTimeout = setTimeout(async () => {
            if (isCheckingSerial) return;
            isCheckingSerial = true;
            
            try {
                const exists = await checkSerialExists(serial);
                if (exists) {
                    singleSerialCheck.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle me-1"></i> هذا الرقم التسلسلي مسجل مسبقاً</span>';
                    singleCouponSerial.classList.add('is-invalid');
                    singleCouponSerial.classList.remove('is-valid');
                } else {
                    singleSerialCheck.innerHTML = '<span class="text-success"><i class="fas fa-check-circle me-1"></i> الرقم متاح</span>';
                    singleCouponSerial.classList.add('is-valid');
                    singleCouponSerial.classList.remove('is-invalid');
                }
            } finally {
                isCheckingSerial = false;
            }
        }, 500);
    });
    
    // التحقق من الإيصالات المتعددة مع تأخير (debounce)
    firstCouponSerial.addEventListener('input', function() {
        clearTimeout(checkTimeout);
        const firstSerial = this.value.trim();
        
        if (!firstSerial) {
            multiSerialCheck.innerHTML = '';
            this.classList.remove('is-invalid', 'is-valid');
            updatePreview();
            return;
        }
        
        checkTimeout = setTimeout(async () => {
            if (isCheckingSerial) return;
            isCheckingSerial = true;
            
            try {
                const count = parseInt(couponCount.value) || 1;
                const startNum = parseInt(firstSerial);
                
                if (isNaN(startNum)) {
                    multiSerialCheck.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle me-1"></i> الرجاء إدخال رقم صحيح</span>';
                    firstCouponSerial.classList.add('is-invalid');
                    firstCouponSerial.classList.remove('is-valid');
                    updatePreview();
                    return;
                }
                
                // التحقق من النطاق كاملاً
                let conflictingSerials = [];
                let allValid = true;
                
                for (let i = 0; i < count; i++) {
                    const serial = (startNum + i).toString();
                    const exists = await checkSerialExists(serial);
                    if (exists) {
                        conflictingSerials.push(serial);
                        allValid = false;
                    }
                }
                
                if (!allValid) {
                    multiSerialCheck.innerHTML = `<span class="text-danger"><i class="fas fa-times-circle me-1"></i> الأرقام التالية مسجلة مسبقاً: ${conflictingSerials.join(', ')}</span>`;
                    firstCouponSerial.classList.add('is-invalid');
                    firstCouponSerial.classList.remove('is-valid');
                } else {
                    multiSerialCheck.innerHTML = `<span class="text-success"><i class="fas fa-check-circle me-1"></i> جميع الأرقام (${count}) متاحة</span>`;
                    firstCouponSerial.classList.add('is-valid');
                    firstCouponSerial.classList.remove('is-invalid');
                }
                
                updatePreview();
            } finally {
                isCheckingSerial = false;
            }
        }, 500);
    });
    
    // عند تغيير عدد الإيصالات - تحديث المعاينة فقط (بدون إعادة تحقق تلقائي)
    couponCount.addEventListener('input', function() {
        updatePreview();
        // إزالة رسالة التحقق السابقة إذا كانت موجودة
        if (firstCouponSerial.value.trim()) {
            multiSerialCheck.innerHTML = '<span class="text-muted"><i class="fas fa-spinner fa-spin me-1"></i> جاري التحقق...</span>';
            // إعادة التحقق بعد تغيير العدد
            firstCouponSerial.dispatchEvent(new Event('input'));
        }
    });
    
    // التبديل بين وضع الإيصال الواحد والمتعدد
    multiCouponCheckbox.addEventListener('change', function() {
        if (this.checked) {
            singleCouponMode.style.display = 'none';
            multiCouponMode.style.display = 'block';
            singleCouponSerial.removeAttribute('required');
            singleCouponSerial.classList.remove('is-valid', 'is-invalid');
            singleSerialCheck.innerHTML = '';
            couponCount.setAttribute('required', 'required');
            firstCouponSerial.setAttribute('required', 'required');
            updatePreview();
        } else {
            singleCouponMode.style.display = 'block';
            multiCouponMode.style.display = 'none';
            couponPreview.style.display = 'none';
            singleCouponSerial.setAttribute('required', 'required');
            couponCount.removeAttribute('required');
            firstCouponSerial.removeAttribute('required');
            firstCouponSerial.classList.remove('is-valid', 'is-invalid');
            multiSerialCheck.innerHTML = '';
        }
    });
    
    // تحديث معاينة الإيصالات
    function updatePreview() {
        const count = parseInt(couponCount.value) || 0;
        const firstSerial = firstCouponSerial.value.trim();
        
        if (count > 0 && firstSerial) {
            const startNum = parseInt(firstSerial);
            
            if (!isNaN(startNum)) {
                const lastSerial = startNum + count - 1;
                const totalLiters = count * COUPON_VALUE_LITERS;
                
                totalCouponsPreview.textContent = count;
                totalLitersPreview.textContent = totalLiters;
                serialRangePreview.textContent = `${startNum} - ${lastSerial}`;
                rangeExample.textContent = `${startNum} - ${lastSerial}`;
                couponPreview.style.display = 'block';
            } else {
                couponPreview.style.display = 'none';
            }
        } else {
            couponPreview.style.display = 'none';
        }
    }
    
    // ========== معالجة إرسال النموذج ==========
    document.getElementById('petrolForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري المعالجة...';
        
        try {
            const isMultiCoupon = multiCouponCheckbox.checked;
            
            if (!isMultiCoupon) {
                // التحقق من الإيصال الواحد
                const serial = singleCouponSerial.value.trim();
                if (!serial) {
                    alert('الرجاء إدخال الرقم التسلسلي للبون');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-save me-1"></i> تسجيل الصرف';
                    return;
                }
                
                // التحقق من التكرار
                const exists = await checkSerialExists(serial);
                if (exists) {
                    alert('هذا الرقم التسلسلي مسجل مسبقاً، الرجاء إدخال رقم آخر');
                    singleCouponSerial.classList.add('is-invalid');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-save me-1"></i> تسجيل الصرف';
                    return;
                }
            } else {
                // التحقق من الإيصالات المتعددة
                const count = parseInt(couponCount.value);
                const firstSerial = firstCouponSerial.value.trim();
                
                if (!count || count < 1) {
                    alert('الرجاء إدخال عدد صحيح من الإيصالات');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-save me-1"></i> تسجيل الصرف';
                    return;
                }
                
                if (!firstSerial) {
                    alert('الرجاء إدخال أول رقم تسلسلي');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-save me-1"></i> تسجيل الصرف';
                    return;
                }
                
                const startNum = parseInt(firstSerial);
                if (isNaN(startNum)) {
                    alert('الرجاء إدخال رقم تسلسلي صحيح (أرقام فقط)');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-save me-1"></i> تسجيل الصرف';
                    return;
                }
                
                // التحقق من النطاق كاملاً
                let conflictingSerials = [];
                for (let i = 0; i < count; i++) {
                    const serial = (startNum + i).toString();
                    const exists = await checkSerialExists(serial);
                    if (exists) {
                        conflictingSerials.push(serial);
                    }
                }
                
                if (conflictingSerials.length > 0) {
                    alert(`الأرقام التالية مسجلة مسبقاً: ${conflictingSerials.join(', ')}\nالرجاء تعديل النطاق`);
                    firstCouponSerial.classList.add('is-invalid');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-save me-1"></i> تسجيل الصرف';
                    return;
                }
            }
            
            // إذا كان كل شيء صحيحاً، أضف الحقول المخفية وأرسل
            if (isMultiCoupon) {
                const count = parseInt(couponCount.value);
                const startNum = parseInt(firstCouponSerial.value.trim());
                
                const serials = [];
                for (let i = 0; i < count; i++) {
                    serials.push(startNum + i);
                }
                
                const serialsInput = document.createElement('input');
                serialsInput.type = 'hidden';
                serialsInput.name = 'coupon_serials';
                serialsInput.value = JSON.stringify(serials);
                this.appendChild(serialsInput);
                
                const totalLitersInput = document.createElement('input');
                totalLitersInput.type = 'hidden';
                totalLitersInput.name = 'total_liters';
                totalLitersInput.value = count * COUPON_VALUE_LITERS;
                this.appendChild(totalLitersInput);
            }
            
            this.submit();
        } catch (error) {
            console.error('Error:', error);
            alert('حدث خطأ أثناء معالجة الطلب');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-save me-1"></i> تسجيل الصرف';
        }
    });
});</script>
@endsection