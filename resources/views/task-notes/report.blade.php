<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>تقرير مهام الملاحظات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: Cairo, sans-serif; background:#e8eef5; color:#0f172a; margin:0; }
        .page { max-width: 1100px; margin: 22px auto 40px; }
        .sheet { background:#fff; border-radius:22px; overflow:hidden; box-shadow:0 18px 40px rgba(15,23,42,.12); }
        .brand {
            background: linear-gradient(135deg, #0b1220 0%, #16324f 48%, #0e7490 100%);
            color:#fff; padding:22px 28px 20px; position:relative;
        }
        .brand:after {
            content:''; position:absolute; left:0; right:0; bottom:0; height:6px;
            background: linear-gradient(90deg, #fbbf24, #22d3ee, #34d399);
        }
        .brand-row { display:flex; justify-content:space-between; align-items:center; gap:16px; }
        .brand img { height:58px; width:auto; background:#fff; border-radius:12px; padding:4px 8px; }
        .brand h1 { font-size:1.55rem; font-weight:800; margin:0 0 4px; }
        .brand .sub { opacity:.82; font-weight:700; font-size:.92rem; }
        .meta {
            display:grid; grid-template-columns: repeat(4, 1fr); gap:10px;
            padding:16px 22px; background:#f8fafc; border-bottom:1px solid #e8eef5;
        }
        .meta .box { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:10px 12px; }
        .meta span { display:block; color:#64748b; font-size:.72rem; font-weight:800; }
        .meta b { font-size:.95rem; }
        .filters { padding:16px 22px; display:flex; flex-wrap:wrap; gap:10px; align-items:end; background:#fff; }
        .filters label { display:block; font-size:.72rem; font-weight:800; color:#64748b; margin-bottom:6px; }
        .filters .form-control, .filters .form-select { min-height:44px; border-radius:12px; }
        .body { padding:8px 22px 24px; }
        table { width:100%; border-collapse:separate; border-spacing:0; overflow:hidden; border-radius:14px; }
        th, td { padding:12px 12px; vertical-align:top; border-bottom:1px solid #e8eef5; }
        th { background:#0f172a; color:#fff; font-size:.82rem; font-weight:800; }
        th:first-child { border-top-right-radius:14px; }
        th:last-child { border-top-left-radius:14px; }
        tbody tr:nth-child(even) { background:#f8fafc; }
        .ok { color:#047857; font-weight:800; }
        .no { color:#b91c1c; font-weight:800; }
        .empty { text-align:center; padding:48px 12px; color:#64748b; }
        .foot { padding:14px 22px 22px; color:#64748b; font-size:.85rem; display:flex; justify-content:space-between; }
        @media print {
            body { background:#fff; }
            .no-print { display:none !important; }
            .page { margin:0; max-width:none; }
            .sheet { box-shadow:none; border-radius:0; }
        }
        @media (max-width: 800px) { .meta { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
<div class="page">
    <div class="sheet">
        <div class="brand">
            <div class="brand-row">
                <div>
                    <div class="sub">{{ config('app.company_name') }} · ملاحظات</div>
                    <h1>تقرير مهام</h1>
                    <div class="sub">من {{ $from }} إلى {{ $to }}</div>
                </div>
                <img src="{{ asset('img/color_logoo.jpg') }}" alt="logo" onerror="this.style.display='none'">
            </div>
        </div>

        <div class="meta">
            <div class="box"><span>المستخدم</span><b>{{ $selected->name ?? 'لم يُحدد' }}</b></div>
            <div class="box"><span>الفترة</span><b>{{ $from }} — {{ $to }}</b></div>
            <div class="box"><span>مقروء</span><b>{{ $notes->whereNotNull('read_at')->count() }} / {{ $notes->count() }}</b></div>
            <div class="box"><span>منفّذ</span><b>{{ $notes->whereNotNull('executed_at')->count() }} / {{ $notes->count() }}</b></div>
        </div>

        <form method="GET" class="filters no-print">
            <div>
                <label>من</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control">
            </div>
            <div>
                <label>إلى</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control">
            </div>
            <div style="min-width:260px; flex:1">
                <label>المستخدم</label>
                <select name="user_id" id="tnReportUser" class="form-select">
                    <option value="">اختر المستخدم</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ $selected && $selected->id === $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-dark fw-bold" style="border-radius:12px; min-height:44px; padding:0 18px">عرض</button>
            @if($selected)
                <button type="button" class="btn btn-warning fw-bold" style="border-radius:12px; min-height:44px" onclick="window.print()">طباعة</button>
            @endif
            <a class="btn btn-outline-secondary fw-bold" style="border-radius:12px; min-height:44px; display:flex; align-items:center"
               href="{{ route('task-notes.index', ['from' => $from, 'to' => $to, 'user_id' => $selected->id ?? '']) }}">رجوع</a>
        </form>

        <div class="body">
            @if(!$selected)
                <div class="empty">اختر مستخدماً والفترة لعرض من قرأ ومن نفّذ.</div>
            @elseif($notes->isEmpty())
                <div class="empty">لا توجد مهام لهذا المستخدم في الفترة المحددة.</div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>العنوان</th>
                            <th>الملاحظة</th>
                            <th>من</th>
                            <th>القراءة</th>
                            <th>التنفيذ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notes as $note)
                            <tr>
                                <td><strong>{{ $note->title }}</strong></td>
                                <td style="white-space:pre-wrap">{{ $note->body }}</td>
                                <td>{{ $note->creator->name ?? '—' }}<br><small>{{ optional($note->created_at)->format('Y-m-d H:i') }}</small></td>
                                <td>
                                    @if($note->read_at)
                                        <div class="ok">قرأ</div>
                                        {{ $selected->name }}<br>
                                        <small>{{ $note->read_at->format('Y-m-d H:i') }}</small>
                                    @else
                                        <div class="no">لم يقرأ</div>
                                    @endif
                                </td>
                                <td>
                                    @if($note->executed_at)
                                        <div class="ok">نفّذ</div>
                                        {{ $note->executor->name ?? $selected->name }}<br>
                                        <small>{{ $note->executed_at->format('Y-m-d H:i') }}</small>
                                    @else
                                        <div class="no">لم يُنفذ</div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
        <div class="foot">
            <span>تاريخ الطباعة {{ now()->format('Y-m-d H:i') }}</span>
            <span>{{ config('app.company_name') }}</span>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    $('#tnReportUser').select2({
        dir: 'rtl',
        width: '100%',
        placeholder: 'ابحث عن المستخدم',
        allowClear: true,
        language: { noResults: function () { return 'لا توجد نتائج'; } }
    });
});
</script>
</body>
</html>
