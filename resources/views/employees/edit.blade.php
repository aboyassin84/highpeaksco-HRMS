@extends('layouts.app')
@section('title', 'تعديل الموظف')

@section('content')
<style>
    .custom-small {
        font-size: 0.85rem;
        color: #6c757d;
        display: block;
        margin-top: 0.25rem;
    }
    .insurance-hint {
        color: #dc3545;
        font-size: 0.85rem;
        display: block;
        margin-top: 0.25rem;
    }
    .readonly-field {
        background-color: #e9ecef !important;
        cursor: not-allowed;
    }
    .documents-table td {
        vertical-align: middle !important;
    }
    .documents-table .form-control-sm {
        min-width: 120px;
        display: inline-block;
        width: auto;
    }
    .doc-update-btn {
        padding: 2px 8px;
        font-size: 0.75rem;
        min-width: 32px;
    }
    /* Toast styles */
    #toast-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1050;
    }
    .toast-custom {
        min-width: 280px;
        color: #fff;
        padding: 14px 24px;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        animation: slideIn 0.3s ease;
        font-size: 0.95rem;
        direction: rtl;
        text-align: right;
    }
    .toast-custom.success { background: #28a745; }
    .toast-custom.danger { background: #dc3545; }
    .toast-custom.warning { background: #ffc107; color: #333; }
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    .btn-loading {
        opacity: 0.6;
        pointer-events: none;
    }
    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
        border-width: 0.15em;
    }
    /* ====== تأثير الراتب المخفي (Blur + Dots) ====== */
.salary-blurred {
    filter: blur(4px);
    -webkit-filter: blur(4px);
    -moz-filter: blur(4px);
    -o-filter: blur(4px);
    -ms-filter: blur(4px);
    display: inline-block;
    font-weight: bold;
    font-size: 16px;
    letter-spacing: 2px;
    color: #6c757d;
    user-select: none;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    cursor: not-allowed;
    background: transparent !important;
    animation: blurPulse 3s ease-in-out infinite;
}

/* 🔥 تأثير نبض الضبابية */
@keyframes blurPulse {
    0% { 
        filter: blur(3px); 
        opacity: 0.8; 
    }
    50% { 
        filter: blur(6px); 
        opacity: 1; 
        letter-spacing: 3px;
    }
    100% { 
        filter: blur(3px); 
        opacity: 0.8; 
    }
}

/* 🔥 عند التمرير يزيد الضبابية (اختياري) */
.salary-blurred:hover {
    filter: blur(8px) !important;
    -webkit-filter: blur(8px) !important;
    transition: filter 0.3s ease;
}
</style>

<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white text-center py-3 shadow-sm">
            <h4 class="mb-0">✏ تعديل الموظف: {{ $employee->name }}</h4>
            @can('التغييرات الوظيفية')
            <small class="d-block mt-1 text-warning">
                ⚠️ ملاحظة: لتغيير الراتب، المشروع، القسم، أو حالة العمل، يرجى استخدام 
                <a href="{{ route('employee-changes.index') }}" class="text-warning fw-bold">صفحة إدارة التغييرات</a>
            </small>
            @endcan
        </div>
        <div class="card-body p-4" id="container">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>⚠ {{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                </div>
            @endif
            
            <form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data" id="employeeForm">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- 👤 المعلومات الشخصية -->
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-light fw-bold">👤 المعلومات الشخصية</div>
                            <div class="card-body" style="background-color: #e9ecef;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-danger">الاسم <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" value="{{ $employee->name }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">البريد الإلكتروني</label>
                                        <input type="email" class="form-control" name="email" value="{{ $employee->email }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">رقم الهاتف</label>
                                        <input type="text" class="form-control" name="phone" value="{{ $employee->phone }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">تاريخ الميلاد</label>
                                        <input type="date" class="form-control" name="birth_date" value="{{ $employee->birth_date }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">الجنس</label>
                                        <select name="gender" class="form-control">
                                            <option value="">اختر الجنس</option>
                                            <option value="male" {{ $employee->gender == 'male' ? 'selected' : '' }}>ذكر</option>
                                            <option value="female" {{ $employee->gender == 'female' ? 'selected' : '' }}>أنثى</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">الجنسية</label>
                                        @php
                                            $knownNats = array_keys(config('nationalities'));
                                            $natIsOther = $employee->nationality && !in_array($employee->nationality, $knownNats, true);
                                        @endphp
                                        <select name="nationality" class="form-control" id="nationalitySelect">
                                            <option value="">اختر الجنسية</option>
                                            @foreach (config('nationalities') as $nat => $flag)
                                                <option value="{{ $nat }}" {{ $employee->nationality == $nat ? 'selected' : '' }}>{{ $flag }} {{ $nat }}</option>
                                            @endforeach
                                            <option value="other" {{ $natIsOther ? 'selected' : '' }}>🌍 أخرى</option>
                                        </select>
                                        <input type="text" class="form-control mt-2" name="nationality_other" id="nationalityOtherInput" 
                                               placeholder="أدخل الجنسية" value="{{ $natIsOther ? $employee->nationality : '' }}"
                                               style="display: {{ $natIsOther ? 'block' : 'none' }};">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">الرقم الوطني / جواز السفر</label>
                                        <input type="text" class="form-control" name="id_number" value="{{ $employee->id_number }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">نوع الموظف</label>
                                        <select name="employee_type" class="form-control">
                                            <option value="normal" {{ $employee->employee_type == 'normal' ? 'selected' : '' }}>عادي</option>
                                            <option value="vip" {{ $employee->employee_type == 'vip' ? 'selected' : '' }}>مهم</option>
                                            <option value="excluded" {{ $employee->employee_type == 'excluded' ? 'selected' : '' }}>مُستثنى</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">الحالة الاجتماعية</label>
                                        <select name="marital_status" class="form-control">
                                            <option value="">اختر الحالة</option>
                                            <option value="single" {{ $employee->marital_status == 'single' ? 'selected' : '' }}>أعزب</option>
                                            <option value="married" {{ $employee->marital_status == 'married' ? 'selected' : '' }}>متزوج</option>
                                            <option value="divorced" {{ $employee->marital_status == 'divorced' ? 'selected' : '' }}>مطلق</option>
                                            <option value="widowed" {{ $employee->marital_status == 'widowed' ? 'selected' : '' }}>أرمل</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">الحالة</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control readonly-field" 
                                                   value="{{ $employee->is_active ? 'نشط' : 'غير نشط' }}" readonly disabled>
                                            @can('التغييرات الوظيفية')
                                            <a href="{{ route('employee-changes.index') }}" class="btn btn-outline-primary">
                                                <i class="fas fa-exchange-alt"></i> تغيير
                                            </a>
                                            @endcan
                                        </div>
                                        <small class="text-muted">لتغيير حالة الموظف، استخدم صفحة إدارة التغييرات</small>
                                    </div>
                                    
                                    @if(!$employee->is_active && $employee->work_end_date)
                                    <div class="col-md-6">
                                        <label class="form-label">تاريخ انتهاء العمل</label>
                                        <input type="text" class="form-control readonly-field" 
                                               value="{{ \Carbon\Carbon::parse($employee->work_end_date)->format('d/m/Y') }}" readonly disabled>
                                    </div>
                                    @endif
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-danger">عمالة منتظمة</label>
                                        <select name="work_status" class="form-control" id="workStatusSelect">
                                            <option value="regular" {{ $employee->work_status == 'regular' ? 'selected' : '' }}>نعم</option>
                                            <option value="casual" {{ $employee->work_status == 'casual' ? 'selected' : '' }}>لا</option>
                                        </select>
                                        <small id="workStatusHint" class="custom-small" style="display: {{ $employee->work_status == 'casual' ? 'block' : 'none' }};">
                                            سيتم احتساب يوميات العمل فقط بدون احتساب الإجازات الأسبوعية أو الرسمية 🕒
                                        </small>
                                    </div>
                                    
                                    <div class="col-12">
                                        @php
                                            $housingNames = ($housings ?? collect())->pluck('name')->all();
                                            $addrIsOther = $employee->address && !in_array($employee->address, $housingNames, true);
                                        @endphp
                                        <label class="form-label text-danger">سكن الشركة</label>
                                        <select name="address" class="form-control" id="addressSelect">
                                            <option value="">اختر سكن الشركة</option>
                                            @foreach (($housings ?? []) as $housing)
                                                <option value="{{ $housing->name }}" {{ $employee->address == $housing->name ? 'selected' : '' }}>
                                                    {{ $housing->name }}
                                                    @if($housing->project)
                                                        — {{ $housing->project->name }}
                                                    @endif
                                                </option>
                                            @endforeach
                                            <option value="other" {{ $addrIsOther ? 'selected' : '' }}>أخرى — إدخال يدوي</option>
                                        </select>
                                        <div id="addressOtherWrap" class="{{ $addrIsOther ? '' : 'd-none' }} mt-2">
                                            <input type="text" name="address_other" id="addressOtherInput" class="form-control"
                                                   placeholder="أدخل عنوان السكن الجديد" value="{{ $addrIsOther ? $employee->address : '' }}"
                                                   {{ $addrIsOther ? 'required' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 💼 المعلومات الوظيفية -->
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-light fw-bold">💼 المعلومات الوظيفية</div>
                            <div class="card-body" style="background-color: #e9ecef;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-danger">القسم</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control readonly-field" 
                                                   value="{{ $employee->department->name ?? '-' }}" readonly disabled>
                                            @can('التغييرات الوظيفية')
                                            <a href="{{ route('employee-changes.index') }}" class="btn btn-outline-primary">
                                                <i class="fas fa-exchange-alt"></i> تغيير
                                            </a>
                                            @endcan
                                        </div>
                                        <input type="hidden" name="department_id" value="{{ $employee->department_id }}">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-danger">الشيفت</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control readonly-field" 
                                                   value="{{ $employee->shift->name ?? 'بدون شيفت' }}" readonly disabled>
                                            @can('مدير الشؤون الادارية')
                                            <a href="{{ route('shift-management.index') }}" class="btn btn-outline-primary" target="_blank">
                                                <i class="fas fa-clock"></i> إدارة
                                            </a>
                                            @endcan
                                        </div>
                                        <input type="hidden" name="shift_id" value="{{ $employee->shift_id }}">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-danger">المشروع</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control readonly-field" 
                                                   value="{{ $employee->project->name ?? 'بدون مشروع' }}" readonly disabled>
                                            @can('التغييرات الوظيفية')
                                            <a href="{{ route('employee-changes.index') }}" class="btn btn-outline-primary">
                                                <i class="fas fa-exchange-alt"></i> تغيير
                                            </a>
                                            @endcan
                                        </div>
                                        <input type="hidden" name="project_id" value="{{ $employee->project_id }}">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">المسمى الوظيفي</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control readonly-field bg-light" 
                                                   value="{{ $employee->job_title ?? 'بدون مسمى' }}" readonly disabled>
                                            @can('التغييرات الوظيفية')
                                            <a href="{{ route('employee-changes.index') }}" class="btn btn-outline-primary">
                                                <i class="fas fa-exchange-alt"></i> تغيير
                                            </a>
                                            @endcan
                                        </div>
                                        <small class="text-muted">لتغيير المسمى الوظيفي، استخدم صفحة إدارة التغييرات</small>
                                        <input type="hidden" name="job_title" value="{{ $employee->job_title }}">
                                    </div>
                                    
                                    @can('عرض المرتبات')
<div class="col-md-6">
    <label class="form-label text-danger">الراتب الأساسي</label>
    <div class="input-group">
        @if($employee->salary_hidden)
            <input type="text" class="form-control readonly-field salary-blurred" 
                   value="{{ $employee->hidden_dots }}" readonly disabled>
            <span class="input-group-text bg-light">
                <i class="fas fa-lock text-danger"></i>
            </span>
            <input type="hidden" name="base_salary" value="{{ $employee->base_salary ?? 0 }}">
            <input type="hidden" name="currency" value="{{ $employee->currency ?? 'LYD' }}">
        @else
            <input type="text" class="form-control readonly-field" 
                   value="{{ number_format($employee->base_salary, 2) }} {{ $employee->currency }}" readonly disabled>
            <input type="hidden" name="base_salary" value="{{ $employee->base_salary }}">
            <input type="hidden" name="currency" value="{{ $employee->currency }}">
        @endif
        @can('التغييرات الوظيفية')
        <a href="{{ route('employee-changes.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-exchange-alt"></i> تغيير
        </a>
        @endcan
    </div>
    
</div>
                                    @endcan
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">تاريخ صدور بطاقة الحصر</label>
                                        <input type="date" class="form-control" name="census_card_issue_date" value="{{ old('census_card_issue_date', $employee->census_card_issue_date) }}">
                                        <small class="text-muted">أكتب التاريخ في حالة وجود بطاقة حصر</small>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-danger">مؤمن عليه</label>
                                        <select name="insured" class="form-control" id="insuredSelect">
                                            <option value="yes" {{ $employee->insured == 'yes' ? 'selected' : '' }}>نعم</option>
                                            <option value="no" {{ $employee->insured == 'no' ? 'selected' : '' }}>لا</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6" id="insuranceTypeDiv" style="display: {{ $employee->insured == 'yes' ? 'block' : 'none' }};">
                                        <label class="form-label">نوع التأمين</label>
                                        <select name="insurance_type" class="form-control" id="insuranceTypeSelect">
                                            <option value="percentage" {{ $employee->insurance_type == 'percentage' ? 'selected' : '' }}>نسبة مئوية</option>
                                            <option value="fixed" {{ $employee->insurance_type == 'fixed' ? 'selected' : '' }}>قيمة ثابتة</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6" id="insurancePercentageDiv" style="display: {{ $employee->insured == 'yes' && $employee->insurance_type == 'percentage' ? 'block' : 'none' }};">
                                        <label class="form-label">نسبة التأمين (%)</label>
                                        <input type="number" step="0.001" class="form-control" name="insurance_value" id="insurancePercentageInput" value="{{ $employee->insurance_value ?? '5.125' }}">
                                    </div>
                                    
                                    <div class="col-md-6" id="insuranceFixedDiv" style="display: {{ $employee->insured == 'yes' && $employee->insurance_type == 'fixed' ? 'block' : 'none' }};">
                                        <label class="form-label">قيمة التأمين الثابتة</label>
                                        <input type="number" step="0.01" class="form-control" name="insurance_value" id="insuranceFixedInput" value="{{ $employee->insurance_value ?? '' }}">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-danger">تاريخ التعيين</label>
                                        <input type="date" class="form-control" name="hire_date" value="{{ $employee->hire_date }}">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">الشهادة العلمية</label>
                                        <input type="text" class="form-control" name="certificate" value="{{ $employee->certificate }}">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-danger">عدد الإجازات السنوية</label>
                                        <input type="number" class="form-control" name="annual_leaves" value="{{ $employee->annual_leaves }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- المعلومات البنكية -->
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-light fw-bold">
                                <i class="fas fa-university me-2"></i> 🏦 المعلومات البنكية
                            </div>
                            <div class="card-body" style="background-color: #e9ecef;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">اسم البنك</label>
                                        <input type="text" class="form-control" name="bank_name" 
                                               value="{{ old('bank_name', $employee->bank_name) }}" 
                                               placeholder="مثال: مصرف الجمهورية">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">رقم الحساب</label>
                                        <input type="text" class="form-control" name="bank_account_number" 
                                               value="{{ old('bank_account_number', $employee->bank_account_number) }}" 
                                               placeholder="رقم الحساب البنكي">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 📷 الصورة و📄 المستندات -->
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
                                <span>📷 الصورة و📄 المستندات</span>
                                @can('تعديل مستندات')
                                <span class="badge bg-info">قابل للتعديل</span>
                                @endcan
                            </div>
                            <div class="card-body" style="background-color: #e9ecef;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">الصورة الشخصية الحالية</label>
                                        @if ($employee->photo)
                                            <div class="mb-3">
                                                <img src="{{ asset('public/storage/' . $employee->photo) }}" alt="الصورة الشخصية" class="img-fluid rounded shadow-sm" style="max-width: 150px; max-height: 150px;">
                                            </div>
                                        @else
                                            <p class="text-muted">لا توجد صورة شخصية</p>
                                        @endif
                                        <label class="form-label">تغيير الصورة الشخصية</label>
                                        <input type="file" class="form-control" name="photo" accept="image/*" id="photoInput">
                                        <small class="text-muted">يجب أن تكون الصورة بصيغة JPG, PNG بحد أقصى 2MB</small>
                                        <div class="mt-3">
                                            <img id="photoPreview" class="img-fluid rounded shadow-sm" style="max-width: 150px; max-height: 150px; display: none;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">رفع مستندات جديدة</label>
                                        <div id="documents-container">
                                            <div class="document-row border p-2 rounded mb-2">
                                                <input type="file" class="form-control mb-2" name="documents[]" accept=".pdf,.doc,.docx,.jpg,.png">
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <select class="form-control form-control-sm doc-type-select" name="document_types[]" onchange="toggleOtherInputAdd(this)">
                                                            <option value="">-- اختر نوع المستند --</option>
                                                            <option value="C.V">📄 C.V</option>
                                                            <option value="جواز سفر">🛂 جواز سفر</option>
                                                            <option value="بطاقة شخصية">🪪 بطاقة شخصية</option>
                                                            <option value="شهادة تخرج">🎓 شهادة تخرج</option>
                                                            <option value="بطاقة حصر">🪪 بطاقة حصر</option>
                                                            <option value="عقد عمل">📋 عقد عمل</option>
                                                            <option value="other">✏️ أخرى (اكتب يدوياً)</option>
                                                        </select>
                                                        <input type="text" class="form-control form-control-sm mt-1 other-type-input-add" 
                                                               style="display: none;" placeholder="أدخل نوع المستند" name="document_types_other[]">
                                                    </div>
                                                    <div class="col-6">
                                                        <input type="text" class="form-control form-control-sm" name="document_descriptions[]" placeholder="وصف المستند">
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeDocumentRow(this)">
                                                    <i class="fas fa-times"></i> إزالة هذا المستند
                                                </button>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addDocumentRow()">
                                            <i class="fas fa-plus"></i> إضافة مستند آخر
                                        </button>
                                        <small class="text-muted d-block mt-2">يمكن رفع أكثر من ملف بحد أقصى 5MB لكل ملف</small>
                                    </div>
                                </div>

                                <!-- قائمة المستندات الموجودة -->
                                @if($employee->documents->isNotEmpty())
                                    <hr>
                                    <div class="mt-3 mb-2">
                                        <h6 class="fw-bold mb-0">📄 المستندات المرفوعة ({{ $employee->documents->count() }})</h6>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered table-hover documents-table" style="font-size: 0.85rem;">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 40px;">#</th>
                                                    <th>اسم الملف</th>
                                                    <th style="min-width: 160px;">النوع</th>
                                                    <th style="min-width: 180px;">الوصف</th>
                                                    <th style="width: 100px;">تاريخ الرفع</th>
                                                    <th style="width: 220px;">الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($employee->documents as $index => $doc)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td>
                                                        <a href="{{ asset('public/storage/' . $doc->file_path) }}" target="_blank" class="text-primary">
                                                            <i class="fas fa-file me-1"></i> {{ Str::limit($doc->file_name, 30) }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-1">
                                                            <div style="flex: 1;">
                                                                <select class="form-control form-control-sm type-select" 
                                                                        style="min-width: 140px; width: 100%;"
                                                                        id="type-select-{{ $doc->id }}">
                                                                    <option value="">-- اختر النوع --</option>
                                                                    <option value="C.V" {{ $doc->type == 'C.V' ? 'selected' : '' }}>📄 C.V</option>
                                                                    <option value="جواز سفر" {{ $doc->type == 'جواز سفر' ? 'selected' : '' }}>🛂 جواز سفر</option>
                                                                    <option value="بطاقة شخصية" {{ $doc->type == 'بطاقة شخصية' ? 'selected' : '' }}>🪪 بطاقة شخصية</option>
                                                                    <option value="شهادة تخرج" {{ $doc->type == 'شهادة تخرج' ? 'selected' : '' }}>🎓 شهادة تخرج</option>
                                                                    <option value="بطاقة حصر" {{ $doc->type == 'بطاقة حصر' ? 'selected' : '' }}>🪪 بطاقة حصر</option>
                                                                    <option value="عقد عمل" {{ $doc->type == 'عقد عمل' ? 'selected' : '' }}>📋 عقد عمل</option>
                                                                    <option value="other" {{ !in_array($doc->type, ['C.V', 'جواز سفر', 'بطاقة شخصية', 'شهادة تخرج', 'بطاقة حصر', 'عقد عمل']) && $doc->type ? 'selected' : '' }}>✏️ أخرى</option>
                                                                </select>
                                                                <input type="text" class="form-control form-control-sm mt-1 other-type-input" 
                                                                       style="display: {{ !in_array($doc->type, ['C.V', 'جواز سفر', 'بطاقة شخصية', 'شهادة تخرج', 'بطاقة حصر', 'عقد عمل']) && $doc->type ? 'block' : 'none' }};"
                                                                       placeholder="أدخل نوع المستند"
                                                                       value="{{ !in_array($doc->type, ['C.V', 'جواز سفر', 'بطاقة شخصية', 'شهادة تخرج', 'بطاقة حصر', 'عقد عمل']) ? $doc->type : '' }}"
                                                                       id="other-type-{{ $doc->id }}">
                                                            </div>
                                                            @can('تعديل مستندات')
                                                            <button type="button" class="btn btn-sm btn-outline-primary doc-update-btn" 
                                                                    onclick="updateDocumentType({{ $doc->id }})"
                                                                    title="حفظ النوع"
                                                                    id="btn-type-{{ $doc->id }}">
                                                                <i class="fas fa-save"></i>
                                                            </button>
                                                            @endcan
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-1">
                                                            <input type="text" class="form-control form-control-sm desc-input" 
                                                                   style="min-width: 140px; width: 100%;"
                                                                   placeholder="وصف المستند"
                                                                   value="{{ $doc->description ?? '' }}"
                                                                   id="desc-input-{{ $doc->id }}">
                                                            @can('تعديل مستندات')
                                                            <button type="button" class="btn btn-sm btn-outline-primary doc-update-btn" 
                                                                    onclick="updateDocumentDescription({{ $doc->id }})"
                                                                    title="حفظ الوصف"
                                                                    id="btn-desc-{{ $doc->id }}">
                                                                <i class="fas fa-save"></i>
                                                            </button>
                                                            @endcan
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">{{ $doc->created_at->format('Y-m-d') }}</small>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-1 flex-wrap">
                                                            <a href="{{ asset('public/storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm btn-primary" title="عرض المستند">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ asset('public/storage/' . $doc->file_path) }}" download class="btn btn-sm btn-success" title="تحميل المستند">
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                            @can('حذف المستندات')
                                                                <button type="button" class="btn btn-sm btn-danger" title="حذف المستند"
                                                                        onclick="deleteDocument({{ $doc->id }}, '{{ addslashes($doc->file_name) }}')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            @else
                                                                <button class="btn btn-sm btn-secondary" disabled title="ليس لديك صلاحية للحذف">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            @endcan
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-info mt-3 mb-0">
                                        <i class="fas fa-info-circle me-2"></i> لا توجد مستندات مرفوعة
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- 📝 ملاحظات إضافية -->
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-light fw-bold">📝 ملاحظات إضافية</div>
                            <div class="card-body" style="background-color: #e9ecef;">
                                <textarea class="form-control" name="notes" rows="4">{{ $employee->notes }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- ✅ أزرار الحفظ -->
                    <div class="col-md-12 d-flex justify-content-between">
                        <button type="submit" class="btn btn-success px-4 py-2 shadow">
                            <i class="fas fa-save me-2"></i> حفظ التعديلات
                        </button>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary px-4 py-2 shadow">
                            <i class="fas fa-arrow-left me-2"></i> رجوع
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
// =============================================
// دوال تحديث المستندات - باستخدام POST فقط
// =============================================

/**
 * تحديث نوع المستند
 */
function updateDocumentType(docId) {
    const select = document.getElementById('type-select-' + docId);
    const otherInput = document.getElementById('other-type-' + docId);
    const btn = document.getElementById('btn-type-' + docId);
    
    let typeValue = select.value;
    
    // إذا كان النوع "أخرى" نأخذ القيمة من حقل الإدخال
    if (typeValue === 'other') {
        typeValue = otherInput.value.trim();
        if (!typeValue) {
            showToast('⚠️ يرجى إدخال نوع المستند.', 'warning');
            return;
        }
    }
    
    const url = '{{ url('/documents') }}/' + docId + '/update-type';
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // تعطيل الزر وإظهار مؤشر التحميل
    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
    btn.disabled = true;
    
    // ✅ استخدام POST فقط (بدون _method)
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ type: typeValue })
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                let errorMsg = 'فشل التحديث (كود ' + response.status + ')';
                try {
                    const json = JSON.parse(text);
                    if (json.message) errorMsg = json.message;
                } catch (e) {
                    if (text && text.length < 200) errorMsg = text;
                }
                throw new Error(errorMsg);
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // ✅ نجاح التحديث
            let optionExists = false;
            for (let i = 0; i < select.options.length; i++) {
                if (select.options[i].value === typeValue) {
                    optionExists = true;
                    break;
                }
            }
            
            if (!optionExists && typeValue !== 'other' && typeValue !== '') {
                const newOption = document.createElement('option');
                newOption.value = typeValue;
                newOption.text = typeValue;
                select.appendChild(newOption);
            }
            
            select.value = typeValue;
            
            if (typeValue !== 'other') {
                otherInput.style.display = 'none';
                otherInput.value = '';
            } else {
                otherInput.style.display = 'block';
            }
            
            showToast('✅ تم تحديث نوع المستند بنجاح', 'success');
        } else {
            showToast('⚠️ ' + (data.message || 'فشل التحديث'), 'warning');
        }
    })
    .catch(error => {
        console.error('❌ خطأ:', error);
        showToast('⚠️ ' + error.message, 'danger');
    })
    .finally(() => {
        btn.innerHTML = originalHtml;
        btn.disabled = false;
    });
}

/**
 * تحديث وصف المستند
 */
function updateDocumentDescription(docId) {
    const input = document.getElementById('desc-input-' + docId);
    const btn = document.getElementById('btn-desc-' + docId);
    const description = input.value.trim();
    
    const url = '{{ url('/documents') }}/' + docId + '/update-description';
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
    btn.disabled = true;
    
    // ✅ استخدام POST فقط (بدون _method)
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ description: description })
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                let errorMsg = 'فشل التحديث (كود ' + response.status + ')';
                try {
                    const json = JSON.parse(text);
                    if (json.message) errorMsg = json.message;
                } catch (e) {
                    if (text && text.length < 200) errorMsg = text;
                }
                throw new Error(errorMsg);
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast('✅ تم تحديث وصف المستند بنجاح', 'success');
        } else {
            showToast('⚠️ ' + (data.message || 'فشل التحديث'), 'warning');
        }
    })
    .catch(error => {
        console.error('❌ خطأ:', error);
        showToast('⚠️ ' + error.message, 'danger');
    })
    .finally(() => {
        btn.innerHTML = originalHtml;
        btn.disabled = false;
    });
}

/**
 * حذف مستند
 */
function deleteDocument(docId, fileName) {
    if (!confirm('⚠️ تحذير!\n\nهل أنت متأكد من حذف المستند "' + fileName + '"؟\n\nسيتم حذف الملف بشكل نهائي ولا يمكن استعادته!')) {
        return;
    }
    
    const url = '{{ url('/documents') }}/' + docId + '/delete';
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({})
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                let errorMsg = 'فشل الحذف (كود ' + response.status + ')';
                try {
                    const json = JSON.parse(text);
                    if (json.message) errorMsg = json.message;
                } catch (e) {}
                throw new Error(errorMsg);
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast('✅ تم حذف المستند بنجاح', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('⚠️ ' + (data.message || 'فشل الحذف'), 'warning');
        }
    })
    .catch(error => {
        console.error('❌ خطأ:', error);
        showToast('⚠️ ' + error.message, 'danger');
    });
}

/**
 * دالة عرض رسائل (Toast)
 */
function showToast(message, type = 'success') {
    // إزالة أي Toast موجود مسبقاً
    document.querySelectorAll('.toast-custom').forEach(toast => {
        if (toast.textContent === message) {
            toast.remove();
        }
    });
    
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;max-width:400px;width:100%;';
        document.body.appendChild(container);
    }
    
    const colors = {
        success: '#28a745',
        danger: '#dc3545',
        warning: '#ffc107',
        info: '#17a2b8'
    };
    
    const toast = document.createElement('div');
    toast.className = 'toast-custom ' + type;
    toast.style.cssText = `
        padding: 14px 20px;
        border-radius: 8px;
        background: ${colors[type] || colors.info};
        color: ${type === 'warning' ? '#333' : '#fff'};
        font-size: 0.95rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        animation: slideIn 0.3s ease;
        direction: rtl;
        text-align: right;
        word-break: break-word;
    `;
    toast.textContent = message;
    
    // زر الإغلاق
    const closeBtn = document.createElement('span');
    closeBtn.style.cssText = 'float:left;cursor:pointer;font-weight:bold;margin-left:10px;opacity:0.7;';
    closeBtn.textContent = '✕';
    closeBtn.onclick = () => toast.remove();
    toast.prepend(closeBtn);
    
    container.appendChild(toast);
    
    // إزالة تلقائية بعد 4 ثواني
    setTimeout(() => {
        if (toast.parentNode) {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s ease';
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 300);
        }
    }, 4000);
}

// =============================================
// دوال إضافية - إظهار/إخفاء حقل "أخرى"
// =============================================
function toggleOtherInputAdd(select) {
    var row = select.closest('.document-row');
    var otherInput = row.querySelector('.other-type-input-add');
    if (select.value === 'other') {
        otherInput.style.display = 'block';
        otherInput.required = true;
        select.name = 'document_types_temp';
        otherInput.name = 'document_types[]';
    } else {
        otherInput.style.display = 'none';
        otherInput.required = false;
        otherInput.value = '';
        select.name = 'document_types[]';
        otherInput.name = 'document_types_other[]';
    }
}

function addDocumentRow() {
    var container = document.getElementById('documents-container');
    var row = document.createElement('div');
    row.className = 'document-row border p-2 rounded mb-2';
    row.innerHTML = `
        <input type="file" class="form-control mb-2" name="documents[]" accept=".pdf,.doc,.docx,.jpg,.png">
        <div class="row g-2">
            <div class="col-6">
                <select class="form-control form-control-sm doc-type-select" name="document_types[]" onchange="toggleOtherInputAdd(this)">
                    <option value="">-- اختر نوع المستند --</option>
                    <option value="C.V">📄 C.V</option>
                    <option value="جواز سفر">🛂 جواز سفر</option>
                    <option value="بطاقة شخصية">🪪 بطاقة شخصية</option>
                    <option value="شهادة تخرج">🎓 شهادة تخرج</option>
                    <option value="بطاقة حصر">🪪 بطاقة حصر</option>
                    <option value="عقد عمل">📋 عقد عمل</option>
                    <option value="other">✏️ أخرى (اكتب يدوياً)</option>
                </select>
                <input type="text" class="form-control form-control-sm mt-1 other-type-input-add" 
                       style="display: none;" placeholder="أدخل نوع المستند" name="document_types_other[]">
            </div>
            <div class="col-6">
                <input type="text" class="form-control form-control-sm" name="document_descriptions[]" placeholder="وصف المستند">
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeDocumentRow(this)">
            <i class="fas fa-times"></i> إزالة هذا المستند
        </button>
    `;
    container.appendChild(row);
}

function removeDocumentRow(button) {
    button.closest('.document-row').remove();
}

// =============================================
// تهيئة الصفحة
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    var addressSelect = document.getElementById('addressSelect');
    var addressOtherInput = document.getElementById('addressOtherInput');
    var addressOtherWrap = document.getElementById('addressOtherWrap');
    function toggleAddressOther() {
        if (!addressSelect || !addressOtherInput || !addressOtherWrap) return;
        if (addressSelect.value === 'other') {
            addressOtherWrap.classList.remove('d-none');
            addressOtherInput.required = true;
        } else {
            addressOtherWrap.classList.add('d-none');
            addressOtherInput.required = false;
            if (!addressOtherWrap.dataset.keep) {
                addressOtherInput.value = '';
            }
            addressOtherWrap.dataset.keep = '';
        }
    }
    if (addressSelect) {
        addressSelect.addEventListener('change', toggleAddressOther);
        toggleAddressOther();
    }

    // إظهار/إخفاء حقل "أخرى" عند تغيير الـ select
    document.querySelectorAll('.type-select').forEach(function(select) {
        select.addEventListener('change', function() {
            var docId = this.id.replace('type-select-', '');
            var otherInput = document.getElementById('other-type-' + docId);
            if (this.value === 'other') {
                otherInput.style.display = 'block';
                otherInput.focus();
            } else {
                otherInput.style.display = 'none';
                otherInput.value = '';
            }
        });
    });
    
    // ربط أحداث "إظهار أخرى" للصفوف المضافة
    document.querySelectorAll('.doc-type-select').forEach(function(select) {
        select.addEventListener('change', function() {
            toggleOtherInputAdd(this);
        });
    });
});
</script>
@endsection