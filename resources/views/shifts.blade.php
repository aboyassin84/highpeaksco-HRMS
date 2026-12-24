@extends('layouts.app')

@section('title', 'إدارة الورديات')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white fw-bold bg-dark d-flex justify-content-between align-items-center">
                @can('مدير الشؤون الادارية')
                    <a href="{{ route('shift-management.index') }}" 
                       class="btn btn-light btn-sm fw-bold">
                        🔄 تغيير شيفت
                    </a>
                @endcan
                <h4 class="mb-0 mx-auto text-center">
                    📅 إدارة الورديات
                </h4>
                <span style="width:100px;"></span>
            </div>

                <div class="card-body" id="container">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            ✅ {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            ⚠ {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>⚠ {{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @can('إضافة')
                        <button class="btn btn-primary mb-3 w-100" data-bs-toggle="modal" data-bs-target="#addShiftModal">
                            ➕ إضافة وردية جديد
                        </button>
                    @endcan
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>وقت البداية</th>
                                    <th>وقت النهاية</th>
                                    <th>عدد الساعات</th>
                                    <th>الوصف</th>
                                    <th>عدد الموظفين</th>
                                    <th>عدد المشاريع</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($shifts as $shift)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $shift->name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}</td>
                                        <td>
                                            @if (fmod($shift->hours, 1) == 0)
                                                {{ number_format($shift->hours, 0) }} ساعات
                                            @else
                                                {{ number_format($shift->hours, 1) }} ساعة
                                            @endif
                                        </td>
                                        <td>{{ $shift->description ?? '-' }}</td>
                                        <td>
                                            @if($shift->employees_count > 0)
                                                <a href="{{ route('employees.index', ['shift_id' => $shift->id]) }}" 
                                                   class="btn btn-info btn-sm"
                                                   data-bs-toggle="tooltip" 
                                                   title="{{ $shift->employees_count }} موظف في هذه الوردية">
                                                    👥 {{ $shift->employees_count }}
                                                </a>
                                            @else
                                                <span class="badge bg-secondary" 
                                                      data-bs-toggle="tooltip" 
                                                      title="لا يوجد موظفين في هذه الوردية">
                                                    0
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($shift->projects_count > 0)
                                                @php
                                                    $projectsList = '';
                                                    foreach($shift->projects as $index => $project) {
                                                        $projectsList .= ($index + 1) . '. ' . $project->name . '\n';
                                                    }
                                                @endphp
                                                <a href="{{ route('employees.index', ['shift_id' => $shift->id]) }}" 
                                                   class="btn btn-success btn-sm position-relative"
                                                   data-bs-toggle="tooltip" 
                                                   data-bs-html="true"
                                                   title="<strong>المشاريع في هذه الوردية:</strong><br>{{ $shift->projects->pluck('name')->implode('<br>• ') }}">
                                                    📊 {{ $shift->projects_count }}
                                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info" 
                                                          style="font-size: 10px;"
                                                          data-bs-toggle="tooltip" 
                                                          data-bs-html="true"
                                                          title="عرض التفاصيل">
                                                        ?
                                                    </span>
                                                </a>
                                            @else
                                                <span class="badge bg-secondary" 
                                                      data-bs-toggle="tooltip" 
                                                      title="لا يوجد مشاريع مرتبطة بهذه الوردية">
                                                    0
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editShiftModal{{ $shift->id }}">
                                                    ✏ تعديل
                                                </button>
                                            @endcan
                                            @can('حذف')
                                                <form action="{{ route('shifts.destroy', $shift->id) }}" method="POST"
                                                    class="d-inline delete-shift-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف الوردية: {{ $shift->name }}؟')">
                                                        🗑 حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- نموذج تعديل الوردية -->
<div class="modal fade edit-shift-modal" id="editShiftModal{{ $shift->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">✏ تعديل الوردية: {{ $shift->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('shifts.update', $shift->id) }}" method="POST" class="shift-form">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6 d-flex align-items-center">
                            <label class="form-label me-2">الاسم:</label>
                            <input type="text" class="form-control" name="name"
                                value="{{ $shift->name }}" required>
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <label class="form-label me-2">الوصف:</label>
                            <textarea class="form-control" name="description">{{ $shift->description }}</textarea>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 d-flex align-items-center">
                            <label class="form-label me-2">وقت البداية:</label>
                            <input type="time" class="form-control start-time"
                                name="start_time"
                                value="{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}"
                                required step="60">
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <label class="form-label me-2">وقت النهاية:</label>
                            <input type="time" class="form-control end-time"
                                name="end_time"
                                value="{{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}"
                                required step="60">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 d-flex align-items-center">
                            <label class="form-label me-2">عدد الساعات:</label>
                            <input type="text" class="form-control hours-output"
                                value="{{ fmod($shift->hours, 1) == 0 ? number_format($shift->hours, 0) . ' ساعات' : number_format($shift->hours, 1) . ' ساعة' }}"
                                readonly>
                            <small class="form-text text-muted">يتم الحساب تلقائيًا</small>
                        </div>
                    </div>
                    
                    <!-- إضافة معلومات إضافية عن المشاريع والموظفين في نموذج التعديل -->
                    @if($shift->projects_count > 0)
                        <div class="alert alert-info">
                            <strong>📊 المشاريع المرتبطة:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($shift->projects as $project)
                                    <li>• {{ $project->name }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    @if($shift->employees_count > 0)
                        <div class="alert alert-info">
                            <strong>👥 عدد الموظفين:</strong> {{ $shift->employees_count }} موظف
                        </div>
                    @endif
                    
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success w-50">💾 حفظ</button>
                        <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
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
                </div>
            </div>
        </div>
    </div>

    <!-- نموذج إضافة وردية -->
    <div class="modal fade" id="addShiftModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة وردية جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('shifts.store') }}" method="POST" class="shift-form">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">الاسم:</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">الوصف:</label>
                                <textarea class="form-control" name="description"></textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">وقت البداية:</label>
                                <input type="time" class="form-control start-time" name="start_time" required
                                    step="60">
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">وقت النهاية:</label>
                                <input type="time" class="form-control end-time" name="end_time" required
                                    step="60">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <label class="form-label me-2">عدد الساعات:</label>
                                <input type="text" class="form-control hours-output" readonly>
                                <small class="form-text text-muted">يتم الحساب تلقائيًا </small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌
                                إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- إضافة مكتبات -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // تفعيل جميع tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl, {
                    boundary: document.body // لمنع قطع التلميح
                })
            });

            // دالة لحساب المدة بالساعات بأعشار
            function calculateDuration(startInput, endInput, outputElement) {
                $(startInput + ', ' + endInput).on('change', function() {
                    let startTime = $(startInput).val();
                    let endTime = $(endInput).val();

                    if (startTime && endTime) {
                        let start = new Date('1970-01-01 ' + startTime);
                        let end = new Date('1970-01-01 ' + endTime);

                        if (end < start) {
                            end.setDate(end.getDate() + 1);
                        }

                        let diffMs = end - start;
                        let minutes = Math.floor(diffMs / 1000 / 60);
                        let hours = Math.floor(minutes / 60);
                        let remainingMinutes = minutes % 60;
                        let decimalMinutes = remainingMinutes === 30 ? 0.5 : Math.round((remainingMinutes / 60) * 10) / 10;
                        let formattedHours = hours + decimalMinutes;

                        if (formattedHours % 1 === 0) {
                            $(outputElement).val(formattedHours + ' ساعات');
                        } else {
                            $(outputElement).val(formattedHours.toFixed(1) + ' ساعة');
                        }
                    }
                });
            }

            // تطبيق الحساب على نموذج الإضافة
            calculateDuration('#addShiftModal .start-time', '#addShiftModal .end-time',
                '#addShiftModal .hours-output');

            // تطبيق الحساب على نماذج التعديل
            $('.edit-shift-modal').each(function() {
                let modalId = $(this).attr('id');
                calculateDuration('#' + modalId + ' .start-time', '#' + modalId + ' .end-time', '#' +
                    modalId + ' .hours-output');
            });

            // تنسيق الإدخال قبل الإرسال
            $('.shift-form').on('submit', function(e) {
                let startTime = $(this).find('.start-time').val();
                let endTime = $(this).find('.end-time').val();

                if (startTime.includes(':')) {
                    startTime = startTime.split(':').slice(0, 2).join(':');
                    $(this).find('.start-time').val(startTime);
                }
                if (endTime.includes(':')) {
                    endTime = endTime.split(':').slice(0, 2).join(':');
                    $(this).find('.end-time').val(endTime);
                }

                let startParts = startTime.split(':').map(Number);
                let endParts = endTime.split(':').map(Number);
                if (startParts.length !== 2 || endParts.length !== 2 ||
                    isNaN(startParts[0]) || isNaN(startParts[1]) ||
                    isNaN(endParts[0]) || isNaN(endParts[1])) {
                    e.preventDefault();
                    alert('يرجى إدخال وقت البداية والنهاية بالصيغة الصحيحة (مثل 08:00)');
                    return false;
                }
            });

            // إعادة تفعيل tooltips بعد أي تحديث في الصفحة
            $(document).ajaxComplete(function() {
                $('[data-bs-toggle="tooltip"]').each(function() {
                    new bootstrap.Tooltip($(this));
                });
            });
        });
    </script>

    <!-- إضافة بعض التنسيقات الإضافية -->
    <style>
        .tooltip-inner {
            max-width: 350px;
            text-align: right;
            padding: 8px 12px;
            background-color: #333;
            color: #fff;
            border-radius: 6px;
            font-size: 13px;
            line-height: 1.6;
        }
        .tooltip.show {
            opacity: 1;
        }
        .bs-tooltip-top .tooltip-arrow::before {
            border-top-color: #333;
        }
        .badge.bg-info {
            cursor: help;
            font-size: 8px;
            padding: 2px 4px;
        }
    </style>
@endsection