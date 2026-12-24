<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\JobApplication; // ← عدّل اسم الموديل حسب مشروعك

class PendingHiresServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {
            // لا نحسب شيئاً لغير المسجلين
            if (!Auth::check()) {
                return;
            }

            $user = Auth::user();

            // فقط لمن لديه الصلاحية — لتجنب استعلامات غير ضرورية
            if (!$user->can('تنبيهات التعيينات')) {
                return;
            }

            $pendingQuery = JobApplication::where('status', 'تم استلام المستندات');

            $pendingCount = $pendingQuery->count();

            // لو أردت التوزيع حسب المشروع أيضاً
            $pendingByProject = [];
            if ($pendingCount > 0) {
                $pendingByProject = $pendingQuery
                    ->with('project')
                    ->get()
                    ->groupBy('project_id')
                    ->map(function ($group, $projectId) {
                        return [
                            'project_name' => $group->first()->project->name ?? 'غير محدد',
                            'count'        => $group->count(),
                        ];
                    })
                    ->toArray();
            }

            $view->with([
                'globalPendingHiresCount' => $pendingCount,
                'globalPendingByProject'  => $pendingByProject,
            ]);
        });
    }
}