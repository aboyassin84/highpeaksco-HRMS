@extends('layouts.app')

@section('title', 'لائحة الشركة')

@section('content')
<div class="container">
    <div class="col-lg-10 mx-auto">
        <div class="card shadow-sm">
            <div class="alert text-white text-center fw-bold bg-dark mb-0">
                <h4 class="mb-0"><i class="fas fa-book me-2"></i>لائحة الشركة في البوابة</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="alert alert-info">
                    النص المحفوظ هنا هو نفسه الذي يظهر في صفحة اللائحة داخل بوابة الموظفين. أي تعديل يظهر فوراً.
                </div>
                <form method="POST" action="{{ route('portal-bylaws.update') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">العنوان</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $bylaw->title ?? 'لائحة الشركة') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">نص اللائحة</label>
                        <textarea name="body" class="form-control" rows="18" required>{{ old('body', $bylaw->body ?? '') }}</textarea>
                    </div>
                    <button class="btn btn-primary">حفظ اللائحة</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
