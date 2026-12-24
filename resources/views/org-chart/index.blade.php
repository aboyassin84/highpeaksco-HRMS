@extends('layouts.app')

@section('title', 'الهيكل الوظيفي')

@section('content')
<div class="org-page">
    {{-- ============ HEADER (Screen) ============ --}}
    <div class="org-head no-print">
        <div class="org-head-main">
            <div class="org-brand">
                <div class="org-brand-mark">
                    <i class="fas fa-sitemap"></i>
                </div>
                <div class="org-brand-text">
                    <span class="org-kicker">{{ config('app.company_name') }}</span>
                    <h1>الهيكل الوظيفي</h1>
                </div>
            </div>
            <p class="org-sub">
                شجرة المناصب على مستوى الشركة. الاسم يُكتب أو يُختار من الموظفين، والقسم للعرض فقط.
            </p>
            <div class="org-chips">
                <span class="org-chip"><i class="fas fa-layer-group"></i> {{ $nodes->count() }} منصب</span>
                <span class="org-chip"><i class="fas fa-calendar-alt"></i> {{ now()->format('Y-m-d') }}</span>
            </div>
        </div>
        <div class="org-tools">
            @if($roots->isNotEmpty())
                <button type="button" class="org-btn-soft" onclick="window.print()">
                    <i class="fas fa-print"></i> طباعة
                </button>
            @endif
        </div>
    </div>

    {{-- ============ TREE ============ --}}
    @if($roots->isEmpty())
        <div class="org-empty">
            <i class="fas fa-sitemap"></i>
            <p>لا توجد مناصب بعد. ابدأ برئيس مجلس الإدارة في قمة الشجرة، ثم أضف المدير التنفيذي تحته.</p>
            @if(empty($viewOnly))
                <button type="button" class="org-btn-solid org-open" data-mode="root">
                    <i class="fas fa-plus"></i> منصب في القمة
                </button>
            @endif
        </div>
    @else
        <div class="org-print-sheet">
            <header class="org-print-head">
                <div class="org-print-top">
                    <div class="org-print-brand">
                        <div class="org-print-logo"><i class="fas fa-sitemap"></i></div>
                        <div class="org-print-brand-text">
                            <strong>{{ config('app.company_name') }}</strong>
                            <span>الهيكل الوظيفي التنظيمي</span>
                        </div>
                    </div>
                    <div class="org-print-meta">
                        <div><small>عدد المناصب</small><b>{{ $nodes->count() }}</b></div>
                        <div><small>تاريخ الطباعة</small><b>{{ now()->format('Y-m-d') }}</b></div>
                    </div>
                </div>
                <div class="org-print-rule"></div>
            </header>

            <div class="org-wrap">
                <ul class="org-tree">
                    @foreach($roots as $node)
                        @include('org-chart.node', ['node' => $node, 'depth' => 0, 'siblings' => $roots->count()])
                    @endforeach
                </ul>
            </div>

            <footer class="org-print-foot">
                <div class="org-print-sign">
                    <div class="org-print-sign-box"><span>إعداد</span><b>.........................</b></div>
                    <div class="org-print-sign-box"><span>مراجعة</span><b>.........................</b></div>
                    <div class="org-print-sign-box"><span>اعتماد</span><b>.........................</b></div>
                </div>
                <div class="org-print-foot-line">
                    <span>وثيقة داخلية · {{ config('app.company_name') }}</span>
                    <span>طُبعت في {{ now()->format('Y-m-d H:i') }}</span>
                </div>
            </footer>
        </div>
    @endif
</div>

@if(empty($viewOnly))
@push('modals')
{{-- ============================================================
     ORG MODAL — إضافة / تعديل
     ============================================================ --}}
<div class="modal fade org-modal" id="orgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="orgForm" class="modal-content org-modal-content" method="POST"
              action="{{ route('org-chart.store') }}"
              data-store="{{ route('org-chart.store') }}"
              data-node="{{ route('org-chart.update', ['node' => '__ID__']) }}">
            @csrf
            <input type="hidden" name="_method" id="orgMethod"
                   value="{{ old('_method') === 'PUT' ? 'PUT' : 'POST' }}"
                   @if(old('_method') !== 'PUT') disabled @endif>
            <input type="hidden" name="_node" id="orgNodeRef" value="{{ old('_node') }}">

            {{-- HEADER --}}
            <div class="org-modal-head">
                <div class="org-modal-head-icon">
                    <i class="fas fa-sitemap"></i>
                </div>
                <div class="org-modal-head-text">
                    <h5 class="org-modal-title" id="orgModalTitle">إضافة منصب</h5>
                    <p class="org-modal-sub" id="orgModalSub">املأ البيانات التالية لإضافة منصب جديد للهيكل</p>
                </div>
                <button type="button" class="org-modal-close" data-bs-dismiss="modal" aria-label="إغلاق">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            {{-- BODY --}}
            <div class="org-modal-body">

                {{-- المسمى --}}
                <div class="org-field">
                    <label class="org-label" for="orgTitle">
                        <i class="fas fa-briefcase"></i> المسمى الوظيفي على المربع
                    </label>
                    <input id="orgTitle" name="title" class="org-input" maxlength="150" required
                           placeholder="مثال: رئيس مجلس الإدارة" value="{{ old('title') }}">
                </div>

                {{-- نوع الاسم --}}
                <div class="org-field">
                    <span class="org-label"><i class="fas fa-user-tag"></i> مصدر الاسم</span>
                    <div class="org-segment">
                        <label class="org-segment-item">
                            <input class="org-segment-input" type="radio" name="person_mode" id="modeText" value="text"
                                   {{ old('person_mode', 'text') === 'text' ? 'checked' : '' }}>
                            <span class="org-segment-box">
                                <i class="fas fa-pen-nib"></i> اسم مكتوب
                            </span>
                        </label>
                        <label class="org-segment-item">
                            <input class="org-segment-input" type="radio" name="person_mode" id="modeEmployee" value="employee"
                                   {{ old('person_mode') === 'employee' ? 'checked' : '' }}>
                            <span class="org-segment-box">
                                <i class="fas fa-user-check"></i> موظف من المنظومة
                            </span>
                        </label>
                    </div>
                </div>

                {{-- الاسم المكتوب --}}
                <div id="textFields" class="org-field">
                    <label class="org-label" for="orgPersonName">
                        <i class="fas fa-user"></i> الاسم
                    </label>
                    <input id="orgPersonName" name="person_name" class="org-input" maxlength="150"
                           value="{{ old('person_name') }}"
                           placeholder="رئيس المجلس أو نائبه أو مدير المشروعات">
                </div>

                {{-- الموظف --}}
                <div id="employeeFields" class="org-field d-none">
                    <label class="org-label" for="orgEmployee">
                        <i class="fas fa-users"></i> الموظف
                    </label>
                    <select id="orgEmployee" name="employee_id" class="org-select">
                        <option value="">اختر موظفاً</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ (string) old('employee_id') === (string) $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}@if($employee->job_title) — {{ $employee->job_title }}@endif{{ $employee->is_active ? '' : ' (غير نشط)' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- القسم --}}
                <div class="org-field">
                    <label class="org-label" for="orgDepartment">
                        <i class="fas fa-building"></i> القسم المعروض على المربع
                    </label>
                    <select id="orgDepartment" name="department_id" class="org-select">
                        <option value="">بدون قسم</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ (string) old('department_id') === (string) $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- يتبع --}}
                <div class="org-field" id="parentWrap">
                    <label class="org-label" for="orgParent">
                        <i class="fas fa-level-up-alt"></i> يتبع
                    </label>
                    <select id="orgParent" name="parent_id" class="org-select">
                        @if($roots->isEmpty())
                            <option value="">قمة الشجرة</option>
                        @endif
                        @foreach($nodes as $item)
                            <option value="{{ $item->id }}" {{ (string) old('parent_id') === (string) $item->id ? 'selected' : '' }}>
                                {{ $item->title }} — {{ $item->personLabel() }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="org-modal-foot">
                <button type="button" class="org-btn-ghost" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> إلغاء
                </button>
                <button type="submit" class="org-btn-primary">
                    <i class="fas fa-check"></i> حفظ المنصب
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================
     DELETE MODAL
     ============================================================ --}}
<div class="modal fade org-modal" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="deleteForm" class="modal-content org-modal-content org-modal-danger" method="POST">
            @csrf
            @method('DELETE')

            <div class="org-modal-head org-modal-head-danger">
                <div class="org-modal-head-icon org-modal-head-icon-danger">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <div class="org-modal-head-text">
                    <h5 class="org-modal-title">حذف المنصب</h5>
                    <p class="org-modal-sub">اختر طريقة الحذف المناسبة</p>
                </div>
                <button type="button" class="org-modal-close" data-bs-dismiss="modal" aria-label="إغلاق">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="org-modal-body">
                <p id="deleteText" class="org-delete-text mb-3"></p>

                <div class="org-choice-list">
                    <label class="org-choice">
                        <input type="radio" name="mode" id="modeLift" value="lift" checked>
                        <span class="org-choice-box">
                            <span class="org-choice-icon"><i class="fas fa-arrow-up"></i></span>
                            <span class="org-choice-text">
                                <b>حذف المربع فقط</b>
                                <small>ما تحته يصعد لمن كان يتبعه</small>
                            </span>
                        </span>
                    </label>
                    <label class="org-choice">
                        <input type="radio" name="mode" id="modeBranch" value="branch">
                        <span class="org-choice-box">
                            <span class="org-choice-icon"><i class="fas fa-layer-group"></i></span>
                            <span class="org-choice-text">
                                <b>حذف المربع وكل ما تحته</b>
                                <small>سيُحذف الفرع بأكمله من الشجرة</small>
                            </span>
                        </span>
                    </label>
                </div>
            </div>

            <div class="org-modal-foot">
                <button type="button" class="org-btn-ghost" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> إلغاء
                </button>
                <button type="submit" class="org-btn-danger">
                    <i class="fas fa-trash-alt"></i> حذف من الهيكل
                </button>
            </div>
        </form>
    </div>
</div>
@endpush
@endif

<style>
/* ===================== BASE ===================== */
.org-page {
    padding: 8px 72px 32px 8px;
    color: #0f294d;
    font-family: 'Tajawal', 'Cairo', system-ui, sans-serif;
}

/* ===================== SCREEN HEADER ===================== */
.org-head {
    display: flex; justify-content: space-between; align-items: flex-start;
    gap: 20px; padding: 22px 26px; margin-bottom: 26px;
    background: linear-gradient(135deg, #0a2f52 0%, #123f6b 55%, #1a4d80 100%);
    border-radius: 18px; color: #fff;
    box-shadow: 0 12px 30px rgba(10, 47, 82, .18);
    position: relative; overflow: hidden;
}
.org-head::before {
    content: ''; position: absolute; inset: 0;
    background:
        radial-gradient(circle at 90% -20%, rgba(224,194,122,.18), transparent 45%),
        radial-gradient(circle at -10% 120%, rgba(224,194,122,.12), transparent 40%);
    pointer-events: none;
}
.org-head-main { position: relative; z-index: 1; }
.org-brand { display: flex; align-items: center; gap: 14px; }
.org-brand-mark {
    width: 46px; height: 46px; border-radius: 12px;
    background: rgba(224,194,122,.16);
    border: 1px solid rgba(224,194,122,.35);
    display: grid; place-items: center; color: #e0c27a; font-size: 1.15rem;
}
.org-kicker { display: block; color: #e0c27a; font-size: .76rem; font-weight: 700; letter-spacing: .04em; margin-bottom: 2px; }
.org-brand h1 { font-size: 1.55rem; margin: 0; color: #fff; font-weight: 800; }
.org-sub { margin: 12px 0 14px; color: rgba(255,255,255,.78); max-width: 640px; font-size: .92rem; line-height: 1.7; }
.org-chips { display: flex; gap: 8px; flex-wrap: wrap; }
.org-chip {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.16);
    color: #f3f7fc; padding: 5px 11px; border-radius: 999px;
    font-size: .76rem; font-weight: 600;
}
.org-chip i { color: #e0c27a; font-size: .72rem; }
.org-tools { display: flex; gap: 8px; flex-shrink: 0; position: relative; z-index: 1; }
.org-btn-soft, .org-btn-solid {
    display: inline-flex; align-items: center; gap: 7px;
    border: 0; border-radius: 10px; padding: 10px 16px;
    font-weight: 700; font-size: .86rem; cursor: pointer;
    transition: transform .15s ease, filter .15s ease;
}
.org-btn-soft { background: rgba(255,255,255,.12); color: #fff; border: 1px solid rgba(255,255,255,.22); }
.org-btn-solid { background: #e0c27a; color: #0a2f52; }
.org-btn-soft:hover, .org-btn-solid:hover { filter: brightness(1.08); transform: translateY(-1px); }

/* ===================== EMPTY ===================== */
.org-empty { border: 1px dashed #d4a856; background: #fffaf0; color: #7c5b16; border-radius: 14px; padding: 34px 24px; text-align: center; }
.org-empty i { font-size: 2rem; margin-bottom: 10px; display: block; }
.org-empty p { margin: 0 0 16px; font-size: .92rem; }
.org-empty .org-btn-solid { color: #0a2f52; }

/* ===================== PRINT-ONLY ELEMENTS ===================== */
.org-print-head, .org-print-foot { display: none; }

/* ===================== TREE ===================== */
.org-wrap {
    overflow-x: auto; padding: 20px 6px 40px;
    scrollbar-width: thin; scrollbar-color: #c4a15a transparent;
}
.org-wrap::-webkit-scrollbar { height: 8px; }
.org-wrap::-webkit-scrollbar-thumb { background: #c4a15a; border-radius: 8px; }

.org-tree, .org-tree ul { display: flex; justify-content: center; list-style: none; margin: 0; padding: 0; }
.org-tree li { display: flex; flex-direction: column; align-items: center; position: relative; padding: 32px 12px 0; }
.org-tree > li { padding-top: 0; }
.org-tree li::before, .org-tree li::after {
    content: ''; position: absolute; top: 0; width: 50%; height: 32px;
    border-top: 2px solid #c9b07a;
}
.org-tree li::before { right: 50%; }
.org-tree li::after { left: 50%; }
.org-tree li > ul { position: relative; padding-top: 32px; }
.org-tree li > ul::before {
    content: ''; position: absolute; top: 0; left: 50%;
    border-left: 2px solid #c9b07a; height: 32px;
}
.org-tree > li::before, .org-tree > li::after { display: none; }
.org-tree li:only-child { padding-top: 0; }
.org-tree li:only-child::before, .org-tree li:only-child::after { display: none; }
.org-tree li:first-child::after { border: 0; }
.org-tree li:last-child::before { border: 0; }
.org-tree li:first-child::before { border-right: 2px solid #c9b07a; }
.org-tree li:last-child::after { border-left: 2px solid #c9b07a; }

/* ===================== CARD ===================== */
.org-card {
    width: 230px; min-height: 112px;
    background: #fff; border: 1px solid #e3ebf5; border-radius: 16px;
    padding: 16px 14px 12px;
    box-shadow: 0 10px 24px rgba(10, 47, 82, .08);
    position: relative; z-index: 1; text-align: center;
    transition: transform .18s ease, box-shadow .18s ease;
}
.org-card:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(10, 47, 82, .14); }
.org-card::before {
    content: ''; position: absolute; top: 0; right: 20px; left: 20px;
    height: 3px; border-radius: 0 0 4px 4px; background: #d4a856;
}
.org-role { color: #0a2f52; font-weight: 800; font-size: .9rem; line-height: 1.45; margin-top: 4px; }
.org-person { margin-top: 8px; font-size: 1.02rem; font-weight: 700; color: #1e293b; line-height: 1.4; }
.org-meta { color: #64748b; font-size: .75rem; margin-top: 4px; }
.org-dept {
    display: inline-block; margin-top: 10px; padding: 3px 10px;
    border-radius: 999px; background: #f8f1de; color: #8a6a2f;
    font-size: .72rem; font-weight: 700;
}
.org-level-0 > .org-card {
    width: 260px; background: linear-gradient(160deg, #0a2f52, #123f6b);
    border-color: #0a2f52; color: #fff;
    box-shadow: 0 16px 34px rgba(10, 47, 82, .28);
}
.org-level-0 > .org-card::before { background: #e0c27a; }
.org-level-0 > .org-card .org-role { color: #e0c27a; font-size: .78rem; letter-spacing: .04em; }
.org-level-0 > .org-card .org-person { color: #fff; font-size: 1.14rem; }
.org-level-0 > .org-card .org-meta { color: rgba(255,255,255,.75); }
.org-level-0 > .org-card .org-dept { background: rgba(224,194,122,.16); color: #f3e2b3; }
.org-level-1 > .org-card { border-color: #cfdcee; background: #f8fbff; }
.org-level-1 > .org-card .org-role { color: #123f6b; }
.org-level-2 > .org-card { border-color: #e3ebf5; }
.org-level-2 > .org-card::before { background: #b9cbe3; }
.org-level-3 > .org-card { border-color: #eef2f8; background: #fcfdff; }
.org-level-3 > .org-card::before { background: #c9d4e3; }
.org-solo > .org-card { width: 300px; min-height: 132px; padding: 20px 18px 14px; }
.org-solo > .org-card .org-role { font-size: 1.02rem; }
.org-solo > .org-card .org-person { font-size: 1.18rem; }
.org-level-0.org-solo > .org-card { width: 340px; min-height: 148px; }

/* ===================== ACTIONS ===================== */
.org-actions { display: flex; justify-content: center; gap: 4px; margin-top: 14px; flex-wrap: wrap; }
.org-actions form { margin: 0; }
.org-btn {
    width: 28px; height: 28px;
    border: 1px solid rgba(15, 41, 77, .12);
    background: rgba(255,255,255,.92); color: #0f294d; border-radius: 8px;
    padding: 0; font-size: .72rem;
    display: inline-grid; place-items: center;
    transition: background .15s ease, color .15s ease;
}
.org-level-0 > .org-card .org-btn { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.18); color: #fff; }
.org-btn:hover { background: #0a2f52; color: #fff; }
.org-danger:hover { background: #b91c1c; border-color: #b91c1c; }

/* =====================================================================
   MODAL DESIGN SYSTEM
   ===================================================================== */
.org-modal .modal-dialog { max-width: 560px; }
.org-modal-content {
    border: 0; border-radius: 20px; overflow: hidden;
    box-shadow: 0 24px 60px rgba(10, 47, 82, .28);
    background: #fff;
}
.org-modal-head {
    display: flex; align-items: center; gap: 14px;
    padding: 20px 22px;
    background: linear-gradient(135deg, #0a2f52 0%, #123f6b 55%, #1a4d80 100%);
    color: #fff; position: relative; overflow: hidden;
}
.org-modal-head::before {
    content: ''; position: absolute; inset: 0;
    background:
        radial-gradient(circle at 100% -20%, rgba(224,194,122,.22), transparent 45%),
        radial-gradient(circle at -10% 120%, rgba(224,194,122,.14), transparent 40%);
    pointer-events: none;
}
.org-modal-head > * { position: relative; z-index: 1; }
.org-modal-head-icon {
    flex-shrink: 0;
    width: 46px; height: 46px; border-radius: 12px;
    background: rgba(224,194,122,.16);
    border: 1px solid rgba(224,194,122,.35);
    display: grid; place-items: center;
    color: #e0c27a; font-size: 1.1rem;
}
.org-modal-head-icon-danger {
    background: rgba(248,113,113,.18);
    border-color: rgba(248,113,113,.4);
    color: #fca5a5;
}
.org-modal-head-text { flex: 1; min-width: 0; }
.org-modal-title { margin: 0; font-size: 1.15rem; font-weight: 800; color: #fff; line-height: 1.3; }
.org-modal-sub { margin: 3px 0 0; font-size: .8rem; color: rgba(255,255,255,.72); line-height: 1.5; }
.org-modal-close {
    flex-shrink: 0;
    width: 34px; height: 34px; border-radius: 10px;
    border: 1px solid rgba(255,255,255,.18);
    background: rgba(255,255,255,.08); color: #fff;
    display: grid; place-items: center;
    font-size: .85rem; cursor: pointer;
    transition: background .15s ease;
}
.org-modal-close:hover { background: rgba(255,255,255,.2); }

.org-modal-body { padding: 22px; background: #fff; }
.org-field { margin-bottom: 16px; }
.org-field:last-child { margin-bottom: 0; }
.org-label {
    display: flex; align-items: center; gap: 7px;
    font-size: .82rem; font-weight: 700; color: #123f6b;
    margin-bottom: 7px;
}
.org-label i { color: #a6843d; font-size: .78rem; }

.org-input,
.org-modal .form-control {
    width: 100%; text-align: center;
    border: 1.5px solid #e3ebf5; border-radius: 12px;
    padding: 11px 14px; font-size: .92rem;
    background: #f8fbff; color: #0f294d;
    transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
    outline: none;
}
.org-input::placeholder,
.org-modal .form-control::placeholder { color: #9aa8bd; text-align: center; }
.org-input:hover,
.org-modal .form-control:hover { border-color: #c9d9ec; }
.org-input:focus,
.org-modal .form-control:focus {
    border-color: #d4a856; background: #fff;
    box-shadow: 0 0 0 4px rgba(212,168,86,.15);
}

/* SEGMENTED CONTROL */
.org-segment {
    display: grid; grid-template-columns: 1fr 1fr; gap: 8px;
    background: #f1f5fb; padding: 5px; border-radius: 12px;
    border: 1px solid #e3ebf5;
}
.org-segment-item { position: relative; cursor: pointer; }
.org-segment-input { position: absolute; opacity: 0; pointer-events: none; }
.org-segment-box {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 9px 10px; border-radius: 9px;
    font-size: .82rem; font-weight: 700; color: #64748b;
    transition: all .15s ease; text-align: center;
}
.org-segment-box i { font-size: .8rem; }
.org-segment-item:hover .org-segment-box { color: #123f6b; }
.org-segment-input:checked + .org-segment-box {
    background: #fff; color: #0a2f52;
    box-shadow: 0 3px 10px rgba(10,47,82,.1);
}
.org-segment-input:checked + .org-segment-box i { color: #a6843d; }

/* SELECT2 CUSTOM */
.org-modal .select2-container { width: 100% !important; }
.org-modal .select2-container--default .select2-selection--single {
    height: auto; padding: 9px 14px;
    border: 1.5px solid #e3ebf5; border-radius: 12px;
    background: #f8fbff; text-align: center;
    transition: border-color .15s ease, box-shadow .15s ease;
}
.org-modal .select2-container--default .select2-selection--single:hover { border-color: #c9d9ec; }
.org-modal .select2-container--default.select2-container--focus .select2-selection--single,
.org-modal .select2-container--default.select2-container--open .select2-selection--single {
    border-color: #d4a856; background: #fff;
    box-shadow: 0 0 0 4px rgba(212,168,86,.15);
}
.org-modal .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 1.5; color: #0f294d; font-size: .92rem;
    padding: 0; text-align: center;
}
.org-modal .select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: #9aa8bd; text-align: center;
}
.org-modal .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 100%; top: 0; right: 10px; width: 20px;
}
.org-modal .select2-dropdown {
    border: 1.5px solid #e3ebf5; border-radius: 12px;
    box-shadow: 0 12px 28px rgba(10,47,82,.14);
    overflow: hidden; margin-top: 4px;
}
.org-modal .select2-container--default .select2-results__option--highlighted[aria-selected] {
    background: #0a2f52; color: #fff;
}
.org-modal .select2-search--dropdown .select2-search__field {
    border-radius: 8px; border: 1.5px solid #e3ebf5;
    padding: 8px 10px; text-align: center; outline: none;
}
.org-modal .select2-search--dropdown .select2-search__field:focus {
    border-color: #d4a856; box-shadow: 0 0 0 3px rgba(212,168,86,.15);
}

/* MODAL FOOTER */
.org-modal-foot {
    display: flex; justify-content: flex-end; gap: 10px;
    padding: 16px 22px; background: #f8fafc;
    border-top: 1px solid #eef2f8;
}
.org-btn-ghost, .org-btn-primary, .org-btn-danger {
    display: inline-flex; align-items: center; gap: 8px;
    border: 0; border-radius: 10px; padding: 10px 18px;
    font-weight: 700; font-size: .86rem; cursor: pointer;
    transition: filter .15s ease, transform .15s ease;
}
.org-btn-ghost { background: #fff; color: #64748b; border: 1.5px solid #e3ebf5; }
.org-btn-ghost:hover { background: #f1f5fb; color: #0f294d; }
.org-btn-primary {
    background: linear-gradient(135deg, #0a2f52, #123f6b);
    color: #fff; box-shadow: 0 6px 16px rgba(10,47,82,.22);
}
.org-btn-primary:hover { filter: brightness(1.08); transform: translateY(-1px); }
.org-btn-danger {
    background: linear-gradient(135deg, #b91c1c, #dc2626);
    color: #fff; box-shadow: 0 6px 16px rgba(185,28,28,.22);
}
.org-btn-danger:hover { filter: brightness(1.08); transform: translateY(-1px); }

/* DANGER MODAL */
.org-modal-danger .org-modal-head { background: linear-gradient(135deg, #7f1d1d 0%, #b91c1c 100%); }
.org-delete-text {
    font-size: .9rem; color: #334155; text-align: center;
    background: #fef2f2; border: 1px solid #fecaca;
    border-radius: 10px; padding: 10px 14px; margin-bottom: 16px;
}
.org-choice-list { display: grid; gap: 10px; }
.org-choice { position: relative; cursor: pointer; display: block; }
.org-choice input { position: absolute; opacity: 0; pointer-events: none; }
.org-choice-box {
    display: flex; align-items: center; gap: 12px;
    border: 1.5px solid #e3ebf5; border-radius: 12px;
    padding: 12px 14px; background: #f8fbff;
    transition: all .15s ease;
}
.org-choice:hover .org-choice-box { border-color: #c9d9ec; background: #fff; }
.org-choice input:checked + .org-choice-box {
    border-color: #d4a856; background: #fffaf0;
    box-shadow: 0 0 0 4px rgba(212,168,86,.12);
}
.org-choice-icon {
    flex-shrink: 0; width: 36px; height: 36px; border-radius: 10px;
    background: #eef4fb; color: #123f6b;
    display: grid; place-items: center; font-size: .85rem;
    transition: all .15s ease;
}
.org-choice input:checked + .org-choice-box .org-choice-icon {
    background: #f8f1de; color: #a6843d;
}
.org-choice-text { display: flex; flex-direction: column; gap: 1px; }
.org-choice-text b { color: #0f294d; font-size: .88rem; font-weight: 700; }
.org-choice-text small { color: #64748b; font-size: .76rem; }

/* RESPONSIVE */
@media (max-width: 576px) {
    .org-modal .modal-dialog { max-width: calc(100% - 16px); margin: 8px auto; }
    .org-modal-head { padding: 16px; }
    .org-modal-body { padding: 16px; }
    .org-modal-foot { padding: 14px 16px; flex-direction: column-reverse; }
    .org-modal-foot .org-btn-ghost,
    .org-modal-foot .org-btn-primary,
    .org-modal-foot .org-btn-danger { width: 100%; justify-content: center; }
    .org-segment { grid-template-columns: 1fr; }
}

/* =====================================================================
   PRINT — A4 PORTRAIT
   ===================================================================== */
@media print {
    @page { size: A4 portrait; margin: 8mm; }

    main, .container, .row, .col-12, .card, .shadow-sm {
        margin: 0 !important; padding: 0 !important;
        max-width: none !important; width: auto !important;
        box-shadow: none !important; border: none !important;
        background: #fff !important; overflow: visible !important;
    }
    html, body {
        margin: 0 !important; padding: 0 !important;
        background: #fff !important; overflow: visible !important;
        width: auto !important; max-width: none !important;
        box-shadow: none !important;
    }
    body::before {
        content: '';
        position: fixed;
        inset: 0;
        border: 1.5pt solid #0a2f52;
        pointer-events: none;
        z-index: 9999;
    }
    #sidebar, .sidebar, .sidebar-toggle, #sidebarToggle,
    footer, nav, .no-print, .notification-box, .notification-bell,
    #overdue-alert { display: none !important; }

    .org-page { padding: 3mm !important; font-size: 9pt; }
    .org-card:hover { transform: none; box-shadow: none; }

    .org-print-sheet {
        border: 0;
        padding: 0;
        min-height: 0;
        background: transparent;
    }

    .org-print-head { display: block !important; margin-bottom: 7mm; }
    .org-print-top {
        display: flex; justify-content: space-between; align-items: flex-end; gap: 8mm;
        -webkit-print-color-adjust: exact; print-color-adjust: exact;
    }
    .org-print-brand { display: flex; align-items: center; gap: 8px; }
    .org-print-logo {
        width: 38px; height: 38px; border-radius: 9px;
        background: #0a2f52; color: #e0c27a;
        display: grid; place-items: center; font-size: 1rem;
        -webkit-print-color-adjust: exact; print-color-adjust: exact;
    }
    .org-print-brand-text strong { display: block; color: #0a2f52; font-size: 14pt; font-weight: 800; line-height: 1.15; }
    .org-print-brand-text span { display: block; color: #8a6a2f; font-size: 10pt; font-weight: 700; margin-top: 1px; }
    .org-print-meta { display: flex; gap: 14px; text-align: center; }
    .org-print-meta small { display: block; color: #64748b; font-size: 7.5pt; margin-bottom: 1px; }
    .org-print-meta b { color: #0a2f52; font-size: 10pt; }
    .org-print-rule { height: 0; border-bottom: 2px solid #0a2f52; margin-top: 6px; position: relative; }
    .org-print-rule::after {
        content: ''; position: absolute; left: 0; right: 0;
        border-bottom: 1px solid #d4a856; margin-top: 3px;
    }

    .org-wrap { overflow: visible; padding: 0; }
    .org-actions { display: none !important; }

    .org-tree li { padding: 14px 4px 0; break-inside: avoid; page-break-inside: avoid; }
    .org-tree li > ul { padding-top: 14px; }
    .org-tree li > ul::before,
    .org-tree li::before,
    .org-tree li::after { height: 14px; border-color: #0a2f52; }
    .org-tree li:first-child::before { border-right-color: #0a2f52; }
    .org-tree li:last-child::after { border-left-color: #0a2f52; }

    .org-card, .org-level-0 > .org-card {
        width: 38mm; min-height: 0; height: auto; padding: 6px 8px;
        border-radius: 8px; box-shadow: none !important;
        break-inside: avoid; page-break-inside: avoid;
        -webkit-print-color-adjust: exact; print-color-adjust: exact;
    }
    .org-solo > .org-card { width: 78mm; min-height: 0; padding: 6px 12px; }
    .org-card::before { height: 2px; right: 8px; left: 8px; }
    .org-role { font-size: 8pt; margin-top: 2px; line-height: 1.25; }
    .org-person { font-size: 9.5pt; margin-top: 3px; line-height: 1.2; }
    .org-meta { font-size: 7pt; margin-top: 2px; }
    .org-dept { font-size: 6.5pt; padding: 1px 6px; margin-top: 4px; }
    .org-level-0 > .org-card { width: 48mm; background: #0a2f52 !important; color: #fff !important; }
    .org-level-0.org-solo > .org-card { width: 92mm; min-height: 0; padding: 6px 14px; }
    .org-level-0 > .org-card .org-role { font-size: 8pt; }
    .org-level-0 > .org-card .org-person { font-size: 10pt; }
    .org-level-0 > .org-card .org-meta { font-size: 7pt; }
    .org-level-0 > .org-card .org-dept { font-size: 6.5pt; }

    .org-print-foot { display: block !important; margin-top: 7mm; }
    .org-print-sign { display: flex; justify-content: space-around; gap: 6mm; margin-bottom: 4mm; }
    .org-print-sign-box { flex: 1; text-align: center; border-top: 1px solid #c9b07a; padding-top: 4px; }
    .org-print-sign-box span { display: block; color: #64748b; font-size: 8pt; margin-bottom: 2px; }
    .org-print-sign-box b { color: #0a2f52; font-size: 8pt; font-weight: 500; }
    .org-print-foot-line {
        display: flex; justify-content: space-between;
        border-top: 1px dashed #d6deea; padding-top: 4px;
        color: #64748b; font-size: 7.5pt;
    }
}
</style>

<script defer>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('orgForm');
    var modalEl = document.getElementById('orgModal');
    var deleteModalEl = document.getElementById('deleteModal');

    if (!form || !modalEl || !deleteModalEl || !window.bootstrap) return;

    var modal = new bootstrap.Modal(modalEl);
    var deleteModal = new bootstrap.Modal(deleteModalEl);
    var methodInput = document.getElementById('orgMethod');
    var textFields = document.getElementById('textFields');
    var employeeFields = document.getElementById('employeeFields');
    var titleEl = document.getElementById('orgModalTitle');
    var subEl = document.getElementById('orgModalSub');

    function setMode(mode) {
        var isEmployee = mode === 'employee';
        textFields.classList.toggle('d-none', isEmployee);
        employeeFields.classList.toggle('d-none', !isEmployee);
        document.getElementById('modeText').checked = !isEmployee;
        document.getElementById('modeEmployee').checked = isEmployee;
    }

    document.querySelectorAll('input[name="person_mode"]').forEach(function (input) {
        input.addEventListener('change', function () { setMode(input.value); });
    });

    function prepareSelects() {
        if (!window.jQuery) return;
        jQuery('#orgModal .org-select').each(function () {
            var field = jQuery(this);
            if (field.hasClass('select2-hidden-accessible')) field.select2('destroy');
            field.select2({ dir: 'rtl', width: '100%', dropdownParent: jQuery('#orgModal') });
        });
    }
    modalEl.addEventListener('shown.bs.modal', prepareSelects);

    document.querySelectorAll('.org-open').forEach(function (button) {
        button.addEventListener('click', function () {
            var mode = button.getAttribute('data-mode');
            form.action = form.getAttribute('data-store');
            methodInput.disabled = true;
            methodInput.value = 'POST';
            document.getElementById('orgTitle').value = '';
            document.getElementById('orgPersonName').value = '';
            document.getElementById('orgEmployee').value = '';
            document.getElementById('orgDepartment').value = '';
            document.getElementById('orgParent').value = '';
            document.getElementById('parentWrap').classList.remove('d-none');

            if (mode === 'child') {
                titleEl.textContent = 'إضافة منصب تابع';
                subEl.textContent = 'املأ البيانات التالية لإضافة منصب تابع للهيكل';
                document.getElementById('orgParent').value = button.getAttribute('data-parent') || '';
                document.getElementById('orgNodeRef').value = '';
                document.getElementById('parentWrap').classList.add('d-none');
                setMode('text');
            } else if (mode === 'edit') {
                titleEl.textContent = 'تعديل المنصب';
                subEl.textContent = 'عدّل بيانات المنصب ثم احفظ التغييرات';
                form.action = form.getAttribute('data-node').replace('__ID__', button.getAttribute('data-id'));
                methodInput.disabled = false;
                methodInput.value = 'PUT';
                document.getElementById('orgNodeRef').value = button.getAttribute('data-id');
                document.getElementById('orgTitle').value = button.getAttribute('data-title') || '';
                document.getElementById('orgPersonName').value = button.getAttribute('data-person-name') || '';
                document.getElementById('orgEmployee').value = button.getAttribute('data-employee-id') || '';
                document.getElementById('orgDepartment').value = button.getAttribute('data-department-id') || '';
                document.getElementById('orgParent').value = button.getAttribute('data-parent-id') || '';
                setMode(button.getAttribute('data-person-mode') || 'text');
            } else {
                titleEl.textContent = 'إضافة منصب في القمة';
                subEl.textContent = 'املأ البيانات التالية لإضافة منصب جديد في قمة الشجرة';
                document.getElementById('orgNodeRef').value = '';
                document.getElementById('parentWrap').classList.add('d-none');
                setMode('text');
            }

            modal.show();
            prepareSelects();
        });
    });

    document.querySelectorAll('.org-delete').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('deleteForm').action = form.getAttribute('data-node').replace('__ID__', button.getAttribute('data-id'));
            document.getElementById('deleteText').textContent = 'حذف «' + (button.getAttribute('data-title') || '') + '» من الشجرة فقط. ملف الموظف لا يُحذف.';
            document.getElementById('modeLift').checked = true;
            deleteModal.show();
        });
    });

    @if($errors->any() && old('title'))
        setMode(@json(old('person_mode', 'text')));
        @if(old('_method') === 'PUT' && old('_node'))
            form.action = form.getAttribute('data-node').replace('__ID__', @json(old('_node')));
            methodInput.disabled = false;
            methodInput.value = 'PUT';
            titleEl.textContent = 'تعديل المنصب';
            subEl.textContent = 'عدّل بيانات المنصب ثم احفظ التغييرات';
        @else
            titleEl.textContent = 'إضافة منصب';
            subEl.textContent = 'املأ البيانات التالية لإضافة منصب جديد للهيكل';
        @endif
        modal.show();
        prepareSelects();
    @endif
});
</script>
@endsection