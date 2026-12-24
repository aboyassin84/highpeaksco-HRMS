@extends('layouts.app')

@section('title', 'إدارة الوقود')

@section('content')
<div class="container-fluid py-3">
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-gas-pump fa-3x mb-3"></i>
                    <h3>البنزين</h3>
                    <p class="mb-0">إجمالي طلبات الصرف: {{ $petrolRequestsCount }}</p>
                    <p>هذا الشهر: {{ $petrolRequestsThisMonth }}</p>
                    <a href="{{ route('fuel.petrol.create') }}" class="btn btn-light mt-2">
                        <i class="fas fa-plus"></i> صرف بنزين
                    </a>
                    <a href="{{ route('fuel.petrol.report') }}" class="btn btn-outline-light mt-2">
                        <i class="fas fa-chart-bar"></i> تقرير البنزين
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body text-center">
                    <i class="fas fa-oil-can fa-3x mb-3"></i>
                    <h3>الديزل</h3>
                    <p class="mb-0">إجمالي طلبات الصرف: {{ $dieselRequestsCount }}</p>
                    <p>هذا الشهر: {{ $dieselRequestsThisMonth }}</p>
                    <a href="{{ route('fuel.diesel.create') }}" class="btn btn-light mt-2">
                        <i class="fas fa-plus"></i> طلب صرف ديزل
                    </a>
                    <a href="{{ route('fuel.diesel.report') }}" class="btn btn-outline-light mt-2">
                        <i class="fas fa-chart-bar"></i> تقرير الديزل
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection