@extends('layouts.app')

@section('title', 'نقل المحتويات بين الحاويات')

@section('content')
<div class="container-fluid py-4">
    {{-- رأس الصفحة --}}
    <div class="transfer-header mb-4">
        <div class="header-pattern"></div>
        <div class="row align-items-center position-relative" style="z-index:2">
            <div class="col-md-8">
                <nav aria-label="breadcrumb">
                    <ol class="transfer-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('containers.index') }}"><i class="fas fa-boxes me-1"></i>الحاويات</a></li>
                        <li class="breadcrumb-item active">نقل المحتويات</li>
                    </ol>
                </nav>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="header-icon-box"><i class="fas fa-exchange-alt"></i></div>
                    <div>
                        <h1 class="mb-0 fw-bold text-white" style="font-size:1.6rem">نقل المحتويات بين الحاويات</h1>
                        <p class="text-white-50 mb-0" style="font-size:0.85rem">اسحب المحتويات من حاوية إلى أخرى أو انقر عليها لتحديدها</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('containers.index') }}" class="btn-ghost-light">
                    <i class="fas fa-arrow-right me-2"></i>عودة للحاويات
                </a>
            </div>
        </div>
    </div>

    {{-- خطوات التقدم --}}
    <div class="transfer-steps mb-4">
        <div class="step" id="step1"><div class="step-circle">1</div><div class="step-label">اختر المصدر</div></div>
        <div class="step-line" id="line1"></div>
        <div class="step" id="step2"><div class="step-circle">2</div><div class="step-label">اختر الهدف</div></div>
        <div class="step-line" id="line2"></div>
        <div class="step" id="step3"><div class="step-circle">3</div><div class="step-label">حدد العناصر</div></div>
        <div class="step-line" id="line3"></div>
        <div class="step" id="step4"><div class="step-circle">4</div><div class="step-label">نفّذ النقل</div></div>
    </div>

    {{-- ============================================ --}}
    {{-- ✅ التخطيط الرئيسي - جنب بعض --}}
    {{-- ============================================ --}}
    <div class="transfer-layout">

        {{-- الحاوية المصدر --}}
        <div class="transfer-col">
            <div class="transfer-card target-card">
                <div class="transfer-card-header target-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="card-icon"><i class="fas fa-arrow-left"></i></div>
                        <div>
                            <h5 class="mb-0 text-white fw-bold">إلى (الحاوية الهدف)</h5>
                            <small class="text-white-50">اختر الحاوية التي تريد النقل إليها</small>
                        </div>
                    </div>
                </div>
                <div class="transfer-card-body">
                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="fas fa-bullseye me-1"></i>الحاوية الهدف
                            <span class="required-star">*</span>
                        </label>
                        <div class="custom-select-wrap" id="toSelectWrap">
                            <div class="custom-select-trigger" id="toTrigger">
                                <span class="cs-placeholder" id="toPlaceholder">-- اختر الحاوية الهدف --</span>
                                <span class="cs-value" id="toValue" style="display:none"></span>
                                <i class="fas fa-chevron-down cs-arrow"></i>
                            </div>
                            <div class="custom-select-search">
                                <input type="text" id="toSearch" placeholder="ابحث عن حاوية...">
                            </div>
                            <div class="custom-select-dropdown" id="toDropdown">
                                @foreach($containers as $container)
                                <div class="cs-option" data-value="{{ $container->id }}" data-text="{{ $container->name }} ({{ $container->code }})">
                                    <i class="fas fa-bullseye cs-opt-icon target-opt-icon"></i>
                                    <span>{{ $container->name }} <small class="text-muted">({{ $container->code }})</small></span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <input type="hidden" id="toContainer" value="">
                    </div>

                    <div id="dropZone" class="drop-zone-modern">
                        <div class="drop-zone-inner">
                            <div class="drop-icon-wrap"><i class="fas fa-cloud-upload-alt"></i></div>
                            <p class="mb-0 fw-medium">اسحب العناصر هنا</p>
                            <small>أو انقر على العنصر في القائمة المصدر</small>
                        </div>
                    </div>

                    <div id="selectedSection" class="selected-section" style="display:none">
                        <div class="selected-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-check-double me-1 text-success"></i>المحتويات المختارة
                                </h6>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="count-badge" id="selectedCount">0</span>
                                    <button type="button" class="btn-reset-all" id="resetAllBtn" title="إلغاء الكل">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="selectedList" class="selected-list-modern"></div>
                    </div>

                    <button type="button" class="btn-transfer" id="saveTransferBtn" disabled>
                        <i class="fas fa-paper-plane me-2"></i>حفظ ونقل المحتويات
                    </button>
                </div>
            </div>
        </div>

        {{-- سهم النقل --}}
        <div class="transfer-mid-col">
            <div class="transfer-arrow-container" id="transferArrow" style="opacity:0.2">
                <div class="transfer-arrow"><i class="fas fa-long-arrow-alt-left"></i></div>
                <small class="text-muted fw-bold d-block mt-1">نقل</small>
            </div>
        </div>

        {{-- الحاوية الهدف --}}
        <div class="transfer-col">
            <div class="transfer-card source-card">
                <div class="transfer-card-header source-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="card-icon"><i class="fas fa-arrow-right"></i></div>
                        <div>
                            <h5 class="mb-0 text-white fw-bold">من (الحاوية المصدر)</h5>
                            <small class="text-white-50">اختر الحاوية التي تريد النقل منها</small>
                        </div>
                    </div>
                </div>
                <div class="transfer-card-body">
                    <div class="form-group-modern">
                        <label class="form-label-modern">
                            <i class="fas fa-box me-1"></i>الحاوية المصدر
                            <span class="required-star">*</span>
                        </label>
                        <div class="custom-select-wrap" id="fromSelectWrap">
                            <div class="custom-select-trigger" id="fromTrigger">
                                <span class="cs-placeholder" id="fromPlaceholder">-- اختر الحاوية المصدر --</span>
                                <span class="cs-value" id="fromValue" style="display:none"></span>
                                <i class="fas fa-chevron-down cs-arrow"></i>
                            </div>
                            <div class="custom-select-search">
                                <input type="text" id="fromSearch" placeholder="ابحث عن حاوية...">
                            </div>
                            <div class="custom-select-dropdown" id="fromDropdown">
                                @foreach($containers as $container)
                                <div class="cs-option" data-value="{{ $container->id }}" data-text="{{ $container->name }} ({{ $container->code }})">
                                    <i class="fas fa-box cs-opt-icon source-opt-icon"></i>
                                    <span>{{ $container->name }} <small class="text-muted">({{ $container->code }})</small></span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <input type="hidden" id="fromContainer" value="">
                    </div>

                    <div id="sourceContents" class="source-contents">
                        <div class="empty-placeholder">
                            <div class="empty-icon-wrap"><i class="fas fa-inbox"></i></div>
                            <p class="mb-1 fw-medium">اختر حاوية لعرض محتوياتها</p>
                            <small class="text-muted">ستظهر جميع العناصر القابلة للنقل</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- معلومات إضافية --}}
    <div class="transfer-card info-card mt-4">
        <div class="transfer-card-body">
            <div class="info-card-title"><i class="fas fa-cog me-1"></i>تفاصيل عملية النقل</div>
            <div class="info-row-layout">
                <div class="info-col">
                    <div class="form-group-modern mb-0">
                        <label class="form-label-modern"><i class="fas fa-calendar-alt me-1"></i>تاريخ النقل <span class="required-star">*</span></label>
                        <input type="date" id="transferDate" class="form-control-modern" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="info-col">
                    <div class="form-group-modern mb-0">
                        <label class="form-label-modern"><i class="fas fa-tag me-1"></i>سبب النقل</label>
                        <input type="text" id="transferReason" class="form-control-modern" placeholder="مثال: إعادة توزيع">
                    </div>
                </div>
                <div class="info-col">
                    <div class="form-group-modern mb-0">
                        <label class="form-label-modern"><i class="fas fa-comment me-1"></i>ملاحظات</label>
                        <input type="text" id="transferNotes" class="form-control-modern" placeholder="أي ملاحظات إضافية">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('containers.transfers.transferSelected') }}" id="transferForm" style="display:none">
    @csrf
    <input type="hidden" name="from_container_id" id="hiddenFrom">
    <input type="hidden" name="to_container_id" id="hiddenTo">
    <input type="hidden" name="transfer_date" id="hiddenDate">
    <input type="hidden" name="transfer_reason" id="hiddenReason">
    <input type="hidden" name="notes" id="hiddenNotes">
    <input type="hidden" name="items" id="hiddenItems">
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // =============================================
    // ✅ المتغيرات العامة
    // =============================================
    let openDropdown = null;
    let selectedItems = [];
    let allContentsData = {};

    // =============================================
    // ✅ القائمة المنسدلة المخصصة
    // =============================================
    const fromTrigger = document.getElementById('fromTrigger');
    const toTrigger = document.getElementById('toTrigger');
    const fromSearch = document.getElementById('fromSearch');
    const toSearch = document.getElementById('toSearch');
    const fromDropdown = document.getElementById('fromDropdown');
    const toDropdown = document.getElementById('toDropdown');
    const fromWrap = document.getElementById('fromSelectWrap');
    const toWrap = document.getElementById('toSelectWrap');

    fromTrigger.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleDropdown('from');
    });

    toTrigger.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleDropdown('to');
    });

    fromSearch.addEventListener('input', function() { filterOptions('from'); });
    toSearch.addEventListener('input', function() { filterOptions('to'); });

    // ربط خيارات المصدر
    fromDropdown.querySelectorAll('.cs-option').forEach(function(opt) {
        opt.addEventListener('click', function(e) {
            e.stopPropagation();
            pickOption(this, 'from');
        });
    });

    // ربط خيارات الهدف
    toDropdown.querySelectorAll('.cs-option').forEach(function(opt) {
        opt.addEventListener('click', function(e) {
            e.stopPropagation();
            pickOption(this, 'to');
        });
    });

    function toggleDropdown(type) {
        const otherType = type === 'from' ? 'to' : 'from';
        closeDropdown(otherType);

        const wrap = type === 'from' ? fromWrap : toWrap;
        const dropdown = type === 'from' ? fromDropdown : toDropdown;
        const search = type === 'from' ? fromSearch : toSearch;

        if (dropdown.classList.contains('is-open')) {
            closeDropdown(type);
        } else {
            dropdown.classList.add('is-open');
            wrap.classList.add('is-focused');
            search.value = '';
            filterOptions(type);
            setTimeout(() => search.focus(), 50);
            openDropdown = type;
        }
    }

    function closeDropdown(type) {
        const wrap = type === 'from' ? fromWrap : toWrap;
        const dropdown = type === 'from' ? fromDropdown : toDropdown;
        dropdown.classList.remove('is-open');
        wrap.classList.remove('is-focused');
        if (openDropdown === type) openDropdown = null;
    }

    function filterOptions(type) {
        const search = type === 'from' ? fromSearch : toSearch;
        const dropdown = type === 'from' ? fromDropdown : toDropdown;
        const query = search.value.trim().toLowerCase();
        dropdown.querySelectorAll('.cs-option').forEach(function(opt) {
            const text = (opt.getAttribute('data-text') || '').toLowerCase();
            opt.style.display = text.includes(query) ? '' : 'none';
        });
    }

    function pickOption(el, type) {
        const value = el.getAttribute('data-value');
        const text = el.getAttribute('data-text');

        const hidden = document.getElementById(type + 'Container');
        const placeholder = document.getElementById(type + 'Placeholder');
        const valueSpan = document.getElementById(type + 'Value');
        const dropdown = type === 'from' ? fromDropdown : toDropdown;
        const wrap = type === 'from' ? fromWrap : toWrap;

        hidden.value = value;
        placeholder.style.display = 'none';
        valueSpan.style.display = '';
        valueSpan.innerHTML = '<i class="fas fa-check-circle me-1 text-success"></i>' + text;

        dropdown.querySelectorAll('.cs-option').forEach(function(o) { o.classList.remove('is-selected'); });
        el.classList.add('is-selected');

        closeDropdown(type);
        wrap.classList.add('has-value');

        // ✅ تحميل المحتويات عند اختيار المصدر
        if (type === 'from') {
            loadSourceContents(value);
        }
        updateSteps();
        updateTransferBtn();
    }

    // إغلاق القوائم عند النقر خارجها
    document.addEventListener('click', function(e) {
        if (openDropdown) {
            const wrap = openDropdown === 'from' ? fromWrap : toWrap;
            if (wrap && !wrap.contains(e.target)) {
                closeDropdown(openDropdown);
            }
        }
    });

    // =============================================
    // ✅ تحميل محتويات المصدر
    // =============================================
function loadSourceContents(containerId) {
    const sourceDiv = document.getElementById('sourceContents');
    selectedItems = [];
    updateSelectedList();
    updateSteps();
    updateTransferBtn();

    if (!containerId) {
        sourceDiv.innerHTML = '<div class="empty-placeholder"><div class="empty-icon-wrap"><i class="fas fa-inbox"></i></div><p class="mb-1 fw-medium">اختر حاوية لعرض محتوياتها</p><small class="text-muted">ستظهر جميع العناصر القابلة للنقل</small></div>';
        return;
    }

    sourceDiv.innerHTML = '<div class="loading-placeholder"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 text-muted mb-0">جاري تحميل المحتويات...</p></div>';

    // ✅ ✅ ✅ أضف credentials: 'include'
    fetch('{{ url('/containers/transfers/get-contents') }}/' + containerId, {
        credentials: 'include'
    })
    .then(function(r) {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
    })
    .then(function(data) {
        console.log('✅ البيانات المستلمة:', data);
        
        allContentsData = {};
        data.forEach(function(item) { allContentsData[item.id] = item; });

        if (data.length === 0) {
            sourceDiv.innerHTML = '<div class="empty-placeholder"><div class="empty-icon-wrap warning"><i class="fas fa-box-open"></i></div><p class="mb-1 fw-medium">لا توجد محتويات</p><small class="text-muted">هذه الحاوية فارغة</small></div>';
            return;
        }

        var html = '<div class="source-toolbar"><div class="source-count"><i class="fas fa-layer-group me-1"></i><strong>' + data.length + '</strong> عنصر</div><div class="source-hint"><i class="fas fa-hand-pointer me-1"></i>انقر أو اسحب للنقل</div></div><div class="items-list" id="contentList">';

        data.forEach(function(item) {
            var sc = item.status === 'active' ? 'success' : 'warning';
            var st = item.status === 'active' ? 'نشط' : 'غير نشط';
            
            // ✅ معالجة الصورة
            var img = '';
            if (item.images && item.images.length > 0) {
                img = '<img src="{{ asset('storage') }}/' + item.images[0] + '" alt="" class="item-thumb" onerror="this.outerHTML=\'<div class=item-thumb-placeholder><i class=fas fa-box></i></div>\'">';
            } else {
                img = '<div class="item-thumb-placeholder"><i class="fas fa-box"></i></div>';
            }

            // ✅ معالجة المواصفات
            var specText = '';
            if (item.specifications) {
                specText = item.specifications.length > 50 ? item.specifications.substring(0, 50) + '...' : item.specifications;
            }

            var catName = item.category ? item.category.name : 'غير مصنف';

            html += '<div class="item-row" draggable="true" data-id="' + item.id + '">' +
                '<div class="item-check"><div class="check-circle" id="check-' + item.id + '"><i class="fas fa-check"></i></div></div>' +
                img +
                '<div class="item-info">' +
                    '<div class="item-name-row"><strong>' + item.name + '</strong><div class="item-badges"><span class="mini-badge info">' + item.quantity + '</span><span class="mini-badge ' + sc + '">' + st + '</span></div></div>' +
                    '<div class="item-meta"><span><i class="fas fa-tag me-1"></i>' + catName + '</span>' +
                    (specText ? '<span class="item-spec">' + specText + '</span>' : '') +
                    '</div>' +
                '</div>' +
            '</div>';
        });

        html += '</div>';
        sourceDiv.innerHTML = html;

        // ربط الأحداث ديناميكياً
        document.querySelectorAll('.item-row').forEach(function(el) {
            var itemId = el.getAttribute('data-id');

            el.addEventListener('click', function() {
                toggleSelectItem(parseInt(itemId));
            });

            el.addEventListener('dragstart', function(e) {
                e.dataTransfer.setData('text/plain', itemId);
                this.classList.add('is-dragging');
            });
            el.addEventListener('dragend', function() {
                this.classList.remove('is-dragging');
            });
        });
    })
    .catch(function(error) {
        console.error('❌ خطأ:', error);
        sourceDiv.innerHTML = '<div class="empty-placeholder"><div class="empty-icon-wrap danger"><i class="fas fa-exclamation-triangle"></i></div><p class="mb-1 fw-medium text-danger">حدث خطأ: ' + error.message + '</p><small class="text-muted">حاول مرة أخرى</small></div>';
    });
}
// =============================================
    // ✅ منطقة الإسقاط
    // =============================================
    var dz = document.getElementById('dropZone');
    dz.addEventListener('dragover', function(e) { e.preventDefault(); this.classList.add('is-over'); });
    dz.addEventListener('dragleave', function(e) { e.preventDefault(); this.classList.remove('is-over'); });
    dz.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('is-over');
        var id = parseInt(e.dataTransfer.getData('text/plain'));
        if (id) addToSelected(id);
    });

    // =============================================
    // ✅ تحديد / إلغاء
    // =============================================
    function toggleSelectItem(id) {
        if (!validateContainers()) return;
        var idx = selectedItems.indexOf(id);
        if (idx > -1) {
            selectedItems.splice(idx, 1);
            refreshUI();
        } else {
            addToSelected(id);
        }
    }

    function addToSelected(id) {
        if (!validateContainers()) return;
        if (!selectedItems.includes(id)) {
            selectedItems.push(id);
            refreshUI();
        }
    }

    function validateContainers() {
        var f = document.getElementById('fromContainer').value;
        var t = document.getElementById('toContainer').value;
        if (!f) { showToast('اختر الحاوية المصدر أولاً', 'warning'); return false; }
        if (!t) { showToast('اختر الحاوية الهدف أولاً', 'warning'); return false; }
        if (f === t) { showToast('لا يمكن النقل لنفس الحاوية', 'danger'); return false; }
        return true;
    }

    // =============================================
    // ✅ تحديث الواجهة
    // =============================================
    function refreshUI() {
        updateSelectedList();
        updateSourceItems();
        updateSteps();
        updateTransferBtn();
    }

function updateSelectedList() {
    var list = document.getElementById('selectedList');
    var count = document.getElementById('selectedCount');
    var section = document.getElementById('selectedSection');
    count.textContent = selectedItems.length;
    section.style.display = selectedItems.length > 0 ? 'block' : 'none';
    if (selectedItems.length === 0) { list.innerHTML = ''; return; }

    var html = '';
    selectedItems.forEach(function(id) {
        var item = allContentsData[id];
        if (!item) return;
        
        var img = '';
        if (item.images && item.images.length > 0) {
            img = '<img src="{{ asset('storage') }}/' + item.images[0] + '" alt="" class="item-thumb-sm" onerror="this.outerHTML=\'<div class=item-thumb-ph-sm><i class=fas fa-box></i></div>\'">';
        } else {
            img = '<div class="item-thumb-ph-sm"><i class="fas fa-box"></i></div>';
        }
        
        var sc = item.status === 'active' ? 'success' : 'warning';
        var st = item.status === 'active' ? 'نشط' : 'غير نشط';
        var catName = item.category ? item.category.name : 'غير مصنف';
        var specText = '';
        if (item.specifications) {
            specText = item.specifications.length > 40 ? item.specifications.substring(0, 40) + '...' : item.specifications;
        }

        html += '<div class="selected-row">' +
            '<div class="d-flex align-items-center gap-2" style="flex:1;min-width:0">' +
                img +
                '<div style="min-width:0">' +
                    '<strong class="d-block text-truncate" style="font-size:0.82rem">' + item.name + '</strong>' +
                    '<div class="d-flex align-items-center gap-1 flex-wrap">' +
                        '<small class="text-muted">' + catName + '</small>' +
                        '<span class="mini-badge ' + sc + '" style="font-size:0.55rem;padding:1px 6px;">' + st + '</span>' +
                        '<span class="mini-badge info" style="font-size:0.55rem;padding:1px 6px;">' + item.quantity + '</span>' +
                    '</div>' +
                    (specText ? '<small class="text-muted d-block text-truncate" style="font-size:0.65rem;max-width:120px;">' + specText + '</small>' : '') +
                '</div>' +
            '</div>' +
            '<button type="button" class="btn-remove-item" data-remove-id="' + id + '"><i class="fas fa-times"></i></button>' +
        '</div>';
    });
    list.innerHTML = html;

    list.querySelectorAll('.btn-remove-item').forEach(function(btn) {
        btn.addEventListener('click', function() {
            removeSelectedItem(parseInt(this.getAttribute('data-remove-id')));
        });
    });
}
    function updateSourceItems() {
        document.querySelectorAll('.item-row').forEach(function(el) {
            var id = parseInt(el.getAttribute('data-id'));
            var chk = document.getElementById('check-' + id);
            if (selectedItems.includes(id)) {
                el.classList.add('is-selected');
                el.style.display = 'none';
                if (chk) chk.classList.add('checked');
            } else {
                el.classList.remove('is-selected');
                el.style.display = '';
                if (chk) chk.classList.remove('checked');
            }
        });
    }

    function removeSelectedItem(id) {
        var i = selectedItems.indexOf(id);
        if (i > -1) selectedItems.splice(i, 1);
        refreshUI();
    }

    document.getElementById('resetAllBtn').addEventListener('click', function() {
        if (selectedItems.length === 0) return;
        selectedItems = [];
        refreshUI();
    });

    function updateTransferBtn() {
        var btn = document.getElementById('saveTransferBtn');
        var arrow = document.getElementById('transferArrow');
        var r = selectedItems.length > 0;
        btn.disabled = !r;
        if (arrow) arrow.style.opacity = r ? '1' : '0.2';
    }

    // =============================================
    // ✅ خطوات التقدم
    // =============================================
    function updateSteps() {
        var f = document.getElementById('fromContainer').value;
        var t = document.getElementById('toContainer').value;
        var has = selectedItems.length > 0;
        setStep(1, !!f); setStep(2, !!t); setLine(1, !!f); setLine(2, !!f && !!t);
        setStep(3, has); setLine(3, has); setStep(4, false);
    }
    function setStep(n, a) { var e = document.getElementById('step'+n); if(e) { if(a) e.classList.add('active'); else e.classList.remove('active'); } }
    function setLine(n, a) { var e = document.getElementById('line'+n); if(e) { if(a) e.classList.add('active'); else e.classList.remove('active'); } }

    // =============================================
    // ✅ حفظ النقل
    // =============================================
    document.getElementById('saveTransferBtn').addEventListener('click', function() {
        if (!validateContainers()) return;
        if (selectedItems.length === 0) { showToast('اختر عنصراً واحداً على الأقل', 'warning'); return; }
        if (!confirm('هل أنت متأكد من نقل ' + selectedItems.length + ' عنصر؟')) return;

        document.getElementById('hiddenFrom').value = document.getElementById('fromContainer').value;
        document.getElementById('hiddenTo').value = document.getElementById('toContainer').value;
        document.getElementById('hiddenDate').value = document.getElementById('transferDate').value;
        document.getElementById('hiddenReason').value = document.getElementById('transferReason').value;
        document.getElementById('hiddenNotes').value = document.getElementById('transferNotes').value;
        document.getElementById('hiddenItems').value = JSON.stringify(selectedItems);

        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري النقل...';
        document.getElementById('transferForm').submit();
    });

    // =============================================
    // ✅ Toast
    // =============================================
    function showToast(msg, type) {
        var c = { warning:'#f59e0b', danger:'#ef4444', success:'#22c55e', info:'#3b82f6' };
        var ic = { warning:'exclamation-triangle', danger:'exclamation-circle', info:'info-circle', success:'check-circle' };
        var t = document.createElement('div');
        t.style.cssText = 'position:fixed;top:24px;left:50%;transform:translateX(-50%);z-index:9999;background:' + (c[type]||c.info) + ';color:#fff;padding:12px 28px;border-radius:12px;font-size:14px;font-weight:600;box-shadow:0 10px 30px rgba(0,0,0,0.2);transition:all 0.3s;opacity:0;direction:rtl;font-family:Segoe UI,Tahoma,sans-serif;';
        t.innerHTML = '<i class="fas fa-' + (ic[type]||ic.info) + ' me-2"></i>' + msg;
        document.body.appendChild(t);
        requestAnimationFrame(function() { t.style.opacity = '1'; });
        setTimeout(function() { t.style.opacity = '0'; setTimeout(function() { t.remove(); }, 300); }, 2500);
    }

});
</script>

<style>
/* =============================================
   ✅ رأس الصفحة
   ============================================= */
.transfer-header {
    background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%);
    border-radius: 1.25rem; padding: 1.75rem 2rem;
    position: relative; overflow: hidden;
    box-shadow: 0 20px 50px -12px rgba(0,0,0,0.5);
}
.header-pattern {
    position: absolute; inset: 0;
    background-image: radial-gradient(circle at 20% 80%, rgba(102,126,234,0.15) 0%, transparent 50%),
                      radial-gradient(circle at 80% 20%, rgba(118,75,162,0.12) 0%, transparent 50%);
}
.header-icon-box {
    width: 48px; height: 48px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 14px; display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1.2rem; box-shadow: 0 4px 15px rgba(102,126,234,0.4); flex-shrink: 0;
}
.transfer-breadcrumb { background: transparent; padding: 0; margin-bottom: 0.5rem; list-style: none; display: flex; gap: 8px; }
.transfer-breadcrumb .breadcrumb-item { color: rgba(255,255,255,0.5); font-size: 0.82rem; }
.transfer-breadcrumb .breadcrumb-item a { color: rgba(255,255,255,0.6); text-decoration: none; }
.transfer-breadcrumb .breadcrumb-item a:hover { color: #fff; }
.transfer-breadcrumb .breadcrumb-item.active { color: rgba(255,255,255,0.9); }
.btn-ghost-light {
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);
    color: #fff; padding: 8px 20px; border-radius: 10px; font-size: 0.85rem;
    text-decoration: none; transition: all 0.2s; display: inline-flex; align-items: center;
}
.btn-ghost-light:hover { background: rgba(255,255,255,0.2); color: #fff; }

/* =============================================
   ✅ خطوات التقدم
   ============================================= */
.transfer-steps { display: flex; align-items: center; justify-content: center; gap: 0; padding: 0 2rem; }
.step { display: flex; flex-direction: column; align-items: center; gap: 6px; }
.step-circle {
    width: 38px; height: 38px; border-radius: 50%;
    background: #e5e7eb; color: #9ca3af;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 0.9rem; transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
}
.step.active .step-circle {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff; box-shadow: 0 4px 15px rgba(102,126,234,0.4); transform: scale(1.1);
}
.step-label { font-size: 0.72rem; color: #9ca3af; font-weight: 600; white-space: nowrap; transition: color 0.3s; }
.step.active .step-label { color: #4f46e5; }
.step-line {
    flex: 1; height: 3px; background: #e5e7eb; border-radius: 3px;
    margin: 0 8px; margin-bottom: 22px; transition: all 0.4s; max-width: 80px;
}
.step-line.active { background: linear-gradient(90deg, #667eea, #764ba2); }

/* =============================================
   ✅ التخطيط الرئيسي - Flexbox مباشر
   ============================================= */
.transfer-layout {
    display: flex;
    flex-direction: row-reverse;
    align-items: stretch;
    gap: 0;
    width: 100%;
}
.transfer-col { flex: 1 1 0%; min-width: 0; }
.transfer-mid-col { flex: 0 0 auto; display: flex; align-items: center; justify-content: center; padding: 0 12px; }

/* =============================================
   ✅ البطاقات
   ============================================= */
.transfer-card {
    background: #fff; border-radius: 1.25rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 8px 24px rgba(0,0,0,0.06);
    overflow: hidden; height: 100%;
    border: 1px solid rgba(0,0,0,0.04); transition: box-shadow 0.3s;
    display: flex; flex-direction: column;
}
.transfer-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.06), 0 16px 40px rgba(0,0,0,0.1); }
.transfer-card-header { padding: 1.25rem 1.5rem; flex-shrink: 0; }
.source-header { background: linear-gradient(135deg, #4f46e5, #7c3aed); }
.target-header { background: linear-gradient(135deg, #059669, #10b981); }
.card-icon {
    width: 40px; height: 40px; border-radius: 10px;
    background: rgba(255,255,255,0.2); display: flex;
    align-items: center; justify-content: center; color: #fff; font-size: 1rem; flex-shrink: 0;
}
.transfer-card-body { padding: 1.25rem 1.5rem; flex: 1; display: flex; flex-direction: column; }
.info-card-title {
    font-size: 0.9rem; font-weight: 700; color: #374151;
    margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #f3f4f6;
}
.info-row-layout { display: flex; flex-direction: row-reverse; gap: 16px; }
.info-col { flex: 1 1 0%; min-width: 0; }

/* =============================================
   ✅ القائمة المنسدلة المخصصة
   ============================================= */
.custom-select-wrap { position: relative; z-index: 50; }
.custom-select-trigger {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.7rem 1rem; border: 2px solid #e5e7eb;
    border-radius: 0.75rem; background: #fff; cursor: pointer;
    transition: all 0.2s; min-height: 46px;
}
.custom-select-trigger:hover { border-color: #c7d2fe; }
.custom-select-wrap.is-focused .custom-select-trigger { border-color: #667eea; box-shadow: 0 0 0 4px rgba(102,126,234,0.1); }
.custom-select-wrap.has-value .custom-select-trigger { border-color: #10b981; background: #f0fdf4; }
.cs-placeholder { color: #9ca3af; font-size: 0.9rem; }
.cs-value { color: #1e293b; font-size: 0.9rem; font-weight: 600; }
.cs-arrow { color: #9ca3af; font-size: 0.75rem; transition: transform 0.2s; margin-right: 8px; }
.custom-select-wrap.is-focused .cs-arrow { transform: rotate(180deg); color: #667eea; }
.custom-select-search { display: none; padding: 8px 10px 4px; }
.custom-select-wrap.is-focused .custom-select-search { display: block; }
.custom-select-search input {
    width: 100%; padding: 8px 12px; border: 1.5px solid #e5e7eb;
    border-radius: 8px; font-size: 0.85rem; outline: none;
    transition: border-color 0.2s; font-family: 'Segoe UI', Tahoma, sans-serif;
}
.custom-select-search input:focus { border-color: #667eea; }
.custom-select-dropdown {
    display: none; position: absolute; top: 100%; left: 0; right: 0;
    background: #fff; border: 2px solid #e5e7eb; border-top: none;
    border-radius: 0 0 0.75rem 0.75rem; max-height: 220px;
    overflow-y: auto; box-shadow: 0 12px 36px rgba(0,0,0,0.12); z-index: 100;
}
.custom-select-dropdown.is-open { display: block; }
.custom-select-dropdown::-webkit-scrollbar { width: 5px; }
.custom-select-dropdown::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 5px; }
.cs-option {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 14px; cursor: pointer; transition: all 0.15s;
    border-bottom: 1px solid #f8fafc; font-size: 0.88rem; color: #374151;
}
.cs-option:last-child { border-bottom: none; }
.cs-option:hover { background: #f0f4ff; color: #4f46e5; }
.cs-option.is-selected { background: #eff6ff; color: #4f46e5; font-weight: 600; }
.cs-opt-icon { font-size: 0.8rem; width: 20px; text-align: center; }
.source-opt-icon { color: #6366f1; }
.target-opt-icon { color: #059669; }

/* =============================================
   ✅ حقول الإدخال
   ============================================= */
.form-group-modern { margin-bottom: 1rem; }
.form-label-modern { display: block; font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 0.4rem; }
.required-star { color: #ef4444; margin-right: 2px; }
.form-control-modern {
    width: 100%; padding: 0.7rem 1rem; border: 2px solid #e5e7eb;
    border-radius: 0.75rem; font-size: 0.9rem; color: #1e293b;
    background: #fff; transition: all 0.2s; outline: none;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}
.form-control-modern:focus { border-color: #667eea; box-shadow: 0 0 0 4px rgba(102,126,234,0.1); }

/* =============================================
   ✅ قائمة العناصر المصدر
   ============================================= */
.source-contents { min-height: 200px; flex: 1; }
.source-toolbar {
    display: flex; justify-content: space-between; align-items: center;
    padding: 0.6rem 0.75rem; background: #f8fafc;
    border-radius: 0.6rem; margin-bottom: 0.75rem; border: 1px solid #f1f5f9;
}
.source-count { font-size: 0.82rem; color: #4f46e5; }
.source-hint { font-size: 0.75rem; color: #94a3b8; }
.items-list { display: flex; flex-direction: column; gap: 6px; max-height: 380px; overflow-y: auto; }
.items-list::-webkit-scrollbar { width: 4px; }
.items-list::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
.item-row {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.65rem 0.75rem; border-radius: 0.75rem;
    border: 1.5px solid #f1f5f9; background: #fff;
    cursor: grab; transition: all 0.2s; user-select: none;
}
.item-row:hover { border-color: #c7d2fe; background: #fafaff; transform: translateX(4px); }
.item-row:active { cursor: grabbing; }
.item-row.is-dragging { opacity: 0.4; transform: scale(0.97); }
.item-row.is-selected { display: none !important; }
.item-check { flex-shrink: 0; }
.check-circle {
    width: 24px; height: 24px; border-radius: 50%;
    border: 2px solid #d1d5db; display: flex;
    align-items: center; justify-content: center;
    transition: all 0.2s; font-size: 0.65rem; color: transparent;
}
.item-row:hover .check-circle { border-color: #667eea; }
.check-circle.checked { background: #10b981; border-color: #10b981; color: #fff; }
.item-thumb { width: 44px; height: 44px; border-radius: 0.5rem; object-fit: cover; border: 1px solid #e5e7eb; flex-shrink: 0; }
.item-thumb-placeholder {
    width: 44px; height: 44px; border-radius: 0.5rem;
    background: #f3f4f6; display: flex; align-items: center;
    justify-content: center; color: #9ca3af; font-size: 1rem;
    border: 1px solid #e5e7eb; flex-shrink: 0;
}
.item-info { flex: 1; min-width: 0; }
.item-name-row { display: flex; justify-content: space-between; align-items: start; gap: 8px; }
.item-name-row strong { font-size: 0.88rem; color: #1e293b; }
.item-badges { display: flex; gap: 4px; flex-shrink: 0; }
.mini-badge { font-size: 0.68rem; font-weight: 700; padding: 2px 8px; border-radius: 20px; white-space: nowrap; }
.mini-badge.info { background: #dbeafe; color: #1d4ed8; }
.mini-badge.success { background: #d1fae5; color: #059669; }
.mini-badge.warning { background: #fef3c7; color: #d97706; }
.item-meta { display: flex; gap: 12px; margin-top: 3px; font-size: 0.75rem; color: #94a3b8; }
.item-spec { color: #b0b8c4; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

/* =============================================
   ✅ منطقة الإسقاط
   ============================================= */
.drop-zone-modern {
    border: 2.5px dashed #d1d5db; border-radius: 1rem;
    padding: 1.5rem 1rem; text-align: center;
    transition: all 0.3s; background: #fafbfc;
    min-height: 100px; display: flex; align-items: center; justify-content: center;
}
.drop-zone-modern.is-over { border-color: #10b981; background: #ecfdf5; transform: scale(1.02); box-shadow: 0 0 0 6px rgba(16,185,129,0.1); }
.drop-icon-wrap {
    width: 50px; height: 50px; border-radius: 50%;
    background: #f3f4f6; display: flex; align-items: center;
    justify-content: center; margin: 0 auto 8px;
    color: #9ca3af; font-size: 1.3rem; transition: all 0.3s;
}
.drop-zone-modern.is-over .drop-icon-wrap { background: #d1fae5; color: #059669; transform: scale(1.15); }
.drop-zone-modern p { font-size: 0.85rem; color: #6b7280; font-weight: 600; }
.drop-zone-modern small { font-size: 0.75rem; color: #9ca3af; }

/* =============================================
   ✅ القائمة المختارة
   ============================================= */
.selected-section { margin-top: 1rem; }
.selected-header { padding: 0.6rem 0; margin-bottom: 0.5rem; }
.count-badge {
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff; font-size: 0.75rem; font-weight: 700;
    padding: 2px 10px; border-radius: 20px; min-width: 28px; text-align: center;
}
.btn-reset-all {
    width: 28px; height: 28px; border-radius: 50%;
    border: 1.5px solid #fca5a5; background: #fff;
    color: #ef4444; cursor: pointer; font-size: 0.7rem;
    display: flex; align-items: center; justify-content: center; transition: all 0.2s;
}
.btn-reset-all:hover { background: #fef2f2; border-color: #ef4444; }
.selected-list-modern {
    display: flex; flex-direction: column; gap: 4px;
    max-height: 200px; overflow-y: auto;
    padding: 4px; background: #f9fafb;
    border: 1px solid #f1f5f9; border-radius: 0.75rem;
}
.selected-list-modern::-webkit-scrollbar { width: 3px; }
.selected-list-modern::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
.selected-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.45rem 0.6rem; background: #fff;
    border-radius: 0.5rem; border: 1px solid #f1f5f9; transition: all 0.15s;
}
.selected-row:hover { border-color: #fecaca; background: #fff5f5; }
.item-thumb-sm { width: 32px; height: 32px; border-radius: 0.35rem; object-fit: cover; border: 1px solid #e5e7eb; flex-shrink: 0; }
.item-thumb-ph-sm {
    width: 32px; height: 32px; border-radius: 0.35rem;
    background: #f3f4f6; display: flex; align-items: center;
    justify-content: center; color: #9ca3af; font-size: 0.75rem;
    border: 1px solid #e5e7eb; flex-shrink: 0;
}
.btn-remove-item {
    width: 26px; height: 26px; border-radius: 50%;
    border: none; background: transparent; color: #9ca3af;
    cursor: pointer; font-size: 0.7rem; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; transition: all 0.2s;
}
.btn-remove-item:hover { background: #fee2e2; color: #ef4444; }

/* =============================================
   ✅ زر النقل
   ============================================= */
.btn-transfer {
    width: 100%; padding: 0.85rem; border: none;
    background: linear-gradient(135deg, #059669, #10b981);
    color: #fff; font-size: 0.95rem; font-weight: 700;
    border-radius: 0.85rem; cursor: pointer;
    transition: all 0.3s; margin-top: 1rem;
    box-shadow: 0 4px 15px rgba(5,150,105,0.3);
    font-family: 'Segoe UI', Tahoma, sans-serif;
}
.btn-transfer:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(5,150,105,0.4); }
.btn-transfer:active:not(:disabled) { transform: translateY(0); }
.btn-transfer:disabled { background: #d1d5db; color: #9ca3af; box-shadow: none; cursor: not-allowed; }

/* =============================================
   ✅ سهم النقل
   ============================================= */
.transfer-arrow-container { text-align: center; transition: opacity 0.4s; }
.transfer-arrow {
    width: 48px; height: 48px; border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1.3rem; box-shadow: 0 4px 15px rgba(102,126,234,0.3);
    animation: arrowPulse 2s ease-in-out infinite;
}
@keyframes arrowPulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.1)} }

/* =============================================
   ✅ حالات فارغة
   ============================================= */
.empty-placeholder { text-align: center; padding: 2.5rem 1rem; }
.empty-icon-wrap {
    width: 64px; height: 64px; border-radius: 50%;
    background: #f3f4f6; display: flex; align-items: center;
    justify-content: center; margin: 0 auto 12px;
    color: #9ca3af; font-size: 1.5rem;
}
.empty-icon-wrap.warning { background: #fef3c7; color: #d97706; }
.empty-icon-wrap.danger { background: #fee2e2; color: #ef4444; }
.loading-placeholder { text-align: center; padding: 3rem 1rem; }

/* =============================================
   ✅ Responsive - تحت بعض على الموبايل فقط
   ============================================= */
@media (max-width: 991px) {
    .transfer-layout { flex-direction: column; }
    .transfer-mid-col { padding: 8px 0; }
    .transfer-arrow { transform: rotate(-90deg); width: 40px; height: 40px; }
    .transfer-steps { padding: 0 1rem; }
    .step-label { font-size: 0.65rem; }
    .step-circle { width: 32px; height: 32px; font-size: 0.8rem; }
    .transfer-header { padding: 1.25rem; }
    .info-row-layout { flex-direction: column; }
}
@media (max-width: 576px) {
    .step-label { display: none; }
    .step-line { margin-bottom: 0; }
    .source-toolbar { flex-direction: column; gap: 4px; text-align: center; }
}
</style>
@endsection