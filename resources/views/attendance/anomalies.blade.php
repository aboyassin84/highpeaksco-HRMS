@extends('layouts.app')

@section('title', 'الحالات الغير متوقعة في الحضور')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>الحالات الغير متوقعة في تسجيلات الحضور</h4>
            @if(request()->has('project_id') && !$anomalies->isEmpty())
                <span class="badge bg-light text-dark fs-6">
                    إجمالي الحالات الغير متوقعة: {{ $anomalies->count() }}
                </span>
            @endif
        </div>
        
        <div class="card-body">
            <!-- فلتر المشروع والشهر -->
            <form method="GET" action="{{ route('attendance.anomalies') }}" class="row g-3 mb-4">
                <div class="col-md-5">
                    <label class="form-label fw-bold"><i class="fas fa-building me-1"></i>المشروع</label>
                    <select name="project_id" class="form-select" required>
                        <option value="">-- اختر المشروع --</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProject == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-5">
                    <label class="form-label fw-bold"><i class="fas fa-calendar-alt me-1"></i>الشهر</label>
                    <input type="month" name="month" class="form-control" 
                           value="{{ $selectedMonth }}" required>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> عرض
                    </button>
                </div>
            </form>
            
            @if(request()->has('project_id'))
                @if($anomalies->isEmpty())
                    <div class="alert alert-success text-center py-4">
                        <i class="fas fa-check-circle fa-3x mb-3 text-success"></i>
                        <h4>لا توجد حالات غير متوقعة في هذا الشهر</h4>
                        <p class="mb-0 text-muted">جميع تسجيلات الحضور سليمة ✅</p>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>تم العثور على <strong>{{ $anomalies->count() }}</strong> حالة غير متوقعة
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped text-center align-middle DataTable" id="anomaliesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">نوع الخطأ</th>
                                    <th class="text-center">الموظف</th>
                                    <th class="text-center">كود الموظف</th>
                                    <th class="text-center">القسم</th>
                                    <th class="text-center">اليوم</th>
                                    <th class="text-center">التاريخ</th>
                                    <th class="text-center">الشيفت الرسمي</th>
                                    <th class="text-center">الحضور الفعلي</th>
                                    <th class="text-center">الملاحظات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($anomalies as $index => $item)
                                    <tr class="{{ 
                                        $item['type'] == 'equal_times' ? 'table-warning' : 
                                        ($item['type'] == 'reversed_times' ? 'table-danger' : 
                                        ($item['type'] == 'short_duration' ? 'table-info' : 'table-light')) 
                                    }}">
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @php
                                                $badgeClass = match($item['type']) {
                                                    'equal_times' => 'bg-warning text-dark',
                                                    'reversed_times' => 'bg-danger',
                                                    'short_duration' => 'bg-info text-dark',
                                                    'late_checkin' => 'bg-secondary',
                                                    'early_checkout' => 'bg-secondary',
                                                    'unusual_checkin', 'unusual_checkout' => 'bg-secondary',
                                                    default => 'bg-dark'
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }} p-2">
                                                {{ $item['type_text'] }}
                                                @if(isset($item['confidence']))
                                                    <br><small>{{ $item['confidence'] }}%</small>
                                                @endif
                                            </span>
                                        </td>
                                        <td class="fw-bold">{{ $item['employee']->name }}</td>
                                        <td>EMP-{{ $item['employee']->id }}</td>
                                        <td>{{ $item['employee']->department->name ?? '-' }}</td>
                                        <td>{{ $item['day_name'] }}</td>
                                        <td>{{ $item['date_formatted'] }}</td>
                                        
                                        <!-- الشيفت الرسمي (عرض أفضل) -->
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center gap-1">
                                                <span class="badge bg-primary px-3 py-2">{{ $item['shift_start'] }}</span>
                                                <span class="mx-1">←</span>
                                                <span class="badge bg-success px-3 py-2">{{ $item['shift_end'] }}</span>
                                            </div>
                                            @if(isset($item['shift_type']))
                                                <small class="text-muted d-block mt-1">({{ $item['shift_type'] }})</small>
                                            @endif
                                        </td>
                                        
                                        <!-- الحضور الفعلي (عمود واحد) -->
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center gap-1">
                                                <span class="badge bg-primary px-3 py-2">{{ $item['check_in'] }}</span>
                                                <span class="mx-1">←</span>
                                                <span class="badge bg-success px-3 py-2">{{ $item['check_out'] }}</span>
                                            </div>
                                            @if(isset($item['work_duration']))
                                                <small class="text-muted d-block mt-1">{{ number_format($item['work_duration'], 1) }} ساعة</small>
                                            @endif
                                        </td>
                                        
                                        <!-- الملاحظات -->
                                        <td style="max-width: 200px;">
                                            <small class="text-muted">{{ $item['notes'] }}</small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @else
                <div class="alert alert-light text-center py-5">
                    <i class="fas fa-hand-pointer fa-3x mb-3 text-muted"></i>
                    <h5>يرجى اختيار المشروع والشهر</h5>
                    <p class="text-muted">سيتم عرض الحالات الغير متوقعة هنا</p>
                </div>
            @endif
        </div>
    </div>
</div>


<style>
    .table th {
        white-space: nowrap;
        vertical-align: middle;
    }
    .badge {
        font-size: 0.9rem;
        padding: 6px 12px;
    }
    .table-warning {
        background-color: #fff3cd !important;
    }
    .table-danger {
        background-color: #f8d7da !important;
    }
    .table-info {
        background-color: #d1ecf1 !important;
    }
    .gap-1 {
        gap: 0.25rem;
    }
    /* تحسين للطباعة */
    @media print {
        .btn, form, .alert-info {
            display: none !important;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>


@endsection