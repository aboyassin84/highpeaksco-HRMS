{{-- resources/views/HRMS/scaffolds/index.blade.php --}}
@extends('layouts.app')

@section('title', 'إدارة السقالات والجكات')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-tools me-2"></i> إدارة السقالات والجكات
            </h5>
            <div>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addItemModal">
                    <i class="fas fa-plus-circle me-1 text-success"></i> إضافة جديدة
                </button>
                <a href="{{ route('scaffolds.report') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-chart-bar me-1 text-warning"></i> تقرير
                </a>
                <a href="{{ route('scaffolds.assemblies.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-chart-bar me-1 text-warning"></i> التركيبات
                </a>
            </div>
        </div>
        
        <div class="card-body">
            {{-- إحصائيات سريعة --}}
            {{-- إحصائيات سريعة --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="alert alert-primary text-center">
            <h5>إجمالي الأصناف</h5>
            <h3>{{ $scaffolds->count() }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="alert alert-success text-center">
            <h5>سقالات</h5>
            <h3>{{ $scaffolds->where('category', 'scaffold')->count() }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="alert alert-info text-center">
            <h5>جكات / أخرى</h5>
            <h3>{{ $scaffolds->where('category', 'other')->count() }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="alert alert-warning text-center">
            <h5>المشاريع (بها أرصدة)</h5>
            <h3>{{ $projectsWithBalance ?? 0 }}</h3>
        </div>
    </div>
</div>

            {{-- فلتر --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" id="searchInput" class="form-control" placeholder="بحث...">
                </div>
                <div class="col-md-3">
                    <select id="categoryFilter" class="form-select">
                        <option value="">كل الأصناف</option>
                        <option value="scaffold">سقالات</option>
                        <option value="other">جكات</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>النوع</th>
                            <th>الاسم</th>
                            <th>الأبعاد</th>
                            <th>الرصيد</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($scaffolds as $index => $item)
                        <tr data-category="{{ $item->category }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($item->isScaffold())
                                    <span class="badge bg-primary">سقالة</span>
                                @else
                                    <span class="badge bg-info">جاكة</span>
                                @endif
                            </td>
                            <td>
                                {{ $item->name }}
                                @if($item->description)
                                    <br><small class="text-muted">{{ Str::limit($item->description, 30) }}</small>
                                @endif
                            </td>
                            <td>{{ $item->dimensions ?? '-' }}</td>
                            <td>
                                @php
                                    $totalBalance = $item->balances->sum('quantity');
                                @endphp
                                <span class="fw-bold">{{ number_format($totalBalance) }}</span>
                                <button class="btn btn-sm btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#balanceModal{{ $item->id }}">
                                    <i class="fas fa-chart-line"></i>
                                </button>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#transferModal{{ $item->id }}">
                                    <i class="fas fa-exchange-alt"></i>
                                </button>
                                <a href="{{ route('scaffolds.movements', $item->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-history"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- مودال إضافة جديد --}}
{{-- ========================================== --}}
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>إضافة جديدة</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('scaffolds.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">النوع</label>
                        <select name="category" id="addCategory" class="form-select" required>
                            <option value="scaffold">سقالة</option>
                            <option value="other">جاكة / أخرى</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div id="addDimensionsDiv">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">الطول (م)</label>
                                <input type="number" step="0.01" name="length" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">العرض (م)</label>
                                <input type="number" step="0.01" name="width" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">الارتفاع (م)</label>
                                <input type="number" step="0.01" name="height" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- مودالات التعديل لكل صنف --}}
@foreach($scaffolds as $item)
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>تعديل: {{ $item->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('scaffolds.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">النوع</label>
                        <select name="category" class="form-select" required>
                            <option value="scaffold" {{ $item->category == 'scaffold' ? 'selected' : '' }}>سقالة</option>
                            <option value="other" {{ $item->category == 'other' ? 'selected' : '' }}>جاكة / أخرى</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">الطول (م)</label>
                            <input type="number" step="0.01" name="length" class="form-control" value="{{ $item->length }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">العرض (م)</label>
                            <input type="number" step="0.01" name="width" class="form-control" value="{{ $item->width }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">الارتفاع (م)</label>
                            <input type="number" step="0.01" name="height" class="form-control" value="{{ $item->height }}">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="2">{{ $item->description }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-warning">تحديث</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- مودال حذف --}}
<div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-trash me-2"></i>تأكيد الحذف</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف <strong>{{ $item->name }}</strong>؟</p>
                @if($item->balances->sum('quantity') > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> تنبيه: هذا الصنف لديه رصيد ({{ number_format($item->balances->sum('quantity')) }}) لا يمكن حذفه.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                @if($item->balances->sum('quantity') == 0)
                    <form action="{{ route('scaffolds.destroy', $item->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">حذف</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- مودال الرصيد --}}
<div class="modal fade" id="balanceModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-chart-line me-2"></i>تحديث رصيد: {{ $item->name }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('scaffolds.update-balance') }}" method="POST">
                @csrf
                <input type="hidden" name="scaffold_id" value="{{ $item->id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اختر المشروع</label>
                        <select name="project_id" class="form-select" required>
                            <option value="">-- اختر --</option>
                            @foreach($projects as $project)
                                @php
                                    $currentBalance = $item->balances->where('project_id', $project->id)->first();
                                    $quantity = $currentBalance ? $currentBalance->quantity : 0;
                                @endphp
                                <option value="{{ $project->id }}" data-current="{{ $quantity }}">
                                    {{ $project->name }} (الرصيد الحالي: {{ number_format($quantity) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الكمية الجديدة</label>
                        <input type="number" name="quantity" class="form-control" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">السبب</label>
                        <textarea name="reason" class="form-control" rows="2" placeholder="سبب التعديل..."></textarea>
                    </div>
                     <div class="mb-3">
                        <label class="form-label">اسم المستلم</label>
                        <input type="text" name="receiver_name" class="form-control" placeholder="اسم الشخص المستلم / المسؤول">
                        <small class="text-muted">اختياري</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">تحديث</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- مودال نقل --}}
{{-- مودال نقل --}}
<div class="modal fade" id="transferModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-exchange-alt me-2"></i>نقل: {{ $item->name }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('scaffolds.transfer') }}" method="POST">
                @csrf
                <input type="hidden" name="scaffold_id" value="{{ $item->id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">من مشروع</label>
                        <select name="from_project_id" class="form-select" required>
                            <option value="">-- اختر --</option>
                            @foreach($projects as $project)
                                @php
                                    $balance = $item->balances->where('project_id', $project->id)->first();
                                    $quantity = $balance ? $balance->quantity : 0;
                                @endphp
                                @if($quantity > 0)
                                    <option value="{{ $project->id }}" data-balance="{{ $quantity }}">
                                        {{ $project->name }} (الرصيد: {{ number_format($quantity) }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">إلى مشروع</label>
                        <select name="to_project_id" class="form-select" required>
                            <option value="">-- اختر --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الكمية</label>
                        <input type="number" name="quantity" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">السبب</label>
                        <textarea name="reason" class="form-control" rows="2" placeholder="سبب النقل..."></textarea>
                    </div>
                    
                    {{-- ✅ حقلين منفصلين --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-danger">👤 اسم المسلّم (من المشروع)</label>
                            <input type="text" name="delivered_by" class="form-control" placeholder="الذي سلم الكمية">
                            <small class="text-muted">الشخص المسؤول في مشروع المصدر</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-success">👤 اسم المستلِم (إلى المشروع)</label>
                            <input type="text" name="received_by" class="form-control" placeholder="الذي استلم الكمية">
                            <small class="text-muted">الشخص المسؤول في مشروع الوجهة</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">نقل</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script>
// فلتر البحث
document.getElementById('searchInput')?.addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
    });
});

// فلتر التصنيف
document.getElementById('categoryFilter')?.addEventListener('change', function() {
    let category = this.value;
    let rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        if (!category || row.dataset.category === category) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// إظهار/إخفاء الأبعاد حسب النوع
document.getElementById('addCategory')?.addEventListener('change', function() {
    let dimensionsDiv = document.getElementById('addDimensionsDiv');
    if (this.value === 'scaffold') {
        dimensionsDiv.style.display = 'block';
    } else {
        dimensionsDiv.style.display = 'none';
    }
});
</script>

<style>
.table th, .table td {
    vertical-align: middle;
}
.btn-sm {
    margin: 2px;
}
.modal-header .btn-close {
    background-color: rgba(255,255,255,0.3);
    border-radius: 50%;
}
</style>
@endsection