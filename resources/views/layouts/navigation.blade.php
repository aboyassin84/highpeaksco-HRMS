<!-- السايدبار -->
<nav class="sidebar collapsed" id="sidebar" data-auto-collapse="true">
    <!-- الشعار -->
    <a class="sidebar-brand" href="{{ auth()->user()->can('Home') ? route('home') : route('dashboard') }}" style="text-decoration: none;">
        <span class="brand-logo-wrap">
            <img src="{{ asset('/img/color_logoo.jpg') }}" alt="Logo">
        </span>
        <span class="ms-2 fw-bold sidebar-text brand-name-animated">{{ config('app.company_name') }}</span>
    </a>

    <!-- القوائم -->
    <ul class="sidebar-nav">
        <!-- 🏠 الرئيسية -->
        @can('الحضور و الانصراف')
            <li class="nav-item">
                <a class="nav-link {{ Route::is('attendances.index') ? 'active' : '' }}" href="{{ route('attendances.index') }}">
                    <i class="fas fa-fingerprint me-2" style="color:#38bdf8;"></i>
                    <span class="sidebar-text">الحضور والانصراف</span>
                </a>
            </li>
        @endcan
        @can('تسجيل الحضور الجماعي')
            <li class="nav-item">
                <a class="nav-link {{ Route::is('attendance.regular') ? 'active' : '' }}" href="{{ route('attendance.regular') }}">
                    <i class="fas fa-users me-2" style="color:#34d399;"></i>
                    <span class="sidebar-text">تسجيل الحضور الجماعي</span>
                </a>
            </li>
        @endcan
        @can('الحضور فقط')
            <li class="nav-item">
                <a class="nav-link {{ Route::is('attendance.check_in_only') ? 'active' : '' }}" href="{{ route('attendance.check_in_only') }}">
                    <i class="fas fa-sign-in-alt me-2" style="color:#38bdf8;"></i>
                    <span class="sidebar-text">الحضور فقط</span>
                </a>
            </li>
        @endcan
        @can('الانصراف فقط')
            <li class="nav-item">
                <a class="nav-link {{ Route::is('attendance.check_out_only') ? 'active' : '' }}" href="{{ route('attendance.check_out_only') }}">
                    <i class="fas fa-sign-out-alt me-2" style="color:#fbbf24;"></i>
                    <span class="sidebar-text">الانصراف فقط</span>
                </a>
            </li>
        @endcan
        @can('تقويم استكمال الحضور')
            <li class="nav-item">
                <a class="nav-link {{ Route::is('attendance.calendar') ? 'active' : '' }}" href="{{ route('attendance.calendar') }}">
                    <i class="fas fa-calendar-days me-2" style="color:#c9a84c;"></i>
                    <span class="sidebar-text">تقويم استكمال الحضور</span>
                </a>
            </li>
        @endcan
        @canany(['ملاحظات', 'إدارة الملاحظات'])
            @php
                $taskNotesPending = 0;
                if (\Illuminate\Support\Facades\Schema::hasTable('task_notes')) {
                    $taskNotesPending = \App\Models\TaskNote::query()
                        ->where('assigned_to', auth()->id())
                        ->whereNull('executed_at')
                        ->count();
                }
            @endphp
            <li class="nav-item">
                <a class="nav-link {{ Route::is('task-notes.*') ? 'active' : '' }}" href="{{ route('task-notes.index') }}" style="position:relative">
                    <i class="fas fa-sticky-note me-2" style="color:#fbbf24;"></i>
                    <span class="sidebar-text">ملاحظات</span>
                    @if($taskNotesPending > 0)
                        <span class="tn-nav-count">{{ $taskNotesPending > 99 ? '99+' : $taskNotesPending }}</span>
                    @endif
                </a>
            </li>
        @endcanany
        @can('إدارة المذكرات')
            <li class="nav-item">
                <a class="nav-link {{ Route::is('memos.index') ? 'active' : '' }}" href="{{ route('memos.index') }}">
                    <i class="fas fa-clipboard-list me-2" style="color:#c4b5fd;"></i>
                    <span class="sidebar-text">إدارة المذكرات</span>
                </a>
            </li>
        @endcan
        @can('تنبيهات الحركة اليومية')
            <li class="nav-item">
                <a class="nav-link {{ Route::is('daily-movement-alerts.index') ? 'active' : '' }}" href="{{ route('daily-movement-alerts.index') }}">
                    <i class="fas fa-truck-fast me-2" style="color:#fbbf24;"></i>
                    <span class="sidebar-text">تنبيهات الحركة اليومية</span>
                </a>
            </li>
        @endcan

        <!-- 👥 الموارد البشرية -->
        @can('الموارد البشرية')
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle click-only-dropdown 
                   {{ ((Route::is('employees.*') && !Route::is('employees.overtime-report')) || Route::is('employee-dossier.*', 'employee-changes.*', 'departments.*', 'org-chart.*', 'job_titles.*', 'reports.job-title-manpower', 'emergency-contacts.*', 'projects.*', 'holidays.*', 'shifts.*', 'contracts.*', 'monthly.recruitment', 'custody.*', 'mission-days.*')) ? 'active' : '' }}"
                   href="#" id="hrDropdown" role="button" aria-expanded="false">
                    <i class="fas fa-users-gear me-2" style="color:#93c5fd;"></i>
                    <span class="sidebar-text">الموارد البشرية</span>
                </a>

                <ul class="dropdown-menu" aria-labelledby="hrDropdown">
                    @can('الموظفون')
                        <li><a class="dropdown-item {{ Route::is('employees.index') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                            <i class="fas fa-id-badge me-2" style="color:#38bdf8;"></i> الموظفون
                        </a></li>
                        @endcan
                        @can('ملف الموظف الشامل')
                        <li><a class="dropdown-item {{ Route::is('employee-dossier.*') ? 'active' : '' }}" href="{{ route('employee-dossier.index') }}">
                            <i class="fas fa-folder-open me-2" style="color:#a78bfa;"></i> ملف الموظف الشامل
                        </a></li>
                    @endcan

                    @can('التغييرات الوظيفية')
                        <li><a class="dropdown-item {{ Route::is('employee-changes.index') ? 'active' : '' }}" href="{{ route('employee-changes.index') }}">
                            <i class="fas fa-arrows-rotate me-2" style="color:#f59e0b;"></i> التغييرات الوظيفية
                        </a></li>
                    @endcan

                    @can('الأقسام')
                        <li><a class="dropdown-item {{ Route::is('departments.index') ? 'active' : '' }}" href="{{ route('departments.index') }}">
                            <i class="fas fa-sitemap me-2" style="color:#94a3b8;"></i> الأقسام
                        </a></li>
                    @endcan
                    @can('الهيكل الوظيفي')
                        <li><a class="dropdown-item {{ Route::is('org-chart.*') ? 'active' : '' }}" href="{{ route('org-chart.index') }}">
                            <i class="fas fa-network-wired me-2" style="color:#d4a856;"></i> الهيكل الوظيفي
                        </a></li>
                    @endcan
                    @can('المسميات الوظيفية')
                        <li><a class="dropdown-item {{ Route::is('job_titles.index') ? 'active' : '' }}" href="{{ route('job_titles.index') }}">
                            <i class="fas fa-id-card me-2" style="color:#67e8f9;"></i> المسميات الوظيفية
                        </a></li>
                    @endcan
                    @can('تقرير الوظائف')
                        <li><a class="dropdown-item {{ Route::is('reports.job-title-manpower') ? 'active' : '' }}" href="{{ route('reports.job-title-manpower') }}">
                            <i class="fas fa-diagram-project me-2" style="color:#34d399;"></i> تقرير الوظائف
                        </a></li>
                    @endcan
                    @can('بيانات الطوارئ')
                        <li><a class="dropdown-item {{ Route::is('emergency-contacts.index') ? 'active' : '' }}" href="{{ route('emergency-contacts.index') }}">
                            <i class="fas fa-kit-medical me-2" style="color:#f87171;"></i> بيانات الطوارئ
                        </a></li>
                    @endcan

                    @can('المشروعات')
                        <li><a class="dropdown-item {{ Route::is('projects.index') ? 'active' : '' }}" href="{{ route('projects.index') }}">
                            <i class="fas fa-helmet-safety me-2" style="color:#fb923c;"></i> المشروعات
                        </a></li>
                    @endcan

                    @can('الورديات')
                        <li><a class="dropdown-item {{ Route::is('shifts.index') ? 'active' : '' }}" href="{{ route('shifts.index') }}">
                            <i class="fas fa-business-time me-2" style="color:#22d3ee;"></i> الورديات
                        </a></li>
                    @endcan

                    @can('الأجازات الرسمية')
                        <li><a class="dropdown-item {{ Route::is('holidays.index') ? 'active' : '' }}" href="{{ route('holidays.index') }}">
                            <i class="fas fa-umbrella-beach me-2" style="color:#facc15;"></i> الأجازات الرسمية
                        </a></li>
                    @endcan

                    @can('عقود العمل')
                        <li><a class="dropdown-item {{ Route::is('contracts.manage') ? 'active' : '' }}" href="{{ route('contracts.manage') }}">
                            <i class="fas fa-file-signature me-2" style="color:#818cf8;"></i> إدارة العقود
                        </a></li>
                    @endcan
                    @can('إدارة تحت التدريب')
                        <li><a class="dropdown-item {{ Route::is('monthly.recruitment') ? 'active' : '' }}" href="{{ route('monthly.recruitment') }}">
                            <i class="fas fa-user-graduate me-2" style="color:#2dd4bf;"></i> إدارة تحت التدريب
                        </a></li>
                    @endcan

                    @can('إدارة العهد')
                        <li><a class="dropdown-item {{ Route::is('custody.index') ? 'active' : '' }}" href="{{ route('custody.index') }}">
                            <i class="fas fa-handshake me-2" style="color:#38bdf8;"></i> إدارة العهد
                        </a></li>
                    @endcan

                    @can('مهمة بالخارج')
                        <li><a class="dropdown-item {{ Route::is('mission-days.index') ? 'active' : '' }}" href="{{ route('mission-days.index') }}">
                            <i class="fas fa-plane-departure me-2" style="color:#c084fc;"></i> مهمة بالخارج
                        </a></li>
                    @endcan

                    @can('تقرير النواقص')
                        <li><a class="dropdown-item {{ Route::is('employees.missing-data-report') ? 'active' : '' }}" href="{{ route('employees.missing-data-report') }}">
                            <i class="fas fa-folder-open me-2" style="color:#fb7185;"></i> تقرير نواقص ملفات الموظفين
                        </a></li>
                    @endcan

                    @can('تقرير التزام الموظف')
                        <li><a class="dropdown-item {{ Route::is('employees.commitment-report') ? 'active' : '' }}" href="{{ route('employees.commitment-report') }}">
                            <i class="fas fa-user-check me-2" style="color:#34d399;"></i> تقرير التزام الموظف
                        </a></li>
                    @endcan
                </ul>
            </li>
        @endcan

        <!-- 📋 التوظيف والمتابعة -->
        @can('التوظيف والمتابعة')
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle click-only-dropdown
                   {{ Route::is('job-applications.*', 'performance.*', 'candidates.*', 'attendance.monthly_report', 'attendances.performance-report', 'employees.overtime-report', 'daily-overtime.index', 'attendance.anomalies', 'attendance.recalculate.full-month') ? 'active' : '' }}"
                   href="#" id="recruitmentFollowupDropdown" role="button" aria-expanded="false">
                    <i class="fas fa-user-check me-2" style="color:#c4b5fd;"></i>
                    <span class="sidebar-text">التوظيف والمتابعة</span>
                </a>

                <ul class="dropdown-menu" aria-labelledby="recruitmentFollowupDropdown">
                    @can('طلبات التوظيف')
                        <li><a class="dropdown-item {{ Route::is('job-applications.index') ? 'active' : '' }}" href="{{ route('job-applications.index') }}">
                            <i class="fas fa-file-circle-plus me-2" style="color:#4ade80;"></i> طلبات التوظيف
                        </a></li>
                    @endcan

                    @can('إدارة التوظيف')
                        <li><a class="dropdown-item {{ Route::is('candidates.index') ? 'active' : '' }}" href="{{ route('candidates.index') }}">
                            <i class="fas fa-user-plus me-2" style="color:#34d399;"></i> إدارة المرشحين للتوظيف
                        </a></li>
                    @endcan

                    @can('التقييمات')
                        <li><a class="dropdown-item {{ Route::is('performance.index') ? 'active' : '' }}" href="{{ route('performance.index') }}">
                            <i class="fas fa-star me-2" style="color:#facc15;"></i> التقييمات
                        </a></li>
                    @endcan

                    @can('تقرير الحضور العام')
                        <li><a class="dropdown-item {{ Route::is('attendance.monthly_report') ? 'active' : '' }}" href="{{ route('attendance.monthly_report') }}">
                            <i class="fas fa-calendar-check me-2" style="color:#34d399;"></i> تقرير الحضور العام
                        </a></li>
                    @endcan

                    @can('تقرير الاداء الشهري')
                        <li><a class="dropdown-item {{ Route::is('attendances.performance-report') ? 'active' : '' }}" href="{{ route('attendances.performance-report') }}">
                            <i class="fas fa-chart-line me-2" style="color:#818cf8;"></i> تقرير الاداء الشهري
                        </a></li>
                    @endcan

                    @can('تقرير الإضافي والمكافآت')
                        <li><a class="dropdown-item {{ Route::is('employees.overtime-report') ? 'active' : '' }}" href="{{ route('employees.overtime-report') }}">
                            <i class="fas fa-stopwatch me-2" style="color:#fbbf24;"></i> تقرير الإضافي والمكافآت
                        </a></li>
                    @endcan

                    @can('تسجيل الإضافي اليومي')
                        <li><a class="dropdown-item {{ Route::is('daily-overtime.index') ? 'active' : '' }}" href="{{ route('daily-overtime.index') }}">
                            <i class="fas fa-clock me-2" style="color:#22d3ee;"></i> الإضافي اليومي
                        </a></li>
                    @endcan

                    @can('كشف أخطاء الشبكة')
                        <li><a class="dropdown-item {{ Route::is('attendance.anomalies') ? 'active' : '' }}" href="{{ route('attendance.anomalies') }}">
                            <i class="fas fa-bug me-2" style="color:#f87171;"></i> كشف أخطاء الشبكة
                            @if(isset($anomaliesCount) && $anomaliesCount > 0)
                                <span class="badge bg-danger rounded-pill ms-2" id="animate-pulse" style="font-size: 0.7rem;">
                                    {{ $anomaliesCount }}
                                </span>
                            @endif
                        </a></li>
                    @endcan

                    @can('إعادة أحتساب الشهور')
                        <li><a class="dropdown-item {{ Route::is('attendance.recalculate.full-month') ? 'active' : '' }}" href="{{ route('attendance.recalculate.full-month') }}">
                            <i class="fas fa-calculator me-2" style="color:#fbbf24;"></i> إعادة أحتساب الشهور
                        </a></li>
                    @endcan
                </ul>
            </li>
        @endcan

        <!-- 💰 الحسابات والمرتبات -->
        @can('الحسابات والمرتبات')
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle click-only-dropdown 
                   {{ Route::is('payroll.*', 'reports.penalties_and_bonuses', 'reports.overtime.comparison', 'settings.index', 'meal-allowance.*', 'month-locks.*', 'daily-overtime.review') ? 'active' : '' }}"
                   href="#" id="payrollDropdown" role="button">
                    <i class="fas fa-sack-dollar me-2" style="color:#4ade80;"></i>
                    <span class="sidebar-text">الحسابات والمرتبات</span>
                </a>
                <ul class="dropdown-menu" aria-labelledby="payrollDropdown">
                    @can('طباعة المرتبات')
                        <li><a class="dropdown-item {{ Route::is('payroll.select-projects') ? 'active' : '' }}" href="{{ route('payroll.select-projects') }}">
                            <i class="fas fa-print me-2" style="color:#94a3b8;"></i> طباعة المرتبات
                        </a></li>
                    @endcan
                    @can('اعتماد دفعة')
                        <li><a class="dropdown-item {{ Route::is('payroll.batch-approval', 'payroll.batch-approval.*') ? 'active' : '' }}" href="{{ route('payroll.batch-approval') }}">
                            <i class="fas fa-user-check me-2" style="color:#34d399;"></i> اعتماد دفعة
                        </a></li>
                    @endcan
                    @can('اعتمادات الدفعات')
                        <li><a class="dropdown-item {{ Route::is('payroll.batch-approvals', 'payroll.batch-approvals.*') ? 'active' : '' }}" href="{{ route('payroll.batch-approvals') }}">
                            <i class="fas fa-layer-group me-2" style="color:#38bdf8;"></i> اعتمادات الدفعات
                        </a></li>
                    @endcan

                    @can('سجل صرف المرتبات')
                        <li>
                            <a class="dropdown-item {{ Route::is('external-payroll.*') ? 'active' : '' }}"
                               href="{{ route('external-payroll.index') }}">
                                <i class="fas fa-book me-2" style="color:#60a5fa;"></i> سجل صرف المرتبات
                            </a>
                        </li>
                    @endcan

                    @can('كشف حساب موظف')
                        <li>
                            <a class="dropdown-item {{ Route::is('reports.salary.index') ? 'active' : '' }}" href="{{ route('reports.salary.index') }}">
                                <i class="fas fa-file-invoice me-2" style="color:#22d3ee;"></i> كشف حساب موظف
                            </a>
                        </li>
                    @endcan

                    {{-- ⭐ قائمة فرعية: الخصومات والمكافآت --}}
@can('الخصومات والمكافآت')
    <li class="dropdown-submenu">
        <a class="dropdown-item dropdown-toggle {{ 
            Route::is('reports.penalties_and_bonuses') || 
            Route::is('reports.comprehensive_penalties_bonuses') || 
            Route::is('reports.detailed_penalties') || 
            Route::is('reports.overtime.comparison') 
                ? 'active' : '' 
        }}" href="#" style="padding-left: 48px !important;">
            <i class="fas fa-scale-balanced me-2" style="color:#fbbf24;"></i>
            الخصومات والمكافآت
        </a>
        <ul class="dropdown-menu">
            {{-- التقرير الحالي --}}
              @can('الخصومات والمكافآت')
            <li>
                <a class="dropdown-item {{ Route::is('reports.penalties_and_bonuses') ? 'active' : '' }}" 
                   href="{{ route('reports.penalties_and_bonuses') }}">
                    <i class="fas fa-receipt me-2" style="color:#38bdf8;"></i>
                    الخصومات والمكافآت
                </a>
            </li>
             @endcan
            {{-- التقرير الشامل الجديد --}}
               @can('تقرير الخصومات الشامل')
            <li>
                <a class="dropdown-item {{ Route::is('reports.comprehensive_penalties_bonuses') ? 'active' : '' }}" 
                   href="{{ route('reports.comprehensive_penalties_bonuses') }}">
                    <i class="fas fa-chart-pie me-2" style="color:#4ade80;"></i>
                    التقرير الشامل الذكي
                </a>
            </li>
            @endcan
            {{-- تقرير مفصل للخصومات --}}
            @can('تقرير مفصل للخصومات')
                <li>
                    <a class="dropdown-item {{ Route::is('reports.detailed_penalties') ? 'active' : '' }}" 
                       href="{{ route('reports.detailed_penalties') }}">
                        <i class="fas fa-file-invoice-dollar me-2" style="color:#f87171;"></i>
                        تقرير مفصل للخصومات
                    </a>
                </li> 
            @endcan
            @can('تقرير خصومات متقدم')
                <li>
                    <a class="dropdown-item {{ Route::is('reports.detailed_penalties_by_range') ? 'active' : '' }}" 
                       href="{{ route('reports.detailed_penalties_by_range') }}">
                        <i class="fas fa-chart-area me-2" style="color:#fb7185;"></i>
                        تقرير خصومات متقدم
                    </a>
                </li>
            @endcan

          
        </ul>
    </li>
@endcan
                  @can('الحذف المعلق')
    <li>
        <a class="dropdown-item text-danger fw-bold {{ Route::is('deletion-requests.pending') ? 'active' : '' }}"
           href="{{ route('deletion-requests.pending') }}"
           style="color: #dc3545 !important;">
            <i class="fas fa-trash-can me-2" style="color:#f87171;"></i>
            طلبات الحذف المعلقة
            <i class="fas fa-triangle-exclamation ms-1" style="color:#fbbf24;"></i>
        </a>
    </li>
@endcan

                    

                    @can('إجمالى المرتبات المعتمدة')
                        <li>
                            <a class="dropdown-item {{ Route::is('approved.payroll.*') ? 'active' : '' }}"
                               href="{{ route('approved.payroll.select') }}">
                                <i class="fas fa-circle-check me-2" style="color:#4ade80;"></i> إجمالى المرتبات المعتمدة
                            </a>
                        </li>
                    @endcan

                    @can('تقرير متابعة التغييرات')
                        <li><a class="dropdown-item {{ Route::is('payroll.compare.months') ? 'active' : '' }}" href="{{ route('payroll.compare.months') }}">
                            <i class="fas fa-code-compare me-2" style="color:#a78bfa;"></i> تقرير متابعة التغييرات بين شهرين
                        </a></li>
                    @endcan
                    @can('مدير الشؤون الادارية')
                        <li><a class="dropdown-item {{ Route::is('payroll.compare.four-months') ? 'active' : '' }}" href="{{ route('payroll.compare.four-months') }}">
                            <i class="fas fa-not-equal me-2" style="color:#c084fc;"></i> تقرير مقارنة الرواتب
                        </a></li>
                    @endcan

                    @can('تقرير الإجازات والغيابات')
                        <li>
                            <a class="dropdown-item {{ Route::is('reports.employee_leave_balances') ? 'active' : '' }}"
                               href="{{ route('reports.employee_leave_balances') }}">
                                <i class="fas fa-calendar-xmark me-2" style="color:#fb7185;"></i>
                                تقرير الإجازات والغيابات
                            </a>
                        </li>
                    @endcan

                    @can('تسجيل خصم أو مكافأة')
                        <li><a class="dropdown-item {{ Route::is('payroll.index') ? 'active' : '' }}" href="{{ route('payroll.index') }}">
                            <i class="fas fa-plus-minus me-2" style="color:#facc15;"></i> تسجيل خصم أو مكافأة
                        </a></li>
                    @endcan

                    @can('مقارنة الإضافي')
                        <li><a class="dropdown-item {{ Route::is('reports.overtime.comparison') ? 'active' : '' }}" href="{{ route('reports.overtime.comparison') }}">
                            <i class="fas fa-chart-column me-2" style="color:#38bdf8;"></i> مقارنة الإضافي
                        </a></li>
                    @endcan

                    @canany(['مراجعة الإضافي اليومي', 'اعتماد الإضافي اليومي', 'تعديل اعتماد الإضافي اليومي', 'تطبيق الإضافي اليومي'])
                        <li><a class="dropdown-item {{ Route::is('daily-overtime.review') ? 'active' : '' }}" href="{{ route('daily-overtime.review') }}">
                            <i class="fas fa-clipboard-check me-2" style="color:#f59e0b;"></i> مراجعة الإضافي اليومي
                        </a></li>
                    @endcanany

                    @can('إدارة بدل الإعاشة')
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                <i class="fas fa-utensils me-2" style="color:#4ade80;"></i>إدارة بدل الإعاشة
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('meal-allowance.create') }}">
                                        <i class="fas fa-plus-circle me-2" style="color:#4ade80;"></i>
                                        تسجيل بدل إعاشة
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('meal-allowance.report') }}">
                                        <i class="fas fa-chart-pie me-2" style="color:#fbbf24;"></i>
                                        تقارير بدل الإعاشة
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('meal-allowance.payments') }}">
                                        <i class="fas fa-hand-holding-dollar me-2" style="color:#60a5fa;"></i>
                                        صرف بدل الإعاشة
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan

                    @can('أسعار الصرف')
                        <li>
                            <a class="dropdown-item {{ Route::is('exchange-rates.*') ? 'active' : '' }}"
                               href="{{ route('exchange-rates.index') }}">
                                <i class="fas fa-coins me-2" style="color:#facc15;"></i> أسعار الصرف
                            </a>
                        </li>
                    @endcan

                    @can('إدارة الشهور المقفلة')
                        <li>
                            <a class="dropdown-item {{ Route::is('month-locks.*') ? 'active' : '' }}"
                               href="{{ route('month-locks.index') }}">
                                <i class="fas fa-lock me-2" style="color:#f87171;"></i> إدارة الشهور المقفلة
                            </a>
                        </li>
                    @endcan

                    @can('قواعد الجزاءات')
                        <li><a class="dropdown-item {{ Route::is('settings.index') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                            <i class="fas fa-gavel me-2" style="color:#cbd5e1;"></i> قواعد الجزاءات
                        </a></li>
                    @endcan

                    @can('تحديث الحضور و الانصراف')
                        <li><a class="dropdown-item {{ Route::is('attendance.recalculate.form') ? 'active' : '' }}" href="{{ route('attendance.recalculate.form') }}">
                            <i class="fas fa-rotate me-2" style="color:#22d3ee;"></i> تحديث الحضور و الانصراف
                        </a></li>
                    @endcan
                </ul>
            </li>
        @endcan

        <!-- 📱 بوابة الموظفين -->
        @can('منظومة')
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle click-only-dropdown
                   {{ Route::is('portal-salary-release.*', 'portal-employee-requests.*', 'portal-notifications.*', 'portal-bylaws.*') ? 'active' : '' }}"
                   href="#" id="employeePortalDropdown" role="button" aria-expanded="false">
                    <i class="fas fa-mobile-screen-button me-2" style="color:#38bdf8;"></i>
                    <span class="sidebar-text">بوابة الموظفين</span>
                </a>
                <ul class="dropdown-menu" aria-labelledby="employeePortalDropdown">
                    @can('إظهار المرتبات في البوابة')
                    <li>
                        <a class="dropdown-item {{ Route::is('portal-salary-release.*') ? 'active' : '' }}"
                           href="{{ route('portal-salary-release.index') }}">
                            <i class="fas fa-mobile-screen me-2" style="color:#60a5fa;"></i> إظهار المرتبات في البوابة
                        </a>
                    </li>
                    @endcan
                    @can('طلبات بوابة الموظفين')
                    <li>
                        <a class="dropdown-item {{ Route::is('portal-employee-requests.*') ? 'active' : '' }}"
                           href="{{ route('portal-employee-requests.index') }}">
                            <i class="fas fa-inbox me-2" style="color:#fbbf24;"></i> طلبات بوابة الموظفين
                        </a>
                    </li>
                    @endcan
                    @can('إشعارات البوابة')
                    <li>
                        <a class="dropdown-item {{ Route::is('portal-notifications.*') ? 'active' : '' }}"
                           href="{{ route('portal-notifications.index') }}">
                            <i class="fas fa-bell me-2" style="color:#34d399;"></i> إشعارات البوابة
                        </a>
                    </li>
                    @endcan
                    @can('لائحة الشركة في البوابة')
                    <li>
                        <a class="dropdown-item {{ Route::is('portal-bylaws.*') ? 'active' : '' }}"
                           href="{{ route('portal-bylaws.edit') }}">
                            <i class="fas fa-book me-2" style="color:#a78bfa;"></i> لائحة الشركة في البوابة
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
        @endcan

        <!-- 🏢 الخدمات التشغيلية -->
        @can('الخدمات التشغيلية')
            <li class="nav-item dropdown mt-1">
                <a class="nav-link dropdown-toggle click-only-dropdown 
                   {{ Route::is('housing.*', 'buses.*', 'sacrifice.*', 'employee-meals.*') ? 'active' : '' }}"
                   href="#" id="logisticsDropdown" role="button" aria-expanded="false">
                    <i class="fas fa-concierge-bell me-2" style="color:#fb923c;"></i>
                    <span class="sidebar-text">الخدمات التشغيلية</span>
                </a>

                <ul class="dropdown-menu" aria-labelledby="logisticsDropdown">
                    @can('توزيع الأضاحي')
                        <li><a class="dropdown-item {{ Route::is('sacrifice.index') ? 'active' : '' }}" href="{{ route('sacrifice.index') }}">
                            <i class="fas fa-cow me-2" style="color:#fbbf24;"></i> توزيع الأضاحي
                        </a></li>
                    @endcan

                    @can('HR-LETTER')
                        <li><a class="dropdown-item {{ Route::is('hr-letter.index') ? 'active' : '' }}" href="{{ route('hr-letter.index') }}">
                            <i class="fas fa-file-lines me-2" style="color:#d4a856;"></i> HR-LETTER
                        </a></li>
                    @endcan
                    @can('سكن الشركة')
                        <li><a class="dropdown-item {{ Route::is('housing.index') ? 'active' : '' }}" href="{{ route('housing.index') }}">
                            <i class="fas fa-building me-2" style="color:#7dd3fc;"></i> سكن الشركة
                        </a></li>
                    @endcan
                    @can('إدارة سكن الموظفين')
                        <li><a class="dropdown-item {{ Route::is('Employee_housing.index') ? 'active' : '' }}" href="{{ route('Employee_housing.index') }}">
                            <i class="fas fa-bed me-2" style="color:#67e8f9;"></i> إدارة سكن الموظفين  
                        </a></li>
                    @endcan

                    @can('حافلات الشركة')
                        <li><a class="dropdown-item {{ Route::is('buses.index') ? 'active' : '' }}" href="{{ route('buses.index') }}">
                            <i class="fas fa-bus me-2" style="color:#38bdf8;"></i> حافلات الشركة
                        </a></li>
                    @endcan

                    @can('إدارة وجبات الموظفين')
                        <li><a class="dropdown-item {{ Route::is('employee-meals.index') ? 'active' : '' }}" href="{{ route('employee-meals.index') }}">
                            <i class="fas fa-utensils me-2" style="color:#fb923c;"></i> إدارة وجبات الموظفين 
                        </a></li>
                    @endcan
                    @can('التوجيهات والمستندات')
                        <li><a class="dropdown-item {{ Route::is('employee-directives.*') ? 'active' : '' }}" href="{{ route('employee-directives.index') }}">
                            <i class="fas fa-folder-open me-2" style="color:#f59e0b;"></i> التوجيهات والمستندات
                        </a></li>
                    @endcan
                    @can('show_hidden_salary')
    <li>
        <a class="dropdown-item {{ Route::is('admin.hide-salary') ? 'active' : '' }}" href="{{ route('admin.hide-salary') }}">
            <i class="fas fa-eye-slash me-2" style="color:#94a3b8;"></i> إخفاء رواتب موظفين 
        </a>
    </li>
@endcan
                    @can('تقرير تقييم الموظفين')
    <li>
        <a class="dropdown-item {{ Route::is('employees.evaluation-report') ? 'active' : '' }}" href="{{ route('employees.evaluation-report') }}">
            <i class="fas fa-clipboard-check me-2" style="color:#facc15;"></i>  تقرير تقييم الموظفين  
        </a>
    </li>
@endcan

             @can('تقرير البصمات المكررة')
    <li>
        <a class="dropdown-item {{ Route::is('attendances.duplicate-devices-report') ? 'active' : '' }}" href="{{ route('attendances.duplicate-devices-report') }}">
            <i class="fas fa-clone me-2" style="color:#67e8f9;"></i> تقرير البصمات المكررة 
        </a>
    </li>
    
    @endcan
             @can('مشاكل البصمات')
    <li>
        <a class="dropdown-item {{ Route::is('reports.fingerprint_attendance_diff') ? 'active' : '' }}" href="{{ route('reports.fingerprint_attendance_diff') }}">
            <i class="fas fa-fingerprint me-2" style="color:#f87171;"></i> مشاكل البصمات 
        </a>
    </li>
@endcan

                </ul>
            </li>
        @endcan

        <!-- 📝 الطلبات -->
        @can('الطلبات')
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle click-only-dropdown 
                   {{ Route::is('leave_requests.*', 'advances.*', 'allowances.*', 'leave_passes.*', 'absence_passes.*') ? 'active' : '' }}"
                   href="#" id="requestsDropdown" role="button" aria-expanded="false">
                    <i class="fas fa-inbox me-2" style="color:#fbbf24;"></i>
                    <span class="sidebar-text">الطلبات</span>
                </a>
                <ul class="dropdown-menu" aria-labelledby="requestsDropdown">
                    @can('طلبات الأجازات')
                        <li><a class="dropdown-item {{ Route::is('leave_requests.index') ? 'active' : '' }}" href="{{ route('leave_requests.index') }}">
                            <i class="fas fa-calendar-plus me-2" style="color:#2dd4bf;"></i> طلبات الأجازات
                        </a></li>
                    @endcan
                    @can('تقرير الاجازات السنوية')
                        <li><a class="dropdown-item {{ Route::is('annual_leave.index') ? 'active' : '' }}" href="{{ route('annual_leave.index') }}">
                            <i class="fas fa-calendar-week me-2" style="color:#38bdf8;"></i> تقرير الاجازات السنوية
                        </a></li>
                    @endcan

                    @can('طلبات السلف')
                        <li><a class="dropdown-item {{ Route::is('advances.index') ? 'active' : '' }}" href="{{ route('advances.index') }}">
                            <i class="fas fa-hand-holding-dollar me-2" style="color:#4ade80;"></i> طلبات السلف
                        </a></li>
                    @endcan

                    @can('العلاوات والمكافآت')
                        <li><a class="dropdown-item {{ Route::is('allowances.index') ? 'active' : '' }}" href="{{ route('allowances.index') }}">
                            <i class="fas fa-gift me-2" style="color:#f472b6;"></i> العلاوات والمكافآت
                        </a></li>
                    @endcan

                    @can('إذن انصراف')
                        <li><a class="dropdown-item {{ Route::is('leave_passes.index') ? 'active' : '' }}" href="{{ route('leave_passes.index') }}">
                            <i class="fas fa-door-open me-2" style="color:#22d3ee;"></i> إذن انصراف
                        </a></li>
                    @endcan

                    @can('إذن غياب')
                        <li><a class="dropdown-item {{ Route::is('absence_passes.index') ? 'active' : '' }}" href="{{ route('absence_passes.index') }}">
                            <i class="fas fa-user-xmark me-2" style="color:#f87171;"></i> إذن غياب
                        </a></li>
                    @endcan
                </ul>
            </li>
        @endcan

        <!-- 🏗️ إدارة الأصــول -->
        @canany(['إدارة الأصول', 'شفرات الموبايل'])
            <li class="nav-item dropdown mt-1">
                <a class="nav-link dropdown-toggle click-only-dropdown 
                   {{ Route::is('vehicles.*', 'vehicle-assignments.*', 'containers.*', 'container-system.*', 'containers.transfers.*', 'containers.reports.*', 'maintenance.reports.*', 'fuel.*', 'scaffolds.*', 'devices.*', 'generators.*', 'mixers.*', 'sim-cards.*') ? 'active' : '' }}"
                   href="#" id="assetsDropdown" role="button" aria-expanded="false">
                    <i class="fas fa-warehouse me-2" style="color:#fdba74;"></i>
                    <span class="sidebar-text">إدارة الأصــول</span>
                </a>

                <ul class="dropdown-menu" aria-labelledby="assetsDropdown">
                    @can('إدارة السيارات')
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                <i class="fas fa-car me-2" style="color:#38bdf8;"></i> إدارة السيارات
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item {{ Route::is('vehicles.index') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">
                                        <i class="fas fa-car-side me-2" style="color:#7dd3fc;"></i> السيارات المسجلة
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('vehicle-assignments.create') ? 'active' : '' }}" href="{{ route('vehicle-assignments.create') }}">
                                        <i class="fas fa-key me-2" style="color:#facc15;"></i> تخصيص سيارة
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('vehicle-assignments.index') ? 'active' : '' }}" href="{{ route('vehicle-assignments.index') }}">
                                        <i class="fas fa-list-check me-2" style="color:#4ade80;"></i> السيارات المخصصة
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('fuel.index') ? 'active' : '' }}" href="{{ route('fuel.index') }}">
                                        <i class="fas fa-gas-pump me-2" style="color:#fb923c;"></i> إدارة الوقود
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('oil-management.index') ? 'active' : '' }}" href="{{ route('oil-management.index') }}">
                                        <i class="fas fa-droplet me-2" style="color:#fbbf24;"></i> إدارة الزيوت و الفلاتر
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('maintenance.reports.index') ? 'active' : '' }}" href="{{ route('maintenance.reports.index') }}">
                                        <i class="fas fa-wrench me-2" style="color:#94a3b8;"></i> تقرير الصيانة
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('sites.index') ? 'active' : '' }}" href="{{ route('sites.index') }}">
                                        <i class="fas fa-location-dot me-2" style="color:#f87171;"></i> المواقع
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('board-members.index') ? 'active' : '' }}" href="{{ route('board-members.index') }}">
                                        <i class="fas fa-user-tie me-2" style="color:#c4b5fd;"></i> المدراء
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan

                    @can('الحاويات والكرفانات')
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                <i class="fas fa-boxes-stacked me-2" style="color:#fbbf24;"></i> الحاويات والكرفانات
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item {{ Route::is('containers.index') ? 'active' : '' }}" href="{{ route('containers.index') }}">
                                        <i class="fas fa-box me-2" style="color:#fdba74;"></i> جميع الحاويات
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('containers.totals') ? 'active' : '' }}" href="{{ route('containers.totals') }}">
                                        <i class="fas fa-chart-pie me-2" style="color:#7dd3fc;"></i> إجماليات
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('containers.reports.transfers') ? 'active' : '' }}" href="{{ route('containers.reports.transfers') }}">
                                        <i class="fas fa-route me-2" style="color:#c4b5fd;"></i> تقرير التنقلات
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('containers.create') ? 'active' : '' }}" href="{{ route('containers.create') }}">
                                        <i class="fas fa-circle-plus me-2" style="color:#4ade80;"></i> إضافة حاوية جديدة
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('containers.transfers.transferContainerForm') ? 'active' : '' }}" href="{{ route('containers.transfers.transferContainerForm') }}">
                                        <i class="fas fa-right-left me-2" style="color:#38bdf8;"></i> نقل المحتويات
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ Route::is('containers.contents.search') ? 'active' : '' }}" href="{{ route('containers.contents.search') }}">
                                        <i class="fas fa-magnifying-glass me-2" style="color:#67e8f9;"></i> بحث عن ....
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan

                    @can('إدارة السقالات')
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                <i class="fas fa-helmet-safety me-2" style="color:#cbd5e1;"></i> إدارة السقالات
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item {{ Route::is('scaffolds.index') ? 'active' : '' }}" href="{{ route('scaffolds.index') }}">
                                        <i class="fas fa-layer-group me-2" style="color:#94a3b8;"></i> أرصدة السقالات
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan

                    @can('الأجهزة الإلكترونية')
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                <i class="fas fa-laptop me-2" style="color:#4ade80;"></i> الأجهزة الإلكترونية
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item {{ Route::is('devices.index') ? 'active' : '' }}" href="{{ route('devices.index') }}">
                                        <i class="fas fa-laptop-code me-2" style="color:#34d399;"></i> إدارة الأجهزة الإلكترونية
                                    </a>
                                </li>
                                <li>
                                    @php
                                        $deviceClearanceOpen = 0;
                                        try { $deviceClearanceOpen = \App\Models\DeviceClearanceRequest::openCountFor(auth()->user()); } catch (\Throwable $e) {}
                                    @endphp
                                    <a class="dropdown-item {{ Route::is('devices.clearance-requests.*') ? 'active' : '' }}" href="{{ route('devices.clearance-requests.index') }}">
                                        <i class="fas fa-clipboard-check me-2" style="color:#facc15;"></i> طلبات إخلاء العهدة
                                        @if($deviceClearanceOpen > 0)
                                            <span class="badge bg-danger rounded-pill ms-1">{{ $deviceClearanceOpen > 99 ? '99+' : $deviceClearanceOpen }}</span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan

                    @can('شفرات الموبايل')
                        <li>
                            <a class="dropdown-item {{ Route::is('sim-cards.*') ? 'active' : '' }}" href="{{ route('sim-cards.index') }}">
                                <i class="fas fa-sim-card me-2" style="color:#a78bfa;"></i> إدارة الشفرات
                            </a>
                        </li>
                    @endcan

                    @can('المولدات و الخلاطات')
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                <i class="fas fa-bolt me-2" style="color:#facc15;"></i> المولدات
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item {{ Route::is('generators.index') ? 'active' : '' }}" href="{{ route('generators.index') }}">
                                        <i class="fas fa-charging-station me-2" style="color:#fbbf24;"></i> إدارة المولدات
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                <i class="fas fa-gears me-2" style="color:#60a5fa;"></i> الخلاطات
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item {{ Route::is('mixers.index') ? 'active' : '' }}" href="{{ route('mixers.index') }}">
                                        <i class="fas fa-gauge-high me-2" style="color:#93c5fd;"></i> إدارة الخلاطات
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan

        <!-- إذون الانصراف و الغياب (لغير مدير الشؤون الادارية) -->
        @can('إذون الانصراف و الغياب')
            @cannot('مدير الشؤون الادارية')
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('leave_passes.index') ? 'active' : '' }}" href="{{ route('leave_passes.index') }}">
                        <i class="fas fa-door-open me-2" style="color:#22d3ee;"></i>
                        <span class="sidebar-text">إذن انصراف</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('absence_passes.index') ? 'active' : '' }}" href="{{ route('absence_passes.index') }}">
                        <i class="fas fa-user-xmark me-2" style="color:#f87171;"></i>
                        <span class="sidebar-text">إذن غياب</span>
                    </a>
                </li>
            @endcannot
        @endcan

        <!-- ⚙️ النظام -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="systemDropdown" role="button" aria-expanded="false">
                <i class="fas fa-circle-user me-2" style="color:#d4a856;"></i>
                <span class="sidebar-text">
                    {{ auth()->user()->name }}
                </span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="systemDropdown">
                @can('الملف الشخصي')
                    <li><a class="dropdown-item {{ Route::is('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                        <i class="fas fa-id-card-clip me-2" style="color:#67e8f9;"></i> الملف الشخصي
                    </a></li>
                @endcan

                @can('إدارة المستخدمين')
                    <li><a class="dropdown-item {{ Route::is('users.index') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <i class="fas fa-users-gear me-2" style="color:#93c5fd;"></i> إدارة المستخدمين
                    </a></li>
                @endcan

                @if(empty($impersonating) && auth()->user() && (auth()->user()->can('إدارة المستخدمين') || auth()->user()->can('الصلاحيات') || auth()->user()->can('منظومة')))
                    <li><a class="dropdown-item {{ Route::is('impersonation.index') ? 'active' : '' }}" href="{{ route('impersonation.index') }}">
                        <i class="fas fa-user-secret me-2" style="color:#fb923c;"></i> تقمص حساب
                    </a></li>
                @endif

                @can('الصلاحيات')
                    <li><a class="dropdown-item {{ Route::is('permissions.index') ? 'active' : '' }}" href="{{ route('permissions.index') }}">
                        <i class="fas fa-shield-halved me-2" style="color:#fbbf24;"></i> الصلاحيات
                    </a></li>
                @endcan

                @if(\App\Support\HrmsPermission::canAddUser())
                    <li><a class="dropdown-item {{ Route::is('register') ? 'active' : '' }}" href="{{ route('register') }}">
                        <i class="fas fa-user-plus me-2" style="color:#4ade80;"></i> إضافة مستخدم
                    </a></li>
                @endif

                <li><hr class="dropdown-divider"></li>
                <li>
                    @if(!empty($impersonating))
                        <form method="POST" action="{{ route('impersonation.stop') }}" class="d-inline" data-impersonation-exit="1">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-right-left me-2" style="color:#fb923c;"></i> إنهاء التقمص
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-right-from-bracket me-2" style="color:#f87171;"></i> تسجيل الخروج
                            </button>
                        </form>
                    @endif
                </li>
            </ul>
        </li>
    </ul>
</nav>

@php
    use App\Models\LeavePass;
    use Carbon\Carbon;

    $now = Carbon::now();
    $user = auth()->user();
    $overdueCount = 0;
    $custodyAlertCount = 0;

    if ($user) {
        if (in_array($user->role, ['purchase_manager', 'admin'])) {
            $overdueCount = LeavePass::whereNull('actual_return_time')
                ->whereNull('is_committed')
                ->where(function ($query) use ($now) {
                    $query->whereDate('created_at', '<', $now->toDateString())
                        ->orWhere(function ($q) use ($now) {
                            $q->whereDate('created_at', $now->toDateString())
                                ->whereTime('end_time', '<', $now->format('H:i:s'));
                        });
                })
                ->count();
        } else {
            $overdueCount = LeavePass::whereNull('actual_return_time')
                ->whereNull('is_committed')
                ->where('created_by', $user->id)
                ->where(function ($query) use ($now) {
                    $query->whereDate('created_at', '<', $now->toDateString())
                        ->orWhere(function ($q) use ($now) {
                            $q->whereDate('created_at', $now->toDateString())
                                ->whereTime('end_time', '<', $now->format('H:i:s'));
                        });
                })
                ->count();
        }

        if ($user->can('إدارة السيارات') || $user->can('الأجهزة الإلكترونية')) {
            $custodyAlertCount = \App\Models\CustodyMaintenanceRequest::openCountFor($user);
        }
    }
@endphp

<header class="hrms-topbar" id="hrmsTopbar">
    <button type="button" class="sidebar-toggle" id="sidebarToggle" title="القائمة">
        <i class="fas fa-bars"></i>
    </button>

    <button type="button" class="hrms-top-search" id="navFinderOpen" title="بحث عن صفحة">
        <i class="fas fa-search"></i>
        <span>ابحث عن صفحة...</span>
        <kbd>Ctrl K</kbd>
    </button>

    <div class="hrms-top-alerts">
        @can('التنبيهات')
            <a href="{{ route('dashboard') }}" class="hrms-top-chip" title="لوحة التنبيهات">
                <i class="fas fa-bell"></i>
                <span class="hrms-top-chip-label">لوحة</span>
                <span class="hrms-top-dot"></span>
            </a>
        @endcan

        @if($user && ($user->can('إدارة السيارات') || $user->can('الأجهزة الإلكترونية')))
            <a href="{{ route('custody-maintenance.index') }}" class="hrms-top-chip {{ Route::is('custody-maintenance.*') ? 'is-current' : '' }}" title="طلبات صيانة العهدة">
                <i class="fas fa-wrench"></i>
                <span class="hrms-top-chip-label">عهدة</span>
                @if($custodyAlertCount > 0)
                    <span class="hrms-top-count">{{ $custodyAlertCount > 99 ? '99+' : $custodyAlertCount }}</span>
                @endif
            </a>
        @endif

        @can('تنبيه العقود و الاجازات')
            <a href="{{ route('notifications.index') }}" class="hrms-top-chip is-gold" title="تنبيهات العقود والإجازات">
                <i class="fas fa-file-contract"></i>
                <span class="hrms-top-chip-label">التنبيهات</span>
                <span class="hrms-top-count" id="notification-badge-sidebar" style="display:none">0</span>
            </a>
        @endcan

        @if($overdueCount > 0)
            <a href="{{ route('leave_passes.report_page') }}" class="hrms-top-chip is-danger" id="overdue-alert" title="تجاوزات التصاريح">
                <i class="fas fa-hourglass-end"></i>
                <span class="hrms-top-chip-label">تجاوز</span>
                <span class="hrms-top-count is-on" id="alert-count">{{ $overdueCount }}</span>
            </a>
        @endif
    </div>

    <div class="hrms-top-user">
        <span>{{ $user->name ?? '' }}</span>
    </div>
</header>

<div class="nav-palette" id="navPalette" hidden>
    <div class="nav-palette-backdrop" data-close="1"></div>
    <div class="nav-palette-panel" role="dialog" aria-label="بحث الصفحات">
        <div class="nav-palette-crest"><i class="fas fa-compass"></i></div>
        <div class="nav-palette-search">
            <i class="fas fa-search"></i>
            <input id="navPaletteInput" type="text" placeholder="اكتب حرفاً من اسم الصفحة" autocomplete="off" spellcheck="false">
            <button type="button" class="nav-palette-esc" data-close="1" aria-label="إغلاق"><i class="fas fa-xmark"></i></button>
        </div>
        <div class="nav-palette-list" id="navPaletteList"></div>
    </div>
</div>

<!-- التنسيقات -->
<style>
    .sidebar-alerts {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
        margin: 8px 10px 12px;
        padding: 10px 8px;
        border: 1px solid rgba(245, 215, 138, 0.18);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.04);
    }
    .sidebar-alerts .notification-box {
        width: auto;
        padding: 0;
        border: 0;
        text-align: center;
    }
    .sidebar-alerts .notification-bell {
        width: 100%;
        height: 42px;
        border-radius: 12px;
        background: rgba(13, 59, 102, 0.65);
        box-shadow: none;
        border: 1px solid rgba(245, 215, 138, 0.22);
    }
    .sidebar-alert-item {
        list-style: none;
        margin: 0 !important;
    }
    .sidebar-alert-link {
        justify-content: flex-start !important;
        gap: 8px;
        min-height: 42px;
        padding: 8px 12px !important;
        border-radius: 12px !important;
        background: rgba(245, 215, 138, 0.12) !important;
        border: 1px solid rgba(245, 215, 138, 0.22) !important;
        color: #f5d78a !important;
    }
    .sidebar-alert-link.is-overdue {
        background: rgba(220, 38, 38, 0.14) !important;
        border-color: rgba(248, 113, 113, 0.35) !important;
        color: #fecaca !important;
    }
    .sidebar-alert-link i {
        margin: 0 !important;
        width: 1.2em;
        text-align: center;
        color: inherit !important;
    }
    .sidebar-alert-badge {
        margin-right: auto !important;
        min-width: 26px;
        padding: 3px 8px;
        border-radius: 999px;
        background: #dc3545;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        text-align: center;
        display: none;
    }
    .sidebar-alert-badge.is-danger,
    .sidebar-alert-badge[id="alert-count"] {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    #notification-badge-sidebar { display: none; }

    .notification-box {
        width: 100%;
        text-align: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .notification-bell {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 45px;
        height: 45px;
        background: #0d3b66;
        border-radius: 50%;
        color: #ffd166;
        font-size: 20px;
        position: relative;
        transition: 0.3s;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
    }

    .notification-bell:hover {
        background: #1e3a8a;
        transform: scale(1.06);
        color: white;
    }

    .notification-dot {
        width: 10px;
        height: 10px;
        background: #ff4444;
        border-radius: 50%;
        position: absolute;
        top: 6px;
        right: 6px;
    }

    .tn-nav-count {
        margin-right: auto;
        min-width: 20px;
        padding: 2px 7px;
        border-radius: 99px;
        background: #dc2626;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        line-height: 1.4;
        text-align: center;
    }
    .sidebar.collapsed .tn-nav-count {
        position: absolute;
        top: 4px;
        left: 6px;
        margin: 0;
        min-width: 16px;
        padding: 1px 5px;
        font-size: 10px;
    }

    .cm-nav-count {
        position: absolute;
        top: -4px;
        left: -6px;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 99px;
        background: #dc2626;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        display: grid;
        place-items: center;
    }

    .sidebar.collapsed .notification-box {
        padding: 0;
        width: auto;
    }

    .sidebar.collapsed .notification-bell {
        width: 42px;
        height: 42px;
        font-size: 16px;
        border-radius: 12px;
        transform: none;
    }

    .sidebar.collapsed .sidebar-alerts {
        margin: 6px 8px 10px;
        padding: 8px 0;
        align-items: center;
        gap: 8px;
    }
    .sidebar.collapsed .sidebar-alert-item {
        width: auto;
    }
    .sidebar.collapsed .sidebar-alert-link {
        width: 42px;
        height: 42px;
        min-height: 42px;
        padding: 0 !important;
        justify-content: center !important;
        margin: 0 auto;
    }
    .sidebar.collapsed .sidebar-alert-link .sidebar-text {
        display: none !important;
    }
    .sidebar.collapsed .sidebar-alert-badge {
        position: absolute;
        top: -5px;
        left: -5px;
        margin: 0 !important;
        min-width: 18px;
        height: 18px;
        padding: 0 4px;
        font-size: 10px;
        line-height: 18px;
        z-index: 2;
    }
    .sidebar.collapsed .nav-link {
        transform: none !important;
    }
    .sidebar.collapsed .nav-link:hover,
    .sidebar.collapsed .nav-link.active {
        transform: none !important;
    }
    .sidebar.collapsed .nav-link > i,
    .sidebar.collapsed .nav-link i {
        margin: 0 !important;
        font-size: 16px;
    }
    .sidebar.collapsed .dropdown-menu {
        display: none !important;
    }
    .sidebar.collapsed .sidebar-brand {
        padding: 12px 8px;
        justify-content: center;
    }

    .sidebar {
        position: fixed;
        top: 0;
        right: 0;
        height: 100vh;
        width: 240px;
        background: linear-gradient(180deg, #0a2f52, #162f6a);
        color: #fff;
        transition: width 0.3s ease;
        z-index: 1040;
        overflow-y: auto;
        box-shadow: -3px 0 12px rgba(0, 0, 0, 0.18);
        font-family: 'Cairo', 'Tajawal', sans-serif;
    }

    .sidebar.collapsed {
        width: 65px;
    }

    .sidebar.collapsed .sidebar-text,
    .sidebar.collapsed .dropdown-toggle::after,
    .sidebar.collapsed .sidebar-brand .sidebar-text {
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

    .nav-finder {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: calc(100% - 20px);
        margin: 12px 10px 6px;
        padding: 10px 12px;
        border: 1px solid rgba(245, 215, 138, 0.75);
        border-radius: 999px;
        background: linear-gradient(180deg, rgba(255, 215, 120, 0.22), rgba(13, 44, 77, 0.4));
        color: #f8e7b8;
        font-family: 'Cairo', 'Tajawal', sans-serif;
        font-size: 14px;
        font-weight: 800;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.22), inset 0 0 0 1px rgba(255, 255, 255, 0.05);
        cursor: pointer;
    }
    .nav-finder i { color: #f5d78a; }
    .nav-finder-label { white-space: nowrap; }
    .sidebar.collapsed .nav-finder {
        width: 42px;
        height: 42px;
        margin: 10px auto 6px;
        padding: 0;
    }
    .sidebar.collapsed .nav-finder-label { display: none; }
    .nav-palette {
        position: fixed;
        inset: 0;
        z-index: 3000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }
    .nav-palette[hidden] { display: none !important; }
    .nav-palette-backdrop { position: absolute; inset: 0; background: rgba(4, 12, 24, 0.72); backdrop-filter: blur(6px); }
    .nav-palette-panel {
        position: relative;
        width: min(560px, 100%);
        background:
            radial-gradient(90% 80% at 50% 0%, rgba(245, 215, 138, 0.22), transparent 46%),
            linear-gradient(180deg, #14375f, #0b1c33);
        border: 1px solid rgba(245, 215, 138, 0.7);
        border-radius: 28px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), 0 0 48px rgba(212, 168, 86, 0.16);
        overflow: hidden;
        color: #f8fafc;
        font-family: 'Cairo', 'Tajawal', sans-serif;
        text-align: center;
    }
    .nav-palette-panel::before {
        content: '';
        display: block;
        height: 4px;
        background: linear-gradient(90deg, transparent, #f5d78a, #7dd3fc, #f5d78a, transparent);
    }
    .nav-palette-crest {
        width: 54px;
        height: 54px;
        margin: 18px auto 0;
        border-radius: 50%;
        display: grid;
        place-items: center;
        color: #1a1406;
        background: radial-gradient(circle at 35% 30%, #fff4cc, #d4a856 55%, #8a6420);
        box-shadow: 0 8px 20px rgba(212, 168, 86, 0.35);
        font-size: 20px;
    }
    .nav-palette-search {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 16px 22px 22px;
        padding: 8px 8px 8px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(245, 215, 138, 0.35);
    }
    .nav-palette-search > i { color: #f5d78a; }
    .nav-palette-search input {
        flex: 1;
        border: 0;
        outline: 0;
        background: transparent;
        color: #fff;
        font-size: 18px;
        font-family: inherit;
        text-align: center;
    }
    .nav-palette-search input::placeholder { color: rgba(255, 255, 255, 0.42); }
    .nav-palette-esc {
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        color: #f8e7b8;
    }
    .nav-palette-list:empty { display: none; }
    .nav-palette-list { max-height: min(46vh, 380px); overflow: auto; padding: 0 12px 14px; text-align: right; }
    .nav-hit {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 12px;
        text-align: right;
        border: 0;
        background: transparent;
        color: inherit;
        border-radius: 12px;
        padding: 10px 12px;
        cursor: pointer;
        font-family: inherit;
    }
    .nav-hit.active, .nav-hit:hover { background: rgba(212, 168, 86, 0.16); }
    .nav-hit-icon {
        width: 36px; height: 36px; border-radius: 10px;
        display: grid; place-items: center;
        background: rgba(255, 255, 255, 0.06);
        color: #f5d78a; flex: none;
    }
    .nav-hit-copy { flex: 1; min-width: 0; }
    .nav-hit-title { font-weight: 800; font-size: 15px; }
    .nav-hit-group { color: #94a3b8; font-size: 12px; }
    .nav-hit mark { background: transparent; color: #f5d78a; font-weight: 900; padding: 0; }
    .nav-palette-empty { padding: 28px 16px 34px; text-align: center; color: #94a3b8; }

    .sidebar-brand img {
        height: 38px;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        position: relative;
        z-index: 1;
    }
    .brand-logo-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        animation: brandLogoFloat 3.6s ease-in-out infinite;
    }
    .brand-logo-wrap::before {
        content: '';
        position: absolute;
        inset: -6px;
        border-radius: 12px;
        background: conic-gradient(from 0deg, #d4a856, transparent 35%, #38bdf8, transparent 70%, #d4a856);
        opacity: .85;
        z-index: 0;
        animation: brandRingSpin 6s linear infinite;
        filter: blur(.4px);
    }
    .brand-logo-wrap::after {
        content: '';
        position: absolute;
        inset: -2px;
        border-radius: 8px;
        background: #0a2f52;
        z-index: 0;
    }
    .brand-name-animated {
        background: linear-gradient(90deg, #d4a856 0%, #fff3c4 35%, #7dd3fc 65%, #d4a856 100%);
        background-size: 220% auto;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent !important;
        animation: brandNameShine 4s linear infinite;
        text-shadow: none;
    }
    @keyframes brandLogoFloat {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-3px) rotate(-4deg); }
    }
    @keyframes brandRingSpin {
        to { transform: rotate(360deg); }
    }
    @keyframes brandNameShine {
        0% { background-position: 0% center; }
        100% { background-position: 220% center; }
    }
    .sidebar .nav-link > i,
    .sidebar .dropdown-item > i,
    .sidebar .dropdown-item i {
        width: 1.15em;
        text-align: center;
        filter: drop-shadow(0 1px 1px rgba(0,0,0,.25));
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
        color: #ffffff;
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

    .sidebar-toggle {
        position: fixed;
        top: 16px;
        right: 265px;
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
        transition: all 0.3s ease;
    }

    .sidebar-toggle:hover {
        background: #1e3a8a;
        color: #ffd166;
        transform: scale(1.2) rotate(90deg);
        box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    }

    .sidebar-toggle.collapsed {
        right: 82px;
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

    .sidebar-nav > .nav-item:first-child .nav-link {
        border-right: 3px solid #ffd166;
    }

    .dropdown-submenu {
        position: relative;
    }

    .dropdown-submenu .dropdown-menu {
        top: 0;
        right: 100%;
        margin-top: -1px;
    }

    .sidebar .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 18px;
        margin-top: 0;
        margin-bottom: 0;
        color: #e2e8f0;
        font-size: 16px;
        text-decoration: none;
        background: transparent;
    }

    .sidebar.collapsed .nav-link {
        justify-content: center;
        padding: 12px;
    }

    .sidebar .nav-item {
        margin-bottom: 4px;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
    }

    @media print {
        #sidebar,
        .sidebar,
        #sidebarToggle,
        .sidebar-toggle,
        .notification-box,
        .notification-bell,
        #overdue-alert {
            display: none !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        let autoCollapseTimer = null;

        function initSidebar() {
            if (!sidebar || !toggleBtn) return;

            sidebar.classList.add('collapsed');
            toggleBtn.classList.add('collapsed');
            adjustMainContentMargin(true);
        }

        function adjustMainContentMargin(isCollapsed) {
            const mainContainer =
                document.getElementById('container') ||
                document.querySelector('.main-content') ||
                document.querySelector('main') ||
                document.querySelector('.content') ||
                document.querySelector('.app-content') ||
                document.body;

            if (!mainContainer) return;

            mainContainer.style.marginRight = isCollapsed ? '10px' : '120px';
        }

        function toggleSidebar() {
            if (!sidebar || !toggleBtn) return;

            const willCollapse = !sidebar.classList.contains('collapsed');

            sidebar.classList.add('animating');
            toggleBtn.classList.add('animating');

            sidebar.addEventListener('transitionend', function handler() {
                sidebar.classList.remove('animating');
                toggleBtn.classList.remove('animating');
                sidebar.removeEventListener('transitionend', handler);
            });

            sidebar.classList.toggle('collapsed', willCollapse);
            toggleBtn.classList.toggle('collapsed', willCollapse);

            adjustMainContentMargin(willCollapse);

            if (!willCollapse) resetAutoCollapse();
        }

        function scheduleAutoCollapse() {
            if (!sidebar) return;

            const enabled = sidebar.getAttribute('data-auto-collapse') !== 'false';
            if (!enabled || sidebar.classList.contains('collapsed')) return;

            resetAutoCollapse();

            autoCollapseTimer = setTimeout(() => {
                if (!sidebar.classList.contains('collapsed')) {
                    toggleSidebar();
                }
            }, 2000);
        }

        function resetAutoCollapse() {
            if (autoCollapseTimer) {
                clearTimeout(autoCollapseTimer);
                autoCollapseTimer = null;
            }
        }

        document.querySelectorAll('.click-only-dropdown').forEach(toggle => {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                resetAutoCollapse();

                const menu = this.nextElementSibling;
                const isOpen = menu.classList.contains('show');

                document.querySelectorAll('.dropdown-menu.show').forEach(m => {
                    if (m !== menu) m.classList.remove('show');
                });

                menu.classList.toggle('show', !isOpen);
            });
        });

        document.querySelectorAll('.dropdown-submenu > a').forEach(trigger => {
            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const submenu = this.nextElementSibling;

                document.querySelectorAll('.dropdown-submenu .dropdown-menu.show')
                    .forEach(menu => {
                        if (menu !== submenu) menu.classList.remove('show');
                    });

                submenu.classList.toggle('show');
            });
        });

        document.addEventListener('click', function (e) {

            const insideSidebar = e.target.closest('#sidebar');
            const insideToggle = e.target.closest('#sidebarToggle');

            if (!insideSidebar && !insideToggle) {
                document.querySelectorAll('.dropdown-menu.show')
                    .forEach(menu => menu.classList.remove('show'));

                scheduleAutoCollapse();
            } else {
                resetAutoCollapse();
            }
        });

        if (sidebar) {
            sidebar.addEventListener('mouseenter', resetAutoCollapse);
            sidebar.addEventListener('mouseleave', scheduleAutoCollapse);
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', toggleSidebar);
        }

        window.addEventListener('resize', function () {
            if (!sidebar) return;
            adjustMainContentMargin(sidebar.classList.contains('collapsed'));
        });

        initSidebar();
    });
// تحديث عدد التنبيهات تلقائياً
function updateNotificationCount() {
    fetch('{{ route("notifications.fetch") }}')
        .then(response => response.json())
        .then(data => {
            // تحديث الرقم في السايدبار
            const badge = document.getElementById('notification-badge-sidebar');
            if (badge) {
                const count = data.total || 0;
                badge.textContent = count;
                if (count > 0) {
                    badge.style.display = 'inline-block';
                    // تأثير وميض عند وجود تنبيهات
                    badge.style.animation = 'pulse-badge 1.5s ease-in-out infinite';
                } else {
                    badge.style.display = 'none';
                    badge.style.animation = 'none';
                }
            }
            
            // تحديث الرقم في الـ Navbar إذا وجد
            const navbarBadge = document.querySelector('.navbar .badge');
            if (navbarBadge) {
                const count = data.total || 0;
                navbarBadge.textContent = count;
                if (count > 0) {
                    navbarBadge.style.display = 'inline';
                } else {
                    navbarBadge.style.display = 'none';
                }
            }
        })
        .catch(error => console.error('Error fetching notification count:', error));
}

// تحديث كل 30 ثانية
// تحديث عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', updateNotificationCount);
</script>
<script>
(function () {
    const openBtn = document.getElementById('navFinderOpen');
    const palette = document.getElementById('navPalette');
    const input = document.getElementById('navPaletteInput');
    const list = document.getElementById('navPaletteList');
    if (!openBtn || !palette || !input || !list) return;

    let pages = [];
    let shown = [];
    let active = 0;

    function norm(value) {
        return (value || '')
            .replace(/[أإآا]/g, 'ا')
            .replace(/ة/g, 'ه')
            .replace(/ى/g, 'ي')
            .replace(/[\u064B-\u0652]/g, '')
            .replace(/\s+/g, ' ')
            .trim()
            .toLowerCase();
    }

    function collect() {
        const found = [];
        const seen = new Set();
        document.querySelectorAll('#sidebar a[href]').forEach(function (link) {
            if (link.classList.contains('sidebar-brand') || link.classList.contains('dropdown-toggle')) return;
            const href = link.getAttribute('href');
            if (!href || href === '#') return;
            const text = (link.innerText || '').replace(/\s+/g, ' ').trim();
            if (text.length < 2) return;
            const key = href + '|' + text;
            if (seen.has(key)) return;
            seen.add(key);
            const menu = link.closest('.dropdown-menu');
            const groupNode = menu ? menu.parentElement.querySelector(':scope > a .sidebar-text') : null;
            const icon = link.querySelector('i');
            found.push({
                text: text,
                key: norm(text + ' ' + (groupNode ? groupNode.textContent : '')),
                group: groupNode ? groupNode.textContent.trim() : 'القائمة',
                href: href,
                target: link.getAttribute('target') || '',
                icon: icon ? icon.className : 'fas fa-link'
            });
        });
        pages = found;
    }

    function escapeHtml(value) {
        return value.replace(/[&<>"']/g, function (char) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char];
        });
    }

    function highlight(text, query) {
        const source = norm(text);
        const needle = norm(query);
        if (!needle) return escapeHtml(text);
        const at = source.indexOf(needle);
        if (at < 0) return escapeHtml(text);
        return escapeHtml(text.slice(0, at)) + '<mark>' + escapeHtml(text.slice(at, at + needle.length)) + '</mark>' + escapeHtml(text.slice(at + needle.length));
    }

    function render() {
        const query = input.value.trim();
        const needle = norm(query);
        active = 0;
        if (!needle) {
            shown = [];
            list.innerHTML = '';
            return;
        }
        shown = pages.filter(function (page) {
            return page.key.indexOf(needle) !== -1;
        }).slice(0, 8);
        if (!shown.length) {
            list.innerHTML = '<div class="nav-palette-empty">لا توجد صفحة مطابقة ضمن صلاحياتك</div>';
            return;
        }
        list.innerHTML = shown.map(function (page, index) {
            return '<button type="button" class="nav-hit' + (index === 0 ? ' active' : '') + '" data-index="' + index + '">'
                + '<span class="nav-hit-icon"><i class="' + page.icon + '"></i></span>'
                + '<span class="nav-hit-copy"><div class="nav-hit-title">' + highlight(page.text, query) + '</div>'
                + '<div class="nav-hit-group">' + escapeHtml(page.group) + '</div></span>'
                + '<i class="fas fa-arrow-left" style="color:#f5d78a;font-size:12px;"></i></button>';
        }).join('');
    }

    function move(step) {
        if (!shown.length) return;
        active = (active + step + shown.length) % shown.length;
        list.querySelectorAll('.nav-hit').forEach(function (item, index) {
            item.classList.toggle('active', index === active);
        });
        const current = list.querySelector('.nav-hit.active');
        if (current) current.scrollIntoView({ block: 'nearest' });
    }

    function go(index) {
        const page = shown[index];
        if (!page) return;
        if (page.target === '_blank') window.open(page.href, '_blank');
        else window.location.href = page.href;
    }

    function openPalette() {
        if (!pages.length) collect();
        palette.hidden = false;
        input.value = '';
        render();
        setTimeout(function () { input.focus(); }, 20);
    }

    function closePalette() {
        palette.hidden = true;
    }

    openBtn.addEventListener('click', openPalette);
    palette.addEventListener('click', function (event) {
        if (event.target.closest('[data-close]')) closePalette();
        const hit = event.target.closest('.nav-hit');
        if (hit) go(Number(hit.dataset.index));
    });
    input.addEventListener('input', render);
    input.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowDown') { event.preventDefault(); move(1); }
        else if (event.key === 'ArrowUp') { event.preventDefault(); move(-1); }
        else if (event.key === 'Enter') { event.preventDefault(); go(active); }
        else if (event.key === 'Escape') closePalette();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !palette.hidden) closePalette();
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            if (palette.hidden) openPalette();
            else closePalette();
        }
    });
})();
</script>
