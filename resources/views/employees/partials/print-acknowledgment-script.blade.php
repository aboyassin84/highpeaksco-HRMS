function printAcknowledgment() {
    const employeeName = '{{ $employee->name }}';
    const jobTitle = '{{ $employee->job_title ?? "غير محدد" }}';
    const jobNumber = '{{ $employee->job_number ?? "EMP-" . $employee->id }}';
    const department = '{{ $employee->department->name ?? "غير محدد" }}';
    
    // ===== بيانات الشيفت =====
    @if($employee->shift)
        const shiftName = '{{ $employee->shift->name ?? "" }}';
        const shiftStart = '{{ $employee->shift->start_time ? substr($employee->shift->start_time, 0, 5) : "" }}';
        const shiftEnd = '{{ $employee->shift->end_time ? substr($employee->shift->end_time, 0, 5) : "" }}';
    @else
        const shiftName = '';
        const shiftStart = '';
        const shiftEnd = '';
    @endif
    
    const today = new Date();
    const months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
                    'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    const formattedDate = today.getDate() + ' ' + months[today.getMonth()] + ' ' + today.getFullYear();

    const printWindow = window.open('', '_blank', 'width=900,height=700');
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>إقرار - ${employeeName}</title>
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Noto+Kufi+Arabic:wght@400;500;600;700;800;900&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                html, body {
                    margin: 0;
                    padding: 0;
                    width: 100%;
                    min-height: 100%;
                    background: #f0f0f0;
                    direction: rtl;
                    font-family: 'Cairo', 'Noto Kufi Arabic', sans-serif;
                }
                
                .no-print {
                    text-align: center;
                    padding: 12px;
                    background: #fff;
                    border-bottom: 2px solid #ddd;
                    position: sticky;
                    top: 0;
                    z-index: 1000;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                }
                .no-print button {
                    padding: 9px 28px;
                    border: none;
                    border-radius: 6px;
                    font-size: 14px;
                    font-weight: 700;
                    cursor: pointer;
                    font-family: 'Cairo', sans-serif;
                    margin: 0 8px;
                    transition: all 0.3s;
                }
                .no-print .btn-print {
                    background: #C9A84C;
                    color: #0A1628;
                }
                .no-print .btn-print:hover {
                    background: #dbb95e;
                    transform: translateY(-2px);
                }
                .no-print .btn-close {
                    background: #333;
                    color: #fff;
                }
                .no-print .btn-close:hover {
                    background: #555;
                }
                
                .acknowledgment-wrapper {
                    padding: 15px;
                    display: flex;
                    justify-content: center;
                }
                
                .acknowledgment-page {
                    width: 210mm;
                    min-height: 297mm;
                    background: #ffffff;
                    padding: 10mm 16mm;
                    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
                    border-radius: 8px;
                    position: relative;
                    display: flex;
                    flex-direction: column;
                }
                
                /* ===== HEADER ===== */
                .ack-header {
                    text-align: center;
                    border-bottom: 3px solid #0A1628;
                    padding-bottom: 10px;
                    margin-bottom: 15px;
                }
                .ack-header-row {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 15px;
                }
                .ack-header-left, .ack-header-right {
                    flex: 1;
                    font-size: 11px;
                    color: #555;
                    line-height: 1.7;
                    font-family: 'Cairo', sans-serif;
                }
                .ack-header-left { text-align: right; }
                .ack-header-right { text-align: left; }
                .ack-header-center {
                    text-align: center;
                    flex: 2;
                }
                .ack-logo {
                    width: 65px;
                    height: 65px;
                    margin: 0 auto 4px;
                    border-radius: 50%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border: 2px solid #C9A84C;
                    background: white;
                }
                .ack-logo img {
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                    padding: 3px;
                }
                .ack-company-name {
                    color: #0A1628;
                    font-weight: 900;
                    margin: 0;
                    font-size: 18px;
                    font-family: 'Cairo', sans-serif;
                    letter-spacing: 0.5px;
                    line-height: 1.3;
                }
                .ack-company-sub {
                    font-size: 10px;
                    color: #666;
                    margin-top: 2px;
                    font-weight: 500;
                    font-family: 'Cairo', sans-serif;
                }
                
                /* ===== TITLE ===== */
                .ack-title-box {
                    text-align: center;
                    margin: 8px 0 15px;
                }
                .ack-title-box h2 {
                    color: #0A1628;
                    font-size: 20px;
                    margin: 0;
                    font-family: 'Cairo', sans-serif;
                    font-weight: 900;
                    background: linear-gradient(135deg, #faf9f6, #f0ede5);
                    display: inline-block;
                    padding: 6px 35px;
                    border: 2px solid #C9A84C;
                    border-radius: 8px;
                    letter-spacing: 1px;
                }
                
                /* ===== EMPLOYEE INFO BOX ===== */
                .ack-employee-info {
                    background: linear-gradient(135deg, #fbf9f4 0%, #f5f0e6 100%);
                    border-right: 4px solid #C9A84C;
                    border-radius: 6px;
                    padding: 10px 15px;
                    margin-bottom: 15px;
                }
                .ack-info-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 6px 25px;
                }
                .ack-info-item {
                    display: flex;
                    align-items: baseline;
                    gap: 6px;
                    font-size: 13px;
                    font-family: 'Cairo', sans-serif;
                    line-height: 1.6;
                }
                .ack-info-item .label {
                    font-weight: 800;
                    color: #0A1628;
                    min-width: 95px;
                    font-size: 12px;
                }
                .ack-info-item .value {
                    color: #1a1a1a;
                    font-weight: 600;
                    font-size: 13px;
                }
                .ack-info-item .value.highlight {
                    color: #C9A84C;
                    font-weight: 800;
                }
                
                /* ===== BODY ===== */
                .ack-body {
                    flex: 1;
                    font-size: 14px;
                    line-height: 1.9;
                    color: #1a1a1a;
                    font-family: 'Cairo', sans-serif;
                    text-align: justify;
                }
                .ack-recipient {
                    font-size: 15px;
                    font-weight: 800;
                    color: #0A1628;
                    margin-bottom: 10px;
                    text-align: right;
                }
                .ack-greeting {
                    font-size: 14px;
                    font-weight: 700;
                    color: #0A1628;
                    margin-bottom: 10px;
                    text-align: right;
                }
                .ack-intro {
                    background: #fafaf7;
                    border-right: 3px solid #C9A84C;
                    padding: 8px 12px;
                    border-radius: 4px;
                    margin-bottom: 12px;
                    font-weight: 600;
                    font-size: 13px;
                    text-indent: 0 !important;
                    line-height: 1.8;
                }
                
                /* ===== LIST ===== */
                .ack-list {
                    list-style: none;
                    padding: 0;
                    margin: 10px 15px 12px 0;
                }
                .ack-list li {
                    padding: 5px 10px 5px 0;
                    margin-bottom: 5px;
                    font-size: 13px;
                    line-height: 1.8;
                    border-right: 3px solid #C9A84C;
                    padding-right: 12px;
                    text-indent: 0;
                }
                .ack-list li strong {
                    color: #0A1628;
                    font-weight: 800;
                }
                
                /* ===== CLOSING ===== */
                .ack-closing {
                    text-align: center;
                    font-size: 14px;
                    font-weight: 700;
                    color: #0A1628;
                    margin-top: 15px;
                    margin-bottom: 12px;
                    padding-top: 10px;
                    border-top: 2px dashed #e8e4d8;
                }
                
                /* ===== SIGNATURES ===== */
                .ack-signatures {
                    margin-top: auto;
                    padding-top: 15px;
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-end;
                    gap: 30px;
                }
                .ack-signature-box {
                    text-align: center;
                    flex: 1;
                }
                .ack-signature-line {
                    width: 170px;
                    border-bottom: 2px solid #0A1628;
                    margin: 0 auto 8px;
                    height: 45px;
                }
                .ack-signature-name {
                    font-weight: 900;
                    color: #0A1628;
                    font-size: 13px;
                    font-family: 'Cairo', sans-serif;
                    margin-bottom: 3px;
                }
                .ack-signature-title {
                    font-size: 11px;
                    color: #555;
                    font-weight: 600;
                    font-family: 'Cairo', sans-serif;
                }
                
                /* ===== FOOTER ===== */
                .ack-footer {
                    margin-top: 15px;
                    padding-top: 10px;
                    border-top: 1px solid #e8e4dc;
                    font-size: 10px;
                    color: #888;
                    text-align: center;
                    font-family: 'Cairo', sans-serif;
                    line-height: 1.6;
                }
                
                @media print {
                    html, body {
                        background: #fff !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }
                    .no-print {
                        display: none !important;
                    }
                    .acknowledgment-wrapper {
                        padding: 0 !important;
                    }
                    .acknowledgment-page {
                        width: 100% !important;
                        min-height: auto !important;
                        box-shadow: none !important;
                        border-radius: 0 !important;
                        padding: 8mm 14mm !important;
                    }
                    @page {
                        margin: 0 !important;
                        size: A4 portrait;
                    }
                }
            </style>
        </head>
        <body>
            <div class="no-print">
                <button class="btn-print" onclick="window.print()">🖨️ طباعة</button>
                <button class="btn-close" onclick="window.close()">✖ إغلاق</button>
            </div>
            
            <div class="acknowledgment-wrapper">
                <div class="acknowledgment-page">
                    
                    <!-- ===== HEADER ===== -->
                    <div class="ack-header">
                        <div class="ack-header-row">
                            <div class="ack-header-left">
                                <div><strong>التاريخ:</strong> ${formattedDate}</div>
                                <div><strong>الرقم الوظيفي:</strong> ${jobNumber}</div>
                            </div>
                            <div class="ack-header-center">
                                <div class="ack-logo">
                                    <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة"
                                         onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\\'fas fa-mountain\\' style=\\'font-size: 30px; color: #0A1628;\\'></i>'">
                                </div>
                                <h1 class="ack-company-name">شركة القمم العالية القابضة</h1>
                                <div class="ack-company-sub">للمقاولات والاستثمار العقاري</div>
                            </div>
                            <div class="ack-header-right">
                                <div><i class="fas fa-map-marker-alt" style="color: #C9A84C; width: 13px;"></i> بنغازي - ليبيا</div>
                                <div><i class="fas fa-envelope" style="color: #C9A84C; width: 13px;"></i> info@highpeaksco.com</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- ===== TITLE ===== -->
                    <div class="ack-title-box">
                        <h2>إقــرار والتزام</h2>
                    </div>
                    
                    <!-- ===== EMPLOYEE INFO ===== -->
                    <div class="ack-employee-info">
                        <div class="ack-info-grid">
                            <div class="ack-info-item">
                                <span class="label">👤 الاسم:</span>
                                <span class="value highlight">${employeeName}</span>
                            </div>
                            <div class="ack-info-item">
                                <span class="label">💼 المسمى الوظيفي:</span>
                                <span class="value">${jobTitle}</span>
                            </div>
                            <div class="ack-info-item">
                                <span class="label">🔢 الرقم الوظيفي:</span>
                                <span class="value highlight">${jobNumber}</span>
                            </div>
                            ${shiftName || shiftStart ? `
                            <div class="ack-info-item">
                                <span class="label">⏰ الشيفت:</span>
                                <span class="value">
                                    ${shiftName ? shiftName : ''}
                                    ${shiftStart && shiftEnd ? `(${shiftStart} - ${shiftEnd})` : ''}
                                </span>
                            </div>
                            ` : ''}
                        </div>
                    </div>
                    
                    <!-- ===== BODY ===== -->
                    <div class="ack-body">
                        <div class="ack-recipient">
                            السيد / ${employeeName} المحترم
                        </div>
                        
                        <div class="ack-greeting">
                            تحية طيبة وبعد،،،
                        </div>
                        
                        <div class="ack-intro">
                            نحيطكم علمًا بضرورة الالتزام التام بالتعليمات واللوائح المنظمة لسير العمل داخل الشركة، وذلك على النحو التالي:
                        </div>
                        
                                                <ul class="ack-list">
                            <li>
                                <strong>أولاً:</strong> الالتزام التام بمواعيد العمل الرسمية وبصمة الحضور والانصراف، حيث تُحتسب كل ثلاث حالات تأخير يوم خصم كامل وفقًا للنظام المعمول به.
                            </li>
                            <li>
                                <strong>ثانياً:</strong> يُعتبر الموظف متأخرًا إذا حضر بعد موعد بداية العمل بأكثر من (30) دقيقة، ويتم احتساب اليوم كاملًا كيوم تأخير وفقًا للنظام.
                            </li>
                            <li>
                                <strong>ثالثاً:</strong> يجب تسجيل بصمة الحضور والانصراف يوميًا، وفي حال عدم تسجيل البصمة دون عذر أو إذن معتمد، يتم الخصم وفقًا للنظام.
                            </li>
                            <li>
                                <strong>رابعاً:</strong> لا يجوز الخروج من الإدارة المركزية أثناء ساعات العمل إلا بعد الحصول على إذن مسبق من إدارة الشؤون الإدارية، وفي حال الخروج دون الحصول على الإذن المسبق، يتم احتساب مدة الخروج واتخاذ الإجراء والخصم وفقًا للنظام.
                            </li>
                            <li>
                                <strong>خامساً:</strong> لا يُسمح بالخروج المبكر من العمل قبل انتهاء ساعات العمل الرسمية بدون إذن كتابي معتمد من الإدارة المختصة، وفي حال المخالفة يتم اتخاذ الإجراءات والخصم وفقًا للنظام.
                            </li>
                        </ul>
                        
                        <p style="text-indent: 20px; text-align: justify; font-size: 13px; line-height: 1.9;">
                            نأمل من سيادتكم الالتزام التام بما ورد أعلاه، والتقيد بتعليمات العمل المعتمدة من قبل الشركة، علمًا بأن هذه التعليمات تأتي في إطار تنظيم العمل وتحقيق بيئة عمل منضبطة ومثمرة للجميع.
                        </p>
                        
                        <div class="ack-closing">
                            <strong>وتفضلوا بقبول فائق الاحترام والتقدير،،،</strong>
                        </div>
                    </div>
                    
                    <!-- ===== SIGNATURES ===== -->
                    <div class="ack-signatures">
                        
                        <div class="ack-signature-box">
                            <div class="ack-signature-line"></div>
                            <div class="ack-signature-name">${employeeName}</div>
                            <div class="ack-signature-title">توقيع الموظف بالإستلام</div>
                        </div>
                        <div class="ack-signature-box">
                            <div class="ack-signature-line"></div>
                            <div class="ack-signature-name">محمد حمزة المسماري</div>
                            <div class="ack-signature-title">مدير إدارة الشؤون الإدارية</div>
                        </div>
                    </div>
                    
                    <!-- ===== FOOTER ===== -->
                    <div class="ack-footer">
                        <div><i class="fas fa-copy"></i> صورة إلى: ملف الموظف / إدارة الشؤون الإدارية</div>
                        <div style="margin-top: 3px;">© شركة القمم العالية القابضة - جميع الحقوق محفوظة</div>
                    </div>
                    
                </div>
            </div>
            
            <script>
                window.onload = function() {
                    setTimeout(function() {
                        window.print();
                    }, 600);
                };
            ${'<' + '/script>'}
        </body>
        </html>
    `);
    
    printWindow.document.close();
}
