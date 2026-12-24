window.$ = window.jQuery;

// استيراد باقي المكتبات
// import './bootstrap';
// import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();



$(document).ready(function () {
    $('.DataTable').DataTable({
        "pageLength": 10,
        "lengthMenu": [10, 25, 50, 100],
        "language": {
            "lengthMenu": "عرض _MENU_ بالصفحة",
            "zeroRecords": "لا توجد سجلات متاحة",
            "info": "عرض الصفحة _PAGE_ من _PAGES_",
            "infoEmpty": "لا توجد سجلات متاحة",
            "infoFiltered": "(تمت تصفيتها من _MAX_ سجل إجمالي)",
            "paginate": {
                "first": "الأولى",
                "last": "الأخيرة",
                "next": "التالية",
                "previous": "السابقة"
            },
            "search": "بحث:"
        },
        "drawCallback": function (settings) {
            // إعادة ترقيم الصفوف المرئية بعد كل عملية رسم
            var api = this.api();
            var startIndex = api.page.info().start;
            
            api.rows({page: 'current'}).nodes().each(function (node, index) {
                $(node).find('td:first').html(startIndex + index + 1);
            });
        }
    });
});

$(document).ready(function () {
    $('.select2').select2({
        allowClear: true,
        width: '100%'
    });

    $(document).on('select2:open', function () {
        setTimeout(() => {
            let searchField = document.querySelector('.select2-container--open .select2-search__field');
            if (searchField) {
                searchField.focus();
            }
        }, 100); // تأخير بسيط لضمان ظهور الحقل قبل تنفيذ التركيز
    });
});


// استعادة اللون المحفوظ عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function () {
    const savedColor = localStorage.getItem('background-color');
    if (savedColor) {
        document.body.style.backgroundColor = savedColor;
    }
});

// // حفظ اللون وتغييره عند النقر
// document.querySelectorAll('.color-point').forEach(function (item) {
//     item.addEventListener('click', function (event) {
//         event.preventDefault();
//         const color = this.getAttribute('data-color');
//         document.body.style.backgroundColor = color;
//         localStorage.setItem('background-color', color); // حفظ اللون
//     });
// });

// $(document).ready(function () {
//     // تهيئة DataTable لجدول الخصومات
//     $('#penaltiesTable').DataTable({
//         "pageLength": 50,
//         "lengthMenu": [10, 25, 50, 100],
//         "language": {
//             "lengthMenu": "عرض _MENU_ بالصفحة",
//             "zeroRecords": "لا توجد سجلات متاحة",
//             "info": "عرض الصفحة _PAGE_ من _PAGES_",
//             "infoEmpty": "لا توجد سجلات متاحة",
//             "infoFiltered": "(تمت تصفيتها من _MAX_ سجل إجمالي)",
//             "paginate": {
//                 "first": "الأولى",
//                 "last": "الأخيرة",
//                 "next": "التالية",
//                 "previous": "السابقة"
//             },
//             "search": "بحث:"
//         }
//     });

//     // تهيئة DataTable لجدول المكافآت
//     $('#bonusesTable').DataTable({
//         "pageLength": 50,
//         "lengthMenu": [10, 25, 50, 100],
//         "language": {
//             "lengthMenu": "عرض _MENU_ بالصفحة",
//             "zeroRecords": "لا توجد سجلات متاحة",
//             "info": "عرض الصفحة _PAGE_ من _PAGES_",
//             "infoEmpty": "لا توجد سجلات متاحة",
//             "infoFiltered": "(تمت تصفيتها من _MAX_ سجل إجمالي)",
//             "paginate": {
//                 "first": "الأولى",
//                 "last": "الأخيرة",
//                 "next": "التالية",
//                 "previous": "السابقة"
//             },
//             "search": "بحث:"
//         }
//     });

  
// });

// // تهيئة Toastr
// $(document).ready(function () {
//     // إعدادات Toastr
//     toastr.options = {
//         "closeButton": true,
//         "progressBar": true,
//         "positionClass": "toast-top-right",
//         "showDuration": "300",
//         "hideDuration": "1000",
//         "timeOut": "5000",
//         "extendedTimeOut": "1000",
//         "showEasing": "swing",
//         "hideEasing": "linear",
//         "showMethod": "fadeIn",
//         "hideMethod": "fadeOut"
//     };

// // التحقق من وجود رسائل Laravel وإظهارها باستخدام Toastr
// if (session('success')) toastr.success("{{ session('success') }}");
// if (session('error')) toastr.error("{{ session('error') }}");
// if (session('info')) toastr.info("{{ session('info') }}");
// if (session('warning')) toastr.warning("{{ session('warning') }}");

// });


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
console.log("app.js تم تحميله بنجاح!");

