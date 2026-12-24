<?php

namespace App\Http\Controllers;

use App\Models\SimCard;
use App\Models\Employee;
use App\Models\BoardMember;
use App\Models\SimCardHistory;
use App\Models\Department;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimCardController extends Controller
{
    // الصفحة الرئيسية - الشفرات مع الموظفين فقط
    public function index(Request $request)
    {
        $query = SimCard::with(['employee', 'boardMember'])
            ->where('is_active', true)
            ->where(function($query) {
                $query->whereNotNull('employee_id')
                      ->orWhereNotNull('board_member_id');
            });

        // فلتر حسب الشركة (شركة الشريحة)
        if ($request->has('company') && !empty($request->company)) {
            $query->where('company', $request->company);
        }

        // فلتر حسب حالة الموظف (نشط / غير نشط)
        if ($request->has('employee_status') && !empty($request->employee_status)) {
            $query->whereHas('employee', function($q) use ($request) {
                if ($request->employee_status == 'active') {
                    $q->where('is_active', true);
                } elseif ($request->employee_status == 'inactive') {
                    $q->where('is_active', false);
                }
            });
        }

        // فلتر حسب القسم
        if ($request->has('department_id') && !empty($request->department_id)) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $query->where(function ($q) use ($projectIds) {
            $q->whereHas('employee', function ($eq) use ($projectIds) {
                $eq->whereIn('project_id', $projectIds);
            })->orWhereHas('boardMember', function ($bq) use ($projectIds) {
                $bq->where(function ($inner) use ($projectIds) {
                    $inner->whereIn('project_id', $projectIds)
                          ->orWhereNull('project_id');
                });
            });
        });

        // فلتر حسب المشروع
        if ($request->has('project_id') && !empty($request->project_id)
            && in_array((int) $request->project_id, array_map('intval', $projectIds))) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('project_id', $request->project_id);
            });
        }

        $simCards = $query->orderBy('number')->get();
        
        // جلب البيانات للفلاتر
        $employees = Employee::whereIn('project_id', $projectIds)->get();
        $boardMembers = BoardMember::where(function ($q) use ($projectIds) {
            $q->whereIn('project_id', $projectIds)->orWhereNull('project_id');
        })->get();
        $departments = Department::all();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        
        // جلب قائمة الشركات للفلتر
        $companies = SimCard::where('is_active', true)
            ->where(function($q) {
                $q->whereNotNull('employee_id')
                  ->orWhereNotNull('board_member_id');
            })
            ->distinct()
            ->pluck('company');

        // إحصائيات
        $stats = [
            'total' => $simCards->count(),
            'active_employees' => $simCards->filter(function($card) {
                return $card->employee && $card->employee->is_active;
            })->count(),
            'inactive_employees' => $simCards->filter(function($card) {
                return $card->employee && !$card->employee->is_active;
            })->count(),
            'board_members' => $simCards->filter(function($card) {
                return $card->boardMember;
            })->count(),
        ];

        return view('sim-cards.index', compact(
            'simCards', 
            'employees', 
            'boardMembers', 
            'companies',
            'departments',
            'projects',
            'stats'
        ));
    }

    // صفحة الشفرات غير المعينة (بدون موظفين)
    public function unassigned(Request $request)
    {
        $query = SimCard::where('is_active', true)
            ->whereNull('employee_id')
            ->whereNull('board_member_id');

        // فلتر حسب الشركة
        if ($request->has('company') && !empty($request->company)) {
            $query->where('company', $request->company);
        }

        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $simCards = $query->orderBy('number')->get();
        $employees = Employee::whereIn('project_id', $projectIds)->get();
        $boardMembers = BoardMember::where(function ($q) use ($projectIds) {
            $q->whereIn('project_id', $projectIds)->orWhereNull('project_id');
        })->get();
        $departments = Department::all();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        $companies = SimCard::where('is_active', true)
            ->whereNull('employee_id')
            ->whereNull('board_member_id')
            ->distinct()
            ->pluck('company');

        // إحصائيات للشفرات غير المعينة
        $stats = [
            'total' => $simCards->count(),
        ];

        return view('sim-cards.unassigned', compact(
            'simCards', 
            'employees', 
            'boardMembers', 
            'companies',
            'departments',
            'projects',
            'stats'
        ));
    }

    // الأرشيف
    public function archive(Request $request)
    {
        $query = SimCardHistory::with(['simCard', 'employee', 'boardMember'])
            ->whereNotNull('return_date');

        // فلتر حسب حالة الموظف في الأرشيف
        if ($request->has('employee_status') && !empty($request->employee_status)) {
            $query->whereHas('employee', function($q) use ($request) {
                if ($request->employee_status == 'active') {
                    $q->where('is_active', true);
                } elseif ($request->employee_status == 'inactive') {
                    $q->where('is_active', false);
                }
            });
        }

        // فلتر حسب القسم في الأرشيف
        if ($request->has('department_id') && !empty($request->department_id)) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $query->where(function ($q) use ($projectIds) {
            $q->whereHas('employee', function ($eq) use ($projectIds) {
                $eq->whereIn('project_id', $projectIds);
            })->orWhereHas('boardMember', function ($bq) use ($projectIds) {
                $bq->where(function ($inner) use ($projectIds) {
                    $inner->whereIn('project_id', $projectIds)
                          ->orWhereNull('project_id');
                });
            });
        });

        // فلتر حسب المشروع في الأرشيف
        if ($request->has('project_id') && !empty($request->project_id)
            && in_array((int) $request->project_id, array_map('intval', $projectIds))) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('project_id', $request->project_id);
            });
        }

        $histories = $query->orderBy('return_date', 'desc')
            ->orderBy('assignment_date', 'desc')
            ->get();

        $departments = Department::all();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        // إحصائيات الأرشيف
        $stats = [
            'total' => $histories->count(),
            'active_employees' => $histories->filter(function($history) {
                return $history->employee && $history->employee->is_active;
            })->count(),
            'inactive_employees' => $histories->filter(function($history) {
                return $history->employee && !$history->employee->is_active;
            })->count(),
            'board_members' => $histories->filter(function($history) {
                return $history->boardMember;
            })->count(),
        ];

        return view('sim-cards.archive', compact('histories', 'departments', 'projects', 'stats'));
    }

    // باقي الدوال كما هي...
    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|string|unique:sim_cards,number',
            'company' => 'required|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $existingSim = SimCard::where('number', $request->number)
            ->where('is_active', false)
            ->first();

        if ($existingSim) {
            $existingSim->update([
                'company' => $request->company,
                'is_active' => true,
                'notes' => $request->notes
            ]);
            
            return redirect()->route('sim-cards.unassigned')
                ->with('success', 'تم إعادة تفعيل الشريحة بنجاح');
        }

        SimCard::create([
            'number' => $request->number,
            'company' => $request->company,
            'is_active' => true,
            'notes' => $request->notes
        ]);

        return redirect()->route('sim-cards.unassigned')
            ->with('success', 'تم إضافة الشريحة بنجاح');
    }

    public function assign(Request $request, $id)
    {
        $simCard = SimCard::findOrFail($id);

        $request->validate([
            'person_type' => 'required|in:employee,board_member',
            'person_id' => 'required',
            'assignment_date' => 'required|date'
        ]);

        $data = [
            'assignment_date' => $request->assignment_date,
            'return_date' => null,
            'is_active' => true
        ];

        if ($request->person_type === 'employee') {
            $data['employee_id'] = $request->person_id;
            $data['board_member_id'] = null;
            $employee = Employee::find($request->person_id);
            $data['current_person_name'] = $employee ? $employee->name : null;
        } elseif ($request->person_type === 'board_member') {
            $data['board_member_id'] = $request->person_id;
            $data['employee_id'] = null;
            $boardMember = BoardMember::find($request->person_id);
            $data['current_person_name'] = $boardMember ? $boardMember->name : null;
        }

        $simCard->update($data);

        return redirect()->route('sim-cards.index')
            ->with('success', 'تم تعيين الشريحة بنجاح');
    }

    public function return($id)
    {
        $simCard = SimCard::findOrFail($id);

        if ($simCard->employee_id || $simCard->board_member_id) {
            SimCardHistory::create([
                'sim_card_id' => $simCard->id,
                'employee_id' => $simCard->employee_id,
                'board_member_id' => $simCard->board_member_id,
                'assignment_date' => $simCard->assignment_date,
                'return_date' => now(),
                'notes' => 'تم تسليم الشريحة'
            ]);
        }

        $simCard->update([
            'return_date' => now(),
            'employee_id' => null,
            'board_member_id' => null,
            'assignment_date' => null,
            'current_person_name' => null
        ]);

        return redirect()->route('sim-cards.index')
            ->with('success', 'تم تسليم الشريحة بنجاح وظهرت في الشفرات غير المعينة');
    }

    public function destroy($id)
    {
        $simCard = SimCard::findOrFail($id);
        $simCard->delete();

        return redirect()->back()
            ->with('success', 'تم حذف الشريحة بنجاح');
    }
}