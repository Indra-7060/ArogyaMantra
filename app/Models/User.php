<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public const ROLES = [
        'customer' => 'Customer',
        'editor' => 'Content Editor',
        'admin' => 'Administrator',
        'super_admin' => 'Super Administrator',
    ];

    /** Admin modules each staff role can access. super_admin can access everything. */
    public const PERMISSIONS = [
        'editor' => ['dashboard', 'content', 'blog', 'gallery', 'testimonials', 'services', 'banners', 'faqs', 'enquiries'],
        'admin' => ['dashboard', 'content', 'blog', 'gallery', 'testimonials', 'services', 'banners', 'faqs', 'enquiries',
            'products', 'categories', 'inventory', 'orders', 'customers', 'coupons', 'settings'],
    ];

    protected $fillable = ['name', 'email', 'password', 'phone'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['editor', 'admin', 'super_admin'], true);
    }

    public function canAccess(string $module): bool
    {
        if (! $this->is_active || ! $this->isStaff()) {
            return false;
        }
        if ($this->role === 'super_admin') {
            return true;
        }

        return in_array($module, self::PERMISSIONS[$this->role] ?? [], true);
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? ucfirst($this->role);
    }
}
