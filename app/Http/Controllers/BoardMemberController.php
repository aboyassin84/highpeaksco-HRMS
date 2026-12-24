<?php

namespace App\Http\Controllers;

use App\Models\BoardMember;
use App\Models\Project;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BoardMemberController extends Controller
{
    public function index()
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $boardMembers = BoardMember::with(['project', 'site'])
            ->where(function ($q) use ($projectIds) {
                $q->whereIn('project_id', $projectIds)
                  ->orWhereNull('project_id');
            })
            ->get();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        $sites = Site::all();
        return view('board-members', compact('boardMembers', 'projects', 'sites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'entity' => 'required',
        ]);

        [$type, $id] = explode('_', $request->entity);

        BoardMember::create([
            'name' => $request->name,
            'position' => $request->position,
            'email' => $request->email,
            'phone' => $request->phone,
            'notes' => $request->notes,
            'project_id' => $type === 'project' ? $id : null,
            'site_id' => $type === 'site' ? $id : null,
        ]);

        return redirect()->route('board-members.index')
            ->with('success', 'تم إضافة المدير بنجاح.');
    }

    public function update(Request $request, BoardMember $boardMember)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'entity' => 'required',
        ]);

        [$type, $id] = explode('_', $request->entity);

        $boardMember->update([
            'name' => $request->name,
            'position' => $request->position,
            'email' => $request->email,
            'phone' => $request->phone,
            'notes' => $request->notes,
            'project_id' => $type === 'project' ? $id : null,
            'site_id' => $type === 'site' ? $id : null,
        ]);

        return redirect()->route('board-members.index')
            ->with('success', 'تم تحديث بيانات المدير بنجاح.');
    }

    public function destroy(BoardMember $boardMember)
    {
        $boardMember->delete();
        return redirect()->route('board-members.index')
            ->with('success', 'تم حذف المدير بنجاح.');
    }
}