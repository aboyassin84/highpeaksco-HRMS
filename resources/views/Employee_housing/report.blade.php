@extends('layouts.app')

@section('title', 'تقرير سكن الشركة')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📊 تقرير سكن الشركة</h5>
            <a href="{{ route('Employee_housing.index') }}" class="btn btn-light btn-sm">⬅ رجوع</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <!-- الإحصائيات العامة -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h3>{{ $totalHousing }}</h3>
                            <p class="mb-0">مجمعات سكنية</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h3>{{ $totalApartments }}</h3>
                            <p class="mb-0">شقق</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h3>{{ $totalRooms }}</h3>
                            <p class="mb-0">غرف</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h3>{{ $totalEmployees }}</h3>
                            <p class="mb-0">موظفين</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- نسبة الإشغال -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-3">نسبة الإشغال</h6>
                            <div class="progress" style="height: 30px;">
                                <div class="progress-bar {{ $occupancyRate >= 80 ? 'bg-danger' : ($occupancyRate >= 60 ? 'bg-warning' : 'bg-success') }}" 
                                     role="progressbar" 
                                     style="width: {{ $occupancyRate }}%;" 
                                     aria-valuenow="{{ $occupancyRate }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $occupancyRate }}%
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <span>السعة الكلية: {{ $totalCapacity }}</span>
                                <span>المشغول: {{ $totalEmployees }}</span>
                                <span>الشاغر: {{ $totalCapacity - $totalEmployees }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- تفاصيل كل سكن -->
            <div class="row">
                @forelse($housingList as $housing)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">🏢 {{ $housing->name }}</h6>
                                <small class="text-muted">{{ $housing->project->name ?? 'بدون مشروع' }}</small>
                            </div>
                            <div class="card-body">
                                <div class="row text-center mb-3">
                                    <div class="col-4">
                                        <span class="badge bg-primary">{{ $housing->apartments->count() }}</span>
                                        <small class="d-block">شقق</small>
                                    </div>
                                    <div class="col-4">
                                        <span class="badge bg-success">{{ $housing->rooms->where('is_active', true)->count() }}</span>
                                        <small class="d-block">غرف</small>
                                    </div>
                                    <div class="col-4">
                                        <span class="badge bg-warning">{{ $housing->getTotalEmployeesAttribute() }}</span>
                                        <small class="d-block">موظفين</small>
                                    </div>
                                </div>

                                <!-- نسبة الإشغال لكل سكن -->
                                @php
                                    $housingRooms = $housing->rooms->where('is_active', true);
                                    $housingCapacity = $housingRooms->sum('capacity');
                                    $housingOccupancy = $housingRooms->sum('current_occupancy');
                                    $housingRate = $housingCapacity > 0 ? round(($housingOccupancy / $housingCapacity) * 100, 1) : 0;
                                @endphp
                                <div class="progress mb-2" style="height: 20px;">
                                    <div class="progress-bar {{ $housingRate >= 80 ? 'bg-danger' : ($housingRate >= 60 ? 'bg-warning' : 'bg-success') }}" 
                                         role="progressbar" 
                                         style="width: {{ $housingRate }}%;" 
                                         aria-valuenow="{{ $housingRate }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                        {{ $housingRate }}%
                                    </div>
                                </div>
                                <small class="text-muted">
                                    {{ $housingOccupancy }} / {{ $housingCapacity }} موظف
                                </small>

                                @if($housing->details)
                                    <p class="small text-muted mt-2">{{ Str::limit($housing->details, 50) }}</p>
                                @endif
                            </div>
                            <div class="card-footer text-center">
                                <a href="{{ route('Employee_housing.show', $housing->id) }}" class="btn btn-sm btn-outline-primary">
                                    عرض التفاصيل
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">لا يوجد سكن حالياً</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection