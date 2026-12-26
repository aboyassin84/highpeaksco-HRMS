@can('الصلاحيات')

@extends('layouts.app')

@section('title', 'إدارة الصلاحيات')

@section('content')
@php
    $permByName = $permissions->keyBy('name');
    $actionKeys = array_keys(\App\Support\HrmsPermission::ACTIONS);
    $actionLabels = \App\Support\HrmsPermission::ACTIONS;
    $currentUserIsAdmin = auth()->user()->role === 'admin';
    $currentUserId = auth()->user()->id;
@endphp
<div class="container-fluid perm-page" dir="rtl">
    <div class="card shadow-lg mb-4 border-0 perm-hero">
        <div class="card-body py-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="mb-0 fw-bold text-white"><i class="fas fa-lock me-2"></i>إدارة الصلاحيات</h4>
                    <p class="mb-0 mt-1 text-white-50 small">لكل صفحة عرض، وإن كان بها إضافة أو تعديل أو إجراء آخر يظهر في عموده</p>
                </div>
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill"><i class="fas fa-users me-1"></i> {{ $users->count() }} مستخدم</span>
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill"><i class="fas fa-tags me-1"></i> {{ $permissions->count() }} صلاحية</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="mb-0 text-primary"><i class="fas fa-user-plus me-2"></i> اختيار المستخدم</h5>
                    <hr class="my-2">
                </div>
                <div class="card-body">
                    <label class="form-label fw-bold text-muted small"><i class="fas fa-user-circle me-1"></i> اختر الموظف</label>
                    <select class="form-select border-0 bg-light" style="border-radius: 12px;" id="userSelect">
                        <option value="">-- اختر الموظف --</option>
                        @foreach ($users as $user)
                            @php
                                $isActive = (trim($user->status ?? 'inactive') == 'active');
                                $isAdmin = ($user->role === 'admin');
                                if (!$isActive) continue;
                                if (!$currentUserIsAdmin && $isAdmin) continue;
                            @endphp
                            <option value="{{ $user->id }}"
                                data-user-name="{{ $user->name }}"
                                data-user-email="{{ $user->email }}"
                                data-user-status="{{ $user->status }}"
                                data-user-role="{{ $user->role }}"
                                data-is-admin="{{ $isAdmin ? 'true' : 'false' }}"
                                data-is-current-user="{{ $user->id == $currentUserId ? 'true' : 'false' }}">
                                {{ $user->name }}
                                @if($isAdmin) [مدير] @endif
                            </option>
                        @endforeach
                    </select>

                    <div id="userInfo" class="d-none mt-3">
                        <div class="d-flex align-items-center p-3 bg-light" style="border-radius: 16px;">
                            <div class="perm-avatar"><i class="fas fa-user-circle fa-2x text-primary"></i></div>
                            <div class="ms-3">
                                <div class="fw-bold" id="selectedUserName">-</div>
                                <div class="text-muted small" id="selectedUserEmail">-</div>
                                <span class="badge mt-1" id="userStatusBadge">نشط</span>
                                <span class="badge mt-1 ms-1 bg-secondary" id="userRoleBadge">موظف</span>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary w-100 mt-3" style="border-radius: 12px; padding: 12px;" id="loadPermissionsBtn" disabled>
                        <i class="fas fa-sync me-2"></i> عرض الصلاحيات
                    </button>
                </div>
            </div>

            @if($currentUserIsAdmin)
            <div class="card shadow-sm border-0 mt-3" style="border-radius: 20px;">
                <div class="card-header text-white" style="background: linear-gradient(135deg, #28a745, #20c997); border-radius: 20px 20px 0 0;">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i> إضافة صلاحية جديدة</h5>
                </div>
                <div class="card-body">
                    <form id="addPermissionForm">
                        @csrf
                        <input type="text" name="name" id="permissionName" class="form-control mb-2" placeholder="اسم الصلاحية" required>
                        <select name="group_name" id="permissionGroup" class="form-select mb-3">
                            <option value="">-- اختر المجموعة --</option>
                            @foreach($screenGroups as $group)
                                <option value="{{ $group['name'] }}">{{ $group['name'] }}</option>
                            @endforeach
                            <option value="عام">عام</option>
                            <option value="غير مصنفة">غير مصنفة</option>
                        </select>
                        <button type="submit" class="btn btn-success w-100" id="addPermissionBtn"><i class="fas fa-save me-2"></i> إضافة الصلاحية</button>
                    </form>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0 text-primary"><i class="fas fa-list-check me-2"></i> صلاحيات المستخدم</h5>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <div class="perm-search-wrap">
                            <i class="fas fa-search"></i>
                            <input type="search" id="permSearch" class="form-control" placeholder="بحث في الصلاحيات والشاشات..." autocomplete="off">
                        </div>
                        <span id="permissionsCount" class="badge perm-count-badge">0 صلاحية</span>
                    </div>
                </div>
                <hr class="my-2">
                <div class="card-body" id="permissionsContainer">
                    <div id="noUserSelected" class="text-center py-5">
                        <i class="fas fa-user-slash fa-4x text-muted opacity-25 mb-3 d-block"></i>
                        <h5 class="text-muted">يرجى اختيار موظف أولاً</h5>
                    </div>

                    <div id="permissionsContent" class="d-none">
                        @foreach($screenGroups as $group)
                            @php
                                $modulePerm = $permByName->get($group['module'] ?? '');
                                $groupPages = $group['pages'] ?? [];
                                $groupTotal = 0;
                                foreach ($groupPages as $page) {
                                    $groupTotal += count($page['actions']);
                                }
                                if ($modulePerm) $groupTotal++;
                            @endphp
                            <div class="perm-group mb-3{{ !empty($group['admin_only']) ? ' perm-group-admin' : '' }}" data-group="{{ $group['name'] }}" data-search="{{ $group['name'] }}">
                                <button type="button" class="perm-group-head">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="fas {{ $group['icon'] ?? 'fa-folder' }}"></i>
                                        <strong>{{ $group['name'] }}</strong>
                                        @if(!empty($group['admin_only']))
                                            <span class="perm-admin-badge">أدمن فقط</span>
                                        @endif
                                        @if($modulePerm)
                                            <label class="perm-module-chip" onclick="event.stopPropagation()">
                                                <input type="checkbox" class="perm-checkbox main-perm-checkbox" value="{{ $modulePerm->id }}">
                                                صلاحية القسم
                                            </label>
                                        @endif
                                    </span>
                                    <span class="d-flex align-items-center gap-2">
                                        <span class="badge bg-light text-dark perm-count">0 / {{ $groupTotal }}</span>
                                        <i class="fas fa-chevron-down perm-caret"></i>
                                    </span>
                                </button>
                                <div class="perm-group-body">
                                    <div class="table-responsive">
                                        <table class="perm-matrix">
                                            <thead>
                                                <tr>
                                                    <th class="text-end">الشاشة</th>
                                                    @foreach($actionLabels as $key => $label)
                                                        <th>{{ $label }}</th>
                                                    @endforeach
                                                    <th>الكل</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($groupPages as $page)
                                                    @php $pageLabel = $page['label'] ?? $page['name']; @endphp
                                                    <tr data-search="{{ $pageLabel }} {{ $page['name'] }}">
                                                        <td class="perm-screen">
                                                            <i class="fas {{ $page['icon'] ?? 'fa-file' }} me-1"></i>
                                                            {{ $pageLabel }}
                                                        </td>
                                                        @foreach($actionKeys as $action)
                                                            @php
                                                                $hasAction = in_array($action, $page['actions'], true);
                                                                $permName = \App\Support\HrmsPermission::actionPermissionName($page['name'], $action);
                                                                $perm = $hasAction ? $permByName->get($permName) : null;
                                                            @endphp
                                                            <td>
                                                                @if($hasAction && $perm)
                                                                    <input type="checkbox" class="perm-checkbox perm-action" value="{{ $perm->id }}" data-row="{{ $page['name'] }}">
                                                                @else
                                                                    <span class="perm-na">—</span>
                                                                @endif
                                                            </td>
                                                        @endforeach
                                                        <td>
                                                            <input type="checkbox" class="perm-row-all" data-row="{{ $page['name'] }}" title="كل إجراءات الصفحة">
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if($extraPermissions->count())
                            <div class="perm-group mb-3" data-search="صلاحيات إضافية">
                                <button type="button" class="perm-group-head">
                                    <span><i class="fas fa-ellipsis me-2"></i><strong>صلاحيات إضافية</strong></span>
                                    <span class="badge bg-light text-dark perm-count">0 / {{ $extraPermissions->count() }}</span>
                                </button>
                                <div class="perm-group-body extra-perms">
                                    @foreach($extraPermissions as $perm)
                                        <label class="extra-chip" data-search="{{ $perm->name }}">
                                            <input type="checkbox" class="perm-checkbox" value="{{ $perm->id }}">
                                            {{ $perm->name }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div id="permSearchEmpty" class="d-none text-center py-4 text-muted">لا توجد صلاحيات مطابقة للبحث</div>
                        <button type="button" class="btn btn-success btn-lg w-100 mt-2" style="border-radius: 16px; padding: 16px;" id="savePermissionsBtn" disabled>
                            <i class="fas fa-save me-2"></i> حفظ صلاحيات المستخدم
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.perm-hero { border-radius: 20px; background: linear-gradient(135deg, #0b1c33 0%, #0a2f52 100%); border-bottom: 3px solid #c9a24b; }
.perm-avatar { width: 55px; height: 55px; border-radius: 14px; display: flex; align-items: center; justify-content: center; background: #eef2ff; }
.perm-count-badge { background: linear-gradient(135deg, #0a2f52, #163a6b); padding: 8px 18px; border-radius: 30px; }
.perm-group { border: 1px solid #e4ecf5; border-radius: 16px; overflow: hidden; }
.perm-group-head {
    width: 100%; display: flex; justify-content: space-between; align-items: center; gap: 12px;
    padding: 12px 16px; border: 0; color: #fff; font-family: Cairo, sans-serif;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
}
.perm-group-admin { border-color: #c9a24b; }
.perm-group-admin .perm-group-head { background: linear-gradient(135deg, #0b1c33, #8a6d2b); }
.perm-admin-badge {
    display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 999px;
    background: #f5d78a; color: #0b1c33; font-size: 11px; font-weight: 800;
}
.perm-group-head .perm-caret { transition: transform .2s; }
.perm-group.collapsed .perm-caret { transform: rotate(-90deg); }
.perm-group.collapsed .perm-group-body { display: none; }
.perm-module-chip {
    display: inline-flex; align-items: center; gap: 6px; margin-inline-start: 8px;
    padding: 3px 10px; border-radius: 999px; background: rgba(255,255,255,.18); font-size: 12px; cursor: pointer;
}
.perm-matrix { width: 100%; border-collapse: collapse; font-family: Cairo, sans-serif; }
.perm-matrix th, .perm-matrix td { text-align: center; padding: 8px 6px; border-bottom: 1px solid #eef2f6; font-size: 13px; }
.perm-matrix thead th { background: #f8fafc; color: #0a2f52; font-weight: 800; white-space: nowrap; }
.perm-matrix .perm-screen { text-align: right; font-weight: 700; color: #0a2f52; white-space: nowrap; }
.perm-matrix input[type=checkbox] { width: 18px; height: 18px; accent-color: #2563eb; cursor: pointer; }
.perm-na { color: #cbd5e1; font-weight: 700; }
.extra-perms { display: flex; flex-wrap: wrap; gap: 8px; padding: 12px; }
.extra-chip { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #fff; border: 1px solid #e4ecf5; border-radius: 999px; font-size: 13px; }
.extra-chip:has(input:checked) { background: #0a2f52; color: #f5d78a; border-color: #0a2f52; }
.perm-group-body { background: #fff; }
.perm-search-wrap { position: relative; min-width: 240px; }
.perm-search-wrap i { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none; }
.perm-search-wrap input { padding-inline-start: 14px; padding-inline-end: 36px; border-radius: 12px; border: 1px solid #e4ecf5; background: #f8fafc; font-family: Cairo, sans-serif; }
.perm-search-wrap input:focus { background: #fff; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.12); }
.perm-group-body tr.perm-row-hidden, .extra-chip.perm-row-hidden { display: none !important; }
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    var currentUserId = null;
    var currentUserActive = false;
    var currentUserIsAdmin = @json($currentUserIsAdmin);
    var currentUserCanManagePermissions = @json(auth()->user()->can('الصلاحيات'));
    var selectedUserIsAdmin = false;

    function updateCounts() {
        var total = $('.perm-checkbox:checked').length;
        $('#permissionsCount').text(total + ' صلاحية');
        $('.perm-group').each(function () {
            var count = $(this).find('.perm-checkbox:checked').length;
            var all = $(this).find('.perm-checkbox').length;
            $(this).find('.perm-count').first().text(count + ' / ' + all);
        });
        $('.perm-row-all').each(function () {
            var row = $(this).data('row');
            var boxes = $('.perm-action[data-row="' + row + '"]');
            var checked = boxes.filter(':checked').length;
            this.checked = boxes.length > 0 && checked === boxes.length;
            this.indeterminate = checked > 0 && checked < boxes.length;
        });
    }

    function enableSaveButton() {
        var $btn = $('#savePermissionsBtn');
        if (!currentUserId || !currentUserCanManagePermissions || !currentUserActive || (selectedUserIsAdmin && !currentUserIsAdmin)) {
            $btn.prop('disabled', true);
            return;
        }
        $btn.prop('disabled', false);
        $btn.html('<i class="fas fa-save me-2"></i> حفظ صلاحيات المستخدم');
    }

    function displayPermissions(ids) {
        $('#noUserSelected').addClass('d-none');
        $('#permissionsContent').removeClass('d-none');
        $('.perm-checkbox').prop('checked', false);
        ids.forEach(function (id) {
            $('.perm-checkbox[value="' + id + '"]').prop('checked', true);
        });
        updateCounts();
        enableSaveButton();
    }

    $('#userSelect').on('change', function () {
        var userId = $(this).val();
        currentUserId = userId;
        if (!userId) {
            $('#userInfo').addClass('d-none');
            $('#loadPermissionsBtn').prop('disabled', true);
            $('#permissionsContent').addClass('d-none');
            $('#noUserSelected').removeClass('d-none');
            $('#savePermissionsBtn').prop('disabled', true);
            return;
        }
        var opt = $(this).find('option:selected');
        selectedUserIsAdmin = opt.data('is-admin') === true || opt.data('is-admin') === 'true';
        currentUserActive = String(opt.data('user-status') || '').toLowerCase() === 'active';
        $('#selectedUserName').text(opt.data('user-name'));
        $('#selectedUserEmail').text(opt.data('user-email'));
        $('#userStatusBadge').toggleClass('bg-success', currentUserActive).toggleClass('bg-danger', !currentUserActive).text(currentUserActive ? 'نشط' : 'غير نشط');
        $('#userRoleBadge').text(selectedUserIsAdmin ? 'مدير' : 'موظف');
        $('#userInfo').removeClass('d-none');
        $('#loadPermissionsBtn').prop('disabled', false);
        loadUserPermissions(userId);
    });

    function loadUserPermissions(userId) {
        if (selectedUserIsAdmin && !currentUserIsAdmin) {
            Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'لا يمكنك عرض صلاحيات المدير' });
            return;
        }
        $.get('{{ url("permissions/user") }}/' + userId, function (response) {
            displayPermissions((response.permissions || []).map(Number));
        }).fail(function () {
            Swal.fire({ icon: 'error', title: 'خطأ', text: 'حدث خطأ في جلب الصلاحيات' });
        });
    }

    $('#loadPermissionsBtn').on('click', function () {
        if (currentUserId) loadUserPermissions(currentUserId);
    });

    $(document).on('click', '.perm-group-head', function (e) {
        if ($(e.target).closest('label, input').length) return;
        $(this).closest('.perm-group').toggleClass('collapsed');
    });

    $(document).on('change', '.perm-row-all', function () {
        $('.perm-action[data-row="' + $(this).data('row') + '"]').prop('checked', this.checked);
        updateCounts();
    });
    $(document).on('change', '.perm-checkbox', updateCounts);

    $('#savePermissionsBtn').on('click', function () {
        if (!currentUserId) return;
        var selected = [];
        $('.perm-checkbox:checked').each(function () { selected.push($(this).val()); });
        if (!selected.length) {
            Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يرجى اختيار صلاحية واحدة على الأقل' });
            return;
        }
        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> جاري الحفظ...');
        $.ajax({
            url: '{{ url("permissions/user") }}/' + currentUserId + '/update',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', _method: 'PUT', permissions: selected },
            success: function (response) {
                Swal.fire({ icon: 'success', title: 'تم الحفظ', text: response.message, timer: 2000, showConfirmButton: false });
                loadUserPermissions(currentUserId);
            },
            error: function (xhr) {
                Swal.fire({ icon: 'error', title: 'خطأ', text: (xhr.responseJSON && xhr.responseJSON.message) || 'حدث خطأ في الحفظ' });
            },
            complete: function () {
                $btn.prop('disabled', false).html('<i class="fas fa-save me-2"></i> حفظ صلاحيات المستخدم');
            }
        });
    });

    $('#addPermissionForm').on('submit', function (e) {
        e.preventDefault();
        $.post('{{ route("permissions.store") }}', {
            _token: '{{ csrf_token() }}',
            name: $('#permissionName').val(),
            group_name: $('#permissionGroup').val()
        }).done(function (response) {
            Swal.fire({ icon: 'success', title: 'تم الإضافة', text: response.message, timer: 1500, showConfirmButton: false }).then(function () { location.reload(); });
        }).fail(function (xhr) {
            Swal.fire({ icon: 'error', title: 'خطأ', text: (xhr.responseJSON && xhr.responseJSON.message) || 'تعذر الإضافة' });
        });
    });

    $('.perm-group').addClass('collapsed');
    $('.perm-group').first().removeClass('collapsed');

    function normalizeSearch(value) {
        return String(value || '').trim().toLowerCase();
    }

    function filterPermissions() {
        var q = normalizeSearch($('#permSearch').val());
        var any = false;
        $('.perm-group').each(function () {
            var $group = $(this);
            var groupHit = !q || normalizeSearch($group.data('search')).indexOf(q) !== -1;
            var hits = 0;
            $group.find('tbody tr').each(function () {
                var hit = !q || groupHit || normalizeSearch($(this).data('search')).indexOf(q) !== -1;
                $(this).toggleClass('perm-row-hidden', !hit);
                if (hit) hits++;
            });
            $group.find('.extra-chip').each(function () {
                var hit = !q || groupHit || normalizeSearch($(this).data('search')).indexOf(q) !== -1;
                $(this).toggleClass('perm-row-hidden', !hit);
                if (hit) hits++;
            });
            var show = !q || groupHit || hits > 0;
            $group.toggle(show);
            if (q && show) $group.removeClass('collapsed');
            if (show) any = true;
        });
        $('#permSearchEmpty').toggleClass('d-none', !q || any);
        if (!q) {
            $('.perm-group').show().addClass('collapsed').first().removeClass('collapsed');
            $('.perm-group tbody tr, .extra-chip').removeClass('perm-row-hidden');
        }
    }

    $('#permSearch').on('input', filterPermissions);
});
</script>
@endpush
@endcan
