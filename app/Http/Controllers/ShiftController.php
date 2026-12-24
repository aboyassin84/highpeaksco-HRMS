<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::withCount('employees')->get();
        
        // إضافة المشاريع لكل وردية
        foreach ($shifts as $shift) {
            // جلب أسماء المشاريع المرتبطة بالوردية
            $projects = DB::table('employees')
                ->join('projects', 'employees.project_id', '=', 'projects.id')
                ->where('employees.shift_id', $shift->id)
                ->whereNotNull('employees.project_id')
                ->select('projects.id', 'projects.name')
                ->distinct()
                ->get();
            
            $shift->projects = $projects;
            $shift->projects_count = $projects->count();
            $shift->projects_names = $projects->pluck('name')->implode(' - ');
        }
        
        return view('shifts', compact('shifts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'description' => 'nullable|string',
        ]);

        // حساب عدد الساعات
        $startTime = Carbon::createFromFormat('H:i', $request->start_time);
        $endTime = Carbon::createFromFormat('H:i', $request->end_time);

        if ($endTime->lessThan($startTime)) {
            $endTime->addDay();
        }

        $minutes = $startTime->diffInMinutes($endTime, true);
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        $decimalMinutes = $remainingMinutes == 30 ? 0.5 : round($remainingMinutes / 60, 1);
        $formattedHours = $hours + $decimalMinutes;

        Shift::create([
            'name' => $request->name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'hours' => $formattedHours,
            'description' => $request->description,
        ]);

        return redirect()->route('shifts.index')->with('success', 'تم إضافة الشيفت بنجاح');
    }

    public function update(Request $request, Shift $shift)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'description' => 'nullable|string',
        ]);

        $startTime = Carbon::createFromFormat('H:i', $request->start_time);
        $endTime = Carbon::createFromFormat('H:i', $request->end_time);

        if ($endTime->lessThan($startTime)) {
            $endTime->addDay();
        }

        $minutes = $startTime->diffInMinutes($endTime, true);
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        $decimalMinutes = $remainingMinutes == 30 ? 0.5 : round($remainingMinutes / 60, 1);
        $formattedHours = $hours + $decimalMinutes;

        $shift->update([
            'name' => $request->name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'hours' => $formattedHours,
            'description' => $request->description,
        ]);

        return redirect()->route('shifts.index')->with('success', 'تم تعديل الشيفت بنجاح');
    }

    public function destroy(Shift $shift)
    {
        $employeesCount = $shift->employees()->count();
        
        if ($employeesCount > 0) {
            return redirect()->route('shifts.index')
                ->with('error', "لا يمكن حذف هذه الوردية لأنها مرتبطة بـ {$employeesCount} موظف");
        }

        $shift->delete();
        return redirect()->route('shifts.index')->with('success', 'تم حذف الشيفت بنجاح');
    }
}