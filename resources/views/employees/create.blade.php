@extends('layouts.app')

@section('title', 'إضافة موظف جديد')

@section('content')
    <style>
        .emp-create { max-width: 1180px; margin: 0 auto; }
        .emp-hero {
            background: linear-gradient(135deg, #0f766e 0%, #155e75 52%, #1e3a8a 100%);
            color: #fff;
            border-radius: 22px;
            padding: 22px 26px;
            margin-bottom: 18px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, .16);
        }
        .emp-hero h1 { font-size: 1.4rem; font-weight: 800; margin: 0; }
        .emp-hero p { margin: 6px 0 0; opacity: .82; }
        .emp-section {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            overflow: visible;
            margin-bottom: 16px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
        }
        .emp-section-h {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 16px;
            color: #fff;
            font-weight: 800;
        }
        .emp-section-h i {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            background: rgba(255,255,255,.16);
            border-radius: 10px;
        }
        .tone-personal { background: linear-gradient(135deg, #0f766e, #14b8a6); }
        .tone-job { background: linear-gradient(135deg, #1d4ed8, #2563eb); }
        .tone-files { background: linear-gradient(135deg, #7c3aed, #8b5cf6); }
        .tone-bank { background: linear-gradient(135deg, #b45309, #d97706); }
        .tone-notes { background: linear-gradient(135deg, #334155, #64748b); }
        .emp-section-b { padding: 18px 16px; background: #f8fafc; }
        .emp-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }
        .emp-label i { color: #0f766e; width: 16px; text-align: center; }
        .emp-label .req { color: #dc2626; }
        .emp-create input.form-control,
        .emp-create textarea.form-control {
            border: 1px solid #dbe3ee;
            border-radius: 12px;
            min-height: 44px;
            box-shadow: none;
        }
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
        .emp-actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 8px;
        }
        .emp-save {
            border: 0;
            border-radius: 999px;
            padding: 11px 22px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #059669, #0f766e);
        }
        .emp-back {
            border-radius: 999px;
            padding: 11px 22px;
            font-weight: 800;
        }
    </style>
    <div class="emp-create">
        <div class="emp-hero">
            <h1><i class="fas fa-user-plus me-2"></i>إضافة موظف جديد</h1>
            <p>أدخل البيانات المطلوبة. الحقول المعلّمة بنجمة إلزامية.</p>
        </div>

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

                <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- بيانات شخصية -->
                    <div class="row g-3" >
                        <div class="col-md-12">
                            <div class="emp-section">
                                <div class="emp-section-h tone-personal"><i class="fas fa-id-card"></i> المعلومات الشخصية</div>
                                <div class="emp-section-b">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-user"></i> الاسم <span class="req">*</span></label>
                                            <input type="text" class="form-control" name="name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-envelope"></i> البريد الإلكتروني</label>
                                            <input type="email" class="form-control" name="email">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-phone"></i> رقم الهاتف</label>
                                            <input type="text" class="form-control" name="phone">
                                        </div>
                                        <!--<div class="col-md-6">-->
                                        <!--    <label class="form-label">الرقم الوظيفي</label>-->
                                        <!--    <input type="text" class="form-control" name="job_number">-->
                                        <!--</div>-->
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-cake-candles"></i> تاريخ الميلاد</label>
                                            <input type="date" class="form-control" name="birth_date">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-venus-mars"></i> الجنس</label>
                                            <select name="gender" class="form-control select2">
                                                <option value="">اختر الجنس</option>
                                                <option value="male">ذكر</option>
                                                <option value="female">أنثى</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-flag"></i> الجنسية</label>
                                            <select name="nationality" class="form-control select2" id="nationalitySelect" required>
                                                <option value="">اختر الجنسية</option>
                                                @foreach (config('nationalities') as $nat => $flag)
                                                    <option value="{{ $nat }}">{{ $flag }} {{ $nat }}</option>
                                                @endforeach
                                                <option value="أخرى">🌍 أخرى</option>
                                            </select>

                                            <input type="text" class="form-control mt-2" name="nationality_other" id="nationalityOtherInput" 
                                                   placeholder="أدخل الجنسية" style="display: none;">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-passport"></i> الرقم الوطني/ جواز السفر</label>
                                            <input type="text" class="form-control" name="id_number">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-user-tag"></i> نوع الموظف</label>
                                            <select name="employee_type" class="form-control select2" required>
                                                <option value="normal">عادي</option>
                                                <option value="vip">مهم</option>
                                                <option value="excluded">مُستثنى</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-ring"></i> الحالة الاجتماعية</label>
                                            <select name="marital_status" class="form-control select2">
                                                <option value="">اختر الحالة</option>
                                                <option value="single">أعزب</option>
                                                <option value="married">متزوج</option>
                                                <option value="divorced">مطلق</option>
                                                <option value="widowed">أرمل</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-toggle-on"></i> الحالة</label>
                                            <select name="is_active" class="form-control select2">
                                                <option value="1">نشط</option>
                                                <option value="0">غير نشط</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-briefcase"></i> عمالة منتظمة <span class="req">*</span></label>
                                            <select name="work_status" class="form-control select2" id="workStatusSelect" required>
                                                <option value="regular" selected>نعم</option>
                                                <option value="casual">لا</option>
                                            </select>
                                            <small id="workStatusHint" class="custom-small" style="display: none;">
                                                سيتم احتساب يوميات العمل فقط بدون احتساب الإجازات الأسبوعية أو الرسمية أو أي
                                                شيء من هذا القبيل 🕒
                                            </small>
                                        </div>
                                        
                                        <div class="col-12">
                                            <label class="emp-label"><i class="fas fa-house"></i> سكن الشركة <span class="req">*</span></label>
                                            <select name="address" class="form-control select2" id="addressSelect" required>
                                                <option value="">اختر سكن الشركة</option>
                                                @foreach ($housings as $housing)
                                                    <option value="{{ $housing->name }}">
                                                        {{ $housing->name }}
                                                        @if($housing->project)
                                                            — {{ $housing->project->name }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                                <option value="other">أخرى — إدخال يدوي</option>
                                            </select>
                                            <small class="text-muted">القائمة من سكن الشركة المسجّل. لو السكن جديد اختر أخرى واكتبه يدوياً.</small>
                                            <div id="addressOtherWrap" class="d-none mt-2">
                                                <input type="text" name="address_other" id="addressOtherInput" class="form-control"
                                                       placeholder="أدخل عنوان السكن الجديد">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- بيانات وظيفية -->
                        <div class="col-md-12">
                            <div class="emp-section">
                                <div class="emp-section-h tone-job"><i class="fas fa-briefcase"></i> المعلومات الوظيفية</div>
                                <div class="emp-section-b">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-sitemap"></i> القسم <span class="req">*</span></label>
                                            <select name="department_id" class="form-control select2" required>
                                                <option value="">اختر القسم</option>
                                                @foreach ($departments as $dept)
                                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-clock"></i> الشيفت <span class="req">*</span></label>
                                            <select name="shift_id" class="form-control select2" required>
                                                <option value="">بدون شيفت</option>
                                                @foreach ($shifts as $shift)
                                                    <option value="{{ $shift->id }}">{{ $shift->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-building"></i> المشروع <span class="req">*</span></label>
                                            <select name="project_id" class="form-control select2" required>
                                                <option value="" disabled selected>بدون مشروع</option>
                                                @foreach ($projects as $project)
                                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
    <label class="emp-label"><i class="fas fa-id-badge"></i> المسمى الوظيفي <span class="req">*</span></label>
    <select name="job_title" class="form-control select2" id="jobTitleSelect" required>
        <option value="">اختر المسمى الوظيفي</option>
        @foreach ($jobTitles as $jobTitle)
            <option value="{{ $jobTitle->name }}">{{ $jobTitle->name }}</option>
        @endforeach
    </select>
</div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-sack-dollar"></i> الراتب الأساسي <span class="req">*</span></label>
                                            <div class="input-group emp-salary">
                                                <input type="number" step="0.01" class="form-control"
                                                    name="base_salary" required>
                                                <select name="currency" class="form-control select2" style="max-width: 100px;">
                                                    <option value="LYD">LYD</option>
                                                    <option value="USD">USD</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-shield-halved"></i> مؤمن عليه <span class="req">*</span></label>
                                            <select name="insured" class="form-control select2" id="insuredSelect" required>
                                                <option value="yes">نعم</option>
                                                <option value="no" selected>لا</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6" id="insuranceTypeDiv" style="display: none;">
                                            <label class="emp-label"><i class="fas fa-list"></i> نوع التأمين</label>
                                            <select name="insurance_type" class="form-control select2" id="insuranceTypeSelect">
                                                <option value="percentage">نسبة مئوية</option>
                                                <option value="fixed">قيمة ثابتة</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6" id="insurancePercentageDiv" style="display: none;">
                                            <label class="emp-label"><i class="fas fa-percent"></i> نسبة التأمين (%)</label>
                                            <input type="number" step="0.001" class="form-control"
                                                name="insurance_value" id="insurancePercentageInput" value="5.125">
                                            <small class="insurance-hint">📊 أدخل نسبة مئوية</small>
                                        </div>
                                        <div class="col-md-6" id="insuranceFixedDiv" style="display: none;">
                                            <label class="emp-label"><i class="fas fa-coins"></i> قيمة التأمين الثابتة</label>
                                            <input type="number" step="0.01" class="form-control"
                                                name="insurance_value" id="insuranceFixedInput">
                                            <small class="insurance-hint">💵 أدخل رقم ثابت</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-calendar-check"></i> تاريخ التعيين <span class="req">*</span></label>
                                            <input type="date" class="form-control" name="hire_date" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-graduation-cap"></i> الشهادة العلمية</label>
                                            <input type="text" class="form-control" name="certificate"
                                                placeholder="مثال: بكالوريوس هندسة">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-umbrella-beach"></i> عدد الإجازات السنوية <span class="req">*</span></label>
                                            <input type="number" class="form-control" name="annual_leaves"
                                                min="0" placeholder="مثال: 15" value="0" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- صورة ومستندات -->
                        <div class="col-md-12">
                            <div class="emp-section">
                                <div class="emp-section-h tone-files"><i class="fas fa-folder-open"></i> الصورة والمستندات</div>
                                <div class="emp-section-b">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-camera"></i> الصورة الشخصية</label>
                                            <input type="file" class="form-control" name="photo" accept="image/*">
                                            <small class="text-muted">يجب أن تكون الصورة بصيغة JPG, PNG بحد أقصى
                                                2MB</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-file-arrow-up"></i> رفع مستندات</label>
                                            <input type="file" class="form-control" name="documents[]" multiple
                                                accept=".pdf,.doc,.docx,.jpg,.png">
                                            <small class="text-muted">يمكن رفع أكثر من ملف بحد أقصى 5MB لكل ملف</small>
                                            <div class="mt-3">
                                                <label class="emp-label"><i class="fas fa-file-lines"></i> نوع المستند</label>
                                                <input type="text" class="form-control" name="type"
                                                    placeholder="مثال: هوية، شهادة">
                                                <label class="emp-label mt-2"><i class="fas fa-align-left"></i> وصف المستند</label>
                                                <textarea class="form-control" name="document_description" placeholder="وصف اختياري"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- المعلومات البنكية -->
                        <div class="col-md-12">
                            <div class="emp-section">
                                <div class="emp-section-h tone-bank"><i class="fas fa-university"></i> المعلومات البنكية</div>
                                <div class="emp-section-b">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-building-columns"></i> اسم البنك</label>
                                            <input type="text" class="form-control" name="bank_name" placeholder="مثال: مصرف الجمهورية">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="emp-label"><i class="fas fa-hashtag"></i> رقم الحساب</label>
                                            <input type="text" class="form-control" name="bank_account_number" placeholder="رقم الحساب البنكي">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ملاحظات -->
                        <div class="col-md-12">
                            <div class="emp-section">
                                <div class="emp-section-h tone-notes"><i class="fas fa-note-sticky"></i> ملاحظات إضافية</div>
                                <div class="emp-section-b">
                                    <textarea class="form-control" name="notes" rows="4" placeholder="أي ملاحظات إضافية عن الموظف..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- الأزرار -->
                        <div class="col-md-12 emp-actions">
                            <button type="submit" class="emp-save">
                                <i class="fas fa-save me-2"></i> حفظ بيانات الموظف
                            </button>
                            <a href="{{ route('employees.index') }}" class="btn btn-secondary emp-back">
                                <i class="fas fa-arrow-left me-2"></i> رجوع
                            </a>
                        </div>
                    </div>
                </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const workStatusSelect = document.getElementById('workStatusSelect');
            const workStatusHint = document.getElementById('workStatusHint');
            const insuredSelect = document.getElementById('insuredSelect');
            const insuranceTypeDiv = document.getElementById('insuranceTypeDiv');
            const insuranceTypeSelect = document.getElementById('insuranceTypeSelect');
            const insurancePercentageDiv = document.getElementById('insurancePercentageDiv');
            const insuranceFixedDiv = document.getElementById('insuranceFixedDiv');
            const insurancePercentageInput = document.getElementById('insurancePercentageInput');
            const insuranceFixedInput = document.getElementById('insuranceFixedInput');

            function toggleWorkStatusHint() {
                workStatusHint.style.display = workStatusSelect.value === 'casual' ? 'block' : 'none';
            }

            function toggleInsuranceFields() {
                if (insuredSelect.value === 'yes') {
                    insuranceTypeDiv.style.display = 'block';
                    toggleInsuranceTypeFields();
                } else {
                    insuranceTypeDiv.style.display = 'none';
                    insurancePercentageDiv.style.display = 'none';
                    insuranceFixedDiv.style.display = 'none';
                    insurancePercentageInput.disabled = true;
                    insuranceFixedInput.disabled = true;
                    insurancePercentageInput.value = '';
                    insuranceFixedInput.value = '';
                }
            }

            function toggleInsuranceTypeFields() {
                if (insuranceTypeSelect.value === 'percentage') {
                    insurancePercentageDiv.style.display = 'block';
                    insuranceFixedDiv.style.display = 'none';
                    insurancePercentageInput.disabled = false;
                    insuranceFixedInput.disabled = true;
                    insurancePercentageInput.value = insurancePercentageInput.value || '5.125';
                    insuranceFixedInput.value = '';
                } else {
                    insurancePercentageDiv.style.display = 'none';
                    insuranceFixedDiv.style.display = 'block';
                    insurancePercentageInput.disabled = true;
                    insuranceFixedInput.disabled = false;
                    insurancePercentageInput.value = '';
                }
            }

            window.toggleWorkStatusHint = toggleWorkStatusHint;
            window.toggleInsuranceFields = toggleInsuranceFields;
            window.toggleInsuranceTypeFields = toggleInsuranceTypeFields;
            workStatusSelect.addEventListener('change', toggleWorkStatusHint);
            insuredSelect.addEventListener('change', toggleInsuranceFields);
            insuranceTypeSelect.addEventListener('change', toggleInsuranceTypeFields);
            toggleWorkStatusHint();
            toggleInsuranceFields();
        });
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const nationalitySelect = document.getElementById('nationalitySelect');
    const nationalityOtherInput = document.getElementById('nationalityOtherInput');

    function toggleNationalityInput() {
        if (nationalitySelect.value === 'أخرى' || nationalitySelect.value === 'other') {
            nationalityOtherInput.style.display = 'block';
            nationalityOtherInput.required = true;
        } else {
            nationalityOtherInput.style.display = 'none';
            nationalityOtherInput.required = false;
            nationalityOtherInput.value = '';
        }
    }

    nationalitySelect.addEventListener('change', toggleNationalityInput);
    toggleNationalityInput(); // التهيئة الأولية
});
</script>
<script>
    window.toggleEmployeeAddressOther = function () {
        var addressSelect = document.getElementById('addressSelect');
        var addressOtherInput = document.getElementById('addressOtherInput');
        var wrap = document.getElementById('addressOtherWrap');
        if (!addressSelect || !addressOtherInput || !wrap) return;
        if (addressSelect.value === 'other') {
            wrap.classList.remove('d-none');
            addressOtherInput.required = true;
        } else {
            wrap.classList.add('d-none');
            addressOtherInput.required = false;
            addressOtherInput.value = '';
        }
    };
    document.addEventListener('DOMContentLoaded', function() {
        var addressSelect = document.getElementById('addressSelect');
        if (addressSelect) {
            addressSelect.addEventListener('change', window.toggleEmployeeAddressOther);
            window.toggleEmployeeAddressOther();
        }
    });
</script>
<script>
window.addEventListener('load', function () {
    if (!window.jQuery) return;
    jQuery('#nationalitySelect').on('change', function () {
        var input = document.getElementById('nationalityOtherInput');
        if (!input) return;
        if (this.value === 'أخرى' || this.value === 'other') {
            input.style.display = 'block';
            input.required = true;
        } else {
            input.style.display = 'none';
            input.required = false;
            input.value = '';
        }
    });
    jQuery('#addressSelect').on('change', function () {
        if (typeof window.toggleEmployeeAddressOther === 'function') window.toggleEmployeeAddressOther();
    });
    jQuery('#workStatusSelect').on('change', function () {
        if (typeof window.toggleWorkStatusHint === 'function') window.toggleWorkStatusHint();
    });
    jQuery('#insuredSelect').on('change', function () {
        if (typeof window.toggleInsuranceFields === 'function') window.toggleInsuranceFields();
    });
    jQuery('#insuranceTypeSelect').on('change', function () {
        if (typeof window.toggleInsuranceTypeFields === 'function') window.toggleInsuranceTypeFields();
    });
});
</script>
@endsection
