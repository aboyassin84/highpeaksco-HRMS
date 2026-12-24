@extends('layouts.app')
@section('title', 'نموذج طوارئ: ' . $employee->name)

@section('content')
<div class="container py-4">

    {{-- رأس الصفحة --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header text-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2"
             style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
            <div>
                <h5 class="mb-0 fw-bold">🚨 نموذج معلومات الطوارئ</h5>
                <small class="opacity-75">{{ $employee->name }}</small>
            </div>
            <div class="d-flex gap-2">
                {{-- ✅ زر الطباعة متاح دائماً (فارغ أو مملوء) --}}
                <a href="{{ route('emergency-contacts.print', $employee->id) }}"
                   target="_blank" class="btn btn-sm btn-light fw-bold">
                    <i class="fas fa-print"></i> طباعة النموذج
                </a>
                <a href="{{ route('emergency-contacts.index', ['project_id' => $employee->project_id]) }}"
                   class="btn btn-sm btn-outline-light">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>
        </div>
    </div>

    {{-- بيانات الموظف --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">

                <div class="col-auto">
                    @if($employee->photo)
                        <img src="{{ asset('public/storage/' . $employee->photo) }}"
                             alt="{{ $employee->name }}"
                             class="rounded-circle border shadow-sm"
                             style="width:80px;height:80px;object-fit:cover;">
                    @else
                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center shadow-sm"
                             style="width:80px;height:80px;font-size:30px;">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif
                </div>

                <div class="col">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <span class="text-muted small d-block">الاسم</span>
                            <strong>{{ $employee->name }}</strong>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted small d-block">الوظيفة</span>
                            <strong>{{ $employee->job_title ?? '-' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted small d-block">المشروع</span>
                            <strong class="text-primary">{{ $employee->project->name ?? '-' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted small d-block">القسم</span>
                            <strong>{{ $employee->department->name ?? '-' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted small d-block">الجنسية</span>
                            <strong>{{ $employee->nationality ?? '-' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted small d-block">الراتب</span>
                            <strong class="text-success">
                                {{ number_format($employee->base_salary) }} {{ $employee->currency }}
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.alerts')

    <form action="{{ route('emergency-contacts.save', $employee->id) }}" method="POST">
        @csrf

        {{-- 1) العنوان في مصر --}}
        <div class="card shadow-sm border-0 mb-4 border-start border-4 border-primary">
            <div class="card-header bg-light">
                <h6 class="mb-0 fw-bold text-primary">
                    <i class="fas fa-map-marker-alt"></i> العنوان في مصر
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">المحافظة</label>
                        <select name="egypt_governorate" class="form-select">
                            <option value="">-- اختر --</option>
                            @foreach($governorates as $gov)
                                <option value="{{ $gov }}"
                                    {{ optional($contact)->egypt_governorate === $gov ? 'selected' : '' }}>
                                    {{ $gov }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">المدينة / المركز</label>
                        <input type="text" name="egypt_city" class="form-control"
                               value="{{ optional($contact)->egypt_city }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">العنوان التفصيلي</label>
                        <input type="text" name="egypt_address" class="form-control"
                               value="{{ optional($contact)->egypt_address }}"
                               placeholder="اسم الشارع - رقم العقار - علامة مميزة">
                    </div>
                </div>
            </div>
        </div>

        {{-- 2) أرقام الموبايل --}}
        <div class="card shadow-sm border-0 mb-4 border-start border-4 border-info">
            <div class="card-header bg-light">
                <h6 class="mb-0 fw-bold text-info">
                    <i class="fas fa-phone-alt"></i> أرقام الموبايل في مصر
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">رقم الموبايل الأول</label>
                        <input type="text" name="phone_1" class="form-control"
                               value="{{ optional($contact)->phone_1 }}" placeholder="01xxxxxxxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">صلة القرابة (الرقم الأول)</label>
                        <input type="text" name="phone_1_relation" class="form-control"
                               value="{{ optional($contact)->phone_1_relation }}"
                               placeholder="مثال: أخ - زوجة - والد">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">رقم الموبايل الثاني</label>
                        <input type="text" name="phone_2" class="form-control"
                               value="{{ optional($contact)->phone_2 }}" placeholder="01xxxxxxxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">صلة القرابة (الرقم الثاني)</label>
                        <input type="text" name="phone_2_relation" class="form-control"
                               value="{{ optional($contact)->phone_2_relation }}"
                               placeholder="مثال: صديق - عم">
                    </div>
                </div>
            </div>
        </div>

        {{-- 3) جهة الاتصال --}}
        <div class="card shadow-sm border-0 mb-4 border-start border-4 border-warning">
            <div class="card-header bg-light">
                <h6 class="mb-0 fw-bold text-warning">
                    <i class="fas fa-user-friends"></i> جهة الاتصال في حالة الطوارئ
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">الاسم</label>
                        <input type="text" name="contact_person_name" class="form-control"
                               value="{{ optional($contact)->contact_person_name }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">صلة القرابة</label>
                        <input type="text" name="contact_person_relation" class="form-control"
                               value="{{ optional($contact)->contact_person_relation }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">رقم الهاتف</label>
                        <input type="text" name="contact_person_phone" class="form-control"
                               value="{{ optional($contact)->contact_person_phone }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- 4) الحالة الصحية --}}
        <div class="card shadow-sm border-0 mb-4 border-start border-4 border-danger">
            <div class="card-header bg-light">
                <h6 class="mb-0 fw-bold text-danger">
                    <i class="fas fa-heartbeat"></i> الحالة الصحية
                </h6>
            </div>
            <div class="card-body">

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">فصيلة الدم</label>
                        <select name="blood_type" class="form-select">
                            <option value="">-- اختر --</option>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-','لا أعرف'] as $bt)
                                <option value="{{ $bt }}"
                                    {{ optional($contact)->blood_type === $bt ? 'selected' : '' }}>
                                    {{ $bt }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- أمراض مزمنة --}}
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="has_chronic_diseases"
                               id="has_chronic_diseases" value="1"
                               {{ optional($contact)->has_chronic_diseases ? 'checked' : '' }}
                               onchange="document.getElementById('chronic_div').style.display = this.checked ? 'block' : 'none'">
                        <label class="form-check-label fw-bold" for="has_chronic_diseases">
                            هل يعاني من أمراض مزمنة؟
                        </label>
                    </div>
                    <div id="chronic_div" class="mt-2"
                         style="display: {{ optional($contact)->has_chronic_diseases ? 'block' : 'none' }}">
                        <textarea name="chronic_diseases_details" class="form-control" rows="2"
                                  placeholder="اذكر تفاصيل الأمراض المزمنة">{{ optional($contact)->chronic_diseases_details }}</textarea>
                    </div>
                </div>

                {{-- حساسية --}}
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="has_allergies"
                               id="has_allergies" value="1"
                               {{ optional($contact)->has_allergies ? 'checked' : '' }}
                               onchange="document.getElementById('allergies_div').style.display = this.checked ? 'block' : 'none'">
                        <label class="form-check-label fw-bold" for="has_allergies">
                            هل لديه أي حساسية؟
                        </label>
                    </div>
                    <div id="allergies_div" class="mt-2"
                         style="display: {{ optional($contact)->has_allergies ? 'block' : 'none' }}">
                        <textarea name="allergies_details" class="form-control" rows="2"
                                  placeholder="اذكر تفاصيل الحساسية (أدوية - أطعمة - أخرى)">{{ optional($contact)->allergies_details }}</textarea>
                    </div>
                </div>

                {{-- عمليات --}}
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="had_previous_surgery"
                               id="had_previous_surgery" value="1"
                               {{ optional($contact)->had_previous_surgery ? 'checked' : '' }}
                               onchange="document.getElementById('surgery_div').style.display = this.checked ? 'block' : 'none'">
                        <label class="form-check-label fw-bold" for="had_previous_surgery">
                            هل أجرى عملية جراحية مسبقاً؟
                        </label>
                    </div>
                    <div id="surgery_div" class="mt-2"
                         style="display: {{ optional($contact)->had_previous_surgery ? 'block' : 'none' }}">
                        <textarea name="surgery_details" class="form-control" rows="2"
                                  placeholder="اذكر تفاصيل العملية">{{ optional($contact)->surgery_details }}</textarea>
                    </div>
                </div>

                {{-- أدوية --}}
                <div class="p-3 bg-light rounded">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="takes_medications"
                               id="takes_medications" value="1"
                               {{ optional($contact)->takes_medications ? 'checked' : '' }}
                               onchange="document.getElementById('medications_div').style.display = this.checked ? 'block' : 'none'">
                        <label class="form-check-label fw-bold" for="takes_medications">
                            هل يتناول أدوية بانتظام؟
                        </label>
                    </div>
                    <div id="medications_div" class="mt-2"
                         style="display: {{ optional($contact)->takes_medications ? 'block' : 'none' }}">
                        <textarea name="medications_details" class="form-control" rows="2"
                                  placeholder="اذكر أسماء الأدوية">{{ optional($contact)->medications_details }}</textarea>
                    </div>
                </div>

            </div>
        </div>

        {{-- 5) ملاحظات --}}
        <div class="card shadow-sm border-0 mb-4 border-start border-4 border-secondary">
            <div class="card-header bg-light">
                <h6 class="mb-0 fw-bold text-secondary">
                    <i class="fas fa-sticky-note"></i> ملاحظات إضافية
                </h6>
            </div>
            <div class="card-body">
                <textarea name="notes" class="form-control" rows="3"
                          placeholder="أي معلومات إضافية مهمة">{{ optional($contact)->notes }}</textarea>
            </div>
        </div>

        {{-- أزرار الإجراءات --}}
        <div class="d-flex justify-content-center gap-3 flex-wrap mb-4">
            <button type="submit" class="btn btn-success btn-lg px-5 shadow-sm">
                <i class="fas fa-save"></i> حفظ البيانات
            </button>
            <a href="{{ route('emergency-contacts.print', $employee->id) }}"
               target="_blank" class="btn btn-primary btn-lg px-5 shadow-sm">
                <i class="fas fa-print"></i> طباعة النموذج
            </a>
            <a href="{{ route('emergency-contacts.index', ['project_id' => $employee->project_id]) }}"
               class="btn btn-outline-secondary btn-lg px-5">
                <i class="fas fa-times"></i> إلغاء
            </a>
        </div>

    </form>
</div>
@endsection

<style>
    .form-label.fw-semibold { font-weight: 600; color: #495057; }
    .form-control:focus, .form-select:focus {
        border-color: #2a5298;
        box-shadow: 0 0 0 0.2rem rgba(42,82,152,.15);
    }
    .form-check-input:checked {
        background-color: #2a5298;
        border-color: #2a5298;
    }
    .card.border-start { border-left-width: 4px !important; }
</style>
