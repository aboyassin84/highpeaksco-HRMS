{{-- resources/views/job-applications/show.blade.php --}}
@extends('layouts.app')

@section('title', 'تفاصيل طلب التوظيف')

@section('content')
<style>
    .detail-section {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }
    .detail-section:hover {
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .detail-section .card-header {
        padding: 12px 20px;
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    .detail-section .card-body {
        padding: 18px 22px;
    }
    .section-icon {
        margin-left: 10px;
        font-size: 1.1rem;
    }
    .header-title {
        font-size: 1.4rem;
        font-weight: 700;
    }
    .header-title .gold {
        color: #c9a84c;
    }
    .divider-gold {
        height: 3px;
        background: linear-gradient(90deg, #c9a84c, #f4e2a3, #c9a84c);
        border-radius: 2px;
        margin: 4px 0 8px 0;
    }
    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }
    .detail-table tr {
        border-bottom: 1px solid #f0ece4;
    }
    .detail-table tr:last-child {
        border-bottom: none;
    }
    .detail-table td {
        padding: 6px 8px;
        font-size: 0.9rem;
    }
    .detail-table .label-cell {
        font-weight: 700;
        color: #1a3c6e;
        width: 40%;
        background: #faf8f5;
        padding: 6px 12px;
        border-radius: 4px;
    }
    .detail-table .value-cell {
        font-weight: 500;
        padding: 6px 12px;
    }
    .detail-table .value-cell strong {
        color: #1a3c6e;
    }
    .status-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        border-right: 4px solid #c9a84c;
        flex-wrap: wrap;
        gap: 10px;
    }
    .status-box .status-label {
        font-weight: 700;
        font-size: 1rem;
    }
    .status-box .status-badge {
        font-size: 1.1rem;
        padding: 6px 24px;
        border-radius: 20px;
        font-weight: 700;
    }
    .btn-gold {
        background: linear-gradient(135deg, #c9a84c, #b8942a);
        color: #1a2a3a;
        border: none;
        font-weight: 600;
    }
    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(201, 168, 76, 0.4);
        color: #1a2a3a;
    }
    .btn-hired {
        background: linear-gradient(135deg, #059669, #047857);
        color: #fff;
        border: none;
        font-weight: 600;
    }
    .btn-hired:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4);
        color: #fff;
    }
    
    .status-badge-new { background: #e2e8f0; color: #2d3748; }
    .status-badge-waiting { background: #fef3c7; color: #92400e; }
    .status-badge-received { background: #dbeafe; color: #1e40af; }
    .status-badge-hired { background: #d1fae5; color: #065f46; }
    
    .attachment-box {
        background: #f8f6f2;
        border: 1px solid #e8e6e0;
        border-radius: 10px;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    .attachment-box .attachment-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .attachment-box .attachment-info i {
        font-size: 2rem;
        color: #c9a84c;
    }
    .attachment-box .attachment-info .file-details {
        display: flex;
        flex-direction: column;
    }
    .attachment-box .attachment-info .file-details .file-name {
        font-weight: 600;
        color: #1a2a3a;
    }
    .attachment-box .attachment-info .file-details .file-meta {
        font-size: 0.8rem;
        color: #6b7280;
    }
    .attachment-box .attachment-actions {
        display: flex;
        gap: 8px;
    }
    .attachment-box .attachment-actions .btn {
        padding: 6px 14px;
        font-size: 0.85rem;
        border-radius: 8px;
    }
    .no-attachment {
        padding: 15px 20px;
        background: #f9fafb;
        border-radius: 10px;
        border: 1px dashed #d1d5db;
        text-align: center;
        color: #6b7280;
    }
    .no-attachment i {
        font-size: 2rem;
        display: block;
        margin-bottom: 8px;
        color: #9ca3af;
    }
    
    /* ===== مستندات ===== */
    .document-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        background: #f9fafb;
        border-radius: 8px;
        margin-bottom: 8px;
        border-right: 3px solid #c9a84c;
        transition: all 0.3s ease;
    }
    .document-item:hover {
        background: #f3f4f6;
        transform: translateX(-4px);
    }
    .document-item:last-child {
        margin-bottom: 0;
    }
    .document-item .doc-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .document-item .doc-info i {
        color: #c9a84c;
        font-size: 1.4rem;
    }
    .document-item .doc-info .doc-name {
        font-weight: 600;
        color: #1a2a3a;
    }
    .document-item .doc-info .doc-meta {
        font-size: 0.75rem;
        color: #6b7280;
    }
    .document-item .doc-actions .btn {
        padding: 4px 10px;
        font-size: 0.75rem;
        border-radius: 6px;
    }
    
    /* ===== توقيع مدير المشروع ===== */
    .manager-signature-badge {
        background: #d1fae5;
        color: #065f46;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .manager-signature-badge i {
        font-size: 0.8rem;
    }
    .manager-signature-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }
    .manager-signature-badge.missing {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .signature-status-box {
        background: #f8f6f2;
        border: 1px solid #e8e6e0;
        border-radius: 10px;
        padding: 12px 16px;
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    .signature-status-box .signature-label {
        font-weight: 600;
        color: #1a2a3a;
        font-size: 0.9rem;
    }
    .signature-status-box .signature-status {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* ===== مودال ===== */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(4px);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        animation: fadeIn 0.3s ease;
    }
    .modal-overlay.show {
        display: flex;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    
    .modal-box {
        background: #ffffff;
        border-radius: 20px;
        max-width: 580px;
        width: 94%;
        padding: 0;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        position: relative;
        overflow: hidden;
        animation: slideUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        max-height: 90vh;
        overflow-y: auto;
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .modal-box .modal-header-custom {
        background: linear-gradient(135deg, #1a3c6e, #2a5a8a);
        padding: 20px 28px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 3px solid #c9a84c;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .modal-box .modal-header-custom h5 {
        margin: 0;
        font-weight: 700;
        font-size: 1.2rem;
    }
    .modal-box .modal-header-custom .close-btn {
        background: rgba(255,255,255,0.15);
        border: none;
        color: #fff;
        font-size: 1.5rem;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .modal-box .modal-header-custom .close-btn:hover {
        background: rgba(255,255,255,0.3);
        transform: rotate(90deg);
    }
    
    .modal-box .modal-body-custom {
        padding: 28px 28px 20px;
    }
    
    .modal-box .modal-footer-custom {
        padding: 16px 28px 28px;
        border-top: 1px solid #e8e6e0;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        background: #faf8f5;
    }
    
    .modal-box .modal-footer-custom .btn-cancel-modal {
        padding: 10px 28px;
        border-radius: 10px;
        border: 1.5px solid #d1d5db;
        background: #fff;
        color: #4b5563;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .modal-box .modal-footer-custom .btn-cancel-modal:hover {
        background: #f3f4f6;
    }
    
    .modal-box .modal-footer-custom .btn-confirm-modal {
        padding: 10px 32px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, #059669, #047857);
        color: #fff;
        font-weight: 700;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .modal-box .modal-footer-custom .btn-confirm-modal:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(5, 150, 105, 0.4);
    }
    
    .modal-box .alert-success-custom {
        background: #ecfdf5;
        border: 1px solid #86efac;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .modal-box .alert-success-custom i {
        color: #059669;
        font-size: 1.2rem;
        margin-top: 2px;
    }
    .modal-box .alert-success-custom .alert-text {
        font-size: 0.9rem;
        color: #065f46;
    }
    .modal-box .alert-success-custom .alert-text strong {
        color: #047857;
    }
    .modal-box .alert-success-custom .alert-text small {
        display: block;
        color: #6b7280;
        font-size: 0.8rem;
        margin-top: 2px;
    }
    
    .modal-box .form-group-custom {
        margin-bottom: 18px;
    }
    .modal-box .form-group-custom label {
        font-weight: 600;
        font-size: 0.9rem;
        color: #1a2a3a;
        display: block;
        margin-bottom: 4px;
    }
    .modal-box .form-group-custom label .required-star {
        color: #dc2626;
        margin-right: 2px;
    }
    .modal-box .form-group-custom .form-control-modal {
        width: 100%;
        border: 1.5px solid #d1d5db;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #fafafa;
    }
    .modal-box .form-group-custom .form-control-modal:focus {
        border-color: #c9a84c;
        box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.15);
        outline: none;
        background: #fff;
    }
    .modal-box .form-group-custom .form-hint-modal {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 3px;
    }
    
    /* مستندات مرفوعة في المودال */
    .documents-preview {
        background: #f8f6f2;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 18px;
        border: 1px solid #e8e6e0;
        max-height: 150px;
        overflow-y: auto;
    }
    .documents-preview .doc-preview-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 0;
    }
    .documents-preview .doc-preview-item i {
        color: #059669;
    }
    .documents-preview .doc-preview-item .doc-preview-name {
        font-size: 0.85rem;
        color: #1a2a3a;
    }
    .documents-preview .badge-count {
        background: #c9a84c;
        color: #1a2a3a;
        padding: 2px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
    }

    /* ===== رفع الملفات ===== */
    .drop-zone {
        border: 2px dashed #c9a84c;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        background: #faf8f5;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .drop-zone:hover {
        border-color: #b8942a;
        background: #f5f0e8;
    }
    .drop-zone i {
        font-size: 3rem;
        color: #c9a84c;
        display: block;
        margin-bottom: 10px;
    }
    .drop-zone .drop-text {
        font-size: 1rem;
        color: #1a2a3a;
        font-weight: 600;
    }
    .drop-zone .drop-hint {
        font-size: 0.8rem;
        color: #6b7280;
    }
    
    .file-list {
        margin-top: 10px;
        display: none;
    }
    .file-list.show {
        display: block;
    }
    .file-list .file-item {
        background: #f0fdf4;
        border: 1px solid #86efac;
        border-radius: 8px;
        padding: 8px 14px;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.85rem;
    }
    .file-list .file-item i {
        color: #059669;
    }
    .file-list .file-item .file-size {
        color: #6b7280;
        font-size: 0.75rem;
    }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #1a2a3a, #2a3a4a); border-bottom: 3px solid #c9a84c;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-white header-title">
                            <i class="fas fa-user me-2" style="color: #c9a84c;"></i>
                            <span class="gold">✦</span> تفاصيل طلب التوظيف
                        </h5>
                        <div>
                            @can('طلبات التوظيف|طباعة')
                            <a href="{{ route('job-applications.print', $jobApplication) }}" target="_blank" class="btn btn-gold btn-sm">
                                <i class="fas fa-print me-1"></i> طباعة
                            </a>
                            @endcan
                            @can('طلبات التوظيف|تعديل')
                            @if($jobApplication->status != 'تم التعيين')
                            <a href="{{ route('job-applications.edit', $jobApplication) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-1"></i> تعديل
                            </a>
                            @endif
                            @endcan
                            <a href="{{ route('job-applications.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-right me-1"></i> رجوع
                            </a>
                        </div>
                    </div>
                    <div class="divider-gold"></div>
                </div>

                <div class="card-body" style="background: #f8f6f2; padding: 30px;">

                    <!-- ===== حالة الطلب ===== -->
                    @php
                        $statusClass = match($jobApplication->status) {
                            'جديد' => 'status-badge-new',
                            'في انتظار المستندات' => 'status-badge-waiting',
                            'تم استلام المستندات' => 'status-badge-received',
                            'تم التعيين' => 'status-badge-hired',
                            default => 'status-badge-new'
                        };
                    @endphp
                    
                    <div class="status-box" style="background: #ffffff; border: 1px solid #e8e6e0;">
                        <div>
                            <span class="status-label">
                                <i class="fas fa-tag me-2" style="color: #c9a84c;"></i>
                                حالة الطلب:
                            </span>
                            <span class="status-badge {{ $statusClass }}">{{ $jobApplication->status }}</span>
                        </div>
                        <div>
                            <span class="text-muted" style="font-size: 0.85rem;">
                                <i class="fas fa-clock me-1"></i>
                                آخر تحديث: {{ $jobApplication->updated_at->format('d/m/Y h:i A') }}
                            </span>
                        </div>
                    </div>

                    <!-- ===== أزرار الإجراءات حسب الحالة ===== -->
                    <div class="row g-2 mb-4">
                        
                        {{-- ✅ الحالة: جديد --}}
                        @if($jobApplication->status == 'جديد')
                            @can('طلبات التوظيف|طباعة')
                            <div class="col-md-4">
                                <a href="{{ route('job-applications.print-empty-form') }}" target="_blank" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-print me-2"></i> طباعة نموذج فارغ
                                </a>
                            </div>
                            @endcan
                            <div class="col-md-4">
                                <button type="button" class="btn btn-warning w-100" onclick="openUploadModal()">
                                    <i class="fas fa-upload me-2"></i> رفع مستندات
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-secondary w-100" disabled title="يجب رفع المستندات أولاً">
                                    <i class="fas fa-clock me-2"></i> في انتظار المستندات
                                    <span class="badge bg-danger ms-2">رفع مستندات أولاً</span>
                                </button>
                            </div>
                        @endif

                        {{-- ✅ الحالة: في انتظار المستندات --}}
                        @if($jobApplication->status == 'في انتظار المستندات')
                            @php
                                $hasDocuments = \App\Models\JobApplicationDocument::where('job_application_id', $jobApplication->id)->exists();
                                $hasManagerSignature = \App\Models\JobApplicationDocument::where('job_application_id', $jobApplication->id)
                                    ->where('is_signed_by_manager', true)
                                    ->exists();
                            @endphp
                            
                            <div class="col-md-4">
                                <button type="button" class="btn btn-warning w-100" onclick="openUploadModal()">
                                    <i class="fas fa-upload me-2"></i> رفع مستندات إضافية
                                </button>
                            </div>
                            
                            @if($hasDocuments && $hasManagerSignature)
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-success w-100" onclick="openReceivedModal()">
                                        <i class="fas fa-check-circle me-2"></i> تم استلام المستندات
                                    </button>
                                </div>
                            @elseif($hasDocuments && !$hasManagerSignature)
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-secondary w-100" disabled title="يجب تأكيد توقيع مدير المشروع">
                                        <i class="fas fa-clock me-2"></i> تم استلام المستندات
                                        <span class="badge bg-warning ms-2">بانتظار التوقيع</span>
                                    </button>
                                </div>
                            @else
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-secondary w-100" disabled title="يجب رفع المستندات أولاً">
                                        <i class="fas fa-clock me-2"></i> تم استلام المستندات
                                        <span class="badge bg-danger ms-2">رفع مستندات أولاً</span>
                                    </button>
                                </div>
                            @endif
                            
                            <div class="col-md-4">
                                <button type="button" class="btn btn-secondary w-100" disabled>
                                    <i class="fas fa-user-plus me-2"></i> تحويل إلى موظف
                                    <span class="badge bg-secondary ms-2">انتظار الاستلام</span>
                                </button>
                            </div>
                        @endif

                        {{-- ✅ الحالة: تم استلام المستندات --}}
                        @if($jobApplication->status == 'تم استلام المستندات')
                            <div class="col-md-4">
                                <button type="button" class="btn btn-success w-100" disabled>
                                    <i class="fas fa-check-circle me-2"></i> تم استلام المستندات ✓
                                </button>
                            </div>
                            @can('تعيين موظف')
                                <div class="col-md-8">
                                    <button type="button" class="btn btn-hired w-100" onclick="openConvertModal()">
                                        <i class="fas fa-user-plus me-2"></i> تحويل إلى موظف
                                    </button>
                                </div>
                            @else
                                <div class="col-md-8">
                                    <button type="button" class="btn btn-secondary w-100" disabled title="هذه الصلاحية متاحة فقط لمدير الشؤون الإدارية">
                                        <i class="fas fa-lock me-2"></i> تحويل إلى موظف
                                        <span class="badge bg-danger ms-2">صلاحية محدودة</span>
                                    </button>
                                </div>
                            @endcan
                        @endif

                        {{-- ✅ الحالة: تم التعيين --}}
                        @if($jobApplication->status == 'تم التعيين')
                            <div class="col-md-6">
                                <button type="button" class="btn btn-success w-100" disabled>
                                    <i class="fas fa-check-circle me-2"></i> ✅ تم التعيين
                                    @if($jobApplication->employee_id)
                                        <span class="badge bg-light text-dark ms-2">#{{ $jobApplication->employee_id }}</span>
                                    @endif
                                </button>
                            </div>
                            @if($jobApplication->employee_id)
                                <div class="col-md-6">
                                    <a href="{{ route('employees.show', $jobApplication->employee_id) }}" class="btn btn-primary w-100">
                                        <i class="fas fa-user me-2"></i> عرض بيانات الموظف
                                    </a>
                                </div>
                            @endif
                        @endif

                    </div>

                    <div class="row">
                        <!-- ===== العمود الأيمن ===== -->
                        <div class="col-md-6">
                            
                            <!-- البيانات الشخصية -->
                            <div class="detail-section card">
                                <div class="card-header" style="background: linear-gradient(135deg, #2c3e6b, #1a2a4a); color: #fff;">
                                    <i class="fas fa-user section-icon"></i> البيانات الشخصية
                                </div>
                                <div class="card-body">
                                    <table class="detail-table">
                                        <tr><td class="label-cell">الاسم رباعي</td><td class="value-cell"><strong>{{ $jobApplication->full_name }}</strong></td></tr>
                                        <tr><td class="label-cell">تاريخ الميلاد</td><td class="value-cell">{{ $jobApplication->getPersonalField('birth_date') ? \Carbon\Carbon::parse($jobApplication->getPersonalField('birth_date'))->format('d/m/Y') : '-' }}</td></tr>
                                        <tr><td class="label-cell">مكان الميلاد</td><td class="value-cell">{{ $jobApplication->getPersonalField('birth_place') ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">الحالة الاجتماعية</td><td class="value-cell">{{ $jobApplication->getPersonalField('marital_status') ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">فصيلة الدم</td><td class="value-cell">{{ $jobApplication->getPersonalField('blood_type') ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">الجنسية</td><td class="value-cell">{{ $jobApplication->resolvedNationality() ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">إعاشة</td><td class="value-cell">{{ $jobApplication->hasMealAllowance() ? 'له إعاشة' : 'ليس له إعاشة' }}</td></tr>
                                        <tr><td class="label-cell">العنوان</td><td class="value-cell">{{ $jobApplication->getPersonalField('address') ?? '-' }}</td></tr>
                                    </table>
                                </div>
                            </div>

                            <!-- بيانات التواصل -->
                            <div class="detail-section card">
                                <div class="card-header" style="background: linear-gradient(135deg, #4a5568, #2d3748); color: #fff;">
                                    <i class="fas fa-phone-alt section-icon"></i> بيانات التواصل
                                </div>
                                <div class="card-body">
                                    <table class="detail-table">
                                        <tr><td class="label-cell">رقم البطاقة</td><td class="value-cell"><strong>{{ $jobApplication->national_id }}</strong></td></tr>
                                        <tr><td class="label-cell">رقم الهاتف</td><td class="value-cell"><strong>{{ $jobApplication->phone }}</strong></td></tr>
                                        <tr><td class="label-cell">البريد الإلكتروني</td><td class="value-cell">{{ $jobApplication->email ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">تاريخ التقديم</td><td class="value-cell">{{ $jobApplication->application_date ? \Carbon\Carbon::parse($jobApplication->application_date)->format('d/m/Y') : '-' }}</td></tr>
                                    </table>
                                </div>
                            </div>

                            <!-- ===== الملف المرفق ===== -->
                            <div class="detail-section card">
                                <div class="card-header" style="background: linear-gradient(135deg, #6b2c3e, #4a1a2a); color: #fff;">
                                    <i class="fas fa-paperclip section-icon"></i> المرفقات
                                </div>
                                <div class="card-body">
                                    @if($jobApplication->hasAttachment())
                                        <div class="attachment-box">
                                            <div class="attachment-info">
                                                <i class="fas fa-file-alt"></i>
                                                <div class="file-details">
                                                    <span class="file-name">{{ $jobApplication->attachment_name }}</span>
                                                    <span class="file-meta">
                                                        <i class="fas fa-weight-hanging me-1"></i> {{ $jobApplication->attachment_size }}
                                                        <span class="mx-2">|</span>
                                                        <i class="fas fa-clock me-1"></i> {{ $jobApplication->attachment_uploaded_at }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="attachment-actions">
                                                <a href="{{ route('job-applications.download-attachment', $jobApplication) }}" class="btn btn-success" title="تحميل الملف">
                                                    <i class="fas fa-download me-1"></i> تحميل
                                                </a>
                                                @php
                                                    $filePath = $jobApplication->attachments['file_path'] ?? null;
                                                    $fileUrl = $filePath ? asset('public/storage/' . $filePath) : null;
                                                @endphp
                                                @if($fileUrl)
                                                    <a href="{{ $fileUrl }}" target="_blank" class="btn btn-primary" title="عرض الملف">
                                                        <i class="fas fa-eye me-1"></i> عرض
                                                    </a>
                                                @endif
                                                @can('طلبات التوظيف|حذف')
                                                <a href="{{ route('job-applications.delete-attachment', $jobApplication) }}" class="btn btn-danger" title="حذف الملف" onclick="return confirm('هل أنت متأكد من حذف الملف المرفق؟')">
                                                    <i class="fas fa-trash me-1"></i> حذف
                                                </a>
                                                @endcan
                                            </div>
                                        </div>
                                    @else
                                        <div class="no-attachment">
                                            <i class="fas fa-paperclip"></i>
                                            <span>لا يوجد ملف مرفق</span>
                                            <div class="mt-2">
                                                @can('طلبات التوظيف|تعديل')
                                                <a href="{{ route('job-applications.edit', $jobApplication) }}" class="btn btn-sm btn-gold">
                                                    <i class="fas fa-upload me-1"></i> إضافة ملف
                                                </a>
                                                @endcan
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- ===== المستندات المرفوعة ===== -->
                            <div class="detail-section card">
                                <div class="card-header" style="background: linear-gradient(135deg, #1e3a5f, #2a5a8a); color: #fff;">
                                    <i class="fas fa-file-alt section-icon"></i> المستندات المرفوعة
                                    <span class="badge bg-light text-dark ms-2">{{ $jobApplication->documents->count() }}</span>
                                </div>
                                <div class="card-body">
                                    @if($jobApplication->documents->count() > 0)
                                        @foreach($jobApplication->documents as $doc)
                                        <div class="document-item">
                                            <div class="doc-info">
                                                <i class="fas fa-file-pdf"></i>
                                                <div>
                                                    <div class="doc-name">{{ $doc->file_name }}</div>
                                                    <div class="doc-meta">
                                                        {{ $doc->document_type_label }}
                                                        @if($doc->is_signed_by_manager) 
                                                            <span class="badge bg-success ms-1">✅ موقع من المدير</span>
                                                        @else
                                                            <span class="badge bg-warning ms-1">⏳ ينتظر التوقيع</span>
                                                        @endif
                                                        @if($doc->description) 
                                                            <span class="text-muted">| {{ $doc->description }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="doc-actions">
                                                <a href="{{ asset('public/storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @can('طلبات التوظيف|حذف')
                                                <a href="{{ route('job-applications.delete-document', $doc) }}" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('هل أنت متأكد من حذف هذا المستند؟')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                                @endcan
                                            </div>
                                        </div>
                                        @endforeach

                                        <!-- ===== حالة توقيع مدير المشروع ===== -->
                                        @php
                                            $hasManagerSignature = $jobApplication->documents->where('is_signed_by_manager', true)->count() > 0;
                                            $totalDocs = $jobApplication->documents->count();
                                        @endphp
                                        <div class="signature-status-box">
                                            <span class="signature-label">
                                                <i class="fas fa-signature me-1" style="color: #c9a84c;"></i>
                                                توقيع مدير المشروع:
                                            </span>
                                            <div class="signature-status">
                                                @if($hasManagerSignature)
                                                    <span class="manager-signature-badge">
                                                        <i class="fas fa-check-circle"></i> تم التوقيع
                                                    </span>
                                                    <span class="text-success" style="font-size: 0.8rem;">
                                                        ({{ $jobApplication->documents->where('is_signed_by_manager', true)->count() }} مستند)
                                                    </span>
                                                @else
                                                    <span class="manager-signature-badge pending">
                                                        <i class="fas fa-clock"></i> بانتظار التوقيع
                                                    </span>
                                                    <span class="text-warning" style="font-size: 0.8rem;">
                                                        ({{ $totalDocs }} مستند)
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                    @else
                                        <div class="no-attachment">
                                            <i class="fas fa-file-alt"></i>
                                            <span>لا توجد مستندات مرفوعة</span>
                                            @if(in_array($jobApplication->status, ['جديد', 'في انتظار المستندات']))
                                                <div class="mt-2">
                                                    <button type="button" class="btn btn-sm btn-gold" onclick="openUploadModal()">
                                                        <i class="fas fa-upload me-1"></i> رفع مستندات
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- ===== العمود الأيسر ===== -->
                        <div class="col-md-6">
                            
                            <!-- المؤهلات العلمية -->
                            <div class="detail-section card">
                                <div class="card-header" style="background: linear-gradient(135deg, #0d6e6e, #0a4a4a); color: #fff;">
                                    <i class="fas fa-graduation-cap section-icon"></i> المؤهلات العلمية
                                </div>
                                <div class="card-body">
                                    <table class="detail-table">
                                        <tr><td class="label-cell">المؤهل العلمي</td><td class="value-cell">{{ $jobApplication->getQualificationField('qualification') ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">التخصص</td><td class="value-cell">{{ $jobApplication->getQualificationField('specialization') ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">جهة الحصول</td><td class="value-cell">{{ $jobApplication->getQualificationField('obtained_from') ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">تاريخ الحصول</td><td class="value-cell">{{ $jobApplication->getQualificationField('obtained_date') ? \Carbon\Carbon::parse($jobApplication->getQualificationField('obtained_date'))->format('d/m/Y') : '-' }}</td></tr>
                                    </table>
                                </div>
                            </div>

                            <!-- الخبرات -->
                            <div class="detail-section card">
                                <div class="card-header" style="background: linear-gradient(135deg, #b8860b, #8b6914); color: #fff;">
                                    <i class="fas fa-briefcase section-icon"></i> الخبرات
                                </div>
                                <div class="card-body">
                                    <table class="detail-table">
                                        <tr><td class="label-cell">سنوات الخبرة</td><td class="value-cell">{{ $jobApplication->getExperienceField('years_of_experience') ?? 0 }} سنة</td></tr>
                                        <tr><td class="label-cell">مجال الخبرة</td><td class="value-cell">{{ $jobApplication->getExperienceField('experience_field') ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">جهة العمل السابقة</td><td class="value-cell">{{ $jobApplication->getExperienceField('previous_workplace') ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">سبب ترك العمل</td><td class="value-cell">{{ $jobApplication->getExperienceField('reasons_for_leaving') ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">الخبرات السابقة</td><td class="value-cell">{{ $jobApplication->getExperienceField('previous_experiences') ?? '-' }}</td></tr>
                                    </table>
                                </div>
                            </div>

                            <!-- بيانات التوظيف -->
                            <div class="detail-section card">
                                <div class="card-header" style="background: linear-gradient(135deg, #1a2a3a, #0d1a2a); color: #fff;">
                                    <i class="fas fa-briefcase section-icon" style="color: #c9a84c;"></i> بيانات التوظيف
                                </div>
                                <div class="card-body">
                                    <table class="detail-table">
                                        <tr><td class="label-cell">القسم</td><td class="value-cell">{{ $jobApplication->department->name ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">المشروع</td><td class="value-cell">{{ $jobApplication->project->name ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">الوظيفة</td><td class="value-cell">{{ $jobApplication->getEmploymentField('job_title') ?? '-' }}</td></tr>
                                        <tr><td class="label-cell">الوردية</td><td class="value-cell">{{ $jobApplication->shift->name ?? 'غير محدد' }}</td></tr>
                                        <tr><td class="label-cell">الراتب</td>
                                            <td class="value-cell">
                                                @php
                                                    $salary = $jobApplication->getEmploymentField('salary');
                                                    $currency = $jobApplication->getEmploymentField('currency') ?? 'LYD';
                                                @endphp
                                                @if($salary)
                                                    <strong>{{ number_format($salary) }} {{ $currency }}</strong>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                        <tr><td class="label-cell">تاريخ التعيين</td><td class="value-cell">{{ $jobApplication->hire_date ? \Carbon\Carbon::parse($jobApplication->hire_date)->format('d/m/Y') : 'غير محدد' }}</td></tr>
                                    </table>
                                </div>
                            </div>

                            <!-- ملاحظات -->
                            @if($jobApplication->notes)
                            <div class="detail-section card">
                                <div class="card-header" style="background: linear-gradient(135deg, #4a5568, #2d3748); color: #fff;">
                                    <i class="fas fa-comment section-icon"></i> ملاحظات
                                </div>
                                <div class="card-body">
                                    <div style="padding: 8px 12px; background: #f9fafb; border-radius: 6px; border-right: 3px solid #c9a84c;">
                                        {{ $jobApplication->notes }}
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- ===== أزرار الإجراءات السفلية ===== -->
                    <div class="text-center mt-4 pt-3" style="border-top: 2px dashed #e2e8f0;">
                        @if($jobApplication->status == 'تم التعيين' && $jobApplication->employee_id)
                            <a href="{{ route('employees.show', $jobApplication->employee_id) }}" class="btn btn-success btn-lg px-4">
                                <i class="fas fa-user me-2"></i> عرض بيانات الموظف
                            </a>
                        @endif
                        @can('طلبات التوظيف|طباعة')
                        <a href="{{ route('job-applications.print', $jobApplication) }}" target="_blank" class="btn btn-gold btn-lg px-4">
                            <i class="fas fa-print me-2"></i> طباعة الطلب
                        </a>
                        @endcan
                        @can('طلبات التوظيف|تعديل')
                        @if($jobApplication->status != 'تم التعيين')
                            <a href="{{ route('job-applications.edit', $jobApplication) }}" class="btn btn-warning btn-lg px-4">
                                <i class="fas fa-edit me-2"></i> تعديل
                            </a>
                        @endif
                        @endcan
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ===== مودال رفع المستندات (متعدد) ===== -->
<!-- ============================================================ -->
<div class="modal-overlay" id="uploadModal">
    <div class="modal-box">
        <div class="modal-header-custom">
            <h5><i class="fas fa-upload me-2" style="color: #c9a84c;"></i> رفع المستندات</h5>
            <button class="close-btn" onclick="closeUploadModal()">✕</button>
        </div>
        <div class="modal-body-custom">
            <div class="alert alert-info" style="border-radius: 10px; background: #e8f4fd; border: 1px solid #b8d4e8; padding: 12px 16px; margin-bottom: 18px;">
                <i class="fas fa-info-circle" style="color: #2563eb;"></i>
                <span style="font-size: 0.9rem; color: #1e3a5f;">
                    يمكنك رفع <strong>جميع المستندات دفعة واحدة</strong>. 
                    <br>سيتم تحديد نوع كل ملف تلقائياً من اسم الملف.
                    <br><small class="text-muted">(PDF, DOC, DOCX, JPG, PNG - الحد الأقصى 5 ميجابايت لكل ملف)</small>
                </span>
            </div>
            
            <form action="{{ route('job-applications.upload-documents', $jobApplication) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group-custom">
                    <label>اختر المستندات <span class="required-star">*</span></label>
                    <div class="drop-zone" onclick="document.getElementById('documents_input').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <div class="drop-text">انقر لاختيار الملفات</div>
                        <div class="drop-hint">يمكنك اختيار عدة ملفات مرة واحدة</div>
                        <input type="file" id="documents_input" name="documents[]" multiple 
                               style="display: none;"
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                    </div>
                    
                    <div class="file-list" id="fileList">
                        <div style="background: #f0fdf4; border: 1px solid #86efac; border-radius: 8px; padding: 10px 14px;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                                <i class="fas fa-check-circle" style="color: #059669;"></i>
                                <span id="fileCount" style="font-weight: 600; color: #065f46;"></span>
                            </div>
                            <ul id="fileNamesList" style="margin: 0; padding-right: 20px; font-size: 0.85rem; color: #1a2a3a; max-height: 100px; overflow-y: auto;"></ul>
                        </div>
                    </div>
                    <div class="form-hint-modal mt-1">يتم تحديد نوع كل ملف تلقائياً من اسم الملف</div>
                </div>
                
                <div class="form-group-custom" style="display: flex; align-items: flex-start; gap: 10px; padding: 12px 16px; background: #fef9f0; border: 1px solid #fcd34d; border-radius: 10px;">
                    <input type="checkbox" name="confirm_manager_sign" id="confirm_manager_sign" value="1" style="width: 18px; height: 18px; margin-top: 2px;" required>
                    <div>
                        <label for="confirm_manager_sign" style="margin: 0; font-weight: 600; color: #1a2a3a;">
                            أقر بأن المستندات تم توقيعها من مدير المشروع <span class="required-star">*</span>
                        </label>
                        <div class="form-hint-modal">
                            <i class="fas fa-exclamation-circle" style="color: #d97706;"></i>
                            يجب تأكيد توقيع مدير المشروع لاستكمال الطلب
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer-custom" style="padding: 16px 0 0 0; border-top: none;">
                    <button type="button" class="btn-cancel-modal" onclick="closeUploadModal()">إلغاء</button>
                    <button type="submit" class="btn-confirm-modal">
                        <i class="fas fa-upload me-2"></i> رفع المستندات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ===== مودال تأكيد استلام المستندات ===== -->
<!-- ============================================================ -->
<div class="modal-overlay" id="receivedModal">
    <div class="modal-box">
        <div class="modal-header-custom" style="background: linear-gradient(135deg, #059669, #047857);">
            <h5><i class="fas fa-check-circle me-2" style="color: #c9a84c;"></i> تأكيد استلام المستندات</h5>
            <button class="close-btn" onclick="closeReceivedModal()">✕</button>
        </div>
        <div class="modal-body-custom">
            <div class="alert-success-custom">
                <i class="fas fa-check-circle"></i>
                <div class="alert-text">
                    <strong>تم رفع المستندات وتوقيع مدير المشروع!</strong>
                    <small>يرجى تحديد الوردية وتاريخ التعيين لتأكيد استلام المستندات.</small>
                </div>
            </div>
            
            <!-- عرض المستندات المرفوعة -->
            <div class="documents-preview">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-weight: 600; color: #1a2a3a; font-size: 0.85rem;">
                        <i class="fas fa-file-alt me-1" style="color: #c9a84c;"></i> المستندات المرفوعة
                    </span>
                    <span class="badge-count">{{ $jobApplication->documents->count() }}</span>
                </div>
                @foreach($jobApplication->documents as $doc)
                <div class="doc-preview-item">
                    <i class="fas fa-check-circle" style="color: #059669;"></i>
                    <span class="doc-preview-name">{{ $doc->file_name }}</span>
                    @if($doc->is_signed_by_manager)
                        <span class="badge bg-success" style="font-size: 0.6rem;">✅ موقع</span>
                    @endif
                </div>
                @endforeach
            </div>
            
            <form action="{{ route('job-applications.change-status', $jobApplication) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="تم استلام المستندات">
                
                <!-- ===== الوردية وتاريخ التعيين في سطر واحد ===== -->
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="form-group-custom">
                            <label><i class="fas fa-clock me-1" style="color: #c9a84c;"></i> الوردية <span class="required-star">*</span></label>
                            <select name="shift_id" class="form-control-modal" required>
                                <option value="">-- اختر --</option>
                                @foreach($shifts as $shift)
                                    <option value="{{ $shift->id }}">{{ $shift->name }}</option>
                                @endforeach
                            </select>
                            <div class="form-hint-modal">اختر الوردية</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-custom">
                            <label><i class="fas fa-calendar-plus me-1" style="color: #c9a84c;"></i> تاريخ التعيين <span class="required-star">*</span></label>
                            <input type="date" name="hire_date" class="form-control-modal" required>
                            <div class="form-hint-modal">اختر تاريخ التعيين</div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer-custom" style="padding: 16px 0 0 0; border-top: none;">
                    <button type="button" class="btn-cancel-modal" onclick="closeReceivedModal()">إلغاء</button>
                    <button type="submit" class="btn-confirm-modal">
                        <i class="fas fa-check me-2"></i> تأكيد استلام المستندات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ===== مودال تحويل إلى موظف ===== -->
<!-- ============================================================ -->
<div class="modal-overlay" id="convertModal">
    <div class="modal-box">
        <div class="modal-header-custom" style="background: linear-gradient(135deg, #1a2a3a, #2a3a4a);">
            <h5><i class="fas fa-user-plus me-2" style="color: #c9a84c;"></i> تحويل إلى موظف</h5>
            <button class="close-btn" onclick="closeConvertModal()">✕</button>
        </div>
        <div class="modal-body-custom">
            <div class="alert alert-warning" style="border-radius: 10px; background: #fffbeb; border: 1px solid #fcd34d; padding: 12px 16px; margin-bottom: 18px;">
                <i class="fas fa-exclamation-triangle" style="color: #d97706;"></i>
                <span style="font-size: 0.9rem; color: #78350f;">
                    <strong>تنبيه:</strong> سيتم تحويل هذا الطلب إلى موظف رسمي في النظام.
                </span>
            </div>
            
            <div class="alert alert-info" style="border-radius: 10px; background: #e8f4fd; border: 1px solid #b8d4e8; padding: 12px 16px; margin-bottom: 18px;">
                <i class="fas fa-info-circle" style="color: #2563eb;"></i>
                <div style="font-size: 0.85rem; color: #1e3a5f;">
                    <strong>سيتم إنشاء الموظف بالبيانات التالية:</strong>
                    <ul style="margin: 8px 0 0 20px; padding-right: 0;">
                        <li>الاسم: <strong>{{ $jobApplication->full_name }}</strong></li>
                        <li>القسم: <strong>{{ $jobApplication->department->name ?? 'غير محدد' }}</strong></li>
                        <li>المشروع: <strong>{{ $jobApplication->project->name ?? 'غير محدد' }}</strong></li>
                        <li>الراتب: <strong>{{ number_format($jobApplication->getEmploymentField('salary', 0)) }} {{ $jobApplication->getEmploymentField('currency', 'LYD') }}</strong></li>
                        <li>الوردية: <strong>{{ $jobApplication->shift->name ?? 'غير محدد' }}</strong></li>
                        <li>تاريخ التعيين: <strong>{{ $jobApplication->hire_date ? \Carbon\Carbon::parse($jobApplication->hire_date)->format('d/m/Y') : 'غير محدد' }}</strong></li>
                        <li>الجنسية: <strong>{{ $jobApplication->resolvedNationality() ?? 'غير محددة' }}</strong></li>
                        <li>إعاشة: <strong>{{ $jobApplication->hasMealAllowance() ? 'له إعاشة' : 'ليس له إعاشة' }}</strong></li>
                    </ul>
                </div>
            </div>
            
            <form action="{{ route('job-applications.convert-to-employee', $jobApplication) }}" method="POST">
                @csrf
                <input type="hidden" name="shift_id" value="{{ $jobApplication->shift_id }}">
                
                <div class="modal-footer-custom" style="padding: 16px 0 0 0; border-top: none;">
                    <button type="button" class="btn-cancel-modal" onclick="closeConvertModal()">إلغاء</button>
                    <button type="submit" class="btn-confirm-modal" onclick="return confirm('هل أنت متأكد من تحويل هذا الطلب إلى موظف؟')">
                        <i class="fas fa-user-plus me-2"></i> تأكيد التحويل
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ===== جافا سكريبت ===== -->
<!-- ============================================================ -->
<script>
    // ===== فتح/إغلاق مودال رفع المستندات =====
    function openUploadModal() {
        document.getElementById('uploadModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeUploadModal() {
        document.getElementById('uploadModal').classList.remove('show');
        document.body.style.overflow = 'auto';
    }
    
    // ===== فتح/إغلاق مودال تأكيد استلام المستندات =====
    function openReceivedModal() {
        document.getElementById('receivedModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeReceivedModal() {
        document.getElementById('receivedModal').classList.remove('show');
        document.body.style.overflow = 'auto';
    }
    
    // ===== فتح/إغلاق مودال تحويل إلى موظف =====
    function openConvertModal() {
        document.getElementById('convertModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeConvertModal() {
        document.getElementById('convertModal').classList.remove('show');
        document.body.style.overflow = 'auto';
    }
    
    // ===== إغلاق المودال بالضغط خارج المحتوى =====
    document.querySelectorAll('.modal-overlay').forEach(function(modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('show');
                document.body.style.overflow = 'auto';
            }
        });
    });
    
    // ===== إغلاق المودال بضغط Esc =====
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.show').forEach(function(modal) {
                modal.classList.remove('show');
            });
            document.body.style.overflow = 'auto';
        }
    });
    
    // ===== عرض أسماء الملفات المختارة =====
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('documents_input');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const files = this.files;
                const fileListDiv = document.getElementById('fileList');
                const fileCountSpan = document.getElementById('fileCount');
                const fileNamesList = document.getElementById('fileNamesList');
                
                if (files.length > 0) {
                    fileListDiv.classList.add('show');
                    fileCountSpan.textContent = 'تم اختيار ' + files.length + ' ملف';
                    fileNamesList.innerHTML = '';
                    for (let i = 0; i < files.length; i++) {
                        const li = document.createElement('li');
                        li.textContent = files[i].name + ' (' + (files[i].size / 1024).toFixed(2) + ' كيلوبايت)';
                        fileNamesList.appendChild(li);
                    }
                } else {
                    fileListDiv.classList.remove('show');
                }
            });
        }
    });
    
    // ===== عرض المودال عند الحاجة (من الـ Session) =====
    @if(session('show_received_modal'))
        document.addEventListener('DOMContentLoaded', function() {
            openReceivedModal();
        });
    @endif
    
    @if(session('show_convert_modal'))
        document.addEventListener('DOMContentLoaded', function() {
            openConvertModal();
        });
    @endif
</script>

@endsection