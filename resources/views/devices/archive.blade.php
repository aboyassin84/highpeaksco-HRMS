@extends('layouts.app')

@section('title', 'أرشيف الأجهزة')

@section('content')
<div class="container-fluid py-3">
    <!-- زر العودة -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('devices.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right"></i> العودة للأجهزة الحالية
            </a>
        </div>
    </div>

    <!-- اختيار المشروع -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-filter"></i> تصفية حسب المشروع
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('devices.archive') }}" 
                           class="btn {{ !request('project_id') ? 'btn-primary' : 'btn-outline-primary' }}">
                            جميع المشاريع
                        </a>
                        @foreach($projects as $project)
                        <a href="{{ route('devices.archive', ['project_id' => $project->id]) }}" 
                           class="btn {{ request('project_id') == $project->id ? 'btn-primary' : 'btn-outline-primary' }}">
                            {{ $project->name }}
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- الأرشيف -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-archive"></i> أرشيف تسليمات الأجهزة
                        @if($currentProject)
                        - مشروع {{ $currentProject->name }}
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    @if($assignments->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-archive fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">لا توجد سجلات في الأرشيف</h5>
                        <p class="text-muted">لم يتم تسليم أي أجهزة بعد</p>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>الجهاز</th>
                                    <th>الموظف</th>
                                    <th>تاريخ الاستلام</th>
                                    <th>تاريخ التسليم</th>
                                    <th>مدة الاستخدام</th>
                                    <th>المشروع</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assignments as $assignment)
                                @php
                                    $duration = $assignment->duration;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-start">
                                        <strong>{{ $assignment->device->name }}</strong><br>
                                        <small class="text-muted">
                                            {{ $assignment->device->serial_number }}
                                        </small>
                                    </td>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center">
                                            @if(!$assignment->is_external && $assignment->employee && $assignment->employee->photo)
                                            <img src="{{ asset('public/storage/' . $assignment->employee->photo) }}" 
                                                 class="rounded-circle me-2" 
                                                 style="width: 30px; height: 30px; object-fit: cover;">
                                            @else
                                            <div class="{{ $assignment->is_external ? 'bg-dark' : 'bg-primary' }} text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                 style="width: 30px; height: 30px;">
                                                {{ mb_substr($assignment->holder_name, 0, 1) }}
                                            </div>
                                            @endif
                                            <div>
                                                <strong>{{ $assignment->holder_name }}</strong>
                                                @if($assignment->is_external)
                                                    <span class="badge bg-dark">خارج الشركة</span>
                                                @endif
                                                <br>
                                                <small class="text-muted">
                                                    {{ $assignment->holder_title }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ $assignment->assignment_date->format('Y-m-d') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $assignment->return_date->format('Y-m-d') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $duration > 365 ? 'danger' : ($duration > 180 ? 'warning' : 'success') }}">
                                            {{ $duration }} يوم
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $assignment->device->project->name }}
                                        </span>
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