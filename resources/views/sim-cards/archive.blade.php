@extends('layouts.app')

@section('title', 'أرشيف شفرات الموبايل')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white text-center">
                    <h4 class="mb-0">📁 أرشيف شفرات الموبايل - التسليمات</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')

                    <!-- زر العودة -->
                    <div class="mb-3 text-start">
                        <a href="{{ route('sim-cards.index') }}" class="btn btn-outline-secondary">
                            🏠 العودة للشفرات المعينة
                        </a>
                    </div>

                    @if($histories->isEmpty())
                        <div class="text-center py-4 text-muted">
                            لا توجد سجلات في الأرشيف.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>رقم الشريحة</th>
                                        <th>الشركة</th>
                                        <th>صاحب الشريحة</th>
                                        <th>النوع</th>
                                        <th>تاريخ الاستلام</th>
                                        <th>تاريخ التسليم</th>
                                        <th>مدة الاستخدام</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($histories as $history)
                                    @php
                                        $duration = $history->return_date ? 
                                            $history->assignment_date->diffInDays($history->return_date, true) : 0;
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $history->simCard->number }}</strong></td>
                                        <td>{{ $history->simCard->company }}</td>
                                        <td>{{ $history->person_name }}</td>
                                        <td>
                                            @if($history->person_type == 'employee')
                                                <span class="badge bg-info">موظف</span>
                                            @elseif($history->person_type == 'board_member')
                                                <span class="badge bg-warning">غير موظف</span>
                                            @endif
                                        </td>
                                        <td>{{ $history->assignment_date->format('Y-m-d') }}</td>
                                        <td>{{ $history->return_date->format('Y-m-d') }}</td>
                                        <td>{{ $duration }} يوم</td>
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