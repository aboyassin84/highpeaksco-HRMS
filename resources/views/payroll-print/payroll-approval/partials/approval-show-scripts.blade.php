@php
    $exchangeRate = $exchangeRate ?? ($approval->exchange_rate ?? null);
    $hasExchangeRate = !empty($hasExchangeRate) || (!is_null($exchangeRate) && (float) $exchangeRate > 0);
    $payrollPrintEmployees = collect($snapshots ?? [])->map(function ($snapshot) {
        $mealRow = \App\Support\MealAllowanceAmounts::fromRow($snapshot);
        $mealAllowance = $mealRow['separate'] ? $mealRow['lyd'] : ($snapshot->meal_allowance ?? 0);
        $displayBaseSalary = (float) ($snapshot->original_base_salary > 0
            ? $snapshot->original_base_salary
            : $snapshot->base_salary);

        return [
            'id' => $snapshot->id,
            'name' => $snapshot->employee_name,
            'currency' => $snapshot->currency ?: 'LYD',
            'base_salary' => $displayBaseSalary,
            'total_penalties' => (float) $snapshot->total_penalties,
            'total_bonuses' => (float) $snapshot->total_bonuses,
            'meal_allowance' => (float) $mealAllowance,
            'meal_separate' => (bool) $mealRow['separate'],
            'net_salary' => (float) $snapshot->net_salary,
            'department' => $snapshot->department_name ?? '',
            'is_active' => (bool) $snapshot->is_active,
            'excluded' => (bool) $snapshot->excluded_from_payroll,
            'attendance_days' => $snapshot->attendance_days,
            'absence_days' => (int) ($snapshot->absence_days ?? 0),
        ];
    })->values();
@endphp
<!-- ============================================ -->
<!-- سكربتات Tom Select والفلاتر والطباعة -->
<!-- ============================================ -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function initMultiSelect(selectId, placeholder, iconClass) {
        const selectEl = document.getElementById(selectId);
        if (!selectEl || typeof TomSelect === 'undefined') {
            return;
        }

        new TomSelect(selectEl, {
            plugins: ['remove_button', 'dropdown_input'],
            create: false,
            maxItems: null,
            placeholder: placeholder,
            hideSelected: false,
            closeAfterSelect: false,
            render: {
                option: function(data, escape) {
                    return '<div class="option"><i class="fas ' + iconClass + ' ml-2"></i> ' + escape(data.text) + '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item bg-info text-white rounded-pill px-3 py-1 m-1">' +
                           '<i class="fas ' + iconClass + ' me-1"></i> ' +
                           escape(data.text) +
                           '</div>';
                }
            }
        });
    }

    function getSelectValues(selectEl) {
        const values = [];
        for (let i = 0; i < selectEl.options.length; i++) {
            if (selectEl.options[i].value && !selectEl.options[i].disabled) {
                values.push(selectEl.options[i].value);
            }
        }
        return values;
    }

    function bindSelectAll(buttonId, selectId) {
        document.getElementById(buttonId)?.addEventListener('click', function() {
            const select = document.getElementById(selectId);
            if (!select) {
                return;
            }

            const allValues = getSelectValues(select);
            if (select.tomselect) {
                select.tomselect.setValue(allValues);
            } else {
                for (let i = 0; i < select.options.length; i++) {
                    select.options[i].selected = true;
                }
            }

            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-success');
            setTimeout(() => {
                this.classList.remove('btn-success');
                this.classList.add('btn-outline-primary');
            }, 500);
        });
    }

    function bindClear(buttonId, selectId) {
        document.getElementById(buttonId)?.addEventListener('click', function() {
            const select = document.getElementById(selectId);
            if (!select) {
                return;
            }

            if (select.tomselect) {
                select.tomselect.clear();
            } else {
                for (let i = 0; i < select.options.length; i++) {
                    select.options[i].selected = false;
                }
            }

            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-warning');
            setTimeout(() => {
                this.classList.remove('btn-warning');
                this.classList.add('btn-outline-secondary');
            }, 500);
        });
    }

    initMultiSelect('departmentFilter', '  ', 'fa-building');
    initMultiSelect('nationalityFilter', '   ', 'fa-globe-asia');
    bindSelectAll('selectAllDepartments', 'departmentFilter');
    bindClear('clearDepartments', 'departmentFilter');
    bindSelectAll('selectAllNationalities', 'nationalityFilter');
    bindClear('clearNationalities', 'nationalityFilter');
});

// =============================================
// دالة عرض تفاصيل الموظف
// =============================================
window.printEmployeeReport = function() {
    const el = document.getElementById('printable-report');
    if (!el) {
        alert('لم يتم العثور على محتوى التقرير');
        return;
    }

    const win = window.open('', '_blank', 'width=900,height=700,scrollbars=yes');
    if (!win) {
        alert('الرجاء السماح للنوافذ المنبثقة');
        return;
    }

    const employeeName = el.querySelector('.employee-name')?.textContent?.trim() || 'موظف';
    const styles = document.querySelectorAll('style');
    let stylesHTML = '';
    styles.forEach(s => stylesHTML += s.innerHTML);

    win.document.write(`
        <!DOCTYPE html><html dir="rtl"><head>
        <meta charset="UTF-8"><title>تقرير مرتب الموظف - ${employeeName}</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>${stylesHTML}
            body { background:white !important; margin:0 !important; padding:10mm !important; font-size:10pt !important; -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
            .no-print { display:none !important; }
            #printable-report { padding:15px !important; box-shadow:none !important; border-radius:0 !important; }
            .report-header { margin:-15px -15px 15px -15px !important; padding:12px !important; }
            .modal-header,.modal-footer,.btn,.btn-close { display:none !important; }
            .modal-body { padding:0; background:white; }
            .info-card { background:#f8f9fa !important; }
            .badge-custom,.currency-badge,.exempted-penalties-card,.meal-allowance-card { -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
            .net-salary-hero { -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
            .section-card { box-shadow:none !important; border:1px solid #ddd !important; }
            .table-custom thead th { background:#f0f2f5 !important; }
            .signature-box .line { border-top:1px dotted #000 !important; }
            @page { size:A4; margin:8mm; }
        </style>
        </head><body>${el.innerHTML}</body></html>
    `);
    win.document.close();
    win.onload = () => setTimeout(() => { win.focus(); win.print(); setTimeout(() => win.close(), 1000); }, 500);
};

function executeInlineScripts(container) {
    container.querySelectorAll('script').forEach(oldScript => {
        const newScript = document.createElement('script');
        Array.from(oldScript.attributes).forEach(attr => {
            newScript.setAttribute(attr.name, attr.value);
        });
        newScript.textContent = oldScript.textContent;
        oldScript.parentNode.replaceChild(newScript, oldScript);
    });
}

function showEmployeeDetails(snapshotId) {
    const content = document.getElementById('employeeDetailsContent');
    content.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">جاري التحميل...</span>
            </div>
            <p class="mt-3">جاري تحميل تفاصيل الموظف...</p>
        </div>
    `;
    
    const modal = new bootstrap.Modal(document.getElementById('employeeDetailsModal'));
    modal.show();
    
    fetch('{{ route('payroll.snapshot.details', '__ID__') }}'.replace('__ID__', snapshotId))
        .then(response => {
            if (!response.ok) {
                throw new Error('Network error - Status: ' + response.status);
            }
            return response.text();
        })
        .then(html => {
            content.innerHTML = html;
            executeInlineScripts(content);
        })
        .catch(error => {
            console.error('Error:', error);
            content.innerHTML = 
                '<div class="alert alert-danger text-center">' +
                'حدث خطأ في تحميل البيانات<br>' +
                '<small>' + error.message + '</small>' +
                '</div>';
        });
}
// =============================================
// 🆕 طباعة كل كشوف المرتبات - استخدام بيانات الجدول مباشرة
// =============================================

const payrollPrintEmployees = @json($payrollPrintEmployees);

function collectEmployeeRowsFromTable() {
    const table = document.querySelector('table[id^="employeeTable"]');
    if (!table) {
        return [];
    }

    let rows = [];
    if (window.jQuery && $.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
        rows = $(table).DataTable().rows({ page: 'all' }).nodes().toArray();
    } else {
        rows = Array.from(table.querySelectorAll('tbody tr'));
    }

    const employeeData = [];
    rows.forEach(row => {
        const employeeId = row.getAttribute('data-employee-id');
        const employeeName = row.getAttribute('data-employee-name') || row.querySelector('td:nth-child(2)')?.textContent?.trim() || '';
        if (!employeeId) {
            return;
        }

        const cells = row.querySelectorAll('td');
        const currencyText = cells[3]?.textContent?.trim() || 'LYD';
        const currencyMatch = currencyText.match(/(LYD|USD)/);
        const extractNumber = (text) => {
            const match = String(text || '').match(/([\d,]+\.?\d*)/);
            return match ? parseFloat(match[1].replace(/,/g, '')) : 0;
        };
        const mealSeparate = row.getAttribute('data-meal-separate') === '1';
        const mealLyd = parseFloat(row.getAttribute('data-meal-lyd') || '0');
        const originalBaseFromAttr = parseFloat(row.getAttribute('data-original-base-salary'));
        const attendanceFromAttr = row.getAttribute('data-attendance-days');
        const absenceFromAttr = parseInt(row.getAttribute('data-absence-days') || '0', 10);
        const statusCell = cells[4]?.textContent?.trim() || '';

        employeeData.push({
            id: parseInt(employeeId, 10),
            name: employeeName,
            currency: currencyMatch ? currencyMatch[1] : 'LYD',
            base_salary: !isNaN(originalBaseFromAttr) ? originalBaseFromAttr : extractNumber(cells[5]?.textContent),
            total_penalties: extractNumber(cells[6]?.textContent),
            total_bonuses: extractNumber(cells[7]?.textContent),
            meal_allowance: mealSeparate ? mealLyd : extractNumber(cells[8]?.textContent),
            meal_separate: mealSeparate,
            net_salary: extractNumber(cells[9]?.textContent),
            department: cells[2]?.textContent?.trim() || '',
            is_active: statusCell.includes('نشط'),
            excluded: statusCell.includes('ممنوع'),
            attendance_days: attendanceFromAttr,
            absence_days: isNaN(absenceFromAttr) ? 0 : absenceFromAttr
        });
    });

    return employeeData;
}

function confirmPrintAllPayrolls() {
    const employeeData = payrollPrintEmployees.length ? payrollPrintEmployees : collectEmployeeRowsFromTable();

    if (employeeData.length === 0) {
        alert('⚠️ لا توجد بيانات للموظفين للطباعة');
        return;
    }

    const count = employeeData.length;
    const preview = employeeData.slice(0, 5).map(e => e.name).join(', ') + (employeeData.length > 5 ? '...' : '');

    if (confirm(`📋 سيتم طباعة كشوف مرتبات ${count} موظف\n\n👥 ${preview}\n\n⚠️ سيتم فتح نافذة طباعة واحدة.\n\nهل تريد المتابعة؟`)) {
        printAllEmployeePayrollsFromTableData(employeeData);
    }
}

function printAllEmployeePayrollsFromTableData(employeeData) {
    const button = document.querySelector('button[onclick="confirmPrintAllPayrolls()"]');
    const originalText = button ? button.innerHTML : '';
    if (button) {
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري التحضير للطباعة...';
        button.disabled = true;
    }

    const total = employeeData.length;
    const allPayrollsContent = [];
    const companyName = '{{ config("app.company_name", "شركة القمم العالية القابضة") }}';
    const monthDisplay = '{{ \Carbon\Carbon::parse($approval->month)->translatedFormat("F Y") }}';
    const projectName = '{{ $approval->project->name }}';
    const exchangeRate = '{{ $exchangeRate ?? "" }}';
    const hasExchangeRate = {{ !empty($hasExchangeRate) ? 'true' : 'false' }};

    // جلب الـ Styles
    const styles = document.querySelectorAll('style');
    let stylesHTML = '';
    styles.forEach(function(style) {
        stylesHTML += style.innerHTML;
    });
    
    const links = document.querySelectorAll('link[rel="stylesheet"]');
    let linksHTML = '';
    links.forEach(function(link) {
        linksHTML += `<link rel="stylesheet" href="${link.href}">`;
    });

    // بناء HTML لكل موظف من بيانات الجدول
    employeeData.forEach((data, index) => {
        const payrollHtml = buildBeautifulPayrollHtmlFromData(
            data, 
            index + 1, 
            total, 
            companyName, 
            projectName, 
            monthDisplay, 
            exchangeRate, 
            hasExchangeRate
        );
        allPayrollsContent.push(payrollHtml);
    });

    // طباعة الكل
    mergeAndPrintAllPayrollsFinal(allPayrollsContent, total, stylesHTML, linksHTML);
    
    if (button) {
        button.innerHTML = originalText;
        button.disabled = false;
    }
}

function buildBeautifulPayrollHtmlFromData(data, index, total, companyName, projectName, monthDisplay, exchangeRate, hasExchangeRate) {
    const currency = data.currency || 'LYD';
    const netSalary = data.net_salary || 0;
    const baseSalary = data.base_salary || 0;
    const totalPenalties = data.total_penalties || 0;
    const totalBonuses = data.total_bonuses || 0;
    const mealAllowance = data.meal_allowance || 0;
    const mealSeparate = !!data.meal_separate;
    const department = data.department || '';
    const isExcluded = data.excluded || false;
    const isActive = data.is_active !== undefined ? data.is_active : true;
    const employeeName = data.name || '';
    const attendanceDays = (data.attendance_days === null || data.attendance_days === undefined || data.attendance_days === '')
        ? '-'
        : data.attendance_days;
    const absenceDays = parseInt(data.absence_days || 0, 10);
    
    // حساب بدل الإعاشة بالدينار (للـ USD)
    let mealAllowanceInLYD = 0;
    if (mealSeparate) {
        mealAllowanceInLYD = mealAllowance;
    } else if (currency === 'USD' && hasExchangeRate && exchangeRate) {
        mealAllowanceInLYD = mealAllowance * parseFloat(exchangeRate);
    }
    
    // حساب الصافي بالدينار (للـ USD)
    let netSalaryInLYD = 0;
    if (currency === 'USD' && hasExchangeRate && exchangeRate) {
        netSalaryInLYD = netSalary * parseFloat(exchangeRate);
    }
    
    return `
        <div style="page-break-after: always; break-after: page; margin: 0; padding: 0; background: white; font-family: 'Noto Sans Arabic', Tahoma, sans-serif; direction: rtl;">
            
            <!-- هيدر الموظف -->
            <div style="text-align: center; background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%); color: white; padding: 10px 15px; margin-bottom: 10px;">
                <div style="font-size: 16pt; font-weight: 800;">${employeeName}</div>
                <div style="font-size: 10pt; opacity: 0.8;">(${index} / ${total})</div>
            </div>
            
            <!-- التقرير الكامل -->
            <div id="printable-report" style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                
                <!-- رأس التقرير -->
                <div style="text-align: center; border-bottom: 3px solid #1a237e; padding: 20px; margin: -30px -30px 25px -30px; background: linear-gradient(135deg, #f5f5f5, #e8eaf6); border-radius: 10px 10px 0 0;">
                    <div style="font-size: 1.6rem; font-weight: 900; color: #1a237e; margin: 0;">${companyName}</div>
                    <div style="font-size: 1.1rem; font-weight: 700; color: #0d47a1; margin: 3px 0;">📄 تقرير مرتب الموظف</div>
                    <div style="font-size: 1.4rem; font-weight: 800; color: #1a237e; margin: 5px 0;">${employeeName}</div>
                    <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap; margin-top: 8px; font-size: 0.85rem; color: #555;">
                        <span style="background: white; padding: 3px 15px; border-radius: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);"><strong>الشهر:</strong> ${monthDisplay}</span>
                        <span style="background: white; padding: 3px 15px; border-radius: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);"><strong>المشروع:</strong> ${projectName}</span>
                        <span style="background: white; padding: 3px 15px; border-radius: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);"><strong>القسم:</strong> ${department || '-'}</span>
                    </div>
                </div>
                
                <!-- المعلومات الأساسية -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; margin: 15px 0;">
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 10px 14px; border-right: 4px solid #1a237e;">
                        <div style="font-size: 0.65rem; font-weight: 600; color: #888; text-transform: uppercase;">الحالة</div>
                        <div style="font-size: 0.95rem; font-weight: 700; color: #1a237e; margin-top: 2px;">
                            ${isExcluded ? 
                                '<span style="display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; background: #f44336; color: white;">🚫 ممنوع</span>' :
                                `<span style="display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; background: ${isActive ? '#4caf50' : '#ff9800'}; color: white;">${isActive ? '✅ نشط' : '⚠️ غير نشط'}</span>`
                            }
                        </div>
                    </div>
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 10px 14px; border-right: 4px solid #f9a825;">
                        <div style="font-size: 0.65rem; font-weight: 600; color: #888; text-transform: uppercase;">العملة</div>
                        <div style="font-size: 0.95rem; font-weight: 700; color: #1a237e; margin-top: 2px;">
                            <span style="display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: 0.65rem; font-weight: 700; background: ${currency === 'USD' ? '#00897b' : '#43a047'}; color: white;">${currency}</span>
                        </div>
                    </div>
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 10px 14px; border-right: 4px solid #43a047;">
                        <div style="font-size: 0.65rem; font-weight: 600; color: #888; text-transform: uppercase;">أيام الحضور</div>
                        <div style="font-size: 0.95rem; font-weight: 700; color: #2e7d32; margin-top: 2px;">${attendanceDays}</div>
                    </div>
                    ${absenceDays > 0 ? `
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 10px 14px; border-right: 4px solid #c62828;">
                        <div style="font-size: 0.65rem; font-weight: 600; color: #888; text-transform: uppercase;">أيام الغياب</div>
                        <div style="font-size: 0.95rem; font-weight: 700; color: #c62828; margin-top: 2px;">${absenceDays}</div>
                    </div>
                    ` : ''}
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 10px 14px; border-right: 4px solid #9c27b0;">
                        <div style="font-size: 0.65rem; font-weight: 600; color: #888; text-transform: uppercase;">الراتب الأساسي</div>
                        <div style="font-size: 0.95rem; font-weight: 700; color: #1a237e; margin-top: 2px;">${baseSalary.toFixed(2)} ${currency}</div>
                    </div>
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 10px 14px; border-right: 4px solid #43a047;">
                        <div style="font-size: 0.65rem; font-weight: 600; color: #888; text-transform: uppercase;">🥘 بدل الإعاشة</div>
                        <div style="font-size: 0.95rem; font-weight: 700; color: #2e7d32; margin-top: 2px;">
                            ${mealAllowance > 0 ? 
                                `${mealAllowance.toFixed(2)} ${mealSeparate ? 'LYD' : currency}` +
                                (currency === 'USD' && !mealSeparate && hasExchangeRate && mealAllowanceInLYD > 0 ? 
                                    `<br><small style="font-weight:normal;color:#5d4037;font-size:0.7rem;">(${mealAllowanceInLYD.toFixed(2)} LYD)</small>` : '') :
                                '<span style="color:#999;">—</span>'
                            }
                        </div>
                    </div>
                </div>
                
                <!-- 🏆 المرتب النهائي -->
                <div style="background: linear-gradient(135deg, #fff3e0, #ffcc80); border: 3px solid #ff9800; border-radius: 10px; padding: 10px 5px; text-align: center; margin: 5px 0;">
                    <div style="font-size: 1.1rem; font-weight: 600; color: #5d4037;">
                        <i class="fas fa-crown me-2" style="color: #f9a825;"></i>
                        المرتب النهائي
                    </div>
                    <div style="font-size: 2.2rem; font-weight: 900; color: #e65100; margin: 5px 0; letter-spacing: 1px;">
                        ${netSalary.toFixed(2)} ${currency}
                    </div>
                    ${currency === 'USD' && hasExchangeRate && netSalaryInLYD > 0 ? `
                        <div style="font-size: 0.85rem; color: #795548; margin-top: 5px;">
                            <i class="fas fa-exchange-alt me-1"></i>
                            ${netSalaryInLYD.toFixed(2)} LYD
                            <span style="font-size: 0.75rem; color: #999;">(بسعر صرف ${parseFloat(exchangeRate).toFixed(2)} LYD/USD)</span>
                        </div>
                    ` : ''}
                    ${isExcluded ? `
                        <div style="font-size: 0.85rem; color: #c62828; font-weight: 700; margin-top: 5px;">
                            ⛔ غير مستحق للصرف هذا الشهر
                        </div>
                    ` : ''}
                </div>
                
                <!-- الخصومات -->
                ${totalPenalties > 0 ? `
                <div style="background: white; border-radius: 10px; border: 1px solid #e8eaf6; overflow: hidden; margin: 15px 0;">
                    <div style="padding: 10px 18px; font-weight: 700; font-size: 0.95rem; display: flex; justify-content: space-between; background: #f8f9fa; border-bottom: 2px solid #f44336; color: #b71c1c;">
                        <span><i class="fas fa-minus-circle me-2"></i>الخصومات</span>
                        <span style="background: #e8eaf6; color: #1a237e; padding: 1px 10px; border-radius: 20px; font-size: 0.7rem;">1</span>
                    </div>
                    <div style="padding: 0; overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.8rem;">
                            <thead>
                                <tr>
                                    <th style="background: #f0f2f5; color: #1a237e; font-weight: 700; padding: 8px 10px; text-align: center; font-size: 0.7rem; border-bottom: 2px solid #e8eaf6;">#</th>
                                    <th style="background: #f0f2f5; color: #1a237e; font-weight: 700; padding: 8px 10px; text-align: center; font-size: 0.7rem; border-bottom: 2px solid #e8eaf6;">الاسم</th>
                                    <th style="background: #f0f2f5; color: #1a237e; font-weight: 700; padding: 8px 10px; text-align: center; font-size: 0.7rem; border-bottom: 2px solid #e8eaf6;">القيمة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="padding: 6px 10px; text-align: center; border-bottom: 1px solid #f0f2f5;">1</td>
                                    <td style="padding: 6px 10px; text-align: center; border-bottom: 1px solid #f0f2f5;">خصومات</td>
                                    <td style="padding: 6px 10px; text-align: center; border-bottom: 1px solid #f0f2f5; color: #b71c1c; font-weight: 600;">${totalPenalties.toFixed(2)}</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr style="background: #f5f5f5; font-weight: 700; border-top: 2px solid #e8eaf6;">
                                    <td colspan="2" style="padding: 6px 10px; text-align: center;">الإجمالي</td>
                                    <td style="padding: 6px 10px; text-align: center; color: #b71c1c;">${totalPenalties.toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                ` : ''}
                
                <!-- المكافآت -->
                ${totalBonuses > 0 ? `
                <div style="background: white; border-radius: 10px; border: 1px solid #e8eaf6; overflow: hidden; margin: 15px 0;">
                    <div style="padding: 10px 18px; font-weight: 700; font-size: 0.95rem; display: flex; justify-content: space-between; background: #f8f9fa; border-bottom: 2px solid #4caf50; color: #1b5e20;">
                        <span><i class="fas fa-gift me-2"></i>المكافآت</span>
                        <span style="background: #e8eaf6; color: #1a237e; padding: 1px 10px; border-radius: 20px; font-size: 0.7rem;">1</span>
                    </div>
                    <div style="padding: 0; overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.8rem;">
                            <thead>
                                <tr>
                                    <th style="background: #f0f2f5; color: #1a237e; font-weight: 700; padding: 8px 10px; text-align: center; font-size: 0.7rem; border-bottom: 2px solid #e8eaf6;">#</th>
                                    <th style="background: #f0f2f5; color: #1a237e; font-weight: 700; padding: 8px 10px; text-align: center; font-size: 0.7rem; border-bottom: 2px solid #e8eaf6;">الوصف</th>
                                    <th style="background: #f0f2f5; color: #1a237e; font-weight: 700; padding: 8px 10px; text-align: center; font-size: 0.7rem; border-bottom: 2px solid #e8eaf6;">القيمة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="padding: 6px 10px; text-align: center; border-bottom: 1px solid #f0f2f5;">1</td>
                                    <td style="padding: 6px 10px; text-align: center; border-bottom: 1px solid #f0f2f5;">مكافآت</td>
                                    <td style="padding: 6px 10px; text-align: center; border-bottom: 1px solid #f0f2f5; color: #1b5e20; font-weight: 600;">${totalBonuses.toFixed(2)}</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr style="background: #f5f5f5; font-weight: 700; border-top: 2px solid #e8eaf6;">
                                    <td colspan="2" style="padding: 6px 10px; text-align: center;">الإجمالي</td>
                                    <td style="padding: 6px 10px; text-align: center; color: #1b5e20;">${totalBonuses.toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                ` : ''}
                
                <!-- التوقيعات -->
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 30px; padding-top: 20px; border-top: 2px solid #e8eaf6;">
                    <div style="text-align: center;"><div style="font-weight: 700; font-size: 0.75rem; color: #555; margin-bottom: 6px;">الموظف</div><div style="border-top: 1.5px dotted #888; width: 70%; margin: 0 auto; padding-top: 20px;"></div></div>
                    <div style="text-align: center;"><div style="font-weight: 700; font-size: 0.75rem; color: #555; margin-bottom: 6px;">مدير الشؤون الإدارية</div><div style="border-top: 1.5px dotted #888; width: 70%; margin: 0 auto; padding-top: 20px;"></div></div>
                    <div style="text-align: center;"><div style="font-weight: 700; font-size: 0.75rem; color: #555; margin-bottom: 6px;">مدير الإدارة المالية</div><div style="border-top: 1.5px dotted #888; width: 70%; margin: 0 auto; padding-top: 20px;"></div></div>
                    <div style="text-align: center;"><div style="font-weight: 700; font-size: 0.75rem; color: #555; margin-bottom: 6px;">مدير إدارة المشروعات</div><div style="border-top: 1.5px dotted #888; width: 70%; margin: 0 auto; padding-top: 20px;"></div></div>
                </div>
                
                <!-- تذييل -->
                <div style="margin-top: 20px; padding-top: 12px; border-top: 1px solid #e8eaf6; text-align: center; font-size: 0.7rem; color: #999;">
                    <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                        <span><i class="fas fa-calendar-alt me-1"></i>${new Date().toLocaleString('ar-EG')}</span>
                        <span><i class="fas fa-building me-1"></i>${companyName}</span>
                        <span><i class="fas fa-save me-1"></i>${new Date().toLocaleString('ar-EG')}</span>
                    </div>
                </div>
            </div>
        </div>
    `;
}

function mergeAndPrintAllPayrollsFinal(allContent, total, stylesHTML, linksHTML) {
    const monthName = '{{ \Carbon\Carbon::parse($approval->month)->translatedFormat("F Y") }}';
    const projectName = '{{ $approval->project->name }}';
    const exchangeRateValue = '{{ $exchangeRate ?? "" }}';
    const hasExchangeRateValue = {{ !empty($hasExchangeRate) ? 'true' : 'false' }};
    const companyName = '{{ config("app.company_name", "شركة القمم العالية القابضة") }}';
    
    const combinedHtml = `
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="utf-8">
            <title>كشوف مرتبات الموظفين - ${monthName}</title>
            ${linksHTML}
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <style>
                ${stylesHTML}
                
                body {
                    background: white !important;
                    margin: 0 !important;
                    padding: 8mm !important;
                    font-size: 10pt !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                    font-family: 'Noto Sans Arabic', Tahoma, sans-serif !important;
                    direction: rtl !important;
                }
                
                .no-print { display: none !important; }
                .btn, button:not(.no-print) { display: none !important; }
                
                .badge-custom, .currency-badge, .exempted-penalties-card, .meal-allowance-card,
                .net-salary-hero, .info-card, .table-custom thead th,
                .report-header, .exempted-penalties-card, .meal-allowance-card {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .info-card {
                    background: #f8f9fa !important;
                }
                
                .section-card {
                    box-shadow: none !important;
                    border: 1px solid #ddd !important;
                }
                
                .table-custom thead th {
                    background: #f0f2f5 !important;
                }
                
                .signature-box .line {
                    border-top: 1px dotted #000 !important;
                }
                
                .report-header {
                    background: linear-gradient(135deg, #f5f5f5, #e8eaf6) !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .net-salary-hero {
                    background: linear-gradient(135deg, #fff3e0, #ffcc80) !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .exempted-penalties-card {
                    background: linear-gradient(135deg, #fff5f5, #fdeeee) !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                .meal-allowance-card {
                    background: linear-gradient(135deg, #e8f5e9, #c8e6c9) !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                
                #printable-report {
                    padding: 20px !important;
                    box-shadow: none !important;
                    border-radius: 0 !important;
                    background: white !important;
                }
                
                @page {
                    size: A4;
                    margin: 8mm;
                }
                
                .global-header {
                    text-align: center;
                    background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
                    color: white;
                    padding: 15px;
                    margin-bottom: 20px;
                    border-radius: 8px;
                    page-break-after: avoid;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                .global-header h2 { margin: 5px 0; font-size: 20pt; font-weight: 900; }
                .global-header h4 { margin: 5px 0; font-size: 14pt; opacity: 0.9; }
                .global-header p { margin: 3px 0; font-size: 9pt; opacity: 0.8; }
                
                .info-grid {
                    display: grid !important;
                    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)) !important;
                    gap: 10px !important;
                    margin: 12px 0 !important;
                }
                
                .signature-section {
                    display: grid !important;
                    grid-template-columns: repeat(4, 1fr) !important;
                    gap: 10px !important;
                    margin-top: 25px !important;
                    padding-top: 15px !important;
                }
            </style>
        </head>
        <body>
            <div class="global-header">
                <h2>📄 كشوف مرتبات الموظفين</h2>
                <h4>الشهر: ${monthName}</h4>
                <p>${companyName} | المشروع: ${projectName} | عدد الموظفين: ${total}</p>
                <p>تاريخ الطباعة: ${new Date().toLocaleString('ar-EG')}</p>
                ${hasExchangeRateValue ? `<p>سعر الصرف: ${exchangeRateValue} LYD/USD</p>` : '<p>⚠️ لا يوجد سعر صرف محدد - الدولار يعرض كما هو</p>'}
            </div>

            ${allContent.join('')}

        </body>
        </html>
    `;

    const printWindow = window.open('', '_blank', 'width=1200,height=800,scrollbars=yes');
    if (!printWindow) {
        alert('الرجاء السماح للنوافذ المنبثقة لتتمكن من الطباعة');
        return;
    }
    
    printWindow.document.write(combinedHtml);
    printWindow.document.close();

    printWindow.onload = function() {
        setTimeout(() => {
            printWindow.focus();
            printWindow.print();
            setTimeout(() => {
                printWindow.close();
            }, 1500);
        }, 1000);
    };
}
</script>