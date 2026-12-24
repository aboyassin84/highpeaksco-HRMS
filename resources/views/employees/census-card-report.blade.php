@extends('layouts.app')

@section('title', 'تقرير بطاقات الحصر')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white py-3 position-relative">
            <h4 class="mb-0 text-center">🪪 تقرير بطاقات الحصر</h4>
        </div>
        <div class="card-body p-4">
            @include('partials.alerts')

            {{-- ============================================ --}}
            {{-- 📊 الإحصائية السريعة --}}
            {{-- ============================================ --}}
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card border-success shadow-sm h-100">
                        <div class="card-body text-center py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-check-circle text-success fs-2 me-2"></i>
                                <div>
                                    <h6 class="card-title text-muted mb-0">✅ سارية</h6>
                                    <h3 class="mb-0 text-success">{{ $valid->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-warning shadow-sm h-100">
                        <div class="card-body text-center py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-clock text-warning fs-2 me-2"></i>
                                <div>
                                    <h6 class="card-title text-muted mb-0">⚠️ على وشك الانتهاء</h6>
                                    <h3 class="mb-0 text-warning">{{ $expiringSoon->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-danger shadow-sm h-100">
                        <div class="card-body text-center py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-times-circle text-danger fs-2 me-2"></i>
                                <div>
                                    <h6 class="card-title text-muted mb-0">❌ منتهية</h6>
                                    <h3 class="mb-0 text-danger">{{ $expired->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-info shadow-sm h-100">
                        <div class="card-body text-center py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-dollar-sign text-info fs-2 me-2"></i>
                                <div>
                                    <h6 class="card-title text-muted mb-0">💰 بدون بطاقة (دولار)</h6>
                                    <h3 class="mb-0 text-info">{{ $noCard->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- تبويبات التقرير --}}
            <ul class="nav nav-tabs nav-fill mb-4" id="censusCardTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active bg-success text-white border-success" id="valid-tab" data-bs-toggle="tab" data-bs-target="#valid" type="button" role="tab">
                        ✅ سارية <span class="badge bg-light text-success ms-1">{{ $valid->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link bg-warning text-dark border-warning" id="expiring-tab" data-bs-toggle="tab" data-bs-target="#expiring" type="button" role="tab">
                        ⚠️ على وشك الانتهاء <span class="badge bg-dark text-warning ms-1">{{ $expiringSoon->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link bg-danger text-white border-danger" id="expired-tab" data-bs-toggle="tab" data-bs-target="#expired" type="button" role="tab">
                        ❌ منتهية <span class="badge bg-light text-danger ms-1">{{ $expired->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link bg-info text-white border-info" id="no-card-tab" data-bs-toggle="tab" data-bs-target="#no-card" type="button" role="tab">
                        💰 بدون بطاقة (بالدولار) <span class="badge bg-light text-info ms-1">{{ $noCard->count() }}</span>
                    </button>
                </li>
            </ul>

            {{-- محتوى التبويبات --}}
            <div class="tab-content" id="censusCardTabsContent">

                {{-- ============================================ --}}
                {{-- التبويب الأول: البطاقات السارية --}}
                {{-- ============================================ --}}
                <div class="tab-pane fade show active" id="valid" role="tabpanel">
                    @if($valid->isNotEmpty())
                    <div class="card border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">✅ بطاقات سارية ({{ $valid->count() }})</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 DataTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">الاسم</th>
                                            <th class="text-center">المشروع</th>
                                            <th class="text-center">القسم</th>
                                            <th class="text-center">تاريخ الإصدار</th>
                                            <th class="text-center">تاريخ الانتهاء</th>
                                            <th class="text-center">متبقٍ</th>
                                            <th class="text-center">الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($valid as $emp)
                                        <tr class="table-success">
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $emp->name }}</td>
                                            <td>{{ $emp->project->name ?? '-' }}</td>
                                            <td>{{ $emp->department->name ?? '-' }}</td>
                                            <td class="text-center">{{ \Carbon\Carbon::make($emp->census_card_issue_date)->format('d/m/Y') }}</td>
                                            <td class="text-center">{{ $emp->expiry_date->format('d/m/Y') }}</td>
                                            <td class="text-center"><span class="badge bg-success">{{ $emp->days_until_expiry }} يومًا</span></td>
                                            <td class="text-center">
                                                <a href="{{ route('employees.show', $emp->id) }}" class="btn btn-sm btn-outline-success">عرض</a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h5 class="text-muted">لا توجد بطاقات سارية حاليًا.</h5>
                    </div>
                    @endif
                </div>

                {{-- ============================================ --}}
                {{-- التبويب الثاني: البطاقات على وشك الانتهاء --}}
                {{-- ============================================ --}}
                <div class="tab-pane fade" id="expiring" role="tabpanel">
                    @if($expiringSoon->isNotEmpty())
                    <div class="card border-warning">
                        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">⚠️ بطاقات على وشك الانتهاء ({{ $expiringSoon->count() }})</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 DataTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">الاسم</th>
                                            <th class="text-center">المشروع</th>
                                            <th class="text-center">القسم</th>
                                            <th class="text-center">تاريخ الإصدار</th>
                                            <th class="text-center">تاريخ الانتهاء</th>
                                            <th class="text-center">تنتهي خلال</th>
                                            <th class="text-center">الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($expiringSoon as $emp)
                                        <tr class="table-warning">
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $emp->name }}</td>
                                            <td>{{ $emp->project->name ?? '-' }}</td>
                                            <td>{{ $emp->department->name ?? '-' }}</td>
                                            <td class="text-center">{{ \Carbon\Carbon::make($emp->census_card_issue_date)->format('d/m/Y') }}</td>
                                            <td class="text-center">{{ $emp->expiry_date->format('d/m/Y') }}</td>
                                            <td class="text-center"><span class="badge bg-danger">{{ $emp->days_until_expiry }} يومًا</span></td>
                                            <td class="text-center">
                                                <a href="{{ route('employees.show', $emp->id) }}" class="btn btn-sm btn-outline-warning">عرض</a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h5 class="text-muted">لا توجد بطاقات على وشك الانتهاء.</h5>
                    </div>
                    @endif
                </div>

                {{-- ============================================ --}}
                {{-- التبويب الثالث: البطاقات المنتهية (محدث) --}}
                {{-- ============================================ --}}
                <div class="tab-pane fade" id="expired" role="tabpanel">
                    @if($expired->isNotEmpty())
                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">❌ بطاقات منتهية الصلاحية ({{ $expired->count() }})</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 DataTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">الاسم</th>
                                            <th class="text-center">المشروع</th>
                                            <th class="text-center">القسم</th>
                                            <th class="text-center">المسمى الوظيفي</th>
                                            <th class="text-center">تاريخ الإصدار</th>
                                            <th class="text-center">تاريخ الانتهاء</th>
                                            <th class="text-center">منتهية منذ</th>
                                            <th class="text-center">رقم الإشاري</th>
                                            <th class="text-center">الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($expired as $emp)
                                        @php
                                            // ✅ استخراج رقم الإشاري من metadata
                                            $referenceNumber = '';
                                            if (!empty($emp->metadata)) {
                                                if (is_string($emp->metadata)) {
                                                    $metadata = json_decode($emp->metadata, true);
                                                } else {
                                                    $metadata = $emp->metadata;
                                                }
                                                $referenceNumber = $metadata['reference_number'] ?? '';
                                            }
                                        @endphp
                                        <tr class="table-danger">
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $emp->name }}</td>
                                            <td>{{ $emp->project->name ?? '-' }}</td>
                                            <td>{{ $emp->department->name ?? '-' }}</td>
                                            <td>{{ $emp->job_title ?? '-' }}</td>
                                            <td class="text-center">{{ \Carbon\Carbon::make($emp->census_card_issue_date)->format('d/m/Y') }}</td>
                                            <td class="text-center">{{ $emp->expiry_date->format('d/m/Y') }}</td>
                                            <td class="text-center"><span class="badge bg-dark">{{ $emp->days_since_expiry }} يومًا</span></td>
                                            <td class="text-center" id="ref-cell-{{ $emp->id }}">
                                                @if(!empty($referenceNumber))
                                                    <span class="badge bg-dark" id="ref-badge-{{ $emp->id }}">{{ $referenceNumber }}</span>
                                                @else
                                                    <span class="text-muted" id="ref-badge-{{ $emp->id }}">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1 flex-wrap">
                                                    <button type="button" class="btn btn-sm btn-primary add-card-btn" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#addCensusCardModal"
                                                            data-id="{{ $emp->id }}"
                                                            data-name="{{ $emp->name }}">
                                                        <i class="fas fa-id-card"></i> إضافة بطاقة
                                                    </button>
                                                    
                                                    {{-- ✅ زر طباعة مع رقم الإشاري --}}
                                                    <button type="button" class="btn btn-sm btn-outline-secondary print-request-btn" 
                                                            data-id="{{ $emp->id }}"
                                                            data-name="{{ $emp->name }}"
                                                            data-phone="{{ $emp->phone }}"
                                                            data-passport="{{ $emp->id_number }}"
                                                            data-nationality="{{ $emp->nationality }}"
                                                            data-project="{{ $emp->project->name ?? 'غير محدد' }}"
                                                            data-department="{{ $emp->department->name ?? 'غير محدد' }}"
                                                            data-job-title="{{ $emp->job_title ?? 'غير محدد' }}"
                                                            data-address="{{ $emp->address ?? 'لم يتم تحديد السكن' }}"
                                                            data-reference="{{ $referenceNumber }}"
                                                            title="طباعة طلب إصدار بطاقة حصر">
                                                        <i class="fas fa-print"></i> طباعة طلب
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h5 class="text-muted">لا توجد بطاقات منتهية الصلاحية.</h5>
                    </div>
                    @endif
                </div>

                {{-- ============================================ --}}
                {{-- التبويب الرابع: الموظفين النشطين بالدولار بدون بطاقة حصر --}}
                {{-- ============================================ --}}
{{-- التبويب الرابع: الموظفين النشطين بدون بطاقة حصر (جميع الجنسيات ما عدا ليبيا) --}}
<div class="tab-pane fade" id="no-card" role="tabpanel">
    @if($noCard->isNotEmpty())
    <div class="card border-info">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">💰 الموظفين النشطين بدون بطاقة حصر ({{ $noCard->count() }})</h5>
            
            {{-- ✅ فلتر العملة --}}
            <div class="d-flex align-items-center gap-2">
                <span class="text-white fw-bold" style="font-size: 14px;">العملة:</span>
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('census-cards.report', ['currency_filter' => 'all', '_token' => csrf_token()]) }}" 
                       class="btn btn-light {{ $currencyFilter == 'all' ? 'active fw-bold' : '' }}">
                        <i class="fas fa-globe"></i> الكل
                    </a>
                    <a href="{{ route('census-cards.report', ['currency_filter' => 'USD', '_token' => csrf_token()]) }}" 
                       class="btn btn-light {{ $currencyFilter == 'USD' ? 'active fw-bold' : '' }}">
                        <i class="fas fa-dollar-sign"></i> دولار فقط
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 DataTable">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">الاسم</th>
                            <th class="text-center">المشروع</th>
                            <th class="text-center">القسم</th>
                            <th class="text-center">المسمى الوظيفي</th>
                            <th class="text-center">الجنسية</th>
                            <th class="text-center">العملة</th>
                            <th class="text-center">الراتب</th>
                            <th class="text-center">تاريخ التعيين</th>
                            <th class="text-center">رقم الإشاري</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($noCard as $emp)
                        @php
                            // ✅ استخراج رقم الإشاري من metadata
                            $referenceNumber = '';
                            if (!empty($emp->metadata)) {
                                if (is_string($emp->metadata)) {
                                    $metadata = json_decode($emp->metadata, true);
                                } else {
                                    $metadata = $emp->metadata;
                                }
                                $referenceNumber = $metadata['reference_number'] ?? '';
                            }
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $emp->name }}</td>
                            <td>{{ $emp->project->name ?? '-' }}</td>
                            <td>{{ $emp->department->name ?? '-' }}</td>
                            <td>{{ $emp->job_title ?? '-' }}</td>
                            <td>
                                @if($emp->nationality == 'ليبيا')
                                    <span class="badge bg-warning text-dark">🇱🇾 ليبي</span>
                                @else
                                    <span class="badge bg-secondary">{{ $emp->nationality ?? 'غير محدد' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($emp->currency == 'USD')
                                    <span class="badge bg-success">💰 دولار</span>
                                @else
                                    <span class="badge bg-primary">🇱🇾 دينار</span>
                                @endif
                            </td>
                            <td class="text-center">{{ number_format($emp->base_salary, 2) }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::make($emp->hire_date)->format('d/m/Y') }}</td>
                            <td class="text-center" id="ref-cell-{{ $emp->id }}">
                                @if(!empty($referenceNumber))
                                    <span class="badge bg-dark" id="ref-badge-{{ $emp->id }}">{{ $referenceNumber }}</span>
                                @else
                                    <span class="text-muted" id="ref-badge-{{ $emp->id }}">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1 flex-wrap">
                                    <button type="button" class="btn btn-sm btn-primary add-card-btn" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#addCensusCardModal"
                                            data-id="{{ $emp->id }}"
                                            data-name="{{ $emp->name }}">
                                        <i class="fas fa-id-card"></i> إضافة بطاقة
                                    </button>
                                    
                                    {{-- ✅ زر طباعة مع رقم الإشاري --}}
                                    <button type="button" class="btn btn-sm btn-outline-secondary print-request-btn" 
                                            data-id="{{ $emp->id }}"
                                            data-name="{{ $emp->name }}"
                                            data-phone="{{ $emp->phone }}"
                                            data-passport="{{ $emp->id_number }}"
                                            data-nationality="{{ $emp->nationality }}"
                                            data-project="{{ $emp->project->name ?? 'غير محدد' }}"
                                            data-department="{{ $emp->department->name ?? 'غير محدد' }}"
                                            data-job-title="{{ $emp->job_title ?? 'غير محدد' }}"
                                            data-address="{{ $emp->address ?? 'لم يتم تحديد السكن' }}"
                                            data-reference="{{ $referenceNumber }}"
                                            title="طباعة طلب إصدار بطاقة حصر">
                                        <i class="fas fa-print"></i> طباعة طلب
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
        <h5 class="text-muted">لا يوجد موظفين نشطين بدون بطاقة حصر.</h5>
    </div>
    @endif
</div>
</div>{{-- نهاية tab-content --}}

        </div>{{-- نهاية card-body --}}
    </div>{{-- نهاية card --}}
</div>{{-- نهاية container --}}

{{-- ============================================ --}}
{{-- مودال إضافة بطاقة حصر + رقم الإشاري --}}
{{-- ============================================ --}}
<div class="modal fade" id="addCensusCardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-id-card"></i> إضافة بطاقة حصر
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addCensusCardForm" action="{{ route('employees.add-census-card') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">👤 الموظف</label>
                        <input type="text" id="employee_name_display" class="form-control" readonly style="background-color: #e9ecef; cursor: not-allowed;">
                        <input type="hidden" name="employee_id" id="employee_id_input">
                    </div>
                    <div class="mb-3">
                        <label for="census_card_issue_date" class="form-label fw-bold">📅 تاريخ إصدار البطاقة</label>
                        <input type="date" name="census_card_issue_date" id="census_card_issue_date" 
                               class="form-control" required>
                        <small class="text-muted">📌 تاريخ انتهاء البطاقة سيكون تلقائياً بعد سنة من تاريخ الإصدار</small>
                    </div>
                    
                    {{-- ✅ حقل رقم الإشاري --}}
                    <div class="mb-3">
                        <label for="reference_number" class="form-label fw-bold">📋 رقم الإشاري</label>
                        <input type="text" name="reference_number" id="reference_number_input" 
                               class="form-control" placeholder="أدخل رقم الإشاري...">
                        <small class="text-muted">📌 سيتم حفظ رقم الإشاري مع البطاقة</small>
                    </div>
                    
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle"></i>
                        <strong>ملاحظة:</strong> تاريخ الانتهاء سيتم حسابه تلقائياً = تاريخ الإصدار + سنة واحدة
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> حفظ البطاقة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* تخصيص ألوان التبويبات */
    .nav-tabs .nav-link {
        font-weight: 600;
        padding: 12px 20px;
        border-radius: 8px 8px 0 0;
        margin-right: 4px;
        transition: all 0.3s ease;
    }

    .nav-tabs .nav-link:not(.active) {
        background-color: #f8f9fa !important;
        color: #333 !important;
        border-color: #dee2e6 !important;
    }

    .nav-tabs .nav-link:not(.active):hover {
        background-color: #e9ecef !important;
        transform: translateY(-2px);
    }

    .nav-tabs .nav-link.active {
        font-weight: 700;
        border-bottom: 3px solid !important;
    }

    /* التبويب الأول - أخضر */
    .nav-tabs .nav-link.active.bg-success {
        background-color: #28a745 !important;
        color: #ffffff !important;
        border-color: #28a745 !important;
    }

    /* التبويب الثاني - أصفر */
    .nav-tabs .nav-link.bg-warning {
        background-color: #ffc107 !important;
        color: #212529 !important;
        border-color: #ffc107 !important;
    }
    .nav-tabs .nav-link.bg-warning.active {
        background-color: #e0a800 !important;
        color: #212529 !important;
        border-color: #e0a800 !important;
    }

    /* التبويب الثالث - أحمر */
    .nav-tabs .nav-link.active.bg-danger {
        background-color: #dc3545 !important;
        color: #ffffff !important;
        border-color: #dc3545 !important;
    }

    /* التبويب الرابع - أزرق معلومات */
    .nav-tabs .nav-link.active.bg-info {
        background-color: #17a2b8 !important;
        color: #ffffff !important;
        border-color: #17a2b8 !important;
    }

    /* تحسين ظهور الـ Badge داخل التبويبات */
    .nav-tabs .nav-link .badge {
        font-size: 0.8rem;
        padding: 4px 10px;
        border-radius: 20px;
    }

    /* تحسين التبويبات على الشاشات الصغيرة */
    @media (max-width: 768px) {
        .nav-tabs .nav-link {
            font-size: 0.8rem;
            padding: 8px 10px;
        }
        .nav-tabs .nav-link .badge {
            font-size: 0.7rem;
            padding: 2px 8px;
        }
    }

    /* تنسيق حقل الموظف للقراءة فقط */
    #employee_name_display {
        background-color: #f8f9fa !important;
        color: #495057 !important;
        font-weight: 600;
        border: 1px solid #ced4da;
        cursor: not-allowed;
    }

    /* تحسين الإحصائية */
    .card .card-body .fs-2 {
        font-size: 1.8rem;
    }
    .card .card-body h3 {
        font-weight: 700;
    }
    .card .card-body h6 {
        font-size: 0.8rem;
        font-weight: 600;
    }
    .card .card-body .d-flex {
        gap: 10px;
    }

    @media (max-width: 576px) {
        .card .card-body .fs-2 {
            font-size: 1.2rem;
        }
        .card .card-body h3 {
            font-size: 1.3rem;
        }
        .card .card-body h6 {
            font-size: 0.65rem;
        }
    }

    /* تنسيق حقل رقم الإشاري في الطباعة */
    #print_reference_input {
        width: 80%;
        padding: 12px;
        font-size: 18px;
        border: 2px solid #c9a84c;
        border-radius: 8px;
        text-align: center;
        margin: 20px 0;
    }
    #print_reference_input:focus {
        outline: none;
        border-color: #b8963a;
        box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.3);
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {

        // =============================================
        // عند الضغط على زر إضافة بطاقة - تعبئة بيانات المودال
        // =============================================
        $(document).on('click', '.add-card-btn', function(e) {
            e.preventDefault();
            
            var employeeId = $(this).data('id');
            var employeeName = $(this).data('name');
            
            if (employeeId && employeeName) {
                $('#employee_id_input').val(employeeId);
                $('#employee_name_display').val(employeeName);
                
                var today = new Date().toISOString().split('T')[0];
                $('#census_card_issue_date').val(today);
                $('#reference_number_input').val('');
            } else {
                alert('❌ حدث خطأ: بيانات الموظف غير مكتملة.');
            }
        });

        // =============================================
        // تنظيف المودال عند الإغلاق
        // =============================================
        $('#addCensusCardModal').on('hidden.bs.modal', function () {
            $('#employee_id_input').val('');
            $('#employee_name_display').val('');
            $('#census_card_issue_date').val('');
            $('#reference_number_input').val('');
        });

        // =============================================
        // حفظ رقم الإشاري مع البطاقة
        // =============================================
        $('#addCensusCardForm').on('submit', function(e) {
            var employeeId = $('#employee_id_input').val();
            if (!employeeId) {
                e.preventDefault();
                alert('❌ حدث خطأ: لم يتم تحديد الموظف.');
                return false;
            }
            
            var referenceNumber = $('#reference_number_input').val().trim();
            if (referenceNumber) {
                e.preventDefault();
                
                var saveUrl = '{{ route("employees.save-reference") }}';
                
                $.ajax({
                    url: saveUrl,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        employee_id: employeeId,
                        reference_number: referenceNumber
                    },
                    success: function(response) {
                        if (response.success) {
                            // ✅ تحديث الـ data-reference في زر الطباعة
                            var $btn = $('.print-request-btn[data-id="' + employeeId + '"]');
                            $btn.attr('data-reference', referenceNumber);
                            
                            // ✅ تحديث عرض رقم الإشاري في الجدول
                            $('#ref-badge-' + employeeId).html(referenceNumber);
                            $('#ref-badge-' + employeeId).removeClass('text-muted').addClass('badge bg-dark');
                            
                            // ✅ إعادة تحميل الصفحة بعد 1 ثانية
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        } else {
                            alert('❌ فشل حفظ رقم الإشاري: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('❌ حدث خطأ في حفظ رقم الإشاري');
                        console.error(xhr.responseText);
                    }
                });
            }
        });

// =============================================
// طباعة طلب إصدار بطاقة حصر
// =============================================
$(document).on('click', '.print-request-btn', function(e) {
    e.preventDefault();

    var emp = {
        id: $(this).data('id'),
        name: $(this).data('name') || 'غير محدد',
        phone: $(this).data('phone') || 'غير محدد',
        passport: $(this).data('passport') || 'غير محدد',
        nationality: $(this).data('nationality') || 'غير محدد',
        project: $(this).data('project') || 'غير محدد',
        department: $(this).data('department') || 'غير محدد',
        jobTitle: $(this).data('job-title') || 'غير محدد',
        address: $(this).data('address') || 'لم يتم تحديد السكن',
        reference: $(this).data('reference') || ''
    };

    // ✅ التحقق من وجود رقم إشاري
    var hasReference = false;
    var referenceValue = '';
    
    if (emp.reference !== null && emp.reference !== undefined && emp.reference !== '') {
        var refStr = String(emp.reference).trim();
        if (refStr !== '' && refStr !== '0' && refStr !== 'null' && refStr !== 'undefined') {
            hasReference = true;
            referenceValue = refStr;
        }
    }

      // إذا كان الـ data-reference فارغاً، حاول جلب الرقم من عمود الجدول
    if (!hasReference) {
        var $row = $(this).closest('tr');
        
        // ✅ قراءة رقم الإشاري من span يحمل id يبدأ بـ "ref-badge-"
        var cellText = '';
        var $refBadge = $row.find('span[id^="ref-badge-"]');
        if ($refBadge.length > 0) {
            cellText = $refBadge.text().trim();
        }
        
        if (cellText && cellText !== '-' && cellText !== '' && cellText !== 'غير محدد') {
            referenceValue = cellText;
            hasReference = true;
            $(this).attr('data-reference', cellText);
        }
    }

    if (emp.address === 'other' || emp.address === 'Other' || emp.address === 'OTHER') {
        emp.address = 'لم يتم تحديد السكن';
    }

    // ✅ إذا لم يكن هناك رقم إشاري، نطلب إدخاله
    if (!hasReference) {
        var refWindow = window.open('', '_blank', 'width=500,height=380');
        refWindow.document.write(`
            <html dir="rtl">
            <head>
                <title>إدخال رقم الإشاري</title>
                <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;800;900&display=swap" rel="stylesheet">
                <style>
                    body { 
                        font-family: 'Tajawal', sans-serif; 
                        padding: 30px; 
                        text-align: center; 
                        background: #f5f5f5; 
                        margin: 0;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        min-height: 100vh;
                    }
                    .container {
                        background: #ffffff;
                        padding: 40px 35px;
                        border-radius: 16px;
                        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
                        max-width: 450px;
                        width: 100%;
                    }
                    h3 { 
                        color: #c9a84c; 
                        font-weight: 900;
                        font-size: 22px;
                        margin-bottom: 10px;
                    }
                    p { 
                        color: #555; 
                        font-size: 16px;
                        margin-bottom: 25px;
                    }
                    p strong {
                        color: #0a0a0a;
                    }
                    input { 
                        width: 90%; 
                        padding: 14px 18px; 
                        font-size: 18px; 
                        border: 2px solid #c9a84c; 
                        border-radius: 10px; 
                        text-align: center; 
                        margin: 10px 0 20px 0;
                        font-family: 'Tajawal', sans-serif;
                        transition: border-color 0.3s;
                    }
                    input:focus {
                        outline: none;
                        border-color: #b8963a;
                        box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.2);
                    }
                    .btn-group {
                        display: flex;
                        gap: 10px;
                        justify-content: center;
                        flex-wrap: wrap;
                    }
                    button { 
                        padding: 12px 35px; 
                        border: none; 
                        border-radius: 8px; 
                        font-size: 16px; 
                        font-weight: 700; 
                        cursor: pointer; 
                        font-family: 'Tajawal', sans-serif;
                        transition: all 0.3s;
                    }
                    .btn-print { 
                        background: #c9a84c; 
                        color: #0a0a0a; 
                    }
                    .btn-print:hover { 
                        background: #dbb95e; 
                        transform: translateY(-2px);
                    }
                    .btn-cancel { 
                        background: #eee; 
                        color: #333; 
                    }
                    .btn-cancel:hover { 
                        background: #ddd; 
                    }
                    .icon {
                        font-size: 48px;
                        margin-bottom: 10px;
                    }
                    .warning-text {
                        color: #dc3545;
                        font-size: 14px;
                        margin-bottom: 15px;
                        background: #fff3f3;
                        padding: 10px;
                        border-radius: 8px;
                        border-right: 4px solid #dc3545;
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="icon">📋</div>
                    <h3>أدخل رقم الإشاري</h3>
                    <div class="warning-text">
                        ⚠️ هذا الموظف ليس لديه رقم إشاري مسجل مسبقاً
                    </div>
                    <p>للموظف: <strong>${emp.name}</strong></p>
                    <input type="text" id="ref_input" placeholder="أدخل رقم الإشاري..." autofocus>
                    <div class="btn-group">
                        <button class="btn-print" onclick="saveAndPrint()">🖨️ طباعة</button>
                        <button class="btn-cancel" onclick="window.close()">✖ إلغاء</button>
                    </div>
                </div>
                <script>
                    var csrfToken = '{{ csrf_token() }}';
                    var saveUrl = '{{ route("employees.save-reference") }}';
                    var employeeId = ${emp.id};

                    document.getElementById('ref_input').focus();
                    document.getElementById('ref_input').addEventListener('keypress', function(e) {
                        if (e.key === 'Enter') {
                            saveAndPrint();
                        }
                    });

                    function saveAndPrint() {
                        var ref = document.getElementById('ref_input').value.trim();
                        if (!ref) {
                            alert('❌ يرجى إدخال رقم الإشاري');
                            document.getElementById('ref_input').focus();
                            return;
                        }
                        
                        // ✅ حفظ رقم الإشاري في قاعدة البيانات
                        fetch(saveUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({
                                employee_id: employeeId,
                                reference_number: ref
                            })
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.text().then(text => {
                                    throw new Error('❌ خطأ في الخادم: ' + text);
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                // ✅ تحديث الـ UI في النافذة الأصلية
                                if (window.opener) {
                                    var $btn = window.opener.$('.print-request-btn[data-id="' + employeeId + '"]');
                                    $btn.attr('data-reference', ref);
                                    window.opener.$('#ref-badge-' + employeeId).html(ref);
                                    window.opener.$('#ref-badge-' + employeeId).removeClass('text-muted').addClass('badge bg-dark');
                                }
                                // ✅ طباعة مباشرة مع الرقم الجديد
                                window.opener.printWithReference(employeeId, ref);
                                window.close();
                            } else {
                                alert('❌ فشل حفظ رقم الإشاري: ' + (data.message || 'خطأ غير معروف'));
                            }
                        })
                        .catch(function(error) {
                            console.error('❌ خطأ:', error);
                            alert('❌ حدث خطأ: ' + error.message);
                        });
                    }
                <\/script>
            </body>
            </html>
        `);
        refWindow.document.close();
        return;
    }

    // ✅ يوجد رقم إشاري - طباعة مباشرة
    printWithReference(emp.id, referenceValue);
});
// =============================================
// دالة الطباعة مع رقم الإشاري - إغلاق تلقائي بعد الطباعة
// =============================================
window.printWithReference = function(employeeId, referenceNumber) {
    var $btn = $('.print-request-btn[data-id="' + employeeId + '"]');
    var empName = $btn.data('name') || 'غير محدد';
    var empPhone = $btn.data('phone') || 'غير محدد';
    var empPassport = $btn.data('passport') || 'غير محدد';
    var empNationality = $btn.data('nationality') || 'غير محدد';
    var empAddress = $btn.data('address') || 'لم يتم تحديد السكن';
    var empJobTitle = $btn.data('job-title') || 'غير محدد';

    if (empAddress === 'other' || empAddress === 'Other' || empAddress === 'OTHER') {
        empAddress = 'لم يتم تحديد السكن';
    }

    var today = new Date();
    var months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
                  'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    var formattedDate = today.getDate() + ' ' + months[today.getMonth()] + ' ' + today.getFullYear();

    // ✅ التحقق من وجود رقم إشاري
    var displayReference = referenceNumber && referenceNumber.trim() !== '' && referenceNumber !== 'null' && referenceNumber !== 'undefined' 
        ? referenceNumber 
        : '................'; // إذا لم يكن هناك رقم إشاري، نضع نقاطاً

    var company = {
        name: '{{ config('app.company_name', 'شركة القمم العالمية القابضة للمقاولات والاستثمار العقاري') }}',
        address: 'بنغازي - ليبيا',
        phone: '21591499999+',
        phone2: '21591444444+',
        email: 'info@highpeakso.com',
        logo: '{{ asset('img/logoo.jpg') }}'
    };

    var printContent = `
        <div style="max-width:210mm;width:100%;margin:0 auto;padding:0;background:#ffffff;font-family:'Tajawal','Amiri',serif;color:#1a1a1a;box-shadow:0 20px 60px rgba(0,0,0,0.3);border-radius:8px;overflow:hidden;position:relative;">

            <div style="background:linear-gradient(135deg,#0a0a0a 0%,#1a1a1a 100%);padding:25px 40px 20px 40px;border-bottom:5px solid #c9a84c;position:relative;">
                <div style="position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#c9a84c,#f0d080,#c9a84c);"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:20px;position:relative;z-index:1;">
                    <div style="display:flex;align-items:center;gap:20px;flex:1;">
                        <div style="position:relative;flex-shrink:0;">
                            <div style="width:75px;height:75px;border:3px solid #c9a84c;border-radius:50%;display:flex;align-items:center;justify-content:center;overflow:hidden;background:rgba(201,168,76,0.08);position:relative;">
                                <img src="${company.logo}" alt="شعار الشركة" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                <div style="position:absolute;top:-4px;left:-4px;right:-4px;bottom:-4px;border-radius:50%;border:1px dashed rgba(201,168,76,0.3);"></div>
                            </div>
                        </div>
                        <div style="color:#ffffff;flex:1;">
                            <div style="font-size:20px;font-weight:900;color:#ffffff;margin:0;font-family:'Tajawal','Amiri',sans-serif;letter-spacing:0.5px;line-height:1.3;">${company.name}</div>
                            <div style="font-size:13px;color:#b8b8b8;font-weight:500;margin-top:2px;font-family:'Tajawal',sans-serif;">${company.address}</div>
                            <div style="font-size:11px;color:#8a8a8a;margin-top:4px;display:flex;gap:15px;flex-wrap:wrap;font-family:'Tajawal',sans-serif;font-weight:500;">
                                <span style="color:#aaa;display:flex;align-items:center;gap:4px;font-weight:500;">📞 ${company.phone}</span>
                                <span style="color:#aaa;display:flex;align-items:center;gap:4px;font-weight:500;">📞 ${company.phone2}</span>
                                <span style="color:#aaa;display:flex;align-items:center;gap:4px;font-weight:500;">✉️ ${company.email}</span>
                            </div>
                        </div>
                    </div>
                    <div style="text-align:left;color:#c9a84c;font-size:13px;line-height:2.2;min-width:130px;border-right:2px solid rgba(201,168,76,0.4);padding-right:15px;font-family:'Tajawal',sans-serif;">
                        <div><span style="color:#888;font-weight:500;font-size:12px;">التاريخ:</span> <span style="color:#c9a84c;font-weight:800;font-size:13px;letter-spacing:0.5px;">${formattedDate}</span></div>
                        <div><span style="color:#888;font-weight:500;font-size:12px;">رقم الإشاري:</span> <span style="color:#c9a84c;font-weight:800;font-size:13px;letter-spacing:0.5px;">${displayReference}</span></div>
                        <div><span style="color:#888;font-weight:500;font-size:12px;">المرجع:</span> <span style="color:#c9a84c;font-weight:800;font-size:13px;letter-spacing:0.5px;">..............</span></div>
                    </div>
                </div>
            </div>

            <div style="padding:35px 45px 30px 45px;background:#ffffff;">
                <div style="margin-bottom:22px;padding:12px 20px;background:linear-gradient(135deg,#fbf9f4 0%,#f5f0e6 100%);border-right:5px solid #c9a84c;border-radius:4px;position:relative;">
                    <h3 style="font-size:17px;font-weight:900;color:#0a0a0a;margin:0;font-family:'Tajawal','Amiri',sans-serif;">➡️ إلى <span style="color:#c9a84c;font-weight:900;">الأخوة / لجنة الحصر الأمني للوافدين الأجانب</span></h3>
                </div>
                <div style="font-size:16px;margin-bottom:18px;color:#0a0a0a;font-weight:800;font-family:'Tajawal',sans-serif;letter-spacing:0.5px;">بعد التحية...</div>
                <div style="font-size:16px;line-height:2.4;color:#1a1a1a;margin-bottom:14px;text-align:justify;font-family:'Tajawal',sans-serif;font-weight:500;">
                    نحن شركة القمم العالية القابضة للمقاولات والاستثمار العقاري ومقرها (بنغازي)،
                    بأنها تعمل على تأهيل عدة مشروعات تحت إشراف صندوق التنمية وإعادة إعمار ليبيا.
                </div>
                <div style="font-size:17px;line-height:2.4;color:#1a1a1a;margin-bottom:14px;text-align:justify;font-family:'Tajawal',sans-serif;font-weight:600;">
                    تُفيدكم بأن الموظف <span style="color:#c9a84c;font-weight:900;font-size:17px;font-family:'Tajawal',sans-serif;">${empName}</span> - 
                    ${empNationality !== 'غير محدد' ? `<span style="color:#c9a84c;font-weight:800;">${empNationality}</span> الجنسية` : ''} - 
                </div>
                <ul style="margin:16px 25px 16px 0;padding:0;list-style:none;font-size:16px;line-height:2.4;font-family:'Tajawal',sans-serif;">
                    <li style="padding:2px 0;display:flex;align-items:baseline;gap:6px;">
                        <span style="font-weight:800;color:#0a0a0a;min-width:130px;font-family:'Tajawal',sans-serif;font-size:15px;">رقم جواز السفر:</span>
                        <span style="color:#c9a84c;font-weight:800;font-size:17px;font-family:'Tajawal',sans-serif;">${empPassport}</span>
                    </li>
                    <li style="padding:2px 0;display:flex;align-items:baseline;gap:6px;">
                        <span style="font-weight:800;color:#0a0a0a;min-width:130px;font-family:'Tajawal',sans-serif;font-size:15px;">المسمى الوظيفي:</span>
                        <span style="color:#1a1a1a;font-weight:600;font-size:16px;">${empJobTitle}</span>
                    </li>
                    <li style="padding:2px 0;display:flex;align-items:baseline;gap:6px;">
                        <span style="font-weight:800;color:#0a0a0a;min-width:130px;font-family:'Tajawal',sans-serif;font-size:15px;">رقم الهاتف:</span>
                        <span style="color:#c9a84c;font-weight:800;font-size:17px;font-family:'Tajawal',sans-serif;">${empPhone}</span>
                    </li>
                </ul>
                <div style="font-size:16px;line-height:2.4;color:#1a1a1a;margin-bottom:14px;text-align:justify;font-family:'Tajawal',sans-serif;font-weight:500;">
                    يعمل لدينا ويقيم في موقع سكن الشركة بمنطقة <span style="color:#c9a84c;font-weight:900;font-size:17px;font-family:'Tajawal',sans-serif;">${empAddress}</span>.
                </div>
                <div style="font-size:16px;line-height:2.4;text-align:justify;margin:16px 0 10px;font-family:'Tajawal',sans-serif;padding:8px 0;font-weight:500;">
                    وعليه نأمل منكم التكرم <strong style="color:#c9a84c;font-weight:900;font-size:16px;font-family:'Tajawal',sans-serif;">بالموافقة على إصدار بطاقة الحصر</strong> الخاصة به،
                    وذلك لاستكمال الإجراءات اللازمة حسب المتبع.
                </div>
                <div style="font-size:17px;font-weight:800;color:#0a0a0a;margin-top:25px;text-align:center;letter-spacing:0.5px;padding-top:12px;border-top:2px solid #f0ede6;font-family:'Tajawal',sans-serif;">
                    <span style="color:#c9a84c;font-size:20px;font-weight:900;">و</span>نفضلوا بقبول فائق الاحترام والتقدير...
                </div>
                <div style="margin-top:40px;padding-top:20px;border-top:2px solid #c9a84c;display:flex;justify-content:space-between;align-items:flex-end;gap:20px;">
                    <div style="text-align:center;min-width:160px;flex:1;">
                        <div style="width:150px;border-bottom:2px solid #0a0a0a;margin:25px auto 6px;"></div>
                        <div style="font-weight:900;color:#0a0a0a;font-size:15px;font-family:'Tajawal',sans-serif;">محمد حمزة المساري</div>
                        <div style="font-size:13px;color:#666;font-weight:600;font-family:'Tajawal',sans-serif;">مدير إدارة الشؤون الإدارية</div>
                    </div>
                    <div style="text-align:center;min-width:160px;flex:1;">
                        <div style="width:150px;border-bottom:2px solid #0a0a0a;margin:25px auto 6px;"></div>
                        <div style="font-weight:900;color:#0a0a0a;font-size:15px;font-family:'Tajawal',sans-serif;">....................</div>
                        <div style="font-size:13px;color:#666;font-weight:600;font-family:'Tajawal',sans-serif;">التوقيع / الختم</div>
                    </div>
                </div>
                <div style="margin-top:25px;padding-top:12px;border-top:1px solid #e8e4dc;font-size:12px;color:#999;text-align:center;font-family:'Tajawal',sans-serif;font-weight:500;">
                    <div style="font-size:12px;color:#888;margin-bottom:4px;">
                        📌 صورة إلى: الصادر العام · الملف الدوري العام
                    </div>
                </div>
            </div>
        </div>
    `;

    var printWindow = window.open('', '_blank', 'width=900,height=700');
    printWindow.document.write('<!DOCTYPE html><html dir="rtl"><head><title>طباعة طلب إصدار بطاقة حصر</title>');
    printWindow.document.write('<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&family=Amiri:wght@400;700&display=swap" rel="stylesheet">');
    printWindow.document.write(`
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            html, body {
                margin: 0;
                padding: 0;
                width: 100%;
                min-height: 100%;
                background: #f0f0f0;
                direction: rtl;
                font-family: 'Tajawal', 'Amiri', serif;
            }
            .no-print {
                text-align: center;
                padding: 15px;
                background: #fff;
                border-bottom: 2px solid #ddd;
                position: sticky;
                top: 0;
                z-index: 1000;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .no-print button {
                padding: 10px 30px;
                border: none;
                border-radius: 6px;
                font-size: 15px;
                font-weight: 700;
                cursor: pointer;
                font-family: 'Tajawal', sans-serif;
                margin: 0 8px;
            }
            .no-print .btn-print {
                background: #c9a84c;
                color: #0a0a0a;
            }
            .no-print .btn-print:hover {
                background: #dbb95e;
            }
            .no-print .btn-close {
                background: #333;
                color: #fff;
            }
            .no-print .btn-close:hover {
                background: #555;
            }
            @media print {
                html, body {
                    background: #fff !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    width: 100% !important;
                    height: 100% !important;
                }
                .no-print {
                    display: none !important;
                }
                @page {
                    margin: 0 !important;
                    padding: 0 !important;
                    size: A4 portrait;
                }
            }
        </style>
    `);
    printWindow.document.write('</head><body>');
    printWindow.document.write(`
        <div class="no-print">
            <button class="btn-print" onclick="window.print()">🖨️ طباعة</button>
            <button class="btn-close" onclick="window.close()">✖ إغلاق</button>
        </div>
    `);
    printWindow.document.write(printContent);
    printWindow.document.write('</body></html>');
    printWindow.document.close();

    // ✅ إغلاق النافذة تلقائياً بعد الطباعة
    printWindow.onload = function() {
        setTimeout(function() {
            printWindow.print();
            
            setTimeout(function() {
                if (printWindow && !printWindow.closed) {
                    printWindow.close();
                }
            }, 2000);
        }, 500);
    };

    setTimeout(function() {
        if (printWindow && !printWindow.closed) {
            printWindow.close();
        }
    }, 8000);
};    });
</script>
@endsection