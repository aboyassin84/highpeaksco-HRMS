<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\FingerprintSyncEvent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FingerprintSyncController extends Controller
{
    /**
     * استقبال بصمات سيرفر البصمة الخارجي وحفظها في fingerprint_sync_events.
     * المعالجة إلى جدول الحضور تتم لاحقاً بأمر fingerprint:process-sync.
     */
    public function receive(Request $request)
    {
        if (!$this->validToken($request)) {
            return response()->json([
                'success' => false,
                'error' => 'توكين غير صالح أو مفقود',
            ], 401);
        }

        $payload = $request->all();
        unset($payload['token']);

        $items = $this->normalizeItems($payload);
        if ($items === []) {
            return response()->json([
                'success' => false,
                'error' => 'لا توجد بيانات بصمة في الطلب',
            ], 422);
        }

        $stored = 0;
        $errors = [];

        foreach ($items as $index => $item) {
            try {
                $this->storeEvent(is_array($item) ? $item : []);
                $stored++;
            } catch (\Throwable $e) {
                Log::warning('Fingerprint sync event rejected', [
                    'index' => $index,
                    'error' => $e->getMessage(),
                ]);
                $errors[] = [
                    'index' => $index,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'success' => $stored > 0,
            'stored' => $stored,
            'failed' => count($errors),
            'errors' => $errors,
        ], $stored > 0 ? 200 : 422);
    }

    private function validToken(Request $request): bool
    {
        $received = trim($request->header('Authorization') ?? (string) $request->input('token', ''));
        $received = preg_replace('/^Bearer\s+/i', '', $received);
        $expected = trim((string) env('FINGERPRINT_DEVICE_TOKEN'));

        return $expected !== '' && $received !== '' && hash_equals($expected, $received);
    }

    private function normalizeItems(array $payload): array
    {
        if (isset($payload['events']) && is_array($payload['events'])) {
            return array_values($payload['events']);
        }

        if (isset($payload['attendances']) && is_array($payload['attendances'])) {
            return array_values($payload['attendances']);
        }

        if ($payload !== [] && array_is_list($payload)) {
            return $payload;
        }

        if ($payload === []) {
            return [];
        }

        return [$payload];
    }

    private function storeEvent(array $item): void
    {
        $employeeId = $item['employee_id']
            ?? $item['zk_user_id']
            ?? $item['user_id']
            ?? data_get($item, 'payload.parts.0');

        $timestamp = $item['event_timestamp']
            ?? $item['timestamp']
            ?? data_get($item, 'payload.parts.1');

        $action = $item['action'] ?? $item['status'] ?? 'check_in';
        if (!in_array($action, ['check_in', 'check_out'], true)) {
            $action = ((string) $action === '1') ? 'check_in' : 'check_out';
        }

        $device = $item['device_ip']
            ?? $item['device_serial']
            ?? data_get($item, 'device_serial');

        if (!$employeeId || !$timestamp) {
            throw new \InvalidArgumentException('employee_id و event_timestamp مطلوبان');
        }

        if (!Employee::where('id', $employeeId)->exists()) {
            throw new \InvalidArgumentException('الموظف غير موجود: '.$employeeId);
        }

        FingerprintSyncEvent::create([
            'employee_id' => (int) $employeeId,
            'event_timestamp' => Carbon::parse($timestamp),
            'action' => $action,
            'device_ip' => $device,
            'processed' => false,
            'raw_data' => $item,
        ]);
    }
}
