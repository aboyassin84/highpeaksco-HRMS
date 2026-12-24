<style>
    .custom-small {
        font-size: 0.85rem;
        color: #6c757d;
        display: block;
        margin-top: 0.25rem;
    }

    .insurance-hint {
        color: #dc3545;
        font-size: 0.85rem;
        display: block;
        margin-top: 0.25rem;
    }

    /* تصميم بطاقة الهوية الأفقية */
    .id-card {
        width: 85mm;
        height: 54mm;
        border-radius: 5mm;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
        font-family: 'Noto Naskh Arabic', sans-serif;
        margin: 0 auto;
    }
    
    .id-card-bg {
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 26%;
        background: linear-gradient(135deg, #f1c27d 0%, #d4af37 100%);
        z-index: 0;
    }
    
    .id-card-content {
        position: relative;
        padding: 14px;
        display: flex;
        height: 100%;
        z-index: 1;
    }
    
    .id-photo {
        width: 23mm;
        height: 26mm;
        margin-top: 40px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .id-photo img {
        border-radius: 3mm;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .id-details {
        flex: 1;
        padding-right: 8px;
        padding-left: 0px;
        color: black;
    }
    
    /* تحديث تنسيق اسم الشركة ليكون في المنتصف */
    .id-company {
        font-size: 13px;
        color: black;
        position: absolute;
        top: 14px;
        left: 50%;
        transform: translateX(-50%);
        font-weight: bold;
        text-shadow: 0 1px 2px rgba(0,0,0,0.6);
        z-index: 1;
        text-align: center;
        width: 100%;
    }
    
    /* تحديث تنسيق الشعار الأيمن */
    .id-logo-right {
        position: absolute;
        top: 10px;
        left: 12px;
        width: 50px;
        height: 35px;
        border-radius: 20%;
        background: white;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 1px 3px rgba(255,255,255,0.3);
        z-index: 1;
    }

  /* إضافة شعار على اليسار - دائري بالكامل */
    .id-logo-left {
        position: absolute;
        top: 6px;
        right: 12px;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: white;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 1px 3px rgba(255,255,255,0.3);
        z-index: 1;
    }
    
    .id-logo-left img {
        width: 100%;
        height: auto;
        object-fit: contain; /* تغيير من center إلى contain لضمان ظهور الصورة كاملة */
        display: block;
    }
    
    .id-logo-right img
    {
        padding-bottom: 10px;
        width: 61%;
        height: auto;
        object-fit: center;
        transform: translatey(10%);
    }
    
   
    
    .id-title {
        font-size: 13px;
        font-weight: bold;
        margin-right: 22px;
        margin-bottom: 6px;
        margin-top: 18px;
        color: black;
        position: relative;
        z-index: 1;
    }
    
    .id-field {
        margin-bottom: 5px;
        font-size: 10px;
    }
    
    .id-label {
        font-weight: 1000;
        display: inline-block;
        width: 58px;
        color: black;
    }
    
    .id-value {
        display: inline-block;
        color: #333;
        font-size: 10px;
        font-weight: 850;
    }
    
    .id-name {
        font-size: 15px;
        font-weight: bold;
        margin-bottom: 8px;
        border-bottom: 1px solid #eee;
        padding-bottom: 5px;
        color: #333;
    }
    
    .id-employee-number {
        position: absolute;
        bottom: 5px;
        left: 50%;
        transform: translateX(-50%);
        font-family: 'Roboto', sans-serif;
        font-size: 15px;
        font-weight: 560;
        color: #333;
        background: rgba(255, 255, 255, 0.8);
        padding: 2px 8px;
        border-radius: 4px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.4);
        z-index: 1;
    }
    
    .id-expiry {
        position: absolute;
        bottom: 5px;
        left: 15px;
        font-size: 8px;
        color: #666;
        z-index: 1;
    }

    /* تصميم الوجه الخلفي للبطاقة الأفقية */
    .id-card-back {
        width: 85mm;
        height: 54mm;
        border-radius: 5mm;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        position: relative;
        overflow: hidden;
        font-family: 'Noto Naskh Arabic', sans-serif;
        margin: 0 auto;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        color: white;
        text-align: center;
        padding-bottom: 15px;
    }

    .back-content {
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 14px;
        position: relative;
        width: 100%;
        box-sizing: border-box;
    }

    .id-card-back::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url("{{ asset('img/card_logoo.jpg') }}") center center / 100% auto no-repeat;
        z-index: 0;
        pointer-events: none;
    }

    /* تصميم بطاقة الهوية الرأسية */
    .id-card-vertical {
        width: 59mm;
        height: 85mm;
        border-radius: 5mm;
        background: linear-gradient(180deg, #ffffff 0%, #f8f8f8 100%);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        position: relative;
        overflow: hidden;
        font-family: 'Noto Naskh Arabic', sans-serif;
        margin: 0 auto;
        border: 1px solid #e5c07b;
    }

    .id-card-vertical-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 30%;
        background: linear-gradient(180deg, #e5c07b 0%, rgba(229, 192, 123, 0.3) 100%);
        z-index: 0;
    }

    .id-card-vertical-content {
        position: relative;
        padding: 12px;
        display: flex;
        flex-direction: column;
        height: 100%;
        z-index: 1;
        align-items: center;
    }

    .id-photo-vertical {
        width: 27mm;
        height: 30mm;
        margin-top: 13px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .id-photo-vertical img {
        border-radius: 3mm;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .id-details-vertical {
        flex: 1;
        padding: 3px;
        color: #333;
        text-align: center;
    }

    .id-field-vertical {
        margin-bottom: 5px;
        font-size: 11px;
        display: flex;
        justify-content: center;
        gap: 5px;
    }

    .id-label-vertical {
        font-weight: 800;
        color: #d1963b;
    }

    .id-value-vertical {
        color: #333;
        font-weight: 700;
    }

    .id-name-vertical {
        font-size: 14px;
        font-weight: 600;
        margin: 5px 0 8px;
        border-bottom: 1px solid #e5c07b;
        padding-bottom: 4px;
        color: #333;
    }

    .id-employee-number-vertical {
        position: absolute;
        bottom: 26px;
        left: 50%;
        transform: translateX(-50%);
        font-family: 'Roboto', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: #333;
        background: rgba(255, 255, 255, 0.85);
        padding: 3px 10px;
        border-radius: 3px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.2);
        z-index: 1;
    }

    .id-expiry-vertical {
        position: absolute;
        bottom: 6px;
        right: 8px;
        font-size: 9px;
        color: #666;
        z-index: 1;
    }

    /* إضافة خلفية اللوجو للبطاقة الأفقية الأمامية */
    .id-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0.09;
        z-index: 0;
        pointer-events: none;
    }

    /* إضافة خلفية اللوجو للبطاقة الرأسية الأمامية */
    .id-card-vertical::before {
        content: "";
        position: absolute;
        top: 52px;
        left: 0;
        width: 100%;
        height: 100%;
        background: url("{{ asset('img/card_logoo.jpg') }}") center center / 120% auto no-repeat;
        opacity: 0.09;
        z-index: 0;
        pointer-events: none;
    }

    /* تصميم الوجه الخلفي للبطاقة الرأسية */
    .id-card-back-vertical {
        width: 59mm;
        height: 85mm;
        border-radius: 5mm;
        background: linear-gradient(180deg, #e5c07b 0%, rgba(229, 192, 123, 0.5) 100%);
        position: relative;
        overflow: hidden;
        font-family: 'Noto Naskh Arabic', sans-serif;
        margin: 0 auto;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        color: #333;
        text-align: center;
        border: 1px solid #e5c07b;
        padding-bottom: 20px;
    }

    .back-content-vertical {
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        width: 100%;
        box-sizing: border-box;
    }

    .id-card-back-vertical::before {
        content: "";
        position: absolute;
        top: -22px;
        left: 0;
        width: 100%;
        height: 100%;
        background: url("{{ asset('img/card_logoo.jpg') }}") center center / 110% auto no-repeat;
        opacity: 0.3;
        z-index: 0;
        pointer-events: none;
    }

    .print-actions {
        text-align: center;
        margin: 20px 0;
    }

    .id-cards-container {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        flex-wrap: wrap;
        max-width: 100%;
        margin: 0 auto;
    }

    .id-cards-container > div {
        flex-shrink: 0;
    }

    /* Style for side-by-side card display */
    .card-pair {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        flex-wrap: wrap;
    }
</style>

<div class="card shadow-sm border-0">
    <div class="card-body p-4" id="container">
        <div class="accordion" id="idCardAccordion">
            <!-- الأكورديون للبطاقة الأفقية -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="horizontalCardHeading">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#horizontalCardCollapse" aria-expanded="false" aria-controls="horizontalCardCollapse">
                        البطاقة الأفقية
                    </button>
                </h2>
                <div id="horizontalCardCollapse" class="accordion-collapse collapse" aria-labelledby="horizontalCardHeading" data-bs-parent="#idCardAccordion">
                    <div class="accordion-body">
                        <div class="card-pair">
                            <div>
                                <div class="id-card" id="id-card-print">
                                    <div class="id-card-bg"></div>
                                    <!-- شعار على اليمين -->
                                    <div class="id-logo-right">
                                        <img src="{{ asset('img/card_logoo_2.jpg') }}" alt="شعار الشركة">
                                    </div>
                                    <!-- شعار على اليسار -->
                                    <div class="id-logo-left">
                                        <img src="{{ asset('img/card_logoo_3.jpg') }}" alt="شعار الشركة">
                                    </div>
                                    <!-- اسم الشركة في المنتصف -->
                                    <div class="id-company">شركة القمم العالية القابضة</div>
                                    <div class="id-card-content">
                                        <div class="id-photo">
                                            @if ($employee->photo)
                                                <img src="{{ asset('public/storage/' . $employee->photo) }}" alt="صورة الموظف">
                                            @else
                                                <span style="font-size: 9px; color: #999;">No Photo</span>
                                            @endif
                                        </div>
                                        <br>
                                        <div class="id-details">
                                            <div class="id-title">بطاقة موظف</div>
                                            <div class="id-name">{{ $employee->name }}</div>
                                            <div class="id-field">
                                                <span class="id-label">الوظيفة:</span>
                                                <span class="id-value">{{ $employee->job_title ?? 'غير محدد' }}</span>
                                            </div>
                                            <div class="id-field">
                                                <span class="id-label">القسم:</span>
                                                <span class="id-value">{{ $employee->department->name ?? 'غير محدد' }}</span>
                                            </div>
                                            <div class="id-field">
                                                <span class="id-label">المشروع:</span>
                                                <span class="id-value">{{ $employee->project->name ?? 'غير محدد' }}</span>
                                            </div>
                                            <div class="id-field">
                                                <span class="id-label">تاريخ التعييــن:</span>
                                                <span class="id-value">
                                                    {{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : 'غير محدد' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="id-expiry">
                                        صالحة حتى: 
                                        {{ \Carbon\Carbon::now()->addMonths(6)->format('Y-m-d') }}
                                    </div>
                                    <div class="id-employee-number">
                                        {{ $employee->job_number ? $employee->job_number : 'EMP-' . str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="id-card-back" id="id-card-back-print">
                                    <div class="back-content"></div>
                                </div>
                            </div>
                        </div>
                        <div class="print-actions mt-4 no-print">
                            <button onclick="downloadHighQualityIDCard('id-card-print', 'ID_Card_Horizontal_Front.png')" class="btn btn-success shadow-sm">
                                <i class="fas fa-download me-1"></i> تحميل وجه البطاقة الأفقية
                            </button>
                            <button onclick="downloadHighQualityIDCard('id-card-back-print', 'ID_Card_Horizontal_Back.png')" class="btn btn-success shadow-sm">
                                <i class="fas fa-download me-1"></i> تحميل ظهر البطاقة الأفقية
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الأكورديون للبطاقة الرأسية -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="verticalCardHeading">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#verticalCardCollapse" aria-expanded="false" aria-controls="verticalCardCollapse">
                        البطاقة الرأسية
                    </button>
                </h2>
                <div id="verticalCardCollapse" class="accordion-collapse collapse" aria-labelledby="verticalCardHeading" data-bs-parent="#idCardAccordion">
                    <div class="accordion-body">
                        <div class="card-pair">
                            <div>
                                <div class="id-card-vertical" id="id-card-vertical-print">
                                    <div class="id-card-vertical-bg"></div>
                                    <div class="id-card-vertical-content">
                                        <div class="id-photo-vertical">
                                            @if ($employee->photo)
                                                <img src="{{ asset('public/storage/' . $employee->photo) }}" alt="صورة الموظف">
                                            @else
                                                <span style="font-size: 9px; color: #999;">No Photo</span>
                                            @endif
                                        </div>
                                        <div class="id-details-vertical">
                                            <div class="id-name-vertical">{{ $employee->name }}</div>
                                            <div class="id-field-vertical">
                                                <span class="id-label-vertical">الوظيفة:</span>
                                                <span class="id-value-vertical">{{ $employee->job_title ?? 'غير محدد' }}</span>
                                            </div>
                                            <div class="id-field-vertical">
                                                <span class="id-label-vertical">القسم:</span>
                                                <span class="id-value-vertical">{{ $employee->department->name ?? 'غير محدد' }}</span>
                                            </div>
                                            <div class="id-field-vertical">
                                                <span class="id-label-vertical">المشروع:</span>
                                                <span class="id-value-vertical">{{ $employee->project->name ?? 'غير محدد' }}</span>
                                            </div>
                                            <div class="id-field-vertical">
                                                <span class="id-label-vertical">تاريخ التعيين:</span>
                                                <span class="id-value-vertical">
                                                    {{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : 'غير محدد' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="id-expiry-vertical">
                                        صالحة حتى: 
                                        {{ \Carbon\Carbon::now()->addMonths(6)->format('Y-m-d') }}
                                    </div>
                                    <div class="id-employee-number-vertical">
                                        {{ $employee->job_number ? $employee->job_number : 'EMP-' . str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="id-card-back-vertical" id="id-card-back-vertical-print">
                                    <div class="back-content-vertical"></div>
                                </div>
                            </div>
                        </div>
                        <div class="print-actions mt-4 no-print">
                            <button onclick="downloadHighQualityIDCard('id-card-vertical-print', 'ID_Card_Vertical_Front.png')" class="btn btn-warning shadow-sm">
                                <i class="fas fa-download me-1"></i> تحميل وجه البطاقة الرأسية
                            </button>
                            <button onclick="downloadHighQualityIDCard('id-card-back-vertical-print', 'ID_Card_Vertical_Back.png')" class="btn btn-warning shadow-sm">
                                <i class="fas fa-download me-1"></i> تحميل ظهر البطاقة الرأسية
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// دالة محسنة لتحميل البطاقات بدقة عالية
function downloadHighQualityIDCard(elementId, fileName) {
    const element = document.getElementById(elementId);
    
    // تحديد نسبة التكبير/الدقة
    const scale = 3; // زيادة الدقة 3 مرات
    
    // تحديد الأبعاد بناءً على نوع البطاقة
    let cardWidth, cardHeight;
    if (elementId.includes('vertical')) {
        cardWidth = 59 * 3.78 * scale; // تحويل 59mm إلى بكسل (1mm ≈ 3.78px)
        cardHeight = 85 * 3.78 * scale; // تحويل 85mm إلى بكسل
    } else {
        cardWidth = 85 * 3.78 * scale; // تحويل 85mm إلى بكسل
        cardHeight = 54 * 3.78 * scale; // تحويل 54mm إلى بكسل
    }

    // تهيئة html2canvas مع إعدادات الدقة العالية
    html2canvas(element, {
        scale: scale,
        useCORS: true,
        allowTaint: true,
        logging: false,
        width: cardWidth / scale,
        height: cardHeight / scale,
        onclone: function(clonedDoc) {
            const clonedElement = clonedDoc.getElementById(elementId);
            clonedElement.style.width = (cardWidth / scale) + 'px';
            clonedElement.style.height = (cardHeight / scale) + 'px';
        }
    }).then(canvas => {
        // إنشاء رابط للتحميل
        const link = document.createElement('a');
        link.download = fileName;
        link.href = canvas.toDataURL('image/png', 1.0); // جودة 100%
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }).catch(error => {
        console.error('Error generating card:', error);
        alert('حدث خطأ أثناء إنشاء البطاقة. يرجى المحاولة مرة أخرى.');
    });
}
</script>