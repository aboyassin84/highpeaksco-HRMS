@extends('layouts.app')

@section('title', 'تفاصيل الجهاز - ' . $device->name)

@section('content')
<div class="container-fluid py-3">
    <!-- زر العودة -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('devices.index', ['project_id' => $device->project_id]) }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right"></i> العودة للأجهزة
            </a>
        </div>
    </div>

    <div class="row">
        <!-- المعلومات الأساسية -->
        <div class="col-lg-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i> المعلومات الأساسية
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if($device->primaryImage)
                        <img src="{{ asset('public/storage/' . $device->primaryImage->image_path) }}" 
                             class="img-fluid rounded shadow" 
                             style="max-height: 250px; object-fit: contain;"
                             alt="{{ $device->name }}">
                        @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <i class="fas fa-desktop fa-4x text-muted"></i>
                        </div>
                        @endif
                    </div>
                    
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th width="40%"><i class="fas fa-tag"></i> اسم الجهاز:</th>
                            <td>{{ $device->name }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-fingerprint"></i> الرقم التسلسلي:</th>
                            <td><strong class="text-primary">{{ $device->serial_number }}</strong></td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-project-diagram"></i> المشروع:</th>
                            <td>
                                <span class="badge bg-info">
                                    {{ $device->project->name }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-box"></i> النوع:</th>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ $device->type_name }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-barcode"></i> الماركة/الموديل:</th>
                            <td>{{ $device->brand }} - {{ $device->model ?: '--' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-calendar"></i> تاريخ الشراء:</th>
                            <td>{{ $device->purchase_date ? $device->purchase_date->format('Y-m-d') : '--' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-shield-alt"></i> انتهاء الضمان:</th>
                            <td>
                                @if($device->warranty_expiry_date)
                                    @if($device->warranty_expiry_date->isFuture())
                                    <span class="badge bg-success">
                                        {{ $device->warranty_expiry_date->format('Y-m-d') }}
                                    </span>
                                    @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-exclamation-triangle"></i> انتهى
                                        {{ $device->warranty_expiry_date->format('Y-m-d') }}
                                    </span>
                                    @endif
                                @else
                                <span class="text-muted">--</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-user"></i> العهدة الحالية:</th>
                            <td>
                                @if($device->currentEmployee)
                                <div class="d-flex align-items-center">
                                    @if($device->currentEmployee->photo)
                                    <img src="{{ asset('public/storage/' . $device->currentEmployee->photo) }}" 
                                         class="rounded-circle me-2" 
                                         style="width: 30px; height: 30px; object-fit: cover;">
                                    @else
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                         style="width: 30px; height: 30px;">
                                        {{ substr($device->currentEmployee->name, 0, 1) }}
                                    </div>
                                    @endif
                                    <div>
                                        <strong>{{ $device->currentEmployee->name }}</strong><br>
                                        <small class="text-muted">
                                            {{ $device->currentEmployee->department->name ?? 'موظف' }}
                                        </small>
                                    </div>
                                </div>
                                @elseif($device->currentAssignment)
                                <div>
                                    <strong>{{ $device->currentAssignment->holder_name }}</strong>
                                    <span class="badge bg-dark ms-1">خارج الشركة</span><br>
                                    <small class="text-muted">{{ $device->currentAssignment->holder_title }}</small>
                                    @if($device->currentAssignment->assignment_reason)
                                        <br><small class="text-muted">السبب: {{ $device->currentAssignment->assignment_reason }}</small>
                                    @endif
                                </div>
                                @else
                                <span class="text-muted">--</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-flag"></i> الحالة:</th>
                            <td>
                                @if($device->status == 'assigned')
                                <span class="badge bg-success">
                                    <i class="fas fa-user-check"></i> مسلم
                                </span>
                                @elseif($device->status == 'available')
                                <span class="badge bg-info">
                                    <i class="fas fa-box-open"></i> متاح
                                </span>
                                @elseif($device->status == 'maintenance')
                                <span class="badge bg-warning">
                                    <i class="fas fa-tools"></i> تحت الصيانة
                                </span>
                                @endif
                            </td>
                        </tr>
                        <!-- ✅ من قام بالإنشاء -->
                        <tr>
                            <th><i class="fas fa-user-plus text-success"></i> تم الإنشاء بواسطة:</th>
                            <td>
                                @if($device->creator)
                                    <span class="badge bg-success">
                                        <i class="fas fa-user"></i> {{ $device->creator->name }}
                                    </span>
                                    <small class="text-muted d-block">
                                        {{ $device->created_at->format('Y-m-d H:i') }}
                                    </small>
                                @else
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                        </tr>
                        <!-- ✅ آخر من قام بالتعديل -->
                        <tr>
                            <th><i class="fas fa-user-edit text-warning"></i> آخر تعديل بواسطة:</th>
                            <td>
                                @if($device->updater)
                                    <span class="badge bg-warning">
                                        <i class="fas fa-user"></i> {{ $device->updater->name }}
                                    </span>
                                    <small class="text-muted d-block">
                                        {{ $device->updated_at->format('Y-m-d H:i') }}
                                    </small>
                                @else
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                    
                    @if($device->notes)
                    <div class="mt-3 p-2 bg-light rounded">
                        <small class="text-muted"><i class="fas fa-sticky-note"></i> ملاحظات:</small>
                        <p class="mb-0">{{ $device->notes }}</p>
                    </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="d-flex gap-2">
                        @if($device->status == 'assigned')
                        <button type="button" class="btn btn-warning btn-sm w-50" 
                                data-bs-toggle="modal" data-bs-target="#returnModal{{ $device->id }}">
                            <i class="fas fa-undo"></i> تسليم
                        </button>
                        @elseif($device->status == 'available')
                        <button type="button" class="btn btn-success btn-sm w-50" 
                                data-bs-toggle="modal" data-bs-target="#assignModal{{ $device->id }}"
                                onclick="initDeviceAssignSelect2()">
                            <i class="fas fa-user-plus"></i> تعيين الآن
                        </button>
                        @endif
                        <!-- زر التعديل -->
                        <a href="{{ route('devices.edit', $device->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <button type="button" class="btn btn-danger btn-sm w-50" 
                                onclick="confirmDelete({{ $device->id }})">
                            <i class="fas fa-trash"></i> حذف
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- المواصفات الفنية -->
        <div class="col-lg-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-cogs"></i> المواصفات الفنية
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <!-- مواصفات الكمبيوتر -->
                        @if(in_array($device->type, ['laptop', 'desktop', 'all_in_one']))
                        <tr>
                            <th width="40%"><i class="fas fa-microchip"></i> المعالج:</th>
                            <td>{{ $device->processor ?: '--' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-memory"></i> الذاكرة (RAM):</th>
                            <td>{{ $device->ram ?: '--' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-hdd"></i> التخزين:</th>
                            <td>{{ $device->storage ?: '--' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-video"></i> كارت الشاشة:</th>
                            <td>{{ $device->graphics ?: '--' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-desktop"></i> الشاشة:</th>
                            <td>{{ $device->screen ?: '--' }}</td>
                        </tr>
                        @endif
                        
                        <!-- مواصفات الطابعة -->
                        @if($device->type == 'printer')
                        <tr>
                            <th><i class="fas fa-print"></i> نوع الطابعة:</th>
                            <td>
                                @if($device->printer_type == 'laser')
                                <span class="badge bg-primary">ليزر</span>
                                @elseif($device->printer_type == 'inkjet')
                                <span class="badge bg-secondary">حبرية</span>
                                @else
                                <span class="text-muted">--</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-palette"></i> الألوان:</th>
                            <td>
                                @if($device->printer_color == 'color')
                                <span class="badge bg-success">ملونة</span>
                                @elseif($device->printer_color == 'monochrome')
                                <span class="badge bg-dark">أبيض وأسود</span>
                                @else
                                <span class="text-muted">--</span>
                                @endif
                            </td>
                        </tr>
                        @endif

                        <!-- ✅ مواصفات أجهزة المساحة -->
                        @if($device->type == 'surveying')
                        <tr>
                            <th colspan="2" class="bg-success bg-opacity-10">
                                <i class="fas fa-map-marked-alt text-success"></i> مواصفات المساحة
                            </th>
                        </tr>
                        <tr>
                            <th><i class="fas fa-crosshairs"></i> نوع الجهاز:</th>
                            <td>
                                @php
                                    $surveyingTypes = [
                                        'GPS' => 'GPS',
                                        'Total_Station' => 'Total Station',
                                        'Total_Station_robotic' => 'Total Station robotic',
                                        'Level' => 'Level (ميزان)',
                                        'Drone' => 'Drone (طائرة مساحة)',
                                        'Theodolite' => 'Theodolite',
                                        'Laser' => 'جهاز ليزر للمساحة',
                                        'other' => 'أخرى'
                                    ];
                                @endphp
                                {{ $surveyingTypes[$device->surveying_type] ?? $device->surveying_type ?? '--' }}
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-bullseye"></i> الدقة:</th>
                            <td>{{ $device->accuracy ?: '--' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-ruler"></i> المدى:</th>
                            <td>{{ $device->range ?: '--' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-battery-three-quarters"></i> البطارية:</th>
                            <td>{{ $device->battery_life ?: '--' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-tripod"></i> الحامل الثلاثي:</th>
                            <td>{{ $device->has_tripod ? '✅ متوفر' : '❌ غير متوفر' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-cube"></i> المنشور:</th>
                            <td>{{ $device->has_prism ? '✅ متوفر' : '❌ غير متوفر' }}</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-toolbox"></i> الملحقات:</th>
                            <td>{{ $device->accessories ?: '--' }}</td>
                        </tr>
                        @endif
                        
                        <!-- ✅ المواصفات التفصيلية (عنوان + تفصيلة) من JSON -->
                        @php
                            $specsData = [];
                            if ($device->specifications) {
                                if (is_string($device->specifications)) {
                                    $decoded = json_decode($device->specifications, true);
                                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                        $specsData = $decoded;
                                    }
                                } elseif (is_array($device->specifications)) {
                                    $specsData = $device->specifications;
                                }
                            }
                        @endphp

                        @if(!empty($specsData) && is_array($specsData))
                        <tr>
                            <th colspan="2" class="bg-info bg-opacity-10">
                                <i class="fas fa-list-ul text-info"></i> المواصفات التفصيلية
                            </th>
                        </tr>
                        @foreach($specsData as $spec)
                        <tr>
                            <th width="40%">
                                <i class="fas fa-chevron-left text-info me-1"></i>
                                {{ $spec['label'] ?? 'مواصفة' }}
                            </th>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $spec['value'] ?? '--' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </table>
                </div>
                <div class="card-footer">
                    <small class="text-muted">
                        <i class="fas fa-clock"></i> آخر تحديث: {{ $device->updated_at->diffForHumans() }}
                    </small>
                </div>
            </div>
        </div>

        <!-- الصور وسجل التعيينات -->
        <div class="col-lg-4 mb-3">
            <!-- معرض الصور -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-images"></i> معرض الصور
                    </h5>
                    <button type="button" class="btn btn-sm btn-light" 
                            data-bs-toggle="modal" data-bs-target="#uploadImagesModal">
                        <i class="fas fa-plus"></i> إضافة صور
                    </button>
                </div>
                <div class="card-body">
                    @if($images->isEmpty())
                    <div class="text-center py-3">
                        <i class="fas fa-camera fa-3x text-muted mb-3"></i>
                        <p class="text-muted">لا توجد صور للجهاز</p>
                    </div>
                    @else
                    <div class="row g-2">
                        @foreach($images as $image)
                        <div class="col-6">
                            <div class="card border-0 position-relative">
                                <img src="{{ asset('public/storage/' . $image->image_path) }}" 
                                     class="img-fluid rounded" 
                                     style="height: 120px; object-fit: cover;"
                                     alt="صورة الجهاز">
                                
                                @if($image->is_primary)
                                <div class="position-absolute top-0 start-0 m-1">
                                    <span class="badge bg-success">
                                        <i class="fas fa-star"></i> رئيسية
                                    </span>
                                </div>
                                @endif
                                
                                <div class="card-footer p-1 bg-transparent border-0">
                                    <div class="d-flex justify-content-center gap-1">
                                        @if(!$image->is_primary)
                                        <button type="button" 
                                                onclick="setAsPrimary({{ $image->id }})"
                                                class="btn btn-sm btn-outline-success"
                                                title="تحديد كصورة رئيسية">
                                            <i class="fas fa-star"></i>
                                        </button>
                                        @endif
                                        
                                        <button type="button" 
                                                onclick="deleteImage({{ $image->id }})"
                                                class="btn btn-sm btn-outline-danger"
                                                title="حذف الصورة">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- سجل التعيينات -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history"></i> سجل التعيينات
                    </h5>
                    <span class="badge bg-light text-dark">{{ $assignments->count() }}</span>
                </div>
                <div class="card-body p-0">
                    @if($assignments->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-history fa-3x text-muted mb-2"></i>
                        <p class="text-muted mb-0">لا توجد تعيينات سابقة</p>
                    </div>
                    @else
                    <div class="list-group list-group-flush">
                        @foreach($assignments as $assignment)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <div class="d-flex align-items-center gap-2">
                                @if(!$assignment->is_external && $assignment->employee && $assignment->employee->photo)
                                <img src="{{ asset('public/storage/' . $assignment->employee->photo) }}" 
                                     class="rounded-circle" 
                                     style="width: 30px; height: 30px; object-fit: cover;">
                                @else
                                <div class="{{ $assignment->is_external ? 'bg-dark' : 'bg-primary' }} text-white rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 30px; height: 30px; font-size: 12px;">
                                    {{ mb_substr($assignment->holder_name, 0, 1) }}
                                </div>
                                @endif
                                <div>
                                    <div class="fw-bold text-primary" style="font-size: 13px;">
                                        {{ $assignment->holder_name }}
                                        @if($assignment->is_external)
                                            <span class="badge bg-dark">خارج الشركة</span>
                                        @endif
                                    </div>
                                    @if($assignment->is_external)
                                    <div class="text-muted small">
                                        {{ $assignment->holder_title }}
                                        @if($assignment->assignment_reason)
                                            — السبب: {{ $assignment->assignment_reason }}
                                        @endif
                                    </div>
                                    @endif
                                    <div class="text-muted small">
                                        @if($assignment->return_date)
                                        <i class="fas fa-calendar-times"></i> 
                                        {{ $assignment->return_date->format('Y-m-d') }}
                                        <span class="badge bg-secondary ms-1">{{ $assignment->duration }} يوم</span>
                                        @else
                                        <i class="fas fa-calendar-check text-success"></i> 
                                        {{ $assignment->assignment_date->format('Y-m-d') }}
                                        <span class="badge bg-success ms-1">حالياً</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <!-- زر إقرار الاستلام -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-primary" 
                                        onclick="openReceiptPrint({{ $assignment->id }})"
                                        title="طباعة إقرار استلام الجهاز">
                                    <i class="fas fa-file-pdf"></i>
                                </button>
                                
                                <!-- زر إقرار التسليم -->
                                @if(!$assignment->return_date && $device->status == 'assigned')
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-warning" 
                                            onclick="openReturnReceiptPrint({{ $assignment->id }})"
                                            title="طباعة إقرار تسليم الجهاز">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                @endif
                                
                                @if($assignment->notes)
                                <span class="badge bg-light text-dark border" title="{{ $assignment->notes }}">
                                    <i class="fas fa-sticky-note"></i>
                                </span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>     
        </div>
    </div>
</div>

<!-- مودال رفع صور جديدة -->
<div class="modal fade" id="uploadImagesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-upload"></i> رفع صور جديدة
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('devices.upload-images', $device->id) }}" 
                  method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اختر الصور:</label>
                        <input type="file" class="form-control" name="images[]" 
                               multiple accept="image/*" required>
                        <small class="text-muted">يمكنك اختيار أكثر من صورة (الحد الأقصى: 10 صور)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> إلغاء
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload"></i> رفع الصور
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- مودال التسليم -->
<div class="modal fade" id="returnModal{{ $device->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">
                    <i class="fas fa-undo"></i> تسليم الجهاز
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('devices.return', $device->id) }}" method="POST" id="returnForm{{ $device->id }}">
                @csrf
                <div class="modal-body">
                    <p>
                        <strong>الجهاز:</strong> {{ $device->name }}<br>
                        <strong>الرقم التسلسلي:</strong> {{ $device->serial_number }}<br>
                        <strong>العهدة على:</strong> {{ $device->holder_name ?? '--' }}<br>
                        <strong>تاريخ الاستلام:</strong> 
                        @if($device->currentAssignment)
                            {{ $device->currentAssignment->assignment_date->format('Y-m-d') }}
                        @else
                            --
                        @endif
                    </p>
                    <div class="mb-3">
                        <label class="form-label">تاريخ التسليم:</label>
                        @php
                            $minReturnDate = $device->currentAssignment
                                ? $device->currentAssignment->assignment_date->copy()->addDay()->format('Y-m-d')
                                : now()->format('Y-m-d');
                        @endphp
                        <input type="date" class="form-control" name="return_date" 
                               id="returnDate{{ $device->id }}"
                               value="{{ now()->format('Y-m-d') }}" 
                               min="{{ $minReturnDate }}" 
                               required>
                        <small class="text-muted">يجب أن يكون التاريخ بعد تاريخ الاستلام ({{ $minReturnDate }})</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظات:</label>
                        <textarea class="form-control" name="notes" rows="2" 
                                  placeholder="سبب التسليم..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> إلغاء
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-check"></i> تأكيد التسليم
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- مودال التعيين -->
@if($device->status == 'available')
<div class="modal fade assign-custody-modal" id="assignModal{{ $device->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="assign-modal-heading">
                    <span class="assign-modal-icon"><i class="fas fa-handshake"></i></span>
                    <div>
                        <h5 class="modal-title mb-0">تسليم الجهاز كعهدة</h5>
                        <small>حدد المستلم ثم أكّد التسليم</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('devices.assign', $device->id) }}" method="POST" id="assignForm{{ $device->id }}">
                @csrf
                <div class="modal-body">
                    <div class="assign-device-facts">
                        <div>
                            <span>الجهاز</span>
                            <strong>{{ $device->name }}</strong>
                        </div>
                        <div>
                            <span>الرقم التسلسلي</span>
                            <strong>{{ $device->serial_number }}</strong>
                        </div>
                        <div>
                            <span>المشروع</span>
                            <strong>{{ $device->project->name }}</strong>
                        </div>
                    </div>

                    <p class="assign-section-label">نوع المستلم</p>
                    <div class="assign-type-grid">
                        <label class="assign-type-card">
                            <input class="assignee-type-input" type="radio" name="assignee_type" value="employee" checked>
                            <i class="fas fa-id-badge"></i>
                            <strong>موظف بالشركة</strong>
                            <small>عهدة داخلية على ملف الموظف</small>
                        </label>
                        <label class="assign-type-card">
                            <input class="assignee-type-input" type="radio" name="assignee_type" value="external">
                            <i class="fas fa-user-tie"></i>
                            <strong>شخص من خارج الشركة</strong>
                            <small>اسم وصفة وسبب التسليم</small>
                        </label>
                    </div>

                    <div class="mb-3 assign-employee-fields">
                        <label class="form-label">اختر الموظف</label>
                        <select class="form-control select2-employee" name="employee_id" id="employeeSelect{{ $device->id }}" required>
                            <option value="">اختر الموظف</option>
                            @php
                                $projectEmployees = $device->project 
                                    ? $device->project->employees()->where('is_active', true)->get()
                                    : collect();
                            @endphp
                            @foreach($projectEmployees as $employee)
                            <option value="{{ $employee->id }}">
                                {{ $employee->name }}
                                @if($employee->job_number) — {{ $employee->job_number }} @endif
                                — {{ $employee->job_title ?: ($employee->department->name ?? '') }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="assign-external-fields d-none">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">اسم المستلم</label>
                                <input type="text" class="form-control" name="external_name" maxlength="255" placeholder="الاسم الرباعي">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">الصفة</label>
                                <input type="text" class="form-control" name="external_title" maxlength="255" placeholder="استشاري / مقاول / زائر">
                            </div>
                            <div class="col-12">
                                <label class="form-label">سبب التسليم</label>
                                <textarea class="form-control" name="assignment_reason" rows="2" placeholder="سبب تسليم الجهاز كعهدة"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-5">
                            <label class="form-label">تاريخ التعيين</label>
                            <input type="date" class="form-control" name="assignment_date" 
                                   id="assignmentDate{{ $device->id }}"
                                   value="{{ now()->format('Y-m-d') }}" 
                                   max="{{ now()->format('Y-m-d') }}" 
                                   required>
                            <small class="text-muted">اليوم أو قبله</small>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">ملاحظات</label>
                            <textarea class="form-control" name="notes" rows="2" placeholder="ملاحظات إضافية (اختياري)"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> إلغاء
                    </button>
                    <button type="submit" class="btn assign-confirm-btn">
                        <i class="fas fa-check"></i> تأكيد التسليم
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- نموذج حذف مخفي -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function deleteImage(imageId) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: "لن تتمكن من استعادة هذه الصورة!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، احذفها!',
        cancelButtonText: 'إلغاء',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'جاري الحذف...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const url = '{{ route("devices.images.delete", ["device" => ":deviceId", "image" => ":imageId"]) }}'
                .replace(':deviceId', {{ $device->id }})
                .replace(':imageId', 'IMAGE_ID_PLACEHOLDER')
                .replace('IMAGE_ID_PLACEHOLDER', imageId);

            fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    _token: '{{ csrf_token() }}',
                    _method: 'DELETE'
                })
            })
            .then(response => {
                if (!response.ok) {
                    if (response.status === 403) {
                        throw new Error('CSRF Token غير صالح أو مفقود');
                    }
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                Swal.close();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم الحذف',
                        text: data.success,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else if (data.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: data.error
                    });
                }
            })
            .catch(error => {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    html: '<div style="text-align: right; direction: rtl;">' +
                          '<p><strong>فشل في حذف الصورة</strong></p>' +
                          '<p>' + error.message + '</p>' +
                          '</div>'
                });
            });
        }
    });
}

function setAsPrimary(imageId) {
    Swal.fire({
        title: 'تحديد كصورة رئيسية',
        text: "هل تريد تحديد هذه الصورة كصورة رئيسية للجهاز؟",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'نعم، حددها',
        cancelButtonText: 'إلغاء',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'جاري التحديث...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const url = '{{ route("devices.images.set-primary", [$device->id, "imageId"]) }}'.replace('imageId', imageId);
            
            $.ajax({
                url: url,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'تم التحديث',
                            text: response.success,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else if (response.error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: response.error
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ أثناء تحديث الصورة'
                    });
                }
            });
        }
    });
}

function confirmDelete(deviceId) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: "سيتم حذف الجهاز وجميع صوره وسجلات التعيين المرتبطة به!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، احذف!',
        cancelButtonText: 'إلغاء',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const url = '{{ route("devices.destroy", ":id") }}'.replace(':id', deviceId);
            
            Swal.fire({
                title: 'جاري الحذف...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    _method: 'DELETE'
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم الحذف',
                        text: response.success || 'تم حذف الجهاز بنجاح',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            location.reload();
                        }
                    });
                },
                error: function(xhr) {
                    Swal.close();
                    let errorMessage = 'حدث خطأ أثناء حذف الجهاز';
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMessage = xhr.responseJSON.error;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: errorMessage
                    });
                }
            });
        }
    });
}

function openReceiptPrint(assignmentId) {
    var url = '{{ route("devices.receipt.print", ["device" => $device->id, "assignment" => ":assignmentId"]) }}';
    url = url.replace(':assignmentId', assignmentId);
    window.open(url, '_blank', 'width=900,height=800,scrollbars=yes');
}

function openReturnReceiptPrint(assignmentId) {
    if (!assignmentId || assignmentId == 0) {
        Swal.fire({
            icon: 'error',
            title: 'خطأ',
            text: 'لا يوجد تعيين نشط للجهاز'
        });
        return;
    }
    var url = '{{ route("devices.return-receipt.print", ["device" => $device->id, "assignment" => ":assignmentId"]) }}';
    url = url.replace(':assignmentId', assignmentId);
    window.open(url, '_blank', 'width=900,height=800,scrollbars=yes');
}
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--bootstrap-5 .select2-selection--single {
        height: calc(1.5em + 0.75rem + 2px);
        padding: 0.375rem 0.75rem;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        padding: 0;
    }
    .assign-custody-modal .modal-content {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 28px 80px rgba(10, 47, 82, 0.28);
    }
    .assign-custody-modal .modal-header {
        background: linear-gradient(135deg, #0a2f52 0%, #163a72 55%, #1d4e89 100%);
        color: #fff;
        border: 0;
        padding: 18px 22px;
        align-items: center;
    }
    .assign-modal-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .assign-modal-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: linear-gradient(180deg, #f5d78a, #d4a856);
        color: #1a1406;
        font-size: 18px;
    }
    .assign-custody-modal .modal-title { font-weight: 800; }
    .assign-modal-heading small { color: rgba(255,255,255,.72); }
    .assign-custody-modal .modal-body { padding: 22px; background: #f7f9fc; }
    .assign-device-facts {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 18px;
    }
    .assign-device-facts > div {
        background: #fff;
        border: 1px solid #e6edf5;
        border-radius: 12px;
        padding: 10px 12px;
    }
    .assign-device-facts span {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-bottom: 2px;
    }
    .assign-device-facts strong {
        color: #0a2f52;
        font-size: 13px;
        word-break: break-word;
    }
    .assign-section-label {
        font-weight: 800;
        color: #0a2f52;
        margin-bottom: 8px;
    }
    .assign-type-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 16px;
    }
    .assign-type-card {
        display: flex;
        flex-direction: column;
        gap: 4px;
        background: #fff;
        border: 1.5px solid #dbe4ee;
        border-radius: 14px;
        padding: 14px 14px 12px;
        cursor: pointer;
        transition: .2s ease;
        margin: 0;
    }
    .assign-type-card input { position: absolute; opacity: 0; pointer-events: none; }
    .assign-type-card i { color: #d4a856; font-size: 18px; margin-bottom: 2px; }
    .assign-type-card strong { color: #0f294d; font-size: 14px; }
    .assign-type-card small { color: #64748b; font-size: 12px; }
    .assign-type-card:hover { border-color: #d4a856; transform: translateY(-1px); }
    .assign-type-card:has(input:checked) {
        border-color: #d4a856;
        background: linear-gradient(180deg, #fff9ea, #fff);
        box-shadow: 0 0 0 3px rgba(212, 168, 86, 0.18);
    }
    .assign-custody-modal .form-label { font-weight: 700; color: #334155; }
    .assign-custody-modal .form-control,
    .assign-custody-modal .select2-container--default .select2-selection--single {
        border-radius: 10px;
        border-color: #d7e2ee;
        min-height: 42px;
    }
    .assign-custody-modal .modal-footer {
        background: #fff;
        border-top: 1px solid #e8eef5;
        padding: 14px 22px;
    }
    .assign-confirm-btn {
        background: linear-gradient(180deg, #1a7f4b, #157347);
        color: #fff;
        border: 0;
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 800;
    }
    .assign-confirm-btn:hover { color: #fff; filter: brightness(1.05); }
    @media (max-width: 767px) {
        .assign-device-facts,
        .assign-type-grid { grid-template-columns: 1fr; }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/ar.js"></script>
<script>
function initDeviceAssignSelect2() {
    var modal = jQuery('#assignModal{{ $device->id }}');
    var select = jQuery('#employeeSelect{{ $device->id }}');
    var start = function () {
        if (select.hasClass('select2-hidden-accessible')) {
            select.select2('destroy');
        }
        select.select2({
            dropdownParent: modal,
            placeholder: 'ابحث عن موظف بالاسم أو الرقم الوظيفي...',
            allowClear: true,
            width: '100%',
            dir: 'rtl',
            language: {
                noResults: function () { return 'لا توجد نتائج'; },
                searching: function () { return 'جاري البحث...'; }
            }
        });
        select.select2('open');
    };
    if (modal.hasClass('show')) {
        start();
    } else {
        modal.one('shown.bs.modal', start);
    }
}
jQuery('#assignModal{{ $device->id }}').on('hidden.bs.modal', function () {
    var select = jQuery('#employeeSelect{{ $device->id }}');
    if (select.hasClass('select2-hidden-accessible')) {
        select.select2('destroy');
    }
});
jQuery('#assignModal{{ $device->id }}').on('change', '.assignee-type-input', function () {
    var isExternal = jQuery(this).val() === 'external';
    var modal = jQuery('#assignModal{{ $device->id }}');
    modal.find('.assign-employee-fields').toggleClass('d-none', isExternal);
    modal.find('.assign-external-fields').toggleClass('d-none', !isExternal);
    modal.find('[name="employee_id"]').prop('required', !isExternal);
    modal.find('[name="external_name"], [name="external_title"], [name="assignment_reason"]').prop('required', isExternal);
});
</script>
@endsection