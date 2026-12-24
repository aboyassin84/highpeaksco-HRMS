<style>
    .batch-hero {
        background: linear-gradient(135deg, #06281f 0%, #0f766e 55%, #b45309 100%);
        color: #fff;
        border-radius: 16px;
        padding: 22px 26px;
        margin-bottom: 18px;
        text-align: center;
    }
    .batch-hero .kicker {
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.4px;
        opacity: 0.85;
    }
    .batch-hero h1 {
        font-size: 1.55rem;
        font-weight: 800;
        margin: 4px 0;
    }
    .batch-hero p { margin: 0; font-weight: 600; }
    .batch-pills { display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; margin-top: 10px; }
    .batch-pills span {
        background: rgba(255,255,255,0.16);
        border-radius: 999px;
        padding: 4px 12px;
        font-weight: 800;
    }
    .batch-select + .select2-container { width: 100% !important; }
    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
        border: 2px solid #0f766e !important;
        border-radius: 12px !important;
        min-height: 52px !important;
        padding: 6px 8px !important;
        background: #f0fdfa !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        font-weight: 800;
        color: #134e4a;
        text-align: center !important;
        display: block !important;
        width: 100%;
        overflow: visible !important;
    }
    .select2-results__option {
        display: block !important;
        text-align: center !important;
        font-weight: 800;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: #0f766e !important;
        border: none !important;
        color: #fff !important;
        font-weight: 700;
        border-radius: 8px !important;
        padding: 4px 8px !important;
    }
    .select2-container--default.select2-container--focus .select2-selection {
        box-shadow: 0 0 0 3px rgba(15,118,110,0.2) !important;
    }
    .select2-container--open { z-index: 2000; }
    .select2-results__option[aria-disabled="true"] {
        color: #9a3412 !important;
        background: #fff7ed !important;
        font-weight: 800;
        cursor: not-allowed;
    }
    @media print {
        .no-print, .navbar, footer, .btn { display: none !important; }
        .batch-hero { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
<div class="batch-hero">
    <div class="kicker">اعتماد المرتبات بالدفعة</div>
    <h1>{{ $title }}</h1>
    @if(!empty($subtitle))<p>{{ $subtitle }}</p>@endif
    @if(!empty($pills))
        <div class="batch-pills">
            @foreach($pills as $pill)<span>{{ $pill }}</span>@endforeach
        </div>
    @endif
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.jQuery) return;
    jQuery('.batch-select').each(function () {
        var field = jQuery(this);
        field.select2({
        dir: 'rtl',
        width: '100%',
        placeholder: field.data('placeholder') || 'اختر',
        dropdownParent: jQuery(document.body),
        templateResult: function (state) {
            var multiple = state.element && state.element.parentElement && state.element.parentElement.multiple;
            if (multiple && state.element.selected) return null;
            return state.text;
        },
        language: { noResults: function () { return 'لا توجد نتائج'; } }
        });
    });
});
</script>
