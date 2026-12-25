@extends('layouts.app')

@section('title', 'نظام الإفادات الرسمية - شركة القمم العالية القابضة')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Readex+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">



@include('hr-letter.HR_style')

<!-- ============================================================
     MODAL: إدراج جدول
     ============================================================ -->
<div class="table-modal-overlay" id="tableModal">
    <div class="table-modal">
        <div class="table-modal-header">
            <h5 id="tableModalTitle"><i class="fas fa-table"></i> إدراج جدول جديد</h5>
            <button type="button" class="table-modal-close" onclick="closeTableModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="table-modal-body">
            <div class="table-modal-config">
                <div class="form-group"><label><i class="fas fa-columns" style="color:#C9A84C"></i> عدد الأعمدة</label><input type="number" id="tableCols" value="3" min="2" max="30" onchange="generateTablePreview()"></div>
                <div class="form-group"><label><i class="fas fa-list" style="color:#C9A84C"></i> عدد الصفوف</label><input type="number" id="tableRows" value="3" min="1" max="200" onchange="generateTablePreview()"></div>
                <div class="form-group checkbox-group"><input type="checkbox" id="tableHeader" checked onchange="generateTablePreview()"><label for="tableHeader">الصف الأول كعنوان</label></div>
            </div>
            <label style="font-weight:700;font-size:13px;color:#0A1628;display:block;margin-bottom:8px"><i class="fas fa-eye" style="color:#C9A84C"></i> اكتب محتوى الجدول مباشرة في الخلايا:</label>
            <div class="table-preview-container" id="tablePreviewContainer"></div>
        </div>
        <div class="table-modal-footer">
            <button type="button" class="btn-modal btn-modal-cancel" onclick="closeTableModal()"><i class="fas fa-times"></i> إلغاء</button>
            <button type="button" class="btn-modal btn-modal-insert" onclick="insertTableToLetter()"><i class="fas fa-check"></i> إدراج الجدول</button>
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL: المسودات المحفوظة
     ============================================================ -->
<div class="drafts-modal-overlay" id="draftsModal">
    <div class="drafts-modal">
        <div class="drafts-modal-header">
            <h5><i class="fas fa-folder-open"></i> المسودات المحفوظة</h5>
            <button type="button" class="drafts-modal-close" onclick="closeDraftsList()"><i class="fas fa-times"></i></button>
        </div>
        <div class="drafts-modal-body" id="draftsListContainer"></div>
    </div>
</div>

<div class="container-fluid py-4">
    <!-- شريط المسودات -->
    <div class="row no-print">
        <div class="col-12">
            <div class="drafts-bar">
                <div class="drafts-info">
                    <span class="status-dot"></span>
                    <i class="fas fa-save"></i>
                    <span id="autosaveStatus">الحفظ التلقائي مُفعّل</span>
                    <small id="lastSavedAt"></small>
                </div>
                <div class="drafts-actions">
                    <button type="button" class="btn-primary" onclick="saveDraftManually()"><i class="fas fa-bookmark"></i> حفظ كمسودة</button>
                    <button type="button" onclick="openDraftsList()"><i class="fas fa-folder-open"></i> المسودات (<span id="draftsCount">0</span>)</button>
                    <button type="button" class="btn-danger" onclick="clearCurrentForm()"><i class="fas fa-eraser"></i> نموذج جديد</button>
                </div>
            </div>
        </div>
    </div>

    <!-- FORM -->
    <div class="row mb-4 no-print">
        <div class="col-12">
            <div class="card card-shadow">
                <div class="card-header-custom text-white">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-file-signature me-2" style="color:#C9A84C"></i> إنشاء إفادة رسمية</h5>
                </div>
                <div class="card-body-custom">
                    <form id="letterForm" class="row g-3" action="{{ route('hr-letter.generate') }}" method="POST">
                        @csrf
                        <div class="col-12 form-kicker"><i class="fas fa-pen-nib"></i> بيانات الإفادة</div>
                        <div class="col-md-6" id="mainEmployeeField">
                            <label class="form-label"><i class="fas fa-user"></i> الموظف الرئيسي <span class="required">*</span></label>
                            <select name="employee_id" id="employee_id" class="form-select no-select2" data-no-select2 required>
                                <option value="">-- اختر الموظف --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" data-name="{{ $emp->name }}" data-job="{{ $emp->job_title }}" data-department="{{ $emp->department->name ?? '' }}" data-salary="{{ $emp->base_salary }}" data-currency="{{ $emp->currency ?? 'LYD' }}" data-hire="{{ $emp->hire_date ? \Carbon\Carbon::parse($emp->hire_date)->format('d/m/Y') : '' }}" data-gender="{{ $emp->gender ?? 'male' }}" data-nationality="{{ $emp->nationality ?? '' }}" data-id-number="{{ $emp->id_number ?? '' }}" data-job-number="{{ $emp->job_number ?? 'EMP-' . str_pad($emp->id, 4, '0', STR_PAD_LEFT) }}" data-bank-name="{{ $emp->bank_name ?? '' }}" data-bank-account="{{ $emp->bank_account_number ?? '' }}">{{ $emp->name }} - {{ $emp->job_title }} (رقم وظيفي: {{ $emp->job_number ?? 'EMP-' . str_pad($emp->id, 4, '0', STR_PAD_LEFT) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="fas fa-tag"></i> نوع الإفادة <span class="required">*</span></label>
                            <div class="letter-type-box">
                                <button type="button" class="letter-type-trigger" id="letterTypeTrigger" aria-expanded="false">
                                    <span id="letterTypeLabel" class="placeholder">اختر نوع الإفادة</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="letter-type-menu" id="letterTypeMenu">
                                    <input type="search" id="letterTypeSearch" class="letter-type-search" placeholder="ابحث عن نوع الإفادة..." autocomplete="off">
                                    <button type="button" class="lt-item lt-item-placeholder" data-value="">اختر نوع الإفادة</button>
                                    <div class="lt-title">شهادات الموظف</div>
                                    <button type="button" class="lt-item" data-value="work_certificate">إفادة عمل</button>
                                    <button type="button" class="lt-item" data-value="service_termination">إفادة إنهاء خدمة</button>
                                    <button type="button" class="lt-item" data-value="bank_certificate">إفادة مصرفية</button>
                                    <button type="button" class="lt-item" data-value="leave_certificate">إفادة إجازة عمل</button>
                                    <button type="button" class="lt-item" data-value="experience_certificate">شهادة خبرة</button>
                                    <button type="button" class="lt-item" data-value="travel_permit">تصريح سفر</button>
                                    <div class="lt-title">الأمن والانتقال</div>
                                    <button type="button" class="lt-item" data-value="external_security">إفادة للأمن الخارجي</button>
                                    <button type="button" class="lt-item" data-value="security_patrol_employees">إفادة للدوريات الأمنية — موظفين</button>
                                    <button type="button" class="lt-item" data-value="security_patrol_equipment">إفادة للدوريات الأمنية — معدات</button>
                                    <div class="lt-title">المركبات</div>
                                    <button type="button" class="lt-item" data-value="oil_change_request">طلب تغيير زيت مركبة</button>
                                    <button type="button" class="lt-item" data-value="vehicle_inspection_request">طلب الكشف على مركبة</button>
                                    <div class="lt-title">الإدارة المالية</div>
                                    <button type="button" class="lt-item" data-value="financial_statement">إفادة مالية</button>
                                    <div class="lt-title">نص مخصص</div>
                                    <button type="button" class="lt-item" data-value="free_letter">إفادة حرة</button>
                                </div>
                                <select name="letter_type" id="letter_type" class="letter-type-native no-select2" data-no-select2 required>
                                    <option value="" selected>اختر نوع الإفادة</option>
                                    <optgroup label="شهادات الموظف">
                                        <option value="work_certificate">إفادة عمل</option>
                                        <option value="service_termination">إفادة إنهاء خدمة</option>
                                        <option value="bank_certificate">إفادة مصرفية</option>
                                        <option value="leave_certificate">إفادة إجازة عمل</option>
                                        <option value="experience_certificate">شهادة خبرة</option>
                                        <option value="travel_permit">تصريح سفر</option>
                                    </optgroup>
                                    <optgroup label="الأمن والانتقال">
                                        <option value="external_security">إفادة للأمن الخارجي</option>
                                        <option value="security_patrol_employees">إفادة للدوريات الأمنية — موظفين</option>
                                        <option value="security_patrol_equipment">إفادة للدوريات الأمنية — معدات</option>
                                    </optgroup>
                                    <optgroup label="المركبات">
                                        <option value="oil_change_request">طلب تغيير زيت مركبة</option>
                                        <option value="vehicle_inspection_request">طلب الكشف على مركبة</option>
                                    </optgroup>
                                    <optgroup label="الإدارة المالية">
                                        <option value="financial_statement">إفادة مالية</option>
                                    </optgroup>
                                    <optgroup label="نص مخصص">
                                        <option value="free_letter">إفادة حرة</option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-4" id="recipientWrap" style="margin-top:24px;">
                            <label class="form-label"><i class="fas fa-building"></i> الجهة الموجه إليها <span class="required">*</span></label>
                            <input type="text" name="recipient" id="recipient" class="form-control" placeholder="مثال: السيد مدير مصرف الجمهورية – فرع بنغازي المحترم">
                        </div>
                        <div class="col-md-4" id="referenceField" style="margin-top:24px;">
                            <label class="form-label"><i class="fas fa-hashtag"></i> الرقم الإشاري</label>
                            <input type="text" name="reference_number" id="reference_number" class="form-control" placeholder="مثال: HR-2026-001">
                        </div>
                        <div class="col-md-4" id="letterDateField" style="margin-top:24px;">
                            <label class="form-label"><i class="fas fa-calendar-alt"></i> تاريخ الإفادة <span class="required">*</span></label>
                            <input type="date" name="letter_date" id="letter_date" class="form-control" required>
                            <small style="color:#8a8376;font-size:11px;font-weight:600">لا يمكن اختيار تاريخ مستقبلي</small>
                        </div>

                        <div id="dynamicFields" class="col-12">
                            <!-- ===== الإفادة المالية ===== -->
                            <div class="row g-3 dynamic-fields" id="financialField">
                                <div class="col-md-12">
    <label class="form-label"><i class="fas fa-project-diagram"></i> المشاريع (اختيار أو كتابة)</label>
    <select name="financial_project_ids[]" id="financial_project_ids" class="form-select" multiple>
        @foreach($projects as $proj)
            <option value="{{ $proj->id }}">{{ $proj->name }} {{ $proj->code ? '(' . $proj->code . ')' : '' }}</option>
        @endforeach
    </select>
    <small style="color:#8a8376;font-size:11px;font-weight:600">يمكنك اختيار أكثر من مشروع من القائمة</small>
    <div class="mt-2">
        <label class="form-label" style="font-size:12px"><i class="fas fa-pen"></i> أو اكتب اسم المشروع يدوياً</label>
        <input type="text" name="financial_project_manual" id="financial_project_manual" class="form-control" placeholder="مثال: مشروع الطرق السريعة - بنغازي" style="height:40px;font-size:13px">
        <small style="color:#8a8376;font-size:11px;font-weight:600">يمكنك كتابة اسم المشروع هنا إن لم يكن موجوداً في القائمة</small>
    </div>

    <!-- ✅ اختيار العملة واتجاه الطباعة -->
    <div class="mt-3 row g-2">
        <div class="col-md-6">
            <label class="form-label" style="font-size:12px"><i class="fas fa-coins"></i> العملة</label>
            <select name="financial_currency" id="financial_currency" class="form-select" style="height:40px;font-size:13px">
                <option value="LYD" selected>دينار ليبي (د.ل)</option>
                <option value="USD">دولار أمريكي ($)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" style="font-size:12px"><i class="fas fa-file-alt"></i> اتجاه الطباعة</label>
            <select name="financial_orientation" id="financial_orientation" class="form-select" style="height:40px;font-size:13px">
                <option value="landscape" selected>عرضي (Landscape) — مناسب للأعمدة الكثيرة</option>
                <option value="portrait">طولي (Portrait) — مناسب للأعمدة القليلة</option>
            </select>
        </div>
    </div>
</div>
                                <div class="col-12">
                                    <label class="form-label"><i class="fas fa-list"></i> بنود الصرف <span class="required">*</span></label>
                                    <div id="financialRowsList"></div>
                                    <div class="mt-2 d-flex gap-2 align-items-center flex-wrap">
                                        <button type="button" class="btn-add-financial-row" onclick="addFinancialRow()"><i class="fas fa-plus"></i> إضافة صف</button>
                                        <div class="financial-total-badge">
                                            <i class="fas fa-calculator"></i>
                                            الإجمالي: <span id="financialTotalDisplay">0 د.ل</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 dynamic-fields" id="freeLetterField">
                                <div class="col-12">
                                    <div class="row g-3" id="freeMetaRow">
                                        <div class="col-md-4" id="freeTitleCol"><label class="form-label"><i class="fas fa-heading"></i> عنوان الإفادة</label><input type="text" name="free_letter_title" id="free_letter_title" class="form-control" placeholder="اكتب العنوان ليظهر في الصفحة"></div>
                                        <div class="col-md-4" id="freeSubjectCol"><label class="form-label"><i class="fas fa-bookmark"></i> الموضوع</label><input type="text" name="subject" id="subject_free" class="form-control" placeholder="مثال: بخصوص..."></div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label"><i class="fas fa-align-right"></i> البيان / النص الكامل <span class="required">*</span></label>
                                    <div class="free-format-bar">
                                        <button type="button" class="fmt-btn" data-mode="bold" onmousedown="event.preventDefault()" onclick="toggleFreeMode('bold')"><i class="fas fa-bold"></i> عريض</button>
                                        <button type="button" class="fmt-btn" data-mode="gold" onmousedown="event.preventDefault()" onclick="toggleFreeMode('gold')">ذهبي</button>
                                        <button type="button" class="fmt-btn" data-mode="navy" onmousedown="event.preventDefault()" onclick="toggleFreeMode('navy')">أزرق</button>
                                        <button type="button" class="fmt-btn" data-mode="center" onmousedown="event.preventDefault()" onclick="toggleFreeMode('center')"><i class="fas fa-align-center"></i> توسيط</button>
                                        <span class="fmt-hint">اضغط الزر ثم اكتب. التوسيط يبدأ سطراً جديداً في المنتصف</span>
                                    </div>
                                    <div class="free-editor-wrap" id="freeEditorWrap">
                                        <span class="free-editor-tables-badge" id="freeEditorTablesBadge">
                                            <i class="fas fa-table"></i>
                                            <span>يحتوي على جدول</span>
                                            <span class="badge-count" id="freeEditorTablesCount">0</span>
                                        </span>
                                        <div id="freeLetterEditor" class="form-control free-letter-textarea free-letter-editor is-empty" contenteditable="true" data-placeholder="اكتب نص الإفادة هنا... ثم اضغط 'إدراج جدول' لإضافة جدول في أي موضع"></div>
                                    </div>
                                    <textarea name="free_letter_body" id="free_letter_body" hidden></textarea>
                                    <div class="mt-2"><button type="button" class="btn-insert-table" onmousedown="event.preventDefault()" onclick="openTableModal()"><i class="fas fa-table"></i> إدراج جدول</button></div>
                                    <div id="freeLetterTables" class="free-letter-attachments"></div>
                                </div>
                            </div>

                            <div class="row g-3 dynamic-fields" id="subjectField"><div class="col-md-6"><label class="form-label"><i class="fas fa-heading"></i> الموضوع</label><input type="text" name="subject" id="subject" class="form-control" value="رسالة إجازة عمل"></div></div>
                            <div class="row g-3 dynamic-fields" id="leaveStartField"><div class="col-md-4"><label class="form-label"><i class="fas fa-calendar-plus"></i> بداية الإجازة <span class="required">*</span></label><input type="date" name="leave_start_date" id="leave_start_date" class="form-control"></div></div>
                            <div class="row g-3 dynamic-fields" id="leaveEndField"><div class="col-md-4"><label class="form-label"><i class="fas fa-calendar-minus"></i> تاريخ النهاية <span class="required">*</span></label><input type="date" name="end_date" id="end_date" class="form-control"></div></div>

                            <div class="row g-3 dynamic-fields" id="terminationReasonField">
                                <div class="col-md-4"><label class="form-label"><i class="fas fa-exclamation-circle"></i> سبب الإنهاء <span class="required">*</span></label><select name="termination_reason" id="termination_reason" class="form-select"><option value="">-- اختر السبب --</option><option value="انتهاء عقد">انتهاء عقد</option><option value="استقالة">استقالة</option><option value="فصل">فصل</option><option value="أسباب أخرى">أسباب أخرى</option></select></div>
                                <div class="col-md-4" id="otherReasonField" style="display:none"><label class="form-label"><i class="fas fa-pen"></i> السبب الآخر <span class="required">*</span></label><input type="text" name="other_reason" id="other_reason" class="form-control" placeholder="اذكر السبب..."></div>
                            </div>

                            <div class="row g-3 dynamic-fields" id="projectField"><div class="col-md-6"><label class="form-label"><i class="fas fa-project-diagram"></i> المشروع</label><select name="project_id" id="project_id" class="form-select"><option value="">-- اختر المشروع --</option>@foreach($projects as $proj)<option value="{{ $proj->id }}">{{ $proj->name }} {{ $proj->code ? '(' . $proj->code . ')' : '' }}</option>@endforeach</select></div></div>

                            <div class="row g-3 dynamic-fields" id="workPeriodField">
                                <div class="col-md-4"><label class="form-label"><i class="fas fa-calendar-alt"></i> من تاريخ <span class="required">*</span></label><input type="date" name="work_from" id="work_from" class="form-control"></div>
                                <div class="col-md-4"><label class="form-label"><i class="fas fa-calendar-alt"></i> إلى تاريخ <span class="required">*</span></label><input type="date" name="work_to" id="work_to" class="form-control"></div>
                            </div>

                            <div class="row g-3 dynamic-fields" id="travelDateField"><div class="col-md-4"><label class="form-label"><i class="fas fa-plane"></i> تاريخ السفر <span class="required">*</span></label><input type="date" name="travel_date" id="travel_date" class="form-control"></div></div>
                            <div class="row g-3 dynamic-fields" id="destinationField"><div class="col-md-6"><label class="form-label"><i class="fas fa-map-marker-alt"></i> الوجهة <span class="required">*</span></label><input type="text" name="destination" id="destination" class="form-control" placeholder="مثال: مدينة تونس – الجمهورية التونسية"></div></div>

                            <div class="row g-3 dynamic-fields" id="externalSecurityField">
                                <div class="col-12">
                                    <label class="form-label"><i class="fas fa-users"></i> الموظفين (للأمن الخارجي) <span class="required">*</span></label>
                                    <div id="employeeList"></div>
                                    <div class="mt-2">
                                        <button type="button" class="btn-add-employee" onclick="addEmployeeRow()"><i class="fas fa-plus"></i> إضافة موظف مسجل</button>
                                        <button type="button" class="btn-add-employee" style="background:#C9A84C;color:#0A1628;margin-right:8px" onclick="addManualEmployeeRow()"><i class="fas fa-user-plus"></i> إضافة موظف غير مسجل</button>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 dynamic-fields" id="securityPatrolEmployeesField">
                                <div class="col-12">
                                    <label class="form-label"><i class="fas fa-users"></i> الموظفين المنتقلين <span class="required">*</span></label>
                                    <div id="securityEmployeeList"></div>
                                    <div class="mt-2">
                                        <button type="button" class="btn-add-employee" onclick="addSecurityEmployeeRow()"><i class="fas fa-plus"></i> إضافة موظف مسجل</button>
                                        <button type="button" class="btn-add-employee" style="background:#C9A84C;color:#0A1628;margin-right:8px" onclick="addManualSecurityEmployeeRow()"><i class="fas fa-user-plus"></i> إضافة موظف غير مسجل</button>
                                    </div>
                                    <div class="row g-3 mt-3"><div class="col-md-6"><label class="form-label"><i class="fas fa-city"></i> المدينة المتجه إليها <span class="required">*</span></label><input type="text" name="security_to_city" id="security_to_city" class="form-control" value="درنة"></div></div>
                                </div>
                            </div>

                            <div class="row g-3 dynamic-fields equipment-transfer-fields" id="equipmentTransferField">
                                <div class="col-12">
                                    <label class="form-label"><i class="fas fa-cogs"></i> المعدات المراد نقلها <span class="required">*</span></label>
                                    <div id="equipmentList"></div>
                                    <div class="mt-2"><button type="button" class="btn-add-employee" onclick="addEquipmentRow()"><i class="fas fa-plus"></i> إضافة معدة</button></div>
                                </div>
                                <div class="col-md-3"><label class="form-label"><i class="fas fa-arrow-right"></i> من مدينة <span class="required">*</span></label><input type="text" name="from_city" id="from_city" class="form-control" value="بنغازي"></div>
                                <div class="col-md-3"><label class="form-label"><i class="fas fa-arrow-left"></i> إلى مدينة <span class="required">*</span></label><input type="text" name="to_city" id="to_city" class="form-control" placeholder="توكرة"></div>
                                <div class="col-md-6"><label class="form-label"><i class="fas fa-user"></i> اسم السائق <span class="required">*</span></label><input type="text" name="driver_name" id="driver_name" class="form-control" placeholder="يوسف صابر يوسف فرج"></div>
                                <div class="col-md-6"><label class="form-label"><i class="fas fa-id-card"></i> رقم رخصة القيادة <span class="required">*</span></label><input type="text" name="driver_license" id="driver_license" class="form-control" placeholder="708"></div>
                                <div class="col-md-6"><label class="form-label"><i class="fas fa-star"></i> درجة الرخصة <span class="required">*</span></label><select name="driver_license_grade" id="driver_license_grade" class="form-select"><option value="">-- اختر الدرجة --</option><option value="الأولى">الأولى</option><option value="الثانية">الثانية</option><option value="الثالثة">الثالثة</option><option value="الرابعة">الرابعة</option></select></div>
                            </div>

                            <div class="row g-3 dynamic-fields" id="oilChangeField">
                                <div class="col-md-6"><label class="form-label"><i class="fas fa-car"></i> رقم لوحة المركبة <span class="required">*</span></label><input type="text" name="vehicle_plate_number" id="vehicle_plate_number" class="form-control" placeholder="مثال: 8/91461"></div>
                                <div class="col-12 mt-3">
                                    <label class="form-label"><i class="fas fa-check-circle"></i> الخدمات المطلوبة</label>
                                    <div class="row g-2">
                                        <div class="col-md-3"><div class="form-check"><input type="checkbox" name="oil_services[]" id="service_oil" value="تغيير زيت المحرك" class="form-check-input" checked><label class="form-check-label" for="service_oil">تغيير زيت المحرك</label></div></div>
                                        <div class="col-md-3"><div class="form-check"><input type="checkbox" name="oil_services[]" id="service_filter_oil" value="تغيير فلتر الزيت" class="form-check-input" checked><label class="form-check-label" for="service_filter_oil">تغيير فلتر الزيت</label></div></div>
                                        <div class="col-md-3"><div class="form-check"><input type="checkbox" name="oil_services[]" id="service_filter_fuel" value="تغيير فلتر النافطة" class="form-check-input" checked><label class="form-check-label" for="service_filter_fuel">تغيير فلتر النافطة</label></div></div>
                                        <div class="col-md-3"><div class="form-check"><input type="checkbox" name="oil_services[]" id="service_filter_air" value="تغيير فلتر الهواء" class="form-check-input" checked><label class="form-check-label" for="service_filter_air">تغيير فلتر الهواء</label></div></div>
                                        <div class="col-md-4 mt-2"><div class="form-check"><input type="checkbox" name="oil_services[]" id="service_custom" value="custom" class="form-check-input"><label class="form-check-label" for="service_custom">خدمة أخرى (أدخلها يدوياً)</label></div></div>
                                        <div class="col-md-5 mt-2" id="customServiceField" style="display:none"><input type="text" name="oil_service_custom" id="oil_service_custom" class="form-control" placeholder="اكتب الخدمة المطلوبة..."></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 dynamic-fields" id="vehicleInspectionField"><div class="col-md-6"><label class="form-label"><i class="fas fa-car"></i> رقم لوحة المركبة <span class="required">*</span></label><input type="text" name="inspection_plate_number" id="inspection_plate_number" class="form-control" value="8/93334"></div></div>
                        </div>

                        <div class="col-12">
                            <button type="button" class="section-toggle" id="optionsToggle" aria-expanded="false" aria-controls="optionsCollapse">
                                <span class="section-toggle-title"><i class="fas fa-sliders-h"></i> خيارات الظهور</span>
                                <span class="section-toggle-meta"><i class="fas fa-chevron-down chev"></i></span>
                            </button>
                            <div class="design-collapse" id="optionsCollapse">
                                <div class="options-panel row g-3">
                                    <div class="col-md-4"><label class="form-label"><i class="fas fa-money-bill"></i> إظهار الراتب</label><div class="form-check form-switch mt-1"><input type="checkbox" name="show_salary" id="showSalary" class="form-check-input" value="1"><label class="form-check-label fw-bold" for="showSalary" style="font-size:14px;color:#0A1628">إظهار الراتب</label></div></div>
                                    @can('مدير الشؤون الادارية')
                                    <div class="col-md-4"><label class="form-label"><i class="fas fa-stamp"></i> الختم الرسمي</label><div class="form-check form-switch mt-1"><input type="checkbox" name="show_stamp" id="showStamp" class="form-check-input" value="1"><label class="form-check-label fw-bold" for="showStamp" style="font-size:14px;color:#0A1628">إظهار الختم</label></div></div>
                                    @endcan
                                    <div class="col-md-4"><label class="form-label"><i class="fas fa-signature"></i> نوع التوقيع</label><select name="signature_type" id="signature_type" class="form-select">
                                        <option value="both">التوقيعين (المدير التنفيذي + الشؤون الإدارية)</option>
                                        <option value="hr_only">مدير إدارة الشؤون الإدارية فقط</option>
                                        <option value="ceo_only">المدير التنفيذي فقط</option>
                                        <option value="custom">توقيع مخصص واحد</option>
                                        <option value="custom_two">توقيعين مخصصين</option>
                                    </select></div>
                                    <div class="col-12" id="customSignatureFields" style="display:none">
                                        <div class="row g-3">
                                            <div class="col-md-6"><label class="form-label"><i class="fas fa-heading"></i> اسم التوقيع الأول</label><input type="text" name="custom_signature_title" id="custom_signature_title" class="form-control" placeholder="مثال: مدير المشروع"></div>
                                            <div class="col-md-6"><label class="form-label"><i class="fas fa-user"></i> اسم صاحب التوقيع الأول</label><input type="text" name="custom_signature_name" id="custom_signature_name" class="form-control" placeholder="مثال: السنوسي المبروك"></div>
                                            <div class="col-md-6 mt-2"><label class="form-label"><i class="fas fa-heading"></i> اسم التوقيع الثاني <small style="color:#8a8376">(اختياري)</small></label><input type="text" name="custom_signature_title_2" id="custom_signature_title_2" class="form-control" placeholder="مثال: المدير المالي"></div>
                                            <div class="col-md-6 mt-2"><label class="form-label"><i class="fas fa-user"></i> اسم صاحب التوقيع الثاني <small style="color:#8a8376">(اختياري)</small></label><input type="text" name="custom_signature_name_2" id="custom_signature_name_2" class="form-control" placeholder="مثال: عبدالله الفاخري"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <input type="hidden" name="letter_design" id="letter_design" value="corporate">
                            <button type="button" class="section-toggle" id="designToggle" aria-expanded="false" aria-controls="designCollapse">
                                <span class="section-toggle-title"><i class="fas fa-palette"></i> تصميم الهيدر والفوتر</span>
                                <span class="section-toggle-meta"><span id="activeDesignName">الشركة الرسمي</span><i class="fas fa-chevron-down chev"></i></span>
                            </button>
                            <div class="design-collapse" id="designCollapse">
                            <div class="design-picker">
                                <button type="button" class="design-option active" data-design="corporate">
                                    <span class="design-check"><i class="fas fa-check"></i></span>
                                    <span class="design-card-preview corporate-preview">
                                        <span class="mini-top"></span>
                                        <span class="mini-mid"><span class="dot"></span></span>
                                        <span class="mini-lines"><i></i><i></i><i></i></span>
                                        <span class="mini-foot"></span>
                                    </span>
                                    <span class="design-card-copy">
                                        <span class="design-name">الشركة الرسمي</span>
                                        <span class="design-hint">الهيدر الأصلي بشريط الهوية</span>
                                    </span>
                                </button>
                                <button type="button" class="design-option" data-design="geometric">
                                    <span class="design-check"><i class="fas fa-check"></i></span>
                                    <span class="design-card-preview geometric-preview">
                                        <span class="mini-top"></span>
                                        <span class="mini-mid"><span class="ring"></span></span>
                                        <span class="mini-lines"><i></i><i></i><i></i></span>
                                        <span class="mini-foot"></span>
                                    </span>
                                    <span class="design-card-copy">
                                        <span class="design-name">هندسي مبتكر</span>
                                        <span class="design-hint">أشرطة مائلة وشعار دائري</span>
                                    </span>
                                </button>
                                <button type="button" class="design-option" data-design="luxury">
                                    <span class="design-check"><i class="fas fa-check"></i></span>
                                    <span class="design-card-preview luxury-preview">
                                        <span class="mini-top"></span>
                                        <span class="mini-mid"><span class="frame"></span></span>
                                        <span class="mini-lines"><i></i><i></i><i></i></span>
                                        <span class="mini-foot"></span>
                                    </span>
                                    <span class="design-card-copy">
                                        <span class="design-name">فاخر عالمي</span>
                                        <span class="design-hint">إطار ذهبي وتفاصيل أهدأ</span>
                                    </span>
                                </button>
                                <button type="button" class="design-option" data-design="emdad">
                                    <span class="design-check"><i class="fas fa-check"></i></span>
                                    <span class="design-card-preview" style="background:#fff; border:1px solid #eee; display:flex; flex-direction:column; justify-content:space-between;">
                                        <span style="height:6px; background:#0A1628; display:block; width:100%;"></span>
                                        <span style="font-size:14px; font-weight:900; color:#0A1628; text-align:center; margin-top:10px;">إمداد</span>
                                        <span style="height:6px; background:#D99A2B; display:block; width:100%; margin-top:auto;"></span>
                                    </span>
                                    <span class="design-card-copy">
                                        <span class="design-name">إمداد</span>
                                        <span class="design-hint">تصميم شركة إمداد</span>
                                    </span>
                                </button>
                                
                                <button type="button" class="design-option" data-design="asas">
                                    <span class="design-check"><i class="fas fa-check"></i></span>
                                    <span class="design-card-preview" style="background:#fff;border:1px solid #eee;display:flex;flex-direction:column;justify-content:space-between;overflow:hidden;">
                                        <span style="height:7px;background:linear-gradient(90deg,#0F2E4C 0 60%,#C9A84C 60% 100%);display:block;width:100%;"></span>
                                        <span style="display:flex;align-items:center;gap:4px;padding:4px 6px;">
                                            <span style="width:6px;height:14px;background:#C9A84C;display:block;"></span>
                                            <span style="flex:1;height:3px;background:#0F2E4C;display:block;"></span>
                                        </span>
                                        <span style="font-size:11px;font-weight:900;color:#0F2E4C;text-align:center;">أساس</span>
                                        <span style="height:6px;background:#C9A84C;display:block;width:100%;margin-top:auto;"></span>
                                    </span>
                                    <span class="design-card-copy">
                                        <span class="design-name">أساس</span>
                                        <span class="design-hint">تصميم شركة أساس</span>
                                    </span>
                                </button>
                            </div>
                            </div>
                        </div>

                        <div class="col-12 text-center mt-3">
                            <button type="button" onclick="submitAndPrint()" class="btn btn-print-letter">
                                <i class="fas fa-print me-2"></i> طباعة الإفادة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- LETTER PREVIEW -->
    <div class="row preview-stage">
        <div class="col-12">
            <div class="preview-caption no-print"><span><i class="fas fa-eye" style="color:#C9A84C"></i> معاينة الورقة</span></div>
        </div>
        <div class="col-12 d-flex justify-content-center">
            <div id="letterContent" class="letter-preview design-corporate">
                <div class="letter-inner">
<!-- الشعار المائي للشركة (يظهر في التصاميم الأخرى) -->
<img src="{{ asset('img/color_full_llogo.jpg') }}" alt="" class="bg-logo-watermark corporate-watermark" onerror="this.style.display='none'">

<!-- الشعار المائي لشركة إمداد -->
<img src="{{ asset('img/emdad_logo.png') }}" alt="شعار إمداد المائي" class="bg-logo-watermark emdad-watermark" onerror="this.style.display='none'">

<!-- الشعار المائي لشركة أساس -->
<img src="{{ asset('img/asas_logo.png') }}" alt="شعار أساس المائي" class="bg-logo-watermark asas-watermark" onerror="this.style.display='none'">
                    <div class="letter-header header-corporate">
                        <div class="header-top-shapes">
                            <svg class="header-ribbon" viewBox="0 0 1200 36" preserveAspectRatio="none" aria-hidden="true">
                                <polygon points="0,7 490,7 430,29 0,29" fill="#111111"/>
                                <polygon points="508,12 552,12 536,26 492,26" fill="#C9A84C"/>
                                <polygon points="566,11 604,11 588,27 550,27" fill="#161616"/>
                                <polygon points="700,7 1200,7 1200,29 640,29" fill="#C6A15A"/>
                            </svg>
                        </div>
                        <div class="header-main">
                            <div class="header-brand-en">
                                <div class="brand-en-title">High Peaks Co</div>
                                <div class="brand-en-sub">for contracting and Real-Estate investment</div>
                            </div>
                            <div class="header-logo-center">
                                <img src="{{ asset('img/color_full_llogo.jpg') }}" alt="شعار" onerror="this.style.display='none'">
                            </div>
                            <div class="header-brand-ar">
                                <div class="brand-ar-title">شركة القمم العالية القابضة</div>
                                <div class="brand-ar-sub">للمقاولات والاستثمار العقاري</div>
                            </div>
                        </div>
                        <div class="header-meta-info">
                            <span><i class="fas fa-calendar-alt"></i> التاريخ: <strong class="display-date">{{ now()->format('d/m/Y') }}</strong></span>
                            <span><i class="fas fa-hashtag"></i> الرقم الإشاري: <strong class="display-reference" style="color:#C9A84C">................</strong></span>
                        </div>
                    </div>

                    <div class="letter-header header-geometric">
                        <div class="header-band">
                            <div class="band-seg seg-1"></div><div class="band-seg seg-2"></div><div class="band-seg seg-3"></div><div class="band-seg seg-4"></div><div class="band-seg seg-5"></div>
                        </div>
                        <div class="header-main">
                            <div class="header-brand-ar">
                                <div class="brand-ar-title">شركة القمم العالية القابضة</div>
                                <div class="brand-ar-sub">للمقاولات والاستثمار العقاري</div>
                            </div>
                            <div class="header-logo-center">
                                <img src="{{ asset('img/color_full_llogo.jpg') }}" alt="شعار" onerror="this.style.display='none'">
                            </div>
                            <div class="header-brand-en">
                                <div class="brand-en-title">High Peaks Co</div>
                                <div class="brand-en-sub">for contracting and Real-Estate investment</div>
                            </div>
                        </div>
                        <div class="header-meta-info">
                            <span><i class="fas fa-calendar-alt"></i> التاريخ: <strong class="display-date">{{ now()->format('d/m/Y') }}</strong></span>
                            <span><i class="fas fa-hashtag"></i> الرقم الإشاري: <strong class="display-reference" style="color:#C9A84C">................</strong></span>
                        </div>
                    </div>

                    <div class="letter-header header-luxury">
                        <div class="header-main">
                            <div class="header-brand-ar">
                                <div class="brand-ar-title">شركة القمم العالية القابضة</div>
                                <div class="brand-ar-sub">للمقاولات والاستثمار العقاري</div>
                            </div>
                            <div class="header-logo-center">
                                <img src="{{ asset('img/color_full_llogo.jpg') }}" alt="شعار" onerror="this.style.display='none'">
                            </div>
                            <div class="header-brand-en">
                                <div class="brand-en-title">High Peaks Co</div>
                                <div class="brand-en-sub">for contracting and Real-Estate investment</div>
                            </div>
                        </div>
                        <div class="header-meta-info">
                            <span><i class="fas fa-calendar-alt"></i> التاريخ: <strong class="display-date">{{ now()->format('d/m/Y') }}</strong></span>
                            <span><i class="fas fa-hashtag"></i> الرقم الإشاري: <strong class="display-reference" style="color:#C9A84C">................</strong></span>
                        </div>
                    </div>

<!-- HEADER 4: EMDAD -->
<div class="letter-header header-emdad">
    
    <!-- الصف العلوي: المربع، الشعار، والشريط -->
    <div class="emdad-top-section">
        <!-- المربع الأزرق الصغير في أقصى اليسار -->
        <div class="left-navy-square"></div>

        <!-- الشعار على اليسار -->
        <div class="emdad-logo-left">
            <img src="{{ asset('img/emdad_logo.png') }}" alt="شعار إمداد" onerror="this.src='https://via.placeholder.com/150x85/ffffff/0A1628?text=EMDAD+LOGO'">
        </div>

        <!-- الشريط الممتد لليمين -->
        <div class="emdad-line-container">
            <div class="line-navy"></div>
            <div class="line-gold"></div>
        </div>
    </div>

    <!-- الصف السفلي: التاريخ والرقم الإشاري -->
    <div class="header-meta-box">
        <!-- الرقم الإشاري على اليمين -->
        <div class="meta-item">
            <span>رقم إشاري:</span>
            <strong class="display-reference">5555</strong>
        </div>
        
        <!-- التاريخ على اليسار -->
        <div class="meta-item">
            <span>التاريخ:</span>
            <strong class="display-date">{{ now()->format('d/m/Y') }}</strong>
        </div>
    </div>
    
</div>


<!-- HEADER 5: ASAS - احترافي -->
<div class="letter-header header-asas">

    <!-- شريط علوي كحلي مع خط ذهبي -->
    <div class="asas-top-bar">
        <span class="asas-bar-navy"></span>
        <span class="asas-bar-gold"></span>
    </div>
    <!-- المنطقة الرئيسية: شعار + اسم الشركة -->
    <div class="asas-main">
        
        <!-- اسم الشركة على اليمين -->
        <div class="asas-brand-right-text">
            <div class="asas-text-inner">
                <div class="asas-name-ar">شركة أساس</div>
                <div class="asas-name-en">ASAS Company</div>
                <div class="asas-tagline">للتطويــر العقاري </div>
            </div>
        </div>

        <!-- الفاصل الذهبي العمودي -->
        <div class="asas-separator"></div>

        <!-- الشعار على اليسار -->
        <div class="asas-brand-left-logo">
            <img src="{{ asset('img/asas_logo.png') }}" alt="شعار أساس" onerror="this.style.display='none'">
        </div>

    </div>

    <!-- خط ذهبي رفيع -->
    <div class="asas-gold-line"></div>

    <!-- شريط التاريخ والرقم الإشاري -->
    <div class="asas-meta">
        <div class="asas-meta-item">
            <i class="fas fa-calendar-alt"></i>
            <span>التاريخ:</span>
            <strong class="display-date">{{ now()->format('d/m/Y') }}</strong>
        </div>
        <div class="asas-meta-sep">|</div>
        <div class="asas-meta-item">
            <i class="fas fa-hashtag"></i>
            <span>الرقم الإشاري:</span>
            <strong class="display-reference">................</strong>
        </div>
    </div>

</div>

<div class="letter-content-wrap">
                        <div class="letter-title-box">
                            <div class="fin-title-side fin-title-date">
                                <i class="fas fa-calendar-alt"></i>
                                <span>التاريخ: <strong class="display-date">{{ now()->format('d/m/Y') }}</strong></span>
                            </div>
                            <h2 id="letterTitle">إفادة رسمية</h2>
                            <div class="fin-title-side fin-title-ref">
                                <i class="fas fa-hashtag"></i>
                                <span>الرقم الإشاري: <strong class="display-reference">................</strong></span>
                            </div>
                        </div>
                        <div id="letterBody" class="letter-text"><p>يرجى اختيار نوع الإفادة</p></div>

                        <div id="signatureArea" class="signature-section">
                            <div class="signature-box" id="sigCeo"><div class="title">المدير التنفيذي</div><div class="line">الاسم: عبد الرحمن المطردي</div><div class="line">التوقيع: ________________</div></div>
                            <div class="signature-box" id="sigHr"><div class="title">مدير إدارة الشؤون الإدارية</div><div class="line">الاسم: محمد حمزة المسماري</div><div class="line">التوقيع: ________________</div></div>
                            <div class="signature-box" id="sigCustom" style="display:none"><div class="title" id="sigCustomTitle">................</div><div class="line">الاسم: <span id="sigCustomName">................</span></div><div class="line">التوقيع: ________________</div></div>
                            <div class="signature-box" id="sigCustom2" style="display:none"><div class="title" id="sigCustomTitle2">................</div><div class="line">الاسم: <span id="sigCustomName2">................</span></div><div class="line">التوقيع: ________________</div></div>
                        </div>

                        <div class="stamp-overlay" id="stampOverlay" style="display:none"><img src="{{ asset('img/stamp.png') }}" alt="ختم" onerror="this.style.display='none'"></div>
                    </div>

                    <div class="letter-footer footer-corporate">
                        <div class="footer-container">
                            <div class="footer-shape-left"></div>
                            <div class="footer-shape-right">
                                <div class="footer-row">
                                    <div class="footer-item"><i class="fas fa-map-marker-alt"></i><span>ليبيا - بنغازي / القوارشة</span></div>
                                    <span class="footer-divider"></span>
                                    <div class="footer-item"><i class="fas fa-map-marker-alt"></i><span>ليبيا - طرابلس / التوفلين</span></div>
                                </div>
                                <div class="footer-row footer-row-en">
                                    <div class="footer-item en"><i class="fas fa-envelope"></i><span>Info@highpeaksco.com</span></div>
                                    <span class="footer-divider"></span>
                                    <div class="footer-item en"><i class="fas fa-phone"></i><span>+218 91 499 9999</span></div>
                                    <span class="footer-divider"></span>
                                    <div class="footer-item en"><i class="fas fa-phone"></i><span>+218 94 344 4444</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="letter-footer footer-geometric">
                        <div class="footer-top-strip">
                            <div class="strip strip-1"></div><div class="strip strip-2"></div><div class="strip strip-3"></div><div class="strip strip-4"></div>
                        </div>
                        <div class="footer-black-box">
                            <div class="footer-info-row">
                                <div class="fi"><i class="fas fa-map-marker-alt"></i><span>ليبيا - بنغازي / القوارشة</span></div>
                                <div class="fi"><i class="fas fa-map-marker-alt"></i><span>ليبيا - طرابلس / التوفلين</span></div>
                            </div>
                            <div class="footer-info-row">
                                <div class="fi en"><i class="fas fa-envelope"></i><span>Info@highpeaksco.com</span></div>
                                <div class="fi en"><i class="fas fa-phone"></i><span>+218 91 499 9999</span></div>
                                <div class="fi en"><i class="fas fa-phone"></i><span>+218 94 344 4444</span></div>
                            </div>
                        </div>
                        <div class="footer-bottom-strip"></div>
                    </div>

                    <div class="letter-footer footer-luxury">
                        <div class="footer-gold-top"></div>
                        <div class="footer-luxury-box">
                            <div class="footer-brand-mark"><div class="mark-text">HIGH PEAKS CO</div></div>
                            <div class="footer-row-info">
                                <div class="fi"><i class="fas fa-map-marker-alt"></i><span>ليبيا - بنغازي / القوارشة</span></div>
                                <div class="fi"><i class="fas fa-map-marker-alt"></i><span>ليبيا - طرابلس / التوفلين</span></div>
                            </div>
                            <div class="footer-row-info">
                                <div class="fi en"><i class="fas fa-envelope"></i><span>Info@highpeaksco.com</span></div>
                                <div class="fi en"><i class="fas fa-phone"></i><span>+218 91 499 9999</span></div>
                                <div class="fi en"><i class="fas fa-phone"></i><span>+218 94 344 4444</span></div>
                            </div>
                        </div>
                        <div class="footer-gold-bottom"></div>
                    </div>

                    <!-- FOOTER 4: EMDAD -->
<div class="letter-footer footer-emdad">
    <div class="footer-logo-small">
        <img src="{{ asset('img/emdad_logo_small.png') }}" alt="شعار إمداد" onerror="this.style.display='none'">
    </div>
    <div class="footer-bottom-bar">
        <div class="footer-gold"></div>
        <div class="footer-navy-slant"></div>
    </div>
</div>

<!-- FOOTER 5: ASAS -->
<div class="letter-footer footer-asas">
    <div class="footer-asas-bar">
        <div class="asas-bar-gold"></div>
        <div class="asas-bar-navy"></div>
    </div>
    <div class="footer-asas-logo">
        <img src="{{ asset('img/asas_logo_small.png') }}" alt="شعار أساس" onerror="this.style.display='none'">
    </div>
</div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>


@include('hr-letter.HR_script')


@endsection