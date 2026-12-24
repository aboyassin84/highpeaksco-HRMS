@extends('layouts.app')

@section('title', 'تفاصيل إشعار البوابة')

@section('content')
<style>
    .pn-show-table th,
    .pn-show-table td {
        text-align: center !important;
        vertical-align: middle !important;
    }
</style>
<div class="container">
    <div class="col-lg-12 mx-auto">
        <div class="card shadow-sm">
            <div class="alert text-white text-center fw-bold bg-dark mb-0">
                <h4 class="mb-0">{{ $item->title }}</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <p class="mb-3" style="white-space: pre-wrap;">{{ $item->body }}</p>
                <div class="row text-center mb-3">
                    <div class="col-md-4"><div class="alert alert-secondary mb-0">المستهدفون<br><strong>{{ $stats['total'] }}</strong></div></div>
                    <div class="col-md-4"><div class="alert alert-info mb-0">وصل الإشعار<br><strong>{{ $stats['delivered'] }}</strong></div></div>
                    <div class="col-md-4"><div class="alert alert-success mb-0">قرأ الإشعار<br><strong>{{ $stats['read'] }}</strong></div></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle pn-show-table">
                        <thead class="table-dark">
                            <tr>
                                <th>الموظف</th>
                                <th>المشروع</th>
                                <th>القسم</th>
                                <th>أُرسل</th>
                                <th>وصل</th>
                                <th>قرأ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recipients as $row)
                                <tr>
                                    <td>{{ $row->name }}</td>
                                    <td>{{ $row->project_name ?? '—' }}</td>
                                    <td>{{ $row->department_name ?? '—' }}</td>
                                    <td>{{ $row->sent_at ? 'نعم' : '—' }}</td>
                                    <td>{{ $row->delivered_at ? 'نعم' : 'لا' }}</td>
                                    <td>{{ $row->read_at ? 'نعم' : 'لا' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('portal-notifications.index') }}" class="btn btn-outline-secondary">رجوع</a>
            </div>
        </div>
    </div>
</div>
@endsection
