<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use App\Models\WarehouseTransfer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Employee;  // أضف هذا السطر
use App\Observers\EmployeeObserver;
use App\Support\Impersonation;
use App\Support\ViewOnly;

class AppServiceProvider extends ServiceProvider
{ 
    public function boot()
    {
        // تعيين اللغة وفقًا للإعدادات
        App::setLocale(config('app.locale'));
        
          Employee::observe(EmployeeObserver::class);
          
            require_once app_path('Helpers/approval.php');

            ViewOnly::ensurePermission();

            if (Schema::hasTable('users')) {
                \App\Models\User::ensureArabicNameColumn();
            }

            View::composer('*', function ($view) {
                $impersonating = !app()->runningInConsole() && Impersonation::active();
                $view->with('impersonating', $impersonating);
                $view->with('impersonatorName', $impersonating ? Impersonation::actorName() : null);
                $view->with('viewOnly', ViewOnly::active());
            });
    }

    public function register()
    {
            $this->app->singleton(\App\Services\ApprovalLockService::class);

    }
}