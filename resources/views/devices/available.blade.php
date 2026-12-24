@extends('layouts.app')

@section('title', 'الأجهزة المتاحة')

@section('content')
<div class="container-fluid py-3">
    <!-- زر العودة -->
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <a href="{{ route('devices.index', request()->query()) }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right"></i> العودة للأجهزة الحالية
            </a>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#quickAssignModal">
                    <i class="fas fa-user-plus"></i> تعيين الآن
                </button>
                <button type="button" class="btn btn-outline-success" id="printAvailableButton">
                    <i class="fas fa-print"></i> طباعة
                </button>
            </div>
        </div>
    </div>

    <!-- اختيار المشروع -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-filter"></i> تصفية حسب المشروع
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('devices.available') }}" 
                           class="btn {{ !request('project_id') ? 'btn-primary' : 'btn-outline-primary' }}">
                            جميع المشاريع
                        </a>
                        @foreach($projects as $project)
                        <a href="{{ route('devices.available', ['project_id' => $project->id]) }}" 
                           class="btn {{ request('project_id') == $project->id ? 'btn-primary' : 'btn-outline-primary' }}">
                            {{ $project->name }}
                            <span class="badge bg-secondary ms-1">
                                {{ $project->available_devices_count }}
                            </span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- الأجهزة المتاحة -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-box-open"></i> الأجهزة المتاحة للتعيين
                        @if($currentProject)
                        - مشروع {{ $currentProject->name }}
                        @endif
                    </h5>
                    <span class="badge bg-light text-dark">
                        {{ $devices->total() }} جهاز متاح
                    </span>
                </div>
                <div class="card-body">
                    @if($devices->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">لا توجد أجهزة متاحة حالياً</h5>
                        <p class="text-muted">جميع الأجهزة مسلمة أو تحت الصيانة</p>
                        <a href="{{ route('devices.create') }}" class="btn btn-primary mt-2">
                            <i class="fas fa-plus-circle"></i> إضافة أجهزة جديدة
                        </a>
                    </div>
                    @else
                    <div class="row g-3" id="availableDevicesGrid">
                        @foreach($devices as $device)
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100 border border-info shadow-sm">
                                <!-- الصورة -->
                                <div class="position-relative" style="height: 180px; overflow: hidden;">
                                    @if($device->primaryImage)
                                    <img src="{{ asset('public/storage/' . $device->primaryImage->image_path) }}" 
                                         class="card-img-top h-100" 
                                         style="object-fit: cover;"
                                         alt="{{ $device->name }}"
                                         loading="lazy" decoding="async" width="400" height="180">
                                    @else
                                    <div class="bg-light h-100 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-desktop fa-4x text-muted"></i>
                                    </div>
                                    @endif
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-{{ $device->type == 'printer' ? 'warning' : 'primary' }}">
                                            {{ $device->type_name }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- معلومات الجهاز -->
                                <div class="card-body">
                                    <h6 class="card-title">{{ $device->name }}</h6>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            <i class="fas fa-barcode"></i> {{ $device->serial_number }}<br>
                                            <i class="fas fa-tag"></i> {{ $device->brand }} {{ $device->model ?: '' }}
                                        </small>
                                    </p>
                                    
                                    <!-- المواصفات المختصرة -->
                                    <div class="mb-2">
                                        @if($device->processor)
                                        <small class="text-muted d-block">
                                            <i class="fas fa-microchip"></i> {{ $device->processor }}
                                        </small>
                                        @endif
                                        @if($device->ram)
                                        <small class="text-muted d-block">
                                            <i class="fas fa-memory"></i> {{ $device->ram }}
                                        </small>
                                        @endif
                                    </div>
                                    
                                    <!-- المشروع -->
                                    <div class="mb-3">
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-project-diagram"></i> {{ $device->project->name }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- الأزرار -->
                                <div class="card-footer bg-transparent border-0 pt-0">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('devices.show', $device->id) }}" 
                                           class="btn btn-outline-info btn-sm">
                                            <i class="fas fa-eye"></i> عرض التفاصيل
                                        </a>
                                        <button type="button" class="btn btn-success btn-sm card-assign-btn"
                                                data-id="{{ $device->id }}"
                                                data-name="{{ $device->name }}"
                                                data-serial="{{ $device->serial_number }}"
                                                data-project-id="{{ $device->project_id }}"
                                                data-project-name="{{ $device->project->name ?? '' }}">
                                            <i class="fas fa-user-plus"></i> تعيين الآن
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @if($devices->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $devices->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade assign-custody-modal" id="quickAssignModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="assign-modal-heading">
                    <span class="assign-modal-icon"><i class="fas fa-handshake"></i></span>
                    <div>
                        <h5 class="modal-title mb-0">تسليم جهاز كعهدة</h5>
                        <small>اختر المستلم والجهاز ثم أكّد التسليم</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="quickAssignForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="assignee_type" id="quickAssigneeType" value="employee">
                    <p class="assign-section-label">نوع المستلم</p>
                    <div class="assign-type-grid">
                        <label class="assign-type-card">
                            <input type="radio" name="quick_assignee_type" value="employee" checked>
                            <i class="fas fa-id-badge"></i>
                            <strong>موظف بالشركة</strong>
                            <small>عهدة داخلية على ملف الموظف</small>
                        </label>
                        <label class="assign-type-card">
                            <input type="radio" name="quick_assignee_type" value="external">
                            <i class="fas fa-user-tie"></i>
                            <strong>شخص من خارج الشركة</strong>
                            <small>اسم وصفة وسبب التسليم</small>
                        </label>
                    </div>
                    <div class="mb-3 quick-employee-wrap">
                        <label class="form-label">الموظف</label>
                        <select class="form-control" name="employee_id" id="quickEmployeeSelect" required>
                            <option value="">اختر الموظف</option>
                        </select>
                    </div>
                    <div class="quick-external-wrap d-none">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">اسم المستلم</label>
                                <input type="text" class="form-control" name="external_name" maxlength="255" placeholder="الاسم الرباعي">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">الصفة</label>
                                <input type="text" class="form-control" name="external_title" maxlength="255" placeholder="استشاري / مقاول / زائر">
                            </div>
                            <div class="col-12">
                                <label class="form-label">سبب التسليم</label>
                                <textarea class="form-control" name="assignment_reason" rows="2"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">المشروع</label>
                                <select class="form-select" id="quickExternalProject">
                                    <option value="">اختر المشروع</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" @selected(request('project_id') == $project->id)>{{ $project->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label" id="quickDeviceLabel">الجهاز</label>
                        <select class="form-control" name="device_id" id="quickDeviceSelect" required disabled>
                            <option value="">اختر الموظف أولاً</option>
                        </select>
                        <small class="text-muted" id="quickDeviceHint">اختر موظفاً ليظهر مشروعه والأجهزة المتاحة فيه.</small>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">تاريخ التعيين</label>
                            <input type="date" class="form-control" name="assignment_date" value="{{ now()->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">ملاحظات</label>
                            <textarea class="form-control" name="notes" rows="2" placeholder="ملاحظات إضافية..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button class="btn assign-confirm-btn" type="submit">حفظ التسليم</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade assign-custody-modal" id="cardAssignModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="assign-modal-heading">
                    <span class="assign-modal-icon"><i class="fas fa-handshake"></i></span>
                    <div>
                        <h5 class="modal-title mb-0">تسليم الجهاز كعهدة</h5>
                        <small>حدد المستلم ثم أكّد التسليم</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="cardAssignForm">
                @csrf
                <div class="modal-body">
                    <div class="assign-device-facts">
                        <div>
                            <span>الجهاز</span>
                            <strong id="cardAssignDeviceName"></strong>
                        </div>
                        <div>
                            <span>الرقم التسلسلي</span>
                            <strong id="cardAssignSerial"></strong>
                        </div>
                        <div>
                            <span>المشروع</span>
                            <strong id="cardAssignProject"></strong>
                        </div>
                    </div>
                    <p class="assign-section-label">نوع المستلم</p>
                    <div class="assign-type-grid">
                        <label class="assign-type-card">
                            <input class="card-assignee-type" type="radio" name="assignee_type" value="employee" checked>
                            <i class="fas fa-id-badge"></i>
                            <strong>موظف بالشركة</strong>
                            <small>عهدة داخلية على ملف الموظف</small>
                        </label>
                        <label class="assign-type-card">
                            <input class="card-assignee-type" type="radio" name="assignee_type" value="external">
                            <i class="fas fa-user-tie"></i>
                            <strong>شخص من خارج الشركة</strong>
                            <small>اسم وصفة وسبب التسليم</small>
                        </label>
                    </div>
                    <div class="mb-3 card-employee-wrap">
                        <label class="form-label">اختر الموظف</label>
                        <select class="form-control" name="employee_id" id="cardAssignEmployee" required>
                            <option value="">اختر الموظف</option>
                        </select>
                    </div>
                    <div class="card-external-wrap d-none">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">اسم المستلم</label>
                                <input type="text" class="form-control" name="external_name" maxlength="255" placeholder="الاسم الرباعي">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">الصفة</label>
                                <input type="text" class="form-control" name="external_title" maxlength="255" placeholder="استشاري / مقاول / زائر">
                            </div>
                            <div class="col-12">
                                <label class="form-label">سبب التسليم</label>
                                <textarea class="form-control" name="assignment_reason" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-5">
                            <label class="form-label">تاريخ التعيين</label>
                            <input type="date" class="form-control" name="assignment_date" value="{{ now()->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">ملاحظات</label>
                            <textarea class="form-control" name="notes" rows="2" placeholder="ملاحظات إضافية..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button class="btn assign-confirm-btn" type="submit">تأكيد التسليم</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- إضافة مكتبة Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
.quick-project-name {
    color: #0d6efd;
    font-weight: 700;
}
.assign-custody-modal .modal-content {
    border: 0;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 28px 80px rgba(10, 47, 82, 0.28);
}
.assign-custody-modal .modal-header {
    background: linear-gradient(135deg, #0a2f52 0%, #163a72 55%, #1d4e89 100%);
    color: #fff;
    border: 0;
    padding: 18px 22px;
    align-items: center;
}
.assign-modal-heading { display: flex; align-items: center; gap: 12px; }
.assign-modal-icon {
    width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center;
    background: linear-gradient(180deg, #f5d78a, #d4a856); color: #1a1406; font-size: 18px;
}
.assign-custody-modal .modal-title { font-weight: 800; }
.assign-modal-heading small { color: rgba(255,255,255,.72); }
.assign-custody-modal .modal-body { padding: 22px; background: #f7f9fc; }
.assign-device-facts { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 18px; }
.assign-device-facts > div { background: #fff; border: 1px solid #e6edf5; border-radius: 12px; padding: 10px 12px; }
.assign-device-facts span { display: block; color: #64748b; font-size: 11px; margin-bottom: 2px; }
.assign-device-facts strong { color: #0a2f52; font-size: 13px; word-break: break-word; }
.assign-section-label { font-weight: 800; color: #0a2f52; margin-bottom: 8px; }
.assign-type-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 16px; }
.assign-type-card {
    display: flex; flex-direction: column; gap: 4px; background: #fff;
    border: 1.5px solid #dbe4ee; border-radius: 14px; padding: 14px 14px 12px;
    cursor: pointer; transition: .2s ease; margin: 0;
}
.assign-type-card input { position: absolute; opacity: 0; pointer-events: none; }
.assign-type-card i { color: #d4a856; font-size: 18px; margin-bottom: 2px; }
.assign-type-card strong { color: #0f294d; font-size: 14px; }
.assign-type-card small { color: #64748b; font-size: 12px; }
.assign-type-card:hover { border-color: #d4a856; transform: translateY(-1px); }
.assign-type-card:has(input:checked) {
    border-color: #d4a856;
    background: linear-gradient(180deg, #fff9ea, #fff);
    box-shadow: 0 0 0 3px rgba(212, 168, 86, 0.18);
}
.assign-custody-modal .form-label { font-weight: 700; color: #334155; }
.assign-custody-modal .form-control,
.assign-custody-modal .form-select,
.assign-custody-modal .select2-container--default .select2-selection--single {
    border-radius: 10px; border-color: #d7e2ee; min-height: 42px;
}
.assign-custody-modal .modal-footer { background: #fff; border-top: 1px solid #e8eef5; padding: 14px 22px; }
.assign-confirm-btn {
    background: linear-gradient(180deg, #1a7f4b, #157347); color: #fff; border: 0;
    border-radius: 10px; padding: 8px 18px; font-weight: 800;
}
.assign-confirm-btn:hover { color: #fff; filter: brightness(1.05); }
@media (max-width: 767px) {
    .assign-device-facts, .assign-type-grid { grid-template-columns: 1fr; }
}

#quickAssignModal .select2-container--default .select2-selection--single {
    height: auto !important;
    min-height: calc(1.5em + 0.75rem + 2px);
    padding-top: 0.4rem;
    padding-bottom: 0.4rem;
}

#quickAssignModal .select2-container--default .select2-selection--single .select2-selection__rendered {
    position: relative;
    display: block;
    white-space: normal !important;
    word-break: break-word;
    line-height: 1.45;
    padding-right: 22px;
    padding-left: 18px;
}

#quickAssignModal .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 100%;
    top: 0;
}

#quickAssignModal .select2-container--default .select2-selection--single .select2-selection__clear {
    margin-top: 0;
}

.select2-container--default .select2-selection--single {
    height: calc(1.5em + 0.75rem + 2px);
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #495057;
    line-height: 1.5;
    padding-left: 0;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: calc(1.5em + 0.75rem);
}

.select2-container--default.select2-container--open .select2-selection--single {
    border-color: #80bdff;
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}

.select2-dropdown {
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    z-index: 1060 !important;
}

/* ===== تنسيق الطباعة ===== */
@media print {
    /* إخفاء العناصر غير المرغوب فيها */
    .row:first-child .btn-outline-secondary, /* زر العودة */
    .row:first-child .btn-outline-success, /* زر الطباعة */
    .card-header .d-flex .badge, /* العدد */
    .card-footer, /* أقدام الكروت */
    .modal, /* المودالات */
    .btn, /* كل الأزرار */
    .no-print {
        display: none !important;
    }
    
    /* إظهار زر الطباعة في الطباعة (اختياري) */
    #printAvailableButton {
        display: none !important;
    }
    
    .container-fluid {
        padding: 0 !important;
    }
    
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
        margin-bottom: 10px !important;
        page-break-inside: avoid !important;
    }
    
    .card-header {
        background-color: #17a2b8 !important;
        color: #fff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    .col-md-4, .col-lg-3 {
        width: 33.33% !important;
        float: left !important;
        padding: 8px !important;
    }
    
    .card-img-top, .position-relative {
        height: 120px !important;
    }
    
    img {
        max-height: 100% !important;
        max-width: 100% !important;
    }
    
    .badge {
        border: 1px solid #000 !important;
        color: #000 !important;
        background: transparent !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    .badge.bg-primary, .badge.bg-secondary, .badge.bg-warning {
        color: #000 !important;
        background: #f8f9fa !important;
        border: 1px solid #000 !important;
    }
    
    .text-muted {
        color: #000 !important;
    }
    
    .card-title {
        font-size: 12pt !important;
        font-weight: bold !important;
    }
    
    .card-text small {
        font-size: 9pt !important;
    }
    
    h5, h6 {
        color: #000 !important;
    }
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#printAvailableButton').on('click', generateAvailablePrintView);

    var devicesUrl = @json(route('devices.available-for-employee'));
    var employeesUrl = @json(route('devices.available-employees'));
    var assignTemplate = @json(route('devices.assign', ['device' => 0]));
    var requestProjectId = @json(request('project_id'));
    var employeeSelect = $('#quickEmployeeSelect');
    var deviceSelect = $('#quickDeviceSelect');
    var form = $('#quickAssignForm');
    var select2Lang = {
        noResults: function () { return 'لا توجد نتائج'; },
        searching: function () { return 'جاري البحث...'; },
        inputTooShort: function () { return 'ابدأ الكتابة للبحث'; }
    };

    function employeeAjax(projectId) {
        return {
            url: employeesUrl,
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term || '', project_id: projectId || '' };
            },
            processResults: function (data) {
                return { results: data.results || [] };
            }
        };
    }

    function initQuickSelect(el, placeholder, extra) {
        if (el.hasClass('select2-hidden-accessible')) {
            el.select2('destroy');
        }
        el.select2($.extend({
            dropdownParent: $('#quickAssignModal'),
            placeholder: placeholder,
            allowClear: true,
            width: '100%',
            dir: 'rtl',
            language: select2Lang
        }, extra || {}));
    }

    function showProjectBanner(name) {
        if (name) {
            $('#quickDeviceLabel').html('الاجهزة المتاحة في مشروع <span class="quick-project-name">' + $('<div>').text(name).html() + '</span>');
        } else {
            $('#quickDeviceLabel').text('الجهاز');
        }
    }
    function resetDevices(message) {
        deviceSelect.html('<option value="">' + (message || 'اختر الموظف أولاً') + '</option>').prop('disabled', true);
        if (deviceSelect.hasClass('select2-hidden-accessible')) {
            deviceSelect.select2('destroy');
        }
        initQuickSelect(deviceSelect, 'اختر الجهاز المتاح...');
        deviceSelect.prop('disabled', true).trigger('change.select2');
        form.attr('action', '');
    }

    function loadDevices(params, emptyMessage) {
        deviceSelect.prop('disabled', true);
        deviceSelect.html('<option value="">جاري التحميل...</option>').trigger('change.select2');
        $.getJSON(devicesUrl, params)
            .done(function (data) {
                var options = '<option value="">اختر الجهاز</option>';
                (data.devices || []).forEach(function (device) {
                    options += '<option value="' + device.id + '">'
                        + device.name + ' — ' + device.serial_number
                        + (device.brand ? ' — ' + device.brand : '')
                        + '</option>';
                });
                deviceSelect.html(options).prop('disabled', (data.devices || []).length === 0);
                initQuickSelect(deviceSelect, 'ابحث عن جهاز متاح...');
                if (data.project) {
                    showProjectBanner(data.project);
                }
                $('#quickDeviceHint').text(
                    (data.devices || []).length
                        ? ('عدد الأجهزة المتاحة: ' + data.devices.length)
                        : (emptyMessage || 'لا توجد أجهزة متاحة في هذا المشروع')
                );
            })
            .fail(function () {
                resetDevices('تعذر تحميل الأجهزة');
            });
    }

    function setQuickAssigneeType(type) {
        var isExternal = type === 'external';
        $('#quickAssigneeType').val(isExternal ? 'external' : 'employee');
        $('.quick-employee-wrap').toggleClass('d-none', isExternal);
        $('.quick-external-wrap').toggleClass('d-none', !isExternal);
        employeeSelect.prop('required', !isExternal);
        form.find('[name="external_name"], [name="external_title"], [name="assignment_reason"]').prop('required', isExternal);
        showProjectBanner('');
        if (isExternal) {
            employeeSelect.val(null).trigger('change.select2');
            resetDevices('اختر المشروع أولاً');
            $('#quickDeviceHint').text('اختر المشروع ليظهر الأجهزة المتاحة فيه.');
            var projectId = $('#quickExternalProject').val();
            if (projectId) {
                $('#quickExternalProject').trigger('change');
            }
        } else {
            resetDevices('اختر الموظف أولاً');
            $('#quickDeviceHint').text('اختر موظفاً ليظهر مشروعه والأجهزة المتاحة فيه.');
        }
    }

    $('#quickAssignModal').on('change', 'input[name="quick_assignee_type"]', function () {
        setQuickAssigneeType($(this).val());
    });

    $('#quickAssignModal').on('shown.bs.modal', function () {
        initQuickSelect(employeeSelect, 'ابحث عن موظف بالاسم أو الرقم الوظيفي...', {
            ajax: employeeAjax(''),
            minimumInputLength: 0
        });
        initQuickSelect(deviceSelect, 'اختر الجهاز المتاح...');
        deviceSelect.prop('disabled', true);
        setQuickAssigneeType($('input[name="quick_assignee_type"]:checked').val() || 'employee');
    });

    $('#quickAssignModal').on('hidden.bs.modal', function () {
        $('input[name="quick_assignee_type"][value="employee"]').prop('checked', true);
        $('#quickAssigneeType').val('employee');
        form.find('[name="external_name"], [name="external_title"], [name="assignment_reason"]').val('').prop('required', false);
        $('#quickExternalProject').val(requestProjectId || '');
        employeeSelect.val('').trigger('change');
        showProjectBanner('');
        resetDevices('اختر الموظف أولاً');
        if (employeeSelect.hasClass('select2-hidden-accessible')) employeeSelect.select2('destroy');
        if (deviceSelect.hasClass('select2-hidden-accessible')) deviceSelect.select2('destroy');
        form.attr('action', '');
    });

    employeeSelect.on('change', function () {
        if ($('#quickAssigneeType').val() === 'external') {
            return;
        }
        var employeeId = $(this).val();
        form.attr('action', '');
        if (!employeeId) {
            resetDevices('اختر الموظف أولاً');
            showProjectBanner('');
            $('#quickDeviceHint').text('اختر موظفاً ليظهر مشروعه والأجهزة المتاحة فيه.');
            return;
        }
        var selected = employeeSelect.select2('data')[0] || {};
        showProjectBanner(selected.project_name || '');
        loadDevices({ employee_id: employeeId });
    });

    $('#quickExternalProject').on('change', function () {
        if ($('#quickAssigneeType').val() !== 'external') {
            return;
        }
        var projectId = $(this).val();
        if (!projectId) {
            resetDevices('اختر المشروع أولاً');
            showProjectBanner('');
            return;
        }
        showProjectBanner($(this).find('option:selected').text());
        loadDevices({ project_id: projectId });
    });

    deviceSelect.on('change', function () {
        var deviceId = $(this).val();
        form.attr('action', deviceId ? assignTemplate.replace('/0/', '/' + deviceId + '/') : '');
    });

    form.on('submit', function (event) {
        if (!$(this).attr('action')) {
            event.preventDefault();
            alert($('#quickAssigneeType').val() === 'external'
                ? 'اختر المشروع والجهاز أولاً.'
                : 'اختر الموظف والجهاز أولاً.');
        }
    });

    var cardModal = $('#cardAssignModal');
    var cardForm = $('#cardAssignForm');
    var cardEmployee = $('#cardAssignEmployee');

    function initCardEmployee(projectId) {
        if (cardEmployee.hasClass('select2-hidden-accessible')) {
            cardEmployee.select2('destroy');
        }
        cardEmployee.val(null).empty().append('<option value="">اختر الموظف</option>');
        cardEmployee.select2({
            dropdownParent: cardModal,
            placeholder: 'ابحث عن موظف بالاسم أو الرقم الوظيفي...',
            allowClear: true,
            width: '100%',
            dir: 'rtl',
            language: select2Lang,
            ajax: employeeAjax(projectId),
            minimumInputLength: 0
        });
    }

    function setCardAssigneeType(isExternal) {
        cardForm.find('.card-employee-wrap').toggleClass('d-none', isExternal);
        cardForm.find('.card-external-wrap').toggleClass('d-none', !isExternal);
        cardEmployee.prop('required', !isExternal);
        cardForm.find('[name="external_name"], [name="external_title"], [name="assignment_reason"]').prop('required', isExternal);
    }

    cardForm.on('change', '.card-assignee-type', function () {
        setCardAssigneeType($(this).val() === 'external');
    });

    $(document).on('click', '.card-assign-btn', function () {
        var btn = $(this);
        cardForm.attr('action', assignTemplate.replace('/0/', '/' + btn.data('id') + '/'));
        $('#cardAssignDeviceName').text(btn.data('name'));
        $('#cardAssignSerial').text(btn.data('serial'));
        $('#cardAssignProject').text(btn.data('project-name'));
        cardForm.find('.card-assignee-type[value="employee"]').prop('checked', true);
        cardForm.find('[name="external_name"], [name="external_title"], [name="assignment_reason"]').val('');
        setCardAssigneeType(false);
        initCardEmployee(btn.data('project-id'));
        cardModal.modal('show');
    });

    cardModal.on('hidden.bs.modal', function () {
        if (cardEmployee.hasClass('select2-hidden-accessible')) {
            cardEmployee.select2('destroy');
        }
        cardForm.attr('action', '');
        setCardAssigneeType(false);
    });
});

function generateAvailablePrintView() {
    const printDataUrl = @json(route('devices.print-data'));
    const printParams = {
        available_only: 1,
        project_id: @json(request('project_id'))
    };

    const finishPrint = function (devices) {
    
    // بيانات المشاريع مع إحصائيات الأجهزة المتاحة
    const projectsStats = [
        @foreach($projects as $project)
        {
            id: {{ $project->id }},
            name: "{{ addslashes($project->name) }}",
            available_devices: {{ $project->available_devices_count ?? 0 }}
        },
        @endforeach
    ];
    
    const totalAvailable = devices.length;
    const storageBase = @json(asset('public/storage'));
    const typeCount = [...new Set(devices.map(function (device) { return device.type; }))].length;
    const currentProjectName = "{{ $currentProject ? addslashes($currentProject->name) : 'جميع المشاريع' }}";
    
    const today = new Date();
    const dateString = today.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: '2-digit', 
        day: '2-digit' 
    });
    const timeString = today.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit',
        hour12: false 
    });
    
    const printWindow = window.open('', '_blank');
    
    let htmlContent = `
    <!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <title>تقرير الأجهزة المتاحة - ${dateString}</title>
        <style>
            @page {
                size: A4;
                margin: 0.15in;
            }
            
            body {
                font-family: 'Arial', sans-serif;
                margin: 0;
                padding: 5px;
                direction: rtl;
                font-size: 10pt;
                background: #fff;
            }
            
            .header {
                text-align: center;
                margin-bottom: 15px;
                padding-bottom: 8px;
                border-bottom: 2px solid #2c3e50;
            }
            
            .header h1 {
                color: #2c3e50;
                margin: 0;
                font-size: 20pt;
            }
            
            .header .subtitle {
                color: #64748b;
                margin-top: 5px;
                font-size: 11pt;
            }
            
            .report-info {
                display: flex;
                justify-content: space-between;
                margin-bottom: 15px;
                padding: 8px 12px;
                background: #f8f9fa;
                border-radius: 5px;
                font-size: 9pt;
                border-right: 4px solid #17a2b8;
            }
            
            .stats-container {
                margin-bottom: 15px;
            }
            
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
                margin-bottom: 15px;
            }
            
            .stat-box {
                background: #f8f9fa;
                border: 1px solid #dee2e6;
                border-radius: 6px;
                padding: 10px;
                text-align: center;
            }
            
            .stat-number {
                font-size: 20pt;
                font-weight: bold;
                margin: 0;
                color: #17a2b8;
            }
            
            .stat-label {
                margin: 3px 0 0;
                font-size: 9pt;
                color: #6c757d;
            }
            
            /* إحصائيات المشاريع - تصميم جميل */
            .projects-stats {
                background: linear-gradient(145deg, #ffffff, #f8fafc);
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 16px;
                margin-bottom: 20px;
            }
            
            .projects-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                font-size: 13pt;
                font-weight: bold;
                margin-bottom: 15px;
                color: #1e293b;
                border-bottom: 2px solid #94a3b8;
                padding-bottom: 10px;
            }
            
            .projects-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 10px;
            }
            
            .project-card {
                background: white;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                padding: 12px;
                text-align: center;
                border-right: 4px solid #17a2b8;
            }
            
            .project-name {
                font-weight: bold;
                font-size: 10pt;
                color: #0f172a;
                margin-bottom: 5px;
            }
            
            .project-count {
                font-size: 18pt;
                font-weight: bold;
                color: #17a2b8;
                margin: 5px 0;
            }
            
            .project-label {
                font-size: 8pt;
                color: #64748b;
            }
            
            /* شبكة الأجهزة - 3 أعمدة */
            .devices-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
                page-break-inside: avoid;
            }
            
            .device-card {
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                padding: 14px;
                background: white;
                page-break-inside: avoid;
                break-inside: avoid;
                display: flex;
                flex-direction: column;
                border-top: 4px solid #17a2b8;
            }
            
            .image-container {
                height: 80px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                margin-bottom: 12px;
                overflow: hidden;
            }
            
            .device-image {
                max-height: 80px;
                max-width: 100%;
                object-fit: contain;
            }
            
            .no-image {
                color: #94a3b8;
                font-size: 40px;
            }
            
            .device-name {
                font-weight: bold;
                font-size: 11pt;
                color: #0f172a;
                margin-bottom: 10px;
                text-align: center;
                word-wrap: break-word;
                border-bottom: 1px solid #f1f5f9;
                padding-bottom: 8px;
            }
            
            .info-row {
                margin-bottom: 5px;
                font-size: 9pt;
                display: flex;
                align-items: baseline;
            }
            
            .info-row strong {
                display: inline-block;
                width: 55px;
                color: #475569;
                font-size: 8.5pt;
            }
            
            .info-row span {
                color: #0f172a;
            }
            
            .type-badge {
                display: inline-block;
                padding: 4px 12px;
                border-radius: 20px;
                font-size: 8pt;
                font-weight: bold;
                color: white;
                margin-top: 8px;
                text-align: center;
                width: 100%;
                background: #17a2b8;
            }
            
            .footer {
                text-align: center;
                margin-top: 25px;
                padding-top: 12px;
                border-top: 1px solid #e2e8f0;
                font-size: 8pt;
                color: #64748b;
            }
            
            .device-card {
                page-break-inside: avoid;
            }
            
            .page-break {
                page-break-before: always;
            }
        </style>
    </head>
    <body>
        <!-- الهيدر -->
        <div class="header">
            <h1>📦 تقرير الأجهزة المتاحة</h1>
            <div class="subtitle">{{ config('app.name', 'نظام إدارة الأجهزة') }}</div>
        </div>
        
        <!-- معلومات التقرير -->
        <div class="report-info">
            <div><strong>📅 تاريخ الطباعة:</strong> ${dateString} ${timeString}</div>
            <div><strong>👤 بواسطة:</strong> {{ Auth::user()->name ?? 'النظام' }}</div>
            <div><strong>🏢 المشروع:</strong> ${currentProjectName}</div>
        </div>
        
        <!-- الإحصائيات -->
        <div class="stats-container">
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-number">${totalAvailable}</div>
                    <div class="stat-label">📦 إجمالي الأجهزة المتاحة</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number" style="color: #6c757d;">{{ $devices->groupBy('type')->count() }}</div>
                    <div class="stat-label">📱 أنواع الأجهزة</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number" style="color: #6c757d;">{{ $projects->where('available_devices_count', '>', 0)->count() }}</div>
                    <div class="stat-label">🏢 مشاريع بها أجهزة متاحة</div>
                </div>
            </div>
        </div>
        
        <!-- إحصائيات المشاريع -->
        <div class="projects-stats">
            <div class="projects-title">
                <span>🏢 توزيع الأجهزة المتاحة حسب المشروع</span>
                <span style="background: #17a2b8; color: white; padding: 5px 15px; border-radius: 20px; font-size: 10pt;">
                    إجمالي: ${totalAvailable} جهاز
                </span>
            </div>
            <div class="projects-grid">
    `;
    
    projectsStats.filter(p => p.available_devices > 0).forEach(project => {
        const percentage = totalAvailable > 0 ? ((project.available_devices / totalAvailable) * 100).toFixed(1) : 0;
        htmlContent += `
                <div class="project-card">
                    <div class="project-name">🏢 ${project.name}</div>
                    <div class="project-count">${project.available_devices}</div>
                    <div class="project-label">${percentage}% من الإجمالي</div>
                    <div style="margin-top: 6px; height: 4px; background: #f1f5f9; border-radius: 2px; overflow: hidden;">
                        <div style="width: ${percentage}%; height: 100%; background: #17a2b8; border-radius: 2px;"></div>
                    </div>
                </div>
        `;
    });
    
    htmlContent += `
            </div>
        </div>
        
        <div style="display: flex; justify-content: space-between; align-items: baseline; margin: 15px 0 12px;">
            <h2 style="font-size: 14pt; margin: 0; color: #0f172a; border-bottom: 2px solid #17a2b8; padding-bottom: 6px;">
                📋 قائمة الأجهزة المتاحة (${devices.length})
            </h2>
        </div>
    `;
    
    // ===== عرض الأجهزة =====
    htmlContent += `<div class="devices-grid">`;
    
    devices.forEach((device, index) => {
        const isNewPage = index > 0 && index % 9 === 0;
        if (isNewPage) {
            htmlContent += `</div><div class="page-break"></div><div class="devices-grid">`;
        }
        
        htmlContent += `
            <div class="device-card">
                <div class="image-container">
                    ${device.has_image && device.image_path ? 
                        `<img src="${storageBase}/${device.image_path}" class="device-image" alt="${device.name}">` : 
                        `<div class="no-image">💻</div>`
                    }
                </div>
                <div class="device-name">${device.name}</div>
                <div class="info-row"><strong>🔢 الرقم:</strong> <span>${device.serial_number}</span></div>
                <div class="info-row"><strong>📱 النوع:</strong> <span>${device.type_name}</span></div>
                <div class="info-row"><strong>🏷️ الماركة:</strong> <span>${device.brand} ${device.model || ''}</span></div>
                <div class="info-row"><strong>🏢 المشروع:</strong> <span>${device.project}</span></div>
                ${device.processor ? `<div class="info-row"><strong>💻 المعالج:</strong> <span>${device.processor}</span></div>` : ''}
                ${device.ram ? `<div class="info-row"><strong>🧠 الرام:</strong> <span>${device.ram}</span></div>` : ''}
                <div style="text-align: center; margin-top: 8px;">
                    <span class="type-badge">✅ متاح للتعيين</span>
                </div>
            </div>
        `;
    });
    
    htmlContent += `</div>`;
    
    // الفوتر
    htmlContent += `
        <div class="footer">
            <div style="display: flex; justify-content: center; gap: 20px; margin-bottom: 8px;">
                <span>📦 ${totalAvailable} إجمالي الأجهزة المتاحة</span>
                <span>🏢 ${projectsStats.filter(p => p.available_devices > 0).length} مشاريع</span>
                <span>📱 ${typeCount} أنواع</span>
            </div>
            <p>نظام إدارة الأجهزة - جميع الحقوق محفوظة © ${new Date().getFullYear()}</p>
            <p style="margin-top: 3px; font-size: 8pt; color: #94a3b8;">تم التحميل بواسطة: {{ Auth::user()->name ?? 'النظام' }} | ${dateString} ${timeString}</p>
        </div>
        
        <script>
            window.onload = function() {
                setTimeout(function() {
                    window.print();
                    setTimeout(function() {
                        window.close();
                    }, 500);
                }, 300);
            };
        <\/script>
    </body>
    </html>
    `;
    
    printWindow.document.open();
    printWindow.document.write(htmlContent);
    printWindow.document.close();
    };

    $.getJSON(printDataUrl, printParams)
        .done(function (data) {
            finishPrint(data.devices || []);
        })
        .fail(function () {
            alert('تعذر تحضير الطباعة. حاول مرة أخرى.');
        });
}
</script>
@endsection