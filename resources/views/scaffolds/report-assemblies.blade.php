{{-- resources/views/scaffolds/report-assemblies.blade.php --}}
@extends('layouts.app')

@section('title', 'تقرير الأرصدة - مع الأصناف المركبة')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📊 تقرير أرصدة السقالات والجكات (مع الأصناف المركبة)</h5>
            <div>
                <a href="{{ route('scaffolds.assemblies.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-cubes me-1"></i> التركيبات
                </a>
                <a href="{{ route('scaffolds.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-tools me-1"></i> الأصناف
                </a>
                <button onclick="printReport()" class="btn btn-success btn-sm">
                    <i class="fas fa-print me-1"></i> طباعة
                </button>
            </div>
        </div>
        
        <div class="card-body">
            {{-- فلتر المشاريع --}}
            <div class="row mb-4">
                <div class="col-md-12">
                    <label class="form-label fw-bold">
                        <i class="fas fa-building me-1"></i> اختر المشاريع
                    </label>
                    <select id="projectFilter" class="form-select" multiple placeholder="اختر المشاريع...">
                        @forelse($reportData as $project)
                            <option value="{{ $project['project']->id }}" selected>{{ $project['project']->name }}</option>
                        @empty
                            <option disabled>لا توجد مشاريع بها أرصدة</option>
                        @endforelse
                    </select>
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
                
            </div>

            {{-- محتوى التقرير --}}
            <div id="reportContent">
{{-- resources/views/scaffolds/assemblies/_report_content.blade.php --}}
{{-- resources/views/scaffolds/assemblies/_report_content.blade.php --}}
@foreach($reportData as $projectId => $projectData)
    <div class="project-card mb-4" data-project-id="{{ $projectId }}">
        <div class="project-header" style="background: linear-gradient(135deg, #2c3e50, #3498db); color: white; padding: 15px 20px; border-radius: 12px 12px 0 0;">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h4 class="mb-0">
                    <i class="fas fa-building me-2"></i> {{ $projectData['project']->name }}
                </h4>
            </div>
        </div>
        
        <div class="p-4" style="background: #f8f9fa;">
            {{-- الأصناف المركبة --}}
            @if(isset($assembliesReport[$projectId]) && count($assembliesReport[$projectId]) > 0)
                <div class="assemblies-section mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success p-2 rounded-circle me-2">
                            <i class="fas fa-cubes text-white"></i>
                        </div>
                        <h5 class="mb-0 text-success">الأصناف المركبة (التي يمكن تكوينها)</h5>
                    </div>
                    
                    @foreach($assembliesReport[$projectId] as $assemblyId => $assemblyInfo)
                        <div class="card mb-3 border-success shadow-sm">
                            <div class="card-header bg-success text-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong><i class="fas fa-cube me-2"></i> {{ $assemblyInfo['assembly']->name }}</strong>
                                    <span class="badge bg-light text-success fs-6">✅ يمكن تكوين: {{ number_format($assemblyInfo['possible_count']) }} مربع</span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-bordered table-sm mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>المكون</th>
                                            <th class="text-center">المطلوب</th>
                                            <th class="text-center">المتوفر</th>
                                            <th class="text-center">المستخدم</th>
                                            <th class="text-center">المتبقي</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($assemblyInfo['components'] as $comp)
                                            @php 
                                                $used = $assemblyInfo['possible_count'] * $comp['required']; 
                                                $remaining = $comp['available'] - $used; 
                                            @endphp
                                            <tr>
                                                <td><strong>{{ $comp['name'] }}</strong></td>
                                                <td class="text-center">{{ number_format($comp['required']) }} 📦</td>
                                                <td class="text-center">{{ number_format($comp['available']) }}</td>
                                                <td class="text-center text-warning fw-bold">{{ number_format($used) }}</td>
                                                <td class="text-center {{ $remaining > 0 ? 'text-success fw-bold' : 'text-danger' }}">
                                                    {{ number_format($remaining) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            
            {{-- ✅ الأصناف الأساسية - فقط الأصناف الغير داخلة في التركيبات --}}
            <div class="components-section">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-secondary p-2 rounded-circle me-2">
                        <i class="fas fa-list text-white"></i>
                    </div>
                    <h5 class="mb-0 text-secondary">الأصناف الأخرى (الغير داخلة في التركيبات)</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">#</th>
                                <th width="10%">النوع</th>
                                <th width="55%">الاسم / الوصف</th>
                                <th width="30%" class="text-center">الرصيد المتبقي</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $counter = 1; 
                                
                                // ✅ جمع IDs المكونات الداخلة في التركيبات
                                $componentIds = [];
                                if(isset($assembliesReport[$projectId])) {
                                    foreach($assembliesReport[$projectId] as $assemblyInfo) {
                                        foreach($assemblyInfo['components'] as $comp) {
                                            $componentIds[] = $comp['id'];
                                        }
                                    }
                                }
                            @endphp
                            
                            @foreach($projectData['items'] as $item)
                                @php 
                                    $remainingQty = $item['remaining'] ?? $item['quantity']; 
                                    $itemId = $item['scaffold_id'] ?? $item['scaffold']->id;
                                @endphp
                                
                                {{-- ✅ عرض فقط الأصناف التي ليست داخلة في التركيبات ولديها رصيد --}}
                                @if($remainingQty > 0 && !in_array($itemId, $componentIds))
                                    <tr>
                                        <td class="text-center">{{ $counter++ }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $item['scaffold']->isScaffold() ? 'bg-primary' : 'bg-info' }}">
                                                {{ $item['scaffold']->isScaffold() ? 'سقالة' : 'جاكة' }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ $item['scaffold']->name }}</strong>
                                            @if($item['scaffold']->description)
                                                <br><small class="text-muted">{{ Str::limit($item['scaffold']->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-bold text-success">
                                                {{ number_format($remainingQty) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                        <tfoot class="table-secondary">
                            <tr>
                                <td colspan="3" class="fw-bold text-end">الإجمالي المتبقي: </td>
                                <td class="fw-bold h5">{{ number_format($projectData['total']) }} قطعة</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endforeach
</div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<script>
let tomSelectInstance = null;
let allReportData = @json($reportData);
let allAssembliesReport = @json($assembliesReport);

function updateStats(visibleProjects) {
    let totalScaffolds = 0;
    let totalAssemblies = 0;
    
    visibleProjects.forEach(projectId => {
        const projectData = allReportData[projectId];
        if (projectData) {
            // حساب إجمالي السقالات المتبقية
            Object.values(projectData.items).forEach(item => {
                totalScaffolds += item.remaining;
            });
        }
        
        const assembliesData = allAssembliesReport[projectId];
        if (assembliesData) {
            Object.values(assembliesData).forEach(assembly => {
                totalAssemblies += assembly.possible_count;
            });
        }
    });
    
    // ✅ تحقق من وجود العناصر قبل محاولة تعديلها
    const totalProjectsEl = document.getElementById('totalProjects');
    const totalScaffoldsEl = document.getElementById('totalScaffolds');
    const totalAssembliesEl = document.getElementById('totalAssemblies');
    
    if (totalProjectsEl) totalProjectsEl.innerText = visibleProjects.length;
    if (totalScaffoldsEl) totalScaffoldsEl.innerText = totalScaffolds.toLocaleString();
    if (totalAssembliesEl) totalAssembliesEl.innerText = totalAssemblies.toLocaleString();
}
function filterReport(selectedProjectIds) {
    const container = document.getElementById('reportContent');
    let html = '';
    
    selectedProjectIds.forEach(projectId => {
        const projectData = allReportData[projectId];
        const assembliesData = allAssembliesReport[projectId];
        
        if (projectData) {
            html += generateProjectHTML(projectData, assembliesData);
        }
    });
    
    if (html === '') {
        html = '<div class="alert alert-warning text-center py-5">لا توجد مشاريع مختارة</div>';
    }
    
    container.innerHTML = html;
    updateStats(selectedProjectIds);
}

function generateProjectHTML(projectData, assembliesData) {
    let html = `
        <div class="project-card mb-4">
            <div class="project-header" style="background: linear-gradient(135deg, #2c3e50, #3498db); color: white; padding: 15px 20px; border-radius: 12px 12px 0 0;">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h4 class="mb-0">
                        <i class="fas fa-building me-2"></i> ${projectData.project.name}
                    </h4>
                </div>
            </div>
            
            <div class="p-4" style="background: #f8f9fa;">
    `;
    
    // الأصناف المركبة
    if (assembliesData && Object.keys(assembliesData).length > 0) {
        html += `
            <div class="assemblies-section mb-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success p-2 rounded-circle me-2">
                        <i class="fas fa-cubes text-white"></i>
                    </div>
                    <h5 class="mb-0 text-success">الأصناف المركبة (التي يمكن تكوينها)</h5>
                </div>
        `;
        
        for (const [assemblyId, assemblyInfo] of Object.entries(assembliesData)) {
            html += `
                <div class="card mb-3 border-success shadow-sm">
                    <div class="card-header bg-success text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong><i class="fas fa-cube me-2"></i> ${assemblyInfo.assembly.name}</strong>
                            <span class="badge bg-light text-success fs-6">✅ يمكن تكوين: ${Number(assemblyInfo.possible_count).toLocaleString()} مربع</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-sm mb-0" style="border-collapse: collapse;">
                            <thead class="table-light">
                                <tr><th style="border: 1px solid #dee2e6; padding: 8px;">المكون</th><th style="border: 1px solid #dee2e6; padding: 8px;" class="text-center">المطلوب</th><th style="border: 1px solid #dee2e6; padding: 8px;" class="text-center">المتوفر</th><th style="border: 1px solid #dee2e6; padding: 8px;" class="text-center">المستخدم</th><th style="border: 1px solid #dee2e6; padding: 8px;" class="text-center">المتبقي</th></tr>
                            </thead>
                            <tbody>
            `;
            for (const comp of assemblyInfo.components) {
                const used = assemblyInfo.possible_count * comp.required;
                const remaining = comp.available - used;
                html += `
                    <tr>
                        <td style="border: 1px solid #dee2e6; padding: 8px;"><strong>${comp.name}</strong></td>
                        <td style="border: 1px solid #dee2e6; padding: 8px;" class="text-center">${Number(comp.required).toLocaleString()} 📦</td>
                        <td style="border: 1px solid #dee2e6; padding: 8px;" class="text-center">${Number(comp.available).toLocaleString()}</td>
                        <td style="border: 1px solid #dee2e6; padding: 8px;" class="text-center text-warning fw-bold">${Number(used).toLocaleString()}</td>
                        <td style="border: 1px solid #dee2e6; padding: 8px;" class="text-center ${remaining > 0 ? 'text-success fw-bold' : 'text-danger'}">${Number(remaining).toLocaleString()}</td>
                    </tr>
                `;
            }
            html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        }
        html += `</div>`;
    }
    
    // ✅ جمع IDs المكونات الداخلة في التركيبات
    let componentIds = [];
    if (assembliesData) {
        for (const [assemblyId, assemblyInfo] of Object.entries(assembliesData)) {
            for (const comp of assemblyInfo.components) {
                componentIds.push(comp.id);
            }
        }
    }
    
    // ✅ الأصناف الأخرى (الغير داخلة في التركيبات)
    html += `
        <div class="components-section">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-secondary p-2 rounded-circle me-2">
                    <i class="fas fa-list text-white"></i>
                </div>
                <h5 class="mb-0 text-secondary">الأصناف الأخرى (الغير داخلة في التركيبات)</h5>
            </div>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover" style="border-collapse: collapse; width: 100%;">
                    <thead class="table-dark">
                        <tr>
                            <th style="border: 1px solid #dee2e6; padding: 8px;" width="5%">#</th>
                            <th style="border: 1px solid #dee2e6; padding: 8px;" width="10%">النوع</th>
                            <th style="border: 1px solid #dee2e6; padding: 8px;" width="55%">الاسم / الوصف</th>
                            <th style="border: 1px solid #dee2e6; padding: 8px;" width="30%" class="text-center">الرصيد المتبقي</th>
                        </tr>
                    </thead>
                    <tbody>
    `;
    
    let counter = 1;
    for (const [itemId, item] of Object.entries(projectData.items)) {
        const remainingQty = item.remaining || item.quantity;
        const itemIdNum = parseInt(itemId);
        
        // ✅ عرض فقط الأصناف التي ليست داخلة في التركيبات ولديها رصيد
        if (remainingQty > 0 && !componentIds.includes(itemIdNum)) {
            html += `
                <tr>
                    <td style="border: 1px solid #dee2e6; padding: 8px;" class="text-center">${counter++}</td>
                    <td style="border: 1px solid #dee2e6; padding: 8px;" class="text-center">
                        <span class="badge ${item.scaffold.is_scaffold ? 'bg-primary' : 'bg-info'}">${item.scaffold.is_scaffold ? 'سقالة' : 'جاكة'}</span>
                    </td>
                    <td style="border: 1px solid #dee2e6; padding: 8px;">
                        <strong>${item.scaffold.name}</strong>
                        ${item.scaffold.description ? `<br><small class="text-muted">${item.scaffold.description.substring(0, 50)}</small>` : ''}
                    </td>
                    <td style="border: 1px solid #dee2e6; padding: 8px;" class="text-center">
                        <span class="fw-bold text-success">${Number(remainingQty).toLocaleString()}</span>
                    </td>
                </tr>
            `;
        }
    }
    
    html += `
                    </tbody>
                    <tfoot class="table-secondary">
                        <tr>
                            <td colspan="3" style="border: 1px solid #dee2e6; padding: 8px;" class="fw-bold text-end">الإجمالي المتبقي: </td>
                            <td style="border: 1px solid #dee2e6; padding: 8px;" class="fw-bold h5">${Number(projectData.total).toLocaleString()} قطعة</td>
                        </tr>
                    </tfoot> 
                </table>
            </div>
        </div>
    </div>
</div> 
    `;
    
    return html;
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
        filterReport(allValues);
    }
    
    tomSelectInstance.on('change', function(values) {
        if (!values || values.length === 0) {
            filterReport([]);
        } else {
            filterReport(values);
        }
    });
}

function printReport() {
    const selectedProjects = tomSelectInstance.getValue();
    if (!selectedProjects || selectedProjects.length === 0) {
        alert('الرجاء اختيار مشروع واحد على الأقل للطباعة');
        return;
    }
    
    let printContent = '';
    selectedProjects.forEach(projectId => {
        const projectData = allReportData[projectId];
        const assembliesData = allAssembliesReport[projectId];
        if (projectData) {
            printContent += generateProjectHTML(projectData, assembliesData);
        }
    });
    
    const printWindow = window.open('', '_blank');
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>تقرير الأرصدة - الأصناف المركبة</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Segoe UI', Tahoma, sans-serif; padding: 15px; font-size: 12px; }
                @page { size: A4; margin: 1cm; }
                .print-header { text-align: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #333; }
                .print-title { font-size: 18px; font-weight: bold; }
                .print-subtitle { font-size: 12px; color: #666; }
                .print-date { font-size: 10px; color: #999; margin-top: 5px; }
                .project-card { margin-bottom: 25px; page-break-inside: avoid; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
                .project-header { background: linear-gradient(135deg, #2c3e50, #3498db); color: white; padding: 10px 15px; }
                .project-header h4 { margin: 0; font-size: 14px; }
                .badge { display: inline-block; padding: 2px 6px; border-radius: 10px; font-size: 9px; }
                .bg-primary { background: #007bff; color: white; }
                .bg-info { background: #17a2b8; color: white; }
                .bg-warning { background: #ffc107; color: #333; }
                .bg-success { background: #28a745; color: white; }
                .bg-light { background: #f8f9fa; color: #333; }
                .text-success { color: #28a745; }
                .text-danger { color: #dc3545; }
                .text-warning { color: #ffc107; }
                .text-center { text-align: center; }
                .text-end { text-align: left; }
                .fw-bold { font-weight: bold; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
                th, td { border: 1px solid #dee2e6; padding: 5px 6px; vertical-align: middle; }
                th { background: #f8f9fa; font-weight: bold; }
                tfoot td { background: #f8f9fa; font-weight: bold; }
                .card { border: 1px solid #ddd; border-radius: 6px; overflow: hidden; margin-bottom: 12px; }
                .card-header { padding: 8px 10px; background: #28a745; color: white; }
                .p-4 { padding: 12px; }
                .mb-3 { margin-bottom: 10px; }
                .mb-4 { margin-bottom: 15px; }
                .print-footer { text-align: center; margin-top: 20px; padding-top: 10px; border-top: 1px solid #ddd; font-size: 9px; color: #999; }
                .signature { margin-top: 15px; display: flex; justify-content: space-between; padding: 0 15px; }
                @media print { body { padding: 0; margin: 0; } .project-card { break-inside: avoid; } }
            </style>
        </head>
        <body>
            <div class="print-header">
                <div class="print-title">{{ config('app.name', 'شركة المقاولات') }}</div>
                <div class="print-subtitle">تقرير أرصدة السقالات والجكات مع الأصناف المركبة</div>
                <div class="print-date">تاريخ التقرير: {{ now()->format('Y-m-d') }}</div>
            </div>
            ${printContent}
            <div class="print-footer">
                <div>هذا التقرير معتمد من إدارة المخازن</div>
                <div class="signature">
                    <div>مدير المخازن: _________________</div>
                    <div>مدير المشاريع: _________________</div>
                </div>
                <div style="margin-top: 8px;">{{ Auth::user()->name ?? 'System' }} | {{ now()->format('Y-m-d h:i A') }}</div>
            </div>
        </body>
        </html>
    `);
    
    printWindow.document.close();
    
    printWindow.onload = function() {
        printWindow.focus();
        printWindow.print();
        
        // إغلاق النافذة تلقائياً بعد الطباعة أو الإلغاء
        printWindow.onafterprint = function() {
            printWindow.close();
        };
        
        // تأمين: إغلاق النافذة بعد 10 ثواني إذا لم تغلق تلقائياً
        setTimeout(function() {
            if (!printWindow.closed) {
                printWindow.close();
            }
        }, 1000);
    };
}

document.addEventListener('DOMContentLoaded', function() {
    initTomSelect();
});
</script>

<style>
.project-card {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    background: white;
    margin-bottom: 30px;
}
.stat-card {
    border-radius: 12px;
    padding: 15px 10px;
    color: white;
    text-align: center;
    height: 100%;
}
.stat-card.primary { background: linear-gradient(135deg, #667eea, #764ba2); }
.stat-card.warning { background: linear-gradient(135deg, #f093fb, #f5576c); }
.stat-card.info { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.stat-number { font-size: 28px; font-weight: bold; }
.stat-label { font-size: 13px; opacity: 0.95; }
.ts-control { border-radius: 10px !important; border: 1px solid #ced4da !important; padding: 8px 12px !important; }
.ts-wrapper.multi .ts-control [data-value] { background: #007bff !important; border-radius: 20px !important; }
.table-bordered th, .table-bordered td { border: 1px solid #dee2e6; }
@media print {
    .btn, .card-header .btn, a, button, .stat-card, .ts-wrapper, #projectFilter, label { display: none !important; }
    .project-card { break-inside: avoid; page-break-inside: avoid; }
}
</style>
@endsection