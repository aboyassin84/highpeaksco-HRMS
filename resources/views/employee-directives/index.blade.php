@extends('layouts.app')
@section('title', 'التوجيهات والمستندات')
@section('content')
<style>
    .dir-page { background: linear-gradient(180deg, #f4f7fb 0%, #ffffff 180px); }
    .dir-hero {
        background: linear-gradient(135deg, #0f3d6e 0%, #1d6f9c 48%, #0f766e 100%);
        color: #fff;
        border-radius: 0 0 22px 22px;
        padding: 28px 28px 32px;
        position: relative;
        overflow: hidden;
        margin: -1.25rem -1.25rem 1.5rem;
    }
    .dir-hero::before, .dir-hero::after {
        content: ""; position: absolute; border-radius: 50%; background: rgba(255,255,255,.08);
    }
    .dir-hero::before { width: 220px; height: 220px; top: -80px; left: -40px; }
    .dir-hero::after { width: 160px; height: 160px; bottom: -70px; right: 8%; }
    .dir-hero h4 { font-weight: 800; }
    .dir-stat {
        border: 0; border-radius: 18px; color: #fff; overflow: hidden; position: relative;
        box-shadow: 0 12px 24px rgba(15, 61, 110, .12);
    }
    .dir-stat::after { content: ""; position: absolute; inset: auto -18px -28px auto; width: 86px; height: 86px; border-radius: 50%; background: rgba(255,255,255,.14); }
    .dir-stat .icon { width: 46px; height: 46px; border-radius: 14px; background: rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; font-size: 1.15rem; }
    .dir-card { border: 0; border-radius: 18px; box-shadow: 0 10px 28px rgba(15,23,42,.06); overflow: visible; }
    .dir-card .card-header { background: linear-gradient(90deg, #f0f7ff, #e8fbf6); border: 0; padding: 14px 20px; font-weight: 700; color: #0f3d6e; }
    .dir-table thead th { background: #0f3d6e; color: #fff; font-weight: 600; white-space: nowrap; border: 0; padding: 12px 14px; }
    .dir-table tbody td { padding: 12px 14px; }
    .file-chip { display: inline-flex; align-items: center; gap: 6px; background: #e8f4ff; color: #0f3d6e; border-radius: 999px; padding: 4px 10px; font-size: .8rem; text-decoration: none; margin: 2px; border: 1px solid #cfe6fb; }
    .dir-save { background: linear-gradient(135deg, #0f766e, #0f3d6e); border: 0; height: 42px; font-weight: 700; }
    .dir-actions { display: flex; gap: 6px; justify-content: flex-end; }
    .btn-dir-edit { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; border: 0; border-radius: 10px; width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; }
    .btn-dir-edit:hover { color: #fff; }
    .btn-dir-del { background: #fff; color: #dc2626; border: 1px solid #fecaca; border-radius: 10px; width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; }
    .edit-file-card { border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; background: #fff; position: relative; height: 100%; }
    .edit-file-card img { width: 100%; height: 110px; object-fit: cover; display: block; }
    .edit-file-card .file-fallback { height: 110px; display: flex; align-items: center; justify-content: center; background: #f1f5f9; color: #0f3d6e; font-size: 1.6rem; }
    .edit-file-card .file-meta { padding: 8px 10px 10px; font-size: .78rem; color: #334155; }
    .edit-file-card .remove-file { position: absolute; top: 8px; left: 8px; width: 28px; height: 28px; border: 0; border-radius: 50%; background: #dc2626; color: #fff; display: inline-flex; align-items: center; justify-content: center; }
    .edit-file-card.is-removed { opacity: .4; filter: grayscale(1); }
    #editDirectiveModal .modal-content { border: 0; border-radius: 18px; overflow: hidden; }
    #editDirectiveModal .modal-header { background: linear-gradient(135deg, #0f3d6e, #0f766e); color: #fff; border: 0; }
    #editDirectiveModal .btn-close { filter: invert(1); }
    .select2-container { width: 100% !important; }
    .select2-dropdown { z-index: 99999 !important; }
    .select2-container--default .dir-select2-selection {
        height: 44px !important;
        border: 1px solid #cfe0ee !important;
        border-radius: 12px !important;
        background: #f8fbff !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 8px 0 4px !important;
    }
    .select2-container--default .dir-select2-selection .select2-selection__rendered {
        line-height: 42px !important;
        padding-right: 8px !important;
        color: #0f3d6e !important;
    }
    .select2-container--default .dir-select2-selection .select2-selection__arrow {
        height: 42px !important;
        left: 8px !important;
        right: auto !important;
    }
    .select2-container--default.select2-container--focus .dir-select2-selection,
    .select2-container--default.select2-container--open .dir-select2-selection {
        border-color: #0f766e !important;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, .12);
    }
    .dir-select2-dropdown {
        border: 0 !important;
        border-radius: 14px !important;
        overflow: hidden;
        box-shadow: 0 18px 40px rgba(15, 61, 110, .18) !important;
        margin-top: 6px;
    }
    .dir-select2-dropdown .select2-search--dropdown {
        padding: 10px;
        background: linear-gradient(90deg, #f0f7ff, #e8fbf6);
    }
    .dir-select2-dropdown .select2-search__field {
        border: 1px solid #cfe0ee !important;
        border-radius: 10px !important;
        padding: 8px 12px !important;
        font-family: Cairo, sans-serif;
    }
    .dir-select2-dropdown .select2-results__option {
        padding: 8px 12px;
    }
    .dir-select2-dropdown .select2-results__option--highlighted[aria-selected] {
        background: linear-gradient(135deg, #0f3d6e, #0f766e) !important;
    }
    .dir-opt {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        min-height: 32px;
    }
    .dir-opt-avatar {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: linear-gradient(135deg, #0f3d6e, #1d6f9c);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: .78rem;
        flex-shrink: 0;
    }
    .dir-opt-avatar.is-project { background: linear-gradient(135deg, #0f766e, #115e59); }
    .dir-opt-name { font-weight: 700; color: #0f3d6e; flex: 1; line-height: 1.3; }
    .dir-opt-job {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fdba74;
        border-radius: 999px;
        padding: 3px 10px;
        font-size: .75rem;
        font-weight: 800;
        letter-spacing: .2px;
        white-space: nowrap;
    }
    .dir-select2-dropdown .select2-results__option--highlighted .dir-opt-name { color: #fff; }
    .dir-select2-dropdown .select2-results__option--highlighted .dir-opt-avatar { background: rgba(255,255,255,.2); }
    .dir-select2-dropdown .select2-results__option--highlighted .dir-opt-job {
        background: rgba(255,255,255,.18);
        color: #ffedd5;
        border-color: rgba(255,255,255,.35);
    }
    .dir-select2-selection .dir-opt { min-height: 28px; }
    .dir-select2-selection .dir-opt-avatar { width: 26px; height: 26px; border-radius: 8px; font-size: .7rem; }
    .dir-select2-selection .dir-opt-job { padding: 1px 8px; font-size: .7rem; }
</style>

<div class="dir-page pb-4">
    <div class="dir-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:54px;height:54px;background:rgba(255,255,255,.16);">
                <i class="fas fa-folder-open fa-lg"></i>
            </div>
            <div>
                <h4 class="mb-1">التوجيهات والمستندات</h4>
                <div class="opacity-75 small">مستندات مرتبطة بالموظف والمشروع والشهر — تقرير طبي، موافقة زيادة راتب، وغيرها</div>
            </div>
        </div>
    </div>

    <div class="px-3 px-md-4">
        @include('partials.alerts')

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card dir-stat h-100" style="background: linear-gradient(135deg,#1d6f9c,#0f3d6e);">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div><div class="small opacity-75">التوجيهات</div><div class="fs-3 fw-bold">{{ $stats['directives'] }}</div></div>
                        <div class="icon"><i class="fas fa-clipboard-list"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dir-stat h-100" style="background: linear-gradient(135deg,#0f766e,#115e59);">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div><div class="small opacity-75">المستندات</div><div class="fs-3 fw-bold">{{ $stats['files'] }}</div></div>
                        <div class="icon"><i class="fas fa-file-arrow-up"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dir-stat h-100" style="background: linear-gradient(135deg,#7c3aed,#5b21b6);">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div><div class="small opacity-75">الموظفون</div><div class="fs-3 fw-bold">{{ $stats['employees'] }}</div></div>
                        <div class="icon"><i class="fas fa-users"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dir-stat h-100" style="background: linear-gradient(135deg,#d97706,#b45309);">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div><div class="small opacity-75">المشاريع</div><div class="fs-3 fw-bold">{{ $stats['projects'] }}</div></div>
                        <div class="icon"><i class="fas fa-building"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card dir-card mb-4">
            <div class="card-header"><i class="fas fa-cloud-arrow-up me-2 text-success"></i> رفع توجيه / مستند</div>
            <div class="card-body p-4">
                <form action="{{ route('employee-directives.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">المشروع</label>
                            <select name="project_id" id="directive_project_id" class="form-control select2" required>
                                <option value="">اختر المشروع</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الموظف</label>
                            <select name="employee_id" id="directive_employee_id" class="form-control select2" required>
                                <option value="">اختر الموظف</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">التاريخ</label>
                            <input type="date" name="document_date" class="form-control" value="{{ old('document_date', now()->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">التفاصيل</label>
                            <textarea name="details" class="form-control" rows="4" required placeholder="مثال: تقرير طبي يثبت غياب الموظف أسبوعين، أو موافقة الإدارة على زيادة المرتب">{{ old('details') }}</textarea>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">المستندات (يمكن اختيار أكثر من ملف)</label>
                            <input type="file" name="documents[]" class="form-control" multiple required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
                            <div class="form-text">PDF / Word / صور — الحد 10 ميجا لكل ملف</div>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary dir-save w-100"><i class="fas fa-check me-1"></i> حفظ</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card dir-card">
            <div class="card-header"><i class="fas fa-filter me-2 text-primary"></i> البحث والعرض</div>
            <div class="card-body p-4">
                <form method="GET" action="{{ route('employee-directives.index') }}" class="row g-3 align-items-end mb-4">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">الشهر</label>
                        <input type="month" name="month" class="form-control" value="{{ $month }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">المشروع</label>
                        <select name="project_id" id="filter_project_id" class="form-control select2">
                            <option value="">كل المشاريع</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" @selected((string) $selectedProject === (string) $project->id)>{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">الموظف</label>
                        <select name="employee_id" id="filter_employee_id" class="form-control select2">
                            <option value="">كل الموظفين</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" data-job-number="{{ $employee->job_number }}" @selected((string) $selectedEmployee === (string) $employee->id)>{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn dir-save text-white w-100">عرض النتائج</button>
                    </div>
                </form>

                <div class="table-responsive dir-table">
                    <table class="table table-hover align-middle mb-0 DataTable">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">التاريخ</th>
                                <th class="text-center">المشروع</th>
                                <th class="text-center">الموظف</th>
                                <th class="text-center">التفاصيل</th>
                                <th class="text-center">المستندات</th>
                                <th class="text-center">بواسطة</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($directives as $directive)
                                <tr>
                                    <td>{{ $directive->id }}</td>
                                    <td>{{ $directive->document_date?->format('Y-m-d') }}</td>
                                    <td>{{ $directive->project->name ?? '—' }}</td>
                                    <td>{{ $directive->employee->name ?? '—' }}</td>
                                    <td style="max-width:280px;">{{ $directive->details }}</td>
                                    <td>
                                        @foreach($directive->files as $file)
                                            <a class="file-chip" href="{{ $file->publicUrl() }}" target="_blank">
                                                <i class="fas fa-paperclip"></i>
                                                {{ $file->original_name ?: 'مستند' }}
                                            </a>
                                        @endforeach
                                    </td>
                                    <td>{{ $directive->createdBy->name ?? '—' }}</td>
                                    <td>
                                        <div class="dir-actions">
                                            <button type="button" class="btn-dir-edit js-edit-directive" title="تعديل" data-id="{{ $directive->id }}">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <form action="{{ route('employee-directives.destroy', $directive->id) }}" method="POST" onsubmit="return confirm('حذف هذا التوجيه وكل مستنداته؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn-dir-del" title="حذف"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editDirectiveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="editDirectiveForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-pen-to-square me-2"></i> تعديل التوجيه</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge rounded-pill text-bg-light px-3 py-2" id="editProjectBadge"></span>
                        <span class="badge rounded-pill text-bg-light px-3 py-2" id="editEmployeeBadge"></span>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">التاريخ</label>
                            <input type="date" name="document_date" id="editDocumentDate" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">إضافة مستندات</label>
                            <input type="file" name="documents[]" class="form-control" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">التفاصيل</label>
                            <textarea name="details" id="editDetails" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">المستندات الحالية</label>
                            <div class="row g-3" id="editFilesGrid"></div>
                            <div class="form-text mt-2">اضغط سلة المهملات لحذف مستند، ثم احفظ. يمكن إضافة ملفات جديدة أعلاه.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn dir-save text-white px-4">حفظ التعديل</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="application/json" id="directive-edit-data">@json($editPayload)</script>

<script>
(function bootDirectiveSelect2() {
    if (!window.jQuery || !jQuery.fn.select2) {
        window.addEventListener('load', bootDirectiveSelect2);
        return;
    }

    jQuery(function ($) {
        var employeesUrl = @json(route('employee-directives.project-employees'));

        function formatOption(state, type) {
            if (!state.id) {
                return state.text;
            }
            var job = $(state.element).attr('data-job-number') || '';
            var isProject = type === 'project';
            var $row = $('<span class="dir-opt"></span>');
            $row.append(
                $('<span class="dir-opt-avatar"></span>')
                    .toggleClass('is-project', isProject)
                    .append($('<i></i>').addClass(isProject ? 'fas fa-building' : 'fas fa-user'))
            );
            $row.append($('<span class="dir-opt-name"></span>').text(state.text));
            if (!isProject && job) {
                $row.append($('<span class="dir-opt-job"></span>').text(job));
            }
            return $row;
        }

        function initSelect2($el, placeholder, type) {
            if ($el.hasClass('select2-hidden-accessible')) {
                try { $el.select2('destroy'); } catch (e) {}
            }
            $el.select2({
                placeholder: placeholder,
                allowClear: true,
                width: '100%',
                dir: 'rtl',
                selectionCssClass: 'dir-select2-selection',
                dropdownCssClass: 'dir-select2-dropdown',
                templateResult: function (state) { return formatOption(state, type); },
                templateSelection: function (state) { return formatOption(state, type); },
                matcher: function (params, data) {
                    if ($.trim(params.term) === '') return data;
                    if (typeof data.text === 'undefined') return null;
                    var term = params.term.toString().toLowerCase();
                    var text = data.text.toString().toLowerCase();
                    var job = ($(data.element).attr('data-job-number') || '').toString().toLowerCase();
                    return (text.indexOf(term) > -1 || job.indexOf(term) > -1) ? data : null;
                },
                language: {
                    noResults: function () { return 'لا توجد نتائج'; },
                    searching: function () { return 'جاري البحث...'; }
                }
            });
        }

        function fillEmployees($select, projectId, firstLabel, selectedId) {
            if ($select.hasClass('select2-hidden-accessible')) {
                try { $select.select2('destroy'); } catch (e) {}
            }
            $select.empty().append(new Option(firstLabel, '', true, !selectedId));
            if (!projectId) {
                initSelect2($select, firstLabel, 'employee');
                return;
            }
            $.getJSON(employeesUrl, { project_id: projectId }).done(function (payload) {
                var rows = [];
                if (Array.isArray(payload)) rows = payload;
                else if (payload && Array.isArray(payload.data)) rows = payload.data;
                $select.empty().append(new Option(firstLabel, '', true, !selectedId));
                rows.forEach(function (emp) {
                    var isSel = selectedId && String(selectedId) === String(emp.id);
                    var option = new Option(emp.name, emp.id, isSel, isSel);
                    if (emp.job_number) {
                        option.setAttribute('data-job-number', emp.job_number);
                    }
                    $select.append(option);
                });
                initSelect2($select, firstLabel, 'employee');
            });
        }

        initSelect2($('#directive_project_id'), 'اختر المشروع', 'project');
        initSelect2($('#directive_employee_id'), 'اختر الموظف', 'employee');
        initSelect2($('#filter_project_id'), 'كل المشاريع', 'project');
        initSelect2($('#filter_employee_id'), 'كل الموظفين', 'employee');

        $('#directive_project_id').on('change', function () {
            fillEmployees($('#directive_employee_id'), this.value, 'اختر الموظف');
        });
        $('#filter_project_id').on('change', function () {
            fillEmployees($('#filter_employee_id'), this.value, 'كل الموظفين');
        });
    });
})();
</script>

<script>
window.addEventListener('load', function () {
    var editForm = document.getElementById('editDirectiveForm');
    var filesGrid = document.getElementById('editFilesGrid');
    if (!editForm || !filesGrid) return;

    var dataEl = document.getElementById('directive-edit-data');
    var payload = {};
    try { payload = JSON.parse(dataEl.textContent || '{}'); } catch (e) { payload = {}; }
    var updateBase = @json(url('employee-directives'));

    document.querySelectorAll('.js-edit-directive').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = payload[btn.getAttribute('data-id')] || {};
            var files = item.files || [];
            editForm.action = updateBase.replace(/\/$/, '') + '/' + item.id;
            document.getElementById('editDocumentDate').value = item.date || '';
            document.getElementById('editDetails').value = item.details || '';
            document.getElementById('editProjectBadge').textContent = item.project || '';
            document.getElementById('editEmployeeBadge').textContent = item.employee || '';
            filesGrid.innerHTML = '';
            if (!files.length) {
                filesGrid.innerHTML = '<div class="col-12 text-muted">لا توجد مستندات</div>';
            }
            files.forEach(function (file) {
                var isImage = (file.mime || '').indexOf('image/') === 0;
                var col = document.createElement('div');
                col.className = 'col-6 col-md-3';
                col.innerHTML =
                    '<div class="edit-file-card" data-file-id="' + file.id + '">' +
                        '<button type="button" class="remove-file" title="حذف المستند"><i class="fas fa-trash"></i></button>' +
                        (isImage
                            ? '<a href="' + file.url + '" target="_blank"><img src="' + file.url + '" alt=""></a>'
                            : '<a class="file-fallback" href="' + file.url + '" target="_blank"><i class="fas fa-file-lines"></i></a>') +
                        '<div class="file-meta text-truncate">' + (file.name || 'مستند') + '</div>' +
                    '</div>';
                filesGrid.appendChild(col);
            });
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editDirectiveModal')).show();
        });
    });

    filesGrid.addEventListener('click', function (e) {
        var btn = e.target.closest('.remove-file');
        if (!btn) return;
        var card = btn.closest('.edit-file-card');
        var fileId = card.getAttribute('data-file-id');
        var existing = editForm.querySelector('input[name="remove_files[]"][value="' + fileId + '"]');
        if (existing) {
            existing.remove();
            card.classList.remove('is-removed');
            btn.innerHTML = '<i class="fas fa-trash"></i>';
            return;
        }
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'remove_files[]';
        input.value = fileId;
        editForm.appendChild(input);
        card.classList.add('is-removed');
        btn.innerHTML = '<i class="fas fa-rotate-left"></i>';
    });

    document.getElementById('editDirectiveModal').addEventListener('hidden.bs.modal', function () {
        editForm.querySelectorAll('input[name="remove_files[]"]').forEach(function (el) { el.remove(); });
        editForm.querySelector('input[type="file"]').value = '';
    });
});
</script>
@endsection
