<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\DailyWorkerLog;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DailyWorkersController extends Controller
{
    public function index(Request $request)
    {
        // معايير الفلترة
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projectId = $request->get('project_id');
        if ($projectId && !in_array((int) $projectId, array_map('intval', $projectIds))) {
            $projectId = null;
        }
        $selectedMonth = $request->get('month', Carbon::now()->format('Y-m'));

        $projects = Project::where('is_active', true)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();
        
        // تحويل الشهر إلى نطاق تاريخ
        $startDate = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $selectedMonth)->endOfMonth();
        
        // جلب جميع اليوميات للشهر المحدد
        $query = DailyWorkerLog::with('project')
            ->whereIn('project_id', $projectIds)
            ->whereBetween('work_date', [$startDate, $endDate]);

        if ($projectId) {
            $query->where('project_id', $projectId);
        }
        
        $dailyLogs = $query->orderBy('work_date', 'desc')->get();
        
        // إحصائيات الشهر
        $monthStats = $this->getMonthStatistics($projectId, $selectedMonth);
        
        // تحديد حالة ظهور الشهر في الرواتب (الآن على مستوى الشهر)
        $monthVisibility = $this->getMonthVisibility($projectId, $selectedMonth);
        
        return view('daily_workers', compact(
            'projects',
            'dailyLogs',
            'monthStats',
            'projectId',
            'selectedMonth',
            'monthVisibility'
        ));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'work_date' => 'required|date',
            'worker_count' => 'required|integer|min:1',
            'daily_wage' => 'required|numeric|min:0',
            'work_description' => 'required|string'
            // تم إزالة show_in_payroll من الفاليديشن لأنها الآن على مستوى الشهر
        ]);
        
        // التحقق من أن التاريخ ضمن الشهر المحدد
        $selectedMonth = $request->session()->get('selected_month', Carbon::now()->format('Y-m'));
        $workDate = Carbon::parse($request->work_date);
        $monthStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $monthEnd = Carbon::createFromFormat('Y-m', $selectedMonth)->endOfMonth();
        
        if ($workDate->lt($monthStart) || $workDate->gt($monthEnd)) {
            return response()->json([
                'success' => false,
                'message' => 'يجب أن يكون تاريخ اليومية ضمن الشهر المحدد'
            ], 422);
        }
        
        $totalAmount = $request->worker_count * $request->daily_wage;
        
        // الحصول على حالة ظهور الشهر في الرواتب
        $monthVisibility = $this->getMonthVisibility($request->project_id, $selectedMonth);
        
        DailyWorkerLog::create([
            'project_id' => $request->project_id,
            'work_date' => $request->work_date,
            'worker_count' => $request->worker_count,
            'daily_wage' => $request->daily_wage,
            'work_description' => $request->work_description,
            'total_amount' => $totalAmount,
            'show_in_payroll' => $monthVisibility['all_visible'] // استخدام حالة الشهر
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'تم إضافة اليومية بنجاح'
        ]);
    }
    
    public function update(Request $request, $id)
    {
        $log = DailyWorkerLog::findOrFail($id);
        
        $request->validate([
            'worker_count' => 'required|integer|min:1',
            'daily_wage' => 'required|numeric|min:0',
            'work_description' => 'required|string'
            // تم إزالة show_in_payroll من الفاليديشن
        ]);
        
        $totalAmount = $request->worker_count * $request->daily_wage;
        
        $log->update([
            'worker_count' => $request->worker_count,
            'daily_wage' => $request->daily_wage,
            'work_description' => $request->work_description,
            'total_amount' => $totalAmount
            // لا يتم تحديث show_in_payroll لأنها الآن على مستوى الشهر
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'تم تحديث اليومية بنجاح'
        ]);
    }
    
    public function destroy($id)
    {
        $log = DailyWorkerLog::findOrFail($id);
        $log->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'تم حذف اليومية بنجاح'
        ]);
    }
    
    // إزالة دالة togglePayroll لأن التحكم الآن على مستوى الشهر
    
    public function toggleAllPayroll(Request $request)
    {
        $projectId = $request->project_id;
        $month = $request->month;
        $show = $request->show_in_payroll == '1';
        
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        
        $query = DailyWorkerLog::whereBetween('work_date', [$startDate, $endDate]);
        
        if ($projectId) {
            $query->where('project_id', $projectId);
        }
        
        $updated = $query->update(['show_in_payroll' => $show]);
        
        return response()->json([
            'success' => true,
            'updated' => $updated,
            'message' => $show ? 
                'تم عرض جميع اليوميات في الرواتب' : 
                'تم إخفاء جميع اليوميات من الرواتب'
        ]);
    }
    
    private function getMonthStatistics($projectId, $month)
    {
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        
        $query = DailyWorkerLog::whereBetween('work_date', [$startDate, $endDate]);
        
        if ($projectId) {
            $query->where('project_id', $projectId);
        }
        
        $logs = $query->get();
        
        // إحصائيات المرتبات
        $payrollQuery = Payroll::whereBetween('month', [$startDate->format('Y-m'), $endDate->format('Y-m')])
            ->where('status', 'finalized');
            
        if ($projectId) {
            $payrollQuery->where('project_id', $projectId);
        }
        
        $payrolls = $payrollQuery->get();
        
        return [
            'total_logs' => $logs->count(),
            'total_workers' => $logs->sum('worker_count'),
            'total_amount' => $logs->sum('total_amount'),
            'visible_in_payroll' => $logs->where('show_in_payroll', true)->sum('total_amount'),
            'hidden_in_payroll' => $logs->where('show_in_payroll', false)->sum('total_amount'),
            'employee_count' => $payrolls->unique('employee_id')->count(),
            'total_salaries' => $payrolls->sum('net_salary'),
            'month_name' => $startDate->translatedFormat('F Y')
        ];
    }
    
    // دالة جديدة: تحديد حالة ظهور الشهر في الرواتب
    private function getMonthVisibility($projectId, $month)
    {
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        
        $query = DailyWorkerLog::whereBetween('work_date', [$startDate, $endDate]);
        
        if ($projectId) {
            $query->where('project_id', $projectId);
        }
        
        $logs = $query->get();
        
        $totalLogs = $logs->count();
        $visibleLogs = $logs->where('show_in_payroll', true)->count();
        $hiddenLogs = $logs->where('show_in_payroll', false)->count();
        
        return [
            'total_logs' => $totalLogs,
            'visible_logs' => $visibleLogs,
            'hidden_logs' => $hiddenLogs,
            'all_visible' => $totalLogs > 0 && $hiddenLogs === 0,
            'all_hidden' => $totalLogs > 0 && $visibleLogs === 0,
            'mixed' => $visibleLogs > 0 && $hiddenLogs > 0
        ];
    }
    
    public function edit($id)
    {
        $log = DailyWorkerLog::findOrFail($id);
        
        return response()->json([
            'worker_count' => $log->worker_count,
            'daily_wage' => $log->daily_wage,
            'work_description' => $log->work_description,
            'show_in_payroll' => $log->show_in_payroll
        ]);
    }
}