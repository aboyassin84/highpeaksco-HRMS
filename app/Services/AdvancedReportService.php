<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Department;
use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdvancedReportService
{
    /**
     * جلب البيانات الأولية للعرض
     */
    public function getInitialData(array $filters): array
    {
        $projectIds = $filters['user_project_ids'];
        
        return [
            'projects' => $this->getUserProjects($projectIds),
            'departments' => $this->getFilteredDepartments($filters),
            'employees' => $this->getFilteredEmployees($filters),
            'selected_project_id' => $filters['project_id'], // قد يكون null
            'selected_department_id' => $filters['department_id'],
            'selected_employee_id' => $filters['employee_id'],
            'month' => $filters['month']
        ];
    }

    /**
     * جلب البيانات الديناميكية للأقسام والموظفين
     */
    public function getDynamicData(array $filters): array
    {
        try {
            $projectId = $filters['project_id'];
            
            // إذا لم يكن هناك مشروع محدد، نرجع بيانات فارغة
            if (!$projectId || !in_array($projectId, $filters['user_project_ids'])) {
                return [
                    'departments' => [],
                    'employees' => []
                ];
            }

            // جلب الأقسام
            $departments = Department::whereIn('id', function($query) use ($projectId) {
                $query->select('department_id')
                    ->from('employees')
                    ->where('project_id', $projectId)
                    ->whereNotNull('department_id')
                    ->distinct();
            })->select('id', 'name')->get();

            // جلب الموظفين
            $employeesQuery = Employee::where('project_id', $projectId);
            
            if (isset($filters['department_id']) && $filters['department_id'] && $filters['department_id'] !== 'all') {
                $employeesQuery->where('department_id', $filters['department_id']);
            }
            
            $employees = $employeesQuery->select('id', 'name', 'job_number')->get();

            return [
                'departments' => $departments,
                'employees' => $employees
            ];
            
        } catch (\Exception $e) {
            \Log::error('Service Dynamic Data Error: ' . $e->getMessage());
            return [
                'departments' => [],
                'employees' => []
            ];
        }
    }

    /**
     * توليد التقرير الكامل
     */
    public function generateReport(array $filters): array
    {
        // إذا لم يكن هناك مشروع محدد، نرجع بيانات فارغة
        if (!$this->isValidProject($filters)) {
            return [
                'summary' => ['data' => [], 'pagination' => []],
                'penalties' => ['data' => [], 'pagination' => []],
                'bonuses' => ['data' => [], 'pagination' => []],
                'pagination' => [
                    'current_page' => $filters['page'],
                    'per_page' => $filters['per_page']
                ]
            ];
        }

        $startOfMonth = Carbon::parse($filters['month'])->startOfMonth();
        $endOfMonth = Carbon::parse($filters['month'])->endOfMonth();

        return [
            'summary' => $this->getSummaryData($filters, $startOfMonth, $endOfMonth),
            'penalties' => $this->getPenaltiesData($filters, $startOfMonth, $endOfMonth),
            'bonuses' => $this->getBonusesData($filters, $startOfMonth, $endOfMonth),
            'pagination' => [
                'current_page' => $filters['page'],
                'per_page' => $filters['per_page']
            ]
        ];
    }

    /**
     * إحصائيات سريعة - تم تغيير الاسم لتجنب التعارض
     */
    public function getQuickStatistics(array $filters): array
    {
        // إذا لم يكن هناك مشروع محدد، نرجع إحصائيات صفرية
        if (!$this->isValidProject($filters)) {
            return [
                'total_penalties' => 0,
                'penalties_count' => 0,
                'total_bonuses' => 0,
                'bonuses_count' => 0,
                'affected_employees' => 0
            ];
        }

        $startOfMonth = Carbon::parse($filters['month'])->startOfMonth();
        $endOfMonth = Carbon::parse($filters['month'])->endOfMonth();

        $penaltiesStats = $this->getPenaltiesStats($filters, $startOfMonth, $endOfMonth);
        $bonusesStats = $this->getBonusesStats($filters, $startOfMonth, $endOfMonth);

        return [
            'total_penalties' => $penaltiesStats['total_amount'] ?? 0,
            'penalties_count' => $penaltiesStats['count'] ?? 0,
            'total_bonuses' => $bonusesStats['total_amount'] ?? 0,
            'bonuses_count' => $bonusesStats['count'] ?? 0,
            'affected_employees' => $this->getAffectedEmployeesCount($filters, $startOfMonth, $endOfMonth)
        ];
    }

    /**
     * التحقق من صحة المشروع
     */
    private function isValidProject(array $filters): bool
    {
        return !empty($filters['project_id']) && 
               in_array($filters['project_id'], $filters['user_project_ids']);
    }

    /**
     * بيانات الملخص مع Pagination
     */
    private function getSummaryData(array $filters, $startDate, $endDate): array
    {
        $query = Employee::where('project_id', $filters['project_id'])
            ->with(['penalties' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('applied_date', [$startDate, $endDate]);
            }, 'bonuses' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('applied_date', [$startDate, $endDate]);
            }, 'attendances' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate]);
            }]);

        // تطبيق الفلاتر
        $this->applyFilters($query, $filters);

        // Pagination
        $perPage = $filters['per_page'];
        $employees = $query->paginate($perPage, ['*'], 'page', $filters['page']);

        $summary = [];
        foreach ($employees as $employee) {
            $summary[] = $this->calculateEmployeeSummary($employee, $startDate, $endDate);
        }

        return [
            'data' => $summary,
            'pagination' => [
                'total' => $employees->total(),
                'per_page' => $employees->perPage(),
                'current_page' => $employees->currentPage(),
                'last_page' => $employees->lastPage()
            ]
        ];
    }

    /**
     * حساب ملخص الموظف
     */
    private function calculateEmployeeSummary($employee, $startDate, $endDate): array
    {
        $totalLateDays = $employee->attendances
            ->where('late_minutes', '>', 15)
            ->count();

        $totalOvertimeHours = $employee->attendances
            ->sum('overtime_minutes') / 60;

        $totalPenalties = $employee->penalties->sum('amount');
        $totalBonuses = $employee->bonuses->sum('amount');

        $totalAbsenceDays = $employee->penalties
            ->filter(function($penalty) {
                return strpos($penalty->notes, 'غياب بخصم:') !== false;
            })
            ->sum(function($penalty) {
                preg_match('/غياب بخصم: (\d+) يوم/', $penalty->notes, $matches);
                return isset($matches[1]) ? (int)$matches[1] : 0;
            });

        return [
            'id' => $employee->id,
            'name' => $employee->name,
            'job_number' => $employee->job_number,
            'total_late_days' => $totalLateDays,
            'total_absence_days' => $totalAbsenceDays,
            'total_overtime_hours' => round($totalOvertimeHours, 2),
            'total_penalties' => $totalPenalties,
            'total_bonuses' => $totalBonuses
        ];
    }

    /**
     * بيانات الخصومات
     */
    private function getPenaltiesData(array $filters, $startDate, $endDate): array
    {
        $query = EmployeePenalty::with(['employee', 'penalty', 'attendance'])
            ->whereBetween('applied_date', [$startDate, $endDate])
            ->whereHas('employee', function($q) use ($filters) {
                $q->where('project_id', $filters['project_id']);
                $this->applyEmployeeFilters($q, $filters);
            });

        if ($filters['employee_id']) {
            $query->where('employee_id', $filters['employee_id']);
        }

        $penalties = $query->paginate($filters['per_page'], ['*'], 'page', $filters['page']);

        return [
            'data' => $penalties->items(),
            'pagination' => [
                'total' => $penalties->total(),
                'per_page' => $penalties->perPage(),
                'current_page' => $penalties->currentPage()
            ]
        ];
    }

    /**
     * بيانات المكافآت
     */
    private function getBonusesData(array $filters, $startDate, $endDate): array
    {
        $query = EmployeeBonus::with(['employee'])
            ->whereBetween('applied_date', [$startDate, $endDate])
            ->whereHas('employee', function($q) use ($filters) {
                $q->where('project_id', $filters['project_id']);
                $this->applyEmployeeFilters($q, $filters);
            });

        if ($filters['employee_id']) {
            $query->where('employee_id', $filters['employee_id']);
        }

        $bonuses = $query->paginate($filters['per_page'], ['*'], 'page', $filters['page']);

        return [
            'data' => $bonuses->items(),
            'pagination' => [
                'total' => $bonuses->total(),
                'per_page' => $bonuses->perPage(),
                'current_page' => $bonuses->currentPage()
            ]
        ];
    }

    /**
     * تطبيق الفلاتر على الاستعلام
     */
    private function applyFilters($query, array $filters): void
    {
        if ($filters['department_id'] && $filters['department_id'] !== 'all') {
            $query->where('department_id', $filters['department_id']);
        }

        if ($filters['employee_id']) {
            $query->where('id', $filters['employee_id']);
        }

        if ($filters['search_term']) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search_term'] . '%')
                  ->orWhere('id', $filters['search_term'])
                  ->orWhere('job_number', 'like', '%' . $filters['search_term'] . '%');
            });
        }
    }

    /**
     * تطبيق فلاتر الموظفين
     */
    private function applyEmployeeFilters($query, array $filters): void
    {
        if ($filters['department_id'] && $filters['department_id'] !== 'all') {
            $query->where('department_id', $filters['department_id']);
        }

        if ($filters['search_term']) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search_term'] . '%')
                  ->orWhere('id', $filters['search_term'])
                  ->orWhere('job_number', 'like', '%' . $filters['search_term'] . '%');
            });
        }
    }

    /**
     * المشاريع المتاحة للمستخدم
     */
    private function getUserProjects(array $projectIds)
    {
        return Project::whereIn('id', $projectIds)
            ->select('id', 'name')
            ->get();
    }

    /**
     * الأقسام المفلترة
     */
    private function getFilteredDepartments(array $filters)
    {
        if (!$filters['project_id']) {
            return collect();
        }

        return Department::whereIn('id', function($query) use ($filters) {
            $query->select('department_id')
                ->from('employees')
                ->where('project_id', $filters['project_id'])
                ->whereNotNull('department_id')
                ->distinct();
        })->select('id', 'name')->get();
    }

    /**
     * الموظفين المفلترين
     */
// في AdvancedReportService - تأكد من جلب جميع البيانات المطلوبة
private function getFilteredEmployees(array $filters)
{
    if (!$filters['project_id']) {
        return collect();
    }

    $query = Employee::where('project_id', $filters['project_id'])
        ->with(['shift' => function($query) {
            $query->select('id', 'hours');
        }])
        ->select('id', 'name', 'job_number', 'base_salary', 'currency', 'hire_date', 'shift_id');

    if ($filters['department_id'] && $filters['department_id'] !== 'all') {
        $query->where('department_id', $filters['department_id']);
    }

    return $query->get();
}

    /**
     * إحصائيات الخصومات
     */
    private function getPenaltiesStats(array $filters, $startDate, $endDate): array
    {
        $stats = EmployeePenalty::whereBetween('applied_date', [$startDate, $endDate])
            ->whereHas('employee', function($q) use ($filters) {
                $q->where('project_id', $filters['project_id']);
                $this->applyEmployeeFilters($q, $filters);
            })
            ->select(
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->first();

        return $stats ? $stats->toArray() : ['count' => 0, 'total_amount' => 0];
    }

    /**
     * إحصائيات المكافآت
     */
    private function getBonusesStats(array $filters, $startDate, $endDate): array
    {
        $stats = EmployeeBonus::whereBetween('applied_date', [$startDate, $endDate])
            ->whereHas('employee', function($q) use ($filters) {
                $q->where('project_id', $filters['project_id']);
                $this->applyEmployeeFilters($q, $filters);
            })
            ->select(
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->first();

        return $stats ? $stats->toArray() : ['count' => 0, 'total_amount' => 0];
    }

    /**
     * عدد الموظفين المتأثرين
     */
    private function getAffectedEmployeesCount(array $filters, $startDate, $endDate): int
    {
        $penaltyEmployees = EmployeePenalty::whereBetween('applied_date', [$startDate, $endDate])
            ->whereHas('employee', function($q) use ($filters) {
                $q->where('project_id', $filters['project_id']);
                $this->applyEmployeeFilters($q, $filters);
            })
            ->distinct('employee_id')
            ->count('employee_id');

        $bonusEmployees = EmployeeBonus::whereBetween('applied_date', [$startDate, $endDate])
            ->whereHas('employee', function($q) use ($filters) {
                $q->where('project_id', $filters['project_id']);
                $this->applyEmployeeFilters($q, $filters);
            })
            ->distinct('employee_id')
            ->count('employee_id');

        return $penaltyEmployees + $bonusEmployees;
    }
}