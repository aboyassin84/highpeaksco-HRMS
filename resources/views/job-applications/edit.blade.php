{{-- resources/views/job-applications/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'تعديل طلب توظيف')

<!-- Tom Select CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<style>
    .form-section {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        margin-bottom: 20px;
        background: #fff;
    }
    .form-section:hover {
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .form-section .card-header {
        padding: 12px 20px;
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    .form-section .card-body {
        padding: 20px 22px;
    }
    .form-label {
        font-weight: 600;
        font-size: 0.9rem;
        color: #2d3748;
        margin-bottom: 6px;
        display: block;
    }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1.5px solid #e2e8f0;
        transition: all 0.3s ease;
        padding: 8px 14px;
        width: 100%;
    }
    .form-control:focus, .form-select:focus {
        border-color: #c9a84c;
        box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.15);
        outline: none;
    }
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #dc3545;
    }
    .section-icon {
        margin-left: 10px;
        font-size: 1.1rem;
    }
    .required-star {
        color: #e53e3e;
        margin-right: 3px;
    }
    .btn-update {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border: none;
        padding: 12px 45px;
        font-weight: 700;
        font-size: 1.1rem;
        border-radius: 10px;
        transition: all 0.3s ease;
        color: #fff;
    }
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(245, 158, 11, 0.4);
        color: #fff;
    }
    .btn-cancel {
        padding: 12px 35px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s ease;
        background: #6c757d;
        color: #fff;
        border: none;
    }
    .btn-cancel:hover {
        transform: translateY(-2px);
        background: #5a6268;
        color: #fff;
    }
    .header-title {
        font-size: 1.4rem;
        font-weight: 700;
    }
    .header-title .gold {
        color: #c9a84c;
    }
    .badge-required {
        background: #e53e3e;
        color: #fff;
        font-size: 0.7rem;
        padding: 2px 8px;
        border-radius: 20px;
        margin-right: 5px;
    }
    .badge-readonly {
        background: #6b7280;
        color: #fff;
        font-size: 0.6rem;
        padding: 2px 8px;
        border-radius: 20px;
        margin-right: 5px;
    }
    .divider-gold {
        height: 3px;
        background: linear-gradient(90deg, #c9a84c, #f4e2a3, #c9a84c);
        border-radius: 2px;
        margin: 4px 0 8px 0;
    }
    .field-readonly {
        background-color: #f3f4f6;
        cursor: not-allowed;
        opacity: 0.8;
    }
    
    .file-upload-wrapper {
        position: relative;
        width: 100%;
    }
    .file-upload-wrapper .file-upload-label {
        display: block;
        padding: 12px 20px;
        background: #f8f6f2;
        border: 2px dashed #c9a84c;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        color: #4a5568;
    }
    .file-upload-wrapper .file-upload-label:hover {
        background: #f0ede6;
        border-color: #b8942a;
    }
    .file-upload-wrapper .file-upload-label i {
        font-size: 2rem;
        color: #c9a84c;
        display: block;
        margin-bottom: 8px;
    }
    .file-upload-wrapper input[type="file"] {
        display: none;
    }
    .file-upload-wrapper .file-name {
        margin-top: 8px;
        font-size: 0.85rem;
        color: #2d3748;
        display: none;
    }
    .file-upload-wrapper .file-name.show {
        display: block;
    }
    .file-upload-wrapper .file-name .remove-file {
        color: #e53e3e;
        cursor: pointer;
        margin-right: 8px;
        font-weight: bold;
    }
    .current-file {
        background: #f0fdf4;
        border: 1px solid #86efac;
        border-radius: 8px;
        padding: 10px 15px;
        margin-bottom: 15px;
    }
    .current-file i {
        color: #16a34a;
    }
    .current-file .file-actions a {
        margin-right: 10px;
    }

    /* ===== إصلاح كامل لتنسيقات Tom Select ===== */
    .ts-wrapper {
        width: 100% !important;
        display: block !important;
        position: relative !important;
    }
    .ts-wrapper .ts-control {
        background-color: #fff !important;
        border-radius: 8px !important;
        border: 1.5px solid #e2e8f0 !important;
        min-height: 42px !important;
        font-size: 0.95rem !important;
        box-shadow: none !important;
        padding: 6px 12px !important;
        display: flex !important;
        align-items: center !important;
    }
    .ts-wrapper .ts-control:hover {
        border-color: #c9a84c !important;
    }
    .ts-wrapper .ts-control:focus,
    .ts-wrapper.focus .ts-control {
        border-color: #c9a84c !important;
        box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.15) !important;
    }
    .ts-wrapper .ts-control .ts-input {
        flex: 1 !important;
    }
    .ts-wrapper .ts-control .ts-button {
        background: transparent !important;
        color: #999 !important;
    }
    .ts-wrapper .ts-dropdown {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
        z-index: 9999 !important;
        position: absolute !important;
        width: 100% !important;
        margin-top: 4px !important;
        background: #fff !important;
    }
    .ts-wrapper .ts-dropdown .option {
        padding: 8px 14px !important;
        cursor: pointer !important;
    }
    .ts-wrapper .ts-dropdown .option.active {
        background-color: #c9a84c !important;
        color: #fff !important;
    }
    .ts-wrapper .ts-dropdown .option:hover {
        background-color: #f0ede6 !important;
        color: #1a2a3a !important;
    }
    .is-invalid + .ts-wrapper .ts-control {
        border-color: #dc3545 !important;
    }
    .ts-wrapper .ts-control .item {
        font-size: 0.95rem !important;
    }
    .ts-wrapper .ts-control .placeholder {
        color: #a0aec0 !important;
    }
</style>

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #1a2a3a, #2a3a4a); border-bottom: 3px solid #f59e0b;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-white header-title">
                            <i class="fas fa-edit me-2" style="color: #f59e0b;"></i>
                            <span class="gold">✦</span> تعديل طلب توظيف
                        </h5>
                        <div>
                            <a href="{{ route('job-applications.show', $jobApplication) }}" class="btn btn-info btn-sm text-white">
                                <i class="fas fa-eye me-1"></i> عرض
                            </a>
                            <a href="{{ route('job-applications.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-right me-1"></i> رجوع
                            </a>
                        </div>
                    </div>
                    <div class="divider-gold"></div>
                </div>

                <div class="card-body" style="background: #f8f6f2; padding: 30px;">
                    <form action="{{ route('job-applications.update', $jobApplication) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <!-- البيانات الشخصية -->
                                <div class="form-section card">
                                    <div class="card-header" style="background: linear-gradient(135deg, #2c3e6b, #1a2a4a); color: #fff;">
                                        <i class="fas fa-user section-icon"></i> البيانات الشخصية
                                        <span class="badge-required">مطلوب</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-signature me-1" style="color: #c9a84c;"></i>
                                                الاسم رباعي <span class="required-star">*</span>
                                            </label>
                                            <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" 
                                                   value="{{ old('full_name', $jobApplication->full_name) }}" required>
                                            @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-calendar-alt me-1" style="color: #c9a84c;"></i>
                                                        تاريخ الميلاد <span class="required-star">*</span>
                                                    </label>
                                                    <input type="date" name="personal_data[birth_date]" class="form-control @error('personal_data.birth_date') is-invalid @enderror" 
                                                           value="{{ old('personal_data.birth_date', $jobApplication->getPersonalField('birth_date')) }}" required>
                                                    @error('personal_data.birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-map-marker-alt me-1" style="color: #c9a84c;"></i>
                                                        مكان الميلاد <span class="required-star">*</span>
                                                    </label>
                                                    <input type="text" name="personal_data[birth_place]" class="form-control @error('personal_data.birth_place') is-invalid @enderror" 
                                                           value="{{ old('personal_data.birth_place', $jobApplication->getPersonalField('birth_place')) }}" placeholder="المدينة" required>
                                                    @error('personal_data.birth_place') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-heart me-1" style="color: #c9a84c;"></i>
                                                        الحالة الاجتماعية
                                                    </label>
                                                    <select name="personal_data[marital_status]" class="tom-select">
                                                        <option value="">-- اختر --</option>
                                                        <option value="اعزب" {{ old('personal_data.marital_status', $jobApplication->getPersonalField('marital_status')) == 'اعزب' ? 'selected' : '' }}>أعزب</option>
                                                        <option value="متزوج" {{ old('personal_data.marital_status', $jobApplication->getPersonalField('marital_status')) == 'متزوج' ? 'selected' : '' }}>متزوج</option>
                                                        <option value="ارمل" {{ old('personal_data.marital_status', $jobApplication->getPersonalField('marital_status')) == 'ارمل' ? 'selected' : '' }}>أرمل</option>
                                                        <option value="مطلق" {{ old('personal_data.marital_status', $jobApplication->getPersonalField('marital_status')) == 'مطلق' ? 'selected' : '' }}>مطلق</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-tint me-1" style="color: #c9a84c;"></i>
                                                        فصيلة الدم
                                                    </label>
                                                    <input type="text" name="personal_data[blood_type]" class="form-control" 
                                                           value="{{ old('personal_data.blood_type', $jobApplication->getPersonalField('blood_type')) }}" placeholder="مثال: O+">
                                                </div>
                                            </div>
                                        </div>

                                        @php
                                            $knownNats = array_merge(array_keys(config('nationalities')), ['أخرى']);
                                            $savedNat = old('personal_data.nationality', $jobApplication->getPersonalField('nationality'));
                                            $savedOther = old('personal_data.nationality_other', $jobApplication->getPersonalField('nationality_other'));
                                            $natIsOther = $savedNat && !in_array($savedNat, $knownNats, true);
                                            $natSelect = $natIsOther ? 'أخرى' : $savedNat;
                                            $natOther = $natIsOther ? $savedNat : $savedOther;
                                            $savedMeal = (string) old('personal_data.has_meal', $jobApplication->getPersonalField('has_meal'));
                                        @endphp
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-flag me-1" style="color: #c9a84c;"></i>
                                                        الجنسية <span class="required-star">*</span>
                                                    </label>
                                                    <select name="personal_data[nationality]" class="tom-select @error('personal_data.nationality') is-invalid @enderror" id="nationalitySelect" required>
                                                        <option value="">-- اختر --</option>
                                                        @foreach (config('nationalities') as $nat => $flag)
                                                            <option value="{{ $nat }}" {{ $natSelect == $nat ? 'selected' : '' }}>{{ $flag }} {{ $nat }}</option>
                                                        @endforeach
                                                        <option value="أخرى" {{ $natSelect == 'أخرى' ? 'selected' : '' }}>🌍 أخرى</option>
                                                    </select>
                                                    @error('personal_data.nationality') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                                    <input type="text" class="form-control mt-2" name="personal_data[nationality_other]" id="nationalityOtherInput"
                                                           value="{{ $natOther }}" placeholder="أدخل الجنسية" style="{{ ($natSelect == 'أخرى' || $natIsOther) ? '' : 'display: none;' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-utensils me-1" style="color: #c9a84c;"></i>
                                                        إعاشة <span class="required-star">*</span>
                                                    </label>
                                                    <select name="personal_data[has_meal]" class="tom-select @error('personal_data.has_meal') is-invalid @enderror" required>
                                                        <option value="">-- اختر --</option>
                                                        <option value="1" {{ $savedMeal === '1' ? 'selected' : '' }}>له إعاشة</option>
                                                        <option value="0" {{ $savedMeal === '0' ? 'selected' : '' }}>ليس له إعاشة</option>
                                                    </select>
                                                    @error('personal_data.has_meal') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-home me-1" style="color: #c9a84c;"></i>
                                                العنوان
                                            </label>
                                            <textarea name="personal_data[address]" class="form-control" rows="2" 
                                                      placeholder="أدخل العنوان بالتفصيل">{{ old('personal_data.address', $jobApplication->getPersonalField('address')) }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- المؤهلات العلمية -->
                                <div class="form-section card">
                                    <div class="card-header" style="background: linear-gradient(135deg, #0d6e6e, #0a4a4a); color: #fff;">
                                        <i class="fas fa-graduation-cap section-icon"></i> المؤهلات العلمية
                                        <span class="badge-required">مطلوب</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-certificate me-1" style="color: #0d6e6e;"></i>
                                                المؤهل العلمي <span class="required-star">*</span>
                                            </label>
                                            <input type="text" name="qualification_data[qualification]" class="form-control @error('qualification_data.qualification') is-invalid @enderror" 
                                                   value="{{ old('qualification_data.qualification', $jobApplication->getQualificationField('qualification')) }}" placeholder="بكالوريوس / ماجستير / دكتوراه" required>
                                            @error('qualification_data.qualification') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-book me-1" style="color: #0d6e6e;"></i>
                                                التخصص
                                            </label>
                                            <input type="text" name="qualification_data[specialization]" class="form-control" 
                                                   value="{{ old('qualification_data.specialization', $jobApplication->getQualificationField('specialization')) }}" placeholder="التخصص الدقيق">
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-university me-1" style="color: #0d6e6e;"></i>
                                                        جهة الحصول
                                                    </label>
                                                    <input type="text" name="qualification_data[obtained_from]" class="form-control" 
                                                           value="{{ old('qualification_data.obtained_from', $jobApplication->getQualificationField('obtained_from')) }}" placeholder="اسم الجامعة">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-calendar-check me-1" style="color: #0d6e6e;"></i>
                                                        تاريخ الحصول
                                                    </label>
                                                    <input type="date" name="qualification_data[obtained_date]" class="form-control" 
                                                           value="{{ old('qualification_data.obtained_date', $jobApplication->getQualificationField('obtained_date')) }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- رفع الملف -->
                                <div class="form-section card">
                                    <div class="card-header" style="background: linear-gradient(135deg, #6b2c3e, #4a1a2a); color: #fff;">
                                        <i class="fas fa-paperclip section-icon"></i> المرفقات
                                    </div>
                                    <div class="card-body">
                                        @if($jobApplication->hasAttachment())
                                            <div class="current-file">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <i class="fas fa-file-alt me-2"></i>
                                                        <strong>{{ $jobApplication->attachment_name }}</strong>
                                                        <span class="badge bg-success ms-2">{{ $jobApplication->attachment_size }}</span>
                                                    </div>
                                                    <div class="file-actions">
                                                        <a href="{{ route('job-applications.download-attachment', $jobApplication) }}" class="btn btn-sm btn-success">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                        @can('طلبات التوظيف|حذف')
                                                        <a href="{{ route('job-applications.delete-attachment', $jobApplication) }}" 
                                                           class="btn btn-sm btn-danger"
                                                           onclick="return confirm('هل أنت متأكد من حذف الملف المرفق؟')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                        @endcan
                                                    </div>
                                                </div>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i> تم الرفع: {{ $jobApplication->attachment_uploaded_at }}
                                                </small>
                                            </div>
                                        @else
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle me-2"></i>
                                                لا يوجد ملف مرفق حالياً
                                            </div>
                                        @endif

                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-file-upload me-1" style="color: #c9a84c;"></i>
                                                @if($jobApplication->hasAttachment())
                                                    استبدال الملف (اختياري)
                                                @else
                                                    رفع ملف (السيرة الذاتية أو صورة شخصية)
                                                @endif
                                            </label>
                                            
                                            <div class="file-upload-wrapper">
                                                <label for="file-upload" class="file-upload-label">
                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                    <span>
                                                        @if($jobApplication->hasAttachment())
                                                            اختر ملف للاستبدال
                                                        @else
                                                            اختر ملف للرفع
                                                        @endif
                                                    </span>
                                                    <span class="form-hint d-block mt-1">
                                                        (PDF, DOC, DOCX, JPG, PNG - الحد الأقصى 5 ميجابايت)
                                                    </span>
                                                </label>
                                                <input type="file" id="file-upload" name="attachments" 
                                                       class="@error('attachments') is-invalid @enderror"
                                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                                       onchange="displayFileName(this)">
                                                <div id="file-name" class="file-name">
                                                    <span class="remove-file" onclick="removeFile()">✕</span>
                                                    <span id="file-name-text"></span>
                                                </div>
                                                @error('attachments') 
                                                    <div class="invalid-feedback d-block">{{ $message }}</div> 
                                                @enderror
                                            </div>
                                            
                                            @if($jobApplication->hasAttachment())
                                                <div class="form-hint mt-2 text-warning">
                                                    <i class="fas fa-exclamation-triangle"></i> 
                                                    رفع ملف جديد سيحل محل الملف الحالي
                                                </div>
                                            @else
                                                <div class="form-hint mt-2">
                                                    <i class="fas fa-info-circle"></i> يمكنك رفع ملف واحد فقط
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- ملاحظات -->
                                <div class="form-section card">
                                    <div class="card-header" style="background: linear-gradient(135deg, #4a5568, #2d3748); color: #fff;">
                                        <i class="fas fa-comment section-icon"></i> ملاحظات إضافية
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-comment me-1" style="color: #c9a84c;"></i>
                                                ملاحظات
                                            </label>
                                            <textarea name="notes" class="form-control" rows="3" 
                                                      placeholder="أي ملاحظات إضافية">{{ old('notes', $jobApplication->notes) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <!-- بيانات التواصل -->
                                <div class="form-section card">
                                    <div class="card-header" style="background: linear-gradient(135deg, #4a5568, #2d3748); color: #fff;">
                                        <i class="fas fa-phone-alt section-icon"></i> بيانات التواصل
                                        <span class="badge-required">مطلوب</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-id-card me-1" style="color: #c9a84c;"></i>
                                                جواز السفر / رقم <span class="required-star">*</span>
                                                <span class="badge-readonly">غير قابل للتعديل</span>
                                            </label>
                                            <input type="text" name="national_id" class="form-control field-readonly" 
                                                   value="{{ old('national_id', $jobApplication->national_id) }}" readonly required>
                                            @error('national_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-mobile-alt me-1" style="color: #c9a84c;"></i>
                                                رقم الهاتف <span class="required-star">*</span>
                                            </label>
                                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                                   value="{{ old('phone', $jobApplication->phone) }}" placeholder="مثال: 0912345678" required>
                                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-envelope me-1" style="color: #c9a84c;"></i>
                                                البريد الإلكتروني
                                            </label>
                                            <input type="email" name="email" class="form-control" 
                                                   value="{{ old('email', $jobApplication->email) }}" placeholder="example@email.com">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-calendar-day me-1" style="color: #c9a84c;"></i>
                                                تاريخ التقديم
                                            </label>
                                            <input type="date" name="application_date" class="form-control field-readonly" 
                                                   value="{{ old('application_date', $jobApplication->application_date ? $jobApplication->application_date->format('Y-m-d') : '') }}" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- الخبرات -->
                                <div class="form-section card">
                                    <div class="card-header" style="background: linear-gradient(135deg, #b8860b, #8b6914); color: #fff;">
                                        <i class="fas fa-briefcase section-icon"></i> الخبرات
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-clock me-1" style="color: #b8860b;"></i>
                                                        سنوات الخبرة
                                                    </label>
                                                    <input type="number" name="experience_data[years_of_experience]" class="form-control" 
                                                           value="{{ old('experience_data.years_of_experience', $jobApplication->getExperienceField('years_of_experience', 0)) }}" min="0" placeholder="0">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-tag me-1" style="color: #b8860b;"></i>
                                                        مجال الخبرة
                                                    </label>
                                                    <input type="text" name="experience_data[experience_field]" class="form-control" 
                                                           value="{{ old('experience_data.experience_field', $jobApplication->getExperienceField('experience_field')) }}" placeholder="مجال الخبرة">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-building me-1" style="color: #b8860b;"></i>
                                                جهة العمل السابقة
                                            </label>
                                            <input type="text" name="experience_data[previous_workplace]" class="form-control" 
                                                   value="{{ old('experience_data.previous_workplace', $jobApplication->getExperienceField('previous_workplace')) }}" placeholder="اسم الشركة السابقة">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-question-circle me-1" style="color: #b8860b;"></i>
                                                سبب ترك العمل
                                            </label>
                                            <textarea name="experience_data[reasons_for_leaving]" class="form-control" rows="2" 
                                                      placeholder="سبب ترك العمل السابق">{{ old('experience_data.reasons_for_leaving', $jobApplication->getExperienceField('reasons_for_leaving')) }}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-list-ul me-1" style="color: #b8860b;"></i>
                                                الخبرات السابقة (تفاصيل)
                                            </label>
                                            <textarea name="experience_data[previous_experiences]" class="form-control" rows="3" 
                                                      placeholder="اذكر الخبرات السابقة بالتفصيل">{{ old('experience_data.previous_experiences', $jobApplication->getExperienceField('previous_experiences')) }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- بيانات التوظيف (تم استخدام Tom Select هنا) -->
                                <div class="form-section card">
                                    <div class="card-header" style="background: linear-gradient(135deg, #1a2a3a, #0d1a2a); color: #fff;">
                                        <i class="fas fa-briefcase section-icon" style="color: #c9a84c;"></i> بيانات التوظيف
                                        <span class="badge-required">مطلوب</span>
                                    </div>
                                    <div class="card-body">
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">
                                                    <i class="fas fa-sitemap me-1" style="color: #c9a84c;"></i>
                                                    القسم <span class="required-star">*</span>
                                                </label>
                                                <select name="employment_data[department_id]" class="tom-select @error('employment_data.department_id') is-invalid @enderror" required>
                                                    <option value="">-- اختر القسم --</option>
                                                    @foreach($departments as $dept)
                                                        <option value="{{ $dept->id }}" 
                                                            {{ old('employment_data.department_id', $jobApplication->department_id) == $dept->id ? 'selected' : '' }}>
                                                            {{ $dept->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('employment_data.department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">
                                                    <i class="fas fa-user-tie me-1" style="color: #c9a84c;"></i>
                                                    المسمى الوظيفي <span class="required-star">*</span>
                                                </label>
                                                <select name="employment_data[job_title]" class="tom-select @error('employment_data.job_title') is-invalid @enderror" required>
                                                    <option value="">-- اختر المسمى الوظيفي --</option>
                                                    @foreach($jobTitles as $title)
                                                        <option value="{{ $title->name }}" 
                                                            {{ old('employment_data.job_title', $jobApplication->getEmploymentField('job_title')) == $title->name ? 'selected' : '' }}>
                                                            {{ $title->name }}
                                                            @if($title->description)
                                                                ({{ $title->description }})
                                                            @endif
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('employment_data.job_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">
                                                    <i class="fas fa-project-diagram me-1" style="color: #c9a84c;"></i>
                                                    المشروع <span class="required-star">*</span>
                                                </label>
                                                <select name="employment_data[project_id]" class="tom-select @error('employment_data.project_id') is-invalid @enderror" required>
                                                    <option value="">-- اختر المشروع --</option>
                                                    @foreach($projects as $project)
                                                        <option value="{{ $project->id }}" 
                                                            {{ old('employment_data.project_id', $jobApplication->project_id) == $project->id ? 'selected' : '' }}>
                                                            {{ $project->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('employment_data.project_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">
                                                    <i class="fas fa-coins me-1" style="color: #c9a84c;"></i>
                                                    العملة <span class="required-star">*</span>
                                                </label>
                                                <select name="employment_data[currency]" class="tom-select @error('employment_data.currency') is-invalid @enderror" required>
                                                    <option value="">-- اختر العملة --</option>
                                                    <option value="LYD" {{ old('employment_data.currency', $jobApplication->getEmploymentField('currency')) == 'LYD' ? 'selected' : '' }}>دينار ليبي (LYD)</option>
                                                    <option value="USD" {{ old('employment_data.currency', $jobApplication->getEmploymentField('currency')) == 'USD' ? 'selected' : '' }}>دولار (USD)</option>
                                                </select>
                                                @error('employment_data.currency') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">
                                                    <i class="fas fa-money-bill-wave me-1" style="color: #c9a84c;"></i>
                                                    الراتب المتوقع <span class="required-star">*</span>
                                                </label>
                                                <input type="number" name="employment_data[salary]" class="form-control @error('employment_data.salary') is-invalid @enderror" 
                                                       value="{{ old('employment_data.salary', $jobApplication->getEmploymentField('salary', 0)) }}" min="0" placeholder="0" required>
                                                @error('employment_data.salary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">
                                                    <i class="fas fa-clock me-1" style="color: #c9a84c;"></i>
                                                    الوردية
                                                </label>
                                                <select name="shift_id" class="tom-select" {{ $jobApplication->status == 'تم التعيين' ? 'disabled' : '' }}>
                                                    <option value="">-- اختر الوردية --</option>
                                                    @foreach($shifts as $shift)
                                                        <option value="{{ $shift->id }}" 
                                                            {{ old('shift_id', $jobApplication->shift_id) == $shift->id ? 'selected' : '' }}>
                                                            {{ $shift->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if($jobApplication->status == 'تم التعيين')
                                                    <div class="form-hint text-muted">
                                                        <i class="fas fa-lock me-1"></i> الوردية غير قابلة للتعديل بعد التعيين
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">
                                                    <i class="fas fa-calendar-plus me-1" style="color: #c9a84c;"></i>
                                                    تاريخ التعيين
                                                </label>
                                                <input type="date" name="hire_date" class="form-control" 
                                                       value="{{ old('hire_date', $jobApplication->hire_date ? $jobApplication->hire_date->format('Y-m-d') : '') }}">
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">
                                                    <i class="fas fa-info-circle me-1" style="color: #c9a84c;"></i>
                                                    حالة الطلب
                                                </label>
                                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                                    @foreach($statuses as $status)
                                                        <option value="{{ $status }}" {{ old('status', $jobApplication->status) == $status ? 'selected' : '' }}>
                                                            {{ $status }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4 pt-3" style="border-top: 2px dashed #e2e8f0;">
                            <button type="submit" class="btn btn-update btn-lg px-5">
                                <i class="fas fa-save me-2"></i> تحديث البيانات
                            </button>
                            <a href="{{ route('job-applications.show', $jobApplication) }}" class="btn btn-cancel btn-lg px-5 ms-2">
                                <i class="fas fa-times me-2"></i> إلغاء
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tom Select JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<script>
    // Initialize Tom Select for all dropdowns with class 'tom-select'
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.tom-select').forEach(function(select) {
            new TomSelect(select, {
                plugins: ['dropdown_input', 'clear_button'],
                placeholder: '-- اختر --',
                allowEmptyOption: true,
                maxOptions: 50,
                dropdownParent: 'body', // يضمن فتح القوائم فوق العناصر بدون تداخل
                render: {
                    no_results: function() {
                        return '<div class="no-results p-2 text-muted">لا توجد نتائج</div>';
                    }
                }
            });
        });

        const nationalitySelect = document.getElementById('nationalitySelect');
        const nationalityOtherInput = document.getElementById('nationalityOtherInput');
        function toggleNationalityInput() {
            if (!nationalitySelect || !nationalityOtherInput) return;
            if (nationalitySelect.value === 'أخرى' || nationalitySelect.value === 'other') {
                nationalityOtherInput.style.display = 'block';
                nationalityOtherInput.required = true;
            } else {
                nationalityOtherInput.style.display = 'none';
                nationalityOtherInput.required = false;
            }
        }
        if (nationalitySelect) {
            nationalitySelect.addEventListener('change', toggleNationalityInput);
            toggleNationalityInput();
        }
    });

    // ===== Functions for file upload =====
    function displayFileName(input) {
        const fileDisplay = document.getElementById('file-name');
        const fileNameText = document.getElementById('file-name-text');
        const file = input.files[0];
        
        if (file) {
            if (file.size > 5 * 1024 * 1024) {
                alert('حجم الملف يتجاوز الحد المسموح به (5 ميجابايت)');
                input.value = '';
                fileDisplay.classList.remove('show');
                return;
            }
            
            const allowedTypes = ['application/pdf', 'application/msword', 
                                  'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                  'image/jpeg', 'image/png'];
            if (!allowedTypes.includes(file.type)) {
                alert('نوع الملف غير مسموح. الأنواع المسموحة: PDF, DOC, DOCX, JPG, PNG');
                input.value = '';
                fileDisplay.classList.remove('show');
                return;
            }
            
            fileNameText.textContent = file.name + ' (' + (file.size / 1024).toFixed(2) + ' كيلوبايت)';
            fileDisplay.classList.add('show');
        } else {
            fileDisplay.classList.remove('show');
        }
    }
    
    function removeFile() {
        const fileInput = document.getElementById('file-upload');
        const fileDisplay = document.getElementById('file-name');
        
        fileInput.value = '';
        fileDisplay.classList.remove('show');
        document.getElementById('file-name-text').textContent = '';
    }
</script>
@endsection