<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use App\Support\HrmsPermission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * عرض صفحة إدارة الصلاحيات
     */
    public function index()
    {
        if (!auth()->user()->can('الصلاحيات')) {
            abort(403, 'غير مصرح لك بهذا الإجراء.');
        }

        HrmsPermission::ensureActionPermissions();

        $permissions = Permission::orderBy('group_name')->orderBy('name')->get();
        $users = User::where('status', 'active')->get();
        $screenGroups = HrmsPermission::catalog();
        $usedNames = HrmsPermission::usedNames();
        $extraPermissions = $permissions->reject(fn ($perm) => in_array($perm->name, $usedNames, true))->values();

        return view('permissions', compact('permissions', 'users', 'screenGroups', 'extraPermissions'));
    }

    /**
     * إضافة صلاحية جديدة (للمدراء فقط)
     */
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'إضافة الصلاحيات متاحة للمدراء فقط.'
            ], 403);
        }

        $request->validate([
            'name' => 'required|string|unique:permissions,name|max:255',
            'group_name' => 'nullable|string|max:255'
        ]);

        $permission = Permission::create([
            'name' => $request->name,
            'group_name' => $request->group_name ?? 'غير مصنفة'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تمت إضافة الصلاحية بنجاح.',
            'permission' => $permission
        ]);
    }

    /**
     * جلب صلاحيات مستخدم معين (AJAX)
     */
    public function getUserPermissions(User $user)
    {
        if (!auth()->user()->can('الصلاحيات')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بهذا الإجراء.'
            ], 403);
        }

        if ($user->role === 'admin' && auth()->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكنك عرض صلاحيات المدير.'
            ], 403);
        }

        $permissions = $user->permissions()->pluck('permissions.id')->toArray();

        return response()->json([
            'success' => true,
            'permissions' => $permissions
        ]);
    }

    /**
     * تحديث صلاحيات المستخدم
     */
    public function updateUserPermissions(Request $request, User $user)
    {
        if (!auth()->user()->can('الصلاحيات')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بهذا الإجراء.'
            ], 403);
        }

        if ($user->role === 'admin' && auth()->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكنك تعديل صلاحيات المدير.'
            ], 403);
        }

        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        $submittedPermissions = array_map('intval', array_unique($request->permissions ?? []));

        // ========================================
        // الأدمن: تحكم كامل
        // ========================================
        if (auth()->user()->role === 'admin') {
            $user->permissions()->sync($submittedPermissions);
        
        // ========================================
        // غير الأدمن: يتحكم في كل شيء ماعدا "عام"
        // ========================================
        } else {
            // 1. IDs صلاحيات "عام" كأرقام
            $generalIds = Permission::where('group_name', 'عام')
                ->pluck('id')
                ->map(fn($id) => (int) $id)
                ->toArray();

            // 2. صلاحيات "عام" الموجودة فعلاً عند الموظف (لا نلمسها)
            $existingGeneral = $user->permissions()
                ->whereIn('permissions.id', $generalIds)
                ->pluck('permissions.id')
                ->map(fn($id) => (int) $id)
                ->toArray();

            // 3. من المُرسلة: نأخذ فقط غير "عام" (احتياط)
            $submittedNonGeneral = array_values(array_filter(
                $submittedPermissions, 
                fn($id) => !in_array($id, $generalIds)
            ));

            // 4. الدمج: الصلاحيات المحددة (غير عام) + صلاحيات عام القديمة (محفوظة)
            $final = array_values(array_unique(array_merge($submittedNonGeneral, $existingGeneral)));

            // 5. حفظ
            $user->permissions()->sync($final);

            // 6. تحديث الذاكرة لو يعدّل نفسه
            if ($user->id === auth()->id()) {
                auth()->user()->load('permissions');
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث صلاحيات المستخدم بنجاح.'
        ]);
    }

    public function syncMatrix()
    {
        if (auth()->user()->role !== 'admin' && !auth()->user()->can('الصلاحيات')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بهذا الإجراء.',
            ], 403);
        }

        $result = HrmsPermission::rebuildFromScratch();

        return response()->json([
            'success' => true,
            'message' => 'تم بناء الصلاحيات من الصفر ('.$result['kept'].' صلاحية). حسابات الأدمن حصلت على الكل. باقي المستخدمين احتفظوا بعرض الصفحات التي كانت لديهم فقط.',
            'result' => $result,
        ]);
    }

}