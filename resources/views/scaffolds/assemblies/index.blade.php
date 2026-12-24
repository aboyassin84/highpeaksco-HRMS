{{-- resources/views/scaffolds/assemblies/index.blade.php --}}
@extends('layouts.app')

@section('title', 'إدارة التركيبات (BOM)')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-cubes me-2"></i> إدارة التركيبات (الأصناف المركبة)
            </h5>
            <div>
                <button type="button" class="btn btn-light btn-sm" onclick="openCreateModal()">
                    <i class="fas fa-plus-circle me-1 text-success"></i> تركيبة جديدة
                </button>
                <a href="{{ route('scaffolds.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-tools me-1"></i> الأصناف
                </a>
                <a href="{{ route('scaffolds.report.assemblies') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-chart-bar me-1 text-warning"></i> التقرير
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <div id="assembliesList">
                @if($assemblies->count() == 0)
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        لا توجد تركيبات حالياً. 
                        <button class="btn btn-link" onclick="openCreateModal()">أنشئ تركيبة جديدة</button>
                    </div>
                @else
                    <div class="row">
                        @foreach($assemblies as $assembly)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <strong>
                                                <i class="fas fa-cube me-1"></i>
                                                {{ $assembly->name }}
                                            </strong>
                                            <span class="badge bg-light text-dark">
                                                {{ $assembly->isScaffold() ? 'سقالة' : 'جاكة' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        @if($assembly->description)
                                            <div class="mb-3">
                                                <small class="text-muted">الوصف:</small>
                                                <p class="mb-2">{{ $assembly->description }}</p>
                                            </div>
                                        @endif
                                        
                                        <div>
                                            <small class="text-muted">المكونات:</small>
                                            <div class="table-responsive mt-2">
                                                <table class="table table-sm table-bordered">
                                                    <thead class="table-light">
                                                        <tr><th>الاسم</th><th>الكمية</th></tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($assembly->components as $comp)
                                                            <tr>
                                                                <td>{{ $comp->component->name }}</td>
                                                                <td class="text-center">{{ number_format($comp->quantity) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                    <tfoot class="table-light">
                                                        <td><td class="fw-bold">الإجمالي</td>
                                                            <td class="text-center fw-bold">{{ number_format($assembly->components->sum('quantity')) }}</td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white">
                                        <div class="btn-group w-100">
                                            <button type="button" class="btn btn-sm btn-warning" onclick="openEditModal({{ $assembly->id }})">
                                                <i class="fas fa-edit me-1"></i> تعديل
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="openDeleteModal({{ $assembly->id }}, '{{ $assembly->name }}')">
                                                <i class="fas fa-trash me-1"></i> حذف
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- مودال إنشاء / تعديل تركيبة --}}
<div class="modal fade" id="assemblyModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" id="modalHeader">
                <h5 class="modal-title">
                    <i class="fas fa-cubes me-2"></i>
                    <span id="modalTitle">إنشاء تركيبة جديدة</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="assemblyForm">
                @csrf
                <input type="hidden" name="assembly_id" id="assembly_id">
                <div class="modal-body">
                    <div class="card mb-3">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-info-circle me-2"></i> بيانات الصنف المركب
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-bold">الاسم <span class="text-danger">*</span></label>
                                    <input type="text" name="assembly_name" id="assembly_name" class="form-control" required placeholder="مثال: سقالة مصرية">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">النوع <span class="text-danger">*</span></label>
                                    <select name="assembly_category" id="assembly_category" class="form-select" required>
                                        <option value="scaffold">سقالة</option>
                                        <option value="other">جاكة / أخرى</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="form-label">الوصف</label>
                                    <textarea name="assembly_description" id="assembly_description" class="form-control" rows="2" placeholder="وصف الصنف المركب..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-list me-2"></i> المكونات</span>
                            <button type="button" class="btn btn-light btn-sm" onclick="addComponentRow()">
                                <i class="fas fa-plus-circle text-success me-1"></i> إضافة مكون
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="componentsContainer"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save me-1"></i> حفظ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- مودال حذف --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف التركيبة <strong id="deleteAssemblyName"></strong>؟</p>
                <div class="alert alert-warning">
                    سيتم حذف التركيبة فقط، ولن يتم حذف الأصناف المكونة.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">حذف</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let componentIndex = 0;
let deleteAssemblyId = null;
const allScaffolds = @json($allScaffolds);

console.log('========== بداية تحميل الصفحة ==========');
console.log('عدد الأصناف المتاحة:', allScaffolds.length);
console.log('قائمة الأصناف المتاحة:', allScaffolds);

function getScaffoldsOptions(selectedId = null) {
    console.log('getScaffoldsOptions called with selectedId:', selectedId);
    let options = '<option value="">-- اختر المكون --</option>';
    for (let i = 0; i < allScaffolds.length; i++) {
        const scaffold = allScaffolds[i];
        let selected = (selectedId !== null && scaffold.id == selectedId) ? 'selected' : '';
        options += `<option value="${scaffold.id}" ${selected}>
            ${scaffold.name} (${scaffold.category == 'scaffold' ? 'سقالة' : 'جاكة'})
        </option>`;
    }
    console.log('Generated options length:', options.length);
    return options;
}

function addComponentRow(componentId = null, quantity = 1) {
    console.log('addComponentRow called with:', {componentId, quantity});
    
    const container = document.getElementById('componentsContainer');
    if (!container) {
        console.error('componentsContainer not found!');
        return;
    }
    
    const rowId = 'row_' + Date.now() + '_' + componentIndex++;
    
    const row = document.createElement('div');
    row.className = 'row component-row mb-2';
    row.id = rowId;
    
    const optionsHtml = getScaffoldsOptions(componentId);
    
    row.innerHTML = `
        <div class="col-md-8">
            <select class="form-select component-select" data-row-id="${rowId}" required>
                ${optionsHtml}
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" class="form-control component-quantity" placeholder="الكمية" min="1" value="${quantity}" required>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-danger btn-sm w-100 remove-row" onclick="removeComponentRow('${rowId}')">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(row);
    
    // التحقق من أن الـ select عكس القيمة الصحيحة
    const select = row.querySelector('.component-select');
    if (select && componentId !== null) {
        select.value = componentId;
        console.log('Set select value to:', select.value);
        console.log('Selected option text:', select.options[select.selectedIndex]?.text);
    }
    
    console.log('Row added with ID:', rowId);
}

function removeComponentRow(rowId) {
    console.log('removeComponentRow called for:', rowId);
    const row = document.getElementById(rowId);
    if (row) row.remove();
}

function clearComponents() {
    console.log('clearComponents called');
    const container = document.getElementById('componentsContainer');
    if (container) container.innerHTML = '';
    componentIndex = 0;
}

function openCreateModal() {
    console.log('openCreateModal called');
    document.getElementById('modalTitle').innerText = 'إنشاء تركيبة جديدة';
    document.getElementById('modalHeader').className = 'modal-header bg-success text-white';
    document.getElementById('assembly_id').value = '';
    document.getElementById('assembly_name').value = '';
    document.getElementById('assembly_category').value = 'scaffold';
    document.getElementById('assembly_description').value = '';
    clearComponents();
    addComponentRow();
    new bootstrap.Modal(document.getElementById('assemblyModal')).show();
}

function openEditModal(assemblyId) {
    console.log('========== openEditModal called for ID:', assemblyId, '==========');
    
    const url = '{{ url('/scaffolds/assemblies') }}/' + assemblyId + '/json';
    console.log('Fetching URL:', url);
    
    fetch(url, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', JSON.stringify(data, null, 2));
        
        if (data.success) {
            const assembly = data.assembly;
            console.log('Assembly name:', assembly.name);
            console.log('Assembly components:', assembly.components);
            
            document.getElementById('modalTitle').innerText = 'تعديل: ' + assembly.name;
            document.getElementById('modalHeader').className = 'modal-header bg-warning text-white';
            document.getElementById('assembly_id').value = assembly.id;
            document.getElementById('assembly_name').value = assembly.name;
            document.getElementById('assembly_category').value = assembly.category;
            document.getElementById('assembly_description').value = assembly.description || '';
            
            clearComponents();
            
            if (assembly.components && assembly.components.length > 0) {
                console.log('عدد المكونات:', assembly.components.length);
                for (let i = 0; i < assembly.components.length; i++) {
                    const comp = assembly.components[i];
                    console.log(`المكون ${i+1}:`, {component_id: comp.component_id, quantity: comp.quantity});
                    addComponentRow(comp.component_id, comp.quantity);
                }
            } else {
                console.log('لا توجد مكونات، إضافة صف فارغ');
                addComponentRow();
            }
            
            new bootstrap.Modal(document.getElementById('assemblyModal')).show();
        } else {
            console.error('Response success false:', data.message);
            Swal.fire('خطأ', data.message || 'حدث خطأ', 'error');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        Swal.fire('خطأ', 'حدث خطأ في تحميل البيانات: ' + error.message, 'error');
    });
}

function openDeleteModal(assemblyId, assemblyName) {
    console.log('openDeleteModal called for:', assemblyId, assemblyName);
    deleteAssemblyId = assemblyId;
    document.getElementById('deleteAssemblyName').innerText = assemblyName;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// إرسال النموذج
document.getElementById('assemblyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    console.log('Form submitted');
    
    const assemblyId = document.getElementById('assembly_id').value;
    const isEdit = assemblyId !== '';
    console.log('isEdit:', isEdit, 'assemblyId:', assemblyId);
    
    const rows = document.querySelectorAll('.component-row');
    const components = [];
    let hasError = false;
    let selectedValues = [];
    
    rows.forEach(row => {
        const select = row.querySelector('.component-select');
        const quantity = row.querySelector('.component-quantity');
        
        if (select.value && quantity.value) {
            if (selectedValues.includes(select.value)) {
                hasError = true;
                select.classList.add('is-invalid');
            } else {
                selectedValues.push(select.value);
                select.classList.remove('is-invalid');
                components.push({
                    id: parseInt(select.value),
                    quantity: parseInt(quantity.value)
                });
            }
        }
    });
    
    console.log('Components collected:', components);
    
    if (hasError) {
        Swal.fire('خطأ', 'لا يمكن إضافة نفس المكون مرتين', 'error');
        return;
    }
    
    if (components.length === 0) {
        Swal.fire('خطأ', 'يجب إضافة مكون واحد على الأقل', 'error');
        return;
    }
    
    const data = {
        assembly_name: document.getElementById('assembly_name').value,
        assembly_category: document.getElementById('assembly_category').value,
        assembly_description: document.getElementById('assembly_description').value || '',
        components: components
    };
    
    console.log('Data to send:', data);
    
    let url = isEdit 
        ? '{{ url('/scaffolds/assemblies/update') }}/' + assemblyId
        : '{{ url('/scaffolds/assemblies/store') }}';
    let method = isEdit ? 'PUT' : 'POST';
    
    console.log('URL:', url, 'Method:', method);
    
    fetch(url, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        console.log('Submit response:', data);
        if (data.success) {
            Swal.fire('نجاح', data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('assemblyModal')).hide();
            location.reload();
        } else {
            Swal.fire('خطأ', data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Submit error:', error);
        Swal.fire('خطأ', 'حدث خطأ في الاتصال', 'error');
    });
});

// تأكيد الحذف
document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    console.log('Confirm delete clicked for ID:', deleteAssemblyId);
    if (!deleteAssemblyId) return;
    
    const url = '{{ url('/scaffolds/assemblies/delete') }}/' + deleteAssemblyId;
    
    fetch(url, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Delete response:', data);
        if (data.success) {
            Swal.fire('نجاح', data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            location.reload();
        } else {
            Swal.fire('خطأ', data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
        Swal.fire('خطأ', 'حدث خطأ في الاتصال', 'error');
    });
});

console.log('========== انتهى تحميل الصفحة ==========');
</script>

<style>
.component-row {
    transition: all 0.3s ease;
    padding: 5px 0;
}
.component-row:hover {
    background-color: #f8f9fa;
    border-radius: 8px;
}
.is-invalid {
    border-color: #dc3545 !important;
}
</style>
@endsection