@extends('layouts.app')

@section('title', 'إدارة تسجيل عهدة سيارات')

@section('content')
<style>
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-active { background: #d4edda; color: #155724; }
    .status-returned { background: #e2e3e5; color: #383d41; }
    .status-overdue { background: #f8d7da; color: #721c24; }
    .status-available { background: #d1ecf1; color: #0c5460; }
    .status-maintenance { background: #fff3cd; color: #856404; }

    .assignment-card {
        border-left: 4px solid #007bff;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    }

    .stats-card {
        color: white;
        border-radius: 15px;
    }

    .employee-vehicles-badge {
        background: #17a2b8;
        color: white;
        border-radius: 12px;
        padding: 2px 8px;
        font-size: 0.75rem;
        margin-right: 5px;
    }

    /* تنسيق التبويبات */
    .nav-tabs-custom {
        border-bottom: 3px solid #e9ecef;
    }

    .nav-tabs-custom .nav-link {
        border: none;
        color: #6c757d;
        font-weight: 600;
        padding: 1rem 1.5rem;
        transition: all 0.3s ease;
    }

    .nav-tabs-custom .nav-link:hover {
        border: none;
        color: #007bff;
        background: rgba(0,123,255,0.1);
    }

    .nav-tabs-custom .nav-link.active {
        border: none;
        border-bottom: 3px solid #007bff;
        color: #007bff;
        background: transparent;
    }

    .tab-content {
        background: white;
        border-radius: 0 0 15px 15px;
        padding: 0;
    }

    /* تنسيق جدول الموظفين */
    .employee-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.1rem;
    }

    .employee-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .employee-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    /* تنسيق المودال للطباعة */
    @media print {
        .modal-header,
        .modal-footer {
            display: none !important;
        }
        .modal-content {
            box-shadow: none !important;
            border: none !important;
        }
        .modal {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
    }

    /* تنسيق البطاقات في إحصائيات المشاريع */
    .project-card {
        transition: all 0.3s ease;
        border-radius: 8px;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 1px solid #e9ecef;
        min-height: 140px;
    }

    .project-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #007bff;
    }

    .project-icon {
        width: 40px;
        height: 40px;
        margin: 0 auto;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .vehicle-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .vehicle-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .vehicle-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .project-name {
        font-weight: 600;
        line-height: 1.3;
        min-height: 2.2em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* أحجام الخطوط المخصصة */
    .fs-7 {
        font-size: 0.875rem !important;
    }

    .fs-8 {
        font-size: 0.85rem !important;
    }

    .vehicle-type-badge {
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .type-light { background: #e3f2fd; color: #1565c0; }
    .type-pickup { background: #e8f5e8; color: #2e7d32; }
    .type-heavy { background: #fff3e0; color: #ef6c00; }
    
    /* تنسيق التبويبات الداخلية للمشاريع والمواقع */
.nav-pills-custom {
    border-bottom: 2px solid #e9ecef;
}

.nav-pills-custom .nav-link {
    border: none;
    color: #6c757d;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s ease;
    border-radius: 8px 8px 0 0;
    margin-right: 5px;
}

.nav-pills-custom .nav-link:hover {
    border: none;
    color: #007bff;
    background: rgba(0,123,255,0.1);
}

.nav-pills-custom .nav-link.active {
    border: none;
    border-bottom: 3px solid #007bff;
    color: #007bff;
    background: transparent;
}
</style>

<div class="container-fluid py-4">
    <div class="card-body" id="container">
        
        <!-- الإحصائيات -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stats-card shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body">
                        <h2 class="mb-0">{{ $activeAssignments }}</h2>
                        <p class="mb-0">سيارة مسجلة حالياً</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stats-card shadow-sm" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <div class="card-body">
                        <h2 class="mb-0">{{ $availableVehicles }}</h2>
                        <p class="mb-0">سيارة متاحة (بالمخزن)</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stats-card shadow-sm" style="background: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%);">
                    <div class="card-body">
                        <h2 class="mb-0">{{ $totalPeopleWithVehicles }}</h2>
                        <p class="mb-0">شخص مع سيارة</p>
                        <small class="text-white-50">
                            ({{ $employeesWithVehicles }} موظف + {{ $boardMembersWithVehicles }} موظف)
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stats-card shadow-sm" style="background: linear-gradient(135deg, #fdbb2d 0%, #22c1c3 100%);">
                    <div class="card-body">
                        <h2 class="mb-0">{{ $overdueAssignments }}</h2>
                        <p class="mb-0">متأخر في الإرجاع</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- رأس الصفحة وزر إنشاء -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="text-primary mb-1">
                            <i class="fas fa-car-side me-2"></i>إدارة تخصيص السيارات
                        </h2>
                        <p class="text-muted mb-0">إدارة وتتبع تخصيص السيارات للموظفين</p>
                    </div>
                    @can('إضافة')
                    <a href="{{ route('vehicle-assignments.create') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-plus me-2"></i>تخصيص جديد
                    </a>
                    @endcan
                </div>
            </div>
        </div>

        <!-- تبويبات الصفحة -->
        <div class="row">
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-header bg-transparent px-0 pt-0">
                        <ul class="nav nav-tabs nav-tabs-custom" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="assignments-tab" data-bs-toggle="tab" 
                                        data-bs-target="#assignments" type="button" role="tab">
                                    <i class="fas fa-list me-2"></i>سجل التخصيصات
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="people-tab" data-bs-toggle="tab" 
                                        data-bs-target="#people" type="button" role="tab">
                                    <i class="fas fa-users me-2"></i>الأشخاص والمركبات
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="projects-tab" data-bs-toggle="tab" 
                                        data-bs-target="#projects" type="button" role="tab">
                                    <i class="fas fa-project-diagram me-2"></i>توزيع المشاريع
                                </button>
                            </li>
                            <!-- التبويب الجديد -->
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="warehouse-tab" data-bs-toggle="tab" 
                                        data-bs-target="#warehouse" type="button" role="tab">
                                    <i class="fas fa-warehouse me-2"></i>السيارات بالمخزن
                                    <span class="badge bg-success ms-1">{{ $availableVehicles }}</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-0">
                        <div class="tab-content" id="myTabContent">
                            
                            <!-- تبويب سجل التخصيصات -->
                            <div class="tab-pane fade show active" id="assignments" role="tabpanel">
                                <!-- فلترة -->
                                <div class="p-4 border-bottom">
                                    <form method="GET" class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">الحالة</label>
                                            <select name="status" class="form-select">
                                                <option value="">جميع الحالات</option>
                                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                                                <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>تم الإرجاع</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">السيارة</label>
                                            <select name="vehicle_id" class="form-select">
                                                <option value="">جميع السيارات</option>
                                                @foreach($vehicles as $vehicle)
                                                    <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                                        {{ $vehicle->name }} - {{ $vehicle->plate_number }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">الشخص</label>
                                            <select name="person_id" class="form-select" id="personSelect">
                                                <option value="">جميع الأشخاص</option>
                                                @foreach($allPeopleWithAssignments as $person)
                                                    <option value="{{ isset($person->department) ? 'emp_' . $person->id : 'board_' . $person->id }}" 
                                                            data-vehicles-count="{{ $person->current_assignments_count }}"
                                                            {{ request('person_id') == (isset($person->department) ? 'emp_' . $person->id : 'board_' . $person->id) ? 'selected' : '' }}>
                                                        {{ $person->name }} 
                                                        @if($person->current_assignments_count > 0)
                                                            ({{ $person->current_assignments_count }} سيارة)
                                                        @endif
                                                        - {{ isset($person->department) ? 'موظف' : 'موظف' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-muted" id="personVehiclesInfo"></small>
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary me-2">
                                                <i class="fas fa-filter me-1"></i>تصفية
                                            </button>
                                            <a href="{{ route('vehicle-assignments.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-redo me-1"></i>إعادة تعيين
                                            </a>
                                        </div>
                                    </form>
                                </div>

                                <!-- جدول التخصيصات -->
                                <div class="p-4">
                                        <h2 style="
    font-family: 'Cairo', sans-serif;
    font-size: 22px;
    color: #ffffff;
    background: linear-gradient(135deg, #3498db, #2ecc71);
    padding: 12px 8px;
    border-radius: 8px;
    width: fit-content;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
">
   السيارات المخصصة  🚗
</h2>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover DataTable">
                                            <thead class="table-success">
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th class="text-center">السيارة</th>
                                                    <th class="text-center">نوع السيارة</th>
                                                    <th class="text-center">الموظف</th>
                                                    <th class="text-center">تاريخ التخصيص</th>
                                                    <th class="text-center">الإرجاع المتوقع</th>
                                                    <th class="text-center">الحالة</th>
                                                    <th class="text-center">الغرض</th>
                                                    <th class="text-center">الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($assignments as $assignment)
                                                    <tr class="assignment-card">
                                                        <td class="text-center">{{ $assignment->id }}</td>
                                                        <td class="text-center">
                                                            {{ $assignment->vehicle->name }} ({{ $assignment->vehicle->plate_number }})
                                                        </td>
                                                         <!-- العمود الجديد: نوع السيارة -->
                                                        <td class="text-center" style="white-space: nowrap;">
    @if($assignment->vehicle->type == 'light')
        <span class="vehicle-type-badge type-light">سيارة عادية</span>
    @elseif($assignment->vehicle->type == 'pickup')
        <span class="vehicle-type-badge type-pickup">نقل خفيف</span>
    @elseif($assignment->vehicle->type == 'heavy')
        <span class="vehicle-type-badge type-heavy">نقليات ثقيلة</span>
    @else
        <span class="vehicle-type-badge">غير محدد</span>
    @endif

    {{-- الموديل تحت النوع بلون مختلف --}}
    @if(!empty($assignment->vehicle->model))
        <div style="color: #007bff; font-size: 13px; margin-top: 4px;">
            {{ $assignment->vehicle->model }}
        </div>
    @endif
</td>

        
                                                        <td class="text-center">
                                                            @if($assignment->employee)
                                                                {{ $assignment->employee->name }}
                                                                @if($assignment->employee->current_assignments_count > 0)
                                                                    <br>
                                                                    <small class="employee-vehicles-badge">
                                                                        {{ $assignment->employee->current_assignments_count }} سيارة
                                                                    </small>
                                                                @endif
                                                            @elseif($assignment->boardMember)
                                                                {{ $assignment->boardMember->name }}
                                                                <br>
                                                                <small class="employee-vehicles-badge" style="background: #ffc107; color: #000;">
                                                                    (موظف)
                                                                </small>
                                                            @else
                                                                غير محدد
                                                            @endif
                                                        </td>
                                                        <td class="text-center">{{ $assignment->assigned_date }}</td>
                                                        <td class="text-center">
                                                            {{ $assignment->expected_return_date ? $assignment->expected_return_date->format('Y-m-d') : 'غير محدد' }}
                                                            @if($assignment->expected_return_date && $assignment->expected_return_date->lt(now()) && !$assignment->return_date)
                                                                <br><small class="text-danger">متأخر</small>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if($assignment->return_date)
                                                                <span class="status-badge status-returned">تم الإرجاع</span>
                                                            @else
                                                                <span class="status-badge status-active">نشط</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">{{ Str::limit($assignment->purpose, 30) }}</td>
                                                        <td class="text-center">
                                                            <div class="btn-group btn-group-sm">
                                                            @can('إضافة')
                                                                @if(!$assignment->return_date)
                                                                    <form action="{{ route('vehicle-assignments.return', $assignment->id) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        <button type="submit" class="btn btn-success" title="إرجاع" onclick="return confirm('هل أنت متأكد من إرجاع السيارة؟')">
                                                                            <i class="fas fa-undo"></i>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            @endcan
                                                                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#assignmentModal{{ $assignment->id }}" title="عرض التفاصيل">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            @can('حذف')
                                                                <form action="{{ route('vehicle-assignments.destroy', $assignment->id) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger" title="حذف" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            @endcan
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <!-- Modal التفاصيل -->
                                                    <div class="modal fade" id="assignmentModal{{ $assignment->id }}" tabindex="-1" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-primary text-white">
                                                                    <h5 class="modal-title">تفاصيل التخصيص</h5>
                                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <h6>معلومات السيارة:</h6>
                                                                    <p><strong>الاسم:</strong> {{ $assignment->vehicle->name }}</p>
                                                                    <p><strong>اللوحة:</strong> {{ $assignment->vehicle->plate_number }}</p>
                                                                    <p><strong>الموديل:</strong> {{ $assignment->vehicle->model }}</p>

                                                                    <h6 class="mt-3">معلومات الشخص:</h6>
                                                                    @if($assignment->employee)
                                                                        <p><strong>الاسم:</strong> {{ $assignment->employee->name }}</p>
                                                                        <p><strong>النوع:</strong> موظف</p>
                                                                        <p><strong>القسم:</strong> {{ $assignment->employee->department->name ?? 'غير محدد' }}</p>
                                                                        <p><strong>عدد السيارات الحالية:</strong> 
                                                                            <span class="badge bg-info">{{ $assignment->employee->current_assignments_count ?? 0 }}</span>
                                                                        </p>
                                                                    @elseif($assignment->boardMember)
                                                                        <p><strong>الاسم:</strong> {{ $assignment->boardMember->name }}</p>
                                                                        <p><strong>النوع:</strong> موظف</p>
                                                                        <p><strong>المنصب:</strong> {{ $assignment->boardMember->position ?? 'غير محدد' }}</p>
                                                                        <p><strong>المشروع:</strong> {{ $assignment->boardMember->project->name ?? 'غير محدد' }}</p>
                                                                    @else
                                                                        <p><strong>الشخص:</strong> غير محدد</p>
                                                                    @endif

                                                                    <h6 class="mt-3">تفاصيل التخصيص:</h6>
                                                                    <p><strong>الغرض:</strong> {{ $assignment->purpose }}</p>
                                                                    <p><strong>تاريخ التخصيص:</strong> {{ $assignment->assigned_date }}</p>
                                                                    <p><strong>الإرجاع المتوقع:</strong> {{ $assignment->expected_return_date ? $assignment->expected_return_date->format('Y-m-d') : 'غير محدد' }}</p>
                                                                    @if($assignment->return_date)
                                                                        <p><strong>تاريخ الإرجاع الفعلي:</strong> {{ $assignment->return_date->format('Y-m-d') }}</p>
                                                                    @endif
                                                                    <p><strong>ملاحظات:</strong> {{ $assignment->notes ?? 'لا توجد' }}</p>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                                    <button type="button" class="btn btn-primary" onclick="window.print()">
                                                                        <i class="fas fa-print me-1"></i>طباعة
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- تبويب الأشخاص والمركبات -->
                            <div class="tab-pane fade" id="people" role="tabpanel">
                                
                                <div class="p-4">
                                        <h2 style="
    font-family: 'Cairo', sans-serif;
    font-size: 22px;
    color: #ffffff;
    background: linear-gradient(135deg, #3498db, #2ecc71);
    padding: 12px 8px;
    border-radius: 8px;
    width: fit-content;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
">
   الأشخاص و المركبات  🚗
</h2>
                                    @if($allPeopleStats->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover DataTable">
                                                <thead class="table-success">
                                                    <tr>
                                                        <th class="text-center">#</th>
                                                        <th>الشخص</th>
                                                        <th class="text-center">النوع</th>
                                                        <th class="text-center">القسم/المنصب</th>
                                                        <th class="text-center">السيارات النشطة</th>
                                                        <th class="text-center">إجمالي التخصيصات</th>
                                                        <th class="text-center">المسترجعة</th>
                                                        <th class="text-center">المتأخرة</th>
                                                        <th class="text-center">الإجراءات</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($allPeopleStats as $index => $person)
                                                    <tr class="@if($person->overdue_assignments_count > 0) table-warning @endif">
                                                        <td class="text-center">
                                                            <span class="badge bg-secondary">{{ $index + 1 }}</span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="employee-avatar me-3">
                                                                    {{ substr($person->name, 0, 1) }}
                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-0 text-dark">{{ $person->name }}</h6>
                                                                    <small class="text-muted">
                                                                        @if($person->person_type == 'employee')
                                                                            {{ $person->email ?? '___' }}
                                                                        @else
                                                                            {{ $person->project->name ?? '___' }}
                                                                        @endif
                                                                    </small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            @if($person->person_type == 'employee')
                                                                <span class="badge bg-info">موظف</span>
                                                            @else
                                                                <span class="badge bg-warning">موظف</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-secondary">{{ $person->department_name }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-success fs-6">{{ $person->active_assignments_count }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-primary fs-6">{{ $person->total_assignments_count }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-secondary fs-6">{{ $person->returned_assignments_count }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            @if($person->overdue_assignments_count > 0)
                                                                <span class="badge bg-danger fs-6">
                                                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $person->overdue_assignments_count }}
                                                                </span>
                                                            @else
                                                                <span class="badge bg-success fs-6">0</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <!--<button class="btn btn-sm btn-outline-primary rounded-pill" -->
                                                            <!--        data-bs-toggle="modal" -->
                                                            <!--        data-bs-target="#personVehiclesModal{{ $person->person_type }}_{{ $person->id }}">-->
                                                            <!--    <i class="fas fa-eye me-1"></i>عرض السيارات-->
                                                            <!--</button>-->
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-car-side fa-3x mb-3"></i>
                                                <h5 class="mb-2">لا يوجد أشخاص لديهم سيارات حالياً</h5>
                                                <p class="mb-0">جميع السيارات متاحة أو لم يتم تخصيصها</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- تبويب توزيع المشاريع -->
<!-- تبويب توزيع المشاريع والمواقع -->
<div class="tab-pane fade" id="projects" role="tabpanel">
    <div class="p-4">
        <!-- تبويبات داخلية للمشاريع والمواقع -->
        <ul class="nav nav-pills nav-pills-custom mb-4" id="projectsSitesTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="projects-tab-inner" data-bs-toggle="tab" 
                        data-bs-target="#projects-inner" type="button" role="tab">
                    <i class="fas fa-project-diagram me-2"></i>المشاريع
                    <span class="badge bg-primary ms-1">{{ $projectVehicleStats->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="sites-tab" data-bs-toggle="tab" 
                        data-bs-target="#sites-inner" type="button" role="tab">
                    <i class="fas fa-map-marker-alt me-2"></i>المواقع
                    <span class="badge bg-success ms-1">{{ $siteVehicleStats->count() }}</span>
                </button>
            </li>
        </ul>

        <div class="tab-content" id="projectsSitesTabContent">
            
            <!-- تبويب المشاريع الداخلي -->
            <div class="tab-pane fade show active" id="projects-inner" role="tabpanel">
                @if($projectVehicleStats->count() > 0)
                    <div class="row g-2 mb-4">
                        @foreach($projectVehicleStats as $project)
                        <div class="col-xl-3 col-md-4 col-sm-6 col-12 mb-3">
                            <div class="card project-card border-0 shadow-sm h-100" style="cursor: pointer;" 
                                 data-bs-toggle="modal" data-bs-target="#projectModal{{ $project->id }}">
                                <div class="card-body text-center p-3">
                                    <div class="project-icon mb-2">
                                        <i class="fas fa-building fs-6 text-primary"></i>
                                    </div>
                                    <h6 class="text-dark mb-1 fs-7 project-name" title="{{ $project->name }}">
                                        {{ $project->name }}
                                    </h6>
                                    
            <!-- أنواع السيارات - الإضافة الجديدة -->
            @php
                $lightCount = $project->vehicles->where('type', 'light')->count();
                $pickupCount = $project->vehicles->where('type', 'pickup')->count();
                $heavyCount = $project->vehicles->where('type', 'heavy')->count();
            @endphp
            
            @if($lightCount > 0 || $pickupCount > 0 || $heavyCount > 0)
            <div class="mb-2">
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    @if($lightCount > 0)
                    <small class="text-primary fs-8">
                        <i class="fas fa-car me-1"></i>{{ $lightCount }} عادية
                    </small>
                    @endif
                    @if($pickupCount > 0)
                    <small class="text-warning fs-8">
                        <i class="fas fa-truck me-1"></i>{{ $pickupCount }} نقل
                    </small>
                    @endif
                    @if($heavyCount > 0)
                    <small class="text-danger fs-8">
                        <i class="fas fa-truck-moving me-1"></i>{{ $heavyCount }} ثقيلة
                    </small>
                    @endif
                </div>
            </div>
            @endif
                                    <div class="d-flex justify-content-center align-items-center mb-1">
                                        <span class="badge bg-primary fs-7 px-2 py-1">
                                            <i class="fas fa-car me-1"></i>
                                            {{ $project->active_vehicles_count }} سيارة
                                        </span>
                                    </div>
                                    
                                    @if($project->employees_with_vehicles > 0)
                                    <div class="mt-1">
                                        <small class="text-info fs-8">
                                            <i class="fas fa-users me-1"></i>
                                            {{ $project->employees_with_vehicles }} (موظف)
                                        </small>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- مودال المشروع -->
                        <div class="modal fade" id="projectModal{{ $project->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">
                                            <i class="fas fa-building me-2"></i>
                                            تفاصيل المشروع: {{ $project->name }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body" id="projectContent{{ $project->id }}">
                                        <!-- إحصائيات سريعة -->
                                        <div class="row mb-4">
                                            <div class="col-md-4">
                                                <div class="card bg-light border-0 text-center p-3">
                                                    <h4 class="text-primary mb-0">{{ $project->active_vehicles_count }}</h4>
                                                    <small class="text-muted">السيارات النشطة</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="card bg-light border-0 text-center p-3">
                                                    <h4 class="text-success mb-0">{{ $project->employees_with_vehicles }}</h4>
                                                    <small class="text-muted">الأشخاص بالسيارات</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="card bg-light border-0 text-center p-3">
                                                    <h4 class="text-info mb-0">{{ $project->vehicles->count() }}</h4>
                                                    <small class="text-muted">إجمالي التخصيصات</small>
                                                </div>
                                            </div>
                                        </div>
<!-- أنواع السيارات -->
<div class="row mb-4">
    <div class="col-12">
        <h6 class="border-bottom pb-2 mb-3">
            <i class="fas fa-car me-2 text-primary"></i>
            أنواع السيارات
        </h6>
        <div class="row text-center">
            @php
                $lightCount = $project->vehicles->where('type', 'light')->count();
                $pickupCount = $project->vehicles->where('type', 'pickup')->count();
                $heavyCount = $project->vehicles->where('type', 'heavy')->count();
            @endphp
            
            <div class="col-md-4 mb-2">
                <div class="p-2 border rounded">
                    <h5 class="text-primary mb-1">{{ $lightCount }}</h5>
                    <small class="text-muted">عادية</small>
                </div>
            </div>
            
            <div class="col-md-4 mb-2">
                <div class="p-2 border rounded">
                    <h5 class="text-warning mb-1">{{ $pickupCount }}</h5>
                    <small class="text-muted">نقل</small>
                </div>
            </div>
            
            <div class="col-md-4 mb-2">
                <div class="p-2 border rounded">
                    <h5 class="text-danger mb-1">{{ $heavyCount }}</h5>
                    <small class="text-muted">ثقيلة</small>
                </div>
            </div>
        </div>
    </div>
</div>
                                        <!-- السيارات في المشروع -->
                                        <div class="mb-4">
                                            <h6 class="border-bottom pb-2 mb-3">
                                                <i class="fas fa-car me-2 text-success"></i>
                                                السيارات في المشروع
                                            </h6>
                                            @if($project->vehicles && $project->vehicles->count() > 0)
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-sm">
                                                        <thead class="table-success">
                                                            <tr>
                                                                <th class="text-center">#</th>
                                                                <th class="text-center">اسم السيارة</th>
                                                                <th class="text-center">رقم اللوحة</th>
                                                                <th class="text-center">رقم الشاسيه</th>
                                                                <th class="text-center">النوع</th>
                                                                <th class="text-center">التخصيص لــ</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($project->vehicles as $index => $vehicle)
                                                            <tr>
                                                                <td class="text-center">{{ $index + 1 }}</td>
                                                                <td class="text-center">{{ $vehicle->name }}</td>
                                                                <td class="text-center">
                                                                    <span class="badge bg-dark">{{ $vehicle->plate_number }}</span>
                                                                </td>
                                                                <td class="text-center">
                                                                    <span class="badge bg-dark">{{ $vehicle->chassis_number }}</span>
                                                                </td>
                                                                <td class="text-center" style="white-space: nowrap;">
                                                                    @if($vehicle->type == 'light')
                                                                        <span class="badge bg-primary">سيارة عادية</span>
                                                                    @elseif($vehicle->type == 'pickup')
                                                                        <span class="badge bg-warning text-dark">نقل خفيف</span>
                                                                    @else
                                                                        <span class="badge bg-danger">نقليات ثقيلة</span>
                                                                    @endif

                                                                    @if(!empty($vehicle->model))
                                                                        <div style="color: #007bff; font-size: 13px; margin-top: 4px;">
                                                                            {{ $vehicle->model }}
                                                                        </div>
                                                                    @endif
                                                                </td>
                                                                <td class="text-center">
                                                                    @if($vehicle->current_assignment)
                                                                        @if($vehicle->current_assignment->employee)
                                                                            {{ $vehicle->current_assignment->employee->name }}
                                                                            <br>
                                                                            <small class="text-muted">(موظف)</small>
                                                                        @elseif($vehicle->current_assignment->boardMember)
                                                                            {{ $vehicle->current_assignment->boardMember->name }} 
                                                                        @else
                                                                            <span class="text-muted">غير معروف</span>
                                                                        @endif
                                                                    @else
                                                                        <span class="text-muted">غير معينة</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="alert alert-info text-center">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    لا توجد سيارات في هذا المشروع
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            <i class="fas fa-times me-1"></i>إغلاق
                                        </button>
                                        <button type="button" class="btn btn-primary" onclick="printProject({{ $project->id }})">
                                            <i class="fas fa-print me-1"></i>طباعة التقرير
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- رسم بياني بسيط للتوزيع -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card bg-light border-0">
                                <div class="card-body p-3">
                                    <h6 class="text-center mb-2 fs-7">
                                        <i class="fas fa-chart-pie me-2 text-info fs-7"></i>نسبة توزيع السيارات على المشاريع
                                    </h6>
                                    <div class="progress" style="height: 20px;">
                                        @php
                                            $totalProjectVehicles = $projectVehicleStats->sum('active_vehicles_count');
                                            $colors = ['bg-primary', 'bg-success', 'bg-info', 'bg-warning', 'bg-danger', 'bg-dark'];
                                        @endphp
                                        @foreach($projectVehicleStats as $index => $project)
                                            @php
                                                $percentage = $totalProjectVehicles > 0 ? ($project->active_vehicles_count / $totalProjectVehicles) * 100 : 0;
                                                $color = $colors[$index % count($colors)];
                                            @endphp
                                            <div class="progress-bar {{ $color }} fs-8" 
                                                 role="progressbar" 
                                                 style="width: {{ $percentage }}%" 
                                                 title="{{ $project->name }}: {{ $project->active_vehicles_count }} سيارة ({{ number_format($percentage, 1) }}%)">
                                                @if($percentage > 15){{ $project->active_vehicles_count }}@endif
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="mt-2 text-center">
                                        <small class="text-muted fs-8">
                                            إجمالي السيارات في المشاريع: <strong>{{ $totalProjectVehicles }}</strong>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-project-diagram fa-2x text-muted mb-2"></i>
                        <h6 class="text-muted mb-1">لا توجد سيارات معينة على المشاريع</h6>
                        <p class="text-muted mb-0 fs-8">جميع السيارات متاحة أو غير معينة لمشاريع محددة</p>
                    </div>
                @endif
            </div>

<!-- Modals for all people vehicles -->
@foreach($allPeopleStats as $person)
<div class="modal fade" id="personVehiclesModal{{ $person->person_type }}_{{ $person->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-gradient-primary text-white">
                <div class="d-flex align-items-center w-100">
                    <div class="employee-avatar me-3">
                        {{ substr($person->name, 0, 1) }}
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="modal-title mb-0">السيارات المعينة لـ: {{ $person->name }}</h5>
                        <p class="mb-0 text-white-50">
                            {{ $person->display_type }} - {{ $person->department_name }}
                        </p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-3 text-center">
                        <div class="card bg-light border-0">
                            <div class="card-body py-3">
                                <h3 class="text-primary mb-0">{{ $person->active_assignments_count }}</h3>
                                <small class="text-muted">سيارات نشطة</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="card bg-light border-0">
                            <div class="card-body py-3">
                                <h3 class="text-success mb-0">{{ $person->total_assignments_count }}</h3>
                                <small class="text-muted">إجمالي التخصيصات</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="card bg-light border-0">
                            <div class="card-body py-3">
                                <h3 class="text-warning mb-0">{{ $person->returned_assignments_count }}</h3>
                                <small class="text-muted">مسترجعة</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="card bg-light border-0">
                            <div class="card-body py-3">
                                <h3 class="text-danger mb-0">{{ $person->overdue_assignments_count }}</h3>
                                <small class="text-muted">متأخرة</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">اسم السيارة</th>
                                <th class="text-center">رقم اللوحة</th>
                                <th class="text-center">تاريخ التخصيص</th>
                                <th class="text-center">تاريخ الإرجاع المتوقع</th>
                                <th class="text-center">الأيام المتبقية</th>
                                <th class="text-center">الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                // الحصول على التخصيصات النشطة للشخص
                                if ($person->person_type == 'employee') {
                                    $currentAssignments = \App\Models\VehicleAssignment::where('employee_id', $person->id)
                                        ->whereNull('return_date')
                                        ->with('vehicle')
                                        ->get();
                                } else {
                                    $currentAssignments = \App\Models\VehicleAssignment::where('board_member_id', $person->id)
                                        ->whereNull('return_date')
                                        ->with('vehicle')
                                        ->get();
                                }
                            @endphp
                            
                            @if($currentAssignments->count() > 0)
                                @foreach($currentAssignments as $index => $assignment)
                                @php
                                    $isOverdue = $assignment->expected_return_date && $assignment->expected_return_date < now();
                                    $daysRemaining = $assignment->expected_return_date ? now()->diffInDays($assignment->expected_return_date, false) : null;
                                @endphp
                                <tr class="@if($isOverdue) table-warning @endif">
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $index + 1 }}</span>
                                    </td>
                                    <td class="text-center">
                                        <i class="fas fa-car text-primary me-2"></i>
                                        <strong>{{ $assignment->vehicle->name ?? 'N/A' }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-dark">{{ $assignment->vehicle->plate_number ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="text-success fw-bold">{{ $assignment->assigned_date }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if($assignment->expected_return_date)
                                            <span class="fw-bold {{ $isOverdue ? 'text-danger' : 'text-info' }}">
                                                {{ $assignment->expected_return_date->format('Y-m-d') }}
                                            </span>
                                        @else
                                            <span class="text-muted">غير محدد</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($assignment->expected_return_date)
                                            @if($daysRemaining < 0)
                                                <span class="badge bg-danger">
                                                    +{{ abs($daysRemaining) }} يوم
                                                </span>
                                            @elseif($daysRemaining == 0)
                                                <span class="badge bg-warning text-dark">
                                                    اليوم الأخير
                                                </span>
                                            @else
                                                <span class="badge bg-info">
                                                    {{ $daysRemaining }} يوم
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($isOverdue)
                                            <span class="badge bg-danger">
                                                <i class="fas fa-exclamation-triangle me-1"></i>متأخرة
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>نشطة
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-car-side fa-2x mb-3"></i>
                                        <br>
                                        لا توجد سيارات معينة حالياً لهذا الشخص
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- التخصيصات السابقة -->
                @php
                    // الحصول على التخصيصات المنتهية للشخص
                    if ($person->person_type == 'employee') {
                        $pastAssignments = \App\Models\VehicleAssignment::where('employee_id', $person->id)
                            ->whereNotNull('return_date')
                            ->with('vehicle')
                            ->orderBy('return_date', 'desc')
                            ->take(5)
                            ->get();
                    } else {
                        $pastAssignments = \App\Models\VehicleAssignment::where('board_member_id', $person->id)
                            ->whereNotNull('return_date')
                            ->with('vehicle')
                            ->orderBy('return_date', 'desc')
                            ->take(5)
                            ->get();
                    }
                @endphp

                @if($pastAssignments->count() > 0)
                <div class="mt-5">
                    <h6 class="border-bottom pb-2 mb-3">
                        <i class="fas fa-history me-2 text-secondary"></i>
                        آخر التخصيصات المنتهية
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-secondary">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">اسم السيارة</th>
                                    <th class="text-center">رقم اللوحة</th>
                                    <th class="text-center">تاريخ التخصيص</th>
                                    <th class="text-center">تاريخ الإرجاع</th>
                                    <th class="text-center">مدة التخصيص</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pastAssignments as $index => $assignment)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">{{ $assignment->vehicle->name ?? 'N/A' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $assignment->vehicle->plate_number ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-center">{{ $assignment->assigned_date }}</td>
                                    <td class="text-center">{{ $assignment->return_date->format('Y-m-d') }}</td>
                                    <td class="text-center">
                                        @php
                                            $days = $assignment->return_date->diffInDays($assignment->assigned_date, true);
                                        @endphp
                                        <span class="badge bg-info">{{ $days }} يوم</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>إغلاق
                </button>
                <button type="button" class="btn btn-primary" onclick="printPersonReport('{{ $person->person_type }}_{{ $person->id }}')">
                    <i class="fas fa-print me-1"></i>طباعة التقرير
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
// دالة طباعة تقرير الشخص
function printPersonReport(personId) {
    try {
        const modal = document.getElementById('personVehiclesModal' + personId);
        if (!modal) {
            alert('لم يتم العثور على بيانات الشخص');
            return;
        }

        const personName = modal.querySelector('.modal-title').textContent.replace('السيارات المعينة لـ: ', '');
        const personInfo = modal.querySelector('.text-white-50').textContent;
        
        // الحصول على الإحصائيات
        const statCards = modal.querySelectorAll('.card.bg-light');
        const activeVehicles = statCards[0]?.querySelector('h3')?.textContent || '0';
        const totalAssignments = statCards[1]?.querySelector('h3')?.textContent || '0';
        const returnedAssignments = statCards[2]?.querySelector('h3')?.textContent || '0';
        const overdueAssignments = statCards[3]?.querySelector('h3')?.textContent || '0';
        
        // الحصول على بيانات الجدول
        const table = modal.querySelector('table');
        let tableHTML = '';
        
        if (table) {
            const rows = table.querySelectorAll('tbody tr');
            if (rows.length > 0) {
                tableHTML = `
                    <table class="vehicles-table" style="width: 100%; border-collapse: collapse; margin: 20px 0; background: white; border-radius: 8px; overflow: hidden;">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #3498db, #2980b9); color: white;">
                                <th style="padding: 12px; text-align: center; font-weight: bold; border: none;">#</th>
                                <th style="padding: 12px; text-align: center; font-weight: bold; border: none;">اسم السيارة</th>
                                <th style="padding: 12px; text-align: center; font-weight: bold; border: none;">رقم اللوحة</th>
                                <th style="padding: 12px; text-align: center; font-weight: bold; border: none;">تاريخ التخصيص</th>
                                <th style="padding: 12px; text-align: center; font-weight: bold; border: none;">تاريخ الإرجاع المتوقع</th>
                                <th style="padding: 12px; text-align: center; font-weight: bold; border: none;">الأيام المتبقية</th>
                                <th style="padding: 12px; text-align: center; font-weight: bold; border: none;">الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                
                rows.forEach((row, index) => {
                    const cells = row.querySelectorAll('td');
                    if (cells.length > 0 && cells[0].textContent.trim() !== 'لا توجد سيارات معينة حالياً لهذا الشخص') {
                        tableHTML += `
                            <tr style="${index % 2 === 0 ? 'background: #f8f9fa;' : 'background: white;'}">
                                <td style="padding: 10px; text-align: center; border-bottom: 1px solid #e9ecef;">${cells[0]?.textContent || ''}</td>
                                <td style="padding: 10px; text-align: center; border-bottom: 1px solid #e9ecef;">${cells[1]?.textContent || ''}</td>
                                <td style="padding: 10px; text-align: center; border-bottom: 1px solid #e9ecef;">${cells[2]?.textContent || ''}</td>
                                <td style="padding: 10px; text-align: center; border-bottom: 1px solid #e9ecef;">${cells[3]?.textContent || ''}</td>
                                <td style="padding: 10px; text-align: center; border-bottom: 1px solid #e9ecef;">${cells[4]?.textContent || ''}</td>
                                <td style="padding: 10px; text-align: center; border-bottom: 1px solid #e9ecef;">${cells[5]?.textContent || ''}</td>
                                <td style="padding: 10px; text-align: center; border-bottom: 1px solid #e9ecef;">${cells[6]?.textContent || ''}</td>
                            </tr>
                        `;
                    }
                });
                
                tableHTML += `
                        </tbody>
                    </table>
                `;
            } else {
                tableHTML = '<p style="text-align: center; padding: 20px; color: #6c757d;">لا توجد سيارات معينة حالياً</p>';
            }
        } else {
            tableHTML = '<p style="text-align: center; padding: 20px; color: #6c757d;">لا توجد بيانات متاحة</p>';
        }
        
        const printWindow = window.open('', '_blank', 'width=1200,height=800');
        
        printWindow.document.write(`
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <title>تقرير السيارات - ${personName}</title>
                <meta charset="utf-8">
                <style>
                    /* نفس الستايل السابق مع تعديلات بسيطة */
                    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap');
                    
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }
                    
                    body { 
                        font-family: 'Cairo', Arial, sans-serif; 
                        background: #f8f9fa;
                        color: #2c3e50;
                        line-height: 1.6;
                        padding: 20px;
                    }
                    
                    .report-container {
                        max-width: 1100px;
                        margin: 0 auto;
                        background: white;
                        border-radius: 15px;
                        box-shadow: 0 5px 25px rgba(0,0,0,0.1);
                        overflow: hidden;
                    }
                    
                    .report-header {
                        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
                        color: white;
                        padding: 30px;
                        text-align: center;
                        position: relative;
                    }
                    
                    .report-title {
                        font-size: 28px;
                        font-weight: 700;
                        margin-bottom: 10px;
                    }
                    
                    .report-subtitle {
                        font-size: 16px;
                        opacity: 0.9;
                    }
                    
                    /* باقي الستايل مشابه للستايل السابق */
                </style>
            </head>
            <body>
                <div class="report-container">
                    <div class="report-header">
                        <h1 class="report-title">تقرير السيارات المعينة</h1>
                        <p class="report-subtitle">${personName} - ${personInfo}</p>
                    </div>
                    <!-- باقي الهيكل مشابه للستايل السابق -->
                    ${tableHTML}
                </div>
            </body>
            </html>
        `);
        
        printWindow.document.close();
        
        setTimeout(() => {
            printWindow.print();
        }, 500);
        
    } catch (error) {
        console.error('خطأ في الطباعة:', error);
        alert('حدث خطأ أثناء محاولة الطباعة: ' + error.message);
    }
}
</script>
            <!-- تبويب المواقع الداخلي -->
            <div class="tab-pane fade" id="sites-inner" role="tabpanel">
                @if($siteVehicleStats->count() > 0)
                    <div class="row g-2 mb-4">
                        @foreach($siteVehicleStats as $site)
                        <div class="col-xl-3 col-md-4 col-sm-6 col-12 mb-3">
                            <div class="card project-card border-0 shadow-sm h-100" style="cursor: pointer;" 
                                 data-bs-toggle="modal" data-bs-target="#siteModal{{ $site->id }}">
                                <div class="card-body text-center p-3">
                                    <div class="project-icon mb-2" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                                        <i class="fas fa-map-marker-alt fs-6 text-white"></i>
                                    </div>
                                    <h6 class="text-dark mb-1 fs-7 project-name" title="{{ $site->name }}">
                                        {{ $site->name }}
                                    </h6>
                                    
            <!-- أنواع السيارات - الإضافة الجديدة -->
            @php
                $lightCount = $site->vehicles->where('type', 'light')->count();
                $pickupCount = $site->vehicles->where('type', 'pickup')->count();
                $heavyCount = $site->vehicles->where('type', 'heavy')->count();
            @endphp
            
            @if($lightCount > 0 || $pickupCount > 0 || $heavyCount > 0)
            <div class="mb-2">
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    @if($lightCount > 0)
                    <small class="text-primary fs-8">
                        <i class="fas fa-car me-1"></i>{{ $lightCount }} عادية
                    </small>
                    @endif
                    @if($pickupCount > 0)
                    <small class="text-warning fs-8">
                        <i class="fas fa-truck me-1"></i>{{ $pickupCount }} نقل
                    </small>
                    @endif
                    @if($heavyCount > 0)
                    <small class="text-danger fs-8">
                        <i class="fas fa-truck-moving me-1"></i>{{ $heavyCount }} ثقيلة
                    </small>
                    @endif
                </div>
            </div>
            @endif
                                    <div class="d-flex justify-content-center align-items-center mb-1">
                                        <span class="badge bg-success fs-7 px-2 py-1">
                                            <i class="fas fa-car me-1"></i>
                                            {{ $site->active_vehicles_count }} سيارة
                                        </span>
                                    </div>
                                    
                                    @if($site->board_members_with_vehicles > 0)
                                    <div class="mt-1">
                                        <small class="text-info fs-8">
                                            <i class="fas fa-user-tie me-1"></i>
                                            {{ $site->board_members_with_vehicles }} موظف
                                        </small>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- مودال الموقع -->
                        <div class="modal fade" id="siteModal{{ $site->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title">
                                            <i class="fas fa-map-marker-alt me-2"></i>
                                            تفاصيل الموقع: {{ $site->name }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body" id="siteContent{{ $site->id }}">
                                        <!-- إحصائيات سريعة -->
                                        <div class="row mb-4">
                                            <div class="col-md-4">
                                                <div class="card bg-light border-0 text-center p-3">
                                                    <h4 class="text-success mb-0">{{ $site->active_vehicles_count }}</h4>
                                                    <small class="text-muted">السيارات النشطة</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="card bg-light border-0 text-center p-3">
                                                    <h4 class="text-primary mb-0">{{ $site->board_members_with_vehicles }}</h4>
                                                    <small class="text-muted">الموظفين بالسيارات</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="card bg-light border-0 text-center p-3">
                                                    <h4 class="text-info mb-0">{{ $site->vehicles->count() }}</h4>
                                                    <small class="text-muted">إجمالي التخصيصات</small>
                                                </div>
                                            </div>
                                        </div>
<!-- أنواع السيارات -->
<div class="row mb-4">
    <div class="col-12">
        <h6 class="border-bottom pb-2 mb-3">
            <i class="fas fa-car me-2 text-success"></i>
            أنواع السيارات
        </h6>
        <div class="row text-center">
            @php
                $lightCount = $site->vehicles->where('type', 'light')->count();
                $pickupCount = $site->vehicles->where('type', 'pickup')->count();
                $heavyCount = $site->vehicles->where('type', 'heavy')->count();
            @endphp
            
            <div class="col-md-4 mb-2">
                <div class="p-2 border rounded">
                    <h5 class="text-primary mb-1">{{ $lightCount }}</h5>
                    <small class="text-muted">عادية</small>
                </div>
            </div>
            
            <div class="col-md-4 mb-2">
                <div class="p-2 border rounded">
                    <h5 class="text-warning mb-1">{{ $pickupCount }}</h5>
                    <small class="text-muted">نقل</small>
                </div>
            </div>
            
            <div class="col-md-4 mb-2">
                <div class="p-2 border rounded">
                    <h5 class="text-danger mb-1">{{ $heavyCount }}</h5>
                    <small class="text-muted">ثقيلة</small>
                </div>
            </div>
        </div>
    </div>
</div>
                                        <!-- السيارات في الموقع -->
                                        <div class="mb-4">
                                            <h6 class="border-bottom pb-2 mb-3">
                                                <i class="fas fa-car me-2 text-success"></i>
                                                السيارات في الموقع
                                            </h6>
                                            @if($site->vehicles && $site->vehicles->count() > 0)
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-sm">
                                                        <thead class="table-success">
                                                            <tr>
                                                                <th class="text-center">#</th>
                                                                <th class="text-center">اسم السيارة</th>
                                                                <th class="text-center">رقم اللوحة</th>
                                                                <th class="text-center">رقم الشاسيه</th>
                                                                <th class="text-center">النوع</th>
                                                                <th class="text-center">التخصيص لــ</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($site->vehicles as $index => $vehicle)
                                                            <tr>
                                                                <td class="text-center">{{ $index + 1 }}</td>
                                                                <td class="text-center">{{ $vehicle->name }}</td>
                                                                <td class="text-center">
                                                                    <span class="badge bg-dark">{{ $vehicle->plate_number }}</span>
                                                                </td>
                                                                <td class="text-center">
                                                                    <span class="badge bg-dark">{{ $vehicle->chassis_number }}</span>
                                                                </td>
                                                                <td class="text-center" style="white-space: nowrap;">
                                                                    @if($vehicle->type == 'light')
                                                                        <span class="badge bg-primary">سيارة عادية</span>
                                                                    @elseif($vehicle->type == 'pickup')
                                                                        <span class="badge bg-warning text-dark">نقل خفيف</span>
                                                                    @else
                                                                        <span class="badge bg-danger">نقليات ثقيلة</span>
                                                                    @endif

                                                                    @if(!empty($vehicle->model))
                                                                        <div style="color: #007bff; font-size: 13px; margin-top: 4px;">
                                                                            {{ $vehicle->model }}
                                                                        </div>
                                                                    @endif
                                                                </td>
                                                                <td class="text-center">
                                                                    @if($vehicle->current_assignment)
                                                                        @if($vehicle->current_assignment->boardMember)
                                                                            {{ $vehicle->current_assignment->boardMember->name }} 
                                                                            
                                                                        @else
                                                                            <span class="text-muted">غير معروف</span>
                                                                        @endif
                                                                    @else
                                                                        <span class="text-muted">غير معينة</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="alert alert-info text-center">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    لا توجد سيارات في هذا الموقع
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            <i class="fas fa-times me-1"></i>إغلاق
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="printSite({{ $site->id }})">
                                            <i class="fas fa-print me-1"></i>طباعة التقرير
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- رسم بياني بسيط للتوزيع -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card bg-light border-0">
                                <div class="card-body p-3">
                                    <h6 class="text-center mb-2 fs-7">
                                        <i class="fas fa-chart-pie me-2 text-success fs-7"></i>نسبة توزيع السيارات على المواقع
                                    </h6>
                                    <div class="progress" style="height: 20px;">
                                        @php
                                            $totalSiteVehicles = $siteVehicleStats->sum('active_vehicles_count');
                                            $colors = ['bg-success', 'bg-primary', 'bg-info', 'bg-warning', 'bg-danger', 'bg-dark'];
                                        @endphp
                                        @foreach($siteVehicleStats as $index => $site)
                                            @php
                                                $percentage = $totalSiteVehicles > 0 ? ($site->active_vehicles_count / $totalSiteVehicles) * 100 : 0;
                                                $color = $colors[$index % count($colors)];
                                            @endphp
                                            <div class="progress-bar {{ $color }} fs-8" 
                                                 role="progressbar" 
                                                 style="width: {{ $percentage }}%" 
                                                 title="{{ $site->name }}: {{ $site->active_vehicles_count }} سيارة ({{ number_format($percentage, 1) }}%)">
                                                @if($percentage > 15){{ $site->active_vehicles_count }}@endif
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="mt-2 text-center">
                                        <small class="text-muted fs-8">
                                            إجمالي السيارات في المواقع: <strong>{{ $totalSiteVehicles }}</strong>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-map-marker-alt fa-2x text-muted mb-2"></i>
                        <h6 class="text-muted mb-1">لا توجد سيارات معينة على المواقع</h6>
                        <p class="text-muted mb-0 fs-8">جميع السيارات متاحة أو غير معينة لمواقع محددة</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

                            <!-- التبويب الجديد: المخزن -->
<div class="tab-pane fade" id="warehouse" role="tabpanel">


    <div class="p-4">
    <h2 style="
    font-family: 'Cairo', sans-serif;
    font-size: 22px;
    color: #ffffff;
    background: linear-gradient(135deg, #3498db, #2ecc71);
    padding: 12px 8px;
    border-radius: 8px;
    width: fit-content;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
">
   السيارات بالمخزن  🚗
</h2>
        @if($availableVehiclesList->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover DataTable" id="warehouseTable">
                    <thead class="table-success">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">اسم السيارة</th>
                            <th class="text-center">رقم اللوحة</th>
                            <th class="text-center">النوع</th>
                            <th class="text-center">الموديل</th>
                            <th class="text-center">رقم الشاسيه</th>
                            <th class="text-center">الموقع الحالي</th>
                            <th class="text-center">الحالة</th>
                            <th class="text-center">ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($availableVehiclesList as $index => $vehicle)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">
                                <strong>{{ $vehicle->name }}</strong>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-dark">{{ $vehicle->plate_number }}</span>
                            </td>
                            <td class="text-center">
                                @if($vehicle->type == 'light')
                                    <span class="badge bg-primary">سيارة عادية</span>
                                @elseif($vehicle->type == 'pickup')
                                    <span class="badge bg-warning text-dark">نقل خفيف</span>
                                @else
                                    <span class="badge bg-danger">نقليات ثقيلة</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $vehicle->model ?? 'غير محدد' }}</td>
                            <td class="text-center">{{ $vehicle->chassis_number ?? 'ـــــ' }}</td>
                            <td class="text-center">
        {{-- 🔥 الموقع الحالي --}}
        @if($vehicle->current_location)
            @php
                $project = \App\Models\Project::find($vehicle->current_location);
            @endphp
            <span class="badge bg-info">
                <i class="fas fa-building me-1"></i>
                {{ $project ? $project->name : 'مشروع غير موجود' }}
            </span>
        @else
            <span class="badge bg-secondary">الموقع غير محدد</span>
        @endif
    </td>
                            <td class="text-center">
                                <span class="status-badge status-available">متاحة</span>
                            </td>
                            <td class="text-center">
                                {{ $vehicle->notes ? Str::limit($vehicle->notes, 30) : 'لا توجد' }}
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- إحصائيات المخزن -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card bg-light border-0">
                        <div class="card-body">
                            <h6 class="text-center mb-3">
                                <i class="fas fa-chart-bar me-2 text-success"></i>إحصائيات السيارات في المخزن
                            </h6>
                            <div class="row text-center">
                                <div class="col-md-3 mb-2">
                                    <div class="p-3 bg-white rounded border">
                                        <h4 class="text-success mb-0">{{ $availableVehiclesList->count() }}</h4>
                                        <small class="text-muted">إجمالي السيارات</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <div class="p-3 bg-white rounded border">
                                        <h4 class="text-primary mb-0">{{ $availableVehiclesByType['light'] ?? 0 }}</h4>
                                        <small class="text-muted">سيارات عادية</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <div class="p-3 bg-white rounded border">
                                        <h4 class="text-warning mb-0">{{ $availableVehiclesByType['pickup'] ?? 0 }}</h4>
                                        <small class="text-muted">نقل خفيف</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <div class="p-3 bg-white rounded border">
                                        <h4 class="text-danger mb-0">{{ $availableVehiclesByType['heavy'] ?? 0 }}</h4>
                                        <small class="text-muted">نقليات ثقيلة</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <div class="text-muted">
                    <i class="fas fa-warehouse fa-3x mb-3"></i>
                    <h5 class="mb-2">لا توجد سيارات متاحة في المخزن</h5>
                    <p class="mb-3">جميع السيارات معينة حاليًا للموظفين أو المدراء</p>
                    
                    <a href="{{ route('vehicle-assignments.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>إضافة تخصيص جديد
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- باقي الـ modals والأكواد JavaScript تبقى كما هي -->
<!-- ... -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // تحديث معلومات السيارات عند اختيار شخص
    const personSelect = document.getElementById('personSelect');
    const personVehiclesInfo = document.getElementById('personVehiclesInfo');

    personSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const vehiclesCount = selectedOption.getAttribute('data-vehicles-count');
        
        if (vehiclesCount && vehiclesCount > 0) {
            personVehiclesInfo.textContent = `هذا الشخص لديه ${vehiclesCount} سيارة معينة حالياً`;
            personVehiclesInfo.className = 'text-info';
        } else if (this.value) {
            personVehiclesInfo.textContent = 'هذا الشخص ليس لديه سيارات معينة حالياً';
            personVehiclesInfo.className = 'text-muted';
        } else {
            personVehiclesInfo.textContent = '';
        }
    });

    // تشغيل الحدث مرة واحدة عند التحميل لبيانات الافتراضية
    personSelect.dispatchEvent(new Event('change'));
});

</script>
<script>
// دالة طباعة تقرير المشروع (محدثة)
function printProject(projectId) {
    try {
        const projectModal = document.getElementById('projectModal' + projectId);
        if (!projectModal) {
            alert('لم يتم العثور على بيانات المشروع');
            return;
        }

        const projectName = projectModal.querySelector('.modal-title').textContent.replace('تفاصيل المشروع: ', '');
        const projectContent = document.getElementById('projectContent' + projectId);
        
        // الحصول على البيانات من البطاقات الإحصائية
        const statCards = projectContent.querySelectorAll('.card.bg-light');
        const activeVehicles = statCards[0]?.querySelector('h4')?.textContent || '0';
        const peopleWithVehicles = statCards[1]?.querySelector('h4')?.textContent || '0';
        const totalAssignments = statCards[2]?.querySelector('h4')?.textContent || '0';
        
        // الحصول على إحصائيات أنواع السيارات
        const typeStats = projectContent.querySelectorAll('.p-2.border.rounded');
        const lightCount = typeStats[0]?.querySelector('h5')?.textContent || '0';
        const pickupCount = typeStats[1]?.querySelector('h5')?.textContent || '0';
        const heavyCount = typeStats[2]?.querySelector('h5')?.textContent || '0';
        
        // الحصول على بيانات الجدول
        const table = projectContent.querySelector('table');
        let tableHTML = '';
        
        if (table) {
            tableHTML = `
                <table class="vehicles-table" style="width: 100%; border-collapse: collapse; margin: 15px 0; background: white; border-radius: 6px; overflow: hidden;">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #3498db, #2980b9); color: white;">
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">#</th>
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">اسم السيارة</th>
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">رقم اللوحة</th>
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">رقم الشاسيه</th>
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">النوع</th>
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">التخصيص</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach((row, index) => {
                const cells = row.querySelectorAll('td');
                tableHTML += `
                    <tr style="${index % 2 === 0 ? 'background: #f8f9fa;' : 'background: white;'}">
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${index + 1}</td>
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${cells[1]?.textContent || ''}</td>
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${cells[2]?.textContent || ''}</td>
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${cells[3]?.textContent || ''}</td>
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${cells[4]?.textContent || ''}</td>
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${cells[5]?.textContent || ''}</td>
                    </tr>
                `;
            });
            
            tableHTML += `
                    </tbody>
                </table>
            `;
        } else {
            tableHTML = '<p style="text-align: center; padding: 15px; color: #6c757d; font-size: 14px;">لا توجد بيانات متاحة</p>';
        }
        
        const printWindow = window.open('', '_blank', 'width=1200,height=800');
        
        printWindow.document.write(`
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <title>تقرير مشروع - ${projectName}</title>
                <meta charset="utf-8">
                <style>
                    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap');
                    
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }
                    
                    body { 
                        font-family: 'Cairo', Arial, sans-serif; 
                        background: #f8f9fa;
                        color: #2c3e50;
                        line-height: 1.4;
                        padding: 10px;
                    }
                    
                    .report-container {
                        max-width: 1100px;
                        margin: 0 auto;
                        background: white;
                        border-radius: 10px;
                        box-shadow: 0 3px 15px rgba(0,0,0,0.1);
                        overflow: hidden;
                    }
                    
                    /* الهيدر - مخفض */
                    .report-header {
                        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
                        color: white;
                        padding: 20px;
                        text-align: center;
                        position: relative;
                    }
                    
                    .report-title {
                        font-size: 22px;
                        font-weight: 700;
                        margin-bottom: 8px;
                        position: relative;
                    }
                    
                    .report-subtitle {
                        font-size: 14px;
                        opacity: 0.9;
                        font-weight: 300;
                    }
                    
                    .report-meta {
                        display: flex;
                        justify-content: center;
                        gap: 20px;
                        margin-top: 15px;
                        flex-wrap: wrap;
                    }
                    
                    .meta-item {
                        text-align: center;
                    }
                    
                    .meta-label {
                        font-size: 11px;
                        opacity: 0.8;
                        margin-bottom: 3px;
                    }
                    
                    .meta-value {
                        font-size: 14px;
                        font-weight: 600;
                    }
                    
                    /* الإحصائيات - مخفض */
                    .stats-section {
                        padding: 15px 20px;
                        background: #f8f9fa;
                        border-bottom: 1px solid #e9ecef;
                    }
                    
                    .stats-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                        gap: 12px;
                        margin-top: 12px;
                    }
                    
                    .stat-card {
                        background: white;
                        padding: 15px 12px;
                        border-radius: 8px;
                        text-align: center;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                        border-left: 3px solid #007bff;
                    }
                    
                    .stat-card.vehicles { border-left-color: #28a745; }
                    .stat-card.people { border-left-color: #ffc107; }
                    .stat-card.assignments { border-left-color: #17a2b8; }
                    
                    .stat-number {
                        font-size: 20px;
                        font-weight: 700;
                        margin-bottom: 5px;
                        display: block;
                    }
                    
                    .stat-label {
                        font-size: 11px;
                        color: #6c757d;
                        font-weight: 500;
                    }
                    
                    /* أنواع السيارات - مخفض */
                    .types-section {
                        padding: 12px 20px;
                        background: white;
                        border-bottom: 1px solid #e9ecef;
                    }
                    
                    .types-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
                        gap: 10px;
                        margin-top: 10px;
                    }
                    
                    .type-card {
                        background: #f8f9fa;
                        padding: 12px 10px;
                        border-radius: 6px;
                        text-align: center;
                        border: 1px solid transparent;
                    }
                    
                    .type-card.light { border-color: #3498db; background: #e3f2fd; }
                    .type-card.pickup { border-color: #f39c12; background: #fff3cd; }
                    .type-card.heavy { border-color: #e74c3c; background: #f8d7da; }
                    
                    .type-number {
                        font-size: 18px;
                        font-weight: 700;
                        margin-bottom: 3px;
                        display: block;
                    }
                    
                    .type-label {
                        font-size: 11px;
                        color: #6c757d;
                        font-weight: 500;
                    }
                    
                    /* الجدول - مخفض */
                    .table-section {
                        padding: 15px 20px;
                    }
                    
                    .section-title {
                        font-size: 16px;
                        font-weight: 600;
                        color: #2c3e50;
                        margin-bottom: 12px;
                        padding-bottom: 6px;
                        border-bottom: 1px solid #3498db;
                    }
                    
                    .vehicles-table {
                        width: 100%;
                        border-collapse: collapse;
                        background: white;
                        border-radius: 6px;
                        overflow: hidden;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                        margin: 12px 0;
                    }
                    
                    .vehicles-table th {
                        background: linear-gradient(135deg, #3498db, #2980b9);
                        color: white;
                        padding: 10px 8px;
                        font-weight: 600;
                        font-size: 12px;
                        text-align: center;
                        border: none;
                    }
                    
                    .vehicles-table td {
                        padding: 8px 6px;
                        text-align: center;
                        border-bottom: 1px solid #e9ecef;
                        font-size: 11px;
                    }
                    
                    .vehicles-table tr:nth-child(even) {
                        background: #f8f9fa;
                    }
                    
                    /* البادجات */
                    .badge {
                        padding: 4px 8px;
                        border-radius: 12px;
                        font-size: 10px;
                        font-weight: 600;
                        display: inline-block;
                    }
                    
                    .badge-primary { background: #e3f2fd; color: #1565c0; }
                    .badge-warning { background: #fff3cd; color: #856404; }
                    .badge-danger { background: #f8d7da; color: #721c24; }
                    .badge-success { background: #d4edda; color: #155724; }
                    
                    /* الفوتر - مخفض */
                    .report-footer {
                        background: #2c3e50;
                        color: white;
                        padding: 12px 20px;
                        text-align: center;
                        margin-top: 15px;
                    }
                    
                    .footer-content {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 10px;
                    }
                    
                    .print-date {
                        font-size: 11px;
                        opacity: 0.8;
                    }
                    
                    
                    
                    /* الطباعة */
                    @media print {
                        body {
                            background: white !important;
                            padding: 5mm !important;
                            margin: 0 !important;
                        }
                        
                        .report-container {
                            box-shadow: none !important;
                            border-radius: 0 !important;
                            margin: 0 !important;
                            max-width: none !important;
                        }
                        
                        .no-print { display: none !important; }
                        
                        .vehicles-table {
                            box-shadow: none !important;
                            border: 1px solid #ddd !important;
                        }
                        
                        @page {
                            size: A4;
                            margin: 10mm;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="report-container">
                    <!-- الهيدر -->
                    <div class="report-header">
                        <h1 class="report-title">تقرير توزيع السيارات - المشروع</h1>
                        <p class="report-subtitle">نظام إدارة السيارات</p>
                        
                        <div class="report-meta">
                            <div class="meta-item">
                                <div class="meta-label">اسم المشروع</div>
                                <div class="meta-value">${projectName}</div>
                            </div>
                            <div class="meta-item">
                                <div class="meta-label">تاريخ الطباعة</div>
                                <div class="meta-value">${new Date().toLocaleDateString('ar-EG')}</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- الإحصائيات -->
                    <div class="stats-section">
                        <h2 class="section-title">نظرة عامة على الإحصائيات</h2>
                        <div class="stats-grid">
                            <div class="stat-card vehicles">
                                <span class="stat-number">${activeVehicles}</span>
                                <div class="stat-label">السيارات النشطة</div>
                            </div>
                            <div class="stat-card people">
                                <span class="stat-number">${peopleWithVehicles}</span>
                                <div class="stat-label">الموظفين بالسيارات</div>
                            </div>
                            <div class="stat-card assignments">
                                <span class="stat-number">${totalAssignments}</span>
                                <div class="stat-label">إجمالي التخصيصات</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- أنواع السيارات -->
                    <div class="types-section">
                        <h2 class="section-title">توزيع أنواع السيارات</h2>
                        <div class="types-grid">
                            <div class="type-card light">
                                <span class="type-number">${lightCount}</span>
                                <div class="type-label">سيارات عادية</div>
                            </div>
                            <div class="type-card pickup">
                                <span class="type-number">${pickupCount}</span>
                                <div class="type-label">نقل خفيف</div>
                            </div>
                            <div class="type-card heavy">
                                <span class="type-number">${heavyCount}</span>
                                <div class="type-label">نقليات ثقيلة</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- جدول السيارات -->
                    <div class="table-section">
                        <h2 class="section-title">تفاصيل السيارات في المشروع</h2>
                        ${tableHTML}
                    </div>
                    
                    <!-- الفوتر -->
                    <div class="report-footer">
                        <div class="footer-content">
                            <div class="print-date">
                                 (إدارة السيارات)  تم إنشاء هذا التقرير تلقائياً بواسطة نظام إدارة الشئون الإدارية
                            </div>
                            
                        </div>
                    </div>
                </div>
            </body>
            </html>
        `);
        
        printWindow.document.close();
        
        setTimeout(() => {
            printWindow.print();
        }, 500);
        
    } catch (error) {
        console.error('خطأ في الطباعة:', error);
        alert('حدث خطأ أثناء محاولة الطباعة: ' + error.message);
    }
}

// دالة طباعة تقرير الموقع (محدثة بنفس التنسيق)
function printSite(siteId) {
    try {
        const siteModal = document.getElementById('siteModal' + siteId);
        if (!siteModal) {
            alert('لم يتم العثور على بيانات الموقع');
            return;
        }

        const siteName = siteModal.querySelector('.modal-title').textContent.replace('تفاصيل الموقع: ', '');
        const siteContent = document.getElementById('siteContent' + siteId);
        
        // الحصول على البيانات من البطاقات الإحصائية
        const statCards = siteContent.querySelectorAll('.card.bg-light');
        const activeVehicles = statCards[0]?.querySelector('h4')?.textContent || '0';
        const peopleWithVehicles = statCards[1]?.querySelector('h4')?.textContent || '0';
        const totalAssignments = statCards[2]?.querySelector('h4')?.textContent || '0';
        
        // الحصول على إحصائيات أنواع السيارات
        const typeStats = siteContent.querySelectorAll('.p-2.border.rounded');
        const lightCount = typeStats[0]?.querySelector('h5')?.textContent || '0';
        const pickupCount = typeStats[1]?.querySelector('h5')?.textContent || '0';
        const heavyCount = typeStats[2]?.querySelector('h5')?.textContent || '0';
        
        // الحصول على بيانات الجدول
        const table = siteContent.querySelector('table');
        let tableHTML = '';
        
        if (table) {
            tableHTML = `
                <table class="vehicles-table" style="width: 100%; border-collapse: collapse; margin: 15px 0; background: white; border-radius: 6px; overflow: hidden;">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #27ae60, #2ecc71); color: white;">
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">#</th>
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">اسم السيارة</th>
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">رقم اللوحة</th>
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">رقم الشاسيه</th>
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">النوع</th>
                            <th style="padding: 10px; text-align: center; font-weight: bold; border: none; font-size: 13px;">التخصيص</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach((row, index) => {
                const cells = row.querySelectorAll('td');
                tableHTML += `
                    <tr style="${index % 2 === 0 ? 'background: #f8f9fa;' : 'background: white;'}">
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${index + 1}</td>
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${cells[1]?.textContent || ''}</td>
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${cells[2]?.textContent || ''}</td>
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${cells[3]?.textContent || ''}</td>
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${cells[4]?.textContent || ''}</td>
                        <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e9ecef; font-size: 12px;">${cells[5]?.textContent || ''}</td>
                    </tr>
                `;
            });
            
            tableHTML += `
                    </tbody>
                </table>
            `;
        } else {
            tableHTML = '<p style="text-align: center; padding: 15px; color: #6c757d; font-size: 14px;">لا توجد بيانات متاحة</p>';
        }
        
        const printWindow = window.open('', '_blank', 'width=1200,height=800');
        
        printWindow.document.write(`
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <title>تقرير موقع - ${siteName}</title>
                <meta charset="utf-8">
                <style>
                    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap');
                    
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }
                    
                    body { 
                        font-family: 'Cairo', Arial, sans-serif; 
                        background: #f8f9fa;
                        color: #2c3e50;
                        line-height: 1.4;
                        padding: 10px;
                    }
                    
                    .report-container {
                        max-width: 1100px;
                        margin: 0 auto;
                        background: white;
                        border-radius: 10px;
                        box-shadow: 0 3px 15px rgba(0,0,0,0.1);
                        overflow: hidden;
                    }
                    
                    /* الهيدر - مخفض */
                    .report-header {
                        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
                        color: white;
                        padding: 20px;
                        text-align: center;
                        position: relative;
                    }
                    
                    .report-title {
                        font-size: 22px;
                        font-weight: 700;
                        margin-bottom: 8px;
                        position: relative;
                    }
                    
                    .report-subtitle {
                        font-size: 14px;
                        opacity: 0.9;
                        font-weight: 300;
                    }
                    
                    .report-meta {
                        display: flex;
                        justify-content: center;
                        gap: 20px;
                        margin-top: 15px;
                        flex-wrap: wrap;
                    }
                    
                    .meta-item {
                        text-align: center;
                    }
                    
                    .meta-label {
                        font-size: 11px;
                        opacity: 0.8;
                        margin-bottom: 3px;
                    }
                    
                    .meta-value {
                        font-size: 14px;
                        font-weight: 600;
                    }
                    
                    /* الإحصائيات - مخفض */
                    .stats-section {
                        padding: 15px 20px;
                        background: #f8f9fa;
                        border-bottom: 1px solid #e9ecef;
                    }
                    
                    .stats-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                        gap: 12px;
                        margin-top: 12px;
                    }
                    
                    .stat-card {
                        background: white;
                        padding: 15px 12px;
                        border-radius: 8px;
                        text-align: center;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                        border-left: 3px solid #27ae60;
                    }
                    
                    .stat-card.vehicles { border-left-color: #28a745; }
                    .stat-card.people { border-left-color: #ffc107; }
                    .stat-card.assignments { border-left-color: #17a2b8; }
                    
                    .stat-number {
                        font-size: 20px;
                        font-weight: 700;
                        margin-bottom: 5px;
                        display: block;
                    }
                    
                    .stat-label {
                        font-size: 11px;
                        color: #6c757d;
                        font-weight: 500;
                    }
                    
                    /* أنواع السيارات - مخفض */
                    .types-section {
                        padding: 12px 20px;
                        background: white;
                        border-bottom: 1px solid #e9ecef;
                    }
                    
                    .types-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
                        gap: 10px;
                        margin-top: 10px;
                    }
                    
                    .type-card {
                        background: #f8f9fa;
                        padding: 12px 10px;
                        border-radius: 6px;
                        text-align: center;
                        border: 1px solid transparent;
                    }
                    
                    .type-card.light { border-color: #3498db; background: #e3f2fd; }
                    .type-card.pickup { border-color: #f39c12; background: #fff3cd; }
                    .type-card.heavy { border-color: #e74c3c; background: #f8d7da; }
                    
                    .type-number {
                        font-size: 18px;
                        font-weight: 700;
                        margin-bottom: 3px;
                        display: block;
                    }
                    
                    .type-label {
                        font-size: 11px;
                        color: #6c757d;
                        font-weight: 500;
                    }
                    
                    /* الجدول - مخفض */
                    .table-section {
                        padding: 15px 20px;
                    }
                    
                    .section-title {
                        font-size: 16px;
                        font-weight: 600;
                        color: #2c3e50;
                        margin-bottom: 12px;
                        padding-bottom: 6px;
                        border-bottom: 1px solid #27ae60;
                    }
                    
                    .vehicles-table {
                        width: 100%;
                        border-collapse: collapse;
                        background: white;
                        border-radius: 6px;
                        overflow: hidden;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                        margin: 12px 0;
                    }
                    
                    .vehicles-table th {
                        background: linear-gradient(135deg, #27ae60, #2ecc71);
                        color: white;
                        padding: 10px 8px;
                        font-weight: 600;
                        font-size: 12px;
                        text-align: center;
                        border: none;
                    }
                    
                    .vehicles-table td {
                        padding: 8px 6px;
                        text-align: center;
                        border-bottom: 1px solid #e9ecef;
                        font-size: 11px;
                    }
                    
                    .vehicles-table tr:nth-child(even) {
                        background: #f8f9fa;
                    }
                    
                    /* البادجات */
                    .badge {
                        padding: 4px 8px;
                        border-radius: 12px;
                        font-size: 10px;
                        font-weight: 600;
                        display: inline-block;
                    }
                    
                    .badge-primary { background: #e3f2fd; color: #1565c0; }
                    .badge-warning { background: #fff3cd; color: #856404; }
                    .badge-danger { background: #f8d7da; color: #721c24; }
                    .badge-success { background: #d4edda; color: #155724; }
                    
                    /* الفوتر - مخفض */
                    .report-footer {
                        background: #2c3e50;
                        color: white;
                        padding: 12px 20px;
                        text-align: center;
                        margin-top: 15px;
                    }
                    
                    .footer-content {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 10px;
                    }
                    
                    .print-date {
                        font-size: 11px;
                        opacity: 0.8;
                    }
                    
                   
                    
                    /* الطباعة */
                    @media print {
                        body {
                            background: white !important;
                            padding: 5mm !important;
                            margin: 0 !important;
                        }
                        
                        .report-container {
                            box-shadow: none !important;
                            border-radius: 0 !important;
                            margin: 0 !important;
                            max-width: none !important;
                        }
                        
                        .no-print { display: none !important; }
                        
                        .vehicles-table {
                            box-shadow: none !important;
                            border: 1px solid #ddd !important;
                        }
                        
                        @page {
                            size: A4;
                            margin: 10mm;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="report-container">
                    <!-- الهيدر -->
                    <div class="report-header">
                        <h1 class="report-title">تقرير توزيع السيارات - الموقع</h1>
                        <p class="report-subtitle">نظام إدارة السيارات</p>
                        
                        <div class="report-meta">
                            <div class="meta-item">
                                <div class="meta-label">اسم الموقع</div>
                                <div class="meta-value">${siteName}</div>
                            </div>
                            <div class="meta-item">
                                <div class="meta-label">تاريخ الطباعة</div>
                                <div class="meta-value">${new Date().toLocaleDateString('ar-EG')}</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- الإحصائيات -->
                    <div class="stats-section">
                        <h2 class="section-title">نظرة عامة على الإحصائيات</h2>
                        <div class="stats-grid">
                            <div class="stat-card vehicles">
                                <span class="stat-number">${activeVehicles}</span>
                                <div class="stat-label">السيارات النشطة</div>
                            </div>
                            <div class="stat-card people">
                                <span class="stat-number">${peopleWithVehicles}</span>
                                <div class="stat-label">الموظفين بالسيارات</div>
                            </div>
                            <div class="stat-card assignments">
                                <span class="stat-number">${totalAssignments}</span>
                                <div class="stat-label">إجمالي التخصيصات</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- أنواع السيارات -->
                    <div class="types-section">
                        <h2 class="section-title">توزيع أنواع السيارات</h2>
                        <div class="types-grid">
                            <div class="type-card light">
                                <span class="type-number">${lightCount}</span>
                                <div class="type-label">سيارات عادية</div>
                            </div>
                            <div class="type-card pickup">
                                <span class="type-number">${pickupCount}</span>
                                <div class="type-label">نقل خفيف</div>
                            </div>
                            <div class="type-card heavy">
                                <span class="type-number">${heavyCount}</span>
                                <div class="type-label">نقليات ثقيلة</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- جدول السيارات -->
                    <div class="table-section">
                        <h2 class="section-title">تفاصيل السيارات في الموقع</h2>
                        ${tableHTML}
                    </div>
                    
                    <!-- الفوتر -->
                    <div class="report-footer">
                        <div class="footer-content">
                            <div class="print-date">
                              (إدارة السيارات)  تم إنشاء هذا التقرير تلقائياً بواسطة نظام إدارة الشئون الإدارية
                            </div>
                            
                        </div>
                    </div>
                </div>
            </body>
            </html>
        `);
        
        printWindow.document.close();
        
        setTimeout(() => {
            printWindow.print();
        }, 500);
        
    } catch (error) {
        console.error('خطأ في الطباعة:', error);
        alert('حدث خطأ أثناء محاولة الطباعة: ' + error.message);
    }
}


// دالة طباعة المخزن
function printWarehouse() {
    try {
        const warehouseTable = document.getElementById('warehouseTable');
        if (!warehouseTable) {
            alert('لم يتم العثور على بيانات المخزن');
            return;
        }

        const printWindow = window.open('', '_blank', 'width=1200,height=800');
        
        printWindow.document.write(`
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <title>تقرير السيارات بالمخزن</title>
                <meta charset="utf-8">
                <style>
                    /* نفس الستايل السابق مع تعديلات بسيطة */
                    body { 
                        font-family: 'Cairo', Arial, sans-serif; 
                        padding: 20px;
                    }
                    .report-header {
                        text-align: center;
                        margin-bottom: 30px;
                        background: linear-gradient(135deg, #28a745, #20c997);
                        color: white;
                        padding: 25px;
                        border-radius: 10px;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 20px 0;
                    }
                    th, td {
                        padding: 12px;
                        text-align: center;
                        border: 1px solid #ddd;
                    }
                    th {
                        background-color: #28a745;
                        color: white;
                    }
                    tr:nth-child(even) {
                        background-color: #f8f9fa;
                    }
                </style>
            </head>
            <body>
                <div class="report-header">
                    <h1>تقرير السيارات المتاحة بالمخزن</h1>
                    <p>تاريخ الطباعة: ${new Date().toLocaleDateString('ar-EG')}</p>
                </div>
                ${warehouseTable.outerHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        
        setTimeout(() => {
            printWindow.print();
        }, 500);
        
    } catch (error) {
        console.error('خطأ في الطباعة:', error);
        alert('حدث خطأ أثناء محاولة الطباعة: ' + error.message);
    }
}


</script>
@endsection
