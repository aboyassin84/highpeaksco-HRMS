{{-- resources/views/scaffolds/report.blade.php --}}
@extends('layouts.app')

@section('title', 'تقرير الأرصدة')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📊 تقرير أرصدة السقالات والجكات</h5>
            <div>
                <a href="{{ route('scaffolds.index') }}" class="btn btn-light btn-sm">🔙 رجوع</a>
                <button onclick="window.printReport()" class="btn btn-success btn-sm">🖨️ طباعة</button>
            </div>
        </div>
        
        <div class="card-body">
            {{-- فلتر المشاريع --}}
            <div class="row mb-4">
                <div class="col-md-12">
                    <label class="form-label fw-bold">
                        <i class="fas fa-building me-1"></i> اختر المشاريع (التي لها رصيد فقط)
                    </label>
                    <select id="projectFilter" class="form-select" multiple placeholder="اختر المشاريع...">
                        @forelse($projectsWithBalance as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @empty
                            <option disabled>لا توجد مشاريع بها أرصدة</option>
                        @endforelse
                    </select>
                    @if($projectsWithBalance->count() == 0)
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            لا توجد مشاريع بها أرصدة حالياً
                        </div>
                    @endif
                </div>
            </div>

            {{-- الإحصائيات --}}
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="stat-card primary">
                        <div class="stat-number" id="totalProjects">0</div>
                        <div class="stat-label">عدد المشاريع</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card warning">
                        <div class="stat-number" id="totalScaffolds">0</div>
                        <div class="stat-label">إجمالي السقالات</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card info">
                        <div class="stat-number" id="totalJacks">0</div>
                        <div class="stat-label">إجمالي الجكات</div>
                    </div>
                </div>
            </div>

            {{-- مربعات إجماليات الأصناف --}}
            <div class="mb-4" id="summaryCardsContainer" style="display: none;">
                <div class="card border-0 shadow-sm">
                    <div class="card-header" style="background: linear-gradient(135deg, #e74c3c, #c0392b); color: white;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <h6 class="mb-0">📦 إجماليات الأصناف</h6>
                            <div id="selectedProjectsNames" class="small" style="background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; font-size: 11px;">
                                <i class="fas fa-building me-1"></i>
                                <span id="projectsNamesList">-</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="padding-top: 20px !important;">
                        <div class="row" id="summaryCardsRow">
                            {{-- سيتم إضافة المربعات هنا --}}
                        </div>
                    </div>
                </div>
            </div>

            {{-- التقرير التفصيلي --}}
            <div id="reportContent"></div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<style>
.ts-control {
    border-radius: 10px !important;
    border: 1px solid #ced4da !important;
    padding: 8px 12px !important;
    min-height: 45px !important;
}
.ts-dropdown {
    border-radius: 10px !important;
    z-index: 9999 !important;
}
.ts-wrapper.multi .ts-control [data-value] {
    background: #007bff !important;
    border-radius: 20px !important;
    padding: 2px 8px !important;
    font-size: 12px !important;
}

.stat-card {
    border-radius: 12px;
    padding: 12px 10px;
    color: white;
    text-align: center;
    height: 100%;
    transition: transform 0.2s;
}
.stat-card.primary { background: linear-gradient(135deg, #667eea, #764ba2); }
.stat-card.warning { background: linear-gradient(135deg, #f093fb, #f5576c); }
.stat-card.info { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.stat-number { font-size: 26px; font-weight: bold; margin: 4px 0; }
.stat-label { font-size: 12px; opacity: 0.95; }

.project-card {
    margin-bottom: 20px;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    overflow: hidden;
    background: white;
}

.project-header {
    color: white;
    padding: 12px 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.project-header h6 { margin: 0; font-size: 16px; font-weight: bold; }
.project-total {
    background: rgba(255,255,255,0.25);
    padding: 5px 12px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: bold;
}

.table-custom {
    width: 100%;
    margin: 0;
    font-size: 13px;
}
.table-custom th {
    background: #f8f9fa;
    padding: 10px;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    font-size: 13px;
}
.table-custom td {
    padding: 8px 10px;
    border-bottom: 1px solid #e9ecef;
}
.badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
}
.bg-primary { background: #007bff; color: white; }
.bg-info { background: #17a2b8; color: white; }

#selectedProjectsNames {
    max-width: 60%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
@media (max-width: 768px) {
    #selectedProjectsNames {
        max-width: 100%;
        margin-top: 8px;
        white-space: normal;
    }
    .card-header .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
    }
}

/* تنسيق مربعات الأصناف */
.item-card {
    transition: transform 0.2s;
    cursor: pointer;
}
.item-card:hover {
    transform: translateY(-5px);
}
.summary-card {
    border-radius: 10px;
    padding: 12px 8px;
    text-align: center;
    height: 100%;
}
.summary-card .item-name {
    font-size: 13px;
    font-weight: bold;
    margin: 5px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.summary-card .item-quantity {
    font-size: 22px;
    font-weight: bold;
}
.summary-card .item-type {
    font-size: 11px;
    opacity: 0.9;
}

/* تنسيق الطباعة */
@media print {
    @page {
        size: A4;
        margin: 0.5cm;
    }
    
    body {
        margin: 0;
        padding: 0;
        background: white;
    }
    
    .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .card-header, .card-body {
        padding: 0 !important;
        margin: 0 !important;
    }
    
    .card-header .btn, 
    .card-header a,
    .btn,
    .ts-wrapper,
    label,
    small,
    #projectFilter {
        display: none !important;
    }
    
    .stat-card {
        padding: 6px 3px !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .stat-number { font-size: 16px !important; }
    .stat-label { font-size: 9px !important; }
    
    .card-header {
        background: linear-gradient(135deg, #e74c3c, #c0392b) !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        padding: 6px 10px !important;
    }
    
    #selectedProjectsNames {
        background: rgba(255,255,255,0.2) !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        font-size: 9px !important;
        padding: 2px 8px !important;
    }
    
    .row {
        display: flex;
        flex-wrap: wrap;
        margin: -5px !important;
    }
    .col-md-4 {
        width: 33.333%;
        padding: 5px !important;
    }
    .summary-card {
        padding: 6px 4px !important;
        border-radius: 6px !important;
    }
    .summary-card .item-name {
        font-size: 9px !important;
        margin: 3px 0 !important;
    }
    .summary-card .item-quantity {
        font-size: 14px !important;
    }
    .summary-card .item-type {
        font-size: 8px !important;
    }
    
    .project-card {
        break-inside: avoid;
        margin-bottom: 10px !important;
    }
    .project-header {
        padding: 6px 10px !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .project-header h6 { font-size: 11px !important; }
    .project-total { font-size: 9px !important; padding: 2px 8px !important; }
    
    table { font-size: 9px !important; }
    th, td { padding: 4px 6px !important; }
    .badge { font-size: 8px !important; padding: 2px 5px !important; }
    
    .print-header {
        display: flex !important;
        margin-bottom: 10px !important;
        padding-bottom: 5px !important;
    }
    .print-logo { max-width: 40px !important; }
    .print-title { font-size: 11px !important; }
    .print-date { font-size: 8px !important; }
    .print-stats { margin: 10px 0 !important; gap: 6px !important; }
    .print-stat-card { padding: 5px 3px !important; }
    .print-stat-number { font-size: 14px !important; }
    .print-stat-label { font-size: 8px !important; }
    .footer { font-size: 7px !important; margin-top: 10px !important; padding-top: 5px !important; }
    
    #summaryCardsContainer { display: block !important; margin-bottom: 10px !important; }
    .item-card:hover { transform: none !important; }
}
</style>

<script>
const reportData = @json($reportData);
const projects = @json($projectsWithBalance);
let allData = {};
let tomSelectInstance = null;

// ألوان مختلفة لهيدر المشاريع (الألوان القديمة)
const headerColors = [
    'linear-gradient(135deg, #667eea, #764ba2)', // بنفسجي
    'linear-gradient(135deg, #f093fb, #f5576c)', // وردي
    'linear-gradient(135deg, #4facfe, #00f2fe)', // أزرق
    'linear-gradient(135deg, #43e97b, #38f9d7)', // أخضر
    'linear-gradient(135deg, #fa709a, #fee140)', // برتقالي
    'linear-gradient(135deg, #a18cd1, #fbc2eb)', // لافندر
    'linear-gradient(135deg, #ff9a9e, #fecfef)', // وردي فاتح
    'linear-gradient(135deg, #ffecd2, #fcb69f)', // خوخي
    'linear-gradient(135deg, #a6c1ee, #fbc2eb)', // أزرق فاتح
    'linear-gradient(135deg, #fbc2eb, #a6c1ee)'  // وردي-أزرق
];

function formatNumber(num) {
    if (num === undefined || num === null) return '0';
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function updateSelectedProjectsNames(selectedProjectIds, allProjectsData) {
    const projectsListSpan = document.getElementById('projectsNamesList');
    if (!projectsListSpan) return;
    
    if (!selectedProjectIds || selectedProjectIds.length === 0) {
        projectsListSpan.innerHTML = 'جميع المشاريع';
        return;
    }
    
    const selectedNames = [];
    selectedProjectIds.forEach(id => {
        const project = allProjectsData.find(p => p.id == id);
        if (project) {
            selectedNames.push(project.name);
        } else if (allData[id] && allData[id].project) {
            selectedNames.push(allData[id].project.name);
        }
    });
    
    if (selectedNames.length === 0) {
        projectsListSpan.innerHTML = 'جميع المشاريع';
    } else if (selectedNames.length === 1) {
        projectsListSpan.innerHTML = selectedNames[0];
    } else {
        projectsListSpan.innerHTML = selectedNames.join(' - ');
    }
}

function prepareData(data) {
    let prepared = {};
    for (let projectId in data) {
        let project = data[projectId];
        prepared[projectId] = {
            project: project.project,
            total: project.total,
            items: project.items.map(item => ({
                scaffold: {
                    id: item.scaffold.id,
                    name: item.scaffold.name,
                    category: item.scaffold.category,
                    description: item.scaffold.description,
                    is_scaffold: item.scaffold.category === 'scaffold'
                },
                quantity: parseInt(item.quantity) || 0
            }))
        };
    }
    return prepared;
}

function displaySummaryCards(data, selectedProjectIds = null) {
    let summaryItems = {};
    let projectsList = Object.values(data);
    
    projectsList.forEach(project => {
        project.items.forEach(item => {
            const scaffoldId = item.scaffold.id;
            if (!summaryItems[scaffoldId]) {
                summaryItems[scaffoldId] = {
                    scaffold: item.scaffold,
                    totalQuantity: 0
                };
            }
            summaryItems[scaffoldId].totalQuantity += item.quantity;
        });
    });
    
    let summaryArray = Object.values(summaryItems);
    let scaffolds = summaryArray.filter(item => item.scaffold.is_scaffold);
    let jacks = summaryArray.filter(item => !item.scaffold.is_scaffold);
    let sortedSummary = [...scaffolds, ...jacks];
    
    const container = document.getElementById('summaryCardsContainer');
    const cardsRow = document.getElementById('summaryCardsRow');
    
    if (sortedSummary.length === 0) {
        container.style.display = 'none';
        return;
    }
    
    container.style.display = 'block';
    cardsRow.innerHTML = '';
    
    sortedSummary.forEach((item) => {
        let typeText = item.scaffold.is_scaffold ? 'سقالة' : 'جاكة';
        let bgGradient = item.scaffold.is_scaffold 
            ? 'linear-gradient(135deg, #667eea, #764ba2)' 
            : 'linear-gradient(135deg, #f093fb, #f5576c)';
        
        const card = document.createElement('div');
        card.className = 'col-md-4 col-sm-6 mb-3';
        card.innerHTML = `
            <div class="summary-card item-card" style="background: ${bgGradient}; color: white;">
                <div class="item-type">${typeText}</div>
                <div class="item-name" title="${item.scaffold.name}">${item.scaffold.name}</div>
                <div class="item-quantity">${formatNumber(item.totalQuantity)}</div>
                <div style="font-size: 10px; opacity: 0.7;">قطعة</div>
                ${item.scaffold.description ? `<div style="font-size: 10px; opacity: 0.6; margin-top: 5px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 3px;">${item.scaffold.description.substring(0, 25)}${item.scaffold.description.length > 25 ? '...' : ''}</div>` : ''}
            </div>
        `;
        cardsRow.appendChild(card);
    });
    
    if (selectedProjectIds) {
        updateSelectedProjectsNames(selectedProjectIds, projects);
    } else {
        const allProjectIds = Object.keys(data);
        updateSelectedProjectsNames(allProjectIds, projects);
    }
}

function updateStats(data) {
    let projectsList = Object.values(data);
    let totalScaffolds = 0;
    let totalJacks = 0;
    let projectCount = projectsList.length;
    
    projectsList.forEach(project => {
        project.items.forEach(item => {
            if (item.scaffold.is_scaffold) {
                totalScaffolds += item.quantity;
            } else {
                totalJacks += item.quantity;
            }
        });
    });
    
    document.getElementById('totalProjects').innerText = formatNumber(projectCount);
    document.getElementById('totalScaffolds').innerText = formatNumber(totalScaffolds);
    document.getElementById('totalJacks').innerText = formatNumber(totalJacks);
}

function displayReport(data, selectedProjectIds = null) {
    let projectsList = Object.values(data);
    updateStats(data);
    displaySummaryCards(data, selectedProjectIds);
    
    if (projectsList.length === 0) {
        document.getElementById('reportContent').innerHTML = `
            <div class="text-center py-5">
                <div class="fs-1">📭</div>
                <p class="text-muted">لا توجد بيانات للمشاريع المختارة</p>
            </div>
        `;
        return;
    }
    
    let reportHtml = '';
    projectsList.forEach((project, index) => {
        const colorIndex = index % headerColors.length;
        const headerColor = headerColors[colorIndex];
        
        reportHtml += `
            <div class="project-card">
                <div class="project-header" style="background: ${headerColor};">
                    <h6 class="mb-0">🏢 ${project.project.name}</h6>
                    <span class="project-total">الإجمالي: ${formatNumber(project.total)} قطعة</span>
                </div>
                <div style="padding: 12px;">
                    <table class="table-custom">
                        <thead>
                            <tr><th class="text-center" width="5%">#</th><th class="text-center" width="10%">النوع</th><th class="text-center" width="35%">الاسم</th><th class="text-center" width="10%">الكمية</th><th class="text-center" width="40%">الوصف</th></tr>
                        </thead>
                        <tbody>
        `;
        
        project.items.forEach((item, idx) => {
            let typeText = item.scaffold.is_scaffold ? 'سقالة' : 'جاكة';
            let typeClass = item.scaffold.is_scaffold ? 'primary' : 'info';
            reportHtml += `<tr><td class="text-center">${idx + 1}</td><td class="text-center"><span class="badge bg-${typeClass}">${typeText}</span></td><td>${item.scaffold.name}</td><td class="text-center"><strong>${formatNumber(item.quantity)}</strong></td><td>${item.scaffold.description || '-'}</td></tr>`;
        });
        
        reportHtml += `
                        </tbody>
                        <tfoot style="background: #f8f9fa;"><tr><td colspan="3" class="fw-bold">الإجمالي:</td><td class="text-center fw-bold">${formatNumber(project.total)}</td><td></td></tr></tfoot>
                    </table>
                </div>
            </div>
        `;
    });
    
    document.getElementById('reportContent').innerHTML = reportHtml;
}

function initTomSelect() {
    const selectElement = document.getElementById('projectFilter');
    if (!selectElement) return;
    
    if (tomSelectInstance && tomSelectInstance.destroy) {
        tomSelectInstance.destroy();
    }
    
    tomSelectInstance = new TomSelect(selectElement, {
        plugins: ['remove_button', 'dropdown_input'],
        maxItems: null,
        placeholder: 'اختر المشاريع...',
        closeAfterSelect: false,
        create: false,
        persist: false,
        sortField: 'text'
    });
    
    const allValues = [];
    document.querySelectorAll('#projectFilter option').forEach(option => {
        if (option.value && option.value !== '') {
            allValues.push(option.value);
        }
    });
    if (allValues.length > 0) {
        tomSelectInstance.setValue(allValues);
    }
    
    tomSelectInstance.on('change', function(values) {
        if (!values || values.length === 0) {
            displayReport(allData, []);
        } else {
            const filtered = {};
            values.forEach(projectId => {
                if (allData[projectId]) {
                    filtered[projectId] = allData[projectId];
                }
            });
            displayReport(filtered, values);
        }
    });
}

window.printReport = function() {
    const printContent = document.getElementById('reportContent').innerHTML;
    const summaryCardsHTML = document.getElementById('summaryCardsContainer').innerHTML;
    const totalProjects = document.getElementById('totalProjects').innerText;
    const totalScaffolds = document.getElementById('totalScaffolds').innerText;
    const totalJacks = document.getElementById('totalJacks').innerText;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>تقرير الأرصدة</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Segoe UI', Tahoma, sans-serif; padding: 10px; font-size: 11px; }
                .print-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 1px solid #333; }
                .print-logo { max-width: 45px; }
                .print-title { font-size: 12px; font-weight: bold; text-align: center; }
                .print-date { font-size: 9px; color: #666; text-align: center; }
                .print-stats { display: flex; justify-content: space-between; margin: 10px 0; gap: 8px; }
                .print-stat-card { flex: 1; text-align: center; padding: 5px; border-radius: 8px; }
                .print-stat-card.primary { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
                .print-stat-card.warning { background: linear-gradient(135deg, #f093fb, #f5576c); color: white; }
                .print-stat-card.info { background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; }
                .print-stat-number { font-size: 16px; font-weight: bold; }
                .print-stat-label { font-size: 9px; opacity: 0.95; }
                .summary-cards-container { margin-bottom: 15px; border: 1px solid #ddd; border-radius: 6px; overflow: hidden; }
                .summary-header { background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; padding: 5px 10px; font-size: 11px; font-weight: bold; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                .row { display: flex; flex-wrap: wrap; margin: -5px; }
                .col-md-4 { width: 33.333%; padding: 5px; box-sizing: border-box; }
                .summary-card { padding: 6px 4px; border-radius: 6px; text-align: center; color: white; height: 100%; }
                .summary-card .item-type { font-size: 8px; opacity: 0.9; }
                .summary-card .item-name { font-size: 9px; font-weight: bold; margin: 3px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
                .summary-card .item-quantity { font-size: 14px; font-weight: bold; }
                .project-card { margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; break-inside: avoid; }
                .project-header { padding: 6px 10px; display: flex; justify-content: space-between; font-size: 10px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                .project-total { background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 12px; }
                table { width: 100%; border-collapse: collapse; font-size: 9px; }
                th, td { border: 1px solid #ddd; padding: 4px; text-align: center; }
                th { background: #f5f5f5; }
                .badge { padding: 1px 4px; border-radius: 8px; font-size: 8px; }
                .bg-primary { background: #007bff; color: white; }
                .bg-info { background: #17a2b8; color: white; }
                .footer { margin-top: 10px; text-align: center; font-size: 8px; color: #999; border-top: 1px solid #ddd; padding-top: 5px; }
                .text-center { text-align: center; }
                .fw-bold { font-weight: bold; }
                @media (max-width: 600px) { .col-md-4 { width: 50%; } }
            </style>
        </head>
        <body>
            <div class="print-header">
                <div><img src="{{ asset('/img/logoo.jpg') }}" class="print-logo" onerror="this.style.display='none'"></div>
                <div><div class="print-title">{{ config('app.company_name', 'الشركة') }}</div><div class="print-date">تقرير أرصدة السقالات والجكات - {{ now()->format('Y-m-d') }}</div></div>
                <div style="width:45px;"></div>
            </div>
            <div class="print-stats">
                <div class="print-stat-card primary"><div class="print-stat-label">عدد المشاريع</div><div class="print-stat-number">${totalProjects}</div></div>
                <div class="print-stat-card warning"><div class="print-stat-label">إجمالي السقالات</div><div class="print-stat-number">${totalScaffolds}</div></div>
                <div class="print-stat-card info"><div class="print-stat-label">إجمالي الجكات</div><div class="print-stat-number">${totalJacks}</div></div>
            </div>
            <div class="summary-cards-container">
                <div class="summary-header">📦 إجماليات الأصناف</div>
                ${summaryCardsHTML}
            </div>
            ${printContent}
            <div class="footer">هذا التقرير معتمد من إدارة الشركة</div>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.onload = function() { printWindow.print(); printWindow.onafterprint = function() { printWindow.close(); }; setTimeout(function() { printWindow.close(); }, 1000); };
};

document.addEventListener('DOMContentLoaded', function() {
    allData = prepareData(reportData);
    displayReport(allData);
    initTomSelect();
});
</script>
@endsection