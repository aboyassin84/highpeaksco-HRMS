<?php

namespace App\Http\Controllers;

use App\Models\JobTitle;
use Illuminate\Http\Request;

class JobTitleController extends Controller
{
    public function index()
    {
        // جلب المسميات الوظيفية مع عدد الموظفين النشطين فقط في كل مسمى
        $jobTitles = JobTitle::withCount(['employees' => function($query) {
            $query->where('is_active', 1);
        }])->get();
        
        return view('job_titles', compact('jobTitles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:job_titles',
            'description' => 'nullable|string',
        ]);

        JobTitle::create($request->all());
        return redirect()->route('job_titles.index')->with('success', 'تم إضافة المسمى الوظيفي بنجاح');
    }

    public function update(Request $request, JobTitle $jobTitle)
    {
        $request->validate([
            'name' => 'required|string|unique:job_titles,name,' . $jobTitle->id,
            'description' => 'nullable|string',
        ]);

        $jobTitle->update($request->all());
        return redirect()->route('job_titles.index')->with('success', 'تم تعديل المسمى الوظيفي بنجاح');
    }

    public function destroy(JobTitle $jobTitle)
    {
        // التحقق من وجود موظفين مرتبطين بهذا المسمى قبل الحذف
        $employeesCount = Employee::where('job_title', $jobTitle->name)->count();
        
        if ($employeesCount > 0) {
            return redirect()->route('job_titles.index')->with('error', 'لا يمكن حذف هذا المسمى الوظيفي لأنه مرتبط بـ ' . $employeesCount . ' موظف/موظفين');
        }
        
        $jobTitle->delete();
        return redirect()->route('job_titles.index')->with('success', 'تم حذف المسمى الوظيفي بنجاح');
    }
}