@extends('layouts.app')

@section('title', 'إدارة المشاريع')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark position-relative">
                    @can('مدير الشؤون الادارية')
                        <a href="{{ route('user_projects.index') }}" class="btn btn-primary position-absolute start-0 ms-3">
                            <i class="bi bi-people-fill me-1"></i> إدارة تعيين المشاريع للمستخدمين
                        </a>
                    @endcan
                    <h4 class="mb-0">
                        <i class="bi bi-folder-fill me-2"></i> إدارة المشاريع
                    </h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')
                    
                    <!-- أزرار الإجراءات -->
                    <div class="mb-3 d-flex justify-content-between gap-2 flex-wrap">
                        @can('إضافة')
                            <button class="btn btn-primary flex-grow-1" data-bs-toggle="modal" data-bs-target="#addProjectModal">
                                <i class="bi bi-plus-circle-fill me-1"></i> إضافة مشروع جديد
                            </button>
                        @endcan
                        <a href="{{ route('projectCosts') }}" class="btn btn-info flex-grow-1 text-white">
                            <i class="bi bi-pie-chart-fill me-1"></i> مركز تكلفة المشروعات
                        </a>
                        <!-- زر طباعة صغير -->
                        <button class="btn btn-success btn-sm px-3" id="printProjectsBtn">
                            <i class="bi bi-printer-fill me-1"></i> طباعة
                        </button>
                    </div>

                    <!-- فلترة المشاريع -->
                    <div class="mb-3">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary filter-btn" data-filter="all">
                                <i class="bi bi-grid-3x3-gap-fill me-1"></i> الكل
                            </button>
                            <button type="button" class="btn btn-outline-success filter-btn" data-filter="active">
                                <i class="bi bi-check-circle-fill me-1"></i> النشطة
                            </button>
                            <button type="button" class="btn btn-outline-secondary filter-btn" data-filter="inactive">
                                <i class="bi bi-x-circle-fill me-1"></i> غير النشطة
                            </button>
                        </div>
                    </div>

                    <!-- جدول المشاريع -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable" id="projectsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center"><i class="bi bi-hash"></i> #</th>
                                    <th class="text-center"><i class="bi bi-tag-fill"></i> الاسم</th>
                                    <th class="text-center"><i class="bi bi-file-text-fill"></i> الوصف</th>
                                    <th class="text-center"><i class="bi bi-people-fill"></i> الموظفين النشطين</th>
                                    <th class="text-center"><i class="bi bi-toggle-on"></i> الحالة</th>
                                    <th class="text-center"><i class="bi bi-calendar-x-fill"></i> تاريخ التعطيل</th>
                                    <th class="text-center"><i class="bi bi-gear-fill"></i> الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($projects as $project)
                                    <tr data-status="{{ $project->is_active ? 'active' : 'inactive' }}"
                                        data-project-name="{{ $project->name }}"
                                        data-project-desc="{{ $project->description }}"
                                        data-employees-count="{{ $project->active_employees_count ?? 0 }}"
                                        data-is-active="{{ $project->is_active ? '1' : '0' }}"
                                        data-inactive-date="{{ $project->inactive_date ?? '' }}">
                                        <td>
                                            <span class="fw-bold">{{ $loop->iteration }}</span>
                                        </td>
                                        <td>
                                            <i class="bi bi-folder2-open-fill text-primary me-1"></i>
                                            {{ $project->name }}
                                        </td>
                                        <td>
                                            @if($project->description)
                                                <i class="bi bi-chat-right-text text-secondary me-1"></i>
                                                {{ Str::limit($project->description, 50) }}
                                            @else
                                                <span class="text-muted">
                                                    <i class="bi bi-dash-circle"></i> لا يوجد وصف
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $activeCount = $project->active_employees_count ?? 0;
                                                $badgeClass = $activeCount > 0 ? 'bg-success' : 'bg-secondary';
                                            @endphp
                                            <span class="badge {{ $badgeClass }} fs-6 p-2">
                                                <i class="bi bi-person-badge-fill me-1"></i>
                                                {{ $activeCount }} 
                                                {{ $activeCount == 1 ? 'موظف' : 'موظفين' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($project->is_active)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle-fill me-1"></i> نشط
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-x-circle-fill me-1"></i> غير نشط
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($project->inactive_date)
                                                <i class="bi bi-calendar-event text-danger me-1"></i>
                                                {{ \Carbon\Carbon::parse($project->inactive_date)->format('Y-m-d') }}
                                            @else
                                                <span class="text-muted">
                                                    <i class="bi bi-dash-circle"></i> -
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-1 action-buttons">
                                                @can('تعديل')
                                                    <button class="btn btn-warning btn-xs" data-bs-toggle="modal"
                                                        data-bs-target="#editProjectModal{{ $project->id }}"
                                                        title="تعديل">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </button>
                                                @endcan
                                                
                                                @can('تعديل')
                                                    <form action="{{ route('projects.toggleStatus', $project->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('POST')
                                                        <button type="submit" class="btn btn-{{ $project->is_active ? 'secondary' : 'success' }} btn-xs"
                                                            title="{{ $project->is_active ? 'تعطيل' : 'تفعيل' }}"
                                                            onclick="return confirm('هل أنت متأكد من {{ $project->is_active ? 'تعطيل' : 'تفعيل' }} المشروع: {{ $project->name }}؟')">
                                                            <i class="bi bi-{{ $project->is_active ? 'toggle-off' : 'toggle-on' }}"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                                
                                                @can('حذف')
                                                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                                                        class="d-inline delete-project-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-xs"
                                                            title="حذف">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- مودال تعديل المشروع -->
                                    <div class="modal fade" id="editProjectModal{{ $project->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-warning text-white">
                                                    <h5 class="modal-title">
                                                        <i class="bi bi-pencil-square me-2"></i> تعديل المشروع
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('projects.update', $project->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold">
                                                                    <i class="bi bi-tag-fill text-primary me-1"></i> الاسم:
                                                                </label>
                                                                <input type="text" class="form-control" name="name"
                                                                    value="{{ $project->name }}" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold">
                                                                    <i class="bi bi-file-text-fill text-primary me-1"></i> الوصف:
                                                                </label>
                                                                <textarea class="form-control" name="description" rows="3">{{ $project->description }}</textarea>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox" 
                                                                           id="is_active_{{ $project->id }}" 
                                                                           name="is_active" 
                                                                           value="1"
                                                                           {{ $project->is_active ? 'checked' : '' }}>
                                                                    <label class="form-check-label fw-bold" for="is_active_{{ $project->id }}">
                                                                        <i class="bi bi-toggle-on text-success me-1"></i>
                                                                        المشروع نشط
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="d-flex justify-content-between gap-2">
                                                            <button type="submit" class="btn btn-success w-50">
                                                                <i class="bi bi-save-fill me-1"></i> حفظ التغييرات
                                                            </button>
                                                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">
                                                                <i class="bi bi-x-circle-fill me-1"></i> إغلاق
                                                            </button>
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

    <!-- مودال إضافة مشروع جديد -->
    <div class="modal fade" id="addProjectModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle-fill me-2"></i> إضافة مشروع جديد
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('projects.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-tag-fill text-danger me-1"></i> الاسم:
                                </label>
                                <input type="text" class="form-control" name="name" placeholder="أدخل اسم المشروع" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-file-text-fill text-danger me-1"></i> الوصف:
                                </label>
                                <textarea class="form-control" name="description" rows="3" placeholder="أدخل وصف المشروع (اختياري)"></textarea>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <button type="submit" class="btn btn-primary w-50">
                                <i class="bi bi-check-circle-fill me-1"></i> إضافة المشروع
                            </button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle-fill me-1"></i> إغلاق
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- SweetAlert2 CSS & JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            font-family: 'Noto Sans Arabic', sans-serif;
            background-color: #f8fafc;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .alert {
            border-radius: 0;
            margin-bottom: 0;
        }

        .form-label {
            color: #1f2a44;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 0.6rem;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* ===== أزرار الإجراءات الصغيرة ===== */
        .btn-xs {
            padding: 0.25rem 0.5rem !important;
            font-size: 0.75rem !important;
            line-height: 1.2 !important;
            border-radius: 6px !important;
            min-width: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-xs i {
            font-size: 0.85rem;
        }
        .btn-xs:hover {
            transform: translateY(-1px) scale(1.05);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
        }
        .action-buttons {
            gap: 4px !important;
        }
        .action-buttons form {
            display: inline-flex;
        }

        .table {
            margin-bottom: 0;
        }

        .table th,
        .table td {
            vertical-align: middle;
            padding: 0.75rem;
        }

        .table thead th {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            font-weight: 600;
            border: none;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .badge {
            font-size: 0.85rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .badge.fs-6 {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }

        .form-check-input:checked {
            background-color: #28a745;
            border-color: #28a745;
        }

        .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        .modal-header {
            border-bottom: none;
        }

        .btn-group .btn {
            border-radius: 8px;
            margin: 0 2px;
        }

        .filter-btn.active {
            background-color: #0d6efd;
            color: white;
            border-color: #0d6efd;
        }

        /* تحسين عرض الجدول على الشاشات الصغيرة */
        @media (max-width: 768px) {
            .table th, .table td {
                padding: 0.5rem;
                font-size: 0.85rem;
            }
            
            .btn-xs {
                padding: 0.2rem 0.4rem !important;
                font-size: 0.7rem !important;
                min-width: 26px;
            }
            
            .badge {
                font-size: 0.75rem;
                padding: 0.3rem 0.6rem;
            }
        }
        
        /* تأثيرات حركية */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .card {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* تنسيق خاص للجدول */
        .DataTable_wrapper {
            overflow-x: auto;
        }
        
        /* تحسين عرض أيقونات Bootstrap */
        i {
            vertical-align: middle;
        }
    </style>

    <script>
        $(document).ready(function() {
            // فلترة المشاريع حسب الحالة
            $('.filter-btn').on('click', function() {
                var filter = $(this).data('filter');
                
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');
                
                $('tbody tr').each(function() {
                    var status = $(this).data('status');
                    
                    if (filter === 'all' || filter === status) {
                        $(this).fadeIn(200);
                    } else {
                        $(this).fadeOut(200);
                    }
                });
            });
            
            $('.filter-btn[data-filter="all"]').addClass('active');
            
            // عرض رسائل التنبيه باستخدام SweetAlert2
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'تم بنجاح!',
                    text: '{{ session("success") }}',
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#28a745',
                    timer: 3000
                });
            @endif
            
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ!',
                    text: '{{ session("error") }}',
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#dc3545'
                });
            @endif
            
            @if(session('warning'))
                Swal.fire({
                    icon: 'warning',
                    title: 'تنبيه',
                    text: '{{ session("warning") }}',
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#ffc107'
                });
            @endif

            // ============================================
            // زر طباعة المشاريع النشطة التي بها موظفين
            // ============================================
            $('#printProjectsBtn').on('click', function () {
                let printRows = '';
                let counter = 1;

                $('#projectsTable tbody tr').each(function () {
                    let employeesCount = parseInt($(this).data('employees-count')) || 0;
                    let isActive = $(this).data('is-active') == '1';

                    if (isActive && employeesCount > 0) {
                        let name = $(this).data('project-name');
                        let description = $(this).data('project-desc') || '-';
                        let employeesText = employeesCount + ' موظف';

                        printRows += `
                            <tr>
                                <td style="text-align:center;font-weight:bold;color:#1e3a8a;">${counter}</td>
                                <td style="text-align:center;">${name}</td>
                                <td style="text-align:center;">${description}</td>
                                <td style="text-align:center;">
                                    <span class="emp-badge">${employeesText}</span>
                                </td>
                            </tr>
                        `;
                        counter++;
                    }
                });

                if (printRows === '') {
                    Swal.fire({
                        icon: 'info',
                        title: 'لا توجد بيانات',
                        text: 'لا توجد مشاريع نشطة تحتوي على موظفين لطباعتها.',
                        confirmButtonText: 'حسناً',
                        confirmButtonColor: '#2563eb'
                    });
                    return;
                }

                let systemName = 'نظام إدارة الموارد البشرية';
                let systemSlogan = 'إدارة المشاريع والموظفين';
                let logoUrl = '{{ asset("images/logo.png") }}';
                let printDate = new Date().toLocaleString('ar-EG', {
                    year: 'numeric', month: 'long', day: 'numeric',
                    hour: '2-digit', minute: '2-digit'
                });

                let printWindow = window.open('', '_blank', 'width=1000,height=750');

                if (!printWindow) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'تنبيه',
                        text: 'يرجى السماح بالنوافذ المنبثقة لطباعة التقرير.',
                        confirmButtonText: 'حسناً'
                    });
                    return;
                }

                printWindow.document.write(`
                    <!DOCTYPE html>
                    <html lang="ar" dir="rtl">
                    <head>
                        <meta charset="UTF-8">
                        <title>تقرير المشاريع - ${systemName}</title>
                        <style>
                            * { box-sizing: border-box; margin: 0; padding: 0; }
                            body {
                                font-family: 'Tahoma', 'Arial', sans-serif;
                                background: #fff;
                                color: #222;
                                direction: rtl;
                            }
                            .print-header {
                                background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 60%, #3b82f6 100%);
                                color: #fff;
                                padding: 22px 30px;
                                display: flex;
                                align-items: center;
                                justify-content: space-between;
                                border-bottom: 4px solid #f59e0b;
                            }
                            .header-right { display: flex; align-items: center; gap: 18px; }
                            .header-logo {
                                width: 75px; height: 75px;
                                background: #fff; border-radius: 50%;
                                display: flex; align-items: center; justify-content: center;
                                overflow: hidden;
                                box-shadow: 0 3px 10px rgba(0,0,0,0.25);
                                flex-shrink: 0;
                            }
                            .header-logo img { width: 100%; height: 100%; object-fit: contain; padding: 6px; }
                            .header-logo .logo-fallback { font-size: 34px; color: #1e3a8a; font-weight: bold; }
                            .header-titles h1 { font-size: 22px; font-weight: bold; margin-bottom: 4px; }
                            .header-titles p { font-size: 13px; opacity: 0.9; }
                            .header-left { text-align: left; font-size: 12.5px; line-height: 1.7; }
                            .header-left .badge-report {
                                background: #f59e0b; color: #1e3a8a; font-weight: bold;
                                padding: 5px 14px; border-radius: 20px;
                                display: inline-block; margin-bottom: 6px; font-size: 12px;
                            }
                            .report-title-bar {
                                background: #f1f5f9; padding: 14px 30px;
                                border-bottom: 2px solid #e2e8f0;
                                display: flex; align-items: center; justify-content: space-between;
                            }
                            .report-title-bar h2 {
                                font-size: 18px; color: #1e3a8a; font-weight: bold;
                                display: flex; align-items: center; gap: 8px;
                            }
                            .report-title-bar .count-badge {
                                background: #2563eb; color: #fff;
                                padding: 4px 14px; border-radius: 20px;
                                font-size: 13px; font-weight: bold;
                            }
                            .table-wrapper { padding: 20px 30px 30px; }
                            table {
                                width: 100%; border-collapse: collapse;
                                overflow: hidden; border-radius: 8px;
                                box-shadow: 0 2px 12px rgba(0,0,0,0.08);
                            }
                            thead th {
                                background: linear-gradient(135deg, #1e3a8a, #2563eb);
                                color: #fff; padding: 12px 10px;
                                font-size: 14px; font-weight: bold;
                                border: 1px solid #1e3a8a; text-align: center;
                            }
                            tbody td {
                                padding: 10px; font-size: 13.5px;
                                border: 1px solid #cbd5e1; text-align: center; color: #334155;
                            }
                            tbody tr:nth-child(even) { background: #f8fafc; }
                            tbody td:first-child {
                                font-weight: bold; color: #1e3a8a; background: #f1f5f9;
                            }
                            .emp-badge {
                                display: inline-block;
                                background: #dcfce7;
                                color: #166534;
                                font-weight: bold;
                                padding: 3px 12px;
                                border-radius: 15px;
                                font-size: 12.5px;
                            }
                            .print-footer {
                                margin-top: 10px; padding: 15px 30px;
                                background: #1e3a8a; color: #fff; font-size: 11.5px;
                                display: flex; justify-content: space-between; align-items: center;
                                border-top: 4px solid #f59e0b;
                            }
                            .print-footer .dot {
                                width: 8px; height: 8px; background: #22c55e;
                                border-radius: 50%; display: inline-block; margin-left: 6px;
                            }
                            @page { size: A4; margin: 0; }
                            @media print {
                                body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                                .no-print { display: none !important; }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="print-header">
                            <div class="header-right">
                                <div class="header-logo">
                                    <img src="${logoUrl}" alt="Logo"
                                         onerror="this.style.display='none'; this.parentNode.innerHTML='<span class=\\'logo-fallback\\'>🏢</span>';">
                                </div>
                                <div class="header-titles">
                                    <h1>${systemName}</h1>
                                    <p>${systemSlogan}</p>
                                </div>
                            </div>
                            <div class="header-left">
                                <span class="badge-report">📋 تقرير رسمي</span>
                                <div>📅 ${printDate}</div>
                            </div>
                        </div>

                        <div class="report-title-bar">
                            <h2>📂 تقرير المشاريع النشطة التي بها موظفين</h2>
                            <span class="count-badge">${counter - 1} مشروع</span>
                        </div>

                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th style="width:8%;">#</th>
                                        <th style="width:30%;">اسم المشروع</th>
                                        <th style="width:36%;">الوصف</th>
                                        <th style="width:26%;">عدد الموظفين النشطين</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${printRows}
                                </tbody>
                            </table>
                        </div>

                        <div class="print-footer">
                            <div><span class="dot"></span> تم إنشاء هذا التقرير آلياً من ${systemName}</div>
                            <div>© ${new Date().getFullYear()} - جميع الحقوق محفوظة</div>
                        </div>
                    </body>
                    </html>
                `);

                printWindow.document.close();

                // ============================================
                // آلية الإغلاق التلقائي المحسّنة
                // ============================================
                let isClosed = false;

                const closePrintWindow = function () {
                    try {
                        if (!isClosed && printWindow && !printWindow.closed) {
                            isClosed = true;
                            printWindow.close();
                        }
                    } catch (e) {
                        console.warn('تعذر إغلاق نافذة الطباعة:', e);
                    }
                };

                // دالة تنفيذ الطباعة
                const doPrint = function () {
                    try {
                        printWindow.focus();
                        printWindow.print();
                    } catch (e) {
                        console.warn('تعذر تنفيذ الطباعة:', e);
                        // إذا فشلت الطباعة، أغلق النافذة
                        closePrintWindow();
                        return;
                    }

                    // 1) استخدام onafterprint (الأكثر موثوقية في Chrome/Edge/Firefox الحديث)
                    printWindow.onafterprint = function () {
                        setTimeout(closePrintWindow, 300);
                    };

                    // 2) استخدام matchMedia للاستماع لنهاية الطباعة (احتياطي)
                    try {
                        const mediaQueryList = printWindow.matchMedia('print');
                        mediaQueryList.addListener(function (mql) {
                            if (!mql.matches) {
                                setTimeout(closePrintWindow, 300);
                            }
                        });
                    } catch (e) { /* تجاهل */ }

                    // 3) احتياطي أخير: إغلاق بعد 3 ثوانٍ
                    setTimeout(closePrintWindow, 3000);
                };

                // انتظر تحميل المحتوى ثم اطبع
                printWindow.onload = function () {
                    setTimeout(doPrint, 500);
                };

                // احتياطي في حال فشل onload
                setTimeout(function () {
                    if (!isClosed && printWindow.document.readyState === 'complete') {
                        doPrint();
                    }
                }, 1500);
            });
        });
        
        // تأكيد الحذف باستخدام SweetAlert2
        document.querySelectorAll('.delete-project-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: "لن تتمكن من استعادة هذا المشروع بعد الحذف!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'نعم، احذف المشروع',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    </script>
@endsection