@extends('layouts.app')

@section('title', 'طلب صرف ديزل')

@section('content') 
<div class="container-fluid py-3">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-oil-can me-2"></i> طلب صرف ديزل</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('fuel.diesel.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">المشروع</label>
                        <select name="project_id" class="form-select" id="projectSelect" data-select2 data-placeholder="اختر المشروع...">
                            <option value="">اختر المشروع...</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">الموظف / المدير</label>
                        <select name="employee_id" class="form-select" id="employeeSelect" required data-select2 data-placeholder="ابحث بالاسم أو الرقم الوظيفي">
                            <option value="">اختر الموظف / المدير...</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ (string) $selectedEmployeeId === (string) $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }}
                                    @if(!empty($employee->code)) - {{ $employee->code }} @endif
                                    @if(($employee->type ?? '') === 'board_member') (مدير) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">السيارة</label>
                        <select name="vehicle_id" class="form-select" id="vehicleSelect" required data-select2 data-placeholder="ابحث باسم السيارة أو رقم اللوحة">
                            <option value="">اختر السيارة...</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">
                                    {{ $vehicle->name }} ({{ $vehicle->plate_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">الكمية المطلوبة (لتر)</label>
                        <input type="number" name="requested_liters" class="form-control" step="0.01" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">تاريخ الطلب</label>
                        <input type="date" name="request_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> إنشاء الطلب
                </button>
                <a href="{{ route('fuel.index') }}" class="btn btn-secondary">إلغاء</a>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.jQuery === 'undefined') {
        return;
    }
    var $ = window.jQuery;
    var optionsUrl = @json(route('fuel.diesel.options'));
    var loading = false;

    function destroySelect2($el) {
        if (!$el || !$el.length) {
            return;
        }
        try {
            if ($el.hasClass('select2-hidden-accessible') && $.fn.select2) {
                $el.select2('destroy');
            }
        } catch (e) {}
        $el.removeClass('select2-hidden-accessible');
        $el.next('.select2-container').remove();
    }

    function initSelect2($el) {
        if (!$.fn.select2) {
            return;
        }
        $el.select2({
            width: '100%',
            dir: document.documentElement.getAttribute('dir') || 'rtl',
            placeholder: $el.data('placeholder') || 'اختر...',
            allowClear: true,
            dropdownParent: $(document.body),
            language: {
                noResults: function () { return 'لا توجد نتائج'; }
            }
        });
    }

    function fillSelect($el, items, makeLabel, placeholder, selectedId) {
        destroySelect2($el);
        $el.empty();
        $el.append(new Option(placeholder, '', true, !selectedId));
        (items || []).forEach(function (item) {
            var selected = selectedId && String(item.id) === String(selectedId);
            $el.append(new Option(makeLabel(item), item.id, false, selected));
        });
        initSelect2($el);
    }

    function loadDieselOptions(resetPerson) {
        var projectId = $('#projectSelect').val();
        var $people = $('#employeeSelect');
        var $vehicles = $('#vehicleSelect');
        var personId = resetPerson ? '' : $people.val();

        if (!projectId) {
            fillSelect($people, [], function () { return ''; }, 'اختر الموظف / المدير...', '');
            fillSelect($vehicles, [], function () { return ''; }, 'اختر السيارة...', '');
            return;
        }

        loading = true;
        $.get(optionsUrl, { project_id: projectId, employee_id: personId || '' })
            .done(function (data) {
                var people = data.people || [];
                var vehicles = data.vehicles || [];
                if (resetPerson) {
                    fillSelect(
                        $people,
                        people,
                        function (p) {
                            var text = p.name || '';
                            if (p.code) text += ' - ' + p.code;
                            if (p.type === 'board_member') text += ' (مدير)';
                            return text;
                        },
                        people.length ? 'اختر الموظف / المدير...' : 'لا يوجد موظفون على هذا المشروع',
                        ''
                    );
                }
                fillSelect(
                    $vehicles,
                    vehicles,
                    function (v) { return (v.name || '') + ' (' + (v.plate_number || '') + ')'; },
                    vehicles.length ? 'اختر السيارة...' : 'لا توجد سيارات ديزل على هذا المشروع',
                    ''
                );
            })
            .fail(function () {
                if (resetPerson) {
                    fillSelect($people, [], function () { return ''; }, 'تعذر تحميل الموظفين', '');
                }
                fillSelect($vehicles, [], function () { return ''; }, 'تعذر تحميل السيارات', '');
            })
            .always(function () {
                loading = false;
            });
    }

    $('#projectSelect').on('change', function () {
        if (loading) return;
        loadDieselOptions(true);
    });
    $('#employeeSelect').on('change', function () {
        if (loading) return;
        loadDieselOptions(false);
    });
    if ($('#projectSelect').val()) {
        loadDieselOptions(false);
    }
});
</script>
@endpush