@extends('layouts.app')
@section('title', 'إنشاء تقرير جديد - نظام ذكي')

@section('content')
<!-- مكتبة Quill Editor -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    /* ===== متغيرات التصميم الاحترافية ===== */
    :root {
        --primary-color: #0d6efd;
        --secondary-color: #6c757d;
        --accent-gold: #c9a84c;
        --bg-light: #f8f9fa;
        --border-color: #dee2e6;
        --shadow-sm: 0 2px 8px rgba(0,0,0,0.06);
        --shadow-md: 0 4px 16px rgba(0,0,0,0.08);
        --radius: 10px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .report-page {
        font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
        background: #f0f2f5;
        min-height: 100vh;
        padding: 20px;
    }

    /* ===== ترويسة التقرير ===== */
    .report-header {
        background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
        color: white;
        padding: 20px 30px;
        border-radius: var(--radius) var(--radius) 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .report-header .logo-area {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .report-header .logo-area .icon {
        font-size: 32px;
        color: var(--accent-gold);
    }
    .report-header .report-meta {
        font-size: 13px;
        opacity: 0.9;
        text-align: left;
    }

    /* ===== حاوية المحرر ===== */
    .report-editor-wrapper {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        border: 1px solid var(--border-color);
        transition: var(--transition);
    }
    .report-editor-wrapper.is-focused {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
    }

    .ql-toolbar.ql-snow {
        background: var(--bg-light);
        border-bottom: 2px solid var(--border-color) !important;
        padding: 10px 15px;
        direction: rtl;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px;
        border-radius: var(--radius) var(--radius) 0 0;
    }

    .ql-container.ql-snow {
        border: none !important;
        font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
        font-size: 16px;
        line-height: 2;
        min-height: 450px;
        background: white;
    }
    .ql-editor {
        direction: rtl;
        text-align: right;
        padding: 30px 35px;
    }

    /* ===== التنسيق الذكي ===== */
    .ql-editor h1 {
        font-size: 24px;
        font-weight: 700;
        color: #1a2a3a;
        margin: 25px 0 15px 0;
        text-align: center;
        border-bottom: 3px solid var(--accent-gold);
        padding-bottom: 10px;
    }
    .ql-editor h2 {
        font-size: 20px;
        font-weight: 700;
        color: #2c3e50;
        margin: 20px 0 12px 0;
        padding-right: 10px;
        border-right: 4px solid var(--primary-color);
    }
    .ql-editor p {
        margin-bottom: 12px;
        text-align: justify;
    }
    .ql-editor .greeting-text {
        font-size: 17px;
        font-weight: 500;
        color: #2c3e50;
        margin: 15px 0 20px 0;
        padding: 10px 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border-right: 4px solid var(--accent-gold);
    }
    .ql-editor .signature-block {
        margin-top: 35px;
        padding-top: 20px;
        border-top: 2px dashed var(--border-color);
        text-align: left;
        font-size: 15px;
    }
    .ql-editor .signature-block .label {
        color: var(--secondary-color);
        font-weight: 300;
    }

    /* ===== شريط الأدوات الإضافي ===== */
    .editor-toolbar-extra {
        margin-inline-start: auto;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-toolbar-icon {
        border: none;
        background: transparent;
        color: var(--secondary-color);
        padding: 6px 10px;
        border-radius: 6px;
        transition: var(--transition);
        font-size: 14px;
        cursor: pointer;
    }
    .btn-toolbar-icon:hover {
        background: #e9ecef;
        color: #1a2a3a;
        transform: translateY(-1px);
    }

    /* ===== الأزرار السريعة ===== */
    .quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 15px;
    }
    .quick-action-btn {
        font-size: 13px;
        padding: 8px 16px;
        border: 1px solid var(--border-color);
        background: white;
        border-radius: 20px;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
        cursor: pointer;
    }
    .quick-action-btn:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }
    .quick-action-btn.featured {
        background: linear-gradient(135deg, var(--accent-gold), #d4af37);
        color: white;
        border-color: var(--accent-gold);
    }
    .quick-action-btn.featured:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 4px 15px rgba(201, 168, 76, 0.3);
    }

    /* ===== شريط المعلومات ===== */
    .editor-stats-bar {
        background: var(--bg-light);
        padding: 10px 20px;
        border-top: 1px solid var(--border-color);
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--secondary-color);
    }
    .editor-stats-bar .stat-item {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: white;
        border-radius: 12px;
        border: 1px solid var(--border-color);
    }
    .editor-stats-bar .stat-item i {
        color: var(--primary-color);
    }

    /* ===== مؤشر الحفظ التلقائي ===== */
    .auto-save-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #198754;
        background: #d1f5e0;
        padding: 5px 14px;
        border-radius: 20px;
        opacity: 0;
        transition: var(--transition);
        font-weight: 500;
    }
    .auto-save-indicator.show {
        opacity: 1;
        animation: pulse-green 1.5s ease;
    }
    @keyframes pulse-green {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.03); }
    }

    /* ===== مسودة ===== */
    .draft-banner {
        background: linear-gradient(135deg, #fff8e8, #fff3d6);
        border: 1px solid #ffe1a8;
        border-radius: var(--radius);
        padding: 14px 20px;
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
        font-size: 14px;
        box-shadow: var(--shadow-sm);
    }
    .draft-banner.show { display: flex; }
    .draft-banner .btn-restore {
        background: var(--accent-gold);
        color: white;
        border: none;
        padding: 6px 18px;
        border-radius: 20px;
        font-weight: 600;
        transition: var(--transition);
        cursor: pointer;
    }
    .draft-banner .btn-restore:hover {
        transform: scale(1.05);
        box-shadow: 0 2px 12px rgba(201, 168, 76, 0.3);
    }

    /* ===== التعبئة التلقائية ===== */
    .auto-filled {
        animation: glow-green 0.8s ease;
    }
    @keyframes glow-green {
        0% { background-color: #d1f5e0; border-color: #198754; }
        100% { background-color: transparent; }
    }

    /* ===== أزرار الحفظ ===== */
    .btn-save {
        padding: 10px 30px;
        border-radius: 25px;
        font-weight: 600;
        transition: var(--transition);
        font-size: 15px;
        border: none;
        cursor: pointer;
    }
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.25);
    }
    .btn-save-primary {
        background: linear-gradient(135deg, var(--primary-color), #0a58ca);
        color: white;
    }
    .btn-save-success {
        background: linear-gradient(135deg, #198754, #157347);
        color: white;
    }
    .btn-save-outline {
        background: transparent;
        border: 2px solid var(--border-color);
        color: var(--secondary-color);
    }
    .btn-save-outline:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    /* ===== وضع ملء الشاشة ===== */
    .report-editor-wrapper.fullscreen {
        position: fixed;
        inset: 0;
        z-index: 1060;
        border-radius: 0;
        background: white;
        display: flex;
        flex-direction: column;
    }
    .report-editor-wrapper.fullscreen .ql-container {
        flex: 1;
        min-height: unset !important;
    }
    .report-editor-wrapper.fullscreen .ql-toolbar {
        border-radius: 0;
    }
    .report-editor-wrapper.fullscreen .editor-stats-bar {
        border-radius: 0;
    }

    /* ===== إصلاحات عامة ===== */
    .form-label {
        font-weight: 600;
        font-size: 14px;
        color: #1a2a3a;
    }
    .form-control, .form-select {
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 14px;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
    }
    .report-editor-wrapper.is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.15);
    }
</style>

<div class="container-fluid py-4 report-page">
    <!-- ===== ترويسة الصفحة ===== -->
    <div class="report-header mb-4">
        <div class="logo-area">
            <i class="fas fa-file-alt icon"></i>
            <div>
                <h5 class="mb-0 fw-bold" style="font-size: 20px;">منشئ التقارير الذكي</h5>
                <small style="opacity: 0.8;"><i class="fas fa-robot me-1"></i> يعمل بالذكاء الاصطناعي</small>
            </div>
        </div>
        <div class="report-meta">
            <div><i class="fas fa-calendar-alt me-1"></i> اليوم: {{ date('d/m/Y') }}</div>
            <div><i class="fas fa-user me-1"></i> {{ auth()->user()->name ?? 'زائر' }}</div>
        </div>
    </div>

    <!-- ===== شريط المسودة ===== -->
    <div class="draft-banner" id="draftBanner">
        <div>
            <i class="fas fa-clock-rotate-left text-warning me-2"></i>
            <strong>مسودة محفوظة!</strong> تم حفظ مسودة سابقة لهذا التقرير منذ أقل من 24 ساعة.
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn-restore" id="restoreDraftBtn">
                <i class="fas fa-undo me-1"></i> استعادة
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="dismissDraftBtn">تجاهل</button>
        </div>
    </div>

    <!-- ===== نموذج التقرير ===== -->
    <form id="reportForm" action="{{ route('freeReports.store') }}" method="POST" novalidate>
        @csrf
        <input type="hidden" name="content" id="hiddenContent">

        <div class="row g-4">
            <!-- ===== العمود الأيمن: معلومات التقرير ===== -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="fas fa-cog text-primary me-2"></i> إعدادات التقرير</h6>

                        <!-- العنوان -->
                        <div class="mb-3">
                            <label class="form-label">عنوان التقرير <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control" 
                                   placeholder="اكتب عنوان التقرير..." required>
                            <div class="form-text mt-1">
                                <input type="checkbox" id="syncTitleToggle" class="form-check-input" checked>
                                <label for="syncTitleToggle" class="form-check-label small">توسيط العنوان تلقائياً</label>
                            </div>
                        </div>

                        <!-- التاريخ -->
                        <div class="mb-3">
                            <label class="form-label">تاريخ التقرير</label>
                            <input type="date" name="report_date" id="report_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>

                        <!-- المشروع -->
                        <div class="mb-3">
                            <label class="form-label">المشروع المرتبط</label>
                            <select name="project_id" id="project_id" class="form-select">
                                <option value="">-- بدون مشروع --</option>
                                @foreach($projects ?? [] as $project)
                                    <option value="{{ $project->id }}"
                                        data-manager="{{ $project->manager_name ?? '' }}"
                                        data-manager-pos="{{ $project->manager_position ?? '' }}">
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- المرسل إليه (يتعبأ تلقائياً) -->
                        <div class="mb-3">
                            <label class="form-label">
                                المرسل إليه
                                <span class="badge bg-success ms-1" style="font-size: 10px;">تلقائي</span>
                            </label>
                            <input type="text" name="recipient" id="recipient" class="form-control" 
                                   placeholder="يتعبأ تلقائياً من المشروع" readonly>
                            <div class="form-text text-success">
                                <i class="fas fa-magic me-1"></i> يتعبأ تلقائياً عند اختيار المشروع
                            </div>
                        </div>

                        <!-- وظيفة المرسل إليه -->
                        <div class="mb-3">
                            <label class="form-label">وظيفة المرسل إليه</label>
                            <input type="text" name="recipient_position" id="recipient_position" 
                                   class="form-control" placeholder="تتعبأ تلقائياً">
                        </div>

                        <!-- المرسل -->
                        <div class="mb-3">
                            <label class="form-label">المرسل</label>
                            <input type="text" name="sender_name" id="sender_name" class="form-control" 
                                   value="{{ auth()->user()->name ?? '' }}">
                        </div>

                        <!-- وظيفة المرسل -->
                        <div class="mb-3">
                            <label class="form-label">وظيفة المرسل</label>
                            <input type="text" name="sender_position" id="sender_position" class="form-control" 
                                   placeholder="مثال: مدير المشاريع" value="{{ auth()->user()->job_title ?? '' }}">
                        </div>

                        <!-- حالة التقرير -->
                        <div class="mb-3">
                            <label class="form-label">حالة التقرير</label>
                            <select name="status" class="form-select">
                                <option value="draft">📝 مسودة</option>
                                <option value="final" selected>✅ نهائي</option>
                                <option value="sent">📨 مرسل</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== العمود الأيسر: المحرر ===== -->
            <div class="col-lg-8">
                <div class="report-editor-wrapper" id="editorWrapper">
                    <!-- ===== شريط الأدوات ===== -->
                    <div id="quillToolbar"></div>

                    <!-- ===== المحرر ===== -->
                    <div id="quillEditor"></div>

                    <!-- ===== شريط المعلومات ===== -->
                    <div class="editor-stats-bar">
                        <div class="d-flex gap-3 flex-wrap">
                            <span class="stat-item">
                                <i class="fas fa-font"></i>
                                <span id="charCount">0</span> حرف
                            </span>
                            <span class="stat-item">
                                <i class="fas fa-words"></i>
                                <span id="wordCount">0</span> كلمة
                            </span>
                            <span class="stat-item">
                                <i class="fas fa-paragraph"></i>
                                <span id="paragraphCount">0</span> فقرة
                            </span>
                            <span class="stat-item">
                                <i class="fas fa-clock"></i>
                                <span id="readingTime">0</span> دقيقة قراءة
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="auto-save-indicator" id="autoSaveIndicator">
                                <i class="fas fa-check-circle"></i>
                                <span id="autoSaveText">تم الحفظ تلقائياً</span>
                            </span>
                            <button type="button" class="btn-toolbar-icon" id="fullscreenToggle" title="ملء الشاشة">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ===== الأزرار السريعة (القالب الذكي) ===== -->
                <div class="quick-actions mt-3">
                    <button type="button" class="quick-action-btn featured" onclick="window.insertSmartTemplate('full')">
                        <i class="fas fa-wand-magic-sparkles"></i> تقرير كامل ذكي
                    </button>
                    <button type="button" class="quick-action-btn" onclick="window.insertSmartTemplate('greeting')">
                        <i class="fas fa-hand-peace"></i> تحية احترافية
                    </button>
                    <button type="button" class="quick-action-btn" onclick="window.insertSmartTemplate('intro')">
                        <i class="fas fa-flag"></i> مقدمة مميزة
                    </button>
                    <button type="button" class="quick-action-btn" onclick="window.insertSmartTemplate('points')">
                        <i class="fas fa-list-check"></i> نقاط رئيسية
                    </button>
                    <button type="button" class="quick-action-btn" onclick="window.insertSmartTemplate('conclusion')">
                        <i class="fas fa-flag-checkered"></i> خاتمة وتوصيات
                    </button>
                    <button type="button" class="quick-action-btn" onclick="window.insertSmartTemplate('signature')">
                        <i class="fas fa-pen-fancy"></i> توقيع رسمي
                    </button>
                </div>

                <!-- ===== أزرار الحفظ ===== -->
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <button type="button" onclick="window.clearDraft()" class="btn-save btn-save-outline">
                        <i class="fas fa-trash-alt me-2"></i> مسح المسودة
                    </button>
                    <a href="{{ route('freeReports.index') }}" class="btn-save btn-save-outline text-decoration-none">
                        <i class="fas fa-times me-2"></i> إلغاء
                    </a>
                    <button type="submit" name="print" value="1" class="btn-save btn-save-success" 
                            onclick="return window.setFormLoading(this)">
                        <i class="fas fa-print me-2"></i> حفظ وطباعة
                    </button>
                    <button type="submit" class="btn-save btn-save-primary" onclick="return window.setFormLoading(this)">
                        <i class="fas fa-save me-2"></i> حفظ التقرير
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- ===== مكتبات ===== -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
(function() {
    'use strict';

    // ===================================================================
    // 1. التأكد من وجود العناصر قبل التعامل معها
    // ===================================================================
    function getElement(id) {
        const el = document.getElementById(id);
        if (!el) console.warn(`⚠️ Element not found: #${id}`);
        return el;
    }

    const quillEditor = getElement('quillEditor');
    const titleInput = getElement('title');
    const projectSelect = getElement('project_id');
    const recipientInput = getElement('recipient');
    const recipientPosInput = getElement('recipient_position');
    const senderNameInput = getElement('sender_name');
    const senderPositionInput = getElement('sender_position');
    const form = getElement('reportForm');
    const hiddenContent = getElement('hiddenContent');
    const editorWrapper = getElement('editorWrapper');

    if (!quillEditor) {
        console.error('❌ Quill editor element not found!');
        return;
    }

    // ===================================================================
    // 2. تكوين المحرر مع شريط أدوات ذكي
    // ===================================================================
    const toolbarOptions = [
        [{ 'header': [1, 2, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'list': 'ordered' }, { 'list': 'bullet' }, { 'list': 'check' }],
        [{ 'align': [] }],
        ['blockquote', 'code-block'],
        ['clean']
    ];

    let quill;
    try {
        quill = new Quill('#quillEditor', {
            theme: 'snow',
            modules: { toolbar: toolbarOptions },
            placeholder: 'ابدأ بكتابة تقريرك الاحترافي هنا...'
        });
    } catch (error) {
        console.error('❌ Failed to initialize Quill:', error);
        return;
    }

    // ===================================================================
    // 3. إضافة أزرار إضافية في شريط الأدوات
    // ===================================================================
    const toolbarEl = document.querySelector('#quillEditor')?.previousElementSibling;
    if (toolbarEl) {
        const extraWrap = document.createElement('span');
        extraWrap.className = 'editor-toolbar-extra';
        extraWrap.innerHTML = `
            <button type="button" class="btn-toolbar-icon" id="insertDateBtn" title="إدراج التاريخ">
                <i class="fas fa-calendar-plus"></i>
            </button>
            <button type="button" class="btn-toolbar-icon" id="insertSignatureBtn" title="إدراج التوقيع">
                <i class="fas fa-signature"></i>
            </button>
            <span class="mx-1 text-muted">|</span>
            <button type="button" class="btn-toolbar-icon" id="undoBtn" title="تراجع (Ctrl+Z)">
                <i class="fas fa-undo-alt"></i>
            </button>
            <button type="button" class="btn-toolbar-icon" id="redoBtn" title="إعادة (Ctrl+Y)">
                <i class="fas fa-redo-alt"></i>
            </button>
        `;
        toolbarEl.appendChild(extraWrap);

        // ربط الأزرار بعد إضافتها
        const insertDateBtn = getElement('insertDateBtn');
        const insertSignatureBtn = getElement('insertSignatureBtn');
        const undoBtn = getElement('undoBtn');
        const redoBtn = getElement('redoBtn');
        const fullscreenToggle = getElement('fullscreenToggle');

        if (insertDateBtn) {
            insertDateBtn.addEventListener('click', function() {
                if (!quill) return;
                const now = new Date().toLocaleDateString('ar-EG', {
                    year: 'numeric', month: 'long', day: 'numeric'
                });
                const range = quill.getSelection(true) || { index: quill.getLength() };
                quill.insertText(range.index, `📅 ${now}`);
                quill.setSelection(range.index + `📅 ${now}`.length);
                quill.focus();
            });
        }

        if (insertSignatureBtn) {
            insertSignatureBtn.addEventListener('click', window.insertSmartSignature);
        }

        if (undoBtn) {
            undoBtn.addEventListener('click', () => {
                if (quill && quill.history) quill.history.undo();
            });
        }

        if (redoBtn) {
            redoBtn.addEventListener('click', () => {
                if (quill && quill.history) quill.history.redo();
            });
        }

        if (fullscreenToggle && editorWrapper) {
            fullscreenToggle.addEventListener('click', function() {
                editorWrapper.classList.toggle('fullscreen');
                const icon = this.querySelector('i');
                const isFull = editorWrapper.classList.contains('fullscreen');
                if (icon) {
                    icon.className = isFull ? 'fas fa-compress' : 'fas fa-expand';
                }
                this.title = isFull ? 'إغلاق ملء الشاشة' : 'ملء الشاشة';
                if (quill) quill.focus();
            });
        }
    }

    // ===================================================================
    // 4. التعبئة التلقائية الذكية للمرسل إليه والتحية
    // ===================================================================
    let autoGreetingInserted = false;

    function autoFillRecipientAndGreeting(showAnimation = true) {
        if (!projectSelect || !recipientInput || !recipientPosInput) return;

        const selectedOption = projectSelect.options[projectSelect.selectedIndex];
        if (!selectedOption || projectSelect.value === '') {
            recipientInput.value = '';
            recipientPosInput.value = '';
            autoGreetingInserted = false;
            return;
        }

        const manager = (selectedOption.getAttribute('data-manager') || '').trim();
        const managerPos = (selectedOption.getAttribute('data-manager-pos') || '').trim();

        if (manager) {
            recipientInput.value = manager;
            if (showAnimation) animateField(recipientInput);
        }
        if (managerPos) {
            recipientPosInput.value = managerPos;
            if (showAnimation) animateField(recipientPosInput);
        }

        // ===== الإضافة العبقرية: إدراج التحية التلقائية =====
        if (manager && !autoGreetingInserted && quill) {
            insertAutomaticGreeting(manager);
            autoGreetingInserted = true;
        }
    }

    function insertAutomaticGreeting(managerName) {
        if (!quill) return;
        
        const greetingHTML = `
            <p class="greeting-text">
                <i class="fas fa-hand-peace" style="color: var(--accent-gold);"></i>
                <strong>تحية طيبة وبعد،،،</strong>
            </p>
            <p style="font-size: 17px; font-weight: 400;">
                نأمل من سيادتكم <strong>${managerName}</strong> التكرم بالاطلاع على هذا التقرير، 
                ويسعدنا أن نعرض عليكم ما تم إنجازه خلال الفترة الماضية.
            </p>
        `;
        const range = quill.getSelection(true) || { index: quill.getLength() };
        quill.clipboard.dangerouslyPasteHTML(range.index, greetingHTML);
        quill.setSelection(range.index + greetingHTML.length);
        quill.focus();
    }

    function animateField(el) {
        if (!el) return;
        el.classList.remove('auto-filled');
        void el.offsetWidth;
        el.classList.add('auto-filled');
    }

    if (projectSelect) {
        projectSelect.addEventListener('change', function() {
            autoFillRecipientAndGreeting(true);
            triggerAutoSave();
        });
    }

    // ===================================================================
    // 5. إدراج التوقيع التلقائي في نهاية التقرير
    // ===================================================================
    window.insertSmartSignature = function() {
        if (!quill) return;
        
        const today = new Date().toLocaleDateString('ar-EG', {
            year: 'numeric', month: 'long', day: 'numeric'
        });
        const senderName = senderNameInput ? senderNameInput.value || '____________________' : '____________________';
        const senderPos = senderPositionInput ? senderPositionInput.value || '____________________' : '____________________';
        
        const signatureHTML = `
            <div class="signature-block">
                <p style="font-size: 16px; font-weight: 500; color: #1a2a3a;">
                    <i class="fas fa-quote-right" style="color: var(--accent-gold);"></i>
                    وتفضلوا بقبول فائق الاحترام والتقدير،،،
                </p>
                <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 20px; margin-top: 20px;">
                    <div>
                        <div class="label"><i class="fas fa-user me-1"></i> الاسم:</div>
                        <strong style="font-size: 18px;">${senderName}</strong>
                    </div>
                    <div>
                        <div class="label"><i class="fas fa-briefcase me-1"></i> المنصب:</div>
                        <strong style="font-size: 18px;">${senderPos}</strong>
                    </div>
                    <div>
                        <div class="label"><i class="fas fa-calendar me-1"></i> التاريخ:</div>
                        <strong style="font-size: 18px;">${today}</strong>
                    </div>
                </div>
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--border-color);">
                    <div class="label"><i class="fas fa-stamp me-1"></i> الختم:</div>
                    <div style="font-family: 'Courier New', monospace; font-size: 14px; color: var(--secondary-color);">
                        ${senderName} | ${senderPos} | ${today}
                    </div>
                </div>
            </div>
        `;
        const range = quill.getSelection(true) || { index: quill.getLength() };
        quill.clipboard.dangerouslyPasteHTML(range.index, signatureHTML);
        quill.setSelection(range.index + signatureHTML.length);
        quill.focus();
    };

    // ===================================================================
    // 6. القوالب الذكية (بلمسات احترافية) - الإصدار الآمن
    // ===================================================================
    window.insertSmartTemplate = function(type) {
        if (!quill) {
            console.error('❌ Quill not initialized');
            return;
        }

        // الحصول على القيم مع التحقق من وجودها
        const recipient = (recipientInput && recipientInput.value) ? recipientInput.value : 'السيد المحترم';
        const sender = (senderNameInput && senderNameInput.value) ? senderNameInput.value : 'مقدم التقرير';
        const senderPos = (senderPositionInput && senderPositionInput.value) ? senderPositionInput.value : 'مدير المشروع';
        
        const today = new Date().toLocaleDateString('ar-EG', {
            year: 'numeric', month: 'long', day: 'numeric'
        });

        const templates = {
            'greeting': `
                <p class="greeting-text">
                    <i class="fas fa-hand-peace" style="color: var(--accent-gold);"></i>
                    <strong>تحية طيبة وبعد،،،</strong>
                </p>
                <p style="font-size: 17px; font-weight: 400;">
                    نشرف بمخاطبة سيادتكم <strong>${recipient}</strong>، 
                    ونتقدم لكم بهذا التقرير الذي يلخص آخر المستجدات والأعمال المنفذة.
                </p>
            `,
            'intro': `
                <h2>أولاً: مقدمة</h2>
                <p>
                    في إطار حرصنا على متابعة سير العمل وتقديم أفضل النتائج، 
                    يسرنا أن نضع بين أيديكم هذا التقرير الدوري الذي يوضح 
                    أبرز الإنجازات والتحديات التي واجهتنا خلال الفترة الماضية.
                </p>
                <p>
                    نهدف من خلال هذا التقرير إلى تقديم رؤية واضحة ومتكاملة 
                    عن مستوى الأداء، مع التركيز على المؤشرات الرئيسية التي 
                    تعكس تقدم العمل وجودة المخرجات.
                </p>
            `,
            'points': `
                <h2>ثانياً: أبرز النقاط والإنجازات</h2>
                <ul>
                    <li><strong>الإنجاز الأول:</strong> تم إنجاز ... بنسبة  ...%</li>
                    <li><strong>الإنجاز الثاني:</strong> اكتمال تنفيذ ... وفق الخطة الزمنية المحددة</li>
                    <li><strong>الإنجاز الثالث:</strong> تحقيق أهداف ... بنجاح وتجاوز التوقعات</li>
                </ul>
                <div style="background: var(--bg-light); padding: 15px; border-radius: 8px; margin: 15px 0; border-right: 4px solid var(--accent-gold);">
                    <p style="margin: 0; font-weight: 500;">
                        <i class="fas fa-chart-line" style="color: var(--accent-gold);"></i>
                        <strong>مؤشر الأداء الرئيسي:</strong> تم تحقيق نسبة إنجاز عامة بلغت 85% 
                        خلال هذه الفترة.
                    </p>
                </div>
            `,
            'conclusion': `
                <h2>ثالثاً: الخاتمة والتوصيات</h2>
                <p>
                    بناءً على ما سبق عرضه من إنجازات ونتائج، نوصي بما يلي:
                </p>
                <ul>
                    <li>استمرار العمل بنفس الوتيرة مع تعزيز نقاط القوة</li>
                    <li>معالجة التحديات التي ظهرت خلال الفترة الماضية</li>
                    <li>تطوير آليات العمل لزيادة الكفاءة والإنتاجية</li>
                </ul>
                <div style="background: linear-gradient(135deg, #e8f4fd, #f0f8ff); padding: 15px; border-radius: 8px; margin: 15px 0; border-right: 4px solid var(--primary-color);">
                    <p style="margin: 0; font-weight: 500;">
                        <i class="fas fa-lightbulb" style="color: var(--accent-gold);"></i>
                        <strong>الرؤية المستقبلية:</strong> نتطلع خلال الفترة القادمة إلى تحقيق 
                        نمو بنسبة 20% في الإنتاجية وتعزيز جودة المخرجات.
                    </p>
                </div>
            `,
            'signature': `
                <div class="signature-block">
                    <p style="font-size: 16px; font-weight: 500; color: #1a2a3a;">
                        <i class="fas fa-quote-right" style="color: var(--accent-gold);"></i>
                        وتفضلوا بقبول فائق الاحترام والتقدير،،،
                    </p>
                    <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 20px; margin-top: 20px;">
                        <div>
                            <div class="label"><i class="fas fa-user me-1"></i> الاسم:</div>
                            <strong style="font-size: 18px;">${sender}</strong>
                        </div>
                        <div>
                            <div class="label"><i class="fas fa-briefcase me-1"></i> المنصب:</div>
                            <strong style="font-size: 18px;">${senderPos}</strong>
                        </div>
                        <div>
                            <div class="label"><i class="fas fa-calendar me-1"></i> التاريخ:</div>
                            <strong style="font-size: 18px;">${today}</strong>
                        </div>
                    </div>
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--border-color);">
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-stamp me-1"></i> ختم التقرير الرسمي
                        </span>
                    </div>
                </div>
            `
        };
        templates['full'] = `
            ${templates.greeting}
            ${templates.intro}
            ${templates.points}
            ${templates.conclusion}
            ${templates.signature}
        `;

        const html = templates[type] || '';
        if (!html) {
            console.warn('⚠️ Template not found:', type);
            return;
        }

        try {
            const range = quill.getSelection(true) || { index: quill.getLength() };
            quill.clipboard.dangerouslyPasteHTML(range.index, html);
            quill.setSelection(range.index + html.length);
            quill.focus();
            updateStats();
            triggerAutoSave();
        } catch (error) {
            console.error('❌ Error inserting template:', error);
        }
    };

    // ===================================================================
    // 7. الإحصائيات المتقدمة
    // ===================================================================
    function updateStats() {
        if (!quill) return;
        
        try {
            const text = quill.getText();
            const charCount = Math.max(text.length - 1, 0);
            const wordCount = text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
            const paragraphs = quill.root.querySelectorAll('p').length;
            const readingTime = Math.ceil(wordCount / 200);

            const charEl = getElement('charCount');
            const wordEl = getElement('wordCount');
            const paraEl = getElement('paragraphCount');
            const timeEl = getElement('readingTime');

            if (charEl) charEl.textContent = charCount;
            if (wordEl) wordEl.textContent = wordCount;
            if (paraEl) paraEl.textContent = paragraphs;
            if (timeEl) timeEl.textContent = readingTime || 0;
        } catch (error) {
            console.warn('⚠️ Stats update error:', error);
        }
    }

    // ===================================================================
    // 8. الحفظ التلقائي الذكي
    // ===================================================================
    const draftKey = 'report_draft_' + window.location.pathname;
    let autoSaveTimer = null;

    function triggerAutoSave() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => {
            try {
                const draftData = {
                    title: titleInput ? titleInput.value : '',
                    recipient: recipientInput ? recipientInput.value : '',
                    recipient_position: recipientPosInput ? recipientPosInput.value : '',
                    project_id: projectSelect ? projectSelect.value : '',
                    sender_name: senderNameInput ? senderNameInput.value : '',
                    sender_position: senderPositionInput ? senderPositionInput.value : '',
                    content: quill ? quill.root.innerHTML : '',
                    autoGreetingInserted: autoGreetingInserted,
                    timestamp: new Date().getTime()
                };
                localStorage.setItem(draftKey, JSON.stringify(draftData));

                const indicator = getElement('autoSaveIndicator');
                const textEl = getElement('autoSaveText');
                if (indicator) {
                    const now = new Date();
                    if (textEl) {
                        textEl.textContent = 'تم الحفظ الساعة ' + 
                            now.toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' });
                    }
                    indicator.classList.add('show');
                    setTimeout(() => indicator.classList.remove('show'), 3000);
                }
            } catch (error) {
                console.warn('⚠️ Auto-save error:', error);
            }
        }, 500);
    }

    if (quill) {
        quill.on('text-change', function() {
            updateStats();
            triggerAutoSave();
        });
    }

    // ===================================================================
    // 9. استعادة المسودة
    // ===================================================================
    document.addEventListener('DOMContentLoaded', function() {
        try {
            const savedDraft = localStorage.getItem(draftKey);
            if (savedDraft) {
                const data = JSON.parse(savedDraft);
                if (new Date().getTime() - data.timestamp < 86400000) {
                    const banner = getElement('draftBanner');
                    if (banner) banner.classList.add('show');
                    
                    const restoreBtn = getElement('restoreDraftBtn');
                    if (restoreBtn) {
                        restoreBtn.addEventListener('click', function() {
                            if (titleInput) titleInput.value = data.title || '';
                            if (recipientInput) recipientInput.value = data.recipient || '';
                            if (recipientPosInput) recipientPosInput.value = data.recipient_position || '';
                            if (projectSelect) projectSelect.value = data.project_id || '';
                            if (senderNameInput) senderNameInput.value = data.sender_name || '';
                            if (senderPositionInput) senderPositionInput.value = data.sender_position || '';
                            if (quill && data.content) quill.root.innerHTML = data.content;
                            autoGreetingInserted = data.autoGreetingInserted || false;
                            updateStats();
                            if (banner) banner.classList.remove('show');
                        });
                    }
                    
                    const dismissBtn = getElement('dismissDraftBtn');
                    if (dismissBtn) {
                        dismissBtn.addEventListener('click', function() {
                            if (banner) banner.classList.remove('show');
                        });
                    }
                }
            }
        } catch (error) {
            console.warn('⚠️ Draft restore error:', error);
        }
    });

    // ===================================================================
    // 10. مسح المسودة
    // ===================================================================
    window.clearDraft = function() {
        if (confirm('⚠️ هل أنت متأكد من مسح المسودة المحفوظة؟ لا يمكن التراجع عن هذا الإجراء.')) {
            localStorage.removeItem(draftKey);
            if (form) form.reset();
            if (quill) quill.setContents([]);
            autoGreetingInserted = false;
            const dateEl = getElement('report_date');
            if (dateEl) dateEl.value = "{{ date('Y-m-d') }}";
            updateStats();
            alert('✅ تم مسح المسودة بنجاح');
        }
    };

    // ===================================================================
    // 11. منع النقر المزدوج
    // ===================================================================
    window.setFormLoading = function(btn) {
        if (!btn) return false;
        btn.disabled = true;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> جاري المعالجة...';
        setTimeout(() => {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }, 3000);
        return true;
    };

    // ===================================================================
    // 12. الإرسال مع التحقق الذكي
    // ===================================================================
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!quill || !hiddenContent) return;
            
            hiddenContent.value = quill.root.innerHTML;
            let valid = true;

            if (quill.getText().trim().length < 10) {
                if (editorWrapper) editorWrapper.classList.add('is-invalid');
                valid = false;
            } else {
                if (editorWrapper) editorWrapper.classList.remove('is-invalid');
            }

            if (titleInput && !titleInput.value.trim()) {
                titleInput.classList.add('is-invalid');
                valid = false;
            } else if (titleInput) {
                titleInput.classList.remove('is-invalid');
            }

            if (!valid) {
                e.preventDefault();
                if (titleInput && !titleInput.value.trim()) titleInput.focus();
                else if (quill) quill.focus();
            }
        });
    }

    // ===================================================================
    // 13. مزامنة العنوان
    // ===================================================================
    const syncToggle = getElement('syncTitleToggle');
    let lastSyncedTitle = '';

    function syncTitleIntoEditor() {
        if (!syncToggle || !syncToggle.checked || !quill || !titleInput) return;
        
        const newTitle = titleInput.value.trim();
        if (!newTitle) return;

        try {
            const delta = quill.getContents();
            const firstOp = delta.ops[0];
            const firstLineIsTitle = firstOp && typeof firstOp.insert === 'string' &&
                firstOp.insert.replace(/\n$/, '') === lastSyncedTitle && lastSyncedTitle !== '';

            if (firstLineIsTitle) {
                quill.deleteText(0, firstOp.insert.length);
                quill.insertText(0, newTitle + '\n', 'header', 1);
                quill.formatLine(0, 1, 'align', 'center');
            } else if (lastSyncedTitle === '') {
                const selection = quill.getSelection();
                quill.insertText(0, newTitle + '\n', 'header', 1);
                quill.formatLine(0, 1, 'align', 'center');
                if (selection) quill.setSelection(selection.index + newTitle.length + 1);
            }
            lastSyncedTitle = newTitle;
        } catch (error) {
            console.warn('⚠️ Title sync error:', error);
        }
    }

    if (titleInput) {
        titleInput.addEventListener('input', function() {
            syncTitleIntoEditor();
            triggerAutoSave();
        });
    }

    if (syncToggle) {
        syncToggle.addEventListener('change', syncTitleIntoEditor);
    }

    // ===================================================================
    // 14. التهيئة الأولية
    // ===================================================================
    updateStats();
    if (projectSelect && projectSelect.value !== '') {
        autoFillRecipientAndGreeting(false);
    }

    console.log('✅ Report Creator initialized successfully!');
})();
</script>
@endsection