@extends('layouts.app')

@section('title', 'إدارة الخلاطات الخرسانية')

@section('content')
<div class="container px-3 px-md-4 px-lg-5">
    <div class="row mx-0 mx-md-1">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <!-- ترويسة الصفحة -->
                <div class="alert text-white text-center fw-bold bg-primary position-relative py-2">
                    
                    <h5 class="mb-0">🏗️ نظام إدارة الخلاطات الخرسانية</h5>
                    <a href="{{ route('mixers.create') }}" class="btn btn-success end-0 ">
                        ➕ إضافة خلاطة
                    </a>
                </div>

                <!-- فلتر الخلاطات -->
                <div class="card mb-3 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold">🔍 فلتر الخلاطات</h6>
                    </div>
                    <div class="card-body py-2">
                        <form method="GET" action="{{ route('mixers.index') }}" class="row g-2 align-items-end">
                            <div class="col-md-3 col-6">
                                <label class="form-label fw-bold mb-1">المشروع</label>
                                <select class="form-select form-select-sm" name="project_id">
                                    <option value="">جميع المشاريع</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label fw-bold mb-1">النوع</label>
                                <select class="form-select form-select-sm" name="is_mobile">
                                    <option value="">جميع الأنواع</option>
                                    <option value="1" {{ request('is_mobile') == '1' ? 'selected' : '' }}>متنقلة</option>
                                    <option value="0" {{ request('is_mobile') == '0' ? 'selected' : '' }}>ثابتة</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label fw-bold mb-1">الحالة</label>
                                <select class="form-select form-select-sm" name="status">
                                    <option value="">جميع الحالات</option>
                                    <option value="نشط" {{ request('status') == 'نشط' ? 'selected' : '' }}>نشط</option>
                                    <option value="متوقف" {{ request('status') == 'متوقف' ? 'selected' : '' }}>متوقف</option>
                                    <option value="تحت الصيانة" {{ request('status') == 'تحت الصيانة' ? 'selected' : '' }}>تحت الصيانة</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="d-grid gap-1">
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        🔍 بحث
                                    </button>
                                    <a href="{{ route('mixers.index') }}" class="btn btn-sm btn-outline-secondary">
                                        🔄 إعادة تعيين
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- الإحصائيات السريعة -->
                <div class="card mb-3 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold">📊 إحصائيات سريعة</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row text-center g-2">
                            <div class="col-md-3 col-6">
                                <div class="p-2 border rounded bg-light">
                                    <div class="fs-4 fw-bold text-primary">{{ $stats['total'] }}</div>
                                    <small class="text-muted">إجمالي الخلاطات</small>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-2 border rounded bg-light">
                                    <div class="fs-4 fw-bold text-success">{{ $stats['active'] }}</div>
                                    <small class="text-muted">نشطة</small>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-2 border rounded bg-light">
                                    <div class="fs-4 fw-bold text-info">{{ $stats['mobile'] }}</div>
                                    <small class="text-muted">متنقلة</small>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-2 border rounded bg-light">
                                    <div class="fs-4 fw-bold text-warning">{{ $stats['with_compressor'] }}</div>
                                    <small class="text-muted">بكمبرسور</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- جدول الخلاطات -->
                <div class="card mb-3 border">
                    <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">📋 قائمة الخلاطات</h6>
                        <a href="{{ route('mixers.reports') }}" class="btn btn-sm btn-outline-primary">
                            📄 تقرير كامل
                        </a>
                    </div>
                    <div class="card-body p-0">
                        @if($mixers->isEmpty())
                            <div class="text-center py-4">
                                <div class="fs-1 text-muted mb-2">🏗️</div>
                                <h6 class="text-muted">لا توجد خلاطات للعرض</h6>
                                <a href="{{ route('mixers.create') }}" class="btn btn-primary btn-sm mt-2">
                                    ➕ إضافة خلاطة جديدة
                                </a>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-hover DataTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center" style="width: 80px">#</th>
                                            <th class="text-center" style="width: 200px">الاسم / الكود</th>
                                            <th class="text-center" style="width: 150px">المشروع</th>
                                            <th class="text-center" style="width: 150px">النوع</th>
                                            <th class="text-center" style="width: 150px">خزانات الاسمنت</th>
                                            <th class="text-center" style="width: 150px">خزانات الماء</th>
                                            <th class="text-center" style="width: 120px">الحالة</th>
                                            <th class="text-center" style="width: 120px">الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($mixers as $index => $mixer)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="fw-bold">{{ $mixer->name }}</div>
                                                    <small class="text-muted">{{ $mixer->code }}</small>
                                                </td>
                                                <td class="text-center">{{ $mixer->project->name }}</td>
                                                <td class="text-center">
                                                    <span class="badge bg-{{ $mixer->is_mobile ? 'info' : 'secondary' }}">
                                                        {{ $mixer->is_mobile ? 'متنقلة' : 'ثابتة' }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    @if($mixer->cement_tanks)
                                                        <span class="badge bg-warning">
                                                            {{ $mixer->cement_tanks_count }} خزان
                                                        </span>
                                                        <div class="small text-muted">
                                                            {{ number_format($mixer->total_cement_capacity, 0) }} طن
                                                        </div>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($mixer->water_tanks)
                                                        <span class="badge bg-info">
                                                            {{ $mixer->water_tanks_count }} خزان
                                                        </span>
                                                        <div class="small text-muted">
                                                            {{ number_format($mixer->total_water_capacity, 0) }} لتر
                                                        </div>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-{{ $mixer->status == 'نشط' ? 'success' : ($mixer->status == 'تحت الصيانة' ? 'warning' : 'danger') }}">
                                                        {{ $mixer->status }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="{{ route('mixers.show', $mixer->id) }}" 
                                                           class="btn btn-outline-info" 
                                                           title="عرض">
                                                            👁️
                                                        </a>
                                                        <a href="{{ route('mixers.edit', $mixer->id) }}" 
                                                           class="btn btn-outline-warning" 
                                                           title="تعديل">
                                                            ✏️
                                                        </a>
                                                        <button type="button" 
                                                                class="btn btn-outline-danger" 
                                                                onclick="deleteMixer({{ $mixer->id }})"
                                                                title="حذف">
                                                            🗑️
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                        @endif
                    </div>
                </div>

                <!-- ملخص الإحصائيات -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card border">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 fw-bold">📈 توزيع الخلاطات</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="p-3">
                                            <div class="fs-3 fw-bold text-primary">{{ $stats['mobile'] }}</div>
                                            <div class="text-muted">متنقلة</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3">
                                            <div class="fs-3 fw-bold text-secondary">{{ $stats['fixed'] }}</div>
                                            <div class="text-muted">ثابتة</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 fw-bold">⚙️ حالة الخلاطات</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="p-2">
                                            <div class="fs-4 fw-bold text-success">{{ $stats['active'] }}</div>
                                            <div class="small text-muted">نشطة</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2">
                                            <div class="fs-4 fw-bold text-warning">{{ $stats['maintenance'] }}</div>
                                            <div class="small text-muted">صيانة</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2">
                                            @php
                                                $stopped = $stats['total'] - $stats['active'] - $stats['maintenance'];
                                            @endphp
                                            <div class="fs-4 fw-bold text-danger">{{ $stopped }}</div>
                                            <div class="small text-muted">متوقفة</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- نموذج حذف الخلاطة -->
<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
function deleteMixer(mixerId) {
    if (confirm('هل أنت متأكد من حذف هذه الخلاطة؟')) {
        const form = document.getElementById('delete-form');
        form.action = `/mixers/${mixerId}`;
        form.submit();
    }
}
</script>
@endsection