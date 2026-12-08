<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = [
        'masyarakat' => 'Masyarakat',
        'pengawas' => 'Pengawas Lapangan',
        'dinas' => 'Pegawai Dinas',
        'admin' => 'Super Admin',
    ];

    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function appNotifications()
    {
        return $this->hasMany(AppNotification::class)->latest('created_at');
    }

    public function activeAssignments()
    {
        return $this->hasMany(ReportAssignment::class, 'field_supervisor_id')->whereNull('ended_at');
    }
}
