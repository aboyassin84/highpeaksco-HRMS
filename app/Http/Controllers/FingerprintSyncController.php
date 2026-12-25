<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\FingerprintSyncEvent;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FingerprintSyncController extends Controller
{
    /**
     * استقبال البصمات من سيرفر البصمة، وإرجاع الموظفين والمشاريع لنفس السيرفر.
     */
    public function receive(Request $request)
    {
        if (!$this->validToken($request)) {
            return $this->unauthorized();
        }

        $payload = $request->all();
        unset($payload['token']);

        $stored = 0;
        $errors = [];
        foreach ($this->punchItems($payload) as $index => $item) {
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

        return response()->json(array_merge([
            'success' => true,
            'stored' => $stored,
            'failed' => count($errors),
            'errors' => $errors,
            'employees_update' => true,
        ], $this->catalog($request)));
    }

    public function employees(Request $request)
    {
        if (!$this->validToken($request)) {
            return $this->unauthorized();
        }

        return response()->json($this->catalog($request));
    }

    public function projects(Request $request)
    {
        if (!$this->validToken($request)) {
            return $this->unauthorized();
        }

        return response()->json([
            'projects' => $this->projectRows(),
        ]);
    }

    private function catalog(Request $request): array
    {
        $projectId = $request->input('project_id');

        $query = Employee::query()
            ->select('id', 'name', 'job_number', 'project_id', 'is_active')
            ->with(['project:id,name'])
            ->where('is_active', true)
            ->orderBy('id');

        if ($projectId) {
            $query->where('project_id', $projectId);
        }

        $employees = $query->get()->map(function (Employee $emp) {
            return [
                'id' => $emp->id,
                'name' => $emp->name,
                'job_number' => $emp->job_number,
                'project_id' => $emp->project_id,
                'project' => $emp->project?->name,
            ];
        })->values();

        return [
            'employees' => $employees,
            'projects' => $this->projectRows(),
        ];
    }

    private function projectRows()
    {
        return Project::query()
            ->select('id', 'name')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();
    }

    private function validToken(Request $request): bool
    {
        $received = trim($request->header('Authorization') ?? (string) $request->input('token', ''));
        $received = preg_replace('/^Bearer\s+/i', '', $received);
        $expected = trim((string) env('FINGERPRINT_DEVICE_TOKEN'));

        return $expected !== '' && $received !== '' && hash_equals($expected, $received);
    }

    private function unauthorized()
    {
        return response()->json([
            'success' => false,
            'error' => 'توكين غير صالح أو مفقود',
        ], 401);
    }

    private function punchItems(array $payload): array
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

        if (
            isset($payload['event_timestamp'])
            || isset($payload['timestamp'])
            || isset($payload['zk_user_id'])
            || isset($payload['payload'])
        ) {
            return [$payload];
        }

        return [];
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
