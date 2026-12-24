@extends('layouts.app')

@section('title', 'إظهار المرتبات في البوابة')

@section('content')
<div class="container">
    <div class="col-lg-12 mx-auto">
        <div class="card shadow-sm">
            <div class="alert text-white text-center fw-bold bg-dark mb-0">
                <h4 class="mb-0"><i class="fas fa-mobile-screen me-2"></i>إظهار المرتبات في بوابة الموظفين</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="alert alert-info">
                    اختر مشروعاً وشهراً <strong>غير معتمد</strong> ليظهر للموظفين في البوابة للمراجعة.
                    الحساب يتم مرة واحدة هنا ويُحفظ. الموظفون يقرأون الصف المحفوظ ولا يعيدون الحساب.
                    بعد الاعتماد يختفي الشهر من هذه الصفحة تلقائياً لأن البوابة تقرأ من الاعتماد.
                    إذا عدّلت حضوراً أو جزاء بعد الإظهار، اضغط <strong>تحديث المعاينة</strong>.
                </div>

                <form method="POST" action="{{ route('portal-salary-release.store') }}" class="row g-2 align-items-end mb-4">
                    @csrf
                    <div class="col-md-5">
                        <label class="form-label fw-bold">المشروع</label>
                        <select name="project_id" id="portalProjectSelect" class="form-select" required>
                            <option value="">اختر المشروع</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">الشهر</label>
                        <select name="month" id="portalMonthSelect" class="form-select" required disabled>
                            <option value="">اختر المشروع أولاً</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100"
                                onclick="this.disabled=true; this.form.submit();">
                            <i class="fas fa-calculator me-1"></i> حساب وإظهار في البوابة
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>المشروع</th>
                                <th>الشهر</th>
                                <th>عدد الموظفين</th>
                                <th>آخر حساب</th>
                                <th>بواسطة</th>
                                <th>إجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($releases as $release)
                                <tr>
                                    <td>{{ $release->project->name ?? '—' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($release->month)->translatedFormat('F Y') }}</td>
                                    <td>{{ $release->employee_count }}</td>
                                    <td>
                                        {{ $release->generated_at ? $release->generated_at->format('Y-m-d H:i') : '—' }}
                                    </td>
                                    <td>{{ $release->generator->name ?? $release->creator->name ?? '—' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('portal-salary-release.refresh', $release->id) }}"
                                              class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning"
                                                    onclick="this.disabled=true; this.form.submit();">
                                                <i class="fas fa-rotate me-1"></i> تحديث المعاينة
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('portal-salary-release.destroy', $release->id) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('إيقاف الظهور في البوابة لهذا الشهر؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-eye-slash me-1"></i> إيقاف
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-muted py-4">
                                        لا توجد أشهر غير معتمدة ظاهرة في البوابة حالياً.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    (function () {
        const monthsByProject = @json($unapprovedMonthsByProject);
        const monthLabels = @json($monthLabels);
        const projectSelect = document.getElementById('portalProjectSelect');
        const monthSelect = document.getElementById('portalMonthSelect');
        const selectedMonth = @json(old('month'));

        function fillMonths(projectId, preferredMonth) {
            monthSelect.innerHTML = '';
            const months = monthsByProject[String(projectId)] || [];

            if (!projectId || months.length === 0) {
                monthSelect.disabled = true;
                const empty = document.createElement('option');
                empty.value = '';
                empty.textContent = projectId ? 'لا توجد أشهر غير معتمدة' : 'اختر المشروع أولاً';
                monthSelect.appendChild(empty);
                return;
            }

            monthSelect.disabled = false;
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'اختر الشهر';
            monthSelect.appendChild(placeholder);

            months.forEach(function (month) {
                const option = document.createElement('option');
                option.value = month;
                option.textContent = monthLabels[month] || month;
                if (preferredMonth && preferredMonth === month) {
                    option.selected = true;
                }
                monthSelect.appendChild(option);
            });
        }

        projectSelect.addEventListener('change', function () {
            fillMonths(this.value, null);
        });

        if (projectSelect.value) {
            fillMonths(projectSelect.value, selectedMonth);
        }
    })();
</script>
@endsection

