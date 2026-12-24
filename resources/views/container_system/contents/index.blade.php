@extends('layouts.app')

@section('title', 'محتويات الحاوية')

@section('content')
<div class="container-fluid">
    {{-- ===================== رأس الصفحة ===================== --}}
    <div class="page-header-modern mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb-modern">
                        <li class="breadcrumb-item"><a href="{{ route('containers.index') }}"><i class="fas fa-boxes me-1"></i>الحاويات</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('containers.show', $container) }}"><i class="fas fa-box me-1"></i>{{ $container->name }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">المحتويات</li>
                    </ol>
                </nav>
                <div class="header-title-wrapper">
                    <div class="header-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div>
                        <h1 class="mb-0 fw-bold text-white">
                            محتويات الحاوية
                        </h1>
                        <p class="text-white-50 mb-0">
                            <i class="fas fa-archive me-1"></i>
                            إدارة محتويات الحاوية "{{ $container->name }}"
                            @if($container->currentLocation && $container->currentLocation->project)
                                <span class="badge bg-info ms-2">
                                    <i class="fas fa-project-diagram me-1"></i>
                                    {{ $container->currentLocation->project->name }}
                                </span>
                            @endif
                            <span class="badge bg-light text-dark ms-2">{{ $container->contents->count() }} عنصر</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="btn-group-modern">
                    <a href="{{ route('containers.show', $container) }}" class="btn btn-outline-light">
                        <i class="fas fa-arrow-right me-2"></i>العودة للحاوية
                    </a>
                    <a href="{{ route('containers.contents.create', $container) }}" class="btn btn-primary-gradient">
                        <i class="fas fa-plus me-2"></i>إضافة محتوى جديد
                    </a>
                    @if($container->contents->isNotEmpty())
                    <button type="button" class="btn btn-success-gradient ms-2" data-bs-toggle="modal" data-bs-target="#duplicateModal">
                        <i class="fas fa-copy me-2"></i>نسخ
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== الإحصائيات ===================== --}}
    <div class="row mb-4" id="statsSection">
        <div class="col-md-3">
            <div class="stat-card bg-primary-gradient">
                <div class="stat-icon"><i class="fas fa-box"></i></div>
                <div class="stat-info">
                    <h6 class="stat-label">إجمالي العناصر</h6>
                    <h3 class="stat-number">{{ $container->contents->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-success-gradient">
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-info">
                    <h6 class="stat-label">القيمة الإجمالية</h6>
                    <h3 class="stat-number">
                        {{ number_format($container->contents->sum(function($item) {
                            return $item->quantity * $item->current_value;
                        }), 2) }}
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-info-gradient">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <h6 class="stat-label">العناصر النشطة</h6>
                    <h3 class="stat-number">{{ $container->contents->where('status', 'active')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-warning-gradient">
                <div class="stat-icon"><i class="fas fa-tools"></i></div>
                <div class="stat-info">
                    <h6 class="stat-label">بحاجة صيانة</h6>
                    <h3 class="stat-number">{{ $container->contents->where('condition', 'بحاجة_صيانة')->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== الأدوات والإجراءات ===================== --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card-tools">
                <div class="tools-left">
                    <button class="btn btn-outline-secondary ms-2" onclick="printContents()">
                        <i class="fas fa-print me-2"></i>طباعة
                    </button>
                </div>
                <div class="tools-right">
                    <div class="search-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="searchInput" class="search-input" placeholder="بحث في المحتويات...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== جدول المحتويات ===================== --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card-table">
                <div class="card-table-header">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-list me-2 text-primary"></i>قائمة المحتويات
                    </h6>
                </div>
                <div class="card-table-body">
                    @if($container->contents->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-inbox fa-4x text-muted mb-4"></i>
                        <h5 class="text-muted">لا توجد محتويات في هذه الحاوية</h5>
                        <p class="text-muted mb-4">ابدأ بإضافة محتويات جديدة للحاوية</p>
                        <a href="{{ route('containers.contents.create', $container) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>إضافة أول محتوى
                        </a>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-modern" id="contentsTable">
                            <thead style="background-color: #000; color: #fff;">
                                <tr>
                                    <th>#</th>
                                    <th>اسم المحتوى</th>
                                    <th>الفئة</th>
                                    <th>الوصف</th>
                                    <th>الباركود</th>
                                    <th>تاريخ الإضافة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($container->contents as $index => $content)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="content-cell">
                                            {{-- ✅ عرض الصورة المصغرة أو الأيقونة --}}
                                            @if($content->first_image)
                                                <img src="{{ asset('public/storage/' . $content->first_image) }}" 
                                                     alt="{{ $content->name }}"
                                                     class="content-thumbnail">
                                            @else
                                                <div class="content-icon">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            @endif
                                            <div class="content-info">
                                                <h6 class="mb-0">{{ $content->name }}</h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-tag me-1"></i>
                                                    {{ $content->category->name ?? 'غير مصنف' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($content->category)
                                        <span class="badge badge-category">{{ $content->category->name }}</span>
                                        @else
                                        <span class="badge badge-secondary">غير مصنف</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="description-cell">
                                            @if($content->specifications)
                                            <span class="description-text">
                                                {{ Str::limit($content->specifications, 50) }}
                                            </span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="barcode-cell">
                                            <span class="barcode-code">{{ $content->barcode ?? 'N/A' }}</span>
                                            <button type="button" class="btn-barcode-sm" 
                                                    onclick="showBarcodeModal('{{ $content->id }}', '{{ $content->name }}', '{{ $content->barcode }}', '{{ $content->specifications }}', '{{ $content->category->name ?? '' }}', '{{ $container->name }}')"
                                                    title="عرض الباركود">
                                                <i class="fas fa-barcode"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="date-cell">
                                            {{ $content->created_at->format('Y-m-d') }}
                                            <small class="text-muted d-block">{{ $content->created_at->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group-actions">
                                            <button type="button" class="btn-action btn-view" 
                                                onclick="showContentModal(
                                                    '{{ $content->id }}', 
                                                    '{{ $content->name }}', 
                                                    '{{ $content->specifications }}', 
                                                    '{{ $content->quantity }}', 
                                                    '{{ $content->unit }}', 
                                                    '{{ $content->current_value }}', 
                                                    '{{ $content->purchase_price }}', 
                                                    '{{ $content->condition }}', 
                                                    '{{ $content->status }}', 
                                                    '{{ $content->category->name ?? '' }}', 
                                                    '{{ $content->barcode }}', 
                                                    '{{ $container->name }}', 
                                                    '{{ json_encode($content->images ?? []) }}',
                                                    '{{ $content->first_image ? asset("public/storage/" . $content->first_image) : "" }}'
                                                )"
                                                title="عرض المحتوى">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            
                                            <button type="button" class="btn-action btn-edit" 
                                                    onclick="showEditModal('{{ $content->id }}', '{{ $content->name }}', '{{ $content->specifications }}', '{{ $content->quantity }}', '{{ $content->unit }}', '{{ $content->current_value }}', '{{ $content->purchase_price }}', '{{ $content->condition }}', '{{ $content->status }}', '{{ $content->category_id }}', '{{ $content->serial_number }}', '{{ $content->model }}', '{{ $content->brand }}', '{{ $content->location_in_container }}', '{{ $content->notes }}')"
                                                    title="تعديل المحتوى">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <button type="button" class="btn-action btn-history" 
                                                    onclick="window.location.href='{{ route('containers.contents.history', [$container, $content]) }}'" 
                                                    title="السجل">
                                                <i class="fas fa-history"></i>
                                            </button>
                                            <button type="button" class="btn-action btn-delete" 
                                                    onclick="confirmDelete({{ (int) $content->id }}, {{ json_encode($content->name) }})" 
                                                    title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- ✅ مودال عرض المحتوى (مع إمكانية الطباعة) --}}
{{-- ============================================================ --}}
<div class="modal fade" id="viewContentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%);">
                <h5 class="modal-title text-white">
                    <i class="fas fa-eye me-2"></i>عرض المحتوى
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="viewContentBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">جاري التحميل...</span>
                    </div>
                    <p class="mt-2 text-muted">جاري تحميل البيانات...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>إغلاق
                </button>
                <button type="button" class="btn btn-primary" onclick="printContentModal()">
                    <i class="fas fa-print me-2"></i>طباعة
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- ✅ مودال تعديل المحتوى (نموذج مباشر) --}}
{{-- ============================================================ --}}
<div class="modal fade" id="editContentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <h5 class="modal-title text-white">
                    <i class="fas fa-edit me-2"></i>تعديل المحتوى
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editContentForm" method="POST" action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4" id="editContentBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-warning" role="status">
                            <span class="visually-hidden">جاري التحميل...</span>
                        </div>
                        <p class="mt-2 text-muted">جاري تحميل البيانات...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>إلغاء
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-2"></i>تحديث المحتوى
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- ✅ مودال الباركود --}}
{{-- ============================================================ --}}
<div class="modal fade" id="barcodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">
                <h5 class="modal-title text-white">
                    <i class="fas fa-barcode me-2"></i>معاينة الباركود
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div id="barcodePreview" class="mb-4">
                    <div class="barcode-placeholder p-4 border rounded bg-light">
                        <i class="fas fa-barcode fa-4x text-muted mb-3"></i>
                        <p class="text-muted">لم يتم توليد باركود بعد</p>
                    </div>
                </div>
                <div class="content-name-display text-center mt-3 p-3 bg-light rounded border" style="border-right: 4px solid #0d6efd !important;">
                    <h6 class="text-muted mb-1"><i class="fas fa-tag me-1"></i>اسم المحتوى:</h6>
                    <h4 class="fw-bold text-primary mb-0" id="barcodeContentName">-</h4>
                </div>
                <div class="row mb-3 mt-3">
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-start">
                                <h6 class="mb-2"><i class="fas fa-info-circle text-primary me-1"></i>معلومات الباركود</h6>
                                <p class="mb-1"><strong>الرقم:</strong> <span id="previewBarcodeNumber" class="text-primary fw-bold"></span></p>
                                <p class="mb-0"><strong>الحاوية:</strong> <span id="barcodeContainerName"></span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-start">
                                <h6 class="mb-2"><i class="fas fa-utensils text-primary me-1"></i>استخدامات الباركود</h6>
                                <ul class="small text-muted mb-0">
                                    <li><i class="fas fa-check-circle text-success me-1"></i>تتبع المخزون</li>
                                    <li><i class="fas fa-check-circle text-success me-1"></i>عمليات الجرد</li>
                                    <li><i class="fas fa-check-circle text-success me-1"></i>نقل المحتويات</li>
                                    <li><i class="fas fa-check-circle text-success me-1"></i>طباعة الملصقات</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="alert alert-info border-0">
                    <i class="fas fa-info-circle me-2"></i>
                    يمكنك طباعة هذا الباركود ووضعه على المحتوى لتسهيل التتبع والجرد
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>إغلاق
                </button>
                <button type="button" class="btn btn-primary" onclick="printBarcodeFromModal()">
                    <i class="fas fa-print me-2"></i>طباعة الباركود
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- ✅ مودال تأكيد الحذف --}}
{{-- ============================================================ --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف المحتوى "<span id="contentName"></span>"؟</p>
                <p class="text-muted">هذا الإجراء لا يمكن التراجع عنه.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- ✅ مودال نسخ المحتوى --}}
{{-- ============================================================ --}}
<div class="modal fade" id="duplicateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-copy me-2"></i>نسخ من عنصر موجود</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('containers.contents.duplicate', $container) }}">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        اختر عنصراً لنسخ بياناته إلى محتوى جديد. سيتم نسخ جميع المعلومات ما عدا الباركود والرقم التسلسلي.
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover" id="duplicateTable">
                            <thead>
                                <tr>
                                    <th width="50"></th>
                                    <th>اسم المحتوى</th>
                                    <th>الفئة</th>
                                    <th>المواصفات</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($container->contents as $content)
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input type="radio" name="content_id" 
                                                   value="{{ $content->id }}" 
                                                   required
                                                   class="form-check-input select-content">
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ $content->name }}</strong>
                                        @if($content->serial_number)
                                        <br><small class="text-muted">رقم تسلسلي: {{ $content->serial_number }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($content->category)
                                        <span class="badge bg-light text-dark">{{ $content->category->name }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($content->specifications)
                                        <small class="text-muted">{{ Str::limit($content->specifications, 50) }}</small>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($content->status === 'active')
                                        <span class="badge bg-success">نشط</span>
                                        @elseif($content->status === 'inactive')
                                        <span class="badge bg-secondary">غير نشط</span>
                                        @else
                                        <span class="badge bg-warning">{{ $content->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-copy me-2"></i>نسخ والعودة للإضافة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// =============================================
// ✅ عرض مودال المحتوى (تفاصيل المحتوى مع الصورة)
// =============================================
function showContentModal(id, name, specifications, quantity, unit, currentValue, purchasePrice, condition, status, category, barcode, containerName, images, imageUrl) {
    const body = document.getElementById('viewContentBody');
    
    // ✅ استخدم رابط الصورة الذي تم تمريره مباشرة
    let imageHtml = '';
    if (imageUrl) {
        imageHtml = `
            <div class="content-image mb-3 text-center">
                <img src="${imageUrl}" alt="${name}" class="img-fluid rounded" style="max-height: 150px; object-fit: cover; border: 1px solid #e2e8f0;">
                <small class="text-muted d-block mt-1"><i class="fas fa-image me-1"></i>الصورة الرئيسية</small>
            </div>
        `;
    }
    
    // حالة العنصر
    const statusMap = {
        'active': 'نشط',
        'inactive': 'غير نشط',
        'under_maintenance': 'تحت الصيانة',
        'disposed': 'مستبعد'
    };
    const statusText = statusMap[status] || status || 'غير محدد';
    
    // حالة المحتوى
    const conditionMap = {
        'جديد': 'bg-success',
        'مستعمل': 'bg-warning',
        'بحاجة_صيانة': 'bg-danger',
        'تالف': 'bg-dark'
    };
    const conditionClass = conditionMap[condition] || 'bg-secondary';
    const conditionText = condition || 'غير محدد';
    
    body.innerHTML = `
        <div class="content-details" id="contentDetailsPrint">
            {{-- رأس البطاقة --}}
            <div class="detail-header mb-4">
                <div class="d-flex justify-content-between align-items-start flex-wrap">
                    <div>
                        <h3 class="fw-bold text-primary">${name}</h3>
                        <div class="mt-2">
                            <span class="badge bg-secondary">${category || 'غير مصنف'}</span>
                            <span class="badge ${status === 'active' ? 'bg-success' : status === 'inactive' ? 'bg-secondary' : 'bg-warning'} ms-2">
                                ${statusText}
                            </span>
                            <span class="badge ${conditionClass} ms-1">
                                ${conditionText}
                            </span>
                        </div>
                    </div>
                    <div class="text-end">
                        <small class="text-muted">الباركود</small><br>
                        <code class="fs-6">${barcode || 'N/A'}</code>
                    </div>
                </div>
            </div>
            
            ${imageHtml}
            
            {{-- المعلومات الأساسية --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="detail-card">
                        <h6 class="text-muted mb-2"><i class="fas fa-info-circle me-1"></i>المعلومات الأساسية</h6>
                        <div class="detail-row">
                            <span class="detail-label">الكمية:</span>
                            <span class="detail-value">${quantity} ${unit || 'قطعة'}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">حالة العنصر:</span>
                            <span class="detail-value">${conditionText}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">الفئة:</span>
                            <span class="detail-value">${category || 'غير مصنف'}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">الحالة العامة:</span>
                            <span class="detail-value">${statusText}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-card">
                        <h6 class="text-muted mb-2"><i class="fas fa-money-bill-wave me-1"></i>القيمة المالية</h6>
                        <div class="detail-row">
                            <span class="detail-label">القيمة الحالية:</span>
                            <span class="detail-value fw-bold text-success">${currentValue || 0} د.ل</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">سعر الشراء:</span>
                            <span class="detail-value">${purchasePrice || 0} د.ل</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">القيمة الإجمالية:</span>
                            <span class="detail-value fw-bold text-primary">${(currentValue || 0) * (quantity || 1)} د.ل</span>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- موقع الحاوية --}}
            <div class="detail-card mb-3">
                <h6 class="text-muted mb-2"><i class="fas fa-map-marker-alt text-primary me-1"></i>موقع الحاوية</h6>
                <div class="detail-row">
                    <span class="detail-label">الحاوية:</span>
                    <span class="detail-value">${containerName}</span>
                </div>
                @if($container->currentLocation && $container->currentLocation->project)
                <div class="detail-row">
                    <span class="detail-label">المشروع:</span>
                    <span class="detail-value">{{ $container->currentLocation->project->name }}</span>
                </div>
                @endif
                @if($container->currentLocation && $container->currentLocation->location_details)
                <div class="detail-row">
                    <span class="detail-label">تفاصيل الموقع:</span>
                    <span class="detail-value">{{ $container->currentLocation->location_details }}</span>
                </div>
                @endif
            </div>
            
            {{-- معلومات إضافية --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="detail-card">
                        <h6 class="text-muted mb-2"><i class="fas fa-tag me-1"></i>معلومات إضافية</h6>
                        <div class="detail-row">
                            <span class="detail-label">الرقم التسلسلي:</span>
                            <span class="detail-value">${document.querySelector('#editContentForm input[name="serial_number"]')?.value || 'غير محدد'}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">الموديل:</span>
                            <span class="detail-value">${document.querySelector('#editContentForm input[name="model"]')?.value || 'غير محدد'}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">العلامة التجارية:</span>
                            <span class="detail-value">${document.querySelector('#editContentForm input[name="brand"]')?.value || 'غير محدد'}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-card">
                        <h6 class="text-muted mb-2"><i class="fas fa-map-pin me-1"></i>موقع التخزين</h6>
                        <div class="detail-row">
                            <span class="detail-label">موقع داخل الحاوية:</span>
                            <span class="detail-value">${document.querySelector('#editContentForm input[name="location_in_container"]')?.value || 'غير محدد'}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">تاريخ الإضافة:</span>
                            <span class="detail-value">${new Date().toLocaleDateString('ar-SA')}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            ${specifications ? `
                <div class="detail-card mb-3">
                    <h6 class="text-muted mb-2"><i class="fas fa-align-left me-1"></i>المواصفات</h6>
                    <p class="mb-0">${specifications}</p>
                </div>
            ` : ''}
            
            ${document.querySelector('#editContentForm textarea[name="notes"]')?.value ? `
                <div class="detail-card mb-3">
                    <h6 class="text-muted mb-2"><i class="fas fa-sticky-note me-1"></i>ملاحظات</h6>
                    <p class="mb-0">${document.querySelector('#editContentForm textarea[name="notes"]').value}</p>
                </div>
            ` : ''}
            
            <div class="detail-card">
                <h6 class="text-muted mb-2"><i class="fas fa-box me-1"></i>معلومات الحاوية</h6>
                <div class="detail-row">
                    <span class="detail-label">اسم الحاوية:</span>
                    <span class="detail-value">${containerName}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">عدد المحتويات:</span>
                    <span class="detail-value">{{ $container->contents->count() }} عنصر</span>
                </div>
            </div>
        </div>
    `;
    
    const modal = new bootstrap.Modal(document.getElementById('viewContentModal'));
    modal.show();
}

// =============================================
// ✅ دالة بناء النموذج مع رفع الصورة
// =============================================
function buildEditForm(data) {
    let imagePreviewHtml = '';
    if (data.images && data.images.length > 0) {
        // ✅ المسار الصحيح: public/storage/
        const imageUrl = `{{ asset('public/storage') }}/${data.images[0]}`;
        imagePreviewHtml = `
            <div class="current-image mb-3" id="currentImageContainer">
                <label class="form-label fw-medium">الصورة الحالية</label>
                <div class="text-center">
                    <img src="${imageUrl}" alt="الصورة الحالية" class="img-fluid rounded" style="max-height: 150px; border: 1px solid #e2e8f0; object-fit: cover;">
                    <br>
                    <button type="button" class="btn btn-danger btn-sm mt-2" onclick="removeCurrentImage()">
                        <i class="fas fa-trash me-1"></i>حذف الصورة
                    </button>
                </div>
                <input type="hidden" name="remove_image" id="removeImage" value="0">
            </div>
        `;
    }
    
    return `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-medium">اسم المحتوى <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="${data.name || ''}" required>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label fw-medium">الفئة <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select" required>
                    <option value="">اختر الفئة</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" ${data.category_id == {{ $cat->id }} ? 'selected' : ''}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label fw-medium">الكمية <span class="text-danger">*</span></label>
                <input type="number" name="quantity" class="form-control" value="${data.quantity || 1}" min="1" required>
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label fw-medium">الوحدة</label>
                <input type="text" name="unit" class="form-control" value="${data.unit || ''}" placeholder="قطعة، مجموعة، إلخ">
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label fw-medium">حالة العنصر</label>
                <select name="condition" class="form-select">
                    <option value="جديد" ${data.condition == 'جديد' ? 'selected' : ''}>جديد</option>
                    <option value="مستعمل" ${data.condition == 'مستعمل' ? 'selected' : ''}>مستعمل</option>
                    <option value="بحاجة_صيانة" ${data.condition == 'بحاجة_صيانة' ? 'selected' : ''}>بحاجة صيانة</option>
                    <option value="تالف" ${data.condition == 'تالف' ? 'selected' : ''}>تالف</option>
                </select>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label fw-medium">سعر الشراء (د.ل)</label>
                <input type="number" step="0.01" name="purchase_price" class="form-control" value="${data.purchase_price || ''}">
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label fw-medium">القيمة الحالية (د.ل)</label>
                <input type="number" step="0.01" name="current_value" class="form-control" value="${data.current_value || ''}">
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label fw-medium">الرقم التسلسلي</label>
                <input type="text" name="serial_number" class="form-control" value="${data.serial_number || ''}">
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label fw-medium">الموديل</label>
                <input type="text" name="model" class="form-control" value="${data.model || ''}">
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label fw-medium">العلامة التجارية</label>
                <input type="text" name="brand" class="form-control" value="${data.brand || ''}">
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label fw-medium">موقع التخزين داخل الحاوية</label>
                <input type="text" name="location_in_container" class="form-control" value="${data.location_in_container || ''}">
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label fw-medium">الحالة العامة</label>
                <select name="status" class="form-select">
                    <option value="active" ${data.status == 'active' ? 'selected' : ''}>نشط</option>
                    <option value="inactive" ${data.status == 'inactive' ? 'selected' : ''}>غير نشط</option>
                    <option value="under_maintenance" ${data.status == 'under_maintenance' ? 'selected' : ''}>تحت الصيانة</option>
                    <option value="disposed" ${data.status == 'disposed' ? 'selected' : ''}>مستبعد</option>
                </select>
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label fw-medium"><i class="fas fa-image me-1"></i>الصورة</label>
                ${imagePreviewHtml}
                <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
                <small class="text-muted">الصيغ المدعومة: jpeg, png, jpg, gif (الحد الأقصى 2MB)</small>
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label fw-medium">المواصفات</label>
                <textarea name="specifications" class="form-control" rows="3">${data.specifications || ''}</textarea>
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label fw-medium">ملاحظات</label>
                <textarea name="notes" class="form-control" rows="2">${data.notes || ''}</textarea>
            </div>
        </div>
    `;
}

// =============================================
// ✅ عرض مودال التعديل (نموذج مباشر)
// =============================================
function showEditModal(id, name, specifications, quantity, unit, currentValue, purchasePrice, condition, status, categoryId, serialNumber, model, brand, locationInContainer, notes) {
    const body = document.getElementById('editContentBody');
    const form = document.getElementById('editContentForm');
    
    const containerId = {{ $container->id }};
    const dataUrl = `{{ url('/containers') }}/${containerId}/contents/${id}/data`;
    form.action = `{{ url('/containers') }}/${containerId}/contents/${id}`;
    
    body.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-warning" role="status">
                <span class="visually-hidden">جاري التحميل...</span>
            </div>
            <p class="mt-2 text-muted">جاري تحميل البيانات...</p>
        </div>
    `;
    
    fetch(dataUrl, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        credentials: 'include'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        body.innerHTML = buildEditForm(data);
        
        form.onsubmit = function(e) {
            e.preventDefault();
            
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري التحديث...';
            
            const formData = new FormData(form);
            formData.append('_method', 'PUT');
            
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: formData,
                credentials: 'include'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(result => {
                if (result.success) {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editContentModal'));
                    modal.hide();
                    
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-success alert-dismissible fade show';
                    alert.innerHTML = `
                        <i class="fas fa-check-circle me-2"></i>
                        ${result.message || 'تم تحديث بيانات المحتوى بنجاح.'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    document.querySelector('.card-table-header').after(alert);
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء التحديث: ' + error.message);
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>تحديث المحتوى';
            });
        };
    })
    .catch(error => {
        console.error('Error:', error);
        body.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                حدث خطأ: ${error.message}
            </div>
        `;
    });
    
    const modal = new bootstrap.Modal(document.getElementById('editContentModal'));
    modal.show();
}

// ✅ دالة حذف الصورة الحالية
function removeCurrentImage() {
    if (confirm('هل أنت متأكد من حذف الصورة؟')) {
        document.getElementById('removeImage').value = '1';
        document.getElementById('currentImageContainer').style.display = 'none';
    }
}

// =============================================
// ✅ معالج إرسال نموذج التعديل (AJAX)
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    const editForm = document.getElementById('editContentForm');
    
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            formData.append('_method', 'PUT');
            
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري التحديث...';
            
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: formData,
                credentials: 'include'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editContentModal'));
                    if (modal) modal.hide();
                    
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-success alert-dismissible fade show';
                    alert.innerHTML = `
                        <i class="fas fa-check-circle me-2"></i>
                        ${data.message || 'تم تحديث بيانات المحتوى بنجاح.'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    document.querySelector('.card-table-header').after(alert);
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء التحديث: ' + error.message);
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>تحديث المحتوى';
            });
        });
    }
});

// =============================================
// ✅ طباعة مودال العرض (نسخة محسنة مع جميع التفاصيل)
// =============================================
function printContentModal() {
    const content = document.getElementById('contentDetailsPrint');
    if (!content) return;
    
    // جمع جميع البيانات من العنصر
    const contentName = content.querySelector('.fw-bold.text-primary')?.textContent || 'غير محدد';
    const barcode = content.querySelector('code')?.textContent || 'N/A';
    const category = content.querySelector('.badge.bg-secondary')?.textContent || 'غير مصنف';
    const statusBadge = content.querySelector('.badge.bg-success, .badge.bg-secondary, .badge.bg-warning');
    const status = statusBadge?.textContent || 'غير محدد';
    const conditionBadge = content.querySelector('.badge.bg-success.ms-1, .badge.bg-warning.ms-1, .badge.bg-danger.ms-1, .badge.bg-dark.ms-1');
    const condition = conditionBadge?.textContent || 'غير محدد';
    
    // استخراج القيم من صفوف التفاصيل
    const detailRows = content.querySelectorAll('.detail-row');
    let details = {};
    detailRows.forEach(row => {
        const label = row.querySelector('.detail-label')?.textContent?.trim() || '';
        const value = row.querySelector('.detail-value')?.textContent?.trim() || '';
        if (label && value) {
            details[label] = value;
        }
    });
    
    // استخراج المواصفات والملاحظات
    const specs = content.querySelector('.detail-card:has(.fa-align-left) p')?.textContent || '';
    const notes = content.querySelector('.detail-card:has(.fa-sticky-note) p')?.textContent || '';
    
    // استخراج الصورة
    const imageSrc = content.querySelector('.content-image img')?.getAttribute('src') || '';
    
    const printWindow = window.open('', '_blank', 'width=1000,height=800');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>طباعة تفاصيل المحتوى - ${contentName}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    padding: 0;
                    margin: 0;
                    direction: rtl;
                    background: #ffffff;
                    color: #1e293b;
                    width: 100%;
                }
                .print-wrapper {
                    max-width: 1200px;
                    margin: 0 auto;
                    padding: 30px 40px;
                    width: 100%;
                }
                .print-header {
                    text-align: center;
                    border-bottom: 3px solid #0d6efd;
                    padding-bottom: 20px;
                    margin-bottom: 25px;
                }
                .print-header h2 {
                    color: #0d6efd;
                    font-size: 28px;
                    margin-bottom: 5px;
                }
                .print-header .subtitle {
                    color: #64748b;
                    font-size: 16px;
                }
                .print-header .print-date {
                    color: #94a3b8;
                    font-size: 13px;
                    margin-top: 5px;
                }
                .detail-header {
                    margin-bottom: 25px;
                    padding: 20px 25px;
                    background: #f8fafc;
                    border-radius: 10px;
                    border-right: 5px solid #0d6efd;
                }
                .detail-header .title {
                    font-size: 26px;
                    font-weight: 700;
                    color: #0d6efd;
                }
                .badge {
                    display: inline-block;
                    padding: 5px 16px;
                    border-radius: 20px;
                    font-size: 13px;
                    font-weight: 600;
                    margin: 3px 4px;
                }
                .badge-success { background: #28a745; color: white; }
                .badge-secondary { background: #6c757d; color: white; }
                .badge-warning { background: #ffc107; color: #212529; }
                .badge-danger { background: #dc3545; color: white; }
                .badge-dark { background: #343a40; color: white; }
                .badge-info { background: #17a2b8; color: white; }
                
                .detail-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 20px;
                    margin-bottom: 20px;
                }
                .detail-card {
                    background: #f8fafc;
                    padding: 18px 22px;
                    border-radius: 10px;
                    border: 1px solid #e2e8f0;
                }
                .detail-card .card-title {
                    font-size: 15px;
                    font-weight: 600;
                    color: #64748b;
                    margin-bottom: 12px;
                    border-bottom: 1px solid #e2e8f0;
                    padding-bottom: 8px;
                }
                .detail-row {
                    display: flex;
                    justify-content: space-between;
                    padding: 7px 0;
                    border-bottom: 1px solid #f1f5f9;
                }
                .detail-row:last-child { border-bottom: none; }
                .detail-label { color: #64748b; font-size: 15px; }
                .detail-value { font-weight: 600; font-size: 15px; }
                .detail-value.text-success { color: #28a745; }
                .detail-value.text-primary { color: #0d6efd; }
                
                .full-width-card {
                    background: #f8fafc;
                    padding: 18px 22px;
                    border-radius: 10px;
                    border: 1px solid #e2e8f0;
                    margin-bottom: 20px;
                }
                .full-width-card .card-title {
                    font-size: 15px;
                    font-weight: 600;
                    color: #64748b;
                    margin-bottom: 12px;
                    border-bottom: 1px solid #e2e8f0;
                    padding-bottom: 8px;
                }
                
                .content-image {
                    text-align: center;
                    margin: 15px 0;
                }
                .content-image img {
                    max-height: 160px;
                    border-radius: 10px;
                    border: 1px solid #e2e8f0;
                    max-width: 100%;
                }
                .content-image .img-label {
                    font-size: 13px;
                    color: #94a3b8;
                    margin-top: 5px;
                    display: block;
                }
                
                .print-footer {
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 1px solid #e2e8f0;
                    text-align: center;
                    font-size: 13px;
                    color: #94a3b8;
                }
                
                .barcode-print {
                    margin-top: 20px;
                    padding: 20px;
                    background: #f8fafc;
                    border-radius: 10px;
                    border: 1px dashed #0d6efd;
                    text-align: center;
                }
                .barcode-print .barcode-number {
                    font-family: 'Courier New', monospace;
                    font-size: 24px;
                    letter-spacing: 2px;
                    color: #0d6efd;
                }
                
                .no-print { display: none; }
                
                @media print {
                    body { padding: 0; margin: 0; background: white; }
                    .print-wrapper { padding: 20px 30px; max-width: 100%; }
                    .detail-card { break-inside: avoid; page-break-inside: avoid; }
                    .detail-header { break-inside: avoid; page-break-inside: avoid; }
                    .full-width-card { break-inside: avoid; page-break-inside: avoid; }
                    .print-footer { position: fixed; bottom: 0; width: 100%; background: white; }
                    .no-print { display: none !important; }
                }
                
                @page {
                    margin: 1cm;
                    size: A4 portrait;
                }
            </style>
        </head>
        <body>
            <div class="print-wrapper">
                <div class="print-header">
                    <h2>📦 نظام إدارة الحاويات</h2>
                    <p class="subtitle">${contentName}</p>
                    <p class="print-date">📅 تاريخ الطباعة: ${new Date().toLocaleDateString('ar-SA')} - ${new Date().toLocaleTimeString('ar-SA')}</p>
                </div>
                
                <div class="detail-header">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap;">
                        <div>
                            <div class="title">${contentName}</div>
                            <div style="margin-top: 10px;">
                                <span class="badge badge-secondary">${category}</span>
                                <span class="badge ${status === 'نشط' ? 'badge-success' : 'badge-warning'}">${status}</span>
                                <span class="badge ${condition === 'جديد' ? 'badge-success' : condition === 'مستعمل' ? 'badge-warning' : 'badge-danger'}">${condition}</span>
                            </div>
                        </div>
                        <div style="text-align: left;">
                            <small style="color: #94a3b8;">الباركود</small><br>
                            <code style="font-size: 18px; color: #0d6efd;">${barcode}</code>
                        </div>
                    </div>
                </div>
                
                ${imageSrc ? `
                    <div class="content-image">
                        <img src="${imageSrc}" alt="${contentName}">
                        <span class="img-label">📷 الصورة الرئيسية للمحتوى</span>
                    </div>
                ` : ''}
                
                <div class="detail-grid">
                    <div class="detail-card">
                        <div class="card-title">ℹ️ المعلومات الأساسية</div>
                        ${Object.entries(details).filter(([key]) => 
                            !['القيمة الحالية:', 'سعر الشراء:', 'القيمة الإجمالية:', 'الحاوية:', 'المشروع:', 'تفاصيل الموقع:', 'اسم الحاوية:', 'عدد المحتويات:'].includes(key)
                        ).map(([key, value]) => `
                            <div class="detail-row">
                                <span class="detail-label">${key}</span>
                                <span class="detail-value">${value}</span>
                            </div>
                        `).join('')}
                    </div>
                    <div class="detail-card">
                        <div class="card-title">💰 القيمة المالية</div>
                        <div class="detail-row">
                            <span class="detail-label">القيمة الحالية:</span>
                            <span class="detail-value text-success">${details['القيمة الحالية:'] || '0 د.ل'}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">سعر الشراء:</span>
                            <span class="detail-value">${details['سعر الشراء:'] || '0 د.ل'}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">القيمة الإجمالية:</span>
                            <span class="detail-value text-primary">${details['القيمة الإجمالية:'] || '0 د.ل'}</span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-grid">
                    <div class="detail-card">
                        <div class="card-title">📍 موقع الحاوية</div>
                        <div class="detail-row">
                            <span class="detail-label">الحاوية:</span>
                            <span class="detail-value">${details['الحاوية:'] || details['اسم الحاوية:'] || 'غير محدد'}</span>
                        </div>
                        ${details['المشروع:'] ? `
                            <div class="detail-row">
                                <span class="detail-label">المشروع:</span>
                                <span class="detail-value">${details['المشروع:']}</span>
                            </div>
                        ` : ''}
                        ${details['تفاصيل الموقع:'] ? `
                            <div class="detail-row">
                                <span class="detail-label">تفاصيل الموقع:</span>
                                <span class="detail-value">${details['تفاصيل الموقع:']}</span>
                            </div>
                        ` : ''}
                    </div>
                    <div class="detail-card">
                        <div class="card-title">📋 معلومات إضافية</div>
                        ${Object.entries(details).filter(([key]) => 
                            ['الرقم التسلسلي:', 'الموديل:', 'العلامة التجارية:', 'موقع داخل الحاوية:', 'تاريخ الإضافة:'].includes(key)
                        ).map(([key, value]) => `
                            <div class="detail-row">
                                <span class="detail-label">${key}</span>
                                <span class="detail-value">${value || 'غير محدد'}</span>
                            </div>
                        `).join('')}
                    </div>
                </div>
                
                ${specs ? `
                    <div class="full-width-card">
                        <div class="card-title">📝 المواصفات</div>
                        <p style="font-size: 15px; line-height: 1.8;">${specs}</p>
                    </div>
                ` : ''}
                
                ${notes ? `
                    <div class="full-width-card">
                        <div class="card-title">📌 ملاحظات</div>
                        <p style="font-size: 15px; line-height: 1.8;">${notes}</p>
                    </div>
                ` : ''}
                
                <div class="full-width-card">
                    <div class="card-title">📦 معلومات الحاوية</div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div class="detail-row">
                            <span class="detail-label">اسم الحاوية:</span>
                            <span class="detail-value">${details['اسم الحاوية:'] || details['الحاوية:'] || 'غير محدد'}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">عدد المحتويات:</span>
                            <span class="detail-value">${details['عدد المحتويات:'] || '0 عنصر'}</span>
                        </div>
                    </div>
                </div>
                
                <div class="barcode-print">
                    <div style="margin-bottom: 10px;">
                        <span style="font-weight: 600; color: #0d6efd;">الباركود:</span>
                        <span class="barcode-number">${barcode}</span>
                    </div>
                    <div style="display: flex; justify-content: center; gap: 30px; font-size: 13px; color: #64748b;">
                        <span>📦 ${category}</span>
                        <span>📍 ${details['الحاوية:'] || details['اسم الحاوية:'] || 'غير محدد'}</span>
                        <span>📅 ${new Date().toLocaleDateString('ar-SA')}</span>
                    </div>
                </div>
                
                <div class="print-footer">
                    تمت الطباعة بواسطة نظام إدارة الحاويات &copy; ${new Date().getFullYear()}
                </div>
                
                <div class="no-print" style="text-align: center; margin-top: 25px; padding: 20px; background: #f1f5f9; border-radius: 10px;">
                    <p style="margin-bottom: 12px; color: #475569; font-size: 16px;">
                        🖨️ تم فتح نافذة الطباعة
                    </p>
                    <button onclick="window.print()" style="padding: 12px 40px; background: #0d6efd; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; margin: 0 8px;">
                        🖨️ طباعة
                    </button>
                    <button onclick="window.close()" style="padding: 12px 40px; background: #6c757d; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; margin: 0 8px;">
                        ✖ إغلاق
                    </button>
                </div>
                
                <script>
                    window.onload = function() {
                        setTimeout(function() {
                            window.print();
                        }, 1000);
                    };
                    window.onafterprint = function() {
                        setTimeout(function() {
                            window.close();
                        }, 1500);
                    };
                <\/script>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
}

// =============================================
// ✅ عرض مودال الباركود
// =============================================
function showBarcodeModal(contentId, contentName, barcode, specifications, categoryName, containerName) {
    document.getElementById('barcodeContentName').textContent = contentName;
    document.getElementById('previewBarcodeNumber').textContent = barcode;
    document.getElementById('barcodeContainerName').textContent = containerName;
    
    const preview = document.getElementById('barcodePreview');
    preview.innerHTML = `
        <div class="barcode-container border rounded p-4 bg-white shadow-sm">
            <h5 class="text-primary mb-3">${barcode}</h5>
            <div class="barcode-visual mb-3">
                <div style="height: 100px; background: 
                    repeating-linear-gradient(90deg, 
                    #000, #000 3px, 
                    #fff 3px, #fff 6px,
                    #000 6px, #000 9px,
                    #fff 9px, #fff 12px,
                    #000 12px, #000 15px,
                    #fff 15px, #fff 18px,
                    #000 18px, #000 21px,
                    #fff 21px, #fff 24px,
                    #000 24px, #000 27px,
                    #fff 27px, #fff 30px);">
                </div>
            </div>
            <div class="mt-3 pt-3 border-top">
                <h4 class="fw-bold text-primary">${contentName}</h4>
                <small class="text-muted"><i class="fas fa-tag me-1"></i>اسم المحتوى</small>
                ${specifications ? `<p class="text-muted small mt-2">${specifications.substring(0, 60)}${specifications.length > 60 ? '...' : ''}</p>` : ''}
            </div>
        </div>
    `;
    
    window._barcodeData = {
        barcode: barcode,
        name: contentName,
        specifications: specifications || '',
        category: categoryName || '',
        container: containerName || ''
    };
    
    const modal = new bootstrap.Modal(document.getElementById('barcodeModal'));
    modal.show();
}

// =============================================
// ✅ طباعة الباركود (النسخة المُصلحة)
// =============================================
function printBarcodeFromModal() {
    const data = window._barcodeData;
    if (!data || !data.barcode) {
        alert('لا توجد بيانات باركود للطباعة');
        return;
    }
    
    // ✅ إغلاق المودال أولاً
    const barcodeModalEl = document.getElementById('barcodeModal');
    const barcodeModalInstance = bootstrap.Modal.getInstance(barcodeModalEl);
    if (barcodeModalInstance) {
        barcodeModalInstance.hide();
    }
    
    const contentName = data.name || 'بدون اسم';
    const barcode = data.barcode;
    const description = data.specifications || '';
    const category = data.category || '';
    const containerName = data.container || '';

    const printContent = `
        <div class="barcode-label">
            <div class="barcode-header">
                <span style="font-weight: 600; color: #0d6efd;">${containerName}</span>
                <span style="color: #94a3b8;">|</span>
                <span style="color: #94a3b8;">${category || 'غير مصنف'}</span>
            </div>
            <div class="barcode-image">
                <svg width="100%" height="80" viewBox="0 0 350 80" preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
                    <rect width="350" height="80" fill="white"/>
                    ${generateBarcodeSVG(barcode, 350)}
                </svg>
            </div>
            <div class="item-name">${contentName}</div>
            ${description ? `<div class="item-description">${description}</div>` : ''}
            <div class="barcode-number">${barcode}</div>
            <div class="item-meta">
                <span>📦 ${category || 'غير مصنف'}</span>
                <span>|</span>
                <span>📍 ${containerName || 'بدون حاوية'}</span>
            </div>
        </div>
    `;
    
    // ✅ فتح نافذة طباعة جديدة بدلاً من استبدال محتوى الصفحة
    const printWindow = window.open('', '_blank', 'width=600,height=500');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>طباعة باركود - ${contentName}</title>
            <style>
                @page { 
                    margin: 0; 
                    size: 102mm 152mm; 
                }
                body { 
                    margin: 0; 
                    padding: 0; 
                    background: white; 
                    display: flex; 
                    justify-content: center; 
                    align-items: center; 
                    min-height: 100vh; 
                    font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
                    width: 100%;
                }
                .barcode-label { 
                    width: 100%; 
                    max-width: 95mm; 
                    padding: 4mm 3mm; 
                    background: white; 
                    text-align: center; 
                    direction: ltr; 
                    box-sizing: border-box;
                    margin: 0 auto;
                }
                .barcode-header {
                    font-size: 8pt;
                    color: #64748b;
                    margin-bottom: 3px;
                    display: flex;
                    justify-content: center;
                    gap: 8px;
                    flex-wrap: wrap;
                }
                .barcode-image { 
                    margin: 3px auto; 
                    display: block;
                    width: 100%;
                }
                .barcode-image svg { 
                    display: block; 
                    margin: 0 auto; 
                    width: 100%; 
                    max-width: 350px; 
                    height: auto; 
                }
                .item-name { 
                    font-size: 18pt; 
                    font-weight: 700; 
                    color: #000000; 
                    margin: 3px 0 2px 0; 
                    line-height: 1.2; 
                    letter-spacing: 0.5px; 
                    word-wrap: break-word; 
                    max-width: 100%;
                }
                .item-description { 
                    font-size: 9pt; 
                    color: #475569; 
                    margin: 2px auto; 
                    padding: 2px 8px; 
                    line-height: 1.4; 
                    max-width: 95%; 
                    font-weight: normal; 
                    background: #f8fafc; 
                    border-radius: 4px; 
                    border-right: 3px solid #0d6efd; 
                    padding-right: 10px; 
                    text-align: right; 
                    word-wrap: break-word; 
                    display: inline-block; 
                    max-height: 50px; 
                    overflow: hidden;
                }
                .barcode-number { 
                    font-size: 11pt; 
                    font-family: 'Courier New', monospace; 
                    color: #0d6efd; 
                    margin: 3px 0; 
                    letter-spacing: 1.5px;
                    font-weight: 600;
                }
                .item-meta { 
                    font-size: 7pt; 
                    color: #94a3b8; 
                    margin-top: 3px; 
                    padding-top: 3px; 
                    border-top: 1px solid #e2e8f0; 
                    display: flex; 
                    justify-content: center; 
                    gap: 8px; 
                    flex-wrap: wrap; 
                }
                .item-meta span { 
                    white-space: nowrap; 
                }
                .no-print { 
                    display: block;
                }
                @media print { 
                    body { 
                        margin: 0 !important; 
                        padding: 0 !important; 
                        background: white !important; 
                        width: 100% !important;
                    } 
                    .barcode-label { 
                        padding: 2mm 2mm !important; 
                        max-width: 100% !important;
                    } 
                    .item-description { 
                        background: #f8fafc !important; 
                        -webkit-print-color-adjust: exact !important; 
                        print-color-adjust: exact !important; 
                    } 
                    .barcode-header {
                        -webkit-print-color-adjust: exact !important; 
                        print-color-adjust: exact !important;
                    }
                    .no-print { display: none !important; }
                }
            </style>
        </head>
        <body>
            ${printContent}
            
            <div class="no-print" style="position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); text-align: center; padding: 15px 30px; background: #f1f5f9; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); z-index: 9999;">
                <p style="margin-bottom: 10px; color: #475569; font-size: 14px;">
                    🖨️ تم فتح نافذة الطباعة
                </p>
                <button onclick="window.print()" style="padding: 8px 25px; background: #0d6efd; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; margin: 0 5px;">
                    🖨️ طباعة
                </button>
                <button onclick="window.close()" style="padding: 8px 25px; background: #6c757d; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; margin: 0 5px;">
                    ✖ إغلاق
                </button>
            </div>
            
            <script>
                window.onload = function() {
                    setTimeout(function() {
                        window.print();
                    }, 800);
                };
                window.onafterprint = function() {
                    setTimeout(function() {
                        window.close();
                    }, 1000);
                };
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}

// =============================================
// ✅ دالة توليد باركود SVG
// =============================================
function generateBarcodeSVG(barcode, totalWidth) {
    const chars = barcode.split('');
    let bars = '';
    
    const patterns = {
        '0': '110011001100', '1': '111001001100', '2': '110011100100', '3': '111001100100',
        '4': '110011001110', '5': '111001001110', '6': '110011100110', '7': '111001100110',
        '8': '110011001101', '9': '111001001101', 'A': '110100011001', 'B': '110100111001',
        'C': '110100011101', 'D': '110110011001', 'E': '110110111001', 'F': '110110011101',
        'G': '111010011001', 'H': '111010111001', 'I': '111010011101', 'J': '110011011001',
        'K': '110011111001', 'L': '110011011101', 'M': '111001011001', 'N': '111001111001',
        'O': '111001011101', 'P': '111010011001', 'Q': '111010111001', 'R': '111010011101',
        'S': '110011011001', 'T': '110011111001', 'U': '110011011101', 'V': '111001011001',
        'W': '111001111001', 'X': '111001011101', 'Y': '110011011001', 'Z': '110011111001',
        '-': '110010011001', '.': '110010111001', ' ': '110011001001',
    };
    
    for (let char of chars) {
        const pattern = patterns[char] || '110011001100';
        bars += pattern;
    }
    
    const barWidth = totalWidth / bars.length;
    let svgBars = '';
    for (let i = 0; i < bars.length; i++) {
        if (bars[i] === '1') {
            const x = i * barWidth;
            const w = barWidth * 0.85;
            svgBars += `<rect x="${x}" y="5" width="${w}" height="70" fill="black"/>`;
        }
    }
    return svgBars;
}

// =============================================
// ✅ طباعة القائمة (نسخة محسنة مع جميع الإحصائيات)
// =============================================
function printContents() {
    const printWindow = window.open('', '_blank', 'width=1200,height=800');
    
    // جمع بيانات الجدول
    const table = document.getElementById('contentsTable');
    let tableRows = '';
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        if (row.style.display !== 'none') {
            const cells = row.querySelectorAll('td');
            if (cells.length > 0) {
                const name = cells[1]?.querySelector('.content-info h6')?.textContent?.trim() || '-';
                const category = cells[2]?.textContent?.trim() || '-';
                const description = cells[3]?.querySelector('.description-text')?.textContent?.trim() || '-';
                const barcode = cells[4]?.querySelector('.barcode-code')?.textContent?.trim() || '-';
                const date = cells[5]?.textContent?.trim() || '-';
                tableRows += `
                    <tr>
                        <td>${cells[0]?.textContent?.trim() || ''}</td>
                        <td>${name}</td>
                        <td>${category}</td>
                        <td>${description}</td>
                        <td class="barcode-col">${barcode}</td>
                        <td>${date}</td>
                    </tr>
                `;
            }
        }
    });
    
    // جمع الإحصائيات من البطاقات
    const statCards = document.querySelectorAll('.stat-card');
    let stats = [];
    statCards.forEach(card => {
        const label = card.querySelector('.stat-label')?.textContent?.trim() || '';
        const number = card.querySelector('.stat-number')?.textContent?.trim() || '';
        if (label && number) {
            stats.push({ label, number });
        }
    });
    
    const containerName = '{{ $container->name }}';
    const totalItems = {{ $container->contents->count() }};
    const totalValue = {{ number_format($container->contents->sum(function($item) { return $item->quantity * $item->current_value; }), 2) }};
    const activeItems = {{ $container->contents->where('status', 'active')->count() }};
    const maintenanceItems = {{ $container->contents->where('condition', 'بحاجة_صيانة')->count() }};
    
    // معلومات الحاوية
    const projectName = '{{ $container->currentLocation?->project?->name ?? "غير محدد" }}';
    const locationDetails = '{{ $container->currentLocation?->location_details ?? "غير محدد" }}';
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>طباعة محتويات الحاوية - ${containerName}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    padding: 20px 30px;
                    direction: rtl;
                    background: #ffffff;
                    color: #1e293b;
                    width: 100%;
                }
                .print-container {
                    max-width: 100%;
                    margin: 0 auto;
                }
                .print-header {
                    text-align: center;
                    border-bottom: 3px solid #0d6efd;
                    padding-bottom: 20px;
                    margin-bottom: 25px;
                }
                .print-header h1 {
                    color: #0d6efd;
                    font-size: 28px;
                    margin-bottom: 5px;
                }
                .print-header .subtitle {
                    color: #64748b;
                    font-size: 16px;
                }
                .print-header .print-date {
                    color: #94a3b8;
                    font-size: 13px;
                    margin-top: 5px;
                }
                .container-info {
                    background: #f8fafc;
                    border-radius: 10px;
                    padding: 15px 20px;
                    margin-bottom: 20px;
                    border: 1px solid #e2e8f0;
                    display: grid;
                    grid-template-columns: 1fr 1fr 1fr;
                    gap: 15px;
                }
                .container-info .info-item {
                    text-align: center;
                }
                .container-info .info-item .label {
                    font-size: 12px;
                    color: #94a3b8;
                }
                .container-info .info-item .value {
                    font-size: 16px;
                    font-weight: 600;
                    color: #0f172a;
                }
                .print-stats {
                    display: grid;
                    grid-template-columns: 1fr 1fr 1fr 1fr;
                    gap: 15px;
                    margin: 15px 0 25px 0;
                }
                .print-stats .stat-item {
                    background: #f8fafc;
                    padding: 15px;
                    border-radius: 10px;
                    text-align: center;
                    border: 1px solid #e2e8f0;
                }
                .print-stats .stat-item .number {
                    font-size: 24px;
                    font-weight: 700;
                    color: #0d6efd;
                }
                .print-stats .stat-item .label {
                    font-size: 13px;
                    color: #64748b;
                    margin-top: 5px;
                }
                .print-stats .stat-item:nth-child(2) .number { color: #28a745; }
                .print-stats .stat-item:nth-child(3) .number { color: #17a2b8; }
                .print-stats .stat-item:nth-child(4) .number { color: #ffc107; }
                
                table {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 13px;
                    margin-top: 10px;
                }
                table thead {
                    background: #0f172a;
                    color: white;
                }
                table thead th {
                    padding: 12px 15px;
                    text-align: center;
                    font-weight: 600;
                    font-size: 13px;
                    border: 1px solid #1e293b;
                }
                table tbody td {
                    padding: 10px 15px;
                    text-align: center;
                    border: 1px solid #e2e8f0;
                    vertical-align: middle;
                }
                table tbody tr:nth-child(even) {
                    background: #f8fafc;
                }
                table tbody tr:hover {
                    background: #eef2ff;
                }
                .barcode-col {
                    font-family: 'Courier New', monospace;
                    font-size: 12px;
                    color: #0d6efd;
                }
                .print-footer {
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 1px solid #e2e8f0;
                    text-align: center;
                    font-size: 13px;
                    color: #94a3b8;
                }
                .no-print { display: none; }
                
                @media print {
                    body { padding: 0.5cm; }
                    .no-print { display: none !important; }
                    table thead { background: #0f172a !important; color: white !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    table tbody tr:nth-child(even) { background: #f8fafc !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .print-stats .stat-item { background: #f8fafc !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .container-info { background: #f8fafc !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .print-footer { position: fixed; bottom: 0; width: 100%; background: white; }
                }
                
                @page {
                    margin: 0.7cm;
                    size: A4 landscape;
                }
            </style>
        </head>
        <body>
            <div class="print-container">
                <div class="print-header">
                    <h1>📦 محتويات الحاوية</h1>
                    <p class="subtitle">${containerName}</p>
                    <p class="print-date">📅 تاريخ الطباعة: ${new Date().toLocaleDateString('ar-SA')} - ${new Date().toLocaleTimeString('ar-SA')}</p>
                </div>
                
                <div class="container-info">
                    <div class="info-item">
                        <div class="label">📦 اسم الحاوية</div>
                        <div class="value">${containerName}</div>
                    </div>
                    <div class="info-item">
                        <div class="label">🏗️ المشروع</div>
                        <div class="value">${projectName}</div>
                    </div>
                    <div class="info-item">
                        <div class="label">📍 الموقع</div>
                        <div class="value">${locationDetails}</div>
                    </div>
                </div>
                
                <div class="print-stats">
                    <div class="stat-item">
                        <div class="number">${totalItems}</div>
                        <div class="label">📦 إجمالي العناصر</div>
                    </div>
                    <div class="stat-item">
                        <div class="number">${totalValue}</div>
                        <div class="label">💰 القيمة الإجمالية</div>
                    </div>
                    <div class="stat-item">
                        <div class="number">${activeItems}</div>
                        <div class="label">✅ العناصر النشطة</div>
                    </div>
                    <div class="stat-item">
                        <div class="number">${maintenanceItems}</div>
                        <div class="label">🔧 بحاجة صيانة</div>
                    </div>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المحتوى</th>
                            <th>الفئة</th>
                            <th>الوصف</th>
                            <th>الباركود</th>
                            <th>تاريخ الإضافة</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${tableRows || '<tr><td colspan="6" style="text-align: center; padding: 30px; color: #94a3b8;">لا توجد بيانات للعرض</td></tr>'}
                    </tbody>
                </table>
                
                <div style="margin-top: 15px; font-size: 12px; color: #94a3b8; text-align: left;">
                    إجمالي العناصر: ${totalItems} | العناصر المعروضة: ${rows.length}
                </div>
                
                <div class="print-footer">
                    تمت الطباعة بواسطة نظام إدارة الحاويات &copy; ${new Date().getFullYear()}
                </div>
                
                <div class="no-print" style="text-align: center; margin-top: 25px; padding: 20px; background: #f1f5f9; border-radius: 10px;">
                    <p style="margin-bottom: 12px; color: #475569; font-size: 16px;">
                        🖨️ تم فتح نافذة الطباعة
                    </p>
                    <button onclick="window.print()" style="padding: 12px 40px; background: #0d6efd; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; margin: 0 8px;">
                        🖨️ طباعة
                    </button>
                    <button onclick="window.close()" style="padding: 12px 40px; background: #6c757d; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; margin: 0 8px;">
                        ✖ إغلاق
                    </button>
                </div>
                
                <script>
                    window.onload = function() {
                        setTimeout(function() {
                            window.print();
                        }, 1000);
                    };
                    window.onafterprint = function() {
                        setTimeout(function() {
                            window.close();
                        }, 1500);
                    };
                <\/script>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
}

// =============================================
// ✅ البحث في الجدول
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    // البحث في جدول النسخ
    const duplicateSearch = document.createElement('input');
    duplicateSearch.type = 'text';
    duplicateSearch.className = 'form-control mb-3';
    duplicateSearch.placeholder = 'ابحث عن عنصر لنسخه...';
    
    const duplicateTable = document.getElementById('duplicateTable');
    if (duplicateTable) {
        duplicateTable.parentNode.insertBefore(duplicateSearch, duplicateTable);
        duplicateSearch.addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const rows = duplicateTable.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchText) ? '' : 'none';
            });
        });
    }
    
    // البحث في الجدول الرئيسي
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchText = this.value.toLowerCase();
        const rows = document.querySelectorAll('#contentsTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchText) ? '' : 'none';
        });
    });
});

// =============================================
// ✅ تأكيد الحذف
// =============================================
function confirmDelete(contentId, contentName) {
    document.getElementById('contentName').textContent = contentName;
    const urlTemplate = @json(route('containers.contents.destroy', [$container, 'CONTENT_ID']));
    document.getElementById('deleteForm').action = urlTemplate.replace('CONTENT_ID', contentId);
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// =============================================
// ✅ فرز الجدول
// =============================================
let sortDirection = true;
function sortTable(column) {
    const table = document.getElementById('contentsTable');
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    rows.sort((a, b) => {
        const aText = a.cells[column].textContent.trim();
        const bText = b.cells[column].textContent.trim();
        if (column === 3 || column === 5) {
            const aNum = parseFloat(aText.replace(/[^\d.]/g, '')) || 0;
            const bNum = parseFloat(bText.replace(/[^\d.]/g, '')) || 0;
            return sortDirection ? aNum - bNum : bNum - aNum;
        } else {
            return sortDirection ? aText.localeCompare(bText) : bText.localeCompare(aText);
        }
    });
    rows.forEach(row => tbody.appendChild(row));
    sortDirection = !sortDirection;
}

document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('contentsTable');
    if (table) {
        const headers = table.querySelectorAll('th');
        headers.forEach((header, index) => {
            if (index !== headers.length - 1) {
                header.style.cursor = 'pointer';
                header.addEventListener('click', () => sortTable(index));
            }
        });
    }
});
</script>

<style>
/* ============================================= */
/* ✅ رأس الصفحة - خلفية سوداء */
/* ============================================= */
.page-header-modern {
    background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%);
    border-radius: 1.5rem;
    padding: 2rem 2rem;
    box-shadow: 0 20px 40px -12px rgba(0,0,0,0.5);
    position: relative;
    overflow: hidden;
}

.page-header-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #4facfe);
    background-size: 300% 100%;
    animation: gradientMove 4s ease infinite;
}

@keyframes gradientMove {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.breadcrumb-modern {
    background: transparent;
    padding: 0;
    margin-bottom: 0.75rem;
}

.breadcrumb-modern .breadcrumb-item {
    color: rgba(255,255,255,0.6);
}

.breadcrumb-modern .breadcrumb-item a {
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    transition: color 0.2s;
}

.breadcrumb-modern .breadcrumb-item a:hover {
    color: #ffffff;
}

.breadcrumb-modern .breadcrumb-item.active {
    color: #ffffff;
}

.breadcrumb-modern .breadcrumb-item::before {
    color: rgba(255,255,255,0.3);
}

.header-title-wrapper {
    display: flex;
    align-items: center;
    gap: 1.25rem;
}

.header-icon {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.1);
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: #667eea;
    border: 1px solid rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
}

.btn-group-modern {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: flex-end;
}

.btn-primary-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 0.6rem 1.5rem;
    border-radius: 2rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-primary-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    color: white;
}

.btn-success-gradient {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    border: none;
    color: white;
    padding: 0.6rem 1.5rem;
    border-radius: 2rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-success-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(17, 153, 142, 0.4);
    color: white;
}

.btn-outline-light {
    border: 1px solid rgba(255,255,255,0.3);
    color: rgba(255,255,255,0.8);
    padding: 0.6rem 1.5rem;
    border-radius: 2rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-light:hover {
    background: rgba(255,255,255,0.1);
    color: white;
    border-color: rgba(255,255,255,0.5);
}

/* ============================================= */
/* ✅ بطاقات الإحصائيات */
/* ============================================= */
.stat-card {
    background: white;
    border-radius: 1rem;
    padding: 1.25rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.04);
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: white;
}

.bg-primary-gradient .stat-icon { background: linear-gradient(135deg, #667eea, #764ba2); }
.bg-success-gradient .stat-icon { background: linear-gradient(135deg, #11998e, #38ef7d); }
.bg-info-gradient .stat-icon { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.bg-warning-gradient .stat-icon { background: linear-gradient(135deg, #f093fb, #f5576c); }

.stat-info .stat-label {
    font-size: 0.75rem;
    color: #64748b;
    margin-bottom: 0.25rem;
}

.stat-info .stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.bg-primary-gradient .stat-number { color: #667eea; }
.bg-success-gradient .stat-number { color: #11998e; }
.bg-info-gradient .stat-number { color: #4facfe; }
.bg-warning-gradient .stat-number { color: #f5576c; }

/* ============================================= */
/* ✅ أدوات البحث */
/* ============================================= */
.card-tools {
    background: white;
    border-radius: 1rem;
    padding: 1rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
}

.tools-left {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.tools-right {
    display: flex;
    align-items: center;
}

.search-wrapper {
    position: relative;
}

.search-wrapper .search-icon {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
}

.search-wrapper .search-input {
    padding: 0.6rem 2.5rem 0.6rem 1rem;
    border: 1px solid #e2e8f0;
    border-radius: 2rem;
    font-size: 0.9rem;
    outline: none;
    transition: all 0.3s ease;
    min-width: 250px;
}

.search-wrapper .search-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
}

/* ============================================= */
/* ✅ جدول المحتويات */
/* ============================================= */
.card-table {
    background: white;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
}

.card-table-header {
    padding: 1rem 1.5rem;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.card-table-body {
    padding: 0;
}

.table-modern {
    margin-bottom: 0;
}

.table-modern thead th {
    background: #f8fafc;
    color: #475569;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 0.8rem 1rem;
    border-bottom: 2px solid #e2e8f0;
}

.table-modern tbody td {
    padding: 0.8rem 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
}

.table-modern tbody tr:hover {
    background: #f8fafc;
}

/* ============================================= */
/* ✅ الصورة المصغرة في الجدول */
/* ============================================= */
.content-thumbnail {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 0.5rem;
    border: 2px solid #e2e8f0;
    flex-shrink: 0;
    background: #f8fafc;
    transition: all 0.3s ease;
}

.content-thumbnail:hover {
    transform: scale(1.1);
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.content-cell {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.content-icon {
    width: 45px;
    height: 45px;
    background: #eef2ff;
    border-radius: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
    font-size: 18px;
    flex-shrink: 0;
    border: 2px solid #e2e8f0;
}

.content-info h6 {
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 0;
}

.content-info small {
    font-size: 0.7rem;
    color: #64748b;
}

.barcode-cell {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.barcode-code {
    font-family: 'Courier New', monospace;
    font-size: 0.75rem;
    color: #475569;
    background: #f1f5f9;
    padding: 0.2rem 0.6rem;
    border-radius: 0.25rem;
}

.btn-barcode-sm {
    width: 30px;
    height: 30px;
    border: none;
    background: #eef2ff;
    color: #667eea;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-barcode-sm:hover {
    background: #667eea;
    color: white;
    transform: scale(1.05);
}

.description-cell {
    max-width: 200px;
}

.description-text {
    font-size: 0.85rem;
    color: #475569;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.date-cell {
    font-size: 0.85rem;
    color: #475569;
}

.date-cell small {
    font-size: 0.65rem;
}

/* ============================================= */
/* ✅ أزرار الإجراءات */
/* ============================================= */
.btn-group-actions {
    display: flex;
    gap: 0.25rem;
}

.btn-action {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 14px;
}

.btn-view {
    background: #dbeafe;
    color: #2563eb;
}

.btn-view:hover {
    background: #2563eb;
    color: white;
}

.btn-edit {
    background: #fef3c7;
    color: #d97706;
}

.btn-edit:hover {
    background: #d97706;
    color: white;
}

.btn-history {
    background: #dbeafe;
    color: #2563eb;
}

.btn-history:hover {
    background: #2563eb;
    color: white;
}

.btn-delete {
    background: #fee2e2;
    color: #dc2626;
}

.btn-delete:hover {
    background: #dc2626;
    color: white;
}

.badge-category {
    background: #eef2ff;
    color: #667eea;
    font-weight: 500;
    padding: 0.35rem 0.8rem;
}

.badge-secondary {
    background: #f1f5f9;
    color: #64748b;
}

/* ============================================= */
/* ✅ تفاصيل المحتوى في مودال العرض */
/* ============================================= */
.detail-card {
    background: #f8fafc;
    padding: 1rem;
    border-radius: 0.75rem;
    border: 1px solid #e2e8f0;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 0.4rem 0;
    border-bottom: 1px solid #eef2ff;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-label {
    color: #64748b;
    font-size: 0.85rem;
}

.detail-value {
    font-weight: 500;
    font-size: 0.9rem;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

/* ============================================================ */
/* ✅ تصميم الطباعة */
/* ============================================================ */
.table-modern thead {
    display: table-header-group !important;
}

.table-modern thead th {
    background-color: #0a0a1a !important;
    color: #ffffff !important;
}

@media print {
    .page-header-modern,
    .stat-card,
    .card-tools,
    .btn-group-actions,
    .btn-barcode-sm,
    .btn-action,
    .btn-group-modern {
        display: none !important;
    }
    
    .card-table {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    
    .table-modern thead th {
        background-color: #0a0a1a !important;
        color: #ffffff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    .table-modern tbody tr:nth-child(even) {
        background-color: #f8fafc !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    .badge-category {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>
@endsection