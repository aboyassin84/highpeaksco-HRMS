{{-- resources/views/custody/employees_grid.blade.php --}}
<div class="row g-4">
    @foreach($employees as $employee)
        @php
            $devicesCount = \App\Models\DeviceAssignment::where('employee_id', $employee->id)->whereNull('return_date')->count();
            $simCount = \App\Models\SimCard::where(function($q) use ($employee) {
                $q->where('employee_id', $employee->id)->orWhere('board_member_id', $employee->id);
            })->whereNotNull('assignment_date')->whereNull('return_date')->count();
            $carsCount = \App\Models\VehicleAssignment::where('employee_id', $employee->id)->whereNull('return_date')->count();
            $hasCensus = !is_null($employee->census_card_issue_date);
            $totalCustody = $devicesCount + $simCount + $carsCount + ($hasCensus ? 1 : 0);
        @endphp
        
        @if($totalCustody > 0)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="employee-premium-card" onclick="viewCustodyDetails({{ $employee->id }})">
                    <div class="card-glow"></div>
                    <div class="card-content">
                        <div class="card-header-premium">
                            <div class="employee-avatar-premium">
                                {{ mb_substr($employee->name, 0, 1) }}
                            </div>
                            <div class="employee-info">
                                <h6 class="employee-name">{{ $employee->name }}</h6>
                                <span class="employee-dept">{{ $employee->department->name ?? 'لا يوجد قسم' }}</span>
                            </div>
                        </div>
                        
                        <div class="card-body-premium">
                            <div class="project-info">
                                <i class="fas fa-project-diagram"></i>
                                <span>{{ optional($employee->project)->name ?? 'لا يوجد مشروع' }}</span>
                            </div>
                            
                            <div class="custody-badges">
                                @if($devicesCount > 0)
                                    <div class="badge-premium badge-devices">
                                        <i class="fas fa-laptop"></i>
                                        <span>{{ $devicesCount }}</span>
                                    </div>
                                @endif
                                @if($simCount > 0)
                                    <div class="badge-premium badge-sim">
                                        <i class="fas fa-sim-card"></i>
                                        <span>{{ $simCount }}</span>
                                    </div>
                                @endif
                                @if($carsCount > 0)
                                    <div class="badge-premium badge-cars">
                                        <i class="fas fa-car"></i>
                                        <span>{{ $carsCount }}</span>
                                    </div>
                                @endif
                                @if($hasCensus)
                                    <div class="badge-premium badge-census">
                                        <i class="fas fa-id-card"></i>
                                        <span>بطاقة</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="card-footer-premium">
                            <div class="total-custody">
                                <i class="fas fa-boxes"></i>
                                <span>إجمالي العهد</span>
                                <strong>{{ $totalCustody }}</strong>
                            </div>
                            <div class="view-details">
                                <span>عرض التفاصيل</span>
                                <i class="fas fa-arrow-left"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</div>

@if($employees->hasPages())
    <div class="pagination-premium-wrapper mt-5">
        {{ $employees->appends(request()->query())->links() }}
    </div>
@endif

@if($employees->count() == 0)
    <div class="empty-state">
        <div class="empty-state-icon">
            <i class="fas fa-box-open"></i>
        </div>
        <h5>لا توجد عهدة مسجلة</h5>
        <p>لم يتم العثور على أي عهدة للموظفين</p>
    </div>
@endif

<style>
/* Premium Employee Card */
.employee-premium-card {
    position: relative;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
}

.employee-premium-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 35px -10px rgba(102, 126, 234, 0.2);
}

.card-glow {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
    background-size: 200% 100%;
    animation: gradientMove 3s ease infinite;
}

@keyframes gradientMove {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.card-content {
    padding: 1.25rem;
}

.card-header-premium {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 1rem;
}

.employee-avatar-premium {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    font-weight: bold;
    color: white;
    transition: all 0.3s ease;
}

.employee-premium-card:hover .employee-avatar-premium {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.employee-name {
    margin: 0;
    font-size: 1rem;
    font-weight: 700;
    color: #1f2937;
}

.employee-dept {
    font-size: 0.7rem;
    color: #6b7280;
}

.card-body-premium {
    margin-bottom: 1rem;
}

.project-info {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    color: #6b7280;
    padding: 8px 0;
    border-bottom: 1px solid #f3f4f6;
    margin-bottom: 12px;
}

.project-info i {
    color: #667eea;
    font-size: 0.8rem;
}

.custody-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.badge-premium {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 25px;
    font-size: 0.7rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.badge-devices {
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    color: #3b82f6;
}

.badge-sim {
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    color: #10b981;
}

.badge-cars {
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    color: #f59e0b;
}

.badge-census {
    background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
    color: #8b5cf6;
}

.card-footer-premium {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 12px;
    border-top: 1px solid #f3f4f6;
}

.total-custody {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    color: #6b7280;
}

.total-custody strong {
    color: #667eea;
    font-size: 1rem;
    margin-right: 4px;
}

.view-details {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.7rem;
    color: #667eea;
    font-weight: 600;
    transition: all 0.3s ease;
}

.employee-premium-card:hover .view-details {
    gap: 10px;
}

/* Pagination */
.pagination-premium-wrapper {
    display: flex;
    justify-content: center;
}

.pagination {
    gap: 8px;
    flex-wrap: wrap;
}

.pagination .page-item .page-link {
    border: none;
    border-radius: 12px;
    padding: 10px 16px;
    color: #4b5563;
    background: white;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.pagination .page-item .page-link:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.pagination .page-item.disabled .page-link {
    background: #f9fafb;
    color: #d1d5db;
    cursor: not-allowed;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 25px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
}

.empty-state-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    color: #9ca3af;
}

.empty-state h5 {
    color: #4b5563;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #9ca3af;
    margin: 0;
}

/* Responsive */
@media (max-width: 768px) {
    .employee-avatar-premium {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .employee-name {
        font-size: 0.9rem;
    }
    
    .badge-premium {
        padding: 4px 10px;
        font-size: 0.65rem;
    }
    
    .total-custody {
        font-size: 0.7rem;
    }
    
    .view-details {
        font-size: 0.65rem;
    }
}
</style>