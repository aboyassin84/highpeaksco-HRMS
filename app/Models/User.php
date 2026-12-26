<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $with = ['permissions'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public static function ensureArabicNameColumn(): void
    {
        static $ready = null;
        if ($ready === true) {
            return;
        }
        if (Schema::hasColumn('users', 'arabic_name')) {
            $ready = true;
            return;
        }

        Schema::table('users', function ($table) {
            $table->string('arabic_name')->nullable();
        });
        $ready = true;
    }

    public function getAccountNameAttribute(): string
    {
        return (string) ($this->attributes['name'] ?? '');
    }

    public function getNameAttribute($value): string
    {
        $arabic = trim((string) ($this->attributes['arabic_name'] ?? ''));

        return $arabic !== '' ? $arabic : (string) ($value ?? '');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_user');
    }
    public function hasPermission($permissionName)
    {
        if ($this->relationLoaded('permissions')) {
            return $this->permissions->contains('name', $permissionName);
        }

        return $this->permissions()->where('name', $permissionName)->exists();
    }
    
    /**
     * Get the projects associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'user_project', 'user_id', 'project_id');
    }

    public function accessibleProjectIds(): array
    {
        return $this->projects()
            ->pluck('projects.id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public function canAccessProject($projectId): bool
    {
        $projectId = (int) $projectId;

        return $projectId > 0 && in_array($projectId, $this->accessibleProjectIds(), true);
    }
      /**
     * العلاقة مع الخصومات المحذوفة
     */
    public function deletedPenalties()
    {
        return $this->hasMany(DeletedEmployeePenalty::class, 'deleted_by');
    }

    /**
     * العلاقة مع المكافآت المحذوفة
     */
    public function deletedBonuses()
    {
        return $this->hasMany(DeletedEmployeeBonus::class, 'deleted_by');
    }
    
    
    public function payrollApprovals()
{
    return $this->hasMany(PayrollApproval::class, 'approved_by');
}
}