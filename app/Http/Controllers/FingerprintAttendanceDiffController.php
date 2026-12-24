<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FingerprintAttendanceDiffController extends Controller
{
    public function index(Request $request)
    {
        $employeeId = $request->input('employee_id');
        $search     = $request->input('search');

        $dateFrom = $request->input('date_from', Carbon::now()->startOfMonth()->toDateString());
        $dateTo   = $request->input('date_to',   Carbon::now()->toDateString());

        $query = DB::table('fingerprint_sync_events as fse')
            ->leftJoin('attendances as a', function ($join) {
                $join->on('a.employee_id', '=', 'fse.employee_id')
                     ->whereRaw('DATE(a.date) = DATE(fse.event_timestamp)');
            })
            ->leftJoin('employees as e', 'e.id', '=', 'fse.employee_id')
            ->leftJoin('projects as p', 'p.id', '=', 'e.project_id')
            ->select(
                'fse.employee_id',
                DB::raw('DATE(fse.event_timestamp) as event_date'),
                DB::raw('COUNT(*) as fingerprint_events_count'),
                DB::raw("GROUP_CONCAT(DATE_FORMAT(fse.event_timestamp, '%H:%i:%s') ORDER BY fse.event_timestamp SEPARATOR ', ') as event_times"),
                // 👇 الأخطاء (مجمعة)
                DB::raw("GROUP_CONCAT(DISTINCT NULLIF(fse.error_message, '') SEPARATOR ' | ') as error_messages"),
                // 👇 Actions (اختياري - مفيد)
                DB::raw("GROUP_CONCAT(DISTINCT fse.action SEPARATOR ', ') as actions"),
                // بيانات الموظف
                'e.name as employee_name',
                'e.job_number',
                'e.job_title',
                'p.name as project_name'
            )
            ->whereNull('a.id')
            ->groupBy(
                'fse.employee_id',
                DB::raw('DATE(fse.event_timestamp)'),
                'e.name',
                'e.job_number',
                'e.job_title',
                'p.name'
            )
            ->orderByDesc('event_date')
            ->orderBy('fse.employee_id');

        if (!empty($employeeId)) {
            $query->where('fse.employee_id', $employeeId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('e.name', 'like', "%{$search}%")
                  ->orWhere('e.job_number', 'like', "%{$search}%");
            });
        }

        if (!empty($dateFrom)) {
            $query->whereDate('fse.event_timestamp', '>=', $dateFrom);
        }

        if (!empty($dateTo)) {
            $query->whereDate('fse.event_timestamp', '<=', $dateTo);
        }

        $rows = $query->paginate(25)->withQueryString();

        return view('reports.fingerprint_attendance_diff', compact(
            'rows',
            'employeeId',
            'dateFrom',
            'dateTo',
            'search'
        ));
    }
    
    public function resend(Request $request)
{
    $request->validate([
        'employee_id' => 'required|integer',
        'event_date'  => 'required|date',
    ]);

    $employeeId = $request->input('employee_id');
    $eventDate  = $request->input('event_date');

    // تحويل processed = 0 لكل الحركات في نفس اليوم لنفس الموظف
    $affected = DB::table('fingerprint_sync_events')
        ->where('employee_id', $employeeId)
        ->whereDate('event_timestamp', $eventDate)
        ->update([
            'processed'    => 0,
            'processed_at' => null,
        ]);

    return response()->json([
        'success'  => true,
        'affected' => $affected,
        'message'  => "تم إعادة إرسال {$affected} حركة للمعالجة",
    ]);
}
}