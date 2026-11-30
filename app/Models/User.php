<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'first_name',
    'last_name',
    'email',
    'phone',
    'governorate',
    'city',
    'latitude',
    'longitude',
    'password',
    'role',
    'account_status',
    'gdpr_consent_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_CLIENT = 'client';

    public const ROLE_SUPPLIER = 'supplier';

    public const ROLE_ADMIN = 'admin';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_SUSPENDED = 'suspended';

    public const STATUS_BANNED = 'banned';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'gdpr_consent_at' => 'datetime',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'password' => 'hashed',
        ];
    }

    public function clientProfile(): HasOne
    {
        return $this->hasOne(ClientProfile::class);
    }

    public function supplierProfile(): HasOne
    {
        return $this->hasOne(SupplierProfile::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'supplier_id');
    }

    public function serviceAreas(): HasMany
    {
        return $this->hasMany(SupplierServiceArea::class, 'supplier_id');
    }

    public function supplierCategories(): BelongsToMany
    {
        return $this->belongsToMany(ServiceCategory::class, 'supplier_categories', 'supplier_id', 'category_id');
    }

    public function portfolioItems(): HasMany
    {
        return $this->hasMany(PortfolioItem::class, 'supplier_id');
    }

    public function sentRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class, 'client_id');
    }

    public function receivedRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class, 'supplier_id');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class, 'supplier_id');
    }

    public function writtenReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'client_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'supplier_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class, 'client_id');
    }

    public function favoriteSuppliers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites', 'client_id', 'supplier_id');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'client_id');
    }

    public function sanctions(): HasMany
    {
        return $this->hasMany(SupplierSanction::class, 'supplier_id');
    }

    public function isClient(): bool
    {
        return $this->role === self::ROLE_CLIENT;
    }

    public function isSupplier(): bool
    {
        return $this->role === self::ROLE_SUPPLIER;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isBanned(): bool
    {
        return $this->account_status === self::STATUS_BANNED;
    }

    public function isSuspended(): bool
    {
        return $this->account_status === self::STATUS_SUSPENDED;
    }

    public function isActiveAccount(): bool
    {
        return $this->account_status === self::STATUS_ACTIVE;
    }

    public function canOperateAsSupplier(): bool
    {
        if (! $this->isSupplier() || ! $this->isActiveAccount()) {
            return false;
        }

        return SupplierProfile::query()
            ->where('user_id', $this->id)
            ->where('verification_status', SupplierProfile::STATUS_APPROVED)
            ->where('account_status', SupplierProfile::STATUS_ACTIVE)
            ->exists();
    }

    /**
     * @param  Builder<User>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('account_status', self::STATUS_ACTIVE);
    }

    /**
     * @param  Builder<User>  $query
     */
    public function scopeSuppliers(Builder $query): void
    {
        $query->where('role', self::ROLE_SUPPLIER);
    }
}
