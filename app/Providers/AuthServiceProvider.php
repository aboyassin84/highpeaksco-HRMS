<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Support\Facades\Schema;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */



    public function boot()
    {
        $this->registerPolicies();

        try {
            if (Schema::hasTable('permissions')) {
                Permission::all()->each(function ($permission) {
                    Gate::define($permission->name, function (User $user) use ($permission) {
                        return $user->hasPermission($permission->name);
                    });
                });

                foreach (['إضافة', 'تعديل', 'حذف', 'طباعة', 'تصدير', 'اعتماد'] as $legacy) {
                    Gate::define($legacy, function (User $user) use ($legacy) {
                        if ($user->hasPermission($legacy)) {
                            return true;
                        }
                        $screen = \App\Support\HrmsPermission::currentScreen();

                        return $screen && $user->hasPermission($screen.'|'.$legacy);
                    });
                }

                Gate::define('عرض المرتبات', function (User $user) {
                    if ($user->role === 'admin' || $user->hasPermission('عرض المرتبات')) {
                        return true;
                    }
                    foreach (['طباعة المرتبات', 'كشف حساب موظف', 'سجل صرف المرتبات', 'إجمالى المرتبات المعتمدة', 'show_hidden_salary'] as $name) {
                        if ($user->hasPermission($name)) {
                            return true;
                        }
                    }
                    return false;
                });
            }
        } catch (\Throwable $e) {
            // Boot-time lookup must not crash artisan when the database is unavailable.
        }
    }


}