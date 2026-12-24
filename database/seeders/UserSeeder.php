<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;



class UserSeeder extends Seeder
{
    public function run()
    {
        // إنشاء المستخدم الأول مع الصلاحيات
        $user = User::create([
            'name' => 'Aboyassin',
            'email' => 'aboyassin.19847@gmail.com',
            'password' => Hash::make('123456789'),
            'status' => 'active',
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // إنشاء الصلاحيات
        $permissions = ['منظومة', 'عرض التكلفة', 'حذف'];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // منح المستخدم الأول جميع الصلاحيات
        $allPermissions = Permission::pluck('id');
        $user->permissions()->sync($allPermissions);

        // إضافة المستخدمين الآخرين بدون صلاحيات
        $users = [
            [
                'id' => 2,
                'name' => 'Test',
                'email' => 'test@gmail.com',
                'password' => '$2y$12$yCqiLMw/xLVFBAGu6dGI7OEbCQUwrpbQZ2ynrQkprYRi6bggtZezi',
                'status' => 'active',
                'role' => 'employee',
                'created_at' => '2025-03-07 14:27:19',
                'updated_at' => '2025-03-07 14:27:19',
            ],
           
        ];

        User::insert($users);
    }
}