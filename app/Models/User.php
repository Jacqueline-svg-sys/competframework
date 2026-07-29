<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_manager',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_manager'        => 'boolean',
        ];
    }

    // ========================================
    // Relationships
    // ========================================

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    // ========================================
    // Role Helpers
    // ========================================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function hasManagerAccess(): bool
    {
        return in_array($this->role, ['admin', 'manager']);
    }

    public function isEmployee(): bool
    {
        return in_array($this->role, ['employee', 'manager']);
    }

    public function managedEmployees(): HasMany
    {
        return $this->hasMany(Employee::class, 'manager_id');
    }

    // ========================================
    // Notification Helpers
    // ========================================

    /**
     * Send a notification to every admin — for oversight of significant
     * events (calibration, succession planning, improvement plans) that
     * admins should know about even when another admin performed the
     * action. Pass the acting admin's id to skip notifying themselves.
     */
    public static function notifyAdmins($notification, ?int $exceptUserId = null): void
    {
        $admins = static::where('role', 'admin')
            ->when($exceptUserId, fn ($q) => $q->where('id', '!=', $exceptUserId))
            ->get();

        if ($admins->isNotEmpty()) {
            \Illuminate\Support\Facades\Notification::send($admins, $notification);
        }
    }
}