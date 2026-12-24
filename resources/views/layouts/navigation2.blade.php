<!-- السايدبار -->
<nav class="sidebar collapsed" id="sidebar">
    <!-- اللوجو -->
    <a class="sidebar-brand" href="{{ auth()->user()->can('Home') ? route('home') : route('dashboard') }}">
        <img src="{{ asset('/img/logoo.jpg') }}" alt="Logo">
        <span class="ms-2 fw-bold sidebar-text">{{ config('app.company_name') }}</span>
    </a>

    <!-- قوائم التنقل -->
    <ul class="sidebar-nav">
        <!-- إدارة الحضور -->
        <li class="nav-item">
            <a class="nav-link {{ Route::is('attendances.index') ? 'active' : '' }}"
                href="{{ route('attendances.index') }}">
                <i class="fas fa-calendar-check me-2"></i>
                <span class="sidebar-text">إدارة الحضور والانصراف</span>
            </a>
        </li>
        <!-- التقارير -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown {{ Route::is('payroll.index', 'reports.penalties_and_bonuses', 'general_report.index', 'settings.index') ? 'active' : '' }}"
                href="#" id="reportsDropdown" role="button" aria-expanded="false">
                <i class="fas fa-chart-line me-2"></i>
                <span class="sidebar-text">التقاريــر</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                @can('عرض المرتبات')
                        <li>
                            <a class="dropdown-item {{ Route::is('payroll.index') ? 'active' : '' }}" href="{{ route('payroll.index') }}">
                                <i class="fas fa-file-alt me-2"></i> تقرير المرتبات
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ Route::is('payroll.summary') ? 'active' : '' }}" href="{{ route('payroll.print-light') }}">
                                <i class="fas fa-print me-2"></i> طباعة المرتبات الشهرية
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ Route::is('reports.overtime.comparison') ? 'active' : '' }}" href="{{ route('reports.overtime.comparison') }}">
                                <i class="fas fa-chart-line me-2"></i> مقارنة ساعات الإضافي
                            </a>
                        </li>
                        <!--<li>-->
                        <!--    <a class="dropdown-item {{ Route::is('payroll.print-light') ? 'active' : '' }}" href="{{ route('payroll.summary') }}">-->
                        <!--        <i class="fas fa-chart-line me-2"></i> ملخص المرتبات-->
                        <!--    </a>-->
                        <!--</li>-->

                        <!--<li><a class="dropdown-item {{ Route::is('payroll.management') ? 'active' : '' }}"-->
                        <!--        href="{{ route('payroll.management') }}"><i class="fas fa-coins me-2"></i> صرف المرتبات</a></li>-->
                @endcan
                <li><a class="dropdown-item {{ Route::is('reports.penalties_and_bonuses') ? 'active' : '' }}"
                        href="{{ route('reports.penalties_and_bonuses') }}"><i class="fas fa-balance-scale me-2"></i>
                        الخصومات والمكافآت</a></li>
                <!--<li><a class="dropdown-item {{ Route::is('general_report.index') ? 'active' : '' }}"-->
                <!--        href="{{ route('general_report.index') }}"><i class="fas fa-file-alt me-2"></i> التقرير-->
                <!--        العام</a></li>-->
                @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'purchase_manager']))
                    <li><a class="dropdown-item {{ Route::is('settings.index') ? 'active' : '' }}"
                            href="{{ route('settings.index') }}"><i class="fas fa-cog me-2"></i> قواعد الجزاءات
                            والمكافآت</a></li>
                @endif
            </ul>
        </li>
        <!-- الإعدادات -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown {{ Route::is('shifts.index', 'departments.index', 'projects.index', 'employees.index', 'holidays.index') ? 'active' : '' }}"
                href="#" id="settingsDropdown" role="button" aria-expanded="false">
                <i class="fas fa-cogs me-2"></i>
                <span class="sidebar-text">الإعدادات</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="settingsDropdown">
                @can('إضافة')
                        <li><a class="dropdown-item {{ Route::is('shifts.index') ? 'active' : '' }}"
                                href="{{ route('shifts.index') }}"><i class="fas fa-clock me-2"></i> الورديات</a></li>
                        <li><a class="dropdown-item {{ Route::is('departments.index') ? 'active' : '' }}"
                                href="{{ route('departments.index') }}"><i class="fas fa-building me-2"></i> الأقسام</a></li>
                        <li><a class="dropdown-item {{ Route::is('projects.index') ? 'active' : '' }}"
                                href="{{ route('projects.index') }}"><i class="fas fa-briefcase me-2"></i> المشروعات</a></li>
                @endcan
                <li><a class="dropdown-item {{ Route::is('employees.index') ? 'active' : '' }}"
                        href="{{ route('employees.index') }}"><i class="fas fa-users-cog me-2"></i> الموظفين</a></li>
                 @can('إضافة')       
                            <li><a class="dropdown-item {{ Route::is('holidays.index') ? 'active' : '' }}"
                                    href="{{ route('holidays.index') }}"><i class="fas fa-sun me-2"></i> الأجازات الرسمية</a></li>
                            <li><a class="dropdown-item {{ Route::is('housing.index') ? 'active' : '' }}"
                                    href="{{ route('housing.index') }}"><i class="fas fa-house-user me-2"></i> إدارة سكن الشركة</a></li>
                            <li><a class="dropdown-item {{ Route::is('buses.index') ? 'active' : '' }}"
                                    href="{{ route('buses.index') }}"><i class="fas fa-solid fa-bus me-2"></i> إدارة حافلات الشركة</a></li>
                            <li><a class="dropdown-item {{ Route::is('sim-cards.index') ? 'active' : '' }}"
                                    href="{{ route('sim-cards.index') }}"><i class="fas fa-mobile me-2"></i> إدارة شفرات الشركة</a></li>
                  @endcan      
            </ul>
        </li>
        <!-- الطلبات -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown {{ Route::is('leave_requests.index', 'advances.index', 'allowances.index') ? 'active' : '' }}"
                href="#" id="orderDropdown" role="button" aria-expanded="false">
                <i class="fas fa-folder-open me-2"></i>
                <span class="sidebar-text">الطلبات</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="orderDropdown">
                 @can('إضافة')
                    <li><a class="dropdown-item {{ Route::is('leave_requests.index') ? 'active' : '' }}"
                            href="{{ route('leave_requests.index') }}"><i class="fas fa-umbrella-beach me-2"></i> طلبات
                            الأجازات</a></li>
                    <li><a class="dropdown-item {{ Route::is('advances.index') ? 'active' : '' }}"
                            href="{{ route('advances.index') }}"><i class="fas fa-money-bill-wave me-2"></i> طلبات
                            السلف</a></li>
                    <li><a class="dropdown-item {{ Route::is('allowances.index') ? 'active' : '' }}"
                            href="{{ route('allowances.index') }}"><i class="fas fa-money-check-alt me-2"></i> العلاوات
                            والمكافئات</a></li>
                           
                    <li><a class="dropdown-item {{ Route::is('leave_passes.index') ? 'active' : '' }}"
                            href="{{ route('leave_passes.index') }}"><i class="fas fa-money-check-alt me-2"></i> إصدار إذن انصراف
                            </a></li>
                    <li><a class="dropdown-item {{ Route::is('absence_passes.index') ? 'active' : '' }}"
                            href="{{ route('absence_passes.index') }}"><i class="fas fa-money-check-alt me-2"></i> إصدار إذن غياب
                            </a></li>
                @endcan
            </ul>
        </li>
        @can('Home')
        <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle click-only-dropdown 
       {{ Route::is('vehicles.*', 'vehicle-assignments.*') ? 'active' : '' }}"
       href="#" id="vehicleDropdown" role="button" aria-expanded="false">
        <i class="fas fa-car me-2"></i>
        <span class="sidebar-text">إدارة السيارات</span>
    </a>

    <ul class="dropdown-menu" aria-labelledby="vehicleDropdown">
        <!-- السيارات المسجلة -->
        <li>
            <a class="dropdown-item {{ Route::is('board-members.index') ? 'active' : '' }}" 
               href="{{ route('board-members.index') }}">
                <i class="fas fa-users-cog me-2"></i> إدارة المدراء
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ Route::is('sites.index') ? 'active' : '' }}" 
               href="{{ route('sites.index') }}">
                <i class="fas fa-map-marked-alt me-2"></i> إدارة المواقع
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ Route::is('vehicles.index') ? 'active' : '' }}" 
               href="{{ route('vehicles.index') }}">
                <i class="fas fa-shuttle-van me-2"></i> السيارات المسجلة
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ Route::is('maintenance.reports.index') ? 'active' : '' }}" 
               href="{{ route('maintenance.reports.index') }}">
                <i class="fas fa-chart-bar me-2"></i> تقرير الصيانة
            </a>
        </li>
      
        <!-- تخصيص سيارة -->
        <li>
            <a class="dropdown-item {{ Route::is('vehicle-assignments.create') ? 'active' : '' }}" 
               href="{{ route('vehicle-assignments.create') }}">
                <i class="fas fa-user-tag me-2"></i> تخصيص سيارة
            </a>
        </li>

        <!-- السيارات المخصصة حاليًا -->
        <li>
            <a class="dropdown-item {{ Route::is('vehicle-assignments.index') ? 'active' : '' }}" 
               href="{{ route('vehicle-assignments.index') }}">
                <i class="fas fa-clipboard-list me-2"></i> السيارات المخصصة
            </a>
        </li>

                
               
            </ul>
        </li>
        
        @endcan
        <!-- تغيير اللغة -->
        @can('منظومة')
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="languageDropdown" role="button"
                    aria-expanded="false">
                    @if (app()->getLocale() === 'ar')
                        <i class="fas fa-flag text-success me-2"></i>
                        <span class="sidebar-text">ع</span>
                    @else
                        <i class="fas fa-flag-usa text-primary me-2"></i>
                        <span class="sidebar-text">En</span>
                    @endif
                </a>
                <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                    <li><a class="dropdown-item {{ app()->getLocale() === 'ar' ? 'active' : '' }}"
                            href="{{ route('change.language', ['lang' => 'ar']) }}"><i
                                class="fas fa-flag text-success me-2"></i> العربية</a></li>
                    <li><a class="dropdown-item {{ app()->getLocale() === 'en' ? 'active' : '' }}"
                            href="{{ route('change.language', ['lang' => 'en']) }}"><i
                                class="fas fa-flag-usa text-primary me-2"></i> English</a></li>
                </ul>
            </li>
        @endcan
        <!-- قائمة المستخدم -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="navbarDropdown" role="button"
                aria-expanded="false">
                <i class="fas fa-user-circle me-2"></i>
                <span class="sidebar-text">{{ Auth::user()->name }}</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item {{ Route::is('profile.edit') ? 'active' : '' }}"
                        href="{{ route('profile.edit') }}"><i class="fas fa-user-edit me-2"></i>
                        {{ __('الملف الشخصي') }}</a></li>
                @can('منظومة')
                    <li><a class="dropdown-item {{ Route::is('permissions.index') ? 'active' : '' }}"
                            href="{{ route('permissions.index') }}"><i class="fas fa-key me-2"></i>
                            {{ __('الصلاحيات') }}</a></li>
                    <li><a class="dropdown-item {{ Route::is('register') ? 'active' : '' }}"
                            href="{{ route('register') }}"><i class="fas fa-user-plus me-2"></i>
                            {{ __('إضافة مستخدم') }}</a></li>
                @endcan
                @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'purchase_manager']))
                    <li><a class="dropdown-item {{ Route::is('users.index') ? 'active' : '' }}"
                            href="{{ route('users.index') }}"><i class="fas fa-users me-2"></i>
                            {{ __('إدارة المستخدمين') }}</a></li>
                    <li>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>
                        {{ __('تسجيل الخروج') }}</button>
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

<style>
    /* تنسيق السايدبار */
    .sidebar {
        position: fixed;
        top: 0;
        right: 0;
        height: 100vh;
        width: 240px;
        background: linear-gradient(180deg, #1e3c72, #010101);
        color: #fff;
        transition: width 0.3s ease;
        z-index: 999;
        overflow-y: auto;
        box-shadow: -2px 0 8px rgba(0, 0, 0, 0.15);
        font-family: 'Tajawal', 'Noto Sans Arabic', sans-serif;
    }

    .sidebar.collapsed {
        width: 60px;
    }

    .sidebar.collapsed .sidebar-text,
    .sidebar.collapsed .dropdown-toggle::after,
    .sidebar.collapsed .sidebar-brand span {
        display: none;
    }

    .sidebar.collapsed .nav-link {
        justify-content: center;
        align-items: center;
        padding: 12px;
    }

    /* تنسيق اللوجو */
    .sidebar-brand {
        display: flex;
        align-items: center;
        padding: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-brand img {
        height: 40px;
        width: auto;
    }

    .sidebar.collapsed .sidebar-brand img {
        height: 20px;
        width: auto;
    }

    /* تنسيق القوائم */
    .sidebar-nav {
        padding: 10px;
    }

    .sidebar-nav .nav-link {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        color: #fff;
        border-radius: 8px;
        margin-bottom: 4px;
        transition: all 0.2s ease;
        font-size: 15px;
        font-family: 'Tajawal', 'Noto Sans Arabic', sans-serif;
    }

    .sidebar-nav .nav-link:hover,
    .sidebar-nav .nav-link.active {
        background-color: #3d88d7;
        color: #ffffff;
        font-weight: 500;
        transform: scale(1.05);
    }

    .sidebar-nav .nav-link:hover i,
    .sidebar-nav .nav-link.active i {
        color: #0b3d91;
        transform: scale(1.1);
    }

    /* تنسيق القوائم المنسدلة */
    .sidebar-nav .dropdown-menu {
        position: static !important;
        width: 100%;
        background: #0c0660;
        border: none;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        margin-top: 0;
        padding: 0;
        margin: 0;
        transform: none !important;
        top: auto !important;
        left: auto !important;
        display: none;
        border-radius: 3px;
    }

    .sidebar-nav .dropdown-menu.show {
        display: block;
    }

    .sidebar-nav .dropdown-item {
        padding: 8px 20px;
        color: #fffefe;
        font-size: 15px;
        transition: all 0.2s ease;
        font-family: 'Tajawal', 'Noto Sans Arabic', sans-serif;

    }

    .sidebar-nav .dropdown-item:hover {
        padding-right: 25px;
        background-color: #06189e;
        color: #fff;
        transform: scale(1.02);
        font-weight: bold;
    }

    /* زر التبديل */
    .sidebar-toggle {
        position: fixed;
        top: 15px;
        right: 265px;
        z-index: 1010;
        background: #1e3c72;
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: right 0.3s ease;
    }

    .sidebar-toggle.collapsed {
        right: 70px;
    }

    /* تعطيل القوائم المنسدلة عند الإغلاق */
    .sidebar.collapsed .dropdown-toggle {
        pointer-events: none;
    }

    /* التصميم المتجاوب */
    @media (max-width: 768px) {
        .sidebar {
            width: 240px;
            transform: translateX(100%);
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .sidebar-toggle {
            right: 15px;
        }

        .sidebar-toggle.collapsed {
            right: 15px;
        }
    }

    /* إزاحة المحتوى عند فتح السايدبار */
    .container {
        width: 100%;
        transition: transform 0.3s ease;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const mainContainer = document.getElementById('container');

        // تعيين السايدبار مغلقًا بشكل افتراضي
        sidebar.classList.add('collapsed');
        toggleBtn.classList.add('collapsed');
        mainContainer.style.marginRight = '10px';
        localStorage.setItem('sidebarCollapsed', true);

        // تبديل حالة السايدبار
        toggleBtn.addEventListener('click', function() {
            const isNowCollapsed = !sidebar.classList.contains('collapsed');
            sidebar.classList.toggle('collapsed');
            toggleBtn.classList.toggle('collapsed');
            mainContainer.style.marginRight = isNowCollapsed ? '10px' : '120px';
            localStorage.setItem('sidebarCollapsed', isNowCollapsed);
        });

        // إدارة القوائم المنسدلة
        const dropdownToggles = document.querySelectorAll('.click-only-dropdown');
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const dropdownMenu = toggle.nextElementSibling;
                const isOpen = dropdownMenu.classList.contains('show');

                // إغلاق جميع القوائم المفتوحة أولاً
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    if (menu !== dropdownMenu) menu.classList.remove('show');
                });

                // فتح/إغلاق القائمة الحالية
                if (!isOpen) {
                    dropdownMenu.classList.add('show');
                } else {
                    dropdownMenu.classList.remove('show');
                }
            });
        });

        // إغلاق القوائم عند النقر خارجها
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                });
            }
        });

        // إخفاء السايدبار عند النقر خارجه بعد 3 ثوانٍ
        let collapseTimeout;
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.sidebar') && !e.target.closest('.sidebar-toggle') && !sidebar
                .classList.contains('collapsed')) {
                clearTimeout(collapseTimeout);
                collapseTimeout = setTimeout(() => {
                    sidebar.classList.add('collapsed');
                    toggleBtn.classList.add('collapsed');
                    mainContainer.style.marginRight = '10px';
                    localStorage.setItem('sidebarCollapsed', true);
                }, 3000);
            }
        });
    });
</script>
