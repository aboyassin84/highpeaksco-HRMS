@extends('layouts.app')
@section('title', 'عرض الحضور والانصراف - لوحة رقابة')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="alert bg-secondary text-white position-relative text-center">
            <a href="{{ route('attendances.index') }}" 
               class="btn btn-outline-light position-absolute start-0 top-50 translate-middle-y ms-3">
                ⬅ الرجوع للإدارة
            </a>
            <h4 class="mb-0">📋 لوحة رقابة الحضور والانصراف</h4>
            <button class="btn btn-light position-absolute end-0 top-50 translate-middle-y me-3" onclick="printTable()">
                🖨️ طباعة
            </button>
        </div>

        <div class="card-body">
            <!-- فلاتر التصفية -->
            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="projectFilter" class="form-label">المشروع:</label>
                    <select id="projectFilter" class="form-select">
                        <option value="">الكل</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="departmentFilter" class="form-label">القسم:</label>
                    <select id="departmentFilter" class="form-select">
                        <option value="all">كل الأقسام</option>
                        <option value="operational_only">القوة التشغيلية فقط</option>
                        <option value="except_operational">ما عدا التشغيلية</option>
                        <option disabled>──────────</option>
                        @foreach ($departments as $dept)
                            <option value="dept_{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="activeFilter" class="form-label">نوع الموظف:</label>
                    <select id="activeFilter" class="form-select">
                        <option value="">الكل</option>
                        <option value="active">نشط</option>
                        <option value="inactive">غير نشط</option>
                        <option value="vip">VIP 👑</option>
                        <option value="excluded">مستثنى ⛔</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="statusFilter" class="form-label">حالة الحضور:</label>
                    <select id="statusFilter" class="form-select">
                        <option value="">الكل</option>
                        <option value="present">حاضر</option>
                        <option value="absent">غائب</option>
                        <option value="late">متأخر</option>
                        <option value="early_leave">انصراف مبكر</option>
                        <option value="leave">إجازة بمرتب</option>
                        <option value="sick_leave">إجازة مرضية</option>
                        <option value="unpaid_leave">إجازة بدون مرتب</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="recordTypeFilter" class="form-label">نوع التسجيل:</label>
                    <select id="recordTypeFilter" class="form-select">
                        <option value="">الكل</option>
                        <option value="manual">✏️ يدوي (مراجعة)</option>
                        <option value="fingerprint">🖐️ بصمة</option>
                        <option value="automatic">🤖 تلقائي</option>
                        <option value="converted">🔄 تحويل غياب</option>
                        <option value="no_notes">⚠️ بدون ملاحظات</option>
                        <option value="noll">❓ نولل</option>
                        <option value="suspicious">🚨 مشبوه (يدوي بدون تبرير)</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">نطاق التاريخ:</label>
                    <div class="d-flex gap-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="dateFilterType" id="filterByMonth" value="month" checked>
                            <label class="form-check-label" for="filterByMonth">شهر</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="dateFilterType" id="filterByDay" value="day">
                            <label class="form-check-label" for="filterByDay">يوم</label>
                        </div>
                    </div>
                    <input type="text" id="dateFilter" class="form-control mt-1" placeholder="اختر الشهر">
                </div>

                <div class="col-md-3">
                    <label for="employeeNameFilter" class="form-label">اسم الموظف:</label>
                    <input type="text" id="employeeNameFilter" class="form-control" placeholder="بحث باسم الموظف...">
                </div>

                <div class="col-md-6">
                    <label for="notesFilter" class="form-label">📝 فلتر الملاحظات (اختيار متعدد):</label>
                    <select id="notesFilter" class="form-select" multiple="multiple" placeholder="اختر ملاحظة أو أكثر...">
                        <option value="" disabled>جاري تحميل الملاحظات...</option>
                    </select>
                    <small class="text-muted">يمكنك اختيار أكثر من ملاحظة، اكتب للبحث داخل القائمة</small>
                </div>
            </div>

            <!-- إحصائيات سريعة للرقابة -->
            <div class="row mb-3" id="quickStats" style="display: none;">
                <div class="col-md-2">
                    <div class="alert alert-info text-center">
                        <strong>📊 إجمالي السجلات</strong><br>
                        <span id="totalRecords">0</span>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="alert alert-success text-center">
                        <strong>✅ حاضر</strong><br>
                        <span id="presentCount">0</span>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="alert alert-warning text-center">
                        <strong>👑 VIP</strong><br>
                        <span id="vipCount">0</span>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="alert alert-info text-center">
                        <strong>⛔ مستثنى</strong><br>
                        <span id="excludedCount">0</span>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="alert alert-danger text-center">
                        <strong>✏️ تسجيلات يدوية</strong><br>
                        <span id="manualCount">0</span>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="alert alert-warning text-center">
                        <strong>⚠️ بدون ملاحظات</strong><br>
                        <span id="noNotesCount">0</span>
                    </div>
                </div>
            </div>

            <!-- جدول العرض فقط -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover text-center" id="attendanceViewTable" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>الموظف</th>
                            <th>القسم</th>
                            <th>التاريخ</th>
                            <th>حضور</th>
                            <th>انصراف</th>
                            <th>الحالة</th>
                            <th>نوع التسجيل</th>
                            <th>تأخير (د)</th>
                            <th>غياب (د)</th>
                            <th>إضافي (د)</th>
                            <th style="min-width: 300px;">📝 الملاحظات والتحذيرات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- يتم تعبئة البيانات عبر AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .ts-control {
        border-radius: 8px !important;
        min-height: 38px !important;
        padding: 6px 12px !important;
    }
    .ts-dropdown {
        z-index: 1060 !important;
        border-radius: 8px !important;
    }
    .ts-wrapper.multi .ts-control [data-value] {
        background: #0d6efd !important;
        color: white !important;
        border-radius: 4px !important;
        padding: 2px 8px !important;
        margin: 2px !important;
    }
    .table td {
        vertical-align: middle;
        font-size: 13px;
    }
    .table td .text-wrap {
        white-space: normal !important;
        word-wrap: break-word;
        word-break: break-word;
    }
    .vip-name {
        color: #d4af37;
        font-weight: bold;
    }
    .excluded-name {
        color: #0d6efd;
        font-weight: bold;
    }
    .warning-box {
        background-color: #fff3cd;
        border-right: 4px solid #ffc107;
        padding: 5px;
        margin-top: 5px;
        border-radius: 4px;
    }
    .danger-box {
        background-color: #f8d7da;
        border-right: 4px solid #dc3545;
        padding: 5px;
        margin-top: 5px;
        border-radius: 4px;
    }
    @media print {
        .card-body > .row, .dataTables_filter, .dataTables_length, .dataTables_paginate, .dt-buttons, #quickStats {
            display: none !important;
        }
        .table, .table th, .table td {
            border: 1px solid #000 !important;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/plugins/monthSelect/index.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/plugins/monthSelect/style.css">

<!-- Tom Select Library -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<script>
$(document).ready(function() {
    let tomSelectInstance = null;
    let currentNotesList = [];
    
    // دالة لجلب الملاحظات ديناميكياً
    function fetchNotesAndUpdateTomSelect() {
        let filters = {
            project_id: $('#projectFilter').val() || '',
            department_filter: $('#departmentFilter').val() || 'all',
            is_active: $('#activeFilter').val() || '',
            status: $('#statusFilter').val() || '',
            month: currentFilterType === 'month' ? $('#dateFilter').val() : '',
            date: currentFilterType === 'day' ? $('#dateFilter').val() : '',
        };
        
        $.ajax({
            url: '{{ route("attendance.view.notes") }}',
            type: 'GET',
            data: filters,
            success: function(response) {
                if (response.success && response.notes) {
                    currentNotesList = response.notes;
                    updateTomSelectOptions(currentNotesList);
                }
            },
            error: function(xhr) {
                console.error('خطأ في جلب الملاحظات:', xhr);
            }
        });
    }
    
    function updateTomSelectOptions(notes) {
        if (!tomSelectInstance) return;
        
        let currentValues = tomSelectInstance.getValue();
        tomSelectInstance.destroy();
        
        let $select = $('#notesFilter');
        $select.empty();
        
        if (notes.length === 0) {
            $select.append('<option value="" disabled>لا توجد ملاحظات متاحة حسب الفلاتر الحالية</option>');
        } else {
            $.each(notes, function(i, note) {
                let truncatedNote = note.length > 80 ? note.substring(0, 80) + '...' : note;
                $select.append('<option value="' + escapeHtmlForAttribute(note) + '">' + escapeHtml(truncatedNote) + '</option>');
            });
        }
        
        tomSelectInstance = new TomSelect('#notesFilter', {
            plugins: ['remove_button', 'dropdown_input'],
            maxItems: null,
            placeholder: '🔍 اكتب أو اختر ملاحظة...',
            create: true,
            createFilter: function(input) {
                return input.length > 0;
            },
            onItemAdd: function() {
                if (table) table.ajax.reload();
            },
            onItemRemove: function() {
                if (table) table.ajax.reload();
            },
            render: {
                option: function(data, escape) {
                    return '<div class="py-1 px-2">' + escape(data.text) + '</div>';
                },
                item: function(data, escape) {
                    return '<div class="bg-primary text-white rounded px-2 py-1 mx-1 my-1">' + escape(data.text) + '</div>';
                }
            }
        });
        
        if (currentValues && currentValues.length > 0) {
            let validValues = [];
            $.each(currentValues, function(i, val) {
                if (notes.includes(val)) {
                    validValues.push(val);
                }
            });
            if (validValues.length > 0) {
                tomSelectInstance.setValue(validValues);
            }
        }
    }
    
    function escapeHtmlForAttribute(text) {
        if (!text) return '';
        return String(text).replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        }).replace(/["']/g, function(m) {
            if (m === '"') return '&quot;';
            if (m === "'") return '&#39;';
            return m;
        });
    }
    
    // تهيئة Tom Select
    let $initialSelect = $('#notesFilter');
    $initialSelect.empty();
    $initialSelect.append('<option value="" disabled>جاري تحميل الملاحظات...</option>');
    
    tomSelectInstance = new TomSelect('#notesFilter', {
        plugins: ['remove_button', 'dropdown_input'],
        maxItems: null,
        placeholder: '🔍 اكتب أو اختر ملاحظة...',
        create: true,
        createFilter: function(input) {
            return input.length > 0;
        },
        onItemAdd: function() {
            if (table) table.ajax.reload();
        },
        onItemRemove: function() {
            if (table) table.ajax.reload();
        }
    });
    
    // تهيئة Flatpickr
    let flatpickrInstance = null;
    let currentFilterType = 'month';

    function initializeFlatpickr(filterType, selectedDate = null) {
        if (flatpickrInstance) flatpickrInstance.destroy();
        let defaultDate = selectedDate ? new Date(selectedDate) : new Date();
        let config;
        
        if (filterType === 'month') {
            config = {
                plugins: [new monthSelectPlugin({ 
                    shorthand: true, 
                    dateFormat: "Y-m", 
                    altFormat: "F Y" 
                })],
                altInput: true,
                static: true,
                defaultDate: defaultDate,
                onChange: function(selectedDates, dateStr) {
                    $('#dateFilter').val(dateStr);
                    fetchNotesAndUpdateTomSelect();
                    if (table) table.ajax.reload();
                }
            };
            $('#dateFilter').attr('placeholder', 'اختر الشهر');
        } else {
            config = {
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "F j, Y",
                static: true,
                defaultDate: defaultDate,
                onChange: function(selectedDates, dateStr) {
                    $('#dateFilter').val(dateStr);
                    fetchNotesAndUpdateTomSelect();
                    if (table) table.ajax.reload();
                }
            };
            $('#dateFilter').attr('placeholder', 'اختر اليوم');
        }
        
        flatpickrInstance = flatpickr('#dateFilter', config);
        let initValue = filterType === 'month' ? defaultDate.toISOString().slice(0, 7) : defaultDate.toISOString().slice(0, 10);
        flatpickrInstance.setDate(initValue, false);
        $('#dateFilter').val(initValue);
    }

    initializeFlatpickr('month');

    $('input[name="dateFilterType"]').on('change', function() {
        currentFilterType = $(this).val();
        initializeFlatpickr(currentFilterType);
        fetchNotesAndUpdateTomSelect();
        if (table) table.ajax.reload();
    });
    
    function formatTime(time) {
        if (!time) return '-';
        if (typeof time === 'string' && time.length >= 5) {
            return time.substring(0, 5);
        }
        return time;
    }

    function formatDate(dateStr) {
        if (!dateStr) return '-';
        return moment(dateStr).format('YYYY-MM-DD');
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text).replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }
    
    // دالة لتحديد نوع التسجيل بناءً على الملاحظات
    function getRecordType(notes, creator) {
        if (!notes) return { type: 'no_notes', icon: '⚠️', label: 'بدون ملاحظات', color: 'warning', suspicious: true };
        
        let notesLower = notes.toLowerCase();
        
        if (notesLower.includes('يدوي') || notesLower.includes('تعديل يدوي')) {
            return { type: 'manual', icon: '✏️', label: 'يدوي', color: 'danger', suspicious: true };
        }
        else if (notesLower.includes('بصمة')) {
            return { type: 'fingerprint', icon: '🖐️', label: 'بصمة', color: 'success', suspicious: false };
        }
        else if (notesLower.includes('vip تلقائي') || notesLower.includes('جماعي تلقائي')) {
            return { type: 'automatic', icon: '🤖', label: 'تلقائي', color: 'info', suspicious: false };
        }
        else if (notesLower.includes('تحويل من غياب')) {
            return { type: 'converted', icon: '🔄', label: 'تحويل غياب', color: 'primary', suspicious: false };
        }
        else if (notesLower.includes('نولل') || notesLower === 'noll' || notesLower === 'نول') {
            return { type: 'noll', icon: '❓', label: 'نولل', color: 'warning', suspicious: true };
        }
        else if (notes.length < 10) {
            return { type: 'short', icon: '⚠️', label: 'مختصرة', color: 'warning', suspicious: true };
        }
        
        return { type: 'normal', icon: '📝', label: 'عادي', color: 'secondary', suspicious: false };
    }
    
    // دالة لإنشاء تحذيرات للملاحظات المشبوهة
    function getWarningHtml(notes, recordType) {
        if (!recordType.suspicious) return '';
        
        let notesLower = notes ? notes.toLowerCase() : '';
        let warnings = [];
        
        if (recordType.type === 'manual') {
            warnings.push('<i class="fas fa-exclamation-triangle"></i> <strong>⚠️ تنبيه رقابي:</strong> تسجيل يدوي - يجب التأكد من صحة الحضور');
        }
        
        if (recordType.type === 'no_notes') {
            warnings.push('<i class="fas fa-exclamation-triangle"></i> <strong>⚠️ تنبيه رقابي:</strong> لا توجد ملاحظات - غير موثق');
        }
        
        if (recordType.type === 'noll') {
            warnings.push('<i class="fas fa-question-circle"></i> <strong>❓ استفسار:</strong> كلمة "نولل" غير واضحة - يطلب توضيح');
        }
        
        if (recordType.type === 'short' && notes && notes.length < 10) {
            warnings.push('<i class="fas fa-info-circle"></i> <strong>⚠️ ملاحظة:</strong> ملاحظة مختصرة جداً - يفضل توثيق السبب');
        }
        
        if (notesLower && (notesLower.includes('حضور') && !notesLower.includes('بصمة') && !notesLower.includes('تلقائي'))) {
            warnings.push('<i class="fas fa-clock"></i> <strong>📌 ملاحظة:</strong> تم تسجيل "حضور" بدون ذكر المصدر');
        }
        
        if (warnings.length === 0) return '';
        
        let warningClass = recordType.color === 'danger' ? 'danger-box' : 'warning-box';
        return '<div class="' + warningClass + ' mt-1 p-1 small">' + warnings.join('<br>') + '</div>';
    }
    
    // دالة لتحديث الإحصائيات السريعة
    function updateQuickStats(data) {
        if (data && data.length > 0) {
            let total = data.length;
            let vip = 0;
            let excluded = 0;
            let present = 0;
            let manual = 0;
            let noNotes = 0;
            
            $.each(data, function(i, row) {
                if (row.employee && row.employee.employee_type === 'vip') vip++;
                if (row.employee && row.employee.employee_type === 'excluded') excluded++;
                if (row.status === 'present') present++;
                
                let recordType = getRecordType(row.notes, row.creator);
                if (recordType.type === 'manual') manual++;
                if (recordType.type === 'no_notes') noNotes++;
            });
            
            $('#totalRecords').text(total);
            $('#vipCount').text(vip);
            $('#excludedCount').text(excluded);
            $('#presentCount').text(present);
            $('#manualCount').text(manual);
            $('#noNotesCount').text(noNotes);
            $('#quickStats').show();
        } else {
            $('#quickStats').hide();
        }
    }

    // تهيئة DataTables
    let table = $('#attendanceViewTable').DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        pageLength: 50,
        lengthMenu: [[25, 50, 100, 250, -1], [25, 50, 100, 250, "الكل"]],
        order: [[3, 'desc']],
        ajax: {
            url: '{{ route("attendance.view.data") }}',
            type: 'GET',
            data: function(d) {
                d.project_id = $('#projectFilter').val() || '';
                d.department_filter = $('#departmentFilter').val() || 'all';
                d.is_active = $('#activeFilter').val() || '';
                d.status = $('#statusFilter').val() || '';
                d.employee_name = $('#employeeNameFilter').val() || '';
                d.month = currentFilterType === 'month' ? $('#dateFilter').val() : '';
                d.date = currentFilterType === 'day' ? $('#dateFilter').val() : '';
                d.record_type = $('#recordTypeFilter').val() || '';
                if (tomSelectInstance) {
                    d.notes = tomSelectInstance.getValue();
                }
                return d;
            }
        },
        columns: [
            { 
                data: null, 
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { 
                data: 'employee', 
                render: function(data) {
                    if (!data) return '-';
                    
                    let employeeType = data.employee_type ? data.employee_type.toLowerCase() : 'normal';
                    let nameColor = '';
                    let typeIcon = '';
                    let typeBadge = '';
                    
                    if (employeeType === 'vip') {
                        nameColor = 'style="color: #d4af37; font-weight: bold;"';
                        typeIcon = '👑 ';
                        typeBadge = '<span class="badge bg-warning text-dark ms-1" style="font-size: 10px;">VIP</span>';
                    } else if (employeeType === 'excluded') {
                        nameColor = 'style="color: #0d6efd; font-weight: bold;"';
                        typeIcon = '⛔ ';
                        typeBadge = '<span class="badge bg-info text-dark ms-1" style="font-size: 10px;">مستثنى</span>';
                    } else {
                        nameColor = '';
                        typeIcon = '';
                        typeBadge = '';
                    }
                    
                    return '<div ' + nameColor + '>' + 
                           typeIcon + 
                           data.name + 
                           typeBadge + 
                           '<br><small class="text-muted">EMP-' + data.id + '</small>' +
                           '</div>';
                }
            },
            { 
                data: 'employee', 
                render: function(data) {
                    if (!data || !data.department) return '-';
                    return data.department.name || '-';
                }
            },
            { 
                data: 'date', 
                render: function(data) {
                    return formatDate(data);
                }
            },
            { 
                data: 'check_in', 
                render: function(data) {
                    return formatTime(data);
                }
            },
            { 
                data: 'check_out', 
                render: function(data) {
                    return formatTime(data);
                }
            },
            { 
                data: 'status', 
                render: function(data) {
                    let badges = {
                        present: 'success',
                        absent: 'danger',
                        late: 'warning',
                        early_leave: 'warning',
                        leave: 'info',
                        sick_leave: 'info',
                        unpaid_leave: 'secondary'
                    };
                    let texts = {
                        present: 'حاضر',
                        absent: 'غائب',
                        late: 'متأخر',
                        early_leave: 'انصراف مبكر',
                        leave: 'إجازة بمرتب',
                        sick_leave: 'إجازة مرضية',
                        unpaid_leave: 'إجازة بدون مرتب'
                    };
                    let badgeClass = badges[data] || 'secondary';
                    let text = texts[data] || data;
                    return '<span class="badge bg-' + badgeClass + '">' + text + '</span>';
                }
            },
            { 
                data: null,
                render: function(data, type, row) {
                    let recordType = getRecordType(row.notes, row.creator);
                    return '<div class="text-center">' +
                           '<span class="badge bg-' + recordType.color + '">' + recordType.icon + ' ' + recordType.label + '</span>' +
                           '<br><small class="text-muted">بواسطة: ' + (row.creator ? row.creator.name : '-') + '</small>' +
                           '<br><small class="text-muted" style="font-size: 10px;">' + (row.created_at ? moment(row.created_at).format('YYYY-MM-DD HH:mm') : '-') + '</small>' +
                           (row.updater && row.updater.name !== (row.creator ? row.creator.name : '') ? 
                            '<br><small class="text-warning">✏️ تعديل: ' + row.updater.name + '</small>' : '') +
                           '</div>';
                }
            },
            { 
                data: 'late_minutes', 
                render: function(data) {
                    return data > 0 ? data : '-';
                }
            },
            { 
                data: 'absence_minutes', 
                render: function(data) {
                    return data > 0 ? data : '-';
                }
            },
            { 
                data: 'overtime_minutes', 
                render: function(data) {
                    return data > 0 ? data : '-';
                }
            },
            { 
                data: 'notes', 
                render: function(data, type, row) {
                    let recordType = getRecordType(data, row.creator);
                    let warningHtml = getWarningHtml(data, recordType);
                    
                    if (!data) {
                        return '<div class="text-start">' +
                               '<span class="badge bg-warning">⚠️ بدون ملاحظات</span>' +
                               warningHtml +
                               '</div>';
                    }
                    
                    return '<div class="text-start">' +
                           '<span class="badge bg-' + recordType.color + ' mb-1">' + recordType.icon + ' ' + recordType.label + '</span>' +
                           '<div style="white-space: normal; word-break: break-word; font-size: 12px; text-align: right; max-width: 350px;" class="mt-1">' + 
                           escapeHtml(data) + '</div>' +
                           warningHtml +
                           '</div>';
                },
                className: 'text-start'
            }
        ],
        language: {
            processing: "جارٍ التحميل...",
            info: "إظهار _START_ إلى _END_ من أصل _TOTAL_ سجل",
            paginate: {
                first: "الأول",
                last: "الأخير",
                next: "التالي",
                previous: "السابق"
            },
            zeroRecords: "لم يتم العثور على سجلات مطابقة",
            infoEmpty: "لا توجد سجلات متاحة",
            search: "بحث:",
            lengthMenu: "عرض _MENU_ سجل"
        },
        drawCallback: function(settings) {
            let data = settings.aoData;
            let records = [];
            $.each(data, function(i, row) {
                if (row._aData) records.push(row._aData);
            });
            updateQuickStats(records);
        }
    });

    // ربط أحداث تغيير الفلاتر
    $('#projectFilter, #departmentFilter, #activeFilter, #statusFilter, #recordTypeFilter').on('change', function() {
        fetchNotesAndUpdateTomSelect();
        if (table) table.ajax.reload();
    });

    $('#employeeNameFilter').on('keyup', function() {
        if (table) table.ajax.reload();
    });
    
    // جلب الملاحظات لأول مرة
    fetchNotesAndUpdateTomSelect();

    // طباعة التقرير
    window.printTable = function() {
        let printWindow = window.open('', '_blank');
        let tableClone = $('#attendanceViewTable').clone();
        let title = '<h3 class="text-center mb-3">تقرير رقابة الحضور والانصراف</h3>';
        let dateInfo = '<p class="text-center">تاريخ التقرير: ' + new Date().toLocaleDateString('ar-EG') + '</p>';
        
        printWindow.document.write(`
            <html dir="rtl">
            <head>
                <title>تقرير رقابة الحضور</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    body { padding: 20px; font-family: Arial, sans-serif; }
                    table { width: 100%; border-collapse: collapse; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
                    th { background: #f5f5f5; }
                    .text-start { text-align: right; }
                </style>
            </head>
            <body>
                ${title}
                ${dateInfo}
                ${tableClone.prop('outerHTML')}
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.print();
        printWindow.close();
    };
});
</script>
@endsection
