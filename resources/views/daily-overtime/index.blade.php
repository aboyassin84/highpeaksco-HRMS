@extends('layouts.app')
@section('title', 'الإضافي اليومي')

@section('content')
<style>
    .dot-wrap { padding: 4px 6px 24px; }
    .dot-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #0e7490 100%);
        border-radius: 20px; color:#fff; padding:20px 24px;
    }
    .dot-tabs { display:flex; gap:8px; background:rgba(255,255,255,.12); padding:5px; border-radius:14px; min-width:260px; }
    .dot-tabs a { flex:1; text-align:center; padding:9px 12px; border-radius:10px; text-decoration:none; color:#fff; font-weight:700; }
    .dot-tabs a.active { background:#fff; color:#0e7490; }
    .dot-panel { background:#fff; border:1px solid #e8eef5; border-radius:18px; padding:18px 20px; box-shadow:0 8px 24px rgba(15,23,42,.04); }
    .dot-label { font-size:.75rem; font-weight:800; color:#64748b; margin-bottom:8px; letter-spacing:.02em; }
    .dot-field .form-control, .dot-field .form-select, .dot-hour-card .form-select, .dot-hour-card .form-control {
        min-height:48px; border-radius:12px !important; border:1px solid #dbe3ee !important;
        background:#f8fafc; font-weight:600; padding:10px 14px;
    }
    .dot-field .form-control:focus, .dot-field .form-select:focus {
        background:#fff; border-color:#0e7490 !important; box-shadow:0 0 0 4px rgba(14,116,144,.12);
    }
    .dot-hour-card {
        border:1px solid #e2e8f0; border-radius:16px; padding:14px; background:#f8fafc; height:100%;
    }
    .dot-hour-card.is-special { background:#fffbeb; border-color:#fde68a; }
    .dot-file {
        display:flex; align-items:center; gap:10px; min-height:48px; border:1px dashed #94a3b8;
        border-radius:12px; padding:10px 14px; cursor:pointer; background:#fff; font-weight:600; color:#334155;
    }
    .dot-file:hover { border-color:#0e7490; color:#0e7490; background:#f0fdfa; }
    .dot-file input { display:none; }
    .dot-badge { border-radius:999px; padding:4px 10px; font-size:.72rem; font-weight:700; }
    .dot-badge.pending { background:#fef3c7; color:#92400e; }
    .dot-badge.approved { background:#d1fae5; color:#065f46; }
    .dot-badge.applied { background:#dbeafe; color:#1e40af; }
    .dot-badge.cancelled { background:#fee2e2; color:#991b1b; }
    .dot-search-list {
        position:absolute; z-index:50; right:0; left:0; top:calc(100% - 2px);
        background:#fff; border:1px solid #e2e8f0; border-radius:0 0 12px 12px;
        max-height:240px; overflow:auto; box-shadow:0 16px 30px rgba(15,23,42,.12);
    }
    .dot-search-list button { display:block; width:100%; text-align:right; border:0; background:#fff; padding:11px 14px; }
    .dot-search-list button:hover { background:#ecfeff; }
    .dot-muted { color:#94a3b8; font-size:.8rem; }
    .dot-stat { background:#f8fafc; border-radius:14px; padding:14px 16px; border:1px solid #e2e8f0; }
    .dot-stat b { display:block; font-size:1.2rem; color:#0f172a; }
    #dotTable_wrapper .dt-buttons { margin-bottom:10px; }
    #dotTable_wrapper .dt-buttons .btn { margin-left:6px; border-radius:10px; }
    table.dataTable thead th { background:#0f172a !important; color:#fff !important; text-align:center !important; }
    #dotTable, #dotTotalsTable, #dotTable td, #dotTotalsTable td { text-align:center; vertical-align:middle; }
    .dot-name-btn { background:none; border:0; color:#0e7490; font-weight:800; padding:0; }
    .dot-name-btn:hover { text-decoration:underline; color:#0f172a; }
    .dot-days-modal .modal-content { border:0; border-radius:22px; overflow:hidden; }
    .dot-days-head { background:linear-gradient(135deg,#0f172a,#0e7490); color:#fff; padding:22px 24px; }
    .dot-days-head h5 { margin:0; font-weight:800; }
    .dot-days-meta { display:flex; flex-wrap:wrap; gap:10px; margin-top:12px; }
    .dot-days-meta span { background:rgba(255,255,255,.14); border-radius:999px; padding:5px 12px; font-size:.8rem; font-weight:700; }
    .dot-day-table { width:100%; border-collapse:separate; border-spacing:0 8px; }
    .dot-day-table th { font-size:.75rem; color:#64748b; text-align:center; padding:4px 8px; }
    .dot-day-table td { text-align:center; background:#f8fafc; padding:12px 10px; font-weight:700; }
    .dot-day-table td:first-child { border-radius:12px 0 0 12px; }
    .dot-day-table td:last-child { border-radius:0 12px 12px 0; }
    .dot-rate-1-5 { color:#0e7490; }
    .dot-rate-2 { color:#b45309; }
    .dot-confirm .modal-content { border:0; border-radius:22px; overflow:hidden; }
    .dot-confirm-head {
        background: linear-gradient(135deg, #0f172a, #0e7490); color:#fff; padding:22px 22px 18px; text-align:center;
    }
    .dot-confirm-head i { font-size:2rem; color:#fbbf24; }
    .dot-confirm-list { padding: 8px 0; }
    .dot-confirm-list .row-line {
        display:flex; justify-content:space-between; gap:12px; padding:11px 0;
        border-bottom:1px dashed #e2e8f0; font-weight:600;
    }
    .dot-confirm-list .row-line span { color:#64748b; font-weight:700; }
</style>

<div class="dot-wrap">
    <div class="dot-hero mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-white-50 small mb-1">تسجيل ساعات — بدون أثر على الراتب حتى التطبيق</div>
                <h3 class="mb-0 fw-bold"><i class="fas fa-clock me-2"></i> الإضافي اليومي</h3>
            </div>
            <div class="dot-tabs">
                <a class="{{ $tab !== 'totals' ? 'active' : '' }}" href="{{ route('daily-overtime.index', ['project_id'=>$selectedProjectId, 'work_date'=>$workDate, 'tab'=>'entry']) }}">التفصيلي</a>
                <a class="{{ $tab === 'totals' ? 'active' : '' }}" href="{{ route('daily-overtime.index', ['project_id'=>$selectedProjectId, 'month'=>$month, 'tab'=>'totals']) }}">الإجماليات</a>
            </div>
        </div>
    </div>

    @include('partials.alerts')

    @if($tab !== 'totals')
        <form method="get" class="dot-panel mb-3" id="dotFilter">
            <input type="hidden" name="tab" value="entry">
            <div class="row g-3">
                <div class="col-md-6 dot-field">
                    <div class="dot-label">المشروع المسموح</div>
                    <select name="project_id" class="form-select" onchange="this.form.submit()" required>
                        <option value="">— اختر المشروع —</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" @selected($selectedProjectId == $project->id)>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 dot-field">
                    <div class="dot-label">اليوم</div>
                    <input type="date" name="work_date" class="form-control" value="{{ $workDate }}" max="{{ $maxDate }}" onchange="this.form.submit()">
                </div>
            </div>
        </form>

        @if($selectedProjectId)
        <div class="dot-panel mb-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-user-plus me-2 text-info"></i>تسجيل موظف</h6>
            <form id="dotEntryForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
                <input type="hidden" name="work_date" value="{{ $workDate }}">
                <div class="row g-3">
                    <div class="col-12 dot-field position-relative">
                        <div class="dot-label">الموظف (الاسم أو الرقم الوظيفي)</div>
                        <input type="hidden" name="employee_id" id="employee_id">
                        <input type="text" id="employeeSearch" class="form-control" placeholder="اكتب الاسم أو الرقم الوظيفي ثم اختر من القائمة" autocomplete="off">
                        <div id="employeeResults" class="dot-search-list" style="display:none;"></div>
                        <div id="selectedEmployee" class="small mt-1 text-success fw-bold"></div>
                    </div>
                    <div class="col-md-12">
                        <div class="dot-hour-card is-special">
                            <div class="dot-label">ساعات الإضافي المميز</div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="special_hours" id="special_hours" class="form-control" step="0.25" min="0.25" max="24" placeholder="0" required>
                                </div>
                                <div class="col-6">
                                    <select name="rate_multiplier" id="rateMultiplier" class="form-select" required>
                                        <option value="1.5">ساعة ونصف</option>
                                        <option value="2">ساعتين</option>
                                    </select>
                                </div>
                            </div>
                            <div class="dot-muted mt-2">كل الإضافي مميز: ساعة ونصف أو ساعتين</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="dot-label">صورة الموافقة <span class="text-danger">*</span></div>
                        <label class="dot-file">
                            <input type="file" name="approval_document" id="approval_document" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                            <i class="fas fa-cloud-arrow-up"></i>
                            <span id="fileLabel">اضغط لاختيار الصورة أو PDF</span>
                        </label>
                    </div>
                    <div class="col-md-6 dot-field">
                        <div class="dot-label">ملاحظة (اختياري)</div>
                        <input type="text" name="notes" class="form-control" maxlength="1000" placeholder="سبب الإضافي / رقم الطلب">
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
                    <p class="dot-muted mb-0"><i class="fas fa-info-circle me-1"></i> لا يُحسب مبلغ هنا. القيمة تظهر حية في تبويب الإجماليات.</p>
                    <button type="submit" class="btn btn-info text-white px-4" id="saveBtn">
                        <i class="fas fa-save me-1"></i> حفظ ثم موظف التالي
                    </button>
                </div>
            </form>
        </div>

        <div class="dot-panel">
            <h6 class="fw-bold mb-3">سجلات اليوم</h6>
            <table id="dotTable" class="table table-striped table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>الموظف</th>
                        <th>الساعات</th>
                        <th>المعامل</th>
                        <th>المجموع</th>
                        <th>الحالة</th>
                        <th>المستند</th>
                        <th>أدخل</th>
                        <th class="no-export">إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                        @include('daily-overtime.partials.row', ['record' => $record, 'canEditApproved' => $canEditApproved])
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($audits->isNotEmpty())
        <div class="dot-panel mt-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-clock-rotate-left me-2"></i>سجل التعديلات والإلغاء</h6>
            <ul class="list-unstyled mb-0 small">
                @foreach($audits as $audit)
                    <li class="border-bottom py-2">
                        <strong>{{ $audit->actionLabel() }}</strong>
                        — {{ $audit->employee->name ?? '—' }}
                        <span class="text-muted">بواسطة {{ $audit->user->name ?? '' }} · {{ $audit->created_at->format('Y-m-d H:i') }}</span>
                        @if($audit->notes)<div class="text-muted">{{ $audit->notes }}</div>@endif
                    </li>
                @endforeach
            </ul>
        </div>
        @endif
        @endif
    @else
        <form method="get" class="dot-panel mb-3">
            <input type="hidden" name="tab" value="totals">
            <div class="row g-3">
                <div class="col-md-6 dot-field">
                    <div class="dot-label">المشروع</div>
                    <select name="project_id" class="form-select" onchange="this.form.submit()">
                        <option value="">— اختر المشروع —</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" @selected($selectedProjectId == $project->id)>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 dot-field">
                    <div class="dot-label">الشهر</div>
                    <input type="month" name="month" class="form-control" value="{{ $month }}" onchange="this.form.submit()">
                </div>
            </div>
            <p class="dot-muted mt-3 mb-0">المبالغ تُحسب من راتب الموظف الحالي حتى لحظة التطبيق الفعلي.</p>
        </form>

        @if($selectedProjectId && $totalsMeta)
            <div class="row g-3 mb-3">
                <div class="col-md-3"><div class="dot-stat">موظفون<b>{{ $totalsMeta['employees'] }}</b></div></div>
                <div class="col-md-3"><div class="dot-stat">ساعات<b>{{ number_format($totalsMeta['hours'], 2) }}</b></div></div>
                <div class="col-md-3"><div class="dot-stat">سجلات<b>{{ $totalsMeta['records'] }}</b></div></div>
                <div class="col-md-3"><div class="dot-stat">إجمالي حيّ<b>{{ number_format($totalsMeta['amount'], 2) }}</b></div></div>
            </div>
            <div class="dot-panel">
                <table id="dotTotalsTable" class="table table-striped table-hover align-middle w-100">
                    <thead>
                        <tr>
                            <th>الموظف</th>
                            <th>الراتب الحالي</th>
                            <th>قيمة اليوم</th>
                            <th>الساعات</th>
                            <th>أيام</th>
                            <th>الإجمالي الحيّ</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($totals as $index => $row)
                            <tr>
                                <td>
                                    <button type="button" class="dot-name-btn" onclick="openEmployeeDays({{ $index }})">
                                        {{ $row['employee']->name }}
                                    </button>
                                    <div class="dot-muted">{{ $row['employee']->job_number }}</div>
                                </td>
                                <td>{{ number_format($row['base_salary'], 2) }} {{ $row['currency'] }}</td>
                                <td>{{ number_format($row['daily_rate'], 2) }}</td>
                                <td>{{ number_format($row['regular_hours'] + $row['special_hours'], 2) }}</td>
                                <td>{{ $row['days'] }}</td>
                                <td class="fw-bold">{{ number_format($row['amount'], 2) }} {{ $row['currency'] }}</td>
                                <td class="small">
                                    @if($row['applied']) مطبّق: {{ $row['applied'] }} @endif
                                    @if($row['approved']) معتمد: {{ $row['approved'] }} @endif
                                    @if($row['pending']) مسجّل: {{ $row['pending'] }} @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="modal fade dot-days-modal" id="employeeDaysModal" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="dot-days-head">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="small opacity-75">تفصيل الإضافي اليومي</div>
                                    <h5 id="daysEmpName">—</h5>
                                    <div class="small mt-1" id="daysEmpJob"></div>
                                </div>
                                <div class="no-print d-flex gap-2">
                                    <button type="button" class="btn btn-light btn-sm fw-bold" onclick="printEmployeeDays()">
                                        <i class="fas fa-print me-1"></i> طباعة
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                            </div>
                            <div class="dot-days-meta">
                                <span id="daysMonth"></span>
                                <span id="daysHours"></span>
                                <span id="daysAmount"></span>
                            </div>
                        </div>
                        <div class="modal-body px-4 pb-4">
                            <div id="employeeDaysPrint">
                                <table class="dot-day-table">
                                    <thead>
                                        <tr>
                                            <th>اليوم</th>
                                            <th>الساعات</th>
                                            <th>المعامل</th>
                                            <th>القيمة</th>
                                            <th>الحالة</th>
                                        </tr>
                                    </thead>
                                    <tbody id="daysBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>

@if($tab !== 'totals' && $selectedProjectId)
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="editForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h6 class="modal-title">تعديل الإضافي</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="dot-label">ساعات الإضافي المميز</div>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="special_hours" id="edit_special" class="form-control" step="0.25" min="0.25" max="24" required>
                        </div>
                        <div class="col-6">
                            <select name="rate_multiplier" class="form-select" id="edit_mult" required>
                                <option value="1.5">ساعة ونصف</option>
                                <option value="2">ساعتين</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="dot-label">مستند بديل (اختياري)</div>
                    <input type="file" name="approval_document" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf">
                </div>
                <div>
                    <div class="dot-label">ملاحظة</div>
                    <input type="text" name="notes" id="edit_notes" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-info text-white">حفظ التعديل</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade dot-confirm" id="saveConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="dot-confirm-head">
                <i class="fas fa-triangle-exclamation mb-2 d-block"></i>
                <h5 class="mb-1 fw-bold">تأكيد حفظ الإضافي</h5>
                <div class="small opacity-75">راجع البيانات قبل الحفظ. لا يُحتسب مبلغ على الراتب الآن.</div>
            </div>
            <div class="modal-body px-4">
                <div class="dot-confirm-list">
                    <div class="row-line"><span>الموظف</span><strong id="cfmEmployee">—</strong></div>
                    <div class="row-line"><span>اليوم</span><strong id="cfmDate">{{ $workDate }}</strong></div>
                    <div class="row-line"><span>الساعات</span><strong id="cfmSpecial">0</strong></div>
                    <div class="row-line"><span>المعامل</span><strong id="cfmMult">—</strong></div>
                    <div class="row-line"><span>المستند</span><strong id="cfmFile">—</strong></div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">رجوع للتعديل</button>
                <button type="button" class="btn btn-info text-white px-4" id="confirmSaveBtn">
                    <i class="fas fa-check me-1"></i> تأكيد الحفظ
                </button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
function initDotTable(selector, title) {
    if (!$(selector).length || !$.fn.DataTable) return;
    if ($.fn.DataTable.isDataTable(selector)) $(selector).DataTable().destroy();
    $(selector).DataTable({
        language: {
            emptyTable: 'لا توجد بيانات متاحة في الجدول',
            loadingRecords: 'جارٍ التحميل...',
            processing: 'جارٍ المعالجة...',
            lengthMenu: 'أظهر _MENU_ مدخلات',
            zeroRecords: 'لم يعثر على أية سجلات',
            info: 'إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل',
            infoEmpty: 'يعرض 0 إلى 0 من أصل 0 سجل',
            infoFiltered: '(منتقاة من مجموع _MAX_ مُدخل)',
            search: 'ابحث:',
            paginate: { first: 'الأول', previous: 'السابق', next: 'التالي', last: 'الأخير' }
        },
        responsive: true,
        pageLength: 25,
        order: [],
        dom: "<'d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2'Bf>rtip",
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success btn-sm',
                title: title,
                exportOptions: { columns: ':not(.no-export)', format: { body: d => $('<div>').html(d).text().trim() } }
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> طباعة',
                className: 'btn btn-primary btn-sm',
                title: title,
                exportOptions: { columns: ':not(.no-export)' }
            }
        ],
        columnDefs: [
            { className: 'dt-center', targets: '_all' },
            { orderable: false, targets: -1 }
        ]
    });
}

@php
    $totalsRowsJson = collect($totals ?? [])->map(function ($row) {
        return [
            'employee' => [
                'name' => $row['employee']->name ?? '',
                'job_number' => $row['employee']->job_number ?? '',
            ],
            'regular_hours' => $row['regular_hours'],
            'special_hours' => $row['special_hours'],
            'amount' => $row['amount'],
            'currency' => $row['currency'],
            'details' => $row['details'] ?? [],
        ];
    })->values();
@endphp
const totalsRows = @json($totalsRowsJson);
const totalsMonth = @json($month ?? '');
const totalsProject = @json(optional($projects->firstWhere('id', $selectedProjectId))->name);
const companyName = @json(config('app.company_name', 'شركة القمم العالية القابضة'));
let currentDaysRow = null;

function rateClass(label) {
    if (label === 'ساعتين') return 'dot-rate-2';
    return 'dot-rate-1-5';
}

function escHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (ch) {
        return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]);
    });
}

window.openEmployeeDays = function(index) {
    const row = totalsRows[index];
    if (!row) return;
    currentDaysRow = row;
    const emp = row.employee || {};
    $('#daysEmpName').text(emp.name || '—');
    $('#daysEmpJob').text((emp.job_number || '') + (totalsProject ? ' · ' + totalsProject : ''));
    const hoursText = Number(row.regular_hours + row.special_hours).toFixed(2) + ' ساعة';
    const amountText = Number(row.amount).toFixed(2) + ' ' + (row.currency || '');
    $('#daysMonth').text(totalsMonth);
    $('#daysHours').text(hoursText);
    $('#daysAmount').text(amountText);
    const body = $('#daysBody').empty();
    (row.details || []).forEach(function (day) {
        body.append(
            '<tr>' +
                '<td>' + escHtml(day.date || '—') + '</td>' +
                '<td>' + Number(day.hours).toFixed(2) + '</td>' +
                '<td class="' + rateClass(day.rate_label) + '">' + escHtml(day.rate_label || '—') + '</td>' +
                '<td>' + Number(day.amount).toFixed(2) + ' ' + escHtml(row.currency || '') + '</td>' +
                '<td>' + escHtml(day.status || '') + '</td>' +
            '</tr>'
        );
    });
    new bootstrap.Modal('#employeeDaysModal').show();
};

window.printEmployeeDays = function() {
    const row = currentDaysRow;
    if (!row) return;
    const emp = row.employee || {};
    const currency = row.currency || '';
    const hoursText = Number(row.regular_hours + row.special_hours).toFixed(2);
    const amountText = Number(row.amount).toFixed(2);
    const rowsHtml = (row.details || []).map(function (day) {
        const rate = day.rate_label || '—';
        const color = rate === 'ساعتين' ? '#b45309' : '#0e7490';
        return '<tr>' +
            '<td>' + escHtml(day.date || '—') + '</td>' +
            '<td>' + Number(day.hours).toFixed(2) + '</td>' +
            '<td style="color:' + color + ';font-weight:800">' + escHtml(rate) + '</td>' +
            '<td>' + Number(day.amount).toFixed(2) + ' ' + escHtml(currency) + '</td>' +
            '<td>' + escHtml(day.status || '') + '</td>' +
        '</tr>';
    }).join('');
    const html = `<!DOCTYPE html><html lang="ar" dir="rtl"><head>
<meta charset="utf-8">
<title>تفصيل الإضافي — ${escHtml(emp.name || '')}</title>
<style>
@page { size: A4; margin: 14mm; }
body { font-family: Tahoma, Arial, sans-serif; color:#0f172a; background:#fff; margin:0; }
.sheet { border:2px solid #0f172a; border-radius:18px; overflow:hidden; }
.head { background:#0f172a; color:#fff; text-align:center; padding:22px 18px 18px; }
.head .co { font-size:13px; opacity:.85; }
.head h1 { margin:8px 0 0; font-size:22px; }
.meta { display:flex; flex-wrap:wrap; gap:8px; justify-content:center; padding:14px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; }
.meta span { background:#fff; border:1px solid #dbe3ee; border-radius:999px; padding:6px 12px; font-size:12px; font-weight:700; }
.emp { text-align:center; padding:16px 16px 8px; }
.emp b { display:block; font-size:20px; }
.emp small { color:#64748b; }
table { width:100%; border-collapse:collapse; margin:8px 16px 16px; width:calc(100% - 32px); }
th { background:#0f172a; color:#fff; padding:10px 8px; font-size:12px; }
td { text-align:center; padding:11px 8px; border-bottom:1px solid #e2e8f0; font-weight:700; font-size:13px; }
tr:nth-child(even) td { background:#f8fafc; }
.foot { display:flex; justify-content:space-between; padding:12px 18px 18px; font-size:12px; color:#64748b; }
.tot { font-weight:800; color:#0f172a; }
@media print { body { -webkit-print-color-adjust:exact; print-color-adjust:exact; } }
</style></head><body>
<div class="sheet">
  <div class="head">
    <div class="co">${escHtml(companyName)}</div>
    <h1>كشف تفصيل الإضافي اليومي</h1>
  </div>
  <div class="emp">
    <b>${escHtml(emp.name || '—')}</b>
    <small>${escHtml([emp.job_number, totalsProject].filter(Boolean).join(' · '))}</small>
  </div>
  <div class="meta">
    <span>الشهر: ${escHtml(totalsMonth)}</span>
    <span>الساعات: ${hoursText}</span>
    <span>الإجمالي: ${amountText} ${escHtml(currency)}</span>
    <span>الأيام: ${(row.details || []).length}</span>
  </div>
  <table>
    <thead><tr><th>اليوم</th><th>الساعات</th><th>المعامل</th><th>القيمة</th><th>الحالة</th></tr></thead>
    <tbody>${rowsHtml || '<tr><td colspan="5">لا توجد أيام</td></tr>'}</tbody>
  </table>
  <div class="foot">
    <span>طُبع بتاريخ ${escHtml(new Date().toLocaleString('ar-LY'))}</span>
    <span class="tot">الإجمالي الحيّ ${amountText} ${escHtml(currency)}</span>
  </div>
</div>
</body></html>`;
    let frame = document.getElementById('dotDaysPrintFrame');
    if (frame) frame.remove();
    frame = document.createElement('iframe');
    frame.id = 'dotDaysPrintFrame';
    frame.setAttribute('aria-hidden', 'true');
    frame.style.cssText = 'position:fixed;inset:0;width:0;height:0;border:0;opacity:0;';
    document.body.appendChild(frame);
    const doc = frame.contentWindow.document;
    doc.open();
    doc.write(html);
    doc.close();
    setTimeout(function () {
        frame.contentWindow.focus();
        frame.contentWindow.print();
    }, 250);
};

$(function(){
    initDotTable('#dotTable', 'سجلات الإضافي اليومي');
    initDotTable('#dotTotalsTable', 'إجماليات الإضافي اليومي');
});
</script>
@if($tab !== 'totals' && $selectedProjectId)
<script>
(function(){
    const storeUrl = @json(route('daily-overtime.store'));
    const updateUrlTpl = @json(url('daily-overtime'));
    const saveModal = new bootstrap.Modal('#saveConfirmModal');
    const employees = @json($employeesJson);

    function renderEmployees(q) {
        q = (q || '').toString().toLowerCase().trim();
        const box = $('#employeeResults').empty();
        const rows = employees.filter(function (emp) {
            return !q || emp.text.toLowerCase().indexOf(q) !== -1;
        }).slice(0, 40);
        if (!rows.length) {
            box.append('<div class="p-2 text-muted">لا نتائج</div>').show();
            return;
        }
        rows.forEach(function (emp) {
            const btn = $('<button type="button"/>').text(emp.text + (emp.has_shift ? '' : ' — بلا شيفت'));
            if (!emp.has_shift) btn.prop('disabled', true).css('opacity', 0.5);
            btn.on('click', function () {
                $('#employee_id').val(emp.id);
                $('#employeeSearch').val(emp.text);
                $('#selectedEmployee').text(emp.text);
                box.hide();
            });
            box.append(btn);
        });
        box.show();
    }

    $('#employeeSearch').on('focus input', function () {
        renderEmployees($(this).val());
    });
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#employeeSearch, #employeeResults').length) {
            $('#employeeResults').hide();
        }
    });

    $('#approval_document').on('change', function(){
        const name = this.files && this.files[0] ? this.files[0].name : 'اضغط لاختيار الصورة أو PDF';
        $('#fileLabel').text(name);
    });

    function collectEntry() {
        const empId = $('#employee_id').val();
        const empText = $('#selectedEmployee').text() || $('#employeeSearch').val();
        const special = parseFloat($('[name=special_hours]').val() || 0);
        const file = document.getElementById('approval_document').files[0];
        const multText = $('#rateMultiplier option:selected').text();
        return { empId, empText, special, file, multText };
    }

    $('#dotEntryForm').on('submit', function(e){
        e.preventDefault();
        const data = collectEntry();
        if (!data.empId) {
            Swal.fire('تنبيه', 'اختر الموظف من القائمة', 'warning');
            return;
        }
        if (data.special <= 0) {
            Swal.fire('تنبيه', 'أدخل ساعات الإضافي المميز', 'warning');
            return;
        }
        if (!data.file) {
            Swal.fire('تنبيه', 'صورة الموافقة إلزامية', 'warning');
            return;
        }
        $('#cfmEmployee').text(data.empText);
        $('#cfmSpecial').text(data.special);
        $('#cfmMult').text(data.multText);
        $('#cfmFile').text(data.file.name);
        saveModal.show();
    });

    $('#confirmSaveBtn').on('click', function(){
        const fd = new FormData($('#dotEntryForm')[0]);
        const $btn = $(this).prop('disabled', true);
        $('#saveBtn').prop('disabled', true);
        $.ajax({
            url: storeUrl, method: 'POST', data: fd, processData: false, contentType: false,
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        }).done(function(res){
            saveModal.hide();
            Swal.fire({toast:true, position:'top', timer:1600, showConfirmButton:false, icon:'success', title: res.message});
            location.reload();
        }).fail(function(xhr){
            saveModal.hide();
            const msg = (xhr.responseJSON && (xhr.responseJSON.message || Object.values(xhr.responseJSON.errors||{})[0])) || 'تعذر الحفظ';
            Swal.fire('خطأ', Array.isArray(msg) ? msg[0] : msg, 'error');
        }).always(function(){
            $btn.prop('disabled', false);
            $('#saveBtn').prop('disabled', false);
        });
    });

    window.openDotEdit = function(id, regular, special, mult, notes){
        $('#editForm').data('id', id);
        $('#edit_special').val(special || '');
        $('#edit_mult').val(['1.5', '2'].indexOf(String(mult)) !== -1 ? String(mult) : '1.5');
        $('#edit_notes').val(notes || '');
        new bootstrap.Modal('#editModal').show();
    };

    $('#editForm').on('submit', function(e){
        e.preventDefault();
        const fd = new FormData(this);
        $.ajax({
            url: updateUrlTpl + '/' + $(this).data('id'),
            method: 'POST', data: fd, processData: false, contentType: false,
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        }).done(function(){ location.reload(); })
          .fail(function(xhr){ Swal.fire('خطأ', xhr.responseJSON?.message || 'تعذر التعديل', 'error'); });
    });

    window.cancelDot = function(id){
        Swal.fire({
            title: 'إلغاء هذا الإضافي؟', input: 'text', inputPlaceholder: 'سبب الإلغاء',
            inputValidator: (v) => !v && 'السبب مطلوب', showCancelButton: true,
            confirmButtonText: 'إلغاء السجل', confirmButtonColor: '#b91c1c'
        }).then(function(r){
            if (!r.isConfirmed) return;
            const f = document.createElement('form');
            f.method = 'POST';
            f.action = updateUrlTpl + '/' + id + '/cancel';
            f.innerHTML = '@csrf<input type="hidden" name="reason">';
            f.querySelector('[name=reason]').value = r.value;
            document.body.appendChild(f);
            f.submit();
        });
    };
})();
</script>
@endif
@endpush
