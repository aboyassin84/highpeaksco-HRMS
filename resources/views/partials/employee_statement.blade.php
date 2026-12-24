<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">كشف حساب الموظف: {{ $employee->name }}</h5>
    </div>
    <div class="card-body">
        <h6>الفترة: {{ $startDate->format('Y-m') }} إلى {{ $endDate->format('Y-m') }}</h6>
        <h6>القسم: {{ $employee->department->name ?? 'غير محدد' }}</h6>
        <h6>المشروع: {{ $employee->project->name ?? 'غير محدد' }}</h6>

        <table class="table table-bordered table-sm mt-3">
            <thead>
                <tr>
                    <th>الشهر</th>
                    <th>أيام الحضور</th>
                    <th>المرتب الأساسي</th>
                    <th>المرتب النهائي</th>
                    <th>العملة</th>
                    <th>المرتب النهائي (LYD)</th>
                    <th>سعر الصرف</th>
                    <th>حالة الصرف</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payrollData as $month => $data)
                <tr>
                    <td>{{ $month }}</td>
                    <td>{{ $data['actual_working_days'] }}</td>
                    <td>{{ number_format($data['base_salary'], 2) }}</td>
                    <td>{{ number_format($data['net_salary'], 2) }}</td>
                    <td>{{ $data['currency'] }}</td>
                    <td>{{ number_format($data['converted_to_lyd'], 2) }} LYD</td>
                    <td>{{ $data['exchange_rate'] ? number_format($data['exchange_rate'], 2) : 'N/A' }}</td>
                    <td>
                        @if($payments->where('month', Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d H:i:s'))->count() > 0)
                            تم الصرف
                        @elseif($exclusions->where('month', Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d H:i:s'))->count() > 0)
                            مستبعد
                        @else
                            لم يتم الصرف
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2"><strong>الإجمالي</strong></td>
                    <td><strong>{{ number_format($totalBaseSalary, 2) }}</strong></td>
                    <td><strong>{{ number_format($totalNetSalary, 2) }}</strong></td>
                    <td>-</td>
                    <td><strong>{{ number_format($totalConvertedToLyd, 2) }} LYD</strong></td>
                    <td>-</td>
                    <td>-</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
