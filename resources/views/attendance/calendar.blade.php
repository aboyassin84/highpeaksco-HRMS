@extends('layouts.app')

@section('title', 'تقويم استكمال الحضور')

@section('content')
<div class="ac-page" dir="rtl">
    <header class="ac-hero">
        <div class="ac-hero-brand">
            <img src="{{ asset('img/color_logoo.jpg') }}" alt="{{ config('app.company_name') }}">
            <div>
                <h1>تقويم استكمال الحضور</h1>
                <p>سجّل الأيام الناقصة بعد اختيار المشروع والموظف والشهر</p>
            </div>
        </div>
        <div class="ac-legend">
            <em class="is-miss">ناقص</em>
            <em class="is-ok">مسجّل</em>
            <em class="is-off">إجازة / عطلة</em>
            <em class="is-pick">محدَّد</em>
        </div>
    </header>

    <form class="ac-filters" id="acFilters" onsubmit="return false;">
        <label>
            <span><i class="fas fa-project-diagram me-1"></i> تصفية حسب المشروع:</span>
            <select id="acProject" class="form-select select2" data-placeholder="الكل">
                <option value="">الكل</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span><i class="fas fa-user me-1"></i> تصفية حسب الموظف:</span>
            <select id="acEmployee" class="form-select select2" data-placeholder="اختر المشروع أولاً">
                <option value="">اختر المشروع أولاً</option>
            </select>
        </label>
        <label>الشهر
            <input type="month" id="acMonth" class="form-control" value="{{ $month }}">
        </label>
        <button type="button" id="acLoad" class="ac-btn">عرض التقويم</button>
    </form>

    <div id="acMeta" class="ac-meta" hidden></div>

    <aside class="ac-panel" id="acPanel" hidden>
        <div class="ac-panel-head">
            <div>
                <p>أداة التحديد</p>
                <h2>اختر الحالة ثم انقر الأيام الناقصة</h2>
            </div>
            <strong>المحدد: <span id="acPickedCount">0</span></strong>
        </div>
        <div class="ac-brushes" id="acBrushes">
            @foreach($statuses as $value => $label)
                <button type="button" class="ac-brush st-{{ $value }}" data-status="{{ $value }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="ac-summary" id="acSummary"></div>
        <div class="ac-row">
            <div class="ac-times" id="acTimes">
                <label>الحضور
                    <input type="time" id="acIn">
                </label>
                <label>الانصراف
                    <input type="time" id="acOut">
                </label>
            </div>
            <label class="ac-note">ملاحظة
                <input type="text" id="acNotes" class="form-control" placeholder="اختياري لكل الأيام المحددة">
            </label>
            <div class="ac-panel-actions">
                <button type="button" class="ac-ghost" id="acClear">إلغاء التحديد</button>
                <button type="button" class="ac-btn" id="acSave">حفظ الأيام المحددة</button>
            </div>
        </div>
        <p class="ac-hint">اختر الحالة ثم انقر الأيام الناقصة. انقر اليوم مرة أخرى لإلغاء تحديده، ثم احفظ مرة واحدة.</p>
    </aside>

    <div id="acCalendar" class="ac-cal" hidden></div>
    <p id="acEmpty" class="ac-empty">اختر المشروع والموظف والشهر ثم اضغط عرض التقويم.</p>
</div>

<style>
body:has(.ac-page) main.py-5{padding-top:4px;padding-bottom:12px}
body:has(.ac-page) main > .container.mt-4{
    max-width:100%!important;
    width:100%!important;
    padding-inline:10px!important;
    margin-top:0!important;
}
body:has(.ac-page) main > .container > .row{margin:0}
body:has(.ac-page) main > .container > .row > [class*="col-"]{padding:0}
.card:has(.ac-page){background:transparent;border:none;box-shadow:none;padding:0}
.ac-page{width:100%;max-width:none;margin:0;padding:0 0 20px}
.ac-hero{display:flex;justify-content:space-between;gap:12px;align-items:center;background:linear-gradient(135deg,#0f2744,#1e3a8a 58%,#c9a84c);color:#fff;border-radius:16px;padding:12px 16px;margin-bottom:10px}
.ac-hero-brand{display:flex;gap:10px;align-items:center;min-width:0}
.ac-hero-brand img{width:44px;height:44px;object-fit:contain;background:#fff;border-radius:10px;padding:4px;flex:0 0 auto}
.ac-hero h1{margin:0;font-size:1.2rem;line-height:1.3;white-space:nowrap}
.ac-hero p{margin:2px 0 0;color:rgba(255,255,255,.82);font-size:.82rem;line-height:1.4}
.ac-legend{display:flex;gap:6px;flex-wrap:nowrap;flex:0 0 auto}
.ac-legend em{font-style:normal;border-radius:999px;padding:4px 10px;font-size:.72rem;font-weight:800;background:rgba(255,255,255,.16);white-space:nowrap}
.ac-legend em.is-miss{background:#fb923c}
.ac-legend em.is-ok{background:#16a34a}
.ac-legend em.is-off{background:#6366f1}
.ac-legend em.is-pick{background:#2563eb}
.ac-filters{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1.4fr) 170px auto;gap:8px;background:#fff;border:1px solid #e6edf5;border-radius:14px;padding:10px 12px;margin-bottom:10px;align-items:end}
.ac-filters label{display:grid;gap:4px;font-size:.75rem;color:#64748b;font-weight:700;margin:0}
.ac-filters .select2-container{width:100%!important}
.ac-filters .form-control,.ac-filters .form-select{height:40px}
.ac-btn{background:#0f2744;color:#fff;border:0;border-radius:10px;padding:8px 14px;font-weight:800;height:40px;white-space:nowrap}
.ac-ghost{background:#e2e8f0;border:0;border-radius:10px;padding:8px 12px;font-weight:700;height:40px}
.ac-meta{background:#fff;border:1px solid #e6edf5;border-radius:12px;padding:8px 12px;margin-bottom:10px;display:flex;gap:12px;flex-wrap:wrap;align-items:center}
.ac-cal{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:6px;background:#fff;border:1px solid #e6edf5;border-radius:14px;padding:10px}
.ac-wd{text-align:center;color:#64748b;font-size:.75rem;font-weight:800;padding:2px}
.ac-day{min-height:78px;border:1px solid #e8eef5;border-radius:12px;padding:6px;background:#f8fafc;position:relative;user-select:none;-webkit-user-select:none}
.ac-day.out{opacity:.35;pointer-events:none}
.ac-day.is-miss{background:#fff7ed;border-color:#fdba74;cursor:pointer}
.ac-day.is-ok{background:#ecfdf5;border-color:#86efac}
.ac-day.is-off,.ac-day.is-friday{background:#eef2ff;border-color:#c7d2fe;cursor:not-allowed;pointer-events:none}
.ac-day.is-lock,.ac-day.is-hire{cursor:default}
.ac-day.is-future:not(.is-miss){cursor:default}
.ac-day.is-future.is-miss{cursor:pointer;background:#fff7ed;border-color:#fdba74}
.ac-day.pick-present{background:#dcfce7;border:2px solid #16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.25)}
.ac-day.pick-late{background:#ffedd5;border:2px solid #ea580c;box-shadow:0 0 0 3px rgba(234,88,12,.25)}
.ac-day.pick-early_leave{background:#fef3c7;border:2px solid #d97706;box-shadow:0 0 0 3px rgba(217,119,6,.25)}
.ac-day.pick-absent{background:#fee2e2;border:2px solid #dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.28)}
.ac-day.pick-leave{background:#fef9c3;border:2px solid #ca8a04;box-shadow:0 0 0 3px rgba(202,138,4,.25)}
.ac-day.pick-sick_leave{background:#e0f2fe;border:2px solid #0284c7;box-shadow:0 0 0 3px rgba(2,132,199,.25)}
.ac-day.pick-unpaid_leave{background:#e2e8f0;border:2px solid #475569;box-shadow:0 0 0 3px rgba(71,85,105,.2)}
.ac-day.pick-on_mission{background:#dbeafe;border:2px solid #2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.25)}
.ac-day b{display:block;font-size:1rem}
.ac-day small{display:block;margin-top:3px;font-size:.7rem;font-weight:700}
.ac-empty{background:#f8fafc;border-radius:12px;padding:14px;text-align:center;color:#64748b;margin:0}
.ac-panel{margin:0 0 10px;background:#fff;border:1px solid #e6edf5;border-radius:14px;padding:12px;display:grid;gap:8px}
.ac-panel-head{display:flex;justify-content:space-between;align-items:center;gap:10px}
.ac-panel-head p{margin:0;color:#0f766e;font-size:.72rem;font-weight:800}
.ac-panel-head h2{margin:0;font-size:.95rem}
.ac-panel-head strong{background:#0f2744;color:#fff;border-radius:999px;padding:4px 10px;font-size:.8rem}
.ac-brushes{display:flex;flex-wrap:wrap;gap:6px}
.ac-brush{border:1px solid #e2e8f0;background:#f8fafc;border-radius:999px;padding:6px 10px;font-weight:800;font-size:.78rem;cursor:pointer}
.ac-brush.is-on{color:#fff;border-color:transparent}
.ac-brush.st-present.is-on{background:#16a34a}
.ac-brush.st-late.is-on{background:#ea580c}
.ac-brush.st-early_leave.is-on{background:#d97706}
.ac-brush.st-absent.is-on{background:#dc2626}
.ac-brush.st-leave.is-on{background:#ca8a04}
.ac-brush.st-sick_leave.is-on{background:#0284c7}
.ac-brush.st-unpaid_leave.is-on{background:#475569}
.ac-brush.st-on_mission.is-on{background:#2563eb}
.ac-summary{display:flex;flex-wrap:wrap;gap:6px}
.ac-summary span{border-radius:999px;padding:4px 8px;font-size:.75rem;font-weight:800;background:#f1f5f9}
.ac-row{display:flex;flex-wrap:wrap;gap:8px;align-items:end}
.ac-note{flex:1 1 240px;min-width:180px}
.ac-times{flex:0 1 280px}
.ac-times{display:grid;grid-template-columns:1fr 1fr;gap:8px;background:#f8fafc;border:1px solid #e8eef5;border-radius:12px;padding:8px}
.ac-times[hidden]{display:none!important}
.ac-times label,.ac-note{display:grid;gap:4px;font-size:.75rem;font-weight:700;color:#475569;margin:0}
.ac-times input,.ac-note input{height:40px;border:1px solid #cfd8e3;border-radius:10px;padding:0 10px;text-align:center;font-weight:700}
.ac-panel-actions{display:flex;justify-content:flex-end;gap:6px;align-items:center}
.ac-hint{margin:0;color:#94a3b8;font-size:.75rem}
.hrms-swal-list{text-align:right;padding:0;margin:12px 0 0;list-style:none}
.hrms-swal-list li{background:#f8fafc;border:1px solid #e6edf5;border-radius:10px;padding:8px 12px;margin-bottom:6px;font-weight:700}
@media(max-width:1100px){
    .ac-hero{flex-wrap:wrap}
    .ac-hero h1{white-space:normal}
    .ac-legend{flex-wrap:wrap}
    .ac-filters{grid-template-columns:1fr}
    .ac-row{display:flex}
    .ac-panel-actions{justify-content:stretch}
    .ac-panel-actions .ac-btn,.ac-panel-actions .ac-ghost{flex:1}
}
@media(max-width:900px){.ac-cal{grid-template-columns:repeat(7,minmax(0,1fr))}.ac-day{min-height:64px;padding:5px}}
</style>

@endsection

@push('scripts')
<script>
(function () {
    var $ = jQuery;
    var csrf = document.querySelector('meta[name="csrf-token"]').content;
    var employeesUrl = @json(route('attendance.calendar.employees'));
    var dataUrl = @json(route('attendance.calendar.data'));
    var storeUrl = @json(route('attendance.calendar.store'));
    var canCreate = @json((bool) $canCreate);
    var selected = {};
    var brush = 'present';
    var lastData = null;
    var weekDays = ['سبت','أحد','إثنين','ثلاثاء','أربعاء','خميس','جمعة'];
    var statusLabels = @json($statuses);

    function bindSelect($el, placeholder) {
        if (window.hrmsSelect2) {
            window.hrmsSelect2($el, { placeholder: placeholder || 'الكل' });
            return;
        }
        if ($el.hasClass('select2-hidden-accessible')) {
            try { $el.select2('destroy'); } catch (e) {}
        }
        $el.select2({
            width: '100%',
            dir: 'rtl',
            placeholder: placeholder || 'الكل',
            allowClear: true,
            minimumResultsForSearch: 0,
            language: {
                noResults: function () { return 'لا توجد نتائج'; },
                searching: function () { return 'جاري البحث...'; }
            }
        });
    }
    bindSelect($('#acProject'), 'الكل');
    bindSelect($('#acEmployee'), 'اختر المشروع أولاً');

    $('#acProject').on('change', function () {
        var id = $(this).val();
        var $emp = $('#acEmployee');
        $emp.empty().append('<option value="">الكل</option>');
        if (!id) {
            $emp.find('option').first().text('اختر المشروع أولاً');
            bindSelect($emp, 'اختر المشروع أولاً');
            return;
        }
        bindSelect($emp, 'جاري التحميل...');
        $.getJSON(employeesUrl, { project_id: id })
            .done(function (res) {
                (res.employees || []).forEach(function (emp) {
                    var label = emp.job_number ? (emp.name + ' — ' + emp.job_number) : emp.name;
                    $emp.append($('<option>', { value: emp.id, text: label }));
                });
                bindSelect($emp, (res.employees || []).length ? 'اختر الموظف' : 'لا يوجد موظفون');
            })
            .fail(function () {
                bindSelect($emp, 'تعذر تحميل الموظفين');
            });
    });

    function needsTimes(status) {
        return ['present','late','early_leave'].indexOf(status) !== -1;
    }
    function paintClasses() {
        return 'pick-present pick-late pick-early_leave pick-absent pick-leave pick-sick_leave pick-unpaid_leave pick-on_mission';
    }
    function currentTimes() {
        var cin = document.getElementById('acIn').value;
        var cout = document.getElementById('acOut').value;
        if (cin && cout) return cin + '–' + cout;
        if (cin) return cin;
        return '';
    }
    function cellNote(status) {
        var label = statusLabels[status] || status;
        if (!needsTimes(status)) return label;
        var times = currentTimes();
        return times ? (label + ' · ' + times) : label;
    }
    function refreshSelectedNotes() {
        document.querySelectorAll('#acCalendar .ac-day[data-selectable="1"]').forEach(function (el) {
            var date = el.getAttribute('data-date');
            var note = el.querySelector('small');
            if (!note) return;
            if (selected[date]) note.textContent = cellNote(selected[date]);
        });
    }
    function setBrush(status) {
        brush = status;
        document.querySelectorAll('.ac-brush').forEach(function (btn) {
            btn.classList.toggle('is-on', btn.getAttribute('data-status') === status);
        });
        toggleTimes();
        refreshSelectedNotes();
    }
    function toggleTimes() {
        var show = needsTimes(brush) || Object.keys(selected).some(function (date) { return needsTimes(selected[date]); });
        document.getElementById('acTimes').hidden = !show;
    }
    document.querySelectorAll('.ac-brush').forEach(function (btn) {
        btn.addEventListener('click', function () { setBrush(btn.getAttribute('data-status')); });
    });
    setBrush('present');

    function renderCalendar(payload) {
        lastData = payload;
        selected = {};
        var cal = document.getElementById('acCalendar');
        var html = weekDays.map(function (d) { return '<div class="ac-wd">' + d + '</div>'; }).join('');
        payload.days.forEach(function (day) {
            var cls = 'ac-day';
            if (!day.in_month) cls += ' out';
            if (day.record) cls += ' is-ok';
            else if (day.approved_leave || day.holiday || day.weekly_off) cls += ' is-off';
            if (day.weekly_off) cls += ' is-friday';
            else if (day.missing) cls += ' is-miss';
            if (day.future) cls += ' is-future';
            if (day.before_hire) cls += ' is-hire';
            var note = '';
            if (day.record) note = day.record.status_label + (day.record.check_in ? ' · ' + day.record.check_in + (day.record.check_out ? '–' + day.record.check_out : '') : '');
            else if (day.approved_leave) note = 'إجازة معتمدة';
            else if (day.holiday) note = day.holiday;
            else if (day.weekly_off) note = 'عطلة أسبوعية';
            else if (day.before_hire) note = 'قبل التعيين';
            else if (day.future) note = 'قادم';
            else if (day.missing) note = 'بدون حضور';
            html += '<div class="' + cls + '" data-date="' + day.date + '" data-selectable="' + (day.selectable ? '1' : '0') + '">'
                + '<b>' + day.day + '</b><small>' + note + '</small></div>';
        });
        cal.innerHTML = html;
        cal.hidden = false;
        document.getElementById('acEmpty').hidden = true;
        var meta = document.getElementById('acMeta');
        meta.hidden = false;
        meta.innerHTML = '<strong>' + payload.employee.name + '</strong>'
            + '<span>' + (payload.employee.job_title || '') + '</span>'
            + (payload.shift ? '<span>الشيفت: ' + payload.shift.name + ' (' + payload.shift.start + (payload.shift.end ? ' – ' + payload.shift.end : '') + ')</span>' : '')
            + '<span>أيام ناقصة: ' + payload.missing_count + '</span>'
            + (payload.locked ? '<span style="color:#b91c1c">الشهر مقفل</span>' : '');
        if (payload.shift) {
            document.getElementById('acIn').value = payload.shift.start || '';
            document.getElementById('acOut').value = payload.shift.end || '';
        }
        document.getElementById('acPanel').hidden = payload.locked || !canCreate;
        updatePicked();
    }

    document.getElementById('acCalendar').addEventListener('pointerdown', function (e) {
        var cell = e.target.closest('.ac-day');
        if (!cell || cell.getAttribute('data-selectable') !== '1') return;
        if (cell.classList.contains('is-friday') || cell.classList.contains('is-off')) return;
        e.preventDefault();
        e.stopPropagation();
        var date = cell.getAttribute('data-date');
        var note = cell.querySelector('small');
        if (selected[date] === brush) {
            delete selected[date];
            cell.className = cell.className.replace(/\bpick-\S+/g, '').trim();
            if (note) note.textContent = cell.classList.contains('is-future') ? 'قادم' : 'بدون حضور';
        } else {
            selected[date] = brush;
            paintClasses().split(' ').forEach(function (cls) { cell.classList.remove(cls); });
            cell.classList.add('pick-' + brush);
            if (note) note.textContent = cellNote(brush);
        }
        updatePicked();
    });

    ['acIn', 'acOut'].forEach(function (id) {
        document.getElementById(id).addEventListener('input', refreshSelectedNotes);
        document.getElementById(id).addEventListener('change', refreshSelectedNotes);
    });

    function updatePicked() {
        var dates = Object.keys(selected);
        document.getElementById('acPickedCount').textContent = dates.length;
        var counts = {};
        dates.forEach(function (date) {
            counts[selected[date]] = (counts[selected[date]] || 0) + 1;
        });
        var box = document.getElementById('acSummary');
        box.innerHTML = dates.length
            ? Object.keys(counts).map(function (status) {
                return '<span class="pick-' + status + '">' + (statusLabels[status] || status) + ': ' + counts[status] + '</span>';
            }).join('')
            : '<span>لم يُحدد أي يوم بعد</span>';
        toggleTimes();
    }

    document.getElementById('acLoad').addEventListener('click', function () {
        var projectId = $('#acProject').val();
        var employeeId = $('#acEmployee').val();
        var month = document.getElementById('acMonth').value;
        if (!projectId || !employeeId || !month) {
            Swal.fire({ icon: 'warning', title: 'أكمل الاختيار', text: 'المشروع والموظف والشهر مطلوبة.' });
            return;
        }
        $.getJSON(dataUrl, { project_id: projectId, employee_id: employeeId, month: month })
            .done(renderCalendar)
            .fail(function () {
                Swal.fire({ icon: 'error', title: 'تعذر التحميل', text: 'تحقق من الصلاحية والبيانات.' });
            });
    });

    document.getElementById('acClear').addEventListener('click', function () {
        selected = {};
        document.querySelectorAll('#acCalendar .ac-day').forEach(function (el) {
            paintClasses().split(' ').forEach(function (cls) { el.classList.remove(cls); });
            if (el.getAttribute('data-selectable') === '1') {
                var note = el.querySelector('small');
                if (note) note.textContent = el.classList.contains('is-future') ? 'قادم' : 'بدون حضور';
            }
        });
        updatePicked();
    });

    document.getElementById('acSave').addEventListener('click', function () {
        if (!canCreate) {
            Swal.fire({ icon: 'error', title: 'غير مسموح', text: 'ليست لديك صلاحية إضافة الحضور.' });
            return;
        }
        var dates = Object.keys(selected);
        if (!dates.length) {
            Swal.fire({ icon: 'info', title: 'لا يوجد تحديد', text: 'اختر الحالة ثم انقر الأيام الناقصة.' });
            return;
        }
        var counts = {};
        dates.forEach(function (date) {
            counts[selected[date]] = (counts[selected[date]] || 0) + 1;
        });
        var cin = document.getElementById('acIn').value;
        var cout = document.getElementById('acOut').value;
        var payload = {
            project_id: $('#acProject').val(),
            employee_id: $('#acEmployee').val(),
            entries: dates.map(function (date) {
                return { date: date, status: selected[date] };
            }),
            check_in: cin || null,
            check_out: cout || null,
            notes: document.getElementById('acNotes').value || null
        };
        var futureCount = dates.filter(function (date) { return window.hrmsIsFutureDate && window.hrmsIsFutureDate(date); }).length;
        Swal.fire({
            title: 'تأكيد تسجيل الحضور',
            html: (futureCount ? '<p class="hrms-future-date-warn" style="display:block">' + window.hrmsFutureDateHint + '</p>' : '')
                + '<p>سيتم حفظ <b>' + dates.length + '</b> يوم لهذا الموظف.</p>'
                + '<ul class="hrms-swal-list">' + Object.keys(counts).map(function (status) {
                    var extra = needsTimes(status) && cin ? ' · ' + cin + (cout ? '–' + cout : '') : '';
                    return '<li>' + (statusLabels[status] || status) + extra + '<span style="float:left">' + counts[status] + '</span></li>';
                }).join('') + '</ul>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'تأكيد الحفظ',
            cancelButtonText: 'رجوع'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $.ajax({
                url: storeUrl,
                method: 'POST',
                data: payload,
                headers: { 'X-CSRF-TOKEN': csrf }
            }).done(function (res) {
                Swal.fire({ icon: res.success ? 'success' : 'warning', title: res.message, text: (res.errors || []).join('\n') });
                document.getElementById('acLoad').click();
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'تعذر الحفظ.';
                Swal.fire({ icon: 'error', title: 'لم يتم الحفظ', text: msg });
            });
        });
    });
})();
</script>
@endpush
