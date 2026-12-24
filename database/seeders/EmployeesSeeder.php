<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Shift;
use App\Models\Project;

class EmployeesSeeder extends Seeder
{
    public function run()
    {
        // الكود الخاص بتعبئة البيانات
        $departments = [
            ['id' => 1, 'name' => 'قسم الهندسة المدنية', 'description' => 'مسؤول عن تصميم وتنفيذ المشاريع الإنشائية.', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'قسم المشتريات', 'description' => 'يدير عمليات شراء المواد والمعدات اللازمة للمشاريع.', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'قسم الموارد البشرية', 'description' => 'يتعامل مع توظيف وإدارة الموظفين.', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'قسم المالية والمحاسبة', 'description' => 'مسؤول عن الميزانية والحسابات المتعلقة بالمشاريع.', 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(['id' => $department['id']], $department);
        }

        $shifts = [
            ['id' => 1, 'name' => 'وردية الصباح', 'start_time' => '08:00:00', 'end_time' => '18:00:00', 'hours' => 10.0, 'description' => 'وردية صباحية للعمل من 8 صباحًا إلى 6 مساءً.', 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($shifts as $shift) {
            Shift::updateOrCreate(['id' => $shift['id']], $shift);
        }

        $projects = [
            ['id' => 1, 'name' => 'مشروع عمارات قنفودة', 'description' => 'إنشاء جسر جديد لربط منطقتين.', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'مشروع المراسم', 'description' => 'توسيع وتحسين طريق رئيسي.', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'مشروع بناء مجمع سكني', 'description' => 'إنشاء مجمع سكني يضم عدة مباني.', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'مشروع تجديد مبنى', 'description' => 'تجديد وتحديث مبنى قديم.', 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['id' => $project['id']], $project);
        }
       
    }
}