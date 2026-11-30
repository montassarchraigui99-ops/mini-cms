<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'business_name',
    'description',
    'phone',
    'verification_status',
    'account_status',
    'is_verified',
    'verification_notes',
    'suspension_reason',
    'suspended_until',
    'banned_at',
])]
class SupplierProfile extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_SUSPENDED = 'suspended';

    public const STATUS_BANNED = 'banned';

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'rating_avg' => 'decimal:2',
            'suspended_until' => 'datetime',
            'banned_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function areas(): HasMany
    {
        return $this->hasMany(SupplierServiceArea::class, 'supplier_id', 'user_id');
    }

    public function isApproved(): bool
    {
        return $this->verification_status === self::STATUS_APPROVED;
    }

    public function isActive(): bool
    {
        return $this->account_status === self::STATUS_ACTIVE;
    }

    public function isPubliclyVisible(): bool
    {
        return $this->isApproved() && $this->isActive();
    }

    /**
     * @param  Builder<SupplierProfile>  $query
     */
    public function scopePending(Builder $query): void
    {
        $query->where('verification_status', self::STATUS_PENDING);
    }
}
