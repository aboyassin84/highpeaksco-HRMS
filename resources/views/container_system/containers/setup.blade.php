@extends('layouts.app')

@section('title', 'إكمال إعداد الحاوية')

@section('content')
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('containers.index') }}">الحاويات</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('containers.show', $container) }}">{{ $container->name }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">إكمال الإعداد</li>
                    </ol>
                </nav>
                <h1 class="mb-0">
                    <i class="fas fa-cogs text-primary me-2"></i>
                    إكمال إعداد الحاوية
                </h1>
                <p class="text-muted mb-0">المرحلة الثانية: أكمل التفاصيل الداخلية للحاوية "{{ $container->name }}"</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('containers.show', $container) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-eye me-2"></i>عرض الحاوية
                </a>
            </div>
        </div>
    </div>

    <!-- ملخص الحاوية -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="border rounded p-3 text-center bg-white">
                                <h6 class="text-primary mb-1">نوع الحاوية</h6>
                                <h5 class="fw-bold mb-0">{{ $container->type }}</h5>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border rounded p-3 text-center bg-white">
                                <h6 class="text-primary mb-1">عدد الغرف</h6>
                                <h5 class="fw-bold mb-0">{{ $container->rooms_count }}</h5>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border rounded p-3 text-center bg-white">
                                <h6 class="text-primary mb-1">الحمامات</h6>
                                <h5 class="fw-bold mb-0">{{ $container->has_bathroom ? 'نعم' : 'لا' }}</h5>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="border rounded p-3 text-center bg-white">
                                <h6 class="text-primary mb-1">المطابخ</h6>
                                <h5 class="fw-bold mb-0">{{ $container->has_kitchen ? 'نعم' : 'لا' }}</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 text-center bg-white">
                                <h6 class="text-primary mb-1">وحدات التكييف</h6>
                                <h5 class="fw-bold mb-0">{{ $container->ac_units }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- نموذج إكمال التفاصيل -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-tasks me-2"></i>تفاصيل الحاوية الداخلية
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('containers.setup.save', $container) }}" id="setupForm">
                        @csrf
                        
                        <!-- تفاصيل الحمامات (إذا كانت الحاوية بها حمام) -->
                        @if($container->has_bathroom)
                        <div class="row mb-5">
                            <div class="col-md-12">
                                <div class="section-header mb-4">
                                    <h5 class="text-primary mb-3 border-bottom pb-2">
                                        <i class="fas fa-bath me-2"></i>تفاصيل الحمامات
                                        <small class="text-muted fs-6">({{ $container->rooms_count }} حمام)</small>
                                    </h5>
                                </div>
                                
                                <div id="bathrooms-container">
                                    @for($i = 1; $i <= $container->rooms_count; $i++)
                                    <div class="card mb-3 bathroom-card" id="bathroom-{{ $i }}">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-toilet me-2 text-primary"></i>
                                                حمام {{ $i }}
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">نوع الحمام <span class="text-danger">*</span></label>
                                                    <select name="bathrooms[{{ $i }}][type]" class="form-select" required>
                                                        <option value="">اختر نوع الحمام</option>
                                                        <option value="كامل">كامل (دش + مرحاض)</option>
                                                        <option value="نصف">نصف حمام (مرحاض فقط)</option>
                                                        <option value="دش_فقط">دش فقط</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <label class="form-label">نوع الدش</label>
                                                    <select name="bathrooms[{{ $i }}][shower_type]" class="form-select">
                                                        <option value="عادي">عادي</option>
                                                        <option value="مسطر">مسطر</option>
                                                        <option value="ساونا">ساونا</option>
                                                        <option value="لا_يوجد">لا يوجد</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <label class="form-label">نوع التسخين</label>
                                                    <select name="bathrooms[{{ $i }}][heating_type]" class="form-select">
                                                        <option value="كهرباء">كهرباء</option>
                                                        <option value="غاز">غاز</option>
                                                        <option value="شمسي">شمسي</option>
                                                        <option value="مركزي">مركزي</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <label class="form-label">حالة السباكة</label>
                                                    <select name="bathrooms[{{ $i }}][plumbing_status]" class="form-select">
                                                        <option value="جيدة">جيدة</option>
                                                        <option value="متوسطة">متوسطة</option>
                                                        <option value="بحاجة_صيانة">بحاجة صيانة</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <label class="form-label">تاريخ آخر صيانة</label>
                                                    <input type="date" name="bathrooms[{{ $i }}][last_maintenance]" 
                                                           class="form-control">
                                                </div>
                                                
                                                <div class="col-md-12">
                                                    <label class="form-label">ملاحظات إضافية</label>
                                                    <textarea name="bathrooms[{{ $i }}][notes]" class="form-control" 
                                                              rows="2" placeholder="ملاحظات خاصة بهذا الحمام"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <!-- تفاصيل المطبخ (إذا كانت الحاوية بها مطبخ) -->
                        @if($container->has_kitchen)
                        <div class="row mb-5">
                            <div class="col-md-12">
                                <div class="section-header mb-4">
                                    <h5 class="text-primary mb-3 border-bottom pb-2">
                                        <i class="fas fa-utensils me-2"></i>تفاصيل المطبخ
                                    </h5>
                                </div>
                                
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">نوع المطبخ</label>
                                                <select name="kitchen_type" class="form-select">
                                                    <option value="كامل">كامل التجهيز</option>
                                                    <option value="بسيط">بسيط</option>
                                                    <option value="صغير">صغير</option>
                                                    <option value="مدمج">مدمج</option>
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <label class="form-label">عدد عيون الموقد</label>
                                                <input type="number" name="kitchen_stove_eyes" class="form-control" 
                                                       min="1" max="6" value="2">
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <label class="form-label">نوع الوقود</label>
                                                <select name="kitchen_fuel_type" class="form-select">
                                                    <option value="غاز">غاز</option>
                                                    <option value="كهرباء">كهرباء</option>
                                                    <option value="سولار">سولار</option>
                                                    <option value="مختلط">مختلط</option>
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input type="checkbox" name="kitchen_has_refrigerator" 
                                                           id="kitchen_has_refrigerator" value="1" class="form-check-input" checked>
                                                    <label for="kitchen_has_refrigerator" class="form-check-label fw-bold">
                                                        يحتوي على ثلاجة
                                                    </label>
                                                </div>
                                                
                                                <div class="form-check mt-2">
                                                    <input type="checkbox" name="kitchen_has_microwave" 
                                                           id="kitchen_has_microwave" value="1" class="form-check-input">
                                                    <label for="kitchen_has_microwave" class="form-check-label fw-bold">
                                                        يحتوي على مايكروويف
                                                    </label>
                                                </div>
                                                
                                                <div class="form-check mt-2">
                                                    <input type="checkbox" name="kitchen_has_dishwasher" 
                                                           id="kitchen_has_dishwasher" value="1" class="form-check-input">
                                                    <label for="kitchen_has_dishwasher" class="form-check-label fw-bold">
                                                        يحتوي على غسالة أطباق
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label class="form-label">خزائن المطبخ</label>
                                                <div class="input-group">
                                                    <input type="number" name="kitchen_cabinets" class="form-control" 
                                                           min="0" value="4">
                                                    <span class="input-group-text">خزانة</span>
                                                </div>
                                                
                                                <label class="form-label mt-3">حالة المطبخ</label>
                                                <select name="kitchen_condition" class="form-select">
                                                    <option value="جديد">جديد</option>
                                                    <option value="جيد">جيد</option>
                                                    <option value="متوسط">متوسط</option>
                                                    <option value="بحاجة_ترميم">بحاجة ترميم</option>
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-12">
                                                <label class="form-label">ملاحظات المطبخ</label>
                                                <textarea name="kitchen_notes" class="form-control" 
                                                          rows="2" placeholder="ملاحظات خاصة بالمطبخ"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <!-- تفاصيل وحدات التكييف (إذا كانت الحاوية بها تكييف) -->
                        @if($container->ac_units > 0)
                        <div class="row mb-5">
                            <div class="col-md-12">
                                <div class="section-header mb-4">
                                    <h5 class="text-primary mb-3 border-bottom pb-2">
                                        <i class="fas fa-snowflake me-2"></i>تفاصيل وحدات التكييف
                                        <small class="text-muted fs-6">({{ $container->ac_units }} وحدة)</small>
                                    </h5>
                                </div>
                                
                                <div id="ac-units-container">
                                    @for($i = 1; $i <= $container->ac_units; $i++)
                                    <div class="card mb-3 ac-unit-card" id="ac-unit-{{ $i }}">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-wind me-2 text-info"></i>
                                                وحدة التكييف {{ $i }}
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-3">
                                                    <label class="form-label">قدرة الوحدة <span class="text-danger">*</span></label>
                                                    <select name="ac_units_details[{{ $i }}][power]" class="form-select" required>
                                                        <option value="">اختر القدرة</option>
                                                        <option value="1">1 حصان</option>
                                                        <option value="1.5" selected>1.5 حصان</option>
                                                        <option value="2">2 حصان</option>
                                                        <option value="2.5">2.5 حصان</option>
                                                        <option value="3">3 حصان</option>
                                                        <option value="5">5 حصان</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="col-md-3">
                                                    <label class="form-label">نوع التكييف <span class="text-danger">*</span></label>
                                                    <select name="ac_units_details[{{ $i }}][type]" class="form-select" required>
                                                        <option value="">اختر النوع</option>
                                                        <option value="سبليت" selected>سبليت</option>
                                                        <option value="شباك">شباك</option>
                                                        <option value="مركزي">مركزي</option>
                                                        <option value="متحرك">متحرك</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="col-md-3">
                                                    <label class="form-label">العلامة التجارية</label>
                                                    <input type="text" name="ac_units_details[{{ $i }}][brand]" 
                                                           class="form-control" placeholder="مثال: LG, Samsung">
                                                </div>
                                                
                                                <div class="col-md-3">
                                                    <label class="form-label">الحالة</label>
                                                    <select name="ac_units_details[{{ $i }}][status]" class="form-select">
                                                        <option value="جديد" selected>جديد</option>
                                                        <option value="مستعمل">مستعمل</option>
                                                        <option value="مجدَّد">مجدَّد</option>
                                                        <option value="بحاجة_صيانة">بحاجة صيانة</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <label class="form-label">تاريخ التركيب</label>
                                                    <input type="date" name="ac_units_details[{{ $i }}][installation_date]" 
                                                           class="form-control">
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <label class="form-label">تاريخ آخر صيانة</label>
                                                    <input type="date" name="ac_units_details[{{ $i }}][last_maintenance]" 
                                                           class="form-control">
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <label class="form-label">فترة الضمان (شهر)</label>
                                                    <input type="number" name="ac_units_details[{{ $i }}][warranty_months]" 
                                                           class="form-control" min="0" value="12">
                                                </div>
                                                
                                                <div class="col-md-12">
                                                    <label class="form-label">ملاحظات</label>
                                                    <textarea name="ac_units_details[{{ $i }}][notes]" class="form-control" 
                                                              rows="1" placeholder="ملاحظات خاصة بهذه الوحدة"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <!-- المفروشات والأثاث -->
                        <div class="row mb-5">
                            <div class="col-md-12">
                                <div class="section-header mb-4">
                                    <h5 class="text-primary mb-3 border-bottom pb-2">
                                        <i class="fas fa-couch me-2"></i>المفروشات والأثاث
                                    </h5>
                                </div>
                                
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">قائمة المفروشات المقترحة حسب نوع الحاوية ({{ $container->type }})</h6>
                                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCustomFurniture()">
                                                <i class="fas fa-plus me-1"></i>إضافة عنصر مخصص
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div id="furniture-container">
                                            <!-- ستتم إضافة العناصر هنا ديناميكياً -->
                                        </div>
                                        <div class="text-center mt-3">
                                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="loadDefaultFurniture()">
                                                <i class="fas fa-download me-1"></i>تحميل الأثاث الافتراضي
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- المواصفات المخصصة -->
                        <div class="row mb-5">
                            <div class="col-md-12">
                                <div class="section-header mb-4">
                                    <h5 class="text-primary mb-3 border-bottom pb-2">
                                        <i class="fas fa-plus-circle me-2"></i>مواصفات إضافية أخرى
                                        <small class="text-muted fs-6">(اختياري)</small>
                                    </h5>
                                </div>
                                
                                <div class="card">
                                    <div class="card-body">
                                        <div id="custom-specifications-container">
                                            <!-- ستتم إضافة الحقول هنا ديناميكياً -->
                                        </div>
                                        
                                        <div class="text-center mt-3">
                                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCustomSpecificationField()">
                                                <i class="fas fa-plus me-1"></i>إضافة مواصفة جديدة
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- التحقق النهائي -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-check-circle me-2"></i>التحقق النهائي
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-check mb-3">
                                            <input type="checkbox" class="form-check-input" id="final_confirmation" required>
                                            <label class="form-check-label fw-bold" for="final_confirmation">
                                                أؤكد أن جميع المعلومات المدخلة صحيحة وكاملة
                                            </label>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <a href="{{ route('containers.show', $container) }}" class="btn btn-outline-secondary">
                                                <i class="fas fa-arrow-left me-2"></i>العودة للحاوية
                                            </a>
                                            
                                            <div>
                                                <button type="button" class="btn btn-warning me-2" onclick="saveAsDraft()">
                                                    <i class="fas fa-save me-2"></i>حفظ كمسودة
                                                </button>
                                                <button type="submit" class="btn btn-success">
                                                    <i class="fas fa-check-circle me-2"></i>إكمال الإعداد
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // البيانات الافتراضية للمفروشات حسب نوع الحاوية
    const furnitureTemplates = {
        'مكتبي': [
            { name: 'مكتب مكتبي كبير', quantity: 1, category: 'أثاث مكتبي', specifications: 'خشب - مقاس 160x80 سم' },
            { name: 'كرسي مكتب مدير', quantity: 1, category: 'أثاث مكتبي', specifications: 'جلد - ضمان 3 سنوات' },
            { name: 'كرسي مكتب موظف', quantity: 2, category: 'أثاث مكتبي', specifications: 'قماش - قابلة للتعديل' },
            { name: 'خزانة ملفات', quantity: 1, category: 'أثاث مكتبي', specifications: '4 أدراج - معدنية' },
            { name: 'طاولة اجتماعات', quantity: 1, category: 'أثاث مكتبي', specifications: 'لستة أشخاص' },
            { name: 'كنبة استقبال', quantity: 1, category: 'أثاث', specifications: '3 مقاعد' }
        ],
        'سكني': [
            { name: 'سرير فردي', quantity: 2, category: 'فرش وأغطية', specifications: 'مقاس 90x200 سم' },
            { name: 'مرتبة', quantity: 2, category: 'فرش وأغطية', specifications: 'سبرنج - سماكة 20 سم' },
            { name: 'وسادة', quantity: 4, category: 'فرش وأغطية', specifications: 'ريش طبيعي' },
            { name: 'خزانة ملابس', quantity: 1, category: 'أثاث', specifications: '3 أبواب - مرايا' },
            { name: 'طاولة طعام', quantity: 1, category: 'أثاث', specifications: 'لأربعة أشخاص' },
            { name: 'كنبة', quantity: 1, category: 'أثاث', specifications: '3 مقاعد' },
            { name: 'سجادة', quantity: 2, category: 'ديكور', specifications: 'صوف - 2x3 متر' }
        ],
        'تخزيني': [
            { name: 'رفوف تخزين معدنية', quantity: 4, category: 'معدات تخزين', specifications: '5 مستويات - قابلة للتعديل' },
            { name: 'خزانة أدوات', quantity: 2, category: 'معدات تخزين', specifications: 'معدنية - مقفلة' },
            { name: 'بالتات بلاستيك', quantity: 10, category: 'معدات تخزين', specifications: 'مقاس قياسي' }
        ],
        'طبي': [
            { name: 'سرير طبي كهربائي', quantity: 2, category: 'معدات طبية', specifications: 'تحكم كهربائي' },
            { name: 'خزانة أدوية', quantity: 1, category: 'معدات طبية', specifications: 'مقفلة - بها أقسام' },
            { name: 'كرسي طبي', quantity: 1, category: 'معدات طبية', specifications: 'قابل للتعديل' },
            { name: 'طاولة كشف', quantity: 1, category: 'معدات طبية', specifications: 'معدنية' }
        ],
        'مخبري': [
            { name: 'طاولة مختبر', quantity: 2, category: 'معدات مخبرية', specifications: 'مقاومة للحرارة' },
            { name: 'خزانة أدوات', quantity: 1, category: 'معدات مخبرية', specifications: 'بها تهوية' },
            { name: 'كرسي مختبر', quantity: 2, category: 'معدات مخبرية', specifications: 'قابل للتدوير' },
            { name: 'خزانة واقية', quantity: 1, category: 'معدات مخبرية', specifications: 'للتجارب الخطرة' }
        ]
    };

    // المتغيرات
    let furnitureCounter = 0;
    let specCounter = 0;

    // تحميل الأثاث الافتراضي حسب نوع الحاوية
    function loadDefaultFurniture() {
        const containerType = "{{ $container->type }}";
        const container = document.getElementById('furniture-container');
        
        if (furnitureTemplates[containerType]) {
            furnitureTemplates[containerType].forEach((item, index) => {
                furnitureCounter++;
                const itemHtml = `
                    <div class="border rounded p-3 mb-2 bg-light" id="furniture-item-${furnitureCounter}">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <input type="text" name="furniture[${furnitureCounter}][name]" 
                                       class="form-control form-control-sm mb-1" value="${item.name}" required>
                                <small class="text-muted">${item.category}</small>
                            </div>
                            <div class="col-md-2">
                                <input type="hidden" name="furniture[${furnitureCounter}][category]" value="${item.category}">
                                <input type="number" name="furniture[${furnitureCounter}][quantity]" 
                                       class="form-control form-control-sm" value="${item.quantity}" min="1" required>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="furniture[${furnitureCounter}][specifications]" 
                                       class="form-control form-control-sm" value="${item.specifications}" placeholder="المواصفات">
                            </div>
                            <div class="col-md-2 text-end">
                                <button type="button" class="btn btn-danger btn-sm" 
                                        onclick="removeFurnitureItem(${furnitureCounter})">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                container.innerHTML += itemHtml;
            });
        } else {
            // إذا لم يكن هناك قالب افتراضي
            container.innerHTML = `
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>
                    لا توجد مفروشات افتراضية لنوع "{{ $container->type }}"
                </div>
            `;
        }
    }

    // إضافة أثاث مخصص
    function addCustomFurniture() {
        furnitureCounter++;
        const container = document.getElementById('furniture-container');
        
        const html = `
            <div class="border rounded p-3 mb-2 bg-light" id="custom-furniture-${furnitureCounter}">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <input type="text" name="furniture[${furnitureCounter}][name]" 
                               class="form-control form-control-sm mb-1" placeholder="اسم العنصر" required>
                        <input type="text" name="furniture[${furnitureCounter}][category]" 
                               class="form-control form-control-sm" placeholder="الفئة">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="furniture[${furnitureCounter}][quantity]" 
                               class="form-control form-control-sm" value="1" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="furniture[${furnitureCounter}][specifications]" 
                               class="form-control form-control-sm" placeholder="المواصفات">
                    </div>
                    <div class="col-md-2 text-end">
                        <button type="button" class="btn btn-danger btn-sm" 
                                onclick="removeFurnitureItem(${furnitureCounter})">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        container.innerHTML += html;
    }

    // إزالة عنصر أثاث
    function removeFurnitureItem(id) {
        const element = document.getElementById(`furniture-item-${id}`) || 
                       document.getElementById(`custom-furniture-${id}`);
        if (element) {
            element.remove();
        }
    }

    // إضافة مواصفات مخصصة
    function addCustomSpecificationField() {
        const container = document.getElementById('custom-specifications-container');
        specCounter++;
        
        const html = `
            <div class="border rounded p-3 mb-2 bg-light" id="custom-spec-${specCounter}">
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <input type="text" name="custom_specifications[${specCounter}][key]" 
                               class="form-control form-control-sm" 
                               placeholder="المفتاح (مثال: نظام الكهرباء)" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="custom_specifications[${specCounter}][value]" 
                               class="form-control form-control-sm" 
                               placeholder="القيمة (مثال: 220 فولت)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="custom_specifications[${specCounter}][description]" 
                               class="form-control form-control-sm" 
                               placeholder="الوصف (اختياري)">
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-danger btn-sm" 
                                onclick="removeCustomSpecification(${specCounter})">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        container.innerHTML += html;
    }

    // إزالة مواصفات مخصصة
    function removeCustomSpecification(id) {
        const element = document.getElementById(`custom-spec-${id}`);
        if (element) {
            element.remove();
        }
    }

    // حفظ كمسودة
    function saveAsDraft() {
        const form = document.getElementById('setupForm');
        const draftInput = document.createElement('input');
        draftInput.type = 'hidden';
        draftInput.name = 'save_as_draft';
        draftInput.value = '1';
        form.appendChild(draftInput);
        form.submit();
    }

    // بدء تشغيل الصفحة
    document.addEventListener('DOMContentLoaded', function() {
        // تحميل الأثاث الافتراضي تلقائياً
        loadDefaultFurniture();
        
        // إضافة مواصفات مخصصة أولية
        addCustomSpecificationField();
        addCustomSpecificationField();
    });
</script>
@endsection