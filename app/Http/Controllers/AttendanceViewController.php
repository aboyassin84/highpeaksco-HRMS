<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Project;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceViewController extends Controller
{
    /**
     * عرض صفحة خفيفة للعرض فقط مع التركيز على الملاحظات
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        // جلب المشاريع للفلتر
        $projects = Project::whereIn('id', $projectIds)->get();

        // جلب الأقسام المرتبطة بمشاريع المستخدم
        $departments = Department::whereIn('id', function ($query) use ($projectIds) {
            $query->select('department_id')
                ->from('employees')
                ->whereIn('project_id', $projectIds)
                ->distinct();
        })->select('id', 'name')->get();

        // لا نجلب الملاحظات هنا - ستجلب عبر AJAX ديناميكياً
        $uniqueNotes = [];

        return view('attendance.view_only', compact('projects', 'departments', 'uniqueNotes'));
    }

    /**
     * جلب البيانات لجدول العرض فقط (Ajax لـ DataTables)
     */
    public function getData(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        // ✅ بناء الاستعلام الأساسي أولاً
        $query = Attendance::with(['employee', 'employee.department', 'bonuses', 'penalties', 'creator', 'updater'])
            ->whereHas('employee', function ($q) use ($projectIds, $request) {
                $q->whereIn('project_id', $projectIds);

                // فلتر القسم
                $departmentFilter = $request->input('department_filter', 'all');
                if ($departmentFilter !== 'all') {
                    if ($departmentFilter === 'operational_only') {
                        $q->whereHas('department', function ($deptQ) {
                            $deptQ->where('name', 'like', '%القوة التشغيلية و العمالة%');
                        });
                    } elseif ($departmentFilter === 'except_operational') {
                        $q->whereHas('department', function ($deptQ) {
                            $deptQ->where('name', 'not like', '%القوة التشغيلية و العمالة%');
                        });
                    } elseif (str_starts_with($departmentFilter, 'dept_')) {
                        $deptId = str_replace('dept_', '', $departmentFilter);
                        $q->where('department_id', $deptId);
                    }
                }

                // فلتر المشروع
                if ($projectId = $request->input('project_id')) {
                    $q->where('project_id', $projectId);
                }

                // فلتر النشاط/VIP/مستثنى
                if ($isActive = $request->input('is_active')) {
                    if ($isActive === 'active') {
                        $q->where('is_active', true);
                    } elseif ($isActive === 'inactive') {
                        $q->where('is_active', false);
                    } elseif ($isActive === 'vip') {
                        $q->where('employee_type', 'vip');
                    } elseif ($isActive === 'excluded') {
                        $q->where('employee_type', 'excluded');
                    }
                }

                // فلتر اسم الموظف
                if ($employeeName = $request->input('employee_name')) {
                    $q->where('name', 'like', "%{$employeeName}%");
                }
            });

        // ✅ فلتر نوع التسجيل (بعد تعريف $query)
        if ($recordType = $request->input('record_type')) {
            switch ($recordType) {
                case 'manual':
                    $query->where(function($q) {
                        $q->where('notes', 'like', '%يدوي%')
                          ->orWhere('notes', 'like', '%تعديل يدوي%');
                    });
                    break;
                case 'fingerprint':
                    $query->where('notes', 'like', '%بصمة%');
                    break;
                case 'automatic':
                    $query->where(function($q) {
                        $q->where('notes', 'like', '%VIP تلقائي%')
                          ->orWhere('notes', 'like', '%جماعي تلقائي%');
                    });
                    break;
                case 'converted':
                    $query->where('notes', 'like', '%تحويل من غياب%');
                    break;
                case 'no_notes':
                    $query->where(function($q) {
                        $q->whereNull('notes')
                          ->orWhere('notes', '=', '')
                          ->orWhere('notes', '=', 'حضور')
                          ->orWhere('notes', '=', 'غياب');
                    });
                    break;
                case 'noll':
                    $query->where(function($q) {
                        $q->where('notes', 'like', '%نولل%')
                          ->orWhere('notes', 'like', '%noll%')
                          ->orWhere('notes', 'like', '%نول%');
                    });
                    break;
                case 'suspicious':
                    $query->where(function($q) {
                        $q->whereNull('notes')
                          ->orWhere('notes', '=', '')
                          ->orWhere('notes', 'like', '%يدوي%')
                          ->orWhere('notes', 'like', '%نولل%')
                          ->orWhere('notes', 'like', '%حضور$%')
                          ->orWhere('notes', 'like', '%غياب$%')
                          ->orWhereRaw('LENGTH(notes) < 10');
                    });
                    break;
            }
        }

        // ✅ فلتر التاريخ (شهر أو يوم)
        if ($month = $request->input('month')) {
            $query->whereMonth('date', Carbon::parse($month)->month)
                ->whereYear('date', Carbon::parse($month)->year);
        } elseif ($date = $request->input('date')) {
            $query->whereDate('date', $date);
        } else {
            // افتراضي: الشهر الحالي
            $query->whereMonth('date', now()->month)->whereYear('date', now()->year);
        }

        // ✅ فلتر الحالة
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // ✅ فلتر الملاحظات (اختيار متعدد)
        if ($notes = $request->input('notes')) {
            $notesArray = is_array($notes) ? $notes : [$notes];
            $query->where(function ($q) use ($notesArray) {
                foreach ($notesArray as $note) {
                    $q->orWhere('notes', 'like', "%{$note}%");
                }
            });
        }

        // ✅ دعم البحث من DataTables
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('date', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($emp) use ($search) {
                        $emp->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $perPage = $request->input('length', 50);
        $attendances = $query->orderBy('date', 'desc')->paginate($perPage);

        if ($request->ajax()) {
            return response()->json([
                'draw' => (int)$request->input('draw'),
                'recordsTotal' => Attendance::whereHas('employee', fn($q) => $q->whereIn('project_id', $projectIds))->count(),
                'recordsFiltered' => $query->count(),
                'data' => $attendances->items(),
            ]);
        }

        return response()->json(['error' => 'Invalid request'], 400);
    }
    
    /**
     * جلب قائمة الملاحظات الفريدة بناءً على الفلاتر المحددة
     */
    public function getUniqueNotes(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        $query = Attendance::whereHas('employee', function ($q) use ($projectIds, $request) {
            $q->whereIn('project_id', $projectIds);

            // فلتر المشروع
            if ($projectId = $request->input('project_id')) {
                $q->where('project_id', $projectId);
            }

            // فلتر القسم
            $departmentFilter = $request->input('department_filter', 'all');
            if ($departmentFilter !== 'all') {
                if ($departmentFilter === 'operational_only') {
                    $q->whereHas('department', function ($deptQ) {
                        $deptQ->where('name', 'like', '%القوة التشغيلية و العمالة%');
                    });
                } elseif ($departmentFilter === 'except_operational') {
                    $q->whereHas('department', function ($deptQ) {
                        $deptQ->where('name', 'not like', '%القوة التشغيلية و العمالة%');
                    });
                } elseif (str_starts_with($departmentFilter, 'dept_')) {
                    $deptId = str_replace('dept_', '', $departmentFilter);
                    $q->where('department_id', $deptId);
                }
            }

            // فلتر نوع الموظف
            if ($isActive = $request->input('is_active')) {
                if ($isActive === 'active') {
                    $q->where('is_active', true);
                } elseif ($isActive === 'inactive') {
                    $q->where('is_active', false);
                } elseif ($isActive === 'vip') {
                    $q->where('employee_type', 'vip');
                } elseif ($isActive === 'excluded') {
                    $q->where('employee_type', 'excluded');
                }
            }
        });

        // فلتر التاريخ (شهر أو يوم)
        if ($month = $request->input('month')) {
            $query->whereMonth('date', Carbon::parse($month)->month)
                ->whereYear('date', Carbon::parse($month)->year);
        } elseif ($date = $request->input('date')) {
            $query->whereDate('date', $date);
        }

        // فلتر الحالة
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // جلب الملاحظات الفريدة غير الفارغة
        $uniqueNotes = $query->whereNotNull('notes')
            ->where('notes', '!=', '')
            ->distinct()
            ->pluck('notes')
            ->toArray();

        // إضافة أنواع ملاحظات مقترحة (حتى لو لم تظهر بعد)
        $suggestedNotes = [
            'حضور يدوي',
            'تعديل يدوي',
            'حضور VIP تلقائي',
            'حضور جماعي تلقائي',
            'غياب جماعي تلقائي',
            'انصراف جماعي تلقائي',
            'انصراف مبكر جماعي تلقائي',
            'حضور متأخر جماعي تلقائي',
            'حضور عبر البصمة',
            'انصراف عبر البصمة',
            'نولل',
            'تحويل من غياب إلى إجازة'
        ];
        
        // دمج الاقتراحات مع الملاحظات الموجودة (بدون تكرار)
        $allNotes = array_unique(array_merge($suggestedNotes, $uniqueNotes));
        
        return response()->json([
            'success' => true,
            'notes' => $allNotes
        ]);
    }
}