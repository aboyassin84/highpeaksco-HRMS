<?php

use App\Services\ApprovalLockService;

if (!function_exists('isMonthLocked')) {
    /**
     * دالة الهيلبر الأساسية - تستخدم في الـ Blade
     * 
     * @param int|null $projectId
     * @param string|null $date
     * @return bool
     */
    function isMonthLocked($projectId = null, $date = null)
    {
        try {
            return app(ApprovalLockService::class)->isLocked($projectId, $date);
        } catch (\Exception $e) {
            return false;
        }
    }
}

if (!function_exists('hideIfLocked')) {
    /**
     * إرجاع HTML أو نص بديل إذا كان الشهر مقفلاً
     * 
     * @param int $projectId
     * @param string $date
     * @param string $html    الكود اللي عاوز تعرضه لو مش مقفل
     * @param string $lockedText النص اللي هيظهر لو مقفل (اختياري)
     * @return string
     */
    function hideIfLocked($projectId, $date, $html, $lockedText = null)
    {
        if (isMonthLocked($projectId, $date)) {
            return $lockedText ?: '<span class="badge bg-secondary">🔒 مقفل</span>';
        }
        
        return $html;
    }
}

if (!function_exists('showIfLocked')) {
    /**
     * إظهار HTML فقط إذا كان الشهر مقفلاً
     * 
     * @param int $projectId
     * @param string $date
     * @param string $html    الكود اللي عاوز تعرضه لو مقفل
     * @return string
     */
    function showIfLocked($projectId, $date, $html)
    {
        if (isMonthLocked($projectId, $date)) {
            return $html;
        }
        
        return '';
    }
}