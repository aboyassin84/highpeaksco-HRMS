{{-- resources/views/job-applications/index.blade.php --}}
@extends('layouts.app')

@section('title', 'طلبات التوظيف')

@section('content')
<style>
    .stat-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 16px 12px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #e8e6e0;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    }
    .stat-card .stat-icon {
        font-size: 1.8rem;
        display: block;
        margin-bottom: 2px;
    }
    .stat-card .stat-number {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .stat-card .stat-label {
        font-size: 0.8rem;
        color: #7a6b58;
        font-weight: 500;
        margin-top: 2px;
    }
    .stat-card .stat-bar {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
    }
    .stat-card.total .stat-bar { background: linear-gradient(90deg, #1a3c6e, #2a5a8a); }
    .stat-card.total .stat-number { color: #1a3c6e; }
    .stat-card.new .stat-bar { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .stat-card.new .stat-number { color: #d97706; }
    .stat-card.waiting .stat-bar { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }
    .stat-card.waiting .stat-number { color: #7c3aed; }
    .stat-card.received .stat-bar { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
    .stat-card.received .stat-number { color: #2563eb; }
    .stat-card.hired .stat-bar { background: linear-gradient(90deg, #059669, #34d399); }
    .stat-card.hired .stat-number { color: #059669; }
    
    .table-actions .btn {
        padding: 3px 8px;
        font-size: 0.75rem;
        border-radius: 6px;
        margin: 0 2px;
        transition: all 0.2s ease;
    }
    .table-actions .btn:hover {
        transform: scale(1.1);
    }
    
    .search-section {
        background: #faf8f5;
        border-radius: 10px;
        padding: 18px 20px;
        border: 1px solid #e8e6e0;
    }
    
    .badge-status {
        padding: 4px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    
    .card-header-custom {
        background: linear-gradient(135deg, #1a3c6e, #2a5a8a);
        border-bottom: 3px solid #c9a84c;
    }
    
    .btn-gold {
        background: linear-gradient(135deg, #c9a84c, #b8942a);
        color: #1a2a3a;
        border: none;
        font-weight: 600;
    }
    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(201, 168, 76, 0.4);
        color: #1a2a3a;
    }
    
    .table-container {
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e8e6e0;
    }
    .table-container table thead th {
        background: #c9a84c;
        color: #1a3c6e;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border-bottom: 2px solid #c9a84c;
        padding: 10px 12px;
    }
    .table-container table tbody td {
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.9rem;
        border-bottom: 1px solid #f0ece4;
    }
    .table-container table tbody tr:hover {
        background: #faf8f5;
    }
    
    /* ✅ حالات جديدة */
    .status-badge-new { background: #e2e8f0; color: #2d3748; }
    .status-badge-waiting { background: #fef3c7; color: #92400e; }
    .status-badge-received { background: #dbeafe; color: #1e40af; }
    .status-badge-hired { background: #d1fae5; color: #065f46; }
    
    /* ===== إحصائيات 5 بطاقات ===== */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
        margin-bottom: 24px;
    }
    
    .has-attachment {
        color: #059669;
        cursor: pointer;
    }
    .has-attachment:hover {
        color: #047857;
    }
    .no-attachment {
        color: #9ca3af;
    }
    
    @media (max-width: 992px) {
        .stats-row {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 576px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0" style="border-radius: 14px; overflow: hidden;">
        <!-- ===== HEADER ===== -->
        <div class="card-header-custom text-white d-flex justify-content-between align-items-center" style="padding: 16px 24px;">
            <h5 class="mb-0">
                <i class="fas fa-users me-2" style="color: #c9a84c;"></i>
                <span style="color: #c9a84c;">✦</span> طلبات التوظيف
            </h5>
            <div>
                @can('طلبات التوظيف|إضافة')
                <a href="{{ route('job-applications.create') }}" class="btn btn-gold btn-sm">
                    <i class="fas fa-plus me-1"></i> طلب جديد
                </a>
                @endcan
                @can('طلبات التوظيف|طباعة')
                <a href="{{ route('job-applications.print-empty-form') }}" target="_blank" class="btn btn-light btn-sm">
                    <i class="fas fa-print me-1"></i> نموذج ورقي
                </a>
                @endcan
            </div>
        </div>
        
        <div class="card-body" style="background: #fcfaf7; padding: 24px;">
            
            <!-- ===== فلتر البحث ===== -->
            <div class="search-section mb-4">
                <form method="GET" action="{{ route('job-applications.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-secondary" style="font-size: 0.8rem;">
                            <i class="fas fa-search me-1" style="color: #c9a84c;"></i> بحث
                        </label>
                        <input type="text" name="search" class="form-control" placeholder="🔍 بالاسم أو البطاقة..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-secondary" style="font-size: 0.8rem;">
                            <i class="fas fa-tag me-1" style="color: #c9a84c;"></i> الحالة
                        </label>
                        <select name="status" class="form-select">
                            <option value="">كل الحالات</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-secondary" style="font-size: 0.8rem;">
                            <i class="fas fa-calendar-alt me-1" style="color: #c9a84c;"></i> من تاريخ
                        </label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-secondary" style="font-size: 0.8rem;">
                            <i class="fas fa-calendar-alt me-1" style="color: #c9a84c;"></i> إلى تاريخ
                        </label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-gold btn-sm px-4">
                            <i class="fas fa-search me-1"></i> بحث
                        </button>
                        <a href="{{ route('job-applications.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-redo me-1"></i> إعادة تعيين
                        </a>
                    </div>
                </form>
            </div>

            <!-- ===== إحصائيات سريعة (5 بطاقات) ===== -->
            <div class="stats-row">
                <div class="stat-card total">
                    <span class="stat-icon">📋</span>
                    <div class="stat-number">{{ $applications->count() }}</div>
                    <div class="stat-label">إجمالي الطلبات</div>
                    <div class="stat-bar"></div>
                </div>
                <div class="stat-card new">
                    <span class="stat-icon">🆕</span>
                    <div class="stat-number">{{ $applications->where('status', 'جديد')->count() }}</div>
                    <div class="stat-label">جديد</div>
                    <div class="stat-bar"></div>
                </div>
                <div class="stat-card waiting">
                    <span class="stat-icon">⏳</span>
                    <div class="stat-number">{{ $applications->where('status', 'في انتظار المستندات')->count() }}</div>
                    <div class="stat-label">في انتظار المستندات</div>
                    <div class="stat-bar"></div>
                </div>
                <div class="stat-card received">
                    <span class="stat-icon">📄</span>
                    <div class="stat-number">{{ $applications->where('status', 'تم استلام المستندات')->count() }}</div>
                    <div class="stat-label">تم استلام المستندات</div>
                    <div class="stat-bar"></div>
                </div>
                <div class="stat-card hired">
                    <span class="stat-icon">✅</span>
                    <div class="stat-number">{{ $applications->where('status', 'تم التعيين')->count() }}</div>
                    <div class="stat-label">تم التعيين</div>
                    <div class="stat-bar"></div>
                </div>
            </div>

            <!-- ===== الجدول ===== -->
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 DataTable">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 40px;">#</th>
                                <th>الاسم</th>
                                <th>البطاقة</th>
                                <th>الجوال</th>
                                <th>المؤهل</th>
                                <th>القسم</th>
                                <th>المشروع</th>
                                <th class="text-center">الملف</th>
                                <th class="text-center">الحالة</th>
                                <th class="text-center">التاريخ</th>
                                <th class="text-center" style="width: 200px;">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $app)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td><strong>{{ $app->full_name }}</strong></td>
                                <td>{{ $app->national_id }}</td>
                                <td>{{ $app->phone }}</td>
                                <td>{{ $app->getQualificationField('qualification') ?? '-' }}</td>
                                <td>{{ $app->department->name ?? '-' }}</td>
                                <td>{{ $app->project->name ?? '-' }}</td>
                                <td class="text-center">
                                    @if($app->hasAttachment())
                                        <a href="{{ route('job-applications.download-attachment', $app) }}" 
                                           class="has-attachment" 
                                           title="تحميل الملف المرفق: {{ $app->attachment_name }}">
                                            <i class="fas fa-paperclip"></i>
                                            <span class="badge bg-success" style="font-size: 0.6rem;">ملف</span>
                                        </a>
                                    @else
                                        <span class="no-attachment">
                                            <i class="fas fa-paperclip"></i>
                                            <span class="badge bg-secondary" style="font-size: 0.6rem;">لا يوجد</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php
                                        $statusClass = match($app->status) {
                                            'جديد' => 'status-badge-new',
                                            'في انتظار المستندات' => 'status-badge-waiting',
                                            'تم استلام المستندات' => 'status-badge-received',
                                            'تم التعيين' => 'status-badge-hired',
                                            default => 'status-badge-new'
                                        };
                                    @endphp
                                    <span class="badge-status {{ $statusClass }}">{{ $app->status }}</span>
                                </td>
                                <td class="text-center">{{ $app->created_at->format('d/m/Y') }}</td>
                                <td class="table-actions text-center">
                                    <a href="{{ route('job-applications.show', $app) }}" class="btn btn-sm btn-info text-white" title="عرض">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('طلبات التوظيف|تعديل')
                                    @if($app->status != 'تم التعيين')
                                    <a href="{{ route('job-applications.edit', $app) }}" class="btn btn-sm btn-warning" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endif
                                    @endcan
                                    @can('طلبات التوظيف|حذف')
                                    <form action="{{ route('job-applications.destroy', $app) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الطلب؟')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endcan
                                    @can('طلبات التوظيف|طباعة')
                                    <a href="{{ route('job-applications.print', $app) }}" target="_blank" class="btn btn-sm btn-secondary" title="طباعة">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    @endcan
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x d-block mb-2 opacity-50"></i>
                                    لا توجد طلبات توظيف
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
          
        </div>
    </div>
</div>
@endsection