@if(!empty($viewOnly) && empty($impersonating))
<div class="view-only-banner" role="status">
    <i class="fas fa-eye"></i>
    <span>صلاحية العرض فقط. الصفحات متاحة للقراءة، والإضافة والتعديل والحذف غير مسموح.</span>
</div>
<style>
.view-only-banner {
    position: fixed;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1080;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 10px 18px;
    background: #0f172a;
    color: #fff;
    font-family: Cairo, sans-serif;
    font-weight: 700;
    font-size: .92rem;
    box-shadow: 0 -8px 24px rgba(15, 23, 42, .35);
}
body.is-view-only { padding-bottom: 58px; }
@media print { .view-only-banner { display: none !important; } }
</style>
<script>
window.HRMS_VIEW_ONLY = true;
function hrmsViewOnlyAllows(url, data) {
    url = String(url || '');
    var allow = [
        '/logout',
        '/impersonation/stop',
        '/project-costs/report',
        '/payroll/process-selected-projects',
        '/payroll-v2/process-selected-projects'
    ];
    for (var i = 0; i < allow.length; i++) {
        if (url.indexOf(allow[i]) !== -1) return true;
    }
    var raw = typeof data === 'string' ? data : (data ? JSON.stringify(data) : '');
    return raw.indexOf('draw') !== -1 && raw.indexOf('columns') !== -1;
}
function hrmsViewOnlyWarn() {
    if (window.toastr) {
        toastr.warning('صلاحية العرض فقط. لا يمكن الإضافة أو التعديل.');
    }
}
document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || ((form.getAttribute('method') || 'GET').toUpperCase() === 'GET')) return;
    if (hrmsViewOnlyAllows(form.getAttribute('action') || '', '')) return;
    e.preventDefault();
    e.stopPropagation();
    hrmsViewOnlyWarn();
}, true);
if (window.jQuery) {
    jQuery(document).ajaxSend(function (event, xhr, settings) {
        var method = (settings.type || 'GET').toUpperCase();
        if (['POST', 'PUT', 'PATCH', 'DELETE'].indexOf(method) === -1) return;
        if (hrmsViewOnlyAllows(settings.url || '', settings.data || '')) return;
        xhr.abort();
        hrmsViewOnlyWarn();
    });
}
</script>
@endif
