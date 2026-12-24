@extends('layouts.app')

@section('title', 'تقرير عقود العمل')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">📋 تقرير عقود العمل</h4>
            <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i> رجوع
            </a>
        </div>
        <div class="card-body" id="container">

            <!-- العقود المنتهية -->
            @if($expiredContracts->count() > 0)
            <div class="card border-danger mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">❌ العقود المنتهية ({{ $expiredContracts->count() }})</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">الاسم</th>
                                    <th class="text-center">المشروع</th>
                                    <th class="text-center">القسم</th>
                                    <th class="text-center">تاريخ البداية</th>
                                    <th class="text-center">تاريخ النهاية</th>
                                    <th class="text-center">منتهي منذ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expiredContracts as $employee)
                                <tr>
                                    <td>
                                        <a href="{{ route('employees.show', $employee->id) }}" class="text-decoration-none">
                                            {{ $employee->name }}
                                        </a>
                                    </td>
                                    <td>{{ $employee->project->name ?? '-' }}</td>
                                    <td>{{ $employee->department->name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-danger">
                                            {{ $employee->days_since_expiry }} يوم
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- العقود التي على وشك الانتهاء -->
            @if($expiringSoonContracts->count() > 0)
            <div class="card border-warning mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">⚠️ العقود التي على وشك الانتهاء ({{ $expiringSoonContracts->count() }})</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">الاسم</th>
                                    <th class="text-center">المشروع</th>
                                    <th class="text-center">القسم</th>
                                    <th class="text-center">تاريخ البداية</th>
                                    <th class="text-center">تاريخ النهاية</th>
                                    <th class="text-center">ينتهي خلال</th>
                                </tr> 
                            </thead> 
                            <tbody>
                                @foreach($expiringSoonContracts as $employee)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ route('employees.show', $employee->id) }}" class="text-decoration-none">
                                            {{ $employee->name }}
                                        </a>
                                    </td>
                                    <td>{{ $employee->project->name ?? '-' }}</td>
                                    <td>{{ $employee->department->name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            {{ $employee->days_until_expiry }} يوم
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- العقود السارية -->
            @if($validContracts->count() > 0)
            <div class="card border-success mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">✅ العقود السارية ({{ $validContracts->count() }})</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">الاسم</th>
                                    <th class="text-center">المشروع</th>
                                    <th class="text-center">القسم</th>
                                    <th class="text-center">تاريخ البداية</th>
                                    <th class="text-center">تاريخ النهاية</th>
                                    <th class="text-center">متبقي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($validContracts as $employee)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ route('employees.show', $employee->id) }}" class="text-decoration-none">
                                            {{ $employee->name }}
                                        </a>
                                    </td>
                                    <td>{{ $employee->project->name ?? '-' }}</td>
                                    <td>{{ $employee->department->name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($employee->contract_start_date)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-success">
                                            {{ $employee->days_until_expiry }} يوم
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            @if($expiredContracts->count() == 0 && $expiringSoonContracts->count() == 0 && $validContracts->count() == 0)
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>
                لا توجد عقود عمل مسجلة في النظام
            </div>
            @endif

        </div>
    </div>
</div>
@endsection