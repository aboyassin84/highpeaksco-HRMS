@extends('layouts.app')

@section('title', 'إدارة تعيين المشاريع للمستخدمين')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">📂 إدارة تعيين المشاريع للمستخدمين</h4>
                </div>
                <div class="card-body" id="container">
                    @include('partials.alerts')

                    <div class="table-responsive">
                        <table id="userProjectsTable" class="table table-bordered table-striped text-center">
                            <thead class="table-success">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">اسم المستخدم</th>
                                    <th class="text-center">البريد الإلكتروني</th>
                                    <th class="text-center">المشاريع المعينة</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->name }}<br> (عدد المشاريع: {{ $user->projects->count() }})</td>

                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if ($user->projects->isNotEmpty())
                                                <ul class="list-unstyled mb-0">
                                                    @foreach ($user->projects as $project)
                                                        <li>{{ $project->name }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('user_projects.edit', $user->id) }}"
                                                class="btn btn-warning btn-sm"
                                                style="font-size: 0.75rem; padding: 0.35rem 0.6rem;">
                                                ✏ تعديل
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#userProjectsTable').DataTable({
                "pageLength": 50,
                "lengthMenu": [10, 25, 50, 100],
                "language": {
                    "lengthMenu": "عرض _MENU_ بالصفحة",
                    "zeroRecords": "لا توجد سجلات متاحة",
                    "info": "عرض الصفحة _PAGE_ من _PAGES_",
                    "infoEmpty": "لا توجد سجلات متاحة",
                    "infoFiltered": "(تمت تصفيتها من _MAX_ سجل إجمالي)",
                    "paginate": {
                        "first": "الأولى",
                        "last": "الأخيرة",
                        "next": "التالية",
                        "previous": "السابقة"
                    },
                    "search": "بحث:"
                }
            });
        });
    </script>
@endsection