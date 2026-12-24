@extends('layouts.app')

@section('title', 'إدارة الشهور المقفلة')

@section('content')
    <div class="container">
        <div class="col-lg-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark mb-0">
                    <h4 class="mb-0"><i class="fas fa-lock me-2"></i>إدارة الشهور المقفلة</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        الجدول يعرض فقط <strong>الأشهر والمشاريع المقفلة</strong>.
                        استخدم النموذج لإضافة قفل جديد.
                        قفل الشهر يمنع التعديل على الجميع ما عدا من لديه صلاحية
                        <strong>تعديل الشهور المقفلة</strong>.
                        الشهر المعتمد لا يُقفل من هنا ولا يُفتح بعد الاعتماد.
                    </div>
                    @can('تعديل الشهور المقفلة')
                        <div class="alert alert-warning">
                            حسابك الحالي يملك صلاحية <strong>تعديل الشهور المقفلة</strong>، لذلك لن يُمنع من تعديل الشهور المقفلة إدارياً.
                            لتجربة المنع: أزل هذه الصلاحية من المستخدم، وأبقِ فقط <strong>إدارة الشهور المقفلة</strong>.
                        </div>
                    @endcan

                    <form method="POST" action="{{ route('month-locks.store') }}" class="row g-2 align-items-end mb-4">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label fw-bold">المشروع</label>
                            <select name="project_id" class="form-select" required>
                                <option value="">اختر المشروع</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">الشهر</label>
                            <select name="month" class="form-select" required>
                                <option value="">اختر الشهر</option>
                                @foreach ($months as $month)
                                    <option value="{{ $month }}">
                                        {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth()->translatedFormat('F Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">ملاحظة (اختياري)</label>
                            <input type="text" name="notes" class="form-control" maxlength="500" placeholder="سبب القفل">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-lock me-1"></i> قفل الشهر
                            </button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>المشروع</th>
                                    <th>الشهر</th>
                                    <th>قُفل بواسطة</th>
                                    <th>تاريخ القفل</th>
                                    <th>ملاحظة</th>
                                    <th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $row)
                                    <tr>
                                        <td>{{ $row['project_name'] }}</td>
                                        <td>{{ $row['month_label'] }}</td>
                                        <td>{{ $row['locked_by'] ?? '—' }}</td>
                                        <td>{{ $row['locked_at'] ? $row['locked_at']->format('Y-m-d H:i') : '—' }}</td>
                                        <td>{{ $row['notes'] ?? '—' }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('month-locks.destroy') }}" class="d-inline"
                                                  onsubmit="return confirm('فك قفل هذا الشهر لهذا المشروع؟');">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="project_id" value="{{ $row['project_id'] }}">
                                                <input type="hidden" name="month" value="{{ $row['month'] }}">
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="fas fa-unlock me-1"></i> فك القفل
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-muted py-4">لا توجد أشهر مقفلة حالياً.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
