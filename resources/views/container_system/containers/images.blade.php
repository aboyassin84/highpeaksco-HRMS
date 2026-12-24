@extends('layouts.app')

@section('title', 'صور الحاوية - ' . $container->name)

@section('content')
<div class="container-fluid py-4">
    {{-- رأس الصفحة المحسن --}}
    <div class="page-header bg-white rounded-4 shadow-sm mb-4 p-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('containers.index') }}" class="text-decoration-none">الحاويات</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('containers.show', $container) }}" class="text-decoration-none">{{ $container->name }}</a></li>
                        <li class="breadcrumb-item active text-primary">الصور</li>
                    </ol>
                </nav>
                <h2 class="h3 mb-1 fw-bold">
                    <i class="fas fa-images text-primary me-2"></i>
                    معرض الصور
                </h2>
                <p class="text-muted mb-0">
                    <i class="fas fa-camera me-1"></i> إدارة صور الحاوية 
                    <strong class="text-primary">{{ $container->name }}</strong> 
                    <span class="badge bg-primary ms-2">{{ $images->count() }} صورة</span>
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('containers.show', $container) }}" class="btn btn-outline-secondary btn-lg px-4">
                    <i class="fas fa-arrow-right me-2"></i>عودة للتفاصيل
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- قسم رفع الصور - تصميم محسن --}}
        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden sticky-top" style="top: 20px;">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-cloud-upload-alt me-2"></i>
                        رفع صورة جديدة
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form id="uploadForm" enctype="multipart/form-data">
                        @csrf
                        
                        {{-- منطقة رفع الصورة --}}
                        <div class="upload-area mb-4" id="dropZone">
                            <input type="file" name="image" id="imageInput" class="d-none" accept="image/*" required>
                            <div class="text-center py-4">
                                <i class="fas fa-cloud-upload-alt fa-4x text-muted mb-3"></i>
                                <p class="mb-2">اسحب وأفلت الصورة هنا أو</p>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('imageInput').click()">
                                    <i class="fas fa-folder-open me-1"></i> اختر ملف
                                </button>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-info-circle me-1"></i> JPG, PNG, GIF, WEBP | حد أقصى 5MB
                                </small>
                            </div>
                        </div>
                        
                        {{-- معاينة الصورة --}}
                        <div id="imagePreview" class="text-center mb-4" style="display: none;">
                            <div class="position-relative d-inline-block">
                                <img id="preview" src="" class="img-fluid rounded-3 shadow-sm" style="max-height: 150px;">
                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle" onclick="clearPreview()" style="transform: translate(50%, -50%);">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        
                        {{-- تفاصيل الصورة --}}
                        <div class="mb-3">
                            <label class="form-label fw-medium">
                                <i class="fas fa-heading text-primary me-1"></i>عنوان الصورة
                            </label>
                            <input type="text" name="title" class="form-control" placeholder="مثال: الواجهة الأمامية">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-medium">
                                <i class="fas fa-tag text-primary me-1"></i>نوع الصورة
                            </label>
                            <select name="type" class="form-select">
                                <option value="general">📷 عام</option>
                                <option value="front">🏠 واجهة أمامية</option>
                                <option value="back">🔙 واجهة خلفية</option>
                                <option value="side">↔️ جانبية</option>
                                <option value="interior">🪑 داخلية</option>
                                <option value="exterior">🌳 خارجية</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-medium">
                                <i class="fas fa-align-left text-primary me-1"></i>وصف الصورة
                            </label>
                            <textarea name="description" class="form-control" rows="2" placeholder="وصف تفصيلي للصورة..."></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="is_primary" id="is_primary" class="form-check-input" value="1">
                                <label class="form-check-label fw-medium" for="is_primary">
                                    <i class="fas fa-star text-warning me-1"></i>تعيين كصورة أساسية
                                </label>
                                <small class="d-block text-muted mt-1">الصورة الأساسية ستظهر كغلاف للحاوية</small>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fas fa-cloud-upload-alt me-2"></i>رفع الصورة
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- معرض الصور - تصميم محسن --}}
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-images text-primary me-2"></i>
                            معرض الصور
                        </h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-secondary" onclick="toggleView()">
                                <i class="fas fa-th-large"></i>
                            </button>
                            <span class="badge bg-primary rounded-pill px-3 py-2">
                                {{ $images->count() }} صورة
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if($images->count() > 0)
                        <div class="row g-4" id="imagesGrid">
                            @foreach($images as $image)
                            <div class="col-md-4 col-sm-6" data-id="{{ $image->id }}">
                                <div class="image-card rounded-4 overflow-hidden shadow-sm">
                                    <div class="position-relative">
                                        <img src="{{ $image->image_url }}" 
                                             alt="{{ $image->title }}" 
                                             class="w-100" 
                                             style="height: 200px; object-fit: cover; cursor: pointer;"
                                             onclick="viewImage('{{ $image->image_url }}', '{{ $image->title }}')">
                                        
                                        {{-- شارة الصورة الأساسية --}}
                                        @if($image->is_primary)
                                        <div class="primary-badge">
                                            <i class="fas fa-crown"></i>
                                            <span>أساسية</span>
                                        </div>
                                        @endif
                                        
                                        {{-- شارة نوع الصورة --}}
                                        <div class="type-badge">
                                            @switch($image->type)
                                                @case('front')
                                                    <i class="fas fa-home"></i> أمامية
                                                    @break
                                                @case('back')
                                                    <i class="fas fa-arrow-left"></i> خلفية
                                                    @break
                                                @case('side')
                                                    <i class="fas fa-arrows-alt-h"></i> جانبية
                                                    @break
                                                @case('interior')
                                                    <i class="fas fa-couch"></i> داخلية
                                                    @break
                                                @case('exterior')
                                                    <i class="fas fa-tree"></i> خارجية
                                                    @break
                                                @default
                                                    <i class="fas fa-image"></i> عام
                                            @endswitch
                                        </div>
                                    </div>
                                    
                                    <div class="card-body p-3">
                                        <h6 class="mb-1 fw-bold">{{ $image->title ?? 'بدون عنوان' }}</h6>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            {{ $image->created_at->diffForHumans() }}
                                        </small>
                                        @if($image->description)
                                        <p class="small text-muted mt-2 mb-0">{{ Str::limit($image->description, 60) }}</p>
                                        @endif
                                    </div>
                                    
                                    <div class="card-footer bg-white border-top-0 p-2 pt-0">
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-outline-info flex-grow-1" onclick="viewImage('{{ $image->image_url }}', '{{ $image->title }}')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="editImage({{ $image->id }}, '{{ $image->title }}', '{{ $image->description }}', '{{ $image->type }}')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @if(!$image->is_primary)
                                            <button class="btn btn-sm btn-outline-warning" onclick="setPrimary({{ $image->id }})" title="تعيين كصورة أساسية">
                                                <i class="fas fa-star"></i>
                                            </button>
                                            @endif
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteImage({{ $image->id }})" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        {{-- حالة عدم وجود صور --}}
                        <div class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-camera fa-5x text-muted mb-4"></i>
                                <h4 class="text-muted">لا توجد صور</h4>
                                <p class="text-muted mb-4">قم برفع صور للحاوية من القسم الأيمن</p>
                                <button class="btn btn-primary" onclick="document.getElementById('imageInput').click()">
                                    <i class="fas fa-cloud-upload-alt me-2"></i>رفع أول صورة
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- مودال عرض الصورة محسن --}}
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0">
                <div class="position-relative">
                    <img id="modalImage" src="" class="img-fluid rounded-4 shadow-lg w-100">
                    <button type="button" class="btn btn-light btn-lg rounded-circle position-absolute top-0 end-0 m-3" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="text-center mt-3">
                    <h5 id="imageModalTitle" class="text-white mb-0"></h5>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- مودال تعديل الصورة محسن --}}
<div class="modal fade" id="editImageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-gradient-primary text-white border-0">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>تعديل بيانات الصورة
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editImageForm">
                <div class="modal-body p-4">
                    <input type="hidden" id="edit_image_id">
                    <div class="mb-3">
                        <label class="form-label fw-medium">عنوان الصورة</label>
                        <input type="text" id="edit_title" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">نوع الصورة</label>
                        <select id="edit_type" class="form-select">
                            <option value="general">📷 عام</option>
                            <option value="front">🏠 واجهة أمامية</option>
                            <option value="back">🔙 واجهة خلفية</option>
                            <option value="side">↔️ جانبية</option>
                            <option value="interior">🪑 داخلية</option>
                            <option value="exterior">🌳 خارجية</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">الوصف</label>
                        <textarea id="edit_description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// معاينة الصورة
document.getElementById('imageInput').addEventListener('change', function(e) {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        }
        reader.readAsDataURL(this.files[0]);
    }
});

function clearPreview() {
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('preview').src = '';
}

// رفع الصورة
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الرفع...';
    
    fetch('{{ route("containers.images.upload", $container) }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) location.reload();
        else alert('خطأ: ' + data.message);
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>رفع الصورة';
    })
    .catch(() => {
        alert('حدث خطأ في الرفع');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>رفع الصورة';
    });
});

// عرض الصورة
function viewImage(url, title) {
    document.getElementById('modalImage').src = url;
    document.getElementById('imageModalTitle').innerText = title || 'صورة الحاوية';
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

// تعديل الصورة
function editImage(id, title, description, type) {
    document.getElementById('edit_image_id').value = id;
    document.getElementById('edit_title').value = title || '';
    document.getElementById('edit_description').value = description || '';
    document.getElementById('edit_type').value = type || 'general';
    new bootstrap.Modal(document.getElementById('editImageModal')).show();
}

// حفظ تعديل الصورة
document.getElementById('editImageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const imageId = document.getElementById('edit_image_id').value;
    
    fetch('{{ route("containers.images.update", [$container, "__ID__"]) }}'.replace('__ID__', imageId), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            title: document.getElementById('edit_title').value,
            description: document.getElementById('edit_description').value,
            type: document.getElementById('edit_type').value,
            _method: 'PUT'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) location.reload();
        else alert('خطأ: ' + data.message);
    });
});

// تعيين صورة أساسية
function setPrimary(imageId) {
    if (confirm('هل تريد تعيين هذه الصورة كصورة أساسية؟')) {
        fetch('{{ route("containers.images.set-primary", [$container, "__ID__"]) }}'.replace('__ID__', imageId), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) location.reload();
            else alert('خطأ: ' + data.message);
        });
    }
}

// حذف الصورة
function deleteImage(imageId) {
    if (!confirm('هل أنت متأكد من حذف هذه الصورة؟')) return;
    
    fetch(`{{ url('/containers/'.$container->id.'/images') }}/${imageId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) location.reload();
        else alert('خطأ: ' + data.message);
    });
}

// السحب والإفلات
const dropZone = document.getElementById('dropZone');
dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('border-primary', 'bg-primary-bg');
});
dropZone.addEventListener('dragleave', () => {
    dropZone.classList.remove('border-primary', 'bg-primary-bg');
});
dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('border-primary', 'bg-primary-bg');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        document.getElementById('imageInput').files = e.dataTransfer.files;
        const event = new Event('change');
        document.getElementById('imageInput').dispatchEvent(event);
    }
});
</script>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.image-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.image-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.15);
}

.primary-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}
.primary-badge i {
    margin-right: 4px;
}

.type-badge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(5px);
    color: white;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
}

.upload-area {
    border: 2px dashed #dee2e6;
    border-radius: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
}
.upload-area:hover {
    border-color: #667eea;
    background: rgba(102, 126, 234, 0.05);
}
.upload-area.border-primary {
    border-color: #667eea;
    background: rgba(102, 126, 234, 0.1);
}

.empty-state {
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-xl {
    max-width: 90%;
}

#modalImage {
    max-height: 85vh;
    object-fit: contain;
}
</style>
@endsection