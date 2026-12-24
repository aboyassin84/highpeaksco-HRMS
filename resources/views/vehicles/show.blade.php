@extends('layouts.app')

@section('title', $vehicle->name)

@section('content')
<style>
    .vehicle-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .info-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }
    
    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    
    .info-card .card-header {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border: none;
        font-weight: 700;
        color: #495057;
        border-radius: 15px 15px 0 0 !important;
    }
    
    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .detail-item:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        font-weight: 600;
        color: #495057;
        min-width: 150px;
    }
    
    .detail-value {
        color: #6c757d;
        text-align: left;
    }
    
    .status-badge {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
    }
    
    .vehicle-image {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 15px;
    }

    /* زر الطباعة */
    .print-btn {
        background: linear-gradient(135deg, #17a2b8, #138496);
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .print-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
    }

    /* قسم الطباعة - مخفي في العرض العادي */
    #print-section {
        display: none;
    }

    /* تنسيقات الطباعة المحسنة */
    @media print {
        /* إخفاء كل شيء */
        body * {
            visibility: hidden !important;
        }

        /* إظهار فقط قسم الطباعة */
        #print-section,
        #print-section * {
            visibility: visible !important;
        }

        #print-section {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 297mm !important; /* العرض = طول A4 */
            height: 210mm !important; /* الارتفاع = عرض A4 */
            margin: 0 !important;
            padding: 10mm !important;
            box-sizing: border-box !important;
            background: white !important;
            direction: rtl !important;
            text-align: right !important;
            font-family: 'Tajawal', Arial, sans-serif !important;
            overflow: hidden !important;
        }

        .print-container {
            display: flex !important;
            flex-direction: row !important;
            height: 100% !important;
            gap: 10mm !important;
        }

        .print-left-column {
            flex: 0 0 38% !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 8mm !important;
        }

        .print-right-column {
            flex: 0 0 62% !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 8mm !important;
        }

        .print-card {
            border: 1px solid #ccc !important;
            border-radius: 6px !important;
            padding: 6mm !important;
            background: white !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            font-size: 11pt !important;
        }

        .print-card-header {
            font-weight: bold !important;
            margin: -6mm -6mm 4mm -6mm !important;
            padding: 3mm 6mm !important;
            background: #f5f5f5 !important;
            border-bottom: 1px solid #ddd !important;
            font-size: 12pt !important;
        }

        .print-detail-item {
            display: flex !important;
            justify-content: space-between !important;
            padding: 2mm 0 !important;
            border-bottom: 1px solid #f0f0f0 !important;
            font-size: 10.5pt !important;
        }

        .print-detail-item:last-child {
            border-bottom: none !important;
        }

        .print-detail-label {
            font-weight: 600 !important;
            color: #333 !important;
            min-width: 110px !important;
        }

        .print-detail-value {
            color: #555 !important;
            text-align: left !important;
        }

        .print-badge {
            display: inline-block !important;
            padding: 1mm 2mm !important;
            border: 1px solid #555 !important;
            border-radius: 2px !important;
            font-size: 9pt !important;
            font-weight: 600 !important;
            background: white !important;
            color: #333 !important;
            margin: 0 1mm !important;
        }

        .print-image {
            width: 100% !important;
            max-height: 120px !important;
            object-fit: cover !important;
            border: 1px solid #ddd !important;
            border-radius: 4px !important;
        }

        .print-header {
            text-align: center !important;
            margin-bottom: 8mm !important;
            padding-bottom: 4mm !important;
            border-bottom: 2px solid #667eea !important;
            width: 100% !important;
        }

        .print-header h1 {
            font-size: 18pt !important;
            margin: 0 0 4mm 0 !important;
            color: #333 !important;
        }

        .print-header .badges {
            display: flex !important;
            justify-content: center !important;
            gap: 2mm !important;
            flex-wrap: wrap !important;
        }

        .print-footer {
            text-align: center !important;
            margin-top: 8mm !important;
            padding-top: 4mm !important;
            border-top: 1px solid #ddd !important;
            font-size: 9pt !important;
            color: #666 !important;
            width: 100% !important;
        }

        /* ضمان توافق الألوان */
        * {
            -webkit-print-color-adjust: exact !important;
            color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div class="container-fluid py-4" id="container">
    <!-- رأس الصفحة العادي -->
    <div class="vehicle-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-2">{{ $vehicle->name }}</h1>
               <p class="lead mb-0 d-inline-flex align-items-center">
    <span class="badge bg-light text-dark fs-6 me-2">{{ $vehicle->plate_number }}</span>
    <span class="badge bg-warning fs-6 me-2">{{ $vehicle->type_text }}</span>
    <span class="badge bg-{{ $vehicle->status == 'active' ? 'success' : ($vehicle->status == 'maintenance' ? 'warning' : 'danger') }} fs-6 me-2">
        {{ $vehicle->status_text }}
    </span>
@can('حذف')
    <form action="{{ route('vehicles.destroy', $vehicle->id) }}" method="POST" class="d-inline m-0 p-0">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm ms-2"
                onclick="return confirm('هل أنت متأكد من حذف هذه السيارة؟')">
            <i class="fas fa-trash"></i>
        </button>
    </form>
    @endcan
</p>

            </div>
            <div class="col-md-4 text-end">
    <!-- أزرار الإجراءات -->
    <div class="d-flex gap-2 flex-wrap mt-3 no-print justify-content-md-end">
        
        @can('تعديل')
        <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn btn-light">
            <i class="fas fa-edit me-2"></i>تعديل
        </a>
        @endcan
        
        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-light">
            <i class="fas fa-arrow-left me-2"></i>رجوع
        </a>
        
        <!-- زر طباعة عهدة تسليم السيارة (استلام) -->
        <button onclick="window.open('{{ route('vehicles.receipt.print', $vehicle->id) }}', '_blank', 'width=900,height=800')" 
                class="btn btn-success">
            <i class="fas fa-file-signature me-2"></i>عهدة استلام
        </button>
        
        <!-- زر طباعة إقرار تسليم السيارة (إرجاع) -->
        <button onclick="window.open('{{ route('vehicles.return-receipt.print', $vehicle->id) }}', '_blank', 'width=900,height=800')" 
                class="btn btn-warning">
            <i class="fas fa-undo me-2"></i>إقرار تسليم
        </button>
        
        <!-- زر طباعة تقرير الدوريات -->
        <button onclick="window.open('{{ route('vehicles.security.report', $vehicle->id) }}', '_blank', 'width=900,height=800')" 
                class="btn btn-primary">
            <i class="fas fa-shield-alt me-2"></i>تقرير دوريات
        </button>
        
    </div>
</div>
        </div>
    </div>

    <!-- المحتوى العادي -->
    <div class="row">
        <!-- العمود الأيسر - الصورة والمعلومات الأساسية -->
        <div class="col-lg-4 mb-4">
            <!-- صورة السيارة -->
            <!-- صورة السيارة -->
<div class="card info-card">
    <div class="card-header">
        <i class="fas fa-image me-2"></i>صور السيارة
    </div>
    <div class="card-body text-center">
        @if($vehicle->photos->count() > 0)
            <!-- إذا كان هناك صور متعددة -->
            <div id="vehiclePhotosCarousel" class="carousel slide" data-bs-ride="carousel">
                <!-- المؤشرات -->
                @if($vehicle->photos->count() > 1)
                <div class="carousel-indicators">
                    @foreach($vehicle->photos as $index => $photo)
                        <button type="button" data-bs-target="#vehiclePhotosCarousel" 
                                data-bs-slide-to="{{ $index }}" 
                                class="{{ $index === 0 ? 'active' : '' }}"
                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-label="صورة {{ $index + 1 }}"></button>
                    @endforeach
                </div>
                @endif
                
                <!-- الصور -->
                <div class="carousel-inner">
                    @foreach($vehicle->photos as $index => $photo)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ asset('public/storage/' . $photo->photo_path) }}" 
                                 class="vehicle-image" 
                                 alt="{{ $vehicle->name }} - صورة {{ $index + 1 }}">
                            @if($photo->is_main)
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-success">الصورة الرئيسية</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                
                <!-- أزرار التحكم -->
                @if($vehicle->photos->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#vehiclePhotosCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">السابق</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#vehiclePhotosCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">التالي</span>
                </button>
                @endif
            </div>
            
            <!-- معرض الصور المصغر -->
            @if($vehicle->photos->count() > 1)
            <div class="mt-3">
                <h6 class="text-muted mb-2">معرض الصور:</h6>
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    @foreach($vehicle->photos as $index => $photo)
                        <img src="{{ asset('public/storage/' . $photo->photo_path) }}" 
                             class="img-thumbnail" 
                             style="width: 80px; height: 60px; object-fit: cover; cursor: pointer;"
                             alt="صورة مصغرة {{ $index + 1 }}"
                             onclick="showPhoto({{ $index }})">
                    @endforeach
                </div>
            </div>
            @endif
  
        @else
            <!-- إذا لم توجد أي صور -->
            <div class="bg-light rounded py-5">
                <i class="fas fa-car fa-4x text-muted mb-3"></i>
                <p class="text-muted mb-0">لا توجد صور</p>
            </div>
        @endif
    </div>
</div>

            <!-- المعلومات الأساسية -->
            <div class="card info-card">
                <div class="card-header">
                    <i class="fas fa-info-circle me-2"></i>المعلومات الأساسية
                </div>
                <div class="card-body">
                    <div class="detail-item">
                        <span class="detail-label">الموديل:</span>
                        <span class="detail-value">{{ $vehicle->model }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">سنة الصنع:</span>
                        <span class="detail-value">{{ $vehicle->year }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">اللون:</span>
                        <span class="detail-value">{{ $vehicle->color ?? 'غير محدد' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">نوع السيارة:</span>
                        <span class="detail-value">
                            <span class="badge bg-{{ $vehicle->type == 'heavy' ? 'warning' : 'info' }}">
                                {{ $vehicle->type_text }}
                            </span>
                        </span>
                    </div>
                    @if($vehicle->type == 'heavy')
                    <div class="detail-item">
                        <span class="detail-label">قدرة التحميل:</span>
                        <span class="detail-value">{{ $vehicle->load_capacity }} طن</span>
                    </div>
                    @endif
                </div>
                <!-- الموقع الحالي -->
<div class="detail-item">
    <span class="detail-label">الموقع الحالي:</span>
    <span class="detail-value">
        @php
            $currentAssignment = $vehicle->vehicleAssignments->whereNull('return_date')->first();
        @endphp
        
        @if($currentAssignment)
            @if($currentAssignment->employee && $currentAssignment->employee->project)
                {{-- موظف عادي --}}
                <span class="badge bg-primary">
                    <i class="fas fa-building me-1"></i>
                    {{ $currentAssignment->employee->project->name }}
                </span>
            @elseif($currentAssignment->boardMember && $currentAssignment->boardMember->project)
                {{-- 🔥 مدير (boardMember) عنده مشروع --}}
                <span class="badge bg-primary">
                    <i class="fas fa-building me-1"></i>
                    {{ $currentAssignment->boardMember->project->name }}
                </span>
            @elseif($currentAssignment->boardMember && $currentAssignment->boardMember->site)
                {{-- مدير (boardMember) عنده موقع --}}
                <span class="badge bg-success">
                    <i class="fas fa-map-marker-alt me-1"></i>
                    {{ $currentAssignment->boardMember->site->name }}
                </span>
            @else
                <span class="badge bg-secondary">غير محدد</span>
            @endif
        @else
            {{-- السيارة متاحة --}}
            @if($vehicle->current_location && $vehicle->currentProject)
                <span class="badge bg-info">
                    <i class="fas fa-building me-1"></i>
                    {{ $vehicle->currentProject->name }}
                </span>
            @else
                <span class="badge bg-secondary">الموقع غير محدد</span>
            @endif
        @endif
    </span>
</div>
            </div>
        </div>
        
        <!-- العمود الأيمن - المعلومات التفصيلية -->
        <div class="col-lg-8">
            <!-- المعلومات الفنية -->
            <div class="card info-card">
                <div class="card-header">
                    <i class="fas fa-cogs me-2"></i>المعلومات الفنية
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-item">
                                <span class="detail-label">رقم الشاسيه:</span>
                                <span class="detail-value">{{ $vehicle->chassis_number ?? 'غير محدد' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">رقم الموتور:</span>
                                <span class="detail-value">{{ $vehicle->engine_number ?? 'غير محدد' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">نوع الوقود:</span>
                                <span class="detail-value">{{ $vehicle->fuel_type_text }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <span class="detail-label">استهلاك الوقود:</span>
                                <span class="detail-value">
                                    {{ $vehicle->fuel_consumption ? $vehicle->fuel_consumption . ' لتر/100كم' : 'غير محدد' }}
                                </span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">عدد الكيلومترات:</span>
                                <span class="detail-value">{{ number_format($vehicle->mileage) }} كم</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">الحالة:</span>
                                <span class="detail-value">
                                    <span class="badge bg-{{ $vehicle->status == 'active' ? 'success' : ($vehicle->status == 'maintenance' ? 'warning' : 'danger') }} status-badge">
                                        {{ $vehicle->status_text }}
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- المستندات والتأمين -->
            <div class="card info-card">
                <div class="card-header">
                    <i class="fas fa-file-contract me-2"></i>المستندات والتأمين
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-item">
                                <span class="detail-label">رقم التأمين:</span>
                                <span class="detail-value">{{ $vehicle->insurance_number ?? 'غير محدد' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">انتهاء التأمين:</span>
                                <span class="detail-value">
                                    @if($vehicle->insurance_expiry)
                                        {{ \Carbon\Carbon::parse($vehicle->insurance_expiry)->format('d/m/Y') }}
                                        @if(\Carbon\Carbon::parse($vehicle->insurance_expiry)->isPast())
                                            <span class="badge bg-danger ms-2">منتهي</span>
                                        @elseif(\Carbon\Carbon::parse($vehicle->insurance_expiry)->diffInDays(now(), true) <= 30)
                                            <span class="badge bg-warning ms-2">قريب الانتهاء</span>
                                        @else
                                            <span class="badge bg-success ms-2">ساري</span>
                                        @endif
                                    @else
                                        غير محدد
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <span class="detail-label">رقم التسجيل:</span>
                                <span class="detail-value">{{ $vehicle->registration_number ?? 'غير محدد' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">انتهاء التسجيل:</span>
                                <span class="detail-value">
                                    @if($vehicle->registration_expiry)
                                        {{ \Carbon\Carbon::parse($vehicle->registration_expiry)->format('d/m/Y') }}
                                        @if(\Carbon\Carbon::parse($vehicle->registration_expiry)->isPast())
                                            <span class="badge bg-danger ms-2">منتهي</span>
                                        @elseif(\Carbon\Carbon::parse($vehicle->registration_expiry)->diffInDays(now(), true) <= 30)
                                            <span class="badge bg-warning ms-2">قريب الانتهاء</span>
                                        @else
                                            <span class="badge bg-success ms-2">ساري</span>
                                        @endif
                                    @else
                                        غير محدد
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الصيانة -->
            <!--<div class="card info-card">-->
            <!--    <div class="card-header">-->
            <!--        <i class="fas fa-tools me-2"></i>الصيانة-->
            <!--    </div>-->
            <!--    <div class="card-body">-->
            <!--        <div class="row">-->
            <!--            <div class="col-md-6">-->
            <!--                <div class="detail-item">-->
            <!--                    <span class="detail-label">آخر صيانة:</span>-->
            <!--                    <span class="detail-value">-->
            <!--                        @if($vehicle->last_maintenance_date)-->
            <!--                            {{ \Carbon\Carbon::parse($vehicle->last_maintenance_date)->format('d/m/Y') }}-->
            <!--                        @else-->
            <!--                            غير محدد-->
            <!--                        @endif-->
            <!--                    </span>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="col-md-6">-->
            <!--                <div class="detail-item">-->
            <!--                    <span class="detail-label">الصيانة القادمة:</span>-->
            <!--                    <span class="detail-value">-->
            <!--                        @if($vehicle->next_maintenance_date)-->
            <!--                            {{ \Carbon\Carbon::parse($vehicle->next_maintenance_date)->format('d/m/Y') }}-->
            <!--                            @if(\Carbon\Carbon::parse($vehicle->next_maintenance_date)->isPast())-->
            <!--                                <span class="badge bg-danger ms-2">متأخرة</span>-->
            <!--                            @elseif(\Carbon\Carbon::parse($vehicle->next_maintenance_date)->diffInDays(now(), true) <= 7)-->
            <!--                                <span class="badge bg-warning ms-2">قريباً</span>-->
            <!--                            @endif-->
            <!--                        @else-->
            <!--                            غير محدد-->
            <!--                        @endif-->
            <!--                    </span>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->

            <!-- معلومات إضافية -->
            @if($vehicle->specifications || $vehicle->notes)
            <div class="card info-card">
                <div class="card-header">
                    <i class="fas fa-sticky-note me-2"></i>معلومات إضافية
                </div>
                <div class="card-body">
                    @if($vehicle->specifications)
                    <div class="mb-3">
                        <h6 class="text-primary">المواصفات:</h6>
                        <p class="text-muted">{{ $vehicle->specifications }}</p>
                    </div>
                    @endif
                    
                    @if($vehicle->notes)
                    <div>
                        <h6 class="text-primary">ملاحظات:</h6>
                        <p class="text-muted">{{ $vehicle->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif
            <!-- قسم ملخص الصيانة -->
<div class="card info-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-tools me-2"></i>ملخص الصيانة
        </div>
        <a href="{{ route('vehicles.maintenance.index', $vehicle->id) }}" class="btn btn-primary btn-sm">
            <i class="fas fa-list me-1"></i>عرض الكل
        </a>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="border rounded p-3">
                    <h5 class="text-primary">{{ $vehicle->maintenances->count() }}</h5>
                    <small class="text-muted">إجمالي الصيانة</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded p-3">
                    <h5 class="text-success">{{ number_format($vehicle->maintenances->sum('total_cost'), 2) }}</h5>
                    <small class="text-muted">التكلفة الإجمالية</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded p-3">
                    <h5 class="text-warning">
                        @if($vehicle->lastMaintenance)
                            {{ $vehicle->lastMaintenance->maintenance_date->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </h5>
                    <small class="text-muted">آخر صيانة</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded p-3">
                    <h5 class="text-info">
                        @if($vehicle->nextMaintenance)
                            {{ $vehicle->nextMaintenance->next_maintenance_date->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </h5>
                    <small class="text-muted">الصيانة القادمة</small>
                </div>
            </div>
        </div>

        <!-- آخر 3 عمليات صيانة -->
@if($vehicle->maintenances->count() > 0)
<div class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="text-muted mb-0">آخر عمليات الصيانة:</h6>
        
        <a href="{{ route('vehicles.maintenance.create', $vehicle->id) }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>إضافة صيانة
        </a>
       
    </div>
    <div class="list-group">
        @foreach($vehicle->maintenances->take(3) as $maintenance)
        <div class="list-group-item">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">{{ $maintenance->description }}</h6>
                    <small class="text-muted">
                        {{ $maintenance->maintenance_date->format('d/m/Y') }} | 
                        <span class="badge bg-{{ $maintenance->maintenance_type == 'دورية' ? 'success' : ($maintenance->maintenance_type == 'طارئة' ? 'danger' : 'warning') }}">
                            {{ $maintenance->maintenance_type }}
                        </span>
                    </small>
                </div>
                <div class="text-end">
                    <strong>{{ number_format($maintenance->total_cost, 2) }} ج.م</strong>
                    <br>
                    <small class="text-muted">{{ number_format($maintenance->mileage) }} كم</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@else
<div class="text-center py-4">
    <i class="fas fa-tools fa-2x text-muted mb-3"></i>
    <p class="text-muted mb-0">لا توجد سجلات صيانة</p>
    
    <a href="{{ route('vehicles.maintenance.create', $vehicle->id) }}" class="btn btn-primary btn-sm mt-2">
        <i class="fas fa-plus me-1"></i>إضافة أول صيانة
    </a>
  
</div>
@endif
    </div>
</div>
        </div>
    </div>

    <!-- قسم الطباعة فقط - منفصل تماماً -->
    <div id="print-section">
        <div class="print-container">
            <!-- الترويسة -->
            <div class="print-header">
                <h1>{{ $vehicle->name }}</h1>
                <div class="badges">
                    <span class="print-badge">{{ $vehicle->plate_number }}</span>
                    <span class="print-badge">{{ $vehicle->type_text }}</span>
                    <span class="print-badge">{{ $vehicle->status_text }}</span>
                </div>
            </div>

            <!-- العمود الأيسر -->
            <div class="print-left-column">
                <!-- صورة السيارة -->
                <div class="print-card">
                    <div class="print-card-header">صورة السيارة</div>
                    @if($vehicle->photo)
                        <img src="{{ asset('public/storage/' . $vehicle->photo) }}" class="print-image" alt="{{ $vehicle->name }}">
                    @else
                        <div style="text-align: center; padding: 15px; color: #666; font-size: 10pt;">
                            <p>لا توجد صورة</p>
                        </div>
                    @endif
                </div>

                <!-- المعلومات الأساسية -->
                <div class="print-card">
                    <div class="print-card-header">المعلومات الأساسية</div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">الموديل:</span>
                        <span class="print-detail-value">{{ $vehicle->model }}</span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">سنة الصنع:</span>
                        <span class="print-detail-value">{{ $vehicle->year }}</span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">اللون:</span>
                        <span class="print-detail-value">{{ $vehicle->color ?? 'غير محدد' }}</span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">نوع السيارة:</span>
                        <span class="print-detail-value">{{ $vehicle->type_text }}</span>
                    </div>
                    @if($vehicle->type == 'heavy')
                    <div class="print-detail-item">
                        <span class="print-detail-label">قدرة التحميل:</span>
                        <span class="print-detail-value">{{ $vehicle->load_capacity }} طن</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- العمود الأيمن -->
            <div class="print-right-column">
                <!-- المعلومات الفنية -->
                <div class="print-card">
                    <div class="print-card-header">المعلومات الفنية</div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">رقم الشاسيه:</span>
                        <span class="print-detail-value">{{ $vehicle->chassis_number ?? 'غير محدد' }}</span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">رقم الموتور:</span>
                        <span class="print-detail-value">{{ $vehicle->engine_number ?? 'غير محدد' }}</span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">نوع الوقود:</span>
                        <span class="print-detail-value">{{ $vehicle->fuel_type_text }}</span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">استهلاك الوقود:</span>
                        <span class="print-detail-value">
                            {{ $vehicle->fuel_consumption ? $vehicle->fuel_consumption . ' لتر/100كم' : 'غير محدد' }}
                        </span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">عدد الكيلومترات:</span>
                        <span class="print-detail-value">{{ number_format($vehicle->mileage) }} كم</span>
                    </div>
                </div>

                <!-- المستندات والتأمين -->
                <div class="print-card">
                    <div class="print-card-header">المستندات والتأمين</div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">رقم التأمين:</span>
                        <span class="print-detail-value">{{ $vehicle->insurance_number ?? 'غير محدد' }}</span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">انتهاء التأمين:</span>
                        <span class="print-detail-value">
                            @if($vehicle->insurance_expiry)
                                {{ \Carbon\Carbon::parse($vehicle->insurance_expiry)->format('d/m/Y') }}
                            @else
                                غير محدد
                            @endif
                        </span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">رقم التسجيل:</span>
                        <span class="print-detail-value">{{ $vehicle->registration_number ?? 'غير محدد' }}</span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">انتهاء التسجيل:</span>
                        <span class="print-detail-value">
                            @if($vehicle->registration_expiry)
                                {{ \Carbon\Carbon::parse($vehicle->registration_expiry)->format('d/m/Y') }}
                            @else
                                غير محدد
                            @endif
                        </span>
                    </div>
                </div>

                <!-- الصيانة -->
                <div class="print-card">
                    <div class="print-card-header">الصيانة</div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">آخر صيانة:</span>
                        <span class="print-detail-value">
                            @if($vehicle->last_maintenance_date)
                                {{ \Carbon\Carbon::parse($vehicle->last_maintenance_date)->format('d/m/Y') }}
                            @else
                                غير محدد
                            @endif
                        </span>
                    </div>
                    <div class="print-detail-item">
                        <span class="print-detail-label">الصيانة القادمة:</span>
                        <span class="print-detail-value">
                            @if($vehicle->next_maintenance_date)
                                {{ \Carbon\Carbon::parse($vehicle->next_maintenance_date)->format('d/m/Y') }}
                            @else
                                غير محدد
                            @endif
                        </span>
                    </div>
                </div>

                <!-- معلومات إضافية -->
                @if($vehicle->specifications || $vehicle->notes)
                <div class="print-card">
                    <div class="print-card-header">معلومات إضافية</div>
                    @if($vehicle->specifications)
                    <div style="margin-bottom: 6px;">
                        <strong style="font-size: 10pt;">المواصفات:</strong>
                        <p style="margin: 3px 0 0 0; color: #666; font-size: 9.5pt; line-height: 1.3;">{{ $vehicle->specifications }}</p>
                    </div>
                    @endif
                    @if($vehicle->notes)
                    <div>
                        <strong style="font-size: 10pt;">ملاحظات:</strong>
                        <p style="margin: 3px 0 0 0; color: #666; font-size: 9.5pt; line-height: 1.3;">{{ $vehicle->notes }}</p>
                    </div>
                    @endif
                </div>
                @endif
            </div>

            <!-- التذييل -->
            <div class="print-footer">
                <p>تم إنشاء البطاقة في: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
                <p>شركة النقل المتطور - جميع الحقوق محفوظة &copy; {{ date('Y') }}</p>
            </div>
        </div>
    </div>
</div>

<script>
function printVehicleCard() {
    const printSection = document.getElementById('print-section');
    printSection.style.display = 'block';
    
    // تأخير بسيط لضمان التحميل
    setTimeout(() => {
        window.print();
        // إعادة الإخفاء بعد الطباعة
        setTimeout(() => {
            printSection.style.display = 'none';
        }, 500);
    }, 200);
}

document.addEventListener('DOMContentLoaded', function() {
    // تأكد من إخفاء قسم الطباعة عند التحميل
    document.getElementById('print-section').style.display = 'none';
});
</script>
@endsection