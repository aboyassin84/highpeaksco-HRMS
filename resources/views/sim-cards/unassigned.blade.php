@extends('layouts.app')

@section('title', 'شفرات بدون موظفين')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white text-center">
                    <h4 class="mb-0">📋 شفرات بدون موظفين</h4>
                </div>
                <div class="card-body" id="container">

                    @include('partials.alerts')

                    <!-- أزرار التنقل -->
                    <div class="mb-3 d-flex gap-2">
                        <a href="{{ route('sim-cards.index') }}" class="btn btn-outline-primary">
                            📱 شفرات الموظفين
                        </a>
                        <a href="{{ route('sim-cards.archive') }}" class="btn btn-outline-secondary">
                            📁 الأرشيف
                        </a>
                    </div>
                    @can('إضافة')
                    <!-- نموذج إضافة شريحة جديدة -->
                    <div class="mb-4">
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#addSimModal">
                            ➕ إضافة شريحة جديدة
                        </button>
                    </div>
                    @endcan
                    @if($simCards->isEmpty())
                        <div class="text-center py-4 text-muted">
                            لا توجد شفرات بدون موظفين.
                        </div>
                    @else
                        <!-- خانة البحث -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <input type="text" id="searchInput" class="form-control" placeholder="🔍 ابحث برقم الشريحة...">
                            </div>
                        </div>

                        <!-- جدول الشفرات  -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center DataTable" id="simCardsTable">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">رقم الشريحة</th>
                                        <th class="text-center">الشركة</th>
                                        <th class="text-center">الحالة</th>
                                        <th class="text-center">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($simCards as $sim)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $sim->number }}</strong></td>
                                        <td>{{ $sim->company }}</td>
                                        <td>
                                            <span class="badge bg-secondary">غير معين</span>
                                        </td>
                                        <td>
                                            @can('تعيين و تسليم شفرات')
                                            <button class="btn btn-success btn-sm" data-bs-toggle="modal" 
                                                data-bs-target="#assignModal{{ $sim->id }}">
                                                👤 تعيين
                                            </button>
                                            @endcan
                                            @can('حذف')
                                            <form action="{{ route('sim-cards.destroy', $sim->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    onclick="return confirm('هل أنت متأكد من حذف الشريحة؟')">
                                                    🗑 حذف
                                                </button>
                                            </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- مودال التعيين -->
                                    <div class="modal fade" id="assignModal{{ $sim->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">👤 تعيين الشريحة {{ $sim->number }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('sim-cards.assign', $sim->id) }}" method="POST">
                                                        @csrf
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">نوع الشخص:</label>
                                                                <select class="form-control person-type-select" name="person_type" required>
                                                                    <option value="">اختر النوع</option>
                                                                    <option value="employee">موظف</option>
                                                                    <option value="board_member">غير موظف</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">اختر الشخص:</label>
                                                                <select class="form-control person-select2" name="person_id" required>
                                                                    <option value="">اختر الشخص أولاً</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">تاريخ الأستلام:</label>
                                                            <input type="date" class="form-control" name="assignment_date" 
                                                                   value="{{ now()->format('Y-m-d') }}" required>
                                                        </div>
                                                        <div class="d-flex gap-2">
                                                            <button type="submit" class="btn btn-primary w-50">✅ تعيين</button>
                                                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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

<!-- مودال إضافة شريحة جديدة -->
<div class="modal fade" id="addSimModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">➕ إضافة شريحة جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('sim-cards.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">رقم الشريحة:</label>
                                <input 
                                    type="text" 
                                    class="form-control" name="number" required 
                                    placeholder="أدخل رقم الشريحة" pattern="^09\d{8}$" 
                                    title="يجب أن يبدأ الرقم بـ 09 ويتكون من 10 أرقام فقط" maxlength="10">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الشركة:</label>
                            <select class="form-control" name="company" required>
                                <option value="">اختر الشركة</option>
                                <option value="ليبيانا">ليبيانا</option>
                                <option value="المدار">المدار</option>
                                <option value="ليبيا للاتصالات">ليبيا للاتصالات</option>
                                <option value="شركة أخرى">شركة أخرى</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ملاحظات:</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="أدخل أي ملاحظات إضافية..."></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                        <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // البحث في الجدول
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('simCardsTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    searchInput.addEventListener('keyup', function() {
        const searchText = this.value.toLowerCase();
        
        for (let i = 0; i < rows.length; i++) {
            const cell = rows[i].getElementsByTagName('td')[1]; // العمود الثاني (رقم الشريحة)
            if (cell) {
                const text = cell.textContent || cell.innerText;
                if (text.toLowerCase().indexOf(searchText) > -1) {
                    rows[i].style.display = '';
                } else {
                    rows[i].style.display = 'none';
                }
            }
        }
    });

    // باقي كود Select2 (نفس الكود السابق)
    const employees = @json($employees->map(function($employee) {
        return [
            'id' => $employee->id,
            'text' => $employee->name . ' - ' . ($employee->job_title ?: 'لا يوجد وظيفة'),
            'type' => 'employee'
        ];
    }));
    
    const boardMembers = @json($boardMembers->map(function($member) {
        return [
            'id' => $member->id,
            'text' => $member->name . ' - ' . $member->position,
            'type' => 'board_member'
        ];
    }));

    function updatePersonSelect2(selectElement, personType) {
        const personSelect = $(selectElement).closest('.modal').find('.person-select2');
        
        personSelect.select2('destroy');
        personSelect.empty();
        
        if (personType === 'employee') {
            personSelect.append('<option value="">اختر الموظف</option>');
            employees.forEach(employee => {
                personSelect.append(new Option(employee.text, employee.id, false, false));
            });
        } else if (personType === 'board_member') {
            personSelect.append('<option value="">اختر غير موظف</option>');
            boardMembers.forEach(member => {
                personSelect.append(new Option(member.text, member.id, false, false));
            });
        } else {
            personSelect.append('<option value="">اختر النوع أولاً</option>');
        }
        
        personSelect.select2({
            placeholder: personType === 'employee' ? 'ابحث عن موظف...' : 'ابحث عن غير موظف...',
            allowClear: true,
            width: '100%',
            dropdownParent: $(selectElement).closest('.modal')
        });
    }

    document.querySelectorAll('.person-type-select').forEach(select => {
        select.addEventListener('change', function() {
            updatePersonSelect2(this, this.value);
        });
    });

    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('shown.bs.modal', function() {
            $(this).find('.person-select2').select2({
                placeholder: "اختر النوع أولاً",
                allowClear: true,
                width: '100%',
                dropdownParent: $(this)
            });
        });
        
        modal.addEventListener('hidden.bs.modal', function() {
            $(this).find('.person-select2').select2('destroy');
        });
    });
});
</script>
@endsection