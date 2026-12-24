@if($employees->count() > 0)
<div class="row">
    @foreach($employees as $employee)
    @php
        $rating = $employee->rating_data;
        $levelClass = $rating['level']['class'];
        $levelText = $rating['level']['text'];
        $borderColor = $levelClass == 'success' ? '#27ae60' : ($levelClass == 'primary' ? '#1a73e8' : ($levelClass == 'info' ? '#16a085' : '#c0392b'));
    @endphp
    <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
        <div class="card rating-card h-100 shadow-sm" 
             data-employee-id="{{ $employee->id }}" 
             style="cursor: pointer; border-right: 4px solid {{ $borderColor }}; border-radius: 8px;">
            <div class="card-body" style="padding: 10px;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="mb-0" style="font-size: 14px;">{{ $employee->name }}</h6>
                        <small class="text-muted" style="font-size: 9px;">#{{ $employee->id }}</small>
                    </div>
                    <div class="text-center">
                        <div class="rating-score" style="font-size: 20px; font-weight: bold; color: {{ $borderColor }};">{{ $rating['score'] }}<small style="font-size: 10px;">%</small></div>
                    </div>
                </div>
                
                <div class="mb-2">
                    <span class="badge" style="background: {{ $borderColor }}20; color: {{ $borderColor }}; padding: 2px 8px; border-radius: 20px; font-size: 10px;">
                        {{ $levelText }}
                    </span>
                    <span class="float-end text-muted small" style="font-size: 9px;">{{ Str::limit($employee->department->name ?? '-', 15) }}</span>
                </div>
                
                <div class="progress mb-2" style="height: 4px; background: #eee;">
                    <div class="progress-bar" style="width: {{ $rating['score'] }}%; background: {{ $borderColor }};"></div>
                </div>
                
                <div style="display: flex; gap: 6px; margin-bottom: 6px;">
                    <div style="flex: 1; text-align: center; background: #f8f9fa; padding: 3px; border-radius: 6px;">
                        <div style="font-size: 14px; font-weight: bold; color: #c0392b;">{{ $rating['total_absences'] ?? 0 }}</div>
                        <div style="font-size: 8px;">غياب</div>
                    </div>
                    <div style="flex: 1; text-align: center; background: #f8f9fa; padding: 3px; border-radius: 6px;">
                        <div style="font-size: 14px; font-weight: bold; color: #e67e22;">{{ $rating['total_late_days'] ?? 0 }}</div>
                        <div style="font-size: 8px;">تأخير</div>
                    </div>
                </div>
                
                <div class="text-center">
                    <small class="text-muted" style="font-size: 8px;">
                        غياب: {{ $rating['absence_rate'] ?? 0 }}% | تأخير: {{ $rating['late_rate'] ?? 0 }}%
                    </small>
                </div>
                
                <div class="mt-2 text-center">
                    <span class="badge bg-secondary" style="font-size: 8px; padding: 2px 6px;">👆 اضغط للتفاصيل</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="text-center mt-3 text-muted">
    <small>📊 إجمالي الموظفين: {{ $employees->count() }} | التقييم بناءً على آخر 6 أشهر</small>
</div>
@else
<div class="alert alert-info text-center">
    لا يوجد موظفين مطابقين لمعايير البحث
</div>
@endif