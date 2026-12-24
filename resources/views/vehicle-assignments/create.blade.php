@extends('layouts.app')
    
@section('title', 'تسجيل عهدة سيارات')
    
@section('content')
<style>
.search-input {
    padding: 6px 20px !important;
}

.main-container {
    display: grid;
    grid-template-columns: 70% 30%;
    gap: 20px;
    margin-bottom: 2rem;
}

.search-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    color: white;
}

.results-container {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 1rem;
    height: 500px;
    overflow-y: auto;
}

.selected-container {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    border-radius: 15px;
    padding: 1rem;
    height: 500px;
    overflow-y: auto;
    color: white;
}

.item-card {
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 1rem;
    margin-bottom: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.item-card:hover {
    border-color: #007bff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.item-card.selected {
    border-color: #28a745;
    background: #d4edda;
}

.stats-badge {
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
}

.search-input {
    border: none;
    border-radius: 10px;
    padding: 12px 20px;
    font-size: 1rem;
}

.employee-vehicles {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 8px;
    padding: 8px;
    margin-top: 8px;
}

.vehicle-badge {
    background: #17a2b8;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    margin: 2px;
}

.selected-item {
    background: white;
    border-radius: 8px;
    padding: 0.8rem;
    margin-bottom: 0.8rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #333;
}

.remove-item {
    color: #dc3545;
    cursor: pointer;
    padding: 5px;
    background: none;
    border: none;
}

.section-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
}

.empty-state {
    text-align: center;
    padding: 2rem;
    color: rgba(255,255,255,0.8);
}

.employee-section {
    margin-top: 2rem;
}

.person-badge {
    font-size: 0.7rem;
    padding: 3px 8px;
    margin-right: 5px;
}
</style>
    
<div class="container py-4">
    <div class="card-body" id="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="text-primary mb-1">
                        <i class="fas fa-car-side me-2"></i>تسجيل عهدة سيارات
                    </h2>
                    <p class="text-muted mb-0">اختر سيارات متعددة وشخص واحد (موظف أو مدير)</p>
                </div>
                <a href="{{ route('vehicle-assignments.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>رجوع للقائمة
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0">
                <i class="fas fa-plus-circle me-2"></i>نموذج تسجيل عهدة سيارات
            </h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('vehicle-assignments.store') }}" method="POST" id="assignmentForm">
                @csrf
                
                <!-- قسم السيارات -->
                <div class="section-title">
                    <i class="fas fa-car me-2"></i>اختيار السيارات
                </div>

                <div class="main-container">
                    <!-- الجزء الأيسر - البحث والنتائج -->
                    <div class="search-results">
                        <div class="search-section">
                            <div class="multi-select-info mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                اختر سيارات متعددة - انقر على السيارة لتحديدها
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" class="form-control search-input" 
                                           id="vehicleSearch" placeholder="ابحث برقم اللوحة، الموديل، أو اسم السيارة...">
                                </div>
                                <div class="col-md-4">
                                    <select class="form-control search-input" id="vehicleTypeFilter">
                                        <option value="">جميع الأنواع</option>
                                        <option value="light">سيارة عادية</option>
                                        <option value="heavy">نقليات ثقيلة</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <span class="stats-badge">
                                        <i class="fas fa-info-circle me-1"></i>
                                        متاح: <span id="availableCount">{{ $availableVehicles }}</span> سيارة
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="results-container">
                            <h6 class="text-muted mb-3">
                                <i class="fas fa-list me-1"></i>السيارات المتاحة
                            </h6>
                            <div id="vehicleList">
                                <!-- سيتم ملء هذا القسم بالنتائج -->
                            </div>
                        </div>
                    </div>

                    <!-- الجزء الأيمن - السيارات المختارة -->
                    <div class="selected-container">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">
                                <i class="fas fa-check-circle me-1"></i>السيارات المختارة
                                <span class="badge bg-light text-dark ms-1" id="selectedVehiclesCount">0</span>
                            </h6>
                            <button type="button" class="btn btn-light btn-sm" onclick="clearAllVehicles()">
                                <i class="fas fa-times me-1"></i>إلغاء الكل
                            </button>
                        </div>
                        
                        <div id="selectedVehiclesList">
                            <div class="empty-state">
                                <i class="fas fa-car fa-2x mb-2"></i>
                                <p>لم يتم اختيار أي سيارات بعد</p>
                            </div>
                        </div>
                        
                        <!-- حقل مخفي لحفظ الـ IDs -->
                        <div id="vehicle_ids_container">
                            <!-- سيتم إضافة الحقول هنا -->
                        </div>
                    </div>
                </div>
                
                <!-- قسم الأشخاص -->
                <div class="employee-section">
                    <div class="section-title">
                        <i class="fas fa-user me-2"></i>اختيار الشخص
                    </div>

                    <div class="main-container">
                        <!-- الجزء الأيسر - البحث والنتائج -->
                        <div class="search-results">
                <!-- 🔥 تحديث قسم الفلتر -->
                    <div class="search-section" style="background: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%);">
                        <div class="multi-select-info mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            اختر شخصاً واحداً (موظف أو مدير) - يمكن للشخص الحصول على أكثر من سيارة
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control search-input" 
                                       id="employeeSearch" placeholder="ابحث باسم الشخص، المسمى الوظيفي، أو القسم...">
                            </div>
                            <div class="col-md-3">
                                <select class="form-control search-input" id="projectFilter">
                                    <option value="">جميع المشاريع</option>
                                    @foreach($projects as $project)
                                        <option value="project_{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-control search-input" id="siteFilter">
                                    <option value="">جميع المواقع</option>
                                    @foreach($sites as $site)
                                        <option value="site_{{ $site->id }}">{{ $site->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12">
                                <span class="stats-badge">
                                    <i class="fas fa-users me-1"></i>
                                    إجمالي الأشخاص: {{ $allPeople->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                            <div class="results-container">
                                <h6 class="text-muted mb-3">
                                    <i class="fas fa-users me-1"></i>جميع الأشخاص
                                </h6>
                                <div id="employeeList">
                                    <!-- سيتم ملء هذا القسم بالنتائج -->
                                </div>
                            </div>
                        </div>

                        <!-- الجزء الأيمن - الشخص المختار -->
                        <div class="selected-container" style="background: linear-gradient(135deg, #fdbb2d 0%, #22c1c3 100%);">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">
                                    <i class="fas fa-check-circle me-1"></i>الشخص المختار
                                </h6>
                                <button type="button" class="btn btn-light btn-sm" onclick="clearEmployeeSelection()">
                                    <i class="fas fa-times me-1"></i>إلغاء
                                </button>
                            </div>
                            
                            <div id="selectedEmployeeInfo">
                                <div class="empty-state">
                                    <i class="fas fa-user fa-2x mb-2"></i>
                                    <p>لم يتم اختيار أي شخص بعد</p>
                                </div>
                            </div>
                            
                            <input type="hidden" name="person_selection_id" id="selected_employee_id">
                        </div>
                    </div>
                </div>
                
                <!-- تفاصيل الاستلام -->
                <div class="form-section mt-4">
                    <h5 class="text-primary">
                        <i class="fas fa-info-circle me-2"></i>تفاصيل التسجيل
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-calendar-alt me-1"></i>تاريخ استلام السيارة
                            </label>
                            <input type="date" class="form-control @error('assigned_date') is-invalid @enderror" 
                                   name="assigned_date" value="{{ old('assigned_date', date('Y-m-d')) }}" required>
                            @error('assigned_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-clock me-1"></i>تاريخ الإرجاع المتوقع
                            </label>
                            <input type="date" class="form-control @error('expected_return_date') is-invalid @enderror" 
                                   name="expected_return_date" value="{{ old('expected_return_date') }}">
                            @error('expected_return_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label class="form-label required-field">
                                <i class="fas fa-bullseye me-1"></i>الغرض من الاستلام
                            </label>
                            <textarea class="form-control @error('purpose') is-invalid @enderror" 
                                      name="purpose" rows="3" placeholder="الغرض من استخدام السيارة..." required>{{ old('purpose') }}</textarea>
                            @error('purpose')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label class="form-label">
                                <i class="fas fa-sticky-note me-1"></i>ملاحظات
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      name="notes" rows="2" placeholder="أي ملاحظات إضافية...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- أزرار الحفظ -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            @can('إضافة')
                            <button type="submit" class="btn btn-success btn-lg px-5" id="submitBtn" disabled>
                                <i class="fas fa-save me-2"></i>حفظ الاستلام
                            </button>
                            @endcan
                            <a href="{{ route('vehicle-assignments.index') }}" class="btn btn-secondary btn-lg px-5">
                                <i class="fas fa-times me-2"></i>إلغاء
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>  
</div>

<script>
// البيانات
const vehicles = @json($vehicles);
const allPeople = @json($allPeople);

// المتغيرات
let selectedVehicles = [];
let selectedEmployee = null;

// تهيئة الصفحة
document.addEventListener('DOMContentLoaded', function() {
    loadAllVehicles();
    loadAllEmployees();
    
    // إضافة مستمعين للأحداث
    document.getElementById('vehicleSearch').addEventListener('input', filterVehicles);
    document.getElementById('vehicleTypeFilter').addEventListener('change', filterVehicles);
    document.getElementById('employeeSearch').addEventListener('input', filterEmployees);
    document.getElementById('projectFilter').addEventListener('change', filterEmployees);
    document.getElementById('siteFilter').addEventListener('change', filterEmployees); // 🔥 الجديد

    
    // فحص النموذج عند التحميل
    checkFormCompletion();
});


// 🔥 تحديث الدالة لتشمل المشاريع والمواقع
function getEntityName(person) {
    if (person.project_name) {
        return `مشروع: ${person.project_name}`;
    } else if (person.site_name) {
        return `موقع: ${person.site_name}`;
    } else {
        return 'غير مرتبط';
    }
}


// تحميل جميع السيارات
function loadAllVehicles() {
    const vehicleList = document.getElementById('vehicleList');
    vehicleList.innerHTML = '';
    
    const availableVehicles = vehicles.filter(vehicle => {
        // التحقق من أن السيارة متاحة (لا توجد تعيينات نشطة)
        return !vehicle.has_active_assignment;
    });
    
    if (availableVehicles.length === 0) {
        vehicleList.innerHTML = `
            <div class="text-center py-4 text-muted">
                <i class="fas fa-car fa-2x mb-2"></i>
                <p>لا توجد سيارات متاحة حالياً</p>
            </div>
        `;
        return;
    }
    
    availableVehicles.forEach(vehicle => {
        vehicleList.appendChild(createVehicleCard(vehicle));
    });
}

// تحميل جميع الأشخاص
function loadAllEmployees() {
    const employeeList = document.getElementById('employeeList');
    employeeList.innerHTML = '';
    
    allPeople.forEach(person => {
        employeeList.appendChild(createEmployeeCard(person));
    });
}

// إنشاء بطاقة سيارة
function createVehicleCard(vehicle) {
    const div = document.createElement('div');
    div.className = 'item-card';
    div.dataset.vehicleId = vehicle.id;
    
    // التحقق إذا كانت السيارة مختارة
    if (selectedVehicles.some(v => v.id === vehicle.id)) {
        div.classList.add('selected');
    }
    
    div.onclick = () => toggleVehicleSelection(vehicle);
    
    div.innerHTML = `
        <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
                ${vehicle.photo_url ? 
                    `<img src="${vehicle.photo_url}" class="rounded" width="50" height="50" alt="صورة السيارة" onerror="this.style.display='none'">` :
                    `<div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-car text-white"></i>
                    </div>`
                }
            </div>
            <div class="flex-grow-1 ms-3">
                <h6 class="mb-1">${vehicle.name}</h6>
                <p class="mb-1 text-muted small">
                    <i class="fas fa-id-card me-1"></i>${vehicle.plate_number} - ${vehicle.chassis_number}
                    | <i class="fas fa-cog me-1"></i>${vehicle.model} - ${vehicle.year}
                </p>
                <div class="d-flex gap-2">
                    <span class="badge bg-info">${vehicle.mileage} كم</span>
                    <span class="badge bg-secondary">${getVehicleTypeArabic(vehicle.type)}</span>
                </div>
            </div>
            <div class="flex-shrink-0">
                ${selectedVehicles.some(v => v.id === vehicle.id) ? 
                    '<i class="fas fa-check-circle text-success" title="مختارة"></i>' : 
                    '<i class="fas fa-circle text-muted" title="متاحة"></i>'
                }
            </div>
        </div>
    `;
    return div;
}

// إنشاء بطاقة شخص
function createEmployeeCard(person) {
    const div = document.createElement('div');
    div.className = 'item-card';
    div.onclick = () => selectEmployee(person);
    
    const currentVehicles = person.current_vehicles_count || 0;
    const entityName = getEntityName(person); // 🔥 استخدام الدالة الجديدة
    
    // تمييز النوع (موظف/مدير)
    const typeBadge = person.type === 'board_member' ? 
        '<span class="badge bg-warning person-badge">مدير</span>' : 
        '<span class="badge bg-info person-badge">موظف</span>';
    
    let vehiclesInfo = '';
    if (currentVehicles > 0) {
        vehiclesInfo = `
            <div class="employee-vehicles">
                <small class="text-dark">
                    <i class="fas fa-car me-1"></i>
                    لديه ${currentVehicles} سيارة حالياً
                </small>
                ${person.current_vehicles_list && person.current_vehicles_list.length > 0 ? `
                    <div class="mt-1">
                        ${person.current_vehicles_list.map(vehicle => 
                            `<span class="vehicle-badge">${vehicle}</span>`
                        ).join('')}
                    </div>
                ` : ''}
            </div>
        `;
    } else {
        vehiclesInfo = `
            <small class="text-muted">
                <i class="fas fa-car me-1"></i>لا توجد سيارات معينة حالياً
            </small>
        `;
    }
    
    div.innerHTML = `
        <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
                ${person.photo_url ? 
                    `<img src="${person.photo_url}" class="rounded-circle" width="50" height="50" alt="صورة الشخص" onerror="this.style.display='none'">` :
                    `<div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-user text-white"></i>
                    </div>`
                }
            </div>
            <div class="flex-grow-1 ms-3">
                <h6 class="mb-1">${typeBadge} ${person.name}</h6>
                <p class="mb-1 text-muted small">
                    <i class="fas fa-briefcase me-1"></i>${person.job_title || 'غير محدد'}
                    | <i class="fas fa-building me-1"></i>${person.department?.name || 'غير محدد'}
                    ${entityName ? `| <i class="fas fa-map-marker-alt me-1"></i>${entityName}` : ''}
                </p>
                ${vehiclesInfo}
            </div>
            <div class="flex-shrink-0 text-primary">
                <i class="fas fa-plus-circle" title="يمكن إضافة سيارة"></i>
            </div>
        </div>
    `;
    
    return div;
}

// تبديل اختيار السيارة
function toggleVehicleSelection(vehicle) {
    const index = selectedVehicles.findIndex(v => v.id === vehicle.id);
    
    if (index === -1) {
        // إضافة السيارة للمختارة
        selectedVehicles.push(vehicle);
    } else {
        // إزالة السيارة من المختارة
        selectedVehicles.splice(index, 1);
    }
    
    updateVehicleSelectionUI();
    checkFormCompletion();
}

// تحديث واجهة اختيار السيارات
function updateVehicleSelectionUI() {
    // تحديث البطاقات
    document.querySelectorAll('#vehicleList .item-card').forEach(card => {
        const vehicleId = parseInt(card.dataset.vehicleId);
        if (selectedVehicles.some(v => v.id === vehicleId)) {
            card.classList.add('selected');
            const iconElement = card.querySelector('.flex-shrink-0 i');
            if (iconElement) {
                iconElement.className = 'fas fa-check-circle text-success';
            }
        } else {
            card.classList.remove('selected');
            const iconElement = card.querySelector('.flex-shrink-0 i');
            if (iconElement) {
                iconElement.className = 'fas fa-circle text-muted';
            }
        }
    });
    
    // تحديث قسم السيارات المختارة
    const selectedList = document.getElementById('selectedVehiclesList');
    const selectedCount = document.getElementById('selectedVehiclesCount');
    const container = document.getElementById('vehicle_ids_container');
    
    if (selectedVehicles.length > 0) {
        selectedCount.textContent = selectedVehicles.length;
        
        // تحديث قائمة السيارات المختارة
        selectedList.innerHTML = '';
        selectedVehicles.forEach(vehicle => {
            const vehicleItem = document.createElement('div');
            vehicleItem.className = 'selected-item';
            vehicleItem.innerHTML = `
                <div>
                    <strong>${vehicle.name}</strong>
                    <br>
                    <small>${vehicle.plate_number} | ${vehicle.model} | ${vehicle.chassis_number} | ${getVehicleTypeArabic(vehicle.type)}</small>
                </div>
                <button type="button" class="remove-item" onclick="removeVehicle(${vehicle.id})">
                    <i class="fas fa-times"></i>
                </button>
            `;
            selectedList.appendChild(vehicleItem);
        });
        
        // تحديث حقول الإدخال المخفية
        container.innerHTML = '';
        selectedVehicles.forEach(vehicle => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'vehicle_ids[]';
            input.value = vehicle.id;
            container.appendChild(input);
        });
    } else {
        selectedList.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-car fa-2x mb-2"></i>
                <p>لم يتم اختيار أي سيارات بعد</p>
            </div>
        `;
        container.innerHTML = '';
    }
}

// اختيار شخص
function selectEmployee(person) {
    selectedEmployee = person;
    
    // تحديث الواجهة
    const vehiclesInfo = person.current_vehicles_count > 0 ? 
        ` (لديه ${person.current_vehicles_count} سيارة حالياً)` : '';
    
    const entityName = getEntityName(person); // 🔥 استخدام الدالة الجديدة
    const personType = person.type === 'board_member' ? 'مدير' : 'موظف';
    
    document.getElementById('selectedEmployeeInfo').innerHTML = `
        <div class="selected-item">
            <div>
                <strong>${person.name} (${personType})</strong>
                <br>
                <small>${person.job_title || 'غير محدد'}</small>
                <br>
                <small>${person.department?.name || 'غير محدد'} ${entityName ? '| ' + entityName : ''}${vehiclesInfo}</small>
            </div>
        </div>
    `;
    document.getElementById('selected_employee_id').value = person.selection_id;
    
    checkFormCompletion();
}

// مسح اختيار الشخص
function clearEmployeeSelection() {
    selectedEmployee = null;
    document.getElementById('selectedEmployeeInfo').innerHTML = `
        <div class="empty-state">
            <i class="fas fa-user fa-2x mb-2"></i>
            <p>لم يتم اختيار أي شخص بعد</p>
        </div>
    `;
    document.getElementById('selected_employee_id').value = '';
    checkFormCompletion();
}

// إزالة سيارة محددة
function removeVehicle(vehicleId) {
    selectedVehicles = selectedVehicles.filter(v => v.id !== vehicleId);
    updateVehicleSelectionUI();
    checkFormCompletion();
}

// إلغاء اختيار جميع السيارات
function clearAllVehicles() {
    selectedVehicles = [];
    updateVehicleSelectionUI();
    checkFormCompletion();
}

// فلترة السيارات
function filterVehicles() {
    const searchTerm = document.getElementById('vehicleSearch').value.toLowerCase();
    const typeFilter = document.getElementById('vehicleTypeFilter').value;
    
    const filtered = vehicles.filter(vehicle => {
        const matchesSearch = (vehicle.name?.toLowerCase() || '').includes(searchTerm) ||
                      (vehicle.plate_number?.toLowerCase() || '').includes(searchTerm) ||
                      (vehicle.chassis_number?.toLowerCase() || '').includes(searchTerm) ||
                      (vehicle.model?.toLowerCase() || '').includes(searchTerm);
        
        const matchesType = !typeFilter || vehicle.type === typeFilter;
        const isAvailable = !vehicle.has_active_assignment;
        
        return matchesSearch && matchesType && isAvailable;
    });
    
    displayFilteredVehicles(filtered);
}

// فلترة الأشخاص
function filterEmployees() {
    const searchTerm = document.getElementById('employeeSearch').value.toLowerCase();
    const projectFilter = document.getElementById('projectFilter').value;
    const siteFilter = document.getElementById('siteFilter').value;
    
    const filtered = allPeople.filter(person => {
        const matchesSearch = (person.name?.toLowerCase() || '').includes(searchTerm) ||
                      (person.job_title?.toLowerCase() || '').includes(searchTerm) ||
                      (person.department?.name?.toLowerCase() || '').includes(searchTerm);
        
        // 🔥 فلترة المشاريع والمواقع
        let matchesProject = true;
        let matchesSite = true;
        
        if (projectFilter) {
            const projectId = projectFilter.replace('project_', '');
            matchesProject = person.project_id == projectId;
        }
        
        if (siteFilter) {
            const siteId = siteFilter.replace('site_', '');
            matchesSite = person.site_id == siteId;
        }
        
        return matchesSearch && matchesProject && matchesSite;
    });
    
    displayFilteredEmployees(filtered);
}

// عرض السيارات المفلترة
function displayFilteredVehicles(filteredVehicles) {
    const vehicleList = document.getElementById('vehicleList');
    vehicleList.innerHTML = '';
    
    if (filteredVehicles.length === 0) {
        vehicleList.innerHTML = `
            <div class="text-center py-4 text-muted">
                <i class="fas fa-search fa-2x mb-2"></i>
                <p>لا توجد سيارات تطابق معايير البحث</p>
            </div>
        `;
        return;
    }
    
    filteredVehicles.forEach(vehicle => {
        vehicleList.appendChild(createVehicleCard(vehicle));
    });
}

// عرض الأشخاص المفلترين
function displayFilteredEmployees(filteredEmployees) {
    const employeeList = document.getElementById('employeeList');
    employeeList.innerHTML = '';
    
    if (filteredEmployees.length === 0) {
        employeeList.innerHTML = `
            <div class="text-center py-4 text-muted">
                <i class="fas fa-search fa-2x mb-2"></i>
                <p>لا توجد أشخاص يطابقون معايير البحث</p>
            </div>
        `;
        return;
    }
    
    filteredEmployees.forEach(person => {
        employeeList.appendChild(createEmployeeCard(person));
    });
}
// ابحث عن الموظف حمزة ابراهيم الفيتوري
const hamza = allPeople.find(p => 
    p.name === 'حمزة ابراهيم الفيتوري' && p.type === 'employee'
);
console.log('حمزة ابراهيم في allPeople؟', hamza);// التحقق من اكتمال النموذج
function checkFormCompletion() {
    const submitBtn = document.getElementById('submitBtn');
    if (selectedVehicles.length > 0 && selectedEmployee) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = `<i class="fas fa-save me-2"></i>حفظ استلام ${selectedVehicles.length} سيارة`;
    } else {
        submitBtn.disabled = true;
        if (selectedVehicles.length === 0) {
            submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>اختر سيارات أولاً';
        } else if (!selectedEmployee) {
            submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>اختر شخصاً';
        }
    }
}

// دالة مساعدة للحصول على الاسم العربي لنوع السيارة
function getVehicleTypeArabic(type) {
    const types = {
        'light': 'سيارة عادية',
        'pickup': 'سيارة نقل', 
        'heavy': 'نقليات ثقيلة'
    };
    return types[type] || 'غير محدد';
}
</script>
@endsection