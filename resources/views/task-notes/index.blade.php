@extends('layouts.app')
@section('title', 'ملاحظات')

@section('content')
<style>
    .tn-wrap { padding: 8px 6px 28px; }
    .tn-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #0e7490 100%);
        border-radius: 22px; color:#fff; padding:22px 24px;
        box-shadow: 0 16px 40px rgba(15,23,42,.18);
    }
    .tn-panel {
        background:#fff; border:1px solid #e8eef5; border-radius:20px; padding:20px 22px;
        box-shadow:0 10px 28px rgba(15,23,42,.05);
    }
    .tn-label { font-size:.75rem; font-weight:800; color:#64748b; margin-bottom:8px; }
    .tn-field .form-control, .tn-field .form-select {
        min-height:48px; border-radius:12px !important; border:1px solid #dbe3ee !important;
        background:#f8fafc; font-weight:600;
    }
    .tn-field textarea.form-control {
        height: 220px !important;
        min-height: 220px !important;
        line-height: 1.7 !important;
        resize: vertical;
        padding: 12px 14px;
        white-space: pre-wrap;
    }
    .tn-filters { display:flex; flex-wrap:wrap; gap:10px; align-items:end; }
    .tn-filters .tn-field { min-width: 160px; }
    .tn-card {
        border:1px solid #e8eef5; border-radius:16px; padding:16px 18px; margin-bottom:12px; background:#fff;
    }
    .tn-card.done { border-color:#bbf7d0; background:#f0fdf4; }
    .tn-badge { border-radius:999px; padding:4px 10px; font-size:.72rem; font-weight:800; }
    .tn-badge.wait { background:#fef3c7; color:#92400e; }
    .tn-badge.read { background:#e0f2fe; color:#075985; }
    .tn-badge.done { background:#d1fae5; color:#065f46; }
    .tn-empty { text-align:center; padding:40px 12px; color:#64748b; }
    .tn-field .select2-container { width: 100% !important; min-width: 220px; }
    .tn-field .select2-container .select2-selection--single {
        min-height: 48px !important; border-radius: 12px !important; border: 1px solid #dbe3ee !important;
        background: #f8fafc !important; display: flex; align-items: center;
    }
    .tn-field .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 46px !important; padding-right: 14px !important; font-weight: 600; color: #0f172a;
    }
    .tn-field .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 46px !important; left: 8px; right: auto;
    }
    .select2-search--dropdown .select2-search__field { text-align: right; }
</style>

<div class="tn-wrap" dir="rtl">
    <div class="tn-hero mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="small fw-bold" style="opacity:.75">ملاحظات</div>
            <h4 class="mb-0 fw-bold">مهام</h4>
            <div class="small mt-1" style="opacity:.8">من {{ $from }} إلى {{ $to }}</div>
        </div>
        @if($isManager)
            <a href="{{ route('task-notes.report', ['user_id' => request('user_id'), 'from' => $from, 'to' => $to]) }}" class="btn btn-light fw-bold" style="border-radius:12px">
                <i class="fas fa-print me-1"></i> تقرير وطباعة
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="row g-3">
        @if($isManager)
            <div class="col-lg-4">
                <div class="tn-panel">
                    <h6 class="fw-bold mb-3">مهمة جديدة</h6>
                    <form method="POST" action="{{ route('task-notes.store') }}">
                        @csrf
                        <div class="tn-field mb-3">
                            <div class="tn-label">المستخدم</div>
                            <select name="assigned_to" id="tnAssignedTo" class="form-select tn-user-select" required>
                                <option value="">اختر المستخدم</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}" {{ (string) old('assigned_to', request('user_id')) === (string) $u->id ? 'selected' : '' }}>
                                        {{ $u->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="tn-field mb-3">
                            <div class="tn-label">العنوان</div>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required maxlength="255">
                        </div>
                        <div class="tn-field mb-3">
                            <div class="tn-label">الملاحظات</div>
                            <textarea name="body" class="form-control" rows="12" required maxlength="5000" placeholder="اكتب الملاحظة في أكثر من سطر...">{{ old('body') }}</textarea>
                        </div>
                        <button class="btn btn-dark w-100 fw-bold" style="border-radius:12px;min-height:46px">حفظ</button>
                    </form>
                </div>
            </div>
        @endif

        <div class="{{ $isManager ? 'col-lg-8' : 'col-12' }}">
            <div class="tn-panel">
                <form method="GET" class="tn-filters mb-4" id="tnFilterForm">
                    <div class="tn-field">
                        <div class="tn-label">من</div>
                        <input type="date" name="from" value="{{ $from }}" class="form-control">
                    </div>
                    <div class="tn-field">
                        <div class="tn-label">إلى</div>
                        <input type="date" name="to" value="{{ $to }}" class="form-control">
                    </div>
                    @if($isManager)
                        <div class="tn-field" style="flex:1; min-width:240px">
                            <div class="tn-label">المستخدم</div>
                            <select name="user_id" id="tnFilterUser" class="form-select tn-user-select">
                                <option value="">كل المستخدمين</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}" {{ (string) request('user_id') === (string) $u->id ? 'selected' : '' }}>
                                        {{ $u->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <button class="btn btn-dark fw-bold" style="border-radius:12px; min-height:48px; padding:0 22px">عرض</button>
                </form>

                <h6 class="fw-bold mb-3">{{ $isManager ? 'كل المهام' : 'مهامك فقط' }}</h6>

                @forelse($notes as $note)
                    <div class="tn-card {{ $note->isExecuted() ? 'done' : '' }}">
                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                            <div>
                                <div class="fw-bold">{{ $note->title }}</div>
                                <div class="text-muted small mt-1">
                                    @if($isManager)
                                        إلى: {{ $note->assignee->name ?? '—' }}
                                        · من: {{ $note->creator->name ?? '—' }}
                                    @else
                                        من: {{ $note->creator->name ?? '—' }}
                                    @endif
                                    · {{ optional($note->created_at)->format('Y-m-d H:i') }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                @if($note->isExecuted())
                                    <span class="tn-badge done">تم التنفيذ</span>
                                @elseif($note->isRead())
                                    <span class="tn-badge read">تمت القراءة</span>
                                @else
                                    <span class="tn-badge wait">جديدة</span>
                                @endif
                            </div>
                        </div>
                        <div class="mt-2" style="white-space:pre-wrap">{{ $note->body }}</div>
                        @if($isManager)
                            <div class="small mt-2 text-muted">
                                القراءة: {{ $note->read_at ? $note->read_at->format('Y-m-d H:i') . ' — ' . ($note->assignee->name ?? '') : 'لم تُقرأ' }}
                                · التنفيذ: {{ $note->executed_at ? $note->executed_at->format('Y-m-d H:i') . ' — ' . ($note->executor->name ?? $note->assignee->name ?? '') : 'لم تُنفذ' }}
                            </div>
                        @endif
                        @if((int) $note->assigned_to === (int) auth()->id() && !$note->isExecuted())
                            <form method="POST" action="{{ route('task-notes.execute', $note) }}" class="mt-3">
                                @csrf
                                <button class="btn btn-success fw-bold" style="border-radius:11px">تم التنفيذ</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="tn-empty">لا توجد مهام في الفترة المحددة</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    var opts = {
        dir: 'rtl',
        width: '100%',
        placeholder: 'ابحث عن المستخدم',
        allowClear: true,
        language: {
            noResults: function () { return 'لا توجد نتائج'; },
            searching: function () { return 'جاري البحث...'; }
        }
    };
    $('#tnAssignedTo').select2($.extend({}, opts, { placeholder: 'اختر المستخدم' }));
    $('#tnFilterUser').select2($.extend({}, opts, { placeholder: 'كل المستخدمين' }));
});
</script>
@endpush
