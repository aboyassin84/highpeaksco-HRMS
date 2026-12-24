@extends('layouts.app')

@section('title', 'تسجيل صرف الديزل')

@section('content')
<div class="container-fluid py-3">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="fas fa-oil-can me-2"></i> تسجيل الكمية الفعلية المنصرفة</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <h6>بيانات الطلب:</h6>
                <p><strong>رقم الطلب:</strong> {{ $fuelRequest->request_number }}</p>
                <p><strong>السيارة:</strong> {{ $fuelRequest->vehicle->name }} ({{ $fuelRequest->vehicle->plate_number }})</p>
                <p><strong>الموظف:</strong> {{ $fuelRequest->person_name }}</p>
                <p><strong>الكمية المطلوبة:</strong> {{ number_format($fuelRequest->requested_liters, 2) }} لتر</p>
                <p><strong>تاريخ الطلب:</strong> {{ $fuelRequest->request_date->format('Y-m-d') }}</p>
            </div>

            <form method="POST" action="{{ route('fuel.diesel.disburse.store', $fuelRequest->id) }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">الكمية الفعلية المنصرفة (لتر) <span class="text-danger">*</span></label>
                        <input type="number" name="actual_liters" class="form-control" step="0.01" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">صرف بواسطة <span class="text-danger">*</span></label>
                        <input type="text" name="disbursed_by" class="form-control" required placeholder="اسم من قام بالصرف">  
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">ملاحظات الصرف</label>
                        <textarea name="disburse_notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check-circle me-1"></i> تأكيد الصرف
                </button>
                <a href="{{ route('fuel.diesel.report') }}" class="btn btn-secondary">إلغاء</a>
            </form>
        </div>
    </div>
</div>
@endsection