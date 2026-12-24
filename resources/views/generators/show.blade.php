@extends('layouts.app')

@section('title', 'تفاصيل المولد: ' . $generator->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 col-md-10 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark position-relative">
                    <a href="{{ route('generators.index') }}" class="btn btn-outline-light position-absolute start-0 ms-3">
                        🔙 العودة
                    </a>
                    <h4 class="mb-0">⚡ تفاصيل المولد: {{ $generator->name }}</h4>
                </div>
                <div class="card-body">
                    
                    <!-- الصور -->
                    @if($generator->images->count() > 0)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div id="generatorImages" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    @foreach($generator->images as $index => $image)
                                        <div class="carousel-item {{ $image->is_primary ? 'active' : '' }}">
                                            <img src="{{ asset('public/storage/' . $image->image_path) }}" 
                                                 class="d-block w-100 rounded" 
                                                 alt="صورة المولد {{ $generator->name }}" 
                                                 style="height: 400px; width: 100%; object-fit: cover;"> <!-- حجم ثابت -->
                                            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                                                <h5>صورة {{ $loop->iteration }}</h5>
                                                <p>{{ $image->description ?? 'بدون وصف' }}</p>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                                @if($generator->images->count() > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#generatorImages" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">السابق</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#generatorImages" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">التالي</span>
                                </button>
                                @endif
                            </div>
                            
                            <!-- معرض الصور المصغرة -->
                            <div class="row mt-3">
                                @foreach($generator->images as $image)
                                <div class="col-2 mb-2">
                                    <img src="{{ $image->image_url }}" 
                                         class="img-thumbnail {{ $image->is_primary ? 'border-primary' : '' }}"
                                         style="cursor: pointer; height: 60px; object-fit: cover;"
                                         onclick="showImage({{ $loop->index }})"
                                         data-bs-toggle="tooltip" 
                                         title="{{ $image->is_primary ? 'الصورة الأساسية' : 'صورة' }}">
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- معلومات المولد -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">📋 المعلومات الأساسية</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">الكود:</th>
                                            <td><strong>{{ $generator->code }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>الاسم:</th>
                                            <td>{{ $generator->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>المشروع:</th>
                                            <td>{{ $generator->project->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>النوع:</th>
                                            <td>{{ $generator->type ?? '---' }}</td>
                                        </tr>
                                        <tr>
                                            <th>بلد الصنع:</th>
                                            <td>{{ $generator->manufacturer_country ?? '---' }}</td>
                                        </tr>
                                        <tr>
                                            <th>اللون:</th>
                                            <td>{{ $generator->color ?? '---' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0">🔧 المواصفات الفنية</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">القدرة:</th>
                                            <td>{{ number_format($generator->power_kw, 2) }} كيلووات</td>
                                        </tr>
                                        <tr>
                                            <th>نوع الوقود:</th>
                                            <td>
                                                <span class="badge bg-{{ $generator->fuel_type == 'ديزل' ? 'primary' : ($generator->fuel_type == 'بنزين' ? 'danger' : ($generator->fuel_type == 'غاز' ? 'success' : 'info')) }}">
                                                    {{ $generator->fuel_type }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>الرقم التسلسلي:</th>
                                            <td>{{ $generator->serial_number ?? '---' }}</td>
                                        </tr>
                                        <tr>
                                            <th>رقم الشاسيه:</th>
                                            <td>{{ $generator->chassis_number ?? '---' }}</td>
                                        </tr>
                                        <tr>
                                            <th>الخزان:</th>
                                            <td>
                                                @if($generator->has_tank)
                                                    نعم ({{ number_format($generator->tank_capacity) }} لتر)
                                                @else
                                                    لا
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>الموقع:</th>
                                            <td>{{ $generator->location }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- المعلومات الإضافية -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-warning text-white">
                                    <h6 class="mb-0">⏰ ساعات العمل</h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <div class="row">
                                            <div class="col-6">
                                                <h3 class="text-primary">{{ number_format($generator->working_hours, 1) }}</h3>
                                                <small>ساعة إجمالية</small>
                                            </div>
                                            <div class="col-6">
                                                <h3 class="text-success">{{ number_format($generator->monthly_hours, 1) }}</h3>
                                                <small>ساعة شهرية</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-danger text-white">
                                    <h6 class="mb-0">📅 المواعيد الهامة</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">تاريخ الشراء:</th>
                                            <td>{{ $generator->purchase_date ? $generator->purchase_date->format('Y-m-d') : '---' }}</td>
                                        </tr>
                                        <tr>
                                            <th>انتهاء الضمان:</th>
                                            <td>
                                                @if($generator->warranty_expiry)
                                                    @if($generator->warranty_expiry->isPast())
                                                        <span class="text-danger">
                                                            منتهي ({{ $generator->warranty_expiry->format('Y-m-d') }})
                                                        </span>
                                                    @else
                                                        <span class="text-success">
                                                            {{ $generator->warranty_expiry->format('Y-m-d') }}
                                                        </span>
                                                    @endif
                                                @else
                                                    ---
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>آخر صيانة:</th>
                                            <td>{{ $generator->last_maintenance ? $generator->last_maintenance->format('Y-m-d') : '---' }}</td>
                                        </tr>
                                        <tr>
                                            <th>الصيانة القادمة:</th>
                                            <td>
                                                @if($generator->next_maintenance)
                                                    @if($generator->next_maintenance->isPast())
                                                        <span class="text-danger">
                                                            متأخرة ({{ $generator->next_maintenance->format('Y-m-d') }})
                                                        </span>
                                                    @elseif($generator->next_maintenance->diffInDays(now(), true) <= 7)
                                                        <span class="text-warning">
                                                            قريب ({{ $generator->next_maintenance->format('Y-m-d') }})
                                                        </span>
                                                    @else
                                                        <span class="text-success">
                                                            {{ $generator->next_maintenance->format('Y-m-d') }}
                                                        </span>
                                                    @endif
                                                @else
                                                    ---
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- الحالة والملاحظات -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-dark text-white">
                                    <h6 class="mb-0">🔄 الحالة</h6>
                                </div>
                                <div class="card-body text-center">
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <h5>الحالة التشغيلية</h5>
                                            <span class="badge bg-{{ $generator->status == 'نشط' ? 'success' : ($generator->status == 'تحت الصيانة' ? 'warning' : 'danger') }} fs-6">
                                                {{ $generator->status }}
                                            </span>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <h5>الحالة الفنية</h5>
                                            <span class="badge bg-{{ $generator->condition == 'جيد' ? 'success' : ($generator->condition == 'مقبول' ? 'info' : ($generator->condition == 'يحتاج صيانة' ? 'warning' : 'danger')) }} fs-6">
                                                {{ $generator->condition }}
                                            </span>
                                        </div>
                                        <div class="col-12">
                                            <h5>الحالة العامة</h5>
                                            <span class="badge bg-{{ $generator->is_active ? 'success' : 'danger' }} fs-6">
                                                {{ $generator->is_active ? 'نشط' : 'غير نشط' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-secondary text-white">
                                    <h6 class="mb-0">📝 الملاحظات</h6>
                                </div>
                                <div class="card-body">
                                    @if($generator->notes)
                                        <p>{{ $generator->notes }}</p>
                                    @else
                                        <p class="text-muted text-center">لا توجد ملاحظات</p>
                                    @endif
                                    <hr>
                                    <small class="text-muted">
                                        <i class="fas fa-user"></i> أضيف بواسطة: {{ $generator->createdBy->name ?? 'غير معروف' }}<br>
                                        <i class="fas fa-clock"></i> تاريخ الإضافة: {{ $generator->created_at->format('Y-m-d H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- أزرار الإجراءات -->
                    <div class="text-center mt-4">
                        <div class="btn-group" role="group">
                            <a href="{{ route('generators.index') }}" class="btn btn-secondary">
                                🔙 العودة للقائمة
                            </a>
                            @can('تعديل مولد')
                            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editGeneratorModal">
                                ✏️ تعديل
                            </button>
                            @endcan
                            @can('حذف مولد')
                            <form action="{{ route('generators.destroy', $generator->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('هل أنت متأكد من حذف المولد {{ $generator->name }}؟')">
                                    🗑️ حذف
                                </button>
                            </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- مودال التعديل - يتم تضمينه في صفحة العرض -->
@if(isset($generator))
<div class="modal fade" id="editGeneratorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">✏️ تعديل المولد: {{ $generator->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('generators.update', $generator->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <!-- نفس محتوى مودال التعديل الموجود في index.blade.php -->
                    <!-- يمكنك نسخ نفس المحتوى هنا -->
                    
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<style>
    .carousel-item img {
        max-height: 400px;
        object-fit: contain;
        background-color: #f8f9fa;
    }
    .carousel-caption {
        bottom: 20px;
        left: 10%;
        right: 10%;
    }
    .card-header h6 {
        font-weight: bold;
    }
    .table-sm th {
        font-weight: 600;
    }
</style>

<script>
    // عرض صورة محددة في الكاروسيل
    function showImage(index) {
        const carousel = new bootstrap.Carousel(document.getElementById('generatorImages'));
        carousel.to(index);
    }

    // تهيئة التلميحات
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection