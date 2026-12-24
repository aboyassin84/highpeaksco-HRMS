@can('الصلاحيات')

@extends('layouts.app')

@section('title', 'إدارة الصلاحيات')

@section('content')
<div class="container-fluid" dir="rtl">
    <!-- Header -->
    <div class="card shadow-lg mb-4 border-0" style="border-radius: 20px; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
        <div class="card-body py-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h4 class="mb-0 fw-bold text-white">
                        <i class="fas fa-lock me-2"></i>
                        إدارة الصلاحيات
                    </h4>
                    <p class="mb-0 mt-1 text-white-50 small">إدارة صلاحيات المستخدمين والتحكم في الوصول إلى النظام</p>
                </div>
                <div class="mt-2 mt-sm-0">
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
                        <i class="fas fa-users me-1"></i> عدد المستخدمين: {{ $users->count() }}
                    </span>
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill ms-2">
                        <i class="fas fa-tags me-1"></i> عدد الصلاحيات: {{ $permissions->count() }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- الجانب الأيسر -->
        <div class="col-lg-4">
            <!-- اختيار المستخدم -->
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-user-plus me-2"></i> اختيار المستخدم
                    </h5>
                    <hr class="my-2">
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">
                            <i class="fas fa-user-circle me-1"></i> اختر الموظف
                        </label>
                        <select class="form-select form-select border-0 bg-light" style="border-radius: 12px;" id="userSelect">
                            <option value="">-- اختر الموظف --</option>
                            @php
                                $currentUserIsAdmin = (auth()->user()->role === 'admin');
                                $currentUserId = auth()->user()->id;
                            @endphp
                            @foreach ($users as $user)
                                @php
                                    $userStatus = isset($user->status) ? trim($user->status) : 'inactive';
                                    $isActive = ($userStatus == 'active');
                                    $isAdmin = ($user->role === 'admin');
                                    $isCurrentUser = ($user->id == $currentUserId);
                                    
                                    if (!$isActive) continue;
                                    if (!$currentUserIsAdmin && $isAdmin) continue;
                                @endphp
                                <option value="{{ $user->id }}" 
                                    data-user-name="{{ $user->name }}"
                                    data-user-email="{{ $user->email }}"
                                    data-user-status="{{ $userStatus }}"
                                    data-user-role="{{ $user->role }}"
                                    data-is-admin="{{ $isAdmin ? 'true' : 'false' }}"
                                    data-is-current-user="{{ $isCurrentUser ? 'true' : 'false' }}">
                                    {{ $user->name }} 
                                    @if($isAdmin) [مدير] @endif
                                    @if($isCurrentUser && $currentUserIsAdmin) [أنت] @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="userInfo" class="d-none" style="animation: slideDown 0.3s ease;">
                        <div class="d-flex align-items-center p-3 bg-light" style="border-radius: 16px;">
                            <div style="width: 55px; height: 55px; background: linear-gradient(135deg, #667eea20, #764ba220); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user-circle fa-2x text-primary"></i>
                            </div>
                            <div class="ms-3">
                                <div class="fw-bold fs-6" id="selectedUserName">-</div>
                                <div class="text-muted small" id="selectedUserEmail">-</div>
                                <span class="badge mt-1" id="userStatusBadge">نشط</span>
                                <span class="badge mt-1 ms-1" id="userRoleBadge" style="background: #6c757d;">موظف</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="button" class="btn btn-primary w-100" style="border-radius: 12px; padding: 12px;" id="loadPermissionsBtn" disabled>
                            <i class="fas fa-sync me-2"></i> عرض الصلاحيات
                        </button>
                    </div>
                </div>
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="card shadow-sm border-0 mt-3" style="border-radius: 20px; border: 2px solid #28a745; background: #f8fff8;">
                <div class="card-header bg-white border-0 pt-4 pb-0" style="background: linear-gradient(135deg, #28a745, #20c997) !important; border-radius: 20px 20px 0 0;">
                    <h5 class="mb-0 text-white">
                        <i class="fas fa-plus-circle me-2"></i> إضافة صلاحية جديدة
                        <span class="badge bg-light text-dark ms-2" style="font-size: 0.6rem;">للمدير فقط</span>
                    </h5>
                    <hr class="my-2" style="border-color: rgba(255,255,255,0.3);">
                </div>
                <div class="card-body">
                    <form id="addPermissionForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small">
                                <i class="fas fa-tag text-success me-1"></i> اسم الصلاحية
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0" style="border-radius: 12px 0 0 12px;">
                                    <i class="fas fa-key text-success"></i>
                                </span>
                                <input type="text" name="name" id="permissionName" class="form-control border-0 bg-light" 
                                       style="border-radius: 0 12px 12px 0; padding: 10px 15px;"
                                       placeholder="مثال: إدارة العقود" required>
                            </div>
                            <small class="text-muted">أدخل اسم الصلاحية الجديدة</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small">
                                <i class="fas fa-folder me-1"></i> المجموعة
                            </label>
                            <select name="group_name" id="permissionGroup" class="form-select border-0 bg-light" style="border-radius: 12px;">
                                <option value="">-- اختر المجموعة --</option>
                                <option value="الموارد البشرية">الموارد البشرية</option>
                                <option value="التوظيف والمتابعة">التوظيف والمتابعة</option>
                                <option value="الحسابات والمرتبات">الحسابات والمرتبات</option>
                                <option value="الاعتماد الجزئي">الاعتماد الجزئي</option>
                                <option value="الإضافي اليومي">الإضافي اليومي</option>
                                <option value="الملاحظات">الملاحظات</option>
                                <option value="الخدمات التشغيلية">الخدمات التشغيلية</option>
                                <option value="الطلبات">الطلبات</option>
                                <option value="إدارة الأصول">إدارة الأصول</option>
                                <option value="النظام">النظام</option>
                                <option value="عام">عام</option>
                                <option value="غير مصنفة">غير مصنفة</option>
                            </select>
                            <small class="text-muted">اختر المجموعة المناسبة، أو اتركها فارغة لتظهر في "غير مصنفة"</small>
                        </div>
                        <button type="submit" class="btn btn-success w-100" style="border-radius: 12px; padding: 12px; font-weight: bold;" id="addPermissionBtn">
                            <i class="fas fa-save me-2"></i> إضافة الصلاحية
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>

        <!-- الجانب الأيمن -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-list-check me-2"></i> صلاحيات المستخدم
                    </h5>
                    <span id="permissionsCount" class="badge" style="background: linear-gradient(135deg, #667eea, #764ba2); padding: 8px 18px; border-radius: 30px; font-size: 0.85rem;">0 صلاحية</span>
                </div>
                <hr class="my-2">
                <div class="card-body" id="permissionsContainer">
                    <div id="noUserSelected" class="text-center py-5">
                        <i class="fas fa-user-slash fa-4x text-muted opacity-25 mb-3 d-block"></i>
                        <h5 class="text-muted">يرجى اختيار موظف أولاً</h5>
                        <p class="text-muted small">اختر موظفاً من القائمة لعرض وإدارة صلاحياته</p>
                    </div>

                    <div id="permissionsContent" class="d-none">
                        @php
                            $groupedPermissions = [];
                            foreach($permissions as $perm) {
                                $group = $perm->group_name ?? 'غير مصنفة';
                                if (!isset($groupedPermissions[$group])) {
                                    $groupedPermissions[$group] = collect();
                                }
                                $groupedPermissions[$group]->push($perm);
                            }
                            
                            $groupColors = [
                                'الموارد البشرية' => 'linear-gradient(135deg, #2193b0, #6dd5ed)',
                                'التوظيف والمتابعة' => 'linear-gradient(135deg, #667eea, #764ba2)',
                                'الحسابات والمرتبات' => 'linear-gradient(135deg, #11998e, #38ef7d)',
                                'الاعتماد الجزئي' => 'linear-gradient(135deg, #0f766e, #f59e0b)',
                                'الإضافي اليومي' => 'linear-gradient(135deg, #0e7490, #f59e0b)',
                                'الحذف' => 'linear-gradient(135deg, #b91c1c, #f97316)',
                                'الخدمات التشغيلية' => 'linear-gradient(135deg, #f093fb, #f5576c)',
                                'الطلبات' => 'linear-gradient(135deg, #4facfe, #00f2fe)',
                                'إدارة الأصول' => 'linear-gradient(135deg, #2c3e50, #4ca1af)',
                                'النظام' => 'linear-gradient(135deg, #a18cd1, #fbc2eb)',
                                'عام' => 'linear-gradient(135deg, #6c757d, #495057)',
                                'غير مصنفة' => 'linear-gradient(135deg, #e17055, #d63031)',
                            ];
                            
                            $groupIcons = [
                                'الموارد البشرية' => 'fa-users',
                                'التوظيف والمتابعة' => 'fa-user-check',
                                'الحسابات والمرتبات' => 'fa-coins',
                                'الاعتماد الجزئي' => 'fa-layer-group',
                                'الإضافي اليومي' => 'fa-clock',
                                'الحذف' => 'fa-trash-can',
                                'الخدمات التشغيلية' => 'fa-tools',
                                'الطلبات' => 'fa-file-signature',
                                'إدارة الأصول' => 'fa-building',
                                'النظام' => 'fa-cog',
                                'عام' => 'fa-archive',
                                'غير مصنفة' => 'fa-question-circle',
                            ];

                            $mainPermissions = ['الموارد البشرية', 'التوظيف والمتابعة', 'الحسابات والمرتبات', 'الاعتماد الجزئي', 'الإضافي اليومي', 'الخدمات التشغيلية', 'الطلبات', 'إدارة الأصول', 'النظام'];
                            
                            $isAdmin = auth()->user()->role === 'admin';
                            $canManagePermissions = auth()->user()->can('الصلاحيات');
                        @endphp

                        @foreach($groupedPermissions as $groupName => $perms)
                            @if($perms->count() > 0)
                                @php
                                    // غير الأدمن يرى الكل ماعدا "عام"
                                    // الأدمن يرى الكل بما فيهم "عام"
                                    $showGroup = ($groupName !== 'عام') || ($isAdmin);
                                @endphp
                                
                                @if($showGroup)
                                <div class="permission-group mb-3" data-group="{{ $groupName }}">
                                    <div class="permission-group-header" style="background: {{ $groupColors[$groupName] ?? 'linear-gradient(135deg, #6c757d, #495057)' }};">
                                        <div class="d-flex align-items-center gap-2 w-100">
                                            <i class="fas {{ $groupIcons[$groupName] ?? 'fa-folder' }} me-2"></i>
                                            <span class="group-title">{{ $groupName }}</span>
                                            
                                            @if(in_array($groupName, $mainPermissions))
                                                @php
                                                    $mainPerm = $permissions->firstWhere('name', $groupName);
                                                @endphp
                                                @if($mainPerm)
                                                <div class="main-permission-checkbox ms-2">
                                                    <input type="checkbox" class="main-perm-checkbox" 
                                                           id="main_{{ Str::slug($groupName) }}" 
                                                           data-group="{{ Str::slug($groupName) }}" 
                                                           data-perm-name="{{ $groupName }}"
                                                           data-perm-id="{{ $mainPerm->id }}">
                                                    <label for="main_{{ Str::slug($groupName) }}" class="main-perm-label" title="صلاحية {{ $groupName }}">
                                                        <i class="fas fa-check-circle"></i>
                                                        <span class="main-perm-text">صلاحية رئيسية</span>
                                                    </label>
                                                </div>
                                                @endif
                                            @endif
                                            
                                            <span class="badge bg-light text-dark ms-auto perm-count">0</span>
                                        </div>
                                    </div>
                                    <div class="permission-group-body">
                                        @foreach($perms as $perm)
                                            @php
                                                $isMainPerm = in_array($perm->name, $mainPermissions);
                                                $isSubPermission = !$isMainPerm;
                                            @endphp
                                            <div class="permission-item" data-perm-id="{{ $perm->id }}" data-perm-name="{{ $perm->name }}">
                                                <label class="permission-label {{ $isSubPermission && in_array($groupName, $mainPermissions) ? 'sub-permission' : '' }}">
                                                    <input type="checkbox" class="perm-checkbox {{ $isSubPermission && in_array($groupName, $mainPermissions) ? 'sub-perm-checkbox' : '' }}" 
                                                           value="{{ $perm->id }}" id="perm_{{ $perm->id }}"
                                                           {{ $isSubPermission && in_array($groupName, $mainPermissions) ? 'data-group="'.Str::slug($groupName).'"' : '' }}>
                                                    <span class="perm-name">{{ $perm->name }}</span>
                                                    @if($perm->created_at->diffInDays(now(), true) < 1)
                                                        <span class="badge bg-warning text-dark ms-1" style="font-size: 0.6rem;">جديد</span>
                                                    @endif
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            @endif
                        @endforeach

                        <div class="mt-4">
                            <button type="button" class="btn btn-success btn-lg w-100" style="border-radius: 16px; padding: 16px;" id="savePermissionsBtn" disabled>
                                <i class="fas fa-save me-2"></i>
                                حفظ صلاحيات المستخدم
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.permission-group {
    margin-bottom: 16px;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #eef2f6;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}
.permission-group-header {
    padding: 12px 20px;
    color: white;
    font-weight: bold;
    font-size: 0.95rem;
    cursor: pointer;
    user-select: none;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
}
.permission-group-header:hover {
    filter: brightness(1.1);
    transform: scale(1.01);
}
.permission-group-body {
    padding: 12px 16px;
    background: #f8f9fa;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.main-permission-checkbox {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin: 0 10px;
}
.main-perm-checkbox { display: none; }
.main-perm-label {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 4px 14px;
    background: rgba(255,255,255,0.2);
    border-radius: 30px;
    color: white;
    font-size: 0.7rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}
.main-perm-label:hover {
    background: rgba(255,255,255,0.35);
    transform: scale(1.05);
}
.main-perm-checkbox:checked + .main-perm-label {
    background: rgba(255,255,255,0.4);
    border-color: #fff;
    box-shadow: 0 0 20px rgba(255,255,255,0.2);
}
.main-perm-checkbox:checked + .main-perm-label i { color: #ffd700; }
.main-perm-text { font-size: 0.6rem; opacity: 0.9; }
.permission-item { display: inline-block; }
.permission-label {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 5px 14px;
    background: white;
    border-radius: 30px;
    border: 1.5px solid #e8ecf0;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 0.8rem;
}
.permission-label:hover {
    border-color: #667eea;
    background: #f0f2ff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
}
.permission-label input[type="checkbox"] {
    width: 15px;
    height: 15px;
    cursor: pointer;
    accent-color: #667eea;
}
.permission-label .perm-name {
    color: #2c3e50;
    font-weight: 500;
    font-size: 0.8rem;
}
.permission-label:has(input:checked) {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-color: #667eea;
    color: white;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}
.permission-label:has(input:checked) .perm-name { color: white; }
.permission-label.disabled {
    opacity: 0.4;
    cursor: not-allowed;
    background: #f1f3f5 !important;
}
.permission-label.disabled:hover {
    transform: none !important;
    box-shadow: none !important;
}
.permission-label.disabled input[type="checkbox"] { cursor: not-allowed; }
.perm-count {
    font-size: 0.7rem;
    padding: 2px 10px;
    border-radius: 20px;
    background: rgba(255,255,255,0.2);
    color: white;
}
.group-title { font-weight: bold; font-size: 0.95rem; }
#loadPermissionsBtn:disabled { opacity: 0.5; cursor: not-allowed; }
.saving { opacity: 0.7; pointer-events: none; }
#userSelect { font-size: 0.95rem; cursor: pointer; }
.selected-user-admin {
    border-right: 4px solid #dc3545;
    background: #fff5f5;
}
.selected-user-normal {
    border-right: 4px solid #28a745;
    background: #f5fff5;
}
@media (max-width: 768px) {
    .permission-group-body { padding: 10px 12px; gap: 6px; }
    .permission-label { padding: 4px 10px; font-size: 0.7rem; }
    .permission-label .perm-name { font-size: 0.7rem; }
    .permission-group-header { font-size: 0.85rem; padding: 10px 15px; flex-wrap: wrap; }
    .main-perm-text { display: none; }
    .main-perm-label { padding: 2px 10px; font-size: 0.6rem; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
 $(document).ready(function() {
    var currentUserId = null;
    var currentUserActive = false;
    var currentUserIsAdmin = @json(auth()->user()->role === 'admin');
    var currentUserCanManagePermissions = @json(auth()->user()->can('الصلاحيات'));
    var totalPermissionsCount = {{ $permissions->count() }};
    var currentUserPermissions = [];
    var selectedUserIsAdmin = false;
    var selectedUserIsCurrentUser = false;

    $('#userSelect').on('change', function() {
        var userId = $(this).val();
        currentUserId = userId;
        if (userId) {
            var selectedOption = $(this).find('option:selected');
            var userName = selectedOption.data('user-name');
            var userEmail = selectedOption.data('user-email');
            var userStatus = selectedOption.data('user-status') || 'inactive';
            var userRole = selectedOption.data('user-role') || '';
            selectedUserIsAdmin = selectedOption.data('is-admin') === 'true';
            selectedUserIsCurrentUser = selectedOption.data('is-current-user') === 'true';
            currentUserActive = (userStatus.trim().toLowerCase() === 'active');
            
            $('#selectedUserName').text(userName);
            $('#selectedUserEmail').text(userEmail);
            
            if (currentUserActive) {
                $('#userStatusBadge').removeClass('bg-danger').addClass('bg-success').text('نشط');
            } else {
                $('#userStatusBadge').removeClass('bg-success').addClass('bg-danger').text('غير نشط');
            }
            
            if (selectedUserIsAdmin) {
                $('#userRoleBadge').removeClass('bg-secondary').addClass('bg-danger').text('مدير');
                $('#userInfo').addClass('selected-user-admin').removeClass('selected-user-normal');
            } else {
                $('#userRoleBadge').removeClass('bg-danger').addClass('bg-secondary').text('موظف');
                $('#userInfo').addClass('selected-user-normal').removeClass('selected-user-admin');
            }
            
            $('#userInfo').removeClass('d-none');
            $('#loadPermissionsBtn').prop('disabled', false);
            loadUserPermissions(userId);
        } else {
            $('#userInfo').addClass('d-none');
            $('#loadPermissionsBtn').prop('disabled', true);
            $('#permissionsContent').addClass('d-none');
            $('#noUserSelected').removeClass('d-none');
            $('#savePermissionsBtn').prop('disabled', true);
            $('#savePermissionsBtn').html('<i class="fas fa-save me-2"></i> حفظ صلاحيات المستخدم');
        }
    });

    function loadUserPermissions(userId) {
        if (selectedUserIsAdmin && !currentUserIsAdmin) {
            displayPermissions([]);
            $('#permissionsContent').addClass('d-none');
            $('#noUserSelected').removeClass('d-none');
            Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'لا يمكنك عرض صلاحيات المدير', confirmButtonColor: '#667eea' });
            return;
        }

        var url = '{{ route("permissions.user", ["user" => ":userId"]) }}';
        url = url.replace(':userId', userId);
        
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            cache: false,
            success: function(response) {
                if (response.success) {
                    currentUserPermissions = response.permissions.map(function(id) { return parseInt(id); });
                    displayPermissions(currentUserPermissions);
                } else {
                    currentUserPermissions = [];
                    displayPermissions([]);
                }
            },
            error: function(xhr) {
                currentUserPermissions = [];
                displayPermissions([]);
                Swal.fire({ icon: 'error', title: 'خطأ', text: 'حدث خطأ في جلب الصلاحيات', confirmButtonColor: '#dc3545' });
            }
        });
    }

    function displayPermissions(permissions) {
        $('#noUserSelected').addClass('d-none');
        $('#permissionsContent').removeClass('d-none');
        
        var permIds = permissions.map(function(id) { return parseInt(id); });
        
        $('.perm-checkbox').prop('checked', false);
        $('.main-perm-checkbox').prop('checked', false);
        
        if (permIds && permIds.length > 0) {
            $('.perm-checkbox').each(function() {
                var cbId = parseInt($(this).val());
                if (permIds.indexOf(cbId) !== -1) {
                    $(this).prop('checked', true);
                }
            });
            
            $('.main-perm-checkbox').each(function() {
                var mainPermId = parseInt($(this).data('perm-id'));
                if (mainPermId && permIds.indexOf(mainPermId) !== -1) {
                    $(this).prop('checked', true);
                }
            });
            
            $('.permission-group').each(function() {
                var $group = $(this);
                if ($group.find('.sub-perm-checkbox:checked').length > 0) {
                    $group.find('.main-perm-checkbox').prop('checked', true);
                }
            });
        }
        
        applyMainPermissionLogic();
        updateAllCounts();
        enableSaveButton();
    }

    function applyMainPermissionLogic() {
        $('.permission-group').each(function() {
            var $group = $(this);
            var $mainCheckbox = $group.find('.main-perm-checkbox');
            if ($mainCheckbox.length === 0) return;
            
            var isMainChecked = $mainCheckbox.prop('checked');
            var $subItems = $group.find('.sub-permission');
            
            if (isMainChecked) {
                $subItems.find('.perm-checkbox').prop('disabled', false);
                $subItems.find('.permission-label').removeClass('disabled');
            } else {
                $subItems.find('.perm-checkbox').prop('disabled', true);
                $subItems.find('.perm-checkbox').prop('checked', false);
                $subItems.find('.permission-label').addClass('disabled');
            }
        });
    }

    $(document).on('change', '.main-perm-checkbox', function() {
        var $group = $(this).closest('.permission-group');
        var isChecked = $(this).prop('checked');
        var $subItems = $group.find('.sub-permission');
        
        if (isChecked) {
            $subItems.find('.perm-checkbox').prop('disabled', false);
            $subItems.find('.permission-label').removeClass('disabled');
        } else {
            $subItems.find('.perm-checkbox').prop('disabled', true);
            $subItems.find('.perm-checkbox').prop('checked', false);
            $subItems.find('.permission-label').addClass('disabled');
        }
        updateAllCounts();
    });

    $(document).on('change', '.perm-checkbox', function() {
        updateAllCounts();
    });

    function updateAllCounts() {
        var total = $('.perm-checkbox:checked').length;
        total += $('.main-perm-checkbox:checked').length;
        $('#permissionsCount').text(total + ' / ' + totalPermissionsCount + ' صلاحية');
        
        $('.permission-group').each(function() {
            var count = $(this).find('.perm-checkbox:checked').length;
            if ($(this).find('.main-perm-checkbox:checked').length > 0) count += 1;
            var totalGroup = $(this).find('.perm-checkbox').length + ($(this).find('.main-perm-checkbox').length > 0 ? 1 : 0);
            $(this).find('.perm-count').text(count + '/' + totalGroup);
        });
    }

    function enableSaveButton() {
        if (!currentUserId) {
            $('#savePermissionsBtn').prop('disabled', true);
            $('#savePermissionsBtn').html('<i class="fas fa-save me-2"></i> حفظ صلاحيات المستخدم');
            return;
        }
        if (!currentUserCanManagePermissions) {
            $('#savePermissionsBtn').prop('disabled', true);
            $('#savePermissionsBtn').html('<i class="fas fa-lock me-2"></i> ليس لديك صلاحية التعديل');
            return;
        }
        if (!currentUserActive) {
            $('#savePermissionsBtn').prop('disabled', true);
            $('#savePermissionsBtn').html('<i class="fas fa-user-slash me-2"></i> المستخدم غير نشط');
            return;
        }
        if (selectedUserIsAdmin && !currentUserIsAdmin) {
            $('#savePermissionsBtn').prop('disabled', true);
            $('#savePermissionsBtn').html('<i class="fas fa-lock me-2"></i> لا يمكن تعديل صلاحيات المدير');
            return;
        }
        $('#savePermissionsBtn').prop('disabled', false);
        $('#savePermissionsBtn').html('<i class="fas fa-save me-2"></i> حفظ صلاحيات المستخدم');
    }

    $('#loadPermissionsBtn').on('click', function() {
        if (currentUserId) loadUserPermissions(currentUserId);
    });

    $('#savePermissionsBtn').on('click', function() {
        if (!currentUserId) {
            Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يرجى اختيار مستخدم أولاً', confirmButtonColor: '#667eea' });
            return;
        }
        if (selectedUserIsAdmin && !currentUserIsAdmin) {
            Swal.fire({ icon: 'error', title: 'غير مصرح', text: 'لا يمكنك تعديل صلاحيات المدير', confirmButtonColor: '#dc3545' });
            return;
        }
        if (!currentUserCanManagePermissions) {
            Swal.fire({ icon: 'error', title: 'غير مصرح', text: 'ليس لديك صلاحية تعديل الصلاحيات', confirmButtonColor: '#dc3545' });
            return;
        }
        if (!currentUserActive) {
            Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'لا يمكن تعديل صلاحيات موظف غير نشط', confirmButtonColor: '#667eea' });
            return;
        }

        var selectedPermissions = [];
        $('.perm-checkbox:checked').each(function() {
            selectedPermissions.push($(this).val());
        });
        $('.main-perm-checkbox:checked').each(function() {
            var permId = $(this).data('perm-id');
            if (permId) selectedPermissions.push(permId.toString());
        });
        selectedPermissions = [...new Set(selectedPermissions)];

        if (selectedPermissions.length === 0) {
            Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يرجى اختيار صلاحية واحدة على الأقل', confirmButtonColor: '#667eea' });
            return;
        }

        var $btn = $(this);
        $btn.addClass('saving');
        $btn.html('<i class="fas fa-spinner fa-spin me-2"></i> جاري الحفظ...');

        var url = '{{ route("permissions.update-user", ["user" => ":userId"]) }}';
        url = url.replace(':userId', currentUserId);

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                _method: 'PUT',
                permissions: selectedPermissions
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'تم الحفظ', text: response.message || 'تم تحديث صلاحيات المستخدم بنجاح', timer: 2000, showConfirmButton: false });
                    if (currentUserId) loadUserPermissions(currentUserId);
                } else {
                    Swal.fire({ icon: 'error', title: 'خطأ', text: response.message || 'حدث خطأ في الحفظ', confirmButtonColor: '#dc3545' });
                }
            },
            error: function(xhr) {
                var errorMsg = 'حدث خطأ في الاتصال بالخادم';
                if (xhr.responseJSON && xhr.responseJSON.message) errorMsg = xhr.responseJSON.message;
                Swal.fire({ icon: 'error', title: 'خطأ', text: errorMsg, confirmButtonColor: '#dc3545' });
            },
            complete: function() {
                $btn.removeClass('saving');
                $btn.html('<i class="fas fa-save me-2"></i> حفظ صلاحيات المستخدم');
            }
        });
    });

    $('#addPermissionForm').on('submit', function(e) {
        e.preventDefault();
        if (!currentUserIsAdmin) {
            Swal.fire({ icon: 'error', title: 'غير مصرح', text: 'إضافة الصلاحيات متاحة للمدراء فقط', confirmButtonColor: '#dc3545' });
            return;
        }
        var name = $('#permissionName').val().trim();
        var group = $('#permissionGroup').val();
        if (!name) {
            Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يرجى إدخال اسم الصلاحية', confirmButtonColor: '#667eea' });
            return;
        }
        var $btn = $('#addPermissionBtn');
        $btn.addClass('saving');
        $btn.html('<i class="fas fa-spinner fa-spin me-2"></i> جاري الإضافة...');
        $.ajax({
            url: '{{ route("permissions.store") }}',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', name: name, group_name: group },
            success: function(response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'تم الإضافة', text: response.message || 'تمت إضافة الصلاحية بنجاح', timer: 1500, showConfirmButton: false }).then(function() { location.reload(); });
                } else {
                    Swal.fire({ icon: 'error', title: 'خطأ', text: response.message || 'حدث خطأ في الإضافة', confirmButtonColor: '#dc3545' });
                }
            },
            error: function(xhr) {
                var errorMsg = 'حدث خطأ في الاتصال بالخادم';
                if (xhr.responseJSON && xhr.responseJSON.message) errorMsg = xhr.responseJSON.message;
                else if (xhr.responseJSON && xhr.responseJSON.errors) errorMsg = Object.values(xhr.responseJSON.errors).join('\n');
                Swal.fire({ icon: 'error', title: 'خطأ', text: errorMsg, confirmButtonColor: '#dc3545' });
            },
            complete: function() {
                $btn.removeClass('saving');
                $btn.html('<i class="fas fa-save me-2"></i> إضافة الصلاحية');
            }
        });
    });

    $(document).on('click', '.permission-group-header', function(e) {
        if ($(e.target).closest('.main-permission-checkbox').length) return;
        $(this).closest('.permission-group').toggleClass('collapsed');
        var body = $(this).next('.permission-group-body');
        if ($(this).closest('.permission-group').hasClass('collapsed')) {
            body.slideUp(200);
        } else {
            body.slideDown(200);
        }
    });

    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'تم بنجاح', text: '{{ session('success') }}', confirmButtonColor: '#667eea', timer: 3000 });
    @endif

    @if($errors->any())
        Swal.fire({ icon: 'error', title: 'خطأ', text: '{{ $errors->first() }}', confirmButtonColor: '#dc3545' });
    @endif

    $('.permission-group').addClass('collapsed');
    $('.permission-group .permission-group-body').hide();
});
</script>

@endsection
@endcan