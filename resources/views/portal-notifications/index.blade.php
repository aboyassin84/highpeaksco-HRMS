@extends('layouts.app')

@section('title', 'إشعارات بوابة الموظفين')

@section('content')
<style>
    .pn-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #0f766e 100%);
        color: #fff;
        border-radius: 16px;
        padding: 22px 24px;
        margin-bottom: 18px;
    }
    .pn-hero h4 { margin: 0; font-weight: 800; }
    .pn-hero p { margin: 8px 0 0; opacity: .85; font-size: .92rem; }
    .pn-stat {
        border: 0;
        border-radius: 14px;
        padding: 16px;
        color: #fff;
        box-shadow: 0 8px 18px rgba(15, 23, 42, .12);
        height: 100%;
    }
    .pn-stat .num { font-size: 1.7rem; font-weight: 800; line-height: 1; }
    .pn-stat .lbl { opacity: .9; margin-top: 6px; font-size: .85rem; }
    .pn-filter {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .06);
    }
    .pn-table-wrap {
        background: #fff;
        border-radius: 14px;
        padding: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .06);
        overflow: visible;
    }
    .badge-soft {
        display: inline-block;
        min-width: 42px;
        padding: 6px 10px;
        border-radius: 999px;
        font-weight: 800;
    }
    #portalNotificationsTable th,
    #portalNotificationsTable td {
        text-align: center !important;
        vertical-align: middle !important;
    }
</style>

<div class="pn-hero d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h4><i class="fas fa-bell me-2"></i>إشعارات بوابة الموظفين</h4>
        <p>سجل الإشعارات المرسلة للبوابة مع عدد المستهدفين ومن وصلته ومن قرأها.</p>
    </div>
    <a href="{{ route('portal-notifications.create') }}" class="btn btn-light">
        <i class="fas fa-paper-plane me-1"></i> إرسال إشعار جديد
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="pn-stat" style="background: linear-gradient(135deg,#1e3a5f,#334155);">
            <div class="num">{{ $summary['count'] }}</div>
            <div class="lbl">إشعارات في الفترة</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="pn-stat" style="background: linear-gradient(135deg,#4338ca,#6366f1);">
            <div class="num">{{ $summary['recipients'] }}</div>
            <div class="lbl">إجمالي المستهدفين</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="pn-stat" style="background: linear-gradient(135deg,#0369a1,#0ea5e9);">
            <div class="num">{{ $summary['delivered'] }}</div>
            <div class="lbl">وصل الإشعار</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="pn-stat" style="background: linear-gradient(135deg,#0f766e,#14b8a6);">
            <div class="num">{{ $summary['read'] }}</div>
            <div class="lbl">قرأ الإشعار</div>
        </div>
    </div>
</div>

<form method="GET" action="{{ route('portal-notifications.index') }}" class="pn-filter">
    <div class="row g-3 align-items-end">
        <div class="col-md-2">
            <label class="form-label fw-bold">من تاريخ</label>
            <input type="date" name="from" class="form-control" value="{{ $fromDate }}">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-bold">إلى تاريخ</label>
            <input type="date" name="to" class="form-control" value="{{ $toDate }}">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-bold">المشروع</label>
            <select name="project_id" class="form-select select2" data-placeholder="كل المشاريع">
                <option value="">كل المشاريع</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" @selected((int) $projectId === (int) $project->id)>{{ $project->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label fw-bold">القسم</label>
            <select name="department_id" class="form-select select2" data-placeholder="كل الأقسام">
                <option value="">كل الأقسام</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" @selected((int) $departmentId === (int) $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label fw-bold">الموظف</label>
            <select name="employee_id" class="form-select select2" data-placeholder="كل الموظفين">
                <option value="">كل الموظفين</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" @selected((int) $employeeId === (int) $employee->id)>
                        {{ $employee->name }} — {{ $employee->job_number ?: ('EMP-'.$employee->id) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary flex-fill">تطبيق</button>
            <a href="{{ route('portal-notifications.index') }}" class="btn btn-outline-secondary">مسح</a>
        </div>
    </div>
</form>

<div class="pn-table-wrap">
    <table id="portalNotificationsTable" class="table table-bordered table-striped table-hover text-center align-middle DataTable">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>العنوان</th>
                <th>التاريخ</th>
                <th>المستهدفون</th>
                <th>وصل</th>
                <th>قرأ</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->title }}</td>
                    <td data-order="{{ $item->created_at?->format('Y-m-d H:i:s') }}">{{ $item->created_at?->format('Y-m-d H:i') }}</td>
                    <td><span class="badge-soft bg-secondary text-white">{{ $item->recipients_count }}</span></td>
                    <td><span class="badge-soft bg-info text-white">{{ $item->delivered_count }}</span></td>
                    <td><span class="badge-soft bg-success text-white">{{ $item->read_count }}</span></td>
                    <td>
                        <a href="{{ route('portal-notifications.show', $item->id) }}" class="btn btn-sm btn-outline-primary">التفاصيل</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script>
window.addEventListener('load', function () {
    if (!window.jQuery || !$.fn.DataTable) {
        return;
    }
    var table = $('#portalNotificationsTable');
    if ($.fn.DataTable.isDataTable(table)) {
        table.DataTable().order([[2, 'desc'], [0, 'desc']]).draw();
    }
});
</script>
@endsection
