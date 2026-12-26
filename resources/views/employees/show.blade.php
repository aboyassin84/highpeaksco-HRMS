    @extends('layouts.app')
    
@section('title', 'ملف ' . $employee->name)
    
    @section('content')
        @include('employees.partials.profile-view')
@endsection

@push('scripts')
<script>
@include('employees.partials.print-acknowledgment-script')

document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 'P')) {
        e.preventDefault();
        window.open(@json(route('employees.print-file', $employee)), '_blank');
    }
});
</script>
@endpush
