@extends('layouts.app')

@section('title', 'غيابات متتالية')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white text-center py-3">
            <h4 class="mb-0" id="reportTitle">📊 غيابات متتالية (≥ 3 أيام)</h4>
        </div>
        <div class="card-body p-4" id="container">

            @include('partials.alerts')

            <form method="GET" class="mb-4">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label>اختر الشهر:</label>
                        <input type="month" name="month" class="form-control" value="{{ request('month', now()->format('Y-m')) }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">تصفية</button>
                    </div>
                </div>
            </form>

            {{-- الإحصائيات --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="alert alert-warning text-center">
                        <strong>عدد الموظفين الذين تغيبوا بشكل متواصل لمدة 3 أيام أو أكثر:</strong><br>
                        {{ $countConsecutive3OrMore }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-info text-center">
                        <strong>إجمالي الموظفين الذين تغيّبوا لأكثر من 3 أيام في الشهر</strong><br>
                        {{ $countTotalAbsencesMoreThan3 }}
                    </div>
                </div>
            </div>


            @if($employeesWithConsecutiveAbsences->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped text-center align-middle DataTable" >
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">الاسم</th>
                                <th class="text-center">المشروع</th>
                                <th class="text-center">القسم</th>
                                <th class="text-center">إجمالي الغيابات</th>
                                <th class="text-center"> غياب متتالي</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                // فرز الموظفين حسب إجمالي الغيابات (تنازليًا)
                                $sortedEmployees = $employeesWithConsecutiveAbsences->sortByDesc('total_absences')->values();
                            @endphp
                            @foreach($sortedEmployees as $index => $emp)
                                <tr data-is-active="{{ $emp->is_active ? 'active' : 'inactive' }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        {{ $emp->name }}
                                        @unless($emp->is_active)
                                            <div class="text-danger mt-1" style="font-size: 0.85rem; text-decoration: underline;">
                                                (موظف غير نشط)
                                            </div>
                                        @endunless
                                    </td>
                                    <td>{{ $emp->project?->name ?? '—' }}</td>
                                    <td>{{ $emp->department?->name ?? '—' }}</td>
                                    <td>{{ $emp->total_absences }}</td>
                                    <td>{{ $emp->max_consecutive_absences }} أيام</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else

                <div class="alert alert-info text-center">لا يوجد موظفون لديهم 3 غيابات متتالية في هذا الشهر.</div>
            @endif
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


@endsection