<!-- resources/views/OwnerDashboard/salaries.blade.php -->
@php
use Carbon\Carbon;
@endphp

<div class="salary-section">
    
    <!-- ===== اختيار الشهر ===== -->
    @if($payrollMonths->isNotEmpty())
    <div class="month-filter-card">
        <form method="GET" action="{{ route('owner.dashboard') }}" id="salaryFilterForm" class="month-filter-form">
            <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
            <div class="month-selector-wrapper">
                <div class="month-selector-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="month-selector-content">
                    <div class="month-selector-label">اختر الشهر</div>
                    <div class="month-select-wrapper">
                        <select name="month" class="month-select" onchange="document.getElementById('salaryFilterForm').submit();">
                            <option value="">-- اختر --</option>
                            @foreach($payrollMonths as $month)
                                <option value="{{ $month->value }}" 
                                    {{ (request('month') == $month->value || ($selectedPayroll && $selectedPayroll->month == $month->value)) ? 'selected' : '' }}>
                                    {{ $month->label }}
                                </option>
                            @endforeach
                        </select>
                        <div class="month-select-arrow">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>
                </div>
            </div>
            @if($selectedPayroll)
            <div class="month-status-badges">
                <span class="status-badge approved">
                    <i class="fas fa-check-circle"></i> معتمد
                </span>
                <span class="status-badge date">
                    <i class="far fa-clock"></i> {{ Carbon::parse($selectedPayroll->approved_at)->format('d/m/Y') }}
                </span>
            </div>
            @endif
        </form>
    </div>
    @else
    <div class="alert-no-payroll">
        <i class="fas fa-info-circle"></i> لا توجد رواتب معتمدة لهذا المشروع
    </div>
    @endif

    <!-- ===== عرض بيانات الاعتماد (تقرير الرواتب) ===== -->
    @if($selectedPayroll)
    
    <!-- ===== البطاقة الرئيسية الموحدة ===== -->
    <div class="payroll-main-card">
        <!-- الرأس -->
        <div class="payroll-header">
            <div class="payroll-title">
                <i class="fas fa-receipt"></i>
                <span>تقرير الرواتب</span>
                <span class="payroll-month-badge">
                    {{ Carbon::parse($selectedPayroll->month . '-01')->translatedFormat('F Y') }}
                </span>
            </div>
        </div>
        
        <!-- ===== صافي المرتب بالعملتين ===== -->
        <div class="payroll-net-section">
            <div class="net-card lyd">
                <div class="net-amount" dir="ltr">
                    {{ number_format($selectedPayroll->net_salary, 0, '.', ',') }}
                </div>
                <div class="net-currency">د.ل</div>
                <div class="net-label">صافي المرتب</div>
                @php
                    $lydCount = 0;
                    if ($selectedPayroll->currency_breakdown && is_array($selectedPayroll->currency_breakdown)) {
                        $breakdown = $selectedPayroll->currency_breakdown;
                        $lydCount = $breakdown['LYD_count'] ?? 0;
                    }
                @endphp
                <div class="net-count">{{ $lydCount }} موظف</div>
            </div>
            
            @php
                $usdNet = null;
                $usdCount = 0;
                if ($selectedPayroll->currency_breakdown && is_array($selectedPayroll->currency_breakdown)) {
                    $breakdown = $selectedPayroll->currency_breakdown;
                    $usdNet = $breakdown['USD'] ?? null;
                    $usdCount = $breakdown['USD_count'] ?? 0;
                }
                if ($usdNet === null && $selectedPayroll->currency_breakdown_lyd && $selectedPayroll->exchange_rate) {
                    $usdNet = round($selectedPayroll->currency_breakdown_lyd / $selectedPayroll->exchange_rate, 2);
                }
            @endphp
            
            @if($usdNet !== null && $usdNet > 0)
            <div class="net-divider"></div>
            <div class="net-card usd">
                <div class="net-amount" dir="ltr">$ {{ number_format($usdNet, 2, '.', ',') }}</div>
                <div class="net-currency">USD</div>
                <div class="net-label">صافي المرتب بالدولار</div>
                <div class="net-count">{{ $usdCount }} موظف</div>
            </div>
            @endif
        </div>
        
        <!-- ===== إحصائيات الموظفين ===== -->
        <div class="payroll-stats">
            <div class="stat-item">
                <span class="stat-number">{{ $selectedPayroll->employee_count }}</span>
                <span class="stat-label">إجمالي الموظفين</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number active">{{ $selectedPayroll->active_employee_count }}</span>
                <span class="stat-label">نشط</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number inactive">{{ $selectedPayroll->inactive_employee_count }}</span>
                <span class="stat-label">غير نشط</span>
            </div>
        </div>
        
        <!-- ===== تفاصيل الرواتب داخل الكارت ===== -->
        <div class="payroll-details-inline">
            <!-- الأساسي -->
            <div class="detail-item">
                <div class="detail-icon" style="background: #eff6ff; color: #2563eb;">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="detail-info">
                    <span class="detail-label">الأساسي</span>
                    <span class="detail-value" dir="ltr">
                        @php
                            $baseLyd = $selectedPayroll->totals_lyd->base_salary ?? 0;
                            $baseUsd = $selectedPayroll->totals_usd->base_salary ?? 0;
                        @endphp
                        {{ number_format($baseLyd, 0, '.', ',') }} د.ل
                        @if($baseUsd > 0)
                            <br><span style="font-size: 0.75rem; color: #94a3b8;">$ {{ number_format($baseUsd, 2, '.', ',') }}</span>
                        @endif
                    </span>
                </div>
            </div>
            
            <!-- المكافآت -->
            <div class="detail-item">
                <div class="detail-icon" style="background: #fef3c7; color: #d97706;">
                    <i class="fas fa-star"></i>
                </div>
                <div class="detail-info">
                    <span class="detail-label">المكافآت</span>
                    <span class="detail-value positive" dir="ltr">
                        @php
                            $bonusLyd = $selectedPayroll->totals_lyd->bonuses ?? 0;
                            $bonusUsd = $selectedPayroll->totals_usd->bonuses ?? 0;
                        @endphp
                        @if($bonusLyd > 0)
                            + {{ number_format($bonusLyd, 0, '.', ',') }} د.ل
                        @else
                            0 د.ل
                        @endif
                        @if($bonusUsd > 0)
                            <br><span style="font-size: 0.75rem; color: #4ade80;">+ $ {{ number_format($bonusUsd, 2, '.', ',') }}</span>
                        @endif
                    </span>
                </div>
            </div>
            
            <!-- الخصومات -->
            <div class="detail-item">
                <div class="detail-icon" style="background: #fef2f2; color: #dc2626;">
                    <i class="fas fa-minus-circle"></i>
                </div>
                <div class="detail-info">
                    <span class="detail-label">الخصومات</span>
                    <span class="detail-value negative" dir="ltr">
                        @php
                            $penaltyLyd = $selectedPayroll->totals_lyd->penalties ?? 0;
                            $penaltyUsd = $selectedPayroll->totals_usd->penalties ?? 0;
                        @endphp
                        @if($penaltyLyd > 0)
                            - {{ number_format($penaltyLyd, 0, '.', ',') }} د.ل
                        @else
                            0 د.ل
                        @endif
                        @if($penaltyUsd > 0)
                            <br><span style="font-size: 0.75rem; color: #f87171;">- $ {{ number_format($penaltyUsd, 2, '.', ',') }}</span>
                        @endif
                    </span>
                </div>
            </div>
            
            <!-- بدل الإعاشة -->
            <div class="detail-item">
                <div class="detail-icon" style="background: #f5f3ff; color: #7c3aed;">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="detail-info">
                    <span class="detail-label">بدل الإعاشة</span>
                    <span class="detail-value meal" dir="ltr">
                        @php
                            $mealLyd = $selectedPayroll->totals_lyd->meal_allowance ?? 0;
                            $mealUsd = $selectedPayroll->totals_usd->meal_allowance ?? 0;
                        @endphp
                        @if($mealLyd > 0)
                            {{ number_format($mealLyd, 0, '.', ',') }} د.ل
                        @else
                            0 د.ل
                        @endif
                        @if($mealUsd > 0)
                            <br><span style="font-size: 0.75rem; color: #a78bfa;">$ {{ number_format($mealUsd, 2, '.', ',') }}</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== الملاحظات ===== -->
    @if($selectedPayroll->notes)
    <div class="payroll-notes">
        <i class="fas fa-sticky-note"></i>
        <div>
            <div class="notes-label">ملاحظات</div>
            <p>{{ $selectedPayroll->notes }}</p>
        </div>
    </div>
    @endif

    @endif

    <!-- ===== قسم البحث عن الموظف ===== -->
    <div class="employee-search-card">
        <div class="search-header">
            <div class="search-title">
                <i class="fas fa-user-search"></i>
                <span>بحث عن موظف</span>
                <span class="search-badge">جديد</span>
            </div>
            <div class="search-toggle-wrapper">
                <button class="search-toggle-btn" id="toggleSearchBtn">
                    <i class="fas fa-chevron-down"></i>
                    <span>إظهار البحث</span>
                </button>
            </div>
        </div>
        
        <div id="employeeSearchContainer" class="search-container" style="display:none;">
            <div class="search-input-wrapper">
                <div class="search-input-group">
                    <i class="fas fa-search search-input-icon"></i>
                    <input type="text" id="employeeSearchInput" class="search-input" placeholder="ابحث باسم الموظف أو رقمه..." autocomplete="off">
                    <button class="search-clear-btn" id="clearSearchBtn" style="display:none;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="search-loader" id="searchLoader" style="display:none;">
                    <div class="loader-spinner"></div>
                    <span>جاري البحث...</span>
                </div>
            </div>
            
            <!-- ===== نتائج البحث ===== -->
            <div id="searchResults" class="search-results" style="display:none;"></div>
        </div>
    </div>

    <!-- ===== تفاصيل الموظف المختار ===== -->
    <div id="employeeSalaryDetails" style="display:none;">
        <!-- ===== البطاقة الرئيسية للموظف ===== -->
        <div class="employee-salary-main-card">
            <div class="employee-header">
                <div class="employee-avatar-wrapper">
                    <div class="employee-avatar" id="empAvatarDisplay">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <div class="employee-info">
                    <h3 id="empNameDisplay" class="employee-name">-</h3>
                    <div class="employee-meta">
                        <span class="meta-item" id="empDeptDisplay">
                            <i class="fas fa-building"></i> -
                        </span>
                        <span class="meta-item" id="empIdDisplay">
                            <i class="fas fa-id-badge"></i> -
                        </span>
                    </div>
                </div>
                <div class="employee-status" id="empStatusDisplay">
                    <span class="status-active">نشط</span>
                </div>
            </div>
        </div>

        <!-- ===== تفاصيل مرتب الشهر الحالي ===== -->
        <div class="monthly-salary-card">
            <div class="salary-card-header">
                <div class="salary-card-title">
                    <i class="fas fa-calendar-check"></i>
                    <span>تفاصيل مرتب الشهر</span>
                    <span id="currentMonthDisplay" class="month-badge"></span>
                </div>
                <button class="btn-toggle-history" id="toggleHistoryBtn">
                    <i class="fas fa-history"></i>
                    <span>عرض كل الشهور</span>
                </button>
            </div>
            
            <div id="currentMonthDetails" class="salary-details-grid">
                <!-- الأساسي -->
                <div class="salary-detail-item">
                    <span class="detail-label">الأساسي</span>
                    <span class="detail-value" id="detailBaseSalary">0</span>
                </div>
                
                <!-- البدلات -->
                <div class="salary-detail-item" id="detailAllowancesItem" style="display:none;">
                    <span class="detail-label">البدلات</span>
                    <span class="detail-value positive" id="detailAllowances">0</span>
                </div>
                
                <!-- المكافآت -->
                <div class="salary-detail-item" id="detailBonusesItem" style="display:none;">
                    <span class="detail-label">المكافآت</span>
                    <span class="detail-value positive" id="detailBonuses">0</span>
                </div>
                
                <!-- الخصومات -->
                <div class="salary-detail-item" id="detailPenaltiesItem" style="display:none;">
                    <span class="detail-label">الخصومات</span>
                    <span class="detail-value negative" id="detailPenalties">0</span>
                </div>
                
                <!-- السلف -->
                <div class="salary-detail-item" id="detailAdvancesItem" style="display:none;">
                    <span class="detail-label">السلف</span>
                    <span class="detail-value negative" id="detailAdvances">0</span>
                </div>
                
                <!-- بدل الإعاشة -->
                <div class="salary-detail-item meal-allowance" id="mealAllowanceItem" style="display:none;">
                    <span class="detail-label">🍽️ بدل الإعاشة</span>
                    <span class="detail-value meal" id="detailMealAllowance">0</span>
                </div>
                
                <!-- صافي المرتب -->
                <div class="salary-detail-item net-salary">
                    <span class="detail-label">صافي المرتب</span>
                    <span class="detail-value net" id="detailNetSalary">0</span>
                </div>
            </div>
            
            <div class="salary-attendance">
                <div class="attendance-item">
                    <i class="fas fa-calendar-check"></i>
                    <span>أيام الحضور: <strong id="attendanceDays">0</strong></span>
                </div>
                <div class="attendance-item">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>العملة: <strong id="salaryCurrency">LYD</strong></span>
                </div>
                <div class="attendance-item meal-info" id="mealInfoItem" style="display:none;">
                    <i class="fas fa-utensils"></i>
                    <span>بدل الإعاشة: <strong id="mealAmountDisplay">0</strong> <span id="mealCurrencyDisplay">LYD</span> / اليوم</span>
                    <span style="color: var(--gray-400); font-size: 0.7rem;">× <span id="mealDaysDisplay">0</span> يوم</span>
                </div>
            </div>
        </div>

        <!-- ===== تاريخ الرواتب ===== -->
        <div id="salaryHistoryContainer" style="display:block;">
            <div class="history-header">
                <div class="history-title">
                    <i class="fas fa-chart-line"></i>
                    <span>سجل الرواتب لكل الشهور</span>
                    <span id="historyCount" class="history-count">0 شهر</span>
                </div>
                <div class="history-controls">
                    <label class="toggle-switch mini">
                        <input type="checkbox" id="showTotalsCheckbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                    <span class="toggle-label-mini">إظهار التفاصيل</span>
                </div>
            </div>
            
            <!-- الإجماليات -->
            <div id="totalsSection" class="totals-section" style="display:block;">
                <div class="totals-grid">
                    <div class="total-item">
                        <span class="total-label">إجمالي الأساسي</span>
                        <span class="total-value" id="totalBaseSalary">0</span>
                    </div>
                    
                    <div class="total-item" id="totalAllowancesItem" style="display:none;">
                        <span class="total-label">إجمالي البدلات</span>
                        <span class="total-value positive" id="totalAllowances">0</span>
                    </div>
                    
                    <div class="total-item" id="totalBonusesItem" style="display:none;">
                        <span class="total-label">إجمالي المكافآت</span>
                        <span class="total-value positive" id="totalBonuses">0</span>
                    </div>
                    
                    <div class="total-item" id="totalPenaltiesItem" style="display:none;">
                        <span class="total-label">إجمالي الخصومات</span>
                        <span class="total-value negative" id="totalPenalties">0</span>
                    </div>
                    
                    <div class="total-item" id="totalAdvancesItem" style="display:none;">
                        <span class="total-label">إجمالي السلف</span>
                        <span class="total-value negative" id="totalAdvances">0</span>
                    </div>
                    
                    <div class="total-item" id="totalMealItem" style="display:none;">
                        <span class="total-label">إجمالي بدل الإعاشة</span>
                        <span class="total-value meal" id="totalMealAllowance">0</span>
                    </div>
                    
                    <div class="total-item grand-total">
                        <span class="total-label">الإجمالي الكلي (صافي)</span>
                        <span class="total-value grand" id="totalNetSalary">0</span>
                    </div>
                </div>
            </div>
            
            <div id="historyDetailsContainer" style="display:none;">
                <div class="history-table-wrapper">
                    <div class="table-scroll">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>الشهر</th>
                                    <th>الأساسي</th>
                                    <th id="thAllowances" style="display:none;">البدلات</th>
                                    <th id="thBonuses" style="display:none;">المكافآت</th>
                                    <th id="thPenalties" style="display:none;">الخصومات</th>
                                    <th id="thAdvances" style="display:none;">السلف</th>
                                    <th id="thMeal" style="display:none;">بدل الإعاشة</th>
                                    <th>الصافي</th>
                                    <th>الحضور</th>
                                </tr>
                            </thead>
                            <tbody id="historyTableBody">
                                <tr><td colspan="9" class="text-center">لا توجد بيانات</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ===== JavaScript ===== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const projectId = '{{ $selectedProjectId }}';
    const currentMonth = '{{ $selectedPayroll ? $selectedPayroll->month : '' }}';
    let searchTimeout = null;
    let currentEmployeeId = null;
    let currentEmployeeData = null;
    let isSearchVisible = false;
    
    // ===== عناصر DOM =====
    const searchInput = document.getElementById('employeeSearchInput');
    const searchResults = document.getElementById('searchResults');
    const clearBtn = document.getElementById('clearSearchBtn');
    const searchLoader = document.getElementById('searchLoader');
    const toggleSearchBtn = document.getElementById('toggleSearchBtn');
    const searchContainer = document.getElementById('employeeSearchContainer');
    const employeeDetails = document.getElementById('employeeSalaryDetails');
    const toggleHistoryBtn = document.getElementById('toggleHistoryBtn');
    const historyContainer = document.getElementById('salaryHistoryContainer');
    const showTotalsCheckbox = document.getElementById('showTotalsCheckbox');
    const totalsSection = document.getElementById('totalsSection');
    const historyDetailsContainer = document.getElementById('historyDetailsContainer');
    
    // ===== تبديل إظهار/إخفاء البحث =====
    toggleSearchBtn.addEventListener('click', function() {
        isSearchVisible = !isSearchVisible;
        
        if (isSearchVisible) {
            searchContainer.style.display = 'block';
            this.querySelector('i').className = 'fas fa-chevron-up';
            this.querySelector('span').textContent = 'إخفاء البحث';
            setTimeout(function() {
                searchInput.focus();
            }, 300);
        } else {
            searchContainer.style.display = 'none';
            this.querySelector('i').className = 'fas fa-chevron-down';
            this.querySelector('span').textContent = 'إظهار البحث';
            searchResults.style.display = 'none';
            searchInput.value = '';
            clearBtn.style.display = 'none';
        }
    });
    
    // ===== البحث عن الموظفين =====
    function searchEmployees(term) {
        if (!term || term.length < 2) {
            searchResults.style.display = 'none';
            return;
        }
        
        searchLoader.style.display = 'flex';
        searchResults.style.display = 'none';
        
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            fetch(`{{ route('owner.search.employees.salary') }}?project_id=${projectId}&term=${encodeURIComponent(term)}`)
                .then(response => response.json())
                .then(data => {
                    searchLoader.style.display = 'none';
                    
                    if (data.length === 0) {
                        searchResults.innerHTML = `
                            <div class="search-no-result">
                                <i class="fas fa-user-slash"></i>
                                <p>لا يوجد موظف بهذا الاسم</p>
                            </div>
                        `;
                        searchResults.style.display = 'block';
                        return;
                    }
                    
                    let html = '';
                    data.forEach(emp => {
                        html += `
                            <div class="search-result-item" data-id="${emp.id}">
                                <div class="result-avatar">
                                    ${emp.photo ? `<img src="{{ asset('storage') }}/${emp.photo}" alt="${emp.name}">` : `<i class="fas fa-user"></i>`}
                                </div>
                                <div class="result-info">
                                    <div class="result-name">${emp.name}</div>
                                    <div class="result-meta">
                                        <span><i class="fas fa-building"></i> ${emp.department_name || 'غير محدد'}</span>
                                        <span><i class="fas fa-id-badge"></i> ${emp.employee_id || emp.id || ''}</span>
                                    </div>
                                </div>
                                <button class="result-select-btn" onclick="selectEmployee(${emp.id})">
                                    <i class="fas fa-arrow-left"></i> اختر
                                </button>
                            </div>
                        `;
                    });
                    
                    searchResults.innerHTML = html;
                    searchResults.style.display = 'block';
                })
                .catch(error => {
                    console.error('Error:', error);
                    searchLoader.style.display = 'none';
                });
        }, 300);
    }
    
    // ===== اختيار موظف =====
    window.selectEmployee = function(employeeId) {
        currentEmployeeId = employeeId;
        searchResults.style.display = 'none';
        searchInput.value = '';
        clearBtn.style.display = 'none';
        
        // إخفاء البحث تلقائياً بعد الاختيار
        if (isSearchVisible) {
            isSearchVisible = false;
            searchContainer.style.display = 'none';
            toggleSearchBtn.querySelector('i').className = 'fas fa-chevron-down';
            toggleSearchBtn.querySelector('span').textContent = 'إظهار البحث';
        }
        
        fetchEmployeeSalaryDetails(employeeId, currentMonth);
    };
    
    // ===== جلب تفاصيل مرتب الموظف =====
    function fetchEmployeeSalaryDetails(employeeId, month) {
        employeeDetails.style.display = 'block';
        document.getElementById('empNameDisplay').textContent = 'جاري التحميل...';
        document.getElementById('detailNetSalary').textContent = '...';
        
        fetch(`{{ route('owner.employee.salary.details') }}?employee_id=${employeeId}&month=${month}&project_id=${projectId}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    showError(data.error);
                    return;
                }
                
                currentEmployeeData = data;
                displayEmployeeDetails(data);
                fetchEmployeeHistory(employeeId);
            })
            .catch(error => {
                console.error('Error:', error);
                showError('حدث خطأ أثناء جلب البيانات');
            });
    }
    
    // ===== عرض تفاصيل الموظف =====
    function displayEmployeeDetails(data) {
        employeeDetails.style.display = 'block';
        
        document.getElementById('empNameDisplay').textContent = data.employee_name || '-';
        document.getElementById('empDeptDisplay').innerHTML = `<i class="fas fa-building"></i> ${data.department_name || 'غير محدد'}`;
        document.getElementById('empIdDisplay').innerHTML = `<i class="fas fa-id-badge"></i> ${data.employee_id || '-'}`;
        
        const statusEl = document.getElementById('empStatusDisplay');
        if (data.is_active) {
            statusEl.innerHTML = '<span class="status-active">نشط</span>';
        } else {
            statusEl.innerHTML = '<span class="status-inactive">غير نشط</span>';
        }
        
        if (data.month) {
            const monthName = new Date(data.month + '-01').toLocaleDateString('ar-EG', { month: 'long', year: 'numeric' });
            document.getElementById('currentMonthDisplay').textContent = monthName;
        }
        
        const currency = data.currency || 'LYD';
        
        document.getElementById('detailBaseSalary').textContent = formatNumberEN(data.base_salary || 0) + ' ' + currency;
        
        const allowances = data.total_allowances || 0;
        const allowancesItem = document.getElementById('detailAllowancesItem');
        if (allowances > 0) {
            allowancesItem.style.display = 'block';
            document.getElementById('detailAllowances').textContent = '+' + formatNumberEN(allowances) + ' ' + currency;
        } else {
            allowancesItem.style.display = 'none';
        }
        
        const bonuses = data.total_bonuses || 0;
        const bonusesItem = document.getElementById('detailBonusesItem');
        if (bonuses > 0) {
            bonusesItem.style.display = 'block';
            document.getElementById('detailBonuses').textContent = '+' + formatNumberEN(bonuses) + ' ' + currency;
        } else {
            bonusesItem.style.display = 'none';
        }
        
        const penalties = data.total_penalties || 0;
        const penaltiesItem = document.getElementById('detailPenaltiesItem');
        if (penalties > 0) {
            penaltiesItem.style.display = 'block';
            document.getElementById('detailPenalties').textContent = '-' + formatNumberEN(penalties) + ' ' + currency;
        } else {
            penaltiesItem.style.display = 'none';
        }
        
        const advances = data.total_advances || 0;
        const advancesItem = document.getElementById('detailAdvancesItem');
        if (advances > 0) {
            advancesItem.style.display = 'block';
            document.getElementById('detailAdvances').textContent = '-' + formatNumberEN(advances) + ' ' + currency;
        } else {
            advancesItem.style.display = 'none';
        }
        
        const mealAllowance = data.meal_allowance || data.meal_allowance_in_lyd || 0;
        const mealAllowanceItem = document.getElementById('mealAllowanceItem');
        const mealInfoItem = document.getElementById('mealInfoItem');
        
        if (mealAllowance > 0) {
            mealAllowanceItem.style.display = 'block';
            document.getElementById('detailMealAllowance').textContent = formatNumberEN(mealAllowance) + ' ' + currency;
            
            const mealPerDay = data.meal_amount_per_day || 0;
            const mealDays = data.actual_attendance_days_for_meal || data.attendance_days || 0;
            
            if (mealPerDay > 0 && mealDays > 0) {
                mealInfoItem.style.display = 'flex';
                document.getElementById('mealAmountDisplay').textContent = formatNumberEN(mealPerDay);
                document.getElementById('mealCurrencyDisplay').textContent = currency;
                document.getElementById('mealDaysDisplay').textContent = mealDays;
            } else {
                mealInfoItem.style.display = 'none';
            }
        } else {
            mealAllowanceItem.style.display = 'none';
            mealInfoItem.style.display = 'none';
        }
        
        document.getElementById('detailNetSalary').textContent = formatNumberEN(data.net_salary || 0) + ' ' + currency;
        document.getElementById('attendanceDays').textContent = data.attendance_days || 0;
        document.getElementById('salaryCurrency').textContent = currency;
        
        toggleHistoryBtn.style.display = 'inline-flex';
        
        setTimeout(function() {
            employeeDetails.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 300);
    }
    
    // ===== جلب تاريخ الرواتب =====
    function fetchEmployeeHistory(employeeId) {
        fetch(`{{ route('owner.employee.salary.history') }}?employee_id=${employeeId}&project_id=${projectId}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error(data.error);
                    return;
                }
                displayHistory(data);
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
    
    // ===== عرض تاريخ الرواتب =====
    function displayHistory(data) {
        const tbody = document.getElementById('historyTableBody');
        const historyCount = document.getElementById('historyCount');
        
        historyCount.textContent = data.snapshots_count + ' شهر';
        
        if (!data.history || data.history.length === 0) {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center">لا توجد بيانات سابقة</td></tr>';
            return;
        }
        
        let hasAllowances = false;
        let hasBonuses = false;
        let hasPenalties = false;
        let hasAdvances = false;
        let hasMeal = false;
        
        data.history.forEach(item => {
            if ((item.total_allowances || 0) > 0) hasAllowances = true;
            if ((item.total_bonuses || 0) > 0) hasBonuses = true;
            if ((item.total_penalties || 0) > 0) hasPenalties = true;
            if ((item.total_advances || 0) > 0) hasAdvances = true;
            if ((item.meal_allowance || item.meal_allowance_in_lyd || 0) > 0) hasMeal = true;
        });
        
        document.getElementById('thAllowances').style.display = hasAllowances ? '' : 'none';
        document.getElementById('thBonuses').style.display = hasBonuses ? '' : 'none';
        document.getElementById('thPenalties').style.display = hasPenalties ? '' : 'none';
        document.getElementById('thAdvances').style.display = hasAdvances ? '' : 'none';
        document.getElementById('thMeal').style.display = hasMeal ? '' : 'none';
        
        let html = '';
        const currency = data.currency || 'LYD';
        
        // ===== متغيرات الإجماليات =====
        let totalBase = 0;
        let totalAllowances = 0;
        let totalBonuses = 0;
        let totalPenalties = 0;
        let totalAdvances = 0;
        let totalMealLyd = 0;
        let totalMealUsd = 0;
        let totalNet = 0;
        
        // ===== عرض البيانات مع جمع الإجماليات =====
        data.history.forEach(item => {
            const baseSalary = item.base_salary || 0;
            const allowances = item.total_allowances || 0;
            const bonuses = item.total_bonuses || 0;
            const penalties = item.total_penalties || 0;
            const advances = item.total_advances || 0;
            const mealSeparate = item.currency === 'USD' && (item.meal_allowance_in_lyd || 0) > 0;
            const meal = mealSeparate ? item.meal_allowance_in_lyd : (item.meal_allowance || 0);
            const mealCurrency = mealSeparate ? 'LYD' : (item.currency || currency);
            const netSalary = item.net_salary || 0;
            
            // جمع الإجماليات
            totalBase += baseSalary;
            totalAllowances += allowances;
            totalBonuses += bonuses;
            totalPenalties += penalties;
            totalAdvances += advances;
            if (mealCurrency === 'USD') totalMealUsd += meal;
            else totalMealLyd += meal;
            totalNet += netSalary;
            
            html += `<tr>
                <td><span class="month-name">${item.month_name}</span></td>
                <td dir="ltr">${formatNumberEN(baseSalary)}</td>`;
            
            if (hasAllowances) {
                html += `<td class="positive" dir="ltr">${formatNumberEN(allowances)}</td>`;
            }
            if (hasBonuses) {
                html += `<td class="positive" dir="ltr">${formatNumberEN(bonuses)}</td>`;
            }
            if (hasPenalties) {
                html += `<td class="negative" dir="ltr">${formatNumberEN(penalties)}</td>`;
            }
            if (hasAdvances) {
                html += `<td class="negative" dir="ltr">${formatNumberEN(advances)}</td>`;
            }
            if (hasMeal) {
                html += `<td class="meal" dir="ltr">${formatNumberEN(meal)} ${mealCurrency}</td>`;
            }
            
            html += `<td class="net" dir="ltr">${formatNumberEN(netSalary)}</td>
                    <td>${item.attendance_days || 0}</td>
                </tr>`;
        });
        
        tbody.innerHTML = html;
        
        // ===== عرض الإجماليات =====
        const currencyDisplay = currency || 'LYD';
        
        // إجمالي الأساسي
        document.getElementById('totalBaseSalary').textContent = formatNumberEN(totalBase) + ' ' + currencyDisplay;
        
        // إجمالي البدلات
        const totalAllowancesItem = document.getElementById('totalAllowancesItem');
        if (totalAllowances > 0) {
            totalAllowancesItem.style.display = 'block';
            document.getElementById('totalAllowances').textContent = '+' + formatNumberEN(totalAllowances) + ' ' + currencyDisplay;
        } else {
            totalAllowancesItem.style.display = 'none';
        }
        
        // إجمالي المكافآت
        const totalBonusesItem = document.getElementById('totalBonusesItem');
        if (totalBonuses > 0) {
            totalBonusesItem.style.display = 'block';
            document.getElementById('totalBonuses').textContent = '+' + formatNumberEN(totalBonuses) + ' ' + currencyDisplay;
        } else {
            totalBonusesItem.style.display = 'none';
        }
        
        // إجمالي الخصومات
        const totalPenaltiesItem = document.getElementById('totalPenaltiesItem');
        if (totalPenalties > 0) {
            totalPenaltiesItem.style.display = 'block';
            document.getElementById('totalPenalties').textContent = '-' + formatNumberEN(totalPenalties) + ' ' + currencyDisplay;
        } else {
            totalPenaltiesItem.style.display = 'none';
        }
        
        // إجمالي السلف
        const totalAdvancesItem = document.getElementById('totalAdvancesItem');
        if (totalAdvances > 0) {
            totalAdvancesItem.style.display = 'block';
            document.getElementById('totalAdvances').textContent = '-' + formatNumberEN(totalAdvances) + ' ' + currencyDisplay;
        } else {
            totalAdvancesItem.style.display = 'none';
        }
        
        // إجمالي بدل الإعاشة
        const totalMealItem = document.getElementById('totalMealItem');
        if (totalMealLyd > 0 || totalMealUsd > 0) {
            totalMealItem.style.display = 'block';
            const mealParts = [];
            if (totalMealLyd > 0) mealParts.push(formatNumberEN(totalMealLyd) + ' LYD');
            if (totalMealUsd > 0) mealParts.push(formatNumberEN(totalMealUsd) + ' USD');
            document.getElementById('totalMealAllowance').textContent = mealParts.join(' + ');
        } else {
            totalMealItem.style.display = 'none';
        }
        
        // الإجمالي الكلي (صافي)
        let netLabel = formatNumberEN(totalNet) + ' ' + currencyDisplay;
        if (currencyDisplay === 'USD' && totalMealLyd > 0) {
            netLabel += ' + ' + formatNumberEN(totalMealLyd) + ' LYD';
        }
        document.getElementById('totalNetSalary').textContent = netLabel;
    }
    
    // ===== تنسيق الأرقام =====
    function formatNumberEN(num) {
        if (num === null || num === undefined || isNaN(num)) {
            return '0';
        }
        return Number(num).toLocaleString('en-US');
    }
    
    // ===== عرض رسالة خطأ =====
    function showError(message) {
        employeeDetails.style.display = 'block';
        document.getElementById('empNameDisplay').textContent = 'خطأ';
        document.getElementById('detailNetSalary').textContent = message;
        document.querySelectorAll('#currentMonthDetails .salary-detail-item .detail-value').forEach(el => {
            if (el.id !== 'detailNetSalary') el.textContent = '0';
        });
    }
    
    // ===== أحداث البحث =====
    searchInput.addEventListener('input', function() {
        const term = this.value.trim();
        if (term.length > 0) {
            clearBtn.style.display = 'flex';
            searchEmployees(term);
        } else {
            clearBtn.style.display = 'none';
            searchResults.style.display = 'none';
        }
    });
    
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const term = this.value.trim();
            if (term.length >= 2) {
                searchEmployees(term);
            }
        }
    });
    
    clearBtn.addEventListener('click', function() {
        searchInput.value = '';
        this.style.display = 'none';
        searchResults.style.display = 'none';
    });
    
    // ===== إظهار/إخفاء تاريخ الرواتب =====
    toggleHistoryBtn.addEventListener('click', function() {
        const isVisible = historyContainer.style.display === 'none';
        historyContainer.style.display = isVisible ? 'block' : 'none';
        this.querySelector('i').className = isVisible ? 'fas fa-chevron-up' : 'fas fa-history';
        this.querySelector('span').textContent = isVisible ? 'إخفاء' : 'عرض كل الشهور';
        
        if (isVisible) {
            setTimeout(function() {
                historyContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 300);
        }
    });
    
    // ===== إظهار/إخفاء التفاصيل =====
    showTotalsCheckbox.addEventListener('change', function() {
        if (this.checked) {
            totalsSection.style.display = 'block';
            historyDetailsContainer.style.display = 'none';
        } else {
            totalsSection.style.display = 'none';
            historyDetailsContainer.style.display = 'block';
        }
    });
});
</script>

<style>
/* ===== متغيرات ===== */
:root {
    --primary-color: #2563eb;
    --primary-light: #eff6ff;
    --primary-dark: #1d4ed8;
    --gray-50: #f8fafc;
    --gray-100: #f1f5f9;
    --gray-200: #e2e8f0;
    --gray-300: #cbd5e1;
    --gray-400: #94a3b8;
    --gray-500: #64748b;
    --gray-600: #475569;
    --gray-700: #334155;
    --gray-800: #1e293b;
    --gray-900: #0f172a;
    --shadow-sm: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
    --shadow-md: 0 4px 20px rgba(0,0,0,0.08);
    --shadow-lg: 0 10px 40px rgba(0,0,0,0.12);
    --radius-sm: 12px;
    --radius-md: 16px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ===== القسم الرئيسي ===== */
.salary-section {
    padding: 8px 0;
    max-width: 1200px;
    margin: 0 auto;
}

/* ===== فلتر الشهر ===== */
.month-filter-card {
    background: linear-gradient(135deg, #ffffff, #fafcff);
    border-radius: var(--radius-sm);
    padding: 18px 24px;
    margin-bottom: 20px;
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}

.month-filter-card:hover {
    box-shadow: var(--shadow-md);
}

.month-filter-form {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.month-selector-wrapper {
    display: flex;
    align-items: center;
    gap: 14px;
    flex: 1;
    min-width: 200px;
}

.month-selector-icon {
    width: 44px;
    height: 44px;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

.month-selector-icon i {
    color: white;
    font-size: 1.1rem;
}

.month-selector-content {
    flex: 1;
    min-width: 150px;
}

.month-selector-label {
    font-size: 0.6rem;
    color: var(--gray-500);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 2px;
}

.month-select-wrapper {
    position: relative;
}

.month-select {
    width: 100%;
    border: none;
    padding: 4px 30px 4px 0;
    font-weight: 700;
    font-size: 1rem;
    color: var(--gray-700);
    background: transparent;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
}

.month-select:focus {
    outline: none;
}

.month-select-arrow {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: var(--gray-400);
    font-size: 0.7rem;
}

.month-status-badges {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    flex-shrink: 0;
}

.status-badge {
    padding: 5px 16px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: var(--transition);
}

.status-badge.approved {
    background: #dcfce7;
    color: #16a34a;
    border: 1px solid #86efac;
}

.status-badge.date {
    background: var(--gray-100);
    color: var(--gray-500);
    border: 1px solid var(--gray-200);
}

.alert-no-payroll {
    background: var(--primary-light);
    border: 1px solid #bfdbfe;
    color: #1e40af;
    border-radius: var(--radius-sm);
    padding: 24px;
    text-align: center;
    font-size: 0.95rem;
    box-shadow: var(--shadow-sm);
}

.alert-no-payroll i {
    margin-left: 10px;
}

/* ===== البطاقة الرئيسية ===== */
.payroll-main-card {
    background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
    border-radius: var(--radius-md);
    padding: 28px 30px 24px;
    margin-bottom: 18px;
    box-shadow: 0 8px 40px rgba(15, 23, 42, 0.4);
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.05);
}

.payroll-main-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -30%;
    width: 80%;
    height: 100%;
    background: radial-gradient(circle at 70% 30%, rgba(96, 165, 250, 0.06), transparent 70%);
    pointer-events: none;
}

.payroll-main-card::after {
    content: '';
    position: absolute;
    bottom: -40%;
    left: -20%;
    width: 60%;
    height: 80%;
    background: radial-gradient(circle at 30% 70%, rgba(251, 191, 36, 0.04), transparent 70%);
    pointer-events: none;
}

.payroll-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 10px;
    position: relative;
    z-index: 1;
}

.payroll-title {
    display: flex;
    align-items: center;
    gap: 12px;
    color: white;
    font-weight: 700;
    font-size: 1rem;
}

.payroll-title i {
    color: #60a5fa;
    font-size: 1.2rem;
}

.payroll-month-badge {
    background: rgba(255,255,255,0.08);
    padding: 3px 16px;
    border-radius: 20px;
    font-size: 0.7rem;
    color: #94a3b8;
    border: 1px solid rgba(255,255,255,0.06);
    font-weight: 600;
}

/* ===== صافي المرتب ===== */
.payroll-net-section {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 32px;
    padding: 16px 0 20px 0;
    flex-wrap: wrap;
    position: relative;
    z-index: 1;
}

.net-card {
    text-align: center;
    padding: 4px 8px;
}

.net-card .net-amount {
    font-size: 2.6rem;
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.5px;
}

.net-card.lyd .net-amount {
    color: #fbbf24;
    text-shadow: 0 0 30px rgba(251, 191, 36, 0.1);
}

.net-card.usd .net-amount {
    color: #34d399;
    text-shadow: 0 0 30px rgba(52, 211, 153, 0.1);
}

.net-card .net-currency {
    font-size: 0.7rem;
    color: #94a3b8;
    font-weight: 600;
    margin-top: 2px;
    letter-spacing: 0.5px;
}

.net-card .net-label {
    font-size: 0.6rem;
    color: #64748b;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-top: 4px;
}

.net-card .net-count {
    font-size: 0.6rem;
    color: #94a3b8;
    font-weight: 600;
    margin-top: 6px;
    background: rgba(255,255,255,0.05);
    padding: 2px 14px;
    border-radius: 12px;
    display: inline-block;
}

.net-divider {
    width: 2px;
    height: 60px;
    background: rgba(255,255,255,0.08);
    border-radius: 2px;
}

/* ===== إحصائيات الموظفين ===== */
.payroll-stats {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 24px;
    padding: 16px 0 18px 0;
    border-top: 1px solid rgba(255,255,255,0.06);
    flex-wrap: wrap;
    position: relative;
    z-index: 1;
}

.stat-item {
    text-align: center;
}

.stat-item .stat-number {
    display: block;
    font-size: 1.3rem;
    font-weight: 700;
    color: white;
}

.stat-item .stat-number.active {
    color: #4ade80;
}

.stat-item .stat-number.inactive {
    color: #f87171;
}

.stat-item .stat-label {
    font-size: 0.6rem;
    color: #94a3b8;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.stat-divider {
    width: 1px;
    height: 36px;
    background: rgba(255,255,255,0.06);
}

/* ===== تفاصيل الرواتب ===== */
.payroll-details-inline {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid rgba(255,255,255,0.06);
    position: relative;
    z-index: 1;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 14px;
    background: rgba(255,255,255,0.04);
    border-radius: 12px;
    padding: 14px 18px;
    transition: var(--transition);
    border: 1px solid rgba(255,255,255,0.04);
    backdrop-filter: blur(4px);
}

.detail-item:hover {
    background: rgba(255,255,255,0.08);
    transform: translateY(-2px);
    border-color: rgba(255,255,255,0.08);
}

.detail-item .detail-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.detail-item .detail-icon i {
    font-size: 0.95rem;
}

.detail-item .detail-info {
    flex: 1;
    min-width: 0;
}

.detail-item .detail-label {
    display: block;
    font-size: 0.55rem;
    color: #94a3b8;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.detail-item .detail-value {
    display: block;
    font-size: 1rem;
    font-weight: 700;
    color: #e2e8f0;
    margin-top: 1px;
}

.detail-item .detail-value.positive {
    color: #4ade80;
}

.detail-item .detail-value.negative {
    color: #f87171;
}

.detail-item .detail-value.meal {
    color: #a78bfa;
}

/* ===== الملاحظات ===== */
.payroll-notes {
    background: linear-gradient(135deg, #fefce8, #fffbeb);
    border-radius: var(--radius-sm);
    padding: 14px 20px;
    margin-bottom: 18px;
    border: 1px solid #fde68a;
    box-shadow: var(--shadow-sm);
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.payroll-notes i {
    color: #d97706;
    font-size: 1rem;
    margin-top: 2px;
    flex-shrink: 0;
}

.payroll-notes .notes-label {
    font-size: 0.55rem;
    color: #92400e;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.payroll-notes p {
    margin: 2px 0 0 0;
    font-size: 0.85rem;
    color: #78350f;
}

/* ===== قسم البحث ===== */
.employee-search-card {
    background: linear-gradient(135deg, #ffffff, #fafcff);
    border-radius: var(--radius-sm);
    padding: 16px 22px 18px;
    margin-bottom: 18px;
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}

.employee-search-card:hover {
    box-shadow: var(--shadow-md);
}

.search-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.search-title {
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 700;
    font-size: 0.95rem;
    color: var(--gray-700);
}

.search-title i {
    color: var(--primary-color);
    font-size: 1.1rem;
}

.search-badge {
    background: linear-gradient(135deg, #f59e0b, #f97316);
    color: white;
    padding: 2px 12px;
    border-radius: 14px;
    font-size: 0.55rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.search-toggle-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 20px;
    border: 1px solid var(--gray-200);
    background: var(--gray-50);
    color: var(--gray-600);
    border-radius: 10px;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.search-toggle-btn:hover {
    background: var(--gray-100);
    border-color: var(--gray-300);
    transform: translateY(-1px);
}

.search-toggle-btn i {
    font-size: 0.7rem;
    transition: transform 0.3s ease;
}

.search-container {
    margin-top: 16px;
    transition: var(--transition);
}

.search-input-wrapper {
    position: relative;
}

.search-input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.search-input-icon {
    position: absolute;
    right: 16px;
    color: var(--gray-400);
    font-size: 1rem;
}

.search-input {
    width: 100%;
    padding: 14px 48px 14px 18px;
    border: 2px solid var(--gray-200);
    border-radius: var(--radius-sm);
    font-size: 0.95rem;
    transition: var(--transition);
    background: var(--gray-50);
}

.search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    outline: none;
    background: white;
}

.search-clear-btn {
    position: absolute;
    left: 12px;
    background: none;
    border: none;
    color: var(--gray-400);
    cursor: pointer;
    padding: 6px 8px;
    font-size: 0.85rem;
    transition: var(--transition);
    border-radius: 6px;
}

.search-clear-btn:hover {
    color: var(--gray-600);
    background: var(--gray-100);
}

.search-loader {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    padding: 24px;
    color: var(--gray-500);
}

.loader-spinner {
    width: 28px;
    height: 28px;
    border: 3px solid var(--gray-200);
    border-top-color: var(--primary-color);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* ===== نتائج البحث ===== */
.search-results {
    max-height: 380px;
    overflow-y: auto;
    margin-top: 14px;
    border: 1px solid var(--gray-200);
    border-radius: var(--radius-sm);
    background: white;
    box-shadow: var(--shadow-md);
}

.search-results::-webkit-scrollbar {
    width: 6px;
}

.search-results::-webkit-scrollbar-track {
    background: var(--gray-50);
    border-radius: 6px;
}

.search-results::-webkit-scrollbar-thumb {
    background: var(--gray-300);
    border-radius: 6px;
}

.search-result-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 18px;
    border-bottom: 1px solid var(--gray-100);
    transition: var(--transition);
    cursor: pointer;
}

.search-result-item:last-child {
    border-bottom: none;
}

.search-result-item:hover {
    background: var(--gray-50);
}

.result-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-light), #dbeafe);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
}

.result-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.result-avatar i {
    color: var(--primary-color);
    font-size: 1.1rem;
}

.result-info {
    flex: 1;
    min-width: 0;
}

.result-name {
    font-weight: 600;
    color: var(--gray-700);
    font-size: 0.9rem;
}

.result-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    font-size: 0.7rem;
    color: var(--gray-500);
    margin-top: 3px;
}

.result-meta i {
    font-size: 0.6rem;
    margin-left: 3px;
}

.result-select-btn {
    padding: 6px 16px;
    border: none;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.result-select-btn:hover {
    transform: scale(1.03);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
}

.search-no-result {
    text-align: center;
    padding: 40px 20px;
    color: var(--gray-500);
}

.search-no-result i {
    font-size: 2.5rem;
    color: var(--gray-300);
    margin-bottom: 12px;
}

/* ===== تفاصيل الموظف ===== */
.employee-salary-main-card {
    background: linear-gradient(135deg, #f8fafc, #ffffff);
    border-radius: var(--radius-sm);
    padding: 22px 26px;
    margin-bottom: 18px;
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}

.employee-salary-main-card:hover {
    box-shadow: var(--shadow-md);
}

.employee-header {
    display: flex;
    align-items: center;
    gap: 22px;
    flex-wrap: wrap;
}

.employee-avatar-wrapper {
    flex-shrink: 0;
}

.employee-avatar {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), #60a5fa);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
    box-shadow: 0 4px 16px rgba(37, 99, 235, 0.3);
}

.employee-info {
    flex: 1;
    min-width: 150px;
}

.employee-name {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--gray-700);
    margin: 0 0 4px 0;
}

.employee-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
}

.meta-item {
    font-size: 0.8rem;
    color: var(--gray-500);
}

.meta-item i {
    margin-left: 4px;
}

.employee-status {
    flex-shrink: 0;
}

.status-active {
    background: #dcfce7;
    color: #16a34a;
    padding: 5px 16px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    border: 1px solid #86efac;
}

.status-inactive {
    background: #fee2e2;
    color: #dc2626;
    padding: 5px 16px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    border: 1px solid #fca5a5;
}

/* ===== كارد مرتب الشهر ===== */
.monthly-salary-card {
    background: linear-gradient(135deg, #ffffff, #fafcff);
    border-radius: var(--radius-sm);
    padding: 20px 24px;
    margin-bottom: 18px;
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}

.monthly-salary-card:hover {
    box-shadow: var(--shadow-md);
}

.salary-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
}

.salary-card-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: 0.95rem;
    color: var(--gray-700);
}

.salary-card-title i {
    color: var(--primary-color);
}

.month-badge {
    background: var(--gray-100);
    padding: 3px 14px;
    border-radius: 14px;
    font-size: 0.7rem;
    color: var(--gray-600);
    font-weight: 600;
}

.btn-toggle-history {
    display: none;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    border: 1px solid var(--gray-200);
    background: var(--gray-50);
    color: var(--gray-600);
    border-radius: 10px;
    font-size: 0.75rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.btn-toggle-history:hover {
    background: var(--gray-100);
    border-color: var(--gray-300);
}

/* ===== تفاصيل المرتب ===== */
.salary-details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}

.salary-detail-item {
    background: var(--gray-50);
    padding: 12px 16px;
    border-radius: 10px;
    text-align: center;
    border: 1px solid var(--gray-100);
    transition: var(--transition);
}

.salary-detail-item:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}

.salary-detail-item .detail-label {
    display: block;
    font-size: 0.6rem;
    color: var(--gray-500);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.salary-detail-item .detail-value {
    display: block;
    font-size: 1rem;
    font-weight: 700;
    color: var(--gray-700);
    margin-top: 3px;
}

.salary-detail-item .detail-value.positive {
    color: #16a34a;
}

.salary-detail-item .detail-value.negative {
    color: #dc2626;
}

.salary-detail-item .detail-value.meal {
    color: #7c3aed;
}

.salary-detail-item .detail-value.net {
    color: var(--primary-color);
}

.salary-detail-item.meal-allowance {
    background: #f5f3ff;
    border-color: #c4b5fd;
}

.salary-detail-item.net-salary {
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    border-color: #93c5fd;
}

/* ===== الحضور ===== */
.salary-attendance {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    padding-top: 14px;
    border-top: 1px solid var(--gray-200);
}

.attendance-item {
    font-size: 0.8rem;
    color: var(--gray-600);
}

.attendance-item i {
    margin-left: 6px;
    color: var(--gray-400);
}

.attendance-item strong {
    color: var(--gray-700);
}

.attendance-item.meal-info {
    background: #f5f3ff;
    padding: 6px 16px;
    border-radius: 14px;
    border: 1px solid #c4b5fd;
}

.attendance-item.meal-info i {
    color: #7c3aed;
}

.attendance-item.meal-info strong {
    color: #6d28d9;
}

/* ===== تاريخ الرواتب ===== */
.history-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 16px;
}

.history-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: 0.95rem;
    color: var(--gray-700);
}

.history-title i {
    color: var(--primary-color);
}

.history-count {
    background: var(--primary-light);
    color: var(--primary-color);
    padding: 2px 12px;
    border-radius: 14px;
    font-size: 0.65rem;
    font-weight: 700;
}

.history-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.toggle-switch {
    position: relative;
    display: inline-block;
    width: 48px;
    height: 26px;
    flex-shrink: 0;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: #cbd5e1;
    transition: 0.3s;
    border-radius: 26px;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
}

.toggle-slider:before {
    content: "";
    position: absolute;
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background: white;
    transition: 0.3s;
    border-radius: 50%;
    box-shadow: 0 2px 4px rgba(0,0,0,0.15);
}

.toggle-switch input:checked + .toggle-slider {
    background: var(--primary-color);
}

.toggle-switch input:checked + .toggle-slider:before {
    transform: translateX(22px);
}

.toggle-switch.mini {
    width: 38px;
    height: 22px;
}

.toggle-switch.mini .toggle-slider:before {
    height: 16px;
    width: 16px;
    left: 3px;
    bottom: 3px;
}

.toggle-switch.mini input:checked + .toggle-slider:before {
    transform: translateX(16px);
}

.toggle-label-mini {
    font-size: 0.65rem;
    color: var(--gray-500);
    font-weight: 600;
}

/* ===== الإجماليات ===== */
.totals-section {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    border-radius: var(--radius-sm);
    padding: 18px 24px;
    margin-bottom: 18px;
    border: 1px solid #fcd34d;
    box-shadow: var(--shadow-sm);
}

.totals-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
    gap: 12px;
}

.total-item {
    text-align: center;
    padding: 4px 8px;
    background: rgba(255,255,255,0.4);
    border-radius: 8px;
}

.total-item .total-label {
    display: block;
    font-size: 0.6rem;
    color: #92400e;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.total-item .total-value {
    display: block;
    font-size: 0.95rem;
    font-weight: 700;
    color: #78350f;
}

.total-item .total-value.positive {
    color: #16a34a;
}

.total-item .total-value.negative {
    color: #dc2626;
}

.total-item .total-value.meal {
    color: #7c3aed;
}

.total-item.grand-total {
    background: rgba(251, 191, 36, 0.4);
    border-radius: 10px;
    padding: 8px 12px;
}

.total-item.grand-total .total-value.grand {
    color: #1e40af;
    font-size: 1.1rem;
}

/* ===== جدول تاريخ الرواتب ===== */
.history-table-wrapper {
    border: 1px solid var(--gray-200);
    border-radius: var(--radius-sm);
    overflow: hidden;
    background: white;
    box-shadow: var(--shadow-sm);
}

.table-scroll {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.history-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
    min-width: 650px;
}

.history-table thead {
    background: linear-gradient(135deg, #1e293b, #0f172a);
    border-bottom: none;
}

.history-table thead th {
    padding: 12px 14px;
    text-align: center;
    font-weight: 700;
    font-size: 0.7rem;
    color: #e2e8f0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

.history-table tbody tr {
    transition: var(--transition);
}

.history-table tbody tr:hover {
    background: var(--gray-50);
}

.history-table td {
    padding: 12px 14px;
    text-align: center;
    border-bottom: 1px solid var(--gray-100);
    font-weight: 600;
    color: var(--gray-700);
    white-space: nowrap;
}

.history-table .month-name {
    font-weight: 700;
    color: var(--gray-700);
}

.history-table .positive {
    color: #16a34a;
}

.history-table .negative {
    color: #dc2626;
}

.history-table .meal {
    color: #7c3aed;
}

.history-table .net {
    color: var(--primary-color);
    font-weight: 800;
}

.history-table .text-center {
    text-align: center;
    color: var(--gray-400);
    padding: 40px;
}

#employeeSalaryDetails {
    margin-bottom: 20px;
}

/* ===== التجاوب ===== */
@media (max-width: 1024px) {
    .payroll-details-inline {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .month-filter-form {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }
    
    .month-selector-wrapper {
        min-width: unset;
    }
    
    .month-status-badges {
        justify-content: center;
    }
    
    .payroll-main-card {
        padding: 20px 18px 18px;
    }
    
    .payroll-net-section {
        gap: 20px;
        padding: 12px 0 16px 0;
    }
    
    .net-card .net-amount {
        font-size: 2rem;
    }
    
    .net-divider {
        height: 44px;
    }
    
    .payroll-stats {
        gap: 14px;
        padding: 12px 0 14px 0;
    }
    
    .stat-item .stat-number {
        font-size: 1.1rem;
    }
    
    .payroll-details-inline {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    
    .detail-item {
        padding: 12px 14px;
        gap: 12px;
    }
    
    .detail-item .detail-icon {
        width: 36px;
        height: 36px;
    }
    
    .detail-item .detail-icon i {
        font-size: 0.85rem;
    }
    
    .detail-item .detail-value {
        font-size: 0.9rem;
    }
    
    .employee-header {
        flex-direction: column;
        text-align: center;
        gap: 14px;
    }
    
    .employee-meta {
        justify-content: center;
    }
    
    .salary-details-grid {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    
    .totals-grid {
        grid-template-columns: 1fr 1fr 1fr;
        gap: 10px;
    }
    
    .history-table {
        font-size: 0.75rem;
        min-width: 550px;
    }
    
    .history-table th,
    .history-table td {
        padding: 10px 12px;
    }
    
    .salary-card-header {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }
    
    .btn-toggle-history {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .payroll-main-card {
        padding: 16px 14px 14px;
    }
    
    .payroll-title {
        font-size: 0.85rem;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .payroll-month-badge {
        font-size: 0.6rem;
        padding: 2px 12px;
    }
    
    .net-card .net-amount {
        font-size: 1.6rem;
    }
    
    .payroll-stats {
        gap: 10px;
    }
    
    .stat-item .stat-number {
        font-size: 0.95rem;
    }
    
    .stat-divider {
        height: 28px;
    }
    
    .payroll-details-inline {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    
    .detail-item {
        padding: 10px 12px;
        gap: 10px;
    }
    
    .detail-item .detail-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
    }
    
    .detail-item .detail-icon i {
        font-size: 0.75rem;
    }
    
    .detail-item .detail-label {
        font-size: 0.5rem;
    }
    
    .detail-item .detail-value {
        font-size: 0.8rem;
    }
    
    .salary-details-grid {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    
    .salary-detail-item {
        padding: 10px 12px;
    }
    
    .salary-detail-item .detail-value {
        font-size: 0.85rem;
    }
    
    .totals-grid {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    
    .total-item .total-value {
        font-size: 0.8rem;
    }
    
    .history-table {
        font-size: 0.65rem;
        min-width: 450px;
    }
    
    .history-table th,
    .history-table td {
        padding: 8px 10px;
    }
    
    .search-result-item {
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .result-select-btn {
        width: 100%;
        justify-content: center;
    }
    
    .search-title {
        font-size: 0.85rem;
    }
    
    .month-filter-card {
        padding: 14px 16px;
    }
    
    .employee-salary-main-card {
        padding: 18px 16px;
    }
    
    .monthly-salary-card {
        padding: 16px 16px;
    }
    
    .payroll-notes {
        padding: 12px 16px;
    }
    
    .toggle-switch {
        width: 40px;
        height: 22px;
    }
    
    .toggle-switch .toggle-slider:before {
        height: 16px;
        width: 16px;
    }
    
    .toggle-switch input:checked + .toggle-slider:before {
        transform: translateX(18px);
    }
}

@media (max-width: 360px) {
    .payroll-details-inline {
        grid-template-columns: 1fr 1fr;
        gap: 6px;
    }
    
    .detail-item {
        padding: 8px 10px;
        gap: 8px;
    }
    
    .detail-item .detail-icon {
        width: 28px;
        height: 28px;
        border-radius: 6px;
    }
    
    .detail-item .detail-icon i {
        font-size: 0.65rem;
    }
    
    .detail-item .detail-value {
        font-size: 0.7rem;
    }
    
    .salary-details-grid {
        grid-template-columns: 1fr 1fr;
        gap: 6px;
    }
    
    .salary-detail-item {
        padding: 8px 10px;
    }
     
    .salary-detail-item .detail-value {
        font-size: 0.75rem;
    }
    
    .totals-grid {
        grid-template-columns: 1fr 1fr;
        gap: 6px;
    }
    
    .total-item .total-value {
        font-size: 0.7rem;
    }
    
    .net-card .net-amount {
        font-size: 1.3rem;
    }
    
    .payroll-title {
        font-size: 0.75rem;
    }
    
    .search-toggle-btn {
        font-size: 0.7rem;
        padding: 6px 14px;
    }
}
</style>