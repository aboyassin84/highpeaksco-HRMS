
@extends('layouts.app')

@section('title', 'تقرير راتب الموظف')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">💰 تقرير راتب الموظف: {{ $employee->name }}</h4>
                </div>
                <div class="card-body" id="container">
                    <h5>📅 الشهر: {{ \Carbon\Carbon::parse($month)->format('F Y') }}</h5>
                    <h6>💸 الراتب الأساسي: {{ number_format($employee->salary, 2) }} جنيه</h6>

                    <!-- جدول الحضور -->
                    <h5 class="mt-4">📋 سجل الحضور</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>التاريخ</th>
                                    <th>وقت الحضور</th>
                                    <th>وقت الانصراف</th>
                                    <th>الحالة</th>
                                    <th>دقائق التأخير</th>
                                    <th>ملاحظات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($attendances as $attendance)
                                    <tr>
                                        <td>{{ $attendance->date }}</td>
                                        <td>{{ $attendance->check_in ?? '-' }}</td>
                                        <td>{{ $attendance->check_out ?? '-' }}</td>
                                        <td>
                                            @switch($attendance->status)
                                                @case('present') <span class="badge bg-success">حاضر</span> @break
                                                @case('absent') <span class="badge bg-danger">غائب</span> @break
                                                @case('late') <span class="badge bg-warning">متأخر</span> @break
                                                @case('leave') <span class="badge bg-info">إجازة</span> @break
                                            @endswitch
                                        </td>
                                        <td>{{ $attendance->late_minutes > 0 ? $attendance->late_minutes : '-' }}</td>
                                        <td>{{ $attendance->notes ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- جدول الجزاءات والمكافآت -->
                    <h5 class="mt-4">📊 الجزاءات والمكافآت</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>النوع</th>
                                    <th>الوصف</th>
                                    <th>المبلغ</th>
                                    <th>التاريخ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($appliedRecords as $record)
                                    <tr>
                                        <td>{{ $record->penalty_id ? 'جزاء' : 'مكافأة' }}</td>
                                        <td>{{ $record->description }}</td>
                                        <td>{{ number_format($record->amount, 2) }} جنيه</td>
                                        <td>{{ $record->applied_date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- جدول الإجازات -->
                    <h5 class="mt-4">📅 الإجازات الرسمية التي تم العمل فيها</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>التاريخ</th>
                                    <th>الاسم</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($attendances->whereIn('date', $holidays) as $attendance)
                                    <tr>
                                        <td>{{ $attendance->date }}</td>
                                        <td>{{ $holidays->firstWhere('date', $attendance->date)->name ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- إجمالي الراتب -->
                    <h5 class="mt-4">💵 إجمالي الراتب</h5>
                    <p>الراتب الأساسي: {{ number_format($employee->salary, 2) }} جنيه</p>
                    <p>إجمالي المكافآت: {{ number_format($appliedRecords->where('amount', '>', 0)->sum('amount'), 2) }} جنيه</p>
                    <p>إجمالي الخصومات: {{ number_format(abs($appliedRecords->where('amount', '<', 0)->sum('amount')), 2) }} جنيه</p>
                    <p><strong>صافي الراتب: {{ number_format($employee->salary + $appliedRecords->sum('amount'), 2) }} جنيه</strong></p>

                    <button class="btn btn-primary w-100" onclick="window.print()">🖨 طباعة التقرير</button>
                </div>
            </div>
        </div>
    </div>
@endsection