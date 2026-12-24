@extends('layouts.app')

@section('title', 'إدارة المولدات الكهربائية')

@section('content')
    <div class="container">
        
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark position-relative">
                    <a href="{{ route('generators.reports') }}" class="btn btn-outline-light position-absolute start-0 ms-3">
                        📊 التقارير
                    </a>
                    <h4 class="mb-0">⚡ إدارة المولدات الكهربائية</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')

                    <!-- فلترة المولدات -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">🔍 فلترة المولدات</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('generators.index') }}">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">نوع الوقود</label>
                                        <select class="form-select" name="fuel_type">
                                            <option value="">جميع الأنواع</option>
                                            <option value="ديزل" {{ request('fuel_type') == 'ديزل' ? 'selected' : '' }}>ديزل</option>
                                            <option value="بنزين" {{ request('fuel_type') == 'بنزين' ? 'selected' : '' }}>بنزين</option>
                                            <option value="غاز" {{ request('fuel_type') == 'غاز' ? 'selected' : '' }}>غاز</option>
                                            <option value="كهرباء" {{ request('fuel_type') == 'كهرباء' ? 'selected' : '' }}>كهرباء</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">الحالة</label>
                                        <select class="form-select" name="status">
                                            <option value="">جميع الحالات</option>
                                            <option value="نشط" {{ request('status') == 'نشط' ? 'selected' : '' }}>نشط</option>
                                            <option value="متوقف" {{ request('status') == 'متوقف' ? 'selected' : '' }}>متوقف</option>
                                            <option value="تحت الصيانة" {{ request('status') == 'تحت الصيانة' ? 'selected' : '' }}>تحت الصيانة</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">المشروع</label>
                                        <select class="form-select" name="project_id">
                                            <option value="">جميع المشاريع</option>
                                            @foreach($projects as $project)
                                                <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                                    {{ $project->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">الإجراء</label>
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary">🔍 تطبيق</button>
                                            <a href="{{ route('generators.index') }}" class="btn btn-secondary">🗑️ مسح</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- أزرار الإجراءات -->
                    <div class="mb-3 d-flex justify-content-between">
                        @can('إضافة و تعديل المولد')
                            <button class="btn btn-success w-100 me-2" data-bs-toggle="modal" data-bs-target="#addGeneratorModal">
                                ➕ إضافة مولد جديد
                            </button>
                        @endcan
                        <a href="{{ route('generators.reports') }}" class="btn btn-info w-100 ms-2">
                            📊 تقرير شامل
                        </a>
                    </div>

                    <!-- إحصائيات سريعة -->
                    <div class="row mb-4">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card bg-primary text-white h-100">
                                <div class="card-body text-center">
                                    <h5 class="card-title">المجموع</h5>
                                    <h2 class="mb-0">{{ $stats['total'] }}</h2>
                                    <small>مولد</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card bg-success text-white h-100">
                                <div class="card-body text-center">
                                    <h5 class="card-title">نشطة</h5>
                                    <h2 class="mb-0">{{ $stats['active'] }}</h2>
                                    <small>مولد</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card bg-warning text-white h-100">
                                <div class="card-body text-center">
                                    <h5 class="card-title">تحت الصيانة</h5>
                                    <h2 class="mb-0">{{ $stats['maintenance'] }}</h2>
                                    <small>مولد</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card bg-danger text-white h-100">
                                <div class="card-body text-center">
                                    <h5 class="card-title">متوقفة</h5>
                                    <h2 class="mb-0">{{ $stats['stopped'] }}</h2>
                                    <small>مولد</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- جدول المولدات -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">المولد</th>
                                    <th class="text-center">المشروع</th>
                                    <th class="text-center">القدرة</th>
                                    <th class="text-center">الوقود</th>
                                    <th class="text-center">الحالة</th>
                                    <th class="text-center">ساعات العمل</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($generators as $generator)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
    <div class="d-flex align-items-center justify-content-center">
        <div class="me-2">
            @if($generator->primaryImage)
                <img src="{{ asset('public/storage/' . $generator->primaryImage->image_path) }}" 
                     alt="{{ $generator->name }}"
                     class="img-thumbnail"
                     style="width: 40px; height: 40px; object-fit: cover;">
            @else
                <div class="img-thumbnail d-flex align-items-center justify-content-center" 
                     style="width: 40px; height: 40px; background-color: #f8f9fa;">
                    <i class="fas fa-bolt text-muted"></i>
                </div>
            @endif
        </div>
    </div>


                                                <div class="text-start">
                                                    <strong>{{ $generator->name }}</strong><br>
                                                    <small class="text-muted">{{ $generator->code }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $generator->project->name }}</td>
                                        <td>{{ number_format($generator->power_kw, 2) }} ك.و</td>
                                        <td>
                                            <span class="badge bg-{{ $generator->fuel_type == 'ديزل' ? 'primary' : ($generator->fuel_type == 'بنزين' ? 'danger' : ($generator->fuel_type == 'غاز' ? 'success' : 'info')) }}">
                                                {{ $generator->fuel_type }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $generator->status == 'نشط' ? 'success' : ($generator->status == 'تحت الصيانة' ? 'warning' : 'danger') }}">
                                                {{ $generator->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <small class="d-block">{{ number_format($generator->working_hours, 1) }}</small>
                                                <small class="text-muted">ساعة إجمالية</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                @can('إضافة و تعديل المولد')
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editGeneratorModal{{ $generator->id }}">
                                                    ✏ تعديل
                                                </button>
                                                @endcan
                                                
                                                <a href="{{ route('generators.show', $generator->id) }}" 
                                                   class="btn btn-info btn-sm">
                                                    👁️ عرض
                                                </a>
                                                
                                                @can('حذف')
                                                <form action="{{ route('generators.destroy', $generator->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف المولد: {{ $generator->name }}؟')">
                                                        🗑 حذف
                                                    </button>
                                                </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال إضافة مولد جديد -->
    <div class="modal fade" id="addGeneratorModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة مولد جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('generators.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">اسم المولد <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" required>
                                <small class="text-muted">سيتم إنشاء كود المولد تلقائياً بعد الحفظ</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">المشروع <span class="text-danger">*</span></label>
                                <select class="form-select" name="project_id" required>
                                    <option value="">اختر المشروع</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">القدرة (كيلووات) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" name="power_kw" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">نوع الوقود <span class="text-danger">*</span></label>
                                <select class="form-select" name="fuel_type" required>
                                    <option value="ديزل" selected>ديزل</option>
                                    <option value="بنزين">بنزين</option>
                                    <option value="غاز">غاز</option>
                                    <option value="كهرباء">كهرباء</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">نوع المولد</label>
                                <input type="text" class="form-control" name="type" placeholder="مثال: بيركنز، كمنز...">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">بلد الصنع</label>
                                <input type="text" class="form-control" name="manufacturer_country">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">الرقم التسلسلي</label>
                                <input type="text" class="form-control" name="serial_number">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">رقم الشاسيه</label>
                                <input type="text" class="form-control" name="chassis_number">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_tank" id="hasTank" value="1">
                                    <label class="form-check-label" for="hasTank">
                                        يحتوي على خزان
                                    </label>
                                </div>
                                <div id="tankCapacityContainer" style="display: none;" class="mt-2">
                                    <label class="form-label">سعة الخزان (لتر)</label>
                                    <input type="number" class="form-control" name="tank_capacity" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">اللون</label>
                                <input type="text" class="form-control" name="color">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">الحالة <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" required>
                                    <option value="نشط" selected>نشط</option>
                                    <option value="متوقف">متوقف</option>
                                    <option value="تحت الصيانة">تحت الصيانة</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">الحالة الفنية <span class="text-danger">*</span></label>
                                <select class="form-select" name="condition" required>
                                    <option value="جيد" selected>جيد</option>
                                    <option value="مقبول">مقبول</option>
                                    <option value="يحتاج صيانة">يحتاج صيانة</option>
                                    <option value="خارج الخدمة">خارج الخدمة</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">الموقع <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="location" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">ساعات العمل الإجمالية <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" name="working_hours" value="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ساعات العمل الشهرية <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" name="monthly_hours" value="0" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label class="form-label">تاريخ الشراء</label>
                                <input type="date" class="form-control" name="purchase_date">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">انتهاء الضمان</label>
                                <input type="date" class="form-control" name="warranty_expiry">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">آخر صيانة</label>
                                <input type="date" class="form-control" name="last_maintenance">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">الصيانة القادمة</label>
                                <input type="date" class="form-control" name="next_maintenance">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">صور المولد <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" name="images[]" multiple accept="image/*" required>
                                <small class="text-muted">أول صورة ستكون الصورة الأساسية</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ملاحظات</label>
                                <textarea class="form-control" name="notes" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success w-50">✅ إضافة المولد</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- مودالات تعديل المولدات -->
    @foreach($generators as $generator)
    <div class="modal fade" id="editGeneratorModal{{ $generator->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">✏ تعديل المولد: {{ $generator->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('generators.update', $generator->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">كود المولد</label>
                                <input type="text" class="form-control" value="{{ $generator->code }}" readonly>
                                <small class="text-muted">(تلقائي - لا يمكن تعديله)</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">اسم المولد <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" value="{{ $generator->name }}" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">المشروع <span class="text-danger">*</span></label>
                                <select class="form-select" name="project_id" required>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ $generator->project_id == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">نوع المولد</label>
                                <input type="text" class="form-control" name="type" value="{{ $generator->type }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">القدرة (كيلووات) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" name="power_kw" value="{{ $generator->power_kw }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">نوع الوقود <span class="text-danger">*</span></label>
                                <select class="form-select" name="fuel_type" required>
                                    <option value="ديزل" {{ $generator->fuel_type == 'ديزل' ? 'selected' : '' }}>ديزل</option>
                                    <option value="بنزين" {{ $generator->fuel_type == 'بنزين' ? 'selected' : '' }}>بنزين</option>
                                    <option value="غاز" {{ $generator->fuel_type == 'غاز' ? 'selected' : '' }}>غاز</option>
                                    <option value="كهرباء" {{ $generator->fuel_type == 'كهرباء' ? 'selected' : '' }}>كهرباء</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">بلد الصنع</label>
                                <input type="text" class="form-control" name="manufacturer_country" value="{{ $generator->manufacturer_country }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">الرقم التسلسلي</label>
                                <input type="text" class="form-control" name="serial_number" value="{{ $generator->serial_number }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">رقم الشاسيه</label>
                                <input type="text" class="form-control" name="chassis_number" value="{{ $generator->chassis_number }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">اللون</label>
                                <input type="text" class="form-control" name="color" value="{{ $generator->color }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="has_tank" id="hasTank{{ $generator->id }}" 
                                           value="1" {{ $generator->has_tank ? 'checked' : '' }}>
                                    <label class="form-check-label" for="hasTank{{ $generator->id }}">
                                        يحتوي على خزان
                                    </label>
                                </div>
                                <div id="tankCapacityContainer{{ $generator->id }}" style="{{ $generator->has_tank ? '' : 'display: none;' }}" class="mt-2">
                                    <label class="form-label">سعة الخزان (لتر)</label>
                                    <input type="number" class="form-control" name="tank_capacity" value="{{ $generator->tank_capacity }}" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">الموقع <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="location" value="{{ $generator->location }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">الحالة <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" required>
                                    <option value="نشط" {{ $generator->status == 'نشط' ? 'selected' : '' }}>نشط</option>
                                    <option value="متوقف" {{ $generator->status == 'متوقف' ? 'selected' : '' }}>متوقف</option>
                                    <option value="تحت الصيانة" {{ $generator->status == 'تحت الصيانة' ? 'selected' : '' }}>تحت الصيانة</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">الحالة الفنية <span class="text-danger">*</span></label>
                                <select class="form-select" name="condition" required>
                                    <option value="جيد" {{ $generator->condition == 'جيد' ? 'selected' : '' }}>جيد</option>
                                    <option value="مقبول" {{ $generator->condition == 'مقبول' ? 'selected' : '' }}>مقبول</option>
                                    <option value="يحتاج صيانة" {{ $generator->condition == 'يحتاج صيانة' ? 'selected' : '' }}>يحتاج صيانة</option>
                                    <option value="خارج الخدمة" {{ $generator->condition == 'خارج الخدمة' ? 'selected' : '' }}>خارج الخدمة</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">الحالة العامة</label>
                                <select class="form-select" name="is_active">
                                    <option value="1" {{ $generator->is_active ? 'selected' : '' }}>نشط</option>
                                    <option value="0" {{ !$generator->is_active ? 'selected' : '' }}>غير نشط</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">ساعات العمل الإجمالية <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" name="working_hours" value="{{ $generator->working_hours }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ساعات العمل الشهرية <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" name="monthly_hours" value="{{ $generator->monthly_hours }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label class="form-label">تاريخ الشراء</label>
                                <input type="date" class="form-control" name="purchase_date" value="{{ $generator->purchase_date ? $generator->purchase_date->format('Y-m-d') : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">انتهاء الضمان</label>
                                <input type="date" class="form-control" name="warranty_expiry" value="{{ $generator->warranty_expiry ? $generator->warranty_expiry->format('Y-m-d') : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">آخر صيانة</label>
                                <input type="date" class="form-control" name="last_maintenance" value="{{ $generator->last_maintenance ? $generator->last_maintenance->format('Y-m-d') : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">الصيانة القادمة</label>
                                <input type="date" class="form-control" name="next_maintenance" value="{{ $generator->next_maintenance ? $generator->next_maintenance->format('Y-m-d') : '' }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">صور إضافية</label>
                                <input type="file" class="form-control" name="images[]" multiple accept="image/*">
                                <small class="text-muted">يمكنك رفع صور إضافية</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ملاحظات</label>
                                <textarea class="form-control" name="notes" rows="3">{{ $generator->notes }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success w-50">💾 حفظ التعديلات</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <style>
        .table th, .table td { 
            vertical-align: middle; 
        }
        .badge { 
            font-size: 0.8rem; 
        }
        .img-thumbnail {
            border-radius: 5px;
        }
        .form-check-input:checked {
            background-color: #198754;
            border-color: #198754;
        }
        .modal {
            z-index: 1060 !important;
        }
        .modal-backdrop {
            z-index: 1050 !important;
        } 
    </style> 
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // إظهار/إخفاء حقل سعة الخزان في مودال الإضافة
        document.getElementById('hasTank')?.addEventListener('change', function() {
            const container = document.getElementById('tankCapacityContainer');
            if (this.checked) {
                container.style.display = 'block';
            } else {
                container.style.display = 'none';
            }
        });

        // إظهار/إخفاء حقل سعة الخزان في مودالات التعديل
        document.querySelectorAll('[id^="hasTank"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const containerId = this.id.replace('hasTank', 'tankCapacityContainer');
                const container = document.getElementById(containerId);
                if (container) {
                    container.style.display = this.checked ? 'block' : 'none';
                }
            });
        });

        // نقل المودالات إلى نهاية body لمنع تداخلها مع DataTable
        $(document).ready(function() {
            $('.modal').each(function() {
                $(this).appendTo('body');
            });
        });
    </script>
@endsection