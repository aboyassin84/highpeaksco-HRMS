    @extends('layouts.app')
    
    @section('title', 'بيانات الموظف')
    
    @section('content')
        <link href="https://fonts.googleapis.com/css2?family=Noto+Naskh+Arabic:wght@400;600&family=Roboto:wght@600&display=swap" rel="stylesheet">
        <style>
            .custom-small {
                font-size: 0.85rem;
                color: #6c757d;
                display: block;
                margin-top: 0.25rem;
            }
    
            .insurance-hint {
                color: #dc3545;
                font-size: 0.85rem;
                display: block;
                margin-top: 0.25rem;
            }
    
            .no-print {
                display: block;
            }
    
            @media print {
                .no-print {
                    display: none !important;
                }
    
                body * {
                    visibility: hidden;
                }
    
                #print-content,
                #print-content * {
                    visibility: visible;
                }
    
                #print-content {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                }
            }
        </style>
<style>
    .custom-small {
        font-size: 0.85rem;
        color: #6c757d;
        display: block;
        margin-top: 0.25rem;
    }

    .insurance-hint {
        color: #dc3545;
        font-size: 0.85rem;
        display: block;
        margin-top: 0.25rem;
    }

    .no-print {
        display: block;
    }

    /* تنسيقات زر الطباعة الجديدة */
    .print-button-container {
        position: fixed;
        bottom: 30px;
        left: 30px;
        z-index: 1000;
    }

    .print-btn {
        background: linear-gradient(135deg, #1e88e5 0%, #0d47a1 100%);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 15px 30px;
        font-size: 18px;
        font-weight: 600;
        box-shadow: 0 6px 20px rgba(33, 150, 243, 0.4);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .print-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(33, 150, 243, 0.6);
        background: linear-gradient(135deg, #0d47a1 0%, #1e88e5 100%);
    }

    /* تصميم الطباعة الجديد - محسّن لصفحة واحدة */
    @media print {
        /* إخفاء كل شيء ما عدا محتوى الطباعة */
        body * {
            display: none !important;
        }
        
        #print-content,
        #print-content * {
            display: block !important;
            visibility: visible !important;
        }
        
        #print-content {
            width: 100% !important;
            min-height: 100vh !important;
            margin: 0 !important;
            padding: 15px !important;
            font-family: 'Noto Naskh Arabic', Arial, sans-serif !important;
            direction: rtl !important;
            text-align: right !important;
            font-size: 10pt !important;
            color: #000 !important;
            background: white !important;
        }
        
        /* إعادة تعيين المسافات للطباعة */
        .print-header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        
        .print-header h1 {
            font-size: 18pt !important;
            margin: 5px 0 !important;
            color: #2c3e50 !important;
        }
        
        .print-header .subtitle {
            font-size: 11pt !important;
            color: #666 !important;
            margin: 5px 0 !important;
        }
        
        .employee-id {
            font-size: 9pt !important;
            background: #f5f5f5 !important;
            padding: 3px 10px !important;
            border-radius: 10px !important;
            display: inline-block !important;
            margin: 5px 0 !important;
        }
        
        /* تخطيط أكثر إحكاما */
        .compact-grid {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            margin: 10px 0 !important;
        }
        
        .compact-section {
            width: calc(50% - 4px) !important;
            margin-bottom: 8px !important;
        }
        
        .section-title {
            background: #f8f9fa !important;
            padding: 6px 10px !important;
            border-right: 3px solid #3498db !important;
            margin: 12px 0 8px 0 !important;
            font-size: 11pt !important;
            font-weight: bold !important;
            color: #2c3e50 !important;
            page-break-inside: avoid !important;
        }
        
        .info-row {
            display: flex !important;
            justify-content: space-between !important;
            padding: 4px 10px !important;
            border-bottom: 1px dotted #eee !important;
            font-size: 9pt !important;
        }
        
        .info-label {
            font-weight: bold !important;
            color: #333 !important;
            min-width: 40% !important;
        }
        
        .info-value {
            color: #555 !important;
            text-align: left !important;
            flex: 1 !important;
        }
        
        /* صورة أصغر */
        .print-photo-container {
            text-align: center !important;
            margin: 5px auto !important;
            page-break-inside: avoid !important;
        }
        
        .print-photo-container img {
            max-width: 150px !important;
            max-height: 150px !important;
            border: 1px solid #ddd !important;
            border-radius: 3px !important;
        }
        
        /* بطاقة الحصر مضغوطة */
        .census-compact {
            border: 1px solid #e74c3c !important;
            padding: 8px !important;
            margin: 10px 0 !important;
            border-radius: 5px !important;
            background: #fff !important;
            font-size: 9pt !important;
        }
        
        .status-badge {
            display: inline-block !important;
            padding: 2px 6px !important;
            border-radius: 3px !important;
            font-size: 8pt !important;
            font-weight: bold !important;
            margin: 2px 0 !important;
        }
        
        /* المستندات في سطر واحد */
        .documents-compact {
            font-size: 9pt !important;
        }
        
        .doc-item {
            margin-bottom: 4px !important;
            padding: 3px !important;
        }
        
        /* التذييل */
        .print-footer {
            margin-top: 25px !important;
            padding-top: 20px !important;
            border-top: 1px solid #ddd !important;
            font-size: 5pt !important;
            color: #777 !important;
            text-align: center !important;
            position: relative !important;
        }
        
        .print-date {
            float: left !important;
        }
        
        
        
        /* تجنب كسر الصفحة */
        .no-break {
            page-break-inside: avoid !important;
        }
        
        /* علامات التوضيح */
        .icon-bullet {
            display: inline-block !important;
            width: 16px !important;
            text-align: center !important;
            margin-left: 5px !important;
        }
    }

    /* تصميم محتوى الطباعة المخفي */
    .print-content-wrapper {
        display: none;
        font-family: 'Noto Naskh Arabic', Arial, sans-serif;
        direction: rtl;
    }
    
    .salary-blurred {
    filter: blur(4px);
    -webkit-filter: blur(4px);
    display: inline-block;
    font-weight: bold;
    font-size: 16px;
    letter-spacing: 2px;
    color: #6c757d;
    user-select: none;
    -webkit-user-select: none;
    cursor: not-allowed;
}

/* 🔥 تأثير إضافي: النقاط تهتز قليلاً */
.salary-blurred {
    animation: blurPulse 3s ease-in-out infinite;
}

@keyframes blurPulse {
    0% { filter: blur(3px); opacity: 0.8; }
    50% { filter: blur(5px); opacity: 1; }
    100% { filter: blur(3px); opacity: 0.8; }
}
</style>
        <div class="container py-4 no-print">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white text-center py-3 shadow-sm">
                    <h4 class="mb-0">👁‍🗨 بيانات الموظف: {{ $employee->name }}</h4>
                </div>
                <div class="card">
    <div class="card-header">
        
    </div>
    <div class="card-body">
        <div class="row">
            @if($employee->createdBy)
            <div class="col-md-6">
                <div class="info-box">
                    <div class="info-box-content">
                        <span class="info-box-text">تاريخ الإنشاء</span>
                        <span class="info-box-number">
                            {{ $employee->created_at->format('Y-m-d') }}
                        </span>
                        <small class="text-muted">
                            <i class="far fa-clock mr-1"></i>
                            {{ $employee->created_at->format('H:i:s') }}
                        </small>
                        <div class="mt-2">
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-user-plus mr-1"></i>
                                {{ $employee->createdBy->name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            
            @if($employee->updatedBy)
            <div class="col-md-6">
                <div class="info-box">
                    <div class="info-box-content">
                        <span class="info-box-text">آخر تحديث</span>
                        <span class="info-box-number">
                            {{ $employee->updated_at->format('Y-m-d') }}
                        </span>
                        <small class="text-muted">
                            <i class="far fa-clock mr-1"></i>
                            {{ $employee->updated_at->format('H:i:s') }}
                        </small>
                        <div class="mt-2">
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-user-edit mr-1"></i>
                                {{ $employee->updatedBy->name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
                <div class="card-body p-4" id="container">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            @if ($employee->photo)
                                <img src="{{ asset('public/storage/' . $employee->photo) }}" alt="صورة الموظف"
                                    class="img-fluid rounded shadow-sm" style="max-width: 200px;">
                            @else
                                <div class="bg-light rounded p-3 shadow-sm">
                                    <span class="text-muted">لا توجد صورة 📷</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-primary mb-4">📋 المعلومات الشخصية</h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-2"><strong>🧑‍💼 الاسم:</strong> {{ $employee->name }}</div>
                                        <div class="col-md-6 mb-2"><strong>📧 البريد الإلكتروني:</strong>
                                            {{ $employee->email ?? '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>📞 رقم الهاتف:</strong> {{ $employee->phone ?? '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>🔢 الرقم الوظيفي:</strong>
                                            {{ $employee->job_number ? $employee->job_number : 'EMP-' . $employee->id }}</div>
                                        <div class="col-md-6 mb-2"><strong>🏠 العنوان:</strong> {{ $employee->address ?? '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>⚧️ الجنس:</strong>
                                            {{ $employee->gender ? ($employee->gender == 'male' ? 'ذكر' : 'أنثى') : '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>🆔 جواز السفر / الرقم الوطني:</strong>
                                            {{ $employee->id_number ?? '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>🎂 تاريخ الميلاد:</strong>
                                            {{ $employee->birth_date ? \Carbon\Carbon::parse($employee->birth_date)->format('Y-m-d') : '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>💍 الحالة الاجتماعية:</strong>
                                            {{ $employee->marital_status ? ['single' => 'أعزب', 'married' => 'متزوج', 'divorced' => 'مطلق', 'widowed' => 'أرمل'][$employee->marital_status] : '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>🏷️ نوع الموظف:</strong>
                                            {{ $employee->employee_type == 'vip' ? 'VIP' : ($employee->employee_type == 'excluded' ? 'مُستثنى' : 'عادي') }}</div>
                                        <div class="col-md-6 mb-2"><strong>🌍 الجنسية:</strong>
                                            {{ $employee->nationality ?? '-' }}</div>
                                    </div>
    
                                    <hr>
                                    <div class="col-md-6 mb-2">
                                        <strong>📝 عقد عمل:</strong>
                                        @if($employee->has_contract)
                                            <span class="badge bg-success">لديه عقد</span>
                                            <div class="mt-1">
                                                <small class="text-muted">
                                                    <strong>بداية:</strong> {{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}
                                                </small>
                                            </div>
                                            <div>
                                                <small class="text-muted">
                                                    <strong>نهاية:</strong> {{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}
                                                </small>
                                            </div>
                                        @else
                                            <span class="badge bg-secondary">لا يوجد عقد</span>
                                        @endif
                                    </div>
                                    <h5 class="card-title text-primary mt-4 mb-4">💼 المعلومات الوظيفية</h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-2"><strong>🏢 القسم:</strong>
                                            {{ $employee->department->name ?? '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>⏰ الشيفت:</strong>
                                            {{ $employee->shift->name ?? '-' }}</div>
                                            <!-- تاريخ تغيير الشيفتات -->
@php
    $shiftHistories = \App\Models\ShiftHistory::where('employee_id', $employee->id)
        ->orderBy('change_date', 'desc')
        ->get();
@endphp

@if($shiftHistories->isNotEmpty())
<div class="col-md-12 mb-3">
    <div class="card border-0 shadow-sm mt-3">
        <div class="card-header bg-light fw-bold">
            <i class="fas fa-history me-2"></i>📅 تاريخ تغيير الشيفتات
        </div>
        <div class="card-body p-2">
            <div class="table-responsive">
                <table class="table table-sm table-bordered text-center" style=" text-align: center; font-size: 9pt !important;">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>من شيفت</th>
                            <th>إلى شيفت</th>
                            <th>تاريخ التغيير</th>
                            <th>السبب</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shiftHistories as $index => $history)
                        @php
                            $fromShift = \App\Models\Shift::find($history->from_shift_id);
                            $toShift = \App\Models\Shift::find($history->to_shift_id);
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{ $fromShift->name ?? 'شيفت ' . $history->from_shift_id }}
                                @if($fromShift)
                                <small class="d-block text-muted">
                                    {{ substr($fromShift->start_time, 0, 5) . ' - ' . substr($fromShift->end_time, 0, 5) }}
                                </small>
                                @endif
                            </td>
                            <td>
                                {{ $toShift->name ?? 'شيفت ' . $history->to_shift_id }}
                                @if($toShift)
                                <small class="d-block text-muted">
                                    {{ substr($toShift->start_time, 0, 5) . ' - ' . substr($toShift->end_time, 0, 5) }}
                                </small>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($history->change_date)->format('d/m/Y') }}</td>
                            <td>{{ $history->reason ?? 'تغيير شيفت' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
                                        <div class="col-md-6 mb-2"><strong>🏗️ المشروع:</strong>
                                            {{ $employee->project->name ?? '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>💼 المسمى الوظيفي:</strong>
                                            {{ $employee->job_title ?? '-' }}</div>
                                        @can('عرض المرتبات')
<div class="col-md-6 mb-2">
    <strong>💰 الراتب الأساسي:</strong>
    @if($employee->salary_hidden)
        <span class="salary-blurred">
            {{ $employee->hidden_dots }}
        </span>
    @else
        {{ number_format($employee->base_salary, 2) }} {{ $employee->currency }}
    @endif
</div>
@endcan
                                        <div class="col-md-6 mb-2"><strong>🎓 الشهادة العلمية:</strong>
                                            {{ $employee->certificate ?? '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>🛡️ مؤمن عليه:</strong>
                                            {{ $employee->insured == 'yes' ? 'نعم' : 'لا' }}</div>
                                        @if ($employee->insured == 'yes')
                                            <div class="col-md-6 mb-2"><strong>📋 نوع التأمين:</strong>
                                                {{ $employee->insurance_type == 'percentage' ? 'نسبة مئوية' : 'قيمة ثابتة' }}</div>
                                            <div class="col-md-6 mb-2">
                                                <strong>{{ $employee->insurance_type == 'percentage' ? '📊 قيمة التأمين:' : '💵 قيمة التأمين:' }}</strong>
                                                {{ $employee->insurance_type == 'percentage' ? number_format($employee->insurance_value ?? 5.125, 3) . '%' : number_format($employee->insurance_value ?? 0, 2) }}
                                                @if ($employee->insurance_type == 'percentage')
                                                    <small class="insurance-hint">📊 نسبة مئوية</small>
                                                @else
                                                    <small class="insurance-hint">💵 قيمة ثابتة</small>
                                                @endif
                                            </div>
                                        @endif
                                        <!-- 🪪 بطاقة الحصر -->
                                        <div class="col-md-6 mb-2"><strong>📅 تاريخ التعيين:</strong>
                                            {{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>🌴 عدد الإجازات السنوية:</strong>
                                            {{ $employee->annual_leaves ?? '-' }}</div>
                                        <div class="col-md-6 mb-2">
                                        <strong>✅ الحالة:</strong>
                                        @if($employee->is_active)
                                            <span class="badge bg-success px-3 py-2 shadow-sm">نشط</span>
                                        @else
                                            <div>
                                                <span class="badge bg-danger px-3 py-2 shadow-sm">غير نشط</span>
                                                
                                                <!-- 🔥 قسم تاريخ انتهاء العمل -->
                                                @if($employee->work_end_date)
                                                    <div class="mt-3 p-3 border border-danger rounded bg-light">
                                                        <h6 class="text-danger mb-2">
                                                            <i class="fas fa-calendar-times text-danger me-1"></i>
                                                            تاريخ انتهاء العمل
                                                        </h6>
                                                        
                                                        <!-- تاريخ انتهاء العمل -->
                                                        <div class="d-flex align-items-center mb-2">
                                                            <span class="text-dark fw-bold">📅 التاريخ:</span>
                                                            <span class="mx-2">{{ \Carbon\Carbon::parse($employee->work_end_date)->format('d/m/Y') }}</span>
                                                        </div>
                                                        
                                                        <!-- الفترة منذ/حتى تاريخ انتهاء العمل -->
                                                        @php
                                                            $workEndDate = \Carbon\Carbon::parse($employee->work_end_date);
                                                            $today = \Carbon\Carbon::today();
                                                            $daysDiff = $today->diffInDays($workEndDate, true);
                                                        @endphp
                                                        
                                                        @if($workEndDate->isPast())
                                                            <!-- حالة: العمل انتهى -->
                                                            <div class="alert alert-danger p-2 small mb-2">
                                                                <i class="fas fa-ban me-1"></i>
                                                                انتهى العمل منذ 
                                                                <strong class="mx-1">{{ $daysDiff }}</strong>
                                                                يوم
                                                            </div>
                                                            
                                                            <!-- التحقق من وجود حضور بعد تاريخ الانتهاء -->
                                                            @php
                                                                $hasAttendanceAfterEnd = $employee->attendances()
                                                                    ->whereDate('date', '>', $workEndDate)
                                                                    ->exists();
                                                            @endphp
                                                            
                                                            @if($hasAttendanceAfterEnd)
                                                                <div class="alert alert-warning p-2 small">
                                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                                    ⚠ يوجد سجلات حضور بعد تاريخ انتهاء العمل
                                                                </div>
                                                            @endif
                                                        @elseif($workEndDate->isToday())
                                                            <!-- حالة: العمل ينتهي اليوم -->
                                                            <div class="alert alert-warning p-2 small mb-2">
                                                                <i class="fas fa-hourglass-end me-1"></i>
                                                                العمل ينتهي اليوم
                                                            </div>
                                                        @else
                                                            <!-- حالة: العمل لم ينتهي بعد -->
                                                            <div class="alert alert-info p-2 small mb-2">
                                                                <i class="fas fa-hourglass-half me-1"></i>
                                                                العمل ينتهي بعد 
                                                                <strong class="mx-1">{{ $daysDiff }}</strong>
                                                                يوم
                                                            </div>
                                                        @endif
                                                    </div>
                                                @else
                                                    <!-- حالة: تاريخ انتهاء العمل غير محدد -->
                                                    <div class="mt-2">
                                                        <small class="text-warning fs-6 d-flex align-items-center">
                                                            <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                                                            تاريخ انتهاء العمل غير محدد
                                                        </small>
                                                    </div>
                                                @endif
                                                
                                                <!-- عرض آخر تاريخ حضور -->
                                                @if($employee->last_attendance_date)
                                                    <div class="mt-2">
                                                        <small class="fs-5 text-muted d-flex align-items-center">
                                                            <i class="fas fa-calendar-check text-info me-1"></i>
                                                            آخر حضور: 
                                                            <strong class="text-dark mx-1">{{ \Carbon\Carbon::parse($employee->last_attendance_date)->format('d/m/Y') }}</strong>
                                                        </small>
                                                    </div>
                                                @else
                                                    <div class="mt-2">
                                                        <small class="text-muted">
                                                            <i class="fas fa-exclamation-circle text-warning me-1"></i>
                                                            لم يُسجَّل أي حضور سابق
                                                        </small>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                        <div class="col-md-6 mb-2"><strong>📝 ملاحظات:</strong> {{ $employee->notes ?? '-' }}</div>
                                        <div class="col-md-6 mb-2"><strong>⚙️ عمالة منتظمة:</strong>
                                            {{ $employee->work_status == 'regular' ? 'نعم' : 'لا' }}
                                            @if ($employee->work_status == 'casual')
                                                <small class="custom-small">سيتم احتساب يوميات العمل فقط بدون احتساب الإجازات الأسبوعية أو الرسمية 🕒</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- 🪪 بطاقة الحصر -->
                            <div class="col-md-12 mb-4">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-light fw-bold">
                                        🪪 بطاقة الحصر
                                    </div>
                                    <div class="card-body">
                                        @if($employee->census_card_issue_date)
                                            @php
                                                $issueDate = \Carbon\Carbon::make($employee->census_card_issue_date);
                                                $expiryDate = $issueDate ? $issueDate->copy()->addYear() : null;
                                                $today = \Carbon\Carbon::today();
                            
                                                $isValid = $issueDate && $expiryDate;
                                                $isExpired = $isValid && !$expiryDate->isFuture();
                                                $isExpiringSoon = $isValid && !$isExpired && $expiryDate->diffInDays($today, true) <= 60;
                                                $isNormal = $isValid && !$isExpired && !$isExpiringSoon;
                                            @endphp
                            
                                            @if($isValid)
                                                @if($isExpired)
                                                    {{-- حالة منتهية الصلاحية --}}
                                                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                                                        <i class="fas fa-times-circle fa-2x me-3 text-danger"></i>
                                                        <div>
                                                            <h5 class="mb-1">❌ بطاقة الحصر منتهية الصلاحية!</h5>
                                                            <p class="mb-1">
                                                                <strong>تاريخ الإصدار:</strong> {{ $issueDate->format('d/m/Y') }}
                                                            </p>
                                                            <p class="mb-1">
                                                                <strong>تاريخ الانتهاء:</strong> {{ $expiryDate->format('d/m/Y') }}
                                                            </p>
                                                            <p class="mb-0">
                                                                <span class="badge bg-dark">منتهية منذ {{ $today->diffInDays($expiryDate, true) }} يومًا</span>
                                                                <small class="d-block mt-1 text-muted">يجب تجديد بطاقة الحصر فورًا.</small>
                                                            </p>
                                                        </div>
                                                    </div>
                                                @elseif($isExpiringSoon)
                                                    {{-- حالة على وشك الانتهاء --}}
                                                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                                                        <i class="fas fa-exclamation-triangle fa-2x me-3 text-warning"></i>
                                                        <div>
                                                            <h5 class="mb-1">⚠️ بطاقة الحصر على وشك الانتهاء!</h5>
                                                            <p class="mb-1">
                                                                <strong>تاريخ الإصدار:</strong> {{ $issueDate->format('d/m/Y') }}
                                                            </p>
                                                            <p class="mb-1">
                                                                <strong>تاريخ الانتهاء:</strong> {{ $expiryDate->format('d/m/Y') }}
                                                            </p>
                                                            <p class="mb-0">
                                                                <span class="badge bg-danger">ينتهي خلال {{ $expiryDate->diffInDays($today, true) }} يومًا</span>
                                                                <small class="d-block mt-1 text-muted">يرجى تجديد بطاقة الحصر قبل انتهاء صلاحيتها.</small>
                                                            </p>
                                                        </div>
                                                    </div>
                                                @else
                                                    {{-- حالة سارية --}}
                                                    <div class="alert alert-success d-flex align-items-center" role="alert">
                                                        <i class="fas fa-check-circle fa-2x me-3 text-success"></i>
                                                        <div>
                                                            <h5 class="mb-1">تم إصدار بطاقة حصر لهذا الموظف</h5>
                                                            <p class="mb-1">
                                                                <strong>تاريخ الإصدار:</strong> {{ $issueDate->format('d/m/Y') }}
                                                            </p>
                                                            <p class="mb-1">
                                                                <strong>تاريخ الانتهاء:</strong> {{ $expiryDate->format('d/m/Y') }}
                                                            </p>
                                                            <p class="mb-0">
                                                                <span class="badge bg-success">سارية</span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="alert alert-light border border-secondary d-flex align-items-center" role="alert">
                                                    <i class="fas fa-exclamation-triangle fa-2x me-3 text-muted"></i>
                                                    <div>
                                                        <h5 class="mb-1 text-muted">لا توجد بطاقة حصر</h5>
                                                        <p class="mb-0 text-muted">البيانات غير صالحة.</p>
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            <div class="alert alert-light border border-secondary d-flex align-items-center" role="alert">
                                                <i class="fas fa-exclamation-triangle fa-2x me-3 text-muted"></i>
                                                <div>
                                                    <h5 class="mb-1 text-muted">لا توجد بطاقة حصر</h5>
                                                    <p class="mb-0 text-muted">لم يتم تسجيل بطاقة حصر لهذا الموظف.</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                            <!-- المعلومات البنكية -->
                        <div class="col-md-12 mt-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light fw-bold">
                                    <i class="fas fa-university me-2"></i> 🏦 المعلومات البنكية
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <strong>🏦 اسم البنك:</strong> 
                                            {{ $employee->bank_name ?? '-' }}
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <strong>🔢 رقم الحساب:</strong> 
                                            {{ $employee->bank_account_number ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ===== قسم العقود المبسط ===== -->
<div class="col-md-12 mt-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-file-contract me-2"></i> 📋 عقود العمل
            </div>
            @if($employee->has_contract)
                <span class="badge bg-success">✅ عقد نشط</span>
            @else
                <span class="badge bg-secondary">لا يوجد عقد نشط</span>
            @endif
        </div>
        <div class="card-body">
            @php
                // جلب جميع عقود الموظف من جدول العقود
                $allContracts = \App\Models\EmployeeContract::where('employee_id', $employee->id)
                    ->orderBy('start_date', 'desc')
                    ->get();
            @endphp

            @if($allContracts->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-sm table-bordered text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>بداية العقد</th>
                                <th>نهاية العقد</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allContracts as $index => $contract)
                                @php
                                    $start = \Carbon\Carbon::parse($contract->start_date);
                                    $end = \Carbon\Carbon::parse($contract->end_date);
                                    
                                    $isActive = $contract->is_active && $end->isFuture();
                                    $isCurrent = $contract->is_active && $employee->has_contract && 
                                                 $employee->contract_start_date == $contract->start_date && 
                                                 $employee->contract_end_date == $contract->end_date;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $start->format('d/m/Y') }}</td>
                                    <td>{{ $end->format('d/m/Y') }}</td>
                                    <td>
                                        @if($isCurrent)
                                            <span class="badge bg-success">✅ حالي</span>
                                        @elseif($end->isPast())
                                            <span class="badge bg-secondary">منتهي</span>
                                        @else
                                            <span class="badge bg-info">ساري</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- معلومات العقد الحالي بشكل مبسط -->
                @if($employee->has_contract && $employee->contract_start_date)
                    <div class="mt-2 p-2 bg-light rounded">
                        <small>
                            <strong>العقد الحالي:</strong>
                            {{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }} 
                            → 
                            {{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}
                            @php
                                $endDate = \Carbon\Carbon::parse($employee->contract_end_date);
                            @endphp
                            @if($endDate->isPast())
                                <span class="badge bg-danger">منتهي</span>
                            @elseif($endDate->diffInDays(now(), true) <= 30)
                                <span class="badge bg-warning text-dark">ينتهي قريباً</span>
                            @else
                                <span class="badge bg-success">ساري</span>
                            @endif
                        </small>
                    </div>
                @endif

            @else
                {{-- إذا لم يكن هناك عقود في جدول العقود الجديد --}}
                @if($employee->has_contract && $employee->contract_start_date)
                    <div class="alert alert-info">
                        <small>
                            <strong>العقد الحالي:</strong>
                            {{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }} 
                            → 
                            {{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}
                            @php
                                $endDate = \Carbon\Carbon::parse($employee->contract_end_date);
                            @endphp
                            @if($endDate->isPast())
                                <span class="badge bg-danger">منتهي</span>
                            @elseif($endDate->diffInDays(now(), true) <= 30)
                                <span class="badge bg-warning text-dark">ينتهي قريباً</span>
                            @else
                                <span class="badge bg-success">ساري</span>
                            @endif
                        </small>
                        <small class="d-block text-muted mt-1">
                            <i class="fas fa-info-circle me-1"></i>
                            هذه البيانات من جدول الموظفين
                        </small>
                    </div>
                @else
                    <div class="text-center text-muted py-2">
                        <i class="fas fa-info-circle me-1"></i>
                        لا توجد عقود مسجلة لهذا الموظف
                    </div>
                @endif
            @endif
@can('عقود العمل')
            <!-- أزرار الإجراءات -->
            <div class="mt-2 text-center">
                <a href="{{ route('contracts.manage', ['project_id' => $employee->project_id, 'employee_id' => $employee->id]) }}" 
                   class="btn btn-primary btn-sm">
                    <i class="fas fa-edit me-1"></i> إدارة العقود
                </a>
                @if($employee->has_contract && $employee->contract_end_date)
                    <a href="{{ route('contracts.print', $employee->id) }}" 
                       target="_blank" 
                       class="btn btn-info btn-sm">
                        <i class="fas fa-file-pdf me-1"></i> طباعة العقد
                    </a>
                @endif
            </div>
            @endcan
        </div>
    </div>
</div>
<!-- ===== نهاية قسم العقود ===== -->
                        <!-- قسم بطاقات الهوية -->
                        <div class="col-12 mt-5">
                            @include('partials.id_cards')
                        </div>
    
                        <hr>
    
                        <h5 class="text-primary mb-3">📄 المستندات</h5>
                        @if ($employee->documents->isNotEmpty())
                            <div class="row">
                                @foreach ($employee->documents as $document)
                                    <div class="col-md-4 mb-4">
                                        <div class="card h-100 shadow-sm border-0">
                                            @if (Str::endsWith($document->file_path, ['.jpg', '.jpeg', '.png', '.gif', '.bmp', '.webp']))
                                                <img src="{{ asset('public/storage/' . $document->file_path) }}"
                                                    alt="Document Image" class="card-img-top rounded-top shadow-sm"
                                                    style="height: 200px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center"
                                                    style="height: 200px;">
                                                    <span class="text-muted">📎 لا يمكن عرض هذا النوع</span>
                                                </div>
                                            @endif
                                            <div class="card-body">
                                                <h6 class="card-title mb-1">📁 {{ $document->file_name }}</h6>
                                                <p class="mb-1"><strong>📑 النوع:</strong> {{ $document->type ?? '-' }}</p>
                                                <p class="mb-2"><strong>📝 الوصف:</strong>
                                                    {{ $document->description ?? '-' }}</p>
                                                <p class="mb-0"><small class="text-muted">تاريخ الرفع:
                                                        {{ $document->created_at->format('Y-m-d') }}</small></p>
                                            </div>
                                            <div class="card-footer bg-light text-center d-flex justify-content-center gap-2">
                                                <a href="{{ asset('public/storage/' . $document->file_path) }}" target="_blank"
                                                    class="btn btn-sm btn-primary shadow-sm">👁‍🗨 عرض</a>
                                                <a href="{{ asset('public/storage/' . $document->file_path) }}" download
                                                    class="btn btn-sm btn-success shadow-sm">📥 تحميل</a>
                                             
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i> لا توجد مستندات مرفوعة لهذا الموظف
                            </div>
                        @endif
    
                        <div class="mt-4 d-flex justify-content-end gap-2">
                            
                            @canany(['تعديل', 'المستندات'])
                                <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning shadow-sm">
                                    <i class="fas fa-edit me-1"></i> تعديل
                                </a>
                            @endcanany
                            <a href="{{ route('employees.index') }}" class="btn btn-secondary shadow-sm">
                                <i class="fas fa-arrow-left me-1"></i> رجوع
                            </a>
                           
<!-- أزرار الطباعة والإقرار الثابتة -->
<div class="print-button-container no-print" style="display: flex; flex-direction: column; gap: 10px;">
    <button class="print-btn" onclick="printEmployeeCV()">
        <i class="fas fa-print fa-lg"></i>
        طباعة البيانات
    </button>
    <button class="print-btn print-btn-acknowledgment" onclick="printAcknowledgment()">
        <i class="fas fa-file-signature fa-lg"></i>
        طباعة إقرار
    </button>
</div>

<style>
    .print-btn-acknowledgment {
        background: linear-gradient(135deg, #c9a84c 0%, #a88a35 100%) !important;
        box-shadow: 0 6px 20px rgba(201, 168, 76, 0.4) !important;
    }
    .print-btn-acknowledgment:hover {
        background: linear-gradient(135deg, #a88a35 0%, #c9a84c 100%) !important;
        box-shadow: 0 10px 25px rgba(201, 168, 76, 0.6) !important;
    }
</style>

<!-- محتوى الطباعة المخفي - تصميم صفحة واحدة -->
<div id="print-content" class="print-content-wrapper">
    <!-- ترويسة الطباعة -->
    <div class="print-header no-break">
        <h1>الملف الوظيفي - {{ $employee->name }}</h1>
        <div class="subtitle">البيانات والمعلومات المهنية</div>
        <div class="employee-id">
            <span class="icon-bullet">📋</span> الرقم الوظيفي: {{ $employee->job_number ? $employee->job_number : 'EMP-' . $employee->id }}
            @if($employee->department)
            | <span class="icon-bullet">🏢</span> القسم: {{ $employee->department->name }}
            @endif
        </div>
    </div>

    <!-- الصورة والمعلومات الأساسية في صف واحد -->
    <div class="compact-grid no-break">
        <!-- الصورة -->
        <div class="compact-section">
            <div class="print-photo-container">
                @if ($employee->photo)
                    <img src="{{ asset('public/storage/' . $employee->photo) }}" alt="صورة الموظف">
                @else
                    <div style="width: 150px; height: 150px; border: 1px dashed #ddd; display: flex; align-items: center; justify-content: center; color: #999;">
                        لا توجد صورة
                    </div>
                @endif
            </div>
        </div>
        
        <!-- المعلومات الأساسية -->
        <div class="compact-section">
            <div class="info-row">
                <span class="info-label"><span class="icon-bullet">📅</span> تاريخ الميلاد:</span>
                <span class="info-value">{{ $employee->birth_date ? \Carbon\Carbon::parse($employee->birth_date)->format('d/m/Y') : 'غير محدد' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label"><span class="icon-bullet">⚧️</span> الجنس:</span>
                <span class="info-value">{{ $employee->gender ? ($employee->gender == 'male' ? 'ذكر' : 'أنثى') : 'غير محدد' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label"><span class="icon-bullet">💍</span> الحالة الاجتماعية:</span>
                <span class="info-value">{{ $employee->marital_status ? ['single' => 'أعزب', 'married' => 'متزوج', 'divorced' => 'مطلق', 'widowed' => 'أرمل'][$employee->marital_status] : 'غير محدد' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label"><span class="icon-bullet">🌍</span> الجنسية:</span>
                <span class="info-value">{{ $employee->nationality ?? 'غير محدد' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label"><span class="icon-bullet">🆔</span> الرقم الوطني:</span>
                <span class="info-value">{{ $employee->id_number ?? 'غير محدد' }}</span>
            </div>
        </div>
    </div>

    <!-- معلومات الاتصال -->
    <div class="section-title no-break"><span class="icon-bullet">📞</span> معلومات الاتصال</div>
    <div class="compact-grid no-break">
        <div class="compact-section">
            <div class="info-row">
                <span class="info-label">البريد الإلكتروني:</span>
                <span class="info-value">{{ $employee->email ?? 'غير محدد' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">رقم الهاتف:</span>
                <span class="info-value">{{ $employee->phone ?? 'غير محدد' }}</span>
            </div>
        </div>
        <div class="compact-section">
            <div class="info-row">
                <span class="info-label">العنوان:</span>
                <span class="info-value">{{ $employee->address ?? 'غير محدد' }}</span>
            </div>
        </div>
    </div>
<!-- المعلومات البنكية -->
<div class="col-md-12 mt-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-light fw-bold">
            <i class="fas fa-university me-2"></i> 🏦 المعلومات البنكية
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-2">
                    <strong>🏦 اسم البنك:</strong> 
                    {{ $employee->bank_name ?? '-' }}
                </div>
                <div class="col-md-6 mb-2">
                    <strong>🔢 رقم الحساب:</strong> 
                    {{ $employee->bank_account_number ?? '-' }}
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- المعلومات الوظيفية -->
    <div class="section-title no-break"><span class="icon-bullet">💼</span> المعلومات الوظيفية</div>
    <div class="compact-grid no-break">
        <div class="compact-section">
            <div class="info-row">
                <span class="info-label">المسمى الوظيفي:</span>
                <span class="info-value">{{ $employee->job_title ?? 'غير محدد' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">نوع الموظف:</span>
                <span class="info-value">{{ $employee->employee_type == 'vip' ? 'VIP' : ($employee->employee_type == 'excluded' ? 'مُستثنى' : 'عادي') }}}</span>
            </div>
            <div class="info-row">
                <span class="info-label">تاريخ التعيين:</span>
                <span class="info-value">{{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('d/m/Y') : 'غير محدد' }}</span>
            </div>
            @if($employee->project)
            <div class="info-row">
                <span class="info-label">المشروع:</span>
                <span class="info-value">{{ $employee->project->name }}</span>
            </div>
            @endif
        </div>
        <div class="compact-section">
            
            <!-- تاريخ تغيير الشيفتات للطباعة -->
@if($shiftHistories->isNotEmpty())
<div class="section-title no-break">
    <span class="icon-bullet">📅</span> تاريخ تغيير الشيفتات
</div>
<div class="no-break" style="margin-bottom: 5px;">
    <table style="width: 100%; border-collapse: collapse; text-align: center; font-size: 8pt !important;">
        <thead>
            <tr style="background: #2c3e50; color: white;">
                <th style="padding: 4px; border: 1px solid #ddd;">#</th>
                <th style="padding: 4px; border: 1px solid #ddd;">من شيفت</th>
                <th style="padding: 4px; border: 1px solid #ddd;">إلى شيفت</th>
                <th style="padding: 4px; border: 1px solid #ddd;">تاريخ التغيير</th>
                <th style="padding: 4px; border: 1px solid #ddd;">السبب</th>
            </tr>
        </thead>
        <tbody>
            @foreach($shiftHistories as $index => $history)
            @php
                $fromShift = \App\Models\Shift::find($history->from_shift_id);
                $toShift = \App\Models\Shift::find($history->to_shift_id);
            @endphp
            <tr>
                <td style="padding: 5px; border: 1px solid #ddd;">{{ $index + 1 }}</td>
                <td style="padding: 5px; border: 1px solid #ddd;">
                    {{ $fromShift->name ?? 'شيفت ' . $history->from_shift_id }}
                    @if($fromShift)
                    <div style="font-size: 6pt; color: #666;">
                        {{ substr($fromShift->start_time, 0, 5) . ' - ' . substr($fromShift->end_time, 0, 5) }}
                    </div>
                    @endif
                </td>
                <td style="padding: 5px; border: 1px solid #ddd;">
                    {{ $toShift->name ?? 'شيفت ' . $history->to_shift_id }}
                    @if($toShift)
                    <div style="font-size: 6pt; color: #666;">
                        {{ substr($toShift->start_time, 0, 5) . ' - ' . substr($toShift->end_time, 0, 5) }}
                    </div>
                    @endif
                </td>
                <td style="padding: 5px; border: 1px solid #ddd;">{{ \Carbon\Carbon::parse($history->change_date)->format('d/m/Y') }}</td>
                <td style="padding: 5px; border: 1px solid #ddd;">{{ $history->reason ?? 'تغيير شيفت' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@if($employee->shift)
            <div class="info-row">
                <span class="info-label">الشيفت:</span>
                <span class="info-value">{{ $employee->shift->name }}</span>
            </div>
            @endif
            <div class="info-row">
                <span class="info-label">الإجازات السنوية:</span>
                <span class="info-value">{{ $employee->annual_leaves ?? 'غير محدد' }} يوم</span>
            </div>
            <div class="info-row">
                <span class="info-label">الحالة:</span>
                <span class="info-value">
                    @if($employee->is_active)
                    <span style="color: #28a745;">نشط</span>
                    @else
                    <span style="color: #dc3545;">غير نشط</span>
                    @endif
                </span>
            </div>
            @can('عرض المرتبات')
            <div class="info-row">
    <span class="info-label">الراتب الأساسي:</span>
    <span class="info-value">
        @if($employee->salary_hidden)
            {{ $employee->hidden_dots }}
        @else
            {{ number_format($employee->base_salary, 2) }} {{ $employee->currency }}
        @endif
    </span>
</div>
            @endcan
        </div>
    </div>

    <!-- التأمين والعقد -->
    <div class="compact-grid no-break">
        @if($employee->insured == 'yes')
        <div class="compact-section">
            <div class="section-title" style="font-size: 10pt !important;"><span class="icon-bullet">🛡️</span> معلومات التأمين</div>
            <div class="info-row">
                <span class="info-label">مؤمن عليه:</span>
                <span class="info-value">نعم</span>
            </div>
            <div class="info-row">
                <span class="info-label">نوع التأمين:</span>
                <span class="info-value">{{ $employee->insurance_type == 'percentage' ? 'نسبة مئوية' : 'قيمة ثابتة' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">قيمة التأمين:</span>
                <span class="info-value">
                    {{ $employee->insurance_type == 'percentage' ? number_format($employee->insurance_value ?? 5.125, 3) . '%' : number_format($employee->insurance_value ?? 0, 2) }}
                </span>
            </div>
        </div>
        @endif

        @if($employee->has_contract)
        <div class="compact-section">
            <div class="section-title" style="font-size: 10pt !important;"><span class="icon-bullet">📝</span> عقد العمل</div>
            <div class="info-row">
                <span class="info-label">تاريخ البداية:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">تاريخ النهاية:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}</span>
            </div>
            @php
                $startDate = \Carbon\Carbon::parse($employee->contract_start_date);
                $endDate = \Carbon\Carbon::parse($employee->contract_end_date);
                $totalDays = $startDate->diffInDays($endDate, true);
            @endphp
            <div class="info-row">
                <span class="info-label">المدة:</span>
                <span class="info-value">{{ $totalDays }} يوم ({{ round($totalDays/30) }} شهر)</span>
            </div>
        </div>
        @endif
    </div>

    <!-- بطاقة الحصر -->
    @if($employee->census_card_issue_date)
    <div class="section-title no-break"><span class="icon-bullet">🪪</span> بطاقة الحصر</div>
    <div class="census-compact no-break">
        @php
            $issueDate = \Carbon\Carbon::make($employee->census_card_issue_date);
            $expiryDate = $issueDate ? $issueDate->copy()->addYear() : null;
            $today = \Carbon\Carbon::today();
            $isValid = $issueDate && $expiryDate;
            $isExpired = $isValid && !$expiryDate->isFuture();
            $isExpiringSoon = $isValid && !$isExpired && $expiryDate->diffInDays($today, true) <= 60;
        @endphp

        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
            <div>
                <strong>تاريخ الإصدار:</strong> {{ $issueDate->format('d/m/Y') }}
            </div>
            <div>
                <strong>تاريخ الانتهاء:</strong> {{ $expiryDate->format('d/m/Y') }}
            </div>
        </div>
        
        <div style="text-align: center;">
            @if($isExpired)
                <span class="status-badge" style="background: #ffebee !important; color: #c62828 !important; border: 1px solid #ef9a9a;">
                    ⚠️ منتهية الصلاحية (منذ {{ $today->diffInDays($expiryDate, true) }} يوم)
                </span>
            @elseif($isExpiringSoon)
                <span class="status-badge" style="background: #fff8e1 !important; color: #f57c00 !important; border: 1px solid #ffcc80;">
                    ⏳ تنتهي خلال {{ $expiryDate->diffInDays($today, true) }} يوم
                </span>
            @else
                <span class="status-badge" style="background: #e8f5e9 !important; color: #2e7d32 !important; border: 1px solid #a5d6a7;">
                    ✅ سارية المفعول
                </span>
            @endif
        </div>
    </div>
    @endif

  

    <!-- الملاحظات -->
    @if($employee->notes)
    <div class="section-title no-break"><span class="icon-bullet">📝</span> ملاحظات إضافية</div>
    <div style="padding: 8px; border: 1px solid #eee; border-radius: 4px; margin-bottom: 15px; font-size: 9pt; background: #f9f9f9 !important; no-break;">
        {{ $employee->notes }}
    </div>
    @endif

    <!-- تذييل الصفحة -->
    <div class="print-footer no-break">
        <div class="print-date">
            تم الطباعة في: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
        </div>
        <div style="font-weight: bold;">
            نظام إدارة الموارد البشرية
        </div>
       
    </div>
</div>

<script>
function printEmployeeCV() {
    // حفظ المحتوى الأصلي
    const originalContent = document.body.innerHTML;
    const originalTitle = document.title;
    
    // تعيين عنوان جديد
    document.title = `بيانات - {{ $employee->name }}`;
    
    // إخفاء كل شيء ما عدا محتوى الطباعة
    const allElements = document.querySelectorAll('body > *:not(#print-content)');
    allElements.forEach(el => {
        el.style.display = 'none';
    });
    
    // إظهار محتوى الطباعة
    const printContent = document.getElementById('print-content');
    if (printContent) {
        printContent.style.display = 'block';
        printContent.style.visibility = 'visible';
        document.body.style.padding = '0';
        document.body.style.margin = '0';
    }
    
    // إضافة CSS للطباعة مباشرة
    const printStyles = document.createElement('style');
    printStyles.innerHTML = `
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }
            
            body {
                margin: 0 !important;
                padding: 20px !important;
                font-family: 'Noto Naskh Arabic', Arial, sans-serif !important;
                direction: rtl !important;
                font-size: 12pt !important;
                color: #000 !important;
                background: white !important;
            }
            
            #print-content {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .no-break {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            
            .print-header {
                text-align: center;
                border-bottom: 2px solid #2c3e50;
                padding-bottom: 10px;
                margin-bottom: 15px;
            }
            
            .compact-grid {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin: 10px 0;
            }
            
            .compact-section {
                width: calc(50% - 4px);
            }
            
            .info-row {
                display: flex;
                justify-content: space-between;
                padding: 4px 12px;
                border-bottom: 1px dotted #eee;
                font-size: 11pt;
            }
            
            .section-title {
                background: #f8f9fa;
                padding: 6px 10px;
                border-right: 3px solid #3498db;
                margin: 12px 0 8px 0;
                font-size: 13pt;
                font-weight: bold;
            }
            
            img {
                max-width: 150px !important;
                max-height: 150px !important;
            }
        }
    `;
    document.head.appendChild(printStyles);
    
    // الانتظار لتحميل الصور
    setTimeout(() => {
        // طباعة الصفحة
        window.print();
        
        // إعادة كل شيء كما كان
        setTimeout(() => {
            // إزالة الأنماط المضافة
            if (document.head.contains(printStyles)) {
                document.head.removeChild(printStyles);
            }
            
            // استعادة المحتوى الأصلي
            document.body.innerHTML = originalContent;
            document.title = originalTitle;
            
            // إعادة تحميل الصفحة لاستعادة الأحداث
            window.location.reload();
        }, 100);
    }, 500);
}

// نسخة بديلة تستخدم نافذة منبثقة (أكثر موثوقية)
function printEmployeePopup() {
    const printContent = document.getElementById('print-content').innerHTML;
    
    // إنشاء نافذة جديدة
    const printWindow = window.open('', '_blank', 'width=800,height=600');
    
    // إضافة محتوى وأسلوب الطباعة
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>بيانات  - {{ $employee->name }}</title>
            <style>
                @page {
                    size: A4 portrait;
                    margin: 15mm;
                }
                
                body {
                    font-family: 'Noto Naskh Arabic', Arial, sans-serif;
                    direction: rtl;
                    text-align: right;
                    margin: 25px;
                    padding: 15px;
                    font-size: 14pt;
                    color: #000;
                    background: white;
                }
                
                .print-header {
                    text-align: center;
                    border-bottom: 2px solid #2c3e50;
                    padding-bottom: 10px;
                    margin-bottom: 15px;
                }
                
                .compact-grid {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 8px;
                    margin: 10px 0;
                }
                
                .compact-section {
                    width: calc(50% - 4px);
                }
                
                .info-row {
                    display: flex;
                    justify-content: space-between;
                    padding: 8px 12px;
                    border-bottom: 1px dotted #eee;
                    font-size: 13pt;
                }
                
                .section-title {
                    background: #f8f9fa;
                    padding: 8px 12px;
                    border-right: 3px solid #3498db;
                    margin: 12px 0 8px 0;
                    font-size: 14pt;
                    font-weight: bold;
                }
                
                img { 
                    max-width: 150px;
                    max-height: 150px;
                    border: 1px solid #ddd;
                    border-radius: 3px;
                }
                
                @media print {
                    body {
                        padding: 0;
                    }
                    
                    .no-break {
                        page-break-inside: avoid;
                    }
                }
            </style>
        </head>
        <body>
            ${printContent}
            <script>
                window.onload = function() {
                    window.print();
                    setTimeout(() => {
                        window.close();
                    }, 500);
                };
            ${'<' + '/script>'}
        </body>
        </html>
    `);
    
    printWindow.document.close();
}

// ============================================
// دالة طباعة الإقرار
// ============================================
// ============================================
// دالة طباعة الإقرار
// ============================================
function printAcknowledgment() {
    const employeeName = '{{ $employee->name }}';
    const jobTitle = '{{ $employee->job_title ?? "غير محدد" }}';
    const jobNumber = '{{ $employee->job_number ?? "EMP-" . $employee->id }}';
    const department = '{{ $employee->department->name ?? "غير محدد" }}';
    
    // ===== بيانات الشيفت =====
    @if($employee->shift)
        const shiftName = '{{ $employee->shift->name ?? "" }}';
        const shiftStart = '{{ $employee->shift->start_time ? substr($employee->shift->start_time, 0, 5) : "" }}';
        const shiftEnd = '{{ $employee->shift->end_time ? substr($employee->shift->end_time, 0, 5) : "" }}';
    @else
        const shiftName = '';
        const shiftStart = '';
        const shiftEnd = '';
    @endif
    
    const today = new Date();
    const months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
                    'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    const formattedDate = today.getDate() + ' ' + months[today.getMonth()] + ' ' + today.getFullYear();

    const printWindow = window.open('', '_blank', 'width=900,height=700');
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>إقرار - ${employeeName}</title>
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Noto+Kufi+Arabic:wght@400;500;600;700;800;900&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                html, body {
                    margin: 0;
                    padding: 0;
                    width: 100%;
                    min-height: 100%;
                    background: #f0f0f0;
                    direction: rtl;
                    font-family: 'Cairo', 'Noto Kufi Arabic', sans-serif;
                }
                
                .no-print {
                    text-align: center;
                    padding: 12px;
                    background: #fff;
                    border-bottom: 2px solid #ddd;
                    position: sticky;
                    top: 0;
                    z-index: 1000;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                }
                .no-print button {
                    padding: 9px 28px;
                    border: none;
                    border-radius: 6px;
                    font-size: 14px;
                    font-weight: 700;
                    cursor: pointer;
                    font-family: 'Cairo', sans-serif;
                    margin: 0 8px;
                    transition: all 0.3s;
                }
                .no-print .btn-print {
                    background: #C9A84C;
                    color: #0A1628;
                }
                .no-print .btn-print:hover {
                    background: #dbb95e;
                    transform: translateY(-2px);
                }
                .no-print .btn-close {
                    background: #333;
                    color: #fff;
                }
                .no-print .btn-close:hover {
                    background: #555;
                }
                
                .acknowledgment-wrapper {
                    padding: 15px;
                    display: flex;
                    justify-content: center;
                }
                
                .acknowledgment-page {
                    width: 210mm;
                    min-height: 297mm;
                    background: #ffffff;
                    padding: 10mm 16mm;
                    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
                    border-radius: 8px;
                    position: relative;
                    display: flex;
                    flex-direction: column;
                }
                
                /* ===== HEADER ===== */
                .ack-header {
                    text-align: center;
                    border-bottom: 3px solid #0A1628;
                    padding-bottom: 10px;
                    margin-bottom: 15px;
                }
                .ack-header-row {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 15px;
                }
                .ack-header-left, .ack-header-right {
                    flex: 1;
                    font-size: 11px;
                    color: #555;
                    line-height: 1.7;
                    font-family: 'Cairo', sans-serif;
                }
                .ack-header-left { text-align: right; }
                .ack-header-right { text-align: left; }
                .ack-header-center {
                    text-align: center;
                    flex: 2;
                }
                .ack-logo {
                    width: 65px;
                    height: 65px;
                    margin: 0 auto 4px;
                    border-radius: 50%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border: 2px solid #C9A84C;
                    background: white;
                }
                .ack-logo img {
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                    padding: 3px;
                }
                .ack-company-name {
                    color: #0A1628;
                    font-weight: 900;
                    margin: 0;
                    font-size: 18px;
                    font-family: 'Cairo', sans-serif;
                    letter-spacing: 0.5px;
                    line-height: 1.3;
                }
                .ack-company-sub {
                    font-size: 10px;
                    color: #666;
                    margin-top: 2px;
                    font-weight: 500;
                    font-family: 'Cairo', sans-serif;
                }
                
                /* ===== TITLE ===== */
                .ack-title-box {
                    text-align: center;
                    margin: 8px 0 15px;
                }
                .ack-title-box h2 {
                    color: #0A1628;
                    font-size: 20px;
                    margin: 0;
                    font-family: 'Cairo', sans-serif;
                    font-weight: 900;
                    background: linear-gradient(135deg, #faf9f6, #f0ede5);
                    display: inline-block;
                    padding: 6px 35px;
                    border: 2px solid #C9A84C;
                    border-radius: 8px;
                    letter-spacing: 1px;
                }
                
                /* ===== EMPLOYEE INFO BOX ===== */
                .ack-employee-info {
                    background: linear-gradient(135deg, #fbf9f4 0%, #f5f0e6 100%);
                    border-right: 4px solid #C9A84C;
                    border-radius: 6px;
                    padding: 10px 15px;
                    margin-bottom: 15px;
                }
                .ack-info-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 6px 25px;
                }
                .ack-info-item {
                    display: flex;
                    align-items: baseline;
                    gap: 6px;
                    font-size: 13px;
                    font-family: 'Cairo', sans-serif;
                    line-height: 1.6;
                }
                .ack-info-item .label {
                    font-weight: 800;
                    color: #0A1628;
                    min-width: 95px;
                    font-size: 12px;
                }
                .ack-info-item .value {
                    color: #1a1a1a;
                    font-weight: 600;
                    font-size: 13px;
                }
                .ack-info-item .value.highlight {
                    color: #C9A84C;
                    font-weight: 800;
                }
                
                /* ===== BODY ===== */
                .ack-body {
                    flex: 1;
                    font-size: 14px;
                    line-height: 1.9;
                    color: #1a1a1a;
                    font-family: 'Cairo', sans-serif;
                    text-align: justify;
                }
                .ack-recipient {
                    font-size: 15px;
                    font-weight: 800;
                    color: #0A1628;
                    margin-bottom: 10px;
                    text-align: right;
                }
                .ack-greeting {
                    font-size: 14px;
                    font-weight: 700;
                    color: #0A1628;
                    margin-bottom: 10px;
                    text-align: right;
                }
                .ack-intro {
                    background: #fafaf7;
                    border-right: 3px solid #C9A84C;
                    padding: 8px 12px;
                    border-radius: 4px;
                    margin-bottom: 12px;
                    font-weight: 600;
                    font-size: 13px;
                    text-indent: 0 !important;
                    line-height: 1.8;
                }
                
                /* ===== LIST ===== */
                .ack-list {
                    list-style: none;
                    padding: 0;
                    margin: 10px 15px 12px 0;
                }
                .ack-list li {
                    padding: 5px 10px 5px 0;
                    margin-bottom: 5px;
                    font-size: 13px;
                    line-height: 1.8;
                    border-right: 3px solid #C9A84C;
                    padding-right: 12px;
                    text-indent: 0;
                }
                .ack-list li strong {
                    color: #0A1628;
                    font-weight: 800;
                }
                
                /* ===== CLOSING ===== */
                .ack-closing {
                    text-align: center;
                    font-size: 14px;
                    font-weight: 700;
                    color: #0A1628;
                    margin-top: 15px;
                    margin-bottom: 12px;
                    padding-top: 10px;
                    border-top: 2px dashed #e8e4d8;
                }
                
                /* ===== SIGNATURES ===== */
                .ack-signatures {
                    margin-top: auto;
                    padding-top: 15px;
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-end;
                    gap: 30px;
                }
                .ack-signature-box {
                    text-align: center;
                    flex: 1;
                }
                .ack-signature-line {
                    width: 170px;
                    border-bottom: 2px solid #0A1628;
                    margin: 0 auto 8px;
                    height: 45px;
                }
                .ack-signature-name {
                    font-weight: 900;
                    color: #0A1628;
                    font-size: 13px;
                    font-family: 'Cairo', sans-serif;
                    margin-bottom: 3px;
                }
                .ack-signature-title {
                    font-size: 11px;
                    color: #555;
                    font-weight: 600;
                    font-family: 'Cairo', sans-serif;
                }
                
                /* ===== FOOTER ===== */
                .ack-footer {
                    margin-top: 15px;
                    padding-top: 10px;
                    border-top: 1px solid #e8e4dc;
                    font-size: 10px;
                    color: #888;
                    text-align: center;
                    font-family: 'Cairo', sans-serif;
                    line-height: 1.6;
                }
                
                @media print {
                    html, body {
                        background: #fff !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }
                    .no-print {
                        display: none !important;
                    }
                    .acknowledgment-wrapper {
                        padding: 0 !important;
                    }
                    .acknowledgment-page {
                        width: 100% !important;
                        min-height: auto !important;
                        box-shadow: none !important;
                        border-radius: 0 !important;
                        padding: 8mm 14mm !important;
                    }
                    @page {
                        margin: 0 !important;
                        size: A4 portrait;
                    }
                }
            </style>
        </head>
        <body>
            <div class="no-print">
                <button class="btn-print" onclick="window.print()">🖨️ طباعة</button>
                <button class="btn-close" onclick="window.close()">✖ إغلاق</button>
            </div>
            
            <div class="acknowledgment-wrapper">
                <div class="acknowledgment-page">
                    
                    <!-- ===== HEADER ===== -->
                    <div class="ack-header">
                        <div class="ack-header-row">
                            <div class="ack-header-left">
                                <div><strong>التاريخ:</strong> ${formattedDate}</div>
                                <div><strong>الرقم الوظيفي:</strong> ${jobNumber}</div>
                            </div>
                            <div class="ack-header-center">
                                <div class="ack-logo">
                                    <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة"
                                         onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\\'fas fa-mountain\\' style=\\'font-size: 30px; color: #0A1628;\\'></i>'">
                                </div>
                                <h1 class="ack-company-name">شركة القمم العالية القابضة</h1>
                                <div class="ack-company-sub">للمقاولات والاستثمار العقاري</div>
                            </div>
                            <div class="ack-header-right">
                                <div><i class="fas fa-map-marker-alt" style="color: #C9A84C; width: 13px;"></i> بنغازي - ليبيا</div>
                                <div><i class="fas fa-envelope" style="color: #C9A84C; width: 13px;"></i> info@highpeaksco.com</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- ===== TITLE ===== -->
                    <div class="ack-title-box">
                        <h2>إقــرار والتزام</h2>
                    </div>
                    
                    <!-- ===== EMPLOYEE INFO ===== -->
                    <div class="ack-employee-info">
                        <div class="ack-info-grid">
                            <div class="ack-info-item">
                                <span class="label">👤 الاسم:</span>
                                <span class="value highlight">${employeeName}</span>
                            </div>
                            <div class="ack-info-item">
                                <span class="label">💼 المسمى الوظيفي:</span>
                                <span class="value">${jobTitle}</span>
                            </div>
                            <div class="ack-info-item">
                                <span class="label">🔢 الرقم الوظيفي:</span>
                                <span class="value highlight">${jobNumber}</span>
                            </div>
                            ${shiftName || shiftStart ? `
                            <div class="ack-info-item">
                                <span class="label">⏰ الشيفت:</span>
                                <span class="value">
                                    ${shiftName ? shiftName : ''}
                                    ${shiftStart && shiftEnd ? `(${shiftStart} - ${shiftEnd})` : ''}
                                </span>
                            </div>
                            ` : ''}
                        </div>
                    </div>
                    
                    <!-- ===== BODY ===== -->
                    <div class="ack-body">
                        <div class="ack-recipient">
                            السيد / ${employeeName} المحترم
                        </div>
                        
                        <div class="ack-greeting">
                            تحية طيبة وبعد،،،
                        </div>
                        
                        <div class="ack-intro">
                            نحيطكم علمًا بضرورة الالتزام التام بالتعليمات واللوائح المنظمة لسير العمل داخل الشركة، وذلك على النحو التالي:
                        </div>
                        
                                                <ul class="ack-list">
                            <li>
                                <strong>أولاً:</strong> الالتزام التام بمواعيد العمل الرسمية وبصمة الحضور والانصراف، حيث تُحتسب كل ثلاث حالات تأخير يوم خصم كامل وفقًا للنظام المعمول به.
                            </li>
                            <li>
                                <strong>ثانياً:</strong> يُعتبر الموظف متأخرًا إذا حضر بعد موعد بداية العمل بأكثر من (30) دقيقة، ويتم احتساب اليوم كاملًا كيوم تأخير وفقًا للنظام.
                            </li>
                            <li>
                                <strong>ثالثاً:</strong> يجب تسجيل بصمة الحضور والانصراف يوميًا، وفي حال عدم تسجيل البصمة دون عذر أو إذن معتمد، يتم الخصم وفقًا للنظام.
                            </li>
                            <li>
                                <strong>رابعاً:</strong> لا يجوز الخروج من الإدارة المركزية أثناء ساعات العمل إلا بعد الحصول على إذن مسبق من إدارة الشؤون الإدارية، وفي حال الخروج دون الحصول على الإذن المسبق، يتم احتساب مدة الخروج واتخاذ الإجراء والخصم وفقًا للنظام.
                            </li>
                            <li>
                                <strong>خامساً:</strong> لا يُسمح بالخروج المبكر من العمل قبل انتهاء ساعات العمل الرسمية بدون إذن كتابي معتمد من الإدارة المختصة، وفي حال المخالفة يتم اتخاذ الإجراءات والخصم وفقًا للنظام.
                            </li>
                        </ul>
                        
                        <p style="text-indent: 20px; text-align: justify; font-size: 13px; line-height: 1.9;">
                            نأمل من سيادتكم الالتزام التام بما ورد أعلاه، والتقيد بتعليمات العمل المعتمدة من قبل الشركة، علمًا بأن هذه التعليمات تأتي في إطار تنظيم العمل وتحقيق بيئة عمل منضبطة ومثمرة للجميع.
                        </p>
                        
                        <div class="ack-closing">
                            <strong>وتفضلوا بقبول فائق الاحترام والتقدير،،،</strong>
                        </div>
                    </div>
                    
                    <!-- ===== SIGNATURES ===== -->
                    <div class="ack-signatures">
                        
                        <div class="ack-signature-box">
                            <div class="ack-signature-line"></div>
                            <div class="ack-signature-name">${employeeName}</div>
                            <div class="ack-signature-title">توقيع الموظف بالإستلام</div>
                        </div>
                        <div class="ack-signature-box">
                            <div class="ack-signature-line"></div>
                            <div class="ack-signature-name">محمد حمزة المسماري</div>
                            <div class="ack-signature-title">مدير إدارة الشؤون الإدارية</div>
                        </div>
                    </div>
                    
                    <!-- ===== FOOTER ===== -->
                    <div class="ack-footer">
                        <div><i class="fas fa-copy"></i> صورة إلى: ملف الموظف / إدارة الشؤون الإدارية</div>
                        <div style="margin-top: 3px;">© شركة القمم العالية القابضة - جميع الحقوق محفوظة</div>
                    </div>
                    
                </div>
            </div>
            
            <script>
                window.onload = function() {
                    setTimeout(function() {
                        window.print();
                    }, 600);
                };
            ${'<' + '/script>'}
        </body>
        </html>
    `);
    
    printWindow.document.close();
}

// استخدام النسخة المنبثقة كخيار بديل
document.querySelector('.print-btn').onclick = printEmployeePopup;

// اختصار Ctrl+P
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        e.preventDefault();
        printEmployeePopup();
    }
});
</script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    
