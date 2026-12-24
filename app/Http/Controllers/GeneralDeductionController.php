<?php

namespace App\Http\Controllers;

use App\Models\GeneralDeduction;
use App\Models\Project;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GeneralDeductionController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        $month = $request->query('month', now()->format('Y-m'));
        
        $deductions = GeneralDeduction::where('month', $month)
    ->where(function($sub) use ($projectIds) {
        $sub->where('target_type', '!=', 'project')
            ->orWhereIn('target_id', $projectIds);
    })
    ->orderBy('created_at', 'desc')
    ->get();
        
        $projects = Project::whereIn('id', $projectIds)->get();
        $departments = Department::whereIn('id', function($q) use ($projectIds) {
            $q->select('department_id')->from('employees')->whereIn('project_id', $projectIds);
        })->get();
        $employees = Employee::whereIn('project_id', $projectIds)->get();
        
        return view('payroll-print.general-deductions', compact('deductions', 'projects', 'departments', 'employees', 'month'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'target_type' => 'required|in:all,project,department,employee',
            'target_id' => 'required_if:target_type,project,department,employee|nullable|exists:projects,id',
            'deduction_type' => 'required|in:percentage,fixed',
            'deduction_value' => 'required|numeric|min:0',
            'month' => 'required|regex:/^\d{4}-\d{2}$/',
            'reason' => 'nullable|string',
        ]);
        
        // التحقق من وجود خصم مكرر
        $exists = GeneralDeduction::where('month', $request->month)
            ->where('target_type', $request->target_type)
            ->where('target_id', $request->target_id)
            ->where('name', $request->name)
            ->exists();
        
        if ($exists) {
            return back()->with('error', 'يوجد خصم بنفس الاسم لهذا المستهدف في نفس الشهر');
        }
        
        GeneralDeduction::create($request->all());
        
        return back()->with('success', 'تم إضافة الخصم بنجاح');
    }
    
    public function update(Request $request, $id)
    {
        $deduction = GeneralDeduction::findOrFail($id);
        
        $request->validate([
            'deduction_value' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'reason' => 'nullable|string',
        ]);
        
        $deduction->update([
            'deduction_value' => $request->deduction_value,
            'is_active' => $request->has('is_active'),
            'reason' => $request->reason,
        ]);
        
        return back()->with('success', 'تم تحديث الخصم بنجاح');
    }
    
    public function destroy($id)
    {
        $deduction = GeneralDeduction::findOrFail($id);
        $deduction->delete();
        
        return back()->with('success', 'تم حذف الخصم بنجاح');
    }
    
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:general_deductions,id',
        ]);
        
        GeneralDeduction::whereIn('id', $request->ids)->delete();
        
        return back()->with('success', 'تم حذف الخصومات المحددة بنجاح');
    }
    
    public function copyFromPreviousMonth(Request $request)
    {
        $request->validate([
            'from_month' => 'required|regex:/^\d{4}-\d{2}$/',
            'to_month' => 'required|regex:/^\d{4}-\d{2}$/',
        ]);
        
        $deductions = GeneralDeduction::where('month', $request->from_month)->get();
        
        foreach ($deductions as $deduction) {
            GeneralDeduction::create([
                'name' => $deduction->name,
                'target_type' => $deduction->target_type,
                'target_id' => $deduction->target_id,
                'deduction_type' => $deduction->deduction_type,
                'deduction_value' => $deduction->deduction_value,
                'month' => $request->to_month,
                'reason' => $deduction->reason,
                'is_active' => true,
            ]);
        }
        
        return back()->with('success', 'تم نسخ الخصومات من الشهر السابق بنجاح');
    }
}