<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Cairo',sans-serif;background:#eef1f5;direction:rtl}

/* ============================================================
   نسخة الطباعة - الحل الجذري: @page ثابت دائماً
   ============================================================ */
#printRoot{display:none}
#printRoot.measuring{display:block;position:fixed;left:-10000px;top:0;width:210mm;height:297mm;visibility:hidden}
#printRoot.measuring.measuring-landscape{width:297mm;height:210mm}

#printRoot,#printRoot *{box-sizing:border-box}
#printRoot .letter-preview{width:210mm;height:297mm;min-height:0;max-height:297mm;margin:0;box-shadow:none;border-radius:0;overflow:hidden;position:relative;direction:rtl}
#printRoot .letter-inner{height:297mm;min-height:0;display:flex;flex-direction:column}
#printRoot .letter-header{flex-shrink:0;margin-bottom:4mm}
#printRoot .letter-footer{flex-shrink:0;margin-top:auto;position:relative;z-index:5;background:#fff}
#printRoot .letter-content-wrap{flex:1 1 auto;min-height:0;overflow:hidden;padding:5mm 12mm 3mm;position:relative}
#printRoot .fit-box{width:100%;transform-origin:top right;direction:rtl}
#printRoot .letter-text,
#printRoot .free-letter-body,
#printRoot .table-block{width:100%;max-width:100%;overflow:visible}
#printRoot .table-block{margin:8px 0}
#printRoot .free-letter-table{width:100%!important;max-width:100%!important;table-layout:fixed!important;margin:0!important;direction:rtl}
#printRoot .free-letter-table th,
#printRoot .free-letter-table td{word-wrap:break-word;overflow-wrap:anywhere;white-space:normal}

/* ============================================================
   الصفحات المسماة (Named Pages)
   - الافتراضي: A4 Portrait
   - المالية العرضية: A4 Landscape (عبر @page)
   ============================================================ */
@page {
    size: A4 portrait;
    margin: 0;
}

@page landscape-page {
    size: A4 landscape;
    margin: 0;
}

@media print{
    html,body{margin:0!important;padding:0!important;background:#fff!important;overflow:hidden!important}
    body.hr-print-multipage,
    html:has(body.hr-print-multipage){overflow:visible!important;height:auto!important}
    body>*:not(#printRoot){display:none!important}

    /* الافتراضي: Portrait */
    #printRoot{
        display:block!important;
        position:static!important;
        overflow:hidden;
        visibility:visible;
        width:210mm;
        height:296.5mm;
    }
    #printRoot.has-multiple-pages{
        height:auto!important;
        overflow:visible!important;
    }
    #printRoot.has-multiple-pages .letter-preview{
        page-break-after:always;
        break-after:page;
    }
    #printRoot.has-multiple-pages .letter-preview:last-child{
        page-break-after:auto;
        break-after:auto;
    }
    #printRoot .print-continue-label{
        text-align:center;
        font-size:13px;
        font-weight:800;
        color:#0A1628;
        margin:0 0 4mm;
        letter-spacing:.4px;
    }
    #printRoot .letter-preview{
        width:210mm!important;
        height:296.5mm!important;
        max-height:296.5mm!important;
        margin:0!important;
        box-shadow:none!important;
        border-radius:0!important;
    }
    #printRoot .letter-inner{height:296.5mm!important}

    /* ========================================================
       الإفادة المالية: Landscape (عبر @page landscape-page)
       بدون تدوير
       ======================================================== */
    body.print-financial.print-landscape {
        page: landscape-page;
    }
    body.print-financial.print-landscape:not(.hr-print-multipage),
    html:has(body.print-financial.print-landscape:not(.hr-print-multipage)){
        width: 297mm !important;
        height: 210mm !important;
        overflow: hidden !important;
    }
    body.print-financial.print-landscape.hr-print-multipage,
    html:has(body.print-financial.print-landscape.hr-print-multipage){
        width: auto !important;
        height: auto !important;
        overflow: visible !important;
    }
    body.print-financial.print-landscape #printRoot {
        width: 297mm !important;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
        page: landscape-page;
        page-break-after: auto !important;
        break-after: auto !important;
    }
    body.print-financial.print-landscape:not(.hr-print-multipage) #printRoot {
        height: 208mm !important;
        max-height: 208mm !important;
        overflow: hidden !important;
    }
    body.print-financial.print-landscape #printRoot .letter-preview {
        width: 297mm !important;
        min-height: 0 !important;
        height: 208mm !important;
        max-height: 208mm !important;
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        position: relative !important;
        transform: none !important;
        overflow: hidden !important;
        page-break-after: auto !important;
        break-after: auto !important;
        page-break-inside: auto !important;
        break-inside: auto !important;
    }
    body.print-financial.print-landscape #printRoot.has-multiple-pages .letter-preview:not(:last-child) {
        page-break-after: always !important;
        break-after: page !important;
    }
    body.print-financial.print-landscape #printRoot .letter-inner {
        height: 208mm !important;
        max-height: 208mm !important;
        min-height: 0 !important;
        overflow: hidden !important;
    }
    body.print-financial.print-landscape #printRoot .letter-content-wrap {
        padding: 2mm 8mm 2mm !important;
        overflow: hidden !important;
        display: flex !important;
        flex-direction: column !important;
    }
    body.print-financial.print-landscape #printRoot .financial-table-wrap {
        margin: 4px 0 6px !important;
        width: 100% !important;
        overflow: visible !important;
        flex: 0 0 auto !important;
    }
    body.print-financial.print-landscape #printRoot .financial-table {
        width: 100% !important;
        height: auto !important;
        table-layout: auto !important;
        font-size: 12px !important;
    }
    body.print-financial.print-landscape #printRoot .financial-table thead th {
        padding: 5px 6px !important;
        font-size: 11px !important;
        white-space: nowrap !important;
    }
    body.print-financial.print-landscape #printRoot .financial-table tbody td {
        padding: 3px 5px !important;
        font-size: 11px !important;
        height: 6mm !important;
        min-height: 6mm !important;
        vertical-align: middle !important;
    }

    /* ========================================================
       الإفادة المالية: Portrait (عادي)
       ======================================================== */
    body.print-financial.print-portrait #printRoot {
        width: 210mm !important;
        page-break-after: auto !important;
        break-after: auto !important;
    }
    body.print-financial.print-portrait #printRoot:not(.has-multiple-pages) {
        height: 296mm !important;
        max-height: 296mm !important;
        overflow: hidden !important;
    }
    body.print-financial.print-portrait #printRoot.has-multiple-pages {
        height: auto !important;
        overflow: visible !important;
    }
    body.print-financial.print-portrait #printRoot .letter-preview {
        width: 210mm !important;
        height: 296mm !important;
        max-height: 296mm !important;
        position: relative !important;
        transform: none !important;
        overflow: hidden !important;
    }
    body.print-financial.print-portrait #printRoot.has-multiple-pages .letter-preview {
        page-break-after: always !important;
        break-after: page !important;
    }
    body.print-financial.print-portrait #printRoot.has-multiple-pages .letter-preview:last-child {
        page-break-after: auto !important;
        break-after: auto !important;
    }
    body.print-financial.print-portrait #printRoot .letter-inner {
        height: 296mm !important;
        max-height: 296mm !important;
        overflow: hidden !important;
    }
    body.print-financial.print-portrait #printRoot .letter-content-wrap {
        padding-left: 8mm !important;
        padding-right: 8mm !important;
    }

    #printRoot,#printRoot *{-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}
}

@media print {
    /* إجبار المتصفح على طباعة الألوان والخلفيات دون إظهار كل الشعارات */
    .bg-logo-watermark {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .letter-preview.design-emdad .bg-logo-watermark.corporate-watermark,
    .letter-preview.design-emdad .bg-logo-watermark.asas-watermark,
    .letter-preview.design-asas .bg-logo-watermark.corporate-watermark,
    .letter-preview.design-asas .bg-logo-watermark.emdad-watermark,
    .letter-preview:not(.design-emdad):not(.design-asas) .bg-logo-watermark.emdad-watermark,
    .letter-preview:not(.design-emdad):not(.design-asas) .bg-logo-watermark.asas-watermark {
        display: none !important;
        visibility: hidden !important;
    }

    /* التأكد من أن النصوص والجداول تظهر فوق الشعار */
    #printRoot .letter-content-wrap {
        z-index: 1 !important;
    }
    #printRoot .fit-box {
        position: relative;
        z-index: 2 !important;
    }

    /* إعطاء الشعار z-index أعلى من الجدول في الطباعة */
    #printRoot .bg-logo-watermark {
        z-index: 5 !important;
        pointer-events: none;
    }

    /* شفافية خفيفة للجدول لرؤية الشعار خلفه */
    #printRoot .free-letter-table {
        background: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: blur(2px);
    }
}

/* ============================================================
   المعاينة على الشاشة
   ============================================================ */
.letter-preview{width:210mm;min-height:297mm;background:#fff;margin:0 auto;box-shadow:0 8px 40px rgba(0,0,0,.12);position:relative;direction:rtl;text-align:right;overflow:hidden;border-radius:8px}

/* المعاينة: Landscape فقط عندما يُضاف landscape-mode */
#letterContent.landscape-mode{
    width:297mm!important;
    min-width:297mm!important;
    max-width:297mm!important;
    min-height:210mm!important;
    max-height:210mm!important;
}
#letterContent.landscape-mode .letter-inner{
    min-height:210mm!important;
    max-height:210mm!important;
    height:210mm!important;
}
.letter-inner{min-height:297mm;position:relative;background:#fff;display:flex;flex-direction:column}
.letter-content-wrap{flex:1;position:relative;z-index:2;padding:2mm 15mm 0mm;box-sizing:border-box;overflow:hidden}
#letterContent.landscape-mode .letter-content-wrap{
    padding:0mm 12mm 0mm!important;
}
.bg-logo-watermark{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:75%;max-width:500px;opacity:.08;pointer-events:none;z-index:0;object-fit:contain}
.stamp-overlay{position:absolute;bottom:16%;left:18%;width:130px;height:130px;opacity:.95;pointer-events:none;z-index:10;transform:rotate(-15deg);mix-blend-mode:multiply}
.stamp-overlay img{width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply}

/* Forms */
.form-control,.form-select{border-radius:10px;border:2px solid #d4c9b0;padding:8px 14px;font-size:14px;font-weight:500;transition:all .3s ease;font-family:'Cairo',sans-serif;background:#fff;height:44px}
.form-control:focus,.form-select:focus{border-color:#0A1628;box-shadow:0 0 0 4px rgba(10,22,40,.1);outline:none}
.form-label{font-weight:700;font-size:13px;color:#0A1628;margin-bottom:4px;display:flex;align-items:center;gap:6px}
.form-label i{color:#C9A84C;width:18px}
.form-label .required{color:#dc3545}
.free-letter-textarea{min-height:220px!important;height:auto!important;line-height:2!important;padding:14px!important;resize:vertical;font-size:15px!important}
.btn-insert-table{background:linear-gradient(135deg,#C9A84C 0%,#d4b95e 100%);color:#0A1628;border:none;border-radius:8px;padding:8px 20px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;font-family:'Cairo',sans-serif;display:inline-flex;align-items:center;gap:6px}
.btn-insert-table:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(201,168,76,.3)}
.free-format-bar{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:8px}
.fmt-btn{border:1px solid #e6e0d4;background:#fff;border-radius:999px;padding:5px 12px;font-family:'Cairo',sans-serif;font-size:12px;font-weight:800;color:#0A1628;cursor:pointer;transition:background .2s,color .2s,border-color .2s}
.fmt-btn:hover{border-color:#C9A84C}
.fmt-btn.is-on{background:#0A1628;color:#fff;border-color:#0A1628}
.fmt-btn[data-mode="gold"].is-on{background:#C9A84C;color:#0A1628;border-color:#C9A84C}
.fmt-btn[data-mode="navy"].is-on{background:#1D4ED8;color:#fff;border-color:#1D4ED8}
.fmt-hint{font-size:11px;font-weight:600;color:#8a8376}

.free-editor-wrap{position:relative}
.free-editor-wrap.has-tables .free-letter-editor{border-color:#C9A84C!important;background:#fffdf6!important}
.free-editor-tables-badge{display:none;position:absolute;top:-12px;left:14px;background:linear-gradient(135deg,#C9A84C,#d4b95e);color:#0A1628;font-size:11px;font-weight:800;padding:4px 12px;border-radius:999px;box-shadow:0 4px 10px rgba(201,168,76,.4);align-items:center;gap:6px;z-index:5;pointer-events:none;animation:badgePulse 2s ease-in-out infinite}
.free-editor-wrap.has-tables .free-editor-tables-badge{display:inline-flex}
.free-editor-tables-badge i{font-size:11px}
.free-editor-tables-badge .badge-count{background:#0A1628;color:#C9A84C;border-radius:999px;min-width:18px;height:18px;display:inline-flex;align-items:center;justify-content:center;font-size:10px;padding:0 5px}
@keyframes badgePulse{0%,100%{transform:translateY(0)}50%{transform:translateY(-2px)}}

.free-letter-editor{white-space:pre-wrap;overflow:auto;text-align:right;max-width:100%}
.free-letter-editor [data-align="center"]{display:block;text-align:center;text-indent:0}
.free-letter-editor.is-empty:before{content:attr(data-placeholder);color:#9a9488;font-weight:500}
.free-letter-editor table.free-letter-table{width:100%!important;max-width:100%!important;table-layout:fixed!important;margin:12px 0;border-collapse:collapse;direction:rtl;background:#fff;position:relative}
.free-letter-editor table.free-letter-table::before{content:'جدول';position:absolute;top:-9px;right:8px;background:#C9A84C;color:#0A1628;font-size:9px;font-weight:800;padding:1px 8px;border-radius:999px;letter-spacing:.5px;pointer-events:none}
.free-letter-editor table.free-letter-table th{background:#0A1628;color:#C9A84C;font-weight:900;padding:8px 10px;border:1px solid #C9A84C;text-align:center;font-size:14px;word-wrap:break-word;overflow-wrap:break-word;white-space:normal}
.free-letter-editor table.free-letter-table td{border:1px solid #C9A84C;padding:6px 10px;text-align:center;font-size:14px;background:#fff;color:#1a1a1a;word-wrap:break-word;overflow-wrap:break-word;white-space:normal}
.free-letter-editor table.free-letter-table tbody tr:nth-child(even) td{background:#faf9f6}

.letter-text .fl-bold{font-weight:900}
.letter-text .fl-gold{font-weight:800;color:#C9A84C}
.letter-text .fl-navy{font-weight:800;color:#1D4ED8}

/* Modal */
.table-modal-overlay{position:fixed;inset:0;background:rgba(10,22,40,.7);z-index:99999;display:none;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(4px)}
.table-modal-overlay.active{display:flex}
.table-modal{background:#fff;border-radius:16px;width:100%;max-width:800px;max-height:90vh;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.3);display:flex;flex-direction:column;direction:rtl}
.table-modal-header{background:linear-gradient(135deg,#0A1628 0%,#1a2a40 100%);color:#fff;padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
.table-modal-header h5{margin:0;font-weight:700;font-size:17px;display:flex;align-items:center;gap:8px}
.table-modal-header h5 i{color:#C9A84C}
.table-modal-close{background:transparent;border:none;color:#fff;font-size:22px;cursor:pointer;width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center}
.table-modal-close:hover{background:rgba(255,255,255,.15)}
.table-modal-body{padding:20px 24px;overflow-y:auto;flex:1}
.table-modal-config{display:grid;grid-template-columns:1fr 1fr 1fr;gap:15px;margin-bottom:18px;padding-bottom:18px;border-bottom:2px solid #f0ede5}
.table-modal-config .form-group{display:flex;flex-direction:column;gap:5px}
.table-modal-config label{font-weight:700;font-size:13px;color:#0A1628}
.table-modal-config input{height:40px;border:2px solid #d4c9b0;border-radius:8px;padding:4px 12px;font-size:14px;font-weight:600;text-align:center}
.table-modal-config input:focus{outline:none;border-color:#0A1628;box-shadow:0 0 0 4px rgba(10,22,40,.1)}
.table-modal-config .checkbox-group{display:flex;align-items:center;gap:8px;margin-top:24px}
.table-modal-config .checkbox-group input[type="checkbox"]{width:18px;height:18px;cursor:pointer;accent-color:#0A1628}
.table-preview-container{overflow-x:auto;padding:10px;background:#faf9f7;border-radius:10px;border:2px dashed #d4c9b0;min-height:150px}
.table-preview-container table{width:100%;border-collapse:collapse;font-size:14px;background:#fff;table-layout:fixed}
.table-preview-container table th{background:#0A1628;color:#C9A84C;font-weight:700;padding:8px 10px;border:1px solid #C9A84C;text-align:center;font-size:13px}
.table-preview-container table td{border:1px solid #d4c9b0;padding:6px 8px;text-align:center;min-width:80px}
.table-preview-container table td input{width:100%;border:none;background:transparent;font-size:14px;text-align:center;padding:4px;outline:none}
.table-preview-container table td input:focus{background:#fff9e6;border-radius:4px}
.table-preview-container table th input{width:100%;border:none;background:transparent;color:#C9A84C;font-size:13px;font-weight:700;text-align:center;padding:4px;outline:none}
.table-modal-footer{padding:14px 24px;background:#faf9f7;border-top:2px solid #f0ede5;display:flex;justify-content:flex-end;gap:10px}
.btn-modal{padding:8px 24px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;border:none;font-family:'Cairo',sans-serif}
.btn-modal-cancel{background:#e8e4d8;color:#0A1628}
.btn-modal-cancel:hover{background:#d4c9b0}
.btn-modal-insert{background:#0A1628;color:#fff}
.btn-modal-insert:hover{background:#1a2a40;transform:translateY(-1px);box-shadow:0 4px 12px rgba(10,22,40,.2)}

.free-letter-attachments{display:flex;flex-direction:column;gap:8px;margin-top:10px}
.free-letter-attachments:empty{display:none}
.attachment-chip{display:flex;align-items:center;justify-content:space-between;background:#f0ede5;border:1px dashed #C9A84C;border-radius:8px;padding:8px 14px;font-size:13px;color:#0A1628}
.attachment-chip .chip-info{display:flex;align-items:center;gap:8px;font-weight:600}
.attachment-chip .chip-info i{color:#C9A84C}
.attachment-chip .chip-actions{display:flex;gap:6px}
.attachment-chip .chip-actions button{background:transparent;border:none;cursor:pointer;padding:4px 8px;border-radius:6px;font-size:12px;font-weight:600;transition:all .2s}
.attachment-chip .chip-actions .btn-edit-chip{color:#0A1628}
.attachment-chip .chip-actions .btn-edit-chip:hover{background:#e8e4d8}
.attachment-chip .chip-actions .btn-remove-chip{color:#dc3545}
.attachment-chip .chip-actions .btn-remove-chip:hover{background:#f8d7da}

/* Tom Select */
.ts-wrapper{direction:rtl!important;font-family:'Cairo',sans-serif!important}
.ts-wrapper .ts-control{border-radius:10px!important;border:2px solid #d4c9b0!important;padding:8px 14px!important;font-size:14px!important;font-weight:500!important;min-height:44px!important;background:#fff!important;box-shadow:none!important}
.ts-wrapper .ts-control:focus{border-color:#0A1628!important;box-shadow:0 0 0 4px rgba(10,22,40,.1)!important}
.ts-wrapper .ts-dropdown{border-radius:10px!important;border:2px solid #d4c9b0!important;direction:rtl!important;text-align:right!important;max-height:300px!important;overflow-y:auto!important;z-index:9999!important;background:#fff!important;margin-top:4px!important}
.ts-wrapper .ts-dropdown .option{padding:10px 16px!important;font-size:14px!important;border-bottom:1px solid #f0ede5!important;cursor:pointer!important;display:flex!important;justify-content:space-between!important;align-items:center!important}
.ts-wrapper .ts-dropdown .option.active{background:#0A1628!important;color:#C9A84C!important}
.ts-wrapper .ts-dropdown .option:hover{background:#e8e4d8!important}
.job-id-badge{background:#e8e4d8;color:#0A1628;font-weight:600;font-size:11px;padding:2px 12px;border-radius:12px;white-space:nowrap}
.job-id-badge-item{color:#C9A84C;font-weight:600;font-size:11px;margin-right:8px}

/* Card */
.card-shadow{box-shadow:0 4px 25px rgba(0,0,0,.07);border:none;border-radius:14px!important;overflow:hidden;background:#fff}
.card-header-custom{background:linear-gradient(135deg,#0A1628 0%,#1a2a40 100%);padding:14px 24px;border-radius:14px 14px 0 0!important}
.card-body-custom{padding:24px 28px;background:#faf9f7}
.btn-outline-dark-custom{border:2px solid #0A1628;color:#0A1628;padding:10px 32px;border-radius:10px;font-weight:700;font-size:15px;transition:all .3s ease;background:transparent;font-family:'Cairo',sans-serif}
.btn-outline-dark-custom:hover{background:#0A1628;color:#fff;transform:translateY(-2px);box-shadow:0 6px 20px rgba(10,22,40,.2)}
.btn-print-letter{
    position:relative;
    border:0;
    color:#0A1628;
    padding:12px 42px;
    border-radius:999px;
    font-weight:800;
    font-size:16px;
    font-family:'Cairo',sans-serif;
    background:linear-gradient(135deg,#fff4cc 0%,#C9A84C 45%,#e6c56a 100%);
    box-shadow:0 0 0 0 rgba(201,168,76,.7), 0 10px 24px rgba(201,168,76,.35);
    animation:printGlow 2s ease-in-out infinite;
    overflow:hidden;
}
.btn-print-letter::before{
    content:'';
    position:absolute;
    top:-40%;
    right:-40%;
    width:40%;
    height:180%;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.55),transparent);
    transform:rotate(20deg);
    animation:printShine 2.8s ease-in-out infinite;
}
.btn-print-letter:hover{
    color:#0A1628;
    transform:translateY(-2px) scale(1.03);
    box-shadow:0 0 28px rgba(201,168,76,.75), 0 12px 28px rgba(10,22,40,.18);
}
.btn-print-letter:active{transform:translateY(0) scale(.98)}
@keyframes printGlow{
    0%,100%{box-shadow:0 0 8px rgba(201,168,76,.35), 0 8px 18px rgba(201,168,76,.25)}
    50%{box-shadow:0 0 22px rgba(201,168,76,.8), 0 10px 26px rgba(255,214,120,.45)}
}
@keyframes printShine{
    0%{right:-40%}
    60%,100%{right:140%}
}
.lt-item-placeholder{color:#8a8376;font-weight:800;border-bottom:1px dashed #efe8d8;margin-bottom:4px;border-radius:10px}
.dynamic-fields{display:none}
.dynamic-fields.active{display:block}

/* Letter content */
.letter-text{font-size:17px;line-height:2.4;color:#1a1a1a;position:relative;z-index:3}
.letter-text p{text-indent:30px;margin-bottom:10px;font-size:17px;line-height:2.4}
.letter-text .highlight{font-weight:900;color:#0A1628;font-size:18px}
.letter-text .employee-name{font-weight:900;color:#0A1628;font-size:19px;border-bottom:2px solid #C9A84C;padding:0 4px}
.letter-text .section-title{font-weight:900;font-size:18px;color:#0A1628;margin-top:15px;margin-bottom:8px;border-right:4px solid #C9A84C;padding-right:12px}
.letter-text .employee-list{list-style:none;padding:0;margin:10px 30px}
.letter-text .employee-list li{padding:6px 0;font-size:17px;line-height:2;border-bottom:1px dashed #e8e4d8}
.letter-text .employee-list li:last-child{border-bottom:none}
.letter-text .employee-list .num{display:inline-block;width:30px;font-weight:700;color:#C9A84C}
.letter-text .signature-line{margin-top:25px;font-size:17px}
.letter-text .vehicle-list{list-style:none;padding:0;margin:10px 30px}
.letter-text .vehicle-list li{padding:4px 0;font-size:17px;line-height:2;border-bottom:1px dashed #e8e4d8}
.letter-text .vehicle-list li:last-child{border-bottom:none}
.letter-text .vehicle-list .check{color:#C9A84C;font-weight:700;margin-left:8px}

/* Free letter body */
.letter-text .free-letter-body{
    word-wrap:break-word;
    text-align:right;
    font-size:17px;
    line-height:2.4;
    margin-bottom:10px;
    white-space:normal;
    max-width:100%;
    overflow:visible;
}
.letter-text .free-letter-body p{
    display:block;
    text-indent:30px;
    margin:0 0 10px 0;
    font-size:17px;
    line-height:2.4;
    white-space:pre-line;
}
.letter-text .free-letter-body p.fl-empty{
    text-indent:0;
    min-height:1em;
    margin:0 0 6px;
}
.letter-text .free-letter-body p.fl-center{
    text-align:center;
    text-indent:0;
    margin:8px 0;
}
.letter-text .free-letter-body .table-block{
    margin:15px 0;
    width:100%;
    max-width:100%;
    clear:both;
    display:block;
}
.letter-text .free-letter-body .table-block table{
    margin:0!important;
}
.letter-text.has-table .free-letter-body{line-height:1.9!important;font-size:16px!important;margin-bottom:6px!important}
.letter-text.has-table .free-letter-body p{font-size:16px!important;line-height:1.9!important;margin-bottom:8px!important}
.letter-text.has-table .free-letter-greeting{margin:8px 0!important;line-height:1.8!important}
.letter-text.has-table .free-letter-closing{margin:15px 0 8px!important;line-height:1.8!important}
.letter-text .free-letter-subject{font-weight:900;font-size:18px;color:#0A1628;margin:12px 0;text-indent:0!important}
.letter-text .free-letter-recipient{font-weight:700;font-size:17px;color:#0A1628;margin-bottom:12px;text-indent:0!important}
.letter-text .free-letter-greeting{font-weight:700;font-size:17px;color:#0A1628;margin:15px 0;text-align:right;line-height:2.4;text-indent:30px}
.letter-text .free-letter-closing{font-weight:700;font-size:17px;color:#0A1628;margin:25px 0 10px;text-align:center;line-height:2.4}

.letter-text .free-letter-table{width:100%!important;max-width:100%!important;table-layout:fixed!important;border-collapse:collapse;margin:15px 0;font-size:15px;direction:rtl;page-break-inside:avoid;word-wrap:break-word}
.letter-text .free-letter-table th{background:#0A1628;color:#C9A84C;font-weight:900;padding:10px 12px;border:2px solid #C9A84C;text-align:center;font-size:15px;word-wrap:break-word;overflow-wrap:break-word;white-space:normal}
.letter-text .free-letter-table td{border:1px solid #C9A84C;padding:8px 12px;text-align:center;font-size:15px;background:#fff;color:#1a1a1a;word-wrap:break-word;overflow-wrap:break-word;white-space:normal}
.letter-text .free-letter-table tbody tr:nth-child(even) td{background:#faf9f6}

.letter-text .equipment-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:4px 30px;margin:10px 30px;padding:0;list-style:none;width:calc(100% - 60px)}
.letter-text .equipment-grid li{padding:3px 0;font-size:16px;line-height:1.7;border-bottom:1px dashed #e8e4d8;display:flex;align-items:center;gap:4px}
.letter-text .equipment-grid li .num{display:inline-block;width:24px;font-weight:700;color:#C9A84C;font-size:14px;flex-shrink:0}
.letter-text .driver-info-title{margin-top:10px;margin-bottom:2px;text-indent:30px;font-size:17px;line-height:1.8}
.letter-text .driver-info{display:flex;flex-wrap:wrap;gap:25px;margin:2px 30px 10px;padding:0;font-size:16px;line-height:1.8}
.letter-text .driver-info span{white-space:nowrap}

/* Signature */
.signature-section{margin-top:40px;padding-top:20px;display:flex;justify-content:space-between;gap:20px;position:relative;z-index:3}
.signature-section.single{justify-content:center}
.signature-section.single .signature-box{max-width:320px}
.signature-box{text-align:center;flex:1;color:#0A1628}
.signature-box .title{font-weight:900;font-size:16px;color:#0A1628;margin-bottom:10px;letter-spacing:.5px}
.signature-box .line{font-size:13px;color:#555;margin-top:4px}

/* Design picker */
.form-kicker{display:flex;align-items:center;gap:10px;font-weight:800;font-size:13px;color:#0A1628;letter-spacing:.2px}
.form-kicker i{color:#C9A84C}
.form-kicker::after{content:'';flex:1;height:1px;background:linear-gradient(90deg,#e4dcc8,transparent)}
.options-panel{background:#fff;border:1px solid #efe8d8;border-radius:14px;padding:14px 12px 6px;margin:0}
.dynamic-fields.active{background:#fff;border:1px solid #efe8d8;border-radius:14px;padding:14px 12px 4px}
.preview-caption{text-align:center;font-weight:800;font-size:14px;color:#0A1628;margin:4px 0 12px;letter-spacing:.3px}
.preview-caption span{display:inline-flex;align-items:center;gap:8px;background:#fff;border:1px solid #efe8d8;border-radius:999px;padding:6px 16px}

.section-toggle{width:100%;display:flex;align-items:center;justify-content:space-between;gap:12px;background:#fff;border:1px solid #e6e0d4;border-radius:12px;padding:11px 14px;cursor:pointer;font-family:'Cairo',sans-serif;color:#0A1628}
.section-toggle:hover{border-color:#C9A84C}
.section-toggle-title{display:flex;align-items:center;gap:8px;font-weight:800;font-size:14px}
.section-toggle-title i{color:#C9A84C}
.section-toggle-meta{display:flex;align-items:center;gap:8px;color:#6d675c;font-size:12px;font-weight:700}
.section-toggle .chev{transition:transform .2s ease;color:#0A1628}
.section-toggle[aria-expanded="true"] .chev{transform:rotate(180deg)}
.design-collapse{display:none;padding-top:10px}
.design-collapse.open{display:block}

.letter-type-box{position:relative}
.letter-type-trigger{width:100%;height:44px;border-radius:10px;border:2px solid #d4c9b0;background:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 14px;font-family:'Cairo',sans-serif;font-weight:700;font-size:14px;color:#0A1628;cursor:pointer}
.letter-type-trigger:hover,.letter-type-trigger.open{border-color:#0A1628}
.letter-type-trigger .placeholder{color:#8a8376;font-weight:600}
.letter-type-menu{display:none;position:absolute;z-index:30;top:calc(100% + 6px);right:0;left:0;background:#fff;border:1px solid #e6e0d4;border-radius:14px;box-shadow:0 16px 40px rgba(10,22,40,.12);padding:8px;max-height:320px;overflow:auto}
.letter-type-search{display:block;width:100%;height:44px;margin:0;padding:8px 16px;border:2px solid #d4c9b0;border-radius:10px;font-family:'Cairo',sans-serif;font-size:14px;font-weight:700;color:#0A1628;text-align:right;background:#fff}
.letter-type-search::placeholder{color:#8a8376;font-weight:600}
.letter-type-search:focus{outline:none;border-color:#0A1628;box-shadow:0 0 0 4px rgba(10,22,40,.1)}
.lt-item.is-hidden,.lt-title.is-hidden{display:none!important}
.letter-type-menu.open{display:block}
.lt-title{font-size:11px;font-weight:800;color:#C9A84C;padding:8px 10px 4px}
.lt-item{width:100%;text-align:right;border:0;background:transparent;border-radius:8px;padding:8px 10px;font-family:'Cairo',sans-serif;font-weight:700;font-size:13px;color:#0A1628;cursor:pointer}
.lt-item:hover{background:#faf6ea}
.lt-item.active{background:#0A1628;color:#C9A84C}
.letter-type-native{display:none!important;position:absolute!important;width:1px!important;height:1px!important;padding:0!important;margin:-1px!important;overflow:hidden!important;clip:rect(0,0,0,0)!important;border:0!important}
.letter-type-trigger span{flex:1;text-align:right}

.design-picker{display:grid;grid-template-columns:repeat(5,1fr);gap:10px}
.design-option{position:relative;width:100%;display:flex;align-items:center;gap:10px;border:1px solid #e6e0d4;background:#fff;border-radius:12px;padding:8px;cursor:pointer;text-align:right;color:#0A1628;transition:border-color .2s ease,background .2s ease;font-family:'Cairo',sans-serif}
.design-option:hover{border-color:#C9A84C}
.design-option.active{border-color:#C9A84C;background:#C9A84C;color:#0A1628;box-shadow:0 8px 18px rgba(201,168,76,.28)}
.design-option.active .design-name,.design-option.active .design-hint{color:#0A1628}
.design-option.active .design-card-preview{border-color:#0A1628}
.design-card-preview{display:flex;flex-direction:column;width:84px;height:58px;flex-shrink:0;border-radius:8px;overflow:hidden;border:1px solid #efe8d8;background:#fff;margin:0}
.design-card-copy{display:flex;flex-direction:column;gap:1px;min-width:0}
.design-option .design-name{display:block;font-weight:800;font-size:13px}
.design-option .design-hint{display:block;font-size:11px;font-weight:600;color:#8a8376;line-height:1.4}
.design-check{order:3;margin-inline-start:auto;width:18px;height:18px;border-radius:50%;border:1px solid #e6e0d4;color:transparent;display:flex;align-items:center;justify-content:center;font-size:9px;flex-shrink:0}
.design-option.active .design-check{background:#0A1628;border-color:#0A1628;color:#C9A84C}
.mini-top,.mini-mid,.mini-foot,.mini-lines{display:block}
.mini-lines{flex:1;display:flex;flex-direction:column;justify-content:center;gap:5px;padding:8px 10px}
.mini-lines i{display:block;height:4px;border-radius:4px;background:#e8e4d8}
.mini-lines i:nth-child(1){width:72%}
.mini-lines i:nth-child(2){width:90%}
.mini-lines i:nth-child(3){width:58%}
.corporate-preview .mini-top{height:12px;background:linear-gradient(#111,#111) left 3px center / 34% 6px no-repeat,linear-gradient(#C9A84C,#C9A84C) right 3px center / 40% 6px no-repeat,#fff}
.corporate-preview .mini-mid{height:28px;display:flex;align-items:center;justify-content:center;gap:8px;background:#faf9f6}
.corporate-preview .dot{width:16px;height:16px;border-radius:50%;border:1px dashed #C9A84C;background:#fff}
.corporate-preview .mini-foot{height:16px;margin-top:auto;background:linear-gradient(90deg,#C9A84C 0 28%,#0A1628 28% 100%)}
.geometric-preview .mini-top{height:8px;background:linear-gradient(90deg,#0A1628 0 22%,#C9A84C 22% 34%,#0A1628 34% 58%,#C9A84C 58% 72%,#0A1628 72% 100%)}
.geometric-preview .mini-mid{height:34px;display:flex;align-items:center;justify-content:center;background:#f7f4ee}
.geometric-preview .ring{width:18px;height:18px;border-radius:50%;border:2px solid #C9A84C;background:#0A1628}
.geometric-preview .mini-foot{height:18px;margin-top:auto;background:#0A1628;border-top:3px solid #C9A84C}
.luxury-preview .mini-top{height:8px;background:linear-gradient(90deg,#0A1628 0 18%,#e8d48b 18% 82%,#0A1628 82% 100%)}
.luxury-preview .mini-mid{height:36px;display:flex;align-items:center;justify-content:center;background:#faf9f6}
.luxury-preview .frame{width:20px;height:16px;border:2px solid #C9A84C;background:#fff;box-shadow:3px -3px 0 #0A1628}
.luxury-preview .mini-foot{height:20px;margin-top:auto;background:#0A1628;border-top:4px solid #C9A84C;border-bottom:3px solid #C9A84C}

/* Shared header/footer */
.letter-header{position:relative;margin-bottom:6mm;padding:0;z-index:3}
.letter-footer{position:relative;margin-top:auto;padding:0 10mm;z-index:3}

.letter-preview .header-corporate,.letter-preview .header-geometric,.letter-preview .header-luxury,.letter-preview .header-emdad,
.letter-preview .footer-corporate,.letter-preview .footer-geometric,.letter-preview .footer-luxury,.letter-preview .footer-emdad{display:none}
.letter-preview.design-corporate .header-corporate,.letter-preview.design-corporate .footer-corporate{display:block}
.letter-preview.design-geometric .header-geometric,.letter-preview.design-geometric .footer-geometric{display:block}
.letter-preview.design-luxury .header-luxury,.letter-preview.design-luxury .footer-luxury{display:block}
.letter-preview.design-emdad .header-emdad,.letter-preview.design-emdad .footer-emdad{display:block}

/* HEADER 1: CORPORATE */
.header-corporate{background:linear-gradient(180deg,#faf9f6 0%,#ffffff 60%);border-bottom:1px solid #e8e4d8}
.header-corporate .header-top-shapes{display:block;height:22px;padding:4px 0 0;background:#fff;line-height:0}
.header-corporate .header-ribbon{display:block;width:100%;height:14px;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.header-corporate .header-main{display:flex;align-items:center;justify-content:space-between;padding:14px 10mm 12px;gap:12px}
.header-corporate .header-brand-en{flex:1;text-align:center;direction:ltr}
.header-corporate .brand-en-title{font-family:'Readex Pro',sans-serif;font-size:26px;font-weight:800;color:#0A1628;line-height:1;letter-spacing:-.8px}
.header-corporate .brand-en-sub{font-family:'Readex Pro',sans-serif;font-size:11px;font-weight:600;color:#C9A84C;margin-top:4px}
.header-corporate .header-logo-center{flex-shrink:0;width:100px;height:100px;display:flex;align-items:center;justify-content:center;position:relative}
.header-corporate .header-logo-center img{width:100%;height:100%;object-fit:contain}
.header-corporate .header-logo-center::before{content:'';position:absolute;inset:-6px;border:1px dashed #C9A84C;border-radius:50%;opacity:.4}
.header-corporate .header-brand-ar{flex:1;text-align:center}
.header-corporate .brand-ar-title{font-size:22px;font-weight:900;color:#0A1628;line-height:1.2}
.header-corporate .brand-ar-sub{font-size:13px;font-weight:700;color:#C9A84C;margin-top:3px}
.header-corporate .header-meta-info{display:flex;justify-content:flex-start;gap:30px;padding:10px 10mm;font-size:12px;font-weight:700;color:#0A1628;border-top:1px solid #e8e4d8;background:rgba(201,168,76,.05)}
.header-corporate .header-meta-info span{display:flex;align-items:center;gap:5px}
.header-corporate .header-meta-info i{color:#C9A84C;font-size:11px}

/* HEADER 2: GEOMETRIC */
.header-geometric{background:linear-gradient(180deg,#faf9f6 0%,#f5f2ea 100%);border-bottom:2px solid #C9A84C}
.header-geometric .header-band{display:flex;height:8px;padding:0 10mm}
.header-geometric .header-band .band-seg{height:100%}
.header-geometric .header-band .seg-1{flex:3;background:#0A1628}
.header-geometric .header-band .seg-2{flex:1;background:#C9A84C;transform:skewX(-20deg);margin:0 -3px}
.header-geometric .header-band .seg-3{flex:2;background:#0A1628;transform:skewX(-20deg)}
.header-geometric .header-band .seg-4{flex:1.5;background:#C9A84C}
.header-geometric .header-band .seg-5{flex:4;background:#0A1628;transform:skewX(-20deg)}
.header-geometric .header-main{display:flex;align-items:center;justify-content:space-between;padding:8px 10mm;gap:12px}
.header-geometric .header-brand-ar{flex:1;text-align:center}
.header-geometric .brand-ar-title{font-size:18px;font-weight:900;color:#0A1628;line-height:1.15;position:relative;display:inline-block}
.header-geometric .brand-ar-title::after{content:'';position:absolute;bottom:-3px;right:50%;transform:translateX(50%);width:60%;height:3px;background:#C9A84C}
.header-geometric .brand-ar-sub{font-size:10px;font-weight:700;color:#666;margin-top:4px}
.header-geometric .header-logo-center{flex-shrink:0;width:72px;height:72px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0A1628 0%,#1a2a40 100%);border-radius:50%;padding:6px;box-shadow:0 4px 14px rgba(10,22,40,.25);border:3px solid #C9A84C;position:relative}
.header-geometric .header-logo-center::before{content:'';position:absolute;inset:-6px;border:1px dashed #C9A84C;border-radius:50%;animation:rotateDashed 20s linear infinite}
@keyframes rotateDashed{from{transform:rotate(0)}to{transform:rotate(360deg)}}
.header-geometric .header-logo-center img{width:100%;height:100%;object-fit:contain;background:#fff;border-radius:50%;padding:5px}
.header-geometric .header-brand-en{flex:1;text-align:center;direction:ltr}
.header-geometric .brand-en-title{font-family:'Readex Pro',sans-serif;font-size:20px;font-weight:800;color:#0A1628;line-height:1;letter-spacing:-.5px}
.header-geometric .brand-en-sub{font-family:'Readex Pro',sans-serif;font-size:10px;font-weight:600;color:#C9A84C;margin-top:2px}
.header-geometric .header-meta-info{display:flex;justify-content:center;gap:20px;padding:6px 16px;font-size:11px;font-weight:700;color:#fff;background:#0A1628;margin:0 10mm;border-radius:6px 6px 0 0}
.header-geometric .header-meta-info span{display:flex;align-items:center;gap:5px}
.header-geometric .header-meta-info i{color:#C9A84C;font-size:11px}

/* HEADER 3: LUXURY */
.header-luxury{background:linear-gradient(180deg,#faf9f6 0%,#f5f2ea 60%,#ffffff 100%);border-bottom:3px double #C9A84C}
.header-luxury .header-main{display:flex;align-items:center;justify-content:space-between;padding:8px 10mm 6px;gap:10px;position:relative}
.header-luxury .header-main::after{content:'';position:absolute;bottom:0;right:10mm;left:10mm;height:2px;background:linear-gradient(90deg,transparent 0%,#C9A84C 25%,#0A1628 50%,#C9A84C 75%,transparent 100%)}
.header-luxury .header-brand-ar{flex:1;text-align:center}
.header-luxury .brand-ar-title{font-size:17px;font-weight:900;color:#0A1628;line-height:1.15}
.header-luxury .brand-ar-sub{font-size:10px;font-weight:700;color:#C9A84C;margin-top:2px;letter-spacing:.3px}
.header-luxury .header-logo-center{flex-shrink:0;width:68px;height:68px;display:flex;align-items:center;justify-content:center;position:relative;padding:6px;background:#fff;border:2px solid #C9A84C;border-radius:6px;box-shadow:0 4px 14px rgba(201,168,76,.25)}
.header-luxury .header-logo-center::before,.header-luxury .header-logo-center::after{content:'';position:absolute;width:14px;height:14px;border:2px solid #0A1628}
.header-luxury .header-logo-center::before{top:-6px;right:-6px;border-left:none;border-bottom:none}
.header-luxury .header-logo-center::after{bottom:-6px;left:-6px;border-right:none;border-top:none}
.header-luxury .header-logo-center img{width:100%;height:100%;object-fit:contain}
.header-luxury .header-brand-en{flex:1;text-align:center;direction:ltr}
.header-luxury .brand-en-title{font-family:'Readex Pro',sans-serif;font-size:18px;font-weight:800;color:#0A1628;line-height:1;letter-spacing:-.5px}
.header-luxury .brand-en-sub{font-family:'Readex Pro',sans-serif;font-size:9px;font-weight:600;color:#C9A84C;margin-top:2px}
.header-luxury .header-meta-info{display:flex;justify-content:center;gap:20px;padding:6px 16px;font-size:11px;font-weight:700;color:#0A1628;background:rgba(201,168,76,.08);margin:0 10mm}
.header-luxury .header-meta-info span{display:flex;align-items:center;gap:5px}
.header-luxury .header-meta-info i{color:#C9A84C;font-size:11px}

/* ============================================================
   HEADER 4: EMDAD
   ============================================================ */
.letter-preview .header-emdad,
.letter-preview .footer-emdad {
    display: none;
}
.letter-preview.design-emdad .header-emdad,
.letter-preview.design-emdad .footer-emdad {
    display: block;
}

.letter-preview.design-emdad .bg-logo-watermark.corporate-watermark,
.letter-preview.design-emdad .bg-logo-watermark.asas-watermark {
    display: none !important;
}
.letter-preview.design-emdad .bg-logo-watermark.emdad-watermark {
    display: block !important;
    opacity: 0.05;
    width: 60%;
    max-width: 450px;
    top: 55%;
}

.header-emdad {
    background: #fff;
    padding: 0;
    margin-bottom: 0;
    font-family: 'Tajawal', 'Cairo', sans-serif;
}

.header-emdad .emdad-top-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 100px;
    padding: 15px 0;
    direction: ltr;
    position: relative;
}

.header-emdad .left-navy-square {
    width: 25px;
    height: 28px;
    background: #0A1628;
    flex-shrink: 0;
    margin-left: 15px;
}

.header-emdad .emdad-logo-left {
    flex-shrink: 0;
    text-align: left;
    direction: ltr;
}

.header-emdad .emdad-logo-left img {
    height: 85px;
    width: auto;
    object-fit: contain;
    display: block;
}

.header-emdad .emdad-line-container {
    display: flex;
    align-items: center;
    flex-grow: 1;
    height: 26px;
    margin-left: 25px;
    margin-right: -5px;
}

.header-emdad .line-navy {
    height: 100%;
    flex-grow: 1;
    background: #0A1628;
}

.header-emdad .line-gold {
    height: 100%;
    width: 55px;
    background: #C9A84C;
    clip-path: polygon(25% 0, 100% 0, 75% 100%, 0% 100%);
    flex-shrink: 0;
}

.header-emdad .header-meta-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 10mm 4px;
    font-size: 16px;
    font-weight: 700;
    color: #0A1628;
    direction: rtl;
}

.header-emdad .meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* FOOTER 1: CORPORATE */
.footer-corporate .footer-container{position:relative;height:42px;display:flex}
.footer-corporate .footer-shape-left{width:26%;height:100%;background:linear-gradient(180deg,#C9A84C 0%,#b8943e 100%);clip-path:polygon(0 0,100% 0,96% 100%,0 100%)}
.footer-corporate .footer-shape-right{width:74%;height:100%;background:linear-gradient(135deg,#0A1628 0%,#1a2a40 100%);clip-path:polygon(3% 0,100% 0,100% 100%,0 100%);padding:3px 14px;display:flex;flex-direction:column;justify-content:center;gap:1px;position:relative}
.footer-corporate .footer-shape-right::before{content:'';position:absolute;top:4px;left:12px;right:12px;height:1px;background:rgba(201,168,76,.3)}
.footer-corporate .footer-row{display:flex;align-items:center;justify-content:center;gap:12px;color:#fff;font-size:9px;font-weight:700}
.footer-corporate .footer-row.footer-row-en{font-family:'Readex Pro',sans-serif;direction:ltr}
.footer-corporate .footer-item{display:flex;align-items:center;gap:5px;white-space:nowrap}
.footer-corporate .footer-item i{color:#C9A84C;font-size:11px}
.footer-corporate .footer-divider{width:1px;height:12px;background:rgba(201,168,76,.4)}

/* FOOTER 2: GEOMETRIC */
.footer-geometric{padding:0 10mm}
.footer-geometric .footer-top-strip{display:flex;height:8px}
.footer-geometric .footer-top-strip .strip{height:100%}
.footer-geometric .footer-top-strip .strip-1{flex:2;background:#C9A84C}
.footer-geometric .footer-top-strip .strip-2{flex:.6;background:#0A1628;transform:skewX(-20deg);margin:0 -3px}
.footer-geometric .footer-top-strip .strip-3{flex:4;background:#C9A84C;transform:skewX(-20deg)}
.footer-geometric .footer-top-strip .strip-4{flex:3.4;background:#0A1628}
.footer-geometric .footer-black-box{background:linear-gradient(135deg,#0A1628 0%,#162844 50%,#0A1628 100%);padding:8px 16px;position:relative;border:2px solid #C9A84C;border-top:none;display:flex;flex-direction:column;gap:3px}
.footer-geometric .footer-black-box::before{content:'◆';position:absolute;top:-10px;right:50%;transform:translateX(50%);color:#C9A84C;background:#0A1628;padding:0 8px;font-size:12px;line-height:14px;border-radius:50%}
.footer-geometric .footer-info-row{display:flex;align-items:center;justify-content:center;gap:14px;color:#fff;font-size:10px;font-weight:700}
.footer-geometric .footer-info-row .fi{display:flex;align-items:center;gap:6px;white-space:nowrap}
.footer-geometric .footer-info-row .fi i{color:#C9A84C;font-size:13px}
.footer-geometric .footer-info-row .fi.en{font-family:'Readex Pro',sans-serif;direction:ltr}
.footer-geometric .footer-bottom-strip{height:4px;background:linear-gradient(90deg,#0A1628 0%,#C9A84C 30%,#C9A84C 70%,#0A1628 100%)}

/* FOOTER 3: LUXURY */
.footer-luxury{padding:0 10mm}
.footer-luxury .footer-gold-top{height:6px;background:linear-gradient(90deg,#0A1628 0%,#C9A84C 15%,#e8d48b 50%,#C9A84C 85%,#0A1628 100%);position:relative;border-radius:4px 4px 0 0}
.footer-luxury .footer-gold-top::before{content:'◆ ◆ ◆';position:absolute;top:50%;right:50%;transform:translate(50%,-50%);color:#0A1628;font-size:9px;letter-spacing:6px;background:#e8d48b;padding:0 10px;line-height:10px}
.footer-luxury .footer-luxury-box{background:linear-gradient(135deg,#0A1628 0%,#162844 50%,#0A1628 100%);padding:8px 16px;border-left:2px solid #C9A84C;border-right:2px solid #C9A84C;position:relative;display:flex;flex-direction:column;gap:4px}
.footer-luxury .footer-luxury-box::before{content:'';position:absolute;top:8px;left:8px;right:8px;bottom:8px;border:1px solid rgba(201,168,76,.2);pointer-events:none}
.footer-luxury .footer-brand-mark{text-align:center;padding-bottom:4px;border-bottom:1px solid rgba(201,168,76,.3);position:relative;z-index:2}
.footer-luxury .footer-brand-mark .mark-text{display:inline-flex;align-items:center;gap:10px;color:#C9A84C;font-size:10px;font-weight:800;letter-spacing:2px;font-family:'Readex Pro',sans-serif}
.footer-luxury .footer-brand-mark .mark-text::before,.footer-luxury .footer-brand-mark .mark-text::after{content:'';width:30px;height:1px;background:#C9A84C}
.footer-luxury .footer-row-info{display:flex;align-items:center;justify-content:center;gap:14px;color:#fff;font-size:10px;font-weight:600;position:relative;z-index:2}
.footer-luxury .footer-row-info .fi{display:flex;align-items:center;gap:6px;white-space:nowrap}
.footer-luxury .footer-row-info .fi i{color:#C9A84C;font-size:12px}
.footer-luxury .footer-row-info .fi.en{font-family:'Readex Pro',sans-serif;direction:ltr}
.footer-luxury .footer-gold-bottom{height:5px;background:#C9A84C;position:relative;border-radius:0 0 4px 4px}
.footer-luxury .footer-gold-bottom::before,.footer-luxury .footer-gold-bottom::after{content:'';position:absolute;top:0;width:22%;height:100%;background:#0A1628}
.footer-luxury .footer-gold-bottom::before{right:0}
.footer-luxury .footer-gold-bottom::after{left:0}

/* إخفاء العلامة المائية الخاصة بإمداد افتراضياً */
.bg-logo-watermark.emdad-watermark {
    display: none !important;
}

/* إخفاء شعار الشركة وإظهار شعار إمداد عند اختيار تصميم إمداد */
.letter-preview.design-emdad .bg-logo-watermark.corporate-watermark {
    display: none !important;
}
.letter-preview.design-emdad .bg-logo-watermark.emdad-watermark {
    display: block !important;
    opacity: 0.06;
    width: 50%;
    max-width: 400px;
}

/* Employee rows */
.employee-row{background:#f8f7f4;border-radius:10px;padding:15px;margin-bottom:10px;border:1px solid #e8e4d8}
.btn-remove-employee{background:#dc3545;color:#fff;border:none;border-radius:8px;padding:6px 14px;font-size:13px;cursor:pointer;transition:all .2s;font-family:'Cairo',sans-serif}
.btn-remove-employee:hover{background:#c82333;transform:scale(1.05)}
.btn-add-employee{background:#0A1628;color:#fff;border:none;border-radius:8px;padding:8px 20px;font-size:14px;cursor:pointer;transition:all .2s;font-family:'Cairo',sans-serif}
.btn-add-employee:hover{background:#1a2a40;transform:scale(1.02)}
.form-switch .form-check-input{width:3rem;height:1.5rem;cursor:pointer}
.form-switch .form-check-input:checked{background-color:#0A1628;border-color:#0A1628}
.hide-field{display:none!important}

/* ============================================================
   DRAFTS BAR + MODAL
   ============================================================ */
.drafts-bar{display:flex;justify-content:space-between;align-items:center;background:linear-gradient(135deg,#fff 0%,#faf9f7 100%);border:1px solid #efe8d8;border-radius:12px;padding:10px 16px;margin-bottom:14px;flex-wrap:wrap;gap:10px;box-shadow:0 2px 8px rgba(10,22,40,.04)}
.drafts-info{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:700;color:#0A1628;flex-wrap:wrap}
.drafts-info i{color:#C9A84C;font-size:15px}
.drafts-info .status-dot{width:8px;height:8px;border-radius:50%;background:#28a745;box-shadow:0 0 8px rgba(40,167,69,.5);animation:dotPulse 2s infinite}
@keyframes dotPulse{0%,100%{opacity:1}50%{opacity:.4}}
.drafts-info small{color:#8a8376;font-size:11px;font-weight:600}
.drafts-actions{display:flex;gap:8px;flex-wrap:wrap}
.drafts-actions button{border:1px solid #e6e0d4;background:#fff;border-radius:8px;padding:7px 14px;font-family:'Cairo',sans-serif;font-weight:700;font-size:12px;color:#0A1628;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:.2s}
.drafts-actions button:hover{border-color:#C9A84C;background:#faf6ea;transform:translateY(-1px)}
.drafts-actions .btn-danger{color:#dc3545}
.drafts-actions .btn-danger:hover{background:#dc3545;color:#fff;border-color:#dc3545}
.drafts-actions .btn-primary{background:#0A1628;color:#fff;border-color:#0A1628}
.drafts-actions .btn-primary:hover{background:#1a2a40;border-color:#1a2a40;color:#fff}

.drafts-modal-overlay{position:fixed;inset:0;background:rgba(10,22,40,.7);z-index:99999;display:none;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(4px)}
.drafts-modal-overlay.active{display:flex}
.drafts-modal{background:#fff;border-radius:16px;width:100%;max-width:620px;max-height:80vh;overflow:hidden;display:flex;flex-direction:column;direction:rtl;box-shadow:0 25px 60px rgba(0,0,0,.3)}
.drafts-modal-header{background:linear-gradient(135deg,#0A1628,#1a2a40);color:#fff;padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
.drafts-modal-header h5{margin:0;font-weight:700;font-size:16px;display:flex;align-items:center;gap:8px}
.drafts-modal-header h5 i{color:#C9A84C}
.drafts-modal-close{background:transparent;border:none;color:#fff;font-size:22px;cursor:pointer;width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center}
.drafts-modal-close:hover{background:rgba(255,255,255,.15)}
.drafts-modal-body{padding:16px 20px;overflow-y:auto;flex:1}
.drafts-empty{text-align:center;padding:40px 20px;color:#8a8376}
.drafts-empty i{font-size:40px;color:#e6e0d4;margin-bottom:10px;display:block}
.draft-item{display:flex;justify-content:space-between;align-items:center;gap:12px;background:#faf9f7;border:1px solid #efe8d8;border-radius:10px;padding:12px 16px;margin-bottom:10px;transition:.2s}
.draft-item:hover{border-color:#C9A84C;background:#fffdf6}
.draft-info{flex:1;min-width:0}
.draft-name{font-weight:800;font-size:14px;color:#0A1628;margin-bottom:6px;word-break:break-word}
.draft-meta{display:flex;gap:14px;font-size:11px;color:#8a8376;font-weight:600;flex-wrap:wrap}
.draft-meta span{display:inline-flex;align-items:center;gap:4px}
.draft-meta i{color:#C9A84C}
.draft-actions{display:flex;gap:6px;flex-shrink:0}
.draft-actions button{border:1px solid #e6e0d4;background:#fff;border-radius:8px;padding:6px 12px;font-family:'Cairo',sans-serif;font-weight:700;font-size:12px;cursor:pointer;transition:.2s;display:inline-flex;align-items:center;gap:5px}
.draft-actions .btn-open{color:#0A1628}
.draft-actions .btn-open:hover{background:#0A1628;color:#fff;border-color:#0A1628}
.draft-actions .btn-del{color:#dc3545;padding:6px 10px}
.draft-actions .btn-del:hover{background:#dc3545;color:#fff;border-color:#dc3545}

/* ============================================================
   FINANCIAL STATEMENT — TABLE (DYNAMIC COLUMNS)
   ============================================================ */
.financial-table-wrap{
    margin:10px 0;
    overflow-x:auto;
    width:100%;
}

.financial-table{
    width:100%;
    border-collapse:collapse;
    direction:rtl;
    font-size:13px;
    table-layout:auto;
}

.financial-table thead th{
    background:#0A1628;
    color:#C9A84C;
    font-weight:900;
    padding:7px 6px;
    border:1px solid #C9A84C;
    text-align:center;
    font-size:12px;
    white-space:nowrap;
}

.financial-table tbody td{
    border:1px solid #C9A84C;
    padding:5px 6px;
    text-align:center;
    font-size:13px;
    background:#fff;
    color:#1a1a1a;
    word-wrap:break-word;
    overflow-wrap:anywhere;
}

.financial-table tbody tr:nth-child(even) td{
    background:#faf9f6;
}

.financial-table tbody tr.empty-row td{
    height:7mm;
    min-height:7mm;
    background-image:none;
}
body.print-financial.print-landscape .financial-table tbody tr.empty-row td,
#letterContent.landscape-mode .financial-table tbody tr.empty-row td{
    height:6mm;
    min-height:6mm;
}

.financial-table tbody td.td-value{
    font-weight:800;
    color:#0A1628;
    background:#fff9e6;
    white-space:nowrap;
}

.financial-table tfoot td{
    background:#0A1628;
    color:#C9A84C;
    font-weight:900;
    padding:7px 6px;
    border:1px solid #C9A84C;
    font-size:13px;
    text-align:center;
}

.financial-table .col-num{width:5%; white-space:nowrap;}
.financial-table .col-beneficiary{width:16%}
.financial-table .col-statement{width:22%}
.financial-table .col-bank{width:14%}
.financial-table .col-account{width:16%}
.financial-table .col-holder{width:14%}
.financial-table .col-value{width:13%}

/* ============================================================
   الإفادة المالية: الجدول فوق، التوقيع أسفل الصفحة بدون تداخل
   ============================================================ */
body.print-financial #letterContent .letter-content-wrap,
body.print-financial #printRoot .letter-content-wrap,
body.print-financial #printRoot .fit-box{
    display:flex !important;
    flex-direction:column !important;
    min-height:0 !important;
}
body.print-financial #printRoot .fit-box{
    flex:1 1 auto !important;
    height:auto !important;
    min-height:100% !important;
}
.letter-title-box{text-align:center;margin:6px 0;flex-shrink:0}
.letter-title-box #letterTitle{color:#0A1628;font-size:21px;margin:0;font-weight:900;background:linear-gradient(135deg,#faf9f6,#f0ede5);display:inline-block;padding:5px 30px;border:2px solid #C9A84C;border-radius:8px;letter-spacing:1px}
.fin-title-side{display:none}

body.print-financial .letter-footer,
body.print-financial #printRoot .letter-footer{
    display:none !important;
}

/* تصغير الهيدر في الإفادة المالية فقط */
body.print-financial .letter-header,
body.print-financial #printRoot .letter-header{
    margin-bottom:1mm !important;
}
body.print-financial .header-corporate .header-top-shapes{height:16px !important;padding:2px 0 0 !important}
body.print-financial .header-corporate .header-ribbon{height:11px !important}
body.print-financial .header-corporate .header-main{padding:8px 10mm 8px !important;gap:10px !important}
body.print-financial .header-corporate .header-logo-center{width:72px !important;height:72px !important}
body.print-financial .header-corporate .brand-en-title{font-size:20px !important}
body.print-financial .header-corporate .brand-ar-title{font-size:18px !important}
body.print-financial .header-corporate .brand-en-sub,
body.print-financial .header-corporate .brand-ar-sub{font-size:10px !important;margin-top:2px !important}

body.print-financial .header-geometric .header-main{padding:6px 10mm !important}
body.print-financial .header-geometric .header-logo-center{width:58px !important;height:58px !important}
body.print-financial .header-geometric .brand-ar-title{font-size:16px !important}

body.print-financial .header-luxury .header-main{padding:6px 10mm 6px !important}
body.print-financial .header-luxury .header-logo-center{width:58px !important;height:58px !important}
body.print-financial .header-luxury .brand-ar-title{font-size:16px !important}

body.print-financial .header-emdad .emdad-top-section{min-height:70px !important;padding:8px 0 !important}
body.print-financial .header-emdad .emdad-logo-left img{height:58px !important}
body.print-financial .header-emdad .left-navy-square{width:18px !important;height:20px !important}
body.print-financial .header-emdad .emdad-line-container{height:18px !important}

body.print-financial .header-asas .asas-main{padding:6px 10mm !important}
body.print-financial .header-asas .asas-brand-left-logo img{max-height:56px !important}
body.print-financial .header-asas .asas-name-ar{font-size:26px !important}
body.print-financial .header-meta-info,
body.print-financial .header-meta-box,
body.print-financial .asas-meta,
body.print-financial #printRoot .header-meta-info,
body.print-financial #printRoot .header-meta-box,
body.print-financial #printRoot .asas-meta{
    display:none !important;
}
body.print-financial #letterContent .letter-title-box,
body.print-financial #printRoot .letter-title-box{
    display:grid !important;
    grid-template-columns:1fr auto 1fr;
    align-items:center;
    gap:10px;
    width:100%;
    margin:4px 0 8px !important;
    flex-shrink:0 !important;
    text-align:center;
}
body.print-financial .fin-title-side{
    display:flex !important;
    align-items:center;
    gap:6px;
    font-size:13px;
    font-weight:700;
    color:#0A1628;
    white-space:nowrap;
}
body.print-financial .fin-title-side i{color:#C9A84C;font-size:12px}
body.print-financial .fin-title-date{justify-content:flex-start}
body.print-financial .fin-title-ref{justify-content:flex-end}
body.print-financial .fin-title-ref strong{color:#C9A84C}
body.print-financial .letter-title-box h2,
body.print-financial #letterTitle{
    justify-self:center;
    color:#0A1628 !important;
    font-size:21px !important;
    font-weight:900 !important;
    margin:0 !important;
    background:linear-gradient(135deg,#faf9f6,#f0ede5) !important;
    display:inline-block !important;
    padding:5px 30px !important;
    border:2px solid #C9A84C !important;
    border-radius:8px !important;
    letter-spacing:1px !important;
}
body.print-financial #letterContent .letter-text,
body.print-financial #printRoot .letter-text{
    flex:0 0 auto !important;
    display:block !important;
    line-height:1.7 !important;
}
body.print-financial #letterContent .letter-text p,
body.print-financial #printRoot .letter-text p{
    font-size:15px !important;
    line-height:1.7 !important;
    margin-bottom:6px !important;
}
body.print-financial .financial-closing{
    text-align:center !important;
    text-indent:0 !important;
    margin:10px 0 0 !important;
    font-weight:700 !important;
}
body.print-financial #letterContent .signature-section,
body.print-financial #printRoot .signature-section{
    margin-top:auto !important;
    margin-bottom:10mm !important;
    padding-top:12px !important;
    padding-bottom:8px !important;
    flex-shrink:0 !important;
    position:relative !important;
    z-index:6 !important;
    background:#fff !important;
}
body.print-financial .financial-table-wrap,
body.print-financial #printRoot .financial-table-wrap{
    margin:6px 0 8px !important;
    width:100% !important;
    overflow:visible !important;
    flex:none !important;
    display:block !important;
    height:auto !important;
}
body.print-financial .financial-table,
body.print-financial #printRoot .financial-table{
    width:100% !important;
    height:auto !important;
    table-layout:auto !important;
    flex:none !important;
}
body.print-financial .financial-table tbody td,
body.print-financial #printRoot .financial-table tbody td{
    height:7mm;
    min-height:7mm;
    vertical-align:middle;
    padding:5px 6px !important;
}
body.print-financial.print-landscape .financial-table tbody td,
body.print-financial.print-landscape #printRoot .financial-table tbody td,
#letterContent.landscape-mode .financial-table tbody td{
    height:6mm !important;
    min-height:6mm !important;
    padding:3px 5px !important;
    font-size:11px !important;
}
body.print-financial.print-landscape .letter-text p,
body.print-financial.print-landscape #printRoot .letter-text p,
#letterContent.landscape-mode .letter-text p{
    font-size:13px !important;
    line-height:1.45 !important;
    margin-bottom:3px !important;
}
body.print-financial.print-landscape .signature-box .title,
#letterContent.landscape-mode .signature-box .title{
    font-size:13px !important;
    margin-bottom:4px !important;
}
body.print-financial.print-portrait .financial-table tbody td,
body.print-financial.print-portrait #printRoot .financial-table tbody td{
    height:9mm;
    min-height:9mm;
}

@media (max-width:768px){
    .letter-preview{width:100%;min-height:auto}
    .design-picker{grid-template-columns:1fr}
    .card-body-custom{padding:16px}
    .signature-section{flex-direction:column;gap:20px}
    .letter-text .equipment-grid{grid-template-columns:1fr}
    .table-modal-config{grid-template-columns:1fr}
    .table-modal{max-width:100%}
    .header-corporate .header-main,.header-geometric .header-main,.header-luxury .header-main{flex-direction:column;gap:8px}
    .footer-corporate .footer-row,.footer-geometric .footer-info-row,.footer-luxury .footer-row-info{flex-direction:column;gap:6px}
    .footer-corporate .footer-container{height:auto;flex-direction:column}
    .footer-corporate .footer-shape-left,.footer-corporate .footer-shape-right{width:100%;clip-path:none}
    .drafts-bar{flex-direction:column;align-items:stretch}
    .drafts-actions{justify-content:stretch}
    .drafts-actions button{flex:1;justify-content:center}
    .financial-table{font-size:11px}
    .financial-table thead th,.financial-table tbody td{padding:4px 3px;font-size:10px}
}

/* على الشاشات الصغيرة: لا تسمح للمعاينة العرضية أن تتجاوز الحاوية */
@media (max-width:1100px){
    #letterContent.landscape-mode{
        width:100%!important;
        min-width:0!important;
        max-width:100%!important;
        min-height:auto!important;
        max-height:none!important;
        transform:scale(0.85);
        transform-origin:top center;
    }
}

/* ============================================================
   تحسينات إضافية
   ============================================================ */

/* ضمان توزيع صندوقي التوقيع المخصصين جنباً إلى جنب */
.signature-section:not(.single) .signature-box{
    flex:1;
    min-width:0;
}

/* منع اختيار تواريخ مستقبلية بصرياً */
#letter_date{
    position:relative;
}
#recipientWrap{
    margin-top:14px;
}
#letter_date:invalid{
    border-color:#dc3545;
    box-shadow:0 0 0 4px rgba(220,53,69,.1);
}

/* حقول التوقيع الثاني — مسافة علوية بسيطة */
#custom_signature_title_2,
#custom_signature_name_2{
    margin-top:4px;
}

/* علامة "اختياري" في تسمية التوقيع الثاني */
#customSignatureFields label small{
    color:#8a8376;
    font-weight:600;
    font-size:11px;
    margin-right:4px;
}

/* ============================================================
   FINANCIAL ROWS — FORM (input rows)
   ============================================================ */
.financial-row{
    background:#faf9f7;
    border:1px solid #efe8d8;
    border-radius:12px;
    padding:12px 14px;
    margin-bottom:10px;
    transition:border-color .2s ease,box-shadow .2s ease;
}
.financial-row:hover{
    border-color:#C9A84C;
    box-shadow:0 2px 8px rgba(201,168,76,.1);
}
.financial-row .form-control{
    height:38px;
    font-size:13px;
    padding:4px 10px;
}
.financial-row .form-label{
    font-size:11px;
    margin-bottom:2px;
}

/* زر إضافة صف */
.btn-add-financial-row{
    background:linear-gradient(135deg,#0A1628 0%,#1a2a40 100%);
    color:#fff;
    border:none;
    border-radius:8px;
    padding:8px 20px;
    font-family:'Cairo',sans-serif;
    font-size:13px;
    font-weight:700;
    cursor:pointer;
    display:inline-flex;
    align-items:center;
    gap:6px;
    transition:all .2s ease;
    box-shadow:0 2px 6px rgba(10,22,40,.15);
}
.btn-add-financial-row:hover{
    background:linear-gradient(135deg,#1a2a40 0%,#0A1628 100%);
    transform:translateY(-2px);
    box-shadow:0 4px 12px rgba(10,22,40,.25);
}
.btn-add-financial-row:active{
    transform:translateY(0);
}
.btn-add-financial-row i{
    color:#C9A84C;
    font-size:12px;
}

/* شارة الإجمالي */
.financial-total-badge{
    background:linear-gradient(135deg,#fff9e6 0%,#fdf4d8 100%);
    border:2px solid #C9A84C;
    color:#0A1628;
    border-radius:10px;
    padding:6px 16px;
    font-family:'Cairo',sans-serif;
    font-size:13px;
    font-weight:800;
    display:inline-flex;
    align-items:center;
    gap:8px;
    box-shadow:0 2px 8px rgba(201,168,76,.15);
}
.financial-total-badge i{
    color:#C9A84C;
    font-size:14px;
}
.financial-total-badge #financialTotalDisplay{
    color:#0A1628;
    font-weight:900;
}
.financial-row .fin-currency{
    width:72px;
    flex:0 0 72px;
    padding:4px 6px;
    font-size:12px;
    font-weight:800;
}
/* ============================================================
   HEADER ASAS — تصميم احترافي
   ============================================================ */

.header-asas {
    background: #ffffff;
    padding: 0;
    margin-bottom: 6mm;
    font-family: 'Tajawal', 'Cairo', sans-serif;
    position: relative;
    border-bottom: 1px solid #f0ede5;
}

/* الشريط العلوي الكحلي + الذهبي */
.header-asas .asas-top-bar {
    display: flex;
    height: 8px;
    width: 100%;
    overflow: hidden;
}
.header-asas .asas-bar-navy {
    flex: 1;
    background: linear-gradient(90deg, #0F2E4C 0%, #1a3e63 100%);
}
.header-asas .asas-bar-gold {
    width: 22%;
    background: linear-gradient(90deg, #C9A84C 0%, #e8d48b 50%, #C9A84C 100%);
    position: relative;
}
.header-asas .asas-bar-gold::before {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    left: -8px;
    width: 8px;
    background: #0F2E4C;
    clip-path: polygon(100% 0, 100% 100%, 0 100%);
}

/* المنطقة الرئيسية: توزيع العناصر */
.header-asas .asas-main {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 12mm 18px;
    direction: rtl;
    width: 100%;
}

/* ============================================================
   اسم الشركة (الجهة اليمنى)
   ============================================================ */
.header-asas .asas-brand-right-text {
    flex: 1;
    display: flex;
    justify-content: flex-start; /* دفع النص لأقصى اليمين */
    align-items: center;
}

/* ✅ الحاوية الداخلية للنصوص (تم تعديلها لتتراصف تحت بعضها) */
.header-asas .asas-text-inner {
    display: inline-flex;
    flex-direction: column;
    align-items: center; /* اصطفاف النصوص مع بعضها */
    text-align: right;
    width: fit-content;
}

.header-asas .asas-name-ar {
    font-size: 34px;
    font-weight: 900;
    color: #0F2E4C;
    line-height: 1.1;
    letter-spacing: -0.5px;
    font-family: 'Tajawal', 'Cairo', sans-serif;
    position: relative;
    display: inline-block;
    margin-bottom: 6px;
}

/* الخط الذهبي تحت الاسم العربي */
.header-asas .asas-name-ar::after {
    content: '';
    position: absolute;
    bottom: -2px;
    right: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(270deg, #C9A84C 0%, transparent 100%);
}

.header-asas .asas-name-en {
    font-family: 'Readex Pro', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: #C9A84C;
    letter-spacing: 2px;
    margin-bottom: 5px;
    text-transform: uppercase;
}

.header-asas .asas-tagline {
    font-size: 15px;
    font-weight: 600;
    color: #7a7468;
    letter-spacing: 0.5px;
}

/* ============================================================
   الفاصل الذهبي العمودي
   ============================================================ */
.header-asas .asas-separator {
    display: block !important;
    width: 2px;
    height: 65px;
    background: linear-gradient(180deg, transparent 0%, #C9A84C 20%, #C9A84C 80%, transparent 100%);
    flex-shrink: 0;
    position: relative;
    margin: 0 25px;
}
.header-asas .asas-separator::before,
.header-asas .asas-separator::after {
    content: '';
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    width: 8px;
    height: 8px;
    background: #C9A84C;
    border-radius: 50%;
}
.header-asas .asas-separator::before { top: -4px; }
.header-asas .asas-separator::after { bottom: -4px; }

/* ============================================================
   الشعار (الجهة اليسرى)
   ============================================================ */
.header-asas .asas-brand-left-logo {
    flex-shrink: 0;
    width: 140px;
    height: 95px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.header-asas .asas-brand-left-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

/* إطار هندسي خلف الشعار */
.header-asas .asas-brand-left-logo::before {
    content: '';
    position: absolute;
    inset: -8px;
    border: 1px solid #C9A84C;
    border-radius: 8px;
    opacity: 0.35;
}

.header-asas .asas-brand-left-logo::after {
    content: '';
    position: absolute;
    top: -8px;
    left: -8px;
    width: 20px;
    height: 20px;
    border-top: 3px solid #0F2E4C;
    border-left: 3px solid #0F2E4C;
    border-radius: 8px 0 0 0;
}

/* ============================================================
   الخط الذهبي الأفقي الرفيع
   ============================================================ */
.header-asas .asas-gold-line {
    height: 2px;
    margin: 0 12mm;
    background: linear-gradient(90deg, transparent 0%, #C9A84C 20%, #0F2E4C 50%, #C9A84C 80%, transparent 100%);
    opacity: 0.6;
}

/* ============================================================
   شريط التاريخ والرقم الإشاري
   ============================================================ */
.header-asas .asas-meta {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 25px;
    padding: 8px 12mm;
    background: linear-gradient(180deg, rgba(15,46,76,0.03) 0%, rgba(201,168,76,0.04) 100%);
    font-size: 13px;
    font-weight: 700;
    color: #0F2E4C;
    direction: rtl;
}
.header-asas .asas-meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
}
.header-asas .asas-meta-item i {
    color: #C9A84C;
    font-size: 13px;
}
.header-asas .asas-meta-item strong {
    color: #0F2E4C;
    font-weight: 900;
}
.header-asas .asas-meta-sep {
    color: #C9A84C;
    font-weight: 300;
    opacity: 0.5;
}

/* ============================================================
   FOOTER ASAS
   ============================================================ */
.footer-asas {
    position: relative;
    padding: 0;
    background: #ffffff;
}
.footer-asas .footer-asas-bar {
    display: flex;
    height: 8px;
    width: 100%;
    margin-top: 8px;
    overflow: hidden;
    direction: rtl;
}
.footer-asas .asas-bar-gold {
    width: 22%;
    background: linear-gradient(90deg, #C9A84C 0%, #e8d48b 50%, #C9A84C 100%);
    position: relative;
}
.footer-asas .asas-bar-gold::after {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    right: -8px;
    width: 8px;
    background: #0F2E4C;
    clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
}
.footer-asas .asas-bar-navy {
    flex: 1;
    background: linear-gradient(90deg, #1a3e63 0%, #0F2E4C 100%);
}
.footer-asas .footer-asas-logo {
    position: absolute;
    top: -14px;
    left: 12mm;
    background: #fff;
    padding: 3px 10px;
    border-radius: 4px;
    box-shadow: 0 2px 6px rgba(0,0,0,.06);
}
.footer-asas .footer-asas-logo img {
    height: 24px;
    width: auto;
    object-fit: contain;
}

/* ============================================================
   WATERMARKS & VISIBILITY
   ============================================================ */
.bg-logo-watermark.asas-watermark,
.bg-logo-watermark.emdad-watermark {
    display: none !important;
}

.letter-preview.design-asas .bg-logo-watermark.corporate-watermark,
.letter-preview.design-asas .bg-logo-watermark.emdad-watermark {
    display: none !important;
    visibility: hidden !important;
}

.letter-preview.design-asas .bg-logo-watermark.asas-watermark {
    display: block !important;
    opacity: 0.04;
    width: 50%;
    max-width: 400px;
    top: 55%;
}

.letter-preview .header-asas,
.letter-preview .footer-asas {
    display: none;
}
.letter-preview.design-asas .header-asas,
.letter-preview.design-asas .footer-asas {
    display: block;
}

@media print {
    .header-asas .asas-top-bar,
    .header-asas .asas-gold-line,
    .footer-asas .footer-asas-bar {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}</style>