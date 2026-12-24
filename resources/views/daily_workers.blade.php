@extends('layouts.app')

@section('title', 'يوميات العمال')

@section('content')
<div class="container-fluid py-3" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh;">
    <!-- فلترة -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; background: white;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="text-primary mb-0 fw-bold">
                            <i class="fas fa-filter me-2"></i>فلترة اليوميات
                        </h5>
                        <div class="d-flex align-items-center">
                            @if($projectId)
                                <span class="badge bg-primary me-2 px-3 py-2">
                                    <i class="fas fa-building me-1"></i>
                                    {{ $projects->where('id', $projectId)->first()->name ?? '' }}
                                </span>
                            @endif
                            <span class="badge bg-info px-3 py-2">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $monthStats['month_name'] ?? '' }}
                            </span>
                        </div>
                    </div>
                    <form method="GET" action="{{ route('daily-workers.index') }}" class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <select name="project_id" class="form-select border-primary" 
                                    style="border-radius: 8px; height: 45px;">
                                <option value="">جميع المشاريع</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="month" name="month" class="form-control border-primary" 
                                   value="{{ $selectedMonth }}" style="border-radius: 8px; height: 45px;">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100" 
                                    style="border-radius: 8px; height: 45px; background: linear-gradient(45deg, #4a6cf7, #6a82fb);">
                                <i class="fas fa-search me-1"></i>عرض
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- إحصائيات موجزة -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; background: white;">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3 fw-bold">
                                <i class="fas fa-chart-bar me-2"></i>
                                إحصائيات الشهر
                            </h6>
                            <div class="row g-2">
                                <div class="col-4">
                                    <div class="text-center p-2 rounded-3" 
                                         style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);">
                                        <div class="mb-1">
                                            <i class="fas fa-clipboard-list text-primary"></i>
                                        </div>
                                        <div class="fw-bold text-dark">{{ $monthStats['total_logs'] ?? 0 }}</div>
                                        <small class="text-muted">اليوميات</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-center p-2 rounded-3" 
                                         style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);">
                                        <div class="mb-1">
                                            <i class="fas fa-users text-success"></i>
                                        </div>
                                        <div class="fw-bold text-dark">{{ $monthStats['total_workers'] ?? 0 }}</div>
                                        <small class="text-muted">إجمالي العمال</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-center p-2 rounded-3" 
                                         style="background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);">
                                        <div class="mb-1">
                                            <i class="fas fa-money-bill-wave text-warning"></i>
                                        </div>
                                        <div class="fw-bold text-dark">{{ number_format($monthStats['total_amount'] ?? 0, 2) }}</div>
                                        <small class="text-muted">الإجمالي</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- تحكم في ظهور الرواتب للشهر كامل -->
                        <div class="col-md-6">
                            <div class="h-100">
                                <h6 class="text-primary mb-2 fw-bold">
                                    <i class="fas fa-cogs me-2"></i>
                                    التحكم في الرواتب
                                </h6>
                                
                                @if($monthStats['total_logs'] ?? 0 > 0)
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <small class="text-muted d-block mb-1">حالة الشهر:</small>
                                            @if($monthVisibility['all_visible'])
                                                <span class="badge bg-success px-2 py-1" style="font-size: 0.8em;">
                                                    <i class="fas fa-eye me-1"></i>جميع اليوميات ظاهرة
                                                </span>
                                            @elseif($monthVisibility['all_hidden'])
                                                <span class="badge bg-secondary px-2 py-1" style="font-size: 0.8em;">
                                                    <i class="fas fa-eye-slash me-1"></i>جميع اليوميات مخفية
                                                </span>
                                            @elseif($monthVisibility['mixed'])
                                                <span class="badge bg-warning px-2 py-1" style="font-size: 0.8em;">
                                                    <i class="fas fa-random me-1"></i>يوميات مختلطة
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-success {{ $monthVisibility['all_visible'] ? 'active' : '' }}" 
                                                    onclick="toggleMonthPayroll(1)">
                                                <i class="fas fa-eye me-1"></i>عرض بكشف المرتبات
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary {{ $monthVisibility['all_hidden'] ? 'active' : '' }}" 
                                                    onclick="toggleMonthPayroll(0)">
                                                <i class="fas fa-eye-slash me-1"></i>إخفاء بكشف المرتبات
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="progress mb-2" style="height: 8px; border-radius: 5px;">
                                        @if($monthStats['total_logs'] > 0)
                                            @php
                                                $visiblePercent = ($monthVisibility['visible_logs'] / $monthStats['total_logs']) * 100;
                                            @endphp
                                            <div class="progress-bar bg-success" 
                                                 style="width: {{ $visiblePercent }}%; border-radius: 5px;"
                                                 role="progressbar">
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="text-center py-2">
                                        <small class="text-muted">لا توجد يوميات لهذا الشهر</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- اليوميات -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; background: white;">
                <div class="card-header d-flex justify-content-between align-items-center py-2" 
                     style="background: linear-gradient(45deg, #4a6cf7, #6a82fb); border-radius: 15px 15px 0 0;">
                    <h6 class="mb-0 text-white">
                        <i class="fas fa-list-alt me-2"></i>
                        اليوميات
                    </h6>
                    <div>
                        <button class="btn btn-light btn-sm me-1" onclick="printReport()">
                            <i class="fas fa-print me-1"></i>طباعة
                        </button>
                        <button class="btn btn-light btn-sm" onclick="openAddModal()">
                            <i class="fas fa-plus me-1"></i>إضافة
                        </button>
                    </div>
                </div>
                
                <div class="card-body p-0">
                    @if($dailyLogs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="logsTable">
                            <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <tr class="text-white">
                                    <th width="40" class="text-center py-2">#</th>
                                    <th width="100" class="text-center py-2">التاريخ</th>
                                    <th class="text-center py-2">المشروع</th>
                                    <th width="70" class="text-center py-2">العدد</th>
                                    <th width="100" class="text-center py-2">الأجر</th>
                                    <th class="text-center py-2">الوصف</th>
                                    <th width="110" class="text-center py-2">الإجمالي</th>
                                    <th width="80" class="text-center py-2">الحالة</th>
                                    <th width="100" class="text-center py-2">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dailyLogs as $log)
                                <tr class="border-bottom">
                                    <td class="text-center py-2">
                                        <span class="badge bg-primary rounded-circle" style="width: 25px; height: 25px; line-height: 25px;">
                                            {{ $loop->iteration }}
                                        </span>
                                    </td>
                                    <td class="text-center py-2">
                                        <div class="fw-bold text-dark" style="font-size: 0.9em;">
                                            {{ \Carbon\Carbon::parse($log->work_date)->translatedFormat('d/m/Y') }}
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        <div class="fw-bold" style="font-size: 0.9em;">{{ $log->project->name }}</div>
                                    </td>
                                    <td class="text-center py-2">
                                        <span class="badge bg-info px-2 py-1" style="font-size: 0.8em;">
                                            {{ $log->worker_count }}
                                        </span>
                                    </td>
                                    <td class="text-center py-2 fw-bold" style="font-size: 0.9em;">
                                        {{ number_format($log->daily_wage, 2) }} 
                                    </td>
                                    <td class="py-2" style="font-size: 0.9em;">
                                        <div class="work-description">
                                            {{ $log->work_description }}
                                        </div>
                                    </td>
                                    <td class="text-center py-2 fw-bold text-success" style="font-size: 0.9em;">
                                        {{ number_format($log->total_amount, 2) }} 
                                    </td>
                                    <td class="text-center py-2">
                                        @if($log->show_in_payroll)
                                            <i class="fas fa-eye text-success" title="ظاهر في الرواتب"></i>
                                        @else
                                            <i class="fas fa-eye-slash text-secondary" title="مخفي من الرواتب"></i>
                                        @endif
                                    </td>
                                    <td class="text-center py-2">
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-warning btn-sm" 
                                                    onclick="editLog({{ $log->id }})"
                                                    title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" 
                                                    onclick="deleteLog({{ $log->id }})"
                                                    title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                <tr class="text-white">
                                    <td colspan="6" class="text-end py-2 fw-bold" style="font-size: 0.9em;">المجموع:</td>
                                    <td class="text-center py-2 fw-bold" style="font-size: 0.9em;">
                                        {{ number_format($dailyLogs->sum('total_amount'), 2) }} 
                                    </td>
                                    <td colspan="2" class="text-center py-2">
                                        <button class="btn btn-sm btn-light" onclick="printReport()" style="font-size: 0.8em;">
                                            <i class="fas fa-print me-1"></i>طباعة
                                        </button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-3">لا توجد يوميات للعرض</p>
                        <button class="btn btn-primary btn-sm" onclick="openAddModal()">
                            <i class="fas fa-plus me-1"></i>إضافة أول يومية
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal الإضافة -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-header py-3" style="background: linear-gradient(45deg, #4a6cf7, #6a82fb); border-radius: 15px 15px 0 0;">
                <h5 class="modal-title text-white">
                    <i class="fas fa-plus-circle me-2"></i>إضافة يومية جديدة
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addForm" onsubmit="saveLog(event)">
                @csrf
                <div class="modal-body py-3">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white border-primary">
                                    <i class="fas fa-building"></i>
                                </span>
                                <input type="text" class="form-control border-primary" 
                                       id="modalProjectName" readonly style="border-radius: 0 8px 8px 0; font-size: 0.9em;">
                                <input type="hidden" name="project_id" id="modalProjectId">
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-bold">تاريخ اليومية</label>
                            <div class="input-group">
                                <span class="input-group-text bg-info text-white border-info">
                                    <i class="fas fa-calendar"></i>
                                </span>
                                <input type="date" name="work_date" class="form-control border-info" 
                                       id="modalWorkDate" required style="border-radius: 0 8px 8px 0; font-size: 0.9em;">
                            </div>
                            <small class="text-muted mt-1">يتم تحديد تاريخ من شهر {{ $selectedMonth }}</small>
                        </div>
                        
                        <div class="col-6">
                            <label class="form-label fw-bold">عدد العمال</label>
                            <div class="input-group">
                                <span class="input-group-text bg-warning text-white border-warning">
                                    <i class="fas fa-users"></i>
                                </span>
                                <input type="number" name="worker_count" class="form-control border-warning" 
                                       value="1" min="1" required id="workerCount" 
                                       oninput="calculateTotal()" style="border-radius: 0 8px 8px 0; font-size: 0.9em;">
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <label class="form-label fw-bold">الأجر اليومي</label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white border-success">
                                    <i class="fas fa-money-bill-wave"></i>
                                </span>
                                <input type="number" step="0.01" name="daily_wage" class="form-control border-success" 
                                       value="0" min="0" required id="dailyWage" 
                                       oninput="calculateTotal()" style="border-radius: 0 8px 8px 0; font-size: 0.9em;">
                                <span class="input-group-text border-success" style="font-size: 0.9em;"></span>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-bold">الإجمالي</label>
                            <div class="input-group">
                                <span class="input-group-text bg-danger text-white border-danger">
                                    <i class="fas fa-calculator"></i>
                                </span>
                                <input type="text" class="form-control bg-light border-danger" 
                                       id="totalAmount" value="0.00" readonly style="font-weight: bold; font-size: 0.9em;">
                                <span class="input-group-text border-danger fw-bold" style="font-size: 0.9em;"></span>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-bold">وصف العمل</label>
                            <textarea name="work_description" class="form-control" rows="2" 
                                      placeholder="أدخل وصف العمل..." required style="font-size: 0.9em;"></textarea>
                        </div>
                        
                        <div class="col-12">
                            <div class="alert alert-info p-2 rounded" style="font-size: 0.8em;">
                                <div class="d-flex">
                                    <i class="fas fa-info-circle text-info me-2"></i>
                                    <div>
                                        <small class="fw-bold d-block mb-1">معلومة:</small>
                                        <small class="d-block">
                                            الظهور في الرواتب يتبع إعدادات الشهر: 
                                            @if($monthVisibility['all_visible'] ?? false)
                                                <span class="badge bg-success">جميع اليوميات ظاهرة</span>
                                            @elseif($monthVisibility['all_hidden'] ?? false)
                                                <span class="badge bg-secondary">جميع اليوميات مخفية</span>
                                            @else
                                                <span class="badge bg-warning">حالة مختلطة</span>
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 py-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>إلغاء
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm px-3" style="background: linear-gradient(45deg, #4a6cf7, #6a82fb);">
                        <i class="fas fa-save me-1"></i>حفظ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal التعديل -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-header py-3" style="background: linear-gradient(45deg, #ff9500, #ff5e3a); border-radius: 15px 15px 0 0;">
                <h5 class="modal-title text-white">
                    <i class="fas fa-edit me-2"></i>تعديل اليومية
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" onsubmit="updateLog(event)">
                @csrf
                @method('PUT')
                <input type="hidden" id="editLogId">
                <div class="modal-body py-3">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-bold">عدد العمال</label>
                            <div class="input-group">
                                <span class="input-group-text bg-warning text-white border-warning">
                                    <i class="fas fa-users"></i>
                                </span>
                                <input type="number" id="editWorkerCount" class="form-control border-warning" 
                                       min="1" required oninput="calculateEditTotal()" 
                                       style="border-radius: 0 8px 8px 0; font-size: 0.9em;">
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <label class="form-label fw-bold">الأجر اليومي</label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white border-success">
                                    <i class="fas fa-money-bill-wave"></i>
                                </span>
                                <input type="number" step="0.01" id="editDailyWage" class="form-control border-success" 
                                       min="0" required oninput="calculateEditTotal()" 
                                       style="border-radius: 0 8px 8px 0; font-size: 0.9em;">
                                <span class="input-group-text border-success" style="font-size: 0.9em;"></span>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-bold">الإجمالي</label>
                            <div class="input-group">
                                <span class="input-group-text bg-danger text-white border-danger">
                                    <i class="fas fa-calculator"></i>
                                </span>
                                <input type="text" class="form-control bg-light border-danger" 
                                       id="editTotalAmount" readonly style="font-weight: bold; font-size: 0.9em;">
                                <span class="input-group-text border-danger fw-bold" style="font-size: 0.9em;"></span>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-bold">وصف العمل</label>
                            <textarea id="editWorkDescription" class="form-control" rows="2" required style="font-size: 0.9em;"></textarea>
                        </div>
                        
                        <div class="col-12">
                            <div class="alert alert-warning p-2 rounded" style="font-size: 0.8em;">
                                <div class="d-flex">
                                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                                    <div>
                                        <small class="fw-bold d-block mb-1">ملاحظة:</small>
                                        <small class="d-block">
                                            حالة الظهور في الرواتب تتبع إعدادات الشهر ولا يمكن تعديلها من هنا.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 py-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>إلغاء
                    </button>
                    <button type="submit" class="btn btn-warning btn-sm px-3" style="background: linear-gradient(45deg, #ff9500, #ff5e3a);">
                        <i class="fas fa-save me-1"></i>تحديث
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نموذج طباعة التقرير (مخفي) -->
<!-- نموذج طباعة التقرير (مخفي) -->
<!-- نموذج طباعة التقرير (مخفي) -->
<div id="printReport" style="display: none;">
    <div class="report-header text-center" style="margin: 20px 25px 12px 25px;">
        <!-- اللوجو واسم الشركة في المنتصف -->
        <div style="margin-bottom: 15px; text-align: center;">
            <!-- اللوجو - سيتم عرض صورة اللوجو إذا كانت موجودة -->
                <div style="margin-bottom: 5px;">
                    <img src="{{ asset('img/logoo.jpg') }}" alt="لوجو الشركة" 
                         style="max-width: 100px; height: auto; display: block; margin: 0 auto;">
                </div>
            
            
            <!-- اسم الشركة الرئيسي -->
            <h1 style="color: #4a6cf7; font-size: 30px; margin-bottom: 0px; font-family: 'Cairo', sans-serif; font-weight: 500;">
                {{ config('app.company_name', 'اسم الشركة')}}
            </h1>
            
            <!-- عنوان التقرير -->
            <h2 style="color: #333; font-size: 26px; margin-bottom: 2px; font-family: 'Cairo', sans-serif; font-weight: 400;">
                تقرير يوميات العمال
            </h2>
            
            <!-- اسم المشروع -->
            <h3 style="color: #666; font-size: 20px; font-family: 'Cairo', sans-serif; font-weight: 300;">
                {{ $projectId ? ($projects->where('id', $projectId)->first()->name ?? '') : 'جميع المشاريع' }}
            </h3>
        </div>
        
        <!-- خط فاصل -->
        <hr style="border: 2px solid #4a6cf7; margin: 10px auto; width: 80%;">
    </div>
    <!-- إحصائيات في كارد -->
    <div class="report-stats" style="margin: 0 15px 15px 15px; padding: 10px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; border: 1px solid #dee2e6; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <table style="width: 100%; text-align: center; font-family: 'Cairo', sans-serif;">
            <tr>
                <td style="padding: 10px; border-right: 1px solid #ddd;">
                    <div style="font-size: 24px; font-weight: bold; color: #4a6cf7; margin-bottom: 5px;">
                        {{ $monthStats['total_logs'] ?? 0 }}
                    </div>
                    <div style="color: #666; font-size: 14px; font-weight: 500;">اليوميات</div>
                </td>
                <td style="padding: 10px; border-right: 1px solid #ddd;">
                    <div style="font-size: 24px; font-weight: bold; color: #28a745; margin-bottom: 5px;">
                        {{ $monthStats['total_workers'] ?? 0 }}
                    </div>
                    <div style="color: #666; font-size: 14px; font-weight: 500;">إجمالي العمال</div>
                </td>
                <td style="padding: 10px;">
                    <div style="font-size: 24px; font-weight: bold; color: #ff6b00; margin-bottom: 5px;">
                        {{ number_format($monthStats['total_amount'] ?? 0, 2) }}
                    </div>
                    <div style="color: #666; font-size: 14px; font-weight: 500;">إجمالي المبلغ</div>
                </td>
            </tr>
        </table>
    </div>
    
    <!-- جدول اليوميات -->
    <div class="report-details" style="margin: 0 50px;">
        <h3 style="color: #333; border-bottom: 2px solid #4a6cf7; padding-bottom: 12px; margin-bottom: 18px; font-size: 20px; font-family: 'Cairo', sans-serif; font-weight: 600; text-align: center;">
            <i class="fas fa-list-alt" style="margin-left: 10px; color: #4a6cf7;"></i> تفاصيل اليوميات
        </h3>
        
        <table style="width: 100%; border-collapse: collapse; font-family: 'Cairo', sans-serif; font-size: 12px;">
            <thead style="background: linear-gradient(135deg, #4a6cf7 0%, #2e59d9 100%); color: white;">
                <tr>
                    <th style="padding: 12px; border: 1px solid #2e59d9; text-align: center; font-weight: 600;">#</th>
                    <th style="padding: 12px; border: 1px solid #2e59d9; text-align: center; font-weight: 600;">التاريخ</th>
                    <th style="padding: 12px; border: 1px solid #2e59d9; text-align: center; font-weight: 600;">المشروع</th>
                    <th style="padding: 12px; border: 1px solid #2e59d9; text-align: center; font-weight: 600;">عدد العمال</th>
                    <th style="padding: 12px; border: 1px solid #2e59d9; text-align: center; font-weight: 600;">الأجر اليومي</th>
                    <th style="padding: 12px; border: 1px solid #2e59d9; text-align: center; font-weight: 600;">وصف العمل</th>
                    <th style="padding: 12px; border: 1px solid #2e59d9; text-align: center; font-weight: 600;">الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dailyLogs as $log)
                <tr style="border-bottom: 1px solid #dee2e6; background-color: {{ $loop->iteration % 2 == 0 ? '#f8f9fa' : 'white' }};">
                    <td style="padding: 10px; text-align: center; border-right: 1px solid #dee2e6;">
                        <span style="background: #4a6cf7; color: white; padding: 4px 8px; border-radius: 4px; font-weight: bold;">
                            {{ $loop->iteration }}
                        </span>
                    </td>
                    <td style="padding: 10px; text-align: center; border-right: 1px solid #dee2e6; font-weight: 500;">
                        {{ \Carbon\Carbon::parse($log->work_date)->translatedFormat('d/m/Y') }}
                    </td>
                    <td style="padding: 10px; text-align: center; border-right: 1px solid #dee2e6; font-weight: 500;">
                        {{ $log->project->name }}
                    </td>
                    <td style="padding: 10px; text-align: center; border-right: 1px solid #dee2e6;">
                        <span style="background: #e3f2fd; color: #1a73e8; padding: 4px 8px; border-radius: 4px; font-weight: bold;">
                            {{ $log->worker_count }}
                        </span>
                    </td>
                    <td style="padding: 10px; text-align: right; border-right: 1px solid #dee2e6; font-weight: 500;">
                        {{ number_format($log->daily_wage, 2) }} 
                    </td>
                    <td style="padding: 10px; text-align: right; border-right: 1px solid #dee2e6;">
                        {{ $log->work_description }}
                    </td>
                    <td style="padding: 10px; text-align: right; font-weight: bold; color: #28a745;">
                        {{ number_format($log->total_amount, 2) }} 
                    </td>
                </tr>
                @endforeach
            </tbody>
            
        </table>
    </div>
    
    <!-- تذييل التقرير -->
    <div class="report-footer" style="margin: 40px 50px 30px 50px; padding-top: 25px; border-top: 2px solid #4a6cf7; text-align: center;">
        <table style="width: 100%; font-family: 'Cairo', sans-serif;">
            <tr>
                <td style="padding: 15px; text-align: center;">
                    <div style="font-size: 18px; font-weight: bold; color: #4a6cf7; margin-bottom: 8px;">
                        {{ config('app.name', 'شركتنا') }}
                    </div>
                    <div style="color: #666; font-size: 14px; font-weight: 500;">
                        نظام منظومة الشؤون الإدارية
                    </div>
                </td>
            </tr>
            <tr>
                <td style="padding: 10px; text-align: center; color: #666; font-size: 12px;">
                    <i class="far fa-calendar-alt" style="margin-left: 6px;"></i> 
                    تم إنشاء هذا التقرير تلقائياً بتاريخ: {{ now()->translatedFormat('d/m/Y') }}
                </td>
            </tr>
        </table>
    </div>
</div>
<style>
    /* تنسيقات عامة */
    body {
        font-family: 'Cairo', 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }
    
    .card {
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    .table {
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.85em;
    }
    
    .table thead th {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .table tbody tr {
        transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: rgba(74, 108, 247, 0.05);
        transform: scale(1.002);
    }
    
    .work-description {
        max-width: 180px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .badge {
        border-radius: 8px;
        padding: 4px 8px;
        font-weight: 500;
        font-size: 0.8em;
    }
    
    .btn {
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
        font-size: 0.85em;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .modal-content {
        border: none;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .input-group-text {
        border-radius: 8px 0 0 8px;
        font-size: 0.9em;
    }
    
    .form-control {
        border-radius: 0 8px 8px 0;
    }
    
    .progress {
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.2);
    }
    
    /* تنسيقات خاصة للطباعة */
    @media print {
        body * {
            visibility: hidden;
        }
        #printReport, #printReport * {
            visibility: visible;
        }
        #printReport {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 10mm;
        }
        @page {
            size: portrait;
            margin: 10mm;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // حساب الإجمالي تلقائياً
    function calculateTotal() {
        const workers = parseFloat($('#workerCount').val()) || 0;
        const wage = parseFloat($('#dailyWage').val()) || 0;
        const total = workers * wage;
        $('#totalAmount').val(total.toFixed(2));
    }
    
    function calculateEditTotal() {
        const workers = parseFloat($('#editWorkerCount').val()) || 0;
        const wage = parseFloat($('#editDailyWage').val()) || 0;
        const total = workers * wage;
        $('#editTotalAmount').val(total.toFixed(2));
    }
    
    // فتح مودال الإضافة
    function openAddModal() {
        // تعبئة المشروع من الفلتر
        const projectSelect = $('#projectSelect');
        const selectedProjectId = projectSelect.val();
        const selectedProjectName = projectSelect.find('option:selected').text();
        
        if (selectedProjectId) {
            $('#modalProjectId').val(selectedProjectId);
            $('#modalProjectName').val(selectedProjectName);
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'اختر مشروع أولاً',
                text: 'يجب تحديد مشروع قبل إضافة يومية',
                confirmButtonColor: '#4a6cf7'
            });
            return;
        }
        
        // تعبئة تاريخ اليوم الأول من الشهر المحدد
        const selectedMonth = '{{ $selectedMonth }}';
        let defaultDate = selectedMonth + '-01'; // أول يوم في الشهر
        
        // التحقق من أن التاريخ ضمن الشهر المحدد
        const today = new Date();
        const selectedMonthDate = new Date(selectedMonth + '-01');
        
        // إذا كان الشهر المحدد هو الشهر الحالي، استخدم تاريخ اليوم
        if (selectedMonthDate.getFullYear() === today.getFullYear() && 
            selectedMonthDate.getMonth() === today.getMonth()) {
            defaultDate = today.toISOString().split('T')[0];
        }
        
        $('#modalWorkDate').val(defaultDate);
        
        // تحديد الحد الأدنى والأقصى للتاريخ (لشهر محدد)
        const firstDay = selectedMonth + '-01';
        const lastDay = new Date(selectedMonthDate.getFullYear(), selectedMonthDate.getMonth() + 1, 0)
            .toISOString().split('T')[0];
        
        $('#modalWorkDate').attr('min', firstDay);
        $('#modalWorkDate').attr('max', lastDay);
        
        // إعادة تعيين الحقول
        $('#workerCount').val(1);
        $('#dailyWage').val(0);
        calculateTotal();
        
        // عرض المودال
        const addModal = new bootstrap.Modal($('#addModal')[0]);
        addModal.show();
    }
    
    // حفظ اليومية
    function saveLog(e) {
        e.preventDefault();
        
        // التحقق من التاريخ ضمن الشهر المحدد
        const selectedMonth = '{{ $selectedMonth }}';
        const workDate = $('#modalWorkDate').val();
        const monthStart = selectedMonth + '-01';
        const monthEnd = new Date(new Date(monthStart).getFullYear(), new Date(monthStart).getMonth() + 1, 0)
            .toISOString().split('T')[0];
        
        if (workDate < monthStart || workDate > monthEnd) {
            Swal.fire({
                icon: 'error',
                title: 'خطأ في التاريخ',
                text: 'يجب أن يكون تاريخ اليومية ضمن الشهر المحدد (' + selectedMonth + ')',
                confirmButtonColor: '#4a6cf7'
            });
            return;
        }
        
        $.ajax({
            url: '{{ route("daily-workers.store") }}',
            method: 'POST',
            data: $('#addForm').serialize(),
            beforeSend: function() {
                $('#addModal').modal('hide');
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false,
                        background: '#fff',
                        color: '#333'
                    }).then(() => {
                        // إعادة تحميل الصفحة مع نفس الفلتر
                        const projectId = $('#projectSelect').val();
                        const month = $('[name="month"]').val();
                        window.location.href = `{{ route('daily-workers.index') }}?project_id=${projectId}&month=${month}`;
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ في البيانات',
                        text: xhr.responseJSON.message,
                        confirmButtonColor: '#4a6cf7'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ أثناء الحفظ',
                        confirmButtonColor: '#4a6cf7'
                    });
                }
                $('#addModal').modal('show');
            }
        });
    }
    
    // تعديل اليومية
    function editLog(logId) {
        $.ajax({
            url: `/daily-workers/${logId}/edit`,
            method: 'GET',
            success: function(log) {
                $('#editLogId').val(logId);
                $('#editWorkerCount').val(log.worker_count);
                $('#editDailyWage').val(log.daily_wage);
                $('#editWorkDescription').val(log.work_description);
                
                calculateEditTotal();
                const editModal = new bootstrap.Modal($('#editModal')[0]);
                editModal.show();
            }
        });
    }
    
    function updateLog(e) {
        e.preventDefault();
        
        const logId = $('#editLogId').val();
        
        $.ajax({
            url: `/daily-workers/${logId}`,
            method: 'POST',
            data: $('#editForm').serialize(),
            beforeSend: function() {
                $('#editModal').modal('hide');
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false,
                        background: '#fff',
                        color: '#333'
                    }).then(() => {
                        location.reload();
                    });
                }
            }
        });
    }
    
    // حذف اليومية
    function deleteLog(logId) {
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "لن تتمكن من استعادة هذه اليومية!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#4a6cf7',
            confirmButtonText: 'نعم، احذف',
            cancelButtonText: 'إلغاء',
            background: '#fff',
            color: '#333'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/daily-workers/${logId}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'تم الحذف!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#4a6cf7',
                                background: '#fff',
                                color: '#333'
                            }).then(() => {
                                location.reload();
                            });
                        }
                    }
                });
            }
        });
    }
    
    // تبديل ظهور الشهر في الرواتب
    function toggleMonthPayroll(show) {
        Swal.fire({
            title: show ? 'عرض جميع اليوميات' : 'إخفاء جميع اليوميات',
            text: show ? 
                'سيتم عرض جميع يوميات الشهر في الرواتب' : 
                'سيتم إخفاء جميع يوميات الشهر من الرواتب',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'تأكيد',
            cancelButtonText: 'إلغاء',
            confirmButtonColor: show ? '#28a745' : '#6c757d',
            cancelButtonColor: '#4a6cf7',
            background: '#fff',
            color: '#333'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("daily-workers.toggle-all-payroll") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        month: '{{ $selectedMonth }}',
                        project_id: '{{ $projectId }}',
                        show_in_payroll: show
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'تم التحديث!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#4a6cf7',
                                background: '#fff',
                                color: '#333'
                            }).then(() => {
                                location.reload();
                            });
                        }
                    }
                });
            }
        });
    }
    
    // طباعة التقرير
// طباعة التقرير
function printReport() {
    // إنشاء نسخة من محتوى الطباعة
    const printContent = document.getElementById('printReport').innerHTML;
    
    // إنشاء نافذة طباعة
    const printWindow = window.open('', '_blank', 'width=1000,height=700');
    printWindow.document.write(`
        <html>
        <head>
            <title>تقرير يوميات العمال - {{ $monthStats['month_name'] ?? '' }}</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
            <style>
                @media print {
                    @page {
                        size: A4 portrait;
                        margin: 40px 50px;
                    }
                    body {
                        margin: 0;
                        padding: 0;
                        font-family: 'Cairo', 'Arial', sans-serif;
                        direction: rtl;
                        color: #333;
                        background: white;
                    }
                }
                body {
                    font-family: 'Cairo', sans-serif;
                    margin: 40px 50px;
                    direction: rtl;
                    color: #333;
                    background: white;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                }
                th, td {
                    padding: 10px 12px;
                    text-align: center;
                    border: 1px solid #dee2e6;
                }
                th {
                    background: linear-gradient(135deg, #4a6cf7 0%, #2e59d9 100%);
                    color: white;
                    font-weight: 600;
                }
                .report-stats {
                    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                    border-radius: 12px;
                    padding: 20px;
                    border: 1px solid #dee2e6;
                    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
                }
                .report-footer {
                    border-top: 2px solid #4a6cf7;
                    padding-top: 25px;
                    text-align: center;
                }
                tfoot {
                    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                    font-weight: bold;
                    border-top: 2px solid #4a6cf7;
                }
                h1, h2, h3 {
                    font-family: 'Cairo', sans-serif;
                    margin: 0;
                    text-align: center;
                }
                h1 {
                    color: #4a6cf7;
                    font-size: 34px;
                    margin-bottom: 8px;
                    font-weight: 700;
                }
                h2 {
                    color: #333;
                    font-size: 26px;
                    margin-bottom: 5px;
                    font-weight: 600;
                }
                h3 {
                    color: #666;
                    font-size: 20px;
                    font-weight: 500;
                }
                hr {
                    border: 2px solid #4a6cf7;
                    margin: 20px auto;
                    width: 80%;
                }
                .fa-building {
                    font-size: 60px;
                    color: #4a6cf7;
                    margin-bottom: 15px;
                }
                tbody tr:nth-child(even) {
                    background-color: #f8f9fa;
                }
                tbody tr:nth-child(odd) {
                    background-color: white;
                }
                .highlight-number {
                    background: #4a6cf7;
                    color: white;
                    padding: 4px 8px;
                    border-radius: 4px;
                    font-weight: bold;
                    display: inline-block;
                }
                .highlight-count {
                    background: #e3f2fd;
                    color: #1a73e8;
                    padding: 4px 8px;
                    border-radius: 4px;
                    font-weight: bold;
                    display: inline-block;
                }
                .total-amount {
                    color: #ff6b00;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>
            ${printContent}
            <script>
                window.onload = function() {
                    // بدء الطباعة بعد تحميل الصفحة
                    setTimeout(function() {
                        window.print();
                    }, 800);
                    
                    // إغلاق النافذة بعد الانتهاء من الطباعة
                    window.onafterprint = function() {
                        setTimeout(function() {
                            window.close();
                        }, 300);
                    };
                };
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}    
    // تحديث الإجمالي عند الكتابة
    $(document).ready(function() {
        $('#workerCount, #dailyWage').on('keyup change', calculateTotal);
        $('#editWorkerCount, #editDailyWage').on('keyup change', calculateEditTotal);
    });
</script>
@endsection