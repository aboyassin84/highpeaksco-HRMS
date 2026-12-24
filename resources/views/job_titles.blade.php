@extends('layouts.app')

@section('title', 'إدارة المسميات الوظيفية')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">💼 إدارة المسميات الوظيفية</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')
                    @can('إضافة')
                        <!-- زر إضافة مسمى وظيفي جديد -->
                        <button class="btn btn-primary mb-3 w-100" data-bs-toggle="modal" data-bs-target="#addJobTitleModal">
                            ➕ إضافة مسمى وظيفي جديد
                        </button>
                    @endcan
                    <!-- جدول المسميات الوظيفية -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">المسمى الوظيفي</th>
                                    <th class="text-center">الوصف</th>
                                    <th class="text-center">عدد الموظفين النشطين</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jobTitles as $jobTitle)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $jobTitle->name }}</td>
                                        <td>{{ $jobTitle->description ?? '-' }}</td>
                                        <td>
                                            <a href="#" class="text-decoration-none" data-bs-toggle="modal" 
                                               data-bs-target="#employeesModal{{ $jobTitle->id }}">
                                                <span class="badge bg-success rounded-pill">
                                                    👤 {{ $jobTitle->employees_count }} موظف نشط
                                                </span>
                                            </a>
                                        </td>
                                        <td>
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editJobTitleModal{{ $jobTitle->id }}">
                                                    ✏ تعديل
                                                </button>
                                            @endcan
                                            @can('حذف')
                                                <form action="{{ route('job_titles.destroy', $jobTitle->id) }}"
                                                    method="POST" class="d-inline delete-job-title-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف المسمى الوظيفي: {{ $jobTitle->name }}؟')">
                                                        🗑 حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- مودال تعديل المسمى الوظيفي -->
                                    <div class="modal fade" id="editJobTitleModal{{ $jobTitle->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">✏ تعديل المسمى الوظيفي</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('job_titles.update', $jobTitle->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row mb-3">
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">المسمى الوظيفي:</label>
                                                                <input type="text" class="form-control" name="name"
                                                                    value="{{ $jobTitle->name }}" required>
                                                            </div>
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">الوصف:</label>
                                                                <textarea class="form-control" name="description">{{ $jobTitle->description }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-success w-50">💾
                                                                حفظ</button>
                                                            <button type="button" class="btn btn-secondary w-50"
                                                                data-bs-dismiss="modal">❌ إغلاق</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- مودال عرض موظفي المسمى الوظيفي النشطين -->
                                    <div class="modal fade" id="employeesModal{{ $jobTitle->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">👥 موظفو المسمى الوظيفي: {{ $jobTitle->name }} (النشطون)</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    @php
                                                        $activeEmployees = $jobTitle->employees->where('is_active', 1);
                                                    @endphp
                                                    @if($activeEmployees->count() > 0)
                                                        <ul class="list-group">
                                                            @foreach($activeEmployees as $employee)
                                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <div>
                                                                        <i class="bi bi-person-circle"></i> {{ $employee->name }}
                                                                        <small class="text-muted">({{ $employee->department->name ?? 'بدون قسم' }})</small>
                                                                    </div>
                                                                    <span class="badge bg-success rounded-pill">نشط</span>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <p class="text-center text-muted">لا يوجد موظفون نشطون في هذا المسمى الوظيفي</p>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال إضافة مسمى وظيفي جديد -->
    <div class="modal fade" id="addJobTitleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة مسمى وظيفي جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('job_titles.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">المسمى الوظيفي:</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">الوصف:</label>
                                <textarea class="form-control" name="description"></textarea>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection