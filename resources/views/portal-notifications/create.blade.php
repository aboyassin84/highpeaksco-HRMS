@extends('layouts.app')

@section('title', 'إرسال إشعار للبوابة')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">

<style>
    .pn-page {
        overflow: visible !important;
    }

    .pn-page .card,
    .pn-page .card-body {
        overflow: visible !important;
    }

    .pn-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #0f766e 100%);
        color: #fff;
        border-radius: 16px;
        padding: 22px 24px;
        margin-bottom: 20px;
    }

    .pn-hero h4 {
        margin: 0;
        font-weight: 800;
    }

    .pn-hero p {
        margin: 8px 0 0;
        opacity: .85;
        font-size: .92rem;
    }

    .pn-box {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .06);
        margin-bottom: 16px;
        overflow: visible;
    }

    .pn-box-h {
        padding: 12px 16px;
        font-weight: 700;
        color: #fff;
        border-radius: 14px 14px 0 0;
        font-size: .95rem;
    }

    .pn-box-h.navy {
        background: #1e3a5f;
    }

    .pn-box-h.teal {
        background: #0f766e;
    }

    .pn-box-h.indigo {
        background: #4338ca;
    }

    .pn-box-b {
        padding: 16px;
        overflow: visible;
    }

    .pn-hint {
        color: #64748b;
        font-size: .82rem;
        margin-top: 8px;
    }

    .pn-count {
        background: #ecfeff;
        border: 1px solid #a5f3fc;
        color: #155e75;
        border-radius: 12px;
        padding: 12px 16px;
        font-weight: 700;
        text-align: center;
    }

    .ts-control {
        min-height: 48px !important;
        border-radius: 10px !important;
        border: 1px solid #ced4da !important;
        padding: 8px 12px !important;
        font-size: 15px !important;
    }

    .ts-control:focus-within {
        border-color: #0f766e !important;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, .12) !important;
    }

    .ts-control .item {
        background: #0f766e !important;
        color: #fff !important;
        border-radius: 6px !important;
        padding: 3px 10px !important;
        margin: 3px 4px !important;
    }

    .ts-dropdown {
        z-index: 9999 !important;
    }

    .ts-dropdown .option .emp-sub {
        display: block;
        font-size: 12px;
        color: #64748b;
    }

    .emp-code {
        color: #d97706 !important;
        font-weight: 800;
        margin-inline-start: 6px;
    }

    .ts-control .item .emp-code {
        color: #fde68a !important;
    }

    .form-control,
    .form-select {
        min-height: 48px;
    }

    textarea.form-control {
        min-height: 140px;
    }
</style>

<div class="pn-page">
    <div class="pn-hero d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4><i class="fas fa-bell me-2"></i>إرسال إشعار لبوابة الموظفين</h4>
            <p>يظهر في صندوق إشعارات كل موظف مطابق. الاختيار تراكمي: المشروع ثم القسم ثم موظف محدد.</p>
        </div>
        <a href="{{ route('portal-notifications.index') }}" class="btn btn-light">
            <i class="fas fa-list me-1"></i> سجل الإشعارات
        </a>
    </div>

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('portal-notifications.store') }}" id="portalNotifyForm">
        @csrf

        <div class="pn-box">
            <div class="pn-box-h navy"><i class="fas fa-pen me-2"></i>محتوى الإشعار</div>
            <div class="pn-box-b">
                <div class="mb-3">
                    <label class="form-label fw-bold">العنوان</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="عنوان يظهر للموظف" required>
                </div>
                <div>
                    <label class="form-label fw-bold">النص</label>
                    <textarea name="body" class="form-control" rows="5" placeholder="نص الإشعار" required>{{ old('body') }}</textarea>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="pn-box h-100">
                    <div class="pn-box-h navy"><i class="fas fa-building me-2"></i>المشاريع</div>
                    <div class="pn-box-b">
                        <select name="project_ids[]" id="project_ids" multiple>
                            @foreach($projects as $project)
                            <option value="{{ $project->id }}" @selected(collect(old('project_ids'))->contains($project->id))>{{ $project->name }}</option>
                            @endforeach
                        </select>
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-outline-primary btn-sm flex-fill" data-select-all="project_ids">الكل</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" data-clear="project_ids">إلغاء</button>
                        </div>
                        <div class="pn-hint">إن لم تختر مشروعاً تُستخدم كل مشاريعك.</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="pn-box h-100">
                    <div class="pn-box-h teal"><i class="fas fa-sitemap me-2"></i>الأقسام</div>
                    <div class="pn-box-b">
                        <select name="department_ids[]" id="department_ids" multiple>
                            @foreach($departments as $department)
                            <option value="{{ $department->id }}" @selected(collect(old('department_ids'))->contains($department->id))>{{ $department->name }}</option>
                            @endforeach
                        </select>
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-outline-primary btn-sm flex-fill" data-select-all="department_ids">الكل</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" data-clear="department_ids">إلغاء</button>
                        </div>
                        <div class="pn-hint">اختياري. يضيّق الإرسال داخل المشاريع المختارة.</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="pn-box h-100">
                    <div class="pn-box-h indigo"><i class="fas fa-users me-2"></i>موظفون محددون</div>
                    <div class="pn-box-b">
                        <select name="employee_ids[]" id="employee_ids" multiple></select>
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-outline-primary btn-sm flex-fill" data-select-all="employee_ids">الكل الظاهر</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" data-clear="employee_ids">إلغاء</button>
                        </div>
                        <div class="pn-hint">اختياري. إن لم تختر موظفاً يُرسل لكل المطابقين.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="pn-count mb-3" id="matchCount">جاري حساب المستهدفين...</div>

        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-success px-4" id="openSendModal">
                <i class="fas fa-paper-plane me-1"></i> إرسال الإشعار
            </button>
            <a href="{{ route('portal-notifications.index') }}" class="btn btn-outline-secondary">رجوع</a>
        </div>
    </form>
</div>

<div class="modal fade" id="confirmSendModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header text-white" style="background:linear-gradient(135deg,#0f172a,#0f766e);">
                <h5 class="modal-title fw-bold"><i class="fas fa-paper-plane me-2"></i>تأكيد الإرسال</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="text-muted mb-2">عدد الموظفين المتوقع وصول الإشعار إليهم</div>
                <div id="modalCount" style="font-size:3rem;font-weight:800;color:#0f766e;line-height:1;">0</div>
                <div class="mt-3" id="modalHint" style="color:#64748b;"></div>
                <div class="mt-3 fw-bold" id="modalTitle"></div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">تراجع</button>
                <button type="button" class="btn btn-success px-4" id="confirmSendBtn">تأكيد الإرسال</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const employees = @json($employeesJson);
        const oldEmployees = @json($oldEmployeeIds);

        const tsOptions = {
            plugins: ['remove_button'],
            maxItems: null,
            create: false,
            persist: false,
            hideSelected: true,
            closeAfterSelect: false,
            dropdownParent: 'body',
            render: {
                no_results: function() {
                    return '<div class="no-results p-2">لا توجد نتائج</div>';
                }
            }
        };

        const projectTs = new TomSelect('#project_ids', Object.assign({}, tsOptions, {
            placeholder: 'ابحث واختر المشاريع...'
        }));
        const departmentTs = new TomSelect('#department_ids', Object.assign({}, tsOptions, {
            placeholder: 'ابحث واختر الأقسام...'
        }));
        const employeeTs = new TomSelect('#employee_ids', Object.assign({}, tsOptions, {
            placeholder: 'ابحث واختر موظفاً...',
            valueField: 'id',
            labelField: 'name',
            searchField: ['name', 'job_number', 'project_name', 'department_name', 'job_title'],
            render: {
                option: function(data, escape) {
                    const code = data.job_number ? '<span class="emp-code">' + escape(data.job_number) + '</span>' : '';
                    return '<div><strong>' + escape(data.name) + '</strong>' + code + '<span class="emp-sub">' +
                        escape([data.project_name, data.department_name, data.job_title].filter(Boolean).join(' • ')) +
                        '</span></div>';
                },
                item: function(data, escape) {
                    const code = data.job_number ? ' <span class="emp-code">' + escape(data.job_number) + '</span>' : '';
                    return '<div>' + escape(data.name) + code + '</div>';
                },
                no_results: function() {
                    return '<div class="no-results p-2">لا توجد نتائج</div>';
                }
            }
        }));

        function selectedProjects() {
            return projectTs.getValue();
        }

        function selectedDepartments() {
            return departmentTs.getValue();
        }

        function matchingEmployees() {
            const p = selectedProjects();
            const d = selectedDepartments();
            return employees.filter(function(e) {
                const okP = !p.length || p.includes(e.project_id);
                const okD = !d.length || d.includes(e.department_id);
                return okP && okD;
            });
        }

        function updateCount() {
            const matched = matchingEmployees();
            const chosen = employeeTs.getValue();
            const target = chosen.length ? chosen.length : matched.length;
            document.getElementById('matchCount').textContent =
                'سيصل الإشعار إلى ' + target + ' موظف' + (chosen.length ? ' (اختيار محدد)' : ' (حسب المشاريع والأقسام)');
        }

        function refreshEmployees(keepIds) {
            const matched = matchingEmployees();
            const keep = keepIds || employeeTs.getValue();
            employeeTs.clearOptions();
            matched.forEach(function(e) {
                employeeTs.addOption(e);
            });
            const validKeep = keep.filter(function(id) {
                return matched.some(function(e) {
                    return e.id === String(id);
                });
            });
            employeeTs.setValue(validKeep, true);
            employeeTs.refreshOptions(false);
            updateCount();
        }

        projectTs.on('change', function() {
            refreshEmployees();
        });
        departmentTs.on('change', function() {
            refreshEmployees();
        });
        employeeTs.on('change', updateCount);

        document.querySelectorAll('[data-select-all]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = btn.getAttribute('data-select-all');
                const ts = id === 'project_ids' ? projectTs : (id === 'department_ids' ? departmentTs : employeeTs);
                const values = Object.keys(ts.options);
                ts.setValue(values);
            });
        });
        document.querySelectorAll('[data-clear]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = btn.getAttribute('data-clear');
                const ts = id === 'project_ids' ? projectTs : (id === 'department_ids' ? departmentTs : employeeTs);
                ts.clear();
            });
        });

        refreshEmployees(oldEmployees);

        const form = document.getElementById('portalNotifyForm');
        const modalEl = document.getElementById('confirmSendModal');
        const modal = new bootstrap.Modal(modalEl);
        let submitting = false;

        function currentTargetCount() {
            const matched = matchingEmployees();
            const chosen = employeeTs.getValue();
            return chosen.length ? chosen.length : matched.length;
        }

        document.getElementById('openSendModal').addEventListener('click', function() {
            if (!form.reportValidity()) {
                return;
            }
            const target = currentTargetCount();
            if (!target) {
                alert('لا يوجد موظفون مطابقون للاختيار.');
                return;
            }
            const chosen = employeeTs.getValue();
            document.getElementById('modalCount').textContent = target;
            document.getElementById('modalHint').textContent = chosen.length
                ? 'تم تحديد موظفين بعينهم.'
                : 'حسب المشاريع والأقسام المختارة (أو كل مشاريعك إن لم يُختر مشروع).';
            document.getElementById('modalTitle').textContent = form.querySelector('[name="title"]').value;
            modal.show();
        });

        document.getElementById('confirmSendBtn').addEventListener('click', function() {
            if (submitting) {
                return;
            }
            submitting = true;
            this.disabled = true;
            this.textContent = 'جاري الإرسال...';
            form.submit();
        });
    });
</script>
@endsection