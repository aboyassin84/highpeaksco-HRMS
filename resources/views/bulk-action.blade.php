@extends('layouts.app')
@section('title', 'إجراء جماعي - خصومات ومكافآت')
@section('content')

<style>
    :root {
        --primary-color: #3498db;
        --secondary-color: #2c3e50;
        --success-color: #27ae60;
        --danger-color: #e74c3c;
        --warning-color: #f39c12;
        --light-color: #f8f9fa;
        --dark-color: #343a40;
    }
    
    body {
        background-color: #f5f7f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .page-header {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        color: white;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border: none;
        margin-bottom: 20px;
    }
    
    .card-header {
        border-bottom: 1px solid #e3e6f0;
        padding: 12px 15px;
        font-weight: 600;
        border-radius: 10px 10px 0 0 !important;
    }
    
    .form-control, .form-select {
        border-radius: 6px;
        padding: 8px 12px;
        border: 1px solid #d1d6e6;
        transition: all 0.3s;
    }
    
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        border-color: var(--primary-color);
    }
    
    .btn {
        border-radius: 6px;
        padding: 8px 16px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, #2980b9 100%);
        border: none;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #2980b9 0%, #1c6ea4 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    
    .btn-success {
        background: linear-gradient(135deg, var(--success-color) 0%, #219653 100%);
        border: none;
    }
    
    .btn-success:hover {
        background: linear-gradient(135deg, #219653 0%, #1e8449 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    
    .badge {
        padding: 0.4em 0.8em;
        border-radius: 5px;
        font-weight: 500;
    }
    
    .table th {
        background-color: #f0f4f8;
        color: var(--secondary-color);
        font-weight: 600;
        padding: 10px 12px;
    }
    
    .table td {
        padding: 10px 12px;
        vertical-align: middle;
    }
    
    .form-check-input {
        width: 1.1em;
        height: 1.1em;
        margin-left: 4px;
    }
    
    .form-check-label {
        cursor: pointer;
        margin-left: 4px;
    }
    
    .action-card {
        background-color: #f8fafc;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s;
    }
    
    .action-card.penalty-mode {
        border-left: 4px solid var(--danger-color);
        background-color: #f96868;
    }
    
    .action-card.bonus-mode {
        border-left: 4px solid var(--success-color);
        background-color: #5aa371;
    }
    
    .filter-section {
        background-color: white;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    #searchInput {
        width: 280px !important;
        padding: 8px 12px;
        margin-bottom: 12px;
        border-radius: 6px;
        border: 1px solid #d1d6e6;
    }
    
    .custom-radio-card {
        border: 2px solid #e3e6f0;
        border-radius: 8px;
        padding: 12px;
        transition: all 0.3s;
        cursor: pointer;
        margin-bottom: 8px;
    }
    
    .custom-radio-card:hover {
        border-color: var(--primary-color);
        background-color: #f8fafc;
    }
    
    .custom-radio-card.selected {
        border-color: var(--primary-color);
        background-color: #e3f2fd;
    }
    
    .employee-counter-badge {
        background: linear-gradient(135deg, var(--primary-color) 0%, #2980b9 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .employee-counter-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .employee-counter-badge .count {
        background: rgba(255, 255, 255, 0.2);
        padding: 2px 10px;
        border-radius: 15px;
        font-weight: 700;
        font-size: 1.1rem;
        min-width: 30px;
        text-align: center;
    }

    .employee-counter-badge.has-selection {
        background: linear-gradient(135deg, var(--success-color) 0%, #219653 100%);
    }

    .employee-counter-badge.has-selection .count {
        background: rgba(255, 255, 255, 0.3);
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .is-invalid {
        border-color: #e74c3c !important;
        box-shadow: 0 0 0 0.2rem rgba(231, 76, 60, 0.2) !important;
    }

    @media (max-width: 768px) {
        .card-body {
            padding: 12px;
        }
        
        .page-header {
            padding: 12px;
        }
        
        .btn {
            padding: 6px 12px;
            font-size: 0.9rem;
        }
        
        .custom-radio-card {
            padding: 10px;
        }
    }
    
    .form-control, .form-select {
        padding: 4px 12px !important;   
    }
</style>

<div class="container py-3">

    <div class="card-header bg-dark text-white rounded-top">
        <h4 class="mb-0 text-center fw-bold">
            <i class="fas fa-file-invoice-dollar me-2"></i>الإجراء الجماعي على الموظفين
        </h4>
        <p class="mb-0" style="font-size: 0.9rem;">إضافة خصومات أو مكافآت لعدة موظفين في وقت واحد</p>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-filter me-2"></i>تصفية الموظفين</span>
        </div>
        <div class="card-body" id="container">
            <div class="filter-section">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">المشروع *</label>
                        <select name="project_id" class="form-select" id="projectFilter" required>
                            <option value="">اختر المشروع</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">القسم (اختياري)</label>
                        <select name="department_id" class="form-select" id="departmentFilter">
                            <option value="">جميع الأقسام</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <button type="button" class="btn btn-primary w-100" id="filterBtn">
                            <i class="fas fa-search me-1"></i>عرض الموظفين
                        </button>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success text-center py-2">
                    <i class="fas fa-check-circle me-1"></i>{{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    <!-- مكان عرض الجدول -->
    <div id="employeesContainer">
        <div class="alert alert-info text-center py-3">
            <i class="fas fa-info-circle fa-2x mb-0"></i>
            <h4 style="font-size: 1.2rem;">ابدأ بالبحث عن الموظفين</h4>
            <p class="mb-0">اختر مشروعًا واضغط على "عرض الموظفين" لعرض قائمة الموظفين النشطين.</p>
        </div>
    </div>
</div>

<!-- نموذج الإجراء الجماعي -->
<form action="{{ route('salary.bulk.store') }}" method="POST" id="bulkActionForm" style="display: none;">
    @csrf
    <input type="hidden" name="month" value="{{ now()->format('Y-m') }}">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-cogs me-2"></i>الإجراء الجماعي</span>
            <span class="employee-counter-badge">
                <i class="fas fa-users me-1"></i>
                <span class="count">0</span>
                موظف محدّد
            </span>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="selectAll">
                <label class="form-check-label" for="selectAll">تحديد الكل</label>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-1">
                <div class="col-md-12">
                    <label class="form-label fw-semibold mb-1">نوع الإجراء</label>
                    <div class="d-flex gap-2">
                        <div class="flex-grow-1">
                            <div class="custom-radio-card text-center selected" data-type="penalty">
                                <input type="radio" name="action_type" value="penalty" id="actionPenalty" class="d-none" checked>
                                <label for="actionPenalty" class="d-block">
                                    <i class="fas fa-minus-circle fa-1x text-danger mb-1"></i>
                                    <h6 class="mb-1">خصم</h6>
                                    <p class="text-muted small mb-0">خصم من راتب الموظف</p>
                                </label>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="custom-radio-card text-center" data-type="bonus">
                                <input type="radio" name="action_type" value="bonus" id="actionBonus" class="d-none">
                                <label for="actionBonus" class="d-block">
                                    <i class="fas fa-plus-circle fa-1x text-success mb-1"></i>
                                    <h6 class="mb-1">مكافأة</h6>
                                    <p class="text-muted small mb-0">إضافة إلى راتب الموظف</p>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-1">
                <div class="col-md-12">
                    <label class="form-label fw-semibold mb-1">نوع القيمة</label>
                    <div class="d-flex gap-2">
                        <div class="flex-grow-1">
                            <div class="custom-radio-card text-center selected" data-input="percentage">
                                <input type="radio" name="type" value="percentage" id="typeDay" class="d-none" checked>
                                <label for="typeDay" class="d-block">
                                    <i class="fas fa-calendar-day fa-1x text-primary mb-1"></i>
                                    <h5 class="mb-1">نسبة باليوم</h5>
                                    <p class="text-muted small mb-0">نسبة من الراتب اليومي</p>
                                </label>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="custom-radio-card text-center" data-input="hourly">
                                <input type="radio" name="type" value="hourly_percentage" id="typeHour" class="d-none">
                                <label for="typeHour" class="d-block">
                                    <i class="fas fa-clock fa-1x text-primary mb-1"></i>
                                    <h5 class="mb-1">نسبة بالساعة</h5>
                                    <p class="text-muted small mb-0">نسبة من الراتب بالساعة</p>
                                </label>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="custom-radio-card text-center" data-input="fixed">
                                <input type="radio" name="type" value="fixed" id="typeFixed" class="d-none">
                                <label for="typeFixed" class="d-block">
                                    <i class="fas fa-money-bill-wave fa-1x text-primary mb-1"></i>
                                    <h5 class="mb-1">مبلغ ثابت</h5>
                                    <p class="text-muted small mb-0">مبلغ ثابت بغض النظر عن الراتب</p>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-card penalty-mode" id="actionCard">
                <div class="row justify-content-center g-3">
                    <div class="row g-3 mb-3 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">تاريخ الإجراء</label>
                            <input type="date" name="action_date" class="form-control text-center"
                                   required max="{{ now()->format('Y-m-d') }}"
                                   value="{{ now()->format('Y-m-d') }}"
                                   autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">وصف الإجراء</label>
                            <input type="text" name="notes" class="form-control"
                                   required placeholder="مثال: أكتب وصف الإجراء..."
                                   autocomplete="off">
                        </div>
                    </div>

                    <div class="col-md-3" id="fieldPercentage" hidden>
                        <label class="form-label fw-semibold">النسبة</label>
                        <select name="percentage" class="form-select" id="percentage">
                            <option value="" selected disabled>اختر النسبة</option>
                            <option value="0.25">ربع يوم (25%)</option>
                            <option value="0.5">نصف يوم (50%)</option>
                            <option value="1">يوم كامل (100%)</option>
                            <option value="1.5">يوم ونص (150%)</option>
                            <option value="2">يومين (200%)</option>
                        </select>
                    </div>
            
                    <div class="col-md-3" id="fieldHourly" hidden>
                        <label class="form-label fw-semibold">النسبة بالساعة</label>
                        <select name="hourly_percentage" class="form-select" id="hourly_percentage">
                            <option value="1">1</option>
                            <option value="1.5">1.5</option>
                            <option value="2">2</option>
                            <option value="2.5">2.5</option>
                            <option value="3">3</option>
                        </select>
                    </div>

                    <div class="col-md-3" id="fieldHours" hidden>
                        <label class="form-label fw-semibold">عدد الساعات</label>
                        <input type="number" name="hours" class="form-control" id="hours" step="0.01" min="1" value="1">
                    </div>
            
                    <div class="col-md-3" id="fieldFixed" hidden>
                        <label class="form-label fw-semibold">المبلغ الثابت</label>
                        <input type="number" name="fixed_amount" class="form-control" id="fixed_amount" step="0.01" min="0">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-1">
                <input type="text" id="searchInput" class="form-control" placeholder="بحث...">
                <select id="entriesPerPage" class="form-select" style="width: auto; margin-left: 10px;">
                    <option value="10">10</option>
                    <option value="20" selected>20</option>
                    <option value="30">30</option>
                    <option value="50">50</option>
                </select>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center" id="employeesTable">
                    <thead class="table-light">
                        <tr>
                            <th width="50px"></th>
                            <th width="60px">#</th>
                            <th>الاسم</th>
                            <th>القسم</th>
                            <th>آخر حضور</th>
                        </tr>
                    </thead>
                    <tbody id="employeesTableBody">
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3" id="paginationControls"></div>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-success px-3">
                    <i class="fas fa-check-circle me-1"></i>تطبيق على الموظفين المحددين
                </button>
            </div>
        </div>
    </div>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    let employeesData = [];
    let currentPage = 1;
    let entriesPerPage = 20;
    let searchTerm = '';
    let selectedEmployeeIds = new Set();
    let allEmployeeIds = new Set();

    function updateSelectedCount() {
        const count = selectedEmployeeIds.size;
        $('.employee-counter-badge .count').text(count);

        if (count > 0) {
            $('.employee-counter-badge').addClass('has-selection');
        } else {
            $('.employee-counter-badge').removeClass('has-selection');
        }

        let text = 'موظف محدّد';
        if (count === 0) text = 'موظف محدّد';
        else if (count === 1) text = 'موظف محدّد';
        else if (count === 2) text = 'موظفين محدّدين';
        else if (count > 2 && count < 11) text = 'موظفين محدّدين';
        else text = 'موظف محدّد';

        $('.employee-counter-badge').html(`
            <i class="fas fa-users me-1"></i>
            <span class="count">${count}</span>
            ${text}
        `);
    }

    function updateAmountFields() {
        // إخفاء جميع الحقول أولاً
        $('#fieldPercentage, #fieldHourly, #fieldHours, #fieldFixed').prop('hidden', true);
        
        // إزالة required من الجميع
        $('#percentage, #hourly_percentage, #hours, #fixed_amount').prop('required', false);

        const type = $('input[name="type"]:checked').val();

        if (type === 'percentage') {
            $('#fieldPercentage').prop('hidden', false);
            $('#percentage').prop('required', true);
        }
        else if (type === 'hourly_percentage') {
            $('#fieldHourly, #fieldHours').prop('hidden', false);
            $('#hourly_percentage, #hours').prop('required', true);
        }
        else if (type === 'fixed') {
            $('#fieldFixed').prop('hidden', false);
            $('#fixed_amount').prop('required', true);
        }
    }

    $(document).on('change', 'input[name="action_type"]', function () {
        $('[data-type]').removeClass('selected');
        $(`[data-type="${this.value}"]`).addClass('selected');
        $('#actionCard').removeClass('penalty-mode bonus-mode').addClass(this.value === 'penalty' ? 'penalty-mode' : 'bonus-mode');
        updateAmountFields();
    });

    $(document).on('change', 'input[name="type"]', function () {
        $('[data-input]').removeClass('selected');
        const inputType = this.value === 'hourly_percentage' ? 'hourly' : this.value;
        $(`[data-input="${inputType}"]`).addClass('selected');
        updateAmountFields();
    });

    function renderTable() {
        let filteredData = employeesData.filter(emp => {
            return emp.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
                   (emp.department_name || '-').toLowerCase().includes(searchTerm.toLowerCase()) ||
                   (emp.project_name || '-').toLowerCase().includes(searchTerm.toLowerCase()) ||
                   (emp.last_attendance || '-').toLowerCase().includes(searchTerm.toLowerCase());
        });

        const totalPages = Math.ceil(filteredData.length / entriesPerPage);
        const start = (currentPage - 1) * entriesPerPage;
        const end = start + entriesPerPage;
        const pageData = filteredData.slice(start, end);

        let tbodyHtml = '';
        pageData.forEach((emp, index) => {
            const globalIndex = start + index + 1;
            const isChecked = selectedEmployeeIds.has(emp.id.toString()) ? 'checked' : '';
            tbodyHtml += `
                <tr>
                    <td>
                        <input type="checkbox" name="employee_ids[]" value="${emp.id}" class="employee-checkbox form-check-input" ${isChecked}>
                    </td>
                    <td>${globalIndex}</td>
                    <td>${emp.name}</td>
                    <td>${emp.department_name || '-'}</td>
                    <td>${emp.last_attendance || '-'}</td>
                </tr>
            `;
        });
        $('#employeesTableBody').html(tbodyHtml);

        let paginationHtml = `<nav><ul class="pagination">`;
        if (currentPage > 1) {
            paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${currentPage - 1}">&laquo;</a></li>`;
        }
        for (let i = 1; i <= totalPages; i++) {
            paginationHtml += `<li class="page-item ${i === currentPage ? 'active' : ''}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
        }
        if (currentPage < totalPages) {
            paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${currentPage + 1}">&raquo;</a></li>`;
        }
        paginationHtml += `</ul></nav>`;
        $('#paginationControls').html(paginationHtml);

        updateSelectedCount();
    }

    $('#filterBtn').on('click', function () {
        const projectId = $('#projectFilter').val();
        if (!projectId) {
            Swal.fire('تحذير', 'من فضلك اختر مشروعًا أولًا.', 'warning');
            return;
        }

        $('#employeesContainer').html(`
            <div class="text-center loading">
                <i class="fas fa-spinner fa-spin"></i>
                <p>جاري تحميل الموظفين...</p>
            </div>
        `);

        $.ajax({
            url: '{{ route("salary.bulk.employees") }}',
            method: 'GET',
            data: { 
                project_id: projectId, 
                department_id: $('#departmentFilter').val() 
            },
            success: function (response) {
                if (Array.isArray(response)) {
                    employeesData = response.map(emp => ({
                        id: emp.id,
                        name: emp.name,
                        department_name: emp.department?.name || null,
                        project_name: emp.project?.name || null,
                        last_attendance: emp.last_attendance ? new Date(emp.last_attendance).toISOString().split('T')[0] : null,
                        base_salary: emp.base_salary,
                        shift_hours: emp.shift?.hours || 8
                    }));
                    $('#employeesContainer').empty();
                    selectedEmployeeIds.clear();
                    allEmployeeIds.clear();
                    employeesData.forEach(emp => allEmployeeIds.add(emp.id.toString()));
                    currentPage = 1;
                    searchTerm = '';
                    entriesPerPage = parseInt($('#entriesPerPage').val());
                    renderTable();
                    updateAmountFields();
                    $('#bulkActionForm').show();
                } else {
                    $('#employeesContainer').html(response);
                    $('#bulkActionForm').hide();
                }
            },
            error: function () {
                $('#employeesContainer').html(`
                    <div class="alert alert-danger text-center py-3">
                        <i class="fas fa-exclamation-triangle me-1"></i> فشل في تحميل الموظفين.
                    </div>
                `);
                $('#bulkActionForm').hide();
            }
        });
    });

    $(document).on('click', '#paginationControls .page-link', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) currentPage = page;
        renderTable();
    });

    $('#entriesPerPage').on('change', function () {
        entriesPerPage = parseInt(this.value);
        currentPage = 1;
        renderTable();
    });

    $('#searchInput').on('keyup', function () {
        searchTerm = this.value;
        currentPage = 1;
        renderTable();
    });

    $(document).on('change', '.employee-checkbox', function () {
        const id = $(this).val();
        this.checked ? selectedEmployeeIds.add(id) : selectedEmployeeIds.delete(id);
        $('#selectAll').prop('checked', selectedEmployeeIds.size === allEmployeeIds.size);
        updateSelectedCount();
    });

    $('#selectAll').on('click', function () {
        const isChecked = this.checked;
        $('.employee-checkbox').prop('checked', isChecked);
        if (isChecked) {
            allEmployeeIds.forEach(id => selectedEmployeeIds.add(id));
        } else {
            selectedEmployeeIds.clear();
        }
        updateSelectedCount();
    });

    $('#bulkActionForm').on('submit', function (e) {
        $('#bulkActionForm').find('input[name="employee_ids[]"]').remove();
        selectedEmployeeIds.forEach(id => {
            $('#bulkActionForm').append(`<input type="hidden" name="employee_ids[]" value="${id}">`);
        });

        if (selectedEmployeeIds.size === 0) {
            Swal.fire('تحذير', 'يجب تحديد موظف واحد على الأقل.', 'warning');
            e.preventDefault();
            return false;
        }

        // لا حاجة لفحص required هنا — لأننا نتحكم فيه ديناميكيًا
        // التحقق التلقائي سيعمل فقط على الحقول المرئية والـ required
    });

    // تفعيل التحديث الأولي
    $('input[name="action_type"]:checked').trigger('change');
    $('input[name="type"]:checked').trigger('change');
});
</script>

@endsection