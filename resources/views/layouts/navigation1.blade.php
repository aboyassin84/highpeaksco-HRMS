<!-- السايدبار -->
<nav class="sidebar collapsed" id="sidebar" data-auto-collapse="true">
    <!-- الشعار -->
    <a class="sidebar-brand" href="{{ auth()->user()->can('Home') ? route('home') : route('dashboard') }}">
        <img src="{{ asset('/img/color_logoo.jpg') }}" alt="Logo">
        <span class="ms-2 fw-bold sidebar-text">{{ config('app.company_name') }}</span>
    </a>

    <!-- القوائم -->
    <ul class="sidebar-nav">
        <!-- 🏠 الرئيسية -->
        <li class="nav-item">
            <a class="nav-link {{ Route::is('attendances.index') ? 'active' : '' }}" href="{{ route('attendances.index') }}">
                <i class="fas fa-calendar-check me-2"></i>
                <span class="sidebar-text">الحضور والانصراف</span>
            </a>
        </li>

        <!-- 👥 الموارد البشرية -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown 
               {{ Route::is('employees.*', 'departments.*', 'projects.*', 'holidays.*', 'housing.*', 'buses.*', 'sim-cards.*') ? 'active' : '' }}"
               href="#" id="hrDropdown" role="button" aria-expanded="false">
                <i class="fas fa-users me-2"></i>
                <span class="sidebar-text">الموارد البشرية</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="hrDropdown">
                <li><a class="dropdown-item {{ Route::is('employees.index') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                    <i class="fas fa-user-tie me-2"></i> الموظفون
                </a></li>
            @can('View') 
                <li><a class="dropdown-item {{ Route::is('departments.index') ? 'active' : '' }}" href="{{ route('departments.index') }}">
                    <i class="fas fa-building me-2"></i> الأقسام
                </a></li>
                <li><a class="dropdown-item {{ Route::is('projects.index') ? 'active' : '' }}" href="{{ route('projects.index') }}">
                    <i class="fas fa-briefcase me-2"></i> المشروعات
                </a></li>
                <li><a class="dropdown-item {{ Route::is('shifts.index') ? 'active' : '' }}" href="{{ route('shifts.index') }}">
                    <i class="fas fa-clock me-2"></i> الورديات
                </a></li>
                <li><a class="dropdown-item {{ Route::is('holidays.index') ? 'active' : '' }}" href="{{ route('holidays.index') }}">
                    <i class="fas fa-sun me-2"></i> الأجازات الرسمية
                </a></li>
                <li><a class="dropdown-item {{ Route::is('housing.index') ? 'active' : '' }}" href="{{ route('housing.index') }}">
                    <i class="fas fa-house-user me-2"></i> سكن الشركة
                </a></li>
                <li><a class="dropdown-item {{ Route::is('buses.index') ? 'active' : '' }}" href="{{ route('buses.index') }}">
                    <i class="fas fa-bus me-2"></i> حافلات الشركة
                </a></li>
                <li><a class="dropdown-item {{ Route::is('sim-cards.index') ? 'active' : '' }}" href="{{ route('sim-cards.index') }}">
                    <i class="fas fa-sim-card me-2"></i> شفرات الموبايل
                </a></li>
            @endcan
            </ul>
        </li>
    @can('View') 
        <!-- 📝 الطلبات -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown 
               {{ Route::is('leave_requests.*', 'advances.*', 'allowances.*', 'leave_passes.*', 'absence_passes.*') ? 'active' : '' }}"
               href="#" id="requestsDropdown" role="button" aria-expanded="false">
                <i class="fas fa-file-signature me-2"></i>
                <span class="sidebar-text">الطلبات</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="requestsDropdown">
                <li><a class="dropdown-item {{ Route::is('leave_requests.index') ? 'active' : '' }}" href="{{ route('leave_requests.index') }}">
                    <i class="fas fa-umbrella-beach me-2"></i> طلبات الأجازات
                </a></li>
                <li><a class="dropdown-item {{ Route::is('advances.index') ? 'active' : '' }}" href="{{ route('advances.index') }}">
                    <i class="fas fa-money-bill-wave me-2"></i> طلبات السلف
                </a></li>
                <li><a class="dropdown-item {{ Route::is('allowances.index') ? 'active' : '' }}" href="{{ route('allowances.index') }}">
                    <i class="fas fa-gift me-2"></i> العلاوات والمكافآت
                </a></li>
                @can('إضافة')
                    <li><a class="dropdown-item {{ Route::is('leave_passes.index') ? 'active' : '' }}" href="{{ route('leave_passes.index') }}">
                        <i class="fas fa-running me-2"></i> إذن انصراف
                    </a></li>
                    <li><a class="dropdown-item {{ Route::is('absence_passes.index') ? 'active' : '' }}" href="{{ route('absence_passes.index') }}">
                        <i class="fas fa-user-times me-2"></i> إذن غياب
                    </a></li>
                @endcan
            </ul>
        </li>
    @endcan
        <!-- 💰 الحسابات والمرتبات -->
        @can('عرض المرتبات')
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown 
               {{ Route::is('payroll.*', 'reports.penalties_and_bonuses', 'reports.overtime.comparison', 'settings.index') ? 'active' : '' }}"
               href="#" id="payrollDropdown" role="button" aria-expanded="false">
                <i class="fas fa-coins me-2"></i>
                <span class="sidebar-text">الحسابات والمرتبات</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="payrollDropdown">
                <li><a class="dropdown-item {{ Route::is('payroll.index') ? 'active' : '' }}" href="{{ route('payroll.index') }}">
                    <i class="fas fa-file-invoice-dollar me-2"></i> تقرير المرتبات
                </a></li>
                <li><a class="dropdown-item {{ Route::is('payroll.print-light') ? 'active' : '' }}" href="{{ route('payroll.print-light') }}">
                    <i class="fas fa-print me-2"></i> طباعة المرتبات
                </a></li>
                <li><a class="dropdown-item {{ Route::is('reports.overtime.comparison') ? 'active' : '' }}" href="{{ route('reports.overtime.comparison') }}">
                    <i class="fas fa-chart-bar me-2"></i> مقارنة الإضافي
                </a></li>
                <li><a class="dropdown-item {{ Route::is('reports.penalties_and_bonuses') ? 'active' : '' }}" href="{{ route('reports.penalties_and_bonuses') }}">
                    <i class="fas fa-balance-scale me-2"></i> الخصومات والمكافآت
                </a></li>
                @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'purchase_manager']))
                    <li><a class="dropdown-item {{ Route::is('settings.index') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                        <i class="fas fa-cog me-2"></i> قواعد الجزاءات
                    </a></li>
                @endif
            </ul>
        </li>
        @endcan

        <!-- 🚗 الخدمات الإدارية -->
        @can('Home')
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown 
               {{ Route::is('vehicles.*', 'vehicle-assignments.*', 'maintenance.reports.*', 'board-members.*', 'sites.*') ? 'active' : '' }}"
               href="#" id="servicesDropdown" role="button" aria-expanded="false">
                <i class="fas fa-tools me-2"></i>
                <span class="sidebar-text">الخدمات الإدارية</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                <li><a class="dropdown-item {{ Route::is('vehicles.index') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">
                    <i class="fas fa-car me-2"></i> السيارات المسجلة
                </a></li>
                <li><a class="dropdown-item {{ Route::is('vehicle-assignments.create') ? 'active' : '' }}" href="{{ route('vehicle-assignments.create') }}">
                    <i class="fas fa-key me-2"></i> تخصيص سيارة
                </a></li>
                <li><a class="dropdown-item {{ Route::is('vehicle-assignments.index') ? 'active' : '' }}" href="{{ route('vehicle-assignments.index') }}">
                    <i class="fas fa-list-check me-2"></i> السيارات المخصصة
                </a></li>
                <li><a class="dropdown-item {{ Route::is('maintenance.reports.index') ? 'active' : '' }}" href="{{ route('maintenance.reports.index') }}">
                    <i class="fas fa-wrench me-2"></i> تقرير الصيانة
                </a></li>
                <li><a class="dropdown-item {{ Route::is('board-members.index') ? 'active' : '' }}" href="{{ route('board-members.index') }}">
                    <i class="fas fa-user-shield me-2"></i> المدراء
                </a></li>
                <li><a class="dropdown-item {{ Route::is('sites.index') ? 'active' : '' }}" href="{{ route('sites.index') }}">
                    <i class="fas fa-map-marker-alt me-2"></i> المواقع
                </a></li>
            </ul>
        </li>
        @endcan

        <!-- ⚙️ النظام -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="systemDropdown" role="button" aria-expanded="false">
                <i class="fas fa-cog me-2"></i>
                <span class="sidebar-text">النظام</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="systemDropdown">
                <li><a class="dropdown-item {{ Route::is('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <i class="fas fa-user-edit me-2"></i> الملف الشخصي
                </a></li>

                @can('منظومة')
                    <li><a class="dropdown-item {{ Route::is('users.index') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <i class="fas fa-users-cog me-2"></i> إدارة المستخدمين
                    </a></li>
                    <li><a class="dropdown-item {{ Route::is('permissions.index') ? 'active' : '' }}" href="{{ route('permissions.index') }}">
                        <i class="fas fa-key me-2"></i> الصلاحيات
                    </a></li>
                    <li><a class="dropdown-item {{ Route::is('register') ? 'active' : '' }}" href="{{ route('register') }}">
                        <i class="fas fa-user-plus me-2"></i> إضافة مستخدم
                    </a></li>
                @endcan
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>

<!-- زر التبديل -->
<button class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</button>

<!-- التنسيقات -->
<style>
    /* ... نفس التنسيقات السابقة دون تغيير ... */
    /* السايدبار العام */
    .sidebar {
        position: fixed;
        top: 0;
        right: 0;
        height: 100vh;
        width: 250px;
        background: linear-gradient(180deg, #0d3b66, #1e3a8a);
        color: #fff;
        transition: width 0.3s ease;
        z-index: 1040;
        overflow-y: auto;
        box-shadow: -3px 0 12px rgba(0, 0, 0, 0.18);
        font-family: 'Cairo', 'Tajawal', sans-serif;
    }

    .sidebar.collapsed {
        width: 72px;
    }

    .sidebar.collapsed .sidebar-text,
    .sidebar.collapsed .dropdown-toggle::after,
    .sidebar.collapsed .sidebar-brand span {
        display: none;
    }

    .sidebar.collapsed .nav-link {
        justify-content: center;
        padding: 12px;
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-brand img {
        height: 42px;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .sidebar-nav {
        list-style: none;
        padding: 10px 0;
        margin: 0;
    }

    .nav-item {
        margin-bottom: 4px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 18px;
        color: #e2e8f0;
        text-decoration: none;
        border-radius: 8px;
        font-size: 16px;
        transition: all 0.25s ease;
        position: relative;
    }

    .nav-link:hover,
    .nav-link.active {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        transform: translateX(-4px);
    }

    .nav-link:hover i,
    .nav-link.active i {
        color: #ffd166;
    }

    /* القوائم المنسدلة */
    .dropdown-menu {
        position: static !important;
        background: #0f294d;
        border: none;
        box-shadow: inset 0 2px 6px rgba(0,0,0,0.2);
        border-radius: 0 0 8px 8px;
        margin: 0;
        padding: 6px 0;
        display: none;
    }

    .dropdown-menu.show {
        display: block;
        animation: slideDown 0.25s ease;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dropdown-item {
        padding: 10px 20px 10px 48px !important;
        color: #cbd5e1;
        font-size: 15px;
        position: relative;
        transition: all 0.2s;
    }

    .dropdown-item i {
        position: absolute;
        left: 20px;
        font-size: 15px;
        color: #94a3b8;
    }

    .dropdown-item:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
        padding-left: 52px !important;
    }

    .dropdown-item.active,
    .dropdown-item:hover {
        color: #ffd166;
    }

    .dropdown-item:hover i {
        color: #ffd166;
        transform: scale(1.1);
    }

    /* زر التبديل */
    .sidebar-toggle {
        position: fixed;
        top: 16px;
        right: 265px; /* افتراضي */
        z-index: 1050;
        background: #0d3b66;
        color: white;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        transition: right 0.3s ease, transform 0.2s;
    }

    .sidebar-toggle.collapsed {
        right: 82px;
    }

    .sidebar-toggle:hover {
        transform: rotate(90deg);
        background: #1e40af;
    }

    .sidebar.animating,
    .sidebar.animating ~ .sidebar-toggle {
        pointer-events: none;
    }

    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(100%);
        }
        .sidebar.active {
            transform: translateX(0);
        }
        .sidebar-toggle {
            right: 20px;
        }
        .sidebar-toggle.collapsed {
            right: 20px;
        }
    }

    .sidebar-nav > .nav-item:first-child .nav-link { border-right: 3px solid #ffd166; }
</style>

<!-- JavaScript المُحدّث (مع دعم الإغلاق التلقائي) -->
<script>
    // ✅ تطبيق الحالة فورًا (حتى قبل DOMContentLoaded) — لمنع وميض الزر
    (function() {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        if (sidebar && toggleBtn) {
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                // نطبّق الكلاسات يدويًا قبل تحميل الصفحة بالكامل
                sidebar.classList.add('collapsed');
                toggleBtn.classList.add('collapsed');
                // نضبط right يدويًا لتجنب الوميض
                toggleBtn.style.right = '82px';
            }
        }
    })();

    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        let autoCollapseTimer = null;

        // إزالة inline style بعد التحميل (لإعادة التحكم لـ CSS)
        if (toggleBtn) {
            toggleBtn.style.right = '';
        }

        // دالة التبديل
        function toggleSidebar() {
            const willCollapse = !sidebar.classList.contains('collapsed');

            sidebar.classList.add('animating');
            toggleBtn.classList.add('animating');

            const onTransitionEnd = () => {
                sidebar.classList.remove('animating');
                toggleBtn.classList.remove('animating');
                sidebar.removeEventListener('transitionend', onTransitionEnd);
            };
            sidebar.addEventListener('transitionend', onTransitionEnd);

            sidebar.classList.toggle('collapsed', willCollapse);
            toggleBtn.classList.toggle('collapsed', willCollapse);

            localStorage.setItem('sidebarCollapsed', willCollapse);

            // عند الفتح: إلغاء المؤقت التلقائي
            if (!willCollapse) {
                resetAutoCollapse();
            }
        }

        // إغلاق تلقائي بعد فترة (إذا مكّن)
        function scheduleAutoCollapse() {
            const autoCollapseEnabled = sidebar.getAttribute('data-auto-collapse') !== 'false';
            if (!autoCollapseEnabled || sidebar.classList.contains('collapsed')) return;

            resetAutoCollapse(); // إلغاء المؤقت السابق أولًا
            autoCollapseTimer = setTimeout(() => {
                if (!sidebar.classList.contains('collapsed')) {
                    toggleSidebar(); // إغلاق تلقائي
                }
            }, 2000); // ثانيتان
        }

        function resetAutoCollapse() {
            if (autoCollapseTimer) {
                clearTimeout(autoCollapseTimer);
                autoCollapseTimer = null;
            }
        }

        // ربط الزر
        if (toggleBtn) {
            toggleBtn.addEventListener('click', toggleSidebar);
        }

        // القوائم المنسدلة
        document.querySelectorAll('.click-only-dropdown').forEach(toggle => {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                resetAutoCollapse(); // تأجيل الإغلاق عند التفاعل
                const menu = this.nextElementSibling;
                const isOpen = menu.classList.contains('show');

                document.querySelectorAll('.dropdown-menu.show').forEach(m => {
                    if (m !== menu) m.classList.remove('show');
                });

                menu.classList.toggle('show', !isOpen);
            });
        });

        // عند النقر خارج السايدبار: جدولة الإغلاق التلقائي
        document.addEventListener('click', function (e) {
            const isInside = e.target.closest('.sidebar') || e.target.closest('.sidebar-toggle');
            if (!isInside) {
                // أولاً: إغلاق القوائم المنسدلة
                document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
                // ثانيًا: جدولة إغلاق السايدبار كاملاً
                scheduleAutoCollapse();
            } else {
                // عند النقر داخل السايدبار: تأجيل الإغلاق
                resetAutoCollapse();
            }
        });

        // منع الإغلاق التلقائي عند التمرير أو التركيز داخل السايدبار
        if (sidebar) {
            sidebar.addEventListener('mouseenter', resetAutoCollapse);
            sidebar.addEventListener('mouseleave', scheduleAutoCollapse);
        }
    });
</script>