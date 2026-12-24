@extends('layouts.app')

@section('title', 'إدارة الإجازات الرسمية')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <!-- رأس الصفحة -->
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">📅 إدارة الإجازات الرسمية</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')

                    <!-- جدول الإجازات -->
                    <h5 class="mt-4">📅 الإجازات الرسمية</h5>
                    @can('إضافة')
                        <button class="btn btn-primary mb-3 w-100" data-bs-toggle="modal" data-bs-target="#addHolidayModal">
                            ➕ إضافة إجازة رسمية جديدة
                        </button>
                    @endcan
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">الاسم</th>
                                    <th class="text-center">التاريخ</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($holidays as $holiday)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $holiday->name }}</td>
                                        <td>{{ $holiday->date }}</td>
                                        <td>
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editHolidayModal{{ $holiday->id }}">
                                                    ✏ تعديل
                                                </button>
                                            @endcan
                                            @can('حذف')
                                                <form action="{{ route('holidays.destroy', $holiday->id) }}" method="POST"
                                                    class="d-inline delete-holiday-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف الإجازة: {{ $holiday->name }}؟')">
                                                        🗑 حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- مودال تعديل إجازة -->
                                    <div class="modal fade" id="editHolidayModal{{ $holiday->id }}" tabindex="-1"
                                        aria-labelledby="editHolidayModalLabel{{ $holiday->id }}">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editHolidayModalLabel{{ $holiday->id }}">✏
                                                        تعديل إجازة رسمية</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="إغلاق"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('holidays.update', $holiday->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row mb-3">
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">الاسم: <span
                                                                        class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" name="name"
                                                                    value="{{ $holiday->name }}" required>
                                                                <small class="form-text text-muted">مثال: عيد الفطر</small>
                                                            </div>
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label me-2">التاريخ: <span
                                                                        class="text-danger">*</span></label>
                                                                <input type="date" class="form-control" name="date"
                                                                    value="{{ $holiday->date }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-success w-50 me-2">💾
                                                                حفظ</button>
                                                            <button type="button" class="btn btn-secondary w-50"
                                                                data-bs-dismiss="modal">❌ إغلاق</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- مودال إضافة إجازة رسمية جديدة -->
                    <div class="modal fade" id="addHolidayModal" tabindex="-1" aria-labelledby="addHolidayModalLabel">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addHolidayModalLabel">➕ إضافة إجازة رسمية جديدة</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="إغلاق"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('holidays.store') }}" method="POST">
                                        @csrf
                                        <div class="row mb-3">
                                            <div class="col-md-6 d-flex align-items-center">
                                                <label class="form-label me-2">الاسم: <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="name" required>
                                                <small class="form-text text-muted">مثال: عيد الفطر</small>
                                            </div>
                                            <div class="col-md-6 d-flex align-items-center">
                                                <label class="form-label me-2">التاريخ: <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" class="form-control" name="date" required>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <button type="submit" class="btn btn-success w-50 me-2">💾 حفظ</button>
                                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌
                                                إغلاق</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- إضافة المكتبات اللازمة -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>

    <!-- تنسيق Select2 -->
    <style>
        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
        }

        .select2-dropdown {
            z-index: 1051;
        }
    </style>

    <!-- جافاسكربت لتفعيل الوظائف -->
    <script>
        $(document).ready(function() {
            // تفعيل Select2 لقائمة الموظفين (لو موجودة)
            $('.select2').select2({
                placeholder: "اختر الموظف",
                allowClear: true
            });



            // تأكيد الحذف
            $('.delete-holiday-form').on('submit', function(e) {
                if (!confirm('هل أنت متأكد من حذف هذا السجل؟')) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endsection
