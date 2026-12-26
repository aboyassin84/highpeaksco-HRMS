<footer class="bg-dark text-center text-white py-1 border-top">
    <div class="container">
       <div>
        جميع الحقوق محفوظة &copy; {{ date('Y') }}
        {{ config('app.company_name') }}
    </div>
</footer>
<style>
    /* إخفاء الفوتر أثناء الطباعة */
@media print {
    footer {
        display: none !important;
    }
}
</style>