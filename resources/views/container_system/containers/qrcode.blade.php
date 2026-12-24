@extends('layouts.app')

@section('title', 'QR Code - ' . $container->name)

@section('content')
<div class="qr-page">
    <div class="container py-4 py-md-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                {{-- بطاقة QR Code --}}
                <div class="qr-card card shadow-sm border-0 rounded-4 overflow-hidden">
                    {{-- رأس البطاقة --}}
                    <div class="card-header bg-gradient-primary text-white text-center py-4">
                        <i class="fas fa-qrcode fa-2x mb-2 d-block"></i>
                        <h4 class="mb-0 fw-bold">رمز الاستجابة السريع</h4>
                        <p class="mb-0 small opacity-75">QR Code</p>
                    </div>
                    
                    {{-- محتوى البطاقة --}}
                    <div class="card-body text-center p-4 p-md-5">
                        {{-- مكان ظهور QR Code --}}
                        <div class="qr-container mb-4">
                            <div id="qrcode" class="mx-auto"></div>
                        </div>
                        
                        {{-- معلومات الحاوية --}}
                        <div class="info-section border-top pt-4 mt-2">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="info-item d-flex align-items-center justify-content-between p-2 bg-light rounded">
                                        <span class="fw-medium text-muted">
                                            <i class="fas fa-box text-primary me-2"></i>اسم الحاوية:
                                        </span>
                                        <span class="fw-bold">{{ $container->name }}</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="info-item d-flex align-items-center justify-content-between p-2 bg-light rounded">
                                        <span class="fw-medium text-muted">
                                            <i class="fas fa-barcode text-primary me-2"></i>الباركود:
                                        </span>
                                        <code class="bg-white px-2 py-1 rounded">{{ $container->barcode }}</code>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="info-item d-flex align-items-center justify-content-between p-2 bg-light rounded">
                                        <span class="fw-medium text-muted">
                                            <i class="fas fa-tag text-primary me-2"></i>الرمز:
                                        </span>
                                        <span class="fw-bold">{{ $container->code }}</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="info-item d-flex align-items-center justify-content-between p-2 bg-light rounded">
                                        <span class="fw-medium text-muted">
                                            <i class="fas fa-link text-primary me-2"></i>الرابط:
                                        </span>
                                        <small class="text-muted text-truncate" style="max-width: 200px;">
                                            {{ route('containers.show', $container) }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- أزرار التحكم --}}
                    <div class="card-footer bg-light text-center py-3 border-0">
                        <button onclick="printQRCode()" class="btn btn-primary px-4">
                            <i class="fas fa-print me-2"></i>طباعة
                        </button>
                        <a href="{{ route('containers.show', $container) }}" class="btn btn-outline-secondary ms-2 px-4">
                            <i class="fas fa-arrow-right me-2"></i>عودة
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- تحميل مكتبة QR Code --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    // إنشاء QR Code عند تحميل الصفحة
    document.addEventListener('DOMContentLoaded', function() {
        var url = "{{ route('containers.show', $container) }}";
        
        // التأكد من وجود العنصر قبل إنشاء QR Code
        var qrcodeContainer = document.getElementById("qrcode");
        if (qrcodeContainer) {
            // مسح أي محتوى سابق
            qrcodeContainer.innerHTML = '';
            
            // إنشاء QR Code جديد
            var qrcode = new QRCode(qrcodeContainer, {
                text: url,
                width: 250,
                height: 250,
                colorDark: "#667eea",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        }
    });
    
    // وظيفة الطباعة المحسنة
    function printQRCode() {
        // إضافة كلاس خاص للطباعة
        document.body.classList.add('printing');
        
        // طباعة الصفحة
        window.print();
        
        // إزالة الكلاس بعد الطباعة (مع تأخير بسيط)
        setTimeout(function() {
            document.body.classList.remove('printing');
        }, 500);
    }
</script>

<style>
    /* تنسيق البطاقة */
    .qr-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .qr-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.15) !important;
    }
    
    /* تدرج لوني للرأس */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    /* تنسيق حاوية QR Code */
    .qr-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 280px;
    }
    
    #qrcode {
        display: inline-block;
    }
    
    #qrcode canvas {
        border-radius: 15px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    
    #qrcode canvas:hover {
        transform: scale(1.02);
    }
    
    /* تنسيق معلومات الحاوية */
    .info-item {
        transition: all 0.2s ease;
    }
    
    .info-item:hover {
        background-color: #e9ecef !important;
        transform: translateX(5px);
    }
    
    /* ========== تحسينات الطباعة ========== */
    @media print {
        /* إخفاء جميع العناصر غير المرغوب فيها */
        .navbar,
        .sidebar,
        .footer,
        .btn,
        .card-footer,
        .header,
        nav,
        .page-header,
        .breadcrumb,
        .btn-group,
        .action-buttons,
        .modal,
        .modal-backdrop {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            height: 0 !important;
            width: 0 !important;
            overflow: hidden !important;
        }
        
        /* إخفاء الفوتر والنافبار بشكل خاص */
        footer,
        .footer,
        nav.navbar,
        .navbar,
        aside,
        .sidebar-menu {
            display: none !important;
        }
        
        /* تنسيق البطاقة للطباعة */
        .qr-card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .card-header {
            background: #f8f9fa !important;
            color: #000 !important;
            border-bottom: 2px solid #667eea !important;
        }
        
        .card-header h4,
        .card-header p {
            color: #000 !important;
        }
        
        /* إظهار QR Code بشكل واضح */
        #qrcode canvas {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            max-width: 200px !important;
            height: auto !important;
        }
        
        /* تنسيق المعلومات للطباعة */
        .info-item {
            background-color: #f8f9fa !important;
            border: 1px solid #e9ecef !important;
            margin-bottom: 8px !important;
        }
        
        .info-item span {
            color: #000 !important;
        }
        
        code {
            background-color: #fff !important;
            border: 1px solid #ddd !important;
        }
        
        /* إزالة الظلال والخلفيات */
        .shadow-sm,
        .shadow {
            box-shadow: none !important;
        }
        
        /* تنسيق الصفحة العامة */
        body {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .container {
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        
        .qr-page {
            padding: 0 !important;
            margin: 0 !important;
        }
        
        /* إظهار الروابط كنص */
        a[href]:after {
            content: " (" attr(href) ")";
            font-size: 0.8em;
            font-weight: normal;
            color: #666;
        }
        
        /* إخفاء الروابط داخل الأزرار */
        .btn a[href]:after,
        a.btn[href]:after {
            content: "" !important;
        }
    }
    
    /* تنسيق إضافي للشاشات الصغيرة */
    @media (max-width: 768px) {
        .qr-card {
            margin: 0 1rem;
        }
        
        #qrcode canvas {
            width: 200px !important;
            height: 200px !important;
        }
        
        .info-item {
            flex-direction: column;
            text-align: center;
        }
        
        .info-item .text-truncate {
            max-width: 100% !important;
            margin-top: 5px;
        }
    }
    
    /* تنسيق شريط التمرير المخصص */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>


<script>
    // منع ظهور الفوتر والنافبار عند الطباعة
    window.onbeforeprint = function() {
        // إخفاء العناصر الإضافية مؤقتاً
        var elementsToHide = document.querySelectorAll('nav, .navbar, footer, .footer, .sidebar, aside');
        elementsToHide.forEach(function(el) {
            if (el) {
                el.setAttribute('data-print-hide', 'true');
                el.style.display = 'none';
            }
        });
    };
    
    window.onafterprint = function() {
        // إعادة ظهور العناصر بعد الطباعة
        var elementsToShow = document.querySelectorAll('[data-print-hide="true"]');
        elementsToShow.forEach(function(el) {
            el.style.display = '';
            el.removeAttribute('data-print-hide');
        });
    };
</script>

@endsection