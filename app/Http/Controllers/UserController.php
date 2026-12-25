<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // عرض قائمة المستخدمين
    public function index()
    {
        User::ensureArabicNameColumn();
        $users = User::all();
        return view('users', compact('users'));
    }

  public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:active,inactive',
        'arabic_name' => 'nullable|string|max:255',
    ]);

    try {
        User::ensureArabicNameColumn();
        $user = User::findOrFail($id);
        $user->status = $request->status;
        if ($request->exists('arabic_name')) {
            $user->arabic_name = trim((string) $request->arabic_name);
        }
        $user->save();

        return redirect()->back()->with('success', 'تم تحديث بيانات المستخدم بنجاح.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'حدث خطأ أثناء تحديث الحالة: ' . $e->getMessage());
    }
}

}