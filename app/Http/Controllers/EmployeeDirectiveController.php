<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDirective;
use App\Models\EmployeeDirectiveFile;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EmployeeDirectiveController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $month = $request->query('month', now()->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        $selectedProject = $request->query('project_id');
        $selectedEmployee = $request->query('employee_id');

        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        $employees = collect();
        if ($selectedProject && in_array((int) $selectedProject, array_map('intval', $projectIds), true)) {
            $employees = $this->employeesForProject((int) $selectedProject);
        }

        $query = EmployeeDirective::with(['project', 'employee', 'files', 'createdBy'])
            ->whereIn('project_id', $projectIds)
            ->where('month', $month);

        if ($selectedProject && in_array((int) $selectedProject, array_map('intval', $projectIds), true)) {
            $query->where('project_id', $selectedProject);
        }

        if ($selectedEmployee) {
            $query->where('employee_id', $selectedEmployee);
        }

        $directives = $query->latest('document_date')->latest('id')->get();

        $editPayload = $directives->mapWithKeys(function ($directive) {
            return [
                $directive->id => [
                    'id' => $directive->id,
                    'date' => optional($directive->document_date)->format('Y-m-d'),
                    'details' => $directive->details,
                    'project' => optional($directive->project)->name,
                    'employee' => optional($directive->employee)->name,
                    'files' => $directive->files->map(function ($file) {
                        return [
                            'id' => $file->id,
                            'name' => $file->original_name ?: 'مستند',
                            'url' => $file->publicUrl(),
                            'mime' => $file->mime_type,
                        ];
                    })->values(),
                ],
            ];
        });

        $stats = [
            'directives' => $directives->count(),
            'files' => $directives->sum(fn ($d) => $d->files->count()),
            'employees' => $directives->pluck('employee_id')->unique()->count(),
            'projects' => $directives->pluck('project_id')->unique()->count(),
        ];

        return view('employee-directives.index', compact(
            'projects',
            'employees',
            'directives',
            'editPayload',
            'stats',
            'month',
            'selectedProject',
            'selectedEmployee'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->toArray();

        $validated = $request->validate([
            'project_id' => ['required', 'integer'],
            'employee_id' => ['required', 'integer'],
            'document_date' => ['required', 'date'],
            'details' => ['required', 'string'],
            'documents' => ['required', 'array', 'min:1'],
            'documents.*' => ['file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp'],
        ], [
            'project_id.required' => 'اختر المشروع',
            'employee_id.required' => 'اختر الموظف',
            'document_date.required' => 'حدد التاريخ',
            'details.required' => 'اكتب التفاصيل',
            'documents.required' => 'ارفع مستند واحد على الأقل',
            'documents.min' => 'ارفع مستند واحد على الأقل',
        ]);

        if (!in_array((int) $validated['project_id'], $projectIds, true)) {
            return back()->with('error', 'لا يمكنك الرفع على هذا المشروع')->withInput();
        }

        $employee = Employee::where('id', $validated['employee_id'])
            ->where('project_id', $validated['project_id'])
            ->first();

        if (!$employee) {
            return back()->with('error', 'الموظف غير مرتبط بالمشروع المختار')->withInput();
        }

        $date = Carbon::parse($validated['document_date']);

        $directive = EmployeeDirective::create([
            'project_id' => $validated['project_id'],
            'employee_id' => $validated['employee_id'],
            'document_date' => $date->toDateString(),
            'month' => $date->format('Y-m'),
            'details' => $validated['details'],
            'created_by' => $user->id,
        ]);

        foreach ($request->file('documents', []) as $file) {
            $path = $file->store('directives/' . $directive->id, 'public');
            EmployeeDirectiveFile::create([
                'employee_directive_id' => $directive->id,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        return redirect()
            ->route('employee-directives.index', ['month' => $date->format('Y-m')])
            ->with('success', 'تم حفظ التوجيه والمستندات');
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->toArray();

        $directive = EmployeeDirective::with('files')->findOrFail($id);
        if (!in_array((int) $directive->project_id, $projectIds, true)) {
            return back()->with('error', 'لا يمكنك تعديل هذا السجل');
        }

        $validated = $request->validate([
            'document_date' => ['required', 'date'],
            'details' => ['required', 'string'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp'],
            'remove_files' => ['nullable', 'array'],
            'remove_files.*' => ['integer'],
        ], [
            'document_date.required' => 'حدد التاريخ',
            'details.required' => 'اكتب التفاصيل',
        ]);

        $removeIds = collect($request->input('remove_files', []))->map(fn ($id) => (int) $id)->all();
        $remaining = $directive->files->whereNotIn('id', $removeIds)->count();
        $newFiles = $request->file('documents', []) ?: [];
        if ($remaining + count($newFiles) < 1) {
            return back()->with('error', 'يجب أن يبقى مستند واحد على الأقل')->withInput();
        }

        $date = Carbon::parse($validated['document_date']);
        $directive->update([
            'document_date' => $date->toDateString(),
            'month' => $date->format('Y-m'),
            'details' => $validated['details'],
        ]);

        foreach ($directive->files->whereIn('id', $removeIds) as $file) {
            if ($file->file_path && Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }
            $file->delete();
        }

        foreach ($newFiles as $file) {
            $path = $file->store('directives/' . $directive->id, 'public');
            EmployeeDirectiveFile::create([
                'employee_directive_id' => $directive->id,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        return redirect()
            ->route('employee-directives.index', ['month' => $date->format('Y-m')])
            ->with('success', 'تم تعديل التوجيه والمستندات');
    }

    public function destroyFile($file)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->toArray();

        $file = EmployeeDirectiveFile::with('directive')->findOrFail($file);
        if (!in_array((int) $file->directive->project_id, $projectIds, true)) {
            return back()->with('error', 'لا يمكنك حذف هذا المستند');
        }

        if ($file->directive->files()->count() <= 1) {
            return back()->with('error', 'لا يمكن حذف آخر مستند. أضف بديلاً أولاً');
        }

        if ($file->file_path && Storage::disk('public')->exists($file->file_path)) {
            Storage::disk('public')->delete($file->file_path);
        }
        $file->delete();

        return back()->with('success', 'تم حذف المستند');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->toArray();

        $directive = EmployeeDirective::with('files')->findOrFail($id);

        if (!in_array((int) $directive->project_id, $projectIds, true)) {
            return back()->with('error', 'لا يمكنك حذف هذا السجل');
        }

        foreach ($directive->files as $file) {
            if ($file->file_path && Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }
        }

        Storage::disk('public')->deleteDirectory('directives/' . $directive->id);
        $directive->delete();

        return back()->with('success', 'تم حذف التوجيه والمستندات');
    }

    public function employees(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->toArray();
        $projectId = (int) $request->query('project_id');

        if (!$projectId || !in_array($projectId, $projectIds, true)) {
            return response()->json(['success' => true, 'data' => []]);
        }

        return response()->json([
            'success' => true,
            'data' => $this->employeesForProject($projectId)->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'job_number' => $employee->job_number,
                ];
            })->values(),
        ]);
    }

    private function employeesForProject(int $projectId)
    {
        return Employee::where('project_id', $projectId)
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get(['id', 'name', 'job_number', 'is_active']);
    }
}
