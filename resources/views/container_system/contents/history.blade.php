@extends('layouts.app')

@section('title', 'سجل المحتوى: ' . $content->name)

@section('content')
<div class="container-fluid py-4 activity-log-page">
    {{-- ============================================================ --}}
    {{-- ✅ رأس الصفحة - تصميم زجاجي عصري --}}
    {{-- ============================================================ --}}
    <div class="glass-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <nav aria-label="مسار التصفح" class="mb-3">
                    <ol class="glass-breadcrumb">
                        <li><a href="{{ route('containers.index') }}"><i class="fas fa-boxes"></i> الحاويات</a></li>
                        <li class="separator"><i class="fas fa-chevron-left"></i></li>
                        <li><a href="{{ route('containers.show', $container) }}"><i class="fas fa-box"></i> {{ $container->name }}</a></li>
                        <li class="separator"><i class="fas fa-chevron-left"></i></li>
                        <li><a href="{{ route('containers.contents.index', $container) }}"><i class="fas fa-list"></i> المحتويات</a></li>
                        <li class="separator"><i class="fas fa-chevron-left"></i></li>
                        <li class="active">سجل النشاط</li>
                    </ol>
                </nav>
                
                <div class="header-content">
                    <div class="header-badge">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="header-text">
                        <h1 class="mb-1">
                            سجل النشاطات
                            <span class="pulse-dot"></span>
                        </h1>
                        <p class="mb-0">
                            <span class="content-name">{{ $content->name }}</span>
                            <span class="divider">•</span>
                            <code class="barcode-code">{{ $content->barcode }}</code>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('containers.contents.index', $container) }}" class="glass-btn">
                    <i class="fas fa-arrow-right me-2"></i>العودة للمحتويات
                </a>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ بطاقة معلومات المحتوى - تصميم أفقي --}}
    {{-- ============================================================ --}}
    <div class="content-details-card mb-4">
        <div class="card-header-custom">
            <h5><i class="fas fa-info-circle me-2"></i>تفاصيل المحتوى</h5>
        </div>
        <div class="card-body-custom">
            <div class="details-grid">
                <div class="detail-chip">
                    <i class="fas fa-cube"></i>
                    <div>
                        <span class="chip-label">الاسم</span>
                        <strong>{{ $content->name }}</strong>
                    </div>
                </div>
                <div class="detail-chip">
                    <i class="fas fa-barcode"></i>
                    <div>
                        <span class="chip-label">الباركود</span>
                        <strong class="mono">{{ $content->barcode }}</strong>
                    </div>
                </div>
                <div class="detail-chip">
                    <i class="fas fa-tag"></i>
                    <div>
                        <span class="chip-label">الفئة</span>
                        <strong>{{ $content->category->name ?? 'غير مصنف' }}</strong>
                    </div>
                </div>
                <div class="detail-chip">
                    @php
                        $statusConfig = [
                            'active' => ['label' => 'نشط', 'color' => '#10b981', 'icon' => 'check-circle'],
                            'inactive' => ['label' => 'غير نشط', 'color' => '#64748b', 'icon' => 'pause-circle'],
                            'under_maintenance' => ['label' => 'تحت الصيانة', 'color' => '#f59e0b', 'icon' => 'tools'],
                        ];
                        $config = $statusConfig[$content->status] ?? ['label' => $content->status, 'color' => '#ef4444', 'icon' => 'exclamation-circle'];
                    @endphp
                    <i class="fas fa-{{ $config['icon'] }}" style="color: {{ $config['color'] }};"></i>
                    <div>
                        <span class="chip-label">الحالة</span>
                        <strong style="color: {{ $config['color'] }};">{{ $config['label'] }}</strong>
                    </div>
                </div>
                <div class="detail-chip">
                    <i class="fas fa-clock"></i>
                    <div>
                        <span class="chip-label">آخر تحديث</span>
                        <strong>{{ $content->updated_at->diffForHumans() }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- ✅ سجل الحركات - عرض شبكي (Grid) --}}
    {{-- ============================================================ --}}
    <div class="activities-section">
        

        @if($activities->isEmpty())
            {{-- حالة عدم وجود حركات --}}
            <div class="empty-state-card">
                <div class="empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <h5>لا توجد حركات مسجلة</h5>
                <p>لم يتم تسجيل أي نشاط على هذا المحتوى حتى الآن</p>
            </div>
        @else
            <div class="activities-grid">
                @foreach($activities as $activity)
                    @php
                        $eventColors = [
                            'created' => ['bg' => '#10b981', 'light' => '#d1fae5', 'icon' => 'plus-circle', 'label' => 'إضافة'],
                            'updated' => ['bg' => '#3b82f6', 'light' => '#dbeafe', 'icon' => 'edit', 'label' => 'تحديث'],
                            'deleted' => ['bg' => '#ef4444', 'light' => '#fee2e2', 'icon' => 'trash-alt', 'label' => 'حذف'],
                            'restored' => ['bg' => '#8b5cf6', 'light' => '#ede9fe', 'icon' => 'undo', 'label' => 'استعادة'],
                        ];
                        $event = $activity->event ?? 'updated';
                        $colorConfig = $eventColors[$event] ?? $eventColors['updated'];
                    @endphp
                    <div class="activity-card" data-event="{{ $event }}">
                        <div class="activity-accent" style="background: {{ $colorConfig['bg'] }};"></div>
                        
                        <div class="activity-header">
                            <div class="activity-icon-wrap" style="background: {{ $colorConfig['light'] }}; color: {{ $colorConfig['bg'] }};">
                                <i class="fas fa-{{ $colorConfig['icon'] }}"></i>
                            </div>
                            <div class="activity-meta">
                                <span class="event-badge" style="background: {{ $colorConfig['light'] }}; color: {{ $colorConfig['bg'] }};">
                                    {{ $colorConfig['label'] }}
                                </span>
                                <span class="activity-time">
                                    <i class="far fa-clock"></i>
                                    {{ $activity->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <div class="activity-menu">
                                <span class="activity-date-full">
                                    {{ $activity->created_at->format('Y-m-d h:i A') }}
                                </span>
                            </div>
                        </div>

                        <div class="activity-body">
                            <h6 class="activity-title">
                                {{ $activity->description ?? 'حدث غير معروف' }}
                            </h6>
                            
                            <div class="activity-tags">
                                @if(isset($activity->causer) && $activity->causer)
                                    <span class="tag">
                                        <i class="fas fa-user-circle"></i>
                                        {{ $activity->causer->name ?? 'مستخدم غير معروف' }}
                                    </span>
                                @endif
                                
                                @if(isset($activity->subject_type))
                                    <span class="tag">
                                        <i class="fas fa-cube"></i>
                                        {{ class_basename($activity->subject_type) }}
                                    </span>
                                @endif
                            </div>

                            @if(isset($activity->properties) && $activity->properties && count((array)$activity->properties) > 0)
                                @php
                                    $properties = is_array($activity->properties) ? $activity->properties : (array)$activity->properties;
                                    $excludeKeys = ['attributes', 'old'];
                                    $filteredProps = collect($properties)->except($excludeKeys);
                                @endphp
                                
                                @if($filteredProps->isNotEmpty())
                                    <div class="activity-changes">
                                        <div class="changes-header">
                                            <i class="fas fa-exchange-alt"></i>
                                            <span>التغييرات المسجلة</span>
                                        </div>
                                        <div class="changes-list">
                                            @foreach($filteredProps as $key => $value)
                                                <div class="change-row">
                                                    <span class="change-key">{{ str_replace('_', ' ', $key) }}</span>
                                                    <span class="change-value">
                                                        @if(is_array($value) || is_object($value))
                                                            <code>{{ json_encode($value, JSON_UNESCAPED_UNICODE) }}</code>
                                                        @else
                                                            {{ $value }}
                                                        @endif
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>
/* ============================================= */
/* ✅ متغيرات الألوان */
/* ============================================= */
.activity-log-page {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --bg-gradient: linear-gradient(135deg, #f5f7fa 0%, #e8ecf3 100%);
    --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    --card-shadow-hover: 0 12px 40px rgba(0, 0, 0, 0.12);
    --glass-bg: rgba(255, 255, 255, 0.7);
    --glass-border: rgba(255, 255, 255, 0.3);
}

/* ============================================= */
/* ✅ رأس الصفحة الزجاجي */
/* ============================================= */
.glass-header {
    background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #1e1b4b 100%);
    border-radius: 1.5rem;
    padding: 2rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(30, 41, 59, 0.3);
}

.glass-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -10%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(102, 126, 234, 0.3) 0%, transparent 70%);
    border-radius: 50%;
    animation: float 8s ease-in-out infinite;
}

.glass-header::after {
    content: '';
    position: absolute;
    bottom: -50%;
    right: -10%;
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, rgba(240, 147, 251, 0.2) 0%, transparent 70%);
    border-radius: 50%;
    animation: float 10s ease-in-out infinite reverse;
}

@keyframes float {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(30px, -30px); }
}

.glass-header .row { position: relative; z-index: 2; }

/* مسار التصفح */
.glass-breadcrumb {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    list-style: none;
    padding: 0;
    margin: 0;
    flex-wrap: wrap;
}

.glass-breadcrumb li,
.glass-breadcrumb li a {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.2s;
}

.glass-breadcrumb li a:hover {
    color: #fff;
}

.glass-breadcrumb li.active {
    color: #fff;
    font-weight: 600;
}

.glass-breadcrumb .separator {
    color: rgba(255, 255, 255, 0.3);
    font-size: 0.7rem;
}

/* محتوى الرأس */
.header-content {
    display: flex;
    align-items: center;
    gap: 1.25rem;
}

.header-badge {
    width: 64px;
    height: 64px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    color: #fff;
    flex-shrink: 0;
}

.header-text h1 {
    color: #fff;
    font-size: 1.75rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.pulse-dot {
    width: 10px;
    height: 10px;
    background: #10b981;
    border-radius: 50%;
    display: inline-block;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    50% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
}

.header-text p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.95rem;
}

.content-name { font-weight: 600; color: #fff; }
.divider { color: rgba(255, 255, 255, 0.3); margin: 0 0.5rem; }
.barcode-code {
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    padding: 0.15rem 0.6rem;
    border-radius: 0.4rem;
    font-size: 0.85rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* زر زجاجي */
.glass-btn {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #fff;
    padding: 0.75rem 1.5rem;
    border-radius: 0.75rem;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
    display: inline-block;
}

.glass-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

/* ============================================= */
/* ✅ بطاقات الإحصائيات */
/* ============================================= */
.stat-card {
    background: #fff;
    border-radius: 1rem;
    padding: 1.25rem;
    position: relative;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 1rem;
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--card-shadow-hover);
}

.stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: #fff;
    flex-shrink: 0;
}

.stat-total .stat-icon { background: linear-gradient(135deg, #667eea, #764ba2); }
.stat-created .stat-icon { background: linear-gradient(135deg, #10b981, #059669); }
.stat-updated .stat-icon { background: linear-gradient(135deg, #3b82f6, #2563eb); }
.stat-deleted .stat-icon { background: linear-gradient(135deg, #ef4444, #dc2626); }
.stat-today .stat-icon { background: linear-gradient(135deg, #f59e0b, #d97706); }

.stat-info { flex: 1; min-width: 0; }
.stat-label {
    display: block;
    font-size: 0.75rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 500;
}

.stat-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    line-height: 1;
}

.stat-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 4px;
    opacity: 0.3;
}

.stat-total .stat-wave { background: linear-gradient(90deg, #667eea, #764ba2); }
.stat-created .stat-wave { background: linear-gradient(90deg, #10b981, #059669); }
.stat-updated .stat-wave { background: linear-gradient(90deg, #3b82f6, #2563eb); }
.stat-deleted .stat-wave { background: linear-gradient(90deg, #ef4444, #dc2626); }
.stat-today .stat-wave { background: linear-gradient(90deg, #f59e0b, #d97706); }

/* ============================================= */
/* ✅ بطاقة تفاصيل المحتوى */
/* ============================================= */
.content-details-card {
    background: #fff;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.card-header-custom {
    padding: 1rem 1.5rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
}

.card-header-custom h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #334155;
}

.card-body-custom { padding: 1.5rem; }

.details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
}

.detail-chip {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1rem;
    background: #f8fafc;
    border-radius: 0.75rem;
    border: 1px solid #e2e8f0;
    transition: all 0.2s;
}

.detail-chip:hover {
    background: #fff;
    border-color: #667eea;
    transform: translateX(-4px);
}

.detail-chip > i {
    width: 36px;
    height: 36px;
    background: #fff;
    border-radius: 0.625rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
    font-size: 0.95rem;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    flex-shrink: 0;
}

.detail-chip .chip-label {
    display: block;
    font-size: 0.7rem;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.detail-chip strong {
    display: block;
    color: #0f172a;
    font-size: 0.9rem;
    margin-top: 0.1rem;
}

.detail-chip strong.mono {
    font-family: 'Courier New', monospace;
    letter-spacing: 1px;
}

/* ============================================= */
/* ✅ قسم الأنشطة */
/* ============================================= */
.activities-section {
    background: #fff;
    border-radius: 1rem;
    padding: 1.5rem;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e2e8f0;
}

.section-header h4 {
    font-size: 1.15rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.section-header h4 i { color: #667eea; }

.filter-chips {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.chip {
    padding: 0.4rem 0.875rem;
    border-radius: 2rem;
    font-size: 0.75rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    border: 1px solid transparent;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}

.chip-all { background: #f1f5f9; color: #475569; }
.chip-all.active, .chip-all:hover { background: #0f172a; color: #fff; }
.chip-created { background: #d1fae5; color: #065f46; }
.chip-created:hover { background: #10b981; color: #fff; }
.chip-updated { background: #dbeafe; color: #1e40af; }
.chip-updated:hover { background: #3b82f6; color: #fff; }
.chip-deleted { background: #fee2e2; color: #991b1b; }
.chip-deleted:hover { background: #ef4444; color: #fff; }

/* ============================================= */
/* ✅ شبكة بطاقات الأنشطة */
/* ============================================= */
.activities-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 1rem;
}

.activity-card {
    background: #fff;
    border-radius: 1rem;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    transition: all 0.3s;
    position: relative;
    display: flex;
    flex-direction: column;
}

.activity-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
    border-color: transparent;
}

.activity-accent {
    height: 4px;
    width: 100%;
}

.activity-header {
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    border-bottom: 1px solid #f1f5f9;
}

.activity-icon-wrap {
    width: 42px;
    height: 42px;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.activity-meta {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.event-badge {
    display: inline-block;
    padding: 0.15rem 0.6rem;
    border-radius: 1rem;
    font-size: 0.7rem;
    font-weight: 700;
    width: fit-content;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.activity-time {
    font-size: 0.75rem;
    color: #64748b;
}

.activity-time i { margin-left: 0.25rem; }

.activity-menu {
    text-align: left;
}

.activity-date-full {
    font-size: 0.7rem;
    color: #94a3b8;
    font-family: 'Courier New', monospace;
}

.activity-body {
    padding: 1rem 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.activity-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0;
    line-height: 1.4;
}

.activity-tags {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.tag {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.25rem 0.6rem;
    background: #f1f5f9;
    color: #475569;
    border-radius: 0.5rem;
    font-size: 0.75rem;
    font-weight: 500;
}

.tag i { font-size: 0.7rem; color: #667eea; }

/* ============================================= */
/* ✅ قسم التغييرات */
/* ============================================= */
.activity-changes {
    background: #f8fafc;
    border-radius: 0.625rem;
    padding: 0.75rem;
    border: 1px solid #e2e8f0;
    margin-top: 0.25rem;
}

.changes-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #475569;
    margin-bottom: 0.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px dashed #cbd5e1;
}

.changes-header i { color: #667eea; }

.changes-list {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
}

.change-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 0.5rem;
    background: #fff;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    border: 1px solid #e2e8f0;
}

.change-key {
    color: #64748b;
    font-weight: 500;
    text-transform: capitalize;
    flex-shrink: 0;
}

.change-value {
    color: #0f172a;
    font-weight: 600;
    text-align: left;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 60%;
}

.change-value code {
    background: #f1f5f9;
    padding: 0.1rem 0.4rem;
    border-radius: 0.25rem;
    font-size: 0.7rem;
    color: #7c3aed;
    border: 1px solid #e9d5ff;
}

/* ============================================= */
/* ✅ حالة عدم وجود حركات */
/* ============================================= */
.empty-state-card {
    text-align: center;
    padding: 4rem 2rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 1rem;
    border: 2px dashed #cbd5e1;
}

.empty-icon {
    width: 90px;
    height: 90px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 2.5rem;
    color: #94a3b8;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.empty-state-card h5 {
    color: #334155;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.empty-state-card p {
    color: #64748b;
    margin: 0;
}

/* ============================================= */
/* ✅ الشاشات الصغيرة */
/* ============================================= */
@media (max-width: 768px) {
    .glass-header { padding: 1.25rem; border-radius: 1rem; }
    .header-content { flex-wrap: wrap; }
    .header-badge { width: 48px; height: 48px; font-size: 1.3rem; }
    .header-text h1 { font-size: 1.25rem; }
    .activities-grid { grid-template-columns: 1fr; }
    .section-header { flex-direction: column; align-items: flex-start; }
    .stat-value { font-size: 1.4rem; }
    .stat-icon { width: 44px; height: 44px; font-size: 1.1rem; }
    .details-grid { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 480px) {
    .details-grid { grid-template-columns: 1fr; }
    .filter-chips { width: 100%; overflow-x: auto; flex-wrap: nowrap; }
}

/* ============================================= */
/* ✅ الطباعة */
/* ============================================= */
@media print {
    .glass-header { background: #1e293b !important; -webkit-print-color-adjust: exact; }
    .glass-header::before, .glass-header::after { display: none; }
    .glass-btn, .filter-chips { display: none; }
    .activity-card { break-inside: avoid; }
    .stat-card, .content-details-card, .activities-section {
        box-shadow: none !important;
        border: 1px solid #cbd5e1 !important;
    }
}
</style>

<script>
// فلترة تفاعلية للأنشطة
document.addEventListener('DOMContentLoaded', function() {
    const chips = document.querySelectorAll('.filter-chips .chip');
    const cards = document.querySelectorAll('.activity-card');

    chips.forEach(chip => {
        chip.addEventListener('click', function() {
            chips.forEach(c => c.classList.remove('active'));
            this.classList.add('active');

            const filter = this.classList.contains('chip-all') ? 'all' :
                          this.classList.contains('chip-created') ? 'created' :
                          this.classList.contains('chip-updated') ? 'updated' : 'deleted';

            cards.forEach(card => {
                if (filter === 'all' || card.dataset.event === filter) {
                    card.style.display = '';
                    card.style.animation = 'fadeIn 0.3s';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
@endsection