<!-- زر التنبيهات -->
<style>
.notify-toggle {
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 1000;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #ff4757;
    box-shadow: 0 0 10px rgba(255, 71, 87, 0.7);
    cursor: pointer;
    transition: all 0.3s ease;
    animation: pulse 2s infinite;
}
.notify-toggle:hover {
    transform: scale(1.3);
    box-shadow: 0 0 15px rgba(255, 71, 87, 0.9);
}
.notify-toggle.active {
    background: #2ed573;
    box-shadow: 0 0 10px rgba(46, 213, 115, 0.7);
}
@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(255, 71, 87, 0.7);}
    70% { box-shadow: 0 0 0 10px rgba(255, 71, 87, 0);}
    100% { box-shadow: 0 0 0 0 rgba(255, 71, 87, 0);}
}
</style>

<div class="notify-toggle" id="notifyToggle" title="الذهاب إلى التنبيهات"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const notifyToggle = document.getElementById('notifyToggle');
    notifyToggle.addEventListener('click', function() {
        // تأثير التبديل
        this.classList.toggle('active');
        // الانتقال إلى صفحة التنبيهات بعد تأثير بسيط
        setTimeout(() => {
            window.location.href = "{{ route('dashboard') }}";
        }, 300);
    });
    // تأثير التبديل التلقائي كل 3 ثوانٍ
    setInterval(() => {
        notifyToggle.classList.toggle('active');
    }, 3000);
});
</script>
