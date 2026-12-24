<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FreeReportsController extends Controller
{
    // عرض قائمة التقارير
    public function index()
    {
        $reports = Report::latest()->paginate(20);
        return view('free_reports.index', compact('reports'));
    }

    // عرض نموذج إنشاء تقرير
    public function create()
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        return view('free_reports.create', compact('projects'));
    }

    // حفظ التقرير
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'report_date' => 'nullable|date',
        ]);

        $data = $request->all();
        $data['created_by'] = auth()->id();
        $data['sender_name'] = $data['sender_name'] ?? auth()->user()->name;
        
        $report = Report::create($data);

        // إذا كان يريد الطباعة فوراً
        if ($request->has('print')) {
            return redirect()->route('reports.print', $report->id);
        }

        return redirect()->route('reports.index')
            ->with('success', '✅ تم حفظ التقرير بنجاح!');
    }

    // عرض التقرير
    public function show(Report $report)
    {
        return view('free_reports.show', compact('report'));
    }

    // طباعة التقرير
    public function print(Report $report)
    {
        return view('free_reports.print', compact('report'));
    }

    // تعديل التقرير
    public function edit(Report $report)
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        return view('free_reports.edit', compact('report', 'projects'));
    }

    // تحديث التقرير
    public function update(Request $request, Report $report)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $report->update($request->all());

        return redirect()->route('reports.index')
            ->with('success', '✅ تم تحديث التقرير بنجاح!');
    }

    // حذف التقرير
    public function destroy(Report $report)
    {
        $report->delete();
        return redirect()->route('reports.index')
            ->with('success', '🗑️ تم حذف التقرير بنجاح!');
    }
}