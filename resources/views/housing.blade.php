@extends('layouts.app')

@section('title', 'إدارة سكن الشركة')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark position-relative">
                    <a href="{{ route('housing.archive') }}" class="btn btn-outline-light position-absolute start-0 ms-3">
                        📁 الأرشيف
                    </a>
                    <h4 class="mb-0">🏠 إدارة سكن الشركة</h4>
                </div>
                <div class="card-body">

                    @include('partials.alerts')
                    
                    <!-- زر إضافة عقد جديد -->
                    <div class="mb-3">
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#addContractModal">
                            ➕ إضافة عقد سكن جديد
                        </button>
                    </div>

                    <!-- جدول عقود السكن النشطة -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>اسم السكن</th>
                                    <th>بداية العقد</th>
                                    <th>نهاية العقد</th>
                                    <th>الإيجار السنوي</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال إضافة عقد جديد -->
    <div class="modal fade" id="addContractModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة عقد سكن جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('housing.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">اسم السكن:</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">بداية العقد:</label>
                                <input type="date" class="form-control" name="start_date" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">نهاية العقد:</label>
                                <input type="date" class="form-control" name="end_date" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الإيجار السنوي:</label>
                            <input type="number" class="form-control" name="annual_rent" required>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .table th, .table td {
            vertical-align: middle;
        }
        .badge {
            font-size: 0.8rem;
        }
    </style>
@endsection