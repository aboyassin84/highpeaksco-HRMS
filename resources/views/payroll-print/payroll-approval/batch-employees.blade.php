@extends('layouts.app')
@section('title', 'اختيار موظفي الدفعة')
@section('content')
@php $tabColors = ['#1d4ed8', '#0f766e', '#b45309', '#7c3aed', '#be123c', '#0369a1', '#15803d', '#9a3412']; @endphp
<style>
    .tab-scroller { display: flex; align-items: flex-end; gap: 8px; }
    .proj-tabs { display: flex; flex-wrap: nowrap; gap: 8px; overflow-x: auto; scroll-behavior: smooth; flex: 1; border: 0; scrollbar-width: thin; padding-bottom: 2px; }
    .proj-tab { border: 0 !important; color: #fff !important; font-weight: 800; font-size: 1.02rem; border-radius: 14px 14px 0 0 !important; padding: 14px 18px !important; opacity: .72; white-space: nowrap; }
    .proj-tab.active { opacity: 1; outline: 4px solid #facc15; outline-offset: -4px; box-shadow: 0 10px 0 #0f172a; position: relative; z-index: 2; }
    .tab-arrow { width: 46px; height: 46px; border-radius: 12px; border: 1px solid #cbd5e1; background: #fff; font-size: 1.6rem; font-weight: 800; line-height: 1; }
    .money-strip { display: flex; justify-content: center; gap: 16px; margin: 8px 0 16px; }
    .money-box { width: min(420px, 48%); border-radius: 16px; padding: 16px 12px; color: #fff; text-align: center; }
    .money-box.left { background: #1e3a8a; }
    .money-box.picked { background: #14532d; }
    .money-box span { display: block; font-size: 1rem; font-weight: 800; }
    .money-box strong { display: block; font-size: 2.1rem; line-height: 1.15; margin: 4px 0; }
    .money-box .amt { font-size: 1.25rem; font-weight: 800; line-height: 1.5; }
    .filter-row { display: flex; justify-content: center; gap: 10px; margin-bottom: 14px; }
    .filter-tab { border: 2px solid #cbd5e1; background: #fff; font-weight: 800; font-size: 1.05rem; border-radius: 999px; padding: 10px 22px; }
    .filter-tab b { display: inline-block; min-width: 1.8rem; margin-inline-start: 8px; background: #e2e8f0; border-radius: 999px; padding: 1px 8px; }
    .filter-tab.on { background: #0f172a; color: #fff; border-color: #facc15; box-shadow: 0 0 0 4px #facc15; }
    .filter-tab.on b { background: #fff; color: #0f172a; }
    .employee-name-link { color: #1d4ed8; font-weight: 800; cursor: pointer; text-decoration: underline; }
    .tab-content, .project-pane, .project-form { max-width: 100%; min-width: 0; }
    .project-pane .dataTables_wrapper { width: 100%; max-width: 100%; overflow-x: auto; }
    .batch-table { width: max-content !important; min-width: 100%; margin: 0; }
    .dataTables_wrapper .dataTables_filter input { border: 2px solid #0f766e; border-radius: 10px; padding: 6px 12px; min-width: 220px; }
    .dataTables_wrapper .dataTables_length select { border: 2px solid #0f766e; border-radius: 10px; padding: 4px 8px; }
    .dataTables_wrapper .bottom-bar { gap: 8px; }
    .dt-toolbar { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 12px; margin-bottom: 12px; }
    .dt-toolbar .dataTables_length, .dt-toolbar .dataTables_filter, .dt-toolbar .dt-buttons { float: none !important; margin: 0; }
    .dt-toolbar .dataTables_length { justify-self: start; }
    .dt-toolbar .dataTables_filter { justify-self: center; text-align: center; }
    .dt-toolbar .dt-buttons { justify-self: end; }
    .dt-toolbar .dt-button { margin-inline-start: 6px !important; }
    .dept-chip { border: 1px solid #99f6e4; background: #f0fdfa; border-radius: 999px; padding: 4px 10px; font-weight: 700; }
    .dept-bar { display: flex; flex-direction: column; align-items: center; gap: 10px; margin-bottom: 14px; }
    .dept-all-btn {
        border: 0;
        border-radius: 999px;
        padding: 8px 18px;
        font-weight: 800;
        background: #c9a24b;
        color: #0f172a;
        box-shadow: 0 0 0 3px rgba(201,162,75,.35);
    }
    .dept-all-btn:hover { background: #b8923a; color: #0f172a; }
    .dept-all-btn.is-on { background: #be123c; color: #fff; box-shadow: 0 0 0 3px rgba(190,18,60,.28); }
    .dept-all-btn.is-on:hover { background: #9f1239; color: #fff; }
    .dept-chips { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; }
    .emp-search {
        width: min(420px, 100%);
        border: 2px solid #0f766e;
        border-radius: 12px;
        padding: 10px 14px;
        font-weight: 700;
        text-align: center;
    }
    .tab-print-btn { white-space: nowrap; }
    @media (max-width: 800px) { .money-strip { display: block; } .money-box { margin-bottom: 8px; } }
    @media print { .no-print, .navbar, footer, .btn, .proj-tab, .filter-tab, .tab-print-btn, .emp-search, .dept-all-btn { display: none !important; } }
</style>
<div class="p-3" dir="rtl">
    @include('payroll-print.payroll-approval.partials.batch-hero', [
        'title' => 'اختيار الموظفين من المشاريع المحددة',
        'subtitle' => 'الكل يعرض الجميع، والمختار يتجمع فور التعليم، والمتبقي هو ما لم يُختر',
        'pills' => [\Carbon\Carbon::parse($month)->translatedFormat('F Y')],
    ])
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-outline-secondary" href="{{ route('payroll.batch-approval.summary') }}">رجوع للإجماليات</a>
        @can('طباعة الاعتماد الجزئي')
        <button class="btn btn-dark" type="button" onclick="submitPrint(false)">طباعة إجمالي المختار</button>
        <button class="btn btn-outline-dark" type="button" onclick="submitPrint(true)">طباعة التفصيل بالأسماء</button>
        @endcan
        <strong class="align-self-center" id="pickedLabel">المختار: 0</strong>
    </div>

    <div class="tab-scroller">
        <button type="button" class="tab-arrow" data-dir="1" aria-label="يمين">›</button>
        <ul class="nav proj-tabs" id="projTabs" role="tablist">
        @foreach($bundles as $bundle)
            <li class="nav-item">
                <button class="nav-link proj-tab {{ $loop->first ? 'active' : '' }}" style="background: {{ $tabColors[$loop->index % count($tabColors)] }}" data-bs-toggle="tab" data-bs-target="#batch-project-{{ $bundle['project']->id }}" type="button">
                    {{ $bundle['project']->name }}
                    <span class="badge bg-light text-dark tab-count" data-project="{{ $bundle['project']->id }}">{{ $bundle['remaining_count'] }}</span>
                </button>
            </li>
        @endforeach
        </ul>
        <button type="button" class="tab-arrow" data-dir="-1" aria-label="يسار">‹</button>
    </div>
    <div class="tab-content border rounded-bottom p-3 bg-white">
        @foreach($bundles as $bundle)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }} project-pane" id="batch-project-{{ $bundle['project']->id }}" data-project="{{ $bundle['project']->id }}" data-project-name="{{ $bundle['project']->name }}" data-filter="all">
                @php
                    $approvedRows = $bundle['approved_rows'] ?? [];
                    $canApprove = !$bundle['blocked'] && $bundle['remaining_count'] > 0;
                    $hasPeople = $bundle['remaining_count'] > 0 || count($approvedRows) > 0;
                @endphp
                @if(!$hasPeople)
                    <div class="alert alert-info mb-0">لا يوجد موظفون في هذا المشروع لهذا الشهر.</div>
                @else
                    @if($bundle['blocked'])
                        <div class="alert alert-warning">هذا المشروع معتمد بالكامل في هذا الشهر. القائمة التالية للعرض فقط.</div>
                    @elseif(!$canApprove)
                        <div class="alert alert-info">لا يوجد موظفون متبقون للاعتماد. المعتمدون سابقاً ظاهرون في التبويب الأخير.</div>
                    @endif
                    <form method="POST" action="{{ route('payroll.batch-approval.store') }}" class="project-form">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $bundle['project']->id }}">
                        <input type="hidden" name="month" value="{{ $month }}">
                        @if($canApprove)
                        <button class="btn btn-success btn-lg mb-3 approve-open" type="button">اعتماد موظفي هذا المشروع فقط</button>
                        <div class="money-strip">
                        <div class="money-box left">
                            <span>المتبقي</span>
                            <strong class="left-count">0</strong>
                            <div class="left-money"></div>
                        </div>
                        <div class="money-box picked">
                            <span>المختار لهذه الدفعة</span>
                            <strong class="picked-count">0</strong>
                            <div class="picked-money"></div>
                        </div>
                    </div>
                        <div class="dept-bar">
                            <button type="button" class="dept-all-btn" data-project="{{ $bundle['project']->id }}">
                                <i class="fas fa-check-double me-1"></i><span class="dept-all-label">اختيار الكل</span>
                            </button>
                            <div class="dept-chips">
                            @foreach($bundle['departments'] as $department)
                                <label class="dept-chip">
                                    <input type="checkbox" class="dept-toggle" data-project="{{ $bundle['project']->id }}" data-department="{{ $department }}">
                                    {{ $department }}
                                </label>
                            @endforeach
                            </div>
                        </div>
                        @endif
                        <div class="filter-row flex-wrap align-items-center">
                            @can('طباعة الاعتماد الجزئي')
                            <button class="btn btn-dark tab-print-btn no-print" type="button">
                                <i class="fas fa-print"></i> طباعة الجدول
                            </button>
                            @endcan
                            <input type="search" class="emp-search" placeholder="بحث بالاسم أو الرقم الوظيفي" autocomplete="off">
                            <button class="filter-tab on" type="button" data-filter="all">الكل <b class="n-all">0</b></button>
                            <button class="filter-tab" type="button" data-filter="picked">المختار <b class="n-picked">0</b></button>
                            <button class="filter-tab" type="button" data-filter="left">المتبقي <b class="n-left">0</b></button>
                            <button class="filter-tab" type="button" data-filter="approved">المعتمدون سابقاً <b class="n-approved">0</b></button>
                        </div>
                        <div>
                            <table class="table table-bordered table-hover table-sm text-center align-middle batch-table" id="batch-table-{{ $bundle['project']->id }}">
                                <thead class="table-dark">
                                    <tr>
                                        <th></th><th>#</th><th>اسم الموظف</th><th>الراتب الأساسي</th><th>القسم</th><th>الحالة</th>
                                        <th>أيام الحضور</th><th>العملة</th><th>الراتب</th><th>الخصومات</th><th>السلف</th><th>المكافآت</th>
                                        <th>بدل الإعاشة</th><th>المرتب النهائي</th><th>الاعتماد</th><th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(array_merge($bundle['rows'], $approvedRows) as $row)
                                        @php
                                            $meal = \App\Support\MealAllowanceAmounts::fromRow($row);
                                            $excluded = $row['excluded_from_payroll'] ?? false;
                                            $currency = $row['currency'] ?? 'LYD';
                                            $mealShown = ($meal['lyd'] + $meal['usd']) > 0
                                                ? ($meal['separate'] ? $meal['lyd'] : ($row['meal_allowance'] ?? 0))
                                                : 0;
                                            $bonusShown = ($row['total_bonuses'] ?? 0) + ($row['total_allowances'] ?? 0);
                                            $daysShown = $row['actual_working_days'] ?? $row['working_days'] ?? 0;
                                        @endphp
                                        <tr class="emp-row" data-approved="{{ !empty($row['already_approved']) ? 1 : 0 }}" data-excluded="{{ $excluded ? 1 : 0 }}" data-currency="{{ $currency }}" data-net="{{ $excluded ? 0 : ($row['net_salary'] ?? 0) }}" data-meal-lyd="{{ $meal['separate'] ? $meal['lyd'] : 0 }}">
                                            <td>
                                                @if(empty($row['already_approved']))
                                                    <input type="checkbox" class="emp-check" value="{{ $row['employee_id'] }}" data-project="{{ $bundle['project']->id }}" data-department="{{ $row['department_name'] ?? '' }}">
                                                @endif
                                            </td>
                                            <td class="row-no"></td>
                                            <td>
                                                <span class="employee-name-link" onclick="showEmployeeDetails('{{ $row['employee_id'] }}')">{{ $row['employee_name'] }}</span>
                                                <div class="small text-muted">{{ $row['job_number'] ?: $row['employee_id'] }}</div>
                                            </td>
                                            <td data-order="{{ $row['original_base_salary'] ?? 0 }}">{{ number_format($row['original_base_salary'] ?? 0, 2) }} {{ $currency }}</td>
                                            <td>{{ $row['department_name'] ?? '-' }}</td>
                                            <td><span class="badge {{ ($row['is_active'] ?? false) ? 'bg-success' : 'bg-danger' }}">{{ ($row['is_active'] ?? false) ? 'نشط' : 'غير نشط' }}</span></td>
                                            <td data-order="{{ $daysShown }}">
                                                {{ $daysShown }}
                                                @if(($row['absence_days'] ?? 0) > 0)<div class="text-danger">غياب {{ $row['absence_days'] }}</div>@endif
                                            </td>
                                            <td>{{ $currency }}</td>
                                            <td data-order="{{ $row['base_salary'] ?? 0 }}">{{ number_format($row['base_salary'] ?? 0, 2) }}</td>
                                            <td data-order="{{ $row['total_penalties'] ?? 0 }}">{{ number_format($row['total_penalties'] ?? 0, 2) }}</td>
                                            <td data-order="{{ $row['total_advances'] ?? 0 }}">{{ number_format($row['total_advances'] ?? 0, 2) }}</td>
                                            <td data-order="{{ $bonusShown }}">{{ number_format($bonusShown, 2) }}</td>
                                            <td data-order="{{ $mealShown }}">
                                                @if($mealShown > 0)
                                                    {{ number_format($mealShown, 2) }} {{ $meal['separate'] ? 'LYD' : $currency }}
                                                @else — @endif
                                            </td>
                                            <td class="fw-bold" data-order="{{ $excluded ? 0 : ($row['net_salary'] ?? 0) }}">
                                                @if($excluded)
                                                    <span class="text-decoration-line-through text-muted">{{ number_format($row['net_salary'] ?? 0, 2) }} {{ $currency }}</span>
                                                    <div class="text-danger">غير مستحق</div>
                                                @else
                                                    {{ number_format($row['net_salary'] ?? 0, 2) }} {{ $currency }}
                                                @endif
                                            </td>
                                            <td>
                                                {{ $row['batch_label'] ?? '—' }}
                                                @if(!empty($row['batch_date']))
                                                    <div class="small text-muted" dir="ltr">{{ $row['batch_date'] }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if(!empty($row['already_approved']))
                                                    <span class="badge bg-secondary">معتمد</span>
                                                @else
                                                <button type="button" class="btn btn-sm {{ $excluded ? 'btn-success' : 'btn-outline-danger' }} exclude-btn" data-id="{{ $row['employee_id'] }}" data-name="{{ $row['employee_name'] }}" data-excluded="{{ $excluded ? 1 : 0 }}">
                                                    {{ $excluded ? 'إلغاء الاستثناء' : 'استثناء من الصرف' }}
                                                </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
</div>
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:0;border-radius:18px;overflow:hidden">
            <div class="modal-header text-white" style="background:#14532d">
                <h5 class="modal-title fw-bold">تأكيد اعتماد الدفعة</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="approveEmpty" class="alert alert-warning d-none">علّم موظفاً واحداً على الأقل من هذا المشروع.</div>
                <div id="approveBody">
                    <div class="text-muted fw-bold">عدد الموظفين</div>
                    <div id="approveCount" style="font-size:2.6rem;font-weight:900;line-height:1.1">0</div>
                    <div class="d-flex gap-2 mt-3">
                        <div class="flex-fill text-white" style="background:#1e3a8a;border-radius:14px;padding:14px">
                            <div>إجمالي الدينار</div>
                            <bdi id="approveLyd" dir="ltr" style="display:block;font-size:1.25rem;font-weight:900"></bdi>
                        </div>
                        <div class="flex-fill text-white" id="approveUsdBox" style="background:#0f766e;border-radius:14px;padding:14px">
                            <div>إجمالي الدولار</div>
                            <bdi id="approveUsd" dir="ltr" style="display:block;font-size:1.25rem;font-weight:900"></bdi>
                        </div>
                    </div>
                    <p class="mt-3 mb-0 d-none" id="approveMealNote"></p>
                    <p class="mt-3 mb-0">الاعتماد يخص الموظفين المعلَّمين في هذا المشروع فقط.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">رجوع</button>
                <button type="button" class="btn btn-success" id="approveConfirm">تأكيد الاعتماد</button>
            </div>
        </div>
    </div>
</div>
<form method="POST" action="{{ route('payroll.batch-approval.print') }}" id="printForm" target="_blank">
    @csrf
    <input type="hidden" name="month" value="{{ $month }}">
    <input type="hidden" name="detail" id="printDetail" value="0">
    <div id="printIds"></div>
</form>
<div class="modal fade" id="employeeDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تفاصيل مرتب الموظف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalEmployeeContent" style="max-height:70vh;overflow:auto"></div>
        </div>
    </div>
</div>
<div class="modal fade" id="exclusionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('payroll.toggle-monthly-exclusion') }}">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="exclusionTitle">استثناء من الصرف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="employee_id" id="exclusionEmployee">
                <input type="hidden" name="payroll_month" value="{{ $month }}">
                <p id="exclusionText" class="fw-bold"></p>
                <label class="form-label">السبب</label>
                <textarea name="reason" class="form-control" rows="2"></textarea>
            </div>
            <div class="modal-footer">
                <button class="btn btn-danger" type="submit">تأكيد</button>
            </div>
        </form>
    </div>
</div>
<script>
function moneyParts(rows) {
    var lyd = 0, usd = 0, meal = 0;
    rows.forEach(function (row) {
        if (row.dataset.excluded === '1') return;
        var net = parseFloat(row.dataset.net || '0');
        var mealLyd = parseFloat(row.dataset.mealLyd || '0');
        if (row.dataset.currency === 'USD') {
            usd += net;
            meal += mealLyd;
        } else {
            lyd += net;
        }
    });
    return { lyd: lyd + meal, usd: usd, meal: meal };
}
function paintMoney(el, parts) {
    var lyd = document.createElement('div');
    lyd.className = 'amt';
    lyd.dir = 'ltr';
    lyd.textContent = parts.lyd.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' LYD';
    el.innerHTML = '';
    el.appendChild(lyd);
    if (parts.usd > 0) {
        var usd = document.createElement('div');
        usd.className = 'amt';
        usd.dir = 'ltr';
        usd.textContent = parts.usd.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' USD';
        el.appendChild(usd);
    }
}
function paneTable(pane) {
    var table = pane.querySelector('table.batch-table');
    if (!table || !window.jQuery || !jQuery.fn.DataTable || !jQuery.fn.DataTable.isDataTable(table)) return null;
    return jQuery(table).DataTable();
}
function paneRows(pane) {
    var dt = paneTable(pane);
    if (dt) return [].slice.call(dt.rows().nodes());
    return [].slice.call(pane.querySelectorAll('.emp-row'));
}
function rowChecked(row) {
    var emp = row.querySelector('.emp-check');
    return !!(emp && emp.checked);
}
function pickedIds(pane) {
    var ids = [];
    var seen = {};
    paneRows(pane).forEach(function (row) {
        if (row.dataset.approved === '1') return;
        var emp = row.querySelector('.emp-check');
        if (!emp || !emp.checked) return;
        var id = String(emp.value);
        if (seen[id]) return;
        seen[id] = true;
        ids.push(id);
    });
    return ids;
}
function fillFormIds(form, ids) {
    if (!form) return;
    form.querySelectorAll('input.dt-picked').forEach(function (input) { input.remove(); });
    ids.forEach(function (id) {
        var hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'employee_ids[]';
        hidden.value = id;
        hidden.className = 'dt-picked';
        form.appendChild(hidden);
    });
}
function refreshPane(pane) {
    if (!pane.querySelector('.n-all')) return;
    var rows = paneRows(pane);
    var open = rows.filter(function (row) { return row.dataset.approved !== '1'; });
    var approved = rows.filter(function (row) { return row.dataset.approved === '1'; });
    var picked = open.filter(rowChecked);
    var left = open.filter(function (row) { return !rowChecked(row); });
    pane.querySelector('.n-all').textContent = open.length;
    pane.querySelector('.n-picked').textContent = picked.length;
    pane.querySelector('.n-left').textContent = left.length;
    var approvedCount = pane.querySelector('.n-approved');
    if (approvedCount) approvedCount.textContent = approved.length;
    var leftCount = pane.querySelector('.left-count');
    var pickedCount = pane.querySelector('.picked-count');
    if (leftCount) leftCount.textContent = left.length;
    if (pickedCount) pickedCount.textContent = picked.length;
    var leftMoney = pane.querySelector('.left-money');
    var pickedMoney = pane.querySelector('.picked-money');
    if (leftMoney) paintMoney(leftMoney, moneyParts(left));
    if (pickedMoney) paintMoney(pickedMoney, moneyParts(picked));
    var badge = document.querySelector('.tab-count[data-project="' + pane.dataset.project + '"]');
    if (badge) badge.textContent = left.length;
    syncDeptAllButton(pane);
}
function refreshAll() {
    var pickedTotal = 0;
    document.querySelectorAll('.project-pane').forEach(function (pane) {
        refreshPane(pane);
        var dt = paneTable(pane);
        if (dt) dt.draw(false);
        paneRows(pane).forEach(function (row) {
            if (rowChecked(row)) pickedTotal++;
        });
    });
    var label = document.getElementById('pickedLabel');
    if (label) label.textContent = 'المختار: ' + pickedTotal;
}
document.querySelectorAll('.project-pane').forEach(function (pane) {
    pane.querySelectorAll('.filter-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            pane.dataset.filter = tab.dataset.filter;
            pane.querySelectorAll('.filter-tab').forEach(function (item) { item.classList.remove('on'); });
            tab.classList.add('on');
            refreshPane(pane);
            var dt = paneTable(pane);
            if (dt) dt.draw();
        });
    });
});
function paneSelectable(pane) {
    return paneRows(pane).filter(function (row) {
        return row.dataset.approved !== '1' && row.querySelector('.emp-check');
    });
}
function paneAllPicked(pane) {
    var open = paneSelectable(pane);
    return open.length > 0 && open.every(rowChecked);
}
function setPanePicked(pane, checked) {
    paneSelectable(pane).forEach(function (row) {
        var emp = row.querySelector('.emp-check');
        if (emp) emp.checked = checked;
    });
    pane.querySelectorAll('.dept-toggle').forEach(function (box) { box.checked = checked; });
}
function syncDeptAllButton(pane) {
    var btn = pane.querySelector('.dept-all-btn');
    if (!btn) return;
    var allOn = paneAllPicked(pane);
    btn.classList.toggle('is-on', allOn);
    var label = btn.querySelector('.dept-all-label');
    var icon = btn.querySelector('i');
    if (label) label.textContent = allOn ? 'إلغاء الكل' : 'اختيار الكل';
    if (icon) icon.className = allOn ? 'fas fa-times me-1' : 'fas fa-check-double me-1';
}
document.querySelectorAll('.dept-all-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var pane = btn.closest('.project-pane');
        setPanePicked(pane, !paneAllPicked(pane));
        refreshAll();
    });
});
document.querySelectorAll('.dept-toggle').forEach(function (box) {
    box.addEventListener('change', function () {
        var pane = box.closest('.project-pane');
        paneRows(pane).forEach(function (row) {
            if (row.dataset.approved === '1') return;
            var emp = row.querySelector('.emp-check');
            if (emp && emp.dataset.department === box.dataset.department) emp.checked = box.checked;
        });
        refreshAll();
    });
});
document.querySelectorAll('.emp-check').forEach(function (emp) {
    emp.addEventListener('change', refreshAll);
});
var approveForm = null;
function moneyText(value) {
    return value.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}
document.querySelectorAll('.approve-open').forEach(function (button) {
    button.addEventListener('click', function () {
        approveForm = button.closest('form');
        var pane = button.closest('.project-pane');
        var ids = pickedIds(pane);
        fillFormIds(approveForm, ids);
        var rows = paneRows(pane).filter(rowChecked);
        var parts = moneyParts(rows);
        var empty = ids.length === 0;
        document.getElementById('approveEmpty').classList.toggle('d-none', !empty);
        document.getElementById('approveBody').classList.toggle('d-none', empty);
        document.getElementById('approveConfirm').classList.toggle('d-none', empty);
        document.getElementById('approveCount').textContent = ids.length;
        document.getElementById('approveLyd').textContent = moneyText(parts.lyd) + ' LYD';
        document.getElementById('approveUsd').textContent = moneyText(parts.usd) + ' USD';
        document.getElementById('approveUsdBox').style.display = parts.usd > 0 ? '' : 'none';
        var mealNote = document.getElementById('approveMealNote');
        if (mealNote) {
            var hasMeal = parts.meal > 0;
            mealNote.classList.toggle('d-none', !hasMeal);
            mealNote.textContent = hasMeal
                ? ('إجمالي الدينار يشمل بدل الإعاشة ' + moneyText(parts.meal) + ' LYD لموظفي الدولار.')
                : '';
        }
        bootstrap.Modal.getOrCreateInstance(document.getElementById('approveModal')).show();
    });
});
document.getElementById('approveConfirm').addEventListener('click', function () {
    if (!approveForm) return;
    var pane = approveForm.closest('.project-pane');
    fillFormIds(approveForm, pickedIds(pane));
    if (!approveForm.querySelector('input.dt-picked')) {
        alert('علّم موظفاً واحداً على الأقل');
        return;
    }
    approveForm.submit();
});
function submitPrint(detail) {
    var ids = [];
    document.querySelectorAll('.project-pane').forEach(function (pane) {
        paneRows(pane).forEach(function (row) {
            var emp = row.querySelector('.emp-check');
            if (emp && emp.checked) ids.push(emp);
        });
    });
    if (!ids.length) { alert('علّم موظفاً واحداً على الأقل'); return; }
    var box = document.getElementById('printIds');
    box.innerHTML = '';
    ids.forEach(function (emp) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'employee_ids[]';
        input.value = emp.value;
        box.appendChild(input);
    });
    document.getElementById('printDetail').value = detail ? '1' : '0';
    document.getElementById('printForm').submit();
}
function showEmployeeDetails(employeeId) {
    var body = document.getElementById('modalEmployeeContent');
    body.innerHTML = '<div class="text-center py-4">جاري تحميل بيانات الموظف...</div>';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('employeeDetailModal')).show();
    fetch('{{ url('/employee-payroll-details') }}/' + employeeId + '?month={{ $month }}')
        .then(function (response) { if (!response.ok) throw new Error('تعذر التحميل'); return response.text(); })
        .then(function (html) { body.innerHTML = html; })
        .catch(function () { body.innerHTML = '<div class="alert alert-danger">تعذر تحميل تفاصيل المرتب</div>'; });
}
document.querySelectorAll('.exclude-btn').forEach(function (button) {
    button.addEventListener('click', function () {
        document.getElementById('exclusionEmployee').value = button.dataset.id;
        document.getElementById('exclusionTitle').textContent = button.dataset.excluded === '1' ? 'إلغاء الاستثناء' : 'استثناء من الصرف';
        document.getElementById('exclusionText').textContent = button.dataset.name;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('exclusionModal')).show();
    });
});
document.querySelectorAll('.tab-arrow').forEach(function (button) {
    button.addEventListener('click', function () {
        var strip = document.getElementById('projTabs');
        var delta = 280 * Number(button.dataset.dir);
        if (getComputedStyle(strip).direction === 'rtl') delta = -delta;
        strip.scrollBy({ left: delta, behavior: 'smooth' });
    });
});
document.querySelectorAll('.project-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        var pane = form.closest('.project-pane');
        var ids = pickedIds(pane);
        fillFormIds(form, ids);
        if (ids.length === 0) {
            event.preventDefault();
            alert('علّم موظفاً واحداً على الأقل');
        }
    });
});
document.addEventListener('DOMContentLoaded', function () {
    if (!window.jQuery || !jQuery.fn.DataTable) return;
    jQuery.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (!settings.nTable.classList.contains('batch-table')) return true;
        var row = new jQuery.fn.dataTable.Api(settings).row(dataIndex).node();
        if (!row) return true;
        var pane = settings.nTable.closest('.project-pane');
        var filter = pane ? (pane.dataset.filter || 'all') : 'all';
        var approvedRow = row.dataset.approved === '1';
        if (filter === 'approved') return approvedRow;
        if (approvedRow) return false;
        var box = row.querySelector('.emp-check');
        var checked = !!(box && box.checked);
        if (filter === 'picked') return checked;
        if (filter === 'left') return !checked;
        return true;
    });
    function columnIsEmpty(table, index) {
        var cells = table.querySelectorAll('tbody td:nth-child(' + (index + 1) + ')');
        if (!cells.length) return false;
        return [].every.call(cells, function (cell) {
            var order = cell.getAttribute('data-order');
            if (order !== null && order !== '') {
                var amount = parseFloat(order);
                return !isNaN(amount) && amount === 0;
            }
            var text = cell.textContent.replace(/\s+/g, ' ').trim();
            return text === '' || text === '—' || text === '-' || text === '0' || text === '0.00';
        });
    }
    jQuery('table.batch-table').each(function () {
        var table = this;
        var hidden = {};
        [9, 10, 11, 12, 14].forEach(function (index) {
            if (columnIsEmpty(table, index)) hidden[index] = true;
        });
        var hiddenTargets = Object.keys(hidden).map(Number);
        var columnDefs = [
            { orderable: false, searchable: false, targets: [0, 1, 15] }
        ];
        if (hiddenTargets.length) columnDefs.push({ visible: false, targets: hiddenTargets });
        jQuery(table).DataTable({
            paging: false,
            lengthChange: false,
            pageLength: -1,
            order: [],
            autoWidth: false,
            columnDefs: columnDefs,
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    className: 'btn btn-success btn-sm',
                    exportOptions: {
                        columns: function (idx) { return idx > 0 && idx < 15 && !hidden[idx]; },
                        format: { body: function (data) { return jQuery('<div>').html(data).text().trim(); } }
                    }
                }
            ],
            language: {
                zeroRecords: 'لا توجد سجلات مطابقة',
                info: 'عرض كل السجلات (_TOTAL_)',
                infoEmpty: 'لا توجد سجلات',
                infoFiltered: '(من أصل _MAX_)',
                search: '',
                searchPlaceholder: 'بحث بالاسم أو الرقم الوظيفي'
            },
            dom: '<"dt-toolbar"fB>rt<"bottom-bar d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3"i>',
            drawCallback: function () {
                var api = this.api();
                var number = api.page.info().start;
                api.rows({ page: 'current' }).every(function () {
                    var cell = this.node().querySelector('.row-no');
                    if (cell) cell.textContent = ++number;
                });
            }
        });
    });
    var tabs = document.getElementById('projTabs');
    if (tabs) {
        tabs.addEventListener('shown.bs.tab', function (event) {
            var pane = document.querySelector(event.target.getAttribute('data-bs-target'));
            var dt = pane && paneTable(pane);
            if (dt) dt.columns.adjust();
        });
    }
    document.querySelectorAll('.emp-search').forEach(function (input) {
        input.addEventListener('input', function () {
            var pane = input.closest('.project-pane');
            var dt = paneTable(pane);
            if (dt) dt.search(input.value).draw();
        });
    });
    document.querySelectorAll('.tab-print-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            printProjectPane(button.closest('.project-pane'));
        });
    });
    refreshAll();
});
function printProjectPane(pane) {
    if (!pane) return;
    var table = pane.querySelector('table.batch-table');
    if (!table) return;
    var dt = paneTable(pane);
    var rows = dt ? [].slice.call(dt.rows({ search: 'applied' }).nodes()) : paneRows(pane);
    var openRows = rows.filter(function (row) { return row.dataset.approved !== '1'; });
    var parts = moneyParts(openRows);
    var approved = rows.filter(function (row) { return row.dataset.approved === '1'; }).length;
    var companyName = @json(config('app.company_name', 'شركة القمم العالية القابضة'));
    var monthLabel = @json(\Carbon\Carbon::parse($month)->translatedFormat('F Y'));
    var printedAt = @json(now()->timezone('Africa/Cairo')->format('Y-m-d H:i'));
    var logoUrl = @json(asset('/img/logoo.jpg'));
    var projectName = pane.dataset.projectName || '';
    var head = table.querySelector('thead').cloneNode(true);
    head.querySelectorAll('th:first-child, th:last-child').forEach(function (cell) { cell.remove(); });
    var bodyHtml = '';
    rows.forEach(function (row, index) {
        var tr = row.cloneNode(true);
        tr.querySelectorAll('td:first-child, td:last-child').forEach(function (cell) { cell.remove(); });
        var number = tr.querySelector('.row-no');
        if (number) number.textContent = index + 1;
        bodyHtml += tr.outerHTML;
    });
    var mealCard = parts.meal > 0
        ? '<div class="stat meal"><span>بدل إعاشة الدولار</span><bdi dir="ltr">' + moneyText(parts.meal) + ' LYD</bdi></div>'
        : '';
    var win = window.open('', '_blank');
    if (!win) { alert('اسمح بالنوافذ المنبثقة للطباعة'); return; }
    win.document.write('<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>' + projectName + '</title>');
    win.document.write('<style>'
        + '*{box-sizing:border-box}body{font-family:Tahoma,"Segoe UI",Arial,sans-serif;color:#0f172a;margin:0;padding:18px;background:#fff}'
        + '.head{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:14px 18px;border:1px solid #d4af37;border-radius:16px;background:linear-gradient(135deg,#06281f,#0f766e 55%,#7c2d12);color:#fff}'
        + '.head img{width:78px;height:78px;object-fit:cover;border-radius:50%;background:#fff;padding:4px;border:3px solid #facc15}'
        + '.head .brand{text-align:center;flex:1}.head h1{margin:0;font-size:22px}.head p{margin:4px 0 0;font-weight:700;color:#fde68a}'
        + '.meta{text-align:center;min-width:140px;font-weight:800}.meta span{display:block;font-size:12px;opacity:.85}'
        + '.stats{display:flex;gap:10px;margin:16px 0 14px;flex-wrap:wrap}'
        + '.stat{flex:1;min-width:140px;border-radius:12px;padding:10px 8px;text-align:center;color:#fff;font-weight:800}'
        + '.stat span{display:block;font-size:12px;opacity:.9}.stat bdi{display:block;margin-top:4px;font-size:16px;color:#fde68a}'
        + '.stat.count{background:#1e3a8a}.stat.done{background:#334155}.stat.lyd{background:#14532d}.stat.usd{background:#0f766e}.stat.meal{background:#9a3412}'
        + 'table{width:100%;border-collapse:collapse;font-size:11.5px}th,td{border:1px solid #cbd5e1;padding:6px 5px;text-align:center}'
        + 'thead th{background:#0f172a;color:#fff}tbody tr:nth-child(even){background:#f8fafc}'
        + '.foot{margin-top:12px;display:flex;justify-content:space-between;font-size:11px;color:#64748b;font-weight:700}'
        + '@page{size:A4 landscape;margin:10mm}'
        + '</style></head><body>');
    win.document.write('<div class="head">');
    win.document.write('<img src="' + logoUrl + '" alt="شعار الشركة" onerror="this.style.display=\'none\'">');
    win.document.write('<div class="brand"><h1>' + companyName + '</h1><p>كشف اعتماد جزئي للمرتبات</p></div>');
    win.document.write('<div class="meta"><span>المشروع</span>' + projectName + '<span style="margin-top:8px">الشهر</span>' + monthLabel + '</div>');
    win.document.write('</div>');
    win.document.write('<div class="stats">');
    win.document.write('<div class="stat count"><span>الموظفون في الجدول</span><bdi dir="ltr">' + rows.length + '</bdi></div>');
    win.document.write('<div class="stat done"><span>المعتمدون سابقاً</span><bdi dir="ltr">' + approved + '</bdi></div>');
    win.document.write('<div class="stat lyd"><span>إجمالي الدينار</span><bdi dir="ltr">' + moneyText(parts.lyd) + ' LYD</bdi></div>');
    win.document.write('<div class="stat usd"><span>إجمالي الدولار</span><bdi dir="ltr">' + moneyText(parts.usd) + ' USD</bdi></div>');
    win.document.write(mealCard);
    win.document.write('</div>');
    win.document.write('<table><thead>' + head.innerHTML + '</thead><tbody>' + bodyHtml + '</tbody></table>');
    win.document.write('<div class="foot"><span>إجمالي الدينار يشمل بدل إعاشة موظفي الدولار إن وجد</span><span>تاريخ الطباعة: ' + printedAt + '</span></div>');
    win.document.write('<' + 'script>window.addEventListener("afterprint",function(){window.close();});window.onafterprint=function(){window.close();};<' + '/script>');
    win.document.write('</body></html>');
    win.document.close();
    win.focus();
    win.onafterprint = function () { try { win.close(); } catch (e) {} };
    setTimeout(function () { win.print(); }, 250);
}
refreshAll();
</script>
@endsection
