window.$ = window.jQuery;

(function () {
    var lite = false;
    try {
        lite = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
        if (conn && (conn.saveData || /2g/.test(conn.effectiveType || ''))) lite = true;
        if ((navigator.hardwareConcurrency || 8) <= 4 && window.matchMedia('(hover: none)').matches) lite = true;
    } catch (e) {}
    document.documentElement.classList.add(lite ? 'hrms-lite-motion' : 'hrms-ok-motion');
})();

console.log ("app.js تم تحميله بنجاح!");

window.hrmsTodayYmd = function () {
    var n = new Date();
    var m = String(n.getMonth() + 1).padStart(2, '0');
    var d = String(n.getDate()).padStart(2, '0');
    return n.getFullYear() + '-' + m + '-' + d;
};
window.hrmsIsFutureDate = function (dateStr) {
    return !!(dateStr && String(dateStr).slice(0, 10) > window.hrmsTodayYmd());
};
window.hrmsFutureDateHint = 'تنبيه: التاريخ المختار مستقبلي. يمكن التسجيل لتقفيل المرتبات حتى نهاية الشهر.';
window.hrmsFutureNoticeHtml = function (dateStr) {
    if (!window.hrmsIsFutureDate(dateStr)) return '';
    return '<p class="hrms-future-date-warn" style="display:block">' + window.hrmsFutureDateHint + '</p>';
};
window.hrmsBindFutureDateWarning = function (input) {
    var $el = window.jQuery ? window.jQuery(input) : null;
    if (!$el || !$el.length) return;
    var $warn = $el.nextAll('.hrms-future-date-warn').first();
    if (!$warn.length) {
        $warn = window.jQuery('<div class="hrms-future-date-warn"></div>').text(window.hrmsFutureDateHint);
        $el.after($warn);
    }
    $warn.toggle(window.hrmsIsFutureDate($el.val()));
};
$(document).on('change input', 'input[type="date"][data-allow-future]', function () {
    window.hrmsBindFutureDateWarning(this);
});
$(document).ready(function () {
    $('input[type="date"][data-allow-future]').each(function () {
        window.hrmsBindFutureDateWarning(this);
    });
});
window.hrmsGuardFutureSubmit = function (e, dateStr) {
    var form = e && e.target;
    if (!form || form.dataset.futureOk === '1' || !window.hrmsIsFutureDate(dateStr)) {
        return true;
    }
    e.preventDefault();
    Swal.fire({
        icon: 'warning',
        title: 'تاريخ مستقبلي',
        text: window.hrmsFutureDateHint,
        showCancelButton: true,
        confirmButtonText: 'متابعة التسجيل',
        cancelButtonText: 'رجوع'
    }).then(function (result) {
        if (!result.isConfirmed) return;
        form.dataset.futureOk = '1';
        if (typeof form.requestSubmit === 'function') form.requestSubmit();
        else form.submit();
    });
    return false;
};

$(document).ready(function () {
    $(document).on('init.dt', function (e, settings) {
        if (!settings || !settings.nTable) return;
        if (settings.nTable.id === 'attendanceTable') return;
        const $wrap = $(settings.nTableWrapper);
        if (!$wrap.length || $wrap.data('hrmsToolbar')) return;
        $wrap.data('hrmsToolbar', true);

        const $length = $wrap.find('.dataTables_length').first();
        const $filter = $wrap.find('.dataTables_filter').first();
        const $buttons = $wrap.find('div.dt-buttons').first();
        if (!$filter.length && !$buttons.length) return;

        const $bar = $('<div class="hrms-dt-toolbar"></div>');
        if ($length.length) $bar.append($length);
        if ($filter.length) $bar.append($filter);
        if ($buttons.length) $bar.append($buttons);
        $wrap.prepend($bar);

        $filter.find('input').addClass('hrms-dt-search').attr('placeholder', 'ابحث في الجدول...');
        $filter.contents().filter(function () {
            return this.nodeType === 3;
        }).remove();
    });

    // إعدادات عامة للـ DataTable
    const defaultSettings = {
        "pageLength": 50,
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "الكل"]],
        "language": {
            "lengthMenu": "عرض _MENU_ بالصفحة",
            "zeroRecords": "لا توجد سجلات متاحة",
            "info": "عرض _START_ إلى _END_ من أصل _TOTAL_ سجل",
            "infoEmpty": "لا توجد سجلات متاحة",
            "paginate": {
                "first": "الأولى",
                "last": "الأخيرة",
                "next": "التالية",
                "previous": "السابقة"
            },
            "search": "", // إزالة كلمة بحث
            "searchPlaceholder": "اكتب للبحث..."
        },
        "dom": '<"top-bar d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"l<"d-flex gap-2 search-wrapper"fB>>rt<"bottom-bar d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3"ip>',
        "buttons": []
    };

    $('.DataTable').each(function () {
        const table = $(this);
        const tableId = table.attr('id');

        // تخطي جدول الحضور
        if (tableId === 'attendanceTable') return;

        // التحقق من وجود أزرار في آخر عمود
        let excludeLastCol = false;
        table.find('tbody tr').each(function () {
            const lastCell = $(this).find('td:last');
            if (lastCell.find('button, a, i, .btn, .fa, .fas, .far').length > 0) {
                excludeLastCol = true;
                return false;
            }
        });

        const exportColumns = excludeLastCol ? ':not(:last-child)' : ':visible';

        // تنسيق متقدم للأزرار (بدون PDF)
        const buttonsConfig = [
            {
                extend: 'excelHtml5',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success btn-sm',
                exportOptions: { 
                    columns: exportColumns,
                    format: {
                        body: function (data, row, column, node) {
                            return $('<div>').html(data).text().trim();
                        }
                    }
                },
                title: function () {
                    return getTableTitle(table);
                }
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> طباعة',
                className: 'btn btn-primary btn-sm',
                exportOptions: { 
                    columns: exportColumns,
                    format: {
                        body: function (data, row, column, node) {
                            return $('<div>').html(data).text().trim();
                        }
                    }
                },
                title: function () {
                    return getTableTitle(table);
                },
                customize: function (win) {
                    customizePrint(win, table);
                }
            },
            {
                extend: 'copy',
                text: '<i class="fas fa-copy"></i> نسخ',
                className: 'btn btn-secondary btn-sm',
                exportOptions: { 
                    columns: exportColumns,
                    format: {
                        body: function (data, row, column, node) {
                            return $('<div>').html(data).text().trim();
                        }
                    }
                }
            }
        ];

        // دمج الإعدادات
        const settings = $.extend(true, {}, defaultSettings, {
            "buttons": buttonsConfig,
            "drawCallback": function (settings) {
                const api = this.api();
                const startIndex = api.page.info().start;
                api.rows({ page: 'current' }).nodes().each(function (node, index) {
                    $(node).find('td:first').html(startIndex + index + 1);
                });
                
                $(this).find('tbody tr').each(function(index) {
                    if (index % 2 === 0) {
                        $(this).addClass('even-row');
                    } else {
                        $(this).addClass('odd-row');
                    }
                });
                
                $(this).find('tbody tr').each(function() {
                    $(this).find('td').each(function() {
                        const text = $(this).text().trim();
                        if (!isNaN(text) && text !== '') {
                            $(this).css('text-align', 'right');
                            $(this).css('font-weight', '500');
                        }
                    });
                });
            },
            "initComplete": function(settings, json) {
                $(this).addClass('table-striped table-hover');
                
                // ===== تنسيق عرض الصفحة (يسار) =====
                const lengthWrapper = $(this).closest('.dataTables_wrapper').find('.dataTables_length');
                const lengthSelect = lengthWrapper.find('select');
                
                lengthWrapper.css({
                    'display': 'flex',
                    'align-items': 'center',
                    'gap': '6px',
                    'flex-shrink': '0'
                });
                
                // إزالة السهم من الـ select عن طريق appearance
                lengthSelect.addClass('form-select form-select-sm');
                lengthSelect.css({
                    'width': '70px',
                    'display': 'inline-block',
                    'text-align': 'center',
                    'text-align-last': 'center',
                    'border-radius': '20px',
                    'padding': '4px 10px 4px 10px',
                    'border': '2px solid #e9ecef',
                    'transition': 'all 0.3s ease',
                    'font-size': '13px',
                    'font-weight': '500',
                    'cursor': 'pointer',
                    'appearance': 'none',
                    '-webkit-appearance': 'none',
                    '-moz-appearance': 'none',
                    'background': 'white',
                    'background-image': 'none'
                });
                
                // إضافة سهم مخصص بدلاً من السهم الأصلي
                lengthSelect.css({
                    'background-image': "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='5'%3E%3Cpath d='M0 0l4 5 4-5z' fill='%236c757d'/%3E%3C/svg%3E\")",
                    'background-repeat': 'no-repeat',
                    'background-position': 'left 10px center',
                    'padding-left': '28px',
                    'padding-right': '10px'
                });
                
                lengthSelect.find('option').css('text-align', 'center');
                
                // ===== تنسيق البحث والأزرار (وسط) =====
                const searchWrapper = $(this).closest('.dataTables_wrapper').find('.search-wrapper');
                const searchInput = $(this).closest('.dataTables_wrapper').find('.dataTables_filter input');
                const buttonsWrapper = $(this).closest('.dataTables_wrapper').find('.dt-buttons');
                
                // ترتيب الأزرار والبحث في صف واحد مع مسافات
                searchWrapper.css({
                    'display': 'flex',
                    'align-items': 'center',
                    'justify-content': 'center',
                    'gap': '25px', // زيادة المسافة بين العناصر
                    'flex': '1',
                    'margin': '0 20px'
                });
                
                // تنسيق حقل البحث
                searchInput.attr('placeholder', 'ابحث في الجدول...');
                searchInput.addClass('form-control form-control-sm hrms-dt-search');
                
                // إزالة النص "بحث:" الموجود
                const filterWrapper = $(this).closest('.dataTables_wrapper').find('.dataTables_filter');
                filterWrapper.contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();
                
                // ===== تنسيق الأزرار =====
                buttonsWrapper.css({
                    'display': 'flex',
                    'align-items': 'center',
                    'gap': '8px',
                    'flex-shrink': '0'
                });
                
                // ===== تنسيق شريط المعلومات السفلي =====
                const infoWrapper = $(this).closest('.dataTables_wrapper').find('.dataTables_info');
                infoWrapper.css({
                    'text-align': 'center',
                    'font-size': '13px',
                    'color': '#6c757d',
                    'padding': '8px 0'
                });
            }
        });

        // تهيئة DataTable
        const dataTable = table.DataTable(settings);

        // تنسيق الجدول عند التحميل
        table.find('thead th').each(function() {
            $(this).css({
                'text-align': 'center',
                'vertical-align': 'middle',
                'font-weight': '600',
                'font-size': '14px',
                'padding': '12px 8px'
            });
        });

        table.find('tbody td').each(function() {
            $(this).css({
                'vertical-align': 'middle',
                'padding': '10px 8px',
                'font-size': '13px'
            });
        });

    });

    // دوال مساعدة
    function getTableTitle(table) {
        let titleText = 'تقرير الجدول';
        const cardHeader = table.closest('.card').find('.card-header h1, .card-header h2, .card-header h3, .card-header h4, .card-header h5, .card-header h6');
        if (cardHeader.length) {
            titleText = cardHeader.first().text().trim();
        } else {
            let currentElement = table;
            let found = false;
            while (currentElement.length && currentElement[0] !== document.body && !found) {
                const heading = currentElement.prevAll('h1, h2, h3, h4, h5, h6').first();
                if (heading.length) {
                    titleText = heading.text().trim();
                    found = true;
                    break;
                }
                currentElement = currentElement.parent();
            }
            if (!found) {
                const pageHeadings = $('h1, h2, h3, h4').not('.modal h1, .modal h2, .modal h3, .modal h4').filter(function() {
                    return $(this).closest('.modal').length === 0;
                }).first();
                if (pageHeadings.length) {
                    titleText = pageHeadings.text().trim();
                }
            }
        }
        titleText = titleText.replace(/^\d+\s*[-.]?\s*/, '').trim();
        return titleText || 'تقرير الجدول';
    }

    function customizePrint(win, table) {
        const $body = $(win.document.body);
        const $table = $body.find('table');

        $table.find('tbody tr').each(function (index) {
            $(this).find('td:first').html(index + 1);
        });

        const columnCount = $table.find('thead th').length;
        const pageOrientation = columnCount > 6 ? 'landscape' : 'portrait';

        const now = new Date();
        const pad = function (n) { return String(n).padStart(2, '0'); };
        const formattedDate = pad(now.getDate()) + '/' + pad(now.getMonth() + 1) + '/' + now.getFullYear()
            + ' ' + pad(now.getHours()) + ':' + pad(now.getMinutes());
        const userName = typeof currentUserName !== 'undefined' ? currentUserName : 'مستخدم غير معروف';
        const company = typeof companyName !== 'undefined' ? companyName : 'اسم الشركة';
        const logo = typeof logoUrl !== 'undefined' ? logoUrl : '';

        let titleText = getTableTitle(table);

        $body.find('.print-header, .print-page-title, .print-footer, .dt-print-title, h1').remove();

        const printCss = `
            @page { size: ${pageOrientation}; margin: 10mm 8mm; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; box-sizing: border-box; }
            body {
                font-family: Cairo, Tahoma, Arial, sans-serif;
                direction: rtl;
                color: #122033;
                line-height: 1.5;
                margin: 0;
                padding: 8px 4px 0;
                background: #fff;
            }
            .print-header {
                display: grid;
                grid-template-columns: 1fr auto 1fr;
                align-items: center;
                gap: 10px;
                margin-bottom: 12px;
                padding-bottom: 10px;
                border-bottom: 3px solid #0a2f52;
                position: relative;
            }
            .print-header::after {
                content: "";
                position: absolute;
                right: 0; left: 0; bottom: -6px;
                height: 3px;
                background: #c9a24b;
            }
            .print-header img {
                max-height: 52px;
                background: #fff;
                border: 2px solid #c9a24b;
                border-radius: 50%;
                padding: 4px;
            }
            .print-header h2 {
                margin: 4px 0 0;
                font-size: 18px;
                color: #0b1c33;
                font-weight: 900;
            }
            .print-brand { text-align: center; }
            .print-info {
                font-size: 11px;
                color: #5b6b7c;
                font-weight: 700;
                line-height: 1.7;
            }
            .print-info.is-left { text-align: left; }
            .print-page-title {
                text-align: center;
                background: #0a2f52;
                color: #f5d78a;
                font-size: 15px;
                font-weight: 900;
                padding: 6px 24px;
                margin: 14px auto 16px;
                display: inline-block;
                border-radius: 999px;
                border-bottom: 3px solid #c9a24b;
            }
            table {
                width: 100% !important;
                border-collapse: collapse !important;
                background: white;
            }
            thead tr { background: #0a2f52; color: #f5d78a; }
            thead th {
                text-align: center !important;
                padding: 8px 6px !important;
                border: 1px solid #0a2f52 !important;
                border-bottom: 3px solid #c9a24b !important;
                font-size: 12px !important;
                font-weight: 800;
                color: #f5d78a !important;
            }
            tbody td {
                text-align: center !important;
                padding: 6px !important;
                border: 1px solid #d9e3ee !important;
                font-size: 11px !important;
                font-weight: 700;
            }
            tbody tr:nth-child(even) { background-color: #f6f9fc; }
            .print-footer {
                margin-top: 16px;
                text-align: center;
                font-size: 11px;
                color: #5b6b7c;
                border-top: 2px solid #0a2f52;
                padding-top: 8px;
                font-weight: 700;
            }
            .print-footer p { margin: 4px 0; }
            .print-footer strong { color: #0b1c33; }
            .badge-status { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 800; }
            .badge-success { background: #166534; color: white; }
            .badge-danger { background: #b42318; color: white; }
            .badge-warning { background: #c9a24b; color: #0b1c33; }
            .badge-info { background: #0e7490; color: white; }
            .no-print, caption, .dt-print-title, body > h1:first-of-type { display: none !important; }
        `;

        const styles = `
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800;900&display=swap" rel="stylesheet">
            <style>
                ${printCss}
                @media print { ${printCss} }
            </style>
        `;

        const header = `
            <div class="print-header">
                <div class="print-info">
                    <div>التاريخ: ${formattedDate}</div>
                    <div>بواسطة: ${userName}</div>
                </div>
                <div class="print-brand">
                    ${logo ? `<img src="${logo}" alt="الشعار">` : ''}
                    <h2>${company}</h2>
                </div>
                <div class="print-info is-left">
                    <div>منظومة الموارد البشرية</div>
                </div>
            </div>
            <div style="text-align: center;">
                <div class="print-page-title">${titleText}</div>
            </div>
        `;

        const footer = `
            <div class="print-footer">
                <p><strong>${company}</strong> — تم إنشاء هذا التقرير بواسطة منظومة الشؤون الإدارية</p>
                <p>تاريخ الطباعة ${formattedDate}</p>
            </div>
        `;

        $(win.document.head).append(styles);
        $body.prepend(header);
        $body.append(footer);

        $table.find('tbody td').each(function() {
            const text = $(this).text().trim();
            if (!isNaN(text) && text !== '' && text.length > 0) {
                $(this).css('text-align', 'center');
                $(this).css('font-weight', '500');
            }
        });

        $table.find('tbody td').each(function() {
            const text = $(this).text().trim().toLowerCase();
            const statusColors = {
                'نشط': 'badge-success',
                'مفعل': 'badge-success',
                'موافق': 'badge-success',
                'غير نشط': 'badge-danger',
                'معطل': 'badge-danger',
                'مرفوض': 'badge-danger',
                'قيد الانتظار': 'badge-warning',
                'معلق': 'badge-warning',
                'جديد': 'badge-info',
                'مكتمل': 'badge-success'
            };
            
            for (const [key, value] of Object.entries(statusColors)) {
                if (text === key) {
                    $(this).html(`<span class="badge-status ${value}">${$(this).text()}</span>`);
                    break;
                }
            }
        });
    }

    // إضافة CSS إضافي للجدول
    const additionalStyles = `
        <style>
            .DataTable {
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            }
            
            .DataTable thead th {
                background: linear-gradient(180deg, #0a2f52 0%, #163a6b 100%);
                color: #f5d78a;
                font-weight: 800;
                text-align: center;
                padding: 12px 8px;
                border: none;
                border-bottom: 3px solid #c9a24b;
                font-size: 13px;
            }
            
            .DataTable tbody td {
                padding: 10px 8px;
                vertical-align: middle;
                font-size: 13px;
                border-color: #e9ecef;
            }
            
            .DataTable tbody tr:hover {
                background-color: #f1f3f5 !important;
                transition: background-color 0.3s ease;
            }
            
            .DataTable .even-row {
                background-color: #ffffff;
            }
            
            .DataTable .odd-row {
                background-color: #f8f9fa;
            }
            
            .dataTables_wrapper .top-bar {
                padding: 10px 0;
                background: white;
                border-radius: 8px;
                display: flex !important;
                flex-wrap: wrap !important;
                justify-content: space-between !important;
                align-items: center !important;
                gap: 5px !important;
            }
            
            .dataTables_wrapper .bottom-bar {
                padding: 10px 0;
                background: white;
                border-radius: 8px;
            }
            
            /* تنسيق عرض الصفحة - يسار */
            .dataTables_length {
                display: flex !important;
                align-items: center !important;
                gap: 6px !important;
                flex-shrink: 0 !important;
            }
            
            .dataTables_length select {
                width: 70px !important;
                text-align: center !important;
                text-align-last: center !important;
                border-radius: 20px !important;
                padding: 4px 18px 4px 10px !important;
                border: 2px solid #e9ecef !important;
                transition: all 0.3s ease !important;
                font-size: 13px !important;
                font-weight: 500 !important;
                cursor: pointer !important;
                appearance: none !important;
                -webkit-appearance: none !important;
                -moz-appearance: none !important;
                background: white !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='5'%3E%3Cpath d='M0 0l4 5 4-5z' fill='%236c757d'/%3E%3C/svg%3E") !important;
                background-repeat: no-repeat !important;
                background-position: left 10px center !important;
                padding-left: 28px !important;
            }
            
            .dataTables_length select:focus {
                border-color: #2c3e50 !important;
                box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.1) !important;
            }
            
            .dataTables_length select option {
                text-align: center !important;
            }
            
            /* تنسيق البحث والأزرار - وسط مع مسافة أكبر */
            .search-wrapper {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 80px !important; /* مسافة أكبر بين الأزرار والبحث */
                flex: 1 !important;
                margin: 0 20px !important;
            }
            
            .dataTables_filter {
                display: flex !important;
                align-items: center !important;
            }
            
            .dataTables_filter input {
                width: 100% !important;
                max-width: 460px !important;
                height: 42px !important;
                text-align: center !important;
                border-radius: 999px !important;
                padding: 8px 18px !important;
                border: 2px solid #c9a24b !important;
                transition: all 0.3s ease !important;
                font-size: 15px !important;
                font-weight: 700 !important;
                margin: 0 auto !important;
                color: #0a2f52 !important;
            }
            
            .dataTables_filter input:focus {
                border-color: #0a2f52 !important;
                box-shadow: 0 0 0 4px rgba(10, 47, 82, 0.12) !important;
            }
            
            /* تنسيق الأزرار */
            .dt-buttons {
                display: flex !important;
                align-items: center !important;
                gap: 8px !important;
                flex-shrink: 0 !important;
            }
            
            .dt-buttons .btn {
                border-radius: 20px !important;
                padding: 6px 18px !important;
                font-size: 13px !important;
                margin: 0 !important;
                transition: all 0.3s ease !important;
                white-space: nowrap !important;
            }
            
            .dt-buttons .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }
            
            /* تنسيق التنقل بين الصفحات */
            .dataTables_paginate .paginate_button {
                border-radius: 20px !important;
                padding: 6px 14px !important;
                margin: 0 2px !important;
                border: 1px solid #dee2e6 !important;
                background: white !important;
                color: #2c3e50 !important;
                transition: all 0.3s ease !important;
            }
            
            .dataTables_paginate .paginate_button:hover {
                background: #2c3e50 !important;
                color: white !important;
                border-color: #2c3e50 !important;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(44, 62, 80, 0.2);
            }
            
            .dataTables_paginate .paginate_button.current {
                background: #0a2f52 !important;
                color: #f5d78a !important;
                border-color: #0a2f52 !important;
            }
            
            .dataTables_info {
                text-align: center !important;
                font-size: 13px !important;
                color: #6c757d !important;
                padding: 8px 0 !important;
            }
            
            @media (max-width: 992px) {
                .top-bar {
                    flex-direction: column !important;
                    align-items: stretch !important;
                    gap: 10px !important;
                }
                
                .search-wrapper {
                    flex-wrap: wrap !important;
                    justify-content: center !important;
                    margin: 5px 0 !important;
                    gap: 15px !important;
                }
                
                .dataTables_filter input {
                    width: 100% !important;
                    max-width: 300px !important;
                }
                
                .dataTables_filter input:focus {
                    width: 100% !important;
                    max-width: 320px !important;
                }
                
                .dt-buttons .btn {
                    font-size: 11px !important;
                    padding: 4px 12px !important;
                }
            }
            
            @media (max-width: 576px) {
                .top-bar {
                    flex-direction: column !important;
                    align-items: center !important;
                }
                
                .dataTables_length {
                    width: 100% !important;
                    justify-content: center !important;
                }
                
                .search-wrapper {
                    flex-direction: column !important;
                    width: 100% !important;
                    gap: 10px !important;
                }
                
                .dataTables_filter input {
                    width: 100% !important;
                    max-width: 100% !important;
                }
                
                .dt-buttons {
                    flex-wrap: wrap !important;
                    justify-content: center !important;
                }
            }
        </style>
    `;

    $('head').append(additionalStyles);

    if ($.fn.dataTable && $.fn.dataTable.ext && $.fn.dataTable.ext.buttons && $.fn.dataTable.ext.buttons.print) {
        const printBtn = $.fn.dataTable.ext.buttons.print;
        const origAction = printBtn.action;
        printBtn.action = function (e, dt, node, config) {
            const prev = config.customize;
            config.customize = function (win) {
                if (typeof prev === 'function') {
                    prev(win);
                }
                customizePrint(win, $(dt.table().node()));
            };
            return origAction.call(this, e, dt, node, config);
        };
    }
});



$(document).ready(function () {
    if ($.fn.select2) {
        const originalSelect2 = $.fn.select2;
        $.fn.select2 = function (options) {
            if (typeof options === 'string' && options === 'destroy') {
                try {
                    return originalSelect2.apply(this, arguments);
                } catch (e) {
                    this.removeClass('select2-hidden-accessible');
                    this.next('.select2-container').remove();
                    return this;
                }
            }
            if (options && typeof options === 'object' && this.hasClass('select2-hidden-accessible')) {
                try { originalSelect2.call(this, 'destroy'); } catch (e) {
                    this.removeClass('select2-hidden-accessible');
                    this.next('.select2-container').remove();
                }
            }
            return originalSelect2.apply(this, arguments);
        };
    }

    function hrmsSelectIsCustom($el) {
        const el = $el[0];
        if (!el) return true;
        return $el.attr('data-no-select2') !== undefined
            || $el.hasClass('no-select2')
            || $el.hasClass('letter-type-native')
            || $el.hasClass('tom-select')
            || $el.hasClass('tomselected')
            || $el.hasClass('ts-hidden-accessible')
            || $el.prop('multiple')
            || !!el.tomselect
            || $el.next('.ts-wrapper').length
            || $el.parent().is('.ts-wrapper, .ts-control')
            || $el.closest('.letter-type-box, .ts-wrapper, .custom-select-wrap, .dataTables_length, .dt-length').length;
    }

    function hrmsSelectWantsSearch($el) {
        if ($el.hasClass('select2') || $el.hasClass('person-select2') || $el.is('[data-select2]')) {
            return true;
        }
        return $el.find('option').length > 6;
    }

    function hrmsSelectInClosedModal($el) {
        const $modal = $el.closest('.modal');
        return $modal.length > 0 && !$modal.hasClass('show');
    }

    function hrmsDestroySelect2($el) {
        if (!$el || !$el.length) {
            return;
        }
        try {
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
        } catch (e) {}
        $el.removeClass('select2-hidden-accessible');
        $el.next('.select2-container').remove();
    }

    function hrmsEnhanceSelects(root, force) {
        if (!$.fn.select2) return;
        const $scope = root ? $(root) : $(document);
        const $selects = $scope.is('select') ? $scope : $scope.find('select');
        $selects.each(function () {
            const $el = $(this);
            if (hrmsSelectIsCustom($el)) {
                hrmsDestroySelect2($el);
                return;
            }

            if (!hrmsSelectWantsSearch($el)) {
                hrmsDestroySelect2($el);
                return;
            }

            if (!force && hrmsSelectInClosedModal($el)) {
                return;
            }

            if ($el.hasClass('select2-hidden-accessible')) {
                if (!force) return;
                hrmsDestroySelect2($el);
            }

            if (!$el.is(':visible') && !$el.closest('.modal.show').length) return;

            const size = parseInt($el.attr('size') || '1', 10);
            if (size > 1) return;

            const $filterHost = $el.closest('.hrms-filter-fields, .hrms-filterbar, .hrms-filter-panel');
            if ($filterHost.length && !$el.parent().hasClass('hrms-filter-field')) {
                $el.wrap('<div class="hrms-filter-field"></div>');
            }

            const emptyOption = $el.find('option[value=""]').first();
            const placeholder = $el.data('placeholder') || (emptyOption.length ? emptyOption.text() : 'اختر...');
            const $modal = $el.closest('.modal');
            const optionCount = $el.find('option').length;

            $el.select2({
                width: '100%',
                dir: document.documentElement.getAttribute('dir') || 'rtl',
                placeholder: placeholder,
                allowClear: emptyOption.length > 0,
                minimumResultsForSearch: optionCount > 8 ? 0 : Infinity,
                dropdownParent: $modal.length ? $modal : $(document.body),
                language: {
                    noResults: function () { return 'لا توجد نتائج'; },
                    searching: function () { return 'جاري البحث...'; }
                }
            });
        });
    }

    function hrmsEnhanceChrome() {
        $('#statsSection').addClass('hrms-stats');
        $('.row').filter(function () {
            const $row = $(this);
            if ($row.closest('main').children('.container').children('.row').is($row)) return false;
            return $row.children('[class*="col"]').children('.stats-card, .stat-card, .hrms-stat').length > 0;
        }).addClass('hrms-stats');

        $('.card-body').each(function () {
            const $body = $(this);
            $body.children('.d-flex').each(function () {
                const $row = $(this);
                if ($row.hasClass('hrms-filterbar')) return;
                if ($row.closest('.modal, .dataTables_wrapper').length) return;
                if ($row.find('> select, select.form-select, select.form-select-sm').length === 0) return;
                $row.addClass('hrms-filterbar');
            });
            $body.find('> .card, > .row .card').has('form select').addClass('hrms-filter-panel');
        });

        $('main .card > .card-header, main .container .card > .card-header').each(function () {
            const $h = $(this);
            if ($h.closest('.modal, .accordion, .dashboard-card, .swal2-container').length) return;
            if ($h.hasClass('bg-light') || $h.hasClass('bg-white') || $h.hasClass('devices-filter-head')) return;
            if ($h.find('h3,h4,h5').length === 0 && !$h.hasClass('bg-dark') && !$h.hasClass('bg-primary')) return;
            $h.addClass('hrms-page-head');
        });
    }

    window.hrmsRefreshSelects = function (root, force) {
        hrmsEnhanceSelects(root, force);
    };

    hrmsEnhanceChrome();
    hrmsEnhanceSelects(document);

    $(document).on('shown.bs.modal', function (e) {
        hrmsEnhanceSelects(e.target, true);
    });

    $(document).ajaxComplete(function () {
        hrmsEnhanceSelects(document);
    });

    $(document).on('select2:open', function (e) {
        const $select = $(e.target);
        setTimeout(function () {
            const searchField = document.querySelector('.select2-container--open .select2-search__field');
            if (searchField) {
                const hint = $select.data('placeholder') || 'ابحث...';
                searchField.setAttribute('placeholder', hint);
                searchField.value = '';
                searchField.focus();
            }
            const $results = $('.select2-container--open .select2-results__options');
            $results.css({ maxHeight: '280px', overflowY: 'auto' });
        }, 30);
    });
});


// استعادة اللون المحفوظ عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function () {
    const savedColor = localStorage.getItem('background-color');
    if (savedColor) {
        document.body.style.backgroundColor = savedColor;
    }
});


document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-category').forEach(button => {
        button.addEventListener('click', function () {
            let categoryId = this.getAttribute('data-id');

            Swal.fire({
                title: "هل أنت متأكد من الحذف؟",
                text: "لن يمكنك التراجع عن هذا!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "نعم، احذف!",
                cancelButtonText: "إلغاء"
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.createElement('form');
                    form.method = "POST";
                    form.action = `/categories/${categoryId}`;
                    form.innerHTML = `
                            @csrf
                            @method('DELETE')
                        `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
});

