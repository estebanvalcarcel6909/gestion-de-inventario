<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_JEFE = 'jefe';
    public const ROLE_EMPLEADO = 'empleado';

    public const ROLES = [self::ROLE_ADMIN, self::ROLE_JEFE, self::ROLE_EMPLEADO];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(Movimiento::class);
    }

    public function isRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function isAdmin(): bool
    {
        return $this->isRole(self::ROLE_ADMIN);
    }

    public function isJefe(): bool
    {
        return $this->isRole(self::ROLE_JEFE);
    }

    public function isEmpleado(): bool
    {
        return $this->isRole(self::ROLE_EMPLEADO);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrador',
            self::ROLE_JEFE => 'Jefe',
            default => 'Empleado',
        };
    }

    /**
     * Roles que este usuario puede asignar al crear o editar cuentas.
     * Administrador: jefes y empleados. Jefe: solo empleados.
     */
    public function assignableRoles(): array
    {
        return match ($this->role) {
            self::ROLE_ADMIN => [self::ROLE_JEFE, self::ROLE_EMPLEADO],
            self::ROLE_JEFE => [self::ROLE_EMPLEADO],
            default => [],
        };
    }

    public function canManage(User $target): bool
    {
        return in_array($target->role, $this->assignableRoles(), true);
    }
}
