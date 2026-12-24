@extends('layouts.app')

@section('title', 'إدارة إعدادات المكافآت والجزاءات')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <!-- رأس الصفحة -->
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">⚙ إدارة إعدادات المكافآت والجزاءات</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')

                    <h5 class="mt-4">⚙ إعدادات المكافآت والجزاءات</h5>
                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="accordion" id="settingsAccordion">
                            <div class="accordion-item border-0 shadow-sm rounded-3">
                                <h2 class="accordion-header" id="allSettingsHeader">
                                    <button class="accordion-button bg-primary text-white fw-bold rounded-top"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#allSettingsCollapse"
                                        aria-expanded="true" aria-controls="allSettingsCollapse">
                                        <i class="fas fa-cogs me-2"></i>جميع إعدادات المكافآت والجزاءات
                                    </button>
                                </h2>
                                <div id="allSettingsCollapse" class="accordion-collapse collapse "
                                    aria-labelledby="allSettingsHeader" data-bs-parent="#settingsAccordion">
                                    <div class="accordion-body p-4">
                                        <div class="row g-4">
                                            <!-- بطاقة: مكافآت العمل الإضافي -->
                                            <div class="col-md-6">
                                                <div
                                                    class="card h-100 border-0 shadow-sm rounded-3 {{ \App\Models\Setting::isOvertimeBonusEnabled() ? 'border-start border-success border-4' : 'border-start border-danger border-4' }} transition-all">
                                                    <div class="card-body p-4">
                                                        <h5 class="card-title mb-3 fw-bold text-dark"><i
                                                                class="fas fa-clock me-2 text-primary"></i>مكافآت ساعات
                                                            العمل الإضافي</h5>
                                                        <div class="row align-items-center">
                                                            <div class="col-12 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="enable_overtime_bonus"
                                                                        id="enableOvertimeBonus" value="true"
                                                                        {{ \App\Models\Setting::isOvertimeBonusEnabled() ? 'checked' : '' }}>
                                                                    <label class="form-check-label fw-bold"
                                                                        for="enableOvertimeBonus">
                                                                        <i
                                                                            class="fas fa-toggle-on me-1 text-success"></i>تفعيل
                                                                        مكافآت ساعات العمل الإضافي
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <label class="form-label fw-bold"><i
                                                                        class="fas fa-coins me-1 text-warning"></i>معدل
                                                                    المكافأة للساعة:</label>
                                                                <div class="d-flex flex-wrap gap-3">
                                                                    @foreach ([0.5, 1, 1.5, 2] as $value)
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="overtime_multiplier"
                                                                                id="overtimeMultiplier{{ $value }}"
                                                                                value="{{ $value }}"
                                                                                {{ \App\Models\Setting::getOvertimeMultiplier() == $value ? 'checked' : '' }}
                                                                                required>
                                                                            <label class="form-check-label"
                                                                                for="overtimeMultiplier{{ $value }}">{{ $value }}x</label>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- بطاقة: مكافآت الإجازات -->
                                            <div class="col-md-6">
                                                <div
                                                    class="card h-100 border-0 shadow-sm rounded-3 {{ \App\Models\Setting::isHolidayBonusEnabled() ? 'border-start border-success border-4' : 'border-start border-danger border-4' }} transition-all">
                                                    <div class="card-body p-4">
                                                        <h5 class="card-title mb-3 fw-bold text-dark"><i
                                                                class="fas fa-umbrella-beach me-2 text-primary"></i>مكافآت
                                                            العمل بالأجازات</h5>
                                                        <div class="row align-items-center">
                                                            <div class="col-12 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="enable_holiday_bonus" id="enableHolidayBonus"
                                                                        value="true"
                                                                        {{ \App\Models\Setting::isHolidayBonusEnabled() ? 'checked' : '' }}>
                                                                    <label class="form-check-label fw-bold"
                                                                        for="enableHolidayBonus">
                                                                        <i
                                                                            class="fas fa-toggle-on me-1 text-success"></i>تفعيل
                                                                        مكافآت العمل بالأجازات
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <label class="form-label fw-bold"><i
                                                                        class="fas fa-coins me-1 text-warning"></i> معدل
                                                                    المكافأة ليوم العمل:</label>
                                                                <div class="d-flex flex-wrap gap-3">
                                                                    @foreach ([0.5, 1, 1.5, 2] as $value)
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="holiday_multiplier"
                                                                                id="holidayMultiplier{{ $value }}"
                                                                                value="{{ $value }}"
                                                                                {{ \App\Models\Setting::getHolidayMultiplier() == $value ? 'checked' : '' }}
                                                                                required>
                                                                            <label class="form-check-label"
                                                                                for="holidayMultiplier{{ $value }}">{{ $value }}x</label>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- بطاقة: الجزاءات -->
                                            <div class="col-md-6">
                                                <div
                                                    class="card h-100 border-0 shadow-sm rounded-3 {{ \App\Models\Setting::isPenaltiesEnabled() ? 'border-start border-success border-4' : 'border-start border-danger border-4' }} transition-all">
                                                    <div class="card-body p-4">
                                                        <h5 class="card-title mb-3 fw-bold text-dark"><i
                                                                class="fas fa-exclamation-triangle me-2 text-primary"></i>جزاءات
                                                            الأنصراف المبكر</h5>
                                                        <div class="row align-items-center">
                                                            <div class="col-12 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="enable_penalties" id="enablePenalties"
                                                                        value="true"
                                                                        {{ \App\Models\Setting::isPenaltiesEnabled() ? 'checked' : '' }}>
                                                                    <label class="form-check-label fw-bold"
                                                                        for="enablePenalties">
                                                                        <i
                                                                            class="fas fa-toggle-on me-1 text-success"></i>تفعيل
                                                                        جزاءات الأنصراف المبكر
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <label class="form-label fw-bold"><i
                                                                        class="fas fa-coins me-1 text-warning"></i>معدل
                                                                    الجزاء بالساعة:</label>
                                                                <div class="d-flex flex-wrap gap-3">
                                                                    @foreach ([0.5, 1, 1.5, 2] as $value)
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="penalty_multiplier"
                                                                                id="penaltyMultiplier{{ $value }}"
                                                                                value="{{ $value }}"
                                                                                {{ \App\Models\Setting::getPenaltyMultiplier() == $value ? 'checked' : '' }}
                                                                                required>
                                                                            <label class="form-check-label"
                                                                                for="penaltyMultiplier{{ $value }}">{{ $value }}x</label>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- بطاقة: خصومات التأخير (جديد) -->
                                            <div class="col-md-6">
                                                <div
                                                    class="card h-100 border-0 shadow-sm rounded-3 {{ \App\Models\Setting::isLatePenaltiesEnabled() ? 'border-start border-success border-4' : 'border-start border-danger border-4' }} transition-all">
                                                    <div class="card-body p-4">
                                                        <h5 class="card-title mb-3 fw-bold text-dark"><i
                                                                class="fas fa-clock me-2 text-primary"></i>خصومات التأخير
                                                        </h5>
                                                        <div class="row align-items-center">
                                                            <div class="col-12 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="enable_late_penalties"
                                                                        id="enableLatePenalties" value="true"
                                                                        {{ \App\Models\Setting::isLatePenaltiesEnabled() ? 'checked' : '' }}>
                                                                    <label class="form-check-label fw-bold"
                                                                        for="enableLatePenalties">
                                                                        تفعيل خصومات التأخير
                                                                        <i
                                                                            class="fas fa-toggle-on me-1 text-success"></i></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- بطاقة: الإجازة الأسبوعية وخصم التغيب -->
                                            <div class="col-md-6">
                                                <div
                                                    class="card h-100  shadow-sm rounded-3 border-start border-secondary border-4 transition-all">
                                                    <div class="card-body p-4">
                                                        <h5 class="card-title mb-3 fw-bold text-dark"><i
                                                                class="fas fa-calendar-day me-2 text-primary"></i>إعدادات
                                                            الإجازات والتغيب</h5>
                                                        <div class="row align-items-center mb-3">
                                                            <div class="col-12">
                                                                <label class="form-label fw-bold"><i
                                                                        class="fas fa-calendar-day me-1 text-primary"></i>يوم
                                                                    الإجازة الأسبوعية:</label>
                                                                <select name="weekly_holiday"
                                                                    class="form-control select2 rounded" required>
                                                                    @foreach (['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                                                        <option value="{{ $day }}"
                                                                            {{ \App\Models\Setting::getWeeklyHoliday() == $day ? 'selected' : '' }}>
                                                                            {{ __($day) }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row align-items-center">
                                                            <div class="col-12">
                                                                <label class="form-label fw-bold"><i
                                                                        class="fas fa-user-times me-1 text-primary"></i>خصم
                                                                    التغيب:</label>
                                                                <select name="absence_deduction"
                                                                    class="form-control select2 rounded" required>
                                                                    <option value="1"
                                                                        {{ \App\Models\Setting::getAbsenceDeduction() == 1 ? 'selected' : '' }}>
                                                                        يوم واحد</option>
                                                                    <option value="2"
                                                                        {{ \App\Models\Setting::getAbsenceDeduction() == 2 ? 'selected' : '' }}>
                                                                        يومان</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- زر حفظ -->
                                        <div class="text-end mt-4">
                                            @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'purchase_manager']))
                                                <button type="submit"
                                                    class="btn btn-primary btn-lg shadow-sm transition-all">
                                                    <i class="fas fa-save me-2"></i>حفظ الإعدادات
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- زر إعادة ضبط -->
                    <div class="mt-4">
                        <form action="{{ route('settings.reset') }}" method="POST"
                            onsubmit="return confirm('هل أنت متأكد من إعادة ضبط جميع الإعدادات إلى القيم الافتراضية؟')">
                            @csrf
                            @method('POST')
                            <button type="submit" class="btn btn-warning"><i class="fas fa-undo me-1"></i>إعادة ضبط
                                الإعدادات</button>
                        </form>
                    </div>

                    <!-- التحقق من وجود قواعد جزاءات تراكمية -->
                    @php
                        $hasCumulativePenalties = $penalties->where('rule_type', 'cumulative_late')->isNotEmpty();
                    @endphp

                    <!-- أكورديون إعدادات الجزاءات التراكمية -->
                    <h5 class="mt-4">⚙ إعدادات سياسة الجزاءات</h5>
                    @if ($hasCumulativePenalties)
                        <div class="accordion" id="penaltyPolicyAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="cumulativePenaltySettings">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCumulativePenalty" aria-expanded="false"
                                        aria-controls="collapseCumulativePenalty">
                                        <i class="fas fa-users-clock me-2"></i>إعدادات الجزاءات التراكمية
                                    </button>
                                </h2>
                                <div id="collapseCumulativePenalty" class="accordion-collapse collapse"
                                    aria-labelledby="cumulativePenaltySettings" data-bs-parent="#penaltyPolicyAccordion">
                                    <div class="accordion-body">
                                        <form action="{{ route('settings.updatePenaltyPolicy') }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="row align-items-center">
                                                <div class="col-md-12">
                                                    <label class="form-label fw-bold me-2"><i
                                                            class="fas fa-cog me-1"></i>سياسة الجزاءات التراكمية:</label>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="penalty_policy" id="deletePenalties" value="delete"
                                                            {{ \App\Models\Setting::getPenaltyPolicy() == 'delete' ? 'checked' : '' }}
                                                            required>
                                                        <label class="form-check-label" for="deletePenalties">
                                                            حذف الجزاءات الفردية عند تطبيق الجزاءات التراكمية
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="penalty_policy" id="keepPenalties" value="keep"
                                                            {{ \App\Models\Setting::getPenaltyPolicy() == 'keep' ? 'checked' : '' }}
                                                            required>
                                                        <label class="form-check-label" for="keepPenalties">
                                                            الاحتفاظ بالجزاءات الفردية مع تحذير عند التكرار
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-3">
                                                    <button type="submit" class="btn btn-primary btn w-100">
                                                        <i class="fas fa-save me-1"></i>حفظ الإعدادات
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- جدول الجزاءات -->
                    <h5 class="mt-4">📉 قواعد الجزاءات</h5>
                    @can('إضافة')
                        <button class="btn btn-primary btn mb-3 w-100" data-bs-toggle="modal"
                            data-bs-target="#addPenaltyModal">
                            <i class="fas fa-plus me-1"></i>إضافة قاعدة جزاء جديدة
                        </button>
                    @endcan
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">الاسم</th>
                                    <th class="text-center">نوع القاعدة</th>
                                    <th class="text-center">النوع</th>
                                    <th class="text-center">القيمة</th>
                                    <th class="text-center">الحد الأدنى (دقائق)</th>
                                    <th class="text-center">عدد التأخيرات</th>
                                    <th class="text-center">الوصف</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penalties as $penalty)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $penalty->name }}</td>
                                        <td>
                                            @if ($penalty->rule_type == 'single_late')
                                                تأخير واحد
                                            @else
                                                تأخيرات تراكمية
                                            @endif
                                        </td>
                                        <td>
                                            @switch($penalty->type)
                                                @case('percentage')
                                                    نسبة مئوية
                                                @break

                                                @case('fixed')
                                                    مبلغ ثابت
                                                @break

                                                @case('day_deduction')
                                                    خصم يوم
                                                @break
                                            @endswitch
                                        </td>
                                        <td>{{ number_format($penalty->value, 2) }}</td>
                                        <td>{{ $penalty->late_threshold ?? '-' }}</td>
                                        <td>{{ $penalty->late_count ?? '-' }}</td>
                                        <td>{{ $penalty->description ?? '-' }}</td>
                                        <td>
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm"
                                                    style="font-size: 12px; padding: 3px 8px;" data-bs-toggle="modal"
                                                    data-bs-target="#editPenaltyModal{{ $penalty->id }}">
                                                    <i class="fas fa-edit me-1"></i>تعديل
                                                </button>
                                            @endcan
                                            @can('حذف')
                                                <form action="{{ route('penalties.destroy', $penalty->id) }}" method="POST"
                                                    class="d-inline delete-penalty-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        style="font-size: 12px; padding: 3px 8px;"
                                                        onclick="return confirm('هل أنت متأكد من حذف قاعدة الجزاء: {{ $penalty->name }}؟')">
                                                        <i class="fas fa-trash me-1"></i>حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- مودال تعديل قاعدة الجزاء -->
                                    <div class="modal fade" id="editPenaltyModal{{ $penalty->id }}" tabindex="-1"
                                        aria-labelledby="editPenaltyModalLabel{{ $penalty->id }}">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-dark text-white">
                                                    <h5 class="modal-title"
                                                        id="editPenaltyModalLabel{{ $penalty->id }}"><i
                                                            class="fas fa-edit me-1"></i>تعديل قاعدة الجزاء</h5>
                                                    <button type="button" class="btn-close btn-close-white btn-sm"
                                                        data-bs-dismiss="modal" aria-label="إغلاق"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('penalties.update', $penalty->id) }}"
                                                        method="POST" class="penalty-form">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row mb-4">
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label fw-bold me-2"><i
                                                                        class="fas fa-tag me-1"></i>الاسم: <span
                                                                        class="text-danger">*</span></label>
                                                                <input type="text"
                                                                    class="form-control form-control shadow-sm"
                                                                    name="name" value="{{ $penalty->name }}" required>
                                                                <small class="form-text text-muted">مثال: خصم
                                                                    التأخير</small>
                                                            </div>
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label fw-bold me-2"><i
                                                                        class="fas fa-list me-1"></i>نوع القاعدة: <span
                                                                        class="text-danger">*</span></label>
                                                                <select name="rule_type"
                                                                    class="form-control form-control shadow-sm rule-type-select"
                                                                    required>
                                                                    <option value="single_late"
                                                                        {{ $penalty->rule_type == 'single_late' ? 'selected' : '' }}>
                                                                        تأخير واحد</option>
                                                                    <option value="cumulative_late"
                                                                        {{ $penalty->rule_type == 'cumulative_late' ? 'selected' : '' }}>
                                                                        تأخيرات تراكمية</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-4">
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label fw-bold me-2"><i
                                                                        class="fas fa-clock me-1"></i>الحد الأدنى (دقائق):
                                                                    <span class="text-danger">*</span></label>
                                                                <input type="number"
                                                                    class="form-control form-control shadow-sm"
                                                                    name="late_threshold"
                                                                    value="{{ $penalty->late_threshold }}" min="0"
                                                                    required>
                                                                <small class="form-text text-muted">مثال: 15 أو 30
                                                                    دقيقة</small>
                                                            </div>
                                                            <div class="col-md-6 d-flex align-items-center late-count-field {{ $penalty->rule_type == 'cumulative_late' ? '' : 'hidden-field' }}"
                                                                data-rule-type="{{ $penalty->rule_type }}">
                                                                <label class="form-label fw-bold me-2"><i
                                                                        class="fas fa-repeat me-1"></i>عدد التأخيرات: <span
                                                                        class="text-danger">*</span></label>
                                                                <input type="number"
                                                                    class="form-control form-control shadow-sm"
                                                                    name="late_count" value="{{ $penalty->late_count }}"
                                                                    min="1" max="10"
                                                                    {{ $penalty->rule_type == 'cumulative_late' ? 'required' : '' }}>
                                                                <small class="form-text text-muted">مثال: 3 تأخيرات (مطلوب
                                                                    للتأخيرات التراكمية)</small>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-4">
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label fw-bold me-2"><i
                                                                        class="fas fa-money-bill me-1"></i>النوع: <span
                                                                        class="text-danger">*</span></label>
                                                                <select name="type"
                                                                    class="form-control form-control shadow-sm penalty-type-select"
                                                                    required>
                                                                    <option value="percentage"
                                                                        {{ $penalty->type == 'percentage' ? 'selected' : '' }}>
                                                                        نسبة مئوية</option>
                                                                    <option value="fixed"
                                                                        {{ $penalty->type == 'fixed' ? 'selected' : '' }}>
                                                                        مبلغ ثابت</option>
                                                                    <option value="day_deduction"
                                                                        {{ $penalty->type == 'day_deduction' ? 'selected' : '' }}>
                                                                        خصم يوم</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 d-flex align-items-center">
                                                                <label class="form-label fw-bold me-2"><i
                                                                        class="fas fa-coins me-1"></i>القيمة: <span
                                                                        class="text-danger">*</span></label windo>
                                                                <div class="input-group">
                                                                    <input type="number" step="0.01"
                                                                        class="form-control form-control shadow-sm penalty-value"
                                                                        name="value" value="{{ $penalty->value }}"
                                                                        required data-bs-toggle="tooltip"
                                                                        data-bs-placement="top"
                                                                        title="القيمة ستُصفّر إذا تغيّر النوع">
                                                                    <span class="input-group-text value-unit"></span>
                                                                </div>
                                                                <small class="form-text text-muted value-hint"></small>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-4">
                                                            <div class="col-md-12 d-flex align-items-center">
                                                                <label class="form-label fw-bold me-2"><i
                                                                        class="fas fa-comment me-1"></i>الوصف:</label>
                                                                <textarea class="form-control form-control shadow-sm" name="description">{{ $penalty->description }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-4">
                                                            <div class="col-md-12">
                                                                <div class="alert alert-info penalty-preview shadow-sm"
                                                                    style="display: none;">
                                                                    <strong>معاينة الجزاء:</strong> <span
                                                                        class="preview-text"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit"
                                                                class="btn btn-success btn w-50 me-2"><i
                                                                    class="fas fa-save me-1"></i>حفظ</button>
                                                            <button type="button" class="btn btn-secondary btn w-50"
                                                                data-bs-dismiss="modal"><i
                                                                    class="fas fa-times me-1"></i>إغلاق</button>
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

                    <!-- مودال إضافة قاعدة جزاء جديدة -->
                    <div class="modal fade" id="addPenaltyModal" tabindex="-1" aria-labelledby="addPenaltyModalLabel">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-dark text-white">
                                    <h5 class="modal-title" id="addPenaltyModalLabel"><i
                                            class="fas fa-plus me-1"></i>إضافة قاعدة جزاء جديدة</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="إغلاق"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('penalties.store') }}" method="POST" class="penalty-form">
                                        @csrf
                                        <div class="row mb-4">
                                            <div class="col-md-6 d-flex align-items-center">
                                                <label class="form-label fw-bold me-2"><i
                                                        class="fas fa-tag me-1"></i>الاسم: <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control shadow-sm"
                                                    name="name" required>
                                                <small class="form-text text-muted">مثال: خصم التأخير</small>
                                            </div>
                                            <div class="col-md-6 d-flex align-items-center">
                                                <label class="form-label fw-bold me-2"><i class="fas fa-list me-1"></i>نوع
                                                    القاعدة: <span class="text-danger">*</span></label>
                                                <select name="rule_type"
                                                    class="form-control form-control shadow-sm rule-type-select" required>
                                                    <option value="single_late" selected>تأخير واحد</option>
                                                    <option value="cumulative_late">تأخيرات تراكمية</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-md-6 d-flex align-items-center">
                                                <label class="form-label fw-bold me-2"><i
                                                        class="fas fa-clock me-1"></i>الحد الأدنى (دقائق): <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" class="form-control form-control shadow-sm"
                                                    name="late_threshold" min="0" required>
                                                <small class="form-text text-muted">مثال: 15 أو 30 دقيقة</small>
                                            </div>
                                            <div class="col-md-6 d-flex align-items-center late-count-field hidden-field"
                                                data-rule-type="single_late">
                                                <label class="form-label fw-bold me-2"><i
                                                        class="fas fa-repeat me-1"></i>عدد التأخيرات: <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" class="form-control form-control shadow-sm"
                                                    name="late_count" min="1" max="10">
                                                <small class="form-text text-muted">مثال: 3 تأخيرات (مطلوب للتأخيرات
                                                    التراكمية)</small>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-md-6 d-flex align-items-center">
                                                <label class="form-label fw-bold me-2"><i
                                                        class="fas fa-money-bill me-1"></i>النوع: <span
                                                        class="text-danger">*</span></label>
                                                <select name="type"
                                                    class="form-control form-control shadow-sm penalty-type-select"
                                                    required>
                                                    <option value="percentage" selected>نسبة مئوية</option>
                                                    <option value="fixed">مبلغ ثابت</option>
                                                    <option value="day_deduction">خصم يوم</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 d-flex align-items-center">
                                                <label class="form-label fw-bold me-2"><i
                                                        class="fas fa-coins me-1"></i>القيمة: <span
                                                        class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="number" step="0.01"
                                                        class="form-control form-control shadow-sm penalty-value"
                                                        name="value" required data-bs-toggle="tooltip"
                                                        data-bs-placement="top" title="القيمة ستُصفّر إذا تغيّر النوع">
                                                    <span class="input-group-text value-unit">%</span>
                                                </div>
                                                <small class="form-text text-muted value-hint">أدخل النسبة المئوية من
                                                    الراتب اليومي (مثل 10 لـ 10%). الحد الأقصى: 100%.</small>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-md-12 d-flex align-items-center">
                                                <label class="form-label fw-bold me-2"><i
                                                        class="fas fa-comment me-1"></i>الوصف:</label>
                                                <textarea class="form-control form-control shadow-sm" name="description"></textarea>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-md-12">
                                                <div class="alert alert-info penalty-preview shadow-sm"
                                                    style="display: none;">
                                                    <strong>معاينة الجزاء:</strong> <span class="preview-text"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <button type="submit" class="btn btn-success btn w-50 me-2"><i
                                                    class="fas fa-save me-1"></i>حفظ</button>
                                            <button type="button" class="btn btn-secondary btn w-50"
                                                data-bs-dismiss="modal"><i class="fas fa-times me-1"></i>إغلاق</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- إضافة المكتبات اللازمة -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>
        <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js" defer></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

        <!-- تنسيق Select2 والحقول -->
        <style>
            .select2-container--default .select2-selection--single {
                height: 48px;
                border: 1px solid #ced4da;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 35px;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 48px;
            }

            .select2-dropdown {
                z-index: 1060 !important;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            }

            .form-control,
            .input-group-text {
                border-radius: 8px;
                transition: all 0.3s ease;
            }

            .form-control:focus {
                border-color: #007bff;
                box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
            }

            .form-label {
                color: #343a40;
            }

            .late-count-field {
                transition: all 0.3s ease;
            }

            .late-count-field.hidden-field {
                display: none !important;
            }

            .penalty-value {
                background-color: #f8f9fa;
                transition: background-color 0.3s ease;
            }

            .penalty-value.reset {
                background-color: #fff3cd;
                animation: flash 1s ease-out;
            }

            @keyframes flash {
                0% {
                    background-color: #fff3cd;
                }

                50% {
                    background-color: #f8f9fa;
                }

                100% {
                    background-color: #fff3cd;
                }
            }

            .value-unit {
                background-color: #e9ecef;
                font-weight: bold;
            }

            .penalty-preview {
                font-size: 0.85rem;
                border-left: 4px solid #17a2b8;
                padding-left: 10px;
            }

            .btn {
                border-radius: 8px;
            }

            .modal-header {
                border-radius: 8px 8px 0 0;
            }

            .form-text {
                margin-top: 0.5rem;
            }

            .accordion-button {
                font-weight: bold;
                border-radius: 8px !important;
            }

            .accordion-button:not(.collapsed) {
                background-color: #f8f9fa;
                color: #343a40;
            }

            .accordion-item {
                border-radius: 8px;
                margin-bottom: 1rem;
            }

            .accordion-item.border-danger {
                border: 2px solid #dc3545 !important;
            }
        </style>

        <!-- جافاسكربت لتفعيل الوظائف -->
        <script>
            $(document).ready(function() {
                // تفعيل Select2 لقوائم الاختيار
                function initializeSelect2(modal) {
                    modal.find('.select2').select2({
                        placeholder: "اختر يومًا",
                        allowClear: true,
                        dropdownParent: modal,
                        width: '100%'
                    });
                }

                // تفعيل Tooltips
                $('[data-bs-toggle="tooltip"]').tooltip();

                // دالة لتهيئة حقل عدد التأخيرات
                function initializeLateCountField(modal) {
                    var ruleTypeSelect = modal.find('.rule-type-select');
                    var lateCountField = modal.find('.late-count-field');
                    var lateCountInput = lateCountField.find('input[name="late_count"]');
                    var ruleType = ruleTypeSelect.val();

                    if (ruleType === 'cumulative_late') {
                        lateCountField.removeClass('hidden-field');
                        lateCountInput.attr('required', true);
                        lateCountField.attr('data-rule-type', 'cumulative_late');
                    } else {
                        lateCountField.addClass('hidden-field');
                        lateCountInput.removeAttr('required').val('');
                        lateCountField.attr('data-rule-type', 'single_late');
                    }
                }

                // دالة لتحديث حقل القيمة بناءً على نوع الجزاء
                function updateValueField(modal, type, previousType) {
                    var valueInput = modal.find('.penalty-value');
                    var valueUnit = modal.find('.value-unit');
                    var valueHint = modal.find('.value-hint');

                    if (previousType && previousType !== type) {
                        valueInput.val('').addClass('reset');
                        valueInput.tooltip('show');
                        setTimeout(() => {
                            valueInput.removeClass('reset');
                            valueInput.tooltip('hide');
                        }, 1500);
                    }

                    if (type === 'percentage') {
                        valueInput.attr({
                            'min': 0,
                            'max': 100,
                            'step': 1
                        });
                        valueUnit.text('%');
                        valueHint.text('أدخل النسبة المئوية من الراتب اليومي (مثل 10 لـ 10%). الحد الأقصى: 100%.');
                    } else if (type === 'fixed') {
                        valueInput.attr({
                            'min': 0,
                            'step': 1
                        }).removeAttr('max');
                        valueUnit.text('جنيه');
                        valueHint.text('أدخل المبلغ بالجنيه (مثل 50 لخصم 50 جنيه لكل تأخير).');
                    } else if (type === 'day_deduction') {
                        valueInput.attr({
                            'min': 0,
                            'max': 5,
                            'step': 0.5
                        });
                        valueUnit.text('يوم');
                        valueHint.text('أدخل عدد الأيام (مثل 0.5 لنصف يوم، 1 ليوم كامل). الحد الأقصى: 5 أيام.');
                    }
                }

                // دالة لعرض معاينة الجزاء
                function previewPenalty(modal) {
                    var type = modal.find('.penalty-type-select').val();
                    var value = modal.find('.penalty-value').val();
                    var preview = modal.find('.penalty-preview');
                    var previewText = modal.find('.preview-text');

                    if (!type || !value) {
                        preview.hide();
                        return;
                    }

                    var description = '';
                    if (type === 'percentage') {
                        description = `خصم ${value}% من راتب الموظف اليومي.`;
                    } else if (type === 'fixed') {
                        description = `خصم ${value} جنيه لكل تأخير.`;
                    } else if (type === 'day_deduction') {
                        description = `خصم ${value} يوم من راتب الموظف.`;
                    }

                    preview.show();
                    previewText.text(description);
                }

                // تهيئة Select2 و الحقول عند فتح المودال
                $('.modal').on('shown.bs.modal', function() {
                    var modal = $(this);
                    initializeSelect2(modal);

                    if (modal.find('.penalty-form').length) {
                        var ruleTypeSelect = modal.find('.rule-type-select');
                        var penaltyTypeSelect = modal.find('.penalty-type-select');
                        var previousType = penaltyTypeSelect.val();
                        modal.data('previous-type', previousType);

                        initializeLateCountField(modal);
                        updateValueField(modal, penaltyTypeSelect.val(), previousType);
                        previewPenalty(modal);
                    }
                });

                // تحديث حقل عدد التأخيرات عند تغيير نوع القاعدة
                $(document).on('change', '.rule-type-select', function() {
                    var modal = $(this).closest('.modal');
                    initializeLateCountField(modal);
                });

                // تحديث حقل القيمة عند تغيير نوع الجزاء
                $(document).on('change', '.penalty-type-select', function() {
                    var modal = $(this).closest('.modal');
                    var newType = $(this).val();
                    var previousType = modal.data('previous-type');

                    updateValueField(modal, newType, previousType);
                    modal.data('previous-type', newType);
                    previewPenalty(modal);
                });

                // تحديث المعاينة عند تغيير القيمة
                $(document).on('input', '.penalty-value', function() {
                    var modal = $(this).closest('.modal');
                    previewPenalty(modal);
                });



                // تأكيد الحذف
                $('.delete-penalty-form').on('submit', function(e) {
                    if (!confirm('هل أنت متأكد من حذف هذا السجل؟')) {
                        e.preventDefault();
                    }
                });
            });
        </script>
    @endsection
