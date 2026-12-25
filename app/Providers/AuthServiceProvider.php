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
                Gate::before(function ($user, $ability) {
                    if (!$user instanceof User || !is_string($ability) || $ability === '') {
                        return null;
                    }

                    return \App\Support\HrmsPermission::gateAllows($user, $ability);
                });

                Permission::all()->each(function ($permission) {
                    Gate::define($permission->name, function (User $user) use ($permission) {
                        return \App\Support\HrmsPermission::userHas($user, $permission->name);
                    });
                });

                foreach (['إضافة', 'تعديل', 'حذف', 'طباعة', 'تصدير', 'اعتماد', 'عرض'] as $legacy) {
                    Gate::define($legacy, function (User $user) use ($legacy) {
                        return \App\Support\HrmsPermission::userHas($user, $legacy);
                    });
                }

                foreach (array_keys(\App\Support\HrmsPermission::ALIASES) as $legacyName) {
                    Gate::define($legacyName, function (User $user) use ($legacyName) {
                        return \App\Support\HrmsPermission::userHas($user, $legacyName);
                    });
                }

                Gate::define('عرض المرتبات', function (User $user) {
                    return $user->role === 'admin' || $user->hasPermission('عرض المرتبات');
                });
            }
        } catch (\Throwable $e) {
            // Boot-time lookup must not crash artisan when the database is unavailable.
        }
    }


}