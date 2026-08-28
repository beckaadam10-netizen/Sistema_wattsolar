<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role_id', 'activo',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'activo' => 'boolean',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function getInicialesAttribute(): string
    {
        $parts = explode(' ', trim($this->name));
        $iniciales = strtoupper(($parts[0][0] ?? '') . ($parts[1][0] ?? ''));
        return $iniciales ?: 'U';
    }

    public function tienePermiso(string $permiso): bool
    {
        return $this->role?->tienePermiso($permiso) ?? false;
    }
}
