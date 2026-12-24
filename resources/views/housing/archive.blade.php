{{-- housing/archive.blade.php --}}
@extends('layouts.app')

@section('title', 'أرشيف عقود السكن')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark position-relative">
                    <a href="{{ route('housing.index') }}" class="btn btn-outline-light position-absolute start-0 ms-3">
                        🏠 الرجوع للعقود النشطة
                    </a>
                    <h4 class="mb-0">📁 أرشيف عقود السكن المنتهية</h4>
                </div>
                <div class="card-body" id="container">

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
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expiredContracts as $contract)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $contract->name }}</td>
                                        <td>{{ $contract->start_date->format('Y-m-d') }}</td>
                                        <td>{{ $contract->end_date->format('Y-m-d') }}</td>
                                        <td>{{ number_format($contract->annual_rent) }} ريال</td>
                                        <td>
                                            <span class="badge bg-danger">منتهي</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection