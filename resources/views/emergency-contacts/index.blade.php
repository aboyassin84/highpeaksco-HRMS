@extends('layouts.app')
@section('title', 'نموذج معلومات الطوارئ')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white py-3">
            <h4 class="mb-0 text-center">🚨 نموذج معلومات الطوارئ</h4>
        </div>

        <div class="card-body p-4">
            @include('partials.alerts')

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                هذا النموذج مخصص <strong>للموظفين بالدولار (USD) فقط</strong>.
            </div>

            {{-- اختيار المشروع --}}
            <form method="GET" action="{{ route('emergency-contacts.index') }}" class="mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">اختر المشروع</label>
                        <select name="project_id" class="form-select" onchange="this.form.submit()">
                            <option value="">-- اختر مشروع --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" 
                                    {{ (string)$selectedProjectId === (string)$project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> عرض
                        </button>
                    </div>
                </div>
            </form>

            {{-- جدول الموظفين --}}
            @if($selectedProjectId)
                @if($employees->isEmpty())
                    <div class="alert alert-warning">
                        ⚠️ لا يوجد موظفين نشطين بالدولار في هذا المشروع.
                    </div>
                @else
                    {{-- ✅ الإحصائيات --}}
                    @php
                        $totalCount = $employees->count();
                        $completedCount = $employees->filter(fn($emp) => $emp->emergencyContact !== null)->count();
                        $missingCount = $totalCount - $completedCount;
                    @endphp

                    <div class="row mb-4 text-center">
                        {{-- إجمالي --}}
                        <div class="col-md-4 mb-2 mb-md-0">
                            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #1e3c72, #2a5298); color: white;">
                                <div class="card-body py-3">
                                    <h6 class="mb-1 text-white-50">👥 إجمالي الموظفين</h6>
                                    <h2 class="mb-0 fw-bold">{{ $totalCount }}</h2>
                                </div>
                            </div>
                        </div>
                        
                        {{-- مكتمل --}}
                        <div class="col-md-4 mb-2 mb-md-0">
                            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #11998e, #38ef7d); color: white;">
                                <div class="card-body py-3">
                                    <h6 class="mb-1 text-white-50">✅ مكتمل البيانات</h6>
                                    <h2 class="mb-0 fw-bold">{{ $completedCount }}</h2>
                                </div>
                            </div>
                        </div>

                        {{-- بدون بيانات --}}
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f12711, #f5af19); color: white;">
                                <div class="card-body py-3">
                                    <h6 class="mb-1 text-white-50">⏳ بدون بيانات</h6>
                                    <h2 class="mb-0 fw-bold">{{ $missingCount }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- ✅ نهاية الإحصائيات --}}

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center align-middle DataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>الوظيفة</th>
                                    <th>القسم</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employees as $emp)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $emp->name }}</td>
                                        <td>{{ $emp->job_title ?? '-' }}</td>
                                        <td>{{ $emp->department->name ?? '-' }}</td>
                                        <td>
                                            @if($emp->emergencyContact)
                                                <span class="badge bg-success">✅ مكتمل</span>
                                            @else
                                                <span class="badge bg-warning text-dark">⏳ بدون بيانات</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{-- زر فتح النموذج --}}
                                            <a href="{{ route('emergency-contacts.show', $emp->id) }}"
                                               class="btn btn-sm btn-primary" title="فتح النموذج للتعديل">
                                                <i class="fas fa-edit"></i> فتح
                                            </a>
                            
                                            {{-- ✅ زر الطباعة متاح دائماً (فارغ أو مكتمل) --}}
                                            <a href="{{ route('emergency-contacts.print', $emp->id) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-danger" title="طباعة النموذج">
                                                <i class="fas fa-print"></i> طباعة
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @else
                <div class="alert alert-light border text-center">
                    👆 اختر المشروع لعرض الموظفين
                </div>
            @endif
        </div>
    </div>
</div>
@endsection