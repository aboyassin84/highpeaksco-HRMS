@extends('layouts.app')
@section('title', 'تقرير الأداء الشهري')

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
    /* ===== تخصيص Tom Select ===== */
    .ts-wrapper { direction: rtl; width: 100%; }
    .ts-wrapper .ts-control {
        min-height: 44px; border-radius: 8px; border: 1px solid #ced4da;
        padding: 6px 12px; font-size: 14px; background: #fff; color: #212529;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 4px;
    }

    /* الحقل الداخلي (input) */
    .ts-wrapper .ts-control > input {
        text-align: center !important;
        flex: 1 1 auto;
        min-width: 40px;
        width: auto !important;
        border: none !important;
        outline: none !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .ts-wrapper .ts-control > input::placeholder {
        text-align: center;
        color: #8a94a0;
    }

    /* single: العنصر المختار في المنتصف */
    .ts-wrapper:not(.multi) .ts-control > .item {
        text-align: center;
        flex: 1 1 auto;
        justify-content: center;
        display: flex;
        align-items: center;
    }

    /* multi: العناصر تبدأ من اليمين */
    .ts-wrapper.multi .ts-control {
        justify-content: flex-start;
    }
    .ts-wrapper.multi .ts-control > input {
        text-align: right !important;
        flex: 1 1 100px;
        min-width: 80px;
    }
    .ts-wrapper.multi .ts-control > input::placeholder {
        text-align: right;
    }

    .ts-wrapper.focus .ts-control {
        border-color: #ffc107; box-shadow: 0 0 0 .2rem rgba(255,193,7,.3);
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
        display: inline-flex; align-items: center;
    }
    .ts-wrapper.multi .ts-control .item .remove {
        color: #fff; margin-right: 6px; border: none; padding: 0 4px;
    }
    .ts-wrapper .clear-button { color: #6c757d; }

    /* ===== لوحة الفلاتر ===== */
    .filters-panel {
        background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
        box-shadow: 0 4px 15px rgba(37, 131, 145, .25);
        border: 1px solid rgba(255, 255, 255, .15);
    }

    /* العناوين فوق الحقول - في النص */
    .filters-panel .form-label {
        display: block;
        width: 100%;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .2px;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .15);
        margin-bottom: 6px;
    }

    .filters-panel .ts-wrapper .ts-control {
        border: 1px solid rgba(255, 255, 255, .35);
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
    }

    .filters-panel .ts-wrapper.focus .ts-control {
        border-color: #ffc107;
        box-shadow: 0 0 0 .2rem rgba(255, 193, 7, .3);
    }

    /* الخط الفاصل بين الصفين */
    .filters-panel .row + .row {
        padding-top: 14px;
        margin-top: 6px;
        border-top: 1px dashed rgba(255, 255, 255, .35);
    }

    /* زر البحث */
    .filters-panel button[type="submit"] {
        background: #ffc107;
        border: none;
        color: #212529;
        box-shadow: 0 4px 10px rgba(255, 193, 7, .4);
        transition: all .2s ease;
        min-height: 44px;
    }
    .filters-panel button[type="submit"]:hover {
        background: #ffca2c;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(255, 193, 7, .5);
    }
    .filters-panel button[type="submit"]:active {
        transform: translateY(0);
        box-shadow: 0 2px 6px rgba(255, 193, 7, .4);
    }

    /* ===== البحث داخل الجدول ===== */
    .search-bar {
        background: #f8f9fa; border: 1px solid #e3e6ea; border-radius: 10px; padding: 12px 14px;
    }
    .search-bar .input-group-text { background: #fff; border-left: 0; }
    .search-bar input { border-right: 0; }
    .search-bar input:focus { box-shadow: none; border-color: #ced4da; }
    #resultCount { font-size: 13px; }
    mark.hl { background: #ffe066; padding: 0 2px; border-radius: 3px; }

    /* ===== شارات العملة ===== */
    .currency-badge {
        display: inline-block; padding: 3px 10px; border-radius: 12px;
        font-size: 11px; font-weight: 700;
    }
    .currency-badge.currency-LYD { background: #d4edda; color: #0b4f23; border: 1px solid #1b6b3a; }
    .currency-badge.currency-USD { background: #d1ecf1; color: #0c5460; border: 1px solid #0b7a8c; }
    .currency-badge.currency-other { background: #e9eef4; color: #555; border: 1px solid #ccc; }

    /* ===== شارات نوع الموظف ===== */
    .type-badge {
        display: inline-block; padding: 3px 10px; border-radius: 12px;
        font-size: 11px; font-weight: 700;
    }
    .type-badge.type-normal   { background: #e9ecef; color: #495057; border: 1px solid #adb5bd; }
    .type-badge.type-vip      { background: #fff3cd; color: #7a5b00; border: 1px solid #d4a017; }
    .type-badge.type-excluded { background: #f8d7da; color: #842029; border: 1px solid #b02a37; }
</style>


@section('content')
@php
    $selectedDepartments  = $selectedDepartments ?? [];
    $selectedMonths       = $selectedMonths ?? [];
    $selectedCurrency     = $selectedCurrency ?? 'all';
    $selectedEmployeeType = $selectedEmployeeType ?? 'all';
    $projectName          = optional($projects->firstWhere('id', $selectedProjectId))->name;
@endphp

<div class="container-fluid">
    <div class="card shadow-lg border-0 rounded-lg">

        {{-- ===== الهيدر ===== --}}
        <div class="alert bg-dark text-white text-center rounded-top py-4 position-relative mb-0">
            <h4 class="mb-0"><i class="fas fa-chart-bar me-2"></i>تقرير الأداء الشهري</h4>
            <button type="button" class="btn btn-secondary position-absolute end-0 top-50 translate-middle-y me-3"
                    onclick="printReport()">
                <i class="fas fa-print me-1"></i> طباعة
            </button>
        </div>

        <div class="card-body">

            {{-- ================= الفلاتر ================= --}}
            <form method="GET" action="{{ route('attendances.performance-report') }}" id="filterForm">
                <div class="filters-panel mb-4 p-3 rounded-3">

                    {{-- ===== الصف الأول: المشروع + الأقسام + زر البحث ===== --}}
                    <div class="row g-3 align-items-end">

                        {{-- المشروع --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label text-white">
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

                        {{-- الأقسام --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label text-white">
                                <i class="fas fa-building me-1"></i> الأقسام
                            </label>
                            <select name="departments[]" id="departments" data-pr-select
                                    data-placeholder="كل الأقسام" multiple>
                                <option value="operational_only"
                                    {{ in_array('operational_only', $selectedDepartments) ? 'selected' : '' }}>
                                    القوة التشغيلية و العمالة فقط
                                </option>
                                <option value="except_operational"
                                    {{ in_array('except_operational', $selectedDepartments) ? 'selected' : '' }}>
                                    كل الأقسام ما عدا التشغيلية
                                </option>
                                @foreach($departments as $dept)
                                    @if(!str_contains($dept->name, 'القوة التشغيلية و العمالة'))
                                        <option value="dept_{{ $dept->id }}"
                                            {{ in_array('dept_'.$dept->id, $selectedDepartments) ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        {{-- زر البحث --}}
                        <div class="col-lg-4 col-md-12">
                            <button type="submit" class="btn btn-warning w-100 fw-bold py-2">
                                <i class="fas fa-search me-1"></i> عرض التقرير
                            </button>
                        </div>
                    </div>

                    {{-- ===== الصف الثاني: العملة + نوع الموظف + الأشهر ===== --}}
                    <div class="row g-3 align-items-end">

                        {{-- العملة --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label text-white">
                                <i class="fas fa-coins me-1"></i> العملة
                            </label>
                            <select name="currency" id="currency" data-pr-select
                                    data-placeholder="كل العملات">
                                <option value="all" {{ $selectedCurrency === 'all' ? 'selected' : '' }}>كل العملات</option>
                                <option value="LYD" {{ $selectedCurrency === 'LYD' ? 'selected' : '' }}>دينار ليبي (LYD)</option>
                                <option value="USD" {{ $selectedCurrency === 'USD' ? 'selected' : '' }}>دولار أمريكي (USD)</option>
                            </select>
                        </div>

                        {{-- نوع الموظف --}}
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label text-white">
                                <i class="fas fa-user-tag me-1"></i> نوع الموظف
                            </label>
                            <select name="employee_type" id="employee_type" data-pr-select
                                    data-placeholder="كل الأنواع">
                                <option value="all" {{ $selectedEmployeeType === 'all' ? 'selected' : '' }}>كل الأنواع</option>
                                <option value="normal" {{ $selectedEmployeeType === 'normal' ? 'selected' : '' }}>عادي (Normal)</option>
                                <option value="vip" {{ $selectedEmployeeType === 'vip' ? 'selected' : '' }}>VIP</option>
                                <option value="excluded" {{ $selectedEmployeeType === 'excluded' ? 'selected' : '' }}>مستثنى (Excluded)</option>
                            </select>
                        </div>

                        {{-- الأشهر --}}
                        <div class="col-lg-4 col-md-12">
                            <label class="form-label text-white">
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
                    </div>
                </div>
            </form>

            {{-- ================= التقرير ================= --}}
            @if(!empty($reportData))
                <div id="reportArea">

                    {{-- بحث عن موظف --}}
                    <div class="search-bar mb-3">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    <input type="text" id="employeeSearch" class="form-control"
                                           placeholder="ابحث بالاسم أو الرقم الوظيفي أو القسم..." autocomplete="off">
                                    <button type="button" class="btn btn-outline-secondary" id="clearSearch" title="مسح البحث">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <span id="resultCount" class="badge bg-dark px-3 py-2"></span>
                                <small class="text-muted ms-2">الطباعة تشمل النتائج المعروضة فقط</small>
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
                                    <th rowspan="2" class="align-middle">العملة</th>
                                    <th rowspan="2" class="align-middle">نوع الموظف</th>
                                    @foreach($selectedMonths as $m)
                                        @php $mLabel = \Carbon\Carbon::createFromFormat('Y-m',$m)->translatedFormat('F Y'); @endphp
                                        <th colspan="4" class="bg-primary">{{ $mLabel }}</th>
                                    @endforeach
                                    <th colspan="4" class="bg-success">الإجمالي</th>
                                </tr>
                                <tr>
                                    @foreach($selectedMonths as $m)
                                        <th class="small bg-secondary">غياب</th>
                                        <th class="small bg-secondary">يدوي</th>
                                        <th class="small bg-secondary">تأخير</th>
                                        <th class="small bg-secondary">بدون بصمة</th>
                                    @endforeach
                                    <th class="small bg-success">غياب</th>
                                    <th class="small bg-success">يدوي</th>
                                    <th class="small bg-success">تأخير</th>
                                    <th class="small bg-success">بدون بصمة</th>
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

                                        {{-- عمود العملة --}}
                                        <td class="emp-currency">
                                            @php
                                                $cur = $row['currency'] ?? null;
                                                $curClass = $cur === 'LYD' ? 'currency-LYD'
                                                          : ($cur === 'USD' ? 'currency-USD' : 'currency-other');
                                                $curLabel = $cur === 'LYD' ? 'دينار'
                                                          : ($cur === 'USD' ? 'دولار'
                                                          : ($cur ?: '—'));
                                            @endphp
                                            <span class="currency-badge {{ $curClass }}">{{ $curLabel }}</span>
                                        </td>

                                        {{-- عمود نوع الموظف --}}
                                        <td class="emp-type">
                                            @php
                                                $empType = $row['employee_type'] ?? 'normal';
                                                $typeClass = $empType === 'vip' ? 'type-vip'
                                                           : ($empType === 'excluded' ? 'type-excluded' : 'type-normal');
                                                $typeLabel = $empType === 'vip' ? 'VIP'
                                                           : ($empType === 'excluded' ? 'مستثنى' : 'عادي');
                                            @endphp
                                            <span class="type-badge {{ $typeClass }}">{{ $typeLabel }}</span>
                                        </td>

                                        @foreach($selectedMonths as $m)
                                            @php $mData = $row['months'][$m] ?? ['absent'=>0,'late'=>0,'no_finger'=>0,'manual'=>0]; @endphp
                                            <td class="{{ $mData['absent'] > 0 ? 'text-danger fw-bold' : '' }}">{{ $mData['absent'] }}</td>
                                            <td class="{{ $mData['manual'] > 0 ? 'text-info fw-bold' : '' }}">{{ $mData['manual'] }}</td>
                                            <td class="{{ $mData['late'] > 0 ? 'text-warning fw-bold' : '' }}">{{ $mData['late'] }}</td>
                                            <td class="{{ $mData['no_finger'] > 0 ? 'text-primary fw-bold' : '' }}">{{ $mData['no_finger'] }}</td>
                                        @endforeach

                                        <td class="bg-light fw-bold text-danger">{{ $row['absent_days'] }}</td>
                                        <td class="bg-light fw-bold text-info">{{ $row['manual_count'] }}</td>
                                        <td class="bg-light fw-bold text-warning">{{ $row['late_days'] }}</td>
                                        <td class="bg-light fw-bold text-primary">{{ $row['no_fingerprint'] }}</td>
                                    </tr>
                                @endforeach
                                <tr id="noResultsRow" class="d-none">
                                    <td colspan="{{ 5 + (count($selectedMonths) * 4) + 4 }}" class="text-muted py-4">
                                        <i class="fas fa-user-slash me-1"></i> لا يوجد موظف مطابق للبحث
                                    </td>
                                </tr>
                            </tbody>

                            <tfoot class="table-secondary fw-bold">
                                <tr id="totalsRow">
                                    <td colspan="5" id="totalsLabel">الإجمالي العام</td>
                                    @foreach($selectedMonths as $m)
                                        <td>{{ collect($reportData)->sum(fn($r) => $r['months'][$m]['absent'] ?? 0) }}</td>
                                        <td>{{ collect($reportData)->sum(fn($r) => $r['months'][$m]['manual'] ?? 0) }}</td>
                                        <td>{{ collect($reportData)->sum(fn($r) => $r['months'][$m]['late'] ?? 0) }}</td>
                                        <td>{{ collect($reportData)->sum(fn($r) => $r['months'][$m]['no_finger'] ?? 0) }}</td>
                                    @endforeach
                                    <td>{{ collect($reportData)->sum('absent_days') }}</td>
                                    <td>{{ collect($reportData)->sum('manual_count') }}</td>
                                    <td>{{ collect($reportData)->sum('late_days') }}</td>
                                    <td>{{ collect($reportData)->sum('no_fingerprint') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-1"></i> اختر المشروع والأشهر لعرض التقرير
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<script>
/* ======================= تهيئة Tom Select ======================= */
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
        } catch (e) {
            console.error('خطأ في تهيئة', selectEl.id, e);
        }
    }

    function initSelects() {
        if (!window.TomSelect) { console.error('TomSelect غير محمّلة'); return; }

        document.querySelectorAll('select[data-pr-select]').forEach(function (selectEl) {
            var wrappers = selectEl.parentElement.querySelectorAll('.ts-wrapper, .select2-container').length;
            if (selectEl.dataset.prReady === '1' && selectEl.tomselect && wrappers === 1) return;
            cleanAndInit(selectEl);
        });
    }

    window.addEventListener('load', function () {
        setTimeout(initSelects, 300);
        setTimeout(initSelects, 900);
    });
})();

/* ======================= البحث داخل الجدول ======================= */
(function () {
    var input    = document.getElementById('employeeSearch');
    var table    = document.getElementById('reportTable');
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
            .replace(/[أإآٱ]/g, 'ا')
            .replace(/ى/g, 'ي')
            .replace(/ة/g, 'ه')
            .replace(/[٠-٩]/g, function (d) { return '٠١٢٣٤٥٦٧٨٩'.indexOf(d); })
            .replace(/\s+/g, ' ')
            .trim();
    }

    rows.forEach(function (r) {
        r._hay = norm(
            r.querySelector('.emp-name').textContent + ' ' +
            r.querySelector('.job-text').textContent + ' ' +
            r.querySelector('.emp-dept').textContent + ' ' +
            (r.querySelector('.emp-type') ? r.querySelector('.emp-type').textContent : '')
        );
        r._nameEl = r.querySelector('.emp-name');
        r._jobEl  = r.querySelector('.job-text');
        r._nameOrig = r._nameEl.textContent;
        r._jobOrig  = r._jobEl.textContent;
    });

    function escapeHtml(s) {
        return s.replace(/[&<>"']/g, function (c) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
        });
    }

    function highlight(el, orig, q) {
        if (!q) { el.textContent = orig; return; }
        var n = norm(orig);
        var i = (n.length === orig.length) ? n.indexOf(q) : -1;
        if (i < 0) { el.textContent = orig; return; }
        el.innerHTML = escapeHtml(orig.slice(0, i)) +
            '<mark class="hl">' + escapeHtml(orig.slice(i, i + q.length)) + '</mark>' +
            escapeHtml(orig.slice(i + q.length));
    }

    function recalcTotals(visible) {
        footCells.forEach(function (cell, k) {
            var colIndex = k + 5; // # + الاسم + القسم + العملة + نوع الموظف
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
            if (ok) {
                visible.push(r);
                highlight(r._nameEl, r._nameOrig, tokens.length === 1 ? tokens[0] : '');
                highlight(r._jobEl,  r._jobOrig,  tokens.length === 1 ? tokens[0] : '');
            }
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

    var currencyEl = document.getElementById('currency');
    var currencyMap = { 'all': 'كل العملات', 'LYD': 'دينار ليبي', 'USD': 'دولار أمريكي' };
    var currencyLabel = currencyEl ? (currencyMap[currencyEl.value] || '—') : '—';

    var typeEl = document.getElementById('employee_type');
    var typeMap = { 'all': 'كل الأنواع', 'normal': 'عادي', 'vip': 'VIP', 'excluded': 'مستثنى' };
    var typeLabel = typeEl ? (typeMap[typeEl.value] || '—') : '—';

    var clone = table.cloneNode(true);
    clone.removeAttribute('id');
    clone.className = 'print-table';
    clone.querySelectorAll('tr.d-none').forEach(function (r) { r.remove(); });
    clone.querySelectorAll('mark').forEach(function (m) { m.replaceWith(document.createTextNode(m.textContent)); });
    clone.querySelectorAll('.fas, .fa').forEach(function (i) { i.remove(); });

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
                '<h1>تقرير الأداء الشهري</h1>' +
                '<div class="pr-sub">الغياب - التحضير اليدوي - التأخير - عدم البصمة</div>' +
            '</div>' +
            '<div class="pr-date">' +
                '<div>تاريخ الطباعة</div><strong>' + printedAt + '</strong>' +
            '</div>' +
        '</div>' +

        '<table class="pr-meta"><tr>' +
            '<td><span>المشروع</span><b>' + esc(projectName || '—') + '</b></td>' +
            '<td><span>الأقسام</span><b>' + esc(depts.length ? depts.join(' ، ') : 'كل الأقسام') + '</b></td>' +
            '<td><span>العملة</span><b>' + esc(currencyLabel) + '</b></td>' +
            '<td><span>نوع الموظف</span><b>' + esc(typeLabel) + '</b></td>' +
            '<td><span>الأشهر</span><b>' + esc(months.length ? months.join(' ، ') : '—') + '</b></td>' +
            '<td><span>عدد الموظفين</span><b>' + count + '</b></td>' +
            (search ? '<td><span>بحث</span><b>' + esc(search) + '</b></td>' : '') +
        '</tr></table>' +

        clone.outerHTML +

        '<div class="pr-legend">' +
            '<span class="lg lg-a"></span> غياب &nbsp;&nbsp;' +
            '<span class="lg lg-m"></span> تحضير يدوي &nbsp;&nbsp;' +
            '<span class="lg lg-l"></span> تأخير &nbsp;&nbsp;' +
            '<span class="lg lg-n"></span> بدون بصمة' +
        '</div>' +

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
        @page {
            size: A4 landscape;
            margin: 10mm 8mm 12mm 8mm;
        }

        html, body {
            background: #fff !important;
            margin: 0 !important;
            padding: 0 !important;
            font-size: 10px;
        }
        body > *:not(#printArea) { display: none !important; }

        #printArea {
            display: block !important;
            direction: rtl;
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            color: #111;
            line-height: 1.4;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        #printArea * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* ===== الترويسة ===== */
        .pr-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4mm;
            border-bottom: 3px double #1f2d3d;
            padding-bottom: 4mm;
            margin-bottom: 4mm;
        }
        .pr-company { width: 30%; text-align: right; line-height: 1.3; }
        .pr-company-ar { font-size: 16px; font-weight: 800; color: #1f2d3d; margin-bottom: 1mm; }
        .pr-company-en { font-size: 11px; color: #555; direction: ltr; text-align: right; font-weight: 600; }
        .pr-title { width: 40%; text-align: center; }
        .pr-title h1 { margin: 0 0 1mm 0; font-size: 22px; font-weight: 800; color: #1f2d3d; letter-spacing: 0.5px; }
        .pr-sub { font-size: 11px; color: #666; font-weight: 600; }
        .pr-date { width: 30%; text-align: left; font-size: 10px; color: #555; line-height: 1.4; }
        .pr-date strong { display: block; font-size: 11px; color: #111; direction: ltr; text-align: left; font-weight: 700; margin-top: 1mm; }

        /* ===== بيانات التقرير ===== */
        .pr-meta {
            width: 100%;
            border-collapse: separate;
            border-spacing: 2mm 0;
            margin-bottom: 4mm;
        }
        .pr-meta td {
            background: #f1f4f8 !important;
            border: 1px solid #cfd6df;
            border-radius: 4px;
            padding: 2mm 3mm;
            font-size: 10px;
            vertical-align: top;
            text-align: right;
        }
        .pr-meta td span { display: block; color: #666; font-size: 9px; margin-bottom: 0.5mm; font-weight: 600; }
        .pr-meta td b { font-size: 11px; color: #111; font-weight: 700; }

        /* ===== الجدول ===== */
        .print-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
            table-layout: auto;
            margin-top: 2mm;
        }
        .print-table thead { display: table-header-group; }
        .print-table tfoot { display: table-row-group; }
        .print-table tr { page-break-inside: avoid; break-inside: avoid; }

        .print-table th,
        .print-table td {
            border: 1px solid #444 !important;
            padding: 1.6mm 1.2mm;
            text-align: center;
            vertical-align: middle;
            line-height: 1.25;
        }

        .print-table thead th {
            background: #1f2d3d !important;
            color: #fff !important;
            font-weight: 700;
            font-size: 9.5px;
            padding: 2mm 1.2mm;
        }
        .print-table thead th.bg-primary { background: #1d4f91 !important; color: #fff !important; font-size: 10.5px; font-weight: 800; }
        .print-table thead th.bg-success { background: #1b6b3a !important; color: #fff !important; font-size: 10.5px; font-weight: 800; }
        .print-table thead th.bg-secondary { background: #5b6672 !important; color: #fff !important; }

        .print-table tbody tr:nth-child(even) td { background: #f4f6f9 !important; }
        .print-table tbody td.bg-light { background: #e9eef4 !important; }
        .print-table td.text-start { text-align: right !important; padding-right: 3mm; }

        .print-table .emp-name { font-weight: 700; font-size: 10px; color: #111; margin-bottom: 0.8mm; }
        .print-table .emp-job  { color: #1d4f91 !important; font-size: 8.5px !important; font-weight: 600; }

        /* ===== شارات العملة ===== */
        .print-table .currency-badge {
            display: inline-block;
            padding: 1mm 3mm !important;
            border-radius: 8px !important;
            font-size: 8.5px !important;
            font-weight: 700 !important;
            border: 1px solid #999 !important;
        }
        .print-table .currency-badge.currency-LYD { background: #d4edda !important; color: #0b4f23 !important; border-color: #1b6b3a !important; }
        .print-table .currency-badge.currency-USD { background: #d1ecf1 !important; color: #0c5460 !important; border-color: #0b7a8c !important; }
        .print-table .currency-badge.currency-other { background: #e9eef4 !important; color: #555 !important; }

        /* ===== شارات نوع الموظف ===== */
        .print-table .type-badge {
            display: inline-block;
            padding: 1mm 3mm !important;
            border-radius: 8px !important;
            font-size: 8.5px !important;
            font-weight: 700 !important;
            border: 1px solid #999 !important;
        }
        .print-table .type-badge.type-normal   { background: #e9ecef !important; color: #495057 !important; }
        .print-table .type-badge.type-vip      { background: #fff3cd !important; color: #7a5b00 !important; border-color: #d4a017 !important; }
        .print-table .type-badge.type-excluded { background: #f8d7da !important; color: #842029 !important; border-color: #b02a37 !important; }

        /* ===== ألوان الأرقام ===== */
        .print-table .text-danger  { color: #b00020 !important; font-weight: 700; }
        .print-table .text-warning { color: #b26a00 !important; font-weight: 700; }
        .print-table .text-primary { color: #0b4fb3 !important; font-weight: 700; }
        .print-table .text-info    { color: #0b7a8c !important; font-weight: 700; }

        .print-table tfoot td {
            background: #d9e0e8 !important;
            font-weight: 800;
            font-size: 10px;
            color: #111;
            border-top: 2px solid #1f2d3d !important;
            border-bottom: 2px solid #1f2d3d !important;
            padding: 2.2mm 1.2mm;
        }

        /* ===== دليل الألوان ===== */
        .pr-legend {
            margin-top: 4mm;
            font-size: 9.5px;
            color: #444;
            text-align: center;
            padding: 2mm;
            background: #f8f9fa !important;
            border-radius: 4px;
            border: 1px solid #e3e6ea;
            display: inline-block;
            width: auto;
        }
        .pr-legend .lg {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 2px;
            margin-left: 3px;
            margin-right: 1px;
            vertical-align: middle;
        }
        .lg-a { background: #b00020 !important; }
        .lg-l { background: #b26a00 !important; }
        .lg-n { background: #0b4fb3 !important; }
        .lg-m { background: #0b7a8c !important; }

        /* ===== التوقيعات ===== */
        .pr-signs {
            display: flex;
            justify-content: space-around;
            margin-top: 12mm;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .pr-signs div {
            width: 26%;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            color: #1f2d3d;
        }
        .pr-signs i {
            display: block;
            border-bottom: 1px solid #333;
            height: 16mm;
            margin-top: 2mm;
        }

        .print-table button,
        .print-table .btn,
        .print-table input {
            display: none !important;
        }

        .pr-header,
        .pr-meta {
            page-break-after: avoid;
            break-after: avoid;
        }
    }

    @media screen {
        #printArea { display: none; }
    }
</style>

@endsection