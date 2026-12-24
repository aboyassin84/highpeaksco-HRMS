@extends('layouts.app')
@section('title', $report->title)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="fas fa-file-alt text-primary me-2"></i>{{ $report->title }}</h4>
        <div>
            <a href="{{ route('freeReports.print', $report->id) }}" class="btn btn-success" target="_blank">
                <i class="fas fa-print me-1"></i> طباعة
            </a>
            <a href="{{ route('freeReports.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i> رجوع
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4"><strong>رقم التقرير:</strong> {{ $report->report_number }}</div>
                <div class="col-md-4"><strong>التاريخ:</strong> {{ $report->report_date->format('d/m/Y') }}</div>
                <div class="col-md-4">
                    <strong>الحالة:</strong>
                    @if($report->status == 'draft')
                        <span class="badge bg-warning text-dark">📝 مسودة</span>
                    @elseif($report->status == 'final')
                        <span class="badge bg-success">✅ نهائي</span>
                    @elseif($report->status == 'sent')
                        <span class="badge bg-info">📨 مرسل</span>
                    @endif
                </div>
                @if($report->recipient)
                <div class="col-md-6"><strong>المرسل إليه:</strong> {{ $report->recipient }}</div>
                @endif
                @if($report->recipient_position)
                <div class="col-md-6"><strong>وظيفة المرسل إليه:</strong> {{ $report->recipient_position }}</div>
                @endif
                @if($report->project)
                <div class="col-md-6"><strong>المشروع:</strong> {{ $report->project->name }}</div>
                @endif
            </div>
            <hr>
            <div style="font-size: 16px; line-height: 2; direction: rtl; padding: 10px;">
                {!! nl2br(e($report->content)) !!}
            </div>
        </div>
    </div>
</div>
@endsection