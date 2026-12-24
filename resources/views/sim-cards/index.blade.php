@extends('layouts.app')

@section('title', 'إدارة شفرات الموبايل - الشفرات')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white text-center">
                    <h4 class="mb-0">📱 إدارة شفرات الموبايل (الشفرات للموظفين)</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')

                    <!-- أزرار التنقل -->
                    <div class="mb-3 d-flex gap-2 flex-wrap">
                        <a href="{{ route('sim-cards.unassigned') }}" class="btn btn-outline-primary">
                            📋 الشفرات بدون موظفين
                        </a>
                        <a href="{{ route('sim-cards.archive') }}" class="btn btn-outline-secondary">
                            📁 الأرشيف
                        </a>
                    </div>

                    <!-- الإحصائيات -->
                    <div class="row mb-4">
                        <div class="col-md-3 col-6">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-0">{{ $stats['total'] ?? 0 }}</h5>
                                    <small>إجمالي الشفرات</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-0">{{ $stats['active_employees'] ?? 0 }}</h5>
                                    <small>✅ موظفين نشطين</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-0">{{ $stats['inactive_employees'] ?? 0 }}</h5>
                                    <small>❌ موظفين غير نشطين</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-warning text-dark">
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-0">{{ $stats['board_members'] ?? 0 }}</h5>
                                    <small>👤 غير موظفين</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- فلتر البحث والتصفية -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">🔍 فلترة البيانات</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('sim-cards.index') }}" class="row g-3">
                                  <div class="col-md-3">
                                    <label class="form-label">المشروع</label>
                                    <select name="project_id" class="form-select">
                                        <option value="">كل المشاريع</option>
                                        @foreach($projects ?? [] as $project)
                                            <option value="{{ $project->id }}" 
                                                {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                                {{ $project->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="col-md-3">
                                    <label class="form-label">القسم</label>
                                    <select name="department_id" class="form-select">
                                        <option value="">كل الأقسام</option>
                                        @foreach($departments ?? [] as $department)
                                            <option value="{{ $department->id }}" 
                                                {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                 <div class="col-md-3">
                                    <label class="form-label">حالة الموظف</label>
                                    <select name="employee_status" class="form-select">
                                        <option value="">الكل</option>
                                        <option value="active" {{ request('employee_status') == 'active' ? 'selected' : '' }}>
                                            ✅ نشط
                                        </option>
                                        <option value="inactive" {{ request('employee_status') == 'inactive' ? 'selected' : '' }}>
                                            ❌ غير نشط
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">الشركة</label>
                                    <select name="company" class="form-select">
                                        <option value="">الكل</option>
                                        @foreach($companies ?? [] as $company)
                                            <option value="{{ $company }}" 
                                                {{ request('company') == $company ? 'selected' : '' }}>
                                                {{ $company }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                               
                              

                                <div class="col-md-12 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        🔍 بحث
                                    </button>
                                    <a href="{{ route('sim-cards.index') }}" class="btn btn-secondary">
                                        🔄 إلغاء الفلتر
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if($simCards->isEmpty())
                        <div class="text-center py-4 text-muted">
                            لا توجد شفرات حالياً.
                        </div>
                    @else
                        <!-- جدول الشفرات -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center DataTable">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">رقم الشريحة</th>
                                        <th class="text-center">الشركة</th>
                                        <th class="text-center">صاحب الشريحة</th>
                                        <th class="text-center">النوع</th>
                                        <th class="text-center">حالة الموظف</th>
                                        <th class="text-center">القسم</th>
                                        <th class="text-center">المشروع</th>
                                        <th class="text-center">تاريخ الاستلام</th>
                                        <th class="text-center">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($simCards as $sim)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $sim->number }}</strong></td>
                                        <td>{{ $sim->company }}</td>
                                        <td>{{ $sim->current_person_name }}</td>
                                        <td>
                                            @if($sim->employee)
                                                <span class="badge bg-info">موظف</span>
                                            @elseif($sim->boardMember)
                                                <span class="badge bg-warning">غير موظف</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($sim->employee)
                                                @if($sim->employee->is_active)
                                                    <span class="badge bg-success">✅ نشط</span>
                                                @else
                                                    <span class="badge bg-danger">❌ غير نشط</span>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">---</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $sim->employee ? $sim->employee->department->name ?? '---' : '---' }}
                                        </td>
                                        <td>
                                            {{ $sim->employee ? $sim->employee->project->name ?? '---' : '---' }}
                                        </td>
                                        <td>{{ $sim->assignment_date ? $sim->assignment_date->format('Y-m-d') : '---' }}</td>
                                        <td>
                                            @can('تعيين و تسليم شفرات')
                                            <form action="{{ route('sim-cards.return', $sim->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('هل أنت متأكد من تسليم الشريحة؟')">
                                                    📤 تسليم
                                                </button>
                                            </form>
                                            @endcan
                                            @can('حذف')
                                            <form action="{{ route('sim-cards.destroy', $sim->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    onclick="return confirm('هل أنت متأكد من حذف الشريحة؟')">
                                                    🗑 حذف
                                                </button>
                                            </form>
                                            @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection