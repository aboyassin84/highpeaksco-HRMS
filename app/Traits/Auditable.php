<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait Auditable
{
    protected static function bootAuditable()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $user = Auth::user();
                // ✅ إذا كان المستخدم ليس Admin (role != 'admin')، قم بتسجيله
                if ($user->role !== 'admin') {
                    $model->created_by = Auth::id();
                    $model->updated_by = Auth::id();
                }
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $user = Auth::user();
                // ✅ إذا كان المستخدم ليس Admin (role != 'admin')، قم بتسجيله
                if ($user->role !== 'admin') {
                    $model->updated_by = Auth::id();
                }
            }
        });
    }
}