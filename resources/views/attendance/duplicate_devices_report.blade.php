@extends('layouts.app')
@section('title', 'تقرير البصمات من أجهزة مختلفة')

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
    /* ===== Tom Select ===== */
    .ts-wrapper { direction: rtl; width: 100%; }
    .ts-wrapper .ts-control {
        min-height: 42px; border-radius: 8px; border: 1px solid #ced4da;
        padding: 6px 12px; font-size: 14px; background: #fff; color: #212529;
    }
    .ts-wrapper.focus .ts-control {
        border-color: #36b9cc; box-shadow: 0 0 0 .2rem rgba(54,185,204,.25);
    }
    .ts-wrapper .ts-dropdown {
        border-radius: 8px; border: 1px solid #ced4da;
        box-shadow: 0 6px 18px rgba(0,0,0,.15);
        z-index: 99999; direction: rtl; text-align: right; color: #212529;
    }
    .ts-wrapper .ts-dropdown .option { padding: 8px 12px; cursor: pointer; }
    .ts-wrapper .ts-dropdown .option.active,
    .ts-wrapper .ts-dropdown .option:hover { background: #36b9cc; color: #fff; }
    .ts-wrapper .ts-dropdown .option.selected { background: #0d6efd; color: #fff; font-weight: bold; }
    .ts-wrapper.multi .ts-control .item {
        background: #0d6efd; color: #fff; border-radius: 6px;
        padding: 3px 8px; margin: 2px; font-size: 12px;
    }
    .ts-wrapper.multi .ts-control .item .remove {
        color: #fff; margin-right: 6px; border: none; padding: 0 4px;
    }

    /* ===== البحث ===== */
    .search-bar {
        background: #f8f9fa; border: 1px solid #e3e6ea; border-radius: 10px; padding: 12px 14px;
    }
    #resultCount { font-size: 13px; }

    /* ===== Modal التفاصيل ===== */
    .day-details-table th { background: #1f2d3d; color: #fff; font-size: 12px; }
    .day-details-table td { font-size: 13px; vertical-align: middle; }
    .device-badge {
        display: inline-block; background: #6c757d; color: #fff;
        padding: 2px 8px; border-radius: 4px; font-size: 11px;
        font-family: monospace; margin: 2px;
    }

    /* ===== شارات عدد الأيام ===== */
    .days-badge {
        display: inline-block; padding: 3px 12px; border-radius: 12px;
        font-weight: bold; font-size: 14px;
    }
    .days-badge.badge-high { background: #b00020; color: #fff; }
    .days-badge.badge-mid  { background: #b26a00; color: #fff; }
    .days-badge.badge-low  { background: #0b4fb3; color: #fff; }

    .details-btn {
        background: transparent; border: 1px solid #0d6efd; color: #0d6efd;
        border-radius: 6px; padding: 2px 10px; font-size: 12px;
        transition: all .2s;
    }
    .details-btn:hover { background: #0d6efd; color: #fff; }
</style>

@section('content')
@php
    $selectedDepartments = $selectedDepartments ?? [];
    $selectedMonths      = $selectedMonths ?? [];
    $projectName         = optional($projects->firstWhere('id', $selectedProjectId))->name;
@endphp

<div class="container-fluid">
    <div class="card shadow-lg border-0 rounded-lg">

        {{-- ===== الهيدر ===== --}}
        <div class="alert bg-dark text-white text-center rounded-top py-4 position-relative mb-0">
            <h4 class="mb-0"><i class="fas fa-fingerprint me-2"></i>تقرير البصمات من أجهزة مختلفة</h4>
            <button type="button" class="btn btn-secondary position-absolute end-0 top-50 translate-middle-y me-3"
                    onclick="printReport()">
                <i class="fas fa-print me-1"></i> طباعة
            </button>
        </div>

        <div class="card-body">

            {{-- ===== الفلاتر ===== --}}
            <form method="GET" action="{{ route('attendances.duplicate-devices-report') }}" id="filterForm">
                <div class="row g-3 mb-4 p-3 rounded-3"
                     style="background: linear-gradient(to right, #36b9cc, #258391); color:#fff;">

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-white">
                            <i class="fas fa-project-diagram me-1"></i> المشروع
                        </label>
                        <select name="project_id" id="project_id" data-pr-select required>
                            <option value="">اختر المشروع</option>
                            @foreach($projects as $p)
                                <option value="{{ $p->id }}" {{ $selectedProjectId == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-white">
                            <i class="fas fa-building me-1"></i> الأقسام (اختيار متعدد)
                        </label>
                        <select name="departments[]" id="departments" data-pr-select
                                data-placeholder="كل الأقسام (أو اختر قسم أو أكثر)" multiple>
                            <option value="operational_only"
                                {{ in_array('operational_only', $selectedDepartments) ? 'selected' : '' }}>
                                ⭐ القوة التشغيلية و العمالة فقط
                            </option>
                            <option value="except_operational"
                                {{ in_array('except_operational', $selectedDepartments) ? 'selected' : '' }}>
                                ⭐ كل الأقسام ما عدا التشغيلية
                            </option>
                            <option disabled>────────── أقسام محددة ──────────</option>
                            @foreach($departments as $dept)
                                <option value="dept_{{ $dept->id }}"
                                    {{ in_array('dept_'.$dept->id, $selectedDepartments) ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        <small style="color:#fff;opacity:.9;">اتركه فارغاً لعرض كل الأقسام</small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold text-white">
                            <i class="fas fa-calendar-alt me-1"></i> الأشهر (اختيار متعدد)
                        </label>
                        <select name="months[]" id="months" data-pr-select
                                data-placeholder="اختر شهر أو أكثر" multiple>
                            @foreach($availableMonths as $m)
                                <option value="{{ $m['value'] }}"
                                    {{ in_array($m['value'], $selectedMonths) ? 'selected' : '' }}>
                                    {{ $m['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-warning w-100 fw-bold">
                            <i class="fas fa-search me-1"></i> عرض التقرير
                        </button>
                    </div>
                </div>
            </form>

            {{-- ===== التقرير ===== --}}
            @if(!empty($reportData))

                @php
                    $totalWithDuplicates = count($reportData);
                    $totalDays   = collect($reportData)->sum('total_days');
                    $totalEvents = collect($reportData)->sum('total_events');
                @endphp

                {{-- ملخص سريع --}}
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <div class="alert alert-danger mb-0 text-center py-2">
                            <small>عدد الموظفين</small>
                            <h4 class="mb-0">{{ $totalWithDuplicates }}</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert alert-warning mb-0 text-center py-2">
                            <small>مجموع الأيام المكررة</small>
                            <h4 class="mb-0">{{ $totalDays }}</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="alert alert-info mb-0 text-center py-2">
                            <small>مجموع البصمات</small>
                            <h4 class="mb-0">{{ $totalEvents }}</h4>
                        </div>
                    </div>
                </div>

                {{-- بحث --}}
                <div class="search-bar mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" id="employeeSearch" class="form-control"
                                       placeholder="ابحث بالاسم أو الرقم الوظيفي أو القسم..." autocomplete="off">
                                <button type="button" class="btn btn-outline-secondary" id="clearSearch">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span id="resultCount" class="badge bg-dark px-3 py-2"></span>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle" id="reportTable">
                        <thead class="table-dark">
                            <tr>
                                <th rowspan="2" class="align-middle">#</th>
                                <th rowspan="2" class="align-middle">اسم الموظف</th>
                                <th rowspan="2" class="align-middle">القسم</th>
                                @foreach($selectedMonths as $m)
                                    @php $mLabel = \Carbon\Carbon::createFromFormat('Y-m',$m)->translatedFormat('F Y'); @endphp
                                    <th colspan="2" class="bg-primary">{{ $mLabel }}</th>
                                @endforeach
                                <th colspan="2" class="bg-success">الإجمالي</th>
                                <th rowspan="2" class="align-middle">التفاصيل</th>
                            </tr>
                            <tr>
                                @foreach($selectedMonths as $m)
                                    <th class="small bg-secondary">أيام مكررة</th>
                                    <th class="small bg-secondary">عدد البصمات</th>
                                @endforeach
                                <th class="small bg-success">أيام مكررة</th>
                                <th class="small bg-success">عدد البصمات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($reportData as $index => $row)
                                <tr class="emp-row">
                                    <td class="row-num">{{ $index + 1 }}</td>
                                    <td class="text-start emp-cell">
                                        <div class="fw-bold emp-name">{{ $row['name'] }}</div>
                                        <small class="text-primary emp-job" style="font-size: 11px;">
                                            <i class="fas fa-id-badge me-1"></i><span class="job-text">{{ $row['job_number'] }}</span>
                                        </small>
                                    </td>
                                    <td class="emp-dept"><small>{{ $row['department_name'] }}</small></td>

                                    @foreach($selectedMonths as $m)
                                        @php $mData = $row['months'][$m] ?? ['days'=>0,'events'=>0]; @endphp
                                        <td class="{{ $mData['days'] > 0 ? 'text-danger fw-bold' : '' }}">
                                            {{ $mData['days'] ?: '-' }}
                                        </td>
                                        <td class="{{ $mData['events'] > 0 ? 'text-warning fw-bold' : '' }}">
                                            {{ $mData['events'] ?: '-' }}
                                        </td>
                                    @endforeach

                                    <td>
                                        @php
                                            $cls = $row['total_days'] >= 5 ? 'badge-high'
                                                 : ($row['total_days'] >= 2 ? 'badge-mid' : 'badge-low');
                                        @endphp
                                        <span class="days-badge {{ $cls }}">{{ $row['total_days'] }}</span>
                                    </td>
                                    <td class="fw-bold text-warning">{{ $row['total_events'] }}</td>
                                    <td>
                                        <button type="button" class="details-btn"
                                                onclick="showDetails({{ $row['id'] }})">
                                            <i class="fas fa-eye me-1"></i> عرض
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="noResultsRow" class="d-none">
                                <td colspan="{{ 3 + (count($selectedMonths) * 2) + 3 }}" class="text-muted py-4">
                                    <i class="fas fa-user-slash me-1"></i> لا يوجد موظف مطابق للبحث
                                </td>
                            </tr>
                        </tbody>

                        <tfoot class="table-secondary fw-bold">
                            <tr id="totalsRow">
                                <td colspan="3" id="totalsLabel">الإجمالي العام</td>
                                @foreach($selectedMonths as $m)
                                    <td>{{ collect($reportData)->sum(fn($r) => $r['months'][$m]['days'] ?? 0) }}</td>
                                    <td>{{ collect($reportData)->sum(fn($r) => $r['months'][$m]['events'] ?? 0) }}</td>
                                @endforeach
                                <td>{{ $totalDays }}</td>
                                <td>{{ $totalEvents }}</td>
                                <td>—</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            @else
                <div class="alert alert-success text-center">
                    <i class="fas fa-check-circle me-1"></i>
                    لا يوجد أي موظف بصم من أجهزة مختلفة خلال الفترة المختارة
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ===== Modal التفاصيل ===== --}}
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="fas fa-fingerprint me-2"></i>تفاصيل البصمات من أجهزة مختلفة</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsBody"></div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<script>
/* ======================= بيانات التفاصيل ======================= */
var reportDataMap = @json(collect($reportData)->keyBy('id'));

/* ======================= Tom Select ======================= */
(function () {
    function cleanAndInit(selectEl) {
        try {
            if (selectEl.tomselect) selectEl.tomselect.destroy();
            if (window.jQuery && jQuery.fn && jQuery.fn.select2 &&
                jQuery(selectEl).hasClass('select2-hidden-accessible')) {
                jQuery(selectEl).select2('destroy');
            }
            var sib = selectEl.nextElementSibling;
            while (sib && (sib.classList.contains('ts-wrapper') ||
                           sib.classList.contains('select2') ||
                           sib.classList.contains('select2-container'))) {
                var rm = sib;
                sib = sib.nextElementSibling;
                rm.remove();
            }
            selectEl.classList.remove('tomselected', 'ts-hidden-accessible');
            selectEl.removeAttribute('style');

            new window.TomSelect(selectEl, {
                create: false,
                allowEmptyOption: true,
                placeholder: selectEl.dataset.placeholder || 'اختر...',
                maxItems: selectEl.multiple ? null : 1,
                plugins: selectEl.multiple ? ['remove_button', 'clear_button'] : [],
                hideSelected: false,
                closeAfterSelect: !selectEl.multiple
            });
            selectEl.dataset.prReady = '1';
        } catch (e) { console.error(e); }
    }

    function initSelects() {
        if (!window.TomSelect) return;
        document.querySelectorAll('select[data-pr-select]').forEach(function (el) {
            var wrappers = el.parentElement.querySelectorAll('.ts-wrapper, .select2-container').length;
            if (el.dataset.prReady === '1' && el.tomselect && wrappers === 1) return;
            cleanAndInit(el);
        });
    }
    window.addEventListener('load', function () {
        setTimeout(initSelects, 300);
        setTimeout(initSelects, 900);
    });
})();

/* ======================= البحث ======================= */
(function () {
    var input = document.getElementById('employeeSearch');
    var table = document.getElementById('reportTable');
    if (!input || !table) return;

    var clearBtn = document.getElementById('clearSearch');
    var counter  = document.getElementById('resultCount');
    var noRow    = document.getElementById('noResultsRow');
    var rows     = Array.prototype.slice.call(table.querySelectorAll('tbody tr.emp-row'));
    var footCells = Array.prototype.slice.call(table.querySelectorAll('#totalsRow td')).slice(1);
    var totalsLabel = document.getElementById('totalsLabel');
    var total = rows.length;

    function norm(s) {
        return (s || '').toString().toLowerCase()
            .replace(/[\u064B-\u065F\u0670\u0640]/g, '')
            .replace(/[أإآٱ]/g, 'ا').replace(/ى/g, 'ي').replace(/ة/g, 'ه')
            .replace(/\s+/g, ' ').trim();
    }

    rows.forEach(function (r) {
        r._hay = norm(
            r.querySelector('.emp-name').textContent + ' ' +
            r.querySelector('.job-text').textContent + ' ' +
            r.querySelector('.emp-dept').textContent
        );
    });

    function recalcTotals(visible) {
        footCells.forEach(function (cell, k) {
            var colIndex = k + 3;
            var sum = 0;
            visible.forEach(function (r) {
                var v = parseInt(r.children[colIndex].textContent, 10);
                sum += isNaN(v) ? 0 : v;
            });
            cell.textContent = sum;
        });
    }

    function applyFilter() {
        var q = norm(input.value);
        var tokens = q ? q.split(' ') : [];
        var visible = [];
        rows.forEach(function (r) {
            var ok = tokens.every(function (t) { return r._hay.indexOf(t) !== -1; });
            r.classList.toggle('d-none', !ok);
            if (ok) visible.push(r);
        });
        visible.forEach(function (r, i) { r.querySelector('.row-num').textContent = i + 1; });
        noRow.classList.toggle('d-none', visible.length !== 0);
        counter.textContent = 'عرض ' + visible.length + ' من ' + total + ' موظف';
        totalsLabel.textContent = q ? 'إجمالي النتائج المعروضة' : 'الإجمالي العام';
        recalcTotals(visible);
    }

    var timer;
    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(applyFilter, 120);
    });
    clearBtn.addEventListener('click', function () { input.value = ''; applyFilter(); input.focus(); });
    input.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
    applyFilter();
})();

/* ======================= Modal التفاصيل ======================= */
function showDetails(employeeId) {
    var data = reportDataMap[employeeId];
    if (!data) { alert('لا توجد تفاصيل'); return; }

    var html = '<div class="mb-3">' +
        '<h5 class="text-primary">' + data.name +
        ' <small class="text-muted">(' + data.job_number + ')</small></h5>' +
        '<p class="mb-0 text-muted small">' + data.department_name + ' — ' +
        '<strong class="text-danger">' + data.total_days + '</strong> يوم مكرر، ' +
        '<strong class="text-warning">' + data.total_events + '</strong> بصمة</p>' +
        '</div>';

    html += '<div class="accordion" id="detailsAccordion">';
    data.details.forEach(function (day, idx) {
        var collapseId = 'day-' + idx;
        html +=
            '<div class="accordion-item mb-2">' +
                '<h2 class="accordion-header">' +
                    '<button class="accordion-button ' + (idx === 0 ? '' : 'collapsed') + '" type="button" ' +
                            'data-bs-toggle="collapse" data-bs-target="#' + collapseId + '">' +
                        '<i class="fas fa-calendar-day me-2 text-primary"></i>' +
                        '<strong>' + day.date_human + '</strong>' +
                        '<span class="badge bg-secondary ms-2">' + day.day_name + '</span>' +
                        '<span class="badge bg-danger ms-2">' + day.device_count + ' أجهزة</span>' +
                        '<span class="badge bg-warning ms-2">' + day.events_count + ' بصمة</span>' +
                    '</button>' +
                '</h2>' +
                '<div id="' + collapseId + '" class="accordion-collapse collapse ' + (idx === 0 ? 'show' : '') + '" ' +
                     'data-bs-parent="#detailsAccordion">' +
                    '<div class="accordion-body p-0">' +
                        '<div class="mb-2 p-2 bg-light">' +
                            '<small class="text-muted">الأجهزة:</small> ' +
                            day.devices.map(function (d) {
                                return '<span class="device-badge"><i class="fas fa-microchip me-1"></i>' + d + '</span>';
                            }).join('') +
                        '</div>' +
                        '<table class="table table-sm table-bordered mb-0 day-details-table">' +
                            '<thead><tr>' +
                                '<th>الوقت</th><th>الجهاز</th><th>النوع</th><th>الحالة</th><th>الملاحظة</th>' +
                            '</tr></thead>' +
                            '<tbody>' +
                            day.events.map(function (e) {
                                return '<tr>' +
                                    '<td><strong>' + e.time + '</strong></td>' +
                                    '<td><span class="device-badge">' + e.device + '</span></td>' +
                                    '<td>' + e.action + '</td>' +
                                    '<td>' + e.status + '</td>' +
                                    '<td class="text-start small text-muted">' + (e.error || '—') + '</td>' +
                                '</tr>';
                            }).join('') +
                            '</tbody>' +
                        '</table>' +
                    '</div>' +
                '</div>' +
            '</div>';
    });
    html += '</div>';

    document.getElementById('detailsBody').innerHTML = html;
    new bootstrap.Modal(document.getElementById('detailsModal')).show();
}

/* ======================= الطباعة ======================= */
function printReport() {
    var table = document.querySelector('#reportTable');
    if (!table) { alert('لا توجد بيانات للطباعة'); return; }

    var companyAr = @json(config('app.company_name'));
    var companyEn = @json(config('app.company_name_EN'));
    var projectName = @json($projectName);

    function selectedTexts(id) {
        var el = document.getElementById(id);
        return el ? Array.prototype.map.call(el.selectedOptions, function (o) { return o.text.trim(); }) : [];
    }
    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
        });
    }

    var depts  = selectedTexts('departments');
    var months = selectedTexts('months');
    var search = (document.getElementById('employeeSearch') || {}).value || '';

    // نسخة من الجدول
    var clone = table.cloneNode(true);
    clone.removeAttribute('id');
    clone.className = 'print-table';
    clone.querySelectorAll('tr.d-none').forEach(function (r) { r.remove(); });

    // إزالة عمود التفاصيل
    clone.querySelectorAll('tr').forEach(function (row) {
        var cells = row.children;
        if (cells.length > 0) {
            var last = cells[cells.length - 1];
            if (last.textContent.trim() === 'التفاصيل' ||
                last.querySelector('.details-btn')) {
                last.remove();
            }
        }
    });

    // إزالة أزرار التفاصيل من الصفوف
    clone.querySelectorAll('.details-btn').forEach(function (b) {
        b.closest('td').innerHTML = '—';
    });

    var count = clone.querySelectorAll('tbody tr.emp-row').length;
    var now = new Date();
    var printedAt = now.toLocaleDateString('en-GB') + ' - ' +
                    now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });

    var html =
        '<div class="pr-header">' +
            '<div class="pr-company">' +
                '<div class="pr-company-ar">' + esc(companyAr || '') + '</div>' +
                '<div class="pr-company-en">' + esc(companyEn || '') + '</div>' +
            '</div>' +
            '<div class="pr-title">' +
                '<h1>تقرير البصمات من أجهزة مختلفة</h1>' +
                '<div class="pr-sub">الموظفون الذين بصموا أكثر من مرة من جهازين مختلفين</div>' +
            '</div>' +
            '<div class="pr-date">' +
                '<div>تاريخ الطباعة</div><strong>' + printedAt + '</strong>' +
            '</div>' +
        '</div>' +

        '<table class="pr-meta"><tr>' +
            '<td><span>المشروع</span><b>' + esc(projectName || '—') + '</b></td>' +
            '<td><span>الأقسام</span><b>' + esc(depts.length ? depts.join(' ، ') : 'كل الأقسام') + '</b></td>' +
            '<td><span>الأشهر</span><b>' + esc(months.length ? months.join(' ، ') : '—') + '</b></td>' +
            '<td><span>عدد الموظفين</span><b>' + count + '</b></td>' +
            (search ? '<td><span>بحث</span><b>' + esc(search) + '</b></td>' : '') +
        '</tr></table>' +

        clone.outerHTML +

        '<div class="pr-signs">' +
            '<div><span>إعداد</span><i></i></div>' +
            '<div><span>مراجعة</span><i></i></div>' +
            '<div><span>اعتماد</span><i></i></div>' +
        '</div>';

    var area = document.createElement('div');
    area.id = 'printArea';
    area.innerHTML = html;
    document.body.appendChild(area);
    window.print();
    document.body.removeChild(area);
}
</script>

<style>
    #printArea { display: none; }

    @media print {
        @page { size: A4 landscape; margin: 10mm 8mm 12mm 8mm; }

        html, body { background: #fff !important; margin: 0 !important; padding: 0 !important; font-size: 10px; }
        body > *:not(#printArea) { display: none !important; }

        #printArea {
            display: block !important; direction: rtl;
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            color: #111; line-height: 1.4;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        #printArea * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .pr-header {
            display: flex; align-items: center; justify-content: space-between;
            gap: 4mm; border-bottom: 3px double #1f2d3d;
            padding-bottom: 4mm; margin-bottom: 4mm;
        }
        .pr-company { width: 30%; text-align: right; line-height: 1.3; }
        .pr-company-ar { font-size: 16px; font-weight: 800; color: #1f2d3d; margin-bottom: 1mm; }
        .pr-company-en { font-size: 11px; color: #555; direction: ltr; text-align: right; font-weight: 600; }
        .pr-title { width: 40%; text-align: center; }
        .pr-title h1 { margin: 0 0 1mm 0; font-size: 20px; font-weight: 800; color: #1f2d3d; }
        .pr-sub { font-size: 10px; color: #666; font-weight: 600; }
        .pr-date { width: 30%; text-align: left; font-size: 10px; color: #555; }
        .pr-date strong { display: block; font-size: 11px; color: #111; direction: ltr; text-align: left; margin-top: 1mm; }

        .pr-meta { width: 100%; border-collapse: separate; border-spacing: 2mm 0; margin-bottom: 4mm; }
        .pr-meta td {
            background: #f1f4f8 !important; border: 1px solid #cfd6df; border-radius: 4px;
            padding: 2mm 3mm; font-size: 10px; vertical-align: top; text-align: right;
        }
        .pr-meta td span { display: block; color: #666; font-size: 9px; font-weight: 600; }
        .pr-meta td b { font-size: 11px; color: #111; font-weight: 700; }

        .print-table { width: 100%; border-collapse: collapse; font-size: 9.5px; margin-top: 2mm; }
        .print-table thead { display: table-header-group; }
        .print-table tfoot { display: table-row-group; }
        .print-table tr { page-break-inside: avoid; break-inside: avoid; }
        .print-table th, .print-table td {
            border: 1px solid #444 !important;
            padding: 1.6mm 1.2mm; text-align: center; vertical-align: middle;
        }
        .print-table thead th { background: #1f2d3d !important; color: #fff !important; font-weight: 700; font-size: 9.5px; }
        .print-table thead th.bg-primary   { background: #1d4f91 !important; color: #fff !important; }
        .print-table thead th.bg-success   { background: #1b6b3a !important; color: #fff !important; }
        .print-table thead th.bg-secondary { background: #5b6672 !important; color: #fff !important; }
        .print-table tbody tr:nth-child(even) td { background: #f4f6f9 !important; }
        .print-table td.text-start { text-align: right !important; padding-right: 3mm; }
        .print-table .emp-name { font-weight: 700; font-size: 10px; color: #111; margin-bottom: 0.8mm; }
        .print-table .emp-job  { color: #1d4f91 !important; font-size: 8.5px !important; font-weight: 600; }
        .print-table .text-danger  { color: #b00020 !important; font-weight: 700; }
        .print-table .text-warning { color: #b26a00 !important; font-weight: 700; }
        .print-table .days-badge { padding: 1mm 3mm !important; border-radius: 8px !important; color: #fff !important; }
        .print-table .days-badge.badge-high { background: #b00020 !important; }
        .print-table .days-badge.badge-mid  { background: #b26a00 !important; }
        .print-table .days-badge.badge-low  { background: #0b4fb3 !important; }
        .print-table tfoot td {
            background: #d9e0e8 !important; font-weight: 800; font-size: 10px;
            border-top: 2px solid #1f2d3d !important; border-bottom: 2px solid #1f2d3d !important;
        }
        .pr-signs { display: flex; justify-content: space-around; margin-top: 12mm; page-break-inside: avoid; }
        .pr-signs div { width: 26%; text-align: center; font-size: 11px; font-weight: 700; color: #1f2d3d; }
        .pr-signs i { display: block; border-bottom: 1px solid #333; height: 16mm; margin-top: 2mm; }
        .pr-header, .pr-meta { page-break-after: avoid; break-after: avoid; }
    }
</style>

@endsection