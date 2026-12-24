@extends('layouts.app')

@section('title', 'أرشيف عقود الحافلات')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark position-relative">
                    <a href="{{ route('buses.index') }}" class="btn btn-outline-light position-absolute start-0 ms-3">
                        🏠 العودة إلى العقود النشطة
                    </a>
                    <h4 class="mb-0">📁 أرشيف عقود إيجار الحافلات</h4>
                </div>
                <div class="card-body">

                    @include('partials.alerts')

                    @if($expiredContracts->isEmpty())
                        <div class="text-center py-4 text-muted">
                            لا توجد عقود منتهية في الأرشيف.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>اسم الحافلة</th>
                                        <th>المشروع</th>
                                        <th>اسم السائق</th>
                                        <th>رقم الموبايل</th>
                                        <th>بداية العقد</th>
                                        <th>نهاية العقد</th>
                                        <th>الإيجار الشهري</th>
                                        <th>القيمة الإجمالية</th>
                                        <th>عدد الأشهر</th>
                                        <th>الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
@foreach ($expiredContracts as $contract)
    @php
        $start = $contract->start_date;
        $end = $contract->end_date;
        $months = $start->diffInMonths($end, true);
        if ($start->copy()->addMonths($months)->lt($end)) {
            $months++;
        }

        $latestEndDate = \App\Models\BusContract::where('name', $contract->name)->max('end_date');
        $isLatestContract = $contract->end_date->eq($latestEndDate);
    @endphp
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
            {{ $contract->name }}
            @if(!$isLatestContract)
                <br><small class="text-muted">⏳ عقد قديم</small>
            @endif
        </td>
        <td>{{ $contract->project->name }}</td>
        <td>{{ $contract->driver_name ?? '---' }}</td>
        <td>{{ $contract->driver_phone ?? '---' }}</td>
        <td>{{ $contract->start_date->format('Y-m-d') }}</td>
        <td>{{ $contract->end_date->format('Y-m-d') }}</td>
        <td>{{ number_format($contract->monthly_rent, 2) }} دينار</td>
        <td>{{ number_format($contract->total_value, 2) }} دينار</td>
        <td>{{ $months }}</td>
        <td>
            <span class="badge bg-danger">
                منتهي
                <br><small>(انتهى منذ {{ \Carbon\Carbon::now()->diffInDays($contract->end_date, true) }} يوم)</small>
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

    <style>
        .table th, .table td {
            vertical-align: middle;
        }
        .badge {
            font-size: 0.8rem;
        }
    </style>
@endsection