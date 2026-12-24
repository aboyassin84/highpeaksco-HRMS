@extends('layouts.app')
@section('title', 'تعديل التقرير')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="fas fa-edit text-warning me-2"></i>تعديل التقرير</h4>
        <a href="{{ route('freeReports.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-1"></i> رجوع
        </a>
    </div>

    <form action="{{ route('freeReports.update', $report->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">عنوان التقرير <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ $report->title }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">تاريخ التقرير</label>
                        <input type="date" name="report_date" class="form-control" value="{{ $report->report_date->format('Y-m-d') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">المرسل إليه</label>
                        <input type="text" name="recipient" class="form-control" value="{{ $report->recipient }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">وظيفة المرسل إليه</label>
                        <input type="text" name="recipient_position" class="form-control" value="{{ $report->recipient_position }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">المشروع</label>
                        <select name="project_id" class="form-select">
                            <option value="">بدون مشروع</option>
                            @foreach($projects ?? [] as $project)
                                <option value="{{ $project->id }}" {{ $report->project_id == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">حالة التقرير</label>
                        <select name="status" class="form-select">
                            <option value="draft" {{ $report->status == 'draft' ? 'selected' : '' }}>📝 مسودة</option>
                            <option value="final" {{ $report->status == 'final' ? 'selected' : '' }}>✅ نهائي</option>
                            <option value="sent" {{ $report->status == 'sent' ? 'selected' : '' }}>📨 مرسل</option>
                        </select>
                    </div>

                    <div class="col-12 mt-3">
                        <label class="form-label fw-bold">محتوى التقرير <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="14" required>{{ $report->content }}</textarea>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="form-label fw-bold">اسم المرسل</label>
                        <input type="text" name="sender_name" class="form-control" value="{{ $report->sender_name }}">
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="form-label fw-bold">وظيفة المرسل</label>
                        <input type="text" name="sender_position" class="form-control" value="{{ $report->sender_position }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">التوقيع</label>
                        <input type="text" name="signature" class="form-control" value="{{ $report->signature }}">
                    </div>

                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-save me-2"></i> تحديث
                        </button>
                        <a href="{{ route('freeReports.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                            <i class="fas fa-times me-2"></i> إلغاء
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection