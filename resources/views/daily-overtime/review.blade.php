@extends('layouts.app')
@section('title', 'مراجعة الإضافي اليومي')

@section('content')
<style>
    .dot-wrap { padding: 4px 6px 28px; }
    .dot-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 52%, #0e7490 100%);
        border-radius: 22px; color:#fff; padding:22px 24px;
        box-shadow: 0 16px 40px rgba(15,23,42,.18);
    }
    .dot-hero-chip {
        background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16);
        border-radius: 999px; padding: 7px 14px; font-size: .8rem; font-weight: 700;
    }
    .dot-panel {
        background:#fff; border:1px solid #e8eef5; border-radius:20px; padding:20px 22px;
        box-shadow:0 10px 28px rgba(15,23,42,.05);
    }
    .dot-panel-head {
        display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px;
        margin-bottom:16px; padding-bottom:14px; border-bottom:1px solid #eef2f7;
    }
    .dot-panel-head h6 { margin:0; font-weight:800; color:#0f172a; }
    .dot-kicker { font-size:.75rem; font-weight:800; color:#0e7490; margin-bottom:4px; }
    .dot-label { font-size:.75rem; font-weight:800; color:#64748b; margin-bottom:8px; letter-spacing:.02em; }
    .dot-field .form-control, .dot-field .form-select {
        min-height:48px; border-radius:12px !important; border:1px solid #dbe3ee !important;
        background:#f8fafc; font-weight:600; padding:10px 14px;
    }
    .dot-field .form-control:focus, .dot-field .form-select:focus {
        background:#fff; border-color:#0e7490 !important; box-shadow:0 0 0 4px rgba(14,116,144,.12);
    }
    .dot-badge { border-radius:999px; padding:5px 11px; font-size:.72rem; font-weight:800; display:inline-block; }
    .dot-badge.pending { background:#fef3c7; color:#92400e; }
    .dot-badge.approved { background:#d1fae5; color:#065f46; }
    .dot-badge.applied { background:#dbeafe; color:#1e40af; }
    .dot-badge.cancelled { background:#fee2e2; color:#991b1b; }
    .dot-rate { border-radius:999px; padding:4px 10px; font-size:.75rem; font-weight:800; }
    .dot-rate.is-15 { background:#ecfeff; color:#0e7490; }
    .dot-rate.is-2 { background:#fff7ed; color:#b45309; }
    .dot-stat {
        background:#fff; border:1px solid #e8eef5; border-radius:18px; padding:16px 18px;
        box-shadow:0 8px 20px rgba(15,23,42,.04); height:100%;
    }
    .dot-stat span { color:#64748b; font-size:.8rem; font-weight:800; }
    .dot-stat b { display:block; font-size:1.35rem; color:#0f172a; margin-top:4px; }
    .dot-actions .btn { border-radius:11px; font-weight:700; }
    .dot-doc {
        display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px;
        border-radius:10px; background:#0f172a; color:#fff;
    }
    .dot-doc:hover { background:#0e7490; color:#fff; }
    .dot-empty { text-align:center; padding:42px 16px; color:#64748b; }
    .dot-empty i { font-size:1.8rem; color:#94a3b8; margin-bottom:10px; }
    table.dataTable thead th, .dot-month-table thead th {
        background:#0f172a !important; color:#fff !important; text-align:center !important;
        border:0 !important; font-weight:800; font-size:.82rem;
    }
    #dotReviewTable, #dotReviewTable td, .dot-month-table, .dot-month-table td {
        text-align:center; vertical-align:middle;
    }
    .dot-month-table { width:100%; }
    .dot-month-table td { padding:12px 10px; font-weight:700; }
    .dot-apply {
        background: linear-gradient(135deg, #fffbeb, #fff); border:1px solid #fde68a;
        border-radius:16px; padding:14px 16px;
    }
    .dot-audit li { display:flex; gap:12px; padding:12px 0; border-bottom:1px solid #eef2f7; }
    .dot-audit li:last-child { border-bottom:0; }
    .dot-audit .dot { width:10px; height:10px; border-radius:50%; background:#0e7490; margin-top:6px; flex:none; }
    .dt-buttons .btn { margin-left:6px; border-radius:10px; }
    .dot-field .select2-container { width: 100% !important; }
    .dot-field .select2-container .select2-selection--single {
        min-height: 48px !important; border-radius: 12px !important; border: 1px solid #dbe3ee !important;
        background: #f8fafc !important; display:flex; align-items:center;
    }
    .dot-field .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 46px !important; padding-right: 14px !important; font-weight: 600;
    }
    .dot-field .select2-container--default .select2-selection--single .select2-selection__arrow { height: 46px !important; }
    .select2-container--open, .select2-dropdown { z-index: 30000 !important; }
    .dot-edit .modal-content { border:0; border-radius:22px; overflow:hidden; }
    .dot-edit-head { background:linear-gradient(135deg,#0f172a,#0e7490); color:#fff; padding:18px 20px; }
</style>

@php
    $selectedProject = $projects->firstWhere('id', $selectedProjectId);
    $pendingCount = $records->where('status', 'pending')->count();
    $approvedCount = $records->where('status', 'approved')->count();
    $appliedCount = $records->where('status', 'applied')->count();
@endphp

<div class="dot-wrap">
    <div class="dot-hero mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-white-50 small mb-1">اعتماد المستندات ثم التطبيق على الراتب — القيمة تبقى حيّة حتى التثبيت</div>
                <h3 class="mb-0 fw-bold"><i class="fas fa-clipboard-check me-2"></i> مراجعة الإضافي اليومي</h3>
            </div>
            @if($selectedProject)
                <div class="dot-hero-chip">{{ $selectedProject->name }} · {{ $workDate }}</div>
            @endif
        </div>
    </div>

    @include('partials.alerts')

    <form method="get" class="dot-panel mb-3">
        <div class="row g-3">
            <div class="col-md-4 dot-field">
                <div class="dot-label">المشروع</div>
                <select name="project_id" class="form-select" onchange="this.form.submit()">
                    <option value="">— اختر المشروع —</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" @selected($selectedProjectId == $project->id)>{{ $project->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 dot-field">
                <div class="dot-label">اليوم للمراجعة</div>
                <input type="date" name="work_date" class="form-control" value="{{ $workDate }}" max="{{ now()->toDateString() }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-4 dot-field">
                <div class="dot-label">شهر التطبيق</div>
                <input type="month" name="month" class="form-control" value="{{ $month }}" onchange="this.form.submit()">
            </div>
        </div>
    </form>

    @if(!$selectedProjectId)
        <div class="dot-panel">
            <div class="dot-empty">
                <i class="fas fa-folder-open d-block"></i>
                اختر مشروعاً لعرض سجلات اليوم واعتمادها.
            </div>
        </div>
    @else
        <div class="dot-panel mb-3">
            <div class="dot-panel-head">
                <div>
                    <div class="dot-kicker">مراجعة اليوم</div>
                    <h6>موظفو يوم {{ \Carbon\Carbon::parse($workDate)->format('d-m-Y') }}</h6>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <span class="dot-badge pending">مسجّل {{ $pendingCount }}</span>
                        <span class="dot-badge approved">معتمد {{ $approvedCount }}</span>
                        <span class="dot-badge applied">مطبّق {{ $appliedCount }}</span>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 dot-actions">
                    @if($canApprove && $pendingCount > 0)
                        <form method="post" action="{{ route('daily-overtime.approve-day') }}">
                            @csrf
                            <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
                            <input type="hidden" name="work_date" value="{{ $workDate }}">
                            <button class="btn btn-success btn-sm px-3"><i class="fas fa-check me-1"></i> اعتماد اليوم ({{ $pendingCount }})</button>
                        </form>
                    @endif
                    @if($canEditApproved && $approvedCount > 0)
                        <form method="post" action="{{ route('daily-overtime.revert-day') }}">
                            @csrf
                            <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
                            <input type="hidden" name="work_date" value="{{ $workDate }}">
                            <button class="btn btn-outline-warning btn-sm px-3">فك الاعتماد</button>
                        </form>
                    @endif
                    @if(($canApprove || $canEditApproved) && ($pendingCount + ($canEditApproved ? $approvedCount : 0)) > 0)
                        <button type="button" class="btn btn-outline-danger btn-sm px-3" onclick="cancelDay()">إلغاء اليوم</button>
                    @endif
                </div>
            </div>

            <table id="dotReviewTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>الموظف</th>
                        <th>الساعات</th>
                        <th>المعامل</th>
                        <th>قيمة حيّة الآن</th>
                        <th>الحالة</th>
                        <th>المستند</th>
                        <th class="no-export">إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                        @php
                            $calc = $record->liveCalculation();
                            $mult = (float) $record->rate_multiplier;
                            $rateLabel = $record->specialHoursValue() > 0
                                ? (abs($mult - 2) < 0.01 ? 'ساعتين' : 'ساعة ونصف')
                                : ($record->regularHoursValue() > 0 ? 'ساعة بساعة' : '—');
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $record->employee->name }}</strong>
                                <div class="text-muted small">{{ $record->employee->job_number }}</div>
                            </td>
                            <td>{{ number_format($record->regularHoursValue() + $record->specialHoursValue(), 2) }}</td>
                            <td>
                                <span class="dot-rate {{ abs($mult - 2) < 0.01 ? 'is-2' : 'is-15' }}">{{ $rateLabel }}</span>
                            </td>
                            <td>
                                @if($calc['can_calculate'] ?? false)
                                    <strong>{{ number_format($calc['amount'] ?? 0, 2) }} {{ $calc['currency'] ?? '' }}</strong>
                                    <div class="text-muted small">يوم {{ number_format($calc['daily_rate'] ?? 0, 2) }}@if(!empty($calc['frozen'])) · مثبت@endif</div>
                                @else
                                    <span class="text-danger small">بلا شيفت</span>
                                @endif
                            </td>
                            <td><span class="dot-badge {{ $record->status }}">{{ $record->statusLabel() }}</span></td>
                            <td>
                                @if($record->approval_document)
                                    <a class="dot-doc" href="{{ asset('storage/'.$record->approval_document) }}" target="_blank" title="فتح المستند">
                                        <i class="fas fa-file-lines"></i>
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-nowrap no-export">
                                @if($record->status !== 'applied' && $record->status !== 'cancelled' && ($record->status === 'pending' || $canEditApproved))
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                        onclick="openDotEdit({{ $record->id }}, {{ $record->regularHoursValue() }}, {{ $record->specialHoursValue() }}, {{ (float) $record->rate_multiplier }}, {{ json_encode($record->notes) }})">تعديل</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="cancelDot({{ $record->id }})">إلغاء</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($monthMeta)
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="dot-stat"><span>موظفون الشهر</span><b>{{ $monthMeta['employees'] }}</b></div></div>
            <div class="col-md-4"><div class="dot-stat"><span>ساعات الشهر</span><b>{{ number_format($monthMeta['hours'], 2) }}</b></div></div>
            <div class="col-md-4"><div class="dot-stat"><span>إجمالي حيّ قبل التطبيق</span><b>{{ number_format($monthMeta['amount'], 2) }}</b></div></div>
        </div>
        <div class="dot-panel">
            <div class="dot-panel-head">
                <div>
                    <div class="dot-kicker">التطبيق على الراتب</div>
                    <h6>إجمالي الشهر — {{ $month }}</h6>
                </div>
                @if($canApply)
                    <form method="post" action="{{ route('daily-overtime.apply-month') }}" class="dot-apply"
                          onsubmit="return confirm('سيتم تثبيت المبالغ حسب الراتب الحالي وإضافتها لمرتب الموظفين. لا رجوع بعد ذلك.');">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
                        <input type="hidden" name="month" value="{{ $month }}">
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <div class="small text-muted mb-0">يُطبَّق المعتمد فقط ثم يُقفل المبلغ.</div>
                            <button class="btn btn-warning fw-bold px-3">تطبيق المعتمد على الراتب</button>
                        </div>
                    </form>
                @endif
            </div>
            <div class="table-responsive">
                <table class="dot-month-table table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>الموظف</th>
                            <th>الراتب الحالي</th>
                            <th>ساعات</th>
                            <th>إجمالي حيّ</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($monthTotals as $row)
                            <tr>
                                <td>
                                    <strong>{{ $row['employee']->name }}</strong>
                                    <div class="text-muted small">{{ $row['employee']->job_number }}</div>
                                </td>
                                <td>{{ number_format($row['base_salary'], 2) }} {{ $row['currency'] }}</td>
                                <td>{{ number_format($row['regular_hours'] + $row['special_hours'], 2) }}</td>
                                <td class="fw-bold">{{ number_format($row['amount'], 2) }} {{ $row['currency'] }}</td>
                                <td class="small">
                                    معتمد {{ $row['approved'] }} · مطبّق {{ $row['applied'] }} · مسجّل {{ $row['pending'] }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted py-4">لا توجد إجماليات لهذا الشهر.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="small text-muted mt-3 mb-0">التطبيق يشمل السجلات <strong>المعتمدة فقط</strong> لهذا المشروع والشهر. بعدها تُقفل ولا تتغير حتى لو تغيّر الراتب.</p>
        </div>
        @endif

        @if($audits->isNotEmpty())
        <div class="dot-panel mt-3">
            <div class="dot-panel-head mb-2">
                <h6>أثر كل تعديل / إلغاء / اعتماد</h6>
            </div>
            <ul class="list-unstyled mb-0 small dot-audit">
                @foreach($audits as $audit)
                    <li>
                        <span class="dot"></span>
                        <div>
                            <span class="dot-badge {{ $audit->action === 'cancelled' ? 'cancelled' : 'approved' }}">{{ $audit->actionLabel() }}</span>
                            <strong class="ms-1">{{ $audit->employee->name ?? '' }}</strong>
                            <div class="text-muted mt-1">{{ $audit->user->name ?? '' }} · {{ $audit->created_at->format('Y-m-d H:i') }}</div>
                            @if($audit->notes)<div class="text-muted">{{ $audit->notes }}</div>@endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        @endif
    @endif
</div>

<div class="modal fade dot-edit" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="editForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="dot-edit-head d-flex justify-content-between align-items-center">
                <h6 class="modal-title mb-0">تعديل السجل</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="dot-label">ساعات الإضافي المميز</div>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="special_hours" id="edit_special" class="form-control" step="0.25" min="0.25" max="24" required>
                        </div>
                        <div class="col-6">
                            <select name="rate_multiplier" id="edit_mult" class="form-select" required>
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
                <input type="text" name="notes" id="edit_notes" class="form-control" placeholder="ملاحظة">
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">إغلاق</button>
                <button class="btn btn-info text-white px-4">حفظ</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const updateUrlTpl = @json(url('daily-overtime'));
const selectedProjectId = @json($selectedProjectId);
const workDate = @json($workDate);

$(function(){
    if ($('#dotReviewTable').length && $.fn.DataTable) {
        $('#dotReviewTable').DataTable({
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
            pageLength: 25,
            order: [],
            dom: "<'d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2'Bf>rtip",
            buttons: [
                { extend: 'excelHtml5', text: '<i class="fas fa-file-excel"></i> Excel', className: 'btn btn-success btn-sm', title: 'مراجعة الإضافي اليومي', exportOptions: { columns: ':not(.no-export)', format: { body: d => $('<div>').html(d).text().trim() } } },
                { extend: 'print', text: '<i class="fas fa-print"></i> طباعة', className: 'btn btn-primary btn-sm', title: 'مراجعة الإضافي اليومي', exportOptions: { columns: ':not(.no-export)' } }
            ],
            columnDefs: [
                { className: 'dt-center', targets: '_all' },
                { orderable: false, targets: -1 }
            ]
        });
    }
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
        method: 'POST', data: fd, processData:false, contentType:false,
        headers: { Accept: 'application/json' }
    }).done(() => location.reload())
      .fail(xhr => Swal.fire('خطأ', xhr.responseJSON?.message || 'تعذر التعديل', 'error'));
});
window.cancelDot = function(id){
    Swal.fire({title:'سبب إلغاء السجل', input:'text', inputValidator:v=>!v&&'مطلوب', showCancelButton:true, confirmButtonColor:'#b91c1c'})
    .then(r => {
        if(!r.isConfirmed) return;
        const f = document.createElement('form');
        f.method='POST'; f.action = updateUrlTpl + '/' + id + '/cancel';
        f.innerHTML = '@csrf<input type="hidden" name="reason">';
        f.querySelector('[name=reason]').value = r.value;
        document.body.appendChild(f); f.submit();
    });
};
window.cancelDay = function(){
    Swal.fire({title:'إلغاء إضافي هذا اليوم؟', input:'text', inputPlaceholder:'السبب', inputValidator:v=>!v&&'مطلوب', showCancelButton:true, confirmButtonColor:'#b91c1c'})
    .then(r => {
        if(!r.isConfirmed) return;
        const f = document.createElement('form');
        f.method='POST'; f.action = @json(route('daily-overtime.cancel-day'));
        f.innerHTML = '@csrf<input type="hidden" name="project_id"><input type="hidden" name="work_date"><input type="hidden" name="reason">';
        f.querySelector('[name=project_id]').value = selectedProjectId;
        f.querySelector('[name=work_date]').value = workDate;
        f.querySelector('[name=reason]').value = r.value;
        document.body.appendChild(f); f.submit();
    });
};
</script>
@endpush
