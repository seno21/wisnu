<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'permissions'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'permissions' => 'array',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBendahara(): bool
    {
        return $this->role === 'bendahara';
    }

    public function isKetuaRt(): bool
    {
        return $this->role === 'ketua_rt';
    }

    public function isSekretaris(): bool
    {
        return $this->role === 'sekretaris';
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $permissions = $this->permissions ?? [];

        return in_array($permission, $permissions);
    }

    public static function getDefaultPermissions(string $role): array
    {
        return match ($role) {
            'admin' => ['posts', 'galleries', 'citizens', 'teams', 'categories', 'finance_view', 'finance_manage', 'finance_report', 'users', 'logs'],
            'ketua_rt' => ['posts', 'galleries', 'citizens', 'teams', 'categories', 'finance_view', 'finance_manage', 'finance_report'],
            'sekretaris' => ['posts', 'galleries', 'citizens', 'teams', 'categories', 'finance_view', 'finance_report'],
            'bendahara' => ['citizens', 'finance_view', 'finance_manage', 'finance_report'],
            default => [],
        };
    }

    public static function roleLabel(string $role): string
    {
        return match ($role) {
            'admin' => 'Admin',
            'bendahara' => 'Bendahara',
            'ketua_rt' => 'RT',
            'sekretaris' => 'Sekretaris',
            default => ucfirst($role),
        };
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function transactions()
    {
        return $this->hasMany(FinancialTransaction::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
