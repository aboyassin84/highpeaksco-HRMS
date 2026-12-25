<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Language" content="{{ app()->getLocale() }}">

    <title>@yield('title', config('app.company_name', config('app.name', 'Laravel')))</title>
    @include('partials.og-meta')
    <link rel="icon" href="{{ asset('og-image.jpg') }}" type="image/jpeg">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

    <!-- CSS Libraries -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap{{ app()->getLocale() === 'ar' ? '.rtl' : '' }}.min.css"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('logoo.jpg') }}">

    <!-- App Styles -->
    <!--@vite(['resources/css/' . (app()->getLocale() === 'ar' ? 'rtl' : 'ltr') . '.css'])-->

    <link rel="stylesheet" href="{{ asset('assets/css/' . (app()->getLocale() === 'ar' ? 'rtl' : 'ltr') . '.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/hrms-ui.css') }}?v=20261225g">

  
</head>

<body class="d-flex flex-column min-vh-100 has-hrms-topbar {{ !empty($impersonating) ? 'is-impersonating' : '' }} {{ !empty($viewOnly) ? 'is-view-only' : '' }}">
    <div class="flex-grow-1 bg-gray-100">
        @include('layouts.navigation')

        <!-- Page Content -->
        <main class="py-5">
            <div class="container mt-4">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="card shadow-sm ">
                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    @include('layouts.footer')

    <!-- JS Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <!-- JSZip for Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <!-- App Scripts -->
    <script  src="{{ asset('assets/js/app.js') }}?v=20261225g"></script>
    <script>
    const companyName = "{{ config('app.company_name') }}";
    const logoUrl = "{{ asset('img/logoo.jpg') }}";
    const currentUserName = "{{ Auth::user()->name ?? 'مستخدم غير معروف' }}";
</script>


    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8f9fa;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .table {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .btn {
            border-radius: 8px;
            padding: 8px 16px;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .badge {
            font-size: 0.9rem;
            padding: 6px 12px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
        }
    </style>
    <script>
        $(document).ready(function() {
            // إعدادات Toastr
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            // التحقق من وجود رسائل Laravel وإظهارها باستخدام Toastr
            @if (session()->has('success'))
                toastr.success("{{ session('success') }}");
            @endif

            @if (session()->has('error'))
                toastr.error("{{ session('error') }}");
            @endif

            @if (session()->has('info'))
                toastr.info("{{ session('info') }}");
            @endif

            @if (session()->has('warning'))
                toastr.warning("{{ session('warning') }}");
            @endif

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    toastr.error("{{ $error }}");
                @endforeach
            @endif
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        @if(!empty($impersonating))
        $(document).ajaxSend(function (event, xhr, settings) {
            var method = (settings.type || 'GET').toUpperCase();
            var url = settings.url || '';
            if (['POST', 'PUT', 'PATCH', 'DELETE'].indexOf(method) === -1) {
                return;
            }
            if (url.indexOf('/impersonation/stop') !== -1) {
                return;
            }
            if ((settings.data && String(settings.data).indexOf('draw=') !== -1)) {
                return;
            }
            xhr.abort();
            if (window.toastr) {
                toastr.warning('وضع التقمص للعرض فقط. لا يمكن تنفيذ هذا الإجراء.');
            }
        });
        @endif
    </script>
    @include('partials.pending-hires-modal')
    @include('partials.impersonation-banner')
    @include('partials.view-only-banner')
    @stack('modals')
    @stack('scripts')
</body>

</html>
