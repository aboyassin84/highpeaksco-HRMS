<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserProjectController extends Controller
{
    public function index()
    {
        $query = User::with('projects');

        /** @var \App\Models\User $user */
        $user = auth()->user();
        
        // إذا كان المستخدم ليس لديه صلاحية "منظومة" (أي مستخدم عادي)
        if (!$user->hasPermission('منظومة')) {
            $query->where(function ($q) {
                // استثناء المستخدمين الذين لديهم صلاحية "منظومة"
                $q->whereDoesntHave('permissions', function ($q) {
                    $q->where('name', 'منظومة');
                })
                // واستثناء المستخدمين الذين دورهم "admin"
                ->where('role', '!=', 'admin');
            });
        }
        // إذا كان لديه صلاحية "منظومة" (أدمن)، يرى الكل بدون فلترة

        $users = $query->get();

        return view('user_projects.index', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $projects = Project::all();
        return view('user_projects.edit', compact('user', 'projects'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'project_ids' => 'array',
            'project_ids.*' => 'exists:projects,id',
        ]);

        try {
            DB::beginTransaction();

            $user = User::findOrFail($id);
            $user->projects()->sync($request->input('project_ids', []));

            DB::commit();
            return redirect()->route('user_projects.index')->with('success', 'تم تحديث المشاريع المعينة للمستخدم بنجاح!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'حدث خطأ أثناء تحديث المشاريع: ' . $e->getMessage()]);
        }
    }
}