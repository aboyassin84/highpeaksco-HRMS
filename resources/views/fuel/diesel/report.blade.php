@extends('layouts.app')

@section('title', 'تقرير الديزل')

@section('content')
<style>
    /* تنسيقات الطباعة المحسنة */
    @media print {
        body * {
            visibility: hidden;
        }
        
        #print-section,
        #print-section * {
            visibility: visible;
        }
        
        #print-section {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 0;
            background: white !important;
            color: black !important;
        }
        
        .no-print {
            display: none !important;
        }
        
        @page {
            size: A4;
            margin: 1.2cm 1.5cm 1.2cm 1.5cm;
        }
    }
    
    /* تنسيقات زر الطباعة */
    .print-report-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        border-radius: 8px;
        padding: 8px 16px;
        transition: all 0.3s ease;
    }
    
    .print-report-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        color: white;
    }
    
    /* تنسيق عرض السيارة مع اللوحة */
    .vehicle-info {
        line-height: 1.4;
    }
    .vehicle-name {
        font-weight: 600;
        display: block;
    }
    .vehicle-plate {
        font-size: 0.75rem;
        color: #6c757d;
        display: block;
        margin-top: 2px;
    }
    .vehicle-plate-print {
        font-size: 10px;
        display: block;
        margin-top: 2px;
    }
</style>

<div class="container-fluid py-3">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('fuel.index') }}" class="btn btn-light btn-sm no-print" title="العودة للرئيسية">
                    <i class="fas fa-arrow-right me-1"></i> 
                </a>
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i> تقرير صرف الديزل</h5>
            </div>
            <button onclick="printReport()" class="btn btn-light btn-sm print-report-btn no-print">
                <i class="fas fa-print me-1"></i> طباعة التقرير
            </button>
        </div>
        <div class="card-body">
            <!-- نموذج الفلترة المحسن -->
            <form method="GET" class="row g-3 mb-4 no-print">
                <div class="col-md-3">
                    <label class="form-label">من تاريخ</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">إلى تاريخ</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">المشروع</label>
                    <select name="project_id" class="form-select" id="projectSelect">
                        <option value="">جميع المشاريع</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">السيارة</label>
                    <select name="vehicle_id" class="form-select" id="vehicleSelect">
                        <option value="">جميع السيارات</option>
                        @foreach($vehicles ?? [] as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->name }} ({{ $vehicle->plate_number }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-search me-1"></i> عرض التقرير
                    </button>
                    @if(request()->hasAny(['from_date', 'to_date', 'project_id', 'vehicle_id']))
                        <a href="{{ route('fuel.diesel.report') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> إلغاء الفلترة
                        </a>
                    @endif
                </div>
            </form>

            <!-- إحصائيات سريعة -->
            <div class="alert alert-info no-print">
                <div class="row">
                    <div class="col-md-4">
                        <strong><i class="fas fa-chart-line me-1"></i> إجمالي عدد الطلبات:</strong> {{ $totalRequests }}
                    </div>
                    <div class="col-md-4">
                        <strong><i class="fas fa-oil-can me-1"></i> إجمالي الكمية المطلوبة:</strong> {{ number_format($totalRequestedLiters, 2) }} لتر
                    </div>
                    <div class="col-md-4">
                        <strong><i class="fas fa-gas-pump me-1"></i> إجمالي الكمية المنصرفة:</strong> {{ number_format($totalActualLiters, 2) }} لتر
                    </div>
                </div>
            </div>

            <!-- قسم الطباعة (يظهر فقط عند الطباعة) -->
            <div id="print-section" style="display: none;">
                <div style="padding: 0; margin: 0; direction: rtl;">
                    <!-- رأس الصفحة مع اللوجو على اليمين -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 3px solid #2c3e50; padding-bottom: 20px;">
                        <!-- اللوجو على اليمين -->
                        <div style="flex-shrink: 0;">
                            <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" style="max-width: 100px; height: auto;">
                        </div>
                        
                        <!-- النص في المنتصف -->
                        <div style="text-align: center; flex-grow: 1;">
                            <div style="font-size: 20px; font-weight: bold; color: #2c3e50; margin-bottom: 5px;">
                                {{ config('app.company_name', 'الشركة') }}
                            </div>
                            <div style="font-size: 18px; font-weight: 600; color: #2c3e50; margin-bottom: 5px;">
                                تقرير صرف الديزل
                            </div>
                            <div style="font-size: 12px; color: #7f8c8d;">
                                تاريخ التقرير: {{ now()->format('Y-m-d H:i:s') }}
                                @if(request('from_date') || request('to_date'))
                                    <br>الفترة: {{ request('from_date') ?: 'بداية السجلات' }} - {{ request('to_date') ?: 'حتى الآن' }}
                                @endif
                            </div>
                        </div>
                        
                        <!-- مساحة فارغة للمحاذاة -->
                        <div style="width: 100px;"></div>
                    </div>

                    <!-- ملخص الفلاتر المطبقة -->
                    <div style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 12px; margin-bottom: 20px;">
                        <strong style="display: block; margin-bottom: 8px; color: #2c3e50;">📋 معايير التقرير:</strong>
                        <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                            @if(request('project_id'))
                                @php $selectedProject = \App\Models\Project::find(request('project_id')); @endphp
                                <div style="background: #e9ecef; padding: 4px 12px; border-radius: 5px;">
                                    <span style="font-weight: 600;">🏢 المشروع:</span> {{ $selectedProject->name ?? 'غير محدد' }}
                                </div>
                            @endif
                            @if(request('vehicle_id'))
                                @php $selectedVehicle = \App\Models\Vehicle::find(request('vehicle_id')); @endphp
                                <div style="background: #e9ecef; padding: 4px 12px; border-radius: 5px;">
                                    <span style="font-weight: 600;">🚗 السيارة:</span> {{ $selectedVehicle->name ?? 'غير محدد' }} ({{ $selectedVehicle->plate_number ?? '' }})
                                </div>
                            @endif
                            @if(request('from_date') || request('to_date'))
                                <div style="background: #e9ecef; padding: 4px 12px; border-radius: 5px;">
                                    <span style="font-weight: 600;">📅 الفترة:</span> 
                                    {{ request('from_date') ?: 'بداية السجلات' }} - {{ request('to_date') ?: 'حتى الآن' }}
                                </div>
                            @endif
                            @if(!request('project_id') && !request('vehicle_id') && !request('from_date') && !request('to_date'))
                                <div style="background: #e9ecef; padding: 4px 12px; border-radius: 5px;">
                                    <span style="font-weight: 600;">📊 عرض:</span> جميع السجلات
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- إحصائيات الطباعة -->
                    <div style="display: flex; justify-content: space-around; margin-bottom: 25px; gap: 15px;">
                        <div style="flex: 1; text-align: center; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 12px; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold;">{{ $totalRequests }}</div>
                            <div style="font-size: 12px;">إجمالي الطلبات</div>
                        </div>
                        <div style="flex: 1; text-align: center; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 12px; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold;">{{ number_format($totalRequestedLiters, 2) }}</div>
                            <div style="font-size: 12px;">إجمالي المطلوب (لتر)</div>
                        </div>
                        <div style="flex: 1; text-align: center; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 12px; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold;">{{ number_format($totalActualLiters, 2) }}</div>
                            <div style="font-size: 12px;">إجمالي المنصرف (لتر)</div>
                        </div>
                    </div>

                    <!-- جدول البيانات للطباعة - تم دمج رقم اللوحة مع السيارة -->
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px;">
                        <thead>
                            <tr style="background-color: #2c3e50; color: white;">
                                <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">#</th>
                                <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">تاريخ الطلب</th>
                                <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">رقم الطلب</th>
                                <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">السيارة / رقم اللوحة</th>
                                <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">الموظف/المدير</th>
                                <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">المشروع</th>
                                <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">المطلوب (لتر)</th>
                                <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">المنصرف (لتر)</th>
                                <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">صرف بواسطة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $request)
                            <tr style="border-bottom: 1px solid #eee; text-align: center;">
                                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $loop->iteration }}</td>
                                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $request->request_date->format('Y-m-d') }}</td>
                                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $request->request_number }}</td>
                                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                    <div style="line-height: 1.4;">
                                        <strong>{{ $request->vehicle->name }}</strong>
                                        <br>
                                        <small style="font-size: 10px; color: #555;">{{ $request->vehicle->plate_number }}</small>
                                    </div>
                                </td>
                                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">{{ $request->person_name }}</td>
                                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                    {{ $request->employee->project->name ?? $request->boardMember->project->name ?? '-' }}
                                </td>
                                <td style="border: 1px solid #ddd; padding: 8px; text-align: center; font-weight: bold;">
                                    {{ number_format($request->requested_liters, 2) }}
                                </td>
                                <td style="border: 1px solid #ddd; padding: 8px; text-align: center; font-weight: bold; {{ $request->transaction ? 'color: #28a745;' : 'color: #dc3545;' }}">
                                    @if($request->transaction)
                                        {{ number_format($request->transaction->disbursed_liters, 2) }}
                                    @else
                                        لم يصرف بعد
                                    @endif
                                </td>
                                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                    {{ $request->transaction->disbursed_by ?? '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- إحصائيات إضافية -->
                    @php
                        $pendingRequests = $requests->where('transaction', null)->count();
                        $completedRequests = $requests->where('transaction', '!=', null)->count();
                        $disbursedPercentage = $totalRequests > 0 ? round(($completedRequests / $totalRequests) * 100, 2) : 0;
                    @endphp
                    
                    <div style="display: flex; justify-content: space-between; gap: 15px; margin-top: 20px;">
                        <div style="flex: 1; background: #e8f5e9; border: 1px solid #c8e6c9; border-radius: 8px; padding: 10px; text-align: center;">
                            <div style="font-size: 20px; font-weight: bold; color: #2e7d32;">{{ $completedRequests }}</div>
                            <div style="font-size: 11px; color: #2e7d32;">طلبات منصرفة</div>
                        </div>
                        <div style="flex: 1; background: #fff3e0; border: 1px solid #ffe0b2; border-radius: 8px; padding: 10px; text-align: center;">
                            <div style="font-size: 20px; font-weight: bold; color: #ef6c00;">{{ $pendingRequests }}</div>
                            <div style="font-size: 11px; color: #ef6c00;">طلبات قيد الانتظار</div>
                        </div>
                        <div style="flex: 1; background: #e3f2fd; border: 1px solid #bbdef5; border-radius: 8px; padding: 10px; text-align: center;">
                            <div style="font-size: 20px; font-weight: bold; color: #1565c0;">{{ $disbursedPercentage }}%</div>
                            <div style="font-size: 11px; color: #1565c0;">نسبة الصرف</div>
                        </div>
                    </div>

                    <!-- ملاحظات إضافية -->
                    @if($requests->where('notes', '!=', null)->where('notes', '!=', '')->count() > 0)
                    <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 12px; margin-top: 20px;">
                        <strong style="color: #856404;">📝 ملاحظات هامة:</strong>
                        <div style="margin-top: 8px; font-size: 11px;">
                            @foreach($requests->where('notes', '!=', null)->where('notes', '!=', '')->take(5) as $request)
                                @if($request->notes)
                                    <div style="margin-bottom: 5px;">• {{ $request->request_date->format('Y-m-d') }} - {{ $request->vehicle->name }}: {{ $request->notes }}</div>
                                @endif
                            @endforeach
                            @if($requests->where('notes', '!=', null)->where('notes', '!=', '')->count() > 5)
                                <div style="margin-top: 5px; color: #856404;">...و {{ $requests->where('notes', '!=', null)->where('notes', '!=', '')->count() - 5 }} ملاحظات أخرى</div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- تذييل الصفحة -->
                    <div style="text-align: center; margin-top: 30px; padding-top: 15px; border-top: 2px solid #dee2e6; color: #7f8c8d; font-size: 10px;">
                        تم إنشاء هذا التقرير بواسطة نظام إدارة السيارات - {{ config('app.company_name', 'الشركة') }}
                        <br>تاريخ الطباعة: {{ now()->format('Y-m-d H:i:s') }}
                    </div>
                </div>
            </div>

            <!-- الجدول المعتاد للعرض - تم دمج رقم اللوحة مع السيارة -->
            <div class="table-responsive no-print">
                <table class="table table-bordered table-hover DataTable" >
                    <thead class="table-light">
                        <tr class="text-center">
                            <th class="text-center">#</th>
                            <th class="text-center">تاريخ الطلب</th>
                            <th class="text-center">رقم الطلب</th>
                            <th class="text-center">السيارة / رقم اللوحة</th>
                            <th class="text-center">الموظف/المدير</th>
                            <th class="text-center">المشروع</th>
                            <th class="text-center">المطلوب (لتر)</th>
                            <th class="text-center">المنصرف (لتر)</th>
                            <th class="text-center">صرف بواسطة</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                        <tr class="text-center">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $request->request_date->format('Y-m-d') }}</td>
                            <td>{{ $request->request_number }}</td>
                            <td>
                                <div class="vehicle-info">
                                    <span class="vehicle-name">{{ $request->vehicle->name }}</span>
                                    <span class="vehicle-plate">رقم اللوحة: {{ $request->vehicle->plate_number }}</span>
                                </div>
                            </td>
                            <td>{{ $request->person_name }}</td>
                            <td>{{ $request->employee->project->name ?? $request->boardMember->project->name ?? '-' }}</td>
                            <td>{{ number_format($request->requested_liters, 2) }}</td>
                            <td>
                                @if($request->transaction)
                                    <span class="badge bg-success">{{ number_format($request->transaction->disbursed_liters, 2) }}</span>
                                @else
                                    <span class="badge bg-warning">لم يصرف بعد</span>
                                @endif
                            </td>
                            <td>{{ $request->transaction->disbursed_by ?? '-' }}</td>
                            <td>
                                @if(!$request->transaction)
                                    <a href="{{ route('fuel.diesel.disburse', $request->id) }}" class="btn btn-sm btn-warning mb-1">
                                        <i class="fas fa-check"></i> صرف
                                    </a>
                                @endif
                                <a href="{{ route('fuel.diesel.print', $request->id) }}" class="btn btn-sm btn-secondary" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">
                                <i class="fas fa-info-circle me-1"></i> لا توجد بيانات للفترة المحددة
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

           
        </div>
    </div>
</div>

<script>
// دالة تحديث قائمة السيارات عند تغيير المشروع
document.addEventListener('DOMContentLoaded', function() {
    const projectSelect = document.getElementById('projectSelect');
    const vehicleSelect = document.getElementById('vehicleSelect');
    
    if (projectSelect && vehicleSelect) {
        let originalVehicles = @json($allVehicles ?? []);
        
        projectSelect.addEventListener('change', function() {
            const projectId = this.value;
            
            if (projectId) {
                // إرسال طلب AJAX لجلب سيارات المشروع (ديزل)
                fetch(`/api/project-vehicles-diesel?project_id=${projectId}`)
                    .then(response => response.json())
                    .then(data => {
                        vehicleSelect.innerHTML = '<option value="">جميع السيارات</option>';
                        data.forEach(vehicle => {
                            vehicleSelect.innerHTML += `<option value="${vehicle.id}">${vehicle.name} (${vehicle.plate_number})</option>`;
                        });
                    })
                    .catch(error => console.error('Error:', error));
            } else {
                // إعادة تحميل جميع السيارات
                vehicleSelect.innerHTML = '<option value="">جميع السيارات</option>';
                if (originalVehicles && originalVehicles.length) {
                    originalVehicles.forEach(vehicle => {
                        vehicleSelect.innerHTML += `<option value="${vehicle.id}">${vehicle.name} (${vehicle.plate_number})</option>`;
                    });
                }
            }
        });
    }
});

// دالة طباعة التقرير
function printReport() {
    // التحقق من وجود بيانات
    if ({{ $requests->count() }} === 0) {
        alert('لا توجد بيانات للطباعة');
        return;
    }
    
    // إنشاء iframe للطباعة
    const printFrame = document.createElement('iframe');
    printFrame.name = 'printFrame';
    printFrame.style.position = 'absolute';
    printFrame.style.right = '-9999px';
    document.body.appendChild(printFrame);
    
    const printDocument = printFrame.contentWindow.document;
    
    // الحصول على محتوى الطباعة
    const printContent = document.getElementById('print-section').innerHTML;
    
    // إنشاء HTML كامل للطباعة مع هوامش محسنة
    const fullPrintHTML = `
    <!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <title>تقرير صرف الديزل - {{ config('app.company_name', 'الشركة') }}</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, 'Cairo', sans-serif;
                line-height: 1.5;
                background: white;
                padding: 0;
                margin: 0;
            }
            
            .print-wrapper {
                padding: 25px 20px 25px 20px;
                max-width: 100%;
            }
            
            @media print {
                body {
                    padding: 0;
                    margin: 0;
                }
                
                .print-wrapper {
                    padding: 0.8cm 1.2cm 0.8cm 1.2cm;
                }
                
                @page {
                    size: A4;
                    margin: 1.2cm 1.5cm 1.2cm 1.5cm;
                }
            }
        </style>
    </head>
    <body>
        <div class="print-wrapper">
            ${printContent}
        </div>
    </body>
    </html>
    `;
    
    printDocument.open();
    printDocument.write(fullPrintHTML);
    printDocument.close();
    
    // الانتظار ثم الطباعة
    setTimeout(() => {
        printFrame.contentWindow.focus();
        printFrame.contentWindow.print();
        
        // تنظيف بعد الطباعة
        setTimeout(() => {
            if (printFrame.parentNode) {
                document.body.removeChild(printFrame);
            }
        }, 1000);
    }, 500);
}


</script>

<script src="https://cdn.sheetjs.com/xlsx-0.20.2/package/dist/xlsx.full.min.js"></script>

@endsection