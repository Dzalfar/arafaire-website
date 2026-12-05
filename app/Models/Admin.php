<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\AdminEmailVerificationNotification;
use App\Notifications\AdminResetPasswordNotification as Notification;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;
    use HasRoles;

    public const ROLE_OWNER = 'owner';
    public const ROLE_ADMIN_BRUNEI = 'admin_brunei';
    public const ROLE_ADMIN_INDONESIA = 'admin_indonesia';

    public function guardName()
    {
        return 'admin';
    }

    protected $fillable = [
        'nama', 'username', 'email', 'no_wa', 'password', 'level', 'is_active', 'last_login_at'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    protected $appends = [
        'level_label'
    ];

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new Notification($token));
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new AdminEmailVerificationNotification);
    }

    public function isOwner(): bool
    {
        return $this->level === 'owner';
    }

    public function isAdminBrunei(): bool
    {
        return $this->level === 'admin_brunei';
    }

    public function isAdminIndonesia(): bool
    {
        return $this->level === 'admin_indonesia';
    }

    public function canManageStaff(): bool
    {
        return $this->isOwner();
    }

    public function getLevelLabelAttribute()
    {
        $labels = [
            'owner' => 'Owner',
            'admin_brunei' => 'Admin Brunei',
            'admin_indonesia' => 'Admin Indonesia',
        ];

        return $labels[$this->level] ?? $this->level;
    }
}
