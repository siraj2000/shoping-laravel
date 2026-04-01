<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'avatar',
        'password',
        'role',
        'is_active',
        'blocked_at',
        'block_reason',
        'last_login_at',
        'last_login_ip',
        'two_factor_code',
        'two_factor_expires_at',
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
            'is_active' => 'boolean',
            'blocked_at' => 'datetime',
            'last_login_at' => 'datetime',
            'two_factor_expires_at' => 'datetime',
        ];
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function favoriteProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'favorites')->withTimestamps();
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    public function roleRecord()
    {
        return $this->belongsTo(Role::class, 'role', 'slug');
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isBlocked(): bool
    {
        return $this->blocked_at !== null;
    }

    public function canAccessAdminPanel(): bool
    {
        return $this->hasAnyPermission([
            'manage_products',
            'manage_categories',
            'manage_orders',
            'change_order_status',
            'export_orders',
            'manage_users',
            'manage_settings',
            'manage_admins',
            'manage_inventory',
        ]);
    }

    public function hasPermission(string $permission): bool
    {
        $directPermissions = $this->relationLoaded('permissions')
            ? $this->permissions->pluck('slug')->all()
            : $this->permissions()->pluck('slug')->all();

        $rolePermissions = $this->resolvedRolePermissions();

        return in_array($permission, $directPermissions, true) || in_array($permission, $rolePermissions, true);
    }

    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    public function resolvedRolePermissions(): array
    {
        $roleConfig = config('permissions.roles.'.$this->role.'.permissions', []);

        if ($this->relationLoaded('roleRecord') && $this->roleRecord) {
            return $this->roleRecord->permissions->pluck('slug')->all();
        }

        $storedRole = $this->roleRecord()->with('permissions')->first();
        if ($storedRole) {
            return $storedRole->permissions->pluck('slug')->all();
        }

        return array_values(array_unique(Arr::wrap($roleConfig)));
    }

    public function avatarUrl(): string
    {
        if (filled($this->avatar)) {
            return Storage::url($this->avatar);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=111827&color=ffffff&size=256';
    }
}
