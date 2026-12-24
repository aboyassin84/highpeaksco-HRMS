{{-- resources/views/custody/index.blade.php --}}
@extends('layouts.app')

@section('title', 'تقرير العهد - جميع العهد')

@section('content')
<style>
    .custody-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .custody-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }
    .custody-type-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .type-device { background: #e3f2fd; color: #1565c0; }
    .type-sim { background: #e8f5e8; color: #2e7d32; }
    .type-car { background: #fff3e0; color: #ef6c00; }
    .type-census { background: #fce4ec; color: #c2185b; }
    
    .custody-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
    }
    .icon-device { background: #e3f2fd; color: #1976d2; }
    .icon-sim { background: #e8f5e8; color: #388e3c; }
    .icon-car { background: #fff3e0; color: #f57c00; }
    .icon-census { background: #fce4ec; color: #d81b60; }
    
    /* فلتر نوع العهدة */
    .custody-filter-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .custody-filter-btn {
        padding: 8px 20px;
        border-radius: 25px;
        border: 2px solid #e9ecef;
        background: white;
        color: #6c757d;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .custody-filter-btn:hover {
        transform: translateY(-2px);
    }
    .custody-filter-btn.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: transparent;
        color: white;
    }
    .custody-filter-btn[data-type="device"].active { background: linear-gradient(135deg, #1565c0, #1976d2); }
    .custody-filter-btn[data-type="sim"].active { background: linear-gradient(135deg, #2e7d32, #388e3c); }
    .custody-filter-btn[data-type="car"].active { background: linear-gradient(135deg, #ef6c00, #f57c00); }
    .custody-filter-btn[data-type="census"].active { background: linear-gradient(135deg, #c2185b, #d81b60); }
    
    /* زر تحميل المزيد */
    .load-more-container {
        text-align: center;
        margin-top: 30px;
    }
    .load-more-btn {
        padding: 12px 30px;
        border-radius: 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .load-more-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .load-more-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .filter-badge {
        background: rgba(255,255,255,0.3);
        border-radius: 20px;
        padding: 2px 8px;
        font-size: 0.7rem;
        margin-left: 5px;
    }
    
    .end-of-data {
        text-align: center;
        padding: 20px;
        color: #6c757d;
        display: none;
    }
    
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 0.8s linear infinite;
        margin-right: 8px;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .employee-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: bold;
    }
    
    /* روابط التنقل */
    .nav-link-icon {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 8px;
        background: #f8f9fa;
        color: #6c757d;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .nav-link-icon:hover {
        background: #e9ecef;
        color: #007bff;
    }
</style>

<div class="container-fluid py-4">
    <!-- عنوان الصفحة وروابط التنقل -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h2 class="text-primary mb-1">
                        <i class="fas fa-box me-2"></i>تقرير العهد
                    </h2>
                    <p class="text-muted mb-0">عرض جميع العهد للموظفين (أجهزة - شفرات - سيارات - بطاقات حصر)</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('devices.index') }}" class="nav-link-icon">
                        <i class="fas fa-laptop"></i> إدارة الأجهزة
                    </a>
                    <a href="{{ route('sim-cards.index') }}" class="nav-link-icon">
                        <i class="fas fa-sim-card"></i> إدارة الشفرات
                    </a>
                    <a href="{{ route('vehicle-assignments.index') }}" class="nav-link-icon">
                        <i class="fas fa-car"></i> إدارة السيارات
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- إحصائيات سريعة -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">الأجهزة</h6>
                            <h3 class="mb-0">{{ $stats['devices'] }}</h3>
                        </div>
                        <i class="fas fa-laptop fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">شفرات الموبايل</h6>
                            <h3 class="mb-0">{{ $stats['sim_cards'] }}</h3>
                        </div>
                        <i class="fas fa-sim-card fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-warning text-white shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">السيارات</h6>
                            <h3 class="mb-0">{{ $stats['cars'] }}</h3>
                        </div>
                        <i class="fas fa-car fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">بطاقات الحصر</h6>
                            <h3 class="mb-0">{{ $stats['census_cards'] }}</h3>
                        </div>
                        <i class="fas fa-id-card fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- الفلترة -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">المشروع</label>
                    <select id="projectFilter" class="form-select">
                        <option value="">جميع المشاريع</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">البحث باسم الموظف</label>
                    <input type="text" id="searchFilter" class="form-control" placeholder="اسم الموظف...">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="button" id="searchBtn" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i> بحث
                    </button>
                    <button type="button" id="resetBtn" class="btn btn-secondary">
                        <i class="fas fa-redo me-1"></i> إعادة تعيين
                    </button>
                </div>
            </div>
            
            <!-- فلتر نوع العهدة -->
            <div class="row mt-3">
                <div class="col-12">
                    <label class="form-label mb-2">نوع العهدة</label>
                    <div class="custody-filter-buttons">
                        <button type="button" class="custody-filter-btn active" data-type="all">
                            <i class="fas fa-box me-1"></i> الكل
                            <span class="filter-badge">{{ $allCustodyCount }}</span>
                        </button>
                        <button type="button" class="custody-filter-btn" data-type="device">
                            <i class="fas fa-laptop me-1"></i> أجهزة
                            <span class="filter-badge">{{ $stats['devices'] }}</span>
                        </button>
                        <button type="button" class="custody-filter-btn" data-type="sim">
                            <i class="fas fa-sim-card me-1"></i> شفرات
                            <span class="filter-badge">{{ $stats['sim_cards'] }}</span>
                        </button>
                        <button type="button" class="custody-filter-btn" data-type="car">
                            <i class="fas fa-car me-1"></i> سيارات
                            <span class="filter-badge">{{ $stats['cars'] }}</span>
                        </button>
                        <button type="button" class="custody-filter-btn" data-type="census">
                            <i class="fas fa-id-card me-1"></i> بطاقات حصر
                            <span class="filter-badge">{{ $stats['census_cards'] }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- حاوية عرض الموظفين -->
    <div id="employeesList">
        @include('custody.employees_list', ['employees' => $employees, 'custodyType' => 'all'])
    </div>
    
    <!-- زر تحميل المزيد -->
    <div class="load-more-container" id="loadMoreContainer" style="{{ $employees->hasMorePages() ? 'display: block;' : 'display: none;' }}">
        <button class="load-more-btn" id="loadMoreBtn">
            <i class="fas fa-arrow-down me-2"></i> تحميل المزيد
        </button>
    </div>
    
    <div class="end-of-data" id="endOfData">
        <i class="fas fa-check-circle me-2"></i> تم تحميل جميع العهد
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentPage = 1;
    let isLoading = false;
    let hasMore = {{ $employees->hasMorePages() ? 'true' : 'false' }};
    let currentCustodyType = 'all';
    let currentProject = '';
    let currentSearch = '';
    
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const loadMoreContainer = document.getElementById('loadMoreContainer');
    const endOfData = document.getElementById('endOfData');
    const employeesList = document.getElementById('employeesList');
    const projectFilter = document.getElementById('projectFilter');
    const searchFilter = document.getElementById('searchFilter');
    const searchBtn = document.getElementById('searchBtn');
    const resetBtn = document.getElementById('resetBtn');
    const custodyFilterBtns = document.querySelectorAll('.custody-filter-btn');
    
    // فلتر نوع العهدة
    custodyFilterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            custodyFilterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentCustodyType = this.dataset.type;
            currentPage = 1;
            hasMore = true;
            loadEmployees(true);
        });
    });
    
    // بحث
    searchBtn.addEventListener('click', function() {
        currentSearch = searchFilter.value;
        currentPage = 1;
        hasMore = true;
        loadEmployees(true);
    });
    
    // فلتر المشروع
    projectFilter.addEventListener('change', function() {
        currentProject = this.value;
        currentPage = 1;
        hasMore = true;
        loadEmployees(true);
    });
    
    // إعادة تعيين
    resetBtn.addEventListener('click', function() {
        projectFilter.value = '';
        searchFilter.value = '';
        currentProject = '';
        currentSearch = '';
        currentCustodyType = 'all';
        custodyFilterBtns.forEach(b => b.classList.remove('active'));
        document.querySelector('.custody-filter-btn[data-type="all"]').classList.add('active');
        currentPage = 1;
        hasMore = true;
        loadEmployees(true);
    });
    
    function loadEmployees(reset = false) {
        if (isLoading) return;
        isLoading = true;
        
        if (reset) {
            currentPage = 1;
            hasMore = true;
        }
        
        if (loadMoreBtn) {
            loadMoreBtn.disabled = true;
            loadMoreBtn.innerHTML = '<span class="loading-spinner"></span> جاري التحميل...';
        }
        
        let params = {
            page: currentPage,
            custody_type: currentCustodyType,
        };
        
        if (currentProject) params.project_id = currentProject;
        if (currentSearch) params.search = currentSearch;
        
        fetch(`{{ route('custody.load-more') }}?${new URLSearchParams(params)}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.html) {
                if (reset) {
                    employeesList.innerHTML = data.html;
                } else {
                    employeesList.insertAdjacentHTML('beforeend', data.html);
                }
                
                hasMore = data.has_more;
                
                if (hasMore) {
                    currentPage++;
                    loadMoreContainer.style.display = 'block';
                    endOfData.style.display = 'none';
                } else {
                    loadMoreContainer.style.display = 'none';
                    endOfData.style.display = 'block';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            employeesList.innerHTML = `
                <div class="col-12 text-center py-5">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        حدث خطأ في تحميل البيانات: ${error.message}
                    </div>
                </div>
            `;
        })
        .finally(() => {
            isLoading = false;
            if (loadMoreBtn) {
                loadMoreBtn.disabled = false;
                loadMoreBtn.innerHTML = '<i class="fas fa-arrow-down me-2"></i> تحميل المزيد';
            }
        });
    }
    
    function showLoading() {
        employeesList.innerHTML = `
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">جاري التحميل...</span>
                </div>
                <p class="mt-2 text-muted">جاري تحميل البيانات...</p>
            </div>
        `;
    }
    
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            loadEmployees(false);
        });
    }
    
    // تحميل تلقائي عند التمرير
    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting && hasMore && !isLoading && loadMoreContainer.style.display !== 'none') {
            loadEmployees(false);
        }
    }, { threshold: 0.5 });
    
    if (loadMoreContainer) {
        observer.observe(loadMoreContainer);
    }
});
</script>
@endsection