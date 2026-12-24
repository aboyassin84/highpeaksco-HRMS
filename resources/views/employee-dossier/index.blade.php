@extends('layouts.app')

@section('title', 'ملف الموظف الشامل')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
.ed-wrap { margin: -1.25rem; padding: 22px; background: #f4f6fb; min-height: 70vh; }
.ed-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 45%, #312e81 100%);
    color: #fff;
    border-radius: 24px;
    padding: 28px 30px;
    box-shadow: 0 20px 50px rgba(15, 23, 42, .22);
}
.ed-hero h1 { font-size: 1.7rem; font-weight: 800; margin: 0; }
.ed-hero p { margin: 8px 0 0; color: rgba(255,255,255,.72); }
.ed-panel {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 22px;
    margin-top: 18px;
    box-shadow: 0 10px 28px rgba(15, 23, 42, .06);
}
.ed-label { font-weight: 700; color: #334155; margin-bottom: 6px; display: block; }
.ed-table { width: 100%; border-collapse: separate; border-spacing: 0; }
.ed-table th { background: #0f172a; color: #fff; padding: 10px 12px; font-size: .85rem; }
.ed-table td { padding: 11px 12px; border-bottom: 1px solid #eef2f7; }
.ed-table tr:hover td { background: #f8fafc; }
.ed-open {
    background: #0f172a; color: #fff; border-radius: 999px; padding: 6px 14px;
    text-decoration: none; font-size: .82rem; font-weight: 700;
}
.ed-open:hover { color: #fff; background: #312e81; }
.ed-empty { text-align: center; padding: 40px 10px; color: #64748b; }
.ts-wrapper { width: 100%; }
.ts-control { min-height: 42px; border-radius: 10px !important; }
.ts-dropdown { z-index: 40; }
.ed-emp-opt { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
.ed-emp-name { color: #1d4ed8; font-weight: 800; }
.ed-emp-job { color: #0f766e; font-weight: 700; background: #ecfdf5; border-radius: 999px; padding: 2px 9px; font-size: .82rem; }
.ts-control .ed-emp-name { font-size: .92rem; }
.ts-control .ed-emp-job { font-size: .78rem; }
.ed-table-search {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}
.ed-table-search input {
    flex: 1;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 10px 14px;
    font-weight: 600;
}
.ed-table-search input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, .12);
}
.ed-count { color: #64748b; font-size: .85rem; white-space: nowrap; }
</style>

<div class="ed-wrap">
    <div class="ed-hero">
        <h1>ملف الموظف الشامل</h1>
        <p>ابحث عن المشروع أو الموظف بالاسم أو الرقم، ثم افتح الملف الشامل.</p>
    </div>

    <form class="ed-panel" id="dossierFilterForm" method="get" action="{{ route('employee-dossier.index') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="ed-label">المشروع</label>
                <select name="project_id" id="project_id">
                    <option value="">كل مشاريعي</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" @selected((int)$projectId === (int)$project->id)>{{ $project->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="ed-label">الموظف</label>
                <select id="employee_id" placeholder="ابحث بالاسم أو الرقم الوظيفي أو رقم الموظف">
                    <option value="">ابحث واختر موظفاً</option>
                    @foreach($projectEmployees as $pe)
                        <option value="{{ $pe->id }}" data-name="{{ $pe->name }}" data-job_number="{{ $pe->job_number ?: $pe->id }}">{{ $pe->name }} — {{ $pe->job_number ?: $pe->id }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-dark px-4" type="submit">عرض موظفي المشروع</button>
                <a class="btn btn-outline-secondary" href="{{ route('employee-dossier.index') }}">مسح</a>
            </div>
        </div>
    </form>

    <div class="ed-panel">
        @if($employees->isEmpty())
            <div class="ed-empty">
                <i class="fas fa-user-magnifying-glass fa-2x mb-3"></i>
                <div>ابحث عن موظف بالاسم أو الرقم، أو اختر مشروعاً لعرض موظفيه.</div>
            </div>
        @else
            <div class="ed-table-search">
                <input type="text" id="tableSearch" placeholder="ابحث في الجدول بالاسم أو الرقم الوظيفي أو رقم الموظف">
                <span class="ed-count" id="tableCount">{{ $employees->count() }} موظف</span>
            </div>
            <table class="ed-table" id="employeesTable">
                <thead>
                    <tr>
                        <th>الرقم</th>
                        <th>الاسم</th>
                        <th>الرقم الوظيفي</th>
                        <th>المشروع</th>
                        <th>القسم</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $row)
                        <tr
                            data-id="{{ $row->id }}"
                            data-name="{{ $row->name }}"
                            data-job="{{ $row->job_number }}"
                            data-project="{{ $row->project->name ?? '' }}"
                            data-department="{{ $row->department->name ?? '' }}"
                        >
                            <td>{{ $row->id }}</td>
                            <td><span class="ed-emp-name">{{ $row->name }}</span></td>
                            <td><span class="ed-emp-job">{{ $row->job_number }}</span></td>
                            <td>{{ $row->project->name ?? '—' }}</td>
                            <td>{{ $row->department->name ?? '—' }}</td>
                            <td>
                                <a class="ed-open" href="{{ route('employee-dossier.show', $row) }}" target="_blank">فتح الملف</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
(function () {
    var searchUrl = @json(route('employee-dossier.search-employees'));
    var showBase = @json(url('employee-dossier'));
    var projectSelect = document.getElementById('project_id');
    var employeeSelect = document.getElementById('employee_id');

    var projectTs = new TomSelect(projectSelect, {
        plugins: ['dropdown_input', 'clear_button'],
        placeholder: 'ابحث باسم المشروع',
        allowEmptyOption: true,
        maxOptions: 200,
        onChange: function (value) {
            if (employeeTs) {
                employeeTs.clear(true);
                employeeTs.clearOptions();
                employeeTs.load('');
            }
            document.getElementById('dossierFilterForm').submit();
        }
    });

    function empHtml(data, escape) {
        var name = data.name || data.text || '';
        var job = data.job_number || '';
        return '<div class="ed-emp-opt"><span class="ed-emp-name">' + escape(name) + '</span><span class="ed-emp-job">' + escape(job) + '</span></div>';
    }

    var employeeTs = new TomSelect(employeeSelect, {
        plugins: ['dropdown_input', 'clear_button'],
        valueField: 'id',
        labelField: 'name',
        searchField: ['name', 'job_number', 'id'],
        placeholder: 'ابحث بالاسم أو الرقم الوظيفي أو رقم الموظف',
        allowEmptyOption: true,
        loadThrottle: 250,
        preload: 'focus',
        score: function () {
            return function () { return 1; };
        },
        render: {
            option: function (data, escape) { return empHtml(data, escape); },
            item: function (data, escape) { return empHtml(data, escape); }
        },
        load: function (query, callback) {
            this.clearOptions();
            var projectId = projectTs.getValue() || '';
            var url = searchUrl + '?q=' + encodeURIComponent(query || '') + '&project_id=' + encodeURIComponent(projectId);
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (res) { return res.json(); })
                .then(function (items) { callback(items); })
                .catch(function () { callback(); });
        },
        onChange: function (value) {
            if (value) {
                window.open(showBase + '/' + value, '_blank');
            }
        }
    });

    var tableSearch = document.getElementById('tableSearch');
    if (tableSearch) {
        var rows = Array.prototype.slice.call(document.querySelectorAll('#employeesTable tbody tr'));
        var countEl = document.getElementById('tableCount');
        tableSearch.addEventListener('input', function () {
            var q = (this.value || '').trim().toLowerCase();
            var visible = 0;
            var numeric = /^\d+$/.test(q);
            rows.forEach(function (row) {
                var id = (row.getAttribute('data-id') || '');
                var job = (row.getAttribute('data-job') || '').toLowerCase();
                var name = (row.getAttribute('data-name') || '').toLowerCase();
                var project = (row.getAttribute('data-project') || '').toLowerCase();
                var department = (row.getAttribute('data-department') || '').toLowerCase();
                var match = !q || (numeric
                    ? (id === q || job === q)
                    : (name.indexOf(q) !== -1 || job.indexOf(q) !== -1 || project.indexOf(q) !== -1 || department.indexOf(q) !== -1 || id === q)
                );
                row.style.display = match ? '' : 'none';
                if (match) visible += 1;
            });
            if (countEl) countEl.textContent = visible + ' موظف';
        });
        tableSearch.focus();
    }
})();
</script>
@endsection
