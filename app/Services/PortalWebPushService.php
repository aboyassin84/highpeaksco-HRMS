<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PortalWebPushService
{
    public function sendToEmployee(int $employeeId, int $notificationId, string $title, string $body): int
    {
        try {
            if (!class_exists(\Minishlink\WebPush\WebPush::class)) {
                $this->markRecipient($notificationId, $employeeId, 'webpush_package_missing');
                Log::warning('portal push: minishlink/web-push is not installed');

                return 0;
            }

            $subscriptions = $this->subscriptionsFor($employeeId);
            if ($subscriptions->isEmpty()) {
                $this->markRecipient($notificationId, $employeeId, 'no_active_subscription');
                Log::warning('portal push: no subscription for employee '.$employeeId);

                return 0;
            }

            $public = trim((string) config('services.webpush.vapid_public_key'));
            $private = trim((string) config('services.webpush.vapid_private_key'));
            $subject = trim((string) config('services.webpush.vapid_subject')) ?: 'mailto:admin@highpeaksco.com';
            if ($subject === 'mailto:admin@localhost') {
                $subject = 'mailto:admin@highpeaksco.com';
            }

            if ($public === '' || $private === '') {
                $this->markRecipient($notificationId, $employeeId, 'vapid_keys_missing');
                Log::warning('portal push: VAPID keys missing on HRMS');

                return 0;
            }

            $portalUrl = rtrim((string) config('services.portal.url'), '/');
            $targetUrl = $portalUrl.'/employee/inbox?notification_id='.$notificationId;
            $payload = json_encode([
                'title' => $title,
                'body' => $body,
                'url' => $targetUrl,
                'notification_id' => $notificationId,
                'image' => $portalUrl.'/public/pwa/notify-banner.jpg',
            ], JSON_UNESCAPED_UNICODE);

            $webPush = new \Minishlink\WebPush\WebPush([
                'VAPID' => [
                    'subject' => $subject,
                    'publicKey' => $public,
                    'privateKey' => $private,
                ],
            ], [
                'TTL' => 86400,
                'urgency' => 'high',
            ]);

            foreach ($subscriptions as $row) {
                $webPush->queueNotification(
                    \Minishlink\WebPush\Subscription::create([
                        'endpoint' => $row->endpoint,
                        'publicKey' => $row->p256dh,
                        'authToken' => $row->auth,
                        'contentEncoding' => 'aes128gcm',
                    ]),
                    $payload
                );
            }

            $sent = 0;
            $lastError = null;
            foreach ($webPush->flush() as $report) {
                $endpoint = $report->getRequest()->getUri()->__toString();
                if ($report->isSuccess()) {
                    $sent++;
                    continue;
                }

                $lastError = method_exists($report, 'getReason') ? $report->getReason() : 'push_failed';
                Log::warning('portal push failed', [
                    'employee_id' => $employeeId,
                    'endpoint' => $endpoint,
                    'reason' => $lastError,
                ]);

                if ($report->isSubscriptionExpired()) {
                    $this->deactivateEndpoint($endpoint);
                }
            }

            $this->markRecipient(
                $notificationId,
                $employeeId,
                $sent > 0 ? null : ($lastError ?: 'push_failed')
            );

            return $sent;
        } catch (\Throwable $e) {
            $this->markRecipient($notificationId, $employeeId, substr($e->getMessage(), 0, 180));
            Log::error('portal push exception: '.$e->getMessage(), ['employee_id' => $employeeId]);

            return 0;
        }
    }

    private function subscriptionsFor(int $employeeId)
    {
        $all = collect();
        foreach (['portal', config('database.default')] as $connection) {
            try {
                $rows = DB::connection($connection)
                    ->table('portal_push_subscriptions')
                    ->where('employee_id', $employeeId)
                    ->where('is_active', 1)
                    ->get();
                $all = $all->concat($rows);
            } catch (\Throwable $e) {
                Log::warning('portal push subscription lookup failed on '.$connection.': '.$e->getMessage());
            }
        }

        return $all->unique('endpoint')->values();
    }

    private function deactivateEndpoint(string $endpoint): void
    {
        foreach (['portal', config('database.default')] as $connection) {
            try {
                DB::connection($connection)
                    ->table('portal_push_subscriptions')
                    ->where('endpoint', $endpoint)
                    ->update(['is_active' => 0, 'updated_at' => now()]);
            } catch (\Throwable $e) {
                // ignore
            }
        }
    }

    private function markRecipient(int $notificationId, int $employeeId, ?string $failReason): void
    {
        $values = [
            'updated_at' => now(),
            'fail_reason' => $failReason,
            'failed_at' => $failReason ? now() : null,
        ];

        foreach (['portal', config('database.default')] as $connection) {
            try {
                $updated = DB::connection($connection)
                    ->table('portal_notification_recipients')
                    ->where('notification_id', $notificationId)
                    ->where('employee_id', $employeeId)
                    ->update($values);
                if ($updated) {
                    return;
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }
    }
}
