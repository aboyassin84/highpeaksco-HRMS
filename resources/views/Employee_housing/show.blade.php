@extends('layouts.app')

@section('title', $housing->name)

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    /* ============================================
       المتغيرات العامة
       ============================================ */
    :root {
        --primary: #667eea;
        --primary-dark: #5568d3;
        --secondary: #764ba2;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --info: #3b82f6;
        --text-dark: #1e293b;
        --text-medium: #475569;
        --text-light: #64748b;
        --border: #e2e8f0;
        --bg-soft: #f8fafc;
        --radius: 14px;
        --radius-sm: 10px;
        --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ============================================
       Header السكن
       ============================================ */
    .housing-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        border-radius: var(--radius);
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.25);
    }

    .housing-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 60%);
        pointer-events: none;
    }

    .housing-header h2 {
        font-weight: 800;
        margin-bottom: 0.35rem;
        font-size: 1.75rem;
    }

    .housing-header .project-name {
        opacity: 0.85;
        font-size: 0.95rem;
    }

    .housing-stats {
        display: flex;
        gap: 2rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .stat-item {
        text-align: center;
        min-width: 80px;
    }

    .stat-number {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.8rem;
        opacity: 0.85;
        margin-top: 0.25rem;
    }

    /* ============================================
       بطاقة الشقة
       ============================================ */
    .apartment-card {
        background: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 100%);
        border-radius: var(--radius);
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 2px solid var(--border);
        transition: var(--transition);
    }

    .apartment-card:hover {
        border-color: var(--primary);
        box-shadow: 0 12px 40px rgba(102, 126, 234, 0.18);
    }

    .apartment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px dashed #cbd5e1;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .apartment-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .apartment-icon {
        width: 52px;
        height: 52px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        box-shadow: 0 4px 14px rgba(102, 126, 234, 0.3);
    }

    .apartment-info h5 {
        margin: 0;
        font-weight: 700;
        color: var(--text-dark);
        font-size: 1.15rem;
    }

    .apartment-info small {
        color: var(--text-light);
        font-size: 0.85rem;
    }

    /* ============================================
       أزرار الطباعة
       ============================================ */
    .btn-print-apartment {
        background: linear-gradient(135deg, var(--success), #059669);
        color: white;
        border: none;
        border-radius: var(--radius-sm);
        padding: 0.45rem 1rem;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: var(--transition);
        box-shadow: 0 3px 12px rgba(16, 185, 129, 0.3);
        cursor: pointer;
    }

    .btn-print-apartment:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.45);
        color: white;
    }

    .room-print-btn {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        border: 1px solid var(--border);
        background: white;
        color: var(--text-medium);
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
        padding: 0;
    }

    .room-print-btn:hover {
        background: var(--success);
        border-color: var(--success);
        color: white;
        transform: scale(1.12);
    }

    /* ============================================
       شبكة الغرف
       ============================================ */
    .floor-plan {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1rem;
    }

    .room-card {
        background: white;
        border-radius: var(--radius-sm);
        border: 2px solid var(--border);
        overflow: hidden;
        transition: var(--transition);
    }

    .room-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.1);
    }

    .room-card.room-full {
        border-color: #fca5a5;
        background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
    }

    .room-card.room-available {
        border-color: #86efac;
        background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
    }

    .room-card.room-empty {
        border-color: var(--border);
        border-style: dashed;
    }

    .room-header {
        padding: 0.75rem 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f1f5f9;
        gap: 0.5rem;
    }

    .room-number {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .room-door {
        width: 28px;
        height: 28px;
        background: linear-gradient(135deg, #8B4513, #D2691E);
        border-radius: 6px 6px 0 0;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .room-door::after {
        content: '';
        width: 6px;
        height: 6px;
        background: #FFD700;
        border-radius: 50%;
        position: absolute;
        right: 4px;
        top: 50%;
        transform: translateY(-50%);
    }

    .room-number-text {
        font-weight: 700;
        color: var(--text-dark);
        font-size: 0.92rem;
    }

    .room-status-badge {
        font-size: 0.7rem;
        padding: 0.25rem 0.6rem;
        border-radius: 20px;
        font-weight: 700;
    }

    .badge-full {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .badge-available {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }

    .badge-empty {
        background: #f8fafc;
        color: #64748b;
        border: 1px solid var(--border);
    }

    /* ============================================
       شريط السعة
       ============================================ */
    .capacity-section {
        padding: 0.75rem 1rem;
    }

    .capacity-bar-container {
        background: #f1f5f9;
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
        margin-bottom: 0.35rem;
    }

    .capacity-bar {
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }

    .capacity-bar.low {
        background: linear-gradient(90deg, #22c55e, #4ade80);
    }

    .capacity-bar.medium {
        background: linear-gradient(90deg, #f59e0b, #fbbf24);
    }

    .capacity-bar.high {
        background: linear-gradient(90deg, #ef4444, #f87171);
    }

    .capacity-text {
        display: flex;
        justify-content: space-between;
        font-size: 0.72rem;
        color: var(--text-light);
        font-weight: 600;
    }

    /* ============================================
       الأسرّة
       ============================================ */
    .beds-section {
        padding: 0.5rem 1rem;
    }

    .beds-container {
        display: flex;
        flex-wrap: wrap;
        gap: 0.3rem;
        margin-bottom: 0.5rem;
    }

    .bed {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 700;
        position: relative;
        cursor: pointer;
        transition: var(--transition);
    }

    .bed.occupied {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        border: 2px solid #93c5fd;
    }

    .bed.occupied:hover {
        transform: scale(1.15);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        z-index: 10;
    }

    .bed.empty {
        background: var(--bg-soft);
        color: #cbd5e1;
        border: 2px dashed var(--border);
    }

    .bed-tooltip {
        display: none;
        position: absolute;
        bottom: 110%;
        left: 50%;
        transform: translateX(-50%);
        background: var(--text-dark);
        color: white;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        font-size: 0.75rem;
        white-space: nowrap;
        z-index: 1000;
    }

    .bed-tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 5px solid transparent;
        border-top-color: var(--text-dark);
    }

    .bed:hover .bed-tooltip {
        display: block;
    }

    /* ============================================
       قائمة الموظفين
       ============================================ */
    .employee-list {
        padding: 0 1rem 0.75rem;
    }

    .employee-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.45rem 0.65rem;
        background: var(--bg-soft);
        border-radius: 8px;
        margin-bottom: 0.3rem;
        border: 1px solid var(--border);
        transition: var(--transition);
    }

    .employee-item:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .employee-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 0;
        flex: 1;
    }

    .employee-avatar {
        width: 30px;
        height: 30px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.7rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .employee-name-wrapper {
        display: flex;
        flex-direction: column;
        min-width: 0;
        flex: 1;
    }

    .employee-name {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--text-medium);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .employee-job {
        font-size: 0.68rem;
        color: var(--primary);
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 1px;
    }

    .employee-actions {
        display: flex;
        gap: 0.25rem;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .employee-item:hover .employee-actions {
        opacity: 1;
    }

    .action-btn {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        cursor: pointer;
        transition: var(--transition);
    }

    .action-btn:hover {
        transform: scale(1.12);
    }

    .btn-move {
        background: #fef3c7;
        color: #d97706;
    }

    .btn-transfer {
        background: #dbeafe;
        color: #2563eb;
    }

    .btn-remove {
        background: #fef2f2;
        color: #dc2626;
    }

    /* ============================================
       Footer الغرفة
       ============================================ */
    .room-footer {
        padding: 0.75rem 1rem;
        border-top: 1px solid #f1f5f9;
    }

    .room-btn {
        width: 100%;
        padding: 0.5rem;
        border-radius: 8px;
        border: none;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.3rem;
    }

    .room-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .room-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .btn-add-employee {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
    }

    .btn-add-employee:hover:not(:disabled) {
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    /* ============================================
       Empty State
       ============================================ */
    .empty-room-state {
        text-align: center;
        padding: 1.5rem;
        color: #94a3b8;
    }

    .empty-room-state i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    /* ============================================
       Select2 تخصيص
       ============================================ */
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 8px !important;
        border: 2px solid var(--border) !important;
        min-height: 42px !important;
        padding: 4px !important;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 34px !important;
        padding-left: 12px !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        border-radius: 8px !important;
        border: 2px solid var(--border) !important;
        margin-top: 4px !important;
    }

    .select2-container--bootstrap-5 .select2-results__option--selected {
        background-color: var(--primary) !important;
    }

    /* ============================================
       Modal تخصيص
       ============================================ */
    .modal-content {
        border-radius: var(--radius) !important;
        border: none !important;
        overflow: hidden;
    }

    .modal-header {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        border: none;
        padding: 1.25rem 1.5rem;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        border-top: 1px solid #f1f5f9;
        padding: 1rem 1.5rem;
    }

    /* ============================================
       Capacity Row
       ============================================ */
    .capacity-row {
        background: var(--bg-soft);
        border-radius: var(--radius-sm);
        padding: 0.75rem;
        margin-bottom: 0.75rem;
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .capacity-row .room-label {
        min-width: 120px;
        font-weight: 600;
        color: var(--text-medium);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .capacity-row input {
        border-radius: 8px;
        border: 2px solid var(--border);
        padding: 0.4rem 0.75rem;
        width: 80px;
        text-align: center;
        font-weight: 600;
    }

    .capacity-row input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    /* ============================================
       Responsive
       ============================================ */
    @media (max-width: 768px) {
        .housing-stats {
            gap: 1rem;
        }

        .floor-plan {
            grid-template-columns: 1fr;
        }

        .employee-actions {
            opacity: 1;
        }

        .apartment-header {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- ============================================
         Header السكن
         ============================================ -->
    <div class="housing-header">
        <div class="d-flex justify-content-between align-items-start position-relative flex-wrap gap-3" style="z-index: 1;">
            <div>
                <h2>🏢 {{ $housing->name }}</h2>
                <p class="project-name mb-0">{{ $housing->project->name ?? 'بدون مشروع' }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#editHousingModal"
                        style="border-radius: 8px; font-weight: 600;">
                    ✏️ تعديل
                </button>
                <a href="{{ route('Employee_housing.index') }}" class="btn btn-outline-light btn-sm"
                   style="border-radius: 8px; font-weight: 600;">
                    ⬅ رجوع
                </a>
            </div>
        </div>
        <div class="housing-stats position-relative" style="z-index: 1;">
            <div class="stat-item">
                <div class="stat-number">{{ $housing->apartments->count() }}</div>
                <div class="stat-label">شقة</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $housing->apartments->sum(fn($a) => $a->rooms->count()) }}</div>
                <div class="stat-label">غرفة</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $housing->apartments->sum(fn($a) => $a->rooms->sum(fn($r) => $r->employees->count())) }}</div>
                <div class="stat-label">موظف</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $housing->apartments->sum(fn($a) => $a->rooms->sum(fn($r) => $r->capacity)) }}</div>
                <div class="stat-label">سعة كلية</div>
            </div>
        </div>
    </div>

    <!-- ============================================
         Alerts
         ============================================ -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" style="border-radius: 12px;" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" style="border-radius: 12px;" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- ============================================
         تفاصيل وملاحظات
         ============================================ -->
    @if($housing->details || $housing->notes)
        <div class="row mb-4">
            @if($housing->details)
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                        <div class="card-body">
                            <h6 class="text-primary"><i class="fas fa-info-circle me-2"></i>تفاصيل</h6>
                            <p class="mb-0 text-muted">{{ $housing->details }}</p>
                        </div>
                    </div>
                </div>
            @endif
            @if($housing->notes)
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                        <div class="card-body">
                            <h6 class="text-warning"><i class="fas fa-sticky-note me-2"></i>ملاحظات</h6>
                            <p class="mb-0 text-muted">{{ $housing->notes }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- ============================================
         الشقق والغرف
         ============================================ -->
    @foreach($housing->apartments as $apartment)
    <div class="apartment-card" data-apartment-id="{{ $apartment->id }}">
        <!-- Apartment Header -->
        <div class="apartment-header">
            <div class="apartment-title">
                <div class="apartment-icon">🏠</div>
                <div class="apartment-info">
                    <h5>{{ $apartment->name }}</h5>
                    <small>
                        {{ $apartment->rooms->count() }} غرف •
                        {{ $apartment->rooms->sum(fn($r) => $r->employees->count()) }} موظف •
                        {{ $apartment->rooms->sum(fn($r) => $r->capacity) }} سعة
                    </small>
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <!-- ✅ زر طباعة الشقة -->
                <button type="button" class="btn-print-apartment"
                        onclick="printApartment({{ $apartment->id }})"
                        title="طباعة تقرير هذه الشقة">
                    🖨️ طباعة الشقة
                </button>
                <button class="btn btn-sm btn-outline-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#editApartmentModal{{ $apartment->id }}"
                        style="border-radius: 8px; font-weight: 600;">
                    ⚙️ تعديل الغرف
                </button>
            </div>
        </div>

        <!-- Floor Plan -->
        @if($apartment->rooms->count() > 0)
        <div class="floor-plan">
            @foreach($apartment->rooms as $room)
            @php
                $occupancyPercent = $room->capacity > 0 ? ($room->current_occupancy / $room->capacity) * 100 : 0;
                $roomStatus = $room->current_occupancy == 0 ? 'empty' : ($room->is_full ? 'full' : 'available');
                $capacityClass = $occupancyPercent >= 100 ? 'high' : ($occupancyPercent >= 50 ? 'medium' : 'low');
            @endphp
            <div class="room-card room-{{ $roomStatus }}" data-room-id="{{ $room->id }}">
                <!-- Room Header -->
                <div class="room-header">
                    <div class="room-number">
                        <div class="room-door"></div>
                        <span class="room-number-text">غرفة {{ $room->room_number }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <!-- ✅ زر طباعة الغرفة -->
                        <button type="button" class="room-print-btn"
                                onclick="printRoom({{ $room->id }})"
                                title="طباعة تقرير الغرفة">
                            🖨️
                        </button>
                        <span class="room-status-badge badge-{{ $roomStatus }}">
                            @if($roomStatus == 'full')
                                ممتلئة
                            @elseif($roomStatus == 'available')
                                متاحة
                            @else
                                فارغة
                            @endif
                        </span>
                    </div>
                </div>

                <!-- Capacity Bar -->
                <div class="capacity-section">
                    <div class="capacity-bar-container">
                        <div class="capacity-bar {{ $capacityClass }}" style="width: {{ min($occupancyPercent, 100) }}%"></div>
                    </div>
                    <div class="capacity-text">
                        <span>{{ $room->current_occupancy }} / {{ $room->capacity }}</span>
                        <span>{{ round($occupancyPercent) }}%</span>
                    </div>
                </div>

                <!-- Beds Visual -->
                @if($room->capacity > 0 && $room->capacity <= 12)
                <div class="beds-section">
                    <div class="beds-container">
                        @for($i = 1; $i <= $room->capacity; $i++)
                            @if($i <= $room->current_occupancy)
                                @php $emp = $room->employees[$i-1] ?? null; @endphp
                                <div class="bed occupied" title="{{ $emp ? $emp->name : '' }}">
                                    {{ $i }}
                                    @if($emp)
                                        <div class="bed-tooltip">{{ $emp->name }}</div>
                                    @endif
                                </div>
                            @else
                                <div class="bed empty">{{ $i }}</div>
                            @endif
                        @endfor
                    </div>
                </div>
                @endif

                <!-- Employee List -->
                @if($room->employees->count() > 0)
                <div class="employee-list">
                    @foreach($room->employees as $employee)
                    <div class="employee-item" data-job-title="{{ $employee->job_title ?? '' }}">
                        <div class="employee-info">
                            <div class="employee-avatar">
                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                            </div>
                            <div class="employee-name-wrapper">
                                <span class="employee-name">{{ $employee->name }}</span>
                                @if($employee->job_title)
                                    <span class="employee-job">{{ $employee->job_title }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="employee-actions">
                            <button class="action-btn btn-move"
                                    onclick="transferEmployee({{ $employee->employeeHousing->first()->id }})"
                                    title="نقل داخل السكن">
                                🔄
                            </button>
                            <button class="action-btn btn-transfer"
                                    onclick="transferToOtherHousing({{ $employee->employeeHousing->first()->id }})"
                                    title="نقل لسكن آخر">
                                🏢
                            </button>
                            <button class="action-btn btn-remove"
                                    onclick="removeEmployee({{ $employee->employeeHousing->first()->id }})"
                                    title="إزالة">
                                ✕
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="employee-list">
                    <div class="empty-room-state">
                        <i>🛏️</i>
                        <small>لا يوجد موظفين</small>
                    </div>
                </div>
                @endif

                <!-- Room Footer -->
                <div class="room-footer">
                    <button class="room-btn btn-add-employee"
                            onclick="assignEmployee({{ $room->id }})"
                            {{ $room->is_full ? 'disabled' : '' }}>
                        ➕ إضافة موظف
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-room-state" style="padding: 3rem;">
            <i style="font-size: 3rem;">🏚️</i>
            <h6 class="mt-2">لا توجد غرف في هذه الشقة</h6>
            <button class="btn btn-primary btn-sm mt-2"
                    data-bs-toggle="modal"
                    data-bs-target="#editApartmentModal{{ $apartment->id }}">
                إضافة غرف
            </button>
        </div>
        @endif
    </div>
    @endforeach
</div>

<!-- ============================================= -->
<!-- Modal تعديل السكن -->
<!-- ============================================= -->
<div class="modal fade" id="editHousingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('Employee_housing.update', $housing->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">✏️ تعديل السكن</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">اسم السكن <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="{{ $housing->name }}" required
                               style="border-radius: 8px; border: 2px solid var(--border);">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">تفاصيل</label>
                        <textarea class="form-control" name="details" rows="2"
                                  style="border-radius: 8px; border: 2px solid var(--border);">{{ $housing->details }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">ملاحظات</label>
                        <textarea class="form-control" name="notes" rows="2"
                                  style="border-radius: 8px; border: 2px solid var(--border);">{{ $housing->notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">إلغاء</button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 8px;">💾 حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- Modal تعديل غرف الشقة -->
<!-- ============================================= -->
@foreach($housing->apartments as $apartment)
<div class="modal fade" id="editApartmentModal{{ $apartment->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('Employee_housing.apartment.update-rooms', $apartment->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">⚙️ تعديل غرف {{ $apartment->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-4">
                        <label class="form-label fw-bold">عدد الغرف <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="total_rooms"
                               value="{{ $apartment->rooms->count() }}" min="0" max="10"
                               id="totalRooms{{ $apartment->id }}"
                               onchange="updateRoomCapacityFields({{ $apartment->id }})" required
                               style="border-radius: 8px; border: 2px solid var(--border);">
                        <small class="text-muted mt-1 d-block">
                            ⚠️ عند التخفيض سيتم حذف الغرف الفارغة فقط
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">🏠 سعة كل غرفة (عدد الموظفين)</label>
                        <div id="roomCapacityContainer{{ $apartment->id }}" class="mt-2">
                            @foreach($apartment->rooms as $room)
                            <div class="capacity-row room-capacity-row" data-room-id="{{ $room->id }}">
                                <div class="room-label">
                                    🛏️ غرفة {{ $room->room_number }}
                                    @if($room->current_occupancy > 0)
                                        <span class="badge bg-warning text-dark" style="font-size: 0.65rem;">{{ $room->current_occupancy }} مسجل</span>
                                    @endif
                                </div>
                                <input type="number"
                                       name="capacities[{{ $room->id }}]"
                                       value="{{ $room->capacity }}"
                                       min="1" max="20"
                                       required>
                                <small class="text-muted">
                                    @if($room->current_occupancy > 0)
                                        <span class="text-warning">⚠️ لا تقل عن {{ $room->current_occupancy }}</span>
                                    @else
                                        <span class="text-success">✅ فارغة</span>
                                    @endif
                                </small>
                            </div>
                            @endforeach
                        </div>
                        <small class="text-muted mt-2 d-block">💡 غير السعة لكل غرفة حسب عدد الموظفين المسموح لهم</small>
                    </div>

                    <div class="alert alert-info border-0" style="border-radius: 10px;">
                        <i class="fas fa-info-circle me-1"></i>
                        <small>عند إضافة غرف جديدة، سيتم تعيين السعة الافتراضية 4 موظفين</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">إلغاء</button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 8px;">💾 حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- ============================================= -->
<!-- Modal تسجيل موظف -->
<!-- ============================================= -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="assignForm" action="{{ route('Employee_housing.assign') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">➕ تسجيل موظف في الغرفة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="room_id" id="assignRoomId">
                    <div class="mb-3">
                        <label class="form-label fw-bold">اختر الموظف <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-control select2" id="assignEmployeeSelect" required>
                            <option value="">اختر موظف</option>
                            @foreach($availableEmployees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->name }}
                                    @if($employee->project_id)
                                        ({{ $employee->project->name ?? 'بدون مشروع' }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @if($availableEmployees->isEmpty())
                            <small class="text-danger">⚠️ جميع الموظفين مسجلين بالفعل في سكن</small>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">إلغاء</button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 8px;">➕ تسجيل</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- Modal نقل موظف (نفس السكن) -->
<!-- ============================================= -->
<div class="modal fade" id="transferModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="transferForm" action="{{ route('Employee_housing.transfer') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">🔄 نقل موظف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="employee_housing_id" id="transferEmployeeHousingId">
                    <div class="mb-3">
                        <label class="form-label fw-bold">الغرفة الجديدة <span class="text-danger">*</span></label>
                        <select name="new_room_id" class="form-control select2" id="transferRoomSelect" required>
                            @foreach($housing->apartments as $apartment)
                                <optgroup label="🏠 {{ $apartment->name }}">
                                    @foreach($apartment->rooms as $room)
                                        <option value="{{ $room->id }}"
                                                {{ $room->is_full ? 'disabled' : '' }}>
                                            غرفة {{ $room->room_number }}
                                            ({{ $room->current_occupancy }}/{{ $room->capacity }})
                                            {{ $room->is_full ? '❌ ممتلئة' : '' }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">إلغاء</button>
                    <button type="submit" class="btn btn-warning" style="border-radius: 8px;">🔄 نقل</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- Modal نقل موظف لسكن آخر -->
<!-- ============================================= -->
<div class="modal fade" id="transferOtherModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="transferOtherForm" action="{{ route('Employee_housing.transfer.other') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">🔄 نقل موظف إلى سكن آخر</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="employee_housing_id" id="transferOtherEmployeeHousingId">

                    <div class="mb-3">
                        <label class="form-label fw-bold">اختر السكن الجديد <span class="text-danger">*</span></label>
                        <select name="new_housing_id" class="form-control select2" id="newHousingSelect" required>
                            <option value="">اختر السكن</option>
                            @foreach($otherHousing as $h)
                                <option value="{{ $h->id }}">
                                    {{ $h->name }}
                                    ({{ $h->project->name ?? 'بدون مشروع' }})
                                    @if($h->project_id != $housing->project_id)
                                        ⚠️ مشروع مختلف
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">اختر الشقة <span class="text-danger">*</span></label>
                        <select name="new_apartment_id" class="form-control select2" id="newApartmentSelect" required>
                            <option value="">اختر السكن أولاً</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">اختر الغرفة <span class="text-danger">*</span></label>
                        <select name="new_room_id" class="form-control select2" id="newRoomSelect" required>
                            <option value="">اختر الشقة أولاً</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">إلغاء</button>
                    <button type="submit" class="btn btn-info" style="border-radius: 8px;">🏢 نقل للسكن الجديد</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- Scripts -->
<!-- ============================================= -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
// =============================================
// تهيئة Select2
// =============================================
$(document).ready(function() {
    function initSelect2(selector, parent) {
        if ($(selector).hasClass('select2-hidden-accessible')) {
            $(selector).select2('destroy');
        }
        $(selector).select2({
            theme: 'bootstrap-5',
            width: '100%',
            dropdownParent: parent || $('body'),
            language: {
                noResults: function() { return "لا توجد نتائج"; },
                searching: function() { return "جاري البحث..."; }
            },
            placeholder: $(selector).data('placeholder') || 'اختر...'
        });
    }

    $('.select2').each(function() {
        const parent = $(this).closest('.modal');
        initSelect2(this, parent.length ? parent : null);
    });

    $('.modal').on('shown.bs.modal', function() {
        $(this).find('.select2').each(function() {
            initSelect2(this, $(this).closest('.modal'));
        });
    });

    $('.modal').on('hidden.bs.modal', function() {
        $(this).find('.select2').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
        });
    });
});

// =============================================
// تسجيل موظف
// =============================================
function assignEmployee(roomId) {
    document.getElementById('assignRoomId').value = roomId;
    new bootstrap.Modal(document.getElementById('assignModal')).show();

    setTimeout(function() {
        if ($('#assignEmployeeSelect').hasClass('select2-hidden-accessible')) {
            $('#assignEmployeeSelect').select2('destroy');
        }
        $('#assignEmployeeSelect').select2({
            theme: 'bootstrap-5',
            width: '100%',
            dropdownParent: $('#assignModal'),
            placeholder: 'اختر الموظف',
            language: {
                noResults: function() { return "لا توجد نتائج"; },
                searching: function() { return "جاري البحث..."; }
            }
        });
    }, 100);
}

// =============================================
// نقل موظف (نفس السكن)
// =============================================
function transferEmployee(employeeHousingId) {
    document.getElementById('transferEmployeeHousingId').value = employeeHousingId;
    new bootstrap.Modal(document.getElementById('transferModal')).show();

    setTimeout(function() {
        if ($('#transferRoomSelect').hasClass('select2-hidden-accessible')) {
            $('#transferRoomSelect').select2('destroy');
        }
        $('#transferRoomSelect').select2({
            theme: 'bootstrap-5',
            width: '100%',
            dropdownParent: $('#transferModal'),
            language: {
                noResults: function() { return "لا توجد نتائج"; },
                searching: function() { return "جاري البحث..."; }
            }
        });
    }, 100);
}

// =============================================
// نقل موظف لسكن آخر
// =============================================
function transferToOtherHousing(employeeHousingId) {
    document.getElementById('transferOtherEmployeeHousingId').value = employeeHousingId;

    const aptSelect = document.getElementById('newApartmentSelect');
    const roomSelect = document.getElementById('newRoomSelect');

    aptSelect.innerHTML = '<option value="">اختر السكن أولاً</option>';
    roomSelect.innerHTML = '<option value="">اختر الشقة أولاً</option>';
    aptSelect.disabled = true;
    roomSelect.disabled = true;

    new bootstrap.Modal(document.getElementById('transferOtherModal')).show();

    setTimeout(function() {
        ['#newHousingSelect', '#newApartmentSelect', '#newRoomSelect'].forEach(function(sel) {
            if ($(sel).hasClass('select2-hidden-accessible')) {
                $(sel).select2('destroy');
            }
            $(sel).select2({
                theme: 'bootstrap-5',
                width: '100%',
                dropdownParent: $('#transferOtherModal'),
                language: {
                    noResults: function() { return "لا توجد نتائج"; },
                    searching: function() { return "جاري البحث..."; }
                }
            });
        });
    }, 100);
}

// =============================================
// إخراج موظف
// =============================================
function removeEmployee(employeeHousingId) {
    if(confirm('هل أنت متأكد من إخراج هذا الموظف من السكن؟')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('Employee_housing.remove') }}";
        form.innerHTML = `
            @csrf
            <input type="hidden" name="employee_housing_id" value="${employeeHousingId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

// =============================================
// تحديث حقول سعة الغرف
// =============================================
function updateRoomCapacityFields(apartmentId) {
    const totalRoomsInput = document.getElementById('totalRooms' + apartmentId);
    const totalRooms = parseInt(totalRoomsInput.value) || 0;
    const container = document.getElementById('roomCapacityContainer' + apartmentId);
    const currentRows = container.querySelectorAll('.room-capacity-row').length;

    if (totalRooms < currentRows) {
        const rows = container.querySelectorAll('.room-capacity-row');
        let occupiedCount = 0;
        rows.forEach(row => {
            if (row.querySelector('.bg-warning')) occupiedCount++;
        });

        if (totalRooms < (currentRows - occupiedCount)) {
            alert('❌ لا يمكن حذف غرفة بها موظفين!');
            totalRoomsInput.value = currentRows;
            return;
        }
    }

    if (totalRooms > currentRows) {
        for (let i = currentRows + 1; i <= totalRooms; i++) {
            const div = document.createElement('div');
            div.className = 'capacity-row room-capacity-row';
            div.dataset.roomId = 'new_' + i;
            div.innerHTML = `
                <div class="room-label">
                    🛏️ غرفة ${i}
                    <span class="badge bg-success" style="font-size: 0.65rem;">جديدة</span>
                </div>
                <input type="number" name="new_capacities[${i}]" value="4" min="1" max="20" required>
                <small class="text-success">✅ جديدة</small>
            `;
            container.appendChild(div);
        }
    } else if (totalRooms < currentRows) {
        const rows = container.querySelectorAll('.room-capacity-row');
        const rowsToRemove = currentRooms - totalRooms;
        let removed = 0;

        for (let i = rows.length - 1; i >= 0 && removed < rowsToRemove; i--) {
            if (!rows[i].querySelector('.bg-warning')) {
                rows[i].remove();
                removed++;
            }
        }
    }
}

// =============================================
// جلب الشقق والغرف عند تغيير السكن
// =============================================
$(document).ready(function() {
    $(document).on('change', '#newHousingSelect', function() {
        const housingId = $(this).val();
        const apartmentSelect = $('#newApartmentSelect');
        const roomSelect = $('#newRoomSelect');

        if (!housingId) {
            apartmentSelect.html('<option value="">اختر السكن أولاً</option>').prop('disabled', true);
            roomSelect.html('<option value="">اختر الشقة أولاً</option>').prop('disabled', true);
            return;
        }

        apartmentSelect.html('<option value="">⏳ جاري تحميل الشقق...</option>').prop('disabled', true);
        roomSelect.html('<option value="">اختر الشقة أولاً</option>').prop('disabled', true);

        let url = '{{ route("Employee_housing.apartments", ":id") }}'.replace(':id', housingId);

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                let options = '<option value="">اختر الشقة</option>';
                if (data.apartments && data.apartments.length > 0) {
                    data.apartments.forEach(function(apartment) {
                        options += `<option value="${apartment.id}">${apartment.name} (${apartment.rooms_count} غرف)</option>`;
                    });
                    apartmentSelect.prop('disabled', false);
                } else {
                    options = '<option value="">⚠️ لا توجد شقق في هذا السكن</option>';
                }
                apartmentSelect.html(options);
                roomSelect.html('<option value="">اختر الشقة أولاً</option>').prop('disabled', true);

                ['#newApartmentSelect', '#newRoomSelect'].forEach(function(sel) {
                    try { $(sel).select2('destroy'); } catch(e) {}
                    $(sel).select2({
                        theme: 'bootstrap-5',
                        width: '100%',
                        dropdownParent: $('#transferOtherModal'),
                        language: {
                            noResults: function() { return "لا توجد نتائج"; },
                            searching: function() { return "جاري البحث..."; }
                        }
                    });
                });
            },
            error: function(xhr) {
                console.error('خطأ في جلب الشقق:', xhr);
                apartmentSelect.html('<option value="">❌ حدث خطأ</option>').prop('disabled', true);
            }
        });
    });

    $(document).on('change', '#newApartmentSelect', function() {
        const apartmentId = $(this).val();
        const roomSelect = $('#newRoomSelect');

        if (!apartmentId) {
            roomSelect.html('<option value="">اختر الشقة أولاً</option>').prop('disabled', true);
            return;
        }

        roomSelect.html('<option value="">⏳ جاري تحميل الغرف...</option>').prop('disabled', true);

        let url = '{{ route("Employee_housing.rooms", ":id") }}'.replace(':id', apartmentId);

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                let options = '<option value="">اختر الغرفة</option>';
                if (data.rooms && data.rooms.length > 0) {
                    data.rooms.forEach(function(room) {
                        const isFull = room.current_occupancy >= room.capacity;
                        const status = isFull ? '❌ ممتلئة' : '✅ متاحة';
                        const disabled = isFull ? 'disabled' : '';
                        options += `<option value="${room.id}" ${disabled}>غرفة ${room.room_number} (${room.current_occupancy}/${room.capacity}) ${status}</option>`;
                    });
                    roomSelect.prop('disabled', false);
                } else {
                    options = '<option value="">⚠️ لا توجد غرف في هذه الشقة</option>';
                }
                roomSelect.html(options);

                try { roomSelect.select2('destroy'); } catch(e) {}
                roomSelect.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    dropdownParent: $('#transferOtherModal'),
                    placeholder: 'اختر الغرفة',
                    language: {
                        noResults: function() { return "لا توجد نتائج"; },
                        searching: function() { return "جاري البحث..."; }
                    }
                });
            },
            error: function(xhr) {
                console.error('خطأ في جلب الغرف:', xhr);
                roomSelect.html('<option value="">❌ حدث خطأ</option>').prop('disabled', true);
            }
        });
    });
});

// =============================================
// ✅ طباعة الشقة
// =============================================
function printApartment(apartmentId) {
    const aptCard = document.querySelector(`.apartment-card[data-apartment-id="${apartmentId}"]`);
    if (!aptCard) {
        alert('❌ لم يتم العثور على بيانات الشقة');
        return;
    }

    const aptName = aptCard.querySelector('.apartment-info h5')?.textContent.trim() || 'شقة';
    const aptMeta = aptCard.querySelector('.apartment-info small')?.textContent.trim() || '';
    const housingName = document.querySelector('.housing-header h2')?.textContent.replace('🏢', '').trim() || '';
    const projectName = document.querySelector('.housing-header .project-name')?.textContent.trim() || '';

    let roomsHtml = '';
    const roomCards = aptCard.querySelectorAll('.room-card');

    if (roomCards.length === 0) {
        roomsHtml = '<div class="no-data">لا توجد غرف في هذه الشقة</div>';
    } else {
        roomCards.forEach((roomCard, idx) => {
            const roomNumber = roomCard.querySelector('.room-number-text')?.textContent.trim() || `غرفة ${idx + 1}`;
            const capacityText = roomCard.querySelector('.capacity-text span:first-child')?.textContent.trim() || '';
            const percentText = roomCard.querySelector('.capacity-text span:last-child')?.textContent.trim() || '0%';

            const employees = [];
            roomCard.querySelectorAll('.employee-item').forEach(item => {
                const name = item.querySelector('.employee-name')?.textContent.trim();
                const jobTitle = item.dataset.jobTitle || item.querySelector('.employee-job')?.textContent.trim() || '';
                if (name) employees.push({ name, jobTitle });
            });

            let statusClass = 'status-empty', statusText = 'فارغة', statusIcon = '🟢';
            if (roomCard.classList.contains('room-full')) {
                statusClass = 'status-full'; statusText = 'ممتلئة'; statusIcon = '🔴';
            } else if (roomCard.classList.contains('room-available')) {
                statusClass = 'status-partial'; statusText = 'متاحة'; statusIcon = '🟡';
            }

            const [occupied, capacity] = capacityText.split('/').map(s => s.trim());

            roomsHtml += `
                <div class="print-room-card ${statusClass}">
                    <div class="print-room-header">
                        <div class="print-room-title">
                            <span>${statusIcon}</span>
                            <strong>${roomNumber}</strong>
                            <span class="print-status-badge">${statusText}</span>
                        </div>
                        <div class="print-room-capacity">
                            <span>المقيمين: <strong>${occupied || 0}</strong></span>
                            <span>السعة: <strong>${capacity || 0}</strong></span>
                            <span>النسبة: <strong>${percentText}</strong></span>
                        </div>
                    </div>
                    <div class="print-room-employees">
                        ${employees.length > 0
                            ? employees.map((emp, i) => `
                                <div class="print-emp-item">
                                    <span class="emp-num">${i + 1}.</span>
                                    <span class="emp-name">${emp.name}</span>
                                    ${emp.jobTitle ? `<span class="emp-job-tag">${emp.jobTitle}</span>` : ''}
                                </div>
                            `).join('')
                            : '<div class="print-empty-msg">🛏️ لا يوجد موظفين في هذه الغرفة</div>'
                        }
                    </div>
                </div>
            `;
        });
    }

    const totalRooms = roomCards.length;
    const totalEmployees = aptCard.querySelectorAll('.employee-item').length;
    const totalCapacity = (aptMeta.match(/(\d+)\s*سعة/) || [])[1] || totalEmployees;

    openPrintWindow(`تقرير شقة — ${aptName}`, `
        <div class="print-page">
            <header class="print-header">
                <div class="header-right">
                    <div class="logo-circle">🏢</div>
                    <div>
                        <h1>${housingName || 'تقرير السكن'}</h1>
                        <p>${projectName}</p>
                    </div>
                </div>
                <div class="header-left">
                    <div class="report-title">تقرير شقة</div>
                    <div class="report-date">${new Date().toLocaleDateString('ar-LY', { year: 'numeric', month: 'long', day: 'numeric' })}</div>
                    <div class="report-time">${new Date().toLocaleTimeString('ar-LY', { hour: '2-digit', minute: '2-digit' })}</div>
                </div>
            </header>

            <div class="apartment-title-bar">
                <div class="apartment-icon-lg">🏠</div>
                <div>
                    <h2>${aptName}</h2>
                    <p>${aptMeta}</p>
                </div>
            </div>

            <div class="print-stats">
                <div class="print-stat">
                    <div class="stat-value">${totalRooms}</div>
                    <div class="stat-label">عدد الغرف</div>
                </div>
                <div class="print-stat">
                    <div class="stat-value">${totalEmployees}</div>
                    <div class="stat-label">الموظفين المقيمين</div>
                </div>
                <div class="print-stat">
                    <div class="stat-value">${totalCapacity}</div>
                    <div class="stat-label">السعة الكلية</div>
                </div>
                <div class="print-stat">
                    <div class="stat-value">${totalCapacity - totalEmployees}</div>
                    <div class="stat-label">أماكن متاحة</div>
                </div>
            </div>

            <div class="print-rooms-grid">
                ${roomsHtml}
            </div>

            <!-- ✅ الملاحظة الإدارية -->
            <div class="admin-notice">
                <div class="admin-notice-icon">⚠️</div>
                <div class="admin-notice-content">
                    <div class="admin-notice-title">ملاحظة إدارية هامة</div>
                    <div class="admin-notice-text">
                        لا يجوز للموظف التنقل من غرفة إلى أخرى أو من سكن إلى آخر إلا بعد الرجوع إلى إدارة الموارد البشرية وتسجيل النقل رسمياً. أي انتقال يتم بدون تسجيل رسمي يُعد مخالفاً للوائح السكن المعتمدة، ولا يُعتد به في السجلات الرسمية.
                    </div>
                </div>
            </div>

            <footer class="print-footer">
                <div>
                    <div>📄 تقرير آلي من نظام إدارة السكن</div>
                    <div>📞 للاستفسار: الإدارة العامة للموارد البشرية</div>
                </div>
                <div class="signature">
                    <div class="sign-line"></div>
                    <div>توقيع مسؤول السكن</div>
                </div>
            </footer>
        </div>
    `);
}

// =============================================
// ✅ طباعة الغرفة
// =============================================
function printRoom(roomId) {
    const roomCard = document.querySelector(`.room-card[data-room-id="${roomId}"]`);
    if (!roomCard) {
        alert('❌ لم يتم العثور على بيانات الغرفة');
        return;
    }

    const roomNumber = roomCard.querySelector('.room-number-text')?.textContent.trim() || 'غرفة';
    const capacityText = roomCard.querySelector('.capacity-text span:first-child')?.textContent.trim() || '';
    const percentText = roomCard.querySelector('.capacity-text span:last-child')?.textContent.trim() || '0%';
    const housingName = document.querySelector('.housing-header h2')?.textContent.replace('🏢', '').trim() || '';
    const projectName = document.querySelector('.housing-header .project-name')?.textContent.trim() || '';

    const aptCard = roomCard.closest('.apartment-card');
    const aptName = aptCard?.querySelector('.apartment-info h5')?.textContent.trim() || '';

    const employees = [];
    roomCard.querySelectorAll('.employee-item').forEach(item => {
        const name = item.querySelector('.employee-name')?.textContent.trim();
        const avatar = item.querySelector('.employee-avatar')?.textContent.trim();
        const jobTitle = item.dataset.jobTitle || item.querySelector('.employee-job')?.textContent.trim() || '';
        if (name) employees.push({ name, avatar, jobTitle });
    });

    let statusClass = 'status-empty', statusText = 'فارغة', statusIcon = '🟢';
    if (roomCard.classList.contains('room-full')) {
        statusClass = 'status-full'; statusText = 'ممتلئة'; statusIcon = '🔴';
    } else if (roomCard.classList.contains('room-available')) {
        statusClass = 'status-partial'; statusText = 'متاحة'; statusIcon = '🟡';
    }

    const [occupied, capacity] = capacityText.split('/').map(s => s.trim());
    const available = (parseInt(capacity) || 0) - (parseInt(occupied) || 0);

    let employeesHtml = '';
    if (employees.length > 0) {
        employeesHtml = employees.map((emp) => `
            <div class="employee-print-card">
                <div class="emp-avatar">${emp.avatar || emp.name.charAt(0)}</div>
                <div class="emp-details">
                    <div class="emp-name">${emp.name}</div>
                    <div class="emp-job">${emp.jobTitle || '—'}</div>
                </div>
            </div>
        `).join('');
    } else {
        employeesHtml = `
            <div class="empty-employees">
                <div class="empty-icon">🛏️</div>
                <div>لا يوجد موظفين في هذه الغرفة</div>
            </div>
        `;
    }

    openPrintWindow(`تقرير غرفة — ${roomNumber}`, `
        <div class="print-page">
            <header class="print-header">
                <div class="header-right">
                    <div class="logo-circle">🏢</div>
                    <div>
                        <h1>${housingName || 'تقرير السكن'}</h1>
                        <p>${aptName} — ${projectName}</p>
                    </div>
                </div>
                <div class="header-left">
                    <div class="report-title">تقرير غرفة</div>
                    <div class="report-date">${new Date().toLocaleDateString('ar-LY', { year: 'numeric', month: 'long', day: 'numeric' })}</div>
                    <div class="report-time">${new Date().toLocaleTimeString('ar-LY', { hour: '2-digit', minute: '2-digit' })}</div>
                </div>
            </header>

            <div class="room-title-bar ${statusClass}">
                <div class="room-icon-lg">🚪</div>
                <div style="flex:1;">
                    <h2>${roomNumber}</h2>
                    <p>${aptName} — ${housingName}</p>
                </div>
                <div class="room-status-large">
                    ${statusIcon} ${statusText}
                </div>
            </div>

            <div class="print-stats">
                <div class="print-stat">
                    <div class="stat-value">${capacity || 0}</div>
                    <div class="stat-label">السعة الكلية</div>
                </div>
                <div class="print-stat">
                    <div class="stat-value">${occupied || 0}</div>
                    <div class="stat-label">الموظفين المقيمين</div>
                </div>
                <div class="print-stat">
                    <div class="stat-value">${available}</div>
                    <div class="stat-label">أماكن متاحة</div>
                </div>
                <div class="print-stat">
                    <div class="stat-value">${percentText}</div>
                    <div class="stat-label">نسبة الإشغال</div>
                </div>
            </div>

            <div class="occupancy-bar-container">
                <div class="occupancy-label">نسبة الإشغال</div>
                <div class="occupancy-bar">
                    <div class="occupancy-fill ${statusClass}" style="width: ${percentText};"></div>
                </div>
                <div class="occupancy-text">${occupied || 0} من ${capacity || 0} (${percentText})</div>
            </div>

            <div class="employees-section">
                <h3 class="section-title">
                    <span>👥</span> الموظفون المقيمون
                </h3>
                <div class="employees-grid">
                    ${employeesHtml}
                </div>
            </div>

            <!-- ✅ الملاحظة الإدارية -->
            <div class="admin-notice">
                <div class="admin-notice-icon">⚠️</div>
                <div class="admin-notice-content">
                    <div class="admin-notice-title">ملاحظة إدارية هامة</div>
                    <div class="admin-notice-text">
                        لا يجوز للموظف التنقل من غرفة إلى أخرى أو من سكن إلى آخر إلا بعد الرجوع إلى إدارة الموارد البشرية وتسجيل النقل رسمياً. أي انتقال يتم بدون تسجيل رسمي يُعد مخالفاً للوائح السكن المعتمدة، ولا يُعتد به في السجلات الرسمية.
                    </div>
                </div>
            </div>

            <footer class="print-footer">
                <div>
                    <div>📄 تقرير آلي من نظام إدارة السكن</div>
                    <div>📞 للاستفسار: الإدارة العامة للموارد البشرية</div>
                </div>
                <div class="signature">
                    <div class="sign-line"></div>
                    <div>توقيع مسؤول السكن</div>
                </div>
            </footer>
        </div>
    `);
}

// =============================================
// ✅ فتح نافذة طباعة + إغلاق تلقائي
// =============================================
function openPrintWindow(title, bodyHtml) {
    const printWindow = window.open('', '_blank', 'width=900,height=700');

    if (!printWindow) {
        alert('⚠️ الرجاء السماح بالنوافذ المنبثقة لطباعة التقرير');
        return;
    }

    const html = `
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>${title}</title>
            <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }

                body {
                    font-family: 'Tajawal', sans-serif;
                    background: #f0f2f5;
                    color: #1a2332;
                    padding: 20px;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }

                .print-page {
                    max-width: 900px;
                    margin: 0 auto;
                    background: white;
                    border-radius: 12px;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                    overflow: hidden;
                }

                .print-header {
                    background: linear-gradient(135deg, #1a237e, #283593);
                    color: white;
                    padding: 22px 30px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 20px;
                    flex-wrap: wrap;
                }

                .header-right { display: flex; align-items: center; gap: 14px; }

                .logo-circle {
                    width: 52px; height: 52px;
                    background: rgba(255,255,255,0.15);
                    border-radius: 14px;
                    display: flex; align-items: center; justify-content: center;
                    font-size: 26px;
                }

                .header-right h1 { font-size: 18px; font-weight: 800; margin-bottom: 2px; }
                .header-right p { font-size: 12px; opacity: 0.85; }
                .header-left { text-align: left; font-size: 11px; opacity: 0.9; }
                .report-title { font-weight: 800; font-size: 14px; margin-bottom: 4px; }
                .report-date, .report-time { opacity: 0.8; }

                .apartment-title-bar {
                    background: linear-gradient(135deg, #667eea, #764ba2);
                    color: white;
                    padding: 18px 30px;
                    display: flex; align-items: center; gap: 16px;
                }

                .apartment-icon-lg {
                    width: 56px; height: 56px;
                    background: rgba(255,255,255,0.2);
                    border-radius: 14px;
                    display: flex; align-items: center; justify-content: center;
                    font-size: 28px;
                }

                .apartment-title-bar h2 { font-size: 20px; font-weight: 800; margin-bottom: 2px; }
                .apartment-title-bar p { font-size: 12px; opacity: 0.85; }

                .room-title-bar {
                    padding: 18px 30px;
                    display: flex; align-items: center; gap: 16px;
                    border-bottom: 3px solid;
                }

                .room-title-bar.status-empty { background: #f1f8e9; border-color: #2e7d32; }
                .room-title-bar.status-partial { background: #fff8e1; border-color: #e65100; }
                .room-title-bar.status-full { background: #fce4ec; border-color: #b71c1c; }

                .room-title-bar h2 { font-size: 22px; font-weight: 800; color: #1a2332; margin-bottom: 2px; }
                .room-title-bar p { font-size: 12px; color: #607d8b; }

                .room-icon-lg {
                    width: 56px; height: 56px;
                    background: white;
                    border-radius: 14px;
                    display: flex; align-items: center; justify-content: center;
                    font-size: 28px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                }

                .room-status-large {
                    background: white;
                    padding: 8px 18px;
                    border-radius: 20px;
                    font-weight: 700;
                    font-size: 13px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                }

                .print-stats {
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 12px;
                    padding: 22px 30px;
                }

                .print-stat {
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 10px;
                    padding: 14px;
                    text-align: center;
                }

                .print-stat .stat-value {
                    font-size: 22px; font-weight: 800;
                    color: #1a237e; line-height: 1.2;
                }

                .print-stat .stat-label {
                    font-size: 11px; color: #607d8b; margin-top: 4px;
                }

                .occupancy-bar-container { padding: 0 30px 22px; }
                .occupancy-label { font-size: 12px; font-weight: 600; color: #37474f; margin-bottom: 6px; }

                .occupancy-bar {
                    height: 14px; background: #eceff1;
                    border-radius: 10px; overflow: hidden;
                    margin-bottom: 6px;
                }

                .occupancy-fill { height: 100%; border-radius: 10px; transition: width 0.5s ease; }
                .occupancy-fill.status-empty { background: linear-gradient(90deg, #43a047, #66bb6a); }
                .occupancy-fill.status-partial { background: linear-gradient(90deg, #f57c00, #ffb74d); }
                .occupancy-fill.status-full { background: linear-gradient(90deg, #c62828, #ef5350); }

                .occupancy-text { font-size: 11px; color: #607d8b; text-align: left; }

                .print-rooms-grid {
                    padding: 0 30px 22px;
                    display: grid;
                    grid-template-columns: repeat(2, 1fr);
                    gap: 14px;
                }

                .print-room-card {
                    border: 2px solid #e2e8f0;
                    border-radius: 10px;
                    overflow: hidden;
                    page-break-inside: avoid;
                }

                .print-room-card.status-empty { border-color: #43a047; background: #f1f8e9; }
                .print-room-card.status-partial { border-color: #f57c00; background: #fff8e1; }
                .print-room-card.status-full { border-color: #c62828; background: #fce4ec; }

                .print-room-header {
                    padding: 10px 12px;
                    border-bottom: 1px solid rgba(0,0,0,0.08);
                    background: rgba(255,255,255,0.6);
                }

                .print-room-title {
                    display: flex; align-items: center; gap: 6px;
                    margin-bottom: 4px; font-size: 13px;
                }

                .print-status-badge {
                    font-size: 9px;
                    padding: 1px 8px;
                    border-radius: 10px;
                    background: white;
                    font-weight: 700;
                    margin-right: auto;
                }

                .print-room-capacity {
                    display: flex; gap: 12px;
                    font-size: 10px; color: #455a64;
                }

                .print-room-capacity strong { color: #1a2332; }

                .print-room-employees { padding: 8px 12px 12px; }

                .print-emp-item {
                    display: flex; align-items: center; gap: 6px;
                    padding: 3px 0; font-size: 11px;
                    border-bottom: 1px dashed rgba(0,0,0,0.06);
                }

                .print-emp-item:last-child { border-bottom: none; }
                .emp-num { font-weight: 700; color: #607d8b; min-width: 18px; }
                .emp-name { color: #1a2332; font-weight: 500; }

                .emp-job-tag {
                    font-size: 9px;
                    color: #667eea;
                    background: #eef2ff;
                    padding: 1px 6px;
                    border-radius: 8px;
                    margin-right: auto;
                    font-weight: 600;
                }

                .print-empty-msg {
                    text-align: center; font-size: 11px;
                    color: #43a047; font-weight: 600; padding: 8px 0;
                }

                .employees-section { padding: 0 30px 22px; }

                .section-title {
                    font-size: 14px; font-weight: 800;
                    color: #1a237e; margin-bottom: 12px;
                    display: flex; align-items: center; gap: 8px;
                    padding-bottom: 8px;
                    border-bottom: 2px solid #e2e8f0;
                }

                .employees-grid {
                    display: grid;
                    grid-template-columns: repeat(2, 1fr);
                    gap: 10px;
                }

                .employee-print-card {
                    display: flex; align-items: center; gap: 10px;
                    padding: 10px 12px;
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 10px;
                }

                .emp-avatar {
                    width: 38px; height: 38px;
                    border-radius: 50%;
                    background: linear-gradient(135deg, #667eea, #764ba2);
                    color: white;
                    display: flex; align-items: center; justify-content: center;
                    font-weight: 800; font-size: 14px;
                    flex-shrink: 0;
                }

                .emp-details { flex: 1; min-width: 0; }
                .emp-details .emp-name {
                    font-weight: 700;
                    font-size: 12px;
                    color: #1a2332;
                    margin-bottom: 3px;
                }
                .emp-details .emp-job {
                    font-size: 10px;
                    color: #667eea;
                    font-weight: 600;
                    background: #eef2ff;
                    display: inline-block;
                    padding: 1px 8px;
                    border-radius: 10px;
                }

                .empty-employees {
                    grid-column: 1 / -1;
                    text-align: center;
                    padding: 30px;
                    color: #607d8b;
                    background: #f8fafc;
                    border-radius: 10px;
                    border: 2px dashed #e2e8f0;
                }

                .empty-employees .empty-icon { font-size: 36px; margin-bottom: 8px; }

                /* ✅ الملاحظة الإدارية */
                .admin-notice {
                    display: flex;
                    align-items: flex-start;
                    gap: 12px;
                    margin: 0 30px 22px;
                    padding: 16px 18px;
                    background: linear-gradient(135deg, #fff8e1, #ffecb3);
                    border: 2px solid #f9a825;
                    border-radius: 12px;
                    page-break-inside: avoid;
                }

                .admin-notice-icon {
                    font-size: 22px;
                    flex-shrink: 0;
                    line-height: 1.2;
                }

                .admin-notice-content { flex: 1; }

                .admin-notice-title {
                    font-size: 13px;
                    font-weight: 800;
                    color: #e65100;
                    margin-bottom: 5px;
                    display: flex;
                    align-items: center;
                    gap: 4px;
                }

                .admin-notice-title::after {
                    content: '';
                    flex: 1;
                    height: 1px;
                    background: linear-gradient(90deg, #f9a825, transparent);
                }

                .admin-notice-text {
                    font-size: 11px;
                    color: #5d4037;
                    line-height: 1.7;
                    font-weight: 500;
                }

                .print-footer {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 18px 30px;
                    border-top: 2px solid #1a237e;
                    background: #f8fafc;
                    font-size: 10px;
                    color: #607d8b;
                    gap: 20px;
                    flex-wrap: wrap;
                }

                .signature { text-align: center; min-width: 180px; }
                .sign-line {
                    border-top: 1.5px solid #1a2332;
                    margin-top: 30px;
                    margin-bottom: 4px;
                    width: 160px;
                }

                .no-data {
                    text-align: center;
                    padding: 30px;
                    color: #607d8b;
                    grid-column: 1 / -1;
                }

                @media print {
                    @page { margin: 10mm; size: A4 portrait; }
                    body { background: white !important; padding: 0 !important; }
                    .print-page { box-shadow: none !important; border-radius: 0 !important; max-width: 100% !important; }
                    .print-header, .apartment-title-bar, .room-title-bar,
                    .room-title-bar.status-empty, .room-title-bar.status-partial, .room-title-bar.status-full,
                    .room-icon-lg, .print-status-badge, .occupancy-fill,
                    .print-room-card, .employee-print-card, .print-footer,
                    .admin-notice, .admin-notice-icon {
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                    }
                    .print-room-card, .employee-print-card, .admin-notice {
                        page-break-inside: avoid;
                    }
                }

                @media (max-width: 600px) {
                    .print-stats { grid-template-columns: repeat(2, 1fr); }
                    .print-rooms-grid, .employees-grid { grid-template-columns: 1fr; }
                    .print-header { flex-direction: column; align-items: flex-start; }
                    .header-left { text-align: right; }
                }
            </style>
        </head>
        <body>
            ${bodyHtml}
        </body>
        </html>
    `;

    printWindow.document.open();
    printWindow.document.write(html);
    printWindow.document.close();

    setTimeout(() => {
        printWindow.focus();

        printWindow.onafterprint = function() {
            printWindow.close();
        };

        try {
            printWindow.print();
        } catch(e) {
            printWindow.close();
        }

        const closeTimer = setTimeout(() => {
            try {
                if (!printWindow.closed) {
                    printWindow.close();
                }
            } catch(e) {}
        }, 3000);

        printWindow.addEventListener('beforeunload', () => {
            clearTimeout(closeTimer);
        });
    }, 700);
}
</script>
@endsection