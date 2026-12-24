@can('تنبيهات التعيينات')
    @if(isset($globalPendingHiresCount) && $globalPendingHiresCount > 0)

        {{-- زر عائم دائم الظهور (بديل/مرافق للمودال) --}}
        <button type="button"
                id="pendingHiresFloatingBtn"
                class="pending-hires-floating-btn"
                data-bs-toggle="tooltip"
                data-bs-placement="left"
                title="موظفون في انتظار التعيين">
            <span class="floating-bell">🔔</span>
            <span class="floating-count">{{ $globalPendingHiresCount }}</span>
        </button>

        {{-- المودال --}}
        <div class="modal fade" id="pendingHiresGlobalModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

                    <div class="modal-header text-white border-0"
                         style="background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%); padding: 1.5rem;">
                        <div class="d-flex align-items-center gap-3 w-100">
                            <div class="modal-bell-icon">🔔</div>
                            <div class="flex-grow-1">
                                <h4 class="modal-title mb-1 fw-bold text-white">
                                    تنبيه: موظفون في انتظار التعيين
                                </h4>
                                <p class="mb-0 small" style="opacity: 0.9;">
                                    يرجى مراجعة الطلبات واتخاذ الإجراء المناسب
                                </p>
                            </div>
                            <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal" aria-label="إغلاق"></button>
                        </div>
                    </div>

                    <div class="modal-body p-4" style="background: #fff;">
                        <div class="text-center mb-4">
                            <div class="modal-count-badge">
                                <span class="count-number">{{ $globalPendingHiresCount }}</span>
                                <span class="count-label">موظف</span>
                            </div>
                            <p class="text-muted mt-2 mb-0">
                                في مرحلة <strong>"تم استلام المستندات"</strong> وبانتظار التعيين
                            </p>
                        </div>

                        @if(count($globalPendingByProject) > 0)
                            <div class="project-breakdown">
                                <h6 class="fw-bold mb-3 text-center text-dark">التوزيع حسب المشروع</h6>
                                <div class="row g-2">
                                    @foreach($globalPendingByProject as $projectId => $projectData)
                                        <div class="col-md-6">
                                            <div class="project-chip">
                                                <i class="fas fa-building me-2" style="color: #dc2626;"></i>
                                                <span class="fw-semibold">{{ $projectData['project_name'] }}</span>
                                                <span class="badge bg-danger rounded-pill ms-auto">
                                                    {{ $projectData['count'] }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="auto-close-bar-wrapper mt-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    سيُغلق تلقائياً خلال <strong id="autoCloseCountdown">12</strong> ثانية
                                </small>
                                <button type="button" id="keepOpenBtn" class="btn btn-link btn-sm text-decoration-none p-0">
                                    <i class="fas fa-pause-circle me-1"></i> إيقاف الإغلاق
                                </button>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div id="autoCloseProgress"
                                     class="progress-bar bg-danger"
                                     role="progressbar"
                                     style="width: 100%; transition: width 0.1s linear;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 bg-light" style="padding: 1rem 1.5rem;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> إغلاق
                        </button>
                        <a href="{{ route('job-applications.index', ['status' => 'تم استلام المستندات']) }}"
                           class="btn btn-danger fw-bold">
                            <i class="fas fa-arrow-left me-1"></i> عرض الطلبات
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* الزر العائم */
            .pending-hires-floating-btn {
                position: fixed;
                bottom: 24px;
                left: 24px;
                z-index: 1060;
                width: 60px;
                height: 60px;
                border-radius: 50%;
                border: none;
                background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%);
                color: #fff;
                box-shadow: 0 8px 24px rgba(220, 38, 38, 0.45);
                cursor: pointer;
                animation: floatingPulse 2s ease-in-out infinite;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .pending-hires-floating-btn:hover {
                transform: scale(1.1);
                box-shadow: 0 12px 32px rgba(220, 38, 38, 0.6);
            }
            .floating-bell { font-size: 1.5rem; }
            .floating-count {
                position: absolute;
                top: -4px;
                right: -4px;
                background: #111827;
                color: #fff;
                font-size: 0.7rem;
                font-weight: 700;
                min-width: 22px;
                height: 22px;
                border-radius: 11px;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0 6px;
                border: 2px solid #fff;
            }
            @keyframes floatingPulse {
                0%, 100% { box-shadow: 0 8px 24px rgba(220, 38, 38, 0.45); }
                50%      { box-shadow: 0 8px 32px rgba(245, 158, 11, 0.75); }
            }

            /* المودال */
            .modal-bell-icon {
                font-size: 2.5rem;
                animation: bellRing 1.2s ease-in-out infinite;
                display: inline-block;
            }
            @keyframes bellRing {
                0%, 100% { transform: rotate(0); }
                10%      { transform: rotate(15deg); }
                20%      { transform: rotate(-15deg); }
                30%      { transform: rotate(10deg); }
                40%      { transform: rotate(-10deg); }
                50%      { transform: rotate(5deg); }
                60%      { transform: rotate(-5deg); }
            }
            .modal-count-badge {
                display: inline-flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                width: 110px;
                height: 110px;
                border-radius: 50%;
                background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%);
                color: #fff;
                box-shadow: 0 8px 24px rgba(220, 38, 38, 0.35);
                margin: 0 auto;
            }
            .modal-count-badge .count-number {
                font-size: 2.6rem;
                font-weight: 800;
                line-height: 1;
            }
            .modal-count-badge .count-label {
                font-size: 0.85rem;
                opacity: 0.95;
            }
            .project-chip {
                display: flex;
                align-items: center;
                padding: 10px 14px;
                background: #f8f9fa;
                border: 1px solid #e9ecef;
                border-radius: 8px;
                font-size: 0.9rem;
            }
            #pendingHiresGlobalModal .modal-content {
                animation: modalSlideIn 0.4s ease-out;
            }
            @keyframes modalSlideIn {
                from { opacity: 0; transform: translateY(-30px) scale(0.95); }
                to   { opacity: 1; transform: translateY(0) scale(1); }
            }

            /* إخفاء عند الطباعة */
            @media print {
                .pending-hires-floating-btn,
                #pendingHiresGlobalModal { display: none !important; }
            }
        </style>

        <script>
            (function () {
                const MODAL_KEY   = 'pendingHiresModalShownAt';
                const MODAL_TTL = 15 * 60 * 1000; // 15 دقيقة — يظهر مرة كل ربع ساعة
                const AUTO_CLOSE  = 15;              // ثوانٍ

                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof bootstrap === 'undefined') return;

                    const modalEl    = document.getElementById('pendingHiresGlobalModal');
                    const floatBtn   = document.getElementById('pendingHiresFloatingBtn');
                    if (!modalEl) return;

                    const countdownEl = document.getElementById('autoCloseCountdown');
                    const progressEl  = document.getElementById('autoCloseProgress');
                    const keepOpenBtn = document.getElementById('keepOpenBtn');

                    let remaining   = AUTO_CLOSE;
                    let timerId     = null;
                    let isPaused    = false;
                    let bsModal     = new bootstrap.Modal(modalEl, {
                        backdrop: true,
                        keyboard: true
                    });

                    // زر عائم → فتح المودال يدوياً (بدون عدّاد)
                    if (floatBtn) {
                        floatBtn.addEventListener('click', function () {
                            bsModal.show();
                        });
                    }

                    // هل ظهر في آخر ساعة؟
                    const lastShown = parseInt(localStorage.getItem(MODAL_KEY) || '0', 10);
                    const shouldShow = (Date.now() - lastShown) > MODAL_TTL;

                    if (shouldShow) {
                        setTimeout(() => {
                            bsModal.show();
                            localStorage.setItem(MODAL_KEY, Date.now().toString());
                            startTimer();
                        }, 1200);
                    }

                    function startTimer() {
                        if (isPaused) return;
                        clearInterval(timerId);
                        remaining = AUTO_CLOSE;
                        progressEl.style.width = '100%';
                        countdownEl.textContent = Math.ceil(remaining);

                        timerId = setInterval(() => {
                            remaining -= 0.1;
                            if (remaining <= 0) {
                                clearInterval(timerId);
                                bsModal.hide();
                                return;
                            }
                            countdownEl.textContent = Math.ceil(remaining);
                            progressEl.style.width = ((remaining / AUTO_CLOSE) * 100) + '%';
                        }, 100);
                    }

                    function stopTimer() { clearInterval(timerId); timerId = null; }

                    keepOpenBtn.addEventListener('click', function () {
                        isPaused = true;
                        stopTimer();
                        progressEl.style.width = '0%';
                        progressEl.style.background = '#6c757d';
                        keepOpenBtn.innerHTML = '<i class="fas fa-check-circle me-1"></i> تم إيقاف الإغلاق';
                        keepOpenBtn.disabled = true;
                        countdownEl.textContent = '∞';
                    });

                    // إيقاف المؤقت عند مرور الماوس
                    modalEl.addEventListener('mouseenter', function () {
                        if (!isPaused) clearInterval(timerId);
                    });
                    modalEl.addEventListener('mouseleave', function () {
                        if (!isPaused && remaining > 0) startTimer();
                    });
                    modalEl.addEventListener('hidden.bs.modal', function () {
                        stopTimer();
                    });
                });
            })();
        </script>

    @endif
@endcan