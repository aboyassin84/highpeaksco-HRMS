@extends('layouts.app')
@section('title', 'تقرير ساعات الإضافي والمكافآت')
@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">⏰ تقرير ساعات الإضافي والمكافآت</h4>
                <a href="{{ route('employees.overtime-manager-report') }}" class="btn btn-info btn-sm">
                    <i class="fas fa-chart-bar me-1"></i>تقرير المدير
                </a>
            </div>
        </div>

        <div class="card-body p-4">
            @include('partials.alerts')
            
            <!-- فلتر المشروع والشهر -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('employees.overtime-report') }}" id="filterForm">
                        <div class="input-group mb-3">
                            <label class="input-group-text bg-primary text-white">
                                📋 اختر المشروع
                            </label>
                            <select name="project_id" class="form-select" onchange="document.getElementById('filterForm').submit()">
                                <option value="">-- اختر المشروع --</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" 
                                        {{ $selectedProject && $selectedProject->id == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="input-group">
                            <label class="input-group-text bg-success text-white">
                                📅 الشهر
                            </label>
                            <input type="month" name="month" class="form-control" value="{{ $selectedMonth }}" 
                                   onchange="document.getElementById('filterForm').submit()">
                        </div>
                    </form>
                </div>
            </div>

            @if($selectedProject)
            <!-- معلومات المشروع -->
            <div class="alert alert-primary mb-4 py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">
                            <i class="fas fa-project-diagram me-2"></i>
                            المشروع: <strong>{{ $selectedProject->name }}</strong> | 
                            الشهر: <strong>{{ \Carbon\Carbon::parse($selectedMonth . '-01')->translatedFormat('F Y') }}</strong>
                        </h6>
                    </div>
                    <div class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        ابحث عن الموظفين وأضفهم يدوياً
                    </div>
                </div>
            </div>

            <!-- قسم اختيار الموظف -->
            <div class="card mb-4 border-primary">
                <div class="card-header bg-primary text-white py-2">
                    <h6 class="mb-0"><i class="fas fa-user-plus me-2"></i>اختيار الموظف</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text bg-secondary text-white">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="form-control" id="employeeSearch" 
                                       placeholder="ابحث بالاسم أو الرقم الوظيفي...">
                            </div>
                            <div id="searchResults" class="mt-2" style="display: none;"></div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">
                                <i class="fas fa-lightbulb me-1"></i>
                                اكتب اسم الموظف ثم اختر من القائمة
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- جدول البيانات -->
            <div class="table-responsive">
                <form id="overtimeForm" method="POST" action="{{ route('employees.save-overtime') }}">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $selectedProject->id }}">
                    <input type="hidden" name="overtime_month" value="{{ $selectedMonth }}">
                    
                    <table class="table table-hover table-bordered table-striped align-middle" id="overtimeTable">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%" class="text-center">#</th>
                                <th width="25%">الاسم والرقم الوظيفي</th>
                                <th width="15%" class="text-center">ساعات إضافي عادية</th>
                                <th width="15%" class="text-center">ساعات إضافي مميزة</th>
                                <th width="30%" class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="overtimeTableBody">
                            <!-- ✅ الصفوف تُضاف ديناميكيًا فقط من خلال البحث -->
                            <!-- ❌ تم إزالة عرض كل الموظفين تلقائياً -->
                        </tbody>
                    </table>
                    
                    <!-- زر الحفظ -->
                    <div class="text-center mt-4" id="saveButtonContainer" style="display: none;">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-save me-2"></i>حفظ جميع البيانات
                        </button>
                    </div>

                    <!-- رسالة إذا لم يتم إضافة موظفين -->
                    <div id="noEmployeesMessage" class="alert alert-warning text-center py-4" style="display: none;">
                        <i class="fas fa-users fa-2x mb-3 text-warning"></i>
                        <h6 class="mb-2">لم يتم إضافة أي موظفين بعد</h6>
                        <p class="mb-0 small text-muted">استخدم البحث أعلاه لإضافة الموظفين إلى الجدول</p>
                    </div>
                </form>
            </div>

            @else
            <div class="alert alert-info text-center py-4">
                <div>
                    <i class="fas fa-hand-pointer fa-2x text-primary mb-2"></i>
                    <h6 class="mb-1">📋 اختر مشروعاً لعرض الموظفين</h6>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
// متغير لتخزين الموظفين المختارين
let selectedEmployees = [];

// ✅ عرض/إخفاء رسالة عدم وجود موظفين
function updateEmployeesMessage() {
    const hasEmployees = document.querySelectorAll('#overtimeTableBody tr.employee-main-row').length > 0;
    const noEmployeesMessage = document.getElementById('noEmployeesMessage');
    const saveButtonContainer = document.getElementById('saveButtonContainer');
    
    if (hasEmployees) {
        noEmployeesMessage.style.display = 'none';
        saveButtonContainer.style.display = 'block';
    } else {
        noEmployeesMessage.style.display = 'block';
        saveButtonContainer.style.display = 'none';
    }
}

// البحث عن الموظفين
document.getElementById('employeeSearch').addEventListener('input', function() {
    const searchTerm = this.value.trim();
    const resultsContainer = document.getElementById('searchResults');
    
    if (searchTerm.length < 2) {
        resultsContainer.style.display = 'none';
        return;
    }
    
    const employees = @json($employees);
    const filteredEmployees = employees.filter(emp => 
        emp.name.includes(searchTerm) || 
        emp.id.toString().includes(searchTerm) ||
        (emp.employee_number && emp.employee_number.includes(searchTerm))
    );
    
    if (filteredEmployees.length > 0) {
        let html = '<div class="list-group">';
        filteredEmployees.forEach(emp => {
    if (!selectedEmployees.some(selected => selected.id === emp.id)) {
        const jobTitle = emp.job_title ? emp.job_title : 'لا توجد وظيفة';
        html += `
            <a href="#" class="list-group-item list-group-item-action" 
               onclick="event.preventDefault(); selectEmployee(${emp.id});">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${emp.name}</strong>
                        <br>
                        <small class="text-muted">${jobTitle}</small>
                    </div>
                    <span class="badge bg-secondary">${emp.employee_number || 'EMP-' + emp.id}</span>
                </div>
            </a>
        `;
    }
});
        html += '</div>';
        resultsContainer.innerHTML = html;
        resultsContainer.style.display = 'block';
    } else {
        resultsContainer.innerHTML = '<div class="alert alert-warning text-center py-2">لا توجد نتائج</div>';
        resultsContainer.style.display = 'block';
    }
});

// اختيار موظف
function selectEmployee(employeeId) {
    const employees = @json($employees);
    const employee = employees.find(emp => emp.id === employeeId);
    
    if (employee && !selectedEmployees.some(emp => emp.id === employeeId)) {
        selectedEmployees.push(employee);
        addEmployeeToTable(employee);
        updateEmployeesMessage(); // ✅ تحديث الرسالة
    }
    
    document.getElementById('searchResults').style.display = 'none';
    document.getElementById('employeeSearch').value = '';
}

// إضافة موظف للجدول
function addEmployeeToTable(employee) {
    const tableBody = document.getElementById('overtimeTableBody');
    const rowIndex = selectedEmployees.length;

    const employeeNumber = employee.employee_number ? employee.employee_number : 'EMP-' + employee.id;

    // ✅ جلب البيانات المحفوظة مسبقاً لهذا الموظف
    const existingRecords = @json($existingRecords);
    const employeeRecords = existingRecords[employee.id] || [];
    const overtimeRecord = employeeRecords.find(record => !record.has_bonus);
    const bonusRecords = employeeRecords.filter(record => record.has_bonus);

    // ✅ صف الموظف الرئيسي
    const employeeRow = document.createElement('tr');
    employeeRow.id = `employee-row-${employee.id}`;
    employeeRow.className = 'employee-main-row';
    employeeRow.innerHTML = `
        <td class="text-center">${rowIndex + 1}</td>
        <td>
            <div class="d-flex flex-column">
                <strong class="mb-1">${employee.name}</strong>
                <small class="text-muted">الرقم الوظيفي: ${employeeNumber}</small>
            </div>
            <input type="hidden" name="employees[${rowIndex}][id]" value="${employee.id}">
        </td>
        <td>
            <input type="number" class="form-control overtime-input text-center" 
                   name="employees[${rowIndex}][regular_overtime]" 
                   value="${overtimeRecord ? overtimeRecord.regular_overtime_hours : 0}"
                   min="0"  step="0.25" placeholder="0.0">
        </td>
        <td>
            <input type="number" class="form-control overtime-input text-center" 
                   name="employees[${rowIndex}][special_overtime]" 
                   value="${overtimeRecord ? overtimeRecord.special_overtime_hours : 0}"
                   min="0"  step="0.25" placeholder="0.0">
        </td>
        <td class="text-center">
            <div class="d-flex gap-2 justify-content-center">
                <button type="button" class="btn btn-success btn-sm" 
                        onclick="addBonusRow(${employee.id}, ${rowIndex})">
                    <i class="fas fa-plus me-1"></i>إضافة مكافأة
                </button>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeEmployee(${employee.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </td>
    `;

    tableBody.appendChild(employeeRow);

    // ✅ إضافة المكافآت المحفوظة مسبقاً
    bonusRecords.forEach(bonusRecord => {
        addExistingBonusRow(employee.id, rowIndex, bonusRecord);
    });
}

// ✅ إضافة مكافأة محفوظة مسبقاً
function addExistingBonusRow(employeeId, rowIndex, bonusRecord) {
    const tableBody = document.getElementById('overtimeTableBody');
    const employeeRow = document.getElementById(`employee-row-${employeeId}`);
    
    const bonusRow = document.createElement('tr');
    bonusRow.id = `bonus-row-${bonusRecord.id}`;
    bonusRow.className = 'bonus-sub-row bg-light';
    bonusRow.innerHTML = `
        <td colspan="5" class="p-3">
            <div class="row g-3 align-items-center">
                <div class="col-md-2">
                    <label class="form-label fw-bold text-dark mb-1">مكافأة:</label>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <input type="number" class="form-control bonus-amount" 
                               name="employees[${rowIndex}][bonuses][${bonusRecord.id}][amount]" 
                               value="${bonusRecord.bonus_amount}"
                               min="0" step="0.01" placeholder="0.00" required>
                        <select class="form-select" name="employees[${rowIndex}][bonuses][${bonusRecord.id}][currency]" style="min-width: 120px;">
                            <option value="LYD" ${bonusRecord.bonus_currency == 'LYD' ? 'selected' : ''}>دينار ليبي</option>
                            <option value="USD" ${bonusRecord.bonus_currency == 'USD' ? 'selected' : ''}>دولار أمريكي</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control bonus-reason" 
                           name="employees[${rowIndex}][bonuses][${bonusRecord.id}][reason]" 
                           value="${bonusRecord.bonus_reason}"
                           placeholder="اكتب سبب المكافأة بالتفصيل..." required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-sm w-100" 
                            onclick="removeBonusRow(${bonusRecord.id})">
                        <i class="fas fa-times me-1"></i>حذف
                    </button>
                </div>
            </div>
        </td>
    `;
    
    employeeRow.insertAdjacentElement('afterend', bonusRow);
}

// ✅ إضافة صف مكافأة جديد تحت الموظف
function addBonusRow(employeeId, rowIndex) {
    const tableBody = document.getElementById('overtimeTableBody');
    const employeeRow = document.getElementById(`employee-row-${employeeId}`);
    const bonusId = `new-bonus-${employeeId}-${Date.now()}`;
    
    const bonusRow = document.createElement('tr');
    bonusRow.id = `bonus-row-${bonusId}`;
    bonusRow.className = 'bonus-sub-row bg-light';
    bonusRow.innerHTML = `
        <td colspan="5" class="p-3">
            <div class="row g-3 align-items-center">
                <div class="col-md-2">
                    <label class="form-label fw-bold text-dark mb-1">مكافأة:</label>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <input type="number" class="form-control bonus-amount" 
                               name="employees[${rowIndex}][bonuses][${bonusId}][amount]" 
                               min="0" step="0.01" placeholder="0.00" required>
                        <select class="form-select" name="employees[${rowIndex}][bonuses][${bonusId}][currency]" style="min-width: 120px;">
                            <option value="LYD">دينار ليبي</option>
                            <option value="USD">دولار أمريكي</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control bonus-reason" 
                           name="employees[${rowIndex}][bonuses][${bonusId}][reason]" 
                           placeholder="اكتب سبب المكافأة بالتفصيل..." required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-sm w-100" 
                            onclick="removeBonusRow('${bonusId}')">
                        <i class="fas fa-times me-1"></i>حذف
                    </button>
                </div>
            </div>
        </td>
    `;
    
    employeeRow.insertAdjacentElement('afterend', bonusRow);
}

// ✅ إزالة صف مكافأة
function removeBonusRow(bonusId) {
    const bonusRow = document.getElementById(`bonus-row-${bonusId}`);
    if (bonusRow) {
        bonusRow.remove();
    }
}

// إزالة موظف (مع حذف جميع مكافآته)
// إزالة موظف (مع حذف جميع مكافآته)
function removeEmployee(employeeId) {
    // 1. إزالة من المصفوفة
    selectedEmployees = selectedEmployees.filter(emp => emp.id !== employeeId);
    
    // 2. حذف صف الموظف الرئيسي
    const employeeRow = document.getElementById(`employee-row-${employeeId}`);
    if (!employeeRow) return;
    
    // 3. ✅ حذف جميع المكافآت المرتبطة بهذا الموظف
    const bonusRows = [];
    let currentRow = employeeRow.nextElementSibling;
    
    // جمع جميع صفوف المكافآت التابعة للموظف
    while (currentRow && currentRow.classList.contains('bonus-sub-row')) {
        bonusRows.push(currentRow);
        currentRow = currentRow.nextElementSibling;
    }
    
    // حذف جميع صفوف المكافآت
    bonusRows.forEach(row => row.remove());
    
    // 4. حذف صف الموظف الرئيسي
    employeeRow.remove();
    
    // 5. تحديث الأرقام والرسائل
    updateRowNumbers();
    updateEmployeesMessage();
}
// تحديث أرقام الصفوف
function updateRowNumbers() {
    const rows = document.querySelectorAll('#overtimeTableBody tr.employee-main-row');
    rows.forEach((row, index) => {
        row.cells[0].textContent = index + 1;
    });
}

// ✅ تهيئة الصفحة - عرض الرسالة إذا لم يكن هناك موظفين
document.addEventListener('DOMContentLoaded', function() {
    updateEmployeesMessage();
});
</script>

<style>
/* تحسين الجدول */
.table th {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    font-weight: 600;
    white-space: nowrap;
    padding: 15px 10px;
}

.table td {
    padding: 15px 10px;
    vertical-align: middle;
}

/* تحسين صف الموظف الرئيسي */
.employee-main-row {
    background-color: #ffffff;
    border-bottom: 2px solid #dee2e6;
}

/* تحسين صف المكافأة */
.bonus-sub-row {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
    border-left: 4px solid #28a745;
}

.bonus-sub-row:hover {
    background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%) !important;
}

/* تحسين حقول الإدخال */
.overtime-input {
    min-width: 100px;
    font-size: 1rem;
    padding: 10px;
}

.bonus-amount, .bonus-reason {
    font-size: 1rem;
    padding: 10px 12px;
    border-radius: 6px;
}

.bonus-reason {
    min-width: 300px;
}

/* تحسين الأزرار */
.btn-sm {
    padding: 8px 16px;
    font-size: 0.9rem;
    border-radius: 6px;
    font-weight: 500;
}

/* نتائج البحث */
#searchResults {
    position: absolute;
    z-index: 1000;
    width: 100%;
    max-height: 200px;
    overflow-y: auto;
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    margin-top: 2px;
}

/* تحسين التسميات */
.form-label {
    font-weight: 600;
    margin-bottom: 6px;
    font-size: 0.95rem;
}

/* تحسين الاستجابة للشاشات الصغيرة */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.85rem;
    }
    
    .bonus-sub-row .col-md-3,
    .bonus-sub-row .col-md-5 {
        margin-bottom: 10px;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 5px !important;
    }
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection